<?php

namespace App\Http\Controllers\Hr;

use App\Http\Controllers\Controller;
use App\Models\Hr\AttCEIL;
use App\Models\Hr\AttCEW;
use App\Models\Hr\HrMonthlySalary;
use App\Packages\QueryExtra\QueryExtra;
use App\Repository\Hr\OvertimeRepository;
use App\Repository\Hr\ShiftRepository;
use Carbon\Carbon;
use DB;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;
use Rap2hpoutre\FastExcel\FastExcel;

class AttSalTransferController extends Controller
{
    protected $shiftRepository;
    protected $overtimeRepository;
    public function __construct(ShiftRepository $shiftRepository, OvertimeRepository $overtimeRepository)
    {
        ini_set('zlib.output_compression', 1);
        $this->shiftRepository = $shiftRepository;
        $this->overtimeRepository = $overtimeRepository;
    }

    public function index()
    {
        // return $this->dataModify();
    }

    public function salaryTransfer()
    {
        $table_columns = Schema::getColumnListing('hr_monthly_salary');
        $exclude_columns = ['id'];
        $select = array_diff($table_columns, (array) $exclude_columns);
        // $endDate = date('Y-m-t', strtotime($startDate));
        $getSalary = HrMonthlySalary::select($select)
            ->where('year', 2024)
            ->where('month', '02')
            ->whereIn('unit_id', [8])
            // ->where('ot_status', 0)
            ->get()
            ->toArray();
        
        $chunked = array_chunk($getSalary, 300);
        foreach ($chunked as $key => $insert) {
            DB::table('hr_salary_temp')->insertOrIgnore($insert);
        }
        return count($getSalary);
        return 'success';
    }

    public function attTransfer()
    {
        $table_columns = Schema::getColumnListing('hr_attendance_ceil');
        // $tableName = 'hr_attendance_cew';
        $exclude_columns = ['id'];
        $select = array_diff($table_columns, (array) $exclude_columns);
        $startDate = date('Y-m-d', strtotime('2024-02-21'));
        $endDate = date('Y-m-d', strtotime('2024-02-29'));
        // $endDate = date('Y-m-t', strtotime($startDate));

        $getAttendance = AttCEIL::select($select)
            ->whereBetween('in_date', [$startDate, $endDate])
            ->get()
            ->toArray();
        // dd(count($getAttendance));
        $chunked = array_chunk($getAttendance, 300);
        foreach ($chunked as $key => $insert) {
            DB::table('hr_att_temp')->insertOrIgnore($insert);
        }
        return count($getAttendance);
    }

