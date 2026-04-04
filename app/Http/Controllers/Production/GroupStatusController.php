<?php

namespace App\Http\Controllers\Production;

use DateTime;
use DatePeriod;
use DateInterval;
use Carbon\Carbon;
use App\Models\Hr\Line;
use App\Models\Hr\Unit;
use Carbon\CarbonPeriod;
use Illuminate\Http\Request;
use App\Services\BaseService;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use App\Repository\Hr\EmployeeRepository;
use App\Repository\Hr\AttendanceRepository;

class GroupStatusController extends Controller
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
            $unitList = [1,2,3,8];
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
        return view('reports.index', $data);
    }

    public function loadData(Request $request)
    {
        $data['type'] = 'error';
        try {
            $date = date('Y-m-d', strtotime($request->report_date));
            $startDate = date('Y-m-01', strtotime($request->report_date));
            $endDate = $date;
            $params['unit'] = [1, 2, 3];
            // $params['excludes']['as_department_id'] = [67];
            // $params['excludes']['as_location'] = [12, 13];
            
            $getEmp = DB::table('hr_as_basic_info')
                ->select('as_id', 'as_ot', 'associate_id', 'as_doj', 'as_status_date', 'as_status', 'as_emp_type_id', 'as_section_id', 'as_subsection_id', 'as_department_id', 'as_designation_id', 'as_location', DB::raw("CASE WHEN as_unit_id IN (1,4,5) then 1 ELSE as_unit_id END AS as_unit_id"))
                ->when(!empty($params['unit']), function ($q) use ($params){
                    $q->whereIn('as_unit_id', $params['unit']);
                })
                ->where('as_doj' , '<=', $date)
                ->whereNotIn('as_location', [12,13])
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
            $getEmp = collect($getEmp)->keyBy('as_id');
            $getUnitGroupEmp = collect($getEmp)->groupby('as_unit_id', true);

            $associates = collect($getEmp)->pluck('associate_id', 'as_id')->toArray();
            $holidayOT = $this->getDashHolidays($date, $getEmp, $associates);
            // get leave by associate_id
            $leave = $this->attendanceRepository->getLeave($date)->toArray();
            $leaveWithKey = $leave;
            if(count($leave) > 0) {
                $leave = array_combine($leave, $leaveWithKey);
            }
            // benefit
            $benAsIds = collect($getEmp)->where('as_ot', 1)->pluck('associate_id')->values();
            $benefit = DB::table('hr_benefits')
                ->select('ben_basic', 'ben_as_id')
                ->whereIn('ben_as_id', $benAsIds)
                ->pluck('ben_basic', 'ben_as_id');

            $mbmData = $this->getAttendanceData('hr_attendance_mbm', $startDate, $date, 1);
            $ceilData = $this->getAttendanceData('hr_attendance_ceil', $startDate, $date, 2);
            $aqlData = $this->getAttendanceData('hr_attendance_aql', $startDate, $date, 3);
            collect($getEmp)->map(function($q)use($mbmData, $ceilData, $aqlData, $leave, $holidayOT, $benefit){
                $workingHour = 0;
                $otHour = 0;
                $att_status = 'a';
                if(!empty($mbmData['att'][$q->as_id])) {
                    $att_status = 'p';
                    $otHour = $mbmData['att'][$q->as_id]->ot_hour??0;
                    $workingHour = $mbmData['att'][$q->as_id]->working_hour??0;
                }else if(!empty($ceilData['att'][$q->as_id])) {
                    $att_status = 'p';
                    $otHour = $ceilData['att'][$q->as_id]->ot_hour??0;
                    $workingHour = $ceilData['att'][$q->as_id]->working_hour??0;
                }else if(!empty($aqlData['att'][$q->as_id])) {
                    $att_status = 'p';
                    $otHour = $aqlData['att'][$q->as_id]->ot_hour??0;
                    $workingHour = $aqlData['att'][$q->as_id]->working_hour??0;
                }else if(!empty($leave[$q->associate_id])) {
                    $att_status = 'l';
                }else if(!empty($holidayOT['ot'][$q->associate_id])) {
                    $att_status = 'h';
                }else if(!empty($holidayOT['holiday'][$q->associate_id])) {
                    $att_status = 'h';
                }
                $q->att_status = $att_status;
                $q->ot_hour = $otHour;
                $q->working_hour = $workingHour;
                if($q->ot_hour > 0) {
                    $q->ot_amount = $q->ot_hour*((($benefit[$q->associate_id]??1)/208)*2);
                }else {
                    $q->ot_amount = 0;
                }
                return $q;
            });
            $unitWiseEmpData = collect($getEmp)->groupby('as_unit_id', true);
            $params['date'] = $date;
            $params['startDate'] = $startDate;
            $params['endDate'] = $endDate;
            $prodData = $this->getProdData($params);
            // dd($prodData);
            $getOtPlan = DB::table('line_loading_hour_plan_edge as llhpe')
                ->selectRaw('llhpe.unit_id, 
                    AVG(CASE WHEN target_hour > 0 THEN (ot_hour/man_power) ELSE 0 END) as avg_ot')
                ->leftJoin('line_loading_hour_target_edge as llhte', 'llhpe.id', '=', 'llhte.line_loading_hour_plan_id')
                ->whereIn('llhpe.unit_id', $params['unit'])
                ->where('plan_date', $params['endDate'])
                ->groupBy('llhpe.unit_id')
                ->get()
                ->keyBy('unit_id');
            
            // day absent
            $getDateWiseAbsent = $this->getDatewiseAbsent($params);
            $days = count($getDateWiseAbsent);
            $unitWiseData = collect($params['unit'])
                ->map(function($uk)use($unitWiseEmpData, $mbmData, $ceilData, $aqlData, $prodData, $getOtPlan, $days){
                    $q = $unitWiseEmpData[$uk]??[];
                    $mmrEmp = collect($q)->whereNotIn('as_department_id', [67])->whereNotIn('as_location', [12, 13]);
                    $groupSub = collect($mmrEmp)->groupBy('as_subsection_id', true)->map(function ($q) {
                        return $q->count();
                    });
                    $operator = [138,214,216,219,306,353,356,378,373,472,484];
                    $opr = ($groupSub[138] ?? 0) + ($groupSub[214] ?? 0) + ($groupSub[216] ?? 0) + ($groupSub[219] ?? 0) + ($groupSub[306] ?? 0) + ($groupSub[353] ?? 0) + ($groupSub[356] ?? 0) + ($groupSub[378] ?? 0) + ($groupSub[373] ?? 0) + ($groupSub[472] ?? 0) + ($groupSub[484] ?? 0);
                    $data = [
                        'unit_id' => $uk,
                        'total_onroll' => count($q)??0,
                        'worker_onroll' => collect($q)->where('as_ot', 1)->count()??0,
                        'staff_onroll' => collect($q)->where('as_ot', 0)->count()??0,
                        'total_present' => collect($q)->where('att_status', 'p')->count()??0,
                        'worker_present' => collect($q)->where('att_status', 'p')->where('as_ot', 1)->count()??0,
                        'staff_present' => collect($q)->where('att_status', 'p')->where('as_ot', 0)->count()??0,
                        'total_absent' => collect($q)->where('att_status', 'a')->count()??0,
                        'worker_absent' => collect($q)->where('att_status', 'a')->where('as_ot', 1)->count()??0,
                        'staff_absent' => collect($q)->where('att_status', 'a')->where('as_ot', 0)->count()??0,
                        'total_leave' => collect($q)->where('att_status', 'l')->count()??0,
                        'worker_leave' => collect($q)->where('att_status', 'l')->where('as_ot', 1)->count()??0,
                        'staff_leave' => collect($q)->where('att_status', 'l')->where('as_ot', 0)->count()??0,
                        'total_holiday' => collect($q)->where('att_status', 'h')->count()??0,
                        'worker_holiday' => collect($q)->where('att_status', 'h')->where('as_ot', 1)->count()??0,
                        'staff_holiday' => collect($q)->where('att_status', 'h')->where('as_ot', 0)->count()??0,
                        'mmr' => (($opr > 0 && count($mmrEmp) > 0) && $uk != 8)?round(count($mmrEmp)/$opr, 2):0,
                        'day_ot_hour' => round(collect($q)->sum('ot_hour'))??0,
                        'day_ot_amount' => round(collect($q)->sum('ot_amount'))??0,
                        'day_plan_ot_hour' => round(collect($q)->where('as_ot', 1)->count()*$getOtPlan[$uk]->avg_ot)??0,
                        'mtd_plan_ot_hour' => round((collect($q)->where('as_ot', 1)->count()*$getOtPlan[$uk]->avg_ot)*$days)??0,
                        'mtd_ot_hour' => 0,
                        'day_var_ot_hour' => 0,
                        'mtd_var_ot_hour' => 0,
                    ];
                    if($uk == 1) {
                        $data['mtd_ot_hour'] = $mbmData['cumulativeOt']??0;
                        $data['mtd_ot_amount'] = $mbmData['cumulativeOtAmount']??0;
                    }else if($uk == 2) {
                        $data['mtd_ot_hour'] = $ceilData['cumulativeOt']??0;
                        $data['mtd_ot_amount'] = $ceilData['cumulativeOtAmount']??0;
                    }else if($uk == 3) {
                        $data['mtd_ot_hour'] = $aqlData['cumulativeOt']??0;
                        $data['mtd_ot_amount'] = $aqlData['cumulativeOtAmount']??0;
                    }
                    if($data['day_ot_hour'] > 0 && $data['day_plan_ot_hour'] > 0) {
                        $data['day_var_ot_hour'] = round(($data['day_plan_ot_hour'] / $data['day_ot_hour']) * 100, 2);
                    }
                    if($data['mtd_ot_hour'] > 0 && $data['mtd_plan_ot_hour'] > 0) {
                        $data['mtd_var_ot_hour'] = round(($data['mtd_plan_ot_hour'] / $data['mtd_ot_hour']) * 100, 2);
                    }
                    $data['prod'] = $prodData[$uk]??[];
                    return $data;
                })->keyBy('unit_id');
            
            $unitAttDateOt = [];
            if(!empty($mbmData['date_wise_att'])) {
                $unitAttDateOt[1] = $mbmData['date_wise_att'];
            }
            if(!empty($ceilData['date_wise_att'])) {
                $unitAttDateOt[2] = $ceilData['date_wise_att'];
            }
            if(!empty($aqlData['date_wise_att'])) {
                $unitAttDateOt[3] = $aqlData['date_wise_att'];
            }
            $realignedData = [];
            $unitIds = array_keys($unitAttDateOt);

            foreach ($unitAttDateOt as $unitId => $collection) {
                foreach ($collection as $date => $item) {
                    if (!isset($realignedData[$date])) {
                        $realignedData[$date] = [];
                    }

                    $realignedData[$date][$unitId] = [
                        'ot_hour' => isset($item->ot_hour) ? (float)$item->ot_hour : 0
                    ];
                }
            }

            $data['type'] = 'success';
            $data['values'] = $unitWiseData;
            $data['date_ot'] = $realignedData;
            $data['date_absent'] = $getDateWiseAbsent;
        } catch (\Exception $e) {
            $data['message'] = $e->getMessage();
        }
        return response()->json($data);
    }

    public function hrData(Request $request)
    {
        $data['type'] = 'error';
        try {
            $date = date('Y-m-d', strtotime($request->report_date));
            $startDate = date('Y-m-01', strtotime($request->report_date));
            $endDate = $date;
            $params['unit'] = $request->unit;
            $getEmp = DB::table('hr_as_basic_info')
                ->select('as_id', 'as_ot', 'associate_id', 'as_doj', 'as_status_date', 'as_status', 'as_emp_type_id', 'as_section_id', 'as_subsection_id', 'as_department_id', 'as_designation_id', 'as_location', DB::raw("CASE WHEN as_unit_id IN (1,4,5) then 1 ELSE as_unit_id END AS as_unit_id"))
                ->whereIn('as_unit_id', $params['unit'])
                ->where('as_doj' , '<=', $date)
                ->whereNotIn('as_location', [12,13])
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
                ->cursor();
            $getEmp = collect($getEmp)->keyBy('as_id');
            $getUnitGroupEmp = collect($getEmp)->groupby('as_unit_id', true);
            $unitWiseOtEmp = collect($getEmp)->where('as_ot', 1)->groupby('as_unit_id', true)
                ->map(function($q){
                    return [
                        'ot_emp' => $q->count()
                    ];
                });

            $associates = collect($getEmp)->pluck('associate_id', 'as_id')->toArray();
            $holidayOT = $this->getDashHolidays($date, $getEmp, $associates);
            // get leave by associate_id
            $leave = $this->attendanceRepository->getLeave($date)->toArray();
            $leaveWithKey = $leave;
            if(count($leave) > 0) {
                $leave = array_combine($leave, $leaveWithKey);
            }
            // benefit
            $benAsIds = collect($getEmp)->where('as_ot', 1)->pluck('associate_id')->values();
            $benefit = DB::table('hr_benefits')
                ->select('ben_basic', 'ben_as_id')
                ->whereIn('ben_as_id', $benAsIds)
                ->pluck('ben_basic', 'ben_as_id');
            $params['date'] = $date;
            $params['startDate'] = $startDate;
            $params['endDate'] = $endDate;
            $mbmData = [];
            $ceilData = [];
            $aqlData = [];
            $cewData = [];
            if(in_array(1, $params['unit'])) {
                $mbmData = $this->getAttendanceData('hr_attendance_mbm', $startDate, $date, 1, $unitWiseOtEmp[1]);
            }
            if(in_array(2, $params['unit'])) {
                $ceilData = $this->getAttendanceData('hr_attendance_ceil', $startDate, $date, 2, $unitWiseOtEmp[2]);
            }
            if(in_array(3, $params['unit'])) {
                $aqlData = $this->getAttendanceData('hr_attendance_aql', $startDate, $date, 3, $unitWiseOtEmp[3]);
            }
            if(in_array(8, $params['unit'])) {
                $cewData = $this->getAttendanceData('hr_attendance_cew', $startDate, $date, 8, $unitWiseOtEmp[8]);
            }
            // dd($cewData);
            $getOtPlan = DB::table('line_loading_hour_plan_edge as llhpe')
                ->selectRaw('
                    llhpe.unit_id,
                    plan_date,
                    SUM(CASE WHEN target_hour > 0 THEN ot_hour + IFNULL(night_ot_hour, 0) ELSE 0 END) AS total_ot_hour,
                    SUM(CASE WHEN target_hour > 0 THEN man_power ELSE 0 END) AS total_man_power,
                    SUM(CASE WHEN target_hour > 0 THEN ot_hour + IFNULL(night_ot_hour, 0) ELSE 0 END)
                        / NULLIF(SUM(CASE WHEN target_hour > 0 THEN man_power ELSE 0 END), 0) AS avg_ot,
                    CONCAT(llhpe.unit_id, "|", plan_date) AS unit_plan
                ')
                ->leftJoin('line_loading_hour_target_edge as llhte', 'llhpe.id', '=', 'llhte.line_loading_hour_plan_id')
                ->whereIn('llhpe.unit_id', $params['unit'])
                ->whereBetween('plan_date', [$params['startDate'], $params['endDate']])
                ->groupBy('llhpe.unit_id', 'plan_date')
                ->get();

            $getBudget = DB::table('hr_budget_master as bm')
                ->selectRaw('
                    bm.unit_id,
                    SUM(ot_emp) as total_ot_emp,
                    SUM(non_ot_emp) as total_non_ot_emp,
                    SUM(ot_emp+non_ot_emp) as total_emp
                ')
                ->leftJoin('hr_budget_details as bd', 'bm.id', 'bd.budget_id')
                ->whereNull('bm.end_date')
                ->whereIn('bm.unit_id', $params['unit'])
                ->groupBy('bm.unit_id')
                ->get()
                ->keyBy('unit_id');
            $achieveLookup = [];
            $achieveSectionOt = [];
            foreach ([1 => $mbmData, 2 => $ceilData, 3 => $aqlData, 8 => $cewData] as $unitId => $unitData) {
                foreach ($unitData['date_wise_att'] ?? [] as $date => $obj) {
                    $achieveLookup["$unitId|$date"] = $obj;
                }
                foreach ($unitData['section_ot'] ?? [] as $section => $obj) {
                    $achieveSectionOt[$section][$unitId] = $obj;
                }
            }
            
            $dates = iterator_to_array(new DatePeriod(new DateTime($startDate), new DateInterval('P1D'), new DateTime($endDate . ' +1 day')));
            $attDate = array_map(fn($date) => $date->format('Y-m-d'), $dates);

            // Combine the units to map them with the same unit_id
            $units = array_combine($params['unit'], $params['unit']);

            // Group plan data by unit_plan
            $groupPlan = collect($getOtPlan)->keyBy('unit_plan');

            // Map through each date and unit, and combine the data
            $getOtDateUnitWise = collect($attDate)->mapWithKeys(function ($date) use ($achieveLookup, $params, $units, $groupPlan) {

                if (!isset($units[8]) && in_array(8, $params['unit'])) {
                    $units[8] = (object)[
                        'unit_id' => 8,
                        'plan_date' => $date,
                        'total_ot_hour' => 0,
                        'total_man_power' => 0,
                        'avg_ot' => 3,
                    ];
                }

                $unitsData = collect($units)->map(function ($u, $unitId) use ($achieveLookup, $groupPlan, $date) {
                    $key = "$unitId|$date";
                    $achieve = $achieveLookup[$key] ?? null;
                    $plan = $groupPlan[$key] ?? null;

                    return (object)[
                        'plan_avg_ot'    => $plan->avg_ot ?? ($unitId == 8?3:0),
                        'achieve_avg_ot' => $achieve->avg_ot ?? 0,
                        'ot_emp'         => $achieve->ot_emp ?? 0,
                    ];
                });

                // Return a key-value pair where key is the date and value is the units data collection
                return [$date => $unitsData];
            })->filter(function ($unitsData) {
                // Keep this date only if at least one unit has plan_avg_ot or achieve_avg_ot NOT zero
                return $unitsData->contains(function ($unit) {
                    return ($unit->plan_avg_ot != 0 || $unit->achieve_avg_ot != 0);
                });
            });
            $getOtMtdUnitWise = collect();

            foreach ($params['unit'] as $unitId) {
                $unitGroup = collect($getOtPlan)->filter(fn($row) => $row->unit_id == $unitId);
                $avgPlanOtList = $unitGroup->pluck('avg_ot')->filter();

                // If no plan data and unit_id = 8, use default value
                if ($unitGroup->isEmpty() && $unitId == 8) {
                    $avgPlanOtList = collect([3]);
                }

                $achieveOtList = collect();
                $achieveEmpTotal = 0;
                $achieveOtTotal = 0;

                // Loop over all dates in achieveLookup that match this unit
                foreach ($achieveLookup as $key => $att) {
                    [$achieveUnitId, $date] = explode('|', $key);

                    if ((int)$achieveUnitId === (int)$unitId) {
                        if (isset($att->avg_ot)) {
                            $achieveOtList->push($att->avg_ot);
                        }
                        $achieveEmpTotal += $att->ot_emp ?? 0;
                        $achieveOtTotal += $att->ot_hour ?? 0;
                    }
                }
                // plan
                $totalPlanManPower = collect($unitGroup)->sum('total_man_power');
                $totalOtHour = collect($unitGroup)->sum('total_ot_hour');

                $getOtMtdUnitWise[$unitId] = (object)[
                    'avg_plan_avg_ot'      => ($totalPlanManPower > 0 && $totalOtHour > 0)?round($totalOtHour/$totalPlanManPower, 2):($unitId == 8?3:0),
                    // 'avg_plan_avg_ot'      => $avgPlanOtList->count()
                    //     ? round($avgPlanOtList->avg(), 2)
                    //     : 0,
                    // 'avg_achieve_avg_ot'   => $achieveOtList->count()
                    //     ? round($achieveOtList->avg(), 2)
                    //     : 0,
                    'avg_achieve_avg_ot'   => round($achieveOtTotal/$achieveEmpTotal, 2),
                    'total_achieve_ot_emp' => $achieveEmpTotal,
                    'total_achieve_ot_hour' => $achieveOtTotal,
                ];
            }

            /*$getOtMtdUnitWise = collect($getOtPlan)
                ->groupBy('unit_id')
                ->map(function($unitGroup, $unitId) use ($achieveLookup) {
                    $avgPlanOtList = $unitGroup->pluck('avg_ot')->filter();

                    $achieveOtList = collect();
                    $achieveEmpTotal = 0;

                    foreach ($unitGroup as $item) {
                        $key = "$unitId|{$item->plan_date}";
                        $att = $achieveLookup[$key] ?? null;
                        if ($att) {
                            $achieveOtList->push($att->avg_ot);
                            $achieveEmpTotal += $att->ot_emp ?? 0;
                        }
                    }

                    return (object)[
                        'avg_plan_avg_ot'     => $avgPlanOtList->count()
                            ? round($avgPlanOtList->avg(), 2)
                            : 0,
                        'avg_achieve_avg_ot'  => $achieveOtList->count()
                            ? round($achieveOtList->avg(), 2)
                            : 0,
                        'total_achieve_ot_emp' => $achieveEmpTotal,
                    ];
                });*/
            
            collect($getEmp)->map(function($q)use($mbmData, $ceilData, $aqlData, $cewData, $leave, $holidayOT, $benefit){
                $workingHour = 0;
                $otHour = 0;
                $att_status = 'a';
                if(!empty($mbmData['att'][$q->as_id])) {
                    $att_status = 'p';
                    $otHour = $mbmData['att'][$q->as_id]->ot_hour??0;
                    $workingHour = $mbmData['att'][$q->as_id]->working_hour??0;
                }else if(!empty($ceilData['att'][$q->as_id])) {
                    $att_status = 'p';
                    $otHour = $ceilData['att'][$q->as_id]->ot_hour??0;
                    $workingHour = $ceilData['att'][$q->as_id]->working_hour??0;
                }else if(!empty($aqlData['att'][$q->as_id])) {
                    $att_status = 'p';
                    $otHour = $aqlData['att'][$q->as_id]->ot_hour??0;
                    $workingHour = $aqlData['att'][$q->as_id]->working_hour??0;
                }else if(!empty($cewData['att'][$q->as_id])) {
                    $att_status = 'p';
                    $otHour = $cewData['att'][$q->as_id]->ot_hour??0;
                    $workingHour = $cewData['att'][$q->as_id]->working_hour??0;
                }else if(!empty($leave[$q->associate_id])) {
                    $att_status = 'l';
                }else if(!empty($holidayOT['ot'][$q->associate_id])) {
                    $att_status = 'h';
                }else if(!empty($holidayOT['holiday'][$q->associate_id])) {
                    $att_status = 'h';
                }
                $q->att_status = $att_status;
                $q->ot_hour = $otHour;
                $q->working_hour = $workingHour;
                if($q->ot_hour > 0) {
                    $q->ot_amount = $q->ot_hour*((($benefit[$q->associate_id]??1)/208)*2);
                }else {
                    $q->ot_amount = 0;
                }
                return $q;
            });
            $unitWiseEmpData = collect($getEmp)->groupby('as_unit_id', true);
            
            $operatorSubsections = [138, 214, 216, 219, 306, 353, 356, 378, 373, 472, 484];
            $unitMtdDataMap = [
                1 => $mbmData,
                2 => $ceilData,
                3 => $aqlData,
                8 => $cewData
            ];

            // Map over units
            $unitWiseData = collect($params['unit'])->map(function($uk) use (
                $unitWiseEmpData, $getOtPlan, $params, $getOtDateUnitWise, 
                $getOtMtdUnitWise, $unitMtdDataMap, $operatorSubsections, $cewData, $getBudget
            ) {
                $q = $unitWiseEmpData[$uk] ?? [];

                // $mmrEmp = collect($q)
                //     ->whereNotIn('as_department_id', [67])
                //     ->whereNotIn('as_location', [12, 13]);
                if(isset($unitMtdDataMap[$uk]['att'])) {
                    $mmrEmp = collect($unitMtdDataMap[$uk]['att'])
                        ->whereNotIn('as_department_id', [67])
                        ->whereNotIn('as_location', [12, 13]);
                }

                $groupSub = $mmrEmp->groupBy('as_subsection_id', true)->map->count();
                // dd($groupSub, $unitMtdDataMap[$uk]['att'], $unitWiseEmpData[$uk]);
                // Calculate total operators from given subsection IDs
                $opr = collect($operatorSubsections)->sum(function ($subId) use ($groupSub) {
                    return $groupSub[$subId] ?? 0;
                });
                $budget = $getBudget[$uk] ?? null;
                $data = [
                    'unit_id' => $uk,
                    'total_budget'     => $budget->total_emp ?? 0,
                    'total_ot_budget'  => $budget->total_ot_emp ?? 0,
                    'total_non_ot_budget' => $budget->total_non_ot_emp ?? 0,
                    'total_onroll'     => count($q),
                    'worker_onroll'    => collect($q)->where('as_ot', 1)->count(),
                    'staff_onroll'     => collect($q)->where('as_ot', 0)->count(),
                    'total_present'    => collect($q)->where('att_status', 'p')->count(),
                    'worker_present'   => collect($q)->where('att_status', 'p')->where('as_ot', 1)->count(),
                    'staff_present'    => collect($q)->where('att_status', 'p')->where('as_ot', 0)->count(),
                    'total_absent'     => collect($q)->where('att_status', 'a')->count(),
                    'worker_absent'    => collect($q)->where('att_status', 'a')->where('as_ot', 1)->count(),
                    'staff_absent'     => collect($q)->where('att_status', 'a')->where('as_ot', 0)->count(),
                    'total_leave'      => collect($q)->where('att_status', 'l')->count(),
                    'worker_leave'     => collect($q)->where('att_status', 'l')->where('as_ot', 1)->count(),
                    'staff_leave'      => collect($q)->where('att_status', 'l')->where('as_ot', 0)->count(),
                    'total_holiday'    => collect($q)->where('att_status', 'h')->count(),
                    'worker_holiday'   => collect($q)->where('att_status', 'h')->where('as_ot', 1)->count(),
                    'staff_holiday'    => collect($q)->where('att_status', 'h')->where('as_ot', 0)->count(),
                    'mmr'              => ($opr > 0 && count($mmrEmp) > 0 && $uk != 8) ? round(count($mmrEmp) / $opr, 2) : 0,
                    'day_ot_hour'      => round(collect($q)->sum('ot_hour')),
                    'day_ot_amount'    => round(collect($q)->sum('ot_amount')),
                    'day_plan_ot_hour' => isset($getOtDateUnitWise[$params['date']][$uk]) 
                                            ? round($getOtDateUnitWise[$params['date']][$uk]->plan_avg_ot * $getOtDateUnitWise[$params['date']][$uk]->ot_emp, 2)
                                            : 0,
                    'mtd_plan_ot_hour' => isset($getOtMtdUnitWise[$uk]) 
                                            ? round($getOtMtdUnitWise[$uk]->avg_plan_avg_ot * $getOtMtdUnitWise[$uk]->total_achieve_ot_emp, 2)
                                            : 0,
                    'mtd_ot_hour'      => 0,
                    'day_avg_ot_plan'  => isset($getOtDateUnitWise[$params['date']][$uk])?$getOtDateUnitWise[$params['date']][$uk]->plan_avg_ot:0,
                    'day_avg_ot_achive'  => isset($getOtDateUnitWise[$params['date']][$uk])?$getOtDateUnitWise[$params['date']][$uk]->achieve_avg_ot:0,
                    'day_var_ot_hour'  => isset($getOtDateUnitWise[$params['date']][$uk]) 
                                            ? round($getOtDateUnitWise[$params['date']][$uk]->achieve_avg_ot - $getOtDateUnitWise[$params['date']][$uk]->plan_avg_ot, 2)
                                            : 0,
                    'mtd_var_ot_hour'  => isset($getOtMtdUnitWise[$uk]) 
                                            ? round($getOtMtdUnitWise[$uk]->avg_achieve_avg_ot - $getOtMtdUnitWise[$uk]->avg_plan_avg_ot, 2)
                                            : 0,
                    'mtd_avg_ot_plan'  => isset($getOtMtdUnitWise[$uk])?$getOtMtdUnitWise[$uk]->avg_plan_avg_ot:0,
                    'mtd_avg_ot_achive'  => isset($getOtMtdUnitWise[$uk])?$getOtMtdUnitWise[$uk]->avg_achieve_avg_ot:0,
                ];
                if($uk == 8) {
                    $data['day_plan_ot_hour'] = collect($q)->where('as_ot', 1)->count()*3;
                    $data['mtd_plan_ot_hour'] = (collect($q)->where('as_ot', 1)->count()*count($cewData['date_wise_att']))*3;
                }
                // Add MTD OT hour and amount if available in map
                if (isset($unitMtdDataMap[$uk])) {
                    $data['mtd_ot_hour'] = $unitMtdDataMap[$uk]['cumulativeOt'] ?? 0;
                    $data['mtd_ot_amount'] = $unitMtdDataMap[$uk]['cumulativeOtAmount'] ?? 0;
                }

                return $data;
            })->keyBy('unit_id');

            // Attendance date OT setup
            $unitAttDateOt = collect($unitMtdDataMap)->mapWithKeys(function ($data, $unitId) {
                return !empty($data['date_wise_att']) ? [$unitId => $data['date_wise_att']] : [];
            })->toArray();
            // dd($getOtDateUnitWise);
            $data['type'] = 'success';
            $data['values'] = $unitWiseData;
            $data['date_ot'] = $getOtDateUnitWise;
            $data['section_ot'] = $achieveSectionOt;
            // $data['date_absent'] = $getDateWiseAbsent;
        } catch (\Exception $e) {
            $data['message'] = $e->getMessage();
        }
        return response()->json($data);
    }

    public function hrAbsentData(Request $request)
    {
        $data['type'] = 'error';
        try {
            $date = date('Y-m-d', strtotime($request->report_date));
            $startDate = date('Y-m-01', strtotime($request->report_date));
            $endDate = $date;
            $params['unit'] = $request->unit;
            
            $params['date'] = $date;
            $params['startDate'] = $startDate;
            $params['endDate'] = $endDate;
            
            // day absent
            $date_absent = $this->getDatewiseAbsent($params);
            return $this->response->jsonRespond($date_absent, '');
        } catch (\Exception $e) {
            return $this->response->jsonRespond([], $e->getMessage(), 'error', 500);
        }
    }

    public function prodLoadData(Request $request)
    {
        try {
            $date = date('Y-m-d', strtotime($request->report_date));
            $startDate = date('Y-m-01', strtotime($request->report_date));
            $endDate = $date;
            $params['unit'] = array_diff($request->unit, ['8']);
            $params['date'] = $date;
            $params['startDate'] = $startDate;
            $params['endDate'] = $endDate;
            $prodData = $this->getProdData($params);
            $data['values'] = $prodData;
            return $this->response->jsonRespond($data, '');
        } catch (\Exception $e) {
            return $this->response->jsonRespond([], $e->getMessage(), 'error', 500);
        }
    }

    public function getUnitMmr($proData='')
    {
        $groupSub = collect($proData)->groupBy('as_subsection_id', true)->map(function ($q) {
            return $q->count();
        });
        //$opr = [138,214,216,219,229,231,306,343,349,351,353,356,378,373, 472];
        $operator = [138,214,216,219,306,353,356,378,373,472,484];
        $opr = ($groupSub[138] ?? 0) + ($groupSub[214] ?? 0) + ($groupSub[216] ?? 0) + ($groupSub[219] ?? 0) + ($groupSub[306] ?? 0) + ($groupSub[353] ?? 0) + ($groupSub[356] ?? 0) + ($groupSub[378] ?? 0) + ($groupSub[373] ?? 0) + ($groupSub[472] ?? 0) + ($groupSub[484] ?? 0);
        return $opr;
        $getSubSection = subSection_by_id();
        $getSection = section_by_id();
        $oprWiseCount = collect($operator)->map(function ($subSectionId) use ($groupSub, $getSubSection, $getSection) {
            $subSection = $getSubSection[$subSectionId] ?? null;

            if (!$subSection) {
                return null;
            }

            $sectionId = $subSection['hr_subsec_section_id'] ?? null;
            $sectionName = $getSection[$sectionId]['hr_section_name'] ?? '';
            $subSectionName = $subSection['hr_subsec_name'] ?? '';
            $label = "{$sectionName}-{$subSectionName}";

            $count = isset($groupSub[$subSectionId]) ? $groupSub[$subSectionId] : 0;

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
        })->values();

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
            return $this->response->jsonRespond($date_absent, '');
        } catch (\Exception $e) {
            return $this->response->jsonRespond([], $e->getMessage(), 'error', 500);
        }
    }

    public function getDatewiseDetailsAbsent($params='')
    {
        // dd($params);
        $start = microtime(true);

        // Prepare date range
        $period = CarbonPeriod::create($params['startDate'], $params['endDate']);
        $dateRange = collect($period)->map(fn($d) => $d->toDateString())->reverse()->values();
        $dateRange = array_values(array_diff($dateRange->toArray(), [now()->toDateString()]));
        // dd($dateRange);
        $unitTables = [
            1 => 'hr_attendance_mbm',
            2 => 'hr_attendance_ceil',
            3 => 'hr_attendance_aql',
            8 => 'hr_attendance_cew',
        ];
        $units     = $params['unit'];
        // Step 1: Load all employee data, grouped by unit
        $allEmployees = DB::table('hr_as_basic_info')
            ->whereIn('as_unit_id', $units)
            ->select(
                'as_id', 'associate_id', 'as_doj', 'as_status', 'as_status_date', 'shift_roaster_status', 'as_location',
                'as_unit_id',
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
        /*if (!in_array(10, $units)) {
            $tables[] = 'hr_attendance';
        }*/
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
        /*foreach ($unitTables as $unitId => $table) {
            $attendanceData = DB::table($table)
                ->whereBetween('in_date', [$params['startDate'], $params['endDate']])
                ->select('as_id', 'in_date')
                ->get()
                ->groupBy('in_date');

            foreach ($attendanceData as $date => $records) {
                $allAttendance[$date][$unitId] = $records->pluck('as_id')->toArray();
            }
        }*/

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
                $presentList = $allAttendance[$d] ?? [];

                foreach ($valid as $e) {
                    $isPresent = in_array($e->as_id, $presentList);
                    $isHoliday = in_array($e->associate_id, $dailyHoliday) || ($e->shift_roaster_status == 0 && $isYearlyHoliday);
                    $isLeave = isset($leaveLookup[$e->associate_id]);

                    if ($isPresent) $present++;
                    elseif ($isHoliday) $holiday++;
                    elseif ($isLeave) $leave++;
                    else $absent++;
                }

                $results[date('M-d', strtotime($d))][$unitId] = [
                    'unit_id' => $unitId,
                    'total_count' => $total,
                    'present_count' => $present,
                    'holiday_count' => $holiday,
                    'leave_count' => $leave,
                    'absent_count' => $absent,
                    'absent_percent' => round(($absent / $total) * 100, 2),
                ];

            }
        }

        return $results;
        
        $end = microtime(true); // End time
        $executionTime = $end - $start; // Time in seconds
        dd($executionTime, $results);
        return $results;
    }

    public function getDatewiseAbsent($params='')
    {
        $start = microtime(true);
        $dayEarliy = date('Y-m-d', strtotime('-1 day', strtotime($params['endDate'])));
        $end = $dayEarliy;

        if ($params['startDate'] > $dayEarliy) {
            return [];
        }

        // Prepare date range
        $period = CarbonPeriod::create($params['startDate'], $dayEarliy);
        $dateRange = collect($period)->map(fn($d) => $d->toDateString())->reverse()->values();

        $unitTables = [
            1 => 'hr_attendance_mbm',
            2 => 'hr_attendance_ceil',
            3 => 'hr_attendance_aql',
            8 => 'hr_attendance_cew',
        ];

        // Step 1: Load all employee data, grouped by unit
        $allEmployees = DB::table('hr_as_basic_info')
            ->whereIn('as_unit_id', array_keys($unitTables))
            ->select('as_id', 'associate_id', 'as_unit_id', 'as_doj', 'as_status', 'as_status_date', 'shift_roaster_status', 'as_location')
            ->whereNotIn('as_status', [0])
            ->get()
            ->groupBy('as_unit_id');

        // Step 2: Preload all attendance data for all units and date range
        $allAttendance = [];
        foreach ($unitTables as $unitId => $table) {
            $attendanceData = DB::table($table)
                ->whereBetween('in_date', [$params['startDate'], $dayEarliy])
                ->select('as_id', 'in_date')
                ->get()
                ->groupBy('in_date');

            foreach ($attendanceData as $date => $records) {
                $allAttendance[$date][$unitId] = $records->pluck('as_id')->toArray();
            }
        }

        // Step 3: Preload all holiday and leave data
        $holidayData = DB::table('holiday_roaster')
            ->whereBetween('date', [$params['startDate'], $dayEarliy])
            ->whereIn('remarks', ['OT', 'Holiday'])
            ->select('date', 'as_id')
            ->get()
            ->groupBy('date');

        $yearlyHolidays = DB::table('hr_yearly_holiday_planner')
            ->whereBetween('hr_yhp_dates_of_holidays', [$params['startDate'], $dayEarliy])
            ->where('hr_yhp_open_status', 0)
            ->pluck('hr_yhp_dates_of_holidays')
            ->toArray();
        $yearlyHolidayLookup = array_flip($yearlyHolidays);

        $leaveData = DB::table('hr_leave')
            ->where('leave_from', '<=', $dayEarliy)
            ->where('leave_to', '>=', $params['startDate'])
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

            foreach ($unitTables as $unitId => $table) {
                $employees = $allEmployees[$unitId] ?? collect();

                // Filter valid employees once per date
                // $valid = $employees->filter(function ($e) use ($d) {
                //     return $e->as_doj <= $d && (
                //         $e->as_status == 1 || 
                //         (in_array($e->as_status, [2,3,4,5,6,7,8]) && $e->as_status_date > $d)
                //     );
                // })->values();
                $valid = $employees->filter(function ($e) use ($d) {
                    return !in_array($e->as_location, [12,13]) && 
                           $e->as_doj <= $d && (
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
                $presentList = $allAttendance[$d][$unitId] ?? [];

                foreach ($valid as $e) {
                    $isPresent = in_array($e->as_id, $presentList);
                    $isHoliday = in_array($e->associate_id, $dailyHoliday) || ($e->shift_roaster_status == 0 && $isYearlyHoliday);
                    $isLeave = isset($leaveLookup[$e->associate_id]);

                    if ($isPresent) $present++;
                    elseif ($isHoliday) $holiday++;
                    elseif ($isLeave) $leave++;
                    else $absent++;
                }

                $results[date('M-d', strtotime($d))][$unitId] = [
                    'unit_id' => $unitId,
                    'total_count' => $total,
                    'present_count' => $present,
                    'holiday_count' => $holiday,
                    'leave_count' => $leave,
                    'absent_count' => $absent,
                    'absent_percent' => round(($absent / $total) * 100, 2),
                ];
            }
        }
        return $results;
        /*$dayEarliy = date('Y-m-d', strtotime('-1 day', strtotime($params['endDate'])));
        $end = $dayEarliy;
        if($params['startDate'] > $dayEarliy) {
            return [];
        }
        $period = CarbonPeriod::create($params['startDate'], $dayEarliy);
        $dateRange = [];
        $unitTables = [
            1 => 'hr_attendance_mbm',
            2 => 'hr_attendance_ceil',
            3 => 'hr_attendance_aql',
            8 => 'hr_attendance_cew',
        ];
        $results = [];


        // Gather all employees once, grouped by unit
        $allEmployees = DB::table('hr_as_basic_info')
            ->whereIn('as_unit_id', array_keys($unitTables))
            ->select('as_id', 'associate_id', 'as_unit_id', 'as_doj', 'as_status', 'as_status_date', 'shift_roaster_status')
            ->whereNotIn('as_status', [0])
            ->get()
            ->groupBy('as_unit_id');

        $results = [];
        foreach ($period as $date) {
            array_unshift($dateRange, $date->toDateString());
        }

        foreach ($dateRange as $d) {
            // Preload once per day for all units
            $dailyAttendance = [];
            foreach ($unitTables as $unitId => $attTable) {
                $dailyAttendance[$unitId] = DB::table($attTable)
                    ->where('in_date', $d)
                    ->pluck('as_id')
                    ->toArray();
            }

            $dailyHoliday = DB::table('holiday_roaster')
                ->where('date', $d)
                ->whereIn('remarks', ['OT', 'Holiday'])
                ->pluck('as_id')
                ->toArray();

            $isYearlyHoliday = DB::table('hr_yearly_holiday_planner')
                ->where('hr_yhp_dates_of_holidays', $d)
                ->where('hr_yhp_open_status', 0)
                ->exists();

            $dailyLeave = DB::table('hr_leave')
                ->where('leave_from', '<=', $d)
                ->where('leave_to', '>=', $d)
                ->pluck('leave_ass_id')
                ->toArray();

            foreach ($unitTables as $unitId => $attTable) {
                $employees = $allEmployees[$unitId] ?? collect();

                // Filter valid employees
                $valid = $employees->filter(function ($e) use ($d) {
                    if ($e->as_doj > $d) return false;
                    if ($e->as_status == 1) return true;
                    return in_array($e->as_status, [2,3,4,5,6,7,8]) && $e->as_status_date > $d;
                })->values();

                $total = $valid->count();
                if ($total === 0) {
                    $results[$d][$unitId] = [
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

                foreach ($valid as $e) {
                    $isPresent = in_array($e->as_id, $dailyAttendance[$unitId] ?? []);
                    $isHoliday = in_array($e->associate_id, $dailyHoliday) || ($e->shift_roaster_status == 0 && $isYearlyHoliday);
                    $isLeave = in_array($e->associate_id, $dailyLeave);

                    if ($isPresent) $present++;
                    elseif ($isHoliday) $holiday++;
                    elseif ($isLeave) $leave++;
                    else $absent++;
                }
                $dateFormat = date('M-d', strtotime($d));
                $results[$dateFormat][$unitId] = [
                    'unit_id'       => $unitId,
                    'total_count'   => $total,
                    'present_count' => $present,
                    'holiday_count' => $holiday,
                    'leave_count'   => $leave,
                    'absent_count'  => $absent,
                    'absent_percent'=> round(($absent / $total) * 100, 2),
                ];
            }
        }*/

        /*foreach ($period as $date) {
            $d = $date->toDateString();
            foreach ($unitTables as $unitId => $attTable) {
                $employees = $allEmployees[$unitId] ?? collect();

                // Filter only active employees as of this date
                $valid = $employees->filter(function ($e) use ($d) {
                    if ($e->as_doj > $d) return false;
                    if ($e->as_status == 1) return true;
                    return in_array($e->as_status, [2,3,4,5,6,7,8]) && $e->as_status_date > $d;
                })->values();

                $total = $valid->count();
                if ($total === 0) {
                    $results[$d][$unitId] = [
                        'unit_id' => $unitId,
                        'total' => 0,'present' => 0,'holiday' => 0,'leave' => 0,'absent' => 0,'percent_absent' => 0
                    ];
                    continue;
                }

                $asIds = $valid->pluck('as_id')->toArray();
                $assocIds = $valid->pluck('associate_id')->toArray();

                // Query eligible entries
                $presentIds = DB::table($attTable)
                    ->where('in_date', $d)->whereIn('as_id', $asIds)
                    ->pluck('as_id')->unique()->toArray();

                $holidayIds = DB::table('holiday_roaster')
                    ->where('date', $d)->whereIn('remarks', ['OT','Holiday'])
                    ->whereIn('as_id', $assocIds)
                    ->pluck('as_id')->unique()->toArray();

                $yearlyHoliday = DB::table('hr_yearly_holiday_planner')
                    ->where('hr_yhp_dates_of_holidays',$d)
                    ->where('hr_yhp_open_status',0)
                    ->exists();

                $leaveIds = DB::table('hr_leave')
                    ->where('leave_from','<=',$d)->where('leave_to','>=',$d)
                    ->whereIn('leave_ass_id',$assocIds)
                    ->pluck('leave_ass_id')->unique()->toArray();

                // Apply priority logic
                $present = $holiday = $leave = $absent = 0;
                foreach ($valid as $e) {
                    if (in_array($e->as_id, $presentIds)) {
                        $present++;
                    } elseif (in_array($e->associate_id, $holidayIds)
                              || ($e->shift_roaster_status == 0 && $yearlyHoliday)) {
                        $holiday++;
                    } elseif (in_array($e->associate_id, $leaveIds)) {
                        $leave++;
                    } else {
                        $absent++;
                    }
                }

                $results[$d][$unitId] = [
                    'unit_id'       => $unitId,
                    'total_count'   => $total,
                    'present_count' => $present,
                    'holiday_count' => $holiday,
                    'leave_count'   => $leave,
                    'absent_count'  => $absent,
                    'absent_percent'=> round(($absent / $total) * 100, 2),
                ];
            }
        }*/
        // return $results;

        $end = microtime(true); // End time
        $executionTime = $end - $start; // Time in seconds
        dd($executionTime, $results);



        /*foreach ($period as $date) {
            $date = $date->toDateString();

            foreach ($unitTables as $unitId => $attendanceTable) {

                // Total active employees in this unit on this date
                $totalEmployees = DB::table('hr_as_basic_info')
                    ->where('as_doj', '<=', $date)
                    ->where('as_unit_id', $unitId)
                    ->where(function ($q) use ($date) {
                        $q->where('as_status', 1)
                          ->orWhere(function ($q2) use ($date) {
                              $q2->whereIn('as_status', [2,3,4,5,6,7,8])
                                 ->where('as_status_date', '>', $date);
                          });
                    })
                    ->count();

                // Base employee query
                $employees = DB::table('hr_as_basic_info AS e')
                    ->where('e.as_unit_id', $unitId)
                    ->where('e.as_doj', '<=', $date)
                    ->where(function ($q) use ($date) {
                        $q->where('as_status', 1)
                          ->orWhere(function ($q2) use ($date) {
                              $q2->whereIn('as_status', [2,3,4,5,6,7,8])
                                 ->where('as_status_date', '>', $date);
                          });
                    });

                // LEAVE count
                $leaveCount = (clone $employees)
                    ->join('hr_leave AS l', function ($join) use ($date) {
                        $join->on('l.leave_ass_id', '=', 'e.associate_id')
                             ->where('l.leave_from', '<=', $date)
                             ->where('l.leave_to', '>=', $date);
                    })
                    ->count();

                // HOLIDAY count
                $holidayCount = (clone $employees)
                    ->join('holiday_roaster AS h', function ($join) use ($date) {
                        $join->on('h.as_id', '=', 'e.associate_id')
                             ->where('h.date', $date)
                             ->whereIn('h.remarks', ['OT', 'Holiday']);
                    })
                    ->count();

                // ABSENT count
                $absenteesQuery = (clone $employees)
                    ->leftJoin("{$attendanceTable} AS a", function ($join) use ($date) {
                        $join->on('a.as_id', '=', 'e.as_id')
                             ->where('a.in_date', $date);
                    })
                    ->leftJoin('holiday_roaster AS h', function ($join) use ($date) {
                        $join->on('h.as_id', '=', 'e.associate_id')
                             ->where('h.date', $date)
                             ->whereIn('h.remarks', ['OT', 'Holiday']);
                    })
                    ->leftJoin('hr_yearly_holiday_planner AS hy', function ($join) use ($date) {
                        $join->on(DB::raw("'$date'"), '=', 'hy.hr_yhp_dates_of_holidays')
                             ->where('hy.hr_yhp_open_status', 0);
                    })
                    ->leftJoin('hr_leave AS l', function ($join) use ($date) {
                        $join->on('l.leave_ass_id', '=', 'e.associate_id')
                             ->where('l.leave_from', '<=', $date)
                             ->where('l.leave_to', '>=', $date);
                    })
                    ->whereNull('a.as_id') // Not present
                    ->whereNull('h.as_id') // Not in holiday roaster
                    ->where('e.shift_roaster_status', 0)
                    ->whereNull('hy.hr_yhp_dates_of_holidays') // Not yearly holiday
                    ->whereNull('l.leave_ass_id') // Not on leave
                    ->select('e.as_id');

                $absentCount = DB::table(DB::raw("({$absenteesQuery->toSql()}) as sub"))
                    ->mergeBindings($absenteesQuery)
                    ->count();

                $absentPercent = $totalEmployees > 0
                    ? round(($absentCount / $totalEmployees) * 100, 2)
                    : 0;

                $results[$date][$unitId] = [
                    'unit_id'         => $unitId,
                    'total_employees' => $totalEmployees,
                    'absent_count'    => $absentCount,
                    'absent_percent'  => $absentPercent,
                    'leave_count'     => $leaveCount,
                    'holiday_count'   => $holidayCount,
                ];
            }
        }*/
        // return $results;
        $end = microtime(true); // End time
        $executionTime = $end - $start; // Time in seconds
        dd($executionTime, $results);
        /*foreach ($period as $date) {
            $date = $date->toDateString();
            foreach ($unitTables as $unitId => $attendanceTable) {
                $totalEmployees = DB::table('hr_as_basic_info')
                    ->where('as_doj' , '<=', $date)
                    ->where('as_unit_id', $unitId)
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
                    ->count();

                // Absentees in this unit
                $employees = DB::table('hr_as_basic_info AS e')
                    ->where('e.as_unit_id', $unitId)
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
                    });

                $absenteesQuery = $employees
                    ->leftJoin("{$attendanceTable} AS a", function ($join) use ($date) {
                        $join->on('a.as_id', '=', 'e.as_id')
                             ->where('a.in_date', $date);
                    })
                    ->leftJoin('holiday_roaster AS h', function ($join) use ($date) {
                        $join->on('h.as_id', '=', 'e.associate_id')
                             ->where('h.date', $date)
                             ->whereIn('h.remarks', ['OT', 'Holiday']);
                    })
                    ->leftJoin('hr_yearly_holiday_planner AS hy', function ($join) use ($date) {
                        $join->on(DB::raw("'$date'"), '=', 'hy.hr_yhp_dates_of_holidays')
                             ->where('hy.hr_yhp_open_status', 0);
                    })
                    ->leftJoin('hr_leave AS l', function ($join) use ($date) {
                        $join->on('l.leave_ass_id', '=', 'e.associate_id')
                            ->where('l.leave_from', '>=', $date)
                            ->where('l.leave_to', '<=', $date);
                    })
                    ->whereNull('a.as_id') // Not present
                    ->whereNull('l.leave_ass_id') // Not on leave
                    ->whereNull('h.as_id') // Not in holiday roaster
                    ->where('e.shift_roaster_status', 0)
                    ->whereNull('hy.hr_yhp_dates_of_holidays') // Not in yearly holidays
                    ->select('e.as_id');

                $absentCount = DB::table(DB::raw("({$absenteesQuery->toSql()}) as sub"))
                    ->mergeBindings($absenteesQuery)
                    ->count();

                $absentPercent = $totalEmployees > 0
                    ? round(($absentCount / $totalEmployees) * 100, 2)
                    : 0;

                $results[$date][$unitId] = [
                    'unit_id' => $unitId,
                    'total_employees' => $totalEmployees,
                    'absent_count' => $absentCount,
                    'absent_percent' => $absentPercent
                ];
            }

        }*/
        /*$allEmployees = DB::table('hr_as_basic_info')
            ->select('as_id', 'associate_id', 'as_unit_id', 'as_doj', 'as_status', 'as_status_date', 'shift_roaster_status')
            ->where('as_doj', '<=', $dayEarliy)
            ->whereIn('as_unit_id', array_keys($unitTables))
            ->get()
            ->groupBy('as_unit_id');
        foreach ($period as $date) {
            $dateStr = $date->toDateString();
            
            // Load all holidays and leaves for that day just once
            $holidayRoster = DB::table('holiday_roaster')
                ->where('date', $dateStr)
                ->whereIn('remarks', ['OT', 'Holiday'])
                ->pluck('as_id')
                ->toArray();

            $yearlyHolidays = DB::table('hr_yearly_holiday_planner')
                ->where('hr_yhp_dates_of_holidays', $dateStr)
                ->where('hr_yhp_open_status', 0)
                ->exists();

            $leaves = DB::table('hr_leave')
                ->where('leave_from', '<=', $dateStr)
                ->where('leave_to', '>=', $dateStr)
                ->pluck('leave_ass_id')
                ->toArray();

            foreach ($unitTables as $unitId => $attendanceTable) {
                $unitEmployees = $allEmployees[$unitId] ?? collect();

                // Filter valid employees by date status
                $validEmployees = $unitEmployees->filter(function ($emp) use ($dateStr) {
                    if ($emp->as_status == 1) return true;
                    if (in_array($emp->as_status, [2,3,4,5,6,7,8]) && $emp->as_status_date > $dateStr) return true;
                    return false;
                });

                $totalEmployees = $validEmployees->count();

                if ($totalEmployees == 0) {
                    $results[$dateStr][$unitId] = [
                        'unit_id' => $unitId,
                        'total_employees' => 0,
                        'absent_count' => 0,
                        'absent_percent' => 0,
                    ];
                    continue;
                }

                // Get attendance IDs for the day for this unit
                $presentIds = DB::table($attendanceTable)
                    ->where('in_date', $dateStr)
                    ->pluck('as_id')
                    ->toArray();

                $absentCount = $validEmployees->filter(function ($emp) use ($presentIds, $holidayRoster, $yearlyHolidays, $leaves, $dateStr) {
                    if (in_array($emp->as_id, $presentIds)) return false; // Present
                    if (in_array($emp->associate_id, $holidayRoster)) return false; // Holiday Roster
                    if (in_array($emp->associate_id, $leaves)) return false; // On Leave
                    if ($emp->shift_roaster_status == 0 && $yearlyHolidays) return false; // Yearly holiday for static shifts
                    return true;
                })->count();

                $absentPercent = round(($absentCount / $totalEmployees) * 100, 2);

                $results[$dateStr][$unitId] = [
                    'unit_id' => $unitId,
                    'total_employees' => $totalEmployees,
                    'absent_count' => $absentCount,
                    'absent_percent' => $absentPercent,
                ];
            }
        }*/
        $end = microtime(true); // End time
        $executionTime = $end - $start; // Time in seconds
        dd($executionTime, $results);
        return $results;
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

    public function getAttendanceData($tableName, $startDate, $date, $unitId, $otEmp = 0)
    {
        // 1. Get cumulative data (total hours, OT hours, OT amount)
        $data = DB::table("$tableName as m")
            ->selectRaw("
                ROUND(SUM((TIMESTAMPDIFF(MINUTE, m.in_time, m.out_time) - m.break_minute) / 60), 2) as hours,
                SUM(m.ot_hour) as ot_hour,
                SUM(m.ot_hour * ((ben.ben_basic / 208) * 2)) as ot_amount
            ")
            ->leftJoin('hr_as_basic_info as b', 'm.as_id', '=', 'b.as_id')
            ->leftJoin('hr_benefits as ben', 'b.associate_id', '=', 'ben.ben_as_id')
            ->whereBetween('m.in_date', [$startDate, $date])
            ->first();

        // 2. Date-wise attendance data
        $dateWiseAtt = DB::table($tableName.' as m')
            ->selectRaw('in_date, 
                ROUND(SUM((TIMESTAMPDIFF(MINUTE, in_time, out_time) - break_minute) / 60), 2) as hours, 
                SUM(ot_hour) as ot_hour, 
                AVG(ot_hour) as avg_ot, 
                count(*) as ot_emp')
            ->leftJoin('hr_as_basic_info as b', 'm.as_id', 'b.as_id')
            ->whereBetween('in_date', [$startDate, $date])
            ->where('b.as_ot', 1)
            ->groupBy('in_date')
            ->get()
            ->keyBy('in_date');

        // 3. Get section data for OT calculations
        $getSection = collect(section_by_id())->pluck('hr_section_name', 'hr_section_id');

        // 4. Section-wise OT (achieved and planned)
        if($unitId == 8) {
            $sectionWiseOt['WASHING'] = [
                'name' => 'WASHING',
                'plan_ot_hour' => 3,
                'achive_ot_hour' => $dateWiseAtt[$date]->avg_ot ?? 0
            ];
        } else {
            $resultSecOt = DB::table($tableName.' as m')
                ->selectRaw('
                    b.as_section_id, 
                    SUM(ot_hour) as ot_hour,
                    AVG(CASE WHEN b.as_ot = 1 THEN m.ot_hour END) as avg_ot,
                    CASE 
                        WHEN b.as_section_id IN (170,124) THEN 124
                        WHEN b.as_section_id IN (126,168) THEN 126
                        WHEN b.as_section_id IN (131,210,173) THEN 131
                        WHEN b.as_section_id IN (230,143,169,147,144) THEN 147
                        WHEN b.as_section_id IN (127,171) THEN 127
                        ELSE 12
                    END as section_id
                ')
                ->leftJoin('hr_as_basic_info as b', 'm.as_id', 'b.as_id')
                ->where('in_date', $date)
                ->where('b.as_ot', 1)
                ->groupBy(DB::raw("
                    CASE 
                        WHEN b.as_section_id IN (170,124) THEN 124
                        WHEN b.as_section_id IN (126,168) THEN 126
                        WHEN b.as_section_id IN (131,210,173) THEN 131
                        WHEN b.as_section_id IN (230,143,169,147,144) THEN 147
                        WHEN b.as_section_id IN (127,171) THEN 127
                        ELSE 12
                    END
                "))
                ->get();

            $planSectionOt = DB::table('line_loading_hour_plan_edge as llhpe')
                ->selectRaw("
                    SUM(llhte.ot_hour) as plan_ot_hour,
                    SUM(llhte.ot_hour)/SUM(llhpe.man_power) as avg_ot_hour,
                    CASE 
                        WHEN llhpe.opr_id = 1 THEN 124
                        WHEN llhpe.opr_id = 2 THEN 126
                        WHEN llhpe.opr_id = 11 THEN 131
                        WHEN llhpe.opr_id = 10 THEN 147
                        WHEN llhpe.opr_id = 3 THEN 127
                        ELSE 12
                    END as section_id
                ")
                ->leftJoin('line_loading_hour_target_edge as llhte', 'llhpe.id', '=', 'llhte.line_loading_hour_plan_id')
                ->where('llhte.plan_date', $date)
                ->where('llhpe.unit_id', $unitId)
                ->groupBy(DB::raw("
                    CASE 
                        WHEN llhpe.opr_id = 1 THEN 124
                        WHEN llhpe.opr_id = 2 THEN 126
                        WHEN llhpe.opr_id = 11 THEN 131
                        WHEN llhpe.opr_id = 10 THEN 147
                        WHEN llhpe.opr_id = 3 THEN 127
                        ELSE 12
                    END
                "))
                ->pluck('avg_ot_hour', 'section_id');

            $sectionWiseOt = $resultSecOt->groupBy('section_id')->mapWithKeys(function ($section, $sectionKey) use ($getSection, $planSectionOt) {
                $sectionName = $getSection[$sectionKey] ?? 'Others';

                return [
                    $sectionName => [
                        'name' => $sectionName,
                        'achive_ot_hour' => $section->sum('avg_ot'),
                        'plan_ot_hour' => floatval($planSectionOt[$sectionKey] ?? 0),
                    ]
                ];
            })->sortByDesc('achive_ot_hour');
        }

        // 5. Final data to return
        $cumulativeOt = $data->ot_hour??0;
        $cumulativeWorking = $data->hours??0;
        $cumulativeOtAmount = $data->ot_amount??0;

        $att = DB::table($tableName.' as m')
            ->select('m.as_id', 'ot_hour', 'b.as_subsection_id', 'b.as_department_id', 'b.as_location', DB::raw('ROUND(((TIMESTAMPDIFF(MINUTE, in_time, out_time) - break_minute) / 60), 2) as working_hour'))
            ->leftJoin('hr_as_basic_info as b', 'm.as_id', 'b.as_id')
            ->where('in_date', $date)
            ->get()
            ->keyBy('as_id');

        return [
            'cumulativeOt' => round($cumulativeOt),
            'cumulativeOtAmount' => round($cumulativeOtAmount),
            'cumulativeWorking' => $cumulativeWorking,
            'date_wise_att' => $dateWiseAtt,
            'att' => $att,
            'section_ot' => $sectionWiseOt
        ];

    }

    public function getProdData($params)
    {
        $date = $params['date'];
        $startDate = $params['startDate'];
        $endDate = $params['endDate'];

        $planTarget = DB::table('line_loading_plan_edge as llpe')
            ->leftJoin('line_loading_target_edge as llte', 'llpe.id', '=', 'llte.line_loading_id')
            ->whereIn('llpe.unit_id', $params['unit'])
            ->whereBetween('llte.plan_date', [$params['startDate'], $params['endDate']])
            ->groupBy('llpe.unit_id')
            ->selectRaw("
                llpe.unit_id,
                SUM(CASE WHEN llte.plan_date = ? THEN plan_target ELSE 0 END) AS daily_sewing_plan,
                SUM(CASE WHEN llte.plan_date BETWEEN ? AND ? THEN plan_target ELSE 0 END) AS mtd_sewing_plan
            ", [$params['date'], $params['startDate'], $params['endDate']])
            ->get()
            ->keyBy('unit_id');
        $planTargetFinishing = DB::table('pythondb.ie_finish_eff_report_finishingefficiency as f')
            ->whereIn('f.unit_id', $params['unit'])
            ->whereBetween('f.date', [$params['startDate'], $params['endDate']])
            ->groupBy('f.unit_id')
            ->selectRaw("
                f.unit_id,
                SUM(CASE WHEN f.date = ? THEN plan_target ELSE 0 END) AS daily_finish_plan,
                SUM(CASE WHEN f.date BETWEEN ? AND ? THEN plan_target ELSE 0 END) AS mtd_finish_plan
            ", [$params['date'], $params['startDate'], $params['endDate']])
            ->get()
            ->keyBy('unit_id');
        foreach ($planTarget as $unitId => $q) {
            $cuttingPercent = $unitId == 1 ? 0.05 : 0.03;

            $q->daily_cutting_plan = round($q->daily_sewing_plan * (1 + $cuttingPercent));
            $q->mtd_cutting_plan = round($q->mtd_sewing_plan * (1 + $cuttingPercent));
            $finishTarget = $planTargetFinishing[$unitId]??null;
            if($finishTarget != null && $finishTarget->daily_finish_plan > 0) {
                $q->daily_finishing_plan = round($finishTarget->daily_finish_plan);
                $q->mtd_finishing_plan = round($finishTarget->mtd_finish_plan);
            }else {
                $q->daily_finishing_plan = round($q->daily_sewing_plan * 1.03);
                $q->mtd_finishing_plan = round($q->mtd_sewing_plan * 1.03);
            }
            
        }

        $productionData = DB::table('daily_productions')
            ->whereIn('prod_unit_id', $params['unit'])
            ->whereIn('mr_operation_type_id', [1, 2, 3])
            ->where('status', 'Out')
            ->groupBy('prod_unit_id', 'mr_operation_type_id')
            ->selectRaw("
                prod_unit_id,
                mr_operation_type_id,
                CASE 
                    WHEN mr_operation_type_id = 1 THEN 'cutting' 
                    WHEN mr_operation_type_id = 2 THEN 'sewing' 
                    WHEN mr_operation_type_id = 3 THEN 'finishing' 
                END as opr_name,
                SUM(CASE WHEN prod_date = ? THEN prod_qty ELSE 0 END) AS daily_prod_qty,
                SUM(CASE WHEN prod_date BETWEEN ? AND ? THEN prod_qty ELSE 0 END) AS mtd_prod_qty
            ", [$params['date'], $params['startDate'], $params['endDate']])
            ->get();

        $result = [];

        foreach ($productionData as $item) {
            $unitId = $item->prod_unit_id;
            $opr = $item->opr_name;

            $plan = $planTarget[$unitId] ?? null;
            $dailyPlan = $mtdPlan = 0;

            if ($plan) {
                switch ($opr) {
                    case 'cutting':
                        $dailyPlan = $plan->daily_cutting_plan;
                        $mtdPlan = $plan->mtd_cutting_plan;
                        break;
                    case 'sewing':
                        $dailyPlan = $plan->daily_sewing_plan;
                        $mtdPlan = $plan->mtd_sewing_plan;
                        break;
                    case 'finishing':
                        $dailyPlan = $plan->daily_finishing_plan;
                        $mtdPlan = $plan->mtd_finishing_plan;
                        break;
                }
            }

            $dailyShort = $dailyPlan - $item->daily_prod_qty;
            $mtdShort = $mtdPlan - $item->mtd_prod_qty;

            $result[$unitId][$opr] = [
                'daily_prod_qty' => $item->daily_prod_qty,
                'mtd_prod_qty' => $item->mtd_prod_qty,
                'daily_plan_target' => $dailyPlan,
                'mtd_plan_target' => $mtdPlan,
                'daily_short' => $dailyShort,
                'mtd_short' => $mtdShort,
                'daily_achieve_per' => $dailyPlan ? round(($item->daily_prod_qty / $dailyPlan) * 100, 2) : 0,
                'mtd_achieve_per' => $mtdPlan ? round(($item->mtd_prod_qty / $mtdPlan) * 100, 2) : 0,
            ];
        }
        return $result;

    }

    public function shipData(Request $request)
    {
        try {
            // Buyers map [buyer_id => buyer_name]
            $buyers = DB::table('mr_buyer')->pluck('b_shortname', 'b_id');
            $units = array_diff($request->unit, ['8']);
            $units[] = 16;
            /*$planPoList = DB::table('mr_purchase_order as po')
                ->select([
                    'o.mr_buyer_b_id as buyer_id',
                    // DB::raw('CASE WHEN o.prod_unit = 16 THEN o.unit_id ELSE o.prod_unit END as unit_id'),
                    'o.prod_unit as unit_id',
                    DB::raw('SUM(po.po_qty) as target'),
                    DB::raw('COALESCE(SUM(pcc.shift_qty), 0) as achieve'),
                ])
                ->leftJoin('mr_order_entry as o', 'po.mr_order_entry_order_id', '=', 'o.order_id')
                ->leftJoin('mbm_production.pr_challan_child as pcc', 'po.po_id', '=', 'pcc.po_id')
                ->leftJoin('mbm_production.pr_challan_master as pcm', 'pcc.pr_challan_master_id', '=', 'pcm.id')
                ->whereBetween('po.po_ex_fty', [$request->prod_start_date, $request->prod_end_date])
                ->where(function ($query) {
                    $query->whereNull('pcm.challan_type')
                          ->orWhere('pcm.challan_type', 0);
                })
                ->groupBy('buyer_id', 'unit_id')
                ->get();
            // dd($planPoList);
            $result_target_chart = [];

            foreach ($planPoList as $row) {
                $buyer = $buyers[$row->buyer_id]??null;
                $unit = $row->unit_id;

                if (!isset($result_target_chart[$buyer])) {
                    $result_target_chart[$buyer] = [];
                    foreach ($units as $u) {
                        $result_target_chart[$buyer][$u] = ['b_id' => $row->buyer_id, 'target' => 0, 'achieve' => 0, 'deviation' => 0];
                    }
                }

                $result_target_chart[$buyer][$unit] = [
                    'b_id' => $row->buyer_id,
                    'target' => (int) $row->target,
                    'achieve' => (int) $row->achieve,
                    'deviation' => (int) ($row->achieve - $row->target)
                ];
            }

            ksort($result_target_chart);
            foreach ($result_target_chart as &$unitsArr) {
                ksort($unitsArr);
            }
            unset($unitsArr);*/
            // 
            $endDateReport = date('Y-m-t', strtotime($request->prod_end_date));
            if(isset($request->setModal) && $request->setModal == 'range') {
                $endDateReport = date('Y-m-d', strtotime($request->prod_end_date));
            }
            $poList = DB::table('mr_purchase_order as po')
                ->select([
                    'po.po_id',
                    'o.mr_buyer_b_id as buyer_id',
                    // DB::raw('CASE WHEN o.prod_unit = 16 THEN o.unit_id ELSE o.prod_unit END as unit_id'),
                    'o.prod_unit as unit_id',
                    'po.po_qty',
                    DB::raw('(po.po_qty * po.selling_fob) as target_value'),
                    'po.po_ex_fty',
                    'po.selling_fob',
                ])
                ->leftJoin('mr_order_entry as o', 'po.mr_order_entry_order_id', '=', 'o.order_id')
                ->whereBetween('po.po_ex_fty', [$request->prod_start_date, $endDateReport])
                ->get()
                ->keyBy('po_id');

            $plannedPoIds = $poList->keys();

            // STEP 2: Load all challans in one query and tag type
            /*$allChallans = DB::table('mbm_production.pr_challan_master as pcm')
                ->select([
                    'po.po_id',
                    // 'pcm.unit_id',
                    DB::raw('CASE WHEN o.prod_unit = 16 THEN 16 ELSE pcm.unit_id END as unit_id'),
                    'pcm.mr_buyer_b_id',
                    'po.selling_fob',
                    'po.po_ex_fty',
                    DB::raw('pcc.shift_qty'),
                    'pcm.challan_date',
                ])
                ->leftJoin('mbm_production.pr_challan_child as pcc', 'pcm.id', '=', 'pcc.pr_challan_master_id')
                ->leftJoin('mr_purchase_order as po', 'pcc.po_id', '=', 'po.po_id')
                ->leftJoin('mr_order_entry as o', 'po.mr_order_entry_order_id', '=', 'o.order_id')
                ->where('pcm.challan_type', 0)
                ->whereBetween('pcm.challan_date', [$request->prod_start_date, $endDateReport])
                ->get()
                ->groupBy('po_id');*/ 
            $allChallans = DB::table('mbmcomm.export_master as pcm')
                ->select([
                    'po.po_id',
                    DB::raw('CASE WHEN o.prod_unit = 16 THEN 16 ELSE f.hr_unit END as unit_id'),
                    'o.mr_buyer_b_id',
                    'po.selling_fob',
                    'po.po_ex_fty',
                    DB::raw('pcc.inv_qty as shift_qty'),
                    'pcm.ex_factory_date as challan_date',
                ])
                ->leftJoin('cm_file as f', 'pcm.file_id', '=', 'f.id')
                ->leftJoin('mbmcomm.export_child_po_info as pcc', 'pcm.id', '=', 'pcc.export_master_id')
                ->leftJoin('mr_purchase_order as po', 'pcc.mr_purchase_order_id', '=', 'po.po_id')
                ->leftJoin('mr_order_entry as o', 'po.mr_order_entry_order_id', '=', 'o.order_id')
                ->whereIn('pcm.lc_type', [1,2])
                ->where('pcm.is_hub', '<>', 1)
                ->whereBetween('pcm.ex_factory_date', [$request->prod_start_date, $endDateReport])
                ->get()
                ->groupBy('po_id');
            // dd($allChallans);
            // STEP 3: Aggregate all
            $final = [];

            $allPoIds = $poList->keys()->merge($allChallans->keys())->unique();

            foreach ($allPoIds as $po_id) {
                // Try to get from PO list
                $po = $poList[$po_id] ?? null;

                $challanGroup = $allChallans->get($po_id);

                if (!$po && $challanGroup && $challanGroup->isNotEmpty()) {
                    $sample = $allChallans[$po_id]->first();

                    $po = (object)[
                        'po_id' => $po_id,
                        'buyer_id' => $sample->mr_buyer_b_id,
                        'unit_id' => $sample->unit_id,
                        'po_qty' => 0,
                        'target_value' => 0,
                        'selling_fob' => $sample->selling_fob,
                        'po_ex_fty' => $sample->po_ex_fty,
                    ];
                }

                // Safety check
                if (!$po) continue;

                $buyer = $po->buyer_id;
                $unit = $po->unit_id;

                if (!isset($final[$buyer][$unit])) {
                    $final[$buyer][$unit] = [
                        'target_qty' => 0,
                        'target_value' => 0,
                        'ship_qty' => 0,
                        'ship_value' => 0,
                        'early_ship_qty' => 0,
                        'early_ship_value' => 0,
                        'late_ship_qty' => 0,
                        'total_ship' => 0,
                        'late_ship_value' => 0,
                        'balance_qty' => 0,
                        'total_value' => 0,
                    ];
                }

                $data = &$final[$buyer][$unit];

                // Add target (only if from plan)
                $data['target_qty'] += $po->po_qty ?? 0;
                $data['target_value'] += $po->target_value ?? 0;

                // Shipments
                if (isset($allChallans[$po_id])) {
                    foreach ($allChallans[$po_id] as $challan) {
                        $qty = $challan->shift_qty;
                        $value = $qty * $challan->selling_fob;

                        if (isset($poList[$po_id])) {
                            // Planned PO shipment
                            $data['ship_qty'] += $qty;
                            $data['ship_value'] += $value;
                        } elseif ($po->po_ex_fty > $endDateReport) {
                            // Early shipment
                            $data['early_ship_qty'] += $qty;
                            $data['early_ship_value'] += $value;
                        } elseif ($po->po_ex_fty < $request->prod_start_date) {
                            // Late shipment
                            $data['late_ship_qty'] += $qty;
                            $data['late_ship_value'] += $value;
                        }
                    }
                }

                // Final calculations
                $data['balance_qty'] = $data['target_qty'] - $data['ship_qty'];
                $data['total_ship'] = ($data['ship_qty']??0) + ($data['early_ship_qty']??0) + ($data['late_ship_qty']??0);
                $data['total_value'] = $data['ship_value'] + $data['early_ship_value'] + $data['late_ship_value'];
            }
            $buyerWiseUnitData = collect();

            foreach ($final as $buyer => $unitData) {
                $buyerWiseUnitData[$buyer] = collect();

                foreach ($units as $unitId) {
                    $buyerWiseUnitData[$buyer][$unitId] = $unitData[$unitId] ?? [
                        'target_qty' => 0,
                        'target_value' => 0,
                        'ship_qty' => 0,
                        'ship_value' => 0,
                        'balance_qty' => 0,
                        'early_ship_qty' => 0,
                        'early_ship_value' => 0,
                        'late_ship_qty' => 0,
                        'total_ship' => 0,
                        'late_ship_value' => 0,
                        'total_value' => 0,
                    ];
                }
            }
            $uniqueBuyers = [];
            // dd($buyerWiseUnitData);
            foreach ($buyerWiseUnitData as $buyerId => $units) {
                $uniqueBuyers[] = [
                    'buyer_id' => $buyerId,
                    'buyer_name' => $buyers[$buyerId] ?? 'Unknown',
                ];
            }
            
            $data['values'] = $buyerWiseUnitData; // $result;
            $data['buyer_list'] = $uniqueBuyers;
            // $data['target_chart'] = $result_target_chart;
            $data['target_chart'] = [];
            // dd($data);
            return $this->response->jsonRespond($data, '');
        } catch (\Exception $e) {
            return $this->response->jsonRespond([], $e->getMessage(), 'error', 500);
        }
    }

    public function getProdDataOld($params)
    {
        $date = $params['date'];
        $startDate = $params['startDate'];
        $endDate = $params['endDate'];
        $planTarget = DB::table('line_loading_plan_edge as llpe')
            ->select(
                'llpe.unit_id',
                DB::raw("SUM(CASE WHEN llte.plan_date = '{$date}' THEN plan_target ELSE 0 END) AS daily_sewing_plan"),
                DB::raw("SUM(CASE WHEN llte.plan_date BETWEEN '{$startDate}' AND '{$endDate}' THEN plan_target ELSE 0 END) AS mtd_sewing_plan"),
            )
            ->leftJoin('line_loading_target_edge as llte', 'llpe.id', 'llte.line_loading_id')
            ->whereIn('llpe.unit_id', $params['unit'])
            ->whereBetween('llte.plan_date', [$params['startDate'], $params['endDate']])
            ->groupBy('llpe.unit_id')
            ->get()
            ->keyBy('unit_id');
        
        foreach ($planTarget as $q) {
            $mtd = $q->mtd_sewing_plan;

            // Adjust cutting percentages based on unit_id
            $cuttingPercent = ($q->unit_id == 1) ? 0.05 : 0.03;
            $cutting = round($mtd + ($mtd * $cuttingPercent));

            // Finishing plan is always 3% more
            $finishing = round($mtd + ($mtd * 0.03));

            $q->daily_cutting_plan = $cutting;
            $q->mtd_cutting_plan = $cutting;
            $q->daily_finishing_plan = $finishing;
            $q->mtd_finishing_plan = $finishing;
        }

        return DB::table('daily_productions')
            ->select(
                'prod_unit_id', 
                'mr_operation_type_id',
                DB::raw("CASE 
                    WHEN mr_operation_type_id = 1 THEN 'cutting' 
                    WHEN mr_operation_type_id = 2 THEN 'sewing' 
                    WHEN mr_operation_type_id = 3 THEN 'finishing' 
                 END as opr_name"),
                DB::raw("SUM(CASE WHEN prod_date = '{$date}' THEN prod_qty ELSE 0 END) AS daily_prod_qty"),
                DB::raw("SUM(CASE WHEN prod_date BETWEEN '{$startDate}' AND '{$endDate}' THEN prod_qty ELSE 0 END) AS mtd_prod_qty")
            )
            ->whereIn('prod_unit_id', $params['unit'])
            ->whereIn('mr_operation_type_id', [1, 2, 3])
            ->where('status', 'Out')
            ->groupBy('prod_unit_id', 'mr_operation_type_id')
            ->get()
            ->reduce(function ($carry, $item) use($planTarget){
                // Group by prod_unit_id then mr_operation_type_id
                $carry[$item->prod_unit_id][$item->opr_name] = [
                    'daily_prod_qty' => $item->daily_prod_qty,
                    'mtd_prod_qty' => $item->mtd_prod_qty,
                ];
                if($item->opr_name == 'cutting') {
                    $carry[$item->prod_unit_id][$item->opr_name]['daily_plan_target'] = isset($planTarget[$item->prod_unit_id]) && isset($planTarget[$item->prod_unit_id]->daily_cutting_plan)?$planTarget[$item->prod_unit_id]->daily_cutting_plan:0;
                    $carry[$item->prod_unit_id][$item->opr_name]['mtd_plan_target'] = isset($planTarget[$item->prod_unit_id]) && isset($planTarget[$item->prod_unit_id]->mtd_cutting_plan)?$planTarget[$item->prod_unit_id]->mtd_cutting_plan:0;
                } elseif($item->opr_name == 'finishing') {
                    $carry[$item->prod_unit_id][$item->opr_name]['daily_plan_target'] = isset($planTarget[$item->prod_unit_id]) && isset($planTarget[$item->prod_unit_id]->daily_finishing_plan)?$planTarget[$item->prod_unit_id]->daily_finishing_plan:0;
                    $carry[$item->prod_unit_id][$item->opr_name]['mtd_plan_target'] = isset($planTarget[$item->prod_unit_id]) && isset($planTarget[$item->prod_unit_id]->mtd_finishing_plan)?$planTarget[$item->prod_unit_id]->mtd_finishing_plan:0;
                } else{
                    $carry[$item->prod_unit_id][$item->opr_name]['daily_plan_target'] = isset($planTarget[$item->prod_unit_id]) && isset($planTarget[$item->prod_unit_id]->daily_sewing_plan)?$planTarget[$item->prod_unit_id]->daily_sewing_plan:0;
                    $carry[$item->prod_unit_id][$item->opr_name]['mtd_plan_target'] = isset($planTarget[$item->prod_unit_id]) && isset($planTarget[$item->prod_unit_id]->mtd_sewing_plan)?$planTarget[$item->prod_unit_id]->mtd_sewing_plan:0;
                }

                $carry[$item->prod_unit_id][$item->opr_name]['daily_short'] = $carry[$item->prod_unit_id][$item->opr_name]['daily_plan_target'] - $carry[$item->prod_unit_id][$item->opr_name]['daily_prod_qty'];
                $carry[$item->prod_unit_id][$item->opr_name]['mtd_short'] = $carry[$item->prod_unit_id][$item->opr_name]['mtd_plan_target'] - $carry[$item->prod_unit_id][$item->opr_name]['mtd_prod_qty'];
                $carry[$item->prod_unit_id][$item->opr_name]['daily_achieve_per'] = round(($carry[$item->prod_unit_id][$item->opr_name]['daily_prod_qty']/$carry[$item->prod_unit_id][$item->opr_name]['daily_plan_target'])*100,2);
                $carry[$item->prod_unit_id][$item->opr_name]['mtd_achieve_per'] = round(($carry[$item->prod_unit_id][$item->opr_name]['mtd_prod_qty']/$carry[$item->prod_unit_id][$item->opr_name]['mtd_plan_target'])*100,2);
                /*if($item->mr_operation_type_id == 2){
                    $carry[$item->prod_unit_id][$item->opr_name]['daily_plan_target'] = isset($planTarget[$item->prod_unit_id]) && isset($planTarget[$item->prod_unit_id]->daily_plan_target)?$planTarget[$item->prod_unit_id]->daily_plan_target:0;
                    $carry[$item->prod_unit_id][$item->opr_name]['mtd_plan_target'] = isset($planTarget[$item->prod_unit_id]) && isset($planTarget[$item->prod_unit_id]->mtd_plan_target)?$planTarget[$item->prod_unit_id]->mtd_plan_target:0;
                    $carry[$item->prod_unit_id][$item->opr_name]['daily_short'] = $carry[$item->prod_unit_id][$item->opr_name]['daily_plan_target'] - $carry[$item->prod_unit_id][$item->opr_name]['daily_prod_qty'];
                    $carry[$item->prod_unit_id][$item->opr_name]['mtd_short'] = $carry[$item->prod_unit_id][$item->opr_name]['mtd_plan_target'] - $carry[$item->prod_unit_id][$item->opr_name]['mtd_prod_qty'];
                    $carry[$item->prod_unit_id][$item->opr_name]['daily_achieve_per'] = round(($carry[$item->prod_unit_id][$item->opr_name]['daily_prod_qty']/$carry[$item->prod_unit_id][$item->opr_name]['daily_plan_target'])*100,2);
                    $carry[$item->prod_unit_id][$item->opr_name]['mtd_achieve_per'] = round(($carry[$item->prod_unit_id][$item->opr_name]['mtd_prod_qty']/$carry[$item->prod_unit_id][$item->opr_name]['mtd_plan_target'])*100,2);
                }else{
                    $carry[$item->prod_unit_id][$item->opr_name]['daily_plan_target'] = 0;
                    $carry[$item->prod_unit_id][$item->opr_name]['mtd_plan_target'] = 0;
                    $carry[$item->prod_unit_id][$item->opr_name]['daily_short'] = 0;
                    $carry[$item->prod_unit_id][$item->opr_name]['mtd_short'] = 0;
                    $carry[$item->prod_unit_id][$item->opr_name]['daily_achieve_per'] = 0;
                    $carry[$item->prod_unit_id][$item->opr_name]['mtd_achieve_per'] = 0;
                }*/
                return $carry;
            }, []);
    }

    public function effData(Request $request)
    {
        try {
            $reportDate = Carbon::parse($request->report_date);
            $startDate = $reportDate->copy()->startOfMonth()->toDateString();
            $endDate = $reportDate->toDateString();
            $unitIds = array_diff($request->unit, ['8']);

            $params['date'] = $reportDate;
            $params['startDate'] = $startDate;
            $params['endDate'] = $endDate;
            $params['unit'] = $unitIds;

            $planEfficiencyQuery = DB::table('mbm_ie.day_efficiency_snap as de')
                ->select("de.unit_id", "de.report_date", "de.shift_id", "ded.line_id", DB::raw("CONCAT_WS('-', de.shift_id, ded.line_id) as sl_key"), "ded.plan_target_efficiency", DB::raw("CONCAT_WS('-', de.unit_id, de.report_date, de.shift_id, ded.line_id) as grp_key"))
                ->leftJoin('mbm_ie.day_efficiency_details as ded', 'de.id', 'ded.des_id')
                ->where('ded.type', 1)
                ->whereIn('de.unit_id', $unitIds)
                ->whereBetween('de.report_date', [$startDate, $endDate])
                // ->whereDate('de.report_date', $endDate)
                // ->whereIn('de.unit_id', [2])
                ->get()
                ->groupBy('unit_id')->map(function ($item) {
                    return $item->groupBy('report_date')->map(function ($_item) {
                        return $_item->groupBy('sl_key')->map(function ($__item) {
                            return $__item->first()->plan_target_efficiency;
                        })->values()->avg();
                    })->toArray();
                })->toArray();

            // dd($planEfficiencyQuery);

            $productData = DB::table('mbm_ie.day_efficiency_snap as de')
                ->select(
                    'de.unit_id as prod_unit_id',
                    'de.report_date as production_date',
                    // 'ded.plan_target_efficiency as plan_eff', 
                    DB::raw("AVG(plan_target_efficiency) as plan_eff"),
                    DB::raw("ROUND((SUM(ded.costing_sah)/NULLIF(SUM(ded.total_day_man_hrs), 0))*100, 2) as costing_eff"),
                    // 'ded.line_efficiency as achieve_eff', 
                    DB::raw("COALESCE(ROUND((SUM(day_sah)/NULLIF(SUM(total_day_man_hrs), 0))*100,2), 0) as achieve_eff"),
                    DB::raw("SUM(ded.day_sah) as sah"),
                    DB::raw("SUM(ded.total_day_man_hrs) as total_man_hrs"),
                    DB::raw("ROUND(SUM(ded.total_day_man_hrs) / NULLIF(SUM(ded.manpower + ded.helper + ded.iron_man), 0), 2) as avg_w_h"),
                    DB::raw("NULLIF(SUM(ded.manpower + ded.helper + ded.iron_man), 0) as actual_man_power"),
                    DB::raw("SUM(ded.plan_sah) as plan_sah"),
                    DB::raw("SUM(ded.plan_man_hour) as plan_man_w_h"),
                    DB::raw("SUM(ded.output_qty) as total_prod_qty"),
                    DB::raw("SUM(ded.plan_target) as plan_target"),
                    DB::raw("SUM(ded.plan_manpower) as plan_manpower"),
                    // DB::raw("NULLIF(ded.manpower+ded.helper+ded.iron_man, 0) as actual_man_power"),
                )
                ->leftJoin('mbm_ie.day_efficiency_details as ded', 'de.id', 'ded.des_id')
                ->where('ded.type', 2)
                ->whereIn('de.unit_id', $unitIds)
                ->whereBetween('de.report_date', [$startDate, $endDate])
                // ->whereDate('de.report_date', $endDate)
                // ->whereIn('de.unit_id', [2])
                ->groupBy('de.unit_id', 'de.report_date')
                ->get();

            $planDateUnit = [];
            
            $groupData = function ($data, $planData = null, $isMtd = false, $date = null) use ($planEfficiencyQuery) {
                return $data->groupBy('prod_unit_id', true)->map(function ($group, $unitId) use ($planData, $isMtd, $date, $planEfficiencyQuery) {
                    $totalManHrs = $group->sum('total_man_hrs');
                    $totalSah = $group->sum('sah');
                    $actualManPower = $group->sum('actual_man_power');
                    if($isMtd) {
                        $planEff = collect($planEfficiencyQuery[$unitId])->avg()??0;
                    } else {
                        $planEff = $planEfficiencyQuery[$unitId][$date]??0;
                    }
                    
                    return [
                        'total_man_hrs'     => round($totalManHrs),
                        'avg_w_h'           => ($totalManHrs > 0 && $actualManPower > 0) ? round($totalManHrs / $actualManPower, 2) : 0,
                        'avg_man_hrs'       => round($group->avg('total_man_hrs')),
                        'number_worker'     => round($actualManPower),
                        'avg_number_worker' => round($group->avg('avg_w_h'), 2),
                        'sah'               => $totalSah,
                        'prod_qty'          => $group->sum('total_prod_qty'),
                        'actual_eff'        => $totalManHrs > 0 ? round(($totalSah / $totalManHrs) * 100, 2) : 0,
                        'plan_sah'          => round($group->sum('plan_sah'), 2),
                        'plan_man_w_h'      => round($group->sum('plan_man_w_h'), 2),
                        'plan_eff'          => round($planEff, 2),
                        'costing_eff'       => round($group->avg('costing_eff'), 2),
                        'plan_target'       => round($group->sum('plan_target'), 2),
                    ];
                });
            };
            $dailyProd = $productData->where('production_date', $endDate);
            $dailyStatus = collect($dailyProd)->pluck('prod_unit_id', 'prod_unit_id')->unique();
            // dd($dailyStatus);
            $day = $groupData(
                $productData->where('production_date', $endDate),
                $planDateUnit,
                false,
                $endDate
            );
            // dd($dailyProd, $day, $planDateUnit);
            $mtd = $groupData(
                $productData,
                $planDateUnit,
                true
            );
            /*$dateWise = [];
            $dateWiseProdData = collect($productData)->groupBy('production_date', true);

            foreach ($dateWiseProdData as $date => $dailyData) {
                $dateWise[$date] = $groupData($dailyData, $planDateUnit, false, $date);
            }*/
            $dateUnitWiseEff = [];

            $dateWiseProdData = collect($productData)->groupBy('production_date', true);

            foreach ($dateWiseProdData as $date => $prodByDate) {
                $units = $prodByDate->groupBy('prod_unit_id', true);

                foreach ($units as $unitId => $unitGroup) {
                    $totalManHrs = $unitGroup->sum('total_man_hrs');
                    $totalSah    = $unitGroup->sum('sah');
                    $totalPlanManHrs = $unitGroup->sum('plan_man_w_h');
                    $totalPlanSah    = $unitGroup->sum('plan_sah');

                    $actualEff = $totalManHrs > 0
                        ? round(($totalSah / $totalManHrs) * 100, 2)
                        : 0;

                    $planEff = round($unitGroup->avg('plan_eff'), 2) ?? 0;
                    
                    $dateUnitWiseEff[$date][$unitId] = [
                        'actual_eff' => $actualEff,
                        'plan_eff'   => $planEff,
                    ];
                }
            }
            // dd($dateUnitWiseEff);
            $data['summary'] = collect($unitIds)->mapWithKeys(fn($id) => [
                $id => [
                    'unit_id' => $id,
                    'lock_status' => isset($dailyStatus[$id])?1:0,
                    'daily_man_hrs' => $day[$id]['total_man_hrs'] ?? 0,
                    'daily_prod_qty' => $day[$id]['prod_qty'] ?? 0,
                    'mtd_prod_qty' => $mtd[$id]['prod_qty'] ?? 0,
                    'mtd_man_hrs' => $mtd[$id]['total_man_hrs'] ?? 0,
                    'daily_number_worker' => $day[$id]['number_worker'] ?? 0,
                    'mtd_number_worker' => $mtd[$id]['number_worker'] ?? 0,
                    'daily_avg_w_h' => $day[$id]['avg_w_h'] ?? 0,
                    'mtd_avg_w_h' => $mtd[$id]['avg_w_h'] ?? 0,
                    'daily_avg_number_worker' => $day[$id]['avg_number_worker'] ?? 0,
                    'mtd_avg_number_worker' => $mtd[$id]['avg_number_worker'] ?? 0,
                    'daily_avg_man_hrs' => $day[$id]['avg_man_hrs'] ?? 0,
                    'mtd_avg_man_hrs' => $mtd[$id]['avg_man_hrs'] ?? 0,
                    'daily_actual_eff' => $day[$id]['actual_eff'] ?? 0,
                    'daily_actual_sah' => $day[$id]['sah'] ?? 0,
                    'mtd_actual_eff' => $mtd[$id]['actual_eff'] ?? 0,
                    'mtd_actual_sah' => $mtd[$id]['sah'] ?? 0,
                    'daily_plan_eff' => $day[$id]['plan_eff'] ?? 0,
                    'mtd_plan_eff' => $mtd[$id]['plan_eff'] ?? 0,
                    'daily_costing_eff' => $day[$id]['costing_eff'] ?? 0,
                    'mtd_costing_eff' => $mtd[$id]['costing_eff'] ?? 0,
                    'daily_plan_target' => $day[$id]['plan_target'] ?? 0,
                    'mtd_plan_target' => $mtd[$id]['plan_target'] ?? 0,
                ]
            ]);
            $data['date_wise'] = $dateUnitWiseEff;
            return $this->response->jsonRespond($data, '');
        } catch (\Exception $e) {
            return $this->response->jsonRespond([], $e->getMessage(), 'error', 500);
        }
    }

    public function effDataOld(Request $request)
    {
        try {
            $reportDate = Carbon::parse($request->report_date);
            $startDate = $reportDate->copy()->startOfMonth()->toDateString();
            $endDate = $reportDate->toDateString();
            $unitIds = array_diff($request->unit, ['8']);

            $smvJsonKeys = [1 => '$.mbm', 2 => '$.ceil', 3 => '$.aql'];
            $smvProdCase = collect($smvJsonKeys)->map(function ($key, $unit) {
                return "WHEN $unit THEN COALESCE(CAST(JSON_UNQUOTE(JSON_EXTRACT(s.unit_wise_production_smv, '$key')) AS DECIMAL(10,2)), 0)";
            })->implode(' ') . ' ELSE 0 END';

            $smvProdCaseSql = "CASE d.prod_unit_id $smvProdCase";

            // Final logic: prefer latest SMV from ie_style_smv, fallback to JSON
            $finalSmvSql = "COALESCE(smv.smv, ($smvProdCaseSql))";

            // $smvStlCase = collect($smvJsonKeys)->map(function ($key, $unit) {
            //     return "WHEN $unit THEN COALESCE(CAST(JSON_UNQUOTE(JSON_EXTRACT(s.unit_wise_stl_smv, '$key')) AS DECIMAL(10,2)), 0)";
            // })->implode(' ') . ' ELSE 0 END';
            // $smvStlCaseSql = "CASE d.prod_unit_id $smvStlCase";
            $params['date'] = $reportDate;
            $params['startDate'] = $startDate;
            $params['endDate'] = $endDate;
            $params['unit'] = $unitIds;
            $planDateUnit = [];
            $getPlanEff = $this->getEffDataFromPlan($params);
            // dd($getPlanEff);
            $planDateUnit = collect($getPlanEff)
                ->groupBy('unit_date', true)
                ->map(function ($group) {
                    return [
                        'unit_id'     => $group->first()->unit_id,
                        'plan_date'   => $group->first()->plan_date,
                        'plan_target' => $group->sum('plan_target'),
                        'plan_eff'=> $group->avg('plan_eff'),
                    ];
                });
            
            $productData = DB::table('pt_sewing_daily_line_targets as a')
                ->leftJoin('daily_productions as d', 'd.pt_daily_line_target_id', '=', 'a.id')
                ->leftJoin('mr_style as s', 's.stl_id', '=', 'd.stl_id')
                // Join latest ie_style_smv record (by stl_id and unit_id)
                /*->leftJoin(DB::raw('
                    (
                        SELECT 
                            MAX(smv.id) as id, 
                            smv.stl_id, 
                            smv.unit_id, 
                            iso.line_id
                        FROM mbm_ie.ie_style_smv as smv
                        JOIN mbm_ie.ie_style_operations as iso 
                            ON iso.ie_style_smv_id = smv.id
                        GROUP BY smv.stl_id, smv.unit_id, iso.line_id
                    ) as latest_smv
                '), function ($join) {
                    $join->on('latest_smv.stl_id', '=', 's.stl_id');
                    $join->on('latest_smv.line_id', '=', 'a.hr_line_id');
                    $join->on('latest_smv.unit_id', '=', 'a.hr_unit_id');
                })*/
                ->leftJoin(DB::raw('(
                    SELECT smv.id, smv.stl_id, smv.unit_id, iso.line_id
                    FROM mbm_ie.ie_style_smv AS smv
                    JOIN mbm_ie.ie_style_operations AS iso ON iso.ie_style_smv_id = smv.id
                    JOIN (
                        SELECT smv.stl_id, smv.unit_id, iso.line_id, MAX(iso.date) as max_date
                        FROM mbm_ie.ie_style_smv AS smv
                        JOIN mbm_ie.ie_style_operations AS iso ON iso.ie_style_smv_id = smv.id
                        GROUP BY smv.stl_id, smv.unit_id, iso.line_id
                    ) as latest_dates
                    ON smv.stl_id = latest_dates.stl_id
                    AND smv.unit_id = latest_dates.unit_id
                    AND iso.line_id = latest_dates.line_id
                    AND iso.date = latest_dates.max_date
                ) as latest_smv'), function ($join) {
                    $join->on('latest_smv.stl_id', '=', 's.stl_id');
                    $join->on('latest_smv.line_id', '=', 'a.hr_line_id');
                    $join->on('latest_smv.unit_id', '=', 'a.hr_unit_id');
                })
                ->leftJoin('mbm_ie.ie_style_smv as smv', 'smv.id', '=', 'latest_smv.id')
                // ->leftJoin('hr_line as line', 'a.hr_line_id', 'line.hr_line_id')
                ->select(
                    // 'd.pt_daily_line_target_id',
                    // 's.stl_id',
                    // 'line.hr_line_name',
                    'a.hr_line_id',
                    'a.hr_unit_id as prod_unit_id', 
                    'a.production_date',
                    'a.total_man_hrs', 'a.number_worker', 'a.hour as plan_hour',
                    DB::raw("SUM(CASE WHEN d.status = 'Out' THEN d.prod_qty ELSE 0 END) as total_prod_qty"),
                    DB::raw("AVG(CASE WHEN d.status = 'Out' THEN $finalSmvSql ELSE 0 END) as production_smv"),
                    // DB::raw("CASE WHEN d.prod_qty > 0 THEN (SUM(d.prod_qty) * AVG($smvProdCaseSql)) / 60 ELSE 0 END as sah"),
                    DB::raw("
                        CASE 
                            WHEN SUM(CASE WHEN d.status = 'Out' THEN d.prod_qty ELSE 0 END) > 0 
                            THEN 
                                SUM(CASE WHEN d.status = 'Out' THEN d.prod_qty * ($finalSmvSql) ELSE 0 END) 
                                / 60 
                            ELSE 0 
                        END as sah
                    "),
                    DB::raw('(a.mo+a.helper+a.iron_man) as actual_man_power'),
                    DB::raw("a.total_man_hrs / NULLIF(a.mo+a.helper+a.iron_man, 0) as avg_w_h"),
                    // DB::raw("((SUM(d.prod_qty) * ($smvProdCaseSql)) / 60) / NULLIF(a.total_man_hrs, 0) * 100 as efficiency")
                    DB::raw('(plan_target) as plan_target'),
                    DB::raw("a.number_worker * COALESCE(a.hour, 0) as plan_man_w_h"),
                    // DB::raw("((plan_target*($smvProdCaseSql))/60) as plan_sah"),
                    DB::raw("AVG($smvProdCaseSql) as plan_smv"),
                    // DB::raw("((plan_target*AVG($smvProdCaseSql))/60) as plan_sah"),
                    // DB::raw("AVG((plan_target*($smvProdCaseSql))/60) as plan_sah"),
                    DB::raw("AVG(CASE WHEN $smvProdCaseSql > 0 THEN (plan_target * ($smvProdCaseSql)) / 60 ELSE NULL END) as plan_sah")
                    // DB::raw("
                    //     (plan_target * AVG(CASE WHEN d.status = 'Out' THEN ($smvProdCaseSql) ELSE 0 END)) / 60 as plan_sah
                    // ")
                )
                ->where('a.opr_id', Line::OPR_SEWING)
                // ->where('d.status', 'Out')
                ->whereBetween('a.production_date', [$startDate, $endDate])
                ->whereIn('a.hr_unit_id', $unitIds)
                // ->where('a.production_date', $endDate)
                // ->where('a.hr_line_id', 359) // 359
                // ->where('line.hr_line_name', '3')
                // ->whereIn('a.hr_unit_id', [1])
                ->where('a.hour', '>', 0)
                ->whereNotIn('a.hr_line_id', [406, 644, 645, 646])
                ->groupBy('a.id', 'a.hr_unit_id', 'a.production_date', 'a.total_man_hrs', 'a.number_worker'
                    // , 'd.id'
                )
                ->get();
            // dd($productData);
            // dd(collect($productData), collect($productData)->pluck('sah', 'hr_line_name'), collect($productData)->pluck('production_smv', 'hr_line_name'));
            $groupData = function ($data, $planData = null, $isMtd = false, $date = null) {
                return $data->groupBy('prod_unit_id', true)->map(function ($group, $unitId) use ($planData, $isMtd, $date) {
                    $totalManHrs = $group->sum('total_man_hrs');
                    $totalSah = $group->sum('sah');

                    $planEff = 0;
                    $planTarget = 0;
                    // dd($planData);
                    if ($planData) {
                        if ($isMtd) {
                            // For MTD: aggregate all available plan data for the unit
                            $unitPlans = $planData->where('unit_id', $unitId);

                            $planEff = $unitPlans->avg('plan_eff');
                            $planTarget = $unitPlans->sum('plan_target');
                        } elseif ($date) {
                            // For daily: use unitId_date key
                            $planKey = "{$unitId}_{$date}";
                            $plan = $planData[$planKey] ?? null;

                            $planEff = $plan['plan_eff'] ?? 0;
                            $planTarget = $plan['plan_target'] ?? 0;
                        }
                    }
                    $actualManPower = $group->sum('actual_man_power');
                    return [
                        'total_man_hrs'     => round($totalManHrs),
                        // 'avg_w_h'           => round($group->avg('avg_w_h'), 2),
                        'avg_w_h'           => ($totalManHrs > 0 && $actualManPower > 0) ? round($totalManHrs / $actualManPower, 2) : 0,
                        'avg_man_hrs'       => round($group->avg('total_man_hrs')),
                        'number_worker'     => round($actualManPower),
                        'avg_number_worker' => round($group->avg('avg_w_h'), 2),
                        // 'line_actual_eff'   => round($group->avg('efficiency'), 2),
                        'sah'               => $totalSah,
                        'prod_qty'          => $group->sum('total_prod_qty'),
                        'actual_eff'        => $totalManHrs > 0 ? round(($totalSah / $totalManHrs) * 100, 2) : 0,
                        'plan_sah'          => round($group->sum('plan_sah'), 2),
                        'plan_man_w_h'          => round($group->sum('plan_man_w_h'), 2),
                        // 'plan_eff'          => $group->sum('plan_sah')>0&&$group->sum('plan_man_w_h')?(round(($group->sum('plan_sah')/$group->sum('plan_man_w_h'))*100, 2)):0,
                        // 'plan_target'       => round($group->sum('plan_target'), 2),
                        'plan_eff'          => round($planEff, 2),
                        'plan_target'       => round($planTarget, 2),
                    ];
                });
            };
            
            $day = $groupData(
                $productData->where('production_date', $endDate),
                $planDateUnit,
                false,
                $endDate
            );
            // dd($day, $planDateUnit);
            $mtd = $groupData(
                $productData,
                $planDateUnit,
                true
            );
            /*$dateWise = [];
            $dateWiseProdData = collect($productData)->groupBy('production_date', true);

            foreach ($dateWiseProdData as $date => $dailyData) {
                $dateWise[$date] = $groupData($dailyData, $planDateUnit, false, $date);
            }*/
            $dateUnitWiseEff = [];

            $dateWiseProdData = collect($productData)->groupBy('production_date', true);

            foreach ($dateWiseProdData as $date => $prodByDate) {
                $units = $prodByDate->groupBy('prod_unit_id', true);

                foreach ($units as $unitId => $unitGroup) {
                    $totalManHrs = $unitGroup->sum('total_man_hrs');
                    $totalSah    = $unitGroup->sum('sah');
                    $totalPlanManHrs = $unitGroup->sum('plan_man_w_h');
                    $totalPlanSah    = $unitGroup->sum('plan_sah');

                    $actualEff = $totalManHrs > 0
                        ? round(($totalSah / $totalManHrs) * 100, 2)
                        : 0;

                    $planKey = "{$unitId}_{$date}";
                    $plan = $planDateUnit[$planKey] ?? null;

                    // $planEff = $totalPlanManHrs > 0
                    //     ? round(($totalPlanSah / $totalPlanManHrs) * 100, 2)
                    //     : 0;
                    $planEff = round($plan['plan_eff'], 2) ?? 0;
                    
                    $dateUnitWiseEff[$date][$unitId] = [
                        'actual_eff' => $actualEff,
                        'plan_eff'   => $planEff,
                    ];
                }
            }
            // dd($dateUnitWiseEff);
            $data['summary'] = collect($unitIds)->mapWithKeys(fn($id) => [
                $id => [
                    'unit_id' => $id,
                    'daily_man_hrs' => $day[$id]['total_man_hrs'] ?? 0,
                    'daily_prod_qty' => $day[$id]['prod_qty'] ?? 0,
                    'mtd_prod_qty' => $mtd[$id]['prod_qty'] ?? 0,
                    'mtd_man_hrs' => $mtd[$id]['total_man_hrs'] ?? 0,
                    'daily_number_worker' => $day[$id]['number_worker'] ?? 0,
                    'mtd_number_worker' => $mtd[$id]['number_worker'] ?? 0,
                    'daily_avg_w_h' => $day[$id]['avg_w_h'] ?? 0,
                    'mtd_avg_w_h' => $mtd[$id]['avg_w_h'] ?? 0,
                    'daily_avg_number_worker' => $day[$id]['avg_number_worker'] ?? 0,
                    'mtd_avg_number_worker' => $mtd[$id]['avg_number_worker'] ?? 0,
                    'daily_avg_man_hrs' => $day[$id]['avg_man_hrs'] ?? 0,
                    'mtd_avg_man_hrs' => $mtd[$id]['avg_man_hrs'] ?? 0,
                    'daily_actual_eff' => $day[$id]['actual_eff'] ?? 0,
                    'daily_actual_sah' => $day[$id]['sah'] ?? 0,
                    'mtd_actual_eff' => $mtd[$id]['actual_eff'] ?? 0,
                    'mtd_actual_sah' => $mtd[$id]['sah'] ?? 0,
                    'daily_plan_eff' => $day[$id]['plan_eff'] ?? 0,
                    'mtd_plan_eff' => $mtd[$id]['plan_eff'] ?? 0,
                    'daily_plan_target' => $day[$id]['plan_target'] ?? 0,
                    'mtd_plan_target' => $mtd[$id]['plan_target'] ?? 0,
                ]
            ]);
            $data['date_wise'] = $dateUnitWiseEff;
            // dd($data);
            return $this->response->jsonRespond($data, '');
        } catch (\Exception $e) {
            return $this->response->jsonRespond([], $e->getMessage(), 'error', 500);
        }
    }

    public function getEffDataFromPlan($params)
    {
        $unitIds = $params['unit'] ?? [];
        $startDate = $params['startDate'];
        $endDate = $params['endDate'];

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
            ->whereIn('llpe.unit_id', $unitIds)
            ->whereBetween('llte.plan_date', [$startDate, $endDate])
            ->whereNotIn('llpe.line_id', [406, 644, 645, 646])
            ->groupBy('llpe.unit_id', 'llte.plan_date', 'llpe.line_id')
            ->get();
        return $data;
        dd($data);
        $planDateUnit = collect($data)->groupby('unit_date', true)
            ->map(function($q){
                return [
                    'unit_id' => $q->pluck('unit_id')->first(),
                    'plan_date' => $q->pluck('plan_date')->first(),
                    'man_w_h' => $q->sum('man_w_h'),
                    'sah' => $q->sum('sah'),
                    'plan_target' => $q->sum('plan_target'),
                    'cal_plan_eff' => $q->avg('plan_eff'),
                    'plan_eff' => round(($q->sum('sah')/$q->sum('man_w_h'))*100, 2),
                ];
            });

        return $planDateUnit;
    }
    public function getEffPlanCalculate($params)
    {
        $unitIds = $params['unit'] ?? [];
        $startDate = $params['startDate'];
        $endDate = $params['endDate'];

        $smvStlCaseSql = "
            CASE o.unit_id
                WHEN 1 THEN COALESCE(CAST(JSON_UNQUOTE(JSON_EXTRACT(s.unit_wise_production_smv, '$.mbm')) AS DECIMAL(10,2)), 0)
                WHEN 2 THEN COALESCE(CAST(JSON_UNQUOTE(JSON_EXTRACT(s.unit_wise_production_smv, '$.ceil')) AS DECIMAL(10,2)), 0)
                WHEN 3 THEN COALESCE(CAST(JSON_UNQUOTE(JSON_EXTRACT(s.unit_wise_production_smv, '$.aql')) AS DECIMAL(10,2)), 0)
                ELSE 0
            END
        ";

        $ptHourSubquery = DB::table('pt_sewing_daily_line_targets as pt')
            ->select('pt.hour'
                // , DB::raw('(pt.mo+pt.helper+pt.iron_man) as actual_man_power')
            )
            ->whereColumn('pt.hr_unit_id', 'llpe.unit_id')
            ->whereColumn('pt.production_date', 'llte.plan_date')
            ->whereColumn('pt.hr_line_id', 'llpe.line_id')
            ->limit(1);
        $ptHourSql = $ptHourSubquery->toSql();

        $mrOrder = DB::table('mr_order_entry')
            ->select('order_code', 'unit_id', 'mr_style_stl_id')
            ->distinct();

        $mrStyle = DB::table('mr_style')
            ->select('stl_id', 'unit_wise_production_smv')
            ->distinct();

        $data = DB::table('line_loading_plan_edge as llpe')
            ->select(
                // 'llpe.line',
                'llpe.unit_id',
                'llte.plan_date',
                DB::raw('SUM(plan_target) as plan_target'),
                DB::raw("manpower * COALESCE(({$ptHourSql}), 0) as man_w_h"),
                DB::raw("(SUM(plan_target) *AVG($smvStlCaseSql))/60 as sah"),
                DB::raw("((SUM(plan_target) *($smvStlCaseSql))/60)/(manpower * COALESCE(({$ptHourSql}), 0))*100 as plan_eff"),
                DB::raw('CONCAT_WS("_", llpe.unit_id, llte.plan_date) as unit_date')
            )
            ->mergeBindings($ptHourSubquery)
            ->leftJoin('line_loading_target_edge as llte', 'llpe.id', '=', 'llte.line_loading_id')
            ->leftJoinSub($mrOrder, 'o', 'llpe.order_no', '=', 'o.order_code')
            ->leftJoinSub($mrStyle, 's', 'o.mr_style_stl_id', '=', 's.stl_id')
            ->whereIn('llpe.unit_id', $unitIds)
            ->whereBetween('llte.plan_date', [$startDate, $endDate])
            ->whereNotIn('llpe.line_id', [406, 644, 645, 646])
            ->groupBy('llpe.unit_id', 'llte.plan_date', 'llpe.line_id')
            ->get();
        return $data;
        // dd($data);
        $planDateUnit = collect($data)->groupby('unit_date', true)
            ->map(function($q){
                return [
                    'unit_id' => $q->pluck('unit_id')->first(),
                    'plan_date' => $q->pluck('plan_date')->first(),
                    'man_w_h' => $q->sum('man_w_h'),
                    'sah' => $q->sum('sah'),
                    'plan_target' => $q->sum('plan_target'),
                    'cal_plan_eff' => $q->avg('plan_eff'),
                    'plan_eff' => round(($q->sum('sah')/$q->sum('man_w_h'))*100, 2),
                ];
            });

        return $planDateUnit;
    }

    public function getPlanData($params)
    {
        // dd($params);
        $date = $params['date'];
        $startDate = $params['startDate'];
        $endDate = $params['endDate'];

        return DB::table('line_loading_plan_edge as llpe')
            ->select(
                'llpe.unit_id',
                DB::raw("SUM(CASE WHEN llte.plan_date = '{$date}' THEN manpower ELSE 0 END) AS daily_manpower"),
                DB::raw("SUM(CASE WHEN llte.plan_date BETWEEN '{$startDate}' AND '{$endDate}' THEN manpower ELSE 0 END) AS mtd_manpower"),
                DB::raw("SUM(CASE WHEN llte.plan_date = '{$date}' THEN plan_target ELSE 0 END) AS daily_plan_target"),
                DB::raw("SUM(CASE WHEN llte.plan_target > 0 AND llte.plan_date BETWEEN '{$startDate}' AND '{$endDate}' THEN plan_target ELSE 0 END) AS mtd_plan_target"),
                DB::raw("AVG(CASE WHEN llte.plan_date = '{$date}' THEN plan_eff ELSE NULL END) AS daily_plan_eff"),
                DB::raw("AVG(CASE WHEN llte.plan_target > 0 AND llte.plan_date BETWEEN '{$startDate}' AND '{$endDate}' THEN plan_eff ELSE NULL END) AS mtd_plan_eff"),
            )
            ->leftJoin('line_loading_target_edge as llte', 'llpe.id', 'llte.line_loading_id')
            ->whereIn('llpe.unit_id', $params['unit'])
            ->whereBetween('llte.plan_date', [$params['startDate'], $params['endDate']])
            ->groupBy('llpe.unit_id')
            ->get()
            ->keyBy('unit_id');
    }
    public function byrData(Request $request)
    {
        try {
            $getPoList = DB::table('mr_purchase_order as po')
                ->select([
                    'o.mr_buyer_b_id as buyer_id', 'o.order_code', 'po.po_qty', 'po.po_no', 'po.po_ex_fty', 'o.order_delivery_date', 'o.order_qty', 's.stl_no', 'c.clr_name',
                    DB::raw('CASE WHEN o.prod_unit = 16 THEN o.unit_id ELSE o.prod_unit END as unit_id'),
                    DB::raw('SUM(pcc.shift_qty) as achieve')
                ])
                ->leftJoin('mr_order_entry as o', 'po.mr_order_entry_order_id', '=', 'o.order_id')
                ->leftJoin('mr_style as s', 'o.mr_style_stl_id', '=', 's.stl_id')
                ->leftJoin('mr_material_color as c', 'po.clr_id', '=', 'c.clr_id')
                ->leftJoin('mbm_production.pr_challan_child as pcc', 'po.po_id', '=', 'pcc.po_id')
                ->leftJoin('mbm_production.pr_challan_master as pcm', 'pcc.pr_challan_master_id', '=', 'pcm.id')
                ->whereBetween('po.po_ex_fty', [$request->prod_start_date, $request->prod_end_date])
                ->where('o.mr_buyer_b_id', $request->b_id)
                ->where(function ($query) {
                    $query->whereNull('pcm.challan_type')
                        ->orWhere('pcm.challan_type', 0);
                })
                ->groupBy('po.po_id')
                ->get();
            return $this->response->jsonRespond($getPoList, '');
        } catch (\Exception $e) {
            return $this->response->jsonRespond([], $e->getMessage(), 'error', 500);
        }
    }

    public function targetShipDetails(Request $request)
    {
        // dd($request->all());
        try {
            $input = json_decode($request->fields);

            $endDateReport = date('Y-m-t', strtotime($input->prod_end_date));
            if(isset($input->setModal) && $input->setModal == 'range') {
                $endDateReport = date('Y-m-d', strtotime($input->prod_end_date));
            }

            if(isset($input->gsl_unit_flag) && $input->gsl_unit_flag == true) {
                $input->unit = [16];
            }else {
                $required = [1, 2, 3];
                if (empty(array_diff($required, $input->unit))) {
                    $input->unit[] = 16;
                }
            }
            // dd($request->all(), $input);
            if($request->type == 'target') {
                $getPoQuery = DB::table('mr_purchase_order as po')
                    ->select([
                        'o.mr_buyer_b_id as buyer_id', 'o.order_code', 'po.po_qty', 'po.po_no', 'po.po_ex_fty', 'o.order_delivery_date', 'o.order_qty', 's.stl_no', 'c.clr_name','po.selling_fob',
                        'o.prod_unit as unit_id',
                        'o.prod_unit as prod_unit_id',
                        // DB::raw('CASE WHEN o.prod_unit = 16 THEN o.unit_id ELSE o.prod_unit END as unit_id'),
                        // DB::raw('SUM(pcc.shift_qty) as achieve')
                        DB::raw("'0' as achieve")
                    ])
                    ->leftJoin('mr_order_entry as o', 'po.mr_order_entry_order_id', '=', 'o.order_id')
                    ->leftJoin('mr_style as s', 'o.mr_style_stl_id', '=', 's.stl_id')
                    ->leftJoin('mr_material_color as c', 'po.clr_id', '=', 'c.clr_id')
                    // ->leftJoin('mbm_production.pr_challan_child as pcc', 'po.po_id', '=', 'pcc.po_id')
                    // ->leftJoin('mbm_production.pr_challan_master as pcm', 'pcc.pr_challan_master_id', '=', 'pcm.id')
                    ->whereBetween('po.po_ex_fty', [$input->prod_start_date, $endDateReport])
                    ->where('po.po_qty', '>', 0)
                    ->whereIn('o.prod_unit', $input->unit);
                if(isset($request->b_id) && $request->b_id != null) {
                    $getPoQuery->where('o.mr_buyer_b_id', $request->b_id);
                }
                    /*$getPoQuery->where(function ($query) {
                        $query->whereNull('pcm.challan_type')
                            ->orWhere('pcm.challan_type', 0);
                    });*/
                $getPoList = $getPoQuery->groupBy('po.po_id')->orderBy('po.po_ex_fty')->get();
            }else {
                /*$getPoQuery = DB::table('mbm_production.pr_challan_master as pcm')
                    ->select([
                        'o.mr_buyer_b_id as buyer_id', 'o.order_code', 'po.po_qty', 'po.po_no', 'po.po_ex_fty', 'o.order_delivery_date', 'o.order_qty', 's.stl_no', 'c.clr_name',
                        'o.prod_unit as prod_unit_id',
                        'po.po_id',
                        'pcm.unit_id',
                        'po.selling_fob',
                        DB::raw('SUM(pcc.shift_qty) as achieve'),
                        'pcm.challan_date',
                    ])
                    ->leftJoin('mbm_production.pr_challan_child as pcc', 'pcm.id', '=', 'pcc.pr_challan_master_id')
                    ->leftJoin('mr_purchase_order as po', 'pcc.po_id', '=', 'po.po_id')
                    ->leftJoin('mr_order_entry as o', 'po.mr_order_entry_order_id', '=', 'o.order_id')
                    ->leftJoin('mr_style as s', 'o.mr_style_stl_id', '=', 's.stl_id')
                    ->leftJoin('mr_material_color as c', 'po.clr_id', '=', 'c.clr_id')
                    ->where('pcm.challan_type', 0)
                    ->whereIn('o.prod_unit', $input->unit)
                    // ->whereIn('pcm.unit_id', $input->unit)
                    ->whereBetween('pcm.challan_date', [$input->prod_start_date, $endDateReport]);*/
                $getPoQuery = DB::table('mbmcomm.export_master as pcm')
                ->select([
                        'o.mr_buyer_b_id as buyer_id', 'o.order_code', 'po.po_qty', 'po.po_no', 'po.po_ex_fty', 'o.order_delivery_date', 'o.order_qty', 's.stl_no', 'c.clr_name',
                        'o.prod_unit as prod_unit_id',
                        'po.po_id',
                        // 'pcm.unit_id',
                        'po.selling_fob',
                        DB::raw('SUM(pcc.inv_qty) as achieve'),
                        'pcm.ex_factory_date as challan_date',
                    ])
                // ->leftJoin('cm_file as f', 'pcm.file_id', '=', 'f.id')
                ->leftJoin('mbmcomm.export_child_po_info as pcc', 'pcm.id', '=', 'pcc.export_master_id')
                ->leftJoin('mr_purchase_order as po', 'pcc.mr_purchase_order_id', '=', 'po.po_id')
                ->leftJoin('mr_order_entry as o', 'po.mr_order_entry_order_id', '=', 'o.order_id')
                ->leftJoin('mr_style as s', 'o.mr_style_stl_id', '=', 's.stl_id')
                ->leftJoin('mr_material_color as c', 'po.clr_id', '=', 'c.clr_id')
                ->whereIn('o.prod_unit', $input->unit)
                ->whereIn('pcm.lc_type', [1,2])
                ->where('pcm.is_hub', '<>', 1)
                ->whereBetween('pcm.ex_factory_date', [$input->prod_start_date, $endDateReport]);
                if($request->type == 'ship') {
                    $getPoQuery->whereBetween('po.po_ex_fty', [$input->prod_start_date, $endDateReport]);
                } elseif($request->type == 'early ship') {
                    $getPoQuery->where('po.po_ex_fty', '>', $endDateReport);
                } elseif($request->type == 'late ship') {
                    $getPoQuery->where('po.po_ex_fty', '<', $input->prod_start_date);
                }
                if(isset($request->b_id) && $request->b_id != null) {
                    $getPoQuery->where('o.mr_buyer_b_id', $request->b_id);
                }
                $getPoList = $getPoQuery->groupBy('po.po_id')->orderBy('po.po_ex_fty')->get();
            }
            // dd($input->unit, collect($getPoList)->sum('po_qty'), collect($getPoList)->sum('achieve'));
            return $this->response->jsonRespond($getPoList, '');
        } catch (\Exception $e) {
            return $this->response->jsonRespond([], $e->getMessage(), 'error', 500);
        }
    }

    /*public function otDetailsData(Request $request)
    {
        $data['type'] = 'error';
        $type = $request->type;
        $input = json_decode($request->fields);
        try {
            $params = [];
            $params['date'] = $input->report_date;
            $params['startDate'] = $input->prod_start_date;
            $params['endDate'] = $input->prod_end_date;
            $params['unit'] = $input->unit;
            $params['type'] = $type;
            $otData = [];
            if(in_array(1, $params['unit'])) {
                $otData['mbm'] = $this->getOtData('hr_attendance_mbm', $params);
            }
            if(in_array(2, $params['unit'])) {
                $otData['ceil'] = $this->getOtData('hr_attendance_ceil', $params);
            }
            if(in_array(3, $params['unit'])) {
                $otData['aql'] = $this->getOtData('hr_attendance_aql', $params);
            }
            if(in_array(8, $params['unit'])) {
                $otData['cew'] = $this->getOtData('hr_attendance_cew', $params);
            }
            // dd($otData);
            $data['type'] = 'success';
            $data['values'] = $otData;
        } catch (\Exception $e) {
            $data['message'] = $e->getMessage();
        }
        return response()->json($data);
    }

    public function getOtData($tableName, $params)
    {
        $query = DB::table($tableName . ' as m')
            ->selectRaw('
                in_date,
                SUM(ot_hour) as ot_hour,
                AVG(CASE WHEN b.as_ot = 1 THEN m.ot_hour END) as avg_ot,
                SUM(CASE WHEN b.as_ot = 1 THEN 1 ELSE 0 END) as ot_emp
            ')
            ->leftJoin('hr_as_basic_info as b', 'm.as_id', '=', 'b.as_id')
            ->where('b.as_ot', 1);

        if ($params['type'] == 'day') {
            $query->where('in_date', $params['date']);
        } else {
            $query->whereBetween('in_date', [$params['startDate'], $params['endDate']]);
        }

        $results = $query->groupBy('in_date')->get();
        return [
            'data' => $results,
            'summary' => [
                'emp' => collect($results)->sum('ot_emp')??0,
                'ot_hour' => collect($results)->sum('ot_hour')??0,
                'avg_ot' => collect($results)->avg('avg_ot')
            ]
        ];
    }*/

    public function otDetailsData(Request $request)
    {
        $data['type'] = 'error';
        $type = $request->type;
        $input = json_decode($request->fields);
        
        try {
            $params = [];
            $params['date'] = date('Y-m-d', strtotime($input->report_date));
            $params['startDate'] = date('Y-m-01', strtotime($input->report_date));
            $params['endDate'] = $params['date'];
            $params['unit'] = $input->unit;
            $params['type'] = $type;
            $otData = [];
            $units = [1 => 'mbm', 2 => 'ceil', 3 => 'aql', 8 => 'cew'];

            foreach ($units as $unitId => $unitName) {
                if (in_array($unitId, $params['unit'])) {
                    $otData[$unitName] = $this->getOtData($unitId, $params);
                }
            }

            $data['type'] = 'success';
            $data['values'] = $otData;
        } catch (\Exception $e) {
            $data['message'] = $e->getMessage();
        }

        return response()->json($data);
    }

    public function getOtData($unitId, $params)
    {
        $tableName = get_att_table($unitId);

        $query = DB::table($tableName . ' as m')
            ->selectRaw('
                in_date,
                SUM(m.ot_hour) as ot_hour,
                AVG(CASE WHEN b.as_ot = 1 THEN m.ot_hour ELSE 0 END) as avg_ot,
                SUM(CASE WHEN b.as_ot = 1 THEN 1 ELSE 0 END) as ot_emp
            ')
            ->leftJoin('hr_as_basic_info as b', 'm.as_id', '=', 'b.as_id')
            ->where('b.as_ot', 1);

        if ($params['type'] == 'day') {
            $query->where('in_date', $params['date']);
        } else {
            $query->whereBetween('in_date', [$params['startDate'], $params['endDate']]);
        }

        $results = $query->groupBy('in_date')->get();
        return [
            'data' => $results,
            'summary' => [
                'emp' => $results->sum('ot_emp'),
                'ot_hour' => $results->sum('ot_hour'),
                'avg_ot' => $results->avg('avg_ot')
            ]
        ];
    }


}
