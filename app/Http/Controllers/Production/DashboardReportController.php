<?php

namespace App\Http\Controllers\Production;

use App\Http\Controllers\Controller;
use App\Http\Controllers\Production\DashboardController;
use App\Models\Hr\Line;
use App\Models\Merch\FactoryCapacity;
use App\Repository\Hr\AttendanceRepository;
use App\Repository\Hr\EmployeeRepository;
use App\Repository\Hr\ShiftRepository;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardReportController extends Controller
{
    public $employees;
	protected $associate;
	protected $runningShift;
	public $date;
	public $unit;
	public $location;
    protected $employeeRepository;
    protected $attendanceRepository;
    protected $dashboardController;
    protected $shiftRepository;
    public function __construct(AttendanceRepository $attendanceRepository, EmployeeRepository $employeeRepository, DashboardController $dashboardController, ShiftRepository $shiftRepository)
    {
        ini_set('zlib.output_compression', 1);
        $this->attendanceRepository = $attendanceRepository;
        $this->employeeRepository = $employeeRepository;
        $this->dashboardController = $dashboardController;
        $this->attendanceRepository = $attendanceRepository;
    }
    public function getCurrentShift($date = null, $unit = [])
	{
		$date = $date??date('Y-m-d');

		$shift = collect(shift_by_code())
			->where('ot_status',0)
			->all();

		if($date == date('Y-m-d')){
			$shift = collect($shift)
				->where('hr_shift_start_time', '<=', date('H:i:s'))
				->all();
		}

		if($unit > 0){
			$shift = collect($shift)
				->where('hr_shift_unit_id', $unit)
				->all();

		}

		return collect($shift)->pluck('hr_shift_name','hr_shift_name');

	}
    public function dailyManpowerData(Request $request)
    {
        $unitPermission = auth()->user()->unit_permissions();
        $unit = $request->unit_id ?? $unitPermission[0];
        $this->date = $request->production_date;
		$this->unit = $unit;
        $request['unit'] = [$unit];
        $location = DB::table('hr_location')
            ->where('hr_location_unit_id', $unit)
            ->pluck('hr_location_id')
            ->toArray();
        $valuesToExclude = [12, 13];
        $location = array_diff($location, $valuesToExclude);
        $this->location = $location;
        $request['location'] = $location;
		$this->getEmployees($request);

		$untraced = [];
		$allShift = collect($this->employees)
				->pluck('as_shift_id')
				->unique()
				->toArray();
		if($this->date == date('Y-m-d')){
			$runningShift = $this->getCurrentShift($request->production_date, $unit);
            // dd($runningShift);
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
		$att = $this->getEmployeeCustomizeAttendanceStatus($untraced, $unit, $request->production_date);
        // dd($att);
		$att = collect($att)->sortByDesc('as_ot')->groupBy('as_ot', true);
		$attSummary = $this->makeAttSummary($att);
		return $attSummary;
    }
    protected function makeAttSummary($att)
	{
        return collect($att)->map(function ($q) {
            return (object)[
                't' => [
                    "count" => collect($q)->count(),
                    "ids" => collect($q)->pluck('as_id')->toArray()
                ],
                'p' => [
                    "count" => collect($q)->where('status', 'P')->count(),
                    "ids" => collect($q)->where('status', 'P')->pluck('as_id')->toArray()
                ],
                'a' => [
                    "count" => collect($q)->where('status', 'A')->count(),
                    "ids" => collect($q)->where('status', 'A')->pluck('as_id')->toArray()
                ],
                'h' => [
                    "count" => collect($q)->where('status', 'H')->count(),
                    "ids" => collect($q)->where('status', 'H')->pluck('as_id')->toArray()
                ],
                'l' => [
                    "count" => collect($q)->where('status', 'L')->count(),
                    "ids" => collect($q)->where('status', 'L')->pluck('as_id')->toArray()
                ],
                'u' => [
                    "count" => collect($q)->where('status', 'U')->count(),
                    "ids" => collect($q)->where('status', 'U')->pluck('as_id')->toArray()
                ],
                'se' => [
                    "count" => collect($q)->whereIn('status', ['P', 'L', 'H', 'A'])->count(),
                    "ids" => collect($q)->whereIn('status', ['P', 'L', 'H', 'A'])->pluck('as_id')->toArray()
                ]
            ];
        });
    }
    public function getEmployees($request)
	{
		$this->employees = $this->getShiftEmployeeByDate($request);
        // dd($this->employees);
		if(isset($request['shift'])){
			$filterShift = $request['shift'];
			$this->employees = collect($this->employees)->filter(function($q) use($filterShift){
				return in_array($q->as_shift_id, $filterShift);
			});
		}
	}
    public function getShiftEmployeeByDate($request = [], $date = null, $select = null)
	{
		$roaster = $this->getShiftRoaster($this->date);
		if($select){
			$employees = $this->getEmployeeBy($request, $this->date, $select);
		}else{
			$employees = $this->getEmployeeBy($request, $this->date);
		}
		return collect($employees)->map(function($q) use ($roaster){
				if(isset($roaster[$q->associate_id])){
					$q->as_shift_id = $roaster[$q->associate_id]?? $q->as_shift_id;
				}
				return $q;
			});
	}
    public function getEmployeeBy($input, $date = null, $select = '*')
    {
        $excludes = isset($input['excludes'])?$input['excludes']:[];
        $input['otnonot'] = isset($input['otnonot'])?$input['otnonot']:null;

        $date = $this->date??date('Y-m-d');
        // dd($this->unit);
        // dd($input['unit']);
        $info = DB::table('hr_as_basic_info')
            ->select($select)
            ->where('as_unit_id', $this->unit)
            ->whereIn('as_location', $this->location)
            /*
             * Excludes Operation for Employees
             */
            ->when(count($excludes) > 0, function($q) use ($excludes){
                foreach($excludes as $key => $value){
                    if(count($value) > 0){
                        $q->whereNotIn($key, $value);
                    }
                }
            })
            ->where('as_doj' , '<=', $date)
            ->where(function($q) use ($date){
                $q->where(function($qa){
                    $qa->where('as_status',1);
                });
                if($date != date('Y-m-d')){
                    $q->orWhere(function($qa) use ($date){
                        $qa->whereIn('as_status',[2,3,4,5,6,7,8]);
                        $qa->where('as_status_date' , '>', $date);
                    });
                }
            })
            ->get();
            return $info;
    }
    public function getShiftRoaster($date = null, $employee = null)
	{
		$date = $date??date('Y-m-d');
		$col  = 'day_'.((int) date('d', strtotime($date)));
		return  DB::table('hr_shift_roaster')->select($col.' as shift','shift_roaster_associate_id')
			->where('shift_roaster_month', date('n', strtotime($date)))
			->where('shift_roaster_year',date('Y', strtotime($date)))
			->when($employee != null, function($q) use ($employee){
				$employee = is_array($employee)?$employee:[$employee];
				$q->whereIn('shift_roaster_associate_id', $employee);
			})
			->get()
			->filter(function($q){
				return $q->shift != null;
			})
			->pluck('shift','shift_roaster_associate_id');
	}
    public function getEmployeeCustomizeAttendanceStatus($untraced = [], $unit, $date)
	{
		$this->associate = collect($this->employees)->pluck('associate_id', 'as_id')->toArray();
        // dd($this->employees);
		$present = $this->getPresentAllEmp($date, $unit); 	// get present by as_id

		// dd($present);
		$present = collect($present)->map(function($q, $i) {
			if(isset($this->associate[$q])){
				return $this->associate[$q];
			}
		})->toArray();
		$present = array_filter($present);
		// get absent by associate_id
		$absent = $this->attendanceRepository->getAbsent($date)->toArray();
		// get holiday by associate_id
		$holidayOT = $this->getHoliday($date);
		// get leave by associate_id
		$leave = $this->getLeave($date)->toArray();
		$otButHoliday = collect($holidayOT['ot'])->diff($present);
		$holiday    = collect($holidayOT['holiday'])->merge($otButHoliday)->toArray();
		return collect($this->employees)->map(function($q) use ($present, $absent, $leave, $holiday, $untraced){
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
				}else if(in_array($q->as_shift_id, $untraced)){
					$q->status = 'U';
				}else{
					$q->status = 'A';
				}
				return $q;
			});
	}
    public function getPresentAllEmp($date, $unit)
	{
        // dd(attendance_table());
        $unitArray = [$unit];
        // dd($unitArray);
		$attTable = collect(attendance_table())
			->filter(function($q, $i) use ($unitArray){
				return in_array($i, $unitArray);
			})->unique();
            // dd($attTable);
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
    public function getLeave($date)
	{
		return DB::table('hr_leave')
			->where('leave_from','<=', $date)
			->where('leave_to','>=', $date)
			// ->whereIn('leave_ass_id', $this->associate)
			->where('leave_status', 1)
			->pluck('leave_ass_id');
	}
    public function deptOTData(Request $request)
    {
        return $this->getDeptData($request->production_date, $request->unit_id);
    }
    public function deptAttnData(Request $request)
    {
        return $this->getDeptData($request->production_date, $request->unit_id);
    }
    private function getDeptData($production_date, $unit){
        $date = $production_date;
        $startDate = date('Y-m-01', strtotime($production_date));
        $params = [];
        $params['unit'] = [1,2,3];
        $params['excludes']['as_department_id'] = [67];
        $params['excludes']['as_location'] = [12,13];
        $getEmp = $this->employeeRepository->getEmployeeBy($params, $date, ['as_id', 'as_ot', 'associate_id', 'as_doj', 'as_status_date', 'as_status', 'as_emp_type_id', 'as_section_id', 'as_subsection_id', 'as_department_id', 'as_designation_id', DB::raw("CASE WHEN as_unit_id IN (1,4,5) then 1 ELSE as_unit_id END AS as_unit_id")]);

        $employeeOnrollData =  collect($getEmp)->groupBy('as_unit_id', true)
        ->map(function($q){
            return collect($q)->groupBy('as_ot')->map(function($p){
                return $p; // 0=non-ot, 1=ot
            });
        });

        $getEmp = collect($getEmp)->keyBy('as_id');
        $employeeOnroll =  collect($getEmp)->groupBy('as_unit_id', true)
        ->map(function($q){
            return collect($q)->groupBy('as_ot')->map(function($p){
                return $p->count(); // 0=non-ot, 1=ot
            });
        });
        $getUnitGroupEmp = collect($getEmp)->groupby('as_unit_id', true);
        $associates = collect($getEmp)->pluck('associate_id', 'as_id')->toArray();
        $holidayOT = $this->dashboardController->getDashHolidays($date, $getEmp, $associates);
        $leave = $this->getLeave($date)->toArray();

        $unitMethods = [
            1 => 'hr_attendance_mbm',
            2 => 'hr_attendance_ceil',
            3 => 'hr_attendance_aql',
        ];
        $methodName = $unitMethods[$unit] ?? 'hr_attendance_mbm';
        $getUnitGroupEmpValue = isset($getUnitGroupEmp[$unit]) ? $getUnitGroupEmp[$unit] : null;
        $inputUnitData = $this->dashboardController->getAttendanceData($methodName, $startDate, $date, $holidayOT, $leave, $getUnitGroupEmpValue);
        return $this->getProDataDept($inputUnitData, $absentUnit[$unit] ?? 0, $employeeOnroll[$unit] ?? 0, $employeeOnrollData[$unit] ?? 0);
    }
    public function getProData($unitData, $absent, $totalEmp)
    {
        $cumulaOt = $unitData['cumulativeOt']??0;
        $cumulaWorkingHour = $unitData['cumulativeWorking']??0;
        $proData = $unitData['att']??[];
        $absCount = $unitData['absent']??0;
        $groupSub = collect($proData)->groupBy('as_subsection_id', true)->map(function($q){
            return $q->count();
        });
        $present = collect($proData)->groupBy('as_ot', true)->map(function($q){
            return $q->count();
        });
        // dd($attByType)
        $opr = ($groupSub[138]??0)+($groupSub[214]??0)+($groupSub[216]??0)+($groupSub[219]??0)+($groupSub[229]??0)+($groupSub[231]??0)+($groupSub[306]??0)+($groupSub[343]??0)+($groupSub[349]??0)+($groupSub[351]??0)+($groupSub[353]??0)+($groupSub[356]??0)+($groupSub[378]??0)+($groupSub[373]??0);
        // $present = $proData->count();
        $ot = collect($proData)->sum('ot_hour');
        $workingHour = collect($proData)->sum('working_hour');
        $workingHour = numberToTimeClockFormat($workingHour);
        $cumulaWorkingHourMin = numberToTimeClockFormat($cumulaWorkingHour);
        $otHour = numberToTimeClockFormat($ot);
        $cumulaOt = numberToTimeClockFormat($cumulaOt);
        $otEmp = collect($proData)->where('as_emp_type_id', 3)->count();
        $avgOt = numberToTimeClockFormat(round($ot/($otEmp == 0?1:$otEmp),2));

        return [
            'worker' => $otEmp,
            'staff_mana' => collect($proData)->whereIn('as_emp_type_id', [1,2])->count(),
            'total_present' => $present,
            'ot' => $otHour,
            'ot_hour' => str_replace(':', '.', $otHour),
            'working_hour' => $workingHour,
            'cumulaWorkingHour' => $cumulaWorkingHourMin,
            'avgOt' => $avgOt,
            'avgOtHour' => str_replace(':', '.', $avgOt),
            'cumulaOt' => $cumulaOt,
            'cumulaOtHour' => str_replace(':', '.', $cumulaOt),
            'absCount' => $absCount,
            // 'absentPer' => $absCount > 0 && $totalEmp > 0? round(($absCount/$totalEmp)*100,2):0,
            'absentPer' => 0,
            // 'mmr' => round(($present/($opr < 1?1:$opr)),2),
            'total_emp' => $totalEmp,
            // 'total_vari' => round($totalEmp - $present)
        ];
    }
    public function getProDataDept($unitData, $absent, $totalEmp, $rolldata)
    {
        // dd($rolldata);
        $proData = $unitData['att'] ?? [];
        $total = $rolldata->values();
        $nonOtTotal = $total[0];
        $otTotal = $total[1];
        $nonOtRoll = $nonOtTotal->groupBy('as_section_id')->map(function ($q) {
            $x = (object)[];
            $x->count = $q->count();
            $x->get = $q->pluck('as_id')->toArray();
            return $x;
        });
        $otRoll = $otTotal->groupBy('as_section_id')->map(function ($q) {
            $x = (object)[];
            $x->count = $q->count();
            $x->get = $q->pluck('as_id')->toArray();
            return $x;
        });
        $group = collect($proData)->groupBy('as_ot', true)->map(function($a){
            return $a->groupBy('as_section_id', true)->map(function($q){
                $x = (object)[];
                $x->count = $q->count();
                $x->get = $q->pluck('as_id')->toArray();
                $x->ot_hour = round($q->sum('ot_hour'), 2);
                return $x;
            });
        });
        // dd($group);
        $group_ot = $group[1]?? null;
        $group_nonot = $group[0]?? null;
        $excludedSectionIDs = [124, 170, 126, 168, 152, 167, 199, 127, 171];
        // dd($group_ot);
        $otData = [
            "cutting" => [
                "count" => ($group_ot[124]->count ?? 0) + ($group_ot[170]->count ?? 0),
                "ot_hour" => ($group_ot[124]->ot_hour ?? 0) + ($group_ot[170]->ot_hour ?? 0),
                "on_roll" => ($otRoll[124]->count ?? 0) + ($otRoll[170]->count ?? 0),
                'roll' => $this->mergeObjectArrays($otRoll[124]->get ?? [], $otRoll[170]->get ?? []),
                'present' => $this->mergeObjectArrays(($group_ot[124]->get ?? []), ($group_ot[170]->get ?? []))
            ],
            "sewing" => [
                "count" => ($group_ot[126]->count ?? 0) + ($group_ot[168]->count ?? 0),
                "ot_hour" => ($group_ot[126]->ot_hour ?? 0) + ($group_ot[168]->ot_hour ?? 0),
                "on_roll" => ($otRoll[126]->count ?? 0) + ($otRoll[168]->count ?? 0),
                'roll' => $this->mergeObjectArrays($otRoll[126]->get ?? [], $otRoll[168]->get ?? []),
                'present' => $this->mergeObjectArrays($group_ot[126]->get ?? [], $group_ot[168]->get ?? [])
            ],
            "washing" => [
                "count" => ($group_ot[152]->count ?? 0) + ($group_ot[167]->count ?? 0) + ($group_ot[199]->count ?? 0),
                "ot_hour" => ($group_ot[152]->ot_hour ?? 0) + ($group_ot[167]->ot_hour ?? 0) + ($group_ot[199]->ot_hour ?? 0),
                "on_roll" => ($otRoll[152]->count ?? 0) + ($otRoll[167]->count ?? 0) + ($otRoll[199]->count ?? 0),
                "roll" => isset($otRoll[152]) ? $this->mergeObjectArrays($otRoll[152]->get ?? [], $otRoll[167]->get ?? [], $otRoll[199]->get ?? []) : [],
                "present" => isset($group_ot[152]) ? $this->mergeObjectArrays($group_ot[152]->get ?? [], $group_ot[167]->get ?? [], $group_ot[199]->get ?? []) : [],
            ],
            "finishing" => [
                "count" => ($group_ot[127]->count ?? 0) + ($group_ot[171]->count ?? 0),
                "ot_hour" => ($group_ot[127]->ot_hour ?? 0) + ($group_ot[171]->ot_hour ?? 0),
                "on_roll" => ($otRoll[127]->count ?? 0) + ($otRoll[171]->count ?? 0),
                'roll' => $this->mergeObjectArrays($otRoll[127]->get ?? [], $otRoll[171]->get ?? []),
                'present' => $this->mergeObjectArrays($group_ot[127]->get ?? [], $group_ot[171]->get ?? []),
            ],
            "others" => [
                "count" => $group_ot ? $group_ot->reject(function ($value, $key) use ($excludedSectionIDs) {
                    return in_array($key, $excludedSectionIDs);
                })->sum('count') : 0,
                "ot_hour" => $group_ot ? round($group_ot->reject(function ($value, $key) use ($excludedSectionIDs) {
                    return in_array($key, $excludedSectionIDs);
                })->sum('ot_hour'), 2) : 0,
                "on_roll" => $otRoll ? $otRoll->reject(function ($value, $key) use ($excludedSectionIDs) {
                    return in_array($key, $excludedSectionIDs);
                })->sum('count') : 0,
                'roll' => $otRoll ? $otRoll->reject(function ($value, $key) use ($excludedSectionIDs) {
                    return in_array($key, $excludedSectionIDs);
                })->flatMap(function ($value) {
                    return $value->get;
                })->toArray() : [],
                'present' => $group_ot ? $group_ot->reject(function ($value, $key) use ($excludedSectionIDs) {
                    return in_array($key, $excludedSectionIDs);
                })->flatMap(function ($value) {
                    return $value->get;
                })->toArray() : [],
            ]
        ];
        $nonOtData = [
            "cutting" => [
                "count" => ($group_nonot[124]->count ?? 0) + ($group_nonot[170]->count ?? 0),
                "on_roll" => ($nonOtRoll[124]->count ?? 0) + ($nonOtRoll[170]->count ?? 0),
                'roll' => $this->mergeObjectArrays($nonOtRoll[124]->get ?? [], isset($nonOtRoll[170]) ? $nonOtRoll[170]->get : []),
                'present' => $this->mergeObjectArrays($group_nonot[124]->get ?? [], isset($group_nonot[170]) ? $group_nonot[170]->get : [])
            ],
            "sewing" => [
                "count" => ($group_nonot[126]->count ?? 0) + ($group_nonot[168]->count ?? 0),
                "on_roll" => ($nonOtRoll[126]->count ?? 0) + ($nonOtRoll[168]->count ?? 0),
                'roll' => $this->mergeObjectArrays($nonOtRoll[126]->get ?? [], $nonOtRoll[168]->get ?? []),
                'present' => $this->mergeObjectArrays($group_nonot[126]->get ?? [], $group_nonot[168]->get ?? []),
            ],
            "washing" => [
                "count" => ($group_nonot[152]->count ?? 0) + ($group_nonot[167]->count ?? 0) + ($group_nonot[199]->count ?? 0),
                "on_roll" => ($nonOtRoll[152]->count ?? 0) + ($nonOtRoll[167]->count ?? 0)+ ($group_nonot[199]->count ?? 0),
                'roll' => $this->mergeObjectArrays(isset($nonOtRoll[152]) ? $nonOtRoll[152]->get : [], isset($nonOtRoll[167]) ? $nonOtRoll[167]->get : [], isset($nonOtRoll[199]) ? $nonOtRoll[199]->get : []),
                'present' => $this->mergeObjectArrays(isset($group_nonot[152]) ? $group_nonot[152]->get : [], isset($group_nonot[167]) ? $group_nonot[167]->get : [], isset($group_nonot[199]) ? $group_nonot[199]->get : [])
            ],
            "finishing" => [
                "count" => ($group_nonot[127]->count ?? 0) + ($group_nonot[171]->count ?? 0),
                "on_roll" => ($nonOtRoll[127]->count ?? 0) + ($nonOtRoll[171]->count ?? 0),
                'roll' => $this->mergeObjectArrays($nonOtRoll[127]->get ?? [], $nonOtRoll[171]->get ?? []),
                'present' => $this->mergeObjectArrays($group_nonot[127]->get ?? [], $group_nonot[171]->get ?? [])
            ],
            "others" => [
                "count" => $group_nonot ? $group_nonot->reject(function ($value, $key) {
                    return in_array($key, [124, 170, 126, 168, 152, 167, 199, 127, 171]);
                })->sum('count') : 0,
                "on_roll" => $nonOtRoll ? $nonOtRoll->reject(function ($value, $key) use ($excludedSectionIDs) {
                    return in_array($key, $excludedSectionIDs);
                })->sum('count') : 0,
                'roll' => $nonOtRoll ? $nonOtRoll->reject(function ($value, $key) use ($excludedSectionIDs) {
                    return in_array($key, $excludedSectionIDs);
                })->flatMap(function ($value) {
                    return $value->get;
                })->toArray() : [],
                'present' => $group_nonot ? $group_nonot->reject(function ($value, $key) use ($excludedSectionIDs) {
                    return in_array($key, $excludedSectionIDs);
                })->flatMap(function ($value) {
                    return $value->get;
                })->toArray() : [],
            ]
        ];
        return [
            0 => $otData,
            1 => $nonOtData
        ];
    }
    public function mergeObjectArrays($array1 = [], $array2 = [], $array3 = []) {
        $mergedArray = [];
        foreach ($array1 as $item) {
            $mergedArray[] = $item;
        }
        foreach ($array2 as $item) {
            $mergedArray[] = $item;
        }
        foreach ($array3 as $item) {
            $mergedArray[] = $item;
        }
        return $mergedArray;
    }
    public function dailyEfficiencyData(Request $request)
    {
        return $this->line_target_data($request->unit_id, $request->production_date);
    }
    private function line_target_data($unit_id, $production_date)
    {
        $unitMap = [
            1 => 'mbm',
            2 => 'ceil',
            3 => 'aql'
        ];
        $unit = $unitMap[$unit_id] ?? 'mbm';
        $startOfTheMonth = Carbon::parse($production_date)->startOfMonth()->format('Y-m-d');
        $month = date('m',strtotime($startOfTheMonth));
        $year = date('Y',strtotime($startOfTheMonth));
        $cpm = FactoryCapacity::select('cpm')->where('hr_unit_id', $unit_id)->where('month', $month)->where('year', $year)->first()->cpm;
        $query = DB::table('pt_sewing_daily_line_targets as a')
        ->join('daily_productions as d', 'a.id', 'd.pt_daily_line_target_id')
        ->leftJoin('hr_floor as b', 'a.hr_floor_id', 'b.hr_floor_id')
        ->leftJoin('hr_line as c', 'a.hr_line_id', 'c.hr_line_id')
        ->leftJoin('mr_style as e', 'd.stl_id', 'e.stl_id')
        ->leftJoin('mr_product_type as f', 'e.prd_type_id', 'f.prd_type_id')
        ->leftJoin('mr_stl_bom_other_costing as g', 'e.stl_id', 'g.mr_style_stl_id')
        ->leftJoin('mr_order_entry as h', 'd.order_id', 'h.order_id')
        ->leftJoin('mr_purchase_order as i', 'd.po_id', 'i.po_id')
        ->select('a.mo', 'a.helper', 'a.iron_man', 'a.man_hrs', 'a.hour', 'g.cm', 'b.hr_floor_name', 'a.total_man_hrs',
        'c.hr_line_name', 'e.stl_no', 'f.prd_type_name', 'e.mr_buyer_b_id',
        DB::raw("JSON_UNQUOTE(JSON_EXTRACT(e.unit_wise_stl_smv, '$.$unit')) as stl_smv"),
        DB::raw("JSON_UNQUOTE(JSON_EXTRACT(e.unit_wise_production_smv, '$.$unit')) as production_smv"),
        'h.order_code', 'd.order_id', 'd.status as d_p_status', 'd.prod_qty as d_p_prod_qty', 'd.po_id', 'd.prod_date as d_prod_date', 'i.po_no',
        'd.clr_id', 'd.mr_operation_type_id', 'd.stl_id', 'a.hr_line_id', 'a.hr_unit_id', 'a.number_worker', 'a.plan_target',
        'a.production_date', DB::raw("CONCAT_WS('-',a.hr_line_id, d.hr_unit_id) as group_key"))
        ->where('d.mr_operation_type_id', Line::OPR_SEWING)
        ->where('d.prod_qty', '>', '0')
        ->where('a.hr_unit_id', $unit_id)
        ->where('d.prod_date', $production_date)
        ->orderBy('c.serial', 'ASC')
        ->get();

        $lineWiseGrp = $query->groupBy('hr_line_name');

        $avg_production_smv = [];
        $production_smv_total = [];
        $count = [];
        $lineWiseGrp->map(function($lineWise, $key) use (&$production_smv_total, &$count) {
            $style_wise_item = $lineWise->groupBy('stl_id');
            $production_smv_total[$key] = 0;
            $count[$key] = 0;
            foreach ($style_wise_item as $s_item) {
                $line = $s_item[0]->hr_line_name;
                $production_smv_total[$line] += $s_item[0]->production_smv;
                $count[$line]++;
            }
        });
        foreach ($production_smv_total as $line => $production_smv) {
            $avg_production_smv[$line] = $production_smv_total[$line] / $count[$line];
        }
            $lineWiseGrp = $query->groupBy('hr_line_name');

            $avg_production_smv = [];
            $production_smv_total = [];
            $count = [];
            $lineWiseGrp->map(function($lineWise, $key) use (&$avg_production_smv, &$production_smv_total, &$count) {
                $style_wise_item = $lineWise->groupBy('stl_id');
                $production_smv_total[$key] = 0;
                $count[$key] = 0;
                foreach ($style_wise_item as $s_item) {
                    $line = $s_item[0]->hr_line_name;
                    $production_smv_total[$line] += $s_item[0]->production_smv;
                    $count[$line]++;
                }
            });
            foreach ($production_smv_total as $line => $production_smv) {
                $avg_production_smv[$line] = $production_smv_total[$line] / $count[$line];
            }
            $monthYear = Carbon::parse($production_date)->format('Y-m');
            $line_loading_plan = DB::table('line_loading_plan')->where('unit_id', $unit_id)->where('plan_month_year', $monthYear)->whereIn('line_id', $query->pluck('hr_line_id')->unique())->get();
            $line_loading_plan_l_p = $line_loading_plan->groupBy(['line_id', 'po_no']);
            $line_loading_plan_l_o = $line_loading_plan->groupBy(['line_id', 'order_no']);
            $color = material_color_by_id();

            $line_target_data = $query->groupBy(['group_key', 'order_id', 'po_id']);

            $line_target_data = collect($line_target_data)->map(function ($q) use ($color, $line_loading_plan_l_p, $line_loading_plan_l_o, $cpm, $avg_production_smv) {
                $style_wise_item = $q->groupBy('stl_id');
                $q = collect($q)->map(function ($a) use ($color, $line_loading_plan_l_p, $line_loading_plan_l_o, $cpm, $style_wise_item, $avg_production_smv) {
                    $a = collect($a)->map(function ($r) use ($color, $line_loading_plan_l_p, $line_loading_plan_l_o, $cpm, $style_wise_item, $avg_production_smv) {
                        $d = collect($r[0])->except(['d_p_status', 'd_p_prod_qty']);
                        $status_wise_out_qty = $r->groupBy('d_p_status');
                        $d['color_name'] = isset($r[0]->clr_id) ? $color[$r[0]->clr_id]->clr_name : null;
                        $d['man_hrs'] = isset($r[0]->man_hrs) ? unserialize($r[0]->man_hrs) : null;
                        $d['total_man_power'] = $r[0]->mo + $r[0]->helper + $r[0]->iron_man;
                        $calcResMin = collect($d['man_hrs'])->sum('calcResMin')??0;
                        if($calcResMin == 0 && $d['total_man_hrs'] > 0){
                            $d['day_working_hour'] = isset($d['total_man_power']) && $d['total_man_power'] > 0 ? ($d['total_man_hrs'] / $d['total_man_power']) : 0;
                        }else{
                            $d['day_working_hour'] = isset($d['total_man_power']) && $d['total_man_power'] > 0 ? ((collect($d['man_hrs'])->sum('calcResMin') / $d['total_man_power']) / 60) : 0;
                        }
                        $hour_data = explode(".", $d['day_working_hour']) ?? 0;
                        $d['day_working_hour'] = $hour_data[0] . '.' . (int)ceil(($d['day_working_hour'] - $hour_data[0]) * 60);
                        $d['sewing_start_date'] = isset($r->where('mr_operation_type_id', 2)->where('d_p_status', 'Out')->sortBy('d_prod_date')->first()->d_prod_date) ? $r->where('mr_operation_type_id', 2)->where('d_p_status', 'Out')->sortBy('d_prod_date')->first()->d_prod_date : null;
                        $d['out_d_p_prod_qty'] = isset($status_wise_out_qty['Out']) ? $status_wise_out_qty['Out']->sum('d_p_prod_qty') : null;
                        $d['in_d_p_prod_qty'] = isset($status_wise_out_qty['In']) ? $status_wise_out_qty['In']->sum('d_p_prod_qty') : null;
                        $production_smv = 0;
                        $count = 0;
                        foreach (collect($style_wise_item)->first() as $s_item) {
                            foreach ($s_item as $item) {
                                $production_smv += $item->first()->production_smv;
                                $count++;
                            }
                        }
                        $d['avg_production_smv'] = $production_smv / $count ?? 0;

                        if($calcResMin == 0 && $d['total_man_hrs'] > 0){
                            $efficiency_percentage = ((((float)$d['out_d_p_prod_qty'] * (float)$avg_production_smv[$d['hr_line_name']]) / 60) / (float)$d['total_man_hrs']) * 100??0;
                        } else {
                            $efficiency_percentage = (collect($d['man_hrs'])->sum('calcResMin') / 60) != 0 ? ((((float)$d['out_d_p_prod_qty'] * (float)$avg_production_smv[$d['hr_line_name']]) / 60) / (collect($d['man_hrs'])->sum('calcResMin') / 60)) * 100 : 0;
                        }

                        $d['cpm'] = $cpm;
                        $d['line_cost_as_per_cpm'] = number_format(($d['total_man_hrs'] ?? 0) * 60 * $cpm, 2, '.', '');
                        if (isset($r[0]->po_id) && $r[0]->po_id != '') {
                            $line_loading_plan_data = $line_loading_plan_l_p[$r[0]->hr_line_id][$r[0]->po_no] ?? null;
                            if ($line_loading_plan_data == null) {
                                $line_loading_plan_data = $line_loading_plan_l_o[$r[0]->hr_line_id][$r[0]->order_code] ?? null;
                            }
                        } else {
                            $line_loading_plan_data = $line_loading_plan_l_o[$r[0]->hr_line_id][$r[0]->order_code] ?? null;
                        }
                        $plan_target_efficiency = isset($line_loading_plan_data) ? $line_loading_plan_data->first()->plan_eff : null;
                        $d['plan_target_efficiency'] = number_format($plan_target_efficiency, 2);
                        $d['efficiency_percentage'] = number_format($efficiency_percentage, 2);
                        return $d;
                    })->values();
                    return $a;
                })->values();
                return $q;
            })->values();


        $monthYear = Carbon::parse($production_date)->format('Y-m');
        $plan = DB::table('line_loading_plan as llp')
        ->select("llt.plan_target", "llt.plan_date", "llp.plan_eff")
        ->join('line_loading_target as llt', 'llp.id', 'llt.line_loading_id')
        ->where('llp.unit_id', $unit_id)
        ->where('llt.plan_date', $production_date)
        ->where('llp.plan_month_year', $monthYear)
        ->avg('plan_eff');

        $data['value'] = $line_target_data;
        $data['target'] = $plan > 0 ? number_format($plan, 2) : 0;
        $data['date'] = $production_date;
        $achieved = $this->unitEfficiency($line_target_data);
        $data['achieved'] = $achieved > 0 ? number_format($achieved, 2) : 0;

        return $data;
    }

    private function unitEfficiency($data) {
        $totalDaySah = $this->totalDaySah($data);
        $totalDayManHour = $this->totalDayManHour($data);
        $unitEfficiency = $totalDayManHour != 0 ? ($totalDaySah / $totalDayManHour) * 100 : 0;

        // if ($date == '2024-03-10') {
        //     dd($totalDaySah, $totalDayManHour);
        // }
        return $unitEfficiency;
    }

    private function totalDaySah($data) {
        $daySah = [];
        foreach ($data as $a) {
            foreach ($a as $b) {
                foreach ($b as $c) {
                    // if ($date == '2024-03-10') {
                    // //     dd($daySah);
                    //             dd($c);
                    // }
                    if ((int)$c['hr_line_id'] != 406) {
                        if ($c['out_d_p_prod_qty'] !== null && (int)$c['out_d_p_prod_qty'] > 0 && $c['total_man_hrs'] > 0) {
                            $daySah[] = [
                                'line' => $c['hr_line_name'],
                                'po' => $c['po_no'],
                                'sah' => ((float)$c['out_d_p_prod_qty'] * (float)$c['production_smv']) / 60
                            ];
                        }
                    }
                }
            }
        }

        // if ($date == '2024-03-10') {
        //     // print("<pre>");
        //     // print_r($daySah);

        //     $filePath = "data.csv";

        //     // Open file handle for writing
        //     $file = fopen($filePath, 'w');

        //     // Write CSV headers
        //     fputcsv($file, array_keys($daySah[0]));

        //     // Write CSV rows
        //     foreach ($daySah as $row) {
        //         fputcsv($file, $row);
        //     }

        //     // Close the file handle
        //     fclose($file);

        //     echo "CSV file generated successfully at: $filePath";
        //     die;
        //             // dd($data);
        // }


        $total = array_reduce($daySah, function ($accumulator, $currentValue) {
            return $accumulator + (float)$currentValue['sah'];
        }, 0);
        return $total;
    }

    private function totalDayManHour($data) {
        $total = [];
        foreach ($data as $a) {
            foreach ($a as $b) {
                foreach ($b as $c) {
                    if ((int)$c['hr_line_id'] != 406) {
                        $total[$c['hr_line_id']] = (float)$c['total_man_hrs'];
                    }
                }
            }
        }

        $res = array_reduce($total, function ($accumulator, $currentValue) {
            return $accumulator + $currentValue;
        }, 0);
        return $res;
    }

    public function monthlyEfficiencyData(Request $request)
    {
        // dd($request->all);
        $selectedMonth = $request->input('selectedMonth');
        if (!Carbon::parse($selectedMonth)->isValid()) {
            return response()->json(['error' => 'Invalid date selected.'], 400);
        }
        $startOfMonth = Carbon::parse($selectedMonth)->startOfMonth();
        $endOfMonth = Carbon::parse($selectedMonth)->endOfMonth();
        $monthlyData = [];
        $unitPermission = auth()->user()->unit_permissions();
        $unit = $request->unit_id ?? $unitPermission[0];
        $getPlanEff = $this->getEffDataFromPlan($unit,$startOfMonth,$endOfMonth);
        $planData = collect($getPlanEff)
                ->groupBy('plan_date', true)
                ->map(function ($group) {
                    return round($group->avg('plan_eff'),2);
                    // return [
                    //     'unit_id'     => $group->first()->unit_id,
                    //     'plan_date'   => $group->first()->plan_date,
                    //     'plan_target' => $group->sum('plan_target'),
                    //     'plan_eff'=> round($group->avg('plan_eff'),2),
                    // ];
                });
                // dd($planDateUnit);
        $smvJsonKeys = [1 => '$.mbm', 2 => '$.ceil', 3 => '$.aql'];
        $smvProdCase = collect($smvJsonKeys)->map(function ($key, $unit) {
            return "WHEN $unit THEN COALESCE(CAST(JSON_UNQUOTE(JSON_EXTRACT(s.unit_wise_production_smv, '$key')) AS DECIMAL(10,2)), 0)";
        })->implode(' ') . ' ELSE 0 END';
        $smvProdCaseSql = "CASE d.prod_unit_id $smvProdCase";
        $smvStlCase = collect($smvJsonKeys)->map(function ($key, $unit) {
            return "WHEN $unit THEN COALESCE(CAST(JSON_UNQUOTE(JSON_EXTRACT(s.unit_wise_stl_smv, '$key')) AS DECIMAL(10,2)), 0)";
        })->implode(' ') . ' ELSE 0 END';
        $smvStlCaseSql = "CASE d.prod_unit_id $smvStlCase";
        $productData = DB::table('pt_sewing_daily_line_targets as a')
                ->leftJoin('daily_productions as d', 'd.pt_daily_line_target_id', '=', 'a.id')
                ->leftJoin('mr_style as s', 's.stl_id', '=', 'd.stl_id')
                ->select(
                    'a.hr_line_id',
                    'a.hr_unit_id as prod_unit_id',
                    'a.production_date',
                    'a.total_man_hrs', 'a.number_worker', 'a.hour as plan_hour',
                    DB::raw("SUM(CASE WHEN d.status = 'Out' THEN d.prod_qty ELSE 0 END) as total_prod_qty"),
                    DB::raw("AVG(CASE WHEN d.status = 'Out' THEN $smvProdCaseSql ELSE 0 END) as production_smv"),
                    DB::raw("
                        CASE
                            WHEN SUM(CASE WHEN d.status = 'Out' THEN d.prod_qty ELSE 0 END) > 0
                            THEN
                                SUM(CASE WHEN d.status = 'Out' THEN d.prod_qty * ($smvProdCaseSql) ELSE 0 END)
                                / 60
                            ELSE 0
                        END as sah
                    "),
                    DB::raw('(a.mo+a.helper+a.iron_man) as actual_man_power'),
                    DB::raw("a.total_man_hrs / NULLIF(a.mo+a.helper+a.iron_man, 0) as avg_w_h"),
                    DB::raw('(plan_target) as plan_target'),
                    DB::raw("a.number_worker * COALESCE(a.hour, 0) as plan_man_w_h"),
                    DB::raw("AVG($smvProdCaseSql) as plan_smv"),
                    DB::raw("AVG(CASE WHEN $smvProdCaseSql > 0 THEN (plan_target * ($smvProdCaseSql)) / 60 ELSE NULL END) as plan_sah")
                )
                ->where('a.opr_id', 2)
                ->whereBetween('a.production_date', [$startOfMonth, $endOfMonth])
                ->where('a.hr_unit_id', $unit)
                ->where('a.hour', '>', 0)
                ->whereNotIn('a.hr_line_id', [406, 644, 645, 646])
                ->groupBy('a.id', 'a.hr_unit_id', 'a.production_date', 'a.total_man_hrs', 'a.number_worker')
                ->get();
        $achievedData = $productData->groupBy('production_date')->map(function($q){
            $totalManHrs = $q->sum('total_man_hrs');
            $totalSah = $q->sum('sah');
            return $totalManHrs > 0 ? round(($totalSah / $totalManHrs) * 100, 2) : 0;
        });

        // $efficiencyData = $this->_getEfficiencyData($unit, $startOfMonth);
        // $planData = $this->_getPlanData($unit, $startOfMonth);
        $currentDate = clone $startOfMonth;
        $todayDate = date('Y-m-d');
        while ($currentDate <= $endOfMonth) {
            $dayData = [];
             $day = $currentDate->format('j'); // Day without leading zero
            $suffix = $this->getDaySuffix($day);     // Get suffix like st, nd, rd, th
            $month = $currentDate->format('M'); // Short month like Jul
            $dayData['chart_date'] = $day . $suffix . '-' . $month;
            $dayData['date'] = $currentDate->toDateString();
             $dayData['target'] = $planData[$currentDate->toDateString()] ?? 0;
            if($todayDate > $currentDate->toDateString())
            {
                $dayData['achieved'] = $achievedData[$currentDate->toDateString()] ?? 0;
            }else{
                $dayData['achieved'] = 0;
            }


            $monthlyData[] = $dayData;
            $currentDate->addDay();
        }
        // dd($monthlyData);
        return response()->json($monthlyData);
    }
    private function getDaySuffix($day)
    {
        if (!in_array(($day % 100), [11, 12, 13])) {
            switch ($day % 10) {
                case 1:  return 'st';
                case 2:  return 'nd';
                case 3:  return 'rd';
            }
        }
        return 'th';
    }

    public function getEffDataFromPlan($unitId,$startDate,$endDate)
    {
        $data = DB::table('line_loading_plan_edge as llpe')
            ->select(
                // 'llpe.line',
                'llpe.unit_id',
                'llte.plan_date',
                DB::raw('SUM(plan_target) as plan_target'),
                DB::raw('AVG(plan_eff) as plan_eff'),

                DB::raw('CONCAT_WS("_", llpe.unit_id, llte.plan_date) as unit_date')
            )
            ->leftJoin('line_loading_target_edge as llte', 'llpe.id', '=', 'llte.line_loading_id')
            ->where('llpe.unit_id', $unitId)
            ->whereBetween('llte.plan_date', [$startDate, $endDate])
            ->whereNotIn('llpe.line_id', [406, 644, 645, 646])
            ->groupBy('llpe.unit_id', 'llte.plan_date', 'llpe.line_id')
            ->get();
        return $data;
    }



    private function _getEfficiencyData($unit_id, $production_date)
    {
        $startOfTheMonth = Carbon::parse($production_date)->startOfMonth()->format('Y-m-d');
        $endOfTheMonth = Carbon::parse($production_date)->endOfMonth()->format('Y-m-d');

        $query = DB::table('pt_sewing_daily_line_targets as a')
                    ->join('daily_productions as d', 'a.id', 'd.pt_daily_line_target_id')
                    ->leftJoin('hr_floor as b', 'a.hr_floor_id', 'b.hr_floor_id')
                    ->leftJoin('hr_line as c', 'a.hr_line_id', 'c.hr_line_id')
                    ->leftJoin('mr_style as e', 'd.stl_id', 'e.stl_id')
                    ->leftJoin('mr_product_type as f', 'e.prd_type_id', 'f.prd_type_id')
                    ->leftJoin('mr_stl_bom_other_costing as g', 'e.stl_id', 'g.mr_style_stl_id')
                    ->leftJoin('mr_order_entry as h', 'd.order_id', 'h.order_id')
                    ->leftJoin('mr_purchase_order as i', 'd.po_id', 'i.po_id')
                    ->select('a.*',
                    'b.hr_floor_name',
                    'c.hr_line_name',
                    'e.stl_no',
                    'e.mr_buyer_b_id',
                    'f.prd_type_name',
                    'e.stl_smv',
                    'e.production_smv',
                    'g.cm',
                    'h.order_code',
                    'd.order_id',
                    'd.status as d_p_status',
                    'd.prod_qty as d_p_prod_qty',
                    'd.po_id',
                    'i.po_no',
                    'd.clr_id',
                    'd.mr_operation_type_id',
                    'd.prod_date as d_prod_date',
                    'd.stl_id',
                    'a.hr_line_id',
                    DB::raw("CONCAT_WS('-',a.hr_line_id, d.hr_unit_id) as group_key"))
                    ->where('d.mr_operation_type_id', Line::OPR_SEWING)
                    ->where('d.prod_qty', '>', '0')
                    ->where('a.hr_unit_id', $unit_id)
                    ->where('c.hr_line_id', '<>', Line::TC_LINE_ID)
                    ->whereBetween('a.production_date', [$startOfTheMonth, $endOfTheMonth])
                    ->orderBy('c.serial', 'ASC')
                    ->get();

        $query = $query->groupBy('production_date');

        $monthlyData = [];
        $query->map(function($value, $date) use (&$monthlyData) {
            $lineWiseGrp = $value->groupBy('hr_line_name');

            $totalSah = 0;
            $totalManHours = 0;
            $lineWiseGrp->map(function($lineScope) use (&$totalSah, &$totalManHours) {
                // LINE SCOPE
                if ((int)$lineScope->first()->hr_line_id != Line::TC_LINE_ID) {
                    $lineScope->map(function ($poScope) use (&$totalSah) {
                        if ($poScope->d_p_status == 'Out') {
                            $totalSah += (float)$poScope->total_man_hrs > 0 ? ((float)$poScope->production_smv * (float)$poScope->d_p_prod_qty) / 60 : 0;
                        }
                    });
                    $totalManHours += (float)$lineScope->first()->total_man_hrs;
                }
            });
            $efficiency = $totalManHours > 0 ? $totalSah / $totalManHours * 100 : 0.0;

            $monthlyData[$date] = number_format($efficiency, 2, '.', ',');
        });

        return $monthlyData;
    }

    private function _getPlanData($unit_id, $production_date)
    {
        $startOfTheMonth = Carbon::parse($production_date)->startOfMonth()->format('Y-m-d');
        $endOfTheMonth = Carbon::parse($production_date)->endOfMonth()->format('Y-m-d');
        $monthYear = Carbon::parse($production_date)->format('Y-m');

        return DB::table('line_loading_plan as llp')
                    ->select(DB::raw("AVG(llp.plan_eff) as avg"), "llt.plan_date", "llt.plan_target")
                    ->join('line_loading_target as llt', 'llp.id', 'llt.line_loading_id')
                    ->where('llp.unit_id', $unit_id)
                    ->whereBetween('llt.plan_date', [$startOfTheMonth, $endOfTheMonth])
                    ->where('llp.plan_month_year', $monthYear)
                    ->groupBy('llt.plan_date')
                    ->get()->keyBy('plan_date');
    }
}
