<?php

namespace App\Repository\Hr;

use App\Contracts\Hr\SalaryInterface;
use App\Models\Employee;
use App\Models\Hr\AttendanceBonusConfig;
use App\Models\Hr\Benefits;
use App\Models\Hr\HrMonthlySalary;
use App\Models\Hr\SalaryAddDeduct;
use App\Models\Hr\SalaryAdjustMaster;
use App\Repository\Hr\AttendanceProcessRepository;
use DB;
use Illuminate\Support\Collection;

class OvertimeRepository
{

	protected $shiftRepository;

	protected $attendanceRepository;


	public function __construct(ShiftRepository $shiftRepository, AttendanceRepository $attendanceRepository)
	{
		$this->shiftRepository = $shiftRepository;
		$this->attendanceRepository = $attendanceRepository;
	}

	/**
     * calculate overtime based on rules
     *
     * @param  Object  $punch 
     * @param  string  $associateId
     * @return collection
     */

	public function calculate($punch, $associateId)
	{
		$date      = $punch->in_date;
		$dateOut   = $punch->in_date;
		$shift 	   = $this->shiftRepository->getEmployeeShiftByDate($associateId, $date);
		$shiftTime = $shift->time;

		$shiftIntime = date('Y-m-d H:i:s', $date.' '.$shift->time->hr_shift_start_time);

		if($shift->time->hr_shift_night_flag == 1){
			$dateOut = Carbon::parse($date)->addDay()->toDateString();
		}
		$shiftOuttime = date('Y-m-d H:i:s', $dateOut.' '.$shift->time->hr_shift_out_time);

		$otCheck = $this->attendanceRepository->getTodayEmployeeStatus($associateId, $date);


		if($shiftOuttime < $punch->out_time && $otCheck != 'OT'){
			return 0;
		}

		// now get all breaks



		// if punch time is less than
	}

