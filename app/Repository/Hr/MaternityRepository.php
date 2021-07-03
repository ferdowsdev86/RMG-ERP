<?php

namespace App\Repository\Hr;


use App\Jobs\ProcessUnitWiseSalary;
use App\Models\Employee;
use App\Models\Hr\EarnedLeave;
use App\Models\Hr\Leave;
use App\Models\Hr\Absent;
use App\Models\District;
use App\Models\Hr\MaternityLeave;
use App\Models\Hr\MaternityMedical;
use App\Models\Hr\MaternityMedicalRecord;
use App\Models\Hr\MaternityNominee;
use App\Models\Hr\MaternityPayment;
use App\Models\Hr\SalaryAdjustMaster;
use App\Models\Hr\SalaryAdjustDetails;
use App\Helpers\EmployeeHelper;
use Carbon\Carbon;
use DB,Response,DataTables,Validator, Cache;


class MaternityRepository 
{

	public function set()
	{
		$data = MaternityLeave::where('status','Approved')->get();

		foreach($data as $k => $leave){
			$leaveMonth = date('m',strtotime($leave->leave_from)); 
			$leaveYear = date('Y',strtotime($leave->leave_from));
			//$salary_history = $this->getLast3MonthSalaryByLeave($leave);
			$employee = get_employee_by_id($leave->associate_id);

			$salary = DB::table('hr_monthly_salary')
				->where('as_id', $leave->associate_id)
				->where('month', $leaveMonth)
				->where('year', $leaveYear)
				->first();


			if($salary){

				$benefits = (object) [
					'ben_current_salary' => $salary->gross,
					'ben_basic' => $salary->basic,
					'ben_house_rent' => $salary->house,
					'medical' => $salary->medical,
					'transport' => $salary->transport,
					'food' => $salary->food
				];
			}else{
				$benefits = $this->getCurrentSalaryStructure($employee);
			}





			$payment = MaternityPayment::where('hr_maternity_leave_id', $leave->id)->first();
			//$payment->salary_history = json_encode($salary_history);
			$payment->salary = json_encode($benefits);
			$payment->save();
		}
	}



	public function processMaternityPayment($leave, $employee, $request = null)
	{
		$salary_history = null;
		$benefits = $this->getCurrentSalaryStructure($employee);
		$payment = new MaternityPayment();
		$payment->hr_maternity_leave_id = $leave->id;
		$payment->wages_day = 112;
		$payment->benefits_day = 0;

		$payment->salary = json_encode($benefits);
		
		// per day gross
		$payment->per_day_wages = round(($employee->ben_current_salary/30),2);

		// calculation for first baby
		if(($leave->no_of_son + $leave->no_of_daughter) >= 2){
			$payment->maternity_for_3 = 1;
			// per day benefits
			$payment->per_day_benefits = round(($employee->ben_current_salary - $employee->ben_basic)/30,2);
			$payment->earned_leave = $request->earned_leave;
			$payment->sick_leave = $request->sick_leave;

			$total_leave = $request->earned_leave + $request->sick_leave;
			$payment->wages_day = $total_leave;
			$leave_payment = $payment->per_day_wages*$total_leave;

			$payment->benefits_day = 112 - $total_leave;
			$first_pay_day = 56 - $total_leave;
			$first_ben_payment = $payment->per_day_benefits*$first_pay_day;

			$payment->first_payment = ceil($leave_payment + $first_ben_payment);
			$payment->second_payment = ceil($payment->per_day_benefits * 56);

			// need to update earn leave
		}else{
			$salary_history = $this->getLast3MonthSalaryByLeave($leave);
			$payment->salary_history = json_encode($salary_history);

			$totalSalary = $salary_history->total;
			$totalPresent = $totalSalary->present == 0 ? 1: $totalSalary->present; // infinity error

			// update per day wages
			$payment->per_day_wages  = round($totalSalary->total_amount / $totalPresent,2);

			$payment->first_payment = ceil($payment->per_day_wages * 56);
			$payment->second_payment = $payment->first_payment;
		}
		
		$payment->save();

		return view('hr.operation.maternity.payment_slip', compact('leave','employee','payment','salary_history','benefits'))->render();

	}


	public function getCurrentSalaryStructure($employee)
	{
		return (object) [
			'ben_current_salary' => $employee->ben_current_salary,
			'ben_basic' => $employee->ben_basic,
			'ben_house_rent' => $employee->ben_house_rent,
			'medical' => $employee->medical,
			'transport' => $employee->transport,
			'food' => $employee->food
		];
	}


	public function getLast3MonthSalaryByLeave($leave)
	{

		$salary = [];
		$lastmonth = (clone $leave->leave_from)->subMonth()->format('Y-m');

		// get last 3 months salary
		for ($i= 1; $i <= 3 ; $i++) { 
			$salary[$lastmonth] = $this->getSalaryBonusOfEmployee($leave->associate_id, $lastmonth);
			$lastmonth =  Carbon::parse($lastmonth)->subMonths()->format('Y-m');
		}

		$total = (object)[];
		$total->present = collect($salary)->sum('present');
		$total->absent = collect($salary)->sum('absent');
		$total->leave = collect($salary)->sum('leave');
		$total->salary_payable = collect($salary)->sum('salary_payable');
		$total->attendance_bonus = collect($salary)->sum('attendance_bonus');
		$total->ot_payment = collect($salary)->sum('ot_payment');
		$total->others = collect($salary)->sum('others');
		$total->eid_bonus = collect($salary)->sum('eid_bonus');
		$total->total_amount = collect($salary)->sum('total_payable');


		return (object)[
			'salary' => $salary,
			'total' => $total
		];
	}

	public function getSalaryBonusOfEmployee($associateId, $yearMonth)
	{
		$monthYear = $monthyear = explode('-', $yearMonth);
		$salary  = DB::table('hr_monthly_salary')
			->select('as_id','month','year','present','absent','leave','ot_hour','ot_rate','attendance_bonus','salary_payable','total_payable')
			->where([
				'as_id' => $associateId,
				'year' => $monthYear[0],
				'month' => $monthYear[1]
			])
			->first();

		if($salary){
			$salary->ot_payment = round(($salary->ot_hour*$salary->ot_rate),2);
			$salary->others = $salary->total_payable - ($salary->salary_payable + $salary->ot_payment + $salary->attendance_bonus);
			$salary->others = $salary->others > 2?$salary->others:0;
			// get eid bonus
			$salary->eid_bonus = $this->getEidBonus($associateId, $yearMonth);	
		}

		return $salary;
	}


	public function getEidBonus($associateId, $yearMonth)
	{
		$yearMonth = Carbon::parse($yearMonth.'-01');
		$firstDate = $yearMonth->startOfMonth()->format('Y-m-d');
		$lastDate = $yearMonth->endOfMonth()->format('Y-m-d');;

		return DB::table('hr_bonus_sheet')
			->where('associate_id')
			->where('created_at', '>=' ,$firstDate)
			->where('created_at', '<=' ,$lastDate)
			->first()->bonus_amount??0;
	}
}