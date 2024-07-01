<?php

namespace App\Jobs;

use App\Helpers\EmployeeHelper;
use App\Jobs\ProcessUnitWiseSalary;
use App\Models\Employee;
use App\Models\Hr\HolidayRoaster;
use App\Models\Hr\HrLateCount;
use App\Models\Hr\hrLateCountCustomize;
use App\Models\Hr\Shift;
use App\Repository\Hr\OvertimeRepository;
use App\Repository\Hr\ShiftRepository;
use Carbon\Carbon;
use DB;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class ProcessAttendanceOuttime implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    /**
     * Create a new job instance.
     *
     * @return void
     */
    public $tries = 5;
    public $tableName;
    public $tId;
    public $unitId;
    public function __construct($tableName, $tId, $unitId)
    {
        $this->tableName = $tableName;
        $this->tId = $tId;
        $this->unitId = $unitId;
    }

    /**
     * Execute the job.
     *
     * @return void
     */
    public function handle(ShiftRepository $shiftRepository, OvertimeRepository $overtimeRepository)
    {
        $getEmpAtt = DB::table($this->tableName)->where('id', $this->tId)->first();
        if($getEmpAtt != null){
            
            $getEmployee = Employee::
            where('as_id', $getEmpAtt->as_id)
            ->first();

            if($getEmployee != null && $getEmployee->shift != null){
                // check today holiday but working day count
                $year = Carbon::parse($getEmpAtt->in_time)->format('Y');
                $month = Carbon::parse($getEmpAtt->in_time)->format('m');
                $today = Carbon::parse($getEmpAtt->in_time)->format('Y-m-d');
                $dayStatus = EmployeeHelper::employeeDateWiseStatus($today, $getEmployee->associate_id, $getEmployee->as_unit_id, $getEmployee->shift_roaster_status);
                
                $cIn = strtotime(date("H:i", strtotime($getEmpAtt->in_time)));
                $cOut = strtotime(date("H:i", strtotime($getEmpAtt->out_time)));
                // -----
                
                $unitId = $getEmployee->as_unit_id;

                $getShift = $shiftRepository->getEmployeeShiftByDate($getEmployee->associate_id, $getEmpAtt->in_date);

                $shift = $getShift->time;
                $shiftName    = $shift->hr_shift_name;
                
                $shiftStart   = $shift->hr_shift_start_time;
                $shiftEnd     = $shift->hr_shift_end_time;
                $shiftBreak   = $shift->hr_shift_break_time;
                $nightFlag    = $shift->hr_shift_night_flag;
                $billEligible = '';
                $punch_date = $getEmpAtt->in_date;

                $shiftStartHour = Carbon::createFromFormat('Y-m-d H:i:s', $punch_date." ".$shiftStart);
                // $shiftEndHour = Carbon::createFromFormat('Y-m-d H:i:s', $punch_date." ".$shiftEnd);
                // $cShifStart = strtotime(date("H:i", strtotime($shiftStart)));
                // $cShifEnd = strtotime(date("H:i", strtotime($shiftEnd)));
                // $cBreak = $shiftBreak*60;

                //late count
                $getLateCount = HrLateCount::getUnitShiftIdWiseDateCheckExists($getEmployee->as_unit_id, $getEmployee->shift['hr_shift_name'], $getEmpAtt->in_date);
                // dd($getLateCount);
                if($getLateCount == null){
                    $getLateCount = hrLateCountCustomize::getUnitShiftWiseDateCheckExists($getEmployee->as_unit_id, $getEmployee->shift['hr_shift_name'], $getEmpAtt->in_date);
                    if($getLateCount != null){
                        $getLateCount->value = $getLateCount->time;
                    }
                }

                if($getLateCount == null){
                    $getLateCount = HrLateCount::getUnitShiftIdWiseCheckExists($getEmployee->as_unit_id, $getEmployee->shift['hr_shift_name']);
                }
                
                if($getLateCount != null){
                    if($today >= $getLateCount->date_from && $today <= $getLateCount->date_to){
                        $lateTime = $getLateCount->value;
                    }else{
                        $lateTime = $getLateCount->default_value;
                    }
                }else{
                    $lateTime = 2;
                }

                
                $addMin = '+'.$lateTime.' minute';
                $cInTime = strtotime(date('Y-m-d H:i:s', strtotime($getEmpAtt->in_time)));
                $addMinSec = '+'.$lateTime.' minute +1 seconds';
                $late_start = date('Y-m-d H:i:s', strtotime($addMinSec, strtotime($shiftStartHour)));
                $inTime = strtotime(date('Y-m-d H:i:s', strtotime($addMin, strtotime($shiftStartHour))));
                if($dayStatus == 'OT'){
                    $late = 0;
                }else if($cInTime > $inTime  || $getEmpAtt->remarks == 'DSI'){
                    $late = 1;
                }else{
                    $late = 0;
                }

                // CALCULATE OVER TIME
                if(!empty($cOut))
                {  
                    $break_minute = $shift->hr_shift_break_time;
                    $shift_start = $getEmpAtt->in_date.' '.$shift->hr_shift_start_time;
                    $shift_end = date("Y-m-d H:i:s", strtotime("+".$break_minute." minute", strtotime($getEmpAtt->in_date.' '.$shift->hr_shift_end_time)));
                    if($shift->hr_shift_night_flag == "1"){
                        $shift_end = date("Y-m-d H:i:s", strtotime("+1 day", strtotime($shift_end)));
                    }
                    $otHour = 0;
                    if($getEmployee->as_ot == 1 && $getEmpAtt->remarks != 'DSI' && $getEmpAtt->in_time != null){

                        $punch = (object)$getEmpAtt;
                        // $otHour = $overtimeRepository->calculateOvertime($punch, $getEmployee, $getShift);
                        $getOtBreak = $overtimeRepository->calculateOvertimeBreak($punch, $getEmployee, $getShift);
                        $otHour = $getOtBreak['ot']??0;
                        $break_minute = $getOtBreak['break_time']??$break_minute;
                        $shift_end = $getOtBreak['shift_end']??$shift_end;
                    }
                    // update attendance table ot_hour   
                    DB::table($this->tableName)
                    ->where('id', $this->tId)
                    ->update([
                        'late_start' => $late_start,
                        'ot_hour' => $otHour,
                        'break_minute' => $break_minute,
                        'shift_start' => $shift_start,
                        'shift_end' => $shift_end,
                        'late_status' => $late,
                        'night_flag' => $nightFlag
                    ]);

                    // bill announce 

                    // if($billEligible != null){
                    //     if($cOut > strtotime(date("H:i", strtotime($billEligible)))){

                    //         $bill = EmployeeHelper::dailyBillCalculation($getEmployee->as_ot, $getEmployee->as_unit_id, $getEmpAtt->in_date, $getEmpAtt->as_id, $nightFlag, $getEmployee->as_designation_id);
                    //     }
                    // }
                    $queuesal = 'salarygenerate';
                    if($this->unitId == 2){
                        $queuesal = 'ceilsalarygenerate';
                    }
                    
                    $yearMonth = $year.'-'.$month; 
                    if($month == date('m')){
                        $totalDay = date('d');
                    }else{
                        $totalDay = Carbon::parse($yearMonth)->daysInMonth;
                    }
                    $queue = (new ProcessUnitWiseSalary($this->tableName, $month, $year, $getEmployee->as_id, $totalDay))
                            ->onQueue($queuesal)
                            ->delay(Carbon::now()->addSeconds(2));
                            dispatch($queue);
                    
                }
            }
        }
    }
}
