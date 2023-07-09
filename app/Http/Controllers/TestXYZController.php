<?php

namespace App\Http\Controllers;

use App\Helpers\EmployeeHelper;
use App\Http\Controllers\Controller;
use App\Jobs\ProcessAttendanceInOutTime;
use App\Jobs\ProcessAttendanceIntime;
use App\Jobs\ProcessAttendanceOuttime;
use App\Jobs\ProcessBuyerSalary;
use App\Jobs\ProcessEmployeeAbsent;
use App\Jobs\ProcessUnitWiseSalary;
use App\Models\Employee;
use App\Models\Hr\HolidayRoaster;
use App\Models\Hr\HrLateCount;
use App\Models\Hr\Leave;
use App\Models\Hr\SalaryAdjustMaster;
use App\Models\Hr\YearlyHolyDay;
use App\Packages\QueryExtra\QueryExtra;
use App\Repository\Hr\AttDataProcessRepository;
use App\Repository\Hr\AttendacneSynRepository;
use App\Repository\Hr\AttendanceProcessRepository;
use App\Repository\Hr\LeaveRepository;
use App\Repository\Hr\RecruitmentRepository;
use App\Repository\Hr\SalaryRepository;
use App\Repository\Hr\ShiftRepository;
use Carbon\Carbon;
use Carbon\CarbonPeriod;
use DB, Response;
use Illuminate\Http\Request;
use Rap2hpoutre\FastExcel\FastExcel;

class TestXYZController extends Controller
{

    public $leave;
    public $att;
    public $attProcess;
    public $salary;
    public $shiftRepository;
    public $attDataProcess;
    public $recruit;    
    public $attSyn;

    public function __construct(AttendanceProcessRepository $attProcess, SalaryRepository $salary, ShiftRepository $shiftRepository, AttDataProcessRepository $attDataProcess, RecruitmentRepository $recruit, AttendacneSynRepository $attSyn, LeaveRepository $leave, AttendanceProcessRepository $att)
    {
        $this->attProcess = $attProcess;
        $this->salary = $salary;
        $this->shiftRepository = $shiftRepository;
        $this->attDataProcess = $attDataProcess;
        $this->recruit = $recruit;
        $this->attSyn = $attSyn;
        $this->leave = $leave;
        $this->att = $att;
    }

