<?php

namespace App\Http\Controllers\Hr;

use App\Http\Controllers\Controller;
use App\Repository\Hr\AttendanceRepository;
use App\Repository\Hr\EmployeeRepository;
use App\Services\BaseService;
use Rap2hpoutre\FastExcel\FastExcel;
use Carbon\CarbonPeriod;
use Carbon\Carbon;
use DB;
use Illuminate\Http\Request;

class DashboardReportController extends Controller
{
    protected $attendanceRepository;
    protected $employeeRepository;
    protected $response;

    public function __construct(BaseService $response, AttendanceRepository $attendanceRepository, EmployeeRepository $employeeRepository)
    {
        ini_set('zlib.output_compression', 1);
        $this->response = $response;
        $this->attendanceRepository = $attendanceRepository;
        $this->employeeRepository = $employeeRepository;
    }

    public function index(Request $request)
    {
        // dd($request->all());
        $data['request'] = $request->all();
        if(isset($request->unit) && $request->unit != null) {
            $unitList = explode(',', $request->unit);
        }else {
            $unitList = [1,2,3,8,10,20];
        }
        $data['request']['hourly_report'] = false;
        if(isset($request->hourly_report) && $request->hourly_report == 'yes'){
            $data['request']['hourly_report'] = true;
        }
        
        $query = DB::table('hr_unit')
            ->select(
                'hr_unit_id as id', 
                // 'hr_unit_short_name as name'
                DB::raw("CASE WHEN hr_unit_short_name = 'CEW-1' THEN 'CEW' ELSE hr_unit_short_name END as name")
            )
            ->whereIn('hr_unit_id', $unitList);

        if (!isset($request->source) || $request->source !== 'mail') {
            // check use login
            if (!auth()->check()) {
                return redirect()->guest(route('login'));
            }
            $query->whereIn('hr_unit_id', auth()->user()->unit_permissions());
            $data['request']['hourly_report'] = auth()->user()->can('Group Hourly Production');
        }
        $data['request']['unit_list'] = $query->get();
        if (in_array(12, auth()->user()->location_permissions())) {
            $data['request']['unit_list']->push([
                'id' => -1,
                'name' => 'HO'
            ]);
        }
        $data['request']['units'] = collect($data['request']['unit_list'])->keyBy('id');
        $data['request']['salary_access'] = check_permission('Salary Report');

        return view('reports.index', $data);
    }

