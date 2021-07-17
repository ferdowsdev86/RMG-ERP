<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Jobs\ProcessAttendanceOuttime;
use App\Jobs\ProcessUnitWiseSalary;
use App\Models\Employee;
use App\Models\Hr\AttendanceBonusConfig;
use App\Models\Hr\Benefits;
use App\Models\Hr\Bills;
use App\Models\Hr\HolidayRoaster;
use App\Models\Hr\HrMonthlySalary;
use App\Models\Hr\Leave;
use App\Models\Hr\SalaryAddDeduct;
use App\Models\Hr\SalaryAdjustMaster;
use App\Models\Hr\YearlyHolyDay;
use App\Repository\Hr\AttendanceProcessRepository;
use App\Repository\Hr\SalaryRepository;
use Carbon\Carbon;
use Carbon\CarbonImmutable;
use DB;
use Illuminate\Http\Request;
use Rap2hpoutre\FastExcel\FastExcel;

class TestXYZController extends Controller
{
    protected $attProcess;
    protected $salary;
    function __construct(AttendanceProcessRepository $attProcess, SalaryRepository $salary)
    {
        $this->attProcess = $attProcess;
        $this->salary = $salary;
    }
    public function rfidUpdate()
    {
        return $this->incentiveBonusAql();
        return "";
        $data = array();
        $getBasic = DB::table('hr_as_basic_info')
        ->select('as_id', 'as_rfid_code', 'as_oracle_code', 'as_unit_id')
        ->whereIn('as_unit_id', [3,8])
         // ->where('as_rfid_code', 'LIKE', '#%')
        ->whereRaw('LENGTH(as_rfid_code) < 10')
        ->get();
         // ->pluck('as_oracle_code');
        return ($getBasic);
        foreach ($getBasic as $emp) {
            $rfid = ltrim($emp->as_rfid_code,'#');
             // $rfid = str_pad($emp->as_rfid_code, 10, "0", STR_PAD_LEFT); 
       //     if($rfid == '0000000000'){
       //       $rfid = null;
       //     }
            $check = DB::table('hr_as_basic_info')->where('as_rfid_code', $rfid)->first();
            if($check == null){
                $data[$emp->as_id] = DB::table('hr_as_basic_info')
                ->where('as_id', $emp->as_id)
                ->update([
                    'as_rfid_code' => $rfid
                ]);
            }
        }
        
        return $data;
    }

    public function shiftUpdate()
    {
        $data[] = DB::table('hr_as_basic_info')
        ->where('as_unit_id', 8)
        ->whereIn('as_oracle_code', [])
        ->update([
            'as_shift_id' => 'Day'
        ]);

        return $data;
    }
    public function monthlyCheck(){
        

        // $user = DB::table('hr_as_basic_info')->where('as_doj', '>=','2021-03-01')->get();
        //     $data = [];
        // foreach ($user as $key => $e) {
        //     $query = DB::table('holiday_roaster')
        //           ->where('as_id', $e->associate_id)
        //           ->whereDate('date','<',$e->as_doj)
        //           ->get()->toArray();
            
        // }
        // return ($query);
        // $user = DB::table('hr_as_basic_info')->where('as_doj', '>=','2021-03-01')->get();
        //     $data = [];
        // foreach ($user as $key => $e) {
        //     $query = DB::table('hr_absent')
        //                               ->where('date', 'like', '2021-03%')
        //                               ->where('associate_id', $e->associate_id)
        //                               ->where('date','<',$e->as_doj)
        //                               ->get();
        //     if(count($query) > 0){
        //         $data[$e->associate_id] = $query;
        //     }
        // }
        // return ($data);
        // $leave_array = [];
        //         $absent_array = [];
        //         for($i=1; $i<=31; $i++) {
        //         $date = date('Y-m-d', strtotime('2021-03-'.$i));
        //         $leave = DB::table('hr_attendance_cew AS a')
        //                 ->where('a.in_time', 'like', $date.'%')
        //                 // ->where('a.as_id', 8958)
        //                 ->leftJoin('hr_as_basic_info AS b', function($q){
        //                     $q->on('b.as_id', 'a.as_id');
        //                 })
        //                 ->pluck('b.associate_id');
        //         $leave_array[] = $leave;
        //         $absent_array[] = DB::table('hr_absent')
        //                 ->whereDate('date', $date)
        //                 ->whereIn('associate_id', $leave)
        //                 ->get();
        //         }
        //         return $absent_array;
        //         dump($leave_array,$absent_array);
        //         dd('end');

        //         $leave_array = [];
        //         $absent_array = [];
        //         for($i=1; $i<=31; $i++) {
        //         $date = date('Y-m-d', strtotime('2021-03-'.$i));
        //         $leave = DB::table('hr_attendance_ceil AS a')
        //                 ->whereIn('a.in_date',  ['2021-03-05','2021-03-12','2021-03-19','2021-03-26'])
        //                 ->whereIn('b.as_unit_id', [2])
        //                 ->where('b.shift_roaster_status', 1)
        //                 ->leftJoin('hr_as_basic_info AS b', function($q){
        //                     $q->on('a.in_date', 'a.as_id');
        //                 })
        //                 ->pluck('b.as_id', 'b.associate_id');
        //         $leave_array[] = $leave;
                
                
        //         }
        //         dump($leave_array);
        //         dd('end');

                // $leave_array = [];
                // $absent_array = [];
                // for($i=1; $i<=31; $i++) {
                // $date = date('Y-m-d', strtotime('2020-11-'.$i));
                // $leave = DB::table('hr_absent AS a')
                //         ->where('a.date', '=', $date)
                //         ->whereIn('b.as_unit_id', [1, 4, 5])
                //         ->leftJoin('hr_as_basic_info AS b', function($q){
                //             $q->on('b.associate_id', 'a.associate_id');
                //         })
                //         ->pluck('b.as_id', 'b.associate_id');
                // $leave_array[] = $leave;
                // $absent_array[] = DB::table('hr_attendance_mbm')
                //         ->whereDate('in_time', $date)
                //         ->whereIn('as_id', $leave)
                //         ->get()->toArray();
                // }
                // dump($leave_array,$absent_array);
                // dd('end');
            // $leave_array = [];
            // $absent_array = [];
            // for($i=20; $i<=31; $i++) {
            // $date = date('Y-m-d', strtotime('2021-03-'.$i));
            // $leave = DB::table('hr_leave AS l')
            //         ->where('l.leave_from', '<=', $date)
            //         ->where('l.leave_to',   '>=', $date)
            //         ->where('l.leave_status', '=', 1)
            //         ->whereIn('b.as_unit_id', [1, 4, 5])
            //         ->leftJoin('hr_as_basic_info AS b', function($q){
            //             $q->on('b.associate_id', 'l.leave_ass_id');
            //         })
            //         ->pluck('b.as_id', 'b.associate_id');
            // $leave_array[] = $leave;
            // $absent_array[] = DB::table('hr_attendance_mbm')
            //         ->whereDate('in_time', $date)
            //         ->whereIn('as_id', $leave)
            //         ->get()->toArray();
            // }
            // return "done";
            // dump($leave_array,$absent_array);
            // dd('end');

            // $leave_array = [];
            // $absent_array = [];
            // for($i=1; $i<=31; $i++) {
            // $date = date('Y-m-d', strtotime('2021-03-'.$i));
            // $leave = DB::table('hr_leave AS l')
            //         ->where('l.leave_from', '<=', $date)
            //         ->where('l.leave_to',   '>=', $date)
            //         ->where('l.leave_status', '=', 1)
            //         ->leftJoin('hr_as_basic_info AS b', function($q){
            //             $q->on('b.associate_id', 'l.leave_ass_id');
            //         })
            //         ->pluck('b.associate_id','b.as_id');
            // $leave_array[] = $leave;
            // $absent_array[] = DB::table('hr_absent')
            //         ->whereDate('date', $date)
            //         ->whereIn('associate_id', $leave)
            //         ->get();
            // }
            // return $absent_array;
            // dump($leave_array,$absent_array);
            // dd('end');

        
        $leave_array = [];
        $absent_array = [];
        for($i=1; $i<=31; $i++) {
            $date = date('Y-m-d', strtotime('2021-03-'.$i));
            $leave = DB::table('hr_leave AS l')
                    ->where('l.leave_from', '<=', $date)
                    ->where('l.leave_to',   '>=', $date)
                    ->where('l.leave_status', '=', 1)
                    ->leftJoin('hr_as_basic_info AS b', function($q){
                        $q->on('b.associate_id', 'l.leave_ass_id');
                    })
                    ->pluck('b.associate_id','b.as_id');
            $leave_array[] = $leave;
            $absent_array[] = DB::table('hr_absent')
                    ->whereDate('date', $date)
                    ->whereIn('associate_id', $leave)
                    ->get()->toArray();
        }
        return $absent_array;
        // return ($absent_array);
        // exit;
    }
    public function otHourCheck()
    {
        $section = section_by_id();
        $department = department_by_id();
        $d = [];
        // $getData = DB::table('hr_attendance_mbm AS m')
        //     ->select('ba.associate_id', 'ba.as_oracle_code', 'ba.as_department_id', 'ba.as_section_id', 'ba.as_name','m.*', 'b.hr_shift_end_time', 'b.hr_shift_break_time')
        //     ->whereIn('m.in_date', ['2021-03-12', '2021-03-19'])
        //     // ->whereIn('m.as_id', $getBasic)
        //     ->leftJoin('hr_shift AS b', function($q){
        //         $q->on('b.hr_shift_code', 'm.hr_shift_code');
        //     })
        //     ->leftJoin('hr_as_basic_info AS ba', function($q){
        //         $q->on('ba.as_id', 'm.as_id');
        //     })
        //     ->whereNotNull('m.out_time')
        //     ->whereNotNull('m.in_time')
        //     ->where('m.ot_hour', 0)
        //     ->where('ba.as_ot', 1)
        //     ->get();
        // $d = [];
        // foreach ($getData as $att) {
        //     $d[] = array(
        //         'Oracle Id' => $att->as_oracle_code,
        //         'Associate Id' => $att->associate_id,
        //         'Name' => $att->as_name,
        //         'Department' => $department[$att->as_department_id]['hr_department_name']??'',
        //         'Section' => $section[$att->as_section_id]['hr_section_name']??'',
        //         'Date' =>  date('m/d/Y', strtotime($att->in_date)),
        //         'In Time' => date('H:i:s', strtotime($att->in_time)),
        //         'Out Time' => date('H:i:s', strtotime($att->out_time)),
        //     );
        // }
        // return (new FastExcel(collect($d)))->download('Ot missing(12 19).xlsx');
        // dd($getData);
        $getBasic = DB::table('hr_as_basic_info')
        ->where('as_ot', 1)
        ->whereIn('as_unit_id', [8])
        ->where('as_status', 1)
        ->pluck('as_id');
        $getat = [];
        for($i=1; $i<=31; $i++) {
            $getData = DB::table('hr_attendance_cew AS m')
            ->select('ba.associate_id', 'ba.as_oracle_code', 'ba.as_department_id', 'ba.as_section_id', 'ba.as_name','m.*', 'b.hr_shift_end_time', 'b.hr_shift_break_time')
            ->where('m.in_date', '2021-03-'.$i)
            ->whereIn('m.as_id', $getBasic)
            ->leftJoin('hr_shift AS b', function($q){
                $q->on('b.hr_shift_code', 'm.hr_shift_code');
            })
            ->leftJoin('hr_as_basic_info AS ba', function($q){
                $q->on('ba.as_id', 'm.as_id');
            })
            ->whereNotNull('m.out_time')
            ->whereNotNull('m.in_time')
            ->where('m.remarks', '!=', 'DSI')
            // ->where('m.ot_hour', 0)
            ->get();

            
            foreach ($getData as $data) {
                $punchOut = $data->out_time;
                $shiftOuttime = date('Y-m-d', strtotime($punchOut)).' '.$data->hr_shift_end_time;
                $otDiff = ((strtotime($punchOut) - (strtotime($shiftOuttime) + (($data->hr_shift_break_time + 10) * 60))))/3600;
                if($otDiff > 0 && $data->ot_hour <= 0){
                    $getat[$data->as_id.' '.$data->in_date] = $data;
                }
            }
        }

        foreach ($getat as $att) {
            $d[] = array(
                'Oracle Id' => $att->as_oracle_code,
                'Associate Id' => $att->associate_id,
                'Name' => $att->as_name,
                'Department' => $department[$att->as_department_id]['hr_department_name']??'',
                'Section' => $section[$att->as_section_id]['hr_section_name']??'',
                'Date' =>  date('m/d/Y', strtotime($att->in_date)),
                'In Time' => date('H:i:s', strtotime($att->in_time)),
                'Out Time' => date('H:i:s', strtotime($att->out_time)),
            );
        }
        return (new FastExcel(collect($d)))->download('Ot missing.xlsx');
        
    }
    public function earlyarPunchCheck()
    {
        $getBasic = DB::table('hr_as_basic_info')
        ->where('as_ot', 1)
        ->whereIn('as_unit_id', [2])
        ->where('as_status', 1)
        ->pluck('as_id');
        $getat = [];
        for($i=1; $i<=28; $i++) {
            $getData = DB::table('hr_attendance_ceil AS m')
            ->select('m.*', 'b.hr_shift_start_time', 'b.hr_shift_break_time')
            ->where('m.in_date', '2021-02-'.$i)
            ->whereIn('m.as_id', $getBasic)
            ->leftJoin('hr_shift AS b', function($q){
                $q->on('b.hr_shift_code', 'm.hr_shift_code');
            })
            // ->whereNotNull('m.out_time')
            // ->whereNotNull('m.in_time')
            ->get();
            // dd($getData);
            
            foreach ($getData as $data) {
                $punchIn = $data->in_time;
                $shiftIntime = date('Y-m-d', strtotime($punchIn)).' '.$data->hr_shift_start_time;
                $earlyTime = date('Y-m-d H:i:s', strtotime('-2 hours', strtotime($shiftIntime)));
                
                if(strtotime($punchIn) < strtotime($earlyTime)){
                    $getat[$data->as_id.' - '.$data->in_date] = $data;
                }
            }
        }
        return ($getat);
        
    }
    public function monthlyLeftCheck()
    {
        $data = DB::table('hr_monthly_salary')
        ->where('month', '01')
        ->where('year', '2021')
        ->where('emp_status', 2)
        ->get();

        $current = DB::table('hr_monthly_salary')
        ->select('as_id')
        ->where('month', '02')
        ->where('year', '2021')
        ->where('emp_status', 1)
        ->get()
        ->keyBy('as_id')
        ->toArray();

        $ge = array();
        foreach ($data as $value) {
            if(isset($current[$value->as_id])){
                $ge[] = $value->as_id;
            }
        }
        return ($ge);
    }
    public function indiviBillEntry(){
        $date = '2021-04-';
        for($i=14; $i<=24; $i++){
            DB::table('hr_bill')
            ->insert([
                'as_id' => 2990,
                'bill_date' => $date.$i,
                'bill_type' => 4,
                'amount' => 30,
                'pay_status' => 0
            ]);
        }
        return 'success';
    }
    public function billEntry()
    {
        $data = [];
        $date = '2021-04-24';
    
        $getTable = DB::table('hr_attendance_mbm AS m')
        ->select('m.as_id', 'm.in_date', 'm.out_time', 'm.hr_shift_code', 's.hr_shift_night_flag')
        ->join('hr_shift AS s', 'm.hr_shift_code', 's.hr_shift_code')
        ->where('m.in_date', $date)
        //->where('s.hr_shift_night_flag',1)
        ->get();

        DB::beginTransaction();
        $insert = [];
        try {
            foreach ($getTable as $key => $value) {
                $insert[] = [
                    'as_id' => $value->as_id,
                    'bill_date' => $date,
                    'bill_type' => 4,
                    'amount' => 30,
                    'pay_status' => 0
                ];
            }

            if(count($insert) > 0){
                $chunk = collect($insert)->chunk(200);
                foreach ($chunk as $key => $n) {        
                    DB::table('hr_bill')->insertOrIgnore(collect($n)->toArray());
                }
            }
            
            DB::commit();
            return 'success';
        } catch (\Exception $e) {
            DB::rollback();
            return $e->getMessage();
        }

    }
    public function annaBillCheck()
    {
        $date = '2021-04-';
        $data = [];
        // $getBill = DB::table('hr_bill')
        //     ->select(DB::raw("CONCAT(bill_date,as_id) AS asdate"), 'bill_date', 'bill_type')
        //     ->whereBetween('bill_date', ['2021-04-01', '2021-04-30'])
        //     ->where('bill_type', 2)
        //     ->get()
        //     ->keyBy('asdate')
        //     ->toArray();
        // for ($i=1; $i < 31; $i++) { 
        //     $getatt = DB::table('hr_attendance_mbm')
        //     ->select(DB::raw("CONCAT(in_date,as_id) AS asdate"), 'in_date', 'in_time', 'out_time', 'as_id')
        //     ->where('in_date', date('Y-m-d', strtotime($date.$i)))
        //     ->where('in_time', '>', $date.$i.' 18:00:00')
        //     ->get()
        //     ->keyBy('asdate')
        //     ->toArray();
        //     foreach ($getatt as $att) {
        //         if(!isset($getBill[$att->in_date.$att->as_id])){

        //             $data[] = $att;
        //             $insert[] = [
        //                 'as_id' => $att->as_id,
        //                 'bill_date' => $att->in_date,
        //                 'bill_type' => 2,
        //                 'amount' => 70,
        //                 'pay_status' => 0
        //             ];
        //         // }elseif(isset($getBill[$att->in_date.$att->as_id]) && $getBill[$att->in_date.$att->as_id]->bill_type == 1){
        //         //     $data[] = $att;
        //         //     DB::table('hr_bill')
        //         //     ->where('bill_date', $att->in_date)
        //         //     ->where('as_id', $att->as_id)
        //         //     ->update([
        //         //         'pay_status' => 2,
        //         //         'amount' => 70
        //         //     ]);
        //         }
        //     }

        // }
        // return $data;
        // if(count($insert) > 0){
        //     $chunk = collect($insert)->chunk(200);
        //     foreach ($chunk as $key => $n) {        
        //         DB::table('hr_bill')->insertOrIgnore(collect($n)->toArray());
        //     }
        // }
        // return 'success';
        // dd($data);

        for ($i=14; $i <= 30; $i++) { 
            $getBill = DB::table('hr_bill')
            ->select(DB::raw("CONCAT(bill_date,as_id) AS asdate"), 'bill_date', 'bill_type')
            ->where('bill_date', date('Y-m-d', strtotime($date.$i)))
            ->join('hr_as_basic_info AS b', 'hr_bill.as_id', 'b.as_id')
            ->whereIn('b.as_unit_id', [1,4,5])
            ->where('bill_type', 4)
            ->get()
            ->keyBy('asdate')
            ->toArray();

            $getatt = DB::table('hr_attendance_mbm')
            ->select(DB::raw("CONCAT(in_date,as_id) AS asdate"), 'in_date', 'in_time', 'out_time', 'as_id')
            ->where('in_date', date('Y-m-d', strtotime($date.$i)))
            ->get()
            ->keyBy('asdate')
            ->toArray();
            
            foreach ($getatt as $att) {
                if(!isset($getBill[$att->in_date.$att->as_id])){
                    $data[] = $att;
                }
            }
        }
        return ($data);
    }
    public function tiffinBillCheck()
    {
        $date = '2021-04-';
        $data = [];
        for ($i=1; $i <= 31; $i++) { 
            $getBill = DB::table('hr_bill')
            ->where('bill_date', date('Y-m-d', strtotime($date.$i)))
            ->get()
            ->toArray();
            // $getatt = DB::table('hr_attendance_mbm')
            // ->select(DB::raw("CONCAT(in_date,as_id) AS asdate"))
            // ->where('in_date', date('Y-m-d', strtotime($date.$i)))
            // ->get()
            // ->keyBy('asdate')
            // ->toArray();
            $getatt = DB::table('hr_attendance_mbm')
            ->select(DB::raw("CONCAT(in_date,as_id) AS asdate"), 'in_date', 'in_time', 'out_time')
            ->where('in_date', date('Y-m-d', strtotime($date.$i)))
            ->where('hr_shift_code', 'HH3')
            ->get()
            ->keyBy('asdate')
            ->toArray();
            
            foreach ($getBill as $value) {
                if(isset($getatt[$value->bill_date.$value->as_id])){
                    // $data[] = $value;
                    $data[] = DB::table('hr_bill')->where('id', $value->id)->delete();
                }
            }
        }
        return ($data);
    }
    public function workFromHomeBill()
    {
        $data = [];
        $outsideCheck= DB::table('hr_outside')
            ->select('hr_as_basic_info.as_id', 'hr_outside.start_date', 'hr_outside.end_date', 'hr_as_basic_info.as_unit_id')
            ->where('start_date','>','2021-04-13')
            ->where('requested_location','WFHOME')
            ->join('hr_as_basic_info', 'hr_outside.as_id', 'hr_as_basic_info.associate_id')
            ->get();
        foreach($outsideCheck as $outside){
            $tableName = get_att_table($outside->as_unit_id);
            $data[] = DB::table($tableName)
            ->where('as_id', $outside->as_id)
            ->whereNotNull('in_unit')
            ->whereBetween('in_date', [$outside->start_date, $outside->end_date])
            ->get();
        }
        return ($data);

        $data = [];
        $outsideCheck= DB::table('hr_outside')
            ->select('hr_as_basic_info.as_id', 'hr_outside.start_date', 'hr_outside.end_date')
            ->where('start_date','>','2021-04-13')
            //->where('status',1)
            ->where('requested_location','WFHOME')
            ->join('hr_as_basic_info', 'hr_outside.as_id', 'hr_as_basic_info.associate_id')
            ->get();
        foreach($outsideCheck as $outside){
            $data[] = DB::table('hr_bill')
            ->where('as_id', $outside->as_id)
            ->whereBetween('bill_date', [$outside->start_date, $outside->end_date])
            ->delete();
        }
        return ($data);
    }
    public function hoLocationbillEntry()
    {
        $data = [];
        $date = '2021-04-14';
        $getEmployee = DB::table('hr_as_basic_info AS b')
        ->select('b.as_id', 'b.as_unit_id', 'b.as_name')
        ->whereIn('b.as_unit_id', [3])
        ->where('b.as_location', 12)
        ->where('b.as_status', 1)
        ->pluck('as_id');

        $getTable = DB::table('hr_attendance_aql AS m')
        ->select('m.as_id', 'm.in_date', 'm.out_time', 'm.hr_shift_code', 's.hr_shift_night_flag')
        ->join('hr_shift AS s', 'm.hr_shift_code', 's.hr_shift_code')
        ->where('m.in_date','>', '2021-04-13')
        ->whereIn('m.as_id', $getEmployee)
        ->where('s.hr_shift_night_flag',0)
        ->get();

        DB::beginTransaction();
        $insert = [];
        try {
            foreach ($getTable as $key => $value) {
                $insert[] = [
                    'as_id' => $value->as_id,
                    'bill_date' => $value->in_date,
                    'bill_type' => 4,
                    'amount' => 30,
                    'pay_status' => 0
                ];
            }
            
            if(count($insert) > 0){
                $chunk = collect($insert)->chunk(200);
                foreach ($chunk as $key => $n) {        
                    DB::table('hr_bill')->insertOrIgnore(collect($n)->toArray());
                }
            }
            DB::commit();
            return 'success';
        } catch (\Exception $e) {
            DB::rollback();
            return $e->getMessage();
        }

    }
    public function billRemove()
    {
        $data = DB::table("hr_bill AS t")
        ->select('t.*', 'b.as_designation_id', 'b.as_location', 'b.as_subsection_id', 'b.as_department_id')
        ->leftJoin('hr_as_basic_info AS b', function($q){
            $q->on('b.as_id', 't.as_id');
        })
        ->where('t.bill_date', '2021-04-13')
        ->whereNotIn('b.as_department_id', [67])
        ->where('t.bill_type', 2)
        ->get();

        return count($data);

        $getBill = DB::table("hr_bill AS t")
        ->select('t.*', 'b.as_designation_id', 'b.as_location', 'b.as_subsection_id', 'b.as_department_id')
        ->leftJoin('hr_as_basic_info AS b', function($q){
            $q->on('b.as_id', 't.as_id');
        })
        //->whereIn('b.as_location', [12,13])
        // ->whereIn('b.as_subsection_id', [185,108])
        // ->whereIn('b.as_designation_id', [408,397,218,229,204,211,356,230,470,407,221,293,375,449,196,454,402,463])
        //->whereIn('b.as_department_id', [53,56])
        ->get();
        return $getBill;

    }
    public function billUpdate()
    {
        $getBill = DB::table("hr_bill AS t")
        ->select('t.*', 'b.as_designation_id', 'b.as_location', 'b.as_subsection_id', 'b.as_department_id')
        ->leftJoin('hr_as_basic_info AS b', function($q){
            $q->on('b.as_id', 't.as_id');
        })
        ->where('t.bill_type', 4)
        ->where('b.as_unit_id', 2)
        ->where('b.as_location', 7)
        ->update(['pay_status' => 1, 'pay_date'=>date('Y-m-d')]);
        return $getBill;

    }
    public function summaryReport()
    {
        $getEmployee = DB::table('hr_as_basic_info AS b')
        ->whereIn('b.as_unit_id', auth()->user()->unit_permissions())
        ->whereIn('b.as_location', auth()->user()->location_permissions())
        ->where('b.as_status', 1)
        ->get()
        ->keyBy('as_id');

        $empId = collect($getEmployee)->pluck('as_id');

        $getBill = DB::table('hr_bill')
        ->select(DB::raw('sum(amount) AS empTotal'), 'as_id')
        ->whereIn('as_id', $empId)
        ->whereBetween('bill_date', ['2021-04-15', '2021-04-22'])
        ->where('bill_type', 4)
        ->groupBy('as_id')
        ->get();
       
        $getB = collect($getBill)->map(function($q) use ($getEmployee){
            $q->as_ot      = $getEmployee[$q->as_id]->as_ot;
            return $q;
        });

        $data = collect($getB);
        $sum  = (object)[];
        $sum->totalAmount      = $data->sum('empTotal');
        $sum->totalEmp      = $data->count();
        $sum->otEmpAmount      = $data->where('as_ot', 1)->sum('empTotal');
        $sum->nonOtEmpAmount      = $data->where('as_ot', 0)->sum('empTotal');
        $sum->otEmp      = $data->where('as_ot', 1)->count();
        $sum->nonOtEmp      = $data->where('as_ot', 0)->count();
        print_r($sum);exit;
    }
    public function employeeCheck()
    {
        $getEmployee = DB::table('hr_as_basic_info AS b')
        ->select('b.as_oracle_code', 'b.associate_id', 'ben.hr_bn_associate_name', 'b.as_status', 'b.as_name')
        ->leftJoin('hr_employee_bengali AS ben', 'b.associate_id', 'ben.hr_bn_associate_id')
        ->where('b.as_unit_id', 2)
        ->whereNull('ben.hr_bn_associate_name')
        ->whereIn('b.as_status', [1,6])
        ->get();
        $d = [];
        foreach ($getEmployee as $emp) {
            $d[] = array(
                'Associate Id' => $emp->associate_id,
                'Oracle Id' => $emp->as_oracle_code,
                'Name' => $emp->as_name,
                'Status' =>  $emp->as_status == 1?'Active':'Maternity'
                
            );
        }
        return (new FastExcel(collect($d)))->download('Employee Bangla info missing.xlsx');
        dd($getEmployee);
    }
    
