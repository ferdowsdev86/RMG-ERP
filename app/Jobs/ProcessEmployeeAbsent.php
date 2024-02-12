<?php

namespace App\Jobs;

use App\Jobs\ProcessMonthlySalary;
use App\Jobs\ProcessUnitWiseSalary;
use App\Models\Employee;
use App\Models\Hr\HolidayRoaster;
use App\Models\Hr\YearlyHolyDay;
use App\Repository\Hr\AttendanceProcessRepository;
use Carbon\Carbon;
use DB;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class ProcessEmployeeAbsent implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    /**
     * Create a new job instance.
     *
     * @return void
     */
    public $tries = 5;
    public $timeout=500;
    public $tableName;
    public $dates;
    public $unitId;
    public function __construct($tableName, $dates, $unitId)
    {
        $this->tableName = $tableName;
        $this->dates = $dates;
        $this->unitId = $unitId;
    }

    /**
     * Execute the job.
     *
     * @return void
     */
    public function handle(AttendanceProcessRepository $attProcess)
    {
        $attProcess->unitAbsentProcess($this->unitId, $this->dates);
        return 'success';
        // 
        if($this->unitId == 1){
            // $getEmp = DB::table('hr_as_basic_info')
            // ->select('as_id')
            // ->where('as_status', 1)
            // ->whereIn('as_unit_id', [1, 4, 5, 9])
            // ->pluck('as_id')
            // ->toArray();
            $getEmployees = Employee::with('shift')
            ->where('as_status', 1)
            ->whereIn('as_unit_id', [1, 4, 5, 9])
            ->get()->keyBy('as_id');
        }else{
          // $getEmp = DB::table('hr_as_basic_info')
          //   ->select('as_id')
          //   ->where('as_status', 1)
          //   ->where('as_unit_id', $this->unitId)
          //   ->pluck('as_id')
          //   ->toArray();
            $getEmployees = Employee::with('shift')
            ->where('as_status', 1)
            ->where('as_unit_id', $this->unitId)
            ->get()->keyBy('as_id');
        }
        $getEmp = array_column($getEmployees->toArray(), 'as_id');
        $getYearMonth = [];
        $insert = [];
        foreach($this->dates as $date){
            $year = Carbon::parse($date)->format('Y');
            $month = Carbon::parse($date)->format('m');
            $getYearMonth[] = $year.'-'.$month;
            $getData = DB::table($this->tableName)
            ->select('as_id')
            ->where('in_date', $date)
            ->pluck('as_id')
            ->toArray(); 

            $arrayDiff = array_values(array_diff($getEmp, $getData));
            // $getEmployees = Employee::whereIn('as_id', $arrayDiff)->get()->keyBy('as_id');
            $getLeaves = DB::table('hr_leave')
                ->select('leave_ass_id', 'leave_from', 'leave_to')
                ->where('leave_from', '<=', $date)
                ->where('leave_to', '>=', $date)
                ->where('leave_status',1)
                ->get()
                ->keyBy('leave_ass_id');
            $getAbsents = DB::table('hr_absent')
                ->select('associate_id', 'date')
                ->where('date', $date)
                ->pluck('date', 'associate_id');
            $holidayRoasters = DB::table('holiday_roaster')
                ->select('as_id', 'date', 'remarks')
                ->where('date', $date)
                ->whereIn('remarks', ['Holiday', 'OT'])
                ->pluck('date', 'as_id');
            $yrHolidays = DB::table('hr_yearly_holiday_planner')
                ->select('hr_yhp_unit', 'hr_yhp_dates_of_holidays', 'hr_yhp_open_status')
                ->where('hr_yhp_unit', $this->unitId)
                ->where('hr_yhp_dates_of_holidays', $date)
                ->whereIn('hr_yhp_open_status', [0, 2])
                ->pluck('hr_yhp_dates_of_holidays', 'hr_yhp_unit');
            $getShift = [];
            if($date == date('Y-m-d') && count($arrayDiff) > 0){
                $day_of_date = Carbon::parse($date)->format('j');
                $day_num = "day_".$day_of_date;
                $getShift= DB::table("hr_shift_roaster")
                ->where('shift_roaster_month', $month)
                ->where('shift_roaster_year', $year)
                ->whereIn("shift_roaster_user_id", $arrayDiff)
                ->select([
                    $day_num,
                    'hr_shift.hr_shift_start_time',
                    'shift_roaster_user_id'
                ])
                ->leftJoin('hr_shift', function($q) use($day_num) {
                    $q->on('hr_shift.hr_shift_name', 'hr_shift_roaster.'.$day_num);
                    // $q->where('hr_shift.hr_shift_unit_id', $unitId);
                })
                ->orderBy('hr_shift.hr_shift_id', 'desc')
                ->get()
                ->keyBy('shift_roaster_user_id');
                // dd($arrayDiff, $getShift);
            }
            foreach ($arrayDiff as $key => $value) {
                // $getEmployee = Employee::where('as_id', $value)->first();
                $getEmployee = $getEmployees[$value]??null;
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
                        
                        if($date == date('Y-m-d')){
                            $unitId = $getEmployee->as_unit_id;
                                
                            /*$day_of_date = Carbon::parse($date)->format('j');
                            $day_num = "day_".$day_of_date;
                            $shift= DB::table("hr_shift_roaster")
                            ->where('shift_roaster_month', $month)
                            ->where('shift_roaster_year', $year)
                            ->where("shift_roaster_user_id", $getEmployee->as_id)
                            ->select([
                                $day_num,
                                'hr_shift.hr_shift_start_time'
                            ])
                            ->leftJoin('hr_shift', function($q) use($day_num, $unitId) {
                                $q->on('hr_shift.hr_shift_name', 'hr_shift_roaster.'.$day_num);
                                $q->where('hr_shift.hr_shift_unit_id', $unitId);
                            })
                            ->orderBy('hr_shift.hr_shift_id', 'desc')
                            ->first();*/
                            $shift = $getShift[$getEmployee->as_id]??'';
                            if(!empty($shift) && $shift->$day_num != null){
                                $cShifStartTime = strtotime(date("H:i", strtotime($shift->hr_shift_start_time)));
                                $shiftDateTime = date("Y-m-d H:i", strtotime($date.' '.$shift->hr_shift_start_time));
                            }
                            else{
                                $cShifStartTime = strtotime(date("H:i", strtotime($getEmployee->shift['hr_shift_start_time'])));
                                $shiftDateTime = date("Y-m-d H:i", strtotime($date.' '.$getEmployee->shift['hr_shift_start_time']));
                            }
                            if($shiftDateTime > date('Y-m-d 16:00') && date('Y-m-d H:i') < date('Y-m-d 16:00')){
                                $shiftFlag = 1;
                            }
                            // if($shiftDateTime > date('Y-m-d 16:00')){
                            //     $shiftFlag = 1;
                            // }
                        }

                        if($date >= $getEmployee->as_doj && $shiftFlag == 0){
                            // $getHoliday = HolidayRoaster::getHolidayYearMonthAsIdDateWiseRemarkMulti($year, $month, $getEmployee->associate_id, $date, ['Holiday', 'OT']);
                            $getHoliday = $holidayRoasters[$getEmployee->associate_id]??null;
                            if($getHoliday == null && $getEmployee->shift_roaster_status == 0){
                                // $getHoliday = YearlyHolyDay::getCheckUnitDayWiseHolidayStatusMulti($getEmployee->as_unit_id, $date, [0, 2]);
                                $getHoliday = $yrHolidays[$getEmployee->as_unit_id]??null;
                            }
                            
                            if($getHoliday == null){
                                // $getLeave = DB::table('hr_leave')
                                // ->where('leave_ass_id', $getEmployee->associate_id)
                                // ->where('leave_from', '<=', $date)
                                // ->where('leave_to', '>=', $date)
                                // ->where('leave_status',1)
                                // ->first();
                                $getLeave = $getLeaves[$getEmployee->associate_id]??'';
                                //
                                // $getAbsent = DB::table('hr_absent')
                                // ->where('associate_id', $getEmployee->associate_id)
                                // ->where('hr_unit', $getEmployee->as_unit_id)
                                // ->where('date', $date)
                                // ->first();

                                $getAbsent = $getAbsents[$getEmployee->associate_id]??'';
                                if($getLeave == '' && $getAbsent == ''){
                                    // $status = $this->absentCreate($getEmployee->associate_id, $getEmployee->as_unit_id, $date);
                                    $insert[] = [
                                        'associate_id' => $getEmployee->associate_id,
                                        'hr_unit'  => $getEmployee->as_unit_id,
                                        'date'  => $date
                                    ];
                                    // if($status == 'success'){ 
                                    //     $yearMonth = $year.'-'.$month; 
                                    //     if($month == date('m')){
                                    //         $totalDay = date('d');
                                    //     }else{
                                    //         $totalDay = Carbon::parse($yearMonth)->daysInMonth;
                                    //     }
                                    //     $queue = (new ProcessUnitWiseSalary($this->tableName, $month, $year, $getEmployee->as_id, $totalDay))
                                    //             ->onQueue('salarygenerate')
                                    //             ->delay(Carbon::now()->addSeconds(2));
                                    //             dispatch($queue);
                                    // }
                                }
                            }
                        } 
                    }

                }
            }
        }

        // absent insert
        if(count($insert) > 0){
            $chunk = collect($insert)->chunk(100);
            foreach ($chunk as $key => $n) {        
                DB::table('hr_absent')->insertOrIgnore(collect($n)->toArray());
            }
        }
        // active employee salary generate
        $getYearMonth = array_unique($getYearMonth);
        foreach ($getYearMonth as $yearMonthV) {
            $vYear = Carbon::parse($yearMonthV)->format('Y');
            $vMonth = Carbon::parse($yearMonthV)->format('m');

            if($vMonth == date('m')){
                $totalDay = date('d');
            }else{
                $totalDay = Carbon::parse($yearMonthV)->daysInMonth;
            }

            foreach ($getEmp as $emp) {
                $queuesal = 'salarygenerate';
                if($this->unitId == 2){
                    $queuesal = 'ceilsalarygenerate';
                }

                $queue = (new ProcessUnitWiseSalary($this->tableName, $vMonth, $vYear, $emp, $totalDay))
                ->onQueue($queuesal)
                ->delay(Carbon::now()->addSeconds(10));
                dispatch($queue);
            }

        }

        // update cache
        cache_daily_operation($this->unitId);
    }

    public function absentCreate($associateId, $unitId, $date)
    {
        try {
            $id = DB::table('hr_absent')
            ->insertGetId([
                'associate_id' => $associateId,
                'hr_unit'  => $unitId,
                'date'  => $date
            ]); 

            if(!empty($id)){
                return 'success';
            }else{
                return 'error';
            }
        } catch (\Exception $e) {
            /*$bug = $e->errorInfo[1];
            // $bug1 = $e->errorInfo[2];
            if($bug == 1062){
                return 'duplicate';
            }*/
            return 'error';
        }
    }
}
