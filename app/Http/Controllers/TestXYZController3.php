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
use App\Repository\Hr\AttendanceProcessRepository;
use App\Jobs\ProcessEmployeeAbsent;
use App\Repository\Hr\SalaryRepository;
use App\Repository\Hr\LeaveRepository;
use App\Helpers\EmployeeHelper;
use Carbon\Carbon;
use DB;

class TestXYZController3 extends Controller
{
    public $leave;
    public $att;
    public $salary;

    function __construct(LeaveRepository $leave, AttendanceProcessRepository $att, SalaryRepository $salary)
    {
        $this->leave = $leave;
        $this->att = $att;
        $this->salary = $salary;
    }
    public function rfidUpdate()
    {
        // $queue = (new ProcessDailyActivity())
        //         ->delay(Carbon::now()->addSeconds(2));
        //         dispatch($queue);
        // return "success";
        
        return $this->holidayRosterDelete(); 
        return "";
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
        

        // $user = DB::table('hr_as_basic_info')->where('as_doj', '>=','2022-03-01')->get();
        //     $data = [];
        // foreach ($user as $key => $e) {
        //     $data[] = DB::table('holiday_roaster')
        //           ->where('as_id', $e->associate_id)
        //           ->whereDate('date','<',$e->as_doj)
        //           ->get();
            
        // }
        // return ($data);
        $user = DB::table('hr_as_basic_info')->where('as_doj', '>=','2022-06-01')->get();
            $data = [];
        foreach ($user as $key => $e) {
            $query = DB::table('hr_absent')
                                      ->where('date', 'like', '2022-06%')
                                      ->where('associate_id', $e->associate_id)
                                      ->where('date','<',$e->as_doj)
                                      ->delete();
            // if(count($query) > 0){
            //     $data[$e->associate_id] = $query;
            // }
        }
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
        
        $aunit = 2;
        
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
        for($i=1; $i<=30; $i++) {
            $getData = DB::table($tbm)
            ->select('ba.associate_id', 'ba.as_oracle_code', 'ba.as_department_id', 'ba.as_section_id', 'ba.as_name','m.*', 'b.hr_shift_end_time', 'b.hr_shift_break_time')
            ->where('m.in_date', '2022-09-'.$i)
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
        
        $aunit = 2;
        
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
        for($i=1; $i<=30; $i++) {
            $getData = DB::table($tbm)
            ->select('ba.associate_id', 'ba.as_oracle_code', 'ba.as_department_id', 'ba.as_section_id', 'ba.as_name','m.*', 'b.hr_shift_end_time', 'b.hr_shift_start_time', 'b.hr_shift_break_time')
            ->where('m.in_date', '2022-09-'.$i)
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
        $aunit = 2;
        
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
        $yearMonth = '2022-09-';
        $getat = [];
        for($i=1; $i<=30; $i++) {
            $getData = DB::table($tableName)
            ->select('ba.associate_id', 'ba.as_oracle_code', 'ba.as_department_id', 'ba.as_section_id', 'ba.as_name','m.*', 'b.hr_shift_start_time')
            ->leftJoin('hr_shift AS b', function($q){
                $q->on('b.hr_shift_code', 'm.hr_shift_code');
            })
            ->leftJoin('hr_as_basic_info AS ba', function($q){
                $q->on('ba.as_id', 'm.as_id');
            })
            ->where('m.in_date', date('Y-m-d', strtotime($yearMonth.$i)))
            ->where('m.late_status', 1)
            //->where('ba.as_ot', 1)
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
        $aunit = 2;
        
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
        $yearMonth = '2022-09-';
        $getat = [];
        for($i=01; $i<=30; $i++) {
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
    public function ifterBillProcess()
    {
        $aunit = 3;
        $date = '2022-04-';
        $start = '23';
        $end = '29';

        $startDate = $date.$start;
        $endDate = $date.$end;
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

        $data = [];
        $insert = [];
        
        for ($i=$start; $i <= $end; $i++) { 
            $day = date('Y-m-d', strtotime($date.$i));
            $addEndDate = date('Y-m-d', strtotime("+1 day", strtotime($day)));
            $getatt = DB::table($tbm)
            ->select(DB::raw("CONCAT(m.in_date, m.as_id) AS asdate"), 'm.in_date', 'm.in_time', 'm.out_time', 'm.as_id')
            ->where('m.in_date', $day)
            ->get()
            ->keyBy('asdate')
            ->toArray();
            //return $getatt;

            foreach ($getatt as $att) {
                $data[] = $att;
                $insert[] = [
                    'as_id' => $att->as_id,
                    'bill_date' => $att->in_date,
                    'bill_type' => 4,
                    'amount' => 30,
                    'pay_status' => 0
                ];
            }
        }
        
        // return ($insert);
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
        $date = '2022-10-';
        $data = [];
        $insert = [];
        $getBill = DB::table('hr_bill')
            ->select(DB::raw("CONCAT(bill_date,as_id) AS asdate"), 'bill_date', 'bill_type')
            ->whereBetween('bill_date', ['2022-10-01', '2022-10-15'])
            ->where('bill_type', 1)
            ->get()
            ->keyBy('asdate')
            ->toArray();
        $start = 01;
        $end = 15;
        for ($i=$start; $i <= $end; $i++) { 
            $day = date('Y-m-d', strtotime($date.$i));
            $addEndDate = date('Y-m-d', strtotime("+1 day", strtotime($day)));
            $getatt = DB::table('hr_attendance_mbm AS m')
            ->select(DB::raw("CONCAT(m.in_date, m.as_id) AS asdate"), 'm.in_date', 'm.in_time', 'm.out_time', 'm.as_id', 'b.as_location', 'b.associate_id', 'b.as_emp_type_id')
            ->join('hr_as_basic_info AS b', function($q){
                $q->on('b.as_id', 'm.as_id');
            })
            ->join('hr_shift AS s', function($q){
                $q->on('s.hr_shift_code', 'm.hr_shift_code');
            })
            ->where('m.in_date', $day)
            //->where('m.out_time', '>', $addEndDate.' 00:00:59')
            //->where('m.out_time', '>', $day.' 20:29:59')
            ->where('m.out_time', '>', $day.' 20:59:59')
            ->where('m.in_time', '<', $day.' 11:00:00')
            ->where('s.hr_shift_night_flag', 0)
            ->whereNotIn('b.as_location', [12,13])
            ->where('b.as_emp_type_id', 3)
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
                        'amount' => 25,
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
        // for staff
        for ($i=$start; $i <= $end; $i++) { 
            $day = date('Y-m-d', strtotime($date.$i));
            $addEndDate = date('Y-m-d', strtotime("+1 day", strtotime($day)));
            $getatt = DB::table('hr_attendance_mbm AS m')
            ->select(DB::raw("CONCAT(m.in_date, m.as_id) AS asdate"), 'm.in_date', 'm.in_time', 'm.out_time', 'm.as_id', 'b.as_location', 'b.associate_id', 'b.as_emp_type_id')
            ->join('hr_as_basic_info AS b', function($q){
                $q->on('b.as_id', 'm.as_id');
            })
            ->join('hr_shift AS s', function($q){
                $q->on('s.hr_shift_code', 'm.hr_shift_code');
            })
            ->where('m.in_date', $day)
            //->where('m.out_time', '>', $addEndDate.' 00:00:59')
            //->where('m.out_time', '>', $day.' 20:29:59')
            ->where('m.out_time', '>', $day.' 21:29:59')
            ->where('m.in_time', '<', $day.' 11:00:00')
            ->where('s.hr_shift_night_flag', 0)
            ->whereNotIn('b.as_location', [12,13])
            ->where('b.as_emp_type_id', '!=', 3)
            ->where('m.remarks', '!=', 'DSI')
            ->whereNotIn('b.as_subsection_id', [185,108])
            ->whereNotIn('b.as_designation_id', [408,397,218,229,204,211,356,470,407,221,293,375,449,196,454,402,463])
            ->whereNotIn('b.as_department_id', [53,56,52])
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
                        'amount' => 25,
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
        
    }
    public function aqlBillCheck()
    {
        $date = '2022-09-';
        $data = [];
        $insert = [];
        $getBill = DB::table('hr_bill')
            ->select(DB::raw("CONCAT(bill_date,as_id) AS asdate"), 'bill_date', 'bill_type')
            ->whereBetween('bill_date', ['2022-09-01', '2022-09-31'])
            ->where('bill_type', 1)
            ->get()
            ->keyBy('asdate')
            ->toArray();
        
        for ($i=01; $i <= 30; $i++) { 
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
            ->where('m.out_time', '<=', $addEndDate.' 01:00:00')
            ->where('m.out_time', '>', $day.' 23:59:59')
            //->where('m.out_time', '<=', $day.' 23:59:59')
            //->where('m.in_time', '>', $day.' 23:59:00')
            ->where('s.hr_shift_night_flag', 0)
            ->whereIn('b.as_location', [9])
            //->whereNotIn('b.as_location', [12,13])
            ->where('b.as_subsection_id', '!=', 108)
            ->whereIn('m.hr_shift_code', ['THREEDS']) // THREEDETHREEDE // THREEDA THREEDS
            ->get()
            ->keyBy('asdate')
            ->toArray();
            // return $getatt;
            foreach ($getatt as $att) {
                if(!isset($getBill[$att->in_date.$att->as_id]) || (isset($getBill[$att->in_date.$att->as_id]) && $getBill[$att->in_date.$att->as_id]->bill_type != 1)){

                    $data[] = $att;
                    $insert[] = [
                        'as_id' => $att->as_id,
                        'bill_date' => $att->in_date,
                        'bill_type' => 1,
                        'amount' => 35,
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
        
    }
    public function ceilBill(){
        $date = '2022-09-';
        $data = [];
        $insert = [];
        $getBill = DB::table('hr_bill')
            ->select(DB::raw("CONCAT(bill_date,as_id) AS asdate"), 'bill_date', 'bill_type')
            ->whereBetween('bill_date', ['2022-09-01', '2022-09-30'])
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
            ->where('m.out_time', '<', $addEndDate.' 01:00:00')
            ->where('m.out_time', '>', $day.' 23:59:59')
            //->where('m.out_time', '<=', $day.' 22:29:59')
            ->where('in_time', '>', $day.' 12:00:00')
            ->where('s.hr_shift_night_flag', 0)
            ->where('b.as_location', 7)
            //->whereNotIn('b.as_location', [12,13])
            ->where('m.remarks', '!=', 'DSI')
            ->where('b.as_subsection_id', '!=', 108)
            ->whereNotIn('b.as_department_id', [53,64])
            // ->whereIn('b.as_designation_id', [436, 432, 225, 354])
            //->whereIn('m.hr_shift_code', ['TWODE'])  // TWODETWODE C1 TWODE
            ->get()
            ->keyBy('asdate')
            ->toArray();
            //return $getatt;
            foreach ($getatt as $att) {
                if(!isset($getBill[$att->in_date.$att->as_id]) || (isset($getBill[$att->in_date.$att->as_id]) && $getBill[$att->in_date.$att->as_id]->bill_type != 1)){

                    //$data[] = $att;
                    $insert[] = [
                        'as_id' => $att->as_id,
                        'bill_date' => $att->in_date,
                        'bill_type' => 1,
                        'amount' => 30,
                        'pay_status' => 0
                    ];
                
                }
                elseif(isset($getBill[$att->in_date.$att->as_id]) && $getBill[$att->in_date.$att->as_id]->bill_type == 1){
                    $data[] = $getBill[$att->in_date.$att->as_id];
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
        return ($data);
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
        $date = '2022-03-';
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
        ->where('t.bill_date', '>=', '2022-10-01')
        ->where('t.bill_date', '<=', '2022-10-15')
        //->where('t.created_at', '>', '2021-06-02 15:00:00')
        //->whereIn('b.as_subsection_id', [185,108])
        //->whereIn('b.as_designation_id', [408,397,218,229,204,211,356,470,407,221,293,375,449,196,454,402,463])
        //->whereIn('b.as_department_id', [53,56]) //mbm
        //->whereIn('b.as_department_id', [52]) //hrd&m
        //->where('b.as_ot', 0)
        //->whereIn('b.as_department_id', [53,64])// ceil
        //->where('b.as_department_id', 53)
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
        ->whereBetween('t.bill_date', ['2022-09-01', '2022-09-30'])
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
        
           
        $data = array(
            '22J000748A' => array('Account' => '017747957409'),
            '22J000749A' => array('Account' => '019854223985'),
            '22J000750A' => array('Account' => '019933805609'),
            '22J000758A' => array('Account' => '019668464281'),
            '22J000761A' => array('Account' => '017453251561'),
            '22G119741N' => array('Account' => '014014457737'),
            '22G119770N' => array('Account' => '018245215645'),
            '22G119897N' => array('Account' => '016189366845'),
            '22H120255N' => array('Account' => '019955305951'),
            '22J120679N' => array('Account' => '018827930818'),
            '22J120680N' => array('Account' => '019940515147'),
            '22J120681N' => array('Account' => '017038562774'),
            '22J120682N' => array('Account' => '018287888453'),
            '22J120683N' => array('Account' => '017980991925'),
            '22J120684N' => array('Account' => '018820805910'),
            '22J120685N' => array('Account' => '019469114544'),
            '22J120686N' => array('Account' => '019952857034'),
            '22J120687N' => array('Account' => '017775913171'),
            '22J120688N' => array('Account' => '019064314320'),
            '22J120689N' => array('Account' => '019933996296'),
            '22J120690N' => array('Account' => '019905237562'),
            '22J120691N' => array('Account' => '019447242201'),
            '22J120692N' => array('Account' => '019833197573'),
            '22J120693N' => array('Account' => '019748777270'),
            '22J120694N' => array('Account' => '019933805976'),
            '22J120695N' => array('Account' => '018427629547'),
            '22J120696N' => array('Account' => '017220663442'),
            '22J120697N' => array('Account' => '018562079594'),
            '22J120698N' => array('Account' => '019933806275'),
            '22J120699N' => array('Account' => '019881117261'),
            '22J120700N' => array('Account' => '017569626887'),
            '22J120701N' => array('Account' => '019899599231'),
            '22J120702N' => array('Account' => '019116640619'),
            '22J120703N' => array('Account' => '017516409981'),
            '22J120704N' => array('Account' => '019952856924'),
            '22J120705N' => array('Account' => '018595114246'),
            '22J120706N' => array('Account' => '019751864753'),
            '22J120707N' => array('Account' => '017877251494'),
            '22J120708N' => array('Account' => '018714830114'),
            '22J120709N' => array('Account' => '018216055499'),
            '22J120710N' => array('Account' => '016443449627'),
            '22J120711N' => array('Account' => '014021003018'),
            '22J120726N' => array('Account' => '019468280789'),
            '22J120727N' => array('Account' => '014089382234'),
            '22J120728N' => array('Account' => '014025109057'),
            '22J120729N' => array('Account' => '019933881129'),
            '22J120730N' => array('Account' => '019450471581'),
            '22J120731N' => array('Account' => '017619174850'),
            '22J120732N' => array('Account' => '016107510843'),
            '22J120733N' => array('Account' => '013022246103'),
            '22J120734N' => array('Account' => '017246593389'),
            '22J120736N' => array('Account' => '014058943487'),
            '22J120737N' => array('Account' => '017686737376'),
            '22J120738N' => array('Account' => '017643269653'),
            '22J120739N' => array('Account' => '014061735408'),
            '22J120740N' => array('Account' => '014056614656'),
            '22J120741N' => array('Account' => '017603051682'),
            '22J120742N' => array('Account' => '019957241952'),
            '22J120743N' => array('Account' => '019035285596'),
            '22J120744N' => array('Account' => '019477785022'),
            '22J120745N' => array('Account' => '017813684566'),
            '22J120746N' => array('Account' => '019826594722'),
            '22J120747N' => array('Account' => '017445815153'),
            '22J120748N' => array('Account' => '017210017874'),
            '22J120749N' => array('Account' => '019489758811'),
            '22J120750N' => array('Account' => '018225164194'),
            '22J120751N' => array('Account' => '017908818736'),
            '22J120752N' => array('Account' => '017167603220'),
            '22J120753N' => array('Account' => '019806564006'),
            '22J120754N' => array('Account' => '017343569152'),
            '22J120755N' => array('Account' => '017718483070'),
            '22J120756N' => array('Account' => '019321801080'),
            '22J120757N' => array('Account' => '019283795867'),
            '22J120758N' => array('Account' => '019162009906'),
            '22J120759N' => array('Account' => '018605037029'),
            '22J120760N' => array('Account' => '017854761711'),
            '22J120761N' => array('Account' => '019981045253'),
            '22J120776N' => array('Account' => '017700808598'),
            '22J120777N' => array('Account' => '019278087541'),
            '22J120778N' => array('Account' => '019811728521'),
            '22J120779N' => array('Account' => '018764506007'),
            '22J120780N' => array('Account' => '017855067990'),
            '22J120782N' => array('Account' => '016188792612'),
            '22J120784N' => array('Account' => '017012785020'),
            '22J120785N' => array('Account' => '014096663568'),
            '22J120787N' => array('Account' => '019962038269'),
            '22J120789N' => array('Account' => '017630678880'),
            '22J120791N' => array('Account' => '017047840792'),
            '22J120801N' => array('Account' => '014094129630'),
            '22J120802N' => array('Account' => '013213081927'),
            '22J120803N' => array('Account' => '019446650436'),
            '22J120804N' => array('Account' => '017999598352'),
            '22J120805N' => array('Account' => '018250199365'),
            '22J120806N' => array('Account' => '019306276567'),
            '22J120807N' => array('Account' => '019826619919'),
            '22J120808N' => array('Account' => '017948621926'),
            '22J120809N' => array('Account' => '019595915377'),
            '22J120810N' => array('Account' => '013072709364'),
            '22J120811N' => array('Account' => '016452871960'),
            '22J120812N' => array('Account' => '016183952347'),
            '22J120813N' => array('Account' => '019100748440'),
            '22J120814N' => array('Account' => '019135793928'),
            '22J120817N' => array('Account' => '019374040380'),
            '22J120821N' => array('Account' => '017312005429'),
            '22J120822N' => array('Account' => '016180575933'),
            '22J120823N' => array('Account' => '017883349152'),
            '22J120824N' => array('Account' => '018858087342'),
            '22J120826N' => array('Account' => '017754391080'),
            '22J120827N' => array('Account' => '019347895128'),
            '22J120828N' => array('Account' => '016156448607'),
            '22J120829N' => array('Account' => '018722514005'),
            '22J120830N' => array('Account' => '017670042602'),
            '22J120831N' => array('Account' => '019821285077'),
            '22J120832N' => array('Account' => '018350594217'),
            '22J120834N' => array('Account' => '016244577373'),
            '22J120835N' => array('Account' => '019818305133'),
            '22J120836N' => array('Account' => '019961186606'),
            '22J120840N' => array('Account' => '019883442130'),
            '22J120841N' => array('Account' => '017370728374'),
            '22J120842N' => array('Account' => '018463840653'),
            '22J120844N' => array('Account' => '015764009955'),
            '22J120845N' => array('Account' => '018611728775'),
            '22J120846N' => array('Account' => '016469088106'),
            '22J120847N' => array('Account' => '017675413394'),
            '22J120848N' => array('Account' => '019035941820'),
            '22J120849N' => array('Account' => '017822832461'),
            '22J120850N' => array('Account' => '019423146339'),
            '22J120851N' => array('Account' => '016098554937'),
            '22J120852N' => array('Account' => '013216455658'),
            '22J120853N' => array('Account' => '017969492423'),
            '22J120854N' => array('Account' => '019103983850'),
            '22J120855N' => array('Account' => '019080184595'),
            '22J120856N' => array('Account' => '017536133257'),
            '22J120857N' => array('Account' => '017372681707'),
            '22J120858N' => array('Account' => '013120792259'),
            '22J120859N' => array('Account' => '013068601311'),
            '22J120860N' => array('Account' => '019544606343'),
            '22J120873N' => array('Account' => '017768654441'),
            '22J120874N' => array('Account' => '019175639005'),
            '22J120875N' => array('Account' => '018113550197'),
            '22J120877N' => array('Account' => '019883458865'),
            '22J120878N' => array('Account' => '019623802316'),
            '22J120880N' => array('Account' => '014005055921'),
            '22J120881N' => array('Account' => '019297518943'),
            '22J120883N' => array('Account' => '016113147832'),
            '22J120884N' => array('Account' => '018107941251'),
            '22J120886N' => array('Account' => '019301893124'),
            '22J120890N' => array('Account' => '019847976362'),
            '22J120891N' => array('Account' => '017461001071'),
            '22J120893N' => array('Account' => '017565712842'),
            '22J120894N' => array('Account' => '017895848188'),
            '22J120896N' => array('Account' => '017603195554'),
            '22J120897N' => array('Account' => '018405462995'),
            '22J120898N' => array('Account' => '017918629023'),
            '22J120899N' => array('Account' => '017278919940'),
            '22J120900N' => array('Account' => '019080235380'),
            '22J120901N' => array('Account' => '018217483833'),
            '22J120902N' => array('Account' => '019936647392'),
            '22J120903N' => array('Account' => '017912266957'),
            '22J120904N' => array('Account' => '019094908670'),
            '22J120907N' => array('Account' => '013103323963'),
            '22J120909N' => array('Account' => '019023649613'),
            '22J120910N' => array('Account' => '016489392478'),
            '22J120914N' => array('Account' => '019309302060'),
            '22J120916N' => array('Account' => '013243432152'),
            '22J120918N' => array('Account' => '017252970785'),
            '22J120919N' => array('Account' => '019961500673'),
            '22J120920N' => array('Account' => '019962023199'),
            '22J120921N' => array('Account' => '014079504515'),
            '22J120922N' => array('Account' => '019868677655'),
            '22J120923N' => array('Account' => '017925871711'),
            '22J120924N' => array('Account' => '017710948581'),
            '22J120925N' => array('Account' => '016375141838'),
            '22J120926N' => array('Account' => '019893941575'),
            '22J120928N' => array('Account' => '018874336484'),
            '22J120931N' => array('Account' => '018663417607'),
            '22J120932N' => array('Account' => '019430859841'),
            '22J120933N' => array('Account' => '019961506244'),
            '22J120934N' => array('Account' => '019961506233'),
            '22J120935N' => array('Account' => '019883950991'),
            '22J120937N' => array('Account' => '014070030325'),
            '22J120938N' => array('Account' => '019509875811'),
            '22J120939N' => array('Account' => '019612355595'),
            '22J120940N' => array('Account' => '019631864060'),
            '22J120941N' => array('Account' => '017481992142'),
            '22J120942N' => array('Account' => '019199017603'),
            '22J120943N' => array('Account' => '017326939432'),
            '22J120944N' => array('Account' => '017491092066'),
            '22J120945N' => array('Account' => '019763639991'),
            '22J120946N' => array('Account' => '017878057012'),
            '22J120947N' => array('Account' => '019194514089'),
            '22J120948N' => array('Account' => '019146366480'),
            '22J120949N' => array('Account' => '019218632982'),
            '22J120950N' => array('Account' => '019390145922'),
            '22J120951N' => array('Account' => '018594517556'),
            '22J120952N' => array('Account' => '017609612309'),
            '22J120953N' => array('Account' => '018640208184'),
            '22J120958N' => array('Account' => '018468720783'),
            '22J120961N' => array('Account' => '019065330248'),
            '22J120962N' => array('Account' => '013009589472'),
            '22J120963N' => array('Account' => '018423852837'),
            '22J120965N' => array('Account' => '019955246955'),
            '22J120966N' => array('Account' => '017264762188'),
            '22J120967N' => array('Account' => '016172912022'),
            '22J120968N' => array('Account' => '017756503360'),
            '22J120969N' => array('Account' => '018757668525'),
            '22J120970N' => array('Account' => '019061419079'),
            '22J120971N' => array('Account' => '017919305482'),
            '22J120979N' => array('Account' => '019172905542'),
            '22J120980N' => array('Account' => '017639451858'),
            '22J120981N' => array('Account' => '019608267051'),
            '22J120982N' => array('Account' => '019969821199'),
            '22J120983N' => array('Account' => '019335006033'),
            '22J120985N' => array('Account' => '018653150144'),
            '22J120986N' => array('Account' => '018461955462'),
            '22J120987N' => array('Account' => '018515084089'),
            '22J120988N' => array('Account' => '013113092708'),
            '22J121005N' => array('Account' => '015764339027'),
            '22J121006N' => array('Account' => '019955257052'),
            '22J121007N' => array('Account' => '019620447517'),
            '22J121008N' => array('Account' => '016096826407'),
            '22J121009N' => array('Account' => '019961180168'),
            '22J121010N' => array('Account' => '019368782200'),
            '22J121011N' => array('Account' => '016141350289'),
            '22J121012N' => array('Account' => '019157507175'),
            '22J121013N' => array('Account' => '019245516993'),
            '22J121015N' => array('Account' => '019343709287'),
            '22J121016N' => array('Account' => '019826593290'),
            '22J121017N' => array('Account' => '019334940205'),
            '22J121018N' => array('Account' => '016159713429'),
            '22J121019N' => array('Account' => '017791885296'),
            '22J121020N' => array('Account' => '019433484439'),
            '22J121021N' => array('Account' => '019168358804'),
            '22J121022N' => array('Account' => '016174389432'),
            '22J121023N' => array('Account' => '014025097210'),
            '22J121033N' => array('Account' => '019416736503'),
            '22J121034N' => array('Account' => '013180643906'),
            '22J121035N' => array('Account' => '019329428645'),
            '22J121036N' => array('Account' => '018569445238'),
            '22J121037N' => array('Account' => '017514929779'),
            '22J121038N' => array('Account' => '019826553921'),
            '22J121039N' => array('Account' => '017336817436'),
            '22J121040N' => array('Account' => '019884305712'),
            '22J121041N' => array('Account' => '019673824748'),
            '22J121042N' => array('Account' => '019246125645'),
            '22J121043N' => array('Account' => '017321459622'),
            '22J121044N' => array('Account' => '017975341140'),
            '22J121045N' => array('Account' => '018211773863'),
            '22J121046N' => array('Account' => '016491073566'),
            '22J121047N' => array('Account' => '017806124744'),
            '22J121048N' => array('Account' => '017720225406'),
            '22J121049N' => array('Account' => '018827936756'),
            '22J121050N' => array('Account' => '019833271347'),
            '22J121051N' => array('Account' => '013164255919'),
            '22J121052N' => array('Account' => '017783488058'),
            '22J121053N' => array('Account' => '016463050226'),
            '22J121055N' => array('Account' => '016332420336'),
            '22J121056N' => array('Account' => '018633380742'),
            '22J121057N' => array('Account' => '019633722376'),
            '22J121064N' => array('Account' => '017583526628'),
            '22J121065N' => array('Account' => '019870997615'),
            '22J121066N' => array('Account' => '017344284836'),
            '22J121067N' => array('Account' => '017087396957'),
            '22J121068N' => array('Account' => '019452475001'),
            '22J121069N' => array('Account' => '018690270061'),
            '22J121070N' => array('Account' => '019173689392'),
            '22J121071N' => array('Account' => '017802215193'),
            '22J121072N' => array('Account' => '018627045132'),
            '22J121074N' => array('Account' => '017191192850'),
            '22J121075N' => array('Account' => '019279422164'),
            '22J121076N' => array('Account' => '016164046159'),
            '22J121077N' => array('Account' => '017071312278'),
            '22J121078N' => array('Account' => '018107330141'),
            '22J502599O' => array('Account' => '013151354414'),
            '22J502600O' => array('Account' => '016118830563'),
            '22J502601O' => array('Account' => '017309654974'),
            '22J502602O' => array('Account' => '019673562630'),
            '22J502603O' => array('Account' => '017048426365'),
            '22J502604O' => array('Account' => '017183745334'),
            '22J502605O' => array('Account' => '018827926181'),
            '22J502613O' => array('Account' => '019863617491'),
            '22J502614O' => array('Account' => '019962028116'),
            '22J502615O' => array('Account' => '013162550568'),
            '22J502617O' => array('Account' => '019857534869'),
            '22J502618O' => array('Account' => '019190186903'),
            '22J502619O' => array('Account' => '014069872153'),
            '22J502624O' => array('Account' => '019883459042'),
            '22J502625O' => array('Account' => '019382564246'),
            '22J502626O' => array('Account' => '018287770234'),
            '22J502627O' => array('Account' => '019955246555'),
            '22J502631O' => array('Account' => '018858217540'),
            '22J502632O' => array('Account' => '017769071155'),
            '22J502633O' => array('Account' => '019363439024'),
            '22J502634O' => array('Account' => '018695624810'),
            '22J502640O' => array('Account' => '018684086446'),
            '22J502641O' => array('Account' => '019961186828'),
            '22J502642O' => array('Account' => '019187483926'),
            '22J502643O' => array('Account' => '018223230466'),
            '22J502644O' => array('Account' => '016769256100'),
            '22J502645O' => array('Account' => '014056493102'),
            '22J502648O' => array('Account' => '013255450268'),
            '22J502652O' => array('Account' => '015810124770'),
            '22J121079N' => array('Account' => '019101210145'),
            '22J065332K' => array('Account' => '018833734599'),
            '22J121098N' => array('Account' => '017248018710'),
            '22J121099N' => array('Account' => '016173941412'),
            '22J121100N' => array('Account' => '017067756831'),
            '22J121104N' => array('Account' => '017430125113'),
            '22J121105N' => array('Account' => '019529270703'),
            '22J121106N' => array('Account' => '019271036973'),
            '22J121107N' => array('Account' => '019961188171'),
            '22J121108N' => array('Account' => '017468262063'),
            '22J121109N' => array('Account' => '019611931555'),
            '22J121110N' => array('Account' => '019883458954'),
            '22J121111N' => array('Account' => '019037080222'),
            '22J121112N' => array('Account' => '018158689555'),
            '22J121113N' => array('Account' => '019618186090'),
            '22J121114N' => array('Account' => '017824902777'),
            '22J121115N' => array('Account' => '014075442052'),
            '22J121116N' => array('Account' => '017492307599'),
            '22J121117N' => array('Account' => '019934033705'),
            '22J502654O' => array('Account' => '016196204083'),
            '22J121102N' => array('Account' => '019957236237'),
            '22J121103N' => array('Account' => '019982998148'),
            '22J121120N' => array('Account' => '019858466815'),
            '22J121121N' => array('Account' => '016428000337'),
            '22J121122N' => array('Account' => '017036202028'),
            '22J121124N' => array('Account' => '019450082013'),
            '22J121125N' => array('Account' => '017663760602'),
            '22J121126N' => array('Account' => '017426903249'),
            '22J121127N' => array('Account' => '019698015610'),
            '22J121128N' => array('Account' => '019401223231'),
            '22J121129N' => array('Account' => '014022397646'),
            '22J121130N' => array('Account' => '017623985285'),
            '22J121131N' => array('Account' => '016433707189'),
            '22J121132N' => array('Account' => '019957236615'),
            '22J121133N' => array('Account' => '019982994108'),
            '22J121135N' => array('Account' => '016178719149'),
            '22J121136N' => array('Account' => '018881590612'),
            '22J121138N' => array('Account' => '013240208816'),
            '22J121139N' => array('Account' => '014094384304'),
            '22J121140N' => array('Account' => '018733483784'),
            '22J121142N' => array('Account' => '016173469915'),
            '22J121143N' => array('Account' => '019634949431'),
            '22J121144N' => array('Account' => '019656519642'),
            '22J121145N' => array('Account' => '019473480722'),
            '22J121146N' => array('Account' => '019492281754'),
            '22J121147N' => array('Account' => '019427553365'),
            '22J121148N' => array('Account' => '018242677552'),
            '22J121151N' => array('Account' => '018268355520'),
            '22J121152N' => array('Account' => '019334957039'),
            '22J121153N' => array('Account' => '018940574010'),
            '22J121155N' => array('Account' => '018287768038'),
            '22J121156N' => array('Account' => '013141373761'),
            '22J121157N' => array('Account' => '019494521471'),
            '22J121158N' => array('Account' => '019477786732'),
            '22J121159N' => array('Account' => '019638234944'),
            '22J121160N' => array('Account' => '017940868650'),
            '22J121161N' => array('Account' => '016289944414'),
            '22J121162N' => array('Account' => '019279065598'),
            '22J121163N' => array('Account' => '016114181681'),
            '22J121164N' => array('Account' => '019896738907'),
            '22J121165N' => array('Account' => '019186667879'),
            '22J121166N' => array('Account' => '019697295923'),
            '22J121176N' => array('Account' => '019886374300'),
            '22J121177N' => array('Account' => '017540419911'),
            '22J121178N' => array('Account' => '018630967510'),
            '22J121179N' => array('Account' => '013249168000'),
            '22J121180N' => array('Account' => '019517078159'),
            '22J121181N' => array('Account' => '013084333685'),
            '22J121182N' => array('Account' => '017577048104'),
            '22J121183N' => array('Account' => '017993963266'),
            '22J121184N' => array('Account' => '019955312163'),
            '22J121185N' => array('Account' => '013049554340'),
            '22J121186N' => array('Account' => '013224354711'),
            '22J121187N' => array('Account' => '017196058455'),
            '22J065333K' => array('Account' => '019552047890'),
            '22J121195N' => array('Account' => '014054889560'),
            '22J121196N' => array('Account' => '017790177902'),
            '22J121197N' => array('Account' => '017675697509'),
            '22J121198N' => array('Account' => '019900939514'),
            '22J121199N' => array('Account' => '019656169266'),
            '22J121200N' => array('Account' => '019854221132'),
            '22J121201N' => array('Account' => '019603688621'),
            '22J065334K' => array('Account' => '017151828924'),
            '22J121207N' => array('Account' => '019162687448'),
            '22J121209N' => array('Account' => '019131932754'),
            '22J000764A' => array('Account' => '019649663860'),
            '22J121213N' => array('Account' => '019367871448'),
            '22J121214N' => array('Account' => '018266310965'),
            '22J121215N' => array('Account' => '019915270877'),
            '22J121216N' => array('Account' => '017255233234'),
            '22J121217N' => array('Account' => '018500646959'),
            '22J121219N' => array('Account' => '017341190744'),
            '22J121220N' => array('Account' => '017463569089'),
            '22J000765A' => array('Account' => '017730420444'),
            '22J121221N' => array('Account' => '019857103057'),
            '22J121223N' => array('Account' => '013011976838'),
            '22J121222N' => array('Account' => '017420005693'),
            '22J121228N' => array('Account' => '017242539414'),
        );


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
                  
                $queue = (new ProcessUnitWiseSalary('hr_attendance_ceil', '09', 2022, $emp[$key]->as_id, 30))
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
        return $dp;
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
        
        $tb = 'hr_attendance_ceil';
        $data = DB::table($tb)
            ->whereIn('in_date', ['2022-08-05'])
            ->where('remarks', '!=', 'DSI')
            ->whereNotNull('in_time')
            //->whereNotNull('out_time')
            ->get();
    
        foreach ($data as $key => $v) 
        {
            if($v->in_time && $v->out_time){
                $queue = (new ProcessAttendanceOuttime($tb, $v->id, 2))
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
        $getatt = DB::table('hr_attendance_mbm')
            ->where('late_status', 1)
            ->whereBetween('in_date', ['2022-04-29', '2022-04-29'])
            //->where('in_time', 'LIKE', '%04:%')
            ->whereNotNull('in_time')
            ->where('remarks', '!=', 'DSI')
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
        $startDate = '2022-10-15';
        $endDate = '2022-10-15';
        $month = '10';
        $year = 2022;
        $tb = 'hr_attendance_ceil';
        $getAtt = DB::table('hr_attendance_ceil AS m')
        //->join('hr_as_basic_info AS b', 'm.as_id', 'b.as_id')
        //->join('hr_monthly_salary AS sa', 'b.associate_id', 'sa.as_id')
        ->join('hr_shift AS s', 's.hr_shift_code', 'm.hr_shift_code')
        ->select('m.*', 's.hr_shift_start_time')
        ->whereBetween('m.in_date', [$startDate, $endDate])
        ->where(function($query) {
            $query->where('m.remarks', 'DSI')
                  ->orWhereNull('m.in_time');
        })
        //->where('sa.ot_status', 1)
        //->whereNotIn('b.as_subsection_id', [185,108])
        ->get();
        //return $getAtt;
        $d = [];
        foreach ($getAtt as $v) {
            $inDate = $v->in_date.' '.$v->hr_shift_start_time;
            //$inTime = date('Y-m-d H:i:s', strtotime('+5 minutes', strtotime($inDate)));
            $inTime = date('Y-m-d H:i:s', strtotime($inDate));
            $d[] = $inTime;
            DB::table($tb)
            ->where('id', $v->id)
            ->update([
                'in_time' => $inTime,
                'late_status' => 0,
                'remarks' => 'BM'
            ]);
            
            if($v->out_time){
                $queue = (new ProcessAttendanceOuttime($tb, $v->id, 2))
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
        $data = [];
        
        foreach($data as $d){
            DB::table('holiday_roaster')
                ->insert([
                    'year' => 2021,
                    'month' => '12',
                    'as_id' => $d,
                    'date' => '2021-12-16',
                    'remarks' => 'General',
                    'status' => 1,
                    'type' => 2
                    ]);
        }
        return 'success';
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
        ->where('m.month', '02')
        ->where('m.year', 2022)
        ->where('b.as_status', 1)
        ->where('d.type', 2)
        ->whereIn('b.as_unit_id', [8])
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
        $buyerId = 4; //3 = ceil2, 4 = ceil4, 8 =ceil
        
        $insert = [
            6060
        ];
        $date = '2022-04-01';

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
        //->whereBetween(DB::raw("CONCAT_WS('-', year, month)"), [date('Y-m', strtotime('2020-12-01')), date('Y-m', strtotime('2021-01-01'))])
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
        $yearMonth = '2022-09';
        $yearMonthExp = explode('-', $yearMonth);
        $year = $yearMonthExp[0];
        $month = $yearMonthExp[1];

        $currentYear = '2022';
        $currentMonth = '09';

        // $getEmployee = DB::table('hr_as_basic_info')
        // ->where(DB::raw('DATE_FORMAT(as_status_date, "%Y-%m")'), $yearMonth)
        // ->whereIn('as_status', [2,5])
        // ->pluck('as_status', 'associate_id');
        
        // status change
        
        $getEmployee = DB::table('hr_as_basic_info')
        ->where('as_status_date','<=', '2022-09-01')
        ->whereIn('as_status', [2,5,6])
        ->pluck('associate_id');
        //return $getEmployee;
        /*if(count($getEmployee) > 0){
            $d = DB::table('hr_monthly_salary')
                ->whereIn('as_id', $getEmployee)
                ->where('month', '09')
                ->where('year', 2022)
                //->where('unit_id', 3)
                //->where('emp_status', '!=', 1)
                //->pluck('as_id');
                ->get();
            return $d;
        }*/
        //return 'hi';
        // before end still list
        $getSalary = DB::table('hr_monthly_salary')
        ->select('id', 'as_id', 'emp_status', 'month', 'year', 'unit_id')
        ->where('year', $currentYear)
        ->where('month', '08')
        ->whereNotIn('emp_status', [1,6])
        ->pluck('as_id');
        //return $getSalary;
        if(count($getSalary) > 0){
            $getSalary = DB::table('hr_monthly_salary')
            ->select('id', 'as_id', 'emp_status', 'month', 'year', 'unit_id')
            ->where('year', $currentYear)
            ->where('month', $currentMonth)
            //->whereIn('emp_status', [2,5])
            ->whereIn('as_id', $getSalary)
            ->get();
            
            return $getSalary;
        }
        return 'hi';
        
        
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
        $month = '08';
        $year = '2022';
        
        $ruleId = 23;
        $associateId = [
                '08F700020P',
                '14E700023P',
                '96E700032P',
                '99E100003N',
                '14F000004A',
                '99F000005A',
                '16E020001C',
                '96E100030N',
                '01E000055A',
                '12F500059O',
                '05E500153O',
                '96E500154O',
                '06E500188O',
                '97F020003C',
                '89E100353N',
                '13F035005F',
                '09F100477N',
                '06E010008B',
                '12F010011B',
                '08E090002M',
                '08F101322N',
                '19E000134A',
                '01F500246O',
                '99E101863N',
                '93F101865N',
                '92E075035L',
                '18F101874N',
                '17A101881N',
                '18C101884N',
                '12E101933N',
                '97E000136A',
                '03F000144A',
                '13E027006E',
                '10E027012E',
                '90F000233A',
                '01F090011M',
                '10F020020C',
                '13F055033J',
                '20F025017D',
                '17E106740N',
                '18F000451A',
                '20E090027M',
                '21E010076B',
                '21E111673N',
                '21E111674N',
                '21E075158L',
                '21E020033C',
                '21E000588A',
                '21E112212N',
                '21E090038M',
                '21F025022D',
                '21F501569O',
                '21F501571O',
                '21F112367N',
                '21F112387N',
                '21F010078B',
                '21E112433N',
                '21F010079B',
                '21F010080B',
                '21F112858N',
                '21F113010N',
                '21F045052I',
                '21F075166L',
                '21F045053I',
                '21F020034C',
                '21F113196N',
                '21F113197N',
                '21F501719O',
                '21F113693N',
                '21F045055I',
                '21F020036C',
                '21F113704N',
                '21M000684A'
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
                    'date' => '2022-07-09',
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
        $startDate = '2022-09-01';
        $endDate = '2022-09-30';
        $getEmployee = DB::table('hr_as_basic_info')
        //->where(DB::raw('DATE_FORMAT(as_status_date, "%Y-%m")'), $startDate)
        ->whereBetween('as_doj', [$startDate, $endDate])
        ->where('as_status', 1)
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
        return $d;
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
        $startDate = '2022-05-01';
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
        return  '';
    }
    
    public function asSomeActuralForBuyerMode()
    {

        $buyerId = 8; //3 = ceil2, 4 = ceil4
        $getAssIds = [
            '19H500338O'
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
            '22A000692A',
            '22A117824N',
            '22A117874N',
            '22A117884N',
            '22A117873N',
            '19K500665O',
            '22A502202O',
            '22A502206O',
            '22A502225O'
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
        $data = [
        ];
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
    
    public function earnLeaveBalance($value='')
    {
        $year = 2021;
        $data = array(
            '18J102094N' => array('el2020' => '12.66', 'el2021' => '16.17'),
            '18A000264A' => array('el2020' => '16.34', 'el2021' => '17.00'),
            '14B000093A' => array('el2020' => '15.80', 'el2021' => '16.94'),
            '19L106343N' => array('el2020' => '8.89', 'el2021' => '16.67'),
            '18C102092N' => array('el2020' => '14.77', 'el2021' => '16.39'),
            '19A102179N' => array('el2020' => '15.75', 'el2021' => '16.56'),
            '19D102165N' => array('el2020' => '13.17', 'el2021' => '16.39'),
            '18M102422N' => array('el2020' => '12.13', 'el2021' => '16.33'),
            '18G102362N' => array('el2020' => '14.13', 'el2021' => '16.67'),
            '19M109576N' => array('el2020' => '8.14', 'el2021' => '16.00'),
            '19J102275N' => array('el2020' => '10.67', 'el2021' => '16.44'),
            '19K106010N' => array('el2020' => '10.03', 'el2021' => '16.78'),
            '19M109581N' => array('el2020' => '8.00', 'el2021' => '15.28'),
            '18E102356N' => array('el2020' => '14.68', 'el2021' => '16.56'),
            '18E102370N' => array('el2020' => '14.07', 'el2021' => '16.56'),
            '19H102229N' => array('el2020' => '10.75', 'el2021' => '16.56'),
            '18J102340N' => array('el2020' => '13.16', 'el2021' => '16.44'),
            '19H102218N' => array('el2020' => '10.72', 'el2021' => '16.50'),
            '18J102343N' => array('el2020' => '13.05', 'el2021' => '11.61'),
            '18J102336N' => array('el2020' => '13.09', 'el2021' => '16.11'),
            '19K106011N' => array('el2020' => '9.37', 'el2021' => '16.17'),
            '18J102331N' => array('el2020' => '12.84', 'el2021' => '16.78'),
            '19D102160N' => array('el2020' => '13.28', 'el2021' => '15.78'),
            '19M109592N' => array('el2020' => '8.06', 'el2021' => '16.61'),
            '18G102346N' => array('el2020' => '13.16', 'el2021' => '16.22'),
            '18J102323N' => array('el2020' => '12.56', 'el2021' => '15.94'),
            '18J102328N' => array('el2020' => '12.70', 'el2021' => '16.39'),
            '18C102396N' => array('el2020' => '15.00', 'el2021' => '16.28'),
            '18J102326N' => array('el2020' => '13.40', 'el2021' => '16.61'),
            '19F102159N' => array('el2020' => '12.12', 'el2021' => '16.94'),
            '18J102334N' => array('el2020' => '13.21', 'el2021' => '16.78'),
            '15K102489N' => array('el2020' => '15.44', 'el2021' => '16.06'),
            '18J102319N' => array('el2020' => '12.71', 'el2021' => '16.17'),
            '19A102178N' => array('el2020' => '15.31', 'el2021' => '16.50'),
            '19K106016N' => array('el2020' => '9.48', 'el2021' => '14.61'),
            '19C102290N' => array('el2020' => '14.34', 'el2021' => '16.56'),
            '19M109608N' => array('el2020' => '8.17', 'el2021' => '16.22'),
            '19J102261N' => array('el2020' => '10.47', 'el2021' => '16.06'),
            '19E102147N' => array('el2020' => '12.56', 'el2021' => '15.78'),
            '19E102211N' => array('el2020' => '13.12', 'el2021' => '16.78'),
            '19B102246N' => array('el2020' => '15.17', 'el2021' => '17.00'),
            '18J102462N' => array('el2020' => '12.92', 'el2021' => '16.44'),
            '18J102473N' => array('el2020' => '13.14', 'el2021' => '16.50'),
            '18J102459N' => array('el2020' => '12.70', 'el2021' => '16.17'),
            '19M109616N' => array('el2020' => '8.14', 'el2021' => '15.78'),
            '18J102451N' => array('el2020' => '13.00', 'el2021' => '16.06'),
            '18J102454N' => array('el2020' => '13.09', 'el2021' => '16.72'),
            '19C102285N' => array('el2020' => '14.12', 'el2021' => '16.39'),
            '19F102145N' => array('el2020' => '11.92', 'el2021' => '16.39'),
            '18J102458N' => array('el2020' => '12.87', 'el2021' => '16.39'),
            '18J102461N' => array('el2020' => '13.02', 'el2021' => '16.33'),
            '19F102307N' => array('el2020' => '12.17', 'el2021' => '16.83'),
            '19F102311N' => array('el2020' => '11.70', 'el2021' => '16.61'),
            '18K102447N' => array('el2020' => '12.89', 'el2021' => '16.61'),
            '19F102149N' => array('el2020' => '12.14', 'el2021' => '16.56'),
            '18K102455N' => array('el2020' => '12.88', 'el2021' => '16.89'),
            '19M109645N' => array('el2020' => '7.83', 'el2021' => '16.33'),
            '18K102436N' => array('el2020' => '12.75', 'el2021' => '16.22'),
            '18K102434N' => array('el2020' => '12.52', 'el2021' => '16.28'),
            '18K102441N' => array('el2020' => '12.84', 'el2021' => '16.50'),
            '19G102272N' => array('el2020' => '11.83', 'el2021' => '16.72'),
            '18K102431N' => array('el2020' => '12.52', 'el2021' => '16.39'),
            '18K102445N' => array('el2020' => '12.48', 'el2021' => '16.22'),
            '19K106037N' => array('el2020' => '9.33', 'el2021' => '16.78'),
            '19M109659N' => array('el2020' => '7.92', 'el2021' => '15.94'),
            '19C102169N' => array('el2020' => '14.06', 'el2021' => '16.72'),
            '05L102099N' => array('el2020' => '15.91', 'el2021' => '16.67'),
            '19C102324N' => array('el2020' => '14.23', 'el2021' => '16.78'),
            '19F102284N' => array('el2020' => '11.47', 'el2021' => '15.94'),
            '18C102391N' => array('el2020' => '14.36', 'el2021' => '15.28'),
            '19F102243N' => array('el2020' => '12.08', 'el2021' => '16.11'),
            '19J102258N' => array('el2020' => '9.48', 'el2021' => '15.22'),
            '18L102433N' => array('el2020' => '12.34', 'el2021' => '16.94'),
            '19F102240N' => array('el2020' => '11.95', 'el2021' => '16.83'),
            '18B102380N' => array('el2020' => '15.52', 'el2021' => '16.72'),
            '19F102193N' => array('el2020' => '11.64', 'el2021' => '16.39'),
            '19G102277N' => array('el2020' => '11.50', 'el2021' => '16.06'),
            '18B102386N' => array('el2020' => '15.54', 'el2021' => '16.72'),
            '18M102200N' => array('el2020' => '12.06', 'el2021' => '15.72'),
            '19K106030N' => array('el2020' => '9.22', 'el2021' => '15.94'),
            '18C102401N' => array('el2020' => '15.02', 'el2021' => '16.28'),
            '18C102379N' => array('el2020' => '14.51', 'el2021' => '15.50'),
            '19K106031N' => array('el2020' => '9.17', 'el2021' => '16.44'),
            '19A102176N' => array('el2020' => '15.53', 'el2021' => '16.44'),
            '19J102248N' => array('el2020' => '9.75', 'el2021' => '16.11'),
            '19M106285N' => array('el2020' => '8.72', 'el2021' => '16.78'),
            '19J109704N' => array('el2020' => '9.83', 'el2021' => '15.94'),
            '19G102276N' => array('el2020' => '11.70', 'el2021' => '16.11'),
            '19G102287N' => array('el2020' => '11.75', 'el2021' => '16.22'),
            '19J102214N' => array('el2020' => '9.95', 'el2021' => '16.22'),
            '19B102241N' => array('el2020' => '15.25', 'el2021' => '16.22'),
            '19L106287N' => array('el2020' => '8.95', 'el2021' => '16.22'),
            '19L106288N' => array('el2020' => '9.11', 'el2021' => '16.61'),
            '18G102354N' => array('el2020' => '13.50', 'el2021' => '15.83'),
            '18G102359N' => array('el2020' => '13.91', 'el2021' => '16.83'),
            '19L106293N' => array('el2020' => '9.17', 'el2021' => '16.61'),
            '19L106300N' => array('el2020' => '8.95', 'el2021' => '16.44'),
            '19L106307N' => array('el2020' => '9.00', 'el2021' => '16.72'),
            '19L109759N' => array('el2020' => '8.50', 'el2021' => '16.72'),
            '18B102375N' => array('el2020' => '15.75', 'el2021' => '16.89'),
            '19L109762N' => array('el2020' => '8.17', 'el2021' => '15.83'),
            '18A102492N' => array('el2020' => '15.28', 'el2021' => '15.94'),
            '18G109771N' => array('el2020' => '13.92', 'el2021' => '16.72'),
            '18B102378N' => array('el2020' => '15.49', 'el2021' => '16.17'),
            '19L106328N' => array('el2020' => '8.36', 'el2021' => '16.50'),
            '19L106331N' => array('el2020' => '8.86', 'el2021' => '16.44'),
            '19L106335N' => array('el2020' => '8.81', 'el2021' => '16.72'),
            '18C102384N' => array('el2020' => '15.13', 'el2021' => '16.39'),
            '18C102409N' => array('el2020' => '14.24', 'el2021' => '16.39'),
            '18C102405N' => array('el2020' => '14.99', 'el2021' => '17.00'),
            '18C102408N' => array('el2020' => '15.03', 'el2021' => '16.50'),
            '18C102407N' => array('el2020' => '14.98', 'el2021' => '16.44'),
            '18G102341N' => array('el2020' => '13.43', 'el2021' => '16.33'),
            '15M102494N' => array('el2020' => '15.90', 'el2021' => '16.72'),
            '18C102399N' => array('el2020' => '14.96', 'el2021' => '15.67'),
            '18D102361N' => array('el2020' => '14.41', 'el2021' => '16.56'),
            '18D102365N' => array('el2020' => '14.53', 'el2021' => '16.06'),
            '18A102467N' => array('el2020' => '15.82', 'el2021' => '16.83'),
            '18B102381N' => array('el2020' => '15.44', 'el2021' => '16.28'),
            '18A102484N' => array('el2020' => '15.67', 'el2021' => '16.33'),
            '18A102093N' => array('el2020' => '15.17', 'el2021' => '16.61'),
            '18A102481N' => array('el2020' => '15.62', 'el2021' => '16.28'),
            '18A102471N' => array('el2020' => '15.85', 'el2021' => '16.44'),
            '18A102479N' => array('el2020' => '15.56', 'el2021' => '16.83'),
            '19M109938N' => array('el2020' => '8.08', 'el2021' => '16.94'),
            '18G102074N' => array('el2020' => '13.79', 'el2021' => '16.61'),
            '18G102353N' => array('el2020' => '13.96', 'el2021' => '16.61'),
            '19F102045N' => array('el2020' => '11.59', 'el2021' => '16.22'),
            '19M109944N' => array('el2020' => '8.14', 'el2021' => '16.39'),
            '18C102078N' => array('el2020' => '15.12', 'el2021' => '16.39'),
            '18C102081N' => array('el2020' => '15.34', 'el2021' => '16.83'),
            '18K102439N' => array('el2020' => '12.66', 'el2021' => '16.89'),
            '18G102084N' => array('el2020' => '13.70', 'el2021' => '16.89'),
            '18G102069N' => array('el2020' => '13.74', 'el2021' => '16.83'),
            '19A102048N' => array('el2020' => '15.33', 'el2021' => '16.00'),
            '18A102029N' => array('el2020' => '15.48', 'el2021' => '16.44'),
            '19G102023N' => array('el2020' => '11.64', 'el2021' => '16.72'),
            '19F102028N' => array('el2020' => '11.64', 'el2021' => '15.89'),
            '18J102332N' => array('el2020' => '13.16', 'el2021' => '16.50'),
            '19M110062N' => array('el2020' => '7.64', 'el2021' => '17.00'),
            '19A102083N' => array('el2020' => '15.20', 'el2021' => '16.83'),
            '19K106044N' => array('el2020' => '9.78', 'el2021' => '16.56'),
            '18D102425N' => array('el2020' => '14.95', 'el2021' => '16.94'),
            '18J102082N' => array('el2020' => '13.24', 'el2021' => '16.67'),
            '19A102089N' => array('el2020' => '15.56', 'el2021' => '15.89'),
            '18B102392N' => array('el2020' => '15.31', 'el2021' => '15.83'),
            '18B102076N' => array('el2020' => '15.45', 'el2021' => '16.17'),
            '19J102035N' => array('el2020' => '10.31', 'el2021' => '16.44'),
            '19J102033N' => array('el2020' => '9.89', 'el2021' => '16.11'),
            '19A102025N' => array('el2020' => '15.64', 'el2021' => '15.94'),
            '19M110077N' => array('el2020' => '8.12', 'el2021' => '16.22'),
            '18C102395N' => array('el2020' => '15.22', 'el2021' => '16.94'),
            '18C102402N' => array('el2020' => '14.88', 'el2021' => '16.78'),
            '19A102064N' => array('el2020' => '15.69', 'el2021' => '16.89'),
            '19B102253N' => array('el2020' => '14.61', 'el2021' => '16.00'),
            '19B102034N' => array('el2020' => '15.17', 'el2021' => '16.50'),
            '18D102388N' => array('el2020' => '14.46', 'el2021' => '16.28'),
            '19A102024N' => array('el2020' => '15.56', 'el2021' => '16.50'),
            '19B102041N' => array('el2020' => '14.95', 'el2021' => '15.00'),
            '16M102364N' => array('el2020' => '12.21', 'el2021' => '15.67'),
            '18C102418N' => array('el2020' => '15.16', 'el2021' => '16.83'),
            '19L106278N' => array('el2020' => '8.95', 'el2021' => '16.94'),
            '18G500270O' => array('el2020' => '13.23', 'el2021' => '16.72'),
            '18J500294O' => array('el2020' => '12.79', 'el2021' => '16.56'),
            '18J500309O' => array('el2020' => '13.10', 'el2021' => '17.11'),
            '18C500260O' => array('el2020' => '15.30', 'el2021' => '16.83'),
            '19H500298O' => array('el2020' => '10.78', 'el2021' => '16.72'),
            '19F500313O' => array('el2020' => '11.92', 'el2021' => '17.17'),
            '19F500310O' => array('el2020' => '11.75', 'el2021' => '16.94'),
            '19F500314O' => array('el2020' => '12.28', 'el2021' => '16.44'),
            '19F500330O' => array('el2020' => '12.14', 'el2021' => '16.39'),
            '19J500316O' => array('el2020' => '10.03', 'el2021' => '16.50'),
            '19J500284O' => array('el2020' => '10.64', 'el2021' => '16.72'),
            '18B500331O' => array('el2020' => '15.27', 'el2021' => '16.83'),
            '18C500263O' => array('el2020' => '14.77', 'el2021' => '16.72'),
            '17K500097O' => array('el2020' => '14.28', 'el2021' => '16.56'),
            '18B500323O' => array('el2020' => '15.31', 'el2021' => '16.39'),
            '18D500264O' => array('el2020' => '14.51', 'el2021' => '16.78'),
            '19M110142N' => array('el2020' => '8.11', 'el2021' => '16.56'),
            '18D102557N' => array('el2020' => '14.29', 'el2021' => '16.56'),
            '18H102544N' => array('el2020' => '12.88', 'el2021' => '16.83'),
            '19J065093K' => array('el2020' => '10.61', 'el2021' => '16.22'),
            '19J102549N' => array('el2020' => '10.42', 'el2021' => '16.72'),
            '19K105989N' => array('el2020' => '9.39', 'el2021' => '15.06'),
            '19L106272N' => array('el2020' => '8.84', 'el2021' => '16.78'),
            '19L106276N' => array('el2020' => '8.59', 'el2021' => '16.50'),
            '18B075050L' => array('el2020' => '15.35', 'el2021' => '16.44'),
            '18A000197A' => array('el2020' => '14.80', 'el2021' => '16.94'),
            '18A065095K' => array('el2020' => '15.80', 'el2021' => '16.44'),
            '18A065094K' => array('el2020' => '15.82', 'el2021' => '16.61'),
            '13D000201A' => array('el2020' => '16.56', 'el2021' => '16.67'),
            '18D000200A' => array('el2020' => '14.67', 'el2021' => '16.89'),
            '18A000219A' => array('el2020' => '15.87', 'el2021' => '15.83'),
            '18J000220A' => array('el2020' => '12.82', 'el2021' => '16.67'),
            '19M027049E' => array('el2020' => '8.00', 'el2021' => '16.61'),
            '19B000215A' => array('el2020' => '14.95', 'el2021' => '17.06'),
            '19J000223A' => array('el2020' => '9.94', 'el2021' => '16.78'),
            '19F102133N' => array('el2020' => '11.45', 'el2021' => '16.39'),
            '18G102519N' => array('el2020' => '13.74', 'el2021' => '17.11'),
            '18B102529N' => array('el2020' => '15.06', 'el2021' => '15.89'),
            '12H102491N' => array('el2020' => '15.77', 'el2021' => '16.28'),
            '19F102518N' => array('el2020' => '12.03', 'el2021' => '16.94'),
            '19D102496N' => array('el2020' => '13.75', 'el2021' => '16.22'),
            '18C102527N' => array('el2020' => '14.95', 'el2021' => '16.56'),
            '16L102495N' => array('el2020' => '14.36', 'el2021' => '16.56'),
            '19F102517N' => array('el2020' => '12.12', 'el2021' => '17.11'),
            '18C102531N' => array('el2020' => '14.71', 'el2021' => '17.00'),
            '18D102497N' => array('el2020' => '14.61', 'el2021' => '17.22'),
            '17L102511N' => array('el2020' => '13.93', 'el2021' => '16.28'),
            '19K105993N' => array('el2020' => '9.67', 'el2021' => '16.89'),
            '19K105995N' => array('el2020' => '9.06', 'el2021' => '16.94'),
            '19K105998N' => array('el2020' => '9.70', 'el2021' => '16.50'),
            '18A102522N' => array('el2020' => '15.77', 'el2021' => '16.72'),
            '19M110193N' => array('el2020' => '8.28', 'el2021' => '16.56'),
            '19J102503N' => array('el2020' => '10.61', 'el2021' => '16.94'),
            '19M110196N' => array('el2020' => '7.95', 'el2021' => '17.06'),
            '18B102526N' => array('el2020' => '15.39', 'el2021' => '16.50'),
            '19K000250A' => array('el2020' => '9.84', 'el2021' => '16.72'),
            '11L000096A' => array('el2020' => '15.64', 'el2021' => '16.89'),
            '19K000469A' => array('el2020' => '9.67', 'el2021' => '16.83'),
            '20M000501A' => array('el2020' => '1.22', 'el2021' => '16.72'),
            '20F109558N' => array('el2020' => '9.00', 'el2021' => '15.72'),
            '20H109563N' => array('el2020' => '6.22', 'el2021' => '16.11'),
            '20J109564N' => array('el2020' => '5.22', 'el2021' => '16.33'),
            '21A109566N' => array('el2020' => '0.00', 'el2021' => '15.83'),
            '21B110439N' => array('el2020' => '0.00', 'el2021' => '15.17'),
            '20M109568N' => array('el2020' => '1.33', 'el2021' => '16.28'),
            '20L109577N' => array('el2020' => '2.06', 'el2021' => '16.56'),
            '20G109582N' => array('el2020' => '8.17', 'el2021' => '13.00'),
            '20G109587N' => array('el2020' => '8.11', 'el2021' => '17.00'),
            '21D111209N' => array('el2020' => '0.00', 'el2021' => '12.28'),
            '21A109588N' => array('el2020' => '0.00', 'el2021' => '16.22'),
            '20G109589N' => array('el2020' => '8.00', 'el2021' => '16.44'),
            '20L109590N' => array('el2020' => '2.83', 'el2021' => '15.72'),
            '21D111552N' => array('el2020' => '0.00', 'el2021' => '11.22'),
            '21D111607N' => array('el2020' => '0.00', 'el2021' => '12.06'),
            '20J109595N' => array('el2020' => '5.56', 'el2021' => '15.61'),
            '20H109597N' => array('el2020' => '6.94', 'el2021' => '16.50'),
            '20H109598N' => array('el2020' => '6.50', 'el2021' => '16.00'),
            '20G109614N' => array('el2020' => '8.11', 'el2021' => '16.44'),
            '20H109615N' => array('el2020' => '6.78', 'el2021' => '15.83'),
            '21A109617N' => array('el2020' => '0.00', 'el2021' => '15.89'),
            '20G109622N' => array('el2020' => '8.17', 'el2021' => '16.56'),
            '20G109628N' => array('el2020' => '7.89', 'el2021' => '15.61'),
            '20G109629N' => array('el2020' => '7.94', 'el2021' => '16.28'),
            '20K109630N' => array('el2020' => '4.22', 'el2021' => '16.17'),
            '20M109632N' => array('el2020' => '1.39', 'el2021' => '16.56'),
            '21B109634N' => array('el2020' => '0.00', 'el2021' => '15.06'),
            '20H109642N' => array('el2020' => '6.67', 'el2021' => '16.56'),
            '20H109646N' => array('el2020' => '6.61', 'el2021' => '13.44'),
            '20H109649N' => array('el2020' => '6.89', 'el2021' => '16.67'),
            '21A109655N' => array('el2020' => '0.00', 'el2021' => '15.72'),
            '20H109656N' => array('el2020' => '6.72', 'el2021' => '16.22'),
            '20H109658N' => array('el2020' => '6.67', 'el2021' => '13.72'),
            '20H109661N' => array('el2020' => '6.94', 'el2021' => '16.78'),
            '20H109662N' => array('el2020' => '6.89', 'el2021' => '16.67'),
            '20H109664N' => array('el2020' => '6.94', 'el2021' => '16.39'),
            '20H109670N' => array('el2020' => '6.67', 'el2021' => '16.44'),
            '21C110991N' => array('el2020' => '0.00', 'el2021' => '14.00'),
            '20H109672N' => array('el2020' => '6.72', 'el2021' => '16.06'),
            '20H109673N' => array('el2020' => '6.67', 'el2021' => '16.33'),
            '20H109674N' => array('el2020' => '6.50', 'el2021' => '16.61'),
            '20H109677N' => array('el2020' => '6.94', 'el2021' => '16.72'),
            '21B109679N' => array('el2020' => '0.00', 'el2021' => '13.72'),
            '21B109684N' => array('el2020' => '0.00', 'el2021' => '15.39'),
            '20H109687N' => array('el2020' => '6.78', 'el2021' => '16.33'),
            '20M109694N' => array('el2020' => '1.11', 'el2021' => '10.78'),
            '20H109698N' => array('el2020' => '6.61', 'el2021' => '16.56'),
            '20H109705N' => array('el2020' => '6.50', 'el2021' => '16.28'),
            '20L109709N' => array('el2020' => '1.67', 'el2021' => '16.56'),
            '20H109713N' => array('el2020' => '6.44', 'el2021' => '16.28'),
            '21C110997N' => array('el2020' => '0.00', 'el2021' => '13.72'),
            '20K109724N' => array('el2020' => '4.28', 'el2021' => '16.67'),
            '20J109727N' => array('el2020' => '5.61', 'el2021' => '15.61'),
            '20M109732N' => array('el2020' => '1.22', 'el2021' => '16.83'),
            '21A109736N' => array('el2020' => '0.00', 'el2021' => '16.89'),
            '20K109751N' => array('el2020' => '4.17', 'el2021' => '16.56'),
            '20K109753N' => array('el2020' => '4.11', 'el2021' => '16.72'),
            '20K109754N' => array('el2020' => '3.83', 'el2021' => '14.78'),
            '20K109761N' => array('el2020' => '3.94', 'el2021' => '17.00'),
            '21C111004N' => array('el2020' => '0.00', 'el2021' => '13.78'),
            '20K109764N' => array('el2020' => '3.94', 'el2021' => '16.94'),
            '21A109769N' => array('el2020' => '0.00', 'el2021' => '15.17'),
            '20K109770N' => array('el2020' => '3.78', 'el2021' => '16.11'),
            '20K109772N' => array('el2020' => '3.78', 'el2021' => '17.11'),
            '20K109775N' => array('el2020' => '3.44', 'el2021' => '16.22'),
            '20K109781N' => array('el2020' => '3.89', 'el2021' => '16.61'),
            '20L109786N' => array('el2020' => '2.56', 'el2021' => '16.67'),
            '20L109790N' => array('el2020' => '2.17', 'el2021' => '16.17'),
            '20L109794N' => array('el2020' => '1.67', 'el2021' => '16.94'),
            '21D111441N' => array('el2020' => '0.00', 'el2021' => '12.06'),
            '20M109797N' => array('el2020' => '1.39', 'el2021' => '15.94'),
            '20M109798N' => array('el2020' => '1.39', 'el2021' => '16.22'),
            '20M109799N' => array('el2020' => '1.39', 'el2021' => '16.83'),
            '20M109801N' => array('el2020' => '1.39', 'el2021' => '16.72'),
            '20M109804N' => array('el2020' => '1.28', 'el2021' => '16.67'),
            '20M109814N' => array('el2020' => '1.39', 'el2021' => '16.56'),
            '20M109817N' => array('el2020' => '1.33', 'el2021' => '16.61'),
            '20M109818N' => array('el2020' => '1.33', 'el2021' => '16.72'),
            '20M109820N' => array('el2020' => '1.33', 'el2021' => '16.44'),
            '20M109827N' => array('el2020' => '1.33', 'el2021' => '16.50'),
            '20M109830N' => array('el2020' => '1.22', 'el2021' => '16.61'),
            '20M109833N' => array('el2020' => '1.33', 'el2021' => '15.83'),
            '21C111014N' => array('el2020' => '0.00', 'el2021' => '13.56'),
            '20M109855N' => array('el2020' => '1.22', 'el2021' => '15.83'),
            '20M109859N' => array('el2020' => '0.72', 'el2021' => '16.72'),
            '21A109874N' => array('el2020' => '0.00', 'el2021' => '15.89'),
            '21A109876N' => array('el2020' => '0.00', 'el2021' => '16.33'),
            '21A109877N' => array('el2020' => '0.00', 'el2021' => '16.72'),
            '21A109885N' => array('el2020' => '0.00', 'el2021' => '15.28'),
            '21A109907N' => array('el2020' => '0.00', 'el2021' => '16.56'),
            '21A109921N' => array('el2020' => '0.00', 'el2021' => '15.72'),
            '21A109929N' => array('el2020' => '0.00', 'el2021' => '16.00'),
            '21B110447N' => array('el2020' => '0.00', 'el2021' => '13.22'),
            '21C111016N' => array('el2020' => '0.00', 'el2021' => '13.28'),
            '21C111028N' => array('el2020' => '0.00', 'el2021' => '12.78'),
            '21C111029N' => array('el2020' => '0.00', 'el2021' => '13.72'),
            '21C111030N' => array('el2020' => '0.00', 'el2021' => '12.61'),
            '21C111032N' => array('el2020' => '0.00', 'el2021' => '12.61'),
            '21C111033N' => array('el2020' => '0.00', 'el2021' => '13.28'),
            '21C111039N' => array('el2020' => '0.00', 'el2021' => '13.33'),
            '21C111043N' => array('el2020' => '0.00', 'el2021' => '13.00'),
            '20K109937N' => array('el2020' => '4.17', 'el2021' => '16.28'),
            '21D111277N' => array('el2020' => '0.00', 'el2021' => '12.61'),
            '20M109949N' => array('el2020' => '1.33', 'el2021' => '16.33'),
            '20G109952N' => array('el2020' => '8.06', 'el2021' => '16.39'),
            '20M109954N' => array('el2020' => '1.00', 'el2021' => '16.44'),
            '20M109957N' => array('el2020' => '1.00', 'el2021' => '16.61'),
            '20M109959N' => array('el2020' => '1.39', 'el2021' => '16.61'),
            '20M109963N' => array('el2020' => '1.00', 'el2021' => '16.72'),
            '20G109964N' => array('el2020' => '8.00', 'el2021' => '16.50'),
            '21C111048N' => array('el2020' => '0.00', 'el2021' => '13.67'),
            '21C111094N' => array('el2020' => '0.00', 'el2021' => '13.33'),
            '20G109969N' => array('el2020' => '7.83', 'el2021' => '15.06'),
            '21D111314N' => array('el2020' => '0.00', 'el2021' => '12.67'),
            '20M109975N' => array('el2020' => '1.00', 'el2021' => '16.78'),
            '20G109979N' => array('el2020' => '8.06', 'el2021' => '16.28'),
            '20M109980N' => array('el2020' => '1.22', 'el2021' => '16.17'),
            '20M109985N' => array('el2020' => '0.39', 'el2021' => '15.94'),
            '21A109988N' => array('el2020' => '0.00', 'el2021' => '16.94'),
            '21A109990N' => array('el2020' => '0.00', 'el2021' => '17.00'),
            '21A109991N' => array('el2020' => '0.00', 'el2021' => '16.56'),
            '21A109993N' => array('el2020' => '0.00', 'el2021' => '16.33'),
            '21A109995N' => array('el2020' => '0.00', 'el2021' => '16.50'),
            '21A109997N' => array('el2020' => '0.00', 'el2021' => '16.78'),
            '21A110001N' => array('el2020' => '0.00', 'el2021' => '16.17'),
            '21A110002N' => array('el2020' => '0.00', 'el2021' => '16.89'),
            '21A110005N' => array('el2020' => '0.00', 'el2021' => '16.78'),
            '21A110006N' => array('el2020' => '0.00', 'el2021' => '16.17'),
            '21A111324N' => array('el2020' => '0.00', 'el2021' => '12.39'),
            '21A110008N' => array('el2020' => '0.00', 'el2021' => '16.17'),
            '21A110009N' => array('el2020' => '0.00', 'el2021' => '16.39'),
            '21A110011N' => array('el2020' => '0.00', 'el2021' => '16.39'),
            '20G110012N' => array('el2020' => '7.94', 'el2021' => '16.56'),
            '21A110017N' => array('el2020' => '0.00', 'el2021' => '16.33'),
            '21A110019N' => array('el2020' => '0.00', 'el2021' => '16.22'),
            '21A110022N' => array('el2020' => '0.00', 'el2021' => '16.39'),
            '21A110025N' => array('el2020' => '0.00', 'el2021' => '16.28'),
            '21A110029N' => array('el2020' => '0.00', 'el2021' => '16.17'),
            '21A110031N' => array('el2020' => '0.00', 'el2021' => '16.11'),
            '21A110032N' => array('el2020' => '0.00', 'el2021' => '16.94'),
            '21A110043N' => array('el2020' => '0.00', 'el2021' => '16.44'),
            '21A110044N' => array('el2020' => '0.00', 'el2021' => '16.00'),
            '21A110047N' => array('el2020' => '0.00', 'el2021' => '15.61'),
            '21A110052N' => array('el2020' => '0.00', 'el2021' => '15.28'),
            '21B110229N' => array('el2020' => '0.00', 'el2021' => '14.78'),
            '21C111054N' => array('el2020' => '0.00', 'el2021' => '13.33'),
            '21C111055N' => array('el2020' => '0.00', 'el2021' => '13.33'),
            '21C111059N' => array('el2020' => '0.00', 'el2021' => '13.56'),
            '21C111080N' => array('el2020' => '0.00', 'el2021' => '12.89'),
            '21D111346N' => array('el2020' => '0.00', 'el2021' => '12.39'),
            '21D111461N' => array('el2020' => '0.00', 'el2021' => '12.00'),
            '20M110063N' => array('el2020' => '1.17', 'el2021' => '16.78'),
            '20L110064N' => array('el2020' => '1.78', 'el2021' => '16.56'),
            '20L110065N' => array('el2020' => '2.28', 'el2021' => '16.94'),
            '20G110067N' => array('el2020' => '8.00', 'el2021' => '16.67'),
            '20G110070N' => array('el2020' => '7.89', 'el2021' => '16.83'),
            '20G110072N' => array('el2020' => '7.83', 'el2021' => '16.83'),
            '20G110076N' => array('el2020' => '7.67', 'el2021' => '16.83'),
            '20G110080N' => array('el2020' => '7.44', 'el2021' => '16.78'),
            '20K110081N' => array('el2020' => '3.89', 'el2021' => '16.72'),
            '20L110082N' => array('el2020' => '2.33', 'el2021' => '16.83'),
            '20L110089N' => array('el2020' => '2.28', 'el2021' => '16.83'),
            '20L110091N' => array('el2020' => '2.28', 'el2021' => '16.56'),
            '20L110092N' => array('el2020' => '2.22', 'el2021' => '17.00'),
            '20L110099N' => array('el2020' => '1.94', 'el2021' => '16.78'),
            '20L110107N' => array('el2020' => '2.22', 'el2021' => '16.44'),
            '20L110108N' => array('el2020' => '2.33', 'el2021' => '15.89'),
            '20L110110N' => array('el2020' => '2.17', 'el2021' => '16.39'),
            '20L110112N' => array('el2020' => '2.22', 'el2021' => '15.89'),
            '20L110114N' => array('el2020' => '2.22', 'el2021' => '16.50'),
            '20L110115N' => array('el2020' => '2.22', 'el2021' => '16.06'),
            '20L110117N' => array('el2020' => '2.22', 'el2021' => '16.06'),
            '21B110118N' => array('el2020' => '0.00', 'el2021' => '14.56'),
            '20J110120N' => array('el2020' => '5.67', 'el2021' => '16.11'),
            '20G110121N' => array('el2020' => '8.11', 'el2021' => '16.56'),
            '20G501205O' => array('el2020' => '8.11', 'el2021' => '16.39'),
            '20J501208O' => array('el2020' => '5.61', 'el2021' => '17.06'),
            '20H501211O' => array('el2020' => '6.28', 'el2021' => '16.33'),
            '21B501213O' => array('el2020' => '0.00', 'el2021' => '14.50'),
            '20K501215O' => array('el2020' => '4.22', 'el2021' => '16.17'),
            '20K501218O' => array('el2020' => '4.28', 'el2021' => '16.33'),
            '20K501219O' => array('el2020' => '4.28', 'el2021' => '16.00'),
            '20M110126N' => array('el2020' => '1.11', 'el2021' => '17.00'),
            '20L501222O' => array('el2020' => '2.83', 'el2021' => '16.50'),
            '20M501228O' => array('el2020' => '1.39', 'el2021' => '16.17'),
            '20M110131N' => array('el2020' => '0.39', 'el2021' => '16.72'),
            '21A501240O' => array('el2020' => '0.00', 'el2021' => '16.50'),
            '21A501241O' => array('el2020' => '0.00', 'el2021' => '16.83'),
            '21A501242O' => array('el2020' => '0.00', 'el2021' => '16.56'),
            '21A501243O' => array('el2020' => '0.00', 'el2021' => '15.44'),
            '21B501245O' => array('el2020' => '0.00', 'el2021' => '14.39'),
            '21B501283O' => array('el2020' => '0.00', 'el2021' => '14.83'),
            '20L110145N' => array('el2020' => '2.72', 'el2021' => '15.78'),
            '20J110147N' => array('el2020' => '5.72', 'el2021' => '16.89'),
            '20L110148N' => array('el2020' => '2.33', 'el2021' => '17.06'),
            '21A110151N' => array('el2020' => '0.00', 'el2021' => '16.50'),
            '21B110201N' => array('el2020' => '0.00', 'el2021' => '14.67'),
            '20L110153N' => array('el2020' => '2.17', 'el2021' => '15.89'),
            '20M110156N' => array('el2020' => '1.33', 'el2021' => '15.83'),
            '20L110160N' => array('el2020' => '2.00', 'el2021' => '15.78'),
            '20M110162N' => array('el2020' => '1.39', 'el2021' => '16.89'),
            '20M110163N' => array('el2020' => '0.50', 'el2021' => '16.83'),
            '21A110165N' => array('el2020' => '0.00', 'el2021' => '17.06'),
            '21A027047E' => array('el2020' => '0.00', 'el2021' => '16.89'),
            '20K027048E' => array('el2020' => '4.28', 'el2021' => '16.78'),
            '20L110166N' => array('el2020' => '2.22', 'el2021' => '16.78'),
            '20C000548A' => array('el2020' => '12.72', 'el2021' => '16.50'),
            '21D000582A' => array('el2020' => '0.00', 'el2021' => '12.61'),
            '20M027050E' => array('el2020' => '1.22', 'el2021' => '16.94'),
            '20M027051E' => array('el2020' => '1.39', 'el2021' => '16.67'),
            '21A027052E' => array('el2020' => '0.00', 'el2021' => '17.00'),
            '21B027053E' => array('el2020' => '0.00', 'el2021' => '15.33'),
            '20M110170N' => array('el2020' => '1.11', 'el2021' => '16.17'),
            '20M110171N' => array('el2020' => '1.22', 'el2021' => '16.44'),
            '20M110176N' => array('el2020' => '0.39', 'el2021' => '16.61'),
            '20M110183N' => array('el2020' => '0.39', 'el2021' => '16.11'),
            '20M110186N' => array('el2020' => '0.39', 'el2021' => '16.83'),
            '21A110197N' => array('el2020' => '0.00', 'el2021' => '16.83'),
            '21A110199N' => array('el2020' => '0.00', 'el2021' => '16.00'),
            '21E111711N' => array('el2020' => '0.00', 'el2021' => '10.33'),
            '21E111798N' => array('el2020' => '0.00', 'el2021' => '10.56'),
            '21E111800N' => array('el2020' => '0.00', 'el2021' => '10.50'),
            '21E501486O' => array('el2020' => '0.00', 'el2021' => '10.22'),
            '21E111947N' => array('el2020' => '0.00', 'el2021' => '10.50'),
            '21E111959N' => array('el2020' => '0.00', 'el2021' => '10.28'),
            '21E112121N' => array('el2020' => '0.00', 'el2021' => '10.28'),
            '21E112128N' => array('el2020' => '0.00', 'el2021' => '9.89'),
            '21E112147N' => array('el2020' => '0.00', 'el2021' => '10.06'),
            '21E112150N' => array('el2020' => '0.00', 'el2021' => '10.50'),
            '21E112156N' => array('el2020' => '0.00', 'el2021' => '10.22'),
            '21E112159N' => array('el2020' => '0.00', 'el2021' => '10.06'),
            '21E112164N' => array('el2020' => '0.00', 'el2021' => '10.39'),
            '21E112166N' => array('el2020' => '0.00', 'el2021' => '9.83'),
            '21E112173N' => array('el2020' => '0.00', 'el2021' => '9.89'),
            '21E112175N' => array('el2020' => '0.00', 'el2021' => '10.61'),
            '21E112184N' => array('el2020' => '0.00', 'el2021' => '9.72'),
            '21E112245N' => array('el2020' => '0.00', 'el2021' => '10.44'),
            '21E112272N' => array('el2020' => '0.00', 'el2021' => '9.83'),
            '21E112275N' => array('el2020' => '0.00', 'el2021' => '9.83'),
            '21E112325N' => array('el2020' => '0.00', 'el2021' => '10.72'),
            '21F501609O' => array('el2020' => '0.00', 'el2021' => '9.94'),
            '21F112705N' => array('el2020' => '0.00', 'el2021' => '9.56'),
            '21F112715N' => array('el2020' => '0.00', 'el2021' => '9.56'),
            '21F112733N' => array('el2020' => '0.00', 'el2021' => '9.50'),
            '21F112781N' => array('el2020' => '0.00', 'el2021' => '9.00'),
            '21F112783N' => array('el2020' => '0.00', 'el2021' => '10.06'),
            '21F112797N' => array('el2020' => '0.00', 'el2021' => '9.56'),
            '21F112817N' => array('el2020' => '0.00', 'el2021' => '9.39'),
            '21F112861N' => array('el2020' => '0.00', 'el2021' => '9.56'),
            '21F112865N' => array('el2020' => '0.00', 'el2021' => '10.00'),
            '21F065211K' => array('el2020' => '0.00', 'el2021' => '10.11'),
            '21F113086N' => array('el2020' => '0.00', 'el2021' => '9.22'),
            '21F113090N' => array('el2020' => '0.00', 'el2021' => '9.22'),
            '21F113097N' => array('el2020' => '0.00', 'el2021' => '9.17'),
            '21F113157N' => array('el2020' => '0.00', 'el2021' => '9.11'),
            '21F000607A' => array('el2020' => '0.00', 'el2021' => '9.22'),
            '21F000608A' => array('el2020' => '0.00', 'el2021' => '9.61'),
            '21F113202N' => array('el2020' => '0.00', 'el2021' => '8.94'),
            '21F113258N' => array('el2020' => '0.00', 'el2021' => '9.50'),
            '21F000609A' => array('el2020' => '0.00', 'el2021' => '9.11'),
            '21F113269N' => array('el2020' => '0.00', 'el2021' => '9.17'),
            '21F113459N' => array('el2020' => '0.00', 'el2021' => '9.00'),
            '21F000612A' => array('el2020' => '0.00', 'el2021' => '9.11'),
            '21F000618A' => array('el2020' => '0.00', 'el2021' => '9.11'),
            '21F113654N' => array('el2020' => '0.00', 'el2021' => '8.94'),
            '21F000625A' => array('el2020' => '0.00', 'el2021' => '8.67'),
            '21F065224K' => array('el2020' => '0.00', 'el2021' => '8.72'),
            '21G113804N' => array('el2020' => '0.00', 'el2021' => '8.56'),
            '21G065228K' => array('el2020' => '0.00', 'el2021' => '8.22'),
            '21H113955N' => array('el2020' => '0.00', 'el2021' => '7.22'),
            '21H113958N' => array('el2020' => '0.00', 'el2021' => '7.00'),
            '21H113960N' => array('el2020' => '0.00', 'el2021' => '7.28'),
            '21H114043N' => array('el2020' => '0.00', 'el2021' => '7.00'),
            '21H114057N' => array('el2020' => '0.00', 'el2021' => '7.11'),
            '21H114087N' => array('el2020' => '0.00', 'el2021' => '7.06'),
            '21H114141N' => array('el2020' => '0.00', 'el2021' => '7.22'),
            '21H114143N' => array('el2020' => '0.00', 'el2021' => '7.28'),
            '21H114146N' => array('el2020' => '0.00', 'el2021' => '7.39'),
            '21H114167N' => array('el2020' => '0.00', 'el2021' => '7.22'),
            '21H114184N' => array('el2020' => '0.00', 'el2021' => '7.11'),
            '21H114185N' => array('el2020' => '0.00', 'el2021' => '6.72'),
            '21H114260N' => array('el2020' => '0.00', 'el2021' => '6.83'),
            '21H114262N' => array('el2020' => '0.00', 'el2021' => '7.22'),
            '21H114268N' => array('el2020' => '0.00', 'el2021' => '7.17'),
            '21H114271N' => array('el2020' => '0.00', 'el2021' => '7.00'),
            '21H114272N' => array('el2020' => '0.00', 'el2021' => '7.17'),
            '21H114274N' => array('el2020' => '0.00', 'el2021' => '7.06'),
            '21H114331N' => array('el2020' => '0.00', 'el2021' => '6.72'),
            '21H114332N' => array('el2020' => '0.00', 'el2021' => '7.22'),
            '21H114335N' => array('el2020' => '0.00', 'el2021' => '7.22'),
            '21H501843O' => array('el2020' => '0.00', 'el2021' => '6.83'),
            '21H501848O' => array('el2020' => '0.00', 'el2021' => '7.06'),
            '21H114582N' => array('el2020' => '0.00', 'el2021' => '7.00'),
            '21H114589N' => array('el2020' => '0.00', 'el2021' => '6.83'),
            '21H114593N' => array('el2020' => '0.00', 'el2021' => '6.56'),
            '21H114600N' => array('el2020' => '0.00', 'el2021' => '6.17'),
            '21H114601N' => array('el2020' => '0.00', 'el2021' => '6.89'),
            '21H114602N' => array('el2020' => '0.00', 'el2021' => '6.78'),
            '21H114627N' => array('el2020' => '0.00', 'el2021' => '6.89'),
            '21H114680N' => array('el2020' => '0.00', 'el2021' => '6.56'),
            '21H114748N' => array('el2020' => '0.00', 'el2021' => '6.67'),
            '21H114760N' => array('el2020' => '0.00', 'el2021' => '6.39'),
            '21H114761N' => array('el2020' => '0.00', 'el2021' => '6.61'),
            '21H114771N' => array('el2020' => '0.00', 'el2021' => '6.61'),
            '21H114773N' => array('el2020' => '0.00', 'el2021' => '6.72'),
            '21H114776N' => array('el2020' => '0.00', 'el2021' => '6.94'),
            '21H114782N' => array('el2020' => '0.00', 'el2021' => '6.67'),
            '21H501905O' => array('el2020' => '0.00', 'el2021' => '6.06'),
            '21H114899N' => array('el2020' => '0.00', 'el2021' => '6.39'),
            '21H114900N' => array('el2020' => '0.00', 'el2021' => '6.89'),
            '21H114902N' => array('el2020' => '0.00', 'el2021' => '6.78'),
            '21H114905N' => array('el2020' => '0.00', 'el2021' => '6.72'),
            '21H114908N' => array('el2020' => '0.00', 'el2021' => '6.67'),
            '21H114909N' => array('el2020' => '0.00', 'el2021' => '6.78'),
            '21H114927N' => array('el2020' => '0.00', 'el2021' => '6.28'),
            '21H114933N' => array('el2020' => '0.00', 'el2021' => '6.72'),
            '21H114942N' => array('el2020' => '0.00', 'el2021' => '5.94'),
            '21H114944N' => array('el2020' => '0.00', 'el2021' => '6.44'),
            '21H114964N' => array('el2020' => '0.00', 'el2021' => '6.28'),
            '21H114976N' => array('el2020' => '0.00', 'el2021' => '6.67'),
            '21H115022N' => array('el2020' => '0.00', 'el2021' => '6.61'),
            '21J501938O' => array('el2020' => '0.00', 'el2021' => '5.94'),
            '21J115258N' => array('el2020' => '0.00', 'el2021' => '5.61'),
            '21J115259N' => array('el2020' => '0.00', 'el2021' => '5.67'),
            '21J115260N' => array('el2020' => '0.00', 'el2021' => '6.00'),
            '21J115262N' => array('el2020' => '0.00', 'el2021' => '5.83'),
            '21J115264N' => array('el2020' => '0.00', 'el2021' => '5.94'),
            '21J115273N' => array('el2020' => '0.00', 'el2021' => '5.78'),
            '21J501947O' => array('el2020' => '0.00', 'el2021' => '5.28'),
            '21J115501N' => array('el2020' => '0.00', 'el2021' => '5.67'),
            '21J115505N' => array('el2020' => '0.00', 'el2021' => '5.50'),
            '21J115508N' => array('el2020' => '0.00', 'el2021' => '5.56'),
            '21J115520N' => array('el2020' => '0.00', 'el2021' => '5.56'),
            '21J501965O' => array('el2020' => '0.00', 'el2021' => '5.33'),
            '21J115543N' => array('el2020' => '0.00', 'el2021' => '5.56'),
            '21J115553N' => array('el2020' => '0.00', 'el2021' => '5.33'),
            '21J115578N' => array('el2020' => '0.00', 'el2021' => '5.39'),
            '21J115582N' => array('el2020' => '0.00', 'el2021' => '5.22'),
            '21J115757N' => array('el2020' => '0.00', 'el2021' => '4.61'),
            '21J115759N' => array('el2020' => '0.00', 'el2021' => '5.17'),
            '21J501985O' => array('el2020' => '0.00', 'el2021' => '4.83'),
            '21K115921N' => array('el2020' => '0.00', 'el2021' => '4.33'),
            '21K115927N' => array('el2020' => '0.00', 'el2021' => '4.50'),
            '21K115931N' => array('el2020' => '0.00', 'el2021' => '4.33'),
            '21K115962N' => array('el2020' => '0.00', 'el2021' => '4.50'),
            '21K065264K' => array('el2020' => '0.00', 'el2021' => '3.83'),
            '21L116487N' => array('el2020' => '0.00', 'el2021' => '2.94'),
            '21L116494N' => array('el2020' => '0.00', 'el2021' => '2.61'),
            '21L116544N' => array('el2020' => '0.00', 'el2021' => '3.00'),
            '21L116546N' => array('el2020' => '0.00', 'el2021' => '2.94'),
            '21L116557N' => array('el2020' => '0.00', 'el2021' => '2.94'),
            '21L116623N' => array('el2020' => '0.00', 'el2021' => '2.83'),
            '21L116625N' => array('el2020' => '0.00', 'el2021' => '2.89'),
            '21L116806N' => array('el2020' => '0.00', 'el2021' => '2.67'),
            '21L116808N' => array('el2020' => '0.00', 'el2021' => '2.67'),
            '21L116880N' => array('el2020' => '0.00', 'el2021' => '2.50'),
            '21L116957N' => array('el2020' => '0.00', 'el2021' => '2.33'),
            '21L117104N' => array('el2020' => '0.00', 'el2021' => '2.06'),
            '21L117114N' => array('el2020' => '0.00', 'el2021' => '1.94'),
            '21M117147N' => array('el2020' => '0.00', 'el2021' => '1.50'),
            '21M117150N' => array('el2020' => '0.00', 'el2021' => '1.50'),
            '21M117263N' => array('el2020' => '0.00', 'el2021' => '1.44'),
            '21M117272N' => array('el2020' => '0.00', 'el2021' => '1.06'),
            '21M117274N' => array('el2020' => '0.00', 'el2021' => '1.22'),
            '21M117275N' => array('el2020' => '0.00', 'el2021' => '1.33'),
            '21M117302N' => array('el2020' => '0.00', 'el2021' => '1.06'),
            '21M117304N' => array('el2020' => '0.00', 'el2021' => '1.06'),
            '21M117306N' => array('el2020' => '0.00', 'el2021' => '0.94'),
            '21M117354N' => array('el2020' => '0.00', 'el2021' => '1.17'),
            '21M117368N' => array('el2020' => '0.00', 'el2021' => '1.06'),
            '21M117373N' => array('el2020' => '0.00', 'el2021' => '1.00'),
            '21M502171O' => array('el2020' => '0.00', 'el2021' => '0.83'),
            '21M117440N' => array('el2020' => '0.00', 'el2021' => '0.83'),
            '21M117441N' => array('el2020' => '0.00', 'el2021' => '0.78'),
            '21M117469N' => array('el2020' => '0.00', 'el2021' => '0.67'),
            '21M000685A' => array('el2020' => '0.00', 'el2021' => '0.56'),
            '21M117487N' => array('el2020' => '0.00', 'el2021' => '0.61'),
            '21M117492N' => array('el2020' => '0.00', 'el2021' => '0.50'),
            '21M117496N' => array('el2020' => '0.00', 'el2021' => '0.28'),
            '20F109548N' => array('el2020' => '0', 'el2021' => '26.56'),
            '20B055055J' => array('el2020' => '0', 'el2021' => '30.50'),
            '18D000211A' => array('el2020' => '0', 'el2021' => '40.00'),
            '12M000208A' => array('el2020' => '0', 'el2021' => '40.00'),
            '21D000579A' => array('el2020' => '0', 'el2021' => '12.11'),
            '20M000544A' => array('el2020' => '0', 'el2021' => '17.56'),
            '18G102091N' => array('el2020' => '0', 'el2021' => '40.00'),
            '20G110200N' => array('el2020' => '0', 'el2021' => '23.72'),
            '19M110203N' => array('el2020' => '0', 'el2021' => '32.06'),
            '17L500296O' => array('el2020' => '0', 'el2021' => '40.00'),
            '19L106277N' => array('el2020' => '0', 'el2021' => '33.11'),
            '20H110206N' => array('el2020' => '0', 'el2021' => '22.22'),
            '93K501194O' => array('el2020' => '0', 'el2021' => '40.00'),
            '20H045035I' => array('el2020' => '0', 'el2021' => '22.94'),
            '19G500308O' => array('el2020' => '0', 'el2021' => '40.00'),
            '21B000556A' => array('el2020' => '0', 'el2021' => '14.44'),
            '18A045012I' => array('el2020' => '0', 'el2021' => '40.00'),
            '20J109550N' => array('el2020' => '0', 'el2021' => '22.17'),
            '19J102123N' => array('el2020' => '0', 'el2021' => '37.00'),
            '20J501195O' => array('el2020' => '0', 'el2021' => '21.28'),
            '18B055006J' => array('el2020' => '0', 'el2021' => '40.00'),
            '19B102118N' => array('el2020' => '0', 'el2021' => '40.00'),
            '20J501197O' => array('el2020' => '0', 'el2021' => '22.06'),
            '20M501198O' => array('el2020' => '0', 'el2021' => '18.06'),
            '20J109551N' => array('el2020' => '0', 'el2021' => '21.72'),
            '18G102119N' => array('el2020' => '0', 'el2021' => '40.00'),
            '19J102104N' => array('el2020' => '0', 'el2021' => '34.22'),
            '18K045010I' => array('el2020' => '0', 'el2021' => '40.00'),
            '18K055002J' => array('el2020' => '0', 'el2021' => '40.00'),
            '19K106035N' => array('el2020' => '0', 'el2021' => '34.56'),
            '20K109552N' => array('el2020' => '0', 'el2021' => '21.39'),
            '20K045036I' => array('el2020' => '0', 'el2021' => '20.83'),
            '20K109553N' => array('el2020' => '0', 'el2021' => '21.39'),
            '19K106045N' => array('el2020' => '0', 'el2021' => '35.28'),
            '20M045038I' => array('el2020' => '0', 'el2021' => '17.83'),
            '18D102121N' => array('el2020' => '0', 'el2021' => '40.00'),
            '21B110458N' => array('el2020' => '0', 'el2021' => '14.83'),
            '20L110210N' => array('el2020' => '0', 'el2021' => '19.00'),
            '20L501200O' => array('el2020' => '0', 'el2021' => '18.17'),
            '20L110211N' => array('el2020' => '0', 'el2021' => '18.78'),
            '20L110212N' => array('el2020' => '0', 'el2021' => '18.00'),
            '20L110213N' => array('el2020' => '0', 'el2021' => '18.00'),
            '18G102515N' => array('el2020' => '0', 'el2021' => '40.00'),
            '20M045041I' => array('el2020' => '0', 'el2021' => '17.78'),
            '20M109554N' => array('el2020' => '0', 'el2021' => '17.33'),
            '15L500327O' => array('el2020' => '0', 'el2021' => '40.00'),
            '16F102122N' => array('el2020' => '0', 'el2021' => '40.00'),
            '21A501203O' => array('el2020' => '0', 'el2021' => '16.50'),
            '17D045011I' => array('el2020' => '0', 'el2021' => '40.00'),
            '17H055005J' => array('el2020' => '0', 'el2021' => '40.00'),
            '21A110223N' => array('el2020' => '0', 'el2021' => '16.44'),
            '21B045042I' => array('el2020' => '0', 'el2021' => '15.72'),
            '18A020007C' => array('el2020' => '0', 'el2021' => '40.00'),
            '21B000555A' => array('el2020' => '0', 'el2021' => '14.61'),
            '21C055057J' => array('el2020' => '0', 'el2021' => '13.39'),
            '21C501361O' => array('el2020' => '0', 'el2021' => '14.00'),
            '16K102126N' => array('el2020' => '0', 'el2021' => '40.00'),
            '18B102412N' => array('el2020' => '0', 'el2021' => '40.00'),
            '21C111173N' => array('el2020' => '0', 'el2021' => '13.56'),
            '16J102136N' => array('el2020' => '0', 'el2021' => '40.00'),
            '18A102482N' => array('el2020' => '0', 'el2021' => '40.00'),
            '14E102107N' => array('el2020' => '0', 'el2021' => '40.00'),
            '14H102110N' => array('el2020' => '0', 'el2021' => '40.00'),
            '14K102139N' => array('el2020' => '0', 'el2021' => '40.00'),
            '19D500292O' => array('el2020' => '0', 'el2021' => '40.00'),
            '15C010026B' => array('el2020' => '0', 'el2021' => '40.00'),
            '20H065187K' => array('el2020' => '0', 'el2021' => '23.33'),
            '18G065084K' => array('el2020' => '0', 'el2021' => '40.00'),
            '20J065188K' => array('el2020' => '0', 'el2021' => '21.56'),
            '18C102117N' => array('el2020' => '0', 'el2021' => '40.00'),
            '18C010029B' => array('el2020' => '0', 'el2021' => '40.00'),
            '21D075153L' => array('el2020' => '0', 'el2021' => '12.67'),
            '19B102043N' => array('el2020' => '0', 'el2021' => '40.00'),
            '18C102397N' => array('el2020' => '0', 'el2021' => '40.00'),
            '12J102100N' => array('el2020' => '0', 'el2021' => '40.00'),
            '17G500328O' => array('el2020' => '0', 'el2021' => '40.00'),
            '18D500324O' => array('el2020' => '0', 'el2021' => '40.00'),
            '17A500299O' => array('el2020' => '0', 'el2021' => '40.00'),
            '98K102533N' => array('el2020' => '0', 'el2021' => '40.00'),
            '17A102540N' => array('el2020' => '0', 'el2021' => '40.00'),
            '18C102537N' => array('el2020' => '0', 'el2021' => '40.00'),
            '20M045043I' => array('el2020' => '0', 'el2021' => '17.17'),
            '21C065193K' => array('el2020' => '0', 'el2021' => '13.83'),
            '15E102538N' => array('el2020' => '0', 'el2021' => '40.00'),
            '18B102555N' => array('el2020' => '0', 'el2021' => '40.00'),
            '10F102535N' => array('el2020' => '0', 'el2021' => '40.00'),
            '13C102534N' => array('el2020' => '0', 'el2021' => '40.00'),
            '18B102552N' => array('el2020' => '0', 'el2021' => '40.00'),
            '17M075048L' => array('el2020' => '0', 'el2021' => '40.00'),
            '18A075045L' => array('el2020' => '0', 'el2021' => '40.00'),
            '18A075043L' => array('el2020' => '0', 'el2021' => '40.00'),
            '19B075049L' => array('el2020' => '0', 'el2021' => '40.00'),
            '18E075046L' => array('el2020' => '0', 'el2021' => '40.00'),
            '20M045045I' => array('el2020' => '0', 'el2021' => '17.39'),
            '18C090032M' => array('el2020' => '0', 'el2021' => '40.00'),
            '16K075039L' => array('el2020' => '0', 'el2021' => '40.00'),
            '18G000214A' => array('el2020' => '0', 'el2021' => '40.00'),
            '19B000212A' => array('el2020' => '0', 'el2021' => '40.00'),
            '21A090033M' => array('el2020' => '0', 'el2021' => '16.50'),
            '16E065083K' => array('el2020' => '0', 'el2021' => '40.00'),
            '15K102103N' => array('el2020' => '0', 'el2021' => '40.00'),
            '15M065096K' => array('el2020' => '0', 'el2021' => '40.00'),
            '10K000551A' => array('el2020' => '0', 'el2021' => '40.00'),
            '11D102129N' => array('el2020' => '0', 'el2021' => '40.00'),
            '11B000287A' => array('el2020' => '0', 'el2021' => '40.00'),
            '11L000049A' => array('el2020' => '0', 'el2021' => '40.00'),
            '17K010054B' => array('el2020' => '0', 'el2021' => '40.00'),
            '19D102189N' => array('el2020' => '0', 'el2021' => '29.61'),
            '19B102088N' => array('el2020' => '0', 'el2021' => '31.53'),
            '19L500828O' => array('el2020' => '0', 'el2021' => '24.70'),
            '18G500277O' => array('el2020' => '0', 'el2021' => '30.44'),
            '18B500326O' => array('el2020' => '0', 'el2021' => '31.45'),
            '19A102539N' => array('el2020' => '0', 'el2021' => '32.14'),
            '20G110119N' => array('el2020' => '0', 'el2021' => '24.89'),
            '20M110195N' => array('el2020' => '0', 'el2021' => '17.78'),
            '21E112192N' => array('el2020' => '0', 'el2021' => '10.33'),
            '21H501770O' => array('el2020' => '0', 'el2021' => '6.72'),
            '21H114359N' => array('el2020' => '0', 'el2021' => '6.61'),
            '21H075179L' => array('el2020' => '0', 'el2021' => '6.78'),
            '21L000675A' => array('el2020' => '0', 'el2021' => '2.89'),
            '21L045058I' => array('el2020' => '0', 'el2021' => '2.83'),
            '21L065270K' => array('el2020' => '0', 'el2021' => '2.11'),
            '21M000679A' => array('el2020' => '0', 'el2021' => '1.39'),
            '21M090051M' => array('el2020' => '0', 'el2021' => '1.39'),
            '21M117500N' => array('el2020' => '0', 'el2021' => '0.50'),
            '19D000113A' => array('el2020' => '0', 'el2021' => '40.00'),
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
            $checkBalance = $carried + $earned;
            if($checkBalance > 40){
                $extraEl = $checkBalance - 40;
                $earned = $earned - $extraEl;
                if($earned < 0){
                    $earned = 0;
                }
            }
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
    
    public function salaryCheckForAbsent($value='')
    {
        $startDate = '2022-08-01';
        $endDate = date('Y-m-t', strtotime($startDate));
        $month = date('m', strtotime($startDate));
        $year = date('Y', strtotime($startDate));
        $totalDay = date('t', strtotime($startDate));
        // dd($year);
        $getSalary = DB::table('hr_monthly_salary')
            ->select('hr_as_basic_info.as_id', 'hr_as_basic_info.associate_id', 'hr_monthly_salary.absent', 'hr_monthly_salary.emp_status')
            ->leftJoin('hr_as_basic_info', 'hr_monthly_salary.as_id', 'hr_as_basic_info.associate_id')
            ->where('hr_monthly_salary.emp_status', 1)
            ->where('hr_monthly_salary.absent', '>', 0)
            ->where('hr_monthly_salary.month', $month)
            ->where('hr_monthly_salary.year', $year)
            ->get();

        $empIds = array_column($getSalary->toArray(), 'associate_id');

        $getAbsent = DB::table('hr_absent AS a')
            ->select('a.date', 'a.associate_id')
            ->whereIn('a.associate_id', $empIds)
            ->whereBetween('date', [$startDate, $endDate])
            ->get();
        $d = [];
        $tableName = 'hr_attendance_mbm';
        foreach ($getSalary as $key => $value) {
            
            $check = collect($getAbsent)->where('associate_id', $value->associate_id);
            // dd($check);
            if(count($check) > 0){
                
            }else{
                $queue = (new ProcessUnitWiseSalary($tableName, $month, $year, $value->as_id, $totalDay))
                    ->onQueue('salarygenerate')
                    ->delay(Carbon::now()->addSeconds(2));
                    dispatch($queue);
                $d[] = $value->associate_id;
            }
        }
        return $d;
        
    }
    public function holidayRosterDelete()
    {
        $d = DB::table('holiday_roaster AS h')
            ->select('h.id')
            ->leftJoin('hr_as_basic_info AS b', 'h.as_id', 'b.associate_id')
            ->where('b.as_unit_id', 8)
            ->where('b.shift_roaster_status', 1)
            //->whereNotIn('b.as_subsection_id', [108, 248])
            ->where('h.remarks', 'Holiday')
            ->whereBetween('h.date', ['2022-10-28', '2022-10-28'])
            //->where('h.date', '2022-04-14')
            ->delete();
        return $d;
    }
    
    public function holidayRosterUpdate()
    {
        $data = array(
            '13M000050A' => array('date' => '22-02-2022'),
            '14A000047A' => array('date' => '23-02-2022'),
            '14B000068A' => array('date' => '23-02-2022'),
            '15K000062A' => array('date' => '27-02-2022'),
            '17G000064A' => array('date' => '25-02-2022'),
            '17G000056A' => array('date' => '24-02-2022'),
            '13L000061A' => array('date' => '25-02-2022'),
            '20M000495A' => array('date' => '25-02-2022'),
            '17M000072A' => array('date' => '26-02-2022'),
            '18D000067A' => array('date' => '24-02-2022'),
            '21H000643A' => array('date' => '28-02-2022'),
            '13L000135A' => array('date' => '26-02-2022'),
            '21F000622A' => array('date' => '28-02-2022'),
            '18K000146A' => array('date' => '28-02-2022'),
            '18L000138A' => array('date' => '27-02-2022'),
            '15C000073A' => array('date' => '27-02-2022'),
            '13L000071A' => array('date' => '24-02-2022'),
            '09M000048A' => array('date' => '23-02-2022'),
            '18J000065A' => array('date' => '22-02-2022'),
            '10C000063A' => array('date' => '22-02-2022'),
        );

        foreach ($data as $key => $value) {
            DB::table('holiday_roaster')
                ->where('as_id', $key)
                ->where('date', date('Y-m-d', strtotime($value['date'])))
                ->update(['reference_comment' => 'Alternative Leave for 21-Feb-22']);
        }
        return 'success';
    }
    
    public function afterIncrementBeforeSalary($value='')
    {
        $getEmployee = DB::table('hr_as_basic_info')
            ->select('associate_id', 'as_oracle_code', 'as_name', 'as_department_id', 'as_designation_id', 'as_emp_type_id', 'as_unit_id', 'as_ot')
            ->where('as_status', '!=', 0)
            ->get()
            ->keyBy('associate_id');

        $designation = designation_by_id();
        $department = department_by_id();
        $unit = unit_by_id();

        $getSalary = DB::table("hr_monthly_salary")
            ->select('as_id', 'month', 'year', 'gross', 'emp_status', 'unit_id', DB::raw("CONCAT_WS('-', year, month) as month_year"))
            //->where('as_id', '20F025017D')
            // ->where('ot_status', 0)
            //->whereIn('unit_id', [1,4,5])
            ->whereBetween(DB::raw("CONCAT_WS('-', year, month)"), [date('Y-m', strtotime('2020-12-01')), date('Y-m', strtotime('2021-12-01'))])
            ->get();

        $getSalary = collect($getSalary)->groupBy('as_id', true)
            ->map(function($q){
                return collect($q)->groupBy('month_year', true)->map(function($p){
                    return collect($p)->first();
                })->sortBy('month_year');
            });
        $activeMonthYear = '2021-12';
        
        $data = [];
        foreach ($getSalary as $asid => $salaryV) {
            
            $inc = 0;
            $activeMonth = collect($salaryV)->where('month_year', $activeMonthYear);
            if(count($activeMonth) > 0){
                $activeStatus = collect($activeMonth)->where('emp_status', 1);
                if(count($activeStatus) > 0){
                    $s['as_id'] = $asid;
                    $gross = array_values($salaryV->toArray())[0]->gross;
                    $s['before_salary'] = (int)$gross;
                    foreach ($salaryV as $my => $value) {
                        if($value->gross > $gross){
                            $gross = $value->gross;
                        }
                    }
                    
                    $s['after_salary'] = (int)$gross;
                    $s['increment'] = $s['after_salary'] - $s['before_salary'];
                    if($s['increment'] < 0){
                        $s['after_salary'] = $s['before_salary'];
                        $s['before_salary'] = $s['after_salary'];
                        $s['increment'] = abs($s['increment']);
                    }
                    
                    $data[$asid][] = $s;
                }
                
            } 
        }

        $d = [];
        $inc = 0;
        foreach ($data as $key => $value) {
            $v = $value[0];
            $emp = $getEmployee[$v['as_id']]??'';
            if($emp != ''){
                $d[] = array(
                    'Unit' => $unit[$emp->as_unit_id]['hr_unit_short_name'],
                    'Oracle Id' => $emp->as_oracle_code,
                    'Associate Id' => $emp->associate_id,
                    'Name' => $emp->as_name,
                    'OT/Non-OT' => $emp->as_ot == 1?'OT':'Non-OT',
                    'Designation' => $designation[$emp->as_designation_id]['hr_designation_name']??'',
                    'Department' => $department[$emp->as_department_id]['hr_department_name']??'',
                    'before salary' => (int)$v['before_salary'],
                    'increment' => (int)$v['increment'],
                    'after salary' => (int)$v['after_salary'],
                );
                // $inc += $v['increment'];
            }
            
        }

        // return $inc;

        return (new FastExcel(collect($d)))->download('employees.xlsx');

        // dd($data['21B501247O']);
    }
    
    public function slaryjob()
    {
        $asId =13883; //3123 // //2953 // 8529 // 16002 //15794;//9071; //3762;
        $year = 2022;
        $month = '04';
        $totalDay = 30;
        return $this->salary->employeeMonthlySalaryProcess($asId, $month, $year, $totalDay);
    }
    
    public function holidayRosterCreate()
    {
        $data = [];
        foreach ($data as $value) {
            DB::table('holiday_roaster')
            ->updateOrInsert([
                'as_id' => $value,
                'date'  => '2022-06-24'
            ],
            [
                'year' => '2022',
                'month' => '06',
                'remarks' => 'Holiday',
                'comment' => 'Holiday',
                'status' => 1
            ]);
        }
        return "done";
    }
    
    public function manualAbsentProcess()
    {
        $unit = 2;
        $date = ['2022-10-14'];
        $tableName = get_att_table($unit);
        $queue = (new ProcessEmployeeAbsent($tableName, $date, $unit))
            ->delay(Carbon::now()->addSeconds(2));
            dispatch($queue);
        return 'success';
    }
    
} 