    public function incrementHistory()
    {
        $getData = [];
        $getBasic = DB::table('hr_as_basic_info AS b')
        ->select('as_oracle_code', 'associate_id', 'as_status', 'as_doj', 'as_name')
        ->whereIn('b.as_unit_id', [3])
        ->whereIn('b.as_location', [9])
        ->get();

        // $getIncrement = DB::table('hr_increment')
        // ->get()
        // ->keyBy('associate_id')
        // ->toArray();

        $count = 0;
        $macth = [];
        foreach ($getBasic as $key => $info) {
            foreach ($getData as $key1 => $value) {
                if($info->as_oracle_code == $value['PID']){
                    $getIncrement = DB::table('hr_increment')->where('associate_id', $info->associate_id)->where('effective_date', date('Y-m-d', strtotime($value['L_INCR_DT'])))->first();
                    // ++$count;
                    if($getIncrement != null){
                            // $macth[$info->associate_id] = $value;
                            ++$count;
                        
                        $macth[] = DB::table('hr_increment')
                        ->where('id', $getIncrement->id)
                        ->update([
                            'associate_id' => $info->associate_id,
                            'current_salary' => ($value['CURRENT_SALARY'] - $value['L_INCR_AMT']),
                            'increment_type' => 2,
                            'increment_amount' => $value['L_INCR_AMT'],
                            'amount_type' => 1,
                            'applied_date' => date('Y-m-d', strtotime($value['L_INCR_DT'])),
                            'eligible_date' => date('Y-m-d', strtotime($value['L_INCR_DT'])),
                            'effective_date' => date('Y-m-d', strtotime($value['L_INCR_DT'])),
                            'status' => 1,
                        ]);

                    }
                }
            }
        }

        // return $count;
        return count($macth);
    }
    public function benefitUpdate()
    {
        $getBasic = DB::table('hr_as_basic_info AS b')
        ->select('b.as_oracle_code', 'b.associate_id', 'b.as_status', 'b.as_doj', 'b.as_name', 'b.as_unit_id', 'a.ben_current_salary')
        // ->whereIn('b.as_unit_id', [8])
        ->leftJoin('hr_benefits AS a', function($q){
            $q->on('a.ben_as_id', 'b.associate_id');
        })
        ->where('as_status', '!=', 0)
        ->get();
        // return $getBasic;
        $getIncrement = DB::table('hr_increment')
        ->get()
        ->keyBy('associate_id')
        ->toArray();

        $count = 0;
        $macth = [];
        foreach ($getBasic as $key => $info) {
            foreach ($getIncrement as $key => $value) {
                if($info->associate_id == $value->associate_id && (($value->current_salary+$value->increment_amount) > $info->ben_current_salary)){

                    $value->ben_current_salary = $info->ben_current_salary;
                    $value->as_unit_id = $info->as_unit_id;
                    $macth[] = $value;

                }
            }
        }

        $tomacth = [];
        return $macth;
        foreach ($macth as $key1 => $val) {
            $ben = DB::table('hr_benefits as b')
                            ->leftJoin('hr_as_basic_info as a','a.associate_id','b.ben_as_id')
                            ->where('a.associate_id', $val->associate_id)
                            ->first();
            if($ben != null){
                $up['ben_current_salary'] = ($val->current_salary + $val->increment_amount);
                $up['ben_basic'] = ceil(($up['ben_current_salary']-1850)/1.5);
                $up['ben_house_rent'] = $up['ben_current_salary'] -1850 - $up['ben_basic'];

                if($ben->ben_bank_amount > 0){
                    $up['ben_bank_amount'] = $up['ben_current_salary'];
                    $up['ben_cash_amount'] = 0;
                }else{
                    $up['ben_cash_amount'] = $up['ben_current_salary'];
                    $up['ben_bank_amount'] = 0;
                }
                $tomacth[] = $up;
                //$exist[$key1] = DB::table('hr_benefits')->where('ben_id', $ben->ben_id)->update($up);
            }
        }
        return ($exist);
    }
    
    public function incrementMarge()
    {
        $getIncrement = DB::table('hr_increment')
        ->select('associate_id', 'increment_type', 'applied_date', 'eligible_date', DB::raw('COUNT(*) AS count'))
        ->groupBy(['associate_id', 'increment_type', 'applied_date', 'eligible_date'])
        ->having('count', '>', 1)
        ->get();
        $increment = [];
        foreach ($getIncrement as $key => $value) {
            $increment[] = DB::table('hr_increment')
            ->select('associate_id', 'applied_date', DB::raw('sum(increment_amount) as amount'), DB::raw('MAX(id) AS maxid'), DB::raw('MIN(id) AS minid'))
            ->where('associate_id', $value->associate_id)
            ->where('applied_date', $value->applied_date)
            ->groupBy('associate_id')
            ->first();
        }

        foreach ($increment as $key1 => $va) {
            DB::table("hr_increment")
            ->where('associate_id', $va->associate_id)
            ->where('id', $va->maxid)
            ->update([
                'increment_amount' => $va->amount
            ]);

            DB::table('hr_increment')
            ->where('id', $va->minid)
            ->delete();
        }
        return 'success';
    }
    public function checkHoliday(){
        // $getBasic = DB::table('hr_as_basic_info AS b')
        // ->select('b.associate_id', 'b.shift_roaster_status')
        // ->where('b.shift_roaster_status', 0)
        // //->whereIn('b.as_status', [1,6])
        // ->whereIn('b.as_unit_id', [1,4,5])
        // ->pluck('associate_id');
        // $hoaster = DB::table('holiday_roaster')
        // ->where('date', '2021-04-02')
        // ->whereIn('as_id', $getBasic)
        // ->where('remarks', 'General')
        // ->delete();
        // return ($hoaster);
        $getEmployee = DB::table('hr_as_basic_info')->where('associate_id', '10F020020C')->first();

        $firstDateMonth = '2021-04-01';
        $lastDateMonth = '2021-04-30';
        $month = '04';
        $year = 2021;
        $yearMonth = $year.'-'.$month;
        $empdoj = $getEmployee->as_doj;
        $empdojMonth = date('Y-m', strtotime($getEmployee->as_doj));
        $empdojDay = date('d', strtotime($getEmployee->as_doj));
        $tableName = get_att_table($getEmployee->as_unit_id);

        $rosterStatus = HolidayRoaster::select('remarks','date')
        ->where('year', $year)
        ->where('month', $month)
        ->where('as_id', $getEmployee->associate_id)
        ->where('date','>=', $firstDateMonth)
        ->where('date','<=', $lastDateMonth)
        ->get();
        $rosterDate = collect($rosterStatus)->groupBy('remarks', true)->map(function($q){
            return collect($q)->pluck('date');
        });

        $plannerDate = [];
        if($getEmployee->shift_roaster_status == 0){
            $query = YearlyHolyDay::select('hr_yhp_open_status', 'hr_yhp_dates_of_holidays')
                ->where('hr_yhp_unit', $getEmployee->as_unit_id)
                ->where('hr_yhp_dates_of_holidays','>=', $firstDateMonth)
                ->where('hr_yhp_dates_of_holidays','<=', $lastDateMonth);
                if($empdojMonth == $yearMonth){
                    $query->where('hr_yhp_dates_of_holidays','>=', $empdoj);
                }

            $plannerStatus = $query->get();
            $plannerDate = collect($plannerStatus)->groupBy('hr_yhp_open_status', true)->map(function($q){
                return collect($q)->pluck('hr_yhp_dates_of_holidays');
            });
        }

        // Planner List
        $plannerHoliday = isset($plannerDate[0])?$plannerDate[0]->toArray():[];
        $plannerGeneral = isset($plannerDate[1])?$plannerDate[1]->toArray():[];
        $plannerOT = isset($plannerDate[2])?$plannerDate[2]->toArray():[];
        // Roster List
        $rosterHoliday = isset($rosterDate['Holiday'])?$rosterDate['Holiday']->toArray():[];
        $rosterHoliday = array_diff($rosterHoliday, $plannerHoliday);

        $rosterGeneral = isset($rosterDate['General'])?$rosterDate['General']->toArray():[];
        $rosterGeneral = array_diff($rosterGeneral, $plannerGeneral);

        $rosterOT = isset($rosterDate['OT'])?$rosterDate['OT']->toArray():[];
        $rosterOT = array_diff($rosterOT, $plannerOT);

        // get Holiday 
        $plannerHoliday = array_diff($plannerHoliday, $rosterGeneral);
        $plannerHoliday = array_diff($plannerHoliday, $rosterOT);
        $holidayMerge = array_merge($rosterHoliday, $plannerHoliday);
        $getHoliday = array_unique($holidayMerge);

        // get General
        // $plannerGeneral = array_diff($plannerGeneral, $rosterHoliday);
        // $plannerGeneral = array_diff($plannerGeneral, $rosterOT);
        // $generalMerge = array_merge($rosterGeneral, $plannerGeneral);
        // $getGeneral = array_unique($generalMerge);

        // get OT 
        $plannerOT = array_diff($plannerOT, $rosterHoliday);
        $plannerOT = array_diff($plannerOT, $rosterGeneral);
        $otMerge = array_merge($rosterOT, $plannerOT);
        $getOT = array_unique($otMerge);
        if(count($getOT)){
            $attDate = DB::table($tableName)
            ->where('as_id', $getEmployee->as_id)
            ->whereIn('in_date', $getOT)
            ->pluck('in_date');
            $getOT = array_diff($getOT, $attDate->toArray());
        }

        $holidayCount = count($getHoliday) + count($getOT);
        $holidayCount = $holidayCount < 0 ? 0:$holidayCount;
        return $holidayCount;
        // dd($plannerHoliday, $plannerGeneral, $plannerOT);
        dd($rosterHoliday, $rosterGeneral, $rosterOT);

        

        $rosterOTCount = HolidayRoaster::where('year', $year)
        ->where('month', $month)
        ->where('as_id', $getEmployee->associate_id)
        ->where('date','>=', $firstDateMonth)
        ->where('date','<=', $lastDateMonth)
        ->where('remarks', 'OT')
        ->get();
        $rosterOtData = $rosterOTCount->pluck('date');

        $otDayCount = 0;
        $totalOt = count($rosterOTCount);
        // return $rosterOTCount;
        foreach ($rosterOTCount as $otc) {
            $checkAtt = DB::table($tableName)
            ->where('as_id', $getEmployee->as_id)
            ->where('in_date', $otc->date)
            ->first();
            if($checkAtt != null){
                $otDayCount += 1;
            }
        }

        if($getEmployee->shift_roaster_status == 1){
            // check holiday roaster employee
            $getHoliday = HolidayRoaster::where('year', $year)
            ->where('month', $month)
            ->where('as_id', $getEmployee->associate_id)
            ->where('date','>=', $firstDateMonth)
            ->where('date','<=', $lastDateMonth)
            ->where('remarks', 'Holiday')
            ->count();
            $getHoliday = $getHoliday + ($totalOt - $otDayCount);
        }else{
            // check holiday roaster employee
            $RosterHolidayCount = HolidayRoaster::where('year', $year)
            ->where('month', $month)
            ->where('as_id', $getEmployee->associate_id)
            ->where('date','>=', $firstDateMonth)
            ->where('date','<=', $lastDateMonth)
            ->where('remarks', 'Holiday')
            ->count();
            // check General roaster employee
            $RosterGeneralCount = HolidayRoaster::where('year', $year)
            ->where('month', $month)
            ->where('as_id', $getEmployee->associate_id)
            ->where('date','>=', $firstDateMonth)
            ->where('date','<=', $lastDateMonth)
            ->where('remarks', 'General')
            ->count();
            
            // check holiday shift employee
            $query = YearlyHolyDay::
                where('hr_yhp_unit', $getEmployee->as_unit_id)
                ->where('hr_yhp_dates_of_holidays','>=', $firstDateMonth)
                ->where('hr_yhp_dates_of_holidays','<=', $lastDateMonth)
                ->where('hr_yhp_open_status', 0);
                if($empdojMonth == $yearMonth){
                    $query->where('hr_yhp_dates_of_holidays','>=', $empdoj);
                }

                if(count($rosterOtData) > 0){
                    $query->whereNotIn('hr_yhp_dates_of_holidays', $rosterOtData);
                }
            $shiftHolidayCount = $query->count();
            // OT check 
            $queryOt = YearlyHolyDay::
                where('hr_yhp_unit', $getEmployee->as_unit_id)
                ->where('hr_yhp_dates_of_holidays','>=', $firstDateMonth)
                ->where('hr_yhp_dates_of_holidays','<=', $lastDateMonth)
                ->where('hr_yhp_open_status', 2);
                if($empdojMonth == $yearMonth){
                    $query->where('hr_yhp_dates_of_holidays','>=', $empdoj);
                }
                
                if(count($rosterOtData) > 0){
                    $queryOt->whereNotIn('hr_yhp_dates_of_holidays', $rosterOtData);
                }
            $getShiftOt = $queryOt->get();
            $shiftOtCount = $getShiftOt->count();
            $shiftOtDayCout = 0;
            foreach ($getShiftOt as $shiftOt) {
                $checkAtt = DB::table($tableName)
                ->where('as_id', $getEmployee->as_id)
                ->where('in_date', $shiftOt->hr_yhp_dates_of_holidays)
                ->first();
                if($checkAtt != null){
                    $shiftOtDayCout += 1;
                }
            }
            
            $shiftHolidayCount = $shiftHolidayCount + ($totalOt - $otDayCount) + ($shiftOtCount - $shiftOtDayCout);

            if($RosterHolidayCount > 0 || $RosterGeneralCount > 0){
                $getHoliday = ($RosterHolidayCount + $shiftHolidayCount) - $RosterGeneralCount;
            }else{
                $getHoliday = $shiftHolidayCount;
            }
        }
        $getHoliday = $getHoliday < 0 ? 0:$getHoliday;
        return $getHoliday;
    }
    