    public function summaryData(Request $request)
    {
        // dd($request->all());
        $data['type'] = 'error';
        try {
            $date = date('Y-m-d', strtotime($request->report_date));
            $salaryMonth = date('m', strtotime($request->report_date));
            $year = date('Y', strtotime($request->report_date));
            $startDate = date('Y-m-01', strtotime($request->report_date));
            $endDate = $date;
            $params['unit'] = $request->unit;
            $units     = $request->unit;

            $employees = DB::table('hr_as_basic_info as b')
                ->select([
                    'b.as_id',
                    'b.as_ot',
                    'b.associate_id',
                    'b.as_name',
                    'b.as_gender as gender',
                    'b.as_designation_id',
                    'b.new_department_id',
                    'b.new_section_id',
                    'b.new_subsection_id',
                    'b.as_location',
                    'b.as_shift_id',
                    'b.as_line_id',
                    'b.as_floor_id',
                    DB::raw("CASE WHEN b.as_unit_id IN (1,4,5) THEN 1 ELSE b.as_unit_id END as unit_id"),
                    DB::raw('COALESCE(ben.ben_current_salary,0) as gross'),
                    DB::raw('COALESCE(ben.ben_basic,0) as basic'),
                ])
                ->leftJoin('hr_benefits as ben', 'b.associate_id', '=', 'ben.ben_as_id')
                ->whereIn('b.as_unit_id', $units)
                ->where('b.as_doj', '<=', $date)
                // ->whereNotIn('b.as_location', [12,13])
                ->where(function ($q) use ($date) {
                    $q->where('b.as_status', 1)
                      ->orWhere(function ($q) use ($date) {
                          $q->whereIn('b.as_status',[2,3,4,5,6,7,8])
                            ->where('b.as_status_date', '>', $date);
                      });
                })
                ->get()
                ->keyBy('as_id');
            $associateIds = $employees->pluck('associate_id')->toArray();

            $holidayOT = $this->getDashHolidays($date, $employees, $associateIds);
            // get leave by associate_id
            $leave = $this->attendanceRepository->getLeave($date)->toArray();
            $leaveWithKey = $leave;
            if(count($leave) > 0) {
                $leave = array_combine($leave, $leaveWithKey);
            }

            $attendance = collect();

            if (in_array(1, $units)) {
                $attendance = $attendance->merge(
                    $this->getAttendanceData('hr_attendance_mbm', $startDate, $date, 1)['att'] ?? []
                );
            }
            if (in_array(2, $units)) {
                $attendance = $attendance->merge(
                    $this->getAttendanceData('hr_attendance_ceil', $startDate, $date, 2)['att'] ?? []
                );
            }
            if (in_array(3, $units)) {
                $attendance = $attendance->merge(
                    $this->getAttendanceData('hr_attendance_aql', $startDate, $date, 3)['att'] ?? []
                );
            }
            if (in_array(8, $units)) {
                $attendance = $attendance->merge(
                    $this->getAttendanceData('hr_attendance_cew', $startDate, $date, 8)['att'] ?? []
                );
            }
            if (!in_array(10, [1,2,3,8])) {
                $attendance = $attendance->merge(
                    $this->getAttendanceData('hr_attendance', $startDate, $date)['att'] ?? []
                );
            }
            $attendance = $attendance->keyBy('as_id');
            // dd($attendance);
            $getUnit = collect(unit_by_id())->pluck('hr_unit_short_name', 'hr_unit_id')->put(-1, 'HO');

            $departments = DB::table('hr_department_new')
                ->select('sequence', 'hr_department_name', 'hr_department_id')
                ->get()
                ->keyBy('hr_department_id');
                // ->pluck('hr_department_name', 'hr_department_id');
            $sections = DB::table('hr_section_new')
                ->pluck('hr_section_name', 'hr_section_id');
            $subSections = DB::table('hr_subsection_new')
                ->pluck('hr_subsection_name', 'hr_subsection_id');
            $getLocation = collect(location_by_id())->pluck('hr_location_name', 'hr_location_id');
            // get Shift
            $getShift = DB::table('hr_shift')
                ->pluck('hr_shift_night_flag', 'hr_shift_name');
            $day = date('j', strtotime($date));
            $month = date('n', strtotime($date));
            $year = date('Y', strtotime($date));
            // dd($day);
            $roasterShift = DB::table('hr_shift_roaster')
                ->select('shift_roaster_user_id as as_id', 'day_'.$day.' as shift')
                ->whereNoTNull('day_'.$day)
                ->where('shift_roaster_year', $year)
                ->where('shift_roaster_month', $month)
                ->get()
                ->keyBy('as_id');

            $today = date('Y-m-d');
            $hour = date('H');
            $nightAllow = 0;
            if($date == $today && $hour < '22') {
                $nightAllow = 1;
            }
            $getFloor = collect(floor_by_id())->pluck('hr_floor_name', 'hr_floor_id');
            $getLine = collect(line_by_id())->pluck('hr_line_name', 'hr_line_id');
            $getDesignation = collect(designation_by_id())->pluck('hr_designation_name', 'hr_designation_id');
            $employees->transform(function ($emp) use (
                    $attendance,
                    $leave,
                    $holidayOT,
                    $departments,
                    $sections,
                    $subSections,
                    $getLocation,$roasterShift, $getShift, $nightAllow, $getFloor, $getLine, $getDesignation, $date
                ) {
                    // set unit customize
                    if(in_array($emp->as_location, [12,13])) {
                        $emp->unit_id = -1;
                    }
                    $att = $attendance[$emp->as_id] ?? null;
                    $emp->att_status = 'n';
                    $emp->ot_hour = 0;
                    $emp->working_hour = 0;
                    // shift
                    $emp->shift = $emp->as_shift_id;
                    if(isset($roasterShift[$emp->as_id]) && !empty($roasterShift[$emp->as_id]->shift)) {
                        $emp->shift = $roasterShift[$emp->as_id]->shift;
                    }
                    // dd($getShift);
                    $emp->shift_flag = $getShift[$emp->shift]??0;
                    $emp->shift_category = $emp->shift_flag;
                    if($nightAllow == 0) {
                        $emp->shift_flag = 0;
                    }
                    if ($att) {
                        $emp->att_status    = 'p';
                        $emp->ot_hour       = $att->ot_hour ?? 0;
                        $emp->working_hour  = $att->working_hour ?? 0;
                    } elseif (isset($leave[$emp->associate_id])) {
                        $emp->att_status = 'l';
                        $emp->ot_hour = 0;
                        $emp->working_hour = 0;
                    } elseif (
                        isset($holidayOT['ot'][$emp->associate_id]) ||
                        isset($holidayOT['holiday'][$emp->associate_id])
                    ) {
                        $emp->att_status = 'h';
                        $emp->ot_hour = 0;
                        $emp->working_hour = 0;
                    } else {
                        if($emp->shift_flag == 0) {
                            $emp->att_status = 'a';
                        }
                    }

                    $emp->ot_amount = $emp->ot_hour
                        ? $emp->ot_hour * (($emp->basic / 208) * 2)
                        : 0;
                    $emp->designation = isset($getDesignation[$emp->as_designation_id])?($getDesignation[$emp->as_designation_id] ?? '(Blank)'):'(Blank)';
                    $emp->department = isset($departments[$emp->new_department_id])?($departments[$emp->new_department_id]->hr_department_name ?? '(Blank)'):'(Blank)';
                    $emp->section    = $sections[$emp->new_section_id] ?? null;
                    $emp->subsection = $subSections[$emp->new_subsection_id] ?? null;
                    $emp->location   = $getLocation[$emp->as_location] ?? null;
                    // operator employee for mmr
                    $emp->is_operator = 0;
                    if(in_array($emp->new_department_id, [75, 76, 77]) && in_array($emp->as_designation_id, [298, 374, 398])) {
                        $emp->is_operator = 1;
                    } 
                    /*if(in_array($emp->new_department_id, [76, 77]) && in_array($emp->new_section_id, [16])) {
                        $emp->is_operator = 1;
                    } elseif(in_array($emp->new_department_id, [76]) && in_array($emp->new_section_id, [20])) {
                        $emp->is_operator = 1;
                    } elseif(in_array($emp->new_department_id, [76]) && in_array($emp->new_section_id, [17])) {
                        $emp->is_operator = 1;
                    } elseif(in_array($emp->new_department_id, [76]) && in_array($emp->new_section_id, [21]) && in_array($emp->new_subsection_id, [52,54])) {
                        $emp->is_operator = 1;
                    }*/
                    $lineCategory = 'Others';
                    if($emp->is_operator == 1) {
                        $lineCategory = 'Operator';
                    } elseif($emp->new_section_id == 19) {
                        $lineCategory = 'Assistant';
                    } elseif(in_array($emp->new_section_id, [18, 23])) {
                        $lineCategory = 'IRON';
                    } elseif(in_array($emp->new_section_id, [36, 35])) {
                        $lineCategory = 'Quality';
                    }
                    $emp->line_category = $lineCategory;
                    $emp->date = $date;
                    return $emp;
                });
            // perpetrate 
            $unitWise = $employees->sortBy('unit_id')->groupBy('unit_id');

            /*$ceilEmp= collect($employees)->where('unit_id',2);
            $execlEm = [];
            // dd($ceilEmp[107]);
            $operEmp = collect($ceilEmp)->where('is_operator',1)->where('att_status','p');
            foreach ($operEmp as $emp) {
                $execlEm[] = [
                    'Unit' => 'CEIL',
                    'Location' => $emp->location,
                    'ID' => $emp->associate_id,
                    'Name' => $emp->as_name,
                    'OT Status' => $emp->as_ot==1?'OT':'Non-OT',
                    'Gender' => $emp->gender,
                    'Designation' => $emp->designation,
                    'Department' => $emp->department,
                    'Section' => $emp->section,
                    'Sub-Section' => $emp->subsection,
                ];
            }
            // dd($execlEm);
            return (new FastExcel(($execlEm)))->download('present-operator.xlsx');*/
            /*$sewopr= collect($ceilEmp)->whereIn('new_department_id',[76])->where('new_section_id', 16)->count();
            $finiopr= collect($ceilEmp)->whereIn('new_department_id',[77])->where('new_section_id', 16)->count();
            $revitOpr= collect($ceilEmp)->whereIn('new_department_id',[76])->where('new_section_id', 17)->count();
            $cpuOpr= collect($ceilEmp)->whereIn('new_department_id',[76])->where('new_section_id', 20)->count();
            $embOpr= collect($ceilEmp)->whereIn('new_department_id',[76])->where('new_section_id', 21)->whereIn('new_subsection_id',[52,54])->count();
            dd($sewopr, $finiopr, $revitOpr, $cpuOpr, $embOpr);
            dd(collect($unitWise[2])->where('is_operator', 1)->count());*/

            $getBudget = DB::table('hr_budget_master as bm')
            ->selectRaw('
                bm.unit_id,
                bd.department_id,bd.section_id,bd.sub_section_id,bd.ot_emp,bd.non_ot_emp,
                (bd.ot_emp + bd.non_ot_emp) as total_emp,
                CONCAT_WS("-", bm.unit_id, bd.department_id) as department_budget_key,
                CONCAT_WS("-", bm.unit_id, bd.department_id, bd.section_id) as section_budget_key,
                CONCAT_WS("-", bm.unit_id, bd.department_id, bd.section_id, bd.sub_section_id) as subsection_budget_key
            ')
            ->leftJoin('hr_budget_details as bd', 'bm.id', '=', 'bd.budget_id')
            ->whereNull('bm.end_date')
            ->whereIn('bm.unit_id', $units)
            ->get();

            $collectionBudet = collect($getBudget);

            $empMaternity = DB::table('hr_as_basic_info')
                ->select(
                    DB::raw("CASE 
                        WHEN as_location IN (12, 13) THEN '-1' 
                        ELSE CAST(as_unit_id AS CHAR) 
                    END as as_unit_id"),
                    DB::raw('COUNT(*) as maternity')
                )
                ->where('as_status', 6)
                ->groupBy('as_unit_id')
                ->pluck('maternity', 'as_unit_id');
            // dd($empMaternity);
            // reusable function
            $sumData = fn($group) => $group->map(fn($u) => [
                'total_ot_emp' => $u->sum('ot_emp'),
                'total_non_ot_emp' => $u->sum('non_ot_emp'),
                'total_emp' => $u->sum('total_emp'),
            ]);

            // all groupings in one place
            $budgets = [
                'unit'        => $sumData($collectionBudet->groupBy('unit_id')),
                'department'  => $sumData($collectionBudet->groupBy('department_budget_key')),
                'section'     => $sumData($collectionBudet->groupBy('section_budget_key')),
                'subsection'  => $sumData($collectionBudet->groupBy('subsection_budget_key')),
            ];

            $unitWiseGender = $unitWise->map(fn ($u) => $u->countBy('gender'));
            $unitWiseOtNonOt = $unitWise->map(fn ($u) => $u->countBy('as_ot'));
            
            $unitWiseLocation = $unitWise->map(function($q){
                return $q->groupBy('as_location')->map(function ($l, $lk) {
                    return [
                        'id' => $lk??'(Blank)',
                        'name' => $l->first()->location??'(Blank)',
                        'count' => $l->count()
                    ];
                });
            });
            // dd($unitWiseLocation);
            $unitWiseDepartment = $unitWise->map(function ($u) {
                return $u->groupBy('new_department_id')->map(function ($d, $dk) {
                    return [
                        'id' => $dk??0,
                        'name'  => $d->first()->department??'(Blank)',
                        'count'=> $d->count(),
                        'salary' => $d->sum('gross'),
                        'ot_count' => $d->where('as_ot', 1)->count(),
                        'non_ot_count' => $d->where('as_ot', 0)->count(),
                    ];
                });
            });
            // dd($unitWiseDepartment);

            $unitWiseEmp = $unitWise->map(function($u, $uk)use($budgets, $empMaternity){
                $absent = $u->where('att_status','a')->count();
                $operatorAbsent = $u->where('is_operator', 1)->where('att_status','a')->count();
                $totalOperator = $u->where('is_operator', 1)->count();
                $totalPresentOperator = $u->where('att_status','p')->where('is_operator', 1)->count();
                $totalPresent = $u->where('att_status','p')->count();
                $totalMmrPresent = $u->whereNotIn('as_location', [12,13])->where('att_status','p')->count();
                $totalMmrOnRoll = $u->whereNotIn('as_location', [12,13])->count();
                $absentList = $u
                    ->where('att_status', 'a')
                    ->map(function ($item) {
                        return collect($item)->only([
                            'as_doj',
                            'as_floor_id',
                            'as_id',
                            'as_line_id',
                            'as_location',
                            'as_status',
                            'as_status_date',
                            'associate_id',
                            'date',
                            'is_operator',
                            'line_category',
                            'new_department_id',
                            'new_section_id',
                            'new_subsection_id',
                            'shift_roaster_status'
                        ])->merge([
                            'as_unit_id' => $item->unit_id
                        ]);
                    })
                    ->values();

                $total = $u->count();
                $maternityEmp = $empMaternity[$uk]??0;
                return [
                    'employees'       => $total,
                    'operator'        => $totalOperator,
                    'present_operator'=> $totalPresentOperator,
                    'budget'          => !empty($budgets['unit']) && !empty($budgets['unit'][$uk])?($budgets['unit'][$uk]['total_emp']??0):0,
                    'maternity'       => $maternityEmp,
                    'total_salary'    => $u->sum('gross'),
                    'present_salary'  => $u->where('att_status','!=','a')->sum('gross'),
                    'absent_salary'   => $u->where('att_status','a')->sum('gross'),
                    'present'         => $totalPresent,
                    'total_absent'    => $u->whereIn('att_status',['a', 'n'])->count(),
                    'night_absent'    => $u->whereIn('att_status',['n'])->count(),
                    'absent'          => $absent,
                    'operator_absent' => $operatorAbsent,
                    'leave_holiday'   => $u->whereIn('att_status',['l', 'h'])->count(),
                    'absent_percent'  => $absent > 0 & $total > 0?round(($absent / $total) * 100, 2):0,
                    'onroll_mmr'      => $totalOperator > 0 & $total > 0?round($total/$totalOperator, 2):0,
                    'present_mmr'     => $totalPresentOperator > 0 & $totalOperator > 0?round($totalPresentOperator/$totalOperator, 2):0,
                    'total_mmr_present' => $totalMmrPresent,
                    'total_mmr_onroll' => $totalMmrOnRoll,
                    'total_mmr_emp'    => ($totalMmrOnRoll + $maternityEmp),
                    'operator_absent_percent'  => $operatorAbsent > 0 & $total > 0?round(($operatorAbsent / $total) * 100, 2):0,
                    'absent_list'    => $absentList
                ];
            });
            // dd($unitWiseEmp);
            // salary part
            $getSalary = DB::table('hr_monthly_salary as s')
                ->select('as_id', 'gross', 'total_payable', 'partial_amount', 'tiffin_adjust', 'dinner_adjust', 'iftar_adjust', 'night_adjust', 'attendance_bonus', 'incentive_adjust', 'salary_payable',
                    DB::raw('round(ot_hour * ot_rate,2) AS ot_amount'),
                    DB::raw('round(tiffin_adjust+dinner_adjust+iftar_adjust+night_adjust) AS other_amount'),
                    DB::raw("CASE WHEN location_id IN (12,13) THEN '-1' ELSE unit_id END as unit_id"),
                    // 'unit_id'
                )
                // ->leftJoin('hr_salary_add_deduct as d', 's.as_id', 'd.associate_id')
                ->whereIn('s.unit_id', $units)
                ->where('s.month', $salaryMonth)
                ->where('s.year', $year)
                ->where('s.emp_status', 1)
                ->get();

            $getSalary = collect($getSalary)->groupBy('unit_id', true)
                ->map(function($q){
                    return [
                        'total_payable' => $q->sum('total_payable'),
                        'salary_payable' => $q->sum('salary_payable'),
                        'attendance_bonus' => $q->sum('attendance_bonus'),
                        'incentive_adjust' => $q->sum('incentive_adjust'),
                        'advance_payment' => $q->sum('partial_amount'),
                        'ot_amount' => $q->sum('ot_amount'),
                        'other_amount' => $q->sum('other_amount'),
                    ];
                });
            // dd($getSalary);
            // ot nonot summary
            /*$getAttSummary = $unitWise->map(function ($otNonOtWise) {
                return $otNonOtWise->groupBy('as_ot')->map(function ($otNonOtData, $otNonOtKey) {
                    return [
                        'name' => $otNonOtKey == 1 ? 'OT' : 'Non-OT',

                        'data' => $otNonOtData->groupBy('shift_category')->map(function ($shiftWise, $shiftKey) {

                            $emp = $shiftWise->count();

                            // Count statuses in one pass
                            $statusCounts = $shiftWise->countBy('att_status');

                            $present      = $statusCounts['p'] ?? 0;
                            $absent       = $statusCounts['a'] ?? 0;
                            $nightAbsent  = $statusCounts['n'] ?? 0;
                            $leave        = $statusCounts['l'] ?? 0;
                            $holiday      = $statusCounts['h'] ?? 0;

                            $absent_pct = $emp > 0 ? ($absent * 100) / $emp : 0;

                            return [
                                'shift'        => $shiftKey == 1 ? 'Night' : 'Day',
                                'emp'          => $emp,
                                'present'      => $present,
                                'absent'       => $absent,
                                'night_absent' => $nightAbsent,
                                'holiday'      => $holiday,
                                'leave'        => $leave,
                                'absent_pct'   => number_format($absent_pct, 2)
                            ];

                        })->values()
                    ];

                })->values();

            });*/
            $getAttSummary = $unitWise->map(function ($unitData) {

                // Initialize summaries
                $summary = [
                    'ot' => ['emp'=>0,'present'=>0,'absent'=>0,'holiday'=>0,'leave'=>0,'night_absent'=>0],
                    'non_ot' => ['emp'=>0,'present'=>0,'absent'=>0,'holiday'=>0,'leave'=>0,'night_absent'=>0],
                    'day' => ['emp'=>0,'present'=>0,'absent'=>0,'holiday'=>0,'leave'=>0,'night_absent'=>0],
                    'night' => ['emp'=>0,'present'=>0,'absent'=>0,'holiday'=>0,'leave'=>0,'night_absent'=>0],
                ];

                $groups = $unitData->groupBy('as_ot')->map(function ($otNonOtData, $otKey) use (&$summary) {

                    $groupName = $otKey == 1 ? 'OT' : 'Non-OT';
                    $keyName = $otKey == 1 ? 'ot' : 'non_ot';

                    return [
                        'name' => $groupName,
                        'keyid' => $otKey,
                        'keyval' => $keyName,
                        'data' => $otNonOtData->groupBy('shift_category')->map(function ($shiftWise, $shiftKey) use (&$summary, $otKey) {

                            $emp = $shiftWise->count();
                            $statusCounts = $shiftWise->countBy('att_status');

                            $present      = $statusCounts['p'] ?? 0;
                            $absent       = $statusCounts['a'] ?? 0;
                            $nightAbsent  = $statusCounts['n'] ?? 0;
                            $leave        = $statusCounts['l'] ?? 0;
                            $holiday      = $statusCounts['h'] ?? 0;

                            $absent_pct = $emp > 0 ? ($absent * 100) / $emp : 0;

                            // OT / NON-OT summary
                            $typeKey = $otKey == 1 ? 'ot' : 'non_ot';

                            $summary[$typeKey]['emp'] += $emp;
                            $summary[$typeKey]['present'] += $present;
                            $summary[$typeKey]['absent'] += $absent;
                            $summary[$typeKey]['holiday'] += $holiday;
                            $summary[$typeKey]['leave'] += $leave;
                            $summary[$typeKey]['night_absent'] += $nightAbsent;

                            // DAY / NIGHT summary
                            $shiftType = $shiftKey == 1 ? 'night' : 'day';

                            $summary[$shiftType]['emp'] += $emp;
                            $summary[$shiftType]['present'] += $present;
                            $summary[$shiftType]['absent'] += $absent;
                            $summary[$shiftType]['holiday'] += $holiday;
                            $summary[$shiftType]['leave'] += $leave;
                            $summary[$shiftType]['night_absent'] += $nightAbsent;

                            return [
                                'shift'        => $shiftKey == 1 ? 'Night' : 'Day',
                                'shiftid'      => $shiftKey,
                                'emp'          => $emp,
                                'present'      => $present,
                                'absent'       => $absent,
                                'night_absent' => $nightAbsent,
                                'holiday'      => $holiday,
                                'leave'        => $leave,
                                'absent_pct'   => number_format($absent_pct, 2)
                            ];

                        })->values()
                    ];

                })->values();
                return [
                    'details' => $groups,
                    'summary' => $summary,
                    'data' => $unitData
                ];

            });
            // dd($getAttSummary);
            // department summary
            /*$getDepartmentSummary = $unitWise->map(function ($unitRows, $unitId)
                use ($getUnit, $departments, $sections, $subSections, $budgets) {

                $unitRowspan = 0;

                $departmentData = $unitRows
                    ->groupBy('new_department_id')
                    ->map(function ($deptRows, $deptId)
                        use ($departments, $sections, $subSections, &$unitRowspan, $unitId, $budgets) {

                        $deptRowspan = 0;

                        $sectionData = $deptRows
                            ->groupBy('new_section_id')
                            ->map(function ($secRows, $secId)
                                use ($sections, $subSections, $deptId, &$deptRowspan, $unitId, $budgets) {

                                $subSectionData = $secRows
                                    ->groupBy('new_subsection_id')
                                    ->map(function ($subRows, $subId) use ($subSections, $unitId, $deptId, $secId, $budgets) {
                                        // dd($subRows, $subId, $subSections);
                                        $count = $subRows->count();

                                        $subRowsCollect = collect($subRows);
                                        $ot = $subRowsCollect->where('as_ot', 1)->count();
                                        $non_ot = $subRowsCollect->where('as_ot', '!=', 1)->count();
                                        $present = $subRowsCollect->where('att_status', 'p')->count();
                                        $absent = $subRowsCollect->where('att_status', 'a')->count();
                                        $nightAbsent = $subRowsCollect->where('att_status', 'n')->count();
                                        $leave = $subRowsCollect->whereIn('att_status', ['l', 'h'])->count();
                                        $salary = $subRowsCollect->sum('gross');
                                        $absent_salary = $subRowsCollect->where('att_status', 'a')->sum('gross');
                                        $absent_pct = ($absent*100)/$count;
                                        $budget = !empty($budgets['subsection'])?([$unitId.'-'.$deptId.'-'.$secId.'-'.$subId]??[]):[];

                                        $subSectionData = (object)[
                                            'subsection_id'   => $subId,
                                            'name'            => ($subSections[$subId] ?? '(Blank)'),
                                            'subsection_name' =>
                                                ($subSections[$subId] ?? '(Blank)') . " ({$count})",
                                            'employee'        => $count,
                                            'rowspan'         => 1,

                                            //new 
                                            'ot' => $ot,
                                            'nonot' => $non_ot,
                                            'salary' => $salary,
                                            'present' => $present,
                                            'absent' => $absent,
                                            'night_absent' => $nightAbsent,
                                            'holiday_leave' => $leave,
                                            'absent_pct' => number_format($absent_pct, 2),
                                            'absent_salary' => $absent_salary,
                                            'total_budget' => $budget['total_emp']??0,
                                            'total_ot_budget' => $budget['total_ot_emp']??0,
                                            'total_non_ot_budget' => $budget['total_non_ot_emp']??0,
                                        ];
                                        $subSectionData->is_operator = 0;
                                        if(in_array($deptId, [76, 77]) && in_array($secId, [16])) {
                                            $subSectionData->is_operator = 1;
                                        } elseif(in_array($deptId, [76]) && in_array($secId, [20])) {
                                            $subSectionData->is_operator = 1;
                                        } elseif(in_array($deptId, [76]) && in_array($secId, [17])) {
                                            $subSectionData->is_operator = 1;
                                        } elseif(in_array($deptId, [76]) && in_array($secId, [21]) && in_array($subId, [52,54])) {
                                            $subSectionData->is_operator = 1;
                                        }
                                        return $subSectionData;
                                    })
                                    ->values();

                                $sectionCount   = $secRows->count();
                                $sectionRowspan = $subSectionData->count();
                                $deptRowspan   += $sectionRowspan;

                                return (object)[
                                    'section_id'   => $secId,
                                    'name'         => ($sections[$secId] ?? '(Blank)'),
                                    'section_name' =>
                                        ($sections[$secId] ?? '(Blank)') . " ({$sectionCount})",
                                    'rowspan'      => $sectionRowspan,
                                    'employee'     => $sectionCount,
                                    'data'         => $subSectionData
                                ];
                            })
                            ->values();

                        $departmentCount = $deptRows->count();
                        $unitRowspan    += $deptRowspan;
                        $newDepartmentName = isset($departments[$deptId])?($departments[$deptId]->hr_department_name ?? '(Blank)'):'(Blank)';
                        return (object)[
                            'department_id'   => $deptId,
                            'name'            => $newDepartmentName,
                            'department_name' =>
                                $newDepartmentName . " ({$departmentCount})",
                            'rowspan'         => $deptRowspan,
                            'employee'        => $departmentCount,
                            'data'            => $sectionData,
                            'serial'          => isset($departments[$deptId])?($departments[$deptId]->sequence ?? 100):100
                        ];
                    })
                    ->sortBy('serial')->values();
                $unitCount = $unitRows->count();

                return (object)[
                    'unit_id'   => $unitId,
                    'name'      => ($getUnit[$unitId] ?? '(Blank)'),
                    'unit_name' =>
                        ($getUnit[$unitId] ?? '(Blank)') . " ({$unitCount})",
                    'rowspan'   => $unitRowspan,
                    'employee'  => $unitCount,
                    'data'      => $departmentData
                ];
            });*/
            $getBudgetValue = function($type, $key) use ($budgets) {
                return $budgets[$type][$key] ?? [
                    'total_emp' => 0,
                    'total_ot_emp' => 0,
                    'total_non_ot_emp' => 0,
                ];
            };

            // reusable OT/NON-OT calculator
            $getOtNonOt = function($rows) {
                $collection = collect($rows);
                $ot = $collection->sum(fn($r) => $r->as_ot == 1 ? 1 : 0);

                return [
                    'ot' => $ot,
                    'nonot' => $collection->count() - $ot
                ];
            };

            $getDepartmentSummary = $unitWise->map(function ($unitRows, $unitId)
            use ($getUnit, $departments, $sections, $subSections, $budgets, $getBudgetValue, $getOtNonOt) {

                $unitRowspan = 0;

                // Unit stats
                $unitStats = $getOtNonOt($unitRows);
                $unitBudget = $getBudgetValue('unit', $unitId);
                $departmentData = $unitRows
                    ->groupBy('new_department_id')
                    ->map(function ($deptRows, $deptId)
                    use ($departments, $sections, $subSections, &$unitRowspan, $unitId, $getBudgetValue, $getOtNonOt) {

                        $deptRowspan = 0;

                        // Department stats
                        $deptStats = $getOtNonOt($deptRows);
                        $deptKey = $unitId.'-'.$deptId;
                        $deptBudget = $getBudgetValue('department', $deptKey);

                        $sectionData = $deptRows
                            ->groupBy('new_section_id')
                            ->map(function ($secRows, $secId)
                            use ($sections, $subSections, $deptId, &$deptRowspan, $unitId, $getBudgetValue, $getOtNonOt) {

                                // Section stats
                                $secStats = $getOtNonOt($secRows);
                                $secKey = $unitId.'-'.$deptId.'-'.$secId;
                                $secBudget = $getBudgetValue('section', $secKey);

                                $subSectionData = $secRows
                                    ->groupBy('new_subsection_id')
                                    ->map(function ($subRows, $subId)
                                    use ($subSections, $unitId, $deptId, $secId, $getBudgetValue, $getOtNonOt) {

                                        $count = $subRows->count();
                                        $subRowsCollect = collect($subRows);

                                        // Subsection stats
                                        $stats = $getOtNonOt($subRows);

                                        $present = $subRowsCollect->where('att_status', 'p')->count();
                                        $absent = $subRowsCollect->where('att_status', 'a')->count();
                                        $nightAbsent = $subRowsCollect->where('att_status', 'n')->count();
                                        $leave = $subRowsCollect->whereIn('att_status', ['l', 'h'])->count();

                                        $salary = $subRowsCollect->sum('gross');
                                        $absent_salary = $subRowsCollect->where('att_status', 'a')->sum('gross');
                                        $absent_pct = $count > 0 ? ($absent * 100) / $count : 0;

                                        // Subsection budget
                                        $key = $unitId.'-'.$deptId.'-'.$secId.'-'.$subId;
                                        $budget = $getBudgetValue('subsection', $key);

                                        $data = (object)[
                                            'subsection_id'   => $subId,
                                            'name'            => ($subSections[$subId] ?? '(Blank)'),
                                            'subsection_name' => ($subSections[$subId] ?? '(Blank)') . " ({$count})",
                                            'employee'        => $count,
                                            'rowspan'         => 1,

                                            // actual
                                            'ot' => $stats['ot'],
                                            'nonot' => $stats['nonot'],
                                            'salary' => $salary,
                                            'present' => $present,
                                            'absent' => $absent,
                                            'night_absent' => $nightAbsent,
                                            'holiday_leave' => $leave,
                                            'absent_pct' => number_format($absent_pct, 2),
                                            'absent_salary' => $absent_salary,

                                            // budget
                                            'total_budget' => $budget['total_emp'],
                                            'ot_budget' => $budget['total_ot_emp'],
                                            'non_ot_budget' => $budget['total_non_ot_emp'],
                                        ];
                                        $desgIds = collect($subRows)->pluck('as_designation_id')->unique()->values()->toArray();
                                        // operator flag
                                        $data->is_operator = 0;
                                        if(in_array($deptId, [75, 76, 77]) && !empty(array_intersect($desgIds, [298, 374, 398]))) {
                                            $data->is_operator = 1;
                                        }
                                        /*if (
                                            (in_array($deptId, [76, 77]) && in_array($secId, [16])) ||
                                            (in_array($deptId, [76]) && in_array($secId, [20,17])) ||
                                            (in_array($deptId, [76]) && in_array($secId, [21]) && in_array($subId, [52,54]))
                                        ) {
                                            $data->is_operator = 1;
                                        }*/

                                        return $data;
                                    })
                                    ->values();

                                $sectionCount   = $secRows->count();
                                $sectionRowspan = $subSectionData->count();
                                $deptRowspan   += $sectionRowspan;

                                return (object)[
                                    'section_id'   => $secId,
                                    'name'         => ($sections[$secId] ?? '(Blank)'),
                                    'section_name' => ($sections[$secId] ?? '(Blank)') . " ({$sectionCount})",
                                    'rowspan'      => $sectionRowspan,
                                    'employee'     => $sectionCount,

                                    // stats
                                    'ot' => $secStats['ot'],
                                    'nonot' => $secStats['nonot'],

                                    // budget
                                    'budget' => $secBudget['total_emp'],
                                    'ot_budget' => $secBudget['total_ot_emp'],
                                    'non_ot_budget' => $secBudget['total_non_ot_emp'],

                                    'data' => $subSectionData
                                ];
                            })
                            ->values();

                        $departmentCount = $deptRows->count();
                        $deptRowsCollect = collect($deptRows);

                        $deptPresent = $deptRowsCollect->where('att_status', 'p')->count();
                        $deptAbsent = $deptRowsCollect->where('att_status', 'a')->count();
                        $deptNightAbsent = $deptRowsCollect->where('att_status', 'n')->count();
                        $deptLeave = $deptRowsCollect->whereIn('att_status', ['l', 'h'])->count();

                        $deptSalary = $deptRowsCollect->sum('gross');
                        $deptAbsentSalary = $deptRowsCollect->where('att_status', 'a')->sum('gross');
                        $deptAbsentPct = $departmentCount > 0 ? ($deptAbsent * 100) / $departmentCount : 0;
                        $unitRowspan    += ($deptRowspan +1);

                        $deptName = $departments[$deptId]->hr_department_name ?? '(Blank)';

                        return (object)[
                            'department_id'   => $deptId,
                            'name'            => $deptName,
                            'department_name' => $deptName . " ({$departmentCount})",
                            'rowspan'         => $deptRowspan,
                            'employee'        => $departmentCount,

                            // stats
                            'ot' => $deptStats['ot'],
                            'nonot' => $deptStats['nonot'],
                            'salary' => $deptSalary,
                            'present' => $deptPresent,
                            'absent' => $deptAbsent,
                            'night_absent' => $deptNightAbsent,
                            'holiday_leave' => $deptLeave,
                            'absent_pct' => number_format($deptAbsentPct, 2),
                            'absent_salary' => $deptAbsentSalary,

                            // budget
                            'budget' => $deptBudget['total_emp'],
                            'ot_budget' => $deptBudget['total_ot_emp'],
                            'non_ot_budget' => $deptBudget['total_non_ot_emp'],

                            'data' => $sectionData,
                            'serial' => $departments[$deptId]->sequence ?? 100
                        ];
                    })
                    ->sortBy('serial')
                    ->values();

                $unitCount = $unitRows->count();

                return (object)[
                    'unit_id'   => $unitId,
                    'name'      => ($getUnit[$unitId] ?? '(Blank)'),
                    'unit_name' => ($getUnit[$unitId] ?? '(Blank)') . " ({$unitCount})",
                    'rowspan'   => $unitRowspan,
                    'employee'  => $unitCount,

                    // stats
                    'ot' => $unitStats['ot'],
                    'nonot' => $unitStats['nonot'],

                    // budget
                    'budget' => $unitBudget['total_emp'],
                    'ot_budget' => $unitBudget['total_ot_emp'],
                    'non_ot_budget' => $unitBudget['total_non_ot_emp'],

                    'data' => $departmentData
                ];
            });
            // dd($getDepartmentSummary);
            
            $tree = [
                'name' => 'All Units',
                'level' => 'root',
                'meta' => [
                    'count' => $unitWise->flatten()->count(),
                    'salary' => $unitWise->flatten()->sum('gross'),
                    'ot_emp' => $unitWise->flatten()->where('as_ot', 1)->count(),
                    'non_ot_emp' => $unitWise->flatten()->where('as_ot', 0)->count(),
                ],
                'children' => []
            ];
            // dd($tree);
            $globalOtTotalCount  = $tree['meta']['ot_emp'];
            $globalNonOtTotalCount  = $tree['meta']['non_ot_emp'];
            $globalTotalCount  = $tree['meta']['count'];
            $globalTotalSalary = $tree['meta']['salary'];

            foreach ($unitWise as $unitId => $unitRows) {

                $unitTotalCount  = $unitRows->count();
                $unitOtTotalCount  = $unitRows->where('as_ot', 1)->count();
                $unitNonOtTotalCount  = $unitRows->where('as_ot', 0)->count();
                $unitTotalSalary = $unitRows->sum('gross');

                $unitNode = [
                    'name' => $getUnit[$unitId] ?? '(Blank)',
                    'level' => 'unit',
                    'meta' => [
                        'count' => $unitTotalCount,
                        'salary' => $unitTotalSalary,
                        'ot_emp' => $unitOtTotalCount,
                        'non_ot_emp' => $unitNonOtTotalCount,
                        'total_count' => $globalTotalCount,
                        'total_salary' => $globalTotalSalary,
                    ],
                    'children' => []
                ];

                foreach ($unitRows->groupBy('as_floor_id') as $floorId => $floorRows) {

                    $floorTotalCount  = $floorRows->count();
                    $floorTotalSalary = $floorRows->sum('gross');

                    $floorNode = [
                        'name' => $getFloor[$floorId] ?? '(Blank)',
                        'level' => 'floor',
                        'meta' => [
                            'line_count' => $floorRows->groupBy('as_line_id')->count(),
                            'count' => $floorTotalCount,
                            'salary' => $floorTotalSalary,
                            'ot_emp' => $floorRows->where('as_ot', 1)->count(),
                            'non_ot_emp' => $floorRows->where('as_ot', 0)->count(),
                            'total_count' => $unitTotalCount,
                            'total_salary' => $unitTotalSalary,
                        ],
                        'children' => []
                    ];

                    foreach ($floorRows->groupBy('as_line_id') as $lineId => $lineRows) {

                        $lineTotalCount  = $lineRows->count();
                        $lineTotalSalary = $lineRows->sum('gross');

                        $lineNode = [
                            'name' => $getLine[$lineId] ?? '(Blank)',
                            'level' => 'line',
                            'meta' => [
                                'department_count' => $lineRows->groupBy('new_department_id')->count(),
                                'count' => $lineTotalCount,
                                'salary' => $lineTotalSalary,
                                'ot_emp' => $lineRows->where('as_ot', 1)->count(),
                                'non_ot_emp' => $lineRows->where('as_ot', 0)->count(),
                                'total_count' => $floorTotalCount,
                                'total_salary' => $floorTotalSalary,
                            ],
                            'children' => []
                        ];

                        foreach ($lineRows->groupBy('new_department_id') as $deptId => $deptRows) {

                            $deptTotalCount  = $deptRows->count();
                            $deptTotalSalary = $deptRows->sum('gross');

                            $deptNode = [
                                'name' => $departments[$deptId]->hr_department_name ?? '(Blank)',
                                'level' => 'department',
                                'meta' => [
                                    'section_count' => $deptRows->groupBy('new_section_id')->count(),
                                    'count' => $deptTotalCount,
                                    'salary' => $deptTotalSalary,
                                    'ot_emp' => $deptRows->where('as_ot', 1)->count(),
                                    'non_ot_emp' => $deptRows->where('as_ot', 0)->count(),
                                    'total_count' => $lineTotalCount,
                                    'total_salary' => $lineTotalSalary,
                                ],
                                'children' => []
                            ];

                            foreach ($deptRows->groupBy('new_section_id') as $secId => $secRows) {

                                $deptNode['children'][] = [
                                    'name' => $sections[$secId] ?? '(Blank)',
                                    'level' => 'section',
                                    'meta' => [
                                        'count' => $secRows->count(),
                                        'salary' => $secRows->sum('gross'),
                                        'ot_emp' => $secRows->where('as_ot', 1)->count(),
                                        'non_ot_emp' => $secRows->where('as_ot', 0)->count(),
                                        'total_count' => $deptTotalCount,
                                        'total_salary' => $deptTotalSalary,
                                    ]
                                ];
                            }

                            $lineNode['children'][] = $deptNode;
                        }

                        $floorNode['children'][] = $lineNode;
                    }

                    $unitNode['children'][] = $floorNode;
                }

                // $tree['children'][$unitId] = $unitNode;
                $tree['children'][] = $unitNode;
            }
            // dd($tree);
            // dd($unitWiseGender, $unitWiseOtNonOt, $unitWiseDepartment, $unitWiseEmp);
            $data['type'] = 'success';
            $data['values'] = [
                'unitWiseEmp'        => $unitWiseEmp,
                'unitWiseDepartment' => $unitWiseDepartment,
                'unitWiseOtNonOt'    => $unitWiseOtNonOt,
                'unitWiseGender'     => $unitWiseGender,
                'unitWiseLocation'   => $unitWiseLocation,
                'getSalary'          => $getSalary,
                'tree'               => $tree,
                'attSummary'         => $getAttSummary,
                'getDepartmentSummary'   => $getDepartmentSummary,
            ];
            
        } catch (\Exception $e) {
            $data['message'] = $e->getMessage();
        }
        return response()->json($data);
    }

    public function getAttendanceData($tableName, $startDate, $date, $unitId=null)
    {
        $att = DB::table($tableName.' as m')
            ->select('m.as_id', 'ot_hour', 'b.as_subsection_id', 'b.as_department_id', 'b.as_location', DB::raw('ROUND(((TIMESTAMPDIFF(MINUTE, in_time, out_time) - break_minute) / 60), 2) as working_hour'))
            ->leftJoin('hr_as_basic_info as b', 'm.as_id', 'b.as_id')
            ->where('in_date', $date)
            ->get()
            ->keyBy('as_id');

        return [
            'att' => $att,
        ];

    }

    public function getDashHolidays($date, $employees, $associates)
    {
        // get holidays form holiday roaster
        $roaster = $this->getDashHolidayRoaster($date, $associates);
        $holiday = collect($roaster)
            ->where('remarks', 'Holiday')
            ->pluck('as_id');

        $ot = collect($roaster)
            ->where('remarks', 'OT')
            ->pluck('as_id');

        // check is there any global holiday
        $holidayUnits = $this->attendanceRepository->getHolidayPlanner($date);
        if (count($holidayUnits) > 0) {
            $shiftEmployee = collect($employees)
                ->where('shift_roaster_status', 0)
                ->whereIn('as_unit_id', $holidayUnits)
                ->pluck('associate_id', 'as_id');

            $general = collect($roaster)
                ->whereIn('as_id', $shiftEmployee)
                ->where('remarks', 'General')
                ->pluck('as_id');

            $holiday = collect($holiday)
                ->merge($shiftEmployee) // merge global holiday employees
                ->diff($general) // remove general employees
                ->diff($ot)
                ->unique();
        }
        $holidayCopy = $holiday;
        if(count($holiday) > 0) {
            $holiday = array_combine($holiday->toArray(), $holidayCopy->toArray());
        }

        return [
            'ot' => $ot,
            'holiday' => $holiday
        ];
    }

    public function getDashHolidayRoaster($date, $associate)
    {
        return DB::table('holiday_roaster')
            ->select('remarks', 'as_id')
            ->where('date', $date)
            ->whereIn('as_id', $associate)
            ->get()
            ->keyBy('as_id');
    }

    function random_color_part() {
        return str_pad( dechex( mt_rand( 0, 255 ) ), 2, '0', STR_PAD_LEFT);
    }

    function random_color() {
        return $this->random_color_part() . $this->random_color_part() . $this->random_color_part();
    }

    private array $sectionColors = [
        '#F87171', // red pastel
        '#FB923C', // orange pastel
        '#FACC15', // yellow pastel
        '#4ADE80', // green pastel
        '#60A5FA', // blue pastel
        '#A78BFA', // purple pastel
        '#F472B6', // pink pastel
        '#34D399', // teal pastel
    ];

    private function lightenColor(string $hex, float $percent = 0.25): string
    {
        $hex = ltrim($hex, '#');

        $r = hexdec(substr($hex, 0, 2));
        $g = hexdec(substr($hex, 2, 2));
        $b = hexdec(substr($hex, 4, 2));

        $r = (int)($r + (255 - $r) * $percent);
        $g = (int)($g + (255 - $g) * $percent);
        $b = (int)($b + (255 - $b) * $percent);

        return sprintf('#%02X%02X%02X', $r, $g, $b);
    }

    public function departmentBreakdown(Request $request)
    {
        // dd($request->all());
        try {
            $date  = date('Y-m-d', strtotime($request->report_date));
            $units = $request->units;

            $employeesQuery = DB::table('hr_as_basic_info as b')
                ->select([
                    'b.new_section_id', 'b.new_subsection_id',
                    DB::raw("IFNULL(s.hr_section_name, '(Blank)') as section"),
                    DB::raw("IFNULL(sub.hr_subsection_name, '(Blank)') as sub_section"),
                    DB::raw("COUNT(*) as total"),
                    DB::raw("SUM(ben.ben_current_salary) as total_salary"),
                    DB::raw("SUM(CASE WHEN b.as_ot = 1 THEN 1 ELSE 0 END) as ot_employees"),
                    DB::raw("SUM(CASE WHEN b.as_ot = 0 THEN 1 ELSE 0 END) as non_ot_employees"),
                    DB::raw("SUM(ben.ben_current_salary) as non_employees"),
                ])
                ->leftJoin('hr_section_new as s', 'b.new_section_id', '=', 's.hr_section_id')
                ->leftJoin('hr_subsection_new as sub', 'b.new_subsection_id', '=', 'sub.hr_subsection_id')
                ->leftJoin('hr_benefits as ben', 'b.associate_id', '=', 'ben.ben_as_id');
            if(in_array('-1', $units)) {
                $employeesQuery->where(function ($q) use ($units) {
                    $q->whereIn('b.as_unit_id', $units)
                        ->orWhereIn('b.as_location', [12,13]);
                });
            } else {
                $employeesQuery->where(function ($q) use ($units) {
                    $q->whereIn('b.as_unit_id', $units)
                        ->whereNotIn('b.as_location', [12,13]);
                });
            }
            // ->whereIn('b.as_unit_id', $units)
            if((int)$request->department_id > 0) {
                $employeesQuery->where('b.new_department_id', $request->department_id);
            } else {
                $employeesQuery->where(function ($q) {
                    $q->whereNull('b.new_department_id');
                });
            }
            
            $employeesQuery->where('b.as_doj', '<=', $date)
                ->where(function ($q) use ($date) {
                    $q->where('b.as_status', 1)
                      ->orWhere(function ($q) use ($date) {
                          $q->whereIn('b.as_status', [2,3,4,5,6,7,8])
                            ->where('b.as_status_date', '>', $date);
                      });
                })
                ->groupBy('section', 'sub_section');

            $employees = $employeesQuery->get();
            // dd($employees);
            // for pie chart
            $resultSection = [];
            $resultSub = [];

            foreach ($employees as $row) {
                // dd($row);
                $section = $row->section ?? '(Blank)';
                
                $sub = $row->sub_section ?? '(Blank)';
                $count = (int) $row->total;

                // Section (inner pie)
                if (!isset($resultSection[$section])) {
                    $resultSection[$section] = [
                        'id' => $row->new_section_id,
                        'name' => $section,
                        'value' => 0,
                        'ot_employees' => 0,
                        'non_ot_employees' => 0,
                        'salary' => 0
                    ];
                }
                $resultSection[$section]['value'] += $count;
                $resultSection[$section]['ot_employees'] += $row->ot_employees;
                $resultSection[$section]['non_ot_employees'] += $row->non_ot_employees;
                $resultSection[$section]['salary'] += $row->total_salary;

                // Sub-section (outer pie)
                $resultSub[] = [
                    'id' => $row->new_subsection_id,
                    'name' => $sub,
                    'value' => $count,
                    'ot_employees' => $row->ot_employees,
                    'non_ot_employees' => $row->non_ot_employees,
                    'section' => $section,
                    'salary' => $row->total_salary
                ];
            }
            // dd($resultSection, $resultSub);
            return response()->json([
                'type' => 'success',
                'sections' => array_values($resultSection),
                'subsections' => $resultSub
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'type' => 'error', 
                'message' => $e->getMessage()
            ]);
        }
    }

    public function employees(Request $request)
    {
        // dd($request->all());
        try {
            $date  = date('Y-m-d', strtotime($request->report_date));
            $units = $request->unit;
            $employeesQuery = DB::table('hr_as_basic_info as b')
                ->select([
                    'b.as_unit_id',
                    'b.as_location',
                    'b.associate_id',
                    'b.as_name',
                    'b.as_ot',
                    'b.associate_id',
                    'b.as_gender as gender',
                    // 'b.new_department_id',
                    // 'b.new_section_id',
                    // 'b.new_subsection_id',
                    // 'b.as_location',
                    // 'b.as_shift_id',
                    'u.hr_unit_short_name as unit',
                    'l.hr_location_name as location',
                    'd.hr_department_name',
                    's.hr_section_name',
                    'sub.hr_subsection_name',
                    'deg.hr_designation_name',
                    DB::raw("CASE WHEN b.as_ot = 1 THEN 'OT' ELSE 'Non-OT' END as ot_status"),
                    DB::raw("CASE WHEN b.as_unit_id IN (1,4,5) THEN 1 ELSE b.as_unit_id END as unit_id"),
                    DB::raw('COALESCE(ben.ben_current_salary,0) as gross'),
                    DB::raw('COALESCE(ben.ben_basic,0) as basic'),
                ])
                ->leftJoin('hr_benefits as ben', 'b.associate_id', '=', 'ben.ben_as_id')
                ->leftJoin('hr_unit as u', 'b.as_unit_id', '=', 'u.hr_unit_id')
                ->leftJoin('hr_designation as deg', 'b.as_designation_id', '=', 'deg.hr_designation_id')
                ->leftJoin('hr_location as l', 'b.as_location', '=', 'l.hr_location_id')
                ->leftJoin('hr_department_new as d', 'b.new_department_id', '=', 'd.hr_department_id')
                ->leftJoin('hr_section_new as s', 'b.new_section_id', '=', 's.hr_section_id')
                ->leftJoin('hr_subsection_new as sub', 'b.new_subsection_id', '=', 'sub.hr_subsection_id');
            if(in_array('-1', $units)) {
                $employeesQuery->where(function ($q) use ($units) {
                    $q->whereIn('b.as_unit_id', $units)
                        ->orWhereIn('b.as_location', [12,13]);
                });
            } else {
                $employeesQuery->where(function ($q) use ($units) {
                    $q->whereIn('b.as_unit_id', $units)
                        ->whereNotIn('b.as_location', [12,13]);
                });
            }

            if(isset($request->location)) {
                if((int)$request->location > 0) {
                    $employeesQuery->where('b.as_location', $request->location);
                } else {
                    $employeesQuery->where(function ($q) {
                        $q->whereNull('b.as_location');
                    });
                }
            }

            if(isset($request->department)) {
                if((int)$request->department > 0) {
                    $employeesQuery->where('b.new_department_id', $request->department);
                } else {
                    $employeesQuery->where(function ($q) {
                        $q->whereNull('b.new_department_id');
                    });
                }
            }

            // ->whereIn('b.as_unit_id', $units)
            // ->where('b.new_department_id', $request->department)
            $employeesQuery->where('b.as_doj', '<=', $date)
                ->when(isset($request->section), function ($query) use($request){
                    if((int)$request->section > 0) {
                        $query->where('b.new_section_id', $request->section);
                    } else {
                        $query->whereNull('b.new_section_id');
                    }
                })
                ->when(isset($request->subsection), function ($query) use($request){
                    if((int)$request->subsection > 0) {
                        $query->where('b.new_subsection_id', $request->subsection);
                    } else {
                        $query->whereNull('b.new_subsection_id');
                    }
                })
                ->where(function ($q) use ($date) {
                    $q->where('b.as_status', 1)
                      ->orWhere(function ($q) use ($date) {
                          $q->whereIn('b.as_status',[2,3,4,5,6,7,8])
                            ->where('b.as_status_date', '>', $date);
                      });
                });

            $employees = $employeesQuery->orderBy('gross', 'desc')->get();

            return response()->json([
                'type' => 'success',
                'data' => $employees
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'type' => 'error',
                'message' => $e->getMessage()
            ]);
        }
    }

    public function subsectionBreakdown(Request $request)
    {
        dd($request->all());
    }

    public function hrAbsentDetailsData(Request $request)
    {
        // dd($request->all());
        $data['type'] = 'error';
        try {
            $date = date('Y-m-d', strtotime($request->report_date));
            $startDate = date('Y-m-d', strtotime($request->start_date));
            $endDate = date('Y-m-d', strtotime($request->end_date));
            $params['unit'] = $request->unit;
            
            $params['date'] = $date;
            $params['startDate'] = $startDate;
            $params['endDate'] = $endDate;
            
            // day absent
            $date_absent = $this->getDatewiseDetailsAbsent($params);
            // dd($date_absent);
            return $this->response->jsonRespond($date_absent, '');
        } catch (\Exception $e) {
            return $this->response->jsonRespond([], $e->getMessage(), 'error', 500);
        }
    }

    /*public function getDatewiseDetailsAbsent($params='')
    {
        // dd($params);
        $start = microtime(true);

        // Prepare date range
        $period = CarbonPeriod::create($params['startDate'], $params['endDate']);
        $dateRange = collect($period)->map(fn($d) => $d->toDateString())->reverse()->values();
        $dateRange = array_values(array_diff($dateRange->toArray(), [now()->toDateString()]));
        // dd($dateRange);
        $units     = $params['unit'];

        // Step 1: Load all employee data, grouped by unit
        $allEmployees = DB::table('hr_as_basic_info')
            ->whereIn('as_unit_id', $units)
            ->select(
                'as_id', 'associate_id', 'as_doj', 'as_status', 'as_status_date', 'shift_roaster_status', 'as_location',
                'as_unit_id', 'new_department_id', 'new_section_id', 'new_subsection_id', 'as_floor_id', 'as_line_id',
                DB::raw("CASE WHEN as_location IN (12, 13) THEN '-1' ELSE as_unit_id END as as_unit_id")
            )
            ->whereNotIn('as_status', [0])
            ->get()
            ->groupBy('as_unit_id');
        // dd($allEmployees);

        // Step 2: Preload all attendance data for all units and date range
        
        $allAttendance = [];

        $tables = [];

        if (in_array(1, $units)) $tables[] = 'hr_attendance_mbm';
        if (in_array(2, $units)) $tables[] = 'hr_attendance_ceil';
        if (in_array(3, $units)) $tables[] = 'hr_attendance_aql';
        if (in_array(8, $units)) $tables[] = 'hr_attendance_cew';

        // default table
        
        $tables[] = 'hr_attendance';

        foreach ($tables as $table) {
            $attendanceData = DB::table($table)
                ->whereBetween('in_date', [$params['startDate'], $params['endDate']])
                ->select('as_id', 'in_date')
                ->get()
                ->groupBy('in_date');

            foreach ($attendanceData as $date => $records) {
                if (!isset($allAttendance[$date])) {
                    $allAttendance[$date] = [];
                }

                // merge instead of pushing nested arrays
                $allAttendance[$date] = array_merge(
                    $allAttendance[$date],
                    $records->pluck('as_id')->toArray()
                );
            }
        }

        // Step 3: Preload all holiday and leave data
        $holidayData = DB::table('holiday_roaster')
            ->whereBetween('date', [$params['startDate'], $params['endDate']])
            ->whereIn('remarks', ['OT', 'Holiday'])
            ->select('date', 'as_id')
            ->get()
            ->groupBy('date');

        $yearlyHolidays = DB::table('hr_yearly_holiday_planner')
            ->whereBetween('hr_yhp_dates_of_holidays', [$params['startDate'], $params['endDate']])
            ->where('hr_yhp_open_status', 0)
            ->pluck('hr_yhp_dates_of_holidays')
            ->toArray();
        $yearlyHolidayLookup = array_flip($yearlyHolidays);

        $leaveData = DB::table('hr_leave')
            ->where('leave_from', '<=', $params['endDate'])
            ->where('leave_to', '>=', $params['startDate'])
            ->where('leave_status', 1)
            ->select('leave_ass_id', 'leave_from', 'leave_to')
            ->get();

        // Step 4: Build results
        $results = [];

        foreach ($dateRange as $d) {
            $dailyHoliday = collect($holidayData[$d] ?? [])->pluck('as_id')->toArray();
            $isYearlyHoliday = isset($yearlyHolidayLookup[$d]);

            // Build leave lookup for this day
            $leaveLookup = [];
            foreach ($leaveData as $leave) {
                if ($leave->leave_from <= $d && $leave->leave_to >= $d) {
                    $leaveLookup[$leave->leave_ass_id] = true;
                }
            }
            // dd($allEmployees);
            foreach ($allEmployees as $unitId => $employees) {
                // dd($unitId, $emp);
                $valid = $employees->filter(function ($e) use ($d) {
                    return $e->as_doj <= $d && (
                               $e->as_status == 1 || 
                               (in_array($e->as_status, [2,3,4,5,6,7,8]) && $e->as_status_date > $d)
                           );
                })->values();
                $total = $valid->count();

                if ($total === 0) {
                    $results[date('M-d', strtotime($d))][$unitId] = [
                        'unit_id' => $unitId,
                        'total_count' => 0,
                        'present_count' => 0,
                        'holiday_count' => 0,
                        'leave_count' => 0,
                        'absent_count' => 0,
                        'absent_percent' => 0,
                    ];
                    continue;
                }
                $present = $holiday = $leave = $absent = 0;
                $absentList = [];
                $presentList = $allAttendance[$d] ?? [];

                foreach ($valid as $e) {
                    $isPresent = in_array($e->as_id, $presentList);
                    $isHoliday = in_array($e->associate_id, $dailyHoliday) || ($e->shift_roaster_status == 0 && $isYearlyHoliday);
                    $isLeave = isset($leaveLookup[$e->associate_id]);

                    
                    if ($isPresent) {
                        $present++;
                    } elseif ($isHoliday) {
                        $holiday++;
                    } elseif ($isLeave) {
                        $leave++;
                    } else {
                        $absent++;
                        $is_operator = 0;
                        if(in_array($e->new_department_id, [76, 77]) && in_array($e->new_section_id, [16])) {
                            $is_operator = 1;
                        } elseif(in_array($e->new_department_id, [76]) && in_array($e->new_section_id, [20])) {
                            $is_operator = 1;
                        } elseif(in_array($e->new_department_id, [76]) && in_array($e->new_section_id, [17])) {
                            $is_operator = 1;
                        } elseif(in_array($e->new_department_id, [76]) && in_array($e->new_section_id, [21]) && in_array($e->new_subsection_id, [52,54])) {
                            $is_operator = 1;
                        }
                        $lineCategory = 'Others';
                        if($is_operator == 1) {
                            $lineCategory = 'Operator';
                        } elseif($e->new_section_id == 19) {
                            $lineCategory = 'Assistant';
                        } elseif(in_array($e->new_section_id, [18, 23])) {
                            $lineCategory = 'IRON';
                        } elseif(in_array($e->new_section_id, [36, 35])) {
                            $lineCategory = 'Quality';
                        }

                        // store absent employee
                        $absentList[] = collect($e)->merge([
                            'date' => $d,
                            'line_category' => $lineCategory,
                            'is_operator' => $is_operator
                        ]);
                    }
                }

                $results[date('M-d', strtotime($d))][$unitId] = [
                    'unit_id' => $unitId,
                    'total_count' => $total,
                    'present_count' => $present,
                    'holiday_count' => $holiday,
                    'leave_count' => $leave,
                    'absent_count' => $absent,
                    'absent_percent' => round(($absent / $total) * 100, 2),
                    'absent_list' => $absentList
                ];
                // dd($results);
            }
        }
        // dd($results);
        return $results;
        
        $end = microtime(true); // End time
        $executionTime = $end - $start; // Time in seconds
        dd($executionTime, $results);
        return $results;
    }*/
    public function getDatewiseDetailsAbsent($params = [])
    {
        $startDate = $params['startDate'];
        $endDate   = $params['endDate'];
        $units     = $params['unit'];

        // =========================
        // Date range
        // =========================
        $period = CarbonPeriod::create($startDate, $endDate);
        $dateRange = [];

        foreach ($period as $date) {
            $d = $date->toDateString();
            if ($d !== now()->toDateString()) {
                $dateRange[] = $d;
            }
        }

        $dateRange = array_reverse($dateRange);

        if (empty($dateRange) || empty($units)) {
            return [];
        }

        // =========================
        // Employees
        // =========================
        $queryEmployeeRows = DB::table('hr_as_basic_info')
            ->whereIn('as_unit_id', $units)
            ->whereNotIn('as_status', [0]);
        if (!in_array('-1', $units)) {
            $queryEmployeeRows->whereNotIn('as_location', [12, 13]);
        }
        $employeeRows = $queryEmployeeRows->select(
            'as_id',
            'associate_id',
            'as_doj',
            'as_status',
            'as_status_date',
            'shift_roaster_status',
            'as_location',
            'as_unit_id',
            'as_designation_id',
            'new_department_id',
            'new_section_id',
            'new_subsection_id',
            'as_floor_id',
            'as_line_id',
            DB::raw("CASE 
                WHEN as_location IN (12, 13) THEN '-1' 
                ELSE CAST(as_unit_id AS CHAR) 
            END as group_unit_id")
        )->get();

        $allEmployees = $employeeRows->groupBy('group_unit_id');
        /*$allEmployees = [];
        foreach ($employeeRows as $row) {
            $groupUnitId = in_array($row->as_location, [12, 13]) ? '-1' : (string) $row->as_unit_id;
            $allEmployees[$groupUnitId][] = $row;
        }*/
        // dd($allEmployees);
        // Ensure requested units exist in result
        foreach ($units as $unitId) {
            $unitKey = (string) $unitId;
            if (!isset($allEmployees[$unitKey])) {
                $allEmployees[$unitKey] = [];
            }
        }

        // =========================
        // Attendance lookup
        // $attendanceLookup[date][as_id] = true
        // =========================
        $tables = [];

        if (in_array(1, $units)) $tables[] = 'hr_attendance_mbm';
        if (in_array(2, $units)) $tables[] = 'hr_attendance_ceil';
        if (in_array(3, $units)) $tables[] = 'hr_attendance_aql';
        if (in_array(8, $units)) $tables[] = 'hr_attendance_cew';

        $tables[] = 'hr_attendance';

        $attendanceLookup = [];

        foreach (array_unique($tables) as $table) {
            DB::table($table)
                ->whereBetween('in_date', [$startDate, $endDate])
                ->select('as_id', 'in_date')
                ->orderBy('in_date')
                ->chunk(5000, function ($rows) use (&$attendanceLookup) {
                    foreach ($rows as $row) {
                        $attendanceLookup[$row->in_date][$row->as_id] = true;
                    }
                });
        }

        // =========================
        // Holiday lookup
        // $holidayLookup[date][associate_id] = true
        // =========================
        $holidayLookup = [];
        DB::table('holiday_roaster')
            ->whereBetween('date', [$startDate, $endDate])
            ->whereIn('remarks', ['OT', 'Holiday'])
            ->select('date', 'as_id')
            ->orderBy('date')
            ->chunk(5000, function ($rows) use (&$holidayLookup) {
                foreach ($rows as $row) {
                    $holidayLookup[$row->date][$row->as_id] = true;
                }
            });

        // =========================
        // Yearly holiday lookup
        // =========================
        $yearlyHolidayLookup = DB::table('hr_yearly_holiday_planner')
            ->whereBetween('hr_yhp_dates_of_holidays', [$startDate, $endDate])
            ->where('hr_yhp_open_status', 0)
            ->pluck('hr_yhp_dates_of_holidays')
            ->flip()
            ->all();

        // =========================
        // Leave lookup
        // $leaveLookup[date][associate_id] = true
        // =========================
        $leaveRows = DB::table('hr_leave')
            ->where('leave_from', '<=', $endDate)
            ->where('leave_to', '>=', $startDate)
            ->where('leave_status', 1)
            ->select('leave_ass_id', 'leave_from', 'leave_to')
            ->get();

        $leaveLookup = [];
        foreach ($leaveRows as $leave) {
            $from = max($leave->leave_from, $startDate);
            $to   = min($leave->leave_to, $endDate);

            foreach (CarbonPeriod::create($from, $to) as $leaveDate) {
                $d = $leaveDate->toDateString();
                $leaveLookup[$d][$leave->leave_ass_id] = true;
            }
        }

        // =========================
        // Results
        // =========================
        $results = [];

        foreach ($dateRange as $d) {
            $resultDateKey = date('M-d', strtotime($d));
            $presentMap = $attendanceLookup[$d] ?? [];
            $holidayMap = $holidayLookup[$d] ?? [];
            $leaveMap   = $leaveLookup[$d] ?? [];
            $isYearlyHoliday = isset($yearlyHolidayLookup[$d]);

            foreach ($allEmployees as $unitId => $employees) {
                $total = 0;
                $present = 0;
                $holiday = 0;
                $leave = 0;
                $absent = 0;
                $absentList = [];

                foreach ($employees as $e) {
                    if ($e->as_doj > $d) {
                        continue;
                    }

                    if (
                        !(
                            $e->as_status == 1 ||
                            (in_array($e->as_status, [2, 3, 4, 5, 6, 7, 8]) && $e->as_status_date > $d)
                        )
                    ) {
                        continue;
                    }

                    $total++;

                    $isPresent = isset($presentMap[$e->as_id]);
                    $isHoliday = isset($holidayMap[$e->associate_id]) || ($e->shift_roaster_status == 0 && $isYearlyHoliday);
                    $isLeave   = isset($leaveMap[$e->associate_id]);

                    if ($isPresent) {
                        $present++;
                        continue;
                    }

                    if ($isHoliday) {
                        $holiday++;
                        continue;
                    }

                    if ($isLeave) {
                        $leave++;
                        continue;
                    }

                    $absent++;

                    $is_operator = 0;
                    if(in_array($e->new_department_id, [75, 76, 77]) && in_array($e->as_designation_id, [298, 374, 398])) {
                        $is_operator = 1;
                    } 
                    /*if (in_array($e->new_department_id, [76, 77]) && in_array($e->new_section_id, [16])) {
                        $is_operator = 1;
                    } elseif (in_array($e->new_department_id, [76]) && in_array($e->new_section_id, [20])) {
                        $is_operator = 1;
                    } elseif (in_array($e->new_department_id, [76]) && in_array($e->new_section_id, [17])) {
                        $is_operator = 1;
                    } elseif (in_array($e->new_department_id, [76]) && in_array($e->new_section_id, [21]) && in_array($e->new_subsection_id, [52, 54])) {
                        $is_operator = 1;
                    }*/

                    $lineCategory = 'Others';
                    if ($is_operator == 1) {
                        $lineCategory = 'Operator';
                    } elseif ($e->new_section_id == 19) {
                        $lineCategory = 'Assistant';
                    } elseif (in_array($e->new_section_id, [18, 23])) {
                        $lineCategory = 'IRON';
                    } elseif (in_array($e->new_section_id, [36, 35])) {
                        $lineCategory = 'Quality';
                    }

                    $absentList[] = [
                        'as_id' => $e->as_id,
                        'associate_id' => $e->associate_id,
                        'as_doj' => $e->as_doj,
                        'as_status' => $e->as_status,
                        'as_status_date' => $e->as_status_date,
                        'shift_roaster_status' => $e->shift_roaster_status,
                        'as_location' => $e->as_location,
                        'as_unit_id' => $e->as_unit_id,
                        'new_department_id' => $e->new_department_id,
                        'new_section_id' => $e->new_section_id,
                        'new_subsection_id' => $e->new_subsection_id,
                        'as_floor_id' => $e->as_floor_id,
                        'as_line_id' => $e->as_line_id,
                        'date' => $d,
                        'line_category' => $lineCategory,
                        'is_operator' => $is_operator,
                    ];
                }

                $results[$resultDateKey][$unitId] = [
                    'unit_id' => $unitId,
                    'total_count' => $total,
                    'present_count' => $present,
                    'holiday_count' => $holiday,
                    'leave_count' => $leave,
                    'absent_count' => $absent,
                    'absent_percent' => $total > 0 ? round(($absent / $total) * 100, 2) : 0,
                    'absent_list' => $absentList,
                ];
            }
        }

        return $results;
    }

    public function hrAbsentChart(Request $request)
    {
        $data['type'] = 'error';

        try {

            $getAbsentData = collect($request->absent_data)
                ->flatten(1)
                ->pluck('absent_list')
                ->flatten(1)
                ->values();

            $allDates = collect($request->absent_data)
                ->keys()
                ->map(fn($d) => Carbon::parse($d)->format('Y-m-d'))
                ->sort()
                ->values();
            // dd($allDates, $request->absent_data);
            $getFloor = collect(floor_by_id())->pluck('hr_floor_name', 'hr_floor_id');
            $getLine  = collect(line_by_id())->pluck('hr_line_name', 'hr_line_id');
            $getDepartment = DB::table('hr_department_new')->pluck('hr_department_name', 'hr_department_id');

            $category = $request->category;

            // LINE WISE (your current)
            if ($category === 'line') {

                $result = $getAbsentData
                    ->groupBy('as_floor_id')
                    ->map(function ($floorGroup, $fKey) use ($getFloor, $getLine, $allDates) {

                        return [
                            'floor' => $getFloor[$fKey] ?? '(Blank)',

                            'lines' => $floorGroup
                                ->groupBy('as_line_id')
                                ->map(function ($lineGroup, $lKey) use ($getLine, $allDates) {

                                    $grouped = $lineGroup
                                        ->groupBy('date')
                                        ->map(function ($dateGroup) {
                                            return $dateGroup
                                                ->groupBy('line_category')
                                                ->map(fn($g) => $g->count());
                                        });

                                    // fill missing dates
                                    $dates = $allDates->map(function ($date) use ($grouped) {

                                        $roles = $grouped[$date] ?? collect();

                                        return [
                                            'date' => $date,
                                            'roles' => $roles
                                        ];
                                    });

                                    return [
                                        'line' => $getLine[$lKey] ?? '(Blank)',
                                        'dates' => $dates->values()
                                    ];
                                })->values()
                        ];
                    })->values();
            }

            // FLOOR WISE
            elseif ($category === 'floor') {

                $result = $getAbsentData
                    ->groupBy('as_floor_id')
                    ->map(function ($floorGroup, $fKey) use ($getFloor, $allDates) {

                        $grouped = $floorGroup
                            ->groupBy('date')
                            ->map(function ($dateGroup) {
                                return $dateGroup
                                    ->groupBy('line_category')
                                    ->map(fn($g) => $g->count());
                            });

                        // fill missing dates
                        $dates = $allDates->map(function ($date) use ($grouped) {

                            $roles = $grouped[$date] ?? collect();

                            return [
                                'date' => $date,
                                'roles' => $roles
                            ];
                        });

                        return [
                            'name' => $getFloor[$fKey] ?? '(Blank)',
                            'dates' => $dates->values()
                        ];
                    })->values();
            }

            // DEPARTMENT WISE
            elseif ($category === 'department') {

                $result = $getAbsentData
                    ->groupBy('new_department_id')
                    ->map(function ($deptGroup, $dKey) use ($getDepartment, $allDates) {

                        // group actual data
                        $grouped = $deptGroup
                            ->groupBy('date')
                            ->map(function ($dateGroup) {
                                return $dateGroup
                                    ->groupBy('line_category')
                                    ->map(fn($g) => $g->count());
                            });

                        // fill missing dates
                        $dates = $allDates->map(function ($date) use ($grouped) {

                            $roles = $grouped[$date] ?? collect();

                            return [
                                'date' => $date,
                                'roles' => $roles
                            ];
                        });

                        return [
                            'name' => $getDepartment[$dKey] ?? '(Blank)',
                            'dates' => $dates->values()
                        ];
                    })->values();
            }

            $data['data'] = $result;
            $data['type'] = 'success';

        } catch (\Exception $e) {
            $data['message'] = $e->getMessage();
        }

        return response()->json($data);
    }

    public function hrAbsentChartOld(Request $request)
    {
        $data['type'] = 'error';

        try {

            $getAbsentData = collect($request->absent_data)
                ->flatten(1)
                ->pluck('absent_list')
                ->flatten(1)
                ->values();
            // dd($allDates, $request->absent_data);
            $getFloor = collect(floor_by_id())->pluck('hr_floor_name', 'hr_floor_id');
            $getLine  = collect(line_by_id())->pluck('hr_line_name', 'hr_line_id');
            $getDepartment = DB::table('hr_department_new')->pluck('hr_department_name', 'hr_department_id');

            $category = $request->category;

            // LINE WISE (your current)
            if ($category === 'line') {

                $result = $getAbsentData
                    ->groupBy('as_floor_id')
                    ->map(function ($floorGroup, $fKey) use ($getFloor, $getLine) {

                        return [
                            'floor' => $getFloor[$fKey] ?? '(Blank)',

                            'lines' => $floorGroup
                                ->groupBy('as_line_id')
                                ->map(function ($lineGroup, $lKey) use($getLine){

                                    return [
                                        'line' => $getLine[$lKey]??'(Blank)',

                                        'dates' => $lineGroup
                                            ->groupBy('date')
                                            ->sortBy(fn($v, $d) => Carbon::parse($d))
                                            ->map(function ($dateGroup, $dateKey) {

                                                return [
                                                    'date' => $dateKey,
                                                    'roles' => $dateGroup
                                                        ->groupBy('line_category')
                                                        ->map(fn($g) => $g->count())
                                                ];
                                            })->values()
                                    ];
                                })->values()
                        ];
                    })->values();
            }

            // FLOOR WISE
            elseif ($category === 'floor') {

                $result = $getAbsentData
                    ->groupBy('as_floor_id')
                    ->map(function ($floorGroup, $fKey) use ($getFloor) {

                        return [
                            'name' => $getFloor[$fKey] ?? '(Blank)',

                            'dates' => $floorGroup
                                ->groupBy('date')
                                ->sortBy(fn($v, $d) => Carbon::parse($d))
                                ->map(function ($dateGroup, $dateKey) {

                                    return [
                                        'date' => $dateKey,
                                        'roles' => $dateGroup
                                            ->groupBy('line_category')
                                            ->map(fn($g) => $g->count())
                                    ];
                                })->values()
                        ];
                    })->values();
            }

            // DEPARTMENT WISE
            elseif ($category === 'department') {

                $result = $getAbsentData
                    ->groupBy('new_department_id')
                    ->map(function ($deptGroup, $dKey) use ($getDepartment){

                        return [
                            'name' => $getDepartment[$dKey]??'(Blank)',

                            'dates' => $deptGroup
                                ->groupBy('date')
                                ->sortBy(fn($v, $d) => Carbon::parse($d))
                                ->map(function ($dateGroup, $dateKey) {

                                    return [
                                        'date' => $dateKey,
                                        'roles' => $dateGroup
                                            ->groupBy('line_category')
                                            ->map(fn($g) => $g->count())
                                    ];
                                })->values()
                        ];
                    })->values();
            }

            $data['data'] = $result;
            $data['type'] = 'success';

        } catch (\Exception $e) {
            $data['message'] = $e->getMessage();
        }

        return response()->json($data);
    }

    public function employeesDetails(Request $request)
    {
        // dd($request->all());
        try {
            $filtered = collect($request->data)
                ->when($request->department, fn($c) => $c->where('new_department_id', $request->department))
                ->when($request->section, fn($c) => $c->where('new_section_id', $request->section))
                ->when($request->subsection, fn($c) => $c->where('new_subsection_id', $request->subsection))
                ->when($request->filled('ot_status'), function ($c) use ($request) {
                    return $c->where('as_ot', $request->ot_status);
                })
                ->when($request->filled('shift_status'), function ($c) use ($request) {
                    return $c->where('shift_category', $request->shift_status);
                })
                // ->when($request->shift_status, fn($c) => $c->where('shift_flag', 1))
                ->when($request->report_type, function ($c) use ($request) {
                    if ($request->report_type == 'na') {
                        return $c->where('att_status', 'n');
                    }

                    if ($request->report_type == 'hl') {
                        return $c->whereIn('att_status', ['h', 'l']);
                    }

                    return $c->where('att_status', $request->report_type);
                });
            // dd($filtered);
            return response()->json([
                'type' => 'success',
                'data' => $filtered->values()
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'type' => 'error',
                'message' => $e->getMessage()
            ]);
        }
    }
}
