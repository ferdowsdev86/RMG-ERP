<?php

namespace App\Repository\Hr;

use App\Models\Employee;
use App\Models\Hr\Leave;
use App\Models\Hr\Shift;
use App\Repository\Hr\EmployeeRepository;
use App\Repository\Hr\ShiftRepository;
use Carbon\Carbon;
use DB;

class AttendanceRepository 
{
	protected $employeeRepository;

	protected $shiftRepository;

	protected $employees;

	protected $associate;

	protected $runningShift;

	protected $date;

	protected $unit;

	public function __construct(EmployeeRepository $employeeRepository, ShiftRepository $shiftRepository)
	{
		$this->shiftRepository 	  = $shiftRepository;
		$this->employeeRepository = $employeeRepository;
		ini_set('zlib.output_compression', 1);
	}

	protected function setDate($date)
	{
		$this->date = isset($date)?$date:date('Y-m-d');
	}


	protected function getEmployees($request)
	{
		$this->employees 	  = $this->shiftRepository->getShiftEmployeeByDate($request, $this->date, ['as_id','associate_id','as_area_id','as_unit_id','as_department_id','as_section_id','as_subsection_id','shift_roaster_status','as_ot','as_shift_id']);
	}
	// return subsection id
	protected function getOperator()
	{
		// washing operator 229,231, 343, 353
        // operator 138 - sewing, 219 - finishing, 214 - button, 306 - Special Operator
        
		return [138,219,214,306,229,231,343,353];
	}

	public function getSummary($request)
	{

		$this->setDate($request['report_date']??null);
		$this->unit   = $request['unit'];

		$this->getEmployees($request);

		$untraced = [];

		if($this->date == date('Y-m-d')){

			$runningShift = $this->shiftRepository->getCurrentShift($this->date);

			$runningShift = collect($this->employees)
				->whereIn('as_shift_id', $runningShift)
				->pluck('as_shift_id', 'as_shift_id')
				->toArray();

			$untraced = collect($this->employees)
				->whereNotIn('as_shift_id', $runningShift)
				->pluck('associate_id')
				->unique()
				->toArray();

			$allShift = collect($this->employees)
					->pluck('as_shift_id')
					->unique()
					->toArray();

			}else{
				$runningShift = collect($this->employees)
					->pluck('as_shift_id')
					->unique()
					->toArray();
				$allShift = $runningShift;
			}
	


		$this->associate = collect($this->employees)->pluck('associate_id', 'as_id')->toArray();

		$present 	= $this->getPresent($this->date, $this->unit); 	// get present by as_id

		//dd($present);
		$present    = collect($present)->map(function($q, $i) {
			return $this->associate[$q];
		})->toArray();

		$absent  	= $this->getAbsent($this->date)->toArray();	// get absent by associate_id
		$holidayOT  = $this->getHoliday($this->date);	// get holiday by associate_id
		$leave  	= $this->getLeave($this->date)->toArray();	// get leave by associate_id
		$otButHoliday = collect($holidayOT['ot'])->diff($present);
		$holiday    = collect($holidayOT['holiday'])->merge($otButHoliday)->toArray();


		// get operator

		$operator = $this->getOperator();

		$att = collect($this->employees)->map(function($q) use ($present, $absent, $leave, $holiday, $untraced){
				// update area
				if($q->as_area_id == 1){
					$q->as_area_id = 'Office';
				}else if($q->as_area_id == 2){
					$q->as_area_id = 'Factory';
				}else if($q->as_area_id == 3){
					$q->as_area_id = 'General Utilities';
				}

				// make present
				if(in_array($q->associate_id, $present)){
					$q->status = 'P';
				}else if(in_array($q->associate_id, $holiday)){
					$q->status = 'H';
				}else if(in_array($q->associate_id, $leave)){
					$q->status = 'L';
				}else if(in_array($q->associate_id, $untraced)){
					$q->status = 'U';
				}else{
					$q->status = 'A';
				}
				return $q;
			});
			

		$presentOp = collect($att)->whereIn('as_subsection_id', $operator)->where('status', 'P')->count();

		$att = collect($att)->sortByDesc('as_ot')->groupBy('as_ot', true);


		$attSummary = collect($att)->map(function($q){
				return (object)[
					't' => collect($q)->count(),
					'p' => collect($q)->where('status', 'P')->count(),
					'a' => collect($q)->where('status', 'A')->count(),
					'h' => collect($q)->where('status', 'H')->count(),
					'l' => collect($q)->where('status', 'L')->count(),
					'u' => collect($q)->where('status', 'U')->count(),
				];
			});

		$attDetails = collect($att)->map(function($ot){
				return collect($ot)->sortBy('as_area_id')->groupBy('as_area_id', true)
					->map(function($area){
						// group by department
						return collect($area)->sortBy('as_department_id')
							->groupBy('as_department_id', true)
							->map(function($department){
								// group by section
								return collect($department)->sortBy('as_section_id')
									->groupBy('as_section_id', true)
									->map(function($section){
										// group by subsection
										return collect($section)->sortBy('as_subsection_id')
											->groupBy('as_subsection_id', true)
											->map(function($subsection){
												// group by status
												return (object)[
													't' => collect($subsection)->count(),
													'p' => collect($subsection)->where('status', 'P')->count(),
													'a' => collect($subsection)->where('status', 'A')->count(),
													'h' => collect($subsection)->where('status', 'H')->count(),
													'l' => collect($subsection)->where('status', 'L')->count(),
													'u' => collect($subsection)->where('status', 'U')->count(),
												];
											});
									});

							});
					});

			});

			$date = $this->date;

		return view('hr.reports.attendance.summary',compact('attSummary','attDetails','runningShift', 'request','date', 'allShift','presentOp'))->render();

	}