    public function getAttCheck()
    {
       
        $getData = [];

        $getEmployee = DB::table('hr_as_basic_info')
        ->whereIn('as_id', $getData)
        ->select('as_name', 'as_oracle_code', 'as_id')
        ->get()
        ->keyBy('as_id');

        $getAtt = DB::table('hr_attendance_ceil AS b')
        ->select('b.*', DB::raw('(TIMESTAMPDIFF(minute, in_time, out_time) - s.hr_shift_break_time) as hourDuration'))
        ->leftJoin('hr_shift AS s', 'b.hr_shift_code', 's.hr_shift_code')
        ->whereIn('b.as_id', $getData)
        ->where('b.in_date', '>=', '2021-03-20')
        ->where('b.in_date', '<=', '2021-03-25')
        ->orderBy('b.in_date', 'asc')
        ->get();

        $d = [];
        foreach ($getAtt as $att) {
            $d[] = array(
                'Oracle Id' => $getEmployee[$att->as_id]->as_oracle_code,
                'Name' => $getEmployee[$att->as_id]->as_name,
                'Date' =>  date('m/d/Y', strtotime($att->in_date)),
                'In Time' => date('H:i:s', strtotime($att->in_time)),
                'Out Time' => date('H:i:s', strtotime($att->out_time)),
                'Working Hour' => round($att->hourDuration/60, 2)
            );
        }
        return (new FastExcel(collect($d)))->download('Attendance History.xlsx');
        return $getAtt;
    }
    
    public function holidayAttCheck()
    {

        $getEmployee = DB::table('hr_as_basic_info')
        ->whereIn('as_unit_id', [8])
        ->where('as_status', 1)
        // ->where('as_location', 9)
        ->where('shift_roaster_status', 1)
        ->select('associate_id', 'as_id', 'as_unit_id')
        ->get();
        $employeeKey = collect($getEmployee)->pluck('associate_id');
        $HolidayRoaster = HolidayRoaster::
        where('year', 2021)
        ->where('month', '04')
        ->whereIn('as_id', $employeeKey)
        ->where('remarks', 'Holiday')
        ->get()
        ->groupBy('as_id', true);
        // return $employeeKey;
        $data = [];
        // return $HolidayRoaster;
        foreach ($getEmployee as $key => $va) {
            //if(isset($HolidayRoaster[$va->associate_id])){
            foreach ($HolidayRoaster[$va->associate_id] as $key => $value) {
                // return $va->as_id;
                $dat = DB::table('hr_attendance_cew')
                    ->where('in_date', $value->date)
                    ->where('as_id', $va->as_id)
                    ->first();
                    
                if($dat != null){
                    $data[$va->associate_id] = $dat;
                }
            }
            //}
        }
        // }
        return $data;
        
        $getEmployee = DB::table('hr_as_basic_info')
        ->whereIn('as_unit_id', [3])
        ->where('as_status', 1)
        ->where('shift_roaster_status', 0)
        ->select('associate_id', 'as_id', 'as_unit_id')
        ->get();

        $data = [];
        $roasterData = YearlyHolyDay::
        whereIn('hr_yhp_unit', [3])
        ->where('hr_yhp_dates_of_holidays','>=', '2021-03-01')
        ->where('hr_yhp_dates_of_holidays','<=', '2021-03-31')
        ->where('hr_yhp_open_status', 0)
        ->get();
            foreach ($getEmployee as $key => $va) {

                if(count($roasterData) > 0){
                    foreach ($roasterData as $key => $value) {
                        // return $va->as_id;
                        $dat = DB::table('hr_attendance_aql')
                            ->where('in_date', $value->hr_yhp_dates_of_holidays)
                            ->where('as_id', $va->as_id)
                            ->first();
                            
                        if($dat != null){
                            $data[$va->associate_id] = $dat;
                        }
                    }
                    
                }
                
            }
        // }
        //return $data;
            $fj = [];
            foreach ($data as $key => $value) {
                $fd = HolidayRoaster::select('date','remarks')
                ->where('as_id', $key)
                ->where('date', $value->in_date)
                ->where('remarks', '!=', 'General')
                ->first();
                if($fd == null){
                    $fj[$key] = $value;
                }
            }
        return $fj;
        $roasterData = HolidayRoaster::select('date','remarks')
                ->where('year', $year)
                ->where('month', $month)
                ->where('as_id', $getEmployee->associate_id)
                ->where('date','>=', $firstDateMonth)
                ->where('date','<=', $lastDateMonth)
                ->get();

        $rosterOtData = collect($roasterData)
            ->where('remarks', 'OT')
            ->pluck('date');

        $otDayCount = 0;
        $totalOt = count($rosterOtData);
        // return $rosterOTCount;
        $otDayCount = DB::table($this->tableName)
            ->where('as_id', $getEmployee->as_id)
            ->whereIn('in_date', $rosterOtData)
            ->count();


        if($getEmployee->shift_roaster_status == 1){
            // check holiday roaster employee
            $getHoliday = collect($roasterData)
                ->where('remarks', 'Holiday')
                ->count();
            $getHoliday = $getHoliday + ($totalOt - $otDayCount);
        }else{
            // check holiday roaster employee
            $RosterHolidayCount = collect($roasterData)
                ->where('remarks', 'Holiday')
                ->count();
            // check General roaster employee
            $RosterGeneralCount = collect($roasterData)
                ->where('remarks', 'General')
                ->count();
            
            // check holiday shift employee
            $query = YearlyHolyDay::
                where('hr_yhp_unit', $getEmployee->as_unit_id)
                ->where('hr_yhp_dates_of_holidays','>=', $firstDateMonth)
                ->where('hr_yhp_dates_of_holidays','<=', $lastDateMonth)
                ->where('hr_yhp_open_status', 0);
                if($empdojMonth == $yearMonth){
                    $query->where('hr_yhp_dates_of_holidays','>=', $empdoj);
                }

                if(count($rosterOtData) > 0){
                    $query->whereNotIn('hr_yhp_dates_of_holidays', $rosterOtData);
                }
            $shiftHolidayCount = $query->count();
            // OT check 
            $queryOt = YearlyHolyDay::
                where('hr_yhp_unit', $getEmployee->as_unit_id)
                ->where('hr_yhp_dates_of_holidays','>=', $firstDateMonth)
                ->where('hr_yhp_dates_of_holidays','<=', $lastDateMonth)
                ->where('hr_yhp_open_status', 2);
                if($empdojMonth == $yearMonth){
                    $query->where('hr_yhp_dates_of_holidays','>=', $empdoj);
                }
                
                if(count($rosterOtData) > 0){
                    $queryOt->whereNotIn('hr_yhp_dates_of_holidays', $rosterOtData);
                }
            $getShiftOt = $queryOt->get();
            $shiftOtCount = $getShiftOt->count();
            $shiftOtDayCout = 0;

            foreach ($getShiftOt as $shiftOt) {
                $checkAtt = DB::table($this->tableName)
                ->where('as_id', $getEmployee->as_id)
                ->where('in_date', $shiftOt->hr_yhp_dates_of_holidays)
                ->first();
                if($checkAtt != null){
                    $shiftOtDayCout += 1;
                }
            }
            
            $shiftHolidayCount = $shiftHolidayCount + ($totalOt - $otDayCount) + ($shiftOtCount - $shiftOtDayCout);

            if($RosterHolidayCount > 0 || $RosterGeneralCount > 0){
                $getHoliday = ($RosterHolidayCount + $shiftHolidayCount) - $RosterGeneralCount;
            }else{
                $getHoliday = $shiftHolidayCount;
            }
        }

        $getHoliday = $getHoliday < 0 ? 0:$getHoliday;
    }
    public function extraCheck($value='')
    {
        $section = section_by_id();
        $department = department_by_id();

        $getEmployee = DB::table('hr_attendance_mbm AS m')
        ->join('hr_as_basic_info AS b', 'm.as_id', 'b.as_id')
        ->whereIn('m.in_date', ['2021-04-09', '2021-04-23'])
        ->where('b.as_ot', 1)
        ->where('m.ot_hour', 0)
        ->get();
        return $getEmployee;
        $d = [];
        foreach ($getEmployee as $att) {
            $d[] = array(
                'Associate Id' => $att->associate_id,
                'Name' => $att->as_name,
                'DOJ' => $att->as_doj,
                'Department' => $department[$att->as_department_id]['hr_department_name']??'',
                'Section' => $section[$att->as_section_id]['hr_section_name']??''
            );
            
        }
        // $check = DB::table('hr_attendance_mbm AS a')
        // ->select('a.as_id', 'b.associate_id', 'b.as_name', 'b.as_section_id', 'b.as_department_id', DB::raw('COUNT(*) AS count'))
        // ->whereIn('a.in_date', ['2021-03-29', '2021-03-30'])
        // // ->where('a.as_id', 8958)
        // ->leftJoin('hr_as_basic_info AS b', function($q){
        //     $q->on('b.as_id', 'a.as_id');
        // })
        // ->groupBy('a.as_id')
        // ->get();

        // $check = DB::table('hr_attendance_mbm AS a')
        // ->select('a.as_id', 'b.associate_id', 'b.as_name', 'b.as_section_id', 'b.as_department_id', DB::raw('COUNT(*) AS count'))
        // ->where('a.hr_shift_code', 'N')
        // ->whereIn('a.in_date', ['2021-03-28'])
        // // ->where('b.as_department_id', 67)
        // ->leftJoin('hr_as_basic_info AS b', function($q){
        //     $q->on('b.as_id', 'a.as_id');
        // })
        // ->groupBy('a.as_id')
        // ->pluck('a.as_id');
        // $acheck = DB::table('hr_attendance_mbm AS a')
        // ->select('a.as_id', 'b.associate_id', 'b.as_name', 'b.as_section_id', 'b.as_department_id', DB::raw('COUNT(*) AS count'))
        // ->whereIn('a.in_date', ['2021-03-29'])
        // ->whereIn('a.as_id',$check)
        // ->leftJoin('hr_as_basic_info AS b', function($q){
        //     $q->on('b.as_id', 'a.as_id');
        // })
        // ->groupBy('a.as_id')
        // ->get();
        // $check = DB::table('holiday_roaster AS a')
        // ->select('a.as_id', 'b.associate_id', 'b.as_name', 'b.as_section_id', 'b.as_department_id', DB::raw('COUNT(*) AS count'))
        // // ->select('as_id', DB::raw('COUNT(*) AS count'))
        // ->whereIn('a.date', ['2021-03-29', '2021-03-30'])
        // ->where('a.comment', 'Shab-e-Barat')
        // ->leftJoin('hr_as_basic_info AS b', function($q){
        //     $q->on('b.associate_id', 'a.as_id');
        // })
        // ->groupBy('as_id')
        // ->get();

        // $d = [];
        // foreach ($check as $att) {
        //     if($att->count == 2){
        //         $d[] = array(
        //             'Associate Id' => $att->associate_id,
        //             'Name' => $att->as_name,
        //             'Department' => $department[$att->as_department_id]['hr_department_name']??'',
        //             'Section' => $section[$att->as_section_id]['hr_section_name']??''
        //         );
        //     }
        // }

        return (new FastExcel(collect($d)))->download('general 02.xlsx');
        return ($check);
    }
    
