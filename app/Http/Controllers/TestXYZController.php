<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Jobs\ProcessAttendanceIntime;
use App\Jobs\ProcessAttendanceOuttime;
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
use App\Repository\Hr\AttendanceProcessRepository;
use App\Repository\Hr\SalaryRepository;
use App\Repository\Hr\ShiftRepository;
use Carbon\Carbon;
use Carbon\CarbonImmutable;
use DB;
use Illuminate\Http\Request;
use Rap2hpoutre\FastExcel\FastExcel;
use Spatie\Activitylog\Models\Activity;

class TestXYZController extends Controller
{
    protected $attProcess;
    protected $salary;
    protected $shiftRepository;
    function __construct(AttendanceProcessRepository $attProcess, SalaryRepository $salary, ShiftRepository $shiftRepository)
    {
        $this->attProcess = $attProcess;
        $this->salary = $salary;
        $this->shiftRepository = $shiftRepository;
    }
    public function rfidUpdate()
    {
        
        // $queue = (new ProcessDailyActivity())
        //         ->delay(Carbon::now()->addSeconds(2));
        //         dispatch($queue);
        // return "success";
        
        return $this->slaryjob();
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
        $asId =16002;//15794;//9071; //3762;
        $year = 2021;
        $month = '08';
        $totalDay = 31;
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
        $getData = array();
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
            $date = '2021-06-15';
            $line = 'A02';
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
        ->whereIn('as_unit_id', [1,4,5])
        // ->where('as_department_id', '!=', 67)
        // ->where('as_subsection_id', '!=', 108)
        ->where('as_status', 1)
        ->get()
        ->keyBy('associate_id');

        $getData = [];
        
        foreach($getData as $key=> $value){
            if(isset($getEmployee[$key])){
                $date = '2021-07-27';
                $val = $value[4];
                if($val != ''){
                    $remarks = date('d-m-Y', strtotime($val));
                    $msg = 'Eid UL Adha Replace Holiday('.$remarks.')';
                    DB::table('holiday_roaster')
                    ->updateOrInsert([
                        'as_id' => $getEmployee[$key]->associate_id,
                        'date'  => $date
                    ],
                    [
                        'year' => '2021',
                        'month' => '07',
                        'remarks' => 'Holiday',
                        'comment' => $msg,
                        'status' => 1
                    ]);
                }else{
                    DB::table('holiday_roaster')
                    ->updateOrInsert([
                        'as_id' => $getEmployee[$key]->associate_id,
                        'date'  => $date
                    ],
                    [
                        'year' => '2021',
                        'month' => '07',
                        'remarks' => 'Holiday',
                        'comment' => null,
                        'status' => 1
                    ]);
                }
                
            }
            
        }
        return 'success';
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

        $getDesignationD = array(
            'CLEANING MAN' => array('new_des' => 'CLEANER'),
            'CLEANER' => array('new_des' => 'CLEANER'),
            'COOKER' => array('new_des' => 'COOK'),
            'COOK' => array('new_des' => 'COOK'),
            'DRIVER' => array('new_des' => 'DRIVER'),
            'JR. SECURITY GUARD' => array('new_des' => 'JUNIOR SECURITY GUARD'),
            'JR. Welfare Officer' => array('new_des' => 'JUNIOR WELFARE OFFICER'),
            'LIFT MAN' => array('new_des' => 'JUNIOR OFFICER'),
            'MEDICAL ASSISTANT' => array('new_des' => 'MEDICAL ASSISTANT'),
            'MESSENGER' => array('new_des' => 'MESSENGER'),
            'NURSE' => array('new_des' => 'NURSE'),
            'OFFICE ASSISTANT' => array('new_des' => 'OFFICE ASSISTANT'),
            'PEON' => array('new_des' => 'OFFICE ASSISTANT'),
            'PAINTER' => array('new_des' => 'PAINTER'),
            'SECURITY GUARD' => array('new_des' => 'SECURITY GUARD'),
            'SR. WELFARE OFFICER' => array('new_des' => 'SENIOR WELFARE OFFICER'),
            'SWEEPER' => array('new_des' => 'SWEEPER'),
            'WELFARE OFFICER' => array('new_des' => 'WELFARE OFFICER'),
            'ASSISTANT' => array('new_des' => 'ASSISTANT'),
            'ASSISTANT PATTERN' => array('new_des' => 'ASSISTANT'),
            'HELPER' => array('new_des' => 'ASSISTANT'),
            'TRAINEE' => array('new_des' => 'MANAGEMENT TRAINEE'),
            'ASSISTANT MERCHANDISER' => array('new_des' => 'JUNIOR EXECUTIVE'),
            'JUNIOR EXECUTIVE COMMERCIAL' => array('new_des' => 'JUNIOR EXECUTIVE'),
            'SENIOR MARKER MAN' => array('new_des' => 'JUNIOR OFFICER'),
            'JUNIOR OFFICER' => array('new_des' => 'JUNIOR OFFICER'),
            'SEWING TECHNICAL' => array('new_des' => 'JUNIOR OFFICER'),
            'SAMPLE COORDINATOR' => array('new_des' => 'JUNIOR OFFICER'),
            'JR OFFICER' => array('new_des' => 'JUNIOR OFFICER'),
            'PLUMBER' => array('new_des' => 'JUNIOR OFFICER'),
            'SUPERVISOR' => array('new_des' => 'JUNIOR OFFICER'),
            'LAB TECHNICIAN' => array('new_des' => 'JUNIOR OFFICER'),
            'CARPENTER' => array('new_des' => 'JUNIOR OFFICER'),
            'SECURITY SUPERVISOR' => array('new_des' => 'JUNIOR OFFICER'),
            'A C TECHNICIAN' => array('new_des' => 'JUNIOR OFFICER'),
            'PRODUCTION CLARK' => array('new_des' => 'JUNIOR OFFICER'),
            'JUNIOR OFFICER FIRE SAFETY' => array('new_des' => 'JUNIOR OFFICER'),
            'JUNIOR R&D OFFICER' => array('new_des' => 'JUNIOR OFFICER'),
            'ASST. PRODUCT SAFETY OFFICER' => array('new_des' => 'JUNIOR OFFICER'),
            'ASST. FABRIC TECHNOLOGIST' => array('new_des' => 'JUNIOR OFFICER'),
            'ASSISTANT AUTOMOBILE MECHANIC' => array('new_des' => 'JUNIOR OFFICER'),
            'System Engineer' => array('new_des' => 'EXECUTIVE'),
            'EXECUTIVE' => array('new_des' => 'EXECUTIVE'),
            'ECR' => array('new_des' => 'EXECUTIVE'),
            'PATTERN MASTER' => array('new_des' => 'OFFICER'),
            'OFFICER' => array('new_des' => 'OFFICER'),
            'MERCHANDISER' => array('new_des' => 'OFFICER'),
            'QUALITY ASSURANCE' => array('new_des' => 'OFFICER'),
            'MEDICAL OFFICER' => array('new_des' => 'OFFICER'),
            'SR. SUPERVISOR' => array('new_des' => 'OFFICER'),
            'LINE MANAGER' => array('new_des' => 'OFFICER'),
            'SITE ENGINEER' => array('new_des' => 'OFFICER'),
            'AUTOMOBILE MECHANIC' => array('new_des' => 'OFFICER'),
            'GPQ' => array('new_des' => 'OFFICER'),
            'PRODUCTION COORDINATOR' => array('new_des' => 'OFFICER'),
            'TRAINER' => array('new_des' => 'OFFICER'),
            'FINAL AUDITOR' => array('new_des' => 'OFFICER'),
            'LINE LEADER' => array('new_des' => 'OFFICER'),
            'PRODUCT SAFETY OFFICER' => array('new_des' => 'OFFICER'),
            'SR. EXECUTIVE' => array('new_des' => 'SENIOR EXECUTIVE'),
            'SENIOR SYSTEM SUPPORT OFFICER' => array('new_des' => 'SENIOR EXECUTIVE'),
            'SENIOR MERCHANDISER' => array('new_des' => 'SENIOR EXECUTIVE'),
            'DESIGNER' => array('new_des' => 'SENIOR EXECUTIVE'),
            'SR. OFFICER' => array('new_des' => 'SENIOR OFFICER'),
            'SAMPLE INCHARG' => array('new_des' => 'SENIOR OFFICER'),
            'DYING SHIFT INCHARGE' => array('new_des' => 'SENIOR OFFICER'),
            'SENIOR OFFICER' => array('new_des' => 'SENIOR OFFICER'),
            'IN-CHARGE SEWING MACHINE' => array('new_des' => 'SENIOR OFFICER'),
            'SENIOR TECHNICIAN' => array('new_des' => 'SENIOR OFFICER'),
            'SENIOR SITE ENGINEER' => array('new_des' => 'SENIOR OFFICER'),
            'QUALITY IN CHARGE' => array('new_des' => 'SENIOR OFFICER'),
            'DYEING INCHARGE' => array('new_des' => 'SENIOR OFFICER'),
            'INCHARGE' => array('new_des' => 'SENIOR OFFICER'),
            'EMBROIDERY INCHARGE' => array('new_des' => 'SENIOR OFFICER'),
            'IN-CHARGE SPECIAL MACHINE' => array('new_des' => 'SENIOR OFFICER'),
            'SHIFT INCHARGE (DRY PRC)' => array('new_des' => 'SENIOR OFFICER'),
            'SR. LINE MANAGER' => array('new_des' => 'SENIOR OFFICER'),
            'SECURITY INCHARGE' => array('new_des' => 'SENIOR OFFICER'),
            'ASST. MANAGER' => array('new_des' => 'ASSISTANT MANAGER'),
            'SENIOR INCHARGE' => array('new_des' => 'ASSISTANT MANAGER'),
            'SR. SHIFT INCHARGE' => array('new_des' => 'ASSISTANT MANAGER'),
            'DEPUTY MANAGER' => array('new_des' => 'DEPUTY MANAGER'),
            'MANAGER' => array('new_des' => 'MANAGER'),
            'PRODUCTION MANAGER' => array('new_des' => 'MANAGER'),
            'SENIOR MANAGER' => array('new_des' => 'SENIOR MANAGER'),
            'ASST GENERAL MANAGER' => array('new_des' => 'ASSISTANT GENERAL MANAGER'),
            'DEPUTY GENERAL MANAGER' => array('new_des' => 'DEPUTY GENERAL MANAGER'),
            'GENERAL MANAGER.' => array('new_des' => 'GENERAL MANAGER'),
            'SENIOR GENERAL MANAGER' => array('new_des' => 'SENIOR GENERAL MANAGER'),
            'ASST VICE PRESIDENT' => array('new_des' => 'ASSISTANT VICE PRESIDENT'),
            'CHIEF OPERATING OFFICER' => array('new_des' => 'CHIEF OPERATING OFFICER'),
            'CHIEF EXECUTIVE OFFICER' => array('new_des' => 'CHIEF EXECUTIVE OFFICER'),
            'ASST.MANAGING DIRECTOR' => array('new_des' => 'ASSISTANT MANAGING DIRECTOR'),
            'STORE ASSISTANT' => array('new_des' => 'STORE ASSISTANT'),
            'BABY SITTER' => array('new_des' => 'BABY SITTER'),
            'CAREGIVER' => array('new_des' => 'CAREGIVER'),
            'FORK LIFT OPERATOR' => array('new_des' => 'FORK LIFT OPERATOR'),
            'PHOTO COPY MACHINE OPR' => array('new_des' => 'PHOTOCOPY MACHINE OPERATOR'),
            'PRODUCTION COUNTER' => array('new_des' => 'PRODUCTION REPORTER'),
            'PRODUCTION REPORTER' => array('new_des' => 'PRODUCTION REPORTER'),
            'SENIOR CUTTER MAN' => array('new_des' => 'SENIOR CUTTERMAN'),
            'SENIOR IRON MAN' => array('new_des' => 'SENIOR IRONMAN'),
            'SR. IRON MAN' => array('new_des' => 'SENIOR IRONMAN'),
            'SR. OPERATOR' => array('new_des' => 'SENIOR OPERATOR'),
            'SR SEWING MACHINE OPERATOR' => array('new_des' => 'SENIOR OPERATOR'),
            'SR. SAMPLE OPERATOR' => array('new_des' => 'SENIOR OPERATOR'),
            'SR. WASHING MACHINE OPERATOR' => array('new_des' => 'SENIOR OPERATOR'),
            'SR. QUALITY INSPECTOR' => array('new_des' => 'SENIOR QUALITY INSPECTOR'),
            'SENIOR SAMPLE MAN' => array('new_des' => 'SENIOR SAMPLEMAN'),
            'SENIOR SPOT MAN' => array('new_des' => 'SENIOR SPOTMAN'),
            'ASSISTANT ETP OPERATOR' => array('new_des' => 'ASSISTANT ETP OPERATOR'),
            'ASSISTANT LIFT OPERATOR' => array('new_des' => 'ASSISTANT LIFT OPERATOR'),
            'ASSISTANT PRODUCTION REPORTER' => array('new_des' => 'ASSISTANT PRODUCTION REPORTER'),
            'AUTO SPREADER' => array('new_des' => 'AUTO SPREADER'),
            'BUNDLE MAN' => array('new_des' => 'BUNDLINGMAN'),
            'CANTEEN BOY' => array('new_des' => 'CANTEEN BOY'),
            'CHECKER' => array('new_des' => 'CHECKER'),
            'CUTTER MAN' => array('new_des' => 'CUTTERMAN'),
            'DISTRIBUTOR' => array('new_des' => 'DISTRIBUTOR'),
            'FOLDING MAN' => array('new_des' => 'FOLDINGMAN'),
            'GARDENER' => array('new_des' => 'GARDENER'),
            'INPUT-MAN' => array('new_des' => 'INPUTMAN'),
            'DELIVERY MAN' => array('new_des' => 'INPUTMAN'),
            'IRON MAN' => array('new_des' => 'IRONMAN'),
            'FABRICS ISSUE MAN' => array('new_des' => 'ISSUEMAN'),
            'JR.SECURITY GUARD' => array('new_des' => 'JUNIOR SECURITY GUARD'),
            'STORE LABOR' => array('new_des' => 'LOADER'),
            'PACKING LABOR' => array('new_des' => 'LOADER'),
            'MAINTENANCE LABOR' => array('new_des' => 'LOADER'),
            'FINISHING LABOR' => array('new_des' => 'LOADER'),
            'CUTTING LABOR' => array('new_des' => 'LOADER'),
            'LOADER' => array('new_des' => 'LOADER'),
            'LABOR' => array('new_des' => 'LOADER'),
            'NIDDLE MAN' => array('new_des' => 'NEEDLEMAN'),
            'NEEDLE MAN' => array('new_des' => 'NEEDLEMAN'),
            'NUMBERING MAN' => array('new_des' => 'NUMBERINGMAN'),
            'OPERATOR' => array('new_des' => 'OPERATOR'),
            'EMBROIDERY OPERATOR' => array('new_des' => 'OPERATOR'),
            'SEWING MACHINE OPERATOR' => array('new_des' => 'OPERATOR'),
            'DRY. MACHINE OPERATOR' => array('new_des' => 'OPERATOR'),
            'WASHING MACHINE OPERATOR' => array('new_des' => 'OPERATOR'),
            'FUSING MACHINE OPERATOR' => array('new_des' => 'OPERATOR'),
            'LAB OPERATOR' => array('new_des' => 'OPERATOR'),
            'ORDINARY ELECTRICIAN' => array('new_des' => 'ORDINARY ELECTRICIAN'),
            'PACKER' => array('new_des' => 'PACKINGMAN'),
            'PACKING MAN' => array('new_des' => 'PACKINGMAN'),
            'PION' => array('new_des' => 'PEON'),
            'POLY MAN' => array('new_des' => 'POLYMAN'),
            'PRINTER' => array('new_des' => 'PRINTER'),
            'QUALITY INSPECTOR' => array('new_des' => 'QUALITY INSPECTOR'),
            'SAMPLE MAN' => array('new_des' => 'SAMPLEMAN'),
            'Scissor Man' => array('new_des' => 'SCISSORMAN'),
            'SPOT MAN' => array('new_des' => 'SPOTMAN'),
            'TAG MAN' => array('new_des' => 'TAGMAN'),
            'JR. BUNDLE MAN' => array('new_des' => 'JUNIOR BUNDLINGMAN'),
            'JR. CUTTER MAN' => array('new_des' => 'JUNIOR CUTTERMAN'),
            'Jr. Distributor' => array('new_des' => 'JUNIOR DISTRIBUTOR'),
            'JUNIOR FOLDING MAN' => array('new_des' => 'JUNIOR FOLDINGMAN'),
            'JR.FOLDING MAN/WOMAN' => array('new_des' => 'JUNIOR FOLDINGMAN'),
            'JR. INPUT-MAN' => array('new_des' => 'JUNIOR INPUTMAN'),
            'JUNIOR IRONMAN' => array('new_des' => 'JUNIOR IRONMAN'),
            'JR FINISHING IRON MAN' => array('new_des' => 'JUNIOR IRONMAN'),
            'JR. LAY MAN' => array('new_des' => 'JUNIOR LAYMAN'),
            'JUNIOR NIDDLE MAN' => array('new_des' => 'JUNIOR NIDDLEMAN'),
            'JR. NUMBERING MAN' => array('new_des' => 'JUNIOR NUMBERINGMAN'),
            'JR. OPERATOR' => array('new_des' => 'JUNIOR OPERATOR'),
            'JR SEWING MACHINE OPERATOR' => array('new_des' => 'JUNIOR OPERATOR'),
            'JR.SEWING MACHINE OPERATOR' => array('new_des' => 'JUNIOR OPERATOR'),
            'JR. EMBROIDERY OPERATOR' => array('new_des' => 'JUNIOR OPERATOR'),
            'JR. DRYER OPERATOR' => array('new_des' => 'JUNIOR OPERATOR'),
            'JR. WASHING MACHINE OPERATOR' => array('new_des' => 'JUNIOR OPERATOR'),
            'JR. FUSING MACHINE OPERATOR' => array('new_des' => 'JUNIOR OPERATOR'),
            'JR.OPERATOR LAB' => array('new_des' => 'JUNIOR OPERATOR'),
            'JUNIOR PACKER' => array('new_des' => 'JUNIOR PACKER'),
            'JUNIOR QUALITY INSPECTOR' => array('new_des' => 'JUNIOR QUALITY INSPECTOR'),
            'JR.QUALITY INSPECTOR' => array('new_des' => 'JUNIOR QUALITY INSPECTOR'),
            'JUNIOR SAMPLE MAN' => array('new_des' => 'JUNIOR SAMPLEMAN'),
            'JR. SCISSOR MAN' => array('new_des' => 'JUNIOR SCISSORMAN'),
            'JR. SPOT MAN' => array('new_des' => 'JUNIOR SPOTMAN'),
            'JR. TAG MAN' => array('new_des' => 'JUNIOR TAGMAN'),
            'ORDENARY SAMPLE MAN' => array('new_des' => 'ORDENARY SAMPLE MAN'),
            'ORD. BUNDLE MAN' => array('new_des' => 'ORDINARY BUNDLINGMAN'),
            'ORDINARY BUNDLING MAN' => array('new_des' => 'ORDINARY BUNDLINGMAN'),
            'ORDI. CUTTER MAN' => array('new_des' => 'ORDINARY CUTTERMAN'),
            'ORD. FOLDING MAN' => array('new_des' => 'ORDINARY FOLDINGMAN'),
            'ORDINARY FOLDING MAN' => array('new_des' => 'ORDINARY FOLDINGMAN'),
            'ORDINARY INPUTMAN' => array('new_des' => 'ORDINARY INPUTMAN'),
            'ORD. INPUTMAN' => array('new_des' => 'ORDINARY INPUTMAN'),
            'ORD. FINISHING IRONMAN' => array('new_des' => 'ORDINARY IRONMAN'),
            'ORDINARY IRONMAN' => array('new_des' => 'ORDINARY IRONMAN'),
            'ORDINARY LAY-MAN' => array('new_des' => 'ORDINARY LAYMAN'),
            'ORD. LAYER MAN' => array('new_des' => 'ORDINARY LAYMAN'),
            'Ordinary Marker Man' => array('new_des' => 'ORDINARY MARKERMAN'),
            'ORDINARY NEEDLEMAN' => array('new_des' => 'ORDINARY NEEDLEMAN'),
            'ORD. NUMBERING MAN' => array('new_des' => 'ORDINARY NUMBERINGMAN'),
            'ORDINARY NUMBERING MAN' => array('new_des' => 'ORDINARY NUMBERINGMAN'),
            'ORD SEWING MACH OPERATOR' => array('new_des' => 'ORDINARY OPERATOR'),
            'ORD. FUSING MACHINE OPERATOR' => array('new_des' => 'ORDINARY OPERATOR'),
            'ORD.WASHING MACHINE OPERATOR' => array('new_des' => 'ORDINARY OPERATOR'),
            'ORDINARY OPERATOR' => array('new_des' => 'ORDINARY OPERATOR'),
            'MACING MAN' => array('new_des' => 'ORDINARY OPERATOR'),
            'ORD. DEN. OPERATOR' => array('new_des' => 'ORDINARY OPERATOR'),
            'ORDI. OPERATOR RELAXATION' => array('new_des' => 'ORDINARY OPERATOR'),
            'ORDI. DRYER OPERATOR' => array('new_des' => 'ORDINARY OPERATOR'),
            'ORDINARY PACKER' => array('new_des' => 'ORDINARY PACKER'),
            'ORDINARY POLY MAN' => array('new_des' => 'ORDINARY POLYMAN'),
            'ORDINARY PRINTER' => array('new_des' => 'ORDINARY PRINTER'),
            'ORDINARY QUALITY INSPECTOR' => array('new_des' => 'ORDINARY QUALITY INSPECTOR'),
            'ORDINARY RECEIVE MAN' => array('new_des' => 'ORDINARY RECEIVEMAN'),
            'ORD. SCISSOR MAN' => array('new_des' => 'ORDINARY SCISSORMAN'),
            'ORDINARY SCISSOR MAN' => array('new_des' => 'ORDINARY SCISSORMAN'),
            'ORDINARY SHADE MAN' => array('new_des' => 'ORDINARY SHADEMAN'),
            'ORDINARY SPOT MAN' => array('new_des' => 'ORDINARY SPOTMAN'),
            'ORD. TAG. MAN' => array('new_des' => 'ORDINARY TAGMAN'),
            'ASSISTANT PRINTER' => array('new_des' => 'ASSISTANT PRINTER'),
            'LINE IRON MAN' => array('new_des' => 'LINE IRONMAN'),
            'SEWING IRON MAN' => array('new_des' => 'LINE IRONMAN'),
        );
        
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
        $getData = array(
            0 => array('DBBL Branch Code' => '101', 'Branch Name' => 'Local Office', 'Routing Number' => '090273889'),
            1 => array('DBBL Branch Code' => '102', 'Branch Name' => 'Agrabad Branch', 'Routing Number' => '090150131'),
            2 => array('DBBL Branch Code' => '103', 'Branch Name' => 'Banani', 'Routing Number' => '090260434'),
            3 => array('DBBL Branch Code' => '105', 'Branch Name' => 'Motijheel Foreign Exchange Branch', 'Routing Number' => '090274309'),
            4 => array('DBBL Branch Code' => '106', 'Branch Name' => 'Narayanganj Branch', 'Routing Number' => '090671186'),
            5 => array('DBBL Branch Code' => '107', 'Branch Name' => 'Kawran Bazar Branch', 'Routing Number' => '090262537'),
            6 => array('DBBL Branch Code' => '108', 'Branch Name' => 'Shantinagar Branch', 'Routing Number' => '090276349'),
            7 => array('DBBL Branch Code' => '110', 'Branch Name' => 'Dhanmondi Branch', 'Routing Number' => '090261183'),
            8 => array('DBBL Branch Code' => '114', 'Branch Name' => 'Mohakhali Branch', 'Routing Number' => '090263194'),
            9 => array('DBBL Branch Code' => '115', 'Branch Name' => 'Mirpur Branch', 'Routing Number' => '090262982'),
            10 => array('DBBL Branch Code' => '117', 'Branch Name' => 'Uttara Branch', 'Routing Number' => '090264630'),
            11 => array('DBBL Branch Code' => '122', 'Branch Name' => 'Dhaka EPZ Branch', 'Routing Number' => '090261091'),
            12 => array('DBBL Branch Code' => '123', 'Branch Name' => 'Board Bazar Branch', 'Routing Number' => '090330227'),
            13 => array('DBBL Branch Code' => '125', 'Branch Name' => 'Bogura Branch', 'Routing Number' => '090100378'),
            14 => array('DBBL Branch Code' => '128', 'Branch Name' => 'Shimrail Branch', 'Routing Number' => '090671573'),
            15 => array('DBBL Branch Code' => '133', 'Branch Name' => 'Muradpur Branch', 'Routing Number' => '090155323'),
            16 => array('DBBL Branch Code' => '137', 'Branch Name' => 'Savar Bazar Branch', 'Routing Number' => '090264122'),
            17 => array('DBBL Branch Code' => '138', 'Branch Name' => 'Gazipur Chowrasta Branch', 'Routing Number' => '090910313'),
            18 => array('DBBL Branch Code' => '141', 'Branch Name' => 'Cumilla Branch', 'Routing Number' => '090191158'),
            19 => array('DBBL Branch Code' => '143', 'Branch Name' => 'Kadamtoli Branch', 'Routing Number' => '090153738'),
            20 => array('DBBL Branch Code' => '147', 'Branch Name' => 'Bashundhara Branch', 'Routing Number' => '090260555'),
            21 => array('DBBL Branch Code' => '149', 'Branch Name' => 'Manikganj Branch', 'Routing Number' => '090560613'),
            22 => array('DBBL Branch Code' => '151', 'Branch Name' => 'Konabari Branch', 'Routing Number' => '090330948'),
            23 => array('DBBL Branch Code' => '156', 'Branch Name' => 'Mymensingh Branch', 'Routing Number' => '090611759'),
            24 => array('DBBL Branch Code' => '164', 'Branch Name' => 'Mirpur Circle-10 Branch', 'Routing Number' => '090263136'),
            25 => array('DBBL Branch Code' => '168', 'Branch Name' => 'Kushtia Branch', 'Routing Number' => '090500949'),
            26 => array('DBBL Branch Code' => '178', 'Branch Name' => 'Rampura Branch', 'Routing Number' => '090275740'),
            27 => array('DBBL Branch Code' => '179', 'Branch Name' => 'Tongi Branch', 'Routing Number' => '090331639'),
            28 => array('DBBL Branch Code' => '182', 'Branch Name' => 'Shafipur SME/ Agriculture Branch', 'Routing Number' => '090331468'),
            29 => array('DBBL Branch Code' => '183', 'Branch Name' => 'Dakshinkhan SME/Agriculture Branch', 'Routing Number' => '090260926'),
            30 => array('DBBL Branch Code' => '188', 'Branch Name' => 'Chittagong EPZ Branch', 'Routing Number' => '090152005'),
            31 => array('DBBL Branch Code' => '193', 'Branch Name' => 'Progoti Shoroni Branch', 'Routing Number' => '090263707'),
            32 => array('DBBL Branch Code' => '194', 'Branch Name' => 'Jhawtala SME/ Agriculture Branch', 'Routing Number' => '090191161'),
            33 => array('DBBL Branch Code' => '196', 'Branch Name' => 'Tangail Branch', 'Routing Number' => '090932296'),
            34 => array('DBBL Branch Code' => '199', 'Branch Name' => 'Uttara Sonargaon Janopad Branch', 'Routing Number' => '090264656'),
            35 => array('DBBL Branch Code' => '200', 'Branch Name' => 'Digpait Branch', 'Routing Number' => '090390625'),
            36 => array('DBBL Branch Code' => '202', 'Branch Name' => 'Ashkona Branch', 'Routing Number' => '090260205'),
            37 => array('DBBL Branch Code' => '211', 'Branch Name' => 'Pallabi Branch', 'Routing Number' => '090263581'),
            38 => array('DBBL Branch Code' => '213', 'Branch Name' => 'Mawna Branch', 'Routing Number' => '090331000'),
            39 => array('DBBL Branch Code' => '215', 'Branch Name' => 'Mirer Bazar Branch', 'Routing Number' => '090330056'),
            40 => array('DBBL Branch Code' => '216', 'Branch Name' => 'Ashulia Branch', 'Routing Number' => '090260221'),
            41 => array('DBBL Branch Code' => '223', 'Branch Name' => 'Aminbazar Branch', 'Routing Number' => '090262058'),
            42 => array('DBBL Branch Code' => '227', 'Branch Name' => 'Tejgaon Branch', 'Routing Number' => '090264485'),
            43 => array('DBBL Branch Code' => '228', 'Branch Name' => 'Jhenaidah Branch', 'Routing Number' => '090440641'),
            44 => array('DBBL Branch Code' => '229', 'Branch Name' => 'Gazipur Branch', 'Routing Number' => '090330522'),
            45 => array('DBBL Branch Code' => '234', 'Branch Name' => 'Kalampur Branch', 'Routing Number' => '090262445'),
            46 => array('DBBL Branch Code' => '244', 'Branch Name' => 'Hemayetpur Branch', 'Routing Number' => '090260500'),
            47 => array('DBBL Branch Code' => '245', 'Branch Name' => 'Zirabo Branch', 'Routing Number' => '090264814'),
            48 => array('DBBL Branch Code' => '247', 'Branch Name' => 'Kanchpur Branch', 'Routing Number' => '090670129'),
            49 => array('DBBL Branch Code' => '251', 'Branch Name' => 'Chuadanga Branch', 'Routing Number' => '090180198'),
            50 => array('DBBL Branch Code' => '253', 'Branch Name' => 'Modonpur Branch', 'Routing Number' => '090670974'),
            51 => array('DBBL Branch Code' => '256', 'Branch Name' => 'Rajbari Branch', 'Routing Number' => '090820737'),
            52 => array('DBBL Branch Code' => '258', 'Branch Name' => 'Mohammadpur Branch', 'Routing Number' => '090263286'),
            53 => array('DBBL Branch Code' => '259', 'Branch Name' => 'Master Bari Branch', 'Routing Number' => '090610150'),
            54 => array('DBBL Branch Code' => '260', 'Branch Name' => 'Hasnabad Branch', 'Routing Number' => '090272569'),
            55 => array('DBBL Branch Code' => '263', 'Branch Name' => 'Thakurgaon Branch', 'Routing Number' => '090940970'),
            56 => array('DBBL Branch Code' => '277', 'Branch Name' => 'Ashulia Bazar Branch', 'Routing Number' => '090260250'),
            57 => array('DBBL Branch Code' => '280', 'Branch Name' => 'Bagher Bazar Branch', 'Routing Number' => '090330180'),
            58 => array('DBBL Branch Code' => '293', 'Branch Name' => 'Baraipara Branch', 'Routing Number' => '090260418'),
            59 => array('DBBL Branch Code' => '297', 'Branch Name' => 'Nayanpur Bazar Branch', 'Routing Number' => '090330298'),
        );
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
    
}
