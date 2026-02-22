<?php

namespace App\Http\Controllers\Hr;

use App\Http\Controllers\Controller;
use App\Repository\Hr\AttendanceRepository;
use App\Repository\Hr\EmployeeRepository;
use App\Services\BaseService;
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
        dd("HI");
    }

    public function summaryData(Request $request)
    {
        // dd($request->all());
        $data['type'] = 'error';
        try {
            $date = date('Y-m-d', strtotime($request->report_date));
            $startDate = date('Y-m-01', strtotime($request->report_date));
            $endDate = $date;
            $params['unit'] = $request->unit;
            $units     = $request->unit;
            $employees = DB::table('hr_as_basic_info as b')
                ->select([
                    'b.as_id',
                    'b.as_ot',
                    'b.associate_id',
                    'b.as_gender as gender',
                    'b.new_department_id',
                    'b.new_section_id',
                    'b.new_subsection_id',
                    'b.as_location',
                    'b.as_shift_id',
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
            $attendance = $attendance->keyBy('as_id');
            // dd($attendance);
            $getUnit = collect(unit_by_id())->pluck('hr_unit_short_name', 'hr_unit_id');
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

            $employees->transform(function ($emp) use (
                    $attendance,
                    $leave,
                    $holidayOT,
                    $departments,
                    $sections,
                    $subSections,
                    $getLocation,$roasterShift, $getShift, $nightAllow
                ) {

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
                    $emp->department = isset($departments[$emp->new_department_id])?($departments[$emp->new_department_id]->hr_department_name ?? '(Blank)'):'(Blank)';
                    $emp->section    = $sections[$emp->new_section_id] ?? null;
                    $emp->subsection = $subSections[$emp->new_subsection_id] ?? null;
                    $emp->location   = $getLocation[$emp->as_location] ?? null;

                    return $emp;
                });
            $unitWise = $employees->groupBy('unit_id');
            $unitWiseGender = $unitWise->map(fn ($u) => $u->countBy('gender'));
            $unitWiseOtNonOt = $unitWise->map(fn ($u) => $u->countBy('as_ot'));
            
            $unitWiseLocation = $unitWise->map(function($q){
                return $q->groupBy('as_location')->map(function ($l) {
                    return [
                        'name' => $l->first()->location??'(Blank)',
                        'count' => $l->count()
                    ];
                });
            });
            
            $unitWiseDepartment = $unitWise->map(function ($u) {
                return $u->groupBy('new_department_id')->map(function ($d) {
                    return [
                        'name'  => $d->first()->department??'(Blank)',
                        'count'=> $d->count()
                    ];
                });
            });

            $getBudget = DB::table('hr_budget_master as bm')
                ->selectRaw('
                    bm.unit_id,
                    SUM(ot_emp) as total_ot_emp,
                    SUM(non_ot_emp) as total_non_ot_emp,
                    SUM(ot_emp+non_ot_emp) as total_emp
                ')
                ->leftJoin('hr_budget_details as bd', 'bm.id', 'bd.budget_id')
                ->whereNull('bm.end_date')
                ->whereIn('bm.unit_id', $units)
                ->groupBy('bm.unit_id')
                ->get()
                ->keyBy('unit_id');

            $unitWiseEmp = $unitWise->map(function($u, $uk)use($getBudget){
                $absent = $u->where('att_status','a')->count();
                $total = $u->count();
                return [
                    'employees'       => $total,
                    'budget'          => $getBudget[$uk]?$getBudget[$uk]->total_emp:0,
                    'total_salary'    => $u->sum('gross'),
                    'present_salary'  => $u->where('att_status','!=','a')->sum('gross'),
                    'absent_salary'   => $u->where('att_status','a')->sum('gross'),
                    'present'         => $u->where('att_status','p')->count(),
                    'total_absent'    => $u->whereIn('att_status',['a', 'n'])->count(),
                    'night_absent'    => $u->whereIn('att_status',['n'])->count(),
                    'absent'          => $absent,
                    'leave_holiday'   => $u->whereIn('att_status',['l', 'h'])->count(),
                    'absent_percent'  => round(($absent / $total) * 100, 2),
                ];
            });

            
            /*$getDepartmentSummary = $unitWise
                ->map(function ($unitRows, $unitId) use ($getUnit, $departments, $sections, $subSections) {

                    return (object)[
                        'unit_name'  => $getUnit[$unitId] ?? null,
                        'unit_count' => $unitRows->count(),

                        'data' => $unitRows->sortBy('new_department_id')->groupBy('new_department_id')
                            ->map(function ($deptRows, $deptId) use ($departments, $sections, $subSections) {
                                return (object)[
                                    'department_name'  => $departments[$deptId] ?? null,
                                    'department_count' => $deptRows->count(),
                                    'department_id'    => $deptId,

                                    'data' => $deptRows->sortBy('new_section_id')->groupBy('new_section_id')
                                        ->map(function ($secRows, $secId) use ($sections, $subSections) {
                                            return (object)[
                                                'section_name'  => $sections[$secId] ?? null,
                                                'section_count' => $secRows->count(),
                                                'section_id'    => $secId,

                                                'data' => $secRows->sortBy('new_subsection_id')->groupBy('new_subsection_id')
                                                    ->map(function ($secRows, $secId) use ($subSections) {
                                                        return (object)[
                                                            'subsection_name'  => $subSections[$secId] ?? null,
                                                            'subsection_count' => $secRows->count(),
                                                            'subsection_id'    => $secId,
                                                        ];
                                                    }),
                                            ];
                                        }),
                                ];
                            }),
                        'count' => $unitRows->groupBy('new_department_id')
                    ];
                });*/

            $getDepartmentSummary = $unitWise->map(function ($unitRows, $unitId)
                use ($getUnit, $departments, $sections, $subSections) {

                $unitRowspan = 0;

                $departmentData = $unitRows
                    ->groupBy('new_department_id')
                    ->map(function ($deptRows, $deptId)
                        use ($departments, $sections, $subSections, &$unitRowspan) {

                        $deptRowspan = 0;

                        $sectionData = $deptRows
                            ->groupBy('new_section_id')
                            ->map(function ($secRows, $secId)
                                use ($sections, $subSections, &$deptRowspan) {

                                $subSectionData = $secRows
                                    ->groupBy('new_subsection_id')
                                    ->map(function ($subRows, $subId) use ($subSections) {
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
                                        return (object)[
                                            'subsection_id'   => $subId,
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
                                            'absent_salary' => $absent_salary
                                        ];
                                    })
                                    ->values();

                                $sectionCount   = $secRows->count();
                                $sectionRowspan = $subSectionData->count();
                                $deptRowspan   += $sectionRowspan;

                                return (object)[
                                    'section_id'   => $secId,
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
                    'unit_name' =>
                        ($getUnit[$unitId] ?? '(Blank)') . " ({$unitCount})",
                    'rowspan'   => $unitRowspan,
                    'employee'  => $unitCount,
                    'data'      => $departmentData
                ];
            });
            // dd($unitWiseGender, $unitWiseOtNonOt, $unitWiseDepartment, $unitWiseEmp);
            $data['type'] = 'success';
            $data['values'] = [
                'unitWiseEmp'        => $unitWiseEmp,
                'unitWiseDepartment' => $unitWiseDepartment,
                'unitWiseOtNonOt'    => $unitWiseOtNonOt,
                'unitWiseGender'     => $unitWiseGender,
                'unitWiseLocation'   => $unitWiseLocation,
                'getDepartmentSummary'   => $getDepartmentSummary,
            ];
            
        } catch (\Exception $e) {
            $data['message'] = $e->getMessage();
        }
        return response()->json($data);
    }

    public function getAttendanceData($tableName, $startDate, $date, $unitId)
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
}
