<?php

namespace App\Http\Controllers\Production;

use App\Http\Controllers\Controller;
use App\Http\Controllers\Production\DashboardController;
use App\Models\Hr\Line;
use App\Repository\Hr\AttendanceRepository;
use App\Repository\Hr\EmployeeRepository;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardReportController extends Controller
{   
    protected $employeeRepository;
    protected $attendanceRepository;
    protected $dashboardController;
    public function __construct(AttendanceRepository $attendanceRepository, EmployeeRepository $employeeRepository, DashboardController $dashboardController)
    {
        ini_set('zlib.output_compression', 1);
        $this->attendanceRepository = $attendanceRepository;
        $this->employeeRepository = $employeeRepository;
        $this->dashboardController = $dashboardController;
    }
    public function dailyManpowerData(Request $request)
    {   
        $date = $request->production_date;
        $startDate = date('Y-m-01', strtotime($request->production_date));
        $params = [];
        $params['unit'] = ['1','2','3'];
        $params['excludes']['as_department_id'] = [67];
        $params['excludes']['as_location'] = [12,13];
        $getEmp = $this->employeeRepository->getEmployeeBy($params, $date, ['as_id', 'as_ot', 'associate_id', 'as_doj', 'as_status_date', 'as_status', 'as_emp_type_id', 'as_section_id', 'as_subsection_id', 'as_department_id', 'as_designation_id', DB::raw("CASE WHEN as_unit_id IN (1,4,5) then 1 ELSE as_unit_id END AS as_unit_id")]);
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
        $leave = $this->attendanceRepository->getLeave($date)->toArray();

        $mbmData = $this->dashboardController->getAttendanceData('hr_attendance_mbm', $startDate, $date, $holidayOT, $leave, $getUnitGroupEmp[1]);
        $ceilData = $this->dashboardController->getAttendanceData('hr_attendance_ceil', $startDate, $date, $holidayOT, $leave, $getUnitGroupEmp[2]); 
        $aqlData = $this->dashboardController->getAttendanceData('hr_attendance_aql', $startDate, $date, $holidayOT, $leave, $getUnitGroupEmp[3]);
        // dd($mbmData);
        $mbm = $this->getProData($mbmData, $absentUnit[1]??0, $employeeOnroll[1]??0);
        $ceil = $this->getProData($ceilData, $absentUnit[2]??0, $employeeOnroll[2]??0);
        $aql = $this->getProData($aqlData, $absentUnit[3]??0, $employeeOnroll[3]??0);
        
        return  [
            1 => $mbm,
            2 => $ceil,
            3 => $aql
        ];
    }
    public function deptOTData(Request $request)
    {   
        return $this->getDeptData($request->production_date);
    }
    public function deptAttnData(Request $request)
    {   
        return $this->getDeptData($request->production_date);
    }
    private function getDeptData($production_date){
        $date = $production_date;
        $startDate = date('Y-m-01', strtotime($production_date));
        $params = [];
        $params['unit'] = ['1','2','3'];
        $params['excludes']['as_department_id'] = [67];
        $params['excludes']['as_location'] = [12,13];
        $getEmp = $this->employeeRepository->getEmployeeBy($params, $date, ['as_id', 'as_ot', 'associate_id', 'as_doj', 'as_status_date', 'as_status', 'as_emp_type_id', 'as_section_id', 'as_subsection_id', 'as_department_id', 'as_designation_id', DB::raw("CASE WHEN as_unit_id IN (1,4,5) then 1 ELSE as_unit_id END AS as_unit_id")]);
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
        $leave = $this->attendanceRepository->getLeave($date)->toArray();

        $mbmData = $this->dashboardController->getAttendanceData('hr_attendance_mbm', $startDate, $date, $holidayOT, $leave, $getUnitGroupEmp[1]);
        $ceilData = $this->dashboardController->getAttendanceData('hr_attendance_ceil', $startDate, $date, $holidayOT, $leave, $getUnitGroupEmp[2]); 
        $aqlData = $this->dashboardController->getAttendanceData('hr_attendance_aql', $startDate, $date, $holidayOT, $leave, $getUnitGroupEmp[3]);
        
        return  [
            1 => $this->getProDataDept($mbmData, $absentUnit[1]??0, $employeeOnroll[1]??0),
            2 => $this->getProDataDept($ceilData, $absentUnit[2]??0, $employeeOnroll[2]??0),
            3 => $this->getProDataDept($aqlData, $absentUnit[3]??0, $employeeOnroll[3]??0),
        ];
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
    public function getProDataDept($unitData, $absent, $totalEmp)
    { 
        $proData = $unitData['att'] ?? [];
        $group = collect($proData)->groupBy('as_ot', true)->map(function($a){
            return $a->groupBy('as_section_id', true)->map(function($q){
                $x = (object)[];
                $x->count = $q->count();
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
                "ot_hour" => ($group_ot[124]->ot_hour ?? 0) + ($group_ot[170]->ot_hour ?? 0)
            ],
            "sewing" => [
                "count" => ($group_ot[126]->count ?? 0) + ($group_ot[168]->count ?? 0),
                "ot_hour" => ($group_ot[126]->ot_hour ?? 0) + ($group_ot[168]->ot_hour ?? 0)
            ],
            "washing" => [
                "count" => ($group_ot[152]->count ?? 0) + ($group_ot[167]->count ?? 0) + ($group_ot[199]->count ?? 0),
                "ot_hour" => ($group_ot[152]->ot_hour ?? 0) + ($group_ot[167]->ot_hour ?? 0) + ($group_ot[199]->ot_hour ?? 0)
            ],
            "finishing" => [
                "count" => ($group_ot[127]->count ?? 0) + ($group_ot[171]->count ?? 0),
                "ot_hour" => ($group_ot[127]->ot_hour ?? 0) + ($group_ot[171]->ot_hour ?? 0)
            ],
            "others" => [
                "count" => $group_ot ? $group_ot->reject(function ($value, $key) use ($excludedSectionIDs) {
                    return in_array($key, $excludedSectionIDs);
                })->sum('count') : 0,
                "ot_hour" => $group_ot ? round($group_ot->reject(function ($value, $key) use ($excludedSectionIDs) {
                    return in_array($key, $excludedSectionIDs);
                })->sum('ot_hour'), 2) : 0                
            ]
        ];
        $nonOtData = [
            "cutting" => ($group_nonot[124]->count ?? 0) + ($group_nonot[170]->count ?? 0),
            "sewing" => ($group_nonot[126]->count ?? 0) + ($group_nonot[168]->count ?? 0),
            "washing" => ($group_nonot[152]->count ?? 0) + ($group_nonot[167]->count ?? 0) + ($group_nonot[199]->count ?? 0),
            "finishing" => ($group_nonot[127]->count ?? 0) + ($group_nonot[171]->count ?? 0),
            "others" => $group_nonot ? $group_nonot->reject(function ($value, $key) {
                return in_array($key, [124, 170, 126, 168, 152, 167, 199, 127, 171]);
            })->sum('count') : 0,
        ];
        return [
            0 => $otData,
            1 => $nonOtData
        ];        
    }
    public function dailyEfficiencyData(Request $request)
    {
        return $this->line_target_data($request->unit_id, $request->production_date);
    }
    private function line_target_data($unit_id, $production_date)
    {
        $query = DB::table('pt_sewing_daily_line_targets as a')
            ->join('daily_productions as d', 'a.id', 'd.pt_daily_line_target_id')
            ->leftJoin('hr_floor as b', 'a.hr_floor_id', 'b.hr_floor_id')
            ->leftJoin('hr_line as c', 'a.hr_line_id', 'c.hr_line_id')
            ->leftJoin('mr_style as e', 'd.stl_id', 'e.stl_id')
            ->leftJoin('mr_product_type as f', 'e.prd_type_id', 'f.prd_type_id')
            ->leftJoin('mr_order_entry as h', 'd.order_id', 'h.order_id')
            ->leftJoin('mr_purchase_order as i', 'd.po_id', 'i.po_id')
            ->select('a.mo', 'a.helper', 'a.iron_man', 'a.man_hrs', 'a.hour', 'b.hr_floor_name', 'a.total_man_hrs', 'c.hr_line_name', 'e.stl_no', 'f.prd_type_name', 'e.stl_smv as production_smv', 'e.production_smv as stl_smv', 'h.order_code', 'd.order_id', 'd.status as d_p_status', 'd.prod_qty as d_p_prod_qty', 'd.po_id', 'i.po_no', 'd.clr_id', 'd.mr_operation_type_id', 'd.stl_id', 'a.hr_line_id', 'a.hr_unit_id', 'a.number_worker', 'a.plan_target', 'a.production_date', DB::raw("CONCAT_WS('-',a.hr_line_id, d.hr_unit_id) as group_key"))
            ->where('d.mr_operation_type_id', Line::OPR_SEWING)
            ->where('d.prod_qty', '>', '0')
            ->where('a.hr_unit_id', $unit_id)
            ->where('a.production_date', $production_date)
            ->orderByRaw('CAST(c.hr_line_name AS UNSIGNED) ASC')
            ->get();

        $monthYear = Carbon::parse($production_date)->format('Y-m');
        $line_loading_plan = DB::table('line_loading_plan')->where('unit_id', $unit_id)->where('plan_month_year', $monthYear)->whereIn('line_id', $query->pluck('hr_line_id')->unique())->get();
        $line_loading_plan_l_p = $line_loading_plan->groupBy(['line_id', 'po_no']);
        $line_loading_plan_l_o = $line_loading_plan->groupBy(['line_id', 'order_no']);
        $color = material_color_by_id();
        $line_target_data = $query->groupBy(['group_key', 'order_id', 'po_id']);

        $line_target_data = collect($line_target_data)->map(function ($q) use ($color, $line_loading_plan_l_p, $line_loading_plan_l_o) {
            $q = collect($q)->map(function ($a) use ($color, $line_loading_plan_l_p, $line_loading_plan_l_o) {
                $a = collect($a)->map(function ($r) use ($color, $line_loading_plan_l_p, $line_loading_plan_l_o) {
                    $d = collect($r[0])->except(['d_p_status', 'd_p_prod_qty']);
                    $status_wise_out_qty = $r->groupBy('d_p_status');
                    $d['color_name'] = isset($r[0]->clr_id) ? $color[$r[0]->clr_id]->clr_name : null;
                    $d['man_hrs'] = isset($r[0]->man_hrs) ? unserialize($r[0]->man_hrs) : null;
                    $d['total_man_power'] = $r[0]->mo + $r[0]->helper + $r[0]->iron_man;
                    $calcResMin = collect($d['man_hrs'])->sum('calcResMin')??0;
                    $d['out_d_p_prod_qty'] = isset($status_wise_out_qty['Out']) ? $status_wise_out_qty['Out']->sum('d_p_prod_qty') : null;
                    
                    if($calcResMin == 0 && $d['total_man_hrs'] > 0){
                        $efficiency_percentage = ((($d['out_d_p_prod_qty'] * $r[0]->stl_smv) / 60) / $d['total_man_hrs']) * 100??0;
                    }else{
                        $efficiency_percentage = (collect($d['man_hrs'])->sum('calcResMin') / 60) != 0 ? ((($d['out_d_p_prod_qty'] * $r[0]->stl_smv) / 60) / (collect($d['man_hrs'])->sum('calcResMin') / 60)) * 100 : 0;
                    }

                    if (isset($r[0]->po_id) && $r[0]->po_id != '') {
                        $line_loading_plan_data = $line_loading_plan_l_p[$r[0]->hr_line_id][$r[0]->po_no] ?? null;
                        if ($line_loading_plan_data == null) {
                            $line_loading_plan_data = $line_loading_plan_l_o[$r[0]->hr_line_id][$r[0]->order_code] ?? null;
                        }
                    } else {
                        $line_loading_plan_data = $line_loading_plan_l_o[$r[0]->hr_line_id][$r[0]->order_code] ?? null;
                    }
                    $plan_target_efficiency = isset($line_loading_plan_data) ? $line_loading_plan_data->first()->plan_eff : null;
                     
                    $d['efficiency_percentage'] = number_format($efficiency_percentage, 2);
                    $d['plan_target_efficiency'] = number_format($plan_target_efficiency, 2);
                    return $d;
                })->values();
                return $a;
            })->values();
            return $q;
        })->values();

        $planSah = [];
        $planManHour = [];
        $daySah = [];
        $manPowers = [];

        foreach ($line_target_data as $group) {
            foreach ($group as $subGroup) {
                foreach ($subGroup as $c) {
                    $planSah[$c['stl_id']] = [
                        'stl_smv' => $c['stl_smv'],
                        'plan_target' => $c['plan_target'],
                        'sah' => (floatval($c['stl_smv']) * floatval($c['plan_target'])) / 60,
                    ];

                    if (isset($c['number_worker'])) {
                        $planManHour[$c['hr_line_id']] = floatval($c['number_worker']) * floatval($c['hour']);
                    }

                    if (isset($c['out_d_p_prod_qty']) && intval($c['out_d_p_prod_qty']) > 0) {
                        $daySah[] = [
                            'out_d_p_prod_qty' => $c['out_d_p_prod_qty'],
                            'stl_smv' => $c['stl_smv'],
                            'sah' => (floatval($c['out_d_p_prod_qty']) * floatval($c['stl_smv'])) / 60
                        ];
                    }

                    if (isset($c['total_man_power'])) {
                        $manPowers[$c['hr_line_id']] = $c['total_man_power'];
                    }
                }
            }
        }

        $totalPlanSah = array_reduce($planSah, function ($carry, $item) {
            return $carry + $item['sah'];
        }, 0);

        $totalPlanManHour = array_reduce($planManHour, function ($carry, $item) {
            return $carry + $item;
        }, 0);

        $planTargetEffi = ($totalPlanManHour != 0) ? ($totalPlanSah / $totalPlanManHour) * 100 : 0;

        $totalDaySah = array_reduce($daySah, function ($carry, $item) {
            return $carry + $item['sah'];
        }, 0);

        $totalManPowers = array_reduce($manPowers, function ($carry, $item) {
            return $carry + $item;
        }, 0);

        $avgEffi = ($totalManPowers != 0) ? ($totalDaySah / $totalManPowers) : 0;
        $monthYear = Carbon::parse($production_date)->format('Y-m');
        $plan = DB::table('cuttingedgedb.line_loading_plan as llp')
        ->select("llt.plan_target", "llt.plan_date", "llp.plan_eff")
        ->join('line_loading_target as llt', 'llp.id', 'llt.line_loading_id')
        ->where('llp.unit_id', $unit_id)
        ->where('llt.plan_date', $production_date)
        ->where('llp.plan_month_year', $monthYear)
        // ->groupBy('llp.line_id')
        ->avg('plan_eff');
        $data['value'] = $line_target_data;
        $data['target_old'] = number_format($planTargetEffi, 2);
        $data['achieved'] = number_format($avgEffi, 2);
        $data['target'] = $plan > 0 ? number_format($plan, 2) : 0;
        return $data;
    }

    public function monthlyEfficiencyData(Request $request)
    {
        $selectedMonth = $request->input('selectedMonth');
        if (!Carbon::parse($selectedMonth)->isValid()) {
            return response()->json(['error' => 'Invalid date selected.'], 400);
        }
        $startOfMonth = Carbon::parse($selectedMonth)->startOfMonth();
        $endOfMonth = Carbon::parse($selectedMonth)->endOfMonth();
        $monthlyData = [];
        $unit = $request->input('unit_id', auth()->user()->employee->as_unit_id);

        $currentDate = clone $startOfMonth;
        while ($currentDate <= $endOfMonth) {
            $dayData = $this->line_target_data($unit, $currentDate->toDateString());
            if (!$dayData) {
                $dayData = [];
            }
            $monthlyData[] = $dayData;
            $currentDate->addDay();
        }

        return response()->json($monthlyData);
    }

}