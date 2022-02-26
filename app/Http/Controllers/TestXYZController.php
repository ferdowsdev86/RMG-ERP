<?php

namespace App\Http\Controllers;
use App\Helpers\EmployeeHelper;
use App\Http\Controllers\Controller;
use App\Jobs\ProcessAttendanceIntime;
use App\Jobs\ProcessAttendanceOuttime;
use App\Jobs\ProcessBuyerSalary;
use App\Jobs\ProcessDailyActivity;
use App\Jobs\ProcessUnitWiseSalary;
use App\Models\Employee;
use App\Models\Hr\Bills;
use App\Models\Hr\HolidayRoaster;
use App\Models\Hr\HrMonthlySalary;
use App\Models\Hr\Leave;
use App\Models\Hr\SalaryAddDeduct;
use App\Models\Hr\SalaryAdjustMaster;
use App\Models\Hr\YearlyHolyDay;
use App\Packages\QueryExtra\QueryExtra;
use App\Repository\Hr\AttendanceProcessRepository;
use App\Repository\Hr\LeaveRepository;
use Carbon\Carbon;
use DB;
use Illuminate\Http\Request;
use Rap2hpoutre\FastExcel\FastExcel;

class TestXYZController extends Controller
{

    public $leave;
    public $att;

    function __construct(LeaveRepository $leave, AttendanceProcessRepository $att)
    {
        $this->leave = $leave;
        $this->att = $att;
    }

