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
        
        // return $this->buyerAttProcessWithSalary();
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
        $date = '2023-08-';
        $data = [];
        $insert = [];
        $getBill = DB::table('hr_bill')
            ->select(DB::raw("CONCAT(bill_date,as_id) AS asdate"), 'bill_date', 'bill_type')
            ->whereBetween('bill_date', ['2023-08-01', '2023-08-31'])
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
            ->where('m.out_time', '>', $day.' 20:59:59')
            ->where('m.out_time', '<=', $day.' 22:59:59')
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
        $date = '2023-08-';
        $data = [];
        $insert = [];
        $getBill = DB::table('hr_bill')
            ->select(DB::raw("CONCAT(bill_date,as_id) AS asdate"), 'bill_date', 'bill_type')
            ->whereBetween('bill_date', ['2023-08-01', '2023-08-31'])
            ->where('bill_type', 1)
            ->get()
            ->keyBy('asdate')
            ->toArray();
        for ($i=01; $i <= 31; $i++) { 
            $day = date('Y-m-d', strtotime($date.$i));
            $addEndDate = date('Y-m-d', strtotime("+1 day", strtotime($day)));
            $getatt = DB::table('hr_attendance_ceil AS m')
            ->select(DB::raw("CONCAT(m.in_date, m.as_id) AS asdate"), 'm.in_date', 'm.in_time', 'm.out_time', 'm.as_id', 'b.as_location', 'm.shift_start', 'm.shift_end', 'b.as_unit_id')
            ->join('hr_as_basic_info AS b', function($q){
                $q->on('b.as_id', 'm.as_id');
            })
            // ->join('hr_shift AS s', function($q){
            //     $q->on('s.hr_shift_code', 'm.hr_shift_code');
            // })
            ->where('m.in_date', $day)
            // ->where('m.out_time', '>', $addEndDate.' 04:44:59') //04:44:59
            ->where('m.out_time', '>', $addEndDate.' 02:59:59')
            // ->where('m.out_time', '<=', $addEndDate.' 00:59:59')
            // ->where('m.out_time', '>', $day.' 22:59:59')
            // ->where('m.out_time', '<=', $day.' 22:59:59')
            ->where('m.shift_start', '=', $day.' 08:00:00')
            // ->where('m.shift_start', '<=', $day.' 06:30:00')
            // ->where('m.in_time', '<', $day.' 10:00:00')
            ->where('m.night_flag', 0)
            ->where('b.as_unit_id', 2)
            ->where('b.as_location', 7)
            ->where('m.remarks', '!=', 'DSI')
            ->where('b.as_subsection_id', '!=', 108)
            ->whereNotIn('b.as_department_id', [53,64])
            // ->whereIn('m.hr_shift_code', ['C1'])  // TWODETWODE - 7.30 C1 - 08:00 TWODE - 7.00 TWODETWODETWODE - 6:00  19-20:59(15)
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
                        'amount' => 70,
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
        ->whereBetween('t.bill_date', ['2023-08-01', '2023-08-31'])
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
            ->whereIn('in_date', ['2023-07-22', '2023-07-22'])
            // ->where('remarks', '!=', 'DSI')
            ->whereNotNull('in_time')
            ->whereNotNull('out_time')
            ->where('remarks', 'BM')
            // ->whereIn('hr_shift_code', ['U1M'])
            // ->where('ot_hour', 4)
            // ->whereNoTNull('o_time')
            // ->take(2000)
            ->get();
        // dd($data);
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
        $getatt = DB::table('hr_attendance_mbm')
            ->where('late_status', 1)
            ->whereBetween('in_date', ['2023-07-08', '2023-07-08'])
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
    public function manualAutoInPunch()
    {
        $startDate = '2023-07-22';
        $endDate = '2023-07-22';
        $data = [];
        $tb = 'hr_attendance_mbm';
        $getAtt = DB::table('hr_attendance_mbm AS m')
            ->select('m.*')
            ->join('hr_as_basic_info AS b', 'm.as_id', 'b.as_id')
            ->whereNull('in_time')
            ->whereIn('b.associate_id', $data)
            ->whereBetween('m.in_date', [$startDate, $endDate])
            ->get();
        // dd($getAtt);
        $d = [];
        foreach ($getAtt as $v) {
            $inTime = date('Y-m-d H:i:s', strtotime('-1 minutes', strtotime($v->shift_start)));
            // dd($inTime);
            $inTime = Carbon::parse($inTime)->subSeconds(rand(0,539))->format('Y-m-d H:i:s');
            $d[] = $inTime;
            DB::table('hr_attendance_mbm')
                ->where('id', $v->id)
                ->update([
                    'in_time' => $inTime,
                ]);

            if ($v->out_time) {
                $queue = (new ProcessAttendanceOuttime($tb, $v->id, 1))
                    ->delay(Carbon::now()->addSeconds(2));
                dispatch($queue);
            }
        }
        dd($d);
        return $d;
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

    public function buyerAttProcessWithSalary($value='')
    {
        // 
        $buyerId = 7; //3 = ceil2, 4 = ceil4, 5=cew2, 7=aql2, 8 =ceil, 9=mbm

        $start_date = '2023-09-01';
        $end_date = '2023-09-27';
        /*$end_date = date('Y-m-t', strtotime($start_date));
        $start_date = '2023-09-26';
        $end_date = date('Y-m-d', strtotime($start_date));*/
        $month = date('m', strtotime($start_date));
        $year = date('Y', strtotime($start_date));
        $buyer = DB::table('hr_buyer_template')->where('id', $buyerId)->first();

        $data = array(
            0 => array('associate_id' => '14B000093A', 'in_date' => '2023-09-01', 'att_status' => 'p', 'Shift' => 'B', 'remarks' => '', 'Shift Start' => '14:00:00', 'Shift End' => '22:00:00', 'hr_shift_code' => 'U3S-1', 'night_flag' => '0', 'year' => '2023', 'month' => '9'),
            1 => array('associate_id' => '14B000093A', 'in_date' => '2023-09-02', 'att_status' => 'p', 'Shift' => 'B', 'remarks' => '', 'Shift Start' => '14:00:00', 'Shift End' => '22:00:00', 'hr_shift_code' => 'U3S-1', 'night_flag' => '0', 'year' => '2023', 'month' => '9'),
            2 => array('associate_id' => '14B000093A', 'in_date' => '2023-09-03', 'att_status' => 'p', 'Shift' => 'B', 'remarks' => '', 'Shift Start' => '14:00:00', 'Shift End' => '22:00:00', 'hr_shift_code' => 'U3S-1', 'night_flag' => '0', 'year' => '2023', 'month' => '9'),
            3 => array('associate_id' => '14B000093A', 'in_date' => '2023-09-04', 'att_status' => 'p', 'Shift' => 'B', 'remarks' => '', 'Shift Start' => '14:00:00', 'Shift End' => '22:00:00', 'hr_shift_code' => 'U3S-1', 'night_flag' => '0', 'year' => '2023', 'month' => '9'),
            4 => array('associate_id' => '14B000093A', 'in_date' => '2023-09-05', 'att_status' => 'h', 'Shift' => '', 'remarks' => '', 'Shift Start' => '', 'Shift End' => '', 'hr_shift_code' => 'THREEDA', 'night_flag' => '', 'year' => '2023', 'month' => '9'),
            5 => array('associate_id' => '14B000093A', 'in_date' => '2023-09-06', 'att_status' => 'p', 'Shift' => 'C', 'remarks' => '', 'Shift Start' => '22:00:00', 'Shift End' => '06:00:00', 'hr_shift_code' => 'U3S-2', 'night_flag' => '1', 'year' => '2023', 'month' => '9'),
            6 => array('associate_id' => '14B000093A', 'in_date' => '2023-09-07', 'att_status' => 'p', 'Shift' => 'C', 'remarks' => '', 'Shift Start' => '22:00:00', 'Shift End' => '06:00:00', 'hr_shift_code' => 'U3S-2', 'night_flag' => '1', 'year' => '2023', 'month' => '9'),
            7 => array('associate_id' => '14B000093A', 'in_date' => '2023-09-08', 'att_status' => 'p', 'Shift' => 'C', 'remarks' => '', 'Shift Start' => '22:00:00', 'Shift End' => '06:00:00', 'hr_shift_code' => 'U3S-2', 'night_flag' => '1', 'year' => '2023', 'month' => '9'),
            8 => array('associate_id' => '14B000093A', 'in_date' => '2023-09-09', 'att_status' => 'p', 'Shift' => 'C', 'remarks' => '', 'Shift Start' => '22:00:00', 'Shift End' => '06:00:00', 'hr_shift_code' => 'U3S-2', 'night_flag' => '1', 'year' => '2023', 'month' => '9'),
            9 => array('associate_id' => '14B000093A', 'in_date' => '2023-09-10', 'att_status' => 'p', 'Shift' => 'C', 'remarks' => '', 'Shift Start' => '22:00:00', 'Shift End' => '06:00:00', 'hr_shift_code' => 'U3S-2', 'night_flag' => '1', 'year' => '2023', 'month' => '9'),
            10 => array('associate_id' => '14B000093A', 'in_date' => '2023-09-11', 'att_status' => 'p', 'Shift' => 'C', 'remarks' => '', 'Shift Start' => '22:00:00', 'Shift End' => '06:00:00', 'hr_shift_code' => 'U3S-2', 'night_flag' => '1', 'year' => '2023', 'month' => '9'),
            11 => array('associate_id' => '14B000093A', 'in_date' => '2023-09-12', 'att_status' => 'h', 'Shift' => '', 'remarks' => '', 'Shift Start' => '', 'Shift End' => '', 'hr_shift_code' => 'THREEDA', 'night_flag' => '', 'year' => '2023', 'month' => '9'),
            12 => array('associate_id' => '14B000093A', 'in_date' => '2023-09-13', 'att_status' => 'p', 'Shift' => 'A', 'remarks' => '', 'Shift Start' => '06:00:00', 'Shift End' => '14:00:00', 'hr_shift_code' => 'U3S', 'night_flag' => '0', 'year' => '2023', 'month' => '9'),
            13 => array('associate_id' => '14B000093A', 'in_date' => '2023-09-14', 'att_status' => 'p', 'Shift' => 'A', 'remarks' => '', 'Shift Start' => '06:00:00', 'Shift End' => '14:00:00', 'hr_shift_code' => 'U3S', 'night_flag' => '0', 'year' => '2023', 'month' => '9'),
            14 => array('associate_id' => '14B000093A', 'in_date' => '2023-09-15', 'att_status' => 'p', 'Shift' => 'A', 'remarks' => '', 'Shift Start' => '06:00:00', 'Shift End' => '14:00:00', 'hr_shift_code' => 'U3S', 'night_flag' => '0', 'year' => '2023', 'month' => '9'),
            15 => array('associate_id' => '14B000093A', 'in_date' => '2023-09-16', 'att_status' => 'p', 'Shift' => 'A', 'remarks' => '', 'Shift Start' => '06:00:00', 'Shift End' => '14:00:00', 'hr_shift_code' => 'U3S', 'night_flag' => '0', 'year' => '2023', 'month' => '9'),
            16 => array('associate_id' => '14B000093A', 'in_date' => '2023-09-17', 'att_status' => 'p', 'Shift' => 'A', 'remarks' => '', 'Shift Start' => '06:00:00', 'Shift End' => '14:00:00', 'hr_shift_code' => 'U3S', 'night_flag' => '0', 'year' => '2023', 'month' => '9'),
            17 => array('associate_id' => '14B000093A', 'in_date' => '2023-09-18', 'att_status' => 'p', 'Shift' => 'A', 'remarks' => '', 'Shift Start' => '06:00:00', 'Shift End' => '14:00:00', 'hr_shift_code' => 'U3S', 'night_flag' => '0', 'year' => '2023', 'month' => '9'),
            18 => array('associate_id' => '14B000093A', 'in_date' => '2023-09-19', 'att_status' => 'h', 'Shift' => '', 'remarks' => '', 'Shift Start' => '', 'Shift End' => '', 'hr_shift_code' => 'THREEDA', 'night_flag' => '', 'year' => '2023', 'month' => '9'),
            19 => array('associate_id' => '14B000093A', 'in_date' => '2023-09-20', 'att_status' => 'p', 'Shift' => 'B', 'remarks' => '', 'Shift Start' => '14:00:00', 'Shift End' => '22:00:00', 'hr_shift_code' => 'U3S-1', 'night_flag' => '0', 'year' => '2023', 'month' => '9'),
            20 => array('associate_id' => '14B000093A', 'in_date' => '2023-09-21', 'att_status' => 'p', 'Shift' => 'B', 'remarks' => '', 'Shift Start' => '14:00:00', 'Shift End' => '22:00:00', 'hr_shift_code' => 'U3S-1', 'night_flag' => '0', 'year' => '2023', 'month' => '9'),
            21 => array('associate_id' => '14B000093A', 'in_date' => '2023-09-22', 'att_status' => 'p', 'Shift' => 'B', 'remarks' => '', 'Shift Start' => '14:00:00', 'Shift End' => '22:00:00', 'hr_shift_code' => 'U3S-1', 'night_flag' => '0', 'year' => '2023', 'month' => '9'),
            22 => array('associate_id' => '14B000093A', 'in_date' => '2023-09-23', 'att_status' => 'p', 'Shift' => 'B', 'remarks' => '', 'Shift Start' => '14:00:00', 'Shift End' => '22:00:00', 'hr_shift_code' => 'U3S-1', 'night_flag' => '0', 'year' => '2023', 'month' => '9'),
            23 => array('associate_id' => '14B000093A', 'in_date' => '2023-09-24', 'att_status' => 'p', 'Shift' => 'B', 'remarks' => '', 'Shift Start' => '14:00:00', 'Shift End' => '22:00:00', 'hr_shift_code' => 'U3S-1', 'night_flag' => '0', 'year' => '2023', 'month' => '9'),
            24 => array('associate_id' => '14B000093A', 'in_date' => '2023-09-25', 'att_status' => 'p', 'Shift' => 'B', 'remarks' => '', 'Shift Start' => '14:00:00', 'Shift End' => '22:00:00', 'hr_shift_code' => 'U3S-1', 'night_flag' => '0', 'year' => '2023', 'month' => '9'),
            25 => array('associate_id' => '14B000093A', 'in_date' => '2023-09-26', 'att_status' => 'h', 'Shift' => '', 'remarks' => '', 'Shift Start' => '', 'Shift End' => '', 'hr_shift_code' => 'THREEDA', 'night_flag' => '', 'year' => '2023', 'month' => '9'),
            26 => array('associate_id' => '14B000093A', 'in_date' => '2023-09-27', 'att_status' => 'p', 'Shift' => 'C', 'remarks' => '', 'Shift Start' => '22:00:00', 'Shift End' => '06:00:00', 'hr_shift_code' => 'U3S-2', 'night_flag' => '1', 'year' => '2023', 'month' => '9'),
            27 => array('associate_id' => '11L000096A', 'in_date' => '2023-09-01', 'att_status' => 'p', 'Shift' => 'C', 'remarks' => '', 'Shift Start' => '22:00:00', 'Shift End' => '06:00:00', 'hr_shift_code' => 'U3S-2', 'night_flag' => '1', 'year' => '2023', 'month' => '9'),
            28 => array('associate_id' => '11L000096A', 'in_date' => '2023-09-02', 'att_status' => 'p', 'Shift' => 'C', 'remarks' => '', 'Shift Start' => '22:00:00', 'Shift End' => '06:00:00', 'hr_shift_code' => 'U3S-2', 'night_flag' => '1', 'year' => '2023', 'month' => '9'),
            29 => array('associate_id' => '11L000096A', 'in_date' => '2023-09-03', 'att_status' => 'p', 'Shift' => 'C', 'remarks' => '', 'Shift Start' => '22:00:00', 'Shift End' => '06:00:00', 'hr_shift_code' => 'U3S-2', 'night_flag' => '1', 'year' => '2023', 'month' => '9'),
            30 => array('associate_id' => '11L000096A', 'in_date' => '2023-09-04', 'att_status' => 'p', 'Shift' => 'C', 'remarks' => '', 'Shift Start' => '22:00:00', 'Shift End' => '06:00:00', 'hr_shift_code' => 'U3S-2', 'night_flag' => '1', 'year' => '2023', 'month' => '9'),
            31 => array('associate_id' => '11L000096A', 'in_date' => '2023-09-05', 'att_status' => 'h', 'Shift' => '', 'remarks' => '', 'Shift Start' => '', 'Shift End' => '', 'hr_shift_code' => 'THREEDA', 'night_flag' => '', 'year' => '2023', 'month' => '9'),
            32 => array('associate_id' => '11L000096A', 'in_date' => '2023-09-06', 'att_status' => 'p', 'Shift' => 'A', 'remarks' => '', 'Shift Start' => '06:00:00', 'Shift End' => '14:00:00', 'hr_shift_code' => 'U3S', 'night_flag' => '0', 'year' => '2023', 'month' => '9'),
            33 => array('associate_id' => '11L000096A', 'in_date' => '2023-09-07', 'att_status' => 'p', 'Shift' => 'A', 'remarks' => '', 'Shift Start' => '06:00:00', 'Shift End' => '14:00:00', 'hr_shift_code' => 'U3S', 'night_flag' => '0', 'year' => '2023', 'month' => '9'),
            34 => array('associate_id' => '11L000096A', 'in_date' => '2023-09-08', 'att_status' => 'p', 'Shift' => 'A', 'remarks' => '', 'Shift Start' => '06:00:00', 'Shift End' => '14:00:00', 'hr_shift_code' => 'U3S', 'night_flag' => '0', 'year' => '2023', 'month' => '9'),
            35 => array('associate_id' => '11L000096A', 'in_date' => '2023-09-09', 'att_status' => 'p', 'Shift' => 'A', 'remarks' => '', 'Shift Start' => '06:00:00', 'Shift End' => '14:00:00', 'hr_shift_code' => 'U3S', 'night_flag' => '0', 'year' => '2023', 'month' => '9'),
            36 => array('associate_id' => '11L000096A', 'in_date' => '2023-09-10', 'att_status' => 'p', 'Shift' => 'A', 'remarks' => '', 'Shift Start' => '06:00:00', 'Shift End' => '14:00:00', 'hr_shift_code' => 'U3S', 'night_flag' => '0', 'year' => '2023', 'month' => '9'),
            37 => array('associate_id' => '11L000096A', 'in_date' => '2023-09-11', 'att_status' => 'p', 'Shift' => 'A', 'remarks' => '', 'Shift Start' => '06:00:00', 'Shift End' => '14:00:00', 'hr_shift_code' => 'U3S', 'night_flag' => '0', 'year' => '2023', 'month' => '9'),
            38 => array('associate_id' => '11L000096A', 'in_date' => '2023-09-12', 'att_status' => 'h', 'Shift' => '', 'remarks' => '', 'Shift Start' => '', 'Shift End' => '', 'hr_shift_code' => 'THREEDA', 'night_flag' => '', 'year' => '2023', 'month' => '9'),
            39 => array('associate_id' => '11L000096A', 'in_date' => '2023-09-13', 'att_status' => 'p', 'Shift' => 'B', 'remarks' => '', 'Shift Start' => '14:00:00', 'Shift End' => '22:00:00', 'hr_shift_code' => 'U3S-1', 'night_flag' => '0', 'year' => '2023', 'month' => '9'),
            40 => array('associate_id' => '11L000096A', 'in_date' => '2023-09-14', 'att_status' => 'p', 'Shift' => 'B', 'remarks' => '', 'Shift Start' => '14:00:00', 'Shift End' => '22:00:00', 'hr_shift_code' => 'U3S-1', 'night_flag' => '0', 'year' => '2023', 'month' => '9'),
            41 => array('associate_id' => '11L000096A', 'in_date' => '2023-09-15', 'att_status' => 'p', 'Shift' => 'B', 'remarks' => '', 'Shift Start' => '14:00:00', 'Shift End' => '22:00:00', 'hr_shift_code' => 'U3S-1', 'night_flag' => '0', 'year' => '2023', 'month' => '9'),
            42 => array('associate_id' => '11L000096A', 'in_date' => '2023-09-16', 'att_status' => 'p', 'Shift' => 'B', 'remarks' => '', 'Shift Start' => '14:00:00', 'Shift End' => '22:00:00', 'hr_shift_code' => 'U3S-1', 'night_flag' => '0', 'year' => '2023', 'month' => '9'),
            43 => array('associate_id' => '11L000096A', 'in_date' => '2023-09-17', 'att_status' => 'p', 'Shift' => 'B', 'remarks' => '', 'Shift Start' => '14:00:00', 'Shift End' => '22:00:00', 'hr_shift_code' => 'U3S-1', 'night_flag' => '0', 'year' => '2023', 'month' => '9'),
            44 => array('associate_id' => '11L000096A', 'in_date' => '2023-09-18', 'att_status' => 'p', 'Shift' => 'B', 'remarks' => '', 'Shift Start' => '14:00:00', 'Shift End' => '22:00:00', 'hr_shift_code' => 'U3S-1', 'night_flag' => '0', 'year' => '2023', 'month' => '9'),
            45 => array('associate_id' => '11L000096A', 'in_date' => '2023-09-19', 'att_status' => 'h', 'Shift' => '', 'remarks' => '', 'Shift Start' => '', 'Shift End' => '', 'hr_shift_code' => 'THREEDA', 'night_flag' => '', 'year' => '2023', 'month' => '9'),
            46 => array('associate_id' => '11L000096A', 'in_date' => '2023-09-20', 'att_status' => 'p', 'Shift' => 'C', 'remarks' => '', 'Shift Start' => '22:00:00', 'Shift End' => '06:00:00', 'hr_shift_code' => 'U3S-2', 'night_flag' => '1', 'year' => '2023', 'month' => '9'),
            47 => array('associate_id' => '11L000096A', 'in_date' => '2023-09-21', 'att_status' => 'p', 'Shift' => 'C', 'remarks' => '', 'Shift Start' => '22:00:00', 'Shift End' => '06:00:00', 'hr_shift_code' => 'U3S-2', 'night_flag' => '1', 'year' => '2023', 'month' => '9'),
            48 => array('associate_id' => '11L000096A', 'in_date' => '2023-09-22', 'att_status' => 'p', 'Shift' => 'C', 'remarks' => '', 'Shift Start' => '22:00:00', 'Shift End' => '06:00:00', 'hr_shift_code' => 'U3S-2', 'night_flag' => '1', 'year' => '2023', 'month' => '9'),
            49 => array('associate_id' => '11L000096A', 'in_date' => '2023-09-23', 'att_status' => 'p', 'Shift' => 'C', 'remarks' => '', 'Shift Start' => '22:00:00', 'Shift End' => '06:00:00', 'hr_shift_code' => 'U3S-2', 'night_flag' => '1', 'year' => '2023', 'month' => '9'),
            50 => array('associate_id' => '11L000096A', 'in_date' => '2023-09-24', 'att_status' => 'p', 'Shift' => 'C', 'remarks' => '', 'Shift Start' => '22:00:00', 'Shift End' => '06:00:00', 'hr_shift_code' => 'U3S-2', 'night_flag' => '1', 'year' => '2023', 'month' => '9'),
            51 => array('associate_id' => '11L000096A', 'in_date' => '2023-09-25', 'att_status' => 'p', 'Shift' => 'C', 'remarks' => '', 'Shift Start' => '22:00:00', 'Shift End' => '06:00:00', 'hr_shift_code' => 'U3S-2', 'night_flag' => '1', 'year' => '2023', 'month' => '9'),
            52 => array('associate_id' => '11L000096A', 'in_date' => '2023-09-26', 'att_status' => 'h', 'Shift' => '', 'remarks' => '', 'Shift Start' => '', 'Shift End' => '', 'hr_shift_code' => 'THREEDA', 'night_flag' => '', 'year' => '2023', 'month' => '9'),
            53 => array('associate_id' => '11L000096A', 'in_date' => '2023-09-27', 'att_status' => 'p', 'Shift' => 'A', 'remarks' => '', 'Shift Start' => '06:00:00', 'Shift End' => '14:00:00', 'hr_shift_code' => 'U3S', 'night_flag' => '0', 'year' => '2023', 'month' => '9'),
            54 => array('associate_id' => '18A000197A', 'in_date' => '2023-09-01', 'att_status' => 'p', 'Shift' => 'A', 'remarks' => '', 'Shift Start' => '06:00:00', 'Shift End' => '14:00:00', 'hr_shift_code' => 'U3S', 'night_flag' => '0', 'year' => '2023', 'month' => '9'),
            55 => array('associate_id' => '18A000197A', 'in_date' => '2023-09-02', 'att_status' => 'p', 'Shift' => 'A', 'remarks' => '', 'Shift Start' => '06:00:00', 'Shift End' => '14:00:00', 'hr_shift_code' => 'U3S', 'night_flag' => '0', 'year' => '2023', 'month' => '9'),
            56 => array('associate_id' => '18A000197A', 'in_date' => '2023-09-03', 'att_status' => 'h', 'Shift' => '', 'remarks' => '', 'Shift Start' => '', 'Shift End' => '', 'hr_shift_code' => 'THREEDA', 'night_flag' => '', 'year' => '2023', 'month' => '9'),
            57 => array('associate_id' => '18A000197A', 'in_date' => '2023-09-04', 'att_status' => 'p', 'Shift' => 'B', 'remarks' => '', 'Shift Start' => '14:00:00', 'Shift End' => '22:00:00', 'hr_shift_code' => 'U3S-1', 'night_flag' => '0', 'year' => '2023', 'month' => '9'),
            58 => array('associate_id' => '18A000197A', 'in_date' => '2023-09-05', 'att_status' => 'p', 'Shift' => 'B', 'remarks' => '', 'Shift Start' => '14:00:00', 'Shift End' => '22:00:00', 'hr_shift_code' => 'U3S-1', 'night_flag' => '0', 'year' => '2023', 'month' => '9'),
            59 => array('associate_id' => '18A000197A', 'in_date' => '2023-09-06', 'att_status' => 'p', 'Shift' => 'B', 'remarks' => '', 'Shift Start' => '14:00:00', 'Shift End' => '22:00:00', 'hr_shift_code' => 'U3S-1', 'night_flag' => '0', 'year' => '2023', 'month' => '9'),
            60 => array('associate_id' => '18A000197A', 'in_date' => '2023-09-07', 'att_status' => 'p', 'Shift' => 'B', 'remarks' => '', 'Shift Start' => '14:00:00', 'Shift End' => '22:00:00', 'hr_shift_code' => 'U3S-1', 'night_flag' => '0', 'year' => '2023', 'month' => '9'),
            61 => array('associate_id' => '18A000197A', 'in_date' => '2023-09-08', 'att_status' => 'p', 'Shift' => 'B', 'remarks' => '', 'Shift Start' => '14:00:00', 'Shift End' => '22:00:00', 'hr_shift_code' => 'U3S-1', 'night_flag' => '0', 'year' => '2023', 'month' => '9'),
            62 => array('associate_id' => '18A000197A', 'in_date' => '2023-09-09', 'att_status' => 'p', 'Shift' => 'B', 'remarks' => '', 'Shift Start' => '14:00:00', 'Shift End' => '22:00:00', 'hr_shift_code' => 'U3S-1', 'night_flag' => '0', 'year' => '2023', 'month' => '9'),
            63 => array('associate_id' => '18A000197A', 'in_date' => '2023-09-10', 'att_status' => 'h', 'Shift' => '', 'remarks' => '', 'Shift Start' => '', 'Shift End' => '', 'hr_shift_code' => 'THREEDA', 'night_flag' => '', 'year' => '2023', 'month' => '9'),
            64 => array('associate_id' => '18A000197A', 'in_date' => '2023-09-11', 'att_status' => 'p', 'Shift' => 'C', 'remarks' => '', 'Shift Start' => '22:00:00', 'Shift End' => '06:00:00', 'hr_shift_code' => 'U3S-2', 'night_flag' => '1', 'year' => '2023', 'month' => '9'),
            65 => array('associate_id' => '18A000197A', 'in_date' => '2023-09-12', 'att_status' => 'p', 'Shift' => 'C', 'remarks' => '', 'Shift Start' => '22:00:00', 'Shift End' => '06:00:00', 'hr_shift_code' => 'U3S-2', 'night_flag' => '1', 'year' => '2023', 'month' => '9'),
            66 => array('associate_id' => '18A000197A', 'in_date' => '2023-09-13', 'att_status' => 'p', 'Shift' => 'C', 'remarks' => '', 'Shift Start' => '22:00:00', 'Shift End' => '06:00:00', 'hr_shift_code' => 'U3S-2', 'night_flag' => '1', 'year' => '2023', 'month' => '9'),
            67 => array('associate_id' => '18A000197A', 'in_date' => '2023-09-14', 'att_status' => 'p', 'Shift' => 'C', 'remarks' => '', 'Shift Start' => '22:00:00', 'Shift End' => '06:00:00', 'hr_shift_code' => 'U3S-2', 'night_flag' => '1', 'year' => '2023', 'month' => '9'),
            68 => array('associate_id' => '18A000197A', 'in_date' => '2023-09-15', 'att_status' => 'p', 'Shift' => 'C', 'remarks' => '', 'Shift Start' => '22:00:00', 'Shift End' => '06:00:00', 'hr_shift_code' => 'U3S-2', 'night_flag' => '1', 'year' => '2023', 'month' => '9'),
            69 => array('associate_id' => '18A000197A', 'in_date' => '2023-09-16', 'att_status' => 'p', 'Shift' => 'C', 'remarks' => '', 'Shift Start' => '22:00:00', 'Shift End' => '06:00:00', 'hr_shift_code' => 'U3S-2', 'night_flag' => '1', 'year' => '2023', 'month' => '9'),
            70 => array('associate_id' => '18A000197A', 'in_date' => '2023-09-17', 'att_status' => 'h', 'Shift' => '', 'remarks' => '', 'Shift Start' => '', 'Shift End' => '', 'hr_shift_code' => 'THREEDA', 'night_flag' => '', 'year' => '2023', 'month' => '9'),
            71 => array('associate_id' => '18A000197A', 'in_date' => '2023-09-18', 'att_status' => 'p', 'Shift' => 'A', 'remarks' => '', 'Shift Start' => '06:00:00', 'Shift End' => '14:00:00', 'hr_shift_code' => 'U3S', 'night_flag' => '0', 'year' => '2023', 'month' => '9'),
            72 => array('associate_id' => '18A000197A', 'in_date' => '2023-09-19', 'att_status' => 'p', 'Shift' => 'A', 'remarks' => '', 'Shift Start' => '06:00:00', 'Shift End' => '14:00:00', 'hr_shift_code' => 'U3S', 'night_flag' => '0', 'year' => '2023', 'month' => '9'),
            73 => array('associate_id' => '18A000197A', 'in_date' => '2023-09-20', 'att_status' => 'p', 'Shift' => 'A', 'remarks' => '', 'Shift Start' => '06:00:00', 'Shift End' => '14:00:00', 'hr_shift_code' => 'U3S', 'night_flag' => '0', 'year' => '2023', 'month' => '9'),
            74 => array('associate_id' => '18A000197A', 'in_date' => '2023-09-21', 'att_status' => 'p', 'Shift' => 'A', 'remarks' => '', 'Shift Start' => '06:00:00', 'Shift End' => '14:00:00', 'hr_shift_code' => 'U3S', 'night_flag' => '0', 'year' => '2023', 'month' => '9'),
            75 => array('associate_id' => '18A000197A', 'in_date' => '2023-09-22', 'att_status' => 'p', 'Shift' => 'A', 'remarks' => '', 'Shift Start' => '06:00:00', 'Shift End' => '14:00:00', 'hr_shift_code' => 'U3S', 'night_flag' => '0', 'year' => '2023', 'month' => '9'),
            76 => array('associate_id' => '18A000197A', 'in_date' => '2023-09-23', 'att_status' => 'p', 'Shift' => 'A', 'remarks' => '', 'Shift Start' => '06:00:00', 'Shift End' => '14:00:00', 'hr_shift_code' => 'U3S', 'night_flag' => '0', 'year' => '2023', 'month' => '9'),
            77 => array('associate_id' => '18A000197A', 'in_date' => '2023-09-24', 'att_status' => 'h', 'Shift' => '', 'remarks' => '', 'Shift Start' => '', 'Shift End' => '', 'hr_shift_code' => 'THREEDA', 'night_flag' => '', 'year' => '2023', 'month' => '9'),
            78 => array('associate_id' => '18A000197A', 'in_date' => '2023-09-25', 'att_status' => 'p', 'Shift' => 'B', 'remarks' => '', 'Shift Start' => '14:00:00', 'Shift End' => '22:00:00', 'hr_shift_code' => 'U3S-1', 'night_flag' => '0', 'year' => '2023', 'month' => '9'),
            79 => array('associate_id' => '18A000197A', 'in_date' => '2023-09-26', 'att_status' => 'p', 'Shift' => 'B', 'remarks' => '', 'Shift Start' => '14:00:00', 'Shift End' => '22:00:00', 'hr_shift_code' => 'U3S-1', 'night_flag' => '0', 'year' => '2023', 'month' => '9'),
            80 => array('associate_id' => '18A000197A', 'in_date' => '2023-09-27', 'att_status' => 'p', 'Shift' => 'B', 'remarks' => '', 'Shift Start' => '14:00:00', 'Shift End' => '22:00:00', 'hr_shift_code' => 'U3S-1', 'night_flag' => '0', 'year' => '2023', 'month' => '9'),
            81 => array('associate_id' => '13D000201A', 'in_date' => '2023-09-01', 'att_status' => 'p', 'Shift' => 'B', 'remarks' => '', 'Shift Start' => '14:00:00', 'Shift End' => '22:00:00', 'hr_shift_code' => 'U3S-1', 'night_flag' => '0', 'year' => '2023', 'month' => '9'),
            82 => array('associate_id' => '13D000201A', 'in_date' => '2023-09-02', 'att_status' => 'p', 'Shift' => 'B', 'remarks' => '', 'Shift Start' => '14:00:00', 'Shift End' => '22:00:00', 'hr_shift_code' => 'U3S-1', 'night_flag' => '0', 'year' => '2023', 'month' => '9'),
            83 => array('associate_id' => '13D000201A', 'in_date' => '2023-09-03', 'att_status' => 'p', 'Shift' => 'B', 'remarks' => '', 'Shift Start' => '14:00:00', 'Shift End' => '22:00:00', 'hr_shift_code' => 'U3S-1', 'night_flag' => '0', 'year' => '2023', 'month' => '9'),
            84 => array('associate_id' => '13D000201A', 'in_date' => '2023-09-04', 'att_status' => 'h', 'Shift' => '', 'remarks' => '', 'Shift Start' => '', 'Shift End' => '', 'hr_shift_code' => 'THREEDA', 'night_flag' => '', 'year' => '2023', 'month' => '9'),
            85 => array('associate_id' => '13D000201A', 'in_date' => '2023-09-05', 'att_status' => 'p', 'Shift' => 'C', 'remarks' => '', 'Shift Start' => '22:00:00', 'Shift End' => '06:00:00', 'hr_shift_code' => 'U3S-2', 'night_flag' => '1', 'year' => '2023', 'month' => '9'),
            86 => array('associate_id' => '13D000201A', 'in_date' => '2023-09-06', 'att_status' => 'p', 'Shift' => 'C', 'remarks' => '', 'Shift Start' => '22:00:00', 'Shift End' => '06:00:00', 'hr_shift_code' => 'U3S-2', 'night_flag' => '1', 'year' => '2023', 'month' => '9'),
            87 => array('associate_id' => '13D000201A', 'in_date' => '2023-09-07', 'att_status' => 'p', 'Shift' => 'C', 'remarks' => '', 'Shift Start' => '22:00:00', 'Shift End' => '06:00:00', 'hr_shift_code' => 'U3S-2', 'night_flag' => '1', 'year' => '2023', 'month' => '9'),
            88 => array('associate_id' => '13D000201A', 'in_date' => '2023-09-08', 'att_status' => 'p', 'Shift' => 'C', 'remarks' => '', 'Shift Start' => '22:00:00', 'Shift End' => '06:00:00', 'hr_shift_code' => 'U3S-2', 'night_flag' => '1', 'year' => '2023', 'month' => '9'),
            89 => array('associate_id' => '13D000201A', 'in_date' => '2023-09-09', 'att_status' => 'p', 'Shift' => 'C', 'remarks' => '', 'Shift Start' => '22:00:00', 'Shift End' => '06:00:00', 'hr_shift_code' => 'U3S-2', 'night_flag' => '1', 'year' => '2023', 'month' => '9'),
            90 => array('associate_id' => '13D000201A', 'in_date' => '2023-09-10', 'att_status' => 'p', 'Shift' => 'C', 'remarks' => '', 'Shift Start' => '22:00:00', 'Shift End' => '06:00:00', 'hr_shift_code' => 'U3S-2', 'night_flag' => '1', 'year' => '2023', 'month' => '9'),
            91 => array('associate_id' => '13D000201A', 'in_date' => '2023-09-11', 'att_status' => 'h', 'Shift' => '', 'remarks' => '', 'Shift Start' => '', 'Shift End' => '', 'hr_shift_code' => 'THREEDA', 'night_flag' => '', 'year' => '2023', 'month' => '9'),
            92 => array('associate_id' => '13D000201A', 'in_date' => '2023-09-12', 'att_status' => 'p', 'Shift' => 'A', 'remarks' => '', 'Shift Start' => '06:00:00', 'Shift End' => '14:00:00', 'hr_shift_code' => 'U3S', 'night_flag' => '0', 'year' => '2023', 'month' => '9'),
            93 => array('associate_id' => '13D000201A', 'in_date' => '2023-09-13', 'att_status' => 'p', 'Shift' => 'A', 'remarks' => '', 'Shift Start' => '06:00:00', 'Shift End' => '14:00:00', 'hr_shift_code' => 'U3S', 'night_flag' => '0', 'year' => '2023', 'month' => '9'),
            94 => array('associate_id' => '13D000201A', 'in_date' => '2023-09-14', 'att_status' => 'p', 'Shift' => 'A', 'remarks' => '', 'Shift Start' => '06:00:00', 'Shift End' => '14:00:00', 'hr_shift_code' => 'U3S', 'night_flag' => '0', 'year' => '2023', 'month' => '9'),
            95 => array('associate_id' => '13D000201A', 'in_date' => '2023-09-15', 'att_status' => 'p', 'Shift' => 'A', 'remarks' => '', 'Shift Start' => '06:00:00', 'Shift End' => '14:00:00', 'hr_shift_code' => 'U3S', 'night_flag' => '0', 'year' => '2023', 'month' => '9'),
            96 => array('associate_id' => '13D000201A', 'in_date' => '2023-09-16', 'att_status' => 'p', 'Shift' => 'A', 'remarks' => '', 'Shift Start' => '06:00:00', 'Shift End' => '14:00:00', 'hr_shift_code' => 'U3S', 'night_flag' => '0', 'year' => '2023', 'month' => '9'),
            97 => array('associate_id' => '13D000201A', 'in_date' => '2023-09-17', 'att_status' => 'p', 'Shift' => 'A', 'remarks' => '', 'Shift Start' => '06:00:00', 'Shift End' => '14:00:00', 'hr_shift_code' => 'U3S', 'night_flag' => '0', 'year' => '2023', 'month' => '9'),
            98 => array('associate_id' => '13D000201A', 'in_date' => '2023-09-18', 'att_status' => 'h', 'Shift' => '', 'remarks' => '', 'Shift Start' => '', 'Shift End' => '', 'hr_shift_code' => 'THREEDA', 'night_flag' => '', 'year' => '2023', 'month' => '9'),
            99 => array('associate_id' => '13D000201A', 'in_date' => '2023-09-19', 'att_status' => 'p', 'Shift' => 'B', 'remarks' => '', 'Shift Start' => '14:00:00', 'Shift End' => '22:00:00', 'hr_shift_code' => 'U3S-1', 'night_flag' => '0', 'year' => '2023', 'month' => '9'),
            100 => array('associate_id' => '13D000201A', 'in_date' => '2023-09-20', 'att_status' => 'p', 'Shift' => 'B', 'remarks' => '', 'Shift Start' => '14:00:00', 'Shift End' => '22:00:00', 'hr_shift_code' => 'U3S-1', 'night_flag' => '0', 'year' => '2023', 'month' => '9'),
            101 => array('associate_id' => '13D000201A', 'in_date' => '2023-09-21', 'att_status' => 'p', 'Shift' => 'B', 'remarks' => '', 'Shift Start' => '14:00:00', 'Shift End' => '22:00:00', 'hr_shift_code' => 'U3S-1', 'night_flag' => '0', 'year' => '2023', 'month' => '9'),
            102 => array('associate_id' => '13D000201A', 'in_date' => '2023-09-22', 'att_status' => 'p', 'Shift' => 'B', 'remarks' => '', 'Shift Start' => '14:00:00', 'Shift End' => '22:00:00', 'hr_shift_code' => 'U3S-1', 'night_flag' => '0', 'year' => '2023', 'month' => '9'),
            103 => array('associate_id' => '13D000201A', 'in_date' => '2023-09-23', 'att_status' => 'p', 'Shift' => 'B', 'remarks' => '', 'Shift Start' => '14:00:00', 'Shift End' => '22:00:00', 'hr_shift_code' => 'U3S-1', 'night_flag' => '0', 'year' => '2023', 'month' => '9'),
            104 => array('associate_id' => '13D000201A', 'in_date' => '2023-09-24', 'att_status' => 'p', 'Shift' => 'B', 'remarks' => '', 'Shift Start' => '14:00:00', 'Shift End' => '22:00:00', 'hr_shift_code' => 'U3S-1', 'night_flag' => '0', 'year' => '2023', 'month' => '9'),
            105 => array('associate_id' => '13D000201A', 'in_date' => '2023-09-25', 'att_status' => 'h', 'Shift' => '', 'remarks' => '', 'Shift Start' => '', 'Shift End' => '', 'hr_shift_code' => 'THREEDA', 'night_flag' => '', 'year' => '2023', 'month' => '9'),
            106 => array('associate_id' => '13D000201A', 'in_date' => '2023-09-26', 'att_status' => 'p', 'Shift' => 'C', 'remarks' => '', 'Shift Start' => '22:00:00', 'Shift End' => '06:00:00', 'hr_shift_code' => 'U3S-2', 'night_flag' => '1', 'year' => '2023', 'month' => '9'),
            107 => array('associate_id' => '13D000201A', 'in_date' => '2023-09-27', 'att_status' => 'p', 'Shift' => 'C', 'remarks' => '', 'Shift Start' => '22:00:00', 'Shift End' => '06:00:00', 'hr_shift_code' => 'U3S-2', 'night_flag' => '1', 'year' => '2023', 'month' => '9'),
            108 => array('associate_id' => '19K000250A', 'in_date' => '2023-09-01', 'att_status' => 'p', 'Shift' => 'C', 'remarks' => '', 'Shift Start' => '22:00:00', 'Shift End' => '06:00:00', 'hr_shift_code' => 'U3S-2', 'night_flag' => '1', 'year' => '2023', 'month' => '9'),
            109 => array('associate_id' => '19K000250A', 'in_date' => '2023-09-02', 'att_status' => 'p', 'Shift' => 'C', 'remarks' => '', 'Shift Start' => '22:00:00', 'Shift End' => '06:00:00', 'hr_shift_code' => 'U3S-2', 'night_flag' => '1', 'year' => '2023', 'month' => '9'),
            110 => array('associate_id' => '19K000250A', 'in_date' => '2023-09-03', 'att_status' => 'p', 'Shift' => 'C', 'remarks' => '', 'Shift Start' => '22:00:00', 'Shift End' => '06:00:00', 'hr_shift_code' => 'U3S-2', 'night_flag' => '1', 'year' => '2023', 'month' => '9'),
            111 => array('associate_id' => '19K000250A', 'in_date' => '2023-09-04', 'att_status' => 'p', 'Shift' => 'C', 'remarks' => '', 'Shift Start' => '22:00:00', 'Shift End' => '06:00:00', 'hr_shift_code' => 'U3S-2', 'night_flag' => '1', 'year' => '2023', 'month' => '9'),
            112 => array('associate_id' => '19K000250A', 'in_date' => '2023-09-05', 'att_status' => 'p', 'Shift' => 'C', 'remarks' => '', 'Shift Start' => '22:00:00', 'Shift End' => '06:00:00', 'hr_shift_code' => 'U3S-2', 'night_flag' => '1', 'year' => '2023', 'month' => '9'),
            113 => array('associate_id' => '19K000250A', 'in_date' => '2023-09-06', 'att_status' => 'p', 'Shift' => 'C', 'remarks' => '', 'Shift Start' => '22:00:00', 'Shift End' => '06:00:00', 'hr_shift_code' => 'U3S-2', 'night_flag' => '1', 'year' => '2023', 'month' => '9'),
            114 => array('associate_id' => '19K000250A', 'in_date' => '2023-09-07', 'att_status' => 'h', 'Shift' => '', 'remarks' => '', 'Shift Start' => '', 'Shift End' => '', 'hr_shift_code' => 'THREEDA', 'night_flag' => '', 'year' => '2023', 'month' => '9'),
            115 => array('associate_id' => '19K000250A', 'in_date' => '2023-09-08', 'att_status' => 'p', 'Shift' => 'A', 'remarks' => '', 'Shift Start' => '06:00:00', 'Shift End' => '14:00:00', 'hr_shift_code' => 'U3S', 'night_flag' => '0', 'year' => '2023', 'month' => '9'),
            116 => array('associate_id' => '19K000250A', 'in_date' => '2023-09-09', 'att_status' => 'p', 'Shift' => 'A', 'remarks' => '', 'Shift Start' => '06:00:00', 'Shift End' => '14:00:00', 'hr_shift_code' => 'U3S', 'night_flag' => '0', 'year' => '2023', 'month' => '9'),
            117 => array('associate_id' => '19K000250A', 'in_date' => '2023-09-10', 'att_status' => 'p', 'Shift' => 'A', 'remarks' => '', 'Shift Start' => '06:00:00', 'Shift End' => '14:00:00', 'hr_shift_code' => 'U3S', 'night_flag' => '0', 'year' => '2023', 'month' => '9'),
            118 => array('associate_id' => '19K000250A', 'in_date' => '2023-09-11', 'att_status' => 'p', 'Shift' => 'A', 'remarks' => '', 'Shift Start' => '06:00:00', 'Shift End' => '14:00:00', 'hr_shift_code' => 'U3S', 'night_flag' => '0', 'year' => '2023', 'month' => '9'),
            119 => array('associate_id' => '19K000250A', 'in_date' => '2023-09-12', 'att_status' => 'p', 'Shift' => 'A', 'remarks' => '', 'Shift Start' => '06:00:00', 'Shift End' => '14:00:00', 'hr_shift_code' => 'U3S', 'night_flag' => '0', 'year' => '2023', 'month' => '9'),
            120 => array('associate_id' => '19K000250A', 'in_date' => '2023-09-13', 'att_status' => 'p', 'Shift' => 'A', 'remarks' => '', 'Shift Start' => '06:00:00', 'Shift End' => '14:00:00', 'hr_shift_code' => 'U3S', 'night_flag' => '0', 'year' => '2023', 'month' => '9'),
            121 => array('associate_id' => '19K000250A', 'in_date' => '2023-09-14', 'att_status' => 'h', 'Shift' => '', 'remarks' => '', 'Shift Start' => '', 'Shift End' => '', 'hr_shift_code' => 'THREEDA', 'night_flag' => '', 'year' => '2023', 'month' => '9'),
            122 => array('associate_id' => '19K000250A', 'in_date' => '2023-09-15', 'att_status' => 'p', 'Shift' => 'B', 'remarks' => '', 'Shift Start' => '14:00:00', 'Shift End' => '22:00:00', 'hr_shift_code' => 'U3S-1', 'night_flag' => '0', 'year' => '2023', 'month' => '9'),
            123 => array('associate_id' => '19K000250A', 'in_date' => '2023-09-16', 'att_status' => 'p', 'Shift' => 'B', 'remarks' => '', 'Shift Start' => '14:00:00', 'Shift End' => '22:00:00', 'hr_shift_code' => 'U3S-1', 'night_flag' => '0', 'year' => '2023', 'month' => '9'),
            124 => array('associate_id' => '19K000250A', 'in_date' => '2023-09-17', 'att_status' => 'p', 'Shift' => 'B', 'remarks' => '', 'Shift Start' => '14:00:00', 'Shift End' => '22:00:00', 'hr_shift_code' => 'U3S-1', 'night_flag' => '0', 'year' => '2023', 'month' => '9'),
            125 => array('associate_id' => '19K000250A', 'in_date' => '2023-09-18', 'att_status' => 'p', 'Shift' => 'B', 'remarks' => '', 'Shift Start' => '14:00:00', 'Shift End' => '22:00:00', 'hr_shift_code' => 'U3S-1', 'night_flag' => '0', 'year' => '2023', 'month' => '9'),
            126 => array('associate_id' => '19K000250A', 'in_date' => '2023-09-19', 'att_status' => 'p', 'Shift' => 'B', 'remarks' => '', 'Shift Start' => '14:00:00', 'Shift End' => '22:00:00', 'hr_shift_code' => 'U3S-1', 'night_flag' => '0', 'year' => '2023', 'month' => '9'),
            127 => array('associate_id' => '19K000250A', 'in_date' => '2023-09-20', 'att_status' => 'p', 'Shift' => 'B', 'remarks' => '', 'Shift Start' => '14:00:00', 'Shift End' => '22:00:00', 'hr_shift_code' => 'U3S-1', 'night_flag' => '0', 'year' => '2023', 'month' => '9'),
            128 => array('associate_id' => '19K000250A', 'in_date' => '2023-09-21', 'att_status' => 'h', 'Shift' => '', 'remarks' => '', 'Shift Start' => '', 'Shift End' => '', 'hr_shift_code' => 'THREEDA', 'night_flag' => '', 'year' => '2023', 'month' => '9'),
            129 => array('associate_id' => '19K000250A', 'in_date' => '2023-09-22', 'att_status' => 'p', 'Shift' => 'C', 'remarks' => '', 'Shift Start' => '22:00:00', 'Shift End' => '06:00:00', 'hr_shift_code' => 'U3S-2', 'night_flag' => '1', 'year' => '2023', 'month' => '9'),
            130 => array('associate_id' => '19K000250A', 'in_date' => '2023-09-23', 'att_status' => 'p', 'Shift' => 'C', 'remarks' => '', 'Shift Start' => '22:00:00', 'Shift End' => '06:00:00', 'hr_shift_code' => 'U3S-2', 'night_flag' => '1', 'year' => '2023', 'month' => '9'),
            131 => array('associate_id' => '19K000250A', 'in_date' => '2023-09-24', 'att_status' => 'p', 'Shift' => 'C', 'remarks' => '', 'Shift Start' => '22:00:00', 'Shift End' => '06:00:00', 'hr_shift_code' => 'U3S-2', 'night_flag' => '1', 'year' => '2023', 'month' => '9'),
            132 => array('associate_id' => '19K000250A', 'in_date' => '2023-09-25', 'att_status' => 'p', 'Shift' => 'C', 'remarks' => '', 'Shift Start' => '22:00:00', 'Shift End' => '06:00:00', 'hr_shift_code' => 'U3S-2', 'night_flag' => '1', 'year' => '2023', 'month' => '9'),
            133 => array('associate_id' => '19K000250A', 'in_date' => '2023-09-26', 'att_status' => 'p', 'Shift' => 'C', 'remarks' => '', 'Shift Start' => '22:00:00', 'Shift End' => '06:00:00', 'hr_shift_code' => 'U3S-2', 'night_flag' => '1', 'year' => '2023', 'month' => '9'),
            134 => array('associate_id' => '19K000250A', 'in_date' => '2023-09-27', 'att_status' => 'p', 'Shift' => 'C', 'remarks' => '', 'Shift Start' => '22:00:00', 'Shift End' => '06:00:00', 'hr_shift_code' => 'U3S-2', 'night_flag' => '1', 'year' => '2023', 'month' => '9'),
            135 => array('associate_id' => '19K000469A', 'in_date' => '2023-09-01', 'att_status' => 'h', 'Shift' => '', 'remarks' => '', 'Shift Start' => '', 'Shift End' => '', 'hr_shift_code' => 'THREEDA', 'night_flag' => '', 'year' => '2023', 'month' => '9'),
            136 => array('associate_id' => '19K000469A', 'in_date' => '2023-09-02', 'att_status' => 'p', 'Shift' => 'B', 'remarks' => '', 'Shift Start' => '14:00:00', 'Shift End' => '22:00:00', 'hr_shift_code' => 'U3S-1', 'night_flag' => '0', 'year' => '2023', 'month' => '9'),
            137 => array('associate_id' => '19K000469A', 'in_date' => '2023-09-03', 'att_status' => 'p', 'Shift' => 'B', 'remarks' => '', 'Shift Start' => '14:00:00', 'Shift End' => '22:00:00', 'hr_shift_code' => 'U3S-1', 'night_flag' => '0', 'year' => '2023', 'month' => '9'),
            138 => array('associate_id' => '19K000469A', 'in_date' => '2023-09-04', 'att_status' => 'p', 'Shift' => 'B', 'remarks' => '', 'Shift Start' => '14:00:00', 'Shift End' => '22:00:00', 'hr_shift_code' => 'U3S-1', 'night_flag' => '0', 'year' => '2023', 'month' => '9'),
            139 => array('associate_id' => '19K000469A', 'in_date' => '2023-09-05', 'att_status' => 'p', 'Shift' => 'B', 'remarks' => '', 'Shift Start' => '14:00:00', 'Shift End' => '22:00:00', 'hr_shift_code' => 'U3S-1', 'night_flag' => '0', 'year' => '2023', 'month' => '9'),
            140 => array('associate_id' => '19K000469A', 'in_date' => '2023-09-06', 'att_status' => 'p', 'Shift' => 'B', 'remarks' => '', 'Shift Start' => '14:00:00', 'Shift End' => '22:00:00', 'hr_shift_code' => 'U3S-1', 'night_flag' => '0', 'year' => '2023', 'month' => '9'),
            141 => array('associate_id' => '19K000469A', 'in_date' => '2023-09-07', 'att_status' => 'p', 'Shift' => 'B', 'remarks' => '', 'Shift Start' => '14:00:00', 'Shift End' => '22:00:00', 'hr_shift_code' => 'U3S-1', 'night_flag' => '0', 'year' => '2023', 'month' => '9'),
            142 => array('associate_id' => '19K000469A', 'in_date' => '2023-09-08', 'att_status' => 'h', 'Shift' => '', 'remarks' => '', 'Shift Start' => '', 'Shift End' => '', 'hr_shift_code' => 'THREEDA', 'night_flag' => '', 'year' => '2023', 'month' => '9'),
            143 => array('associate_id' => '19K000469A', 'in_date' => '2023-09-09', 'att_status' => 'p', 'Shift' => 'C', 'remarks' => '', 'Shift Start' => '22:00:00', 'Shift End' => '06:00:00', 'hr_shift_code' => 'U3S-2', 'night_flag' => '1', 'year' => '2023', 'month' => '9'),
            144 => array('associate_id' => '19K000469A', 'in_date' => '2023-09-10', 'att_status' => 'p', 'Shift' => 'C', 'remarks' => '', 'Shift Start' => '22:00:00', 'Shift End' => '06:00:00', 'hr_shift_code' => 'U3S-2', 'night_flag' => '1', 'year' => '2023', 'month' => '9'),
            145 => array('associate_id' => '19K000469A', 'in_date' => '2023-09-11', 'att_status' => 'p', 'Shift' => 'C', 'remarks' => '', 'Shift Start' => '22:00:00', 'Shift End' => '06:00:00', 'hr_shift_code' => 'U3S-2', 'night_flag' => '1', 'year' => '2023', 'month' => '9'),
            146 => array('associate_id' => '19K000469A', 'in_date' => '2023-09-12', 'att_status' => 'p', 'Shift' => 'C', 'remarks' => '', 'Shift Start' => '22:00:00', 'Shift End' => '06:00:00', 'hr_shift_code' => 'U3S-2', 'night_flag' => '1', 'year' => '2023', 'month' => '9'),
            147 => array('associate_id' => '19K000469A', 'in_date' => '2023-09-13', 'att_status' => 'p', 'Shift' => 'C', 'remarks' => '', 'Shift Start' => '22:00:00', 'Shift End' => '06:00:00', 'hr_shift_code' => 'U3S-2', 'night_flag' => '1', 'year' => '2023', 'month' => '9'),
            148 => array('associate_id' => '19K000469A', 'in_date' => '2023-09-14', 'att_status' => 'p', 'Shift' => 'C', 'remarks' => '', 'Shift Start' => '22:00:00', 'Shift End' => '06:00:00', 'hr_shift_code' => 'U3S-2', 'night_flag' => '1', 'year' => '2023', 'month' => '9'),
            149 => array('associate_id' => '19K000469A', 'in_date' => '2023-09-15', 'att_status' => 'h', 'Shift' => '', 'remarks' => '', 'Shift Start' => '', 'Shift End' => '', 'hr_shift_code' => 'THREEDA', 'night_flag' => '', 'year' => '2023', 'month' => '9'),
            150 => array('associate_id' => '19K000469A', 'in_date' => '2023-09-16', 'att_status' => 'p', 'Shift' => 'A', 'remarks' => '', 'Shift Start' => '06:00:00', 'Shift End' => '14:00:00', 'hr_shift_code' => 'U3S', 'night_flag' => '0', 'year' => '2023', 'month' => '9'),
            151 => array('associate_id' => '19K000469A', 'in_date' => '2023-09-17', 'att_status' => 'p', 'Shift' => 'A', 'remarks' => '', 'Shift Start' => '06:00:00', 'Shift End' => '14:00:00', 'hr_shift_code' => 'U3S', 'night_flag' => '0', 'year' => '2023', 'month' => '9'),
            152 => array('associate_id' => '19K000469A', 'in_date' => '2023-09-18', 'att_status' => 'p', 'Shift' => 'A', 'remarks' => '', 'Shift Start' => '06:00:00', 'Shift End' => '14:00:00', 'hr_shift_code' => 'U3S', 'night_flag' => '0', 'year' => '2023', 'month' => '9'),
            153 => array('associate_id' => '19K000469A', 'in_date' => '2023-09-19', 'att_status' => 'p', 'Shift' => 'A', 'remarks' => '', 'Shift Start' => '06:00:00', 'Shift End' => '14:00:00', 'hr_shift_code' => 'U3S', 'night_flag' => '0', 'year' => '2023', 'month' => '9'),
            154 => array('associate_id' => '19K000469A', 'in_date' => '2023-09-20', 'att_status' => 'p', 'Shift' => 'A', 'remarks' => '', 'Shift Start' => '06:00:00', 'Shift End' => '14:00:00', 'hr_shift_code' => 'U3S', 'night_flag' => '0', 'year' => '2023', 'month' => '9'),
            155 => array('associate_id' => '19K000469A', 'in_date' => '2023-09-21', 'att_status' => 'p', 'Shift' => 'A', 'remarks' => '', 'Shift Start' => '06:00:00', 'Shift End' => '14:00:00', 'hr_shift_code' => 'U3S', 'night_flag' => '0', 'year' => '2023', 'month' => '9'),
            156 => array('associate_id' => '19K000469A', 'in_date' => '2023-09-22', 'att_status' => 'h', 'Shift' => '', 'remarks' => '', 'Shift Start' => '', 'Shift End' => '', 'hr_shift_code' => 'THREEDA', 'night_flag' => '', 'year' => '2023', 'month' => '9'),
            157 => array('associate_id' => '19K000469A', 'in_date' => '2023-09-23', 'att_status' => 'p', 'Shift' => 'B', 'remarks' => '', 'Shift Start' => '14:00:00', 'Shift End' => '22:00:00', 'hr_shift_code' => 'U3S-1', 'night_flag' => '0', 'year' => '2023', 'month' => '9'),
            158 => array('associate_id' => '19K000469A', 'in_date' => '2023-09-24', 'att_status' => 'p', 'Shift' => 'B', 'remarks' => '', 'Shift Start' => '14:00:00', 'Shift End' => '22:00:00', 'hr_shift_code' => 'U3S-1', 'night_flag' => '0', 'year' => '2023', 'month' => '9'),
            159 => array('associate_id' => '19K000469A', 'in_date' => '2023-09-25', 'att_status' => 'p', 'Shift' => 'B', 'remarks' => '', 'Shift Start' => '14:00:00', 'Shift End' => '22:00:00', 'hr_shift_code' => 'U3S-1', 'night_flag' => '0', 'year' => '2023', 'month' => '9'),
            160 => array('associate_id' => '19K000469A', 'in_date' => '2023-09-26', 'att_status' => 'p', 'Shift' => 'B', 'remarks' => '', 'Shift Start' => '14:00:00', 'Shift End' => '22:00:00', 'hr_shift_code' => 'U3S-1', 'night_flag' => '0', 'year' => '2023', 'month' => '9'),
            161 => array('associate_id' => '19K000469A', 'in_date' => '2023-09-27', 'att_status' => 'p', 'Shift' => 'B', 'remarks' => '', 'Shift Start' => '14:00:00', 'Shift End' => '22:00:00', 'hr_shift_code' => 'U3S-1', 'night_flag' => '0', 'year' => '2023', 'month' => '9'),
            162 => array('associate_id' => '21F000607A', 'in_date' => '2023-09-01', 'att_status' => 'l', 'Shift' => 'C', 'remarks' => 'Sick', 'Shift Start' => '22:00:00', 'Shift End' => '06:00:00', 'hr_shift_code' => 'U3S-2', 'night_flag' => '1', 'year' => '2023', 'month' => '9'),
            163 => array('associate_id' => '21F000607A', 'in_date' => '2023-09-02', 'att_status' => 'p', 'Shift' => 'C', 'remarks' => '', 'Shift Start' => '22:00:00', 'Shift End' => '06:00:00', 'hr_shift_code' => 'U3S-2', 'night_flag' => '1', 'year' => '2023', 'month' => '9'),
            164 => array('associate_id' => '21F000607A', 'in_date' => '2023-09-03', 'att_status' => 'p', 'Shift' => 'C', 'remarks' => '', 'Shift Start' => '22:00:00', 'Shift End' => '06:00:00', 'hr_shift_code' => 'U3S-2', 'night_flag' => '1', 'year' => '2023', 'month' => '9'),
            165 => array('associate_id' => '21F000607A', 'in_date' => '2023-09-04', 'att_status' => 'p', 'Shift' => 'C', 'remarks' => '', 'Shift Start' => '22:00:00', 'Shift End' => '06:00:00', 'hr_shift_code' => 'U3S-2', 'night_flag' => '1', 'year' => '2023', 'month' => '9'),
            166 => array('associate_id' => '21F000607A', 'in_date' => '2023-09-05', 'att_status' => 'p', 'Shift' => 'C', 'remarks' => '', 'Shift Start' => '22:00:00', 'Shift End' => '06:00:00', 'hr_shift_code' => 'U3S-2', 'night_flag' => '1', 'year' => '2023', 'month' => '9'),
            167 => array('associate_id' => '21F000607A', 'in_date' => '2023-09-06', 'att_status' => 'p', 'Shift' => 'C', 'remarks' => '', 'Shift Start' => '22:00:00', 'Shift End' => '06:00:00', 'hr_shift_code' => 'U3S-2', 'night_flag' => '1', 'year' => '2023', 'month' => '9'),
            168 => array('associate_id' => '21F000607A', 'in_date' => '2023-09-07', 'att_status' => 'h', 'Shift' => '', 'remarks' => '', 'Shift Start' => '', 'Shift End' => '', 'hr_shift_code' => 'THREEDA', 'night_flag' => '', 'year' => '2023', 'month' => '9'),
            169 => array('associate_id' => '21F000607A', 'in_date' => '2023-09-08', 'att_status' => 'p', 'Shift' => 'A', 'remarks' => '', 'Shift Start' => '06:00:00', 'Shift End' => '14:00:00', 'hr_shift_code' => 'U3S', 'night_flag' => '0', 'year' => '2023', 'month' => '9'),
            170 => array('associate_id' => '21F000607A', 'in_date' => '2023-09-09', 'att_status' => 'p', 'Shift' => 'A', 'remarks' => '', 'Shift Start' => '06:00:00', 'Shift End' => '14:00:00', 'hr_shift_code' => 'U3S', 'night_flag' => '0', 'year' => '2023', 'month' => '9'),
            171 => array('associate_id' => '21F000607A', 'in_date' => '2023-09-10', 'att_status' => 'p', 'Shift' => 'A', 'remarks' => '', 'Shift Start' => '06:00:00', 'Shift End' => '14:00:00', 'hr_shift_code' => 'U3S', 'night_flag' => '0', 'year' => '2023', 'month' => '9'),
            172 => array('associate_id' => '21F000607A', 'in_date' => '2023-09-11', 'att_status' => 'p', 'Shift' => 'A', 'remarks' => '', 'Shift Start' => '06:00:00', 'Shift End' => '14:00:00', 'hr_shift_code' => 'U3S', 'night_flag' => '0', 'year' => '2023', 'month' => '9'),
            173 => array('associate_id' => '21F000607A', 'in_date' => '2023-09-12', 'att_status' => 'p', 'Shift' => 'A', 'remarks' => '', 'Shift Start' => '06:00:00', 'Shift End' => '14:00:00', 'hr_shift_code' => 'U3S', 'night_flag' => '0', 'year' => '2023', 'month' => '9'),
            174 => array('associate_id' => '21F000607A', 'in_date' => '2023-09-13', 'att_status' => 'p', 'Shift' => 'A', 'remarks' => '', 'Shift Start' => '06:00:00', 'Shift End' => '14:00:00', 'hr_shift_code' => 'U3S', 'night_flag' => '0', 'year' => '2023', 'month' => '9'),
            175 => array('associate_id' => '21F000607A', 'in_date' => '2023-09-14', 'att_status' => 'h', 'Shift' => '', 'remarks' => '', 'Shift Start' => '', 'Shift End' => '', 'hr_shift_code' => 'THREEDA', 'night_flag' => '', 'year' => '2023', 'month' => '9'),
            176 => array('associate_id' => '21F000607A', 'in_date' => '2023-09-15', 'att_status' => 'p', 'Shift' => 'B', 'remarks' => '', 'Shift Start' => '14:00:00', 'Shift End' => '22:00:00', 'hr_shift_code' => 'U3S-1', 'night_flag' => '0', 'year' => '2023', 'month' => '9'),
            177 => array('associate_id' => '21F000607A', 'in_date' => '2023-09-16', 'att_status' => 'p', 'Shift' => 'B', 'remarks' => '', 'Shift Start' => '14:00:00', 'Shift End' => '22:00:00', 'hr_shift_code' => 'U3S-1', 'night_flag' => '0', 'year' => '2023', 'month' => '9'),
            178 => array('associate_id' => '21F000607A', 'in_date' => '2023-09-17', 'att_status' => 'p', 'Shift' => 'B', 'remarks' => '', 'Shift Start' => '14:00:00', 'Shift End' => '22:00:00', 'hr_shift_code' => 'U3S-1', 'night_flag' => '0', 'year' => '2023', 'month' => '9'),
            179 => array('associate_id' => '21F000607A', 'in_date' => '2023-09-18', 'att_status' => 'p', 'Shift' => 'B', 'remarks' => '', 'Shift Start' => '14:00:00', 'Shift End' => '22:00:00', 'hr_shift_code' => 'U3S-1', 'night_flag' => '0', 'year' => '2023', 'month' => '9'),
            180 => array('associate_id' => '21F000607A', 'in_date' => '2023-09-19', 'att_status' => 'p', 'Shift' => 'B', 'remarks' => '', 'Shift Start' => '14:00:00', 'Shift End' => '22:00:00', 'hr_shift_code' => 'U3S-1', 'night_flag' => '0', 'year' => '2023', 'month' => '9'),
            181 => array('associate_id' => '21F000607A', 'in_date' => '2023-09-20', 'att_status' => 'p', 'Shift' => 'B', 'remarks' => '', 'Shift Start' => '14:00:00', 'Shift End' => '22:00:00', 'hr_shift_code' => 'U3S-1', 'night_flag' => '0', 'year' => '2023', 'month' => '9'),
            182 => array('associate_id' => '21F000607A', 'in_date' => '2023-09-21', 'att_status' => 'h', 'Shift' => '', 'remarks' => '', 'Shift Start' => '', 'Shift End' => '', 'hr_shift_code' => 'THREEDA', 'night_flag' => '', 'year' => '2023', 'month' => '9'),
            183 => array('associate_id' => '21F000607A', 'in_date' => '2023-09-22', 'att_status' => 'p', 'Shift' => 'C', 'remarks' => '', 'Shift Start' => '22:00:00', 'Shift End' => '06:00:00', 'hr_shift_code' => 'U3S-2', 'night_flag' => '1', 'year' => '2023', 'month' => '9'),
            184 => array('associate_id' => '21F000607A', 'in_date' => '2023-09-23', 'att_status' => 'p', 'Shift' => 'C', 'remarks' => '', 'Shift Start' => '22:00:00', 'Shift End' => '06:00:00', 'hr_shift_code' => 'U3S-2', 'night_flag' => '1', 'year' => '2023', 'month' => '9'),
            185 => array('associate_id' => '21F000607A', 'in_date' => '2023-09-24', 'att_status' => 'p', 'Shift' => 'C', 'remarks' => '', 'Shift Start' => '22:00:00', 'Shift End' => '06:00:00', 'hr_shift_code' => 'U3S-2', 'night_flag' => '1', 'year' => '2023', 'month' => '9'),
            186 => array('associate_id' => '21F000607A', 'in_date' => '2023-09-25', 'att_status' => 'p', 'Shift' => 'C', 'remarks' => '', 'Shift Start' => '22:00:00', 'Shift End' => '06:00:00', 'hr_shift_code' => 'U3S-2', 'night_flag' => '1', 'year' => '2023', 'month' => '9'),
            187 => array('associate_id' => '21F000607A', 'in_date' => '2023-09-26', 'att_status' => 'p', 'Shift' => 'C', 'remarks' => '', 'Shift Start' => '22:00:00', 'Shift End' => '06:00:00', 'hr_shift_code' => 'U3S-2', 'night_flag' => '1', 'year' => '2023', 'month' => '9'),
            188 => array('associate_id' => '21F000607A', 'in_date' => '2023-09-27', 'att_status' => 'p', 'Shift' => 'C', 'remarks' => '', 'Shift Start' => '22:00:00', 'Shift End' => '06:00:00', 'hr_shift_code' => 'U3S-2', 'night_flag' => '1', 'year' => '2023', 'month' => '9'),
            189 => array('associate_id' => '21F000608A', 'in_date' => '2023-09-01', 'att_status' => 'p', 'Shift' => 'C', 'remarks' => '', 'Shift Start' => '22:00:00', 'Shift End' => '06:00:00', 'hr_shift_code' => 'U3S-2', 'night_flag' => '1', 'year' => '2023', 'month' => '9'),
            190 => array('associate_id' => '21F000608A', 'in_date' => '2023-09-02', 'att_status' => 'h', 'Shift' => '', 'remarks' => '', 'Shift Start' => '', 'Shift End' => '', 'hr_shift_code' => 'THREEDA', 'night_flag' => '', 'year' => '2023', 'month' => '9'),
            191 => array('associate_id' => '21F000608A', 'in_date' => '2023-09-03', 'att_status' => 'p', 'Shift' => 'A', 'remarks' => '', 'Shift Start' => '06:00:00', 'Shift End' => '14:00:00', 'hr_shift_code' => 'U3S', 'night_flag' => '0', 'year' => '2023', 'month' => '9'),
            192 => array('associate_id' => '21F000608A', 'in_date' => '2023-09-04', 'att_status' => 'p', 'Shift' => 'A', 'remarks' => '', 'Shift Start' => '06:00:00', 'Shift End' => '14:00:00', 'hr_shift_code' => 'U3S', 'night_flag' => '0', 'year' => '2023', 'month' => '9'),
            193 => array('associate_id' => '21F000608A', 'in_date' => '2023-09-05', 'att_status' => 'p', 'Shift' => 'A', 'remarks' => '', 'Shift Start' => '06:00:00', 'Shift End' => '14:00:00', 'hr_shift_code' => 'U3S', 'night_flag' => '0', 'year' => '2023', 'month' => '9'),
            194 => array('associate_id' => '21F000608A', 'in_date' => '2023-09-06', 'att_status' => 'p', 'Shift' => 'A', 'remarks' => '', 'Shift Start' => '06:00:00', 'Shift End' => '14:00:00', 'hr_shift_code' => 'U3S', 'night_flag' => '0', 'year' => '2023', 'month' => '9'),
            195 => array('associate_id' => '21F000608A', 'in_date' => '2023-09-07', 'att_status' => 'p', 'Shift' => 'A', 'remarks' => '', 'Shift Start' => '06:00:00', 'Shift End' => '14:00:00', 'hr_shift_code' => 'U3S', 'night_flag' => '0', 'year' => '2023', 'month' => '9'),
            196 => array('associate_id' => '21F000608A', 'in_date' => '2023-09-08', 'att_status' => 'p', 'Shift' => 'A', 'remarks' => '', 'Shift Start' => '06:00:00', 'Shift End' => '14:00:00', 'hr_shift_code' => 'U3S', 'night_flag' => '0', 'year' => '2023', 'month' => '9'),
            197 => array('associate_id' => '21F000608A', 'in_date' => '2023-09-09', 'att_status' => 'h', 'Shift' => '', 'remarks' => '', 'Shift Start' => '', 'Shift End' => '', 'hr_shift_code' => 'THREEDA', 'night_flag' => '', 'year' => '2023', 'month' => '9'),
            198 => array('associate_id' => '21F000608A', 'in_date' => '2023-09-10', 'att_status' => 'p', 'Shift' => 'B', 'remarks' => '', 'Shift Start' => '14:00:00', 'Shift End' => '22:00:00', 'hr_shift_code' => 'U3S-1', 'night_flag' => '0', 'year' => '2023', 'month' => '9'),
            199 => array('associate_id' => '21F000608A', 'in_date' => '2023-09-11', 'att_status' => 'p', 'Shift' => 'B', 'remarks' => '', 'Shift Start' => '14:00:00', 'Shift End' => '22:00:00', 'hr_shift_code' => 'U3S-1', 'night_flag' => '0', 'year' => '2023', 'month' => '9'),
            200 => array('associate_id' => '21F000608A', 'in_date' => '2023-09-12', 'att_status' => 'p', 'Shift' => 'B', 'remarks' => '', 'Shift Start' => '14:00:00', 'Shift End' => '22:00:00', 'hr_shift_code' => 'U3S-1', 'night_flag' => '0', 'year' => '2023', 'month' => '9'),
            201 => array('associate_id' => '21F000608A', 'in_date' => '2023-09-13', 'att_status' => 'p', 'Shift' => 'B', 'remarks' => '', 'Shift Start' => '14:00:00', 'Shift End' => '22:00:00', 'hr_shift_code' => 'U3S-1', 'night_flag' => '0', 'year' => '2023', 'month' => '9'),
            202 => array('associate_id' => '21F000608A', 'in_date' => '2023-09-14', 'att_status' => 'p', 'Shift' => 'B', 'remarks' => '', 'Shift Start' => '14:00:00', 'Shift End' => '22:00:00', 'hr_shift_code' => 'U3S-1', 'night_flag' => '0', 'year' => '2023', 'month' => '9'),
            203 => array('associate_id' => '21F000608A', 'in_date' => '2023-09-15', 'att_status' => 'p', 'Shift' => 'B', 'remarks' => '', 'Shift Start' => '14:00:00', 'Shift End' => '22:00:00', 'hr_shift_code' => 'U3S-1', 'night_flag' => '0', 'year' => '2023', 'month' => '9'),
            204 => array('associate_id' => '21F000608A', 'in_date' => '2023-09-16', 'att_status' => 'h', 'Shift' => '', 'remarks' => '', 'Shift Start' => '', 'Shift End' => '', 'hr_shift_code' => 'THREEDA', 'night_flag' => '', 'year' => '2023', 'month' => '9'),
            205 => array('associate_id' => '21F000608A', 'in_date' => '2023-09-17', 'att_status' => 'p', 'Shift' => 'C', 'remarks' => '', 'Shift Start' => '22:00:00', 'Shift End' => '06:00:00', 'hr_shift_code' => 'U3S-2', 'night_flag' => '1', 'year' => '2023', 'month' => '9'),
            206 => array('associate_id' => '21F000608A', 'in_date' => '2023-09-18', 'att_status' => 'p', 'Shift' => 'C', 'remarks' => '', 'Shift Start' => '22:00:00', 'Shift End' => '06:00:00', 'hr_shift_code' => 'U3S-2', 'night_flag' => '1', 'year' => '2023', 'month' => '9'),
            207 => array('associate_id' => '21F000608A', 'in_date' => '2023-09-19', 'att_status' => 'p', 'Shift' => 'C', 'remarks' => '', 'Shift Start' => '22:00:00', 'Shift End' => '06:00:00', 'hr_shift_code' => 'U3S-2', 'night_flag' => '1', 'year' => '2023', 'month' => '9'),
            208 => array('associate_id' => '21F000608A', 'in_date' => '2023-09-20', 'att_status' => 'p', 'Shift' => 'C', 'remarks' => '', 'Shift Start' => '22:00:00', 'Shift End' => '06:00:00', 'hr_shift_code' => 'U3S-2', 'night_flag' => '1', 'year' => '2023', 'month' => '9'),
            209 => array('associate_id' => '21F000608A', 'in_date' => '2023-09-21', 'att_status' => 'p', 'Shift' => 'C', 'remarks' => '', 'Shift Start' => '22:00:00', 'Shift End' => '06:00:00', 'hr_shift_code' => 'U3S-2', 'night_flag' => '1', 'year' => '2023', 'month' => '9'),
            210 => array('associate_id' => '21F000608A', 'in_date' => '2023-09-22', 'att_status' => 'p', 'Shift' => 'C', 'remarks' => '', 'Shift Start' => '22:00:00', 'Shift End' => '06:00:00', 'hr_shift_code' => 'U3S-2', 'night_flag' => '1', 'year' => '2023', 'month' => '9'),
            211 => array('associate_id' => '21F000608A', 'in_date' => '2023-09-23', 'att_status' => 'h', 'Shift' => '', 'remarks' => '', 'Shift Start' => '', 'Shift End' => '', 'hr_shift_code' => 'THREEDA', 'night_flag' => '', 'year' => '2023', 'month' => '9'),
            212 => array('associate_id' => '21F000608A', 'in_date' => '2023-09-24', 'att_status' => 'p', 'Shift' => 'A', 'remarks' => '', 'Shift Start' => '06:00:00', 'Shift End' => '14:00:00', 'hr_shift_code' => 'U3S', 'night_flag' => '0', 'year' => '2023', 'month' => '9'),
            213 => array('associate_id' => '21F000608A', 'in_date' => '2023-09-25', 'att_status' => 'p', 'Shift' => 'A', 'remarks' => '', 'Shift Start' => '06:00:00', 'Shift End' => '14:00:00', 'hr_shift_code' => 'U3S', 'night_flag' => '0', 'year' => '2023', 'month' => '9'),
            214 => array('associate_id' => '21F000608A', 'in_date' => '2023-09-26', 'att_status' => 'p', 'Shift' => 'A', 'remarks' => '', 'Shift Start' => '06:00:00', 'Shift End' => '14:00:00', 'hr_shift_code' => 'U3S', 'night_flag' => '0', 'year' => '2023', 'month' => '9'),
            215 => array('associate_id' => '21F000608A', 'in_date' => '2023-09-27', 'att_status' => 'p', 'Shift' => 'A', 'remarks' => '', 'Shift Start' => '06:00:00', 'Shift End' => '14:00:00', 'hr_shift_code' => 'U3S', 'night_flag' => '0', 'year' => '2023', 'month' => '9'),
            216 => array('associate_id' => '21F000618A', 'in_date' => '2023-09-01', 'att_status' => 'p', 'Shift' => 'A', 'remarks' => '', 'Shift Start' => '06:00:00', 'Shift End' => '14:00:00', 'hr_shift_code' => 'U3S', 'night_flag' => '0', 'year' => '2023', 'month' => '9'),
            217 => array('associate_id' => '21F000618A', 'in_date' => '2023-09-02', 'att_status' => 'p', 'Shift' => 'A', 'remarks' => '', 'Shift Start' => '06:00:00', 'Shift End' => '14:00:00', 'hr_shift_code' => 'U3S', 'night_flag' => '0', 'year' => '2023', 'month' => '9'),
            218 => array('associate_id' => '21F000618A', 'in_date' => '2023-09-03', 'att_status' => 'p', 'Shift' => 'A', 'remarks' => '', 'Shift Start' => '06:00:00', 'Shift End' => '14:00:00', 'hr_shift_code' => 'U3S', 'night_flag' => '0', 'year' => '2023', 'month' => '9'),
            219 => array('associate_id' => '21F000618A', 'in_date' => '2023-09-04', 'att_status' => 'p', 'Shift' => 'A', 'remarks' => '', 'Shift Start' => '06:00:00', 'Shift End' => '14:00:00', 'hr_shift_code' => 'U3S', 'night_flag' => '0', 'year' => '2023', 'month' => '9'),
            220 => array('associate_id' => '21F000618A', 'in_date' => '2023-09-05', 'att_status' => 'p', 'Shift' => 'A', 'remarks' => '', 'Shift Start' => '06:00:00', 'Shift End' => '14:00:00', 'hr_shift_code' => 'U3S', 'night_flag' => '0', 'year' => '2023', 'month' => '9'),
            221 => array('associate_id' => '21F000618A', 'in_date' => '2023-09-06', 'att_status' => 'h', 'Shift' => '', 'remarks' => '', 'Shift Start' => '', 'Shift End' => '', 'hr_shift_code' => 'THREEDA', 'night_flag' => '', 'year' => '2023', 'month' => '9'),
            222 => array('associate_id' => '21F000618A', 'in_date' => '2023-09-07', 'att_status' => 'p', 'Shift' => 'B', 'remarks' => '', 'Shift Start' => '14:00:00', 'Shift End' => '22:00:00', 'hr_shift_code' => 'U3S-1', 'night_flag' => '0', 'year' => '2023', 'month' => '9'),
            223 => array('associate_id' => '21F000618A', 'in_date' => '2023-09-08', 'att_status' => 'p', 'Shift' => 'B', 'remarks' => '', 'Shift Start' => '14:00:00', 'Shift End' => '22:00:00', 'hr_shift_code' => 'U3S-1', 'night_flag' => '0', 'year' => '2023', 'month' => '9'),
            224 => array('associate_id' => '21F000618A', 'in_date' => '2023-09-09', 'att_status' => 'p', 'Shift' => 'B', 'remarks' => '', 'Shift Start' => '14:00:00', 'Shift End' => '22:00:00', 'hr_shift_code' => 'U3S-1', 'night_flag' => '0', 'year' => '2023', 'month' => '9'),
            225 => array('associate_id' => '21F000618A', 'in_date' => '2023-09-10', 'att_status' => 'p', 'Shift' => 'B', 'remarks' => '', 'Shift Start' => '14:00:00', 'Shift End' => '22:00:00', 'hr_shift_code' => 'U3S-1', 'night_flag' => '0', 'year' => '2023', 'month' => '9'),
            226 => array('associate_id' => '21F000618A', 'in_date' => '2023-09-11', 'att_status' => 'p', 'Shift' => 'B', 'remarks' => '', 'Shift Start' => '14:00:00', 'Shift End' => '22:00:00', 'hr_shift_code' => 'U3S-1', 'night_flag' => '0', 'year' => '2023', 'month' => '9'),
            227 => array('associate_id' => '21F000618A', 'in_date' => '2023-09-12', 'att_status' => 'p', 'Shift' => 'B', 'remarks' => '', 'Shift Start' => '14:00:00', 'Shift End' => '22:00:00', 'hr_shift_code' => 'U3S-1', 'night_flag' => '0', 'year' => '2023', 'month' => '9'),
            228 => array('associate_id' => '21F000618A', 'in_date' => '2023-09-13', 'att_status' => 'h', 'Shift' => '', 'remarks' => '', 'Shift Start' => '', 'Shift End' => '', 'hr_shift_code' => 'THREEDA', 'night_flag' => '', 'year' => '2023', 'month' => '9'),
            229 => array('associate_id' => '21F000618A', 'in_date' => '2023-09-14', 'att_status' => 'p', 'Shift' => 'C', 'remarks' => '', 'Shift Start' => '22:00:00', 'Shift End' => '06:00:00', 'hr_shift_code' => 'U3S-2', 'night_flag' => '1', 'year' => '2023', 'month' => '9'),
            230 => array('associate_id' => '21F000618A', 'in_date' => '2023-09-15', 'att_status' => 'p', 'Shift' => 'C', 'remarks' => '', 'Shift Start' => '22:00:00', 'Shift End' => '06:00:00', 'hr_shift_code' => 'U3S-2', 'night_flag' => '1', 'year' => '2023', 'month' => '9'),
            231 => array('associate_id' => '21F000618A', 'in_date' => '2023-09-16', 'att_status' => 'p', 'Shift' => 'C', 'remarks' => '', 'Shift Start' => '22:00:00', 'Shift End' => '06:00:00', 'hr_shift_code' => 'U3S-2', 'night_flag' => '1', 'year' => '2023', 'month' => '9'),
            232 => array('associate_id' => '21F000618A', 'in_date' => '2023-09-17', 'att_status' => 'p', 'Shift' => 'C', 'remarks' => '', 'Shift Start' => '22:00:00', 'Shift End' => '06:00:00', 'hr_shift_code' => 'U3S-2', 'night_flag' => '1', 'year' => '2023', 'month' => '9'),
            233 => array('associate_id' => '21F000618A', 'in_date' => '2023-09-18', 'att_status' => 'p', 'Shift' => 'C', 'remarks' => '', 'Shift Start' => '22:00:00', 'Shift End' => '06:00:00', 'hr_shift_code' => 'U3S-2', 'night_flag' => '1', 'year' => '2023', 'month' => '9'),
            234 => array('associate_id' => '21F000618A', 'in_date' => '2023-09-19', 'att_status' => 'p', 'Shift' => 'C', 'remarks' => '', 'Shift Start' => '22:00:00', 'Shift End' => '06:00:00', 'hr_shift_code' => 'U3S-2', 'night_flag' => '1', 'year' => '2023', 'month' => '9'),
            235 => array('associate_id' => '21F000618A', 'in_date' => '2023-09-20', 'att_status' => 'h', 'Shift' => '', 'remarks' => '', 'Shift Start' => '', 'Shift End' => '', 'hr_shift_code' => 'THREEDA', 'night_flag' => '', 'year' => '2023', 'month' => '9'),
            236 => array('associate_id' => '21F000618A', 'in_date' => '2023-09-21', 'att_status' => 'l', 'Shift' => 'A', 'remarks' => 'Casual', 'Shift Start' => '06:00:00', 'Shift End' => '14:00:00', 'hr_shift_code' => 'U3S', 'night_flag' => '0', 'year' => '2023', 'month' => '9'),
            237 => array('associate_id' => '21F000618A', 'in_date' => '2023-09-22', 'att_status' => 'p', 'Shift' => 'A', 'remarks' => '', 'Shift Start' => '06:00:00', 'Shift End' => '14:00:00', 'hr_shift_code' => 'U3S', 'night_flag' => '0', 'year' => '2023', 'month' => '9'),
            238 => array('associate_id' => '21F000618A', 'in_date' => '2023-09-23', 'att_status' => 'p', 'Shift' => 'A', 'remarks' => '', 'Shift Start' => '06:00:00', 'Shift End' => '14:00:00', 'hr_shift_code' => 'U3S', 'night_flag' => '0', 'year' => '2023', 'month' => '9'),
            239 => array('associate_id' => '21F000618A', 'in_date' => '2023-09-24', 'att_status' => 'p', 'Shift' => 'A', 'remarks' => '', 'Shift Start' => '06:00:00', 'Shift End' => '14:00:00', 'hr_shift_code' => 'U3S', 'night_flag' => '0', 'year' => '2023', 'month' => '9'),
            240 => array('associate_id' => '21F000618A', 'in_date' => '2023-09-25', 'att_status' => 'p', 'Shift' => 'A', 'remarks' => '', 'Shift Start' => '06:00:00', 'Shift End' => '14:00:00', 'hr_shift_code' => 'U3S', 'night_flag' => '0', 'year' => '2023', 'month' => '9'),
            241 => array('associate_id' => '21F000618A', 'in_date' => '2023-09-26', 'att_status' => 'p', 'Shift' => 'A', 'remarks' => '', 'Shift Start' => '06:00:00', 'Shift End' => '14:00:00', 'hr_shift_code' => 'U3S', 'night_flag' => '0', 'year' => '2023', 'month' => '9'),
            242 => array('associate_id' => '21F000618A', 'in_date' => '2023-09-27', 'att_status' => 'h', 'Shift' => '', 'remarks' => '', 'Shift Start' => '', 'Shift End' => '', 'hr_shift_code' => 'THREEDA', 'night_flag' => '', 'year' => '2023', 'month' => '9'),
            243 => array('associate_id' => '22K000775A', 'in_date' => '2023-09-01', 'att_status' => 'h', 'Shift' => '', 'remarks' => '', 'Shift Start' => '', 'Shift End' => '', 'hr_shift_code' => 'THREEDA', 'night_flag' => '', 'year' => '2023', 'month' => '9'),
            244 => array('associate_id' => '22K000775A', 'in_date' => '2023-09-02', 'att_status' => 'p', 'Shift' => 'A', 'remarks' => '', 'Shift Start' => '06:00:00', 'Shift End' => '14:00:00', 'hr_shift_code' => 'U3S', 'night_flag' => '0', 'year' => '2023', 'month' => '9'),
            245 => array('associate_id' => '22K000775A', 'in_date' => '2023-09-03', 'att_status' => 'p', 'Shift' => 'A', 'remarks' => '', 'Shift Start' => '06:00:00', 'Shift End' => '14:00:00', 'hr_shift_code' => 'U3S', 'night_flag' => '0', 'year' => '2023', 'month' => '9'),
            246 => array('associate_id' => '22K000775A', 'in_date' => '2023-09-04', 'att_status' => 'p', 'Shift' => 'A', 'remarks' => '', 'Shift Start' => '06:00:00', 'Shift End' => '14:00:00', 'hr_shift_code' => 'U3S', 'night_flag' => '0', 'year' => '2023', 'month' => '9'),
            247 => array('associate_id' => '22K000775A', 'in_date' => '2023-09-05', 'att_status' => 'p', 'Shift' => 'A', 'remarks' => '', 'Shift Start' => '06:00:00', 'Shift End' => '14:00:00', 'hr_shift_code' => 'U3S', 'night_flag' => '0', 'year' => '2023', 'month' => '9'),
            248 => array('associate_id' => '22K000775A', 'in_date' => '2023-09-06', 'att_status' => 'p', 'Shift' => 'A', 'remarks' => '', 'Shift Start' => '06:00:00', 'Shift End' => '14:00:00', 'hr_shift_code' => 'U3S', 'night_flag' => '0', 'year' => '2023', 'month' => '9'),
            249 => array('associate_id' => '22K000775A', 'in_date' => '2023-09-07', 'att_status' => 'p', 'Shift' => 'A', 'remarks' => '', 'Shift Start' => '06:00:00', 'Shift End' => '14:00:00', 'hr_shift_code' => 'U3S', 'night_flag' => '0', 'year' => '2023', 'month' => '9'),
            250 => array('associate_id' => '22K000775A', 'in_date' => '2023-09-08', 'att_status' => 'h', 'Shift' => '', 'remarks' => '', 'Shift Start' => '', 'Shift End' => '', 'hr_shift_code' => 'THREEDA', 'night_flag' => '', 'year' => '2023', 'month' => '9'),
            251 => array('associate_id' => '22K000775A', 'in_date' => '2023-09-09', 'att_status' => 'p', 'Shift' => 'B', 'remarks' => '', 'Shift Start' => '14:00:00', 'Shift End' => '22:00:00', 'hr_shift_code' => 'U3S-1', 'night_flag' => '0', 'year' => '2023', 'month' => '9'),
            252 => array('associate_id' => '22K000775A', 'in_date' => '2023-09-10', 'att_status' => 'p', 'Shift' => 'B', 'remarks' => '', 'Shift Start' => '14:00:00', 'Shift End' => '22:00:00', 'hr_shift_code' => 'U3S-1', 'night_flag' => '0', 'year' => '2023', 'month' => '9'),
            253 => array('associate_id' => '22K000775A', 'in_date' => '2023-09-11', 'att_status' => 'p', 'Shift' => 'B', 'remarks' => '', 'Shift Start' => '14:00:00', 'Shift End' => '22:00:00', 'hr_shift_code' => 'U3S-1', 'night_flag' => '0', 'year' => '2023', 'month' => '9'),
            254 => array('associate_id' => '22K000775A', 'in_date' => '2023-09-12', 'att_status' => 'p', 'Shift' => 'B', 'remarks' => '', 'Shift Start' => '14:00:00', 'Shift End' => '22:00:00', 'hr_shift_code' => 'U3S-1', 'night_flag' => '0', 'year' => '2023', 'month' => '9'),
            255 => array('associate_id' => '22K000775A', 'in_date' => '2023-09-13', 'att_status' => 'p', 'Shift' => 'B', 'remarks' => '', 'Shift Start' => '14:00:00', 'Shift End' => '22:00:00', 'hr_shift_code' => 'U3S-1', 'night_flag' => '0', 'year' => '2023', 'month' => '9'),
            256 => array('associate_id' => '22K000775A', 'in_date' => '2023-09-14', 'att_status' => 'p', 'Shift' => 'B', 'remarks' => '', 'Shift Start' => '14:00:00', 'Shift End' => '22:00:00', 'hr_shift_code' => 'U3S-1', 'night_flag' => '0', 'year' => '2023', 'month' => '9'),
            257 => array('associate_id' => '22K000775A', 'in_date' => '2023-09-15', 'att_status' => 'h', 'Shift' => '', 'remarks' => '', 'Shift Start' => '', 'Shift End' => '', 'hr_shift_code' => 'THREEDA', 'night_flag' => '', 'year' => '2023', 'month' => '9'),
            258 => array('associate_id' => '22K000775A', 'in_date' => '2023-09-16', 'att_status' => 'p', 'Shift' => 'C', 'remarks' => '', 'Shift Start' => '22:00:00', 'Shift End' => '06:00:00', 'hr_shift_code' => 'U3S-2', 'night_flag' => '1', 'year' => '2023', 'month' => '9'),
            259 => array('associate_id' => '22K000775A', 'in_date' => '2023-09-17', 'att_status' => 'p', 'Shift' => 'C', 'remarks' => '', 'Shift Start' => '22:00:00', 'Shift End' => '06:00:00', 'hr_shift_code' => 'U3S-2', 'night_flag' => '1', 'year' => '2023', 'month' => '9'),
            260 => array('associate_id' => '22K000775A', 'in_date' => '2023-09-18', 'att_status' => 'p', 'Shift' => 'C', 'remarks' => '', 'Shift Start' => '22:00:00', 'Shift End' => '06:00:00', 'hr_shift_code' => 'U3S-2', 'night_flag' => '1', 'year' => '2023', 'month' => '9'),
            261 => array('associate_id' => '22K000775A', 'in_date' => '2023-09-19', 'att_status' => 'p', 'Shift' => 'C', 'remarks' => '', 'Shift Start' => '22:00:00', 'Shift End' => '06:00:00', 'hr_shift_code' => 'U3S-2', 'night_flag' => '1', 'year' => '2023', 'month' => '9'),
            262 => array('associate_id' => '22K000775A', 'in_date' => '2023-09-20', 'att_status' => 'p', 'Shift' => 'C', 'remarks' => '', 'Shift Start' => '22:00:00', 'Shift End' => '06:00:00', 'hr_shift_code' => 'U3S-2', 'night_flag' => '1', 'year' => '2023', 'month' => '9'),
            263 => array('associate_id' => '22K000775A', 'in_date' => '2023-09-21', 'att_status' => 'p', 'Shift' => 'C', 'remarks' => '', 'Shift Start' => '22:00:00', 'Shift End' => '06:00:00', 'hr_shift_code' => 'U3S-2', 'night_flag' => '1', 'year' => '2023', 'month' => '9'),
            264 => array('associate_id' => '22K000775A', 'in_date' => '2023-09-22', 'att_status' => 'h', 'Shift' => '', 'remarks' => '', 'Shift Start' => '', 'Shift End' => '', 'hr_shift_code' => 'THREEDA', 'night_flag' => '', 'year' => '2023', 'month' => '9'),
            265 => array('associate_id' => '22K000775A', 'in_date' => '2023-09-23', 'att_status' => 'p', 'Shift' => 'A', 'remarks' => '', 'Shift Start' => '06:00:00', 'Shift End' => '14:00:00', 'hr_shift_code' => 'U3S', 'night_flag' => '0', 'year' => '2023', 'month' => '9'),
            266 => array('associate_id' => '22K000775A', 'in_date' => '2023-09-24', 'att_status' => 'p', 'Shift' => 'A', 'remarks' => '', 'Shift Start' => '06:00:00', 'Shift End' => '14:00:00', 'hr_shift_code' => 'U3S', 'night_flag' => '0', 'year' => '2023', 'month' => '9'),
            267 => array('associate_id' => '22K000775A', 'in_date' => '2023-09-25', 'att_status' => 'p', 'Shift' => 'A', 'remarks' => '', 'Shift Start' => '06:00:00', 'Shift End' => '14:00:00', 'hr_shift_code' => 'U3S', 'night_flag' => '0', 'year' => '2023', 'month' => '9'),
            268 => array('associate_id' => '22K000775A', 'in_date' => '2023-09-26', 'att_status' => 'p', 'Shift' => 'A', 'remarks' => '', 'Shift Start' => '06:00:00', 'Shift End' => '14:00:00', 'hr_shift_code' => 'U3S', 'night_flag' => '0', 'year' => '2023', 'month' => '9'),
            269 => array('associate_id' => '22K000775A', 'in_date' => '2023-09-27', 'att_status' => 'p', 'Shift' => 'A', 'remarks' => '', 'Shift Start' => '06:00:00', 'Shift End' => '14:00:00', 'hr_shift_code' => 'U3S', 'night_flag' => '0', 'year' => '2023', 'month' => '9'),
            270 => array('associate_id' => '22M000801A', 'in_date' => '2023-09-01', 'att_status' => 'p', 'Shift' => 'C', 'remarks' => '', 'Shift Start' => '22:00:00', 'Shift End' => '06:00:00', 'hr_shift_code' => 'U3S-2', 'night_flag' => '1', 'year' => '2023', 'month' => '9'),
            271 => array('associate_id' => '22M000801A', 'in_date' => '2023-09-02', 'att_status' => 'p', 'Shift' => 'C', 'remarks' => '', 'Shift Start' => '22:00:00', 'Shift End' => '06:00:00', 'hr_shift_code' => 'U3S-2', 'night_flag' => '1', 'year' => '2023', 'month' => '9'),
            272 => array('associate_id' => '22M000801A', 'in_date' => '2023-09-03', 'att_status' => 'h', 'Shift' => '', 'remarks' => '', 'Shift Start' => '', 'Shift End' => '', 'hr_shift_code' => 'THREEDA', 'night_flag' => '', 'year' => '2023', 'month' => '9'),
            273 => array('associate_id' => '22M000801A', 'in_date' => '2023-09-04', 'att_status' => 'p', 'Shift' => 'A', 'remarks' => '', 'Shift Start' => '06:00:00', 'Shift End' => '14:00:00', 'hr_shift_code' => 'U3S', 'night_flag' => '0', 'year' => '2023', 'month' => '9'),
            274 => array('associate_id' => '22M000801A', 'in_date' => '2023-09-05', 'att_status' => 'p', 'Shift' => 'A', 'remarks' => '', 'Shift Start' => '06:00:00', 'Shift End' => '14:00:00', 'hr_shift_code' => 'U3S', 'night_flag' => '0', 'year' => '2023', 'month' => '9'),
            275 => array('associate_id' => '22M000801A', 'in_date' => '2023-09-06', 'att_status' => 'p', 'Shift' => 'A', 'remarks' => '', 'Shift Start' => '06:00:00', 'Shift End' => '14:00:00', 'hr_shift_code' => 'U3S', 'night_flag' => '0', 'year' => '2023', 'month' => '9'),
            276 => array('associate_id' => '22M000801A', 'in_date' => '2023-09-07', 'att_status' => 'p', 'Shift' => 'A', 'remarks' => '', 'Shift Start' => '06:00:00', 'Shift End' => '14:00:00', 'hr_shift_code' => 'U3S', 'night_flag' => '0', 'year' => '2023', 'month' => '9'),
            277 => array('associate_id' => '22M000801A', 'in_date' => '2023-09-08', 'att_status' => 'p', 'Shift' => 'A', 'remarks' => '', 'Shift Start' => '06:00:00', 'Shift End' => '14:00:00', 'hr_shift_code' => 'U3S', 'night_flag' => '0', 'year' => '2023', 'month' => '9'),
            278 => array('associate_id' => '22M000801A', 'in_date' => '2023-09-09', 'att_status' => 'p', 'Shift' => 'A', 'remarks' => '', 'Shift Start' => '06:00:00', 'Shift End' => '14:00:00', 'hr_shift_code' => 'U3S', 'night_flag' => '0', 'year' => '2023', 'month' => '9'),
            279 => array('associate_id' => '22M000801A', 'in_date' => '2023-09-10', 'att_status' => 'h', 'Shift' => '', 'remarks' => '', 'Shift Start' => '', 'Shift End' => '', 'hr_shift_code' => 'THREEDA', 'night_flag' => '', 'year' => '2023', 'month' => '9'),
            280 => array('associate_id' => '22M000801A', 'in_date' => '2023-09-11', 'att_status' => 'p', 'Shift' => 'B', 'remarks' => '', 'Shift Start' => '14:00:00', 'Shift End' => '22:00:00', 'hr_shift_code' => 'U3S-1', 'night_flag' => '0', 'year' => '2023', 'month' => '9'),
            281 => array('associate_id' => '22M000801A', 'in_date' => '2023-09-12', 'att_status' => 'p', 'Shift' => 'B', 'remarks' => '', 'Shift Start' => '14:00:00', 'Shift End' => '22:00:00', 'hr_shift_code' => 'U3S-1', 'night_flag' => '0', 'year' => '2023', 'month' => '9'),
            282 => array('associate_id' => '22M000801A', 'in_date' => '2023-09-13', 'att_status' => 'p', 'Shift' => 'B', 'remarks' => '', 'Shift Start' => '14:00:00', 'Shift End' => '22:00:00', 'hr_shift_code' => 'U3S-1', 'night_flag' => '0', 'year' => '2023', 'month' => '9'),
            283 => array('associate_id' => '22M000801A', 'in_date' => '2023-09-14', 'att_status' => 'p', 'Shift' => 'B', 'remarks' => '', 'Shift Start' => '14:00:00', 'Shift End' => '22:00:00', 'hr_shift_code' => 'U3S-1', 'night_flag' => '0', 'year' => '2023', 'month' => '9'),
            284 => array('associate_id' => '22M000801A', 'in_date' => '2023-09-15', 'att_status' => 'p', 'Shift' => 'B', 'remarks' => '', 'Shift Start' => '14:00:00', 'Shift End' => '22:00:00', 'hr_shift_code' => 'U3S-1', 'night_flag' => '0', 'year' => '2023', 'month' => '9'),
            285 => array('associate_id' => '22M000801A', 'in_date' => '2023-09-16', 'att_status' => 'p', 'Shift' => 'B', 'remarks' => '', 'Shift Start' => '14:00:00', 'Shift End' => '22:00:00', 'hr_shift_code' => 'U3S-1', 'night_flag' => '0', 'year' => '2023', 'month' => '9'),
            286 => array('associate_id' => '22M000801A', 'in_date' => '2023-09-17', 'att_status' => 'h', 'Shift' => '', 'remarks' => '', 'Shift Start' => '', 'Shift End' => '', 'hr_shift_code' => 'THREEDA', 'night_flag' => '', 'year' => '2023', 'month' => '9'),
            287 => array('associate_id' => '22M000801A', 'in_date' => '2023-09-18', 'att_status' => 'p', 'Shift' => 'C', 'remarks' => '', 'Shift Start' => '22:00:00', 'Shift End' => '06:00:00', 'hr_shift_code' => 'U3S-2', 'night_flag' => '1', 'year' => '2023', 'month' => '9'),
            288 => array('associate_id' => '22M000801A', 'in_date' => '2023-09-19', 'att_status' => 'p', 'Shift' => 'C', 'remarks' => '', 'Shift Start' => '22:00:00', 'Shift End' => '06:00:00', 'hr_shift_code' => 'U3S-2', 'night_flag' => '1', 'year' => '2023', 'month' => '9'),
            289 => array('associate_id' => '22M000801A', 'in_date' => '2023-09-20', 'att_status' => 'p', 'Shift' => 'C', 'remarks' => '', 'Shift Start' => '22:00:00', 'Shift End' => '06:00:00', 'hr_shift_code' => 'U3S-2', 'night_flag' => '1', 'year' => '2023', 'month' => '9'),
            290 => array('associate_id' => '22M000801A', 'in_date' => '2023-09-21', 'att_status' => 'p', 'Shift' => 'C', 'remarks' => '', 'Shift Start' => '22:00:00', 'Shift End' => '06:00:00', 'hr_shift_code' => 'U3S-2', 'night_flag' => '1', 'year' => '2023', 'month' => '9'),
            291 => array('associate_id' => '22M000801A', 'in_date' => '2023-09-22', 'att_status' => 'p', 'Shift' => 'C', 'remarks' => '', 'Shift Start' => '22:00:00', 'Shift End' => '06:00:00', 'hr_shift_code' => 'U3S-2', 'night_flag' => '1', 'year' => '2023', 'month' => '9'),
            292 => array('associate_id' => '22M000801A', 'in_date' => '2023-09-23', 'att_status' => 'p', 'Shift' => 'C', 'remarks' => '', 'Shift Start' => '22:00:00', 'Shift End' => '06:00:00', 'hr_shift_code' => 'U3S-2', 'night_flag' => '1', 'year' => '2023', 'month' => '9'),
            293 => array('associate_id' => '22M000801A', 'in_date' => '2023-09-24', 'att_status' => 'h', 'Shift' => '', 'remarks' => '', 'Shift Start' => '', 'Shift End' => '', 'hr_shift_code' => 'THREEDA', 'night_flag' => '', 'year' => '2023', 'month' => '9'),
            294 => array('associate_id' => '22M000801A', 'in_date' => '2023-09-25', 'att_status' => 'p', 'Shift' => 'A', 'remarks' => '', 'Shift Start' => '06:00:00', 'Shift End' => '14:00:00', 'hr_shift_code' => 'U3S', 'night_flag' => '0', 'year' => '2023', 'month' => '9'),
            295 => array('associate_id' => '22M000801A', 'in_date' => '2023-09-26', 'att_status' => 'p', 'Shift' => 'A', 'remarks' => '', 'Shift Start' => '06:00:00', 'Shift End' => '14:00:00', 'hr_shift_code' => 'U3S', 'night_flag' => '0', 'year' => '2023', 'month' => '9'),
            296 => array('associate_id' => '22M000801A', 'in_date' => '2023-09-27', 'att_status' => 'p', 'Shift' => 'A', 'remarks' => '', 'Shift Start' => '06:00:00', 'Shift End' => '14:00:00', 'hr_shift_code' => 'U3S', 'night_flag' => '0', 'year' => '2023', 'month' => '9'),
            297 => array('associate_id' => '23F000823A', 'in_date' => '2023-09-01', 'att_status' => 'p', 'Shift' => 'B', 'remarks' => '', 'Shift Start' => '14:00:00', 'Shift End' => '22:00:00', 'hr_shift_code' => 'U3S-1', 'night_flag' => '0', 'year' => '2023', 'month' => '9'),
            298 => array('associate_id' => '23F000823A', 'in_date' => '2023-09-02', 'att_status' => 'p', 'Shift' => 'B', 'remarks' => '', 'Shift Start' => '14:00:00', 'Shift End' => '22:00:00', 'hr_shift_code' => 'U3S-1', 'night_flag' => '0', 'year' => '2023', 'month' => '9'),
            299 => array('associate_id' => '23F000823A', 'in_date' => '2023-09-03', 'att_status' => 'p', 'Shift' => 'B', 'remarks' => '', 'Shift Start' => '14:00:00', 'Shift End' => '22:00:00', 'hr_shift_code' => 'U3S-1', 'night_flag' => '0', 'year' => '2023', 'month' => '9'),
            300 => array('associate_id' => '23F000823A', 'in_date' => '2023-09-04', 'att_status' => 'h', 'Shift' => '', 'remarks' => '', 'Shift Start' => '', 'Shift End' => '', 'hr_shift_code' => 'THREEDA', 'night_flag' => '', 'year' => '2023', 'month' => '9'),
            301 => array('associate_id' => '23F000823A', 'in_date' => '2023-09-05', 'att_status' => 'p', 'Shift' => 'C', 'remarks' => '', 'Shift Start' => '22:00:00', 'Shift End' => '06:00:00', 'hr_shift_code' => 'U3S-2', 'night_flag' => '1', 'year' => '2023', 'month' => '9'),
            302 => array('associate_id' => '23F000823A', 'in_date' => '2023-09-06', 'att_status' => 'p', 'Shift' => 'C', 'remarks' => '', 'Shift Start' => '22:00:00', 'Shift End' => '06:00:00', 'hr_shift_code' => 'U3S-2', 'night_flag' => '1', 'year' => '2023', 'month' => '9'),
            303 => array('associate_id' => '23F000823A', 'in_date' => '2023-09-07', 'att_status' => 'p', 'Shift' => 'C', 'remarks' => '', 'Shift Start' => '22:00:00', 'Shift End' => '06:00:00', 'hr_shift_code' => 'U3S-2', 'night_flag' => '1', 'year' => '2023', 'month' => '9'),
            304 => array('associate_id' => '23F000823A', 'in_date' => '2023-09-08', 'att_status' => 'h', 'Shift' => 'C', 'remarks' => 'Substitute Eid-Ul-Azha 2023-06-28', 'Shift Start' => '22:00:00', 'Shift End' => '06:00:00', 'hr_shift_code' => 'U3S-2', 'night_flag' => '1', 'year' => '2023', 'month' => '9'),
            305 => array('associate_id' => '23F000823A', 'in_date' => '2023-09-09', 'att_status' => 'h', 'Shift' => 'C', 'remarks' => 'Substitute Eid-Ul-Azha 2023-06-29', 'Shift Start' => '22:00:00', 'Shift End' => '06:00:00', 'hr_shift_code' => 'U3S-2', 'night_flag' => '1', 'year' => '2023', 'month' => '9'),
            306 => array('associate_id' => '23F000823A', 'in_date' => '2023-09-10', 'att_status' => 'h', 'Shift' => 'C', 'remarks' => 'Substitute Eid-Ul-Azha 2023-07-01', 'Shift Start' => '22:00:00', 'Shift End' => '06:00:00', 'hr_shift_code' => 'U3S-2', 'night_flag' => '1', 'year' => '2023', 'month' => '9'),
            307 => array('associate_id' => '23F000823A', 'in_date' => '2023-09-11', 'att_status' => 'h', 'Shift' => '', 'remarks' => '', 'Shift Start' => '', 'Shift End' => '', 'hr_shift_code' => 'THREEDA', 'night_flag' => '', 'year' => '2023', 'month' => '9'),
            308 => array('associate_id' => '23F000823A', 'in_date' => '2023-09-12', 'att_status' => 'p', 'Shift' => 'A', 'remarks' => '', 'Shift Start' => '06:00:00', 'Shift End' => '14:00:00', 'hr_shift_code' => 'U3S', 'night_flag' => '0', 'year' => '2023', 'month' => '9'),
            309 => array('associate_id' => '23F000823A', 'in_date' => '2023-09-13', 'att_status' => 'p', 'Shift' => 'A', 'remarks' => '', 'Shift Start' => '06:00:00', 'Shift End' => '14:00:00', 'hr_shift_code' => 'U3S', 'night_flag' => '0', 'year' => '2023', 'month' => '9'),
            310 => array('associate_id' => '23F000823A', 'in_date' => '2023-09-14', 'att_status' => 'p', 'Shift' => 'A', 'remarks' => '', 'Shift Start' => '06:00:00', 'Shift End' => '14:00:00', 'hr_shift_code' => 'U3S', 'night_flag' => '0', 'year' => '2023', 'month' => '9'),
            311 => array('associate_id' => '23F000823A', 'in_date' => '2023-09-15', 'att_status' => 'p', 'Shift' => 'A', 'remarks' => '', 'Shift Start' => '06:00:00', 'Shift End' => '14:00:00', 'hr_shift_code' => 'U3S', 'night_flag' => '0', 'year' => '2023', 'month' => '9'),
            312 => array('associate_id' => '23F000823A', 'in_date' => '2023-09-16', 'att_status' => 'p', 'Shift' => 'A', 'remarks' => '', 'Shift Start' => '06:00:00', 'Shift End' => '14:00:00', 'hr_shift_code' => 'U3S', 'night_flag' => '0', 'year' => '2023', 'month' => '9'),
            313 => array('associate_id' => '23F000823A', 'in_date' => '2023-09-17', 'att_status' => 'p', 'Shift' => 'A', 'remarks' => '', 'Shift Start' => '06:00:00', 'Shift End' => '14:00:00', 'hr_shift_code' => 'U3S', 'night_flag' => '0', 'year' => '2023', 'month' => '9'),
            314 => array('associate_id' => '23F000823A', 'in_date' => '2023-09-18', 'att_status' => 'h', 'Shift' => '', 'remarks' => '', 'Shift Start' => '', 'Shift End' => '', 'hr_shift_code' => 'THREEDA', 'night_flag' => '', 'year' => '2023', 'month' => '9'),
            315 => array('associate_id' => '23F000823A', 'in_date' => '2023-09-19', 'att_status' => 'p', 'Shift' => 'B', 'remarks' => '', 'Shift Start' => '14:00:00', 'Shift End' => '22:00:00', 'hr_shift_code' => 'U3S-1', 'night_flag' => '0', 'year' => '2023', 'month' => '9'),
            316 => array('associate_id' => '23F000823A', 'in_date' => '2023-09-20', 'att_status' => 'p', 'Shift' => 'B', 'remarks' => '', 'Shift Start' => '14:00:00', 'Shift End' => '22:00:00', 'hr_shift_code' => 'U3S-1', 'night_flag' => '0', 'year' => '2023', 'month' => '9'),
            317 => array('associate_id' => '23F000823A', 'in_date' => '2023-09-21', 'att_status' => 'p', 'Shift' => 'B', 'remarks' => '', 'Shift Start' => '14:00:00', 'Shift End' => '22:00:00', 'hr_shift_code' => 'U3S-1', 'night_flag' => '0', 'year' => '2023', 'month' => '9'),
            318 => array('associate_id' => '23F000823A', 'in_date' => '2023-09-22', 'att_status' => 'p', 'Shift' => 'B', 'remarks' => '', 'Shift Start' => '14:00:00', 'Shift End' => '22:00:00', 'hr_shift_code' => 'U3S-1', 'night_flag' => '0', 'year' => '2023', 'month' => '9'),
            319 => array('associate_id' => '23F000823A', 'in_date' => '2023-09-23', 'att_status' => 'p', 'Shift' => 'B', 'remarks' => '', 'Shift Start' => '14:00:00', 'Shift End' => '22:00:00', 'hr_shift_code' => 'U3S-1', 'night_flag' => '0', 'year' => '2023', 'month' => '9'),
            320 => array('associate_id' => '23F000823A', 'in_date' => '2023-09-24', 'att_status' => 'p', 'Shift' => 'B', 'remarks' => '', 'Shift Start' => '14:00:00', 'Shift End' => '22:00:00', 'hr_shift_code' => 'U3S-1', 'night_flag' => '0', 'year' => '2023', 'month' => '9'),
            321 => array('associate_id' => '23F000823A', 'in_date' => '2023-09-25', 'att_status' => 'h', 'Shift' => '', 'remarks' => '', 'Shift Start' => '', 'Shift End' => '', 'hr_shift_code' => 'THREEDA', 'night_flag' => '', 'year' => '2023', 'month' => '9'),
            322 => array('associate_id' => '23F000823A', 'in_date' => '2023-09-26', 'att_status' => 'p', 'Shift' => 'C', 'remarks' => '', 'Shift Start' => '22:00:00', 'Shift End' => '06:00:00', 'hr_shift_code' => 'U3S-2', 'night_flag' => '1', 'year' => '2023', 'month' => '9'),
            323 => array('associate_id' => '23F000823A', 'in_date' => '2023-09-27', 'att_status' => 'p', 'Shift' => 'C', 'remarks' => '', 'Shift Start' => '22:00:00', 'Shift End' => '06:00:00', 'hr_shift_code' => 'U3S-2', 'night_flag' => '1', 'year' => '2023', 'month' => '9'),
            324 => array('associate_id' => '23G000827A', 'in_date' => '2023-09-01', 'att_status' => 'p', 'Shift' => 'A', 'remarks' => '', 'Shift Start' => '06:00:00', 'Shift End' => '14:00:00', 'hr_shift_code' => 'U3S', 'night_flag' => '0', 'year' => '2023', 'month' => '9'),
            325 => array('associate_id' => '23G000827A', 'in_date' => '2023-09-02', 'att_status' => 'p', 'Shift' => 'A', 'remarks' => '', 'Shift Start' => '06:00:00', 'Shift End' => '14:00:00', 'hr_shift_code' => 'U3S', 'night_flag' => '0', 'year' => '2023', 'month' => '9'),
            326 => array('associate_id' => '23G000827A', 'in_date' => '2023-09-03', 'att_status' => 'p', 'Shift' => 'A', 'remarks' => '', 'Shift Start' => '06:00:00', 'Shift End' => '14:00:00', 'hr_shift_code' => 'U3S', 'night_flag' => '0', 'year' => '2023', 'month' => '9'),
            327 => array('associate_id' => '23G000827A', 'in_date' => '2023-09-04', 'att_status' => 'p', 'Shift' => 'A', 'remarks' => '', 'Shift Start' => '06:00:00', 'Shift End' => '14:00:00', 'hr_shift_code' => 'U3S', 'night_flag' => '0', 'year' => '2023', 'month' => '9'),
            328 => array('associate_id' => '23G000827A', 'in_date' => '2023-09-05', 'att_status' => 'p', 'Shift' => 'A', 'remarks' => '', 'Shift Start' => '06:00:00', 'Shift End' => '14:00:00', 'hr_shift_code' => 'U3S', 'night_flag' => '0', 'year' => '2023', 'month' => '9'),
            329 => array('associate_id' => '23G000827A', 'in_date' => '2023-09-06', 'att_status' => 'h', 'Shift' => '', 'remarks' => '', 'Shift Start' => '', 'Shift End' => '', 'hr_shift_code' => 'THREEDA', 'night_flag' => '', 'year' => '2023', 'month' => '9'),
            330 => array('associate_id' => '23G000827A', 'in_date' => '2023-09-07', 'att_status' => 'p', 'Shift' => 'B', 'remarks' => '', 'Shift Start' => '14:00:00', 'Shift End' => '22:00:00', 'hr_shift_code' => 'U3S-1', 'night_flag' => '0', 'year' => '2023', 'month' => '9'),
            331 => array('associate_id' => '23G000827A', 'in_date' => '2023-09-08', 'att_status' => 'p', 'Shift' => 'B', 'remarks' => '', 'Shift Start' => '14:00:00', 'Shift End' => '22:00:00', 'hr_shift_code' => 'U3S-1', 'night_flag' => '0', 'year' => '2023', 'month' => '9'),
            332 => array('associate_id' => '23G000827A', 'in_date' => '2023-09-09', 'att_status' => 'p', 'Shift' => 'B', 'remarks' => '', 'Shift Start' => '14:00:00', 'Shift End' => '22:00:00', 'hr_shift_code' => 'U3S-1', 'night_flag' => '0', 'year' => '2023', 'month' => '9'),
            333 => array('associate_id' => '23G000827A', 'in_date' => '2023-09-10', 'att_status' => 'p', 'Shift' => 'B', 'remarks' => '', 'Shift Start' => '14:00:00', 'Shift End' => '22:00:00', 'hr_shift_code' => 'U3S-1', 'night_flag' => '0', 'year' => '2023', 'month' => '9'),
            334 => array('associate_id' => '23G000827A', 'in_date' => '2023-09-11', 'att_status' => 'p', 'Shift' => 'B', 'remarks' => '', 'Shift Start' => '14:00:00', 'Shift End' => '22:00:00', 'hr_shift_code' => 'U3S-1', 'night_flag' => '0', 'year' => '2023', 'month' => '9'),
            335 => array('associate_id' => '23G000827A', 'in_date' => '2023-09-12', 'att_status' => 'p', 'Shift' => 'B', 'remarks' => '', 'Shift Start' => '14:00:00', 'Shift End' => '22:00:00', 'hr_shift_code' => 'U3S-1', 'night_flag' => '0', 'year' => '2023', 'month' => '9'),
            336 => array('associate_id' => '23G000827A', 'in_date' => '2023-09-13', 'att_status' => 'h', 'Shift' => '', 'remarks' => '', 'Shift Start' => '', 'Shift End' => '', 'hr_shift_code' => 'THREEDA', 'night_flag' => '', 'year' => '2023', 'month' => '9'),
            337 => array('associate_id' => '23G000827A', 'in_date' => '2023-09-14', 'att_status' => 'p', 'Shift' => 'C', 'remarks' => '', 'Shift Start' => '22:00:00', 'Shift End' => '06:00:00', 'hr_shift_code' => 'U3S-2', 'night_flag' => '1', 'year' => '2023', 'month' => '9'),
            338 => array('associate_id' => '23G000827A', 'in_date' => '2023-09-15', 'att_status' => 'p', 'Shift' => 'C', 'remarks' => '', 'Shift Start' => '22:00:00', 'Shift End' => '06:00:00', 'hr_shift_code' => 'U3S-2', 'night_flag' => '1', 'year' => '2023', 'month' => '9'),
            339 => array('associate_id' => '23G000827A', 'in_date' => '2023-09-16', 'att_status' => 'p', 'Shift' => 'C', 'remarks' => '', 'Shift Start' => '22:00:00', 'Shift End' => '06:00:00', 'hr_shift_code' => 'U3S-2', 'night_flag' => '1', 'year' => '2023', 'month' => '9'),
            340 => array('associate_id' => '23G000827A', 'in_date' => '2023-09-17', 'att_status' => 'p', 'Shift' => 'C', 'remarks' => '', 'Shift Start' => '22:00:00', 'Shift End' => '06:00:00', 'hr_shift_code' => 'U3S-2', 'night_flag' => '1', 'year' => '2023', 'month' => '9'),
            341 => array('associate_id' => '23G000827A', 'in_date' => '2023-09-18', 'att_status' => 'p', 'Shift' => 'C', 'remarks' => '', 'Shift Start' => '22:00:00', 'Shift End' => '06:00:00', 'hr_shift_code' => 'U3S-2', 'night_flag' => '1', 'year' => '2023', 'month' => '9'),
            342 => array('associate_id' => '23G000827A', 'in_date' => '2023-09-19', 'att_status' => 'p', 'Shift' => 'C', 'remarks' => '', 'Shift Start' => '22:00:00', 'Shift End' => '06:00:00', 'hr_shift_code' => 'U3S-2', 'night_flag' => '1', 'year' => '2023', 'month' => '9'),
            343 => array('associate_id' => '23G000827A', 'in_date' => '2023-09-20', 'att_status' => 'h', 'Shift' => '', 'remarks' => '', 'Shift Start' => '', 'Shift End' => '', 'hr_shift_code' => 'THREEDA', 'night_flag' => '', 'year' => '2023', 'month' => '9'),
            344 => array('associate_id' => '23G000827A', 'in_date' => '2023-09-21', 'att_status' => 'p', 'Shift' => 'A', 'remarks' => '', 'Shift Start' => '06:00:00', 'Shift End' => '14:00:00', 'hr_shift_code' => 'U3S', 'night_flag' => '0', 'year' => '2023', 'month' => '9'),
            345 => array('associate_id' => '23G000827A', 'in_date' => '2023-09-22', 'att_status' => 'p', 'Shift' => 'A', 'remarks' => '', 'Shift Start' => '06:00:00', 'Shift End' => '14:00:00', 'hr_shift_code' => 'U3S', 'night_flag' => '0', 'year' => '2023', 'month' => '9'),
            346 => array('associate_id' => '23G000827A', 'in_date' => '2023-09-23', 'att_status' => 'p', 'Shift' => 'A', 'remarks' => '', 'Shift Start' => '06:00:00', 'Shift End' => '14:00:00', 'hr_shift_code' => 'U3S', 'night_flag' => '0', 'year' => '2023', 'month' => '9'),
            347 => array('associate_id' => '23G000827A', 'in_date' => '2023-09-24', 'att_status' => 'p', 'Shift' => 'A', 'remarks' => '', 'Shift Start' => '06:00:00', 'Shift End' => '14:00:00', 'hr_shift_code' => 'U3S', 'night_flag' => '0', 'year' => '2023', 'month' => '9'),
            348 => array('associate_id' => '23G000827A', 'in_date' => '2023-09-25', 'att_status' => 'p', 'Shift' => 'A', 'remarks' => '', 'Shift Start' => '06:00:00', 'Shift End' => '14:00:00', 'hr_shift_code' => 'U3S', 'night_flag' => '0', 'year' => '2023', 'month' => '9'),
            349 => array('associate_id' => '23G000827A', 'in_date' => '2023-09-26', 'att_status' => 'p', 'Shift' => 'A', 'remarks' => '', 'Shift Start' => '06:00:00', 'Shift End' => '14:00:00', 'hr_shift_code' => 'U3S', 'night_flag' => '0', 'year' => '2023', 'month' => '9'),
            350 => array('associate_id' => '23G000827A', 'in_date' => '2023-09-27', 'att_status' => 'h', 'Shift' => '', 'remarks' => '', 'Shift Start' => '', 'Shift End' => '', 'hr_shift_code' => 'THREEDA', 'night_flag' => '', 'year' => '2023', 'month' => '9'),
            351 => array('associate_id' => '23G000829A', 'in_date' => '2023-09-01', 'att_status' => 'h', 'Shift' => '', 'remarks' => '', 'Shift Start' => '', 'Shift End' => '', 'hr_shift_code' => 'THREEDA', 'night_flag' => '', 'year' => '2023', 'month' => '9'),
            352 => array('associate_id' => '23G000829A', 'in_date' => '2023-09-02', 'att_status' => 'l', 'Shift' => 'C', 'remarks' => 'Casual', 'Shift Start' => '22:00:00', 'Shift End' => '06:00:00', 'hr_shift_code' => 'U3S-2', 'night_flag' => '1', 'year' => '2023', 'month' => '9'),
            353 => array('associate_id' => '23G000829A', 'in_date' => '2023-09-03', 'att_status' => 'p', 'Shift' => 'C', 'remarks' => '', 'Shift Start' => '22:00:00', 'Shift End' => '06:00:00', 'hr_shift_code' => 'U3S-2', 'night_flag' => '1', 'year' => '2023', 'month' => '9'),
            354 => array('associate_id' => '23G000829A', 'in_date' => '2023-09-04', 'att_status' => 'p', 'Shift' => 'C', 'remarks' => '', 'Shift Start' => '22:00:00', 'Shift End' => '06:00:00', 'hr_shift_code' => 'U3S-2', 'night_flag' => '1', 'year' => '2023', 'month' => '9'),
            355 => array('associate_id' => '23G000829A', 'in_date' => '2023-09-05', 'att_status' => 'p', 'Shift' => 'C', 'remarks' => '', 'Shift Start' => '22:00:00', 'Shift End' => '06:00:00', 'hr_shift_code' => 'U3S-2', 'night_flag' => '1', 'year' => '2023', 'month' => '9'),
            356 => array('associate_id' => '23G000829A', 'in_date' => '2023-09-06', 'att_status' => 'p', 'Shift' => 'C', 'remarks' => '', 'Shift Start' => '22:00:00', 'Shift End' => '06:00:00', 'hr_shift_code' => 'U3S-2', 'night_flag' => '1', 'year' => '2023', 'month' => '9'),
            357 => array('associate_id' => '23G000829A', 'in_date' => '2023-09-07', 'att_status' => 'p', 'Shift' => 'C', 'remarks' => '', 'Shift Start' => '22:00:00', 'Shift End' => '06:00:00', 'hr_shift_code' => 'U3S-2', 'night_flag' => '1', 'year' => '2023', 'month' => '9'),
            358 => array('associate_id' => '23G000829A', 'in_date' => '2023-09-08', 'att_status' => 'h', 'Shift' => '', 'remarks' => '', 'Shift Start' => '', 'Shift End' => '', 'hr_shift_code' => 'THREEDA', 'night_flag' => '', 'year' => '2023', 'month' => '9'),
            359 => array('associate_id' => '23G000829A', 'in_date' => '2023-09-09', 'att_status' => 'p', 'Shift' => 'A', 'remarks' => '', 'Shift Start' => '06:00:00', 'Shift End' => '14:00:00', 'hr_shift_code' => 'U3S', 'night_flag' => '0', 'year' => '2023', 'month' => '9'),
            360 => array('associate_id' => '23G000829A', 'in_date' => '2023-09-10', 'att_status' => 'p', 'Shift' => 'A', 'remarks' => '', 'Shift Start' => '06:00:00', 'Shift End' => '14:00:00', 'hr_shift_code' => 'U3S', 'night_flag' => '0', 'year' => '2023', 'month' => '9'),
            361 => array('associate_id' => '23G000829A', 'in_date' => '2023-09-11', 'att_status' => 'p', 'Shift' => 'A', 'remarks' => '', 'Shift Start' => '06:00:00', 'Shift End' => '14:00:00', 'hr_shift_code' => 'U3S', 'night_flag' => '0', 'year' => '2023', 'month' => '9'),
            362 => array('associate_id' => '23G000829A', 'in_date' => '2023-09-12', 'att_status' => 'p', 'Shift' => 'A', 'remarks' => '', 'Shift Start' => '06:00:00', 'Shift End' => '14:00:00', 'hr_shift_code' => 'U3S', 'night_flag' => '0', 'year' => '2023', 'month' => '9'),
            363 => array('associate_id' => '23G000829A', 'in_date' => '2023-09-13', 'att_status' => 'p', 'Shift' => 'A', 'remarks' => '', 'Shift Start' => '06:00:00', 'Shift End' => '14:00:00', 'hr_shift_code' => 'U3S', 'night_flag' => '0', 'year' => '2023', 'month' => '9'),
            364 => array('associate_id' => '23G000829A', 'in_date' => '2023-09-14', 'att_status' => 'p', 'Shift' => 'A', 'remarks' => '', 'Shift Start' => '06:00:00', 'Shift End' => '14:00:00', 'hr_shift_code' => 'U3S', 'night_flag' => '0', 'year' => '2023', 'month' => '9'),
            365 => array('associate_id' => '23G000829A', 'in_date' => '2023-09-15', 'att_status' => 'h', 'Shift' => '', 'remarks' => '', 'Shift Start' => '', 'Shift End' => '', 'hr_shift_code' => 'THREEDA', 'night_flag' => '', 'year' => '2023', 'month' => '9'),
            366 => array('associate_id' => '23G000829A', 'in_date' => '2023-09-16', 'att_status' => 'p', 'Shift' => 'B', 'remarks' => '', 'Shift Start' => '14:00:00', 'Shift End' => '22:00:00', 'hr_shift_code' => 'U3S-1', 'night_flag' => '0', 'year' => '2023', 'month' => '9'),
            367 => array('associate_id' => '23G000829A', 'in_date' => '2023-09-17', 'att_status' => 'p', 'Shift' => 'B', 'remarks' => '', 'Shift Start' => '14:00:00', 'Shift End' => '22:00:00', 'hr_shift_code' => 'U3S-1', 'night_flag' => '0', 'year' => '2023', 'month' => '9'),
            368 => array('associate_id' => '23G000829A', 'in_date' => '2023-09-18', 'att_status' => 'p', 'Shift' => 'B', 'remarks' => '', 'Shift Start' => '14:00:00', 'Shift End' => '22:00:00', 'hr_shift_code' => 'U3S-1', 'night_flag' => '0', 'year' => '2023', 'month' => '9'),
            369 => array('associate_id' => '23G000829A', 'in_date' => '2023-09-19', 'att_status' => 'p', 'Shift' => 'B', 'remarks' => '', 'Shift Start' => '14:00:00', 'Shift End' => '22:00:00', 'hr_shift_code' => 'U3S-1', 'night_flag' => '0', 'year' => '2023', 'month' => '9'),
            370 => array('associate_id' => '23G000829A', 'in_date' => '2023-09-20', 'att_status' => 'p', 'Shift' => 'B', 'remarks' => '', 'Shift Start' => '14:00:00', 'Shift End' => '22:00:00', 'hr_shift_code' => 'U3S-1', 'night_flag' => '0', 'year' => '2023', 'month' => '9'),
            371 => array('associate_id' => '23G000829A', 'in_date' => '2023-09-21', 'att_status' => 'p', 'Shift' => 'B', 'remarks' => '', 'Shift Start' => '14:00:00', 'Shift End' => '22:00:00', 'hr_shift_code' => 'U3S-1', 'night_flag' => '0', 'year' => '2023', 'month' => '9'),
            372 => array('associate_id' => '23G000829A', 'in_date' => '2023-09-22', 'att_status' => 'h', 'Shift' => '', 'remarks' => '', 'Shift Start' => '', 'Shift End' => '', 'hr_shift_code' => 'THREEDA', 'night_flag' => '', 'year' => '2023', 'month' => '9'),
            373 => array('associate_id' => '23G000829A', 'in_date' => '2023-09-23', 'att_status' => 'p', 'Shift' => 'C', 'remarks' => '', 'Shift Start' => '22:00:00', 'Shift End' => '06:00:00', 'hr_shift_code' => 'U3S-2', 'night_flag' => '1', 'year' => '2023', 'month' => '9'),
            374 => array('associate_id' => '23G000829A', 'in_date' => '2023-09-24', 'att_status' => 'p', 'Shift' => 'C', 'remarks' => '', 'Shift Start' => '22:00:00', 'Shift End' => '06:00:00', 'hr_shift_code' => 'U3S-2', 'night_flag' => '1', 'year' => '2023', 'month' => '9'),
            375 => array('associate_id' => '23G000829A', 'in_date' => '2023-09-25', 'att_status' => 'p', 'Shift' => 'C', 'remarks' => '', 'Shift Start' => '22:00:00', 'Shift End' => '06:00:00', 'hr_shift_code' => 'U3S-2', 'night_flag' => '1', 'year' => '2023', 'month' => '9'),
            376 => array('associate_id' => '23G000829A', 'in_date' => '2023-09-26', 'att_status' => 'p', 'Shift' => 'C', 'remarks' => '', 'Shift Start' => '22:00:00', 'Shift End' => '06:00:00', 'hr_shift_code' => 'U3S-2', 'night_flag' => '1', 'year' => '2023', 'month' => '9'),
            377 => array('associate_id' => '23G000829A', 'in_date' => '2023-09-27', 'att_status' => 'p', 'Shift' => 'C', 'remarks' => '', 'Shift Start' => '22:00:00', 'Shift End' => '06:00:00', 'hr_shift_code' => 'U3S-2', 'night_flag' => '1', 'year' => '2023', 'month' => '9'),
            378 => array('associate_id' => '23B122714N', 'in_date' => '2023-09-01', 'att_status' => 'p', 'Shift' => 'A', 'remarks' => '', 'Shift Start' => '06:00:00', 'Shift End' => '14:00:00', 'hr_shift_code' => 'U3S', 'night_flag' => '0', 'year' => '2023', 'month' => '9'),
            379 => array('associate_id' => '23B122714N', 'in_date' => '2023-09-02', 'att_status' => 'h', 'Shift' => '', 'remarks' => '', 'Shift Start' => '', 'Shift End' => '', 'hr_shift_code' => 'THREEDA', 'night_flag' => '', 'year' => '2023', 'month' => '9'),
            380 => array('associate_id' => '23B122714N', 'in_date' => '2023-09-03', 'att_status' => 'p', 'Shift' => 'B', 'remarks' => '', 'Shift Start' => '14:00:00', 'Shift End' => '22:00:00', 'hr_shift_code' => 'U3S-1', 'night_flag' => '0', 'year' => '2023', 'month' => '9'),
            381 => array('associate_id' => '23B122714N', 'in_date' => '2023-09-04', 'att_status' => 'p', 'Shift' => 'B', 'remarks' => '', 'Shift Start' => '14:00:00', 'Shift End' => '22:00:00', 'hr_shift_code' => 'U3S-1', 'night_flag' => '0', 'year' => '2023', 'month' => '9'),
            382 => array('associate_id' => '23B122714N', 'in_date' => '2023-09-05', 'att_status' => 'p', 'Shift' => 'B', 'remarks' => '', 'Shift Start' => '14:00:00', 'Shift End' => '22:00:00', 'hr_shift_code' => 'U3S-1', 'night_flag' => '0', 'year' => '2023', 'month' => '9'),
            383 => array('associate_id' => '23B122714N', 'in_date' => '2023-09-06', 'att_status' => 'p', 'Shift' => 'B', 'remarks' => '', 'Shift Start' => '14:00:00', 'Shift End' => '22:00:00', 'hr_shift_code' => 'U3S-1', 'night_flag' => '0', 'year' => '2023', 'month' => '9'),
            384 => array('associate_id' => '23B122714N', 'in_date' => '2023-09-07', 'att_status' => 'p', 'Shift' => 'B', 'remarks' => '', 'Shift Start' => '14:00:00', 'Shift End' => '22:00:00', 'hr_shift_code' => 'U3S-1', 'night_flag' => '0', 'year' => '2023', 'month' => '9'),
            385 => array('associate_id' => '23B122714N', 'in_date' => '2023-09-08', 'att_status' => 'p', 'Shift' => 'B', 'remarks' => '', 'Shift Start' => '14:00:00', 'Shift End' => '22:00:00', 'hr_shift_code' => 'U3S-1', 'night_flag' => '0', 'year' => '2023', 'month' => '9'),
            386 => array('associate_id' => '23B122714N', 'in_date' => '2023-09-09', 'att_status' => 'h', 'Shift' => '', 'remarks' => '', 'Shift Start' => '', 'Shift End' => '', 'hr_shift_code' => 'THREEDA', 'night_flag' => '', 'year' => '2023', 'month' => '9'),
            387 => array('associate_id' => '23B122714N', 'in_date' => '2023-09-10', 'att_status' => 'h', 'Shift' => 'C', 'remarks' => 'Substitute Eid-Ul-Azha 2023-06-28', 'Shift Start' => '22:00:00', 'Shift End' => '06:00:00', 'hr_shift_code' => 'U3S-2', 'night_flag' => '1', 'year' => '2023', 'month' => '9'),
            388 => array('associate_id' => '23B122714N', 'in_date' => '2023-09-11', 'att_status' => 'h', 'Shift' => 'C', 'remarks' => 'Substitute Eid-Ul-Azha 2023-06-29', 'Shift Start' => '22:00:00', 'Shift End' => '06:00:00', 'hr_shift_code' => 'U3S-2', 'night_flag' => '1', 'year' => '2023', 'month' => '9'),
            389 => array('associate_id' => '23B122714N', 'in_date' => '2023-09-12', 'att_status' => 'p', 'Shift' => 'C', 'remarks' => '', 'Shift Start' => '22:00:00', 'Shift End' => '06:00:00', 'hr_shift_code' => 'U3S-2', 'night_flag' => '1', 'year' => '2023', 'month' => '9'),
            390 => array('associate_id' => '23B122714N', 'in_date' => '2023-09-13', 'att_status' => 'p', 'Shift' => 'C', 'remarks' => '', 'Shift Start' => '22:00:00', 'Shift End' => '06:00:00', 'hr_shift_code' => 'U3S-2', 'night_flag' => '1', 'year' => '2023', 'month' => '9'),
            391 => array('associate_id' => '23B122714N', 'in_date' => '2023-09-14', 'att_status' => 'p', 'Shift' => 'C', 'remarks' => '', 'Shift Start' => '22:00:00', 'Shift End' => '06:00:00', 'hr_shift_code' => 'U3S-2', 'night_flag' => '1', 'year' => '2023', 'month' => '9'),
            392 => array('associate_id' => '23B122714N', 'in_date' => '2023-09-15', 'att_status' => 'p', 'Shift' => 'C', 'remarks' => '', 'Shift Start' => '22:00:00', 'Shift End' => '06:00:00', 'hr_shift_code' => 'U3S-2', 'night_flag' => '1', 'year' => '2023', 'month' => '9'),
            393 => array('associate_id' => '23B122714N', 'in_date' => '2023-09-16', 'att_status' => 'h', 'Shift' => '', 'remarks' => '', 'Shift Start' => '', 'Shift End' => '', 'hr_shift_code' => 'THREEDA', 'night_flag' => '', 'year' => '2023', 'month' => '9'),
            394 => array('associate_id' => '23B122714N', 'in_date' => '2023-09-17', 'att_status' => 'p', 'Shift' => 'A', 'remarks' => '', 'Shift Start' => '06:00:00', 'Shift End' => '14:00:00', 'hr_shift_code' => 'U3S', 'night_flag' => '0', 'year' => '2023', 'month' => '9'),
            395 => array('associate_id' => '23B122714N', 'in_date' => '2023-09-18', 'att_status' => 'p', 'Shift' => 'A', 'remarks' => '', 'Shift Start' => '06:00:00', 'Shift End' => '14:00:00', 'hr_shift_code' => 'U3S', 'night_flag' => '0', 'year' => '2023', 'month' => '9'),
            396 => array('associate_id' => '23B122714N', 'in_date' => '2023-09-19', 'att_status' => 'p', 'Shift' => 'A', 'remarks' => '', 'Shift Start' => '06:00:00', 'Shift End' => '14:00:00', 'hr_shift_code' => 'U3S', 'night_flag' => '0', 'year' => '2023', 'month' => '9'),
            397 => array('associate_id' => '23B122714N', 'in_date' => '2023-09-20', 'att_status' => 'p', 'Shift' => 'A', 'remarks' => '', 'Shift Start' => '06:00:00', 'Shift End' => '14:00:00', 'hr_shift_code' => 'U3S', 'night_flag' => '0', 'year' => '2023', 'month' => '9'),
            398 => array('associate_id' => '23B122714N', 'in_date' => '2023-09-21', 'att_status' => 'p', 'Shift' => 'A', 'remarks' => '', 'Shift Start' => '06:00:00', 'Shift End' => '14:00:00', 'hr_shift_code' => 'U3S', 'night_flag' => '0', 'year' => '2023', 'month' => '9'),
            399 => array('associate_id' => '23B122714N', 'in_date' => '2023-09-22', 'att_status' => 'p', 'Shift' => 'A', 'remarks' => '', 'Shift Start' => '06:00:00', 'Shift End' => '14:00:00', 'hr_shift_code' => 'U3S', 'night_flag' => '0', 'year' => '2023', 'month' => '9'),
            400 => array('associate_id' => '23B122714N', 'in_date' => '2023-09-23', 'att_status' => 'h', 'Shift' => '', 'remarks' => '', 'Shift Start' => '', 'Shift End' => '', 'hr_shift_code' => 'THREEDA', 'night_flag' => '', 'year' => '2023', 'month' => '9'),
            401 => array('associate_id' => '23B122714N', 'in_date' => '2023-09-24', 'att_status' => 'p', 'Shift' => 'B', 'remarks' => '', 'Shift Start' => '14:00:00', 'Shift End' => '22:00:00', 'hr_shift_code' => 'U3S-1', 'night_flag' => '0', 'year' => '2023', 'month' => '9'),
            402 => array('associate_id' => '23B122714N', 'in_date' => '2023-09-25', 'att_status' => 'p', 'Shift' => 'B', 'remarks' => '', 'Shift Start' => '14:00:00', 'Shift End' => '22:00:00', 'hr_shift_code' => 'U3S-1', 'night_flag' => '0', 'year' => '2023', 'month' => '9'),
            403 => array('associate_id' => '23B122714N', 'in_date' => '2023-09-26', 'att_status' => 'p', 'Shift' => 'B', 'remarks' => '', 'Shift Start' => '14:00:00', 'Shift End' => '22:00:00', 'hr_shift_code' => 'U3S-1', 'night_flag' => '0', 'year' => '2023', 'month' => '9'),
            404 => array('associate_id' => '23B122714N', 'in_date' => '2023-09-27', 'att_status' => 'p', 'Shift' => 'B', 'remarks' => '', 'Shift Start' => '14:00:00', 'Shift End' => '22:00:00', 'hr_shift_code' => 'U3S-1', 'night_flag' => '0', 'year' => '2023', 'month' => '9'),
        );
    
        $associateIds = array_values(array_unique(array_column($data, 'associate_id')));
        // dd($associateIds);
        $basicInfo = DB::table('hr_as_basic_info')
            ->select('as_id', 'associate_id', 'as_line_id')
            ->whereIn('associate_id', $associateIds)
            ->get()
            ->keyBy('associate_id');
        $asIds = array_column($basicInfo->toArray(), 'as_id');
        // dd($start_date, $end_date, $buyer->table_alias, $asIds);

        // remove those employee att
        $d = DB::table('hr_buyer_att_'.$buyer->table_alias)
                ->where('in_date','>=', $start_date)
                ->where('in_date','<=', $end_date)
                // ->where('in_date', $start_date)
                ->whereIn('as_id', $asIds)
                ->delete();
                // ->get();
        $dataSheet = collect($data)->groupBy('associate_id');
        /*dd($asIds, collect($d)->pluck('as_id')->unique()->values()->toArray(),$d);
        $ddd = array_diff($asIds, collect($d)->pluck('as_id')->unique()->values()->toArray());
        dd($ddd);
        dd($start_date, $end_date, $buyer->table_alias, $asIds, $d);*/
        // process att
        $insert = [];
        foreach ($dataSheet as $key => $daValue) {
            $associate_id = collect($daValue)->pluck('associate_id')->first();
            $basic = $basicInfo[$associate_id]??'';
            
            $as_id = $basic->as_id;
            $line_id = $basic->as_line_id;
            foreach ($daValue as $key => $value) {
                $value['in_date'] = date('Y-m-d', strtotime($value['in_date']));
                $inDate = $value['in_date'];
                $additional_flag = 0;
                if($value['att_status'] == 'p'){
                    $outDate = $value['in_date'];
                    if($value['night_flag'] == 1){
                        $outDate = date('Y-m-d', strtotime('+1 day', strTotime($outDate)));
                    }
                    if($value['Shift Start'] == '6:00:00'){
                        $shift_start = '06:00:00';
                    }elseif ($value['Shift Start'] == '8:00:00') {
                        $shift_start = '08:00:00';
                    }else{
                        $shift_start = $value['Shift Start'];
                    }
                    // $shift_start = $value['Shift Start'] == '6:00:00'?'06:00:00':$value['Shift Start'];
                    $shift_end = $value['Shift End'] == '6:00:00'?'06:00:00':$value['Shift End'];
                    $inDateTime = $inDate.' '.$shift_start;
                    $outDateTime = $outDate.' '.$shift_end;
                    $in_time = Carbon::parse($inDateTime)->format('Y-m-d H:i:s');
                    $in_time = Carbon::parse($in_time)->subSeconds(rand(0,600))->format('Y-m-d H:i:s');
                    $out_time = Carbon::parse($outDateTime)->format('Y-m-d H:i:s');
                    $out_time = Carbon::parse($out_time)->addSeconds(rand(0,400))->format('Y-m-d H:i:s');
                    
                    if($value['remarks'] == 'Festival'){
                        $additional_flag = 2;
                        $value['remarks']  = 'General';
                    }
                }else{
                    $in_time = null;
                    $out_time = null;
                }
                if($value['hr_shift_code'] == ''){
                    $value['hr_shift_code'] = $shift_code??'C1';  // 2=C1, 3=THREEDA, 8=D
                }
                $shift_code = $value['hr_shift_code'];
                $insert[] = [
                    'as_id' => $as_id,
                    'in_date' => $inDate,
                    'in_time' => $in_time,
                    'out_time' => $out_time,
                    'att_status' => $value['att_status'],
                    'remarks' => $value['remarks'],
                    'hr_shift_code' => $value['hr_shift_code'],
                    'ot_hour' => 0,
                    'late_status' => 0,
                    'line_id' => $line_id,
                    'additional_flag' => $additional_flag,
                    'created_at' => date('Y-m-d H:i:s'),
                    'created_by' => 41
                ];
            }
            
        }
        // dd($buyer, $month, $year, $insert);
        // insert bulk
        if(count($insert) > 0){
            $chunk = collect($insert)->chunk(100);
            foreach ($chunk as $key => $n) {        
                DB::table('hr_buyer_att_'.$buyer->table_alias)->insert(collect($n)->toArray());
            }
        }
        // process salary
        $queue = (new ProcessBuyerSalary($buyer, $month, $year, $asIds))
        ->delay(Carbon::now()->addSeconds(2));
        dispatch($queue);

        dd($start_date, $end_date, $month, $year, $buyerId);
    }

    public function buyerSalaryProcess($value='')
    {
        $buyerId = 5; //3 = ceil2, 4 = ceil4, 8 =ceil, 9=mbm
        
        $insert = [
            1968
        ];
        // dd($insert);
        $date = '2023-05-01';

        $buyer = DB::table('hr_buyer_template')->where('id', $buyerId)->first();

        $queue = (new ProcessBuyerSalary($buyer, date('m', strtotime($date)), date('Y', strtotime($date)), ($insert)))
        // ->onQueue('buyersalary')
        ->delay(Carbon::now()->addSeconds(2));
        dispatch($queue);
    }

    public function buyerHolidayProcessWithSalary($value='')
    {
        // 
        $buyerId = 3; //3 = ceil2, 4 = ceil4, 5=cew2, 7=aql2, 8 =ceil, 9=mbm
        $buyer = DB::table('hr_buyer_template')->where('id', $buyerId)->first();
        $data = [];
        $monthWiseData = collect($data)->groupBy('month', true);
        // dd($monthWiseData);
        foreach ($monthWiseData as $key => $dataMon) {
            $associateIds = array_values(array_unique(array_column($dataMon->toArray(), 'associate_id')));
            $basicInfo = DB::table('hr_as_basic_info')
                ->select('as_id', 'associate_id', 'as_line_id')
                ->whereIn('associate_id', $associateIds)
                ->get()
                ->keyBy('associate_id');
            $asIds = array_unique(array_column($basicInfo->toArray(), 'as_id'));
            $as_date = collect($dataMon)->whereNotNull('date')->pluck('date')->first();
            $month = date('m', strtotime($as_date));
            $year = date('Y', strtotime($as_date));
            // dd($buyer, $month, $year, $asIds);
            foreach ($dataMon as $key => $daValue) {
                $basic = $basicInfo[$daValue['associate_id']]??'';
                $as_id = $basic->as_id;
                $in_date = date('Y-m-d', strtotime($daValue['date']));
                DB::table('hr_buyer_att_'.$buyer->table_alias)
                ->where('as_id', $as_id)
                ->where('in_date', $in_date)
                ->update([
                    'in_time' => null,
                    'out_time' => null,
                    'att_status' => 'h',
                    'remarks' => $daValue['comment'],
                    'additional_flag' => 0
                ]);
            }
            $queue = (new ProcessBuyerSalary($buyer, $month, $year, $asIds))
            ->delay(Carbon::now()->addSeconds(2));
            dispatch($queue);
        }
        dd("HJ");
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
        $month = '08';
        $year = '2023';
        // $data = array(
        //     '16F075016L' => array('amount' => '11424'),
        // );
        $ruleId = 26;
        $flag = 1;
        $associateId = [
            '09C027010E',
            '06D027013E'
        ];
        // dd($associateId);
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
                if(isset($flag) && $flag == 1){
                    $remaining = $remaining*2;
                }
                $master = SalaryAdjustMaster::firstOrNew([
                    'associate_id' => $key,
                    'month' => $month,
                    'year' => $year,
                ]);
                $master->save();
                $insert[] = [
                    'salary_adjust_master_id' => $master->id,
                    'date' => '2023-08-01',
                    'type' => 4,
                    'amount' => number_format((float) $remaining, 2, '.', ''),
                    'comment' => 'Bonus Area',
                ];
            } else {
                $e[$key] = $currentBasic . ' ' . $a->amount;
            }
        }
        // dd($insert);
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

    public function salaryDeduction()
    {
        $month = 7;
        $year = 2023;
        $data = [];
        $insert = [];
        foreach ($data as $key => $a) {
            $insert[] = [
                'associate_id' => $a['associate_id'],
                'month' => $month,
                'year' => $year,
                'tiffin_deduct' => $a['tiffin_deduct'],
                'dinner_deduct' => $a['dinner_deduct'],
                'production_deduct' => $a['production_deduct'],
            ];
        }

        // dd(collect($insert)->where('associate_id', '22A117867N'));
        // dd($insert);
        if (count($insert) > 0) {
            $chunk = collect($insert)->chunk(100);
            foreach ($chunk as $key => $n) {
                DB::table('hr_salary_add_deduct')->insertOrIgnore(collect($n)->toArray());
            }
        }
        // return $e;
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
            0 => array('associate_id' => '19H102790N', 'current_salary' => '9769', 'increment_amount' => '396.00'),
            1 => array('associate_id' => '19H102829N', 'current_salary' => '8971', 'increment_amount' => '356.00'),
            2 => array('associate_id' => '19H102831N', 'current_salary' => '8971', 'increment_amount' => '356.00'),
            3 => array('associate_id' => '19H102833N', 'current_salary' => '9434', 'increment_amount' => '379.00'),
            4 => array('associate_id' => '19H102846N', 'current_salary' => '8971', 'increment_amount' => '356.00'),
            5 => array('associate_id' => '19H103184N', 'current_salary' => '10834', 'increment_amount' => '449.00'),
            6 => array('associate_id' => '19H103195N', 'current_salary' => '10100', 'increment_amount' => '413.00'),
            7 => array('associate_id' => '19H103198N', 'current_salary' => '10834', 'increment_amount' => '449.00'),
            8 => array('associate_id' => '19H103200N', 'current_salary' => '10876', 'increment_amount' => '451.00'),
            9 => array('associate_id' => '19H103380N', 'current_salary' => '11186', 'increment_amount' => '467.00'),
            10 => array('associate_id' => '19H103383N', 'current_salary' => '10441', 'increment_amount' => '430.00'),
            11 => array('associate_id' => '19H103452N', 'current_salary' => '11186', 'increment_amount' => '467.00'),
            12 => array('associate_id' => '19H103453N', 'current_salary' => '11164', 'increment_amount' => '466.00'),
            13 => array('associate_id' => '19H103455N', 'current_salary' => '11421', 'increment_amount' => '479.00'),
            14 => array('associate_id' => '19H103457N', 'current_salary' => '10599', 'increment_amount' => '437.00'),
            15 => array('associate_id' => '19H104198N', 'current_salary' => '10633', 'increment_amount' => '439.00'),
            16 => array('associate_id' => '19H104358N', 'current_salary' => '15338', 'increment_amount' => '674.00'),
            17 => array('associate_id' => '19H105709N', 'current_salary' => '8971', 'increment_amount' => '356.00'),
            18 => array('associate_id' => '19H105745N', 'current_salary' => '8971', 'increment_amount' => '356.00'),
            19 => array('associate_id' => '19H105760N', 'current_salary' => '9511', 'increment_amount' => '383.00'),
            20 => array('associate_id' => '19H105803N', 'current_salary' => '9623', 'increment_amount' => '389.00'),
            21 => array('associate_id' => '19H105809N', 'current_salary' => '9642', 'increment_amount' => '390.00'),
            22 => array('associate_id' => '20H107341N', 'current_salary' => '19105', 'increment_amount' => '863.00'),
            23 => array('associate_id' => '20H107345N', 'current_salary' => '19656', 'increment_amount' => '890.00'),
            24 => array('associate_id' => '21H113856N', 'current_salary' => '8308', 'increment_amount' => '323.00'),
            25 => array('associate_id' => '21H113857N', 'current_salary' => '10681', 'increment_amount' => '442.00'),
            26 => array('associate_id' => '21H113865N', 'current_salary' => '10408', 'increment_amount' => '428.00'),
            27 => array('associate_id' => '21H113866N', 'current_salary' => '10198', 'increment_amount' => '417.00'),
            28 => array('associate_id' => '21H113869N', 'current_salary' => '11360', 'increment_amount' => '476.00'),
            29 => array('associate_id' => '21H113874N', 'current_salary' => '10051', 'increment_amount' => '410.00'),
            30 => array('associate_id' => '21H113878N', 'current_salary' => '8900', 'increment_amount' => '353.00'),
            31 => array('associate_id' => '21H113880N', 'current_salary' => '15658', 'increment_amount' => '690.00'),
            32 => array('associate_id' => '21H113885N', 'current_salary' => '8989', 'increment_amount' => '357.00'),
            33 => array('associate_id' => '21H113888N', 'current_salary' => '8938', 'increment_amount' => '354.00'),
            34 => array('associate_id' => '21H113895N', 'current_salary' => '11106', 'increment_amount' => '463.00'),
            35 => array('associate_id' => '21H113896N', 'current_salary' => '9641', 'increment_amount' => '390.00'),
            36 => array('associate_id' => '21H113897N', 'current_salary' => '8623', 'increment_amount' => '339.00'),
            37 => array('associate_id' => '21H113906N', 'current_salary' => '10198', 'increment_amount' => '417.00'),
            38 => array('associate_id' => '21H113967N', 'current_salary' => '10424', 'increment_amount' => '429.00'),
            39 => array('associate_id' => '21H113969N', 'current_salary' => '8916', 'increment_amount' => '353.00'),
            40 => array('associate_id' => '21H113979N', 'current_salary' => '10513', 'increment_amount' => '433.00'),
            41 => array('associate_id' => '21H113980N', 'current_salary' => '8938', 'increment_amount' => '354.00'),
            42 => array('associate_id' => '21H113982N', 'current_salary' => '8938', 'increment_amount' => '354.00'),
            43 => array('associate_id' => '21H113987N', 'current_salary' => '8308', 'increment_amount' => '323.00'),
            44 => array('associate_id' => '21H113993N', 'current_salary' => '9129', 'increment_amount' => '364.00'),
            45 => array('associate_id' => '21H114001N', 'current_salary' => '10303', 'increment_amount' => '423.00'),
            46 => array('associate_id' => '21H114015N', 'current_salary' => '8518', 'increment_amount' => '333.00'),
            47 => array('associate_id' => '21H114030N', 'current_salary' => '8308', 'increment_amount' => '323.00'),
            48 => array('associate_id' => '21H114036N', 'current_salary' => '8308', 'increment_amount' => '323.00'),
            49 => array('associate_id' => '21H114039N', 'current_salary' => '8308', 'increment_amount' => '323.00'),
            50 => array('associate_id' => '21H114060N', 'current_salary' => '8308', 'increment_amount' => '323.00'),
            51 => array('associate_id' => '21H114095N', 'current_salary' => '8308', 'increment_amount' => '323.00'),
            52 => array('associate_id' => '21H114101N', 'current_salary' => '8308', 'increment_amount' => '323.00'),
            53 => array('associate_id' => '21H114104N', 'current_salary' => '9891', 'increment_amount' => '402.00'),
            54 => array('associate_id' => '21H114110N', 'current_salary' => '8308', 'increment_amount' => '323.00'),
            55 => array('associate_id' => '21H114111N', 'current_salary' => '9094', 'increment_amount' => '362.00'),
            56 => array('associate_id' => '21H114113N', 'current_salary' => '9594', 'increment_amount' => '387.00'),
            57 => array('associate_id' => '21H501788O', 'current_salary' => '9778', 'increment_amount' => '396.00'),
            58 => array('associate_id' => '21H501789O', 'current_salary' => '9673', 'increment_amount' => '391.00'),
            59 => array('associate_id' => '21H114120N', 'current_salary' => '11382', 'increment_amount' => '477.00'),
            60 => array('associate_id' => '21H114137N', 'current_salary' => '8623', 'increment_amount' => '339.00'),
            61 => array('associate_id' => '21H114138N', 'current_salary' => '10198', 'increment_amount' => '417.00'),
            62 => array('associate_id' => '21H114142N', 'current_salary' => '9000', 'increment_amount' => '358.00'),
            63 => array('associate_id' => '21H114148N', 'current_salary' => '10571', 'increment_amount' => '436.00'),
            64 => array('associate_id' => '21H065237K', 'current_salary' => '9148', 'increment_amount' => '365.00'),
            65 => array('associate_id' => '21H114161N', 'current_salary' => '8308', 'increment_amount' => '323.00'),
            66 => array('associate_id' => '21H114170N', 'current_salary' => '8749', 'increment_amount' => '345.00'),
            67 => array('associate_id' => '21H114174N', 'current_salary' => '10198', 'increment_amount' => '417.00'),
            68 => array('associate_id' => '21H114186N', 'current_salary' => '8308', 'increment_amount' => '323.00'),
            69 => array('associate_id' => '21H114191N', 'current_salary' => '8308', 'increment_amount' => '323.00'),
            70 => array('associate_id' => '21H114192N', 'current_salary' => '9678', 'increment_amount' => '391.00'),
            71 => array('associate_id' => '21H114203N', 'current_salary' => '10681', 'increment_amount' => '442.00'),
            72 => array('associate_id' => '21H114217N', 'current_salary' => '10618', 'increment_amount' => '438.00'),
            73 => array('associate_id' => '21H114250N', 'current_salary' => '11320', 'increment_amount' => '474.00'),
            74 => array('associate_id' => '21H501813O', 'current_salary' => '9673', 'increment_amount' => '391.00'),
            75 => array('associate_id' => '21H114283N', 'current_salary' => '8308', 'increment_amount' => '323.00'),
            76 => array('associate_id' => '21H114289N', 'current_salary' => '8308', 'increment_amount' => '323.00'),
            77 => array('associate_id' => '21H114296N', 'current_salary' => '8308', 'increment_amount' => '323.00'),
            78 => array('associate_id' => '21H114298N', 'current_salary' => '8308', 'increment_amount' => '323.00'),
            79 => array('associate_id' => '21H114311N', 'current_salary' => '8308', 'increment_amount' => '323.00'),
            80 => array('associate_id' => '21H114326N', 'current_salary' => '10104', 'increment_amount' => '413.00'),
            81 => array('associate_id' => '21H114336N', 'current_salary' => '9000', 'increment_amount' => '358.00'),
            82 => array('associate_id' => '21H114343N', 'current_salary' => '9998', 'increment_amount' => '488.00'),
            83 => array('associate_id' => '21H114344N', 'current_salary' => '8518', 'increment_amount' => '333.00'),
            84 => array('associate_id' => '21H114346N', 'current_salary' => '10828', 'increment_amount' => '449.00'),
            85 => array('associate_id' => '21H114392N', 'current_salary' => '9660', 'increment_amount' => '391.00'),
            86 => array('associate_id' => '21H065238K', 'current_salary' => '9148', 'increment_amount' => '365.00'),
            87 => array('associate_id' => '21H114395N', 'current_salary' => '10051', 'increment_amount' => '410.00'),
            88 => array('associate_id' => '21H114396N', 'current_salary' => '9465', 'increment_amount' => '381.00'),
            89 => array('associate_id' => '21H501837O', 'current_salary' => '9883', 'increment_amount' => '402.00'),
            90 => array('associate_id' => '21H114435N', 'current_salary' => '9227', 'increment_amount' => '369.00'),
            91 => array('associate_id' => '21H114436N', 'current_salary' => '9252', 'increment_amount' => '370.00'),
            92 => array('associate_id' => '21H114438N', 'current_salary' => '9903', 'increment_amount' => '403.00'),
            93 => array('associate_id' => '21H114455N', 'current_salary' => '8308', 'increment_amount' => '323.00'),
            94 => array('associate_id' => '21H114465N', 'current_salary' => '9998', 'increment_amount' => '407.00'),
            95 => array('associate_id' => '21H114466N', 'current_salary' => '11104', 'increment_amount' => '463.00'),
            96 => array('associate_id' => '21H114477N', 'current_salary' => '8420', 'increment_amount' => '329.00'),
            97 => array('associate_id' => '21H114592N', 'current_salary' => '9568', 'increment_amount' => '386.00'),
            98 => array('associate_id' => '21H114612N', 'current_salary' => '10513', 'increment_amount' => '433.00'),
            99 => array('associate_id' => '21H501873O', 'current_salary' => '9182', 'increment_amount' => '513.00'),
            100 => array('associate_id' => '21H114632N', 'current_salary' => '10987', 'increment_amount' => '457.00'),
            101 => array('associate_id' => '21H114653N', 'current_salary' => '11063', 'increment_amount' => '461.00'),
            102 => array('associate_id' => '21H114663N', 'current_salary' => '10036', 'increment_amount' => '409.00'),
            103 => array('associate_id' => '21H114664N', 'current_salary' => '9771', 'increment_amount' => '396.00'),
            104 => array('associate_id' => '21H114667N', 'current_salary' => '11427', 'increment_amount' => '479.00'),
            105 => array('associate_id' => '21H114669N', 'current_salary' => '10933', 'increment_amount' => '454.00'),
            106 => array('associate_id' => '21H114670N', 'current_salary' => '9660', 'increment_amount' => '391.00'),
            107 => array('associate_id' => '21H114674N', 'current_salary' => '8308', 'increment_amount' => '323.00'),
            108 => array('associate_id' => '21H114679N', 'current_salary' => '8308', 'increment_amount' => '323.00'),
            109 => array('associate_id' => '21H114688N', 'current_salary' => '9998', 'increment_amount' => '407.00'),
            110 => array('associate_id' => '21H114689N', 'current_salary' => '9959', 'increment_amount' => '405.00'),
            111 => array('associate_id' => '21H114690N', 'current_salary' => '9959', 'increment_amount' => '454.00'),
            112 => array('associate_id' => '21H114699N', 'current_salary' => '8308', 'increment_amount' => '323.00'),
            113 => array('associate_id' => '21H114715N', 'current_salary' => '10469', 'increment_amount' => '431.00'),
            114 => array('associate_id' => '21H501892O', 'current_salary' => '9883', 'increment_amount' => '402.00'),
            115 => array('associate_id' => '21H501893O', 'current_salary' => '8749', 'increment_amount' => '482.00'),
            116 => array('associate_id' => '21H114774N', 'current_salary' => '9300', 'increment_amount' => '373.00'),
            117 => array('associate_id' => '21H114792N', 'current_salary' => '18808', 'increment_amount' => '848.00'),
            118 => array('associate_id' => '21H000644A', 'current_salary' => '8702', 'increment_amount' => '343.00'),
            119 => array('associate_id' => '21H114818N', 'current_salary' => '9699', 'increment_amount' => '392.00'),
            120 => array('associate_id' => '21H114822N', 'current_salary' => '10408', 'increment_amount' => '428.00'),
            121 => array('associate_id' => '21H114830N', 'current_salary' => '8798', 'increment_amount' => '347.00'),
            122 => array('associate_id' => '21H114841N', 'current_salary' => '10303', 'increment_amount' => '423.00'),
            123 => array('associate_id' => '21H114854N', 'current_salary' => '8308', 'increment_amount' => '323.00'),
            124 => array('associate_id' => '21H114871N', 'current_salary' => '10571', 'increment_amount' => '436.00'),
            125 => array('associate_id' => '21H501908O', 'current_salary' => '8833', 'increment_amount' => '488.00'),
            126 => array('associate_id' => '21H114878N', 'current_salary' => '8308', 'increment_amount' => '323.00'),
            127 => array('associate_id' => '21H114912N', 'current_salary' => '8798', 'increment_amount' => '347.00'),
            128 => array('associate_id' => '21H114955N', 'current_salary' => '10785', 'increment_amount' => '447'),
            129 => array('associate_id' => '21H114956N', 'current_salary' => '9447', 'increment_amount' => '380'),
            130 => array('associate_id' => '21H114963N', 'current_salary' => '10565', 'increment_amount' => '436'),
            131 => array('associate_id' => '21H114980N', 'current_salary' => '10701', 'increment_amount' => '443'),
            132 => array('associate_id' => '21H114981N', 'current_salary' => '9883', 'increment_amount' => '402'),
            133 => array('associate_id' => '21H114982N', 'current_salary' => '10913', 'increment_amount' => '453'),
            134 => array('associate_id' => '21H114989N', 'current_salary' => '10829', 'increment_amount' => '449'),
            135 => array('associate_id' => '21H114999N', 'current_salary' => '8308', 'increment_amount' => '323'),
            136 => array('associate_id' => '21H115000N', 'current_salary' => '8308', 'increment_amount' => '323'),
            137 => array('associate_id' => '21H115010N', 'current_salary' => '11019', 'increment_amount' => '458'),
            138 => array('associate_id' => '21H115011N', 'current_salary' => '10785', 'increment_amount' => '447'),
            139 => array('associate_id' => '21H115014N', 'current_salary' => '11106', 'increment_amount' => '463'),
            140 => array('associate_id' => '21H115015N', 'current_salary' => '9036', 'increment_amount' => '359'),
            141 => array('associate_id' => '21H115026N', 'current_salary' => '16708', 'increment_amount' => '743'),
            142 => array('associate_id' => '21H115027N', 'current_salary' => '11019', 'increment_amount' => '458'),
            143 => array('associate_id' => '21H501923O', 'current_salary' => '8833', 'increment_amount' => '488'),
            144 => array('associate_id' => '21H115035N', 'current_salary' => '9141', 'increment_amount' => '365'),
            145 => array('associate_id' => '21H115053N', 'current_salary' => '9940', 'increment_amount' => '405'),
            146 => array('associate_id' => '21H115055N', 'current_salary' => '10211', 'increment_amount' => '418'),
            147 => array('associate_id' => '21H115060N', 'current_salary' => '9067', 'increment_amount' => '361'),
            148 => array('associate_id' => '21H115062N', 'current_salary' => '14608', 'increment_amount' => '638'),
            149 => array('associate_id' => '21H115063N', 'current_salary' => '8308', 'increment_amount' => '323'),
            150 => array('associate_id' => '21H115068N', 'current_salary' => '8308', 'increment_amount' => '323'),
            151 => array('associate_id' => '21H115070N', 'current_salary' => '8308', 'increment_amount' => '323'),
            152 => array('associate_id' => '21H115072N', 'current_salary' => '9998', 'increment_amount' => '407'),
            153 => array('associate_id' => '21H115083N', 'current_salary' => '10264', 'increment_amount' => '421'),
            154 => array('associate_id' => '21H115084N', 'current_salary' => '11427', 'increment_amount' => '479'),
            155 => array('associate_id' => '21H115085N', 'current_salary' => '10500', 'increment_amount' => '433'),
            156 => array('associate_id' => '21H115086N', 'current_salary' => '10093', 'increment_amount' => '412'),
            157 => array('associate_id' => '21H115087N', 'current_salary' => '10093', 'increment_amount' => '412'),
            158 => array('associate_id' => '21H115094N', 'current_salary' => '9959', 'increment_amount' => '405'),
            159 => array('associate_id' => '21H115102N', 'current_salary' => '11421', 'increment_amount' => '479'),
            160 => array('associate_id' => '21H115106N', 'current_salary' => '8308', 'increment_amount' => '323'),
            161 => array('associate_id' => '21H115113N', 'current_salary' => '10850', 'increment_amount' => '450'),
            162 => array('associate_id' => '21H115118N', 'current_salary' => '14083', 'increment_amount' => '612'),
            163 => array('associate_id' => '21H115123N', 'current_salary' => '11041', 'increment_amount' => '460'),
            164 => array('associate_id' => '21H115127N', 'current_salary' => '9715', 'increment_amount' => '393'),
            165 => array('associate_id' => '21H115134N', 'current_salary' => '18808', 'increment_amount' => '848'),
            166 => array('associate_id' => '21H115149N', 'current_salary' => '10152', 'increment_amount' => '415'),
            167 => array('associate_id' => '21H115153N', 'current_salary' => '9883', 'increment_amount' => '402'),
            168 => array('associate_id' => '21H115157N', 'current_salary' => '8308', 'increment_amount' => '323'),
            169 => array('associate_id' => '21H115176N', 'current_salary' => '10701', 'increment_amount' => '443'),
            170 => array('associate_id' => '21H115182N', 'current_salary' => '8815', 'increment_amount' => '348'),
            171 => array('associate_id' => '21H115185N', 'current_salary' => '8308', 'increment_amount' => '323'),
            172 => array('associate_id' => '21H115192N', 'current_salary' => '9465', 'increment_amount' => '381'),
            173 => array('associate_id' => '21H000650A', 'current_salary' => '8702', 'increment_amount' => '343'),
            174 => array('associate_id' => '22H120011N', 'current_salary' => '9800', 'increment_amount' => '398'),
            175 => array('associate_id' => '22H120014N', 'current_salary' => '10200', 'increment_amount' => '418'),
            176 => array('associate_id' => '22H120018N', 'current_salary' => '11250', 'increment_amount' => '470'),
            177 => array('associate_id' => '22H120019N', 'current_salary' => '11000', 'increment_amount' => '458'),
            178 => array('associate_id' => '22H120020N', 'current_salary' => '11000', 'increment_amount' => '458'),
            179 => array('associate_id' => '22H120021N', 'current_salary' => '9000', 'increment_amount' => '358'),
            180 => array('associate_id' => '22H120025N', 'current_salary' => '11400', 'increment_amount' => '478'),
            181 => array('associate_id' => '22H120027N', 'current_salary' => '10600', 'increment_amount' => '438'),
            182 => array('associate_id' => '22H120028N', 'current_salary' => '10400', 'increment_amount' => '428'),
            183 => array('associate_id' => '22H120029N', 'current_salary' => '10400', 'increment_amount' => '428'),
            184 => array('associate_id' => '22H120031N', 'current_salary' => '9500', 'increment_amount' => '383'),
            185 => array('associate_id' => '22H120033N', 'current_salary' => '10500', 'increment_amount' => '433'),
            186 => array('associate_id' => '22H502526O', 'current_salary' => '8800', 'increment_amount' => '486'),
            187 => array('associate_id' => '22H120034N', 'current_salary' => '10000', 'increment_amount' => '408'),
            188 => array('associate_id' => '22H120037N', 'current_salary' => '9800', 'increment_amount' => '398'),
            189 => array('associate_id' => '22H120038N', 'current_salary' => '9300', 'increment_amount' => '373'),
            190 => array('associate_id' => '22H120039N', 'current_salary' => '18000', 'increment_amount' => '808'),
            191 => array('associate_id' => '22H120041N', 'current_salary' => '9100', 'increment_amount' => '363'),
            192 => array('associate_id' => '22H120042N', 'current_salary' => '10500', 'increment_amount' => '433'),
            193 => array('associate_id' => '22H120046N', 'current_salary' => '10700', 'increment_amount' => '443'),
            194 => array('associate_id' => '22H120047N', 'current_salary' => '18500', 'increment_amount' => '833'),
            195 => array('associate_id' => '22H120048N', 'current_salary' => '8600', 'increment_amount' => '338'),
            196 => array('associate_id' => '22H120050N', 'current_salary' => '9200', 'increment_amount' => '368'),
            197 => array('associate_id' => '22H120055N', 'current_salary' => '9800', 'increment_amount' => '398'),
            198 => array('associate_id' => '22H120057N', 'current_salary' => '10100', 'increment_amount' => '413'),
            199 => array('associate_id' => '22H120067N', 'current_salary' => '10000', 'increment_amount' => '408'),
            200 => array('associate_id' => '22H120072N', 'current_salary' => '9200', 'increment_amount' => '368'),
            201 => array('associate_id' => '22H120080N', 'current_salary' => '10500', 'increment_amount' => '433'),
            202 => array('associate_id' => '22H120083N', 'current_salary' => '10600', 'increment_amount' => '438'),
            203 => array('associate_id' => '22H120085N', 'current_salary' => '10800', 'increment_amount' => '448'),
            204 => array('associate_id' => '22H120086N', 'current_salary' => '10600', 'increment_amount' => '438'),
            205 => array('associate_id' => '22H120089N', 'current_salary' => '8600', 'increment_amount' => '338'),
            206 => array('associate_id' => '22H120090N', 'current_salary' => '10400', 'increment_amount' => '428'),
            207 => array('associate_id' => '22H120092N', 'current_salary' => '10900', 'increment_amount' => '453'),
            208 => array('associate_id' => '22H120098N', 'current_salary' => '8000', 'increment_amount' => '308'),
            209 => array('associate_id' => '22H120100N', 'current_salary' => '10000', 'increment_amount' => '408'),
            210 => array('associate_id' => '22H120102N', 'current_salary' => '10000', 'increment_amount' => '408'),
            211 => array('associate_id' => '22H120105N', 'current_salary' => '9500', 'increment_amount' => '383'),
            212 => array('associate_id' => '22H120106N', 'current_salary' => '8000', 'increment_amount' => '308'),
            213 => array('associate_id' => '22H120107N', 'current_salary' => '9800', 'increment_amount' => '398'),
            214 => array('associate_id' => '22H000740A', 'current_salary' => '10775', 'increment_amount' => '446'),
            215 => array('associate_id' => '22H120130N', 'current_salary' => '9700', 'increment_amount' => '393'),
            216 => array('associate_id' => '22H502538O', 'current_salary' => '8800', 'increment_amount' => '486'),
            217 => array('associate_id' => '22H120132N', 'current_salary' => '10000', 'increment_amount' => '408'),
            218 => array('associate_id' => '22H120135N', 'current_salary' => '10800', 'increment_amount' => '448'),
            219 => array('associate_id' => '22H120137N', 'current_salary' => '9700', 'increment_amount' => '393'),
            220 => array('associate_id' => '22H120141N', 'current_salary' => '11300', 'increment_amount' => '473'),
            221 => array('associate_id' => '22H120146N', 'current_salary' => '10600', 'increment_amount' => '438'),
            222 => array('associate_id' => '22H120147N', 'current_salary' => '10600', 'increment_amount' => '438'),
            223 => array('associate_id' => '22H120151N', 'current_salary' => '9850', 'increment_amount' => '400'),
            224 => array('associate_id' => '22H120152N', 'current_salary' => '8420', 'increment_amount' => '329'),
            225 => array('associate_id' => '22H120159N', 'current_salary' => '8000', 'increment_amount' => '308'),
            226 => array('associate_id' => '22H120166N', 'current_salary' => '10600', 'increment_amount' => '438'),
            227 => array('associate_id' => '22H120170N', 'current_salary' => '10700', 'increment_amount' => '443'),
            228 => array('associate_id' => '22H120177N', 'current_salary' => '10800', 'increment_amount' => '448'),
            229 => array('associate_id' => '22H502542O', 'current_salary' => '9500', 'increment_amount' => '535'),
            230 => array('associate_id' => '22H120184N', 'current_salary' => '10300', 'increment_amount' => '423'),
            231 => array('associate_id' => '22H120185N', 'current_salary' => '10500', 'increment_amount' => '433'),
            232 => array('associate_id' => '22H120187N', 'current_salary' => '9700', 'increment_amount' => '393'),
            233 => array('associate_id' => '22H120188N', 'current_salary' => '10500', 'increment_amount' => '433'),
            234 => array('associate_id' => '22H000742A', 'current_salary' => '8375', 'increment_amount' => '326'),
            235 => array('associate_id' => '22H120251N', 'current_salary' => '9800', 'increment_amount' => '398'),
            236 => array('associate_id' => '22H120252N', 'current_salary' => '10100', 'increment_amount' => '413'),
            237 => array('associate_id' => '22H120254N', 'current_salary' => '10100', 'increment_amount' => '413'),
            238 => array('associate_id' => '22H120255N', 'current_salary' => '10300', 'increment_amount' => '464'),
            239 => array('associate_id' => '22H120256N', 'current_salary' => '10800', 'increment_amount' => '448'),
            240 => array('associate_id' => '22H120261N', 'current_salary' => '9500', 'increment_amount' => '383'),
            241 => array('associate_id' => '22H120268N', 'current_salary' => '8420', 'increment_amount' => '329'),
            242 => array('associate_id' => '22H120269N', 'current_salary' => '9400', 'increment_amount' => '378'),
            243 => array('associate_id' => '22H120270N', 'current_salary' => '9800', 'increment_amount' => '398'),
            244 => array('associate_id' => '22H120271N', 'current_salary' => '10600', 'increment_amount' => '438'),
            245 => array('associate_id' => '22H502551O', 'current_salary' => '9800', 'increment_amount' => '398'),
            246 => array('associate_id' => '22H120299N', 'current_salary' => '9800', 'increment_amount' => '398'),
            247 => array('associate_id' => '22H120301N', 'current_salary' => '19000', 'increment_amount' => '858'),
            248 => array('associate_id' => '22H120304N', 'current_salary' => '10900', 'increment_amount' => '453'),
            249 => array('associate_id' => '22H120305N', 'current_salary' => '10900', 'increment_amount' => '453'),
            250 => array('associate_id' => '22H120309N', 'current_salary' => '8700', 'increment_amount' => '343'),
            251 => array('associate_id' => '22H120311N', 'current_salary' => '10200', 'increment_amount' => '418'),
            252 => array('associate_id' => '22H120321N', 'current_salary' => '10800', 'increment_amount' => '448'),
            253 => array('associate_id' => '22H120325N', 'current_salary' => '8420', 'increment_amount' => '329'),
            254 => array('associate_id' => '22H120328N', 'current_salary' => '10775', 'increment_amount' => '446'),
            255 => array('associate_id' => '22H120330N', 'current_salary' => '8500', 'increment_amount' => '333'),
            256 => array('associate_id' => '22H120336N', 'current_salary' => '9800', 'increment_amount' => '516'),
            257 => array('associate_id' => '22H120341N', 'current_salary' => '8600', 'increment_amount' => '338'),
            258 => array('associate_id' => '22H120342N', 'current_salary' => '9500', 'increment_amount' => '383'),
            259 => array('associate_id' => '22H120344N', 'current_salary' => '11000', 'increment_amount' => '458'),
            260 => array('associate_id' => '22H120345N', 'current_salary' => '10000', 'increment_amount' => '408'),
            261 => array('associate_id' => '22H120346N', 'current_salary' => '11000', 'increment_amount' => '458'),
            262 => array('associate_id' => '22H502552O', 'current_salary' => '9800', 'increment_amount' => '398'),
            263 => array('associate_id' => '22H502553O', 'current_salary' => '8800', 'increment_amount' => '486'),
            264 => array('associate_id' => '22H120347N', 'current_salary' => '10500', 'increment_amount' => '433'),
            265 => array('associate_id' => '22H120348N', 'current_salary' => '10350', 'increment_amount' => '425'),
            266 => array('associate_id' => '22H502555O', 'current_salary' => '9700', 'increment_amount' => '393'),
            267 => array('associate_id' => '22H502558O', 'current_salary' => '8800', 'increment_amount' => '486'),
            268 => array('associate_id' => '22H120352N', 'current_salary' => '8500', 'increment_amount' => '333'),
            269 => array('associate_id' => '22H120357N', 'current_salary' => '10700', 'increment_amount' => '443'),
            270 => array('associate_id' => '22H502559O', 'current_salary' => '8800', 'increment_amount' => '486'),
            271 => array('associate_id' => '22H120358N', 'current_salary' => '9800', 'increment_amount' => '398'),
            272 => array('associate_id' => '22H120368N', 'current_salary' => '9500', 'increment_amount' => '383'),
            273 => array('associate_id' => '22H120370N', 'current_salary' => '10000', 'increment_amount' => '408'),
            274 => array('associate_id' => '22H120377N', 'current_salary' => '8000', 'increment_amount' => '308'),
            275 => array('associate_id' => '22H120381N', 'current_salary' => '9500', 'increment_amount' => '383'),
            276 => array('associate_id' => '22H120390N', 'current_salary' => '8500', 'increment_amount' => '333'),
            277 => array('associate_id' => '22H502565O', 'current_salary' => '8800', 'increment_amount' => '486'),
            278 => array('associate_id' => '22H120395N', 'current_salary' => '9500', 'increment_amount' => '383'),
            279 => array('associate_id' => '22H120396N', 'current_salary' => '9800', 'increment_amount' => '398'),
            280 => array('associate_id' => '22H120403N', 'current_salary' => '8000', 'increment_amount' => '308'),
            281 => array('associate_id' => '22H502566O', 'current_salary' => '9400', 'increment_amount' => '528'),
            282 => array('associate_id' => '22H120405N', 'current_salary' => '8000', 'increment_amount' => '308'),
            283 => array('associate_id' => '22H120409N', 'current_salary' => '9000', 'increment_amount' => '358'),
            284 => array('associate_id' => '22H120419N', 'current_salary' => '18000', 'increment_amount' => '808'),
            285 => array('associate_id' => '22H120421N', 'current_salary' => '8500', 'increment_amount' => '333'),
            286 => array('associate_id' => '22H120425N', 'current_salary' => '8300', 'increment_amount' => '323'),
            287 => array('associate_id' => '22H120426N', 'current_salary' => '8300', 'increment_amount' => '323'),
            288 => array('associate_id' => '22H502571O', 'current_salary' => '8800', 'increment_amount' => '486'),
            289 => array('associate_id' => '22H120433N', 'current_salary' => '8800', 'increment_amount' => '486'),
            290 => array('associate_id' => '22H120436N', 'current_salary' => '10500', 'increment_amount' => '433'),
            291 => array('associate_id' => '22H120438N', 'current_salary' => '10800', 'increment_amount' => '448'),
            292 => array('associate_id' => '22H120439N', 'current_salary' => '8420', 'increment_amount' => '329'),
            293 => array('associate_id' => '22H120440N', 'current_salary' => '11000', 'increment_amount' => '458'),
            294 => array('associate_id' => '22H120441N', 'current_salary' => '11000', 'increment_amount' => '458'),
            295 => array('associate_id' => '22H502577O', 'current_salary' => '8800', 'increment_amount' => '486'),
            296 => array('associate_id' => '22H502579O', 'current_salary' => '8800', 'increment_amount' => '486'),
            297 => array('associate_id' => '22H120471N', 'current_salary' => '10500', 'increment_amount' => '433'),
            298 => array('associate_id' => '22H120472N', 'current_salary' => '10500', 'increment_amount' => '433'),
            299 => array('associate_id' => '22H120475N', 'current_salary' => '8500', 'increment_amount' => '333'),
            300 => array('associate_id' => '22H120478N', 'current_salary' => '11000', 'increment_amount' => '458'),
            301 => array('associate_id' => '22H120481N', 'current_salary' => '8000', 'increment_amount' => '308'),
            302 => array('associate_id' => '22H120483N', 'current_salary' => '8000', 'increment_amount' => '308'),
            303 => array('associate_id' => '22H120484N', 'current_salary' => '10000', 'increment_amount' => '408'),
            304 => array('associate_id' => '22H120486N', 'current_salary' => '9500', 'increment_amount' => '383'),
            305 => array('associate_id' => '22H120487N', 'current_salary' => '8600', 'increment_amount' => '338'),
            306 => array('associate_id' => '22H120490N', 'current_salary' => '11300', 'increment_amount' => '473'),
            307 => array('associate_id' => '22H120491N', 'current_salary' => '11200', 'increment_amount' => '468'),
            308 => array('associate_id' => '22H120493N', 'current_salary' => '11000', 'increment_amount' => '458'),
            309 => array('associate_id' => '22H120498N', 'current_salary' => '9800', 'increment_amount' => '398'),
            310 => array('associate_id' => '22H120512N', 'current_salary' => '11000', 'increment_amount' => '458'),
            311 => array('associate_id' => '22H120516N', 'current_salary' => '10000', 'increment_amount' => '408'),
            312 => array('associate_id' => '22H120519N', 'current_salary' => '8000', 'increment_amount' => '308'),
            313 => array('associate_id' => '22H120521N', 'current_salary' => '9100', 'increment_amount' => '363'),
            314 => array('associate_id' => '22H120522N', 'current_salary' => '8800', 'increment_amount' => '348'),
            315 => array('associate_id' => '22H120523N', 'current_salary' => '8420', 'increment_amount' => '329'),
            316 => array('associate_id' => '22H120527N', 'current_salary' => '10000', 'increment_amount' => '408'),
            317 => array('associate_id' => '22H502584O', 'current_salary' => '9800', 'increment_amount' => '398'),
            318 => array('associate_id' => '22H120535N', 'current_salary' => '18500', 'increment_amount' => '833'),
            319 => array('associate_id' => '22H502585O', 'current_salary' => '9500', 'increment_amount' => '535'),
            320 => array('associate_id' => '22H120536N', 'current_salary' => '10600', 'increment_amount' => '438'),
            321 => array('associate_id' => '22H120544N', 'current_salary' => '8000', 'increment_amount' => '308'),
            322 => array('associate_id' => '22H120547N', 'current_salary' => '8000', 'increment_amount' => '308'),
            323 => array('associate_id' => '22H120565N', 'current_salary' => '19000', 'increment_amount' => '858'),
            324 => array('associate_id' => '22H120567N', 'current_salary' => '9700', 'increment_amount' => '393'),
            325 => array('associate_id' => '22H120570N', 'current_salary' => '10100', 'increment_amount' => '413'),
            326 => array('associate_id' => '22H502589O', 'current_salary' => '9500', 'increment_amount' => '535'),
            327 => array('associate_id' => '22H120574N', 'current_salary' => '10200', 'increment_amount' => '418'),
            328 => array('associate_id' => '22H120576N', 'current_salary' => '8000', 'increment_amount' => '308'),
            329 => array('associate_id' => '22H120579N', 'current_salary' => '11000', 'increment_amount' => '458'),
            330 => array('associate_id' => '22H120580N', 'current_salary' => '11000', 'increment_amount' => '458'),
            331 => array('associate_id' => '22H120583N', 'current_salary' => '8000', 'increment_amount' => '308'),
            332 => array('associate_id' => '22H120584N', 'current_salary' => '8000', 'increment_amount' => '308'),
            333 => array('associate_id' => '22H120588N', 'current_salary' => '10300', 'increment_amount' => '423'),
            334 => array('associate_id' => '22H120597N', 'current_salary' => '10000', 'increment_amount' => '408'),
            335 => array('associate_id' => '22H502591O', 'current_salary' => '9500', 'increment_amount' => '535'),
            336 => array('associate_id' => '22H120606N', 'current_salary' => '10300', 'increment_amount' => '423'),
            337 => array('associate_id' => '22H120618N', 'current_salary' => '9700', 'increment_amount' => '393'),
            338 => array('associate_id' => '22H120620N', 'current_salary' => '8800', 'increment_amount' => '348'),
            339 => array('associate_id' => '22H120627N', 'current_salary' => '9800', 'increment_amount' => '496'),
            340 => array('associate_id' => '22H120628N', 'current_salary' => '11000', 'increment_amount' => '458'),
            341 => array('associate_id' => '22H120629N', 'current_salary' => '18500', 'increment_amount' => '833'),
            342 => array('associate_id' => '22H120632N', 'current_salary' => '10700', 'increment_amount' => '443'),
            343 => array('associate_id' => '22H120646N', 'current_salary' => '9500', 'increment_amount' => '383'),
            344 => array('associate_id' => '22H120653N', 'current_salary' => '10000', 'increment_amount' => '448'),
            345 => array('associate_id' => '22H120654N', 'current_salary' => '9100', 'increment_amount' => '363'),
            346 => array('associate_id' => '22H120655N', 'current_salary' => '11000', 'increment_amount' => '458'),
            347 => array('associate_id' => '22H120656N', 'current_salary' => '9400', 'increment_amount' => '378'),
            348 => array('associate_id' => '22H120658N', 'current_salary' => '11000', 'increment_amount' => '458'),
            349 => array('associate_id' => '22H120668N', 'current_salary' => '10700', 'increment_amount' => '443'),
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
                'effective_date' => '2023-08-01',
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
        $asId = 30273; //3123 // //2953 // 8529 // 16002 //15794;//9071; //3762;
        $year = 2023;
        $month = '08';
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
        $data = [];
        
        $issueData = [];
        $insert = [];
        $update = [];
        foreach ($data as $key => $value) {
            $checkStock = null;

            $art = !isset($value['art_name']) || $value['art_name'] == ''?'NA':$value['art_name'];
            $clr = $value['clr_name'] == ''?'NA':$value['clr_name'];
            $size = $value['size'] == ''?'NA':$value['size'];
            $value['group'] = $value['category'].$value['hr_unit_id'].$value['mr_buyer_id'].$value['mr_style_no'].$value['item_name'].$value['uom'].$value['unit_price'].$art.$clr.$size;
            if($checkStock != null){
                // update
                /*$value['stock_qty'] = $checkStock->stock_qty + $value['stock_qty'];
                DB::table('st_dir_material_stocks')->where('id', $checkStock->id)->update(['stock_qty'=>$value['stock_qty']]);*/
                $update[] = $value;
            }else{
                // insert
                $insert[] = $value;
            }
        }
        // dd($insert);
        $data = collect($insert)->groupBy('group', true)->map(function($q){
            $x = array_values($q->toArray());
            $p = (object)[];
            $p = $x[0];
            $p['stock_qty'] = number_format($q->sum('stock_qty'), 2, '.', '');
            unset($p['group']);
            return $p;
        })->filter()->values();
        // dd($data);
        if(count($data) > 0){
            $chunk = collect($data)->chunk(100);
            foreach ($chunk as $key => $n) {        
                DB::table('st_dir_material_stocks')->insertOrIgnore(collect($n)->toArray());
            }
        }
        dd(count($data), count($update));

    }
    public function storeDirBulkMantanUpload($value='')
    {
        $data = [];
        
        $insert = [];
        $update = [];
        foreach ($data as $key => $value) {
            $value['item_name'] = trim($value['item_name']);
            // dd($value);
            /*$checkStock = DB::table('st_dir_machinary_stock')->where('hr_unit_id', $value['hr_unit_id'])->where('item_name', $value['item_name'])->where('uom', $value['uom'])->first();*/
            $checkStock = null;
            if($checkStock != null){
                // update
                $value['stock_qty'] = $checkStock->stock_qty + $value['stock_qty'];
                /*DB::table('st_dir_machinary_stock')->where('id', $checkStock->id)->update(['stock_qty'=>$value['stock_qty']]);*/
                $update[] = $value;
            }else{
                // insert
                $insert[] = $value;
            }
            // dd($value);
        }
        // dd(count($insert), count($update));
        if(count($insert) > 0){
            $chunk = collect($insert)->chunk(100);
            foreach ($chunk as $key => $n) {        
                DB::table('st_dir_stationary_stock')->insertOrIgnore(collect($n)->toArray());
            }
        }
        dd(count($insert), count($update));

    }

    public function productionEntry($value='')
    {
        $data = [];
        $x = [];
        foreach ($data as $key => $value) {
            $p = [
                'prod_qty' => $value['prod_qty']
            ];
            $x[] =
            [
                'data' => $p,
                'keyval' => $value['id']
            ];
        }
        $chunked = array_chunk($x, 100);
        // dd($chunked);
        foreach ($chunked as $key => $update) {
            if(count($update) > 0){
                (new QueryExtra)
                ->table('daily_productions')
                ->whereKey('id')
                ->bulkup($update);
            }
        }
    }

    public function leaveEntry()
    {
        $data = '';
        $checkEarnLeave = DB::table('hr_earned_leave')->select('id', 'associate_id', 'carried', 'earned', 'enjoyed', 'paid')->where('leave_year', 2023)->whereIn('associate_id', $data)->get()->keyBy('associate_id');
        $notFound = [];
        $found = [];
        $leaveEntry = [];
        $dates = ['2023-08-16', '2023-08-17'];
        foreach ($data as $key => $value) {
            $earn = $checkEarnLeave[$value]??'';
            if($earn == ''){
                $notFound[] = $value;
                foreach ($dates as $key => $dt) {
                    $leaveEntry[] = [
                        'leave_ass_id' => $value,
                        'leave_type'   => 'Casual',
                        'leave_from'   => $dt,
                        'leave_to'     => $dt,
                        'leave_status' => 1,
                        'leave_applied_date' => date('Y-m-d'),
                        'leave_comment'=> '',
                        'created_by' => auth()->user()->id
                    ];
                }
            }else{
                $checkLeave = ($earn->carried + $earn->earned)-($earn->enjoyed+$earn->paid);
                if($checkLeave >= 2){
                    $found[] = $earn;
                    foreach ($dates as $key => $dt) {
                        $leaveEntry[] = [
                            'leave_ass_id' => $value,
                            'leave_type'   => 'Earned',
                            'leave_from'   => $dt,
                            'leave_to'     => $dt,
                            'leave_status' => 1,
                            'leave_applied_date' => date('Y-m-d'),
                            'leave_comment'=> '',
                            'created_by' => auth()->user()->id
                        ];
                    }
                    
                }else{
                    $notFound[] = $value;
                    foreach ($dates as $key => $dt) {
                        $leaveEntry[] = [
                            'leave_ass_id' => $value,
                            'leave_type'   => 'Casual',
                            'leave_from'   => $dt,
                            'leave_to'     => $dt,
                            'leave_status' => 1,
                            'leave_applied_date' => date('Y-m-d'),
                            'leave_comment'=> '',
                            'created_by' => auth()->user()->id
                        ];
                    }
                }
            }
        }

        DB::table('hr_leave')->insert($leaveEntry);
        dd(count($leaveEntry));
    }
} 

