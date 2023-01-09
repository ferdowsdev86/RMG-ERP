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
use App\Models\Hr\Leave;
use App\Models\Hr\SalaryAdjustMaster;
use App\Models\Hr\YearlyHolyDay;
use App\Repository\Hr\AttDataProcessRepository;
use App\Repository\Hr\AttendacneSynRepository;
use App\Repository\Hr\AttendanceProcessRepository;
use App\Repository\Hr\LeaveRepository;
use App\Repository\Hr\RecruitmentRepository;
use App\Repository\Hr\SalaryRepository;
use App\Repository\Hr\ShiftRepository;
use Carbon\Carbon;
use DB;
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
        
        // return $this->aqlBillCheck();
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
        $date = '2022-12-';
        $data = [];
        $insert = [];
        $getBill = DB::table('hr_bill')
            ->select(DB::raw("CONCAT(bill_date,as_id) AS asdate"), 'bill_date', 'bill_type')
            ->whereBetween('bill_date', ['2022-12-16', '2022-12-31'])
            ->where('bill_type', 1)
            ->get()
            ->keyBy('asdate')
            ->toArray();
        $start = 16;
        $end = 31;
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
        $date = '2022-12-';
        $data = [];
        $insert = [];
        $getBill = DB::table('hr_bill')
            ->select(DB::raw("CONCAT(bill_date,as_id) AS asdate"), 'bill_date', 'bill_type')
            ->whereBetween('bill_date', ['2022-12-01', '2022-12-31'])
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
            ->join('hr_shift AS s', function($q){
                $q->on('s.hr_shift_code', 'm.hr_shift_code');
            })
            ->where('m.in_date', $day)
            ->where('m.out_time', '<=', $addEndDate.' 01:00:00')
            ->where('m.out_time', '>', $day.' 23:59:59')
            //->where('m.out_time', '>', $day.' 21:59:59')
            //->where('m.out_time', '<=', $day.' 23:59:59')
            ->where('s.hr_shift_night_flag', 0)
            ->whereIn('b.as_location', [9])
            //->whereNotIn('b.as_location', [12,13])
            ->where('b.as_subsection_id', '!=', 108)
            ->whereIn('m.hr_shift_code', ['THREEDS']) // THREEDETHREEDE // THREEDA THREEDS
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
        $date = '2022-12-';
        $data = [];
        $insert = [];
        $getBill = DB::table('hr_bill')
            ->select(DB::raw("CONCAT(bill_date,as_id) AS asdate"), 'bill_date', 'bill_type')
            ->whereBetween('bill_date', ['2022-12-01', '2022-12-31'])
            ->where('bill_type', 1)
            ->get()
            ->keyBy('asdate')
            ->toArray();
        for ($i=01; $i <= 31; $i++) { 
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
            // ->where('m.out_time', '>', $addEndDate.' 04:44:59')
            ->where('m.out_time', '<=', $addEndDate.' 00:59:59')
            ->where('m.out_time', '>', $day.' 21:59:59')
            //->where('m.out_time', '<=', $day.' 21:59:59')
            //->where('in_time', '>', $day.' 12:00:00')
            ->where('s.hr_shift_night_flag', 0)
            ->where('b.as_location', 7)
            ->where('m.remarks', '!=', 'DSI')
            ->where('b.as_subsection_id', '!=', 108)
            ->whereNotIn('b.as_department_id', [53,64])
            ->whereIn('m.hr_shift_code', ['TWODE'])  // TWODETWODE - 7.30 C1 TWODE - 7.00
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
        // return ($data);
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
        ->whereIn('t.bill_type', [1,2])
        ->whereIn('b.as_unit_id', [1,4,5])
        //->where('b.as_subsection_id', 108)
        //->whereIn('b.as_location', [7])
        //->whereIn('b.as_location', [12,13])
        ->where('t.bill_date', '>=', '2022-12-16')
        ->where('t.bill_date', '<=', '2022-12-31')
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
        ->whereBetween('t.bill_date', ['2022-12-01', '2022-12-31'])
        ->whereIn('b.as_unit_id', [2])
        //->where('b.as_ot', 1)
        //->whereIn('b.as_section_id', [127,171])
        //->whereIn('b.as_designation_id', [255,256, 271, 272, 302, 315, 355, 371])
        ->whereIn('b.as_section_id', [124,170])
        ->whereIn('b.as_designation_id', [225,354, 432, 436])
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

        $data = array(
            '22M122256N' => array('Account' => '019290255756'),
            '22M122244N' => array('Account' => '019645417080'),
            '22M122252N' => array('Account' => '019275896793'),
            '22M122254N' => array('Account' => '019521821717'),
            '22M122250N' => array('Account' => '017285521089'),
            '22M122253N' => array('Account' => '019293860715'),
            '22M122257N' => array('Account' => '019778413025'),
            '22M502774O' => array('Account' => '017340743781'),
            '22M122258N' => array('Account' => '016026430119'),
            '22M502773O' => array('Account' => '019842808456'),
            '22M122249N' => array('Account' => '017973574465'),
            '22M122245N' => array('Account' => '017798047787'),
            '22M122259N' => array('Account' => '016146058957'),
            '22M122251N' => array('Account' => '016021128556'),
            '22M122246N' => array('Account' => '018579918964'),
            '22M122248N' => array('Account' => '018148165619'),
            '22M122247N' => array('Account' => '013168972944'),
            '22M122277N' => array('Account' => '019950749457'),
            '22M122274N' => array('Account' => '017375101895'),
            '22M122267N' => array('Account' => '013223151492'),
            '22M122283N' => array('Account' => '013046815662'),
            '22M122269N' => array('Account' => '016158397270'),
            '22M122260N' => array('Account' => '016113215904'),
            '22M122282N' => array('Account' => '017476618279'),
            '22M122272N' => array('Account' => '017376708652'),
            '22M502776O' => array('Account' => '019570099807'),
            '22M122281N' => array('Account' => '019717184345'),
            '22M122266N' => array('Account' => '018501315439'),
            '22M122279N' => array('Account' => '019607069204'),
            '22M122268N' => array('Account' => '014036850378'),
            '22M502777O' => array('Account' => '019133284166'),
            '22M122261N' => array('Account' => '019240927954'),
            '22M122262N' => array('Account' => '019567592628'),
            '22M122263N' => array('Account' => '018917598675'),
            '22M122264N' => array('Account' => '017052936601'),
            '22M122265N' => array('Account' => '017213721520'),
            '22M122273N' => array('Account' => '019147009717'),
            '22M122276N' => array('Account' => '018845210988'),
            '22M122289N' => array('Account' => '016123114570'),
            '22M122290N' => array('Account' => '017809605740'),
            '22M122287N' => array('Account' => '017049427971'),
            '22M122285N' => array('Account' => '017528554591'),
            '22M122288N' => array('Account' => '019933805443'),
            '22M122293N' => array('Account' => '019223704555'),
            '22M502778O' => array('Account' => '018317362479'),
            '22M122291N' => array('Account' => '019933851270'),
            '22M122292N' => array('Account' => '013003593570'),
            '22M122286N' => array('Account' => '017849417808'),
            '22M122301N' => array('Account' => '017873344818'),
            '22M502784O' => array('Account' => '017421582591'),
            '22M122315N' => array('Account' => '017369078174'),
            '22M122317N' => array('Account' => '019275586138'),
            '22M122306N' => array('Account' => '019184596086'),
            '22M122302N' => array('Account' => '019846911407'),
            '22M122308N' => array('Account' => '019647211295'),
            '22M122316N' => array('Account' => '019293628833'),
            '22M122314N' => array('Account' => '018767973080'),
            '22M122303N' => array('Account' => '018225353891'),
            '22M122307N' => array('Account' => '018655386882'),
            '22M122332N' => array('Account' => '019208299680'),
            '22M122329N' => array('Account' => '019133271316'),
            '22M122337N' => array('Account' => '019606213997'),
            '22M122328N' => array('Account' => '019866040887'),
            '22M122334N' => array('Account' => '019449384077'),
            '22M122335N' => array('Account' => '019980342617'),
            '22M122333N' => array('Account' => '019192092800'),
            '22M122339N' => array('Account' => '019334990738'),
            '22M122336N' => array('Account' => '017032762438'),
            '22M065359K' => array('Account' => '016170263053'),
            '22M122331N' => array('Account' => '018491214689'),
            '22M122327N' => array('Account' => '019457980487'),
            '22M122330N' => array('Account' => '018766637687'),
            '22M122355N' => array('Account' => '013174608242'),
            '22M122356N' => array('Account' => '017221203008'),
            '22M122358N' => array('Account' => '016022986569'),
            '22M122354N' => array('Account' => '016107475183'),
            '22M122353N' => array('Account' => '019168930864'),
            '22M122361N' => array('Account' => '013206736691'),
            '22M122357N' => array('Account' => '019203223913'),
            '22M502792O' => array('Account' => '019801722888'),
            '22M122352N' => array('Account' => '019255027012'),
            '22M122359N' => array('Account' => '017127960455'),
            '22M122360N' => array('Account' => '017808308706'),
            '22M122363N' => array('Account' => '019793940338'),
            '22M122364N' => array('Account' => '013164132119'),
            '22M122365N' => array('Account' => '019322270981'),
            '22M122362N' => array('Account' => '019607152155'),
            '22M122366N' => array('Account' => '016116358075'),
            '22M065360K' => array('Account' => '019146926368'),
            '22M502795O' => array('Account' => '019438119026'),
            '22M502796O' => array('Account' => '013161806856'),
            '22M122387N' => array('Account' => '019255026991'),
            '22M122386N' => array('Account' => '013048013871'),
            '22M122383N' => array('Account' => '016185153731'),
            '22M122377N' => array('Account' => '019573213101'),
            '22M122376N' => array('Account' => '019439442324'),
            '22M502799O' => array('Account' => '018827499401'),
            '22M122385N' => array('Account' => '017175371108'),
            '22M122382N' => array('Account' => '019913668133'),
            '22M122381N' => array('Account' => '019334906941'),
            '22M122380N' => array('Account' => '018330801708'),
            '22M122379N' => array('Account' => '013153657970'),
            '22M122378N' => array('Account' => '017100674390'),
            '22M122391N' => array('Account' => '019902657802'),
            '22M122393N' => array('Account' => '019943646401'),
            '22M122390N' => array('Account' => '014091098054'),
            '22M502801O' => array('Account' => '019510493456'),
            '22M502800O' => array('Account' => '013175770727'),
            '22M122392N' => array('Account' => '016275534231'),
            '22M122397N' => array('Account' => '019490649161'),
            '22M122395N' => array('Account' => '019192350134'),
            '22M122394N' => array('Account' => '016021707553'),
            '22M122396N' => array('Account' => '018496849013'),
            '22M122389N' => array('Account' => '019381934399'),
            '22M122388N' => array('Account' => '019146857242'),
            '22M122409N' => array('Account' => '019266368660'),
            '22M502805O' => array('Account' => '013165356311'),
            '22M502804O' => array('Account' => '013005720206'),
            '22M122410N' => array('Account' => '019345993403'),
            '22M122408N' => array('Account' => '019146856965'),
            '22M122407N' => array('Account' => '016021585355'),
            '22M122417N' => array('Account' => '017644818830'),
            '22M122415N' => array('Account' => '016181083145'),
            '22M000799A' => array('Account' => '013152829194'),
            '22M122416N' => array('Account' => '019428520759'),
            '22M122412N' => array('Account' => '019982990513'),
            '22M122414N' => array('Account' => '018288272366'),
            '22M122413N' => array('Account' => '019164000229'),
            '22M000800A' => array('Account' => '017506957427'),
            '22M502806O' => array('Account' => '017852418977'),
            '22M122421N' => array('Account' => '019164003026'),
            '22M122420N' => array('Account' => '019163974317'),
            '22M122426N' => array('Account' => '016159813904'),
            '22M122430N' => array('Account' => '017805789098'),
            '22M122431N' => array('Account' => '013208308911'),
            '22M122433N' => array('Account' => '019336291118'),
            '22M122432N' => array('Account' => '019146209548'),
            '22M122436N' => array('Account' => '017983367921'),
            '22M122438N' => array('Account' => '018382128772'),
            '22M122440N' => array('Account' => '014059855515'),
            '22M122439N' => array('Account' => '019613561342'),
            '22M122441N' => array('Account' => '019214923157'),
            '19F102887N' => array('Account' => '019248110922'),
        );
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

                $queue = (new ProcessUnitWiseSalary('hr_attendance_ceil', '12', 2022, $emp[$key]->as_id, 31))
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

    public function jobcardupdate()
    {

        $tb = 'hr_attendance_mbm';
        $data = DB::table($tb)
            ->whereIn('in_date', ['2021-11-28'])
            ->where('remarks', '!=', 'DSI')
            ->whereNotNull('in_time')
            ->whereNotNull('out_time')
            ->get();

        foreach ($data as $key => $v) {
            if ($v->in_time && $v->out_time) {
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
        $yearMonth = '2022-12';
        $yearMonthExp = explode('-', $yearMonth);
        $year = $yearMonthExp[0];
        $month = $yearMonthExp[1];

        $currentYear = '2022';
        $currentMonth = '12';

        $getEmployee = DB::table('hr_as_basic_info')
        ->where(DB::raw('DATE_FORMAT(as_status_date, "%Y-%m")'), $yearMonth)
        ->whereIn('as_status', [2,5])
        ->pluck('as_status', 'associate_id');
        
        // status change
        
        // $getEmployee = DB::table('hr_as_basic_info')
        // ->where('as_status_date','<=', '2022-12-01')
        // ->whereIn('as_status', [2,5,6])
        // ->pluck('associate_id');
        // //return $getEmployee;
        // if(count($getEmployee) > 0){
        //     $d = DB::table('hr_monthly_salary')
        //         ->whereIn('as_id', $getEmployee)
        //         ->where('month', '12')
        //         ->where('year', 2022)
        //         //->where('unit_id', 3)
        //         //->where('emp_status', '!=', 1)
        //         //->pluck('as_id');
        //         ->get();
        //     return $d;
        // }
        // return 'hi';
        // before end still list
        $getSalary = DB::table('hr_monthly_salary')
        ->select('id', 'as_id', 'emp_status', 'month', 'year', 'unit_id')
        ->where('year', $currentYear)
        ->where('month', '11')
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
            '19G000525A',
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

            if ($remaining > 0) {
                $master = SalaryAdjustMaster::firstOrNew([
                    'associate_id' => $key,
                    'month' => $month,
                    'year' => $year,
                ]);
                $master->save();
                $insert[] = [
                    'salary_adjust_master_id' => $master->id,
                    'date' => '2021-07-01',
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
            0 => array('associate_id' => '13E500453O', 'current_salary' => '10799', 'promotion' => '', 'increment_amount' => '448.00'),
            1 => array('associate_id' => '18D102734N', 'current_salary' => '9259', 'promotion' => '', 'increment_amount' => '371.00'),
            2 => array('associate_id' => '18J102743N', 'current_salary' => '9318', 'promotion' => '', 'increment_amount' => '374.00'),
            3 => array('associate_id' => '18K102780N', 'current_salary' => '9318', 'promotion' => '', 'increment_amount' => '374.00'),
            4 => array('associate_id' => '14M102978N', 'current_salary' => '9358', 'promotion' => '', 'increment_amount' => '376.00'),
            5 => array('associate_id' => '18J102985N', 'current_salary' => '9358', 'promotion' => '', 'increment_amount' => '376.00'),
            6 => array('associate_id' => '16D103006N', 'current_salary' => '9358', 'promotion' => '', 'increment_amount' => '376.00'),
            7 => array('associate_id' => '18J103642N', 'current_salary' => '10059', 'promotion' => '', 'increment_amount' => '411.00'),
            8 => array('associate_id' => '17L104154N', 'current_salary' => '10179', 'promotion' => 'OPERATOR', 'increment_amount' => '417.00'),
            9 => array('associate_id' => '15K104388N', 'current_salary' => '10619', 'promotion' => '', 'increment_amount' => '439.00'),
            10 => array('associate_id' => '17G104598N', 'current_salary' => '10659', 'promotion' => '', 'increment_amount' => '441.00'),
            11 => array('associate_id' => '17L104607N', 'current_salary' => '10059', 'promotion' => '', 'increment_amount' => '411.00'),
            12 => array('associate_id' => '16C104719N', 'current_salary' => '10679', 'promotion' => 'SENIOR OPERATOR', 'increment_amount' => '442.00'),
            13 => array('associate_id' => '16J104764N', 'current_salary' => '9818', 'promotion' => '', 'increment_amount' => '399.00'),
            14 => array('associate_id' => '16A104850N', 'current_salary' => '10059', 'promotion' => 'OPERATOR', 'increment_amount' => '411.00'),
            15 => array('associate_id' => '15K104859N', 'current_salary' => '10659', 'promotion' => '', 'increment_amount' => '441.00'),
            16 => array('associate_id' => '17A104863N', 'current_salary' => '9959', 'promotion' => '', 'increment_amount' => '406.00'),
            17 => array('associate_id' => '14C104873N', 'current_salary' => '10479', 'promotion' => '', 'increment_amount' => '432.00'),
            18 => array('associate_id' => '14H105023N', 'current_salary' => '10759', 'promotion' => '', 'increment_amount' => '446.00'),
            19 => array('associate_id' => '13J105044N', 'current_salary' => '10079', 'promotion' => '', 'increment_amount' => '412.00'),
            20 => array('associate_id' => '08A105208N', 'current_salary' => '10619', 'promotion' => '', 'increment_amount' => '439.00'),
            21 => array('associate_id' => '17L105468N', 'current_salary' => '9399', 'promotion' => '', 'increment_amount' => '378.00'),
            22 => array('associate_id' => '18G105656N', 'current_salary' => '9358', 'promotion' => '', 'increment_amount' => '376.00'),
            23 => array('associate_id' => '16H065153K', 'current_salary' => '9038', 'promotion' => '', 'increment_amount' => '360.00'),
            24 => array('associate_id' => '19M107381N', 'current_salary' => '9639', 'promotion' => '', 'increment_amount' => '390.00'),
            25 => array('associate_id' => '19M107444N', 'current_salary' => '9639', 'promotion' => '', 'increment_amount' => '390.00'),
            26 => array('associate_id' => '19M107457N', 'current_salary' => '9358', 'promotion' => '', 'increment_amount' => '376.00'),
            27 => array('associate_id' => '20M108410N', 'current_salary' => '9358', 'promotion' => '', 'increment_amount' => '376.00'),
            28 => array('associate_id' => '20M108714N', 'current_salary' => '9358', 'promotion' => '', 'increment_amount' => '376.00'),
        );
        $insert = [];
        $designation = collect(designation_by_id())->pluck('hr_designation_id', 'hr_designation_name');
        foreach ($data as $key => $value) {
            $promotion = null;
            if($value['promotion'] != ''){
                $promotion = $designation[$value['promotion']]??null;
            }
            $d = [
                'associate_id' => $value['associate_id'],
                'current_salary' => $value['current_salary'],
                'increment_type' => 2,
                'increment_amount' => $value['increment_amount'],
                'effective_date' => '2022-12-01',
                'initial_designation_id' => $promotion,
                'designation_id' => $promotion,
                'prepared_by' => 237,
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
        return $this->leave->processEarnLeave(2022);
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
        $asId = 16020; //3123 // //2953 // 8529 // 16002 //15794;//9071; //3762;
        $year = 2022;
        $month = '10';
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
        $unit = 2;
        $date = ['2022-10-14'];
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
        $data = array(
            0 => array('id' => '22M010102B', 'reporting_to' => '96F010023B'),
            1 => array('id' => '22M010103B', 'reporting_to' => '96F010023B'),
            2 => array('id' => '17M010013B', 'reporting_to' => '15G999901Q'),
            3 => array('id' => '16K010045B', 'reporting_to' => '96F010023B'),
            4 => array('id' => '17E106740N', 'reporting_to' => '96F010023B'),
            5 => array('id' => '21F010078B', 'reporting_to' => '96F010023B'),
            6 => array('id' => '19G010005B', 'reporting_to' => '17M010013B'),
            7 => array('id' => '18C010003B', 'reporting_to' => '17M010013B'),
            8 => array('id' => '19J010055B', 'reporting_to' => '17M010013B'),
            9 => array('id' => '15H010044B', 'reporting_to' => '17M010013B'),
            10 => array('id' => '17M010051B', 'reporting_to' => '17M010013B'),
            11 => array('id' => '18B010015B', 'reporting_to' => '17M010013B'),
            12 => array('id' => '21F010080B', 'reporting_to' => '22M010103B'),
            13 => array('id' => '22L010101B', 'reporting_to' => '17E106740N'),
            14 => array('id' => '21E010076B', 'reporting_to' => '22M010103B'),
            15 => array('id' => '21G020037C', 'reporting_to' => '17M010013B'),
            16 => array('id' => '20H010062B', 'reporting_to' => '17M010013B'),
            17 => array('id' => '20L010067B', 'reporting_to' => '17M010013B'),
            18 => array('id' => '09C027010E', 'reporting_to' => '3333333333'),
            19 => array('id' => '06D027013E', 'reporting_to' => '3333333333'),
            20 => array('id' => '97K027020E', 'reporting_to' => '06D027013E'),
            21 => array('id' => '19B027035E', 'reporting_to' => '3333333333'),
            22 => array('id' => '12H027014E', 'reporting_to' => '06D027013E'),
            23 => array('id' => '93A027031E', 'reporting_to' => '09C027010E'),
            24 => array('id' => '11A027004E', 'reporting_to' => '09C027010E'),
            25 => array('id' => '10E027012E', 'reporting_to' => '09C027010E'),
            26 => array('id' => '20B027038E', 'reporting_to' => '06D027013E'),
            27 => array('id' => '96G027033E', 'reporting_to' => '09C027010E'),
            28 => array('id' => '13E027006E', 'reporting_to' => '09C027010E'),
            29 => array('id' => '98B027008E', 'reporting_to' => '09C027010E'),
            30 => array('id' => '13A027027E', 'reporting_to' => '09C027010E'),
            31 => array('id' => '16M027032E', 'reporting_to' => '06D027013E'),
            32 => array('id' => '18B027025E', 'reporting_to' => '06D027013E'),
            33 => array('id' => '17M027021E', 'reporting_to' => '06D027013E'),
            34 => array('id' => '00M027030E', 'reporting_to' => '06D027013E'),
            35 => array('id' => '00M027026E', 'reporting_to' => '09C027010E'),
            36 => array('id' => '00H027016E', 'reporting_to' => '06D027013E'),
            37 => array('id' => '22L027064E', 'reporting_to' => '09C027010E'),
            38 => array('id' => '22B027057E', 'reporting_to' => '09C027010E'),
            39 => array('id' => '19J027015E', 'reporting_to' => '09C027010E'),
            40 => array('id' => '11G027018E', 'reporting_to' => '06D027013E'),
            41 => array('id' => '22E027059E', 'reporting_to' => '09C027010E'),
            42 => array('id' => '21K027055E', 'reporting_to' => '09C027010E'),
            43 => array('id' => '21B027046E', 'reporting_to' => '06D027013E'),
            44 => array('id' => '22D027058E', 'reporting_to' => '06D027013E'),
            45 => array('id' => '22J027063E', 'reporting_to' => '06D027013E'),
            46 => array('id' => '22J027062E', 'reporting_to' => '09C027010E'),
            47 => array('id' => '16E020001C', 'reporting_to' => '09C027010E'),
            48 => array('id' => '22J027060E', 'reporting_to' => '06D027013E'),
            49 => array('id' => '20K027044E', 'reporting_to' => '09C027010E'),
            50 => array('id' => '22G000737A', 'reporting_to' => '06D027013E'),
            51 => array('id' => '22F044008H', 'reporting_to' => '96F010023B'),
            52 => array('id' => '20K044007H', 'reporting_to' => '22F044008H'),
            53 => array('id' => '20A020030C', 'reporting_to' => '14C020015C'),
            54 => array('id' => '12L020021C', 'reporting_to' => '20A020030C'),
            55 => array('id' => '18A020018C', 'reporting_to' => '20A020030C'),
            56 => array('id' => '13L020016C', 'reporting_to' => '20A020030C'),
            57 => array('id' => '13D020022C', 'reporting_to' => '20A020030C'),
            58 => array('id' => '15L020013C', 'reporting_to' => '20A020030C'),
            59 => array('id' => '17B020011C', 'reporting_to' => '12L020021C'),
            60 => array('id' => '17M020008C', 'reporting_to' => '13L020016C'),
            61 => array('id' => '19D020023C', 'reporting_to' => '12L020021C'),
            62 => array('id' => '17G020014C', 'reporting_to' => '13D020022C'),
            63 => array('id' => '16K020017C', 'reporting_to' => '13L020016C'),
            64 => array('id' => '21F020034C', 'reporting_to' => '12L020021C'),
            65 => array('id' => '22G020041C', 'reporting_to' => '12L020021C'),
            66 => array('id' => '22L020044C', 'reporting_to' => '12L020021C'),
            67 => array('id' => '22D020038C', 'reporting_to' => '12L020021C'),
            68 => array('id' => '22J020043C', 'reporting_to' => '18A020018C'),
            69 => array('id' => '14M027009E', 'reporting_to' => '12L020021C'),
            70 => array('id' => '19J000407A', 'reporting_to' => '12L020021C'),
            71 => array('id' => '21E020033C', 'reporting_to' => '96F010023B'),
            72 => array('id' => '97G020005C', 'reporting_to' => '21E020033C'),
            73 => array('id' => '22E020040C', 'reporting_to' => '21E020033C'),
            74 => array('id' => '21F020036C', 'reporting_to' => '21E020033C'),
            75 => array('id' => '18A020006C', 'reporting_to' => '21E020033C'),
            76 => array('id' => '10F020020C', 'reporting_to' => '21E020033C'),
            77 => array('id' => '10H044006H', 'reporting_to' => '3333333333'),
            78 => array('id' => '22D000710A', 'reporting_to' => '96F010023B'),
            79 => array('id' => '22J000760A', 'reporting_to' => '96F010023B'),
            80 => array('id' => '21M000684A', 'reporting_to' => '22J000760A'),
            81 => array('id' => '22M000797A', 'reporting_to' => '22J000760A'),
            82 => array('id' => '08J000053A', 'reporting_to' => '22J000760A'),
            83 => array('id' => '22D000709A', 'reporting_to' => '22J000760A'),
            84 => array('id' => '22B000705A', 'reporting_to' => '22J000760A'),
            85 => array('id' => '22L000796A', 'reporting_to' => '22J000760A'),
            86 => array('id' => '22L000795A', 'reporting_to' => '22J000760A'),
            87 => array('id' => '20F025018D', 'reporting_to' => '96F010023B'),
            88 => array('id' => '15H025007D', 'reporting_to' => '96F010023B'),
            89 => array('id' => '20F025017D', 'reporting_to' => '15H025007D'),
            90 => array('id' => '22M025036D', 'reporting_to' => '15H025007D'),
            91 => array('id' => '22M025035D', 'reporting_to' => '15H025007D'),
            92 => array('id' => '22D025025D', 'reporting_to' => '15H025007D'),
            93 => array('id' => '11D025001D', 'reporting_to' => '20F025018D'),
            94 => array('id' => '19H025009D', 'reporting_to' => '15H025007D'),
            95 => array('id' => '22D025024D', 'reporting_to' => '15H025007D'),
            96 => array('id' => '21D025020D', 'reporting_to' => '15H025007D'),
            97 => array('id' => '22F025026D', 'reporting_to' => '15H025007D'),
            98 => array('id' => '22J025028D', 'reporting_to' => '20F025018D'),
            99 => array('id' => '22M025031D', 'reporting_to' => '15H025007D'),
            100 => array('id' => '22M025030D', 'reporting_to' => '15H025007D'),
            101 => array('id' => '22M025033D', 'reporting_to' => '15H025007D'),
            102 => array('id' => '22M025032D', 'reporting_to' => '15H025007D'),
            103 => array('id' => '22M025034D', 'reporting_to' => '15H025007D'),
            104 => array('id' => '13F035005F', 'reporting_to' => '3333333333'),
            105 => array('id' => '15M035004F', 'reporting_to' => '13F035005F'),
            106 => array('id' => '19J035001F', 'reporting_to' => '13F035005F'),
            107 => array('id' => '20L035007F', 'reporting_to' => '13F035005F'),
            108 => array('id' => '22F035012F', 'reporting_to' => '13F035005F'),
            109 => array('id' => '22F035013F', 'reporting_to' => '13F035005F'),
            110 => array('id' => '18F000451A', 'reporting_to' => '13F035005F'),
        );
        
        foreach ($data as $key => $value) {
            DB::table('hr_as_basic_info')
                ->where('associate_id', $value['id'])
                ->update(['reporting_to' => $value['reporting_to']]);
        }

        return 'success';
    }

    public function styleSampleManual($value='')
    {
        $data = '1. It is reversible vest.$2. 100% poly fake down used. $3. Used conseal snap at side pocket.$4. Reversible coil zipper used at CF.$5. Both side have EMB brand logo. -xin1. Shell fabric is water repellent.$2. Hood is hidden at collar$3. Vislon zipper used in CF & Collar$4. Hidden stud at pocket opening$5. Inside hanging lining.-xin1. Shell fabric is water repellent.$2. Hood detachable with metal stud.$3. Elastic at wrist.$4. Used two way zip puller at CF.$5. All Trims are GRS Certified.$6. Used bungee cord at Hood & Waist as adjuster. $7. Inside hanging lining with taffeta fabric. -xin1. Shell fabric is water repellent.$2. Hood detachable with metal stud.$3. Used Elastic at wrist.$4. Used two way zip puller at CF.$5. All Trims are GRS Certified.$6. Used bungee cord at Hood & Waist as adjuster. $7. Inside hanging lining with taffeta fabric. -xin1. Used 100% recycle fake down.$2. Used rib at cuff & bottom hem. $3. Shell fabric is Water repellent. $4. All Trims are GRS Certified.$5. Used vislon zipper at CF & side pocket.$6. Branding label print at chest & inside pocket by heat transfer.-xin1. Shell & lining fabric are water repellent.   $2. Bungee cord & stopper used at hood as adjuster.$3. Hood detachable by zipper.$4. Detachable Sleeve by nylon zipper.$5. There are two Kangaroo side Pocket with using at two side. $6. All Trims are GRS Certified-xin1. Water Repellent fabric using shell & lining. $2. Lycra binder used at hood, sleeve opening & bottom hem. $3. Used 100% recycle  Fake down.$4. There are two Kangaroo side Pocket with using at two side.$5. Hood Adjuster with Bungee Cord. $6. All Trims are GRS Certified.$7. CF placket fastening with hidden Plastic Snap.-xin1. Shell Fabric is water repellent.$2. Used hidden metal stud at side pocket.$3. Hem and Cuff with Lycra Binder.$4. All trims are GRS Certified.$5. Used 100% recycle fake down.-xin1. Hidden Hood at Coller$2. Lycra binder at Cuff and Hem$3. All Trims are GRS Certified$4. Vislon zipper at CF & side pocket. $5. Inside pouch pocket at both side. -xin1. Right side chest pocket with polar fleece bag.$2. Adjustable hood with bungee cord.$3. Adjustable cuff with velcro.$4. Inner lining is quilted with padding.$5. Front kangarrow pocket with polar fleece.$6. There are inside chest pocket.-xin1. Sandwich Construction ( Both side quilting)$2. Lycra binder at Arm and Hem.$3. Shell fabric is water resistance.$4. All Trims are GRS Certified.$5. Vislon zipper at CF opening. -xin1. Waist Adjuster by Bungee Cord$2. Shell fabric is water resistence. 3 Side Pocket with Snap. $4. All Trims are GRS Certified.$5. Vislon zipper at CF with chin gard.$6. Inside hanging lining with Taffeta fabric. -xin1. Lightweight packable Jacket $2. Shell fabric is water resistance. $3. Sandwich construction full body ( Both side quilting)$4. Elastic at Cuff. $5. Vislon zipper at CF with chin gard. $6. Inside sleeve have contrast taffeta lining. -xin1. Detachable Hood with Nylon zipper & Velcro. $2. Hood adjuster through Bungee cord & Stopper. $3. Rib used at Hem & Cuff. $4. Vislon zipper used at CF & side Pocket. $5. There kissing welt to cover the CF zipper. $6. Downproof fabric used during quilting to protect the down migration.$7. Fleece fabric used at pocket bag. -xin1. Heavy quilted long Jacket with fake down. $2. Detachable hood with stud$3. Hood adjuster through bungee cord$4. Cuff adjuster through velcro.$5. Left sleeve have a coin pocket. $6. Quilting with downproof fabric. $7. Inside hanging lining with Taffeta fabric. -xin1. Real down ( class-1, FP:800, USA std) used at the garment. $2. Downproof fabric used as lining to protect the down migration. $3. Detachable  hood at collar with DTM Stud$4. Elastic at Cuff. $5. DTM nylon zipper with two way pullar at CF with chin gard.  $6. Inside pouch pocket at wearer leftside$7. Waist tunnel with adjustable bungee cord.  $8. Goose down real ( china)-xin1. Real down ( class-1, FP:800, USA std) used at the garment. $2. Downproof fabric used as lining to protect the down migration. $3. Hidden hood at collar.$4. Cuff and hem Lycra binding.$5. Vislon zipper at CF with chin guard. $6. Inside pouch pocket at both side. $7. Goose down real ( china)-xin1. There is a packable bag for easy carry.$2. Softshell fabric are used in sleeve side panel$3. Hood are adjusted through bungee cord.$4. Inside seam binding by shell fabric. $5. Fleece fabric used at pocket bag. -xin1. Decorative quilting at full body. $2. Fabirc is water resistance. $2. Hidden hood at collar$3. Waist adjuster throgh bungee cord with Metal Stopper$4. Inside Hanging lining with Taffeta fabirc.$5. Elastic at cuff. $6. Vislon Zipper used at CF & Pocket. -xin1. Shell fabric is water resistance with pongee coated. $2. Full body is two needle quilted$2. There is Hanging lining with taffeta fabric.$3. Hood is adjustable with draw cord.$4. 100% recycle polyester Fake down is used.$5. Rib is used at cuff.$6. Downproof skim is used to protect the down migration.-xin1. Vislon zipper is used at CF. $2. Metal stud is used on side pocket & Center placket.$3. Adjustable elastic cuff.$4. Sharpha is used as lining with padding. -xin1. Vislon zipper is used at CF. $2. Hidden stud is used on side pocket & Center placket.$3. Elastic used in waist for adjust.$4. Sharpha is used as lining with padding. -xin1. Sherpha is used as lining.$2. Vislon zipper is used in CF$2. Elastic use in waist.$3. Detachable hood with velcro ends-xin1. Used sherpa at hood lining for better handfeel.$2. Adjustable waist with draw cord.$3. Using Metal stud at CF placket.$4. Added two side pocket in front side.-xin1. Shell fabric is wate repelent.$2. Used CF coal zipper at front.$3. Used Elastic on hood & cuff.$4. Used ching gard at CF zipper. -xin1. Used padding with both side quilting.$2. Shell fabric is water repellent.$3. Used Elastic on hood and hem. -xin1. Shell fabric is water repellent.$2. Full body quilted with washable padding.$3. Branded Button used in CF & Cuff.$4. CF Placket is Fastening with Stud$5. Used Hanging Lining at inside.$6. Branded Embroidery at CF left chest.-xin1. Super Soft Padded quilted Jacket.$2. Fake FUR used at Hood.$3. Inside hanging lining with Taffeta fabric. $4. Fabric and trims all are GRS certified.$5. Stud used at side pocket flap.$6. DTM Vislon zipper used at CF. -xin1.Windproof Shell fabric.$2. It is very easy to carry ( Lightweight) $3. Cangaroo side pocket with stud closer. $4. Hood adjuster through bungee cord.$5. Hem adjuster with DTM reflective tape. $6. There are inside hanging lining with Taffeta fabric. -xin1. Used fake fur at detachable hood with metal stud.$2. Used vislon zipper at CF & cover by metal stud.$3. Used CF two pocket zipper at front side.$4. Used harmoni pocket with metal stud$5. Metal stud used in cuff & front yoke for fashion.$6. Adjustable Bungee cord, Stopper & cord end at bottom hem.-xin1. Shell fabric is water repellent.$2. Hood is detachable with nylon zipper & velcro.$3. Hood is adjustable with bungee cord & stopper.$4. Used Bib with through & through quilting$5. Vislon zipper used in CF & inside bib.$6. Wrist gard used in cuff.$7. Velcro used with adjustable cuff.$8. Used mash pocket at inside.-xin1. Used fake fur at detachable hood with metal stud.$2. Used vislon zipper at CF & cover by metal stud.$3. Used CF two pocket zipper at front side.$4. Used pocket with metal stud.$5. Metal stud used in cuff & front yoke for fashion.-xin1. Hi vis fabric (class-2)$2. Adjustable hood with bungee cord.$3. Detachable hood with Stud.$4. Vislon zipper at CF$5. Two Inside chest pocket with zipper in Shell part$6. Two side pocket.$7. Reflectable tape in body for high visibility.$8. Zipper used in under arms for Ventilation.$9. Two inside pocket in quilted lining part. $10. Waist tunnel with Bungee cord & Stopper at lining part.-xin1. Hi vis fabric (class-2)$2. Adjustable hood with bungee cord.$3. Detachable hood with zipper & Velcro.$4. Vislon zipper at CF$5. One chest pocket with zipper.$6. Two side pocket.$7. Reflectable Heat Seal in body for high visibility.$8. Zipper used in under arms for Ventilation.$9. Two inside pocket. $10. Waist tunnel with Bungee cord & Stopper. -xin1. Hi-Visibable Mesh used as shell fabric.  $2. Full body binding with DTM Taffeta fabric.$3. Reflective tape used at Body for high visibility.$4. Chest pocket for keep ID $5. Vislon Zipper at CF. $6. Two patch pocket front with Ripstop fabric. -xin1. Shell fabric is Hi-Vis softshell (class-2)$2. Reflective Heat seal  on body for high visibility.$3. Cuff adjuster through velcro.$4. Hood and Hem adjuster through bungee cord.$5. Vislon Zipper at CF.$6. Zipper at Chest & side pockets .-xin1. Shell - Ripstop water resistance Hi-Vis fabric (class-2)$2. Reflective tape used on body for high visibility. $3. Full body seam tapped for wind/ waterproof. $4. Vislon zipper & stud used at Leg opening adjuster.$5. Quilted lining with taffeta fabric. -xin1. Shell Fabric is Waterproof.$2. CF, Chest & Side pocket Zippers are Waterproof.$3. All Stitch are seam Sealed.$4. Added snow guard at inside waist.$5. Wrist guard on sleeve opening.$6. Zipper used in underarms for ventilation.$7. Hood is adjustable with bungee cord & stopper.$8. Hood is detachable using zipper.$9. Used FUR at inside Hood. $10. Use tricord & taffeta lining in inside body. -xin1. Shell Fabric is Waterproof.$2. Vislon zipper used at CF, Chest & Side pocket.$3. CF placket fastening with plastic Snap. $4. All Stitch are seam Sealed.$5. Added snow guard at inside waist.$6. Wrist guard on sleeve opening.$7. Detachable fake fur at hood with stud.$8. Hood is adjustable with bungee cord & stopper.$9. Use tricord & taffeta lining in inside body.$10. There is one inside pocket with mesh fabric.$11. Wearer left sleeve have a Lift pass pocket with zipper. -xin1. Shell Fabric is Waterproof.$2. Vislon zipper used at CF, Chest & Side pocket.$3. All stitch are seam sealed.$4. Added snow guard at inside waist.$5. Adjustable cuff with velcro.$6. There is a inside pocket.$7. Hood is detachable using zipper & velcro.$8. Hood is adjustable through bungee cord.$9. There are two zipper for ventilation.-xin1. Shell Fabric is Waterproof.$2. Vislon zipper used at CF, Chest & Side pocket.$3. All stitch are seam sealed.$4. Added snow guard at inside waist.$5. Used elastic at cuff.$6. There is a inside pocket.$7. Hood is detachable using zipper & velcro.$8. Conseal zipper are used in front pocket.$9. Wearer left sleeve have a Lift pass pocket with zipper. $10. Use tricord & taffeta lining in inside body.-xin1. Shell Fabric is Waterproof.$2. Vislon zipper used at CF, Chest & Side pocket.$3. All stitch are seam sealed.$4. Added snow guard at inside waist.$5. Adjustable cuff are using velcro.$6. There are two inside pocket with Mesh fabric.$7. There are a hidden HOOD. $8. Zipper used in under arms for ventilation.$9. Use tricord & taffeta lining in inside body.-xin1. It\'s three layer detachable Jacket.$2. Shell & Lining part can be use as separate Jacket. $3. Detachable hood with plastic snap.$4. Hood and cuff are adjusted through velcro.$5. Inside Lining is quilted taffeta fabric.$6. Used Bungee cord to adjust bottom hem.$7. CF placket fastening with hidden Snap.$8. Both chest have Radio dock. $9. There is a Ear Phone path wearer left inside. -xin1.  Softshell bomber Jacket.$2.  Light weight Padding added  at sleeve.$3. Cuff & Hem adjuster with Rib.$4. Rib use at Coller for better shape. $5. Vislon Zipper use at CF & Pocket.$6. DTM mettal snap used. -xin1. Softshell overcoat$2. Detachable bib at Center Fron with Nylon zipper.$3. Vislon zipper used at BIB opening. $3. Used Tafetta fabric as hanging lining. $3. Rib use at collar for better shape.$4. Functional Plastic Button at CFChest pocket. $5. Decorative pastic button at Cuff , Sholder & side pocket. -xin1. Bonded men\'s overcoat$2. Cuff adjuster through button$3. Inside hanging body lining with solid & AOP Taffeta fabric. $4. Two layer Box placket. $5. Inside pouch pocket at both side with shell fabric.$6. Two Eyelets at under arm for ventilation.  -xin1. Shell fabric is bonded fleece - inside brush.$2. Used flannel in hanging lining.$3. Sleeve & collar tab is adjustable with plastic horn button. $4. There are a tap at back part.$5. Metal zipper used at CF.$6. Flap are used at side pocket-xin1. Shell fabric are washable.$2. Used stud in front pocket & cuff.$3. Metal zipper used at chest pocket.$4. Used rivet in front pockets.$5. Used metal zipper at CF.$6. Back YOKE lining fabric is AOP twill. -xin1. Hood can be hide at collar.$2. Used metal zipper at chest pocket & CF.$3. There is a coin pocket at left sleeve.$4. There are two stud at Cuff for better fittings. -xin1. Used pongee fabirc as pocketing.$2. Metal zipper used at Fly & Thigh pocket. $3. Printed Herringbone tape used at inside waistband.  -xin1. Used stud in front placket & cuff.$2. Metal zipper used at chest pocket.$3. Used herringbone tape & rivet at two chest pocket.$4. There is a coin pocket at left sleeve.$5. There are two stud at Cuff for better fittings.-xin1. Used pongee fabirc as pocketing.$2. Metal zipper used at Fly & Thigh pocket. $3. Printed Herringbone tape used at inside waistband & belt loop. $4. There is two harmoni pocket at thigh. -xin1. There is a coin pocket at left sleeve.$2. Stud used at front pocket.$3. DTM Metal zipper used at chest pocket.$4. DTM Metal zipper used at CF.$5. There are two stud at Cuff for better fittings.-xin1. Used pongee fabric as pocketing.$2. Metal zipper used at Fly. $3.DTM Nylon zipper used at thigh pocket. $4. There is two harmoni pocket at thigh.$5. Metal shank used at CF.-xin1. Shell fabric is four way stretch.$2. Metal zipper used in fly.$3. Using rivet at left & right pocket.-xin1.  Shell fabric is four way stretch.$2. Metal stud used in placket, cuff & chest pocket.$3. Used vislon zipper at chest pocket.$4. Metal rivet used at chest & side pocket.-xin1. Heavy enzyme wash.$2. Used flannel fabric at inside for warm.$3. Used hidden zipper at left side.$4. Heavy padding are used at sleeve.$5. Rivet used in CF four pocket.-xin1. Heavy enzyme wash.$2. Inside lining fabric are quilted.$3. Rib used in cuff & bottom hem.$4. Bungee cord used for hood adjustable.-xin1. Waterproof fabric.$2. Packable with a pocket bag. $3. All stitch are seam sealed $4. Water Proof zipper at CF. $5. Used Velcro at front placket. $6. Hood and hem adjuster through Bungee cord.$7. Printed Brand Name at body by heat transfer. $8. Velcro at Cuff as adjuster. -xin1. Waterproof fabric.$2. Packable with a pocket bag. $3. All stitch are seam sealed $4. Elastic & Drawcord at waist. $5. Functional zipper at leg opening. $6. Velcro used as leg opening adjuster.$7. Printed Brand Name at body by heat transfer. -xin1. Shell fabric is PU coated Ripstop.  $2. Waterproof fabric. $3. All stitch are seam sealed $4. Arm zipper for ventilation if required. $5. Hood and hem adjuster through Bungee cord.$6. Side pocket with zipper. $7. Adjustable cuff with velcro.$8. Hood visor at hood. -xin1. Shell fabric is water resistance.$2. Safety Chin guard at CF DTM Vislon zipper.$3. Centre front  storm flap with DTM rubber coated Snap. $4. Polyester fleece used at inside lining. $5. Light weight Padding used at Sleeve with Taffeta lining. $6. Hood Visor at Hood. -xin1. Shell fabric are wate repellent.$2. Using coal zipper at CF & side pocket.$3. Using Elastic on Bottom hem & cuff.$4. Using ching gard at CF zipper. -xin1. Shell fabric is water resistance.$2. Inside Hanging lining with Ripstop Taffeta $3. Back Yok & side panels are decorative quilting. $4. Metal zipper used at CF opening. $5. Two inside chest pocket. -xin1. Shell fabric is PU fake leather$2. Shoulder & Sleeve upper panel are quilted$3. Three metal pocket zipper are used in front part.$4. Coller & hem tab closer with metal stud.$5. Metal zipper at side of CF for looking stylish.-xin1. Shell fabric is PU fake leather$2. Full Body is diamond quilted.$3. Super soft padding is use in quilting.$4. Two metal pocket zipper & one CF zipper are used in front part.$5. Coller tab closer with metal stud.-xin1. Shell fabric is water repellent.$2. Sherpa used at sleeve opening & collar.$3. Used fake down with down proof bag.$4. Vislon zipper used in CF & side pocket.-xin1. Shell fabric is Water repellent.$2. Used Light weight padding.$3. Used Stripe rib at cuff & bottom hem. $4. All Trims are GRS Certified.$5. Used vislon zipper at CF & side pocket.$6. Inside hanging lining with taffeta fabric. -xin1. Shell fabric is Water repellent.$2. Used Light weight padding. $3. Used Stripe rib at cuff & bottom hem. $4. All Trims are GRS Certified.$5. Used vislon zipper at CF & side pocket.$6. Inside body lining is Diamond quilted. $7. CF placket fastening with Snap.-xin';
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
        $data = array(
            0 => array('category' => 'PUFFER JACKET ( FD)', 'style_number' => 'MBM-001', 'original_style_name' => 'Reversible vest', 'end_customer' => 'DSG', 'description' => 'Reversible vest', 'fabric_description' => 'Shell1: 100% Poly Brushed Micro Fiber,Shell2: 100% poly ribstop, Down: 100% poly fake down 200Gram , Skim', 'fabric_price' => '3.10', 'mill' => 'Xiaxin Layo', 'fabric_coo' => 'China', 'market_place' => 'USA', 'cm' => '10', 'sam' => '70', 'min_value' => '0.14', 'fob' => '27', 'flx' => '1', 'sl' => '1'),
            1 => array('category' => 'PUFFER JACKET ( PADDING)', 'style_number' => 'MBM-002', 'original_style_name' => 'Heath BD', 'end_customer' => 'Pepe Jeans', 'description' => 'Ladies Padded Jacket', 'fabric_description' => 'Shell1: 100% Recycled poly, DWR,Lining1: 100% poly 210T taffetaPadding: 100% poly D/T 200GSM padding', 'fabric_price' => '2.40', 'mill' => 'Suzhou Nice', 'fabric_coo' => 'China', 'market_place' => 'N/A', 'cm' => '7.5', 'sam' => '75', 'min_value' => '0.1', 'fob' => '20.16', 'flx' => '0', 'sl' => '2'),
            2 => array('category' => 'PUFFER JACKET (FD)', 'style_number' => 'MBM-003', 'original_style_name' => 'Eillen', 'end_customer' => 'PEPE JEANS', 'description' => 'Ladies Down Long Jacket', 'fabric_description' => '100% Recycled Fine Cire Poly, 210T 100% poly taffeta, 100%recycled fake down 520Gram, Skim', 'fabric_price' => '1.8', 'mill' => 'Suzhou Nice', 'fabric_coo' => 'China', 'market_place' => 'Spain', 'cm' => '12.43', 'sam' => '113', 'min_value' => '0.11', 'fob' => '26.25', 'flx' => '1', 'sl' => '3'),
            3 => array('category' => 'PUFFER JACKET (FD)', 'style_number' => 'MBM-004', 'original_style_name' => 'Camille', 'end_customer' => 'PEPE JEANS', 'description' => 'Ladies Down Jacket', 'fabric_description' => '100% Recycled Fine Cire Poly, 210T 100% poly taffeta, 100%recycled fake down 420Gram, Skim', 'fabric_price' => '1.8', 'mill' => 'Suzhou Nice', 'fabric_coo' => 'China', 'market_place' => 'Spain', 'cm' => '9.8', 'sam' => '98', 'min_value' => '0.1', 'fob' => '23.62', 'flx' => '1', 'sl' => '4'),
            4 => array('category' => 'PUFFER JACKET (FD)', 'style_number' => 'MBM-005', 'original_style_name' => 'Greystoke', 'end_customer' => 'PEPE JEANS', 'description' => 'Boy\'s Down Jacket', 'fabric_description' => '100% Recycled Poly, 210T 100% Poly Taffeta, 100% Recycled Fake Down 350 Gram, 100% Poly 1*1 Rib, Skim', 'fabric_price' => '1.67', 'mill' => 'Suzhou Nice', 'fabric_coo' => 'China', 'market_place' => 'Spain', 'cm' => '9.2', 'sam' => '92', 'min_value' => '0.1', 'fob' => '17.55', 'flx' => '1', 'sl' => '5'),
            5 => array('category' => 'PUFFER JACKET (Padding)', 'style_number' => 'MBM-006', 'original_style_name' => 'Judd', 'end_customer' => 'PEPE JEANS', 'description' => 'Men\'s Padded Jacket', 'fabric_description' => '100% recycled poly, 210T 100% poly taffeta, 100% recycled 180GSM padding, Skim', 'fabric_price' => '1.67', 'mill' => 'Suzhou Nice', 'fabric_coo' => 'China', 'market_place' => 'Spain', 'cm' => '8.2', 'sam' => '82', 'min_value' => '0.1', 'fob' => '18.62', 'flx' => '1', 'sl' => '6'),
            6 => array('category' => 'PUFFER JACKET (FD)', 'style_number' => 'MBM-007', 'original_style_name' => 'Hindley RO', 'end_customer' => 'PEPE JEANS', 'description' => 'Men\'s Down Jacket', 'fabric_description' => '100% Recycled Poly, 210T 100% poly taffeta, 100% recycled fake down 650gram, 100% poly 1*1 rib, Skim', 'fabric_price' => '1.67', 'mill' => 'Suzhou Nice', 'fabric_coo' => 'China', 'market_place' => 'Spain', 'cm' => '10.7', 'sam' => '107', 'min_value' => '0.1', 'fob' => '23.95', 'flx' => '1', 'sl' => '7'),
            7 => array('category' => 'PUFFER JACKET (FD)', 'style_number' => 'MBM-008', 'original_style_name' => 'Jack camo', 'end_customer' => 'PEPE JEANS', 'description' => 'Men\'s Down Jacket', 'fabric_description' => '100% Recycled Basic Poly (AOP), 210T 100% poly taffeta, 100% recycled fake down 380gram, skim', 'fabric_price' => '3.5', 'mill' => 'Suzhou Nice', 'fabric_coo' => 'China', 'market_place' => 'Spain', 'cm' => '10', 'sam' => '100', 'min_value' => '0.1', 'fob' => '23.1', 'flx' => '1', 'sl' => '8'),
            8 => array('category' => 'PUFFER JACKET  (FD)', 'style_number' => 'MBM-009', 'original_style_name' => 'Coleridge', 'end_customer' => 'PEPE JEANS', 'description' => 'Men\'s Down Jacket', 'fabric_description' => '100% Nylon Micro Ribstop, 210T 100% poly taffeta, 100% recycled fake down 380gram, skim', 'fabric_price' => '1.80', 'mill' => 'Suzhou Nice', 'fabric_coo' => 'China', 'market_place' => 'Spain', 'cm' => '9.5', 'sam' => '95', 'min_value' => '0.1', 'fob' => '22.25', 'flx' => '1', 'sl' => '9'),
            9 => array('category' => 'PUFFER JACKET(Padding)', 'style_number' => 'MBM-010', 'original_style_name' => 'JUNIPER', 'end_customer' => 'PEPE JEANS', 'description' => 'Men\'s Padded Jacket', 'fabric_description' => 'Milky Basic 100% Nylon, 210T 100% poly taffeta, 100% recycled 180GSM padding, Skim', 'fabric_price' => '1.72', 'mill' => 'Suzhou Nice', 'fabric_coo' => 'China', 'market_place' => 'Spain', 'cm' => '8.5', 'sam' => '85', 'min_value' => '0.1', 'fob' => '24.25', 'flx' => '1', 'sl' => '10'),
            10 => array('category' => 'PUFFER JACKET (FD)', 'style_number' => 'MBM-011', 'original_style_name' => 'Jack Vest', 'end_customer' => 'PEPE JEANS', 'description' => 'Men\'s Fake Down Vest', 'fabric_description' => '100% Recycled Basic Poly ,  210T 100% poly taffeta, 100% recycled fake down 300gram, skim', 'fabric_price' => '1.67', 'mill' => 'Suzhou Nice', 'fabric_coo' => 'China', 'market_place' => 'Spain', 'cm' => '7.2', 'sam' => '72', 'min_value' => '0.1', 'fob' => '14.98', 'flx' => '2', 'sl' => '11'),
            11 => array('category' => 'PUFFER JACKET (FD)', 'style_number' => 'MBM-012', 'original_style_name' => 'SITA', 'end_customer' => 'PEPE JEANS', 'description' => 'Ladies Fake Down Vest.', 'fabric_description' => '100% Recycled Fine Cire Poly,  210T 100% poly taffeta, 100% recycled fake down 350gram, skim', 'fabric_price' => '1.80', 'mill' => 'Suzhou Nice', 'fabric_coo' => 'China', 'market_place' => 'Spain', 'cm' => '7.2', 'sam' => '72', 'min_value' => '0.1', 'fob' => '14.63', 'flx' => '1', 'sl' => '12'),
            12 => array('category' => 'PUFFER JACKET (FD)', 'style_number' => 'MBM-013', 'original_style_name' => 'Fanny', 'end_customer' => 'PEPE JEANS', 'description' => 'Ladies Down Jacket', 'fabric_description' => 'Shell: 100% Recycled Fine Cire Poly,              Lining1:210T 100% poly taffeta,                                     Down: 100% recycled fake down 350gram,                               Skim added for downproof', 'fabric_price' => '1.80', 'mill' => 'Suzhou Nice', 'fabric_coo' => 'China', 'market_place' => 'Spain', 'cm' => '8', 'sam' => '80', 'min_value' => '0.1', 'fob' => '18.53', 'flx' => '2', 'sl' => '13'),
            13 => array('category' => 'PUFFER JACKET (FD)', 'style_number' => 'MBM-014', 'original_style_name' => 'James', 'end_customer' => 'Pepe Jeans', 'description' => 'Men\'s Fake Down Jacket', 'fabric_description' => 'Shell: 100% Recycled Poly,Lining1:  210T 100% poly taffeta, Down: 100% recycled fake down 480gram, skimRib: 100% poly 1*1 rib,', 'fabric_price' => '1.80', 'mill' => 'Suzhou Nice', 'fabric_coo' => 'China', 'market_place' => 'Spain', 'cm' => '10', 'sam' => '105', 'min_value' => '0.095238095', 'fob' => '25.5', 'flx' => '2', 'sl' => '14'),
            14 => array('category' => 'PUFFER JACKET (FD)', 'style_number' => 'MBM-015', 'original_style_name' => 'JOHN', 'end_customer' => 'PEPE JEANS', 'description' => 'Men\'s Down Jacket', 'fabric_description' => 'Shell: 100% polyester,recycled poly, DWR finish, Lining 1 - 100% poly 210 T taffeta,Fake down:100%poly  fake down 750gram, Lining2: 100%poly downproof bagLining3: 100% poly micre pollar fleece', 'fabric_price' => '1.50', 'mill' => 'Suzhou Nice', 'fabric_coo' => 'China', 'market_place' => 'SPAIN', 'cm' => '14', 'sam' => '100', 'min_value' => '0.14', 'fob' => '29.1', 'flx' => '0', 'sl' => '15'),
            15 => array('category' => 'PUFFER JACKET  (RD)', 'style_number' => 'MBM-016', 'original_style_name' => 'N/A', 'end_customer' => 'Development', 'description' => 'Real down Ladies Jacket', 'fabric_description' => 'Shell: 100% polyester fine cire 300T, DWRLining1: 100% polyester 210T taffetaLining2:100% poly downproof fabricDown: Real down 315Gram', 'fabric_price' => '1.50', 'mill' => 'China', 'fabric_coo' => 'China', 'market_place' => 'N/A', 'cm' => '14', 'sam' => '120', 'min_value' => '0.116666667', 'fob' => '44.05', 'flx' => '2', 'sl' => '16'),
            16 => array('category' => 'PUFFER JACKET (RD)', 'style_number' => 'MBM-017', 'original_style_name' => 'N/A', 'end_customer' => 'Development', 'description' => 'Real down Man\'s Jacket', 'fabric_description' => 'Shell: 100% polyester 300T, DWRLining1: 100% polyester 210T taffetaLining2:100% poly downproof fabricDown: Real down 285Gram', 'fabric_price' => '1.50', 'mill' => 'China', 'fabric_coo' => 'China', 'market_place' => 'N/A', 'cm' => '10.78', 'sam' => '98', 'min_value' => '0.11', 'fob' => '38.13', 'flx' => '2', 'sl' => '17'),
            17 => array('category' => 'PUFFER JACKET (Padding)', 'style_number' => 'MBM-018', 'original_style_name' => 'DANTE', 'end_customer' => 'PEPE JEANS', 'description' => 'Padded Quilted Jacket', 'fabric_description' => 'Shell1: 100% Recycled Fine Cire PolyShell2: 100% poly soft shell,  Lining: 100% poly 210T taffeta, Padding: 100% recycled D/T padded 120GSM, skim', 'fabric_price' => '1.80', 'mill' => 'Suzhou Nice', 'fabric_coo' => 'China', 'market_place' => 'SPAIN', 'cm' => '9.84', 'sam' => '82', 'min_value' => '0.12', 'fob' => '16.8', 'flx' => '0', 'sl' => '18'),
            18 => array('category' => 'PUFFER JACKET (Padding)', 'style_number' => 'MBM-019', 'original_style_name' => 'MS10408244', 'end_customer' => 'M&S', 'description' => 'Ladies Puffer Jacket', 'fabric_description' => 'Shell: 100% Recycled Fine Cire Poly, Lining1: 210T 100% poly taffeta, Padded: 100%recycled padding 300GSM, Skim', 'fabric_price' => '1.50', 'mill' => 'Suzhou Nice', 'fabric_coo' => 'China', 'market_place' => 'UK', 'cm' => '15', 'sam' => '120', 'min_value' => '0.125', 'fob' => '24.6', 'flx' => '0', 'sl' => '19'),
            19 => array('category' => 'PUFFER JACKET (FD)', 'style_number' => 'MBM-020', 'original_style_name' => 'Down Vest', 'end_customer' => 'Pull & Bear', 'description' => 'Fake Down Women\'s  Jacket', 'fabric_description' => 'Shell: HIGH FILAMENT- 330 T, 100% POLY PONGEE FABRIC 50DX50D.100%POLYESTERLining  -100% polyester 210T taffataFake Down -100% polyester recycled fake down 450 GramRIB:100% polyester 1 X 1 Rib, 500 GSMSKIM: 100% polyester', 'fabric_price' => '1.42', 'mill' => 'Suzhou nice', 'fabric_coo' => 'China', 'market_place' => 'SPAIN', 'cm' => '7.9', 'sam' => '88', 'min_value' => '0.09', 'fob' => '16.55', 'flx' => '0', 'sl' => '20'),
            20 => array('category' => 'PUFFER JACKET (Padding)', 'style_number' => 'MBM-021', 'original_style_name' => '23M5GN01VB.B', 'end_customer' => 'Benetton', 'description' => 'Kid\'s/Boy\'s jacket', 'fabric_description' => 'Shell: 330 T, 100% POLY PONGEE FABRIC 50DX50D.100%POLYESTERLining 1  -100% polyester sherpa                                                                                          lining 2 -100% polyester 210 T taffataPadding : 100% polyester recycled padding , 60 (flap) & 200 (Body,Hood, Sleeve) GSM', 'fabric_price' => '1.45', 'mill' => 'Suzhou nice', 'fabric_coo' => 'China', 'market_place' => 'ITALY', 'cm' => '6.5', 'sam' => '65', 'min_value' => '0.1', 'fob' => '15.81', 'flx' => '0', 'sl' => '21'),
            21 => array('category' => 'PUFFER JACKET (Padding)', 'style_number' => 'MBM-022', 'original_style_name' => '23M5GN01T', 'end_customer' => 'Benetton', 'description' => 'Girl\'s jacket', 'fabric_description' => 'Shell: 330 T, 100% POLY PONGEE FABRIC 50DX50D.100%POLYESTERLining 1  -100% polyester fake far                                                                                       lining 2 -100% polyester 210 T taffataPadding : 100% polyester recycled padding , 150 (Body) & 80 (pkt,cuff,flap) GSM', 'fabric_price' => '1.45', 'mill' => 'Suzhou nice', 'fabric_coo' => 'China', 'market_place' => 'ITALY', 'cm' => '6.8', 'sam' => '68', 'min_value' => '0.1', 'fob' => '15.64', 'flx' => '0', 'sl' => '22'),
            22 => array('category' => 'PUFFER JACKET (Padding)', 'style_number' => 'MBM-023', 'original_style_name' => '23M5CN02Y', 'end_customer' => 'Benetton', 'description' => 'Boy\'s Jacket', 'fabric_description' => 'Shell: 330 T, 100% POLY PONGEE FABRIC 50DX50D.100%POLYESTERLining 1  -100% polyester Sherpha                                                                                 lining 2 -100% polyester 210 T taffataPadding : 100% polyester recycled padding , 200  (Body) & 80 (pkt,cuff,flap) GSM', 'fabric_price' => '1.45', 'mill' => 'Suzhou nice', 'fabric_coo' => 'China', 'market_place' => 'ITALY', 'cm' => '8.8', 'sam' => '88', 'min_value' => '0.1', 'fob' => '20.73', 'flx' => '0', 'sl' => '23'),
            23 => array('category' => 'PUFFER JACKET (Padding)', 'style_number' => 'MBM-024', 'original_style_name' => '23A-23M5CN02W', 'end_customer' => 'Benetton', 'description' => 'Girl\'s Parka jacket', 'fabric_description' => 'Shell: 330 T, 100% POLY PONGEE FABRIC 50DX50D.100%POLYESTERLining 1  -100% polyester fake far                                                                                  lining 2 -100% polyester 210 T taffataPadding : 100% polyester recycled padding , 150  (Body) & 80 (pkt,sleeve, cuff,flap) GSM RIB : 100% polyester 1 X 1 Rib, 500 GSM', 'fabric_price' => '1.45', 'mill' => 'Suzhou nice', 'fabric_coo' => 'China', 'market_place' => 'ITALY', 'cm' => '6.8', 'sam' => '68', 'min_value' => '0.1', 'fob' => '18.83', 'flx' => '0', 'sl' => '24'),
            24 => array('category' => 'PUFFER JACKET (Padding)', 'style_number' => 'MBM-025', 'original_style_name' => '212HJK004-230', 'end_customer' => 'OVS', 'description' => 'Padded Jacket with Hood', 'fabric_description' => 'Shell: 100%  POLY 300T Pongee                Lining 1 - 100% recycled Ploy 210T Taffeta                                     Padding - 100% poly soft padding , 300 GSM', 'fabric_price' => '1.05', 'mill' => 'Jiaxing Layo Imp. & Exp. Ltd', 'fabric_coo' => 'China', 'market_place' => 'ITALY', 'cm' => '3.5', 'sam' => '50', 'min_value' => '0.07', 'fob' => '8.95', 'flx' => '0', 'sl' => '25'),
            25 => array('category' => 'PUFFER JACKET (Padding)', 'style_number' => 'MBM-026', 'original_style_name' => '212HJK076-227', 'end_customer' => 'OVS', 'description' => 'Padded Jacket with Hood', 'fabric_description' => 'Shell: 100% Poly 300T Pongee                    Lining 1 - 100% recycled poly 190T Taffeta                                        Padding : 100% poly 220 GSM soft padding', 'fabric_price' => '1.10', 'mill' => 'Suzhou Duwei International', 'fabric_coo' => 'China', 'market_place' => 'ITALY', 'cm' => '2.1', 'sam' => '42', 'min_value' => '0.05', 'fob' => '6.2', 'flx' => '0', 'sl' => '26'),
            26 => array('category' => 'PUFFER JACKET (Padding)', 'style_number' => 'MBM-027', 'original_style_name' => 'Ski Parka', 'end_customer' => 'Ski Dubai', 'description' => 'Ladies Parka', 'fabric_description' => 'Shell1: 100%Poly ripstop, DWRLining1: 100% poly 210T polyLining2: 100% poly 280T NylonPadding: 100% poly D/T 300GSM padding', 'fabric_price' => '1.6', 'mill' => 'Suzhou Nice', 'fabric_coo' => 'China', 'market_place' => 'N/A', 'cm' => '7.92', 'sam' => '72', 'min_value' => '0.11', 'fob' => '25.42', 'flx' => '0', 'sl' => '27'),
            27 => array('category' => 'PARKA (Padding)', 'style_number' => 'MBM-028', 'original_style_name' => 'Sherpa Jacket', 'end_customer' => 'PEPE JEANS', 'description' => 'Ladies Padded Jacket', 'fabric_description' => 'Shell: 100% polyester ,Recycled poly.Lining 1 - 100% poly 210 T taffeta,Lining 2 - 100% poly  fur,Lining 3: 100% recycled padded 200GSM', 'fabric_price' => '1.65', 'mill' => 'Suzhou', 'fabric_coo' => 'China', 'market_place' => 'Spain', 'cm' => '11.1', 'sam' => '90', 'min_value' => '0.12', 'fob' => '26.7', 'flx' => '0', 'sl' => '28'),
            28 => array('category' => 'PARKA', 'style_number' => 'MBM-029', 'original_style_name' => 'Windbreaker', 'end_customer' => 'Development', 'description' => 'Ladies Windbreaker Parka', 'fabric_description' => 'Shell: 100% poly twill, Lining - 100% poly 210 T taffeta', 'fabric_price' => '1.70', 'mill' => 'Local BD', 'fabric_coo' => 'Local BD', 'market_place' => 'Local BD', 'cm' => '3.7', 'sam' => '37', 'min_value' => '0.1', 'fob' => '10.35', 'flx' => '0', 'sl' => '29'),
            29 => array('category' => 'Parka (Padding)', 'style_number' => 'MBM-030', 'original_style_name' => 'Brenne', 'end_customer' => 'O\'Neill', 'description' => 'Ladies Parka', 'fabric_description' => 'Shell: 74% cotton 26% poly, P/D, W/R, 180GSMLining1: 100% poly 210T affetaLining2: 100% poly fake furLining3: 100% poly pollar fleecePadding: 100% poly D/T 200GSM padded', 'fabric_price' => '3.40', 'mill' => 'Suzhou Seeya', 'fabric_coo' => 'China', 'market_place' => 'N/A', 'cm' => '12.6', 'sam' => '105', 'min_value' => '0.12', 'fob' => '33.2', 'flx' => '0', 'sl' => '30'),
            30 => array('category' => 'Parka (Padding)', 'style_number' => 'MBM-031', 'original_style_name' => 'Lewis reversible', 'end_customer' => 'O\'Neill', 'description' => 'Ladies parka', 'fabric_description' => 'Shell1: 100%POLYESTER POPLIN FD 150T 150D×150D/2,175GSMShell2: 100% fine cire poly, DWRLining1: 100% poly fake furPadding: 100% poly D/T 200GSM padding', 'fabric_price' => '2.40', 'mill' => 'Suzhou Nice', 'fabric_coo' => 'China', 'market_place' => 'N/A', 'cm' => '12.6', 'sam' => '105', 'min_value' => '0.12', 'fob' => '33.25', 'flx' => '0', 'sl' => '31'),
            31 => array('category' => 'Ladies Parka (Padding)', 'style_number' => 'MBM-032', 'original_style_name' => 'Strawman', 'end_customer' => 'N/A', 'description' => 'Ladies parka', 'fabric_description' => 'Shell1: 100%POLYESTER POPLIN FD 150T 150D×150D/2,175GSMShell2: 100% fine cire poly, DWRLining1: 100% poly fake furPadding: 100% poly D/T 200GSM padding', 'fabric_price' => '2.40', 'mill' => 'Suzhou Nice', 'fabric_coo' => 'China', 'market_place' => 'N/A', 'cm' => '12.6', 'sam' => '105', 'min_value' => '0.12', 'fob' => '33.25', 'flx' => '0', 'sl' => '32'),
            32 => array('category' => 'Hi - Vis Workwear', 'style_number' => 'MBM-033', 'original_style_name' => 'Hi - Vis  2 in 1', 'end_customer' => 'Viking Rubber Co.', 'description' => 'Hi vis Jacket', 'fabric_description' => 'Shell: 100% polyester, ripstop PU coated,Shell2: 100% polyester, ripstop PU coated,Lining 1 - 100% poly meshLining 2 - 100% poly polar fleece,Lining3: 100% poly 210T taffetaLining4: 100% poly pongePadding: 100% poly D/T  300 GSM', 'fabric_price' => '2.80', 'mill' => 'Suzhou Nice', 'fabric_coo' => 'China', 'market_place' => 'Denmark', 'cm' => '36.75', 'sam' => '245', 'min_value' => '0.15', 'fob' => '82.2', 'flx' => '0', 'sl' => '33'),
            33 => array('category' => 'Hi - Vis Workwear', 'style_number' => 'MBM-034', 'original_style_name' => 'Hi - vis work wear', 'end_customer' => 'Viking Rubber Co.', 'description' => 'Hi vis Jacket', 'fabric_description' => 'Shell: 100% poly,150D*150D one side brushed fleece, Lining1: 100% poly 210T taffetaLining2: 100% poly meshPadding: 300GSM padding', 'fabric_price' => '2.40', 'mill' => 'Local BD', 'fabric_coo' => 'China', 'market_place' => 'Denmark', 'cm' => '16.1', 'sam' => '115', 'min_value' => '0.14', 'fob' => '36.52', 'flx' => '0', 'sl' => '34'),
            34 => array('category' => 'Hi - Vis Workwear', 'style_number' => 'MBM-035', 'original_style_name' => 'HI vis Waistcoat', 'end_customer' => 'Arco', 'description' => 'Hi vis Waistcoat', 'fabric_description' => 'Shell: 100% polyester mesh, Birds eye constructionLining: 100% poly 210T taffeta', 'fabric_price' => '1.10', 'mill' => 'China', 'fabric_coo' => 'China', 'market_place' => 'UK', 'cm' => '2', 'sam' => '20', 'min_value' => '0.1', 'fob' => '7.85', 'flx' => '0', 'sl' => '35'),
            35 => array('category' => 'Hi - Vis Workwear', 'style_number' => 'MBM-036', 'original_style_name' => 'HI vis hood soft shell', 'end_customer' => 'Arco', 'description' => 'HI vis Hood Soft Shell', 'fabric_description' => 'Shell: 100% poly softshell', 'fabric_price' => '2.60', 'mill' => 'China', 'fabric_coo' => 'China', 'market_place' => 'UK', 'cm' => '5.9', 'sam' => '59', 'min_value' => '0.1', 'fob' => '18.2', 'flx' => '0', 'sl' => '36'),
            36 => array('category' => 'Hi - Vis Workwear', 'style_number' => 'MBM-037', 'original_style_name' => 'HI vis over trouser', 'end_customer' => 'Viking Rubber Co.', 'description' => 'HI vis  Trouser', 'fabric_description' => 'Shell:100% polyester, ripstop, Inside PU coated,Lining 1 -100% poly  210 T taffeta,Padding: 300 GSM padding', 'fabric_price' => '2.80', 'mill' => 'China', 'fabric_coo' => 'China', 'market_place' => 'Denmark', 'cm' => '7', 'sam' => '70', 'min_value' => '0.1', 'fob' => '27.52', 'flx' => '0', 'sl' => '37'),
            37 => array('category' => 'SKI Jacket (Padding)', 'style_number' => 'MBM-038', 'original_style_name' => 'Ski Jacket', 'end_customer' => 'O\'Neill', 'description' => 'Ladies SKI Jacket', 'fabric_description' => 'Shell: 100%POLYESTER POPLIN FD 150T 150D×150D/2,175GSM,Lining 1 -100% poly tricot, Lining 2 - 100% poly sherpa, Lining3:100% poly 210T taffetaLining 4 - 92%poly 8% spandex neoprin, Padding: 200GSM padding', 'fabric_price' => '2.40', 'mill' => 'Suzhou', 'fabric_coo' => 'China', 'market_place' => 'CANADA', 'cm' => '15.6', 'sam' => '130', 'min_value' => '0.12', 'fob' => '33.51', 'flx' => '0', 'sl' => '38'),
            38 => array('category' => 'SKI Jacket (Padding)', 'style_number' => 'MBM-039', 'original_style_name' => 'Ski Jacket', 'end_customer' => 'O\'Neill', 'description' => 'Ladies SKI Jacket', 'fabric_description' => '100%POLYESTER POPLIN FD 150T 150D×150D/2,175GSM±10,57"/58", Lining 1 -100% poly 210T taffeta, Lining 2 - 100% poly Tricot, lining 3 -92% poly 8%spandex neuprin, lining 4 - fur 100% poly, L5: 100% poly sherpa padding - 200 GSM', 'fabric_price' => '2.40', 'mill' => 'Suzhou', 'fabric_coo' => 'China', 'market_place' => 'CANADA', 'cm' => '15', 'sam' => '125', 'min_value' => '0.12', 'fob' => '34.85', 'flx' => '2', 'sl' => '39'),
            39 => array('category' => 'SKI Jacket (Padding)', 'style_number' => 'MBM-040', 'original_style_name' => 'Ski Jacket', 'end_customer' => 'O\'Neill', 'description' => 'Men\'s SKI Jacket', 'fabric_description' => 'Shell: 100%POLYESTER POPLIN FD 150T 150D×150D/2,175GSM,Lining 1 -100% poly 210T taffeta,Lining 2 -100% poly Tricot,Lining3: 92% poly 8% spandex neoprin,Padding: 100% poly D/T padding - 200 GSM', 'fabric_price' => '2.40', 'mill' => 'Suzhou', 'fabric_coo' => 'China', 'market_place' => 'CANADA', 'cm' => '16.2', 'sam' => '135', 'min_value' => '0.12', 'fob' => '34.5', 'flx' => '0', 'sl' => '40'),
            40 => array('category' => 'SKI Jacket (Padding)', 'style_number' => 'MBM-041', 'original_style_name' => 'Ski Jacket', 'end_customer' => 'O\'Neill', 'description' => 'Men\'s SKI Jacket', 'fabric_description' => 'Shell: 100%POLYESTER POPLIN FD 150T 150D×150D/2,175GSM,Lining 1 -100% poly 210T taffeta,Lining 2 - 100% poly Tricot,Padding: 100% poly D/T padding - 200 GSM', 'fabric_price' => '2.40', 'mill' => 'Suzhou', 'fabric_coo' => 'China', 'market_place' => 'CANADA', 'cm' => '16.56', 'sam' => '138', 'min_value' => '0.12', 'fob' => '34.46', 'flx' => '0', 'sl' => '41'),
            41 => array('category' => 'SKI Jacket (Padding)', 'style_number' => 'MBM-042', 'original_style_name' => 'Ski Jacket', 'end_customer' => 'O\'Neill', 'description' => 'Men\'s SKI Jacket', 'fabric_description' => 'Shell:100%POLYESTER POPLIN FD 150T 150D×150D/2,175GSMLining 1 -100% poly tricot,Lining 2 -100% poly 210T taffeta, Lining3:92% poly 8% spandex neoprene,Padded: 100% poly D/T padding 200GSM', 'fabric_price' => '2.40', 'mill' => 'Suzhou', 'fabric_coo' => 'China', 'market_place' => 'CANADA', 'cm' => '16.8', 'sam' => '140', 'min_value' => '0.12', 'fob' => '34.2', 'flx' => '0', 'sl' => '42'),
            42 => array('category' => 'SOFT SHELL JACKET', 'style_number' => 'MBM-043', 'original_style_name' => 'HA 6132', 'end_customer' => 'HUNTER', 'description' => 'Anorak 3 in 1 Jacket', 'fabric_description' => 'Shell: 10000MM WATER PROOF AND 5000 BREATHABLE,SOFT SHELL 3 LAYERS BONDED 300GSM , 97% poly, 3% elastane.                                                                Lining 1: 100% Poly 210T Taffeta', 'fabric_price' => '2.59', 'mill' => 'SUZHOU CHENGKE TEXTILE Co', 'fabric_coo' => 'China', 'market_place' => 'UK', 'cm' => '25.61', 'sam' => '130', 'min_value' => '0.2', 'fob' => '50', 'flx' => '2', 'sl' => '43'),
            43 => array('category' => 'SOFT SHELL JACKET', 'style_number' => 'MBM-044', 'original_style_name' => 'Autumn Jacket', 'end_customer' => 'HUNTER', 'description' => 'Soft shell Jacket', 'fabric_description' => 'Shell: 100% polyester soft shell, 70D*70DLining1: 100% poly AOP taffeta Lining2:100% poly 1*1 rib  Padding: 100% Polyyester D/T , WT-100GSM', 'fabric_price' => '4.35', 'mill' => 'Reo Eco', 'fabric_coo' => 'China', 'market_place' => 'UK', 'cm' => '10.2', 'sam' => '85', 'min_value' => '0.12', 'fob' => '26.34', 'flx' => '0', 'sl' => '44'),
            44 => array('category' => 'SOFT SHELL JACKET', 'style_number' => 'MBM-045', 'original_style_name' => 'Windproof Jacket', 'end_customer' => 'HUNTER', 'description' => 'Softshell Overcoat', 'fabric_description' => 'Shell: 100% polyester soft shell, 70D*70D,     Lining: 100% poly 210T taffeta', 'fabric_price' => '4.35', 'mill' => 'Suzhou', 'fabric_coo' => 'China', 'market_place' => 'UK', 'cm' => '14.7', 'sam' => '105', 'min_value' => '0.14', 'fob' => '35.78', 'flx' => '0', 'sl' => '45'),
            45 => array('category' => 'SOFT SHELL JACKET', 'style_number' => 'MBM-046', 'original_style_name' => '0074396', 'end_customer' => 'Ben sherman', 'description' => 'Men\'s Overcoat', 'fabric_description' => 'Shell : 100% CTN 40S *40S / 133*72  BONDED 3 LAYER  INTERLOCK WITH KNITTING BONDED  TOP SIDE DWR MIDDLE: TPU FLIM COTING 3000 MM  DWR   270-275 GSM                                                                      Lining1: 100% poly twill                                                Lining2: 100% poly house check                            Lining3: 100% poly 210T taffeta', 'fabric_price' => '3.50', 'mill' => 'Wujiang Dongheng com. Ltd', 'fabric_coo' => 'China', 'market_place' => 'USA', 'cm' => '6', 'sam' => '60', 'min_value' => '0.1', 'fob' => '20.8', 'flx' => '0', 'sl' => '46'),
            46 => array('category' => 'SOFT SHELL JACKET', 'style_number' => 'MBM-047', 'original_style_name' => 'Harrington', 'end_customer' => 'Ben Sherman', 'description' => 'Softshell jacket', 'fabric_description' => 'Shell: ACE : 100% CTN 40S *40S / 133*72  BONDED 3 LAYER  INTERLOCK WITH KNITTING BONDED  TOP SIDE DWR MIDDLE: TPU FLIM COTING 3000 MM  DWR      270-275 GSM Lining 1 - 100% cotton Flannel', 'fabric_price' => '3.50', 'mill' => 'Wujiang Dongheng com. Ltd', 'fabric_coo' => 'China', 'market_place' => 'USA', 'cm' => '5.3', 'sam' => '53', 'min_value' => '0.1', 'fob' => '17.93', 'flx' => '0', 'sl' => '47'),
            47 => array('category' => 'WORK WEAR', 'style_number' => 'MBM-048', 'original_style_name' => 'Geride', 'end_customer' => 'Co cos', 'description' => 'Men\'s Long Sleeve Jacket', 'fabric_description' => 'Shell- 97% Cotton 3 % Elastane Corduroy Fabric, Lining- CVC 65%/35% twill AOP.', 'fabric_price' => '4.25', 'mill' => 'A textile Fuzian', 'fabric_coo' => 'China', 'market_place' => 'Japan', 'cm' => '5', 'sam' => '66', 'min_value' => '0.08', 'fob' => '16.3', 'flx' => '2', 'sl' => '48'),
            48 => array('category' => 'WORK WEAR', 'style_number' => 'MBM-049', 'original_style_name' => '2280', 'end_customer' => 'XEBEC', 'description' => 'Men\'s Long Sleeve Jacket', 'fabric_description' => 'Shell- 97% Cotton 3% Spandex, Twill, Lining- 100% Poly Taffeta', 'fabric_price' => '3.10', 'mill' => 'Sunday Trading Hongkong Ltd', 'fabric_coo' => 'Vietnam', 'market_place' => 'Japan', 'cm' => '5.1', 'sam' => '61', 'min_value' => '0.08', 'fob' => '13.7', 'flx' => '2', 'sl' => '49'),
            49 => array('category' => 'WORK WEAR', 'style_number' => 'MBM-050', 'original_style_name' => '2283', 'end_customer' => 'XEBEC', 'description' => 'Men\'s  Cargo', 'fabric_description' => 'Shell- 97% Cotton 3% Spandex, Twill , Pocketing: 100% Poly Taffeta', 'fabric_price' => '3.1', 'mill' => 'Sunday Trading Hongkong Ltd', 'fabric_coo' => 'Vietnam', 'market_place' => 'Japan', 'cm' => '4.3', 'sam' => '51', 'min_value' => '0.08', 'fob' => '12', 'flx' => '2', 'sl' => '50'),
            50 => array('category' => 'WORK WEAR', 'style_number' => 'MBM-051', 'original_style_name' => '2233', 'end_customer' => 'XEBEC', 'description' => 'Men\'s Long Sleeve Shirt', 'fabric_description' => 'Shell- 98% Cotton 2% Poly, Satin With Slub Effect Pocketing- 100% polyester Taffeta', 'fabric_price' => '3', 'mill' => 'Sunday Trading Hongkong Ltd', 'fabric_coo' => 'Vietnam', 'market_place' => 'Japan', 'cm' => '4.3', 'sam' => '48', 'min_value' => '0.09', 'fob' => '11.2', 'flx' => '2', 'sl' => '51'),
            51 => array('category' => 'WORK WEAR', 'style_number' => 'MBM-052', 'original_style_name' => '2276', 'end_customer' => 'XEBEC', 'description' => 'Men\'s Cargo', 'fabric_description' => 'Shell: 98% Cotton 2% Poly, Satin With Slub Effect                           Pocketing- 100% Poly Taffeta', 'fabric_price' => '3', 'mill' => 'Sunday Trading Hongkong Ltd', 'fabric_coo' => 'Vietnam', 'market_place' => 'Japan', 'cm' => '4.5', 'sam' => '58', 'min_value' => '0.08', 'fob' => '14.8', 'flx' => '2', 'sl' => '52'),
            52 => array('category' => 'WORK WEAR', 'style_number' => 'MBM-053', 'original_style_name' => '2240', 'end_customer' => 'XEBEC', 'description' => 'Men\'s Long Sleeve Jacket', 'fabric_description' => 'Shell: 98% Cotton 2% Poly, Canvas                                  Lining: 100% poly Taffeta', 'fabric_price' => '4.1', 'mill' => 'Shanghai Hongkong Textile, China', 'fabric_coo' => 'China', 'market_place' => 'Japan', 'cm' => '5', 'sam' => '58', 'min_value' => '0.09', 'fob' => '15.2', 'flx' => '2', 'sl' => '53'),
            53 => array('category' => 'WORK WEAR', 'style_number' => 'MBM-054', 'original_style_name' => '2243', 'end_customer' => 'XEBEC', 'description' => 'Men\'s Cargo Pant', 'fabric_description' => 'Shell: 98% Cotton 2% Poly, Canvas                                  Lining: 100% poly Taffeta', 'fabric_price' => '4.1', 'mill' => 'Shanghai Hongkong Textile, China', 'fabric_coo' => 'China', 'market_place' => 'Japan', 'cm' => '4.1', 'sam' => '47', 'min_value' => '0.09', 'fob' => '14.05', 'flx' => '2', 'sl' => '54'),
            54 => array('category' => 'WORK WEAR', 'style_number' => 'MBM-055', 'original_style_name' => '8305', 'end_customer' => 'XEBEC', 'description' => 'Men\'s Trouser', 'fabric_description' => 'Shell: 88% Cotton 12% Spandex, Plain Weave, 4 Way stress, Woven', 'fabric_price' => '4.1', 'mill' => 'A textile Fuzian', 'fabric_coo' => 'China', 'market_place' => 'Japan', 'cm' => '4.5', 'sam' => '52', 'min_value' => '0.09', 'fob' => '13.5', 'flx' => '2', 'sl' => '55'),
            55 => array('category' => 'WORK WEAR', 'style_number' => 'MBM-056', 'original_style_name' => '8308', 'end_customer' => 'XEBEC', 'description' => 'Men\'s Jacket', 'fabric_description' => 'Shell: 88% Cotton 12% Spandex, Plain Weave, 4 Way stress, Woven', 'fabric_price' => '4.1', 'mill' => 'A textile Fuzian', 'fabric_coo' => 'China', 'market_place' => 'Japan', 'cm' => '5.2', 'sam' => '70', 'min_value' => '0.07', 'fob' => '15.1', 'flx' => '2', 'sl' => '56'),
            56 => array('category' => 'WORKWEAR', 'style_number' => 'MBM-057', 'original_style_name' => 'CSJ50', 'end_customer' => 'Sanmar', 'description' => 'Heavy Jacket', 'fabric_description' => 'Shell - 100% Cotton Canvas 7+7x10/2/86 x 24 Peach Finish - 12 Oz (Oxford) Body Lining 1-  100% Poly brushed Tricot. Body lining 2 - 100 % Acrylic Yarn dyed FLANELSleeve lining -  210T Polyester TAFFETA', 'fabric_price' => '2.80', 'mill' => 'Akij fabric mill', 'fabric_coo' => 'Local BD', 'market_place' => 'USA', 'cm' => '3.4', 'sam' => '70', 'min_value' => '0.05', 'fob' => '18.78', 'flx' => '0', 'sl' => '57'),
            57 => array('category' => 'WORKWEAR', 'style_number' => 'MBM-058', 'original_style_name' => 'CSJ41', 'end_customer' => 'Sanmar', 'description' => 'Heavy Jacket', 'fabric_description' => 'Shell 1 -  100% Cotton Canvas 7+7x10/2/86 x 24 Peach Finish - 12 OzRib - 100% polyester 2*2Body Lining  - 100% Poly brushed Tricot.Sleeve linning -  210T Polyester TAFFETA@57"', 'fabric_price' => '2.80', 'mill' => 'Akij fabric mill', 'fabric_coo' => 'Local BD', 'market_place' => 'USA', 'cm' => '6.25', 'sam' => '70', 'min_value' => '0.089285714', 'fob' => '22.31', 'flx' => '0', 'sl' => '58'),
            58 => array('category' => 'Rainwear', 'style_number' => 'MBM-059', 'original_style_name' => 'H4000015', 'end_customer' => 'HUK', 'description' => 'Rain wear', 'fabric_description' => 'Shell:100% poly, 240T/75D pongee laminated with transfer membrane AOP, 5K/5K, JIS, 1099B1/JIS 1092, C6 DWR', 'fabric_price' => '2.90', 'mill' => 'Asian american globar Ltd', 'fabric_coo' => 'China', 'market_place' => 'USA', 'cm' => '4.73', 'sam' => '43', 'min_value' => '0.11', 'fob' => '18.25', 'flx' => '0', 'sl' => '59'),
            59 => array('category' => 'Rainwear', 'style_number' => 'MBM-060', 'original_style_name' => 'H4000016', 'end_customer' => 'HUK', 'description' => 'Rainwear Trouser', 'fabric_description' => 'Shell:100% poly, 240T/75D pongee laminated with transfer membrane AOP, 5K/5K, JIS, 1099B1/JIS 1092, C6 DWR', 'fabric_price' => '2.90', 'mill' => 'Asian american globar Ltd', 'fabric_coo' => 'China', 'market_place' => 'USA', 'cm' => '7.2', 'sam' => '60', 'min_value' => '0.12', 'fob' => '17.83', 'flx' => '0', 'sl' => '60'),
            60 => array('category' => 'Rainwear', 'style_number' => 'MBM-061', 'original_style_name' => 'Fish Hippie', 'end_customer' => 'Fish Hippie', 'description' => 'Rain wear Jacket', 'fabric_description' => 'Shell: 100% polyester, nylon ripstop 40D * 40D, inside AOP, Waterproff', 'fabric_price' => '2.90', 'mill' => 'Asian american globar Ltd', 'fabric_coo' => 'China', 'market_place' => 'USA', 'cm' => '9.22', 'sam' => '68', 'min_value' => '0.135588235', 'fob' => '20.15', 'flx' => '0', 'sl' => '61'),
            61 => array('category' => 'Rainwear', 'style_number' => 'MBM-062', 'original_style_name' => '222LJK005-230', 'end_customer' => 'OVS', 'description' => 'Rain wear', 'fabric_description' => 'Shell: 100% polyester, PU coated, water repelent Lining1: 100% poly  polar fleeceLining2: 100% poly  210 T taffeta , 80 GSM padding', 'fabric_price' => '2.58', 'mill' => 'Reo Eco', 'fabric_coo' => 'China', 'market_place' => 'ITALY', 'cm' => '4.15', 'sam' => '55', 'min_value' => '0.075454545', 'fob' => '12.3', 'flx' => '0', 'sl' => '62'),
            62 => array('category' => 'Rainwear', 'style_number' => 'MBM-063', 'original_style_name' => '231LJK006-222', 'end_customer' => 'OVS', 'description' => 'Rain Jacket with Hood', 'fabric_description' => 'Shell: 100% poly ,75D*75D,Ivory coating, 115 GSM                Lining 1 - 65% poly 35% cotton S/J  180 GSM                                      Lining 2 - 100% poly 210T Taffeta', 'fabric_price' => '2.20', 'mill' => 'Suzhou Duwei International', 'fabric_coo' => 'China', 'market_place' => 'ITALY', 'cm' => '3', 'sam' => '38', 'min_value' => '0.078947368', 'fob' => '10.95', 'flx' => '0', 'sl' => '63'),
            63 => array('category' => 'Fake Leather', 'style_number' => 'MBM-064', 'original_style_name' => 'Fake Leather Jacket-1', 'end_customer' => 'Development', 'description' => 'Leather Jacket', 'fabric_description' => 'Shell: 100% polyester, PU coated, water repelent.                                                                                              Lining - 100% poly 380T 70D*70D ribstop                      Lining: 100% poly 80GSM needle punch', 'fabric_price' => '2.80', 'mill' => 'Reo Eco', 'fabric_coo' => 'China', 'market_place' => 'N/A', 'cm' => '9', 'sam' => '74', 'min_value' => '0.121621622', 'fob' => '21.32', 'flx' => '0', 'sl' => '64'),
            64 => array('category' => 'Fake Leather', 'style_number' => 'MBM-065', 'original_style_name' => 'Fake Leather - 3', 'end_customer' => 'Development', 'description' => 'Fake leather jacket', 'fabric_description' => 'Shell: 100% polyester, PU coated, water repelent.', 'fabric_price' => '2.80', 'mill' => 'Reo Eco', 'fabric_coo' => 'China', 'market_place' => 'N/A', 'cm' => '7.15', 'sam' => '65', 'min_value' => '0.11', 'fob' => '16.55', 'flx' => '0', 'sl' => '65'),
            65 => array('category' => 'Leather Jacket', 'style_number' => 'MBM-066', 'original_style_name' => 'Fake Leather -4', 'end_customer' => 'TBA', 'description' => 'Ladies parka', 'fabric_description' => 'Shell: 100% polyester, PU coated, water repelent.    Lining1: 100% poly 210T tatffetaPadding: 100% poly D/T 90GSM Padding', 'fabric_price' => '2.80', 'mill' => 'Reo Eco', 'fabric_coo' => 'China', 'market_place' => 'N/A', 'cm' => '7.7', 'sam' => '70', 'min_value' => '0.11', 'fob' => '33.25', 'flx' => '0', 'sl' => '66'),
            66 => array('category' => 'Leather Jacket (FD)', 'style_number' => 'MBM-067', 'original_style_name' => 'Brinne Puffer', 'end_customer' => 'O\'NEILL', 'description' => 'Leather Jacket', 'fabric_description' => 'Shell: 100% polyester, PU coated, water repelent.  Lining1: 100% poly 210T taffetaLining2: 100% poly Downproof fabric  Lining3: 100% poly sherpaDown: 100% poly Fake down', 'fabric_price' => '2.80', 'mill' => 'Reo Eco', 'fabric_coo' => 'China', 'market_place' => 'N/A', 'cm' => '7.37', 'sam' => '67', 'min_value' => '0.11', 'fob' => '22.42', 'flx' => '0', 'sl' => '67'),
            67 => array('category' => 'BOMBER JACKET', 'style_number' => 'MBM-068', 'original_style_name' => 'Jake', 'end_customer' => 'PEPE JEANS', 'description' => 'Men\'s Bomber Jacket', 'fabric_description' => '100% Recycled Poly, 210T 100% poly taffeta, 90GSM padding, 100% poly 1*1 rib', 'fabric_price' => '1.67', 'mill' => 'Suzhou Nice', 'fabric_coo' => 'China', 'market_place' => 'Spain', 'cm' => '6.1', 'sam' => '55', 'min_value' => '0.11', 'fob' => '15.23', 'flx' => '1', 'sl' => '68'),
            68 => array('category' => 'BOMBER JACKET', 'style_number' => 'MBM-069', 'original_style_name' => 'Greenfield', 'end_customer' => 'PEPE JEANS', 'description' => 'Boy\'s Bomber Jacket', 'fabric_description' => 'Milky Basic 100% Nylon, 210T 100% poly taffeta, 90GSM padding, 100% poly 1*1 rib', 'fabric_price' => '1.72', 'mill' => 'Suzhou Nice', 'fabric_coo' => 'China', 'market_place' => 'Spain', 'cm' => '4.2', 'sam' => '45', 'min_value' => '0.09', 'fob' => '15.6', 'flx' => '1', 'sl' => '69'),
        );
        if(count($data) > 0){
            $chunk = collect($data)->chunk(20);
            // dd($chunk);
            foreach ($chunk as $key => $n) {        
                DB::table('style_info_samples')->insertOrIgnore(collect($n)->toArray());
            }
        }
        return 'success';
    }
} 