    public function rfidUpdate()
    {
        // $queue = (new ProcessDailyActivity())
        //         ->delay(Carbon::now()->addSeconds(2));
        //         dispatch($queue);
        // return "success";

        return $this->benefitUpdateBasic();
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

        // $as_id = 4789;
        // $maxDay = 31;
        // $yearMonth = '2021-12';
        // $getEmployee = DB::table('hr_as_basic_info')->where('as_id', $as_id)->first();
        // $start_date = '';
        // $end_date = '';
        // if($getEmployee->as_gender == 'Female'){
        //     $getMLeave = DB::table('hr_leave')
        //         ->select('leave_ass_id', 'leave_type', 'leave_from', 'leave_to')
        //         ->where('leave_ass_id', $getEmployee->associate_id)
        //         ->where('leave_type', 'Maternity')
        //         ->where(function($q) use($yearMonth) {
        //             $q->where(DB::raw('DATE_FORMAT(leave_from, "%Y-%m")'), $yearMonth);
        //             $q->orWhere(DB::raw('DATE_FORMAT(leave_to, "%Y-%m")'), $yearMonth);
        //         })
        //         ->first();
        //     if($getMLeave != null){
        //         if(date('Y-m', strtotime($getMLeave->leave_from)) == $yearMonth){
        //             $end_date = date('Y-m-d', strtotime('-1 day', strtotime($getMLeave->leave_from)));
        //             $maxDay = date('d', strtotime($end_date));
        //         }else{
        //             $start_date = date('Y-m-d', strtotime('+1 day', strtotime($getMLeave->leave_to)));
        //             $maxDay = (date('t', strtotime($yearMonth.'-01')) - date('d', strtotime($start_date))) + 1;
        //         }
        //         $partial = 1;
        //     }
        // }
        // dd($start_date, $end_date, $maxDay, date('t', strtotime($yearMonth.'-01')), date('d', strtotime($start_date)));
        // $value = [];
        // $value['as_doj'] = $getEmployee->as_doj;
        // $value['totalDay'] = $maxDay;
        // $value['yearMonth'] = $yearMonth;
        // $value['as_status'] = $getEmployee->as_status;
        // $value['as_status_date'] = $getEmployee->as_status_date;
        // dd($value);

        // $empStartEnd = $this->att->getEmployeeMonthStartNEndInfo($value);
        // $partial = $empStartEnd['partial'];
        // $maxDay = $empStartEnd['totalDay'];
        // $start_date = $empStartEnd['firstDayMonth'];
        // $end_date = $empStartEnd['lastDayMonth'];
        // $empdojMonth = $empStartEnd['empdojMonth'];
        // $att = DB::table('hr_buyer_att_ceil')
        //     ->select(
        //         DB::raw('SUM(ot_hour) as ot'),
        //         DB::raw('COUNT(*) as days'),
        //         DB::raw('COUNT(CASE WHEN att_status = "p" THEN 1 END) AS present'),
        //         DB::raw('COUNT(CASE WHEN att_status = "a" THEN 1 END) AS absent'),

        //         DB::raw('COUNT(CASE WHEN att_status = "l" THEN 1 END) AS leaves'),

        //         DB::raw('COUNT(CASE WHEN att_status = "h" THEN 1 END) AS holiday'),
        //         DB::raw('COUNT(CASE WHEN late_status =1 THEN 1 END) AS late'),
        //         DB::raw('COUNT(CASE WHEN remarks ="HD" THEN 1 END) AS halfday')
        //     )
        //     ->where('in_date', '>=', $start_date)
        //     ->where('in_date', '<=', $end_date)
        //     ->where('as_id', $as_id)
        //     ->first();
        // dd($att);


        $buyerId = 8; //3 = ceil2, 4 = ceil4, 8 =ceil
        
        $insert = [
            4090,
            4093,
            6344,
            7742,
            10093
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
        $year = 2021;
        $data = array(
            '00B065004K' => array('el2021' => '16.6111111111111', 'el2020' => '0'),
            '00B065011K' => array('el2021' => '16.8888888888889', 'el2020' => '0'),
            '00B101794N' => array('el2021' => '17', 'el2020' => '15.5988888888889'),
            '00C100365N' => array('el2021' => '16.7222222222222', 'el2020' => '0'),
            '00D100179N' => array('el2021' => '16.6666666666667', 'el2020' => '15.3783333333333'),
            '00D100192N' => array('el2021' => '16.7222222222222', 'el2020' => '15.7577777777778'),
            '00D100533N' => array('el2021' => '16.8333333333333', 'el2020' => '15.6094444444444'),
            '00D101591N' => array('el2021' => '16.9444444444444', 'el2020' => '15.5177777777778'),
            '00D101922N' => array('el2021' => '16.6666666666667', 'el2020' => '0'),
            '00E101558N' => array('el2021' => '16.7222222222222', 'el2020' => '14.3461111111111'),
            '00F100529N' => array('el2021' => '16.8888888888889', 'el2020' => '15.7427777777778'),
            '00F100543N' => array('el2021' => '16.8333333333333', 'el2020' => '15.6366666666667'),
            '00G100121N' => array('el2021' => '16.6666666666667', 'el2020' => '12.8505555555556'),
            '00G100539N' => array('el2021' => '16.4444444444444', 'el2020' => '15.4233333333333'),
            '00H027016E' => array('el2021' => '15.7222222222222', 'el2020' => '0'),
            '00J500244O' => array('el2021' => '16.2222222222222', 'el2020' => '0'),
            '00M027026E' => array('el2021' => '14.9444444444444', 'el2020' => '0'),
            '00M027030E' => array('el2021' => '15.8333333333333', 'el2020' => '0'),
            '01A100064N' => array('el2021' => '16.8333333333333', 'el2020' => '0'),
            '01A100322N' => array('el2021' => '16.2777777777778', 'el2020' => '7.21333333333333'),
            '01A101044N' => array('el2021' => '16.5555555555556', 'el2020' => '15.3588888888889'),
            '01C100542N' => array('el2021' => '15.9444444444444', 'el2020' => '15.4205555555556'),
            '01D101784N' => array('el2021' => '16.8888888888889', 'el2020' => '15.5016666666667'),
            '01E000055A' => array('el2021' => '16.1111111111111', 'el2020' => '15.3611111111111'),
            '01F090011M' => array('el2021' => '16.5555555555556', 'el2020' => '0'),
            '01F500246O' => array('el2021' => '16.3888888888889', 'el2020' => '0'),
            '01H100360N' => array('el2021' => '16.2222222222222', 'el2020' => '0'),
            '01J101705N' => array('el2021' => '16.5555555555556', 'el2020' => '10.5566666666667'),
            '01K100007N' => array('el2021' => '16.3888888888889', 'el2020' => '0'),
            '01K100011N' => array('el2021' => '16.6111111111111', 'el2020' => '0'),
            '02A100016N' => array('el2021' => '16', 'el2020' => '0'),
            '02E100511N' => array('el2021' => '16', 'el2020' => '15.6394444444444'),
            '02F100508N' => array('el2021' => '16.8333333333333', 'el2020' => '15.7427777777778'),
            '02F100537N' => array('el2021' => '16.7777777777778', 'el2020' => '15.6388888888889'),
            '02F101593N' => array('el2021' => '16.5555555555556', 'el2020' => '15.2716666666667'),
            '02G075032L' => array('el2021' => '16.1666666666667', 'el2020' => '0'),
            '02G101316N' => array('el2021' => '15.1666666666667', 'el2020' => '0'),
            '02G101592N' => array('el2021' => '17.2222222222222', 'el2020' => '15.5866666666667'),
            '02G101772N' => array('el2021' => '14.8888888888889', 'el2020' => '14.3577777777778'),
            '02H101637N' => array('el2021' => '16.5555555555556', 'el2020' => '15.2594444444444'),
            '02H101779N' => array('el2021' => '16.5555555555556', 'el2020' => '14.9961111111111'),
            '02K101095N' => array('el2021' => '16.5', 'el2020' => '15.4033333333333'),
            '02K101549N' => array('el2021' => '16.9444444444444', 'el2020' => '15.5105555555556'),
            '02K101793N' => array('el2021' => '17', 'el2020' => '15.6816666666667'),
            '02M700022P' => array('el2021' => '16.4444444444444', 'el2020' => '0'),
            '03D090001M' => array('el2021' => '15.5', 'el2020' => '0'),
            '03D100125N' => array('el2021' => '16.8333333333333', 'el2020' => '15.5405555555556'),
            '03D100349N' => array('el2021' => '16.7777777777778', 'el2020' => '15.8144444444444'),
            '03D100564N' => array('el2021' => '16.8333333333333', 'el2020' => '15.6716666666667'),
            '03D100575N' => array('el2021' => '10.8888888888889', 'el2020' => '15.2061111111111'),
            '03D500024O' => array('el2021' => '16.8888888888889', 'el2020' => '15.8283333333333'),
            '03D500191O' => array('el2021' => '15.6666666666667', 'el2020' => '0'),
            '03E101555N' => array('el2021' => '16.5555555555556', 'el2020' => '15.5277777777778'),
            '03F000144A' => array('el2021' => '16.3333333333333', 'el2020' => '0'),
            '03F100574N' => array('el2021' => '16.4444444444444', 'el2020' => '8.44111111111111'),
            '03G100006N' => array('el2021' => '16.5555555555556', 'el2020' => '0'),
            '03G100503N' => array('el2021' => '16.6111111111111', 'el2020' => '15.7727777777778'),
            '03M000158A' => array('el2021' => '16.3888888888889', 'el2020' => '15.0772222222222'),
            '03M100053N' => array('el2021' => '16.1111111111111', 'el2020' => '0'),
            '03M101315N' => array('el2021' => '16.3888888888889', 'el2020' => '0'),
            '04C100347N' => array('el2021' => '15.9444444444444', 'el2020' => '15.8588888888889'),
            '04D100183N' => array('el2021' => '16.8333333333333', 'el2020' => '15.74'),
            '04D100346N' => array('el2021' => '16.2777777777778', 'el2020' => '0'),
            '04E100521N' => array('el2021' => '16.8888888888889', 'el2020' => '15.5288888888889'),
            '04E100570N' => array('el2021' => '16.6666666666667', 'el2020' => '15.5405555555556'),
            '04E100956N' => array('el2021' => '16.4444444444444', 'el2020' => '15.5188888888889'),
            '04E101011N' => array('el2021' => '16.7222222222222', 'el2020' => '15.55'),
            '04E101328N' => array('el2021' => '16.7777777777778', 'el2020' => '15.4666666666667'),
            '04F100547N' => array('el2021' => '16.3333333333333', 'el2020' => '15.185'),
            '04F100953N' => array('el2021' => '16.8888888888889', 'el2020' => '15.6061111111111'),
            '04F101937N' => array('el2021' => '17.2777777777778', 'el2020' => '15.565'),
            '04F500004O' => array('el2021' => '16.7222222222222', 'el2020' => '13.0466666666667'),
            '04G090006M' => array('el2021' => '16.1666666666667', 'el2020' => '0'),
            '04G101343N' => array('el2021' => '16.3888888888889', 'el2020' => '15.0772222222222'),
            '04G101660N' => array('el2021' => '16.7777777777778', 'el2020' => '15.6227777777778'),
            '04G700021P' => array('el2021' => '16.1666666666667', 'el2020' => '0'),
            '04J100597N' => array('el2021' => '16.8333333333333', 'el2020' => '15.7877777777778'),
            '04K101582N' => array('el2021' => '16.1666666666667', 'el2020' => '15.6505555555556'),
            '04L101791N' => array('el2021' => '16.9444444444444', 'el2020' => '15.325'),
            '05A000051A' => array('el2021' => '15.6666666666667', 'el2020' => '0'),
            '05A100021N' => array('el2021' => '16.6111111111111', 'el2020' => '0'),
            '05A100510N' => array('el2021' => '16.6111111111111', 'el2020' => '15.3138888888889'),
            '05A101346N' => array('el2021' => '17', 'el2020' => '15.2194444444444'),
            '05A700033P' => array('el2021' => '15.9444444444444', 'el2020' => '0'),
            '05B000186A' => array('el2021' => '17.1666666666667', 'el2020' => '15.7044444444444'),
            '05B065003K' => array('el2021' => '16.7777777777778', 'el2020' => '0'),
            '05B700024P' => array('el2021' => '16.2222222222222', 'el2020' => '0'),
            '05E065007K' => array('el2021' => '16.6111111111111', 'el2020' => '0'),
            '05E100587N' => array('el2021' => '16.4444444444444', 'el2020' => '15.505'),
            '05E100600N' => array('el2021' => '16.8333333333333', 'el2020' => '15.58'),
            '05E101564N' => array('el2021' => '16.8888888888889', 'el2020' => '15.1866666666667'),
            '05E101839N' => array('el2021' => '16.8333333333333', 'el2020' => '15.5155555555556'),
            '05E500153O' => array('el2021' => '16.2222222222222', 'el2020' => '0'),
            '05G090009M' => array('el2021' => '16.1666666666667', 'el2020' => '0'),
            '05G100343N' => array('el2021' => '16.8333333333333', 'el2020' => '15.6577777777778'),
            '05G500001O' => array('el2021' => '16.1666666666667', 'el2020' => '15.5566666666667'),
            '05G500162O' => array('el2021' => '16.3888888888889', 'el2020' => '0'),
            '05G500173O' => array('el2021' => '16.4444444444444', 'el2020' => '0'),
            '05H500170O' => array('el2021' => '16.6111111111111', 'el2020' => '0'),
            '05K101569N' => array('el2021' => '16.5', 'el2020' => '14.8733333333333'),
            '05L101573N' => array('el2021' => '16.2222222222222', 'el2020' => '15.3811111111111'),
            '05M101845N' => array('el2021' => '16.7777777777778', 'el2020' => '15.6505555555556'),
            '06A100999N' => array('el2021' => '16.9444444444444', 'el2020' => '14.0733333333333'),
            '06B100576N' => array('el2021' => '16.7222222222222', 'el2020' => '15.6572222222222'),
            '06B500174O' => array('el2021' => '16.1666666666667', 'el2020' => '0'),
            '06B500182O' => array('el2021' => '16', 'el2020' => '0'),
            '06C100151N' => array('el2021' => '16.8333333333333', 'el2020' => '15.5666666666667'),
            '06C100335N' => array('el2021' => '15.6666666666667', 'el2020' => '12.6405555555556'),
            '06C100599N' => array('el2021' => '14.8333333333333', 'el2020' => '0'),
            '06C100800N' => array('el2021' => '16.6666666666667', 'el2020' => '14.2788888888889'),
            '06C500109O' => array('el2021' => '16.3888888888889', 'el2020' => '15.4705555555556'),
            '06D075026L' => array('el2021' => '16.0555555555556', 'el2020' => '0'),
            '06D100512N' => array('el2021' => '16.8333333333333', 'el2020' => '15.7377777777778'),
            '06D101574N' => array('el2021' => '16.6666666666667', 'el2020' => '13.5372222222222'),
            '06E010008B' => array('el2021' => '16.5', 'el2020' => '0'),
            '06E100519N' => array('el2021' => '16.6111111111111', 'el2020' => '15.5316666666667'),
            '06E500188O' => array('el2021' => '16.2777777777778', 'el2020' => '0'),
            '06F100338N' => array('el2021' => '16.7777777777778', 'el2020' => '15.6994444444444'),
            '06F100596N' => array('el2021' => '16.1111111111111', 'el2020' => '15.43'),
            '06F100960N' => array('el2021' => '16.5555555555556', 'el2020' => '15.055'),
            '06F101714N' => array('el2021' => '16.6666666666667', 'el2020' => '15.2766666666667'),
            '06G000170A' => array('el2021' => '16.3888888888889', 'el2020' => '15.6294444444444'),
            '06G100324N' => array('el2021' => '16.3333333333333', 'el2020' => '13.3933333333333'),
            '06H100540N' => array('el2021' => '16.2222222222222', 'el2020' => '15.3705555555556'),
            '06H101366N' => array('el2021' => '16.8333333333333', 'el2020' => '15.3566666666667'),
            '06H700027P' => array('el2021' => '16.2777777777778', 'el2020' => '0'),
            '06M000151A' => array('el2021' => '16.4444444444444', 'el2020' => '16.0483333333333'),
            '07A500002O' => array('el2021' => '16.6666666666667', 'el2020' => '15.7305555555556'),
            '07B000032A' => array('el2021' => '15.8333333333333', 'el2020' => '0'),
            '07B000076A' => array('el2021' => '15.5555555555556', 'el2020' => '0'),
            '07B100350N' => array('el2021' => '16.5', 'el2020' => '15.7738888888889'),
            '07B100967N' => array('el2021' => '16.3333333333333', 'el2020' => '14.4644444444444'),
            '07B500169O' => array('el2021' => '15.2222222222222', 'el2020' => '0'),
            '07B500179O' => array('el2021' => '16.3333333333333', 'el2020' => '0'),
            '07D000152A' => array('el2021' => '16.8888888888889', 'el2020' => '15.6905555555556'),
            '07E101869N' => array('el2021' => '16.2777777777778', 'el2020' => '15.0961111111111'),
            '07F101632N' => array('el2021' => '16.6111111111111', 'el2020' => '15.315'),
            '07H000148A' => array('el2021' => '16.5555555555556', 'el2020' => '0'),
            '07K090008M' => array('el2021' => '16.4444444444444', 'el2020' => '0'),
            '07L065015K' => array('el2021' => '16.6111111111111', 'el2020' => '0'),
            '07L090012M' => array('el2021' => '16.1111111111111', 'el2020' => '0'),
            '07M000084A' => array('el2021' => '16.4444444444444', 'el2020' => '0'),
            '08A100141N' => array('el2021' => '16.3333333333333', 'el2020' => '0'),
            '08A100330N' => array('el2021' => '16.5', 'el2020' => '0'),
            '08A100523N' => array('el2021' => '17', 'el2020' => '15.4533333333333'),
            '08A101065N' => array('el2021' => '16.8333333333333', 'el2020' => '13.8255555555556'),
            '08A101341N' => array('el2021' => '16.8333333333333', 'el2020' => '15.7411111111111'),
            '08A101553N' => array('el2021' => '16.9444444444444', 'el2020' => '15.7733333333333'),
            '08A101585N' => array('el2021' => '17.3333333333333', 'el2020' => '15.08'),
            '08A101719N' => array('el2021' => '16.8888888888889', 'el2020' => '15.5916666666667'),
            '08A500095O' => array('el2021' => '16.5', 'el2020' => '15.435'),
            '08B000016A' => array('el2021' => '15.7222222222222', 'el2020' => '0'),
            '08B100527N' => array('el2021' => '16.5555555555556', 'el2020' => '15.5166666666667'),
            '08B100569N' => array('el2021' => '16.8333333333333', 'el2020' => '15.5866666666667'),
            '08B101788N' => array('el2021' => '17', 'el2020' => '15.4927777777778'),
            '08B500014O' => array('el2021' => '16.8333333333333', 'el2020' => '13.5427777777778'),
            '08C101858N' => array('el2021' => '16.3888888888889', 'el2020' => '0'),
            '08C500015O' => array('el2021' => '14.8333333333333', 'el2020' => '0'),
            '08C500093O' => array('el2021' => '16.6111111111111', 'el2020' => '15.5388888888889'),
            '08E090002M' => array('el2021' => '16.5', 'el2020' => '0'),
            '08E100562N' => array('el2021' => '16.5555555555556', 'el2020' => '15.7127777777778'),
            '08E101354N' => array('el2021' => '16.7777777777778', 'el2020' => '15.6594444444444'),
            '08F101322N' => array('el2021' => '16.2777777777778', 'el2020' => '0'),
            '08F500099O' => array('el2021' => '16.7222222222222', 'el2020' => '15.35'),
            '08F700020P' => array('el2021' => '16.5', 'el2020' => '0'),
            '08G100185N' => array('el2021' => '15.8333333333333', 'el2020' => '14.0016666666667'),
            '08G106854N' => array('el2021' => '16.6666666666667', 'el2020' => '0'),
            '08H000237A' => array('el2021' => '15.5555555555556', 'el2020' => '0'),
            '08H100308N' => array('el2021' => '15.4444444444444', 'el2020' => '14.6216666666667'),
            '08J000053A' => array('el2021' => '16.5', 'el2020' => '0'),
            '08K102664N' => array('el2021' => '5.55555555555556', 'el2020' => '0'),
            '08M100194N' => array('el2021' => '16.7222222222222', 'el2020' => '15.7405555555556'),
            '09A101867N' => array('el2021' => '16.7222222222222', 'el2020' => '0'),
            '09B100937N' => array('el2021' => '16.7777777777778', 'el2020' => '15.7405555555556'),
            '09B500172O' => array('el2021' => '15.8888888888889', 'el2020' => '0'),
            '09E000129A' => array('el2021' => '15.0555555555556', 'el2020' => '0'),
            '09E100317N' => array('el2021' => '16.2222222222222', 'el2020' => '15.555'),
            '09E101900N' => array('el2021' => '16.8888888888889', 'el2020' => '15.7277777777778'),
            '09F100477N' => array('el2021' => '16.3888888888889', 'el2020' => '0'),
            '09F100490N' => array('el2021' => '16.5', 'el2020' => '15.6516666666667'),
            '09F100551N' => array('el2021' => '16.3333333333333', 'el2020' => '15.3677777777778'),
            '09F700052P' => array('el2021' => '16.8888888888889', 'el2020' => '15.3477777777778'),
            '09G000402A' => array('el2021' => '16.1666666666667', 'el2020' => '0'),
            '09G101696N' => array('el2021' => '15.7222222222222', 'el2020' => '14.9794444444444'),
            '09J100133N' => array('el2021' => '16.7777777777778', 'el2020' => '15.6616666666667'),
            '09K100586N' => array('el2021' => '16.5555555555556', 'el2020' => '15.2461111111111'),
            '09K101551N' => array('el2021' => '16.5555555555556', 'el2020' => '15.6088888888889'),
            '09L000388A' => array('el2021' => '16.1666666666667', 'el2020' => '0'),
            '09L101554N' => array('el2021' => '16.7777777777778', 'el2020' => '15.0572222222222'),
            '09M000048A' => array('el2021' => '16.6111111111111', 'el2020' => '15.6233333333333'),
            '09M065006K' => array('el2021' => '16.3888888888889', 'el2020' => '0'),
            '09M100225N' => array('el2021' => '16.5', 'el2020' => '15.2772222222222'),
            '09M100340N' => array('el2021' => '16.7222222222222', 'el2020' => '15.6511111111111'),
            '09M100420N' => array('el2021' => '16.7222222222222', 'el2020' => '13.2961111111111'),
            '09M100466N' => array('el2021' => '16.2222222222222', 'el2020' => '15.4272222222222'),
            '09M100488N' => array('el2021' => '16.7222222222222', 'el2020' => '9.62055555555556'),
            '09M100842N' => array('el2021' => '16.8333333333333', 'el2020' => '15.5683333333333'),
            '09M100897N' => array('el2021' => '16.8333333333333', 'el2020' => '15.6455555555556'),
            '09M100958N' => array('el2021' => '15.2222222222222', 'el2020' => '14.6894444444444'),
            '09M100971N' => array('el2021' => '16.6111111111111', 'el2020' => '15.66'),
            '09M100985N' => array('el2021' => '15.0555555555556', 'el2020' => '15.6766666666667'),
            '09M101063N' => array('el2021' => '17.0555555555556', 'el2020' => '15.515'),
            '09M101928N' => array('el2021' => '16.8333333333333', 'el2020' => '15.4311111111111'),
            '09M106154N' => array('el2021' => '16.8333333333333', 'el2020' => '14.3705555555556'),
            '09M500186O' => array('el2021' => '16.6666666666667', 'el2020' => '0'),
            '10A101107N' => array('el2021' => '13.4444444444444', 'el2020' => '15.5938888888889'),
            '10A101880N' => array('el2021' => '16.5', 'el2020' => '14.1211111111111'),
            '10A500190O' => array('el2021' => '16.5', 'el2020' => '0'),
            '10A700002P' => array('el2021' => '16.2222222222222', 'el2020' => '14.6'),
            '10B100076N' => array('el2021' => '16.4444444444444', 'el2020' => '15.6755555555556'),
            '10B100093N' => array('el2021' => '17.1666666666667', 'el2020' => '15.7727777777778'),
            '10B100464N' => array('el2021' => '16.7222222222222', 'el2020' => '14.5233333333333'),
            '10B100470N' => array('el2021' => '16.5', 'el2020' => '15.5766666666667'),
            '10B100896N' => array('el2021' => '16.6111111111111', 'el2020' => '15.4022222222222'),
            '10B500010O' => array('el2021' => '16.5', 'el2020' => '15.7633333333333'),
            '10C000063A' => array('el2021' => '15.6111111111111', 'el2020' => '13.0661111111111'),
            '10C100203N' => array('el2021' => '16.8333333333333', 'el2020' => '15.4583333333333'),
            '10C100241N' => array('el2021' => '16.4444444444444', 'el2020' => '15.8027777777778'),
            '10C100313N' => array('el2021' => '16.2777777777778', 'el2020' => '15.2533333333333'),
            '10C100428N' => array('el2021' => '17.0555555555556', 'el2020' => '15.2916666666667'),
            '10C100458N' => array('el2021' => '16.6666666666667', 'el2020' => '14.3966666666667'),
            '10C100560N' => array('el2021' => '16.2777777777778', 'el2020' => '15.0388888888889'),
            '10C100951N' => array('el2021' => '16.8888888888889', 'el2020' => '15.4005555555556'),
            '10D075011L' => array('el2021' => '16.1666666666667', 'el2020' => '0'),
            '10E100315N' => array('el2021' => '15.8333333333333', 'el2020' => '14.5138888888889'),
            '10F020020C' => array('el2021' => '16', 'el2020' => '0'),
            '10F065027K' => array('el2021' => '14.6666666666667', 'el2020' => '14.56'),
            '10F100582N' => array('el2021' => '16.8333333333333', 'el2020' => '15.1205555555556'),
            '10F101876N' => array('el2021' => '16.7222222222222', 'el2020' => '15.4516666666667'),
            '10F700043P' => array('el2021' => '16.1666666666667', 'el2020' => '15.1288888888889'),
            '10G100061N' => array('el2021' => '16.5', 'el2020' => '0'),
            '10G100595N' => array('el2021' => '16.6666666666667', 'el2020' => '15.6105555555556'),
            '10G101369N' => array('el2021' => '16.5555555555556', 'el2020' => '15.3316666666667'),
            '10J000227A' => array('el2021' => '17', 'el2020' => '15.4894444444444'),
            '10J100062N' => array('el2021' => '15.7777777777778', 'el2020' => '0'),
            '10J100427N' => array('el2021' => '16.3888888888889', 'el2020' => '6.27388888888889'),
            '10J100785N' => array('el2021' => '16.8888888888889', 'el2020' => '15.6222222222222'),
            '10J100907N' => array('el2021' => '16.6666666666667', 'el2020' => '15.5066666666667'),
            '10K101907N' => array('el2021' => '17.3888888888889', 'el2020' => '15.605'),
            '10L000030A' => array('el2021' => '15.7777777777778', 'el2020' => '0'),
            '10L000031A' => array('el2021' => '14.7222222222222', 'el2020' => '0'),
            '10L000178A' => array('el2021' => '16.8333333333333', 'el2020' => '15.6161111111111'),
            '10L000182A' => array('el2021' => '16.7222222222222', 'el2020' => '14.9216666666667'),
            '10M100481N' => array('el2021' => '16.6666666666667', 'el2020' => '15.3333333333333'),
            '10M101579N' => array('el2021' => '10.7777777777778', 'el2020' => '12.5922222222222'),
            '10M101753N' => array('el2021' => '17', 'el2020' => '15.3316666666667'),
            '10M101820N' => array('el2021' => '16.1111111111111', 'el2020' => '14.7588888888889'),
            '11A027004E' => array('el2021' => '15.3888888888889', 'el2020' => '0'),
            '11A100238N' => array('el2021' => '11.4444444444444', 'el2020' => '15.5605555555556'),
            '11A100306N' => array('el2021' => '16.7222222222222', 'el2020' => '15.1938888888889'),
            '11A100451N' => array('el2021' => '11.7222222222222', 'el2020' => '15.3788888888889'),
            '11A100456N' => array('el2021' => '16.5', 'el2020' => '14.7822222222222'),
            '11A100875N' => array('el2021' => '16.7222222222222', 'el2020' => '15.2372222222222'),
            '11A100890N' => array('el2021' => '16.8333333333333', 'el2020' => '13.6622222222222'),
            '11A101836N' => array('el2021' => '16.8888888888889', 'el2020' => '15.7372222222222'),
            '11A106098N' => array('el2021' => '16.8333333333333', 'el2020' => '14.0744444444444'),
            '11B010006B' => array('el2021' => '15.7222222222222', 'el2020' => '0'),
            '11B010017B' => array('el2021' => '14.8888888888889', 'el2020' => '0'),
            '11B100439N' => array('el2021' => '16.1111111111111', 'el2020' => '14.23'),
            '11B101018N' => array('el2021' => '16.6666666666667', 'el2020' => '14.8816666666667'),
            '11B101302N' => array('el2021' => '16.3888888888889', 'el2020' => '15.3027777777778'),
            '11B101895N' => array('el2021' => '17', 'el2020' => '15.6172222222222'),
            '11C100063N' => array('el2021' => '16.3888888888889', 'el2020' => '0'),
            '11C100781N' => array('el2021' => '16.8333333333333', 'el2020' => '15.3611111111111'),
            '11C100966N' => array('el2021' => '16.8333333333333', 'el2020' => '14.6466666666667'),
            '11C101748N' => array('el2021' => '17', 'el2020' => '15.76'),
            '11C101834N' => array('el2021' => '16.8888888888889', 'el2020' => '15.6066666666667'),
            '11C500054O' => array('el2021' => '16.7222222222222', 'el2020' => '15.3477777777778'),
            '11D025001D' => array('el2021' => '15.3333333333333', 'el2020' => '0'),
            '11D100205N' => array('el2021' => '16.1666666666667', 'el2020' => '15.1838888888889'),
            '11D100450N' => array('el2021' => '16.5555555555556', 'el2020' => '15.5561111111111'),
            '11D100585N' => array('el2021' => '16.6666666666667', 'el2020' => '14.9061111111111'),
            '11D100676N' => array('el2021' => '16.6111111111111', 'el2020' => '15.0416666666667'),
            '11D100977N' => array('el2021' => '16.6111111111111', 'el2020' => '15.3538888888889'),
            '11D101935N' => array('el2021' => '16.6111111111111', 'el2020' => '0'),
            '11D106072N' => array('el2021' => '16.3333333333333', 'el2020' => '13.3294444444444'),
            '11E100215N' => array('el2021' => '16.7222222222222', 'el2020' => '15.6422222222222'),
            '11E100431N' => array('el2021' => '16.5555555555556', 'el2020' => '15.4027777777778'),
            '11G010009B' => array('el2021' => '15.7222222222222', 'el2020' => '0'),
            '11G027018E' => array('el2021' => '15.2222222222222', 'el2020' => '0'),
            '11G101017N' => array('el2021' => '16.7222222222222', 'el2020' => '15.4694444444444'),
            '11G101833N' => array('el2021' => '16.8888888888889', 'el2020' => '14.6077777777778'),
            '11G101943N' => array('el2021' => '16.1666666666667', 'el2020' => '0'),
            '11J000086A' => array('el2021' => '15.8888888888889', 'el2020' => '0'),
            '11J100013N' => array('el2021' => '16.0555555555556', 'el2020' => '0'),
            '11J100017N' => array('el2021' => '16', 'el2020' => '0'),
            '11J100334N' => array('el2021' => '16.5', 'el2020' => '15.5594444444444'),
            '11J100824N' => array('el2021' => '16.8333333333333', 'el2020' => '14.5294444444444'),
            '11J100911N' => array('el2021' => '16.1666666666667', 'el2020' => '15.4738888888889'),
            '11J101040N' => array('el2021' => '16.8888888888889', 'el2020' => '15.5922222222222'),
            '11J101320N' => array('el2021' => '16.2777777777778', 'el2020' => '0'),
            '11J106383N' => array('el2021' => '16.2777777777778', 'el2020' => '13.3177777777778'),
            '11J500019O' => array('el2021' => '16.7222222222222', 'el2020' => '15.7244444444444'),
            '11K100393N' => array('el2021' => '16.1666666666667', 'el2020' => '0'),
            '11K100437N' => array('el2021' => '16.4444444444444', 'el2020' => '15.715'),
            '11L000018A' => array('el2021' => '15.9444444444444', 'el2020' => '0'),
            '11L000049A' => array('el2021' => '6.38888888888889', 'el2020' => '0'),
            '11L100825N' => array('el2021' => '15.8888888888889', 'el2020' => '14.7444444444444'),
            '11L100831N' => array('el2021' => '16.7222222222222', 'el2020' => '15.2038888888889'),
            '11L100978N' => array('el2021' => '16.2222222222222', 'el2020' => '15.0394444444444'),
            '11L101342N' => array('el2021' => '17', 'el2020' => '15.5872222222222'),
            '11L101349N' => array('el2021' => '16.7222222222222', 'el2020' => '14.6488888888889'),
            '11L101825N' => array('el2021' => '16.5', 'el2020' => '15.3183333333333'),
            '11L101887N' => array('el2021' => '16.7777777777778', 'el2020' => '15.6927777777778'),
            '11L500006O' => array('el2021' => '16.3888888888889', 'el2020' => '0'),
            '11L500058O' => array('el2021' => '16.1666666666667', 'el2020' => '15.3777777777778'),
            '11L500078O' => array('el2021' => '16.3333333333333', 'el2020' => '15.2'),
            '11L700058P' => array('el2021' => '16.1666666666667', 'el2020' => '15.5305555555556'),
            '11M000041A' => array('el2021' => '14.1666666666667', 'el2020' => '0'),
            '11M100014N' => array('el2021' => '16.5', 'el2020' => '0'),
            '11M100217N' => array('el2021' => '16.2777777777778', 'el2020' => '15.3916666666667'),
            '11M100230N' => array('el2021' => '16.8333333333333', 'el2020' => '15.5683333333333'),
            '11M100391N' => array('el2021' => '16.3333333333333', 'el2020' => '15.4716666666667'),
            '11M100403N' => array('el2021' => '11.8333333333333', 'el2020' => '15.78'),
            '11M100419N' => array('el2021' => '16.2777777777778', 'el2020' => '13.0572222222222'),
            '11M101711N' => array('el2021' => '16.6111111111111', 'el2020' => '15.0444444444444'),
            '11M500013O' => array('el2021' => '16.3333333333333', 'el2020' => '15.6322222222222'),
            '11M500165O' => array('el2021' => '16.1111111111111', 'el2020' => '0'),
            '12A100654N' => array('el2021' => '15.2222222222222', 'el2020' => '10.1133333333333'),
            '12A100696N' => array('el2021' => '16.5', 'el2020' => '15.4883333333333'),
            '12A100723N' => array('el2021' => '16.5555555555556', 'el2020' => '15.6016666666667'),
            '12A100758N' => array('el2021' => '17.0555555555556', 'el2020' => '15.8005555555556'),
            '12A100856N' => array('el2021' => '16.8333333333333', 'el2020' => '15.64'),
            '12A101630N' => array('el2021' => '16.7777777777778', 'el2020' => '15.5955555555556'),
            '12A101941N' => array('el2021' => '16.6111111111111', 'el2020' => '0'),
            '12A500180O' => array('el2021' => '16.8333333333333', 'el2020' => '0'),
            '12B101849N' => array('el2021' => '16.4444444444444', 'el2020' => '15.675'),
            '12C000170A' => array('el2021' => '16.4444444444444', 'el2020' => '15.4927777777778'),
            '12C025004D' => array('el2021' => '14.8333333333333', 'el2020' => '0'),
            '12C100704N' => array('el2021' => '16.3333333333333', 'el2020' => '15.3472222222222'),
            '12C101840N' => array('el2021' => '16.6111111111111', 'el2020' => '15.5588888888889'),
            '12D100567N' => array('el2021' => '16.2222222222222', 'el2020' => '13.1972222222222'),
            '12D101804N' => array('el2021' => '16.1666666666667', 'el2020' => '15.3327777777778'),
            '12D101860N' => array('el2021' => '16.2222222222222', 'el2020' => '0'),
            '12D101942N' => array('el2021' => '16.2222222222222', 'el2020' => '0'),
            '12D700017P' => array('el2021' => '17.1666666666667', 'el2020' => '15.405'),
            '12E000232A' => array('el2021' => '16.6111111111111', 'el2020' => '15.3188888888889'),
            '12E100229N' => array('el2021' => '16.5', 'el2020' => '15.2066666666667'),
            '12E100819N' => array('el2021' => '16.5555555555556', 'el2020' => '15.6044444444444'),
            '12E101886N' => array('el2021' => '16.5', 'el2020' => '15.4366666666667'),
            '12E101933N' => array('el2021' => '16.3888888888889', 'el2020' => '0'),
            '12E700042P' => array('el2021' => '17.2222222222222', 'el2020' => '15.3083333333333'),
            '12F000172A' => array('el2021' => '16.6111111111111', 'el2020' => '15.4838888888889'),
            '12F010011B' => array('el2021' => '16', 'el2020' => '0'),
            '12F100180N' => array('el2021' => '16.0555555555556', 'el2020' => '15.3227777777778'),
            '12F100996N' => array('el2021' => '16.3888888888889', 'el2020' => '15.4033333333333'),
            '12F101005N' => array('el2021' => '16.5555555555556', 'el2020' => '15.5588888888889'),
            '12F101013N' => array('el2021' => '16.8333333333333', 'el2020' => '15.3888888888889'),
            '12F101570N' => array('el2021' => '16.7222222222222', 'el2020' => '15.3888888888889'),
            '12F101644N' => array('el2021' => '16.8333333333333', 'el2020' => '15.7455555555556'),
            '12F101897N' => array('el2021' => '17.0555555555556', 'el2020' => '15.3305555555556'),
            '12F101899N' => array('el2021' => '17.3333333333333', 'el2020' => '14.5383333333333'),
            '12F102016N' => array('el2021' => '17.1111111111111', 'el2020' => '13.6833333333333'),
            '12F500059O' => array('el2021' => '16.3333333333333', 'el2020' => '0'),
            '12G010012B' => array('el2021' => '15.6111111111111', 'el2020' => '0'),
            '12G100206N' => array('el2021' => '16.3888888888889', 'el2020' => '15.7777777777778'),
            '12G100409N' => array('el2021' => '16.6666666666667', 'el2020' => '15.2966666666667'),
            '12G101812N' => array('el2021' => '16.6111111111111', 'el2020' => '14.935'),
            '12G500183O' => array('el2021' => '16.2777777777778', 'el2020' => '0'),
            '12G700031P' => array('el2021' => '16', 'el2020' => '0'),
            '12H000180A' => array('el2021' => '16.8333333333333', 'el2020' => '15.6566666666667'),
            '12H101352N' => array('el2021' => '16.8333333333333', 'el2020' => '15.3933333333333'),
            '12J101351N' => array('el2021' => '16.0555555555556', 'el2020' => '13.1822222222222'),
            '12J101370N' => array('el2021' => '15.9444444444444', 'el2020' => '15.2722222222222'),
            '12J101562N' => array('el2021' => '16.3888888888889', 'el2020' => '15.2677777777778'),
            '12J101658N' => array('el2021' => '15.2222222222222', 'el2020' => '9.77166666666667'),
            '12L000078A' => array('el2021' => '16.3888888888889', 'el2020' => '0'),
            '12L000222A' => array('el2021' => '16.3888888888889', 'el2020' => '15.6638888888889'),
            '12L100199N' => array('el2021' => '16.4444444444444', 'el2020' => '13.6461111111111'),
            '12L100219N' => array('el2021' => '16.0555555555556', 'el2020' => '15.5344444444444'),
            '12L100243N' => array('el2021' => '15.7777777777778', 'el2020' => '15.615'),
            '12L100262N' => array('el2021' => '16.2777777777778', 'el2020' => '15.3805555555556'),
            '12L100344N' => array('el2021' => '16.6111111111111', 'el2020' => '15.355'),
            '12L100352N' => array('el2021' => '16.5', 'el2020' => '15.345'),
            '12L100417N' => array('el2021' => '16.8333333333333', 'el2020' => '15.4816666666667'),
            '12L100557N' => array('el2021' => '16.6666666666667', 'el2020' => '15.5094444444444'),
            '12L100686N' => array('el2021' => '16.6111111111111', 'el2020' => '15.535'),
            '12L100700N' => array('el2021' => '16.7222222222222', 'el2020' => '15.68'),
            '12L100779N' => array('el2021' => '16.8333333333333', 'el2020' => '15.7177777777778'),
            '12L100848N' => array('el2021' => '16.6666666666667', 'el2020' => '0'),
            '12L100863N' => array('el2021' => '16.8888888888889', 'el2020' => '15.5538888888889'),
            '12L101006N' => array('el2021' => '16.8888888888889', 'el2020' => '15.8255555555556'),
            '12L101037N' => array('el2021' => '16.4444444444444', 'el2020' => '15.305'),
            '12L101043N' => array('el2021' => '16.8333333333333', 'el2020' => '15.6305555555556'),
            '12L101283N' => array('el2021' => '16.4444444444444', 'el2020' => '14.9966666666667'),
            '12L101589N' => array('el2021' => '17', 'el2020' => '14.1883333333333'),
            '12L101590N' => array('el2021' => '16.6666666666667', 'el2020' => '14.2927777777778'),
            '12L101741N' => array('el2021' => '16.4444444444444', 'el2020' => '15.4111111111111'),
            '12L101936N' => array('el2021' => '16.7222222222222', 'el2020' => '0'),
            '12L700036P' => array('el2021' => '15.5555555555556', 'el2020' => '0'),
            '12M000167A' => array('el2021' => '16.6666666666667', 'el2020' => '15.4894444444444'),
            '12M075037L' => array('el2021' => '15.7222222222222', 'el2020' => '0'),
            '12M100208N' => array('el2021' => '16.7777777777778', 'el2020' => '15.1411111111111'),
            '12M100218N' => array('el2021' => '16.5555555555556', 'el2020' => '15.395'),
            '12M100332N' => array('el2021' => '16.5555555555556', 'el2020' => '15.7011111111111'),
            '12M100485N' => array('el2021' => '16.2222222222222', 'el2020' => '15.55'),
            '12M100702N' => array('el2021' => '16.8888888888889', 'el2020' => '15.74'),
            '12M100998N' => array('el2021' => '16.8888888888889', 'el2020' => '15.78'),
            '12M700035P' => array('el2021' => '15.6111111111111', 'el2020' => '0'),
            '13A027027E' => array('el2021' => '15.6666666666667', 'el2020' => '0'),
            '13A100214N' => array('el2021' => '16.6666666666667', 'el2020' => '15.6188888888889'),
            '13A100406N' => array('el2021' => '16.3333333333333', 'el2020' => '14.3744444444444'),
            '13A100422N' => array('el2021' => '16.8333333333333', 'el2020' => '14.7838888888889'),
            '13A100581N' => array('el2021' => '16.3888888888889', 'el2020' => '15.0194444444444'),
            '13A100798N' => array('el2021' => '16.8888888888889', 'el2020' => '15.775'),
            '13A100945N' => array('el2021' => '16.7222222222222', 'el2020' => '15.7227777777778'),
            '13A100959N' => array('el2021' => '16.8333333333333', 'el2020' => '15.7044444444444'),
            '13A101600N' => array('el2021' => '16.3888888888889', 'el2020' => '0'),
            '13A500011O' => array('el2021' => '16.2222222222222', 'el2020' => '15.5333333333333'),
            '13B000036A' => array('el2021' => '16.6666666666667', 'el2020' => '0'),
            '13B100234N' => array('el2021' => '16.1666666666667', 'el2020' => '14.8'),
            '13B100339N' => array('el2021' => '16.1111111111111', 'el2020' => '15.4327777777778'),
            '13B100436N' => array('el2021' => '16.2777777777778', 'el2020' => '15.4266666666667'),
            '13B100453N' => array('el2021' => '16.2222222222222', 'el2020' => '15.2544444444444'),
            '13B100847N' => array('el2021' => '16.8333333333333', 'el2020' => '15.6316666666667'),
            '13B100862N' => array('el2021' => '16.3888888888889', 'el2020' => '14.7616666666667'),
            '13B101353N' => array('el2021' => '16.5555555555556', 'el2020' => '15.7272222222222'),
            '13B101971N' => array('el2021' => '17.2222222222222', 'el2020' => '15.7172222222222'),
            '13B700012P' => array('el2021' => '16.5', 'el2020' => '0'),
            '13C000154A' => array('el2021' => '16.6111111111111', 'el2020' => '15.5766666666667'),
            '13C000238A' => array('el2021' => '16.0555555555556', 'el2020' => '0'),
            '13C010002B' => array('el2021' => '15.7222222222222', 'el2020' => '0'),
            '13C100074N' => array('el2021' => '16.8888888888889', 'el2020' => '15.3827777777778'),
            '13C100493N' => array('el2021' => '16.6111111111111', 'el2020' => '15.6294444444444'),
            '13C100770N' => array('el2021' => '16.2777777777778', 'el2020' => '14.8572222222222'),
            '13C101001N' => array('el2021' => '16.3333333333333', 'el2020' => '15.7327777777778'),
            '13C101547N' => array('el2021' => '16.1666666666667', 'el2020' => '0'),
            '13D100580N' => array('el2021' => '16.6111111111111', 'el2020' => '14.3316666666667'),
            '13D100861N' => array('el2021' => '17.1111111111111', 'el2020' => '15.2638888888889'),
            '13D101296N' => array('el2021' => '16.8333333333333', 'el2020' => '15.4577777777778'),
            '13D101563N' => array('el2021' => '16.2222222222222', 'el2020' => '15.6372222222222'),
            '13D101807N' => array('el2021' => '17', 'el2020' => '15.4861111111111'),
            '13E027006E' => array('el2021' => '15.5', 'el2020' => '0'),
            '13E100927N' => array('el2021' => '16.1111111111111', 'el2020' => '15.04'),
            '13E101029N' => array('el2021' => '16.4444444444444', 'el2020' => '15.1955555555556'),
            '13F100254N' => array('el2021' => '16.7222222222222', 'el2020' => '15.4655555555556'),
            '13F100307N' => array('el2021' => '16.5555555555556', 'el2020' => '15.6438888888889'),
            '13F100558N' => array('el2021' => '16.3333333333333', 'el2020' => '15.5633333333333'),
            '13F100689N' => array('el2021' => '16.6111111111111', 'el2020' => '15.3038888888889'),
            '13F100923N' => array('el2021' => '16.7777777777778', 'el2020' => '15.7905555555556'),
            '13F101247N' => array('el2021' => '16.8333333333333', 'el2020' => '15.7022222222222'),
            '13G101619N' => array('el2021' => '16.4444444444444', 'el2020' => '15.4733333333333'),
            '13G101944N' => array('el2021' => '16.7777777777778', 'el2020' => '0'),
            '13G700013P' => array('el2021' => '16.2777777777778', 'el2020' => '0'),
            '13H100075N' => array('el2021' => '16.5', 'el2020' => '15.1761111111111'),
            '13H100099N' => array('el2021' => '16.7222222222222', 'el2020' => '15.3238888888889'),
            '13H100237N' => array('el2021' => '16.3888888888889', 'el2020' => '15.6272222222222'),
            '13H100415N' => array('el2021' => '16.0555555555556', 'el2020' => '15.2044444444444'),
            '13H101715N' => array('el2021' => '16.6111111111111', 'el2020' => '15.1311111111111'),
            '13H101751N' => array('el2021' => '16.7222222222222', 'el2020' => '15.4988888888889'),
            '13H101832N' => array('el2021' => '16.5555555555556', 'el2020' => '15.5561111111111'),
            '13H101894N' => array('el2021' => '17.1111111111111', 'el2020' => '15.1677777777778'),
            '13J000185A' => array('el2021' => '16.4444444444444', 'el2020' => '15.5494444444444'),
            '13J700004P' => array('el2021' => '16.1666666666667', 'el2020' => '0'),
            '13J700026P' => array('el2021' => '16.2777777777778', 'el2020' => '0'),
            '13K100509N' => array('el2021' => '16.9444444444444', 'el2020' => '15.1822222222222'),
            '13K100987N' => array('el2021' => '16.8333333333333', 'el2020' => '15.6094444444444'),
            '13K101280N' => array('el2021' => '11.7777777777778', 'el2020' => '15.7077777777778'),
            '13L000061A' => array('el2021' => '16.4444444444444', 'el2020' => '14.9011111111111'),
            '13L000071A' => array('el2021' => '16.6111111111111', 'el2020' => '15.0561111111111'),
            '13L000135A' => array('el2021' => '15.9444444444444', 'el2020' => '14.9427777777778'),
            '13L025003D' => array('el2021' => '15.5', 'el2020' => '0'),
            '13L100434N' => array('el2021' => '16.7777777777778', 'el2020' => '15.725'),
            '13L100471N' => array('el2021' => '16.8888888888889', 'el2020' => '15.76'),
            '13L100866N' => array('el2021' => '16.2777777777778', 'el2020' => '14.8966666666667'),
            '13L101262N' => array('el2021' => '16.6666666666667', 'el2020' => '15.7627777777778'),
            '13L101264N' => array('el2021' => '16.7222222222222', 'el2020' => '10.8655555555556'),
            '13L700028P' => array('el2021' => '16.3333333333333', 'el2020' => '0'),
            '13M000050A' => array('el2021' => '16.6111111111111', 'el2020' => '15.3183333333333'),
            '14A000047A' => array('el2021' => '16.2777777777778', 'el2020' => '15.2516666666667'),
            '14A100457N' => array('el2021' => '16.8333333333333', 'el2020' => '15.68'),
            '14A100906N' => array('el2021' => '16.3333333333333', 'el2020' => '15.6322222222222'),
            '14A100909N' => array('el2021' => '16.7222222222222', 'el2020' => '15.3422222222222'),
            '14B000068A' => array('el2021' => '16.0555555555556', 'el2020' => '15.0555555555556'),
            '14D101682N' => array('el2021' => '16.5', 'el2020' => '15.2627777777778'),
            '14E700023P' => array('el2021' => '16.5555555555556', 'el2020' => '0'),
            '14F000004A' => array('el2021' => '16.6666666666667', 'el2020' => '0'),
            '14H000007A' => array('el2021' => '16.2222222222222', 'el2020' => '0'),
            '14H101301N' => array('el2021' => '16.2777777777778', 'el2020' => '15.6472222222222'),
            '14J000082A' => array('el2021' => '16.4444444444444', 'el2020' => '0'),
            '14J065022K' => array('el2021' => '17.2222222222222', 'el2020' => '15.8033333333333'),
            '14J700092P' => array('el2021' => '16.7222222222222', 'el2020' => '15.2516666666667'),
            '14K000168A' => array('el2021' => '16.6111111111111', 'el2020' => '15.2694444444444'),
            '14K100231N' => array('el2021' => '16.7777777777778', 'el2020' => '15.6755555555556'),
            '14K100435N' => array('el2021' => '16.8888888888889', 'el2020' => '13.5372222222222'),
            '14K100446N' => array('el2021' => '16.1666666666667', 'el2020' => '15.6394444444444'),
            '14K100806N' => array('el2021' => '16.6111111111111', 'el2020' => '15.4072222222222'),
            '14K100889N' => array('el2021' => '16.6111111111111', 'el2020' => '15.6594444444444'),
            '14K100891N' => array('el2021' => '16.6111111111111', 'el2020' => '15.1861111111111'),
            '14K100929N' => array('el2021' => '16.6111111111111', 'el2020' => '15.3088888888889'),
            '14K100934N' => array('el2021' => '16.5555555555556', 'el2020' => '15.7'),
            '14K101690N' => array('el2021' => '16.6111111111111', 'el2020' => '15.4633333333333'),
            '14K101909N' => array('el2021' => '17', 'el2020' => '15.4633333333333'),
            '14K500253O' => array('el2021' => '16.9444444444444', 'el2020' => '15.555'),
            '14L100691N' => array('el2021' => '16', 'el2020' => '15.29'),
            '14L500562O' => array('el2021' => '4.38888888888889', 'el2020' => '0'),
            '14L700059P' => array('el2021' => '15.8333333333333', 'el2020' => '14.7861111111111'),
            '14M027009E' => array('el2021' => '16', 'el2020' => '0'),
            '14M100455N' => array('el2021' => '16.6111111111111', 'el2020' => '15.47'),
            '14M100520N' => array('el2021' => '16.4444444444444', 'el2020' => '15.1211111111111'),
            '14M100804N' => array('el2021' => '16.5', 'el2020' => '15.5983333333333'),
            '14M101642N' => array('el2021' => '16.6666666666667', 'el2020' => '13.5822222222222'),
            '14M500090O' => array('el2021' => '16.8333333333333', 'el2020' => '15.5794444444444'),
            '15A000161A' => array('el2021' => '16.6666666666667', 'el2020' => '15.7277777777778'),
            '15A100197N' => array('el2021' => '16.7222222222222', 'el2020' => '14.9377777777778'),
            '15A100209N' => array('el2021' => '17.2222222222222', 'el2020' => '15.1822222222222'),
            '15A100810N' => array('el2021' => '16.6666666666667', 'el2020' => '15.7122222222222'),
            '15A100903N' => array('el2021' => '16.5555555555556', 'el2020' => '15.2488888888889'),
            '15A100920N' => array('el2021' => '16.1666666666667', 'el2020' => '13.1883333333333'),
            '15A100931N' => array('el2021' => '16.2777777777778', 'el2020' => '15.4383333333333'),
            '15A100948N' => array('el2021' => '12.8333333333333', 'el2020' => '15.3011111111111'),
            '15A101045N' => array('el2021' => '16.7222222222222', 'el2020' => '15.4516666666667'),
            '15A101728N' => array('el2021' => '16.1666666666667', 'el2020' => '14.89'),
            '15A101806N' => array('el2021' => '16.5', 'el2020' => '15.4783333333333'),
            '15A500016O' => array('el2021' => '15.2777777777778', 'el2020' => '15.4577777777778'),
            '15B000028A' => array('el2021' => '15', 'el2020' => '0'),
            '15B100389N' => array('el2021' => '12.3888888888889', 'el2020' => '15.5066666666667'),
            '15B100706N' => array('el2021' => '16.6666666666667', 'el2020' => '15.7383333333333'),
            '15B100829N' => array('el2021' => '16.4444444444444', 'el2020' => '15.4105555555556'),
            '15B500062O' => array('el2021' => '16.6111111111111', 'el2020' => '15.3405555555556'),
            '15C000073A' => array('el2021' => '16.5555555555556', 'el2020' => '13.4988888888889'),
            '15C000187A' => array('el2021' => '16.8333333333333', 'el2020' => '15.5583333333333'),
            '15C100387N' => array('el2021' => '16.6111111111111', 'el2020' => '15.5027777777778'),
            '15C100478N' => array('el2021' => '16.8333333333333', 'el2020' => '15.1705555555556'),
            '15C100763N' => array('el2021' => '16.3888888888889', 'el2020' => '14.9105555555556'),
            '15C100764N' => array('el2021' => '16.1666666666667', 'el2020' => '13.5838888888889'),
            '15C100880N' => array('el2021' => '16.8333333333333', 'el2020' => '15.5927777777778'),
            '15C101859N' => array('el2021' => '16.1111111111111', 'el2020' => '0'),
            '15C500069O' => array('el2021' => '16.5', 'el2020' => '15.47'),
            '15D000033A' => array('el2021' => '16.2222222222222', 'el2020' => '0'),
            '15D100398N' => array('el2021' => '16.8888888888889', 'el2020' => '15.1116666666667'),
            '15D100913N' => array('el2021' => '16.2222222222222', 'el2020' => '15.055'),
            '15D101709N' => array('el2021' => '17', 'el2020' => '15.5505555555556'),
            '15E101022N' => array('el2021' => '16.8333333333333', 'el2020' => '15.3361111111111'),
            '15E101667N' => array('el2021' => '16.3333333333333', 'el2020' => '15.6355555555556'),
            '15E101680N' => array('el2021' => '16.2777777777778', 'el2020' => '15.3222222222222'),
            '15E101691N' => array('el2021' => '16.8333333333333', 'el2020' => '15.1455555555556'),
            '15E101848N' => array('el2021' => '16.5', 'el2020' => '15.3283333333333'),
            '15E500029O' => array('el2021' => '16.5', 'el2020' => '15.1344444444444'),
            '15F100432N' => array('el2021' => '16.8333333333333', 'el2020' => '13.5372222222222'),
            '15F101128N' => array('el2021' => '16.4444444444444', 'el2020' => '14.3577777777778'),
            '15F101647N' => array('el2021' => '16.8888888888889', 'el2020' => '14.0688888888889'),
            '15F101721N' => array('el2021' => '16.5', 'el2020' => '15.4472222222222'),
            '15F700039P' => array('el2021' => '15.5555555555556', 'el2020' => '15.1405555555556'),
            '15G101571N' => array('el2021' => '16.2222222222222', 'el2020' => '14.925'),
            '15H010007B' => array('el2021' => '15.2777777777778', 'el2020' => '0'),
            '15H010044B' => array('el2021' => '9.66666666666667', 'el2020' => '0'),
            '15H075008L' => array('el2021' => '16', 'el2020' => '0'),
            '15H101568N' => array('el2021' => '17', 'el2020' => '15.4655555555556'),
            '15J100769N' => array('el2021' => '11', 'el2020' => '14.1188888888889'),
            '15J700072P' => array('el2021' => '16.5', 'el2020' => '15.1761111111111'),
            '15K000062A' => array('el2021' => '16.2777777777778', 'el2020' => '15.5561111111111'),
            '15K100316N' => array('el2021' => '16.1111111111111', 'el2020' => '14.4377777777778'),
            '15K100553N' => array('el2021' => '16.7222222222222', 'el2020' => '14.43'),
            '15K100591N' => array('el2021' => '12.2777777777778', 'el2020' => '14.705'),
            '15K101263N' => array('el2021' => '16.7777777777778', 'el2020' => '15.3272222222222'),
            '15K101567N' => array('el2021' => '16.6111111111111', 'el2020' => '15.0505555555556'),
            '15K101613N' => array('el2021' => '16.5', 'el2020' => '15.1094444444444'),
            '15K101622N' => array('el2021' => '15.8888888888889', 'el2020' => '14.6166666666667'),
            '15K101725N' => array('el2021' => '16.7222222222222', 'el2020' => '15.365'),
            '15K101816N' => array('el2021' => '15.5555555555556', 'el2020' => '14.77'),
            '15K101819N' => array('el2021' => '17', 'el2020' => '15.2405555555556'),
            '15K500048O' => array('el2021' => '16.8888888888889', 'el2020' => '14.8183333333333'),
            '15K500091O' => array('el2021' => '16.7777777777778', 'el2020' => '15.17'),
            '15K700040P' => array('el2021' => '17.0555555555556', 'el2020' => '15.21'),
            '15K700053P' => array('el2021' => '16.2222222222222', 'el2020' => '0'),
            '15L020013C' => array('el2021' => '15.7777777777778', 'el2020' => '0'),
            '15L100039N' => array('el2021' => '11.2222222222222', 'el2020' => '0'),
            '15L101274N' => array('el2021' => '16.8333333333333', 'el2020' => '15.3627777777778'),
            '15L101334N' => array('el2021' => '16.3888888888889', 'el2020' => '14.9011111111111'),
            '15L101598N' => array('el2021' => '16.5', 'el2020' => '15.0033333333333'),
            '15L101778N' => array('el2021' => '15.8888888888889', 'el2020' => '15.0611111111111'),
            '15L101796N' => array('el2021' => '16.2777777777778', 'el2020' => '11.9727777777778'),
            '15L101868N' => array('el2021' => '16.8333333333333', 'el2020' => '14.3688888888889'),
            '15L500084O' => array('el2021' => '16.8888888888889', 'el2020' => '15.1794444444444'),
            '15L700037P' => array('el2021' => '16.1666666666667', 'el2020' => '0'),
            '15M000184A' => array('el2021' => '16.7777777777778', 'el2020' => '14.4394444444444'),
            '15M035004F' => array('el2021' => '15.9444444444444', 'el2020' => '0'),
            '15M101236N' => array('el2021' => '16.7777777777778', 'el2020' => '14.8038888888889'),
            '15M101240N' => array('el2021' => '16.7222222222222', 'el2020' => '15.2977777777778'),
            '15M101676N' => array('el2021' => '16.4444444444444', 'el2020' => '14.8266666666667'),
            '15M101712N' => array('el2021' => '16.7777777777778', 'el2020' => '15.0911111111111'),
            '15M101770N' => array('el2021' => '16.5555555555556', 'el2020' => '14.6238888888889'),
            '15M101904N' => array('el2021' => '16.8888888888889', 'el2020' => '15.19'),
            '15M101950N' => array('el2021' => '16.5555555555556', 'el2020' => '0'),
            '15M700038P' => array('el2021' => '16.6111111111111', 'el2020' => '15.0277777777778'),
            '16A100651N' => array('el2021' => '16.1666666666667', 'el2020' => '15.6538888888889'),
            '16A100777N' => array('el2021' => '16', 'el2020' => '15.7322222222222'),
            '16A100805N' => array('el2021' => '16.6666666666667', 'el2020' => '15.45'),
            '16A101004N' => array('el2021' => '11.9444444444444', 'el2020' => '15.7694444444444'),
            '16A500111O' => array('el2021' => '16.5555555555556', 'el2020' => '15.5311111111111'),
            '16A500247O' => array('el2021' => '16.3333333333333', 'el2020' => '0'),
            '16B000027A' => array('el2021' => '16.1666666666667', 'el2020' => '0'),
            '16B100401N' => array('el2021' => '16', 'el2020' => '15.2266666666667'),
            '16B100713N' => array('el2021' => '16.8888888888889', 'el2020' => '15.6727777777778'),
            '16B100933N' => array('el2021' => '16.5555555555556', 'el2020' => '15.4561111111111'),
            '16B101250N' => array('el2021' => '16.7777777777778', 'el2020' => '15.6588888888889'),
            '16B500106O' => array('el2021' => '16.8333333333333', 'el2020' => '15.5461111111111'),
            '16C065019K' => array('el2021' => '16.0555555555556', 'el2020' => '14.9533333333333'),
            '16C100245N' => array('el2021' => '16.8333333333333', 'el2020' => '15.3027777777778'),
            '16C100395N' => array('el2021' => '16.1666666666667', 'el2020' => '15.24'),
            '16C100910N' => array('el2021' => '16.3333333333333', 'el2020' => '15.0338888888889'),
            '16C101012N' => array('el2021' => '16.7222222222222', 'el2020' => '15.0655555555556'),
            '16C101289N' => array('el2021' => '16.3333333333333', 'el2020' => '15.2772222222222'),
            '16C101948N' => array('el2021' => '16.5555555555556', 'el2020' => '0'),
            '16C500036O' => array('el2021' => '16.6666666666667', 'el2020' => '15.2427777777778'),
            '16D065023K' => array('el2021' => '16.8333333333333', 'el2020' => '15.5333333333333'),
            '16D100130N' => array('el2021' => '16.5555555555556', 'el2020' => '15.1316666666667'),
            '16D100250N' => array('el2021' => '16.2222222222222', 'el2020' => '14.1366666666667'),
            '16D100263N' => array('el2021' => '16.7222222222222', 'el2020' => '15.4161111111111'),
            '16D100299N' => array('el2021' => '16.7222222222222', 'el2020' => '15.1661111111111'),
            '16D100320N' => array('el2021' => '16.3888888888889', 'el2020' => '15.6244444444444'),
            '16D100484N' => array('el2021' => '16.8888888888889', 'el2020' => '15.5133333333333'),
            '16D100498N' => array('el2021' => '15.7222222222222', 'el2020' => '14.3127777777778'),
            '16D100507N' => array('el2021' => '16.3888888888889', 'el2020' => '13.7038888888889'),
            '16D100767N' => array('el2021' => '16.5', 'el2020' => '13.8638888888889'),
            '16D100986N' => array('el2021' => '16.3333333333333', 'el2020' => '15.1927777777778'),
            '16D101224N' => array('el2021' => '16.8333333333333', 'el2020' => '15.5777777777778'),
            '16D500037O' => array('el2021' => '16.6666666666667', 'el2020' => '15.2'),
            '16E020001C' => array('el2021' => '15.7222222222222', 'el2020' => '0'),
            '16E101621N' => array('el2021' => '16.7222222222222', 'el2020' => '15.4327777777778'),
            '16E101671N' => array('el2021' => '16.7222222222222', 'el2020' => '15.2816666666667'),
            '16E101776N' => array('el2021' => '16.7222222222222', 'el2020' => '15.0805555555556'),
            '16E500009O' => array('el2021' => '16.5555555555556', 'el2020' => '15.1133333333333'),
            '16E500021O' => array('el2021' => '16.4444444444444', 'el2020' => '15.3472222222222'),
            '16E500022O' => array('el2021' => '16.7222222222222', 'el2020' => '15.2433333333333'),
            '16E700066P' => array('el2021' => '16.0555555555556', 'el2020' => '15.1272222222222'),
            '16E700069P' => array('el2021' => '16.1111111111111', 'el2020' => '15.3322222222222'),
            '16G065032K' => array('el2021' => '16.8888888888889', 'el2020' => '15.2727777777778'),
            '16G100878N' => array('el2021' => '16.8888888888889', 'el2020' => '15.1288888888889'),
            '16G101254N' => array('el2021' => '16.2777777777778', 'el2020' => '14.8994444444444'),
            '16H100390N' => array('el2021' => '16.2222222222222', 'el2020' => '14.3544444444444'),
            '16H100864N' => array('el2021' => '16.7777777777778', 'el2020' => '14.5066666666667'),
            '16H100957N' => array('el2021' => '16.2222222222222', 'el2020' => '14.8927777777778'),
            '16H101016N' => array('el2021' => '16.3333333333333', 'el2020' => '15.3633333333333'),
            '16H500098O' => array('el2021' => '16', 'el2020' => '14.9894444444444'),
            '16J100095N' => array('el2021' => '16.4444444444444', 'el2020' => '14.6877777777778'),
            '16J100200N' => array('el2021' => '15.7222222222222', 'el2020' => '14.3'),
            '16J100887N' => array('el2021' => '16', 'el2020' => '14.75'),
            '16J101248N' => array('el2021' => '16.8333333333333', 'el2020' => '14.8622222222222'),
            '16J101656N' => array('el2021' => '16.7777777777778', 'el2020' => '14.9066666666667'),
            '16J101664N' => array('el2021' => '16.6111111111111', 'el2020' => '12.7088888888889'),
            '16J101783N' => array('el2021' => '16.5555555555556', 'el2020' => '14.8183333333333'),
            '16J101787N' => array('el2021' => '16.3333333333333', 'el2020' => '14.9455555555556'),
            '16J500007O' => array('el2021' => '16.3333333333333', 'el2020' => '0'),
            '16J500082O' => array('el2021' => '16', 'el2020' => '15.1755555555556'),
            '16K000013A' => array('el2021' => '16.1666666666667', 'el2020' => '0'),
            '16K000052A' => array('el2021' => '16.3333333333333', 'el2020' => '0'),
            '16K000189A' => array('el2021' => '16.6111111111111', 'el2020' => '14.8233333333333'),
            '16K010045B' => array('el2021' => '6.94444444444444', 'el2020' => '0'),
            '16K020017C' => array('el2021' => '14.9444444444444', 'el2020' => '0'),
            '16K100426N' => array('el2021' => '16.5555555555556', 'el2020' => '14.535'),
            '16K100448N' => array('el2021' => '16.2222222222222', 'el2020' => '11.7238888888889'),
            '16K100482N' => array('el2021' => '16.6666666666667', 'el2020' => '12.8666666666667'),
            '16K100755N' => array('el2021' => '16.8888888888889', 'el2020' => '14.1938888888889'),
            '16K100886N' => array('el2021' => '16.5', 'el2020' => '14.7772222222222'),
            '16K101336N' => array('el2021' => '16.3333333333333', 'el2020' => '14.5872222222222'),
            '16K101618N' => array('el2021' => '16.5', 'el2020' => '11.0872222222222'),
            '16K101623N' => array('el2021' => '16.2222222222222', 'el2020' => '14.98'),
            '16K101624N' => array('el2021' => '15.8888888888889', 'el2020' => '14.0261111111111'),
            '16K101626N' => array('el2021' => '16.8888888888889', 'el2020' => '14.8166666666667'),
            '16K101810N' => array('el2021' => '16.5', 'el2020' => '14.98'),
            '16K500070O' => array('el2021' => '16.7777777777778', 'el2020' => '15.0216666666667'),
            '16L075007L' => array('el2021' => '16.1666666666667', 'el2020' => '0'),
            '16L100240N' => array('el2021' => '16.6111111111111', 'el2020' => '14.7216666666667'),
            '16L100384N' => array('el2021' => '16.2222222222222', 'el2020' => '15'),
            '16L100396N' => array('el2021' => '10.7777777777778', 'el2020' => '14.6255555555556'),
            '16L100716N' => array('el2021' => '16.6666666666667', 'el2020' => '14.8305555555556'),
            '16L101673N' => array('el2021' => '17.2222222222222', 'el2020' => '14.65'),
            '16M000181A' => array('el2021' => '16.6111111111111', 'el2020' => '14.6388888888889'),
            '16M027032E' => array('el2021' => '15.5555555555556', 'el2020' => '0'),
            '16M100088N' => array('el2021' => '16.5', 'el2020' => '14.4127777777778'),
            '16M100253N' => array('el2021' => '16.7222222222222', 'el2020' => '13.6227777777778'),
            '16M100392N' => array('el2021' => '15.6111111111111', 'el2020' => '14.9255555555556'),
            '16M100708N' => array('el2021' => '16.6111111111111', 'el2020' => '14.2916666666667'),
            '16M100710N' => array('el2021' => '16.3888888888889', 'el2020' => '14.6538888888889'),
            '16M101020N' => array('el2021' => '16.6111111111111', 'el2020' => '14.7222222222222'),
            '16M101601N' => array('el2021' => '17.1666666666667', 'el2020' => '14.9783333333333'),
            '16M101617N' => array('el2021' => '16.4444444444444', 'el2020' => '14.7422222222222'),
            '16M106540N' => array('el2021' => '16.7222222222222', 'el2020' => '13.1038888888889'),
            '16M700008P' => array('el2021' => '16.2222222222222', 'el2020' => '0'),
            '17A100310N' => array('el2021' => '16.6666666666667', 'el2020' => '16.0038888888889'),
            '17A100565N' => array('el2021' => '16.5', 'el2020' => '15.6466666666667'),
            '17A100709N' => array('el2021' => '11.5', 'el2020' => '15.1266666666667'),
            '17A100827N' => array('el2021' => '16.8333333333333', 'el2020' => '15.7694444444444'),
            '17A100853N' => array('el2021' => '16.5555555555556', 'el2020' => '15.7966666666667'),
            '17A100859N' => array('el2021' => '16.0555555555556', 'el2020' => '15.8527777777778'),
            '17A100942N' => array('el2021' => '16.8333333333333', 'el2020' => '15.7433333333333'),
            '17A100997N' => array('el2021' => '16.8333333333333', 'el2020' => '15.8177777777778'),
            '17A101007N' => array('el2021' => '16.7777777777778', 'el2020' => '15.9172222222222'),
            '17A101036N' => array('el2021' => '16.5555555555556', 'el2020' => '14.9394444444444'),
            '17A101583N' => array('el2021' => '16.1666666666667', 'el2020' => '15.1322222222222'),
            '17A101881N' => array('el2021' => '16.6666666666667', 'el2020' => '15.4588888888889'),
            '17A101893N' => array('el2021' => '15.5555555555556', 'el2020' => '15.4044444444444'),
            '17A106531N' => array('el2021' => '16.1666666666667', 'el2020' => '0'),
            '17A500066O' => array('el2021' => '15.9444444444444', 'el2020' => '15.66'),
            '17A500243O' => array('el2021' => '16.3333333333333', 'el2020' => '0'),
            '17B020011C' => array('el2021' => '15.7777777777778', 'el2020' => '0'),
            '17B100069N' => array('el2021' => '16.4444444444444', 'el2020' => '11.2755555555556'),
            '17B100988N' => array('el2021' => '16.1111111111111', 'el2020' => '15.3044444444444'),
            '17B101662N' => array('el2021' => '16.5', 'el2020' => '15.1733333333333'),
            '17C100442N' => array('el2021' => '16.3888888888889', 'el2020' => '15.4372222222222'),
            '17C100816N' => array('el2021' => '16.6111111111111', 'el2020' => '14.1661111111111'),
            '17C100917N' => array('el2021' => '16.7777777777778', 'el2020' => '15.7283333333333'),
            '17C100964N' => array('el2021' => '16.1111111111111', 'el2020' => '15.3827777777778'),
            '17C101255N' => array('el2021' => '16.6111111111111', 'el2020' => '15.3316666666667'),
            '17C101620N' => array('el2021' => '10.7777777777778', 'el2020' => '14.2433333333333'),
            '17D000069A' => array('el2021' => '16.2777777777778', 'el2020' => '12.4722222222222'),
            '17D100381N' => array('el2021' => '16.5', 'el2020' => '14.9361111111111'),
            '17D100524N' => array('el2021' => '11.8888888888889', 'el2020' => '13.6422222222222'),
            '17D100885N' => array('el2021' => '16.8888888888889', 'el2020' => '15.1483333333333'),
            '17D100979N' => array('el2021' => '16.6111111111111', 'el2020' => '15.0755555555556'),
            '17D500071O' => array('el2021' => '16', 'el2020' => '15.2088888888889'),
            '17E100128N' => array('el2021' => '16.8888888888889', 'el2020' => '15.1666666666667'),
            '17E100142N' => array('el2021' => '16.7777777777778', 'el2020' => '15.1244444444444'),
            '17E100443N' => array('el2021' => '16.4444444444444', 'el2020' => '14.9638888888889'),
            '17E100938N' => array('el2021' => '16.5', 'el2020' => '15.0961111111111'),
            '17E101361N' => array('el2021' => '17.2222222222222', 'el2020' => '14.6888888888889'),
            '17E101599N' => array('el2021' => '17.3333333333333', 'el2020' => '14.3205555555556'),
            '17E101686N' => array('el2021' => '16.7222222222222', 'el2020' => '14.7838888888889'),
            '17E700001P' => array('el2021' => '16.2777777777778', 'el2020' => '15.0138888888889'),
            '17F065029K' => array('el2021' => '16.7777777777778', 'el2020' => '14.7411111111111'),
            '17F101552N' => array('el2021' => '16.6111111111111', 'el2020' => '14.9322222222222'),
            '17G000037A' => array('el2021' => '16.1666666666667', 'el2020' => '15.395'),
            '17G000056A' => array('el2021' => '16.2777777777778', 'el2020' => '15.1366666666667'),
            '17G000064A' => array('el2021' => '16.3333333333333', 'el2020' => '14.6766666666667'),
            '17G020014C' => array('el2021' => '15.8333333333333', 'el2020' => '0'),
            '17G100433N' => array('el2021' => '16.8333333333333', 'el2020' => '14.7516666666667'),
            '17G100981N' => array('el2021' => '16.7222222222222', 'el2020' => '14.8655555555556'),
            '17G101611N' => array('el2021' => '16.6111111111111', 'el2020' => '14.5494444444444'),
            '17G101713N' => array('el2021' => '16.1666666666667', 'el2020' => '14.5577777777778'),
            '17G500156O' => array('el2021' => '16.5', 'el2020' => '0'),
            '17H100394N' => array('el2021' => '12.7222222222222', 'el2020' => '14.0577777777778'),
            '17H700050P' => array('el2021' => '16.1111111111111', 'el2020' => '0'),
            '17J000012A' => array('el2021' => '16.1666666666667', 'el2020' => '0'),
            '17J000023A' => array('el2021' => '15.8888888888889', 'el2020' => '0'),
            '17J100235N' => array('el2021' => '16.3888888888889', 'el2020' => '14.4088888888889'),
            '17J100727N' => array('el2021' => '16.9444444444444', 'el2020' => '14.4166666666667'),
            '17J100736N' => array('el2021' => '12.7222222222222', 'el2020' => '14.3944444444444'),
            '17J100749N' => array('el2021' => '14.5', 'el2020' => '14.495'),
            '17J100843N' => array('el2021' => '16.7222222222222', 'el2020' => '14.2233333333333'),
            '17J100848N' => array('el2021' => '16.5', 'el2020' => '11.5961111111111'),
            '17J100899N' => array('el2021' => '13.6111111111111', 'el2020' => '14.5194444444444'),
            '17J101139N' => array('el2021' => '16.1111111111111', 'el2020' => '14.4238888888889'),
            '17J101360N' => array('el2021' => '16.6111111111111', 'el2020' => '14.4388888888889'),
            '17J101365N' => array('el2021' => '16.7777777777778', 'el2020' => '14.1694444444444'),
            '17J101603N' => array('el2021' => '17.2222222222222', 'el2020' => '14.1683333333333'),
            '17J101612N' => array('el2021' => '16.6111111111111', 'el2020' => '14.3816666666667'),
            '17J101679N' => array('el2021' => '16.5', 'el2020' => '14.3127777777778'),
            '17J101830N' => array('el2021' => '16.8333333333333', 'el2020' => '11.7605555555556'),
            '17J101831N' => array('el2021' => '17', 'el2020' => '14.4083333333333'),
            '17J101843N' => array('el2021' => '15.7777777777778', 'el2020' => '14.4755555555556'),
            '17J101851N' => array('el2021' => '16.2777777777778', 'el2020' => '14.545'),
            '17J101905N' => array('el2021' => '16.8888888888889', 'el2020' => '14.0016666666667'),
            '17J101964N' => array('el2021' => '16.8333333333333', 'el2020' => '14.4594444444444'),
            '17J500046O' => array('el2021' => '15.8888888888889', 'el2020' => '14.3466666666667'),
            '17J700045P' => array('el2021' => '16.2222222222222', 'el2020' => '14.2483333333333'),
            '17K065013K' => array('el2021' => '16.7777777777778', 'el2020' => '0'),
            '17K100166N' => array('el2021' => '16.7222222222222', 'el2020' => '14.2644444444444'),
            '17K100169N' => array('el2021' => '16.5', 'el2020' => '14.1483333333333'),
            '17K100407N' => array('el2021' => '12', 'el2020' => '14.1966666666667'),
            '17K100414N' => array('el2021' => '15.6111111111111', 'el2020' => '13.6044444444444'),
            '17K100500N' => array('el2021' => '16.9444444444444', 'el2020' => '14.3416666666667'),
            '17K100589N' => array('el2021' => '16.6111111111111', 'el2020' => '14.45'),
            '17K100668N' => array('el2021' => '16.3888888888889', 'el2020' => '14.4805555555556'),
            '17K100681N' => array('el2021' => '16.6111111111111', 'el2020' => '13.9594444444444'),
            '17K100759N' => array('el2021' => '16.5', 'el2020' => '14.2305555555556'),
            '17K100962N' => array('el2021' => '16.1111111111111', 'el2020' => '14.2294444444444'),
            '17K100968N' => array('el2021' => '15.3333333333333', 'el2020' => '14.29'),
            '17K101074N' => array('el2021' => '16.6111111111111', 'el2020' => '14.33'),
            '17K101109N' => array('el2021' => '16.5555555555556', 'el2020' => '14.4255555555556'),
            '17K101272N' => array('el2021' => '16.7222222222222', 'el2020' => '14.0977777777778'),
            '17K101337N' => array('el2021' => '17.0555555555556', 'el2020' => '14.1383333333333'),
            '17K101693N' => array('el2021' => '17', 'el2020' => '13.9455555555556'),
            '17K500065O' => array('el2021' => '16.6111111111111', 'el2020' => '14.0405555555556'),
            '17K500086O' => array('el2021' => '17', 'el2020' => '14.3144444444444'),
            '17K500097O' => array('el2021' => '8.66666666666667', 'el2020' => '0'),
            '17K700089P' => array('el2021' => '16.6111111111111', 'el2020' => '14.1722222222222'),
            '17L000192A' => array('el2021' => '17', 'el2020' => '14.1366666666667'),
            '17L100532N' => array('el2021' => '16.4444444444444', 'el2020' => '13.8183333333333'),
            '17L100772N' => array('el2021' => '16.8333333333333', 'el2020' => '14.1516666666667'),
            '17L100838N' => array('el2021' => '16.8333333333333', 'el2020' => '14.2044444444444'),
            '17L100858N' => array('el2021' => '16.6111111111111', 'el2020' => '14.1194444444444'),
            '17L100877N' => array('el2021' => '16.7777777777778', 'el2020' => '14.0538888888889'),
            '17L101331N' => array('el2021' => '16.2222222222222', 'el2020' => '13.7105555555556'),
            '17L101584N' => array('el2021' => '16.3333333333333', 'el2020' => '14.0005555555556'),
            '17L101594N' => array('el2021' => '16.7777777777778', 'el2020' => '14.1827777777778'),
            '17L101746N' => array('el2021' => '16.2222222222222', 'el2020' => '14.1466666666667'),
            '17L101811N' => array('el2021' => '16.8333333333333', 'el2020' => '14.085'),
            '17L101914N' => array('el2021' => '16.7222222222222', 'el2020' => '14.0722222222222'),
            '17L105527N' => array('el2021' => '16.6666666666667', 'el2020' => '12.6511111111111'),
            '17M000020A' => array('el2021' => '15.8888888888889', 'el2020' => '0'),
            '17M000072A' => array('el2021' => '16.0555555555556', 'el2020' => '13.4283333333333'),
            '17M000087A' => array('el2021' => '15.7222222222222', 'el2020' => '0'),
            '17M010051B' => array('el2021' => '6.83333333333333', 'el2020' => '0'),
            '17M020008C' => array('el2021' => '15.2222222222222', 'el2020' => '0'),
            '17M027021E' => array('el2021' => '15.6111111111111', 'el2020' => '0'),
            '17M100090N' => array('el2021' => '16.3333333333333', 'el2020' => '13.8305555555556'),
            '17M100247N' => array('el2021' => '16.7777777777778', 'el2020' => '13.8838888888889'),
            '17M100256N' => array('el2021' => '16.4444444444444', 'el2020' => '13.7716666666667'),
            '17M100257N' => array('el2021' => '16.6666666666667', 'el2020' => '13.6572222222222'),
            '17M100303N' => array('el2021' => '15.8333333333333', 'el2020' => '13.4527777777778'),
            '17M100577N' => array('el2021' => '16.3333333333333', 'el2020' => '13.6961111111111'),
            '17M100692N' => array('el2021' => '16.2777777777778', 'el2020' => '11.1822222222222'),
            '17M100719N' => array('el2021' => '16.5555555555556', 'el2020' => '13.5627777777778'),
            '17M100730N' => array('el2021' => '16.6111111111111', 'el2020' => '13.6061111111111'),
            '17M100734N' => array('el2021' => '15.6111111111111', 'el2020' => '13.3927777777778'),
            '17M100750N' => array('el2021' => '16.8333333333333', 'el2020' => '13.2172222222222'),
            '17M100757N' => array('el2021' => '16.2222222222222', 'el2020' => '13.8011111111111'),
            '17M100790N' => array('el2021' => '16.7222222222222', 'el2020' => '13.6227777777778'),
            '17M100854N' => array('el2021' => '11.5555555555556', 'el2020' => '13.8622222222222'),
            '17M100892N' => array('el2021' => '16.7222222222222', 'el2020' => '13.8766666666667'),
            '17M100921N' => array('el2021' => '16.8333333333333', 'el2020' => '14.085'),
            '17M101182N' => array('el2021' => '16.8888888888889', 'el2020' => '13.8977777777778'),
            '17M101194N' => array('el2021' => '16.0555555555556', 'el2020' => '13.6161111111111'),
            '17M101270N' => array('el2021' => '16.1666666666667', 'el2020' => '13.8466666666667'),
            '17M101292N' => array('el2021' => '16.5555555555556', 'el2020' => '13.7505555555556'),
            '17M101344N' => array('el2021' => '16.3333333333333', 'el2020' => '13.6944444444444'),
            '17M101588N' => array('el2021' => '16.9444444444444', 'el2020' => '13.4544444444444'),
            '17M101595N' => array('el2021' => '16.9444444444444', 'el2020' => '13.8666666666667'),
            '17M101885N' => array('el2021' => '16.5555555555556', 'el2020' => '13.8494444444444'),
            '17M500026O' => array('el2021' => '16.2222222222222', 'el2020' => '0'),
            '17M500040O' => array('el2021' => '16.3333333333333', 'el2020' => '13.7944444444444'),
            '17M700034P' => array('el2021' => '16.5', 'el2020' => '6.93888888888889'),
            '17M700063P' => array('el2021' => '15.9444444444444', 'el2020' => '13.7361111111111'),
            '18A000163A' => array('el2021' => '16.8333333333333', 'el2020' => '15.8922222222222'),
            '18A000174A' => array('el2021' => '17.1111111111111', 'el2020' => '15.5538888888889'),
            '18A000225A' => array('el2021' => '17.0555555555556', 'el2020' => '15.7533333333333'),
            '18A000231A' => array('el2021' => '16.4444444444444', 'el2020' => '15.6827777777778'),
            '18A000438A' => array('el2021' => '16', 'el2020' => '0'),
            '18A020018C' => array('el2021' => '14.7777777777778', 'el2020' => '0'),
            '18A044005H' => array('el2021' => '15.2222222222222', 'el2020' => '0'),
            '18A100111N' => array('el2021' => '16.3888888888889', 'el2020' => '15.7372222222222'),
            '18A100305N' => array('el2021' => '16.6666666666667', 'el2020' => '15.5311111111111'),
            '18A100809N' => array('el2021' => '16.5555555555556', 'el2020' => '15.8188888888889'),
            '18A100820N' => array('el2021' => '16.5555555555556', 'el2020' => '15.5988888888889'),
            '18A100826N' => array('el2021' => '16.2777777777778', 'el2020' => '15.7388888888889'),
            '18A100832N' => array('el2021' => '16.6666666666667', 'el2020' => '15.7816666666667'),
            '18A101144N' => array('el2021' => '14.7777777777778', 'el2020' => '15.2805555555556'),
            '18A101291N' => array('el2021' => '16.5', 'el2020' => '15.4061111111111'),
            '18A101340N' => array('el2021' => '16.5', 'el2020' => '15.7538888888889'),
            '18A101350N' => array('el2021' => '16.6111111111111', 'el2020' => '15.4888888888889'),
            '18A101614N' => array('el2021' => '16.6666666666667', 'el2020' => '15.6811111111111'),
            '18A101634N' => array('el2021' => '16.3333333333333', 'el2020' => '15.3738888888889'),
            '18A101697N' => array('el2021' => '16.6111111111111', 'el2020' => '15.695'),
            '18A101847N' => array('el2021' => '16.6666666666667', 'el2020' => '15.875'),
            '18A101987N' => array('el2021' => '16.8888888888889', 'el2020' => '15.7094444444444'),
            '18A500107O' => array('el2021' => '16.3888888888889', 'el2020' => '15.6694444444444'),
            '18A500116O' => array('el2021' => '16.6111111111111', 'el2020' => '15.8466666666667'),
            '18A500250O' => array('el2021' => '16.8888888888889', 'el2020' => '15.9027777777778'),
            '18B000008A' => array('el2021' => '15.7222222222222', 'el2020' => '0'),
            '18B000026A' => array('el2021' => '15.8333333333333', 'el2020' => '0'),
            '18B000039A' => array('el2021' => '15.5', 'el2020' => '0'),
            '18B000143A' => array('el2021' => '17.1111111111111', 'el2020' => '14.9283333333333'),
            '18B075033L' => array('el2021' => '15.4444444444444', 'el2020' => '0'),
            '18B100065N' => array('el2021' => '16.3333333333333', 'el2020' => '15.1711111111111'),
            '18B100712N' => array('el2021' => '16.3888888888889', 'el2020' => '15.1694444444444'),
            '18B100744N' => array('el2021' => '16.5', 'el2020' => '15.3622222222222'),
            '18B100808N' => array('el2021' => '16.0555555555556', 'el2020' => '15.0161111111111'),
            '18B100882N' => array('el2021' => '16.3888888888889', 'el2020' => '15.0838888888889'),
            '18B100898N' => array('el2021' => '16.6666666666667', 'el2020' => '15.1838888888889'),
            '18B100943N' => array('el2021' => '14.7777777777778', 'el2020' => '14.8494444444444'),
            '18B100976N' => array('el2021' => '16.3888888888889', 'el2020' => '14.9888888888889'),
            '18B101019N' => array('el2021' => '16.8888888888889', 'el2020' => '15.53'),
            '18B101031N' => array('el2021' => '16.8333333333333', 'el2020' => '15.3922222222222'),
            '18B101032N' => array('el2021' => '16.6111111111111', 'el2020' => '15.3744444444444'),
            '18B101294N' => array('el2021' => '16.0555555555556', 'el2020' => '11.9288888888889'),
            '18B101668N' => array('el2021' => '16.6111111111111', 'el2020' => '15.3766666666667'),
            '18B101669N' => array('el2021' => '16.2222222222222', 'el2020' => '15.1677777777778'),
            '18B101675N' => array('el2021' => '16.8333333333333', 'el2020' => '15.0261111111111'),
            '18B101744N' => array('el2021' => '16.1666666666667', 'el2020' => '15.2788888888889'),
            '18B101854N' => array('el2021' => '16.6111111111111', 'el2020' => '15.3344444444444'),
            '18B101879N' => array('el2021' => '16.4444444444444', 'el2020' => '15.1116666666667'),
            '18B101912N' => array('el2021' => '16.8888888888889', 'el2020' => '15.0572222222222'),
            '18B101921N' => array('el2021' => '17.3333333333333', 'el2020' => '15.4844444444444'),
            '18B106225N' => array('el2021' => '16.3888888888889', 'el2020' => '13.4055555555556'),
            '18B500079O' => array('el2021' => '16.4444444444444', 'el2020' => '0'),
            '18B500103O' => array('el2021' => '16.7222222222222', 'el2020' => '14.975'),
            '18B700025P' => array('el2021' => '16.2777777777778', 'el2020' => '0'),
            '18C000021A' => array('el2021' => '15.3888888888889', 'el2020' => '0'),
            '18C000038A' => array('el2021' => '16.0555555555556', 'el2020' => '0'),
            '18C000040A' => array('el2021' => '16.1666666666667', 'el2020' => '0'),
            '18C000177A' => array('el2021' => '17.2222222222222', 'el2020' => '15.0005555555556'),
            '18C010003B' => array('el2021' => '16.0555555555556', 'el2020' => '0'),
            '18C075028L' => array('el2021' => '15.6111111111111', 'el2020' => '0'),
            '18C075036L' => array('el2021' => '16', 'el2020' => '0'),
            '18C100009N' => array('el2021' => '16.6666666666667', 'el2020' => '0'),
            '18C100085N' => array('el2021' => '16.4444444444444', 'el2020' => '14.5588888888889'),
            '18C100113N' => array('el2021' => '16.3888888888889', 'el2020' => '14.9716666666667'),
            '18C100145N' => array('el2021' => '16.8333333333333', 'el2020' => '14.7366666666667'),
            '18C100170N' => array('el2021' => '16.6111111111111', 'el2020' => '15.3077777777778'),
            '18C100173N' => array('el2021' => '16.3333333333333', 'el2020' => '14.6938888888889'),
            '18C100202N' => array('el2021' => '16.4444444444444', 'el2020' => '14.9738888888889'),
            '18C100273N' => array('el2021' => '16.2222222222222', 'el2020' => '14.9716666666667'),
            '18C100674N' => array('el2021' => '16.2222222222222', 'el2020' => '14.8461111111111'),
            '18C100693N' => array('el2021' => '16.1666666666667', 'el2020' => '14.5011111111111'),
            '18C100741N' => array('el2021' => '16.8333333333333', 'el2020' => '14.9177777777778'),
            '18C100745N' => array('el2021' => '16.6111111111111', 'el2020' => '14.9477777777778'),
            '18C100813N' => array('el2021' => '16.6666666666667', 'el2020' => '15.1416666666667'),
            '18C100884N' => array('el2021' => '16.6666666666667', 'el2020' => '14.8072222222222'),
            '18C100939N' => array('el2021' => '16.7222222222222', 'el2020' => '14.7783333333333'),
            '18C101008N' => array('el2021' => '16.6666666666667', 'el2020' => '15.0183333333333'),
            '18C101011N' => array('el2021' => '16.7777777777778', 'el2020' => '14.9883333333333'),
            '18C101173N' => array('el2021' => '16.8333333333333', 'el2020' => '15.195'),
            '18C101257N' => array('el2021' => '16.3333333333333', 'el2020' => '14.3238888888889'),
            '18C101288N' => array('el2021' => '16.8333333333333', 'el2020' => '15.0594444444444'),
            '18C101298N' => array('el2021' => '15.8888888888889', 'el2020' => '15.1383333333333'),
            '18C101299N' => array('el2021' => '16.5', 'el2020' => '14.5822222222222'),
            '18C101333N' => array('el2021' => '16.9444444444444', 'el2020' => '15.0033333333333'),
            '18C101566N' => array('el2021' => '16.7777777777778', 'el2020' => '14.7088888888889'),
            '18C101577N' => array('el2021' => '16.2777777777778', 'el2020' => '10.9744444444444'),
            '18C101587N' => array('el2021' => '17.2222222222222', 'el2020' => '15.1844444444444'),
            '18C101688N' => array('el2021' => '17', 'el2020' => '15.1266666666667'),
            '18C101731N' => array('el2021' => '11.3888888888889', 'el2020' => '14.7622222222222'),
            '18C101884N' => array('el2021' => '16.7777777777778', 'el2020' => '14.8494444444444'),
            '18C102010N' => array('el2021' => '17.1111111111111', 'el2020' => '14.8066666666667'),
            '18C106518N' => array('el2021' => '15.8888888888889', 'el2020' => '12.7094444444444'),
            '18C500061O' => array('el2021' => '16.1111111111111', 'el2020' => '14.6255555555556'),
            '18C700051P' => array('el2021' => '16.1666666666667', 'el2020' => '0'),
            '18C700093P' => array('el2021' => '16', 'el2020' => '14.7666666666667'),
            '18D000067A' => array('el2021' => '16.0555555555556', 'el2020' => '13.5955555555556'),
            '18D000141A' => array('el2021' => '17.1111111111111', 'el2020' => '14.4138888888889'),
            '18D010014B' => array('el2021' => '15.5555555555556', 'el2020' => '0'),
            '18D010018B' => array('el2021' => '14.6111111111111', 'el2020' => '0'),
            '18D010019B' => array('el2021' => '16.2222222222222', 'el2020' => '0'),
            '18D100008N' => array('el2021' => '16.1666666666667', 'el2020' => '0'),
            '18D100022N' => array('el2021' => '16.6666666666667', 'el2020' => '0'),
            '18D100071N' => array('el2021' => '16.8333333333333', 'el2020' => '14.0177777777778'),
            '18D100291N' => array('el2021' => '16.2222222222222', 'el2020' => '14.7344444444444'),
            '18D100292N' => array('el2021' => '13.2222222222222', 'el2020' => '14.6822222222222'),
            '18D100300N' => array('el2021' => '16.7222222222222', 'el2020' => '14.8794444444444'),
            '18D100379N' => array('el2021' => '16.5555555555556', 'el2020' => '14.3344444444444'),
            '18D101368N' => array('el2021' => '16.7777777777778', 'el2020' => '14.4294444444444'),
            '18D101580N' => array('el2021' => '17.0555555555556', 'el2020' => '14.8627777777778'),
            '18D101609N' => array('el2021' => '16.8888888888889', 'el2020' => '14.5833333333333'),
            '18D101777N' => array('el2021' => '16.3888888888889', 'el2020' => '14.6816666666667'),
            '18D101801N' => array('el2021' => '16.7777777777778', 'el2020' => '14.7666666666667'),
            '18D101838N' => array('el2021' => '16.9444444444444', 'el2020' => '14.8766666666667'),
            '18D102002N' => array('el2021' => '16.2777777777778', 'el2020' => '14.4177777777778'),
            '18D500076O' => array('el2021' => '16.7777777777778', 'el2020' => '14.7644444444444'),
            '18D500110O' => array('el2021' => '15.4444444444444', 'el2020' => '14.6661111111111'),
            '18D500256O' => array('el2021' => '16.6666666666667', 'el2020' => '14.4611111111111'),
            '18E101027N' => array('el2021' => '16.0555555555556', 'el2020' => '12.5394444444444'),
            '18E101768N' => array('el2021' => '16.4444444444444', 'el2020' => '14.28'),
            '18F065017K' => array('el2021' => '17.3888888888889', 'el2020' => '14.0177777777778'),
            '18F065026K' => array('el2021' => '16.9444444444444', 'el2020' => '14.0433333333333'),
            '18F100311N' => array('el2021' => '16.3333333333333', 'el2020' => '13.5288888888889'),
            '18F100337N' => array('el2021' => '16.7777777777778', 'el2020' => '14.1555555555556'),
            '18F101874N' => array('el2021' => '16.4444444444444', 'el2020' => '13.6405555555556'),
            '18F500087O' => array('el2021' => '16.4444444444444', 'el2020' => '13.8744444444444'),
            '18G000009A' => array('el2021' => '16.0555555555556', 'el2020' => '0'),
            '18G000191A' => array('el2021' => '16.8888888888889', 'el2020' => '13.8622222222222'),
            '18G065020K' => array('el2021' => '16.9444444444444', 'el2020' => '13.7544444444444'),
            '18G075002L' => array('el2021' => '16.0555555555556', 'el2020' => '0'),
            '18G100078N' => array('el2021' => '16.8888888888889', 'el2020' => '13.9194444444444'),
            '18G100110N' => array('el2021' => '16.7222222222222', 'el2020' => '13.6977777777778'),
            '18G100288N' => array('el2021' => '16.8333333333333', 'el2020' => '13.7544444444444'),
            '18G100319N' => array('el2021' => '16.5', 'el2020' => '13.4855555555556'),
            '18G100321N' => array('el2021' => '16.6666666666667', 'el2020' => '13.1544444444444'),
            '18G100325N' => array('el2021' => '15.8333333333333', 'el2020' => '12.78'),
            '18G100327N' => array('el2021' => '16.1666666666667', 'el2020' => '13.0166666666667'),
            '18G100331N' => array('el2021' => '16.6111111111111', 'el2020' => '13.8205555555556'),
            '18G100475N' => array('el2021' => '16.7777777777778', 'el2020' => '13.4438888888889'),
            '18G100893N' => array('el2021' => '16.7222222222222', 'el2020' => '13.8222222222222'),
            '18G100900N' => array('el2021' => '16.0555555555556', 'el2020' => '13.3622222222222'),
            '18G101222N' => array('el2021' => '16.2777777777778', 'el2020' => '13.7522222222222'),
            '18G101273N' => array('el2021' => '16', 'el2020' => '13.32'),
            '18G101349N' => array('el2021' => '17.1111111111111', 'el2020' => '13.865'),
            '18G101692N' => array('el2021' => '16.6111111111111', 'el2020' => '13.0455555555556'),
            '18G101699N' => array('el2021' => '16.8888888888889', 'el2020' => '13.7533333333333'),
            '18G101734N' => array('el2021' => '16.6666666666667', 'el2020' => '13.6244444444444'),
            '18G101982N' => array('el2021' => '16.5', 'el2020' => '13.8744444444444'),
            '18G101988N' => array('el2021' => '16.9444444444444', 'el2020' => '13.7505555555556'),
            '18G101999N' => array('el2021' => '16.3333333333333', 'el2020' => '13.2627777777778'),
            '18G102001N' => array('el2021' => '16.2222222222222', 'el2020' => '13.7533333333333'),
            '18G500060O' => array('el2021' => '16.3888888888889', 'el2020' => '13.7511111111111'),
            '18G500092O' => array('el2021' => '16.2777777777778', 'el2020' => '13.3738888888889'),
            '18G700078P' => array('el2021' => '16.3333333333333', 'el2020' => '13.4761111111111'),
            '18H027011E' => array('el2021' => '16.1666666666667', 'el2020' => '0'),
            '18H101367N' => array('el2021' => '16.8888888888889', 'el2020' => '13.3088888888889'),
            '18H500042O' => array('el2021' => '16.4444444444444', 'el2020' => '12.7666666666667'),
            '18J000065A' => array('el2021' => '16.1666666666667', 'el2020' => '10.3027777777778'),
            '18J000169A' => array('el2021' => '16.7222222222222', 'el2020' => '13.0594444444444'),
            '18J000171A' => array('el2021' => '16.7777777777778', 'el2020' => '13.1272222222222'),
            '18J045006I' => array('el2021' => '16.5555555555556', 'el2020' => '0'),
            '18J090003M' => array('el2021' => '16', 'el2020' => '0'),
            '18J090005M' => array('el2021' => '16.6666666666667', 'el2020' => '0'),
            '18J100066N' => array('el2021' => '15.8888888888889', 'el2020' => '12.8888888888889'),
            '18J100115N' => array('el2021' => '16.2777777777778', 'el2020' => '12.8783333333333'),
            '18J100120N' => array('el2021' => '16.4444444444444', 'el2020' => '12.9344444444444'),
            '18J100376N' => array('el2021' => '16.8333333333333', 'el2020' => '12.835'),
            '18J100517N' => array('el2021' => '16.2777777777778', 'el2020' => '12.835'),
            '18J100621N' => array('el2021' => '16.7222222222222', 'el2020' => '12.6833333333333'),
            '18J100701N' => array('el2021' => '15.9444444444444', 'el2020' => '13.04'),
            '18J100707N' => array('el2021' => '16.1111111111111', 'el2020' => '10.9322222222222'),
            '18J100742N' => array('el2021' => '16.8333333333333', 'el2020' => '13.0433333333333'),
            '18J100751N' => array('el2021' => '16.8333333333333', 'el2020' => '13.3227777777778'),
            '18J100760N' => array('el2021' => '16.7777777777778', 'el2020' => '12.9022222222222'),
            '18J100761N' => array('el2021' => '16.7222222222222', 'el2020' => '13.1433333333333'),
            '18J100797N' => array('el2021' => '16.7777777777778', 'el2020' => '13.0166666666667'),
            '18J100841N' => array('el2021' => '16.1666666666667', 'el2020' => '11.195'),
            '18J100844N' => array('el2021' => '16', 'el2020' => '12.8061111111111'),
            '18J100904N' => array('el2021' => '16.8333333333333', 'el2020' => '13.155'),
            '18J101183N' => array('el2021' => '15.8888888888889', 'el2020' => '13.25'),
            '18J101695N' => array('el2021' => '16.4444444444444', 'el2020' => '12.5561111111111'),
            '18J101700N' => array('el2021' => '16.6111111111111', 'el2020' => '13.2244444444444'),
            '18J101991N' => array('el2021' => '17', 'el2020' => '12.9588888888889'),
            '18J700060P' => array('el2021' => '15.3333333333333', 'el2020' => '12.5572222222222'),
            '18K000146A' => array('el2021' => '16.7777777777778', 'el2020' => '12.485'),
            '18K000147A' => array('el2021' => '16.7777777777778', 'el2020' => '12.3988888888889'),
            '18K010021B' => array('el2021' => '0.833333333333333', 'el2020' => '0'),
            '18K100286N' => array('el2021' => '16.1111111111111', 'el2020' => '12.3366666666667'),
            '18K100301N' => array('el2021' => '16.7222222222222', 'el2020' => '12.8222222222222'),
            '18K100468N' => array('el2021' => '16.5', 'el2020' => '12.2944444444444'),
            '18K100618N' => array('el2021' => '16.5555555555556', 'el2020' => '12.7361111111111'),
            '18K100620N' => array('el2021' => '16.5555555555556', 'el2020' => '13.0283333333333'),
            '18K100660N' => array('el2021' => '14.5', 'el2020' => '12.8361111111111'),
            '18K100729N' => array('el2021' => '16.2222222222222', 'el2020' => '10.9755555555556'),
            '18K100794N' => array('el2021' => '15.3888888888889', 'el2020' => '12.7772222222222'),
            '18K101217N' => array('el2021' => '16.6111111111111', 'el2020' => '12.4011111111111'),
            '18K101246N' => array('el2021' => '16.8333333333333', 'el2020' => '12.7372222222222'),
            '18K101252N' => array('el2021' => '16.3888888888889', 'el2020' => '12.1538888888889'),
            '18K101670N' => array('el2021' => '16.6666666666667', 'el2020' => '12.6527777777778'),
            '18K101954N' => array('el2021' => '17.1666666666667', 'el2020' => '12.86'),
            '18K101958N' => array('el2021' => '16.8888888888889', 'el2020' => '12.4444444444444'),
            '18K101963N' => array('el2021' => '16.7222222222222', 'el2020' => '12.4316666666667'),
            '18K500088O' => array('el2021' => '16.2222222222222', 'el2020' => '12.6394444444444'),
            '18L000138A' => array('el2021' => '16.1111111111111', 'el2020' => '12.0116666666667'),
            '18L065018K' => array('el2021' => '16.7777777777778', 'el2020' => '12.2094444444444'),
            '18L100622N' => array('el2021' => '16.7222222222222', 'el2020' => '12.4472222222222'),
            '18L100677N' => array('el2021' => '15.7222222222222', 'el2020' => '12.305'),
            '18L100684N' => array('el2021' => '16.6111111111111', 'el2020' => '12.3222222222222'),
            '18L101210N' => array('el2021' => '16.3333333333333', 'el2020' => '12.4444444444444'),
            '18L500044O' => array('el2021' => '16.5555555555556', 'el2020' => '12.3783333333333'),
            '18L700065P' => array('el2021' => '16.9444444444444', 'el2020' => '12.5272222222222'),
            '18M027019E' => array('el2021' => '15.4444444444444', 'el2020' => '0'),
            '18M100010N' => array('el2021' => '16.2777777777778', 'el2020' => '0'),
            '18M500081O' => array('el2021' => '16.1666666666667', 'el2020' => '11.2922222222222'),
            '19A000022A' => array('el2021' => '15.8888888888889', 'el2020' => '0'),
            '19A000239A' => array('el2021' => '16.2777777777778', 'el2020' => '0'),
            '19A027002E' => array('el2021' => '14.6666666666667', 'el2020' => '0'),
            '19A027007E' => array('el2021' => '14.3888888888889', 'el2020' => '0'),
            '19A075009L' => array('el2021' => '15.3333333333333', 'el2020' => '0'),
            '19A100079N' => array('el2021' => '16.4444444444444', 'el2020' => '15.2761111111111'),
            '19A100119N' => array('el2021' => '16.4444444444444', 'el2020' => '15.3316666666667'),
            '19A100126N' => array('el2021' => '16.3888888888889', 'el2020' => '15.1666666666667'),
            '19A100915N' => array('el2021' => '11', 'el2020' => '14.8044444444444'),
            '19A101084N' => array('el2021' => '16.4444444444444', 'el2020' => '15.3311111111111'),
            '19A101092N' => array('el2021' => '16.7222222222222', 'el2020' => '15.5016666666667'),
            '19A101118N' => array('el2021' => '16.7777777777778', 'el2020' => '15.2222222222222'),
            '19A101123N' => array('el2021' => '16.6111111111111', 'el2020' => '15.3322222222222'),
            '19A500133O' => array('el2021' => '16.8333333333333', 'el2020' => '15.4977777777778'),
            '19B000059A' => array('el2021' => '16.1111111111111', 'el2020' => '14.5544444444444'),
            '19B027035E' => array('el2021' => '15', 'el2020' => '0'),
            '19B075034L' => array('el2021' => '15.3888888888889', 'el2020' => '0'),
            '19B100336N' => array('el2021' => '15.5555555555556', 'el2020' => '0'),
            '19B101039N' => array('el2021' => '11.4444444444444', 'el2020' => '14.8355555555556'),
            '19B101060N' => array('el2021' => '16.4444444444444', 'el2020' => '15.000555555'),
            '19B101069N' => array('el2021' => '16.7777777777778', 'el2020' => '15.2755555555556'),
            '19B101091N' => array('el2021' => '10.8333333333333', 'el2020' => '14.6966666666667'),
            '19B101093N' => array('el2021' => '16.6111111111111', 'el2020' => '14.4716666666667'),
            '19B101146N' => array('el2021' => '16.5', 'el2020' => '15.0022222222222'),
            '19B101339N' => array('el2021' => '16.4444444444444', 'el2020' => '14.7238888888889'),
            '19B101639N' => array('el2021' => '16.5555555555556', 'el2020' => '14.8866666666667'),
            '19B101822N' => array('el2021' => '16.3888888888889', 'el2020' => '14.8883333333333'),
            '19B101837N' => array('el2021' => '16.8888888888889', 'el2020' => '14.9161111111111'),
            '19B101850N' => array('el2021' => '16.5', 'el2020' => '14.5827777777778'),
            '19B500119O' => array('el2021' => '16.9444444444444', 'el2020' => '14.4722222222222'),
            '19B500120O' => array('el2021' => '16.5', 'el2020' => '14.9738888888889'),
            '19B500130O' => array('el2021' => '16.8888888888889', 'el2020' => '14.9977777777778'),
            '19B500134O' => array('el2021' => '17.2777777777778', 'el2020' => '14.4455555555556'),
            '19B500149O' => array('el2021' => '16.8333333333333', 'el2020' => '15.0572222222222'),
            '19C100144N' => array('el2021' => '16.3888888888889', 'el2020' => '14.3627777777778'),
            '19C100216N' => array('el2021' => '16.8888888888889', 'el2020' => '14.5855555555556'),
            '19C100362N' => array('el2021' => '16.6666666666667', 'el2020' => '14.3877777777778'),
            '19C100650N' => array('el2021' => '16.5555555555556', 'el2020' => '14.2777777777778'),
            '19C101078N' => array('el2021' => '16.2777777777778', 'el2020' => '14.1927777777778'),
            '19C101099N' => array('el2021' => '16.7222222222222', 'el2020' => '14.4455555555556'),
            '19C101104N' => array('el2021' => '16.8888888888889', 'el2020' => '14.5255555555556'),
            '19C101110N' => array('el2021' => '16.7222222222222', 'el2020' => '14.3877777777778'),
            '19C101113N' => array('el2021' => '16.3888888888889', 'el2020' => '14.4188888888889'),
            '19C101119N' => array('el2021' => '16.7222222222222', 'el2020' => '14.2516666666667'),
            '19C101126N' => array('el2021' => '16.8333333333333', 'el2020' => '14.3316666666667'),
            '19C101132N' => array('el2021' => '16.6111111111111', 'el2020' => '14.1938888888889'),
            '19C101140N' => array('el2021' => '16.7777777777778', 'el2020' => '14.1088888888889'),
            '19C101142N' => array('el2021' => '16.2222222222222', 'el2020' => '13.6927777777778'),
            '19C101145N' => array('el2021' => '16.3888888888889', 'el2020' => '11.3338888888889'),
            '19C101151N' => array('el2021' => '16.5', 'el2020' => '14.055'),
            '19C101160N' => array('el2021' => '16.7222222222222', 'el2020' => '14.1655555555556'),
            '19C101165N' => array('el2021' => '16.4444444444444', 'el2020' => '13.53'),
            '19C101167N' => array('el2021' => '16.3888888888889', 'el2020' => '11.7772222222222'),
            '19C101170N' => array('el2021' => '15.6666666666667', 'el2020' => '14.2794444444444'),
            '19C101174N' => array('el2021' => '12.3888888888889', 'el2020' => '13.9727777777778'),
            '19C101949N' => array('el2021' => '16.8888888888889', 'el2020' => '14.0822222222222'),
            '19C102019N' => array('el2021' => '16.6666666666667', 'el2020' => '13.7777777777778'),
            '19C111256N' => array('el2021' => '12.5', 'el2020' => '0'),
            '19C500132O' => array('el2021' => '16.7777777777778', 'el2020' => '14.08'),
            '19C500155O' => array('el2021' => '16.6666666666667', 'el2020' => '13.3905555555556'),
            '19C500192O' => array('el2021' => '16.1111111111111', 'el2020' => '0'),
            '19D000431A' => array('el2021' => '16.3888888888889', 'el2020' => '0'),
            '19D020002C' => array('el2021' => '15.4444444444444', 'el2020' => '0'),
            '19D020023C' => array('el2021' => '15.4444444444444', 'el2020' => '0'),
            '19D027017E' => array('el2021' => '15.7222222222222', 'el2020' => '0'),
            '19D100312N' => array('el2021' => '15.8333333333333', 'el2020' => '12.25'),
            '19D101079N' => array('el2021' => '16.8888888888889', 'el2020' => '13.78'),
            '19D101112N' => array('el2021' => '16.4444444444444', 'el2020' => '13.2788888888889'),
            '19D101127N' => array('el2021' => '11.6666666666667', 'el2020' => '13.6127777777778'),
            '19D101645N' => array('el2021' => '16.2222222222222', 'el2020' => '13.4983333333333'),
            '19D101651N' => array('el2021' => '11.2777777777778', 'el2020' => '13.5855555555556'),
            '19D101740N' => array('el2021' => '16.6666666666667', 'el2020' => '13.665'),
            '19D101759N' => array('el2021' => '15.5555555555556', 'el2020' => '13.3077777777778'),
            '19D101764N' => array('el2021' => '16.2222222222222', 'el2020' => '13.6127777777778'),
            '19D101769N' => array('el2021' => '17', 'el2020' => '13.8055555555556'),
            '19D101773N' => array('el2021' => '15.8333333333333', 'el2020' => '13.8322222222222'),
            '19D101808N' => array('el2021' => '16.8333333333333', 'el2020' => '13.8316666666667'),
            '19D101815N' => array('el2021' => '16.5555555555556', 'el2020' => '13.4455555555556'),
            '19D500131O' => array('el2021' => '16.6666666666667', 'el2020' => '13.9422222222222'),
            '19D700080P' => array('el2021' => '16.6666666666667', 'el2020' => '13.6383333333333'),
            '19E000134A' => array('el2021' => '15.7777777777778', 'el2020' => '0'),
            '19E010020B' => array('el2021' => '0.777777777777778', 'el2020' => '0'),
            '19E100084N' => array('el2021' => '16.5555555555556', 'el2020' => '12.8333333333333'),
            '19E100140N' => array('el2021' => '15.3333333333333', 'el2020' => '12.8633333333333'),
            '19E101155N' => array('el2021' => '16.0555555555556', 'el2020' => '12.7522222222222'),
            '19E101180N' => array('el2021' => '14.2777777777778', 'el2020' => '13.0833333333333'),
            '19E101965N' => array('el2021' => '16.7777777777778', 'el2020' => '12.9744444444444'),
            '19F000066A' => array('el2021' => '16.5', 'el2020' => '11.4722222222222'),
            '19F100073N' => array('el2021' => '16.2777777777778', 'el2020' => '12.1688888888889'),
            '19F100260N' => array('el2021' => '16.0555555555556', 'el2020' => '12.0272222222222'),
            '19F100274N' => array('el2021' => '16.1111111111111', 'el2020' => '12.2211111111111'),
            '19F100279N' => array('el2021' => '16.1666666666667', 'el2020' => '12.2505555555556'),
            '19F100371N' => array('el2021' => '16.5555555555556', 'el2020' => '12.0266666666667'),
            '19F100703N' => array('el2021' => '16.3888888888889', 'el2020' => '11.2761111111111'),
            '19F100717N' => array('el2021' => '16.7777777777778', 'el2020' => '12.2761111111111'),
            '19F100780N' => array('el2021' => '16.8333333333333', 'el2020' => '12.4172222222222'),
            '19F101163N' => array('el2021' => '16.8888888888889', 'el2020' => '12.47'),
            '19F101176N' => array('el2021' => '11.0555555555556', 'el2020' => '12.3616666666667'),
            '19F101187N' => array('el2021' => '16.5', 'el2020' => '12.0572222222222'),
            '19F101189N' => array('el2021' => '16.6666666666667', 'el2020' => '12.2494444444444'),
            '19F101191N' => array('el2021' => '16.6111111111111', 'el2020' => '12.30611111'),
            '19F101196N' => array('el2021' => '11', 'el2020' => '11.8905555555556'),
            '19F101200N' => array('el2021' => '16.8888888888889', 'el2020' => '12.3616666666667'),
            '19F101276N' => array('el2021' => '16.4444444444444', 'el2020' => '12.0811111111111'),
            '19F101660N' => array('el2021' => '17.0555555555556', 'el2020' => '12.3066666666667'),
            '19F101797N' => array('el2021' => '16.3333333333333', 'el2020' => '12.1955555555556'),
            '19F500127O' => array('el2021' => '16.6666666666667', 'el2020' => '12.1133333333333'),
            '19F500137O' => array('el2021' => '16.8333333333333', 'el2020' => '12.1938888888889'),
            '19F500147O' => array('el2021' => '16.3888888888889', 'el2020' => '12.2761111111111'),
            '19F500158O' => array('el2021' => '16.5', 'el2020' => '12.0005555555556'),
            '19G000140A' => array('el2021' => '16.5', 'el2020' => '8.86277777777778'),
            '19G000448A' => array('el2021' => '16.1666666666667', 'el2020' => '0'),
            '19G010005B' => array('el2021' => '15.9444444444444', 'el2020' => '0'),
            '19G100086N' => array('el2021' => '16.2222222222222', 'el2020' => '11.7505555555556'),
            '19G100195N' => array('el2021' => '16.5555555555556', 'el2020' => '11.8611111111111'),
            '19G100275N' => array('el2021' => '11.7777777777778', 'el2020' => '11.8911111111111'),
            '19G100631N' => array('el2021' => '16.5555555555556', 'el2020' => '11.9466666666667'),
            '19G100653N' => array('el2021' => '15.8888888888889', 'el2020' => '11.2766666666667'),
            '19G101335N' => array('el2021' => '16.7222222222222', 'el2020' => '11.7483333333333'),
            '19G700055P' => array('el2021' => '16.1111111111111', 'el2020' => '11.6411111111111'),
            '19G700073P' => array('el2021' => '16.1666666666667', 'el2020' => '11.5833333333333'),
            '19G700086P' => array('el2021' => '15.6111111111111', 'el2020' => '11.6927777777778'),
            '19H000006A' => array('el2021' => '16.4444444444444', 'el2020' => '0'),
            '19H000145A' => array('el2021' => '17', 'el2020' => '10.8338888888889'),
            '19H000228A' => array('el2021' => '16.8333333333333', 'el2020' => '10.8622222222222'),
            '19H090010M' => array('el2021' => '16.2222222222222', 'el2020' => '0'),
            '19H100268N' => array('el2021' => '16.4444444444444', 'el2020' => '10.8888888888889'),
            '19H100271N' => array('el2021' => '16.7777777777778', 'el2020' => '10.7477777777778'),
            '19H101332N' => array('el2021' => '16.6111111111111', 'el2020' => '10.8038888888889'),
            '19J000044A' => array('el2021' => '15.8888888888889', 'el2020' => '10.1677777777778'),
            '19J000057A' => array('el2021' => '16.3333333333333', 'el2020' => '0'),
            '19J000079A' => array('el2021' => '15.2777777777778', 'el2020' => '0'),
            '19J000083A' => array('el2021' => '16.7222222222222', 'el2020' => '10.7516666666667'),
            '19J000137A' => array('el2021' => '16.7777777777778', 'el2020' => '10.4177777777778'),
            '19J000406A' => array('el2021' => '15.8333333333333', 'el2020' => '0'),
            '19J000407A' => array('el2021' => '15.6111111111111', 'el2020' => '0'),
            '19J010055B' => array('el2021' => '14', 'el2020' => '0'),
            '19J020010C' => array('el2021' => '14.7222222222222', 'el2020' => '0'),
            '19J027015E' => array('el2021' => '14.7777777777778', 'el2020' => '0'),
            '19J035001F' => array('el2021' => '15.6666666666667', 'el2020' => '0'),
            '19J035002F' => array('el2021' => '15.8888888888889', 'el2020' => '0'),
            '19J100118N' => array('el2021' => '16.3888888888889', 'el2020' => '9.19555555555556'),
            '19J100285N' => array('el2021' => '16.3333333333333', 'el2020' => '10.0011111111111'),
            '19J100290N' => array('el2021' => '16.5', 'el2020' => '10.0538888888889'),
            '19J100614N' => array('el2021' => '16.8333333333333', 'el2020' => '10.665'),
            '19J100616N' => array('el2021' => '13', 'el2020' => '9.91444444444444'),
            '19J100619N' => array('el2021' => '16.1111111111111', 'el2020' => '10.6094444444444'),
            '19J100623N' => array('el2021' => '16.1666666666667', 'el2020' => '10.2477777777778'),
            '19J100625N' => array('el2021' => '16.7777777777778', 'el2020' => '10.5561111111111'),
            '19J100626N' => array('el2021' => '16.8888888888889', 'el2020' => '10.5272222222222'),
            '19J100628N' => array('el2021' => '16.5', 'el2020' => '10.4977777777778'),
            '19J100630N' => array('el2021' => '16.5555555555556', 'el2020' => '0'),
            '19J100639N' => array('el2021' => '16.7777777777778', 'el2020' => '10.0566666666667'),
            '19J100640N' => array('el2021' => '16.7777777777778', 'el2020' => '10.5811111111111'),
            '19J100661N' => array('el2021' => '16.6666666666667', 'el2020' => '10.5'),
            '19J101199N' => array('el2021' => '16.8333333333333', 'el2020' => '10.0283333333333'),
            '19J101205N' => array('el2021' => '16.7777777777778', 'el2020' => '10.5255555555556'),
            '19J101208N' => array('el2021' => '15.2222222222222', 'el2020' => '10.0833333333333'),
            '19J101214N' => array('el2021' => '16.6111111111111', 'el2020' => '10.4983333333333'),
            '19J101216N' => array('el2021' => '16.7777777777778', 'el2020' => '10.4738888888889'),
            '19J101220N' => array('el2021' => '16.2222222222222', 'el2020' => '10.3605555555556'),
            '19J101223N' => array('el2021' => '16.6111111111111', 'el2020' => '10.2477777777778'),
            '19J101227N' => array('el2021' => '16.2777777777778', 'el2020' => '10.415'),
            '19J101231N' => array('el2021' => '16.0555555555556', 'el2020' => '10.3311111111111'),
            '19J101732N' => array('el2021' => '16.8333333333333', 'el2020' => '10.5838888888889'),
            '19J101742N' => array('el2021' => '17.1111111111111', 'el2020' => '10.5561111111111'),
            '19J101785N' => array('el2021' => '16.8888888888889', 'el2020' => '10.3338888888889'),
            '19J101877N' => array('el2021' => '16.6666666666667', 'el2020' => '10.2205555555556'),
            '19J101970N' => array('el2021' => '16.4444444444444', 'el2020' => '10.3883333333333'),
            '19J500122O' => array('el2021' => '16.6111111111111', 'el2020' => '10.2216666666667'),
            '19J500124O' => array('el2021' => '16.3333333333333', 'el2020' => '10.1394444444444'),
            '19J500141O' => array('el2021' => '16.7222222222222', 'el2020' => '10.3355555555556'),
            '19K000408A' => array('el2021' => '16.1666666666667', 'el2020' => '9.52888888888889'),
            '19K065163K' => array('el2021' => '15.8333333333333', 'el2020' => '9.69555555555556'),
            '19K106048N' => array('el2021' => '15.8888888888889', 'el2020' => '0'),
            '19K106049N' => array('el2021' => '16.0555555555556', 'el2020' => '0'),
            '19K106056N' => array('el2021' => '16.7222222222222', 'el2020' => '9.55722222222222'),
            '19K106061N' => array('el2021' => '16.3888888888889', 'el2020' => '9.64055555555556'),
            '19K106066N' => array('el2021' => '16.8888888888889', 'el2020' => '9.49944444444444'),
            '19K106069N' => array('el2021' => '16.8333333333333', 'el2020' => '9.85944444444444'),
            '19K106070N' => array('el2021' => '15.1111111111111', 'el2020' => '9.24888888888889'),
            '19K106076N' => array('el2021' => '16.7222222222222', 'el2020' => '9.85944444444444'),
            '19K106081N' => array('el2021' => '16.5', 'el2020' => '9.80388888888889'),
            '19K106082N' => array('el2021' => '16.3333333333333', 'el2020' => '9.72055555555556'),
            '19K106083N' => array('el2021' => '11.5555555555556', 'el2020' => '9.83388888888889'),
            '19K106087N' => array('el2021' => '14.5', 'el2020' => '7.58166666666667'),
            '19K106088N' => array('el2021' => '16.4444444444444', 'el2020' => '9.61111111111111'),
            '19K106093N' => array('el2021' => '16.2777777777778', 'el2020' => '9.63833333333333'),
            '19K106097N' => array('el2021' => '16.3888888888889', 'el2020' => '9.11'),
            '19K106101N' => array('el2021' => '16.1666666666667', 'el2020' => '9.85944444444444'),
            '19K106106N' => array('el2021' => '16.2222222222222', 'el2020' => '9.69388888888889'),
            '19K106113N' => array('el2021' => '16.8333333333333', 'el2020' => '9.72388888888889'),
            '19K106114N' => array('el2021' => '16.3333333333333', 'el2020' => '9.80444444444444'),
            '19K106119N' => array('el2021' => '16.7777777777778', 'el2020' => '9.60944444444444'),
            '19K106121N' => array('el2021' => '16.8333333333333', 'el2020' => '9.55555555555556'),
            '19K106124N' => array('el2021' => '16.3888888888889', 'el2020' => '9.72055555555556'),
            '19K106125N' => array('el2021' => '16.8333333333333', 'el2020' => '9.72388888888889'),
            '19K106128N' => array('el2021' => '15.4444444444444', 'el2020' => '8.66722222222222'),
            '19K106130N' => array('el2021' => '16.8888888888889', 'el2020' => '9.75166666666667'),
            '19K106132N' => array('el2021' => '10.2222222222222', 'el2020' => '9.55666666666667'),
            '19K106136N' => array('el2021' => '16.7222222222222', 'el2020' => '9.61333333333333'),
            '19K500812O' => array('el2021' => '16.8888888888889', 'el2020' => '9.69388888888889'),
            '19K500815O' => array('el2021' => '16.3333333333333', 'el2020' => '9.60944444444444'),
            '19K700356P' => array('el2021' => '16', 'el2020' => '9.47333333333333'),
            '19L000428A' => array('el2021' => '16.7222222222222', 'el2020' => '8.72166666666667'),
            '19L000433A' => array('el2021' => '16.3333333333333', 'el2020' => '8.61166666666667'),
            '19L010058B' => array('el2021' => '15.7777777777778', 'el2020' => '0'),
            '19L075112L' => array('el2021' => '16.1666666666667', 'el2020' => '0'),
            '19L106143N' => array('el2021' => '16.3333333333333', 'el2020' => '9.165'),
            '19L106145N' => array('el2021' => '16.6111111111111', 'el2020' => '9.02611111111111'),
            '19L106156N' => array('el2021' => '16.8333333333333', 'el2020' => '9.13944444444444'),
            '19L106157N' => array('el2021' => '16.8333333333333', 'el2020' => '9.02611111111111'),
            '19L106159N' => array('el2021' => '16.3888888888889', 'el2020' => '8.91666666666667'),
            '19L106160N' => array('el2021' => '16.3333333333333', 'el2020' => '8.88888888888889'),
            '19L106167N' => array('el2021' => '16.7222222222222', 'el2020' => '8.80777777777778'),
            '19L106171N' => array('el2021' => '16.8333333333333', 'el2020' => '9.00222222222222'),
            '19L106172N' => array('el2021' => '16.6666666666667', 'el2020' => '8.88888888888889'),
            '19L106174N' => array('el2021' => '16.7222222222222', 'el2020' => '8.80555555555556'),
            '19L106175N' => array('el2021' => '16.2222222222222', 'el2020' => '8.74777777777778'),
            '19L106182N' => array('el2021' => '16.8333333333333', 'el2020' => '8.83166666666667'),
            '19L106191N' => array('el2021' => '16.6666666666667', 'el2020' => '9.10944444444444'),
            '19L106194N' => array('el2021' => '16.7222222222222', 'el2020' => '8.72'),
            '19L106195N' => array('el2021' => '14.2222222222222', 'el2020' => '8.80722222'),
            '19L106202N' => array('el2021' => '16.8333333333333', 'el2020' => '8.75222222222222'),
            '19L106204N' => array('el2021' => '16.3888888888889', 'el2020' => '8.66888888888889'),
            '19L106208N' => array('el2021' => '16.3333333333333', 'el2020' => '8.69666666666667'),
            '19L106209N' => array('el2021' => '16.2777777777778', 'el2020' => '8.97111111111111'),
            '19L106212N' => array('el2021' => '16.2777777777778', 'el2020' => '8.97277777777778'),
            '19L106216N' => array('el2021' => '16.8333333333333', 'el2020' => '9.16722222222222'),
            '19L106218N' => array('el2021' => '16.5', 'el2020' => '9.00055555555556'),
            '19L106219N' => array('el2021' => '16.4444444444444', 'el2020' => '9.11166666666667'),
            '19L106228N' => array('el2021' => '16.3888888888889', 'el2020' => '8.72222222222222'),
            '19L106230N' => array('el2021' => '16.4444444444444', 'el2020' => '9.08388888888889'),
            '19L106232N' => array('el2021' => '16.1111111111111', 'el2020' => '8.88666666666667'),
            '19L106233N' => array('el2021' => '16.5555555555556', 'el2020' => '8.91888888888889'),
            '19L106234N' => array('el2021' => '16.7222222222222', 'el2020' => '8.91666666666667'),
            '19L106235N' => array('el2021' => '16.5555555555556', 'el2020' => '8.89111111111111'),
            '19L106238N' => array('el2021' => '16.3333333333333', 'el2020' => '8.77777777777778'),
            '19L106240N' => array('el2021' => '16.7777777777778', 'el2020' => '9.05611111111111'),
            '19L106241N' => array('el2021' => '16.7777777777778', 'el2020' => '8.91888888888889'),
            '19L106247N' => array('el2021' => '16.7222222222222', 'el2020' => '9.11166666666667'),
            '19L106255N' => array('el2021' => '16.3333333333333', 'el2020' => '8.80555555555556'),
            '19L106258N' => array('el2021' => '16.5', 'el2020' => '8.83333333333333'),
            '19L106260N' => array('el2021' => '16.7777777777778', 'el2020' => '8.94555555555556'),
            '19L106261N' => array('el2021' => '16.2777777777778', 'el2020' => '8.77611111111111'),
            '19L106543N' => array('el2021' => '16.2777777777778', 'el2020' => '8.52555555555556'),
            '19L106550N' => array('el2021' => '16.6666666666667', 'el2020' => '8.86222222222222'),
            '19L106588N' => array('el2021' => '16.8333333333333', 'el2020' => '8.69666666666667'),
            '19L106592N' => array('el2021' => '17.3333333333333', 'el2020' => '8.75166666666667'),
            '19L500820O' => array('el2021' => '16.6666666666667', 'el2020' => '8.91555555555556'),
            '19L500824O' => array('el2021' => '16.8333333333333', 'el2020' => '9.02888888888889'),
            '19L700369P' => array('el2021' => '16', 'el2020' => '8.88777777777778'),
            '19L700373P' => array('el2021' => '15.8333333333333', 'el2020' => '8.53'),
            '19L700379P' => array('el2021' => '15.8888888888889', 'el2020' => '8.75055555555556'),
            '19M000416A' => array('el2021' => '16.1111111111111', 'el2020' => '7.72333333333333'),
            '19M000420A' => array('el2021' => '16.1666666666667', 'el2020' => '8.305'),
            '19M000430A' => array('el2021' => '16.2777777777778', 'el2020' => '0'),
            '19M000432A' => array('el2021' => '16.6666666666667', 'el2020' => '8.22277777777778'),
            '19M075110L' => array('el2021' => '15.8888888888889', 'el2020' => '0'),
            '19M106378N' => array('el2021' => '16.5', 'el2020' => '0'),
            '19M106388N' => array('el2021' => '16.6666666666667', 'el2020' => '8.13888888888889'),
            '19M106454N' => array('el2021' => '16.6111111111111', 'el2020' => '8.02888888888889'),
            '19M106461N' => array('el2021' => '16.6111111111111', 'el2020' => '8.11166666666667'),
            '19M106469N' => array('el2021' => '16.4444444444444', 'el2020' => '7.80444444444444'),
            '19M106489N' => array('el2021' => '16.7222222222222', 'el2020' => '7.91888888888889'),
            '19M106544N' => array('el2021' => '14.9444444444444', 'el2020' => '8.08166666666667'),
            '19M106554N' => array('el2021' => '16.1666666666667', 'el2020' => '8.11166666666667'),
            '19M106555N' => array('el2021' => '16.5', 'el2020' => '8.36166666666667'),
            '19M106556N' => array('el2021' => '15.9444444444444', 'el2020' => '8.33388888888889'),
            '19M106557N' => array('el2021' => '16.5', 'el2020' => '8.41444444444444'),
            '19M106559N' => array('el2021' => '16.6111111111111', 'el2020' => '8.22'),
            '19M106564N' => array('el2021' => '16.5555555555556', 'el2020' => '8.35944444444444'),
            '19M106566N' => array('el2021' => '16.8888888888889', 'el2020' => '8.19277777777778'),
            '19M106571N' => array('el2021' => '16.6666666666667', 'el2020' => '8.30666666666667'),
            '19M106574N' => array('el2021' => '12.4444444444444', 'el2020' => '8.10944444444444'),
            '19M106575N' => array('el2021' => '16.5', 'el2020' => '8.33111111111111'),
            '19M106576N' => array('el2021' => '16.7777777777778', 'el2020' => '8.27555555555556'),
            '19M106585N' => array('el2021' => '16.7222222222222', 'el2020' => '8.27833333333333'),
            '19M106586N' => array('el2021' => '16.7222222222222', 'el2020' => '8.36166666666667'),
            '19M500831O' => array('el2021' => '16', 'el2020' => '7.77833333333333'),
            '19M500838O' => array('el2021' => '16.2222222222222', 'el2020' => '7.94555555555556'),
            '19M500843O' => array('el2021' => '16.8333333333333', 'el2020' => '8.02555555555556'),
            '19M500859O' => array('el2021' => '16.2222222222222', 'el2020' => '0'),
            '20A000426A' => array('el2021' => '16.2777777777778', 'el2020' => '0'),
            '20A020030C' => array('el2021' => '15.6666666666667', 'el2020' => '0'),
            '20B027038E' => array('el2021' => '15.2222222222222', 'el2020' => '0'),
            '20E090027M' => array('el2021' => '15.0555555555556', 'el2020' => '0'),
            '20F000449A' => array('el2021' => '16.3333333333333', 'el2020' => '0'),
            '20F025017D' => array('el2021' => '15.6111111111111', 'el2020' => '0'),
            '20F025018D' => array('el2021' => '15.1111111111111', 'el2020' => '0'),
            '20H010062B' => array('el2021' => '15.2222222222222', 'el2020' => '0'),
            '20J000454A' => array('el2021' => '16.3888888888889', 'el2020' => '0'),
            '20K000457A' => array('el2021' => '15.5555555555556', 'el2020' => '0'),
            '20K000458A' => array('el2021' => '15.7777777777778', 'el2020' => '0'),
            '20K027044E' => array('el2021' => '15.6111111111111', 'el2020' => '0'),
            '20K044007H' => array('el2021' => '15.6111111111111', 'el2020' => '0'),
            '20K045024I' => array('el2021' => '16.2777777777778', 'el2020' => '0'),
            '20K065165K' => array('el2021' => '16.0555555555556', 'el2020' => '0'),
            '20K065166K' => array('el2021' => '16.1666666666667', 'el2020' => '0'),
            '20K090028M' => array('el2021' => '16.0555555555556', 'el2020' => '0'),
            '20K106747N' => array('el2021' => '17.3333333333333', 'el2020' => '0'),
            '20K106748N' => array('el2021' => '16.3333333333333', 'el2020' => '0'),
            '20K106752N' => array('el2021' => '16', 'el2020' => '0'),
            '20K106753N' => array('el2021' => '16.2777777777778', 'el2020' => '0'),
            '20K106754N' => array('el2021' => '16.8888888888889', 'el2020' => '0'),
            '20K106757N' => array('el2021' => '16.3888888888889', 'el2020' => '0'),
            '20K106759N' => array('el2021' => '16.0555555555556', 'el2020' => '0'),
            '20K106760N' => array('el2021' => '16.7777777777778', 'el2020' => '0'),
            '20K106762N' => array('el2021' => '16.3888888888889', 'el2020' => '0'),
            '20K106763N' => array('el2021' => '16.8333333333333', 'el2020' => '0'),
            '20K106766N' => array('el2021' => '16.4444444444444', 'el2020' => '0'),
            '20K106767N' => array('el2021' => '16.6666666666667', 'el2020' => '0'),
            '20K106770N' => array('el2021' => '16.0555555555556', 'el2020' => '0'),
            '20K106775N' => array('el2021' => '16.5', 'el2020' => '0'),
            '20K106776N' => array('el2021' => '16.3333333333333', 'el2020' => '0'),
            '20K106780N' => array('el2021' => '16.8333333333333', 'el2020' => '0'),
            '20K106781N' => array('el2021' => '16', 'el2020' => '0'),
            '20K106792N' => array('el2021' => '16.3888888888889', 'el2020' => '0'),
            '20K106794N' => array('el2021' => '16.8333333333333', 'el2020' => '0'),
            '20K106799N' => array('el2021' => '16.4444444444444', 'el2020' => '0'),
            '20K106801N' => array('el2021' => '16.9444444444444', 'el2020' => '0'),
            '20K106802N' => array('el2021' => '16.6111111111111', 'el2020' => '0'),
            '20K106805N' => array('el2021' => '16.8333333333333', 'el2020' => '0'),
            '20K106806N' => array('el2021' => '16.2777777777778', 'el2020' => '0'),
            '20K106808N' => array('el2021' => '16.4444444444444', 'el2020' => '0'),
            '20K106814N' => array('el2021' => '16.6111111111111', 'el2020' => '0'),
            '20K106816N' => array('el2021' => '16.3333333333333', 'el2020' => '0'),
            '20K106818N' => array('el2021' => '16.3888888888889', 'el2020' => '0'),
            '20K106819N' => array('el2021' => '16.5555555555556', 'el2020' => '0'),
            '20K106823N' => array('el2021' => '16.8333333333333', 'el2020' => '0'),
            '20K106826N' => array('el2021' => '15.8888888888889', 'el2020' => '0'),
            '20K106828N' => array('el2021' => '16.8888888888889', 'el2020' => '0'),
            '20K106833N' => array('el2021' => '16.3333333333333', 'el2020' => '0'),
            '20K106834N' => array('el2021' => '16.2777777777778', 'el2020' => '0'),
            '20K106835N' => array('el2021' => '16.1111111111111', 'el2020' => '0'),
            '20K106836N' => array('el2021' => '16.7222222222222', 'el2020' => '0'),
            '20K106838N' => array('el2021' => '16.3888888888889', 'el2020' => '0'),
            '20K106839N' => array('el2021' => '16.8333333333333', 'el2020' => '0'),
            '20K106840N' => array('el2021' => '16.6111111111111', 'el2020' => '0'),
            '20K106842N' => array('el2021' => '15.7777777777778', 'el2020' => '0'),
            '20K106843N' => array('el2021' => '16.4444444444444', 'el2020' => '0'),
            '20K106846N' => array('el2021' => '16.0555555555556', 'el2020' => '0'),
            '20K106847N' => array('el2021' => '17.1111111111111', 'el2020' => '0'),
            '20K106850N' => array('el2021' => '16.6666666666667', 'el2020' => '0'),
            '20K106861N' => array('el2021' => '16.5555555555556', 'el2020' => '0'),
            '20K500887O' => array('el2021' => '16.5', 'el2020' => '0'),
            '20K500895O' => array('el2021' => '16.8888888888889', 'el2020' => '0'),
            '20K500898O' => array('el2021' => '16.4444444444444', 'el2020' => '0'),
            '20K700398P' => array('el2021' => '16.1111111111111', 'el2020' => '0'),
            '20K700401P' => array('el2021' => '15.8888888888889', 'el2020' => '0'),
            '20K700404P' => array('el2021' => '17.0555555555556', 'el2020' => '0'),
            '20L010067B' => array('el2021' => '15.3333333333333', 'el2020' => '0'),
            '20L035007F' => array('el2021' => '15.6666666666667', 'el2020' => '0'),
            '20L045027I' => array('el2021' => '16.0555555555556', 'el2020' => '0'),
            '20L075115L' => array('el2021' => '16.2222222222222', 'el2020' => '0'),
            '20L075121L' => array('el2021' => '16.5555555555556', 'el2020' => '0'),
            '20L107679N' => array('el2021' => '15.9444444444444', 'el2020' => '0'),
            '20L107683N' => array('el2021' => '16', 'el2020' => '0'),
            '20L107684N' => array('el2021' => '16.3333333333333', 'el2020' => '0'),
            '20L107686N' => array('el2021' => '16.5', 'el2020' => '0'),
            '20L107687N' => array('el2021' => '16.5', 'el2020' => '0'),
            '20L107688N' => array('el2021' => '16.2777777777778', 'el2020' => '0'),
            '20L107689N' => array('el2021' => '16.5555555555556', 'el2020' => '0'),
            '20L107691N' => array('el2021' => '16.2222222222222', 'el2020' => '0'),
            '20L107692N' => array('el2021' => '16.2777777777778', 'el2020' => '0'),
            '20L107693N' => array('el2021' => '16.9444444444444', 'el2020' => '0'),
            '20L107694N' => array('el2021' => '15.4444444444444', 'el2020' => '0'),
            '20L107697N' => array('el2021' => '16.7222222222222', 'el2020' => '0'),
            '20L107698N' => array('el2021' => '16.2777777777778', 'el2020' => '0'),
            '20L107699N' => array('el2021' => '16.1111111111111', 'el2020' => '0'),
            '20L107851N' => array('el2021' => '16.4444444444444', 'el2020' => '0'),
            '20L108006N' => array('el2021' => '17', 'el2020' => '0'),
            '20L108009N' => array('el2021' => '16.7222222222222', 'el2020' => '0'),
            '20L108010N' => array('el2021' => '16.8333333333333', 'el2020' => '0'),
            '20L108013N' => array('el2021' => '16.8333333333333', 'el2020' => '0'),
            '20L108020N' => array('el2021' => '16', 'el2020' => '0'),
            '20L108023N' => array('el2021' => '16.1666666666667', 'el2020' => '0'),
            '20L108025N' => array('el2021' => '16.5555555555556', 'el2020' => '0'),
            '20L108027N' => array('el2021' => '16.7222222222222', 'el2020' => '0'),
            '20L108028N' => array('el2021' => '16.6666666666667', 'el2020' => '0'),
            '20L108029N' => array('el2021' => '16.6111111111111', 'el2020' => '0'),
            '20L108030N' => array('el2021' => '15.9444444444444', 'el2020' => '0'),
            '20L108031N' => array('el2021' => '16.7222222222222', 'el2020' => '0'),
            '20L108033N' => array('el2021' => '15.7222222222222', 'el2020' => '0'),
            '20L108086N' => array('el2021' => '16.5', 'el2020' => '0'),
            '20L108089N' => array('el2021' => '15.5555555555556', 'el2020' => '0'),
            '20L108090N' => array('el2021' => '16', 'el2020' => '0'),
            '20L108170N' => array('el2021' => '16.8333333333333', 'el2020' => '0'),
            '20L108186N' => array('el2021' => '16.6111111111111', 'el2020' => '0'),
            '20L108190N' => array('el2021' => '16.4444444444444', 'el2020' => '0'),
            '20L108195N' => array('el2021' => '16.2777777777778', 'el2020' => '0'),
            '20L108199N' => array('el2021' => '16.5555555555556', 'el2020' => '0'),
            '20L108201N' => array('el2021' => '16.2777777777778', 'el2020' => '0'),
            '20L108231N' => array('el2021' => '16.1666666666667', 'el2020' => '0'),
            '20L108242N' => array('el2021' => '16.2222222222222', 'el2020' => '0'),
            '20L500981O' => array('el2021' => '15.6666666666667', 'el2020' => '0'),
            '20L501010O' => array('el2021' => '16.4444444444444', 'el2020' => '0'),
            '20L501020O' => array('el2021' => '16.6111111111111', 'el2020' => '0'),
            '20L501045O' => array('el2021' => '16.6111111111111', 'el2020' => '0'),
            '20L700405P' => array('el2021' => '15.3333333333333', 'el2020' => '0'),
            '20L700408P' => array('el2021' => '16.0555555555556', 'el2020' => '0'),
            '20M000495A' => array('el2021' => '15.7222222222222', 'el2020' => '0'),
            '20M000496A' => array('el2021' => '16', 'el2020' => '0'),
            '20M000497A' => array('el2021' => '15', 'el2020' => '0'),
            '20M010070B' => array('el2021' => '13.2777777777778', 'el2020' => '0'),
            '20M027045E' => array('el2021' => '16.2222222222222', 'el2020' => '0'),
            '20M055050J' => array('el2021' => '16.0555555555556', 'el2020' => '0'),
            '20M065182K' => array('el2021' => '16.1666666666667', 'el2020' => '0'),
            '20M108305N' => array('el2021' => '16.3888888888889', 'el2020' => '0'),
            '20M108306N' => array('el2021' => '16.8333333333333', 'el2020' => '0'),
            '20M108311N' => array('el2021' => '16.2222222222222', 'el2020' => '0'),
            '20M108313N' => array('el2021' => '16.5', 'el2020' => '0'),
            '20M108318N' => array('el2021' => '16.8333333333333', 'el2020' => '0'),
            '20M108322N' => array('el2021' => '16.2777777777778', 'el2020' => '0'),
            '20M108326N' => array('el2021' => '16.1666666666667', 'el2020' => '0'),
            '20M108328N' => array('el2021' => '16.5555555555556', 'el2020' => '0'),
            '20M108331N' => array('el2021' => '16.5555555555556', 'el2020' => '0'),
            '20M108333N' => array('el2021' => '16.1111111111111', 'el2020' => '0'),
            '20M108340N' => array('el2021' => '16.7222222222222', 'el2020' => '0'),
            '20M108342N' => array('el2021' => '16.3333333333333', 'el2020' => '0'),
            '20M108343N' => array('el2021' => '16.7222222222222', 'el2020' => '0'),
            '20M108344N' => array('el2021' => '16.7777777777778', 'el2020' => '0'),
            '20M108348N' => array('el2021' => '16.5555555555556', 'el2020' => '0'),
            '20M108355N' => array('el2021' => '16.3888888888889', 'el2020' => '0'),
            '20M108360N' => array('el2021' => '16.1111111111111', 'el2020' => '0'),
            '20M108364N' => array('el2021' => '16.2222222222222', 'el2020' => '0'),
            '20M108369N' => array('el2021' => '16.5555555555556', 'el2020' => '0'),
            '20M108370N' => array('el2021' => '15.8888888888889', 'el2020' => '0'),
            '20M108371N' => array('el2021' => '15.8333333333333', 'el2020' => '0'),
            '20M108374N' => array('el2021' => '16.5', 'el2020' => '0'),
            '20M108375N' => array('el2021' => '16.6666666666667', 'el2020' => '0'),
            '20M108378N' => array('el2021' => '16.6666666666667', 'el2020' => '0'),
            '20M108379N' => array('el2021' => '16.0555555555556', 'el2020' => '0'),
            '20M108380N' => array('el2021' => '16.7222222222222', 'el2020' => '0'),
            '20M108383N' => array('el2021' => '16.3888888888889', 'el2020' => '0'),
            '20M108384N' => array('el2021' => '16.8333333333333', 'el2020' => '0'),
            '20M108385N' => array('el2021' => '15.2777777777778', 'el2020' => '0'),
            '20M108387N' => array('el2021' => '16.7222222222222', 'el2020' => '0'),
            '20M108388N' => array('el2021' => '16.5555555555556', 'el2020' => '0'),
            '20M108391N' => array('el2021' => '15.3333333333333', 'el2020' => '0'),
            '20M108392N' => array('el2021' => '16.7222222222222', 'el2020' => '0'),
            '20M108395N' => array('el2021' => '16.5', 'el2020' => '0'),
            '20M108396N' => array('el2021' => '16.7777777777778', 'el2020' => '0'),
            '20M108463N' => array('el2021' => '16.8333333333333', 'el2020' => '0'),
            '20M108464N' => array('el2021' => '16.3888888888889', 'el2020' => '0'),
            '20M108470N' => array('el2021' => '16.8333333333333', 'el2020' => '0'),
            '20M108490N' => array('el2021' => '15.8333333333333', 'el2020' => '0'),
            '20M108503N' => array('el2021' => '16.8333333333333', 'el2020' => '0'),
            '20M108509N' => array('el2021' => '16.5', 'el2020' => '0'),
            '20M108511N' => array('el2021' => '16.5555555555556', 'el2020' => '0'),
            '20M108512N' => array('el2021' => '16.6111111111111', 'el2020' => '0'),
            '20M108514N' => array('el2021' => '16.6111111111111', 'el2020' => '0'),
            '20M108517N' => array('el2021' => '16.2222222222222', 'el2020' => '0'),
            '20M108525N' => array('el2021' => '16.7777777777778', 'el2020' => '0'),
            '20M108532N' => array('el2021' => '16.3333333333333', 'el2020' => '0'),
            '20M108534N' => array('el2021' => '16.9444444444444', 'el2020' => '0'),
            '20M108577N' => array('el2021' => '16.7222222222222', 'el2020' => '0'),
            '20M108585N' => array('el2021' => '16.6111111111111', 'el2020' => '0'),
            '20M108587N' => array('el2021' => '16.6111111111111', 'el2020' => '0'),
            '20M108592N' => array('el2021' => '16.6111111111111', 'el2020' => '0'),
            '20M108593N' => array('el2021' => '16.6666666666667', 'el2020' => '0'),
            '20M108596N' => array('el2021' => '16.7222222222222', 'el2020' => '0'),
            '20M108598N' => array('el2021' => '16.5', 'el2020' => '0'),
            '20M108599N' => array('el2021' => '16.7222222222222', 'el2020' => '0'),
            '20M108601N' => array('el2021' => '16.3888888888889', 'el2020' => '0'),
            '20M108603N' => array('el2021' => '16.6666666666667', 'el2020' => '0'),
            '20M108604N' => array('el2021' => '16.7222222222222', 'el2020' => '0'),
            '20M108616N' => array('el2021' => '16.8333333333333', 'el2020' => '0'),
            '20M108619N' => array('el2021' => '16.7222222222222', 'el2020' => '0'),
            '20M108621N' => array('el2021' => '16.2222222222222', 'el2020' => '0'),
            '20M108623N' => array('el2021' => '16.5555555555556', 'el2020' => '0'),
            '20M108625N' => array('el2021' => '16.8333333333333', 'el2020' => '0'),
            '20M108626N' => array('el2021' => '16.6111111111111', 'el2020' => '0'),
            '20M108627N' => array('el2021' => '16.7222222222222', 'el2020' => '0'),
            '20M108655N' => array('el2021' => '16.1666666666667', 'el2020' => '0'),
            '20M108687N' => array('el2021' => '16.7777777777778', 'el2020' => '0'),
            '20M108694N' => array('el2021' => '16.4444444444444', 'el2020' => '0'),
            '20M108725N' => array('el2021' => '16.3333333333333', 'el2020' => '0'),
            '20M108727N' => array('el2021' => '16', 'el2020' => '0'),
            '20M108732N' => array('el2021' => '15.8888888888889', 'el2020' => '0'),
            '20M108736N' => array('el2021' => '16.2777777777778', 'el2020' => '0'),
            '20M108737N' => array('el2021' => '16.5555555555556', 'el2020' => '0'),
            '20M108738N' => array('el2021' => '16.4444444444444', 'el2020' => '0'),
            '20M108742N' => array('el2021' => '16.6666666666667', 'el2020' => '0'),
            '20M108746N' => array('el2021' => '16.6666666666667', 'el2020' => '0'),
            '20M108750N' => array('el2021' => '16.8333333333333', 'el2020' => '0'),
            '20M108751N' => array('el2021' => '15.9444444444444', 'el2020' => '0'),
            '20M108752N' => array('el2021' => '16.9444444444444', 'el2020' => '0'),
            '20M108756N' => array('el2021' => '16.3888888888889', 'el2020' => '0'),
            '20M108758N' => array('el2021' => '15.5555555555556', 'el2020' => '0'),
            '20M108760N' => array('el2021' => '16.4444444444444', 'el2020' => '0'),
            '20M108762N' => array('el2021' => '16', 'el2020' => '0'),
            '20M108775N' => array('el2021' => '16.6111111111111', 'el2020' => '0'),
            '20M108776N' => array('el2021' => '16.7777777777778', 'el2020' => '0'),
            '20M108777N' => array('el2021' => '16.7777777777778', 'el2020' => '0'),
            '20M108778N' => array('el2021' => '16.6666666666667', 'el2020' => '0'),
            '20M108779N' => array('el2021' => '16.5', 'el2020' => '0'),
            '20M108780N' => array('el2021' => '16.6111111111111', 'el2020' => '0'),
            '20M108781N' => array('el2021' => '16.8333333333333', 'el2020' => '0'),
            '20M108783N' => array('el2021' => '16.7777777777778', 'el2020' => '0'),
            '20M108784N' => array('el2021' => '16.7222222222222', 'el2020' => '0'),
            '20M108785N' => array('el2021' => '15.6666666666667', 'el2020' => '0'),
            '20M108787N' => array('el2021' => '16.4444444444444', 'el2020' => '0'),
            '20M108791N' => array('el2021' => '16.3888888888889', 'el2020' => '0'),
            '20M108793N' => array('el2021' => '16.8333333333333', 'el2020' => '0'),
            '20M108796N' => array('el2021' => '16.4444444444444', 'el2020' => '0'),
            '20M108800N' => array('el2021' => '16.5555555555556', 'el2020' => '0'),
            '20M108801N' => array('el2021' => '16.3888888888889', 'el2020' => '0'),
            '20M108807N' => array('el2021' => '17', 'el2020' => '0'),
            '20M108819N' => array('el2021' => '16.2222222222222', 'el2020' => '0'),
            '20M108827N' => array('el2021' => '16.5555555555556', 'el2020' => '0'),
            '20M108828N' => array('el2021' => '16.3333333333333', 'el2020' => '0'),
            '20M501061O' => array('el2021' => '16.6111111111111', 'el2020' => '0'),
            '20M501063O' => array('el2021' => '16.6111111111111', 'el2020' => '0'),
            '20M501065O' => array('el2021' => '16.6666666666667', 'el2020' => '0'),
            '20M501070O' => array('el2021' => '16.8333333333333', 'el2020' => '0'),
            '20M501071O' => array('el2021' => '16.4444444444444', 'el2020' => '0'),
            '20M501074O' => array('el2021' => '16.8333333333333', 'el2020' => '0'),
            '20M501077O' => array('el2021' => '16.6666666666667', 'el2020' => '0'),
            '20M501095O' => array('el2021' => '16.1111111111111', 'el2020' => '0'),
            '20M501101O' => array('el2021' => '16.7222222222222', 'el2020' => '0'),
            '21A000502A' => array('el2021' => '16.2777777777778', 'el2020' => '0'),
            '21A000514A' => array('el2021' => '15.0555555555556', 'el2020' => '0'),
            '21A108847N' => array('el2021' => '16.1666666666667', 'el2020' => '0'),
            '21A108849N' => array('el2021' => '16.8888888888889', 'el2020' => '0'),
            '21A108852N' => array('el2021' => '16.3333333333333', 'el2020' => '0'),
            '21A108853N' => array('el2021' => '16.5555555555556', 'el2020' => '0'),
            '21A108855N' => array('el2021' => '17', 'el2020' => '0'),
            '21A108856N' => array('el2021' => '16.8333333333333', 'el2020' => '0'),
            '21A108857N' => array('el2021' => '16.6666666666667', 'el2020' => '0'),
            '21A108859N' => array('el2021' => '16.3888888888889', 'el2020' => '0'),
            '21A108860N' => array('el2021' => '15.9444444444444', 'el2020' => '0'),
            '21A108866N' => array('el2021' => '16.3888888888889', 'el2020' => '0'),
            '21A108868N' => array('el2021' => '16.2222222222222', 'el2020' => '0'),
            '21A108871N' => array('el2021' => '16.1111111111111', 'el2020' => '0'),
            '21A108872N' => array('el2021' => '16.7222222222222', 'el2020' => '0'),
            '21A108873N' => array('el2021' => '16.7222222222222', 'el2020' => '0'),
            '21A108874N' => array('el2021' => '16.3888888888889', 'el2020' => '0'),
            '21A108876N' => array('el2021' => '16.6111111111111', 'el2020' => '0'),
            '21A108880N' => array('el2021' => '15.9444444444444', 'el2020' => '0'),
            '21A108883N' => array('el2021' => '16.7777777777778', 'el2020' => '0'),
            '21A108884N' => array('el2021' => '16', 'el2020' => '0'),
            '21A108885N' => array('el2021' => '16.8888888888889', 'el2020' => '0'),
            '21A108887N' => array('el2021' => '16.4444444444444', 'el2020' => '0'),
            '21A108888N' => array('el2021' => '16.5', 'el2020' => '0'),
            '21A108889N' => array('el2021' => '16.7777777777778', 'el2020' => '0'),
            '21A108891N' => array('el2021' => '16.7222222222222', 'el2020' => '0'),
            '21A108893N' => array('el2021' => '16.7777777777778', 'el2020' => '0'),
            '21A108902N' => array('el2021' => '16.6111111111111', 'el2020' => '0'),
            '21A108903N' => array('el2021' => '16.7777777777778', 'el2020' => '0'),
            '21A108906N' => array('el2021' => '16.5', 'el2020' => '0'),
            '21A108911N' => array('el2021' => '16.5', 'el2020' => '0'),
            '21A108944N' => array('el2021' => '16.7222222222222', 'el2020' => '0'),
            '21A109009N' => array('el2021' => '16.5', 'el2020' => '0'),
            '21A109056N' => array('el2021' => '15.7222222222222', 'el2020' => '0'),
            '21A109099N' => array('el2021' => '15.7222222222222', 'el2020' => '0'),
            '21A109104N' => array('el2021' => '15.8888888888889', 'el2020' => '0'),
            '21A109111N' => array('el2021' => '15.8333333333333', 'el2020' => '0'),
            '21A109114N' => array('el2021' => '13.7777777777778', 'el2020' => '0'),
            '21A109213N' => array('el2021' => '15.8888888888889', 'el2020' => '0'),
            '21A109301N' => array('el2021' => '15.6111111111111', 'el2020' => '0'),
            '21A501115O' => array('el2021' => '15.9444444444444', 'el2020' => '0'),
            '21A501116O' => array('el2021' => '16', 'el2020' => '0'),
            '21A501119O' => array('el2021' => '16.1666666666667', 'el2020' => '0'),
            '21A501120O' => array('el2021' => '15.5555555555556', 'el2020' => '0'),
            '21A501139O' => array('el2021' => '15.9444444444444', 'el2020' => '0'),
            '21A501159O' => array('el2021' => '14.8888888888889', 'el2020' => '0'),
            '21A501160O' => array('el2021' => '2.38888888888889', 'el2020' => '0'),
            '21B027046E' => array('el2021' => '14.4444444444444', 'el2020' => '0'),
            '21B065185K' => array('el2021' => '15.3888888888889', 'el2020' => '0'),
            '21B090035M' => array('el2021' => '14.2222222222222', 'el2020' => '0'),
            '21B109344N' => array('el2021' => '15.2222222222222', 'el2020' => '0'),
            '21B109345N' => array('el2021' => '15.0555555555556', 'el2020' => '0'),
            '21B109347N' => array('el2021' => '14.3333333333333', 'el2020' => '0'),
            '21B109354N' => array('el2021' => '15.2222222222222', 'el2020' => '0'),
            '21B109360N' => array('el2021' => '14.5555555555556', 'el2020' => '0'),
            '21B109364N' => array('el2021' => '15', 'el2020' => '0'),
            '21B109367N' => array('el2021' => '15.5', 'el2020' => '0'),
            '21B109370N' => array('el2021' => '15', 'el2020' => '0'),
            '21B109371N' => array('el2021' => '15.1666666666667', 'el2020' => '0'),
            '21B109372N' => array('el2021' => '15.0555555555556', 'el2020' => '0'),
            '21B109373N' => array('el2021' => '15.2777777777778', 'el2020' => '0'),
            '21B109375N' => array('el2021' => '15.3333333333333', 'el2020' => '0'),
            '21B109380N' => array('el2021' => '15.6111111111111', 'el2020' => '0'),
            '21B109386N' => array('el2021' => '15.2222222222222', 'el2020' => '0'),
            '21B109389N' => array('el2021' => '14.8888888888889', 'el2020' => '0'),
            '21B109391N' => array('el2021' => '13.8888888888889', 'el2020' => '0'),
            '21B109392N' => array('el2021' => '14.7222222222222', 'el2020' => '0'),
            '21B109394N' => array('el2021' => '14.6111111111111', 'el2020' => '0'),
            '21B109397N' => array('el2021' => '14.4444444444444', 'el2020' => '0'),
            '21B109435N' => array('el2021' => '14.1111111111111', 'el2020' => '0'),
            '21B109443N' => array('el2021' => '14.6111111111111', 'el2020' => '0'),
            '21B109449N' => array('el2021' => '14.7777777777778', 'el2020' => '0'),
            '21B109451N' => array('el2021' => '14.3888888888889', 'el2020' => '0'),
            '21B109453N' => array('el2021' => '14.8333333333333', 'el2020' => '0'),
            '21B110260N' => array('el2021' => '14.6666666666667', 'el2020' => '0'),
            '21B501163O' => array('el2021' => '14.1666666666667', 'el2020' => '0'),
            '21B501165O' => array('el2021' => '14.9444444444444', 'el2020' => '0'),
            '21B501166O' => array('el2021' => '15.2777777777778', 'el2020' => '0'),
            '21B501168O' => array('el2021' => '15.2777777777778', 'el2020' => '0'),
            '21B501169O' => array('el2021' => '14.7777777777778', 'el2020' => '0'),
            '21C000558A' => array('el2021' => '13.4444444444444', 'el2020' => '0'),
            '21C000569A' => array('el2021' => '13.8888888888889', 'el2020' => '0'),
            '21C000572A' => array('el2021' => '12.2777777777778', 'el2020' => '0'),
            '21C045050I' => array('el2021' => '5.88888888888889', 'el2020' => '0'),
            '21C065190K' => array('el2021' => '14.4444444444444', 'el2020' => '0'),
            '21C065191K' => array('el2021' => '14.3333333333333', 'el2020' => '0'),
            '21C065192K' => array('el2021' => '13.6666666666667', 'el2020' => '0'),
            '21C075143L' => array('el2021' => '13.7222222222222', 'el2020' => '0'),
            '21C110464N' => array('el2021' => '13.8333333333333', 'el2020' => '0'),
            '21C110465N' => array('el2021' => '14.2222222222222', 'el2020' => '0'),
            '21C110467N' => array('el2021' => '14.0555555555556', 'el2020' => '0'),
            '21C110471N' => array('el2021' => '13.8888888888889', 'el2020' => '0'),
            '21C110473N' => array('el2021' => '13.8333333333333', 'el2020' => '0'),
            '21C110476N' => array('el2021' => '13.6111111111111', 'el2020' => '0'),
            '21C110478N' => array('el2021' => '13.7777777777778', 'el2020' => '0'),
            '21C110480N' => array('el2021' => '13.8888888888889', 'el2020' => '0'),
            '21C110482N' => array('el2021' => '14.1666666666667', 'el2020' => '0'),
            '21C110484N' => array('el2021' => '14.1111111111111', 'el2020' => '0'),
            '21C110487N' => array('el2021' => '14.1111111111111', 'el2020' => '0'),
            '21C110490N' => array('el2021' => '13.5555555555556', 'el2020' => '0'),
            '21C110491N' => array('el2021' => '14.0555555555556', 'el2020' => '0'),
            '21C110492N' => array('el2021' => '13.8888888888889', 'el2020' => '0'),
            '21C110496N' => array('el2021' => '13.5', 'el2020' => '0'),
            '21C110497N' => array('el2021' => '14.1666666666667', 'el2020' => '0'),
            '21C110498N' => array('el2021' => '14.2222222222222', 'el2020' => '0'),
            '21C110499N' => array('el2021' => '14.2777777777778', 'el2020' => '0'),
            '21C110506N' => array('el2021' => '13.6111111111111', 'el2020' => '0'),
            '21C110509N' => array('el2021' => '13.6666666666667', 'el2020' => '0'),
            '21C110510N' => array('el2021' => '13.4444444444444', 'el2020' => '0'),
            '21C110513N' => array('el2021' => '13.8888888888889', 'el2020' => '0'),
            '21C110514N' => array('el2021' => '13.7222222222222', 'el2020' => '0'),
            '21C110515N' => array('el2021' => '13.3888888888889', 'el2020' => '0'),
            '21C110516N' => array('el2021' => '14.1666666666667', 'el2020' => '0'),
            '21C110520N' => array('el2021' => '14.1666666666667', 'el2020' => '0'),
            '21C110521N' => array('el2021' => '14.0555555555556', 'el2020' => '0'),
            '21C110522N' => array('el2021' => '14.1111111111111', 'el2020' => '0'),
            '21C110523N' => array('el2021' => '13.8333333333333', 'el2020' => '0'),
            '21C110526N' => array('el2021' => '14.0555555555556', 'el2020' => '0'),
            '21C110527N' => array('el2021' => '12.7222222222222', 'el2020' => '0'),
            '21C110529N' => array('el2021' => '13.9444444444444', 'el2020' => '0'),
            '21C110534N' => array('el2021' => '14.1666666666667', 'el2020' => '0'),
            '21C110535N' => array('el2021' => '13.6666666666667', 'el2020' => '0'),
            '21C110536N' => array('el2021' => '13.7777777777778', 'el2020' => '0'),
            '21C110546N' => array('el2021' => '14.3333333333333', 'el2020' => '0'),
            '21C110548N' => array('el2021' => '14', 'el2020' => '0'),
            '21C110549N' => array('el2021' => '12.4444444444444', 'el2020' => '0'),
            '21C110553N' => array('el2021' => '13.5555555555556', 'el2020' => '0'),
            '21C110556N' => array('el2021' => '12.5', 'el2020' => '0'),
            '21C110557N' => array('el2021' => '13.7777777777778', 'el2020' => '0'),
            '21C110570N' => array('el2021' => '13.5555555555556', 'el2020' => '0'),
            '21C110576N' => array('el2021' => '14.1111111111111', 'el2020' => '0'),
            '21C110587N' => array('el2021' => '13.7222222222222', 'el2020' => '0'),
            '21C110591N' => array('el2021' => '14.0555555555556', 'el2020' => '0'),
            '21C110592N' => array('el2021' => '13.7222222222222', 'el2020' => '0'),
            '21C110609N' => array('el2021' => '13.5555555555556', 'el2020' => '0'),
            '21C110611N' => array('el2021' => '13.6666666666667', 'el2020' => '0'),
            '21C110618N' => array('el2021' => '13.6666666666667', 'el2020' => '0'),
            '21C110622N' => array('el2021' => '13.8888888888889', 'el2020' => '0'),
            '21C110623N' => array('el2021' => '13.5', 'el2020' => '0'),
            '21C110624N' => array('el2021' => '13.3888888888889', 'el2020' => '0'),
            '21C110625N' => array('el2021' => '12.5', 'el2020' => '0'),
            '21C110626N' => array('el2021' => '13.5', 'el2020' => '0'),
            '21C110627N' => array('el2021' => '13.2777777777778', 'el2020' => '0'),
            '21C110631N' => array('el2021' => '14.4444444444444', 'el2020' => '0'),
            '21C110633N' => array('el2021' => '13.5', 'el2020' => '0'),
            '21C110635N' => array('el2021' => '13.8888888888889', 'el2020' => '0'),
            '21C110636N' => array('el2021' => '13.5', 'el2020' => '0'),
            '21C110645N' => array('el2021' => '13.3333333333333', 'el2020' => '0'),
            '21C110654N' => array('el2021' => '12.9444444444444', 'el2020' => '0'),
            '21C110656N' => array('el2021' => '13.7777777777778', 'el2020' => '0'),
            '21C110659N' => array('el2021' => '13.6111111111111', 'el2020' => '0'),
            '21C110660N' => array('el2021' => '13.3888888888889', 'el2020' => '0'),
            '21C110661N' => array('el2021' => '13.7777777777778', 'el2020' => '0'),
            '21C110685N' => array('el2021' => '13.0555555555556', 'el2020' => '0'),
            '21C110750N' => array('el2021' => '13.0555555555556', 'el2020' => '0'),
            '21C110833N' => array('el2021' => '13.3333333333333', 'el2020' => '0'),
            '21C110837N' => array('el2021' => '13.5', 'el2020' => '0'),
            '21C110858N' => array('el2021' => '13.3888888888889', 'el2020' => '0'),
            '21C110860N' => array('el2021' => '13.6666666666667', 'el2020' => '0'),
            '21C110874N' => array('el2021' => '13.6111111111111', 'el2020' => '0'),
            '21C110879N' => array('el2021' => '13', 'el2020' => '0'),
            '21C110881N' => array('el2021' => '13.5555555555556', 'el2020' => '0'),
            '21C110886N' => array('el2021' => '13.3888888888889', 'el2020' => '0'),
            '21C110908N' => array('el2021' => '12.6111111111111', 'el2020' => '0'),
            '21C110930N' => array('el2021' => '13.2222222222222', 'el2020' => '0'),
            '21C110931N' => array('el2021' => '13.2777777777778', 'el2020' => '0'),
            '21C110932N' => array('el2021' => '12.7222222222222', 'el2020' => '0'),
            '21C110937N' => array('el2021' => '12.7222222222222', 'el2020' => '0'),
            '21C110951N' => array('el2021' => '13.1111111111111', 'el2020' => '0'),
            '21C111143N' => array('el2021' => '13.3333333333333', 'el2020' => '0'),
            '21C111145N' => array('el2021' => '13.1111111111111', 'el2020' => '0'),
            '21C111146N' => array('el2021' => '12.7777777777778', 'el2020' => '0'),
            '21C111147N' => array('el2021' => '12.6666666666667', 'el2020' => '0'),
            '21C111148N' => array('el2021' => '13.1111111111111', 'el2020' => '0'),
            '21C111152N' => array('el2021' => '12.7222222222222', 'el2020' => '0'),
            '21C111172N' => array('el2021' => '12.7777777777778', 'el2020' => '0'),
            '21C501288O' => array('el2021' => '13.5555555555556', 'el2020' => '0'),
            '21C501289O' => array('el2021' => '14.0555555555556', 'el2020' => '0'),
            '21C501290O' => array('el2021' => '14.0555555555556', 'el2020' => '0'),
            '21C501291O' => array('el2021' => '13.7777777777778', 'el2020' => '0'),
            '21C501292O' => array('el2021' => '13.8888888888889', 'el2020' => '0'),
            '21C501293O' => array('el2021' => '13.3888888888889', 'el2020' => '0'),
            '21C501303O' => array('el2021' => '14.0555555555556', 'el2020' => '0'),
            '21C501308O' => array('el2021' => '14.3333333333333', 'el2020' => '0'),
            '21C501309O' => array('el2021' => '13.0555555555556', 'el2020' => '0'),
            '21C501313O' => array('el2021' => '13.7222222222222', 'el2020' => '0'),
            '21C501358O' => array('el2021' => '13.2222222222222', 'el2020' => '0'),
            '21C700639P' => array('el2021' => '13.5', 'el2020' => '0'),
            '21C700640P' => array('el2021' => '13.4444444444444', 'el2020' => '0'),
            '21C700641P' => array('el2021' => '13.5', 'el2020' => '0'),
            '21C700658P' => array('el2021' => '13.1111111111111', 'el2020' => '0'),
            '21C700659P' => array('el2021' => '13.5', 'el2020' => '0'),
            '21C700661P' => array('el2021' => '13.8888888888889', 'el2020' => '0'),
            '21D000574A' => array('el2021' => '11.8333333333333', 'el2020' => '0'),
            '21D000578A' => array('el2021' => '12.3333333333333', 'el2020' => '0'),
            '21D000583A' => array('el2021' => '10.8888888888889', 'el2020' => '0'),
            '21D010074B' => array('el2021' => '10.6666666666667', 'el2020' => '0'),
            '21D010075B' => array('el2021' => '10.9444444444444', 'el2020' => '0'),
            '21D025020D' => array('el2021' => '11.6666666666667', 'el2020' => '0'),
            '21D055060J' => array('el2021' => '12.8333333333333', 'el2020' => '0'),
            '21D055061J' => array('el2021' => '12.3333333333333', 'el2020' => '0'),
            '21D075152L' => array('el2021' => '11.9444444444444', 'el2020' => '0'),
            '21D111179N' => array('el2021' => '12.3333333333333', 'el2020' => '0'),
            '21D111186N' => array('el2021' => '13', 'el2020' => '0'),
            '21D111188N' => array('el2021' => '12.3333333333333', 'el2020' => '0'),
            '21D111189N' => array('el2021' => '12.2777777777778', 'el2020' => '0'),
            '21D111190N' => array('el2021' => '12.3333333333333', 'el2020' => '0'),
            '21D111193N' => array('el2021' => '12.5', 'el2020' => '0'),
            '21D111198N' => array('el2021' => '13', 'el2020' => '0'),
            '21D111200N' => array('el2021' => '12.7222222222222', 'el2020' => '0'),
            '21D111204N' => array('el2021' => '12.3888888888889', 'el2020' => '0'),
            '21D111208N' => array('el2021' => '12.4444444444444', 'el2020' => '0'),
            '21D111213N' => array('el2021' => '12.4444444444444', 'el2020' => '0'),
            '21D111219N' => array('el2021' => '12.6666666666667', 'el2020' => '0'),
            '21D111220N' => array('el2021' => '12.1666666666667', 'el2020' => '0'),
            '21D111225N' => array('el2021' => '11.6111111111111', 'el2020' => '0'),
            '21D111228N' => array('el2021' => '12.3888888888889', 'el2020' => '0'),
            '21D111230N' => array('el2021' => '12.6111111111111', 'el2020' => '0'),
            '21D111234N' => array('el2021' => '12.3888888888889', 'el2020' => '0'),
            '21D111235N' => array('el2021' => '12.2777777777778', 'el2020' => '0'),
            '21D111243N' => array('el2021' => '12.9444444444444', 'el2020' => '0'),
            '21D111250N' => array('el2021' => '12.6111111111111', 'el2020' => '0'),
            '21D111255N' => array('el2021' => '12.1666666666667', 'el2020' => '0'),
            '21D111267N' => array('el2021' => '12.7777777777778', 'el2020' => '0'),
            '21D111312N' => array('el2021' => '12.1111111111111', 'el2020' => '0'),
            '21D111368N' => array('el2021' => '12.3888888888889', 'el2020' => '0'),
            '21D111380N' => array('el2021' => '12.2222222222222', 'el2020' => '0'),
            '21D111420N' => array('el2021' => '11.8333333333333', 'el2020' => '0'),
            '21D111462N' => array('el2021' => '11.9444444444444', 'el2020' => '0'),
            '21D111464N' => array('el2021' => '12.3333333333333', 'el2020' => '0'),
            '21D111479N' => array('el2021' => '11.7222222222222', 'el2020' => '0'),
            '21D111556N' => array('el2021' => '11.8333333333333', 'el2020' => '0'),
            '21D111618N' => array('el2021' => '11.9444444444444', 'el2020' => '0'),
            '21D111619N' => array('el2021' => '12.2222222222222', 'el2020' => '0'),
            '21D111636N' => array('el2021' => '11.8333333333333', 'el2020' => '0'),
            '21D111637N' => array('el2021' => '11.9444444444444', 'el2020' => '0'),
            '21D111649N' => array('el2021' => '11.6666666666667', 'el2020' => '0'),
            '21D111652N' => array('el2021' => '11.2222222222222', 'el2020' => '0'),
            '21D111662N' => array('el2021' => '11.3888888888889', 'el2020' => '0'),
            '21D501377O' => array('el2021' => '12.4444444444444', 'el2020' => '0'),
            '21D501380O' => array('el2021' => '12.6111111111111', 'el2020' => '0'),
            '21D501385O' => array('el2021' => '12.2222222222222', 'el2020' => '0'),
            '21D501386O' => array('el2021' => '12.1111111111111', 'el2020' => '0'),
            '21D501394O' => array('el2021' => '12', 'el2020' => '0'),
            '21D501395O' => array('el2021' => '12.3888888888889', 'el2020' => '0'),
            '21D501411O' => array('el2021' => '11.5', 'el2020' => '0'),
            '21D501427O' => array('el2021' => '12.2777777777778', 'el2020' => '0'),
            '21D700692P' => array('el2021' => '12.8333333333333', 'el2020' => '0'),
            '21D700693P' => array('el2021' => '12.6666666666667', 'el2020' => '0'),
            '21D700701P' => array('el2021' => '11.6666666666667', 'el2020' => '0'),
            '21D700702P' => array('el2021' => '12.1666666666667', 'el2020' => '0'),
            '21E000585A' => array('el2021' => '11.4444444444444', 'el2020' => '0'),
            '21E000586A' => array('el2021' => '10.3888888888889', 'el2020' => '0'),
            '21E000588A' => array('el2021' => '10.9444444444444', 'el2020' => '0'),
            '21E010076B' => array('el2021' => '10.5555555555556', 'el2020' => '0'),
            '21E020033C' => array('el2021' => '9.61111111111111', 'el2020' => '0'),
            '21E075158L' => array('el2021' => '9.94444444444444', 'el2020' => '0'),
            '21E075159L' => array('el2021' => '9.88888888888889', 'el2020' => '0'),
            '21E090038M' => array('el2021' => '9.66666666666667', 'el2020' => '0'),
            '21E111663N' => array('el2021' => '10.7777777777778', 'el2020' => '0'),
            '21E111665N' => array('el2021' => '10.8888888888889', 'el2020' => '0'),
            '21E111666N' => array('el2021' => '11.2222222222222', 'el2020' => '0'),
            '21E111667N' => array('el2021' => '11', 'el2020' => '0'),
            '21E111673N' => array('el2021' => '11', 'el2020' => '0'),
            '21E111674N' => array('el2021' => '10.8333333333333', 'el2020' => '0'),
            '21E111676N' => array('el2021' => '10.8888888888889', 'el2020' => '0'),
            '21E111679N' => array('el2021' => '10.6111111111111', 'el2020' => '0'),
            '21E111681N' => array('el2021' => '11.2222222222222', 'el2020' => '0'),
            '21E111685N' => array('el2021' => '10.8333333333333', 'el2020' => '0'),
            '21E111686N' => array('el2021' => '10.9444444444444', 'el2020' => '0'),
            '21E111690N' => array('el2021' => '10.6666666666667', 'el2020' => '0'),
            '21E111693N' => array('el2021' => '10.2222222222222', 'el2020' => '0'),
            '21E111697N' => array('el2021' => '10.6666666666667', 'el2020' => '0'),
            '21E111698N' => array('el2021' => '10.7222222222222', 'el2020' => '0'),
            '21E111699N' => array('el2021' => '10.2222222222222', 'el2020' => '0'),
            '21E111701N' => array('el2021' => '10.0555555555556', 'el2020' => '0'),
            '21E111703N' => array('el2021' => '10.2222222222222', 'el2020' => '0'),
            '21E111704N' => array('el2021' => '10.2222222222222', 'el2020' => '0'),
            '21E111707N' => array('el2021' => '10.6111111111111', 'el2020' => '0'),
            '21E111709N' => array('el2021' => '10.6111111111111', 'el2020' => '0'),
            '21E111717N' => array('el2021' => '10.7777777777778', 'el2020' => '0'),
            '21E111719N' => array('el2021' => '10.7222222222222', 'el2020' => '0'),
            '21E111722N' => array('el2021' => '10.4444444444444', 'el2020' => '0'),
            '21E111725N' => array('el2021' => '10.4444444444444', 'el2020' => '0'),
            '21E111726N' => array('el2021' => '10.5', 'el2020' => '0'),
            '21E111728N' => array('el2021' => '10.6111111111111', 'el2020' => '0'),
            '21E111730N' => array('el2021' => '10.6111111111111', 'el2020' => '0'),
            '21E111732N' => array('el2021' => '10.6666666666667', 'el2020' => '0'),
            '21E111733N' => array('el2021' => '10.5', 'el2020' => '0'),
            '21E111737N' => array('el2021' => '10.6666666666667', 'el2020' => '0'),
            '21E111738N' => array('el2021' => '10.7777777777778', 'el2020' => '0'),
            '21E111743N' => array('el2021' => '10.3333333333333', 'el2020' => '0'),
            '21E111745N' => array('el2021' => '10.5', 'el2020' => '0'),
            '21E111747N' => array('el2021' => '10.6111111111111', 'el2020' => '0'),
            '21E111748N' => array('el2021' => '10.1666666666667', 'el2020' => '0'),
            '21E111749N' => array('el2021' => '10.7222222222222', 'el2020' => '0'),
            '21E111750N' => array('el2021' => '10.3333333333333', 'el2020' => '0'),
            '21E111752N' => array('el2021' => '10.5', 'el2020' => '0'),
            '21E111753N' => array('el2021' => '10.3888888888889', 'el2020' => '0'),
            '21E111755N' => array('el2021' => '10.6666666666667', 'el2020' => '0'),
            '21E111758N' => array('el2021' => '10.6111111111111', 'el2020' => '0'),
            '21E111759N' => array('el2021' => '10.5', 'el2020' => '0'),
            '21E111760N' => array('el2021' => '10.3888888888889', 'el2020' => '0'),
            '21E111762N' => array('el2021' => '10.1111111111111', 'el2020' => '0'),
            '21E111765N' => array('el2021' => '10.7222222222222', 'el2020' => '0'),
            '21E111769N' => array('el2021' => '10.5555555555556', 'el2020' => '0'),
            '21E111770N' => array('el2021' => '10.3333333333333', 'el2020' => '0'),
            '21E111776N' => array('el2021' => '10.6666666666667', 'el2020' => '0'),
            '21E111778N' => array('el2021' => '10.1666666666667', 'el2020' => '0'),
            '21E111781N' => array('el2021' => '10.5', 'el2020' => '0'),
            '21E111784N' => array('el2021' => '10.6666666666667', 'el2020' => '0'),
            '21E111785N' => array('el2021' => '10.1111111111111', 'el2020' => '0'),
            '21E111786N' => array('el2021' => '10.3888888888889', 'el2020' => '0'),
            '21E111794N' => array('el2021' => '10.3888888888889', 'el2020' => '0'),
            '21E111795N' => array('el2021' => '10.7222222222222', 'el2020' => '0'),
            '21E111806N' => array('el2021' => '10.7777777777778', 'el2020' => '0'),
            '21E111807N' => array('el2021' => '10.4444444444444', 'el2020' => '0'),
            '21E111812N' => array('el2021' => '10.3333333333333', 'el2020' => '0'),
            '21E111814N' => array('el2021' => '11.1666666666667', 'el2020' => '0'),
            '21E111815N' => array('el2021' => '10.5555555555556', 'el2020' => '0'),
            '21E111817N' => array('el2021' => '10.2222222222222', 'el2020' => '0'),
            '21E111819N' => array('el2021' => '9.5', 'el2020' => '0'),
            '21E111822N' => array('el2021' => '10.6111111111111', 'el2020' => '0'),
            '21E111825N' => array('el2021' => '10.3333333333333', 'el2020' => '0'),
            '21E111826N' => array('el2021' => '10.0555555555556', 'el2020' => '0'),
            '21E111828N' => array('el2021' => '10.1111111111111', 'el2020' => '0'),
            '21E111829N' => array('el2021' => '10.1666666666667', 'el2020' => '0'),
            '21E111830N' => array('el2021' => '10.2222222222222', 'el2020' => '0'),
            '21E111831N' => array('el2021' => '10.7777777777778', 'el2020' => '0'),
            '21E111832N' => array('el2021' => '10.2222222222222', 'el2020' => '0'),
            '21E111835N' => array('el2021' => '10.6111111111111', 'el2020' => '0'),
            '21E111851N' => array('el2021' => '11.1111111111111', 'el2020' => '0'),
            '21E111859N' => array('el2021' => '10.2222222222222', 'el2020' => '0'),
            '21E111873N' => array('el2021' => '10.2777777777778', 'el2020' => '0'),
            '21E111881N' => array('el2021' => '10.2222222222222', 'el2020' => '0'),
            '21E111883N' => array('el2021' => '10.7222222222222', 'el2020' => '0'),
            '21E111885N' => array('el2021' => '10.5', 'el2020' => '0'),
            '21E111888N' => array('el2021' => '10.3888888888889', 'el2020' => '0'),
            '21E111902N' => array('el2021' => '10.0555555555556', 'el2020' => '0'),
            '21E111916N' => array('el2021' => '10.4444444444444', 'el2020' => '0'),
            '21E111921N' => array('el2021' => '10.3333333333333', 'el2020' => '0'),
            '21E111924N' => array('el2021' => '10.2777777777778', 'el2020' => '0'),
            '21E111941N' => array('el2021' => '10.5555555555556', 'el2020' => '0'),
            '21E111946N' => array('el2021' => '10.5', 'el2020' => '0'),
            '21E111954N' => array('el2021' => '10.1666666666667', 'el2020' => '0'),
            '21E111970N' => array('el2021' => '10.2222222222222', 'el2020' => '0'),
            '21E111985N' => array('el2021' => '9.94444444444444', 'el2020' => '0'),
            '21E111988N' => array('el2021' => '10', 'el2020' => '0'),
            '21E111992N' => array('el2021' => '10.5', 'el2020' => '0'),
            '21E111993N' => array('el2021' => '10.6111111111111', 'el2020' => '0'),
            '21E112071N' => array('el2021' => '10.5555555555556', 'el2020' => '0'),
            '21E112099N' => array('el2021' => '10.3333333333333', 'el2020' => '0'),
            '21E112108N' => array('el2021' => '9.72222222222222', 'el2020' => '0'),
            '21E112115N' => array('el2021' => '10.1111111111111', 'el2020' => '0'),
            '21E112123N' => array('el2021' => '10.7777777777778', 'el2020' => '0'),
            '21E112127N' => array('el2021' => '10.6666666666667', 'el2020' => '0'),
            '21E112134N' => array('el2021' => '10.0555555555556', 'el2020' => '0'),
            '21E112139N' => array('el2021' => '10.6111111111111', 'el2020' => '0'),
            '21E112212N' => array('el2021' => '10.3888888888889', 'el2020' => '0'),
            '21E112314N' => array('el2021' => '10.4444444444444', 'el2020' => '0'),
            '21E112333N' => array('el2021' => '9.55555555555556', 'el2020' => '0'),
            '21E112339N' => array('el2021' => '10', 'el2020' => '0'),
            '21E112433N' => array('el2021' => '9.44444444444444', 'el2020' => '0'),
            '21E113253N' => array('el2021' => '9.22222222222222', 'el2020' => '0'),
            '21E501454O' => array('el2021' => '11', 'el2020' => '0'),
            '21E501457O' => array('el2021' => '10.6111111111111', 'el2020' => '0'),
            '21E501460O' => array('el2021' => '10.3888888888889', 'el2020' => '0'),
            '21E501464O' => array('el2021' => '10.7222222222222', 'el2020' => '0'),
            '21E501465O' => array('el2021' => '10.3333333333333', 'el2020' => '0'),
            '21E501466O' => array('el2021' => '10.5555555555556', 'el2020' => '0'),
            '21E501467O' => array('el2021' => '10.1111111111111', 'el2020' => '0'),
            '21E501469O' => array('el2021' => '10.3333333333333', 'el2020' => '0'),
            '21E501470O' => array('el2021' => '10.3888888888889', 'el2020' => '0'),
            '21E501471O' => array('el2021' => '10.6666666666667', 'el2020' => '0'),
            '21E501474O' => array('el2021' => '10.4444444444444', 'el2020' => '0'),
            '21E501488O' => array('el2021' => '9.94444444444444', 'el2020' => '0'),
            '21E501494O' => array('el2021' => '10.4444444444444', 'el2020' => '0'),
            '21E501504O' => array('el2021' => '10.2222222222222', 'el2020' => '0'),
            '21E501506O' => array('el2021' => '9.83333333333333', 'el2020' => '0'),
            '21E501526O' => array('el2021' => '10.2777777777778', 'el2020' => '0'),
            '21E700705P' => array('el2021' => '10', 'el2020' => '0'),
            '21F000591A' => array('el2021' => '9.61111111111111', 'el2020' => '0'),
            '21F000595A' => array('el2021' => '9.72222222222222', 'el2020' => '0'),
            '21F000596A' => array('el2021' => '10.1666666666667', 'el2020' => '0'),
            '21F000598A' => array('el2021' => '9.83333333333333', 'el2020' => '0'),
            '21F000599A' => array('el2021' => '9.77777777777778', 'el2020' => '0'),
            '21F000619A' => array('el2021' => '9.44444444444444', 'el2020' => '0'),
            '21F000620A' => array('el2021' => '9.72222222222222', 'el2020' => '0'),
            '21F000621A' => array('el2021' => '9.5', 'el2020' => '0'),
            '21F000622A' => array('el2021' => '8.77777777777778', 'el2020' => '0'),
            '21F000624A' => array('el2021' => '8.72222222222222', 'el2020' => '0'),
            '21F000627A' => array('el2021' => '10.0555555555556', 'el2020' => '0'),
            '21F010078B' => array('el2021' => '9.33333333333333', 'el2020' => '0'),
            '21F010079B' => array('el2021' => '9.33333333333333', 'el2020' => '0'),
            '21F010080B' => array('el2021' => '9.38888888888889', 'el2020' => '0'),
            '21F020034C' => array('el2021' => '9.05555555555556', 'el2020' => '0'),
            '21F020035C' => array('el2021' => '9.16666666666667', 'el2020' => '0'),
            '21F020036C' => array('el2021' => '8.27777777777778', 'el2020' => '0'),
            '21F025022D' => array('el2021' => '8.94444444444444', 'el2020' => '0'),
            '21F025023D' => array('el2021' => '8.33333333333333', 'el2020' => '0'),
            '21F035011F' => array('el2021' => '7.11111111111111', 'el2020' => '0'),
            '21F045052I' => array('el2021' => '9.16666666666667', 'el2020' => '0'),
            '21F045053I' => array('el2021' => '9.22222222222222', 'el2020' => '0'),
            '21F045055I' => array('el2021' => '8.44444444444444', 'el2020' => '0'),
            '21F065216K' => array('el2021' => '8.83333333333333', 'el2020' => '0'),
            '21F075166L' => array('el2021' => '9.27777777777778', 'el2020' => '0'),
            '21F112354N' => array('el2021' => '10.3333333333333', 'el2020' => '0'),
            '21F112367N' => array('el2021' => '9.94444444444444', 'el2020' => '0'),
            '21F112387N' => array('el2021' => '9.88888888888889', 'el2020' => '0'),
            '21F112437N' => array('el2021' => '9.61111111111111', 'el2020' => '0'),
            '21F112440N' => array('el2021' => '9.33333333333333', 'el2020' => '0'),
            '21F112442N' => array('el2021' => '10', 'el2020' => '0'),
            '21F112447N' => array('el2021' => '9.44444444444444', 'el2020' => '0'),
            '21F112450N' => array('el2021' => '9.77777777777778', 'el2020' => '0'),
            '21F112462N' => array('el2021' => '10.0555555555556', 'el2020' => '0'),
            '21F112465N' => array('el2021' => '9.66666666666667', 'el2020' => '0'),
            '21F112470N' => array('el2021' => '9.61111111111111', 'el2020' => '0'),
            '21F112473N' => array('el2021' => '9.83333333333333', 'el2020' => '0'),
            '21F112478N' => array('el2021' => '10.1666666666667', 'el2020' => '0'),
            '21F112492N' => array('el2021' => '9.83333333333333', 'el2020' => '0'),
            '21F112493N' => array('el2021' => '9.83333333333333', 'el2020' => '0'),
            '21F112494N' => array('el2021' => '9.55555555555556', 'el2020' => '0'),
            '21F112512N' => array('el2021' => '9.44444444444444', 'el2020' => '0'),
            '21F112515N' => array('el2021' => '9.83333333333333', 'el2020' => '0'),
            '21F112517N' => array('el2021' => '9.72222222222222', 'el2020' => '0'),
            '21F112520N' => array('el2021' => '9.72222222222222', 'el2020' => '0'),
            '21F112521N' => array('el2021' => '9.94444444444444', 'el2020' => '0'),
            '21F112528N' => array('el2021' => '9.38888888888889', 'el2020' => '0'),
            '21F112529N' => array('el2021' => '9.72222222222222', 'el2020' => '0'),
            '21F112549N' => array('el2021' => '9.83333333333333', 'el2020' => '0'),
            '21F112552N' => array('el2021' => '9.38888888888889', 'el2020' => '0'),
            '21F112557N' => array('el2021' => '9.88888888888889', 'el2020' => '0'),
            '21F112561N' => array('el2021' => '9.83333333333333', 'el2020' => '0'),
            '21F112563N' => array('el2021' => '9.33333333333333', 'el2020' => '0'),
            '21F112564N' => array('el2021' => '9.83333333333333', 'el2020' => '0'),
            '21F112566N' => array('el2021' => '9.72222222222222', 'el2020' => '0'),
            '21F112567N' => array('el2021' => '9.77777777777778', 'el2020' => '0'),
            '21F112568N' => array('el2021' => '9.44444444444444', 'el2020' => '0'),
            '21F112572N' => array('el2021' => '9.77777777777778', 'el2020' => '0'),
            '21F112574N' => array('el2021' => '9.83333333333333', 'el2020' => '0'),
            '21F112575N' => array('el2021' => '9.61111111111111', 'el2020' => '0'),
            '21F112596N' => array('el2021' => '9.22222222222222', 'el2020' => '0'),
            '21F112598N' => array('el2021' => '9.77777777777778', 'el2020' => '0'),
            '21F112605N' => array('el2021' => '9.38888888888889', 'el2020' => '0'),
            '21F112606N' => array('el2021' => '9.83333333333333', 'el2020' => '0'),
            '21F112610N' => array('el2021' => '9.72222222222222', 'el2020' => '0'),
            '21F112611N' => array('el2021' => '9.11111111111111', 'el2020' => '0'),
            '21F112615N' => array('el2021' => '9.72222222222222', 'el2020' => '0'),
            '21F112621N' => array('el2021' => '9.94444444444444', 'el2020' => '0'),
            '21F112628N' => array('el2021' => '9.61111111111111', 'el2020' => '0'),
            '21F112634N' => array('el2021' => '9.55555555555556', 'el2020' => '0'),
            '21F112635N' => array('el2021' => '10.2222222222222', 'el2020' => '0'),
            '21F112636N' => array('el2021' => '9.88888888888889', 'el2020' => '0'),
            '21F112637N' => array('el2021' => '9.66666666666667', 'el2020' => '0'),
            '21F112639N' => array('el2021' => '9.38888888888889', 'el2020' => '0'),
            '21F112647N' => array('el2021' => '9.55555555555556', 'el2020' => '0'),
            '21F112648N' => array('el2021' => '9.66666666666667', 'el2020' => '0'),
            '21F112649N' => array('el2021' => '10.0555555555556', 'el2020' => '0'),
            '21F112655N' => array('el2021' => '9.88888888888889', 'el2020' => '0'),
            '21F112658N' => array('el2021' => '9.55555555555556', 'el2020' => '0'),
            '21F112660N' => array('el2021' => '9.66666666666667', 'el2020' => '0'),
            '21F112702N' => array('el2021' => '9.88888888888889', 'el2020' => '0'),
            '21F112707N' => array('el2021' => '9.61111111111111', 'el2020' => '0'),
            '21F112711N' => array('el2021' => '9.77777777777778', 'el2020' => '0'),
            '21F112720N' => array('el2021' => '9.72222222222222', 'el2020' => '0'),
            '21F112721N' => array('el2021' => '9.55555555555556', 'el2020' => '0'),
            '21F112725N' => array('el2021' => '9.77777777777778', 'el2020' => '0'),
            '21F112732N' => array('el2021' => '9.22222222222222', 'el2020' => '0'),
            '21F112734N' => array('el2021' => '9.66666666666667', 'el2020' => '0'),
            '21F112735N' => array('el2021' => '9.61111111111111', 'el2020' => '0'),
            '21F112736N' => array('el2021' => '9.72222222222222', 'el2020' => '0'),
            '21F112740N' => array('el2021' => '9.61111111111111', 'el2020' => '0'),
            '21F112742N' => array('el2021' => '10', 'el2020' => '0'),
            '21F112744N' => array('el2021' => '9.55555555555556', 'el2020' => '0'),
            '21F112747N' => array('el2021' => '9.66666666666667', 'el2020' => '0'),
            '21F112749N' => array('el2021' => '9.72222222222222', 'el2020' => '0'),
            '21F112750N' => array('el2021' => '10.0555555555556', 'el2020' => '0'),
            '21F112752N' => array('el2021' => '9.77777777777778', 'el2020' => '0'),
            '21F112754N' => array('el2021' => '9.66666666666667', 'el2020' => '0'),
            '21F112755N' => array('el2021' => '9.27777777777778', 'el2020' => '0'),
            '21F112758N' => array('el2021' => '9.55555555555556', 'el2020' => '0'),
            '21F112762N' => array('el2021' => '9.77777777777778', 'el2020' => '0'),
            '21F112764N' => array('el2021' => '9.55555555555556', 'el2020' => '0'),
            '21F112768N' => array('el2021' => '9.38888888888889', 'el2020' => '0'),
            '21F112775N' => array('el2021' => '9.38888888888889', 'el2020' => '0'),
            '21F112778N' => array('el2021' => '9.77777777777778', 'el2020' => '0'),
            '21F112813N' => array('el2021' => '10', 'el2020' => '0'),
            '21F112822N' => array('el2021' => '9', 'el2020' => '0'),
            '21F112844N' => array('el2021' => '9.5', 'el2020' => '0'),
            '21F112846N' => array('el2021' => '9.33333333333333', 'el2020' => '0'),
            '21F112852N' => array('el2021' => '9.55555555555556', 'el2020' => '0'),
            '21F112853N' => array('el2021' => '8.83333333333333', 'el2020' => '0'),
            '21F112855N' => array('el2021' => '9.5', 'el2020' => '0'),
            '21F112856N' => array('el2021' => '9.55555555555556', 'el2020' => '0'),
            '21F112858N' => array('el2021' => '9.83333333333333', 'el2020' => '0'),
            '21F112952N' => array('el2021' => '9.66666666666667', 'el2020' => '0'),
            '21F112953N' => array('el2021' => '9.38888888888889', 'el2020' => '0'),
            '21F112955N' => array('el2021' => '9.33333333333333', 'el2020' => '0'),
            '21F112956N' => array('el2021' => '9.61111111111111', 'el2020' => '0'),
            '21F112957N' => array('el2021' => '9.27777777777778', 'el2020' => '0'),
            '21F112958N' => array('el2021' => '10', 'el2020' => '0'),
            '21F112959N' => array('el2021' => '9.11111111111111', 'el2020' => '0'),
            '21F112963N' => array('el2021' => '9.83333333333333', 'el2020' => '0'),
            '21F112964N' => array('el2021' => '9.72222222222222', 'el2020' => '0'),
            '21F112965N' => array('el2021' => '9.38888888888889', 'el2020' => '0'),
            '21F112966N' => array('el2021' => '9.66666666666667', 'el2020' => '0'),
            '21F112967N' => array('el2021' => '9.33333333333333', 'el2020' => '0'),
            '21F112968N' => array('el2021' => '9.22222222222222', 'el2020' => '0'),
            '21F112969N' => array('el2021' => '9.77777777777778', 'el2020' => '0'),
            '21F112970N' => array('el2021' => '9.22222222222222', 'el2020' => '0'),
            '21F112973N' => array('el2021' => '9.61111111111111', 'el2020' => '0'),
            '21F112974N' => array('el2021' => '9.66666666666667', 'el2020' => '0'),
            '21F112977N' => array('el2021' => '9.27777777777778', 'el2020' => '0'),
            '21F112980N' => array('el2021' => '9.05555555555556', 'el2020' => '0'),
            '21F112983N' => array('el2021' => '9.38888888888889', 'el2020' => '0'),
            '21F112995N' => array('el2021' => '9.61111111111111', 'el2020' => '0'),
            '21F112997N' => array('el2021' => '9.38888888888889', 'el2020' => '0'),
            '21F113010N' => array('el2021' => '8.88888888888889', 'el2020' => '0'),
            '21F113034N' => array('el2021' => '10.0555555555556', 'el2020' => '0'),
            '21F113036N' => array('el2021' => '8.5', 'el2020' => '0'),
            '21F113047N' => array('el2021' => '8.44444444444444', 'el2020' => '0'),
            '21F113099N' => array('el2021' => '9.66666666666667', 'el2020' => '0'),
            '21F113126N' => array('el2021' => '8.94444444444444', 'el2020' => '0'),
            '21F113127N' => array('el2021' => '9.05555555555556', 'el2020' => '0'),
            '21F113128N' => array('el2021' => '9.27777777777778', 'el2020' => '0'),
            '21F113133N' => array('el2021' => '9.16666666666667', 'el2020' => '0'),
            '21F113136N' => array('el2021' => '9.05555555555556', 'el2020' => '0'),
            '21F113146N' => array('el2021' => '8.77777777777778', 'el2020' => '0'),
            '21F113150N' => array('el2021' => '9.27777777777778', 'el2020' => '0'),
            '21F113154N' => array('el2021' => '9.33333333333333', 'el2020' => '0'),
            '21F113159N' => array('el2021' => '9.16666666666667', 'el2020' => '0'),
            '21F113160N' => array('el2021' => '9.27777777777778', 'el2020' => '0'),
            '21F113161N' => array('el2021' => '9.44444444444444', 'el2020' => '0'),
            '21F113162N' => array('el2021' => '9.05555555555556', 'el2020' => '0'),
            '21F113164N' => array('el2021' => '9.27777777777778', 'el2020' => '0'),
            '21F113165N' => array('el2021' => '9.27777777777778', 'el2020' => '0'),
            '21F113168N' => array('el2021' => '9.05555555555556', 'el2020' => '0'),
            '21F113171N' => array('el2021' => '9.38888888888889', 'el2020' => '0'),
            '21F113194N' => array('el2021' => '8.94444444444444', 'el2020' => '0'),
            '21F113196N' => array('el2021' => '9.44444444444444', 'el2020' => '0'),
            '21F113197N' => array('el2021' => '9', 'el2020' => '0'),
            '21F113203N' => array('el2021' => '8.72222222222222', 'el2020' => '0'),
            '21F113204N' => array('el2021' => '8.94444444444444', 'el2020' => '0'),
            '21F113205N' => array('el2021' => '9.22222222222222', 'el2020' => '0'),
            '21F113210N' => array('el2021' => '9.22222222222222', 'el2020' => '0'),
            '21F113212N' => array('el2021' => '9.5', 'el2020' => '0'),
            '21F113213N' => array('el2021' => '9.16666666666667', 'el2020' => '0'),
            '21F113219N' => array('el2021' => '9.33333333333333', 'el2020' => '0'),
            '21F113221N' => array('el2021' => '9.33333333333333', 'el2020' => '0'),
            '21F113222N' => array('el2021' => '8.66666666666667', 'el2020' => '0'),
            '21F113225N' => array('el2021' => '9.55555555555556', 'el2020' => '0'),
            '21F113226N' => array('el2021' => '9.33333333333333', 'el2020' => '0'),
            '21F113227N' => array('el2021' => '9.44444444444444', 'el2020' => '0'),
            '21F113229N' => array('el2021' => '9.5', 'el2020' => '0'),
            '21F113230N' => array('el2021' => '9.38888888888889', 'el2020' => '0'),
            '21F113231N' => array('el2021' => '8.72222222222222', 'el2020' => '0'),
            '21F113233N' => array('el2021' => '8.5', 'el2020' => '0'),
            '21F113234N' => array('el2021' => '9.44444444444444', 'el2020' => '0'),
            '21F113236N' => array('el2021' => '9.11111111111111', 'el2020' => '0'),
            '21F113237N' => array('el2021' => '9.38888888888889', 'el2020' => '0'),
            '21F113238N' => array('el2021' => '9.27777777777778', 'el2020' => '0'),
            '21F113239N' => array('el2021' => '9.11111111111111', 'el2020' => '0'),
            '21F113242N' => array('el2021' => '9.61111111111111', 'el2020' => '0'),
            '21F113243N' => array('el2021' => '9.5', 'el2020' => '0'),
            '21F113244N' => array('el2021' => '9.5', 'el2020' => '0'),
            '21F113245N' => array('el2021' => '9.44444444444444', 'el2020' => '0'),
            '21F113247N' => array('el2021' => '9.05555555555556', 'el2020' => '0'),
            '21F113248N' => array('el2021' => '9.66666666666667', 'el2020' => '0'),
            '21F113249N' => array('el2021' => '9.72222222222222', 'el2020' => '0'),
            '21F113252N' => array('el2021' => '8.72222222222222', 'el2020' => '0'),
            '21F113254N' => array('el2021' => '9.61111111111111', 'el2020' => '0'),
            '21F113255N' => array('el2021' => '8.33333333333333', 'el2020' => '0'),
            '21F113256N' => array('el2021' => '8.83333333333333', 'el2020' => '0'),
            '21F113268N' => array('el2021' => '9.16666666666667', 'el2020' => '0'),
            '21F113274N' => array('el2021' => '8.33333333333333', 'el2020' => '0'),
            '21F113280N' => array('el2021' => '9.38888888888889', 'el2020' => '0'),
            '21F113283N' => array('el2021' => '9.22222222222222', 'el2020' => '0'),
            '21F113285N' => array('el2021' => '8.55555555555556', 'el2020' => '0'),
            '21F113286N' => array('el2021' => '8.61111111111111', 'el2020' => '0'),
            '21F113287N' => array('el2021' => '9.27777777777778', 'el2020' => '0'),
            '21F113289N' => array('el2021' => '9.05555555555556', 'el2020' => '0'),
            '21F113292N' => array('el2021' => '9.05555555555556', 'el2020' => '0'),
            '21F113344N' => array('el2021' => '8.5', 'el2020' => '0'),
            '21F113347N' => array('el2021' => '9.16666666666667', 'el2020' => '0'),
            '21F113348N' => array('el2021' => '8.94444444444444', 'el2020' => '0'),
            '21F113351N' => array('el2021' => '9.38888888888889', 'el2020' => '0'),
            '21F113352N' => array('el2021' => '9.16666666666667', 'el2020' => '0'),
            '21F113353N' => array('el2021' => '9.66666666666667', 'el2020' => '0'),
            '21F113354N' => array('el2021' => '9.05555555555556', 'el2020' => '0'),
            '21F113355N' => array('el2021' => '8.94444444444444', 'el2020' => '0'),
            '21F113356N' => array('el2021' => '8.88888888888889', 'el2020' => '0'),
            '21F113358N' => array('el2021' => '9.16666666666667', 'el2020' => '0'),
            '21F113365N' => array('el2021' => '8.61111111111111', 'el2020' => '0'),
            '21F113367N' => array('el2021' => '9.16666666666667', 'el2020' => '0'),
            '21F113370N' => array('el2021' => '9.33333333333333', 'el2020' => '0'),
            '21F113371N' => array('el2021' => '9.22222222222222', 'el2020' => '0'),
            '21F113372N' => array('el2021' => '8.38888888888889', 'el2020' => '0'),
            '21F113374N' => array('el2021' => '9.05555555555556', 'el2020' => '0'),
            '21F113380N' => array('el2021' => '8.72222222222222', 'el2020' => '0'),
            '21F113386N' => array('el2021' => '8.83333333333333', 'el2020' => '0'),
            '21F113388N' => array('el2021' => '8.94444444444444', 'el2020' => '0'),
            '21F113389N' => array('el2021' => '9.61111111111111', 'el2020' => '0'),
            '21F113392N' => array('el2021' => '9.33333333333333', 'el2020' => '0'),
            '21F113394N' => array('el2021' => '9.33333333333333', 'el2020' => '0'),
            '21F113396N' => array('el2021' => '9.11111111111111', 'el2020' => '0'),
            '21F113399N' => array('el2021' => '9.16666666666667', 'el2020' => '0'),
            '21F113401N' => array('el2021' => '8.83333333333333', 'el2020' => '0'),
            '21F113403N' => array('el2021' => '9.27777777777778', 'el2020' => '0'),
            '21F113408N' => array('el2021' => '9.38888888888889', 'el2020' => '0'),
            '21F113409N' => array('el2021' => '9.05555555555556', 'el2020' => '0'),
            '21F113416N' => array('el2021' => '9.11111111111111', 'el2020' => '0'),
            '21F113425N' => array('el2021' => '9.22222222222222', 'el2020' => '0'),
            '21F113426N' => array('el2021' => '9.38888888888889', 'el2020' => '0'),
            '21F113427N' => array('el2021' => '9.38888888888889', 'el2020' => '0'),
            '21F113428N' => array('el2021' => '9.22222222222222', 'el2020' => '0'),
            '21F113429N' => array('el2021' => '8.72222222222222', 'el2020' => '0'),
            '21F113433N' => array('el2021' => '9.16666666666667', 'el2020' => '0'),
            '21F113438N' => array('el2021' => '9.16666666666667', 'el2020' => '0'),
            '21F113441N' => array('el2021' => '9.16666666666667', 'el2020' => '0'),
            '21F113444N' => array('el2021' => '9.05555555555556', 'el2020' => '0'),
            '21F113445N' => array('el2021' => '9.22222222222222', 'el2020' => '0'),
            '21F113449N' => array('el2021' => '8.33333333333333', 'el2020' => '0'),
            '21F113451N' => array('el2021' => '8.27777777777778', 'el2020' => '0'),
            '21F113452N' => array('el2021' => '8.66666666666667', 'el2020' => '0'),
            '21F113454N' => array('el2021' => '9.44444444444444', 'el2020' => '0'),
            '21F113460N' => array('el2021' => '9.33333333333333', 'el2020' => '0'),
            '21F113464N' => array('el2021' => '8.94444444444444', 'el2020' => '0'),
            '21F113470N' => array('el2021' => '9.05555555555556', 'el2020' => '0'),
            '21F113472N' => array('el2021' => '8.38888888888889', 'el2020' => '0'),
            '21F113473N' => array('el2021' => '9.16666666666667', 'el2020' => '0'),
            '21F113474N' => array('el2021' => '9.05555555555556', 'el2020' => '0'),
            '21F113493N' => array('el2021' => '8.83333333333333', 'el2020' => '0'),
            '21F113494N' => array('el2021' => '9.33333333333333', 'el2020' => '0'),
            '21F113496N' => array('el2021' => '8.88888888888889', 'el2020' => '0'),
            '21F113498N' => array('el2021' => '8.55555555555556', 'el2020' => '0'),
            '21F113499N' => array('el2021' => '9.38888888888889', 'el2020' => '0'),
            '21F113500N' => array('el2021' => '9.5', 'el2020' => '0'),
            '21F113502N' => array('el2021' => '9.05555555555556', 'el2020' => '0'),
            '21F113504N' => array('el2021' => '9.22222222222222', 'el2020' => '0'),
            '21F113505N' => array('el2021' => '9.27777777777778', 'el2020' => '0'),
            '21F113506N' => array('el2021' => '9.22222222222222', 'el2020' => '0'),
            '21F113509N' => array('el2021' => '9.33333333333333', 'el2020' => '0'),
            '21F113510N' => array('el2021' => '9.05555555555556', 'el2020' => '0'),
            '21F113513N' => array('el2021' => '9.33333333333333', 'el2020' => '0'),
            '21F113577N' => array('el2021' => '8.44444444444444', 'el2020' => '0'),
            '21F113578N' => array('el2021' => '8.61111111111111', 'el2020' => '0'),
            '21F113582N' => array('el2021' => '9.33333333333333', 'el2020' => '0'),
            '21F113584N' => array('el2021' => '8.94444444444444', 'el2020' => '0'),
            '21F113585N' => array('el2021' => '9.11111111111111', 'el2020' => '0'),
            '21F113614N' => array('el2021' => '9', 'el2020' => '0'),
            '21F113615N' => array('el2021' => '9.11111111111111', 'el2020' => '0'),
            '21F113621N' => array('el2021' => '8.55555555555556', 'el2020' => '0'),
            '21F113626N' => array('el2021' => '8.88888888888889', 'el2020' => '0'),
            '21F113667N' => array('el2021' => '8.11111111111111', 'el2020' => '0'),
            '21F113668N' => array('el2021' => '8.72222222222222', 'el2020' => '0'),
            '21F113670N' => array('el2021' => '8.88888888888889', 'el2020' => '0'),
            '21F113672N' => array('el2021' => '8.61111111111111', 'el2020' => '0'),
            '21F113678N' => array('el2021' => '8.77777777777778', 'el2020' => '0'),
            '21F113680N' => array('el2021' => '8.27777777777778', 'el2020' => '0'),
            '21F113681N' => array('el2021' => '8.83333333333333', 'el2020' => '0'),
            '21F113683N' => array('el2021' => '8.55555555555556', 'el2020' => '0'),
            '21F113685N' => array('el2021' => '8.66666666666667', 'el2020' => '0'),
            '21F113688N' => array('el2021' => '9.16666666666667', 'el2020' => '0'),
            '21F113689N' => array('el2021' => '9.11111111111111', 'el2020' => '0'),
            '21F113692N' => array('el2021' => '9.16666666666667', 'el2020' => '0'),
            '21F113693N' => array('el2021' => '8.94444444444444', 'el2020' => '0'),
            '21F113694N' => array('el2021' => '8.94444444444444', 'el2020' => '0'),
            '21F113695N' => array('el2021' => '8.83333333333333', 'el2020' => '0'),
            '21F113696N' => array('el2021' => '8.5', 'el2020' => '0'),
            '21F113697N' => array('el2021' => '8.72222222222222', 'el2020' => '0'),
            '21F113700N' => array('el2021' => '8.22222222222222', 'el2020' => '0'),
            '21F113701N' => array('el2021' => '8.83333333333333', 'el2020' => '0'),
            '21F113702N' => array('el2021' => '6.22222222222222', 'el2020' => '0'),
            '21F113704N' => array('el2021' => '8.83333333333333', 'el2020' => '0'),
            '21F113707N' => array('el2021' => '8.77777777777778', 'el2020' => '0'),
            '21F501569O' => array('el2021' => '9.66666666666667', 'el2020' => '0'),
            '21F501571O' => array('el2021' => '9.72222222222222', 'el2020' => '0'),
            '21F501591O' => array('el2021' => '10', 'el2020' => '0'),
            '21F501595O' => array('el2021' => '9.16666666666667', 'el2020' => '0'),
            '21F501597O' => array('el2021' => '9.77777777777778', 'el2020' => '0'),
            '21F501598O' => array('el2021' => '9.77777777777778', 'el2020' => '0'),
            '21F501601O' => array('el2021' => '9.83333333333333', 'el2020' => '0'),
            '21F501625O' => array('el2021' => '9.77777777777778', 'el2020' => '0'),
            '21F501627O' => array('el2021' => '9.88888888888889', 'el2020' => '0'),
            '21F501628O' => array('el2021' => '9.83333333333333', 'el2020' => '0'),
            '21F501634O' => array('el2021' => '9.55555555555556', 'el2020' => '0'),
            '21F501660O' => array('el2021' => '9.11111111111111', 'el2020' => '0'),
            '21F501662O' => array('el2021' => '9.66666666666667', 'el2020' => '0'),
            '21F501664O' => array('el2021' => '9.77777777777778', 'el2020' => '0'),
            '21F501674O' => array('el2021' => '9.33333333333333', 'el2020' => '0'),
            '21F501682O' => array('el2021' => '9.77777777777778', 'el2020' => '0'),
            '21F501683O' => array('el2021' => '9.61111111111111', 'el2020' => '0'),
            '21F501689O' => array('el2021' => '9.55555555555556', 'el2020' => '0'),
            '21F501691O' => array('el2021' => '9.27777777777778', 'el2020' => '0'),
            '21F501699O' => array('el2021' => '9.16666666666667', 'el2020' => '0'),
            '21F501700O' => array('el2021' => '9.22222222222222', 'el2020' => '0'),
            '21F501701O' => array('el2021' => '9.16666666666667', 'el2020' => '0'),
            '21F501703O' => array('el2021' => '9.27777777777778', 'el2020' => '0'),
            '21F501714O' => array('el2021' => '9.05555555555556', 'el2020' => '0'),
            '21F501716O' => array('el2021' => '9.22222222222222', 'el2020' => '0'),
            '21F501718O' => array('el2021' => '8.88888888888889', 'el2020' => '0'),
            '21F501719O' => array('el2021' => '8.72222222222222', 'el2020' => '0'),
            '21F501723O' => array('el2021' => '9.33333333333333', 'el2020' => '0'),
            '21F501727O' => array('el2021' => '8.77777777777778', 'el2020' => '0'),
            '21F501728O' => array('el2021' => '9.61111111111111', 'el2020' => '0'),
            '21F501730O' => array('el2021' => '8.94444444444444', 'el2020' => '0'),
            '21F501733O' => array('el2021' => '9.61111111111111', 'el2020' => '0'),
            '21F501734O' => array('el2021' => '8.77777777777778', 'el2020' => '0'),
            '21F501737O' => array('el2021' => '9.05555555555556', 'el2020' => '0'),
            '21F501749O' => array('el2021' => '8.33333333333333', 'el2020' => '0'),
            '21F700711P' => array('el2021' => '9.66666666666667', 'el2020' => '0'),
            '21F700717P' => array('el2021' => '8.83333333333333', 'el2020' => '0'),
            '21F700721P' => array('el2021' => '9.33333333333333', 'el2020' => '0'),
            '21F700733P' => array('el2021' => '9.16666666666667', 'el2020' => '0'),
            '21G000633A' => array('el2021' => '8.11111111111111', 'el2020' => '0'),
            '21G000635A' => array('el2021' => '7.88888888888889', 'el2020' => '0'),
            '21G000638A' => array('el2021' => '7.83333333333333', 'el2020' => '0'),
            '21G113717N' => array('el2021' => '8', 'el2020' => '0'),
            '21G113739N' => array('el2021' => '8.22222222222222', 'el2020' => '0'),
            '21G113740N' => array('el2021' => '7.11111111111111', 'el2020' => '0'),
            '21G113742N' => array('el2021' => '7.94444444444444', 'el2020' => '0'),
            '21G113744N' => array('el2021' => '8.27777777777778', 'el2020' => '0'),
            '21G113745N' => array('el2021' => '8.16666666666667', 'el2020' => '0'),
            '21G113746N' => array('el2021' => '7.27777777777778', 'el2020' => '0'),
            '21G113748N' => array('el2021' => '8.33333333333333', 'el2020' => '0'),
            '21G113750N' => array('el2021' => '8.16666666666667', 'el2020' => '0'),
            '21G113751N' => array('el2021' => '7.38888888888889', 'el2020' => '0'),
            '21G113764N' => array('el2021' => '7.72222222222222', 'el2020' => '0'),
            '21G113767N' => array('el2021' => '7.55555555555556', 'el2020' => '0'),
            '21G113769N' => array('el2021' => '8.27777777777778', 'el2020' => '0'),
            '21G113770N' => array('el2021' => '8.05555555555556', 'el2020' => '0'),
            '21G113773N' => array('el2021' => '8.22222222222222', 'el2020' => '0'),
            '21G113774N' => array('el2021' => '7.83333333333333', 'el2020' => '0'),
            '21G113794N' => array('el2021' => '8.11111111111111', 'el2020' => '0'),
            '21G113797N' => array('el2021' => '6.77777777777778', 'el2020' => '0'),
            '21G113808N' => array('el2021' => '7.77777777777778', 'el2020' => '0'),
            '21G113809N' => array('el2021' => '8.11111111111111', 'el2020' => '0'),
            '21G113810N' => array('el2021' => '7.83333333333333', 'el2020' => '0'),
            '21G113813N' => array('el2021' => '7.88888888888889', 'el2020' => '0'),
            '21G113820N' => array('el2021' => '8', 'el2020' => '0'),
            '21G113821N' => array('el2021' => '7.88888888888889', 'el2020' => '0'),
            '21G113823N' => array('el2021' => '8.16666666666667', 'el2020' => '0'),
            '21G113824N' => array('el2021' => '7.5', 'el2020' => '0'),
            '21G113839N' => array('el2021' => '8', 'el2020' => '0'),
            '21G501751O' => array('el2021' => '7.88888888888889', 'el2020' => '0'),
            '21G501753O' => array('el2021' => '8.16666666666667', 'el2020' => '0'),
            '21G501755O' => array('el2021' => '8.27777777777778', 'el2020' => '0'),
            '21G501756O' => array('el2021' => '8.16666666666667', 'el2020' => '0'),
            '21G501758O' => array('el2021' => '8.16666666666667', 'el2020' => '0'),
            '21G501767O' => array('el2021' => '7.94444444444444', 'el2020' => '0'),
            '21G700738P' => array('el2021' => '8.16666666666667', 'el2020' => '0'),
            '21G700739P' => array('el2021' => '7.61111111111111', 'el2020' => '0'),
            '21H000639A' => array('el2021' => '6.83333333333333', 'el2020' => '0'),
            '21H000643A' => array('el2021' => '6.66666666666667', 'el2020' => '0'),
            '21H000646A' => array('el2021' => '6.38888888888889', 'el2020' => '0'),
            '21H075180L' => array('el2021' => '6.38888888888889', 'el2020' => '0'),
            '21H113908N' => array('el2021' => '6.94444444444444', 'el2020' => '0'),
            '21H113909N' => array('el2021' => '6.88888888888889', 'el2020' => '0'),
            '21H113910N' => array('el2021' => '7.27777777777778', 'el2020' => '0'),
            '21H113911N' => array('el2021' => '7.33333333333333', 'el2020' => '0'),
            '21H113920N' => array('el2021' => '7.16666666666667', 'el2020' => '0'),
            '21H113921N' => array('el2021' => '7.05555555555556', 'el2020' => '0'),
            '21H113922N' => array('el2021' => '6.77777777777778', 'el2020' => '0'),
            '21H113923N' => array('el2021' => '7.16666666666667', 'el2020' => '0'),
            '21H113924N' => array('el2021' => '7.27777777777778', 'el2020' => '0'),
            '21H113925N' => array('el2021' => '7.16666666666667', 'el2020' => '0'),
            '21H113927N' => array('el2021' => '7.11111111111111', 'el2020' => '0'),
            '21H113928N' => array('el2021' => '7.33333333333333', 'el2020' => '0'),
            '21H113931N' => array('el2021' => '7.11111111111111', 'el2020' => '0'),
            '21H113932N' => array('el2021' => '7.33333333333333', 'el2020' => '0'),
            '21H113935N' => array('el2021' => '7.11111111111111', 'el2020' => '0'),
            '21H113936N' => array('el2021' => '6.72222222222222', 'el2020' => '0'),
            '21H113938N' => array('el2021' => '7.33333333333333', 'el2020' => '0'),
            '21H113939N' => array('el2021' => '7.27777777777778', 'el2020' => '0'),
            '21H113941N' => array('el2021' => '7.27777777777778', 'el2020' => '0'),
            '21H113942N' => array('el2021' => '6.5', 'el2020' => '0'),
            '21H113946N' => array('el2021' => '7.27777777777778', 'el2020' => '0'),
            '21H113947N' => array('el2021' => '7.11111111111111', 'el2020' => '0'),
            '21H113949N' => array('el2021' => '7.44444444444444', 'el2020' => '0'),
            '21H113950N' => array('el2021' => '7.38888888888889', 'el2020' => '0'),
            '21H113952N' => array('el2021' => '7.38888888888889', 'el2020' => '0'),
            '21H114002N' => array('el2021' => '7.16666666666667', 'el2020' => '0'),
            '21H114009N' => array('el2021' => '6.94444444444444', 'el2020' => '0'),
            '21H114010N' => array('el2021' => '7.27777777777778', 'el2020' => '0'),
            '21H114011N' => array('el2021' => '7.27777777777778', 'el2020' => '0'),
            '21H114013N' => array('el2021' => '6.83333333333333', 'el2020' => '0'),
            '21H114017N' => array('el2021' => '7.11111111111111', 'el2020' => '0'),
            '21H114024N' => array('el2021' => '7.16666666666667', 'el2020' => '0'),
            '21H114025N' => array('el2021' => '6.94444444444444', 'el2020' => '0'),
            '21H114027N' => array('el2021' => '6.83333333333333', 'el2020' => '0'),
            '21H114028N' => array('el2021' => '7.27777777777778', 'el2020' => '0'),
            '21H114029N' => array('el2021' => '7.33333333333333', 'el2020' => '0'),
            '21H114038N' => array('el2021' => '7.11111111111111', 'el2020' => '0'),
            '21H114040N' => array('el2021' => '7', 'el2020' => '0'),
            '21H114042N' => array('el2021' => '7.11111111111111', 'el2020' => '0'),
            '21H114044N' => array('el2021' => '7.27777777777778', 'el2020' => '0'),
            '21H114063N' => array('el2021' => '6.77777777777778', 'el2020' => '0'),
            '21H114066N' => array('el2021' => '7.27777777777778', 'el2020' => '0'),
            '21H114067N' => array('el2021' => '6.94444444444444', 'el2020' => '0'),
            '21H114070N' => array('el2021' => '6.77777777777778', 'el2020' => '0'),
            '21H114071N' => array('el2021' => '7.22222222222222', 'el2020' => '0'),
            '21H114072N' => array('el2021' => '7.11111111111111', 'el2020' => '0'),
            '21H114075N' => array('el2021' => '6.77777777777778', 'el2020' => '0'),
            '21H114077N' => array('el2021' => '7.05555555555556', 'el2020' => '0'),
            '21H114080N' => array('el2021' => '7.22222222222222', 'el2020' => '0'),
            '21H114081N' => array('el2021' => '7.16666666666667', 'el2020' => '0'),
            '21H114082N' => array('el2021' => '7.22222222222222', 'el2020' => '0'),
            '21H114086N' => array('el2021' => '7.27777777777778', 'el2020' => '0'),
            '21H114090N' => array('el2021' => '7.27777777777778', 'el2020' => '0'),
            '21H114098N' => array('el2021' => '6.38888888888889', 'el2020' => '0'),
            '21H114099N' => array('el2021' => '6.88888888888889', 'el2020' => '0'),
            '21H114103N' => array('el2021' => '7.38888888888889', 'el2020' => '0'),
            '21H114107N' => array('el2021' => '7.44444444444444', 'el2020' => '0'),
            '21H114108N' => array('el2021' => '7.27777777777778', 'el2020' => '0'),
            '21H114132N' => array('el2021' => '6', 'el2020' => '0'),
            '21H114154N' => array('el2021' => '7.05555555555556', 'el2020' => '0'),
            '21H114157N' => array('el2021' => '7.16666666666667', 'el2020' => '0'),
            '21H114159N' => array('el2021' => '6.61111111111111', 'el2020' => '0'),
            '21H114162N' => array('el2021' => '7.27777777777778', 'el2020' => '0'),
            '21H114168N' => array('el2021' => '7.27777777777778', 'el2020' => '0'),
            '21H114178N' => array('el2021' => '7.22222222222222', 'el2020' => '0'),
            '21H114180N' => array('el2021' => '6.94444444444444', 'el2020' => '0'),
            '21H114207N' => array('el2021' => '7', 'el2020' => '0'),
            '21H114211N' => array('el2021' => '7.11111111111111', 'el2020' => '0'),
            '21H114223N' => array('el2021' => '6.83333333333333', 'el2020' => '0'),
            '21H114226N' => array('el2021' => '6.77777777777778', 'el2020' => '0'),
            '21H114228N' => array('el2021' => '6.55555555555556', 'el2020' => '0'),
            '21H114229N' => array('el2021' => '7.22222222222222', 'el2020' => '0'),
            '21H114230N' => array('el2021' => '6.38888888888889', 'el2020' => '0'),
            '21H114231N' => array('el2021' => '7.11111111111111', 'el2020' => '0'),
            '21H114232N' => array('el2021' => '7.11111111111111', 'el2020' => '0'),
            '21H114238N' => array('el2021' => '6.27777777777778', 'el2020' => '0'),
            '21H114239N' => array('el2021' => '6.83333333333333', 'el2020' => '0'),
            '21H114240N' => array('el2021' => '7.11111111111111', 'el2020' => '0'),
            '21H114247N' => array('el2021' => '7', 'el2020' => '0'),
            '21H114252N' => array('el2021' => '6.44444444444444', 'el2020' => '0'),
            '21H114253N' => array('el2021' => '7.11111111111111', 'el2020' => '0'),
            '21H114273N' => array('el2021' => '6.72222222222222', 'el2020' => '0'),
            '21H114276N' => array('el2021' => '6.11111111111111', 'el2020' => '0'),
            '21H114302N' => array('el2021' => '6.83333333333333', 'el2020' => '0'),
            '21H114304N' => array('el2021' => '7.05555555555556', 'el2020' => '0'),
            '21H114315N' => array('el2021' => '6.88888888888889', 'el2020' => '0'),
            '21H114317N' => array('el2021' => '6.94444444444444', 'el2020' => '0'),
            '21H114319N' => array('el2021' => '6.77777777777778', 'el2020' => '0'),
            '21H114320N' => array('el2021' => '6.44444444444444', 'el2020' => '0'),
            '21H114321N' => array('el2021' => '6.88888888888889', 'el2020' => '0'),
            '21H114324N' => array('el2021' => '7.11111111111111', 'el2020' => '0'),
            '21H114325N' => array('el2021' => '6.94444444444444', 'el2020' => '0'),
            '21H114360N' => array('el2021' => '7.22222222222222', 'el2020' => '0'),
            '21H114364N' => array('el2021' => '7.11111111111111', 'el2020' => '0'),
            '21H114368N' => array('el2021' => '7.05555555555556', 'el2020' => '0'),
            '21H114373N' => array('el2021' => '6.88888888888889', 'el2020' => '0'),
            '21H114377N' => array('el2021' => '6.77777777777778', 'el2020' => '0'),
            '21H114385N' => array('el2021' => '6.33333333333333', 'el2020' => '0'),
            '21H114388N' => array('el2021' => '7.16666666666667', 'el2020' => '0'),
            '21H114389N' => array('el2021' => '6.33333333333333', 'el2020' => '0'),
            '21H114398N' => array('el2021' => '6.72222222222222', 'el2020' => '0'),
            '21H114399N' => array('el2021' => '6.55555555555556', 'el2020' => '0'),
            '21H114400N' => array('el2021' => '7', 'el2020' => '0'),
            '21H114402N' => array('el2021' => '6.88888888888889', 'el2020' => '0'),
            '21H114403N' => array('el2021' => '6.61111111111111', 'el2020' => '0'),
            '21H114404N' => array('el2021' => '6.72222222222222', 'el2020' => '0'),
            '21H114419N' => array('el2021' => '7.11111111111111', 'el2020' => '0'),
            '21H114423N' => array('el2021' => '6.88888888888889', 'el2020' => '0'),
            '21H114493N' => array('el2021' => '6.88888888888889', 'el2020' => '0'),
            '21H114497N' => array('el2021' => '7.33333333333333', 'el2020' => '0'),
            '21H114499N' => array('el2021' => '7.22222222222222', 'el2020' => '0'),
            '21H114506N' => array('el2021' => '6.83333333333333', 'el2020' => '0'),
            '21H114508N' => array('el2021' => '6.72222222222222', 'el2020' => '0'),
            '21H114509N' => array('el2021' => '7.05555555555556', 'el2020' => '0'),
            '21H114511N' => array('el2021' => '6.66666666666667', 'el2020' => '0'),
            '21H114520N' => array('el2021' => '7.33333333333333', 'el2020' => '0'),
            '21H114613N' => array('el2021' => '6.44444444444444', 'el2020' => '0'),
            '21H114615N' => array('el2021' => '7', 'el2020' => '0'),
            '21H114616N' => array('el2021' => '7.11111111111111', 'el2020' => '0'),
            '21H114617N' => array('el2021' => '6.61111111111111', 'el2020' => '0'),
            '21H114620N' => array('el2021' => '7', 'el2020' => '0'),
            '21H114625N' => array('el2021' => '6.5', 'el2020' => '0'),
            '21H114633N' => array('el2021' => '6.66666666666667', 'el2020' => '0'),
            '21H114634N' => array('el2021' => '5.88888888888889', 'el2020' => '0'),
            '21H114636N' => array('el2021' => '6.77777777777778', 'el2020' => '0'),
            '21H114637N' => array('el2021' => '6.88888888888889', 'el2020' => '0'),
            '21H114638N' => array('el2021' => '6.94444444444444', 'el2020' => '0'),
            '21H114639N' => array('el2021' => '6.83333333333333', 'el2020' => '0'),
            '21H114640N' => array('el2021' => '6.33333333333333', 'el2020' => '0'),
            '21H114641N' => array('el2021' => '6.88888888888889', 'el2020' => '0'),
            '21H114642N' => array('el2021' => '6.33333333333333', 'el2020' => '0'),
            '21H114644N' => array('el2021' => '6.83333333333333', 'el2020' => '0'),
            '21H114645N' => array('el2021' => '6.66666666666667', 'el2020' => '0'),
            '21H114646N' => array('el2021' => '6.66666666666667', 'el2020' => '0'),
            '21H114650N' => array('el2021' => '6.88888888888889', 'el2020' => '0'),
            '21H114651N' => array('el2021' => '6.72222222222222', 'el2020' => '0'),
            '21H114657N' => array('el2021' => '6.72222222222222', 'el2020' => '0'),
            '21H114721N' => array('el2021' => '6.88888888888889', 'el2020' => '0'),
            '21H114723N' => array('el2021' => '6.88888888888889', 'el2020' => '0'),
            '21H114725N' => array('el2021' => '6.55555555555556', 'el2020' => '0'),
            '21H114727N' => array('el2021' => '6.5', 'el2020' => '0'),
            '21H114730N' => array('el2021' => '6.16666666666667', 'el2020' => '0'),
            '21H114764N' => array('el2021' => '6.83333333333333', 'el2020' => '0'),
            '21H114766N' => array('el2021' => '6.77777777777778', 'el2020' => '0'),
            '21H114767N' => array('el2021' => '6.83333333333333', 'el2020' => '0'),
            '21H114775N' => array('el2021' => '6.94444444444444', 'el2020' => '0'),
            '21H114778N' => array('el2021' => '6.83333333333333', 'el2020' => '0'),
            '21H114785N' => array('el2021' => '6.72222222222222', 'el2020' => '0'),
            '21H114786N' => array('el2021' => '6.77777777777778', 'el2020' => '0'),
            '21H114787N' => array('el2021' => '5.55555555555556', 'el2020' => '0'),
            '21H114788N' => array('el2021' => '6.61111111111111', 'el2020' => '0'),
            '21H114789N' => array('el2021' => '6.05555555555556', 'el2020' => '0'),
            '21H114798N' => array('el2021' => '7', 'el2020' => '0'),
            '21H114862N' => array('el2021' => '6.5', 'el2020' => '0'),
            '21H114864N' => array('el2021' => '6.55555555555556', 'el2020' => '0'),
            '21H114867N' => array('el2021' => '6.44444444444444', 'el2020' => '0'),
            '21H114889N' => array('el2021' => '6.5', 'el2020' => '0'),
            '21H114921N' => array('el2021' => '5.83333333333333', 'el2020' => '0'),
            '21H114930N' => array('el2021' => '6.44444444444444', 'el2020' => '0'),
            '21H114939N' => array('el2021' => '6.33333333333333', 'el2020' => '0'),
            '21H114940N' => array('el2021' => '7.11111111111111', 'el2020' => '0'),
            '21H114958N' => array('el2021' => '5.83333333333333', 'el2020' => '0'),
            '21H115003N' => array('el2021' => '6.38888888888889', 'el2020' => '0'),
            '21H115006N' => array('el2021' => '5.94444444444444', 'el2020' => '0'),
            '21H115008N' => array('el2021' => '6.61111111111111', 'el2020' => '0'),
            '21H115058N' => array('el2021' => '6.66666666666667', 'el2020' => '0'),
            '21H115222N' => array('el2021' => '6.11111111111111', 'el2020' => '0'),
            '21H115225N' => array('el2021' => '5.61111111111111', 'el2020' => '0'),
            '21H115232N' => array('el2021' => '6.16666666666667', 'el2020' => '0'),
            '21H115236N' => array('el2021' => '6.5', 'el2020' => '0'),
            '21H115238N' => array('el2021' => '6.22222222222222', 'el2020' => '0'),
            '21H115239N' => array('el2021' => '5.55555555555556', 'el2020' => '0'),
            '21H115241N' => array('el2021' => '6.27777777777778', 'el2020' => '0'),
            '21H115246N' => array('el2021' => '6.66666666666667', 'el2020' => '0'),
            '21H115256N' => array('el2021' => '6.22222222222222', 'el2020' => '0'),
            '21H501781O' => array('el2021' => '6.88888888888889', 'el2020' => '0'),
            '21H501782O' => array('el2021' => '7', 'el2020' => '0'),
            '21H501792O' => array('el2021' => '6.94444444444444', 'el2020' => '0'),
            '21H501820O' => array('el2021' => '6.94444444444444', 'el2020' => '0'),
            '21H501823O' => array('el2021' => '6.88888888888889', 'el2020' => '0'),
            '21H501856O' => array('el2021' => '6.5', 'el2020' => '0'),
            '21H501872O' => array('el2021' => '6.77777777777778', 'el2020' => '0'),
            '21H501909O' => array('el2021' => '5.66666666666667', 'el2020' => '0'),
            '21H501914O' => array('el2021' => '6.33333333333333', 'el2020' => '0'),
            '21H501918O' => array('el2021' => '6.22222222222222', 'el2020' => '0'),
            '21H700742P' => array('el2021' => '7.05555555555556', 'el2020' => '0'),
            '21H700744P' => array('el2021' => '6.88888888888889', 'el2020' => '0'),
            '21H700747P' => array('el2021' => '6.83333333333333', 'el2020' => '0'),
            '21H700753P' => array('el2021' => '6.72222222222222', 'el2020' => '0'),
            '21H700754P' => array('el2021' => '6.83333333333333', 'el2020' => '0'),
            '21H700756P' => array('el2021' => '6', 'el2020' => '0'),
            '21J000660A' => array('el2021' => '5.11111111111111', 'el2020' => '0'),
            '21J000662A' => array('el2021' => '6', 'el2020' => '0'),
            '21J000664A' => array('el2021' => '4.88888888888889', 'el2020' => '0'),
            '21J065258K' => array('el2021' => '4.5', 'el2020' => '0'),
            '21J090040M' => array('el2021' => '5.61111111111111', 'el2020' => '0'),
            '21J090041M' => array('el2021' => '5.5', 'el2020' => '0'),
            '21J090042M' => array('el2021' => '5.77777777777778', 'el2020' => '0'),
            '21J115268N' => array('el2021' => '5.66666666666667', 'el2020' => '0'),
            '21J115292N' => array('el2021' => '5.72222222222222', 'el2020' => '0'),
            '21J115293N' => array('el2021' => '5.88888888888889', 'el2020' => '0'),
            '21J115294N' => array('el2021' => '5.72222222222222', 'el2020' => '0'),
            '21J115296N' => array('el2021' => '5.33333333333333', 'el2020' => '0'),
            '21J115297N' => array('el2021' => '5.88888888888889', 'el2020' => '0'),
            '21J115300N' => array('el2021' => '5.94444444444444', 'el2020' => '0'),
            '21J115304N' => array('el2021' => '5.94444444444444', 'el2020' => '0'),
            '21J115308N' => array('el2021' => '5.77777777777778', 'el2020' => '0'),
            '21J115310N' => array('el2021' => '5.66666666666667', 'el2020' => '0'),
            '21J115314N' => array('el2021' => '5.94444444444444', 'el2020' => '0'),
            '21J115315N' => array('el2021' => '5.77777777777778', 'el2020' => '0'),
            '21J115316N' => array('el2021' => '5.72222222222222', 'el2020' => '0'),
            '21J115317N' => array('el2021' => '5.94444444444444', 'el2020' => '0'),
            '21J115352N' => array('el2021' => '5.61111111111111', 'el2020' => '0'),
            '21J115354N' => array('el2021' => '5.44444444444444', 'el2020' => '0'),
            '21J115355N' => array('el2021' => '5.77777777777778', 'el2020' => '0'),
            '21J115358N' => array('el2021' => '5.27777777777778', 'el2020' => '0'),
            '21J115359N' => array('el2021' => '5.66666666666667', 'el2020' => '0'),
            '21J115360N' => array('el2021' => '5.72222222222222', 'el2020' => '0'),
            '21J115362N' => array('el2021' => '4.88888888888889', 'el2020' => '0'),
            '21J115363N' => array('el2021' => '5.38888888888889', 'el2020' => '0'),
            '21J115365N' => array('el2021' => '5.72222222222222', 'el2020' => '0'),
            '21J115368N' => array('el2021' => '5.55555555555556', 'el2020' => '0'),
            '21J115369N' => array('el2021' => '5.83333333333333', 'el2020' => '0'),
            '21J115370N' => array('el2021' => '5.5', 'el2020' => '0'),
            '21J115371N' => array('el2021' => '5.61111111111111', 'el2020' => '0'),
            '21J115372N' => array('el2021' => '5.55555555555556', 'el2020' => '0'),
            '21J115373N' => array('el2021' => '5.72222222222222', 'el2020' => '0'),
            '21J115374N' => array('el2021' => '5.83333333333333', 'el2020' => '0'),
            '21J115384N' => array('el2021' => '5.94444444444444', 'el2020' => '0'),
            '21J115385N' => array('el2021' => '5.77777777777778', 'el2020' => '0'),
            '21J115386N' => array('el2021' => '5.66666666666667', 'el2020' => '0'),
            '21J115389N' => array('el2021' => '5.5', 'el2020' => '0'),
            '21J115390N' => array('el2021' => '5.88888888888889', 'el2020' => '0'),
            '21J115391N' => array('el2021' => '5.94444444444444', 'el2020' => '0'),
            '21J115393N' => array('el2021' => '5.94444444444444', 'el2020' => '0'),
            '21J115394N' => array('el2021' => '5.83333333333333', 'el2020' => '0'),
            '21J115395N' => array('el2021' => '5.83333333333333', 'el2020' => '0'),
            '21J115397N' => array('el2021' => '5.33333333333333', 'el2020' => '0'),
            '21J115398N' => array('el2021' => '5.77777777777778', 'el2020' => '0'),
            '21J115399N' => array('el2021' => '5.55555555555556', 'el2020' => '0'),
            '21J115401N' => array('el2021' => '6', 'el2020' => '0'),
            '21J115402N' => array('el2021' => '5.77777777777778', 'el2020' => '0'),
            '21J115406N' => array('el2021' => '5.38888888888889', 'el2020' => '0'),
            '21J115408N' => array('el2021' => '5.5', 'el2020' => '0'),
            '21J115410N' => array('el2021' => '5.61111111111111', 'el2020' => '0'),
            '21J115443N' => array('el2021' => '5.38888888888889', 'el2020' => '0'),
            '21J115458N' => array('el2021' => '5.72222222222222', 'el2020' => '0'),
            '21J115460N' => array('el2021' => '5.77777777777778', 'el2020' => '0'),
            '21J115462N' => array('el2021' => '5.83333333333333', 'el2020' => '0'),
            '21J115463N' => array('el2021' => '5.83333333333333', 'el2020' => '0'),
            '21J115466N' => array('el2021' => '5.55555555555556', 'el2020' => '0'),
            '21J115490N' => array('el2021' => '5.77777777777778', 'el2020' => '0'),
            '21J115510N' => array('el2021' => '5.5', 'el2020' => '0'),
            '21J115536N' => array('el2021' => '5.61111111111111', 'el2020' => '0'),
            '21J115538N' => array('el2021' => '5.16666666666667', 'el2020' => '0'),
            '21J115540N' => array('el2021' => '5.38888888888889', 'el2020' => '0'),
            '21J115555N' => array('el2021' => '5.44444444444444', 'el2020' => '0'),
            '21J115557N' => array('el2021' => '5.38888888888889', 'el2020' => '0'),
            '21J115559N' => array('el2021' => '5.27777777777778', 'el2020' => '0'),
            '21J115560N' => array('el2021' => '5.22222222222222', 'el2020' => '0'),
            '21J115561N' => array('el2021' => '5.22222222222222', 'el2020' => '0'),
            '21J115563N' => array('el2021' => '4.83333333333333', 'el2020' => '0'),
            '21J115564N' => array('el2021' => '5.38888888888889', 'el2020' => '0'),
            '21J115565N' => array('el2021' => '5.5', 'el2020' => '0'),
            '21J115567N' => array('el2021' => '5.27777777777778', 'el2020' => '0'),
            '21J115569N' => array('el2021' => '5.22222222222222', 'el2020' => '0'),
            '21J115572N' => array('el2021' => '5.11111111111111', 'el2020' => '0'),
            '21J115580N' => array('el2021' => '5.5', 'el2020' => '0'),
            '21J115620N' => array('el2021' => '5.22222222222222', 'el2020' => '0'),
            '21J115621N' => array('el2021' => '5.27777777777778', 'el2020' => '0'),
            '21J115627N' => array('el2021' => '5.38888888888889', 'el2020' => '0'),
            '21J115628N' => array('el2021' => '5.38888888888889', 'el2020' => '0'),
            '21J115631N' => array('el2021' => '5', 'el2020' => '0'),
            '21J115672N' => array('el2021' => '5', 'el2020' => '0'),
            '21J115673N' => array('el2021' => '5.27777777777778', 'el2020' => '0'),
            '21J115674N' => array('el2021' => '5.27777777777778', 'el2020' => '0'),
            '21J115676N' => array('el2021' => '5.11111111111111', 'el2020' => '0'),
            '21J115680N' => array('el2021' => '5.27777777777778', 'el2020' => '0'),
            '21J115686N' => array('el2021' => '5.16666666666667', 'el2020' => '0'),
            '21J115735N' => array('el2021' => '5.16666666666667', 'el2020' => '0'),
            '21J115736N' => array('el2021' => '5.27777777777778', 'el2020' => '0'),
            '21J115763N' => array('el2021' => '5.11111111111111', 'el2020' => '0'),
            '21J115766N' => array('el2021' => '5.05555555555556', 'el2020' => '0'),
            '21J115769N' => array('el2021' => '4.83333333333333', 'el2020' => '0'),
            '21J115770N' => array('el2021' => '5.05555555555556', 'el2020' => '0'),
            '21J115805N' => array('el2021' => '4.83333333333333', 'el2020' => '0'),
            '21J115806N' => array('el2021' => '4.66666666666667', 'el2020' => '0'),
            '21J115808N' => array('el2021' => '4.66666666666667', 'el2020' => '0'),
            '21J115811N' => array('el2021' => '4.72222222222222', 'el2020' => '0'),
            '21J115812N' => array('el2021' => '4.88888888888889', 'el2020' => '0'),
            '21J115813N' => array('el2021' => '4.83333333333333', 'el2020' => '0'),
            '21J115815N' => array('el2021' => '4.61111111111111', 'el2020' => '0'),
            '21J115819N' => array('el2021' => '4.88888888888889', 'el2020' => '0'),
            '21J115820N' => array('el2021' => '4.27777777777778', 'el2020' => '0'),
            '21J115821N' => array('el2021' => '4.83333333333333', 'el2020' => '0'),
            '21J115823N' => array('el2021' => '4.5', 'el2020' => '0'),
            '21J115824N' => array('el2021' => '4.94444444444444', 'el2020' => '0'),
            '21J115827N' => array('el2021' => '5.05555555555556', 'el2020' => '0'),
            '21J115828N' => array('el2021' => '4.55555555555556', 'el2020' => '0'),
            '21J115830N' => array('el2021' => '5.11111111111111', 'el2020' => '0'),
            '21J501941O' => array('el2021' => '5.72222222222222', 'el2020' => '0'),
            '21J501942O' => array('el2021' => '5.72222222222222', 'el2020' => '0'),
            '21J501943O' => array('el2021' => '5.88888888888889', 'el2020' => '0'),
            '21J501944O' => array('el2021' => '5.88888888888889', 'el2020' => '0'),
            '21J501948O' => array('el2021' => '5.55555555555556', 'el2020' => '0'),
            '21J501949O' => array('el2021' => '5.77777777777778', 'el2020' => '0'),
            '21J501953O' => array('el2021' => '5.33333333333333', 'el2020' => '0'),
            '21J501954O' => array('el2021' => '5.66666666666667', 'el2020' => '0'),
            '21J501955O' => array('el2021' => '5.5', 'el2020' => '0'),
            '21J501957O' => array('el2021' => '5.55555555555556', 'el2020' => '0'),
            '21J501958O' => array('el2021' => '5.61111111111111', 'el2020' => '0'),
            '21J501963O' => array('el2021' => '5.5', 'el2020' => '0'),
            '21J501969O' => array('el2021' => '5', 'el2020' => '0'),
            '21J501970O' => array('el2021' => '5.33333333333333', 'el2020' => '0'),
            '21J501974O' => array('el2021' => '5.33333333333333', 'el2020' => '0'),
            '21J501977O' => array('el2021' => '4.94444444444444', 'el2020' => '0'),
            '21J501978O' => array('el2021' => '5.16666666666667', 'el2020' => '0'),
            '21J501979O' => array('el2021' => '5.27777777777778', 'el2020' => '0'),
            '21J501980O' => array('el2021' => '5.22222222222222', 'el2020' => '0'),
            '21J501988O' => array('el2021' => '4.77777777777778', 'el2020' => '0'),
            '21J501989O' => array('el2021' => '4.72222222222222', 'el2020' => '0'),
            '21J700766P' => array('el2021' => '5.61111111111111', 'el2020' => '0'),
            '21J700767P' => array('el2021' => '5.27777777777778', 'el2020' => '0'),
            '21J700769P' => array('el2021' => '5.94444444444444', 'el2020' => '0'),
            '21J700774P' => array('el2021' => '5.77777777777778', 'el2020' => '0'),
            '21J700777P' => array('el2021' => '5.38888888888889', 'el2020' => '0'),
            '21J700778P' => array('el2021' => '5.44444444444444', 'el2020' => '0'),
            '21J700780P' => array('el2021' => '5.11111111111111', 'el2020' => '0'),
            '21J700781P' => array('el2021' => '5.77777777777778', 'el2020' => '0'),
            '21J700786P' => array('el2021' => '5.22222222222222', 'el2020' => '0'),
            '21J700790P' => array('el2021' => '5.11111111111111', 'el2020' => '0'),
            '21K000674A' => array('el2021' => '3.83333333333333', 'el2020' => '0'),
            '21K027055E' => array('el2021' => '3.66666666666667', 'el2020' => '0'),
            '21K109112N' => array('el2021' => '16', 'el2020' => '0'),
            '21K115888N' => array('el2021' => '4.05555555555556', 'el2020' => '0'),
            '21K115892N' => array('el2021' => '4.27777777777778', 'el2020' => '0'),
            '21K115898N' => array('el2021' => '4.27777777777778', 'el2020' => '0'),
            '21K115899N' => array('el2021' => '4.44444444444444', 'el2020' => '0'),
            '21K115901N' => array('el2021' => '4.38888888888889', 'el2020' => '0'),
            '21K115903N' => array('el2021' => '4.5', 'el2020' => '0'),
            '21K115905N' => array('el2021' => '4.38888888888889', 'el2020' => '0'),
            '21K115906N' => array('el2021' => '4.5', 'el2020' => '0'),
            '21K115907N' => array('el2021' => '4.38888888888889', 'el2020' => '0'),
            '21K115908N' => array('el2021' => '4.5', 'el2020' => '0'),
            '21K115909N' => array('el2021' => '4.5', 'el2020' => '0'),
            '21K115912N' => array('el2021' => '4.5', 'el2020' => '0'),
            '21K115913N' => array('el2021' => '4.5', 'el2020' => '0'),
            '21K115918N' => array('el2021' => '4.5', 'el2020' => '0'),
            '21K115922N' => array('el2021' => '4.22222222222222', 'el2020' => '0'),
            '21K115925N' => array('el2021' => '4.44444444444444', 'el2020' => '0'),
            '21K115926N' => array('el2021' => '4.44444444444444', 'el2020' => '0'),
            '21K115928N' => array('el2021' => '4.05555555555556', 'el2020' => '0'),
            '21K115930N' => array('el2021' => '4.11111111111111', 'el2020' => '0'),
            '21K115938N' => array('el2021' => '4.22222222222222', 'el2020' => '0'),
            '21K115940N' => array('el2021' => '3.88888888888889', 'el2020' => '0'),
            '21K115942N' => array('el2021' => '4.16666666666667', 'el2020' => '0'),
            '21K115944N' => array('el2021' => '4.05555555555556', 'el2020' => '0'),
            '21K115945N' => array('el2021' => '4.22222222222222', 'el2020' => '0'),
            '21K115949N' => array('el2021' => '4.16666666666667', 'el2020' => '0'),
            '21K115953N' => array('el2021' => '4.38888888888889', 'el2020' => '0'),
            '21K115954N' => array('el2021' => '4.33333333333333', 'el2020' => '0'),
            '21K115955N' => array('el2021' => '4', 'el2020' => '0'),
            '21K115957N' => array('el2021' => '4.05555555555556', 'el2020' => '0'),
            '21K115958N' => array('el2021' => '3.94444444444444', 'el2020' => '0'),
            '21K115960N' => array('el2021' => '4.27777777777778', 'el2020' => '0'),
            '21K115975N' => array('el2021' => '4.38888888888889', 'el2020' => '0'),
            '21K115976N' => array('el2021' => '4.33333333333333', 'el2020' => '0'),
            '21K115978N' => array('el2021' => '4.33333333333333', 'el2020' => '0'),
            '21K115986N' => array('el2021' => '4.16666666666667', 'el2020' => '0'),
            '21K115988N' => array('el2021' => '4.05555555555556', 'el2020' => '0'),
            '21K115989N' => array('el2021' => '4.16666666666667', 'el2020' => '0'),
            '21K115990N' => array('el2021' => '4.05555555555556', 'el2020' => '0'),
            '21K115992N' => array('el2021' => '4.44444444444444', 'el2020' => '0'),
            '21K115993N' => array('el2021' => '4.44444444444444', 'el2020' => '0'),
            '21K115994N' => array('el2021' => '4.44444444444444', 'el2020' => '0'),
            '21K115995N' => array('el2021' => '4.44444444444444', 'el2020' => '0'),
            '21K115996N' => array('el2021' => '4.44444444444444', 'el2020' => '0'),
            '21K115997N' => array('el2021' => '4.11111111111111', 'el2020' => '0'),
            '21K116032N' => array('el2021' => '4.22222222222222', 'el2020' => '0'),
            '21K116033N' => array('el2021' => '4.22222222222222', 'el2020' => '0'),
            '21K116034N' => array('el2021' => '4.05555555555556', 'el2020' => '0'),
            '21K116035N' => array('el2021' => '4.11111111111111', 'el2020' => '0'),
            '21K116037N' => array('el2021' => '3.88888888888889', 'el2020' => '0'),
            '21K116038N' => array('el2021' => '3.44444444444444', 'el2020' => '0'),
            '21K116040N' => array('el2021' => '4.27777777777778', 'el2020' => '0'),
            '21K116042N' => array('el2021' => '4.44444444444444', 'el2020' => '0'),
            '21K116047N' => array('el2021' => '4.22222222222222', 'el2020' => '0'),
            '21K116058N' => array('el2021' => '4.27777777777778', 'el2020' => '0'),
            '21K116061N' => array('el2021' => '4.11111111111111', 'el2020' => '0'),
            '21K116063N' => array('el2021' => '4.16666666666667', 'el2020' => '0'),
            '21K116064N' => array('el2021' => '4.05555555555556', 'el2020' => '0'),
            '21K116065N' => array('el2021' => '4.27777777777778', 'el2020' => '0'),
            '21K116067N' => array('el2021' => '3.77777777777778', 'el2020' => '0'),
            '21K116069N' => array('el2021' => '3.83333333333333', 'el2020' => '0'),
            '21K116072N' => array('el2021' => '4.11111111111111', 'el2020' => '0'),
            '21K116096N' => array('el2021' => '4.05555555555556', 'el2020' => '0'),
            '21K116146N' => array('el2021' => '3.83333333333333', 'el2020' => '0'),
            '21K116148N' => array('el2021' => '3.88888888888889', 'el2020' => '0'),
            '21K116149N' => array('el2021' => '3.94444444444444', 'el2020' => '0'),
            '21K116150N' => array('el2021' => '3.94444444444444', 'el2020' => '0'),
            '21K116151N' => array('el2021' => '4.11111111111111', 'el2020' => '0'),
            '21K116152N' => array('el2021' => '4.11111111111111', 'el2020' => '0'),
            '21K116157N' => array('el2021' => '3.94444444444444', 'el2020' => '0'),
            '21K116163N' => array('el2021' => '4.16666666666667', 'el2020' => '0'),
            '21K116167N' => array('el2021' => '4', 'el2020' => '0'),
            '21K116168N' => array('el2021' => '4', 'el2020' => '0'),
            '21K116190N' => array('el2021' => '4.22222222222222', 'el2020' => '0'),
            '21K116191N' => array('el2021' => '4.33333333333333', 'el2020' => '0'),
            '21K116227N' => array('el2021' => '3.5', 'el2020' => '0'),
            '21K116233N' => array('el2021' => '3.61111111111111', 'el2020' => '0'),
            '21K116247N' => array('el2021' => '3.05555555555556', 'el2020' => '0'),
            '21K116248N' => array('el2021' => '3.77777777777778', 'el2020' => '0'),
            '21K116249N' => array('el2021' => '3.83333333333333', 'el2020' => '0'),
            '21K116251N' => array('el2021' => '3.55555555555556', 'el2020' => '0'),
            '21K116253N' => array('el2021' => '3.94444444444444', 'el2020' => '0'),
            '21K116254N' => array('el2021' => '3.66666666666667', 'el2020' => '0'),
            '21K116263N' => array('el2021' => '3.94444444444444', 'el2020' => '0'),
            '21K116264N' => array('el2021' => '3.94444444444444', 'el2020' => '0'),
            '21K116265N' => array('el2021' => '3.88888888888889', 'el2020' => '0'),
            '21K116266N' => array('el2021' => '3.94444444444444', 'el2020' => '0'),
            '21K116267N' => array('el2021' => '3.94444444444444', 'el2020' => '0'),
            '21K116273N' => array('el2021' => '3.5', 'el2020' => '0'),
            '21K116274N' => array('el2021' => '3.83333333333333', 'el2020' => '0'),
            '21K116277N' => array('el2021' => '3.72222222222222', 'el2020' => '0'),
            '21K116278N' => array('el2021' => '3.77777777777778', 'el2020' => '0'),
            '21K116279N' => array('el2021' => '3.72222222222222', 'el2020' => '0'),
            '21K116281N' => array('el2021' => '3.55555555555556', 'el2020' => '0'),
            '21K116288N' => array('el2021' => '3.77777777777778', 'el2020' => '0'),
            '21K116292N' => array('el2021' => '3.38888888888889', 'el2020' => '0'),
            '21K116293N' => array('el2021' => '3.77777777777778', 'el2020' => '0'),
            '21K116295N' => array('el2021' => '3.94444444444444', 'el2020' => '0'),
            '21K116296N' => array('el2021' => '3.77777777777778', 'el2020' => '0'),
            '21K116297N' => array('el2021' => '3.83333333333333', 'el2020' => '0'),
            '21K116299N' => array('el2021' => '3.66666666666667', 'el2020' => '0'),
            '21K116300N' => array('el2021' => '3.5', 'el2020' => '0'),
            '21K116301N' => array('el2021' => '3.66666666666667', 'el2020' => '0'),
            '21K116303N' => array('el2021' => '3.88888888888889', 'el2020' => '0'),
            '21K116304N' => array('el2021' => '3.44444444444444', 'el2020' => '0'),
            '21K116306N' => array('el2021' => '2.83333333333333', 'el2020' => '0'),
            '21K116311N' => array('el2021' => '3.33333333333333', 'el2020' => '0'),
            '21K116312N' => array('el2021' => '3.72222222222222', 'el2020' => '0'),
            '21K116313N' => array('el2021' => '3.72222222222222', 'el2020' => '0'),
            '21K116316N' => array('el2021' => '3.77777777777778', 'el2020' => '0'),
            '21K116319N' => array('el2021' => '3.61111111111111', 'el2020' => '0'),
            '21K116351N' => array('el2021' => '3.72222222222222', 'el2020' => '0'),
            '21K116352N' => array('el2021' => '3.61111111111111', 'el2020' => '0'),
            '21K116367N' => array('el2021' => '3.66666666666667', 'el2020' => '0'),
            '21K116368N' => array('el2021' => '3.44444444444444', 'el2020' => '0'),
            '21K116369N' => array('el2021' => '3.61111111111111', 'el2020' => '0'),
            '21K116370N' => array('el2021' => '3.5', 'el2020' => '0'),
            '21K116371N' => array('el2021' => '3.61111111111111', 'el2020' => '0'),
            '21K116372N' => array('el2021' => '3.44444444444444', 'el2020' => '0'),
            '21K116373N' => array('el2021' => '3.33333333333333', 'el2020' => '0'),
            '21K116374N' => array('el2021' => '3.61111111111111', 'el2020' => '0'),
            '21K116375N' => array('el2021' => '3.61111111111111', 'el2020' => '0'),
            '21K116377N' => array('el2021' => '3.61111111111111', 'el2020' => '0'),
            '21K116378N' => array('el2021' => '3.77777777777778', 'el2020' => '0'),
            '21K116411N' => array('el2021' => '3.66666666666667', 'el2020' => '0'),
            '21K116413N' => array('el2021' => '3.55555555555556', 'el2020' => '0'),
            '21K116421N' => array('el2021' => '3.22222222222222', 'el2020' => '0'),
            '21K116432N' => array('el2021' => '3.72222222222222', 'el2020' => '0'),
            '21K116443N' => array('el2021' => '3.55555555555556', 'el2020' => '0'),
            '21K116446N' => array('el2021' => '3.27777777777778', 'el2020' => '0'),
            '21K116447N' => array('el2021' => '3.16666666666667', 'el2020' => '0'),
            '21K501991O' => array('el2021' => '4.27777777777778', 'el2020' => '0'),
            '21K501993O' => array('el2021' => '4.44444444444444', 'el2020' => '0'),
            '21K501994O' => array('el2021' => '4.5', 'el2020' => '0'),
            '21K501995O' => array('el2021' => '4', 'el2020' => '0'),
            '21K501996O' => array('el2021' => '4.33333333333333', 'el2020' => '0'),
            '21K501998O' => array('el2021' => '4.27777777777778', 'el2020' => '0'),
            '21K501999O' => array('el2021' => '4.44444444444444', 'el2020' => '0'),
            '21K502001O' => array('el2021' => '4.22222222222222', 'el2020' => '0'),
            '21K502002O' => array('el2021' => '4', 'el2020' => '0'),
            '21K502003O' => array('el2021' => '4.27777777777778', 'el2020' => '0'),
            '21K502019O' => array('el2021' => '3.88888888888889', 'el2020' => '0'),
            '21K502025O' => array('el2021' => '4.05555555555556', 'el2020' => '0'),
            '21K502027O' => array('el2021' => '4.11111111111111', 'el2020' => '0'),
            '21K502041O' => array('el2021' => '3.94444444444444', 'el2020' => '0'),
            '21K502042O' => array('el2021' => '3.77777777777778', 'el2020' => '0'),
            '21K700793P' => array('el2021' => '4.05555555555556', 'el2020' => '0'),
            '21K700796P' => array('el2021' => '3.94444444444444', 'el2020' => '0'),
            '21K700797P' => array('el2021' => '3.94444444444444', 'el2020' => '0'),
            '21K700798P' => array('el2021' => '3.94444444444444', 'el2020' => '0'),
            '21K700803P' => array('el2021' => '4.33333333333333', 'el2020' => '0'),
            '21K700804P' => array('el2021' => '4.22222222222222', 'el2020' => '0'),
            '21K700806P' => array('el2021' => '4.11111111111111', 'el2020' => '0'),
            '21K700808P' => array('el2021' => '3.88888888888889', 'el2020' => '0'),
            '21K700809P' => array('el2021' => '4.33333333333333', 'el2020' => '0'),
            '21K700810P' => array('el2021' => '3.88888888888889', 'el2020' => '0'),
            '21K700813P' => array('el2021' => '3.5', 'el2020' => '0'),
            '21L000678A' => array('el2021' => '2.38888888888889', 'el2020' => '0'),
            '21L027056E' => array('el2021' => '2.83333333333333', 'el2020' => '0'),
            '21L065269K' => array('el2021' => '2.16666666666667', 'el2020' => '0'),
            '21L075189L' => array('el2021' => '2.88888888888889', 'el2020' => '0'),
            '21L075195L' => array('el2021' => '2', 'el2020' => '0'),
            '21L090048M' => array('el2021' => '2.77777777777778', 'el2020' => '0'),
            '21L090049M' => array('el2021' => '2.77777777777778', 'el2020' => '0'),
            '21L109107N' => array('el2021' => '15.6111111111111', 'el2020' => '0'),
            '21L116489N' => array('el2021' => '2.83333333333333', 'el2020' => '0'),
            '21L116499N' => array('el2021' => '2.22222222222222', 'el2020' => '0'),
            '21L116502N' => array('el2021' => '2.77777777777778', 'el2020' => '0'),
            '21L116506N' => array('el2021' => '2.72222222222222', 'el2020' => '0'),
            '21L116507N' => array('el2021' => '2.77777777777778', 'el2020' => '0'),
            '21L116509N' => array('el2021' => '2.77777777777778', 'el2020' => '0'),
            '21L116510N' => array('el2021' => '2.94444444444444', 'el2020' => '0'),
            '21L116511N' => array('el2021' => '2.94444444444444', 'el2020' => '0'),
            '21L116512N' => array('el2021' => '2.94444444444444', 'el2020' => '0'),
            '21L116513N' => array('el2021' => '2.94444444444444', 'el2020' => '0'),
            '21L116515N' => array('el2021' => '2.94444444444444', 'el2020' => '0'),
            '21L116516N' => array('el2021' => '2.66666666666667', 'el2020' => '0'),
            '21L116517N' => array('el2021' => '2.94444444444444', 'el2020' => '0'),
            '21L116518N' => array('el2021' => '2.94444444444444', 'el2020' => '0'),
            '21L116519N' => array('el2021' => '2.94444444444444', 'el2020' => '0'),
            '21L116521N' => array('el2021' => '2.88888888888889', 'el2020' => '0'),
            '21L116522N' => array('el2021' => '2.38888888888889', 'el2020' => '0'),
            '21L116523N' => array('el2021' => '2.94444444444444', 'el2020' => '0'),
            '21L116524N' => array('el2021' => '2.88888888888889', 'el2020' => '0'),
            '21L116525N' => array('el2021' => '2.77777777777778', 'el2020' => '0'),
            '21L116526N' => array('el2021' => '2.94444444444444', 'el2020' => '0'),
            '21L116528N' => array('el2021' => '2.94444444444444', 'el2020' => '0'),
            '21L116531N' => array('el2021' => '2.72222222222222', 'el2020' => '0'),
            '21L116532N' => array('el2021' => '2.72222222222222', 'el2020' => '0'),
            '21L116534N' => array('el2021' => '2.88888888888889', 'el2020' => '0'),
            '21L116535N' => array('el2021' => '2.88888888888889', 'el2020' => '0'),
            '21L116536N' => array('el2021' => '2.77777777777778', 'el2020' => '0'),
            '21L116537N' => array('el2021' => '2.83333333333333', 'el2020' => '0'),
            '21L116538N' => array('el2021' => '2.72222222222222', 'el2020' => '0'),
            '21L116539N' => array('el2021' => '2.88888888888889', 'el2020' => '0'),
            '21L116540N' => array('el2021' => '2.88888888888889', 'el2020' => '0'),
            '21L116541N' => array('el2021' => '2.72222222222222', 'el2020' => '0'),
            '21L116542N' => array('el2021' => '2.88888888888889', 'el2020' => '0'),
            '21L116543N' => array('el2021' => '2.72222222222222', 'el2020' => '0'),
            '21L116545N' => array('el2021' => '2.88888888888889', 'el2020' => '0'),
            '21L116552N' => array('el2021' => '2.88888888888889', 'el2020' => '0'),
            '21L116553N' => array('el2021' => '2.66666666666667', 'el2020' => '0'),
            '21L116556N' => array('el2021' => '2.94444444444444', 'el2020' => '0'),
            '21L116560N' => array('el2021' => '2.94444444444444', 'el2020' => '0'),
            '21L116561N' => array('el2021' => '2.83333333333333', 'el2020' => '0'),
            '21L116572N' => array('el2021' => '2.83333333333333', 'el2020' => '0'),
            '21L116573N' => array('el2021' => '2.83333333333333', 'el2020' => '0'),
            '21L116575N' => array('el2021' => '2.55555555555556', 'el2020' => '0'),
            '21L116576N' => array('el2021' => '2.72222222222222', 'el2020' => '0'),
            '21L116577N' => array('el2021' => '2.61111111111111', 'el2020' => '0'),
            '21L116578N' => array('el2021' => '2.61111111111111', 'el2020' => '0'),
            '21L116580N' => array('el2021' => '2.72222222222222', 'el2020' => '0'),
            '21L116581N' => array('el2021' => '2.77777777777778', 'el2020' => '0'),
            '21L116582N' => array('el2021' => '2.77777777777778', 'el2020' => '0'),
            '21L116583N' => array('el2021' => '2.61111111111111', 'el2020' => '0'),
            '21L116584N' => array('el2021' => '2.72222222222222', 'el2020' => '0'),
            '21L116585N' => array('el2021' => '2.72222222222222', 'el2020' => '0'),
            '21L116586N' => array('el2021' => '2.77777777777778', 'el2020' => '0'),
            '21L116612N' => array('el2021' => '2.72222222222222', 'el2020' => '0'),
            '21L116616N' => array('el2021' => '2.88888888888889', 'el2020' => '0'),
            '21L116629N' => array('el2021' => '2.94444444444444', 'el2020' => '0'),
            '21L116631N' => array('el2021' => '2.33333333333333', 'el2020' => '0'),
            '21L116632N' => array('el2021' => '2.61111111111111', 'el2020' => '0'),
            '21L116663N' => array('el2021' => '2.55555555555556', 'el2020' => '0'),
            '21L116682N' => array('el2021' => '2.88888888888889', 'el2020' => '0'),
            '21L116683N' => array('el2021' => '2.83333333333333', 'el2020' => '0'),
            '21L116691N' => array('el2021' => '2.66666666666667', 'el2020' => '0'),
            '21L116692N' => array('el2021' => '2.66666666666667', 'el2020' => '0'),
            '21L116712N' => array('el2021' => '2.61111111111111', 'el2020' => '0'),
            '21L116713N' => array('el2021' => '2.44444444444444', 'el2020' => '0'),
            '21L116715N' => array('el2021' => '2.61111111111111', 'el2020' => '0'),
            '21L116717N' => array('el2021' => '2.61111111111111', 'el2020' => '0'),
            '21L116719N' => array('el2021' => '2.66666666666667', 'el2020' => '0'),
            '21L116721N' => array('el2021' => '2.44444444444444', 'el2020' => '0'),
            '21L116722N' => array('el2021' => '2.61111111111111', 'el2020' => '0'),
            '21L116723N' => array('el2021' => '2.66666666666667', 'el2020' => '0'),
            '21L116724N' => array('el2021' => '2.66666666666667', 'el2020' => '0'),
            '21L116725N' => array('el2021' => '2.44444444444444', 'el2020' => '0'),
            '21L116729N' => array('el2021' => '2.66666666666667', 'el2020' => '0'),
            '21L116739N' => array('el2021' => '2.83333333333333', 'el2020' => '0'),
            '21L116740N' => array('el2021' => '2.88888888888889', 'el2020' => '0'),
            '21L116763N' => array('el2021' => '2.88888888888889', 'el2020' => '0'),
            '21L116765N' => array('el2021' => '2.88888888888889', 'el2020' => '0'),
            '21L116787N' => array('el2021' => '2.55555555555556', 'el2020' => '0'),
            '21L116788N' => array('el2021' => '2.5', 'el2020' => '0'),
            '21L116810N' => array('el2021' => '2.55555555555556', 'el2020' => '0'),
            '21L116811N' => array('el2021' => '2.44444444444444', 'el2020' => '0'),
            '21L116813N' => array('el2021' => '2.38888888888889', 'el2020' => '0'),
            '21L116814N' => array('el2021' => '2.05555555555556', 'el2020' => '0'),
            '21L116836N' => array('el2021' => '2.83333333333333', 'el2020' => '0'),
            '21L116839N' => array('el2021' => '2.22222222222222', 'el2020' => '0'),
            '21L116840N' => array('el2021' => '2.5', 'el2020' => '0'),
            '21L116842N' => array('el2021' => '2.38888888888889', 'el2020' => '0'),
            '21L116845N' => array('el2021' => '2.5', 'el2020' => '0'),
            '21L116898N' => array('el2021' => '2.05555555555556', 'el2020' => '0'),
            '21L116901N' => array('el2021' => '2.27777777777778', 'el2020' => '0'),
            '21L116902N' => array('el2021' => '2.27777777777778', 'el2020' => '0'),
            '21L116903N' => array('el2021' => '2.33333333333333', 'el2020' => '0'),
            '21L116907N' => array('el2021' => '2.33333333333333', 'el2020' => '0'),
            '21L116909N' => array('el2021' => '2.33333333333333', 'el2020' => '0'),
            '21L116930N' => array('el2021' => '2.22222222222222', 'el2020' => '0'),
            '21L116972N' => array('el2021' => '2.27777777777778', 'el2020' => '0'),
            '21L116973N' => array('el2021' => '1.94444444444444', 'el2020' => '0'),
            '21L116978N' => array('el2021' => '2.05555555555556', 'el2020' => '0'),
            '21L116980N' => array('el2021' => '2.05555555555556', 'el2020' => '0'),
            '21L116982N' => array('el2021' => '2.11111111111111', 'el2020' => '0'),
            '21L116984N' => array('el2021' => '2.16666666666667', 'el2020' => '0'),
            '21L116985N' => array('el2021' => '2.55555555555556', 'el2020' => '0'),
            '21L117025N' => array('el2021' => '2.05555555555556', 'el2020' => '0'),
            '21L117027N' => array('el2021' => '2.05555555555556', 'el2020' => '0'),
            '21L117028N' => array('el2021' => '2.11111111111111', 'el2020' => '0'),
            '21L117029N' => array('el2021' => '1.94444444444444', 'el2020' => '0'),
            '21L117030N' => array('el2021' => '2.11111111111111', 'el2020' => '0'),
            '21L117032N' => array('el2021' => '2.05555555555556', 'el2020' => '0'),
            '21L117034N' => array('el2021' => '2.05555555555556', 'el2020' => '0'),
            '21L117035N' => array('el2021' => '2.11111111111111', 'el2020' => '0'),
            '21L117038N' => array('el2021' => '2', 'el2020' => '0'),
            '21L117043N' => array('el2021' => '2.05555555555556', 'el2020' => '0'),
            '21L117046N' => array('el2021' => '2', 'el2020' => '0'),
            '21L117047N' => array('el2021' => '2', 'el2020' => '0'),
            '21L117056N' => array('el2021' => '2.27777777777778', 'el2020' => '0'),
            '21L117057N' => array('el2021' => '2', 'el2020' => '0'),
            '21L117059N' => array('el2021' => '1.83333333333333', 'el2020' => '0'),
            '21L117121N' => array('el2021' => '1.94444444444444', 'el2020' => '0'),
            '21L117122N' => array('el2021' => '1.72222222222222', 'el2020' => '0'),
            '21L117123N' => array('el2021' => '2.22222222222222', 'el2020' => '0'),
            '21L117124N' => array('el2021' => '1.72222222222222', 'el2020' => '0'),
            '21L502058O' => array('el2021' => '2.77777777777778', 'el2020' => '0'),
            '21L502059O' => array('el2021' => '2.77777777777778', 'el2020' => '0'),
            '21L502061O' => array('el2021' => '2.38888888888889', 'el2020' => '0'),
            '21L502062O' => array('el2021' => '2.88888888888889', 'el2020' => '0'),
            '21L502066O' => array('el2021' => '2.72222222222222', 'el2020' => '0'),
            '21L502075O' => array('el2021' => '2.55555555555556', 'el2020' => '0'),
            '21L502076O' => array('el2021' => '2.5', 'el2020' => '0'),
            '21L502077O' => array('el2021' => '2.61111111111111', 'el2020' => '0'),
            '21L502090O' => array('el2021' => '2.44444444444444', 'el2020' => '0'),
            '21L502096O' => array('el2021' => '2.38888888888889', 'el2020' => '0'),
            '21L502097O' => array('el2021' => '2.66666666666667', 'el2020' => '0'),
            '21L502104O' => array('el2021' => '2.33333333333333', 'el2020' => '0'),
            '21L502105O' => array('el2021' => '2.33333333333333', 'el2020' => '0'),
            '21L502116O' => array('el2021' => '2.5', 'el2020' => '0'),
            '21L502117O' => array('el2021' => '2.44444444444444', 'el2020' => '0'),
            '21L700817P' => array('el2021' => '2.66666666666667', 'el2020' => '0'),
            '21L700819P' => array('el2021' => '2.66666666666667', 'el2020' => '0'),
            '21L700820P' => array('el2021' => '2.61111111111111', 'el2020' => '0'),
            '21L700821P' => array('el2021' => '2.5', 'el2020' => '0'),
            '21L700825P' => array('el2021' => '2.38888888888889', 'el2020' => '0'),
            '21L700827P' => array('el2021' => '2.33333333333333', 'el2020' => '0'),
            '21L700830P' => array('el2021' => '2.05555555555556', 'el2020' => '0'),
            '21M000684A' => array('el2021' => '1.38888888888889', 'el2020' => '0'),
            '21M000686A' => array('el2021' => '0.333333333333333', 'el2020' => '0'),
            '21M075197L' => array('el2021' => '1.5', 'el2020' => '0'),
            '21M075198L' => array('el2021' => '1.27777777777778', 'el2020' => '0'),
            '21M075199L' => array('el2021' => '1.11111111111111', 'el2020' => '0'),
            '21M090052M' => array('el2021' => '1.5', 'el2020' => '0'),
            '21M090053M' => array('el2021' => '1.5', 'el2020' => '0'),
            '21M090054M' => array('el2021' => '1.38888888888889', 'el2020' => '0'),
            '21M117170N' => array('el2021' => '1.55555555555556', 'el2020' => '0'),
            '21M117172N' => array('el2021' => '1.55555555555556', 'el2020' => '0'),
            '21M117173N' => array('el2021' => '1.55555555555556', 'el2020' => '0'),
            '21M117174N' => array('el2021' => '1.55555555555556', 'el2020' => '0'),
            '21M117175N' => array('el2021' => '1.5', 'el2020' => '0'),
            '21M117176N' => array('el2021' => '1.5', 'el2020' => '0'),
            '21M117177N' => array('el2021' => '1.5', 'el2020' => '0'),
            '21M117178N' => array('el2021' => '1.5', 'el2020' => '0'),
            '21M117179N' => array('el2021' => '1.5', 'el2020' => '0'),
            '21M117184N' => array('el2021' => '1.5', 'el2020' => '0'),
            '21M117185N' => array('el2021' => '1.5', 'el2020' => '0'),
            '21M117187N' => array('el2021' => '1.33333333333333', 'el2020' => '0'),
            '21M117188N' => array('el2021' => '1.55555555555556', 'el2020' => '0'),
            '21M117190N' => array('el2021' => '1.44444444444444', 'el2020' => '0'),
            '21M117191N' => array('el2021' => '1.44444444444444', 'el2020' => '0'),
            '21M117192N' => array('el2021' => '1.44444444444444', 'el2020' => '0'),
            '21M117193N' => array('el2021' => '1.38888888888889', 'el2020' => '0'),
            '21M117217N' => array('el2021' => '1.5', 'el2020' => '0'),
            '21M117218N' => array('el2021' => '1.44444444444444', 'el2020' => '0'),
            '21M117219N' => array('el2021' => '1.33333333333333', 'el2020' => '0'),
            '21M117234N' => array('el2021' => '1.44444444444444', 'el2020' => '0'),
            '21M117236N' => array('el2021' => '1.33333333333333', 'el2020' => '0'),
            '21M117238N' => array('el2021' => '1.22222222222222', 'el2020' => '0'),
            '21M117240N' => array('el2021' => '1.38888888888889', 'el2020' => '0'),
            '21M117243N' => array('el2021' => '1.38888888888889', 'el2020' => '0'),
            '21M117246N' => array('el2021' => '1.38888888888889', 'el2020' => '0'),
            '21M117247N' => array('el2021' => '1.38888888888889', 'el2020' => '0'),
            '21M117250N' => array('el2021' => '1.38888888888889', 'el2020' => '0'),
            '21M117252N' => array('el2021' => '1.27777777777778', 'el2020' => '0'),
            '21M117254N' => array('el2021' => '1.11111111111111', 'el2020' => '0'),
            '21M117255N' => array('el2021' => '1.22222222222222', 'el2020' => '0'),
            '21M117257N' => array('el2021' => '1.22222222222222', 'el2020' => '0'),
            '21M117260N' => array('el2021' => '1.27777777777778', 'el2020' => '0'),
            '21M117261N' => array('el2021' => '1.33333333333333', 'el2020' => '0'),
            '21M117262N' => array('el2021' => '1.38888888888889', 'el2020' => '0'),
            '21M117277N' => array('el2021' => '1.11111111111111', 'el2020' => '0'),
            '21M117278N' => array('el2021' => '1.22222222222222', 'el2020' => '0'),
            '21M117279N' => array('el2021' => '1.22222222222222', 'el2020' => '0'),
            '21M117280N' => array('el2021' => '1.22222222222222', 'el2020' => '0'),
            '21M117281N' => array('el2021' => '1.38888888888889', 'el2020' => '0'),
            '21M117282N' => array('el2021' => '1.5', 'el2020' => '0'),
            '21M117286N' => array('el2021' => '1.22222222222222', 'el2020' => '0'),
            '21M117343N' => array('el2021' => '1.11111111111111', 'el2020' => '0'),
            '21M117347N' => array('el2021' => '1.11111111111111', 'el2020' => '0'),
            '21M117348N' => array('el2021' => '1.11111111111111', 'el2020' => '0'),
            '21M117349N' => array('el2021' => '1.16666666666667', 'el2020' => '0'),
            '21M117350N' => array('el2021' => '1.11111111111111', 'el2020' => '0'),
            '21M117393N' => array('el2021' => '0.888888888888889', 'el2020' => '0'),
            '21M117395N' => array('el2021' => '1', 'el2020' => '0'),
            '21M117396N' => array('el2021' => '1', 'el2020' => '0'),
            '21M117397N' => array('el2021' => '0.944444444444444', 'el2020' => '0'),
            '21M117400N' => array('el2021' => '1.11111111111111', 'el2020' => '0'),
            '21M117401N' => array('el2021' => '1.38888888888889', 'el2020' => '0'),
            '21M117415N' => array('el2021' => '0.944444444444444', 'el2020' => '0'),
            '21M117416N' => array('el2021' => '1.11111111111111', 'el2020' => '0'),
            '21M117417N' => array('el2021' => '1.16666666666667', 'el2020' => '0'),
            '21M117418N' => array('el2021' => '1.16666666666667', 'el2020' => '0'),
            '21M117419N' => array('el2021' => '1.11111111111111', 'el2020' => '0'),
            '21M117420N' => array('el2021' => '0.888888888888889', 'el2020' => '0'),
            '21M117421N' => array('el2021' => '1', 'el2020' => '0'),
            '21M117438N' => array('el2021' => '1.16666666666667', 'el2020' => '0'),
            '21M117444N' => array('el2021' => '1', 'el2020' => '0'),
            '21M117446N' => array('el2021' => '1', 'el2020' => '0'),
            '21M117447N' => array('el2021' => '1', 'el2020' => '0'),
            '21M117450N' => array('el2021' => '1', 'el2020' => '0'),
            '21M117480N' => array('el2021' => '1.05555555555556', 'el2020' => '0'),
            '21M117493N' => array('el2021' => '0.333333333333333', 'el2020' => '0'),
            '21M117495N' => array('el2021' => '0.5', 'el2020' => '0'),
            '21M117499N' => array('el2021' => '0.611111111111111', 'el2020' => '0'),
            '21M502142O' => array('el2021' => '1.44444444444444', 'el2020' => '0'),
            '21M502143O' => array('el2021' => '1.33333333333333', 'el2020' => '0'),
            '21M502147O' => array('el2021' => '1.33333333333333', 'el2020' => '0'),
            '21M502148O' => array('el2021' => '1.27777777777778', 'el2020' => '0'),
            '21M502150O' => array('el2021' => '1.27777777777778', 'el2020' => '0'),
            '21M502161O' => array('el2021' => '1', 'el2020' => '0'),
            '21M700831P' => array('el2021' => '1.38888888888889', 'el2020' => '0'),
            '21M700832P' => array('el2021' => '1.38888888888889', 'el2020' => '0'),
            '88A501644O' => array('el2021' => '9.83333333333333', 'el2020' => '0'),
            '88F100364N' => array('el2021' => '16.8888888888889', 'el2020' => '0'),
            '88L114018N' => array('el2021' => '7.05555555555556', 'el2020' => '0'),
            '89E100353N' => array('el2021' => '14.9444444444444', 'el2020' => '0'),
            '89H101307N' => array('el2021' => '16.7777777777778', 'el2020' => '0'),
            '89K101862N' => array('el2021' => '16.8333333333333', 'el2020' => '0'),
            '89L101861N' => array('el2021' => '16.3333333333333', 'el2020' => '0'),
            '89L700029P' => array('el2021' => '15.9444444444444', 'el2020' => '0'),
            '89M100566N' => array('el2021' => '16.6111111111111', 'el2020' => '15.6522222222222'),
            '89M101866N' => array('el2021' => '16.7777777777778', 'el2020' => '0'),
            '90A100367N' => array('el2021' => '16.6666666666667', 'el2020' => '0'),
            '90B100354N' => array('el2021' => '1.44444444444444', 'el2020' => '0'),
            '90F000233A' => array('el2021' => '16.1666666666667', 'el2020' => '0'),
            '90L100356N' => array('el2021' => '15.4444444444444', 'el2020' => '0'),
            '90L500160O' => array('el2021' => '16.8333333333333', 'el2020' => '0'),
            '91F101871N' => array('el2021' => '16.3888888888889', 'el2020' => '0'),
            '91G100047N' => array('el2021' => '16.3333333333333', 'el2020' => '0'),
            '91H100545N' => array('el2021' => '16.7777777777778', 'el2020' => '15.7477777777778'),
            '92A010001B' => array('el2021' => '16.3333333333333', 'el2020' => '0'),
            '92D100357N' => array('el2021' => '16.7222222222222', 'el2020' => '0'),
            '92D100361N' => array('el2021' => '16.5555555555556', 'el2020' => '0'),
            '92E065012K' => array('el2021' => '16.6666666666667', 'el2020' => '0'),
            '92E075035L' => array('el2021' => '16.8888888888889', 'el2020' => '0'),
            '92G100049N' => array('el2021' => '16.5', 'el2020' => '0'),
            '92H101947N' => array('el2021' => '16.6111111111111', 'el2020' => '0'),
            '92L500171O' => array('el2021' => '16.2777777777778', 'el2020' => '0'),
            '93A027031E' => array('el2021' => '15.9444444444444', 'el2020' => '0'),
            '93C100563N' => array('el2021' => '16.8333333333333', 'el2020' => '15.7027777777778'),
            '93F101312N' => array('el2021' => '16.8333333333333', 'el2020' => '15.325'),
            '93F101865N' => array('el2021' => '16.9444444444444', 'el2020' => '0'),
            '93G500159O' => array('el2021' => '16.1111111111111', 'el2020' => '0'),
            '94C500151O' => array('el2021' => '15.8333333333333', 'el2020' => '0'),
            '94F101708N' => array('el2021' => '16.9444444444444', 'el2020' => '15.685'),
            '94G500185O' => array('el2021' => '16.5555555555556', 'el2020' => '0'),
            '94H065002K' => array('el2021' => '16.3888888888889', 'el2020' => '0'),
            '95G100193N' => array('el2021' => '16.8333333333333', 'el2020' => '15.7044444444444'),
            '95L101556N' => array('el2021' => '16.1666666666667', 'el2020' => '15.4466666666667'),
            '96A100002N' => array('el2021' => '16', 'el2020' => '0'),
            '96E065001K' => array('el2021' => '16.5', 'el2020' => '0'),
            '96E100030N' => array('el2021' => '16.5555555555556', 'el2020' => '0'),
            '96E100163N' => array('el2021' => '16.1666666666667', 'el2020' => '15.3911111111111'),
            '96E100530N' => array('el2021' => '16.1111111111111', 'el2020' => '14.7444444444444'),
            '96E101245N' => array('el2021' => '16.6666666666667', 'el2020' => '15.7222222222222'),
            '96E500154O' => array('el2021' => '15.9444444444444', 'el2020' => '0'),
            '96E700032P' => array('el2021' => '16.2777777777778', 'el2020' => '0'),
            '96F010023B' => array('el2021' => '1.44444444444444', 'el2020' => '0'),
            '96F100309N' => array('el2021' => '16.7222222222222', 'el2020' => '15.5127777777778'),
            '96G027033E' => array('el2021' => '15.9444444444444', 'el2020' => '0'),
            '96G100004N' => array('el2021' => '16.0555555555556', 'el2020' => '0'),
            '96G101625N' => array('el2021' => '16.8888888888889', 'el2020' => '15.5988888888889'),
            '96H100345N' => array('el2021' => '16.0555555555556', 'el2020' => '0'),
            '96H101046N' => array('el2021' => '16.3888888888889', 'el2020' => '15.195'),
            '96K101310N' => array('el2021' => '16.9444444444444', 'el2020' => '15.7094444444444'),
            '96L101560N' => array('el2021' => '16.5', 'el2020' => '15.6166666666667'),
            '97B100042N' => array('el2021' => '16.6111111111111', 'el2020' => '0'),
            '97D101053N' => array('el2021' => '16.6111111111111', 'el2020' => '15.6372222222222'),
            '97E000136A' => array('el2021' => '15.6111111111111', 'el2020' => '0'),
            '97E100463N' => array('el2021' => '15.7222222222222', 'el2020' => '15.6722222222222'),
            '97G020005C' => array('el2021' => '16', 'el2020' => '0'),
            '97G065014K' => array('el2021' => '16.0555555555556', 'el2020' => '0'),
            '97H101306N' => array('el2021' => '16.3888888888889', 'el2020' => '15.3077777777778'),
            '97H101321N' => array('el2021' => '16.2222222222222', 'el2020' => '0'),
            '97K000142A' => array('el2021' => '16.5555555555556', 'el2020' => '0'),
            '97K027024E' => array('el2021' => '16', 'el2020' => '0'),
            '97K090007M' => array('el2021' => '16.3333333333333', 'el2020' => '0'),
            '97K500167O' => array('el2021' => '16.3888888888889', 'el2020' => '0'),
            '97L100037N' => array('el2021' => '16.6111111111111', 'el2020' => '0'),
            '97M027028E' => array('el2021' => '15.5', 'el2020' => '0'),
            '98A112845N' => array('el2021' => '9.38888888888889', 'el2020' => '0'),
            '98B000015A' => array('el2021' => '15.2222222222222', 'el2020' => '0'),
            '98B027008E' => array('el2021' => '16.0555555555556', 'el2020' => '0'),
            '98B065008K' => array('el2021' => '16.2777777777778', 'el2020' => '0'),
            '98B100020N' => array('el2021' => '16.6111111111111', 'el2020' => '0'),
            '98B101327N' => array('el2021' => '15.5', 'el2020' => '0'),
            '98C100372N' => array('el2021' => '16.6111111111111', 'el2020' => '0'),
            '98D101561N' => array('el2021' => '16.7777777777778', 'el2020' => '14.625'),
            '98D500245O' => array('el2021' => '16.1666666666667', 'el2020' => '0'),
            '98E100167N' => array('el2021' => '16.4444444444444', 'el2020' => '15.1822222222222'),
            '98G065010K' => array('el2021' => '16.7777777777778', 'el2020' => '0'),
            '98G100590N' => array('el2021' => '16.8333333333333', 'el2020' => '15.5294444444444'),
            '98G101323N' => array('el2021' => '16.7222222222222', 'el2020' => '0'),
            '98G101924N' => array('el2021' => '16.7777777777778', 'el2020' => '0'),
            '98H700019P' => array('el2021' => '15.9444444444444', 'el2020' => '0'),
            '98J000081A' => array('el2021' => '16.6111111111111', 'el2020' => '0'),
            '98J100594N' => array('el2021' => '16.8333333333333', 'el2020' => '15.7044444444444'),
            '98J500166O' => array('el2021' => '16.5', 'el2020' => '0'),
            '98L500189O' => array('el2021' => '15.2222222222222', 'el2020' => '0'),
            '99B000240A' => array('el2021' => '16.5', 'el2020' => '0'),
            '99D000235A' => array('el2021' => '16.5555555555556', 'el2020' => '0'),
            '99D065009K' => array('el2021' => '16.1111111111111', 'el2020' => '0'),
            '99D100051N' => array('el2021' => '16.4444444444444', 'el2020' => '0'),
            '99D101003N' => array('el2021' => '16.4444444444444', 'el2020' => '15.5394444444444'),
            '99E100003N' => array('el2021' => '16.3888888888889', 'el2020' => '0'),
            '99E100323N' => array('el2021' => '16.5', 'el2020' => '15.7133333333333'),
            '99E101863N' => array('el2021' => '16.6666666666667', 'el2020' => '0'),
            '99F000005A' => array('el2021' => '15.3888888888889', 'el2020' => '0'),
            '99F100122N' => array('el2021' => '16.3888888888889', 'el2020' => '15.645'),
            '99G000002A' => array('el2021' => '16.4444444444444', 'el2020' => '15.3922222222222'),
            '99G100314N' => array('el2021' => '16.5', 'el2020' => '13.7816666666667'),
            '99G100333N' => array('el2021' => '16.3888888888889', 'el2020' => '0'),
            '99K100342N' => array('el2021' => '16.6111111111111', 'el2020' => '15.0933333333333'),
            '99L027005E' => array('el2021' => '15.6111111111111', 'el2020' => '0'),
            '99L100351N' => array('el2021' => '16.3888888888889', 'el2020' => '14.5066666666667'),
        );
        $getEarn = DB::table('hr_earned_leave')
            ->where('leave_year', $year)
            ->get()
            ->keyBy('associate_id');
        $enjoy = Leave::select(
                'leave_ass_id',
                DB::raw("
                    YEAR(leave_from) AS year,
                    SUM(CASE WHEN leave_type = 'Earned' THEN DATEDIFF(leave_to, leave_from)+1 END) AS earned
                ")
            )
            ->where('leave_status', '1')
            ->whereYear('leave_from', $year)
            ->groupBy('year', 'leave_ass_id')
            ->pluck('earned','leave_ass_id')
            ->toArray();
        $enjoy = array_filter($enjoy);
        // dd($enjoy);
        $insert = [];
        foreach ($data as $key => $value) {
            $earn = $getEarn[$key]??'';
            $enjoyEL = number_format($enjoy[$key]??0, 3, '.', '');
            $carried = number_format($value['el2020'], 3, '.', '');
            $earned = number_format($value['el2021'], 3, '.', '');
            if($earn == ''){
                // insert
                $insert[] = [
                    'associate_id' => $key,
                    'leave_year' => $year,
                    'carried' => $carried,
                    'earned' => $earned,
                    'enjoyed' => $enjoyEL
                ];
            }else{
                // update
                DB::table('hr_earned_leave')
                    ->where('id', $earn->id)
                    ->update([
                        'carried' => $carried,
                        'earned' => $earned,
                        'enjoyed' => $enjoyEL
                    ]);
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

    public function earnLeaveProcessByYear()
    {
        return $this->leave->processEarnLeave(2022);
        return $this->leave->earnLeaveCarrie();
    }

    public function asSomeActuralForBuyerMode()
    {

        $buyerId = 8; //3 = ceil2, 4 = ceil4
        $getAssIds = [
            '19H103203N'
        ];
        $date = '2021-12-01';
        $month = date('m', strtotime($date));
        $year = date('Y', strtotime($date));

        $buyer = DB::table('hr_buyer_template')->where('id', $buyerId)->first();
        $salaryTable  = 'hr_buyer_salary_'.$buyer->table_alias;
        $attTable  = 'hr_buyer_att_'.$buyer->table_alias;

        $getEmployee = DB::table('hr_as_basic_info')
                ->whereIn('associate_id', $getAssIds)
                ->get()
                ->keyBy('associate_id');

        $getIds = collect($getEmployee)->pluck('as_id');

        $getBuerySalary = DB::table($salaryTable)
                ->where([
                    'month' => $month,
                    'year'  => $year
                ])
                ->whereIn('as_id', $getIds)
                ->get()
                ->keyBy('as_id');

        $getActrualSalary = DB::table('hr_monthly_salary')
                ->where([
                    'month' => $month,
                    'year'  => $year
                ])
                ->whereIn('as_id', $getAssIds)
                ->get()
                ->keyBy('as_id');
        // dd($getIds, $getEmployee, $getActrualSalary, $getBuerySalary);
        $d = [];
        foreach ($getAssIds as $assid) {
            $emp = $getEmployee[$assid];
            $asid = $emp->as_id;
            $buyerSalary = $getBuerySalary[$asid]??'';
            $monthlySalary = $getActrualSalary[$emp->associate_id]??'';
            // 
            if($monthlySalary != '' && $buyerSalary != ''){
                $salary = [
                    'gross' => $monthlySalary->gross,
                    'basic' => $monthlySalary->basic,
                    'house' => $monthlySalary->house,
                    'medical' => $monthlySalary->medical,
                    'transport' => $monthlySalary->transport,
                    'food' => $monthlySalary->food,
                    'late_count' => $monthlySalary->late_count,
                    'present' => $monthlySalary->present,
                    'holiday' => $monthlySalary->holiday,
                    'absent' => $monthlySalary->absent,
                    'leave' => $monthlySalary->leave,
                    'absent_deduct' => $monthlySalary->absent_deduct,
                    'ot_rate' => $monthlySalary->ot_rate,
                    'ot_hour' => $monthlySalary->ot_hour,
                    'attendance_bonus' => $monthlySalary->attendance_bonus,
                    'production_bonus' => $monthlySalary->production_bonus,
                    'stamp' => $monthlySalary->stamp,
                    'salary_payable' => $monthlySalary->salary_payable,
                    'partial_amount' => $monthlySalary->partial_amount,
                    'total_payable' => $monthlySalary->total_payable,
                    'cash_payable' => $monthlySalary->cash_payable,
                    'bank_payable' => $monthlySalary->bank_payable,
                    'tds' => $monthlySalary->tds,
                    'pay_status' => $monthlySalary->pay_status,
                    'pay_type' => $monthlySalary->pay_type,
                    'emp_status' => $monthlySalary->emp_status,
                    'ot_status' => $monthlySalary->ot_status,
                    'designation_id' => $monthlySalary->designation_id,
                    'subsection_id' => $monthlySalary->sub_section_id,
                    'location_id' => $monthlySalary->location_id,
                    'unit_id' => $monthlySalary->unit_id
                ];
                // dd($salary, $buyerSalary, $monthlySalary);

                $d[] = DB::table($salaryTable)
                    ->where([
                        'as_id' => $asid,
                        'month' => $month,
                        'year'  => $year
                    ])->update($salary);
            }

        }

        return $d;
        
    }

    public function buyerSalaryDalete()
    {
        $buyerId = 8; //3 = ceil2, 4 = ceil4
        $getAssIds = [
            '19H103203N'
        ];
        $date = '2022-01-01';
        $month = date('m', strtotime($date));
        $year = date('Y', strtotime($date));

        $buyer = DB::table('hr_buyer_template')->where('id', $buyerId)->first();
        $salaryTable  = 'hr_buyer_salary_'.$buyer->table_alias;
        $attTable  = 'hr_buyer_att_'.$buyer->table_alias;
        $getEmployee = DB::table('hr_as_basic_info')
                ->whereIn('associate_id', $getAssIds)
                ->get()
                ->keyBy('associate_id');

        $getIds = collect($getEmployee)->pluck('as_id');


        $d[] = DB::table($salaryTable)
            ->where([
                'month' => $month,
                'year'  => $year
            ])
            ->whereIn('as_id', $getIds)
            ->delete();
        return $d;
    }

    public function benefitUpdateBasic($value='')
    {
        $data = [];
        $getBenefit = DB::table('hr_benefits')
            ->whereIn('ben_as_id', $data)
            ->get()
            ->keyBy('ben_as_id');

        $d = [];
        $b = [];
        foreach ($data as $key => $value) {
            $benefit = $getBenefit[$value]??'';
            if($benefit != ''){
                $basic = ceil($benefit->ben_basic);
                $ben_basic= number_format($basic, 3, '.', '');

                $current = ($benefit->ben_current_salary-($benefit->ben_medical+$benefit->ben_transport+$benefit->ben_food))-$basic;
                $ben_house_rent =number_format($current, 3, '.', '');
                
                $b[] = DB::table('hr_benefits')
                    ->where('ben_id', $benefit->ben_id)
                    ->update([
                        'ben_basic' => $ben_basic,
                        'ben_house_rent' => $ben_house_rent
                    ]);
            }else{
                $d[] = $value;
            }
        }

        return $d;
    }
} 