    public function dataModify()
    {
        $shift_out_limit = 5;
        $startDate = date('Y-m-d', strtotime('2024-02-01'));
        // $endDate = date('Y-m-d', strtotime('2024-01-31'));
        $endDate = date('Y-m-t', strtotime($startDate));
        $tableName = 'hr_attendance_cew';
        $getAttendance = DB::table($tableName)
            ->select('id', 'as_id', 'in_date', 'in_time', 'out_time', 'hr_shift_code', 'ot_hour', 'remarks', 'night_flag')
            ->whereBetween('in_date', [$startDate, $endDate])
            // ->whereNotIn('as_id', [4539,4569,4536,4528,4516,4523,4518,3130,4520,4521,4548,3120,4499,4504,4541,10152,9742,12065,14796,14797,14801,14803,15128,16595,17249,17516,20095,20545,20932,22339,23135,23209,23265,25841,25963,28204,28205,28206,28728,28731])
            // ->whereNull('o_time')
            // ->where('ot_hour', '>', 5)
            // ->where('ot_hour', 0)
            // ->where('remarks', '!=', 'OM')
            ->get()
            ->toArray();
        $basic = DB::table('hr_as_basic_info')->where('as_unit_id', 8)->whereIn('as_status', [1,6])->pluck('associate_id', 'as_id');
        // dd(($basic));
        $getShiftCode = collect($getAttendance)->pluck('hr_shift_code')->unique();
        $getShiftMaster = DB::table('hr_shift')
            ->select('hr_shift_id', 'hr_shift_code', 'hr_shift_start_time', 'hr_shift_end_time', 'hr_shift_break_time', 'hr_shift_night_flag')
            ->whereIn('hr_shift_code', $getShiftCode)
            ->get()
            ->keyBy('hr_shift_code');
        // dd($getShiftMaster);
        $getShiftHistory = DB::table('hr_shift_history as h')
            ->select('h.hr_shift_id', 'h.hr_shift_code', 'h.hr_shift_start_time', 'h.hr_shift_end_time', 'h.hr_shift_break_time', 's.hr_shift_night_flag')
            ->leftJoin('hr_shift as s', 'h.hr_shift_id', 's.hr_shift_id')
            ->whereIn('h.hr_shift_code', $getShiftCode)
            ->get()
            ->keyBy('hr_shift_code');
        $getShiftData = array_merge($getShiftMaster->toArray(), $getShiftHistory->toArray());
        $extraBreak = DB::table('hr_shift_extra_break')
            ->where('start_date', '>', '2023-03-22')
            ->whereIn('hr_shift_id', array_column($getShiftData, 'hr_shift_id'))
            ->get()
            ->keyBy('hr_shift_id');
        $data = [];
        $hour_diff = [];
        foreach ($getAttendance as $q) {
            $shift = $getShiftData[$q->hr_shift_code];
            $shiftId = $shift->hr_shift_id;
            $extra_break = $extraBreak[$shiftId]??'';
            $inDate = $q->in_date;
            $outDate = $q->in_date;
            $shift_out = $shift->hr_shift_end_time;
            if($shift->hr_shift_night_flag == '1'){
                $outDate = date('Y-m-d', strtotime('+1 day', strTotime($outDate)));
            }
            $shiftDate = $outDate.' '.$shift_out;
            $outTime = Carbon::parse($shiftDate)->addMinutes($shift->hr_shift_break_time)->format('Y-m-d H:i:s');
            /*if($inDate == '2023-12-22' && $q->night_flag == 0){
                $shift_out_limit = 0;
            }else{
                $shift_out_limit = 5;
            }*/
            if($shift_out_limit == 0){
                $f_out_time = Carbon::parse($outTime)->format('Y-m-d H:i:s');
            }else{
                $f_out_time = Carbon::parse($outTime)->addHours($shift_out_limit)->format('Y-m-d H:i:s');
            }
            
            if($extra_break != '' && $inDate >= $extra_break->start_date && $inDate <= $extra_break->end_date){
                $extra_start = $outDate.' '.$extra_break->hr_break_start_time;
                $extra_end = Carbon::parse($extra_start)->addMinutes($extra_break->hr_shift_break_time)->format('Y-m-d H:i:s');
                if($f_out_time >= $extra_start && $f_out_time <= $extra_end){
                    $f_out_time = Carbon::parse($f_out_time)->addMinutes($extra_break->hr_shift_break_time)->format('Y-m-d H:i:s');
                }
            }
            if($q->out_time > $f_out_time){
                $addMin = Carbon::parse($f_out_time)->subSeconds(rand(0,539))->format('Y-m-d H:i:s');
                $q->o_time = $q->out_time;
                $q->out_time = $addMin;

                // $q->new_ot = 8;

                if($q->ot_hour > 0){
                    if($shift_out_limit == 0){
                        $q->new_ot = 0;
                    }else{
                        $q->new_ot = 5;
                    }
                }else{
                    $q->new_ot = 0;
                }
                if($q->remarks == 'BM'){
                    $q->remarks = 'BOM';
                }elseif($q->remarks == 'DSI'){
                    $q->remarks = 'DOM';
                }else{
                    $q->remarks = 'OM';
                }
                
                $p = [
                    'o_time' => $q->o_time,
                    'out_time' => $q->out_time,
                    'ot_hour' => $q->new_ot,
                    'remarks' => $q->remarks
                ];
                $hourDiff = round((strtotime($q->o_time) - strtotime($q->out_time))/3600, 1);
                if($hourDiff > 5){
                    $hour_diff[] =  [
                    'associate' => $basic[$q->as_id]??'',
                    'o_time' => $q->o_time,
                    'out_time' => $q->out_time,
                    'ot_hour' => $q->new_ot,
                    'as_id' => $q->as_id
                ];
                }
                // dd($hourDiff, $q->o_time, $q->out_time);
                // $data[$q->id] = $p;
                $data[] =
                [
                    'data' => $p,
                    'keyval' => $q->id
                ];
            }
        }
        $hour_diff = collect($hour_diff)->sortByDesc('as_id');
        // dd($hour_diff, $data);
        // return (new FastExcel(collect($hour_diff)))->download('att-issue.xlsx');
        $chunked = array_chunk($data, 300);
        foreach ($chunked as $key => $update) {
            if(count($update) > 0){
                (new QueryExtra)
                ->table($tableName)
                ->whereKey('id')
                ->bulkup($update);
            }
        }
        return count($data);
        return 'success';
        
    }
}
