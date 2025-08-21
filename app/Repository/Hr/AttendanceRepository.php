<?php

namespace App\Repository\Hr;

use App\Exports\Hr\AttendanceSummaryExport;
use App\Models\Employee;
use App\Models\Hr\Absent;
use App\Models\Hr\HolidayRoaster;
use App\Models\Hr\Leave;
use App\Models\Hr\Shift;
use App\Repository\Hr\EmployeeRepository;
use Rap2hpoutre\FastExcel\FastExcel;
use App\Repository\Hr\ShiftRepository;
use Maatwebsite\Excel\Facades\Excel;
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
		$this->employees 	  = $this->shiftRepository->getShiftEmployeeByDate($request, $this->date);

		if(isset($request['shift'])){
			$filterShift = $request['shift'];
			$this->employees = collect($this->employees)->filter(function($q) use($filterShift){
				return in_array($q->as_shift_id, $filterShift);
			});
		}
	}
	/*  List of Operators
		181	- LIFT OPERATOR
		187	- DATA ENTRY OPERATOR
		191	- BOIL & GEN. OPERATOR
		196	- LAB OPERATOR
		--------------------------
	    138	- SEWING - OPERATOR
		306	- SEWING - SPECIAL OPERATOR
		373 - SEWING - POCKET SETTER
		472 - PILOT - PILOT Operator
		356	- SAMPLE.. - SAMPLE OPERATOR
		214	- FINISHING - BUTTON OPERATOR
		216	- FINISHING - REPAIRING OPERATOR
		219	- FINISHING - FINISHING OPERATOR
		353	- FINISHING - FINISHING OPERATOR
		378 - FINISHING - LABEL JOIN OPERATOR
		484 - EMBROIDERY - OPERATOR

		229	- WET PROCESS - WASHING OPERATOR
		231	- DRY PROCESS. - DRYER OPERATOR
		343	- DRY PROCESS - DRY PROCESS OPERATOR
		349	- WASHING - WASHING OPERATOR
		351	- DRY PROCESS. - DRY PROCESS OPERATOR
	*/
	protected function getOperator()
	{
		// return [138,214,216,219,229,231,306,343,349,351,353,356,378,373,472,484];
		return [138,214,216,219,306,353,356,378,373,472,484];
	}

	protected function getDesOperator()
	{
		return [398, 298, 414, 374];
	}


	public function getCurrentShiftForSelect($request = [])
	{
		$this->setDate($request['date']??null);
		$input = [
			'unit' => [],
			'location' => []
		];

		$this->getEmployees($input);

		$untraced = [];

		return collect($this->employees)
				->pluck('as_shift_id')
				->unique()
				->sort()
				->toArray();
	}



	public function getSummary($request)
	{

		$this->setDate($request['report_date']??null);
		$this->unit   = $request['unit'];

		$date = $this->date;
		$this->getEmployees($request);
		$untraced = [];

		$allShift = collect($this->employees)
				->pluck('as_shift_id')
				->unique()
				->toArray();

		if($this->date == date('Y-m-d')){

			$runningShift = $this->shiftRepository->getCurrentShift($this->date);

			$runningShift = collect($allShift)
				->intersect($runningShift)
				->toArray();

			$untraced = collect($allShift)
				->diff($runningShift)
				->unique()
				->toArray();

		}else{
			 $runningShift = $allShift;
		}		

		$att = $this->getEmployeeAttendanceStatus($untraced);
		// get operator

		$operator = $this->getOperator();
		$degOper = $this->getDesOperator();
		$presentOp = collect($att)->whereIn('as_subsection_id', $operator)->where('status', 'P')->count();
		$getSubSection = subSection_by_id();
		$getSection = section_by_id();
		/*$oprWiseCount = collect($att)->whereIn('as_subsection_id', $operator)->where('status', 'P')->groupBy('as_subsection_id', true)->map(function($q, $k)use($getSubSection, $getSection){
			$subSection = $getSubSection[$k]??'';
			if($subSection != ''){
				$subSectionName = $subSection['hr_subsec_name'];
				$sectionId = $subSection['hr_subsec_section_id'];
				$secName = $getSection[$sectionId]['hr_section_name']??'';
				return [
					'label' => $secName.'-'.$subSectionName,
					'count' => $q->count()
				];
			}
			
		});*/
		$filteredAttendance = collect($att)
		    ->whereIn('as_subsection_id', $operator)
		    ->where('status', 'P')
		    ->groupBy('as_subsection_id', true);
		$oprWiseCount = collect($operator)->map(function ($subSectionId) use ($filteredAttendance, $getSubSection, $getSection) {
		    $subSection = $getSubSection[$subSectionId] ?? null;

		    if (!$subSection) {
		        return null;
		    }

		    $sectionId = $subSection['hr_subsec_section_id'] ?? null;
		    $sectionName = $getSection[$sectionId]['hr_section_name'] ?? '';
		    $subSectionName = $subSection['hr_subsec_name'] ?? '';
		    $label = "{$sectionName}-{$subSectionName}";

		    $count = isset($filteredAttendance[$subSectionId]) ? count($filteredAttendance[$subSectionId]) : 0;

		    return [
		        'label' => $label,
		        'count' => $count,
		    ];
		})
		->filter()
		->groupBy('label')
		->map(function ($group) {
		    return [
		        'label' => $group->first()['label'],
		        'count' => $group->sum('count'),
		    ];
		});
		
		// $presentOp = collect($att)->whereIn('as_designation_id', $degOper)->where('status', 'P')->count();
		$empOp = collect($this->employees)->whereIn('as_designation_id', $degOper)->count();
		
		if(isset($request['report_format'])){
			$getAbsentList = [];
			// if status exist filter
			if(isset($request['status'])){
				$filterStatus = $request['status'];
				$attIds = collect($att)->pluck('associate_id')->unique()->values();
				$benefit = DB::table('hr_benefits')
					->select('bank_no', 'ben_as_id')
					->whereNotNull('bank_no')
					->whereIn('ben_as_id', $attIds)
					->pluck('bank_no', 'ben_as_id');
				$att = collect($att)->filter(function($q) use ($filterStatus, $benefit){
					$q->account_no = $benefit[$q->associate_id]??null;
					return $q->status == $filterStatus;
				});
				if($request['status'] == 'A'){
					$getAbsentIds = collect($att)->pluck('associate_id')->unique();
					$lastSixMonth = date('Y-m-d', strtotime('-6 months', strtotime($request['report_date'])));
					$getAbsentList = DB::table('hr_absent')
						->select('associate_id', 'date')
						->whereIn('associate_id', $getAbsentIds)
						->whereBetween('date', [$lastSixMonth, $request['report_date']])
						->get()
						->groupBy('associate_id', true);
					$request['date_range'] = $lastSixMonth.' TO '.$request['report_date'];
					$request['totalDays'] = ((strtotime($request['report_date']) - strtotime($lastSixMonth)) / (60 * 60 * 24))+1;
				}
				
			}
			$att = collect($att)->sortBy('as_floor_id');
			if(isset($request['export'])){
				$data['att'] = $att;
				$data['request'] = $request;
				$data['getAbsentList'] = $getAbsentList;
				return  Excel::download(new AttendanceSummaryExport($data, 'employee'), 'attendance-summary-employee-'.$date.'.xlsx');
			}

			return view('hr.reports.attendance.employee_view',compact('att','date','request', 'getAbsentList'))->render();
		}

		$att = collect($att)->sortByDesc('as_ot')->groupBy('as_ot', true);

		$attSummary = $this->makeAttSummary($att);
		// dd($att);
		$shiftWiseAttSumm = collect($att)
			->map(function($a, $ak){
				return $a->groupBy('shift_type', true)
		        ->map(function ($q, $qk) use($ak){
		            return (object)[
						't' => collect($q)->count(),
						'p' => collect($q)->where('status', 'P')->count(),
						'a' => collect($q)->where('status', 'A')->count(),
						'h' => collect($q)->where('status', 'H')->count(),
						'l' => collect($q)->where('status', 'L')->count(),
						'u' => collect($q)->where('status', 'U')->count(),
					];
		        });
			});
		$attDetails = $this->makeGroupedAttendanceBySubsection($att);

		if(isset($request['export'])){
			$data['attDetails'] = $attDetails;
			return  Excel::download(new AttendanceSummaryExport($data, 'summary'), 'attendance-summary-'.$date.'.xlsx');
		}


		return view('hr.reports.attendance.summary',compact('attSummary','attDetails','runningShift', 'request','date', 'allShift','presentOp', 'empOp', 'oprWiseCount', 'shiftWiseAttSumm'))->render();
		
		return $response;

	}

	public function getCustomizeSummary($request)
	{

		$this->setDate($request['report_date']??null);
		$this->unit   = $request['unit'];

		$date = $this->date;
		$this->getEmployees($request);

		$untraced = [];
		// dd(count($this->employees));
		$allShift = collect($this->employees)
				->pluck('as_shift_id')
				->unique()
				->toArray();

		if($this->date == date('Y-m-d')){

			$runningShift = $this->shiftRepository->getCurrentShift($this->date);

			$runningShift = collect($allShift)
				->intersect($runningShift)
				->toArray();

			$untraced = collect($allShift)
				->diff($runningShift)
				->unique()
				->toArray();

		}else{
			$runningShift = $allShift;
		}		

		$att = $this->getEmployeeCustomizeAttendanceStatus($untraced);
		// get operator
		$operator = $this->getOperator();
		$degOper = $this->getDesOperator();
		$presentOp = collect($att)->whereIn('as_subsection_id', $operator)->where('status', 'P')->count();
		// $presentOp = collect($att)->whereIn('as_designation_id', $degOper)->where('status', 'P')->count();
		$getSubSection = subSection_by_id();
		$getSection = section_by_id();
		/*$oprWiseCount = collect($att)->whereIn('as_subsection_id', $operator)->where('status', 'P')->groupBy('as_subsection_id', true)->map(function($q, $k)use($getSubSection, $getSection){
			$subSection = $getSubSection[$k]??'';
			if($subSection != ''){
				$subSectionName = $subSection['hr_subsec_name'];
				$sectionId = $subSection['hr_subsec_section_id'];
				$secName = $getSection[$sectionId]['hr_section_name']??'';
				return [
					'label' => $secName.'-'.$subSectionName,
					'count' => $q->count()
				];
			}
		});*/
		/*$oprWiseCount = collect($operator)->map(function($q)use($oprWiseAtt,$getSubSection, $getSection){
			$subSection = $getSubSection[$q]??'';
			if($subSection != ''){
				$subSectionName = $subSection['hr_subsec_name'];
				$sectionId = $subSection['hr_subsec_section_id'];
				$secName = $getSection[$sectionId]['hr_section_name']??'';
				return [
					'label' => $secName.'-'.$subSectionName,
					'count' => isset($oprWiseAtt[$q])?(collect($oprWiseAtt[$q])->count()??0):0
				];
			}
		})->groupBy('label')->map(function($f){
			return [
				'label' => $f->first()['label'],
				'count' => collect($f)->sum('count')??0
			];
		});*/
		$filteredAttendance = collect($att)
		    ->whereIn('as_subsection_id', $operator)
		    ->where('status', 'P')
		    ->groupBy('as_subsection_id', true);
		$oprWiseCount = collect($operator)->map(function ($subSectionId) use ($filteredAttendance, $getSubSection, $getSection) {
		    $subSection = $getSubSection[$subSectionId] ?? null;

		    if (!$subSection) {
		        return null;
		    }

		    $sectionId = $subSection['hr_subsec_section_id'] ?? null;
		    $sectionName = $getSection[$sectionId]['hr_section_name'] ?? '';
		    $subSectionName = $subSection['hr_subsec_name'] ?? '';
		    $label = "{$sectionName}-{$subSectionName}";

		    $count = isset($filteredAttendance[$subSectionId]) ? count($filteredAttendance[$subSectionId]) : 0;

		    return [
		        'label' => $label,
		        'count' => $count,
		    ];
		})
		->filter()
		->groupBy('label')
		->map(function ($group) {
		    return [
		        'label' => $group->first()['label'],
		        'count' => $group->sum('count'),
		    ];
		});
		// $empOp = collect($this->employees)->whereIn('as_designation_id', $degOper)->count();
		$empOp = collect($att)->whereIn('as_subsection_id', $operator)->whereNotIn('as_unit_id', [8])->where('status', 'P')->count();;
		// dd($empOp, $oprWiseCount, $presentOp);
		if(isset($request['report_format'])){

			// if status exist filter
			if(isset($request['status'])){
				$filterStatus = $request['status'];
				$att = collect($att)->filter(function($q) use ($filterStatus){
					return $q->status == $filterStatus;
				});
			}

			if(isset($request['export'])){
				$data['att'] = $att;
				return  Excel::download(new AttendanceSummaryExport($data, 'employee'), 'attendance-summary-employee-'.$date.'.xlsx');
			}
			return view('hr.reports.attendance.employee_view',compact('att','date','request'))->render();
		}
		// dd(collect($att)->whereIn('as_subsection_id', $operator)->where('status', 'P')->groupBy('as_unit_id'));
		// 126 = sewing, 127 = finishing, 99 = admin/HRD&M
		$secGroupKey = [126, 127, 99];
		$sectionWise = collect($att)->where('as_ot', 1)->whereIn('as_section_id', $secGroupKey);

		$attCusSubDetails = $this->makeGroupedAttendanceByCustomSubsection($sectionWise);
		
		$att = collect($att)->sortByDesc('as_ot')->groupBy('as_ot', true);

		$attSummary = $this->makeAttSummary($att);
		// dd($attSummary);
		$attDetails = $this->makeGroupedAttendanceBySection($att);
		
		if(isset($request['export'])){
			$data['attDetails'] = $attDetails;
			return  Excel::download(new AttendanceSummaryExport($data, 'summary'), 'attendance-summary-'.$date.'.xlsx');
		}


		return view('hr.reports.attendance.customize-summary',compact('attSummary','attDetails','runningShift', 'request','date', 'allShift','presentOp', 'attCusSubDetails', 'secGroupKey', 'empOp', 'oprWiseCount'))->render();
		
		return $response;

	}

	public function getAbsentismSummer($request)
	{
		// hr/reports/get_att_summary_report?report_date=2021-09-21&shift%5B%5D=Day&shift%5B%5D=Day%20Early%2007%3A30&shift%5B%5D=Day%20Head%20Office&shift%5B%5D=GENEARL(CLEANER)&shift%5B%5D=GENEARL(CLESNER)&shift%5B%5D=General&shift%5B%5D=MBM%20Morning%20Shift%20(COOK)6&shift%5B%5D=MORNING%20SHIFT%20(COOK)6&shift%5B%5D=Mid%20Day&shift%5B%5D=Night&shift%5B%5D=SECURITY%20DAY%20Shift%20-2&shift%5B%5D=Security%20Night%20shift&unit%5B%5D=2&location%5B%5D=7&area=&department=&section=&subSection=&floor_id=&line_id=&designation=&_token=Y2R45f3uy0nguMdhvrhWar28crdPKdYKaOK8TNgv&absentism=1
		$monthYear = '2021-03-';
		$totalDay  = date('t', strtotime($monthYear.'01'));
		$excel = [];
		$designation = designation_by_id();
		$department = department_by_id();
		$floors = floor_by_id();
		$section = section_by_id();
		for ($i=21; $i <= $totalDay; $i++) { 
			$d = $monthYear.$i;
			$this->setDate($d??null);
			$this->unit   = $request['unit'];

			$date = $this->date;
			$this->getEmployees($request);

			$untraced = [];

			$allShift = collect($this->employees)
					->pluck('as_shift_id')
					->unique()
					->toArray();

			if($this->date == date('Y-m-d')){

				$runningShift = $this->shiftRepository->getCurrentShift($this->date);

				$runningShift = collect($allShift)
					->intersect($runningShift)
					->toArray();

				$untraced = collect($allShift)
					->diff($runningShift)
					->unique()
					->toArray();

			}else{
				 $runningShift = $allShift;
			}		

			$att = $this->getEmployeeAttendanceStatus($untraced);

			// get operator

			$operator = $this->getOperator();

			$presentOp = collect($att)->whereIn('as_subsection_id', $operator)->where('status', 'P')->count();

			if(isset($request['report_format'])){

				// if status exist filter
				if(isset($request['status'])){
					$filterStatus = $request['status'];
					$att = collect($att)->filter(function($q) use ($filterStatus){
						return $q->status == $filterStatus;
					});
				}

				if(isset($request['export'])){
					$data['att'] = $att;
					return  Excel::download(new AttendanceSummaryExport($data, 'employee'), 'attendance-summary-employee-'.$date.'.xlsx');
				}
				return view('hr.reports.attendance.employee_view',compact('att','date','request'))->render();
			}


			$att = collect($att);

			// dd($att[1]);

			//$attSummary = $this->makeAttSummary($att);
			$attchunk = collect($att)->chunk(200);
			// dd($attchunk[0]);
			
			foreach($attchunk as $a){
				foreach($a as $e){
					$excel[] = [
						'Date' => $date,
						'Associate Id' => $e->associate_id,
						'Oracle Id' => $e->as_oracle_code,
						'OT Status' => $e->as_ot==1?'OT':'Non-OT',
						'Day Status' => $e->status,
						'Designation Name' => $designation[$e->as_designation_id]['hr_designation_name']??'',
						'Department Name' => $department[$e->as_department_id]['hr_department_name']??'',
						'Section Name' => $section[$e->as_section_id]['hr_section_name']??''
					];
				}
			}
			
			// $attDetails = $this->makeGroupedAttendanceByDate($att);
			// dd($attDetails[0]);
			

			

			//dd($attDetails, $floors);

			// $ot = isset($attDetails[1])?$attDetails[1]:null;
			// $nonot = isset($attDetails[0])?$attDetails[0]:null;
			// $excel[] = [
			// 	'Date' => $date,
			// 	'OT Employee' => $ot != null?$ot->t:0,
			// 	'OT Absent' => $ot != null?$ot->a:0,
			// 	'OT Percent' => $ot != null?$ot->a_per:0,
			// 	'NonOT Employee' => $nonot != null?$nonot->t:0,
			// 	'NonOT Absent' => $nonot != null?$nonot->a:0,
			// 	'NonOT Percent' => $nonot != null?$nonot->a_per:0,
			// 	'Total Employee' => collect($attDetails)->sum('t'),
			// 	'Total Absent' => collect($attDetails)->sum('a'),
			// 	'Total Percent' => round(collect($attDetails)->sum('a')/collect($attDetails)->sum('t')*100, 2)
			// ];
				
			
		}
		

		return (new FastExcel(collect($excel)))->download('attendance_report('.$monthYear.').xlsx');
	}
	public function getFloorWiseSummary($request)
	{
		$this->setDate($request['report_date']??null);
		$this->unit   = $request['unit'];

		$date = $this->date;
		$this->getEmployees($request);

		$untraced = [];

		$allShift = collect($this->employees)
				->pluck('as_shift_id')
				->unique()
				->toArray();

		if($this->date == date('Y-m-d')){

			$runningShift = $this->shiftRepository->getCurrentShift($this->date);

			$runningShift = collect($allShift)
				->intersect($runningShift)
				->toArray();

			$untraced = collect($allShift)
				->diff($runningShift)
				->unique()
				->toArray();

		}else{
			 $runningShift = $allShift;
		}		

		$att = $this->getEmployeeAttendanceStatus($untraced);

		// get operator

		$operator = $this->getOperator();

		$presentOp = collect($att)->whereIn('as_subsection_id', $operator)->where('status', 'P')->count();

		if(isset($request['report_format'])){

			// if status exist filter
			if(isset($request['status'])){
				$filterStatus = $request['status'];
				$att = collect($att)->filter(function($q) use ($filterStatus){
					return $q->status == $filterStatus;
				});
			}

			if(isset($request['export'])){
				$data['att'] = $att;
				return  Excel::download(new AttendanceSummaryExport($data, 'employee'), 'attendance-summary-employee-'.$date.'.xlsx');
			}
			return view('hr.reports.attendance.employee_view',compact('att','date','request'))->render();
		}


		$att = collect($att)->sortByDesc('as_floor_id')->groupBy('as_floor_id', true);



		//$attSummary = $this->makeAttSummary($att);

		$attDetails = $this->makeGroupedAttendanceByFloor($att);

		
		$excel = [];

		$department = department_by_id();
		$floors = floor_by_id();

		//dd($attDetails, $floors);

		foreach($attDetails as $key => $floor){
			foreach($floor as $key2 => $dept){
				$ot = isset($dept[1])?$dept[1]:null;
				$nonot = isset($dept[0])?$dept[0]:null;
				$excel[] = [
					'Department' => $department[$key2]['hr_department_name'],
					'Date' => $date,
					'Floor' => isset($floors[$key])?$floors[$key]['hr_floor_name']:'N/A',
					'OT Employee' => $ot != null?$ot->t:0,
					'OT Absent' => $ot != null?$ot->a:0,
					'OT Percent' => $ot != null?$ot->per:0,
					'NonOT Employee' => $nonot != null?$nonot->t:0,
					'NonOT Absent' => $nonot != null?$nonot->a:0,
					'NonOT Percent' => $nonot != null?$nonot->per:0,
					'Total Employee' => collect($dept)->sum('t'),
					'Total Absent' => collect($dept)->sum('a'),
					'Total Percent' => round(collect($dept)->sum('a')/collect($dept)->sum('t')*100, 2)
				];
			}
			
		}
		

		return (new FastExcel(collect($excel)))->download('attendance_summary'.$date.'.xlsx');
	}


	protected function makeGroupedAttendanceByFloor($att)
	{
		return collect($att)->map(function($floor){
			  return collect($floor)->groupBy('as_department_id', true)->map(function($ot){

					return collect($ot)->sortBy('as_ot')
						->groupBy('as_ot', true)
						->map(function($department){
							// group by status present, absent, leave, holiday
							return (object)[
								't' => collect($department)->count(),
								'p' => collect($department)->where('status', 'P')->count(),
								'a' => collect($department)->where('status', 'A')->count(),
								'h' => collect($department)->where('status', 'H')->count(),
								'l' => collect($department)->where('status', 'L')->count(),
								'u' => collect($department)->where('status', 'U')->count(),
								'per' => round(collect($department)->where('status', 'A')->count()/collect($department)->count()*100, 2)
							];

						});
				});

			});
	}

	protected function makeGroupedAttendanceByDate($att)
	{
		
			return collect($att)
				->groupBy('as_ot', true)
				->map(function($q){
					// group by status present, absent, leave, holiday
					return (object)[
						't' => collect($q)->count(),
						'p' => collect($q)->where('status', 'P')->count(),
						'a' => collect($q)->where('status', 'A')->count(),
						'h' => collect($q)->where('status', 'H')->count(),
						'l' => collect($q)->where('status', 'L')->count(),
						'u' => collect($q)->where('status', 'U')->count(),
						'a_per' => round(collect($q)->where('status', 'A')->count()/collect($q)->count()*100, 2),
						'p_per' => round(collect($q)->where('status', 'P')->count()/collect($q)->count()*100, 2)
					];

				});
	}

	protected function getEmployeeAttendanceStatus($untraced = [])
	{
		$this->associate = collect($this->employees)->pluck('associate_id', 'as_id')->toArray();

		$present = $this->getPresent($this->date, $this->unit); 	// get present by as_id

		$present = collect($present)->map(function($q, $i) {
			return $this->associate[$q];
		})->toArray();
		// get absent by associate_id
		$absent = $this->getAbsent($this->date)->toArray();
		// get holiday by associate_id	
		$holidayOT = $this->getHoliday($this->date);	
		// get leave by associate_id
		$leave = $this->getLeave($this->date)->toArray();	
		$otButHoliday = collect($holidayOT['ot'])->diff($present);
		$holiday    = collect($holidayOT['holiday'])->merge($otButHoliday)->toArray();
		$date = $this->date;
		return collect($this->employees)->map(function($q) use ($present, $absent, $leave, $holiday, $untraced, $date){
			// update area
			$q->area_id = (int)$q->as_area_id;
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
			}else if(in_array($q->as_shift_id, $untraced)){
				$q->status = 'U';
			}else if(in_array($q->associate_id, $holiday)){
				$q->status = 'H';
			}else if(in_array($q->associate_id, $leave)){
				$q->status = 'L';
			}else{
				$q->status = 'A';
				// if($date = date('Y-m-d')) {
				// 	if(date('H:i:s', strtotime($q->shift_start_time)) <= date('H:i:s')) {
				// 		$q->status = 'A';
				// 	}
				// }else {
				// 	$q->status = 'A';
				// }
			}
			return $q;
		});
	}

	public function getEmployeeCustomizeAttendanceStatus($untraced = [])
	{
		$this->associate = collect($this->employees)->pluck('associate_id', 'as_id')->toArray();

		$present = $this->getPresentAllEmp($this->date, $this->unit); 	// get present by as_id

		//dd($present);
		$present = collect($present)->map(function($q, $i) {
			if(isset($this->associate[$q])){
				return $this->associate[$q];
			}
		})->toArray();
		$present = array_filter($present);
		// get absent by associate_id
		$absent = $this->getAbsent($this->date)->toArray();
		// get holiday by associate_id	
		$holidayOT = $this->getHoliday($this->date);	
		// get leave by associate_id
		$leave = $this->getLeave($this->date)->toArray();	
		$otButHoliday = collect($holidayOT['ot'])->diff($present);
		$holiday    = collect($holidayOT['holiday'])->merge($otButHoliday)->toArray();


		return collect($this->employees)->map(function($q) use ($present, $absent, $leave, $holiday, $untraced){
				// update area
				$q->area_id = (int)$q->as_area_id;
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
				}else if(in_array($q->as_shift_id, $untraced)){
					$q->status = 'U';
				}else{
					$q->status = 'A';
				}
				return $q;
			});
	}


	protected function makeAttSummary($att)
	{
		return collect($att)->map(function($q){
			return (object)[
				't' => collect($q)->count(),
				'p' => collect($q)->where('status', 'P')->count(),
				'mmr_emp' => collect($q)->whereNotIn('as_unit_id', [8])->whereNotIn('as_department_id', [67])->whereNotIn('as_location', [12, 13])->where('status', 'P')->count(),
				'a' => collect($q)->where('status', 'A')->count(),
				'h' => collect($q)->where('status', 'H')->count(),
				'l' => collect($q)->where('status', 'L')->count(),
				'u' => collect($q)->where('status', 'U')->count(),
			];
		});		
	}

	protected function makeGroupedAttendanceBySection($att)
	{
		return collect($att)->map(function($ot){
			// group by department
			return collect($ot)->sortBy('as_department_id')
				->groupBy('as_department_id', true)
				->map(function($department){
					// group by section
					return collect($department)->sortBy('as_section_id')
					->groupBy('as_section_id', true)
					->map(function($section){
						// group by section
						return (object)[
							't' => collect($section)->count(),
							'p' => collect($section)->where('status', 'P')->count(),
							'a' => collect($section)->where('status', 'A')->count(),
							'h' => collect($section)->where('status', 'H')->count(),
							'l' => collect($section)->where('status', 'L')->count(),
							'u' => collect($section)->where('status', 'U')->count()
						];
					});

				});

		});

		// return collect($att)->map(function($ot){
		// 	return collect($ot)->sortBy('as_area_id')->groupBy('as_area_id', true)
		// 		->map(function($area){
		// 			// group by department
		// 			return collect($area)->sortBy('as_department_id')
		// 				->groupBy('as_department_id', true)
		// 				->map(function($department){
		// 					// group by section
		// 					return collect($department)->sortBy('as_section_id')
		// 					->groupBy('as_section_id', true)
		// 					->map(function($section){
		// 						// group by section
		// 						return (object)[
		// 							't' => collect($section)->count(),
		// 							'p' => collect($section)->where('status', 'P')->count(),
		// 							'a' => collect($section)->where('status', 'A')->count(),
		// 							'h' => collect($section)->where('status', 'H')->count(),
		// 							'l' => collect($section)->where('status', 'L')->count(),
		// 							'u' => collect($section)->where('status', 'U')->count(),
		// 						];
		// 					});

		// 				});
		// 		});

		// });
	}

	protected function makeGroupedAttendanceBySubsection($att)
	{
		return collect($att)->map(function($ot){
				return collect($ot)->sortBy('area_id')->groupBy('as_area_id', true)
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
												// group by status present, absent, leave, holiday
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
	}

	protected function makeGroupedAttendanceByCustomSubsection($att)
	{
		$d = [];
		return collect($att)
			->sortBy('as_section_id')
			->groupBy('as_section_id', true)
			->map(function($q, $k){
				// sub section
				if($k == 126){
					// operator 138, 306
					$d[138] = $this->getSubSectionWiseGroupedAttendanceBySection($q, [138,306], 'y');
					// sewing 139, 304
					$d[139] = $this->getSubSectionWiseGroupedAttendanceBySection($q, [139, 304], 'y');
					// line iron 137
					$d[137] = $this->getSubSectionWiseGroupedAttendanceBySection($q, [137], 'y');
					// not in 138, 306, 139, 304, 137
					$d[0] = $this->getSubSectionWiseGroupedAttendanceBySection($q, [138, 306, 139, 304, 137], 'n');
					
				}else if($k == 127){
					// finishing operator 219, 214, 216, 353, 375, 376, 377, 378, 
					$d[219] = $this->getSubSectionWiseGroupedAttendanceBySection($q, [219, 214, 216, 353, 375, 376, 377, 378], 'y');
					// finishing assistant 142, 354, 
					$d[142] = $this->getSubSectionWiseGroupedAttendanceBySection($q, [142, 354], 'y');
					// iron man 190
					$d[190] = $this->getSubSectionWiseGroupedAttendanceBySection($q, [190], 'y');
					// packing 213
					$d[213] = $this->getSubSectionWiseGroupedAttendanceBySection($q, [213], 'y');
					// not in 142, 354, 190, 213
					$d[0] = $this->getSubSectionWiseGroupedAttendanceBySection($q, [142, 354, 190, 213, 219, 214, 216, 353, 375, 376, 377, 378], 'n');
					
				}else{
					$d = collect($q)->sortBy('as_subsection_id')
						->groupBy('as_subsection_id', true)
						->map(function($subsection){
							// group by status present, absent, leave, holiday
							return (object)[
								't' => collect($subsection)->count(),
								'p' => collect($subsection)->where('status', 'P')->count(),
								'a' => collect($subsection)->where('status', 'A')->count(),
								'h' => collect($subsection)->where('status', 'H')->count(),
								'l' => collect($subsection)->where('status', 'L')->count(),
								'u' => collect($subsection)->where('status', 'U')->count(),
							];
						})->all();
				}
				if(is_array($d)){
					$d = array_filter($d);
				}
				return $d;
			});
	}

	public function getSubSectionWiseGroupedAttendanceBySection($att, $subsec, $type)
	{
		if($type == 'y'){
			$data = collect($att)->whereIn('as_subsection_id', $subsec);
		}else{
			$data = collect($att)->whereNotIn('as_subsection_id', $subsec);
		}
		if(count($data) > 0){
			return (object)[
				't' => collect($data)->count(),
				'p' => collect($data)->where('status', 'P')->count(),
				'a' => collect($data)->where('status', 'A')->count(),
				'h' => collect($data)->where('status', 'H')->count(),
				'l' => collect($data)->where('status', 'L')->count(),
				'u' => collect($data)->where('status', 'U')->count(),
			];
		}
		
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

	public function getPresentAllEmp($date, $unit)
	{
		$attTable = collect(attendance_table())
			->filter(function($q, $i) use ($unit){
				return in_array($i, $unit);
			})->unique();

		
		$query = DB::table(collect($attTable)->first())
			->select('as_id')
			->where('in_date', $date);
			// ->whereIn('as_id', collect($this->associate)->keys());


		// union all atttendance table
		foreach($attTable as $key => $table){
			if(collect($attTable)->first() != $table){
				$q = DB::table($table)
					->select('as_id')
					->where('in_date', $date);
					// ->whereIn('as_id', collect($this->associate)->keys());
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
			// ->whereIn('associate_id', $this->associate)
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
			->where('leave_from','<=', $date)
			->where('leave_to','>=', $date)
			// ->whereIn('leave_ass_id', $this->associate)
			->where('leave_status', 1)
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


	// for single employee


	public function makeParams($employee, $startDate, $endDate)
    {
        return [
           'as_id'          => $employee->as_id,
           'associate_id'   => $employee->associate_id,
           'start_date'     => $startDate,
           'end_date'       => $endDate,
           'as_doj'         => date('Y-m-d', strtotime($employee->as_doj)),
           'shift_roaster_status' => $employee->shift_roaster_status,
           'as_unit_id'     => $employee->as_unit_id
        ];
    }


	/**
     * Handle an incoming request.
     *
     * @param  array  $params 
     * $params = [
     * 		'as_id' => 
     *      'associate_id' =>
     *      'start_date' =>
     *      'end_date' =>
     *      'as_doj' =>
     *      'shift_roaster_status' =>
     *      'as_unit_id' =>
     *  ];
     * 
     * @return array
     */

	public function getHolidays($employee, $startDate, $endDate)
	{
		// generates params array to fetch holidays
        $params = $this->makeParams($employee, $startDate, $endDate);


		$roaster = $this->getHolidayRoasterByEmployee(
						$params['associate_id'], 
						$params['start_date'], 
						$params['end_date']
					);

		$holidays = isset($roaster['Holiday'])?$roaster['Holiday']:[];
		$otDays   = isset($roaster['OT'])?$roaster['OT']:[];


		
		if($params['shift_roaster_status'] == 0){
			// get holiday planner data
			$globalHolidays = $this->getHolidayPlannerByUnit(
								$params['as_unit_id'], 
								$params['start_date'], 
								$params['end_date']
							);

			// get general duty
			$generalDays    = isset($roaster['General'])?$roaster['General']:[];


			$filterHolidays = collect($globalHolidays)->diff($generalDays)->toArray();
			$holidays = collect($holidays)->merge($filterHolidays)->unique();

			// get global OT
			$globalOT = $this->getOtPlannerByUnit(
								$params['as_unit_id'], 
								$params['start_date'], 
								$params['end_date']
							);
			$filterOtDays = collect($globalOT)->diff($generalDays)->toArray();

			$otDays = collect($otDays)->merge($filterOtDays);
			$holidays = collect($holidays)->merge($otDays)->unique();
			
		}
        
		// if otDays Exist check present
		if(count($otDays) > 0){
			$present = $this->getPresentDateByEmployee(
						$params['as_id'], 
						$params['as_unit_id'], 
						$params['start_date'], 
						$params['end_date']
					);
            $holidays = collect($holidays)->diff($present)->unique();
            return $holidays;
		}

		return $holidays;
	}


	/**
     * Get Holiday Roaster Information a single Employee
     *
     * @param  string  $associate_id 
     * @param  date    $start_date 
     * @param  date    $end_date 
     * @return array
     */

	public function getHolidayRoasterByEmployee($associate_id, $start_date, $end_date = null)
	{
		return HolidayRoaster::where('as_id', $associate_id)
				->select('date','remarks')
				->when($end_date != null, function($q) use ($start_date, $end_date) {
					$q->where('date','>=', $start_date)
					  ->where('date','<=', $end_date);
				})
				->when($end_date == null, function($q) use ($start_date){
					$q->where('date', $start_date);
				})
				->get()
				->groupBy('remarks', true)
				->map(function($q){
					return collect($q)->pluck('date');
				});
	}


	/**
     * Get present date of a single Employee
     *
     * @param  int     $as_id 
     * @param  int     $unit_id 
     * @param  date    $start_date 
     * @param  date    $end_date 
     * @return array
     */

	public function getPresentDateByEmployee($as_id, $unit_id, $start_date, $end_date = null)
	{
		$table = get_att_table($unit_id);

		return DB::table($table)
				->where('as_id', $as_id)
				->when($end_date != null, function($q) use ($start_date, $end_date) {
					$q->where('in_date','>=', $start_date)
					  ->where('in_date','<=', $end_date);
				})
				->when($end_date == null, function($q) use ($start_date){
					$q->where('in_date', $start_date);
				})
				->pluck('in_date');
	}


	/**
     * Get Holiday Planner date of a unit by given reange or date
     *
     * @param  string  $associate_id 
     * @param  date    $start_date 
     * @param  date    $end_date 
     * @return array
     */

	public function getHolidayPlannerByUnit($unit_id, $start_date, $end_date = null)
	{
		return DB::table('hr_yearly_holiday_planner')
				->when($end_date != null, function($q) use ($start_date, $end_date) {
					$q->where('hr_yhp_dates_of_holidays','>=', $start_date)
					  ->where('hr_yhp_dates_of_holidays','<=', $end_date);
				})
				->when($end_date == null, function($q) use ($start_date){
					$q->where('hr_yhp_dates_of_holidays', $start_date);
				})
				->where('hr_yhp_open_status', 0)
				->where('hr_yhp_unit', $unit_id)
				->pluck('hr_yhp_dates_of_holidays');
	}

	public function getOtPlannerByUnit($unit_id, $start_date, $end_date = null)
	{
		return DB::table('hr_yearly_holiday_planner')
				->when($end_date != null, function($q) use ($start_date, $end_date) {
					$q->where('hr_yhp_dates_of_holidays','>=', $start_date)
					  ->where('hr_yhp_dates_of_holidays','<=', $end_date);
				})
				->when($end_date == null, function($q) use ($start_date){
					$q->where('hr_yhp_dates_of_holidays', $start_date);
				})
				->where('hr_yhp_open_status', 2)
				->where('hr_yhp_unit', $unit_id)
				->pluck('hr_yhp_dates_of_holidays');
	}




	// summary
	public function getThisYearAttendance($employees)
	{
		$attTable = collect(attendance_table())->unique();

		
		$query = DB::table(collect($attTable)->first())
			->where('in_date','>=', date('Y-01-01'))
			->select(DB::raw('count(*) as present'),'as_id')
			->whereIn('as_id', $employees)
			->groupBy('as_id');


		// union all atttendance table
		foreach($attTable as $key => $table){
			if(collect($attTable)->first() != $table){
				$q = DB::table($table)
					->select(DB::raw('count(*) as present'),'as_id')
					->where('in_date','>=', date('Y-01-01'))
					->whereIn('as_id', $employees)
					->groupBy('as_id');
				$query->union($q);
			}
		}

		// fetch and return employees with present count from query
		return $query->get()
				->pluck('present','as_id');
	}

	/**
     * Remove employee attendance
     *
     * @param  int     $as_id 
     * @param  int     $unit_id 
     * @param  date|array    $date 
     * @return boolean
     */

	public function removePresent($unit_id, $as_id, $date)
	{
		$table = get_att_table($unit_id);
		$data  = is_array($date)?$date:[$date];
		return DB::table($table)
			->where('as_id', $as_id)
			->whereIn('in_date', $date)
			->delete();
	}


	/**
     * Remove employee absent
     *
     * @param  int     $associate_id 
     * @param  date|array    $date 
     * @return boolean
     */

	public function removeAbsent($associate_id, $date)
	{
		$data  = is_array($date)?$date:[$date];
		return Absent::where('associate_id', $associate_id)
			->whereIn('date', $date)
			->delete();
	}

	/**
     * get today working status 
     *
     * @param  string     $associateId 
     * @param  int     $rosterStatus 
     * @param  date|null    $date 
     * @return string  ['Leave', 'General', 'Holiday', 'OT']
     */

	public function getTodayEmployeeStatus($associateId, $rosterStatus, $date = null)
	{
		$date = ($date == null)?date('Y-m-d'):$date;

		if($this->getEmployeeLeave($associateId, $date)){
			return 'Leave';
		}

		//now check roaster
		$roaster = $this->getEmployeeRoasterStatus($associateId, $date);

		if($roaster){
			return $roaster;
		}

		// now check for holiday planner
		if($rosterStatus == 0){
			return $this->getEmployeeHolidayPlan($associateId, $date);
		}else{
			return '';
		}

	}

	public function getEmployeeRoasterStatus($associateId, $date = null)
	{
		$date = ($date == null)?date('Y-m-d'):$date;

		return HolidayRoaster::where('as_id', $associateId)
			->where('date', $date)
			->first()
			->remarks??null;
	}


	/**
     * get today holiday plan data by id
     *
     * @param  string     $associateId 
     * @param  date|null    $date 
     * @return string
     */

	public function getEmployeeHolidayPlan($associateId, $date = null)
	{
		$date = ($date == null)?date('Y-m-d'):$date;

		$plan = DB::table('hr_yearly_holiday_planner as p')
			->leftJoin('hr_as_basic_info as b','p.hr_yhp_unit', 'b.as_unit_id')
			->where('b.associate_id', $associateId)
			->where('p.hr_yhp_dates_of_holidays', $date)
			->first()->hr_yhp_open_status??null;

		if($plan == 1){
			return 'Holiday';
		}else if($plan == 2){
			return 'OT';
		}else{
			return 'General';
		}
	}


	public function getEmployeeLeave($associateId, $date)
	{
		return Leave::where('leave_ass_id', $associateId)
			->where('leave_from','>=', $date)
		   ->where('leave_to','<=', $date)
			->first();

	}


}