    public function addRocket(){
        
            
        
        $data = array(
            '21F113140N' => array('Name' => 'MD. BABUL MIA', 'Rocket Account Number' => '019571036953'),
            '21F112609N' => array('Name' => 'MST. JAKIYA AKTER', 'Rocket Account Number' => '019116524089'),
            '21F113252N' => array('Name' => 'MD. SHAMIM', 'Rocket Account Number' => '019169340300'),
            '21F000624A' => array('Name' => 'Sanjit Kumar', 'Rocket Account Number' => '017238245894'),
            '21F113456N' => array('Name' => 'MD. SHOHANUR RAHMAN', 'Rocket Account Number' => '016080851772'),
            '21F113457N' => array('Name' => 'SHANU AKTER PRIYA', 'Rocket Account Number' => '019168890598'),
            '21F112702N' => array('Name' => 'MD. MOMIN MIA', 'Rocket Account Number' => '017831516647'),
            '21F112961N' => array('Name' => 'MD. JUWEL SHEIKH', 'Rocket Account Number' => '017783590995'),
            '21F112600N' => array('Name' => 'MD. SUMON MIA', 'Rocket Account Number' => '017844174508'),
            '21F112971N' => array('Name' => 'POLASH CHANDRA SARKER', 'Rocket Account Number' => '017738302069'),
            '21F113121N' => array('Name' => 'JUNAYED', 'Rocket Account Number' => '017513621614'),
            '21F113138N' => array('Name' => 'MD. RAJON', 'Rocket Account Number' => '019108851795'),
            '21F113180N' => array('Name' => 'BRISTI AKTER', 'Rocket Account Number' => '017039897169'),
            '21F113229N' => array('Name' => 'FATEMA', 'Rocket Account Number' => '017998864802'),
            '21F113433N' => array('Name' => 'MST. TANIA', 'Rocket Account Number' => '019796351064'),
            '21F113498N' => array('Name' => 'MD. KANCHAN MRIDHA', 'Rocket Account Number' => '018617977821'),
            '21F112437N' => array('Name' => 'MD. SHARIFUL ISLAM', 'Rocket Account Number' => '019095655767'),
            '21F112508N' => array('Name' => 'HRIDOY AHMMED', 'Rocket Account Number' => '017548739049'),
            '21F112509N' => array('Name' => 'ATIQUR RAHMAN', 'Rocket Account Number' => '019801126982'),
            '21F112515N' => array('Name' => 'MD.ABDUL KADER ISLAM', 'Rocket Account Number' => '017961176391'),
            '21F112517N' => array('Name' => 'MD.MANIK HOSSAIN', 'Rocket Account Number' => '017062384395'),
            '21F112736N' => array('Name' => 'MD. MIZAN', 'Rocket Account Number' => '017586638741'),
            '21F112775N' => array('Name' => 'MD. AJIM UDDIN', 'Rocket Account Number' => '013066646250'),
            '21F112779N' => array('Name' => 'TAUFIK NOOR', 'Rocket Account Number' => '016453338662'),
            '21F112993N' => array('Name' => 'PARUL', 'Rocket Account Number' => '015171678713'),
            '21F113153N' => array('Name' => 'MD. JULHAS', 'Rocket Account Number' => '016242351555'),
            '21F113626N' => array('Name' => 'MST. SHATHI AKTER', 'Rocket Account Number' => '017775697570'),
            '21F112447N' => array('Name' => 'TALEB', 'Rocket Account Number' => '019877152392'),
            '21F112550N' => array('Name' => 'SAMIM MIA', 'Rocket Account Number' => '015525759952'),
            '21F112554N' => array('Name' => 'MD. HAFIZUR RAHMAN', 'Rocket Account Number' => '017453988701'),
            '21F112559N' => array('Name' => 'MST. TASLIMA BEGUM', 'Rocket Account Number' => '017542966355'),
            '21F112602N' => array('Name' => 'MOST. REYA MONI', 'Rocket Account Number' => '013082270658'),
            '21F113222N' => array('Name' => 'MST. JOSNA', 'Rocket Account Number' => '018622885085'),
            '21F113225N' => array('Name' => 'MD. RUHUL AMIN', 'Rocket Account Number' => '017860736435'),
            '21F113428N' => array('Name' => 'OPOLA', 'Rocket Account Number' => '017047418792'),
            '21F113621N' => array('Name' => 'MST. ASMA KHATUN', 'Rocket Account Number' => '019565018965'),
            '21F112738N' => array('Name' => 'MD. JASHIM', 'Rocket Account Number' => '018668113144'),
            '21F112957N' => array('Name' => 'MST. SHIRIN AKTAR', 'Rocket Account Number' => '019797585931'),
            '21F113228N' => array('Name' => 'SALMA AKTER', 'Rocket Account Number' => '019273861569'),
            '21F113429N' => array('Name' => 'MST. BEAUTY AKTER', 'Rocket Account Number' => '013102307812'),
            '21F113444N' => array('Name' => 'MST. RONJONA KHATUN', 'Rocket Account Number' => '017455276420'),
            '21F112747N' => array('Name' => 'MD. SHORIFUL ISLAM', 'Rocket Account Number' => '019251960432'),
            '21F112566N' => array('Name' => 'MST. ROJINA AKHTER', 'Rocket Account Number' => '017914206595'),
            '21F112610N' => array('Name' => 'NADIRA AKTER', 'Rocket Account Number' => '017577977146'),
            '21F112626N' => array('Name' => 'RESHMI AKTER', 'Rocket Account Number' => '019266198559'),
            '21F112714N' => array('Name' => 'SHAHNAJ', 'Rocket Account Number' => '019274859159'),
            '21F112755N' => array('Name' => 'MST. ALPONA KHATUN', 'Rocket Account Number' => '017030278800'),
            '21F112974N' => array('Name' => 'SHIKHA AKTAR', 'Rocket Account Number' => '019745288030'),
            '21F112991N' => array('Name' => 'MST. RIA', 'Rocket Account Number' => '018481063370'),
            '21F113210N' => array('Name' => 'MD. ALIM', 'Rocket Account Number' => '019416236497'),
            '21F113221N' => array('Name' => 'MD. HANIF', 'Rocket Account Number' => '019936709462'),
            '21F112440N' => array('Name' => 'MAJEDA AKTER', 'Rocket Account Number' => '019252259087'),
            '21F112561N' => array('Name' => 'MST. GOLAPI BEGUM', 'Rocket Account Number' => '017788486549'),
            '21F112570N' => array('Name' => 'TAMANNA AKTER', 'Rocket Account Number' => '019597636184'),
            '21F112575N' => array('Name' => 'MD. ALAK JANDAR', 'Rocket Account Number' => '016425543477'),
            '21F112604N' => array('Name' => 'MST. SHARIFA BEGUM', 'Rocket Account Number' => '019550814393'),
            '21F112615N' => array('Name' => 'SHORNA', 'Rocket Account Number' => '017746981481'),
            '21F112621N' => array('Name' => 'PAKHI', 'Rocket Account Number' => '017602238510'),
            '21F112660N' => array('Name' => 'SUMI', 'Rocket Account Number' => '013225557163'),
            '21F112661N' => array('Name' => 'MOSSAMAT SAMSUN NAHAR', 'Rocket Account Number' => '019720553521'),
            '21F112776N' => array('Name' => 'SALMA', 'Rocket Account Number' => '019050266533'),
            '21F112819N' => array('Name' => 'MD. RUBEL', 'Rocket Account Number' => '019595372098'),
            '21F112980N' => array('Name' => 'MD. PARVEZ HAWLADER', 'Rocket Account Number' => '019492060444'),
            '21F113216N' => array('Name' => 'MST. SALMA KHATUN', 'Rocket Account Number' => '013139458337'),
            '21F113219N' => array('Name' => 'ARAFAT HOSSAIN SUMON', 'Rocket Account Number' => '017392764927'),
            '21F113465N' => array('Name' => 'HUSNA', 'Rocket Account Number' => '017588038263'),
            '21F112446N' => array('Name' => 'MST. SUMI KHATUN', 'Rocket Account Number' => '013149965350'),
            '21F112552N' => array('Name' => 'AKHI AKTER', 'Rocket Account Number' => '019177534950'),
            '21F112617N' => array('Name' => 'HELENA', 'Rocket Account Number' => '018849134832'),
            '21F112997N' => array('Name' => 'LAIZU AKTER', 'Rocket Account Number' => '017392550229'),
            '21F112438N' => array('Name' => 'MD. KHAIRUL ISLAM', 'Rocket Account Number' => '018909516647'),
            '21F112556N' => array('Name' => 'MST. JANNATUL FERDOUS', 'Rocket Account Number' => '019191651138'),
            '21F112571N' => array('Name' => 'MD. RAKIBUL HASAN', 'Rocket Account Number' => '019216739657'),
            '21F113001N' => array('Name' => 'MD. JAHIDUL ISLAM BAPPI', 'Rocket Account Number' => '019971383008'),
            '21F113274N' => array('Name' => 'PARVIN', 'Rocket Account Number' => '019570225887'),
            '21F113213N' => array('Name' => 'MST. BINA KHATUN', 'Rocket Account Number' => '017448287497'),
            '21E111952N' => array('Name' => 'ALEYA', 'Rocket Account Number' => '017745049760'),
            '21F112436N' => array('Name' => 'CHAMPA AKTER', 'Rocket Account Number' => '019232139151'),
            '21F112450N' => array('Name' => 'JAWEL', 'Rocket Account Number' => '019930486239'),
            '21F112551N' => array('Name' => 'MST. SELINA BEGUM', 'Rocket Account Number' => '016811183645'),
            '21F112574N' => array('Name' => 'MD. MAHAMUDUL', 'Rocket Account Number' => '017998276884'),
            '21F112598N' => array('Name' => 'MST. AYESHA', 'Rocket Account Number' => '019074490231'),
            '21F112599N' => array('Name' => 'PAPIA AKTAR PRIA', 'Rocket Account Number' => '017607453960'),
            '21F112740N' => array('Name' => 'BOBITA', 'Rocket Account Number' => '017975398454'),
            '21F112995N' => array('Name' => 'SULTANA PARVEEN', 'Rocket Account Number' => '018395318360'),
            '21F113217N' => array('Name' => 'SHOFIQUL ISLAM', 'Rocket Account Number' => '019955586858'),
            '21F113289N' => array('Name' => 'SHAPNA AKTER', 'Rocket Account Number' => '019273856711'),
            '21F113432N' => array('Name' => 'REHANA BEGUM', 'Rocket Account Number' => '019536946310'),
            '21F113458N' => array('Name' => 'SUMA AKTER', 'Rocket Account Number' => '018762005901'),
            '21F113178N' => array('Name' => 'MST. SHARMIN AKTER', 'Rocket Account Number' => '017468019651'),
            '21F112444N' => array('Name' => 'MST. RUKIYA AKTER', 'Rocket Account Number' => '018107588747'),
            '21F112638N' => array('Name' => 'MD. MOJAHID', 'Rocket Account Number' => '013114774694'),
            '21F112966N' => array('Name' => 'BILKIS AKTER', 'Rocket Account Number' => '019222896456'),
            '21F112988N' => array('Name' => 'BITHI AKTER', 'Rocket Account Number' => '016118221939'),
            '21F113231N' => array('Name' => 'RINA BEGUM', 'Rocket Account Number' => '016443302703'),
            '21F113232N' => array('Name' => 'FAHIMA AKTER BITHI', 'Rocket Account Number' => '017062408283'),
            '21F112531N' => array('Name' => 'MD. RIFAT AHMMED', 'Rocket Account Number' => '013169721769'),
            '21F112983N' => array('Name' => 'MST. SURAYA AKTER', 'Rocket Account Number' => '017808634472'),
            '21F113502N' => array('Name' => 'JESMIN AKTER', 'Rocket Account Number' => '019148679188'),
            '21F113694N' => array('Name' => 'MD. SHAH  ALAM', 'Rocket Account Number' => '017999251423'),
            '21E111767N' => array('Name' => 'MD. RIPON MOLLA', 'Rocket Account Number' => '016428193955'),
            '21F112503N' => array('Name' => 'LIMA BEGUM', 'Rocket Account Number' => '019178925255'),
            '21F112532N' => array('Name' => 'ECNUR RAHMAN', 'Rocket Account Number' => '013063565307'),
            '21F112567N' => array('Name' => 'SIMA BEGUM', 'Rocket Account Number' => '019295414760'),
            '21F112572N' => array('Name' => 'SHIPON SHIKDER', 'Rocket Account Number' => '017805354924'),
            '21F112613N' => array('Name' => 'MST. FATEMA BEGUM', 'Rocket Account Number' => '019256257849'),
            '21F112637N' => array('Name' => 'SHAHANAZ AKTER', 'Rocket Account Number' => '019950939064'),
            '21F112648N' => array('Name' => 'MD. BABUL SARDAR', 'Rocket Account Number' => '019413952532'),
            '21F112649N' => array('Name' => 'ROKEYA', 'Rocket Account Number' => '017483236721'),
            '21F112699N' => array('Name' => 'MD. MIZAN MIA', 'Rocket Account Number' => '019267368733'),
            '21F112707N' => array('Name' => 'DULAL MIA', 'Rocket Account Number' => '017251571257'),
            '21F112720N' => array('Name' => 'MD. AJMAL HOSSAIN', 'Rocket Account Number' => '017631929197'),
            '21F112721N' => array('Name' => 'MD. ABUL HOSSAIN', 'Rocket Account Number' => '013071072117'),
            '21F112768N' => array('Name' => 'SUMON AZAD', 'Rocket Account Number' => '017946426192'),
            '21F112818N' => array('Name' => 'JIBON MIA', 'Rocket Account Number' => '016376898403'),
            '21F112821N' => array('Name' => 'NAZMUN NAHAR NARGIS', 'Rocket Account Number' => '019761230945'),
            '21F112823N' => array('Name' => 'MD. ABDUL MANNAN PRAMANIK', 'Rocket Account Number' => '017005559521'),
            '21F112959N' => array('Name' => 'MD. REZAUL RAHMAN', 'Rocket Account Number' => '019216739913'),
            '21F113034N' => array('Name' => 'MD. IBRAHIM HOSSAIN', 'Rocket Account Number' => '019902043628'),
            '21F113038N' => array('Name' => 'MD. ISLAM', 'Rocket Account Number' => '017548742155'),
            '21F113136N' => array('Name' => 'SHOHAG MIA', 'Rocket Account Number' => '017872562914'),
            '21F501689O' => array('Name' => 'MD. ZAKARIA HOSSAIN', 'Rocket Account Number' => '017609048349'),
            '21F065216K' => array('Name' => 'MD. SOBUJ MIA', 'Rocket Account Number' => '019252560630'),
            '21F113218N' => array('Name' => 'SHAKIL MOLLA', 'Rocket Account Number' => '019236753159'),
            '21F113226N' => array('Name' => 'MST. SUFIA BEGUM', 'Rocket Account Number' => '019026120019'),
            '21F113230N' => array('Name' => 'MST. MAZEDA KHATUN', 'Rocket Account Number' => '017461794279'),
            '21F113353N' => array('Name' => 'MD. SHAMIM', 'Rocket Account Number' => '014097336399'),
            '21F501737O' => array('Name' => 'MD. AKHTAR HOSSAIN', 'Rocket Account Number' => '017432643418'),
            '21F113451N' => array('Name' => 'MST. NAFUJA KHATUN', 'Rocket Account Number' => '014038036227'),
            '21F113462N' => array('Name' => 'MST. RANU', 'Rocket Account Number' => '019833212260'),
            '21F113581N' => array('Name' => 'IBRAHIM', 'Rocket Account Number' => '019330914547'),
            '21F113582N' => array('Name' => 'MD. FAJLUL HAQUE', 'Rocket Account Number' => '019492566487'),
            '21F112502N' => array('Name' => 'ARMAN MIA', 'Rocket Account Number' => '018757024503'),
            '21E111752N' => array('Name' => 'ANJUARA KHATUN', 'Rocket Account Number' => '017037458777'),
            '21F112439N' => array('Name' => 'MD. IMRAN HOSSAIN', 'Rocket Account Number' => '018704965304'),
            '21F112565N' => array('Name' => 'NASIMA', 'Rocket Account Number' => '017658762227'),
            '21F112752N' => array('Name' => 'MST. POLY AKTER', 'Rocket Account Number' => '019898024904'),
            '21F112968N' => array('Name' => 'MARINA AKTER', 'Rocket Account Number' => '018162892497'),
            '21F113431N' => array('Name' => 'MST. JHINU BEGUM', 'Rocket Account Number' => '017424116391'),
            '21F113577N' => array('Name' => 'MST. IRANI AKTER', 'Rocket Account Number' => '017576041172'),
            '21F113416N' => array('Name' => 'MST. TASLIMA KHATUN', 'Rocket Account Number' => '017930928727'),
            '21F112625N' => array('Name' => 'MD. AL AMIN KHAN', 'Rocket Account Number' => '017448839820'),
            '21F113208N' => array('Name' => 'JERIN KHATUN', 'Rocket Account Number' => '019647183769'),
            '21F113380N' => array('Name' => 'MD. RAHUL SHAIKH', 'Rocket Account Number' => '019910988009'),
            '21F501597O' => array('Name' => 'MD. NURNOBI', 'Rocket Account Number' => '019185114071'),
            '21F501628O' => array('Name' => 'FARHAD AHMED', 'Rocket Account Number' => '017953152041'),
            '21F112534N' => array('Name' => 'MD. SUMON ALI', 'Rocket Account Number' => '017246684209'),
            '21F112760N' => array('Name' => 'MD. ALI AKBAR', 'Rocket Account Number' => '018761894237'),
            '21F112766N' => array('Name' => 'MD. BABUL MIA', 'Rocket Account Number' => '018808669874'),
            '21F112963N' => array('Name' => 'MST. TANZILA', 'Rocket Account Number' => '017857617049'),
            '21F501700O' => array('Name' => 'RAKIB MIA', 'Rocket Account Number' => '018866448228'),
            '21F501722O' => array('Name' => 'MD. MAHMUDUR RAHMAN', 'Rocket Account Number' => '017518894800'),
            '21F113578N' => array('Name' => 'RATNA BEGUM', 'Rocket Account Number' => '018823407874'),
            '21F113587N' => array('Name' => 'MST. MST. ALPINA AKTHER', 'Rocket Account Number' => '017947754384'),
            '21F113619N' => array('Name' => 'MST. RAZIA AKTER', 'Rocket Account Number' => '018324444197'),
            '21F501591O' => array('Name' => 'SHAHIDA AKTAR', 'Rocket Account Number' => '017293826233'),
            '21F501594O' => array('Name' => 'NAHID HOSEN', 'Rocket Account Number' => '017966962660'),
            '21F501595O' => array('Name' => 'MD. ANISUR RAHMAN', 'Rocket Account Number' => '017593440840'),
            '21F501596O' => array('Name' => 'TAUSHIF ISLAM KAJOL', 'Rocket Account Number' => '015713432186'),
            '21F112518N' => array('Name' => 'MD. SUMON', 'Rocket Account Number' => '017952371946'),
            '21F112568N' => array('Name' => 'ROZINA AKTER', 'Rocket Account Number' => '018309630731'),
            '21F112596N' => array('Name' => 'MST. URMI', 'Rocket Account Number' => '017254286691'),
            '21F112703N' => array('Name' => 'MD. REAJUL ISLAM', 'Rocket Account Number' => '019656260328'),
            '21F501615O' => array('Name' => 'DILRUBA KHANOM', 'Rocket Account Number' => '019329240456'),
            '21F112730N' => array('Name' => 'MD. SHOHEL RANA', 'Rocket Account Number' => '017038796001'),
            '21F501632O' => array('Name' => 'MD. LIMON AHMMED', 'Rocket Account Number' => '017671445158'),
            '88A501644O' => array('Name' => 'MD. MOSHIUR RAHMAN (MILON)', 'Rocket Account Number' => '017776723660'),
            '21F112985N' => array('Name' => 'AL AMIN', 'Rocket Account Number' => '018251195265'),
            '21F501662O' => array('Name' => 'MD. ISMAILE HOSSAIN', 'Rocket Account Number' => '017759373626'),
            '21F113147N' => array('Name' => 'MD. SELIM MIA', 'Rocket Account Number' => '019340049259'),
            '21F501688O' => array('Name' => 'MD. ENAYET HOSSAIN', 'Rocket Account Number' => '017560234696'),
            '21F501694O' => array('Name' => 'MOST. PAPYARA KHATUN', 'Rocket Account Number' => '017502515803'),
            '21F113254N' => array('Name' => 'FARJANA AKTER JOTI', 'Rocket Account Number' => '017281844067'),
            '21F113264N' => array('Name' => 'MD. ALAMIN MIA', 'Rocket Account Number' => '019211358934'),
            '21F113276N' => array('Name' => 'HABIBULLAH', 'Rocket Account Number' => '018829100687'),
            '21F113373N' => array('Name' => 'MOUSUMI AKTER', 'Rocket Account Number' => '017217254797'),
            '21F501728O' => array('Name' => 'FEROJ BAPARY', 'Rocket Account Number' => '017072017245'),
            '21F113586N' => array('Name' => 'SUVO TARA', 'Rocket Account Number' => '019707054727'),
            '21F113688N' => array('Name' => 'MD. ALA UDDIN PRAMANIK', 'Rocket Account Number' => '019549649764'),
            '21F113692N' => array('Name' => 'MD. SHAH ALOM', 'Rocket Account Number' => '017554073449'),
            '21F113120N' => array('Name' => 'MD. BADAL MIA', 'Rocket Account Number' => '017512215974'),
            '21F112478N' => array('Name' => 'AL MAMUN', 'Rocket Account Number' => '018378202692'),
            '21F112480N' => array('Name' => 'MD. ASIK MIA', 'Rocket Account Number' => '017018649145'),
            '21F112976N' => array('Name' => 'MD. SHAFIQUL BISWAS', 'Rocket Account Number' => '018698627448'),
            '21F113145N' => array('Name' => 'ALIULLAH', 'Rocket Account Number' => '019413574572'),
            '21F113449N' => array('Name' => 'MD. ALADIN', 'Rocket Account Number' => '019597700138'),
            '21F113583N' => array('Name' => 'MUNNA BEPARI', 'Rocket Account Number' => '013165400203'),
            '21F113663N' => array('Name' => 'ABDUL RAZZAK TALUKDER', 'Rocket Account Number' => '015525759952'),
            '21F113686N' => array('Name' => 'MD. SAJIB AHMED', 'Rocket Account Number' => '019909218214'),
            '21F501592O' => array('Name' => 'MD. ALAMGIR HOSSAIN', 'Rocket Account Number' => '019114514912'),
            '21F112512N' => array('Name' => 'SHABUDDIN', 'Rocket Account Number' => '013086344862'),
            '21F112652N' => array('Name' => 'MAMUN HASASN', 'Rocket Account Number' => '017779134407'),
            '21F501639O' => array('Name' => 'MERAJUL ISLAM', 'Rocket Account Number' => '019206605688'),
            '21F113042N' => array('Name' => 'SURAJ ALI', 'Rocket Account Number' => '013138047314'),
            '21F113047N' => array('Name' => 'ACHINTO DAS', 'Rocket Account Number' => '017174957380'),
            '21F501674O' => array('Name' => 'AKHIRI HABIB ANCHAFUL ISLAM', 'Rocket Account Number' => '017734704449'),
            '21F113062N' => array('Name' => 'MST. LIZA AKTAR', 'Rocket Account Number' => '019227036952'),
            '21F113098N' => array('Name' => 'SHAHIN', 'Rocket Account Number' => '019266193509'),
            '21F113099N' => array('Name' => 'MD. SHAKIL ALOM', 'Rocket Account Number' => '017529348079'),
            '21F501683O' => array('Name' => 'CHANDNI KHANAM', 'Rocket Account Number' => '017806412216'),
            '21F501699O' => array('Name' => 'MAHABUBUL ALAM', 'Rocket Account Number' => '019904885060'),
            '21F501701O' => array('Name' => 'ISRAFIL BOKGTIAR', 'Rocket Account Number' => '018753884347'),
            '21F501703O' => array('Name' => 'MS. SHAMIM KHONDOKAR', 'Rocket Account Number' => '017612844720'),
            '21F501704O' => array('Name' => 'MD. SOMRAT HOSSAIN', 'Rocket Account Number' => '015810124158'),
            '21F113394N' => array('Name' => 'MOHAMMAD MENHAZ ALI', 'Rocket Account Number' => '017398076220'),
            '21F112629N' => array('Name' => 'MD. SAHED HOSSAIN', 'Rocket Account Number' => '016114499137'),
            '21F501686O' => array('Name' => 'MOST. SHUMA KHATUN', 'Rocket Account Number' => '019779120287'),
            '96G112978N' => array('Name' => 'MD. MOTAHAR HOSSAIN', 'Rocket Account Number' => '018905642171'),
            '21F501659O' => array('Name' => 'AHSAN HABIB', 'Rocket Account Number' => '017398224860'),
            '21F113154N' => array('Name' => 'MD. RUBEL HOSSAIN SADDAM', 'Rocket Account Number' => '013174246593'),
            '21F501710O' => array('Name' => 'MD. SHAWON KHAN', 'Rocket Account Number' => '019186260623'),
            '21F501714O' => array('Name' => 'KOMOL CHANDRA DAS', 'Rocket Account Number' => '017466643828'),
            '21F501715O' => array('Name' => 'MD. ABDULLAH', 'Rocket Account Number' => '017430865814'),
            '21F113238N' => array('Name' => 'ROMON MIA', 'Rocket Account Number' => '017955229783'),
            '21F113270N' => array('Name' => 'MD. SAYED NUR', 'Rocket Account Number' => '019232137675'),
            '21F113381N' => array('Name' => 'MD. RASHIDUL ISLAM', 'Rocket Account Number' => '017517269025'),
            '21F112465N' => array('Name' => 'MD. FARUK', 'Rocket Account Number' => '017062526766'),
            '21F112507N' => array('Name' => 'MD. JIHAD', 'Rocket Account Number' => '017875686311'),
            '21F112526N' => array('Name' => 'MD. AL AMIN', 'Rocket Account Number' => '019378400457'),
            '21F112627N' => array('Name' => 'JAHIDUL ISLAM', 'Rocket Account Number' => '019819012840'),
            '21F112634N' => array('Name' => 'TAMIM SHEIKH', 'Rocket Account Number' => '017565208498'),
            '21F112742N' => array('Name' => 'MD. RONY', 'Rocket Account Number' => '018186682633'),
            '21F112744N' => array('Name' => 'MD. RAIHAN', 'Rocket Account Number' => '017423443682'),
            '21F112745N' => array('Name' => 'MOBARAK HOSSAIN', 'Rocket Account Number' => '019630747024'),
            '21F112749N' => array('Name' => 'MD. MOSARRAF HOSSAIN', 'Rocket Account Number' => '017067190648'),
            '21F112969N' => array('Name' => 'JUWEL', 'Rocket Account Number' => '017289022654'),
            '21F113240N' => array('Name' => 'MD. ARSHAD HOSSAIN', 'Rocket Account Number' => '019085004950'),
            '21F113282N' => array('Name' => 'MD. SIDDIQUR RAHMAN', 'Rocket Account Number' => '017791075470'),
            '21F113203N' => array('Name' => 'MD. MAJNU', 'Rocket Account Number' => '019974275243'),
            '21F112464N' => array('Name' => 'MD.  BABUL  ISLAM', 'Rocket Account Number' => '017595471223'),
            '21F112469N' => array('Name' => 'SWAPAN KUMAR GAIN', 'Rocket Account Number' => '014046379664'),
            '21F501590O' => array('Name' => 'MD. AL AMIN', 'Rocket Account Number' => '017753089698'),
            '21F501598O' => array('Name' => 'MD. SAHADAT HOSSAIN', 'Rocket Account Number' => '017598565893'),
            '21F501601O' => array('Name' => 'MD. IBRAHIM', 'Rocket Account Number' => '016102879598'),
            '21F501602O' => array('Name' => 'RAKIBUL ISLAM', 'Rocket Account Number' => '017272804022'),
            '21F501603O' => array('Name' => 'MD. IMRAN SHEIKH', 'Rocket Account Number' => '017417129177'),
            '21F501624O' => array('Name' => 'MD. ATIKUR RAHMAN', 'Rocket Account Number' => '017247277562'),
            '21F501627O' => array('Name' => 'MD. ARAFAT IMROZ SHADHIN', 'Rocket Account Number' => '016892707090'),
            '21F501631O' => array('Name' => 'MD. UZZAL HOSSAIN', 'Rocket Account Number' => '013005759601'),
            '21F501635O' => array('Name' => 'MD. LITON MIAH', 'Rocket Account Number' => '017621027991'),
            '21F501656O' => array('Name' => 'MD. ABDUR RAHMAN', 'Rocket Account Number' => '018166510610'),
            '21F501660O' => array('Name' => 'SHAMIM HOSSAIN', 'Rocket Account Number' => '013027359250'),
            '21F113036N' => array('Name' => 'MD. JAHID HASAN', 'Rocket Account Number' => '013180130784'),
            '21F501673O' => array('Name' => 'ASHRAFUL MOLLAH', 'Rocket Account Number' => '018846914690'),
            '21F113125N' => array('Name' => 'MD. RIPON PRAMANIK', 'Rocket Account Number' => '017049635353'),
            '21F113169N' => array('Name' => 'RAKIB HOWLADER', 'Rocket Account Number' => '018532090705'),
            '21F501685O' => array('Name' => 'BAIZID BOSTAMI', 'Rocket Account Number' => '017242043780'),
            '21F501691O' => array('Name' => 'AYSHA AKTER', 'Rocket Account Number' => '019108520657'),
            '21F501695O' => array('Name' => 'ABUL KALAM', 'Rocket Account Number' => '017076690653'),
            '21F501698O' => array('Name' => 'MST. AYESA AKTER', 'Rocket Account Number' => '016087958496'),
            '21F501706O' => array('Name' => 'MD. SHOURAV HOSSAIN', 'Rocket Account Number' => '017057621330'),
            '21F501708O' => array('Name' => 'SARKAR AHMED ZOBEER', 'Rocket Account Number' => '013232761713'),
            '21F501709O' => array('Name' => 'MD. SHAHADAT HOSSAIN', 'Rocket Account Number' => '017995176490'),
            '21F501713O' => array('Name' => 'MD. ROMJAN MIA', 'Rocket Account Number' => '019374824397'),
            '21F501716O' => array('Name' => 'MD. KAYSAR HOSEN', 'Rocket Account Number' => '017061991270'),
            '21F113255N' => array('Name' => 'MD. AL HABIB', 'Rocket Account Number' => '013083916648'),
            '21F501720O' => array('Name' => 'MD. TUFAN SHEIKH', 'Rocket Account Number' => '017604260870'),
            '21F501723O' => array('Name' => 'MOTALIB MIA', 'Rocket Account Number' => '013224906122'),
            '21F501724O' => array('Name' => 'FAISAL HOSSAN', 'Rocket Account Number' => '019508770735'),
            '21F501734O' => array('Name' => 'TANVIR AHMED', 'Rocket Account Number' => '017322164520'),
            '21F501736O' => array('Name' => 'MD. SOHAG MONDAL', 'Rocket Account Number' => '018145501815'),
            '21F501740O' => array('Name' => 'MD. ALI MASHRUR', 'Rocket Account Number' => '013124861768'),
            '21F501741O' => array('Name' => 'MD. AKIJ HOSSAIN', 'Rocket Account Number' => '018759171249'),
            '21F113584N' => array('Name' => 'MST. SHILPI KHATUN', 'Rocket Account Number' => '017894693405'),
            '21F501745O' => array('Name' => 'MD. ARIFUL ISLAM', 'Rocket Account Number' => '017408165196'),
            '21F700736P' => array('Name' => 'MD. MIZANUR RAHMAN', 'Rocket Account Number' => '018733682478'),
            '21F112521N' => array('Name' => 'MD. NAZMUL SHEIKH', 'Rocket Account Number' => '017320885966'),
            '21F112527N' => array('Name' => 'GOLAM MORSHED', 'Rocket Account Number' => '017030439389'),
            '21F112541N' => array('Name' => 'RAFI MIA', 'Rocket Account Number' => '019180734513'),
            '21F112630N' => array('Name' => 'TUTUL MINA', 'Rocket Account Number' => '017842322902'),
            '21F112636N' => array('Name' => 'MD. TOFAEL HOSSAIN', 'Rocket Account Number' => '013166652590'),
            '21F112639N' => array('Name' => 'MD. MEHEDI HASAN', 'Rocket Account Number' => '016467779760'),
            '21F112750N' => array('Name' => 'MD. ZAHID HASAN', 'Rocket Account Number' => '018169175291'),
            '21F112765N' => array('Name' => 'BABUL MIA', 'Rocket Account Number' => '019305390204'),
            '21F112967N' => array('Name' => 'RAHEL', 'Rocket Account Number' => '017835409287'),
            '21F113048N' => array('Name' => 'MD. TANGIL HOSSEN', 'Rocket Account Number' => '017652396923'),
            '21F113256N' => array('Name' => 'MD. CHAN MIA MONDOL', 'Rocket Account Number' => '019785245908'),
            '21F700712P' => array('Name' => 'MD. HABIBUR RAHMAN  HABIB', 'Rocket Account Number' => '019250990496'),
            '21F000596A' => array('Name' => 'MRS. BILKIS KHATUN', 'Rocket Account Number' => '013164264530'),
            '21F000598A' => array('Name' => 'MST. HUSNA BANU', 'Rocket Account Number' => '016216042901'),
            '21F000599A' => array('Name' => 'MD. JALIL MIA', 'Rocket Account Number' => '017842745492'),
            '21F000619A' => array('Name' => 'TARA BEGUM', 'Rocket Account Number' => '013217864539'),
            '21F000620A' => array('Name' => 'MD. SIDDIKUR RAHMAN', 'Rocket Account Number' => '016861828002'),
            '21F000621A' => array('Name' => 'MD. HABIBULLAH PRAMANIK', 'Rocket Account Number' => '017230854442'),
            '21F113446N' => array('Name' => 'MD. RAKIB HOSSAIN', 'Rocket Account Number' => '018641260731'),
            '21F112511N' => array('Name' => 'MD. JONY ISLAM', 'Rocket Account Number' => '017263424498'),
            '21F112516N' => array('Name' => 'MD. RONY KHAN', 'Rocket Account Number' => '019202273595'),
            '21F112632N' => array('Name' => 'MD. SOHEL RANA', 'Rocket Account Number' => '019464281617'),
            '21F112635N' => array('Name' => 'MD. RAZIB HOSSAIN', 'Rocket Account Number' => '019252560885'),
            '21F112754N' => array('Name' => 'ZUEL HOSSEN', 'Rocket Account Number' => '018870670345'),
            '21F112756N' => array('Name' => 'MD. IMRAN ALI', 'Rocket Account Number' => '019169534224'),
            '21F112758N' => array('Name' => 'MD. AYUB ALI', 'Rocket Account Number' => '013138908269'),
            '21F112764N' => array('Name' => 'MD. NOYON MIA', 'Rocket Account Number' => '015300941125'),
            '21E113253N' => array('Name' => 'MD. ABU KALAM', 'Rocket Account Number' => '018145696820'),
            '21F113260N' => array('Name' => 'MD.SABU', 'Rocket Account Number' => '018927650495'),
            '21F113262N' => array('Name' => 'ALAMIN', 'Rocket Account Number' => '019940443668'),
            '21F113263N' => array('Name' => 'KAZI NUR MOHAMMED RONI', 'Rocket Account Number' => '018694343176'),
            '21F113265N' => array('Name' => 'MD. MAJAHARUL', 'Rocket Account Number' => '017998801329'),
            '21F113266N' => array('Name' => 'MD. MEHEDY HASAN', 'Rocket Account Number' => '019805751043'),
            '21F113267N' => array('Name' => 'MD. BORJU MIA', 'Rocket Account Number' => '019538446940'),
            '21F113268N' => array('Name' => 'MAZHARUL ISLAM', 'Rocket Account Number' => '017013561875'),
            '21F113272N' => array('Name' => 'MD.FOZOR ALY', 'Rocket Account Number' => '013049063911'),
            '21F113275N' => array('Name' => 'MD. BABUL', 'Rocket Account Number' => '019885055184'),
            '21F113290N' => array('Name' => 'MD.AZIZUL ISLAM', 'Rocket Account Number' => '017504754746'),
            '21E111686N' => array('Name' => 'HOSNAHAR BEGUM', 'Rocket Account Number' => '017822044394'),
            '21E111887N' => array('Name' => 'NARGIS KHARUN', 'Rocket Account Number' => '017667747025'),
            '21E111888N' => array('Name' => 'REZINA BEGUM', 'Rocket Account Number' => '017746150326'),
            '21F112462N' => array('Name' => 'MSST. SUMAYA AKTAR', 'Rocket Account Number' => '013144148799'),
            '21F112467N' => array('Name' => 'MST. HASINA AKTAR', 'Rocket Account Number' => '019186591549'),
            '21F112470N' => array('Name' => 'MST. SUVA AKTAR', 'Rocket Account Number' => '018609482082'),
            '21F112473N' => array('Name' => 'MST. ANNI KHATUN', 'Rocket Account Number' => '018903701586'),
            '21F112489N' => array('Name' => 'MST. SHEULI KHATUN', 'Rocket Account Number' => '017256248406'),
            '21F112493N' => array('Name' => 'MISS. MOMI AKTER', 'Rocket Account Number' => '013224277840'),
            '21F112494N' => array('Name' => 'MST. JUTI AKTER', 'Rocket Account Number' => '013077315468'),
            '21F112510N' => array('Name' => 'SONIA AKTER', 'Rocket Account Number' => '019250979057'),
            '21F112514N' => array('Name' => 'MD. SHORIFUL ISLAM', 'Rocket Account Number' => '017856337971'),
            '21F112522N' => array('Name' => 'RONI AKTAR', 'Rocket Account Number' => '017433421705'),
            '21F700711P' => array('Name' => 'NASIR UDDIN', 'Rocket Account Number' => '019980826301'),
            '21F112647N' => array('Name' => 'SREE MOTI ONJONA RANI', 'Rocket Account Number' => '017475239525'),
            '21F112650N' => array('Name' => 'URMI AKTAR', 'Rocket Account Number' => '019350174227'),
            '21F112654N' => array('Name' => 'SHAPLA KHATUN', 'Rocket Account Number' => '018227476160'),
            '21F112655N' => array('Name' => 'SHAPLA KHATUN', 'Rocket Account Number' => '013025619379'),
            '21F112700N' => array('Name' => 'MD. MASUM PARVEZ', 'Rocket Account Number' => '017234121746'),
            '21F112711N' => array('Name' => 'MYNA', 'Rocket Account Number' => '019273464424'),
            '21F112723N' => array('Name' => 'MST. ALPONA BEGUM', 'Rocket Account Number' => '016107841103'),
            '21F112725N' => array('Name' => 'SHOMPA MONI', 'Rocket Account Number' => '013071848051'),
            '21F112732N' => array('Name' => 'MST. BOBI AKTER', 'Rocket Account Number' => '017242768468'),
            '21F112734N' => array('Name' => 'RAHIMA KHATUN', 'Rocket Account Number' => '013238440657'),
            '21F112735N' => array('Name' => 'MD. JUMON MIA', 'Rocket Account Number' => '017224827644'),
            '21F112739N' => array('Name' => 'MD. ABDULLAH AL ROTON', 'Rocket Account Number' => '017645011959'),
            '21F700714P' => array('Name' => 'MOHAMMAD HANIF ALI', 'Rocket Account Number' => '019713787962'),
            '21F700715P' => array('Name' => 'MD. MAMUN MIA', 'Rocket Account Number' => '018317007375'),
            '21F112773N' => array('Name' => 'MD. MEHEDI HASAN EMON', 'Rocket Account Number' => '015808409751'),
            '21F700717P' => array('Name' => 'MD. LITON', 'Rocket Account Number' => '018235445693'),
            '21F700719P' => array('Name' => 'MD. HASAN SARKAR', 'Rocket Account Number' => '017978579248'),
            '21F700720P' => array('Name' => 'MD. OMAR FARUK', 'Rocket Account Number' => '017295001338'),
            '21F112778N' => array('Name' => 'RAHIMA', 'Rocket Account Number' => '019808849364'),
            '21F700721P' => array('Name' => 'BOKTIAR RAHMAN', 'Rocket Account Number' => '017552822777'),
            '21F112822N' => array('Name' => 'MST. SHULI KHATUN', 'Rocket Account Number' => '019273861870'),
            '21F112824N' => array('Name' => 'MST. NIPA KHATUN', 'Rocket Account Number' => '014060037568'),
            '21F112825N' => array('Name' => 'MST. KULSUM', 'Rocket Account Number' => '019457080840'),
            '21F112826N' => array('Name' => 'MAHFUZA AKTER', 'Rocket Account Number' => '016275571425'),
            '21F112827N' => array('Name' => 'MST. LIPI', 'Rocket Account Number' => '018870235551'),
            '21F112830N' => array('Name' => 'MST. SHAPLA KHATUN', 'Rocket Account Number' => '017548617837'),
            '21F112844N' => array('Name' => 'MST. RUMA KHATUN', 'Rocket Account Number' => '013096344034'),
            '21F112846N' => array('Name' => 'MST. MOHA RANI', 'Rocket Account Number' => '017534348585'),
            '21F112850N' => array('Name' => 'JAYNAB KHATUN', 'Rocket Account Number' => '017917195377'),
            '21F112851N' => array('Name' => 'MD. AL AMIN', 'Rocket Account Number' => '016426165646'),
            '21F112852N' => array('Name' => 'TOPOTI RANI PRAMANIK', 'Rocket Account Number' => '017379786445'),
            '21F112853N' => array('Name' => 'AFROZA KHATUN', 'Rocket Account Number' => '017637092393'),
            '21F112854N' => array('Name' => 'MST. JULEKHA', 'Rocket Account Number' => '017497129844'),
            '21F112855N' => array('Name' => 'MST. SHOPNA KHATUN', 'Rocket Account Number' => '017860694705'),
            '21F112856N' => array('Name' => 'MST. MUKTA KHATUN', 'Rocket Account Number' => '017586240327'),
            '21F112857N' => array('Name' => 'MST. JAHIRON BEGUM', 'Rocket Account Number' => '019227033277'),
            '21F112952N' => array('Name' => 'MST. MUKTI KHATUN', 'Rocket Account Number' => '017855920132'),
            '21F112953N' => array('Name' => 'MST. LOTA KHATUN', 'Rocket Account Number' => '019834665683'),
            '21F112955N' => array('Name' => 'MST. SALMA BEGUM', 'Rocket Account Number' => '017470989279'),
            '21F112956N' => array('Name' => 'MST. FATEMA KHATUN', 'Rocket Account Number' => '017549135347'),
            '21F700724P' => array('Name' => 'MD. NUR JAMAL HAQUE', 'Rocket Account Number' => '018707566836'),
            '21F112964N' => array('Name' => 'SUMAIYA AKTAR', 'Rocket Account Number' => '014073503332'),
            '21F700725P' => array('Name' => 'MD. NURUL ISLAM', 'Rocket Account Number' => '018409666100'),
            '21F112998N' => array('Name' => 'MST. BITHI AKTER', 'Rocket Account Number' => '017182240327'),
            '21F113000N' => array('Name' => 'MST. BINA KHATUN', 'Rocket Account Number' => '017998783257'),
            '21F700727P' => array('Name' => 'MD. DELWAR HOSSAIN', 'Rocket Account Number' => '017454838299'),
            '21F700728P' => array('Name' => 'MD. ABDUL ALIM', 'Rocket Account Number' => '017066448523'),
            '21F113039N' => array('Name' => 'AFSANA AKTAR', 'Rocket Account Number' => '017960496870'),
            '21F113041N' => array('Name' => 'PANNA AKTAR', 'Rocket Account Number' => '019248595285'),
            '21F700729P' => array('Name' => 'MD. OLI ULLAH', 'Rocket Account Number' => '017228620652'),
            '21F113126N' => array('Name' => 'SIRINA', 'Rocket Account Number' => '017424129774'),
            '21F113127N' => array('Name' => 'ROMECHA', 'Rocket Account Number' => '017637401545'),
            '21F113128N' => array('Name' => 'LUCKY BEGUM', 'Rocket Account Number' => '013043468402'),
            '21F113131N' => array('Name' => 'MORIOM KHATUN', 'Rocket Account Number' => '017466137465'),
            '21F113132N' => array('Name' => 'SELINA BEGUM NIPA', 'Rocket Account Number' => '018273359032'),
            '21F113133N' => array('Name' => 'RUMA AKTAR', 'Rocket Account Number' => '017599791768'),
            '21F113150N' => array('Name' => 'MST. HOSNE ARA', 'Rocket Account Number' => '017578846608'),
            '21F113151N' => array('Name' => 'ASMA AKTAR', 'Rocket Account Number' => '019254172230'),
            '21F113160N' => array('Name' => 'KHOSH NAHAR', 'Rocket Account Number' => '017632041216'),
            '21F113164N' => array('Name' => 'DIPTI RANI DAS', 'Rocket Account Number' => '019515424760'),
            '21F113166N' => array('Name' => 'KHADIZA BEGUM', 'Rocket Account Number' => '013060884985'),
            '21F113168N' => array('Name' => 'ROKEYA KHATUN', 'Rocket Account Number' => '017076177755'),
            '21F113171N' => array('Name' => 'RIGIA BEGUM', 'Rocket Account Number' => '017952376774'),
            '21F113239N' => array('Name' => 'MD. ABU EUSUF FARHAD', 'Rocket Account Number' => '013084137221'),
            '21F113242N' => array('Name' => 'MST. FAHIMA BEGUM', 'Rocket Account Number' => '017539707559'),
            '21F113243N' => array('Name' => 'LOLITA RANI', 'Rocket Account Number' => '017704597149'),
            '21F113244N' => array('Name' => 'BISHUKA RANI', 'Rocket Account Number' => '019532036482'),
            '21F113245N' => array('Name' => 'RUBY AKTER', 'Rocket Account Number' => '019895177668'),
            '21F113247N' => array('Name' => 'MST. MORSHEDA KHATUN', 'Rocket Account Number' => '017434401749'),
            '21F113248N' => array('Name' => 'RUMA AKTAR', 'Rocket Account Number' => '018292130035'),
            '21F113249N' => array('Name' => 'RAZIYA AKTER', 'Rocket Account Number' => '019162300017'),
            '21F113250N' => array('Name' => 'MST. MAYA KHATUN', 'Rocket Account Number' => '013217699689'),
            '21F113259N' => array('Name' => 'MST. SETU AKTER', 'Rocket Account Number' => '017359396212'),
            '21F113280N' => array('Name' => 'TOPIN', 'Rocket Account Number' => '017357640962'),
            '21F113283N' => array('Name' => 'TAJMINA KHATUN', 'Rocket Account Number' => '017790362747'),
            '21F113284N' => array('Name' => 'HALIMA AKTER', 'Rocket Account Number' => '019266199670'),
            '21F113285N' => array('Name' => 'PAKHIA BEGUM', 'Rocket Account Number' => '017576569797'),
            '21F113286N' => array('Name' => 'ARJINA AKTER', 'Rocket Account Number' => '019152259261'),
            '21F113292N' => array('Name' => 'KAJOL REKHA', 'Rocket Account Number' => '019266172559'),
            '21F113294N' => array('Name' => 'MST. SULTANA KHATUN', 'Rocket Account Number' => '017548316248'),
            '21F113296N' => array('Name' => 'MST. FERDOSI KHATUN', 'Rocket Account Number' => '019614575186'),
            '21F113346N' => array('Name' => 'MST. SUNDORI KHATUN', 'Rocket Account Number' => '017677513404'),
            '21F113347N' => array('Name' => 'AMBIA KHATUN', 'Rocket Account Number' => '017552094508'),
            '21F113348N' => array('Name' => 'MST. ROHENA AKTER', 'Rocket Account Number' => '019266232510'),
            '21F113349N' => array('Name' => 'MOMTAJ BEGUM', 'Rocket Account Number' => '017160280041'),
            '21F113351N' => array('Name' => 'MST. KOLPONA BEGUM', 'Rocket Account Number' => '017627538511'),
            '21F113352N' => array('Name' => 'MST. ALEYA KHATUN', 'Rocket Account Number' => '016484693723'),
            '21F113354N' => array('Name' => 'DEPULI KHATUN', 'Rocket Account Number' => '017470189428'),
            '21F113355N' => array('Name' => 'NAZMA BEGUM', 'Rocket Account Number' => '019273854702'),
            '21F113356N' => array('Name' => 'MST. JONI  KHATUN', 'Rocket Account Number' => '018764405312'),
            '21F113357N' => array('Name' => 'NUR MOHAMMAD', 'Rocket Account Number' => '016239223282'),
            '21F113358N' => array('Name' => 'MAHMUDA BEGUM', 'Rocket Account Number' => '013169008289'),
            '21F113359N' => array('Name' => 'MD. RABBI MIA', 'Rocket Account Number' => '019035494655'),
            '21F113360N' => array('Name' => 'MD. SUBEL MIA', 'Rocket Account Number' => '019763467993'),
            '21F113361N' => array('Name' => 'ASADUL HAQUE', 'Rocket Account Number' => '019760075731'),
            '21F113369N' => array('Name' => 'ASMA', 'Rocket Account Number' => '013003320817'),
            '21F113370N' => array('Name' => 'MST. EMILI KHATUN', 'Rocket Account Number' => '017031901006'),
            '21F113371N' => array('Name' => 'MST. MORJINA KHATUN', 'Rocket Account Number' => '019550873692'),
            '21F113374N' => array('Name' => 'MST. SOMSUNNAHER BEGUM', 'Rocket Account Number' => '019527219604'),
            '21F113375N' => array('Name' => 'SHAGIA KHATUN', 'Rocket Account Number' => '014061120336'),
            '21F113386N' => array('Name' => 'MST. NASIMA KHATUN', 'Rocket Account Number' => '017708063671'),
            '21F113387N' => array('Name' => 'SELIM', 'Rocket Account Number' => '013017427738'),
            '21F113388N' => array('Name' => 'SAJEDA AKTER', 'Rocket Account Number' => '017400341589'),
            '21F113396N' => array('Name' => 'Sonya Begum', 'Rocket Account Number' => '019874171957'),
            '21F113397N' => array('Name' => 'MST. MONOARA  KHATUN', 'Rocket Account Number' => '019833952761'),
            '21F113398N' => array('Name' => 'BIBI RASHEDA BEGUM', 'Rocket Account Number' => '017239489458'),
            '21F113399N' => array('Name' => 'MST. REHENA KHATUN', 'Rocket Account Number' => '019849358564'),
            '21F113402N' => array('Name' => 'MST. SHABANA KHATUN', 'Rocket Account Number' => '017424062465'),
            '21F113403N' => array('Name' => 'MST. BIPUL AKTER', 'Rocket Account Number' => '019520531218'),
            '21F113404N' => array('Name' => 'SABINA YASMIN', 'Rocket Account Number' => '018591224903'),
            '21F113405N' => array('Name' => 'SUMAYA AKTER', 'Rocket Account Number' => '018359819946'),
            '21F113406N' => array('Name' => 'MST. MINA AKTER', 'Rocket Account Number' => '018626713722'),
            '21F113418N' => array('Name' => 'JARINA BEGUM', 'Rocket Account Number' => '013203828545'),
            '21F113422N' => array('Name' => 'PANNA KHATUN', 'Rocket Account Number' => '019249553970'),
            '21F113423N' => array('Name' => 'BILKIS AKTER SWEETY', 'Rocket Account Number' => '017401847028'),
            '21F113424N' => array('Name' => 'ARJU AKTER', 'Rocket Account Number' => '019790318469'),
            '21F113425N' => array('Name' => 'MST. GOLAPI KHATUN', 'Rocket Account Number' => '017314327582'),
            '21F113426N' => array('Name' => 'MST. MOMINA BEGUM', 'Rocket Account Number' => '017660196077'),
            '21F113427N' => array('Name' => 'MST. ASMA KHATUN', 'Rocket Account Number' => '017548577905'),
            '21F113439N' => array('Name' => 'AYASHA BEGUM', 'Rocket Account Number' => '014052003186'),
            '21F113441N' => array('Name' => 'SHORNA AKTER', 'Rocket Account Number' => '017548514222'),
            '21F113454N' => array('Name' => 'AMOL KARMAKER', 'Rocket Account Number' => '017926808592'),
            '21F113470N' => array('Name' => 'MD. JOYDEB CHANDRO ROY', 'Rocket Account Number' => '013109037395'),
            '21F113494N' => array('Name' => 'MST. RABIA KHATUN', 'Rocket Account Number' => '019200545143'),
            '21F113495N' => array('Name' => 'MD. ROKY AHMED', 'Rocket Account Number' => '013243590660'),
            '21F113497N' => array('Name' => 'MD. NAHID HASAN', 'Rocket Account Number' => '019121893059'),
            '21F113504N' => array('Name' => 'RAKIB HOSSAIN', 'Rocket Account Number' => '019285854921'),
            '21F113506N' => array('Name' => 'NAZMA AKTER', 'Rocket Account Number' => '016484598487'),
            '21F113509N' => array('Name' => 'MOST. FAJJI BEGUM', 'Rocket Account Number' => '019274861132'),
            '21F700733P' => array('Name' => 'MD. SHAHIN MIA', 'Rocket Account Number' => '018133797529'),
            '21F113579N' => array('Name' => 'MST. SHAMOLI KHATUN', 'Rocket Account Number' => '017678436839'),
            '21F113585N' => array('Name' => 'KHUSHNARA BEGUM', 'Rocket Account Number' => '017056258866'),
            '21F113615N' => array('Name' => 'HASINA BEGUM', 'Rocket Account Number' => '017051315286'),
            '21F700734P' => array('Name' => 'EJAJUL MIA', 'Rocket Account Number' => '019121336164'),
            '21F113616N' => array('Name' => 'MD. TUSHAR HOSSAIN', 'Rocket Account Number' => '018366787533'),
            '21F113630N' => array('Name' => 'FARIDA AKTER', 'Rocket Account Number' => '019327674529'),
            '21F113664N' => array('Name' => 'ROJE', 'Rocket Account Number' => '019256251078'),
            '21F113666N' => array('Name' => 'MST. MAYMUNA', 'Rocket Account Number' => '019482981447'),
            '21F113667N' => array('Name' => 'MIM AKTER', 'Rocket Account Number' => '019210624640'),
            '21F113670N' => array('Name' => 'MD. RAZU MIA', 'Rocket Account Number' => '017955700514'),
            '21F113678N' => array('Name' => 'MST. NURJAHAN AKTER', 'Rocket Account Number' => '018850381918'),
            '21F113679N' => array('Name' => 'ANGURI', 'Rocket Account Number' => '019179064362'),
            '21F113681N' => array('Name' => 'MST. FUYARA KHATUN', 'Rocket Account Number' => '019273856544'),
            '21F113683N' => array('Name' => 'MST. KEYA KHATUN', 'Rocket Account Number' => '017030593502'),
            '21F113685N' => array('Name' => 'MST. MINA KHATUN', 'Rocket Account Number' => '017554073449'),
            '21F113689N' => array('Name' => 'MST. MORIUM', 'Rocket Account Number' => '014061407023'),
            '21F113697N' => array('Name' => 'AYSHA AKTER', 'Rocket Account Number' => '017399164205'),
            '21F113460N' => array('Name' => 'MST. HALIMA', 'Rocket Account Number' => '018733705367')
        );
        
        $emp = DB::table('hr_as_basic_info as b')
                ->select('b.as_id','b.associate_id','ben.ben_current_salary','b.as_oracle_code', 'ben.bank_no')
                ->leftJoin('hr_benefits as ben','b.associate_id','ben.ben_as_id')
                ->whereIn('b.as_unit_id', [1,4,5])
                // ->where('b.as_location', 7)
                ->where('b.as_status',1)
                ->whereIn('b.associate_id', array_keys($data))
                ->get()->keyBy('associate_id');
        $dp = [];
        foreach($data as $key => $d){
            //$key = isset($emp[$key])?$key:'A'.$key;
            if(isset($emp[$key])){
                    DB::table('hr_benefits')
                    ->where('ben_as_id', $emp[$key]->associate_id)
                    ->update([
                        'ben_bank_amount' => $emp[$key]->ben_current_salary,
                        'ben_cash_amount' => 0,
                        'bank_name' => 'rocket',
                        'bank_no' => $d['Rocket Account Number']
                      ]);
                  
                $queue = (new ProcessUnitWiseSalary('hr_attendance_mbm', '06', 2021, $emp[$key]->as_id, 30))
                    ->onQueue('salarygenerate')
                    ->delay(Carbon::now()->addSeconds(2));
                    dispatch($queue);
            }else{
                $dp[] = $key;
            }
        }
        return $dp;
        return (new FastExcel(collect($dp)))->download('Rocket.xlsx');
    }
    
