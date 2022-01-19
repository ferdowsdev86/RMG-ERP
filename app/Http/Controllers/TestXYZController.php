<?php

namespace App\Http\Controllers;
use App\Jobs\ProcessAttendanceIntime;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Jobs\ProcessUnitWiseSalary;
use App\Jobs\ProcessBuyerSalary;
use App\Jobs\ProcessAttendanceOuttime;
use App\Models\Employee;
use App\Models\Hr\HolidayRoaster;
use App\Models\Hr\HrMonthlySalary;
use App\Models\Hr\Leave;
use App\Models\Hr\Bills;
use App\Models\Hr\SalaryAddDeduct;
use App\Models\Hr\SalaryAdjustMaster;
use App\Models\Hr\YearlyHolyDay;
use Rap2hpoutre\FastExcel\FastExcel;
use App\Jobs\ProcessDailyActivity;
use App\Helpers\EmployeeHelper;
use Carbon\Carbon;
use DB;

class TestXYZController extends Controller
{
    public function rfidUpdate()
    {
        // $queue = (new ProcessDailyActivity())
        //         ->delay(Carbon::now()->addSeconds(2));
        //         dispatch($queue);
        // return "success";
        
        return $this->otIncreNonOtEmp();
        return "";
        $data = array();
        $getBasic = DB::table('hr_as_basic_info')
        ->select('as_id', 'as_rfid_code', 'as_oracle_code', 'as_unit_id')
        ->whereIn('as_unit_id', [3,8])
        //->where('as_rfid_code', 'LIKE', '#%')
        ->whereRaw('LENGTH(as_rfid_code) < 10')
        ->get();
        //->pluck('as_oracle_code');
        return ($getBasic);
        foreach ($getBasic as $emp) {
            $rfid = ltrim($emp->as_rfid_code,'#');
            //$rfid = str_pad($emp->as_rfid_code, 10, "0", STR_PAD_LEFT); 
            //if($rfid == '0000000000'){
                //$rfid = null;
            //}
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
    
    public function otNewCheck()
    {
        $date = '2021-08-14';
        $tb = 'hr_attendance_aql';
        $get = DB::table($tb)
        ->where('in_date', $date)
        ->where('ot_hour', '>', 0)
        ->get();

        $da = [];
        foreach($get as $d){
            $ex = explode('.', $d->ot_hour);
            if($ex[1] > 0 && $ex[1] < 170){
                
                    $queue = (new ProcessAttendanceOuttime($tb, $d->id, 2))
                        ->delay(Carbon::now()->addSeconds(2));
                        dispatch($queue);
                
            }
        }
        return 'success';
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
        

        // $user = DB::table('hr_as_basic_info')->where('as_doj', '>=','2021-11-01')->get();
        //     $data = [];
        // foreach ($user as $key => $e) {
        //     $query = DB::table('holiday_roaster')
        //           ->where('as_id', $e->associate_id)
        //           ->whereDate('date','<',$e->as_doj)
        //           ->get()->toArray();
            
        // }
        // return ($query);
        // $user = DB::table('hr_as_basic_info')->where('as_doj', '>=','2021-11-01')->get();
        //     $data = [];
        // foreach ($user as $key => $e) {
        //     $query = DB::table('hr_absent')
        //                               ->where('date', 'like', '2021-11%')
        //                               ->where('associate_id', $e->associate_id)
        //                               ->where('date','<',$e->as_doj)
        //                               ->delete();
        //     // if(count($query) > 0){
        //     //     $data[$e->associate_id] = $query;
        //     // }
        // }
        return ($data);
        // $leave_array = [];
        //         $absent_array = [];
        //         for($i=1; $i<=31; $i++) {
        //         $date = date('Y-m-d', strtotime('2021-10-'.$i));
        //         $leave = DB::table('hr_attendance_mbm AS a')
        //                 ->where('a.in_date', $date)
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
            // for($i=1; $i<=30; $i++) {
            // $date = date('Y-m-d', strtotime('2021-09-'.$i));
            // $leave = DB::table('hr_leave AS l')
            //         ->where('l.leave_from', '<=', $date)
            //         ->where('l.leave_to',   '>=', $date)
            //         ->where('l.leave_status', '=', 1)
            //         ->whereIn('b.as_unit_id', [2])
            //         ->leftJoin('hr_as_basic_info AS b', function($q){
            //             $q->on('b.associate_id', 'l.leave_ass_id');
            //         })
            //         ->pluck('b.as_id', 'b.associate_id');
            // $leave_array[] = $leave;
            // $absent_array[] = DB::table('hr_attendance_ceil')
            //         ->whereDate('in_time', $date)
            //         ->whereIn('as_id', $leave)
            //         ->get()->toArray();
            // }
            // return $absent_array;
            // dump($leave_array,$absent_array);
            // dd('end');

            $leave_array = [];
            $absent_array = [];
            for($i=1; $i<=31; $i++) {
            $date = date('Y-m-d', strtotime('2021-11-'.$i));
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
                    //->whereIn('hr_unit', [1,4,5])
                    ->delete();
            }
            return $absent_array;
            

    }
    public function otHourCheck()
    {
        $section = section_by_id();
        $department = department_by_id();
        $d = [];
        
        $aunit = 1;
        
        if($aunit == 1){
            $uniti = [1,4,5];
        }elseif($aunit == 2){
            $uniti = [2];
        }elseif($aunit == 3){
            $uniti = [3];
        }elseif($aunit == 8){
            $uniti = [8];
        }
        
        $tb = get_att_table($aunit);
        $tbm =  $tb.' AS m';
        
        
        $getBasic = DB::table('hr_as_basic_info')
        ->where('as_ot', 1)
        ->whereIn('as_unit_id', $uniti)
        ->where('as_status', 1)
        ->pluck('as_id');
        $getat = [];
        for($i=1; $i<=31; $i++) {
            $getData = DB::table($tbm)
            ->select('ba.associate_id', 'ba.as_oracle_code', 'ba.as_department_id', 'ba.as_section_id', 'ba.as_name','m.*', 'b.hr_shift_end_time', 'b.hr_shift_break_time')
            ->where('m.in_date', '2021-11-'.$i)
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
            if($att->in_time && $att->out_time){
                $queue = (new ProcessAttendanceOuttime($tb, $att->id, $aunit))
                        ->delay(Carbon::now()->addSeconds(2));
                        dispatch($queue);
            }
            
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
        return $d;
        return (new FastExcel(collect($d)))->download($aunit.'-Ot missing.xlsx');
        
    }
    public function shiftProblemCheck()
    {
        $section = section_by_id();
        $department = department_by_id();
        $d = [];
        
        $aunit = 1;
        
        if($aunit == 1){
            $uniti = [1,4,5];
        }elseif($aunit == 2){
            $uniti = [2];
        }elseif($aunit == 3){
            $uniti = [3];
        }elseif($aunit == 8){
            $uniti = [8];
        }
        
        $tb = get_att_table($aunit);
        $tbm =  $tb.' AS m';
        
        $getBasic = DB::table('hr_as_basic_info')
        //->where('as_ot', 1)
        ->whereIn('as_unit_id', $uniti)
        ->where('as_status', 1)
        ->pluck('as_id');
        $getat = [];
        for($i=1; $i<=31; $i++) {
            $getData = DB::table($tbm)
            ->select('ba.associate_id', 'ba.as_oracle_code', 'ba.as_department_id', 'ba.as_section_id', 'ba.as_name','m.*', 'b.hr_shift_end_time', 'b.hr_shift_start_time', 'b.hr_shift_break_time')
            ->where('m.in_date', '2021-11-'.$i)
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
                
                $punchIn = $data->in_time;
                $shiftIntime = date('Y-m-d', strtotime($punchIn)).' '.$data->hr_shift_start_time;
                $otDiff = (strtotime($punchIn)) - (strtotime($shiftIntime));
                if($otDiff > 18000){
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
        return $d;
        return (new FastExcel(collect($d)))->download($aunit.'-Shift Problem.xlsx');
        
    }
    public function lateCheck()
    {
        $section = section_by_id();
        $department = department_by_id();
        $d = [];
        $aunit = 1;
        
        if($aunit == 1){
            $uniti = [1,4,5];
        }elseif($aunit == 2){
            $uniti = [2];
        }elseif($aunit == 3){
            $uniti = [3];
        }elseif($aunit == 8){
            $uniti = [8];
        }
        
        $tb = get_att_table($aunit);
        $tableName =  $tb.' AS m';
        $yearMonth = '2021-11-';
        $getat = [];
        for($i=1; $i<=31; $i++) {
            $getData = DB::table($tableName)
            ->select('ba.associate_id', 'ba.as_oracle_code', 'ba.as_department_id', 'ba.as_section_id', 'ba.as_name','m.*', 'b.hr_shift_start_time')
            ->leftJoin('hr_shift AS b', function($q){
                $q->on('b.hr_shift_code', 'm.hr_shift_code');
            })
            ->leftJoin('hr_as_basic_info AS ba', function($q){
                $q->on('ba.as_id', 'm.as_id');
            })
            ->where('m.in_date', $yearMonth.$i)
            ->where('m.late_status', 1)
            ->where('ba.as_ot', 1)
            ->get();

            
            foreach ($getData as $data) {
                    
                $queue = (new ProcessAttendanceIntime($tb, $data->id, $aunit))
                        ->delay(Carbon::now()->addSeconds(2));
                        dispatch($queue);
                

            }
        }
        
        return "success";
        
    }
    public function nolateCheck()
    {
        $section = section_by_id();
        $department = department_by_id();
        $d = [];
        $aunit = 1;
        
        if($aunit == 1){
            $uniti = [1,4,5];
        }elseif($aunit == 2){
            $uniti = [2];
        }elseif($aunit == 3){
            $uniti = [3];
        }elseif($aunit == 8){
            $uniti = [8];
        }
        
        $tb = get_att_table($aunit);
        $tableName =  $tb.' AS m';
        $yearMonth = '2021-11-';
        $getat = [];
        for($i=1; $i<=31; $i++) {
            $getData = DB::table($tableName)
            ->select('ba.associate_id', 'ba.as_oracle_code', 'ba.as_department_id', 'ba.as_section_id', 'ba.as_name','m.*', 'b.hr_shift_start_time')
            ->leftJoin('hr_shift AS b', function($q){
                $q->on('b.hr_shift_code', 'm.hr_shift_code');
            })
            ->leftJoin('hr_as_basic_info AS ba', function($q){
                $q->on('ba.as_id', 'm.as_id');
            })
            ->where('m.in_date', $yearMonth.$i)
            ->where('m.late_status', 0)
            ->get();

            
            foreach ($getData as $data) {
                $flag = 0;
                $shiftIntime = date('Y-m-d H:i:s', strtotime('+3 minute', strtotime($data->in_date.' '.$data->hr_shift_start_time)));
                $intime = date('Y-m-d H:i:s', strtotime($data->in_time));
                if(strtotime($intime) > strtotime($shiftIntime)){
                    $flag = 1;
                    $getat[$data->as_id.' '.$data->in_date] = $data;
                }else if($data->remarks == 'DSI'){
                    $flag = 1;
                    $getat[$data->as_id.' '.$data->in_date] = $data;
                }
                
                

                if($flag == 1){
                    
                    $queue = (new ProcessAttendanceIntime($tb, $data->id, $aunit))
                            ->delay(Carbon::now()->addSeconds(2));
                            dispatch($queue);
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
                'late' => $att->late_status
            );
        }
        return $d;
        return (new FastExcel(collect($d)))->download('late missing.xlsx');
        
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
        $date = '2021-05-';
        $getEmp = DB::table('hr_as_basic_info')
        ->whereIn('associate_id', [])->get();

        foreach($getEmp as $emp){
            DB::table('hr_bill')
            ->insertOrIgnore([
                'as_id' => $emp->as_id,
                'bill_date' => '2021-05-07',
                'bill_type' => 4,
                'amount' => 30
            ]);
        }
        return 'success';
        for($i=7; $i<=7; $i++){
            DB::table('hr_bill')
            ->insertOrIgnore([
                'as_id' => 12182,
                'bill_date' => $date.$i,
                'bill_type' => 1,
                'amount' => 20,
                'pay_status' => 0
            ]);
        }
        return 'success';
    }
    public function billEntry()
    {
        $data = [];
        $date = '2021-06-01';
        // $asId= DB::table('hr_outside')
        //     ->select('hr_as_basic_info.as_id', 'hr_outside.start_date', 'hr_outside.end_date', 'hr_as_basic_info.as_unit_id')
        //     ->where('start_date','>',$date)
        //     //->where('status',1)
        //     ->where('requested_location','WFHOME')
        //     ->join('hr_as_basic_info', 'hr_outside.as_id', 'hr_as_basic_info.associate_id')
        //     //->where('as_unit_id', 2)
        //     ->pluck('as_id');
        
        $getTable = DB::table('hr_attendance_mbm AS m')
        ->select('m.as_id', 'm.in_date', 'm.out_time', 'm.hr_shift_code', 'b.as_unit_id', 'b.as_location')
        ->join('hr_as_basic_info AS b', 'm.as_id', 'b.as_id')
        //->where('m.in_date', $date)
        ->whereBetween('m.in_date', ['2021-05-01', '2021-05-31'])
        ->where('b.as_designation_id', 230)
        ->where('b.as_location', '!=', 12)
        //->whereNotIn('m.as_id', $asId)
        ->get();
        DB::beginTransaction();
        $insert = [];
        try {
            foreach ($getTable as $key => $value) {
                $outTime = $value->out_time;
                $d = $value->in_date; 
                if($outTime > $d.' 20:45:00'){
                    $insert[] = [
                        'as_id' => $value->as_id,
                        'bill_date' => $d,
                        'bill_type' => 1,
                        'amount' => 20,
                        'pay_status' => 0
                    ];
                }
                
            }
            //return $insert;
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
    public function manualBillEntry($value='')
    {
        $as_id = 971;
        $date = '2021-10-';
        $data = [];
        $insert = [];
        $getBill = DB::table('hr_bill')
            ->select(DB::raw("CONCAT(bill_date,as_id) AS asdate"), 'bill_date', 'bill_type')
            ->whereBetween('bill_date', ['2021-10-18', '2021-10-31'])
            ->where('bill_type', 1)
            ->where('as_id', $as_id)
            ->get()
            ->keyBy('asdate')
            ->toArray();

        for ($i=18; $i <= 31; $i++) { 
            $day = date('Y-m-d', strtotime($date.$i));
            $addEndDate = date('Y-m-d', strtotime("+1 day", strtotime($day)));
            $getatt = DB::table('hr_attendance_mbm AS m')
            ->select(DB::raw("CONCAT(m.in_date, m.as_id) AS asdate"), 'm.in_date', 'm.in_time', 'm.out_time', 'm.as_id', 'b.as_location')
            ->join('hr_as_basic_info AS b', function($q){
                $q->on('b.as_id', 'm.as_id');
            })
            ->join('hr_shift AS s', function($q){
                $q->on('s.hr_shift_code', 'm.hr_shift_code');
            })
            ->where('m.as_id', $as_id)
            ->where('m.in_date', $day)
            ->where('m.out_time', '>', $day.' 20:44:59')
            ->where('in_time', '<', $day.' 11:00:00')
            ->where('s.hr_shift_night_flag', 0)
            ->get()
            ->keyBy('asdate')
            ->toArray();

            foreach ($getatt as $att) {
                if(!isset($getBill[$att->in_date.$att->as_id]) || (isset($getBill[$att->in_date.$att->as_id]) && $getBill[$att->in_date.$att->as_id]->bill_type != 1)){

                     $data[] = $att;
                    $insert[] = [
                        'as_id' => $att->as_id,
                        'bill_date' => $att->in_date,
                        'bill_type' => 1,
                        'amount' => 20,
                        'pay_status' => 0
                    ];
                
                }
                elseif(isset($getBill[$att->in_date.$att->as_id]) && $getBill[$att->in_date.$att->as_id]->bill_type == 1){
                   // $data[] = $att;
                    // DB::table('hr_bill')
                    // ->where('bill_date', $att->in_date)
                    // ->where('as_id', $att->as_id)
                    // ->delete();
                    
                }
            }

        }

        //return ($insert);
        if(count($insert) > 0){
            $chunk = collect($insert)->chunk(200);
            foreach ($chunk as $key => $n) {        
                DB::table('hr_bill')->insertOrIgnore(collect($n)->toArray());
            }
        }
        return 'success';
    }
    public function mbmBillProcess()
    {
        $date = '2021-12-';
        $data = [];
        $insert = [];
        $getBill = DB::table('hr_bill')
            ->select(DB::raw("CONCAT(bill_date,as_id) AS asdate"), 'bill_date', 'bill_type')
            ->whereBetween('bill_date', ['2021-12-01', '2021-12-15'])
            ->where('bill_type', 1)
            ->get()
            ->keyBy('asdate')
            ->toArray();
        for ($i=1; $i <= 15; $i++) { 
            $day = date('Y-m-d', strtotime($date.$i));
            $addEndDate = date('Y-m-d', strtotime("+1 day", strtotime($day)));
            $getatt = DB::table('hr_attendance_mbm AS m')
            ->select(DB::raw("CONCAT(m.in_date, m.as_id) AS asdate"), 'm.in_date', 'm.in_time', 'm.out_time', 'm.as_id', 'b.as_location', 'b.associate_id')
            ->join('hr_as_basic_info AS b', function($q){
                $q->on('b.as_id', 'm.as_id');
            })
            ->join('hr_shift AS s', function($q){
                $q->on('s.hr_shift_code', 'm.hr_shift_code');
            })
            ->where('m.in_date', $day)
            //->where('m.out_time', '>', $addEndDate.' 00:00:59')
            //->where('m.out_time', '>', $day.' 20:29:59')
            ->where('m.out_time', '>', $day.' 20:44:59')
            ->where('m.in_time', '<', $day.' 11:00:00')
            ->where('s.hr_shift_night_flag', 0)
            ->whereNotIn('b.as_location', [12,13])
            ->where('m.remarks', '!=', 'DSI')
            ->whereNotIn('b.as_subsection_id', [185,108])
            ->whereNotIn('b.as_designation_id', [408,397,218,229,204,211,356,470,407,221,293,375,449,196,454,402,463])
            ->whereNotIn('b.as_department_id', [53,56])
            ->get()
            ->keyBy('asdate')
            ->toArray();
            //return $getatt;
            foreach ($getatt as $att) {
                if(!isset($getBill[$att->in_date.$att->as_id]) || (isset($getBill[$att->in_date.$att->as_id]) && $getBill[$att->in_date.$att->as_id]->bill_type != 1)){

                    $data[] = $att;
                    $insert[] = [
                        'as_id' => $att->as_id,
                        'bill_date' => $att->in_date,
                        'bill_type' => 1,
                        'amount' => 20,
                        'pay_status' => 0
                    ];
                
                }
                elseif(isset($getBill[$att->in_date.$att->as_id]) && $getBill[$att->in_date.$att->as_id]->bill_type == 1){
                    //$data[] = $att;
                    // DB::table('hr_bill')
                    // ->where('bill_date', $att->in_date)
                    // ->where('as_id', $att->as_id)
                    // ->delete();
                    // DB::table('hr_bill')
                    // ->where('bill_date', $att->in_date)
                    // ->where('as_id', $att->as_id)
                    // ->update([
                    //     'bill_type' => 2,
                    //     'amount' => 70
                    // ]);
                }
            }

        }
        
        //return ($data);
        if(count($insert) > 0){
            $chunk = collect($insert)->chunk(200);
            foreach ($chunk as $key => $n) {        
                DB::table('hr_bill')->insertOrIgnore(collect($n)->toArray());
            }
        }
        return 'success';
        // dd($data);

        for ($i=14; $i <= 30; $i++) { 
            $getBill = DB::table('hr_bill')
            ->select('b.as_id as bas_id', 'hr_bill.as_id', DB::raw("CONCAT(hr_bill.bill_date,hr_bill.as_id) AS asdate"), 'hr_bill.bill_date', 'hr_bill.bill_type')
            ->where('hr_bill.bill_date', date('Y-m-d', strtotime($date.$i)))
            ->join('hr_as_basic_info AS b', 'hr_bill.as_id', 'b.as_id')
            ->whereIn('b.as_unit_id', [1,4,5])
            ->where('hr_bill.bill_type', 4)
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
    public function aqlBillCheck()
    {
        $date = '2021-11-';
        $data = [];
        $insert = [];
        $getBill = DB::table('hr_bill')
            ->select(DB::raw("CONCAT(bill_date,as_id) AS asdate"), 'bill_date', 'bill_type')
            ->whereBetween('bill_date', ['2021-11-11', '2021-11-30'])
            ->where('bill_type', 1)
            ->get()
            ->keyBy('asdate')
            ->toArray();
        for ($i=11; $i <= 30; $i++) { 
            $day = date('Y-m-d', strtotime($date.$i));
            $addEndDate = date('Y-m-d', strtotime("+1 day", strtotime($day)));
            $getatt = DB::table('hr_attendance_aql AS m')
            ->select(DB::raw("CONCAT(m.in_date, m.as_id) AS asdate"), 'm.in_date', 'm.in_time', 'm.out_time', 'm.as_id', 'b.as_location')
            ->join('hr_as_basic_info AS b', function($q){
                $q->on('b.as_id', 'm.as_id');
            })
            ->join('hr_shift AS s', function($q){
                $q->on('s.hr_shift_code', 'm.hr_shift_code');
            })
            ->where('m.in_date', $day)
            //->where('m.out_time', '<', $addEndDate.' 00:59:59')
            ->where('m.out_time', '>', $day.' 21:59:59')
            ->where('m.out_time', '<', $day.' 23:59:59')
            //->where('m.in_time', '>', $day.' 11:00:00')
            ->where('s.hr_shift_night_flag', 0)
            ->whereIn('b.as_location', [9])
            //->whereNotIn('b.as_location', [12,13])
            ->where('b.as_subsection_id', '!=', 108)
            ->whereIn('s.hr_shift_code', ['THREEDS']) // THREEDETHREEDE // THREEDA THREEDS
            ->get()
            ->keyBy('asdate')
            ->toArray();
            //return $getatt;
            foreach ($getatt as $att) {
                if(!isset($getBill[$att->in_date.$att->as_id]) || (isset($getBill[$att->in_date.$att->as_id]) && $getBill[$att->in_date.$att->as_id]->bill_type != 1)){

                    $data[] = $att;
                    $insert[] = [
                        'as_id' => $att->as_id,
                        'bill_date' => $att->in_date,
                        'bill_type' => 1,
                        'amount' => 15,
                        'pay_status' => 0
                    ];
                
                }
                elseif(isset($getBill[$att->in_date.$att->as_id]) && $getBill[$att->in_date.$att->as_id]->bill_type == 1){
                    // $data[] = $att;
                    // DB::table('hr_bill')
                    // ->where('bill_date', $att->in_date)
                    // ->where('as_id', $att->as_id)
                    // ->delete();
                    
                }
            }

        }
        
        //return ($data);
        if(count($insert) > 0){
            $chunk = collect($insert)->chunk(200);
            foreach ($chunk as $key => $n) {        
                DB::table('hr_bill')->insertOrIgnore(collect($n)->toArray());
            }
        }
        return 'success';
        // dd($data);

        for ($i=14; $i <= 30; $i++) { 
            $getBill = DB::table('hr_bill')
            ->select('b.as_id as bas_id', 'hr_bill.as_id', DB::raw("CONCAT(hr_bill.bill_date,hr_bill.as_id) AS asdate"), 'hr_bill.bill_date', 'hr_bill.bill_type')
            ->where('hr_bill.bill_date', date('Y-m-d', strtotime($date.$i)))
            ->join('hr_as_basic_info AS b', 'hr_bill.as_id', 'b.as_id')
            ->whereIn('b.as_unit_id', [1,4,5])
            ->where('hr_bill.bill_type', 4)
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
    public function ceilBill(){
        $date = '2021-11-';
        $data = [];
        $insert = [];
        $getBill = DB::table('hr_bill')
            ->select(DB::raw("CONCAT(bill_date,as_id) AS asdate"), 'bill_date', 'bill_type')
            ->whereBetween('bill_date', ['2021-11-01', '2021-11-30'])
            ->where('bill_type', 1)
            ->get()
            ->keyBy('asdate')
            ->toArray();
        for ($i=01; $i <= 30; $i++) { 
            $day = date('Y-m-d', strtotime($date.$i));
            $addEndDate = date('Y-m-d', strtotime("+1 day", strtotime($day)));
            $getatt = DB::table('hr_attendance_ceil AS m')
            ->select(DB::raw("CONCAT(m.in_date, m.as_id) AS asdate"), 'm.in_date', 'm.in_time', 'm.out_time', 'm.as_id', 'b.as_location')
            ->join('hr_as_basic_info AS b', function($q){
                $q->on('b.as_id', 'm.as_id');
            })
            ->join('hr_shift AS s', function($q){
                $q->on('s.hr_shift_code', 'm.hr_shift_code');
            })
            ->where('m.in_date', $day)
            //->where('m.out_time', '>', $addEndDate.' 04:44:59')
            ->where('m.out_time', '>', $day.' 22:59:59')
            //->where('m.out_time', '<', $day.' 22:59:59')
            //->where('in_time', '<', $day.' 11:00:00')
            ->where('s.hr_shift_night_flag', 0)
            ->where('b.as_location', 7)
            //->whereNotIn('b.as_location', [12,13])
            ->where('m.remarks', '!=', 'DSI')
            ->where('b.as_subsection_id', '!=', 108)
            ->whereNotIn('b.as_department_id', [53,64])
            // ->whereIn('b.as_designation_id', [436, 432, 225, 354])
            ->where('s.hr_shift_code', 'C1')  // TWODETWODE C1
            ->get()
            ->keyBy('asdate')
            ->toArray();
            //return $getatt;
            foreach ($getatt as $att) {
                if(!isset($getBill[$att->in_date.$att->as_id]) || (isset($getBill[$att->in_date.$att->as_id]) && $getBill[$att->in_date.$att->as_id]->bill_type != 1)){

                    $data[] = $att;
                    $insert[] = [
                        'as_id' => $att->as_id,
                        'bill_date' => $att->in_date,
                        'bill_type' => 1,
                        'amount' => 30,
                        'pay_status' => 0
                    ];
                
                }
                elseif(isset($getBill[$att->in_date.$att->as_id]) && $getBill[$att->in_date.$att->as_id]->bill_type == 1){
                    //$data[] = $getBill[$att->in_date.$att->as_id];
                    // DB::table('hr_bill')
                    // ->where('bill_date', $att->in_date)
                    // ->where('as_id', $att->as_id)
                    // ->delete();
                    // DB::table('hr_bill')
                    // ->where('bill_date', $att->in_date)
                    // ->where('as_id', $att->as_id)
                    // ->update([
                    //     'bill_type' => 2,
                    //     'amount' => 70
                    // ]);
                }
            }

        }
        //return ($data);
        if(count($insert) > 0){
            $chunk = collect($insert)->chunk(100);
            foreach ($chunk as $key => $n) {        
                DB::table('hr_bill')->insertOrIgnore(collect($n)->toArray());
            }
        }
        return 'success';
    }
    public function tiffinBillCheck()
    {
        $date = '2021-12-';
        $data = [];
        for ($i=1; $i <= 15; $i++) { 
            $getBill = DB::table('hr_bill')
            ->select('hr_bill.id', 'hr_bill.as_id', 'hr_bill.bill_type', 'hr_bill.bill_date', 'b.as_unit_id')
            ->where('bill_date', date('Y-m-d', strtotime($date.$i)))
            ->join('hr_as_basic_info AS b', 'hr_bill.as_id', 'b.as_id')
            ->whereIn('b.as_unit_id', [1,4,5])
            ->where('bill_type', 1)
            ->get()
            ->toArray();
            
            $getatt = DB::table('hr_attendance_mbm')
            ->select(DB::raw("CONCAT(in_date,as_id) AS asdate"), 'in_date', 'in_time', 'out_time', 'remarks')
            ->where('in_date', date('Y-m-d', strtotime($date.$i)))
            //->where('hr_shift_code', 'HH3')
            ->get()
            ->keyBy('asdate')
            ->toArray();
            
            foreach ($getBill as $value) {
                if(isset($getatt[$value->bill_date.$value->as_id])){
                    //$data[] = $value;
                    $attendance = $getatt[$value->bill_date.$value->as_id];
                    if($attendance->out_time == '' || $attendance->out_time == null || $attendance->remarks == 'DSI'){
                        DB::table('hr_bill')->where('id', $value->id)->delete();
                        $data[] = $value;
                    }
                    // $outPunch = $attendance->out_time;
                    // $eligibleTime = $attendance->in_date.' 20:45:00';
                    // if(strtotime($outPunch) < strtotime($eligibleTime)){
                    //     //$data[] = $attendance;
                    //     $data[] = DB::table('hr_bill')->where('id', $value->id)->delete();
                    // }
                    
                    // $inPunch = $attendance->in_time;
                    // $eligibleInTime = $attendance->in_date.' 11:00:00';
                    // if(strtotime($inPunch) > strtotime($eligibleInTime)){
                    //     $data[] = $attendance;
                    //     //$data[] = DB::table('hr_bill')->where('id', $value->id)->delete();
                    // }
                    
                    
                }
                else{
                    $data[] = $value;
                    //DB::table('hr_bill')->where('id', $value->id)->delete();
                }
            }
        }
        
        return ($data);
    }
    public function workFromHomeBill()
    {
        // $data = [];
        // $outsideCheck= DB::table('hr_outside')
        //     ->select('hr_as_basic_info.as_id', 'hr_outside.start_date', 'hr_outside.end_date', 'hr_as_basic_info.as_unit_id')
        //     ->where('start_date','>','2021-04-13')
        //     ->where('requested_location','WFHOME')
        //     ->join('hr_as_basic_info', 'hr_outside.as_id', 'hr_as_basic_info.associate_id')
        //     ->get();
        // foreach($outsideCheck as $outside){
        //     $tableName = get_att_table($outside->as_unit_id);
        //     $data[] = DB::table($tableName)
        //     ->where('as_id', $outside->as_id)
        //     ->whereNotNull('in_unit')
        //     ->whereBetween('in_date', [$outside->start_date, $outside->end_date])
        //     ->get();
        // }
        // return ($data);
        $data = [];
        $check = [];
        $outsideCheck= DB::table('hr_outside')
            ->select('hr_as_basic_info.as_id', 'hr_outside.start_date', 'hr_outside.end_date')
            ->where('start_date','>','2021-05-01')
            //->where('status',1)
            ->where('requested_location','WFHOME')
            ->join('hr_as_basic_info', 'hr_outside.as_id', 'hr_as_basic_info.associate_id')
            ->get();
        foreach($outsideCheck as $outside){
            $data = DB::table('hr_bill')
            ->where('as_id', $outside->as_id)
            ->whereBetween('bill_date', [$outside->start_date, $outside->end_date])
            ->get();
            
            foreach($data as $v){
                $check[] = DB::table('hr_bill')
                ->where('id', $v->id)
                ->delete();
            }
        }
        return ($check);
    }
    public function hoLocationbillEntry()
    {
        $data = [];
        $date = '2021-04-14';
        $getEmployee = DB::table('hr_as_basic_info AS b')
        ->select('b.as_id', 'b.as_unit_id', 'b.as_name')
        ->whereIn('b.as_unit_id', [2])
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
    public function billSummaryReport()
    {
        $getEmployee = DB::table('hr_as_basic_info AS b')
        ->whereIn('b.as_unit_id', auth()->user()->unit_permissions())
        ->whereIn('b.as_location', auth()->user()->location_permissions())
        ->where('b.as_status', 1)
        ->get()
        ->keyBy('as_id');

        $empId = collect($getEmployee)->pluck('as_id');

        $getBill = DB::table('hr_bill_extra')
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
    public function billRemove()
    {
        // $data = DB::table("hr_bill AS t")
        // ->select('t.*', 'b.as_designation_id', 'b.as_location', 'b.as_subsection_id', 'b.as_department_id', 'b.as_unit_id')
        // ->leftJoin('hr_as_basic_info AS b', function($q){
        //     $q->on('b.as_id', 't.as_id');
        // })
        // //->where('t.bill_date', '2021-04-13')
        // //->whereNotIn('b.as_department_id', [67])
        // ->whereIn('b.as_unit_id', [1,4,5])
        // //->whereIn('b.as_location', [11])
        // ->where('t.bill_type', 4)
        // ->delete();

        // return ($data);
        $getBill = DB::table("hr_bill AS t")
        ->select('t.*', 'b.as_designation_id', 'b.as_location', 'b.as_subsection_id', 'b.as_department_id', 'b.as_unit_id', 'b.associate_id')
        ->leftJoin('hr_as_basic_info AS b', function($q){
            $q->on('b.as_id', 't.as_id');
        })
        //->whereIn('b.associate_id', ['10L000398A','10M000397A','15H000395A','17L090029M','18K000392A','21A090031M','19J000390A','18L000391A','18K000393A','21A090030M'])
        ->whereIn('t.bill_type', [1,2])
        ->whereIn('b.as_unit_id', [1,4,5])
        //->where('b.as_subsection_id', 108)
        //->whereIn('b.as_location', [7])
        //->whereIn('b.as_location', [12,13])
        ->where('t.bill_date', '>=', '2021-12-01')
        ->where('t.bill_date', '<=', '2021-12-31')
        //->where('t.created_at', '>', '2021-06-02 15:00:00')
        //->whereIn('b.as_subsection_id', [185,108])
        //->whereIn('b.as_designation_id', [408,397,218,229,204,211,356,470,407,221,293,375,449,196,454,402,463])
        //->whereIn('b.as_department_id', [53,56]) //mbm
        //->whereIn('b.as_department_id', [53,64])// ceil
        ->delete();
        return ($getBill);

    }
    public function billUpdate()
    {
        
        $getBill = DB::table("hr_bill AS t")
        ->select('t.*', 'b.as_designation_id', 'b.as_location', 'b.as_subsection_id', 'b.as_department_id', 'b.as_section_id', 'b.as_ot')
        ->leftJoin('hr_as_basic_info AS b', function($q){
            $q->on('b.as_id', 't.as_id');
        })
        ->where('t.bill_type', 1)
        ->whereBetween('t.bill_date', ['2021-11-01', '2021-11-31'])
        ->whereIn('b.as_unit_id', [2])
        //->where('b.as_ot', 1)
        ->whereIn('b.as_section_id', [127,171])
        ->whereIn('b.as_designation_id', [255,256, 271, 272, 302, 315, 355, 371])
        //->whereIn('b.as_section_id', [124,170])
        //->whereIn('b.as_designation_id', [225,354, 432, 436])
        //->where('t.pay_status', 1)
        //->groupBy('as_id', true);
        ->whereIn('b.as_location', [7])
        ->where('t.amount', 30)
        //->get();
        ->update(['amount' => 40]);
        return ($getBill);

    }
    public function employeeCheck()
    {
        $location = location_by_id();
        $department = department_by_id();
        $designation = designation_by_id();
        
        $getEmployee = DB::table('hr_as_basic_info AS b')
        ->select('b.as_oracle_code', 'b.associate_id', 'ben.hr_bn_associate_name', 'b.as_status', 'b.as_name')
        ->leftJoin('hr_employee_bengali AS ben', 'b.associate_id', 'ben.hr_bn_associate_id')
        ->whereIn('b.as_unit_id', [2])
        ->whereNull('ben.hr_bn_associate_name')
        ->whereIn('b.as_status', [1])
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
        
        $getEmployee = DB::table('hr_as_basic_info AS b')
        //->select('b.as_oracle_code', 'b.associate_id', 'ben.hr_bn_associate_name', 'b.as_status', 'b.as_name')
        ->leftJoin('hr_employee_bengali AS ben', 'b.associate_id', 'ben.hr_bn_associate_id')
        ->whereIn('b.as_unit_id', [1,4,5])
        //->whereNull('ben.hr_bn_associate_name')
        ->whereIn('b.as_status', [1])
        ->where('as_location', 12)
        ->where('as_shift_id', '!=', 'Day Head Office')
        ->get();
        $d = [];
        foreach ($getEmployee as $emp) {
            $d[] = array(
                'Associate Id' => $emp->associate_id,
                'Oracle Id' => $emp->as_oracle_code,
                'Location' => $location[$emp->as_location]['hr_location_name'],
                'Shift' => $emp->as_shift_id,
                'Name' => $emp->as_name,
                'Department' => $department[$emp->as_department_id]['hr_department_name'],
                'Designation' => $designation[$emp->as_designation_id]['hr_designation_name'],
                'Status' =>  $emp->as_status == 1?'Active':'Maternity'
                
            );
        }
        return (new FastExcel(collect($d)))->download('Employee info HO missing.xlsx');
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
        $getEmployee = DB::table('hr_as_basic_info')->where('associate_id', '21C700686P')->first();
        $firstDateMonth = '2021-04-01';
        $lastDateMonth = '2021-04-30';
        $month = '04';
        $year = 2021;
        $yearMonth = $year.'-'.$month;
        $empdoj = $getEmployee->as_doj;
        $empdojMonth = date('Y-m', strtotime($getEmployee->as_doj));
        $empdojDay = date('d', strtotime($getEmployee->as_doj));
        $tableName = get_att_table($getEmployee->as_unit_id);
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
                $data[] = $checkAtt; 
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
            return $RosterHolidayCount;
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
                    DB::table('hr_attendance_cew')
                    ->where('id', $dat->id)
                    ->delete();
                }
            }
            //}
        }
        // }
        return $data;
        
        $getEmployee = DB::table('hr_as_basic_info')
        ->whereIn('as_unit_id', [2])
        ->where('as_status', 1)
        ->where('shift_roaster_status', 0)
        ->select('associate_id', 'as_id', 'as_unit_id')
        ->get();

        $data = [];
        $roasterData = YearlyHolyDay::
        whereIn('hr_yhp_unit', [2])
        ->where('hr_yhp_dates_of_holidays','>=', '2021-04-01')
        ->where('hr_yhp_dates_of_holidays','<=', '2021-04-31')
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
                ->where('remarks', 'Holiday')
                ->first();
                
                
                if($fd != null){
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
        //->where('b.as_doj', '>', '2021-02-21')
        ->where('b.as_ot', 1)
        ->where('m.ot_hour', 0)
        ->get();
        $d = [];
        foreach ($getEmployee as $att) {
            $d[] = array(
                'Associate Id' => $att->associate_id,
                'Name' => $att->as_name,
                'DOJ' => $att->as_doj,
                'Date' => $att->in_date,
                'Department' => $department[$att->as_department_id]['hr_department_name']??'',
                'Section' => $section[$att->as_section_id]['hr_section_name']??''
            );
            
        }

        return (new FastExcel(collect($d)))->download('general 23,09.xlsx');
        return $getEmployee;
        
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
        $check = DB::table('holiday_roaster AS a')
        ->select('a.as_id', 'b.associate_id', 'b.as_name', 'b.as_section_id', 'b.as_department_id', DB::raw('COUNT(*) AS count'))
        // ->select('as_id', DB::raw('COUNT(*) AS count'))
        ->whereIn('a.date', ['2021-03-29', '2021-03-30'])
        ->where('a.comment', 'Shab-e-Barat')
        ->leftJoin('hr_as_basic_info AS b', function($q){
            $q->on('b.associate_id', 'a.as_id');
        })
        ->groupBy('as_id')
        ->get();

        $d = [];
        foreach ($check as $att) {
            if($att->count == 2){
                $d[] = array(
                    'Associate Id' => $att->associate_id,
                    'Name' => $att->as_name,
                    'Department' => $department[$att->as_department_id]['hr_department_name']??'',
                    'Section' => $section[$att->as_section_id]['hr_section_name']??''
                );
            }
        }

        return (new FastExcel(collect($d)))->download('two days holiday(29,30).xlsx');
        return ($check);
    }
    
    public function addRocket(){
        
            
        
        $data = [];
        $emp = DB::table('hr_as_basic_info as b')
                ->select('b.as_id','b.associate_id','ben.ben_current_salary','b.as_oracle_code', 'ben.bank_no')
                ->leftJoin('hr_benefits as ben','b.associate_id','ben.ben_as_id')
                ->whereIn('b.as_unit_id', [2])
                ->where('b.as_location', 7)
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
                        'bank_no' => $d['Account']
                      ]);
                  
                $queue = (new ProcessUnitWiseSalary('hr_attendance_ceil', '11', 2021, $emp[$key]->as_id, 30))
                    ->onQueue('salarygenerate')
                    ->delay(Carbon::now()->addSeconds(2));
                    dispatch($queue);
            }else{
                // $dp[] = $key;
                $dp[] = array(
                    'Associate Id' => $key
                );
            }
        }
        //return $dp;
        return (new FastExcel(collect($dp)))->download('Rocket account issue.xlsx');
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
            '16K101440N' => 21715,
            '16D101397N' => 10215,
            '15J075019L' => 18500,
            '15J075024L' => 12786,
            '16E075022L' => 12429,
            '16K065037K' => 12786,
            '17L000121A' => 8858,
            '18K000107A' => 7786,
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
            ->whereIn('in_date',['2021-11-28'])
            ->where('remarks', '!=', 'DSI')
            ->whereNotNull('in_time')
            ->whereNotNull('out_time')
            ->get();
    
        foreach ($data as $key => $v) 
        {
            if($v->in_time && $v->out_time){
                $queue = (new ProcessAttendanceOuttime($tb, $v->id, 8))
                        ->delay(Carbon::now()->addSeconds(2));
                        dispatch($queue);
            } 
        }
        return count($data);

    }
    
    public function shiftAssigned()
    {
        $year = 2021;
        $month = '07';
        $getEmployee = DB::table('hr_as_basic_info')
        ->where('as_unit_id', 2)
        ->where('as_location', 7)
        ->where('as_status', 1)
        ->whereIn('as_floor_id', [92, 93, 88, 87, 85, 90, 91, 89, 82])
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
            $shift = 'Ramadan Day Early 6';
            
            if(isset($roster[$emp->associate_id])){
                $update[$emp->associate_id] = DB::table('hr_shift_roaster')
                ->where('shift_roaster_id', $roster[$emp->associate_id]->shift_roaster_id)
                // ->first();
                ->update(['day_19' => $shift]);
            }else{
                $insert[$emp->associate_id] = [
                    'shift_roaster_associate_id' => $emp->associate_id,
                    'shift_roaster_user_id' => $emp->as_id,
                    'shift_roaster_year' => $year,
                    'shift_roaster_month' => $month,
                    'day_19' => $shift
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
    public function holidayRoasterUpload(){
        $data = '2021-08-15';

        $getEmployee = DB::table('hr_as_basic_info')
        ->where('as_unit_id', 8)
        ->where('as_location', 11)
        ->where('as_subsection_id', '!=', 108)
        ->where('as_doj', '<', '2021-08-16')
        ->where('as_status', 1)
        ->get()
        ->keyBy('associate_id');
        //return $getEmployee;
        $a = array();
        foreach($getEmployee as $emp){
            $flag = 0;
                $date = date('Y-m-d', strtotime($data));
                if(date('m', strtotime($date)) == '08'){
                    //$a[] = $date; //$getEmployee[$d['associate_id']];
                    // check att
    
                    $checkAtt = DB::table('hr_attendance_cew')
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
                    $getHoliday = HolidayRoaster::getHolidayYearMonthAsIdDateWise(2021, '08', $emp->associate_id, $date);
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
                            'month' => '08',
                            'as_id' => $emp->associate_id,
                            'date' => $date,
                            'remarks' => 'Holiday',
                            'comment' => 'National Mourning Day',
                            'status' => 1
                        ]);
    
                        // salary process
                        $queue = (new ProcessUnitWiseSalary('hr_attendance_cew', '08', 2021, $emp->as_id, 31))
                                ->onQueue('salarygenerate')
                                ->delay(Carbon::now()->addSeconds(2));
                                dispatch($queue);
                    }
                    
                }
        }
        // foreach($data as $d){
        //     if(isset($getEmployee[$d['associate_id']])){
        //         $emp = $getEmployee[$d['associate_id']];
        //         $flag = 0;
        //         $date = date('Y-m-d', strtotime($d));
        //         if(date('m', strtotime($date)) == '08'){
        //             //$a[] = $date; //$getEmployee[$d['associate_id']];
        //             // check att
    
        //             $checkAtt = DB::table('hr_attendance_cew')
        //             ->where('as_id', $emp->as_id)
        //             ->where('in_date', $date)
        //             ->first();
        //             if($checkAtt != null){
        //                 $flag = 1;
        //                 $a[] = 'att '.$emp->associate_id.' - '.$date;
        //             }
    
        //             // check leave
        //             $getLeave = DB::table('hr_leave')
        //             ->where('leave_ass_id', $emp->associate_id)
        //             ->where('leave_from', '<=', $date)
        //             ->where('leave_to', '>=', $date)
        //             ->where('leave_status',1)
        //             ->first();
        //             if($getLeave != null){
        //                 $a[] = $flag.'leave- '.$emp->associate_id;
        //             }
        //             // check holiday
        //             $getHoliday = HolidayRoaster::getHolidayYearMonthAsIdDateWise(2021, '08', $emp->associate_id, $date);
        //             if($getHoliday != null && $getHoliday->remarks == 'Holiday'){
        //                 $flag = 1;
        //                 $a[] = $flag.'holiday- '.$emp->associate_id;
        //             }else if($getHoliday == null){
        //                 if($emp->shift_roaster_status == 0){
        //                     $getYearlyHoliday = YearlyHolyDay::getCheckUnitDayWiseHoliday($emp->as_unit_id, $date);
                             
        //                     if($getYearlyHoliday != null && $getYearlyHoliday->hr_yhp_open_status == 0){
        //                         $flag = 1;
        //                         $a[] = $flag.'holiday roster- '.$emp->associate_id;
        //                     }
        //                 }
        //             }
                    
        //             // insert holiday roaster
        //             if($flag == 0){
        //                 DB::table('hr_absent')
        //                 ->where('associate_id', $emp->associate_id)
        //                 ->where('date', $date)
        //                 ->delete();
        //                 // salary generate
        //                 DB::table('holiday_roaster')
        //                 ->insert([
        //                     'year' => 2021,
        //                     'month' => '08',
        //                     'as_id' => $emp->associate_id,
        //                     'date' => $date,
        //                     'remarks' => 'Holiday',
        //                     'comment' => 'National Mourning Day',
        //                     'status' => 1
        //                 ]);
    
        //                 // salary process
        //                 $queue = (new ProcessUnitWiseSalary('hr_attendance_cew', '08', 2021, $emp->as_id, 31))
        //                         ->onQueue('salarygenerate')
        //                         ->delay(Carbon::now()->addSeconds(2));
        //                         dispatch($queue);
        //             }
                    
        //         }


        //     }
        // }
        return $a;
    }
    
    public function checkNoData(){
        $getEmployee = DB::table('hr_as_basic_info')
        ->where('as_unit_id', 8)
        ->where('as_status', 1)
        ->where('as_doj','<', '2021-05-18')
        ->where('associate_id', '21A000535A')
        ->get();
        $date = '2021-05-16';
        $a = [];
        foreach($getEmployee as $emp){
            $flag = 1;
            $checkAtt = DB::table('hr_attendance_cew')
            ->where('as_id', $emp->as_id)
            ->where('in_date', $date)
            ->first();
            if($checkAtt){
                $flag = 0;
                return 'att'.$emp->associate_id;
            }
            // 
            $getLeave = DB::table('hr_leave')
            ->where('leave_ass_id', $emp->associate_id)
            ->where('leave_from', '<=', $date)
            ->where('leave_to', '>=', $date)
            ->where('leave_status',1)
            ->first();
            if($getLeave){
                $flag = 0;
                return 'leave'.$emp->associate_id;
            }

            $getHoliday = HolidayRoaster::getHolidayYearMonthAsIdDateWise(2021, '05', $emp->associate_id, $date);
            if($getHoliday){
                return 'holi'.$emp->associate_id;
                $flag = 0;
            }
            
            $absent = DB::table('hr_absent')
                        ->where('associate_id', $emp->associate_id)
                        ->where('date', $date)
                        ->first();
            if($absent){
                return $emp->associate_id;
                $flag = 0;
            }

            if($flag == 0){
                $a[] = $emp->associate_id;
            }
        }

        return $a;
    }
    public function unitTransfer(){
        $getData = [];
        $unit = 1;
        $location = 6;
        $da = [];
        foreach($getData as $key=> $data){
            $associate = $key;
            $line = $data['Line'];
            // get Floor
            $getfloor = '';
            // if($floor != '' && $floor != null){
            //     $getfloor = DB::table('hr_floor')
            //     ->where('hr_floor_unit_id', 1)
            //     ->where('hr_floor_name', $floor)
            //     ->pluck('hr_floor_id')
            //     ->first();
            // }

            // get Line
            $getline = '';
            if($line != '' && $line != null){
                $getline = DB::table('hr_line')
                ->where('hr_line_unit_id', $unit)
                ->where('hr_line_name', $line)
                ->first();
                if($getline != null){
                    $getfloor = $getline->hr_line_floor_id;
                    $getline = $getline->hr_line_id;
                }
            }
            if($getfloor != '' && $getline != ''){
                $d = [
                    'as_unit_id' => $unit,
                    'as_location' => $location,
                    'as_floor_id' => $getfloor,
                    'as_line_id' => $getline
                ];

                DB::table('hr_as_basic_info')
                ->where('associate_id', $associate)
                ->update($d);
            }else{
                $da[] = $key;
            }
            
        }
        return $da;
    }
    
    public function attendanceEmployeeList()
    {
        $getatt = DB::table('hr_attendance_mbm AS a')
            ->leftJoin('hr_shift AS s', 'a.hr_shift_code', 's.hr_shift_code')
            ->where('a.in_date', '2021-06-03')
            ->whereNotNull('a.out_time')
            ->where('a.out_time', '>', '2021-06-04 00:59:59')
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
        
        $getatt = DB::table('hr_attendance_mbm AS a')
            ->leftJoin('hr_as_basic_info AS b', 'a.as_id', 'b.as_id')
            ->leftJoin('hr_shift AS s', 'a.hr_shift_code', 's.hr_shift_code')
            ->whereBetween('a.in_date', ['2021-05-01', '2021-05-11'])
            //->whereNotNull('a.out_time')
            //->where('a.out_time', '>', '2021-06-03 00:59:59')
            ->where('b.as_ot', 1)
            ->where('s.hr_shift_night_flag', 0)
            ->where('b.as_subsection_id', '!=', 108)
            ->where('b.as_department_id','!=', 67 )
            //->where('b.as_section_id', '!=', 124)
            ->get();
        // $getEmployee = DB::table('hr_as_basic_info')
        // ->whereIn('as_unit_id', [1,4,5])
        // ->where('as_status', 1)
        // ->get()
        // ->keyBy('as_id');
        $department = department_by_id();
        $designation = designation_by_id();
        $d = [];
        foreach ($getatt as $att) {
            
            $d[] = array(
                'Associate Id' => $att->associate_id,
                'Oracle Id' => $att->as_oracle_code,
                'Name' => $att->as_name,
                'Designation' => $designation[$att->as_designation_id]['hr_designation_name']??'',
                'Department' => $department[$att->as_department_id]['hr_department_name']??'',
                'Employee Type' => $att->as_emp_type_id==3?'Worker':'Staff',
                'Date' => $att->in_date,
                'In Time' => $att->in_time,
                'Out Time' =>$att->out_time,
                'Shift' => $att->hr_shift_name
                
            );
        }
        return (new FastExcel(collect($d)))->download('Employee.xlsx');
    }
    
    public function lateCountUpdate(){
        $getatt = DB::table('hr_attendance_cew')
            ->where('late_status', 1)
            ->whereBetween('in_date', ['2021-05-01', '2021-05-31'])
            ->where('in_time', 'LIKE', '%04:%')
            ->update([
                'late_status'=> 0
            ]);
        return $getatt;
    }
    public function auditHistory()
    {
        $month = '05';
        $year = '2021';
        $unitId = 1;
        $getEmployee = DB::table("hr_as_basic_info")
        //->where('as_unit_id', $unitId)
        ->get()
        ->keyBy('as_id');

        $getAudit = DB::table('salary_audit_individual')
        //->where('unit_id', $unitId)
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
                'Year' => $year,
                'Month' => $month
            );
        }
        $unitName = $unit[$unitId]['hr_unit_short_name']??'';
        $file = 'Salary Audit History - ('.$year.'-'.$month.')';
        return (new FastExcel(collect($d)))->download($file.'.xlsx');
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
        ->select('m.*', 's.hr_shift_start_time', 's.hr_shift_night_flag', 'sa.ot_status')
        ->whereBetween('m.in_date', [$startDate, $endDate])
        ->where('s.hr_shift_night_flag', 0)
        ->where('m.late_status', 1)
        ->where('sa.ot_status', 1)
        ->get();
        $d = [];
        return $getAtt;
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
        $startDate = '2021-10-16';
        $endDate = '2021-10-31';
        $month = '10';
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
        ->whereNotIn('b.as_subsection_id', [185,108])
        ->get();
        //return $getAtt;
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
    
    public function incentiveBonusAql($value='')
    {
        $getData = [];
        $d = [];
        $ud = [];
        foreach($getData as $data){
            $query = DB::table('hr_as_basic_info')
            ->where('as_unit_id', 3)
            ->where('as_status', 1);
            if(strlen($data['ID']) > 4){
                $query->where('associate_id', 'LIKE', '%'.$data['ID'].'%');
            }else{
                $query->where('as_oracle_code', 'LIKE', '%'.$data['ID'].'%');
            }
            $employee = $query->first();
            
            $date = '2021-07-10';
            $line = 'A04';
            $amount = $data['10-Jul'];
            if($employee != '' && $employee->as_id != '' && $amount != ''){
                $d[] = [
                    'as_id' => $employee->as_id,
                    'date' => date('Y-m-d', strtotime($date)),
                    'amount' => $amount,
                    'line_id' => $line
                ];
            }else{
                $ud[] = $data;
            }
        }
        //return $ud;
        if(count($d) > 0){
            $chunk = collect($d)->chunk(200);
            foreach ($chunk as $key => $n) {        
                DB::table('hr_incentive_bonus')->insertOrIgnore(collect($n)->toArray());
            }
        }
        return ($ud);
        return count($d);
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
            $b = DB::table('hr_monthly_salary')
            ->where('month', $month)
            ->where('year', $year)
            ->where('as_id', $emp->associate_id)
            ->where('emp_status', 1)
            ->get();
            if(count($b) > 0){
                $d[] = $b;
            }
        }

        return $d;
    }
    public function holidayEntry()
    {
        $getEmployee = DB::table('hr_as_basic_info')
        ->whereIn('as_unit_id', [1,4,5])
        ->where('as_department_id', '!=', 67)
        ->where('as_subsection_id', '!=', 108)
        ->where('as_status', 1)
        ->get();
        foreach($getEmployee as $emp){
            if($emp->shift_roaster_status == 0){
                DB::table('holiday_roaster')
                ->where('as_id', $emp->associate_id)
                ->whereIn('date', ['2021-07-24', '2021-07-25', '2021-07-26', '2021-07-27'])
                ->delete();
            }else{
                DB::table('holiday_roaster')
                ->updateOrInsert([
                    'as_id' => $emp->associate_id,
                    'date'  => '2021-07-24'
                ],
                [
                    'year' => '2021',
                    'month' => '07',
                    'remarks' => 'Holiday',
                    'comment' => 'Eid UL Adha Replace Holiday(04-06-2021)',
                    'status' => 1
                ]);

                DB::table('holiday_roaster')
                ->updateOrInsert([
                    'as_id' => $emp->associate_id,
                    'date'  => '2021-07-25'
                ],
                [
                    'year' => '2021',
                    'month' => '07',
                    'remarks' => 'Holiday',
                    'comment' => 'Eid UL Adha Replace Holiday(18-06-2021)',
                    'status' => 1
                ]);

                DB::table('holiday_roaster')
                ->updateOrInsert([
                    'as_id' => $emp->associate_id,
                    'date'  => '2021-07-26'
                ],
                [
                    'year' => '2021',
                    'month' => '07',
                    'remarks' => 'Holiday',
                    'comment' => 'Eid UL Adha Replace Holiday(02-07-2021)',
                    'status' => 1
                ]);

                DB::table('holiday_roaster')
                ->updateOrInsert([
                    'as_id' => $emp->associate_id,
                    'date'  => '2021-07-27'
                ],
                [
                    'year' => '2021',
                    'month' => '07',
                    'remarks' => 'Holiday',
                    'comment' => 'Eid UL Adha Replace Holiday(16-07-2021)',
                    'status' => 1
                ]);
            }
        }
        return 'success';
    }
    public function holidayRosterEntry()
    {
        $getEmployee = DB::table('hr_as_basic_info')
        ->whereIn('as_unit_id', [2])
        ->where('as_location', 7)
        // ->where('as_department_id', '!=', 67)
        // ->where('as_subsection_id', '!=', 108)
        ->where('as_status', 1)
        ->get()
        ->keyBy('associate_id');

        $getData = [];
        $d = [];
        foreach($getData as $key=> $value){
            if(isset($getEmployee[$key])){
                $date = date('Y-m-d', strtotime($value['Leave Date']));
                $comment = $value['Comment'];
                $alt = date('Y-m-d', strtotime($value['Al Date']));
                // return $date.' '.$comment.' '.$alt;
                // check leave
                $l = DB::table('hr_leave')
                ->where('leave_ass_id', $getEmployee[$key]->associate_id)
                ->where('leave_from','<=', $date)
                ->where('leave_to','>=', $date)
                ->first();
                if($l != null){
                    $d[] = $getEmployee[$key]->associate_id;
                    continue;
                }else{
                    // check Attendance
                    DB::table('hr_attendance_ceil')
                    ->where('as_id', $getEmployee[$key]->as_id)
                    ->where('in_date', $date)
                    ->delete();

                    // check absent
                    DB::table('hr_absent')
                    ->where('associate_id', $getEmployee[$key]->associate_id)
                    ->where('date', $date)
                    ->delete();

                    // insert or update holiday
                    DB::table('holiday_roaster')
                        ->updateOrInsert([
                            'as_id' => $getEmployee[$key]->associate_id,
                            'date'  => $date
                        ],
                        [
                            'year' => '2021',
                            'month' => '09',
                            'remarks' => 'Holiday',
                            'comment' => $comment,
                            'reference_date' => $alt,
                            'status' => 1
                        ]);

                    // process salary
                    $queue = (new ProcessUnitWiseSalary('hr_attendance_ceil', '09', 2021, $getEmployee[$key]->as_id, 30))
                        ->onQueue('salarygenerate')
                        ->delay(Carbon::now()->addSeconds(2));
                        dispatch($queue);
                }

                

                // $date = '2021-07-27';
                // $val = $value[4];
                // if($val != ''){
                //     $remarks = date('d-m-Y', strtotime($val));
                //     $msg = 'Eid UL Adha Replace Holiday('.$remarks.')';
                //     DB::table('holiday_roaster')
                //     ->updateOrInsert([
                //         'as_id' => $getEmployee[$key]->associate_id,
                //         'date'  => $date
                //     ],
                //     [
                //         'year' => '2021',
                //         'month' => '09',
                //         'remarks' => 'Holiday',
                //         'comment' => $msg,
                //         'status' => 1
                //     ]);
                // }else{
                //     DB::table('holiday_roaster')
                //     ->updateOrInsert([
                //         'as_id' => $getEmployee[$key]->associate_id,
                //         'date'  => $date
                //     ],
                //     [
                //         'year' => '2021',
                //         'month' => '09',
                //         'remarks' => 'Holiday',
                //         'comment' => null,
                //         'status' => 1
                //     ]);
                // }
                
            }
            
        }
        return $d;
    }
    public function absentListBeforeHoliday()
    {
        $getEmployee = DB::table('hr_as_basic_info')
        ->whereIn('as_unit_id', [2])
        ->where('as_location', 7)
        // ->where('as_department_id', '!=', 67)
        // ->where('as_subsection_id', '!=', 108)
        ->where('as_status', 1)
        ->get()
        ->keyBy('associate_id');

        $getData = [];
        $d = [];
        foreach($getData as $key=> $value){
            if(isset($getEmployee[$key])){
                $date = date('Y-m-d', strtotime('-1 days',strtotime($value['Leave Date'])));
                
                $a = DB::table('hr_absent')
                    ->where('associate_id', $getEmployee[$key]->associate_id)
                    ->where('date', $date)
                    ->first();
                if($a != null){
                    $d[] = [
                        'Name' => $getEmployee[$key]->as_name,
                        'Associate id' => $getEmployee[$key]->associate_id,
                        'Date' => $date
                        ];
                }
               
                
            }
            
        }
        return (new FastExcel(collect($d)))->download('absent.xlsx');
        return $d;
    }
    
    public function designationGradeUpdate()
    {
        
        $getData = [];
        $getDesignation = DB::table('hr_designation')
        ->whereNotIn('hr_designation_name', $getData)
        ->update(['hr_designation_status'=> 0]);
        // ->get();
        dd($getDesignation);
        
        $getData = [];
        $r = [];
        $m = [];
        foreach($getData as $d){
            $getDesignation = DB::table("hr_designation")
            ->where('hr_designation_name', $d['CORRECTED DESIGNATION'])
            ->update(['hr_designation_grade'=>$d['Grade']]);
            // ->first();
            // if($getDesignation != null){
            //     $r[] = $d;
            // }else{
            //     $m[] = $d;
            // }
        }
        return $m;
    }
    
    public function employeeDesignationUpdate()
    {
        
        $getEmployee = DB::table('hr_as_basic_info AS b')
        ->whereIn('b.associate_id', [])
        ->pluck('as_id', 'associate_id');
        // return $getEmployee;
        $getDesignation = [];
        $d = [];
        foreach($getEmployee as $key => $emp){
            $designation = DB::table('hr_designation')
            ->where('hr_designation_name', $getDesignation[$key]['designation'])
            ->pluck('hr_designation_id')
            ->first()??'';
            $d[] = $designation;
            if($designation != ''){
                DB::table('hr_as_basic_info')->where('as_id', $emp)->update(['as_designation_id'=>$designation]);
            }
        }
        return $d;
        
        $getDesignationD = [];
        
        $getEmployee = DB::table('hr_as_basic_info AS b')
        ->select('b.as_id', 'b.associate_id', 'b.as_designation_id', 'd.hr_designation_name')
        ->join('hr_designation AS d', 'b.as_designation_id', 'd.hr_designation_id')
        ->where('d.hr_designation_status', 0)
        ->get();
        //->limit(10)->get();
        //return ($getEmployee);
        $m = [];
        foreach($getEmployee as $emp){
            if(isset($getDesignationD[$emp->hr_designation_name])){
                $designation = DB::table('hr_designation')
                ->where('hr_designation_name', $getDesignationD[$emp->hr_designation_name]['new_des'])
                ->pluck('hr_designation_id')
                ->first()??'';
                if($designation != ''){
                    DB::table('hr_as_basic_info')->where('as_id', $emp->as_id)->update(['as_designation_id'=>$designation]);
                }

            }else{
                $m[] = $emp->as_id;
            }
        }
        return count($m);
        $getData = [];
        $getEmployee = DB::table('hr_as_basic_info')
        ->select('as_id', 'associate_id', 'as_designation_id')
        ->get()
        ->keyBy('associate_id');
        $m =[];
        $dd = [];
        foreach($getData as $d){
            $designation = DB::table('hr_designation')
            ->where('hr_designation_name', $d['CORRECTED DESIGNATION'])
            ->pluck('hr_designation_id')
            ->first()??'';
            if($designation != ''){
                //$dd[] = $designation;
                DB::table('hr_as_basic_info')
                ->where('associate_id', $d['Associate ID'])
                ->update(['as_designation_id'=>$designation]);
            }else{
                $m[] = $d['CORRECTED DESIGNATION'];
            }
        }
        return $m;
    }
    
    public function empAbsentStart()
    {
        $getData = [];
        
        $getAtt = DB::table('hr_attendance_aql AS m')
        ->select('m.*', 'b.associate_id', 'b.as_department_id', 'b.as_section_id', 'b.as_subsection_id', 'b.as_oracle_code', 'b.as_name', 'b.as_designation_id', DB::raw('max(m.in_date) AS max_date'))
        ->join('hr_as_basic_info AS b', 'm.as_id', 'b.as_id')
        ->whereIn('b.associate_id', $getData)
        ->where('m.in_date', '>', '2021-07-31')
        ->orderBy(DB::raw('max(m.in_date)'), 'desc')
        ->groupBy('m.as_id')
        ->get();

        $designation = designation_by_id();
        $department = department_by_id();
        $location = location_by_id();
        $section = section_by_id();
        $subSection = subSection_by_id();

        $d = [];
        $i = 0;
        foreach ($getAtt as $emp) {
            $d[] = array(
                'Sl' => ++$i,
                'Oracle ID' => $emp->as_oracle_code,
                'Associate ID' => $emp->associate_id,
                'Name' => $emp->as_name,
                'Designation' => $designation[$emp->as_designation_id]['hr_designation_name']??'',
                'Department' => $department[$emp->as_department_id]['hr_department_name']??'',
                'Section' => $section[$emp->as_section_id]['hr_section_name'],
                'Sub section' => $subSection[$emp->as_subsection_id]['hr_subsec_name'],
                'Last Present Date' => $emp->max_date
            );
        }
        return (new FastExcel(collect($d)))->download('last present list.xlsx');

    }
    
    public function desUpdateEmp(){
        $getValue = [];
        
        foreach($getValue as $key => $value){
            $designation = DB::table('hr_designation')
                ->where('hr_designation_name', $value['designation'])
                ->pluck('hr_designation_id')
                ->first()??'';
                if($designation != ''){
                    DB::table('hr_as_basic_info')->where('associate_id', $key)->update(['as_designation_id'=>$designation]);
                }
        }
        
        return 'success';
    }
    
    public function benefitCheck($value='')
    {
        $get = DB::table('hr_benefits as ben')
        ->join('hr_as_basic_info as b', 'ben.ben_as_id', 'b.associate_id')
        ->where('b.as_ot', 1)
        ->where('b.as_doj', '>', '2021-07-31')
        //->whereIn('b.as_unit_id', [1,4,5])
        ->where('ben.bank_name', 'dbbl')
        // ->update([
        //         'bank_no' => '',
        //         'bank_name' => ''
        //     ]);
        ->get();
        return $get;
    }
    
    public function attRemove($value='')
    {
        $get = DB::table('hr_attendance_ceil AS m')
        ->join('hr_as_basic_info AS b', 'm.as_id', 'b.as_id')
        ->where('b.as_subsection_id', '!=', 108)
        ->whereIn('m.in_date', ['2021-08-06', '2021-08-13', '2021-08-20', '2021-08-27'])
        ->delete();
        return $get;
    }
    
    public function getEmployee(Request $request)
    {
        
        try {
            $query = Employee::select('as_id', 'as_name', 'as_unit_id', 'as_location', 'as_ot')->where('as_status',1);

            if(count($request->all()) > 0){
                foreach ($request->all() as $key => $value) {
                    $values = explode(',', $value);
                    $query->whereIn($key, $values);
                }
            }
            $getEmployee = $query->get();
            return response()->json([
                    'success' => true,
                    'data' => $getEmployee
                ], 200);
            
        } catch (\Exception $e) {
            $bug = $e->getMessage();
            return response()->json([
                'success' => false,
                'message' => 'Sorry, '.$bug
            ], 400);
        }
    }
    
    public function getExtraGrossList(){
        $getData = DB::table('hr_salary_adjust_master AS m')
        ->select('m.associate_id', 'b.as_status', 'm.month', 'm.year', 'd.date', 'd.amount', 'b.as_unit_id')
        ->join('hr_as_basic_info AS b', 'm.associate_id', 'b.associate_id')
        ->join('hr_salary_adjust_details AS d', 'm.id', 'd.salary_adjust_master_id')
        ->where('m.month', '11')
        ->where('m.year', 2021)
        ->where('b.as_status', 1)
        ->where('d.type', 2)
        ->whereIn('b.as_unit_id', [1,4,5])
        ->get();
        $d = [];
        foreach ($getData as $data) {
            
            $d[] = array(
                'Associate Id' => $data->associate_id,
                'Date' => $data->date,
                'amount' => $data->amount,
                'Status' => $data->as_status,
            );
        }
        return (new FastExcel(collect($d)))->download('extra payment.xlsx');

        return $getData;
    }
    
    public function getExtraGrossAttCheck(){
        $getData = DB::table('hr_salary_adjust_master AS m')
        ->select('m.associate_id', 'b.as_status', 'm.month', 'm.year', 'd.date', 'd.amount', 'b.as_unit_id', 'b.as_id')
        ->join('hr_as_basic_info AS b', 'm.associate_id', 'b.associate_id')
        ->join('hr_salary_adjust_details AS d', 'm.id', 'd.salary_adjust_master_id')
        ->where('m.month', '10')
        ->where('m.year', '2021')
        ->where('d.type', 2)
        ->whereIn('b.as_unit_id', [1,4,5])
        ->get();
        $d = [];
        foreach ($getData as $data) {
            
            // $d[] = array(
            //     'As Id' => $data->as_id,
            //     'Associate Id' => $data->associate_id,
            //     'Date' => $data->date,
            //     'amount' => $data->amount,
            //     'Status' => $data->as_status,
            // );
            $a = DB::table('hr_attendance_mbm')
            ->select('id')
            ->where('as_id', $data->as_id)
            ->where('in_date', $data->date)
            ->first();
            if($a == null) {
                // $d[] = array(
                //     'As Id' => $data->as_id,
                //     'Associate Id' => $data->associate_id,
                //     'Date' => $data->date,
                //     'amount' => $data->amount,
                //     'Status' => $data->as_status,
                // );
                $d[] = $data;
            }
        }
        return $d;
        return (new FastExcel(collect($d)))->download('extra payment issue.xlsx');

        return $getData;
    }
    
    public function extraGrossAmount($value='')
    {
        $getEmployee = DB::table('hr_as_basic_info')
        ->join('hr_benefits', 'hr_as_basic_info.associate_id', 'hr_benefits.ben_as_id')
        ->whereIn('hr_as_basic_info.associate_id', [])
        ->get();
        
        foreach($getEmployee as $emp){
            $oneGross = $emp->ben_current_salary/31;
            $gete = DB::table('hr_salary_adjust_details')
            ->join('hr_salary_adjust_master', 'hr_salary_adjust_details.salary_adjust_master_id', 'hr_salary_adjust_master.id')
            ->where('hr_salary_adjust_master.associate_id', $emp->associate_id)
            ->where('hr_salary_adjust_master.month', '08')
            ->where('hr_salary_adjust_master.year', 2021)
            ->update([
                'amount' => number_format((float)$oneGross, 2, '.', '')
            ]);

            $queue = (new ProcessUnitWiseSalary('hr_attendance_mbm', '08', 2021, $emp->as_id, 31))
                ->onQueue('salarygenerate')
                ->delay(Carbon::now()->addSeconds(2));
                dispatch($queue);

        }

        return 'success';
    }
    
    public function specialOTCheck()
    {
        $getAtt = DB::table('hr_att_special')
        ->select('hr_as_basic_info.associate_id')
        ->join('hr_as_basic_info', 'hr_att_special.as_id', 'hr_as_basic_info.as_id')
        ->where('hr_as_basic_info.as_department_id', '!=', 67)
        ->where('hr_as_basic_info.as_subsection_id', '!=', 108)
        ->where('hr_att_special.in_date', '>=', '2021-08-01')
        ->where('hr_att_special.in_date', '<=', '2021-08-31')
        ->whereIn('hr_as_basic_info.as_unit_id', [1,4,5])
        ->pluck('associate_id');

        return $getAtt;
    }
    public function specialOTCheckAbsent()
    {
        $getAtt = DB::table('hr_att_special')
        ->select('hr_att_special.*','hr_as_basic_info.associate_id','hr_as_basic_info.as_unit_id','hr_as_basic_info.shift_roaster_status')
        ->join('hr_as_basic_info', 'hr_att_special.as_id', 'hr_as_basic_info.as_id')
        //->where('hr_as_basic_info.as_department_id', '!=', 67)
        // ->where('hr_as_basic_info.as_subsection_id', '!=', 108)
        ->whereIn('hr_att_special.in_date', ['2021-10-01', '2021-10-08', '2021-10-15', '2021-10-22', '2021-10-29'])
        ->where('hr_as_basic_info.as_status', 1)
        ->whereIn('hr_as_basic_info.as_unit_id', [1,4,5])
        ->where('hr_as_basic_info.as_ot', 1)
        ->get();
        $d = [];
        foreach ($getAtt as $key => $value) {
            $dayStatus = EmployeeHelper::employeeDateWiseStatus($value->in_date, $value->associate_id, $value->as_unit_id, $value->shift_roaster_status);

            if($dayStatus == 'OT'){
               $getAtt = DB::table('hr_attendance_mbm')
                ->where('as_id', $value->as_id)
                ->where('in_date', $value->in_date)
                ->first();
                
                if($getAtt == null){
                    $d[] = [
                        'Associate' => $value->associate_id,
                        'date' =>$value->in_date
                    ];
                } 
            }

            
        }
        return (new FastExcel(collect($d)))->download('full ot.xlsx');
        return $d;
    }
    
    public function billExtra($value='')
    {
        $getSalary = DB::table('hr_monthly_salary')
        ->select('hr_as_basic_info.as_id')
        ->join('hr_as_basic_info', 'hr_monthly_salary.as_id', 'hr_as_basic_info.associate_id')
        ->whereIn('hr_monthly_salary.unit_id', [1,4,5])
        ->where('hr_monthly_salary.month', '08')
        ->where('hr_monthly_salary.year', 2021)
        ->where('hr_monthly_salary.emp_status', 1)
        ->pluck('as_id');

        // return $getSalary;
        $get = DB::table('hr_bill AS b')
        //->whereNotIn('b.as_id', $getSalary)
        ->whereBetween('b.bill_date', ['2021-08-01', '2021-08-31'])
        ->where('b.bill_type', 1)
        ->get()->chunk(100);
        return ($get);
        foreach($get as $bill){
            DB::table('hr_bill')->whereIn('id', $bill)->delete();
        }
        return 'success';
    }
    
    public function buyerSalaryProcess($value='')
    {
        $buyerId = 4; //3 = ceil2, 4 = ceil4
        
        $insert = [
            21877,
            22057,
            22058,
            22100,
            22104,
            22152,
            22202,
            22216,
            22218,
            22219,
            22224,
            22233,
            22237,
            22248,
            22165,
            22249
        ];
        $date = '2021-11-01';

        $buyer = DB::table('hr_buyer_template')->where('id', $buyerId)->first();

        $queue = (new ProcessBuyerSalary($buyer, date('m', strtotime($date)), date('Y', strtotime($date)), ($insert)))
        ->onQueue('buyersalary')
        ->delay(Carbon::now()->addSeconds(2));
        dispatch($queue);
    }
    public function otIncreNonOtEmp($value='')
    {
        $getEmployee = DB::table('hr_monthly_salary')
        ->select('as_id', 'month', 'year', 'ot_status', DB::raw("CONCAT_WS('-', year, month) as month_year"))
        ->whereIn('unit_id', [1,4,5])
        ->whereBetween(DB::raw("CONCAT_WS('-', year, month)"), [date('Y-m', strtotime('2020-12-01')), date('Y-m', strtotime('2021-01-01'))])
        ->get()
        ->groupBy('as_id', true);
        $excel = [];
        // dd($getEmployee);
        $data = [];
        foreach ($getEmployee as $key => $value) {
            $otStatus = collect($value)->pluck('ot_status', 'month_year')->toArray();
            // dd(($otStatus));
            if(count(array_unique($otStatus)) > 1) {
                // dd(array_unique($otStatus));
                $data[$key] = $value;
                foreach (array_unique($otStatus) as $k => $v) {
                    if($v == 0){
                        $excel[] = [
                            'associate' => $key,
                            'year month' => date('Y-m', strtotime($k))
                        ];
                    }
                }
            }
        }
        dd($excel);
        return (new FastExcel(collect($excel)))->download('ot-to-nonot.xlsx');
    }
    
    public function getEmployeeListWithService(){
        $request = (object)[];
        $request->emp_type =3;
        $request->as_status =1;
        $data = DB::table('hr_as_basic_info AS b')
            ->select([
                DB::raw('b.as_id AS serial_no'),
                'b.associate_id',
                'b.as_name',
                'e.hr_emp_type_name AS hr_emp_type_name',
                'u.hr_unit_short_name',
                'f.hr_floor_name',
                'l.hr_line_name',
                'lc.hr_location_name',
                'dp.hr_department_name',
                'dg.hr_designation_name',
                'dg.hr_designation_position',
                'dg.hr_designation_grade',
                'b.as_gender',
                'b.as_ot',
                'b.as_doj',
                'b.as_dob',
                'b.as_status',
                'b.as_oracle_code',
                'b.as_rfid_code',
                'b.as_contact',
                'sec.hr_section_name',
                'subsec.hr_subsec_name',
                'b.as_shift_id',
                'ben.ben_current_salary',
                'adv.emp_adv_info_per_vill',
                'adv.emp_adv_info_per_po',
                'adv.emp_adv_info_pres_house_no',
                'adv.emp_adv_info_pres_road',
                'adv.emp_adv_info_pres_po',
                'adv.emp_adv_info_per_dist',
                'adv.emp_adv_info_per_upz',
                'adv.emp_adv_info_spouse',
                'adv.emp_adv_info_nid',
                'adv.emp_adv_info_fathers_name',
                'adv.emp_adv_info_mothers_name',
                'adv.emp_adv_info_religion'
            ])
            ->leftJoin('hr_area AS a', 'a.hr_area_id', '=', 'b.as_area_id')
            ->leftJoin('hr_emp_type AS e', 'e.emp_type_id', '=', 'b.as_emp_type_id')
            ->leftJoin('hr_unit AS u', 'u.hr_unit_id', '=', 'b.as_unit_id')
            ->leftJoin('hr_floor AS f', 'f.hr_floor_id', '=', 'b.as_floor_id')
            ->leftJoin('hr_line AS l', 'l.hr_line_id', '=', 'b.as_line_id')
            ->leftJoin('hr_location AS lc', 'lc.hr_location_id', '=', 'b.as_location')
            ->leftJoin('hr_department AS dp', 'dp.hr_department_id', '=', 'b.as_department_id')
            ->leftJoin('hr_designation AS dg', 'dg.hr_designation_id', '=', 'b.as_designation_id')
            ->leftJoin('hr_section AS sec', 'sec.hr_section_id', '=', 'b.as_section_id')
            ->leftJoin('hr_subsection AS subsec', 'subsec.hr_subsec_id', '=', 'b.as_subsection_id')
            ->leftJoin('hr_benefits AS ben', 'b.associate_id', '=', 'ben.ben_as_id')
            ->leftJoin('hr_as_adv_info AS adv', 'b.associate_id', '=', 'adv.emp_adv_info_as_id')
            ->whereIn('b.as_location', auth()->user()->location_permissions())
            ->where('b.as_status', '=', 1)
            ->where('b.as_emp_type_id', '=', 3)
            ->whereNotIn('as_id', auth()->user()->management_permissions())
            ->whereIn('b.as_unit_id', auth()->user()->unit_permissions())
            ->orderBy('ben.ben_current_salary','DESC')
            ->get();
            
            foreach($data as $d){
                $excel[] = [
                    'Associate ID' => $d->associate_id,
                    'Oracle ID' => $d->as_oracle_code,
                    'status' => '',
                    'Name' => $d->as_name,
                    'Unit' => $d->hr_unit_short_name,
                    'Location' => $d->hr_location_name,
                    'Salary' => $d->ben_current_salary,
                    'Department' => $d->hr_department_name,
                    'Section' => $d->hr_section_name,
                    'Subsection' => $d->hr_subsec_name,
                    'Designation' => $d->hr_designation_name,
                    'DOJ' => $d->as_doj,
                    'Service Length' => Carbon::createFromFormat('Y-m-d', $d->as_doj)->diff(Carbon::now())->format('%y years')
                ];
            }
            
            return (new FastExcel(collect($excel)))->download('Employee List.xlsx');
            
    }
    
    public function lineChangeDefult()
    {
        // $getEmployee = DB::table('hr_as_basic_info')
        // ->whereIn('as_unit_id', [1,4,5])
        // //->where('as_location', 7)
        // // ->where('as_department_id', '!=', 67)
        // // ->where('as_subsection_id', '!=', 108)
        // ->where('as_status', 1)
        // ->get()
        // ->keyBy('associate_id');

        $getData = [];
        $d = [];
        $e=[];
        foreach($getData as $key=> $value){
            
            $query = DB::table('hr_as_basic_info')
            ->whereIn('as_unit_id', [1,4,5]);
            if(strlen($key) > 4){
                $query->where('associate_id', 'LIKE', '%'.$key.'%');
            }else{
                $query->where('as_oracle_code', 'LIKE', '%'.$key.'%');
            }
            $emp = $query->first();
            
            if($emp != null){
                
                // check line and floor
                
                $line = DB::table('hr_line')
                ->where('hr_line_unit_id', $emp->as_unit_id)
                ->where('hr_line_name', $value['Line'])
                ->first();
                if($line == null){
                    $d[] = $key;
                }
                else{
                    DB::table('hr_as_basic_info')
                    ->where('as_id', $emp->as_id)
                    ->update([
                        'as_line_id' => $line->hr_line_id,
                        'as_floor_id' => $line->hr_line_floor_id
                    ]);
                    
                    DB::table('hr_station')
                    ->where('associate_id', $emp->associate_id)
                    ->whereNull('end_date')
                    ->update(['end_date' => '2021-10-03 00:00:00']);
                    
                    DB::table('hr_attendance_mbm')
                    ->where('as_id', $emp->as_id)
                    ->where('in_date','>', '2021-10-03')
                    ->update(['line_id'=>$line->hr_line_id]);
                }
            }else{
                $e[] = $key;
            }
            
        }
        return $d;
    }
    
    public function afterLeftSalaryCheck($value='')
    {
        $yearMonth = '2021-11';
        $yearMonthExp = explode('-', $yearMonth);
        $year = $yearMonthExp[0];
        $month = $yearMonthExp[1];

        $currentYear = '2021';
        $currentMonth = '11';

        $getEmployee = DB::table('hr_as_basic_info')
        ->where(DB::raw('DATE_FORMAT(as_status_date, "%Y-%m")'), $yearMonth)
        ->whereIn('as_status', [2,5])
        ->pluck('as_status', 'associate_id');
        
        // status change
        
        // $getEmployee = DB::table('hr_as_basic_info')
        // ->where('as_status_date','<=', '2021-11-01')
        // ->whereIn('as_status', [2,5])
        // //->whereIn('associate_id', [])
        // ->pluck('associate_id');
        //return $getEmployee;
        // if(count($getEmployee) > 0){
        //     $d = DB::table('hr_monthly_salary')
        //         ->whereIn('as_id', $getEmployee)
        //         ->where('month', '11')
        //         ->where('year', 2021)
        //         //->where('unit_id', 3)
        //         //->where('emp_status', '!=', 1)
        //         ->pluck('as_id');
        //         //->delete();
        //     //return $d;
        // }
        //return 'hi';
        // before end still list
        // $getSalary = DB::table('hr_monthly_salary')
        // ->select('id', 'as_id', 'emp_status', 'month', 'year', 'unit_id')
        // ->where('year', $currentYear)
        // ->where('month', '10')
        // ->whereNotIn('emp_status', [1,6])
        // ->pluck('as_id');
        // if(count($getSalary) > 0){
        //     $getSalary = DB::table('hr_monthly_salary')
        //     ->select('id', 'as_id', 'emp_status', 'month', 'year', 'unit_id')
        //     ->where('year', $currentYear)
        //     ->where('month', $currentMonth)
        //     ->whereIn('emp_status', [2,5])
        //     ->whereIn('as_id', $getSalary)
        //     ->get();
            
        //     return $getSalary;
        // }
        // return 'hi';
        
        
        // $getEmployee = DB::table('hr_all_given_benefits')
        // ->select('hr_as_basic_info.associate_id', 'hr_all_given_benefits.benefit_on')
        // ->leftJoin('hr_as_basic_info', 'hr_all_given_benefits.associate_id', 'hr_as_basic_info.associate_id')
        // ->where('hr_all_given_benefits.salary_date', '>', '2021-09-31')
        // ->where('hr_as_basic_info.as_status_date', '<', '2021-10-31')
        // ->whereIn('hr_as_basic_info.as_status', [2,5])
        // ->pluck('benefit_on', 'associate_id');
        //return $getEmployee;
        $empIds = array_keys($getEmployee->toArray());
        //return $getEmployee;
        $getSalary = DB::table('hr_monthly_salary')
        ->select('id', 'as_id', 'emp_status', 'month', 'year', 'unit_id')
        ->where('year', $currentYear)
        ->where('month', $currentMonth)
        ->whereIn('emp_status', [1])
        ->whereIn('as_id', $empIds)
        ->get();
        return $getSalary;
        $d = [];
        foreach($getSalary as $salary){
            $empStatus = $getEmployee[$salary->as_id]??'';

            if($empStatus != ''){
                //$d[] = $salary->as_id;
                DB::table('hr_monthly_salary')
                ->where('id', $salary->id)
                ->update([
                    'emp_status' => $empStatus
                ]);
            }else{
                $d[] = $salary;
            }
            
        }
        return $d;


    }
    public function exlkd($value='')
    {
        $data = [];


         $getEmployee = DB::table('hr_as_basic_info')
        ->select('associate_id', 'as_id')
        ->whereIn('associate_id', array_keys($data))
        //->where('as_status', 1)
        ->get()
        ->keyBy('associate_id')
        ->toArray();
        
        
        $d = [];
        foreach ($data as $key => $value) {
            $emp = $getEmployee[$key]??'';
            //print_r( $value['Date']);exit;
            if($emp != ''){
                $att = DB::table('hr_attendance_mbm')
                ->where('as_id', $emp->as_id)
                ->where('in_date', $value['Date'])
                ->first();
                // $att = DB::table('hr_leave')
                // ->where('leave_ass_id', $key)
                // ->where('leave_from','>=', $value['Date'])
                // ->where('leave_to','<=', $value['Date'])
                // ->first();
                //print_r($att);exit;
                if($att == null){
                    
                    $d[] = $emp->associate_id.'-'.$value['Date'];
                }
                //return $d;
            }else{
                //$d[] = $key;
            }
            
        }
        return $d;

    }
    
    public function designationGradeOnUpdate($value='')
    {
        
        $getData = [];
        
        //$getDesignation = designation_by_id();
        $d = [];
        foreach($getData as $key=>$desg){
            
            $designation = DB::table('hr_designation')
            ->where('hr_designation_id', $key)
            ->first();
            if($designation != null){
                DB::table('hr_designation')
                ->where('hr_designation_id', $key)
                ->update(['grade_id' => $desg['hr_grade_id']]);
            }else{
                $d[] = $key;
            }
        }
        
        return $d;
    } 
    
    public function bonusArea()
    {
        $month = '11';
        $year = '2021';
        // $data = array(
        //     '16F075016L' => array('amount' => '11424'),
        // );
        $ruleId = 7;
        $associateId = [
                '17D065044K',
                '09G000097A',
                '16G101393N',
                '18G101413N',
                '17G101425N',
                '16G101433N',
                '16G101450N',
                '12G000381A',
                '19G000525A'
            ];
        $data = DB::table('hr_bonus_sheet')
            ->select('associate_id', 'net_payable as amount')
            ->where('bonus_rule_id', $ruleId)
            ->whereIn('associate_id', $associateId)
            ->get()
            ->keyBy('associate_id')
            ->toArray();

        $getEmpId = array_keys($data);
        // dd($getEmpId);
        
        // get benefit data
        $getBenefit = DB::table('hr_benefits')
        ->whereIn('ben_as_id', $getEmpId)
        ->select('ben_basic', 'ben_as_id')
        ->get()
        ->keyBy('ben_as_id');

        // store data bonus area
        $insert = [];
        $e = [];
        foreach($data as $key=>$a){
            $currentBasic = $getBenefit[$key]->ben_basic??0;
            $remaining = ((int)$currentBasic - ((int)$a->amount + 10));

            if($remaining > 0){
                $master = SalaryAdjustMaster::firstOrNew([
                    'associate_id' => $key,
                    'month' => $month,
                    'year' => $year
                ]);
                $master->save();
                $insert[] = [
                    'salary_adjust_master_id' => $master->id,
                    'date' => '2021-07-01',
                    'type' => 4,
                    'amount' => number_format((float)$remaining, 2, '.', ''),
                    'comment' => 'Bonus Area'
                ];
            }else{
                $e[$key] = $currentBasic.' '.$a->amount;
            }
        }
        
        //return ($insert);
        if(count($insert) > 0){
            $chunk = collect($insert)->chunk(10);
            foreach ($chunk as $key => $n) {        
                DB::table('hr_salary_adjust_details')->insertOrIgnore(collect($n)->toArray());
            }
        }
        return $e;
        return "success";
        
    }
    
    public function joinDateAbsent()
    {
        $startDate = '2021-10-01';
        $endDate = '2021-10-31';
        $getEmployee = DB::table('hr_as_basic_info')
        //->where(DB::raw('DATE_FORMAT(as_status_date, "%Y-%m")'), $startDate)
        ->whereBetween('as_doj', [$startDate, $endDate])
        ->pluck('as_doj', 'associate_id');
        $d = [];
        
        foreach($getEmployee as $key => $date){
            $a = DB::table('hr_absent')
            ->where('associate_id', $key)
            ->where('date', $date)
            ->first();
            if($a != null){
                $d[] = array(
                    'Associate ID' => $a->associate_id,
                    'Date' => $a->date,
                    'Unit' => $a->hr_unit
                );
            }
        }

        return (new FastExcel(collect($d)))->download('Joining date Absent.xlsx');
        return $d;
    }
    
    public function salaryBankCashStatus($value='')
    {
        $data = DB::table('hr_monthly_salary')
        ->where('month', '09')
        ->where('year', '2021')
        ->where('pay_status', 2)
        ->where('gross', '<', 35000)
        ->get();

        $current = DB::table('hr_monthly_salary')
        ->select('as_id', 'unit_id', 'location_id', 'sub_section_id', 'designation_id')
        ->where('month', '10')
        ->where('year', '2021')
        ->where('pay_status', 3)
        ->where('gross', '<', 35000)
        ->get()
        ->keyBy('as_id')
        ->toArray();

        $department = department_by_id();
        $designation = designation_by_id();
        $location = location_by_id();
        $section = section_by_id();
        $subsection = subSection_by_id();
        $unit = unit_by_id();

        $ge = array();
        foreach ($data as $value) {
            if(isset($current[$value->as_id])){
                $s = $current[$value->as_id];
                $getBenefit = DB::table('hr_benefits')
                ->select('ben_current_salary','ben_cash_amount', 'ben_bank_amount')
                ->where('ben_as_id', $value->as_id)
                ->where('ben_cash_amount','>', 0)
                ->first();
                if($getBenefit != null){
                    $subSection = $subsection[$s->sub_section_id];
                    $ge[] = array(
                        'Associate ID' => $s->as_id,
                        'Gross' => $getBenefit->ben_current_salary,
                        'Bank' => $getBenefit->ben_bank_amount,
                        'Cash' => $getBenefit->ben_cash_amount,
                        'Unit' => $unit[$s->unit_id]['hr_unit_name'],
                        'Location' => $location[$s->location_id]['hr_location_name'],
                        'Designation' => $designation[$s->designation_id]['hr_designation_name'],
                        'Department' => $department[$subSection['hr_subsec_department_id']]['hr_department_name'],
                        'Section' => $section[$subSection['hr_subsec_section_id']]['hr_section_name'],
                        'Sub Section' => $subSection['hr_subsec_name']
                    );
                }
            }
        }
        return (new FastExcel(collect($ge)))->download('Partial Salary.xlsx');
    }
    
    public function bloodGroupUpdate($value='')
    {
        $getData = [];
        
        foreach($getData as $k => $d){
            DB::table('hr_med_info')
            ->where('med_as_id', $k)
            ->update(['med_blood_group'=>$d['Blood Group']]);
        }
        
        return "success";
            
    }
    public function salaryAbsentIssue($value='')
    {
        $startDate = '2021-11-01';
        $endDate = date('Y-m-t', strtotime($startDate));
        $year = date('Y', strtotime($startDate));
        $month = date('m', strtotime($startDate));
        $getSalary = DB::table('hr_monthly_salary AS s')
        ->select('s.as_id', 's.year', 's.month', 'b.as_doj', 'b.as_status_date', 's.present', 's.absent', 's.leave', 's.holiday')
        ->join('hr_as_basic_info AS b', 's.as_id', 'b.associate_id')
        ->where('s.year', $year)
        ->where('s.month', $month)
        ->where('s.absent', '>', 0)
        ->where('s.emp_status', 1)
        //->whereIn('s.unit_id', [1,4,5])
        //->where('b.as_doj', '>=', '2021-09-01')
        ->get()
        ->keyBy('as_id');

        $getAbsent = DB::table('hr_absent')
        ->whereBetween('date', [$startDate, $endDate])
        ->get()
        ->groupBy('associate_id');

        $absenta = [];
        foreach($getSalary as $key=> $salary){
            if(!isset($getAbsent[$key])){
                $absenta[] = $key;
            }
        }
        return $absenta;
    }
    public function absentProcess($value='')
    {
        
        $getEmp = DB::table('hr_as_basic_info')
            ->select('as_id')
            ->where('as_status', 1)
            ->whereIn('as_unit_id', [1,4,5])
            ->pluck('as_id')
            ->toArray();  
        $dates = ['2021-11-19'];
        $tableName = 'hr_attendance_mbm';
        $getYearMonth = [];
        foreach($dates as $date){
            $year = Carbon::parse($date)->format('Y');
            $month = Carbon::parse($date)->format('m');
            $getYearMonth[] = $year.'-'.$month;
            $getData = DB::table($tableName)
            ->select('as_id')
            ->where('in_date', $date)
            ->pluck('as_id')
            ->toArray(); 
            $arrayDiff = array_diff($getEmp, $getData);
            foreach ($arrayDiff as $key => $value) {
                $getEmployee = Employee::where('as_id', $value)->first();
                if($getEmployee != null){
                    $flag = 0;
                    $eligible = 1;
                    $shiftFlag = 0;

                    // check rejoin date for maternity/left employee
                    if($getEmployee->as_status_date != null){
                        $sDate = $getEmployee->as_status_date;
                        $sYear = Carbon::parse($sDate)->format('Y');
                        $sMonth = Carbon::parse($sDate)->format('m');

                        if($sYear == $year && $month == $sMonth){
                            if($date < $sDate){
                                $eligible = 0;
                            }
                        }
                    }
                    if($eligible  == 1){

                        if($date >= $getEmployee->as_doj && $shiftFlag == 0){
                            $getHoliday = HolidayRoaster::getHolidayYearMonthAsIdDateWiseRemarkMulti($year, $month, $getEmployee->associate_id, $date, ['Holiday', 'OT']);
                            if($getHoliday == null && $getEmployee->shift_roaster_status == 0){
                                $getHoliday = YearlyHolyDay::getCheckUnitDayWiseHolidayStatusMulti($getEmployee->as_unit_id, $date, [0, 2]);
                            }
                            
                            if($getHoliday == null){
                                $getLeave = DB::table('hr_leave')
                                ->where('leave_ass_id', $getEmployee->associate_id)
                                ->where('leave_from', '<=', $date)
                                ->where('leave_to', '>=', $date)
                                ->where('leave_status',1)
                                ->first();
                                //
                                $getAbsent = DB::table('hr_absent')
                                ->where('associate_id', $getEmployee->associate_id)
                                ->where('hr_unit', $getEmployee->as_unit_id)
                                ->where('date', $date)
                                ->first();

                                if($getLeave == '' && $getAbsent == ''){
                                    
                                    DB::table('hr_absent')
                                    ->insertOrIgnore([
                                        'associate_id' => $getEmployee->associate_id,
                                        'hr_unit'  => $getEmployee->as_unit_id,
                                        'date'  => $date
                                    ]);
                                    $yearMonth = $year.'-'.$month; 
                                    if($month == date('m')){
                                        $totalDay = date('d');
                                    }else{
                                        $totalDay = Carbon::parse($yearMonth)->daysInMonth;
                                    }
                                    $queue = (new ProcessUnitWiseSalary($tableName, $month, $year, $getEmployee->as_id, $totalDay))
                                                ->onQueue('salarygenerate')
                                                ->delay(Carbon::now()->addSeconds(2));
                                                dispatch($queue);
                                    
                                }
                            }
                        } 
                    }

                }
            }
        }
    }
    
    public function outsidePresentIssue($value='')
    {
        $startDate = '2021-11-01';
        $endDate = date('Y-m-t', strtotime($startDate));
        $year = date('Y', strtotime($startDate));
        $month = date('m', strtotime($startDate));
        $getOutSide = DB::table('hr_outside')
        ->where('start_date', '>=', $startDate)
        // ->where('end_date', '<=', $endDate)
        ->get();
        // dd($getOutSide);
        foreach($getOutSide as $outside){
            $start_date = $outside->start_date;
            $end_date = $outside->end_date;
            $employee = Employee::where('associate_id',$outside->as_id)->first();
            $table = get_att_table($employee->as_unit_id);

            $totalDays  = (date('d', strtotime($end_date))-date('d', strtotime($start_date)));

            if($employee->shift_roaster_status == 1){
                // check holiday roaster employee
                $getHoliday = HolidayRoaster::where('as_id', $employee->associate_id)
                ->where('date','>=', $start_date)
                ->where('date','<=', $end_date)
                ->where('remarks', 'Holiday')
                ->pluck('date','date')->toArray();
            }else{
                // check holiday roaster employee
                $RosterHolidayCount = HolidayRoaster::where('as_id', $employee->associate_id)
                ->where('date','>=', $start_date)
                ->where('date','<=', $end_date)
                ->where('remarks', 'Holiday')
                ->pluck('date','date')->toArray();
                // check General roaster employee
                $RosterGeneralCount = HolidayRoaster::where('as_id', $employee->associate_id)
                ->where('date','>=', $start_date)
                ->where('date','<=', $end_date)
                ->where('remarks', 'General')
                ->pluck('date','date')->toArray();
                 // check holiday shift employee
                
                $shiftHolidayCount = YearlyHolyDay::
                    where('hr_yhp_unit', $employee->as_unit_id)
                    ->where('hr_yhp_dates_of_holidays','>=', $start_date)
                    ->where('hr_yhp_dates_of_holidays','<=', $end_date)
                    ->where('hr_yhp_open_status', 0)
                    ->pluck('hr_yhp_dates_of_holidays','hr_yhp_dates_of_holidays')->toArray();
                
                
                if(count($RosterHolidayCount) > 0 || count($RosterGeneralCount) > 0){
                    $all = array_merge($RosterHolidayCount,$shiftHolidayCount);

                    $getHoliday = array_diff($all, $RosterGeneralCount);
                }else{
                    $getHoliday = $shiftHolidayCount;
                }
            }

            $attendance = DB::table($table)->where('in_date', '>=', $start_date)
                            ->where('in_date','<=', $end_date)
                            ->where('as_id', $employee->as_id)
                            ->pluck('in_date','in_date')->toArray();

            $leave = DB::table('hr_leave')
                      ->where('leave_ass_id', $employee->associate_id)
                      ->where('leave_status',1)
                      ->whereYear('leave_from',date('Y', strtotime($start_date)))
                      ->get();
            $leave_date = [];
            foreach ($leave as $key => $l) {
                $l_date =  $this->generateDateRange(Carbon::parse($l->leave_from),Carbon::parse($l->leave_to));
                $leave_date = array_merge($leave_date, $l_date);
            }

            for($j=0; $j<=$totalDays; $j++) {

                $date = date('Y-m-d', strtotime("+".$j." day", strtotime($start_date)));

                if(!in_array($date, $getHoliday) && !in_array($date, $attendance) && !in_array($date, $leave_date)){
                    $outtime = date('H:i:s',strtotime($employee->shift['hr_shift_end_time'])+($employee->shift['hr_shift_break_time']*60));

                    $attData = array(
                         'as_id' => $employee->as_id,
                         'in_date' => $date,
                         'hr_shift_code' => $employee->shift['hr_shift_code'],
                         'ot_hour' => 0,
                         'late_status' => 0,
                         'remarks'=>'BM',
                         'updated_by' => auth()->user()->associate_id,
                         'updated_at' => NOW()
                    );

                    $attData['in_time'] = $date.' '.$employee->shift['hr_shift_start_time'];
                    $attData['out_time'] = $date.' '.$outtime;
                    
                    $lastPunchId = DB::table($table)
                                     ->insertGetId($attData);

                    $queue = (new ProcessAttendanceOuttime($table, $lastPunchId, $employee->as_unit_id))
                        ->delay(Carbon::now()->addSeconds(2));
                        dispatch($queue);
                }

            }
            
        }
        
    }
    
    private function generateDateRange(Carbon $start_date, Carbon $end_date)
    {
        $dates = [];

        for($date = $start_date->copy(); $date->lte($end_date); $date->addDay()) {
            $dates[] = $date->format('Y-m-d');
        }

        return $dates;
    }
    
    public function outTimeUpdate($value='')
    {
        $data = [];

        $getEmployee = Employee::whereIn('as_unit_id', [1,4,5])->where('as_ot',0)->pluck('as_id', 'associate_id');
        $d = [];
        foreach ($data as $key => $value) {
            $employee = $getEmployee[$key]??'';
            if($employee == ''){
                $d[] = $key;
            }else{
                $date = date('Y-m-d', strtotime($value['date']));
                if($value['out_time'] == 'NULL'){
                    $outTime = NULL;
                }else{    
                    $outTime = date('Y-m-d H:i:s', strtotime($value['out_time']));
                }

                if($date == '2021-11-18'){
                  DB::table('hr_attendance_mbm')
                    ->where('as_id', $employee)
                    ->where('in_date', $date)
                    ->update(['out_time'=>$outTime]);  
                }else{
                    $d[] = $key;
                }
                
                // dd($outTime);
            }
        }
        return ($d);
    }

    public function incrementEntryManual()
    {
        $data = [];
        $insert = [];
        foreach ($data as $key => $value) {
            $d = [
                'associate_id' => $value['Associate'],
                'current_salary' => $value['Salary'],
                'increment_type' => 2,
                'increment_amount' => $value['Amount'],
                'effective_date' => '2021-12-01',
                'prepared_by' => 43,
            ];
            $insert[] = $d;
        }
        // dd($insert);
        if(count($insert) > 0){
            $chunk = collect($insert)->chunk(200);
            foreach ($chunk as $key => $n) {        
                DB::table('hr_increment_approval')->insertOrIgnore(collect($n)->toArray());
            }
        }
        return '';
    }

    public function earnLeaveBalance($value='')
    {
        $data = array(
            '89M100566N' => array('Balance' => '15.652'),
            '91H100545N' => array('Balance' => '15.748'),
            '93C100563N' => array('Balance' => '15.703'),
            '93F101312N' => array('Balance' => '15.325'),
            '94F101708N' => array('Balance' => '15.685'),
            '95G100193N' => array('Balance' => '15.704'),
            '95L101556N' => array('Balance' => '15.447'),
            '96E101245N' => array('Balance' => '15.722'),
            '96E100530N' => array('Balance' => '14.744'),
            '96E100163N' => array('Balance' => '15.391'),
            '96F100309N' => array('Balance' => '15.513'),
            '96G101625N' => array('Balance' => '15.599'),
            '96H101046N' => array('Balance' => '15.195'),
            '96K101310N' => array('Balance' => '15.709'),
            '96L101560N' => array('Balance' => '15.617'),
            '97D101053N' => array('Balance' => '15.637'),
            '97E100463N' => array('Balance' => '15.672'),
            '97H101306N' => array('Balance' => '15.308'),
            '98D101561N' => array('Balance' => '14.625'),
            '98E100167N' => array('Balance' => '15.182'),
            '98G100590N' => array('Balance' => '15.529'),
            '98J100594N' => array('Balance' => '15.704'),
            '99D101003N' => array('Balance' => '15.539'),
            '99E100323N' => array('Balance' => '15.713'),
            '99F100122N' => array('Balance' => '15.645'),
            '99G100314N' => array('Balance' => '13.782'),
            '99G000002A' => array('Balance' => '15.392'),
            '99K100342N' => array('Balance' => '15.093'),
            '99L100351N' => array('Balance' => '14.507'),
            '00B101794N' => array('Balance' => '15.599'),
            '00D101591N' => array('Balance' => '15.518'),
            '00D100179N' => array('Balance' => '15.378'),
            '00D100192N' => array('Balance' => '15.758'),
            '00D100533N' => array('Balance' => '15.609'),
            '00E101558N' => array('Balance' => '14.346'),
            '00F100543N' => array('Balance' => '15.637'),
            '00F100529N' => array('Balance' => '15.743'),
            '00G100121N' => array('Balance' => '12.851'),
            '00G100539N' => array('Balance' => '15.423'),
            '00H100211N' => array('Balance' => '15.670'),
            '01A101044N' => array('Balance' => '15.359'),
            '01A100322N' => array('Balance' => '7.213'),
            '01C100542N' => array('Balance' => '15.421'),
            '01D101784N' => array('Balance' => '15.502'),
            '01E000055A' => array('Balance' => '15.361'),
            '01J101705N' => array('Balance' => '10.557'),
            '02E100511N' => array('Balance' => '15.639'),
            '02F100537N' => array('Balance' => '15.639'),
            '02F100508N' => array('Balance' => '15.743'),
            '02F101593N' => array('Balance' => '15.272'),
            '02G101592N' => array('Balance' => '15.587'),
            '02G101772N' => array('Balance' => '14.358'),
            '02H101637N' => array('Balance' => '15.259'),
            '02H101779N' => array('Balance' => '14.996'),
            '02K101549N' => array('Balance' => '15.511'),
            '02K101793N' => array('Balance' => '15.682'),
            '02K101095N' => array('Balance' => '15.403'),
            '03D500024O' => array('Balance' => '15.828'),
            '03D100125N' => array('Balance' => '15.541'),
            '03D100564N' => array('Balance' => '15.672'),
            '03D100575N' => array('Balance' => '15.206'),
            '03D100349N' => array('Balance' => '15.814'),
            '03E101555N' => array('Balance' => '15.528'),
            '03F100574N' => array('Balance' => '8.441'),
            '03G100503N' => array('Balance' => '15.773'),
            '03M000158A' => array('Balance' => '15.077'),
            '04C100347N' => array('Balance' => '15.859'),
            '04D100183N' => array('Balance' => '15.740'),
            '04E100570N' => array('Balance' => '15.541'),
            '04E101011N' => array('Balance' => '15.550'),
            '04E100956N' => array('Balance' => '15.519'),
            '04E100521N' => array('Balance' => '15.529'),
            '04E101328N' => array('Balance' => '15.467'),
            '04F100953N' => array('Balance' => '15.606'),
            '04F100547N' => array('Balance' => '15.185'),
            '04F101937N' => array('Balance' => '15.565'),
            '04F500004O' => array('Balance' => '13.047'),
            '04G101660N' => array('Balance' => '15.623'),
            '04G101343N' => array('Balance' => '15.077'),
            '04J100597N' => array('Balance' => '15.788'),
            '04K101582N' => array('Balance' => '15.651'),
            '04L101791N' => array('Balance' => '15.325'),
            '05A101346N' => array('Balance' => '15.219'),
            '05A100510N' => array('Balance' => '15.314'),
            '05B000186A' => array('Balance' => '15.704'),
            '05E100600N' => array('Balance' => '15.580'),
            '05E100587N' => array('Balance' => '15.505'),
            '05E101564N' => array('Balance' => '15.187'),
            '05E101839N' => array('Balance' => '15.516'),
            '05G100343N' => array('Balance' => '15.658'),
            '05G500001O' => array('Balance' => '15.557'),
            '05K101569N' => array('Balance' => '14.873'),
            '05L101573N' => array('Balance' => '15.381'),
            '05M101845N' => array('Balance' => '15.651'),
            '06A100999N' => array('Balance' => '14.073'),
            '06B100576N' => array('Balance' => '15.657'),
            '06C100800N' => array('Balance' => '14.279'),
            '06C500109O' => array('Balance' => '15.471'),
            '06C100151N' => array('Balance' => '15.567'),
            '06C100335N' => array('Balance' => '12.641'),
            '06D100512N' => array('Balance' => '15.738'),
            '06D101574N' => array('Balance' => '13.537'),
            '06E100519N' => array('Balance' => '15.532'),
            '06F100338N' => array('Balance' => '15.699'),
            '06F100960N' => array('Balance' => '15.055'),
            '06F100596N' => array('Balance' => '15.430'),
            '06F101714N' => array('Balance' => '15.277'),
            '06G100324N' => array('Balance' => '13.393'),
            '06G000170A' => array('Balance' => '15.629'),
            '06H101366N' => array('Balance' => '15.357'),
            '06H100540N' => array('Balance' => '15.371'),
            '06M000151A' => array('Balance' => '16.048'),
            '07A500002O' => array('Balance' => '15.731'),
            '07B100967N' => array('Balance' => '14.464'),
            '07B100350N' => array('Balance' => '15.774'),
            '07D000152A' => array('Balance' => '15.691'),
            '07E101869N' => array('Balance' => '15.096'),
            '07F101632N' => array('Balance' => '15.315'),
            '08A101065N' => array('Balance' => '13.826'),
            '08A100523N' => array('Balance' => '15.453'),
            '08A101719N' => array('Balance' => '15.592'),
            '08A101341N' => array('Balance' => '15.741'),
            '08A101553N' => array('Balance' => '15.773'),
            '08A101585N' => array('Balance' => '15.080'),
            '08A500095O' => array('Balance' => '15.435'),
            '08B101788N' => array('Balance' => '15.493'),
            '08B100569N' => array('Balance' => '15.587'),
            '08B100527N' => array('Balance' => '15.517'),
            '08B500014O' => array('Balance' => '13.543'),
            '08C500093O' => array('Balance' => '15.539'),
            '08E101354N' => array('Balance' => '15.659'),
            '08E100562N' => array('Balance' => '15.713'),
            '08F500099O' => array('Balance' => '15.350'),
            '08G100185N' => array('Balance' => '14.002'),
            '08H100308N' => array('Balance' => '14.622'),
            '08M100161N' => array('Balance' => '15.604'),
            '08M100194N' => array('Balance' => '15.741'),
            '09B100937N' => array('Balance' => '15.741'),
            '09E100317N' => array('Balance' => '15.555'),
            '09E101900N' => array('Balance' => '15.728'),
            '09F700052P' => array('Balance' => '15.348'),
            '09F100490N' => array('Balance' => '15.652'),
            '09F100551N' => array('Balance' => '15.368'),
            '09G101696N' => array('Balance' => '14.979'),
            '09J100133N' => array('Balance' => '15.662'),
            '09K100586N' => array('Balance' => '15.246'),
            '09K101551N' => array('Balance' => '15.609'),
            '09L101554N' => array('Balance' => '15.057'),
            '09M100842N' => array('Balance' => '15.568'),
            '09M100225N' => array('Balance' => '15.277'),
            '09M100466N' => array('Balance' => '15.427'),
            '09M100971N' => array('Balance' => '15.660'),
            '09M000048A' => array('Balance' => '15.623'),
            '09M101928N' => array('Balance' => '15.431'),
            '09M100420N' => array('Balance' => '13.296'),
            '09M106154N' => array('Balance' => '14.371'),
            '09M100985N' => array('Balance' => '15.677'),
            '09M100897N' => array('Balance' => '15.646'),
            '09M100488N' => array('Balance' => '9.621'),
            '09M100340N' => array('Balance' => '15.651'),
            '09M101063N' => array('Balance' => '15.515'),
            '09M100958N' => array('Balance' => '14.689'),
            '10A101880N' => array('Balance' => '14.121'),
            '10A700002P' => array('Balance' => '14.600'),
            '10A101107N' => array('Balance' => '15.594'),
            '10B500010O' => array('Balance' => '15.763'),
            '10B100896N' => array('Balance' => '15.402'),
            '10B100464N' => array('Balance' => '14.523'),
            '10B100470N' => array('Balance' => '15.577'),
            '10B100093N' => array('Balance' => '15.773'),
            '10B100076N' => array('Balance' => '15.676'),
            '10C000063A' => array('Balance' => '13.066'),
            '10C100560N' => array('Balance' => '15.039'),
            '10C100203N' => array('Balance' => '15.458'),
            '10C100241N' => array('Balance' => '15.803'),
            '10C100458N' => array('Balance' => '14.397'),
            '10C100313N' => array('Balance' => '15.253'),
            '10C100951N' => array('Balance' => '15.401'),
            '10C100428N' => array('Balance' => '15.292'),
            '10E100315N' => array('Balance' => '14.514'),
            '10F700043P' => array('Balance' => '15.129'),
            '10F101876N' => array('Balance' => '15.452'),
            '10F100582N' => array('Balance' => '15.121'),
            '10F065027K' => array('Balance' => '14.560'),
            '10G101369N' => array('Balance' => '15.332'),
            '10G100595N' => array('Balance' => '15.611'),
            '10J100427N' => array('Balance' => '6.274'),
            '10J100907N' => array('Balance' => '15.507'),
            '10J100785N' => array('Balance' => '15.622'),
            '10J000227A' => array('Balance' => '15.489'),
            '10K101907N' => array('Balance' => '15.605'),
            '10L000178A' => array('Balance' => '15.616'),
            '10L000183A' => array('Balance' => '15.432'),
            '10L000182A' => array('Balance' => '14.922'),
            '10M101579N' => array('Balance' => '12.592'),
            '10M101753N' => array('Balance' => '15.332'),
            '10M100481N' => array('Balance' => '15.333'),
            '10M101820N' => array('Balance' => '14.759'),
            '11A100451N' => array('Balance' => '15.379'),
            '11A101836N' => array('Balance' => '15.737'),
            '11A100875N' => array('Balance' => '15.237'),
            '11A106098N' => array('Balance' => '14.074'),
            '11A100890N' => array('Balance' => '13.662'),
            '11A100456N' => array('Balance' => '14.782'),
            '11A100238N' => array('Balance' => '15.561'),
            '11A100306N' => array('Balance' => '15.194'),
            '11B101018N' => array('Balance' => '14.882'),
            '11B101302N' => array('Balance' => '15.303'),
            '11B101895N' => array('Balance' => '15.617'),
            '11B100439N' => array('Balance' => '14.230'),
            '11C100966N' => array('Balance' => '14.647'),
            '11C101834N' => array('Balance' => '15.607'),
            '11C101748N' => array('Balance' => '15.760'),
            '11C100781N' => array('Balance' => '15.361'),
            '11C500054O' => array('Balance' => '15.348'),
            '11D100977N' => array('Balance' => '15.354'),
            '11D100205N' => array('Balance' => '15.184'),
            '11D106072N' => array('Balance' => '13.329'),
            '11D100585N' => array('Balance' => '14.906'),
            '11D100450N' => array('Balance' => '15.556'),
            '11D100676N' => array('Balance' => '15.042'),
            '11E100215N' => array('Balance' => '15.642'),
            '11E100431N' => array('Balance' => '15.403'),
            '11G101833N' => array('Balance' => '14.608'),
            '11G101017N' => array('Balance' => '15.469'),
            '11J106383N' => array('Balance' => '13.318'),
            '11J500019O' => array('Balance' => '15.724'),
            '11J100824N' => array('Balance' => '14.529'),
            '11J100334N' => array('Balance' => '15.559'),
            '11J100911N' => array('Balance' => '15.474'),
            '11J101040N' => array('Balance' => '15.592'),
            '11K100437N' => array('Balance' => '15.715'),
            '11L100978N' => array('Balance' => '15.039'),
            '11L101349N' => array('Balance' => '14.649'),
            '11L700058P' => array('Balance' => '15.531'),
            '11L500078O' => array('Balance' => '15.200'),
            '11L101887N' => array('Balance' => '15.693'),
            '11L100831N' => array('Balance' => '15.204'),
            '11L500058O' => array('Balance' => '15.378'),
            '11L100825N' => array('Balance' => '14.744'),
            '11L101342N' => array('Balance' => '15.587'),
            '11L101825N' => array('Balance' => '15.318'),
            '11M500013O' => array('Balance' => '15.632'),
            '11M101711N' => array('Balance' => '15.044'),
            '11M100419N' => array('Balance' => '13.057'),
            '11M100403N' => array('Balance' => '15.780'),
            '11M100217N' => array('Balance' => '15.392'),
            '11M100230N' => array('Balance' => '15.568'),
            '11M100391N' => array('Balance' => '15.472'),
            '12A100654N' => array('Balance' => '10.113'),
            '12A101630N' => array('Balance' => '15.596'),
            '12A100723N' => array('Balance' => '15.602'),
            '12A100856N' => array('Balance' => '15.640'),
            '12A100696N' => array('Balance' => '15.488'),
            '12A100758N' => array('Balance' => '15.801'),
            '12B101849N' => array('Balance' => '15.675'),
            '12C101840N' => array('Balance' => '15.559'),
            '12C000170A' => array('Balance' => '15.493'),
            '12C100704N' => array('Balance' => '15.347'),
            '12D101804N' => array('Balance' => '15.333'),
            '12D100567N' => array('Balance' => '13.197'),
            '12D700017P' => array('Balance' => '15.405'),
            '12E700042P' => array('Balance' => '15.308'),
            '12E101886N' => array('Balance' => '15.437'),
            '12E100229N' => array('Balance' => '15.207'),
            '12E000232A' => array('Balance' => '15.319'),
            '12E100819N' => array('Balance' => '15.604'),
            '12F101899N' => array('Balance' => '14.538'),
            '12F101644N' => array('Balance' => '15.746'),
            '12F000172A' => array('Balance' => '15.484'),
            '12F100996N' => array('Balance' => '15.403'),
            '12F101570N' => array('Balance' => '15.389'),
            '12F101897N' => array('Balance' => '15.331'),
            '12F100180N' => array('Balance' => '15.323'),
            '12F101005N' => array('Balance' => '15.559'),
            '12F101013N' => array('Balance' => '15.389'),
            '12F102016N' => array('Balance' => '13.683'),
            '12G101812N' => array('Balance' => '14.935'),
            '12G100409N' => array('Balance' => '15.297'),
            '12G100206N' => array('Balance' => '15.778'),
            '12H101352N' => array('Balance' => '15.393'),
            '12H000180A' => array('Balance' => '15.657'),
            '12J101370N' => array('Balance' => '15.272'),
            '12J101658N' => array('Balance' => '9.772'),
            '12J101351N' => array('Balance' => '13.182'),
            '12J101562N' => array('Balance' => '15.268'),
            '12L101006N' => array('Balance' => '15.826'),
            '12L100686N' => array('Balance' => '15.535'),
            '12L101590N' => array('Balance' => '14.293'),
            '12L101043N' => array('Balance' => '15.631'),
            '12L100779N' => array('Balance' => '15.718'),
            '12L100243N' => array('Balance' => '15.615'),
            '12L100352N' => array('Balance' => '15.345'),
            '12L100557N' => array('Balance' => '15.509'),
            '12L100863N' => array('Balance' => '15.554'),
            '12L101283N' => array('Balance' => '14.997'),
            '12L000222A' => array('Balance' => '15.664'),
            '12L100219N' => array('Balance' => '15.534'),
            '12L100344N' => array('Balance' => '15.355'),
            '12L101589N' => array('Balance' => '14.188'),
            '12L100700N' => array('Balance' => '15.680'),
            '12L100417N' => array('Balance' => '15.482'),
            '12L100199N' => array('Balance' => '13.646'),
            '12L100262N' => array('Balance' => '15.381'),
            '12L101037N' => array('Balance' => '15.305'),
            '12L101741N' => array('Balance' => '15.411'),
            '12M100208N' => array('Balance' => '15.141'),
            '12M100702N' => array('Balance' => '15.740'),
            '12M100998N' => array('Balance' => '15.780'),
            '12M100332N' => array('Balance' => '15.701'),
            '12M000167A' => array('Balance' => '15.489'),
            '12M100218N' => array('Balance' => '15.395'),
            '12M100485N' => array('Balance' => '15.550'),
            '13A100945N' => array('Balance' => '15.723'),
            '13A100959N' => array('Balance' => '15.704'),
            '13A100581N' => array('Balance' => '15.019'),
            '13A500011O' => array('Balance' => '15.533'),
            '13A100422N' => array('Balance' => '14.784'),
            '13A100406N' => array('Balance' => '14.374'),
            '13A100214N' => array('Balance' => '15.619'),
            '13A100798N' => array('Balance' => '15.775'),
            '13B100339N' => array('Balance' => '15.433'),
            '13B100862N' => array('Balance' => '14.762'),
            '13B101971N' => array('Balance' => '15.717'),
            '13B100436N' => array('Balance' => '15.427'),
            '13B100847N' => array('Balance' => '15.632'),
            '13B100453N' => array('Balance' => '15.254'),
            '13B100234N' => array('Balance' => '14.800'),
            '13B101353N' => array('Balance' => '15.727'),
            '13C100493N' => array('Balance' => '15.629'),
            '13C100074N' => array('Balance' => '15.383'),
            '13C100770N' => array('Balance' => '14.857'),
            '13C101001N' => array('Balance' => '15.733'),
            '13C000154A' => array('Balance' => '15.577'),
            '13D101296N' => array('Balance' => '15.458'),
            '13D100861N' => array('Balance' => '15.264'),
            '13D100580N' => array('Balance' => '14.332'),
            '13D101563N' => array('Balance' => '15.637'),
            '13D101807N' => array('Balance' => '15.486'),
            '13E101029N' => array('Balance' => '15.196'),
            '13E100927N' => array('Balance' => '15.040'),
            '13F100254N' => array('Balance' => '15.466'),
            '13F101247N' => array('Balance' => '15.702'),
            '13F100923N' => array('Balance' => '15.791'),
            '13F100689N' => array('Balance' => '15.304'),
            '13F100307N' => array('Balance' => '15.644'),
            '13F100558N' => array('Balance' => '15.563'),
            '13G101619N' => array('Balance' => '15.473'),
            '13H101894N' => array('Balance' => '15.168'),
            '13H100099N' => array('Balance' => '15.324'),
            '13H100237N' => array('Balance' => '15.627'),
            '13H100415N' => array('Balance' => '15.204'),
            '13H101751N' => array('Balance' => '15.499'),
            '13H100278N' => array('Balance' => '15.760'),
            '13H101832N' => array('Balance' => '15.556'),
            '13H100075N' => array('Balance' => '15.176'),
            '13H101715N' => array('Balance' => '15.131'),
            '13H100228N' => array('Balance' => '15.372'),
            '13J000185A' => array('Balance' => '15.549'),
            '13K100509N' => array('Balance' => '15.182'),
            '13K101280N' => array('Balance' => '15.708'),
            '13K100987N' => array('Balance' => '15.609'),
            '13L100471N' => array('Balance' => '15.760'),
            '13L101262N' => array('Balance' => '15.763'),
            '13L101264N' => array('Balance' => '10.866'),
            '13L000135A' => array('Balance' => '14.943'),
            '13L100866N' => array('Balance' => '14.897'),
            '13L100434N' => array('Balance' => '15.725'),
            '13L000071A' => array('Balance' => '15.056'),
            '13L000061A' => array('Balance' => '14.901'),
            '13M000050A' => array('Balance' => '15.318'),
            '14A000047A' => array('Balance' => '15.252'),
            '14A100909N' => array('Balance' => '15.342'),
            '14A100906N' => array('Balance' => '15.632'),
            '14A100457N' => array('Balance' => '15.680'),
            '14B000068A' => array('Balance' => '15.056'),
            '14D101682N' => array('Balance' => '15.263'),
            '14H101301N' => array('Balance' => '15.647'),
            '14J700092P' => array('Balance' => '15.252'),
            '14J065022K' => array('Balance' => '15.803'),
            '14K100446N' => array('Balance' => '15.639'),
            '14K100889N' => array('Balance' => '15.659'),
            '14K100435N' => array('Balance' => '13.537'),
            '14K101690N' => array('Balance' => '15.463'),
            '14K100231N' => array('Balance' => '15.676'),
            '14K100891N' => array('Balance' => '15.186'),
            '14K100806N' => array('Balance' => '15.407'),
            '14K000168A' => array('Balance' => '15.269'),
            '14K500253O' => array('Balance' => '15.555'),
            '14K100929N' => array('Balance' => '15.309'),
            '14K100934N' => array('Balance' => '15.700'),
            '14K101909N' => array('Balance' => '15.463'),
            '14L100691N' => array('Balance' => '15.290'),
            '14L700059P' => array('Balance' => '14.786'),
            '14M101642N' => array('Balance' => '13.582'),
            '14M500090O' => array('Balance' => '15.579'),
            '14M100520N' => array('Balance' => '15.121'),
            '14M100455N' => array('Balance' => '15.470'),
            '14M100804N' => array('Balance' => '15.598'),
            '15A100948N' => array('Balance' => '15.301'),
            '15A101806N' => array('Balance' => '15.478'),
            '15A100931N' => array('Balance' => '15.438'),
            '15A100810N' => array('Balance' => '15.712'),
            '15A100197N' => array('Balance' => '14.938'),
            '15A000161A' => array('Balance' => '15.728'),
            '15A100209N' => array('Balance' => '15.182'),
            '15A500016O' => array('Balance' => '15.458'),
            '15A100920N' => array('Balance' => '13.188'),
            '15A101728N' => array('Balance' => '14.890'),
            '15A101045N' => array('Balance' => '15.452'),
            '15A100903N' => array('Balance' => '15.249'),
            '15B100829N' => array('Balance' => '15.411'),
            '15B100389N' => array('Balance' => '15.507'),
            '15B100706N' => array('Balance' => '15.738'),
            '15B500062O' => array('Balance' => '15.341'),
            '15C500069O' => array('Balance' => '15.470'),
            '15C100764N' => array('Balance' => '13.584'),
            '15C000187A' => array('Balance' => '15.558'),
            '15C100387N' => array('Balance' => '15.503'),
            '15C100478N' => array('Balance' => '15.171'),
            '15C000073A' => array('Balance' => '13.499'),
            '15C100763N' => array('Balance' => '14.911'),
            '15C100880N' => array('Balance' => '15.593'),
            '15D100398N' => array('Balance' => '15.112'),
            '15D100913N' => array('Balance' => '15.055'),
            '15D101709N' => array('Balance' => '15.551'),
            '15E101848N' => array('Balance' => '15.328'),
            '15E101667N' => array('Balance' => '15.636'),
            '15E101691N' => array('Balance' => '15.146'),
            '15E100940N' => array('Balance' => '15.134'),
            '15E101680N' => array('Balance' => '15.322'),
            '15E101022N' => array('Balance' => '15.336'),
            '15E500029O' => array('Balance' => '15.134'),
            '15F700039P' => array('Balance' => '15.141'),
            '15F101647N' => array('Balance' => '14.069'),
            '15F100432N' => array('Balance' => '13.537'),
            '15F101128N' => array('Balance' => '14.358'),
            '15F101721N' => array('Balance' => '15.447'),
            '15G101571N' => array('Balance' => '14.925'),
            '15H101568N' => array('Balance' => '15.466'),
            '15J700072P' => array('Balance' => '15.176'),
            '15J100769N' => array('Balance' => '14.119'),
            '15K500048O' => array('Balance' => '14.818'),
            '15K101622N' => array('Balance' => '14.617'),
            '15K101816N' => array('Balance' => '14.770'),
            '15K101819N' => array('Balance' => '15.241'),
            '15K101263N' => array('Balance' => '15.327'),
            '15K101613N' => array('Balance' => '15.109'),
            '15K101567N' => array('Balance' => '15.051'),
            '15K500091O' => array('Balance' => '15.170'),
            '15K700040P' => array('Balance' => '15.210'),
            '15K100316N' => array('Balance' => '14.438'),
            '15K100591N' => array('Balance' => '14.705'),
            '15K000062A' => array('Balance' => '15.556'),
            '15K100553N' => array('Balance' => '14.430'),
            '15K101725N' => array('Balance' => '15.365'),
            '15L500084O' => array('Balance' => '15.179'),
            '15L101334N' => array('Balance' => '14.901'),
            '15L101598N' => array('Balance' => '15.003'),
            '15L101274N' => array('Balance' => '15.363'),
            '15L101868N' => array('Balance' => '14.369'),
            '15L101778N' => array('Balance' => '15.061'),
            '15L101796N' => array('Balance' => '11.973'),
            '15M101712N' => array('Balance' => '15.091'),
            '15M101236N' => array('Balance' => '14.804'),
            '15M700038P' => array('Balance' => '15.028'),
            '15M101770N' => array('Balance' => '14.624'),
            '15M101676N' => array('Balance' => '14.827'),
            '15M000184A' => array('Balance' => '14.439'),
            '15M101904N' => array('Balance' => '15.190'),
            '15M101240N' => array('Balance' => '15.298'),
            '16A100777N' => array('Balance' => '15.732'),
            '16A100651N' => array('Balance' => '15.654'),
            '16A101004N' => array('Balance' => '15.769'),
            '16A500111O' => array('Balance' => '15.531'),
            '16A100805N' => array('Balance' => '15.450'),
            '16B100401N' => array('Balance' => '15.227'),
            '16B100713N' => array('Balance' => '15.673'),
            '16B500106O' => array('Balance' => '15.546'),
            '16B101250N' => array('Balance' => '15.659'),
            '16B100933N' => array('Balance' => '15.456'),
            '16C100910N' => array('Balance' => '15.034'),
            '16C101012N' => array('Balance' => '15.066'),
            '16C065019K' => array('Balance' => '14.953'),
            '16C500036O' => array('Balance' => '15.243'),
            '16C101289N' => array('Balance' => '15.277'),
            '16C100245N' => array('Balance' => '15.303'),
            '16C100395N' => array('Balance' => '15.240'),
            '16D100320N' => array('Balance' => '15.624'),
            '16D100498N' => array('Balance' => '14.313'),
            '16D100767N' => array('Balance' => '13.864'),
            '16D100153N' => array('Balance' => '15.349'),
            '16D100130N' => array('Balance' => '15.132'),
            '16D100263N' => array('Balance' => '15.416'),
            '16D065023K' => array('Balance' => '15.533'),
            '16D101224N' => array('Balance' => '15.578'),
            '16D100299N' => array('Balance' => '15.166'),
            '16D500037O' => array('Balance' => '15.200'),
            '16D100250N' => array('Balance' => '14.137'),
            '16D100986N' => array('Balance' => '15.193'),
            '16D100507N' => array('Balance' => '13.704'),
            '16D100484N' => array('Balance' => '15.513'),
            '16E700069P' => array('Balance' => '15.332'),
            '16E101671N' => array('Balance' => '15.282'),
            '16E500009O' => array('Balance' => '15.113'),
            '16E101776N' => array('Balance' => '15.081'),
            '16E500022O' => array('Balance' => '15.243'),
            '16E700066P' => array('Balance' => '15.127'),
            '16E101621N' => array('Balance' => '15.433'),
            '16E500021O' => array('Balance' => '15.347'),
            '16G100878N' => array('Balance' => '15.129'),
            '16G065032K' => array('Balance' => '15.273'),
            '16G101254N' => array('Balance' => '14.899'),
            '16H100957N' => array('Balance' => '14.893'),
            '16H100864N' => array('Balance' => '14.507'),
            '16H101016N' => array('Balance' => '15.363'),
            '16H500098O' => array('Balance' => '14.989'),
            '16H100390N' => array('Balance' => '14.354'),
            '16J100887N' => array('Balance' => '14.750'),
            '16J500082O' => array('Balance' => '15.176'),
            '16J101248N' => array('Balance' => '14.862'),
            '16J101783N' => array('Balance' => '14.818'),
            '16J101787N' => array('Balance' => '14.946'),
            '16J100200N' => array('Balance' => '14.300'),
            '16J101656N' => array('Balance' => '14.907'),
            '16J101664N' => array('Balance' => '12.709'),
            '16J100095N' => array('Balance' => '14.688'),
            '16K500070O' => array('Balance' => '15.022'),
            '16K100755N' => array('Balance' => '14.194'),
            '16K100482N' => array('Balance' => '12.867'),
            '16K101626N' => array('Balance' => '14.817'),
            '16K101618N' => array('Balance' => '11.087'),
            '16K100426N' => array('Balance' => '14.535'),
            '16K100448N' => array('Balance' => '11.724'),
            '16K100886N' => array('Balance' => '14.777'),
            '16K101624N' => array('Balance' => '14.026'),
            '16K101810N' => array('Balance' => '14.980'),
            '16K000189A' => array('Balance' => '14.823'),
            '16K101623N' => array('Balance' => '14.980'),
            '16K101336N' => array('Balance' => '14.587'),
            '16L100716N' => array('Balance' => '14.831'),
            '16L100384N' => array('Balance' => '15.000'),
            '16L101673N' => array('Balance' => '14.650'),
            '16L100240N' => array('Balance' => '14.722'),
            '16L100396N' => array('Balance' => '14.626'),
            '16M106540N' => array('Balance' => '13.104'),
            '16M101601N' => array('Balance' => '14.978'),
            '16M100088N' => array('Balance' => '14.413'),
            '16M100253N' => array('Balance' => '13.623'),
            '16M101617N' => array('Balance' => '14.742'),
            '16M100708N' => array('Balance' => '14.292'),
            '16M101020N' => array('Balance' => '14.722'),
            '16M100392N' => array('Balance' => '14.926'),
            '16M100710N' => array('Balance' => '14.654'),
            '16M000181A' => array('Balance' => '14.639'),
            '17A100310N' => array('Balance' => '16.004'),
            '17A100859N' => array('Balance' => '15.853'),
            '17A500066O' => array('Balance' => '15.660'),
            '17A101007N' => array('Balance' => '15.917'),
            '17A101583N' => array('Balance' => '15.132'),
            '17A100942N' => array('Balance' => '15.743'),
            '17A101881N' => array('Balance' => '15.459'),
            '17A100853N' => array('Balance' => '15.797'),
            '17A100565N' => array('Balance' => '15.647'),
            '17A101036N' => array('Balance' => '14.939'),
            '17A100997N' => array('Balance' => '15.818'),
            '17A100709N' => array('Balance' => '15.127'),
            '17A100827N' => array('Balance' => '15.769'),
            '17A101893N' => array('Balance' => '15.404'),
            '17B101662N' => array('Balance' => '15.173'),
            '17B100988N' => array('Balance' => '15.304'),
            '17B100069N' => array('Balance' => '11.276'),
            '17C100442N' => array('Balance' => '15.437'),
            '17C100917N' => array('Balance' => '15.728'),
            '17C100816N' => array('Balance' => '14.166'),
            '17C100964N' => array('Balance' => '15.383'),
            '17C101255N' => array('Balance' => '15.332'),
            '17C101620N' => array('Balance' => '14.243'),
            '17D100381N' => array('Balance' => '14.936'),
            '17D500071O' => array('Balance' => '15.209'),
            '17D000069A' => array('Balance' => '12.472'),
            '17D100524N' => array('Balance' => '13.642'),
            '17D100979N' => array('Balance' => '15.076'),
            '17D100885N' => array('Balance' => '15.148'),
            '17E100938N' => array('Balance' => '15.096'),
            '17E100128N' => array('Balance' => '15.167'),
            '17E100142N' => array('Balance' => '15.124'),
            '17E100443N' => array('Balance' => '14.964'),
            '17E700001P' => array('Balance' => '15.014'),
            '17E101361N' => array('Balance' => '14.689'),
            '17E101686N' => array('Balance' => '14.784'),
            '17E101599N' => array('Balance' => '14.321'),
            '17F101552N' => array('Balance' => '14.932'),
            '17F065029K' => array('Balance' => '14.741'),
            '17G101611N' => array('Balance' => '14.549'),
            '17G100433N' => array('Balance' => '14.752'),
            '17G000064A' => array('Balance' => '14.677'),
            '17G101713N' => array('Balance' => '14.558'),
            '17G000037A' => array('Balance' => '15.395'),
            '17G100981N' => array('Balance' => '14.866'),
            '17G000056A' => array('Balance' => '15.137'),
            '17H100394N' => array('Balance' => '14.058'),
            '17J700045P' => array('Balance' => '14.248'),
            '17J500046O' => array('Balance' => '14.347'),
            '17J101603N' => array('Balance' => '14.168'),
            '17J101679N' => array('Balance' => '14.313'),
            '17J100899N' => array('Balance' => '14.519'),
            '17J101612N' => array('Balance' => '14.382'),
            '17J101139N' => array('Balance' => '14.424'),
            '17J101843N' => array('Balance' => '14.476'),
            '17J101831N' => array('Balance' => '14.408'),
            '17J101851N' => array('Balance' => '14.545'),
            '17J101360N' => array('Balance' => '14.439'),
            '17J100749N' => array('Balance' => '14.495'),
            '17J100727N' => array('Balance' => '14.417'),
            '17J101964N' => array('Balance' => '14.459'),
            '17J100235N' => array('Balance' => '14.409'),
            '17J101830N' => array('Balance' => '11.761'),
            '17J100736N' => array('Balance' => '14.394'),
            '17J101365N' => array('Balance' => '14.169'),
            '17J100848N' => array('Balance' => '11.596'),
            '17J100843N' => array('Balance' => '14.223'),
            '17J101905N' => array('Balance' => '14.002'),
            '17K100968N' => array('Balance' => '14.290'),
            '17K100500N' => array('Balance' => '14.342'),
            '17K100589N' => array('Balance' => '14.450'),
            '17K100681N' => array('Balance' => '13.959'),
            '17K500086O' => array('Balance' => '14.314'),
            '17K101074N' => array('Balance' => '14.330'),
            '17K700089P' => array('Balance' => '14.172'),
            '17K100169N' => array('Balance' => '14.148'),
            '17K100166N' => array('Balance' => '14.264'),
            '17K101775N' => array('Balance' => '14.197'),
            '17K100414N' => array('Balance' => '13.604'),
            '17K500065O' => array('Balance' => '14.041'),
            '17K100759N' => array('Balance' => '14.231'),
            '17K100962N' => array('Balance' => '14.229'),
            '17K100407N' => array('Balance' => '14.197'),
            '17K101337N' => array('Balance' => '14.138'),
            '17K100668N' => array('Balance' => '14.481'),
            '17K101272N' => array('Balance' => '14.098'),
            '17K101109N' => array('Balance' => '14.426'),
            '17K101693N' => array('Balance' => '13.946'),
            '17L100772N' => array('Balance' => '14.152'),
            '17L101331N' => array('Balance' => '13.711'),
            '17L101584N' => array('Balance' => '14.001'),
            '17L000192A' => array('Balance' => '14.137'),
            '17L101594N' => array('Balance' => '14.183'),
            '17L100532N' => array('Balance' => '13.818'),
            '17L105527N' => array('Balance' => '12.651'),
            '17L101746N' => array('Balance' => '14.147'),
            '17L101811N' => array('Balance' => '14.085'),
            '17L101914N' => array('Balance' => '14.072'),
            '17L100838N' => array('Balance' => '14.204'),
            '17L100858N' => array('Balance' => '14.119'),
            '17L100877N' => array('Balance' => '14.054'),
            '17M100921N' => array('Balance' => '14.085'),
            '17M101588N' => array('Balance' => '13.454'),
            '17M100854N' => array('Balance' => '13.862'),
            '17M500040O' => array('Balance' => '13.794'),
            '17M101595N' => array('Balance' => '13.867'),
            '17M700034P' => array('Balance' => '6.939'),
            '17M000072A' => array('Balance' => '13.428'),
            '17M100577N' => array('Balance' => '13.696'),
            '17M700063P' => array('Balance' => '13.736'),
            '17M100719N' => array('Balance' => '13.563'),
            '17M101885N' => array('Balance' => '13.849'),
            '17M100750N' => array('Balance' => '13.217'),
            '17M100790N' => array('Balance' => '13.623'),
            '17M100730N' => array('Balance' => '13.606'),
            '17M100692N' => array('Balance' => '11.182'),
            '17M100757N' => array('Balance' => '13.801'),
            '17M101292N' => array('Balance' => '13.751'),
            '17M101270N' => array('Balance' => '13.847'),
            '17M100892N' => array('Balance' => '13.877'),
            '17M100247N' => array('Balance' => '13.884'),
            '17M100090N' => array('Balance' => '13.831'),
            '17M100734N' => array('Balance' => '13.393'),
            '17M101182N' => array('Balance' => '13.898'),
            '17M100256N' => array('Balance' => '13.772'),
            '17M101194N' => array('Balance' => '13.616'),
            '17M100257N' => array('Balance' => '13.657'),
            '17M100303N' => array('Balance' => '13.453'),
            '17M101344N' => array('Balance' => '13.694'),
            '18A100832N' => array('Balance' => '15.782'),
            '18A100809N' => array('Balance' => '15.819'),
            '18A100826N' => array('Balance' => '15.739'),
            '18A500116O' => array('Balance' => '15.847'),
            '18A101697N' => array('Balance' => '15.695'),
            '18A500107O' => array('Balance' => '15.669'),
            '18A101614N' => array('Balance' => '15.681'),
            '18A100111N' => array('Balance' => '15.737'),
            '18A101340N' => array('Balance' => '15.754'),
            '18A101987N' => array('Balance' => '15.709'),
            '18A100820N' => array('Balance' => '15.599'),
            '18A101144N' => array('Balance' => '15.281'),
            '18A000174A' => array('Balance' => '15.554'),
            '18A000225A' => array('Balance' => '15.753'),
            '18A000231A' => array('Balance' => '15.683'),
            '18A000163A' => array('Balance' => '15.892'),
            '18A101847N' => array('Balance' => '15.875'),
            '18A500250O' => array('Balance' => '15.903'),
            '18A101350N' => array('Balance' => '15.489'),
            '18A101634N' => array('Balance' => '15.374'),
            '18A100305N' => array('Balance' => '15.531'),
            '18A101291N' => array('Balance' => '15.406'),
            '18B101019N' => array('Balance' => '15.530'),
            '18B101032N' => array('Balance' => '15.374'),
            '18B101031N' => array('Balance' => '15.392'),
            '18B101675N' => array('Balance' => '15.026'),
            '18B101669N' => array('Balance' => '15.168'),
            '18B101668N' => array('Balance' => '15.377'),
            '18B101912N' => array('Balance' => '15.057'),
            '18B101921N' => array('Balance' => '15.484'),
            '18B100976N' => array('Balance' => '14.989'),
            '18B101294N' => array('Balance' => '11.929'),
            '18B100065N' => array('Balance' => '15.171'),
            '18B101879N' => array('Balance' => '15.112'),
            '18B100744N' => array('Balance' => '15.362'),
            '18B101744N' => array('Balance' => '15.279'),
            '18B100712N' => array('Balance' => '15.169'),
            '18B101854N' => array('Balance' => '15.334'),
            '18B101581N' => array('Balance' => '15.251'),
            '18B100898N' => array('Balance' => '15.184'),
            '18B100943N' => array('Balance' => '14.849'),
            '18B100808N' => array('Balance' => '15.016'),
            '18B100882N' => array('Balance' => '15.084'),
            '18B000143A' => array('Balance' => '14.928'),
            '18B500103O' => array('Balance' => '14.975'),
            '18B106225N' => array('Balance' => '13.406'),
            '18C100745N' => array('Balance' => '14.948'),
            '18C100813N' => array('Balance' => '15.142'),
            '18C101299N' => array('Balance' => '14.582'),
            '18C101298N' => array('Balance' => '15.138'),
            '18C100113N' => array('Balance' => '14.972'),
            '18C100085N' => array('Balance' => '14.559'),
            '18C100170N' => array('Balance' => '15.308'),
            '18C100693N' => array('Balance' => '14.501'),
            '18C101688N' => array('Balance' => '15.127'),
            '18C100884N' => array('Balance' => '14.807'),
            '18C101731N' => array('Balance' => '14.762'),
            '18C101008N' => array('Balance' => '15.018'),
            '18C101257N' => array('Balance' => '14.324'),
            '18C000177A' => array('Balance' => '15.001'),
            '18C101587N' => array('Balance' => '15.184'),
            '18C102010N' => array('Balance' => '14.807'),
            '18C700093P' => array('Balance' => '14.767'),
            '18C101011N' => array('Balance' => '14.988'),
            '18C101333N' => array('Balance' => '15.003'),
            '18C100939N' => array('Balance' => '14.778'),
            '18C101288N' => array('Balance' => '15.059'),
            '18C100145N' => array('Balance' => '14.737'),
            '18C100173N' => array('Balance' => '14.694'),
            '18C101173N' => array('Balance' => '15.195'),
            '18C100202N' => array('Balance' => '14.974'),
            '18C100273N' => array('Balance' => '14.972'),
            '18C101566N' => array('Balance' => '14.709'),
            '18C101577N' => array('Balance' => '10.974'),
            '18C100741N' => array('Balance' => '14.918'),
            '18C106518N' => array('Balance' => '12.709'),
            '18C100674N' => array('Balance' => '14.846'),
            '18C500061O' => array('Balance' => '14.626'),
            '18C101884N' => array('Balance' => '14.849'),
            '18D100292N' => array('Balance' => '14.682'),
            '18D100300N' => array('Balance' => '14.879'),
            '18D101609N' => array('Balance' => '14.583'),
            '18D500110O' => array('Balance' => '14.666'),
            '18D101643N' => array('Balance' => '14.473'),
            '18D100071N' => array('Balance' => '14.018'),
            '18D101801N' => array('Balance' => '14.767'),
            '18D101838N' => array('Balance' => '14.877'),
            '18D101777N' => array('Balance' => '14.682'),
            '18D500256O' => array('Balance' => '14.461'),
            '18D000067A' => array('Balance' => '13.596'),
            '18D100291N' => array('Balance' => '14.734'),
            '18D101580N' => array('Balance' => '14.863'),
            '18D102002N' => array('Balance' => '14.418'),
            '18D500076O' => array('Balance' => '14.764'),
            '18D000141A' => array('Balance' => '14.414'),
            '18D100379N' => array('Balance' => '14.334'),
            '18D101368N' => array('Balance' => '14.429'),
            '18E101768N' => array('Balance' => '14.280'),
            '18E101027N' => array('Balance' => '12.539'),
            '18F100337N' => array('Balance' => '14.156'),
            '18F065026K' => array('Balance' => '14.043'),
            '18F100311N' => array('Balance' => '13.529'),
            '18F065017K' => array('Balance' => '14.018'),
            '18F500087O' => array('Balance' => '13.874'),
            '18F101874N' => array('Balance' => '13.641'),
            '18G100319N' => array('Balance' => '13.486'),
            '18G100321N' => array('Balance' => '13.154'),
            '18G100325N' => array('Balance' => '12.780'),
            '18G100475N' => array('Balance' => '13.444'),
            '18G101349N' => array('Balance' => '13.865'),
            '18G101692N' => array('Balance' => '13.046'),
            '18G100893N' => array('Balance' => '13.822'),
            '18G065020K' => array('Balance' => '13.754'),
            '18G101982N' => array('Balance' => '13.874'),
            '18G100110N' => array('Balance' => '13.698'),
            '18G100078N' => array('Balance' => '13.919'),
            '18G101734N' => array('Balance' => '13.624'),
            '18G500060O' => array('Balance' => '13.751'),
            '18G101699N' => array('Balance' => '13.753'),
            '18G700078P' => array('Balance' => '13.476'),
            '18G101988N' => array('Balance' => '13.751'),
            '18G101999N' => array('Balance' => '13.263'),
            '18G102001N' => array('Balance' => '13.753'),
            '18G101222N' => array('Balance' => '13.752'),
            '18G000191A' => array('Balance' => '13.862'),
            '18G100288N' => array('Balance' => '13.754'),
            '18G100331N' => array('Balance' => '13.821'),
            '18G100900N' => array('Balance' => '13.362'),
            '18G101273N' => array('Balance' => '13.320'),
            '18G500092O' => array('Balance' => '13.374'),
            '18G100327N' => array('Balance' => '13.017'),
            '18H500042O' => array('Balance' => '12.767'),
            '18H101367N' => array('Balance' => '13.309'),
            '18J101700N' => array('Balance' => '13.224'),
            '18J100517N' => array('Balance' => '12.835'),
            '18J100760N' => array('Balance' => '12.902'),
            '18J100751N' => array('Balance' => '13.323'),
            '18J100761N' => array('Balance' => '13.143'),
            '18J100115N' => array('Balance' => '12.878'),
            '18J100742N' => array('Balance' => '13.043'),
            '18J100797N' => array('Balance' => '13.017'),
            '18J101183N' => array('Balance' => '13.250'),
            '18J100376N' => array('Balance' => '12.835'),
            '18J100701N' => array('Balance' => '13.040'),
            '18J100707N' => array('Balance' => '10.932'),
            '18J100844N' => array('Balance' => '12.806'),
            '18J100841N' => array('Balance' => '11.195'),
            '18J000065A' => array('Balance' => '10.303'),
            '18J000169A' => array('Balance' => '13.059'),
            '18J100120N' => array('Balance' => '12.934'),
            '18J700060P' => array('Balance' => '12.557'),
            '18J100904N' => array('Balance' => '13.155'),
            '18J000171A' => array('Balance' => '13.127'),
            '18J100621N' => array('Balance' => '12.683'),
            '18J100066N' => array('Balance' => '12.889'),
            '18J101991N' => array('Balance' => '12.959'),
            '18J101695N' => array('Balance' => '12.556'),
            '18K100660N' => array('Balance' => '12.836'),
            '18K101217N' => array('Balance' => '12.401'),
            '18K100618N' => array('Balance' => '12.736'),
            '18K100620N' => array('Balance' => '13.028'),
            '18K100729N' => array('Balance' => '10.976'),
            '18K101670N' => array('Balance' => '12.653'),
            '18K000146A' => array('Balance' => '12.485'),
            '18K101252N' => array('Balance' => '12.154'),
            '18K100794N' => array('Balance' => '12.777'),
            '18K101963N' => array('Balance' => '12.432'),
            '18K101954N' => array('Balance' => '12.860'),
            '18K500088O' => array('Balance' => '12.639'),
            '18K101958N' => array('Balance' => '12.444'),
            '18K101246N' => array('Balance' => '12.737'),
            '18K100301N' => array('Balance' => '12.822'),
            '18K100286N' => array('Balance' => '12.337'),
            '18K100468N' => array('Balance' => '12.294'),
            '18K000147A' => array('Balance' => '12.399'),
            '18L100677N' => array('Balance' => '12.305'),
            '18L000138A' => array('Balance' => '12.012'),
            '18L100684N' => array('Balance' => '12.322'),
            '18L500044O' => array('Balance' => '12.378'),
            '18L700065P' => array('Balance' => '12.527'),
            '18L100622N' => array('Balance' => '12.447'),
            '18L101210N' => array('Balance' => '12.444'),
            '18L065018K' => array('Balance' => '12.209'),
            '18M500081O' => array('Balance' => '11.292'),
            '19A101123N' => array('Balance' => '15.332'),
            '19A101092N' => array('Balance' => '15.502'),
            '19A101084N' => array('Balance' => '15.331'),
            '19A100915N' => array('Balance' => '14.804'),
            '19A101118N' => array('Balance' => '15.222'),
            '19A100119N' => array('Balance' => '15.332'),
            '19A100079N' => array('Balance' => '15.276'),
            '19A500133O' => array('Balance' => '15.498'),
            '19A100126N' => array('Balance' => '15.167'),
            '19B101039N' => array('Balance' => '14.836'),
            '19B101069N' => array('Balance' => '15.276'),
            '19B101060N' => array('Balance' => '15.001'),
            '19B500149O' => array('Balance' => '15.057'),
            '19B500134O' => array('Balance' => '14.446'),
            '19B101093N' => array('Balance' => '14.472'),
            '19B101822N' => array('Balance' => '14.888'),
            '19B101850N' => array('Balance' => '14.583'),
            '19B101837N' => array('Balance' => '14.916'),
            '19B101091N' => array('Balance' => '14.697'),
            '19B500120O' => array('Balance' => '14.974'),
            '19B500119O' => array('Balance' => '14.472'),
            '19B500130O' => array('Balance' => '14.998'),
            '19B000059A' => array('Balance' => '14.554'),
            '19B101339N' => array('Balance' => '14.724'),
            '19B101146N' => array('Balance' => '15.002'),
            '19B101639N' => array('Balance' => '14.887'),
            '19C101113N' => array('Balance' => '14.419'),
            '19C101110N' => array('Balance' => '14.388'),
            '19C101099N' => array('Balance' => '14.446'),
            '19C100362N' => array('Balance' => '14.388'),
            '19C101167N' => array('Balance' => '11.777'),
            '19C101174N' => array('Balance' => '13.973'),
            '19C101104N' => array('Balance' => '14.526'),
            '19C100216N' => array('Balance' => '14.586'),
            '19C101078N' => array('Balance' => '14.193'),
            '19C100144N' => array('Balance' => '14.363'),
            '19C100650N' => array('Balance' => '14.278'),
            '19C101170N' => array('Balance' => '14.279'),
            '19C101126N' => array('Balance' => '14.332'),
            '19C101132N' => array('Balance' => '14.194'),
            '19C101119N' => array('Balance' => '14.252'),
            '19C101160N' => array('Balance' => '14.166'),
            '19C101145N' => array('Balance' => '11.334'),
            '19C101949N' => array('Balance' => '14.082'),
            '19C101142N' => array('Balance' => '13.693'),
            '19C101140N' => array('Balance' => '14.109'),
            '19C102019N' => array('Balance' => '13.778'),
            '19C500132O' => array('Balance' => '14.080'),
            '19C500155O' => array('Balance' => '13.391'),
            '19C101165N' => array('Balance' => '13.530'),
            '19C101151N' => array('Balance' => '14.055'),
            '19D101645N' => array('Balance' => '13.498'),
            '19D101079N' => array('Balance' => '13.780'),
            '19D500131O' => array('Balance' => '13.942'),
            '19D101773N' => array('Balance' => '13.832'),
            '19D101815N' => array('Balance' => '13.446'),
            '19D101808N' => array('Balance' => '13.832'),
            '19D700080P' => array('Balance' => '13.638'),
            '19D100312N' => array('Balance' => '12.250'),
            '19D101112N' => array('Balance' => '13.279'),
            '19D101651N' => array('Balance' => '13.586'),
            '19D101759N' => array('Balance' => '13.308'),
            '19D101769N' => array('Balance' => '13.806'),
            '19D101127N' => array('Balance' => '13.613'),
            '19D101740N' => array('Balance' => '13.665'),
            '19D101764N' => array('Balance' => '13.613'),
            '19E101965N' => array('Balance' => '12.974'),
            '19E100084N' => array('Balance' => '12.833'),
            '19E101180N' => array('Balance' => '13.083'),
            '19E100140N' => array('Balance' => '12.863'),
            '19E101155N' => array('Balance' => '12.752'),
            '19E101633N' => array('Balance' => '12.943'),
            '19F101163N' => array('Balance' => '12.470'),
            '19F500147O' => array('Balance' => '12.276'),
            '19F100274N' => array('Balance' => '12.221'),
            '19F100279N' => array('Balance' => '12.251'),
            '19F101797N' => array('Balance' => '12.196'),
            '19F101191N' => array('Balance' => '12.306'),
            '19F100703N' => array('Balance' => '11.276'),
            '19F100717N' => array('Balance' => '12.276'),
            '19F100780N' => array('Balance' => '12.417'),
            '19F101196N' => array('Balance' => '11.891'),
            '19F101189N' => array('Balance' => '12.249'),
            '19F101200N' => array('Balance' => '12.362'),
            '19F101187N' => array('Balance' => '12.057'),
            '19F101176N' => array('Balance' => '12.362'),
            '19F100260N' => array('Balance' => '12.027'),
            '19F000066A' => array('Balance' => '11.472'),
            '19F101660N' => array('Balance' => '12.307'),
            '19F500127O' => array('Balance' => '12.113'),
            '19F500137O' => array('Balance' => '12.194'),
            '19F100073N' => array('Balance' => '12.169'),
            '19F100371N' => array('Balance' => '12.027'),
            '19F500158O' => array('Balance' => '12.001'),
            '19F101276N' => array('Balance' => '12.081'),
            '19G100631N' => array('Balance' => '11.947'),
            '19G101335N' => array('Balance' => '11.748'),
            '19G700073P' => array('Balance' => '11.583'),
            '19G100275N' => array('Balance' => '11.891'),
            '19G700055P' => array('Balance' => '11.641'),
            '19G100086N' => array('Balance' => '11.751'),
            '19G100195N' => array('Balance' => '11.861'),
            '19G700086P' => array('Balance' => '11.693'),
            '19G000140A' => array('Balance' => '8.863'),
            '19G100653N' => array('Balance' => '11.277'),
            '19H100268N' => array('Balance' => '10.889'),
            '19H100271N' => array('Balance' => '10.748'),
            '19H000145A' => array('Balance' => '10.834'),
            '19H101332N' => array('Balance' => '10.804'),
            '19H000228A' => array('Balance' => '10.862'),
            '19J100614N' => array('Balance' => '10.665'),
            '19J100619N' => array('Balance' => '10.609'),
            '19J100640N' => array('Balance' => '10.581'),
            '19J100616N' => array('Balance' => '9.914'),
            '19J100628N' => array('Balance' => '10.498'),
            '19J101205N' => array('Balance' => '10.526'),
            '19J100623N' => array('Balance' => '10.248'),
            '19J100625N' => array('Balance' => '10.556'),
            '19J101214N' => array('Balance' => '10.498'),
            '19J101227N' => array('Balance' => '10.415'),
            '19J101216N' => array('Balance' => '10.474'),
            '19J101742N' => array('Balance' => '10.556'),
            '19J101970N' => array('Balance' => '10.388'),
            '19J101877N' => array('Balance' => '10.221'),
            '19J100118N' => array('Balance' => '9.196'),
            '19J101732N' => array('Balance' => '10.584'),
            '19J000137A' => array('Balance' => '10.418'),
            '19J100626N' => array('Balance' => '10.527'),
            '19J500124O' => array('Balance' => '10.139'),
            '19J101220N' => array('Balance' => '10.361'),
            '19J500141O' => array('Balance' => '10.336'),
            '19J101208N' => array('Balance' => '10.083'),
            '19J101231N' => array('Balance' => '10.331'),
            '19J101223N' => array('Balance' => '10.248'),
            '19J101785N' => array('Balance' => '10.334'),
            '19J100661N' => array('Balance' => '10.500'),
            '19J000044A' => array('Balance' => '10.168'),
            '19J500122O' => array('Balance' => '10.222'),
            '19J100639N' => array('Balance' => '10.057'),
            '19J000083A' => array('Balance' => '10.752'),
            '19J101199N' => array('Balance' => '10.028'),
            '19J100285N' => array('Balance' => '10.001'),
            '19J100290N' => array('Balance' => '10.054'),
            '19K106076N' => array('Balance' => '9.859'),
            '19K106081N' => array('Balance' => '9.804'),
            '19K106082N' => array('Balance' => '9.721'),
            '19K106114N' => array('Balance' => '9.804'),
            '19K106093N' => array('Balance' => '9.638'),
            '19K106101N' => array('Balance' => '9.859'),
            '19K106083N' => array('Balance' => '9.834'),
            '19K700356P' => array('Balance' => '9.473'),
            '19K106069N' => array('Balance' => '9.859'),
            '19K000408A' => array('Balance' => '9.529'),
            '19K106056N' => array('Balance' => '9.557'),
            '19K106124N' => array('Balance' => '9.721'),
            '19K106119N' => array('Balance' => '9.609'),
            '19K065163K' => array('Balance' => '9.696'),
            '19K106132N' => array('Balance' => '9.557'),
            '19K106097N' => array('Balance' => '9.110'),
            '19K106061N' => array('Balance' => '9.641'),
            '19K106130N' => array('Balance' => '9.752'),
            '19K106087N' => array('Balance' => '7.582'),
            '19K106113N' => array('Balance' => '9.724'),
            '19K106125N' => array('Balance' => '9.724'),
            '19K106136N' => array('Balance' => '9.613'),
            '19K106106N' => array('Balance' => '9.694'),
            '19K500812O' => array('Balance' => '9.694'),
            '19K106088N' => array('Balance' => '9.611'),
            '19K500815O' => array('Balance' => '9.609'),
            '19K106121N' => array('Balance' => '9.556'),
            '19K106128N' => array('Balance' => '8.667'),
            '19K106066N' => array('Balance' => '9.499'),
            '19K106070N' => array('Balance' => '9.249'),
            '19L106143N' => array('Balance' => '9.165'),
            '19L106216N' => array('Balance' => '9.167'),
            '19L106209N' => array('Balance' => '8.971'),
            '19L106218N' => array('Balance' => '9.001'),
            '19L106219N' => array('Balance' => '9.112'),
            '19L106212N' => array('Balance' => '8.973'),
            '19L106156N' => array('Balance' => '9.139'),
            '19L106247N' => array('Balance' => '9.112'),
            '19L106230N' => array('Balance' => '9.084'),
            '19L106240N' => array('Balance' => '9.056'),
            '19L500820O' => array('Balance' => '8.916'),
            '19L106157N' => array('Balance' => '9.026'),
            '19L106182N' => array('Balance' => '8.832'),
            '19L106191N' => array('Balance' => '9.109'),
            '19L106261N' => array('Balance' => '8.776'),
            '19L106145N' => array('Balance' => '9.026'),
            '19L500824O' => array('Balance' => '9.029'),
            '19L106260N' => array('Balance' => '8.946'),
            '19L700369P' => array('Balance' => '8.888'),
            '19L106195N' => array('Balance' => '8.807'),
            '19L106194N' => array('Balance' => '8.720'),
            '19L106592N' => array('Balance' => '8.752'),
            '19L000428A' => array('Balance' => '8.722'),
            '19L106208N' => array('Balance' => '8.697'),
            '19L700373P' => array('Balance' => '8.530'),
            '19L106204N' => array('Balance' => '8.669'),
            '19L106171N' => array('Balance' => '9.002'),
            '19L106202N' => array('Balance' => '8.752'),
            '19L106235N' => array('Balance' => '8.891'),
            '19L106167N' => array('Balance' => '8.808'),
            '19L106232N' => array('Balance' => '8.887'),
            '19L106233N' => array('Balance' => '8.919'),
            '19L106241N' => array('Balance' => '8.919'),
            '19L106255N' => array('Balance' => '8.806'),
            '19L106234N' => array('Balance' => '8.917'),
            '19L106160N' => array('Balance' => '8.889'),
            '19L106172N' => array('Balance' => '8.889'),
            '19L106238N' => array('Balance' => '8.778'),
            '19L106159N' => array('Balance' => '8.917'),
            '19L106174N' => array('Balance' => '8.806'),
            '19L106258N' => array('Balance' => '8.833'),
            '19L106228N' => array('Balance' => '8.722'),
            '19L700379P' => array('Balance' => '8.751'),
            '19L106175N' => array('Balance' => '8.748'),
            '19L000433A' => array('Balance' => '8.612'),
            '19L106550N' => array('Balance' => '8.862'),
            '19L106588N' => array('Balance' => '8.697'),
            '19L106543N' => array('Balance' => '8.526'),
            '19M106559N' => array('Balance' => '8.220'),
            '19M106557N' => array('Balance' => '8.414'),
            '19M106574N' => array('Balance' => '8.109'),
            '19M106575N' => array('Balance' => '8.331'),
            '19M106576N' => array('Balance' => '8.276'),
            '19M000432A' => array('Balance' => '8.223'),
            '19M106554N' => array('Balance' => '8.112'),
            '19M106556N' => array('Balance' => '8.334'),
            '19M106585N' => array('Balance' => '8.278'),
            '19M106555N' => array('Balance' => '8.362'),
            '19M106586N' => array('Balance' => '8.362'),
            '19M106544N' => array('Balance' => '8.082'),
            '19M106564N' => array('Balance' => '8.359'),
            '19M106566N' => array('Balance' => '8.193'),
            '19M106571N' => array('Balance' => '8.307'),
            '19M106388N' => array('Balance' => '8.139'),
            '19M500843O' => array('Balance' => '8.026'),
            '19M106461N' => array('Balance' => '8.112'),
            '19M500831O' => array('Balance' => '7.778'),
            '19M106454N' => array('Balance' => '8.029'),
            '19M500838O' => array('Balance' => '7.946'),
            '19M000420A' => array('Balance' => '8.305'),
            '19M106469N' => array('Balance' => '7.804'),
            '19M106489N' => array('Balance' => '7.919'),
            '19M000416A' => array('Balance' => '7.723'),
        );
        $getEarn = DB::table('hr_earned_leave')
            ->where('leave_year', 2021)
            ->get()
            ->keyBy('associate_id');
        $insert = [];
        foreach ($data as $key => $value) {
            $earn = $getEarn[$key]??'';
            if($earn == ''){
                // insert
                $insert[] = [
                    'associate_id' => $key,
                    'leave_year' => 2021,
                    'carried' => $value->Balance
                ];
            }else{
                // update
                DB::table('hr_earned_leave')
                    ->where('id', $earn->id)
                    ->update(['carried' => $value->Balance]);
            }
        }

        if(count($insert) > 0){
            $chunk = collect($insert)->chunk(200);
            foreach ($chunk as $key => $n) {        
                DB::table('hr_earned_leave')->insertOrIgnore(collect($n)->toArray());
            }
        }
        return 'success';
    }
    
} 