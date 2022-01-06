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
        
        return $this->incrementEntryManual();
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
        ->select('as_id', 'month', 'ot_status', DB::raw("CONCAT_WS('-', year, month) as month_year"))
        ->whereIn('unit_id', [1,4,5])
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
        // dd($excel);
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
        $data = array(
            0 => array('Associate' => '09M000048A', 'Salary' => '13950', 'Amount' => '605'),
            1 => array('Associate' => '13L000071A', 'Salary' => '13770', 'Amount' => '596'),
            2 => array('Associate' => '13L000061A', 'Salary' => '13800', 'Amount' => '598'),
            3 => array('Associate' => '13M000050A', 'Salary' => '13500', 'Amount' => '583'),
            4 => array('Associate' => '15K000062A', 'Salary' => '12000', 'Amount' => '550'),
            5 => array('Associate' => '17D000069A', 'Salary' => '12150', 'Amount' => '515'),
            6 => array('Associate' => '17G000056A', 'Salary' => '12075', 'Amount' => '512'),
            7 => array('Associate' => '17G000064A', 'Salary' => '12100', 'Amount' => '513'),
            8 => array('Associate' => '17M000072A', 'Salary' => '12125', 'Amount' => '514'),
            9 => array('Associate' => '18D000067A', 'Salary' => '12050', 'Amount' => '510'),
            10 => array('Associate' => '20M000495A', 'Salary' => '10775', 'Amount' => '447'),
            11 => array('Associate' => '13L000135A', 'Salary' => '11720', 'Amount' => '494'),
            12 => array('Associate' => '18B000143A', 'Salary' => '9332', 'Amount' => '375'),
            13 => array('Associate' => '18D000141A', 'Salary' => '9332', 'Amount' => '375'),
            14 => array('Associate' => '18K000146A', 'Salary' => '9332', 'Amount' => '375'),
            15 => array('Associate' => '18K000147A', 'Salary' => '9332', 'Amount' => '375'),
            16 => array('Associate' => '18L000138A', 'Salary' => '9332', 'Amount' => '375'),
            17 => array('Associate' => '19M000432A', 'Salary' => '8702', 'Amount' => '343'),
            18 => array('Associate' => '03M000158A', 'Salary' => '9045', 'Amount' => '360'),
            19 => array('Associate' => '05B000186A', 'Salary' => '9045', 'Amount' => '360'),
            20 => array('Associate' => '06G000170A', 'Salary' => '9045', 'Amount' => '360'),
            21 => array('Associate' => '06M000151A', 'Salary' => '9045', 'Amount' => '360'),
            22 => array('Associate' => '07D000152A', 'Salary' => '9045', 'Amount' => '360'),
            23 => array('Associate' => '10J000227A', 'Salary' => '9045', 'Amount' => '360'),
            24 => array('Associate' => '10L000178A', 'Salary' => '9045', 'Amount' => '360'),
            25 => array('Associate' => '10L000183A', 'Salary' => '9045', 'Amount' => '360'),
            26 => array('Associate' => '10L000182A', 'Salary' => '9045', 'Amount' => '360'),
            27 => array('Associate' => '12C000170A', 'Salary' => '9045', 'Amount' => '360'),
            28 => array('Associate' => '12E000232A', 'Salary' => '9045', 'Amount' => '360'),
            29 => array('Associate' => '12F000172A', 'Salary' => '9045', 'Amount' => '360'),
            30 => array('Associate' => '12H000180A', 'Salary' => '9045', 'Amount' => '360'),
            31 => array('Associate' => '12L000222A', 'Salary' => '9045', 'Amount' => '360'),
            32 => array('Associate' => '12M000167A', 'Salary' => '9045', 'Amount' => '360'),
            33 => array('Associate' => '13C000154A', 'Salary' => '9045', 'Amount' => '360'),
            34 => array('Associate' => '13J000185A', 'Salary' => '9045', 'Amount' => '360'),
            35 => array('Associate' => '14K000168A', 'Salary' => '9045', 'Amount' => '360'),
            36 => array('Associate' => '15A000161A', 'Salary' => '9045', 'Amount' => '360'),
            37 => array('Associate' => '15C000187A', 'Salary' => '9045', 'Amount' => '360'),
            38 => array('Associate' => '15M000184A', 'Salary' => '9045', 'Amount' => '360'),
            39 => array('Associate' => '16K000189A', 'Salary' => '9045', 'Amount' => '360'),
            40 => array('Associate' => '16M000181A', 'Salary' => '9045', 'Amount' => '360'),
            41 => array('Associate' => '17L000192A', 'Salary' => '9045', 'Amount' => '360'),
            42 => array('Associate' => '18A000163A', 'Salary' => '9045', 'Amount' => '360'),
            43 => array('Associate' => '18A000174A', 'Salary' => '9045', 'Amount' => '360'),
            44 => array('Associate' => '18A000225A', 'Salary' => '9045', 'Amount' => '360'),
            45 => array('Associate' => '18A000231A', 'Salary' => '9045', 'Amount' => '360'),
            46 => array('Associate' => '18C000177A', 'Salary' => '9045', 'Amount' => '360'),
            47 => array('Associate' => '18G000191A', 'Salary' => '9045', 'Amount' => '360'),
            48 => array('Associate' => '18J000169A', 'Salary' => '9045', 'Amount' => '360'),
            49 => array('Associate' => '18J000171A', 'Salary' => '9045', 'Amount' => '360'),
            50 => array('Associate' => '10A700002P', 'Salary' => '10245', 'Amount' => '500'),
            51 => array('Associate' => '11L700058P', 'Salary' => '8631', 'Amount' => '400'),
            52 => array('Associate' => '14L700059P', 'Salary' => '8631', 'Amount' => '400'),
            53 => array('Associate' => '15J700072P', 'Salary' => '8631', 'Amount' => '500'),
            54 => array('Associate' => '15K700040P', 'Salary' => '9884', 'Amount' => '600'),
            55 => array('Associate' => '15M700038P', 'Salary' => '9723', 'Amount' => '500'),
            56 => array('Associate' => '16E700069P', 'Salary' => '8749', 'Amount' => '345'),
            57 => array('Associate' => '16E700066P', 'Salary' => '8631', 'Amount' => '450'),
            58 => array('Associate' => '17J700045P', 'Salary' => '10246', 'Amount' => '700'),
            59 => array('Associate' => '17M700063P', 'Salary' => '8631', 'Amount' => '400'),
            60 => array('Associate' => '18G700078P', 'Salary' => '8631', 'Amount' => '450'),
            61 => array('Associate' => '18L700065P', 'Salary' => '8728', 'Amount' => '450'),
            62 => array('Associate' => '99G000002A', 'Salary' => '9045', 'Amount' => '500'),
            63 => array('Associate' => '18B500103O', 'Salary' => '10116', 'Amount' => '414'),
            64 => array('Associate' => '18G500060O', 'Salary' => '10156', 'Amount' => '416'),
            65 => array('Associate' => '19M500843O', 'Salary' => '9227', 'Amount' => '569'),
            66 => array('Associate' => '19M500831O', 'Salary' => '8749', 'Amount' => '545'),
            67 => array('Associate' => '19M500838O', 'Salary' => '8749', 'Amount' => '345'),
            68 => array('Associate' => '20M501063O', 'Salary' => '9000', 'Amount' => '358'),
            69 => array('Associate' => '03D500024O', 'Salary' => '10870', 'Amount' => '451'),
            70 => array('Associate' => '04F500004O', 'Salary' => '10665', 'Amount' => '441'),
            71 => array('Associate' => '05G500001O', 'Salary' => '10665', 'Amount' => '441'),
            72 => array('Associate' => '06C500109O', 'Salary' => '10116', 'Amount' => '414'),
            73 => array('Associate' => '07A500002O', 'Salary' => '10665', 'Amount' => '441'),
            74 => array('Associate' => '08A500095O', 'Salary' => '10116', 'Amount' => '414'),
            75 => array('Associate' => '08B500014O', 'Salary' => '10665', 'Amount' => '441'),
            76 => array('Associate' => '08C500093O', 'Salary' => '10245', 'Amount' => '420'),
            77 => array('Associate' => '08F500099O', 'Salary' => '10116', 'Amount' => '414'),
            78 => array('Associate' => '10B500010O', 'Salary' => '10707', 'Amount' => '443'),
            79 => array('Associate' => '11C500054O', 'Salary' => '10116', 'Amount' => '414'),
            80 => array('Associate' => '11J500019O', 'Salary' => '10707', 'Amount' => '443'),
            81 => array('Associate' => '11L500058O', 'Salary' => '10116', 'Amount' => '414'),
            82 => array('Associate' => '11M500013O', 'Salary' => '10707', 'Amount' => '443'),
            83 => array('Associate' => '14K500253O', 'Salary' => '10245', 'Amount' => '420'),
            84 => array('Associate' => '14M500090O', 'Salary' => '10116', 'Amount' => '414'),
            85 => array('Associate' => '14M101642N', 'Salary' => '9094', 'Amount' => '363'),
            86 => array('Associate' => '15B500062O', 'Salary' => '10116', 'Amount' => '414'),
            87 => array('Associate' => '15C500069O', 'Salary' => '10116', 'Amount' => '414'),
            88 => array('Associate' => '15E500029O', 'Salary' => '10665', 'Amount' => '441'),
            89 => array('Associate' => '15K500048O', 'Salary' => '10116', 'Amount' => '414'),
            90 => array('Associate' => '15L101868N', 'Salary' => '10665', 'Amount' => '441'),
            91 => array('Associate' => '15L500084O', 'Salary' => '10116', 'Amount' => '414'),
            92 => array('Associate' => '16A500111O', 'Salary' => '10116', 'Amount' => '414'),
            93 => array('Associate' => '16B500106O', 'Salary' => '10116', 'Amount' => '414'),
            94 => array('Associate' => '16C500036O', 'Salary' => '10116', 'Amount' => '414'),
            95 => array('Associate' => '16D500037O', 'Salary' => '10245', 'Amount' => '420'),
            96 => array('Associate' => '16E500009O', 'Salary' => '10665', 'Amount' => '441'),
            97 => array('Associate' => '16E500022O', 'Salary' => '10707', 'Amount' => '443'),
            98 => array('Associate' => '16H500098O', 'Salary' => '10116', 'Amount' => '414'),
            99 => array('Associate' => '16J500082O', 'Salary' => '10245', 'Amount' => '420'),
            100 => array('Associate' => '16K500070O', 'Salary' => '10245', 'Amount' => '620'),
            101 => array('Associate' => '16K101618N', 'Salary' => '9094', 'Amount' => '363'),
            102 => array('Associate' => '16M101617N', 'Salary' => '9094', 'Amount' => '363'),
            103 => array('Associate' => '17A500066O', 'Salary' => '10116', 'Amount' => '414'),
            104 => array('Associate' => '17D500071O', 'Salary' => '10116', 'Amount' => '414'),
            105 => array('Associate' => '17J101612N', 'Salary' => '9094', 'Amount' => '363'),
            106 => array('Associate' => '17K500086O', 'Salary' => '10116', 'Amount' => '414'),
            107 => array('Associate' => '17K500065O', 'Salary' => '10116', 'Amount' => '414'),
            108 => array('Associate' => '17M500040O', 'Salary' => '10116', 'Amount' => '414'),
            109 => array('Associate' => '18A500107O', 'Salary' => '10116', 'Amount' => '414'),
            110 => array('Associate' => '18A500116O', 'Salary' => '10116', 'Amount' => '414'),
            111 => array('Associate' => '18A500250O', 'Salary' => '10156', 'Amount' => '416'),
            112 => array('Associate' => '18C500061O', 'Salary' => '10116', 'Amount' => '414'),
            113 => array('Associate' => '18D500076O', 'Salary' => '10116', 'Amount' => '414'),
            114 => array('Associate' => '18D500110O', 'Salary' => '10116', 'Amount' => '414'),
            115 => array('Associate' => '18F500087O', 'Salary' => '10116', 'Amount' => '414'),
            116 => array('Associate' => '18H500042O', 'Salary' => '10116', 'Amount' => '414'),
            117 => array('Associate' => '18K500088O', 'Salary' => '10116', 'Amount' => '414'),
            118 => array('Associate' => '18L500044O', 'Salary' => '10116', 'Amount' => '414'),
            119 => array('Associate' => '18M500081O', 'Salary' => '10116', 'Amount' => '414'),
            120 => array('Associate' => '20M501095O', 'Salary' => '8420', 'Amount' => '629'),
            121 => array('Associate' => '20M501101O', 'Salary' => '8420', 'Amount' => '629'),
            122 => array('Associate' => '20M501077O', 'Salary' => '9000', 'Amount' => '358'),
            123 => array('Associate' => '20M501074O', 'Salary' => '9500', 'Amount' => '383'),
            124 => array('Associate' => '20M501061O', 'Salary' => '8420', 'Amount' => '329'),
            125 => array('Associate' => '20M501065O', 'Salary' => '8800', 'Amount' => '348'),
            126 => array('Associate' => '20M501070O', 'Salary' => '8800', 'Amount' => '348'),
            127 => array('Associate' => '20M501071O', 'Salary' => '8420', 'Amount' => '329'),
            128 => array('Associate' => '01A100322N', 'Salary' => '17128', 'Amount' => '916'),
            129 => array('Associate' => '05G100343N', 'Salary' => '16498', 'Amount' => '733'),
            130 => array('Associate' => '06C100335N', 'Salary' => '16498', 'Amount' => '952'),
            131 => array('Associate' => '06G100324N', 'Salary' => '15133', 'Amount' => '796'),
            132 => array('Associate' => '07B100350N', 'Salary' => '16498', 'Amount' => '878'),
            133 => array('Associate' => '08H100308N', 'Salary' => '16708', 'Amount' => '743'),
            134 => array('Associate' => '09E100317N', 'Salary' => '17443', 'Amount' => '780'),
            135 => array('Associate' => '09K101551N', 'Salary' => '10833', 'Amount' => '808'),
            136 => array('Associate' => '09M100340N', 'Salary' => '15868', 'Amount' => '841'),
            137 => array('Associate' => '10C100313N', 'Salary' => '16708', 'Amount' => '891'),
            138 => array('Associate' => '10E100315N', 'Salary' => '15448', 'Amount' => '951'),
            139 => array('Associate' => '12L100344N', 'Salary' => '17548', 'Amount' => '785'),
            140 => array('Associate' => '12M100332N', 'Salary' => '15238', 'Amount' => '937'),
            141 => array('Associate' => '13B100339N', 'Salary' => '16708', 'Amount' => '743'),
            142 => array('Associate' => '15E101691N', 'Salary' => '10274', 'Amount' => '674'),
            143 => array('Associate' => '15K100316N', 'Salary' => '16708', 'Amount' => '743'),
            144 => array('Associate' => '16D100320N', 'Salary' => '15868', 'Amount' => '981'),
            145 => array('Associate' => '17A100310N', 'Salary' => '18178', 'Amount' => '817'),
            146 => array('Associate' => '18F100337N', 'Salary' => '16498', 'Amount' => '733'),
            147 => array('Associate' => '18F100311N', 'Salary' => '18335', 'Amount' => '825'),
            148 => array('Associate' => '18G100321N', 'Salary' => '18451', 'Amount' => '831'),
            149 => array('Associate' => '18G100325N', 'Salary' => '18388', 'Amount' => '827'),
            150 => array('Associate' => '18G100319N', 'Salary' => '18774', 'Amount' => '847'),
            151 => array('Associate' => '18G100331N', 'Salary' => '18444', 'Amount' => '830'),
            152 => array('Associate' => '18G100327N', 'Salary' => '18892', 'Amount' => '853'),
            153 => array('Associate' => '96F100309N', 'Salary' => '16734', 'Amount' => '745'),
            154 => array('Associate' => '99E100323N', 'Salary' => '17128', 'Amount' => '916'),
            155 => array('Associate' => '99G100314N', 'Salary' => '17128', 'Amount' => '916'),
            156 => array('Associate' => '99K100342N', 'Salary' => '15133', 'Amount' => '930'),
            157 => array('Associate' => '99L100351N', 'Salary' => '17128', 'Amount' => '764'),
            158 => array('Associate' => '04E101328N', 'Salary' => '10116', 'Amount' => '414'),
            159 => array('Associate' => '05A101346N', 'Salary' => '10116', 'Amount' => '414'),
            160 => array('Associate' => '06H101366N', 'Salary' => '10116', 'Amount' => '414'),
            161 => array('Associate' => '08A101341N', 'Salary' => '10116', 'Amount' => '414'),
            162 => array('Associate' => '08E101354N', 'Salary' => '10116', 'Amount' => '414'),
            163 => array('Associate' => '11L101349N', 'Salary' => '10116', 'Amount' => '414'),
            164 => array('Associate' => '11L101342N', 'Salary' => '10116', 'Amount' => '414'),
            165 => array('Associate' => '12H101352N', 'Salary' => '10116', 'Amount' => '414'),
            166 => array('Associate' => '12J101351N', 'Salary' => '10116', 'Amount' => '414'),
            167 => array('Associate' => '13B101353N', 'Salary' => '10116', 'Amount' => '414'),
            168 => array('Associate' => '15L101334N', 'Salary' => '10116', 'Amount' => '414'),
            169 => array('Associate' => '16K101336N', 'Salary' => '10116', 'Amount' => '414'),
            170 => array('Associate' => '17E101361N', 'Salary' => '10116', 'Amount' => '414'),
            171 => array('Associate' => '17J101360N', 'Salary' => '10116', 'Amount' => '414'),
            172 => array('Associate' => '17J101365N', 'Salary' => '10116', 'Amount' => '414'),
            173 => array('Associate' => '17K101337N', 'Salary' => '10116', 'Amount' => '414'),
            174 => array('Associate' => '17L101331N', 'Salary' => '10116', 'Amount' => '414'),
            175 => array('Associate' => '17M101344N', 'Salary' => '10116', 'Amount' => '414'),
            176 => array('Associate' => '18A101350N', 'Salary' => '10116', 'Amount' => '414'),
            177 => array('Associate' => '18A101340N', 'Salary' => '10116', 'Amount' => '414'),
            178 => array('Associate' => '18C101333N', 'Salary' => '10116', 'Amount' => '414'),
            179 => array('Associate' => '18D101368N', 'Salary' => '10116', 'Amount' => '414'),
            180 => array('Associate' => '18G101349N', 'Salary' => '10142', 'Amount' => '415'),
            181 => array('Associate' => '18H101367N', 'Salary' => '10116', 'Amount' => '414'),
            182 => array('Associate' => '20M108807N', 'Salary' => '8800', 'Amount' => '700'),
            183 => array('Associate' => '20M108619N', 'Salary' => '8800', 'Amount' => '348'),
            184 => array('Associate' => '04G101343N', 'Salary' => '10116', 'Amount' => '414'),
            185 => array('Associate' => '10F065027K', 'Salary' => '10116', 'Amount' => '414'),
            186 => array('Associate' => '10G101369N', 'Salary' => '10116', 'Amount' => '414'),
            187 => array('Associate' => '14J065022K', 'Salary' => '10116', 'Amount' => '414'),
            188 => array('Associate' => '16C065019K', 'Salary' => '10116', 'Amount' => '550'),
            189 => array('Associate' => '16D065023K', 'Salary' => '10116', 'Amount' => '414'),
            190 => array('Associate' => '16G065032K', 'Salary' => '10116', 'Amount' => '414'),
            191 => array('Associate' => '17F065029K', 'Salary' => '10116', 'Amount' => '414'),
            192 => array('Associate' => '18F065026K', 'Salary' => '10116', 'Amount' => '414'),
            193 => array('Associate' => '18G065020K', 'Salary' => '10116', 'Amount' => '414'),
            194 => array('Associate' => '18L065018K', 'Salary' => '10116', 'Amount' => '414'),
            195 => array('Associate' => '04F101937N', 'Salary' => '10084', 'Amount' => '658'),
            196 => array('Associate' => '09E101900N', 'Salary' => '9094', 'Amount' => '363'),
            197 => array('Associate' => '10K101907N', 'Salary' => '9094', 'Amount' => '363'),
            198 => array('Associate' => '11L101887N', 'Salary' => '9315', 'Amount' => '374'),
            199 => array('Associate' => '12F101899N', 'Salary' => '9199', 'Amount' => '368'),
            200 => array('Associate' => '12F101897N', 'Salary' => '9094', 'Amount' => '363'),
            201 => array('Associate' => '12F102016N', 'Salary' => '8631', 'Amount' => '340'),
            202 => array('Associate' => '13B101971N', 'Salary' => '8631', 'Amount' => '340'),
            203 => array('Associate' => '13H101894N', 'Salary' => '9199', 'Amount' => '368'),
            204 => array('Associate' => '14K101909N', 'Salary' => '9199', 'Amount' => '368'),
            205 => array('Associate' => '15A100209N', 'Salary' => '8631', 'Amount' => '340'),
            206 => array('Associate' => '17A101893N', 'Salary' => '9094', 'Amount' => '363'),
            207 => array('Associate' => '17J101964N', 'Salary' => '9094', 'Amount' => '363'),
            208 => array('Associate' => '17J101905N', 'Salary' => '9094', 'Amount' => '363'),
            209 => array('Associate' => '18A101987N', 'Salary' => '9094', 'Amount' => '363'),
            210 => array('Associate' => '18B101921N', 'Salary' => '9094', 'Amount' => '363'),
            211 => array('Associate' => '18B101879N', 'Salary' => '9094', 'Amount' => '363'),
            212 => array('Associate' => '18C102010N', 'Salary' => '9094', 'Amount' => '363'),
            213 => array('Associate' => '18G101982N', 'Salary' => '9658', 'Amount' => '542'),
            214 => array('Associate' => '18J101991N', 'Salary' => '8831', 'Amount' => '350'),
            215 => array('Associate' => '18K101958N', 'Salary' => '9094', 'Amount' => '363'),
            216 => array('Associate' => '20M108736N', 'Salary' => '8600', 'Amount' => '338'),
            217 => array('Associate' => '18F108744N', 'Salary' => '9500', 'Amount' => '383'),
            218 => array('Associate' => '02G101592N', 'Salary' => '10442', 'Amount' => '530'),
            219 => array('Associate' => '04K101582N', 'Salary' => '10116', 'Amount' => '414'),
            220 => array('Associate' => '08A101585N', 'Salary' => '10442', 'Amount' => '530'),
            221 => array('Associate' => '12L101590N', 'Salary' => '10274', 'Amount' => '526'),
            222 => array('Associate' => '12L101589N', 'Salary' => '10494', 'Amount' => '506'),
            223 => array('Associate' => '13G101619N', 'Salary' => '10116', 'Amount' => '414'),
            224 => array('Associate' => '15L101598N', 'Salary' => '10116', 'Amount' => '414'),
            225 => array('Associate' => '16K101623N', 'Salary' => '10116', 'Amount' => '414'),
            226 => array('Associate' => '16M101601N', 'Salary' => '10116', 'Amount' => '414'),
            227 => array('Associate' => '17E101599N', 'Salary' => '10116', 'Amount' => '414'),
            228 => array('Associate' => '17J101603N', 'Salary' => '10116', 'Amount' => '414'),
            229 => array('Associate' => '17L101584N', 'Salary' => '10116', 'Amount' => '414'),
            230 => array('Associate' => '17L101594N', 'Salary' => '10116', 'Amount' => '414'),
            231 => array('Associate' => '17M101588N', 'Salary' => '10116', 'Amount' => '414'),
            232 => array('Associate' => '17M101595N', 'Salary' => '10116', 'Amount' => '414'),
            233 => array('Associate' => '18C101587N', 'Salary' => '10116', 'Amount' => '414'),
            234 => array('Associate' => '18D101643N', 'Salary' => '9723', 'Amount' => '394'),
            235 => array('Associate' => '18D101580N', 'Salary' => '10221', 'Amount' => '519'),
            236 => array('Associate' => '18D101609N', 'Salary' => '10116', 'Amount' => '414'),
            237 => array('Associate' => '01J101705N', 'Salary' => '10337', 'Amount' => '425'),
            238 => array('Associate' => '06A100999N', 'Salary' => '10116', 'Amount' => '414'),
            239 => array('Associate' => '06F101714N', 'Salary' => '10337', 'Amount' => '425'),
            240 => array('Associate' => '08A101719N', 'Salary' => '10337', 'Amount' => '425'),
            241 => array('Associate' => '12A101630N', 'Salary' => '9094', 'Amount' => '363'),
            242 => array('Associate' => '12J101658N', 'Salary' => '9723', 'Amount' => '394'),
            243 => array('Associate' => '15K101622N', 'Salary' => '9094', 'Amount' => '363'),
            244 => array('Associate' => '15K101613N', 'Salary' => '9094', 'Amount' => '363'),
            245 => array('Associate' => '15M101712N', 'Salary' => '10116', 'Amount' => '414'),
            246 => array('Associate' => '16J101664N', 'Salary' => '9596', 'Amount' => '688'),
            247 => array('Associate' => '16J101656N', 'Salary' => '9596', 'Amount' => '388'),
            248 => array('Associate' => '17C101620N', 'Salary' => '9094', 'Amount' => '363'),
            249 => array('Associate' => '17G101611N', 'Salary' => '9094', 'Amount' => '363'),
            250 => array('Associate' => '17J101843N', 'Salary' => '8749', 'Amount' => '345'),
            251 => array('Associate' => '18A101614N', 'Salary' => '9094', 'Amount' => '363'),
            252 => array('Associate' => '18D101801N', 'Salary' => '8749', 'Amount' => '345'),
            253 => array('Associate' => '20M108577N', 'Salary' => '8500', 'Amount' => '333'),
            254 => array('Associate' => '20M108828N', 'Salary' => '9200', 'Amount' => '368'),
            255 => array('Associate' => '94F101708N', 'Salary' => '10337', 'Amount' => '425'),
            256 => array('Associate' => '00B101794N', 'Salary' => '8631', 'Amount' => '340'),
            257 => array('Associate' => '01D101784N', 'Salary' => '8631', 'Amount' => '340'),
            258 => array('Associate' => '02G101772N', 'Salary' => '8631', 'Amount' => '340'),
            259 => array('Associate' => '02H101779N', 'Salary' => '8631', 'Amount' => '340'),
            260 => array('Associate' => '02K101793N', 'Salary' => '8631', 'Amount' => '340'),
            261 => array('Associate' => '05E101839N', 'Salary' => '8631', 'Amount' => '340'),
            262 => array('Associate' => '05M101845N', 'Salary' => '8631', 'Amount' => '340'),
            263 => array('Associate' => '08B101788N', 'Salary' => '8631', 'Amount' => '340'),
            264 => array('Associate' => '10M101753N', 'Salary' => '8631', 'Amount' => '340'),
            265 => array('Associate' => '10M101820N', 'Salary' => '8631', 'Amount' => '340'),
            266 => array('Associate' => '11A101836N', 'Salary' => '8631', 'Amount' => '340'),
            267 => array('Associate' => '11C101834N', 'Salary' => '8631', 'Amount' => '340'),
            268 => array('Associate' => '11C101748N', 'Salary' => '8631', 'Amount' => '340'),
            269 => array('Associate' => '11G101833N', 'Salary' => '8631', 'Amount' => '340'),
            270 => array('Associate' => '11L101825N', 'Salary' => '8631', 'Amount' => '340'),
            271 => array('Associate' => '11M101711N', 'Salary' => '8631', 'Amount' => '340'),
            272 => array('Associate' => '12B101849N', 'Salary' => '8631', 'Amount' => '340'),
            273 => array('Associate' => '12C101840N', 'Salary' => '8631', 'Amount' => '340'),
            274 => array('Associate' => '12D101804N', 'Salary' => '8631', 'Amount' => '340'),
            275 => array('Associate' => '12G101812N', 'Salary' => '8631', 'Amount' => '340'),
            276 => array('Associate' => '13D101807N', 'Salary' => '8631', 'Amount' => '340'),
            277 => array('Associate' => '13H101715N', 'Salary' => '8631', 'Amount' => '340'),
            278 => array('Associate' => '13H101832N', 'Salary' => '8631', 'Amount' => '340'),
            279 => array('Associate' => '15A101806N', 'Salary' => '8631', 'Amount' => '340'),
            280 => array('Associate' => '15A101728N', 'Salary' => '8631', 'Amount' => '340'),
            281 => array('Associate' => '15E101848N', 'Salary' => '8631', 'Amount' => '340'),
            282 => array('Associate' => '15F101721N', 'Salary' => '8631', 'Amount' => '340'),
            283 => array('Associate' => '15K101819N', 'Salary' => '8631', 'Amount' => '340'),
            284 => array('Associate' => '15K101816N', 'Salary' => '8631', 'Amount' => '340'),
            285 => array('Associate' => '15K101725N', 'Salary' => '8631', 'Amount' => '340'),
            286 => array('Associate' => '15L101796N', 'Salary' => '8631', 'Amount' => '340'),
            287 => array('Associate' => '15L101778N', 'Salary' => '8631', 'Amount' => '340'),
            288 => array('Associate' => '15M101770N', 'Salary' => '8631', 'Amount' => '340'),
            289 => array('Associate' => '16E101776N', 'Salary' => '8631', 'Amount' => '340'),
            290 => array('Associate' => '16K101810N', 'Salary' => '8631', 'Amount' => '340'),
            291 => array('Associate' => '17G101713N', 'Salary' => '8631', 'Amount' => '340'),
            292 => array('Associate' => '17J101831N', 'Salary' => '8631', 'Amount' => '340'),
            293 => array('Associate' => '17J101851N', 'Salary' => '8631', 'Amount' => '340'),
            294 => array('Associate' => '17J101830N', 'Salary' => '8631', 'Amount' => '340'),
            295 => array('Associate' => '17L101746N', 'Salary' => '8631', 'Amount' => '340'),
            296 => array('Associate' => '17L101811N', 'Salary' => '8631', 'Amount' => '340'),
            297 => array('Associate' => '17L105527N', 'Salary' => '8631', 'Amount' => '340'),
            298 => array('Associate' => '18A101847N', 'Salary' => '8631', 'Amount' => '340'),
            299 => array('Associate' => '18B101744N', 'Salary' => '8631', 'Amount' => '340'),
            300 => array('Associate' => '18C101731N', 'Salary' => '8631', 'Amount' => '340'),
            301 => array('Associate' => '18C106518N', 'Salary' => '8631', 'Amount' => '340'),
            302 => array('Associate' => '18D101838N', 'Salary' => '8631', 'Amount' => '340'),
            303 => array('Associate' => '18E101768N', 'Salary' => '8631', 'Amount' => '340'),
            304 => array('Associate' => '18G101734N', 'Salary' => '8631', 'Amount' => '340'),
            305 => array('Associate' => '19M106489N', 'Salary' => '8308', 'Amount' => '323'),
            306 => array('Associate' => '20M108750N', 'Salary' => '8200', 'Amount' => '318'),
            307 => array('Associate' => '20M108585N', 'Salary' => '8000', 'Amount' => '308'),
            308 => array('Associate' => '20M108587N', 'Salary' => '8000', 'Amount' => '308'),
            309 => array('Associate' => '00D101591N', 'Salary' => '10665', 'Amount' => '441'),
            310 => array('Associate' => '00E101558N', 'Salary' => '10665', 'Amount' => '441'),
            311 => array('Associate' => '02H101637N', 'Salary' => '9094', 'Amount' => '363'),
            312 => array('Associate' => '03E101555N', 'Salary' => '10665', 'Amount' => '441'),
            313 => array('Associate' => '04G101660N', 'Salary' => '9596', 'Amount' => '388'),
            314 => array('Associate' => '04L101791N', 'Salary' => '9000', 'Amount' => '358'),
            315 => array('Associate' => '05E101564N', 'Salary' => '10665', 'Amount' => '441'),
            316 => array('Associate' => '05K101569N', 'Salary' => '10116', 'Amount' => '414'),
            317 => array('Associate' => '05L101573N', 'Salary' => '10116', 'Amount' => '414'),
            318 => array('Associate' => '06D101574N', 'Salary' => '10116', 'Amount' => '414'),
            319 => array('Associate' => '07F101632N', 'Salary' => '9094', 'Amount' => '363'),
            320 => array('Associate' => '10M101579N', 'Salary' => '10282', 'Amount' => '422'),
            321 => array('Associate' => '11C100966N', 'Salary' => '10116', 'Amount' => '414'),
            322 => array('Associate' => '12F101644N', 'Salary' => '9094', 'Amount' => '363'),
            323 => array('Associate' => '13D101563N', 'Salary' => '10116', 'Amount' => '414'),
            324 => array('Associate' => '13H101751N', 'Salary' => '8749', 'Amount' => '345'),
            325 => array('Associate' => '15F101647N', 'Salary' => '9094', 'Amount' => '363'),
            326 => array('Associate' => '15G101571N', 'Salary' => '10282', 'Amount' => '422'),
            327 => array('Associate' => '15H101568N', 'Salary' => '10282', 'Amount' => '422'),
            328 => array('Associate' => '15K101567N', 'Salary' => '10282', 'Amount' => '422'),
            329 => array('Associate' => '16E101671N', 'Salary' => '9761', 'Amount' => '396'),
            330 => array('Associate' => '16E101621N', 'Salary' => '9094', 'Amount' => '363'),
            331 => array('Associate' => '16J101783N', 'Salary' => '9000', 'Amount' => '358'),
            332 => array('Associate' => '16J101787N', 'Salary' => '9000', 'Amount' => '358'),
            333 => array('Associate' => '16K101626N', 'Salary' => '9094', 'Amount' => '363'),
            334 => array('Associate' => '16K101636N', 'Salary' => '9094', 'Amount' => '363'),
            335 => array('Associate' => '16K101624N', 'Salary' => '9094', 'Amount' => '363'),
            336 => array('Associate' => '16L101673N', 'Salary' => '9761', 'Amount' => '396'),
            337 => array('Associate' => '17A101583N', 'Salary' => '10282', 'Amount' => '422'),
            338 => array('Associate' => '17B101662N', 'Salary' => '9761', 'Amount' => '396'),
            339 => array('Associate' => '17K101775N', 'Salary' => '9000', 'Amount' => '358'),
            340 => array('Associate' => '18A101634N', 'Salary' => '9094', 'Amount' => '363'),
            341 => array('Associate' => '18B101675N', 'Salary' => '9761', 'Amount' => '396'),
            342 => array('Associate' => '18B101668N', 'Salary' => '9761', 'Amount' => '396'),
            343 => array('Associate' => '18B101669N', 'Salary' => '9596', 'Amount' => '388'),
            344 => array('Associate' => '18B101581N', 'Salary' => '10116', 'Amount' => '414'),
            345 => array('Associate' => '18B101854N', 'Salary' => '8749', 'Amount' => '345'),
            346 => array('Associate' => '18C101577N', 'Salary' => '10116', 'Amount' => '414'),
            347 => array('Associate' => '18C101566N', 'Salary' => '10116', 'Amount' => '414'),
            348 => array('Associate' => '18D101777N', 'Salary' => '8749', 'Amount' => '345'),
            349 => array('Associate' => '20M108371N', 'Salary' => '9600', 'Amount' => '388'),
            350 => array('Associate' => '20M108732N', 'Salary' => '9400', 'Amount' => '378'),
            351 => array('Associate' => '20M108752N', 'Salary' => '9500', 'Amount' => '383'),
            352 => array('Associate' => '95L101556N', 'Salary' => '10665', 'Amount' => '441'),
            353 => array('Associate' => '96L101560N', 'Salary' => '10665', 'Amount' => '441'),
            354 => array('Associate' => '98D101561N', 'Salary' => '10665', 'Amount' => '441'),
            355 => array('Associate' => '02K101549N', 'Salary' => '10665', 'Amount' => '441'),
            356 => array('Associate' => '08A101553N', 'Salary' => '10665', 'Amount' => '441'),
            357 => array('Associate' => '09G101696N', 'Salary' => '10116', 'Amount' => '414'),
            358 => array('Associate' => '09L101554N', 'Salary' => '10665', 'Amount' => '441'),
            359 => array('Associate' => '12J101370N', 'Salary' => '10665', 'Amount' => '441'),
            360 => array('Associate' => '12J101562N', 'Salary' => '10665', 'Amount' => '441'),
            361 => array('Associate' => '12L101741N', 'Salary' => '9000', 'Amount' => '558'),
            362 => array('Associate' => '14D101682N', 'Salary' => '10116', 'Amount' => '414'),
            363 => array('Associate' => '14K101690N', 'Salary' => '10116', 'Amount' => '414'),
            364 => array('Associate' => '15D101709N', 'Salary' => '10116', 'Amount' => '614'),
            365 => array('Associate' => '15E101680N', 'Salary' => '10116', 'Amount' => '614'),
            366 => array('Associate' => '15E101667N', 'Salary' => '10116', 'Amount' => '614'),
            367 => array('Associate' => '17E101686N', 'Salary' => '10116', 'Amount' => '614'),
            368 => array('Associate' => '17F101552N', 'Salary' => '10665', 'Amount' => '441'),
            369 => array('Associate' => '17J101679N', 'Salary' => '10116', 'Amount' => '614'),
            370 => array('Associate' => '17K101693N', 'Salary' => '10116', 'Amount' => '614'),
            371 => array('Associate' => '18A101697N', 'Salary' => '10116', 'Amount' => '614'),
            372 => array('Associate' => '18C101688N', 'Salary' => '10116', 'Amount' => '614'),
            373 => array('Associate' => '18G101699N', 'Salary' => '10116', 'Amount' => '414'),
            374 => array('Associate' => '18G101692N', 'Salary' => '10116', 'Amount' => '414'),
            375 => array('Associate' => '18J101700N', 'Salary' => '10116', 'Amount' => '614'),
            376 => array('Associate' => '18J101695N', 'Salary' => '10116', 'Amount' => '414'),
            377 => array('Associate' => '18K101670N', 'Salary' => '10116', 'Amount' => '614'),
            378 => array('Associate' => '19M106585N', 'Salary' => '9800', 'Amount' => '698'),
            379 => array('Associate' => '19M106586N', 'Salary' => '9253', 'Amount' => '771'),
            380 => array('Associate' => '20M108525N', 'Salary' => '8700', 'Amount' => '543'),
            381 => array('Associate' => '20M108532N', 'Salary' => '9000', 'Amount' => '558'),
            382 => array('Associate' => '20M108534N', 'Salary' => '9000', 'Amount' => '558'),
            383 => array('Associate' => '20M108801N', 'Salary' => '8420', 'Amount' => '629'),
            384 => array('Associate' => '16J100095N', 'Salary' => '8962', 'Amount' => '356'),
            385 => array('Associate' => '20M108511N', 'Salary' => '8500', 'Amount' => '333'),
            386 => array('Associate' => '00G100121N', 'Salary' => '8957', 'Amount' => '356'),
            387 => array('Associate' => '03D100125N', 'Salary' => '8962', 'Amount' => '356'),
            388 => array('Associate' => '09J100133N', 'Salary' => '8962', 'Amount' => '356'),
            389 => array('Associate' => '10B100093N', 'Salary' => '8962', 'Amount' => '356'),
            390 => array('Associate' => '10B100076N', 'Salary' => '8962', 'Amount' => '356'),
            391 => array('Associate' => '13H100099N', 'Salary' => '8742', 'Amount' => '345'),
            392 => array('Associate' => '13H100075N', 'Salary' => '8962', 'Amount' => '356'),
            393 => array('Associate' => '16D100130N', 'Salary' => '8962', 'Amount' => '356'),
            394 => array('Associate' => '16M100088N', 'Salary' => '8962', 'Amount' => '356'),
            395 => array('Associate' => '17B100069N', 'Salary' => '8852', 'Amount' => '351'),
            396 => array('Associate' => '17E100128N', 'Salary' => '8962', 'Amount' => '356'),
            397 => array('Associate' => '17M100090N', 'Salary' => '8962', 'Amount' => '356'),
            398 => array('Associate' => '18A100111N', 'Salary' => '8852', 'Amount' => '351'),
            399 => array('Associate' => '18C100085N', 'Salary' => '8962', 'Amount' => '356'),
            400 => array('Associate' => '18C100145N', 'Salary' => '8852', 'Amount' => '351'),
            401 => array('Associate' => '18D100071N', 'Salary' => '8852', 'Amount' => '351'),
            402 => array('Associate' => '18J100115N', 'Salary' => '8796', 'Amount' => '348'),
            403 => array('Associate' => '18J100120N', 'Salary' => '8796', 'Amount' => '348'),
            404 => array('Associate' => '18J100066N', 'Salary' => '8962', 'Amount' => '356'),
            405 => array('Associate' => '20M108509N', 'Salary' => '8430', 'Amount' => '470'),
            406 => array('Associate' => '20M108517N', 'Salary' => '8350', 'Amount' => '550'),
            407 => array('Associate' => '20M108604N', 'Salary' => '8500', 'Amount' => '500'),
            408 => array('Associate' => '20M108490N', 'Salary' => '8350', 'Amount' => '325'),
            409 => array('Associate' => '20M108503N', 'Salary' => '8400', 'Amount' => '328'),
            410 => array('Associate' => '20M108463N', 'Salary' => '8400', 'Amount' => '328'),
            411 => array('Associate' => '20M108514N', 'Salary' => '8450', 'Amount' => '330'),
            412 => array('Associate' => '20M108512N', 'Salary' => '8200', 'Amount' => '318'),
            413 => array('Associate' => '03F100574N', 'Salary' => '10665', 'Amount' => '441'),
            414 => array('Associate' => '09F100490N', 'Salary' => '10665', 'Amount' => '441'),
            415 => array('Associate' => '09M100971N', 'Salary' => '10116', 'Amount' => '414'),
            416 => array('Associate' => '10F100582N', 'Salary' => '10665', 'Amount' => '441'),
            417 => array('Associate' => '12L101037N', 'Salary' => '10116', 'Amount' => '414'),
            418 => array('Associate' => '13B100847N', 'Salary' => '10116', 'Amount' => '414'),
            419 => array('Associate' => '13F100558N', 'Salary' => '10665', 'Amount' => '441'),
            420 => array('Associate' => '15C100478N', 'Salary' => '10665', 'Amount' => '441'),
            421 => array('Associate' => '16D100153N', 'Salary' => '9227', 'Amount' => '369'),
            422 => array('Associate' => '16H100390N', 'Salary' => '10665', 'Amount' => '441'),
            423 => array('Associate' => '16J100887N', 'Salary' => '10245', 'Amount' => '420'),
            424 => array('Associate' => '17A101036N', 'Salary' => '10245', 'Amount' => '520'),
            425 => array('Associate' => '17M100750N', 'Salary' => '10282', 'Amount' => '422'),
            426 => array('Associate' => '17M100730N', 'Salary' => '10116', 'Amount' => '414'),
            427 => array('Associate' => '17M100854N', 'Salary' => '10116', 'Amount' => '414'),
            428 => array('Associate' => '17M100734N', 'Salary' => '10116', 'Amount' => '414'),
            429 => array('Associate' => '17M101194N', 'Salary' => '9778', 'Amount' => '397'),
            430 => array('Associate' => '18A100820N', 'Salary' => '10116', 'Amount' => '414'),
            431 => array('Associate' => '18A101291N', 'Salary' => '9700', 'Amount' => '393'),
            432 => array('Associate' => '18B101032N', 'Salary' => '10282', 'Amount' => '422'),
            433 => array('Associate' => '18B101031N', 'Salary' => '10116', 'Amount' => '414'),
            434 => array('Associate' => '18B101019N', 'Salary' => '10282', 'Amount' => '422'),
            435 => array('Associate' => '18B100976N', 'Salary' => '10116', 'Amount' => '414'),
            436 => array('Associate' => '18B101294N', 'Salary' => '9817', 'Amount' => '399'),
            437 => array('Associate' => '18B100744N', 'Salary' => '10116', 'Amount' => '414'),
            438 => array('Associate' => '18B100712N', 'Salary' => '10250', 'Amount' => '420'),
            439 => array('Associate' => '18B100898N', 'Salary' => '10116', 'Amount' => '414'),
            440 => array('Associate' => '18B100943N', 'Salary' => '10116', 'Amount' => '414'),
            441 => array('Associate' => '18B100882N', 'Salary' => '10116', 'Amount' => '414'),
            442 => array('Associate' => '18B100065N', 'Salary' => '9673', 'Amount' => '392'),
            443 => array('Associate' => '18C100813N', 'Salary' => '10116', 'Amount' => '414'),
            444 => array('Associate' => '18C101298N', 'Salary' => '9962', 'Amount' => '406'),
            445 => array('Associate' => '18C100884N', 'Salary' => '10116', 'Amount' => '414'),
            446 => array('Associate' => '18C100693N', 'Salary' => '10116', 'Amount' => '414'),
            447 => array('Associate' => '18C101257N', 'Salary' => '9778', 'Amount' => '397'),
            448 => array('Associate' => '18G101222N', 'Salary' => '9596', 'Amount' => '488'),
            449 => array('Associate' => '18G101273N', 'Salary' => '9648', 'Amount' => '390'),
            450 => array('Associate' => '18G100900N', 'Salary' => '10116', 'Amount' => '414'),
            451 => array('Associate' => '18J100517N', 'Salary' => '10665', 'Amount' => '441'),
            452 => array('Associate' => '18K100794N', 'Salary' => '10169', 'Amount' => '416'),
            453 => array('Associate' => '18K101246N', 'Salary' => '9596', 'Amount' => '388'),
            454 => array('Associate' => '18K101252N', 'Salary' => '9648', 'Amount' => '390'),
            455 => array('Associate' => '19M106576N', 'Salary' => '9463', 'Amount' => '381'),
            456 => array('Associate' => '19M106559N', 'Salary' => '10290', 'Amount' => '422'),
            457 => array('Associate' => '19M106574N', 'Salary' => '9620', 'Amount' => '489'),
            458 => array('Associate' => '19M106554N', 'Salary' => '10093', 'Amount' => '413'),
            459 => array('Associate' => '19M106555N', 'Salary' => '9725', 'Amount' => '394'),
            460 => array('Associate' => '19M106556N', 'Salary' => '9830', 'Amount' => '399'),
            461 => array('Associate' => '19M106564N', 'Salary' => '10040', 'Amount' => '410'),
            462 => array('Associate' => '19M106566N', 'Salary' => '9830', 'Amount' => '499'),
            463 => array('Associate' => '19M106571N', 'Salary' => '9673', 'Amount' => '392'),
            464 => array('Associate' => '19M106388N', 'Salary' => '9935', 'Amount' => '405'),
            465 => array('Associate' => '19M106461N', 'Salary' => '9883', 'Amount' => '402'),
            466 => array('Associate' => '19M106469N', 'Salary' => '9988', 'Amount' => '407'),
            467 => array('Associate' => '20M108385N', 'Salary' => '10100', 'Amount' => '413'),
            468 => array('Associate' => '20M108626N', 'Salary' => '9600', 'Amount' => '488'),
            469 => array('Associate' => '20M108737N', 'Salary' => '9400', 'Amount' => '500'),
            470 => array('Associate' => '20M108785N', 'Salary' => '9900', 'Amount' => '503'),
            471 => array('Associate' => '20M108305N', 'Salary' => '9850', 'Amount' => '400'),
            472 => array('Associate' => '20M108328N', 'Salary' => '9550', 'Amount' => '385'),
            473 => array('Associate' => '20M108306N', 'Salary' => '9700', 'Amount' => '393'),
            474 => array('Associate' => '20M108311N', 'Salary' => '9400', 'Amount' => '500'),
            475 => array('Associate' => '20M108322N', 'Salary' => '9500', 'Amount' => '383'),
            476 => array('Associate' => '20M108326N', 'Salary' => '9550', 'Amount' => '385'),
            477 => array('Associate' => '20M108313N', 'Salary' => '9500', 'Amount' => '383'),
            478 => array('Associate' => '20M108318N', 'Salary' => '9550', 'Amount' => '385'),
            479 => array('Associate' => '20M108360N', 'Salary' => '9700', 'Amount' => '493'),
            480 => array('Associate' => '20M108355N', 'Salary' => '9700', 'Amount' => '493'),
            481 => array('Associate' => '89M100566N', 'Salary' => '10665', 'Amount' => '441'),
            482 => array('Associate' => '96K101310N', 'Salary' => '9094', 'Amount' => '363'),
            483 => array('Associate' => '97H101306N', 'Salary' => '9094', 'Amount' => '363'),
            484 => array('Associate' => '00D100533N', 'Salary' => '10665', 'Amount' => '441'),
            485 => array('Associate' => '00F100543N', 'Salary' => '10665', 'Amount' => '441'),
            486 => array('Associate' => '00F100529N', 'Salary' => '10665', 'Amount' => '441'),
            487 => array('Associate' => '00G100539N', 'Salary' => '10665', 'Amount' => '441'),
            488 => array('Associate' => '01A101044N', 'Salary' => '10116', 'Amount' => '414'),
            489 => array('Associate' => '01C100542N', 'Salary' => '10665', 'Amount' => '441'),
            490 => array('Associate' => '02E100511N', 'Salary' => '10665', 'Amount' => '441'),
            491 => array('Associate' => '02F100537N', 'Salary' => '10665', 'Amount' => '441'),
            492 => array('Associate' => '02F100508N', 'Salary' => '10665', 'Amount' => '441'),
            493 => array('Associate' => '02K101095N', 'Salary' => '9094', 'Amount' => '363'),
            494 => array('Associate' => '03D100575N', 'Salary' => '10665', 'Amount' => '441'),
            495 => array('Associate' => '03D100564N', 'Salary' => '10665', 'Amount' => '441'),
            496 => array('Associate' => '03G100503N', 'Salary' => '10665', 'Amount' => '441'),
            497 => array('Associate' => '04E100570N', 'Salary' => '10665', 'Amount' => '441'),
            498 => array('Associate' => '04E100956N', 'Salary' => '10116', 'Amount' => '414'),
            499 => array('Associate' => '04E100521N', 'Salary' => '10665', 'Amount' => '441'),
            500 => array('Associate' => '04E101011N', 'Salary' => '10116', 'Amount' => '414'),
            501 => array('Associate' => '04F100547N', 'Salary' => '10665', 'Amount' => '441'),
            502 => array('Associate' => '04F100953N', 'Salary' => '10116', 'Amount' => '414'),
            503 => array('Associate' => '04J100597N', 'Salary' => '10665', 'Amount' => '441'),
            504 => array('Associate' => '05A100510N', 'Salary' => '10665', 'Amount' => '441'),
            505 => array('Associate' => '05E100587N', 'Salary' => '10665', 'Amount' => '441'),
            506 => array('Associate' => '05E100600N', 'Salary' => '10665', 'Amount' => '441'),
            507 => array('Associate' => '06B100576N', 'Salary' => '10665', 'Amount' => '441'),
            508 => array('Associate' => '06C100599N', 'Salary' => '10665', 'Amount' => '441'),
            509 => array('Associate' => '06C100800N', 'Salary' => '10116', 'Amount' => '584'),
            510 => array('Associate' => '06D100512N', 'Salary' => '10665', 'Amount' => '441'),
            511 => array('Associate' => '06E100519N', 'Salary' => '10665', 'Amount' => '441'),
            512 => array('Associate' => '06F100960N', 'Salary' => '10116', 'Amount' => '414'),
            513 => array('Associate' => '06F100596N', 'Salary' => '10665', 'Amount' => '441'),
            514 => array('Associate' => '07B100967N', 'Salary' => '10116', 'Amount' => '414'),
            515 => array('Associate' => '08A100516N', 'Salary' => '10665', 'Amount' => '441'),
            516 => array('Associate' => '08A101065N', 'Salary' => '10116', 'Amount' => '414'),
            517 => array('Associate' => '08A100523N', 'Salary' => '10665', 'Amount' => '441'),
            518 => array('Associate' => '08B100527N', 'Salary' => '10665', 'Amount' => '441'),
            519 => array('Associate' => '08B100569N', 'Salary' => '10665', 'Amount' => '441'),
            520 => array('Associate' => '08E100562N', 'Salary' => '10665', 'Amount' => '441'),
            521 => array('Associate' => '09B100937N', 'Salary' => '10116', 'Amount' => '414'),
            522 => array('Associate' => '09F100551N', 'Salary' => '10665', 'Amount' => '441'),
            523 => array('Associate' => '09K100586N', 'Salary' => '10665', 'Amount' => '441'),
            524 => array('Associate' => '09M100958N', 'Salary' => '10116', 'Amount' => '414'),
            525 => array('Associate' => '09M100842N', 'Salary' => '10116', 'Amount' => '414'),
            526 => array('Associate' => '09M106154N', 'Salary' => '10665', 'Amount' => '441'),
            527 => array('Associate' => '09M100897N', 'Salary' => '10116', 'Amount' => '584'),
            528 => array('Associate' => '09M100466N', 'Salary' => '10665', 'Amount' => '441'),
            529 => array('Associate' => '09M101063N', 'Salary' => '10116', 'Amount' => '414'),
            530 => array('Associate' => '09M100420N', 'Salary' => '10665', 'Amount' => '441'),
            531 => array('Associate' => '09M100985N', 'Salary' => '10116', 'Amount' => '414'),
            532 => array('Associate' => '09M100488N', 'Salary' => '10665', 'Amount' => '441'),
            533 => array('Associate' => '10A101107N', 'Salary' => '9094', 'Amount' => '363'),
            534 => array('Associate' => '10B100896N', 'Salary' => '10116', 'Amount' => '414'),
            535 => array('Associate' => '10B100464N', 'Salary' => '10665', 'Amount' => '441'),
            536 => array('Associate' => '10B100470N', 'Salary' => '10665', 'Amount' => '441'),
            537 => array('Associate' => '10C100560N', 'Salary' => '10665', 'Amount' => '441'),
            538 => array('Associate' => '10C100951N', 'Salary' => '10116', 'Amount' => '414'),
            539 => array('Associate' => '10C100458N', 'Salary' => '10665', 'Amount' => '441'),
            540 => array('Associate' => '10C100428N', 'Salary' => '10665', 'Amount' => '441'),
            541 => array('Associate' => '10G100595N', 'Salary' => '10665', 'Amount' => '441'),
            542 => array('Associate' => '10J100427N', 'Salary' => '10665', 'Amount' => '441'),
            543 => array('Associate' => '10J100907N', 'Salary' => '10116', 'Amount' => '414'),
            544 => array('Associate' => '10J100785N', 'Salary' => '10116', 'Amount' => '414'),
            545 => array('Associate' => '10M100481N', 'Salary' => '10665', 'Amount' => '441'),
            546 => array('Associate' => '11A100451N', 'Salary' => '10665', 'Amount' => '441'),
            547 => array('Associate' => '11A100875N', 'Salary' => '10116', 'Amount' => '414'),
            548 => array('Associate' => '11A106098N', 'Salary' => '10116', 'Amount' => '414'),
            549 => array('Associate' => '11A100890N', 'Salary' => '10116', 'Amount' => '414'),
            550 => array('Associate' => '11A100456N', 'Salary' => '10665', 'Amount' => '441'),
            551 => array('Associate' => '11B101018N', 'Salary' => '10116', 'Amount' => '414'),
            552 => array('Associate' => '11B100439N', 'Salary' => '10665', 'Amount' => '441'),
            553 => array('Associate' => '11B101302N', 'Salary' => '9954', 'Amount' => '406'),
            554 => array('Associate' => '11C100781N', 'Salary' => '10116', 'Amount' => '414'),
            555 => array('Associate' => '11D100585N', 'Salary' => '10665', 'Amount' => '441'),
            556 => array('Associate' => '11D100977N', 'Salary' => '10116', 'Amount' => '414'),
            557 => array('Associate' => '11D106072N', 'Salary' => '10665', 'Amount' => '441'),
            558 => array('Associate' => '11E100431N', 'Salary' => '10665', 'Amount' => '441'),
            559 => array('Associate' => '11G101017N', 'Salary' => '10116', 'Amount' => '414'),
            560 => array('Associate' => '11J100911N', 'Salary' => '10245', 'Amount' => '705'),
            561 => array('Associate' => '11J101040N', 'Salary' => '10116', 'Amount' => '414'),
            562 => array('Associate' => '11J106383N', 'Salary' => '10665', 'Amount' => '441'),
            563 => array('Associate' => '11J100824N', 'Salary' => '10116', 'Amount' => '414'),
            564 => array('Associate' => '11K100437N', 'Salary' => '10665', 'Amount' => '441'),
            565 => array('Associate' => '11L100978N', 'Salary' => '10116', 'Amount' => '414'),
            566 => array('Associate' => '11L100831N', 'Salary' => '10116', 'Amount' => '414'),
            567 => array('Associate' => '11L100825N', 'Salary' => '10116', 'Amount' => '414'),
            568 => array('Associate' => '11M106153N', 'Salary' => '10665', 'Amount' => '441'),
            569 => array('Associate' => '11M100419N', 'Salary' => '10665', 'Amount' => '441'),
            570 => array('Associate' => '11M100403N', 'Salary' => '10665', 'Amount' => '441'),
            571 => array('Associate' => '11M100391N', 'Salary' => '10665', 'Amount' => '441'),
            572 => array('Associate' => '12A100654N', 'Salary' => '10116', 'Amount' => '414'),
            573 => array('Associate' => '12A100723N', 'Salary' => '10337', 'Amount' => '425'),
            574 => array('Associate' => '12A100856N', 'Salary' => '10116', 'Amount' => '414'),
            575 => array('Associate' => '12A100758N', 'Salary' => '10116', 'Amount' => '414'),
            576 => array('Associate' => '12A100696N', 'Salary' => '10116', 'Amount' => '414'),
            577 => array('Associate' => '12C100704N', 'Salary' => '10116', 'Amount' => '414'),
            578 => array('Associate' => '12D100567N', 'Salary' => '10665', 'Amount' => '441'),
            579 => array('Associate' => '12E100819N', 'Salary' => '10116', 'Amount' => '414'),
            580 => array('Associate' => '12F100996N', 'Salary' => '10116', 'Amount' => '414'),
            581 => array('Associate' => '12F101013N', 'Salary' => '10116', 'Amount' => '414'),
            582 => array('Associate' => '12F101005N', 'Salary' => '10116', 'Amount' => '414'),
            583 => array('Associate' => '12G100409N', 'Salary' => '10665', 'Amount' => '441'),
            584 => array('Associate' => '12L100700N', 'Salary' => '10116', 'Amount' => '414'),
            585 => array('Associate' => '12L100417N', 'Salary' => '10665', 'Amount' => '441'),
            586 => array('Associate' => '12L101006N', 'Salary' => '10116', 'Amount' => '414'),
            587 => array('Associate' => '12L100686N', 'Salary' => '10116', 'Amount' => '414'),
            588 => array('Associate' => '12L101043N', 'Salary' => '10116', 'Amount' => '414'),
            589 => array('Associate' => '12L100557N', 'Salary' => '10665', 'Amount' => '441'),
            590 => array('Associate' => '12L100779N', 'Salary' => '10282', 'Amount' => '422'),
            591 => array('Associate' => '12L100863N', 'Salary' => '10245', 'Amount' => '420'),
            592 => array('Associate' => '12L101283N', 'Salary' => '9596', 'Amount' => '388'),
            593 => array('Associate' => '12M100702N', 'Salary' => '10116', 'Amount' => '414'),
            594 => array('Associate' => '12M100998N', 'Salary' => '10116', 'Amount' => '414'),
            595 => array('Associate' => '13A100945N', 'Salary' => '10116', 'Amount' => '414'),
            596 => array('Associate' => '13A100422N', 'Salary' => '10665', 'Amount' => '441'),
            597 => array('Associate' => '13A100406N', 'Salary' => '10665', 'Amount' => '441'),
            598 => array('Associate' => '13A100581N', 'Salary' => '10665', 'Amount' => '441'),
            599 => array('Associate' => '13A100959N', 'Salary' => '10116', 'Amount' => '414'),
            600 => array('Associate' => '13A100798N', 'Salary' => '10116', 'Amount' => '414'),
            601 => array('Associate' => '13B100862N', 'Salary' => '10116', 'Amount' => '414'),
            602 => array('Associate' => '13B100436N', 'Salary' => '10665', 'Amount' => '441'),
            603 => array('Associate' => '13C100493N', 'Salary' => '10665', 'Amount' => '441'),
            604 => array('Associate' => '13C100770N', 'Salary' => '10245', 'Amount' => '420'),
            605 => array('Associate' => '13C101001N', 'Salary' => '10245', 'Amount' => '420'),
            606 => array('Associate' => '13C100074N', 'Salary' => '8962', 'Amount' => '356'),
            607 => array('Associate' => '13D101296N', 'Salary' => '9761', 'Amount' => '396'),
            608 => array('Associate' => '13D100861N', 'Salary' => '10116', 'Amount' => '414'),
            609 => array('Associate' => '13D100580N', 'Salary' => '10665', 'Amount' => '441'),
            610 => array('Associate' => '13E100927N', 'Salary' => '10116', 'Amount' => '414'),
            611 => array('Associate' => '13F101247N', 'Salary' => '9596', 'Amount' => '388'),
            612 => array('Associate' => '13F100923N', 'Salary' => '10116', 'Amount' => '414'),
            613 => array('Associate' => '13F100689N', 'Salary' => '10116', 'Amount' => '414'),
            614 => array('Associate' => '13H100415N', 'Salary' => '10665', 'Amount' => '441'),
            615 => array('Associate' => '13K100509N', 'Salary' => '10665', 'Amount' => '441'),
            616 => array('Associate' => '13K101280N', 'Salary' => '9596', 'Amount' => '388'),
            617 => array('Associate' => '13K100987N', 'Salary' => '10116', 'Amount' => '414'),
            618 => array('Associate' => '13L100471N', 'Salary' => '10665', 'Amount' => '441'),
            619 => array('Associate' => '13L101262N', 'Salary' => '9723', 'Amount' => '394'),
            620 => array('Associate' => '13L101264N', 'Salary' => '9596', 'Amount' => '388'),
            621 => array('Associate' => '13L100866N', 'Salary' => '10116', 'Amount' => '414'),
            622 => array('Associate' => '13L100434N', 'Salary' => '10665', 'Amount' => '441'),
            623 => array('Associate' => '14A100457N', 'Salary' => '10665', 'Amount' => '441'),
            624 => array('Associate' => '14A100909N', 'Salary' => '10245', 'Amount' => '420'),
            625 => array('Associate' => '14A100906N', 'Salary' => '10116', 'Amount' => '414'),
            626 => array('Associate' => '14H101301N', 'Salary' => '10245', 'Amount' => '420'),
            627 => array('Associate' => '14K100446N', 'Salary' => '10665', 'Amount' => '441'),
            628 => array('Associate' => '14K100889N', 'Salary' => '10116', 'Amount' => '414'),
            629 => array('Associate' => '14K100435N', 'Salary' => '10665', 'Amount' => '441'),
            630 => array('Associate' => '14K100806N', 'Salary' => '10116', 'Amount' => '414'),
            631 => array('Associate' => '14K100891N', 'Salary' => '10245', 'Amount' => '420'),
            632 => array('Associate' => '14K100929N', 'Salary' => '10116', 'Amount' => '414'),
            633 => array('Associate' => '14K100934N', 'Salary' => '10116', 'Amount' => '414'),
            634 => array('Associate' => '14L100691N', 'Salary' => '10116', 'Amount' => '414'),
            635 => array('Associate' => '14M100520N', 'Salary' => '10665', 'Amount' => '441'),
            636 => array('Associate' => '14M100804N', 'Salary' => '10116', 'Amount' => '414'),
            637 => array('Associate' => '14M100455N', 'Salary' => '10665', 'Amount' => '441'),
            638 => array('Associate' => '15A100810N', 'Salary' => '10116', 'Amount' => '414'),
            639 => array('Associate' => '15A100920N', 'Salary' => '10116', 'Amount' => '414'),
            640 => array('Associate' => '15A100948N', 'Salary' => '10282', 'Amount' => '422'),
            641 => array('Associate' => '15A101045N', 'Salary' => '10173', 'Amount' => '417'),
            642 => array('Associate' => '15A100931N', 'Salary' => '10337', 'Amount' => '425'),
            643 => array('Associate' => '15A100903N', 'Salary' => '10116', 'Amount' => '414'),
            644 => array('Associate' => '15B100389N', 'Salary' => '10665', 'Amount' => '441'),
            645 => array('Associate' => '15B100706N', 'Salary' => '10337', 'Amount' => '425'),
            646 => array('Associate' => '15B100829N', 'Salary' => '10116', 'Amount' => '414'),
            647 => array('Associate' => '15C100764N', 'Salary' => '10245', 'Amount' => '420'),
            648 => array('Associate' => '15C100387N', 'Salary' => '10665', 'Amount' => '441'),
            649 => array('Associate' => '15C100763N', 'Salary' => '10116', 'Amount' => '414'),
            650 => array('Associate' => '15C100880N', 'Salary' => '10116', 'Amount' => '414'),
            651 => array('Associate' => '15D100398N', 'Salary' => '10665', 'Amount' => '441'),
            652 => array('Associate' => '15D100913N', 'Salary' => '10116', 'Amount' => '414'),
            653 => array('Associate' => '15E100940N', 'Salary' => '10116', 'Amount' => '414'),
            654 => array('Associate' => '15E101022N', 'Salary' => '10116', 'Amount' => '414'),
            655 => array('Associate' => '15F100432N', 'Salary' => '10665', 'Amount' => '441'),
            656 => array('Associate' => '15F101128N', 'Salary' => '9722', 'Amount' => '394'),
            657 => array('Associate' => '15J100769N', 'Salary' => '10116', 'Amount' => '414'),
            658 => array('Associate' => '15K100591N', 'Salary' => '10665', 'Amount' => '441'),
            659 => array('Associate' => '15K100553N', 'Salary' => '10665', 'Amount' => '441'),
            660 => array('Associate' => '15L101274N', 'Salary' => '9761', 'Amount' => '396'),
            661 => array('Associate' => '15M101236N', 'Salary' => '9723', 'Amount' => '394'),
            662 => array('Associate' => '15M101240N', 'Salary' => '9761', 'Amount' => '396'),
            663 => array('Associate' => '15M101904N', 'Salary' => '9094', 'Amount' => '363'),
            664 => array('Associate' => '16A100805N', 'Salary' => '10116', 'Amount' => '414'),
            665 => array('Associate' => '16A100777N', 'Salary' => '10116', 'Amount' => '414'),
            666 => array('Associate' => '16A100651N', 'Salary' => '10116', 'Amount' => '414'),
            667 => array('Associate' => '16A101004N', 'Salary' => '10245', 'Amount' => '420'),
            668 => array('Associate' => '16B100713N', 'Salary' => '10116', 'Amount' => '414'),
            669 => array('Associate' => '16B101250N', 'Salary' => '9723', 'Amount' => '394'),
            670 => array('Associate' => '16B100933N', 'Salary' => '10282', 'Amount' => '422'),
            671 => array('Associate' => '16C100910N', 'Salary' => '10305', 'Amount' => '423'),
            672 => array('Associate' => '16C101012N', 'Salary' => '10116', 'Amount' => '414'),
            673 => array('Associate' => '16C101289N', 'Salary' => '9596', 'Amount' => '388'),
            674 => array('Associate' => '16C100395N', 'Salary' => '10665', 'Amount' => '441'),
            675 => array('Associate' => '16D100986N', 'Salary' => '10116', 'Amount' => '414'),
            676 => array('Associate' => '16D100484N', 'Salary' => '10665', 'Amount' => '441'),
            677 => array('Associate' => '16D100767N', 'Salary' => '10116', 'Amount' => '414'),
            678 => array('Associate' => '16D100498N', 'Salary' => '10665', 'Amount' => '441'),
            679 => array('Associate' => '16D101224N', 'Salary' => '9596', 'Amount' => '388'),
            680 => array('Associate' => '16G100878N', 'Salary' => '10116', 'Amount' => '414'),
            681 => array('Associate' => '16G101254N', 'Salary' => '9761', 'Amount' => '396'),
            682 => array('Associate' => '16H100957N', 'Salary' => '10116', 'Amount' => '414'),
            683 => array('Associate' => '16H100864N', 'Salary' => '10245', 'Amount' => '420'),
            684 => array('Associate' => '16H101016N', 'Salary' => '10116', 'Amount' => '414'),
            685 => array('Associate' => '16K100426N', 'Salary' => '10665', 'Amount' => '441'),
            686 => array('Associate' => '16K100448N', 'Salary' => '10665', 'Amount' => '441'),
            687 => array('Associate' => '16K100755N', 'Salary' => '10116', 'Amount' => '414'),
            688 => array('Associate' => '16K100482N', 'Salary' => '10665', 'Amount' => '441'),
            689 => array('Associate' => '16K100886N', 'Salary' => '10116', 'Amount' => '414'),
            690 => array('Associate' => '16L100716N', 'Salary' => '10116', 'Amount' => '414'),
            691 => array('Associate' => '16L100384N', 'Salary' => '10665', 'Amount' => '441'),
            692 => array('Associate' => '16L100396N', 'Salary' => '10665', 'Amount' => '441'),
            693 => array('Associate' => '16M100392N', 'Salary' => '10665', 'Amount' => '441'),
            694 => array('Associate' => '16M100710N', 'Salary' => '10116', 'Amount' => '414'),
            695 => array('Associate' => '16M100708N', 'Salary' => '10116', 'Amount' => '414'),
            696 => array('Associate' => '16M106540N', 'Salary' => '10665', 'Amount' => '441'),
            697 => array('Associate' => '16M101020N', 'Salary' => '10245', 'Amount' => '420'),
            698 => array('Associate' => '17A100853N', 'Salary' => '10116', 'Amount' => '414'),
            699 => array('Associate' => '17A100565N', 'Salary' => '10665', 'Amount' => '441'),
            700 => array('Associate' => '17A101007N', 'Salary' => '10116', 'Amount' => '584'),
            701 => array('Associate' => '17A100997N', 'Salary' => '10116', 'Amount' => '414'),
            702 => array('Associate' => '17A100709N', 'Salary' => '10116', 'Amount' => '414'),
            703 => array('Associate' => '17A100942N', 'Salary' => '10282', 'Amount' => '422'),
            704 => array('Associate' => '17A100859N', 'Salary' => '10116', 'Amount' => '414'),
            705 => array('Associate' => '17A100827N', 'Salary' => '10116', 'Amount' => '414'),
            706 => array('Associate' => '17B100988N', 'Salary' => '10337', 'Amount' => '425'),
            707 => array('Associate' => '17C100917N', 'Salary' => '10116', 'Amount' => '414'),
            708 => array('Associate' => '17C100816N', 'Salary' => '10245', 'Amount' => '420'),
            709 => array('Associate' => '17C100964N', 'Salary' => '10116', 'Amount' => '414'),
            710 => array('Associate' => '17C101255N', 'Salary' => '9723', 'Amount' => '394'),
            711 => array('Associate' => '17D100979N', 'Salary' => '10245', 'Amount' => '620'),
            712 => array('Associate' => '17D100885N', 'Salary' => '10116', 'Amount' => '414'),
            713 => array('Associate' => '17D100524N', 'Salary' => '10665', 'Amount' => '441'),
            714 => array('Associate' => '17D100381N', 'Salary' => '10665', 'Amount' => '441'),
            715 => array('Associate' => '17E100938N', 'Salary' => '10116', 'Amount' => '514'),
            716 => array('Associate' => '17E100443N', 'Salary' => '10665', 'Amount' => '441'),
            717 => array('Associate' => '17G100433N', 'Salary' => '10665', 'Amount' => '441'),
            718 => array('Associate' => '17G100981N', 'Salary' => '10282', 'Amount' => '422'),
            719 => array('Associate' => '17J100736N', 'Salary' => '10282', 'Amount' => '422'),
            720 => array('Associate' => '17J100848N', 'Salary' => '10116', 'Amount' => '584'),
            721 => array('Associate' => '17J100843N', 'Salary' => '10116', 'Amount' => '414'),
            722 => array('Associate' => '17J100899N', 'Salary' => '10116', 'Amount' => '414'),
            723 => array('Associate' => '17J100727N', 'Salary' => '10116', 'Amount' => '414'),
            724 => array('Associate' => '17J100749N', 'Salary' => '10116', 'Amount' => '414'),
            725 => array('Associate' => '17J101139N', 'Salary' => '9094', 'Amount' => '363'),
            726 => array('Associate' => '17K100407N', 'Salary' => '10665', 'Amount' => '441'),
            727 => array('Associate' => '17K100681N', 'Salary' => '10116', 'Amount' => '414'),
            728 => array('Associate' => '17K100668N', 'Salary' => '10245', 'Amount' => '420'),
            729 => array('Associate' => '17K100962N', 'Salary' => '10245', 'Amount' => '620'),
            730 => array('Associate' => '17K101272N', 'Salary' => '9723', 'Amount' => '394'),
            731 => array('Associate' => '17K100500N', 'Salary' => '10665', 'Amount' => '441'),
            732 => array('Associate' => '17K100414N', 'Salary' => '10665', 'Amount' => '441'),
            733 => array('Associate' => '17K100759N', 'Salary' => '10116', 'Amount' => '414'),
            734 => array('Associate' => '17K100589N', 'Salary' => '10665', 'Amount' => '441'),
            735 => array('Associate' => '17K101074N', 'Salary' => '9094', 'Amount' => '363'),
            736 => array('Associate' => '17K101109N', 'Salary' => '9227', 'Amount' => '369'),
            737 => array('Associate' => '17L100858N', 'Salary' => '10116', 'Amount' => '414'),
            738 => array('Associate' => '17L100877N', 'Salary' => '10116', 'Amount' => '414'),
            739 => array('Associate' => '17L100532N', 'Salary' => '10665', 'Amount' => '441'),
            740 => array('Associate' => '17L100772N', 'Salary' => '10245', 'Amount' => '420'),
            741 => array('Associate' => '17L100838N', 'Salary' => '10116', 'Amount' => '414'),
            742 => array('Associate' => '17M100892N', 'Salary' => '10116', 'Amount' => '414'),
            743 => array('Associate' => '17M100577N', 'Salary' => '10665', 'Amount' => '441'),
            744 => array('Associate' => '17M100757N', 'Salary' => '10116', 'Amount' => '414'),
            745 => array('Associate' => '17M100790N', 'Salary' => '10116', 'Amount' => '414'),
            746 => array('Associate' => '17M100692N', 'Salary' => '10116', 'Amount' => '414'),
            747 => array('Associate' => '17M100921N', 'Salary' => '10116', 'Amount' => '414'),
            748 => array('Associate' => '17M100719N', 'Salary' => '10116', 'Amount' => '414'),
            749 => array('Associate' => '17M101182N', 'Salary' => '9596', 'Amount' => '388'),
            750 => array('Associate' => '17M101292N', 'Salary' => '9723', 'Amount' => '394'),
            751 => array('Associate' => '18A100826N', 'Salary' => '10116', 'Amount' => '414'),
            752 => array('Associate' => '18A100832N', 'Salary' => '10116', 'Amount' => '414'),
            753 => array('Associate' => '18A100809N', 'Salary' => '10116', 'Amount' => '584'),
            754 => array('Associate' => '18A101144N', 'Salary' => '9094', 'Amount' => '363'),
            755 => array('Associate' => '18C100741N', 'Salary' => '10116', 'Amount' => '414'),
            756 => array('Associate' => '18C100674N', 'Salary' => '10116', 'Amount' => '414'),
            757 => array('Associate' => '18C100745N', 'Salary' => '10116', 'Amount' => '414'),
            758 => array('Associate' => '18C101011N', 'Salary' => '10116', 'Amount' => '414'),
            759 => array('Associate' => '18C100939N', 'Salary' => '10116', 'Amount' => '414'),
            760 => array('Associate' => '18C101173N', 'Salary' => '9596', 'Amount' => '388'),
            761 => array('Associate' => '18C100113N', 'Salary' => '8962', 'Amount' => '356'),
            762 => array('Associate' => '18C101008N', 'Salary' => '10116', 'Amount' => '414'),
            763 => array('Associate' => '18C101288N', 'Salary' => '9648', 'Amount' => '390'),
            764 => array('Associate' => '18D100292N', 'Salary' => '9094', 'Amount' => '363'),
            765 => array('Associate' => '18E101027N', 'Salary' => '10116', 'Amount' => '414'),
            766 => array('Associate' => '18G100475N', 'Salary' => '10665', 'Amount' => '441'),
            767 => array('Associate' => '18G100893N', 'Salary' => '10116', 'Amount' => '414'),
            768 => array('Associate' => '18J100904N', 'Salary' => '10116', 'Amount' => '414'),
            769 => array('Associate' => '18J100751N', 'Salary' => '10116', 'Amount' => '584'),
            770 => array('Associate' => '18J100761N', 'Salary' => '10116', 'Amount' => '414'),
            771 => array('Associate' => '18J100742N', 'Salary' => '10116', 'Amount' => '414'),
            772 => array('Associate' => '18J100760N', 'Salary' => '10282', 'Amount' => '518'),
            773 => array('Associate' => '18J100797N', 'Salary' => '10116', 'Amount' => '414'),
            774 => array('Associate' => '18J100621N', 'Salary' => '10116', 'Amount' => '414'),
            775 => array('Associate' => '18J100376N', 'Salary' => '10665', 'Amount' => '441'),
            776 => array('Associate' => '18J100707N', 'Salary' => '10116', 'Amount' => '414'),
            777 => array('Associate' => '18J100701N', 'Salary' => '10116', 'Amount' => '414'),
            778 => array('Associate' => '18J100841N', 'Salary' => '10116', 'Amount' => '414'),
            779 => array('Associate' => '18K100729N', 'Salary' => '10116', 'Amount' => '414'),
            780 => array('Associate' => '18K100620N', 'Salary' => '10116', 'Amount' => '414'),
            781 => array('Associate' => '18K100618N', 'Salary' => '10245', 'Amount' => '420'),
            782 => array('Associate' => '18K100468N', 'Salary' => '10665', 'Amount' => '441'),
            783 => array('Associate' => '18K100660N', 'Salary' => '10116', 'Amount' => '414'),
            784 => array('Associate' => '18K100636N', 'Salary' => '10116', 'Amount' => '414'),
            785 => array('Associate' => '18K101217N', 'Salary' => '9596', 'Amount' => '388'),
            786 => array('Associate' => '18L100677N', 'Salary' => '10116', 'Amount' => '414'),
            787 => array('Associate' => '18L100684N', 'Salary' => '10245', 'Amount' => '420'),
            788 => array('Associate' => '18L101210N', 'Salary' => '9596', 'Amount' => '388'),
            789 => array('Associate' => '18L100622N', 'Salary' => '10116', 'Amount' => '414'),
            790 => array('Associate' => '19M106557N', 'Salary' => '9988', 'Amount' => '612'),
            791 => array('Associate' => '19M106575N', 'Salary' => '9568', 'Amount' => '386'),
            792 => array('Associate' => '19M106454N', 'Salary' => '9722', 'Amount' => '394'),
            793 => array('Associate' => '20M108340N', 'Salary' => '9750', 'Amount' => '395'),
            794 => array('Associate' => '20M108342N', 'Salary' => '9650', 'Amount' => '390'),
            795 => array('Associate' => '20M108348N', 'Salary' => '9800', 'Amount' => '398'),
            796 => array('Associate' => '20M108344N', 'Salary' => '9200', 'Amount' => '368'),
            797 => array('Associate' => '20M108592N', 'Salary' => '9500', 'Amount' => '383'),
            798 => array('Associate' => '20M108343N', 'Salary' => '9500', 'Amount' => '500'),
            799 => array('Associate' => '20M108364N', 'Salary' => '9600', 'Amount' => '388'),
            800 => array('Associate' => '20M108369N', 'Salary' => '9650', 'Amount' => '390'),
            801 => array('Associate' => '20M108375N', 'Salary' => '9500', 'Amount' => '800'),
            802 => array('Associate' => '20M108379N', 'Salary' => '9500', 'Amount' => '383'),
            803 => array('Associate' => '20M108378N', 'Salary' => '9300', 'Amount' => '573'),
            804 => array('Associate' => '20M108370N', 'Salary' => '9700', 'Amount' => '393'),
            805 => array('Associate' => '20M108374N', 'Salary' => '9600', 'Amount' => '388'),
            806 => array('Associate' => '20M108383N', 'Salary' => '9600', 'Amount' => '388'),
            807 => array('Associate' => '20M108380N', 'Salary' => '9700', 'Amount' => '393'),
            808 => array('Associate' => '20M108384N', 'Salary' => '10300', 'Amount' => '423'),
            809 => array('Associate' => '20M108387N', 'Salary' => '9500', 'Amount' => '383'),
            810 => array('Associate' => '20M108392N', 'Salary' => '9750', 'Amount' => '500'),
            811 => array('Associate' => '20M108391N', 'Salary' => '9800', 'Amount' => '398'),
            812 => array('Associate' => '20M108388N', 'Salary' => '10400', 'Amount' => '428'),
            813 => array('Associate' => '20M108395N', 'Salary' => '9900', 'Amount' => '600'),
            814 => array('Associate' => '20M108396N', 'Salary' => '9800', 'Amount' => '800'),
            815 => array('Associate' => '20M108590N', 'Salary' => '9600', 'Amount' => '388'),
            816 => array('Associate' => '20M108593N', 'Salary' => '9700', 'Amount' => '393'),
            817 => array('Associate' => '20M108596N', 'Salary' => '9000', 'Amount' => '358'),
            818 => array('Associate' => '20M108598N', 'Salary' => '9350', 'Amount' => '375'),
            819 => array('Associate' => '20M108599N', 'Salary' => '9500', 'Amount' => '383'),
            820 => array('Associate' => '20M108601N', 'Salary' => '9500', 'Amount' => '383'),
            821 => array('Associate' => '20M108621N', 'Salary' => '9800', 'Amount' => '550'),
            822 => array('Associate' => '20M108623N', 'Salary' => '9400', 'Amount' => '378'),
            823 => array('Associate' => '20M108627N', 'Salary' => '9600', 'Amount' => '388'),
            824 => array('Associate' => '20M108687N', 'Salary' => '10200', 'Amount' => '418'),
            825 => array('Associate' => '20M108725N', 'Salary' => '9000', 'Amount' => '358'),
            826 => array('Associate' => '20M108727N', 'Salary' => '10000', 'Amount' => '408'),
            827 => array('Associate' => '20M108746N', 'Salary' => '9800', 'Amount' => '398'),
            828 => array('Associate' => '20M108751N', 'Salary' => '10500', 'Amount' => '433'),
            829 => array('Associate' => '20M108738N', 'Salary' => '9800', 'Amount' => '398'),
            830 => array('Associate' => '20M108742N', 'Salary' => '9400', 'Amount' => '378'),
            831 => array('Associate' => '20M108758N', 'Salary' => '9800', 'Amount' => '398'),
            832 => array('Associate' => '20M108762N', 'Salary' => '9300', 'Amount' => '373'),
            833 => array('Associate' => '20M108800N', 'Salary' => '9700', 'Amount' => '393'),
            834 => array('Associate' => '20M108819N', 'Salary' => '9700', 'Amount' => '393'),
            835 => array('Associate' => '20M108827N', 'Salary' => '9300', 'Amount' => '373'),
            836 => array('Associate' => '20M108797N', 'Salary' => '9750', 'Amount' => '395'),
            837 => array('Associate' => '20M108796N', 'Salary' => '9500', 'Amount' => '383'),
            838 => array('Associate' => '20M108781N', 'Salary' => '9400', 'Amount' => '378'),
            839 => array('Associate' => '20M108793N', 'Salary' => '8420', 'Amount' => '780'),
            840 => array('Associate' => '20M108791N', 'Salary' => '9700', 'Amount' => '393'),
            841 => array('Associate' => '20M108787N', 'Salary' => '9800', 'Amount' => '600'),
            842 => array('Associate' => '20M108784N', 'Salary' => '9800', 'Amount' => '398'),
            843 => array('Associate' => '20M108783N', 'Salary' => '9700', 'Amount' => '393'),
            844 => array('Associate' => '20M108780N', 'Salary' => '9500', 'Amount' => '383'),
            845 => array('Associate' => '20M108779N', 'Salary' => '9600', 'Amount' => '388'),
            846 => array('Associate' => '20M108778N', 'Salary' => '9650', 'Amount' => '390'),
            847 => array('Associate' => '20M108777N', 'Salary' => '9700', 'Amount' => '393'),
            848 => array('Associate' => '20M108776N', 'Salary' => '10000', 'Amount' => '700'),
            849 => array('Associate' => '20M108760N', 'Salary' => '9500', 'Amount' => '600'),
            850 => array('Associate' => '91H100545N', 'Salary' => '10665', 'Amount' => '441'),
            851 => array('Associate' => '93C100563N', 'Salary' => '10665', 'Amount' => '441'),
            852 => array('Associate' => '93F101312N', 'Salary' => '9094', 'Amount' => '363'),
            853 => array('Associate' => '96E101245N', 'Salary' => '9596', 'Amount' => '388'),
            854 => array('Associate' => '96E100530N', 'Salary' => '10665', 'Amount' => '441'),
            855 => array('Associate' => '96H101046N', 'Salary' => '10116', 'Amount' => '414'),
            856 => array('Associate' => '97D101053N', 'Salary' => '10116', 'Amount' => '414'),
            857 => array('Associate' => '97E100463N', 'Salary' => '10665', 'Amount' => '441'),
            858 => array('Associate' => '98G100590N', 'Salary' => '10665', 'Amount' => '441'),
            859 => array('Associate' => '98J100594N', 'Salary' => '10665', 'Amount' => '441'),
            860 => array('Associate' => '99D101003N', 'Salary' => '10116', 'Amount' => '414'),
            861 => array('Associate' => '99F100122N', 'Salary' => '9596', 'Amount' => '388'),
            862 => array('Associate' => '12L100199N', 'Salary' => '8631', 'Amount' => '340'),
            863 => array('Associate' => '13A100214N', 'Salary' => '8631', 'Amount' => '340'),
            864 => array('Associate' => '17M100256N', 'Salary' => '8675', 'Amount' => '342'),
            865 => array('Associate' => '17M100257N', 'Salary' => '8675', 'Amount' => '342'),
            866 => array('Associate' => '17M100303N', 'Salary' => '8631', 'Amount' => '340'),
            867 => array('Associate' => '18K100301N', 'Salary' => '8675', 'Amount' => '342'),
            868 => array('Associate' => '20M108470N', 'Salary' => '8000', 'Amount' => '308'),
            869 => array('Associate' => '20M108488N', 'Salary' => '8000', 'Amount' => '308'),
            870 => array('Associate' => '00D100179N', 'Salary' => '8631', 'Amount' => '340'),
            871 => array('Associate' => '00D100192N', 'Salary' => '8631', 'Amount' => '340'),
            872 => array('Associate' => '00H100211N', 'Salary' => '8631', 'Amount' => '340'),
            873 => array('Associate' => '04D100183N', 'Salary' => '8631', 'Amount' => '340'),
            874 => array('Associate' => '08G100185N', 'Salary' => '8631', 'Amount' => '340'),
            875 => array('Associate' => '08M100194N', 'Salary' => '8631', 'Amount' => '340'),
            876 => array('Associate' => '08M100161N', 'Salary' => '8631', 'Amount' => '340'),
            877 => array('Associate' => '09M100225N', 'Salary' => '8631', 'Amount' => '340'),
            878 => array('Associate' => '10C100203N', 'Salary' => '8631', 'Amount' => '340'),
            879 => array('Associate' => '10C100241N', 'Salary' => '8631', 'Amount' => '340'),
            880 => array('Associate' => '11A100306N', 'Salary' => '8631', 'Amount' => '340'),
            881 => array('Associate' => '11A100238N', 'Salary' => '8631', 'Amount' => '340'),
            882 => array('Associate' => '11D100205N', 'Salary' => '8631', 'Amount' => '340'),
            883 => array('Associate' => '11E100215N', 'Salary' => '8631', 'Amount' => '340'),
            884 => array('Associate' => '11M100217N', 'Salary' => '8631', 'Amount' => '340'),
            885 => array('Associate' => '11M100230N', 'Salary' => '8631', 'Amount' => '340'),
            886 => array('Associate' => '12E100229N', 'Salary' => '8631', 'Amount' => '340'),
            887 => array('Associate' => '12F100180N', 'Salary' => '8631', 'Amount' => '340'),
            888 => array('Associate' => '12G100206N', 'Salary' => '8631', 'Amount' => '340'),
            889 => array('Associate' => '12L100243N', 'Salary' => '8631', 'Amount' => '340'),
            890 => array('Associate' => '12L100219N', 'Salary' => '8631', 'Amount' => '340'),
            891 => array('Associate' => '12L100262N', 'Salary' => '8631', 'Amount' => '340'),
            892 => array('Associate' => '12M100208N', 'Salary' => '8631', 'Amount' => '340'),
            893 => array('Associate' => '12M100218N', 'Salary' => '8631', 'Amount' => '340'),
            894 => array('Associate' => '13B100234N', 'Salary' => '8631', 'Amount' => '340'),
            895 => array('Associate' => '13F100254N', 'Salary' => '8631', 'Amount' => '340'),
            896 => array('Associate' => '13F100307N', 'Salary' => '8631', 'Amount' => '340'),
            897 => array('Associate' => '13H100237N', 'Salary' => '8631', 'Amount' => '340'),
            898 => array('Associate' => '13H100278N', 'Salary' => '8631', 'Amount' => '340'),
            899 => array('Associate' => '13H100228N', 'Salary' => '8631', 'Amount' => '340'),
            900 => array('Associate' => '14K100231N', 'Salary' => '8631', 'Amount' => '340'),
            901 => array('Associate' => '15A100197N', 'Salary' => '8631', 'Amount' => '340'),
            902 => array('Associate' => '16C100245N', 'Salary' => '8631', 'Amount' => '340'),
            903 => array('Associate' => '16D100263N', 'Salary' => '8631', 'Amount' => '340'),
            904 => array('Associate' => '16D100299N', 'Salary' => '8631', 'Amount' => '340'),
            905 => array('Associate' => '16D100250N', 'Salary' => '8631', 'Amount' => '340'),
            906 => array('Associate' => '16J100200N', 'Salary' => '8631', 'Amount' => '340'),
            907 => array('Associate' => '16L100240N', 'Salary' => '8631', 'Amount' => '340'),
            908 => array('Associate' => '16M100253N', 'Salary' => '8631', 'Amount' => '340'),
            909 => array('Associate' => '17E100142N', 'Salary' => '8631', 'Amount' => '340'),
            910 => array('Associate' => '17J100235N', 'Salary' => '8631', 'Amount' => '340'),
            911 => array('Associate' => '17K100169N', 'Salary' => '8631', 'Amount' => '340'),
            912 => array('Associate' => '17K100166N', 'Salary' => '8631', 'Amount' => '340'),
            913 => array('Associate' => '17M100247N', 'Salary' => '8631', 'Amount' => '340'),
            914 => array('Associate' => '18A100305N', 'Salary' => '8631', 'Amount' => '340'),
            915 => array('Associate' => '18C100170N', 'Salary' => '8631', 'Amount' => '340'),
            916 => array('Associate' => '18C100173N', 'Salary' => '8631', 'Amount' => '340'),
            917 => array('Associate' => '18C100202N', 'Salary' => '8631', 'Amount' => '340'),
            918 => array('Associate' => '18C100273N', 'Salary' => '8631', 'Amount' => '340'),
            919 => array('Associate' => '18D100291N', 'Salary' => '8631', 'Amount' => '340'),
            920 => array('Associate' => '18D100300N', 'Salary' => '8631', 'Amount' => '340'),
            921 => array('Associate' => '18G100288N', 'Salary' => '8631', 'Amount' => '340'),
            922 => array('Associate' => '18K100286N', 'Salary' => '8631', 'Amount' => '340'),
            923 => array('Associate' => '20M108603N', 'Salary' => '8300', 'Amount' => '323'),
            924 => array('Associate' => '20M108625N', 'Salary' => '8000', 'Amount' => '308'),
            925 => array('Associate' => '20M108616N', 'Salary' => '8000', 'Amount' => '308'),
            926 => array('Associate' => '20M108655N', 'Salary' => '8000', 'Amount' => '308'),
            927 => array('Associate' => '20M108487N', 'Salary' => '8000', 'Amount' => '308'),
            928 => array('Associate' => '95G100193N', 'Salary' => '8631', 'Amount' => '340'),
            929 => array('Associate' => '96E100163N', 'Salary' => '8631', 'Amount' => '340'),
            930 => array('Associate' => '98E100167N', 'Salary' => '8631', 'Amount' => '340'),
        );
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
    
} 