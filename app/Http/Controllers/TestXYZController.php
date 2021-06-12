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
        return $this->incentiveBonus();
        return "";
        $data = array();
        $getBasic = DB::table('hr_as_basic_info')
        ->select('as_id', 'as_rfid_code', 'as_oracle_code', 'as_unit_id')
        ->whereIn('as_unit_id', [3,8])
    //  ->where('as_rfid_code', 'LIKE', '#%')
        ->whereRaw('LENGTH(as_rfid_code) < 10')
        ->get();
    //  ->pluck('as_oracle_code');
        return ($getBasic);
        foreach ($getBasic as $emp) {
            $rfid = ltrim($emp->as_rfid_code,'#');
    //      $rfid = str_pad($emp->as_rfid_code, 10, "0", STR_PAD_LEFT); 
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
        
            
        
        $data = [];
        
        $emp = DB::table('hr_as_basic_info as b')
                ->select('b.as_id','b.associate_id','ben.ben_current_salary','b.as_oracle_code')
                ->leftJoin('hr_benefits as ben','b.associate_id','ben.ben_as_id')
                ->where('b.as_unit_id', 8)
                ->where('b.as_location', 11)
                ->where('b.as_status',1)
                ->whereIn('b.as_oracle_code', array_keys($data))
                ->get()->keyBy('as_oracle_code');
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
                    'bank_no' => $d
                  ]);
                  
           $queue = (new ProcessUnitWiseSalary('hr_attendance_cew', '03', 2021, $emp[$key]->as_id, 31))
                            ->onQueue('salarygenerate')
                            ->delay(Carbon::now()->addSeconds(2));
                            dispatch($queue);
            }else{
                $dp[$key] = $d;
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
        $asId =16489;//15794;//9071; //3762;
        $year = 2021;
        $month = '05';
        $totalDay = 31;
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
        $getData = array(
                0 => array('id' => '15K100553N', 'amount' => '50', 'date' => '5/27/2021', 'Lineno' => '14'),
                1 => array('id' => '04E100570N', 'amount' => '50', 'date' => '5/27/2021', 'Lineno' => '14'),
                2 => array('id' => '11G101017N', 'amount' => '50', 'date' => '5/27/2021', 'Lineno' => '14'),
                3 => array('id' => '11D100977N', 'amount' => '50', 'date' => '5/27/2021', 'Lineno' => '14'),
                4 => array('id' => '16L106546N', 'amount' => '50', 'date' => '5/27/2021', 'Lineno' => '14'),
                5 => array('id' => '15A100903N', 'amount' => '50', 'date' => '5/27/2021', 'Lineno' => '14'),
                6 => array('id' => '11J100526N', 'amount' => '50', 'date' => '5/27/2021', 'Lineno' => '14'),
                7 => array('id' => '12L101283N', 'amount' => '50', 'date' => '5/27/2021', 'Lineno' => '14'),
                8 => array('id' => '18C100674N', 'amount' => '50', 'date' => '5/27/2021', 'Lineno' => '14'),
                9 => array('id' => '11M100217N', 'amount' => '25', 'date' => '5/27/2021', 'Lineno' => '14'),
                10 => array('id' => '19C101160N', 'amount' => '50', 'date' => '5/27/2021', 'Lineno' => '14'),
                11 => array('id' => '12A100758N', 'amount' => '50', 'date' => '5/27/2021', 'Lineno' => '14'),
                12 => array('id' => '11A100306N', 'amount' => '25', 'date' => '5/27/2021', 'Lineno' => '14'),
                13 => array('id' => '17L100532N', 'amount' => '50', 'date' => '5/27/2021', 'Lineno' => '14'),
                14 => array('id' => '16D100484N', 'amount' => '50', 'date' => '5/27/2021', 'Lineno' => '14'),
                15 => array('id' => '19J101205N', 'amount' => '50', 'date' => '5/27/2021', 'Lineno' => '14'),
                16 => array('id' => '21E111807N', 'amount' => '50', 'date' => '5/27/2021', 'Lineno' => '14'),
                17 => array('id' => '19C101113N', 'amount' => '50', 'date' => '5/27/2021', 'Lineno' => '14'),
                18 => array('id' => '19J101208N', 'amount' => '50', 'date' => '5/27/2021', 'Lineno' => '14'),
                19 => array('id' => '21A501115O', 'amount' => '50', 'date' => '5/27/2021', 'Lineno' => '14'),
                20 => array('id' => '21E501462O', 'amount' => '50', 'date' => '5/27/2021', 'Lineno' => '14'),
                21 => array('id' => '15E500100O', 'amount' => '50', 'date' => '5/27/2021', 'Lineno' => '14'),
                22 => array('id' => '21E112142N', 'amount' => '40', 'date' => '5/27/2021', 'Lineno' => '14'),
                23 => array('id' => '19M106535N', 'amount' => '35', 'date' => '5/27/2021', 'Lineno' => '14'),
                24 => array('id' => '21C110571N', 'amount' => '50', 'date' => '5/27/2021', 'Lineno' => '14'),
                25 => array('id' => '21A109100N', 'amount' => '50', 'date' => '5/27/2021', 'Lineno' => '14'),
                26 => array('id' => '19M106534N', 'amount' => '35', 'date' => '5/27/2021', 'Lineno' => '14'),
                27 => array('id' => '21C110645N', 'amount' => '50', 'date' => '5/27/2021', 'Lineno' => '14'),
                28 => array('id' => '20M108588N', 'amount' => '50', 'date' => '5/27/2021', 'Lineno' => '14'),
                29 => array('id' => '20K106780N', 'amount' => '50', 'date' => '5/27/2021', 'Lineno' => '14'),
                30 => array('id' => '21E111819N', 'amount' => '50', 'date' => '5/27/2021', 'Lineno' => '14'),
                31 => array('id' => '21E111923N', 'amount' => '50', 'date' => '5/27/2021', 'Lineno' => '14'),
                32 => array('id' => '12L100219N', 'amount' => '25', 'date' => '5/27/2021', 'Lineno' => '14'),
                33 => array('id' => '20K106805N', 'amount' => '50', 'date' => '5/27/2021', 'Lineno' => '14'),
                34 => array('id' => '12F101005N', 'amount' => '50', 'date' => '5/27/2021', 'Lineno' => '14'),
                35 => array('id' => '21A108888N', 'amount' => '50', 'date' => '5/27/2021', 'Lineno' => '14'),
                36 => array('id' => '19K106082N', 'amount' => '50', 'date' => '5/27/2021', 'Lineno' => '14'),
                37 => array('id' => '19E100084N', 'amount' => '35', 'date' => '5/27/2021', 'Lineno' => '14'),
                38 => array('id' => '20M108375N', 'amount' => '50', 'date' => '5/27/2021', 'Lineno' => '14'),
                39 => array('id' => '19L106216N', 'amount' => '50', 'date' => '5/27/2021', 'Lineno' => '14'),
                40 => array('id' => '13L100866N', 'amount' => '50', 'date' => '5/27/2021', 'Lineno' => '14'),
                41 => array('id' => '19F101129N', 'amount' => '50', 'date' => '5/27/2021', 'Lineno' => '14'),
                42 => array('id' => '15B100725N', 'amount' => '50', 'date' => '5/27/2021', 'Lineno' => '14'),
                43 => array('id' => '20M108746N', 'amount' => '50', 'date' => '5/27/2021', 'Lineno' => '14'),
                44 => array('id' => '20M108378N', 'amount' => '50', 'date' => '5/27/2021', 'Lineno' => '14'),
                45 => array('id' => '09M106154N', 'amount' => '50', 'date' => '5/27/2021', 'Lineno' => '14'),
                46 => array('id' => '20M108512N', 'amount' => '35', 'date' => '5/27/2021', 'Lineno' => '14'),
                47 => array('id' => '21A108861N', 'amount' => '50', 'date' => '5/27/2021', 'Lineno' => '14'),
                48 => array('id' => '21D111240N', 'amount' => '50', 'date' => '5/27/2021', 'Lineno' => '14'),
                49 => array('id' => '21E501463O', 'amount' => '50', 'date' => '5/27/2021', 'Lineno' => '14'),
                50 => array('id' => '21D111178N', 'amount' => '35', 'date' => '5/27/2021', 'Lineno' => '14'),
                51 => array('id' => '21E111820N', 'amount' => '50', 'date' => '5/27/2021', 'Lineno' => '14'),
                52 => array('id' => '21A108887N', 'amount' => '50', 'date' => '5/27/2021', 'Lineno' => '14'),
                53 => array('id' => '10J100907N', 'amount' => '50', 'date' => '5/27/2021', 'Lineno' => '14'),
                54 => array('id' => '19L106159N', 'amount' => '50', 'date' => '5/27/2021', 'Lineno' => '14'),
                55 => array('id' => '20K106840N', 'amount' => '50', 'date' => '5/27/2021', 'Lineno' => '14'),
                56 => array('id' => '13H100278N', 'amount' => '25', 'date' => '5/27/2021', 'Lineno' => '14'),
                57 => array('id' => '16M100710N', 'amount' => '50', 'date' => '5/27/2021', 'Lineno' => '14'),
                58 => array('id' => '10C100458N', 'amount' => '50', 'date' => '5/27/2021', 'Lineno' => '14'),
                59 => array('id' => '17C100816N', 'amount' => '50', 'date' => '5/27/2021', 'Lineno' => '14'),
                60 => array('id' => '08E100562N', 'amount' => '50', 'date' => '5/27/2021', 'Lineno' => '14'),
                61 => array('id' => '18J100908N', 'amount' => '50', 'date' => '5/27/2021', 'Lineno' => '14'),
                62 => array('id' => '18A100809N', 'amount' => '50', 'date' => '5/27/2021', 'Lineno' => '14'),
                63 => array('id' => '03D100564N', 'amount' => '50', 'date' => '5/27/2021', 'Lineno' => '14'),
                64 => array('id' => '21A108868N', 'amount' => '50', 'date' => '5/27/2021', 'Lineno' => '14'),
                65 => array('id' => '12A100696N', 'amount' => '50', 'date' => '5/27/2021', 'Lineno' => '14'),
                66 => array('id' => '98J100594N', 'amount' => '50', 'date' => '5/27/2021', 'Lineno' => '14'),
                67 => array('id' => '13F100923N', 'amount' => '50', 'date' => '5/27/2021', 'Lineno' => '14'),
                68 => array('id' => '20K106861N', 'amount' => '50', 'date' => '5/27/2021', 'Lineno' => '14'),
                69 => array('id' => '11A106098N', 'amount' => '50', 'date' => '5/27/2021', 'Lineno' => '14'),
                70 => array('id' => '90A100572N', 'amount' => '50', 'date' => '5/27/2021', 'Lineno' => '14'),
                71 => array('id' => '15M101904N', 'amount' => '40', 'date' => '5/27/2021', 'Lineno' => '14'),
                72 => array('id' => '21E111924N', 'amount' => '50', 'date' => '5/27/2021', 'Lineno' => '14'),
                73 => array('id' => '12E100229N', 'amount' => '25', 'date' => '5/27/2021', 'Lineno' => '14'),
                74 => array('id' => '20M108486N', 'amount' => '25', 'date' => '5/27/2021', 'Lineno' => '16+17'),
                75 => array('id' => '13F100307N', 'amount' => '25', 'date' => '5/27/2021', 'Lineno' => '16+17'),
                76 => array('id' => '18C100173N', 'amount' => '25', 'date' => '5/27/2021', 'Lineno' => '16+17'),
                77 => array('id' => '18G100288N', 'amount' => '25', 'date' => '5/27/2021', 'Lineno' => '16+17'),
                78 => array('id' => '19F100703N', 'amount' => '50', 'date' => '5/27/2021', 'Lineno' => '16+17'),
                79 => array('id' => '17B100069N', 'amount' => '25', 'date' => '5/27/2021', 'Lineno' => '16+17'),
                80 => array('id' => '21E111824N', 'amount' => '35', 'date' => '5/27/2021', 'Lineno' => '16+17'),
                81 => array('id' => '16C100395N', 'amount' => '50', 'date' => '5/27/2021', 'Lineno' => '16+17'),
                82 => array('id' => '21A108858N', 'amount' => '50', 'date' => '5/27/2021', 'Lineno' => '16+17'),
                83 => array('id' => '20K106787N', 'amount' => '25', 'date' => '5/27/2021', 'Lineno' => '16+17'),
                84 => array('id' => '17J100178N', 'amount' => '25', 'date' => '5/27/2021', 'Lineno' => '16+17'),
                85 => array('id' => '18C100273N', 'amount' => '25', 'date' => '5/27/2021', 'Lineno' => '16+17'),
                86 => array('id' => '21A108863N', 'amount' => '50', 'date' => '5/27/2021', 'Lineno' => '16+17'),
                87 => array('id' => '21A109106N', 'amount' => '50', 'date' => '5/27/2021', 'Lineno' => '16+17'),
                88 => array('id' => '16D100986N', 'amount' => '50', 'date' => '5/27/2021', 'Lineno' => '16+17'),
                89 => array('id' => '21C110549N', 'amount' => '50', 'date' => '5/27/2021', 'Lineno' => '16+17'),
                90 => array('id' => '10M100481N', 'amount' => '50', 'date' => '5/27/2021', 'Lineno' => '16+17'),
                91 => array('id' => '21C110576N', 'amount' => '50', 'date' => '5/27/2021', 'Lineno' => '16+17'),
                92 => array('id' => '20L108031N', 'amount' => '50', 'date' => '5/27/2021', 'Lineno' => '16+17'),
                93 => array('id' => '11M100230N', 'amount' => '25', 'date' => '5/27/2021', 'Lineno' => '16+17'),
                94 => array('id' => '10B100464N', 'amount' => '50', 'date' => '5/27/2021', 'Lineno' => '16+17'),
                95 => array('id' => '21C110483N', 'amount' => '50', 'date' => '5/27/2021', 'Lineno' => '16+17'),
                96 => array('id' => '13C100493N', 'amount' => '50', 'date' => '5/27/2021', 'Lineno' => '16+17'),
                97 => array('id' => '19L106255N', 'amount' => '50', 'date' => '5/27/2021', 'Lineno' => '16+17'),
                98 => array('id' => '18J100742N', 'amount' => '50', 'date' => '5/27/2021', 'Lineno' => '16+17'),
                99 => array('id' => '17M100892N', 'amount' => '50', 'date' => '5/27/2021', 'Lineno' => '16+17'),
                100 => array('id' => '13H100415N', 'amount' => '50', 'date' => '5/27/2021', 'Lineno' => '16+17'),
                101 => array('id' => '17M100577N', 'amount' => '50', 'date' => '5/27/2021', 'Lineno' => '16+17'),
                102 => array('id' => '20M108514N', 'amount' => '35', 'date' => '5/27/2021', 'Lineno' => '16+17'),
                103 => array('id' => '21D111234N', 'amount' => '50', 'date' => '5/27/2021', 'Lineno' => '16+17'),
                104 => array('id' => '19L106234N', 'amount' => '50', 'date' => '5/27/2021', 'Lineno' => '16+17'),
                105 => array('id' => '21D111232N', 'amount' => '50', 'date' => '5/27/2021', 'Lineno' => '16+17'),
                106 => array('id' => '14K100768N', 'amount' => '50', 'date' => '5/27/2021', 'Lineno' => '16+17'),
                107 => array('id' => '15A100931N', 'amount' => '50', 'date' => '5/27/2021', 'Lineno' => '16+17'),
                108 => array('id' => '95G100193N', 'amount' => '25', 'date' => '5/27/2021', 'Lineno' => '16+17'),
                109 => array('id' => '21D111235N', 'amount' => '50', 'date' => '5/27/2021', 'Lineno' => '16+17'),
                110 => array('id' => '16K100426N', 'amount' => '50', 'date' => '5/27/2021', 'Lineno' => '16+17'),
                111 => array('id' => '16A100651N', 'amount' => '50', 'date' => '5/27/2021', 'Lineno' => '16+17'),
                112 => array('id' => '07B100967N', 'amount' => '50', 'date' => '5/27/2021', 'Lineno' => '16+17'),
                113 => array('id' => '05A101346N', 'amount' => '40', 'date' => '5/27/2021', 'Lineno' => '16+17'),
                114 => array('id' => '20M108599N', 'amount' => '50', 'date' => '5/27/2021', 'Lineno' => '16+17'),
                115 => array('id' => '10C100428N', 'amount' => '50', 'date' => '5/27/2021', 'Lineno' => '16+17'),
                116 => array('id' => '15L100778N', 'amount' => '50', 'date' => '5/27/2021', 'Lineno' => '16+17'),
                117 => array('id' => '21D111215N', 'amount' => '25', 'date' => '5/27/2021', 'Lineno' => '16+17'),
                118 => array('id' => '11E100215N', 'amount' => '25', 'date' => '5/27/2021', 'Lineno' => '16+17'),
                119 => array('id' => '19E100140N', 'amount' => '50', 'date' => '5/27/2021', 'Lineno' => '16+17'),
                120 => array('id' => '19F101163N', 'amount' => '50', 'date' => '5/27/2021', 'Lineno' => '16+17'),
                121 => array('id' => '10C100560N', 'amount' => '50', 'date' => '5/27/2021', 'Lineno' => '16+17'),
                122 => array('id' => '17K100589N', 'amount' => '50', 'date' => '5/27/2021', 'Lineno' => '16+17'),
                123 => array('id' => '16D100498N', 'amount' => '50', 'date' => '5/27/2021', 'Lineno' => '16+17'),
                124 => array('id' => '14K100446N', 'amount' => '50', 'date' => '5/27/2021', 'Lineno' => '16+17'),
                125 => array('id' => '17M100719N', 'amount' => '50', 'date' => '5/27/2021', 'Lineno' => '16+17'),
                126 => array('id' => '21A108903N', 'amount' => '50', 'date' => '5/27/2021', 'Lineno' => '16+17'),
                127 => array('id' => '10B100470N', 'amount' => '50', 'date' => '5/27/2021', 'Lineno' => '16+17'),
                128 => array('id' => '20K106828N', 'amount' => '35', 'date' => '5/27/2021', 'Lineno' => '16+17'),
                129 => array('id' => '18A100111N', 'amount' => '35', 'date' => '5/27/2021', 'Lineno' => '16+17'),
                130 => array('id' => '15D100913N', 'amount' => '50', 'date' => '5/27/2021', 'Lineno' => '16+17'),
                131 => array('id' => '17E100938N', 'amount' => '50', 'date' => '5/27/2021', 'Lineno' => '16+17'),
                132 => array('id' => '21E111844N', 'amount' => '50', 'date' => '5/27/2021', 'Lineno' => '16+17'),
                133 => array('id' => '06C500109O', 'amount' => '50', 'date' => '5/27/2021', 'Lineno' => '16+17'),
                134 => array('id' => '20M108490N', 'amount' => '35', 'date' => '5/27/2021', 'Lineno' => '16+17'),
                135 => array('id' => '18C100939N', 'amount' => '50', 'date' => '5/27/2021', 'Lineno' => '16+17'),
                136 => array('id' => '16D100888N', 'amount' => '50', 'date' => '5/27/2021', 'Lineno' => '16+17'),
                137 => array('id' => '18A100832N', 'amount' => '50', 'date' => '5/27/2021', 'Lineno' => '16+17'),
                138 => array('id' => '98G100590N', 'amount' => '50', 'date' => '5/27/2021', 'Lineno' => '16+17'),
                139 => array('id' => '21D111260N', 'amount' => '50', 'date' => '5/27/2021', 'Lineno' => '16+17'),
                140 => array('id' => '19J100639N', 'amount' => '50', 'date' => '5/27/2021', 'Lineno' => '16+17'),
                141 => array('id' => '18K100618N', 'amount' => '50', 'date' => '5/27/2021', 'Lineno' => '16+17'),
                142 => array('id' => '19L106235N', 'amount' => '50', 'date' => '5/27/2021', 'Lineno' => '16+17'),
                143 => array('id' => '06C100800N', 'amount' => '50', 'date' => '5/27/2021', 'Lineno' => '16+17'),
                144 => array('id' => '16M106540N', 'amount' => '50', 'date' => '5/27/2021', 'Lineno' => '16+17'),
                145 => array('id' => '21A109111N', 'amount' => '50', 'date' => '5/27/2021', 'Lineno' => '16+17'),
                146 => array('id' => '16J100720N', 'amount' => '50', 'date' => '5/27/2021', 'Lineno' => '16+17'),
                147 => array('id' => '19C101099N', 'amount' => '50', 'date' => '5/27/2021', 'Lineno' => '16+17'),
                148 => array('id' => '09M100897N', 'amount' => '50', 'date' => '5/27/2021', 'Lineno' => '16+17'),
                149 => array('id' => '19B101093N', 'amount' => '50', 'date' => '5/27/2021', 'Lineno' => '16+17'),
                150 => array('id' => '15A100920N', 'amount' => '50', 'date' => '5/27/2021', 'Lineno' => '16+17'),
                151 => array('id' => '18K100660N', 'amount' => '50', 'date' => '5/27/2021', 'Lineno' => '16+17'),
                152 => array('id' => '14A100909N', 'amount' => '50', 'date' => '5/27/2021', 'Lineno' => '16+17'),
                153 => array('id' => '14K100929N', 'amount' => '50', 'date' => '5/27/2021', 'Lineno' => '16+17'),
                154 => array('id' => '20M108392N', 'amount' => '50', 'date' => '5/27/2021', 'Lineno' => '16+17'),
                155 => array('id' => '19H100268N', 'amount' => '25', 'date' => '5/27/2021', 'Lineno' => '16+17'),
                156 => array('id' => '20M108780N', 'amount' => '50', 'date' => '5/27/2021', 'Lineno' => '16+17'),
                157 => array('id' => '20M108784N', 'amount' => '50', 'date' => '5/27/2021', 'Lineno' => '16+17'),
                158 => array('id' => '21A108876N', 'amount' => '50', 'date' => '5/27/2021', 'Lineno' => '16+17'),
                159 => array('id' => '13F101247N', 'amount' => '50', 'date' => '5/27/2021', 'Lineno' => '16+17'),
                160 => array('id' => '19A101092N', 'amount' => '50', 'date' => '5/27/2021', 'Lineno' => '16+17'),
                161 => array('id' => '15A100810N', 'amount' => '50', 'date' => '5/27/2021', 'Lineno' => '16+17'),
                162 => array('id' => '21B109374N', 'amount' => '50', 'date' => '5/27/2021', 'Lineno' => '16+17'),
                163 => array('id' => '18C100085N', 'amount' => '35', 'date' => '5/27/2021', 'Lineno' => '16+17'),
                164 => array('id' => '20K106767N', 'amount' => '50', 'date' => '5/27/2021', 'Lineno' => '16+17'),
                165 => array('id' => '10B100896N', 'amount' => '50', 'date' => '5/27/2021', 'Lineno' => '16+17'),
                166 => array('id' => '20M108759N', 'amount' => '50', 'date' => '5/27/2021', 'Lineno' => '16+17'),
                167 => array('id' => '21C110627N', 'amount' => '50', 'date' => '5/27/2021', 'Lineno' => '16+17'),
                168 => array('id' => '16M100392N', 'amount' => '50', 'date' => '5/27/2021', 'Lineno' => '16+17'),
                169 => array('id' => '12D100567N', 'amount' => '50', 'date' => '5/27/2021', 'Lineno' => '16+17'),
                170 => array('id' => '96E100530N', 'amount' => '50', 'date' => '5/27/2021', 'Lineno' => '16+17'),
                171 => array('id' => '16D100250N', 'amount' => '25', 'date' => '5/27/2021', 'Lineno' => '16+17'),
                172 => array('id' => '19L500824O', 'amount' => '50', 'date' => '5/27/2021', 'Lineno' => '16+17'),
                173 => array('id' => '17J100881N', 'amount' => '50', 'date' => '5/27/2021', 'Lineno' => '16+17'),
                174 => array('id' => '21D111619N', 'amount' => '40', 'date' => '5/27/2021', 'Lineno' => '16+17'),
                175 => array('id' => '16K500070O', 'amount' => '50', 'date' => '5/27/2021', 'Lineno' => '16+17'),
                176 => array('id' => '15L500101O', 'amount' => '50', 'date' => '5/27/2021', 'Lineno' => '16+17'),
                177 => array('id' => '21A501119O', 'amount' => '50', 'date' => '5/27/2021', 'Lineno' => '16+17'),
                178 => array('id' => '19C101106N', 'amount' => '50', 'date' => '5/27/2021', 'Lineno' => '16+17'),
                179 => array('id' => '19L500824O', 'amount' => '50', 'date' => '5/27/2021', 'Lineno' => '16+17'),
                180 => array('id' => '21B501168O', 'amount' => '50', 'date' => '5/27/2021', 'Lineno' => '16+17'),
                181 => array('id' => '20M108486N', 'amount' => '25', 'date' => '5/29/2021', 'Lineno' => '16+17'),
                182 => array('id' => '13F100307N', 'amount' => '25', 'date' => '5/29/2021', 'Lineno' => '16+17'),
                183 => array('id' => '18C100173N', 'amount' => '25', 'date' => '5/29/2021', 'Lineno' => '16+17'),
                184 => array('id' => '18G100288N', 'amount' => '25', 'date' => '5/29/2021', 'Lineno' => '16+17'),
                185 => array('id' => '19F100703N', 'amount' => '50', 'date' => '5/29/2021', 'Lineno' => '16+17'),
                186 => array('id' => '17B100069N', 'amount' => '25', 'date' => '5/29/2021', 'Lineno' => '16+17'),
                187 => array('id' => '21E111824N', 'amount' => '35', 'date' => '5/29/2021', 'Lineno' => '16+17'),
                188 => array('id' => '16C100395N', 'amount' => '50', 'date' => '5/29/2021', 'Lineno' => '16+17'),
                189 => array('id' => '21A108858N', 'amount' => '25', 'date' => '5/29/2021', 'Lineno' => '16+17'),
                190 => array('id' => '20K106787N', 'amount' => '25', 'date' => '5/29/2021', 'Lineno' => '16+17'),
                191 => array('id' => '19C101160N', 'amount' => '50', 'date' => '5/29/2021', 'Lineno' => '16+17'),
                192 => array('id' => '17J100178N', 'amount' => '25', 'date' => '5/29/2021', 'Lineno' => '16+17'),
                193 => array('id' => '18C100273N', 'amount' => '25', 'date' => '5/29/2021', 'Lineno' => '16+17'),
                194 => array('id' => '21A108863N', 'amount' => '50', 'date' => '5/29/2021', 'Lineno' => '16+17'),
                195 => array('id' => '21A109106N', 'amount' => '50', 'date' => '5/29/2021', 'Lineno' => '16+17'),
                196 => array('id' => '16D100986N', 'amount' => '50', 'date' => '5/29/2021', 'Lineno' => '16+17'),
                197 => array('id' => '21C110549N', 'amount' => '25', 'date' => '5/29/2021', 'Lineno' => '16+17'),
                198 => array('id' => '10M100481N', 'amount' => '50', 'date' => '5/29/2021', 'Lineno' => '16+17'),
                199 => array('id' => '21C110576N', 'amount' => '50', 'date' => '5/29/2021', 'Lineno' => '16+17'),
                200 => array('id' => '20L108031N', 'amount' => '50', 'date' => '5/29/2021', 'Lineno' => '16+17'),
                201 => array('id' => '11M100230N', 'amount' => '25', 'date' => '5/29/2021', 'Lineno' => '16+17'),
                202 => array('id' => '10B100464N', 'amount' => '50', 'date' => '5/29/2021', 'Lineno' => '16+17'),
                203 => array('id' => '21C110483N', 'amount' => '50', 'date' => '5/29/2021', 'Lineno' => '16+17'),
                204 => array('id' => '13C100493N', 'amount' => '50', 'date' => '5/29/2021', 'Lineno' => '16+17'),
                205 => array('id' => '19L106255N', 'amount' => '50', 'date' => '5/29/2021', 'Lineno' => '16+17'),
                206 => array('id' => '18J100742N', 'amount' => '50', 'date' => '5/29/2021', 'Lineno' => '16+17'),
                207 => array('id' => '17M100892N', 'amount' => '50', 'date' => '5/29/2021', 'Lineno' => '16+17'),
                208 => array('id' => '08B100569N', 'amount' => '50', 'date' => '5/29/2021', 'Lineno' => '16+17'),
                209 => array('id' => '13H100415N', 'amount' => '50', 'date' => '5/29/2021', 'Lineno' => '16+17'),
                210 => array('id' => '17M100577N', 'amount' => '50', 'date' => '5/29/2021', 'Lineno' => '16+17'),
                211 => array('id' => '20M108514N', 'amount' => '35', 'date' => '5/29/2021', 'Lineno' => '16+17'),
                212 => array('id' => '21D111234N', 'amount' => '25', 'date' => '5/29/2021', 'Lineno' => '16+17'),
                213 => array('id' => '21E111989N', 'amount' => '50', 'date' => '5/29/2021', 'Lineno' => '16+17'),
                214 => array('id' => '19L106234N', 'amount' => '50', 'date' => '5/29/2021', 'Lineno' => '16+17'),
                215 => array('id' => '21D111232N', 'amount' => '50', 'date' => '5/29/2021', 'Lineno' => '16+17'),
                216 => array('id' => '14K100768N', 'amount' => '50', 'date' => '5/29/2021', 'Lineno' => '16+17'),
                217 => array('id' => '15A100931N', 'amount' => '50', 'date' => '5/29/2021', 'Lineno' => '16+17'),
                218 => array('id' => '95G100193N', 'amount' => '25', 'date' => '5/29/2021', 'Lineno' => '16+17'),
                219 => array('id' => '16K100426N', 'amount' => '50', 'date' => '5/29/2021', 'Lineno' => '16+17'),
                220 => array('id' => '21D111235N', 'amount' => '50', 'date' => '5/29/2021', 'Lineno' => '16+17'),
                221 => array('id' => '16A100651N', 'amount' => '50', 'date' => '5/29/2021', 'Lineno' => '16+17'),
                222 => array('id' => '07B100967N', 'amount' => '50', 'date' => '5/29/2021', 'Lineno' => '16+17'),
                223 => array('id' => '20M108599N', 'amount' => '50', 'date' => '5/29/2021', 'Lineno' => '16+17'),
                224 => array('id' => '10C100428N', 'amount' => '50', 'date' => '5/29/2021', 'Lineno' => '16+17'),
                225 => array('id' => '15L100778N', 'amount' => '50', 'date' => '5/29/2021', 'Lineno' => '16+17'),
                226 => array('id' => '12L100417N', 'amount' => '50', 'date' => '5/29/2021', 'Lineno' => '16+17'),
                227 => array('id' => '21D111215N', 'amount' => '25', 'date' => '5/29/2021', 'Lineno' => '16+17'),
                228 => array('id' => '11E100215N', 'amount' => '25', 'date' => '5/29/2021', 'Lineno' => '16+17'),
                229 => array('id' => '19E100140N', 'amount' => '50', 'date' => '5/29/2021', 'Lineno' => '16+17'),
                230 => array('id' => '19F101163N', 'amount' => '50', 'date' => '5/29/2021', 'Lineno' => '16+17'),
                231 => array('id' => '10C100560N', 'amount' => '50', 'date' => '5/29/2021', 'Lineno' => '16+17'),
                232 => array('id' => '17K100589N', 'amount' => '50', 'date' => '5/29/2021', 'Lineno' => '16+17'),
                233 => array('id' => '16D100498N', 'amount' => '50', 'date' => '5/29/2021', 'Lineno' => '16+17'),
                234 => array('id' => '14K100446N', 'amount' => '50', 'date' => '5/29/2021', 'Lineno' => '16+17'),
                235 => array('id' => '17M100719N', 'amount' => '50', 'date' => '5/29/2021', 'Lineno' => '16+17'),
                236 => array('id' => '21A108903N', 'amount' => '50', 'date' => '5/29/2021', 'Lineno' => '16+17'),
                237 => array('id' => '10B100470N', 'amount' => '50', 'date' => '5/29/2021', 'Lineno' => '16+17'),
                238 => array('id' => '20K106828N', 'amount' => '35', 'date' => '5/29/2021', 'Lineno' => '16+17'),
                239 => array('id' => '18A100111N', 'amount' => '35', 'date' => '5/29/2021', 'Lineno' => '16+17'),
                240 => array('id' => '15D100913N', 'amount' => '50', 'date' => '5/29/2021', 'Lineno' => '16+17'),
                241 => array('id' => '17E100938N', 'amount' => '50', 'date' => '5/29/2021', 'Lineno' => '16+17'),
                242 => array('id' => '06C500109O', 'amount' => '50', 'date' => '5/29/2021', 'Lineno' => '16+17'),
                243 => array('id' => '21E111844N', 'amount' => '50', 'date' => '5/29/2021', 'Lineno' => '16+17'),
                244 => array('id' => '16D100888N', 'amount' => '50', 'date' => '5/29/2021', 'Lineno' => '16+17'),
                245 => array('id' => '18A100832N', 'amount' => '50', 'date' => '5/29/2021', 'Lineno' => '16+17'),
                246 => array('id' => '98G100590N', 'amount' => '50', 'date' => '5/29/2021', 'Lineno' => '16+17'),
                247 => array('id' => '21D111260N', 'amount' => '50', 'date' => '5/29/2021', 'Lineno' => '16+17'),
                248 => array('id' => '18K100618N', 'amount' => '50', 'date' => '5/29/2021', 'Lineno' => '16+17'),
                249 => array('id' => '19L106235N', 'amount' => '50', 'date' => '5/29/2021', 'Lineno' => '16+17'),
                250 => array('id' => '19J100639N', 'amount' => '50', 'date' => '5/29/2021', 'Lineno' => '16+17'),
                251 => array('id' => '06C100800N', 'amount' => '50', 'date' => '5/29/2021', 'Lineno' => '16+17'),
                252 => array('id' => '16M106540N', 'amount' => '50', 'date' => '5/29/2021', 'Lineno' => '16+17'),
                253 => array('id' => '21A109111N', 'amount' => '50', 'date' => '5/29/2021', 'Lineno' => '16+17'),
                254 => array('id' => '16J100720N', 'amount' => '50', 'date' => '5/29/2021', 'Lineno' => '16+17'),
                255 => array('id' => '09M100897N', 'amount' => '50', 'date' => '5/29/2021', 'Lineno' => '16+17'),
                256 => array('id' => '19B101093N', 'amount' => '50', 'date' => '5/29/2021', 'Lineno' => '16+17'),
                257 => array('id' => '15A100920N', 'amount' => '50', 'date' => '5/29/2021', 'Lineno' => '16+17'),
                258 => array('id' => '18K100660N', 'amount' => '50', 'date' => '5/29/2021', 'Lineno' => '16+17'),
                259 => array('id' => '14A100909N', 'amount' => '50', 'date' => '5/29/2021', 'Lineno' => '16+17'),
                260 => array('id' => '14K100929N', 'amount' => '50', 'date' => '5/29/2021', 'Lineno' => '16+17'),
                261 => array('id' => '20M108392N', 'amount' => '50', 'date' => '5/29/2021', 'Lineno' => '16+17'),
                262 => array('id' => '20M108784N', 'amount' => '50', 'date' => '5/29/2021', 'Lineno' => '16+17'),
                263 => array('id' => '20M108780N', 'amount' => '50', 'date' => '5/29/2021', 'Lineno' => '16+17'),
                264 => array('id' => '13F101247N', 'amount' => '50', 'date' => '5/29/2021', 'Lineno' => '16+17'),
                265 => array('id' => '21A108876N', 'amount' => '50', 'date' => '5/29/2021', 'Lineno' => '16+17'),
                266 => array('id' => '19H100268N', 'amount' => '25', 'date' => '5/29/2021', 'Lineno' => '16+17'),
                267 => array('id' => '19C101106N', 'amount' => '50', 'date' => '5/29/2021', 'Lineno' => '16+17'),
                268 => array('id' => '15A100810N', 'amount' => '50', 'date' => '5/29/2021', 'Lineno' => '16+17'),
                269 => array('id' => '21B109374N', 'amount' => '50', 'date' => '5/29/2021', 'Lineno' => '16+17'),
                270 => array('id' => '20K106767N', 'amount' => '50', 'date' => '5/29/2021', 'Lineno' => '16+17'),
                271 => array('id' => '18C100085N', 'amount' => '35', 'date' => '5/29/2021', 'Lineno' => '16+17'),
                272 => array('id' => '10B100896N', 'amount' => '50', 'date' => '5/29/2021', 'Lineno' => '16+17'),
                273 => array('id' => '21C110627N', 'amount' => '50', 'date' => '5/29/2021', 'Lineno' => '16+17'),
                274 => array('id' => '20M108759N', 'amount' => '50', 'date' => '5/29/2021', 'Lineno' => '16+17'),
                275 => array('id' => '96E100530N', 'amount' => '50', 'date' => '5/29/2021', 'Lineno' => '16+17'),
                276 => array('id' => '19L500824O', 'amount' => '50', 'date' => '5/29/2021', 'Lineno' => '16+17'),
                277 => array('id' => '16M100392N', 'amount' => '50', 'date' => '5/29/2021', 'Lineno' => '16+17'),
                278 => array('id' => '12D100567N', 'amount' => '50', 'date' => '5/29/2021', 'Lineno' => '16+17'),
                279 => array('id' => '16D100250N', 'amount' => '25', 'date' => '5/29/2021', 'Lineno' => '16+17'),
                280 => array('id' => '17J100881N', 'amount' => '50', 'date' => '5/29/2021', 'Lineno' => '16+17'),
                281 => array('id' => '05A101346N', 'amount' => '40', 'date' => '5/29/2021', 'Lineno' => '16+17'),
                282 => array('id' => '21D111619N', 'amount' => '40', 'date' => '5/29/2021', 'Lineno' => '16+17'),
                283 => array('id' => '16J100200N', 'amount' => '25', 'date' => '5/29/2021', 'Lineno' => '13'),
                284 => array('id' => '18L101210N', 'amount' => '50', 'date' => '5/29/2021', 'Lineno' => '13'),
                285 => array('id' => '19L106212N', 'amount' => '50', 'date' => '5/29/2021', 'Lineno' => '13'),
                286 => array('id' => '11B100439N', 'amount' => '50', 'date' => '5/29/2021', 'Lineno' => '13'),
                287 => array('id' => '20L108023N', 'amount' => '50', 'date' => '5/29/2021', 'Lineno' => '13'),
                288 => array('id' => '18G100475N', 'amount' => '50', 'date' => '5/29/2021', 'Lineno' => '13'),
                289 => array('id' => '19D101112N', 'amount' => '50', 'date' => '5/29/2021', 'Lineno' => '13'),
                290 => array('id' => '20M108627N', 'amount' => '50', 'date' => '5/29/2021', 'Lineno' => '13'),
                291 => array('id' => '16D100484N', 'amount' => '50', 'date' => '5/29/2021', 'Lineno' => '13'),
                292 => array('id' => '04J100597N', 'amount' => '50', 'date' => '5/29/2021', 'Lineno' => '13'),
                293 => array('id' => '21C501290O', 'amount' => '50', 'date' => '5/29/2021', 'Lineno' => '13'),
                294 => array('id' => '13A100581N', 'amount' => '50', 'date' => '5/29/2021', 'Lineno' => '13'),
                295 => array('id' => '15A100948N', 'amount' => '50', 'date' => '5/29/2021', 'Lineno' => '13'),
                296 => array('id' => '19L106218N', 'amount' => '50', 'date' => '5/29/2021', 'Lineno' => '13'),
                297 => array('id' => '20M108472N', 'amount' => '25', 'date' => '5/29/2021', 'Lineno' => '13'),
                298 => array('id' => '16L100384N', 'amount' => '50', 'date' => '5/29/2021', 'Lineno' => '13'),
                299 => array('id' => '20K106758N', 'amount' => '50', 'date' => '5/29/2021', 'Lineno' => '13'),
                300 => array('id' => '17A100942N', 'amount' => '50', 'date' => '5/29/2021', 'Lineno' => '13'),
                301 => array('id' => '18J100376N', 'amount' => '50', 'date' => '5/29/2021', 'Lineno' => '13'),
                302 => array('id' => '00D100179N', 'amount' => '25', 'date' => '5/29/2021', 'Lineno' => '13'),
                303 => array('id' => '21A501113O', 'amount' => '50', 'date' => '5/29/2021', 'Lineno' => '13'),
                304 => array('id' => '10B100483N', 'amount' => '50', 'date' => '5/29/2021', 'Lineno' => '13'),
                305 => array('id' => '15B100706N', 'amount' => '50', 'date' => '5/29/2021', 'Lineno' => '13'),
                306 => array('id' => '19M106575N', 'amount' => '50', 'date' => '5/29/2021', 'Lineno' => '13'),
                307 => array('id' => '16G101254N', 'amount' => '50', 'date' => '5/29/2021', 'Lineno' => '13'),
                308 => array('id' => '16J101248N', 'amount' => '50', 'date' => '5/29/2021', 'Lineno' => '13'),
                309 => array('id' => '09M100466N', 'amount' => '50', 'date' => '5/29/2021', 'Lineno' => '13'),
                310 => array('id' => '21C110478N', 'amount' => '50', 'date' => '5/29/2021', 'Lineno' => '13'),
                311 => array('id' => '20M501074O', 'amount' => '50', 'date' => '5/29/2021', 'Lineno' => '13'),
                312 => array('id' => '91H100545N', 'amount' => '50', 'date' => '5/29/2021', 'Lineno' => '13'),
                313 => array('id' => '19M106557N', 'amount' => '50', 'date' => '5/29/2021', 'Lineno' => '13'),
                314 => array('id' => '19K106087N', 'amount' => '50', 'date' => '5/29/2021', 'Lineno' => '13'),
                315 => array('id' => '17L100877N', 'amount' => '50', 'date' => '5/29/2021', 'Lineno' => '13'),
                316 => array('id' => '17C101255N', 'amount' => '50', 'date' => '5/29/2021', 'Lineno' => '13'),
                317 => array('id' => '18J101059N', 'amount' => '50', 'date' => '5/29/2021', 'Lineno' => '13'),
                318 => array('id' => '21A108859N', 'amount' => '50', 'date' => '5/29/2021', 'Lineno' => '13'),
                319 => array('id' => '11A100890N', 'amount' => '50', 'date' => '5/29/2021', 'Lineno' => '13'),
                320 => array('id' => '17A100853N', 'amount' => '50', 'date' => '5/29/2021', 'Lineno' => '13'),
                321 => array('id' => '21C110609N', 'amount' => '35', 'date' => '5/29/2021', 'Lineno' => '13'),
                322 => array('id' => '19C101110N', 'amount' => '50', 'date' => '5/29/2021', 'Lineno' => '13'),
                323 => array('id' => '20M108344N', 'amount' => '50', 'date' => '5/29/2021', 'Lineno' => '13'),
                324 => array('id' => '12L101006N', 'amount' => '50', 'date' => '5/29/2021', 'Lineno' => '13'),
                325 => array('id' => '17K101074N', 'amount' => '50', 'date' => '5/29/2021', 'Lineno' => '13'),
                326 => array('id' => '18C100170N', 'amount' => '25', 'date' => '5/29/2021', 'Lineno' => '13'),
                327 => array('id' => '09M100420N', 'amount' => '50', 'date' => '5/29/2021', 'Lineno' => '13'),
                328 => array('id' => '15F100432N', 'amount' => '50', 'date' => '5/29/2021', 'Lineno' => '13'),
                329 => array('id' => '11D106072N', 'amount' => '50', 'date' => '5/29/2021', 'Lineno' => '13'),
                330 => array('id' => '13F100555N', 'amount' => '50', 'date' => '5/29/2021', 'Lineno' => '13'),
                331 => array('id' => '19E101155N', 'amount' => '50', 'date' => '5/29/2021', 'Lineno' => '13'),
                332 => array('id' => '21C110492N', 'amount' => '35', 'date' => '5/29/2021', 'Lineno' => '13'),
                333 => array('id' => '20M108604N', 'amount' => '35', 'date' => '5/29/2021', 'Lineno' => '13'),
                334 => array('id' => '21E111817N', 'amount' => '50', 'date' => '5/29/2021', 'Lineno' => '13'),
                335 => array('id' => '21E501458O', 'amount' => '50', 'date' => '5/29/2021', 'Lineno' => '13'),
                336 => array('id' => '19K106056N', 'amount' => '25', 'date' => '5/29/2021', 'Lineno' => '26'),
                337 => array('id' => '20K106776N', 'amount' => '50', 'date' => '5/29/2021', 'Lineno' => '26'),
                338 => array('id' => '21B109385N', 'amount' => '50', 'date' => '5/29/2021', 'Lineno' => '26'),
                339 => array('id' => '20M108737N', 'amount' => '50', 'date' => '5/29/2021', 'Lineno' => '26'),
                340 => array('id' => '21E111774N', 'amount' => '50', 'date' => '5/29/2021', 'Lineno' => '26'),
                341 => array('id' => '19L106247N', 'amount' => '50', 'date' => '5/29/2021', 'Lineno' => '26'),
                342 => array('id' => '21E111776N', 'amount' => '50', 'date' => '5/29/2021', 'Lineno' => '26'),
                343 => array('id' => '19J100290N', 'amount' => '25', 'date' => '5/29/2021', 'Lineno' => '26'),
                344 => array('id' => '19F100717N', 'amount' => '50', 'date' => '5/29/2021', 'Lineno' => '26'),
                345 => array('id' => '19M106559N', 'amount' => '50', 'date' => '5/29/2021', 'Lineno' => '26'),
                346 => array('id' => '21D111211N', 'amount' => '50', 'date' => '5/29/2021', 'Lineno' => '26'),
                347 => array('id' => '21A501117O', 'amount' => '50', 'date' => '5/29/2021', 'Lineno' => '26'),
                348 => array('id' => '16J100887N', 'amount' => '50', 'date' => '5/29/2021', 'Lineno' => '26'),
                349 => array('id' => '13F100558N', 'amount' => '50', 'date' => '5/29/2021', 'Lineno' => '26'),
                350 => array('id' => '20M108799N', 'amount' => '50', 'date' => '5/29/2021', 'Lineno' => '26'),
                351 => array('id' => '19M106574N', 'amount' => '50', 'date' => '5/29/2021', 'Lineno' => '26'),
                352 => array('id' => '20L107688N', 'amount' => '50', 'date' => '5/29/2021', 'Lineno' => '26'),
                353 => array('id' => '16D100153N', 'amount' => '50', 'date' => '5/29/2021', 'Lineno' => '26'),
                354 => array('id' => '19M106555N', 'amount' => '50', 'date' => '5/29/2021', 'Lineno' => '26'),
                355 => array('id' => '21E111729N', 'amount' => '35', 'date' => '5/29/2021', 'Lineno' => '26'),
                356 => array('id' => '19K106108N', 'amount' => '50', 'date' => '5/29/2021', 'Lineno' => '26'),
                357 => array('id' => '19L500820O', 'amount' => '50', 'date' => '5/29/2021', 'Lineno' => '26'),
                358 => array('id' => '19J000044A', 'amount' => '50', 'date' => '5/29/2021', 'Lineno' => '26'),
                359 => array('id' => '19J100285N', 'amount' => '25', 'date' => '5/29/2021', 'Lineno' => '26'),
                360 => array('id' => '96K101310N', 'amount' => '25', 'date' => '5/29/2021', 'Lineno' => '26'),
                361 => array('id' => '20L107689N', 'amount' => '50', 'date' => '5/29/2021', 'Lineno' => '26'),
                362 => array('id' => '19L106204N', 'amount' => '50', 'date' => '5/29/2021', 'Lineno' => '26'),
                363 => array('id' => '18K100301N', 'amount' => '25', 'date' => '5/29/2021', 'Lineno' => '26'),
                364 => array('id' => '18K100794N', 'amount' => '50', 'date' => '5/29/2021', 'Lineno' => '26'),
                365 => array('id' => '20L108010N', 'amount' => '50', 'date' => '5/29/2021', 'Lineno' => '26'),
                366 => array('id' => '19M106544N', 'amount' => '50', 'date' => '5/29/2021', 'Lineno' => '26'),
                367 => array('id' => '21C501287O', 'amount' => '50', 'date' => '5/29/2021', 'Lineno' => '26'),
                368 => array('id' => '20M108305N', 'amount' => '50', 'date' => '5/29/2021', 'Lineno' => '26'),
                369 => array('id' => '18B100976N', 'amount' => '50', 'date' => '5/29/2021', 'Lineno' => '26'),
                370 => array('id' => '20M108480N', 'amount' => '50', 'date' => '5/29/2021', 'Lineno' => '26'),
                371 => array('id' => '19C101140N', 'amount' => '50', 'date' => '5/29/2021', 'Lineno' => '26'),
                372 => array('id' => '21A109099N', 'amount' => '50', 'date' => '5/29/2021', 'Lineno' => '26'),
                373 => array('id' => '19L106208N', 'amount' => '50', 'date' => '5/29/2021', 'Lineno' => '26'),
                374 => array('id' => '19C101151N', 'amount' => '50', 'date' => '5/29/2021', 'Lineno' => '26'),
                375 => array('id' => '21E111992N', 'amount' => '50', 'date' => '5/29/2021', 'Lineno' => '26'),
                376 => array('id' => '20K106762N', 'amount' => '50', 'date' => '5/29/2021', 'Lineno' => '26'),
                377 => array('id' => '18B101294N', 'amount' => '50', 'date' => '5/29/2021', 'Lineno' => '26'),
                378 => array('id' => '19F101196N', 'amount' => '50', 'date' => '5/29/2021', 'Lineno' => '26'),
                379 => array('id' => '19M106461N', 'amount' => '50', 'date' => '5/29/2021', 'Lineno' => '26'),
                380 => array('id' => '19L106228N', 'amount' => '50', 'date' => '5/29/2021', 'Lineno' => '26'),
                381 => array('id' => '17M100730N', 'amount' => '50', 'date' => '5/29/2021', 'Lineno' => '26'),
                382 => array('id' => '19J101231N', 'amount' => '50', 'date' => '5/29/2021', 'Lineno' => '26'),
                383 => array('id' => '19C101165N', 'amount' => '50', 'date' => '5/29/2021', 'Lineno' => '26'),
                384 => array('id' => '19J101216N', 'amount' => '50', 'date' => '5/29/2021', 'Lineno' => '26'),
                385 => array('id' => '21B109359N', 'amount' => '50', 'date' => '5/29/2021', 'Lineno' => '26'),
                386 => array('id' => '19L106241N', 'amount' => '50', 'date' => '5/29/2021', 'Lineno' => '26'),
                387 => array('id' => '21D111312N', 'amount' => '50', 'date' => '5/29/2021', 'Lineno' => '26'),
                388 => array('id' => '21A109009N', 'amount' => '50', 'date' => '5/29/2021', 'Lineno' => '26'),
                389 => array('id' => '21C110591N', 'amount' => '50', 'date' => '5/29/2021', 'Lineno' => '26'),
                390 => array('id' => '21A108890N', 'amount' => '50', 'date' => '5/29/2021', 'Lineno' => '26'),
                391 => array('id' => '21C110551N', 'amount' => '50', 'date' => '5/29/2021', 'Lineno' => '26'),
                392 => array('id' => '19L106260N', 'amount' => '40', 'date' => '5/29/2021', 'Lineno' => '26'),
                393 => array('id' => '20L107692N', 'amount' => '50', 'date' => '5/29/2021', 'Lineno' => '26'),
                394 => array('id' => '17M101270N', 'amount' => '50', 'date' => '5/29/2021', 'Lineno' => '26'),
                395 => array('id' => '20K106794N', 'amount' => '35', 'date' => '5/29/2021', 'Lineno' => '26'),
                396 => array('id' => '16K500070O', 'amount' => '50', 'date' => '5/29/2021', 'Lineno' => '16+17'),
                397 => array('id' => '15L500101O', 'amount' => '50', 'date' => '5/29/2021', 'Lineno' => '16+17'),
                398 => array('id' => '21A501119O', 'amount' => '50', 'date' => '5/29/2021', 'Lineno' => '16+17'),
                399 => array('id' => '21B501168O', 'amount' => '50', 'date' => '5/29/2021', 'Lineno' => '16+17'),
                400 => array('id' => '18L100974N', 'amount' => '50', 'date' => '5/30/2021', 'Lineno' => '24'),
                401 => array('id' => '18C101257N', 'amount' => '50', 'date' => '5/30/2021', 'Lineno' => '24'),
                402 => array('id' => '19M106405N', 'amount' => '50', 'date' => '5/30/2021', 'Lineno' => '24'),
                403 => array('id' => '21E111666N', 'amount' => '50', 'date' => '5/30/2021', 'Lineno' => '24'),
                404 => array('id' => '12L101037N', 'amount' => '50', 'date' => '5/30/2021', 'Lineno' => '24'),
                405 => array('id' => '21B109357N', 'amount' => '50', 'date' => '5/30/2021', 'Lineno' => '24'),
                406 => array('id' => '18B100744N', 'amount' => '50', 'date' => '5/30/2021', 'Lineno' => '24'),
                407 => array('id' => '19J101223N', 'amount' => '50', 'date' => '5/30/2021', 'Lineno' => '24'),
                408 => array('id' => '18B100882N', 'amount' => '50', 'date' => '5/30/2021', 'Lineno' => '24'),
                409 => array('id' => '17M101344N', 'amount' => '40', 'date' => '5/30/2021', 'Lineno' => '24'),
                410 => array('id' => '21A108847N', 'amount' => '50', 'date' => '5/30/2021', 'Lineno' => '24'),
                411 => array('id' => '19E101159N', 'amount' => '50', 'date' => '5/30/2021', 'Lineno' => '24'),
                412 => array('id' => '17M101194N', 'amount' => '50', 'date' => '5/30/2021', 'Lineno' => '24'),
                413 => array('id' => '21E111833N', 'amount' => '50', 'date' => '5/30/2021', 'Lineno' => '24'),
                414 => array('id' => '18C101299N', 'amount' => '50', 'date' => '5/30/2021', 'Lineno' => '24'),
                415 => array('id' => '21E111667N', 'amount' => '35', 'date' => '5/30/2021', 'Lineno' => '24'),
                416 => array('id' => '89M100566N', 'amount' => '50', 'date' => '5/30/2021', 'Lineno' => '24'),
                417 => array('id' => '18B100196N', 'amount' => '25', 'date' => '5/30/2021', 'Lineno' => '24'),
                418 => array('id' => '19M106564N', 'amount' => '50', 'date' => '5/30/2021', 'Lineno' => '24'),
                419 => array('id' => '18K100286N', 'amount' => '25', 'date' => '5/30/2021', 'Lineno' => '24'),
                420 => array('id' => '17M100731N', 'amount' => '50', 'date' => '5/30/2021', 'Lineno' => '24'),
                421 => array('id' => '18K101252N', 'amount' => '50', 'date' => '5/30/2021', 'Lineno' => '24'),
                422 => array('id' => '19K106113N', 'amount' => '50', 'date' => '5/30/2021', 'Lineno' => '24'),
                423 => array('id' => '17M100256N', 'amount' => '25', 'date' => '5/30/2021', 'Lineno' => '24'),
                424 => array('id' => '18C100693N', 'amount' => '50', 'date' => '5/30/2021', 'Lineno' => '24'),
                425 => array('id' => '21C110499N', 'amount' => '35', 'date' => '5/30/2021', 'Lineno' => '24'),
                426 => array('id' => '21E112331N', 'amount' => '50', 'date' => '5/30/2021', 'Lineno' => '24'),
                427 => array('id' => '19L106233N', 'amount' => '50', 'date' => '5/30/2021', 'Lineno' => '24'),
                428 => array('id' => '21E501492O', 'amount' => '50', 'date' => '5/30/2021', 'Lineno' => '24'),
                429 => array('id' => '19M106576N', 'amount' => '50', 'date' => '5/30/2021', 'Lineno' => '24'),
                430 => array('id' => '19K500815O', 'amount' => '50', 'date' => '5/30/2021', 'Lineno' => '24'),
                431 => array('id' => '19K106101N', 'amount' => '50', 'date' => '5/30/2021', 'Lineno' => '24'),
                432 => array('id' => '18B100712N', 'amount' => '50', 'date' => '5/30/2021', 'Lineno' => '24'),
                433 => array('id' => '21E111990N', 'amount' => '50', 'date' => '5/30/2021', 'Lineno' => '24'),
                434 => array('id' => '19K106076N', 'amount' => '50', 'date' => '5/30/2021', 'Lineno' => '24'),
                435 => array('id' => '21E111981N', 'amount' => '50', 'date' => '5/30/2021', 'Lineno' => '24'),
                436 => array('id' => '21A501139O', 'amount' => '50', 'date' => '5/30/2021', 'Lineno' => '24'),
                437 => array('id' => '10F100582N', 'amount' => '50', 'date' => '5/30/2021', 'Lineno' => '24'),
                438 => array('id' => '19K106097N', 'amount' => '50', 'date' => '5/30/2021', 'Lineno' => '24'),
                439 => array('id' => '18G101222N', 'amount' => '50', 'date' => '5/30/2021', 'Lineno' => '24'),
                440 => array('id' => '21E111676N', 'amount' => '50', 'date' => '5/30/2021', 'Lineno' => '24'),
                441 => array('id' => '21E111781N', 'amount' => '50', 'date' => '5/30/2021', 'Lineno' => '24'),
                442 => array('id' => '19L106238N', 'amount' => '50', 'date' => '5/30/2021', 'Lineno' => '24'),
                443 => array('id' => '19J101199N', 'amount' => '50', 'date' => '5/30/2021', 'Lineno' => '24'),
                444 => array('id' => '19J100118N', 'amount' => '35', 'date' => '5/30/2021', 'Lineno' => '24'),
                445 => array('id' => '20M501072O', 'amount' => '50', 'date' => '5/30/2021', 'Lineno' => '24'),
                446 => array('id' => '21B109397N', 'amount' => '50', 'date' => '5/30/2021', 'Lineno' => '24'),
                447 => array('id' => '20M108365N', 'amount' => '50', 'date' => '5/30/2021', 'Lineno' => '24'),
                448 => array('id' => '19J500122O', 'amount' => '50', 'date' => '5/30/2021', 'Lineno' => '24'),
                449 => array('id' => '20M108305N', 'amount' => '50', 'date' => '5/30/2021', 'Lineno' => '26'),
                450 => array('id' => '18B100976N', 'amount' => '50', 'date' => '5/30/2021', 'Lineno' => '26'),
                451 => array('id' => '20M108480N', 'amount' => '50', 'date' => '5/30/2021', 'Lineno' => '26'),
                452 => array('id' => '19C101140N', 'amount' => '50', 'date' => '5/30/2021', 'Lineno' => '26'),
                453 => array('id' => '21A109099N', 'amount' => '50', 'date' => '5/30/2021', 'Lineno' => '26'),
                454 => array('id' => '19L106208N', 'amount' => '50', 'date' => '5/30/2021', 'Lineno' => '26'),
                455 => array('id' => '19C101151N', 'amount' => '50', 'date' => '5/30/2021', 'Lineno' => '26'),
                456 => array('id' => '21E111992N', 'amount' => '50', 'date' => '5/30/2021', 'Lineno' => '26'),
                457 => array('id' => '20K106762N', 'amount' => '50', 'date' => '5/30/2021', 'Lineno' => '26'),
                458 => array('id' => '18B101294N', 'amount' => '50', 'date' => '5/30/2021', 'Lineno' => '26'),
                459 => array('id' => '17M101270N', 'amount' => '50', 'date' => '5/30/2021', 'Lineno' => '26'),
                460 => array('id' => '19F101196N', 'amount' => '50', 'date' => '5/30/2021', 'Lineno' => '26'),
                461 => array('id' => '19M106461N', 'amount' => '50', 'date' => '5/30/2021', 'Lineno' => '26'),
                462 => array('id' => '19L106228N', 'amount' => '50', 'date' => '5/30/2021', 'Lineno' => '26'),
                463 => array('id' => '17M100730N', 'amount' => '50', 'date' => '5/30/2021', 'Lineno' => '26'),
                464 => array('id' => '19J101231N', 'amount' => '50', 'date' => '5/30/2021', 'Lineno' => '26'),
                465 => array('id' => '19C101165N', 'amount' => '50', 'date' => '5/30/2021', 'Lineno' => '26'),
                466 => array('id' => '19J101216N', 'amount' => '50', 'date' => '5/30/2021', 'Lineno' => '26'),
                467 => array('id' => '20K106794N', 'amount' => '35', 'date' => '5/30/2021', 'Lineno' => '26'),
                468 => array('id' => '21B109359N', 'amount' => '50', 'date' => '5/30/2021', 'Lineno' => '26'),
                469 => array('id' => '19K106056N', 'amount' => '25', 'date' => '5/30/2021', 'Lineno' => '26'),
                470 => array('id' => '20K106776N', 'amount' => '50', 'date' => '5/30/2021', 'Lineno' => '26'),
                471 => array('id' => '21A109009N', 'amount' => '50', 'date' => '5/30/2021', 'Lineno' => '26'),
                472 => array('id' => '19L106241N', 'amount' => '50', 'date' => '5/30/2021', 'Lineno' => '26'),
                473 => array('id' => '21C110591N', 'amount' => '50', 'date' => '5/30/2021', 'Lineno' => '26'),
                474 => array('id' => '21B109453N', 'amount' => '50', 'date' => '5/30/2021', 'Lineno' => '26'),
                475 => array('id' => '21B109385N', 'amount' => '50', 'date' => '5/30/2021', 'Lineno' => '26'),
                476 => array('id' => '20M108737N', 'amount' => '50', 'date' => '5/30/2021', 'Lineno' => '26'),
                477 => array('id' => '21A108890N', 'amount' => '50', 'date' => '5/30/2021', 'Lineno' => '26'),
                478 => array('id' => '19L106247N', 'amount' => '50', 'date' => '5/30/2021', 'Lineno' => '26'),
                479 => array('id' => '19J100290N', 'amount' => '50', 'date' => '5/30/2021', 'Lineno' => '26'),
                480 => array('id' => '21E111776N', 'amount' => '50', 'date' => '5/30/2021', 'Lineno' => '26'),
                481 => array('id' => '21D111211N', 'amount' => '50', 'date' => '5/30/2021', 'Lineno' => '26'),
                482 => array('id' => '19F100717N', 'amount' => '50', 'date' => '5/30/2021', 'Lineno' => '26'),
                483 => array('id' => '19M106559N', 'amount' => '50', 'date' => '5/30/2021', 'Lineno' => '26'),
                484 => array('id' => '21A501117O', 'amount' => '50', 'date' => '5/30/2021', 'Lineno' => '26'),
                485 => array('id' => '20M108522N', 'amount' => '50', 'date' => '5/30/2021', 'Lineno' => '26'),
                486 => array('id' => '16J100887N', 'amount' => '50', 'date' => '5/30/2021', 'Lineno' => '26'),
                487 => array('id' => '13F100558N', 'amount' => '50', 'date' => '5/30/2021', 'Lineno' => '26'),
                488 => array('id' => '19F101187N', 'amount' => '50', 'date' => '5/30/2021', 'Lineno' => '26'),
                489 => array('id' => '19M106574N', 'amount' => '50', 'date' => '5/30/2021', 'Lineno' => '26'),
                490 => array('id' => '20M108799N', 'amount' => '50', 'date' => '5/30/2021', 'Lineno' => '26'),
                491 => array('id' => '20L107688N', 'amount' => '50', 'date' => '5/30/2021', 'Lineno' => '26'),
                492 => array('id' => '21C110551N', 'amount' => '50', 'date' => '5/30/2021', 'Lineno' => '26'),
                493 => array('id' => '16D100153N', 'amount' => '50', 'date' => '5/30/2021', 'Lineno' => '26'),
                494 => array('id' => '19M106555N', 'amount' => '50', 'date' => '5/30/2021', 'Lineno' => '26'),
                495 => array('id' => '21E111729N', 'amount' => '50', 'date' => '5/30/2021', 'Lineno' => '26'),
                496 => array('id' => '19K106108N', 'amount' => '50', 'date' => '5/30/2021', 'Lineno' => '26'),
                497 => array('id' => '19J100285N', 'amount' => '25', 'date' => '5/30/2021', 'Lineno' => '26'),
                498 => array('id' => '19L500820O', 'amount' => '50', 'date' => '5/30/2021', 'Lineno' => '26'),
                499 => array('id' => '19J000044A', 'amount' => '50', 'date' => '5/30/2021', 'Lineno' => '26'),
                500 => array('id' => '96K101310N', 'amount' => '25', 'date' => '5/30/2021', 'Lineno' => '26'),
                501 => array('id' => '21E111991N', 'amount' => '50', 'date' => '5/30/2021', 'Lineno' => '26'),
                502 => array('id' => '20K106763N', 'amount' => '50', 'date' => '5/30/2021', 'Lineno' => '26'),
                503 => array('id' => '15C100478N', 'amount' => '50', 'date' => '5/30/2021', 'Lineno' => '26'),
                504 => array('id' => '16H100390N', 'amount' => '50', 'date' => '5/30/2021', 'Lineno' => '26'),
                505 => array('id' => '21A109298N', 'amount' => '50', 'date' => '5/30/2021', 'Lineno' => '26'),
                506 => array('id' => '20L107692N', 'amount' => '50', 'date' => '5/30/2021', 'Lineno' => '26'),
                507 => array('id' => '20L108010N', 'amount' => '50', 'date' => '5/30/2021', 'Lineno' => '26'),
                508 => array('id' => '19L106204N', 'amount' => '50', 'date' => '5/30/2021', 'Lineno' => '26'),
                509 => array('id' => '18K100301N', 'amount' => '25', 'date' => '5/30/2021', 'Lineno' => '26'),
                510 => array('id' => '18K100794N', 'amount' => '50', 'date' => '5/30/2021', 'Lineno' => '26'),
                511 => array('id' => '21C501287O', 'amount' => '50', 'date' => '5/30/2021', 'Lineno' => '26'),
                512 => array('id' => '19L106260N', 'amount' => '40', 'date' => '5/30/2021', 'Lineno' => '26'),
                513 => array('id' => '19C500132O', 'amount' => '50', 'date' => '5/30/2021', 'Lineno' => '26'),
                514 => array('id' => '20L107689N', 'amount' => '50', 'date' => '5/30/2021', 'Lineno' => '26'),
                515 => array('id' => '21E111774N', 'amount' => '50', 'date' => '5/30/2021', 'Lineno' => '26'),
                516 => array('id' => '18A101144N', 'amount' => '50', 'date' => '5/30/2021', 'Lineno' => '11'),
                517 => array('id' => '19H100271N', 'amount' => '50', 'date' => '5/30/2021', 'Lineno' => '11'),
                518 => array('id' => '21C110482N', 'amount' => '50', 'date' => '5/30/2021', 'Lineno' => '11'),
                519 => array('id' => '21E111680N', 'amount' => '50', 'date' => '5/30/2021', 'Lineno' => '11'),
                520 => array('id' => '20K106802N', 'amount' => '50', 'date' => '5/30/2021', 'Lineno' => '11'),
                521 => array('id' => '20L107685N', 'amount' => '50', 'date' => '5/30/2021', 'Lineno' => '11'),
                522 => array('id' => '11B101018N', 'amount' => '50', 'date' => '5/30/2021', 'Lineno' => '11'),
                523 => array('id' => '19K106084N', 'amount' => '50', 'date' => '5/30/2021', 'Lineno' => '11'),
                524 => array('id' => '19J100647N', 'amount' => '50', 'date' => '5/30/2021', 'Lineno' => '11'),
                525 => array('id' => '12L100243N', 'amount' => '25', 'date' => '5/30/2021', 'Lineno' => '11'),
                526 => array('id' => '21E111946N', 'amount' => '50', 'date' => '5/30/2021', 'Lineno' => '11'),
                527 => array('id' => '19L106209N', 'amount' => '50', 'date' => '5/30/2021', 'Lineno' => '11'),
                528 => array('id' => '20M108760N', 'amount' => '50', 'date' => '5/30/2021', 'Lineno' => '11'),
                529 => array('id' => '20M108594N', 'amount' => '50', 'date' => '5/30/2021', 'Lineno' => '11'),
                530 => array('id' => '21E111681N', 'amount' => '50', 'date' => '5/30/2021', 'Lineno' => '11'),
                531 => array('id' => '20K106801N', 'amount' => '50', 'date' => '5/30/2021', 'Lineno' => '11'),
                532 => array('id' => '21E111826N', 'amount' => '50', 'date' => '5/30/2021', 'Lineno' => '11'),
                533 => array('id' => '21K109112N', 'amount' => '50', 'date' => '5/30/2021', 'Lineno' => '11'),
                534 => array('id' => '20M108776N', 'amount' => '50', 'date' => '5/30/2021', 'Lineno' => '11'),
                535 => array('id' => '10J100785N', 'amount' => '50', 'date' => '5/30/2021', 'Lineno' => '11'),
                536 => array('id' => '21E111958N', 'amount' => '25', 'date' => '5/30/2021', 'Lineno' => '11'),
                537 => array('id' => '20M108791N', 'amount' => '50', 'date' => '5/30/2021', 'Lineno' => '11'),
                538 => array('id' => '17J100239N', 'amount' => '25', 'date' => '5/30/2021', 'Lineno' => '11'),
                539 => array('id' => '21D111223N', 'amount' => '50', 'date' => '5/30/2021', 'Lineno' => '11'),
                540 => array('id' => '10B100093N', 'amount' => '35', 'date' => '5/30/2021', 'Lineno' => '11'),
                541 => array('id' => '19L106175N', 'amount' => '50', 'date' => '5/30/2021', 'Lineno' => '11'),
                542 => array('id' => '11E100431N', 'amount' => '50', 'date' => '5/30/2021', 'Lineno' => '11'),
                543 => array('id' => '03D100125N', 'amount' => '35', 'date' => '5/30/2021', 'Lineno' => '11'),
                544 => array('id' => '21A108873N', 'amount' => '50', 'date' => '5/30/2021', 'Lineno' => '11'),
                545 => array('id' => '20M501063O', 'amount' => '50', 'date' => '5/30/2021', 'Lineno' => '11'),
                546 => array('id' => '17A500066O', 'amount' => '50', 'date' => '5/30/2021', 'Lineno' => '11'),
                547 => array('id' => '15E500029O', 'amount' => '50', 'date' => '5/30/2021', 'Lineno' => '11'),
                548 => array('id' => '19J100648N', 'amount' => '50', 'date' => '5/30/2021', 'Lineno' => '11'),
                549 => array('id' => '19B101091N', 'amount' => '50', 'date' => '5/30/2021', 'Lineno' => '11'),
                550 => array('id' => '21A108906N', 'amount' => '50', 'date' => '5/30/2021', 'Lineno' => '11'),
                551 => array('id' => '20K106833N', 'amount' => '50', 'date' => '5/30/2021', 'Lineno' => '11'),
                552 => array('id' => '21C110573N', 'amount' => '50', 'date' => '5/30/2021', 'Lineno' => '11'),
                553 => array('id' => '21A108943N', 'amount' => '50', 'date' => '5/30/2021', 'Lineno' => '11'),
                554 => array('id' => '20M108775N', 'amount' => '50', 'date' => '5/30/2021', 'Lineno' => '11'),
                555 => array('id' => '18C100939N', 'amount' => '50', 'date' => '5/30/2021', 'Lineno' => '11'),
                556 => array('id' => '17D100979N', 'amount' => '50', 'date' => '5/30/2021', 'Lineno' => '11'),
                557 => array('id' => '20M108603N', 'amount' => '25', 'date' => '5/30/2021', 'Lineno' => '11'),
                558 => array('id' => '21D501377O', 'amount' => '50', 'date' => '5/30/2021', 'Lineno' => '11'),
                559 => array('id' => '09M100842N', 'amount' => '50', 'date' => '5/30/2021', 'Lineno' => '11'),
                560 => array('id' => '20M108590N', 'amount' => '50', 'date' => '5/30/2021', 'Lineno' => '11'),
                561 => array('id' => '14K100891N', 'amount' => '50', 'date' => '5/30/2021', 'Lineno' => '11'),
                562 => array('id' => '20M108601N', 'amount' => '50', 'date' => '5/30/2021', 'Lineno' => '11'),
                563 => array('id' => '11J100824N', 'amount' => '50', 'date' => '5/30/2021', 'Lineno' => '11'),
                564 => array('id' => '19J100667N', 'amount' => '50', 'date' => '5/30/2021', 'Lineno' => '11'),
                565 => array('id' => '18C101011N', 'amount' => '50', 'date' => '5/30/2021', 'Lineno' => '11'),
                566 => array('id' => '21A108849N', 'amount' => '50', 'date' => '5/30/2021', 'Lineno' => '11'),
                567 => array('id' => '14L100691N', 'amount' => '50', 'date' => '5/30/2021', 'Lineno' => '11'),
                568 => array('id' => '19M106454N', 'amount' => '50', 'date' => '5/30/2021', 'Lineno' => '11'),
                569 => array('id' => '20M108751N', 'amount' => '50', 'date' => '5/30/2021', 'Lineno' => '11'),
                570 => array('id' => '20M108758N', 'amount' => '50', 'date' => '5/30/2021', 'Lineno' => '11'),
                571 => array('id' => '17K101272N', 'amount' => '50', 'date' => '5/30/2021', 'Lineno' => '11'),
                572 => array('id' => '10C100203N', 'amount' => '25', 'date' => '5/30/2021', 'Lineno' => '11'),
                573 => array('id' => '19C101164N', 'amount' => '50', 'date' => '5/30/2021', 'Lineno' => '11'),
                574 => array('id' => '20M108687N', 'amount' => '50', 'date' => '5/30/2021', 'Lineno' => '11'),
                575 => array('id' => '21C110938N', 'amount' => '50', 'date' => '5/30/2021', 'Lineno' => '11'),
                576 => array('id' => '13H100099N', 'amount' => '35', 'date' => '5/30/2021', 'Lineno' => '11'),
                577 => array('id' => '19L106160N', 'amount' => '50', 'date' => '5/30/2021', 'Lineno' => '11'),
                578 => array('id' => '16A100777N', 'amount' => '50', 'date' => '5/30/2021', 'Lineno' => '11'),
                579 => array('id' => '20M108621N', 'amount' => '50', 'date' => '5/30/2021', 'Lineno' => '11'),
                580 => array('id' => '19C101170N', 'amount' => '50', 'date' => '5/30/2021', 'Lineno' => '11'),
                581 => array('id' => '16D101224N', 'amount' => '50', 'date' => '5/30/2021', 'Lineno' => '11'),
                582 => array('id' => '12G100206N', 'amount' => '25', 'date' => '5/30/2021', 'Lineno' => '11'),
                583 => array('id' => '21A108883N', 'amount' => '50', 'date' => '5/30/2021', 'Lineno' => '11'),
                584 => array('id' => '18J100841N', 'amount' => '50', 'date' => '5/30/2021', 'Lineno' => '11'),
                585 => array('id' => '18J100751N', 'amount' => '50', 'date' => '5/30/2021', 'Lineno' => '11'),
                586 => array('id' => '17L100838N', 'amount' => '50', 'date' => '5/30/2021', 'Lineno' => '11'),
                587 => array('id' => '12L100262N', 'amount' => '25', 'date' => '5/30/2021', 'Lineno' => '11'),
                588 => array('id' => '12A100723N', 'amount' => '50', 'date' => '5/30/2021', 'Lineno' => '11'),
                589 => array('id' => '20M108369N', 'amount' => '50', 'date' => '5/30/2021', 'Lineno' => '11'),
                590 => array('id' => '20L108027N', 'amount' => '35', 'date' => '5/30/2021', 'Lineno' => '11'),
                591 => array('id' => '20M108503N', 'amount' => '35', 'date' => '5/30/2021', 'Lineno' => '11'),
                592 => array('id' => '21A108886N', 'amount' => '50', 'date' => '5/30/2021', 'Lineno' => '11'),
                593 => array('id' => '20M108515N', 'amount' => '35', 'date' => '5/30/2021', 'Lineno' => '11'),
                594 => array('id' => '20K106759N', 'amount' => '50', 'date' => '5/30/2021', 'Lineno' => '11'),
                595 => array('id' => '20M108725N', 'amount' => '50', 'date' => '5/30/2021', 'Lineno' => '11'),
                596 => array('id' => '17J101139N', 'amount' => '50', 'date' => '5/30/2021', 'Lineno' => '11'),
                597 => array('id' => '15L101274N', 'amount' => '50', 'date' => '5/30/2021', 'Lineno' => '11'),
                598 => array('id' => '20M108734N', 'amount' => '50', 'date' => '5/30/2021', 'Lineno' => '11'),
                599 => array('id' => '19E101141N', 'amount' => '50', 'date' => '5/30/2021', 'Lineno' => '11'),
                600 => array('id' => '16C101012N', 'amount' => '50', 'date' => '5/30/2021', 'Lineno' => '11'),
                601 => array('id' => '19B101143N', 'amount' => '50', 'date' => '5/30/2021', 'Lineno' => '11'),
                602 => array('id' => '17M100790N', 'amount' => '50', 'date' => '5/30/2021', 'Lineno' => '11'),
                603 => array('id' => '20M108395N', 'amount' => '50', 'date' => '5/30/2021', 'Lineno' => '11'),
                604 => array('id' => '19M106552N', 'amount' => '50', 'date' => '5/30/2021', 'Lineno' => '11'),
                605 => array('id' => '20M108623N', 'amount' => '50', 'date' => '5/30/2021', 'Lineno' => '11'),
                606 => array('id' => '20L107683N', 'amount' => '35', 'date' => '5/30/2021', 'Lineno' => '11'),
                607 => array('id' => '08A101065N', 'amount' => '50', 'date' => '5/30/2021', 'Lineno' => '11'),
                608 => array('id' => '19C101168N', 'amount' => '50', 'date' => '5/30/2021', 'Lineno' => '11'),
                609 => array('id' => '18J101048N', 'amount' => '50', 'date' => '5/30/2021', 'Lineno' => '11'),
                610 => array('id' => '08G100571N', 'amount' => '50', 'date' => '5/30/2021', 'Lineno' => '11'),
                611 => array('id' => '19A100380N', 'amount' => '50', 'date' => '5/30/2021', 'Lineno' => '11'),
                612 => array('id' => '21E111808N', 'amount' => '50', 'date' => '5/30/2021', 'Lineno' => '11'),
                613 => array('id' => '00F100543N', 'amount' => '50', 'date' => '5/30/2021', 'Lineno' => '11'),
                614 => array('id' => '20M108742N', 'amount' => '50', 'date' => '5/30/2021', 'Lineno' => '11'),
                615 => array('id' => '21C501292O', 'amount' => '50', 'date' => '5/30/2021', 'Lineno' => '11'),
                616 => array('id' => '18J100115N', 'amount' => '35', 'date' => '5/30/2021', 'Lineno' => '11'),
                617 => array('id' => '16C101289N', 'amount' => '50', 'date' => '5/30/2021', 'Lineno' => '11'),
                618 => array('id' => '20M108603N', 'amount' => '25', 'date' => '5/30/2021', 'Lineno' => '11'),
                619 => array('id' => '08E101354N', 'amount' => '40', 'date' => '5/30/2021', 'Lineno' => '11'),
                620 => array('id' => '15K100553N', 'amount' => '50', 'date' => '5/30/2021', 'Lineno' => '14'),
                621 => array('id' => '04E100570N', 'amount' => '50', 'date' => '5/30/2021', 'Lineno' => '14'),
                622 => array('id' => '11D100977N', 'amount' => '50', 'date' => '5/30/2021', 'Lineno' => '14'),
                623 => array('id' => '11G101017N', 'amount' => '50', 'date' => '5/30/2021', 'Lineno' => '14'),
                624 => array('id' => '16L106546N', 'amount' => '50', 'date' => '5/30/2021', 'Lineno' => '14'),
                625 => array('id' => '15A100903N', 'amount' => '50', 'date' => '5/30/2021', 'Lineno' => '14'),
                626 => array('id' => '11J100526N', 'amount' => '50', 'date' => '5/30/2021', 'Lineno' => '14'),
                627 => array('id' => '12L101283N', 'amount' => '50', 'date' => '5/30/2021', 'Lineno' => '14'),
                628 => array('id' => '18C100674N', 'amount' => '50', 'date' => '5/30/2021', 'Lineno' => '14'),
                629 => array('id' => '11M100217N', 'amount' => '25', 'date' => '5/30/2021', 'Lineno' => '14'),
                630 => array('id' => '19K106086N', 'amount' => '50', 'date' => '5/30/2021', 'Lineno' => '14'),
                631 => array('id' => '12A100758N', 'amount' => '50', 'date' => '5/30/2021', 'Lineno' => '14'),
                632 => array('id' => '11A100306N', 'amount' => '25', 'date' => '5/30/2021', 'Lineno' => '14'),
                633 => array('id' => '17L100532N', 'amount' => '50', 'date' => '5/30/2021', 'Lineno' => '14'),
                634 => array('id' => '16D100484N', 'amount' => '50', 'date' => '5/30/2021', 'Lineno' => '14'),
                635 => array('id' => '19J101205N', 'amount' => '50', 'date' => '5/30/2021', 'Lineno' => '14'),
                636 => array('id' => '21E111807N', 'amount' => '50', 'date' => '5/30/2021', 'Lineno' => '14'),
                637 => array('id' => '19C101113N', 'amount' => '50', 'date' => '5/30/2021', 'Lineno' => '14'),
                638 => array('id' => '21A501115O', 'amount' => '50', 'date' => '5/30/2021', 'Lineno' => '14'),
                639 => array('id' => '21E501462O', 'amount' => '50', 'date' => '5/30/2021', 'Lineno' => '14'),
                640 => array('id' => '15E500100O', 'amount' => '50', 'date' => '5/30/2021', 'Lineno' => '14'),
                641 => array('id' => '12M100852N', 'amount' => '50', 'date' => '5/30/2021', 'Lineno' => '14'),
                642 => array('id' => '19M106535N', 'amount' => '35', 'date' => '5/30/2021', 'Lineno' => '14'),
                643 => array('id' => '21C110571N', 'amount' => '50', 'date' => '5/30/2021', 'Lineno' => '14'),
                644 => array('id' => '21A109100N', 'amount' => '50', 'date' => '5/30/2021', 'Lineno' => '14'),
                645 => array('id' => '19M106534N', 'amount' => '35', 'date' => '5/30/2021', 'Lineno' => '14'),
                646 => array('id' => '21C110645N', 'amount' => '50', 'date' => '5/30/2021', 'Lineno' => '14'),
                647 => array('id' => '20M108588N', 'amount' => '50', 'date' => '5/30/2021', 'Lineno' => '14'),
                648 => array('id' => '20K106780N', 'amount' => '50', 'date' => '5/30/2021', 'Lineno' => '14'),
                649 => array('id' => '21E111819N', 'amount' => '50', 'date' => '5/30/2021', 'Lineno' => '14'),
                650 => array('id' => '21E111923N', 'amount' => '50', 'date' => '5/30/2021', 'Lineno' => '14'),
                651 => array('id' => '12L100219N', 'amount' => '25', 'date' => '5/30/2021', 'Lineno' => '14'),
                652 => array('id' => '20K106805N', 'amount' => '50', 'date' => '5/30/2021', 'Lineno' => '14'),
                653 => array('id' => '12F101005N', 'amount' => '50', 'date' => '5/30/2021', 'Lineno' => '14'),
                654 => array('id' => '21A108888N', 'amount' => '50', 'date' => '5/30/2021', 'Lineno' => '14'),
                655 => array('id' => '19K106082N', 'amount' => '50', 'date' => '5/30/2021', 'Lineno' => '14'),
                656 => array('id' => '19E100084N', 'amount' => '35', 'date' => '5/30/2021', 'Lineno' => '14'),
                657 => array('id' => '20M108375N', 'amount' => '50', 'date' => '5/30/2021', 'Lineno' => '14'),
                658 => array('id' => '19L106216N', 'amount' => '50', 'date' => '5/30/2021', 'Lineno' => '14'),
                659 => array('id' => '13L100866N', 'amount' => '50', 'date' => '5/30/2021', 'Lineno' => '14'),
                660 => array('id' => '15B100725N', 'amount' => '50', 'date' => '5/30/2021', 'Lineno' => '14'),
                661 => array('id' => '20M108746N', 'amount' => '50', 'date' => '5/30/2021', 'Lineno' => '14'),
                662 => array('id' => '09M106154N', 'amount' => '50', 'date' => '5/30/2021', 'Lineno' => '14'),
                663 => array('id' => '20M108512N', 'amount' => '35', 'date' => '5/30/2021', 'Lineno' => '14'),
                664 => array('id' => '21A108861N', 'amount' => '50', 'date' => '5/30/2021', 'Lineno' => '14'),
                665 => array('id' => '21E501463O', 'amount' => '50', 'date' => '5/30/2021', 'Lineno' => '14'),
                666 => array('id' => '21D111178N', 'amount' => '35', 'date' => '5/30/2021', 'Lineno' => '14'),
                667 => array('id' => '21E111820N', 'amount' => '50', 'date' => '5/30/2021', 'Lineno' => '14'),
                668 => array('id' => '20M108778N', 'amount' => '50', 'date' => '5/30/2021', 'Lineno' => '14'),
                669 => array('id' => '21A108887N', 'amount' => '50', 'date' => '5/30/2021', 'Lineno' => '14'),
                670 => array('id' => '10J100907N', 'amount' => '50', 'date' => '5/30/2021', 'Lineno' => '14'),
                671 => array('id' => '19L106159N', 'amount' => '50', 'date' => '5/30/2021', 'Lineno' => '14'),
                672 => array('id' => '20K106840N', 'amount' => '50', 'date' => '5/30/2021', 'Lineno' => '14'),
                673 => array('id' => '13H100278N', 'amount' => '25', 'date' => '5/30/2021', 'Lineno' => '14'),
                674 => array('id' => '16M100710N', 'amount' => '50', 'date' => '5/30/2021', 'Lineno' => '14'),
                675 => array('id' => '10C100458N', 'amount' => '50', 'date' => '5/30/2021', 'Lineno' => '14'),
                676 => array('id' => '12F100996N', 'amount' => '50', 'date' => '5/30/2021', 'Lineno' => '14'),
                677 => array('id' => '17C100816N', 'amount' => '50', 'date' => '5/30/2021', 'Lineno' => '14'),
                678 => array('id' => '08E100562N', 'amount' => '50', 'date' => '5/30/2021', 'Lineno' => '14'),
                679 => array('id' => '18J100908N', 'amount' => '50', 'date' => '5/30/2021', 'Lineno' => '14'),
                680 => array('id' => '18A100809N', 'amount' => '50', 'date' => '5/30/2021', 'Lineno' => '14'),
                681 => array('id' => '03D100564N', 'amount' => '50', 'date' => '5/30/2021', 'Lineno' => '14'),
                682 => array('id' => '21A108868N', 'amount' => '50', 'date' => '5/30/2021', 'Lineno' => '14'),
                683 => array('id' => '12A100696N', 'amount' => '50', 'date' => '5/30/2021', 'Lineno' => '14'),
                684 => array('id' => '98J100594N', 'amount' => '50', 'date' => '5/30/2021', 'Lineno' => '14'),
                685 => array('id' => '13F100923N', 'amount' => '50', 'date' => '5/30/2021', 'Lineno' => '14'),
                686 => array('id' => '20K106861N', 'amount' => '50', 'date' => '5/30/2021', 'Lineno' => '14'),
                687 => array('id' => '11A106098N', 'amount' => '50', 'date' => '5/30/2021', 'Lineno' => '14'),
                688 => array('id' => '02K101095N', 'amount' => '50', 'date' => '5/30/2021', 'Lineno' => '14'),
                689 => array('id' => '90A100572N', 'amount' => '50', 'date' => '5/30/2021', 'Lineno' => '14'),
                690 => array('id' => '15M101904N', 'amount' => '40', 'date' => '5/30/2021', 'Lineno' => '14'),
                691 => array('id' => '21E111924N', 'amount' => '50', 'date' => '5/30/2021', 'Lineno' => '14')
            );

        $getEmployee = DB::table('hr_as_basic_info')
        ->whereIn('as_unit_id', [1,4,5])
        ->get()
        ->keyBy('associate_id');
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
        if(count($d) > 0){
            $chunk = collect($d)->chunk(200);
            foreach ($chunk as $key => $n) {        
                DB::table('hr_incentive_bonus')->insertOrIgnore(collect($n)->toArray());
            }
        }
        return ($ud);
        return count($d);
    }
}