    public function attSpecialCheck($value='')
    {
        $getEmployee = DB::table('hr_as_basic_info AS b')
        ->where('b.as_status', 1)
        ->where('b.as_unit_id', 8)
        ->where('b.as_ot', 0)
        ->pluck('b.as_id');
        
        $getAtt = DB::table('hr_att_special')
        ->whereIn('as_id', $getEmployee)
        ->get();
        foreach($getAtt as $att){
            DB::table('hr_att_special')
            ->where('id', $att->id)
            ->update([
                    'ot_hour' => 0
                ]);
            
        }
        
        foreach($getEmployee as $emp){
            $queue = (new ProcessUnitWiseSalary('hr_attendance_cew', '03', 2021, $emp, 31))
                            ->onQueue('salarygenerate')
                            ->delay(Carbon::now()->addSeconds(2));
                            dispatch($queue);
        }

        return 'success';
    }
    
    public function employeeInfo()
    {
        $getData = [];
        $getEmployee = DB::table('hr_as_basic_info AS b')
        ->whereIn('b.as_oracle_code', $getData)
        ->leftjoin('hr_benefits AS ben', 'b.associate_id', 'ben.ben_as_id')
        ->orderBy('b.as_department_id', 'asc')
        ->get();    

        $designation = designation_by_id();
        $department = department_by_id();
        $location = location_by_id();
        $section = section_by_id();

        $d = [];
        $i = 0;
        foreach ($getEmployee as $emp) {
            $departmentName = $department[$emp->as_department_id]['hr_department_name']??'';
            $sectionName = $section[$emp->as_section_id]['hr_section_name'];
            $d[] = array(
                'Sl' => ++$i,
                'Oracle ID' => $emp->as_oracle_code,
                'Associate ID' => $emp->associate_id,
                'Name' => $emp->as_name,
                'OT Status' => ($emp->as_ot == 1?'OT':'Non OT'),
                'Designation' => $designation[$emp->as_designation_id]['hr_designation_name']??'',
                'Department' => $departmentName.' - '.$sectionName,
                'DOJ' => date('m/d/Y', strtotime($emp->as_doj)),
                'Gross' => $emp->ben_current_salary,
                'Basic' => $emp->ben_basic,
                'House Rent' => $emp->ben_house_rent,
                'Other Part' => ($emp->ben_medical + $emp->ben_transport + $emp->ben_food),
                'Present' => 0,
                'Absent' => 0,
                'OT Hour' => 0,
                'OT Amount' => 0,
                'Attendance Bonus' => 0,
                'Payable Salary' => 0,
                'Bank Amount' => 0,
                'Tax Amount' => 0,
                'Cash Amount' => 0,
                'Stamp Amount' => 0,
                'Net Pay' => 0,
                'Payment Method' => '',
                'Account No.' => '',
                'Location' => $location[$emp->as_location]['hr_location_short_name']
            );
        }
        return (new FastExcel(collect($d)))->download('Employee History(CEW).xlsx');
    }
    
