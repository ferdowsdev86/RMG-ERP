<?php

namespace App\Http\Controllers\Hr;

use App\Http\Controllers\Controller;
use App\Models\Hr\AttCEIL;
use App\Models\Hr\AttCEW;
use App\Models\Hr\AttTemp;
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
        return $this->dataModify();
    }

    public function salaryTransfer()
    {
        $table_columns = Schema::getColumnListing('hr_monthly_salary');
        $exclude_columns = ['id'];
        $select = array_diff($table_columns, (array) $exclude_columns);
        // $endDate = date('Y-m-t', strtotime($startDate));
        $getSalary = HrMonthlySalary::select($select)
            ->where('year', 2025)
            ->where('month', '06')
            ->whereIn('unit_id', [2])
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
        $startDate = date('Y-m-d', strtotime('2024-07-26'));
        $endDate = date('Y-m-d', strtotime('2024-07-31'));
        // $endDate = date('Y-m-t', strtotime($startDate));

        $getAttendance = AttCEIL::select($select)
            ->whereBetween('in_date', [$startDate, $endDate])
            ->get()
            ->toArray();
        // dd(count($getAttendance));
        $chunked = array_chunk($getAttendance, 800);
        foreach ($chunked as $key => $insert) {
            DB::table('hr_att_temp')->insertOrIgnore($insert);
        }
        return count($getAttendance);
    }

    public function dataModify()
    {
        $shift_out_limit = 10;
        $actual_OT = 9;
        $startDate = date('Y-m-d', strtotime('2025-06-16'));
        $endDate = date('Y-m-d', strtotime('2025-06-30'));
        // $endDate = date('Y-m-t', strtotime($startDate));
        $tableName = 'hr_attendance_ceil';
        $getAttendance = DB::table($tableName)
            ->select('id', 'as_id', 'in_date', 'in_time', 'out_time', 'hr_shift_code', 'ot_hour', 'remarks', 'night_flag', 'shift_end', 'break_minute')
            ->whereBetween('in_date', [$startDate, $endDate])
            // ->whereNotIn('as_id', [4539, 4569, 4536, 4516, 4523, 4518, 3130, 4520, 4521, 4548, 3120, 4499, 4504, 4541,10152, 9742,14796,14797,14801,14803,15128,17249,17516,20095,20545,20932,22339,23135,23265,25841,28204,28205, 28206,28731])
            // ->whereNull('o_time')
            // ->where('ot_hour', '>', 9)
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
            ->where('start_date', '>', '2024-03-11')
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
                $f_out_time = Carbon::parse($outTime)
                    ->addHours($shift_out_limit)
                    // ->subMinutes(3)
                    ->addMinutes(9)
                    ->format('Y-m-d H:i:s');
            }

            // dd($extra_break);
            if($extra_break != '' && $inDate >= $extra_break->start_date && $inDate <= $extra_break->end_date){
                $extra_start = $outDate.' '.$extra_break->hr_break_start_time;
                $extra_end = Carbon::parse($extra_start)->addMinutes($extra_break->hr_shift_break_time)->format('Y-m-d H:i:s');
                
                if($f_out_time >= $extra_start && $extra_end <= $f_out_time){
                    $f_out_time = Carbon::parse($f_out_time)->addMinutes($extra_break->hr_shift_break_time)->format('Y-m-d H:i:s');
                }elseif($f_out_time > $extra_start && $f_out_time <= $extra_end){
                    dd($f_out_time, $extra_start);
                    $min = $f_out_time - $extra_start;
                }
                // dd($f_out_time, $extra_start, $extra_end, $extra_break);
            }
            if($q->out_time > $f_out_time){
                // dd($q, $q->out_time, $f_out_time);
                // $addMin = Carbon::parse($f_out_time)->subSeconds(rand(0,539))->format('Y-m-d H:i:s');
                $addMin = Carbon::parse($f_out_time)->subSeconds(rand(0,539))->format('Y-m-d H:i:s');
                $q->o_time = $q->out_time;
                $q->out_time = $addMin;
                // $q->new_ot = 8;

                if($q->ot_hour > 0){
                    if($shift_out_limit == 0){
                        $q->new_ot = 0; // 8
                    }else{
                        $q->new_ot = $actual_OT;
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
                if($hourDiff > 4){
                    $hour_diff[] =  [
                        'associate' => $basic[$q->as_id]??'',
                        'o_time' => $q->o_time,
                        'out_time' => $q->out_time,
                        'ot_hour' => $q->new_ot,
                        'as_id' => $q->as_id
                    ];
                }
                // $hour_diff[] =  [
                //     'associate' => $basic[$q->as_id]??'',
                //     'o_time' => $q->o_time,
                //     'out_time' => $q->out_time,
                //     'new_ot_hour' => $q->new_ot,
                //     'ot_hour' => $q->ot_hour,
                //     'as_id' => $q->as_id
                // ];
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
        // dd($data[0]);
        // return (new FastExcel(collect($hour_diff)))->download('att-issue.xlsx');
        $chunked = array_chunk($data, 500);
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

    public function dataModifyReverse()
    {

        $table_columns = Schema::getColumnListing('hr_att_temp');
        // $tableName = 'hr_attendance_cew';
        $exclude_columns = ['id'];
        $select = array_diff($table_columns, (array) $exclude_columns);
        $startDate = date('Y-m-d', strtotime('2024-03-25'));
        $endDate = date('Y-m-d', strtotime('2024-03-31'));
        // $endDate = date('Y-m-t', strtotime($startDate));

        $getAttendance = AttTemp::select($select)
            ->select('hr_att_temp.as_id', 'hr_att_temp.in_date', 'hr_att_temp.in_time', 'hr_att_temp.out_time', 'hr_att_temp.hr_shift_code', 'hr_att_temp.remarks', 'hr_att_temp.created_at', 'hr_att_temp.updated_by', 'hr_att_temp.created_by', 'hr_att_temp.updated_at', 'hr_att_temp.ot_hour', 'hr_att_temp.late_status', 'hr_att_temp.line_id', 'hr_att_temp.in_unit', 'hr_att_temp.out_unit', 'hr_att_temp.o_time', 'hr_att_temp.late_start', 'hr_att_temp.break_minute', 'hr_att_temp.shift_start', 'hr_att_temp.shift_end', 'hr_att_temp.night_flag')
            ->leftJoin('hr_as_basic_info as b', 'hr_att_temp.as_id', 'b.as_id')
            ->where('b.as_unit_id', 2)
            ->whereBetween('in_date', [$startDate, $endDate])
            ->get()
            ->toArray();
        // dd(count($getAttendance));
        $chunked = array_chunk($getAttendance, 800);
        foreach ($chunked as $key => $insert) {
            DB::table('hr_attendance_ceil')->insertOrIgnore($insert);
        }

        dd(count($getAttendance));


        $startDate = date('Y-m-d', strtotime('2024-03-11'));
        $endDate = date('Y-m-d', strtotime('2024-03-16'));
        $table_columns = Schema::getColumnListing('hr_attendance_ceil');
        // $tableName = 'hr_attendance_cew';
        $exclude_columns = ['id'];
        $select = array_diff($table_columns, (array) $exclude_columns);


        $getAttendance = DB::table('hr_att_temp as t')
            ->select('t.as_id', 't.in_date', 't.in_time', 't.out_time', 't.hr_shift_code', 't.remarks', 't.created_at', 't.updated_by', 't.created_by', 't.updated_at', 't.ot_hour', 't.late_status', 't.line_id', 't.in_unit', 't.out_unit', 't.o_time', 't.late_start', 't.break_minute', 't.shift_start', 't.shift_end', 't.night_flag')
            ->leftJoin('hr_as_basic_info as b', 't.as_id', 'b.as_id')
            ->whereBetween('t.in_date', [$startDate, $endDate])
            ->where('b.as_unit_id', 2)
            ->take(1)
            ->get()
            ->toArray();
        // $getAttendance = DB::table('hr_att_temp as t')
        //     ->select('t.as_id', 't.in_date', 't.in_time', 't.out_time', 't.hr_shift_code', 't.remarks', 't.created_at', 't.updated_by', 't.created_by', 't.updated_at', 't.ot_hour', 't.late_status', 't.line_id', 't.in_unit', 't.out_unit', 't.o_time', 't.late_start', 't.break_minute', 't.shift_start', 't.shift_end', 't.night_flag')
        //     ->leftJoin('hr_as_basic_info as b', 't.as_id', 'b.as_id')
        //     ->whereBetween('t.in_date', [$startDate, $endDate])
        //     ->where('b.as_unit_id', 2)
        //     ->take(1)
        //     ->get()
        //     ->toArray();
        // dd($getAttendance);
        // dd(count($getAttendance));
        $chunked = array_chunk($getAttendance, 800);
        $d = DB::table('hr_attendance_ceil')->insertOrIgnore($getAttendance);
        dd($d);
        foreach ($chunked as $key => $insert) {
            dd($insert);
            DB::table('hr_attendance_ceil')->insertOrIgnore($insert);
        }
        return count($getAttendance);
    }
}