	/*daliyOTCalculation($intimePunch, $outtimePunch, $shiftIntime, $shiftOuttime, $shiftBreak, $shiftNight, $eAsId, $eSRStatus, $eUnit)
	{
		$overtimes = 0;
		$outTimeEx = explode(' ', $outtimePunch);
		if(isset($outTimeEx[1]) && $outTimeEx[1] != '00:00:00'){
			$shiftIntime = date('Y-m-d', strtotime($intimePunch)).' '.$shiftIntime;
			if($shiftNight == 0){
				$shiftOuttime = date('Y-m-d', strtotime($shiftIntime)).' '.$shiftOuttime;
			}else{
				$shiftOuttime = date('Y-m-d', strtotime($outtimePunch)).' '.$shiftOuttime;
			}

		    $cOut = strtotime(date("H:i", strtotime($outtimePunch)));
		    // CALCULATE OVER TIME
		    if(!empty($cOut))
		    {  
			    $today = Carbon::parse($intimePunch)->format('Y-m-d');
			    $year = Carbon::parse($intimePunch)->format('Y');
			    $month = Carbon::parse($intimePunch)->format('m');
			    $dayname = Carbon::parse($intimePunch)->format('l');
			    $employee = Employee::where('associate_id', $eAsId)->first();

			    // ramadan break
			    if(strtotime($today) < strtotime('2021-04-13') || strtotime($today) > strtotime('2021-05-13')){
    			    if(date('H:i:s', strtotime($shiftIntime)) < date('H:i:s', strtotime('14:00:00'))  && $dayname == 'Friday' && in_array($eUnit, [1,4,5])){
    			    	$shiftBreak = 90;
    			    	/*224 = security, 350/428 = cook
    			    	if($employee->as_designation_id == 224 || $employee->as_designation_id == 350 || $employee->as_designation_id == 428){
    			    		$shiftBreak = 30;
    			    	}
    			    }
			    }else{
			        if(date('H:i:s', strtotime($shiftIntime)) < date('H:i:s', strtotime('14:00:00'))  && $dayname == 'Friday'){
    			    	$shiftBreak = 60;
    			    	/*224 = security
    			    	if($employee->as_designation_id == 224 && in_array($eUnit, [1,4,5])){
    			    		$shiftBreak = 30;
    			    	}
    			    }
			    }

			    $checkBillHour = (strtotime($outtimePunch) - strtotime($shiftIntime))/3600;
			    $breakCount = 0;
			    if($checkBillHour > 7){
			    	$breakCount = 1;
			    }

			    $shiftBreak = ($shiftBreak * $breakCount);
			    $extraBreakMin = 0;
		    	if(!in_array($eUnit, [1,4,5,8])){
		    		$shiftAddBreak = Carbon::parse($shiftOuttime)->addMinutes($shiftBreak);
		    		$shiftAddSixH = Carbon::parse($shiftAddBreak)->addHours(8);
		    		$shiftAddSevenH = Carbon::parse($shiftAddBreak)->addHours(9);
		    		 
			        if((strtotime($outtimePunch) > strtotime(date('Y-m-d H:i', strtotime($shiftAddSixH))))){
			    		$extraBreakMin = $shiftBreak;
			    		if(strtotime($outtimePunch) < strtotime(date('Y-m-d H:i', strtotime($shiftAddSevenH)))){
			                $extraBreakMin = (strtotime($outtimePunch) - strtotime(date('Y-m-d H:i', strtotime($shiftAddSixH))))/60;
			            }
			    	}
			    }

			    $shiftBreak = $shiftBreak + $extraBreakMin;

			    if((strtotime($today) > strtotime('2021-04-13') && strtotime($today) < strtotime('2021-05-13')) && $employee->as_subsection_id != 108 && ($shiftNight == 0 || strtotime($shiftIntime) < strtotime(date('Y-m-d H:i', strtotime($today.' 17:30:00'))))){
			    	$extraMin = 0;
			    	$breakStartTime = strtotime(date('Y-m-d H:i', strtotime($today.' 18:00:00')));
			    	$breakEndTime = strtotime(date('Y-m-d H:i', strtotime($today.' 19:00:00')));
			    	if(in_array($eUnit, [1,4,5])){
			    		if(strtotime($today) > strtotime('2021-04-20')){
			    			$breakStartTime = strtotime(date('Y-m-d H:i', strtotime($today.' 18:15:00')));
			    			$breakEndTime = strtotime(date('Y-m-d H:i', strtotime($today.' 19:15:00')));
			    		}
			    	}

			    	if((strtotime($outtimePunch) > $breakStartTime && !in_array($eUnit, [8]))){
			    		$extraMin = 60;
			    		if(strtotime($outtimePunch) < $breakEndTime){
			                $extraMin = (strtotime($outtimePunch) - $breakStartTime)/60;
			            }
			    	}
			    	

			    	$shiftBreak = $shiftBreak + (int)$extraMin;
			    }
			    
			    $otCheck = HolidayRoaster::getHolidayYearMonthAsIdDateWiseRemark($year, $month, $eAsId, $today, 'OT');
			    
			    if($otCheck == null && $eSRStatus == 0){
			      $otCheck = YearlyHolyDay::getCheckUnitDayWiseHolidayStatus($eUnit, $today, 2);
			    }
			    // return $otCheck;

			    $shiftIntime = strtotime($shiftIntime);
			    $shiftOuttime = strtotime($shiftOuttime);
			    $intimePunch = strtotime($intimePunch);
			    $outtimePunch = strtotime($outtimePunch);
			    if($shiftIntime < $intimePunch){
			    	$shiftIntime = $intimePunch;
			    }
			    if($otCheck != null){
			    	$date1 = $shiftIntime;
			    }else{
			    	$date1 = $shiftOuttime;
			    }
				$date2 = $outtimePunch;
				$diff = ($date2 - ($date1 + ($shiftBreak*60)))/3600;
				if($diff < 0){
					$diff = 0;
				}
				// $diff = round($diff, 2);
				$diffExplode = explode('.', $diff);
				// return $diff;
				$minutes = (isset($diffExplode[1]) ? $diffExplode[1] : 0);
				$minutes = floatval('0.'.$minutes);
				// return $minutes;
				if($minutes > 0.16667 && $minutes <= 0.75) $minutes = $minutes;
			    else if($minutes >= 0.75) $minutes = 1;
			    else $minutes = 0;
			    
			    if($minutes > 0 && $minutes != 1){
			    	$min = (int)round($minutes*60);
			    	$minOT = min_to_ot();
			    	$minutes = $minOT[$min]??0;
			    }

			    $overtimes = $diffExplode[0]+$minutes;
			    $overtimes = number_format((float)$overtimes, 3, '.', '');
		    }
		    return $overtimes;
		}
		
	}
*/
}