    public function bonusUploadExcel()
    {
        $getData = array(
            '98K102533N' => 12796
        );
    
        $getId = array_keys($getData);
        $getEmployee = DB::table('hr_as_basic_info AS b')
        ->join('hr_benefits AS ben', 'b.associate_id', 'ben.ben_as_id')
        ->whereIn('b.associate_id', $getId)
        ->get();
        $insert = [];
        foreach ($getEmployee as $emp) {
            $bonus_amount = $getData[$emp->associate_id]??0;
            $from = '2021-05-14';
            $month = Carbon::parse($emp->as_doj)->diffInMonths($from);
            $bonus_month = $month > 12?12:$month;
            $stamp = 10;
            $netPayable = $bonus_amount - $stamp;
            $insert[$emp->associate_id] = [
                'unit_id' => $emp->as_unit_id,
                'location_id' => $emp->as_location,
                'bonus_rule_id' => 1,
                'associate_id' => $emp->associate_id,
                'bonus_amount' => $bonus_amount,
                'type' => 'normal',
                'gross_salary' => $emp->ben_current_salary,
                'basic' => $emp->ben_basic,
                'medical' => $emp->ben_medical,
                'transport' => $emp->ben_transport,
                'food' => $emp->ben_food,
                'duration' => $bonus_month,
                'stamp' => $stamp,
                'pay_status' => 1,
                'emp_status' => 1,
                'net_payable' => $netPayable,
                'cash_payable' => $netPayable,
                'bank_payable' => 0,
                'override' => 1,
                'bank_name' => null,
                'subsection_id' => $emp->as_subsection_id,
                'designation_id' => $emp->as_designation_id,
                'ot_status' => $emp->as_ot
            ];
        }
        if(count($insert) > 0){
            $chunk = collect($insert)->chunk(200);
            foreach ($chunk as $key => $n) {        
                DB::table('hr_bonus_sheet')->insertOrIgnore(collect($n)->toArray());
            }
        }

        return 'success';
    }
    
    public function jobcardupdate()
    {
        
        $tb = 'hr_attendance_mbm';
        $data = DB::table($tb)
            ->where('in_date','2021-04-23')
            ->where('remarks', '!=', 'DSI')
            ->whereNotNull('in_time')
            ->whereNotNull('out_time')
            ->get();
    
        foreach ($data as $key => $v) 
        {
            if($v->in_time && $v->out_time){
                $queue = (new ProcessAttendanceOuttime($tb, $v->id, 1))
                        ->delay(Carbon::now()->addSeconds(2));
                        dispatch($queue);
            } 
        }
        return count($data);

    }
    
    public function shiftAssigned()
    {
        $year = 2021;
        $month = '04';
        $getEmployee = DB::table('hr_as_basic_info')
        ->where('as_unit_id', 2)
        ->where('as_location', 7)
        ->where('as_status', 1)
        ->get();
        $empIds = collect($getEmployee)->pluck('associate_id');

        $roster = DB::table('hr_shift_roaster')
        ->whereIn('shift_roaster_associate_id', $empIds)
        ->where('shift_roaster_year', $year)
        ->where('shift_roaster_month', $month)
        ->get()
        ->keyBy('shift_roaster_associate_id');
        // return ($roster);
        $insert = [];
        $update = [];
        foreach ($getEmployee as $key => $emp) {
            $shift = 'Ramadan Day Early First';
            
            if(isset($roster[$emp->associate_id])){
                $update[$emp->associate_id] = DB::table('hr_shift_roaster')
                ->where('shift_roaster_id', $roster[$emp->associate_id]->shift_roaster_id)
                // ->first();
                ->update(['day_24' => $shift, 'day_25' => $shift, 'day_26' => $shift, 'day_27' => $shift, 'day_28' => $shift, 'day_29' => $shift, 'day_30' => $shift]);
            }else{
                $insert[$emp->associate_id] = [
                    'shift_roaster_associate_id' => $emp->associate_id,
                    'shift_roaster_user_id' => $emp->as_id,
                    'shift_roaster_year' => $year,
                    'shift_roaster_month' => $month,
                    'day_24' => $shift,
                    'day_25' => $shift,
                    'day_26' => $shift,
                    'day_27' => $shift,
                    'day_28' => $shift,
                    'day_29' => $shift,
                    'day_30' => $shift
                ];
                
            }
        }
        // return $update;
        if(count($insert) > 0){
            $chunk = collect($insert)->chunk(200);
            foreach ($chunk as $key => $n) {        
                DB::table('hr_shift_roaster')->insertOrIgnore(collect($n)->toArray());
            }
        }

        return 'success';
        
    } 