	public function getPresent($date, $unit)
	{
		$attTable = collect(attendance_table())
			->filter(function($q, $i) use ($unit){
				return in_array($i, $unit);
			})->unique();

		
		$query = DB::table(collect($attTable)->first())
			->select('as_id')
			->where('in_date', $date)
			->whereIn('as_id', collect($this->associate)->keys());


		// union all atttendance table
		foreach($attTable as $key => $table){
			if(collect($attTable)->first() != $table){
				$q = DB::table($table)
					->select('as_id')
					->where('in_date', $date)
					->whereIn('as_id', collect($this->associate)->keys());
				$query->union($q);
			}
		}

		// fetch and return employees from query
		return $query->pluck('as_id');
	}


	public function getAbsent($date)
	{
		return DB::table('hr_absent')
			->where('date', $date)
			->whereIn('associate_id', $this->associate)
			->pluck('associate_id');
	}


	public function getHoliday($date)
	{

		// get holidays form holiday roaster
		$roaster = $this->getHolidayRoaster($date);

		$holiday = collect($roaster)
			->where('remarks','Holiday')
			->pluck('as_id');

		$ot = collect($roaster)
			->where('remarks','OT')
			->pluck('as_id');

		// check is there any global holiday
		$holidayUnits = $this->getHolidayPlanner($date);
		if(count($holidayUnits) > 0){
			$shiftEmployee = collect($this->employees)
				->where('shift_roaster_status', 0)
				->whereIn('as_unit_id', $holidayUnits)
				->pluck('associate_id', 'as_id');

			$general = collect($roaster)
				->whereIn('as_id', $shiftEmployee )
				->where('remarks','General')
				->pluck('as_id');

			$holiday = collect($holiday)
				->merge($shiftEmployee) // merge global holiday employees
				->diff($general) // remove general employees
				->diff($ot)
				->unique();  
		}

		return [
			'ot' => $ot,
			'holiday' => $holiday
		];
	}

	public function getLeave($date)
	{
		return DB::table('hr_leave')
			->where('leave_from','>=', $date)
			->where('leave_to','<=', $date)
			->whereIn('leave_ass_id', $this->associate)
			->pluck('leave_ass_id');
	}


	public function getHolidayRoaster($date)
	{
		return DB::table('holiday_roaster')
			->select('remarks','as_id')
			->where('date', $date)
			->whereIn('as_id', $this->associate)
			->get()
			->keyBy('as_id');
	}

	public function getHolidayPlanner($date)
	{
		return DB::table('hr_yearly_holiday_planner')
			->where('hr_yhp_dates_of_holidays', $date)
			->where('hr_yhp_open_status', 0)
			->pluck('hr_yhp_unit');
	}

}