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
        // $salaryStructure = salary_breakdown();
        // dd((float)$salaryStructure->other_benefit);
        return $this->gazetteBenefitUpload();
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
        $date = '2023-11-';
        $data = [];
        $insert = [];
        $getBill = DB::table('hr_bill')
            ->select(DB::raw("CONCAT(bill_date,as_id) AS asdate"), 'bill_date', 'bill_type')
            ->whereBetween('bill_date', ['2023-11-01', '2023-11-30'])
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
            // ->join('hr_shift AS s', function($q){
            //     $q->on('s.hr_shift_code', 'm.hr_shift_code');
            // })
            ->where('m.in_date', $day)
            ->where('m.out_time', '<=', $addEndDate.' 01:00:00')
            ->where('m.out_time', '>', $day.' 23:59:59')
            // ->where('m.out_time', '>', $day.' 21:59:59')
            // ->where('m.out_time', '<=', $day.' 23:59:59')
            ->where('m.shift_start', '=', $day.' 09:00:00')
            // ->where('s.hr_shift_night_flag', 0)
            ->whereIn('b.as_location', [9])
            //->whereNotIn('b.as_location', [12,13])
            ->where('b.as_subsection_id', '!=', 108)
            // ->whereIn('m.hr_shift_code', ['THREEG']) // THREEDETHREEDE // THREEDA/U3D-2/THREEG THREEDS/U3D(S)-1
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
                        'amount' => 35,  // 20/35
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
        // dd($insert);
        if(count($insert) > 0){
            $chunk = collect($insert)->chunk(200);
            foreach ($chunk as $key => $n) {        
                DB::table('hr_bill')->insertOrIgnore(collect($n)->toArray());
            }
        }
        return 'success';
        
    }
    public function ceilBill(){
        $date = '2023-12-';
        $data = [];
        $insert = [];
        $getBill = DB::table('hr_bill')
            ->select(DB::raw("CONCAT(bill_date,as_id) AS asdate"), 'bill_date', 'bill_type')
            ->whereBetween('bill_date', ['2023-12-01', '2023-12-31'])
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
            ->where('m.out_time', '>', $addEndDate.' 04:44:59') //04:44:59, 02:44:59
            // ->where('m.out_time', '>', $addEndDate.' 01:59:59')
            // ->where('m.out_time', '<=', $addEndDate .' 01:59:59')
            // ->where('m.out_time', '>', $day.' 18:59:59')
            // ->where('m.out_time', '<=', $day.' 21:59:59')
            // ->where('m.shift_start', '=', $day.' 06:00:00')
            // ->where('m.shift_start', '=', $day.' 18:00:00')
            // ->where('m.shift_start', '<=', $day.' 06:30:00')
            // ->where('m.in_time', '<', $day.' 10:00:00')
            ->where('m.night_flag', 1)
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
                        'bill_type' => 2,
                        'amount' => 50,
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
        ->whereBetween('t.bill_date', ['2023-12-01', '2023-12-31'])
        ->whereIn('b.as_unit_id', [2])
        //->where('b.as_ot', 1)
        ->whereIn('b.as_section_id', [127,171])
        ->whereIn('b.as_designation_id', [255,256, 271, 272, 302, 315, 355, 371])
        // ->whereIn('b.as_section_id', [124,170])
        // ->whereIn('b.as_designation_id', [225,354, 432, 436])
        //->where('t.pay_status', 1)
        //->groupBy('as_id', true);
        ->whereIn('b.as_location', [7])
        ->where('t.amount', 20)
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
        $data = [];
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
        $getData = [];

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
        $data = '2023-11-03';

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

        dd($a);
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
        $data = [];
        
        $getBasic = DB::table('hr_as_basic_info')
            ->select('as_id', 'associate_id')
            ->get()
            ->keyBy('associate_id');
        $x = [];
        foreach ($data as $key => $value) {
            $basic = $getBasic[$value['associate_id']]??'';
            // dd($value, $basic);
            if($basic == ''){
                dd($value);
            }
            $p = [
                'as_designation_id' => $value['designation_id'],
            ];
            
            $x[] =
            [
                'data' => $p,
                'keyval' => $basic->as_id
            ];
        }

        $chunked = array_chunk($x, 300);
        // dd($chunked[0]);
        foreach ($chunked as $key => $update) {
            if(count($update) > 0){
                (new QueryExtra)
                ->table('hr_as_basic_info')
                ->whereKey('as_id')
                ->bulkup($update);
            }
        }
        dd(count($x));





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
        $buyerId = 5; //3 = ceil2, 4 = ceil4, 5=cew2, 7=aql2, 8 =ceil, 9=mbm

        $start_date = '2023-11-01';
        // $end_date = '2023-09-30';
        $end_date = date('Y-m-t', strtotime($start_date));
        /*$start_date = '2023-09-26';
        $end_date = date('Y-m-d', strtotime($start_date));*/
        $month = date('m', strtotime($start_date));
        $year = date('Y', strtotime($start_date));
        $buyer = DB::table('hr_buyer_template')->where('id', $buyerId)->first();

        $data = [];
    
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
                    $value['hr_shift_code'] = $shift_code??'D';  // 2=C1, 3=THREEDA, 8=D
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
        $buyerId = 7; //3 = ceil2, 4 = ceil4, 8 =ceil, 9=mbm, 7=aql
        
        $insert = [
            30261,
            30261,
            30261,
            29122,
            29122
        ];
        // dd($insert);
        $date = '2023-09-01';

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
        $month = '12';
        $year = '2023';
        // $data = array(
        //     '16F075016L' => array('amount' => '11424'), // 19E000134A-mbm, 08E010046B- ceil
        // );
        $ruleId = 35;
        $flag = 0;
        $associateId = [
            '08E010046B'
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
        // dd($getBenefit, $data);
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
                    'date' => '2023-11-01',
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
            ->whereIn('as_unit_id', [2])
            ->pluck('as_id')
            ->toArray();
        $dates = ['2023-11-01'];
        $tableName = 'hr_attendance_ceil';
        $getYearMonth = [];
        $insert = [];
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
                                    $insert[] = [
                                        'associate_id' => $getEmployee->associate_id,
                                        'hr_unit' => $getEmployee->as_unit_id,
                                        'date' => $date,
                                    ];
                                    /*DB::table('hr_absent')
                                        ->insertOrIgnore([
                                            'associate_id' => $getEmployee->associate_id,
                                            'hr_unit' => $getEmployee->as_unit_id,
                                            'date' => $date,
                                        ]);*/
                                    /*$yearMonth = $year . '-' . $month;
                                    if ($month == date('m')) {
                                        $totalDay = date('d');
                                    } else {
                                        $totalDay = Carbon::parse($yearMonth)->daysInMonth;
                                    }
                                    $queue = (new ProcessUnitWiseSalary($tableName, $month, $year, $getEmployee->as_id, $totalDay))
                                        ->onQueue('salarygenerate')
                                        ->delay(Carbon::now()->addSeconds(2));
                                    dispatch($queue);*/

                                }
                            }
                        }
                    }

                }
            }
        }

        dd($insert);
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
        $data = [];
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
                'effective_date' => '2023-11-01',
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
        // return $this->leave->processEarnLeave(2023);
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
        $data = array(
            0 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => 'A8918', 'mr_order_no' => '24H1LEV086', 'mr_po_no' => 'All', 'item_name' => 'SIZE CARE LABEL CL-1', 'clr_name' => '', 'size' => '', 'art_name' => 'S66925', 'uom' => 'Piece', 'stock_qty' => '1640', 'shade' => ''),
            1 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => 'A8919', 'mr_order_no' => '24H1LEV092', 'mr_po_no' => 'All', 'item_name' => 'SIZE CARE LABEL CL-1', 'clr_name' => '', 'size' => '', 'art_name' => 'S66925', 'uom' => 'Piece', 'stock_qty' => '1130', 'shade' => ''),
            2 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => 'A8917', 'mr_order_no' => '24H1LEV001', 'mr_po_no' => 'All', 'item_name' => 'SIZE CARE LABEL CL-1', 'clr_name' => '', 'size' => '', 'art_name' => 'S66925', 'uom' => 'Piece', 'stock_qty' => '4760', 'shade' => ''),
            3 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => 'A8273', 'mr_order_no' => '24H1LEV081', 'mr_po_no' => 'All', 'item_name' => 'SIZE CARE LABEL CL-1', 'clr_name' => '', 'size' => '', 'art_name' => 'S66925', 'uom' => 'Piece', 'stock_qty' => '3440', 'shade' => ''),
            4 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => 'A8299', 'mr_order_no' => '24H1LEV084', 'mr_po_no' => 'All', 'item_name' => 'SIZE CARE LABEL CL-1', 'clr_name' => '', 'size' => '', 'art_name' => 'S66925', 'uom' => 'Piece', 'stock_qty' => '7900', 'shade' => ''),
            5 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => 'A8815', 'mr_order_no' => '24H1LEV085', 'mr_po_no' => 'All', 'item_name' => 'SIZE CARE LABEL CL-1', 'clr_name' => '', 'size' => '', 'art_name' => 'S66925', 'uom' => 'Piece', 'stock_qty' => '6490', 'shade' => ''),
            6 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => 'A8280', 'mr_order_no' => '24H1LEV082', 'mr_po_no' => 'All', 'item_name' => 'SIZE CARE LABEL CL-1', 'clr_name' => '', 'size' => '', 'art_name' => 'S66925', 'uom' => 'Piece', 'stock_qty' => '9830', 'shade' => ''),
            7 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => 'A8281', 'mr_order_no' => '24H1LEV083', 'mr_po_no' => 'All', 'item_name' => 'SIZE CARE LABEL CL-1', 'clr_name' => '', 'size' => '', 'art_name' => 'S66925', 'uom' => 'Piece', 'stock_qty' => '2810', 'shade' => ''),
            8 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => '000EN', 'mr_order_no' => '24H1LEV079', 'mr_po_no' => 'All', 'item_name' => 'SIZE CARE LABEL CL-1', 'clr_name' => '', 'size' => '', 'art_name' => 'S66925', 'uom' => 'Piece', 'stock_qty' => '920', 'shade' => ''),
            9 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => '85226', 'mr_order_no' => '23H1LEV694', 'mr_po_no' => 'All', 'item_name' => 'SIZE LABEL', 'clr_name' => '', 'size' => '', 'art_name' => 'S110782', 'uom' => 'Piece', 'stock_qty' => '2052', 'shade' => ''),
            10 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => 'A1625', 'mr_order_no' => '24H1LEV114', 'mr_po_no' => 'All', 'item_name' => 'SIZE LABEL', 'clr_name' => '', 'size' => '', 'art_name' => 'S110782', 'uom' => 'Piece', 'stock_qty' => '3682', 'shade' => ''),
            11 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => '00514', 'mr_order_no' => '24H1LEV249', 'mr_po_no' => 'All', 'item_name' => 'SIZE LABEL', 'clr_name' => '', 'size' => '', 'art_name' => 'S110782', 'uom' => 'Piece', 'stock_qty' => '9212', 'shade' => ''),
            12 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => '39441', 'mr_order_no' => '24H1LEV263', 'mr_po_no' => 'All', 'item_name' => 'SIZE LABEL', 'clr_name' => '', 'size' => '', 'art_name' => 'S110782', 'uom' => 'Piece', 'stock_qty' => '359', 'shade' => ''),
            13 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => '85226', 'mr_order_no' => '24H1LEV264', 'mr_po_no' => 'All', 'item_name' => 'SIZE LABEL', 'clr_name' => '', 'size' => '', 'art_name' => 'S110782', 'uom' => 'Piece', 'stock_qty' => '267', 'shade' => ''),
            14 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => '85226', 'mr_order_no' => '24H1LEV021', 'mr_po_no' => 'All', 'item_name' => 'SIZE LABEL', 'clr_name' => '', 'size' => '', 'art_name' => 'S110782', 'uom' => 'Piece', 'stock_qty' => '14500', 'shade' => ''),
            15 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => 'A7368', 'mr_order_no' => '23H1LEV710', 'mr_po_no' => 'All', 'item_name' => 'SIZE LABEL', 'clr_name' => '', 'size' => '', 'art_name' => 'S110782', 'uom' => 'Piece', 'stock_qty' => '3078', 'shade' => ''),
            16 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => '23251', 'mr_order_no' => '24H1LEV057', 'mr_po_no' => 'All', 'item_name' => 'SIZE LABEL', 'clr_name' => '', 'size' => '', 'art_name' => 'S110782', 'uom' => 'Piece', 'stock_qty' => '19912', 'shade' => ''),
            17 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => 'A5753', 'mr_order_no' => '24H1LEV113', 'mr_po_no' => 'All', 'item_name' => 'SIZE LABEL', 'clr_name' => '', 'size' => '', 'art_name' => 'S110782', 'uom' => 'Piece', 'stock_qty' => '3123', 'shade' => ''),
            18 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => '85226', 'mr_order_no' => '24H1LEV022', 'mr_po_no' => 'All', 'item_name' => 'SIZE LABEL', 'clr_name' => '', 'size' => '', 'art_name' => 'S110782', 'uom' => 'Piece', 'stock_qty' => '6191', 'shade' => ''),
            19 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => 'A7364', 'mr_order_no' => '24H1LEV038', 'mr_po_no' => 'All', 'item_name' => 'SIZE LABEL', 'clr_name' => '', 'size' => '', 'art_name' => 'S110782', 'uom' => 'Piece', 'stock_qty' => '2930', 'shade' => ''),
            20 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => '17196', 'mr_order_no' => '24H1LEV048', 'mr_po_no' => 'All', 'item_name' => 'SIZE LABEL', 'clr_name' => '', 'size' => '', 'art_name' => 'S110782', 'uom' => 'Piece', 'stock_qty' => '582', 'shade' => ''),
            21 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => '17202', 'mr_order_no' => '24H1LEV052', 'mr_po_no' => 'All', 'item_name' => 'SIZE LABEL', 'clr_name' => '', 'size' => '', 'art_name' => 'S110782', 'uom' => 'Piece', 'stock_qty' => '6241', 'shade' => ''),
            22 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => '39441', 'mr_order_no' => '24H1LEV108', 'mr_po_no' => 'All', 'item_name' => 'SIZE LABEL', 'clr_name' => '', 'size' => '', 'art_name' => 'S110782', 'uom' => 'Piece', 'stock_qty' => '1843', 'shade' => ''),
            23 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => 'A7364', 'mr_order_no' => '24H1LEV039', 'mr_po_no' => 'All', 'item_name' => 'SIZE LABEL', 'clr_name' => '', 'size' => '', 'art_name' => 'S110782', 'uom' => 'Piece', 'stock_qty' => '3858', 'shade' => ''),
            24 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => '39441', 'mr_order_no' => '24H1LEV063', 'mr_po_no' => 'All', 'item_name' => 'SIZE LABEL', 'clr_name' => '', 'size' => '', 'art_name' => 'S110782', 'uom' => 'Piece', 'stock_qty' => '908', 'shade' => ''),
            25 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => '85226', 'mr_order_no' => '24H2LEV279', 'mr_po_no' => 'All', 'item_name' => 'SIZE LABEL', 'clr_name' => '', 'size' => '', 'art_name' => 'S110782', 'uom' => 'Piece', 'stock_qty' => '1397', 'shade' => ''),
            26 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => 'A5752', 'mr_order_no' => '24H1LEV112', 'mr_po_no' => 'All', 'item_name' => 'SIZE LABEL', 'clr_name' => '', 'size' => '', 'art_name' => 'S110782', 'uom' => 'Piece', 'stock_qty' => '4936', 'shade' => ''),
            27 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => '17202', 'mr_order_no' => '24H2LEV025', 'mr_po_no' => 'All', 'item_name' => 'SIZE LABEL', 'clr_name' => '', 'size' => '', 'art_name' => 'S110782', 'uom' => 'Piece', 'stock_qty' => '1417', 'shade' => ''),
            28 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => '17202', 'mr_order_no' => '24H1LEV095', 'mr_po_no' => 'All', 'item_name' => 'SIZE LABEL', 'clr_name' => '', 'size' => '', 'art_name' => 'S110782', 'uom' => 'Piece', 'stock_qty' => '4879', 'shade' => ''),
            29 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => '23251', 'mr_order_no' => '24H1LEV059', 'mr_po_no' => 'All', 'item_name' => 'SIZE LABEL', 'clr_name' => '', 'size' => '', 'art_name' => 'S110782', 'uom' => 'Piece', 'stock_qty' => '35008', 'shade' => ''),
            30 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => 'A4661', 'mr_order_no' => '24H1LEV173', 'mr_po_no' => 'All', 'item_name' => 'SIZE LABEL', 'clr_name' => '', 'size' => '', 'art_name' => 'S110782', 'uom' => 'Piece', 'stock_qty' => '1810', 'shade' => ''),
            31 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => '85229', 'mr_order_no' => '24H1LEV111', 'mr_po_no' => 'All', 'item_name' => 'SIZE LABEL', 'clr_name' => '', 'size' => '', 'art_name' => 'S110782', 'uom' => 'Piece', 'stock_qty' => '11464', 'shade' => ''),
            32 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => 'A5753', 'mr_order_no' => '23H1LEV678', 'mr_po_no' => 'All', 'item_name' => 'SIZE LABEL', 'clr_name' => '', 'size' => '', 'art_name' => 'S110782', 'uom' => 'Piece', 'stock_qty' => '1677', 'shade' => ''),
            33 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => '85229', 'mr_order_no' => '24H2LEV009', 'mr_po_no' => 'All', 'item_name' => 'SIZE LABEL', 'clr_name' => '', 'size' => '', 'art_name' => 'S110782', 'uom' => 'Piece', 'stock_qty' => '2100', 'shade' => ''),
            34 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => '85229', 'mr_order_no' => '24H2LEV010', 'mr_po_no' => 'All', 'item_name' => 'SIZE LABEL', 'clr_name' => '', 'size' => '', 'art_name' => 'S110782', 'uom' => 'Piece', 'stock_qty' => '2040', 'shade' => ''),
            35 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => '04511', 'mr_order_no' => '24H1LEV011', 'mr_po_no' => 'All', 'item_name' => 'SIZE LABEL', 'clr_name' => '', 'size' => '', 'art_name' => 'S110782', 'uom' => 'Piece', 'stock_qty' => '2830', 'shade' => ''),
            36 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => '29507', 'mr_order_no' => '24H1LEV046', 'mr_po_no' => 'All', 'item_name' => 'SIZE LABEL', 'clr_name' => '', 'size' => '', 'art_name' => 'S110782', 'uom' => 'Piece', 'stock_qty' => '870', 'shade' => ''),
            37 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => '29507', 'mr_order_no' => '24H1LEV097', 'mr_po_no' => 'All', 'item_name' => 'SIZE LABEL', 'clr_name' => '', 'size' => '', 'art_name' => 'S110782', 'uom' => 'Piece', 'stock_qty' => '6270', 'shade' => ''),
            38 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => '29507', 'mr_order_no' => '24H1LEV098', 'mr_po_no' => 'All', 'item_name' => 'SIZE LABEL', 'clr_name' => '', 'size' => '', 'art_name' => 'S110782', 'uom' => 'Piece', 'stock_qty' => '1910', 'shade' => ''),
            39 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => '08513', 'mr_order_no' => '24H1LEV104', 'mr_po_no' => 'All', 'item_name' => 'SIZE LABEL', 'clr_name' => '', 'size' => '', 'art_name' => 'S110782', 'uom' => 'Piece', 'stock_qty' => '2060', 'shade' => ''),
            40 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => 'A2784', 'mr_order_no' => '24H1LEV242', 'mr_po_no' => 'All', 'item_name' => 'SIZE LABEL', 'clr_name' => '', 'size' => '', 'art_name' => 'S110782', 'uom' => 'Piece', 'stock_qty' => '3885', 'shade' => ''),
            41 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => 'A5713', 'mr_order_no' => '24H1LEV143', 'mr_po_no' => 'All', 'item_name' => 'SIZE LABEL', 'clr_name' => '', 'size' => '', 'art_name' => 'S110782', 'uom' => 'Piece', 'stock_qty' => '4309', 'shade' => ''),
            42 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => '23251', 'mr_order_no' => '24H1LEV061', 'mr_po_no' => 'All', 'item_name' => 'SIZE LABEL', 'clr_name' => '', 'size' => '', 'art_name' => 'S110782', 'uom' => 'Piece', 'stock_qty' => '4869', 'shade' => ''),
            43 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => '85226', 'mr_order_no' => '24H1LEV023', 'mr_po_no' => 'All', 'item_name' => 'SIZE LABEL', 'clr_name' => '', 'size' => '', 'art_name' => 'S110782', 'uom' => 'Piece', 'stock_qty' => '2656', 'shade' => ''),
            44 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => 'A2784', 'mr_order_no' => '24H2LEV101', 'mr_po_no' => 'All', 'item_name' => 'SIZE LABEL', 'clr_name' => '', 'size' => '', 'art_name' => 'S110782', 'uom' => 'Piece', 'stock_qty' => '8735', 'shade' => ''),
            45 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => '39447', 'mr_order_no' => '24H1LEV573', 'mr_po_no' => 'All', 'item_name' => 'SIZE LABEL', 'clr_name' => '', 'size' => '', 'art_name' => 'S110782', 'uom' => 'Piece', 'stock_qty' => '1326', 'shade' => ''),
            46 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => 'A1625-0001', 'mr_order_no' => '24H1LEV114', 'mr_po_no' => 'All', 'item_name' => 'CARE LABEL CL-8', 'clr_name' => '', 'size' => '', 'art_name' => 'S110816', 'uom' => 'Piece', 'stock_qty' => '3682', 'shade' => ''),
            47 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => 'A1625', 'mr_order_no' => '24H1LEV114', 'mr_po_no' => 'All', 'item_name' => 'CARE LABEL CL-2', 'clr_name' => '', 'size' => '', 'art_name' => 'S112318', 'uom' => 'Piece', 'stock_qty' => '3682', 'shade' => ''),
            48 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => 'A1625', 'mr_order_no' => '24H1LEV114', 'mr_po_no' => 'All', 'item_name' => 'CARE LABEL CL-4', 'clr_name' => '', 'size' => '', 'art_name' => 'S110799', 'uom' => 'Piece', 'stock_qty' => '3682', 'shade' => ''),
            49 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => '85226', 'mr_order_no' => '24H1LEV021', 'mr_po_no' => 'All', 'item_name' => 'CARE LABEL CL-1', 'clr_name' => '', 'size' => '', 'art_name' => 'S110677', 'uom' => 'Piece', 'stock_qty' => '11300', 'shade' => ''),
            50 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => '85226', 'mr_order_no' => '24H1LEV021', 'mr_po_no' => 'All', 'item_name' => 'CARE LABEL CL-2', 'clr_name' => '', 'size' => '', 'art_name' => 'S110728', 'uom' => 'Piece', 'stock_qty' => '11300', 'shade' => ''),
            51 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => '85226', 'mr_order_no' => '24H1LEV021', 'mr_po_no' => 'All', 'item_name' => 'CARE LABEL CL-4', 'clr_name' => '', 'size' => '', 'art_name' => 'S110799', 'uom' => 'Piece', 'stock_qty' => '11300', 'shade' => ''),
            52 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => 'A7368', 'mr_order_no' => '23H1LEV710', 'mr_po_no' => 'All', 'item_name' => 'CARE LABEL CL-1', 'clr_name' => '', 'size' => '', 'art_name' => 'S110649', 'uom' => 'Piece', 'stock_qty' => '2750', 'shade' => ''),
            53 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => 'A7368', 'mr_order_no' => '23H1LEV710', 'mr_po_no' => 'All', 'item_name' => 'CARE LABEL CL-2', 'clr_name' => '', 'size' => '', 'art_name' => 'S110728', 'uom' => 'Piece', 'stock_qty' => '2750', 'shade' => ''),
            54 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => 'A7368', 'mr_order_no' => '23H1LEV710', 'mr_po_no' => 'All', 'item_name' => 'CARE LABEL CL-4', 'clr_name' => '', 'size' => '', 'art_name' => 'S110799', 'uom' => 'Piece', 'stock_qty' => '2750', 'shade' => ''),
            55 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => '23251', 'mr_order_no' => '24H1LEV057', 'mr_po_no' => 'All', 'item_name' => 'CARE LABEL CL-1', 'clr_name' => '', 'size' => '', 'art_name' => 'S110649', 'uom' => 'Piece', 'stock_qty' => '19500', 'shade' => ''),
            56 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => '23251', 'mr_order_no' => '24H1LEV057', 'mr_po_no' => 'All', 'item_name' => 'CARE LABEL CL-2', 'clr_name' => '', 'size' => '', 'art_name' => 'S110728', 'uom' => 'Piece', 'stock_qty' => '19500', 'shade' => ''),
            57 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => '23251', 'mr_order_no' => '24H1LEV057', 'mr_po_no' => 'All', 'item_name' => 'CARE LABEL CL-4', 'clr_name' => '', 'size' => '', 'art_name' => 'S110799', 'uom' => 'Piece', 'stock_qty' => '19500', 'shade' => ''),
            58 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => 'A5753', 'mr_order_no' => '24H1LEV113', 'mr_po_no' => 'All', 'item_name' => 'CARE LABEL CL-1', 'clr_name' => '', 'size' => '', 'art_name' => 'S110649', 'uom' => 'Piece', 'stock_qty' => '2900', 'shade' => ''),
            59 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => 'A5753', 'mr_order_no' => '24H1LEV113', 'mr_po_no' => 'All', 'item_name' => 'CARE LABEL CL-2', 'clr_name' => '', 'size' => '', 'art_name' => 'S110728', 'uom' => 'Piece', 'stock_qty' => '2900', 'shade' => ''),
            60 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => 'A5753', 'mr_order_no' => '24H1LEV113', 'mr_po_no' => 'All', 'item_name' => 'CARE LABEL CL-4', 'clr_name' => '', 'size' => '', 'art_name' => 'S110799', 'uom' => 'Piece', 'stock_qty' => '2900', 'shade' => ''),
            61 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => '85226', 'mr_order_no' => '24H1LEV022', 'mr_po_no' => 'All', 'item_name' => 'CARE LABEL CL-1', 'clr_name' => '', 'size' => '', 'art_name' => 'S110677', 'uom' => 'Piece', 'stock_qty' => '5600', 'shade' => ''),
            62 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => '85226', 'mr_order_no' => '24H1LEV022', 'mr_po_no' => 'All', 'item_name' => 'CARE LABEL CL-2', 'clr_name' => '', 'size' => '', 'art_name' => 'S110728', 'uom' => 'Piece', 'stock_qty' => '5600', 'shade' => ''),
            63 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => '85226', 'mr_order_no' => '24H1LEV022', 'mr_po_no' => 'All', 'item_name' => 'CARE LABEL CL-4', 'clr_name' => '', 'size' => '', 'art_name' => 'S110799', 'uom' => 'Piece', 'stock_qty' => '5600', 'shade' => ''),
            64 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => 'A7364', 'mr_order_no' => '24H1LEV038', 'mr_po_no' => 'All', 'item_name' => 'CARE LABEL CL-1', 'clr_name' => '', 'size' => '', 'art_name' => 'S110649', 'uom' => 'Piece', 'stock_qty' => '2400', 'shade' => ''),
            65 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => 'A7364', 'mr_order_no' => '24H1LEV038', 'mr_po_no' => 'All', 'item_name' => 'CARE LABEL CL-2', 'clr_name' => '', 'size' => '', 'art_name' => 'S110728', 'uom' => 'Piece', 'stock_qty' => '2400', 'shade' => ''),
            66 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => 'A7364', 'mr_order_no' => '24H1LEV038', 'mr_po_no' => 'All', 'item_name' => 'CARE LABEL CL-4', 'clr_name' => '', 'size' => '', 'art_name' => 'S110799', 'uom' => 'Piece', 'stock_qty' => '2400', 'shade' => ''),
            67 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => 'A7364', 'mr_order_no' => '24H1LEV038', 'mr_po_no' => 'All', 'item_name' => 'CARE LABEL CL-5', 'clr_name' => '', 'size' => '', 'art_name' => 'S112051', 'uom' => 'Piece', 'stock_qty' => '2400', 'shade' => ''),
            68 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => '17196', 'mr_order_no' => '24H1LEV048', 'mr_po_no' => 'All', 'item_name' => 'CARE LABEL CL-1', 'clr_name' => '', 'size' => '', 'art_name' => 'S110677', 'uom' => 'Piece', 'stock_qty' => '500', 'shade' => ''),
            69 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => '17196', 'mr_order_no' => '24H1LEV048', 'mr_po_no' => 'All', 'item_name' => 'CARE LABEL CL-2', 'clr_name' => '', 'size' => '', 'art_name' => 'S110728', 'uom' => 'Piece', 'stock_qty' => '500', 'shade' => ''),
            70 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => '17196', 'mr_order_no' => '24H1LEV048', 'mr_po_no' => 'All', 'item_name' => 'CARE LABEL CL-4', 'clr_name' => '', 'size' => '', 'art_name' => 'S110799', 'uom' => 'Piece', 'stock_qty' => '500', 'shade' => ''),
            71 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => '17202', 'mr_order_no' => '24H1LEV052', 'mr_po_no' => 'All', 'item_name' => 'CARE LABEL CL-1', 'clr_name' => '', 'size' => '', 'art_name' => 'S110677', 'uom' => 'Piece', 'stock_qty' => '6150', 'shade' => ''),
            72 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => '17202', 'mr_order_no' => '24H1LEV052', 'mr_po_no' => 'All', 'item_name' => 'CARE LABEL CL-2', 'clr_name' => '', 'size' => '', 'art_name' => 'S110728', 'uom' => 'Piece', 'stock_qty' => '6150', 'shade' => ''),
            73 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => '17202', 'mr_order_no' => '24H1LEV052', 'mr_po_no' => 'All', 'item_name' => 'CARE LABEL CL-4', 'clr_name' => '', 'size' => '', 'art_name' => 'S110799', 'uom' => 'Piece', 'stock_qty' => '6150', 'shade' => ''),
            74 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => '39441', 'mr_order_no' => '24H1LEV108', 'mr_po_no' => 'All', 'item_name' => 'CARE LABEL CL-1', 'clr_name' => '', 'size' => '', 'art_name' => 'S110677', 'uom' => 'Piece', 'stock_qty' => '1600', 'shade' => ''),
            75 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => '39441', 'mr_order_no' => '24H1LEV108', 'mr_po_no' => 'All', 'item_name' => 'CARE LABEL CL-2', 'clr_name' => '', 'size' => '', 'art_name' => 'S110728', 'uom' => 'Piece', 'stock_qty' => '1600', 'shade' => ''),
            76 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => '39441', 'mr_order_no' => '24H1LEV108', 'mr_po_no' => 'All', 'item_name' => 'CARE LABEL CL-4', 'clr_name' => '', 'size' => '', 'art_name' => 'S110799', 'uom' => 'Piece', 'stock_qty' => '1600', 'shade' => ''),
            77 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => 'A7364', 'mr_order_no' => '24H1LEV039', 'mr_po_no' => 'All', 'item_name' => 'CARE LABEL CL-1', 'clr_name' => '', 'size' => '', 'art_name' => 'S110649', 'uom' => 'Piece', 'stock_qty' => '3720', 'shade' => ''),
            78 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => 'A7364', 'mr_order_no' => '24H1LEV039', 'mr_po_no' => 'All', 'item_name' => 'CARE LABEL CL-2', 'clr_name' => '', 'size' => '', 'art_name' => 'S110728', 'uom' => 'Piece', 'stock_qty' => '3720', 'shade' => ''),
            79 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => 'A7364', 'mr_order_no' => '24H1LEV039', 'mr_po_no' => 'All', 'item_name' => 'CARE LABEL CL-4', 'clr_name' => '', 'size' => '', 'art_name' => 'S110799', 'uom' => 'Piece', 'stock_qty' => '3720', 'shade' => ''),
            80 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => 'A5752', 'mr_order_no' => '24H1LEV112', 'mr_po_no' => 'All', 'item_name' => 'CARE LABEL CL-1', 'clr_name' => '', 'size' => '', 'art_name' => 'S110649', 'uom' => 'Piece', 'stock_qty' => '4750', 'shade' => ''),
            81 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => 'A5752', 'mr_order_no' => '24H1LEV112', 'mr_po_no' => 'All', 'item_name' => 'CARE LABEL CL-2', 'clr_name' => '', 'size' => '', 'art_name' => 'S110728', 'uom' => 'Piece', 'stock_qty' => '4750', 'shade' => ''),
            82 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => 'A5752', 'mr_order_no' => '24H1LEV112', 'mr_po_no' => 'All', 'item_name' => 'CARE LABEL CL-4', 'clr_name' => '', 'size' => '', 'art_name' => 'S110799', 'uom' => 'Piece', 'stock_qty' => '4750', 'shade' => ''),
            83 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => 'A5752', 'mr_order_no' => '24H1LEV112', 'mr_po_no' => 'All', 'item_name' => 'CARE LABEL CL-9', 'clr_name' => '', 'size' => '', 'art_name' => 'S114828', 'uom' => 'Piece', 'stock_qty' => '1000', 'shade' => ''),
            84 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => 'A5752', 'mr_order_no' => '24H1LEV112', 'mr_po_no' => 'All', 'item_name' => 'CARE LABEL CL-5', 'clr_name' => '', 'size' => '', 'art_name' => 'S112051', 'uom' => 'Piece', 'stock_qty' => '1000', 'shade' => ''),
            85 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => '17202', 'mr_order_no' => '24H2LEV025', 'mr_po_no' => 'All', 'item_name' => 'CARE LABEL CL-1', 'clr_name' => '', 'size' => '', 'art_name' => 'S110677', 'uom' => 'Piece', 'stock_qty' => '1300', 'shade' => ''),
            86 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => '17202', 'mr_order_no' => '24H2LEV025', 'mr_po_no' => 'All', 'item_name' => 'CARE LABEL CL-2', 'clr_name' => '', 'size' => '', 'art_name' => 'S110728', 'uom' => 'Piece', 'stock_qty' => '1300', 'shade' => ''),
            87 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => '17202', 'mr_order_no' => '24H2LEV025', 'mr_po_no' => 'All', 'item_name' => 'CARE LABEL CL-4', 'clr_name' => '', 'size' => '', 'art_name' => 'S110794', 'uom' => 'Piece', 'stock_qty' => '1300', 'shade' => ''),
            88 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => '17202', 'mr_order_no' => '24H1LEV095', 'mr_po_no' => 'All', 'item_name' => 'CARE LABEL CL-1', 'clr_name' => '', 'size' => '', 'art_name' => 'S110677', 'uom' => 'Piece', 'stock_qty' => '4670', 'shade' => ''),
            89 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => '17202', 'mr_order_no' => '24H1LEV095', 'mr_po_no' => 'All', 'item_name' => 'CARE LABEL CL-2', 'clr_name' => '', 'size' => '', 'art_name' => 'S110728', 'uom' => 'Piece', 'stock_qty' => '4670', 'shade' => ''),
            90 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => '17202', 'mr_order_no' => '24H1LEV095', 'mr_po_no' => 'All', 'item_name' => 'CARE LABEL CL-4', 'clr_name' => '', 'size' => '', 'art_name' => 'S110799', 'uom' => 'Piece', 'stock_qty' => '4670', 'shade' => ''),
            91 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => '23251', 'mr_order_no' => '24H1LEV059', 'mr_po_no' => 'All', 'item_name' => 'CARE LABEL CL-1', 'clr_name' => '', 'size' => '', 'art_name' => 'S110649', 'uom' => 'Piece', 'stock_qty' => '34750', 'shade' => ''),
            92 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => '23251', 'mr_order_no' => '24H1LEV059', 'mr_po_no' => 'All', 'item_name' => 'CARE LABEL CL-2', 'clr_name' => '', 'size' => '', 'art_name' => 'S110728', 'uom' => 'Piece', 'stock_qty' => '34750', 'shade' => ''),
            93 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => '23251', 'mr_order_no' => '24H1LEV059', 'mr_po_no' => 'All', 'item_name' => 'CARE LABEL CL-4', 'clr_name' => '', 'size' => '', 'art_name' => 'S110799', 'uom' => 'Piece', 'stock_qty' => '34750', 'shade' => ''),
            94 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => 'A4661', 'mr_order_no' => '24H1LEV173', 'mr_po_no' => 'All', 'item_name' => 'CARE LABEL CL-1', 'clr_name' => '', 'size' => '', 'art_name' => 'S110649', 'uom' => 'Piece', 'stock_qty' => '1700', 'shade' => ''),
            95 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => 'A4661', 'mr_order_no' => '24H1LEV173', 'mr_po_no' => 'All', 'item_name' => 'CARE LABEL CL-2', 'clr_name' => '', 'size' => '', 'art_name' => 'S110728', 'uom' => 'Piece', 'stock_qty' => '1700', 'shade' => ''),
            96 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => 'A4661', 'mr_order_no' => '24H1LEV173', 'mr_po_no' => 'All', 'item_name' => 'CARE LABEL CL-4', 'clr_name' => '', 'size' => '', 'art_name' => 'S110799', 'uom' => 'Piece', 'stock_qty' => '1700', 'shade' => ''),
            97 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => '85229', 'mr_order_no' => '24H1LEV111', 'mr_po_no' => 'All', 'item_name' => 'CARE LABEL CL-1', 'clr_name' => '', 'size' => '', 'art_name' => 'S110677', 'uom' => 'Piece', 'stock_qty' => '11050', 'shade' => ''),
            98 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => '85229', 'mr_order_no' => '24H1LEV111', 'mr_po_no' => 'All', 'item_name' => 'CARE LABEL CL-2', 'clr_name' => '', 'size' => '', 'art_name' => 'S110728', 'uom' => 'Piece', 'stock_qty' => '11050', 'shade' => ''),
            99 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => '85229', 'mr_order_no' => '24H1LEV111', 'mr_po_no' => 'All', 'item_name' => 'CARE LABEL CL-4', 'clr_name' => '', 'size' => '', 'art_name' => 'S110799', 'uom' => 'Piece', 'stock_qty' => '11050', 'shade' => ''),
            100 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => '85229', 'mr_order_no' => '24H1LEV111', 'mr_po_no' => 'All', 'item_name' => 'CARE LABEL CL-9', 'clr_name' => '', 'size' => '', 'art_name' => 'S114828', 'uom' => 'Piece', 'stock_qty' => '1000', 'shade' => ''),
            101 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => '85229', 'mr_order_no' => '24H1LEV111', 'mr_po_no' => 'All', 'item_name' => 'CARE LABEL CL-5', 'clr_name' => '', 'size' => '', 'art_name' => 'S112051', 'uom' => 'Piece', 'stock_qty' => '1000', 'shade' => ''),
            102 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => '85229', 'mr_order_no' => '24H2LEV009', 'mr_po_no' => 'All', 'item_name' => 'CARE LABEL CL-1', 'clr_name' => '', 'size' => '', 'art_name' => 'S110677', 'uom' => 'Piece', 'stock_qty' => '2060', 'shade' => ''),
            103 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => '85229', 'mr_order_no' => '24H2LEV009', 'mr_po_no' => 'All', 'item_name' => 'CARE LABEL CL-2', 'clr_name' => '', 'size' => '', 'art_name' => 'S110728', 'uom' => 'Piece', 'stock_qty' => '2060', 'shade' => ''),
            104 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => '85229', 'mr_order_no' => '24H2LEV009', 'mr_po_no' => 'All', 'item_name' => 'CARE LABEL CL-4', 'clr_name' => '', 'size' => '', 'art_name' => 'S110794', 'uom' => 'Piece', 'stock_qty' => '2060', 'shade' => ''),
            105 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => '85229', 'mr_order_no' => '24H2LEV010', 'mr_po_no' => 'All', 'item_name' => 'CARE LABEL CL-1', 'clr_name' => '', 'size' => '', 'art_name' => 'S110677', 'uom' => 'Piece', 'stock_qty' => '2000', 'shade' => ''),
            106 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => '85229', 'mr_order_no' => '24H2LEV010', 'mr_po_no' => 'All', 'item_name' => 'CARE LABEL CL-2', 'clr_name' => '', 'size' => '', 'art_name' => 'S110728', 'uom' => 'Piece', 'stock_qty' => '2000', 'shade' => ''),
            107 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => '85229', 'mr_order_no' => '24H2LEV010', 'mr_po_no' => 'All', 'item_name' => 'CARE LABEL CL-4', 'clr_name' => '', 'size' => '', 'art_name' => 'S110799', 'uom' => 'Piece', 'stock_qty' => '2000', 'shade' => ''),
            108 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => '04511', 'mr_order_no' => '24H1LEV011', 'mr_po_no' => 'All', 'item_name' => 'CARE LABEL CL-1', 'clr_name' => '', 'size' => '', 'art_name' => 'S117651', 'uom' => 'Piece', 'stock_qty' => '2750', 'shade' => ''),
            109 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => '04511', 'mr_order_no' => '24H1LEV011', 'mr_po_no' => 'All', 'item_name' => 'CARE LABEL CL-2', 'clr_name' => '', 'size' => '', 'art_name' => 'S110728', 'uom' => 'Piece', 'stock_qty' => '2750', 'shade' => ''),
            110 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => '04511', 'mr_order_no' => '24H1LEV011', 'mr_po_no' => 'All', 'item_name' => 'CARE LABEL CL-4', 'clr_name' => '', 'size' => '', 'art_name' => 'S110799', 'uom' => 'Piece', 'stock_qty' => '2750', 'shade' => ''),
            111 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => '29507', 'mr_order_no' => '24H1LEV046', 'mr_po_no' => 'All', 'item_name' => 'CARE LABEL CL-1', 'clr_name' => '', 'size' => '', 'art_name' => 'S110673', 'uom' => 'Piece', 'stock_qty' => '760', 'shade' => ''),
            112 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => '29507', 'mr_order_no' => '24H1LEV046', 'mr_po_no' => 'All', 'item_name' => 'CARE LABEL CL-2', 'clr_name' => '', 'size' => '', 'art_name' => 'S110728', 'uom' => 'Piece', 'stock_qty' => '760', 'shade' => ''),
            113 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => '29507', 'mr_order_no' => '24H1LEV046', 'mr_po_no' => 'All', 'item_name' => 'CARE LABEL CL-4', 'clr_name' => '', 'size' => '', 'art_name' => 'S110799', 'uom' => 'Piece', 'stock_qty' => '760', 'shade' => ''),
            114 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => '29507', 'mr_order_no' => '24H1LEV097', 'mr_po_no' => 'All', 'item_name' => 'CARE LABEL CL-1', 'clr_name' => '', 'size' => '', 'art_name' => 'S110673', 'uom' => 'Piece', 'stock_qty' => '5600', 'shade' => ''),
            115 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => '29507', 'mr_order_no' => '24H1LEV097', 'mr_po_no' => 'All', 'item_name' => 'CARE LABEL CL-2', 'clr_name' => '', 'size' => '', 'art_name' => 'S110728', 'uom' => 'Piece', 'stock_qty' => '5600', 'shade' => ''),
            116 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => '29507', 'mr_order_no' => '24H1LEV097', 'mr_po_no' => 'All', 'item_name' => 'CARE LABEL CL-4', 'clr_name' => '', 'size' => '', 'art_name' => 'S110799', 'uom' => 'Piece', 'stock_qty' => '5600', 'shade' => ''),
            117 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => '29507', 'mr_order_no' => '24H1LEV098', 'mr_po_no' => 'All', 'item_name' => 'CARE LABEL CL-1', 'clr_name' => '', 'size' => '', 'art_name' => 'S117651', 'uom' => 'Piece', 'stock_qty' => '1600', 'shade' => ''),
            118 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => '29507', 'mr_order_no' => '24H1LEV098', 'mr_po_no' => 'All', 'item_name' => 'CARE LABEL CL-2', 'clr_name' => '', 'size' => '', 'art_name' => 'S110728', 'uom' => 'Piece', 'stock_qty' => '1600', 'shade' => ''),
            119 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => '29507', 'mr_order_no' => '24H1LEV098', 'mr_po_no' => 'All', 'item_name' => 'CARE LABEL CL-4', 'clr_name' => '', 'size' => '', 'art_name' => 'S110799', 'uom' => 'Piece', 'stock_qty' => '1600', 'shade' => ''),
            120 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => '08513', 'mr_order_no' => '24H1LEV104', 'mr_po_no' => 'All', 'item_name' => 'CARE LABEL CL-1', 'clr_name' => '', 'size' => '', 'art_name' => 'S110673', 'uom' => 'Piece', 'stock_qty' => '2000', 'shade' => ''),
            121 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => '08513', 'mr_order_no' => '24H1LEV104', 'mr_po_no' => 'All', 'item_name' => 'CARE LABEL CL-2', 'clr_name' => '', 'size' => '', 'art_name' => 'S110728', 'uom' => 'Piece', 'stock_qty' => '2000', 'shade' => ''),
            122 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => '08513', 'mr_order_no' => '24H1LEV104', 'mr_po_no' => 'All', 'item_name' => 'CARE LABEL CL-4', 'clr_name' => '', 'size' => '', 'art_name' => 'S110799', 'uom' => 'Piece', 'stock_qty' => '2000', 'shade' => ''),
            123 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => 'A2784', 'mr_order_no' => '24H1LEV242', 'mr_po_no' => 'All', 'item_name' => 'CARE LABEL CL-4', 'clr_name' => '', 'size' => '', 'art_name' => 'S110799', 'uom' => 'Piece', 'stock_qty' => '3800', 'shade' => ''),
            124 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => 'A2784', 'mr_order_no' => '24H1LEV242', 'mr_po_no' => 'All', 'item_name' => 'CARE LABEL CL-2', 'clr_name' => '', 'size' => '', 'art_name' => 'S112318', 'uom' => 'Piece', 'stock_qty' => '3800', 'shade' => ''),
            125 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => 'A2784-0000', 'mr_order_no' => '24H1LEV242', 'mr_po_no' => 'All', 'item_name' => 'CARE LABEL CL-8', 'clr_name' => '', 'size' => '', 'art_name' => 'S110816', 'uom' => 'Piece', 'stock_qty' => '3800', 'shade' => ''),
            126 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => 'A5713-0001', 'mr_order_no' => '24H1LEV143', 'mr_po_no' => 'All', 'item_name' => 'CARE LABEL CL-6', 'clr_name' => '', 'size' => '', 'art_name' => 'S110812', 'uom' => 'Piece', 'stock_qty' => '4150', 'shade' => ''),
            127 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => 'A5753', 'mr_order_no' => '24H1LEV143', 'mr_po_no' => 'All', 'item_name' => 'CARE LABEL CL-4', 'clr_name' => '', 'size' => '', 'art_name' => 'S110799', 'uom' => 'Piece', 'stock_qty' => '4150', 'shade' => ''),
            128 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => 'A5753', 'mr_order_no' => '24H1LEV143', 'mr_po_no' => 'All', 'item_name' => 'CARE LABEL CL-2', 'clr_name' => '', 'size' => '', 'art_name' => 'S112318', 'uom' => 'Piece', 'stock_qty' => '4150', 'shade' => ''),
            129 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => '23251', 'mr_order_no' => '24H1LEV061', 'mr_po_no' => 'All', 'item_name' => 'CARE LABEL CL-1', 'clr_name' => '', 'size' => '', 'art_name' => 'S110649', 'uom' => 'Piece', 'stock_qty' => '38800', 'shade' => ''),
            130 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => '23251', 'mr_order_no' => '24H1LEV061', 'mr_po_no' => 'All', 'item_name' => 'CARE LABEL CL-2', 'clr_name' => '', 'size' => '', 'art_name' => 'S110728', 'uom' => 'Piece', 'stock_qty' => '38800', 'shade' => ''),
            131 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => '23251', 'mr_order_no' => '24H1LEV061', 'mr_po_no' => 'All', 'item_name' => 'CARE LABEL CL-4', 'clr_name' => '', 'size' => '', 'art_name' => 'S110799', 'uom' => 'Piece', 'stock_qty' => '38800', 'shade' => ''),
            132 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => 'A2784', 'mr_order_no' => '24H2LEV101', 'mr_po_no' => 'All', 'item_name' => 'CARE LABEL CL-5', 'clr_name' => '', 'size' => '', 'art_name' => 'S112051', 'uom' => 'Piece', 'stock_qty' => '9700', 'shade' => ''),
            133 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => 'A2784', 'mr_order_no' => '24H2LEV101', 'mr_po_no' => 'All', 'item_name' => 'CARE LABEL CL-2', 'clr_name' => '', 'size' => '', 'art_name' => 'S112318', 'uom' => 'Piece', 'stock_qty' => '9680', 'shade' => ''),
            134 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => 'A2784', 'mr_order_no' => '24H2LEV101', 'mr_po_no' => 'All', 'item_name' => 'CARE LABEL CL-9', 'clr_name' => '', 'size' => '', 'art_name' => 'S114828', 'uom' => 'Piece', 'stock_qty' => '9700', 'shade' => ''),
            135 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => '39447', 'mr_order_no' => '24H1LEV573', 'mr_po_no' => 'All', 'item_name' => 'CARE LABEL CL-2', 'clr_name' => '', 'size' => '', 'art_name' => 'S110728', 'uom' => 'Piece', 'stock_qty' => '1300', 'shade' => ''),
            136 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => '39447', 'mr_order_no' => '24H1LEV573', 'mr_po_no' => 'All', 'item_name' => 'CARE LABEL CL-4', 'clr_name' => '', 'size' => '', 'art_name' => 'S110799', 'uom' => 'Piece', 'stock_qty' => '1300', 'shade' => ''),
            137 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => '39447', 'mr_order_no' => '24H1LEV573', 'mr_po_no' => 'All', 'item_name' => 'CARE LABEL CL-1', 'clr_name' => '', 'size' => '', 'art_name' => 'S110677', 'uom' => 'Piece', 'stock_qty' => '1300', 'shade' => ''),
            138 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => '85226', 'mr_order_no' => '24H1LEV023', 'mr_po_no' => 'All', 'item_name' => 'CARE LABEL CL-1', 'clr_name' => '', 'size' => '', 'art_name' => 'S110677', 'uom' => 'Piece', 'stock_qty' => '21350', 'shade' => ''),
            139 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => '85226', 'mr_order_no' => '24H1LEV023', 'mr_po_no' => 'All', 'item_name' => 'CARE LABEL CL-4', 'clr_name' => '', 'size' => '', 'art_name' => 'S110799', 'uom' => 'Piece', 'stock_qty' => '21350', 'shade' => ''),
            140 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => '85226', 'mr_order_no' => '24H1LEV023', 'mr_po_no' => 'All', 'item_name' => 'CARE LABEL CL-2', 'clr_name' => '', 'size' => '', 'art_name' => 'S110728', 'uom' => 'Piece', 'stock_qty' => '21350', 'shade' => ''),
            141 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => '23251', 'mr_order_no' => '24H1LEV060', 'mr_po_no' => 'All', 'item_name' => 'CARE LABEL CL-1', 'clr_name' => '', 'size' => '', 'art_name' => 'S110677', 'uom' => 'Piece', 'stock_qty' => '4950', 'shade' => ''),
            142 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => '23251', 'mr_order_no' => '24H1LEV060', 'mr_po_no' => 'All', 'item_name' => 'CARE LABEL CL-2', 'clr_name' => '', 'size' => '', 'art_name' => 'S110728', 'uom' => 'Piece', 'stock_qty' => '4950', 'shade' => ''),
            143 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => '23251', 'mr_order_no' => '24H1LEV060', 'mr_po_no' => 'All', 'item_name' => 'CARE LABEL CL-4', 'clr_name' => '', 'size' => '', 'art_name' => 'S110799', 'uom' => 'Piece', 'stock_qty' => '4950', 'shade' => ''),
            144 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => '39441', 'mr_order_no' => '24H1LEV063', 'mr_po_no' => 'All', 'item_name' => 'CARE LABEL CL-4', 'clr_name' => '', 'size' => '', 'art_name' => 'S110799', 'uom' => 'Piece', 'stock_qty' => '6700', 'shade' => ''),
            145 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => '39441', 'mr_order_no' => '24H1LEV063', 'mr_po_no' => 'All', 'item_name' => 'CARE LABEL CL-2', 'clr_name' => '', 'size' => '', 'art_name' => 'S110728', 'uom' => 'Piece', 'stock_qty' => '6700', 'shade' => ''),
            146 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => '39441', 'mr_order_no' => '24H1LEV063', 'mr_po_no' => 'All', 'item_name' => 'CARE LABEL CL-1', 'clr_name' => '', 'size' => '', 'art_name' => 'S110677', 'uom' => 'Piece', 'stock_qty' => '6700', 'shade' => ''),
            147 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => '00514', 'mr_order_no' => '24H1LEV249', 'mr_po_no' => 'All', 'item_name' => 'CARE LABEL CL-1', 'clr_name' => '', 'size' => '', 'art_name' => 'S110673', 'uom' => 'Piece', 'stock_qty' => '1865', 'shade' => ''),
            148 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => '00514', 'mr_order_no' => '24H1LEV249', 'mr_po_no' => 'All', 'item_name' => 'CARE LABEL CL-1', 'clr_name' => '', 'size' => '', 'art_name' => 'S110677', 'uom' => 'Piece', 'stock_qty' => '3919', 'shade' => ''),
            149 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => '00514', 'mr_order_no' => '24H1LEV249', 'mr_po_no' => 'All', 'item_name' => 'CARE LABEL CL-4', 'clr_name' => '', 'size' => '', 'art_name' => 'S110799', 'uom' => 'Piece', 'stock_qty' => '5292', 'shade' => ''),
            150 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => '00514', 'mr_order_no' => '24H1LEV249', 'mr_po_no' => 'All', 'item_name' => 'CARE LABEL CL-4', 'clr_name' => '', 'size' => '', 'art_name' => 'S110794', 'uom' => 'Piece', 'stock_qty' => '3919', 'shade' => ''),
            151 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => '00514', 'mr_order_no' => '24H1LEV249', 'mr_po_no' => 'All', 'item_name' => 'CARE LABEL CL-2', 'clr_name' => '', 'size' => '', 'art_name' => 'S110728', 'uom' => 'Piece', 'stock_qty' => '9211', 'shade' => ''),
            152 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => '39441', 'mr_order_no' => '24H1LEV263', 'mr_po_no' => 'All', 'item_name' => 'CARE LABEL CL-2', 'clr_name' => '', 'size' => '', 'art_name' => 'S110728', 'uom' => 'Piece', 'stock_qty' => '300', 'shade' => ''),
            153 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => '39441', 'mr_order_no' => '24H1LEV263', 'mr_po_no' => 'All', 'item_name' => 'CARE LABEL CL-1', 'clr_name' => '', 'size' => '', 'art_name' => 'S110677', 'uom' => 'Piece', 'stock_qty' => '300', 'shade' => ''),
            154 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => '39441', 'mr_order_no' => '24H1LEV263', 'mr_po_no' => 'All', 'item_name' => 'CARE LABEL CL-4', 'clr_name' => '', 'size' => '', 'art_name' => 'S110799', 'uom' => 'Piece', 'stock_qty' => '300', 'shade' => ''),
            155 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => '85226', 'mr_order_no' => '24H1LEV264', 'mr_po_no' => 'All', 'item_name' => 'CARE LABEL CL-2', 'clr_name' => '', 'size' => '', 'art_name' => 'S110728', 'uom' => 'Piece', 'stock_qty' => '270', 'shade' => ''),
            156 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => '85226', 'mr_order_no' => '24H1LEV264', 'mr_po_no' => 'All', 'item_name' => 'CARE LABEL CL-1', 'clr_name' => '', 'size' => '', 'art_name' => 'S110677', 'uom' => 'Piece', 'stock_qty' => '270', 'shade' => ''),
            157 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => '85226', 'mr_order_no' => '24H1LEV264', 'mr_po_no' => 'All', 'item_name' => 'CARE LABEL CL-4', 'clr_name' => '', 'size' => '', 'art_name' => 'S110799', 'uom' => 'Piece', 'stock_qty' => '270', 'shade' => ''),
            158 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => 'A4764', 'mr_order_no' => '24H1LEV016', 'mr_po_no' => 'All', 'item_name' => 'CARE LABEL CL-2', 'clr_name' => '', 'size' => '', 'art_name' => 'S110728', 'uom' => 'Piece', 'stock_qty' => '1000', 'shade' => ''),
            159 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => 'A4764', 'mr_order_no' => '24H1LEV016', 'mr_po_no' => 'All', 'item_name' => 'CARE LABEL CL-1', 'clr_name' => '', 'size' => '', 'art_name' => 'S110649', 'uom' => 'Piece', 'stock_qty' => '1000', 'shade' => ''),
            160 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => '85226', 'mr_order_no' => '24H2LEV279', 'mr_po_no' => 'All', 'item_name' => 'CARE LABEL CL-2', 'clr_name' => '', 'size' => '', 'art_name' => 'S110728', 'uom' => 'Piece', 'stock_qty' => '1300', 'shade' => ''),
            161 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => '85226', 'mr_order_no' => '24H2LEV279', 'mr_po_no' => 'All', 'item_name' => 'CARE LABEL CL-1', 'clr_name' => '', 'size' => '', 'art_name' => 'S110677', 'uom' => 'Piece', 'stock_qty' => '1300', 'shade' => ''),
            162 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => 'A8918', 'mr_order_no' => '24H1LEV086', 'mr_po_no' => 'All', 'item_name' => 'CARE LABEL CL-4', 'clr_name' => '', 'size' => '', 'art_name' => 'S110799', 'uom' => 'Piece', 'stock_qty' => '1800', 'shade' => ''),
            163 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => 'A8919', 'mr_order_no' => '24H1LEV092', 'mr_po_no' => 'All', 'item_name' => 'CARE LABEL CL-4', 'clr_name' => '', 'size' => '', 'art_name' => 'S110799', 'uom' => 'Piece', 'stock_qty' => '1400', 'shade' => ''),
            164 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => 'A8917', 'mr_order_no' => '24H1LEV001', 'mr_po_no' => 'All', 'item_name' => 'CARE LABEL CL-4', 'clr_name' => '', 'size' => '', 'art_name' => 'S110799', 'uom' => 'Piece', 'stock_qty' => '5200', 'shade' => ''),
            165 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => 'A8273', 'mr_order_no' => '24H1LEV081', 'mr_po_no' => 'All', 'item_name' => 'CARE LABEL CL-4', 'clr_name' => '', 'size' => '', 'art_name' => 'S110799', 'uom' => 'Piece', 'stock_qty' => '3670', 'shade' => ''),
            166 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => 'A8299', 'mr_order_no' => '24H1LEV084', 'mr_po_no' => 'All', 'item_name' => 'CARE LABEL CL-4', 'clr_name' => '', 'size' => '', 'art_name' => 'S110799', 'uom' => 'Piece', 'stock_qty' => '8251', 'shade' => ''),
            167 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => 'A8815', 'mr_order_no' => '24H1LEV085', 'mr_po_no' => 'All', 'item_name' => 'CARE LABEL CL-4', 'clr_name' => '', 'size' => '', 'art_name' => 'S110799', 'uom' => 'Piece', 'stock_qty' => '6670', 'shade' => ''),
            168 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => 'A8280', 'mr_order_no' => '24H1LEV082', 'mr_po_no' => 'All', 'item_name' => 'CARE LABEL CL-4', 'clr_name' => '', 'size' => '', 'art_name' => 'S110799', 'uom' => 'Piece', 'stock_qty' => '10030', 'shade' => ''),
            169 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => 'A8281', 'mr_order_no' => '24H1LEV083', 'mr_po_no' => 'All', 'item_name' => 'CARE LABEL CL-4', 'clr_name' => '', 'size' => '', 'art_name' => 'S110799', 'uom' => 'Piece', 'stock_qty' => '3010', 'shade' => ''),
            170 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => '000EN', 'mr_order_no' => '24H1LEV079', 'mr_po_no' => 'All', 'item_name' => 'CARE LABEL CL-4', 'clr_name' => '', 'size' => '', 'art_name' => 'S110799', 'uom' => 'Piece', 'stock_qty' => '1000', 'shade' => ''),
            171 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => 'A2260', 'mr_order_no' => '24H1LEV003', 'mr_po_no' => 'All', 'item_name' => 'MATCH BOOK', 'clr_name' => '', 'size' => '', 'art_name' => '', 'uom' => 'Piece', 'stock_qty' => '3638', 'shade' => ''),
            172 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => '17196', 'mr_order_no' => '23H1LEV546', 'mr_po_no' => 'All', 'item_name' => 'MATCH BOOK', 'clr_name' => '', 'size' => '', 'art_name' => '', 'uom' => 'Piece', 'stock_qty' => '7152', 'shade' => ''),
            173 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => 'A6525', 'mr_order_no' => '24H1LEV080', 'mr_po_no' => 'All', 'item_name' => 'MATCH BOOK', 'clr_name' => '', 'size' => '', 'art_name' => '', 'uom' => 'Piece', 'stock_qty' => '5220', 'shade' => ''),
            174 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => 'A8273', 'mr_order_no' => '24H1LEV081', 'mr_po_no' => 'All', 'item_name' => 'MATCH BOOK', 'clr_name' => '', 'size' => '', 'art_name' => '', 'uom' => 'Piece', 'stock_qty' => '3420', 'shade' => ''),
            175 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => 'A8918', 'mr_order_no' => '24H1LEV086', 'mr_po_no' => 'All', 'item_name' => 'MATCH BOOK', 'clr_name' => '', 'size' => '', 'art_name' => '', 'uom' => 'Piece', 'stock_qty' => '1640', 'shade' => ''),
            176 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => 'A8919', 'mr_order_no' => '24H1LEV092', 'mr_po_no' => 'All', 'item_name' => 'MATCH BOOK', 'clr_name' => '', 'size' => '', 'art_name' => '', 'uom' => 'Piece', 'stock_qty' => '1120', 'shade' => ''),
            177 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => 'A4761', 'mr_order_no' => '23H1LEV709', 'mr_po_no' => 'All', 'item_name' => 'MATCH BOOK', 'clr_name' => '', 'size' => '', 'art_name' => '', 'uom' => 'Piece', 'stock_qty' => '4831', 'shade' => ''),
            178 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => '85229', 'mr_order_no' => '24H1LEV067', 'mr_po_no' => 'All', 'item_name' => 'MATCH BOOK', 'clr_name' => '', 'size' => '', 'art_name' => '', 'uom' => 'Piece', 'stock_qty' => '11473', 'shade' => ''),
            179 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => '04511', 'mr_order_no' => '24H1LEV178', 'mr_po_no' => 'All', 'item_name' => 'MATCH BOOK', 'clr_name' => '', 'size' => '', 'art_name' => '', 'uom' => 'Piece', 'stock_qty' => '14288', 'shade' => ''),
            180 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => '04511', 'mr_order_no' => '24H1LEV179', 'mr_po_no' => 'All', 'item_name' => 'MATCH BOOK', 'clr_name' => '', 'size' => '', 'art_name' => '', 'uom' => 'Piece', 'stock_qty' => '14301', 'shade' => ''),
            181 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => '17202', 'mr_order_no' => '23H1LEV554', 'mr_po_no' => 'All', 'item_name' => 'MATCH BOOK', 'clr_name' => '', 'size' => '', 'art_name' => '', 'uom' => 'Piece', 'stock_qty' => '3962', 'shade' => ''),
            182 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => '39441', 'mr_order_no' => '23H1LEV728', 'mr_po_no' => 'All', 'item_name' => 'MATCH BOOK', 'clr_name' => '', 'size' => '', 'art_name' => '', 'uom' => 'Piece', 'stock_qty' => '1970', 'shade' => ''),
            183 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => 'A4661', 'mr_order_no' => '23H1LEV730', 'mr_po_no' => 'All', 'item_name' => 'MATCH BOOK', 'clr_name' => '', 'size' => '', 'art_name' => '', 'uom' => 'Piece', 'stock_qty' => '1839', 'shade' => ''),
            184 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => '23251', 'mr_order_no' => '24H1LEV057', 'mr_po_no' => 'All', 'item_name' => 'MATCH BOOK', 'clr_name' => '', 'size' => '', 'art_name' => '', 'uom' => 'Piece', 'stock_qty' => '19751', 'shade' => ''),
            185 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => 'A8280', 'mr_order_no' => '24H1LEV082', 'mr_po_no' => 'All', 'item_name' => 'MATCH BOOK', 'clr_name' => '', 'size' => '', 'art_name' => '', 'uom' => 'Piece', 'stock_qty' => '9830', 'shade' => ''),
            186 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => 'A8281', 'mr_order_no' => '24H1LEV083', 'mr_po_no' => 'All', 'item_name' => 'MATCH BOOK', 'clr_name' => '', 'size' => '', 'art_name' => '', 'uom' => 'Piece', 'stock_qty' => '2790', 'shade' => ''),
            187 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => 'A8299', 'mr_order_no' => '24H1LEV084', 'mr_po_no' => 'All', 'item_name' => 'MATCH BOOK', 'clr_name' => '', 'size' => '', 'art_name' => '', 'uom' => 'Piece', 'stock_qty' => '7900', 'shade' => ''),
            188 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => 'A8815', 'mr_order_no' => '24H1LEV085', 'mr_po_no' => 'All', 'item_name' => 'MATCH BOOK', 'clr_name' => '', 'size' => '', 'art_name' => '', 'uom' => 'Piece', 'stock_qty' => '6350', 'shade' => ''),
            189 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => 'A8917', 'mr_order_no' => '24H2LEV001', 'mr_po_no' => 'All', 'item_name' => 'MATCH BOOK', 'clr_name' => '', 'size' => '', 'art_name' => '', 'uom' => 'Piece', 'stock_qty' => '560', 'shade' => ''),
            190 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => 'A7365', 'mr_order_no' => '23H1LEV638', 'mr_po_no' => 'All', 'item_name' => 'MATCH BOOK', 'clr_name' => '', 'size' => '', 'art_name' => '', 'uom' => 'Piece', 'stock_qty' => '2060', 'shade' => ''),
            191 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => 'A5753', 'mr_order_no' => '23H1LEV713', 'mr_po_no' => 'All', 'item_name' => 'MATCH BOOK', 'clr_name' => '', 'size' => '', 'art_name' => '', 'uom' => 'Piece', 'stock_qty' => '5270', 'shade' => ''),
            192 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => '04511', 'mr_order_no' => '23H1LEV731', 'mr_po_no' => 'All', 'item_name' => 'MATCH BOOK', 'clr_name' => '', 'size' => '', 'art_name' => '', 'uom' => 'Piece', 'stock_qty' => '3200', 'shade' => ''),
            193 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => '18181', 'mr_order_no' => '24H1LEV012', 'mr_po_no' => 'All', 'item_name' => 'MATCH BOOK', 'clr_name' => '', 'size' => '', 'art_name' => '', 'uom' => 'Piece', 'stock_qty' => '7760', 'shade' => ''),
            194 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => '85226', 'mr_order_no' => '24H1LEV020', 'mr_po_no' => 'All', 'item_name' => 'MATCH BOOK', 'clr_name' => '', 'size' => '', 'art_name' => '', 'uom' => 'Piece', 'stock_qty' => '5430', 'shade' => ''),
            195 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => '39441', 'mr_order_no' => '24H1LEV062', 'mr_po_no' => 'All', 'item_name' => 'MATCH BOOK', 'clr_name' => '', 'size' => '', 'art_name' => '', 'uom' => 'Piece', 'stock_qty' => '1990', 'shade' => ''),
            196 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => '17202', 'mr_order_no' => '24H1LEV070', 'mr_po_no' => 'All', 'item_name' => 'MATCH BOOK', 'clr_name' => '', 'size' => '', 'art_name' => '', 'uom' => 'Piece', 'stock_qty' => '2875', 'shade' => ''),
            197 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => '00505', 'mr_order_no' => '24H1LEV100', 'mr_po_no' => 'All', 'item_name' => 'MATCH BOOK', 'clr_name' => '', 'size' => '', 'art_name' => '', 'uom' => 'Piece', 'stock_qty' => '2430', 'shade' => ''),
            198 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => '04511', 'mr_order_no' => '24H1LEV008', 'mr_po_no' => 'All', 'item_name' => 'MATCH BOOK', 'clr_name' => '', 'size' => '', 'art_name' => '', 'uom' => 'Piece', 'stock_qty' => '10990', 'shade' => ''),
            199 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => '85226', 'mr_order_no' => '24H1LEV021', 'mr_po_no' => 'All', 'item_name' => 'MATCH BOOK', 'clr_name' => '', 'size' => '', 'art_name' => '', 'uom' => 'Piece', 'stock_qty' => '31350', 'shade' => ''),
            200 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => 'A4661', 'mr_order_no' => '24H1LEV029', 'mr_po_no' => 'All', 'item_name' => 'MATCH BOOK', 'clr_name' => '', 'size' => '', 'art_name' => '', 'uom' => 'Piece', 'stock_qty' => '5320', 'shade' => ''),
            201 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => '17196', 'mr_order_no' => '24H1LEV047', 'mr_po_no' => 'All', 'item_name' => 'MATCH BOOK', 'clr_name' => '', 'size' => '', 'art_name' => '', 'uom' => 'Piece', 'stock_qty' => '8060', 'shade' => ''),
            202 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => '17202', 'mr_order_no' => '24H1LEV050', 'mr_po_no' => 'All', 'item_name' => 'MATCH BOOK', 'clr_name' => '', 'size' => '', 'art_name' => '', 'uom' => 'Piece', 'stock_qty' => '14990', 'shade' => ''),
            203 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => '23251', 'mr_order_no' => '24H1LEV056', 'mr_po_no' => 'All', 'item_name' => 'MATCH BOOK', 'clr_name' => '', 'size' => '', 'art_name' => '', 'uom' => 'Piece', 'stock_qty' => '11570', 'shade' => ''),
            204 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => '75484', 'mr_order_no' => '24H1LEV099', 'mr_po_no' => 'All', 'item_name' => 'MATCH BOOK', 'clr_name' => '', 'size' => '', 'art_name' => '', 'uom' => 'Piece', 'stock_qty' => '1310', 'shade' => ''),
            205 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => '24878', 'mr_order_no' => '24H1LEV106', 'mr_po_no' => 'All', 'item_name' => 'MATCH BOOK', 'clr_name' => '', 'size' => '', 'art_name' => '', 'uom' => 'Piece', 'stock_qty' => '1390', 'shade' => ''),
            206 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => '39441', 'mr_order_no' => '24H1LEV107', 'mr_po_no' => 'All', 'item_name' => 'MATCH BOOK', 'clr_name' => '', 'size' => '', 'art_name' => '', 'uom' => 'Piece', 'stock_qty' => '1960', 'shade' => ''),
            207 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => 'A7368', 'mr_order_no' => '23H1LEV710', 'mr_po_no' => 'All', 'item_name' => 'MATCH BOOK', 'clr_name' => '', 'size' => '', 'art_name' => '', 'uom' => 'Piece', 'stock_qty' => '2983', 'shade' => ''),
            208 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => '23251', 'mr_order_no' => '24H1LEV058', 'mr_po_no' => 'All', 'item_name' => 'MATCH BOOK', 'clr_name' => '', 'size' => '', 'art_name' => '', 'uom' => 'Piece', 'stock_qty' => '11057', 'shade' => ''),
            209 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => 'A5752', 'mr_order_no' => '24H1LEV112', 'mr_po_no' => 'All', 'item_name' => 'MATCH BOOK', 'clr_name' => '', 'size' => '', 'art_name' => '', 'uom' => 'Piece', 'stock_qty' => '2541', 'shade' => ''),
            210 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => 'A5753', 'mr_order_no' => '24H1LEV113', 'mr_po_no' => 'All', 'item_name' => 'MATCH BOOK', 'clr_name' => '', 'size' => '', 'art_name' => '', 'uom' => 'Piece', 'stock_qty' => '3230', 'shade' => ''),
            211 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => '04511', 'mr_order_no' => '24H1LEV009', 'mr_po_no' => 'All', 'item_name' => 'MATCH BOOK', 'clr_name' => '', 'size' => '', 'art_name' => '', 'uom' => 'Piece', 'stock_qty' => '2090', 'shade' => ''),
            212 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => '17196', 'mr_order_no' => '23H1LEV546', 'mr_po_no' => 'All', 'item_name' => 'PRICE TICKET', 'clr_name' => '', 'size' => '', 'art_name' => '', 'uom' => 'Piece', 'stock_qty' => '7125', 'shade' => ''),
            213 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => 'A4761', 'mr_order_no' => '23H1LEV709', 'mr_po_no' => 'All', 'item_name' => 'PRICE TICKET', 'clr_name' => '', 'size' => '', 'art_name' => '', 'uom' => 'Piece', 'stock_qty' => '4831', 'shade' => ''),
            214 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => '85229', 'mr_order_no' => '24H1LEV067', 'mr_po_no' => 'All', 'item_name' => 'PRICE TICKET', 'clr_name' => '', 'size' => '', 'art_name' => '', 'uom' => 'Piece', 'stock_qty' => '11283', 'shade' => ''),
            215 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => '04511', 'mr_order_no' => '24H1LEV178', 'mr_po_no' => 'All', 'item_name' => 'PRICE TICKET', 'clr_name' => '', 'size' => '', 'art_name' => '', 'uom' => 'Piece', 'stock_qty' => '14288', 'shade' => ''),
            216 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => '04511', 'mr_order_no' => '24H1LEV179', 'mr_po_no' => 'All', 'item_name' => 'PRICE TICKET', 'clr_name' => '', 'size' => '', 'art_name' => '', 'uom' => 'Piece', 'stock_qty' => '14301', 'shade' => ''),
            217 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => '39441', 'mr_order_no' => '23H1LEV728', 'mr_po_no' => 'All', 'item_name' => 'PRICE TICKET', 'clr_name' => '', 'size' => '', 'art_name' => '', 'uom' => 'Piece', 'stock_qty' => '1770', 'shade' => ''),
            218 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => 'A4661', 'mr_order_no' => '23H1LEV730', 'mr_po_no' => 'All', 'item_name' => 'PRICE TICKET', 'clr_name' => '', 'size' => '', 'art_name' => '', 'uom' => 'Piece', 'stock_qty' => '1591', 'shade' => ''),
            219 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => '17202', 'mr_order_no' => '23H1LEV554', 'mr_po_no' => 'All', 'item_name' => 'PRICE TICKET', 'clr_name' => '', 'size' => '', 'art_name' => '', 'uom' => 'Piece', 'stock_qty' => '3844', 'shade' => ''),
            220 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => 'A7365', 'mr_order_no' => '23H1LEV638', 'mr_po_no' => 'All', 'item_name' => 'PRICE TICKET', 'clr_name' => '', 'size' => '', 'art_name' => '', 'uom' => 'Piece', 'stock_qty' => '1822', 'shade' => ''),
            221 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => 'A5753', 'mr_order_no' => '23H1LEV713', 'mr_po_no' => 'All', 'item_name' => 'PRICE TICKET', 'clr_name' => '', 'size' => '', 'art_name' => '', 'uom' => 'Piece', 'stock_qty' => '4792', 'shade' => ''),
            222 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => '04511', 'mr_order_no' => '23H1LEV731', 'mr_po_no' => 'All', 'item_name' => 'PRICE TICKET', 'clr_name' => '', 'size' => '', 'art_name' => '', 'uom' => 'Piece', 'stock_qty' => '2910', 'shade' => ''),
            223 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => '18181', 'mr_order_no' => '24H1LEV012', 'mr_po_no' => 'All', 'item_name' => 'PRICE TICKET', 'clr_name' => '', 'size' => '', 'art_name' => '', 'uom' => 'Piece', 'stock_qty' => '7346', 'shade' => ''),
            224 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => '85226', 'mr_order_no' => '24H1LEV020', 'mr_po_no' => 'All', 'item_name' => 'PRICE TICKET', 'clr_name' => '', 'size' => '', 'art_name' => '', 'uom' => 'Piece', 'stock_qty' => '5003', 'shade' => ''),
            225 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => '39441', 'mr_order_no' => '24H1LEV062', 'mr_po_no' => 'All', 'item_name' => 'PRICE TICKET', 'clr_name' => '', 'size' => '', 'art_name' => '', 'uom' => 'Piece', 'stock_qty' => '1753', 'shade' => ''),
            226 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => '17202', 'mr_order_no' => '24H1LEV070', 'mr_po_no' => 'All', 'item_name' => 'PRICE TICKET', 'clr_name' => '', 'size' => '', 'art_name' => '', 'uom' => 'Piece', 'stock_qty' => '2612', 'shade' => ''),
            227 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => '00505', 'mr_order_no' => '24H1LEV100', 'mr_po_no' => 'All', 'item_name' => 'PRICE TICKET', 'clr_name' => '', 'size' => '', 'art_name' => '', 'uom' => 'Piece', 'stock_qty' => '2168', 'shade' => ''),
            228 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => '24878', 'mr_order_no' => '24H1LEV106', 'mr_po_no' => 'All', 'item_name' => 'PRICE TICKET', 'clr_name' => '', 'size' => '', 'art_name' => '', 'uom' => 'Piece', 'stock_qty' => '1353', 'shade' => ''),
            229 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => '23251', 'mr_order_no' => '24H1LEV057', 'mr_po_no' => 'All', 'item_name' => 'PRICE TICKET', 'clr_name' => '', 'size' => '', 'art_name' => '', 'uom' => 'Piece', 'stock_qty' => '19516', 'shade' => ''),
            230 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => '04511', 'mr_order_no' => '24H1LEV008', 'mr_po_no' => 'All', 'item_name' => 'PRICE TICKET', 'clr_name' => '', 'size' => '', 'art_name' => '', 'uom' => 'Piece', 'stock_qty' => '10635', 'shade' => ''),
            231 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => '85226', 'mr_order_no' => '24H1LEV021', 'mr_po_no' => 'All', 'item_name' => 'PRICE TICKET', 'clr_name' => '', 'size' => '', 'art_name' => '', 'uom' => 'Piece', 'stock_qty' => '30734', 'shade' => ''),
            232 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => 'A4661', 'mr_order_no' => '24H1LEV029', 'mr_po_no' => 'All', 'item_name' => 'PRICE TICKET', 'clr_name' => '', 'size' => '', 'art_name' => '', 'uom' => 'Piece', 'stock_qty' => '5202', 'shade' => ''),
            233 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => '17196', 'mr_order_no' => '24H1LEV047', 'mr_po_no' => 'All', 'item_name' => 'PRICE TICKET', 'clr_name' => '', 'size' => '', 'art_name' => '', 'uom' => 'Piece', 'stock_qty' => '7712', 'shade' => ''),
            234 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => '17202', 'mr_order_no' => '24H1LEV050', 'mr_po_no' => 'All', 'item_name' => 'PRICE TICKET', 'clr_name' => '', 'size' => '', 'art_name' => '', 'uom' => 'Piece', 'stock_qty' => '14711', 'shade' => ''),
            235 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => '23251', 'mr_order_no' => '24H1LEV056', 'mr_po_no' => 'All', 'item_name' => 'PRICE TICKET', 'clr_name' => '', 'size' => '', 'art_name' => '', 'uom' => 'Piece', 'stock_qty' => '11359', 'shade' => ''),
            236 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => '39441', 'mr_order_no' => '24H1LEV107', 'mr_po_no' => 'All', 'item_name' => 'PRICE TICKET', 'clr_name' => '', 'size' => '', 'art_name' => '', 'uom' => 'Piece', 'stock_qty' => '1790', 'shade' => ''),
            237 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => '23251', 'mr_order_no' => '24H1LEV058', 'mr_po_no' => 'All', 'item_name' => 'PRICE TICKET', 'clr_name' => '', 'size' => '', 'art_name' => '', 'uom' => 'Piece', 'stock_qty' => '10972', 'shade' => ''),
            238 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => '04511', 'mr_order_no' => '24H1LEV009', 'mr_po_no' => 'All', 'item_name' => 'PRICE TICKET', 'clr_name' => '', 'size' => '', 'art_name' => '', 'uom' => 'Piece', 'stock_qty' => '2090', 'shade' => ''),
            239 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => 'A5753', 'mr_order_no' => '24H1LEV113', 'mr_po_no' => 'All', 'item_name' => 'PRICE TICKET', 'clr_name' => '', 'size' => '', 'art_name' => '', 'uom' => 'Piece', 'stock_qty' => '2924', 'shade' => ''),
            240 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => 'A8917', 'mr_order_no' => '24H2LEV001', 'mr_po_no' => 'All', 'item_name' => 'PRICE TICKET', 'clr_name' => '', 'size' => '', 'art_name' => '', 'uom' => 'Piece', 'stock_qty' => '4740', 'shade' => ''),
            241 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => 'A5752', 'mr_order_no' => '24H1LEV112', 'mr_po_no' => 'All', 'item_name' => 'PRICE TICKET', 'clr_name' => '', 'size' => '', 'art_name' => '', 'uom' => 'Piece', 'stock_qty' => '2541', 'shade' => ''),
            242 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => 'A2260', 'mr_order_no' => '24H1LEV003', 'mr_po_no' => 'All', 'item_name' => 'HANG TAG', 'clr_name' => '', 'size' => '', 'art_name' => '', 'uom' => 'Piece', 'stock_qty' => '3589', 'shade' => ''),
            243 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => '17196', 'mr_order_no' => '23H1LEV546', 'mr_po_no' => 'All', 'item_name' => 'HANG TAG', 'clr_name' => '', 'size' => '', 'art_name' => '', 'uom' => 'Piece', 'stock_qty' => '7152', 'shade' => ''),
            244 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => 'A4761', 'mr_order_no' => '23H1LEV709', 'mr_po_no' => 'All', 'item_name' => 'HANG TAG', 'clr_name' => '', 'size' => '', 'art_name' => '', 'uom' => 'Piece', 'stock_qty' => '4831', 'shade' => ''),
            245 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => '85229', 'mr_order_no' => '24H1LEV067', 'mr_po_no' => 'All', 'item_name' => 'HANG TAG', 'clr_name' => '', 'size' => '', 'art_name' => '', 'uom' => 'Piece', 'stock_qty' => '11473', 'shade' => ''),
            246 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => '04511', 'mr_order_no' => '24H1LEV178', 'mr_po_no' => 'All', 'item_name' => 'HANG TAG', 'clr_name' => '', 'size' => '', 'art_name' => '', 'uom' => 'Piece', 'stock_qty' => '14288', 'shade' => ''),
            247 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => '04511', 'mr_order_no' => '24H1LEV179', 'mr_po_no' => 'All', 'item_name' => 'HANG TAG', 'clr_name' => '', 'size' => '', 'art_name' => '', 'uom' => 'Piece', 'stock_qty' => '14301', 'shade' => ''),
            248 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => '17202', 'mr_order_no' => '23H1LEV554', 'mr_po_no' => 'All', 'item_name' => 'HANG TAG', 'clr_name' => '', 'size' => '', 'art_name' => '', 'uom' => 'Piece', 'stock_qty' => '3862', 'shade' => ''),
            249 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => '39441', 'mr_order_no' => '23H1LEV728', 'mr_po_no' => 'All', 'item_name' => 'HANG TAG', 'clr_name' => '', 'size' => '', 'art_name' => '', 'uom' => 'Piece', 'stock_qty' => '1770', 'shade' => ''),
            250 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => 'A4661', 'mr_order_no' => '23H1LEV730', 'mr_po_no' => 'All', 'item_name' => 'HANG TAG', 'clr_name' => '', 'size' => '', 'art_name' => '', 'uom' => 'Piece', 'stock_qty' => '1809', 'shade' => ''),
            251 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => 'A6525', 'mr_order_no' => '24H1LEV080', 'mr_po_no' => 'All', 'item_name' => 'HANG TAG', 'clr_name' => '', 'size' => '', 'art_name' => '', 'uom' => 'Piece', 'stock_qty' => '5160', 'shade' => ''),
            252 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => 'A8273', 'mr_order_no' => '24H1LEV081', 'mr_po_no' => 'All', 'item_name' => 'HANG TAG', 'clr_name' => '', 'size' => '', 'art_name' => '', 'uom' => 'Piece', 'stock_qty' => '3340', 'shade' => ''),
            253 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => 'A8919', 'mr_order_no' => '24H1LEV092', 'mr_po_no' => 'All', 'item_name' => 'HANG TAG', 'clr_name' => '', 'size' => '', 'art_name' => '', 'uom' => 'Piece', 'stock_qty' => '1060', 'shade' => ''),
            254 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => 'A0623', 'mr_order_no' => '24H1LEV086', 'mr_po_no' => 'All', 'item_name' => 'HANG TAG', 'clr_name' => '', 'size' => '', 'art_name' => '', 'uom' => 'Piece', 'stock_qty' => '1610', 'shade' => ''),
            255 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => '23251', 'mr_order_no' => '24H1LEV057', 'mr_po_no' => 'All', 'item_name' => 'HANG TAG', 'clr_name' => '', 'size' => '', 'art_name' => '', 'uom' => 'Piece', 'stock_qty' => '19545', 'shade' => ''),
            256 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => 'A8815', 'mr_order_no' => '24H1LEV085', 'mr_po_no' => 'All', 'item_name' => 'HANG TAG', 'clr_name' => '', 'size' => '', 'art_name' => '', 'uom' => 'Piece', 'stock_qty' => '6350', 'shade' => ''),
            257 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => 'A7365', 'mr_order_no' => '23H1LEV638', 'mr_po_no' => 'All', 'item_name' => 'HANG TAG', 'clr_name' => '', 'size' => '', 'art_name' => '', 'uom' => 'Piece', 'stock_qty' => '1670', 'shade' => ''),
            258 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => 'A5753', 'mr_order_no' => '23H1LEV713', 'mr_po_no' => 'All', 'item_name' => 'HANG TAG', 'clr_name' => '', 'size' => '', 'art_name' => '', 'uom' => 'Piece', 'stock_qty' => '4830', 'shade' => ''),
            259 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => '04511', 'mr_order_no' => '23H1LEV731', 'mr_po_no' => 'All', 'item_name' => 'HANG TAG', 'clr_name' => '', 'size' => '', 'art_name' => '', 'uom' => 'Piece', 'stock_qty' => '2930', 'shade' => ''),
            260 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => '18181', 'mr_order_no' => '24H1LEV012', 'mr_po_no' => 'All', 'item_name' => 'HANG TAG', 'clr_name' => '', 'size' => '', 'art_name' => '', 'uom' => 'Piece', 'stock_qty' => '7360', 'shade' => ''),
            261 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => '85226', 'mr_order_no' => '24H1LEV020', 'mr_po_no' => 'All', 'item_name' => 'HANG TAG', 'clr_name' => '', 'size' => '', 'art_name' => '', 'uom' => 'Piece', 'stock_qty' => '5040', 'shade' => ''),
            262 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => '39441', 'mr_order_no' => '24H1LEV062', 'mr_po_no' => 'All', 'item_name' => 'HANG TAG', 'clr_name' => '', 'size' => '', 'art_name' => '', 'uom' => 'Piece', 'stock_qty' => '1780', 'shade' => ''),
            263 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => '17202', 'mr_order_no' => '24H1LEV070', 'mr_po_no' => 'All', 'item_name' => 'HANG TAG', 'clr_name' => '', 'size' => '', 'art_name' => '', 'uom' => 'Piece', 'stock_qty' => '2605', 'shade' => ''),
            264 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => '00505', 'mr_order_no' => '24H1LEV100', 'mr_po_no' => 'All', 'item_name' => 'HANG TAG', 'clr_name' => '', 'size' => '', 'art_name' => '', 'uom' => 'Piece', 'stock_qty' => '2180', 'shade' => ''),
            265 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => '24878', 'mr_order_no' => '24H1LEV106', 'mr_po_no' => 'All', 'item_name' => 'HANG TAG', 'clr_name' => '', 'size' => '', 'art_name' => '', 'uom' => 'Piece', 'stock_qty' => '1360', 'shade' => ''),
            266 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => '04511', 'mr_order_no' => '24H1LEV008', 'mr_po_no' => 'All', 'item_name' => 'HANG TAG', 'clr_name' => '', 'size' => '', 'art_name' => '', 'uom' => 'Piece', 'stock_qty' => '10570', 'shade' => ''),
            267 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => '85226', 'mr_order_no' => '24H1LEV021', 'mr_po_no' => 'All', 'item_name' => 'HANG TAG', 'clr_name' => '', 'size' => '', 'art_name' => '', 'uom' => 'Piece', 'stock_qty' => '30760', 'shade' => ''),
            268 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => 'A4661', 'mr_order_no' => '24H1LEV029', 'mr_po_no' => 'All', 'item_name' => 'HANG TAG', 'clr_name' => '', 'size' => '', 'art_name' => '', 'uom' => 'Piece', 'stock_qty' => '5220', 'shade' => ''),
            269 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => '17196', 'mr_order_no' => '24H1LEV047', 'mr_po_no' => 'All', 'item_name' => 'HANG TAG', 'clr_name' => '', 'size' => '', 'art_name' => '', 'uom' => 'Piece', 'stock_qty' => '7730', 'shade' => ''),
            270 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => '17202', 'mr_order_no' => '24H1LEV050', 'mr_po_no' => 'All', 'item_name' => 'HANG TAG', 'clr_name' => '', 'size' => '', 'art_name' => '', 'uom' => 'Piece', 'stock_qty' => '14750', 'shade' => ''),
            271 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => '23251', 'mr_order_no' => '24H1LEV056', 'mr_po_no' => 'All', 'item_name' => 'HANG TAG', 'clr_name' => '', 'size' => '', 'art_name' => '', 'uom' => 'Piece', 'stock_qty' => '11390', 'shade' => ''),
            272 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => 'A8280', 'mr_order_no' => '24H1LEV082', 'mr_po_no' => 'All', 'item_name' => 'HANG TAG', 'clr_name' => '', 'size' => '', 'art_name' => '', 'uom' => 'Piece', 'stock_qty' => '9750', 'shade' => ''),
            273 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => 'A8281', 'mr_order_no' => '24H1LEV083', 'mr_po_no' => 'All', 'item_name' => 'HANG TAG', 'clr_name' => '', 'size' => '', 'art_name' => '', 'uom' => 'Piece', 'stock_qty' => '2700', 'shade' => ''),
            274 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => 'A8299', 'mr_order_no' => '24H1LEV084', 'mr_po_no' => 'All', 'item_name' => 'HANG TAG', 'clr_name' => '', 'size' => '', 'art_name' => '', 'uom' => 'Piece', 'stock_qty' => '7850', 'shade' => ''),
            275 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => '75484', 'mr_order_no' => '24H1LEV099', 'mr_po_no' => 'All', 'item_name' => 'HANG TAG', 'clr_name' => '', 'size' => '', 'art_name' => '', 'uom' => 'Piece', 'stock_qty' => '1310', 'shade' => ''),
            276 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => '39441', 'mr_order_no' => '24H1LEV107', 'mr_po_no' => 'All', 'item_name' => 'HANG TAG', 'clr_name' => '', 'size' => '', 'art_name' => '', 'uom' => 'Piece', 'stock_qty' => '1960', 'shade' => ''),
            277 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => 'A8917', 'mr_order_no' => '24H2LEV001', 'mr_po_no' => 'All', 'item_name' => 'HANG TAG', 'clr_name' => '', 'size' => '', 'art_name' => '', 'uom' => 'Piece', 'stock_qty' => '4680', 'shade' => ''),
            278 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => 'A7368', 'mr_order_no' => '23H1LEV710', 'mr_po_no' => 'All', 'item_name' => 'HANG TAG', 'clr_name' => '', 'size' => '', 'art_name' => '', 'uom' => 'Piece', 'stock_qty' => '3133', 'shade' => ''),
            279 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => '23251', 'mr_order_no' => '24H1LEV058', 'mr_po_no' => 'All', 'item_name' => 'HANG TAG', 'clr_name' => '', 'size' => '', 'art_name' => '', 'uom' => 'Piece', 'stock_qty' => '10977', 'shade' => ''),
            280 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => '04511', 'mr_order_no' => '24H1LEV009', 'mr_po_no' => 'All', 'item_name' => 'HANG TAG', 'clr_name' => '', 'size' => '', 'art_name' => '', 'uom' => 'Piece', 'stock_qty' => '2050', 'shade' => ''),
            281 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => 'A5753', 'mr_order_no' => '24H1LEV113', 'mr_po_no' => 'All', 'item_name' => 'HANG TAG', 'clr_name' => '', 'size' => '', 'art_name' => '', 'uom' => 'Piece', 'stock_qty' => '2930', 'shade' => ''),
            282 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => 'A4761', 'mr_order_no' => '23H1LEV709', 'mr_po_no' => 'All', 'item_name' => 'SIZE STICKER', 'clr_name' => '', 'size' => '', 'art_name' => '', 'uom' => 'Piece', 'stock_qty' => '4831', 'shade' => ''),
            283 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => '39441', 'mr_order_no' => '23H1LEV728', 'mr_po_no' => 'All', 'item_name' => 'SIZE STICKER', 'clr_name' => '', 'size' => '', 'art_name' => '', 'uom' => 'Piece', 'stock_qty' => '560', 'shade' => ''),
            284 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => '39441', 'mr_order_no' => '24H1LEV062', 'mr_po_no' => 'All', 'item_name' => 'SIZE STICKER', 'clr_name' => '', 'size' => '', 'art_name' => '', 'uom' => 'Piece', 'stock_qty' => '870', 'shade' => ''),
            285 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => '04511', 'mr_order_no' => '24H1LEV178', 'mr_po_no' => 'All', 'item_name' => 'SIZE STICKER', 'clr_name' => '', 'size' => '', 'art_name' => '', 'uom' => 'Piece', 'stock_qty' => '14288', 'shade' => ''),
            286 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => '04511', 'mr_order_no' => '24H1LEV179', 'mr_po_no' => 'All', 'item_name' => 'SIZE STICKER', 'clr_name' => '', 'size' => '', 'art_name' => '', 'uom' => 'Piece', 'stock_qty' => '14301', 'shade' => ''),
            287 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => 'A7365', 'mr_order_no' => '23H1LEV638', 'mr_po_no' => 'All', 'item_name' => 'SIZE STICKER', 'clr_name' => '', 'size' => '', 'art_name' => '', 'uom' => 'Piece', 'stock_qty' => '1030', 'shade' => ''),
            288 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => '18181', 'mr_order_no' => '24H1LEV012', 'mr_po_no' => 'All', 'item_name' => 'SIZE STICKER', 'clr_name' => '', 'size' => '', 'art_name' => '', 'uom' => 'Piece', 'stock_qty' => '7760', 'shade' => ''),
            289 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => '85226', 'mr_order_no' => '24H1LEV020', 'mr_po_no' => 'All', 'item_name' => 'SIZE STICKER', 'clr_name' => '', 'size' => '', 'art_name' => '', 'uom' => 'Piece', 'stock_qty' => '5430', 'shade' => ''),
            290 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => '39441', 'mr_order_no' => '24H1LEV062', 'mr_po_no' => 'All', 'item_name' => 'SIZE STICKER', 'clr_name' => '', 'size' => '', 'art_name' => '', 'uom' => 'Piece', 'stock_qty' => '1990', 'shade' => ''),
            291 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => '00505', 'mr_order_no' => '24H1LEV100', 'mr_po_no' => 'All', 'item_name' => 'SIZE STICKER', 'clr_name' => '', 'size' => '', 'art_name' => '', 'uom' => 'Piece', 'stock_qty' => '2430', 'shade' => ''),
            292 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => '04511', 'mr_order_no' => '24H1LEV008', 'mr_po_no' => 'All', 'item_name' => 'SIZE STICKER', 'clr_name' => '', 'size' => '', 'art_name' => '', 'uom' => 'Piece', 'stock_qty' => '10430', 'shade' => ''),
            293 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => '85226', 'mr_order_no' => '24H1LEV021', 'mr_po_no' => 'All', 'item_name' => 'SIZE STICKER', 'clr_name' => '', 'size' => '', 'art_name' => '', 'uom' => 'Piece', 'stock_qty' => '31010', 'shade' => ''),
            294 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => '39441', 'mr_order_no' => '24H1LEV107', 'mr_po_no' => 'All', 'item_name' => 'SIZE STICKER', 'clr_name' => '', 'size' => '', 'art_name' => '', 'uom' => 'Piece', 'stock_qty' => '1960', 'shade' => ''),
            295 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => 'A7368', 'mr_order_no' => '23H1LEV710', 'mr_po_no' => 'All', 'item_name' => 'SIZE STICKER', 'clr_name' => '', 'size' => '', 'art_name' => '', 'uom' => 'Piece', 'stock_qty' => '907', 'shade' => ''),
            296 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => '04511', 'mr_order_no' => '24H1LEV009', 'mr_po_no' => 'All', 'item_name' => 'SIZE STICKER', 'clr_name' => '', 'size' => '', 'art_name' => '', 'uom' => 'Piece', 'stock_qty' => '2090', 'shade' => ''),
            297 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => 'A6525', 'mr_order_no' => '24H1LEV080', 'mr_po_no' => 'All', 'item_name' => 'INDIA TAG', 'clr_name' => '', 'size' => '', 'art_name' => '', 'uom' => 'Piece', 'stock_qty' => '5220', 'shade' => ''),
            298 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => 'A8273', 'mr_order_no' => '24H1LEV081', 'mr_po_no' => 'All', 'item_name' => 'INDIA TAG', 'clr_name' => '', 'size' => '', 'art_name' => '', 'uom' => 'Piece', 'stock_qty' => '3420', 'shade' => ''),
            299 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => 'A8918', 'mr_order_no' => '24H1LEV086', 'mr_po_no' => 'All', 'item_name' => 'INDIA TAG', 'clr_name' => '', 'size' => '', 'art_name' => '', 'uom' => 'Piece', 'stock_qty' => '1640', 'shade' => ''),
            300 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => 'A8919', 'mr_order_no' => '24H1LEV092', 'mr_po_no' => 'All', 'item_name' => 'INDIA TAG', 'clr_name' => '', 'size' => '', 'art_name' => '', 'uom' => 'Piece', 'stock_qty' => '1120', 'shade' => ''),
            301 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => 'A8281', 'mr_order_no' => '24H1LEV083', 'mr_po_no' => 'All', 'item_name' => 'INDIA TAG', 'clr_name' => '', 'size' => '', 'art_name' => '', 'uom' => 'Piece', 'stock_qty' => '2790', 'shade' => ''),
            302 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => 'A8815', 'mr_order_no' => '24H1LEV085', 'mr_po_no' => 'All', 'item_name' => 'INDIA TAG', 'clr_name' => '', 'size' => '', 'art_name' => '', 'uom' => 'Piece', 'stock_qty' => '6480', 'shade' => ''),
            303 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => 'A8917', 'mr_order_no' => '24H2LEV001', 'mr_po_no' => 'All', 'item_name' => 'INDIA TAG', 'clr_name' => '', 'size' => '', 'art_name' => '', 'uom' => 'Piece', 'stock_qty' => '4700', 'shade' => ''),
            304 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => 'A8280', 'mr_order_no' => '24H1LEV082', 'mr_po_no' => 'All', 'item_name' => 'INDIA TAG', 'clr_name' => '', 'size' => '', 'art_name' => '', 'uom' => 'Piece', 'stock_qty' => '9830', 'shade' => ''),
            305 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => 'A8299', 'mr_order_no' => '24H1LEV084', 'mr_po_no' => 'All', 'item_name' => 'INDIA TAG', 'clr_name' => '', 'size' => '', 'art_name' => '', 'uom' => 'Piece', 'stock_qty' => '7900', 'shade' => ''),
            306 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => '56790/91', 'mr_order_no' => 'All', 'mr_po_no' => 'All', 'item_name' => 'PATCH LEATHER', 'clr_name' => '', 'size' => '', 'art_name' => 'S108460', 'uom' => 'Piece', 'stock_qty' => '45000', 'shade' => ''),
            307 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => '29507', 'mr_order_no' => '24H1LEV097', 'mr_po_no' => 'All', 'item_name' => 'PATCH LEATHER', 'clr_name' => '', 'size' => '', 'art_name' => 'L5897', 'uom' => 'Piece', 'stock_qty' => '5588', 'shade' => ''),
            308 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => '04511', 'mr_order_no' => '24H1LEV011', 'mr_po_no' => 'All', 'item_name' => 'PATCH LEATHER', 'clr_name' => '', 'size' => '', 'art_name' => 'L5897', 'uom' => 'Piece', 'stock_qty' => '2738', 'shade' => ''),
            309 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => '04511', 'mr_order_no' => '24H1LEV731', 'mr_po_no' => 'All', 'item_name' => 'PATCH LEATHER', 'clr_name' => '', 'size' => '', 'art_name' => 'L5897', 'uom' => 'Piece', 'stock_qty' => '2938', 'shade' => ''),
            310 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => 'A8818', 'mr_order_no' => '24H1LEV085', 'mr_po_no' => 'All', 'item_name' => 'MAIN SIZE LABEL', 'clr_name' => '', 'size' => '', 'art_name' => 'S112396(511)TM', 'uom' => 'Piece', 'stock_qty' => '6333', 'shade' => ''),
            311 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => 'A8917', 'mr_order_no' => '24H2LEV001', 'mr_po_no' => 'All', 'item_name' => 'MAIN SIZE LABEL', 'clr_name' => '', 'size' => '', 'art_name' => 'S112396(502)TM', 'uom' => 'Piece', 'stock_qty' => '4750', 'shade' => ''),
            312 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => 'A8281', 'mr_order_no' => '24H1LEV083', 'mr_po_no' => 'All', 'item_name' => 'MAIN SIZE LABEL', 'clr_name' => '', 'size' => '', 'art_name' => 'S126107(512)TM', 'uom' => 'Piece', 'stock_qty' => '2739', 'shade' => ''),
            313 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => 'A8280', 'mr_order_no' => '24H1LEV082', 'mr_po_no' => 'All', 'item_name' => 'MAIN SIZE LABEL', 'clr_name' => '', 'size' => '', 'art_name' => 'S126107(CARGO)', 'uom' => 'Piece', 'stock_qty' => '9746', 'shade' => ''),
            314 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => 'A8273', 'mr_order_no' => '24H1LEV081', 'mr_po_no' => 'All', 'item_name' => 'MAIN SIZE LABEL', 'clr_name' => '', 'size' => '', 'art_name' => 'S79615', 'uom' => 'Piece', 'stock_qty' => '3360', 'shade' => ''),
            315 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => 'A8273/99', 'mr_order_no' => 'All', 'mr_po_no' => 'All', 'item_name' => 'MAIN SIZE LABEL', 'clr_name' => '', 'size' => '', 'art_name' => 'S79614', 'uom' => 'Piece', 'stock_qty' => '11338', 'shade' => ''),
            316 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => 'A8299', 'mr_order_no' => '24H1LEV084', 'mr_po_no' => 'All', 'item_name' => 'MAIN SIZE LABEL', 'clr_name' => '', 'size' => '', 'art_name' => 'S12254', 'uom' => 'Piece', 'stock_qty' => '7848', 'shade' => ''),
            317 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => '56790/91', 'mr_order_no' => 'All', 'mr_po_no' => 'All', 'item_name' => 'TWILL TAPE', 'clr_name' => '', 'size' => '', 'art_name' => 'O3674D-3/8', 'uom' => 'Yard', 'stock_qty' => '59000', 'shade' => ''),
            318 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => '35412', 'mr_order_no' => 'All', 'mr_po_no' => 'All', 'item_name' => 'TWILL TAPE', 'clr_name' => '', 'size' => '', 'art_name' => 'S107884/5/16', 'uom' => 'Yard', 'stock_qty' => '63280', 'shade' => ''),
            319 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => 'A0968', 'mr_order_no' => 'All', 'mr_po_no' => 'All', 'item_name' => 'TWILL TAPE', 'clr_name' => '', 'size' => '', 'art_name' => 'S112109', 'uom' => 'Yard', 'stock_qty' => '2600', 'shade' => ''),
            320 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => 'A5752', 'mr_order_no' => 'All', 'mr_po_no' => 'All', 'item_name' => 'TWILL TAPE', 'clr_name' => '', 'size' => '', 'art_name' => 'S120836=3/4"', 'uom' => 'Yard', 'stock_qty' => '12050', 'shade' => ''),
            321 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => 'A5752', 'mr_order_no' => 'All', 'mr_po_no' => 'All', 'item_name' => 'TWILL TAPE', 'clr_name' => '', 'size' => '', 'art_name' => 'S87068=3/4"', 'uom' => 'Yard', 'stock_qty' => '25000', 'shade' => ''),
            322 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => 'A8281', 'mr_order_no' => 'All', 'mr_po_no' => 'All', 'item_name' => 'TWILL TAPE', 'clr_name' => '', 'size' => '4.5 CM', 'art_name' => '', 'uom' => 'Yard', 'stock_qty' => '4106', 'shade' => ''),
            323 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => 'A5752', 'mr_order_no' => 'All', 'mr_po_no' => 'All', 'item_name' => 'VELCRO TAPE', 'clr_name' => '', 'size' => '', 'art_name' => 'S124026', 'uom' => 'SET', 'stock_qty' => '8623', 'shade' => ''),
            324 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => 'A5752', 'mr_order_no' => 'All', 'mr_po_no' => 'All', 'item_name' => 'VELCRO TAPE', 'clr_name' => '', 'size' => '', 'art_name' => 'S124024', 'uom' => 'SET', 'stock_qty' => '9127', 'shade' => ''),
            325 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => 'A5752', 'mr_order_no' => 'All', 'mr_po_no' => 'All', 'item_name' => 'BUCKLE', 'clr_name' => '', 'size' => '', 'art_name' => 'S69364', 'uom' => 'Piece', 'stock_qty' => '8500', 'shade' => ''),
            326 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => 'A4761', 'mr_order_no' => 'All', 'mr_po_no' => 'All', 'item_name' => 'DRAW CORD', 'clr_name' => '', 'size' => '', 'art_name' => 'S125236', 'uom' => 'Yard', 'stock_qty' => '3122', 'shade' => ''),
            327 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => 'A4761', 'mr_order_no' => 'All', 'mr_po_no' => 'All', 'item_name' => 'DRAW CORD', 'clr_name' => '', 'size' => '', 'art_name' => 'S123416', 'uom' => 'Yard', 'stock_qty' => '5755', 'shade' => ''),
            328 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => 'A4761', 'mr_order_no' => 'All', 'mr_po_no' => 'All', 'item_name' => 'DRAW CORD', 'clr_name' => '', 'size' => '', 'art_name' => 'S125646', 'uom' => 'Yard', 'stock_qty' => '8300', 'shade' => ''),
            329 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => 'A4761', 'mr_order_no' => 'All', 'mr_po_no' => 'All', 'item_name' => 'DRAW CORD', 'clr_name' => '', 'size' => '', 'art_name' => 'S123412', 'uom' => 'Yard', 'stock_qty' => '1900', 'shade' => ''),
            330 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => '23251', 'mr_order_no' => 'All', 'mr_po_no' => 'All', 'item_name' => 'HANGER SIZER', 'clr_name' => '', 'size' => '28', 'art_name' => '', 'uom' => 'Piece', 'stock_qty' => '3500', 'shade' => ''),
            331 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => '23251', 'mr_order_no' => 'All', 'mr_po_no' => 'All', 'item_name' => 'HANGER SIZER', 'clr_name' => '', 'size' => '29', 'art_name' => '', 'uom' => 'Piece', 'stock_qty' => '1500', 'shade' => ''),
            332 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => '23251', 'mr_order_no' => 'All', 'mr_po_no' => 'All', 'item_name' => 'HANGER SIZER', 'clr_name' => '', 'size' => '30', 'art_name' => '', 'uom' => 'Piece', 'stock_qty' => '4000', 'shade' => ''),
            333 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => '23251', 'mr_order_no' => 'All', 'mr_po_no' => 'All', 'item_name' => 'HANGER SIZER', 'clr_name' => '', 'size' => '31', 'art_name' => '', 'uom' => 'Piece', 'stock_qty' => '5000', 'shade' => ''),
            334 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => '23251', 'mr_order_no' => 'All', 'mr_po_no' => 'All', 'item_name' => 'HANGER SIZER', 'clr_name' => '', 'size' => '32', 'art_name' => '', 'uom' => 'Piece', 'stock_qty' => '12000', 'shade' => ''),
            335 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => '23251', 'mr_order_no' => 'All', 'mr_po_no' => 'All', 'item_name' => 'HANGER SIZER', 'clr_name' => '', 'size' => '33', 'art_name' => '', 'uom' => 'Piece', 'stock_qty' => '6300', 'shade' => ''),
            336 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => '23251', 'mr_order_no' => 'All', 'mr_po_no' => 'All', 'item_name' => 'HANGER SIZER', 'clr_name' => '', 'size' => '34', 'art_name' => '', 'uom' => 'Piece', 'stock_qty' => '24900', 'shade' => ''),
            337 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => '23251', 'mr_order_no' => 'All', 'mr_po_no' => 'All', 'item_name' => 'HANGER SIZER', 'clr_name' => '', 'size' => '35', 'art_name' => '', 'uom' => 'Piece', 'stock_qty' => '750', 'shade' => ''),
            338 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => '23251', 'mr_order_no' => 'All', 'mr_po_no' => 'All', 'item_name' => 'HANGER SIZER', 'clr_name' => '', 'size' => '36', 'art_name' => '', 'uom' => 'Piece', 'stock_qty' => '32000', 'shade' => ''),
            339 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => '23251', 'mr_order_no' => 'All', 'mr_po_no' => 'All', 'item_name' => 'HANGER SIZER', 'clr_name' => '', 'size' => '38', 'art_name' => '', 'uom' => 'Piece', 'stock_qty' => '15000', 'shade' => ''),
            340 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => '23251', 'mr_order_no' => 'All', 'mr_po_no' => 'All', 'item_name' => 'HANGER SIZER', 'clr_name' => '', 'size' => '40', 'art_name' => '', 'uom' => 'Piece', 'stock_qty' => '6000', 'shade' => ''),
            341 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => '23251', 'mr_order_no' => 'All', 'mr_po_no' => 'All', 'item_name' => 'HANGER SIZER', 'clr_name' => '', 'size' => '42', 'art_name' => '', 'uom' => 'Piece', 'stock_qty' => '7200', 'shade' => ''),
            342 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => '23251', 'mr_order_no' => 'All', 'mr_po_no' => 'All', 'item_name' => 'HANGER SIZER', 'clr_name' => '', 'size' => '44', 'art_name' => '', 'uom' => 'Piece', 'stock_qty' => '10000', 'shade' => ''),
            343 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => '85226', 'mr_order_no' => 'All', 'mr_po_no' => 'All', 'item_name' => 'TAB LABEL', 'clr_name' => '', 'size' => '', 'art_name' => 'S92091', 'uom' => 'Piece', 'stock_qty' => '409940', 'shade' => ''),
            344 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => '23251', 'mr_order_no' => 'All', 'mr_po_no' => 'All', 'item_name' => 'TAB LABEL', 'clr_name' => '', 'size' => '', 'art_name' => 'S53488', 'uom' => 'Piece', 'stock_qty' => '259132', 'shade' => ''),
            345 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => '04511', 'mr_order_no' => 'All', 'mr_po_no' => 'All', 'item_name' => 'TAB LABEL', 'clr_name' => '', 'size' => '', 'art_name' => 'S56423', 'uom' => 'Piece', 'stock_qty' => '544810', 'shade' => ''),
            346 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => 'A5753', 'mr_order_no' => 'All', 'mr_po_no' => 'All', 'item_name' => 'TAB LABEL', 'clr_name' => '', 'size' => '', 'art_name' => 'S75550', 'uom' => 'Piece', 'stock_qty' => '32340', 'shade' => ''),
            347 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => '17202', 'mr_order_no' => 'All', 'mr_po_no' => 'All', 'item_name' => 'TAB LABEL', 'clr_name' => '', 'size' => '', 'art_name' => 'S92092', 'uom' => 'Piece', 'stock_qty' => '112720', 'shade' => ''),
            348 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => 'A5752', 'mr_order_no' => 'All', 'mr_po_no' => 'All', 'item_name' => 'TAB LABEL', 'clr_name' => '', 'size' => '', 'art_name' => 'S79133', 'uom' => 'Piece', 'stock_qty' => '11240', 'shade' => ''),
            349 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => 'A8815/8280', 'mr_order_no' => 'All', 'mr_po_no' => 'All', 'item_name' => 'TAB LABEL', 'clr_name' => '', 'size' => '', 'art_name' => 'S90210', 'uom' => 'Piece', 'stock_qty' => '31600', 'shade' => ''),
            350 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => 'A2316', 'mr_order_no' => 'All', 'mr_po_no' => 'All', 'item_name' => 'TAB LABEL', 'clr_name' => '', 'size' => '', 'art_name' => 'S117212', 'uom' => 'Piece', 'stock_qty' => '60560', 'shade' => ''),
            351 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => '75755', 'mr_order_no' => 'All', 'mr_po_no' => 'All', 'item_name' => 'TAB LABEL', 'clr_name' => '', 'size' => '', 'art_name' => 'S78030', 'uom' => 'Piece', 'stock_qty' => '12460', 'shade' => ''),
            352 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => 'A2316', 'mr_order_no' => 'All', 'mr_po_no' => 'All', 'item_name' => 'TAB LABEL', 'clr_name' => '', 'size' => '', 'art_name' => 'S126303', 'uom' => 'Piece', 'stock_qty' => '1560', 'shade' => ''),
            353 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => '23251', 'mr_order_no' => 'All', 'mr_po_no' => 'All', 'item_name' => 'MAIN LABEL', 'clr_name' => '', 'size' => '', 'art_name' => 'S69235', 'uom' => 'Piece', 'stock_qty' => '84945', 'shade' => ''),
            354 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => 'A5753', 'mr_order_no' => 'All', 'mr_po_no' => 'All', 'item_name' => 'MAIN LABEL', 'clr_name' => '', 'size' => '', 'art_name' => 'S94435', 'uom' => 'Piece', 'stock_qty' => '65425', 'shade' => ''),
            355 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => '39441', 'mr_order_no' => 'All', 'mr_po_no' => 'All', 'item_name' => 'MAIN LABEL', 'clr_name' => '', 'size' => '', 'art_name' => 'S97527', 'uom' => 'Piece', 'stock_qty' => '52746', 'shade' => ''),
            356 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => '17202', 'mr_order_no' => 'All', 'mr_po_no' => 'All', 'item_name' => 'MAIN LABEL', 'clr_name' => '', 'size' => '', 'art_name' => 'S94434', 'uom' => 'Piece', 'stock_qty' => '140718', 'shade' => ''),
            357 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => '85227', 'mr_order_no' => 'All', 'mr_po_no' => 'All', 'item_name' => 'MAIN LABEL', 'clr_name' => '', 'size' => '', 'art_name' => 'S94424', 'uom' => 'Piece', 'stock_qty' => '15560', 'shade' => ''),
            358 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => '04511', 'mr_order_no' => 'All', 'mr_po_no' => 'All', 'item_name' => 'MAIN LABEL', 'clr_name' => '', 'size' => '', 'art_name' => 'S82978', 'uom' => 'Piece', 'stock_qty' => '26560', 'shade' => ''),
            359 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => '85226', 'mr_order_no' => 'All', 'mr_po_no' => 'All', 'item_name' => 'MAIN LABEL', 'clr_name' => '', 'size' => '', 'art_name' => 'S94423', 'uom' => 'Piece', 'stock_qty' => '33270', 'shade' => ''),
            360 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => '85229', 'mr_order_no' => 'All', 'mr_po_no' => 'All', 'item_name' => 'MAIN LABEL', 'clr_name' => '', 'size' => '', 'art_name' => 'S106055', 'uom' => 'Piece', 'stock_qty' => '21150', 'shade' => ''),
            361 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => 'A0970/A0968', 'mr_order_no' => 'All', 'mr_po_no' => 'All', 'item_name' => 'MAIN LABEL', 'clr_name' => '', 'size' => '', 'art_name' => 'S66661', 'uom' => 'Piece', 'stock_qty' => '8000', 'shade' => ''),
            362 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => '24878', 'mr_order_no' => 'All', 'mr_po_no' => 'All', 'item_name' => 'MAIN LABEL', 'clr_name' => '', 'size' => '', 'art_name' => 'S78530', 'uom' => 'Piece', 'stock_qty' => '23900', 'shade' => ''),
            363 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => '85226', 'mr_order_no' => 'All', 'mr_po_no' => 'All', 'item_name' => 'MAIN LABEL', 'clr_name' => '', 'size' => '', 'art_name' => 'S94423 LSC', 'uom' => 'Piece', 'stock_qty' => '8930', 'shade' => ''),
            364 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => 'A5753', 'mr_order_no' => 'All', 'mr_po_no' => 'All', 'item_name' => 'MAIN LABEL', 'clr_name' => '', 'size' => '', 'art_name' => 'S94435 LSC', 'uom' => 'Piece', 'stock_qty' => '6400', 'shade' => ''),
            365 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => '17202', 'mr_order_no' => 'All', 'mr_po_no' => 'All', 'item_name' => 'MAIN LABEL', 'clr_name' => '', 'size' => '', 'art_name' => 'S94434 LSC', 'uom' => 'Piece', 'stock_qty' => '19500', 'shade' => ''),
            366 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => '04511', 'mr_order_no' => 'All', 'mr_po_no' => 'All', 'item_name' => 'MAIN LABEL', 'clr_name' => '', 'size' => '', 'art_name' => 'S82978 LSC', 'uom' => 'Piece', 'stock_qty' => '3300', 'shade' => ''),
            367 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => 'A2263', 'mr_order_no' => 'All', 'mr_po_no' => 'All', 'item_name' => 'MAIN LABEL', 'clr_name' => '', 'size' => '', 'art_name' => 'S112802', 'uom' => 'Piece', 'stock_qty' => '61105', 'shade' => ''),
            368 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => '85229', 'mr_order_no' => 'All', 'mr_po_no' => 'All', 'item_name' => 'MAIN LABEL', 'clr_name' => '', 'size' => '', 'art_name' => 'S118581', 'uom' => 'Piece', 'stock_qty' => '3100', 'shade' => ''),
            369 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => '85229', 'mr_order_no' => 'All', 'mr_po_no' => 'All', 'item_name' => 'MAIN LABEL', 'clr_name' => '', 'size' => '', 'art_name' => 'S118581 LSC', 'uom' => 'Piece', 'stock_qty' => '4000', 'shade' => ''),
            370 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => '39441', 'mr_order_no' => 'All', 'mr_po_no' => 'All', 'item_name' => 'MAIN LABEL', 'clr_name' => '', 'size' => '', 'art_name' => 'S97527 LSC', 'uom' => 'Piece', 'stock_qty' => '6380', 'shade' => ''),
            371 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => '85229', 'mr_order_no' => 'All', 'mr_po_no' => 'All', 'item_name' => 'MAIN LABEL', 'clr_name' => '', 'size' => '', 'art_name' => 'S106055 LSC', 'uom' => 'Piece', 'stock_qty' => '6470', 'shade' => ''),
            372 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => 'A7368', 'mr_order_no' => 'All', 'mr_po_no' => 'All', 'item_name' => 'MAIN LABEL', 'clr_name' => '', 'size' => '', 'art_name' => 'S126743', 'uom' => 'Piece', 'stock_qty' => '14950', 'shade' => ''),
            373 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => 'A7364', 'mr_order_no' => 'All', 'mr_po_no' => 'All', 'item_name' => 'MAIN LABEL', 'clr_name' => '', 'size' => '', 'art_name' => 'S124316', 'uom' => 'Piece', 'stock_qty' => '2400', 'shade' => ''),
            374 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => 'A7364', 'mr_order_no' => 'All', 'mr_po_no' => 'All', 'item_name' => 'MAIN LABEL', 'clr_name' => '', 'size' => '', 'art_name' => 'S124316 LSC', 'uom' => 'Piece', 'stock_qty' => '9608', 'shade' => ''),
            375 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => 'A7365', 'mr_order_no' => 'All', 'mr_po_no' => 'All', 'item_name' => 'MAIN LABEL', 'clr_name' => '', 'size' => '', 'art_name' => 'S125038', 'uom' => 'Piece', 'stock_qty' => '2500', 'shade' => ''),
            376 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => 'A4761', 'mr_order_no' => 'All', 'mr_po_no' => 'All', 'item_name' => 'MAIN LABEL', 'clr_name' => '', 'size' => '', 'art_name' => 'S120099', 'uom' => 'Piece', 'stock_qty' => '16000', 'shade' => ''),
            377 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => 'A4761', 'mr_order_no' => 'All', 'mr_po_no' => 'All', 'item_name' => 'MAIN LABEL', 'clr_name' => '', 'size' => '', 'art_name' => 'S120099 LSC', 'uom' => 'Piece', 'stock_qty' => '900', 'shade' => ''),
            378 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => '85227', 'mr_order_no' => 'All', 'mr_po_no' => 'All', 'item_name' => 'MAIN LABEL', 'clr_name' => '', 'size' => '', 'art_name' => 'S94424 LSC', 'uom' => 'Piece', 'stock_qty' => '5410', 'shade' => ''),
            379 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => 'A4764', 'mr_order_no' => 'All', 'mr_po_no' => 'All', 'item_name' => 'MAIN LABEL', 'clr_name' => '', 'size' => '', 'art_name' => 'S118580', 'uom' => 'Piece', 'stock_qty' => '27600', 'shade' => ''),
            380 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => '17202', 'mr_order_no' => 'All', 'mr_po_no' => 'All', 'item_name' => 'METAL BUTTON', 'clr_name' => '', 'size' => '27L', 'art_name' => 'S91217', 'uom' => 'Piece', 'stock_qty' => '3750', 'shade' => ''),
            381 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => '17202', 'mr_order_no' => 'All', 'mr_po_no' => 'All', 'item_name' => 'METAL BUTTON', 'clr_name' => '', 'size' => '27L', 'art_name' => 'S94446', 'uom' => 'Piece', 'stock_qty' => '2060', 'shade' => ''),
            382 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => '17202', 'mr_order_no' => 'All', 'mr_po_no' => 'All', 'item_name' => 'METAL BUTTON', 'clr_name' => '', 'size' => '27L', 'art_name' => 'S91215', 'uom' => 'Piece', 'stock_qty' => '4910', 'shade' => ''),
            383 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => '04511/\'00505', 'mr_order_no' => 'All', 'mr_po_no' => 'All', 'item_name' => 'METAL BUTTON', 'clr_name' => '', 'size' => '27L', 'art_name' => 'S57205', 'uom' => 'Piece', 'stock_qty' => '170424', 'shade' => ''),
            384 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => '18181', 'mr_order_no' => 'All', 'mr_po_no' => 'All', 'item_name' => 'METAL BUTTON', 'clr_name' => '', 'size' => '27L', 'art_name' => 'S57203', 'uom' => 'Piece', 'stock_qty' => '99745', 'shade' => ''),
            385 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => '29507/04511', 'mr_order_no' => 'All', 'mr_po_no' => 'All', 'item_name' => 'METAL BUTTON', 'clr_name' => '', 'size' => '27L', 'art_name' => 'S57204', 'uom' => 'Piece', 'stock_qty' => '72068', 'shade' => ''),
            386 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => '58828', 'mr_order_no' => 'All', 'mr_po_no' => 'All', 'item_name' => 'METAL BUTTON', 'clr_name' => '', 'size' => '27L', 'art_name' => 'S67516', 'uom' => 'Piece', 'stock_qty' => '34400', 'shade' => ''),
            387 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => 'A2316', 'mr_order_no' => 'All', 'mr_po_no' => 'All', 'item_name' => 'METAL BUTTON', 'clr_name' => '', 'size' => '27L', 'art_name' => 'S57187', 'uom' => 'Piece', 'stock_qty' => '1300', 'shade' => ''),
            388 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => '04511', 'mr_order_no' => 'All', 'mr_po_no' => 'All', 'item_name' => 'METAL BUTTON', 'clr_name' => '', 'size' => '27L', 'art_name' => 'S57191', 'uom' => 'Piece', 'stock_qty' => '22850', 'shade' => ''),
            389 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => '56790/91', 'mr_order_no' => 'All', 'mr_po_no' => 'All', 'item_name' => 'METAL BUTTON', 'clr_name' => '', 'size' => '27L', 'art_name' => 'S108430', 'uom' => 'Piece', 'stock_qty' => '26690', 'shade' => ''),
            390 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => 'A5753', 'mr_order_no' => 'All', 'mr_po_no' => 'All', 'item_name' => 'METAL BUTTON', 'clr_name' => '', 'size' => '27L', 'art_name' => 'S97650', 'uom' => 'Piece', 'stock_qty' => '700', 'shade' => ''),
            391 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => 'A4661', 'mr_order_no' => 'All', 'mr_po_no' => 'All', 'item_name' => 'METAL BUTTON', 'clr_name' => '', 'size' => '27L', 'art_name' => 'S103295', 'uom' => 'Piece', 'stock_qty' => '2450', 'shade' => ''),
            392 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => '17202', 'mr_order_no' => 'All', 'mr_po_no' => 'All', 'item_name' => 'METAL BUTTON', 'clr_name' => '', 'size' => '27L', 'art_name' => 'S94544', 'uom' => 'Piece', 'stock_qty' => '914', 'shade' => ''),
            393 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => 'A5753', 'mr_order_no' => 'All', 'mr_po_no' => 'All', 'item_name' => 'METAL BUTTON', 'clr_name' => '', 'size' => '27L', 'art_name' => 'S120207', 'uom' => 'Piece', 'stock_qty' => '2770', 'shade' => ''),
            394 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => '17196', 'mr_order_no' => 'All', 'mr_po_no' => 'All', 'item_name' => 'METAL BUTTON', 'clr_name' => '', 'size' => '27L', 'art_name' => 'S121351', 'uom' => 'Piece', 'stock_qty' => '1250', 'shade' => ''),
            395 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => 'A5753', 'mr_order_no' => 'All', 'mr_po_no' => 'All', 'item_name' => 'METAL BUTTON', 'clr_name' => '', 'size' => '27L', 'art_name' => 'S120208', 'uom' => 'Piece', 'stock_qty' => '6640', 'shade' => ''),
            396 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => '56790/91', 'mr_order_no' => 'All', 'mr_po_no' => 'All', 'item_name' => 'METAL BUTTON', 'clr_name' => '', 'size' => '27L', 'art_name' => 'S107889', 'uom' => 'Piece', 'stock_qty' => '3000', 'shade' => ''),
            397 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => 'A5753', 'mr_order_no' => 'All', 'mr_po_no' => 'All', 'item_name' => 'METAL BUTTON', 'clr_name' => '', 'size' => '27L', 'art_name' => 'S91216', 'uom' => 'Piece', 'stock_qty' => '10690', 'shade' => ''),
            398 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => '24878', 'mr_order_no' => 'All', 'mr_po_no' => 'All', 'item_name' => 'METAL BUTTON', 'clr_name' => '', 'size' => '24L', 'art_name' => 'S92636', 'uom' => 'Piece', 'stock_qty' => '43010', 'shade' => ''),
            399 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => '00505', 'mr_order_no' => 'All', 'mr_po_no' => 'All', 'item_name' => 'METAL BUTTON', 'clr_name' => '', 'size' => '27L', 'art_name' => 'S57207', 'uom' => 'Piece', 'stock_qty' => '2149', 'shade' => ''),
            400 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => '17196', 'mr_order_no' => 'All', 'mr_po_no' => 'All', 'item_name' => 'METAL BUTTON', 'clr_name' => '', 'size' => '27L', 'art_name' => 'S124841', 'uom' => 'Piece', 'stock_qty' => '3530', 'shade' => ''),
            401 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => '17196/17202', 'mr_order_no' => 'All', 'mr_po_no' => 'All', 'item_name' => 'METAL BUTTON', 'clr_name' => '', 'size' => '27L', 'art_name' => 'S123884', 'uom' => 'Piece', 'stock_qty' => '10540', 'shade' => ''),
            402 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => '17202', 'mr_order_no' => 'All', 'mr_po_no' => 'All', 'item_name' => 'METAL BUTTON', 'clr_name' => '', 'size' => '27L', 'art_name' => 'S123885', 'uom' => 'Piece', 'stock_qty' => '12060', 'shade' => ''),
            403 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => '17202', 'mr_order_no' => 'All', 'mr_po_no' => 'All', 'item_name' => 'METAL BUTTON', 'clr_name' => '', 'size' => '27L', 'art_name' => 'S123879', 'uom' => 'Piece', 'stock_qty' => '1730', 'shade' => ''),
            404 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => 'A7125', 'mr_order_no' => 'All', 'mr_po_no' => 'All', 'item_name' => 'METAL BUTTON', 'clr_name' => '', 'size' => '27L', 'art_name' => 'S57193', 'uom' => 'Piece', 'stock_qty' => '1000', 'shade' => ''),
            405 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => 'A4661', 'mr_order_no' => 'All', 'mr_po_no' => 'All', 'item_name' => 'METAL BUTTON', 'clr_name' => '', 'size' => '27L', 'art_name' => 'S123886', 'uom' => 'Piece', 'stock_qty' => '1970', 'shade' => ''),
            406 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => 'A4661', 'mr_order_no' => 'All', 'mr_po_no' => 'All', 'item_name' => 'METAL BUTTON', 'clr_name' => '', 'size' => '27L', 'art_name' => 'S121357', 'uom' => 'Piece', 'stock_qty' => '850', 'shade' => ''),
            407 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => '17196', 'mr_order_no' => 'All', 'mr_po_no' => 'All', 'item_name' => 'METAL BUTTON', 'clr_name' => '', 'size' => '27L', 'art_name' => 'S123864', 'uom' => 'Piece', 'stock_qty' => '13910', 'shade' => ''),
            408 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => 'A8918/19', 'mr_order_no' => 'All', 'mr_po_no' => 'All', 'item_name' => 'METAL BUTTON', 'clr_name' => '', 'size' => '27L', 'art_name' => 'M2868', 'uom' => 'Piece', 'stock_qty' => '2700', 'shade' => ''),
            409 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => 'A4661/17202', 'mr_order_no' => 'All', 'mr_po_no' => 'All', 'item_name' => 'METAL BUTTON', 'clr_name' => '', 'size' => '27L', 'art_name' => 'S123877', 'uom' => 'Piece', 'stock_qty' => '1100', 'shade' => ''),
            410 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => '04511', 'mr_order_no' => 'All', 'mr_po_no' => 'All', 'item_name' => 'METAL BUTTON', 'clr_name' => '', 'size' => '27L', 'art_name' => 'S57189', 'uom' => 'Piece', 'stock_qty' => '2205', 'shade' => ''),
            411 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => '17202', 'mr_order_no' => 'All', 'mr_po_no' => 'All', 'item_name' => 'METAL BUTTON', 'clr_name' => '', 'size' => '27L', 'art_name' => 'S121356', 'uom' => 'Piece', 'stock_qty' => '1300', 'shade' => ''),
            412 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => '17202', 'mr_order_no' => 'All', 'mr_po_no' => 'All', 'item_name' => 'METAL BUTTON', 'clr_name' => '', 'size' => '27L', 'art_name' => 'S124691', 'uom' => 'Piece', 'stock_qty' => '1300', 'shade' => ''),
            413 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => '24878', 'mr_order_no' => 'All', 'mr_po_no' => 'All', 'item_name' => 'PLASTIC WASHER', 'clr_name' => '', 'size' => '', 'art_name' => 'S49', 'uom' => 'Piece', 'stock_qty' => '511000', 'shade' => ''),
            414 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => '23251', 'mr_order_no' => 'All', 'mr_po_no' => 'All', 'item_name' => 'PLASTIC  BUTTON', 'clr_name' => '', 'size' => '27L', 'art_name' => 'S66248', 'uom' => 'Gross', 'stock_qty' => '359', 'shade' => ''),
            415 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => '85226/23251', 'mr_order_no' => 'All', 'mr_po_no' => 'All', 'item_name' => 'PLASTIC  BUTTON', 'clr_name' => '', 'size' => '27L', 'art_name' => 'S94513', 'uom' => 'Gross', 'stock_qty' => '467', 'shade' => ''),
            416 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => '39441', 'mr_order_no' => 'All', 'mr_po_no' => 'All', 'item_name' => 'PLASTIC  BUTTON', 'clr_name' => '', 'size' => '27L', 'art_name' => 'S94509', 'uom' => 'Gross', 'stock_qty' => '93', 'shade' => ''),
            417 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => '39441', 'mr_order_no' => 'All', 'mr_po_no' => 'All', 'item_name' => 'PLASTIC  BUTTON', 'clr_name' => '', 'size' => '27L', 'art_name' => 'S97630', 'uom' => 'Gross', 'stock_qty' => '60', 'shade' => ''),
            418 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => '39447/85226', 'mr_order_no' => 'All', 'mr_po_no' => 'All', 'item_name' => 'PLASTIC  BUTTON', 'clr_name' => '', 'size' => '27L', 'art_name' => 'S94514', 'uom' => 'Gross', 'stock_qty' => '219', 'shade' => ''),
            419 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => '24878/85229', 'mr_order_no' => 'All', 'mr_po_no' => 'All', 'item_name' => 'PLASTIC  BUTTON', 'clr_name' => '', 'size' => '27L', 'art_name' => 'S94508', 'uom' => 'Gross', 'stock_qty' => '633', 'shade' => ''),
            420 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => 'A4761/A2263', 'mr_order_no' => 'All', 'mr_po_no' => 'All', 'item_name' => 'PLASTIC  BUTTON', 'clr_name' => '', 'size' => '27L', 'art_name' => 'S94568', 'uom' => 'Gross', 'stock_qty' => '364', 'shade' => ''),
            421 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => 'A4761/A4661', 'mr_order_no' => 'All', 'mr_po_no' => 'All', 'item_name' => 'PLASTIC  BUTTON', 'clr_name' => '', 'size' => '27l', 'art_name' => 'S118024', 'uom' => 'Gross', 'stock_qty' => '49', 'shade' => ''),
            422 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => 'A4761/A7364', 'mr_order_no' => 'All', 'mr_po_no' => 'All', 'item_name' => 'PLASTIC  BUTTON', 'clr_name' => '', 'size' => '27L', 'art_name' => 'S103312', 'uom' => 'Gross', 'stock_qty' => '451', 'shade' => ''),
            423 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => '85229/23251', 'mr_order_no' => 'All', 'mr_po_no' => 'All', 'item_name' => 'PLASTIC  BUTTON', 'clr_name' => '', 'size' => '27L', 'art_name' => 'S94515', 'uom' => 'Gross', 'stock_qty' => '179', 'shade' => ''),
            424 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => '23251', 'mr_order_no' => 'All', 'mr_po_no' => 'All', 'item_name' => 'PLASTIC  BUTTON', 'clr_name' => '', 'size' => '24L', 'art_name' => 'S78483', 'uom' => 'Gross', 'stock_qty' => '203', 'shade' => ''),
            425 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => 'A4661/A4764', 'mr_order_no' => 'All', 'mr_po_no' => 'All', 'item_name' => 'PLASTIC  BUTTON', 'clr_name' => '', 'size' => '24L', 'art_name' => 'S103329', 'uom' => 'Gross', 'stock_qty' => '269', 'shade' => ''),
            426 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => 'A5753/39441', 'mr_order_no' => 'All', 'mr_po_no' => 'All', 'item_name' => 'PLASTIC  BUTTON', 'clr_name' => '', 'size' => '24L', 'art_name' => 'S97610', 'uom' => 'Gross', 'stock_qty' => '105', 'shade' => ''),
            427 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => '24878', 'mr_order_no' => 'All', 'mr_po_no' => 'All', 'item_name' => 'PLASTIC  BUTTON', 'clr_name' => '', 'size' => '24L', 'art_name' => 'S65809', 'uom' => 'Gross', 'stock_qty' => '120', 'shade' => ''),
            428 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => 'A5753/39441', 'mr_order_no' => 'All', 'mr_po_no' => 'All', 'item_name' => 'PLASTIC  BUTTON', 'clr_name' => '', 'size' => '24L', 'art_name' => 'S91904', 'uom' => 'Gross', 'stock_qty' => '218', 'shade' => ''),
            429 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => 'A5753', 'mr_order_no' => 'All', 'mr_po_no' => 'All', 'item_name' => 'PLASTIC  BUTTON', 'clr_name' => '', 'size' => '24L', 'art_name' => 'S120121', 'uom' => 'Gross', 'stock_qty' => '366', 'shade' => ''),
            430 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => 'A5753/39441', 'mr_order_no' => 'All', 'mr_po_no' => 'All', 'item_name' => 'PLASTIC  BUTTON', 'clr_name' => '', 'size' => '24L', 'art_name' => 'S91909', 'uom' => 'Gross', 'stock_qty' => '244', 'shade' => ''),
            431 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => '39441', 'mr_order_no' => 'All', 'mr_po_no' => 'All', 'item_name' => 'PLASTIC  BUTTON', 'clr_name' => '', 'size' => '24L', 'art_name' => 'S91903', 'uom' => 'Gross', 'stock_qty' => '788', 'shade' => ''),
            432 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => '85226/A5753', 'mr_order_no' => 'All', 'mr_po_no' => 'All', 'item_name' => 'PLASTIC  BUTTON', 'clr_name' => '', 'size' => '24L', 'art_name' => 'S91908', 'uom' => 'Gross', 'stock_qty' => '461', 'shade' => ''),
            433 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => 'A5753', 'mr_order_no' => 'All', 'mr_po_no' => 'All', 'item_name' => 'PLASTIC  BUTTON', 'clr_name' => '', 'size' => '24L', 'art_name' => 'S120120', 'uom' => 'Gross', 'stock_qty' => '167', 'shade' => ''),
            434 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => '85226/85229', 'mr_order_no' => 'All', 'mr_po_no' => 'All', 'item_name' => 'PLASTIC  BUTTON', 'clr_name' => '', 'size' => '24L', 'art_name' => 'S91901', 'uom' => 'Gross', 'stock_qty' => '254', 'shade' => ''),
            435 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => '23251', 'mr_order_no' => 'All', 'mr_po_no' => 'All', 'item_name' => 'PLASTIC  BUTTON', 'clr_name' => '', 'size' => '24L', 'art_name' => 'S66243', 'uom' => 'Gross', 'stock_qty' => '737', 'shade' => ''),
            436 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => '35412', 'mr_order_no' => 'All', 'mr_po_no' => 'All', 'item_name' => 'PLASTIC  BUTTON', 'clr_name' => '', 'size' => '24L', 'art_name' => 'M2236', 'uom' => 'Gross', 'stock_qty' => '35', 'shade' => ''),
            437 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => '35412', 'mr_order_no' => 'All', 'mr_po_no' => 'All', 'item_name' => 'PLASTIC  BUTTON', 'clr_name' => '', 'size' => '27L', 'art_name' => 'M2236', 'uom' => 'Gross', 'stock_qty' => '85', 'shade' => ''),
            438 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => '35412/A1625', 'mr_order_no' => 'All', 'mr_po_no' => 'All', 'item_name' => 'PLASTIC  BUTTON', 'clr_name' => '', 'size' => '27L', 'art_name' => 'M2712', 'uom' => 'Gross', 'stock_qty' => '990', 'shade' => ''),
            439 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => '35412/A1625', 'mr_order_no' => 'All', 'mr_po_no' => 'All', 'item_name' => 'PLASTIC  BUTTON', 'clr_name' => '', 'size' => '24L', 'art_name' => 'M2712', 'uom' => 'Gross', 'stock_qty' => '1880', 'shade' => ''),
            440 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => '17202', 'mr_order_no' => 'All', 'mr_po_no' => 'All', 'item_name' => 'PLASTIC  BUTTON', 'clr_name' => '', 'size' => '24L', 'art_name' => 'S94445', 'uom' => 'Gross', 'stock_qty' => '115', 'shade' => ''),
            441 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => '23251', 'mr_order_no' => 'All', 'mr_po_no' => 'All', 'item_name' => 'PLASTIC  BUTTON', 'clr_name' => '', 'size' => '24L', 'art_name' => 'S45870', 'uom' => 'Gross', 'stock_qty' => '304', 'shade' => ''),
            442 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => '23251', 'mr_order_no' => 'All', 'mr_po_no' => 'All', 'item_name' => 'PLASTIC  BUTTON', 'clr_name' => '', 'size' => '27L', 'art_name' => 'S45876', 'uom' => 'Gross', 'stock_qty' => '207', 'shade' => ''),
            443 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => 'A2263', 'mr_order_no' => 'All', 'mr_po_no' => 'All', 'item_name' => 'PLASTIC  BUTTON', 'clr_name' => '', 'size' => '24L', 'art_name' => 'S110885', 'uom' => 'Gross', 'stock_qty' => '36', 'shade' => ''),
            444 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => 'A2263', 'mr_order_no' => 'All', 'mr_po_no' => 'All', 'item_name' => 'PLASTIC  BUTTON', 'clr_name' => '', 'size' => '27L', 'art_name' => 'S110946', 'uom' => 'Gross', 'stock_qty' => '36', 'shade' => ''),
            445 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => '85226/A4661', 'mr_order_no' => 'All', 'mr_po_no' => 'All', 'item_name' => 'PLASTIC  BUTTON', 'clr_name' => '', 'size' => '24L', 'art_name' => 'S118022', 'uom' => 'Gross', 'stock_qty' => '106', 'shade' => ''),
            446 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => 'A2263', 'mr_order_no' => 'All', 'mr_po_no' => 'All', 'item_name' => 'PLASTIC  BUTTON', 'clr_name' => '', 'size' => '27L', 'art_name' => 'S110939', 'uom' => 'Gross', 'stock_qty' => '10', 'shade' => ''),
            447 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => '17202/A4764', 'mr_order_no' => 'All', 'mr_po_no' => 'All', 'item_name' => 'PLASTIC  BUTTON', 'clr_name' => '', 'size' => '24L', 'art_name' => 'S121411', 'uom' => 'Gross', 'stock_qty' => '12', 'shade' => ''),
            448 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => 'A4764', 'mr_order_no' => 'All', 'mr_po_no' => 'All', 'item_name' => 'PLASTIC  BUTTON', 'clr_name' => '', 'size' => '24L', 'art_name' => 'S121452', 'uom' => 'Gross', 'stock_qty' => '12', 'shade' => ''),
            449 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => '17202/85229', 'mr_order_no' => 'All', 'mr_po_no' => 'All', 'item_name' => 'PLASTIC  BUTTON', 'clr_name' => '', 'size' => '24L', 'art_name' => 'S94625', 'uom' => 'Gross', 'stock_qty' => '164', 'shade' => ''),
            450 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => '23251', 'mr_order_no' => 'All', 'mr_po_no' => 'All', 'item_name' => 'PLASTIC  BUTTON', 'clr_name' => '', 'size' => '24L', 'art_name' => 'S45868', 'uom' => 'Gross', 'stock_qty' => '602', 'shade' => ''),
            451 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => '23251', 'mr_order_no' => 'All', 'mr_po_no' => 'All', 'item_name' => 'PLASTIC  BUTTON', 'clr_name' => '', 'size' => '27L', 'art_name' => 'S45874', 'uom' => 'Gross', 'stock_qty' => '294', 'shade' => ''),
            452 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => 'A7364/12462', 'mr_order_no' => 'All', 'mr_po_no' => 'All', 'item_name' => 'PLASTIC  BUTTON', 'clr_name' => '', 'size' => '27L', 'art_name' => 'S121470', 'uom' => 'Gross', 'stock_qty' => '103', 'shade' => ''),
            453 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => 'A2263', 'mr_order_no' => 'All', 'mr_po_no' => 'All', 'item_name' => 'PLASTIC  BUTTON', 'clr_name' => '', 'size' => '24L', 'art_name' => 'S110877', 'uom' => 'Gross', 'stock_qty' => '10', 'shade' => ''),
            454 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => 'A4764', 'mr_order_no' => 'All', 'mr_po_no' => 'All', 'item_name' => 'PLASTIC  BUTTON', 'clr_name' => '', 'size' => '27L', 'art_name' => 'S91561', 'uom' => 'Gross', 'stock_qty' => '22', 'shade' => ''),
            455 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => 'A1625', 'mr_order_no' => 'All', 'mr_po_no' => 'All', 'item_name' => 'PLASTIC  BUTTON', 'clr_name' => '', 'size' => '24L', 'art_name' => 'M2712-WOOD', 'uom' => 'Gross', 'stock_qty' => '178', 'shade' => ''),
            456 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => 'A1625', 'mr_order_no' => 'All', 'mr_po_no' => 'All', 'item_name' => 'PLASTIC  BUTTON', 'clr_name' => '', 'size' => '27L', 'art_name' => 'M2712-WOOD', 'uom' => 'Gross', 'stock_qty' => '40', 'shade' => ''),
            457 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => '85227/85229', 'mr_order_no' => 'All', 'mr_po_no' => 'All', 'item_name' => 'PLASTIC  BUTTON', 'clr_name' => '', 'size' => '24L', 'art_name' => 'S121408', 'uom' => 'Gross', 'stock_qty' => '31', 'shade' => ''),
            458 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => '85229/85227', 'mr_order_no' => 'All', 'mr_po_no' => 'All', 'item_name' => 'PLASTIC  BUTTON', 'clr_name' => '', 'size' => '27L', 'art_name' => 'S121449', 'uom' => 'Gross', 'stock_qty' => '31', 'shade' => ''),
            459 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => 'A4764', 'mr_order_no' => 'All', 'mr_po_no' => 'All', 'item_name' => 'PLASTIC  BUTTON', 'clr_name' => '', 'size' => '24L', 'art_name' => 'S121409', 'uom' => 'Gross', 'stock_qty' => '27', 'shade' => ''),
            460 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => 'A4764', 'mr_order_no' => 'All', 'mr_po_no' => 'All', 'item_name' => 'PLASTIC  BUTTON', 'clr_name' => '', 'size' => '27L', 'art_name' => 'S121450', 'uom' => 'Gross', 'stock_qty' => '26', 'shade' => ''),
            461 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => '85226', 'mr_order_no' => 'All', 'mr_po_no' => 'All', 'item_name' => 'PLASTIC  BUTTON', 'clr_name' => '', 'size' => '24L', 'art_name' => 'S94673', 'uom' => 'Gross', 'stock_qty' => '222', 'shade' => ''),
            462 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => '85226', 'mr_order_no' => 'All', 'mr_po_no' => 'All', 'item_name' => 'PLASTIC  BUTTON', 'clr_name' => '', 'size' => '27L', 'art_name' => 'S94674', 'uom' => 'Gross', 'stock_qty' => '222', 'shade' => ''),
            463 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => '23251', 'mr_order_no' => 'All', 'mr_po_no' => 'All', 'item_name' => 'PLASTIC  BUTTON', 'clr_name' => '', 'size' => '24L', 'art_name' => 'S65805', 'uom' => 'Gross', 'stock_qty' => '789', 'shade' => ''),
            464 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => '23251', 'mr_order_no' => 'All', 'mr_po_no' => 'All', 'item_name' => 'PLASTIC  BUTTON', 'clr_name' => '', 'size' => '27L', 'art_name' => 'S65540', 'uom' => 'Gross', 'stock_qty' => '398', 'shade' => ''),
            465 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => '35412', 'mr_order_no' => 'All', 'mr_po_no' => 'All', 'item_name' => 'PLASTIC  BUTTON', 'clr_name' => '', 'size' => '24L', 'art_name' => 'SM2139', 'uom' => 'Gross', 'stock_qty' => '190', 'shade' => ''),
            466 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => '12462', 'mr_order_no' => 'All', 'mr_po_no' => 'All', 'item_name' => 'PLASTIC  BUTTON', 'clr_name' => '', 'size' => '24L', 'art_name' => 'S121401', 'uom' => 'Gross', 'stock_qty' => '297', 'shade' => ''),
            467 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => '12462', 'mr_order_no' => 'All', 'mr_po_no' => 'All', 'item_name' => 'PLASTIC  BUTTON', 'clr_name' => '', 'size' => '27L', 'art_name' => 'S121442', 'uom' => 'Gross', 'stock_qty' => '74', 'shade' => ''),
            468 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => '85226', 'mr_order_no' => 'All', 'mr_po_no' => 'All', 'item_name' => 'PLASTIC  BUTTON', 'clr_name' => '', 'size' => '27L', 'art_name' => 'S118046', 'uom' => 'Gross', 'stock_qty' => '54', 'shade' => ''),
            469 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => '85227', 'mr_order_no' => 'All', 'mr_po_no' => 'All', 'item_name' => 'PLASTIC  BUTTON', 'clr_name' => '', 'size' => '24L', 'art_name' => 'S97606', 'uom' => 'Gross', 'stock_qty' => '13', 'shade' => ''),
            470 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => '85227', 'mr_order_no' => 'All', 'mr_po_no' => 'All', 'item_name' => 'PLASTIC  BUTTON', 'clr_name' => '', 'size' => '27L', 'art_name' => 'S97626', 'uom' => 'Gross', 'stock_qty' => '13', 'shade' => ''),
            471 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => '17202/17196', 'mr_order_no' => 'All', 'mr_po_no' => 'All', 'item_name' => 'PLASTIC  BUTTON', 'clr_name' => '', 'size' => '24L', 'art_name' => 'S123911', 'uom' => 'Gross', 'stock_qty' => '146', 'shade' => ''),
            472 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => '17202', 'mr_order_no' => 'All', 'mr_po_no' => 'All', 'item_name' => 'PLASTIC  BUTTON', 'clr_name' => '', 'size' => '24L', 'art_name' => 'S123912', 'uom' => 'Gross', 'stock_qty' => '61', 'shade' => ''),
            473 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => '17202', 'mr_order_no' => 'All', 'mr_po_no' => 'All', 'item_name' => 'PLASTIC  BUTTON', 'clr_name' => '', 'size' => '24L', 'art_name' => 'S123908', 'uom' => 'Gross', 'stock_qty' => '31', 'shade' => ''),
            474 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => '17196/23251', 'mr_order_no' => 'All', 'mr_po_no' => 'All', 'item_name' => 'PLASTIC  BUTTON', 'clr_name' => '', 'size' => '24L', 'art_name' => 'S123895', 'uom' => 'Gross', 'stock_qty' => '341', 'shade' => ''),
            475 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => '23251/A7364', 'mr_order_no' => 'All', 'mr_po_no' => 'All', 'item_name' => 'PLASTIC  BUTTON', 'clr_name' => '', 'size' => '27L', 'art_name' => 'S123922', 'uom' => 'Gross', 'stock_qty' => '109', 'shade' => ''),
            476 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => 'A4764', 'mr_order_no' => 'All', 'mr_po_no' => 'All', 'item_name' => 'PLASTIC  BUTTON', 'clr_name' => '', 'size' => '24L', 'art_name' => 'S121405', 'uom' => 'Gross', 'stock_qty' => '27', 'shade' => ''),
            477 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => 'A4764', 'mr_order_no' => 'All', 'mr_po_no' => 'All', 'item_name' => 'PLASTIC  BUTTON', 'clr_name' => '', 'size' => '27L', 'art_name' => 'S121446', 'uom' => 'Gross', 'stock_qty' => '9', 'shade' => ''),
            478 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => '12462', 'mr_order_no' => 'All', 'mr_po_no' => 'All', 'item_name' => 'PLASTIC  BUTTON', 'clr_name' => '', 'size' => '27L', 'art_name' => 'S115188', 'uom' => 'Gross', 'stock_qty' => '25', 'shade' => ''),
            479 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => '12462', 'mr_order_no' => 'All', 'mr_po_no' => 'All', 'item_name' => 'PLASTIC  BUTTON', 'clr_name' => '', 'size' => '24L', 'art_name' => 'S115221', 'uom' => 'Gross', 'stock_qty' => '99', 'shade' => ''),
            480 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => 'A5713', 'mr_order_no' => 'All', 'mr_po_no' => 'All', 'item_name' => 'PLASTIC  BUTTON', 'clr_name' => '', 'size' => '27L', 'art_name' => 'SM4703', 'uom' => 'Gross', 'stock_qty' => '24', 'shade' => ''),
            481 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => 'A5713', 'mr_order_no' => 'All', 'mr_po_no' => 'All', 'item_name' => 'PLASTIC  BUTTON', 'clr_name' => '', 'size' => '24L', 'art_name' => 'SM4703', 'uom' => 'Gross', 'stock_qty' => '130', 'shade' => ''),
            482 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => 'A5713', 'mr_order_no' => 'All', 'mr_po_no' => 'All', 'item_name' => 'PLASTIC  BUTTON', 'clr_name' => '', 'size' => '24L', 'art_name' => 'SM1708', 'uom' => 'Gross', 'stock_qty' => '160', 'shade' => ''),
            483 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => 'A5713', 'mr_order_no' => 'All', 'mr_po_no' => 'All', 'item_name' => 'PLASTIC  BUTTON', 'clr_name' => '', 'size' => '27L', 'art_name' => 'SM1708', 'uom' => 'Gross', 'stock_qty' => '30', 'shade' => ''),
            484 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => '23251', 'mr_order_no' => 'All', 'mr_po_no' => 'All', 'item_name' => 'PLASTIC  BUTTON', 'clr_name' => '', 'size' => '27L', 'art_name' => 'S123915', 'uom' => 'Gross', 'stock_qty' => '90', 'shade' => ''),
            485 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => 'A7364', 'mr_order_no' => 'All', 'mr_po_no' => 'All', 'item_name' => 'PLASTIC  BUTTON', 'clr_name' => '', 'size' => '27L', 'art_name' => 'S115173', 'uom' => 'Gross', 'stock_qty' => '46', 'shade' => ''),
            486 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => '12462', 'mr_order_no' => 'All', 'mr_po_no' => 'All', 'item_name' => 'PLASTIC  BUTTON', 'clr_name' => '', 'size' => '24L', 'art_name' => 'S118017', 'uom' => 'Gross', 'stock_qty' => '121', 'shade' => ''),
            487 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => '12462', 'mr_order_no' => 'All', 'mr_po_no' => 'All', 'item_name' => 'PLASTIC  BUTTON', 'clr_name' => '', 'size' => '27L', 'art_name' => 'S118041', 'uom' => 'Gross', 'stock_qty' => '30', 'shade' => ''),
            488 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => 'A4764', 'mr_order_no' => 'All', 'mr_po_no' => 'All', 'item_name' => 'PLASTIC  BUTTON', 'clr_name' => '', 'size' => '24L', 'art_name' => 'S123926', 'uom' => 'Gross', 'stock_qty' => '9', 'shade' => ''),
            489 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => '35412', 'mr_order_no' => 'All', 'mr_po_no' => 'All', 'item_name' => 'PLASTIC  BUTTON', 'clr_name' => '', 'size' => '24L', 'art_name' => 'SM2409', 'uom' => 'Gross', 'stock_qty' => '48', 'shade' => ''),
            490 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => '35412', 'mr_order_no' => 'All', 'mr_po_no' => 'All', 'item_name' => 'PLASTIC  BUTTON', 'clr_name' => '', 'size' => '27L', 'art_name' => 'SM2409', 'uom' => 'Gross', 'stock_qty' => '48', 'shade' => ''),
            491 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => '17196', 'mr_order_no' => 'All', 'mr_po_no' => 'All', 'item_name' => 'PLASTIC  BUTTON', 'clr_name' => '', 'size' => '24L', 'art_name' => 'S124846', 'uom' => 'Gross', 'stock_qty' => '31', 'shade' => ''),
            492 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => '23251', 'mr_order_no' => 'All', 'mr_po_no' => 'All', 'item_name' => 'PLASTIC  BUTTON', 'clr_name' => '', 'size' => '24L', 'art_name' => 'S123888', 'uom' => 'Gross', 'stock_qty' => '148', 'shade' => ''),
            493 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => '23251', 'mr_order_no' => 'All', 'mr_po_no' => 'All', 'item_name' => 'PLASTIC  BUTTON', 'clr_name' => '', 'size' => '24L', 'art_name' => 'S123889', 'uom' => 'Gross', 'stock_qty' => '97', 'shade' => ''),
            494 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => '23251', 'mr_order_no' => 'All', 'mr_po_no' => 'All', 'item_name' => 'PLASTIC  BUTTON', 'clr_name' => '', 'size' => '27L', 'art_name' => 'S123916', 'uom' => 'Gross', 'stock_qty' => '44', 'shade' => ''),
            495 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => '85226', 'mr_order_no' => 'All', 'mr_po_no' => 'All', 'item_name' => 'PLASTIC  BUTTON', 'clr_name' => '', 'size' => '24L', 'art_name' => 'S91910', 'uom' => 'Gross', 'stock_qty' => '209', 'shade' => ''),
            496 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => '85229', 'mr_order_no' => 'All', 'mr_po_no' => 'All', 'item_name' => 'PLASTIC  BUTTON', 'clr_name' => '', 'size' => '27L', 'art_name' => 'S94624', 'uom' => 'Gross', 'stock_qty' => '30', 'shade' => ''),
            497 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => 'A4764/85229', 'mr_order_no' => 'All', 'mr_po_no' => 'All', 'item_name' => 'PLASTIC  BUTTON', 'clr_name' => '', 'size' => '27L', 'art_name' => 'S104885', 'uom' => 'Gross', 'stock_qty' => '21', 'shade' => ''),
            498 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => 'A4764/85229', 'mr_order_no' => 'All', 'mr_po_no' => 'All', 'item_name' => 'PLASTIC  BUTTON', 'clr_name' => '', 'size' => '24L', 'art_name' => 'S104886', 'uom' => 'Gross', 'stock_qty' => '21', 'shade' => ''),
            499 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => '85226/85229', 'mr_order_no' => 'All', 'mr_po_no' => 'All', 'item_name' => 'PLASTIC  BUTTON', 'clr_name' => '', 'size' => '24L', 'art_name' => 'S112040', 'uom' => 'Gross', 'stock_qty' => '39', 'shade' => ''),
            500 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => '23251', 'mr_order_no' => 'All', 'mr_po_no' => 'All', 'item_name' => 'PLASTIC  BUTTON', 'clr_name' => '', 'size' => '27L', 'art_name' => 'S121471', 'uom' => 'Gross', 'stock_qty' => '68', 'shade' => ''),
            501 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => '85226/85229', 'mr_order_no' => 'All', 'mr_po_no' => 'All', 'item_name' => 'PLASTIC  BUTTON', 'clr_name' => '', 'size' => '27L', 'art_name' => 'S123914', 'uom' => 'Gross', 'stock_qty' => '39', 'shade' => ''),
            502 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => '17202', 'mr_order_no' => 'All', 'mr_po_no' => 'All', 'item_name' => 'PLASTIC  BUTTON', 'clr_name' => '', 'size' => '24L', 'art_name' => 'S124681', 'uom' => 'Gross', 'stock_qty' => '18', 'shade' => ''),
            503 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => 'A5713', 'mr_order_no' => 'All', 'mr_po_no' => 'All', 'item_name' => 'PLASTIC  BUTTON', 'clr_name' => '', 'size' => '24L', 'art_name' => 'SM6406', 'uom' => 'Gross', 'stock_qty' => '100', 'shade' => ''),
            504 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => 'A8815', 'mr_order_no' => 'All', 'mr_po_no' => 'All', 'item_name' => 'PLASTIC  BUTTON', 'clr_name' => '', 'size' => '27L', 'art_name' => '19-4008', 'uom' => 'Gross', 'stock_qty' => '17', 'shade' => ''),
            505 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => 'A8815', 'mr_order_no' => 'All', 'mr_po_no' => 'All', 'item_name' => 'PLASTIC  BUTTON', 'clr_name' => '', 'size' => '24L', 'art_name' => '19-4008', 'uom' => 'Gross', 'stock_qty' => '34', 'shade' => ''),
            506 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => 'A8280/99', 'mr_order_no' => 'All', 'mr_po_no' => 'All', 'item_name' => 'PLASTIC  BUTTON', 'clr_name' => '', 'size' => '27L', 'art_name' => '15-1305', 'uom' => 'Gross', 'stock_qty' => '63', 'shade' => ''),
            507 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => 'A8273/99', 'mr_order_no' => 'All', 'mr_po_no' => 'All', 'item_name' => 'PLASTIC  BUTTON', 'clr_name' => '', 'size' => '24L', 'art_name' => '18-0521', 'uom' => 'Gross', 'stock_qty' => '24', 'shade' => ''),
            508 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => 'A8273/99', 'mr_order_no' => 'All', 'mr_po_no' => 'All', 'item_name' => 'PLASTIC  BUTTON', 'clr_name' => '', 'size' => '27L', 'art_name' => '18-0521', 'uom' => 'Gross', 'stock_qty' => '32', 'shade' => ''),
            509 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => 'A8280/81', 'mr_order_no' => 'All', 'mr_po_no' => 'All', 'item_name' => 'PLASTIC  BUTTON', 'clr_name' => '', 'size' => '27L', 'art_name' => '19-0511', 'uom' => 'Gross', 'stock_qty' => '42', 'shade' => ''),
            510 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => 'A8281', 'mr_order_no' => 'All', 'mr_po_no' => 'All', 'item_name' => 'PLASTIC  BUTTON', 'clr_name' => '', 'size' => '27L', 'art_name' => '19-4019', 'uom' => 'Gross', 'stock_qty' => '8', 'shade' => ''),
            511 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => 'A8815', 'mr_order_no' => 'All', 'mr_po_no' => 'All', 'item_name' => 'PLASTIC  BUTTON', 'clr_name' => '', 'size' => '27L', 'art_name' => '15-1305', 'uom' => 'Gross', 'stock_qty' => '30', 'shade' => ''),
            512 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => '000EN', 'mr_order_no' => 'All', 'mr_po_no' => 'All', 'item_name' => 'PLASTIC  BUTTON', 'clr_name' => '', 'size' => '24L', 'art_name' => '19-0414', 'uom' => 'Gross', 'stock_qty' => '31', 'shade' => ''),
            513 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => '000EN', 'mr_order_no' => 'All', 'mr_po_no' => 'All', 'item_name' => 'PLASTIC  BUTTON', 'clr_name' => '', 'size' => '27L', 'art_name' => '19-0414', 'uom' => 'Gross', 'stock_qty' => '52', 'shade' => ''),
            514 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => 'A8815', 'mr_order_no' => 'All', 'mr_po_no' => 'All', 'item_name' => 'PLASTIC  BUTTON', 'clr_name' => '', 'size' => '24L', 'art_name' => '16-1315', 'uom' => 'Gross', 'stock_qty' => '24', 'shade' => ''),
            515 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => 'A8815', 'mr_order_no' => 'All', 'mr_po_no' => 'All', 'item_name' => 'PLASTIC  BUTTON', 'clr_name' => '', 'size' => '27L', 'art_name' => '16-1315', 'uom' => 'Gross', 'stock_qty' => '24', 'shade' => ''),
            516 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => 'A8273', 'mr_order_no' => 'All', 'mr_po_no' => 'All', 'item_name' => 'PLASTIC  BUTTON', 'clr_name' => '', 'size' => '27L', 'art_name' => '18-1018', 'uom' => 'Gross', 'stock_qty' => '11', 'shade' => ''),
            517 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => 'A8273', 'mr_order_no' => 'All', 'mr_po_no' => 'All', 'item_name' => 'PLASTIC  BUTTON', 'clr_name' => '', 'size' => '24L', 'art_name' => '18-1018', 'uom' => 'Gross', 'stock_qty' => '22', 'shade' => ''),
            518 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => '23251/39441', 'mr_order_no' => 'All', 'mr_po_no' => 'All', 'item_name' => 'SNAP BUTTON', 'clr_name' => '', 'size' => '24L', 'art_name' => 'M762', 'uom' => 'Piece', 'stock_qty' => '696157', 'shade' => ''),
            519 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => '23251/39441', 'mr_order_no' => 'All', 'mr_po_no' => 'All', 'item_name' => 'SNAP BUTTON', 'clr_name' => '', 'size' => '24L', 'art_name' => 'M763', 'uom' => 'Piece', 'stock_qty' => '722000', 'shade' => ''),
            520 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => '23251/39441', 'mr_order_no' => 'All', 'mr_po_no' => 'All', 'item_name' => 'SNAP BUTTON', 'clr_name' => '', 'size' => '24L', 'art_name' => 'M764', 'uom' => 'Piece', 'stock_qty' => '1393157', 'shade' => ''),
            521 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => '04511/29507/18181', 'mr_order_no' => 'All', 'mr_po_no' => 'All', 'item_name' => 'RIVETS', 'clr_name' => '', 'size' => '15L', 'art_name' => 'S57220', 'uom' => 'Piece', 'stock_qty' => '838465', 'shade' => ''),
            522 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => '04511/29507/18181', 'mr_order_no' => 'All', 'mr_po_no' => 'All', 'item_name' => 'RIVETS', 'clr_name' => '', 'size' => '15L', 'art_name' => 'S57218', 'uom' => 'Piece', 'stock_qty' => '290018', 'shade' => ''),
            523 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => '04511/29507/18181', 'mr_order_no' => 'All', 'mr_po_no' => 'All', 'item_name' => 'RIVETS', 'clr_name' => '', 'size' => '15L', 'art_name' => 'S57219', 'uom' => 'Piece', 'stock_qty' => '404925', 'shade' => ''),
            524 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => '04511/29507/18181', 'mr_order_no' => 'All', 'mr_po_no' => 'All', 'item_name' => 'RIVETS', 'clr_name' => '', 'size' => '15L', 'art_name' => 'S57222', 'uom' => 'Piece', 'stock_qty' => '139980', 'shade' => ''),
            525 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => 'A2316', 'mr_order_no' => 'All', 'mr_po_no' => 'All', 'item_name' => 'RIVETS', 'clr_name' => '', 'size' => '15L', 'art_name' => 'M5542', 'uom' => 'Piece', 'stock_qty' => '174290', 'shade' => ''),
            526 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => '04511', 'mr_order_no' => 'All', 'mr_po_no' => 'All', 'item_name' => 'RIVETS', 'clr_name' => '', 'size' => '15L', 'art_name' => 'S57226', 'uom' => 'Piece', 'stock_qty' => '13230', 'shade' => ''),
            527 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => '04511', 'mr_order_no' => 'All', 'mr_po_no' => 'All', 'item_name' => 'RIVETS', 'clr_name' => '', 'size' => '15L', 'art_name' => 'S57227', 'uom' => 'Piece', 'stock_qty' => '6300', 'shade' => ''),
            528 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => '04511/1818/29507', 'mr_order_no' => 'All', 'mr_po_no' => 'All', 'item_name' => 'HEAT TRANSFER', 'clr_name' => '', 'size' => '', 'art_name' => 'S78918', 'uom' => 'Piece', 'stock_qty' => '486000', 'shade' => ''),
            529 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => '04511/1818/29507', 'mr_order_no' => 'All', 'mr_po_no' => 'All', 'item_name' => 'HEAT TRANSFER', 'clr_name' => '', 'size' => '', 'art_name' => 'S78918 LSC', 'uom' => 'Piece', 'stock_qty' => '9000', 'shade' => ''),
            530 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => '23251', 'mr_order_no' => 'All', 'mr_po_no' => 'All', 'item_name' => 'HEAT TRANSFER', 'clr_name' => '', 'size' => '', 'art_name' => 'S78866', 'uom' => 'Piece', 'stock_qty' => '244500', 'shade' => ''),
            531 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => '23251', 'mr_order_no' => 'All', 'mr_po_no' => 'All', 'item_name' => 'HEAT TRANSFER', 'clr_name' => '', 'size' => '', 'art_name' => 'S78866 LSC', 'uom' => 'Piece', 'stock_qty' => '1500', 'shade' => ''),
            532 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => '04511', 'mr_order_no' => 'All', 'mr_po_no' => 'All', 'item_name' => 'HEAT TRANSFER', 'clr_name' => '', 'size' => '', 'art_name' => 'S78916', 'uom' => 'Piece', 'stock_qty' => '70500', 'shade' => ''),
            533 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => '04511', 'mr_order_no' => 'All', 'mr_po_no' => 'All', 'item_name' => 'HEAT TRANSFER', 'clr_name' => '', 'size' => '', 'art_name' => 'S78916 LSC', 'uom' => 'Piece', 'stock_qty' => '24000', 'shade' => ''),
            534 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => 'A5756/A1136', 'mr_order_no' => 'All', 'mr_po_no' => 'All', 'item_name' => 'HEAT TRANSFER', 'clr_name' => '', 'size' => '', 'art_name' => 'S87624', 'uom' => 'Piece', 'stock_qty' => '18000', 'shade' => ''),
            535 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => 'A5756/A1136', 'mr_order_no' => 'All', 'mr_po_no' => 'All', 'item_name' => 'HEAT TRANSFER', 'clr_name' => '', 'size' => '', 'art_name' => 'S87624 LSC', 'uom' => 'Piece', 'stock_qty' => '3000', 'shade' => ''),
            536 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => '17196/17202', 'mr_order_no' => 'All', 'mr_po_no' => 'All', 'item_name' => 'HEAT TRANSFER', 'clr_name' => '', 'size' => '', 'art_name' => 'S90734', 'uom' => 'Piece', 'stock_qty' => '24000', 'shade' => ''),
            537 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => '17196/17202', 'mr_order_no' => 'All', 'mr_po_no' => 'All', 'item_name' => 'HEAT TRANSFER', 'clr_name' => '', 'size' => '', 'art_name' => 'S90734 LSC', 'uom' => 'Piece', 'stock_qty' => '6000', 'shade' => ''),
            538 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => '75484', 'mr_order_no' => 'All', 'mr_po_no' => 'All', 'item_name' => 'HEAT TRANSFER', 'clr_name' => '', 'size' => '', 'art_name' => 'S74229', 'uom' => 'Piece', 'stock_qty' => '15000', 'shade' => ''),
            539 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => 'A5753/17202', 'mr_order_no' => 'All', 'mr_po_no' => 'All', 'item_name' => 'HEAT TRANSFER', 'clr_name' => '', 'size' => '', 'art_name' => 'S94442', 'uom' => 'Piece', 'stock_qty' => '148500', 'shade' => ''),
            540 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => 'A4661/17202', 'mr_order_no' => 'All', 'mr_po_no' => 'All', 'item_name' => 'HEAT TRANSFER', 'clr_name' => '', 'size' => '', 'art_name' => 'S94627', 'uom' => 'Piece', 'stock_qty' => '31500', 'shade' => ''),
            541 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => '04511/18181', 'mr_order_no' => 'All', 'mr_po_no' => 'All', 'item_name' => 'HEAT TRANSFER', 'clr_name' => '', 'size' => '', 'art_name' => 'S91259', 'uom' => 'Piece', 'stock_qty' => '538500', 'shade' => ''),
            542 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => '75484', 'mr_order_no' => 'All', 'mr_po_no' => 'All', 'item_name' => 'HEAT TRANSFER', 'clr_name' => '', 'size' => '', 'art_name' => 'S91241', 'uom' => 'Piece', 'stock_qty' => '55500', 'shade' => ''),
            543 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => 'A5753/17202', 'mr_order_no' => 'All', 'mr_po_no' => 'All', 'item_name' => 'HEAT TRANSFER', 'clr_name' => '', 'size' => '', 'art_name' => 'S118599', 'uom' => 'Piece', 'stock_qty' => '21810', 'shade' => ''),
            544 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => 'A5753', 'mr_order_no' => 'All', 'mr_po_no' => 'All', 'item_name' => 'HEAT TRANSFER', 'clr_name' => '', 'size' => '', 'art_name' => 'S118601', 'uom' => 'Piece', 'stock_qty' => '4854', 'shade' => ''),
            545 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => '17202', 'mr_order_no' => 'All', 'mr_po_no' => 'All', 'item_name' => 'HEAT TRANSFER', 'clr_name' => '', 'size' => '', 'art_name' => 'S118587', 'uom' => 'Piece', 'stock_qty' => '19788', 'shade' => ''),
            546 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => '17196', 'mr_order_no' => 'All', 'mr_po_no' => 'All', 'item_name' => 'HEAT TRANSFER', 'clr_name' => '', 'size' => '', 'art_name' => 'S94456', 'uom' => 'Piece', 'stock_qty' => '15335', 'shade' => ''),
            547 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => '17202', 'mr_order_no' => 'All', 'mr_po_no' => 'All', 'item_name' => 'HEAT TRANSFER', 'clr_name' => '', 'size' => '', 'art_name' => 'S118589', 'uom' => 'Piece', 'stock_qty' => '7528', 'shade' => ''),
            548 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => '87442', 'mr_order_no' => 'All', 'mr_po_no' => 'All', 'item_name' => 'HEAT TRANSFER', 'clr_name' => '', 'size' => '', 'art_name' => 'S91242', 'uom' => 'Piece', 'stock_qty' => '7500', 'shade' => ''),
            549 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => '56790', 'mr_order_no' => 'All', 'mr_po_no' => 'All', 'item_name' => 'HEAT TRANSFER', 'clr_name' => '', 'size' => '', 'art_name' => 'S110153', 'uom' => 'Piece', 'stock_qty' => '60000', 'shade' => ''),
            550 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => '56790', 'mr_order_no' => 'All', 'mr_po_no' => 'All', 'item_name' => 'HEAT TRANSFER', 'clr_name' => '', 'size' => '', 'art_name' => 'S110153 LSC', 'uom' => 'Piece', 'stock_qty' => '4500', 'shade' => ''),
            551 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => 'A5713/A1753', 'mr_order_no' => 'All', 'mr_po_no' => 'All', 'item_name' => 'HEAT TRANSFER', 'clr_name' => '', 'size' => '', 'art_name' => 'S113412', 'uom' => 'Piece', 'stock_qty' => '15000', 'shade' => ''),
            552 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => 'All', 'mr_order_no' => 'All', 'mr_po_no' => 'All', 'item_name' => 'HEAT TRANSFER', 'clr_name' => '', 'size' => '', 'art_name' => 'S114846', 'uom' => 'Piece', 'stock_qty' => '19500', 'shade' => ''),
            553 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => 'A8273', 'mr_order_no' => '24H1LEV081', 'mr_po_no' => 'All', 'item_name' => 'METAL ZIPPER', 'clr_name' => '', 'size' => '', 'art_name' => '', 'uom' => 'Piece', 'stock_qty' => '3347', 'shade' => ''),
            554 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => 'A8918', 'mr_order_no' => '24H1LEV086', 'mr_po_no' => 'All', 'item_name' => 'METAL ZIPPER', 'clr_name' => '', 'size' => '', 'art_name' => '', 'uom' => 'Piece', 'stock_qty' => '1610', 'shade' => ''),
            555 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => 'A8919', 'mr_order_no' => '24H1LEV092', 'mr_po_no' => 'All', 'item_name' => 'METAL ZIPPER', 'clr_name' => '', 'size' => '', 'art_name' => '', 'uom' => 'Piece', 'stock_qty' => '1075', 'shade' => ''),
            556 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => 'A8299', 'mr_order_no' => '24H1LEV084', 'mr_po_no' => 'All', 'item_name' => 'METAL ZIPPER', 'clr_name' => '', 'size' => '', 'art_name' => '', 'uom' => 'Piece', 'stock_qty' => '7851', 'shade' => ''),
            557 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => '000EN', 'mr_order_no' => '24H1LEV079', 'mr_po_no' => 'All', 'item_name' => 'METAL ZIPPER', 'clr_name' => '', 'size' => '', 'art_name' => '', 'uom' => 'Piece', 'stock_qty' => '905', 'shade' => ''),
            558 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => 'A8815', 'mr_order_no' => '24H1LEV085', 'mr_po_no' => 'All', 'item_name' => 'METAL ZIPPER', 'clr_name' => '', 'size' => '', 'art_name' => '', 'uom' => 'Piece', 'stock_qty' => '6338', 'shade' => ''),
            559 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => 'A5752', 'mr_order_no' => '24H1LEV112', 'mr_po_no' => 'All', 'item_name' => 'METAL ZIPPER', 'clr_name' => '', 'size' => '', 'art_name' => '', 'uom' => 'Piece', 'stock_qty' => '4731', 'shade' => ''),
            560 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => 'A8917', 'mr_order_no' => '24H2LEV001', 'mr_po_no' => 'All', 'item_name' => 'METAL ZIPPER', 'clr_name' => '', 'size' => '', 'art_name' => '', 'uom' => 'Piece', 'stock_qty' => '4679', 'shade' => ''),
            561 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => '85226', 'mr_order_no' => '24H1LEV021', 'mr_po_no' => 'All', 'item_name' => 'METAL ZIPPER', 'clr_name' => '', 'size' => '', 'art_name' => '', 'uom' => 'Piece', 'stock_qty' => '14302', 'shade' => ''),
            562 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => 'A5753', 'mr_order_no' => '24H1LEV113', 'mr_po_no' => 'All', 'item_name' => 'METAL ZIPPER', 'clr_name' => '', 'size' => '', 'art_name' => '', 'uom' => 'Piece', 'stock_qty' => '2926', 'shade' => ''),
            563 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => 'A7368', 'mr_order_no' => '23H1LEV710', 'mr_po_no' => 'All', 'item_name' => 'METAL ZIPPER', 'clr_name' => '', 'size' => '', 'art_name' => '', 'uom' => 'Piece', 'stock_qty' => '2749', 'shade' => ''),
            564 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => 'A8280', 'mr_order_no' => '24H1LEV082', 'mr_po_no' => 'All', 'item_name' => 'METAL ZIPPER', 'clr_name' => '', 'size' => '', 'art_name' => '', 'uom' => 'Piece', 'stock_qty' => '9750', 'shade' => ''),
            565 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => '17196', 'mr_order_no' => '24H1LEV048', 'mr_po_no' => 'All', 'item_name' => 'METAL ZIPPER', 'clr_name' => '', 'size' => '', 'art_name' => '', 'uom' => 'Piece', 'stock_qty' => '517', 'shade' => ''),
            566 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => 'A8281', 'mr_order_no' => '24H1LEV083', 'mr_po_no' => 'All', 'item_name' => 'METAL ZIPPER', 'clr_name' => '', 'size' => '', 'art_name' => '', 'uom' => 'Piece', 'stock_qty' => '5429', 'shade' => ''),
            567 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => '23251', 'mr_order_no' => '24H1LEV057', 'mr_po_no' => 'All', 'item_name' => 'METAL ZIPPER', 'clr_name' => '', 'size' => '', 'art_name' => '', 'uom' => 'Piece', 'stock_qty' => '19519', 'shade' => ''),
            568 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => '39441', 'mr_order_no' => '24H1LEV108', 'mr_po_no' => 'All', 'item_name' => 'METAL ZIPPER', 'clr_name' => '', 'size' => '', 'art_name' => '', 'uom' => 'Piece', 'stock_qty' => '1587', 'shade' => ''),
            569 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => '85229', 'mr_order_no' => '24H2LEV009', 'mr_po_no' => 'All', 'item_name' => 'METAL ZIPPER', 'clr_name' => '', 'size' => '', 'art_name' => '', 'uom' => 'Piece', 'stock_qty' => '2043', 'shade' => ''),
            570 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => '85229', 'mr_order_no' => '24H2LEV010', 'mr_po_no' => 'All', 'item_name' => 'METAL ZIPPER', 'clr_name' => '', 'size' => '', 'art_name' => '', 'uom' => 'Piece', 'stock_qty' => '1982', 'shade' => ''),
            571 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => '29507', 'mr_order_no' => '24H1LEV097', 'mr_po_no' => 'All', 'item_name' => 'METAL ZIPPER', 'clr_name' => '', 'size' => '', 'art_name' => '', 'uom' => 'Piece', 'stock_qty' => '5594', 'shade' => ''),
            572 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => '17202', 'mr_order_no' => '24H1LEV052', 'mr_po_no' => 'All', 'item_name' => 'METAL ZIPPER', 'clr_name' => '', 'size' => '', 'art_name' => '', 'uom' => 'Piece', 'stock_qty' => '6151', 'shade' => ''),
            573 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => '85226', 'mr_order_no' => '24H1LEV022', 'mr_po_no' => 'All', 'item_name' => 'METAL ZIPPER', 'clr_name' => '', 'size' => '', 'art_name' => '', 'uom' => 'Piece', 'stock_qty' => '5639', 'shade' => ''),
            574 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => 'A7364', 'mr_order_no' => '24H1LEV038', 'mr_po_no' => 'All', 'item_name' => 'METAL ZIPPER', 'clr_name' => '', 'size' => '', 'art_name' => '', 'uom' => 'Piece', 'stock_qty' => '2396', 'shade' => ''),
            575 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => '23251', 'mr_order_no' => '24H1LEV059', 'mr_po_no' => 'All', 'item_name' => 'METAL ZIPPER', 'clr_name' => '', 'size' => '', 'art_name' => '', 'uom' => 'Piece', 'stock_qty' => '34755', 'shade' => ''),
            576 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => '08513', 'mr_order_no' => '24H1LEV104', 'mr_po_no' => 'All', 'item_name' => 'METAL ZIPPER', 'clr_name' => '', 'size' => '', 'art_name' => '', 'uom' => 'Piece', 'stock_qty' => '1998', 'shade' => ''),
            577 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => 'A4661', 'mr_order_no' => '24H1LEV173', 'mr_po_no' => 'All', 'item_name' => 'METAL ZIPPER', 'clr_name' => '', 'size' => '', 'art_name' => '', 'uom' => 'Piece', 'stock_qty' => '1720', 'shade' => ''),
            578 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => '17202', 'mr_order_no' => '24H2LEV025', 'mr_po_no' => 'All', 'item_name' => 'METAL ZIPPER', 'clr_name' => '', 'size' => '', 'art_name' => '', 'uom' => 'Piece', 'stock_qty' => '1267', 'shade' => ''),
            579 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => '04511', 'mr_order_no' => '24H1LEV011', 'mr_po_no' => 'All', 'item_name' => 'METAL ZIPPER', 'clr_name' => '', 'size' => '', 'art_name' => '', 'uom' => 'Piece', 'stock_qty' => '2736', 'shade' => ''),
            580 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => '17202', 'mr_order_no' => '24H1LEV095', 'mr_po_no' => 'All', 'item_name' => 'METAL ZIPPER', 'clr_name' => '', 'size' => '', 'art_name' => '', 'uom' => 'Piece', 'stock_qty' => '4690', 'shade' => ''),
            581 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => 'A4764', 'mr_order_no' => '24H2LEV016', 'mr_po_no' => 'All', 'item_name' => 'METAL ZIPPER', 'clr_name' => '', 'size' => '', 'art_name' => '', 'uom' => 'Piece', 'stock_qty' => '989', 'shade' => ''),
            582 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => '29507', 'mr_order_no' => '24H1LEV046', 'mr_po_no' => 'All', 'item_name' => 'METAL ZIPPER', 'clr_name' => '', 'size' => '', 'art_name' => '', 'uom' => 'Piece', 'stock_qty' => '692', 'shade' => ''),
            583 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => 'A7364', 'mr_order_no' => '24H1LEV039', 'mr_po_no' => 'All', 'item_name' => 'METAL ZIPPER', 'clr_name' => '', 'size' => '', 'art_name' => '', 'uom' => 'Piece', 'stock_qty' => '3727', 'shade' => ''),
            584 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => '29507', 'mr_order_no' => '24H1LEV098', 'mr_po_no' => 'All', 'item_name' => 'METAL ZIPPER', 'clr_name' => '', 'size' => '', 'art_name' => '', 'uom' => 'Piece', 'stock_qty' => '1590', 'shade' => ''),
            585 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => 'A1625', 'mr_order_no' => '24H1LEV114', 'mr_po_no' => 'All', 'item_name' => 'METAL ZIPPER', 'clr_name' => '', 'size' => '', 'art_name' => '', 'uom' => 'Piece', 'stock_qty' => '3676', 'shade' => ''),
            586 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => '85226/85227/A5753', 'mr_order_no' => 'All', 'mr_po_no' => 'All', 'item_name' => 'HIDDEN ZIPPER', 'clr_name' => '', 'size' => '6.3"', 'art_name' => '896', 'uom' => 'Piece', 'stock_qty' => '97894', 'shade' => ''),
            587 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => 'A5753/85227/17202', 'mr_order_no' => 'All', 'mr_po_no' => 'All', 'item_name' => 'HIDDEN ZIPPER', 'clr_name' => '', 'size' => '6.3"', 'art_name' => '580', 'uom' => 'Piece', 'stock_qty' => '142595', 'shade' => ''),
            588 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => '85229/85226/39441', 'mr_order_no' => 'All', 'mr_po_no' => 'All', 'item_name' => 'HIDDEN ZIPPER', 'clr_name' => '', 'size' => '6.3"', 'art_name' => '305', 'uom' => 'Piece', 'stock_qty' => '51916', 'shade' => ''),
            589 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => '17202', 'mr_order_no' => 'All', 'mr_po_no' => 'All', 'item_name' => 'HIDDEN ZIPPER', 'clr_name' => '', 'size' => '6.3"', 'art_name' => '813', 'uom' => 'Piece', 'stock_qty' => '6700', 'shade' => ''),
            590 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => '17202', 'mr_order_no' => 'All', 'mr_po_no' => 'All', 'item_name' => 'HIDDEN ZIPPER', 'clr_name' => '', 'size' => '6.3"', 'art_name' => '802', 'uom' => 'Piece', 'stock_qty' => '11023', 'shade' => ''),
            591 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => 'A2263', 'mr_order_no' => 'All', 'mr_po_no' => 'All', 'item_name' => 'HIDDEN ZIPPER', 'clr_name' => '', 'size' => '6.3"', 'art_name' => '886', 'uom' => 'Piece', 'stock_qty' => '8905', 'shade' => ''),
            592 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => 'A2263', 'mr_order_no' => 'All', 'mr_po_no' => 'All', 'item_name' => 'HIDDEN ZIPPER', 'clr_name' => '', 'size' => '6.3"', 'art_name' => '306', 'uom' => 'Piece', 'stock_qty' => '9650', 'shade' => ''),
            593 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => '17202/85229', 'mr_order_no' => 'All', 'mr_po_no' => 'All', 'item_name' => 'HIDDEN ZIPPER', 'clr_name' => '', 'size' => '6.3"', 'art_name' => '168', 'uom' => 'Piece', 'stock_qty' => '5395', 'shade' => ''),
            594 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => '85226', 'mr_order_no' => 'All', 'mr_po_no' => 'All', 'item_name' => 'HIDDEN ZIPPER', 'clr_name' => '', 'size' => '6.3"', 'art_name' => '979', 'uom' => 'Piece', 'stock_qty' => '4730', 'shade' => ''),
            595 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => '17202', 'mr_order_no' => 'All', 'mr_po_no' => 'All', 'item_name' => 'HIDDEN ZIPPER', 'clr_name' => '', 'size' => '6.3"', 'art_name' => '096', 'uom' => 'Piece', 'stock_qty' => '3614', 'shade' => ''),
            596 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => '85226/85229', 'mr_order_no' => 'All', 'mr_po_no' => 'All', 'item_name' => 'HIDDEN ZIPPER', 'clr_name' => '', 'size' => '6.3"', 'art_name' => '960', 'uom' => 'Piece', 'stock_qty' => '30369', 'shade' => ''),
            597 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => 'A5753', 'mr_order_no' => 'All', 'mr_po_no' => 'All', 'item_name' => 'HIDDEN ZIPPER', 'clr_name' => '', 'size' => '6.3"', 'art_name' => '566', 'uom' => 'Piece', 'stock_qty' => '5175', 'shade' => ''),
            598 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => '17202', 'mr_order_no' => 'All', 'mr_po_no' => 'All', 'item_name' => 'HIDDEN ZIPPER', 'clr_name' => '', 'size' => '6.3"', 'art_name' => '211', 'uom' => 'Piece', 'stock_qty' => '2580', 'shade' => ''),
            599 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => 'A4661', 'mr_order_no' => 'All', 'mr_po_no' => 'All', 'item_name' => 'HIDDEN ZIPPER', 'clr_name' => '', 'size' => '6.3"', 'art_name' => '560', 'uom' => 'Piece', 'stock_qty' => '3720', 'shade' => ''),
            600 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => '17202', 'mr_order_no' => 'All', 'mr_po_no' => 'All', 'item_name' => 'HIDDEN ZIPPER', 'clr_name' => '', 'size' => '6.3"', 'art_name' => '004', 'uom' => 'Piece', 'stock_qty' => '4103', 'shade' => ''),
            601 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => '17202', 'mr_order_no' => 'All', 'mr_po_no' => 'All', 'item_name' => 'HIDDEN ZIPPER', 'clr_name' => '', 'size' => '6.3"', 'art_name' => '294', 'uom' => 'Piece', 'stock_qty' => '1741', 'shade' => ''),
            602 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => 'A4661', 'mr_order_no' => 'All', 'mr_po_no' => 'All', 'item_name' => 'HIDDEN ZIPPER', 'clr_name' => '', 'size' => '6.3"', 'art_name' => '543', 'uom' => 'Piece', 'stock_qty' => '1900', 'shade' => ''),
            603 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => '85226', 'mr_order_no' => 'All', 'mr_po_no' => 'All', 'item_name' => 'HIDDEN ZIPPER', 'clr_name' => '', 'size' => '6.3"', 'art_name' => '118', 'uom' => 'Piece', 'stock_qty' => '9437', 'shade' => ''),
            604 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => '17196', 'mr_order_no' => 'All', 'mr_po_no' => 'All', 'item_name' => 'HIDDEN ZIPPER', 'clr_name' => '', 'size' => '6.3"', 'art_name' => '219', 'uom' => 'Piece', 'stock_qty' => '552', 'shade' => ''),
            605 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => '85226', 'mr_order_no' => 'All', 'mr_po_no' => 'All', 'item_name' => 'HIDDEN ZIPPER', 'clr_name' => '', 'size' => '6.3"', 'art_name' => '226', 'uom' => 'Piece', 'stock_qty' => '3590', 'shade' => ''),
            606 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => '17196', 'mr_order_no' => 'All', 'mr_po_no' => 'All', 'item_name' => 'HIDDEN ZIPPER', 'clr_name' => '', 'size' => '6.3"', 'art_name' => '282', 'uom' => 'Piece', 'stock_qty' => '1297', 'shade' => ''),
            607 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => '85226', 'mr_order_no' => 'All', 'mr_po_no' => 'All', 'item_name' => 'HIDDEN ZIPPER', 'clr_name' => '', 'size' => '6.3"', 'art_name' => '367', 'uom' => 'Piece', 'stock_qty' => '36662', 'shade' => ''),
            608 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => 'A4661', 'mr_order_no' => 'All', 'mr_po_no' => 'All', 'item_name' => 'HIDDEN ZIPPER', 'clr_name' => '', 'size' => '6.3"', 'art_name' => '572', 'uom' => 'Piece', 'stock_qty' => '7658', 'shade' => ''),
            609 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => '17202', 'mr_order_no' => 'All', 'mr_po_no' => 'All', 'item_name' => 'HIDDEN ZIPPER', 'clr_name' => '', 'size' => '6.3"', 'art_name' => '232', 'uom' => 'Piece', 'stock_qty' => '1260', 'shade' => ''),
            610 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => 'A5753', 'mr_order_no' => 'All', 'mr_po_no' => 'All', 'item_name' => 'HIDDEN ZIPPER', 'clr_name' => '', 'size' => '6.3"', 'art_name' => '889', 'uom' => 'Piece', 'stock_qty' => '2390', 'shade' => ''),
            611 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => '17196', 'mr_order_no' => 'All', 'mr_po_no' => 'All', 'item_name' => 'HIDDEN ZIPPER', 'clr_name' => '', 'size' => '6.3"', 'art_name' => '326', 'uom' => 'Piece', 'stock_qty' => '751', 'shade' => ''),
            612 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => 'A4761', 'mr_order_no' => 'All', 'mr_po_no' => 'All', 'item_name' => 'HIDDEN ZIPPER', 'clr_name' => '', 'size' => '6.5"', 'art_name' => '580', 'uom' => 'Piece', 'stock_qty' => '962', 'shade' => ''),
            613 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => 'A4761', 'mr_order_no' => 'All', 'mr_po_no' => 'All', 'item_name' => 'HIDDEN ZIPPER', 'clr_name' => '', 'size' => '6.5"', 'art_name' => '305', 'uom' => 'Piece', 'stock_qty' => '1260', 'shade' => ''),
            614 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => 'A4761', 'mr_order_no' => 'All', 'mr_po_no' => 'All', 'item_name' => 'HIDDEN ZIPPER', 'clr_name' => '', 'size' => '6.5"', 'art_name' => '979', 'uom' => 'Piece', 'stock_qty' => '3000', 'shade' => ''),
            615 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => '85227', 'mr_order_no' => '24H1LEV025', 'mr_po_no' => 'All', 'item_name' => 'SEWING THREAD', 'clr_name' => '', 'size' => '', 'art_name' => '', 'uom' => 'Cone', 'stock_qty' => '26', 'shade' => ''),
            616 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => 'A2263', 'mr_order_no' => '23H1LEV008', 'mr_po_no' => 'All', 'item_name' => 'SEWING THREAD', 'clr_name' => '', 'size' => '', 'art_name' => '', 'uom' => 'Cone', 'stock_qty' => '587', 'shade' => ''),
            617 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => 'A7364', 'mr_order_no' => '23H1LEV038', 'mr_po_no' => 'All', 'item_name' => 'SEWING THREAD', 'clr_name' => '', 'size' => '', 'art_name' => '', 'uom' => 'Cone', 'stock_qty' => '1136', 'shade' => ''),
            618 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => '23251', 'mr_order_no' => '23H1LEV057', 'mr_po_no' => 'All', 'item_name' => 'SEWING THREAD', 'clr_name' => '', 'size' => '', 'art_name' => '', 'uom' => 'Cone', 'stock_qty' => '1982', 'shade' => ''),
            619 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => '85226', 'mr_order_no' => '23H1LEV021', 'mr_po_no' => 'All', 'item_name' => 'SEWING THREAD', 'clr_name' => '', 'size' => '', 'art_name' => '', 'uom' => 'Cone', 'stock_qty' => '3430', 'shade' => ''),
            620 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => 'A8281', 'mr_order_no' => '24H1LEV083', 'mr_po_no' => 'All', 'item_name' => 'SEWING THREAD', 'clr_name' => '', 'size' => '', 'art_name' => '', 'uom' => 'Cone', 'stock_qty' => '431', 'shade' => ''),
            621 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => '12462', 'mr_order_no' => '23H1LEV545', 'mr_po_no' => 'All', 'item_name' => 'SEWING THREAD', 'clr_name' => '', 'size' => '', 'art_name' => '', 'uom' => 'Cone', 'stock_qty' => '868', 'shade' => ''),
            622 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => ',04511', 'mr_order_no' => '23H1LEV178', 'mr_po_no' => 'All', 'item_name' => 'SEWING THREAD', 'clr_name' => '', 'size' => '', 'art_name' => '', 'uom' => 'Cone', 'stock_qty' => '788', 'shade' => ''),
            623 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => 'A5752', 'mr_order_no' => '24H1LEV112', 'mr_po_no' => 'All', 'item_name' => 'SEWING THREAD', 'clr_name' => '', 'size' => '', 'art_name' => '', 'uom' => 'Cone', 'stock_qty' => '749', 'shade' => ''),
            624 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => '29507', 'mr_order_no' => '24H1LEV097', 'mr_po_no' => 'All', 'item_name' => 'SEWING THREAD', 'clr_name' => '', 'size' => '', 'art_name' => '', 'uom' => 'Cone', 'stock_qty' => '412', 'shade' => ''),
            625 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => '39441', 'mr_order_no' => '24H1LEV108', 'mr_po_no' => 'All', 'item_name' => 'SEWING THREAD', 'clr_name' => '', 'size' => '', 'art_name' => '', 'uom' => 'Cone', 'stock_qty' => '227', 'shade' => ''),
            626 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => '85226', 'mr_order_no' => '24H1LEV022', 'mr_po_no' => 'All', 'item_name' => 'SEWING THREAD', 'clr_name' => '', 'size' => '', 'art_name' => '', 'uom' => 'Cone', 'stock_qty' => '602', 'shade' => ''),
            627 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => '17202', 'mr_order_no' => '24H1LEV052', 'mr_po_no' => 'All', 'item_name' => 'SEWING THREAD', 'clr_name' => '', 'size' => '', 'art_name' => '', 'uom' => 'Cone', 'stock_qty' => '450', 'shade' => ''),
            628 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => 'A8280', 'mr_order_no' => '24H1LEV082', 'mr_po_no' => 'All', 'item_name' => 'SEWING THREAD', 'clr_name' => '', 'size' => '', 'art_name' => '', 'uom' => 'Cone', 'stock_qty' => '1395', 'shade' => ''),
            629 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => '23251', 'mr_order_no' => '24H1LEV059', 'mr_po_no' => 'All', 'item_name' => 'SEWING THREAD', 'clr_name' => '', 'size' => '', 'art_name' => '', 'uom' => 'Cone', 'stock_qty' => '3298', 'shade' => ''),
            630 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => '17202', 'mr_order_no' => '24H1LEV095', 'mr_po_no' => 'All', 'item_name' => 'SEWING THREAD', 'clr_name' => '', 'size' => '', 'art_name' => '', 'uom' => 'Cone', 'stock_qty' => '344', 'shade' => ''),
            631 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => 'A8919', 'mr_order_no' => '24H1LEV092', 'mr_po_no' => 'All', 'item_name' => 'SEWING THREAD', 'clr_name' => '', 'size' => '', 'art_name' => '', 'uom' => 'Cone', 'stock_qty' => '161', 'shade' => ''),
            632 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => '85229', 'mr_order_no' => '24H1LEV111', 'mr_po_no' => 'All', 'item_name' => 'SEWING THREAD', 'clr_name' => '', 'size' => '', 'art_name' => '', 'uom' => 'Cone', 'stock_qty' => '900', 'shade' => ''),
            633 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => '85229', 'mr_order_no' => '24H2LEV009', 'mr_po_no' => 'All', 'item_name' => 'SEWING THREAD', 'clr_name' => '', 'size' => '', 'art_name' => '', 'uom' => 'Cone', 'stock_qty' => '166', 'shade' => ''),
            634 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => '85229', 'mr_order_no' => '24H1LEV010', 'mr_po_no' => 'All', 'item_name' => 'SEWING THREAD', 'clr_name' => '', 'size' => '', 'art_name' => '', 'uom' => 'Cone', 'stock_qty' => '162', 'shade' => ''),
            635 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => '17202', 'mr_order_no' => '24H2LEV025', 'mr_po_no' => 'All', 'item_name' => 'SEWING THREAD', 'clr_name' => '', 'size' => '', 'art_name' => '', 'uom' => 'Cone', 'stock_qty' => '93', 'shade' => ''),
            636 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => '29507', 'mr_order_no' => '24H1LEV046', 'mr_po_no' => 'All', 'item_name' => 'SEWING THREAD', 'clr_name' => '', 'size' => '', 'art_name' => '', 'uom' => 'Cone', 'stock_qty' => '52', 'shade' => ''),
            637 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => '29507', 'mr_order_no' => '24H1LEV098', 'mr_po_no' => 'All', 'item_name' => 'SEWING THREAD', 'clr_name' => '', 'size' => '', 'art_name' => '', 'uom' => 'Cone', 'stock_qty' => '118', 'shade' => ''),
            638 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => '17196', 'mr_order_no' => '24H1LEV048', 'mr_po_no' => 'All', 'item_name' => 'SEWING THREAD', 'clr_name' => '', 'size' => '', 'art_name' => '', 'uom' => 'Cone', 'stock_qty' => '55', 'shade' => ''),
            639 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => ',08513', 'mr_order_no' => '24H1LEV104', 'mr_po_no' => 'All', 'item_name' => 'SEWING THREAD', 'clr_name' => '', 'size' => '', 'art_name' => '', 'uom' => 'Cone', 'stock_qty' => '148', 'shade' => ''),
            640 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => ',04511', 'mr_order_no' => '24H1LEV011', 'mr_po_no' => 'All', 'item_name' => 'SEWING THREAD', 'clr_name' => '', 'size' => '', 'art_name' => '', 'uom' => 'Cone', 'stock_qty' => '200', 'shade' => ''),
            641 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => 'A7364', 'mr_order_no' => '24H1LEV039', 'mr_po_no' => 'All', 'item_name' => 'SEWING THREAD', 'clr_name' => '', 'size' => '', 'art_name' => '', 'uom' => 'Cone', 'stock_qty' => '492', 'shade' => ''),
            642 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => '24878', 'mr_order_no' => '24H1LEV157', 'mr_po_no' => 'All', 'item_name' => 'SEWING THREAD', 'clr_name' => '', 'size' => '', 'art_name' => '', 'uom' => 'Cone', 'stock_qty' => '26', 'shade' => ''),
            643 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => '39441', 'mr_order_no' => '24H1LEV063', 'mr_po_no' => 'All', 'item_name' => 'SEWING THREAD', 'clr_name' => '', 'size' => '', 'art_name' => '', 'uom' => 'Cone', 'stock_qty' => '955', 'shade' => ''),
            644 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => '39447', 'mr_order_no' => '23H1LEV573', 'mr_po_no' => 'All', 'item_name' => 'SEWING THREAD', 'clr_name' => '', 'size' => '', 'art_name' => '', 'uom' => 'Cone', 'stock_qty' => '147', 'shade' => ''),
            645 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => 'A4661', 'mr_order_no' => '24H1LEV173', 'mr_po_no' => 'All', 'item_name' => 'SEWING THREAD', 'clr_name' => '', 'size' => '', 'art_name' => '', 'uom' => 'Cone', 'stock_qty' => '167', 'shade' => ''),
            646 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => 'A4764', 'mr_order_no' => '24H1LEV176', 'mr_po_no' => 'All', 'item_name' => 'SEWING THREAD', 'clr_name' => '', 'size' => '', 'art_name' => '', 'uom' => 'Cone', 'stock_qty' => '332', 'shade' => ''),
            647 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => 'A4764', 'mr_order_no' => '24H1LEV016', 'mr_po_no' => 'All', 'item_name' => 'SEWING THREAD', 'clr_name' => '', 'size' => '', 'art_name' => '', 'uom' => 'Cone', 'stock_qty' => '108', 'shade' => ''),
            648 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => '23251', 'mr_order_no' => '24H1LEV061', 'mr_po_no' => 'All', 'item_name' => 'SEWING THREAD', 'clr_name' => '', 'size' => '', 'art_name' => '', 'uom' => 'Cone', 'stock_qty' => '3683', 'shade' => ''),
            649 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => '23251', 'mr_order_no' => '24H1LEV152', 'mr_po_no' => 'All', 'item_name' => 'SEWING THREAD', 'clr_name' => '', 'size' => '', 'art_name' => '', 'uom' => 'Cone', 'stock_qty' => '1978', 'shade' => ''),
            650 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => '23251', 'mr_order_no' => '24H1LEV060', 'mr_po_no' => 'All', 'item_name' => 'SEWING THREAD', 'clr_name' => '', 'size' => '', 'art_name' => '', 'uom' => 'Cone', 'stock_qty' => '468', 'shade' => ''),
            651 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => 'A7368', 'mr_order_no' => '24H1LEV195', 'mr_po_no' => 'All', 'item_name' => 'SEWING THREAD', 'clr_name' => '', 'size' => '', 'art_name' => '', 'uom' => 'Cone', 'stock_qty' => '408', 'shade' => ''),
            652 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => 'A4764', 'mr_order_no' => '24H2LEV017', 'mr_po_no' => 'All', 'item_name' => 'SEWING THREAD', 'clr_name' => '', 'size' => '', 'art_name' => '', 'uom' => 'Cone', 'stock_qty' => '219', 'shade' => ''),
            653 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => 'A4661', 'mr_order_no' => '24H1LEV172', 'mr_po_no' => 'All', 'item_name' => 'SEWING THREAD', 'clr_name' => '', 'size' => '', 'art_name' => '', 'uom' => 'Cone', 'stock_qty' => '208', 'shade' => ''),
            654 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => '17202', 'mr_order_no' => '24H1LEV186', 'mr_po_no' => 'All', 'item_name' => 'SEWING THREAD', 'clr_name' => '', 'size' => '', 'art_name' => '', 'uom' => 'Cone', 'stock_qty' => '703', 'shade' => ''),
            655 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => '23251', 'mr_order_no' => '24H1LEV154', 'mr_po_no' => 'All', 'item_name' => 'SEWING THREAD', 'clr_name' => '', 'size' => '', 'art_name' => '', 'uom' => 'Cone', 'stock_qty' => '1072', 'shade' => ''),
            656 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => '23251', 'mr_order_no' => '24H1LEV153', 'mr_po_no' => 'All', 'item_name' => 'SEWING THREAD', 'clr_name' => '', 'size' => '', 'art_name' => '', 'uom' => 'Cone', 'stock_qty' => '570', 'shade' => ''),
            657 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => '85226', 'mr_order_no' => '24H1LEV065', 'mr_po_no' => 'All', 'item_name' => 'SEWING THREAD', 'clr_name' => '', 'size' => '', 'art_name' => '', 'uom' => 'Cone', 'stock_qty' => '512', 'shade' => ''),
            658 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => '85226', 'mr_order_no' => '24H1LEV023', 'mr_po_no' => 'All', 'item_name' => 'SEWING THREAD', 'clr_name' => '', 'size' => '', 'art_name' => '', 'uom' => 'Cone', 'stock_qty' => '1784', 'shade' => ''),
            659 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => '85226', 'mr_order_no' => '24H1LEV024', 'mr_po_no' => 'All', 'item_name' => 'SEWING THREAD', 'clr_name' => '', 'size' => '', 'art_name' => '', 'uom' => 'Cone', 'stock_qty' => '1096', 'shade' => ''),
            660 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => '85226', 'mr_order_no' => '24H1LEV165', 'mr_po_no' => 'All', 'item_name' => 'SEWING THREAD', 'clr_name' => '', 'size' => '', 'art_name' => '', 'uom' => 'Cone', 'stock_qty' => '1040', 'shade' => ''),
            661 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => '85227', 'mr_order_no' => '24H1LEV027', 'mr_po_no' => 'All', 'item_name' => 'SEWING THREAD', 'clr_name' => '', 'size' => '', 'art_name' => '', 'uom' => 'Cone', 'stock_qty' => '440', 'shade' => ''),
            662 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => '39447', 'mr_order_no' => '24H1LEV191', 'mr_po_no' => 'All', 'item_name' => 'SEWING THREAD', 'clr_name' => '', 'size' => '', 'art_name' => '', 'uom' => 'Cone', 'stock_qty' => '57', 'shade' => ''),
            663 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => 'A5753', 'mr_order_no' => '24H1LEV034', 'mr_po_no' => 'All', 'item_name' => 'SEWING THREAD', 'clr_name' => '', 'size' => '', 'art_name' => '', 'uom' => 'Cone', 'stock_qty' => '195', 'shade' => ''),
            664 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => 'A8917', 'mr_order_no' => '24H1LEV001', 'mr_po_no' => 'All', 'item_name' => 'SEWING THREAD', 'clr_name' => '', 'size' => '', 'art_name' => '', 'uom' => 'Cone', 'stock_qty' => '303', 'shade' => ''),
            665 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => '23251', 'mr_order_no' => '24H1LEV006', 'mr_po_no' => 'All', 'item_name' => 'SEWING THREAD', 'clr_name' => '', 'size' => '', 'art_name' => '', 'uom' => 'Cone', 'stock_qty' => '1084', 'shade' => ''),
            666 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => '24878', 'mr_order_no' => '24H1LEV181', 'mr_po_no' => 'All', 'item_name' => 'SEWING THREAD', 'clr_name' => '', 'size' => '', 'art_name' => '', 'uom' => 'Cone', 'stock_qty' => '54', 'shade' => ''),
            667 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => '23251', 'mr_order_no' => '24H1LEV007', 'mr_po_no' => 'All', 'item_name' => 'SEWING THREAD', 'clr_name' => '', 'size' => '', 'art_name' => '', 'uom' => 'Cone', 'stock_qty' => '88', 'shade' => ''),
            668 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => 'A8815', 'mr_order_no' => '24H1LEV085', 'mr_po_no' => 'All', 'item_name' => 'SEWING THREAD', 'clr_name' => '', 'size' => '', 'art_name' => '', 'uom' => 'Cone', 'stock_qty' => '814', 'shade' => ''),
            669 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => 'A8299', 'mr_order_no' => '24H1LEV084', 'mr_po_no' => 'All', 'item_name' => 'SEWING THREAD', 'clr_name' => '', 'size' => '', 'art_name' => '', 'uom' => 'Cone', 'stock_qty' => '966', 'shade' => ''),
            670 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => 'A8273', 'mr_order_no' => '24H1LEV081', 'mr_po_no' => 'All', 'item_name' => 'SEWING THREAD', 'clr_name' => '', 'size' => '', 'art_name' => '', 'uom' => 'Cone', 'stock_qty' => '406', 'shade' => ''),
            671 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => 'A7368', 'mr_order_no' => '23H1LEV710', 'mr_po_no' => 'All', 'item_name' => 'SEWING THREAD', 'clr_name' => '', 'size' => '', 'art_name' => '', 'uom' => 'Cone', 'stock_qty' => '373', 'shade' => ''),
            672 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => 'A5756', 'mr_order_no' => '23H1LEV714', 'mr_po_no' => 'All', 'item_name' => 'SEWING THREAD', 'clr_name' => '', 'size' => '', 'art_name' => '', 'uom' => 'Cone', 'stock_qty' => '144', 'shade' => ''),
            673 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => '000EN', 'mr_order_no' => '24H1LEV079', 'mr_po_no' => 'All', 'item_name' => 'SEWING THREAD', 'clr_name' => '', 'size' => '', 'art_name' => '', 'uom' => 'Cone', 'stock_qty' => '124', 'shade' => ''),
            674 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => 'A8918', 'mr_order_no' => '24H1LEV086', 'mr_po_no' => 'All', 'item_name' => 'SEWING THREAD', 'clr_name' => '', 'size' => '', 'art_name' => '', 'uom' => 'Cone', 'stock_qty' => '202', 'shade' => ''),
            675 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => 'A1625', 'mr_order_no' => '24H1LEV114', 'mr_po_no' => 'All', 'item_name' => 'SEWING THREAD', 'clr_name' => '', 'size' => '', 'art_name' => '', 'uom' => 'Cone', 'stock_qty' => '397', 'shade' => ''),
            676 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => 'All', 'mr_order_no' => 'All', 'mr_po_no' => 'All', 'item_name' => 'MAGIC THREAD', 'clr_name' => '', 'size' => '', 'art_name' => '', 'uom' => 'Cone', 'stock_qty' => '758', 'shade' => ''),
            677 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => 'All', 'mr_order_no' => 'All', 'mr_po_no' => 'All', 'item_name' => 'POLY BAG', 'clr_name' => '', 'size' => '18"X17"+2.5"FX0.06MM', 'art_name' => '', 'uom' => 'Piece', 'stock_qty' => '5500', 'shade' => ''),
            678 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => 'All', 'mr_order_no' => 'All', 'mr_po_no' => 'All', 'item_name' => 'POLY BAG', 'clr_name' => '', 'size' => '15"X17"+2.5"FX0.06MM', 'art_name' => '', 'uom' => 'Piece', 'stock_qty' => '1500', 'shade' => ''),
            679 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => 'All', 'mr_order_no' => 'All', 'mr_po_no' => 'All', 'item_name' => 'POLY BAG', 'clr_name' => '', 'size' => '16"X19"FX0.06MM', 'art_name' => '', 'uom' => 'Piece', 'stock_qty' => '3000', 'shade' => ''),
            680 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => 'All', 'mr_order_no' => 'All', 'mr_po_no' => 'All', 'item_name' => 'POLY BAG', 'clr_name' => '', 'size' => 'W-14XL-17 F.MM', 'art_name' => '', 'uom' => 'Piece', 'stock_qty' => '7000', 'shade' => ''),
            681 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => 'All', 'mr_order_no' => 'All', 'mr_po_no' => 'All', 'item_name' => 'POLY BAG', 'clr_name' => '', 'size' => '18"X17"+2.5"F(2) DIGITAL', 'art_name' => '', 'uom' => 'Piece', 'stock_qty' => '8000', 'shade' => ''),
            682 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => 'All', 'mr_order_no' => 'All', 'mr_po_no' => 'All', 'item_name' => 'POLY BAG', 'clr_name' => '', 'size' => '15X17"+2.5"F(2) DIGITAL', 'art_name' => '', 'uom' => 'Piece', 'stock_qty' => '146300', 'shade' => ''),
            683 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => 'All', 'mr_order_no' => 'All', 'mr_po_no' => 'All', 'item_name' => 'POLY BAG', 'clr_name' => '', 'size' => '19"X24"+2.5\'FX0.03MM', 'art_name' => '', 'uom' => 'Piece', 'stock_qty' => '10480', 'shade' => ''),
            684 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => 'All', 'mr_order_no' => 'All', 'mr_po_no' => 'All', 'item_name' => 'POLY BAG', 'clr_name' => '', 'size' => '15"X24"+2.5" F', 'art_name' => '', 'uom' => 'Piece', 'stock_qty' => '6400', 'shade' => ''),
            685 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => 'All', 'mr_order_no' => 'All', 'mr_po_no' => 'All', 'item_name' => 'POLY BAG', 'clr_name' => '', 'size' => '14"X21"+2.5"F', 'art_name' => '', 'uom' => 'Piece', 'stock_qty' => '2000', 'shade' => ''),
            686 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => 'All', 'mr_order_no' => 'All', 'mr_po_no' => 'All', 'item_name' => 'POLY BAG', 'clr_name' => '', 'size' => '16"X24"+2"FX0.06 MM', 'art_name' => '', 'uom' => 'Piece', 'stock_qty' => '2500', 'shade' => ''),
            687 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => 'All', 'mr_order_no' => 'All', 'mr_po_no' => 'All', 'item_name' => 'POLY BAG', 'clr_name' => '', 'size' => '14X23+2.5 F.MM', 'art_name' => '', 'uom' => 'Piece', 'stock_qty' => '4000', 'shade' => ''),
            688 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => 'All', 'mr_order_no' => 'All', 'mr_po_no' => 'All', 'item_name' => 'POLY BAG', 'clr_name' => '', 'size' => '15X17"+2.5"F (INDIA)', 'art_name' => '', 'uom' => 'Piece', 'stock_qty' => '38000', 'shade' => ''),
            689 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => 'All', 'mr_order_no' => 'All', 'mr_po_no' => 'All', 'item_name' => 'POLY BAG', 'clr_name' => '', 'size' => 'W-13.5"X L-13.5"+F,2+5', 'art_name' => '', 'uom' => 'Piece', 'stock_qty' => '4500', 'shade' => ''),
            690 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => 'All', 'mr_order_no' => 'All', 'mr_po_no' => 'All', 'item_name' => 'POLY BAG', 'clr_name' => '', 'size' => 'W-14"X L-16"+F,2+5', 'art_name' => '', 'uom' => 'Piece', 'stock_qty' => '3000', 'shade' => ''),
            691 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => 'All', 'mr_order_no' => 'All', 'mr_po_no' => 'All', 'item_name' => 'POLY BAG', 'clr_name' => '', 'size' => '20"X25.5"+3"P', 'art_name' => '', 'uom' => 'Piece', 'stock_qty' => '3500', 'shade' => ''),
            692 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => 'All', 'mr_order_no' => 'All', 'mr_po_no' => 'All', 'item_name' => 'POLY BAG', 'clr_name' => '', 'size' => '21.5"X26.5"+2.5"P', 'art_name' => '', 'uom' => 'Piece', 'stock_qty' => '2500', 'shade' => ''),
            693 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => 'All', 'mr_order_no' => 'All', 'mr_po_no' => 'All', 'item_name' => 'POLY BAG', 'clr_name' => '', 'size' => '17.5"X25.5"+3"P', 'art_name' => '', 'uom' => 'Piece', 'stock_qty' => '13000', 'shade' => ''),
            694 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => 'All', 'mr_order_no' => 'All', 'mr_po_no' => 'All', 'item_name' => 'POLY BAG', 'clr_name' => '', 'size' => '16.5"X24.5"+3P', 'art_name' => '', 'uom' => 'Piece', 'stock_qty' => '1500', 'shade' => ''),
            695 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => 'All', 'mr_order_no' => 'All', 'mr_po_no' => 'All', 'item_name' => 'POLY BAG', 'clr_name' => '', 'size' => '15"X17"+3.P', 'art_name' => '', 'uom' => 'Piece', 'stock_qty' => '3500', 'shade' => ''),
            696 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => 'All', 'mr_order_no' => 'All', 'mr_po_no' => 'All', 'item_name' => 'POLY BAG', 'clr_name' => '', 'size' => '18"X17"+3.P', 'art_name' => '', 'uom' => 'Piece', 'stock_qty' => '2500', 'shade' => ''),
            697 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => 'All', 'mr_order_no' => 'All', 'mr_po_no' => 'All', 'item_name' => 'POLY BAG', 'clr_name' => '', 'size' => '17"X28"+3.P', 'art_name' => '', 'uom' => 'Piece', 'stock_qty' => '1000', 'shade' => ''),
            698 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => 'All', 'mr_order_no' => 'All', 'mr_po_no' => 'All', 'item_name' => 'POLY BAG', 'clr_name' => '', 'size' => '15"X24"+3.P', 'art_name' => '', 'uom' => 'Piece', 'stock_qty' => '1000', 'shade' => ''),
            699 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => 'All', 'mr_order_no' => 'All', 'mr_po_no' => 'All', 'item_name' => 'POLY BAG', 'clr_name' => '', 'size' => '18"X20"+3.P', 'art_name' => '', 'uom' => 'Piece', 'stock_qty' => '1000', 'shade' => ''),
            700 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => 'All', 'mr_order_no' => 'All', 'mr_po_no' => 'All', 'item_name' => 'POLY BAG', 'clr_name' => '', 'size' => '15"X25"+3.P', 'art_name' => '', 'uom' => 'Piece', 'stock_qty' => '600', 'shade' => ''),
            701 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => 'All', 'mr_order_no' => 'All', 'mr_po_no' => 'All', 'item_name' => 'POLY BAG', 'clr_name' => '', 'size' => '16.5"X25.5"+3.P', 'art_name' => '', 'uom' => 'Piece', 'stock_qty' => '600', 'shade' => ''),
            702 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => 'All', 'mr_order_no' => 'All', 'mr_po_no' => 'All', 'item_name' => 'PLASTIC STAPLE', 'clr_name' => '', 'size' => '', 'art_name' => '', 'uom' => 'Roll', 'stock_qty' => '50', 'shade' => ''),
            703 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => 'All', 'mr_order_no' => 'All', 'mr_po_no' => 'All', 'item_name' => 'TAG PIN-65 MM', 'clr_name' => '', 'size' => '', 'art_name' => '', 'uom' => 'BOX', 'stock_qty' => '17', 'shade' => ''),
            704 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => 'All', 'mr_order_no' => 'All', 'mr_po_no' => 'All', 'item_name' => 'TAG PIN-25 MM', 'clr_name' => '', 'size' => '', 'art_name' => '', 'uom' => 'BOX', 'stock_qty' => '80', 'shade' => ''),
            705 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => 'All', 'mr_order_no' => 'All', 'mr_po_no' => 'All', 'item_name' => 'LOCK TAG PIN', 'clr_name' => '', 'size' => '', 'art_name' => 'S110328', 'uom' => 'Piece', 'stock_qty' => '390000', 'shade' => ''),
            706 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => 'All', 'mr_order_no' => 'All', 'mr_po_no' => 'All', 'item_name' => 'LOCK TAG PIN', 'clr_name' => '', 'size' => '', 'art_name' => 'S80837', 'uom' => 'Piece', 'stock_qty' => '85000', 'shade' => ''),
            707 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => 'All', 'mr_order_no' => 'All', 'mr_po_no' => 'All', 'item_name' => 'FOB STICKER', 'clr_name' => '', 'size' => '', 'art_name' => '', 'uom' => 'Piece', 'stock_qty' => '25000', 'shade' => ''),
            708 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => 'All', 'mr_order_no' => 'All', 'mr_po_no' => 'All', 'item_name' => 'Q-LOOP/INTERLILING', 'clr_name' => '', 'size' => '15/16"-4.MILL', 'art_name' => 'S6385', 'uom' => 'Yard', 'stock_qty' => '78000', 'shade' => ''),
            709 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => 'All', 'mr_order_no' => 'All', 'mr_po_no' => 'All', 'item_name' => 'Q-LOOP/INTERLILING', 'clr_name' => '', 'size' => '21/16"-3.MILL', 'art_name' => 'S6385', 'uom' => 'Yard', 'stock_qty' => '51500', 'shade' => ''),
            710 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => 'All', 'mr_order_no' => 'All', 'mr_po_no' => 'All', 'item_name' => 'Q-LOOP/INTERLILING', 'clr_name' => '', 'size' => '15/16"-2.MILL', 'art_name' => 'S6385', 'uom' => 'Yard', 'stock_qty' => '116000', 'shade' => ''),
            711 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => 'All', 'mr_order_no' => 'All', 'mr_po_no' => 'All', 'item_name' => 'Q-LOOP/INTERLILING', 'clr_name' => '', 'size' => '7/16', 'art_name' => '124', 'uom' => 'Yard', 'stock_qty' => '45300', 'shade' => ''),
            712 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => 'All', 'mr_order_no' => 'All', 'mr_po_no' => 'All', 'item_name' => 'Q-LOOP/INTERLILING', 'clr_name' => '', 'size' => '5/16', 'art_name' => 'I-212', 'uom' => 'Yard', 'stock_qty' => '30000', 'shade' => ''),
            713 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => 'All', 'mr_order_no' => 'All', 'mr_po_no' => 'All', 'item_name' => 'Q-LOOP/INTERLILING', 'clr_name' => '', 'size' => '', 'art_name' => 'S75611(RUBER TAPE)', 'uom' => 'Yard', 'stock_qty' => '129000', 'shade' => ''),
            714 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => 'All', 'mr_order_no' => 'All', 'mr_po_no' => 'All', 'item_name' => 'Q-LOOP/INTERLILING', 'clr_name' => '', 'size' => '', 'art_name' => 'INTER LILING(105)', 'uom' => 'Yard', 'stock_qty' => '133200', 'shade' => ''),
            715 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => 'All', 'mr_order_no' => 'All', 'mr_po_no' => 'All', 'item_name' => 'Q-LOOP/INTERLILING', 'clr_name' => '', 'size' => '', 'art_name' => '11/16"', 'uom' => 'Yard', 'stock_qty' => '8200', 'shade' => ''),
            716 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => 'All', 'mr_order_no' => 'All', 'mr_po_no' => 'All', 'item_name' => 'Shrinkage Label', 'clr_name' => '', 'size' => 'SG-1', 'art_name' => '', 'uom' => 'Roll', 'stock_qty' => '24', 'shade' => ''),
            717 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => 'All', 'mr_order_no' => 'All', 'mr_po_no' => 'All', 'item_name' => 'Shrinkage Label', 'clr_name' => '', 'size' => 'SG-2', 'art_name' => '', 'uom' => 'Roll', 'stock_qty' => '9', 'shade' => ''),
            718 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => 'All', 'mr_order_no' => 'All', 'mr_po_no' => 'All', 'item_name' => 'Shrinkage Label', 'clr_name' => '', 'size' => 'SG-3', 'art_name' => '', 'uom' => 'Roll', 'stock_qty' => '9', 'shade' => ''),
            719 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => 'All', 'mr_order_no' => 'All', 'mr_po_no' => 'All', 'item_name' => 'Shrinkage Label', 'clr_name' => '', 'size' => 'SG-4', 'art_name' => '', 'uom' => 'Roll', 'stock_qty' => '20', 'shade' => ''),
            720 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => 'All', 'mr_order_no' => 'All', 'mr_po_no' => 'All', 'item_name' => 'Shrinkage Label', 'clr_name' => '', 'size' => 'SG-5', 'art_name' => '', 'uom' => 'Roll', 'stock_qty' => '21', 'shade' => ''),
            721 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => 'All', 'mr_order_no' => 'All', 'mr_po_no' => 'All', 'item_name' => 'Shrinkage Label', 'clr_name' => '', 'size' => 'SG-6', 'art_name' => '', 'uom' => 'Roll', 'stock_qty' => '27', 'shade' => ''),
            722 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => 'All', 'mr_order_no' => 'All', 'mr_po_no' => 'All', 'item_name' => 'Shrinkage Label', 'clr_name' => '', 'size' => 'SG-7', 'art_name' => '', 'uom' => 'Roll', 'stock_qty' => '14', 'shade' => ''),
            723 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => 'All', 'mr_order_no' => 'All', 'mr_po_no' => 'All', 'item_name' => 'Shrinkage Label', 'clr_name' => '', 'size' => 'SG-8', 'art_name' => '', 'uom' => 'Roll', 'stock_qty' => '35', 'shade' => ''),
            724 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => 'All', 'mr_order_no' => 'All', 'mr_po_no' => 'All', 'item_name' => 'Shrinkage Label', 'clr_name' => '', 'size' => 'SG-9', 'art_name' => '', 'uom' => 'Roll', 'stock_qty' => '33', 'shade' => ''),
            725 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => 'All', 'mr_order_no' => 'All', 'mr_po_no' => 'All', 'item_name' => 'Shrinkage Label', 'clr_name' => '', 'size' => 'SG-10', 'art_name' => '', 'uom' => 'Roll', 'stock_qty' => '37', 'shade' => ''),
            726 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => 'All', 'mr_order_no' => 'All', 'mr_po_no' => 'All', 'item_name' => 'Shrinkage Label', 'clr_name' => '', 'size' => 'SG-11', 'art_name' => '', 'uom' => 'Roll', 'stock_qty' => '2', 'shade' => ''),
            727 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => 'All', 'mr_order_no' => 'All', 'mr_po_no' => 'All', 'item_name' => 'Shrinkage Label', 'clr_name' => '', 'size' => 'SG-12', 'art_name' => '', 'uom' => 'Roll', 'stock_qty' => '10', 'shade' => ''),
            728 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => 'All', 'mr_order_no' => 'All', 'mr_po_no' => 'All', 'item_name' => 'Shrinkage Label', 'clr_name' => '', 'size' => 'SG-14', 'art_name' => '', 'uom' => 'Roll', 'stock_qty' => '30', 'shade' => ''),
            729 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => 'All', 'mr_order_no' => 'All', 'mr_po_no' => 'All', 'item_name' => 'Shrinkage Label', 'clr_name' => '', 'size' => 'SG-15', 'art_name' => '', 'uom' => 'Roll', 'stock_qty' => '22', 'shade' => ''),
            730 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => 'All', 'mr_order_no' => 'All', 'mr_po_no' => 'All', 'item_name' => 'Shrinkage Label', 'clr_name' => '', 'size' => 'SG-16', 'art_name' => '', 'uom' => 'Roll', 'stock_qty' => '26', 'shade' => ''),
            731 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => 'All', 'mr_order_no' => 'All', 'mr_po_no' => 'All', 'item_name' => 'Shrinkage Label', 'clr_name' => '', 'size' => 'SG-17', 'art_name' => '', 'uom' => 'Roll', 'stock_qty' => '17', 'shade' => ''),
            732 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => 'All', 'mr_order_no' => 'All', 'mr_po_no' => 'All', 'item_name' => 'Shrinkage Label', 'clr_name' => '', 'size' => 'SG-18', 'art_name' => '', 'uom' => 'Roll', 'stock_qty' => '47', 'shade' => ''),
            733 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => 'All', 'mr_order_no' => 'All', 'mr_po_no' => 'All', 'item_name' => 'Shrinkage Label', 'clr_name' => '', 'size' => 'SG-19', 'art_name' => '', 'uom' => 'Roll', 'stock_qty' => '12', 'shade' => ''),
            734 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => 'All', 'mr_order_no' => 'All', 'mr_po_no' => 'All', 'item_name' => 'Shrinkage Label', 'clr_name' => '', 'size' => 'SG-20', 'art_name' => '', 'uom' => 'Roll', 'stock_qty' => '38', 'shade' => ''),
            735 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => 'All', 'mr_order_no' => 'All', 'mr_po_no' => 'All', 'item_name' => 'Shrinkage Label', 'clr_name' => '', 'size' => 'SG-21', 'art_name' => '', 'uom' => 'Roll', 'stock_qty' => '30', 'shade' => ''),
            736 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => 'All', 'mr_order_no' => 'All', 'mr_po_no' => 'All', 'item_name' => 'Shrinkage Label', 'clr_name' => '', 'size' => 'SG-22', 'art_name' => '', 'uom' => 'Roll', 'stock_qty' => '39', 'shade' => ''),
            737 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => 'All', 'mr_order_no' => 'All', 'mr_po_no' => 'All', 'item_name' => 'Shrinkage Label', 'clr_name' => '', 'size' => 'SG-23', 'art_name' => '', 'uom' => 'Roll', 'stock_qty' => '40', 'shade' => ''),
            738 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => 'All', 'mr_order_no' => 'All', 'mr_po_no' => 'All', 'item_name' => 'Shrinkage Label', 'clr_name' => '', 'size' => 'SG-24', 'art_name' => '', 'uom' => 'Roll', 'stock_qty' => '36', 'shade' => ''),
            739 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => 'All', 'mr_order_no' => 'All', 'mr_po_no' => 'All', 'item_name' => 'Shrinkage Label', 'clr_name' => '', 'size' => 'SG-25', 'art_name' => '', 'uom' => 'Roll', 'stock_qty' => '26', 'shade' => ''),
            740 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => 'All', 'mr_order_no' => 'All', 'mr_po_no' => 'All', 'item_name' => 'Shrinkage Label', 'clr_name' => '', 'size' => 'SG-26', 'art_name' => '', 'uom' => 'Roll', 'stock_qty' => '37', 'shade' => ''),
            741 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => 'All', 'mr_order_no' => 'All', 'mr_po_no' => 'All', 'item_name' => 'Shrinkage Label', 'clr_name' => '', 'size' => 'SG-27', 'art_name' => '', 'uom' => 'Roll', 'stock_qty' => '24', 'shade' => ''),
            742 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => 'All', 'mr_order_no' => 'All', 'mr_po_no' => 'All', 'item_name' => 'Shrinkage Label', 'clr_name' => '', 'size' => 'SG-28', 'art_name' => '', 'uom' => 'Roll', 'stock_qty' => '23', 'shade' => ''),
            743 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => 'All', 'mr_order_no' => 'All', 'mr_po_no' => 'All', 'item_name' => 'Shrinkage Label', 'clr_name' => '', 'size' => 'SG-29', 'art_name' => '', 'uom' => 'Roll', 'stock_qty' => '32', 'shade' => ''),
            744 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => 'All', 'mr_order_no' => 'All', 'mr_po_no' => 'All', 'item_name' => 'Shrinkage Label', 'clr_name' => '', 'size' => 'SG-30', 'art_name' => '', 'uom' => 'Roll', 'stock_qty' => '43', 'shade' => ''),
            745 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => 'All', 'mr_order_no' => 'All', 'mr_po_no' => 'All', 'item_name' => 'Shrinkage Label', 'clr_name' => '', 'size' => 'SG-31', 'art_name' => '', 'uom' => 'Roll', 'stock_qty' => '26', 'shade' => ''),
            746 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => 'All', 'mr_order_no' => 'All', 'mr_po_no' => 'All', 'item_name' => 'Shrinkage Label', 'clr_name' => '', 'size' => 'SG-32', 'art_name' => '', 'uom' => 'Roll', 'stock_qty' => '18', 'shade' => ''),
            747 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => 'All', 'mr_order_no' => 'All', 'mr_po_no' => 'All', 'item_name' => 'Shrinkage Label', 'clr_name' => '', 'size' => 'SG-33', 'art_name' => '', 'uom' => 'Roll', 'stock_qty' => '5', 'shade' => ''),
            748 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => 'All', 'mr_order_no' => 'All', 'mr_po_no' => 'All', 'item_name' => 'Shrinkage Label', 'clr_name' => '', 'size' => 'SG-34', 'art_name' => '', 'uom' => 'Roll', 'stock_qty' => '18', 'shade' => ''),
            749 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => 'All', 'mr_order_no' => 'All', 'mr_po_no' => 'All', 'item_name' => 'Shrinkage Label', 'clr_name' => '', 'size' => 'SG-35', 'art_name' => '', 'uom' => 'Roll', 'stock_qty' => '34', 'shade' => ''),
            750 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => 'All', 'mr_order_no' => 'All', 'mr_po_no' => 'All', 'item_name' => 'Shrinkage Label', 'clr_name' => '', 'size' => 'SG-36', 'art_name' => '', 'uom' => 'Roll', 'stock_qty' => '44', 'shade' => ''),
            751 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => 'All', 'mr_order_no' => 'All', 'mr_po_no' => 'All', 'item_name' => 'Shrinkage Label', 'clr_name' => '', 'size' => 'SG-37', 'art_name' => '', 'uom' => 'Roll', 'stock_qty' => '43', 'shade' => ''),
            752 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => 'All', 'mr_order_no' => 'All', 'mr_po_no' => 'All', 'item_name' => 'Shrinkage Label', 'clr_name' => '', 'size' => 'SG-38', 'art_name' => '', 'uom' => 'Roll', 'stock_qty' => '11', 'shade' => ''),
            753 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => 'All', 'mr_order_no' => 'All', 'mr_po_no' => 'All', 'item_name' => 'Shrinkage Label', 'clr_name' => '', 'size' => 'SG-39', 'art_name' => '', 'uom' => 'Roll', 'stock_qty' => '7', 'shade' => ''),
            754 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => 'All', 'mr_order_no' => 'All', 'mr_po_no' => 'All', 'item_name' => 'Shrinkage Label', 'clr_name' => '', 'size' => 'SG-40', 'art_name' => '', 'uom' => 'Roll', 'stock_qty' => '47', 'shade' => ''),
            755 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => 'All', 'mr_order_no' => 'All', 'mr_po_no' => 'All', 'item_name' => 'Shrinkage Label', 'clr_name' => '', 'size' => 'SG-41', 'art_name' => '', 'uom' => 'Roll', 'stock_qty' => '47', 'shade' => ''),
            756 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => 'All', 'mr_order_no' => 'All', 'mr_po_no' => 'All', 'item_name' => 'Shrinkage Label', 'clr_name' => '', 'size' => 'SG-42', 'art_name' => '', 'uom' => 'Roll', 'stock_qty' => '3', 'shade' => ''),
            757 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => 'All', 'mr_order_no' => 'All', 'mr_po_no' => 'All', 'item_name' => 'Shrinkage Label', 'clr_name' => '', 'size' => 'SG-43', 'art_name' => '', 'uom' => 'Roll', 'stock_qty' => '52', 'shade' => ''),
            758 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => 'All', 'mr_order_no' => 'All', 'mr_po_no' => 'All', 'item_name' => 'Shrinkage Label', 'clr_name' => '', 'size' => 'SG-44', 'art_name' => '', 'uom' => 'Roll', 'stock_qty' => '4', 'shade' => ''),
            759 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => 'All', 'mr_order_no' => 'All', 'mr_po_no' => 'All', 'item_name' => 'Shrinkage Label', 'clr_name' => '', 'size' => 'SG-45', 'art_name' => '', 'uom' => 'Roll', 'stock_qty' => '7', 'shade' => ''),
            760 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => 'All', 'mr_order_no' => 'All', 'mr_po_no' => 'All', 'item_name' => 'Shrinkage Label', 'clr_name' => '', 'size' => 'SG-46', 'art_name' => '', 'uom' => 'Roll', 'stock_qty' => '43', 'shade' => ''),
            761 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => 'All', 'mr_order_no' => 'All', 'mr_po_no' => 'All', 'item_name' => 'Shrinkage Label', 'clr_name' => '', 'size' => 'SG-47', 'art_name' => '', 'uom' => 'Roll', 'stock_qty' => '9', 'shade' => ''),
            762 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => 'All', 'mr_order_no' => 'All', 'mr_po_no' => 'All', 'item_name' => 'Shrinkage Label', 'clr_name' => '', 'size' => 'SG-48', 'art_name' => '', 'uom' => 'Roll', 'stock_qty' => '7', 'shade' => ''),
            763 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => 'All', 'mr_order_no' => 'All', 'mr_po_no' => 'All', 'item_name' => 'Shrinkage Label', 'clr_name' => '', 'size' => 'SG-49', 'art_name' => '', 'uom' => 'Roll', 'stock_qty' => '9', 'shade' => ''),
            764 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => 'All', 'mr_order_no' => 'All', 'mr_po_no' => 'All', 'item_name' => 'Shrinkage Label', 'clr_name' => '', 'size' => 'SG-50', 'art_name' => '', 'uom' => 'Roll', 'stock_qty' => '47', 'shade' => ''),
            765 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => 'All', 'mr_order_no' => 'All', 'mr_po_no' => 'All', 'item_name' => 'Shrinkage Label', 'clr_name' => '', 'size' => 'SG-71', 'art_name' => '', 'uom' => 'Roll', 'stock_qty' => '29', 'shade' => ''),
            766 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => 'All', 'mr_order_no' => 'All', 'mr_po_no' => 'All', 'item_name' => 'Shrinkage Label', 'clr_name' => '', 'size' => 'SG-72', 'art_name' => '', 'uom' => 'Roll', 'stock_qty' => '7', 'shade' => ''),
            767 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => 'All', 'mr_order_no' => 'All', 'mr_po_no' => 'All', 'item_name' => 'Shrinkage Label', 'clr_name' => '', 'size' => 'SG-73', 'art_name' => '', 'uom' => 'Roll', 'stock_qty' => '9', 'shade' => ''),
            768 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => 'All', 'mr_order_no' => 'All', 'mr_po_no' => 'All', 'item_name' => 'Shade Label', 'clr_name' => '', 'size' => 'A', 'art_name' => '', 'uom' => 'Roll', 'stock_qty' => '28', 'shade' => ''),
            769 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => 'All', 'mr_order_no' => 'All', 'mr_po_no' => 'All', 'item_name' => 'Shade Label', 'clr_name' => '', 'size' => 'B', 'art_name' => '', 'uom' => 'Roll', 'stock_qty' => '22', 'shade' => ''),
            770 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => 'All', 'mr_order_no' => 'All', 'mr_po_no' => 'All', 'item_name' => 'Shade Label', 'clr_name' => '', 'size' => 'C', 'art_name' => '', 'uom' => 'Roll', 'stock_qty' => '28', 'shade' => ''),
            771 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => 'All', 'mr_order_no' => 'All', 'mr_po_no' => 'All', 'item_name' => 'Shade Label', 'clr_name' => '', 'size' => 'D', 'art_name' => '', 'uom' => 'Roll', 'stock_qty' => '27', 'shade' => ''),
            772 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => 'All', 'mr_order_no' => 'All', 'mr_po_no' => 'All', 'item_name' => 'Shade Label', 'clr_name' => '', 'size' => 'E', 'art_name' => '', 'uom' => 'Roll', 'stock_qty' => '12', 'shade' => ''),
            773 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => 'All', 'mr_order_no' => 'All', 'mr_po_no' => 'All', 'item_name' => 'Shade Label', 'clr_name' => '', 'size' => 'F', 'art_name' => '', 'uom' => 'Roll', 'stock_qty' => '5', 'shade' => ''),
            774 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => 'All', 'mr_order_no' => 'All', 'mr_po_no' => 'All', 'item_name' => 'Shade Label', 'clr_name' => '', 'size' => 'G', 'art_name' => '', 'uom' => 'Roll', 'stock_qty' => '30', 'shade' => ''),
            775 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => 'All', 'mr_order_no' => 'All', 'mr_po_no' => 'All', 'item_name' => 'Shade Label', 'clr_name' => '', 'size' => 'H', 'art_name' => '', 'uom' => 'Roll', 'stock_qty' => '19', 'shade' => ''),
            776 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => 'All', 'mr_order_no' => 'All', 'mr_po_no' => 'All', 'item_name' => 'Shade Label', 'clr_name' => '', 'size' => 'I', 'art_name' => '', 'uom' => 'Roll', 'stock_qty' => '29', 'shade' => ''),
            777 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => 'All', 'mr_order_no' => 'All', 'mr_po_no' => 'All', 'item_name' => 'Shade Label', 'clr_name' => '', 'size' => 'J', 'art_name' => '', 'uom' => 'Roll', 'stock_qty' => '50', 'shade' => ''),
            778 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => 'All', 'mr_order_no' => 'All', 'mr_po_no' => 'All', 'item_name' => 'Shade Label', 'clr_name' => '', 'size' => 'K', 'art_name' => '', 'uom' => 'Roll', 'stock_qty' => '19', 'shade' => ''),
            779 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => 'All', 'mr_order_no' => 'All', 'mr_po_no' => 'All', 'item_name' => 'Shade Label', 'clr_name' => '', 'size' => 'L', 'art_name' => '', 'uom' => 'Roll', 'stock_qty' => '11', 'shade' => ''),
            780 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => 'All', 'mr_order_no' => 'All', 'mr_po_no' => 'All', 'item_name' => 'Shade Label', 'clr_name' => '', 'size' => 'M', 'art_name' => '', 'uom' => 'Roll', 'stock_qty' => '10', 'shade' => ''),
            781 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => 'All', 'mr_order_no' => 'All', 'mr_po_no' => 'All', 'item_name' => 'Shade Label', 'clr_name' => '', 'size' => 'N', 'art_name' => '', 'uom' => 'Roll', 'stock_qty' => '24', 'shade' => ''),
            782 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => 'All', 'mr_order_no' => 'All', 'mr_po_no' => 'All', 'item_name' => 'Shade Label', 'clr_name' => '', 'size' => 'O', 'art_name' => '', 'uom' => 'Roll', 'stock_qty' => '16', 'shade' => ''),
            783 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => 'All', 'mr_order_no' => 'All', 'mr_po_no' => 'All', 'item_name' => 'Shade Label', 'clr_name' => '', 'size' => 'Q', 'art_name' => '', 'uom' => 'Roll', 'stock_qty' => '4', 'shade' => ''),
            784 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => 'All', 'mr_order_no' => 'All', 'mr_po_no' => 'All', 'item_name' => 'Shade Label', 'clr_name' => '', 'size' => 'R', 'art_name' => '', 'uom' => 'Roll', 'stock_qty' => '3', 'shade' => ''),
            785 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => 'All', 'mr_order_no' => 'All', 'mr_po_no' => 'All', 'item_name' => 'Shade Label', 'clr_name' => '', 'size' => 'T', 'art_name' => '', 'uom' => 'Roll', 'stock_qty' => '4', 'shade' => ''),
            786 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => 'All', 'mr_order_no' => 'All', 'mr_po_no' => 'All', 'item_name' => 'Shade Label', 'clr_name' => '', 'size' => 'U', 'art_name' => '', 'uom' => 'Roll', 'stock_qty' => '1', 'shade' => ''),
            787 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => 'All', 'mr_order_no' => 'All', 'mr_po_no' => 'All', 'item_name' => 'Shade Label', 'clr_name' => '', 'size' => 'W', 'art_name' => '', 'uom' => 'Roll', 'stock_qty' => '2', 'shade' => ''),
            788 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => 'All', 'mr_order_no' => 'All', 'mr_po_no' => 'All', 'item_name' => 'LINE LABEL', 'clr_name' => '', 'size' => 'SL-1', 'art_name' => '', 'uom' => 'Roll', 'stock_qty' => '3', 'shade' => ''),
            789 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => 'All', 'mr_order_no' => 'All', 'mr_po_no' => 'All', 'item_name' => 'LINE LABEL', 'clr_name' => '', 'size' => 'SL-2', 'art_name' => '', 'uom' => 'Roll', 'stock_qty' => '62', 'shade' => ''),
            790 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => 'All', 'mr_order_no' => 'All', 'mr_po_no' => 'All', 'item_name' => 'LINE LABEL', 'clr_name' => '', 'size' => 'SL-3', 'art_name' => '', 'uom' => 'Roll', 'stock_qty' => '70', 'shade' => ''),
            791 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => 'All', 'mr_order_no' => 'All', 'mr_po_no' => 'All', 'item_name' => 'LINE LABEL', 'clr_name' => '', 'size' => 'SL-4', 'art_name' => '', 'uom' => 'Roll', 'stock_qty' => '24', 'shade' => ''),
            792 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => 'All', 'mr_order_no' => 'All', 'mr_po_no' => 'All', 'item_name' => 'LINE LABEL', 'clr_name' => '', 'size' => 'SL-5', 'art_name' => '', 'uom' => 'Roll', 'stock_qty' => '40', 'shade' => ''),
            793 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => 'All', 'mr_order_no' => 'All', 'mr_po_no' => 'All', 'item_name' => 'LINE LABEL', 'clr_name' => '', 'size' => 'SL-6', 'art_name' => '', 'uom' => 'Roll', 'stock_qty' => '36', 'shade' => ''),
            794 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => 'All', 'mr_order_no' => 'All', 'mr_po_no' => 'All', 'item_name' => 'LINE LABEL', 'clr_name' => '', 'size' => 'SL-7', 'art_name' => '', 'uom' => 'Roll', 'stock_qty' => '32', 'shade' => ''),
            795 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => 'All', 'mr_order_no' => 'All', 'mr_po_no' => 'All', 'item_name' => 'LINE LABEL', 'clr_name' => '', 'size' => 'SL-8', 'art_name' => '', 'uom' => 'Roll', 'stock_qty' => '17', 'shade' => ''),
            796 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => 'All', 'mr_order_no' => 'All', 'mr_po_no' => 'All', 'item_name' => 'LINE LABEL', 'clr_name' => '', 'size' => 'SL-9', 'art_name' => '', 'uom' => 'Roll', 'stock_qty' => '4', 'shade' => ''),
            797 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => 'All', 'mr_order_no' => 'All', 'mr_po_no' => 'All', 'item_name' => 'LINE LABEL', 'clr_name' => '', 'size' => 'SL-10', 'art_name' => '', 'uom' => 'Roll', 'stock_qty' => '11', 'shade' => ''),
            798 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => 'All', 'mr_order_no' => 'All', 'mr_po_no' => 'All', 'item_name' => 'LINE LABEL', 'clr_name' => '', 'size' => 'SL-11', 'art_name' => '', 'uom' => 'Roll', 'stock_qty' => '10', 'shade' => ''),
            799 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => 'All', 'mr_order_no' => 'All', 'mr_po_no' => 'All', 'item_name' => 'LINE LABEL', 'clr_name' => '', 'size' => 'SL-12', 'art_name' => '', 'uom' => 'Roll', 'stock_qty' => '35', 'shade' => ''),
            800 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => 'All', 'mr_order_no' => 'All', 'mr_po_no' => 'All', 'item_name' => 'LINE LABEL', 'clr_name' => '', 'size' => 'SL-13', 'art_name' => '', 'uom' => 'Roll', 'stock_qty' => '16', 'shade' => ''),
            801 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => 'All', 'mr_order_no' => 'All', 'mr_po_no' => 'All', 'item_name' => 'LINE LABEL', 'clr_name' => '', 'size' => 'SL-14', 'art_name' => '', 'uom' => 'Roll', 'stock_qty' => '20', 'shade' => ''),
            802 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => 'All', 'mr_order_no' => 'All', 'mr_po_no' => 'All', 'item_name' => 'LINE LABEL', 'clr_name' => '', 'size' => 'SL-15', 'art_name' => '', 'uom' => 'Roll', 'stock_qty' => '60', 'shade' => ''),
            803 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => 'All', 'mr_order_no' => 'All', 'mr_po_no' => 'All', 'item_name' => 'LINE LABEL', 'clr_name' => '', 'size' => 'SL-16', 'art_name' => '', 'uom' => 'Roll', 'stock_qty' => '14', 'shade' => ''),
            804 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => 'All', 'mr_order_no' => 'All', 'mr_po_no' => 'All', 'item_name' => 'LINE LABEL', 'clr_name' => '', 'size' => 'SL-17', 'art_name' => '', 'uom' => 'Roll', 'stock_qty' => '20', 'shade' => ''),
            805 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => 'All', 'mr_order_no' => 'All', 'mr_po_no' => 'All', 'item_name' => 'LINE LABEL', 'clr_name' => '', 'size' => 'SL-18', 'art_name' => '', 'uom' => 'Roll', 'stock_qty' => '19', 'shade' => ''),
            806 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => 'All', 'mr_order_no' => 'All', 'mr_po_no' => 'All', 'item_name' => 'LINE LABEL', 'clr_name' => '', 'size' => 'SL-19', 'art_name' => '', 'uom' => 'Roll', 'stock_qty' => '17', 'shade' => ''),
            807 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => 'All', 'mr_order_no' => 'All', 'mr_po_no' => 'All', 'item_name' => 'LINE LABEL', 'clr_name' => '', 'size' => 'SL-20', 'art_name' => '', 'uom' => 'Roll', 'stock_qty' => '69', 'shade' => ''),
            808 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => 'All', 'mr_order_no' => 'All', 'mr_po_no' => 'All', 'item_name' => 'LINE LABEL', 'clr_name' => '', 'size' => 'SL-21', 'art_name' => '', 'uom' => 'Roll', 'stock_qty' => '7', 'shade' => ''),
            809 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => 'All', 'mr_order_no' => 'All', 'mr_po_no' => 'All', 'item_name' => 'LINE LABEL', 'clr_name' => '', 'size' => 'SL-22', 'art_name' => '', 'uom' => 'Roll', 'stock_qty' => '31', 'shade' => ''),
            810 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => 'All', 'mr_order_no' => 'All', 'mr_po_no' => 'All', 'item_name' => 'LINE LABEL', 'clr_name' => '', 'size' => 'SL-23', 'art_name' => '', 'uom' => 'Roll', 'stock_qty' => '45', 'shade' => ''),
            811 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => 'All', 'mr_order_no' => 'All', 'mr_po_no' => 'All', 'item_name' => 'LINE LABEL', 'clr_name' => '', 'size' => 'SL-24', 'art_name' => '', 'uom' => 'Roll', 'stock_qty' => '28', 'shade' => ''),
            812 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => 'All', 'mr_order_no' => 'All', 'mr_po_no' => 'All', 'item_name' => 'LINE LABEL', 'clr_name' => '', 'size' => 'SL-25', 'art_name' => '', 'uom' => 'Roll', 'stock_qty' => '20', 'shade' => ''),
            813 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => 'All', 'mr_order_no' => 'All', 'mr_po_no' => 'All', 'item_name' => 'LINE LABEL', 'clr_name' => '', 'size' => 'SL-26', 'art_name' => '', 'uom' => 'Roll', 'stock_qty' => '3', 'shade' => ''),
            814 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => 'All', 'mr_order_no' => 'All', 'mr_po_no' => 'All', 'item_name' => 'Thread', 'clr_name' => '', 'size' => 'TEX-40', 'art_name' => '', 'uom' => 'Cone', 'stock_qty' => '100.00', 'shade' => '32105'),
            815 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => 'All', 'mr_order_no' => 'All', 'mr_po_no' => 'All', 'item_name' => 'Thread', 'clr_name' => '', 'size' => 'TEX-60', 'art_name' => '', 'uom' => 'Cone', 'stock_qty' => '814.00', 'shade' => '32105'),
            816 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => 'All', 'mr_order_no' => 'All', 'mr_po_no' => 'All', 'item_name' => 'Thread', 'clr_name' => '', 'size' => 'TEX-80', 'art_name' => '', 'uom' => 'Cone', 'stock_qty' => '144.00', 'shade' => '32105'),
            817 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => 'All', 'mr_order_no' => 'All', 'mr_po_no' => 'All', 'item_name' => 'Thread', 'clr_name' => '', 'size' => 'TEX-40', 'art_name' => '', 'uom' => 'Cone', 'stock_qty' => '1880.00', 'shade' => '32001'),
            818 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => 'All', 'mr_order_no' => 'All', 'mr_po_no' => 'All', 'item_name' => 'Thread', 'clr_name' => '', 'size' => 'TEX-40', 'art_name' => '', 'uom' => 'Cone', 'stock_qty' => '500.00', 'shade' => '32002'),
            819 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => 'All', 'mr_order_no' => 'All', 'mr_po_no' => 'All', 'item_name' => 'Thread', 'clr_name' => '', 'size' => 'TEX-60', 'art_name' => '', 'uom' => 'Cone', 'stock_qty' => '1394.00', 'shade' => '32002'),
            820 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => 'All', 'mr_order_no' => 'All', 'mr_po_no' => 'All', 'item_name' => 'Thread', 'clr_name' => '', 'size' => 'TEX-80', 'art_name' => '', 'uom' => 'Cone', 'stock_qty' => '936.00', 'shade' => '32002'),
            821 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => 'All', 'mr_order_no' => 'All', 'mr_po_no' => 'All', 'item_name' => 'Thread', 'clr_name' => '', 'size' => 'TEX-40', 'art_name' => '', 'uom' => 'Cone', 'stock_qty' => '90.00', 'shade' => '32438'),
            822 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => 'All', 'mr_order_no' => 'All', 'mr_po_no' => 'All', 'item_name' => 'Thread', 'clr_name' => '', 'size' => 'TEX-60', 'art_name' => '', 'uom' => 'Cone', 'stock_qty' => '816.00', 'shade' => '32438'),
            823 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => 'All', 'mr_order_no' => 'All', 'mr_po_no' => 'All', 'item_name' => 'Thread', 'clr_name' => '', 'size' => 'TEX-80', 'art_name' => '', 'uom' => 'Cone', 'stock_qty' => '280.00', 'shade' => '32438'),
            824 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => 'All', 'mr_order_no' => 'All', 'mr_po_no' => 'All', 'item_name' => 'Thread', 'clr_name' => '', 'size' => 'TEX-60', 'art_name' => '', 'uom' => 'Cone', 'stock_qty' => '1770.00', 'shade' => '32557'),
            825 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => 'All', 'mr_order_no' => 'All', 'mr_po_no' => 'All', 'item_name' => 'Thread', 'clr_name' => '', 'size' => 'TEX-80', 'art_name' => '', 'uom' => 'Cone', 'stock_qty' => '98.00', 'shade' => '32557'),
            826 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => 'All', 'mr_order_no' => 'All', 'mr_po_no' => 'All', 'item_name' => 'Thread', 'clr_name' => '', 'size' => 'TEX-120', 'art_name' => '', 'uom' => 'Cone', 'stock_qty' => '640.00', 'shade' => '32557'),
            827 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => 'All', 'mr_order_no' => 'All', 'mr_po_no' => 'All', 'item_name' => 'Thread', 'clr_name' => '', 'size' => 'TEX-60', 'art_name' => '', 'uom' => 'Cone', 'stock_qty' => '240.00', 'shade' => '7227'),
            828 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => 'All', 'mr_order_no' => 'All', 'mr_po_no' => 'All', 'item_name' => 'Thread', 'clr_name' => '', 'size' => 'TEX-60', 'art_name' => '', 'uom' => 'Cone', 'stock_qty' => '850.00', 'shade' => '45750'),
            829 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => 'All', 'mr_order_no' => 'All', 'mr_po_no' => 'All', 'item_name' => 'Thread', 'clr_name' => '', 'size' => 'TEX-80', 'art_name' => '', 'uom' => 'Cone', 'stock_qty' => '190.00', 'shade' => '45750'),
            830 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => 'All', 'mr_order_no' => 'All', 'mr_po_no' => 'All', 'item_name' => 'Thread', 'clr_name' => '', 'size' => 'TEX-120', 'art_name' => '', 'uom' => 'Cone', 'stock_qty' => '400.00', 'shade' => '45750'),
            831 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => 'All', 'mr_order_no' => 'All', 'mr_po_no' => 'All', 'item_name' => 'Thread', 'clr_name' => '', 'size' => 'TEX-60', 'art_name' => '', 'uom' => 'Cone', 'stock_qty' => '400.00', 'shade' => '45961'),
            832 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => 'All', 'mr_order_no' => 'All', 'mr_po_no' => 'All', 'item_name' => 'Thread', 'clr_name' => '', 'size' => 'TEX-105', 'art_name' => '', 'uom' => 'Cone', 'stock_qty' => '250.00', 'shade' => '45961'),
            833 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => 'All', 'mr_order_no' => 'All', 'mr_po_no' => 'All', 'item_name' => 'Thread', 'clr_name' => '', 'size' => 'TEX-40', 'art_name' => '', 'uom' => 'Cone', 'stock_qty' => '70.00', 'shade' => '43230'),
            834 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => 'All', 'mr_order_no' => 'All', 'mr_po_no' => 'All', 'item_name' => 'Thread', 'clr_name' => '', 'size' => 'TEX-60', 'art_name' => '', 'uom' => 'Cone', 'stock_qty' => '240.00', 'shade' => '43230'),
            835 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => 'All', 'mr_order_no' => 'All', 'mr_po_no' => 'All', 'item_name' => 'Thread', 'clr_name' => '', 'size' => 'TEX-80', 'art_name' => '', 'uom' => 'Cone', 'stock_qty' => '280.00', 'shade' => '43230'),
            836 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => 'All', 'mr_order_no' => 'All', 'mr_po_no' => 'All', 'item_name' => 'Thread', 'clr_name' => '', 'size' => 'TEX-60', 'art_name' => '', 'uom' => 'Cone', 'stock_qty' => '90.00', 'shade' => '32363'),
            837 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => 'All', 'mr_order_no' => 'All', 'mr_po_no' => 'All', 'item_name' => 'Thread', 'clr_name' => '', 'size' => 'TEX-80', 'art_name' => '', 'uom' => 'Cone', 'stock_qty' => '48.00', 'shade' => '32363'),
            838 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => 'All', 'mr_order_no' => 'All', 'mr_po_no' => 'All', 'item_name' => 'Thread', 'clr_name' => '', 'size' => 'TEX-40', 'art_name' => '', 'uom' => 'Cone', 'stock_qty' => '400.00', 'shade' => '43889'),
            839 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => 'All', 'mr_order_no' => 'All', 'mr_po_no' => 'All', 'item_name' => 'Thread', 'clr_name' => '', 'size' => 'TEX-60', 'art_name' => '', 'uom' => 'Cone', 'stock_qty' => '200.00', 'shade' => '43889'),
            840 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => 'All', 'mr_order_no' => 'All', 'mr_po_no' => 'All', 'item_name' => 'Thread', 'clr_name' => '', 'size' => 'TEX-60', 'art_name' => '', 'uom' => 'Cone', 'stock_qty' => '140.00', 'shade' => '2750'),
            841 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => 'All', 'mr_order_no' => 'All', 'mr_po_no' => 'All', 'item_name' => 'Thread', 'clr_name' => '', 'size' => 'TEX-40', 'art_name' => '', 'uom' => 'Cone', 'stock_qty' => '200.00', 'shade' => 'N2D42'),
            842 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => 'All', 'mr_order_no' => 'All', 'mr_po_no' => 'All', 'item_name' => 'Thread', 'clr_name' => '', 'size' => 'TEX-60', 'art_name' => '', 'uom' => 'Cone', 'stock_qty' => '300.00', 'shade' => 'N2D42'),
            843 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => 'All', 'mr_order_no' => 'All', 'mr_po_no' => 'All', 'item_name' => 'Thread', 'clr_name' => '', 'size' => 'TEX-60', 'art_name' => '', 'uom' => 'Cone', 'stock_qty' => '676.00', 'shade' => '32087'),
            844 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => 'All', 'mr_order_no' => 'All', 'mr_po_no' => 'All', 'item_name' => 'Thread', 'clr_name' => '', 'size' => 'TEX-120', 'art_name' => '', 'uom' => 'Cone', 'stock_qty' => '500.00', 'shade' => '32087'),
            845 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => 'All', 'mr_order_no' => 'All', 'mr_po_no' => 'All', 'item_name' => 'Thread', 'clr_name' => '', 'size' => 'TEX-40', 'art_name' => '', 'uom' => 'Cone', 'stock_qty' => '150.00', 'shade' => '32003'),
            846 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => 'All', 'mr_order_no' => 'All', 'mr_po_no' => 'All', 'item_name' => 'Thread', 'clr_name' => '', 'size' => 'TEX-60', 'art_name' => '', 'uom' => 'Cone', 'stock_qty' => '850.00', 'shade' => '32003'),
            847 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => 'All', 'mr_order_no' => 'All', 'mr_po_no' => 'All', 'item_name' => 'Thread', 'clr_name' => '', 'size' => 'TEX-80', 'art_name' => '', 'uom' => 'Cone', 'stock_qty' => '288.00', 'shade' => '32003'),
            848 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => 'All', 'mr_order_no' => 'All', 'mr_po_no' => 'All', 'item_name' => 'Thread', 'clr_name' => '', 'size' => 'TEX-120', 'art_name' => '', 'uom' => 'Cone', 'stock_qty' => '410.00', 'shade' => '32003'),
            849 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => 'All', 'mr_order_no' => 'All', 'mr_po_no' => 'All', 'item_name' => 'Thread', 'clr_name' => '', 'size' => 'TEX-60', 'art_name' => '', 'uom' => 'Cone', 'stock_qty' => '800.00', 'shade' => '32012'),
            850 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => 'All', 'mr_order_no' => 'All', 'mr_po_no' => 'All', 'item_name' => 'Thread', 'clr_name' => '', 'size' => 'TEX-80', 'art_name' => '', 'uom' => 'Cone', 'stock_qty' => '160.00', 'shade' => '32012'),
            851 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => 'All', 'mr_order_no' => 'All', 'mr_po_no' => 'All', 'item_name' => 'Thread', 'clr_name' => '', 'size' => 'TEX-60', 'art_name' => '', 'uom' => 'Cone', 'stock_qty' => '400.00', 'shade' => 'ULA94'),
            852 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => 'All', 'mr_order_no' => 'All', 'mr_po_no' => 'All', 'item_name' => 'Thread', 'clr_name' => '', 'size' => 'TEX-80', 'art_name' => '', 'uom' => 'Cone', 'stock_qty' => '50.00', 'shade' => 'ULA94'),
            853 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => 'All', 'mr_order_no' => 'All', 'mr_po_no' => 'All', 'item_name' => 'Thread', 'clr_name' => '', 'size' => 'TEX-40', 'art_name' => '', 'uom' => 'Cone', 'stock_qty' => '200.00', 'shade' => 'PHC67'),
            854 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => 'All', 'mr_order_no' => 'All', 'mr_po_no' => 'All', 'item_name' => 'Thread', 'clr_name' => '', 'size' => 'TEX-105', 'art_name' => '', 'uom' => 'Cone', 'stock_qty' => '180.00', 'shade' => 'PHC67'),
            855 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => 'All', 'mr_order_no' => 'All', 'mr_po_no' => 'All', 'item_name' => 'Thread', 'clr_name' => '', 'size' => 'TEX-40', 'art_name' => '', 'uom' => 'Cone', 'stock_qty' => '420.00', 'shade' => '45968'),
            856 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => 'All', 'mr_order_no' => 'All', 'mr_po_no' => 'All', 'item_name' => 'Thread', 'clr_name' => '', 'size' => 'TEX-60', 'art_name' => '', 'uom' => 'Cone', 'stock_qty' => '70.00', 'shade' => '45968'),
            857 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => 'All', 'mr_order_no' => 'All', 'mr_po_no' => 'All', 'item_name' => 'Thread', 'clr_name' => '', 'size' => 'TEX-80', 'art_name' => '', 'uom' => 'Cone', 'stock_qty' => '80.00', 'shade' => '45968'),
            858 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => 'All', 'mr_order_no' => 'All', 'mr_po_no' => 'All', 'item_name' => 'Thread', 'clr_name' => '', 'size' => 'TEX-60', 'art_name' => '', 'uom' => 'Cone', 'stock_qty' => '1000.00', 'shade' => '32168'),
            859 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => 'All', 'mr_order_no' => 'All', 'mr_po_no' => 'All', 'item_name' => 'Thread', 'clr_name' => '', 'size' => 'TEX-80', 'art_name' => '', 'uom' => 'Cone', 'stock_qty' => '40.00', 'shade' => '32168'),
            860 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => 'All', 'mr_order_no' => 'All', 'mr_po_no' => 'All', 'item_name' => 'Thread', 'clr_name' => '', 'size' => 'TEX-40', 'art_name' => '', 'uom' => 'Cone', 'stock_qty' => '350.00', 'shade' => '32021'),
            861 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => 'All', 'mr_order_no' => 'All', 'mr_po_no' => 'All', 'item_name' => 'Thread', 'clr_name' => '', 'size' => 'TEX-60', 'art_name' => '', 'uom' => 'Cone', 'stock_qty' => '48.00', 'shade' => '32021'),
            862 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => 'All', 'mr_order_no' => 'All', 'mr_po_no' => 'All', 'item_name' => 'Thread', 'clr_name' => '', 'size' => 'TEX-80', 'art_name' => '', 'uom' => 'Cone', 'stock_qty' => '85.00', 'shade' => '32021'),
            863 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => 'All', 'mr_order_no' => 'All', 'mr_po_no' => 'All', 'item_name' => 'Thread', 'clr_name' => '', 'size' => 'TEX-105', 'art_name' => '', 'uom' => 'Cone', 'stock_qty' => '350.00', 'shade' => '32021'),
            864 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => 'All', 'mr_order_no' => 'All', 'mr_po_no' => 'All', 'item_name' => 'Thread', 'clr_name' => '', 'size' => 'TEX-40', 'art_name' => '', 'uom' => 'Cone', 'stock_qty' => '320.00', 'shade' => 'MDF95'),
            865 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => 'All', 'mr_order_no' => 'All', 'mr_po_no' => 'All', 'item_name' => 'Thread', 'clr_name' => '', 'size' => 'TEX-80', 'art_name' => '', 'uom' => 'Cone', 'stock_qty' => '850.00', 'shade' => 'MDF95'),
            866 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => 'All', 'mr_order_no' => 'All', 'mr_po_no' => 'All', 'item_name' => 'Thread', 'clr_name' => '', 'size' => 'TEX-105', 'art_name' => '', 'uom' => 'Cone', 'stock_qty' => '330.00', 'shade' => '32019'),
            867 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => 'All', 'mr_order_no' => 'All', 'mr_po_no' => 'All', 'item_name' => 'Thread', 'clr_name' => '', 'size' => 'TEX-105', 'art_name' => '', 'uom' => 'Cone', 'stock_qty' => '230.00', 'shade' => '32619'),
            868 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => 'All', 'mr_order_no' => 'All', 'mr_po_no' => 'All', 'item_name' => 'Thread', 'clr_name' => '', 'size' => 'TEX-60', 'art_name' => '', 'uom' => 'Cone', 'stock_qty' => '90.00', 'shade' => '32083'),
            869 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => 'All', 'mr_order_no' => 'All', 'mr_po_no' => 'All', 'item_name' => 'Thread', 'clr_name' => '', 'size' => 'TEX-80', 'art_name' => '', 'uom' => 'Cone', 'stock_qty' => '180.00', 'shade' => '32083'),
            870 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => 'All', 'mr_order_no' => 'All', 'mr_po_no' => 'All', 'item_name' => 'Thread', 'clr_name' => '', 'size' => 'TEX-40', 'art_name' => '', 'uom' => 'Cone', 'stock_qty' => '200.00', 'shade' => 'NHF40'),
            871 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => 'All', 'mr_order_no' => 'All', 'mr_po_no' => 'All', 'item_name' => 'Thread', 'clr_name' => '', 'size' => 'TEX-60', 'art_name' => '', 'uom' => 'Cone', 'stock_qty' => '140.00', 'shade' => 'NHF40'),
            872 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => 'All', 'mr_order_no' => 'All', 'mr_po_no' => 'All', 'item_name' => 'Thread', 'clr_name' => '', 'size' => 'TEX-80', 'art_name' => '', 'uom' => 'Cone', 'stock_qty' => '90.00', 'shade' => 'NHF40'),
            873 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => 'All', 'mr_order_no' => 'All', 'mr_po_no' => 'All', 'item_name' => 'Thread', 'clr_name' => '', 'size' => 'TEX-40', 'art_name' => '', 'uom' => 'Cone', 'stock_qty' => '270.00', 'shade' => '32705'),
            874 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => 'All', 'mr_order_no' => 'All', 'mr_po_no' => 'All', 'item_name' => 'Thread', 'clr_name' => '', 'size' => 'TEX-60', 'art_name' => '', 'uom' => 'Cone', 'stock_qty' => '140.00', 'shade' => '32705'),
            875 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => 'All', 'mr_order_no' => 'All', 'mr_po_no' => 'All', 'item_name' => 'Thread', 'clr_name' => '', 'size' => 'TEX-80', 'art_name' => '', 'uom' => 'Cone', 'stock_qty' => '40.00', 'shade' => '32705'),
            876 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => 'All', 'mr_order_no' => 'All', 'mr_po_no' => 'All', 'item_name' => 'Thread', 'clr_name' => '', 'size' => 'TEX-40', 'art_name' => '', 'uom' => 'Cone', 'stock_qty' => '480.00', 'shade' => 'A5941'),
            877 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => 'All', 'mr_order_no' => 'All', 'mr_po_no' => 'All', 'item_name' => 'Thread', 'clr_name' => '', 'size' => 'TEX-60', 'art_name' => '', 'uom' => 'Cone', 'stock_qty' => '180.00', 'shade' => 'A5941'),
            878 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => 'All', 'mr_order_no' => 'All', 'mr_po_no' => 'All', 'item_name' => 'Thread', 'clr_name' => '', 'size' => 'TEX-80', 'art_name' => '', 'uom' => 'Cone', 'stock_qty' => '80.00', 'shade' => 'A5941'),
            879 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => 'All', 'mr_order_no' => 'All', 'mr_po_no' => 'All', 'item_name' => 'Thread', 'clr_name' => '', 'size' => 'TEX-105', 'art_name' => '', 'uom' => 'Cone', 'stock_qty' => '570.00', 'shade' => 'A5941'),
            880 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => 'All', 'mr_order_no' => 'All', 'mr_po_no' => 'All', 'item_name' => 'Thread', 'clr_name' => '', 'size' => 'TEX-120', 'art_name' => '', 'uom' => 'Cone', 'stock_qty' => '70.00', 'shade' => 'A5941'),
            881 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => 'All', 'mr_order_no' => 'All', 'mr_po_no' => 'All', 'item_name' => 'Thread', 'clr_name' => '', 'size' => 'TEX-270', 'art_name' => '', 'uom' => 'Cone', 'stock_qty' => '30.00', 'shade' => 'A5941'),
            882 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => 'All', 'mr_order_no' => 'All', 'mr_po_no' => 'All', 'item_name' => 'Thread', 'clr_name' => '', 'size' => 'TEX-40', 'art_name' => '', 'uom' => 'Cone', 'stock_qty' => '70.00', 'shade' => '43206'),
            883 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => 'All', 'mr_order_no' => 'All', 'mr_po_no' => 'All', 'item_name' => 'Thread', 'clr_name' => '', 'size' => 'TEX-80', 'art_name' => '', 'uom' => 'Cone', 'stock_qty' => '96.00', 'shade' => '43206'),
            884 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => 'All', 'mr_order_no' => 'All', 'mr_po_no' => 'All', 'item_name' => 'Thread', 'clr_name' => '', 'size' => 'TEX-40', 'art_name' => '', 'uom' => 'Cone', 'stock_qty' => '250.00', 'shade' => '8639'),
            885 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => 'All', 'mr_order_no' => 'All', 'mr_po_no' => 'All', 'item_name' => 'Thread', 'clr_name' => '', 'size' => 'TEX-60', 'art_name' => '', 'uom' => 'Cone', 'stock_qty' => '280.00', 'shade' => '8639'),
            886 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => 'All', 'mr_order_no' => 'All', 'mr_po_no' => 'All', 'item_name' => 'Thread', 'clr_name' => '', 'size' => 'TEX-80', 'art_name' => '', 'uom' => 'Cone', 'stock_qty' => '1800.00', 'shade' => '8639'),
            887 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => 'All', 'mr_order_no' => 'All', 'mr_po_no' => 'All', 'item_name' => 'Thread', 'clr_name' => '', 'size' => 'TEX-105', 'art_name' => '', 'uom' => 'Cone', 'stock_qty' => '1200.00', 'shade' => '8639'),
            888 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => 'All', 'mr_order_no' => 'All', 'mr_po_no' => 'All', 'item_name' => 'Thread', 'clr_name' => '', 'size' => 'TEX-120', 'art_name' => '', 'uom' => 'Cone', 'stock_qty' => '90.00', 'shade' => '8639'),
            889 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => 'All', 'mr_order_no' => 'All', 'mr_po_no' => 'All', 'item_name' => 'Thread', 'clr_name' => '', 'size' => 'TEX-60', 'art_name' => '', 'uom' => 'Cone', 'stock_qty' => '280.00', 'shade' => '9954'),
            890 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => 'All', 'mr_order_no' => 'All', 'mr_po_no' => 'All', 'item_name' => 'Thread', 'clr_name' => '', 'size' => 'TEX-60', 'art_name' => '', 'uom' => 'Cone', 'stock_qty' => '350.00', 'shade' => 'NG110'),
            891 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => 'All', 'mr_order_no' => 'All', 'mr_po_no' => 'All', 'item_name' => 'Thread', 'clr_name' => '', 'size' => 'TEX-80', 'art_name' => '', 'uom' => 'Cone', 'stock_qty' => '192.00', 'shade' => 'NG110'),
            892 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => 'All', 'mr_order_no' => 'All', 'mr_po_no' => 'All', 'item_name' => 'Thread', 'clr_name' => '', 'size' => 'TEX-105', 'art_name' => '', 'uom' => 'Cone', 'stock_qty' => '80.00', 'shade' => 'NG110'),
            893 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => 'All', 'mr_order_no' => 'All', 'mr_po_no' => 'All', 'item_name' => 'Thread', 'clr_name' => '', 'size' => 'TEX-40', 'art_name' => '', 'uom' => 'Cone', 'stock_qty' => '80.00', 'shade' => 'JK114'),
            894 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => 'All', 'mr_order_no' => 'All', 'mr_po_no' => 'All', 'item_name' => 'Thread', 'clr_name' => '', 'size' => 'TEX-60', 'art_name' => '', 'uom' => 'Cone', 'stock_qty' => '990.00', 'shade' => 'JK114'),
            895 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => 'All', 'mr_order_no' => 'All', 'mr_po_no' => 'All', 'item_name' => 'Thread', 'clr_name' => '', 'size' => 'TEX-80', 'art_name' => '', 'uom' => 'Cone', 'stock_qty' => '160.00', 'shade' => 'JK114'),
            896 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => 'All', 'mr_order_no' => 'All', 'mr_po_no' => 'All', 'item_name' => 'Thread', 'clr_name' => '', 'size' => 'TEX-105', 'art_name' => '', 'uom' => 'Cone', 'stock_qty' => '80.00', 'shade' => 'JK114'),
            897 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => 'All', 'mr_order_no' => 'All', 'mr_po_no' => 'All', 'item_name' => 'Thread', 'clr_name' => '', 'size' => 'TEX-60', 'art_name' => '', 'uom' => 'Cone', 'stock_qty' => '560.00', 'shade' => '9936'),
            898 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => 'All', 'mr_order_no' => 'All', 'mr_po_no' => 'All', 'item_name' => 'Thread', 'clr_name' => '', 'size' => 'TEX-60', 'art_name' => '', 'uom' => 'Cone', 'stock_qty' => '140.00', 'shade' => '32622'),
            899 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => 'All', 'mr_order_no' => 'All', 'mr_po_no' => 'All', 'item_name' => 'Thread', 'clr_name' => '', 'size' => 'TEX-80', 'art_name' => '', 'uom' => 'Cone', 'stock_qty' => '32.00', 'shade' => '32622'),
            900 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => 'All', 'mr_order_no' => 'All', 'mr_po_no' => 'All', 'item_name' => 'Thread', 'clr_name' => '', 'size' => 'TEX-60', 'art_name' => '', 'uom' => 'Cone', 'stock_qty' => '420.00', 'shade' => '38VTC'),
            901 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => 'All', 'mr_order_no' => 'All', 'mr_po_no' => 'All', 'item_name' => 'Thread', 'clr_name' => '', 'size' => 'TEX-80', 'art_name' => '', 'uom' => 'Cone', 'stock_qty' => '32.00', 'shade' => '38VTC'),
            902 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => 'All', 'mr_order_no' => 'All', 'mr_po_no' => 'All', 'item_name' => 'Thread', 'clr_name' => '', 'size' => 'TEX-40', 'art_name' => '', 'uom' => 'Cone', 'stock_qty' => '330.00', 'shade' => '5941'),
            903 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => 'All', 'mr_order_no' => 'All', 'mr_po_no' => 'All', 'item_name' => 'Thread', 'clr_name' => '', 'size' => 'TEX-60', 'art_name' => '', 'uom' => 'Cone', 'stock_qty' => '40.00', 'shade' => '5941'),
            904 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => 'All', 'mr_order_no' => 'All', 'mr_po_no' => 'All', 'item_name' => 'Thread', 'clr_name' => '', 'size' => 'TEX-105', 'art_name' => '', 'uom' => 'Cone', 'stock_qty' => '400.00', 'shade' => '5941'),
            905 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => 'All', 'mr_order_no' => 'All', 'mr_po_no' => 'All', 'item_name' => 'Thread', 'clr_name' => '', 'size' => 'TEX-120', 'art_name' => '', 'uom' => 'Cone', 'stock_qty' => '90.00', 'shade' => '5941'),
            906 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => 'All', 'mr_order_no' => 'All', 'mr_po_no' => 'All', 'item_name' => 'Thread', 'clr_name' => '', 'size' => 'TEX-105', 'art_name' => '', 'uom' => 'Cone', 'stock_qty' => '400.00', 'shade' => 'HE307'),
            907 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => 'All', 'mr_order_no' => 'All', 'mr_po_no' => 'All', 'item_name' => 'Thread', 'clr_name' => '', 'size' => 'TEX-40', 'art_name' => '', 'uom' => 'Cone', 'stock_qty' => '50.00', 'shade' => '35UTC'),
            908 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => 'All', 'mr_order_no' => 'All', 'mr_po_no' => 'All', 'item_name' => 'Thread', 'clr_name' => '', 'size' => 'TEX-60', 'art_name' => '', 'uom' => 'Cone', 'stock_qty' => '260.00', 'shade' => '35UTC'),
            909 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => 'All', 'mr_order_no' => 'All', 'mr_po_no' => 'All', 'item_name' => 'Thread', 'clr_name' => '', 'size' => 'TEX-40', 'art_name' => '', 'uom' => 'Cone', 'stock_qty' => '150.00', 'shade' => '9760'),
            910 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => 'All', 'mr_order_no' => 'All', 'mr_po_no' => 'All', 'item_name' => 'Thread', 'clr_name' => '', 'size' => 'TEX-60', 'art_name' => '', 'uom' => 'Cone', 'stock_qty' => '710.00', 'shade' => '9760'),
            911 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => 'All', 'mr_order_no' => 'All', 'mr_po_no' => 'All', 'item_name' => 'Thread', 'clr_name' => '', 'size' => 'TEX-80', 'art_name' => '', 'uom' => 'Cone', 'stock_qty' => '600.00', 'shade' => '9760'),
            912 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => 'All', 'mr_order_no' => 'All', 'mr_po_no' => 'All', 'item_name' => 'Thread', 'clr_name' => '', 'size' => 'TEX-40', 'art_name' => '', 'uom' => 'Cone', 'stock_qty' => '100.00', 'shade' => 'GE202'),
            913 => array('hr_unit_id' => '1', 'category' => '2', 'mr_buyer_id' => '68', 'mr_style_no' => 'All', 'mr_order_no' => 'All', 'mr_po_no' => 'All', 'item_name' => 'Thread', 'clr_name' => '', 'size' => 'TEX-80', 'art_name' => '', 'uom' => 'Cone', 'stock_qty' => '32.00', 'shade' => 'GE202'),
        );
        // dd($data);
        $issueData = [];
        $insert = [];
        $update = [];
        foreach ($data as $key => $value) {
            $checkStock = null;
            $value['unit_price'] = 0;
            $art = !isset($value['art_name']) || $value['art_name'] == ''?'NA':$value['art_name'];
            $clr = $value['clr_name'] == ''?'NA':$value['clr_name'];
            $size = !isset($value['size']) || $value['size'] == ''?'NA':$value['size'];
            $value['mr_order_no'] = !isset($value['mr_order_no'])?null:$value['mr_order_no'];
            $ordNo = !isset($value['mr_order_no'])?'-':$value['mr_order_no'];
            $value['group'] = $value['category'].$value['hr_unit_id'].$value['mr_buyer_id'].$value['mr_style_no'].$ordNo.$value['item_name'].$value['uom'].$value['unit_price'].$art.$clr.$size;
            $value['group'] = strtolower(str_replace(["\n", ' ', '-', "'", '"'], '', $value['group']));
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
        // dd($insert, $update);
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
                $value['unit_price'] = 0;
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
                DB::table('st_dir_machinary_stock')->insertOrIgnore(collect($n)->toArray());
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

    public function dailyProdUpdate($value='')
    {
        $data = [];
        
        $dailyProd = DB::table('daily_productions as d')
            ->select('d.id', 'd.po_id', 'p.po_no', 'd.prod_date', 'd.clr_qty', 'd.clr_id', 'c.clr_name', 'l.hr_line_name')
            ->leftJoin('mr_purchase_order as p', 'd.po_id', 'p.po_id')
            ->leftJoin('pt_sewing_daily_line_targets as pt', 'd.pt_daily_line_target_id', 'pt.id')
            ->leftJoin ('mr_material_color as c', 'd.clr_id', 'c.clr_id')
            ->leftJoin ('hr_line as l', 'pt.hr_line_id', 'l.hr_line_id')
           
            ->where('d.mr_operation_type_id', 2)
            ->where('d.status', 'Out')
            ->where('d.prod_unit_id', 2)
            ->get();
        $ids = [];
        foreach ($data as $key => $value) {
            $prod = collect($dailyProd)->where('hr_line_name', $value['line'])->where('po_no', $value['po'])->where('clr_name', $value['clr'])->where('clr_qty', $value['qty'])->sortByDesc('prod_date')->first();
            if(!isset($prod->id)){
                // dump($prod, $value);
            }else{
                $ids[] = $prod->id;
            }
        }
        DB::table('daily_productions')
            ->whereIn('id', $ids)
            ->update(['out_status'=>1, 'updated_by' => 41]);
        // dd("HI");
        dd($ids);
        
    }

    public function attUploadBaseOnOtHour($value='')
    {
        $date = date('Y-m-d', strtotime('2023-11-03'));
        $data = [];
        $insert = [];
        $insertExcel = [];
        foreach ($data as $key => $value) {
            $in_date = $date;
            // $inTime = $date.' 08:00:00';
            // $in_time = Carbon::parse($inTime)->subSeconds(rand(0,539))->format('Y-m-d H:i:s');
            // $outTime = Carbon::parse($inTime)->addHours($value['hour'])->addMinutes($value['minute'])->format('Y-m-d H:i:s');
            $otHour = $value['ot_hour_clock'];
            if($value['ot_hour_clock'] != '0' && isset(explode(':', $value['ot_hour_clock'])[1])) {
                list($hours, $minutes) = explode(':', $value['ot_hour_clock']);
                $otHour = number_format($hours + ($minutes / 60), 2,'.','');
            }
            // dd($otHour, $value);
            // dd($in_time, $outTime, $value);
            $insert[] = [
                'as_id' => $value['as_id'],
                'in_date' => $value['in_date'],
                'in_time' => $value['in_time'],
                'out_time' => date('Y-m-d H:i:s', strtotime($value['out_time'])),
                'hr_shift_code' => 'GG1',
                'remarks' => 'BM',
                'ot_hour' => $otHour,
                'late_status' => 0,
                'in_unit' => 1,
                'out_unit' => 1,
                'break_minute' => $value['break']??0,
                'shift_start' => '2023-11-03 08:00:00',
                'shift_end' => '2023-11-03 16:30:00',
                'night_flag' => 0,
                'created_by' => 41,
            ];
            /*$insertExcel[] = [
                'as_id' => $value['as_id'],
                'associate_id' => $value['associate_id'],
                'in_date' => $in_date,
                'in_time' => $in_time,
                'out_time' => $outTime,
                'hr_shift_code' => 'GG1',
                'remarks' => 'BM',
                'ot_hour_clock' => $value['hour_ot'],
                'ot_hour_number' => $otHour,
                'late_status' => 1,
                'in_unit' => 1,
                'out_unit' => 1,
                'break_minute' => $value['break']??0,
                'shift_start' => '2023-11-03 08:00:00',
                'shift_end' => '2023-11-03 16:30:00',
                'night_flag' => 0,
                'created_by' => 41,
            ];*/
        }
        // return (new FastExcel(collect($insertExcel)))->download('att-excel-2023-11-03.xlsx');
        DB::table('hr_attendance_mbm')->insert($insert);
        dd($insert);
    }

    public function ptSewingUpdate($value='')
    {
        $dates = ['2023-12-02','2023-12-03','2023-12-04'];
        $ptUpdate = [];
        $getLine = line_by_id();
        $d = [];
        foreach ($dates as $key => $date) {
            $getSewing = DB::table('pt_sewing_daily_line_targets')
                ->select('id', 'hr_line_id', 'plan_target', 'production_date')
                ->where('hr_unit_id', 2)
                ->where('production_date', $date)
                ->where('opr_id', 2)
                ->get();
               
            if(count($getSewing) > 0){
                $getLineIds = array_column($getSewing->toArray(), 'hr_line_id');
                $getLinePlan = DB::table('line_loading_plan as p')
                    ->select('p.allocated_qty', 'p.manpower', 'p.line', 'p.order_no', 'p.po_no',
                        'p.line_id')
                    ->where('p.unit_id', 2)
                    ->whereIn('p.line_id', $getLineIds)
                    ->orderBy('p.line', 'asc')
                    ->get();
                $getLineTarget = DB::table('line_loading_plan as p')
                    ->select(DB::raw("SUM(t.plan_target) as plan_target"),
                        'p.line_id')
                    ->leftJoin('line_loading_target as t', 'p.id', 't.line_loading_id')
                    ->where('p.unit_id', 2)
                    ->whereIn('p.line_id', $getLineIds)
                    ->where('t.plan_date', $date)
                    ->orderBy('p.line', 'asc')
                    ->groupBy('p.line_id')
                    ->get()
                    ->keyBy('line_id');
                // dump($getLineTarget);
                $lineWisePlan = collect($getLinePlan)->groupBy('line_id', true)->map(function($q, $lk)use($getLineTarget){
                    $p = (object)[];
                    $p->manpower = $q->where('manpower', '>', 0)->pluck('manpower')->first()??0;
                    $p->plan_target = $getLineTarget[$lk]->plan_target??0;
                    $p->allocated_qty = $q->sum('allocated_qty')??0;
                    return $p;
                });
                // dd($getSewing, $lineWisePlan);
                foreach ($getSewing as $key => $ptSew) {
                    if(isset($lineWisePlan[$ptSew->hr_line_id])){
                        $allocated_qty = $lineWisePlan[$ptSew->hr_line_id]->allocated_qty??0;
                        $plan_target = $lineWisePlan[$ptSew->hr_line_id]->plan_target??0;
                        $manpower = $lineWisePlan[$ptSew->hr_line_id]->manpower??0;
                        if($ptSew->plan_target != $plan_target){
                            $p = [
                                'number_worker' => $manpower,
                                'plan_target' => $plan_target,
                                'allocated_qty' => $allocated_qty,
                                'updated_by' => auth()->user()->id??'',
                                'updated_at' => date('Y-m-d H:i:s'),
                                // 'date' => $ptSew->production_date,
                                // 'line_name' => $getLine[$ptSew->hr_line_id]['hr_line_name']
                            ];
                            $d[] = $p;
                            $ptUpdate[] =
                            [
                                'data' => $p,
                                'keyval' => $ptSew->id
                            ];
                        }
                        
                    }
                }
            }
        }
        // dd($ptUpdate);
        if(count($ptUpdate) > 0){
            $ptChunkUpdate = array_chunk($ptUpdate, 100);
            foreach ($ptChunkUpdate as $key => $u) {
                if(count($u) > 0){
                    (new QueryExtra)
                    ->table('pt_sewing_daily_line_targets')
                    ->whereKey('id')
                    ->bulkup($u);
                }
            }
        }
        return "HI";
    }

    public function recurementMigrate($value='')
    {
        foreach ([17679,17680,17681,17686,17687,17688,17689,17690] as $id) {
            $d = $this->recruit->recruitmentApprovalProcess($id);
        }
        
        return 'hi';
    }

    public function gazetteUpload($value='')
    {
        /*$data = [];

        foreach ($data as $key => $value) {
            DB::table('hr_salary_gazette')->where('associate_id', $value['associate_id'])->update(['new_salary'=>$value['new_salary'], 'new_basic' => $value['new_basic'], 'new_house_rent' => $value['new_house_rent']]);
        }
        return count($data);*/
        $data = [];
        $insert = [];
        foreach ($data as $key => $value) {
            $d = [
                'unit_id' => $value['unit'],
                'associate_id' => $value['id'],
                'yr_mon' => '2023-12',
                'old_designation' => $value['designation'],
                'old_grade' => $value['grade_name'],
                'old_basic' => $value['Basic Salary'],
                'old_house_rent' => $value['House Rent'],
                'old_medical' => $value['Medical'],
                'old_transport' => $value['Transportation'],
                'old_food' => $value['Food'],
                'old_salary' => $value['salary'],
                'new_grade' => $value['New Grade'],
                'new_designation' => $value['New Designation'],
                'new_basic' => $value['NewBasic Salary'],
                'new_house_rent' => $value['NewHouse Rent'],
                'new_medical' => $value['NewMedical'],
                'new_transport' => $value['NewTransportation'],
                'new_food' => $value['NewFood'],
                'new_salary' => $value['Total'],
                'created_at' => date('Y-m-d H:i:s'),
            ];

            $insert[] = $d;
        }
        // dd($insert[0]);
        if(count($insert) > 0){
            $chunk = collect($insert)->chunk(200);
            foreach ($chunk as $key => $n) {        
                DB::table('hr_salary_gazette')->insertOrIgnore(collect($n)->toArray());
            }
        }
        return 'success';

    }

    public function productStatusUpdate($value='')
    {
        $dailyProd = DB::table('daily_productions')
            ->select('id', 'mr_operation_type_id', 'status')
            ->get()
            ->keyBy('id');
        $getProdAction = DB::table('production_output_actions')
            ->select('id', 'daily_production_id')
            ->where('group_key', '!=', 0)
            ->whereNoTNull('group_key')
            ->whereNull('opr_id')
            ->get()
            ->take(6000);
        $x = [];
        $notMacth = [];
        foreach ($getProdAction as $key => $value) {
            $prod = $dailyProd[$value->daily_production_id]??'';
            if($prod != ''){
                $p = [
                    'opr_id' => $prod->mr_operation_type_id,
                    'status' => $prod->status,
                ];
                
                $x[] =
                [
                    'data' => $p,
                    'keyval' => $value->id
                ];
            }else{
                $notMacth[] = $value;
            } 
        }
        $chunked = array_chunk($x, 100);
        // dd($notMacth, $chunked[0]);
        foreach ($chunked as $key => $update) {
            if(count($update) > 0){
                (new QueryExtra)
                ->table('production_output_actions')
                ->whereKey('id')
                ->bulkup($update);
            }
        }
        dd(count($x), $notMacth);

        dd($dailyProd, $getProdAction);

    }

    public function gazetteBenefitUpload($value='')
    {
        $getGazette = DB::table('hr_salary_gazette')->get()->keyBy('associate_id');
        $getBasic = DB::table('hr_as_basic_info as b')
            ->select('ben.ben_id', 'b.associate_id', 'ben.ben_current_salary', 'ben.ben_bank_amount', 'ben.ben_cash_amount', 'ben.ben_food', 'ben.ben_medical', 'ben.ben_transport')
            ->leftJoin('hr_benefits as ben', 'b.associate_id', 'ben.ben_as_id')
            ->whereIn('b.as_status', [1, 6])
            ->where('ben.ben_food', '900')
            // ->whereIn('associate_id', ['23M125249N','23M045089I','23M075306L','23M125238N','23M125253N','23M125261N','23M090099M','23M045090I','23M040013G','23M125251N','23M075308L','23M125252N','23M125250N'])
            // ->where('b.as_ot', 1)
            // ->where('b.associate_id', '20F025017D')
            ->get();
        // dd($getBasic);
        $salaryStructure = salary_breakdown();
        // dd($salaryStructure);
        $x = [];
        foreach ($getBasic as $key => $value) {
            $newGazette = $getGazette[$value->associate_id]??'';
            if($newGazette == ''){
                $newGazette = (object)[];
                $newGazette->new_salary = $value->ben_current_salary;
            }
            if($newGazette != ''){
                $basic = ceil(($newGazette->new_salary-$salaryStructure->other_benefit)/$salaryStructure->basic);
                $houseRent = $newGazette->new_salary - $salaryStructure->other_benefit - $basic;
                $p = [
                    'ben_current_salary' => $newGazette->new_salary,
                    'ben_basic' => $basic,
                    'ben_house_rent' => $houseRent,
                    'ben_medical' => $salaryStructure->medical,
                    'ben_transport' => $salaryStructure->transport,
                    'ben_food' => $salaryStructure->food,
                    // 'as_id' => $value->associate_id,
                ];
                // if($value->ben_cash_amount == 0){
                //     $p['ben_cash_amount'] = 0;
                //     $p['ben_bank_amount'] = $newGazette->new_salary;
                // }else{
                //     $p['ben_cash_amount'] = $newGazette->new_salary;
                //     $p['ben_bank_amount'] = 0;
                // }
                $x[] =
                [
                    'data' => $p,
                    'keyval' => $value->ben_id
                ];
            }else{

            }
        }
        $chunked = array_chunk($x, 100);
        // dd($chunked[0]);
        foreach ($chunked as $key => $update) {
            if(count($update) > 0){
                (new QueryExtra)
                ->table('hr_benefits')
                ->whereKey('ben_id')
                ->bulkup($update);
            }
        }
        dd(count($x));
    }

    public function gradeUpdate($value='')
    {
        $tableName = 'hr_el_payment';
        $getSalary = DB::table($tableName)
            ->select('id', 'designation_id')
            ->whereNull('grade_id')
            ->get()
            ->take(16000);
        // dd($getSalary[0]);
        $x = [];
        $designation = designation_by_id();
        foreach ($getSalary as $key => $value) {
            $gradeId = $designation[$value->designation_id]['grade_id']??0;
            
            $p = [
                'grade_id' => $gradeId,
            ];
            
            $x[] =
            [
                'data' => $p,
                'keyval' => $value->id
            ];
        }
        $chunked = array_chunk($x, 300);
        // dd($chunked[0]);
        foreach ($chunked as $key => $update) {
            if(count($update) > 0){
                (new QueryExtra)
                ->table($tableName)
                ->whereKey('id')
                ->bulkup($update);
            }
        }
        dd(count($x));
    }

    public function designationUpdate($value='')
    {
        $data = [];

        foreach ($data as $key => $value) {
            DB::table('hr_designation')->where('hr_designation_id', $value['designation_id'])->update(['grade_id'=> $value['grade_id'], 'hr_designation_grade'=>$value['new_grade']]);
        }
        return "success";
    }
} 