    public function salaryCheck()
    {
        $asId = 1278;
        $tableName = 'hr_attendance_mbm';
        $getEmployee = Employee::where('as_id', $asId)->first();
        // return $getEmployee;
        $year = 2021;
        $month = '04';
        $yearMonth = $year.'-'.$month;
        $monthDayCount  = Carbon::parse($yearMonth)->daysInMonth;
        $partial = 0;
        $totalDay = 30;
        try {
            if($getEmployee != null && date('Y-m', strtotime($getEmployee->as_doj)) <= $yearMonth){
                // check lock month
                $checkL['month'] = $month;
                $checkL['year'] = $year;
                $checkL['unit_id'] = $getEmployee->as_unit_id;
                $checkLock = monthly_activity_close($checkL);
                if($checkLock == 1){
                    return 'error';
                }
                //  get benefit employee associate id wise
                $getBenefit = Benefits::
                where('ben_as_id', $getEmployee->associate_id)
                ->first();

                $empdoj = $getEmployee->as_doj;
                $empdojMonth = date('Y-m', strtotime($getEmployee->as_doj));
                $empdojDay = date('d', strtotime($getEmployee->as_doj));

                $totalDay = $totalDay;
                $today = $yearMonth.'-01';
                $firstDateMonth = Carbon::parse($today)->startOfMonth()->toDateString();
                if($empdojMonth == $yearMonth){
                    $totalDay = $totalDay - ((int) $empdojDay-1);
                    $firstDateMonth = $getEmployee->as_doj;
                }

                if($getBenefit != null){
                    
                    if($getEmployee->as_status_date != null){
                        $sDate = $getEmployee->as_status_date;
                        $sYearMonth = Carbon::parse($sDate)->format('Y-m');
                        $sDay = Carbon::parse($sDate)->format('d');


                        if($yearMonth == $sYearMonth){
                            $firstDateMonth = $getEmployee->as_status_date;
                            $totalDay = $totalDay - ((int) $sDay-1);

                            if($sDay > 1){
                                $partial = 1;
                            }
                        }
                    }

                    
                    if($monthDayCount > $totalDay){
                        $lastDateMonth = $yearMonth.'-'.$totalDay;
                    }else{
                        $lastDateMonth = Carbon::parse($today)->endOfMonth()->toDateString();
                    }
                    // get exists check this month data employee wise
                    $getSalary = HrMonthlySalary::
                    where('as_id', $getEmployee->associate_id)
                    ->where('month', $month)
                    ->where('year', $year)
                    ->first();

                    // get absent employee wise
                    $getPresentOT = DB::table($tableName)
                        ->select([
                            DB::raw('count(as_id) as present'),
                            DB::raw('SUM(ot_hour) as ot'),
                            DB::raw('COUNT(CASE WHEN late_status =1 THEN 1 END) AS late'),
                            DB::raw('COUNT(CASE WHEN remarks ="HD" THEN 1 END) AS halfday')

                        ])
                        ->where('as_id', $asId)
                        ->where('in_date','>=',$firstDateMonth)
                        ->where('in_date','<=', $lastDateMonth)
                        ->first();
                    
                    $lateCount = 0;
                    $halfCount = 0;
                    $presentOt = 0;
                    $present = 0;
                    $overtime_rate = 0;
                    if($getPresentOT){
                        $present = $getPresentOT->present??0;
                        $lateCount = $getPresentOT->late??0;
                        $halfCount = $getPresentOT->halfday??0;
                    }

                    // for ot holder

                    if($getEmployee->as_ot == 1){
                        $presentOt = $getPresentOT->ot??0;

                        // check if friday has extra ot
                        if($getEmployee->shift_roaster_status == 1 ){
                            $friday_ot = DB::table('hr_att_special')
                                            ->where('as_id', $getEmployee->as_id)
                                            ->where('in_date','>=', $firstDateMonth)
                                            ->where('in_date','<=', $lastDateMonth)
                                            ->get()
                                            ->sum('ot_hour');

                            $presentOt = $presentOt + $friday_ot;
                        }

                        $diffExplode = explode('.', $presentOt);
                        $minutes = (isset($diffExplode[1]) ? $diffExplode[1] : 0);
                        $minutes = floatval('0.'.$minutes);
                        if($minutes > 0 && $minutes != 1){
                            $min = (int)round($minutes*60);
                            $minOT = min_to_ot();
                            $minutes = $minOT[$min]??0;
                        }

                        $presentOt = $diffExplode[0]+$minutes;
                        $overtime_rate = number_format((($getBenefit->ben_basic/208)*2), 2, ".", "");
                    }


                    
                    

                    // check OT roaster employee
                    $roasterData = HolidayRoaster::select('date','remarks')
                            ->where('year', $year)
                            ->where('month', $month)
                            ->where('as_id', $getEmployee->associate_id)
                            ->where('date','>=', $firstDateMonth)
                            ->where('date','<=', $lastDateMonth)
                            ->get();

                    $rosterOtData = collect($roasterData)
                        ->where('remarks', 'OT')
                        ->pluck('date');

                    $otDayCount = 0;
                    $totalOt = count($rosterOtData);
                    // return $rosterOTCount;
                    $otDayCount = DB::table($tableName)
                        ->where('as_id', $getEmployee->as_id)
                        ->whereIn('in_date', $rosterOtData)
                        ->count();

                    
                    if($getEmployee->shift_roaster_status == 1){
                        // check holiday roaster employee
                        $getHoliday = collect($roasterData)
                            ->where('remarks', 'Holiday')
                            ->count();
                        $getHoliday = $getHoliday + ($totalOt - $otDayCount);
                    }else{
                        // check holiday roaster employee
                        $RosterHolidayCount = collect($roasterData)
                            ->where('remarks', 'Holiday')
                            ->count();
                        // check General roaster employee
                        $RosterGeneralCount = collect($roasterData)
                            ->where('remarks', 'General')
                            ->count();
                        
                        // check holiday shift employee
                        $query = YearlyHolyDay::
                            where('hr_yhp_unit', $getEmployee->as_unit_id)
                            ->where('hr_yhp_dates_of_holidays','>=', $firstDateMonth)
                            ->where('hr_yhp_dates_of_holidays','<=', $lastDateMonth)
                            ->where('hr_yhp_open_status', 0);
                            if($empdojMonth == $yearMonth){
                                $query->where('hr_yhp_dates_of_holidays','>=', $empdoj);
                            }

                            if(count($rosterOtData) > 0){
                                $query->whereNotIn('hr_yhp_dates_of_holidays', $rosterOtData);
                            }
                        $shiftHolidayCount = $query->count();
                        // OT check 
                        $queryOt = YearlyHolyDay::
                            where('hr_yhp_unit', $getEmployee->as_unit_id)
                            ->where('hr_yhp_dates_of_holidays','>=', $firstDateMonth)
                            ->where('hr_yhp_dates_of_holidays','<=', $lastDateMonth)
                            ->where('hr_yhp_open_status', 2);
                            if($empdojMonth == $yearMonth){
                                $query->where('hr_yhp_dates_of_holidays','>=', $empdoj);
                            }
                            
                            if(count($rosterOtData) > 0){
                                $queryOt->whereNotIn('hr_yhp_dates_of_holidays', $rosterOtData);
                            }
                        $getShiftOt = $queryOt->get();
                        $shiftOtCount = $getShiftOt->count();
                        $shiftOtDayCout = 0;

                        foreach ($getShiftOt as $shiftOt) {
                            $checkAtt = DB::table($tableName)
                            ->where('as_id', $getEmployee->as_id)
                            ->where('in_date', $shiftOt->hr_yhp_dates_of_holidays)
                            ->first();
                            if($checkAtt != null){
                                $shiftOtDayCout += 1;
                            }
                        }
                        
                        $shiftHolidayCount = $shiftHolidayCount + ($totalOt - $otDayCount) + ($shiftOtCount - $shiftOtDayCout);

                        if($RosterHolidayCount > 0 || $RosterGeneralCount > 0){
                            $getHoliday = ($RosterHolidayCount + $shiftHolidayCount) - $RosterGeneralCount;
                        }else{
                            $getHoliday = $shiftHolidayCount;
                        }
                    }

                    $getHoliday = $getHoliday < 0 ? 0:$getHoliday;


                    $leaveCount = DB::table('hr_leave')
                    ->select(
                        DB::raw("SUM(DATEDIFF(leave_to, leave_from)+1) AS total")
                    )
                    ->where('leave_ass_id', $getEmployee->associate_id)
                    ->where('leave_status', 1)
                    ->where('leave_from', '>=', $firstDateMonth)
                    ->where('leave_to', '<=', $lastDateMonth)
                    ->first()->total??0;

                    

                    $getAbsent = $totalDay - ($present + $getHoliday + $leaveCount);
                    if($getAbsent < 0){
                        $getAbsent = 0;
                    }
                    // get salary add deduct id form salary add deduct table
                    $getAddDeduct = SalaryAddDeduct::
                    where('associate_id', $getEmployee->associate_id)
                    ->where('month', '=', $month)
                    ->where('year', '=', $year)
                    ->first();
                    if($getAddDeduct != null){
                        $deductCost = ($getAddDeduct->advp_deduct + $getAddDeduct->cg_deduct + $getAddDeduct->food_deduct + $getAddDeduct->others_deduct);
                        $deductSalaryAdd = $getAddDeduct->salary_add;
                        $productionBonus = $getAddDeduct->bonus_add;
                        $deductId = $getAddDeduct->id;
                    }else{
                        $deductCost = 0;
                        $deductSalaryAdd = 0;
                        $deductId = null;
                        $productionBonus = 0;
                    }
                    
                    //get add absent deduct calculation
                    $perDayBasic = $getBenefit->ben_basic / 30;
                    $getAbsentDeduct = (int)($getAbsent * $perDayBasic);
                    $getHalfDeduct = (int)($halfCount * ($perDayBasic / 2));

                    $stamp = 10;
                    $payStatus = 1; // cash pay
                    if($getBenefit->ben_bank_amount != 0 && $getBenefit->ben_cash_amount != 0){
                        $payStatus = 3; // partial pay
                    }elseif($getBenefit->ben_bank_amount != 0){
                        $payStatus = 2; // bank pay
                    }

                    if($getBenefit->ben_cash_amount == 0 && $getEmployee->as_emp_type_id == 3){
                        $stamp = 0;
                    }

                    
                    // get unit wise att bonus calculation 
                    $attBonus = 0;
                    
                    /*
                     *get unit wise bonus rules 
                     *if employee joined this month, employee will get bonus 
                      only he/she joined at 1
                    */ 
                      if(($empdojMonth == $yearMonth && date('d', strtotime($getEmployee->as_doj)) > 1) || $partial == 1 ){
                        $attBonus = 0;
                      }else{
                        
                        $getBonusRule = AttendanceBonusConfig::
                        where('unit_id', $getEmployee->as_unit_id)
                        ->first();
                        if($getBonusRule != null){
                            $lateAllow = $getBonusRule->late_count;
                            $leaveAllow = $getBonusRule->leave_count;
                            $absentAllow = $getBonusRule->absent_count;
                        }else{
                            $lateAllow = 3;
                            $leaveAllow = 1;
                            $absentAllow = 1;
                        }
                        
                        if ($lateCount <= $lateAllow && $leaveCount <= $leaveAllow && $getAbsent <= $absentAllow && $getEmployee->as_emp_type_id == 3) {
                            $lastMonth = Carbon::parse($today);
                            $lastMonth = $lastMonth->startOfMonth()->subMonth()->format('m');
                            if($lastMonth == '12'){
                                $year = $year - 1;
                            }
                            $getLastMonthSalary = HrMonthlySalary::
                                where('as_id', $getEmployee->associate_id)
                                ->where('month', $lastMonth)
                                ->where('year', $year)
                                ->first();
                            if (($getLastMonthSalary != null) && ($getLastMonthSalary->attendance_bonus > 0)) {
                                if(isset($getBonusRule->second_month)) {
                                    $attBonus = $getBonusRule->second_month;
                                }
                            } else {
                                if(isset($getBonusRule->first_month)) {
                                    $attBonus = $getBonusRule->first_month;
                                }
                            }
                        }
                    }

                    // leave adjust calculate
                    $salaryAdjust = SalaryAdjustMaster::getCheckEmployeeIdMonthYearWise($getEmployee->associate_id, $month, $year);

                    $leaveAdjust = 0.00;
                    $incrementAdjust = 0;
                    $salaryAdd = 0;
                    if($salaryAdjust != null){
                        $adj = DB::table('hr_salary_adjust_details')
                            ->where('salary_adjust_master_id', $salaryAdjust->id)
                            ->get();

                        $leaveAdjust = collect($adj)->where('type',1)->sum('amount');
                        $incrementAdjust = collect($adj)->where('type',3)->sum('amount');
                        $salaryAdd = collect($adj)->where('type',2)->sum('amount');
                        
                    }

                    $leaveAdjust = ceil((float) $leaveAdjust);
                    $incrementAdjust = ceil((float) $incrementAdjust);

                    if(($empdojMonth == $yearMonth && date('d', strtotime($getEmployee->as_doj)) > 1) || $monthDayCount > $totalDay || $partial == 1){
                        $perDayGross   = $getBenefit->ben_current_salary/$monthDayCount;
                        $totalGrossPay = ($perDayGross * $totalDay);
                        $salaryPayable = $totalGrossPay - ($getAbsentDeduct + $getHalfDeduct + $deductCost + $stamp);
                    }else{

                        $salaryPayable = $getBenefit->ben_current_salary - ($getAbsentDeduct + $getHalfDeduct + $deductCost + $stamp);
                    }

                    $ot = ((float)($overtime_rate) * ($presentOt));
                    
                    $totalPayable = ceil((float)($salaryPayable + $ot + $deductSalaryAdd + $attBonus + $productionBonus + $leaveAdjust + $salaryAdd + $incrementAdjust));

                    // cash & bank part
                    $tds = $getBenefit->ben_tds_amount??0;
                    if($payStatus == 1){
                        $tds = 0;
                        $cashPayable = $totalPayable;
                        $bankPayable = 0; 
                    }elseif($payStatus == 2){
                        $cashPayable = 0;
                        $bankPayable = $totalPayable;
                    }else{
                        if($getBenefit->ben_bank_amount <= $totalPayable){
                            $cashPayable = $totalPayable - $getBenefit->ben_bank_amount;
                            $bankPayable = $getBenefit->ben_bank_amount;
                        }else{
                            $cashPayable = 0;
                            $bankPayable = $totalPayable;
                        }
                    }

                    if($bankPayable > 0 && $tds > 0 && $bankPayable > $tds){
                        $bankPayable = $bankPayable - $tds;
                    }else{
                        $tds = 0;
                    }

                    $salary = [
                        'ot_status' => $getEmployee->as_ot,
                        'unit_id' => $getEmployee->as_unit_id,
                        'designation_id' => $getEmployee->as_designation_id,
                        'sub_section_id' => $getEmployee->as_subsection_id,
                        'location_id' => $getEmployee->as_location,
                        'pay_type' => $getBenefit->bank_name,
                        'gross' => $getBenefit->ben_current_salary,
                        'basic' => $getBenefit->ben_basic,
                        'house' => $getBenefit->ben_house_rent,
                        'medical' => $getBenefit->ben_medical,
                        'transport' => $getBenefit->ben_transport,
                        'food' => $getBenefit->ben_food,
                        'late_count' => $lateCount,
                        'present' => $present,
                        'holiday' => $getHoliday,
                        'absent' => $getAbsent,
                        'leave' => $leaveCount,
                        'absent_deduct' => $getAbsentDeduct,
                        'half_day_deduct' => $getHalfDeduct,
                        'salary_add_deduct_id' => $deductId,
                        'salary_payable' => $salaryPayable,
                        'ot_rate' => $overtime_rate,
                        'ot_hour' => $presentOt,
                        'attendance_bonus' => $attBonus,
                        'production_bonus' => $productionBonus,
                        'leave_adjust' => $leaveAdjust,
                        'stamp' => $stamp,
                        'pay_status' => $payStatus,
                        'emp_status' => $getEmployee->as_status,
                        'total_payable' => $totalPayable,
                        'cash_payable' => $cashPayable,
                        'bank_payable' => $bankPayable,
                        'tds' => $tds,
                        'roaster_status' => $getEmployee->shift_roaster_status
                    ];

                    
                }
            }
            return $salary;

        } catch (\Exception $e) {
            return $e->getMessage();
            
        }
    }
    public function slaryjob()
    {
        $asId =6936;//15794;//9071; //3762;
        $year = 2021;
        $month = '06';
        $totalDay = 30;
        return $this->salary->employeeMonthlySalaryProcess($asId, $month, $year, $totalDay);
    }

    public function holidayRoasterUpload(){
        $data = [];

        $getEmployee = DB::table('hr_as_basic_info')
        ->where('as_unit_id', 2)
        ->where('as_location', 7)
        ->where('as_status', 1)
        ->get()
        ->keyBy('associate_id');
        $a = array();
        foreach($data as $d){
            if(isset($getEmployee[$d['associate_id']])){
                $emp = $getEmployee[$d['associate_id']];
                $flag = 0;
                $date = date('Y-m-d', strtotime($d['day']));
                //$a[] = $date; //$getEmployee[$d['associate_id']];
                // check att

                $checkAtt = DB::table('hr_attendance_ceil')
                ->where('as_id', $emp->as_id)
                ->where('in_date', $date)
                ->first();
                if($checkAtt != null){
                    $flag = 1;
                    $a[] = 'att '.$emp->associate_id.' - '.$date;
                }

                // check leave
                $getLeave = DB::table('hr_leave')
                ->where('leave_ass_id', $emp->associate_id)
                ->where('leave_from', '<=', $date)
                ->where('leave_to', '>=', $date)
                ->where('leave_status',1)
                ->first();
                if($getLeave != null){
                    $a[] = $flag.'leave- '.$emp->associate_id;
                }
                // check holiday
                $getHoliday = HolidayRoaster::getHolidayYearMonthAsIdDateWise(2021, '05', $emp->associate_id, $date);
                if($getHoliday != null && $getHoliday->remarks == 'Holiday'){
                    $flag = 1;
                    $a[] = $flag.'holiday- '.$emp->associate_id;
                }else if($getHoliday == null){
                    if($emp->shift_roaster_status == 0){
                        $getYearlyHoliday = YearlyHolyDay::getCheckUnitDayWiseHoliday($emp->as_unit_id, $date);
                         
                        if($getYearlyHoliday != null && $getYearlyHoliday->hr_yhp_open_status == 0){
                            $flag = 1;
                            $a[] = $flag.'holiday roster- '.$emp->associate_id;
                        }
                    }
                }
                
                // insert holiday roaster
                if($flag == 0){
                    DB::table('hr_absent')
                    ->where('associate_id', $emp->associate_id)
                    ->where('date', $date)
                    ->delete();
                    // salary generate
                    DB::table('holiday_roaster')
                    ->insert([
                        'year' => 2021,
                        'month' => '05',
                        'as_id' => $emp->associate_id,
                        'date' => $date,
                        'remarks' => 'Holiday',
                        'comment' => 'Alternative Holiday',
                        'status' => 1
                    ]);

                    // salary process
                    $queue = (new ProcessUnitWiseSalary('hr_attendance_ceil', '05', 2021, $emp->as_id, 31))
                            ->onQueue('salarygenerate')
                            ->delay(Carbon::now()->addSeconds(2));
                            dispatch($queue);
                }


            }
        }
        return $a;
    }
    public function checkNoData(){
        $getEmployee = DB::table('hr_as_basic_info')
        ->where('as_unit_id', 8)
        ->where('as_status', 1)
        ->get();
        $date = '2021-05-15';
        foreach($getEmployee as $emp){
            $flag = 0;
            $checkAtt = DB::table('hr_attendance_ceil')
            ->where('as_id', $emp->as_id)
            ->where('in_date', $date)
            ->first();
            if($checkAtt == ''){
                $flag = 1;
            }
            // 
            $getLeave = DB::table('hr_leave')
            ->where('leave_ass_id', $emp->associate_id)
            ->where('leave_from', '<=', $date)
            ->where('leave_to', '>=', $date)
            ->where('leave_status',1)
            ->first();
            if($getLeave == ''){
                $flag = 1;
            }

            $getHoliday = HolidayRoaster::getHolidayYearMonthAsIdDateWise(2021, '05', $emp->associate_id, $date);
            if($getHoliday != null && $getHoliday->remarks == 'Holiday'){
                $flag = 1;
            }

            if($flag == 0){
                $a[] = $emp->associate_id;
            }
        }

        return $a;
    }