    public function rfidUpdate()
    {
        // $queue = (new ProcessDailyActivity())
        //         ->delay(Carbon::now()->addSeconds(2));
        //         dispatch($queue);
        // return "success";
        
        // return $this->bonusArea();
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
        foreach ($get as $d) {
            $ex = explode('.', $d->ot_hour);
            if ($ex[1] > 0 && $ex[1] < 170) {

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
                'as_shift_id' => 'Day',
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
        
        $aunit = 8;
        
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
            ->where('m.in_date', '2022-10-'.$i)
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
        $yearMonth = '2022-10-';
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
        $yearMonth = '2022-10-';
        $getat = [];
        for($i=01; $i<=31; $i++) {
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
        $aunit = 8;
        $date = '2023-04-';
        $start = '20';
        $end = '21';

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
        }elseif($aunit == 9){
            $uniti = [9];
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
        $startDate = date('Y-m-d', strtotime('2023-04-01'));
        $endDate = date('Y-m-d', strtotime('2023-04-15'));
        $date = date('Y-m-', strtotime($startDate));
        $data = [];
        $insert = [];
        $getBill = DB::table('hr_bill')
            ->select(DB::raw("CONCAT(bill_date,as_id) AS asdate"), 'bill_date', 'bill_type')
            ->whereBetween('bill_date', [$startDate, $endDate])
            ->where('bill_type', 1)
            ->get()
            ->keyBy('asdate')
            ->toArray();
        $start = date('d', strtotime($startDate));
        $end = date('d', strtotime($endDate));

        $getBill = DB::table("hr_bill AS t")
        ->select('t.*', 'b.as_designation_id', 'b.as_location', 'b.as_subsection_id', 'b.as_department_id', 'b.as_unit_id', 'b.associate_id')
        ->leftJoin('hr_as_basic_info AS b', function($q){
            $q->on('b.as_id', 't.as_id');
        })
        ->whereIn('t.bill_type', [1,2])
        ->whereIn('b.as_unit_id', [1,4,5])
        ->where('t.bill_date', '>=', $startDate)
        ->where('t.bill_date', '<=', $endDate)
        ->delete();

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
        $date = '2023-05-';
        $data = [];
        $insert = [];
        $getBill = DB::table('hr_bill')
            ->select(DB::raw("CONCAT(bill_date,as_id) AS asdate"), 'bill_date', 'bill_type')
            ->whereBetween('bill_date', ['2023-05-01', '2023-05-31'])
            ->where('bill_type', 1)
            ->get()
            ->keyBy('asdate')
            ->toArray();
        
        for ($i=01; $i <= 31; $i++) { 
            $day = date('Y-m-d', strtotime($date.$i));
            $addEndDate = date('Y-m-d', strtotime("+1 day", strtotime($day)));
            $getatt = DB::table('hr_attendance_aql AS m')
            ->select(DB::raw("CONCAT(m.in_date, m.as_id) AS asdate"), 'm.in_date', 'm.in_time', 'm.out_time', 'm.as_id', 'b.as_location')
            ->join('hr_as_basic_info AS b', function($q){
                $q->on('b.as_id', 'm.as_id');
            })
            // ->join('hr_shift AS s', function($q){
            //     $q->on('s.hr_shift_code', 'm.hr_shift_code');
            // })
            ->where('m.in_date', $day)
            // ->where('m.out_time', '<=', $addEndDate.' 01:00:00')
            // ->where('m.out_time', '>', $day.' 23:59:59')
            ->where('m.out_time', '>', $day.' 22:59:59')
            ->where('m.out_time', '<=', $day.' 23:59:59')
            // ->where('s.hr_shift_night_flag', 0)
            ->whereIn('b.as_location', [9])
            //->whereNotIn('b.as_location', [12,13])
            ->where('b.as_subsection_id', '!=', 108)
            ->whereIn('m.hr_shift_code', ['THREEDA']) // THREEDETHREEDE // THREEDA/U3D-2 THREEDS/U3D(S)-1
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
        
        // return ($data);
        if(count($insert) > 0){
            $chunk = collect($insert)->chunk(200);
            foreach ($chunk as $key => $n) {        
                DB::table('hr_bill')->insertOrIgnore(collect($n)->toArray());
            }
        }
        return 'success';
        
    }
    public function ceilBill(){
        $date = '2023-05-';
        $data = [];
        $insert = [];
        $getBill = DB::table('hr_bill')
            ->select(DB::raw("CONCAT(bill_date,as_id) AS asdate"), 'bill_date', 'bill_type')
            ->whereBetween('bill_date', ['2023-05-01', '2023-05-31'])
            ->where('bill_type', 1)
            ->get()
            ->keyBy('asdate')
            ->toArray();
        for ($i=01; $i <= 31; $i++) { 
            $day = date('Y-m-d', strtotime($date.$i));
            $addEndDate = date('Y-m-d', strtotime("+1 day", strtotime($day)));
            $getatt = DB::table('hr_att_temp AS m')
            ->select(DB::raw("CONCAT(m.in_date, m.as_id) AS asdate"), 'm.in_date', 'm.in_time', 'm.out_time', 'm.as_id', 'b.as_location', 'm.shift_start', 'm.shift_end')
            ->join('hr_as_basic_info AS b', function($q){
                $q->on('b.as_id', 'm.as_id');
            })
            // ->join('hr_shift AS s', function($q){
            //     $q->on('s.hr_shift_code', 'm.hr_shift_code');
            // })
            ->where('m.in_date', $day)
            // ->where('m.out_time', '>', $addEndDate.' 04:44:59') //04:44:59
            // ->where('m.out_time', '>', $addEndDate.' 00:59:59')
            ->where('m.out_time', '<=', $addEndDate.' 00:59:59')
            ->where('m.out_time', '>', $day.' 22:59:59')
            // ->where('m.out_time', '<=', $day.' 22:59:59')
            ->where('m.shift_start', '=', $day.' 08:00:00')
            // ->where('m.shift_start', '<=', $day.' 06:30:00')
            // ->where('m.in_time', '<', $day.' 10:00:00')
            // ->where('s.hr_shift_night_flag', 0)
            ->where('b.as_location', 7)
            ->where('m.remarks', '!=', 'DSI')
            ->where('b.as_subsection_id', '!=', 108)
            ->whereNotIn('b.as_department_id', [53,64])
            // ->whereIn('m.hr_shift_code', ['C1'])  // TWODETWODE - 7.30 C1 - 08:00 TWODE - 7.00 TWODETWODETWODE - 6:00 
            ->get()
            ->keyBy('asdate')
            ->toArray();
            // dd($getatt);
            // return $getatt;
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
                    $data[] = $getBill[$att->in_date.$att->as_id];
                    // $data[] = $att;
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
        // dd($insert);
        // return ($insert);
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
        ->whereIn('t.bill_type', [1])
        ->whereIn('b.as_unit_id', [2])
        //->where('b.as_subsection_id', 108)
        ->whereIn('b.as_location', [7])
        //->whereIn('b.as_location', [12,13])
        ->where('t.bill_date', '>=', '2023-04-01')
        ->where('t.bill_date', '<=', '2023-04-30')
        //->where('t.created_at', '>', '2021-06-02 15:00:00')
        //->whereIn('b.as_subsection_id', [185,108])
        //->whereIn('b.as_designation_id', [408,397,218,229,204,211,356,470,407,221,293,375,449,196,454,402,463])
        //->whereIn('b.as_department_id', [53,56]) //mbm
        //->whereIn('b.as_department_id', [52]) //hrd&m
        //->where('b.as_ot', 0)
        // ->whereIn('b.as_department_id', [53,64])// ceil
        // ->where('b.as_department_id', 53)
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
        ->whereBetween('t.bill_date', ['2023-05-01', '2023-05-31'])
        ->whereIn('b.as_unit_id', [2])
        //->where('b.as_ot', 1)
        ->whereIn('b.as_section_id', [127,171])
        ->whereIn('b.as_designation_id', [255,256, 271, 272, 302, 315, 355, 371])
        //->whereIn('b.as_section_id', [124,170])
        //->whereIn('b.as_designation_id', [225,354, 432, 436])
        //->where('t.pay_status', 1)
        //->groupBy('as_id', true);
        ->whereIn('b.as_location', [7])
        ->where('t.amount', 15)
        //->get();
        ->update(['amount' => 25]);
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
                'Status' => $emp->as_status == 1 ? 'Active' : 'Maternity',

            );
        }
        return (new FastExcel(collect($d)))->download('Employee Bangla info missing.xlsx');

        $getEmployee = DB::table('hr_as_basic_info AS b')
        //->select('b.as_oracle_code', 'b.associate_id', 'ben.hr_bn_associate_name', 'b.as_status', 'b.as_name')
            ->leftJoin('hr_employee_bengali AS ben', 'b.associate_id', 'ben.hr_bn_associate_id')
            ->whereIn('b.as_unit_id', [1, 4, 5])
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
                'Status' => $emp->as_status == 1 ? 'Active' : 'Maternity',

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
                if ($info->as_oracle_code == $value['PID']) {
                    $getIncrement = DB::table('hr_increment')->where('associate_id', $info->associate_id)->where('effective_date', date('Y-m-d', strtotime($value['L_INCR_DT'])))->first();
                    // ++$count;
                    if ($getIncrement != null) {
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
            ->leftJoin('hr_benefits AS a', function ($q) {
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
                if ($info->associate_id == $value->associate_id && (($value->current_salary + $value->increment_amount) > $info->ben_current_salary)) {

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
                ->leftJoin('hr_as_basic_info as a', 'a.associate_id', 'b.ben_as_id')
                ->where('a.associate_id', $val->associate_id)
                ->first();
            if ($ben != null) {
                $up['ben_current_salary'] = ($val->current_salary + $val->increment_amount);
                $up['ben_basic'] = ceil(($up['ben_current_salary'] - 1850) / 1.5);
                $up['ben_house_rent'] = $up['ben_current_salary'] - 1850 - $up['ben_basic'];

                if ($ben->ben_bank_amount > 0) {
                    $up['ben_bank_amount'] = $up['ben_current_salary'];
                    $up['ben_cash_amount'] = 0;
                } else {
                    $up['ben_cash_amount'] = $up['ben_current_salary'];
                    $up['ben_bank_amount'] = 0;
                }
                $tomacth[] = $up;
                //$exist[$key1] = DB::table('hr_benefits')->where('ben_id', $ben->ben_id)->update($up);
            }
        }
        return ($exist);
    }

    public function benefitTdsUpdate()
    {
        $data = array(
            0 => array('associate' => '96A100002N', 'after_bank' => '40000', 'after_cash' => '20000', 'tds' => '417'),
            1 => array('associate' => '15K700053P', 'after_bank' => '117000', 'after_cash' => '78000', 'tds' => '5771'),
            2 => array('associate' => '18L000003A', 'after_bank' => '46400', 'after_cash' => '33600', 'tds' => '417'),
            3 => array('associate' => '99F000005A', 'after_bank' => '57000', 'after_cash' => '38000', 'tds' => '603'),
            4 => array('associate' => '00B065011K', 'after_bank' => '39900', 'after_cash' => '0', 'tds' => '0'),
            5 => array('associate' => '17G500156O', 'after_bank' => '46000', 'after_cash' => '0', 'tds' => '417'),
            6 => array('associate' => '90L500160O', 'after_bank' => '70200', 'after_cash' => '46800', 'tds' => '1059'),
            7 => array('associate' => '07B500169O', 'after_bank' => '45000', 'after_cash' => '0', 'tds' => '417'),
            8 => array('associate' => '09B500172O', 'after_bank' => '56840', 'after_cash' => '41160', 'tds' => '591'),
            9 => array('associate' => '89E100353N', 'after_bank' => '63000', 'after_cash' => '42000', 'tds' => '794'),
            10 => array('associate' => '90L100356N', 'after_bank' => '46980', 'after_cash' => '34020', 'tds' => '417'),
            11 => array('associate' => '92D100357N', 'after_bank' => '56840', 'after_cash' => '41160', 'tds' => '591'),
            12 => array('associate' => '97G020005C', 'after_bank' => '46400', 'after_cash' => '11600', 'tds' => '417'),
            13 => array('associate' => '92D100361N', 'after_bank' => '39325', 'after_cash' => '32175', 'tds' => '417'),
            14 => array('associate' => '13F035005F', 'after_bank' => '84000', 'after_cash' => '56000', 'tds' => '1441'),
            15 => array('associate' => '88F100364N', 'after_bank' => '52200', 'after_cash' => '37800', 'tds' => '436'),
            16 => array('associate' => '98C100372N', 'after_bank' => '38889', 'after_cash' => '28161', 'tds' => '417'),
            17 => array('associate' => '92A010001B', 'after_bank' => '165750', 'after_cash' => '89250', 'tds' => '15154'),
            18 => array('associate' => '13C010002B', 'after_bank' => '54400', 'after_cash' => '13600', 'tds' => '473'),
            19 => array('associate' => '18C010003B', 'after_bank' => '70000', 'after_cash' => '0', 'tds' => '647'),
            20 => array('associate' => '19G010005B', 'after_bank' => '77000', 'after_cash' => '0', 'tds' => '927'),
            21 => array('associate' => '11B010006B', 'after_bank' => '43200', 'after_cash' => '10800', 'tds' => '417'),
            22 => array('associate' => '12G010012B', 'after_bank' => '76200', 'after_cash' => '50800', 'tds' => '892'),
            23 => array('associate' => '17M010013B', 'after_bank' => '79200', 'after_cash' => '52800', 'tds' => '1677'),
            24 => array('associate' => '18B010015B', 'after_bank' => '40000', 'after_cash' => '0', 'tds' => '417'),
            25 => array('associate' => '18D010018B', 'after_bank' => '90000', 'after_cash' => '0', 'tds' => '1083'),
            26 => array('associate' => '18D010019B', 'after_bank' => '55680', 'after_cash' => '40320', 'tds' => '417'),
            27 => array('associate' => '18G075002L', 'after_bank' => '45000', 'after_cash' => '0', 'tds' => '417'),
            28 => array('associate' => '18J090005M', 'after_bank' => '39500', 'after_cash' => '3000', 'tds' => '0'),
            29 => array('associate' => '04G090006M', 'after_bank' => '40900', 'after_cash' => '2500', 'tds' => '418'),
            30 => array('associate' => '97K090007M', 'after_bank' => '49800', 'after_cash' => '2500', 'tds' => '572'),
            31 => array('associate' => '07K090008M', 'after_bank' => '41000', 'after_cash' => '2000', 'tds' => '417'),
            32 => array('associate' => '11D025001D', 'after_bank' => '40800', 'after_cash' => '10200', 'tds' => '417'),
            33 => array('associate' => '11J000086A', 'after_bank' => '50000', 'after_cash' => '35000', 'tds' => '587'),
            34 => array('associate' => '16D101399N', 'after_bank' => '40000', 'after_cash' => '12000', 'tds' => '417'),
            35 => array('associate' => '16D101407N', 'after_bank' => '45000', 'after_cash' => '5000', 'tds' => '417'),
            36 => array('associate' => '18J101424N', 'after_bank' => '185000', 'after_cash' => '0', 'tds' => '19795'),
            37 => array('associate' => '16M101437N', 'after_bank' => '32451', 'after_cash' => '26549', 'tds' => '0'),
            38 => array('associate' => '16C101443N', 'after_bank' => '43200', 'after_cash' => '28800', 'tds' => '417'),
            39 => array('associate' => '16C101447N', 'after_bank' => '50000', 'after_cash' => '32500', 'tds' => '590'),
            40 => array('associate' => '16C101455N', 'after_bank' => '85500', 'after_cash' => '8000', 'tds' => '2750'),
            41 => array('associate' => '17A101456N', 'after_bank' => '50000', 'after_cash' => '5000', 'tds' => '590'),
            42 => array('associate' => '16A101464N', 'after_bank' => '40000', 'after_cash' => '10000', 'tds' => '417'),
            43 => array('associate' => '16H101466N', 'after_bank' => '40600', 'after_cash' => '29400', 'tds' => '417'),
            44 => array('associate' => '15L999900Q', 'after_bank' => '178750', 'after_cash' => '96250', 'tds' => '12260'),
            45 => array('associate' => '15K999902Q', 'after_bank' => '70200', 'after_cash' => '46800', 'tds' => '582'),
            46 => array('associate' => '16E999903Q', 'after_bank' => '81200', 'after_cash' => '58800', 'tds' => '1144'),
            47 => array('associate' => '19E000134A', 'after_bank' => '117000', 'after_cash' => '78000', 'tds' => '5757'),
            48 => array('associate' => '99L027005E', 'after_bank' => '54000', 'after_cash' => '0', 'tds' => '587'),
            49 => array('associate' => '09C027010E', 'after_bank' => '68400', 'after_cash' => '45600', 'tds' => '1191'),
            50 => array('associate' => '18H027011E', 'after_bank' => '49300', 'after_cash' => '35700', 'tds' => '536'),
            51 => array('associate' => '10E027012E', 'after_bank' => '47500', 'after_cash' => '9000', 'tds' => '417'),
            52 => array('associate' => '06D027013E', 'after_bank' => '80000', 'after_cash' => '18000', 'tds' => '1084'),
            53 => array('associate' => '97K027020E', 'after_bank' => '44660', 'after_cash' => '32340', 'tds' => '417'),
            54 => array('associate' => '97K027024E', 'after_bank' => '42500', 'after_cash' => '0', 'tds' => '417'),
            55 => array('associate' => '97M027028E', 'after_bank' => '45600', 'after_cash' => '0', 'tds' => '417'),
            56 => array('associate' => '98A027034E', 'after_bank' => '75000', 'after_cash' => '0', 'tds' => '1677'),
            57 => array('associate' => '19B027035E', 'after_bank' => '45000', 'after_cash' => '19500', 'tds' => '417'),
            58 => array('associate' => '17D045011I', 'after_bank' => '59000', 'after_cash' => '31000', 'tds' => '615'),
            59 => array('associate' => '11D102129N', 'after_bank' => '111000', 'after_cash' => '74000', 'tds' => '5000'),
            60 => array('associate' => '12J020012C', 'after_bank' => '40000', 'after_cash' => '6000', 'tds' => '417'),
            61 => array('associate' => '13L020016C', 'after_bank' => '70000', 'after_cash' => '14000', 'tds' => '566'),
            62 => array('associate' => '18A020018C', 'after_bank' => '53360', 'after_cash' => '38640', 'tds' => '459'),
            63 => array('associate' => '12L020021C', 'after_bank' => '64800', 'after_cash' => '43200', 'tds' => '573'),
            64 => array('associate' => '13D020022C', 'after_bank' => '50000', 'after_cash' => '21000', 'tds' => '417'),
            65 => array('associate' => '10A102580N', 'after_bank' => '58175', 'after_cash' => '0', 'tds' => '417'),
            66 => array('associate' => '13L102593N', 'after_bank' => '40600', 'after_cash' => '29400', 'tds' => '417'),
            67 => array('associate' => '11D102607N', 'after_bank' => '84600', 'after_cash' => '56400', 'tds' => '1506'),
            68 => array('associate' => '08K102664N', 'after_bank' => '133250', 'after_cash' => '71750', 'tds' => '8666'),
            69 => array('associate' => '13E090013M', 'after_bank' => '40600', 'after_cash' => '29400', 'tds' => '417'),
            70 => array('associate' => '18J065145K', 'after_bank' => '81000', 'after_cash' => '54000', 'tds' => '1456'),
            71 => array('associate' => '19H500492O', 'after_bank' => '162500', 'after_cash' => '87500', 'tds' => '14360'),
            72 => array('associate' => '12J500514O', 'after_bank' => '65000', 'after_cash' => '0', 'tds' => '529'),
            73 => array('associate' => '10L010030B', 'after_bank' => '86000', 'after_cash' => '17000', 'tds' => '2811'),
            74 => array('associate' => '15H025007D', 'after_bank' => '90000', 'after_cash' => '35000', 'tds' => '788'),
            75 => array('associate' => '19A040004G', 'after_bank' => '50000', 'after_cash' => '27000', 'tds' => '587'),
            76 => array('associate' => '14L500562O', 'after_bank' => '52200', 'after_cash' => '37800', 'tds' => '417'),
            77 => array('associate' => '15B020024C', 'after_bank' => '54000', 'after_cash' => '0', 'tds' => '250'),
            78 => array('associate' => '19K055025J', 'after_bank' => '99000', 'after_cash' => '66000', 'tds' => '3328'),
            79 => array('associate' => '18M500578O', 'after_bank' => '50750', 'after_cash' => '36750', 'tds' => '587'),
            80 => array('associate' => '18F104366N', 'after_bank' => '41470', 'after_cash' => '30030', 'tds' => '417'),
            81 => array('associate' => '17K010035B', 'after_bank' => '40000', 'after_cash' => '10000', 'tds' => '417'),
            82 => array('associate' => '15L010037B', 'after_bank' => '75000', 'after_cash' => '0', 'tds' => '941'),
            83 => array('associate' => '19H010043B', 'after_bank' => '52000', 'after_cash' => '0', 'tds' => '417'),
            84 => array('associate' => '15H010044B', 'after_bank' => '60000', 'after_cash' => '10000', 'tds' => '573'),
            85 => array('associate' => '16K010045B', 'after_bank' => '81000', 'after_cash' => '54000', 'tds' => '1457'),
            86 => array('associate' => '08E010046B', 'after_bank' => '100000', 'after_cash' => '52000', 'tds' => '3453'),
            87 => array('associate' => '17M010051B', 'after_bank' => '57000', 'after_cash' => '10000', 'tds' => '477'),
            88 => array('associate' => '18B075090L', 'after_bank' => '49500', 'after_cash' => '0', 'tds' => '550'),
            89 => array('associate' => '17L075092L', 'after_bank' => '52865', 'after_cash' => '0', 'tds' => '577'),
            90 => array('associate' => '10C075100L', 'after_bank' => '41000', 'after_cash' => '0', 'tds' => '417'),
            91 => array('associate' => '08H075103L', 'after_bank' => '43200', 'after_cash' => '10800', 'tds' => '417'),
            92 => array('associate' => '12G045019I', 'after_bank' => '40000', 'after_cash' => '24000', 'tds' => '417'),
            93 => array('associate' => '17L045020I', 'after_bank' => '53000', 'after_cash' => '0', 'tds' => '469'),
            94 => array('associate' => '12E055038J', 'after_bank' => '69000', 'after_cash' => '0', 'tds' => '515'),
            95 => array('associate' => '18B055042J', 'after_bank' => '67500', 'after_cash' => '0', 'tds' => '438'),
            96 => array('associate' => '17K010054B', 'after_bank' => '75000', 'after_cash' => '6000', 'tds' => '825'),
            97 => array('associate' => '19J010055B', 'after_bank' => '70000', 'after_cash' => '15000', 'tds' => '1309'),
            98 => array('associate' => '19M106378N', 'after_bank' => '70000', 'after_cash' => '38000', 'tds' => '1870'),
            99 => array('associate' => '19M500859O', 'after_bank' => '44080', 'after_cash' => '31920', 'tds' => '417'),
            100 => array('associate' => '20A020030C', 'after_bank' => '90000', 'after_cash' => '25000', 'tds' => '0'),
            101 => array('associate' => '19A000443A', 'after_bank' => '60000', 'after_cash' => '40000', 'tds' => '705'),
            102 => array('associate' => '20F025017D', 'after_bank' => '53000', 'after_cash' => '13000', 'tds' => '417'),
            103 => array('associate' => '12M027043E', 'after_bank' => '45000', 'after_cash' => '0', 'tds' => '417'),
            104 => array('associate' => '17E106740N', 'after_bank' => '75000', 'after_cash' => '37000', 'tds' => '1677'),
            105 => array('associate' => '10H044006H', 'after_bank' => '66000', 'after_cash' => '44000', 'tds' => '1015'),
            106 => array('associate' => '18C090029M', 'after_bank' => '73800', 'after_cash' => '49200', 'tds' => '1589'),
            107 => array('associate' => '20F025018D', 'after_bank' => '120000', 'after_cash' => '80000', 'tds' => '6305'),
            108 => array('associate' => '20C500941O', 'after_bank' => '50000', 'after_cash' => '24000', 'tds' => '587'),
            109 => array('associate' => '19L500970O', 'after_bank' => '44660', 'after_cash' => '32340', 'tds' => '417'),
            110 => array('associate' => '20B055046J', 'after_bank' => '66000', 'after_cash' => '0', 'tds' => '897'),
            111 => array('associate' => '20L108097N', 'after_bank' => '38800', 'after_cash' => '9700', 'tds' => '0'),
            112 => array('associate' => '20L108155N', 'after_bank' => '74000', 'after_cash' => '6000', 'tds' => '1604'),
            113 => array('associate' => '20M027045E', 'after_bank' => '53000', 'after_cash' => '0', 'tds' => '495'),
            114 => array('associate' => '20M055052J', 'after_bank' => '68050', 'after_cash' => '0', 'tds' => '754'),
            115 => array('associate' => '21A501159O', 'after_bank' => '40000', 'after_cash' => '0', 'tds' => '417'),
            116 => array('associate' => '20M109487N', 'after_bank' => '70800', 'after_cash' => '47200', 'tds' => '1015'),
            117 => array('associate' => '21A700607P', 'after_bank' => '39200', 'after_cash' => '9800', 'tds' => '417'),
            118 => array('associate' => '20H700609P', 'after_bank' => '45240', 'after_cash' => '32760', 'tds' => '417'),
            119 => array('associate' => '20B055055J', 'after_bank' => '70000', 'after_cash' => '15000', 'tds' => '1309'),
            120 => array('associate' => '93K501194O', 'after_bank' => '69000', 'after_cash' => '46000', 'tds' => '1236'),
            121 => array('associate' => '10K000551A', 'after_bank' => '45820', 'after_cash' => '33180', 'tds' => '587'),
            122 => array('associate' => '21B110415N', 'after_bank' => '45000', 'after_cash' => '30000', 'tds' => '417'),
            123 => array('associate' => '21B501275O', 'after_bank' => '40800', 'after_cash' => '10200', 'tds' => '417'),
            124 => array('associate' => '21B501276O', 'after_bank' => '39200', 'after_cash' => '9800', 'tds' => '417'),
            125 => array('associate' => '21C055058J', 'after_bank' => '54000', 'after_cash' => '0', 'tds' => '451'),
            126 => array('associate' => '21C010071B', 'after_bank' => '42400', 'after_cash' => '10600', 'tds' => '417'),
            127 => array('associate' => '21C045050I', 'after_bank' => '52200', 'after_cash' => '34800', 'tds' => '749'),
            128 => array('associate' => '21E020033C', 'after_bank' => '60000', 'after_cash' => '11000', 'tds' => '573'),
            129 => array('associate' => '21F010078B', 'after_bank' => '80000', 'after_cash' => '22000', 'tds' => '2045'),
            130 => array('associate' => '21F112975N', 'after_bank' => '55000', 'after_cash' => '0', 'tds' => '455'),
            131 => array('associate' => '21F010082B', 'after_bank' => '43200', 'after_cash' => '10800', 'tds' => '417'),
            132 => array('associate' => '21F035010F', 'after_bank' => '67860', 'after_cash' => '49140', 'tds' => '1152'),
            133 => array('associate' => '21F040007G', 'after_bank' => '63000', 'after_cash' => '42000', 'tds' => '794'),
            134 => array('associate' => '21H010084B', 'after_bank' => '65000', 'after_cash' => '0', 'tds' => '1283'),
            135 => array('associate' => '21H115242N', 'after_bank' => '75000', 'after_cash' => '0', 'tds' => '1162'),
            136 => array('associate' => '21H010085B', 'after_bank' => '90000', 'after_cash' => '60000', 'tds' => '2673'),
            137 => array('associate' => '21K116444N', 'after_bank' => '42630', 'after_cash' => '30870', 'tds' => '417'),
            138 => array('associate' => '21L055068J', 'after_bank' => '63000', 'after_cash' => '0', 'tds' => '455'),
            139 => array('associate' => '22A117741N', 'after_bank' => '52200', 'after_cash' => '37800', 'tds' => '749'),
            140 => array('associate' => '22C075211L', 'after_bank' => '50000', 'after_cash' => '35000', 'tds' => '535'),
            141 => array('associate' => '22D055075J', 'after_bank' => '68000', 'after_cash' => '0', 'tds' => '823'),
            142 => array('associate' => '22D025025D', 'after_bank' => '50000', 'after_cash' => '10000', 'tds' => '417'),
            143 => array('associate' => '22F044008H', 'after_bank' => '80000', 'after_cash' => '50000', 'tds' => '1087'),
            144 => array('associate' => '22F010095B', 'after_bank' => '55000', 'after_cash' => '0', 'tds' => '450'),
            145 => array('associate' => '22G000729A', 'after_bank' => '45000', 'after_cash' => '30000', 'tds' => '417'),
            146 => array('associate' => '22G010096B', 'after_bank' => '45000', 'after_cash' => '0', 'tds' => '417'),
            147 => array('associate' => '22G055077J', 'after_bank' => '56000', 'after_cash' => '14000', 'tds' => '529'),
            148 => array('associate' => '22G000733A', 'after_bank' => '45000', 'after_cash' => '30000', 'tds' => '417'),
            149 => array('associate' => '22H010098B', 'after_bank' => '40000', 'after_cash' => '10000', 'tds' => '417'),
            150 => array('associate' => '22H120288N', 'after_bank' => '44000', 'after_cash' => '11000', 'tds' => '417'),
            151 => array('associate' => '22J120798N', 'after_bank' => '48000', 'after_cash' => '32000', 'tds' => '417'),
            152 => array('associate' => '22J055080J', 'after_bank' => '65000', 'after_cash' => '0', 'tds' => '823'),
            153 => array('associate' => '22J045066I', 'after_bank' => '54000', 'after_cash' => '36000', 'tds' => '507'),
            154 => array('associate' => '22K065335K', 'after_bank' => '40600', 'after_cash' => '29400', 'tds' => '417'),
            155 => array('associate' => '22K000773A', 'after_bank' => '75000', 'after_cash' => '50000', 'tds' => '1677'),
            156 => array('associate' => '22K121738N', 'after_bank' => '51000', 'after_cash' => '34000', 'tds' => '661'),
            157 => array('associate' => '22K121739N', 'after_bank' => '48000', 'after_cash' => '32000', 'tds' => '417'),
            158 => array('associate' => '22K122046N', 'after_bank' => '120000', 'after_cash' => '80000', 'tds' => '6306'),
            159 => array('associate' => '22L075248L', 'after_bank' => '54000', 'after_cash' => '36000', 'tds' => '417'),
            160 => array('associate' => '22L000781A', 'after_bank' => '108000', 'after_cash' => '72000', 'tds' => '4461'),
            161 => array('associate' => '22M010103B', 'after_bank' => '87000', 'after_cash' => '58000', 'tds' => '1818'),
            162 => array('associate' => '23A045073I', 'after_bank' => '40000', 'after_cash' => '0', 'tds' => '417'),
            163 => array('associate' => '23A055085J', 'after_bank' => '50400', 'after_cash' => '12600', 'tds' => '417'),
            164 => array('associate' => '22M025035D', 'after_bank' => '52000', 'after_cash' => '13000', 'tds' => '417'),
            165 => array('associate' => '22M025036D', 'after_bank' => '52000', 'after_cash' => '13000', 'tds' => '417'),
        );
        $d = [];
        foreach ($data as $key => $value) {
            // $d[] = [
            //         'ben_as_id' => $value['associate'],
            //         'ben_bank_amount' => $value['after_bank'],
            //         'ben_cash_amount' => $value['after_cash'],
            //         'ben_tds_amount' => $value['tds'],
            //         'updated_by' => 41
            //     ];
            $d[$key] = DB::table('hr_benefits')
                ->where('ben_as_id', $value['associate'])
                ->update([
                    'ben_bank_amount' => $value['after_bank'],
                    'ben_cash_amount' => $value['after_cash'],
                    'ben_tds_amount' => $value['tds'],
                    'updated_by' => 41
                ]);
        }
        dd($d);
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
                    'increment_amount' => $va->amount,
                ]);

            DB::table('hr_increment')
                ->where('id', $va->minid)
                ->delete();
        }
        return 'success';
    }
    public function checkHoliday()
    {
        $getEmployee = DB::table('hr_as_basic_info')->where('associate_id', '21C700686P')->first();
        $firstDateMonth = '2021-04-01';
        $lastDateMonth = '2021-04-30';
        $month = '04';
        $year = 2021;
        $yearMonth = $year . '-' . $month;
        $empdoj = $getEmployee->as_doj;
        $empdojMonth = date('Y-m', strtotime($getEmployee->as_doj));
        $empdojDay = date('d', strtotime($getEmployee->as_doj));
        $tableName = get_att_table($getEmployee->as_unit_id);
        $rosterOTCount = HolidayRoaster::where('year', $year)
            ->where('month', $month)
            ->where('as_id', $getEmployee->associate_id)
            ->where('date', '>=', $firstDateMonth)
            ->where('date', '<=', $lastDateMonth)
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
            if ($checkAtt != null) {
                $data[] = $checkAtt;
                $otDayCount += 1;
            }
        }
        if ($getEmployee->shift_roaster_status == 1) {
            // check holiday roaster employee
            $getHoliday = HolidayRoaster::where('year', $year)
                ->where('month', $month)
                ->where('as_id', $getEmployee->associate_id)
                ->where('date', '>=', $firstDateMonth)
                ->where('date', '<=', $lastDateMonth)
                ->where('remarks', 'Holiday')
                ->count();
            $getHoliday = $getHoliday + ($totalOt - $otDayCount);
        } else {
            // check holiday roaster employee
            $RosterHolidayCount = HolidayRoaster::where('year', $year)
                ->where('month', $month)
                ->where('as_id', $getEmployee->associate_id)
                ->where('date', '>=', $firstDateMonth)
                ->where('date', '<=', $lastDateMonth)
                ->where('remarks', 'Holiday')
                ->count();
            return $RosterHolidayCount;
            // check General roaster employee
            $RosterGeneralCount = HolidayRoaster::where('year', $year)
                ->where('month', $month)
                ->where('as_id', $getEmployee->associate_id)
                ->where('date', '>=', $firstDateMonth)
                ->where('date', '<=', $lastDateMonth)
                ->where('remarks', 'General')
                ->count();

            // check holiday shift employee
            $query = YearlyHolyDay::
                where('hr_yhp_unit', $getEmployee->as_unit_id)
                ->where('hr_yhp_dates_of_holidays', '>=', $firstDateMonth)
                ->where('hr_yhp_dates_of_holidays', '<=', $lastDateMonth)
                ->where('hr_yhp_open_status', 0);
            if ($empdojMonth == $yearMonth) {
                $query->where('hr_yhp_dates_of_holidays', '>=', $empdoj);
            }

            if (count($rosterOtData) > 0) {
                $query->whereNotIn('hr_yhp_dates_of_holidays', $rosterOtData);
            }
            $shiftHolidayCount = $query->count();
            // OT check
            $queryOt = YearlyHolyDay::
                where('hr_yhp_unit', $getEmployee->as_unit_id)
                ->where('hr_yhp_dates_of_holidays', '>=', $firstDateMonth)
                ->where('hr_yhp_dates_of_holidays', '<=', $lastDateMonth)
                ->where('hr_yhp_open_status', 2);
            if ($empdojMonth == $yearMonth) {
                $query->where('hr_yhp_dates_of_holidays', '>=', $empdoj);
            }

            if (count($rosterOtData) > 0) {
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
                if ($checkAtt != null) {
                    $shiftOtDayCout += 1;
                }
            }

            $shiftHolidayCount = $shiftHolidayCount + ($totalOt - $otDayCount) + ($shiftOtCount - $shiftOtDayCout);

            if ($RosterHolidayCount > 0 || $RosterGeneralCount > 0) {
                $getHoliday = ($RosterHolidayCount + $shiftHolidayCount) - $RosterGeneralCount;
            } else {
                $getHoliday = $shiftHolidayCount;
            }
        }
        $getHoliday = $getHoliday < 0 ? 0 : $getHoliday;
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
                'Date' => date('m/d/Y', strtotime($att->in_date)),
                'In Time' => date('H:i:s', strtotime($att->in_time)),
                'Out Time' => date('H:i:s', strtotime($att->out_time)),
                'Working Hour' => round($att->hourDuration / 60, 2),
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

                if ($dat != null) {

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
            ->where('hr_yhp_dates_of_holidays', '>=', '2021-04-01')
            ->where('hr_yhp_dates_of_holidays', '<=', '2021-04-31')
            ->where('hr_yhp_open_status', 0)
            ->get();
        foreach ($getEmployee as $key => $va) {

            if (count($roasterData) > 0) {
                foreach ($roasterData as $key => $value) {
                    // return $va->as_id;
                    $dat = DB::table('hr_attendance_aql')
                        ->where('in_date', $value->hr_yhp_dates_of_holidays)
                        ->where('as_id', $va->as_id)
                        ->first();

                    if ($dat != null) {
                        $data[$va->associate_id] = $dat;
                    }
                }

            }

        }
        // }
        //return $data;
        $fj = [];
        foreach ($data as $key => $value) {
            $fd = HolidayRoaster::select('date', 'remarks')
                ->where('as_id', $key)
                ->where('date', $value->in_date)
                ->where('remarks', 'Holiday')
                ->first();

            if ($fd != null) {
                $fj[$key] = $value;
            }
        }
        return $fj;
        $roasterData = HolidayRoaster::select('date', 'remarks')
            ->where('year', $year)
            ->where('month', $month)
            ->where('as_id', $getEmployee->associate_id)
            ->where('date', '>=', $firstDateMonth)
            ->where('date', '<=', $lastDateMonth)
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

        if ($getEmployee->shift_roaster_status == 1) {
            // check holiday roaster employee
            $getHoliday = collect($roasterData)
                ->where('remarks', 'Holiday')
                ->count();
            $getHoliday = $getHoliday + ($totalOt - $otDayCount);
        } else {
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
                ->where('hr_yhp_dates_of_holidays', '>=', $firstDateMonth)
                ->where('hr_yhp_dates_of_holidays', '<=', $lastDateMonth)
                ->where('hr_yhp_open_status', 0);
            if ($empdojMonth == $yearMonth) {
                $query->where('hr_yhp_dates_of_holidays', '>=', $empdoj);
            }

            if (count($rosterOtData) > 0) {
                $query->whereNotIn('hr_yhp_dates_of_holidays', $rosterOtData);
            }
            $shiftHolidayCount = $query->count();
            // OT check
            $queryOt = YearlyHolyDay::
                where('hr_yhp_unit', $getEmployee->as_unit_id)
                ->where('hr_yhp_dates_of_holidays', '>=', $firstDateMonth)
                ->where('hr_yhp_dates_of_holidays', '<=', $lastDateMonth)
                ->where('hr_yhp_open_status', 2);
            if ($empdojMonth == $yearMonth) {
                $query->where('hr_yhp_dates_of_holidays', '>=', $empdoj);
            }

            if (count($rosterOtData) > 0) {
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
                if ($checkAtt != null) {
                    $shiftOtDayCout += 1;
                }
            }

            $shiftHolidayCount = $shiftHolidayCount + ($totalOt - $otDayCount) + ($shiftOtCount - $shiftOtDayCout);

            if ($RosterHolidayCount > 0 || $RosterGeneralCount > 0) {
                $getHoliday = ($RosterHolidayCount + $shiftHolidayCount) - $RosterGeneralCount;
            } else {
                $getHoliday = $shiftHolidayCount;
            }
        }

        $getHoliday = $getHoliday < 0 ? 0 : $getHoliday;
    }
    public function extraCheck($value = '')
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
                'Department' => $department[$att->as_department_id]['hr_department_name'] ?? '',
                'Section' => $section[$att->as_section_id]['hr_section_name'] ?? '',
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
            ->leftJoin('hr_as_basic_info AS b', function ($q) {
                $q->on('b.associate_id', 'a.as_id');
            })
            ->groupBy('as_id')
            ->get();

        $d = [];
        foreach ($check as $att) {
            if ($att->count == 2) {
                $d[] = array(
                    'Associate Id' => $att->associate_id,
                    'Name' => $att->as_name,
                    'Department' => $department[$att->as_department_id]['hr_department_name'] ?? '',
                    'Section' => $section[$att->as_section_id]['hr_section_name'] ?? '',
                );
            }
        }

        return (new FastExcel(collect($d)))->download('two days holiday(29,30).xlsx');
        return ($check);
    }

    public function addRocket()
    {

        $data = [];
        $emp = DB::table('hr_as_basic_info as b')
            ->select('b.as_id', 'b.associate_id', 'ben.ben_current_salary', 'b.as_oracle_code', 'ben.bank_no')
            ->leftJoin('hr_benefits as ben', 'b.associate_id', 'ben.ben_as_id')
            ->whereIn('b.as_unit_id', [2])
            ->where('b.as_location', 7)
            ->where('b.as_status', 1)
            ->whereIn('b.associate_id', array_keys($data))
            ->get()->keyBy('associate_id');
        $dp = [];
        foreach ($data as $key => $d) {
            //$key = isset($emp[$key])?$key:'A'.$key;
            if (isset($emp[$key])) {
                DB::table('hr_benefits')
                    ->where('ben_as_id', $emp[$key]->associate_id)
                    ->update([
                        'ben_bank_amount' => $emp[$key]->ben_current_salary,
                        'ben_cash_amount' => 0,
                        'bank_name' => 'rocket',
                        'bank_no' => $d['Account'],
                    ]);

                $queue = (new ProcessUnitWiseSalary('hr_attendance_ceil', '03', 2023, $emp[$key]->as_id, 31))
                    ->onQueue('salarygenerate')
                    ->delay(Carbon::now()->addSeconds(2));
                dispatch($queue);
            } else {
                // $dp[] = $key;
                $dp[] = array(
                    'Associate Id' => $key,
                );
            }
        }
        return $dp;
        return (new FastExcel(collect($dp)))->download('Rocket account issue.xlsx');
    }

    public function attSpecialCheck($value = '')
    {
        $getEmployee = DB::table('hr_as_basic_info AS b')
            ->where('b.as_status', 1)
            ->where('b.as_unit_id', 8)
            ->where('b.as_ot', 0)
            ->pluck('b.as_id');

        $getAtt = DB::table('hr_att_special')
            ->whereIn('as_id', $getEmployee)
            ->get();
        foreach ($getAtt as $att) {
            DB::table('hr_att_special')
                ->where('id', $att->id)
                ->update([
                    'ot_hour' => 0,
                ]);

        }

        foreach ($getEmployee as $emp) {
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
            $departmentName = $department[$emp->as_department_id]['hr_department_name'] ?? '';
            $sectionName = $section[$emp->as_section_id]['hr_section_name'];
            $d[] = array(
                'Sl' => ++$i,
                'Oracle ID' => $emp->as_oracle_code,
                'Associate ID' => $emp->associate_id,
                'Name' => $emp->as_name,
                'OT Status' => ($emp->as_ot == 1 ? 'OT' : 'Non OT'),
                'Designation' => $designation[$emp->as_designation_id]['hr_designation_name'] ?? '',
                'Department' => $departmentName . ' - ' . $sectionName,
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
                'Location' => $location[$emp->as_location]['hr_location_short_name'],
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
            $bonus_amount = $getData[$emp->associate_id] ?? 0;
            $from = '2021-05-14';
            $month = Carbon::parse($emp->as_doj)->diffInMonths($from);
            $bonus_month = $month > 12 ? 12 : $month;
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
                'ot_status' => $emp->as_ot,
            ];
        }
        if (count($insert) > 0) {
            $chunk = collect($insert)->chunk(200);
            foreach ($chunk as $key => $n) {
                DB::table('hr_bonus_sheet')->insertOrIgnore(collect($n)->toArray());
            }
        }

        return 'success';
    }
    public function outTimeOTimeUpdate($value='')
    {
        $tb = 'hr_attendance_ceil';

        $data = DB::table($tb)
            ->select('id', 'out_time', 'o_time')
            ->where('in_date', 'like', '2023-06-%')
            ->whereNoTNull('o_time')
            ->whereRaw('out_time != o_time')
            ->get()
            ->take(1500);
        $x = [];
        foreach ($data as $key => $value) {
            $p = [
                'out_time' => date('Y-m-d H:i:s', strtotime($value->o_time))
            ];
            $x[] =
            [
                'data' => $p,
                'keyval' => $value->id
            ];
        }
        $chunked = array_chunk($x, 100);
        // dd($chunked);
        foreach ($chunked as $key => $update) {
            if(count($update) > 0){
                (new QueryExtra)
                ->table($tb)
                ->whereKey('id')
                ->bulkup($update);
            }
        }
        dd(count($data));
    }
    public function jobcardupdate()
    {

        $tb = 'hr_attendance_mbm';
        $data = DB::table($tb)
            // ->where('in_date', 'like', '2023-06-%')
            ->whereIn('in_date', ['2023-06-27', '2023-06-27'])
            // ->where('remarks', '!=', 'DSI')
            ->whereNotNull('in_time')
            ->whereNotNull('out_time')
            ->whereIn('hr_shift_code', ['U1M'])
            // ->where('ot_hour', 4)
            // ->whereNoTNull('o_time')
            // ->take(2000)
            ->get();
        dd($data);
        foreach ($data as $key => $v) {
            if ($v->in_time && $v->out_time) {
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

            if (isset($roster[$emp->associate_id])) {
                $update[$emp->associate_id] = DB::table('hr_shift_roaster')
                    ->where('shift_roaster_id', $roster[$emp->associate_id]->shift_roaster_id)
                // ->first();
                    ->update(['day_19' => $shift]);
            } else {
                $insert[$emp->associate_id] = [
                    'shift_roaster_associate_id' => $emp->associate_id,
                    'shift_roaster_user_id' => $emp->as_id,
                    'shift_roaster_year' => $year,
                    'shift_roaster_month' => $month,
                    'day_19' => $shift,
                ];

            }
        }
        // return $update;
        if (count($insert) > 0) {
            $chunk = collect($insert)->chunk(200);
            foreach ($chunk as $key => $n) {
                DB::table('hr_shift_roaster')->insertOrIgnore(collect($n)->toArray());
            }
        }

        return 'success';

    }
    public function holidayRoasterUpload()
    {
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
        foreach ($getEmployee as $emp) {
            $flag = 0;
            $date = date('Y-m-d', strtotime($data));
            if (date('m', strtotime($date)) == '08') {
                //$a[] = $date; //$getEmployee[$d['associate_id']];
                // check att

                $checkAtt = DB::table('hr_attendance_cew')
                    ->where('as_id', $emp->as_id)
                    ->where('in_date', $date)
                    ->first();
                if ($checkAtt != null) {
                    $flag = 1;
                    $a[] = 'att ' . $emp->associate_id . ' - ' . $date;
                }

                // check leave
                $getLeave = DB::table('hr_leave')
                    ->where('leave_ass_id', $emp->associate_id)
                    ->where('leave_from', '<=', $date)
                    ->where('leave_to', '>=', $date)
                    ->where('leave_status', 1)
                    ->first();
                if ($getLeave != null) {
                    $a[] = $flag . 'leave- ' . $emp->associate_id;
                }
                // check holiday
                $getHoliday = HolidayRoaster::getHolidayYearMonthAsIdDateWise(2021, '08', $emp->associate_id, $date);
                if ($getHoliday != null && $getHoliday->remarks == 'Holiday') {
                    $flag = 1;
                    $a[] = $flag . 'holiday- ' . $emp->associate_id;
                } else if ($getHoliday == null) {
                    if ($emp->shift_roaster_status == 0) {
                        $getYearlyHoliday = YearlyHolyDay::getCheckUnitDayWiseHoliday($emp->as_unit_id, $date);

                        if ($getYearlyHoliday != null && $getYearlyHoliday->hr_yhp_open_status == 0) {
                            $flag = 1;
                            $a[] = $flag . 'holiday roster- ' . $emp->associate_id;
                        }
                    }
                }

                // insert holiday roaster
                if ($flag == 0) {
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
                            'status' => 1,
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

    public function checkNoData()
    {
        $getEmployee = DB::table('hr_as_basic_info')
            ->where('as_unit_id', 8)
            ->where('as_status', 1)
            ->where('as_doj', '<', '2021-05-18')
            ->where('associate_id', '21A000535A')
            ->get();
        $date = '2021-05-16';
        $a = [];
        foreach ($getEmployee as $emp) {
            $flag = 1;
            $checkAtt = DB::table('hr_attendance_cew')
                ->where('as_id', $emp->as_id)
                ->where('in_date', $date)
                ->first();
            if ($checkAtt) {
                $flag = 0;
                return 'att' . $emp->associate_id;
            }
            //
            $getLeave = DB::table('hr_leave')
                ->where('leave_ass_id', $emp->associate_id)
                ->where('leave_from', '<=', $date)
                ->where('leave_to', '>=', $date)
                ->where('leave_status', 1)
                ->first();
            if ($getLeave) {
                $flag = 0;
                return 'leave' . $emp->associate_id;
            }

            $getHoliday = HolidayRoaster::getHolidayYearMonthAsIdDateWise(2021, '05', $emp->associate_id, $date);
            if ($getHoliday) {
                return 'holi' . $emp->associate_id;
                $flag = 0;
            }

            $absent = DB::table('hr_absent')
                ->where('associate_id', $emp->associate_id)
                ->where('date', $date)
                ->first();
            if ($absent) {
                return $emp->associate_id;
                $flag = 0;
            }

            if ($flag == 0) {
                $a[] = $emp->associate_id;
            }
        }

        return $a;
    }

    public function unitTransfer()
    {
        $getData = [];
        $unit = 1;
        $location = 6;
        $da = [];
        foreach ($getData as $key => $data) {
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
            if ($line != '' && $line != null) {
                $getline = DB::table('hr_line')
                    ->where('hr_line_unit_id', $unit)
                    ->where('hr_line_name', $line)
                    ->first();
                if ($getline != null) {
                    $getfloor = $getline->hr_line_floor_id;
                    $getline = $getline->hr_line_id;
                }
            }
            if ($getfloor != '' && $getline != '') {
                $d = [
                    'as_unit_id' => $unit,
                    'as_location' => $location,
                    'as_floor_id' => $getfloor,
                    'as_line_id' => $getline,
                ];

                DB::table('hr_as_basic_info')
                    ->where('associate_id', $associate)
                    ->update($d);
            } else {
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
            ->whereIn('as_unit_id', [1, 4, 5])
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
                'Designation' => $designation[$emp->as_designation_id]['hr_designation_name'] ?? '',
                'Department' => $department[$emp->as_department_id]['hr_department_name'] ?? '',
                'Employee Type' => $emp->as_emp_type_id == 3 ? 'Worker' : 'Staff',
                'In Time' => $att->in_time,
                'Out Time' => $att->out_time,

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
            ->where('b.as_department_id', '!=', 67)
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
                'Designation' => $designation[$att->as_designation_id]['hr_designation_name'] ?? '',
                'Department' => $department[$att->as_department_id]['hr_department_name'] ?? '',
                'Employee Type' => $att->as_emp_type_id == 3 ? 'Worker' : 'Staff',
                'Date' => $att->in_date,
                'In Time' => $att->in_time,
                'Out Time' => $att->out_time,
                'Shift' => $att->hr_shift_name,

            );
        }
        return (new FastExcel(collect($d)))->download('Employee.xlsx');
    }

    public function lateCountUpdate()
    {
        $getatt = DB::table('hr_attendance_cew')
            ->where('late_status', 1)
            ->whereBetween('in_date', ['2021-05-01', '2021-05-31'])
            ->where('in_time', 'LIKE', '%04:%')
            ->update([
                'late_status' => 0,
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
                'Designation' => $designation[$emp->as_designation_id]['hr_designation_name'] ?? '',
                'Department' => $department[$emp->as_department_id]['hr_department_name'] ?? '',
                'Unit' => $unit[$emp->as_unit_id]['hr_unit_name'] ?? '',
                'Year' => $year,
                'Month' => $month,
            );
        }
        $unitName = $unit[$unitId]['hr_unit_short_name'] ?? '';
        $file = 'Salary Audit History - (' . $year . '-' . $month . ')';
        return (new FastExcel(collect($d)))->download($file . '.xlsx');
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
                    'remarks' => 'BM',
                ]);

            if ($v->out_time) {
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
            ->where(function ($query) {
                $query->where('m.remarks', 'DSI')
                    ->orWhereNull('m.in_time');
            })
            ->where('sa.month', $month)
            ->where('sa.year', $year)
            ->where('sa.ot_status', 1)
            ->whereNotIn('b.as_subsection_id', [185, 108])
            ->get();
        //return $getAtt;
        $d = [];
        foreach ($getAtt as $v) {
            $inDate = $v->in_date . ' ' . $v->hr_shift_start_time;
            $inTime = date('Y-m-d H:i:s', strtotime('+5 minutes', strtotime($inDate)));
            $d[] = $inTime;
            DB::table('hr_attendance_mbm')
                ->where('id', $v->id)
                ->update([
                    'in_time' => $inTime,
                    'late_status' => 1,
                    'remarks' => 'BM',
                ]);

            if ($v->out_time) {
                $queue = (new ProcessAttendanceOuttime($tb, $v->id, 1))
                    ->delay(Carbon::now()->addSeconds(2));
                dispatch($queue);
            }
        }
        return $d;
    }

    public function incentiveBonusAql($value = '')
    {
        $getData = [];
        $d = [];
        $ud = [];
        foreach ($getData as $data) {
            $query = DB::table('hr_as_basic_info')
                ->where('as_unit_id', 3)
                ->where('as_status', 1);
            if (strlen($data['ID']) > 4) {
                $query->where('associate_id', 'LIKE', '%' . $data['ID'] . '%');
            } else {
                $query->where('as_oracle_code', 'LIKE', '%' . $data['ID'] . '%');
            }
            $employee = $query->first();

            $date = '2021-07-10';
            $line = 'A04';
            $amount = $data['10-Jul'];
            if ($employee != '' && $employee->as_id != '' && $amount != '') {
                $d[] = [
                    'as_id' => $employee->as_id,
                    'date' => date('Y-m-d', strtotime($date)),
                    'amount' => $amount,
                    'line_id' => $line,
                ];
            } else {
                $ud[] = $data;
            }
        }
        //return $ud;
        if (count($d) > 0) {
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
        foreach ($getEmployee as $emp) {
            $b = DB::table('hr_monthly_salary')
                ->where('month', $month)
                ->where('year', $year)
                ->where('as_id', $emp->associate_id)
                ->where('emp_status', 1)
                ->get();
            if (count($b) > 0) {
                $d[] = $b;
            }
        }

        return $d;
    }

    public function holidayEntry()
    {
        $getEmployee = DB::table('hr_as_basic_info')
            ->whereIn('as_unit_id', [1, 4, 5])
            ->where('as_department_id', '!=', 67)
            ->where('as_subsection_id', '!=', 108)
            ->where('as_status', 1)
            ->get();
        foreach ($getEmployee as $emp) {
            if ($emp->shift_roaster_status == 0) {
                DB::table('holiday_roaster')
                    ->where('as_id', $emp->associate_id)
                    ->whereIn('date', ['2021-07-24', '2021-07-25', '2021-07-26', '2021-07-27'])
                    ->delete();
            } else {
                DB::table('holiday_roaster')
                    ->updateOrInsert([
                        'as_id' => $emp->associate_id,
                        'date' => '2021-07-24',
                    ],
                        [
                            'year' => '2021',
                            'month' => '07',
                            'remarks' => 'Holiday',
                            'comment' => 'Eid UL Adha Replace Holiday(04-06-2021)',
                            'status' => 1,
                        ]);

                DB::table('holiday_roaster')
                    ->updateOrInsert([
                        'as_id' => $emp->associate_id,
                        'date' => '2021-07-25',
                    ],
                        [
                            'year' => '2021',
                            'month' => '07',
                            'remarks' => 'Holiday',
                            'comment' => 'Eid UL Adha Replace Holiday(18-06-2021)',
                            'status' => 1,
                        ]);

                DB::table('holiday_roaster')
                    ->updateOrInsert([
                        'as_id' => $emp->associate_id,
                        'date' => '2021-07-26',
                    ],
                        [
                            'year' => '2021',
                            'month' => '07',
                            'remarks' => 'Holiday',
                            'comment' => 'Eid UL Adha Replace Holiday(02-07-2021)',
                            'status' => 1,
                        ]);

                DB::table('holiday_roaster')
                    ->updateOrInsert([
                        'as_id' => $emp->associate_id,
                        'date' => '2021-07-27',
                    ],
                        [
                            'year' => '2021',
                            'month' => '07',
                            'remarks' => 'Holiday',
                            'comment' => 'Eid UL Adha Replace Holiday(16-07-2021)',
                            'status' => 1,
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
        foreach ($getData as $key => $value) {
            if (isset($getEmployee[$key])) {
                $date = date('Y-m-d', strtotime($value['Leave Date']));
                $comment = $value['Comment'];
                $alt = date('Y-m-d', strtotime($value['Al Date']));
                // return $date.' '.$comment.' '.$alt;
                // check leave
                $l = DB::table('hr_leave')
                    ->where('leave_ass_id', $getEmployee[$key]->associate_id)
                    ->where('leave_from', '<=', $date)
                    ->where('leave_to', '>=', $date)
                    ->first();
                if ($l != null) {
                    $d[] = $getEmployee[$key]->associate_id;
                    continue;
                } else {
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
                            'date' => $date,
                        ],
                            [
                                'year' => '2021',
                                'month' => '09',
                                'remarks' => 'Holiday',
                                'comment' => $comment,
                                'reference_date' => $alt,
                                'status' => 1,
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
        foreach ($getData as $key => $value) {
            if (isset($getEmployee[$key])) {
                $date = date('Y-m-d', strtotime('-1 days', strtotime($value['Leave Date'])));

                $a = DB::table('hr_absent')
                    ->where('associate_id', $getEmployee[$key]->associate_id)
                    ->where('date', $date)
                    ->first();
                if ($a != null) {
                    $d[] = [
                        'Name' => $getEmployee[$key]->as_name,
                        'Associate id' => $getEmployee[$key]->associate_id,
                        'Date' => $date,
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
            ->update(['hr_designation_status' => 0]);
        // ->get();
        dd($getDesignation);

        $getData = [];
        $r = [];
        $m = [];
        foreach ($getData as $d) {
            $getDesignation = DB::table("hr_designation")
                ->where('hr_designation_name', $d['CORRECTED DESIGNATION'])
                ->update(['hr_designation_grade' => $d['Grade']]);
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
        foreach ($getEmployee as $key => $emp) {
            $designation = DB::table('hr_designation')
                ->where('hr_designation_name', $getDesignation[$key]['designation'])
                ->pluck('hr_designation_id')
                ->first() ?? '';
            $d[] = $designation;
            if ($designation != '') {
                DB::table('hr_as_basic_info')->where('as_id', $emp)->update(['as_designation_id' => $designation]);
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
        foreach ($getEmployee as $emp) {
            if (isset($getDesignationD[$emp->hr_designation_name])) {
                $designation = DB::table('hr_designation')
                    ->where('hr_designation_name', $getDesignationD[$emp->hr_designation_name]['new_des'])
                    ->pluck('hr_designation_id')
                    ->first() ?? '';
                if ($designation != '') {
                    DB::table('hr_as_basic_info')->where('as_id', $emp->as_id)->update(['as_designation_id' => $designation]);
                }

            } else {
                $m[] = $emp->as_id;
            }
        }
        return count($m);
        $getData = [];
        $getEmployee = DB::table('hr_as_basic_info')
            ->select('as_id', 'associate_id', 'as_designation_id')
            ->get()
            ->keyBy('associate_id');
        $m = [];
        $dd = [];
        foreach ($getData as $d) {
            $designation = DB::table('hr_designation')
                ->where('hr_designation_name', $d['CORRECTED DESIGNATION'])
                ->pluck('hr_designation_id')
                ->first() ?? '';
            if ($designation != '') {
                //$dd[] = $designation;
                DB::table('hr_as_basic_info')
                    ->where('associate_id', $d['Associate ID'])
                    ->update(['as_designation_id' => $designation]);
            } else {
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
                'Designation' => $designation[$emp->as_designation_id]['hr_designation_name'] ?? '',
                'Department' => $department[$emp->as_department_id]['hr_department_name'] ?? '',
                'Section' => $section[$emp->as_section_id]['hr_section_name'],
                'Sub section' => $subSection[$emp->as_subsection_id]['hr_subsec_name'],
                'Last Present Date' => $emp->max_date,
            );
        }
        return (new FastExcel(collect($d)))->download('last present list.xlsx');

    }

    public function desUpdateEmp()
    {
        $getValue = [];

        foreach ($getValue as $key => $value) {
            $designation = DB::table('hr_designation')
                ->where('hr_designation_name', $value['designation'])
                ->pluck('hr_designation_id')
                ->first() ?? '';
            if ($designation != '') {
                DB::table('hr_as_basic_info')->where('associate_id', $key)->update(['as_designation_id' => $designation]);
            }
        }

        return 'success';
    }

    public function benefitCheck($value = '')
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

    public function attRemove($value = '')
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
            $query = Employee::select('as_id', 'as_name', 'as_unit_id', 'as_location', 'as_ot')->where('as_status', 1);

            if (count($request->all()) > 0) {
                foreach ($request->all() as $key => $value) {
                    $values = explode(',', $value);
                    $query->whereIn($key, $values);
                }
            }
            $getEmployee = $query->get();
            return response()->json([
                'success' => true,
                'data' => $getEmployee,
            ], 200);

        } catch (\Exception $e) {
            $bug = $e->getMessage();
            return response()->json([
                'success' => false,
                'message' => 'Sorry, ' . $bug,
            ], 400);
        }
    }

    public function getExtraGrossList()
    {
        $getData = DB::table('hr_salary_adjust_master AS m')
            ->select('m.associate_id', 'b.as_status', 'm.month', 'm.year', 'd.date', 'd.amount', 'b.as_unit_id')
            ->join('hr_as_basic_info AS b', 'm.associate_id', 'b.associate_id')
            ->join('hr_salary_adjust_details AS d', 'm.id', 'd.salary_adjust_master_id')
            ->where('m.month', '11')
            ->where('m.year', 2021)
            ->where('b.as_status', 1)
            ->where('d.type', 2)
            ->whereIn('b.as_unit_id', [1, 4, 5])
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

    public function getExtraGrossAttCheck()
    {
        $getData = DB::table('hr_salary_adjust_master AS m')
            ->select('m.associate_id', 'b.as_status', 'm.month', 'm.year', 'd.date', 'd.amount', 'b.as_unit_id', 'b.as_id')
            ->join('hr_as_basic_info AS b', 'm.associate_id', 'b.associate_id')
            ->join('hr_salary_adjust_details AS d', 'm.id', 'd.salary_adjust_master_id')
            ->where('m.month', '10')
            ->where('m.year', '2021')
            ->where('d.type', 2)
            ->whereIn('b.as_unit_id', [1, 4, 5])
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
            if ($a == null) {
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

    public function extraGrossAmount($value = '')
    {
        $getEmployee = DB::table('hr_as_basic_info')
            ->join('hr_benefits', 'hr_as_basic_info.associate_id', 'hr_benefits.ben_as_id')
            ->whereIn('hr_as_basic_info.associate_id', [])
            ->get();

        foreach ($getEmployee as $emp) {
            $oneGross = $emp->ben_current_salary / 31;
            $gete = DB::table('hr_salary_adjust_details')
                ->join('hr_salary_adjust_master', 'hr_salary_adjust_details.salary_adjust_master_id', 'hr_salary_adjust_master.id')
                ->where('hr_salary_adjust_master.associate_id', $emp->associate_id)
                ->where('hr_salary_adjust_master.month', '08')
                ->where('hr_salary_adjust_master.year', 2021)
                ->update([
                    'amount' => number_format((float) $oneGross, 2, '.', ''),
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
            ->whereIn('hr_as_basic_info.as_unit_id', [1, 4, 5])
            ->pluck('associate_id');

        return $getAtt;
    }
    public function specialOTCheckAbsent()
    {
        $getAtt = DB::table('hr_att_special')
            ->select('hr_att_special.*', 'hr_as_basic_info.associate_id', 'hr_as_basic_info.as_unit_id', 'hr_as_basic_info.shift_roaster_status')
            ->join('hr_as_basic_info', 'hr_att_special.as_id', 'hr_as_basic_info.as_id')
        //->where('hr_as_basic_info.as_department_id', '!=', 67)
        // ->where('hr_as_basic_info.as_subsection_id', '!=', 108)
            ->whereIn('hr_att_special.in_date', ['2021-10-01', '2021-10-08', '2021-10-15', '2021-10-22', '2021-10-29'])
            ->where('hr_as_basic_info.as_status', 1)
            ->whereIn('hr_as_basic_info.as_unit_id', [1, 4, 5])
            ->where('hr_as_basic_info.as_ot', 1)
            ->get();
        $d = [];
        foreach ($getAtt as $key => $value) {
            $dayStatus = EmployeeHelper::employeeDateWiseStatus($value->in_date, $value->associate_id, $value->as_unit_id, $value->shift_roaster_status);

            if ($dayStatus == 'OT') {
                $getAtt = DB::table('hr_attendance_mbm')
                    ->where('as_id', $value->as_id)
                    ->where('in_date', $value->in_date)
                    ->first();

                if ($getAtt == null) {
                    $d[] = [
                        'Associate' => $value->associate_id,
                        'date' => $value->in_date,
                    ];
                }
            }

        }
        return (new FastExcel(collect($d)))->download('full ot.xlsx');
        return $d;
    }

    public function billExtra($value = '')
    {
        $getSalary = DB::table('hr_monthly_salary')
            ->select('hr_as_basic_info.as_id')
            ->join('hr_as_basic_info', 'hr_monthly_salary.as_id', 'hr_as_basic_info.associate_id')
            ->whereIn('hr_monthly_salary.unit_id', [1, 4, 5])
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
        foreach ($get as $bill) {
            DB::table('hr_bill')->whereIn('id', $bill)->delete();
        }
        return 'success';
    }

    public function buyerSalaryProcess($value='')
    {
        $buyerId = 3; //3 = ceil2, 4 = ceil4, 8 =ceil
        
        $insert = [
            4544,
            9830,
            14863,
            14563,
            12259,
            12350,
            24601,
            16360,
            25405,
            22092,
            21956
        ];
        $date = '2022-07-01';

        $buyer = DB::table('hr_buyer_template')->where('id', $buyerId)->first();

        $queue = (new ProcessBuyerSalary($buyer, date('m', strtotime($date)), date('Y', strtotime($date)), ($insert)))
        ->onQueue('buyersalary')
        ->delay(Carbon::now()->addSeconds(2));
        dispatch($queue);
    }
    public function otIncreNonOtEmp($value = '')
    {
        $getEmployee = DB::table('hr_monthly_salary')
            ->select('as_id', 'month', 'year', 'ot_status', DB::raw("CONCAT_WS('-', year, month) as month_year"))
            ->whereIn('unit_id', [1, 4, 5])
            ->whereBetween(DB::raw("CONCAT_WS('-', year, month)"), [date('Y-m', strtotime('2020-12-01')), date('Y-m', strtotime('2021-01-01'))])
            ->get()
            ->groupBy('as_id', true);
        $excel = [];
        // dd($getEmployee);
        $data = [];
        foreach ($getEmployee as $key => $value) {
            $otStatus = collect($value)->pluck('ot_status', 'month_year')->toArray();
            // dd(($otStatus));
            if (count(array_unique($otStatus)) > 1) {
                // dd(array_unique($otStatus));
                $data[$key] = $value;
                foreach (array_unique($otStatus) as $k => $v) {
                    if ($v == 0) {
                        $excel[] = [
                            'associate' => $key,
                            'year month' => date('Y-m', strtotime($k)),
                        ];
                    }
                }
            }
        }
        dd($excel);
        return (new FastExcel(collect($excel)))->download('ot-to-nonot.xlsx');
    }

    public function getEmployeeListWithService()
    {
        $request = (object) [];
        $request->emp_type = 3;
        $request->as_status = 1;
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
                'adv.emp_adv_info_religion',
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
            ->orderBy('ben.ben_current_salary', 'DESC')
            ->get();

        foreach ($data as $d) {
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
                'Service Length' => Carbon::createFromFormat('Y-m-d', $d->as_doj)->diff(Carbon::now())->format('%y years'),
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
        $e = [];
        foreach ($getData as $key => $value) {

            $query = DB::table('hr_as_basic_info')
                ->whereIn('as_unit_id', [1, 4, 5]);
            if (strlen($key) > 4) {
                $query->where('associate_id', 'LIKE', '%' . $key . '%');
            } else {
                $query->where('as_oracle_code', 'LIKE', '%' . $key . '%');
            }
            $emp = $query->first();

            if ($emp != null) {

                // check line and floor

                $line = DB::table('hr_line')
                    ->where('hr_line_unit_id', $emp->as_unit_id)
                    ->where('hr_line_name', $value['Line'])
                    ->first();
                if ($line == null) {
                    $d[] = $key;
                } else {
                    DB::table('hr_as_basic_info')
                        ->where('as_id', $emp->as_id)
                        ->update([
                            'as_line_id' => $line->hr_line_id,
                            'as_floor_id' => $line->hr_line_floor_id,
                        ]);

                    DB::table('hr_station')
                        ->where('associate_id', $emp->associate_id)
                        ->whereNull('end_date')
                        ->update(['end_date' => '2021-10-03 00:00:00']);

                    DB::table('hr_attendance_mbm')
                        ->where('as_id', $emp->as_id)
                        ->where('in_date', '>', '2021-10-03')
                        ->update(['line_id' => $line->hr_line_id]);
                }
            } else {
                $e[] = $key;
            }

        }
        return $d;
    }

    public function afterLeftSalaryCheck($value='')
    {
        $yearMonth = '2023-01';
        $yearMonthExp = explode('-', $yearMonth);
        $year = $yearMonthExp[0];
        $month = $yearMonthExp[1];

        $currentYear = '2023';
        $currentMonth = '02';

        $getEmployee = DB::table('hr_as_basic_info')
        ->where(DB::raw('DATE_FORMAT(as_status_date, "%Y-%m")'), $yearMonth)
        ->whereIn('as_status', [2,5])
        ->pluck('as_status', 'associate_id');
        
        // status change
        
        // $getEmployee = DB::table('hr_as_basic_info')
        // ->where('as_status_date','<=', '2023-02-01')
        // ->whereIn('as_status', [2,5,6])
        // ->pluck('associate_id');
        // //return $getEmployee;
        // if(count($getEmployee) > 0){
        //     $d = DB::table('hr_monthly_salary')
        //         ->whereIn('as_id', $getEmployee)
        //         ->where('month', '02')
        //         ->where('year', 2023)
        //         //->where('unit_id', 3)
        //         ->where('emp_status', '=', 1)
        //         //->pluck('as_id');
        //         ->get();
        //     return $d;
        // }
        // return 'hi';
        // before end still list
        $getSalary = DB::table('hr_monthly_salary')
        ->select('id', 'as_id', 'emp_status', 'month', 'year', 'unit_id')
        ->where('year', $currentYear)
        ->where('month', '01')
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
    public function exlkd($value = '')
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
            $emp = $getEmployee[$key] ?? '';
            //print_r( $value['Date']);exit;
            if ($emp != '') {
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
                if ($att == null) {

                    $d[] = $emp->associate_id . '-' . $value['Date'];
                }
                //return $d;
            } else {
                //$d[] = $key;
            }

        }
        return $d;

    }

    public function designationGradeOnUpdate($value = '')
    {

        $getData = [];

        //$getDesignation = designation_by_id();
        $d = [];
        foreach ($getData as $key => $desg) {

            $designation = DB::table('hr_designation')
                ->where('hr_designation_id', $key)
                ->first();
            if ($designation != null) {
                DB::table('hr_designation')
                    ->where('hr_designation_id', $key)
                    ->update(['grade_id' => $desg['hr_grade_id']]);
            } else {
                $d[] = $key;
            }
        }

        return $d;
    }

    public function bonusArea()
    {
        $month = '06';
        $year = '2023';
        // $data = array(
        //     '16F075016L' => array('amount' => '11424'),
        // );
        $ruleId = 30;
        $associateId = [
            '22H010098B',
            '22H020042C',
            '22J010099B',
            '22L000781A',
            '19F102887N',
            '11A102613N',
            '16A102674N',
            '18A075056L',
            '18A075065L',
            '12A999911Q',
            '15A065111K',
            '18A500396O',
            '16L500440O',
            '11A500540O',
            '19A040004G',
            '13A055024J',
            '09A500580O',
            '13A075074L',
            '16A075080L',
            '19A000363A',
            '08A105480N',
            '17L500690O',
            '18C500721O',
            '21A108930N',
            '21A109216N',
            '21A109218N',
            '21A109221N',
            '21A075127L',
            '21A055054J',
            '22A075200L',
            '22A075201L',
            '22A075202L',
            '22A075203L',
            '22A010086B',
            '22A502205O',
            '22A502226O',
            '22A045059I',
            '17G500687O',
            '16G500707O',
            '13L103161N',
            '15B102587N',
            '11B090018M',
            '21B045046I',
            '18B075090L',
            '22B075209L',
            '19B103720N',
            '21B110415N',
            '19B102630N',
            '15B500506O',
            '22B075208L',
            '11B500534O',
            '21B501278O',
            '16D103155N',
            '18B055042J',
            '20B055046J',
            '22B055071J',
            '13B102597N',
            '11B102610N',
            '19B075099L',
            '18B000376A',
            '22B000699A',
            '22B090061M',
            '22B075210L',
            '17B010042B',
            '22B010089B',
            '12B025010D',
            '21B501275O',
            '21B501276O',
            '21B501280O',
            '09B075058L',
            '15C055015J',
            '10C075100L',
            '20C500941O',
            '21C110880N',
            '22C118367N',
            '21C111162N',
            '22C118370N',
            '21C501353O',
            '21C055059J',
            '22C118337N',
            '22C118446N',
            '22C502328O',
            '21C110878N',
            '21C055058J',
            '12C075071L',
            '07C075079L',
            '21C010071B',
            '18C025008D',
            '09C500546O',
            '09C500778O',
            '09C065110K',
            '14C075060L',
            '11C075066L',
            '15C090015M',
            '21G020037C',
            '11M103152N',
            '19K500967O',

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
        foreach ($data as $key => $a) {
            $currentBasic = $getBenefit[$key]->ben_basic ?? 0;
            $remaining = ((int) $currentBasic - ((int) $a->amount + 10));
            // dd($key, $remaining);
            if ($remaining > 0) {
                $master = SalaryAdjustMaster::firstOrNew([
                    'associate_id' => $key,
                    'month' => $month,
                    'year' => $year,
                ]);
                $master->save();
                $insert[] = [
                    'salary_adjust_master_id' => $master->id,
                    'date' => '2023-06-01',
                    'type' => 4,
                    'amount' => number_format((float) $remaining, 2, '.', ''),
                    'comment' => 'Bonus Area',
                ];
            } else {
                $e[$key] = $currentBasic . ' ' . $a->amount;
            }
        }

        //return ($insert);
        if (count($insert) > 0) {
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

        foreach ($getEmployee as $key => $date) {
            $a = DB::table('hr_absent')
                ->where('associate_id', $key)
                ->where('date', $date)
                ->first();
            if ($a != null) {
                $d[] = array(
                    'Associate ID' => $a->associate_id,
                    'Date' => $a->date,
                    'Unit' => $a->hr_unit,
                );
            }
        }

        return (new FastExcel(collect($d)))->download('Joining date Absent.xlsx');
        return $d;
    }

    public function salaryBankCashStatus($value = '')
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
            if (isset($current[$value->as_id])) {
                $s = $current[$value->as_id];
                $getBenefit = DB::table('hr_benefits')
                    ->select('ben_current_salary', 'ben_cash_amount', 'ben_bank_amount')
                    ->where('ben_as_id', $value->as_id)
                    ->where('ben_cash_amount', '>', 0)
                    ->first();
                if ($getBenefit != null) {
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
                        'Sub Section' => $subSection['hr_subsec_name'],
                    );
                }
            }
        }
        return (new FastExcel(collect($ge)))->download('Partial Salary.xlsx');
    }

    public function bloodGroupUpdate($value = '')
    {
        $getData = [];

        foreach ($getData as $k => $d) {
            DB::table('hr_med_info')
                ->where('med_as_id', $k)
                ->update(['med_blood_group' => $d['Blood Group']]);
        }

        return "success";

    }
    public function salaryAbsentIssue($value = '')
    {
        $startDate = '2021-12-01';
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
        foreach ($getSalary as $key => $salary) {
            if (!isset($getAbsent[$key])) {
                $absenta[] = $key;
            }
        }
        return $absenta;
    }
    public function absentProcess($value = '')
    {

        $getEmp = DB::table('hr_as_basic_info')
            ->select('as_id')
            ->where('as_status', 1)
            ->whereIn('as_unit_id', [1, 4, 5])
            ->pluck('as_id')
            ->toArray();
        $dates = ['2021-11-19'];
        $tableName = 'hr_attendance_mbm';
        $getYearMonth = [];
        foreach ($dates as $date) {
            $year = Carbon::parse($date)->format('Y');
            $month = Carbon::parse($date)->format('m');
            $getYearMonth[] = $year . '-' . $month;
            $getData = DB::table($tableName)
                ->select('as_id')
                ->where('in_date', $date)
                ->pluck('as_id')
                ->toArray();
            $arrayDiff = array_diff($getEmp, $getData);
            foreach ($arrayDiff as $key => $value) {
                $getEmployee = Employee::where('as_id', $value)->first();
                if ($getEmployee != null) {
                    $flag = 0;
                    $eligible = 1;
                    $shiftFlag = 0;

                    // check rejoin date for maternity/left employee
                    if ($getEmployee->as_status_date != null) {
                        $sDate = $getEmployee->as_status_date;
                        $sYear = Carbon::parse($sDate)->format('Y');
                        $sMonth = Carbon::parse($sDate)->format('m');

                        if ($sYear == $year && $month == $sMonth) {
                            if ($date < $sDate) {
                                $eligible = 0;
                            }
                        }
                    }
                    if ($eligible == 1) {

                        if ($date >= $getEmployee->as_doj && $shiftFlag == 0) {
                            $getHoliday = HolidayRoaster::getHolidayYearMonthAsIdDateWiseRemarkMulti($year, $month, $getEmployee->associate_id, $date, ['Holiday', 'OT']);
                            if ($getHoliday == null && $getEmployee->shift_roaster_status == 0) {
                                $getHoliday = YearlyHolyDay::getCheckUnitDayWiseHolidayStatusMulti($getEmployee->as_unit_id, $date, [0, 2]);
                            }

                            if ($getHoliday == null) {
                                $getLeave = DB::table('hr_leave')
                                    ->where('leave_ass_id', $getEmployee->associate_id)
                                    ->where('leave_from', '<=', $date)
                                    ->where('leave_to', '>=', $date)
                                    ->where('leave_status', 1)
                                    ->first();
                                //
                                $getAbsent = DB::table('hr_absent')
                                    ->where('associate_id', $getEmployee->associate_id)
                                    ->where('hr_unit', $getEmployee->as_unit_id)
                                    ->where('date', $date)
                                    ->first();

                                if ($getLeave == '' && $getAbsent == '') {

                                    DB::table('hr_absent')
                                        ->insertOrIgnore([
                                            'associate_id' => $getEmployee->associate_id,
                                            'hr_unit' => $getEmployee->as_unit_id,
                                            'date' => $date,
                                        ]);
                                    $yearMonth = $year . '-' . $month;
                                    if ($month == date('m')) {
                                        $totalDay = date('d');
                                    } else {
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

    public function outsidePresentIssue($value = '')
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
        foreach ($getOutSide as $outside) {
            $start_date = $outside->start_date;
            $end_date = $outside->end_date;
            $employee = Employee::where('associate_id', $outside->as_id)->first();
            $table = get_att_table($employee->as_unit_id);

            $totalDays = (date('d', strtotime($end_date)) - date('d', strtotime($start_date)));

            if ($employee->shift_roaster_status == 1) {
                // check holiday roaster employee
                $getHoliday = HolidayRoaster::where('as_id', $employee->associate_id)
                    ->where('date', '>=', $start_date)
                    ->where('date', '<=', $end_date)
                    ->where('remarks', 'Holiday')
                    ->pluck('date', 'date')->toArray();
            } else {
                // check holiday roaster employee
                $RosterHolidayCount = HolidayRoaster::where('as_id', $employee->associate_id)
                    ->where('date', '>=', $start_date)
                    ->where('date', '<=', $end_date)
                    ->where('remarks', 'Holiday')
                    ->pluck('date', 'date')->toArray();
                // check General roaster employee
                $RosterGeneralCount = HolidayRoaster::where('as_id', $employee->associate_id)
                    ->where('date', '>=', $start_date)
                    ->where('date', '<=', $end_date)
                    ->where('remarks', 'General')
                    ->pluck('date', 'date')->toArray();
                // check holiday shift employee

                $shiftHolidayCount = YearlyHolyDay::
                    where('hr_yhp_unit', $employee->as_unit_id)
                    ->where('hr_yhp_dates_of_holidays', '>=', $start_date)
                    ->where('hr_yhp_dates_of_holidays', '<=', $end_date)
                    ->where('hr_yhp_open_status', 0)
                    ->pluck('hr_yhp_dates_of_holidays', 'hr_yhp_dates_of_holidays')->toArray();

                if (count($RosterHolidayCount) > 0 || count($RosterGeneralCount) > 0) {
                    $all = array_merge($RosterHolidayCount, $shiftHolidayCount);

                    $getHoliday = array_diff($all, $RosterGeneralCount);
                } else {
                    $getHoliday = $shiftHolidayCount;
                }
            }

            $attendance = DB::table($table)->where('in_date', '>=', $start_date)
                ->where('in_date', '<=', $end_date)
                ->where('as_id', $employee->as_id)
                ->pluck('in_date', 'in_date')->toArray();

            $leave = DB::table('hr_leave')
                ->where('leave_ass_id', $employee->associate_id)
                ->where('leave_status', 1)
                ->whereYear('leave_from', date('Y', strtotime($start_date)))
                ->get();
            $leave_date = [];
            foreach ($leave as $key => $l) {
                $l_date = $this->generateDateRange(Carbon::parse($l->leave_from), Carbon::parse($l->leave_to));
                $leave_date = array_merge($leave_date, $l_date);
            }

            for ($j = 0; $j <= $totalDays; $j++) {

                $date = date('Y-m-d', strtotime("+" . $j . " day", strtotime($start_date)));

                if (!in_array($date, $getHoliday) && !in_array($date, $attendance) && !in_array($date, $leave_date)) {
                    $outtime = date('H:i:s', strtotime($employee->shift['hr_shift_end_time']) + ($employee->shift['hr_shift_break_time'] * 60));

                    $attData = array(
                        'as_id' => $employee->as_id,
                        'in_date' => $date,
                        'hr_shift_code' => $employee->shift['hr_shift_code'],
                        'ot_hour' => 0,
                        'late_status' => 0,
                        'remarks' => 'BM',
                        'updated_by' => auth()->user()->associate_id,
                        'updated_at' => NOW(),
                    );

                    $attData['in_time'] = $date . ' ' . $employee->shift['hr_shift_start_time'];
                    $attData['out_time'] = $date . ' ' . $outtime;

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

        for ($date = $start_date->copy(); $date->lte($end_date); $date->addDay()) {
            $dates[] = $date->format('Y-m-d');
        }

        return $dates;
    }

    public function outTimeUpdate($value = '')
    {
        $data = [];

        $getEmployee = Employee::whereIn('as_unit_id', [1, 4, 5])->where('as_ot', 0)->pluck('as_id', 'associate_id');
        $d = [];
        foreach ($data as $key => $value) {
            $employee = $getEmployee[$key] ?? '';
            if ($employee == '') {
                $d[] = $key;
            } else {
                $date = date('Y-m-d', strtotime($value['date']));
                if ($value['out_time'] == 'NULL') {
                    $outTime = null;
                } else {
                    $outTime = date('Y-m-d H:i:s', strtotime($value['out_time']));
                }

                if ($date == '2021-11-18') {
                    DB::table('hr_attendance_mbm')
                        ->where('as_id', $employee)
                        ->where('in_date', $date)
                        ->update(['out_time' => $outTime]);
                } else {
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
            0 => array('associate_id' => '19F500352O', 'current_salary' => '9457', 'increment_amount' => '381.00'),
            1 => array('associate_id' => '19F500384O', 'current_salary' => '9457', 'increment_amount' => '381.00'),
            2 => array('associate_id' => '19F102754N', 'current_salary' => '9936', 'increment_amount' => '405.00'),
            3 => array('associate_id' => '19F102802N', 'current_salary' => '9826', 'increment_amount' => '439.00'),
            4 => array('associate_id' => '19F102849N', 'current_salary' => '8971', 'increment_amount' => '357.00'),
            5 => array('associate_id' => '19F102866N', 'current_salary' => '9603', 'increment_amount' => '388.00'),
            6 => array('associate_id' => '19F102887N', 'current_salary' => '9642', 'increment_amount' => '390.00'),
            7 => array('associate_id' => '19F102907N', 'current_salary' => '8971', 'increment_amount' => '357.00'),
            8 => array('associate_id' => '19F103209N', 'current_salary' => '10497', 'increment_amount' => '433.00'),
            9 => array('associate_id' => '19F103213N', 'current_salary' => '11421', 'increment_amount' => '479.00'),
            10 => array('associate_id' => '19F103214N', 'current_salary' => '10100', 'increment_amount' => '454.00'),
            11 => array('associate_id' => '19F103283N', 'current_salary' => '11238', 'increment_amount' => '470.00'),
            12 => array('associate_id' => '19F103286N', 'current_salary' => '11213', 'increment_amount' => '469.00'),
            13 => array('associate_id' => '19F103300N', 'current_salary' => '16246', 'increment_amount' => '720.00'),
            14 => array('associate_id' => '19F103306N', 'current_salary' => '11466', 'increment_amount' => '481.00'),
            15 => array('associate_id' => '19F103464N', 'current_salary' => '9973', 'increment_amount' => '407.00'),
            16 => array('associate_id' => '19F103605N', 'current_salary' => '10813', 'increment_amount' => '449.00'),
            17 => array('associate_id' => '19F103606N', 'current_salary' => '11026', 'increment_amount' => '459.00'),
            18 => array('associate_id' => '19F103609N', 'current_salary' => '10074', 'increment_amount' => '412.00'),
            19 => array('associate_id' => '19F103613N', 'current_salary' => '10247', 'increment_amount' => '420.00'),
            20 => array('associate_id' => '19F103617N', 'current_salary' => '10695', 'increment_amount' => '486.00'),
            21 => array('associate_id' => '19F000310A', 'current_salary' => '9405', 'increment_amount' => '453.00'),
            22 => array('associate_id' => '19F104335N', 'current_salary' => '10129', 'increment_amount' => '414.00'),
            23 => array('associate_id' => '19F105612N', 'current_salary' => '9457', 'increment_amount' => '381.00'),
            24 => array('associate_id' => '19F105662N', 'current_salary' => '15246', 'increment_amount' => '670.00'),
            25 => array('associate_id' => '19F105692N', 'current_salary' => '8971', 'increment_amount' => '357.00'),
            26 => array('associate_id' => '19F105732N', 'current_salary' => '9883', 'increment_amount' => '402.00'),
            27 => array('associate_id' => '19F105754N', 'current_salary' => '10633', 'increment_amount' => '440.00'),
            28 => array('associate_id' => '19F105757N', 'current_salary' => '10633', 'increment_amount' => '440.00'),
            29 => array('associate_id' => '19F105761N', 'current_salary' => '9990', 'increment_amount' => '407.00'),
            30 => array('associate_id' => '21F112360N', 'current_salary' => '10171', 'increment_amount' => '417.00'),
            31 => array('associate_id' => '21F112361N', 'current_salary' => '11019', 'increment_amount' => '459.00'),
            32 => array('associate_id' => '21F112369N', 'current_salary' => '8749', 'increment_amount' => '379.00'),
            33 => array('associate_id' => '21F112379N', 'current_salary' => '8781', 'increment_amount' => '416.00'),
            34 => array('associate_id' => '21F112382N', 'current_salary' => '11254', 'increment_amount' => '471.00'),
            35 => array('associate_id' => '21F112384N', 'current_salary' => '9621', 'increment_amount' => '389.00'),
            36 => array('associate_id' => '21F112395N', 'current_salary' => '10743', 'increment_amount' => '489.00'),
            37 => array('associate_id' => '21F112396N', 'current_salary' => '10211', 'increment_amount' => '419.00'),
            38 => array('associate_id' => '21F501576O', 'current_salary' => '9568', 'increment_amount' => '386.00'),
            39 => array('associate_id' => '21F501580O', 'current_salary' => '9094', 'increment_amount' => '363.00'),
            40 => array('associate_id' => '21F112400N', 'current_salary' => '14083', 'increment_amount' => '612.00'),
            41 => array('associate_id' => '21F112404N', 'current_salary' => '10530', 'increment_amount' => '434.00'),
            42 => array('associate_id' => '21F112412N', 'current_salary' => '10530', 'increment_amount' => '477.00'),
            43 => array('associate_id' => '21F112414N', 'current_salary' => '11427', 'increment_amount' => '479.00'),
            44 => array('associate_id' => '21F112431N', 'current_salary' => '10637', 'increment_amount' => '483.00'),
            45 => array('associate_id' => '21F112435N', 'current_salary' => '10065', 'increment_amount' => '411.00'),
            46 => array('associate_id' => '21F112445N', 'current_salary' => '10530', 'increment_amount' => '434.00'),
            47 => array('associate_id' => '21F112449N', 'current_salary' => '17758', 'increment_amount' => '796.00'),
            48 => array('associate_id' => '21F112458N', 'current_salary' => '18808', 'increment_amount' => '848.00'),
            49 => array('associate_id' => '21F501583O', 'current_salary' => '9568', 'increment_amount' => '386.00'),
            50 => array('associate_id' => '21F501589O', 'current_salary' => '9673', 'increment_amount' => '392.00'),
            51 => array('associate_id' => '21F112545N', 'current_salary' => '9891', 'increment_amount' => '442.00'),
            52 => array('associate_id' => '21F112553N', 'current_salary' => '11106', 'increment_amount' => '463.00'),
            53 => array('associate_id' => '21F112577N', 'current_salary' => '9731', 'increment_amount' => '473.00'),
            54 => array('associate_id' => '21F112579N', 'current_salary' => '9998', 'increment_amount' => '408.00'),
            55 => array('associate_id' => '21F112580N', 'current_salary' => '10510', 'increment_amount' => '433.00'),
            56 => array('associate_id' => '21F112594N', 'current_salary' => '10211', 'increment_amount' => '419.00'),
            57 => array('associate_id' => '21F112595N', 'current_salary' => '9158', 'increment_amount' => '402.00'),
            58 => array('associate_id' => '21F112641N', 'current_salary' => '10317', 'increment_amount' => '424.00'),
            59 => array('associate_id' => '21F112669N', 'current_salary' => '8833', 'increment_amount' => '384.00'),
            60 => array('associate_id' => '21F112716N', 'current_salary' => '10232', 'increment_amount' => '420.00'),
            61 => array('associate_id' => '21F112719N', 'current_salary' => '9359', 'increment_amount' => '413.00'),
            62 => array('associate_id' => '21F112728N', 'current_salary' => '11159', 'increment_amount' => '466.00'),
            63 => array('associate_id' => '21F112757N', 'current_salary' => '10743', 'increment_amount' => '445.00'),
            64 => array('associate_id' => '21F112759N', 'current_salary' => '10903', 'increment_amount' => '498.00'),
            65 => array('associate_id' => '21F112831N', 'current_salary' => '8308', 'increment_amount' => '323.00'),
            66 => array('associate_id' => '21F112860N', 'current_salary' => '8308', 'increment_amount' => '323.00'),
            67 => array('associate_id' => '21F112873N', 'current_salary' => '10722', 'increment_amount' => '444.00'),
            68 => array('associate_id' => '21F112876N', 'current_salary' => '10277', 'increment_amount' => '463.00'),
            69 => array('associate_id' => '21F000601A', 'current_salary' => '8702', 'increment_amount' => '343.00'),
            70 => array('associate_id' => '21F112885N', 'current_salary' => '8600', 'increment_amount' => '338.00'),
            71 => array('associate_id' => '21F000602A', 'current_salary' => '11375', 'increment_amount' => '477.00'),
            72 => array('associate_id' => '21F112901N', 'current_salary' => '9235', 'increment_amount' => '395.00'),
            73 => array('associate_id' => '21F112904N', 'current_salary' => '11427', 'increment_amount' => '479.00'),
            74 => array('associate_id' => '21F112915N', 'current_salary' => '9483', 'increment_amount' => '420.00'),
            75 => array('associate_id' => '21F112916N', 'current_salary' => '9048', 'increment_amount' => '396.00'),
            76 => array('associate_id' => '21F112929N', 'current_salary' => '10171', 'increment_amount' => '417.00'),
            77 => array('associate_id' => '21F000604A', 'current_salary' => '12200', 'increment_amount' => '621.00'),
            78 => array('associate_id' => '21F112935N', 'current_salary' => '8950', 'increment_amount' => '355.00'),
            79 => array('associate_id' => '21F112947N', 'current_salary' => '11169', 'increment_amount' => '466.00'),
            80 => array('associate_id' => '21F112951N', 'current_salary' => '9500', 'increment_amount' => '478.00'),
            81 => array('associate_id' => '21F112987N', 'current_salary' => '10956', 'increment_amount' => '456.00'),
            82 => array('associate_id' => '21F113004N', 'current_salary' => '9660', 'increment_amount' => '469.00'),
            83 => array('associate_id' => '21F065208K', 'current_salary' => '9043', 'increment_amount' => '396.00'),
            84 => array('associate_id' => '21F065209K', 'current_salary' => '9043', 'increment_amount' => '396.00'),
            85 => array('associate_id' => '21F113013N', 'current_salary' => '10530', 'increment_amount' => '434.00'),
            86 => array('associate_id' => '21F113035N', 'current_salary' => '10678', 'increment_amount' => '486.00'),
            87 => array('associate_id' => '21F065212K', 'current_salary' => '9043', 'increment_amount' => '396.00'),
            88 => array('associate_id' => '21F113053N', 'current_salary' => '8308', 'increment_amount' => '323.00'),
            89 => array('associate_id' => '21F113060N', 'current_salary' => '10892', 'increment_amount' => '497.00'),
            90 => array('associate_id' => '21F501676O', 'current_salary' => '10000', 'increment_amount' => '408.00'),
            91 => array('associate_id' => '21F113068N', 'current_salary' => '9998', 'increment_amount' => '408.00'),
            92 => array('associate_id' => '21F113070N', 'current_salary' => '11320', 'increment_amount' => '474.00'),
            93 => array('associate_id' => '21F065215K', 'current_salary' => '9043', 'increment_amount' => '396.00'),
            94 => array('associate_id' => '21F000605A', 'current_salary' => '11222', 'increment_amount' => '469.00'),
            95 => array('associate_id' => '21F113106N', 'current_salary' => '11382', 'increment_amount' => '477.00'),
            96 => array('associate_id' => '21F113112N', 'current_salary' => '11063', 'increment_amount' => '461.00'),
            97 => array('associate_id' => '21F113117N', 'current_salary' => '9785', 'increment_amount' => '397.00'),
            98 => array('associate_id' => '21F501684O', 'current_salary' => '9253', 'increment_amount' => '371.00'),
            99 => array('associate_id' => '21F501687O', 'current_salary' => '9673', 'increment_amount' => '392.00'),
            100 => array('associate_id' => '21F000610A', 'current_salary' => '13033', 'increment_amount' => '560.00'),
            101 => array('associate_id' => '21F501729O', 'current_salary' => '9094', 'increment_amount' => '363.00'),
            102 => array('associate_id' => '21F113383N', 'current_salary' => '10297', 'increment_amount' => '423.00'),
            103 => array('associate_id' => '21F000611A', 'current_salary' => '8702', 'increment_amount' => '343.00'),
            104 => array('associate_id' => '21F113442N', 'current_salary' => '9148', 'increment_amount' => '365.00'),
            105 => array('associate_id' => '21F113450N', 'current_salary' => '8749', 'increment_amount' => '345.00'),
            106 => array('associate_id' => '21F000613A', 'current_salary' => '8702', 'increment_amount' => '343.00'),
            107 => array('associate_id' => '21F113554N', 'current_salary' => '10892', 'increment_amount' => '453.00'),
            108 => array('associate_id' => '21F113595N', 'current_salary' => '10258', 'increment_amount' => '421.00'),
            109 => array('associate_id' => '21F113596N', 'current_salary' => '10999', 'increment_amount' => '503.00'),
            110 => array('associate_id' => '21F113635N', 'current_salary' => '9168', 'increment_amount' => '439.00'),
            111 => array('associate_id' => '21F113641N', 'current_salary' => '10637', 'increment_amount' => '440.00'),
            112 => array('associate_id' => '21F113646N', 'current_salary' => '10211', 'increment_amount' => '460.00'),
            113 => array('associate_id' => '22F119296N', 'current_salary' => '8000', 'increment_amount' => '308.00'),
            114 => array('associate_id' => '22F119297N', 'current_salary' => '10000', 'increment_amount' => '408.00'),
            115 => array('associate_id' => '22F119299N', 'current_salary' => '10500', 'increment_amount' => '433.00'),
            116 => array('associate_id' => '22F119303N', 'current_salary' => '9800', 'increment_amount' => '398.00'),
            117 => array('associate_id' => '22F119304N', 'current_salary' => '8000', 'increment_amount' => '308.00'),
            118 => array('associate_id' => '22F119305N', 'current_salary' => '10250', 'increment_amount' => '420.00'),
            119 => array('associate_id' => '22F119310N', 'current_salary' => '8200', 'increment_amount' => '318.00'),
            120 => array('associate_id' => '22F119311N', 'current_salary' => '10500', 'increment_amount' => '433.00'),
            121 => array('associate_id' => '22F119312N', 'current_salary' => '8000', 'increment_amount' => '308.00'),
            122 => array('associate_id' => '22F119313N', 'current_salary' => '10200', 'increment_amount' => '418.00'),
            123 => array('associate_id' => '22F119317N', 'current_salary' => '9900', 'increment_amount' => '403.00'),
            124 => array('associate_id' => '22F119318N', 'current_salary' => '10000', 'increment_amount' => '408.00'),
            125 => array('associate_id' => '22F119321N', 'current_salary' => '10700', 'increment_amount' => '443.00'),
            126 => array('associate_id' => '22F119324N', 'current_salary' => '10400', 'increment_amount' => '470.00'),
            127 => array('associate_id' => '22F119327N', 'current_salary' => '8000', 'increment_amount' => '308.00'),
            128 => array('associate_id' => '22F119332N', 'current_salary' => '9000', 'increment_amount' => '365.00'),
            129 => array('associate_id' => '22F119336N', 'current_salary' => '10600', 'increment_amount' => '438.00'),
            130 => array('associate_id' => '22F119337N', 'current_salary' => '8420', 'increment_amount' => '329.00'),
            131 => array('associate_id' => '22F502433O', 'current_salary' => '9800', 'increment_amount' => '398.00'),
            132 => array('associate_id' => '22F502436O', 'current_salary' => '8600', 'increment_amount' => '338.00'),
            133 => array('associate_id' => '22F119347N', 'current_salary' => '9300', 'increment_amount' => '447.00'),
            134 => array('associate_id' => '22F119349N', 'current_salary' => '10500', 'increment_amount' => '476.00'),
            135 => array('associate_id' => '22F119355N', 'current_salary' => '10000', 'increment_amount' => '448.00'),
            136 => array('associate_id' => '22F119357N', 'current_salary' => '8000', 'increment_amount' => '308.00'),
            137 => array('associate_id' => '22F119360N', 'current_salary' => '8000', 'increment_amount' => '308.00'),
            138 => array('associate_id' => '22F119368N', 'current_salary' => '10000', 'increment_amount' => '408.00'),
            139 => array('associate_id' => '22F119372N', 'current_salary' => '8000', 'increment_amount' => '308.00'),
            140 => array('associate_id' => '22F119373N', 'current_salary' => '9900', 'increment_amount' => '403.00'),
            141 => array('associate_id' => '22F119376N', 'current_salary' => '8000', 'increment_amount' => '308.00'),
            142 => array('associate_id' => '22F502441O', 'current_salary' => '9700', 'increment_amount' => '393.00'),
            143 => array('associate_id' => '22F502442O', 'current_salary' => '8700', 'increment_amount' => '343.00'),
            144 => array('associate_id' => '22F119390N', 'current_salary' => '8000', 'increment_amount' => '308.00'),
            145 => array('associate_id' => '22F119401N', 'current_salary' => '10400', 'increment_amount' => '428.00'),
            146 => array('associate_id' => '22F119402N', 'current_salary' => '8000', 'increment_amount' => '308.00'),
            147 => array('associate_id' => '22F119405N', 'current_salary' => '10700', 'increment_amount' => '443.00'),
            148 => array('associate_id' => '22F119410N', 'current_salary' => '8000', 'increment_amount' => '308.00'),
            149 => array('associate_id' => '22F119412N', 'current_salary' => '8200', 'increment_amount' => '318.00'),
            150 => array('associate_id' => '22F119420N', 'current_salary' => '10000', 'increment_amount' => '408.00'),
            151 => array('associate_id' => '22F502444O', 'current_salary' => '9800', 'increment_amount' => '398.00'),
            152 => array('associate_id' => '22F119442N', 'current_salary' => '9600', 'increment_amount' => '484.00'),
            153 => array('associate_id' => '22F119443N', 'current_salary' => '9800', 'increment_amount' => '398.00'),
            154 => array('associate_id' => '22F119449N', 'current_salary' => '8200', 'increment_amount' => '318.00'),
            155 => array('associate_id' => '22F119480N', 'current_salary' => '10000', 'increment_amount' => '448.00'),
            156 => array('associate_id' => '22F119481N', 'current_salary' => '8000', 'increment_amount' => '308.00'),
            157 => array('associate_id' => '22F119482N', 'current_salary' => '9700', 'increment_amount' => '432.00'),
            158 => array('associate_id' => '22F119486N', 'current_salary' => '8000', 'increment_amount' => '308.00'),
            159 => array('associate_id' => '22F119489N', 'current_salary' => '11200', 'increment_amount' => '468.00'),
            160 => array('associate_id' => '22F119494N', 'current_salary' => '11000', 'increment_amount' => '458.00'),
            161 => array('associate_id' => '22F119505N', 'current_salary' => '9800', 'increment_amount' => '398.00'),
            162 => array('associate_id' => '22F119514N', 'current_salary' => '9200', 'increment_amount' => '368.00'),
            163 => array('associate_id' => '22F119515N', 'current_salary' => '8800', 'increment_amount' => '382.00'),
            164 => array('associate_id' => '22F119522N', 'current_salary' => '8420', 'increment_amount' => '361.00'),
            165 => array('associate_id' => '22F065321K', 'current_salary' => '8600', 'increment_amount' => '405.00'),
            166 => array('associate_id' => '22F119524N', 'current_salary' => '8000', 'increment_amount' => '308.00'),
            167 => array('associate_id' => '22F502467O', 'current_salary' => '8700', 'increment_amount' => '343.00'),
            168 => array('associate_id' => '22F119566N', 'current_salary' => '9800', 'increment_amount' => '477.00'),
            169 => array('associate_id' => '22F119567N', 'current_salary' => '8420', 'increment_amount' => '329.00'),
            170 => array('associate_id' => '22F119572N', 'current_salary' => '9600', 'increment_amount' => '388.00'),
            171 => array('associate_id' => '22F119573N', 'current_salary' => '10000', 'increment_amount' => '408.00'),
            172 => array('associate_id' => '22F119574N', 'current_salary' => '9800', 'increment_amount' => '398.00'),
            173 => array('associate_id' => '22F119603N', 'current_salary' => '10500', 'increment_amount' => '433.00'),
            174 => array('associate_id' => '22F119604N', 'current_salary' => '8000', 'increment_amount' => '308.00'),
            175 => array('associate_id' => '22F119608N', 'current_salary' => '8000', 'increment_amount' => '308.00'),
            176 => array('associate_id' => '22F119610N', 'current_salary' => '10500', 'increment_amount' => '433.00'),
            177 => array('associate_id' => '22F119611N', 'current_salary' => '9500', 'increment_amount' => '383.00'),
            178 => array('associate_id' => '22F119616N', 'current_salary' => '8600', 'increment_amount' => '338.00'),
            179 => array('associate_id' => '22F119621N', 'current_salary' => '10000', 'increment_amount' => '408.00'),
            180 => array('associate_id' => '22F119628N', 'current_salary' => '9700', 'increment_amount' => '393.00'),
            181 => array('associate_id' => '22F119629N', 'current_salary' => '10200', 'increment_amount' => '418.00'),
            182 => array('associate_id' => '22F119632N', 'current_salary' => '8720', 'increment_amount' => '344.00'),
            183 => array('associate_id' => '22F119641N', 'current_salary' => '10800', 'increment_amount' => '448.00'),
            184 => array('associate_id' => '22F119642N', 'current_salary' => '10700', 'increment_amount' => '443.00'),
            185 => array('associate_id' => '22F119660N', 'current_salary' => '8000', 'increment_amount' => '308.00'),
            186 => array('associate_id' => '22F502482O', 'current_salary' => '8600', 'increment_amount' => '338.00'),
            187 => array('associate_id' => '22F119670N', 'current_salary' => '10000', 'increment_amount' => '408.00'),
            188 => array('associate_id' => '22F119672N', 'current_salary' => '10500', 'increment_amount' => '433.00'),
            189 => array('associate_id' => '22F119678N', 'current_salary' => '11100', 'increment_amount' => '463.00'),
            190 => array('associate_id' => '22F119690N', 'current_salary' => '9550', 'increment_amount' => '385.00'),
        );
        $insert = [];
        $designation = collect(designation_by_id())->pluck('hr_designation_id', 'hr_designation_name');
        foreach ($data as $key => $value) {
            $promotion = null;
            if(isset($value['promotion']) && $value['promotion'] != ''){
                $promotion = $designation[$value['promotion']]??null;
            }
            $d = [
                'associate_id' => $value['associate_id'],
                'current_salary' => $value['current_salary'],
                'increment_type' => 2,
                'increment_amount' => $value['increment_amount'],
                'effective_date' => '2023-06-01',
                'initial_designation_id' => $promotion,
                'designation_id' => $promotion,
                'prepared_by' => 256,
            ];
            $insert[] = $d;
        }
        // dd($insert);
        if (count($insert) > 0) {
            $chunk = collect($insert)->chunk(100);
            foreach ($chunk as $key => $n) {
                DB::table('hr_increment_approval')->insertOrIgnore(collect($n)->toArray());
            }
        }
        return 'success';
    }

    public function earnLeaveBalance($value = '')
    {
        $year = 2021;
        $data = [];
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
            ->pluck('earned', 'leave_ass_id')
            ->toArray();
        $enjoy = array_filter($enjoy);
        // dd($enjoy);
        $insert = [];
        foreach ($data as $key => $value) {
            $earn = $getEarn[$key] ?? '';
            $enjoyEL = number_format($enjoy[$key] ?? 0, 3, '.', '');
            $carried = number_format($value['el2020'], 3, '.', '');
            $earned = number_format($value['el2021'], 3, '.', '');
            $checkBalance = $carried + $earned;
            if ($checkBalance > 40) {
                $extraEl = $checkBalance - 40;
                $earned = $earned - $extraEl;
                if ($earned < 0) {
                    $earned = 0;
                }
            }
            if ($earn == '') {
                // insert
                $insert[] = [
                    'associate_id' => $key,
                    'leave_year' => $year,
                    'carried' => $carried,
                    'earned' => $earned,
                    'enjoyed' => $enjoyEL,
                ];
            } else {
                // update
                DB::table('hr_earned_leave')
                    ->where('id', $earn->id)
                    ->update([
                        'carried' => $carried,
                        'earned' => $earned,
                        'enjoyed' => $enjoyEL,
                    ]);
            }
        }

        if (count($insert) > 0) {
            $chunk = collect($insert)->chunk(200);
            foreach ($chunk as $key => $n) {
                DB::table('hr_earned_leave')->insertOrIgnore(collect($n)->toArray());
            }
        }
        return 'success';
    }

    public function earnLeaveProcessByYear()
    {
        // return $this->leave->processEarnLeave(2022);
        return $this->leave->earnLeaveCarrie();
    }

    public function asSomeActuralForBuyerMode()
    {

        $buyerId = 8; //3 = ceil2, 4 = ceil4
        $getAssIds = [
            '19H103203N',
        ];
        $date = '2021-12-01';
        $month = date('m', strtotime($date));
        $year = date('Y', strtotime($date));

        $buyer = DB::table('hr_buyer_template')->where('id', $buyerId)->first();
        $salaryTable = 'hr_buyer_salary_' . $buyer->table_alias;
        $attTable = 'hr_buyer_att_' . $buyer->table_alias;

        $getEmployee = DB::table('hr_as_basic_info')
            ->whereIn('associate_id', $getAssIds)
            ->get()
            ->keyBy('associate_id');

        $getIds = collect($getEmployee)->pluck('as_id');

        $getBuerySalary = DB::table($salaryTable)
            ->where([
                'month' => $month,
                'year' => $year,
            ])
            ->whereIn('as_id', $getIds)
            ->get()
            ->keyBy('as_id');

        $getActrualSalary = DB::table('hr_monthly_salary')
            ->where([
                'month' => $month,
                'year' => $year,
            ])
            ->whereIn('as_id', $getAssIds)
            ->get()
            ->keyBy('as_id');
        // dd($getIds, $getEmployee, $getActrualSalary, $getBuerySalary);
        $d = [];
        foreach ($getAssIds as $assid) {
            $emp = $getEmployee[$assid];
            $asid = $emp->as_id;
            $buyerSalary = $getBuerySalary[$asid] ?? '';
            $monthlySalary = $getActrualSalary[$emp->associate_id] ?? '';
            //
            if ($monthlySalary != '' && $buyerSalary != '') {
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
                    'unit_id' => $monthlySalary->unit_id,
                ];
                // dd($salary, $buyerSalary, $monthlySalary);

                $d[] = DB::table($salaryTable)
                    ->where([
                        'as_id' => $asid,
                        'month' => $month,
                        'year' => $year,
                    ])->update($salary);
            }

        }

        return $d;

    }

    public function buyerSalaryDalete()
    {
        $buyerId = 8; //3 = ceil2, 4 = ceil4
        $getAssIds = [
            '19H103203N',
        ];
        $date = '2022-01-01';
        $month = date('m', strtotime($date));
        $year = date('Y', strtotime($date));

        $buyer = DB::table('hr_buyer_template')->where('id', $buyerId)->first();
        $salaryTable = 'hr_buyer_salary_' . $buyer->table_alias;
        $attTable = 'hr_buyer_att_' . $buyer->table_alias;
        $getEmployee = DB::table('hr_as_basic_info')
            ->whereIn('associate_id', $getAssIds)
            ->get()
            ->keyBy('associate_id');

        $getIds = collect($getEmployee)->pluck('as_id');

        $d[] = DB::table($salaryTable)
            ->where([
                'month' => $month,
                'year' => $year,
            ])
            ->whereIn('as_id', $getIds)
            ->delete();
        return $d;
    }

    public function benefitUpdateBasic($value = '')
    {
        $data = [];
        $getBenefit = DB::table('hr_benefits')
            ->whereIn('ben_as_id', $data)
            ->get()
            ->keyBy('ben_as_id');

        $d = [];
        $b = [];
        foreach ($data as $key => $value) {
            $benefit = $getBenefit[$value] ?? '';
            if ($benefit != '') {
                $basic = ceil($benefit->ben_basic);
                $ben_basic = number_format($basic, 3, '.', '');

                $current = ($benefit->ben_current_salary - ($benefit->ben_medical + $benefit->ben_transport + $benefit->ben_food)) - $basic;
                $ben_house_rent = number_format($current, 3, '.', '');

                $b[] = DB::table('hr_benefits')
                    ->where('ben_id', $benefit->ben_id)
                    ->update([
                        'ben_basic' => $ben_basic,
                        'ben_house_rent' => $ben_house_rent,
                    ]);
            } else {
                $d[] = $value;
            }
        }

        return $d;
    }

    public function presentCheckForHistory($value = '')
    {
        $unit = [1, 4, 5];
        $startDate = '2022-02-22';
        $endDate = '2022-02-22';
        // $endDate = date('Y-m-t', strtotime($startDate));
        $getAbsent = DB::table('hr_absent AS a')
            ->select('b.as_id', 'a.date', 'b.associate_id')
            ->join('hr_as_basic_info AS b', 'a.associate_id', 'b.associate_id')
            ->whereIn('b.as_unit_id', $unit)
            ->where('b.as_status', 1)
            ->whereBetween('date', [$startDate, $endDate])
            ->get();
        $getAbsentDate = collect($getAbsent)->groupBy('date', true);

        $emIds = array_column($getAbsent->toArray(), 'as_id');
        $emIds = array_unique($emIds);
        // dd($getAbsentDate);

        $getHistory = DB::table('hr_attendance_history AS a')
            ->select('a.as_id', 'a.att_date', 'a.raw_data')
            ->whereIn('a.as_id', $emIds)
            ->whereBetween('att_date', [$startDate, $endDate])
            ->get()
            ->groupBy('att_date', true);
        $d = [];
        foreach ($getAbsentDate as $date => $value) {
            $history = $getHistory[$date] ?? '';
            if ($history != '') {
                foreach ($value as $key => $v) {
                    $check = collect($history)->where('as_id', $v->as_id);

                    if (count($check) > 0) {
                        $d[$v->associate_id][] = $check;
                    }
                }
            }
        }

        dd($d);
        dd($getHistory['2022-02-01']);
    }

    public function salaryCheckForAbsent($value = '')
    {

        $startDate = '2022-05-01';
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
            if (count($check) > 0) {

            } else {
                $queue = (new ProcessUnitWiseSalary($tableName, $month, $year, $value->as_id, $totalDay))
                    ->onQueue('salarygenerate')
                    ->delay(Carbon::now()->addSeconds(2));
                dispatch($queue);
                $d[] = $value->associate_id;
            }
        }
        return $d;

    }
    public function slaryjob()
    {
        $asId = 29270; //3123 // //2953 // 8529 // 16002 //15794;//9071; //3762;
        $year = 2023;
        $month = '03';
        $totalDay = 31;
        $d = $this->salary->employeeMonthlySalaryProcess($asId, $month, $year, $totalDay);
        dd($d);
    }

    public function holidayRosterDelete()
    {
        $d = DB::table('holiday_roaster AS h')
            ->select('h.id')
            ->leftJoin('hr_as_basic_info AS b', 'h.as_id', 'b.associate_id')
            ->where('b.as_unit_id', 3)
            // ->where('b.as_subsection_id', 8)
            ->where('h.remarks', 'Holiday')
            ->whereBetween('h.date', ['2022-03-25', '2022-04-08'])
            ->get();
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

    public function afterIncrementBeforeSalary($value = '')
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
        //->where('as_id', '19K106084N')
        // ->where('ot_status', 0)
        //->whereIn('unit_id', [1,4,5])
            ->whereBetween(DB::raw("CONCAT_WS('-', year, month)"), [date('Y-m', strtotime('2020-12-01')), date('Y-m', strtotime('2021-12-01'))])
            ->get();

        $getSalary = collect($getSalary)->groupBy('as_id', true)
            ->map(function ($q) {
                return collect($q)->groupBy('month_year', true)->map(function ($p) {
                    return collect($p)->first();
                })->sortBy('month_year');
            });
        $activeMonthYear = '2021-12';

        $data = [];
        foreach ($getSalary as $asid => $salaryV) {

            $activeMonth = collect($salaryV)->where('month_year', $activeMonthYear);
            if (count($activeMonth) > 0) {
                $activeStatus = collect($activeMonth)->where('emp_status', 1);
                if (count($activeStatus) > 0) {
                    $s['as_id'] = $asid;
                    $gross = array_values($salaryV->toArray())[0]->gross;
                    $s['before_salary'] = (int) $gross;
                    $inc = 0;
                    foreach ($salaryV as $my => $value) {
                        if ($value->gross > $gross) {
                            $gross = $value->gross;
                        }
                    }

                    $s['after_salary'] = (int) $gross;
                    $s['increment'] = $s['after_salary'] - $s['before_salary'];
                    if ($s['increment'] < 0) {
                        $s['after_salary'] = $s['before_salary'];
                        $s['before_salary'] = $s['after_salary'];
                        $s['increment'] = abs($s['increment']);
                    }

                    $data[$asid][] = $s;
                }

            }
        }
        dd($data);
        $d = [];
        $inc = 0;
        foreach ($data as $key => $value) {
            $v = $value[0];
            $emp = $getEmployee[$v['as_id']] ?? '';
            if ($emp != '') {
                $d[] = array(
                    'Unit' => $unit[$emp->as_unit_id]['hr_unit_short_name'],
                    'Oracle Id' => $emp->as_oracle_code,
                    'Associate Id' => $emp->associate_id,
                    'Name' => $emp->as_name,
                    'OT/Non-OT' => $emp->as_ot == 1 ? 'OT' : 'Non-OT',
                    'Designation' => $designation[$emp->as_designation_id]['hr_designation_name'] ?? '',
                    'Department' => $department[$emp->as_department_id]['hr_department_name'] ?? '',
                    'after salary' => $v['after_salary'],
                    'before salary' => $v['before_salary'],
                    'increment' => $v['increment'],
                );
                // $inc += $v['increment'];
            }

        }

        // return $inc;

        return (new FastExcel(collect($d)))->download('employees.xlsx');

        // dd($data['21B501247O']);
    }

    public function phpInfoCheck()
    {
        ini_set('zlib.output_compression', 1);
        phpinfo();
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
        $unit = 8;
        $date = ['2023-03-21'];
        $tableName = get_att_table($unit);
        $queue = (new ProcessEmployeeAbsent($tableName, $date, $unit))
            ->delay(Carbon::now()->addSeconds(2));
            dispatch($queue);
        return 'success';
    }

    public function getBiostarData()
    {
        return $this->attSyn->deviceToDataSyn();
    }

    public function processBiostarData()
    {
        return $this->attSyn->attSynToProcessing();
    }

    public function testLate(Request $request)
    {
        $input = $request->all();
        if(!isset($request->month) || !isset($request->unit)){
            return "error";
        }
        $section = section_by_id();
        $department = department_by_id();
        $d = [];
        $aunit = $request->unit;
        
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
        $yearMonth = $request->month;
        $totalDay = date('t', strtotime($request->month.'01'));
        
        $getat = [];
        for($i=1; $i<=$totalDay; $i++) {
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
    public function testNolate(Request $request)
    {
        $input = $request->all();
        if(!isset($request->month) || !isset($request->unit)){
            return "error";
        }
        $section = section_by_id();
        $department = department_by_id();
        $d = [];
        $aunit = $request->unit;
        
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
        $yearMonth = $request->month;
        $totalDay = date('t', strtotime($request->month.'01'));
        $getat = [];
        for($i=01; $i<=$totalDay; $i++) {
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
    public function testOtHourCheck(Request $request)
    {
        $input = $request->all();
        if(!isset($request->month) || !isset($request->unit)){
            return "error";
        }
        $section = section_by_id();
        $department = department_by_id();
        $d = [];
        
        $aunit = $request->unit;
        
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
        $yearMonth = $request->month;
        
        $getBasic = DB::table('hr_as_basic_info')
        ->where('as_ot', 1)
        ->whereIn('as_unit_id', $uniti)
        ->where('as_status', 1)
        ->pluck('as_id');
        $totalDay = date('t', strtotime($request->month.'01'));
        $getat = [];
        for($i=01; $i<=$totalDay; $i++) {
            $getData = DB::table($tbm)
            ->select('ba.associate_id', 'ba.as_oracle_code', 'ba.as_department_id', 'ba.as_section_id', 'ba.as_name','m.*', 'b.hr_shift_end_time', 'b.hr_shift_break_time')
            ->where('m.in_date', $yearMonth.$i)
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

    public function shiftRoasterUpdate()
    {
        $data = DB::table('hr_shift_roaster as r')
            ->select('r.*')
            ->join('hr_as_basic_info as b', 'r.shift_roaster_associate_id', 'b.associate_id')
            ->whereIn('b.as_status', [1,6])
            ->where('r.shift_roaster_year', 2022)
            ->where('r.shift_roaster_month', '11')
            ->get();
        $da = [];
        foreach ($data as $key => $d) {
            for ($i=1; $i < 31; $i++) { 
                $day= "day_".$i;
                if(isset($d->$day) && $d->$day == 'NIGHT'){
                    // $x = DB::table('hr_shift_roaster')
                    // ->where('shift_roaster_id', $d->shift_roaster_id)
                    // ->update([$day => 'Night']);
                    $da[] = $x;
                }
            }
        }
        dd($da);
    }

    public function reportInfoUpdate($value='')
    {
        $data = [];
        
        foreach ($data as $key => $value) {
            DB::table('hr_as_basic_info')
                ->where('associate_id', $value['id'])
                ->update(['reporting_to' => $value['reporting_to']]);
        }

        return 'success';
    }

    public function styleSampleManual($value='')
    {
        $data = '';
        $datas = explode('-xin', $data);
        $xyInsert = [];
        $xy = [];
        foreach ($datas as $key => $value) {
            $xy = explode('$', $value);
            $sl = $key+1;
            $id = DB::table('style_info_samples')
                ->where('sl', $sl)
                ->pluck('id')
                ->first();
            foreach ($xy as $key1 => $f) {
                if($f != null){
                    $xyInsert[] = ['style_info_sample_id'=>$id, 'features'=>$f];
                    // DB::table('style_info_sample_features')->insert();
                }
            }
        }
        // dd($xyInsert);
        if(count($xyInsert) > 0){
            $chunk = collect($xyInsert)->chunk(20);
            foreach ($chunk as $key => $n) {        
                DB::table('style_info_sample_features')->insertOrIgnore(collect($n)->toArray());
            }
        }
        // dd($xyInsert);
        return 'success';
        $data = [];
        if(count($data) > 0){
            $chunk = collect($data)->chunk(20);
            // dd($chunk);
            foreach ($chunk as $key => $n) {        
                DB::table('style_info_samples')->insertOrIgnore(collect($n)->toArray());
            }
        }
        return 'success';
    }

    public function goldenEmployee($value='')
    {
        $getData = DB::table('hr_monthly_salary')
            ->whereIn('unit_id', [1,4,5])
            ->where('ot_status', 1)
            ->where('year', 2022)
            ->get();
        $getEmployee = DB::table('hr_as_basic_info')
            ->whereIn('as_unit_id', [1,4,5])
            ->whereIn('as_status', [1, 6])
            ->where('as_ot', 1)
            ->pluck('as_doj', 'associate_id');
        $getData = collect($getData)->groupBy('as_id', true)
            ->map(function($q, $k){
                $p = (object)[];
                $p->as_id = $k;
                $p->late = collect($q)->sum('late_count');
                $p->absent = collect($q)->sum('absent');
                $p->leave = collect($q)->sum('leave');
                return $p;
            });
        $getData = collect($getData)->where('late', 0)->where('absent', 0)->where('leave', 0)->map(function($q)use($getEmployee){
            if(isset($getEmployee[$q->as_id])){
                $q->as_doj = $getEmployee[$q->as_id];
                return $q;
            }
        })->filter();
        // dd($getData);
        foreach ($getData as $att) {
            $d[] = array(
                'Associate Id' => $att->as_id,
                'DOJ' => $att->as_doj
            );
        }
        return (new FastExcel(collect($d)))->download('golden employee.xlsx');
    }

    public function employeeSalaryBankTds($value='')
    {
        $designation = designation_by_id();
        $department = department_by_id();
        $unit = unit_by_id();
        $getEmployee = DB::table('hr_as_basic_info as b')
            ->select('b.as_id', 'b.associate_id', 'b.as_name', 'b.as_designation_id', 'b.as_unit_id', 'b.as_department_id', 'ben.ben_id', 'ben.ben_current_salary as gross', 'ben.ben_basic', 'ben.ben_cash_amount as cash', 'ben.ben_bank_amount as bank', 'ben.ben_tds_amount as before_tds', 'ben.bank_no', 'ben.bank_name')
            ->leftJoin('hr_benefits as ben', 'b.associate_id', 'ben.ben_as_id')
            ->where('b.as_ot', 0)
            // ->where('b.associate_id', 'like', '%92A010001B%')
            ->where('ben.ben_bank_amount', '>', 0)
            ->where('b.as_status', 1)
            ->get();
        $data = [];
        foreach ($getEmployee as $key => $emp) {
            $emp->designation = $designation[$emp->as_designation_id]['hr_designation_name']??'';
            $emp->department = $department[$emp->as_department_id]['hr_department_name']??'';
            $emp->unit = $unit[$emp->as_unit_id]['hr_unit_short_name']??'';
            if(!in_array($emp->designation, ['DEPUTY MANAGING DIRECTOR', 'CHIEF EXECUTIVE OFFICER', 'VICE PRESIDENT', 'CHIEF OPERATING OFFICER'])){
                $data[] = employee_benefit_calculate($emp);
            }
        }
        // dd($data);
        // $data = collect($data)->where('bank', '0')->all();
        foreach ($data as $emp) {
            
            $d[] = array(
                'Associate Id' => $emp->associate_id,
                'Name' => $emp->as_name,
                'Unit' => $emp->unit,
                'Department' => $emp->department,
                'Department' => $emp->designation,
                'Gross' => $emp->gross,
                'before_bank' => $emp->bank,
                'before_cash' => $emp->cash,
                'before_tds' => $emp->before_tds,
                'before_percent' => $emp->bank_percent,
                'after_bank' => $emp->ben_bank_amount,
                'after_cash' => $emp->ben_cash_amount,
                'after_tds' => $emp->tds,
                'totalTaxBeforeInvs' => $emp->totalTaxBeforeInvs??0,
                'after_percent' => $emp->after_percent,
                'yearly_basic' => $emp->yearly_basic,
                'yearly_bonus' => $emp->yearly_bonus,
                'yearly_income' => $emp->yearly_income,
                'investment' => $emp->investment,
                'rebate' => $emp->rebate,
            );
        }
        return (new FastExcel(collect($d)))->download('Bank Part.xlsx');
        
        dd($d);

    }

    public function punchManualDownload()
    {
        $date = '2023-03-14';
        $unit = 8;
        if($unit == 1){
            $connection = 'mbmface';
            $units = [1,4,5];
        }else{
            $connection = 'cewface';
            $units = [8];
        }
        
        $getEmployee = DB::table('hr_as_basic_info')
            // ->whereIn('as_unit_id', $units)
            ->pluck('as_rfid_code', 'associate_id');
        $getData = DB::connection($connection)
            ->table('iclock_transaction')
            ->select('id', 'punch_time', 'terminal_id as devid', 'emp_code as user_id')
            ->where('punch_time', 'like', $date.'%')
            ->get();

        $content = '';
        if($unit == 1){
            $content = 'Department,Name,Card No,Date,Time'.PHP_EOL;
            foreach ($getData as $key => $value) {
                $rfid = $getEmployee[$value->user_id]??'';
                if($rfid != null){
                    $date = date('Y/m/d', strtotime($value->punch_time));
                    $time = date('H:i:s', strtotime($value->punch_time));
                    $dataAtt = ',,'.$rfid.','.$date.','.$time.PHP_EOL;
                    $content .= $dataAtt;
                }
            }
        }else{
            $content = 'Department Name Card No Date Time'.PHP_EOL;
            foreach ($getData as $key => $value) {
                $rfid = $getEmployee[$value->user_id]??'';
                if($rfid != null){
                    $date = date('Y/m/d', strtotime($value->punch_time));
                    $time = date('H:i:s', strtotime($value->punch_time));
                    $dataAtt = '  '.$rfid.' '.$date.' '.$time.PHP_EOL;
                    $content .= $dataAtt;
                }
            }
        }
        
        
        // file name that will be used in the download
        $fileName = $connection.'-'.$date.".txt";

        // use headers in order to generate the download
        $headers = [
          'Content-type' => 'text/plain', 
          'Content-Disposition' => sprintf('attachment; filename="%s"', $fileName),
          'Content-Length' => strlen($content)
        ];

        return Response::make($content, 200, $headers);
        dd($d);
    }

    public function otHourRemarkUpdate($value='')
    {
        $datax = [];
        $x = [];
        foreach ($datax as $key => $value) {
            $p = [
                'out_time' => $value['out_time'],
                'ot_hour' => $value['ot_hour']
            ];
            $x[] =
            [
                'data' => $p,
                'keyval' => $value['id']
            ];
            // DB::table('hr_attendance_ceil')
            // ->where('id', $key)
            // ->update(['ot_hour' => $value['ot_hour'],'remarks'=>$value['remarks']]);
        }
        $chunked = array_chunk($x, 100);
        foreach ($chunked as $key => $update) {
            if(count($update) > 0){
                (new QueryExtra)
                ->table('hr_attendance_ceil')
                ->whereKey('id')
                ->bulkup($update);
            }
        }
        return count($x);
        return 'success';
    }

    public function processShiftInfo(Request $request)
    {
        $input = $request->all();
        if(!isset($request->month) || !isset($request->unit)){
            return "error";
        }
        $d = [];
        $aunit = $request->unit;
        if($aunit == 1){
            $uniti = [1,4,5];
        }elseif($aunit == 2){
            $uniti = [2];
        }elseif($aunit == 3){
            $uniti = [3];
        }elseif($aunit == 8){
            $uniti = [8];
        }elseif($aunit == 9){
            $uniti = [9];
        }
        
        $tb = get_att_table($aunit);
        $tbm =  $tb.' AS m';
        $yearMonth = $request->month;
        $startDate = date('Y-m-d', strtotime($yearMonth.'-01'));
        $endDate = date('Y-m-t', strtotime($startDate));
        $getEmp = DB::table('hr_as_basic_info')
            ->select('as_id', 'associate_id', 'as_unit_id', 'as_location')
            ->whereIn('as_unit_id', $uniti)
            ->get()
            ->keyBy('as_id');
        $getAttendance = DB::table($tb)
            ->whereBetween('in_date', [$startDate, $endDate])
            ->whereNull('late_start')
            ->take(5000)
            ->get();
        $getShiftCode = collect($getAttendance)->pluck('hr_shift_code')->unique();
        $getShiftMaster = DB::table('hr_shift')
            ->select('hr_shift_id', 'hr_shift_name', 'hr_shift_code', 'hr_shift_start_time', 'hr_shift_end_time', 'hr_shift_break_time', 'hr_shift_night_flag')
            ->whereIn('hr_shift_code', $getShiftCode)
            ->get()
            ->keyBy('hr_shift_code');
        // dd($getShiftMaster);
        $getShiftHistory = DB::table('hr_shift_history as h')
            ->select('h.hr_shift_id', 's.hr_shift_name', 'h.hr_shift_code', 'h.hr_shift_start_time', 'h.hr_shift_end_time', 'h.hr_shift_break_time', 's.hr_shift_night_flag')
            ->leftJoin('hr_shift as s', 'h.hr_shift_id', 's.hr_shift_id')
            ->whereIn('h.hr_shift_code', $getShiftCode)
            ->get()
            ->keyBy('hr_shift_code');
        $getShiftData = array_merge($getShiftMaster->toArray(), $getShiftHistory->toArray());
        // dd($getShiftHistory);
        $update = [];
        foreach ($getAttendance as $key => $getEmpAtt) {
            $getEmployee = $getEmp[$getEmpAtt->as_id]??[];
            
            $shift = $getShiftData[$getEmpAtt->hr_shift_code];
            $shiftName    = $shift->hr_shift_name;
            $break_minute = $shift->hr_shift_break_time;
            $shift_start = $getEmpAtt->in_date.' '.$shift->hr_shift_start_time;
            $shift_end = date("Y-m-d H:i:s", strtotime("+".$break_minute." minute", strtotime($getEmpAtt->in_date.' '.$shift->hr_shift_end_time)));
            if($shift->hr_shift_night_flag == "1"){
                $shift_end = date("Y-m-d H:i:s", strtotime("+1 day", strtotime($shift_end)));
            }
            // late
            if(in_array($getEmployee->as_unit_id, [1,4,5,9]) || $getEmployee->as_location == '12'){
                $lateTime = 2;
            }elseif(in_array($getEmployee->as_unit_id, [2,3])){
                $lateTime = 3;
            }elseif(in_array($getEmployee->as_unit_id, [8])){
                $lateTime = 5;
            }else{
                $lateTime = 2;
            }
            if(in_array($getEmployee->as_unit_id, [1,4,5,9]) && $getEmpAtt->in_date == '2023-04-18' && $getEmpAtt->hr_shift_code == 'U1M'){
                $lateTime = 20;
            }
            
            $addMinSec = '+'.$lateTime.' minute +1 seconds';
            $late_start = date('Y-m-d H:i:s', strtotime($addMinSec, strtotime($shift_start)));
            $p = [
                'late_start' => $late_start,
                'break_minute' => $break_minute,
                'shift_start' => $shift_start,
                'shift_end' => $shift_end
            ];
            $update[] = [
                'data' => $p,
                'keyval' => $getEmpAtt->id
            ];
        }

        // dd($update);
        $chunked = array_chunk($update, 500);
        foreach ($chunked as $key => $up) {
            if(count($up) > 0){
                (new QueryExtra)
                ->table($tb)
                ->whereKey('id')
                ->bulkup($up);
            }
        }
        return count($update);
    }

    public function earnLeaveUpdate($value='')
    {
        $aunit = 8;
        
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

        $getEarn = DB::table('hr_earned_leave as el')
            ->select('el.*', 'b.as_id')
            ->leftJoin('hr_as_basic_info as b', 'el.associate_id', 'b.associate_id')
            ->where('el.leave_year', 2022)
            ->whereIn('b.as_unit_id', $uniti)
            ->where('carried', '<', 40)
            ->whereIn('b.as_status', [1,6])
            ->get()
            ->keyBy('as_id');

        $att = DB::table($tb)
            ->select('as_id', DB::raw('count(*) as total_att'))
            ->whereYear('in_date', 2022)
            ->groupBy('as_id')
            ->get();

        $update = [];
        foreach ($att as $key => $value) {
            $el = $getEarn[$value->as_id]??'';
            if($el != ''){
                $elBal = $el->earned - number_format($value->total_att/18, 2, '.', '');
                if($elBal <> 0){
                    $p = [
                        'earned' => number_format($value->total_att/18, 2, '.', '')
                    ];
                    $update[] =
                    [
                        'data' => $p,
                        'keyval' => $el->id
                    ];
                }
            }
        }
        $chunked = array_chunk($update, 100);
        foreach ($chunked as $key => $up) {
            if(count($up) > 0){
                (new QueryExtra)
                ->table('hr_earned_leave')
                ->whereKey('id')
                ->bulkup($up);
            }
        }
        return count($update);
        dd($update[0]);

    }

    public function punchMissing($value='')
    {
        $aunit = 3;
        $startDate = date('Y-m-d', strtotime('2023-04-01'));
        $yrMon = date('Y-m', strtotime($startDate));
        $endDate = date('Y-m-t', strtotime($startDate));
        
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

        $getOutSide = DB::table('hr_outside as o')
            ->select('b.as_id', 'o.as_id as associate_id', 'o.start_date', 'o.end_date', 'o.requested_location')
            ->leftJoin('hr_as_basic_info as b', 'o.as_id', 'b.associate_id')
            ->where('o.start_date', '>=', $startDate)
            ->where('o.end_date', '<=', $endDate)
            ->whereIn('b.as_unit_id', $uniti)
            ->where('requested_location', '!=', 'Outside')
            ->get()
            ->groupBy('as_id', true);
        
        $get_dates = [];
        foreach ($getOutSide as $key => $outs) {
            foreach ($outs as $key1 => $outside) {
                $period = CarbonPeriod::create($outside->start_date, $outside->end_date);
                foreach ($period as $date) {
                    $get_dates[$key][$date->format('Y-m-d')] = $outside->requested_location;
                }
            }
        }
        $asIds = array_keys($get_dates);
        $getOutAtt = DB::table($tbm)
            ->whereBetween('in_date', [$startDate, $endDate])
            ->whereIn('as_id', $asIds)
            ->get();
        $getOutAtt = collect($getOutAtt)->groupBy('as_id', true)
            ->map(function($q){
                return $q->pluck('in_date');
            });
        $dates = collect($get_dates)->map(function($q, $k)use($getOutAtt){
            $userAtt = $getOutAtt[$k]??'';
            if($userAtt != ''){
                $empAtt = collect($q)->map(function($p, $uk)use($userAtt){
                    if(in_array($uk, $userAtt->toArray())){
                        return $uk;
                    }
                })->filter();
                return count($empAtt)*2;
            }
        })->filter();
        // dd($dates);
        $getData = DB::table($tbm)
            ->whereBetween('in_date', [$startDate, $endDate])
            ->where(function ($query) {
                $query->whereNull('in_time')
                ->orWhereNull('out_time')
                ->orWhere('remarks', 'DSI');
            })
            ->get()
            ->groupBy('as_id', true);
        $outKey = array_keys($dates->toArray());
        $getKey = array_keys($getData->toArray());
        $outDiff = collect($dates)->map(function($q, $k)use($getData){
            if(!isset($getData[$k])){
                return $q;
            }
        })->filter()->toArray();
        $getData = collect($getData)->map(function($q, $k)use($dates, $get_dates){
            $eAtt = $get_dates[$k]??'';
            $countAl = $dates[$k]??0;
            if($eAtt != ''){
                return collect($q)->whereNotIn('in_date', array_keys($eAtt))->count() + $countAl;
            }else{
                return collect($q)->count() + $countAl;
            }
        })->toArray();
        $totalEmp = $getData + $outDiff;
        $totalEmpId = array_keys($totalEmp);
        $unit = unit_by_id();
        $location = location_by_id();
        $department = department_by_id();
        $designation = designation_by_id();
        $section = section_by_id();
        $getEmp = DB::table('hr_as_basic_info as b')
            ->select('b.as_id', 'b.associate_id', 'b.as_name', 'b.as_unit_id', 'b.as_location', 'b.as_designation_id', 'b.as_department_id', 'b.as_section_id')
            ->whereIn('as_id', $totalEmpId)
            ->get();
        $data = [];
        foreach ($getEmp as $key => $value) {
            $checkCount = $totalEmp[$value->as_id]??0;
            if($checkCount > 10){
                $data[] = [
                    'Associate Id' => $value->associate_id,
                    'Name' => $value->as_name,
                    'Unit' => $unit[$value->as_unit_id]['hr_unit_short_name'],
                    'Location' => $location[$value->as_location]['hr_location_short_name'],
                    'Designation' => $designation[$value->as_designation_id]['hr_designation_name'],
                    'Department' => $department[$value->as_department_id]['hr_department_name'],
                    'Section' => $section[$value->as_section_id]['hr_section_name'],
                    'Count' => $totalEmp[$value->as_id]??0,
                ];
            }
            
        }
        $unitName = $unit[$aunit]['hr_unit_short_name'];
        return (new FastExcel(collect($data)))->download($unitName.'-'.$yrMon.'-punch mismatch.xlsx');
    }

    public function storeDirBulkUpload($value='')
    {
        $type = 1;
        $data = array(
            0 => array('hr_unit_id' => '2', 'mr_buyer_id' => '131', 'mr_style_no' => 'KANT OUT', 'item' => 'Fabric', 'art_name' => 'T4098', 'clr_name' => 'ELEGANT BLUE', 'uom' => 'Yds', 'stock_qty' => '100'),
            1 => array('hr_unit_id' => '2', 'mr_buyer_id' => '131', 'mr_style_no' => '145193/156441/275588/275592/375337', 'item' => 'Fabric', 'art_name' => 'RE-520', 'clr_name' => 'INDIGO', 'uom' => 'Yds', 'stock_qty' => '100'),
            2 => array('hr_unit_id' => '2', 'mr_buyer_id' => '131', 'mr_style_no' => '151415/151258', 'item' => 'Fabric', 'art_name' => 'PDL-CLS-1593', 'clr_name' => 'INDIGO', 'uom' => 'Yds', 'stock_qty' => '100'),
            3 => array('hr_unit_id' => '2', 'mr_buyer_id' => '131', 'mr_style_no' => '156438', 'item' => 'Fabric', 'art_name' => 'PDL-SPS-4804', 'clr_name' => 'INDIGO', 'uom' => 'Yds', 'stock_qty' => '100'),
            4 => array('hr_unit_id' => '2', 'mr_buyer_id' => '49', 'mr_style_no' => 'D21371-C072-B212', 'item' => 'Fabric', 'art_name' => '23Q1', 'clr_name' => 'Smoke olive', 'uom' => 'Yds', 'stock_qty' => '100'),
            5 => array('hr_unit_id' => '2', 'mr_buyer_id' => '49', 'mr_style_no' => 'D23634-C900-C531', 'item' => 'Fabric', 'art_name' => '23Q3', 'clr_name' => 'G106-elephant skin', 'uom' => 'Mtr', 'stock_qty' => '100'),
            6 => array('hr_unit_id' => '2', 'mr_buyer_id' => '49', 'mr_style_no' => 'D23634-C900-C744', 'item' => 'Fabric', 'art_name' => '23Q3', 'clr_name' => 'C744-dark olive', 'uom' => 'Mtr', 'stock_qty' => '100'),
            7 => array('hr_unit_id' => '2', 'mr_buyer_id' => '49', 'mr_style_no' => 'D23677-C962-6484', 'item' => 'Fabric', 'art_name' => '23Q3', 'clr_name' => '6484-dk black', 'uom' => 'Mtr', 'stock_qty' => '100'),
            8 => array('hr_unit_id' => '2', 'mr_buyer_id' => '49', 'mr_style_no' => 'D23677-D296-5781', 'item' => 'Fabric', 'art_name' => '23Q3', 'clr_name' => '868-rank blue', 'uom' => 'Mtr', 'stock_qty' => '100'),
            9 => array('hr_unit_id' => '2', 'mr_buyer_id' => '49', 'mr_style_no' => 'D23677-C962-G144', 'item' => 'Fabric', 'art_name' => '23Q3', 'clr_name' => 'G144-dk black blurry camo', 'uom' => 'Mtr', 'stock_qty' => '100'),
            10 => array('hr_unit_id' => '2', 'mr_buyer_id' => '49', 'mr_style_no' => 'D23677-D296-6484', 'item' => 'Fabric', 'art_name' => '23Q3', 'clr_name' => '6484-dk black', 'uom' => 'Mtr', 'stock_qty' => '100'),
            11 => array('hr_unit_id' => '2', 'mr_buyer_id' => '49', 'mr_style_no' => 'D21038-D305-6484', 'item' => 'Fabric', 'art_name' => '23Q3', 'clr_name' => '6484-dk black', 'uom' => 'Mtr', 'stock_qty' => '100'),
            12 => array('hr_unit_id' => '2', 'mr_buyer_id' => '49', 'mr_style_no' => 'D21038-D305-868', 'item' => 'Fabric', 'art_name' => '23Q3', 'clr_name' => '868-rank blue', 'uom' => 'Mtr', 'stock_qty' => '100'),
            13 => array('hr_unit_id' => '2', 'mr_buyer_id' => '49', 'mr_style_no' => 'D21038-D305-995', 'item' => 'Fabric', 'art_name' => '23Q3', 'clr_name' => '995-asfalt', 'uom' => 'Mtr', 'stock_qty' => '100'),
            14 => array('hr_unit_id' => '2', 'mr_buyer_id' => '49', 'mr_style_no' => 'D21038-D305-B444', 'item' => 'Fabric', 'art_name' => '23Q3', 'clr_name' => 'B444-safari', 'uom' => 'Mtr', 'stock_qty' => '100'),
            15 => array('hr_unit_id' => '2', 'mr_buyer_id' => '49', 'mr_style_no' => 'D21038-D305-C744', 'item' => 'Fabric', 'art_name' => '23Q3', 'clr_name' => 'C744-dark olive', 'uom' => 'Mtr', 'stock_qty' => '100'),
            16 => array('hr_unit_id' => '2', 'mr_buyer_id' => '49', 'mr_style_no' => 'D21038-D305-G106', 'item' => 'Fabric', 'art_name' => '23Q3', 'clr_name' => 'G106-elephant skin', 'uom' => 'Mtr', 'stock_qty' => '100'),
            17 => array('hr_unit_id' => '2', 'mr_buyer_id' => '49', 'mr_style_no' => 'D21371-C072-6484', 'item' => 'Fabric', 'art_name' => '23Q3', 'clr_name' => '6484-dk black', 'uom' => 'Mtr', 'stock_qty' => '100'),
            18 => array('hr_unit_id' => '2', 'mr_buyer_id' => '49', 'mr_style_no' => 'D21973-D387-6484', 'item' => 'Fabric', 'art_name' => '23Q3', 'clr_name' => '6484-dk black', 'uom' => 'Mtr', 'stock_qty' => '100'),
            19 => array('hr_unit_id' => '2', 'mr_buyer_id' => '49', 'mr_style_no' => 'D21973-D387-868', 'item' => 'Fabric', 'art_name' => '23Q3', 'clr_name' => '868-rank blue', 'uom' => 'Mtr', 'stock_qty' => '100'),
            20 => array('hr_unit_id' => '2', 'mr_buyer_id' => '49', 'mr_style_no' => 'D21973-D387-C744', 'item' => 'Fabric', 'art_name' => '23Q3', 'clr_name' => 'C744-dark olive', 'uom' => 'Mtr', 'stock_qty' => '100'),
            21 => array('hr_unit_id' => '2', 'mr_buyer_id' => '49', 'mr_style_no' => 'D21973-D387-D607', 'item' => 'Fabric', 'art_name' => '23Q3', 'clr_name' => 'D607-oyster mushroom', 'uom' => 'Mtr', 'stock_qty' => '100'),
            22 => array('hr_unit_id' => '2', 'mr_buyer_id' => '49', 'mr_style_no' => 'D21974-C105-6484', 'item' => 'Fabric', 'art_name' => '23Q3', 'clr_name' => '6484-dk black', 'uom' => 'Mtr', 'stock_qty' => '100'),
            23 => array('hr_unit_id' => '2', 'mr_buyer_id' => '49', 'mr_style_no' => 'D21974-C105-868', 'item' => 'Fabric', 'art_name' => '23Q3', 'clr_name' => '868-rank blue', 'uom' => 'Mtr', 'stock_qty' => '100'),
            24 => array('hr_unit_id' => '2', 'mr_buyer_id' => '49', 'mr_style_no' => 'D21974-C105-995', 'item' => 'Fabric', 'art_name' => '23Q3', 'clr_name' => '995-asfalt', 'uom' => 'Mtr', 'stock_qty' => '100'),
            25 => array('hr_unit_id' => '2', 'mr_buyer_id' => '49', 'mr_style_no' => 'D21974-C105-B444', 'item' => 'Fabric', 'art_name' => '23Q3', 'clr_name' => 'B444-safari', 'uom' => 'Mtr', 'stock_qty' => '100'),
            26 => array('hr_unit_id' => '2', 'mr_buyer_id' => '49', 'mr_style_no' => 'D21974-C105-G106', 'item' => 'Fabric', 'art_name' => '23Q3', 'clr_name' => 'G106-elephant skin', 'uom' => 'Mtr', 'stock_qty' => '100'),
            27 => array('hr_unit_id' => '2', 'mr_buyer_id' => '49', 'mr_style_no' => 'D21975-D504-5781', 'item' => 'Fabric', 'art_name' => '23Q3', 'clr_name' => '5781-axis', 'uom' => 'Mtr', 'stock_qty' => '100'),
            28 => array('hr_unit_id' => '2', 'mr_buyer_id' => '49', 'mr_style_no' => 'D21975-D504-6484', 'item' => 'Fabric', 'art_name' => '23Q3', 'clr_name' => '6484-dk black', 'uom' => 'Mtr', 'stock_qty' => '100'),
            29 => array('hr_unit_id' => '2', 'mr_buyer_id' => '49', 'mr_style_no' => 'D21975-D504-C744', 'item' => 'Fabric', 'art_name' => '23Q3', 'clr_name' => 'C744-dark olive', 'uom' => 'Mtr', 'stock_qty' => '100'),
            30 => array('hr_unit_id' => '2', 'mr_buyer_id' => '49', 'mr_style_no' => 'D21975-D504-G052', 'item' => 'Fabric', 'art_name' => '23Q3', 'clr_name' => 'G052-rooibos tea', 'uom' => 'Mtr', 'stock_qty' => '100'),
            31 => array('hr_unit_id' => '2', 'mr_buyer_id' => '49', 'mr_style_no' => 'D21975-D504-G106', 'item' => 'Fabric', 'art_name' => '23Q3', 'clr_name' => 'G106-elephant skin', 'uom' => 'Mtr', 'stock_qty' => '100'),
            32 => array('hr_unit_id' => '2', 'mr_buyer_id' => '49', 'mr_style_no' => 'D22904-D387-6484', 'item' => 'Fabric', 'art_name' => '23Q3', 'clr_name' => '6484-dk black', 'uom' => 'Mtr', 'stock_qty' => '100'),
            33 => array('hr_unit_id' => '2', 'mr_buyer_id' => '49', 'mr_style_no' => 'D22904-D387-868', 'item' => 'Fabric', 'art_name' => '23Q3', 'clr_name' => '868-rank blue', 'uom' => 'Mtr', 'stock_qty' => '100'),
            34 => array('hr_unit_id' => '2', 'mr_buyer_id' => '49', 'mr_style_no' => 'D22904-D387-C744', 'item' => 'Fabric', 'art_name' => '23Q3', 'clr_name' => 'C744-dark olive', 'uom' => 'Mtr', 'stock_qty' => '100'),
            35 => array('hr_unit_id' => '2', 'mr_buyer_id' => '49', 'mr_style_no' => 'D02190-D190-248', 'item' => 'Fabric', 'art_name' => '23Q3', 'clr_name' => '248-tobacco', 'uom' => 'Mtr', 'stock_qty' => '100'),
            36 => array('hr_unit_id' => '2', 'mr_buyer_id' => '49', 'mr_style_no' => 'D02190-D190-C744', 'item' => 'Fabric', 'art_name' => '23Q3', 'clr_name' => 'C744-dark olive', 'uom' => 'Mtr', 'stock_qty' => '100'),
            37 => array('hr_unit_id' => '2', 'mr_buyer_id' => '49', 'mr_style_no' => 'D02190-D213-992', 'item' => 'Fabric', 'art_name' => '23Q3', 'clr_name' => '992-shadow', 'uom' => 'Mtr', 'stock_qty' => '100'),
            38 => array('hr_unit_id' => '2', 'mr_buyer_id' => '49', 'mr_style_no' => 'D02190-D213-C744', 'item' => 'Fabric', 'art_name' => '23Q3', 'clr_name' => 'C744-dark olive', 'uom' => 'Mtr', 'stock_qty' => '100'),
            39 => array('hr_unit_id' => '2', 'mr_buyer_id' => '49', 'mr_style_no' => 'D02190-D213-G106', 'item' => 'Fabric', 'art_name' => '23Q3', 'clr_name' => 'G106-elephant skin', 'uom' => 'Mtr', 'stock_qty' => '100'),
            40 => array('hr_unit_id' => '2', 'mr_buyer_id' => '49', 'mr_style_no' => 'D02190-D326-G143', 'item' => 'Fabric', 'art_name' => '23Q3', 'clr_name' => 'G143-tobacco blurry camo', 'uom' => 'Mtr', 'stock_qty' => '100'),
            41 => array('hr_unit_id' => '2', 'mr_buyer_id' => '49', 'mr_style_no' => 'D02190-D326-G144', 'item' => 'Fabric', 'art_name' => '23Q3', 'clr_name' => 'G144-dk black blurry camo', 'uom' => 'Mtr', 'stock_qty' => '100'),
            42 => array('hr_unit_id' => '2', 'mr_buyer_id' => '49', 'mr_style_no' => 'D20147-D190-6484', 'item' => 'Fabric', 'art_name' => '23Q3', 'clr_name' => '6484-dk black', 'uom' => 'Mtr', 'stock_qty' => '100'),
            43 => array('hr_unit_id' => '2', 'mr_buyer_id' => '49', 'mr_style_no' => 'D20147-D190-C744', 'item' => 'Fabric', 'art_name' => '23Q3', 'clr_name' => 'C744-dark olive', 'uom' => 'Mtr', 'stock_qty' => '100'),
            44 => array('hr_unit_id' => '2', 'mr_buyer_id' => '49', 'mr_style_no' => 'D20147-D190-G106', 'item' => 'Fabric', 'art_name' => '23Q3', 'clr_name' => 'G106-elephant skin', 'uom' => 'Mtr', 'stock_qty' => '100'),
            45 => array('hr_unit_id' => '2', 'mr_buyer_id' => '49', 'mr_style_no' => 'D22556-D384-6484', 'item' => 'Fabric', 'art_name' => '23Q3', 'clr_name' => '6484-dk black', 'uom' => 'Mtr', 'stock_qty' => '100'),
            46 => array('hr_unit_id' => '2', 'mr_buyer_id' => '49', 'mr_style_no' => 'D22556-D384-996', 'item' => 'Fabric', 'art_name' => '23Q3', 'clr_name' => '996-graphite', 'uom' => 'Mtr', 'stock_qty' => '100'),
            47 => array('hr_unit_id' => '2', 'mr_buyer_id' => '49', 'mr_style_no' => 'D22889-C900-C531', 'item' => 'Fabric', 'art_name' => '23Q3', 'clr_name' => 'C531-westpoint khaki', 'uom' => 'Mtr', 'stock_qty' => '100'),
            48 => array('hr_unit_id' => '2', 'mr_buyer_id' => '49', 'mr_style_no' => 'D22889-D190-C744', 'item' => 'Fabric', 'art_name' => '23Q3', 'clr_name' => 'C744-dark olive', 'uom' => 'Mtr', 'stock_qty' => '100'),
            49 => array('hr_unit_id' => '2', 'mr_buyer_id' => '49', 'mr_style_no' => 'D22889-D386-G144', 'item' => 'Fabric', 'art_name' => '23Q3', 'clr_name' => 'G144-dk black blurry camo', 'uom' => 'Mtr', 'stock_qty' => '100'),
            50 => array('hr_unit_id' => '2', 'mr_buyer_id' => '49', 'mr_style_no' => 'D23571-C973-6484', 'item' => 'Fabric', 'art_name' => '23Q3', 'clr_name' => '6484-dk black', 'uom' => 'Mtr', 'stock_qty' => '100'),
            51 => array('hr_unit_id' => '2', 'mr_buyer_id' => '49', 'mr_style_no' => 'D23575-D387-6484', 'item' => 'Fabric', 'art_name' => '23Q3', 'clr_name' => '6484-dk black', 'uom' => 'Mtr', 'stock_qty' => '100'),
            52 => array('hr_unit_id' => '2', 'mr_buyer_id' => '49', 'mr_style_no' => 'D23575-D387-868', 'item' => 'Fabric', 'art_name' => '23Q3', 'clr_name' => '868-rank blue', 'uom' => 'Mtr', 'stock_qty' => '100'),
            53 => array('hr_unit_id' => '2', 'mr_buyer_id' => '49', 'mr_style_no' => 'D23634-C900-C531', 'item' => 'Fabric', 'art_name' => '23Q3', 'clr_name' => 'C531-westpoint khaki', 'uom' => 'Mtr', 'stock_qty' => '100'),
            54 => array('hr_unit_id' => '2', 'mr_buyer_id' => '49', 'mr_style_no' => 'D23634-C900-C744', 'item' => 'Fabric', 'art_name' => '23Q3', 'clr_name' => 'C744-dark olive', 'uom' => 'Mtr', 'stock_qty' => '100'),
            55 => array('hr_unit_id' => '2', 'mr_buyer_id' => '49', 'mr_style_no' => 'D23677-C962-6484', 'item' => 'Fabric', 'art_name' => '23Q3', 'clr_name' => '6484-dk black', 'uom' => 'Mtr', 'stock_qty' => '100'),
            56 => array('hr_unit_id' => '2', 'mr_buyer_id' => '49', 'mr_style_no' => 'D23677-D296-5781', 'item' => 'Fabric', 'art_name' => '23Q3', 'clr_name' => '5781-axis', 'uom' => 'Mtr', 'stock_qty' => '100'),
            57 => array('hr_unit_id' => '2', 'mr_buyer_id' => '49', 'mr_style_no' => 'D23677-C962-2199', 'item' => 'Fabric', 'art_name' => '23Q3', 'clr_name' => '2199-shamrock', 'uom' => 'Mtr', 'stock_qty' => '100'),
            58 => array('hr_unit_id' => '2', 'mr_buyer_id' => '49', 'mr_style_no' => 'D23677-C962-G144', 'item' => 'Fabric', 'art_name' => '23Q3', 'clr_name' => 'G144-dk black blurry camo', 'uom' => 'Mtr', 'stock_qty' => '100'),
            59 => array('hr_unit_id' => '2', 'mr_buyer_id' => '49', 'mr_style_no' => 'D23677-D296-6484', 'item' => 'Fabric', 'art_name' => '23Q3', 'clr_name' => '6484-dk black', 'uom' => 'Mtr', 'stock_qty' => '100'),
            60 => array('hr_unit_id' => '2', 'mr_buyer_id' => '47', 'mr_style_no' => 'NN Kameko Cargo Jeans Beige', 'item' => 'Fabric', 'art_name' => '53259GR2', 'clr_name' => 'ECRU', 'uom' => 'Yds', 'stock_qty' => '100'),
            61 => array('hr_unit_id' => '2', 'mr_buyer_id' => '47', 'mr_style_no' => 'Bermuda Straight HW Marley', 'item' => 'Fabric', 'art_name' => 'SC-2625PCW', 'clr_name' => 'INDIGO DARK', 'uom' => 'Yds', 'stock_qty' => '100'),
            62 => array('hr_unit_id' => '2', 'mr_buyer_id' => '47', 'mr_style_no' => 'MOM DUNGAREE', 'item' => 'Fabric', 'art_name' => 'SC-1981-A-PCW', 'clr_name' => 'INDIGO DARK', 'uom' => 'Yds', 'stock_qty' => '100'),
            63 => array('hr_unit_id' => '2', 'mr_buyer_id' => '135', 'mr_style_no' => 'JAGO UNIFORM', 'item' => 'Fabric', 'art_name' => '100% POLYESTER', 'clr_name' => 'NAVY', 'uom' => 'Yds', 'stock_qty' => '100'),
            64 => array('hr_unit_id' => '2', 'mr_buyer_id' => '135', 'mr_style_no' => 'JAGO UNIFORM', 'item' => 'Fabric', 'art_name' => '65% Poly 35% Cotton TC', 'clr_name' => 'WHITE', 'uom' => 'Yds', 'stock_qty' => '100'),
            65 => array('hr_unit_id' => '2', 'mr_buyer_id' => '135', 'mr_style_no' => 'JAGO UNIFORM', 'item' => 'Fabric', 'art_name' => 'TR WASH FABRIC', 'clr_name' => 'NAVY', 'uom' => 'Yds', 'stock_qty' => '100'),
            66 => array('hr_unit_id' => '2', 'mr_buyer_id' => '135', 'mr_style_no' => 'JAGO UNIFORM', 'item' => 'Fabric', 'art_name' => 'TR WASH FABRIC', 'clr_name' => 'NAVY', 'uom' => 'Yds', 'stock_qty' => '100'),
            67 => array('hr_unit_id' => '2', 'mr_buyer_id' => '44', 'mr_style_no' => '304133/304134/33100/331002/331684/345608', 'item' => 'Fabric', 'art_name' => '100% COTTON', 'clr_name' => 'DTM BLUE MAGIC CHAMBRO', 'uom' => 'Yds', 'stock_qty' => '100'),
            68 => array('hr_unit_id' => '2', 'mr_buyer_id' => '44', 'mr_style_no' => '307391&347335', 'item' => 'Fabric', 'art_name' => 'NZ-5831-0425', 'clr_name' => 'LIGHT INDIGO', 'uom' => 'Yds', 'stock_qty' => '100'),
            69 => array('hr_unit_id' => '2', 'mr_buyer_id' => '44', 'mr_style_no' => '315936/327015/327537', 'item' => 'Fabric', 'art_name' => 'PDL-VSD4887BFR', 'clr_name' => 'WHITE', 'uom' => 'Yds', 'stock_qty' => '100'),
            70 => array('hr_unit_id' => '2', 'mr_buyer_id' => '44', 'mr_style_no' => '339763/339767/340932', 'item' => 'Fabric', 'art_name' => 'PLD-SRD-3855-5PCW', 'clr_name' => 'BOTTOMING', 'uom' => 'YDS', 'stock_qty' => '100'),
            71 => array('hr_unit_id' => '2', 'mr_buyer_id' => '44', 'mr_style_no' => '340925/340923', 'item' => 'Fabric', 'art_name' => '6705JI', 'clr_name' => 'Blue', 'uom' => 'YDS', 'stock_qty' => '100'),
            72 => array('hr_unit_id' => '2', 'mr_buyer_id' => '44', 'mr_style_no' => '345890/302282', 'item' => 'Fabric', 'art_name' => 'F705JI', 'clr_name' => 'BLUE', 'uom' => 'YDS', 'stock_qty' => '100'),
            73 => array('hr_unit_id' => '2', 'mr_buyer_id' => '44', 'mr_style_no' => '335688', 'item' => 'Fabric', 'art_name' => '(FA222SJB1076_A)', 'clr_name' => 'RED BUFFALO PLD', 'uom' => 'YDS', 'stock_qty' => '100'),
            74 => array('hr_unit_id' => '2', 'mr_buyer_id' => '44', 'mr_style_no' => '339195', 'item' => 'Fabric', 'art_name' => 'LP1039B', 'clr_name' => 'Indigo', 'uom' => 'YDS', 'stock_qty' => '100'),
            75 => array('hr_unit_id' => '2', 'mr_buyer_id' => '44', 'mr_style_no' => '303293/303287', 'item' => 'Fabric', 'art_name' => 'LP1039B', 'clr_name' => 'Indigo', 'uom' => 'YDS', 'stock_qty' => '100'),
            76 => array('hr_unit_id' => '2', 'mr_buyer_id' => '44', 'mr_style_no' => '340779', 'item' => 'Fabric', 'art_name' => 'CF814', 'clr_name' => 'PONY BROWN', 'uom' => 'Yds', 'stock_qty' => '100'),
            77 => array('hr_unit_id' => '2', 'mr_buyer_id' => '44', 'mr_style_no' => '341606', 'item' => 'Fabric', 'art_name' => 'CF814', 'clr_name' => 'TENNESSEE SAGE', 'uom' => 'Yds', 'stock_qty' => '100'),
            78 => array('hr_unit_id' => '2', 'mr_buyer_id' => '44', 'mr_style_no' => '342657', 'item' => 'Fabric', 'art_name' => 'LQ-T1761', 'clr_name' => 'WHITE', 'uom' => 'Yds', 'stock_qty' => '100'),
            79 => array('hr_unit_id' => '2', 'mr_buyer_id' => '44', 'mr_style_no' => '342947', 'item' => 'Fabric', 'art_name' => 'CB458', 'clr_name' => 'MUKTI PALM BEACH', 'uom' => 'Yds', 'stock_qty' => '100'),
            80 => array('hr_unit_id' => '2', 'mr_buyer_id' => '44', 'mr_style_no' => '345215', 'item' => 'Fabric', 'art_name' => 'RC-289', 'clr_name' => 'INDIGO DARK', 'uom' => 'Yds', 'stock_qty' => '100'),
            81 => array('hr_unit_id' => '2', 'mr_buyer_id' => '44', 'mr_style_no' => '346817', 'item' => 'Fabric', 'art_name' => 'LP1039P', 'clr_name' => 'Black', 'uom' => 'YDS', 'stock_qty' => '100'),
            82 => array('hr_unit_id' => '2', 'mr_buyer_id' => '44', 'mr_style_no' => '325852', 'item' => 'Fabric', 'art_name' => 'LQ-T2048', 'clr_name' => 'HUTTOM BROWN', 'uom' => 'YDS', 'stock_qty' => '100'),
            83 => array('hr_unit_id' => '2', 'mr_buyer_id' => '44', 'mr_style_no' => '325852', 'item' => 'Fabric', 'art_name' => 'LQ-T2048', 'clr_name' => 'POTOMAC BLUE', 'uom' => 'YDS', 'stock_qty' => '100'),
            84 => array('hr_unit_id' => '2', 'mr_buyer_id' => '44', 'mr_style_no' => '325852', 'item' => 'Fabric', 'art_name' => 'LQ-T2048', 'clr_name' => 'PALE KHAKI', 'uom' => 'YDS', 'stock_qty' => '100'),
            85 => array('hr_unit_id' => '2', 'mr_buyer_id' => '44', 'mr_style_no' => '334479', 'item' => 'Fabric', 'art_name' => 'LQ-T2048', 'clr_name' => 'BLACK', 'uom' => 'YDS', 'stock_qty' => '100'),
            86 => array('hr_unit_id' => '2', 'mr_buyer_id' => '44', 'mr_style_no' => '334479', 'item' => 'Fabric', 'art_name' => 'LQ-T2048', 'clr_name' => 'PALE KHAKI', 'uom' => 'YDS', 'stock_qty' => '100'),
            87 => array('hr_unit_id' => '2', 'mr_buyer_id' => '44', 'mr_style_no' => '334479', 'item' => 'Fabric', 'art_name' => 'LQ-T2048', 'clr_name' => 'SIGNATURE NAVY', 'uom' => 'YDS', 'stock_qty' => '100'),
            88 => array('hr_unit_id' => '2', 'mr_buyer_id' => '44', 'mr_style_no' => '334479', 'item' => 'Fabric', 'art_name' => 'LQ-T2048', 'clr_name' => 'CHINA BLUE', 'uom' => 'YDS', 'stock_qty' => '100'),
            89 => array('hr_unit_id' => '2', 'mr_buyer_id' => '44', 'mr_style_no' => '334479', 'item' => 'Fabric', 'art_name' => 'LQ-T2048', 'clr_name' => 'DARK OLIVE', 'uom' => 'YDS', 'stock_qty' => '100'),
            90 => array('hr_unit_id' => '2', 'mr_buyer_id' => '44', 'mr_style_no' => '334479', 'item' => 'Fabric', 'art_name' => 'LQ-T2048', 'clr_name' => 'BLACK', 'uom' => 'YDS', 'stock_qty' => '100'),
            91 => array('hr_unit_id' => '2', 'mr_buyer_id' => '44', 'mr_style_no' => '334479', 'item' => 'Fabric', 'art_name' => 'LQ-T2048', 'clr_name' => 'EXECUTIVE GREY', 'uom' => 'YDS', 'stock_qty' => '100'),
            92 => array('hr_unit_id' => '2', 'mr_buyer_id' => '44', 'mr_style_no' => '334479', 'item' => 'Fabric', 'art_name' => 'LQ-T2048', 'clr_name' => 'SIGNATURE NAVY', 'uom' => 'YDS', 'stock_qty' => '100'),
            93 => array('hr_unit_id' => '2', 'mr_buyer_id' => '44', 'mr_style_no' => '334479', 'item' => 'Fabric', 'art_name' => 'LQ-T2048', 'clr_name' => 'EXECUTIVE GREY', 'uom' => 'YDS', 'stock_qty' => '100'),
            94 => array('hr_unit_id' => '2', 'mr_buyer_id' => '44', 'mr_style_no' => '334479', 'item' => 'Fabric', 'art_name' => 'LQ-T2048', 'clr_name' => 'EXECUTIVE GREY', 'uom' => 'YDS', 'stock_qty' => '100'),
            95 => array('hr_unit_id' => '2', 'mr_buyer_id' => '44', 'mr_style_no' => '334479', 'item' => 'Fabric', 'art_name' => 'LQ-T2048', 'clr_name' => 'DUFFEL GREEN', 'uom' => 'YDS', 'stock_qty' => '100'),
            96 => array('hr_unit_id' => '2', 'mr_buyer_id' => '44', 'mr_style_no' => '334479', 'item' => 'Fabric', 'art_name' => 'LQ-T2048', 'clr_name' => 'TAFFY BROWN', 'uom' => 'YDS', 'stock_qty' => '100'),
            97 => array('hr_unit_id' => '2', 'mr_buyer_id' => '44', 'mr_style_no' => '346552', 'item' => 'Fabric', 'art_name' => 'LP1039B', 'clr_name' => 'Indigo', 'uom' => 'YDS', 'stock_qty' => '100'),
            98 => array('hr_unit_id' => '2', 'mr_buyer_id' => '44', 'mr_style_no' => '346552', 'item' => 'Fabric', 'art_name' => 'LQ-T2048', 'clr_name' => 'EXECUTIVE GREY', 'uom' => 'YDS', 'stock_qty' => '100'),
            99 => array('hr_unit_id' => '2', 'mr_buyer_id' => '44', 'mr_style_no' => '346552', 'item' => 'Fabric', 'art_name' => 'LQ-T2048', 'clr_name' => 'CHINA BLUE', 'uom' => 'YDS', 'stock_qty' => '100'),
            100 => array('hr_unit_id' => '2', 'mr_buyer_id' => '44', 'mr_style_no' => '346552', 'item' => 'Fabric', 'art_name' => 'LQ-T2048', 'clr_name' => 'DUFFEL GREEN', 'uom' => 'YDS', 'stock_qty' => '100'),
            101 => array('hr_unit_id' => '2', 'mr_buyer_id' => '44', 'mr_style_no' => '346552', 'item' => 'Fabric', 'art_name' => 'LQ-T2048', 'clr_name' => 'TAFFY BROWN', 'uom' => 'YDS', 'stock_qty' => '100'),
            102 => array('hr_unit_id' => '2', 'mr_buyer_id' => '44', 'mr_style_no' => '346552', 'item' => 'Fabric', 'art_name' => 'LQ-T2048', 'clr_name' => 'HUTTOM BROWN', 'uom' => 'YDS', 'stock_qty' => '100'),
            103 => array('hr_unit_id' => '2', 'mr_buyer_id' => '44', 'mr_style_no' => '346552', 'item' => 'Fabric', 'art_name' => 'LQ-T2048', 'clr_name' => 'POTOMAC BLUE', 'uom' => 'YDS', 'stock_qty' => '100'),
            104 => array('hr_unit_id' => '2', 'mr_buyer_id' => '44', 'mr_style_no' => '346552', 'item' => 'Fabric', 'art_name' => 'LQ-T2048', 'clr_name' => 'PALE KHAKI', 'uom' => 'YDS', 'stock_qty' => '100'),
            105 => array('hr_unit_id' => '2', 'mr_buyer_id' => '44', 'mr_style_no' => '345908', 'item' => 'Fabric', 'art_name' => 'LP1039B', 'clr_name' => 'NAVY DOBBY SS 25881', 'uom' => 'YDS', 'stock_qty' => '100'),
            106 => array('hr_unit_id' => '2', 'mr_buyer_id' => '44', 'mr_style_no' => '335689', 'item' => 'Fabric', 'art_name' => '100% COTTON', 'clr_name' => 'CHAR HTR BROS B65', 'uom' => 'YDS', 'stock_qty' => '100'),
            107 => array('hr_unit_id' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => '56790', 'item' => 'Fabric', 'art_name' => 'LQ-T1971', 'clr_name' => 'SMOKEY HAZELNUT (DOCKERS)', 'uom' => 'Yds', 'stock_qty' => '100'),
            108 => array('hr_unit_id' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => '56790', 'item' => 'Fabric', 'art_name' => 'LQ-T1971', 'clr_name' => 'PEMBROKE', 'uom' => 'Yds', 'stock_qty' => '100'),
            109 => array('hr_unit_id' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => '56790', 'item' => 'Fabric', 'art_name' => 'LQ-T1971', 'clr_name' => 'NEW BRITISH  KHAKI', 'uom' => 'Yds', 'stock_qty' => '100'),
            110 => array('hr_unit_id' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => '56790', 'item' => 'Fabric', 'art_name' => 'LQ-T1971', 'clr_name' => 'Magical Forest', 'uom' => 'Yds', 'stock_qty' => '100'),
            111 => array('hr_unit_id' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => '56790', 'item' => 'Fabric', 'art_name' => 'LQ-T1971', 'clr_name' => 'LEATHER', 'uom' => 'Yds', 'stock_qty' => '100'),
            112 => array('hr_unit_id' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => '56790', 'item' => 'Fabric', 'art_name' => 'LQ-T1971', 'clr_name' => 'BURMA GREY', 'uom' => 'Yds', 'stock_qty' => '100'),
            113 => array('hr_unit_id' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => '56790', 'item' => 'Fabric', 'art_name' => 'LQ-T1971', 'clr_name' => 'BLACK', 'uom' => 'Yds', 'stock_qty' => '100'),
            114 => array('hr_unit_id' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => '56790', 'item' => 'Fabric', 'art_name' => 'LQ-T1971', 'clr_name' => 'STEELHEAD', 'uom' => 'Yds', 'stock_qty' => '100'),
            115 => array('hr_unit_id' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => '56790', 'item' => 'Fabric', 'art_name' => 'LQ-T1971', 'clr_name' => 'DOCKERS KHAKI', 'uom' => 'Yds', 'stock_qty' => '100'),
            116 => array('hr_unit_id' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => '56790', 'item' => 'Fabric', 'art_name' => 'LQ-T1971', 'clr_name' => 'DOCKERS NAVY', 'uom' => 'Yds', 'stock_qty' => '100'),
            117 => array('hr_unit_id' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => '85226-0066', 'item' => 'Fabric', 'art_name' => 'LQ-T646-304', 'clr_name' => 'STEEL GREY', 'uom' => 'YDS', 'stock_qty' => '100'),
            118 => array('hr_unit_id' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => '85226-0167', 'item' => 'Fabric', 'art_name' => 'LQ-T646--304', 'clr_name' => 'METEORITE-REPREVE', 'uom' => 'YDS', 'stock_qty' => '100'),
            119 => array('hr_unit_id' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => '00514-1779', 'item' => 'Fabric', 'art_name' => 'LQ-T2353-204', 'clr_name' => 'BRITISH KHAKI X', 'uom' => 'YDS', 'stock_qty' => '100'),
            120 => array('hr_unit_id' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => '00514-1780', 'item' => 'Fabric', 'art_name' => 'LQ-T2353-204', 'clr_name' => 'INDIA INK SHADY CCU G', 'uom' => 'YDS', 'stock_qty' => '100'),
            121 => array('hr_unit_id' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => '00514-1781', 'item' => 'Fabric', 'art_name' => 'LQ-T2353-204', 'clr_name' => 'LODEN GREEN SHADY CCU G', 'uom' => 'YDS', 'stock_qty' => '100'),
            122 => array('hr_unit_id' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => '00514-1782', 'item' => 'Fabric', 'art_name' => 'LQ-T2353-204', 'clr_name' => 'MERLOT CCU G', 'uom' => 'YDS', 'stock_qty' => '100'),
            123 => array('hr_unit_id' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => '00514-1783', 'item' => 'Fabric', 'art_name' => 'LQ-T2353-204', 'clr_name' => 'PUMICE STONE', 'uom' => 'YDS', 'stock_qty' => '100'),
            124 => array('hr_unit_id' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => '00514-1784', 'item' => 'Fabric', 'art_name' => 'LQ-T2353-204', 'clr_name' => 'SHARKSKIN', 'uom' => 'YDS', 'stock_qty' => '100'),
            125 => array('hr_unit_id' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => '00514-0407', 'item' => 'Fabric', 'art_name' => 'SLG-6041PG', 'clr_name' => 'TRUE CHINO', 'uom' => 'YDS', 'stock_qty' => '100'),
            126 => array('hr_unit_id' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => '00514-0531', 'item' => 'Fabric', 'art_name' => 'SLG-6041PG', 'clr_name' => 'CAREWAY', 'uom' => 'YDS', 'stock_qty' => '100'),
            127 => array('hr_unit_id' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => '04511-5455', 'item' => 'Fabric', 'art_name' => 'LQ-T2048-304', 'clr_name' => 'DARK OLIVE', 'uom' => 'YDS', 'stock_qty' => '100'),
            128 => array('hr_unit_id' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => 'Will be use  for MBM Style', 'item' => 'Fabric', 'art_name' => 'LQ-T2295-304', 'clr_name' => 'NIGHT WATCH BLUE', 'uom' => 'YDS', 'stock_qty' => '100'),
            129 => array('hr_unit_id' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => '08513-0947', 'item' => 'Fabric', 'art_name' => 'NA-2301427', 'clr_name' => 'GRAPHITE', 'uom' => 'YDS', 'stock_qty' => '100'),
            130 => array('hr_unit_id' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => '18181-0720', 'item' => 'Fabric', 'art_name' => 'LQ-T2048-304', 'clr_name' => 'NAVAL ACADEMY', 'uom' => 'YDS', 'stock_qty' => '100'),
            131 => array('hr_unit_id' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => '18181-0529', 'item' => 'Fabric', 'art_name' => 'LQ-T2295-304', 'clr_name' => 'MINARAL BLACK', 'uom' => 'YDS', 'stock_qty' => '100'),
            132 => array('hr_unit_id' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => '18181-0800', 'item' => 'Fabric', 'art_name' => '98%COTTON/2%ELASTANE STRETCH', 'clr_name' => 'DECADENT CHOCOLATE', 'uom' => 'YDS', 'stock_qty' => '100'),
            133 => array('hr_unit_id' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => '18181-0532', 'item' => 'Fabric', 'art_name' => 'LQ-T2295-304', 'clr_name' => 'TRUE CHINO', 'uom' => 'YDS', 'stock_qty' => '100'),
            134 => array('hr_unit_id' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => '18181-0798', 'item' => 'Fabric', 'art_name' => 'LQ-T2295-304', 'clr_name' => 'DARK OLIVE', 'uom' => 'YDS', 'stock_qty' => '100'),
            135 => array('hr_unit_id' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => '29507-0639', 'item' => 'Fabric', 'art_name' => 'LQ-T2295-304', 'clr_name' => 'HARVEST GOLD', 'uom' => 'YDS', 'stock_qty' => '100'),
            136 => array('hr_unit_id' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => '35412-0808', 'item' => 'Fabric', 'art_name' => 'FABRIC', 'clr_name' => 'ESTATE BLUE', 'uom' => 'YDS', 'stock_qty' => '100'),
            137 => array('hr_unit_id' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => '35412-0803', 'item' => 'Fabric', 'art_name' => 'FABRIC', 'clr_name' => 'MINARAL BLACK', 'uom' => 'YDS', 'stock_qty' => '100'),
            138 => array('hr_unit_id' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => '35412-0824', 'item' => 'Fabric', 'art_name' => 'SLG-6029PG', 'clr_name' => 'TRADITIONAL CAMO OLIVE', 'uom' => 'YDS', 'stock_qty' => '100'),
            139 => array('hr_unit_id' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => '35412-0284', 'item' => 'Fabric', 'art_name' => 'SLG-6008PG', 'clr_name' => 'FOREST FOG', 'uom' => 'YDS', 'stock_qty' => '100'),
            140 => array('hr_unit_id' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => '39441-0001', 'item' => 'Fabric', 'art_name' => 'LQ-T2295-304', 'clr_name' => 'PIRATE BLACK', 'uom' => 'YDS', 'stock_qty' => '100'),
            141 => array('hr_unit_id' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => '58988-0048', 'item' => 'Fabric', 'art_name' => 'SA-3546', 'clr_name' => 'INDIGO', 'uom' => 'Yds', 'stock_qty' => '100'),
            142 => array('hr_unit_id' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => '39760-0031', 'item' => 'Fabric', 'art_name' => 'SA-3553', 'clr_name' => 'INDIGO', 'uom' => 'Yds', 'stock_qty' => '100'),
            143 => array('hr_unit_id' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => '94175-0173', 'item' => 'Fabric', 'art_name' => 'SA-3549', 'clr_name' => 'INDIGO', 'uom' => 'Yds', 'stock_qty' => '100'),
            144 => array('hr_unit_id' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => '39760-0041', 'item' => 'Fabric', 'art_name' => 'SA-3550', 'clr_name' => 'INDIGO', 'uom' => 'Yds', 'stock_qty' => '100'),
            145 => array('hr_unit_id' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => '39760-0039', 'item' => 'Fabric', 'art_name' => 'SA-3550', 'clr_name' => 'INDIGO', 'uom' => 'Yds', 'stock_qty' => '100'),
            146 => array('hr_unit_id' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => '39760-0042', 'item' => 'Fabric', 'art_name' => 'SA-3550', 'clr_name' => 'INDIGO', 'uom' => 'Yds', 'stock_qty' => '100'),
            147 => array('hr_unit_id' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => 'A6164-0000', 'item' => 'Fabric', 'art_name' => 'SA-3550', 'clr_name' => 'INDIGO', 'uom' => 'Yds', 'stock_qty' => '100'),
            148 => array('hr_unit_id' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => 'A6164-0001', 'item' => 'Fabric', 'art_name' => 'SA-3550', 'clr_name' => 'INDIGO', 'uom' => 'YDS', 'stock_qty' => '100'),
            149 => array('hr_unit_id' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => '58828-0006', 'item' => 'Fabric', 'art_name' => '98% COTTON 2% STRETCH', 'clr_name' => 'BALCK CANVAS', 'uom' => 'YDS', 'stock_qty' => '100'),
            150 => array('hr_unit_id' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => '58828-0005', 'item' => 'Fabric', 'art_name' => 'CS-0061-F', 'clr_name' => 'Nightwatch Blue Canvas Ww', 'uom' => 'YDS', 'stock_qty' => '100'),
            151 => array('hr_unit_id' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => '59178-0128', 'item' => 'Fabric', 'art_name' => '# 2680', 'clr_name' => 'Indigo', 'uom' => 'Yds', 'stock_qty' => '100'),
            152 => array('hr_unit_id' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => '72334-0223/67792/07158', 'item' => 'Fabric', 'art_name' => 'FA114661', 'clr_name' => 'BLACK STONE', 'uom' => 'Yds', 'stock_qty' => '100'),
            153 => array('hr_unit_id' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => '74321-0048/0049', 'item' => 'Fabric', 'art_name' => 'NB-00426-FF', 'clr_name' => 'OCEAN  FRONT', 'uom' => 'Yds', 'stock_qty' => '100'),
            154 => array('hr_unit_id' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => '74321-0001', 'item' => 'Fabric', 'art_name' => 'SLG-8105PG', 'clr_name' => 'LSS BRITISH KHAKI', 'uom' => 'YDS', 'stock_qty' => '100'),
            155 => array('hr_unit_id' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => '74321-0023', 'item' => 'Fabric', 'art_name' => 'SLG8105PG', 'clr_name' => 'LSS RAVEN', 'uom' => 'Yds', 'stock_qty' => '100'),
            156 => array('hr_unit_id' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => 'A1136-0003', 'item' => 'Fabric', 'art_name' => 'AMX-52225-C', 'clr_name' => 'AMPERE WW/SHALLOW STONE WW', 'uom' => 'YDS', 'stock_qty' => '100'),
            157 => array('hr_unit_id' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => 'A1136-0007', 'item' => 'Fabric', 'art_name' => 'AMX-52225-C', 'clr_name' => 'AMPERE WW/SHALLOW STONE WW', 'uom' => 'YDS', 'stock_qty' => '100'),
            158 => array('hr_unit_id' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => 'A5756-0003', 'item' => 'Fabric', 'art_name' => 'AMX-52225-C', 'clr_name' => 'AMPERE WW/SHALLOW STONE WW', 'uom' => 'YDS', 'stock_qty' => '100'),
            159 => array('hr_unit_id' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => '58830-0006', 'item' => 'Fabric', 'art_name' => 'AMX-50266-A', 'clr_name' => 'MEDIUM STONEWASH WW', 'uom' => 'YDS', 'stock_qty' => '100'),
            160 => array('hr_unit_id' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => 'A5676-0001', 'item' => 'Fabric', 'art_name' => 'QA649L5-29', 'clr_name' => 'DEEP BLUE L5', 'uom' => 'YDS', 'stock_qty' => '100'),
            161 => array('hr_unit_id' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => '85745-0080+81+82', 'item' => 'Fabric', 'art_name' => '52370', 'clr_name' => 'ECRO', 'uom' => 'Yds', 'stock_qty' => '100'),
            162 => array('hr_unit_id' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => '47821-0001', 'item' => 'Fabric', 'art_name' => 'T4074', 'clr_name' => 'PRIME BLUE', 'uom' => 'Yds', 'stock_qty' => '100'),
            163 => array('hr_unit_id' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => '59178-0128/0133/162', 'item' => 'Fabric', 'art_name' => 'T4086', 'clr_name' => 'BLUE GYPSY', 'uom' => 'Yds', 'stock_qty' => '100'),
            164 => array('hr_unit_id' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => '72334-0130', 'item' => 'Fabric', 'art_name' => 'T4216', 'clr_name' => 'MORPHO', 'uom' => 'Yds', 'stock_qty' => '100'),
            165 => array('hr_unit_id' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => 'A5666-0000', 'item' => 'Fabric', 'art_name' => 'T4450', 'clr_name' => 'ZELVE', 'uom' => 'Yds', 'stock_qty' => '100'),
            166 => array('hr_unit_id' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => 'A5666-0001', 'item' => 'Fabric', 'art_name' => 'T4441', 'clr_name' => 'VINTAGE BLACK', 'uom' => 'YDS', 'stock_qty' => '100'),
            167 => array('hr_unit_id' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => 'A3421-0020', 'item' => 'Fabric', 'art_name' => '28C03', 'clr_name' => 'Sharkskin Stonewash', 'uom' => 'YDS', 'stock_qty' => '100'),
            168 => array('hr_unit_id' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => '85226-0146/39447-0005/39441-0003', 'item' => 'Fabric', 'art_name' => 'LQ-T2295-304', 'clr_name' => 'OLIVE NIGHT', 'uom' => 'YDS', 'stock_qty' => '100'),
            169 => array('hr_unit_id' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => '85226-0052', 'item' => 'Fabric', 'art_name' => 'LQ-T2295-304', 'clr_name' => 'NAVY BAZER', 'uom' => 'YDS', 'stock_qty' => '100'),
            170 => array('hr_unit_id' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => '85226-0049/A2263-0000/39447-0001/85227-0044', 'item' => 'Fabric', 'art_name' => 'LQ-T2353-204', 'clr_name' => 'MINARAL BLACK', 'uom' => 'YDS', 'stock_qty' => '100'),
            171 => array('hr_unit_id' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => '85226-0184', 'item' => 'Fabric', 'art_name' => 'LQ-T2353-204', 'clr_name' => 'FONDUE FUDGE', 'uom' => 'YDS', 'stock_qty' => '100'),
            172 => array('hr_unit_id' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => '85745-0074', 'item' => 'Fabric', 'art_name' => '9122STF#(BCI)-0650', 'clr_name' => 'B-BLACK', 'uom' => 'YDS', 'stock_qty' => '100'),
            173 => array('hr_unit_id' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => 'A2263-0001/85226-0069/85227-0059', 'item' => 'Fabric', 'art_name' => 'LQ-T2353-204', 'clr_name' => 'TRUE CHINO', 'uom' => 'YDS', 'stock_qty' => '100'),
            174 => array('hr_unit_id' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => 'A2263-0002', 'item' => 'Fabric', 'art_name' => 'LQ-T2353-204', 'clr_name' => 'Dark Gull Gray Shady Ccu G', 'uom' => 'YDS', 'stock_qty' => '100'),
            175 => array('hr_unit_id' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => 'A2263-0003', 'item' => 'Fabric', 'art_name' => 'LQ-T2295-304', 'clr_name' => 'DEEP ALOE', 'uom' => 'YDS', 'stock_qty' => '100'),
            176 => array('hr_unit_id' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => 'A3373-0004/A3459-0001', 'item' => 'Fabric', 'art_name' => '1553CZ-PL02', 'clr_name' => 'INDIGO', 'uom' => 'Yds', 'stock_qty' => '100'),
            177 => array('hr_unit_id' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => 'A4764-0024', 'item' => 'Fabric', 'art_name' => '100% COTTON', 'clr_name' => 'ALOE', 'uom' => 'YDS', 'stock_qty' => '100'),
            178 => array('hr_unit_id' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => 'A4764-0016', 'item' => 'Fabric', 'art_name' => 'HARVEST GOLD', 'clr_name' => 'HARVEST GOLD', 'uom' => 'YDS', 'stock_qty' => '100'),
            179 => array('hr_unit_id' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => 'A4764-0015', 'item' => 'Fabric', 'art_name' => '71% COTTON, 28% CORDURA, 1% ELASTANE', 'clr_name' => 'PIRATE BLACK', 'uom' => 'YDS', 'stock_qty' => '100'),
            180 => array('hr_unit_id' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => 'A4761-0001/A4763-0000', 'item' => 'Fabric', 'art_name' => 'OLIVE NIGHT', 'clr_name' => 'OLIVE NIGHT', 'uom' => 'Yds', 'stock_qty' => '100'),
            181 => array('hr_unit_id' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => 'A4761-0006', 'item' => 'Fabric', 'art_name' => 'INDIA INK', 'clr_name' => 'INDIA INK', 'uom' => 'YDS', 'stock_qty' => '100'),
            182 => array('hr_unit_id' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => 'A4761-0000', 'item' => 'Fabric', 'art_name' => 'METEORITE', 'clr_name' => 'METEORITE', 'uom' => 'YDS', 'stock_qty' => '100'),
            183 => array('hr_unit_id' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => 'A4761-0004', 'item' => 'Fabric', 'art_name' => 'HARVEST GOLD', 'clr_name' => 'HARVEST GOLD', 'uom' => 'YDS', 'stock_qty' => '100'),
            184 => array('hr_unit_id' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => 'Use For MBM Style', 'item' => 'Fabric', 'art_name' => 'GREY OLIVE CANVAS', 'clr_name' => 'GREY OLIVE CANVAS', 'uom' => 'YDS', 'stock_qty' => '100'),
            185 => array('hr_unit_id' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => 'A5728-0000', 'item' => 'Fabric', 'art_name' => '71% COTTON, 28% CORDURA, 1% ELASTANE', 'clr_name' => 'UMBER LOT', 'uom' => 'YDS', 'stock_qty' => '100'),
            186 => array('hr_unit_id' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => 'A5728-0000', 'item' => 'Fabric', 'art_name' => '76 % COTTON 16 NYLON (CONTRAST FABRIC)', 'clr_name' => 'ANTHRACITE NIGHT', 'uom' => 'YDS', 'stock_qty' => '100'),
            187 => array('hr_unit_id' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => 'A5728-0000', 'item' => 'Fabric', 'art_name' => 'INSIDE BODY LININGB FABRIC', 'clr_name' => 'SUNDAN BROWN', 'uom' => 'YDS', 'stock_qty' => '100'),
            188 => array('hr_unit_id' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => '04511-3376', 'item' => 'Fabric', 'art_name' => '2295', 'clr_name' => 'HARVEST GOLD', 'uom' => 'YDS', 'stock_qty' => '100'),
            189 => array('hr_unit_id' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => 'SAMPLE FABRIC', 'item' => 'Fabric', 'art_name' => 'SD-4388W/22', 'clr_name' => 'ECRU', 'uom' => 'YDS', 'stock_qty' => '100'),
            190 => array('hr_unit_id' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => '85227-0047', 'item' => 'Fabric', 'art_name' => 'SHELL FABRIC', 'clr_name' => 'NAVY BLAZER', 'uom' => 'YDS', 'stock_qty' => '100'),
            191 => array('hr_unit_id' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => '85227-0059', 'item' => 'Fabric', 'art_name' => 'LQ-T2353-204', 'clr_name' => 'TRUE CHINO', 'uom' => 'YDS', 'stock_qty' => '100'),
            192 => array('hr_unit_id' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => '04511-3681', 'item' => 'Fabric', 'art_name' => 'LQ-T2048-304', 'clr_name' => 'NIGHTWATCH BLUE SORBTEK WT G', 'uom' => 'YDS', 'stock_qty' => '100'),
            193 => array('hr_unit_id' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => 'A7467-0001', 'item' => 'Fabric', 'art_name' => '100% TENCEL P/D TWILL', 'clr_name' => '18-5611 TCX DARK FOREST', 'uom' => 'YDS', 'stock_qty' => '100'),
            194 => array('hr_unit_id' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => 'A7467-0002', 'item' => 'Fabric', 'art_name' => '100% TENCEL P/D TWILL', 'clr_name' => '15-1116 TCX SAFARI', 'uom' => 'YDS', 'stock_qty' => '100'),
            195 => array('hr_unit_id' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => 'A7467-0003', 'item' => 'Fabric', 'art_name' => '100% TENCEL P/D TWILL', 'clr_name' => '12-2902 TCX MAUVE CHALK', 'uom' => 'YDS', 'stock_qty' => '100'),
            196 => array('hr_unit_id' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => 'A1042-0001', 'item' => 'Fabric', 'art_name' => '75%COTTON23%POLYESTER2%ELASTANE', 'clr_name' => 'CAMO', 'uom' => 'YDS', 'stock_qty' => '100'),
            197 => array('hr_unit_id' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => 'A4761-0005', 'item' => 'Fabric', 'art_name' => '98% CTN 2% LYCRA', 'clr_name' => 'DECADENT CHOCOLATE', 'uom' => 'YDS', 'stock_qty' => '100'),
            198 => array('hr_unit_id' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => '29599-0049', 'item' => 'Fabric', 'art_name' => 'SLG-4046 RB', 'clr_name' => 'PFD', 'uom' => 'YDS', 'stock_qty' => '100'),
            199 => array('hr_unit_id' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => '29599-0050', 'item' => 'Fabric', 'art_name' => 'SLG-4046 RB', 'clr_name' => 'PFD', 'uom' => 'YDS', 'stock_qty' => '100'),
            200 => array('hr_unit_id' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => '29599-0052', 'item' => 'Fabric', 'art_name' => 'SLG-4046 RB', 'clr_name' => 'PFD', 'uom' => 'YDS', 'stock_qty' => '100'),
            201 => array('hr_unit_id' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => '39760-0021', 'item' => 'Fabric', 'art_name' => 'SLG-8036RG', 'clr_name' => 'GOTHIK', 'uom' => 'YDS', 'stock_qty' => '100'),
            202 => array('hr_unit_id' => '2', 'mr_buyer_id' => '134', 'mr_style_no' => '0703174-PALOMAY 5 POCHES-Slim', 'item' => 'Fabric', 'art_name' => 'CD LDFK-8976-IND-110', 'clr_name' => 'INDIGO', 'uom' => 'Yds', 'stock_qty' => '100'),
            203 => array('hr_unit_id' => '2', 'mr_buyer_id' => '134', 'mr_style_no' => '0702718-CHIPIE-BLOUSE-CHARLIE', 'item' => 'Fabric', 'art_name' => 'CD-1605-5291-IND-6', 'clr_name' => 'INDIGO', 'uom' => 'Yds', 'stock_qty' => '100'),
            204 => array('hr_unit_id' => '2', 'mr_buyer_id' => '134', 'mr_style_no' => '0702712  JEAN BILLIE', 'item' => 'Fabric', 'art_name' => 'ND-4706 ICON', 'clr_name' => 'SBIT', 'uom' => 'Yds', 'stock_qty' => '100'),
            205 => array('hr_unit_id' => '2', 'mr_buyer_id' => '134', 'mr_style_no' => '0702391 P GALAXIE', 'item' => 'Fabric', 'art_name' => 'ND-4706 ICON', 'clr_name' => 'SBIT', 'uom' => 'Yds', 'stock_qty' => '100'),
            206 => array('hr_unit_id' => '2', 'mr_buyer_id' => '134', 'mr_style_no' => '0703475  C LAAM', 'item' => 'Fabric', 'art_name' => 'NZ: 1462 Indigo', 'clr_name' => 'INDIGO', 'uom' => 'Yds', 'stock_qty' => '100'),
            207 => array('hr_unit_id' => '2', 'mr_buyer_id' => '134', 'mr_style_no' => '0703572 / R LOVE', 'item' => 'Fabric', 'art_name' => 'NZ: 1462 Indigo', 'clr_name' => 'INDIGO', 'uom' => 'Yds', 'stock_qty' => '100'),
            208 => array('hr_unit_id' => '2', 'mr_buyer_id' => '134', 'mr_style_no' => '0703594-JEANLARGE', 'item' => 'Fabric', 'art_name' => 'Spring-6527-Ind-20', 'clr_name' => 'INDIGO', 'uom' => 'Yds', 'stock_qty' => '100'),
            209 => array('hr_unit_id' => '2', 'mr_buyer_id' => '134', 'mr_style_no' => '703174/704172', 'item' => 'Fabric', 'art_name' => 'CD LDFK-8976-IND-110', 'clr_name' => 'INDIGO', 'uom' => 'Yds', 'stock_qty' => '100'),
            210 => array('hr_unit_id' => '2', 'mr_buyer_id' => '134', 'mr_style_no' => '703521', 'item' => 'Fabric', 'art_name' => '97% BCI Cotton 3% Spandex.', 'clr_name' => 'K0216', 'uom' => 'Yds', 'stock_qty' => '100'),
            211 => array('hr_unit_id' => '2', 'mr_buyer_id' => '134', 'mr_style_no' => '702497/702188', 'item' => 'Fabric', 'art_name' => 'BLUE-BELL-2020-432-875', 'clr_name' => 'BLACK /BLACK', 'uom' => 'Yds', 'stock_qty' => '100'),
            212 => array('hr_unit_id' => '2', 'mr_buyer_id' => '134', 'mr_style_no' => '2021184-NORVEGE JACKDI', 'item' => 'Fabric', 'art_name' => '98%  ORGINAL COTTON 2%ELASTANE', 'clr_name' => 'NAVY', 'uom' => 'Yds', 'stock_qty' => '100'),
            213 => array('hr_unit_id' => '2', 'mr_buyer_id' => '51', 'mr_style_no' => '232DRS002-230/232TRO006-230/232TRO004-230', 'item' => 'Fabric', 'art_name' => 'PDL-REG-1001-10RC', 'clr_name' => 'BOTTOMING', 'uom' => 'Yds', 'stock_qty' => '100'),
            214 => array('hr_unit_id' => '2', 'mr_buyer_id' => '51', 'mr_style_no' => '232DRS059-227/232JEG020-227/232JEG025-227/232JEG028-227', 'item' => 'Fabric', 'art_name' => 'PDL-REG-3777-10RC', 'clr_name' => 'BOTTOMING', 'uom' => 'Yds', 'stock_qty' => '100'),
            215 => array('hr_unit_id' => '2', 'mr_buyer_id' => '51', 'mr_style_no' => '232DRS200P+232SHI204P+232SHI001-230', 'item' => 'Fabric', 'art_name' => 'NZ-7132DF', 'clr_name' => 'Faded Denim', 'uom' => 'YDS', 'stock_qty' => '100'),
            216 => array('hr_unit_id' => '2', 'mr_buyer_id' => '51', 'mr_style_no' => '232GLTVALERIE-90', 'item' => 'Fabric', 'art_name' => 'PDL-SRD-3776-10RC', 'clr_name' => 'INDIGO', 'uom' => 'YDS', 'stock_qty' => '100'),
            217 => array('hr_unit_id' => '2', 'mr_buyer_id' => '51', 'mr_style_no' => '232HJK206P-269', 'item' => 'Fabric', 'art_name' => 'YC1144', 'clr_name' => 'CRABAPPLE', 'uom' => 'YDS', 'stock_qty' => '100'),
            218 => array('hr_unit_id' => '2', 'mr_buyer_id' => '51', 'mr_style_no' => '232JEG012B-230', 'item' => 'Fabric', 'art_name' => 'YC6072', 'clr_name' => 'DARK BLUE', 'uom' => 'YDS', 'stock_qty' => '100'),
            219 => array('hr_unit_id' => '2', 'mr_buyer_id' => '51', 'mr_style_no' => '232JEG026-227', 'item' => 'Fabric', 'art_name' => '6S3224', 'clr_name' => 'BLUE BLACK/WHITE WEFT', 'uom' => 'YDS', 'stock_qty' => '100'),
            220 => array('hr_unit_id' => '2', 'mr_buyer_id' => '51', 'mr_style_no' => '232JOD010-226', 'item' => 'Fabric', 'art_name' => 'PDL-SRL-3717-10RC', 'clr_name' => 'INDIGO', 'uom' => 'YDS', 'stock_qty' => '100'),
            221 => array('hr_unit_id' => '2', 'mr_buyer_id' => '51', 'mr_style_no' => '232JOD011-226', 'item' => 'Fabric', 'art_name' => 'PDL-OSL-6845-10RC', 'clr_name' => 'INDIGO', 'uom' => 'YDS', 'stock_qty' => '100'),
            222 => array('hr_unit_id' => '2', 'mr_buyer_id' => '51', 'mr_style_no' => '232LJK002-6155', 'item' => 'Fabric', 'art_name' => '100% VIRGIN CONSTRUCTION', 'clr_name' => '', 'uom' => 'YDS', 'stock_qty' => '100'),
            223 => array('hr_unit_id' => '2', 'mr_buyer_id' => '51', 'mr_style_no' => '232LJK008-230', 'item' => 'Fabric', 'art_name' => '15-2718 TCX FUCHSIA PINK', 'clr_name' => '15-2718 TCX FUCHSIA PINK', 'uom' => 'YDS', 'stock_qty' => '100'),
            224 => array('hr_unit_id' => '2', 'mr_buyer_id' => '51', 'mr_style_no' => '232LJK008-230', 'item' => 'Fabric', 'art_name' => '19-3921 TCX NAVY ', 'clr_name' => '19-3921 TCX NAVY ', 'uom' => 'YDS', 'stock_qty' => '100'),
            225 => array('hr_unit_id' => '2', 'mr_buyer_id' => '51', 'mr_style_no' => '232LJK009-226', 'item' => 'Fabric', 'art_name' => '14-0755 TCX SULPHUR', 'clr_name' => '14-0755 TCX SULPHUR', 'uom' => 'YDS', 'stock_qty' => '100'),
            226 => array('hr_unit_id' => '2', 'mr_buyer_id' => '51', 'mr_style_no' => '232LJK009-226', 'item' => 'Fabric', 'art_name' => '19-3921 TCX NAVY ', 'clr_name' => '19-3921 TCX NAVY ', 'uom' => 'YDS', 'stock_qty' => '100'),
            227 => array('hr_unit_id' => '2', 'mr_buyer_id' => '51', 'mr_style_no' => '232LJK204P-367', 'item' => 'Fabric', 'art_name' => 'PDL-REG-1001-10RC', 'clr_name' => 'BOTTOMING', 'uom' => 'YDS', 'stock_qty' => '100'),
            228 => array('hr_unit_id' => '2', 'mr_buyer_id' => '51', 'mr_style_no' => '232LJK204P-367', 'item' => 'Fabric', 'art_name' => '100% BCI COTTON', 'clr_name' => '3VH343507-05', 'uom' => 'MTR', 'stock_qty' => '100'),
            229 => array('hr_unit_id' => '2', 'mr_buyer_id' => '51', 'mr_style_no' => '232LJKFTT154W-6172', 'item' => 'Fabric', 'art_name' => '13-1105 TCX BROWN RICE (2859)', 'clr_name' => '13-1105 TCX BROWN RICE (2859)', 'uom' => 'YDS', 'stock_qty' => '100'),
            230 => array('hr_unit_id' => '2', 'mr_buyer_id' => '51', 'mr_style_no' => '232LJKFTT154W-6172', 'item' => 'Fabric', 'art_name' => '17-1609 TCX MESA ROSE (2672)', 'clr_name' => '17-1609 TCX MESA ROSE (2672)', 'uom' => 'YDS', 'stock_qty' => '100'),
            231 => array('hr_unit_id' => '2', 'mr_buyer_id' => '51', 'mr_style_no' => '232LJKFTT154W-6172', 'item' => 'Fabric', 'art_name' => '19-0510 TCX KALAMATA (2079)', 'clr_name' => '19-0510 TCX KALAMATA (2079)', 'uom' => 'YDS', 'stock_qty' => '100'),
            232 => array('hr_unit_id' => '2', 'mr_buyer_id' => '51', 'mr_style_no' => '232LJKFTT154W-6172', 'item' => 'Fabric', 'art_name' => '19-3832 TCX NAVY BLUE (2002)', 'clr_name' => '19-3832 TCX NAVY BLUE (2002)', 'uom' => 'YDS', 'stock_qty' => '100'),
            233 => array('hr_unit_id' => '2', 'mr_buyer_id' => '51', 'mr_style_no' => '232SHI002-222', 'item' => 'Fabric', 'art_name' => '100% BCI COTTON', 'clr_name' => 'OFF WHITE', 'uom' => 'YDS', 'stock_qty' => '100'),
            234 => array('hr_unit_id' => '2', 'mr_buyer_id' => '51', 'mr_style_no' => '232SHI002-222', 'item' => 'Fabric', 'art_name' => 'SHELL FABRIC', 'clr_name' => 'PLACID BLUE', 'uom' => 'YDS', 'stock_qty' => '100'),
            235 => array('hr_unit_id' => '2', 'mr_buyer_id' => '51', 'mr_style_no' => '232SHI002-223', 'item' => 'Fabric', 'art_name' => 'SZY 2210180', 'clr_name' => 'Black/White', 'uom' => 'MTR', 'stock_qty' => '100'),
            236 => array('hr_unit_id' => '2', 'mr_buyer_id' => '51', 'mr_style_no' => '232SHI003-223', 'item' => 'Fabric', 'art_name' => '100% BCI COTTON', 'clr_name' => 'Brown check', 'uom' => 'MTR', 'stock_qty' => '100'),
            237 => array('hr_unit_id' => '2', 'mr_buyer_id' => '51', 'mr_style_no' => '232SHI004-223', 'item' => 'Fabric', 'art_name' => '100% BCI COTTON', 'clr_name' => 'BLACK IRIS', 'uom' => 'MTR', 'stock_qty' => '100'),
            238 => array('hr_unit_id' => '2', 'mr_buyer_id' => '51', 'mr_style_no' => '232SHI004-223', 'item' => 'Fabric', 'art_name' => '100% BCI COTTON', 'clr_name' => 'CORONET BLUE', 'uom' => 'MTR', 'stock_qty' => '100'),
            239 => array('hr_unit_id' => '2', 'mr_buyer_id' => '51', 'mr_style_no' => '232SHI005-B-223', 'item' => 'Fabric', 'art_name' => '100% BCI COTTON', 'clr_name' => 'BLUE', 'uom' => 'MTR', 'stock_qty' => '100'),
            240 => array('hr_unit_id' => '2', 'mr_buyer_id' => '51', 'mr_style_no' => '232SHI145-227', 'item' => 'Fabric', 'art_name' => 'C-983', 'clr_name' => 'FREIGHT CHARGE', 'uom' => 'YDS', 'stock_qty' => '100'),
            241 => array('hr_unit_id' => '2', 'mr_buyer_id' => '51', 'mr_style_no' => '232SHI207P-367/232SHI008-226', 'item' => 'Fabric', 'art_name' => 'PDL-CSL-5442-10RC', 'clr_name' => '', 'uom' => 'YDS', 'stock_qty' => '100'),
            242 => array('hr_unit_id' => '2', 'mr_buyer_id' => '51', 'mr_style_no' => '232SHISHIRTPIO-66&232SHI046RP-65', 'item' => 'Fabric', 'art_name' => 'NZ-4771-0600', 'clr_name' => '', 'uom' => 'YDS', 'stock_qty' => '100'),
            243 => array('hr_unit_id' => '2', 'mr_buyer_id' => '51', 'mr_style_no' => '232SHR001-6155/232TRO004-6155', 'item' => 'Fabric', 'art_name' => 'PDL-COS-021-10RC', 'clr_name' => 'INDIGO', 'uom' => 'YDS', 'stock_qty' => '100'),
            244 => array('hr_unit_id' => '2', 'mr_buyer_id' => '51', 'mr_style_no' => '232SHR542-6140/232TRO0507-6140/232TRO733-6142', 'item' => 'Fabric', 'art_name' => 'PDL-REG-3777-10RC', 'clr_name' => '', 'uom' => 'YDS', 'stock_qty' => '100'),
            245 => array('hr_unit_id' => '2', 'mr_buyer_id' => '51', 'mr_style_no' => '232SKR006-222/232TRO033-222', 'item' => 'Fabric', 'art_name' => '100% BCI CTN', 'clr_name' => 'VY GREEN', 'uom' => 'YDS', 'stock_qty' => '100'),
            246 => array('hr_unit_id' => '2', 'mr_buyer_id' => '51', 'mr_style_no' => '232SKR006-222/232TRO033-222', 'item' => 'Fabric', 'art_name' => '100% BCI CTN', 'clr_name' => 'BLACK BEAUTY', 'uom' => 'MTR', 'stock_qty' => '100'),
            247 => array('hr_unit_id' => '2', 'mr_buyer_id' => '51', 'mr_style_no' => '232SKR146-227/232DRS153-227', 'item' => 'Fabric', 'art_name' => '100% COTTON', 'clr_name' => '13.3207 TPG', 'uom' => 'YDS', 'stock_qty' => '100'),
            248 => array('hr_unit_id' => '2', 'mr_buyer_id' => '51', 'mr_style_no' => '232SKR146-227/232DRS153-227', 'item' => 'Fabric', 'art_name' => '100% COTTON', 'clr_name' => '17-2036 TPG', 'uom' => 'YDS', 'stock_qty' => '100'),
            249 => array('hr_unit_id' => '2', 'mr_buyer_id' => '51', 'mr_style_no' => '232SKR200SC-222/232DRS200SC-222/232TRO200SC-222/232TRO202SC-223', 'item' => 'Fabric', 'art_name' => '65% POLY 35% RAYAN', 'clr_name' => 'CAVIAR', 'uom' => 'YDS', 'stock_qty' => '100'),
            250 => array('hr_unit_id' => '2', 'mr_buyer_id' => '51', 'mr_style_no' => '232TRO002-6154', 'item' => 'Fabric', 'art_name' => 'PDL-PCS-5065-10RC', 'clr_name' => 'BLACK', 'uom' => 'YDS', 'stock_qty' => '100'),
            251 => array('hr_unit_id' => '2', 'mr_buyer_id' => '51', 'mr_style_no' => '232TRO003-6154/232TRO020-6156', 'item' => 'Fabric', 'art_name' => 'PDL-PCS-5178-10RC', 'clr_name' => '', 'uom' => 'YDS', 'stock_qty' => '100'),
            252 => array('hr_unit_id' => '2', 'mr_buyer_id' => '51', 'mr_style_no' => '232TRO007-222', 'item' => 'Fabric', 'art_name' => 'PDL-REG-1640-10RC', 'clr_name' => 'INDIGO', 'uom' => 'YDS', 'stock_qty' => '100'),
            253 => array('hr_unit_id' => '2', 'mr_buyer_id' => '51', 'mr_style_no' => '232TRO009-222', 'item' => 'Fabric', 'art_name' => 'PDL-REG-1001-10RC', 'clr_name' => 'BOTTOMING', 'uom' => 'YDS', 'stock_qty' => '100'),
            254 => array('hr_unit_id' => '2', 'mr_buyer_id' => '51', 'mr_style_no' => '232TRO008-222', 'item' => 'Fabric', 'art_name' => 'PDL-REG-1001-10RC', 'clr_name' => 'BOTTOMING', 'uom' => 'YDS', 'stock_qty' => '100'),
            255 => array('hr_unit_id' => '2', 'mr_buyer_id' => '51', 'mr_style_no' => '232TRO010-226/232TRO041-226', 'item' => 'Fabric', 'art_name' => 'PDL-REG-1001-10RC', 'clr_name' => 'BOTTOMING', 'uom' => 'Yds', 'stock_qty' => '100'),
            256 => array('hr_unit_id' => '2', 'mr_buyer_id' => '51', 'mr_style_no' => '232TRO012-6153/232TRO014-6153', 'item' => 'Fabric', 'art_name' => 'PDL-SRD-654-10RC', 'clr_name' => '', 'uom' => 'YDS', 'stock_qty' => '100'),
            257 => array('hr_unit_id' => '2', 'mr_buyer_id' => '51', 'mr_style_no' => '232TRO019-222', 'item' => 'Fabric', 'art_name' => 'PDL-REG-1640-10RC', 'clr_name' => 'INDIGO', 'uom' => 'YDS', 'stock_qty' => '100'),
            258 => array('hr_unit_id' => '2', 'mr_buyer_id' => '51', 'mr_style_no' => '232TRO019-6153', 'item' => 'Fabric', 'art_name' => 'PDL-REG-1640-10RC', 'clr_name' => 'INDIGO', 'uom' => 'YDS', 'stock_qty' => '100'),
            259 => array('hr_unit_id' => '2', 'mr_buyer_id' => '51', 'mr_style_no' => '232TRO018-6155', 'item' => 'Fabric', 'art_name' => 'PDL-COS-021-10RC', 'clr_name' => 'INDIGO', 'uom' => 'YDS', 'stock_qty' => '100'),
            260 => array('hr_unit_id' => '2', 'mr_buyer_id' => '51', 'mr_style_no' => '232TRO019-222', 'item' => 'Fabric', 'art_name' => 'PDL-REG-1001-10RC', 'clr_name' => 'BOTTOMING', 'uom' => 'YDS', 'stock_qty' => '100'),
            261 => array('hr_unit_id' => '2', 'mr_buyer_id' => '51', 'mr_style_no' => '232TRO013-222', 'item' => 'Fabric', 'art_name' => 'YC8040', 'clr_name' => 'BLUE/BLACK', 'uom' => 'YDS', 'stock_qty' => '100'),
            262 => array('hr_unit_id' => '2', 'mr_buyer_id' => '51', 'mr_style_no' => '232TRO015-222', 'item' => 'Fabric', 'art_name' => 'PDL-OVD-1870-10RC', 'clr_name' => 'ECRU+BLACK', 'uom' => 'YDS', 'stock_qty' => '100'),
            263 => array('hr_unit_id' => '2', 'mr_buyer_id' => '51', 'mr_style_no' => '232TRO014-222', 'item' => 'Fabric', 'art_name' => 'L4493', 'clr_name' => 'DEEP INDIGO', 'uom' => 'YDS', 'stock_qty' => '100'),
            264 => array('hr_unit_id' => '2', 'mr_buyer_id' => '51', 'mr_style_no' => '232TRO01-6091', 'item' => 'Fabric', 'art_name' => '98% cotton 2% SPANDEX', 'clr_name' => 'BISCUIT', 'uom' => 'YDS', 'stock_qty' => '100'),
            265 => array('hr_unit_id' => '2', 'mr_buyer_id' => '51', 'mr_style_no' => '232TRO01-6091', 'item' => 'Fabric', 'art_name' => '98% cotton 2% SPANDEX', 'clr_name' => 'ANGORA', 'uom' => 'YDS', 'stock_qty' => '100'),
            266 => array('hr_unit_id' => '2', 'mr_buyer_id' => '51', 'mr_style_no' => '232TRO01-6091', 'item' => 'Fabric', 'art_name' => '98% cotton 2% SPANDEX', 'clr_name' => 'SHAVED CHOCOLATE', 'uom' => 'YDS', 'stock_qty' => '100'),
            267 => array('hr_unit_id' => '2', 'mr_buyer_id' => '51', 'mr_style_no' => '232TRO016P-223', 'item' => 'Fabric', 'art_name' => '98% BCI COTTON 2% SPAN', 'clr_name' => 'VULCAN', 'uom' => 'YDS', 'stock_qty' => '100'),
            268 => array('hr_unit_id' => '2', 'mr_buyer_id' => '51', 'mr_style_no' => '232TRO016P-223', 'item' => 'Fabric', 'art_name' => '98% BCI COTTON 2% SPAN', 'clr_name' => 'OTTER', 'uom' => 'YDS', 'stock_qty' => '100'),
            269 => array('hr_unit_id' => '2', 'mr_buyer_id' => '51', 'mr_style_no' => '232TRO020-226', 'item' => 'Fabric', 'art_name' => '30% CTN 60% TENCEL2% SPAN', 'clr_name' => 'CAVALRY TWILL', 'uom' => 'YDS', 'stock_qty' => '100'),
            270 => array('hr_unit_id' => '2', 'mr_buyer_id' => '51', 'mr_style_no' => '232TRO020-6153', 'item' => 'Fabric', 'art_name' => '98% BCI COTTON 2% ELAS', 'clr_name' => 'RDF', 'uom' => 'YDS', 'stock_qty' => '100'),
            271 => array('hr_unit_id' => '2', 'mr_buyer_id' => '51', 'mr_style_no' => '232TRO020P-223', 'item' => 'Fabric', 'art_name' => '98% BCI COTTON 2%SPAN', 'clr_name' => 'CANADA GINGER', 'uom' => 'YDS', 'stock_qty' => '100'),
            272 => array('hr_unit_id' => '2', 'mr_buyer_id' => '51', 'mr_style_no' => '232TRO020P-223', 'item' => 'Fabric', 'art_name' => '98% BCI COTTON 2%SPAN', 'clr_name' => 'DARK NAVY', 'uom' => 'YDS', 'stock_qty' => '100'),
            273 => array('hr_unit_id' => '2', 'mr_buyer_id' => '51', 'mr_style_no' => '232TRO022-222/232TRO023-222', 'item' => 'Fabric', 'art_name' => 'PDL-REG-1001-10RC', 'clr_name' => 'BOTTOMING', 'uom' => 'YDS', 'stock_qty' => '100'),
            274 => array('hr_unit_id' => '2', 'mr_buyer_id' => '51', 'mr_style_no' => '232TRO027-226', 'item' => 'Fabric', 'art_name' => 'F2090', 'clr_name' => 'PURE CASHMERE', 'uom' => 'YDS', 'stock_qty' => '100'),
            275 => array('hr_unit_id' => '2', 'mr_buyer_id' => '51', 'mr_style_no' => '232TRO027-226', 'item' => 'Fabric', 'art_name' => 'F2090', 'clr_name' => 'DARK SAPPHIRE', 'uom' => 'YDS', 'stock_qty' => '100'),
            276 => array('hr_unit_id' => '2', 'mr_buyer_id' => '51', 'mr_style_no' => '232TRO027-226', 'item' => 'Fabric', 'art_name' => 'F2090', 'clr_name' => 'GOLDEN ROD', 'uom' => 'YDS', 'stock_qty' => '100'),
            277 => array('hr_unit_id' => '2', 'mr_buyer_id' => '51', 'mr_style_no' => '232TRO031-6154', 'item' => 'Fabric', 'art_name' => '98% BCI COTTON 2% SPAN', 'clr_name' => 'RFD', 'uom' => 'YDS', 'stock_qty' => '100'),
            278 => array('hr_unit_id' => '2', 'mr_buyer_id' => '51', 'mr_style_no' => '232TRO026-6091', 'item' => 'Fabric', 'art_name' => '65% POLY 35% COTTON', 'clr_name' => 'BEIGE', 'uom' => 'YDS', 'stock_qty' => '100'),
            279 => array('hr_unit_id' => '2', 'mr_buyer_id' => '51', 'mr_style_no' => '232TRO026-6091', 'item' => 'Fabric', 'art_name' => '65% POLY 35% COTTON', 'clr_name' => 'BOTANICAL GARDEN GREEN', 'uom' => 'YDS', 'stock_qty' => '100'),
            280 => array('hr_unit_id' => '2', 'mr_buyer_id' => '51', 'mr_style_no' => '232TRO028P-223', 'item' => 'Fabric', 'art_name' => '98% BCI COTTON 2% SPAN', 'clr_name' => 'BLACK BEAUTY', 'uom' => 'YDS', 'stock_qty' => '100'),
            281 => array('hr_unit_id' => '2', 'mr_buyer_id' => '51', 'mr_style_no' => '232TRO028P-223', 'item' => 'Fabric', 'art_name' => '98% BCI COTTON 2% SPAN', 'clr_name' => 'DEEP DEPTHS', 'uom' => 'YDS', 'stock_qty' => '100'),
            282 => array('hr_unit_id' => '2', 'mr_buyer_id' => '51', 'mr_style_no' => '232TRO062-282', 'item' => 'Fabric', 'art_name' => 'FS3342', 'clr_name' => 'PFD', 'uom' => 'YDS', 'stock_qty' => '100'),
            283 => array('hr_unit_id' => '2', 'mr_buyer_id' => '51', 'mr_style_no' => '232TRO039-222', 'item' => 'Fabric', 'art_name' => '98% BCI COTTON 2% SPAN', 'clr_name' => 'BLACK BEAUTY', 'uom' => 'YDS', 'stock_qty' => '100'),
            284 => array('hr_unit_id' => '2', 'mr_buyer_id' => '51', 'mr_style_no' => '232TRO039-222', 'item' => 'Fabric', 'art_name' => '98% BCI COTTON 2% SPAN', 'clr_name' => 'WINTER WHITE', 'uom' => 'YDS', 'stock_qty' => '100'),
            285 => array('hr_unit_id' => '2', 'mr_buyer_id' => '51', 'mr_style_no' => '232TRO057-226', 'item' => 'Fabric', 'art_name' => 'YC8040', 'clr_name' => 'DK INDIGO', 'uom' => 'YDS', 'stock_qty' => '100'),
            286 => array('hr_unit_id' => '2', 'mr_buyer_id' => '51', 'mr_style_no' => '232TRO043PJ-223', 'item' => 'Fabric', 'art_name' => 'PDL-POS-2995-10RC', 'clr_name' => 'BLACK', 'uom' => 'YDS', 'stock_qty' => '100'),
            287 => array('hr_unit_id' => '2', 'mr_buyer_id' => '51', 'mr_style_no' => '232TRO054-226', 'item' => 'Fabric', 'art_name' => 'PFGD8048', 'clr_name' => 'OLIVE NIGHT', 'uom' => 'YDS', 'stock_qty' => '100'),
            288 => array('hr_unit_id' => '2', 'mr_buyer_id' => '51', 'mr_style_no' => '232TRO054-226', 'item' => 'Fabric', 'art_name' => 'PFGD8048', 'clr_name' => 'CURDS & WHEY', 'uom' => 'YDS', 'stock_qty' => '100'),
            289 => array('hr_unit_id' => '2', 'mr_buyer_id' => '51', 'mr_style_no' => '232TRO062-282', 'item' => 'Fabric', 'art_name' => 'FS3342', 'clr_name' => 'PFD', 'uom' => 'YDS', 'stock_qty' => '100'),
            290 => array('hr_unit_id' => '2', 'mr_buyer_id' => '51', 'mr_style_no' => '232TRO057-226', 'item' => 'Fabric', 'art_name' => 'YC8040', 'clr_name' => 'DK INDIGO', 'uom' => 'YDS', 'stock_qty' => '100'),
            291 => array('hr_unit_id' => '2', 'mr_buyer_id' => '51', 'mr_style_no' => '232TRO063-226', 'item' => 'Fabric', 'art_name' => 'YC1168', 'clr_name' => 'CARAFE', 'uom' => 'YDS', 'stock_qty' => '100'),
            292 => array('hr_unit_id' => '2', 'mr_buyer_id' => '51', 'mr_style_no' => '232TRO063-226', 'item' => 'Fabric', 'art_name' => 'YC1168', 'clr_name' => 'OMBRE BLUE', 'uom' => 'YDS', 'stock_qty' => '100'),
            293 => array('hr_unit_id' => '2', 'mr_buyer_id' => '51', 'mr_style_no' => '232TRO063-226', 'item' => 'Fabric', 'art_name' => 'YC1168', 'clr_name' => 'MAJOLICA BLUE', 'uom' => 'YDS', 'stock_qty' => '100'),
            294 => array('hr_unit_id' => '2', 'mr_buyer_id' => '51', 'mr_style_no' => '232TRO063-226', 'item' => 'Fabric', 'art_name' => 'YC1168', 'clr_name' => 'LONDON FOG', 'uom' => 'YDS', 'stock_qty' => '100'),
            295 => array('hr_unit_id' => '2', 'mr_buyer_id' => '51', 'mr_style_no' => '232TRO082-6091', 'item' => 'Fabric', 'art_name' => '98% cotton 2% SPANDEX', 'clr_name' => 'BISCUIT', 'uom' => 'YDS', 'stock_qty' => '100'),
            296 => array('hr_unit_id' => '2', 'mr_buyer_id' => '51', 'mr_style_no' => '232TRO082-6091', 'item' => 'Fabric', 'art_name' => '98% cotton 2% SPANDEX', 'clr_name' => 'ANGORA', 'uom' => 'YDS', 'stock_qty' => '100'),
            297 => array('hr_unit_id' => '2', 'mr_buyer_id' => '51', 'mr_style_no' => '232TRO082-6091', 'item' => 'Fabric', 'art_name' => '98% cotton 2% SPANDEX', 'clr_name' => 'SHAVED CHOCOLATE', 'uom' => 'YDS', 'stock_qty' => '100'),
            298 => array('hr_unit_id' => '2', 'mr_buyer_id' => '51', 'mr_style_no' => '232TRO151-227', 'item' => 'Fabric', 'art_name' => '100% COTTON', 'clr_name' => 'RFD', 'uom' => 'YDS', 'stock_qty' => '100'),
            299 => array('hr_unit_id' => '2', 'mr_buyer_id' => '51', 'mr_style_no' => '232TRO205P-269', 'item' => 'Fabric', 'art_name' => '100% COTTON TWILL', 'clr_name' => 'BEIGE', 'uom' => 'YDS', 'stock_qty' => '100'),
            300 => array('hr_unit_id' => '2', 'mr_buyer_id' => '51', 'mr_style_no' => '232TROIW-SILVIA-6176', 'item' => 'Fabric', 'art_name' => '6S3224', 'clr_name' => 'BLUE BLACK/WHITE WEFT', 'uom' => 'YDS', 'stock_qty' => '100'),
            301 => array('hr_unit_id' => '2', 'mr_buyer_id' => '51', 'mr_style_no' => '232TROIW-SILVIA-6176', 'item' => 'Fabric', 'art_name' => '6S3224', 'clr_name' => 'BLACK/ BLACK WEFT', 'uom' => 'YDS', 'stock_qty' => '100'),
            302 => array('hr_unit_id' => '2', 'mr_buyer_id' => '51', 'mr_style_no' => '232TRO207P-269', 'item' => 'Fabric', 'art_name' => '100% COTTON BCI', 'clr_name' => 'BEFORE WASH -DEEP PURPLE OPT.A', 'uom' => 'YDS', 'stock_qty' => '100'),
            303 => array('hr_unit_id' => '2', 'mr_buyer_id' => '51', 'mr_style_no' => '232TRO206P-269', 'item' => 'Fabric', 'art_name' => '100% COTTON BCI', 'clr_name' => 'BEFORE WASH -DEEP PURPLE OPT.A', 'uom' => 'YDS', 'stock_qty' => '100'),
            304 => array('hr_unit_id' => '2', 'mr_buyer_id' => '51', 'mr_style_no' => '232TROCARRO2624-217', 'item' => 'Fabric', 'art_name' => 'PDL-MOE-2641-10RC', 'clr_name' => 'SHADOW', 'uom' => 'YDS', 'stock_qty' => '100'),
            305 => array('hr_unit_id' => '2', 'mr_buyer_id' => '51', 'mr_style_no' => '232TRORELAX2624-217/232TROCARRO2624-217', 'item' => 'Fabric', 'art_name' => 'PDL-MOE-2624-10RC', 'clr_name' => 'INDIGO', 'uom' => 'YDS', 'stock_qty' => '100'),
            306 => array('hr_unit_id' => '2', 'mr_buyer_id' => '51', 'mr_style_no' => '232TRORELAX2624-217/232TROCARRO2624-217', 'item' => 'Fabric', 'art_name' => 'PDL-MOE-2623-10RC', 'clr_name' => 'TOPPING', 'uom' => 'YDS', 'stock_qty' => '100'),
            307 => array('hr_unit_id' => '2', 'mr_buyer_id' => '51', 'mr_style_no' => '232TROSKI208BLK-217', 'item' => 'Fabric', 'art_name' => 'PDL-COS-208BLK-10RC', 'clr_name' => 'BLACK', 'uom' => 'YDS', 'stock_qty' => '100'),
            308 => array('hr_unit_id' => '2', 'mr_buyer_id' => '51', 'mr_style_no' => '232TROSLI208FAN-217', 'item' => 'Fabric', 'art_name' => 'PDL-COS-208BB-10RC', 'clr_name' => 'BLUE BLACK', 'uom' => 'YDS', 'stock_qty' => '100'),
            309 => array('hr_unit_id' => '2', 'mr_buyer_id' => '51', 'mr_style_no' => '232TROSKI208FAN-217', 'item' => 'Fabric', 'art_name' => 'PDL-COS-208BB-10RC', 'clr_name' => 'BLUE BLACK', 'uom' => 'YDS', 'stock_qty' => '100'),
            310 => array('hr_unit_id' => '2', 'mr_buyer_id' => '51', 'mr_style_no' => '232TROW23P61-6082', 'item' => 'Fabric', 'art_name' => 'SOLID DYED', 'clr_name' => 'COFFEE', 'uom' => 'YDS', 'stock_qty' => '100'),
            311 => array('hr_unit_id' => '2', 'mr_buyer_id' => '51', 'mr_style_no' => '232TROW23P61-6082', 'item' => 'Fabric', 'art_name' => 'SOLID DYED', 'clr_name' => 'DARK GREEN', 'uom' => 'YDS', 'stock_qty' => '100'),
            312 => array('hr_unit_id' => '2', 'mr_buyer_id' => '51', 'mr_style_no' => '232TROW23P61-6082', 'item' => 'Fabric', 'art_name' => 'SOLID DYED', 'clr_name' => 'NAVY BLUE', 'uom' => 'YDS', 'stock_qty' => '100'),
            313 => array('hr_unit_id' => '2', 'mr_buyer_id' => '51', 'mr_style_no' => '232TROW23P61-6082', 'item' => 'Fabric', 'art_name' => 'SOLID DYED', 'clr_name' => 'BLACK', 'uom' => 'YDS', 'stock_qty' => '100'),
            314 => array('hr_unit_id' => '2', 'mr_buyer_id' => '51', 'mr_style_no' => '232TROW23P80-6082', 'item' => 'Fabric', 'art_name' => 'PLD-COS-1207-10RC', 'clr_name' => 'BOTTOMING', 'uom' => 'YDS', 'stock_qty' => '100'),
            315 => array('hr_unit_id' => '2', 'mr_buyer_id' => '51', 'mr_style_no' => '232TRO021-6153', 'item' => 'Fabric', 'art_name' => 'FS2269TB', 'clr_name' => 'BLACK BEAUTY', 'uom' => 'YDS', 'stock_qty' => '100'),
            316 => array('hr_unit_id' => '2', 'mr_buyer_id' => '136', 'mr_style_no' => 'SAMPLE FABRIC', 'item' => 'Fabric', 'art_name' => 'ND-5811D', 'clr_name' => 'INDIGO', 'uom' => 'YDS', 'stock_qty' => '100'),
            317 => array('hr_unit_id' => '2', 'mr_buyer_id' => '136', 'mr_style_no' => 'SAMPLE FABRIC', 'item' => 'Fabric', 'art_name' => 'PDL-SRD-117', 'clr_name' => 'INDIGO', 'uom' => 'YDS', 'stock_qty' => '100'),
            318 => array('hr_unit_id' => '2', 'mr_buyer_id' => '56', 'mr_style_no' => 'WSCE-2449', 'item' => 'Fabric', 'art_name' => '5815', 'clr_name' => 'INDIGO', 'uom' => 'Yds', 'stock_qty' => '100'),
            319 => array('hr_unit_id' => '2', 'mr_buyer_id' => '56', 'mr_style_no' => 'WSCE-2462', 'item' => 'Fabric', 'art_name' => 'RE-04', 'clr_name' => 'INDIGO', 'uom' => 'Yds', 'stock_qty' => '100'),
            320 => array('hr_unit_id' => '2', 'mr_buyer_id' => '56', 'mr_style_no' => 'WSCE-2462', 'item' => 'Fabric', 'art_name' => 'RE-19', 'clr_name' => 'INDIGO', 'uom' => 'Yds', 'stock_qty' => '100'),
            321 => array('hr_unit_id' => '2', 'mr_buyer_id' => '56', 'mr_style_no' => 'WSCE-2462', 'item' => 'Fabric', 'art_name' => 'RE-35', 'clr_name' => 'INDIGO', 'uom' => 'Yds', 'stock_qty' => '100'),
            322 => array('hr_unit_id' => '2', 'mr_buyer_id' => '56', 'mr_style_no' => 'WSCE-2449', 'item' => 'Fabric', 'art_name' => '5815', 'clr_name' => 'INDIGO', 'uom' => 'Yds', 'stock_qty' => '100'),
            323 => array('hr_unit_id' => '2', 'mr_buyer_id' => '56', 'mr_style_no' => 'WSCE-2462', 'item' => 'Fabric', 'art_name' => 'RE-35', 'clr_name' => 'INDIGO', 'uom' => 'Yds', 'stock_qty' => '100'),
            324 => array('hr_unit_id' => '2', 'mr_buyer_id' => '132', 'mr_style_no' => 'MSD5DP2901E/MSD5DP1902D/MSD5DP2906A', 'item' => 'Fabric', 'art_name' => 'R2534', 'clr_name' => 'BLACK', 'uom' => 'Yds', 'stock_qty' => '100'),
            325 => array('hr_unit_id' => '2', 'mr_buyer_id' => '132', 'mr_style_no' => 'MKD3002111A', 'item' => 'Fabric', 'art_name' => 'SIS22-OSL352DF', 'clr_name' => 'INDIGO DARK', 'uom' => 'Yds', 'stock_qty' => '100'),
        );
        $getItems = collect(item_by_id())->pluck('id', 'item_name');
        
        // $getData = DB::table('st_dir_material_stocks')->get();
        $issueData = [];
        $insert = [];
        $update = [];
        $problemData = [];
        foreach ($data as $key => $value) {
            if(!isset($value['item'])){
                $problemData[] = $value;
            }
            $item_id = $getItems[$value['item']]??'';
            if($item_id == ''){
                $problemData[] = $value;
            }
            $value['mcat_id'] = 1;
            $value['mr_item_id'] = $item_id;
            unset($value['item']);
            $value['size'] = '';
            $checkStock = DB::table('st_dir_material_stocks')->where('hr_unit_id', $value['hr_unit_id'])->where('mr_buyer_id', $value['mr_buyer_id'])->where('mr_item_id', $value['mr_item_id'])->where('art_name', $value['art_name'])->where('mr_style_no', $value['mr_style_no'])->where('clr_name', $value['clr_name'])->whereNull('mr_order_no')->whereNull('mr_po_no')->where('size', $value['size'])->first();
            if($checkStock != null){
                // update
                $value['stock_qty'] = $checkStock->stock_qty + $value['stock_qty'];
                DB::table('st_dir_material_stocks')->where('id', $checkStock->id)->update(['stock_qty'=>$value['stock_qty']]);
                $update[] = $value;
            }else{
                // insert
                $insert[] = $value;
            }
            $issueData[] = $value;
        }
        if(count($insert) > 0){
            $chunk = collect($insert)->chunk(100);
            foreach ($chunk as $key => $n) {        
                DB::table('st_dir_material_stocks')->insertOrIgnore(collect($n)->toArray());
            }
        }
        dd(count($problemData), count($insert), count($update));

    }
} 

