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
use App\Models\Hr\AttendanceBonusConfig;
use App\Models\Hr\Benefits;
use App\Models\Hr\Bills;
use App\Models\Hr\HolidayRoaster;
use App\Models\Hr\HrMonthlySalary;
use App\Models\Hr\Leave;
use App\Models\Hr\SalaryAddDeduct;
use App\Models\Hr\SalaryAdjustMaster;
use App\Models\Hr\YearlyHolyDay;
use App\Repository\Hr\AttDataProcessRepository;
use App\Repository\Hr\AttendanceProcessRepository;
use App\Repository\Hr\RecruitmentRepository;
use App\Repository\Hr\SalaryRepository;
use App\Repository\Hr\ShiftRepository;
use Carbon\Carbon;
use Carbon\CarbonImmutable;
use DB, File;
use Illuminate\Http\Request;
use Rap2hpoutre\FastExcel\FastExcel;
use Spatie\Activitylog\Models\Activity;

class TestXYZController extends Controller
{
    public $attProcess;
    public $salary;
    public $shiftRepository;
    public $attDataProcess;
    public $recruit;

    function __construct(AttendanceProcessRepository $attProcess, SalaryRepository $salary, ShiftRepository $shiftRepository, AttDataProcessRepository $attDataProcess, RecruitmentRepository $recruit)
    {
        $this->attProcess = $attProcess;
        $this->salary = $salary;
        $this->shiftRepository = $shiftRepository;
        $this->attDataProcess = $attDataProcess;
        $this->recruit = $recruit;
    }
    public function rfidUpdate()
    {
        

        // $queue = (new ProcessDailyActivity())
        //         ->delay(Carbon::now()->addSeconds(2));
        //         dispatch($queue);
        // return "success";
        
        return $this->manualBillEntry();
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

    public function otNewCheck($value='')
    {
        $tb = 'hr_attendance_mbm';
        $get = DB::table($tb)
        ->where('in_date','>=', '2021-08-01')
        ->where('in_date','<=', '2021-08-31')
        ->where('ot_hour', '>', 0)
        ->get();

        $da = [];
        foreach($get as $d){
            $ex = explode('.', $d->ot_hour);
            if($ex[1] > 0 && $ex[1] < 170){
                if($v->in_time && $v->out_time){
                    $queue = (new ProcessAttendanceOuttime($tb, $d->id, 1))
                        ->delay(Carbon::now()->addSeconds(2));
                        dispatch($queue);
                } 
            }
        }
        return $da;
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
        // $getData = DB::table('hr_attendance_ceil AS m')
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
        $tb = 'hr_attendance_cew AS m';
        $tb1 = 'hr_attendance_cew';
        $uniti = [8];
        $aunit = 8;
        $getBasic = DB::table('hr_as_basic_info')
        ->where('as_ot', 1)
        ->whereIn('as_unit_id', $uniti)
        ->where('as_status', 1)
        ->pluck('as_id');
        $getat = [];
        for($i=1; $i<=31; $i++) {
            $getData = DB::table($tb)
            ->select('ba.associate_id', 'ba.as_oracle_code', 'ba.as_department_id', 'ba.as_section_id', 'ba.as_name','m.*', 'b.hr_shift_end_time', 'b.hr_shift_break_time')
            ->where('m.in_date', '2021-07-'.$i)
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
        return (new FastExcel(collect($d)))->download('Ot missing.xlsx');
        
    }

    public function lateCheck()
    {
        $section = section_by_id();
        $department = department_by_id();
        $d = [];
        $tb = 'hr_attendance_mbm';
        $tableName = $tb.' AS m';
        $asUnit = [1,4,5];
        $aunit = 1;
        $yearMonth = '2021-07-';
        $getat = [];
        for($i=1; $i<=1; $i++) {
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
                $shiftIntime = date('Y-m-d H:i:s', strtotime('+2 minute', strtotime($data->in_date.' '.$data->hr_shift_start_time)));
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

        return ($insert);
        if(count($insert) > 0){
            $chunk = collect($insert)->chunk(200);
            foreach ($chunk as $key => $n) {        
                DB::table('hr_bill')->insertOrIgnore(collect($n)->toArray());
            }
        }
        return 'success';
    }
    public function annaBillCheck()
    {
        $date = '2021-07-';
        $data = [];
        $insert = [];
        $getBill = DB::table('hr_bill')
            ->select(DB::raw("CONCAT(bill_date,as_id) AS asdate"), 'bill_date', 'bill_type')
            ->whereBetween('bill_date', ['2021-07-01', '2021-07-31'])
            ->where('bill_type', 1)
            ->get()
            ->keyBy('asdate')
            ->toArray();
        for ($i=01; $i <= 31; $i++) { 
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
            ->where('m.in_date', $day)
            //->where('m.out_time', '>', $addEndDate.' 00:00:59')
            ->where('m.out_time', '>', $day.' 20:44:59')
            //->where('m.out_time', '<', $day.' 23:59:59')
            ->where('in_time', '<', $day.' 11:00:00')
            ->where('s.hr_shift_night_flag', 0)
            //->whereIn('b.as_location', [9])
            //->whereNotIn('b.as_location', [12,13])
            //->where('b.as_subsection_id', '!=', 108)
            //->where('b.as_subsection_id', '!=', 190)
            //->where('b.as_section_id', '!=', 127)
            //->where('b.as_designation_id', '!=', 354)
            //->where('b.as_designation_id', '!=', 225)
            //->where('b.as_designation_id', '!=', 432)
            //->where('b.as_designation_id', '!=', 436)
            // ->whereIn('b.as_designation_id', [436, 432, 225, 354])
            //->whereIn('s.hr_shift_code', ['THREEDA'])
            ->get()
            ->keyBy('asdate')
            ->toArray();
            //return $getatt;
            foreach ($getatt as $att) {
                if(!isset($getBill[$att->in_date.$att->as_id]) || (isset($getBill[$att->in_date.$att->as_id]) && $getBill[$att->in_date.$att->as_id]->bill_type != 1)){

                     $data[] = $att;
                    // $insert[] = [
                    //     'as_id' => $att->as_id,
                    //     'bill_date' => $att->in_date,
                    //     'bill_type' => 1,
                    //     'amount' => 20,
                    //     'pay_status' => 0
                    // ];
                
                }
                elseif(isset($getBill[$att->in_date.$att->as_id]) && $getBill[$att->in_date.$att->as_id]->bill_type == 1){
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
        return ($data);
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
        $date = '2021-07-';
        $data = [];
        $insert = [];
        $getBill = DB::table('hr_bill')
            ->select(DB::raw("CONCAT(bill_date,as_id) AS asdate"), 'bill_date', 'bill_type')
            ->whereBetween('bill_date', ['2021-07-01', '2021-07-18'])
            ->where('bill_type', 1)
            ->get()
            ->keyBy('asdate')
            ->toArray();
        for ($i=01; $i <= 18; $i++) { 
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
            //->where('m.out_time', '>', $addEndDate.' 00:00:59')
            //->where('m.out_time', '>', $day.' 22:59:59')
            ->where('m.out_time', '<', $day.' 20:29:59')
            //->where('in_time', '<', $day.' 11:00:00')
            ->where('s.hr_shift_night_flag', 0)
            ->whereIn('b.as_location', [7])
            //->whereNotIn('b.as_location', [12,13])
            ->where('b.as_subsection_id', '!=', 108)
            // ->whereIn('b.as_designation_id', [436, 432, 225, 354])
            //->whereIn('s.hr_shift_code', ['C1'])
            ->get()
            ->keyBy('asdate')
            ->toArray();
            //return $getatt;
            foreach ($getatt as $att) {
                if(!isset($getBill[$att->in_date.$att->as_id]) || (isset($getBill[$att->in_date.$att->as_id]) && $getBill[$att->in_date.$att->as_id]->bill_type != 1)){

                    //$data[] = $att;
                    // $insert[] = [
                    //     'as_id' => $att->as_id,
                    //     'bill_date' => $att->in_date,
                    //     'bill_type' => 1,
                    //     'amount' => 30,
                    //     'pay_status' => 0
                    // ];
                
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
            $chunk = collect($insert)->chunk(200);
            foreach ($chunk as $key => $n) {        
                DB::table('hr_bill')->insertOrIgnore(collect($n)->toArray());
            }
        }
        return 'success';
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
        ->select('t.*', 'b.as_designation_id', 'b.as_location', 'b.as_subsection_id', 'b.as_department_id', 'b.as_section_id', 'b.as_ot')
        ->leftJoin('hr_as_basic_info AS b', function($q){
            $q->on('b.as_id', 't.as_id');
        })
        ->where('t.bill_type', 1)
        ->whereBetween('t.bill_date', ['2021-07-01', '2021-07-31'])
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
        $asId =19663; //3123 // //2953 // 8529 // 16002 //15794;//9071; //3762;
        $year = 2021;
        $month = '09';
        $totalDay = 23;
        return $this->salary->employeeMonthlySalaryProcess($asId, $month, $year, $totalDay);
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
        $getData = array(
            '21A109009N' => array('Line' => '26'),
            '21C110484N' => array('Line' => '22'),
            '21C110591N' => array('Line' => '26'),
            '21C110593N' => array('Line' => '24'),
            '21C111147N' => array('Line' => '24'),
            '21D111208N' => array('Line' => '22'),
            '21D111312N' => array('Line' => '22'),
            '21E111697N' => array('Line' => '23'),
            '21E111728N' => array('Line' => '23'),
            '21E111782N' => array('Line' => '21'),
            '21E111881N' => array('Line' => '23'),
            '21F112965N' => array('Line' => '24'),
            '21F113239N' => array('Line' => '26'),
            '21F113392N' => array('Line' => '26'),
            '21F113429N' => array('Line' => '24'),
            '21F113433N' => array('Line' => '21'),
            '21H113937N' => array('Line' => '24'),
            '21H114130N' => array('Line' => '24'),
            '18J100517N' => array('Line' => '26'),
            '20K106799N' => array('Line' => '21'),
            '20K106850N' => array('Line' => '23'),
            '19F100717N' => array('Line' => '26'),
            '19M106576N' => array('Line' => '24'),
            '19F101187N' => array('Line' => '26'),
            '89M100566N' => array('Line' => '24'),
            '20M108385N' => array('Line' => '26'),
            '20M108397N' => array('Line' => '21'),
            '19J101231N' => array('Line' => '26'),
            '20M108626N' => array('Line' => '21'),
            '20M108737N' => array('Line' => '26'),
            '20M108785N' => array('Line' => '23'),
            '16H100390N' => array('Line' => '26'),
            '09F100490N' => array('Line' => '22'),
            '09M100971N' => array('Line' => '22'),
            '19C101126N' => array('Line' => '23'),
            '03F100574N' => array('Line' => '22'),
            '15C100478N' => array('Line' => '26'),
            '13B100847N' => array('Line' => '22'),
            '10F100582N' => array('Line' => '24'),
            '96K101310N' => array('Line' => '26'),
            '18G100078N' => array('Line' => '22'),
            '19F100274N' => array('Line' => '23'),
            '19F100260N' => array('Line' => '23'),
            '12L100199N' => array('Line' => '24'),
            '20L108010N' => array('Line' => '26'),
            '16D100153N' => array('Line' => '26'),
            '16J100887N' => array('Line' => '26'),
            '16J100095N' => array('Line' => '21'),
            '17A101036N' => array('Line' => '21'),
            '21B109347N' => array('Line' => '25'),
            '12L101037N' => array('Line' => '24'),
            '18A100820N' => array('Line' => '23'),
            '06C100151N' => array('Line' => '21'),
        );
        $unit = 5;
        $location = 10;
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
            0 => array('ID' => '1309', 'amount' => '40'),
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
            dd($employee);
            $date = '2021-08-11';
            $line = 'A07';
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

    public function attendanceDateTime($value='')
    {
        $getData = [];
        $re = [];
        foreach($getData as $data){
            $l = explode(',', $data);
            // 3,4
            $date = date('Y-m-d H:i:s', strtotime('-9 hour', strtotime($l[3].' '.$l[4])));
            $nDate = date('Y/m/d', strtotime($date));
            $nTime = date('H:i:s', strtotime($date));
            $re[] = ',,'.$l[2].','.$nDate.','.$nTime;

        }
        return $re;
    }

    public function defaultPunch()
    {
        $getData = [];
        $re = [];
        foreach($getData as $data){
            $as_info = Employee::where('as_rfid_code', $data)->first();
            $today = date('Y-m-d', strtotime('2021-08-01'));
            $getShift = $this->shiftRepository->getEmployeeShiftByDate($as_info->associate_id, $today);

            $shift = $getShift->time;
            $shift_start_time   = $shift->hr_shift_start_time;
            $intime = date('Y-m-d H:i:s', strtotime('-5 minute', strtotime($today.' '.$shift_start_time)));
            $nDate = date('Y/m/d', strtotime($intime));
            $nTime = date('H:i:s', strtotime($intime));
            $re[] = ',,'.$data.','.$nDate.','.$nTime;
            // $tableName = get_att_table($as_info->as_unit_id);
            // DB::table($tableName)->insertOrIgnore([
            //     'as_id' => $as_info->as_id,
            //     'in_date' => $today,
            //     'remarks' => 'BM',
            //     'in_time' => $intime,
            //     'late_status' => 0,
            //     'hr_shift_code' => $shift->hr_shift_code,
            //     'in_unit' => $as_info->as_unit_id
            // ]);
            // DB::table('hr_absent')->where('associate_id', $as_info->associate_id)->where('date', $today)->delete();
        }
        return $re;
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

        $getData = array(
            '19M107369N' => array('Leave Date' => '29-Sep-21', 'Al Date' => '4/30/2021', 'Comment' => 'Substitute'),
            '11J105410N' => array('Leave Date' => '29-Sep-21', 'Al Date' => '4/30/2021', 'Comment' => 'Substitute'),
            '11K105354N' => array('Leave Date' => '21-Sep-21', 'Al Date' => '4/30/2021', 'Comment' => 'Substitute'),
            '17K104225N' => array('Leave Date' => '22-Sep-21', 'Al Date' => '4/30/2021', 'Comment' => 'Substitute'),
            '15A105431N' => array('Leave Date' => '20-Sep-21', 'Al Date' => '4/30/2021', 'Comment' => 'Substitute'),
            '13J105332N' => array('Leave Date' => '20-Sep-21', 'Al Date' => '4/30/2021', 'Comment' => 'Substitute'),
            '19B105697N' => array('Leave Date' => '20-Sep-21', 'Al Date' => '4/30/2021', 'Comment' => 'Substitute'),
            '19M107367N' => array('Leave Date' => '18-Sep-21', 'Al Date' => '4/30/2021', 'Comment' => 'Substitute'),
            '21A109168N' => array('Leave Date' => '18-Sep-21', 'Al Date' => '4/30/2021', 'Comment' => 'Substitute'),
            '17A500399O' => array('Leave Date' => '12-Sep-21', 'Al Date' => '4/30/2021', 'Comment' => 'Substitute'),
            '19M107387N' => array('Leave Date' => '20-Sep-21', 'Al Date' => '4/30/2021', 'Comment' => 'Substitute'),
            '17J105452N' => array('Leave Date' => '28-Sep-21', 'Al Date' => '4/30/2021', 'Comment' => 'Substitute'),
            '17L107615N' => array('Leave Date' => '28-Sep-21', 'Al Date' => '4/30/2021', 'Comment' => 'Substitute'),
            '20L108002N' => array('Leave Date' => '26-Sep-21', 'Al Date' => '4/30/2021', 'Comment' => 'Substitute'),
            '19M107381N' => array('Leave Date' => '12-Sep-21', 'Al Date' => '4/30/2021', 'Comment' => 'Substitute'),
            '19M107415N' => array('Leave Date' => '21-Sep-21', 'Al Date' => '4/30/2021', 'Comment' => 'Substitute'),
            '19J105750N' => array('Leave Date' => '12-Sep-21', 'Al Date' => '4/30/2021', 'Comment' => 'Substitute'),
            '20K107238N' => array('Leave Date' => '19-Sep-21', 'Al Date' => '4/30/2021', 'Comment' => 'Substitute'),
            '19M107426N' => array('Leave Date' => '25-Sep-21', 'Al Date' => '4/30/2021', 'Comment' => 'Substitute'),
            '19M107423N' => array('Leave Date' => '12-Sep-21', 'Al Date' => '4/30/2021', 'Comment' => 'Substitute'),
            '17G105457N' => array('Leave Date' => '28-Sep-21', 'Al Date' => '4/30/2021', 'Comment' => 'Substitute'),
            '13L104907N' => array('Leave Date' => '18-Sep-21', 'Al Date' => '4/30/2021', 'Comment' => 'Substitute'),
            '15C104856N' => array('Leave Date' => '26-Sep-21', 'Al Date' => '4/30/2021', 'Comment' => 'Substitute'),
            '13H104655N' => array('Leave Date' => '18-Sep-21', 'Al Date' => '4/30/2021', 'Comment' => 'Substitute'),
            '19M107392N' => array('Leave Date' => '18-Sep-21', 'Al Date' => '4/30/2021', 'Comment' => 'Substitute'),
            '17M500714O' => array('Leave Date' => '28-Sep-21', 'Al Date' => '4/30/2021', 'Comment' => 'Substitute'),
            '16D105472N' => array('Leave Date' => '12-Sep-21', 'Al Date' => '4/30/2021', 'Comment' => 'Substitute'),
            '16A105370N' => array('Leave Date' => '27-Sep-21', 'Al Date' => '4/30/2021', 'Comment' => 'Substitute'),
            '15A105412N' => array('Leave Date' => '19-Sep-21', 'Al Date' => '4/30/2021', 'Comment' => 'Substitute'),
            '21B110400N' => array('Leave Date' => '28-Sep-21', 'Al Date' => '4/30/2021', 'Comment' => 'Substitute'),
            '14L105358N' => array('Leave Date' => '28-Sep-21', 'Al Date' => '4/30/2021', 'Comment' => 'Substitute'),
            '20L107903N' => array('Leave Date' => '20-Sep-21', 'Al Date' => '4/30/2021', 'Comment' => 'Substitute'),
            '16B500765O' => array('Leave Date' => '28-Sep-21', 'Al Date' => '4/30/2021', 'Comment' => 'Substitute'),
            '16K105465N' => array('Leave Date' => '26-Sep-21', 'Al Date' => '4/30/2021', 'Comment' => 'Substitute'),
            '21B109400N' => array('Leave Date' => '12-Sep-21', 'Al Date' => '4/30/2021', 'Comment' => 'Substitute'),
            '21D111397N' => array('Leave Date' => '28-Sep-21', 'Al Date' => '4/30/2021', 'Comment' => 'Substitute'),
            '19M107432N' => array('Leave Date' => '28-Sep-21', 'Al Date' => '4/30/2021', 'Comment' => 'Substitute'),
            '19M107443N' => array('Leave Date' => '28-Sep-21', 'Al Date' => '4/30/2021', 'Comment' => 'Substitute'),
            '16A105361N' => array('Leave Date' => '18-Sep-21', 'Al Date' => '4/30/2021', 'Comment' => 'Substitute'),
            '13L105334N' => array('Leave Date' => '28-Sep-21', 'Al Date' => '4/30/2021', 'Comment' => 'Substitute'),
            '13K105380N' => array('Leave Date' => '13-Sep-21', 'Al Date' => '4/30/2021', 'Comment' => 'Substitute'),
            '13E105333N' => array('Leave Date' => '12-Sep-21', 'Al Date' => '4/30/2021', 'Comment' => 'Substitute'),
            '16A105369N' => array('Leave Date' => '18-Sep-21', 'Al Date' => '4/30/2021', 'Comment' => 'Substitute'),
            '21A109254N' => array('Leave Date' => '21-Sep-21', 'Al Date' => '4/30/2021', 'Comment' => 'Substitute'),
            '20K106889N' => array('Leave Date' => '12-Sep-21', 'Al Date' => '4/30/2021', 'Comment' => 'Substitute'),
            '20L107823N' => array('Leave Date' => '12-Sep-21', 'Al Date' => '4/30/2021', 'Comment' => 'Substitute'),
            '21B110356N' => array('Leave Date' => '12-Sep-21', 'Al Date' => '4/30/2021', 'Comment' => 'Substitute'),
            '10J105301N' => array('Leave Date' => '26-Sep-21', 'Al Date' => '4/30/2021', 'Comment' => 'Substitute'),
            '15C104731N' => array('Leave Date' => '26-Sep-21', 'Al Date' => '4/30/2021', 'Comment' => 'Substitute'),
            '12L105330N' => array('Leave Date' => '18-Sep-21', 'Al Date' => '4/30/2021', 'Comment' => 'Substitute'),
            '12M105121N' => array('Leave Date' => '28-Sep-21', 'Al Date' => '4/30/2021', 'Comment' => 'Substitute'),
            '13D105439N' => array('Leave Date' => '12-Sep-21', 'Al Date' => '4/30/2021', 'Comment' => 'Substitute'),
            '14C104873N' => array('Leave Date' => '23-Sep-21', 'Al Date' => '4/30/2021', 'Comment' => 'Substitute'),
            '18J105575N' => array('Leave Date' => '11-Sep-21', 'Al Date' => '4/30/2021', 'Comment' => 'Substitute'),
            '12J500743O' => array('Leave Date' => '19-Sep-21', 'Al Date' => '4/30/2021', 'Comment' => 'Substitute'),
            '17E500699O' => array('Leave Date' => '18-Sep-21', 'Al Date' => '4/30/2021', 'Comment' => 'Substitute'),
            '18G105656N' => array('Leave Date' => '28-Sep-21', 'Al Date' => '4/30/2021', 'Comment' => 'Substitute'),
            '13E500738O' => array('Leave Date' => '28-Sep-21', 'Al Date' => '4/30/2021', 'Comment' => 'Substitute'),
            '13A105401N' => array('Leave Date' => '18-Sep-21', 'Al Date' => '4/30/2021', 'Comment' => 'Substitute'),
            '19J500649O' => array('Leave Date' => '18-Sep-21', 'Al Date' => '4/30/2021', 'Comment' => 'Substitute'),
            '19M107413N' => array('Leave Date' => '13-Sep-21', 'Al Date' => '4/30/2021', 'Comment' => 'Substitute'),
            '20M501100O' => array('Leave Date' => '20-Sep-21', 'Al Date' => '4/30/2021', 'Comment' => 'Substitute'),
            '20L501017O' => array('Leave Date' => '25-Sep-21', 'Al Date' => '4/30/2021', 'Comment' => 'Substitute'),
            '16A500405O' => array('Leave Date' => '12-Sep-21', 'Al Date' => '4/30/2021', 'Comment' => 'Substitute'),
            '14L105390N' => array('Leave Date' => '18-Sep-21', 'Al Date' => '4/30/2021', 'Comment' => 'Substitute'),
            '20K106888N' => array('Leave Date' => '12-Sep-21', 'Al Date' => '4/30/2021', 'Comment' => 'Substitute'),
            '14L104813N' => array('Leave Date' => '18-Sep-21', 'Al Date' => '4/30/2021', 'Comment' => 'Substitute'),
            '20L107875N' => array('Leave Date' => '18-Sep-21', 'Al Date' => '4/30/2021', 'Comment' => 'Substitute'),
            '13A105090N' => array('Leave Date' => '18-Sep-21', 'Al Date' => '4/30/2021', 'Comment' => 'Substitute'),
            '18E105634N' => array('Leave Date' => '18-Sep-21', 'Al Date' => '4/30/2021', 'Comment' => 'Substitute'),
            '16J500706O' => array('Leave Date' => '28-Sep-21', 'Al Date' => '4/30/2021', 'Comment' => 'Substitute'),
            '18E105625N' => array('Leave Date' => '18-Sep-21', 'Al Date' => '4/30/2021', 'Comment' => 'Substitute'),
            '15C105386N' => array('Leave Date' => '13-Sep-21', 'Al Date' => '4/30/2021', 'Comment' => 'Substitute'),
            '15K104501N' => array('Leave Date' => '25-Sep-21', 'Al Date' => '4/30/2021', 'Comment' => 'Substitute'),
            '17L500697O' => array('Leave Date' => '20-Sep-21', 'Al Date' => '4/30/2021', 'Comment' => 'Substitute'),
            '16K500710O' => array('Leave Date' => '23-Sep-21', 'Al Date' => '4/30/2021', 'Comment' => 'Substitute'),
            '21A109152N' => array('Leave Date' => '12-Sep-21', 'Al Date' => '4/30/2021', 'Comment' => 'Substitute'),
            '20L107996N' => array('Leave Date' => '12-Sep-21', 'Al Date' => '4/30/2021', 'Comment' => 'Substitute'),
            '12M105281N' => array('Leave Date' => '12-Sep-21', 'Al Date' => '4/30/2021', 'Comment' => 'Substitute'),
            '19F105692N' => array('Leave Date' => '18-Sep-21', 'Al Date' => '4/30/2021', 'Comment' => 'Substitute'),
            '17K105620N' => array('Leave Date' => '28-Sep-21', 'Al Date' => '4/30/2021', 'Comment' => 'Substitute'),
            '16J105440N' => array('Leave Date' => '18-Sep-21', 'Al Date' => '4/30/2021', 'Comment' => 'Substitute'),
            '21A109267N' => array('Leave Date' => '20-Sep-21', 'Al Date' => '4/30/2021', 'Comment' => 'Substitute'),
            '18F104623N' => array('Leave Date' => '28-Sep-21', 'Al Date' => '4/30/2021', 'Comment' => 'Substitute'),
            '21A109266N' => array('Leave Date' => '26-Sep-21', 'Al Date' => '4/30/2021', 'Comment' => 'Substitute'),
            '20K106872N' => array('Leave Date' => '28-Sep-21', 'Al Date' => '4/30/2021', 'Comment' => 'Substitute'),
            '18J500614O' => array('Leave Date' => '20-Sep-21', 'Al Date' => '4/30/2021', 'Comment' => 'Substitute'),
            '21B110376N' => array('Leave Date' => '26-Sep-21', 'Al Date' => '4/30/2021', 'Comment' => 'Substitute'),
            '12L105278N' => array('Leave Date' => '12-Sep-21', 'Al Date' => '4/30/2021', 'Comment' => 'Substitute'),
            '16A105382N' => array('Leave Date' => '18-Sep-21', 'Al Date' => '4/30/2021', 'Comment' => 'Substitute'),
            '19L107570N' => array('Leave Date' => '13-Sep-21', 'Al Date' => '4/30/2021', 'Comment' => 'Substitute'),
            '15C103146N' => array('Leave Date' => '22-Sep-21', 'Al Date' => '4/30/2021', 'Comment' => 'Substitute'),
            '17G103984N' => array('Leave Date' => '13-Sep-21', 'Al Date' => '4/30/2021', 'Comment' => 'Substitute'),
            '13J104643N' => array('Leave Date' => '12-Sep-21', 'Al Date' => '4/30/2021', 'Comment' => 'Substitute'),
            '19J103356N' => array('Leave Date' => '12-Sep-21', 'Al Date' => '4/30/2021', 'Comment' => 'Substitute'),
            '12C107628N' => array('Leave Date' => '12-Sep-21', 'Al Date' => '4/30/2021', 'Comment' => 'Substitute'),
            '21D111393N' => array('Leave Date' => '12-Sep-21', 'Al Date' => '4/30/2021', 'Comment' => 'Substitute'),
            '19M107400N' => array('Leave Date' => '28-Sep-21', 'Al Date' => '4/30/2021', 'Comment' => 'Substitute'),
            '19K105664N' => array('Leave Date' => '12-Sep-21', 'Al Date' => '4/30/2021', 'Comment' => 'Substitute'),
            '19M107453N' => array('Leave Date' => '19-Sep-21', 'Al Date' => '4/30/2021', 'Comment' => 'Substitute'),
            '16C105799N' => array('Leave Date' => '18-Sep-21', 'Al Date' => '4/30/2021', 'Comment' => 'Substitute'),
            '16K105516N' => array('Leave Date' => '28-Sep-21', 'Al Date' => '4/30/2021', 'Comment' => 'Substitute'),
            '17D103994N' => array('Leave Date' => '12-Sep-21', 'Al Date' => '4/30/2021', 'Comment' => 'Substitute'),
            '19H105760N' => array('Leave Date' => '25-Sep-21', 'Al Date' => '4/30/2021', 'Comment' => 'Substitute'),
            '21A109095N' => array('Leave Date' => '13-Sep-21', 'Al Date' => '4/30/2021', 'Comment' => 'Substitute'),
            '12M107638N' => array('Leave Date' => '13-Sep-21', 'Al Date' => '4/30/2021', 'Comment' => 'Substitute'),
            '13K105345N' => array('Leave Date' => '12-Sep-21', 'Al Date' => '4/30/2021', 'Comment' => 'Substitute'),
            '19M107422N' => array('Leave Date' => '18-Sep-21', 'Al Date' => '4/30/2021', 'Comment' => 'Substitute'),
            '11L105291N' => array('Leave Date' => '12-Sep-21', 'Al Date' => '4/30/2021', 'Comment' => 'Substitute'),
            '19K500659O' => array('Leave Date' => '13-Sep-21', 'Al Date' => '4/30/2021', 'Comment' => 'Substitute'),
            '13F105327N' => array('Leave Date' => '12-Sep-21', 'Al Date' => '4/30/2021', 'Comment' => 'Substitute'),
            '17D105471N' => array('Leave Date' => '13-Sep-21', 'Al Date' => '4/30/2021', 'Comment' => 'Substitute'),
            '13F105397N' => array('Leave Date' => '26-Sep-21', 'Al Date' => '4/30/2021', 'Comment' => 'Substitute'),
            '21B110264N' => array('Leave Date' => '13-Sep-21', 'Al Date' => '4/30/2021', 'Comment' => 'Substitute'),
            '13L105377N' => array('Leave Date' => '18-Sep-21', 'Al Date' => '4/30/2021', 'Comment' => 'Substitute'),
            '12L105086N' => array('Leave Date' => '19-Sep-21', 'Al Date' => '4/30/2021', 'Comment' => 'Substitute'),
            '10A105191N' => array('Leave Date' => '12-Sep-21', 'Al Date' => '4/30/2021', 'Comment' => 'Substitute'),
            '16A105372N' => array('Leave Date' => '28-Sep-21', 'Al Date' => '4/30/2021', 'Comment' => 'Substitute'),
            '19H105709N' => array('Leave Date' => '12-Sep-21', 'Al Date' => '4/30/2021', 'Comment' => 'Substitute'),
            '20L108116N' => array('Leave Date' => '26-Sep-21', 'Al Date' => '4/30/2021', 'Comment' => 'Substitute'),
            '19L107569N' => array('Leave Date' => '18-Sep-21', 'Al Date' => '4/30/2021', 'Comment' => 'Substitute'),
            '19M107409N' => array('Leave Date' => '28-Sep-21', 'Al Date' => '4/30/2021', 'Comment' => 'Substitute'),
            '19H105808N' => array('Leave Date' => '18-Sep-21', 'Al Date' => '4/30/2021', 'Comment' => 'Substitute'),
            '18J104203N' => array('Leave Date' => '21-Sep-21', 'Al Date' => '4/30/2021', 'Comment' => 'Substitute'),
            '21D111392N' => array('Leave Date' => '12-Sep-21', 'Al Date' => '4/30/2021', 'Comment' => 'Substitute'),
            '18G105646N' => array('Leave Date' => '28-Sep-21', 'Al Date' => '4/30/2021', 'Comment' => 'Substitute'),
            '21A108975N' => array('Leave Date' => '13-Sep-21', 'Al Date' => '4/30/2021', 'Comment' => 'Substitute'),
            '12L105139N' => array('Leave Date' => '20-Sep-21', 'Al Date' => '4/30/2021', 'Comment' => 'Substitute'),
            '19J103421N' => array('Leave Date' => '20-Sep-21', 'Al Date' => '4/30/2021', 'Comment' => 'Substitute'),
            '18M103765N' => array('Leave Date' => '21-Sep-21', 'Al Date' => '4/30/2021', 'Comment' => 'Substitute'),
            '17M105552N' => array('Leave Date' => '12-Sep-21', 'Al Date' => '4/30/2021', 'Comment' => 'Substitute'),
            '10B105221N' => array('Leave Date' => '26-Sep-21', 'Al Date' => '4/30/2021', 'Comment' => 'Substitute'),
            '17M105567N' => array('Leave Date' => '23-Sep-21', 'Al Date' => '4/30/2021', 'Comment' => 'Substitute'),
            '16G104316N' => array('Leave Date' => '28-Sep-21', 'Al Date' => '4/30/2021', 'Comment' => 'Substitute'),
            '18J105322N' => array('Leave Date' => '18-Sep-21', 'Al Date' => '4/30/2021', 'Comment' => 'Substitute'),
            '19M107390N' => array('Leave Date' => '13-Sep-21', 'Al Date' => '4/30/2021', 'Comment' => 'Substitute'),
            '12J105331N' => array('Leave Date' => '12-Sep-21', 'Al Date' => '4/30/2021', 'Comment' => 'Substitute'),
            '18E500645O' => array('Leave Date' => '13-Sep-21', 'Al Date' => '4/30/2021', 'Comment' => 'Substitute'),
            '19M107440N' => array('Leave Date' => '27-Sep-21', 'Al Date' => '4/30/2021', 'Comment' => 'Substitute'),
            '16B104881N' => array('Leave Date' => '21-Sep-21', 'Al Date' => '4/30/2021', 'Comment' => 'Substitute'),
            '21A501132O' => array('Leave Date' => '28-Sep-21', 'Al Date' => '4/30/2021', 'Comment' => 'Substitute'),
            '16J105435N' => array('Leave Date' => '18-Sep-21', 'Al Date' => '4/30/2021', 'Comment' => 'Substitute'),
            '16D500685O' => array('Leave Date' => '12-Sep-21', 'Al Date' => '4/30/2021', 'Comment' => 'Substitute'),
            '18A104160N' => array('Leave Date' => '12-Sep-21', 'Al Date' => '4/30/2021', 'Comment' => 'Substitute'),
            '20M108677N' => array('Leave Date' => '27-Sep-21', 'Al Date' => '4/30/2021', 'Comment' => 'Substitute'),
            '17K500478O' => array('Leave Date' => '12-Sep-21', 'Al Date' => '4/30/2021', 'Comment' => 'Substitute'),
            '21B501267O' => array('Leave Date' => '12-Sep-21', 'Al Date' => '4/30/2021', 'Comment' => 'Substitute'),
            '20L501038O' => array('Leave Date' => '28-Sep-21', 'Al Date' => '4/30/2021', 'Comment' => 'Substitute'),
            '14C105376N' => array('Leave Date' => '26-Sep-21', 'Al Date' => '4/30/2021', 'Comment' => 'Substitute'),
            '14B104877N' => array('Leave Date' => '21-Sep-21', 'Al Date' => '4/30/2021', 'Comment' => 'Substitute'),
            '12M105295N' => array('Leave Date' => '12-Sep-21', 'Al Date' => '4/30/2021', 'Comment' => 'Substitute'),
            '20M501082O' => array('Leave Date' => '12-Sep-21', 'Al Date' => '4/30/2021', 'Comment' => 'Substitute'),
            '13B105319N' => array('Leave Date' => '28-Sep-21', 'Al Date' => '4/30/2021', 'Comment' => 'Substitute'),
            '15K500751O' => array('Leave Date' => '18-Sep-21', 'Al Date' => '4/30/2021', 'Comment' => 'Substitute'),
            '18G104647N' => array('Leave Date' => '26-Sep-21', 'Al Date' => '4/30/2021', 'Comment' => 'Substitute'),
            '09C500742O' => array('Leave Date' => '21-Sep-21', 'Al Date' => '4/30/2021', 'Comment' => 'Substitute'),
            '13B105321N' => array('Leave Date' => '28-Sep-21', 'Al Date' => '4/30/2021', 'Comment' => 'Substitute'),
            '18A104164N' => array('Leave Date' => '23-Sep-21', 'Al Date' => '4/30/2021', 'Comment' => 'Substitute'),
            '11L105350N' => array('Leave Date' => '18-Sep-21', 'Al Date' => '4/30/2021', 'Comment' => 'Substitute'),
            '21B501175O' => array('Leave Date' => '14-Sep-21', 'Al Date' => '4/30/2021', 'Comment' => 'Substitute'),
            '15A500558O' => array('Leave Date' => '29-Sep-21', 'Al Date' => '4/30/2021', 'Comment' => 'Substitute'),
            '19K107632N' => array('Leave Date' => '25-Sep-21', 'Al Date' => '4/30/2021', 'Comment' => 'Substitute'),
            '15A104888N' => array('Leave Date' => '28-Sep-21', 'Al Date' => '4/30/2021', 'Comment' => 'Substitute'),
            '20L107827N' => array('Leave Date' => '27-Sep-21', 'Al Date' => '4/30/2021', 'Comment' => 'Substitute'),
            '12H105093N' => array('Leave Date' => '12-Sep-21', 'Al Date' => '4/30/2021', 'Comment' => 'Substitute'),
            '19M107531N' => array('Leave Date' => '19-Sep-21', 'Al Date' => '4/30/2021', 'Comment' => 'Substitute'),
            '19M107407N' => array('Leave Date' => '12-Sep-21', 'Al Date' => '4/30/2021', 'Comment' => 'Substitute'),
            '17J500559O' => array('Leave Date' => '28-Sep-21', 'Al Date' => '4/30/2021', 'Comment' => 'Substitute'),
            '17K104354N' => array('Leave Date' => '13-Sep-21', 'Al Date' => '4/30/2021', 'Comment' => 'Substitute'),
            '18B105579N' => array('Leave Date' => '25-Sep-21', 'Al Date' => '4/30/2021', 'Comment' => 'Substitute'),
            '17M500450O' => array('Leave Date' => '13-Sep-21', 'Al Date' => '4/30/2021', 'Comment' => 'Substitute'),
            '18A500717O' => array('Leave Date' => '12-Sep-21', 'Al Date' => '4/30/2021', 'Comment' => 'Substitute'),
            '16D105481N' => array('Leave Date' => '25-Sep-21', 'Al Date' => '4/30/2021', 'Comment' => 'Substitute'),
            '12H105342N' => array('Leave Date' => '18-Sep-21', 'Al Date' => '4/30/2021', 'Comment' => 'Substitute'),
            '17L500715O' => array('Leave Date' => '21-Sep-21', 'Al Date' => '4/30/2021', 'Comment' => 'Substitute'),
            '19F105798N' => array('Leave Date' => '18-Sep-21', 'Al Date' => '4/30/2021', 'Comment' => 'Substitute'),
            '18G105658N' => array('Leave Date' => '11-Sep-21', 'Al Date' => '4/30/2021', 'Comment' => 'Substitute'),
            '15M105801N' => array('Leave Date' => '25-Sep-21', 'Al Date' => '4/30/2021', 'Comment' => 'Substitute'),
            '21D501442O' => array('Leave Date' => '28-Sep-21', 'Al Date' => '4/30/2021', 'Comment' => 'Substitute'),
            '18C105539N' => array('Leave Date' => '13-Sep-21', 'Al Date' => '4/30/2021', 'Comment' => 'Substitute'),
            '13J105347N' => array('Leave Date' => '27-Sep-21', 'Al Date' => '4/30/2021', 'Comment' => 'Substitute'),
            '16C103147N' => array('Leave Date' => '23-Sep-21', 'Al Date' => '4/30/2021', 'Comment' => 'Substitute'),
            '09M500736O' => array('Leave Date' => '12-Sep-21', 'Al Date' => '4/30/2021', 'Comment' => 'Substitute'),
            '19J105744N' => array('Leave Date' => '8-Sep-21', 'Al Date' => '4/30/2021', 'Comment' => 'Substitute'),
            '19F105822N' => array('Leave Date' => '12-Sep-21', 'Al Date' => '4/30/2021', 'Comment' => 'Substitute'),
            '14H105325N' => array('Leave Date' => '12-Sep-21', 'Al Date' => '4/30/2021', 'Comment' => 'Substitute'),
            '20B501086O' => array('Leave Date' => '19-Sep-21', 'Al Date' => '4/30/2021', 'Comment' => 'Substitute'),
            '17L500672O' => array('Leave Date' => '28-Sep-21', 'Al Date' => '4/30/2021', 'Comment' => 'Substitute'),
            '19F103613N' => array('Leave Date' => '12-Sep-21', 'Al Date' => '4/30/2021', 'Comment' => 'Substitute'),
            '16A105277N' => array('Leave Date' => '12-Sep-21', 'Al Date' => '4/30/2021', 'Comment' => 'Substitute'),
            '13K103158N' => array('Leave Date' => '25-Sep-21', 'Al Date' => '4/30/2021', 'Comment' => 'Substitute'),
            '15A500769O' => array('Leave Date' => '18-Sep-21', 'Al Date' => '4/30/2021', 'Comment' => 'Substitute'),
            '18A500718O' => array('Leave Date' => '12-Sep-21', 'Al Date' => '4/30/2021', 'Comment' => 'Substitute'),
            '21A109243N' => array('Leave Date' => '13-Sep-21', 'Al Date' => '4/30/2021', 'Comment' => 'Substitute'),
            '13F105346N' => array('Leave Date' => '18-Sep-21', 'Al Date' => '4/30/2021', 'Comment' => 'Substitute'),
            '16A105603N' => array('Leave Date' => '12-Sep-21', 'Al Date' => '4/30/2021', 'Comment' => 'Substitute'),
            '17J105450N' => array('Leave Date' => '28-Sep-21', 'Al Date' => '4/30/2021', 'Comment' => 'Substitute'),
            '13J104674N' => array('Leave Date' => '13-Sep-21', 'Al Date' => '4/30/2021', 'Comment' => 'Substitute'),
            '14K105437N' => array('Leave Date' => '13-Sep-21', 'Al Date' => '4/30/2021', 'Comment' => 'Substitute'),
            '13A500557O' => array('Leave Date' => '19-Sep-21', 'Al Date' => '4/30/2021', 'Comment' => 'Substitute'),
            '17H500419O' => array('Leave Date' => '12-Sep-21', 'Al Date' => '4/30/2021', 'Comment' => 'Substitute'),
            '20K500921O' => array('Leave Date' => '28-Sep-21', 'Al Date' => '4/30/2021', 'Comment' => 'Substitute'),
            '21A109097N' => array('Leave Date' => '1-Sep-21', 'Al Date' => '4/30/2021', 'Comment' => 'Substitute'),
            '18G500632O' => array('Leave Date' => '21-Sep-21', 'Al Date' => '4/30/2021', 'Comment' => 'Substitute'),
            '13L500760O' => array('Leave Date' => '13-Sep-21', 'Al Date' => '4/30/2021', 'Comment' => 'Substitute'),
            '20L107839N' => array('Leave Date' => '12-Sep-21', 'Al Date' => '4/30/2021', 'Comment' => 'Substitute'),
            '13E105445N' => array('Leave Date' => '12-Sep-21', 'Al Date' => '4/30/2021', 'Comment' => 'Substitute'),
            '17F500694O' => array('Leave Date' => '26-Sep-21', 'Al Date' => '4/30/2021', 'Comment' => 'Substitute'),
            '16C104720N' => array('Leave Date' => '18-Sep-21', 'Al Date' => '4/30/2021', 'Comment' => 'Substitute'),
            '21B109546N' => array('Leave Date' => '11-Sep-21', 'Al Date' => '4/30/2021', 'Comment' => 'Substitute'),
            '12H105280N' => array('Leave Date' => '13-Sep-21', 'Al Date' => '4/30/2021', 'Comment' => 'Substitute'),
            '19M500944O' => array('Leave Date' => '12-Sep-21', 'Al Date' => '4/30/2021', 'Comment' => 'Substitute'),
            '19F105761N' => array('Leave Date' => '13-Sep-21', 'Al Date' => '4/30/2021', 'Comment' => 'Substitute'),
            '13D500676O' => array('Leave Date' => '27-Sep-21', 'Al Date' => '4/30/2021', 'Comment' => 'Substitute'),
            '17L500678O' => array('Leave Date' => '18-Sep-21', 'Al Date' => '4/30/2021', 'Comment' => 'Substitute'),
            '15D105357N' => array('Leave Date' => '11-Sep-21', 'Al Date' => '4/30/2021', 'Comment' => 'Substitute'),
            '12J500749O' => array('Leave Date' => '13-Sep-21', 'Al Date' => '4/30/2021', 'Comment' => 'Substitute'),
            '14K105443N' => array('Leave Date' => '12-Sep-21', 'Al Date' => '4/30/2021', 'Comment' => 'Substitute'),
            '17L500696O' => array('Leave Date' => '13-Sep-21', 'Al Date' => '4/30/2021', 'Comment' => 'Substitute'),
            '19J103357N' => array('Leave Date' => '25-Sep-21', 'Al Date' => '4/30/2021', 'Comment' => 'Substitute'),
            '14M500670O' => array('Leave Date' => '21-Sep-21', 'Al Date' => '4/30/2021', 'Comment' => 'Substitute'),
            '19L107577N' => array('Leave Date' => '12-Sep-21', 'Al Date' => '4/30/2021', 'Comment' => 'Substitute'),
            '13H500739O' => array('Leave Date' => '25-Sep-21', 'Al Date' => '4/30/2021', 'Comment' => 'Substitute'),
            '19M500942O' => array('Leave Date' => '18-Sep-21', 'Al Date' => '4/30/2021', 'Comment' => 'Substitute'),
            '18F105626N' => array('Leave Date' => '13-Sep-21', 'Al Date' => '4/30/2021', 'Comment' => 'Substitute'),
            '20K107161N' => array('Leave Date' => '12-Sep-21', 'Al Date' => '4/30/2021', 'Comment' => 'Substitute'),
            '18J105393N' => array('Leave Date' => '13-Sep-21', 'Al Date' => '4/30/2021', 'Comment' => 'Substitute'),
            '19K105715N' => array('Leave Date' => '13-Sep-21', 'Al Date' => '4/30/2021', 'Comment' => 'Substitute'),
            '13J000340A' => array('Leave Date' => '22-Sep-21', 'Al Date' => '4/30/2021', 'Comment' => 'Substitute'),
            '19F000310A' => array('Leave Date' => '25-Sep-21', 'Al Date' => '4/30/2021', 'Comment' => 'Substitute'),
            '16K000311A' => array('Leave Date' => '19-Sep-21', 'Al Date' => '4/30/2021', 'Comment' => 'Substitute'),
            '13B000296A' => array('Leave Date' => '23-Sep-21', 'Al Date' => '4/30/2021', 'Comment' => 'Substitute'),
            '18J000306A' => array('Leave Date' => '21-Sep-21', 'Al Date' => '4/30/2021', 'Comment' => 'Substitute'),
            '18J000298A' => array('Leave Date' => '20-Sep-21', 'Al Date' => '4/30/2021', 'Comment' => 'Substitute'),
            '13K000329A' => array('Leave Date' => '15-Sep-21', 'Al Date' => '4/30/2021', 'Comment' => 'Substitute'),
            '21B109417N' => array('Leave Date' => '2-Sep-21', 'Al Date' => '4/30/2021', 'Comment' => 'Substitute'),
        );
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

    public function designationGradeUpdate()
    {
        $getData = [
            'CLEANER',
            'COOK',
            'DRIVER',
            'JUNIOR SECURITY GUARD',
            'JUNIOR WELFARE OFFICER',
            'JUNIOR OFFICER',
            'MEDICAL ASSISTANT',
            'MESSENGER',
            'NURSE',
            'OFFICE ASSISTANT',
            'PAINTER',
            'SECURITY GUARD',
            'SENIOR WELFARE OFFICER',
            'SWEEPER',
            'WELFARE OFFICER',
            'ASSISTANT',
            'MANAGEMENT TRAINEE',
            'JUNIOR EXECUTIVE',
            'EXECUTIVE',
            'OFFICER',
            'SENIOR EXECUTIVE',
            'SENIOR OFFICER',
            'ASSISTANT MANAGER',
            'DEPUTY MANAGER',
            'MANAGER',
            'SENIOR MANAGER',
            'ASSISTANT GENERAL MANAGER',
            'DEPUTY GENERAL MANAGER',
            'GENERAL MANAGER',
            'SENIOR GENERAL MANAGER',
            'ASSISTANT VICE PRESIDENT',
            'CHIEF OPERATING OFFICER',
            'CHIEF EXECUTIVE OFFICER',
            'ASSISTANT MANAGING DIRECTOR',
            'STORE ASSISTANT',
            'BABY SITTER',
            'CAREGIVER',
            'FORK LIFT OPERATOR',
            'PHOTOCOPY MACHINE OPERATOR',
            'PRODUCTION REPORTER',
            'SENIOR CUTTERMAN',
            'SENIOR IRONMAN',
            'SENIOR OPERATOR',
            'SENIOR QUALITY INSPECTOR',
            'SENIOR SAMPLEMAN',
            'SENIOR SPOTMAN',
            'ASSISTANT ETP OPERATOR',
            'ASSISTANT LIFT OPERATOR',
            'ASSISTANT PRODUCTION REPORTER',
            'AUTO SPREADER',
            'BUNDLINGMAN',
            'CANTEEN BOY',
            'CHECKER',
            'CUTTERMAN',
            'DISTRIBUTOR',
            'FOLDINGMAN',
            'GARDENER',
            'INPUTMAN',
            'IRONMAN',
            'ISSUEMAN',
            'LOADER',
            'NEEDLEMAN',
            'NUMBERINGMAN',
            'OPERATOR',
            'ORDINARY ELECTRICIAN',
            'PACKINGMAN',
            'PEON',
            'POLYMAN',
            'PRINTER',
            'QUALITY INSPECTOR',
            'SAMPLEMAN',
            'SCISSORMAN',
            'SPOTMAN',
            'TAGMAN',
            'JUNIOR BUNDLINGMAN',
            'JUNIOR CUTTERMAN',
            'JUNIOR DISTRIBUTOR',
            'JUNIOR FOLDINGMAN',
            'JUNIOR INPUTMAN',
            'JUNIOR IRONMAN',
            'JUNIOR LAYMAN',
            'JUNIOR NIDDLEMAN',
            'JUNIOR NUMBERINGMAN',
            'JUNIOR OPERATOR',
            'JUNIOR PACKER',
            'JUNIOR QUALITY INSPECTOR',
            'JUNIOR SAMPLEMAN',
            'JUNIOR SCISSORMAN',
            'JUNIOR SPOTMAN',
            'JUNIOR TAGMAN',
            'ORDENARY SAMPLE MAN',
            'ORDINARY BUNDLINGMAN',
            'ORDINARY CUTTERMAN',
            'ORDINARY FOLDINGMAN',
            'ORDINARY INPUTMAN',
            'ORDINARY IRONMAN',
            'ORDINARY LAYMAN',
            'ORDINARY MARKERMAN',
            'ORDINARY NEEDLEMAN',
            'ORDINARY NUMBERINGMAN',
            'ORDINARY OPERATOR',
            'ORDINARY PACKER',
            'ORDINARY POLYMAN',
            'ORDINARY PRINTER',
            'ORDINARY QUALITY INSPECTOR',
            'ORDINARY RECEIVEMAN',
            'ORDINARY SCISSORMAN',
            'ORDINARY SHADEMAN',
            'ORDINARY SPOTMAN',
            'ORDINARY TAGMAN',
            'ASSISTANT PRINTER',
            'LINE IRONMAN'
        ];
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
            ->first();
            if($getDesignation != null){
                $r[] = $d;
            }else{
                $m[] = $d;
            }
        }
        return $m;
    }

    public function employeeDesignationUpdate()
    {
        $getEmployee = DB::table('hr_as_basic_info AS b')
        ->whereIn('b.associate_id', [])
        ->pluck('as_id', 'associate_id');
        // return $getEmployee;
        $getDesignation = array(
            '17E065067K' => array('designation' => 'DELIVERY MAN'),
            '18L065064K' => array('designation' => 'DELIVERY MAN'),
            '20K000529A' => array('designation' => 'DELIVERY MAN'),
            '17D101418N' => array('designation' => 'DESIGNER'),
            '21C700686P' => array('designation' => 'DYEING INCHARGE'),
            '16M101437N' => array('designation' => 'DYING SHIFT INCHARGE'),
            '20K075136L' => array('designation' => 'ECR'),
            '15M101463N' => array('designation' => 'INCHARGE'),
            '21D111550N' => array('designation' => 'INCHARGE'),
            '17M101444N' => array('designation' => 'INCHARGE'),
            '21C111132N' => array('designation' => 'LAB TECHNICIAN'),
            '21D111551N' => array('designation' => 'LAB TECHNICIAN'),
            '19A101417N' => array('designation' => 'LAB TECHNICIAN'),
            '19G101540N' => array('designation' => 'ORDINARY QUALITY INSPECTOR'),
            '15K101454N' => array('designation' => 'QUALITY IN CHARGE'),
            '16D101399N' => array('designation' => 'SENIOR INCHARGE'),
            '20A109513N' => array('designation' => 'SENIOR INCHARGE'),
            '21A700607P' => array('designation' => 'SENIOR INCHARGE'),
            '16D101407N' => array('designation' => 'SENIOR INCHARGE'),
            '16K101440N' => array('designation' => 'SHIFT INCHARGE (DRY PRC)'),
            '16A101464N' => array('designation' => 'SR. SHIFT INCHARGE'),
            '20L700617P' => array('designation' => 'SR. SUPERVISOR'),
            '17A065036K' => array('designation' => 'SR. SUPERVISOR'),
            '17A065038K' => array('designation' => 'SR. SUPERVISOR'),
            '17B065042K' => array('designation' => 'SR. SUPERVISOR'),
            '17D065044K' => array('designation' => 'SR. SUPERVISOR'),
            '20M109488N' => array('designation' => 'SUPERVISOR')
        );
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
        return "success";
        $getDesignationD = [];
        
        $getEmployee = DB::table('hr_as_basic_info AS b')
        ->select('b.as_id', 'b.associate_id', 'b.as_designation_id', 'd.hr_designation_name')
        ->join('hr_designation AS d', 'b.as_designation_id', 'd.hr_designation_id')
        ->where('d.hr_designation_status', 0)
        ->get();
        //->limit(10)->get();
        dd($getEmployee);
        foreach($getEmployee as $emp){
            if($getDesignationD[$emp->hr_designation_name]){
                $designation = DB::table('hr_designation')
                ->where('hr_designation_name', $getDesignationD[$emp->hr_designation_name]['new_des'])
                ->pluck('hr_designation_id')
                ->first()??'';
                if($designation != ''){
                    DB::table('hr_as_basic_info')->where('as_id', $emp->as_id)->update(['as_designation_id'=>$designation]);
                }

            }
        }
        return 'success';
        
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
                $dd[] = $designation;
                // DB::table('hr_as_basic_info')
                // ->where('associate_id', $d['Associate ID'])
                // ->update(['as_designation_id'=>$designation]);
            }else{
                $m[] = $d['CORRECTED DESIGNATION'];
            }
        }
        return $dd;
    }

    public function empAbsentStart()
    {
        $getData = [];
        
        $getAtt = DB::table('hr_attendance_aql AS m')
        ->select('m.*', 'b.associate_id', 'b.as_department_id', 'b.as_section_id', 'b.as_subsection_id', 'b.as_oracle_code', 'b.as_name', 'b.as_designation_id')
        ->join('hr_as_basic_info AS b', 'm.as_id', 'b.as_id')
        ->whereIn('b.associate_id', $getData)
        ->where('m.in_date', '>', '2021-07-31')
        ->groupBy('m.as_id')
        ->orderBy('m.in_date', 'desc')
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
                'Last Present Date' => $emp->in_date
            );
        }
        return (new FastExcel(collect($d)))->download('last present list.xlsx');

    }

    public function bankRoutingNumer()
    {
        $getData = [];
        $b = [];
        foreach($getData as $d){
            $b = [
                'bank_id' => 3,
                'branch_code' => $d['DBBL Branch Code'],
                'branch_name' => $d['Branch Name'], 
                'routing_no' => $d['Routing Number']
            ];
            // DB::table('bank_branch')->updateOrInsert(
            //     [
            //         'bank_id' => 3,
            //         'branch_code' => $d['DBBL Branch Code']
            //     ],
            //     [
            //         'branch_name' => $d['Branch Name'], 
            //         'routing_no' => $d['Routing Number']
            //     ]
            // );


        }

        // DB::table('bank_branch')->insertOrIgnore($b);


    }

    public function benefitCheck($value='')
    {
        $get = DB::table('hr_benefits as ben')
        ->join('hr_as_basic_info as b', 'ben.ben_as_id', 'b.associate_id')
        ->where('b.as_ot', 1)
        ->whereNotNull('ben.bank_no')
        ->get();
        return $get;
    }

    public function attRemove($value='')
    {
        $get = DB::table('hr_attendance_aql AS m')
        ->join('hr_as_basic_info AS b', 'm.as_id', 'b.as_id')
        ->where('b.as_subsection_id', '!=', 108)
        ->where('m.in_date', '2021-08-15')
        ->get();
        return $get;
    }

    public function salaryRemoveAndStatusChange($value='')
    {
        // $getEmployee = DB::table('hr_as_basic_info')
        // ->where('')
    }

    public function otFastivalPayment()
    {

        $getAtt = DB::table('hr_attendance_mbm as m')
        ->select('b.as_id', 'b.as_name', 'b.associate_id', 'b.shift_roaster_status', 'b.as_ot', 'b.as_unit_id', 'm.in_date')
        ->join('hr_as_basic_info as b', 'm.as_id', 'b.as_id')
        ->whereIn('b.as_unit_id', [1,4,5])
        ->where('b.as_status', 1)
        ->where('b.as_ot', 1)
        ->get();

        $getEmployee = DB::table('hr_as_basic_info')
        ->select('as_id', 'as_name', 'associate_id', 'shift_roaster_status', 'as_ot', 'as_unit_id')
        ->whereIn('as_unit_id', [1,4,5])
        ->where('as_status', 1)
        ->where('as_ot', 1)
        ->get();
        return $getEmployee;


        $date = '2021-07-20';
        $month =  date('m', strtotime($date));
        $year  = date('Y', strtotime($date));
        $gr = 2;
        $day_count = cal_days_in_month(CAL_GREGORIAN,$month,$year);
        
        $ex = DB::table('hr_salary_adjust_details as d')
                    ->select(DB::raw('concat(m.associate_id,d.date) as d'), 'd.amount')
                    ->leftJoin('hr_salary_adjust_master as m', 'm.id','d.salary_adjust_master_id')
                    ->where('m.month', date('n', strtotime($date)))
                    ->where('d.type', 2)
                    ->get()
                    ->pluck('amount','d');
        
        
        $data = DB::table('hr_attendance_mbm as a')
                 ->select(
                    'b.as_id','b.associate_id','b.as_unit_id', 
                    DB::raw('ben.ben_current_salary/'.$day_count.' as gs')
                )
                 ->leftJoin('hr_as_basic_info as b', 'b.as_id', 'a.as_id')
                 //->leftJoin('holiday_roaster as h', 'h.as_id', 'b.associate_id')
                 ->leftJoin('hr_benefits as ben', 'ben.ben_as_id', 'b.associate_id')
                 //->whereIn('b.associate_id',['19C101174N'])
                 ->where('b.as_subsection_id',108)
                 //->where('h.remarks','OT')
                 //->where('b.as_ot',1)
                 //->where('b.shift_roaster_status', 0)
                 //->where('b.as_doj','>','2021-05-17')
                 ->whereIn('b.as_unit_id',[1,4,5])
                 ->where('a.in_date', $date)
                 //->where('h.date', $date)
                 ->get();
                 
                 
                 
        //return count($data); 
        $chk = [];
        foreach($data as $d){
            $tableName = get_att_table($d->as_unit_id);
            
            if(isset($ex[$d->associate_id.$date])){
                
            }else{
               $chk[] =  $d->associate_id.$date;
            
                $master = SalaryAdjustMaster::firstOrNew([
                    'associate_id' => $d->associate_id,
                    'month' => $month,
                    'year' => $year
                ]);
                $master->save();

                $detail = new SalaryAdjustDetails();
                $detail->salary_adjust_master_id = $master->id;
                $detail->date                    = $date;
                $detail->amount                  = round($d->gs * $gr,2);
                $detail->type                    = 2;
                $detail->comment                 = '';
                $detail->save();
                
                $queue = (new ProcessUnitWiseSalary($tableName, $month, $year, $d->as_id, $day_count))
                    ->onQueue('salarygenerate')
                    ->delay(Carbon::now()->addSeconds(2));
                    dispatch($queue);
            }
        }
        
        return $chk;
    }

    public function getEmployee(Request $request)
    {
        
        try {
            $query = Employee::select('as_id', 'as_name', 'as_unit_id', 'as_location', 'as_department_id', 'as_section_id', 'as_subsection_id', 'as_ot', 'as_status', 'as_oracle_code');

            if(count($request->all()) > 0){
                foreach ($request->all() as $key => $value) {
                    $values = explode(',', $value);
                    $keys = trim($key);
                    $query->whereIn($keys, $values);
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
        ->where('m.month', '09')
        ->where('m.year', '2021')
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

    public function logFileDownloadAndRead($value='')
    {
        // $directory = 'assets/file/'.date("Y").'/'.date("m").'/'.date("d").'/';
        // //If the directory doesn't already exists.
        // if(!is_dir($directory)){
        //     //Create our directory.
        //     mkdir($directory, 755, true);
        // }

        $data = json_encode(['Element 1','Element 2','Element 3','Element 4','Element 5']);
        $file = time() .rand(). '_file.text';
        $destinationPath=public_path()."/upload/";
        if (!is_dir($destinationPath)) {  mkdir($destinationPath,0777,true);  }

        File::put($destinationPath.$file,$data);
        
        return "success";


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
        ->whereIn('hr_att_special.in_date', ['2021-09-03', '2021-09-10', '2021-09-17', '2021-09-24'])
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
        ->whereNotIn('b.as_id', $getSalary)
        ->whereBetween('b.bill_date', ['2021-08-01', '2021-08-31'])
        ->where('b.bill_type', 1)
        ->pluck('id')->chunk(100);
        // return ($get);
        foreach($get as $bill){
            DB::table('hr_bill')->whereIn('id', $bill)->delete();
        }
        return 'success';
    }

    public function buyerSalaryProcess($value='')
    {
        $buyerId = 3; //3 = ceil2, 4 = ceil4
        
        $insert = [
            '21H113890N', '21H113895N'
        ];
        $date = '2021-08-01';

        $buyer = DB::table('hr_buyer_template')->where('id', $buyerId)->first();

        $queue = (new ProcessBuyerSalary($buyer, date('m', strtotime($date)), date('Y', strtotime($date)), array_keys($insert)))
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

    public function afterLeftSalaryCheck($value='')
    {
        $yearMonth = '2021-08';
        $yearMonthExp = explode('-', $yearMonth);
        $year = $yearMonthExp[0];
        $month = $yearMonthExp[1];

        $currentYear = '2021';
        $currentMonth = '09';

        $getEmployee = DB::table('hr_as_basic_info')
        ->where(DB::raw('DATE_FORMAT(as_status_date, "%Y-%m")'), $yearMonth)
        ->whereIn('as_status', [2,5])
        ->pluck('as_status', 'associate_id');
        $empIds = array_keys($getEmployee->toArray());

        $getSalary = DB::table('hr_monthly_salary')
        ->select('id', 'as_id', 'emp_status', 'month', 'year')
        ->where('year', $currentYear)
        ->where('month', $currentMonth)
        ->whereIn('emp_status', [1])
        ->whereIn('as_id', $empIds)
        ->get();

        $d = [];
        foreach($getSalary as $salary){
            $empStatus = $getEmployee[$salary->as_id]??'';

            if($empStatus != ''){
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
        dd($getSalary);



    }

    public function salaryDayCheck($value='')
    {
        
        $getSalary = DB::table('hr_monthly_salary AS s')
        ->select('s.as_id', 's.year', 's.month', 'b.as_doj', 'b.as_status_date', 's.present', 's.absent', 's.leave', 's.holiday')
        ->join('hr_as_basic_info AS b', 's.as_id', 'b.associate_id')
        ->where('s.year', 2021)
        ->where('s.month', '09')
        ->whereIn('s.unit_id', [1,4,5])
        ->where('b.as_doj', '>=', '2021-09-01')
        ->get();
        return $getSalary;
        return $getSalary;
    }

    public function attendanceReCal($value='')
    {
        $data = ['14M500090O',
            '21D501377O',
            '21C501308O',
            '21H501823O',
            '21C501309O',
            '21H501854O',
        ];

        foreach ($data as $value) {
            $getEmployee = DB::table('hr_as_basic_info')
            ->where('associate_id', $value)
            ->pluck('as_id')
            ->first();

            $this->attDataProcess->attendanceReCallHistory($getEmployee, '2021-09-10');
        }

        return "success";
    }

    public function exlkd($value='')
    {
        $data = [];
        $getEmployee = DB::table('hr_as_basic_info')
        ->select('associate_id', 'as_id')
        ->whereIn('as_unit_id', [1,4,5])
        ->where('as_status', 1)
        ->get()
        ->keyBy('associate_id');
        $d = [];
        foreach ($data as $key => $value) {
            $emp = $getEmployee[$key];
            $att = DB::table('hr_attendance_mbm')
            ->where('as_id', $emp->as_id)
            ->where('in_date', $value['Date'])
            ->first();

            if($att == null){
                $d[] = $key;
            }
        }
        return $d;

    }

    public function designationGradeOnUpdate($value='')
    {
        
        $getData = array(
            204 => array('hr_grade_id' => '12'),
            206 => array('hr_grade_id' => '8'),
            196 => array('hr_grade_id' => '19'),
            211 => array('hr_grade_id' => '16'),
            218 => array('hr_grade_id' => '18'),
            454 => array('hr_grade_id' => '17'),
            229 => array('hr_grade_id' => '13'),
            230 => array('hr_grade_id' => '9'),
            242 => array('hr_grade_id' => '6'),
            407 => array('hr_grade_id' => '14'),
            198 => array('hr_grade_id' => '3'),
            264 => array('hr_grade_id' => '3'),
            458 => array('hr_grade_id' => '3'),
            389 => array('hr_grade_id' => '2'),
            289 => array('hr_grade_id' => '10'),
            416 => array('hr_grade_id' => '1'),
            294 => array('hr_grade_id' => '1'),
            296 => array('hr_grade_id' => '1'),
            370 => array('hr_grade_id' => '7'),
            397 => array('hr_grade_id' => '15'),
            356 => array('hr_grade_id' => '11'),
            418 => array('hr_grade_id' => '7'),
            380 => array('hr_grade_id' => '7'),
            419 => array('hr_grade_id' => '6'),
            214 => array('hr_grade_id' => '32'),
            231 => array('hr_grade_id' => '1'),
            460 => array('hr_grade_id' => '1'),
            297 => array('hr_grade_id' => '6'),
            326 => array('hr_grade_id' => '1'),
            328 => array('hr_grade_id' => '1'),
            201 => array('hr_grade_id' => '36'),
            400 => array('hr_grade_id' => '33'),
            425 => array('hr_grade_id' => '33'),
            426 => array('hr_grade_id' => '36'),
            473 => array('hr_grade_id' => '33'),
            480 => array('hr_grade_id' => '33'),
            413 => array('hr_grade_id' => '32'),
            485 => array('hr_grade_id' => '33'),
            213 => array('hr_grade_id' => '33'),
            216 => array('hr_grade_id' => '33'),
            222 => array('hr_grade_id' => '33'),
            428 => array('hr_grade_id' => '33'),
            225 => array('hr_grade_id' => '33'),
            429 => array('hr_grade_id' => '33'),
            493 => array('hr_grade_id' => '31'),
            247 => array('hr_grade_id' => '33'),
            472 => array('hr_grade_id' => '32'),
            248 => array('hr_grade_id' => '33'),
            254 => array('hr_grade_id' => '33'),
            255 => array('hr_grade_id' => '33'),
            430 => array('hr_grade_id' => '33'),
            259 => array('hr_grade_id' => '34'),
            432 => array('hr_grade_id' => '34'),
            422 => array('hr_grade_id' => '34'),
            270 => array('hr_grade_id' => '34'),
            257 => array('hr_grade_id' => '34'),
            271 => array('hr_grade_id' => '34'),
            263 => array('hr_grade_id' => '34'),
            481 => array('hr_grade_id' => '34'),
            434 => array('hr_grade_id' => '34'),
            398 => array('hr_grade_id' => '34'),
            273 => array('hr_grade_id' => '34'),
            276 => array('hr_grade_id' => '34'),
            278 => array('hr_grade_id' => '34'),
            265 => array('hr_grade_id' => '34'),
            494 => array('hr_grade_id' => '34'),
            433 => array('hr_grade_id' => '34'),
            462 => array('hr_grade_id' => '34'),
            285 => array('hr_grade_id' => '36'),
            288 => array('hr_grade_id' => '33'),
            491 => array('hr_grade_id' => '33'),
            476 => array('hr_grade_id' => '33'),
            490 => array('hr_grade_id' => '32'),
            298 => array('hr_grade_id' => '33'),
            465 => array('hr_grade_id' => '35'),
            300 => array('hr_grade_id' => '35'),
            436 => array('hr_grade_id' => '35'),
            459 => array('hr_grade_id' => '33'),
            303 => array('hr_grade_id' => '35'),
            314 => array('hr_grade_id' => '35'),
            315 => array('hr_grade_id' => '35'),
            316 => array('hr_grade_id' => '35'),
            482 => array('hr_grade_id' => '35'),
            401 => array('hr_grade_id' => '35'),
            317 => array('hr_grade_id' => '35'),
            414 => array('hr_grade_id' => '35'),
            318 => array('hr_grade_id' => '35'),
            415 => array('hr_grade_id' => '35'),
            319 => array('hr_grade_id' => '35'),
            320 => array('hr_grade_id' => '35'),
            406 => array('hr_grade_id' => '35'),
            321 => array('hr_grade_id' => '35'),
            453 => array('hr_grade_id' => '35'),
            322 => array('hr_grade_id' => '35'),
            309 => array('hr_grade_id' => '35'),
            440 => array('hr_grade_id' => '33'),
            329 => array('hr_grade_id' => '32'),
            333 => array('hr_grade_id' => '33'),
            334 => array('hr_grade_id' => '33'),
            337 => array('hr_grade_id' => '33'),
            403 => array('hr_grade_id' => '32'),
            343 => array('hr_grade_id' => '33'),
            492 => array('hr_grade_id' => '33'),
            349 => array('hr_grade_id' => '33'),
            483 => array('hr_grade_id' => '33'),
            350 => array('hr_grade_id' => '32'),
            354 => array('hr_grade_id' => '32'),
            355 => array('hr_grade_id' => '32'),
            374 => array('hr_grade_id' => '32'),
            358 => array('hr_grade_id' => '32'),
            359 => array('hr_grade_id' => '32'),
            474 => array('hr_grade_id' => '32'),
            367 => array('hr_grade_id' => '33'),
            445 => array('hr_grade_id' => '31'),
            388 => array('hr_grade_id' => '33'),
            464 => array('hr_grade_id' => '33')
        );
        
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

    public function recruitmentProcess()
    {
        $id = 1;
        $d = $this->recruit->recruitmentApprovalProcess($id);
        return $d;
    }

    public function bonusArea()
    {
        $data = [];
        // get bonus data
        $getBonus = [];
        // get benefit data
        $getBenefit = [];
        // store data bonus area
        
    }
}