    public function unitTransfer(){
        $getData = array();

        foreach($getData as $data){
            $associate = $data[0];
            $floor = $data[1];
            $line = $data[2];
            // get Floor
            $getfloor = '';
            if($floor != '' && $floor != null){
                $getfloor = DB::table('hr_floor')
                ->where('hr_floor_unit_id', 1)
                ->where('hr_floor_name', $floor)
                ->pluck('hr_floor_id')
                ->first();
            }

            // get Line
            $getline = '';
            if($line != '' && $line != null){
                $getline = DB::table('hr_line')
                ->where('hr_line_unit_id', 1)
                ->where('hr_line_name', $line)
                ->first();
                if($getline != null){
                    $getfloor = $getline->hr_line_floor_id;
                    $getline = $getline->hr_line_id;
                }
            }
            
            $d = [
                'as_unit_id' => 1,
                'as_location' => 6,
                'as_floor_id' => $getfloor,
                'as_line_id' => $getline
            ];

            DB::table('hr_as_basic_info')
            ->where('associate_id', $associate)
            ->update($d);
        }
        return 'success';
    }

    public function attendanceEmployeeList()
    {
        $getatt = DB::table('hr_attendance_mbm AS a')
            ->leftJoin('hr_shift AS s', 'a.hr_shift_code', 's.hr_shift_code')
            ->where('a.in_date', '2021-06-02')
            ->whereNotNull('a.out_time')
            ->where('a.out_time', '>', '2021-06-03 12:59:59')
            ->where('s.hr_shift_night_flag', 0)
            ->get();
        $getEmployee = DB::table('hr_as_basic_info')
        ->whereIn('as_unit_id', [1,4,5])
        ->where('as_status', 1)
        ->get()
        ->keyBy('as_id');
        $department = department_by_id();
        $designation = designation_by_id();
        $d = [];
        foreach ($getatt as $att) {
            $emp = $getEmployee[$att->as_id];
            $d[] = array(
                'Associate Id' => $emp->associate_id,
                'Oracle Id' => $emp->as_oracle_code,
                'Name' => $emp->as_name,
                'Designation' => $designation[$emp->as_designation_id]['hr_designation_name']??'',
                'Department' => $department[$emp->as_department_id]['hr_department_name']??'',
                'Employee Type' => $emp->as_emp_type_id==3?'Worker':'Staff',
                'In Time' => $att->in_time,
                'Out Time' =>$att->out_time
                
            );
        }
        return (new FastExcel(collect($d)))->download('Employee.xlsx');
    }

    public function lateCountUpdate(){
        $getatt = DB::table('hr_attendance_cew AS a')
            //->leftJoin('hr_shift AS s', 'a.hr_shift_code', 's.hr_shift_code')
            ->where('a.late_status', 1)
            ->whereBetween('a.in_date', ['2021-05-01', '2021-05-31'])
            ->where('a.in_time', 'LIKE', '%04:%')
            ->get();
        return $getatt;
    }

    public function auditHistory()
    {
        $month = '05';
        $year = '2021';
        $unit = 1;
        $getEmployee = DB::table("hr_as_basic_info")
        ->where('as_unit_id', $unit)
        ->get()
        ->keyBy('as_id');

        $getAudit = DB::table('salary_audit_individual')
        ->where('unit_id', $unit)
        ->where('month', $month)
        ->where('year', $year)
        ->get();

        $department = department_by_id();
        $designation = designation_by_id();
        $unit = unit_by_id();
        $d = [];
        foreach ($getAudit as $att) {
            $emp = $getEmployee[$att->as_id];
            $d[] = array(
                'Associate Id' => $emp->associate_id,
                'Oracle Id' => $emp->as_oracle_code,
                'Name' => $emp->as_name,
                'Designation' => $designation[$emp->as_designation_id]['hr_designation_name']??'',
                'Department' => $department[$emp->as_department_id]['hr_department_name']??'',
                'Unit' => $unit[$emp->as_unit_id]['hr_unit_name']??'',
                'Audited' => $getEmployee[$att->audit_by]->as_name??''
            );
        }
        $file = 'Salary Audit History - ('.$unit[$emp->as_unit_id]['hr_unit_short_name']??''.' - '.$year.'-'.$month.')';
        return (new FastExcel(collect($d)))->download($file.'.xlsx');
    }

    public function incentiveBonus($value='')
    {
        $getData = [];
        // $getEmployee = DB::table('hr_as_basic_info')
        // ->whereIn('as_unit_id', [1,4,5])
        // ->get()
        // ->keyBy('associate_id');
        $d = [];
        $ud = [];
        foreach($getData as $data){
            $employee = $getEmployee[$data['id']]??'';
            $associate_id = $getEmployee[$data['id']]??'';
            if($associate_id != '' && $associate_id != null){
                $d[] = [
                    'as_id' => $employee->as_id,
                    'date' => date('Y-m-d', strtotime($data['date'])),
                    'amount' => $data['amount'],
                    'line_id' => $data['Lineno']
                ];
            }else{
                $ud[] = $data;
            }
        }
        return $d;
        if(count($d) > 0){
            $chunk = collect($d)->chunk(200);
            foreach ($chunk as $key => $n) {        
                DB::table('hr_incentive_bonus')->insertOrIgnore(collect($n)->toArray());
            }
        }
        return ($ud);
        return count($d);
    }
    public function incentiveBonusAql($value='')
    {
        $getData = array(
            0 => array('ID' => '1000', 'amount' => '40'),
            1 => array('ID' => '1001', 'amount' => '40'),
            2 => array('ID' => '1024', 'amount' => '40'),
            3 => array('ID' => '1031', 'amount' => '40'),
            4 => array('ID' => '1044', 'amount' => '40'),
            5 => array('ID' => '1047', 'amount' => '40'),
            6 => array('ID' => '1079', 'amount' => '40'),
            7 => array('ID' => '1089', 'amount' => '40'),
            8 => array('ID' => '1115', 'amount' => '40'),
            9 => array('ID' => '1117', 'amount' => '40'),
            10 => array('ID' => '1121', 'amount' => '40'),
            11 => array('ID' => '1127', 'amount' => '40'),
            12 => array('ID' => '1213', 'amount' => '40'),
            13 => array('ID' => '1220', 'amount' => '40'),
            14 => array('ID' => '1236', 'amount' => '40'),
            15 => array('ID' => '1241', 'amount' => '40'),
            16 => array('ID' => '1257', 'amount' => '40'),
            17 => array('ID' => '1314', 'amount' => '40'),
            18 => array('ID' => '1323', 'amount' => '40'),
            19 => array('ID' => '1329', 'amount' => '40'),
            20 => array('ID' => '1347', 'amount' => '40'),
            21 => array('ID' => '1385', 'amount' => '40'),
            22 => array('ID' => '1387', 'amount' => '40'),
            23 => array('ID' => '1397', 'amount' => ''),
            24 => array('ID' => '1429', 'amount' => '40'),
            25 => array('ID' => '1468', 'amount' => '40'),
            26 => array('ID' => '1469', 'amount' => ''),
            27 => array('ID' => '1475', 'amount' => '40'),
            28 => array('ID' => '1483', 'amount' => '40'),
            29 => array('ID' => '1491', 'amount' => '40'),
            30 => array('ID' => '1498', 'amount' => '40'),
            31 => array('ID' => '1543', 'amount' => '40'),
            32 => array('ID' => '1579', 'amount' => '40'),
            33 => array('ID' => '1617', 'amount' => '40'),
            34 => array('ID' => '1714', 'amount' => '40'),
            35 => array('ID' => '1719', 'amount' => '40'),
            36 => array('ID' => '1725', 'amount' => '40'),
            37 => array('ID' => '1889', 'amount' => '40'),
            38 => array('ID' => '2157', 'amount' => '40'),
            39 => array('ID' => '2354', 'amount' => '40'),
            40 => array('ID' => '2465', 'amount' => '40'),
            41 => array('ID' => '2540', 'amount' => '40'),
            42 => array('ID' => '2588', 'amount' => '40'),
            43 => array('ID' => '2682', 'amount' => '40'),
            44 => array('ID' => '2732', 'amount' => ''),
            45 => array('ID' => '2741', 'amount' => '40'),
            46 => array('ID' => '112833', 'amount' => '40'),
            47 => array('ID' => '2846', 'amount' => '40'),
            48 => array('ID' => '2866', 'amount' => '40'),
            49 => array('ID' => '2956', 'amount' => '25'),
            50 => array('ID' => '3047', 'amount' => '25'),
            51 => array('ID' => '3053', 'amount' => '25'),
            52 => array('ID' => '3183', 'amount' => '25'),
            53 => array('ID' => '3584', 'amount' => '25'),
            54 => array('ID' => '3637', 'amount' => ''),
            55 => array('ID' => '3757', 'amount' => '25'),
            56 => array('ID' => '3898', 'amount' => '40'),
            57 => array('ID' => '4047', 'amount' => '40'),
            58 => array('ID' => '4049', 'amount' => '40'),
            59 => array('ID' => '4204', 'amount' => '40'),
            60 => array('ID' => '6258', 'amount' => '40'),
            61 => array('ID' => '111797', 'amount' => '40'),
            62 => array('ID' => '112797', 'amount' => '40'),
            63 => array('ID' => '113097', 'amount' => '40'),
            64 => array('ID' => '111937', 'amount' => '40'),
            65 => array('ID' => '112828', 'amount' => '40'),
            66 => array('ID' => '111930', 'amount' => '40'),
            67 => array('ID' => '111936', 'amount' => '40'),
            68 => array('ID' => '112799', 'amount' => '40'),
        );
        $d = [];
        $ud = [];
        foreach($getData as $data){
            $query = DB::table('hr_as_basic_info')
            ->where('as_unit_id', 3);
            if(strlen($data['ID']) > 4){
                $query->where('associate_id', 'LIKE', '%'.$data['ID'].'%');
            }else{
                $query->where('as_oracle_code', 'LIKE', '%'.$data['ID'].'%');
            }
            $employee = $query->first();
            $date = '2021-06-15';
            $line = 'A02';
            if($employee != '' && $employee->as_id != '' && $data['amount'] != ''){
                $d[] = [
                    'as_id' => $employee->as_id,
                    'date' => date('Y-m-d', strtotime($date)),
                    'amount' => $data['amount'],
                    'line_id' => $line
                ];
            }else{
                $ud[] = $data;
            }
        }
        return $ud;
        if(count($d) > 0){
            $chunk = collect($d)->chunk(200);
            foreach ($chunk as $key => $n) {        
                DB::table('hr_incentive_bonus')->insertOrIgnore(collect($n)->toArray());
            }
        }
        return ($ud);
        return count($d);
    }

    public function workingWorkReport()
    {
        //         $day = date('w');
        // echo $week_start = date('m-d-Y', strtotime('-'.$day.' days')); echo " ";
        // echo $week_end = date('m-d-Y', strtotime('+'.(6-$day).' days'));
        // exit;

                
            
        $en = CarbonImmutable::now()->locale('en_US');
        $ar = CarbonImmutable::now()->locale('ar');


        // dd($en->firstWeekDay);                           // int(0)
        // dd($en->lastWeekDay);                            // int(6)
        // dd($en->startOfWeek()->format('Y-m-d H:i'));     // string(16) "2021-05-16 00:00"
        // dd($en->endOfWeek()->format('Y-m-d H:i'));       // string(16) "2021-05-22 23:59"



        // We still can force to use an other day as start/end of week
        $start = $en->startOfWeek(Carbon::SATURDAY);
        $end = $en->endOfWeek(Carbon::FRIDAY);
        // dd($start->format('Y-m-d'));                 // string(16) "2021-05-18 00:00"
        // var_dump($end->format('Y-m-d'));                   // string(16) "2021-05-24 23:59"
 








        $month = '03';
        $year = '2021';
        date_default_timezone_set('Asia/Dhaka');
        $startDate = date('Y-m-d', strtotime($year.'-'.$month.'-01'));
        $endDate = date('Y-m-t', strtotime($year.'-'.$month.'-01'));
        // max working work 
        // $getAtt = DB::table('hr_attendance_mbm AS m')
        // ->join('hr_as_basic_info AS b', 'm.as_id', 'b.as_id')
        // ->join('hr_monthly_salary AS sa', 'b.associate_id', 'sa.as_id')
        // ->join('hr_shift AS s', 's.hr_shift_code', 'm.hr_shift_code')
        // ->select('m.as_id', 'b.associate_id', 'b.as_name', DB::raw('count(*) as total'), DB::raw('sum((TIMESTAMPDIFF(minute, concat(in_date," ",hr_shift_start_time), out_time) - s.hr_shift_break_time) / 60) as groupHourDuration'))
        // ->whereBetween('m.in_date', [$startDate, $endDate])
        // ->where('sa.month', $month)
        // ->where('sa.year', $year)
        // ->where('sa.ot_status', 1)
        // ->orderBy('groupHourDuration', 'desc')
        // ->groupBy('m.as_id')
        // ->get()
        // // ->max('groupHourDuration');
        // ->where('associate_id', '', '21D111214N');
        // dd($getAtt);

        // weekly
        $getAtt = DB::table('hr_attendance_mbm AS m')
        ->join('hr_as_basic_info AS b', 'm.as_id', 'b.as_id')
        ->join('hr_monthly_salary AS sa', 'b.associate_id', 'sa.as_id')
        ->join('hr_shift AS s', 's.hr_shift_code', 'm.hr_shift_code')
        ->select('m.as_id', 'm.in_date', DB::raw('((TIMESTAMPDIFF(minute, in_time, out_time) - s.hr_shift_break_time) / 60) as groupHourDuration'))
        ->whereBetween('m.in_date', [$startDate, $endDate])
        ->where('sa.month', $month)
        ->where('sa.year', $year)
        ->where('sa.ot_status', 1)
        ->orderBy('groupHourDuration', 'desc')
        ->get()
        ->groupBy(function($date) {
            return Carbon::parse($date->in_date)->format('W');
        })->map(function($q){
            return collect($q)->sum('groupHourDuration');
        });
        dd($getAtt);
        // $getAtt = DB::table('hr_attendance_mbm AS m')
        // ->join('hr_shift AS s', 's.hr_shift_code', 'm.hr_shift_code')
        // ->select('as_id', 'in_date', DB::raw('((TIMESTAMPDIFF(minute, in_time, out_time) - s.hr_shift_break_time) / 60) as groupHourDuration'))
        // ->whereBetween('m.in_date', [$startDate, $endDate])
        // ->orderBy('groupHourDuration', 'desc')
        // ->get()
        // ->groupBy(function($date) {
        //     return Carbon::parse($date->in_date)->format('W');
        // })->map(function($q){
        //     return collect($q)->groupBy('as_id')
        //             ->map(function($p){
        //                 return $p->sum('groupHourDuration');
        //             })
        //             ->filter(function($w){
        //                 return $w > 72;
        //             })->count();
        // });
        //->where('groupHourDuration', '>', 72);
        
        
        // monthly done
        $getAtt = DB::table('hr_attendance_mbm AS m')
        ->join('hr_as_basic_info AS b', 'm.as_id', 'b.as_id')
        ->join('hr_monthly_salary AS sa', 'b.associate_id', 'sa.as_id')
        ->join('hr_shift AS s', 's.hr_shift_code', 'm.hr_shift_code')
        ->select('m.as_id' , DB::raw('count(*) as total'), DB::raw('sum((TIMESTAMPDIFF(minute, in_time, out_time) - s.hr_shift_break_time) / 60) as groupHourDuration'))
        ->whereBetween('m.in_date', [$startDate, $endDate])
        ->where('sa.month', $month)
        ->where('sa.year', $year)
        ->where('sa.ot_status', 1)
        ->orderBy('groupHourDuration', 'desc')
        ->groupBy('m.as_id')
        ->get()
        ->where('groupHourDuration', '>', 260);
        // $d = collect($getAtt)->map(function($q){

        // });

        dd($getAtt);
    }

    public function manualLateRemove()
    {
        $startDate = '2021-06-01';
        $endDate = '2021-06-01';
        $month = '06';
        $year = 2021;
        $tb = 'hr_attendance_mbm';
        $getAtt = DB::table('hr_attendance_mbm AS m')
        ->join('hr_as_basic_info AS b', 'm.as_id', 'b.as_id')
        ->join('hr_monthly_salary AS sa', 'b.associate_id', 'sa.as_id')
        ->join('hr_shift AS s', 's.hr_shift_code', 'm.hr_shift_code')
        ->select('m.*', 's.hr_shift_start_time')
        ->whereBetween('m.in_date', [$startDate, $endDate])
        ->where('s.hr_shift_night_flag', 0)
        ->where('m.late_status', 1)
        ->where('sa.month', $month)
        ->where('sa.year', $year)
        ->where('sa.ot_status', 1)
        ->get();
        $d = [];
        foreach ($getAtt as $v) {
            
            DB::table('hr_attendance_mbm')
            ->where('id', $v->id)
            ->update([
                'late_status' => 0,
                'remarks' => 'BM'
            ]);
            
            if($v->out_time){
                $queue = (new ProcessAttendanceOuttime($tb, $v->id, 1))
                        ->delay(Carbon::now()->addSeconds(2));
                        dispatch($queue);
            } 
        }
        return 'success';
    }
    public function manualInPunch()
    {
        $startDate = '2021-06-01';
        $endDate = '2021-06-30';
        $month = '06';
        $year = 2021;
        $tb = 'hr_attendance_mbm';
        $getAtt = DB::table('hr_attendance_mbm AS m')
        ->join('hr_as_basic_info AS b', 'm.as_id', 'b.as_id')
        ->join('hr_monthly_salary AS sa', 'b.associate_id', 'sa.as_id')
        ->join('hr_shift AS s', 's.hr_shift_code', 'm.hr_shift_code')
        ->select('m.*', 's.hr_shift_start_time')
        ->whereBetween('m.in_date', [$startDate, $endDate])
        ->where(function($query) {
            $query->where('m.remarks', 'DSI')
                  ->orWhereNull('m.in_time');
        })
        ->where('sa.month', $month)
        ->where('sa.year', $year)
        ->where('sa.ot_status', 1)
        ->get();
        $d = [];
        foreach ($getAtt as $v) {
            $inDate = $v->in_date.' '.$v->hr_shift_start_time;
            $inTime = date('Y-m-d H:i:s', strtotime('+5 minutes', strtotime($inDate)));
            $d[] = $inTime;
            DB::table('hr_attendance_mbm')
            ->where('id', $v->id)
            ->update([
                'in_time' => $inTime,
                'late_status' => 1,
                'remarks' => 'BM'
            ]);
            
            if($v->out_time){
                $queue = (new ProcessAttendanceOuttime($tb, $v->id, 1))
                        ->delay(Carbon::now()->addSeconds(2));
                        dispatch($queue);
            } 
        }
        return $d;
    }

    public function inactiveEmpSalaryRemove()
    {
        $getEmployee = DB::table('hr_as_basic_info')
        ->where('as_status', '!=', 1)
        ->get();
        $month = '07';
        $year = '2021';
        $d = [];
        foreach($getEmployee as $emp){
            $d[] = DB::table('hr_monthly_salary')
            ->where('month', $month)
            ->where('year', $year)
            ->where('as_id', $emp->associate_id)
            ->where('emp_status', 1)
            ->get();
        }

        return $d;
    }
}
