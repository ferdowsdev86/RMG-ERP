<?php

namespace App\Http\Controllers\Production;

use DateTime;
use DatePeriod;
use DateInterval;
use Carbon\Carbon;
use App\Models\Hr\Line;
use Carbon\CarbonPeriod;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use App\Models\Merch\MrPurchaseOrder;
use Illuminate\Support\Facades\Cache;
use App\Repository\Hr\EmployeeRepository;
use App\Repository\Hr\AttendanceRepository;

class DashboardController extends Controller
{
    protected $attendanceRepository;
    protected $employeeRepository;

    public function __construct(AttendanceRepository $attendanceRepository, EmployeeRepository $employeeRepository)
    {
        ini_set('zlib.output_compression', 1);
        $this->attendanceRepository = $attendanceRepository;
        $this->employeeRepository = $employeeRepository;
    }

    public function index(Request $request)
    {
        $unitPermission = auth()->user()->unit_permissions();
        // dd($unitPermission);
        $todaysDate = Carbon::today()->toDateString();
        $startOfTheMonth = Carbon::today()->startOfMonth()->format('Y-m-d');
        $endOfTheMonth = Carbon::today()->endOfMonth()->format('Y-m-d');
        // dd($startOfTheMonth, $endOfTheMonth);
        $dailyDate = $request->dailyDate ?? Carbon::yesterday()->toDateString();
        $todaysDate = Carbon::today()->toDateString();
        $unit = $request->unit_id ?? $unitPermission[0];
        $changed_date_status = isset($request->changed_date_status) ? $request->changed_date_status : 'no';
        $plan = $this->getDailyPlan($dailyDate, $unit,$changed_date_status);
        $target = $this->getDailyTarget($dailyDate, $unit,$changed_date_status);
        $achieved = $this->getDailyAchieved($dailyDate, $unit,$changed_date_status);
        // dd($achieved);

        // weekInfo
        Carbon::setWeekStartsAt(Carbon::SATURDAY);
        Carbon::setWeekEndsAt(Carbon::FRIDAY);
        $startOfWeek = Carbon::now()->startOfWeek()->toDateString();
        $endOfWeek = Carbon::now()->endOfWeek()->toDateString();
        $currentWeekDate = Carbon::parse($startOfWeek);
        $curStartDate = $currentWeekDate->toDateString();
        $curEndDate = Carbon::parse($endOfWeek)->toDateString();

        $tomorrow = Carbon::tomorrow();
        // $tomorrowString = $tomorrow->toDateString();
        // $sevenDaysBefore = $tomorrow->copy()->subDays(7)->toDateString();
        $weekStartDate = Carbon::now()->startOfWeek(Carbon::SATURDAY)->format('Y-m-d');
        $weekEndDate = Carbon::now()->endOfWeek(Carbon::FRIDAY)->format('Y-m-d');
        $weeklyData = $this->getWeeklyData($unit, $weekStartDate, $weekEndDate);
        // dd($weeklyData);

        // $monthlyEffiData = $this->line_target_data($unit, [$startOfTheMonth, $endOfTheMonth]);
        $monthlyEffiData = [];
        // return response()->json($monthlyEffiData);
        // shipment data
        $units = collect(unit_by_id())->whereIn('hr_unit_id', [1, 2, 3])->map(function ($q) {
            return (object)[
                'unit_id' => $q['hr_unit_id'],
                'unit_name' => $q['hr_unit_short_name']
            ];
        })->keyBy('unit_id');
        if(isset($request->unit_id) && $request->unit_id != null){
            $accessUnit[] = $units[$request->unit_id];
        }else{
            if(in_array(1, auth()->user()->unit_permissions())){
                $accessUnit[] = $units[1];
            }elseif(in_array(2, auth()->user()->unit_permissions())){
                $accessUnit[] = $units[2];
            }elseif(in_array(3, auth()->user()->unit_permissions())){
                $accessUnit[] = $units[3];
            }else{
                $accessUnit = $units;
            }
        }

        $unitWiseDailyProductionTarget = collect(DB::table('pt_sewing_daily_line_targets')
            ->select('hr_unit_id', 'target_qty', 'opr_id', 'production_date')
            ->where('opr_id', 2)
            ->whereIn('hr_unit_id', collect($accessUnit)->pluck('unit_id'))
            ->where('production_date', $dailyDate)

            ->orderBy('hr_unit_id', 'asc')
            ->get())->groupBy('hr_unit_id')->map(function ($q) {
            return collect($q)->sum('target_qty');
        })->all();

        /*$unitWiseDailyProductionAchieved = collect(DB::table('daily_productions')
            ->select('prod_unit_id', 'prod_qty', 'mr_operation_type_id', 'prod_date')
            ->where([['mr_operation_type_id', 2], ['status', 'Out']])
            ->whereIn('prod_unit_id', collect($units)->pluck('unit_id'))
            ->where('prod_date', $dailyDate)
            ->orderBy('prod_unit_id', 'asc')
            ->get())->groupBy('prod_unit_id')->map(function ($q) {
            return collect($q)->sum('prod_qty');
        })->all();*/
        // $purchase_orders = DB::table('mr_purchase_order')
        // ->where('po_ex_fty','>=',date('Y-m-d',strtotime($dailyDate. ' -7 days')))
        // ->select('po_id','po_ex_fty','po_no')
        // ->get()->keyBy('po_id');
        // $po_ids = collect($purchase_orders)->pluck('po_id')->all();
        $productionUnits = collect($accessUnit)->pluck('unit_id');
        $productionAchieved = $this->productionAchieved($productionUnits,$dailyDate);
        $dailyCutting = $productionAchieved->where('mr_operation_type_id',1)->sum('prod_qty');
        $dailySewing  = $productionAchieved->where('mr_operation_type_id',2)->sum('prod_qty');
        $dailyWash    = $productionAchieved->where('mr_operation_type_id',9)->sum('prod_qty');
        $dailyFinishing = $productionAchieved->where('mr_operation_type_id',3)->sum('prod_qty');
        // if(($dailyCutting + $dailySewing + $dailyWash + $dailyFinishing) > 0)
        // {
        //     $dailyProduction = $productionAchieved;
        //     $previousDate = $dailyDate;
        //     $getPacking = $this->getPacking($productionUnits,$previousDate);
        // }else{
            if(date('l',strtotime($dailyDate)) == 'Friday')
            {
                if(isset($request->changed_date_status) && $request->changed_date_status == 'yes')
                {
                    $dailyProduction = $productionAchieved;
                    $previousDate = $dailyDate;
                    $getPacking = $this->getPacking($productionUnits,$previousDate);
                }else{
                    $dailyProduction = $this->productionAchieved($productionUnits,date('Y-m-d',strtotime($dailyDate.' -1 day')));
                    $previousDate = date('Y-m-d',strtotime($dailyDate.' -1 day'));
                    $getPacking = $this->getPacking($productionUnits,$previousDate);
                }

            }else{
                $dailyProduction = $productionAchieved;
                $previousDate = $dailyDate;
                $getPacking = $this->getPacking($productionUnits,$previousDate);
            }
        // }

        $unitWiseDailyProductionAchieved = collect($productionAchieved)->where('mr_operation_type_id', 2)->groupBy('prod_unit_id', true)->map(function($q){
            return $q->sum('prod_qty')??0;
        })->all();

        $buyer = buyer_by_id();

        //monthly
        $startDate = Carbon::now()->startOfMonth();
        $endDate = Carbon::now()->endOfMonth();
        $input = [
            'from_date' => $startDate,
            'to_date' => $endDate,
            'date_type' => 1,
            'today' => $dailyDate,
            'units' => $accessUnit,
            'changed_date_status' => isset($request->changed_date_status) ? $request->changed_date_status : ''
        ];

        $received_shipped = $this->receivable_vs_shipped_report($input);

        if(count($productionAchieved) > 0 && count($received_shipped['today_shipment']) > 0){
            $productionAchieved = array_merge($productionAchieved->toArray(), $received_shipped['today_shipment']);
        }elseif(count($received_shipped['today_shipment']) > 0){
            $productionAchieved = $received_shipped['today_shipment'];
        }
        // dd($productionAchieved);
        $buyers = DB::table('mr_buyer')->pluck('b_shortname','b_id')->toArray();
        $oprWiseData['buyer'] = collect($buyers)->map(function($buyer_name, $b_id)use($dailyProduction,$getPacking){
            $p = (object)[];
            $p->b_id = $b_id;
            $p->buyer_name = $buyer_name;
            $p->cutting = collect($dailyProduction)->where('buyer_id',$p->b_id)->where('mr_operation_type_id', 1)->sum('prod_qty')??0;
            $p->sewing = collect($dailyProduction)->where('buyer_id',$p->b_id)->where('mr_operation_type_id', 2)->sum('prod_qty')??0;
            $p->finishing = collect($dailyProduction)->where('buyer_id',$p->b_id)->where('mr_operation_type_id', 3)->sum('prod_qty')??0;
            $p->shipped = $getPacking[$p->b_id]??0;
            $p->wash = collect($dailyProduction)->where('buyer_id',$p->b_id)->where('mr_operation_type_id', 9)->count() > 0 ? collect($dailyProduction)->where('buyer_id',$p->b_id)->where('mr_operation_type_id', 9)->sum('prod_qty') - collect($dailyProduction)->where('buyer_id',$p->b_id)->where('mr_operation_type_id', 9)->sum('rewash_qty') : 0;
            $p->total = collect($dailyProduction)->sum('prod_qty')??0;
            return ($p->cutting+$p->sewing+$p->finishing+$p->wash+$p->shipped) > 0 ? $p : null;
        })->filter()->values()->sortByDesc('total');
        $oprWiseData['summary']['cutting'] = collect($oprWiseData['buyer'])->sum('cutting')??0;
        $oprWiseData['summary']['sewing'] = collect($oprWiseData['buyer'])->sum('sewing')??0;
        $oprWiseData['summary']['finishing'] = collect($oprWiseData['buyer'])->sum('finishing')??0;
        $oprWiseData['summary']['shipped'] = collect($oprWiseData['buyer'])->sum('shipped')??0;
        $oprWiseData['summary']['wash'] = collect($oprWiseData['buyer'])->sum('wash')??0;

        $unitsShipment = collect($units)->map(function ($q) use ($unitWiseDailyProductionTarget, $unitWiseDailyProductionAchieved, $received_shipped) {
            $q->daily_target = isset($unitWiseDailyProductionTarget[$q->unit_id]) ? $unitWiseDailyProductionTarget[$q->unit_id] : 0;
            $q->daily_achieved = isset($unitWiseDailyProductionAchieved[$q->unit_id]) ? $unitWiseDailyProductionAchieved[$q->unit_id] : 0;
            $q->shipped_target_qty = isset($received_shipped['target_data'][$q->unit_id]) ? $received_shipped['target_data'][$q->unit_id]->target : 0;
            $q->shipped_achieved_qty = isset($received_shipped['achieved_data'][$q->unit_id]) ? $received_shipped['achieved_data'][$q->unit_id]->achieved : 0;
            return  $q;
        });

        if ($request->dailyDate) {

            $dailyBlock = [
                "plan" => $plan,
                "target" => $target,
                "achieved" => $achieved,
                "prod_data" => $oprWiseData,
                "previousDate" => $previousDate,
            ];
            return response()->json($dailyBlock);
        } else {
            $dailyBlock = [
                "plan" => $plan,
                "target" => $target,
                "achieved" => $achieved,
            ];
            $current_month = date('Y-m');
            $date = ['monthStartDate' => date('Y-m-01'),'monthEndDate' => date('Y-m-t')];
            $buyers = DB::table('mr_buyer')->select('b_id','b_shortname')->get();
            return view('production.dashboard', compact('dailyBlock', 'weeklyData', 'monthlyEffiData', 'unitPermission', 'unitWiseDailyProductionTarget',
             'unitWiseDailyProductionAchieved', 'unitsShipment', 'oprWiseData','current_month','date','previousDate','buyers'));
        }
    }

    private function productionAchieved($units,$date)
    {
        return collect(DB::table('daily_productions as p')
            ->select('p.prod_unit_id', 'p.prod_qty','p.rewash_qty', 'p.mr_operation_type_id', 'p.prod_date',DB::raw("(CASE WHEN p.os_order_id IS NOT NULL THEN 186 ELSE o.mr_buyer_b_id END) as buyer_id"))
            ->leftJoin('mr_order_entry as o', 'p.order_id', 'o.order_id')
            ->where('p.status', 'Out')
            ->whereIn('p.prod_unit_id', $units)
            ->where('p.prod_date', $date)
            // ->whereIn('p.po_id',$po_ids)
            ->orderBy('p.prod_unit_id', 'asc')
            ->get());
    }
    private function getPacking($units,$date)
    {
       return DB::table('mbm_production.pr_challan_child as pc')
            ->join('mbm_production.pr_challan_master as pm','pc.pr_challan_master_id','pm.id')
            ->join('mr_purchase_order as po','pc.po_id','po.po_id')
            ->join('mr_order_entry as o','po.mr_order_entry_order_id','o.order_id')
            ->whereBetween('pm.challan_date', [$date, $date])
            ->where('pm.challan_type',0)
            ->whereIn('pm.unit_id', $units)
            // ->whereIn('pc.po_id',$po_ids)
            ->selectRaw("o.mr_buyer_b_id,SUM(pc.shift_qty) as ship_qty")
            ->groupBy('o.mr_buyer_b_id')
            ->get()
            ->pluck('ship_qty', 'mr_buyer_b_id');
    }

    private function getDailyPlan($dailyDate, $unit,$changed_date_status)
    {
        // $defultUnit = auth()->user()->employee->as_unit_id ?? 1;
        // $defultUnit = 2;
        $date = $dailyDate;
        if(date('l',strtotime($dailyDate)) == 'Friday')
        {
            $date = $changed_date_status == 'yes' ? $dailyDate : date('Y-m-d',strtotime($dailyDate.' -1 day'));
        }
        return DB::table('line_loading_plan as llp')
            ->selectRaw('SUM(llt.plan_target) as target')
            ->join('line_loading_target as llt', 'llt.line_loading_id', 'llp.id')
            ->where('llp.unit_id', $unit)
            ->where('llt.plan_date', $date)
            ->value('target') ?? 0;
    }

    private function getDailyTarget($dailyDate, $unit,$changed_date_status)
    {
        $date = $dailyDate;
        if(date('l',strtotime($dailyDate)) == 'Friday')
        {
            $date = $changed_date_status == 'yes' ? $dailyDate : date('Y-m-d',strtotime($dailyDate.' -1 day'));
        }
        return DB::table('pt_sewing_daily_line_targets as pt')
            ->selectRaw('SUM(pt.target_qty) as target')
            ->where('pt.hr_unit_id', $unit)
            ->where('pt.production_date', $date)
            ->where('pt.opr_id', Line::OPR_SEWING)
            ->value('target') ?? 0;
    }

    private function getDailyAchieved($dailyDate, $unit,$changed_date_status)
    {
        $date = $dailyDate;
        if(date('l',strtotime($dailyDate)) == 'Friday')
        {
            $date = $changed_date_status == 'yes' ? $dailyDate : date('Y-m-d',strtotime($dailyDate.' -1 day'));
        }
        return DB::table('daily_productions as x')
            ->selectRaw('SUM(x.prod_qty) as achieve')
            ->where('x.prod_date',$date)
            ->where('x.mr_operation_type_id', Line::OPR_SEWING)
            ->where('x.status', 'Out')
            ->where('x.prod_unit_id', $unit)
            ->orderByDesc('x.created_at')
            ->orderByDesc('x.prod_date')
            ->value('achieve') ?? 0;
    }

    private function getWeeklyData($unit, $startDate, $endDate)
    {
        $weeklyData = [];
        $weeklyTarget = $this->_getDateRangeTargetQty($unit, $startDate, $endDate);
        $weeklyPlan = $this->_getDateRangePlan($unit, $startDate, $endDate);
        // dd($weeklyPlan);
        $weeklyAchieved = $this->getDateRangeAchieve($unit, $startDate, $endDate);

        $period = new DatePeriod(new DateTime($startDate), new DateInterval('P1D'), new DateTime($endDate));
        // dd($period, $startDate, $endDate, $weeklyPlanTarget, $weeklyAchieved);
        foreach ($period as $key => $dt) {
            $dayData = [
                'date' => $dt->format('Y-m-d'),
                'floor' => $dt->format('d-M'),
                'plan' => isset($weeklyPlan[$dt->format('Y-m-d')]) ? $weeklyPlan[$dt->format('Y-m-d')]->plan ?? 0 : 0,
                'target' => isset($weeklyTarget[$dt->format('Y-m-d')]) ? $weeklyTarget[$dt->format('Y-m-d')]->target ?? 0 : 0,
                'achieved' => $weeklyAchieved[$dt->format('Y-m-d')] ?? 0,
            ];
            $weeklyData[] = $dayData;
        }
        return $weeklyData;
    }

    public function getWeeklyPlan($startDate, $endDate)
    {
        $defultUnit = 2;
        return DB::table('pt_sewing_daily_line_targets as pt')
            ->select('production_date', DB::raw('SUM(plan_target) as plan'))
            ->where('pt.hr_unit_id', $defultUnit)
            ->whereBetween('pt.production_date', [$startDate, $endDate])
            ->where('pt.opr_id', Line::OPR_SEWING)
            ->groupBy('production_date')
            ->get()
            ->pluck('plan', 'production_date');
    }

    private function _getDateRangeTargetQty($unit, $startDate, $endDate)
    {
        return DB::table('pt_sewing_daily_line_targets as pt')
            ->select('production_date', DB::raw('SUM(target_qty) as target'))
            ->where('pt.hr_unit_id', $unit)
            ->whereBetween('pt.production_date', [$startDate, $endDate])
            ->where('pt.opr_id', Line::OPR_SEWING)
            ->groupBy('production_date')
            ->get()
            ->keyBy('production_date');
    }

    private function _getDateRangePlan($unit, $startDate, $endDate)
    {
        return DB::table('line_loading_plan as llp')
            ->select('llt.plan_date', DB::raw('SUM(llt.plan_target) as plan'))
            ->join('line_loading_target as llt', 'llt.line_loading_id', 'llp.id')
            ->where('llp.unit_id', $unit)
            ->whereBetween('llt.plan_date', [$startDate, $endDate])
            ->groupBy('plan_date')
            ->get()
            ->keyBy('plan_date');

        // return DB::table('pt_sewing_daily_line_targets as pt')
        //     ->select('production_date', DB::raw('SUM(plan_target) as plan'), DB::raw('SUM(target_qty) as target'))
        //     ->where('pt.hr_unit_id', $unit)
        //     ->whereBetween('pt.production_date', [$startDate, $endDate])
        //     ->where('pt.opr_id', Line::OPR_SEWING)
        //     ->groupBy('production_date')
        //     ->get()
        //     ->keyBy('production_date');
    }

    public function getDateRangeAchieve($unit, $startDate, $endDate)
    {
        return DB::table('daily_productions as x')
            ->select('prod_date', DB::raw('SUM(x.prod_qty) as achieve'))
            ->whereBetween('x.prod_date', [$startDate, $endDate])
            ->where('x.mr_operation_type_id', Line::OPR_SEWING)
            ->where('x.status', 'Out')
            ->where('x.prod_unit_id', $unit)
            ->groupBy('prod_date')
            ->get()
            ->pluck('achieve', 'prod_date');
    }

    public function getFloorWiseEmp(Request $request)
    {
        $specifiedDesignations = [298, 392, 255];
        $query = DB::table('hr_as_basic_info as bi')
            ->select(
                'bi.as_floor_id',
                DB::raw('LOWER(hf.hr_floor_name) as floor_name'),
                'bi.as_line_id',
                'hl.hr_line_name as line_name',
                DB::raw('IF(bi.as_designation_id IN (' . implode(',', $specifiedDesignations) . '), bi.as_designation_id, "others") as designation_id'),
                DB::raw('IF(bi.as_designation_id IN (' . implode(',', $specifiedDesignations) . '), hd.hr_designation_name, "Others") as designation_name'),
                DB::raw('COUNT(bi.as_id) as empCount'),
                DB::raw('GROUP_CONCAT(bi.as_id) as empIdArray')
            )
            ->leftJoin('hr_floor as hf', 'hf.hr_floor_id', '=', 'bi.as_floor_id')
            ->leftJoin('hr_line as hl', 'hl.hr_line_id', '=', 'bi.as_line_id')
            ->leftJoin('hr_designation as hd', 'hd.hr_designation_id', '=', 'bi.as_designation_id')
            ->whereIn('bi.as_id', $request->params['idList'])
            ->groupBy('hf.hr_floor_name', 'hl.hr_line_name', 'designation_id', 'designation_name')
            ->orderByRaw('CAST(LOWER(hf.hr_floor_name) AS UNSIGNED), LOWER(hf.hr_floor_name)')
            ->get();

        $floorWiseData = [];

        foreach ($query as $item) {
            $floorName = $item->floor_name;
            $lineId = $item->as_line_id;
            $designationId = $item->designation_id;
            $designationName = $item->designation_name;

            $floorKey = $floorName;

            if (!isset($floorWiseData[$floorKey])) {
                $floorWiseData[$floorKey] = [
                    'floor_name' => $floorName ?? 'N/A',
                    'lines' => [],
                    'total_empCount' => 0,
                    'empIdArray' => [],
                    'designations' => [],
                ];
            }

            $lineExists = false;
            foreach ($floorWiseData[$floorKey]['lines'] as &$line) {
                if ($line['as_line_id'] === $lineId) {
                    $lineExists = true;
                    break;
                }
            }

            if (!$lineExists) {
                $floorWiseData[$floorKey]['lines'][] = [
                    'as_line_id' => $lineId,
                    'line_name' => $item->line_name ?? 'N/A',
                    'designations' => [],
                    'empCount' => 0,
                    'empIdArray' => [],
                ];
            }

            foreach ($floorWiseData[$floorKey]['lines'] as &$line) {
                if ($line['as_line_id'] === $lineId) {
                    if (!isset($line['designations'][$designationId])) {
                        $line['designations'][$designationId] = [
                            'designation_id' => $designationId,
                            'designation_name' => $designationName,
                            'empCount' => 0,
                            'empIdArray' => [],
                        ];
                    }

                    $line['designations'][$designationId]['empCount'] += $item->empCount;
                    $line['designations'][$designationId]['empIdArray'] = array_merge(
                        $line['designations'][$designationId]['empIdArray'],
                        array_map('intval', explode(',', $item->empIdArray))
                    );

                    $line['empCount'] += $item->empCount;
                    $line['empIdArray'] = array_merge(
                        $line['empIdArray'],
                        array_map('intval', explode(',', $item->empIdArray))
                    );

                    break;
                }
            }

            if (!isset($floorWiseData[$floorKey]['designations'][$designationId])) {
                if ($designationName === 'OPERATOR') {
                    $desSl = 0;
                } elseif ($designationName === 'IRONMAN') {
                    $desSl = 1;
                } elseif ($designationName === 'HELPER') {
                    $desSl = 2;
                } else {
                    $desSl = 3;
                }

                $floorWiseData[$floorKey]['designations'][$designationId] = [
                    'designation_id' => $designationId,
                    'designation_name' => $designationName,
                    'serial' => $desSl,
                    'empCount' => 0,
                    'empIdArray' => [],
                ];
            }

            $floorWiseData[$floorKey]['designations'][$designationId]['empCount'] += $item->empCount;
            $floorWiseData[$floorKey]['designations'][$designationId]['empIdArray'] = array_merge(
                $floorWiseData[$floorKey]['designations'][$designationId]['empIdArray'],
                array_map('intval', explode(',', $item->empIdArray))
            );

            $floorWiseData[$floorKey]['total_empCount'] += $item->empCount;
            $floorWiseData[$floorKey]['empIdArray'] = array_merge(
                $floorWiseData[$floorKey]['empIdArray'],
                array_map('intval', explode(',', $item->empIdArray))
            );
        }

        foreach ($floorWiseData as &$floor) {
            usort($floor['designations'], function ($a, $b) {
                return $a['serial'] <=> $b['serial'];
            });
            foreach ($floor['lines'] as &$line) {
                usort($line['designations'], function($a, $b) {
                    if ($a['designation_name'] === 'OPERATOR') {
                        return -1;
                    } elseif ($b['designation_name'] === 'OPERATOR') {
                        return 1;
                    } else {
                        return strcmp($a['designation_name'], $b['designation_name']);
                    }
                });
            }
            $floor['designations'] = array_values($floor['designations']);
        }

        $formattedData = array_values($floorWiseData);

        return response()->json([
            "values" => $formattedData,
            "count" => count($request->params['idList']),
            "idList" => $request->params['idList'],
        ]);
    }

    public function attnSummary(Request $request)
    {
        $query = DB::table('hr_as_basic_info as a')
            ->select(
                'a.as_id',
                'a.as_name',
                'a.as_contact',
                'd.hr_designation_name',
                'dp.hr_department_name',
                's.hr_section_name',
                'sub.hr_subsec_name',
                'f.hr_floor_name',
                'l.hr_line_name',
                DB::raw("DATE_FORMAT(b.in_time, '%H:%i') AS in_time"),
                DB::raw("DATE_FORMAT(b.out_time, '%H:%i') AS out_time")
            )
            ->leftJoin('hr_designation as d', 'a.as_designation_id', 'd.hr_designation_id')
            ->leftJoin('hr_department as dp', 'a.as_department_id', 'dp.hr_department_id')
            ->leftJoin('hr_section as s', 'a.as_section_id', 's.hr_section_id')
            ->leftJoin('hr_subsection as sub', 'a.as_subsection_id', 'sub.hr_subsec_id')
            ->leftJoin('hr_floor as f', 'a.as_floor_id', 'f.hr_floor_id')
            ->leftJoin('hr_line as l', 'a.as_line_id', 'l.hr_line_id')
            ->whereIn('a.as_id', $request->params['idList']);

        $attendanceTable = '';
        if ($request->params['unit'] == 1) {
            $attendanceTable = 'hr_attendance_mbm';
        } elseif ($request->params['unit'] == 2) {
            $attendanceTable = 'hr_attendance_ceil';
        } elseif ($request->params['unit'] == 3) {
            $attendanceTable = 'hr_attendance_aql';
        }

        if (!empty($attendanceTable)) {
            $query->leftJoin($attendanceTable . ' as b', function ($join) use ($request) {
                $join->on('a.as_id', 'b.as_id')->where('b.in_date', $request->params['date'])->whereIn('b.as_id', $request->params['idList']);
            });
        }

        $query = $query->get();
        return response()->json($query);
    }

    public function modalSummary(Request $request)
    {
        $unitPermission = auth()->user()->unit_permissions();
        $unit = $request->unit_id ?? $unitPermission[0];
        if ($request->has('dailyDate') && $request->has('paramName') && $request->has('summaryType')) {
            $summaryDetails = [];
            $totalQty = 0;
            switch ($request->paramName) {
                case 'Achiv.':
                case 'Achieved':
                    $summaryDetails = $this->getAchievedSummaryDetails($request->dailyDate, $unit, $request->summaryType);
                    break;
                case 'Targ':
                case 'Target':
                    $summaryDetails = $this->getTargetSummaryDetails($request->dailyDate, $unit, $request->summaryType);
                    break;
                case 'Pln.':
                case 'Plan':
                    $summaryDetails = $this->getPlanSummaryDetails($request->dailyDate, $unit, $request->summaryType);
                    break;
            }

            if (count($summaryDetails) == 0) {
                return response()->json(['message' => 'No Data Found!'], 400);
            }

            $totalQty = $summaryDetails->sum('qty');

            return response()->json([
                'summaryDetails' => $summaryDetails,
                'totalQty' => $totalQty
            ]);
        }
    }

    private function getAchievedSummaryDetails($dailyDate, $unit, $summaryType)
    {
        $query = DB::table('daily_productions as dp')
            ->select('po.po_no', 'po.po_qty', 'po.po_ex_fty', 'o.order_code', 'dp.prod_qty as qty', 'hl.hr_line_name', 'stl.stl_no', 'mmc.clr_name')
            ->leftJoin('pt_sewing_daily_line_targets as pt', 'pt.id', '=', 'dp.pt_daily_line_target_id')
            ->leftJoin('mr_purchase_order as po', 'dp.po_id', '=', 'po.po_id')
            ->leftJoin('hr_line as hl', 'pt.hr_line_id', '=', 'hl.hr_line_id')
            ->leftJoin('mr_style as stl', 'dp.stl_id', '=', 'stl.stl_id')
            ->leftJoin('mr_material_color as mmc', 'dp.clr_id', '=', 'mmc.clr_id')
            ->leftJoin('mr_order_entry as o', 'dp.order_id', '=', 'o.order_id')
            ->where('dp.prod_unit_id', $unit)
            ->where('dp.mr_operation_type_id', Line::OPR_SEWING)
            ->where('dp.status', 'Out')
            ->where('dp.prod_qty', '>', 0)
            ->orderByDesc('dp.created_at')
            ->orderByDesc('dp.prod_date');

        if ($summaryType == 'monthlyProduction') {
            $dailyDateCarbon = Carbon::parse($dailyDate);
            $endOfWeek = $dailyDateCarbon->copy()->addDays(6);
            $query->whereBetween('dp.prod_date', [$dailyDateCarbon->toDateString(), $endOfWeek->toDateString()]);
        } else {
            $query->where('dp.prod_date', $dailyDate);
        }

        return $query->get();
    }

    private function getTargetSummaryDetails($dailyDate, $unit, $summaryType)
    {
        $query = DB::table('pt_sewing_daily_line_targets as pt')
            ->select('pt.target_qty as qty', 'pt.id as pt_id', 'hl.hr_line_name')
            ->leftJoin('hr_line as hl', 'pt.hr_line_id', '=', 'hl.hr_line_id')
            ->where('pt.hr_unit_id', $unit)
            ->where('pt.target_qty', '>', 0)
            ->where('pt.opr_id', Line::OPR_SEWING);

        if ($summaryType == 'monthlyProduction') {
            $dailyDateCarbon = Carbon::parse($dailyDate);
            $endOfWeek = $dailyDateCarbon->copy()->addDays(6);
            $query->whereBetween('pt.production_date', [$dailyDateCarbon->toDateString(), $endOfWeek->toDateString()]);
        } else {
            $query->where('pt.production_date', $dailyDate);
        }

        $ptIds = $query->pluck('pt_id')->toArray();

        $dailyProductions = DB::table('daily_productions as dp')
            ->select('dp.pt_daily_line_target_id as pt_id', 'dp.stl_id', 'o.order_code', 'po.po_no', 'po.po_qty', 'po.po_ex_fty', 'stl.stl_no', 'mmc.clr_name')
            ->leftJoin('mr_order_entry as o', 'dp.order_id', '=', 'o.order_id')
            ->leftJoin('mr_purchase_order as po', 'dp.po_id', '=', 'po.po_id')
            ->leftJoin('mr_style as stl', 'dp.stl_id', '=', 'stl.stl_id')
            ->leftJoin('mr_material_color as mmc', 'dp.clr_id', '=', 'mmc.clr_id')
            ->whereIn('dp.pt_daily_line_target_id', $ptIds)
            ->get()
            ->keyBy('pt_id');

        return $query->get()->map(function ($target) use ($dailyProductions) {
            $dpData = $dailyProductions[$target->pt_id] ?? null;
            return (object)[
                "qty" => $target->qty,
                "hr_line_name" => $target->hr_line_name,
                "stl_no" => $dpData->stl_no ?? null,
                "order_code" => $dpData->order_code ?? null,
                "po_no" => $dpData->po_no ?? null,
                "po_qty" => $dpData->po_qty ?? null,
                "po_ex_fty" => $dpData->po_ex_fty ?? null,
                "clr_name" => $dpData->clr_name ?? null,
            ];
        });
    }

    private function getPlanSummaryDetails($dailyDate, $unit, $summaryType)
    {
        $carbonDate = Carbon::createFromFormat('Y-m-d', $dailyDate);
        $newDate = $carbonDate->addDays(6);
        $query = DB::table('line_loading_plan as llp')
            ->select('llt.plan_target as qty', 'llp.po_no', 'llp.color_name as clr_name', 'hl.hr_line_name', 'llp.order_no as order_code', 'llp.style_no as stl_no', 'po.po_qty', 'po.po_ex_fty')
            ->join('line_loading_target as llt', 'llt.line_loading_id', 'llp.id')
            ->leftJoin('hr_line as hl', 'llp.line_id', '=', 'hl.hr_line_id')
            ->leftJoin('mr_purchase_order as po', 'llp.po_no', '=', 'po.po_no')
            ->where('llp.unit_id', $unit);

        if ($summaryType == 'monthlyProduction') {
            $query = $query->whereBetween('llt.plan_date', [$dailyDate, $newDate->toDateString()]);
        } else {
            $query->where('llt.plan_date', $dailyDate);
        }
        return $query->get();
    }

    public function attnProdDetails(Request $request)
    {
        if(isset($request->dailyDate) && !empty($request->dailyDate))
        {
            $from_date = $request->dailyDate;
            $to_date = $request->dailyDate;
            // $purchase_orders = DB::table('mr_purchase_order as po')
            // ->join('mr_order_entry as o','po.mr_order_entry_order_id','o.order_id')
            // ->where('po.po_ex_fty','>=',date('Y-m-d',strtotime($from_date. ' -7 days')))
            // ->when($request->b_id != 0,function($q) use ($request){
            //     $q->where('o.mr_buyer_b_id', $request->b_id);
            // })
            // ->select('po.po_id','po.po_ex_fty','po.po_no')
            // ->get();
        }else{
            $selectedMonth = $request->month;
            $from_date = date('Y-m-01', strtotime($selectedMonth));
            $to_date = date('Y-m-t', strtotime($selectedMonth));
            // $purchase_orders = DB::table('mr_purchase_order as po')
            // ->join('mr_order_entry as o','po.mr_order_entry_order_id','o.order_id')
            // ->whereBetween('po.po_ex_fty', [$from_date, $to_date])
            // ->where('o.unit_id',$request->unit)
            // ->when($request->b_id != 0,function($q) use ($request){
            //     $q->where('o.mr_buyer_b_id', $request->b_id);
            // })
            // ->select('po.po_id','po.po_no',)
            // ->get();
        }

        // $poIds = $purchase_orders->pluck('po_id')->all();

        if ($request->opr_id == 5) {
            $query = DB::table('mbm_production.pr_challan_child as pc')
            ->join('mbm_production.pr_challan_master as pm','pc.pr_challan_master_id','pm.id')
            ->join('mr_purchase_order as po','pc.po_id','po.po_id')
            ->join('mr_order_entry as o','po.mr_order_entry_order_id','o.order_id')
            ->join('mr_style as s','o.mr_style_stl_id','s.stl_id')
            ->leftJoin('mr_buyer as byr', 'o.mr_buyer_b_id', 'byr.b_id')
            ->leftJoin('mr_material_color as mmc', 'po.clr_id', 'mmc.clr_id')
            ->whereBetween('pm.challan_date', [$from_date, $to_date])
            ->where([['pm.unit_id', $request->unit],['pm.challan_type',0]])
            // ->whereIn('pc.po_id',$poIds)
            ->select('po.po_no', 'po.po_qty', 'po.po_ex_fty', 'pc.shift_qty as qty',
            'mmc.clr_name', 'byr.b_shortname', 'o.order_code', 's.stl_no');

            if ($request->b_id != 0) {
                $query->where('o.mr_buyer_b_id', $request->b_id);
            }
            // $out = $query->sum('inv_qty');
            $out = [
                "sum" => $query->sum('shift_qty'),
                "get" => $query->get()
            ];
        } elseif ($request->opr_id == 0) {
            $query = DB::table('mr_purchase_order as po')
                ->select('o.order_code', 'po.po_no', 'po.po_qty', 'po.po_qty as qty', 'po.po_ex_fty', 'hu.hr_unit_id', 'hu.hr_unit_short_name', 's.stl_no', 'mmc.clr_name')
                ->join('mr_order_entry as o', 'po.mr_order_entry_order_id', 'o.order_id')
                ->leftJoin('mr_style as s', 'o.mr_style_stl_id', 's.stl_id')
                ->join('hr_unit as hu', 'o.unit_id', '=', 'hu.hr_unit_id')
                ->leftJoin('mr_material_color as mmc', 'po.clr_id', '=', 'mmc.clr_id')
                ->whereBetween('po.po_ex_fty', [$from_date, $to_date])
                ->where('hu.hr_unit_id', $request->unit);
                // ->whereIn('po.po_id',$poIds);
            // ->sum('po.po_qty');
            $out = [
                "sum" => $query->sum('po.po_qty'),
                "get" => $query->get()
            ];
        } else {

            $query = DB::table('daily_productions as dp')
                ->select('po.po_no', 'po.po_qty', 'po.po_ex_fty', DB::raw("COALESCE(os.os_order_code,o.order_code) as order_code"),
                DB::raw("(dp.prod_qty - IFNULL(dp.rewash_qty,0)) as qty"), 'hl.hr_line_name',DB::raw("COALESCE(os.style,stl.stl_no) as stl_no"), 'mmc.clr_name',
                DB::raw("(CASE WHEN dp.os_order_id IS NOT NULL THEN 'GSL' ELSE byr.b_shortname END) as b_shortname") )
                ->leftJoin('mr_order_entry as o', 'dp.order_id', 'o.order_id')
                ->leftJoin('mbm_os.os_orders as os', 'dp.os_order_id', 'os.id')
                ->leftJoin('pt_sewing_daily_line_targets as pt', 'pt.id', '=', 'dp.pt_daily_line_target_id')
                ->leftJoin('mr_purchase_order as po', 'dp.po_id', '=', 'po.po_id')
                ->leftJoin('hr_line as hl', 'pt.hr_line_id', '=', 'hl.hr_line_id')
                ->leftJoin('mr_style as stl', 'dp.stl_id', '=', 'stl.stl_id')
                ->leftJoin('mr_buyer as byr', 'o.mr_buyer_b_id', '=', 'byr.b_id')
                ->leftJoin('mr_material_color as mmc', 'dp.clr_id', '=', 'mmc.clr_id')
                ->where('dp.status', 'Out')
                ->where('dp.prod_unit_id', $request->unit)
                ->where('dp.mr_operation_type_id', $request->opr_id)
                ->whereBetween('dp.prod_date', [$from_date, $to_date]);
                // ->whereIn('dp.po_id',$poIds);

            // if ($request->dailyDate) {
            //     $query = $query->where('dp.prod_date', $request->dailyDate);
            // }else{
            //     $query = $query->whereBetween('dp.prod_date', [$from_date, $to_date]);
            // }

            if ($request->b_id != 0) {
                if($request->b_id == 186)
                {
                    $query = $query->where('os.buyer_id', 16)->whereNotNull('dp.os_order_id');
                }else{
                    $query = $query->where('o.mr_buyer_b_id', $request->b_id)->whereNull('dp.os_order_id');
                }

            }

            $query = $query->get();
            $out = [
                "sum" => collect($query)->sum('qty'),
                "get" => $query
            ];
        }
        return response()->json($out);
    }

    public function monthlyTargetData(Request $request)
    {
        $unitPermission = auth()->user()->unit_permissions();
        $defultUnit = $request->unit_id ?? $unitPermission[0];
        $selectedMonth = $request->input('selectedMonth');
        $startOfMonth = Carbon::parse($selectedMonth)->startOfMonth();
        $endOfMonth = Carbon::parse($selectedMonth)->endOfMonth();
        $currentDate = Carbon::parse($startOfMonth);
        $startDate = $currentDate->toDateString();
        $endDate = Carbon::parse($endOfMonth)->toDateString();
        $target = $this->_getDateRangeTargetQty($defultUnit, $startDate, $endDate);
        $plan = $this->_getDateRangePlan($defultUnit, $startDate, $endDate);
        $getAchieved = $this->getDateRangeAchieve($defultUnit, $startDate, $endDate);
        // dd($getAchieved);
        // dd($getAchieved["2024-03-03"]);
        $monthlyData = [];
        $weekCounter = 1;

        while ($currentDate <= $endOfMonth) {
            $endOfWeek = $currentDate->copy()->endOfWeek();

            $weekPlan = 0;
            $weekTarget = 0;
            $weekAchieved = 0;
            $date = $currentDate->toDateString();

            for ($i = 0; $i < 7; $i++) {
                $today = $currentDate->toDateString();

                if (isset($plan[$today])) {
                    $weekPlan += $plan[$today]->plan ?? 0;
                }

                if (isset($target[$today])) {
                    $weekTarget += $target[$today]->target ?? 0;
                }

                if (isset($getAchieved[$today])) {
                    $weekAchieved += $getAchieved[$today];
                }

                $currentDate->addDay();
            }
            $endOfWeek = date('d', strtotime($date . ' +6 days'));
            $monthlyData[] = [
                'floor' => 'Wk ' . $weekCounter  . '(' . date('d', strtotime($date)) . '-' . $endOfWeek . ')',
                'plan' => $weekPlan,
                'target' => $weekTarget,
                'achieved' => $weekAchieved,
                'date' => $date,
            ];

            $weekCounter++;
        }

        // dd($monthlyData);

        $from_date = date('Y-m-01', strtotime($selectedMonth));
        $to_date = date('Y-m-t', strtotime($selectedMonth));

        // $purchase_orders = DB::table('mr_purchase_order as po')
        // ->join('mr_order_entry as o','po.mr_order_entry_order_id','o.order_id')
        // ->whereBetween('po.po_ex_fty', [$from_date, $to_date])
        // ->where('o.unit_id', $defultUnit)
        // ->select('po.po_id','po.po_no')
        // ->get();

        // $poIds = $purchase_orders->pluck('po_id')->all();


        $getPacking = DB::table('mbm_production.pr_challan_child as pc')
            ->join('mbm_production.pr_challan_master as pm','pc.pr_challan_master_id','pm.id')
            ->join('mr_purchase_order as po','pc.po_id','po.po_id')
            ->join('mr_order_entry as o','po.mr_order_entry_order_id','o.order_id')
            ->whereBetween('pm.challan_date', [$from_date, $to_date])
            ->where([['pm.unit_id', $defultUnit],['pm.challan_type',0]])
            // ->whereIn('pc.po_id',$poIds)
            ->selectRaw("o.mr_buyer_b_id,SUM(pc.shift_qty) as ship_qty")
            ->groupBy('o.mr_buyer_b_id')
            ->get()
            ->pluck('ship_qty', 'mr_buyer_b_id');


        $getProduction = DB::table('daily_productions as dp')
            ->select('dp.order_id', 'dp.mr_operation_type_id as opr_id', 'dp.prod_qty', 'o.mr_buyer_b_id as b_id', DB::raw('CONCAT_WS("-", mr_buyer_b_id, mr_operation_type_id) as buyer_opr'))
            ->leftJoin('mr_order_entry as o', 'dp.order_id', 'o.order_id')
            ->whereBetween('dp.prod_date', [$from_date, $to_date])
            ->where('dp.status', 'Out')
            ->where('dp.prod_unit_id', $defultUnit)
            // ->whereIn('dp.po_id',$poIds)
            ->get();
        $buyer = buyer_by_id();

        $getProduction = collect($buyer)->map(function ($b) use ($getProduction, $getPacking) {
            $buyer = (object)[];
            $buyer->b_id = $b->b_id;
            $buyer->b_shortname = $b->b_shortname;
            $buyer->cutting = collect($getProduction)->where('b_id', $b->b_id)->where('opr_id', 1)->sum('prod_qty'); //1=Cutting
            $buyer->sewing = collect($getProduction)->where('b_id', $b->b_id)->where('opr_id', 2)->sum('prod_qty'); //2=Sewing
            $buyer->washing = collect($getProduction)->where('b_id', $b->b_id)->where('opr_id', 9)->sum('prod_qty'); //3=Washing
            $buyer->finishing = collect($getProduction)->where('b_id', $b->b_id)->where('opr_id', 3)->sum('prod_qty'); //4=Finishing
            $buyer->shipment = isset($getPacking[$b->b_id]) ? $getPacking[$b->b_id] : 0;
            if (
                $buyer->cutting > 0 ||
                $buyer->sewing > 0 ||
                $buyer->washing > 0 ||
                $buyer->finishing > 0 ||
                $buyer->shipment > 0
            ) {
                return $buyer;
            }
            return null;
        })->filter()->values();

        return response()->json(["monthlyData" => $monthlyData, "monthlyProd" => $getProduction, "from_date" => $from_date, "to_date" => $to_date]);
    }

    // Function to generate data for a specific unit
    private function generateUnitData($unitId, $query)
    {
        return collect($query)->where('unit_id', $unitId)->groupBy('buyer')->map(function ($orders) {
            $buyer_data = collect($orders)->first();
            $buyer = (object)[];
            $buyer->buyer = $buyer_data->buyer;
            $buyer->unit = $buyer_data->unit_id;
            $buyer->total_cutting = collect($orders)->sum('po_cutting');
            $buyer->total_sewing = collect($orders)->sum('po_sewing');
            $buyer->total_wash = collect($orders)->sum('po_wash');
            $buyer->total_finishing = collect($orders)->sum('po_finishing');
            $buyer->total_packing = collect($orders)->sum('po_packing');
            $buyer->total_ship_qty = collect($orders)->sum('po_ship_qty');
            return $buyer;
        })->values();
    }

    public function weeklyTargetDataApp(Request $request)
    {
        $weeklyData = [];
        if($request->weeklyDate){
            $weeklyDate = Carbon::parse($request->input('weeklyDate'))->startOfWeek(Carbon::SATURDAY);
            $startOfWeek = $weeklyDate->toDateString();
            // $endOfWeek = $weeklyDate->endOfWeek(Carbon::THURSDAY)->toDateString();
            $currentWeekDate = Carbon::parse($startOfWeek);
            $curStartDate = $currentWeekDate->toDateString();
            // $curEndDate = Carbon::parse($endOfWeek)->toDateString();
            $curEndDate = $weeklyDate->copy()->endOfWeek(Carbon::FRIDAY)->addDays(1)->toDateString();
            $weeklyData = $this->getWeeklyData($request->unit_id, $curStartDate, $curEndDate);
        }else{
            $unitPermission = auth()->user()->unit_permissions();
            $unit = $request->unit_id ?? $unitPermission[0];
            $tomorrow = Carbon::tomorrow();
            $tomorrowString = $tomorrow->toDateString();
            $sevenDaysBefore = $tomorrow->copy()->subDays(7)->toDateString();
            $weeklyData = $this->getWeeklyData($unit, $sevenDaysBefore, $tomorrowString);
        }
        return response()->json(["weeklyData" => $weeklyData]);
    }

    public function weeklyTargetData(Request $request)
    {
        $weeklyDate = Carbon::parse($request->input('weeklyDate'))->startOfWeek(Carbon::SATURDAY);
        $startOfWeek = $weeklyDate->toDateString();
        // $endOfWeek = $weeklyDate->endOfWeek(Carbon::THURSDAY)->toDateString();
        $weeklyData = [];
        $currentWeekDate = Carbon::parse($startOfWeek);
        $curStartDate = $currentWeekDate->toDateString();
        // $curEndDate = Carbon::parse($endOfWeek)->toDateString();
        $curEndDate = $weeklyDate->copy()->endOfWeek(Carbon::FRIDAY)->addDays(1)->toDateString();
        $weeklyData = $this->getWeeklyData($request->unit_id, $curStartDate, $curEndDate);
        return response()->json(["weeklyData" => $weeklyData]);
    }

    public function search()
    {
        if(date('l') == 'Saturday'){
            $data['report_date'] = date('Y-m-d', strtotime('-2 day'));
        }else{
            $data['report_date'] = date('Y-m-d', strtotime('-1 day'));
        }
        $data['current_date'] = date('Y-m-d');
        $data['unitList'] = collect(unit_by_id())->whereIn('hr_unit_id', [1,2,3])->pluck('hr_unit_short_name', 'hr_unit_id');

        return view('production.reports.index', compact('data'));
    }

    public function report(Request $request)
    {
        $input = $request->all();
        // dd($input);
        // get 3 unit data mbm, ceil, aql
        $value = array();
        $data['type'] = 'success';
        try {
            $date = date('Y-m-d', strtotime($request->date));
            $startDate = date('Y-m-01', strtotime($request->date));
            $endDate = $date;
            $getWeeks = $this->getWeekByDateRange([], $startDate, $endDate);

            // $getEmployee = DB::table("hr_as_basic_info")
            //     ->select('as_id', 'as_doj', 'as_status_date', 'as_status', 'as_emp_type_id', 'as_subsection_id', 'as_department_id', DB::raw("CASE WHEN as_unit_id IN (1,4,5) then 1 ELSE as_unit_id END AS as_unit_id"))
            //     //->whereIn('as_unit_id', [1,2,3,4,5])
            //     ->whereNotIn('as_status', [0])
            //     ->get()
            //     ->keyBy('as_id');

            $getEmployee = DB::table('hr_as_basic_info')
                ->select('as_id', 'as_doj', 'as_status_date', 'as_status', 'as_emp_type_id', 'as_subsection_id', 'as_department_id', DB::raw("CASE WHEN as_unit_id IN (1,4,5) then 1 ELSE as_unit_id END AS as_unit_id"))
                ->where('as_doj', '<=', $date)
                ->where(function ($q) use ($date) {
                    $q->where(function ($qa) {
                        $qa->where('as_status', 1);
                    });
                    $q->orWhere(function ($qa) use ($date) {
                        $qa->whereIn('as_status', [2, 3, 4, 5, 6, 7, 8]);
                        $qa->where('as_status_date', '>', $date);
                    });
                })
                ->get()
                ->keyBy('as_id');

            $requirement = collect($getEmployee)->whereBetween('as_doj', [$startDate, $endDate])->groupBy('as_unit_id', true);

            $lefty = collect($getEmployee)->whereBetween('as_status_date', [$startDate, $endDate])->whereIn('as_status', [2, 5])->groupBy('as_unit_id', true);

            $params = [];
            $params['unit'] = [1, 2, 3];
            $params['excludes']['as_department_id'] = [67];
            $params['excludes']['as_location'] = [12, 13];
            $getEmp = $this->employeeRepository->getEmployeeBy($params, $date, ['as_id', 'as_ot', 'associate_id', 'as_doj', 'as_status_date', 'as_status', 'as_emp_type_id', 'as_section_id', 'as_subsection_id', 'as_department_id', 'as_designation_id', DB::raw("CASE WHEN as_unit_id IN (1,4,5) then 1 ELSE as_unit_id END AS as_unit_id")]);
            $getEmp = collect($getEmp)->keyBy('as_id');
            $getUnitGroupEmp = collect($getEmp)->groupby('as_unit_id', true);

            $associates = collect($getEmp)->pluck('associate_id', 'as_id')->toArray();
            $holidayOT = $this->getDashHolidays($date, $getEmp, $associates);
            // get leave by associate_id
            $leave = $this->attendanceRepository->getLeave($date)->toArray();

            $mbmData = $this->getAttendanceData('hr_attendance_mbm', $startDate, $date, $holidayOT, $leave, $getUnitGroupEmp[1]);
            // dd($mbmData);
            $ceilData = $this->getAttendanceData('hr_attendance_ceil', $startDate, $date, $holidayOT, $leave, $getUnitGroupEmp[2]);
            $aqlData = $this->getAttendanceData('hr_attendance_aql', $startDate, $date, $holidayOT, $leave, $getUnitGroupEmp[3]);
            // absent

            $absentUnit = [];
            $employeeOnroll = collect($getEmp)->groupBy('as_unit_id', true)->map(function ($q) {
                return $q->count();
            });

            $value['MBM'] = $this->getProData($mbmData, $absentUnit[1] ?? 0, $employeeOnroll[1] ?? 0);
            $value['CEIL'] = $this->getProData($ceilData, $absentUnit[2] ?? 0, $employeeOnroll[2] ?? 0);
            $value['AQL'] = $this->getProData($aqlData, $absentUnit[3] ?? 0, $employeeOnroll[3] ?? 0);

            $productData = DB::table('daily_productions as d')
                ->select('d.pt_daily_line_target_id','d.e_order_code', 'd.order_id', 'd.status', 'd.prod_qty', 'd.po_id', 'd.e_po_no', 'd.clr_id', 'd.mr_operation_type_id', 'd.prod_date', 'd.prod_unit_id as d_prod_unit', 'd.stl_id','d.e_stl_no as stl_no', 'd.e_order_code as order_code', 'd.e_po_no as po_no','d.po_id','d.prod_unit_id as hr_unit_id',
                    'a.hr_line_id','a.total_man_hrs', 'a.plan_target',
                    'pob.cm as po_cm',DB::raw('(d.prod_qty * pob.cm) as actual_cm'),
                    's.stl_smv', 's.production_smv',
                    DB::raw('(d.prod_qty * s.production_smv)/60 as actual_sah'),
                    DB::raw('(((d.prod_qty * s.production_smv)/60) / a.total_man_hrs)*100 as actural_eff'),

                )
                ->join('pt_sewing_daily_line_targets as a', 'd.pt_daily_line_target_id', 'a.id')
                ->leftJoin('mr_po_bom_other_costing as pob', 'pob.po_id', 'd.po_id')
                ->leftJoin('mr_style as s', 's.stl_id', 'd.stl_id')
                ->where('d.mr_operation_type_id', Line::OPR_SEWING)
                ->where('d.status', 'Out')
                ->where('d.prod_qty', '>', '0')
                // ->where('prod_unit_id', 1)->where('prod_date', '2024-05-21')
                ->whereBetween('d.prod_date', [$startDate, $request->date])
                ->get();

            $prodGrpByUnit = $productData->groupBy('d_prod_unit', true);
            $lineIds = array_values(array_unique(array_column($productData->toArray(), 'hr_line_id')));

            $unit = collect(unit_by_id())->whereIn('hr_unit_id', [1,2,3])->pluck('hr_unit_id', 'hr_unit_short_name');

            $prodSummary = collect($prodGrpByUnit)->map(function ($uProd) {
                $p = (object)[];
                $p->total = collect($uProd)->sum('prod_qty')??0;
                $p->per_day = collect($uProd)->groupBy('prod_date', true)
                ->map(function ($r, $kDate) {
                    $per = (object)[];
                    $per->prod_date = $kDate;
                    $per->prod_qty = collect($r)->sum('prod_qty') ?? 0;
                    $per->actual_cm = collect($r)->sum('actual_cm') ?? 0;
                    $lineData = collect($r)->groupBy('hr_line_id', true)
                        ->map(function($rl){
                            $lx = (object)[];
                            $lx->line_sah = collect($rl)->sum('actual_sah') ?? 0;
                            $lx->line_efficiency = collect($rl)->where('actural_eff', '>', 0)->sum('actural_eff')??0;
                            return $lx;
                        });
                    $per->efficiency = $lineData->where('line_efficiency', '>', 0)->avg('line_efficiency');
                    $per->sah = $lineData->sum('line_sah');
                    return $per;
                });
                $p->cm_total = collect($p->per_day)->sum('actual_cm')??0;
                $p->sah_total = collect($p->per_day)->sum('sah')??0;
                $p->eff_total = collect($p->per_day)->avg('efficiency')??0;
                $p->line_wise = collect($uProd)->groupBy('hr_line_id', true)
                ->map(function ($r) {
                    $l = (object)[];
                    $l->line_efficiency = collect($r)->avg('actural_eff')??0;
                    $l->line_target = collect($r)->sum('prod_qty') ?? 0;
                    $l->line_sah = collect($r)->sum('actual_sah') ?? 0;
                    return $l;
                })->all();
                return $p;
            })->all();
            $monthYear = Carbon::parse($request->date)->format('Y-m');
            // dd($prodSummary);
            $lineLoadingPlan = DB::table('line_loading_plan as llp')
                ->select('llt.plan_date', 'llt.plan_target', 'llp.unit_id', 'llp.line_id', 'llp.po_no', 'llp.plan_eff', 'llp.cm',DB::raw('(llt.plan_target * llp.cm) as total_cm'),DB::raw('(llt.plan_target * s.stl_smv)/60 as plan_sah'))
                ->leftJoin('line_loading_target as llt', 'llt.line_loading_id', 'llp.id')
                // ->leftJoin('mr_order_entry as o', 'llp.order_no', 'o.order_code')
                // ->leftJoin('mr_style as s', 'o.mr_style_stl_id', 's.stl_id')
                ->leftJoin('mr_style as s', 'llp.style_no', 's.stl_no')
                ->whereBetween('llt.plan_date', [$startDate, $request->date])
                ->whereIn('llp.unit_id', [1, 2, 3])
                ->where('plan_month_year', $monthYear)
                ->whereIn('line_id', $lineIds)
                ->get();

            // dd($ordWiseCm);
            $prodPlanSummary = collect($lineLoadingPlan)->groupBy('unit_id', true)
                ->map(function ($uPlan) {
                $p = (object)[];
                $p->total = collect($uPlan)->sum('plan_target')??0;
                $p->per_day = collect($uPlan)->groupBy('plan_date', true)
                ->map(function ($r, $kDate) {
                    $per = (object)[];
                    $per->plan_date = $kDate;
                    $per->plan_qty = collect($r)->sum('plan_target') ?? 0;
                    $per->plan_cm = collect($r)->sum('total_cm') ?? 0;
                    $lineData = collect($r)->groupBy('line_id', true);
                    // $lineEff = 0;
                    $lineSah = 0;
                    foreach ($lineData as $key => $re) {
                        // $lineEff += collect($re)->avg('plan_eff')??0;
                        $lineSah += collect($re)->sum('plan_sah') ?? 0;
                    }
                    $per->efficiency = collect($r)->avg('plan_eff') ?? 0;
                    $per->sah = $lineSah;
                    return $per;
                });
                $p->cm_total = collect($uPlan)->sum('total_cm')??0;
                $p->sah_total = collect($p->per_day)->sum('sah')??0;
                $p->eff_total = collect($p->per_day)->where('efficiency', '>', 0)->avg('efficiency')??0;
                $p->line_wise = collect($uPlan)->groupBy('line_id', true)
                ->map(function ($r) {
                    $l = (object)[];
                    $l->line_efficiency = collect($r)->avg('plan_eff')??0;
                    $l->line_target = collect($r)->sum('plan_target') ?? 0;
                    $l->line_sah = collect($r)->sum('plan_sah') ?? 0;
                    return $l;
                })->all();
                return $p;
            })->all();
            // dd($prodPlanSummary);
            $shipmentPlan = DB::table('mr_purchase_order as po')
                ->select('po.po_qty', 'po.po_ex_fty', 'o.unit_id', 'po.selling_fob')
                ->join('mr_order_entry as o', 'o.order_id', 'po.mr_order_entry_order_id')
                ->whereIn('o.unit_id', [1, 2, 3])
                ->whereBetween("po_ex_fty", [$startDate, $request->date])
                ->get();
            $shipmentPlanData = collect($shipmentPlan)->groupBy('unit_id', true)
                ->map(function($uPlan){
                    $p = (object)[];
                    $p->total = collect($uPlan)->sum('po_qty')??0;
                    $p->total_fob = collect($uPlan)->sum('selling_fob')??0;
                    $p->per_day = collect($uPlan)->groupBy('po_ex_fty', true)
                    ->map(function ($r, $kDate) {
                        $per = (object)[];
                        $per->plan_date = $kDate;
                        $per->plan_qty = collect($r)->sum('po_qty') ?? 0;
                        $per->plan_fob = collect($r)->sum('selling_fob') ?? 0;
                        return $per;
                    });
                    return $p;
                });

            $shipmentAchieve = DB::table("mbm_production.pr_challan_master as c")
                ->select('d.shift_qty', 'c.challan_date', 'c.unit_id', 'p.selling_fob')
                ->join('mbm_production.pr_challan_child as d', 'c.id', 'd.pr_challan_master_id')
                ->leftJoin('mr_purchase_order as p', 'd.po_id', 'p.po_id')
                // ->leftJoin('mr_po_bom_other_costing as pob', 'pob.po_id', 'd.po_id')
                ->whereIn('c.unit_id', [1, 2, 3])
                ->whereBetween("c.challan_date", [$startDate, $request->date])->get();
            $shipmentAchieveData = collect($shipmentAchieve)->groupBy('unit_id', true)
                ->map(function($uPlan){
                    $p = (object)[];
                    $p->total = collect($uPlan)->sum('shift_qty')??0;
                    $p->total_fob = collect($uPlan)->sum('selling_fob')??0;
                    $p->per_day = collect($uPlan)->groupBy('challan_date', true)
                    ->map(function ($r, $kDate) {
                        $per = (object)[];
                        $per->achieve_date = $kDate;
                        $per->achieve_qty = collect($r)->sum('shift_qty') ?? 0;
                        $per->achieve_fob = collect($r)->sum('selling_fob') ?? 0;
                        return $per;
                    });
                    return $p;
                });

            // $productionInfo = collect($unit)->map(function ($u, $k) use ($date, $requirement, $lefty, $value, $getWeeks, $prodGrpByUnit, $prodSummary, $prodPlanSummary, $shipmentPlanData, $shipmentAchieveData) {
            $productionInfo = collect($unit)->map(function ($u, $k) use ($date, $requirement, $lefty, $value, $getWeeks, $prodGrpByUnit, $prodSummary, $prodPlanSummary, $shipmentPlanData, $shipmentAchieveData) {
                $p = (object)[];
                $prod = [
                    'prod_plan' => 0,
                    'prod_achieve' => 0,
                    'cumulative_prod_plan' => 0,
                    'cumulative_prod_achieve' => 0,
                    'prod_divi' => 0,
                    'prod_divi_per' => 0,
                    'cumulative_prod_divi' => 0,
                    'cumulative_prod_divi_per' => 0,
                    'prod_week' => [],
                    'sah_plan' => 0,
                    'sah_achieve' => 0,
                    'cumulative_sah_plan' => 0,
                    'cumulative_sah_achieve' => 0,
                    'sah_divi' => 0,
                    'sah_divi_per' => 0,
                    'cumulative_sah_divi' => 0,
                    'cumulative_sah_divi_per' => 0,
                    'sah_week' => [],
                    'eff_plan' => 0,
                    'eff_achieve' => 0,
                    'cumulative_eff_plan' => 0,
                    'cumulative_eff_achieve' => 0,
                    'eff_divi' => 0,
                    'eff_divi_per' => 0,
                    'cumulative_eff_divi' => 0,
                    'cumulative_eff_divi_per' => 0,
                    'eff_week' => [],
                    'cm_plan' => 0,
                    'cm_achieve' => 0,
                    'cumulative_cm_plan' => 0,
                    'cumulative_cm_achieve' => 0,
                    'cm_divi' => 0,
                    'cm_divi_per' => 0,
                    'cumulative_cm_divi' => 0,
                    'cumulative_cm_divi_per' => 0,
                    'ship_plan' => 0,
                    'ship_plan_value' => 0,
                    'ship_achieve_value' => 0,
                    'ship_achieve' => 0,
                    'cumulative_ship_plan' => 0,
                    'cumulative_ship_achieve' => 0,
                    'ship_divi' => 0,
                    'ship_divi_per' => 0,
                    'cumulative_ship_divi' => 0,
                    'cumulative_ship_divi_per' => 0,
                    'ship_week' => [],
                ];

                // Check and set today's production achieve and plan
                if (isset($prodSummary[$u])) {
                    $prod['prod_achieve'] = $prodSummary[$u]->per_day[$date]->prod_qty ?? 0;
                    $prod['sah_achieve'] = $prodSummary[$u]->per_day[$date]->sah ?? 0;
                    $prod['eff_achieve'] = $prodSummary[$u]->per_day[$date]->efficiency ?? 0;
                    $prod['cm_achieve'] = $prodSummary[$u]->per_day[$date]->actual_cm ?? 0;
                    $prod['ship_achieve'] = $shipmentAchieveData[$u]->per_day[$date]->achieve_qty ?? 0;
                    $prod['ship_achieve_value'] = $shipmentAchieveData[$u]->per_day[$date]->achieve_fob ?? 0;
                    if (isset($prodPlanSummary[$u])) {
                        $prod['prod_plan'] = $prodPlanSummary[$u]->per_day[$date]->plan_qty ?? 0;
                        $prod['sah_plan'] = $prodPlanSummary[$u]->per_day[$date]->sah ?? 0;
                        $prod['eff_plan'] = $prodPlanSummary[$u]->per_day[$date]->efficiency ?? 0;
                        $prod['cm_plan'] = $prodPlanSummary[$u]->per_day[$date]->plan_cm ?? 0;
                    }

                    if (isset($shipmentPlanData[$u])) {
                        $prod['ship_plan'] = $shipmentPlanData[$u]->per_day[$date]->plan_qty ?? 0;
                        $prod['ship_plan_value'] = $shipmentPlanData[$u]->per_day[$date]->plan_fob ?? 0;
                    }

                    // Calculate today's production deviation and percentage
                    if ($prod['prod_achieve'] > 0 && $prod['prod_plan'] > 0) {
                        $prod['prod_divi'] = $prod['prod_plan'] - $prod['prod_achieve'];
                        $prod['prod_divi_per'] = number_format(($prod['prod_divi'] / $prod['prod_plan']) * 100, 2, '.', '');
                    }

                    // Calculate today's sah deviation and percentage
                    if ($prod['sah_achieve'] > 0 && $prod['sah_plan'] > 0) {
                        $prod['sah_divi'] = $prod['sah_plan'] - $prod['sah_achieve'];
                        $prod['sah_divi_per'] = number_format(($prod['sah_divi'] / $prod['sah_plan']) * 100, 2, '.', '');
                    }

                    // Calculate today's eff deviation and percentage
                    if ($prod['eff_achieve'] > 0 && $prod['eff_plan'] > 0) {
                        $prod['eff_divi'] = $prod['eff_plan'] - $prod['eff_achieve'];
                        $prod['eff_divi_per'] = number_format(($prod['eff_divi'] / $prod['eff_plan']) * 100, 2, '.', '');
                    }

                    // Calculate today's cm deviation and percentage
                    if ($prod['cm_achieve'] > 0 && $prod['cm_plan'] > 0) {
                        $prod['cm_divi'] = $prod['cm_plan'] - $prod['cm_achieve'];
                        $prod['cm_divi_per'] = number_format(($prod['cm_divi'] / $prod['cm_plan']) * 100, 2, '.', '');
                    }

                    // Calculate today's ship deviation and percentage
                    if ($prod['ship_achieve'] > 0 && $prod['ship_plan'] > 0) {
                        $prod['ship_divi'] = $prod['ship_plan'] - $prod['ship_achieve'];
                        $prod['ship_divi_per'] = number_format(($prod['ship_divi'] / $prod['ship_plan']) * 100, 2, '.', '');
                    }

                    // Set cumulative production achieve
                    $prod['cumulative_prod_achieve'] = $prodSummary[$u]->total ?? 0;
                    $prod['cumulative_sah_achieve'] = $prodSummary[$u]->sah_total ?? 0;
                    $prod['cumulative_eff_achieve'] = $prodSummary[$u]->eff_total ?? 0;
                    $prod['cumulative_cm_achieve'] = $prodSummary[$u]->cm_total ?? 0;
                    $prod['cumulative_ship_achieve'] = $shipmentAchieveData[$u]->total ?? 0;
                    $prod['cumulative_ship_achieve_value'] = $shipmentAchieveData[$u]->total_fob ?? 0;
                }

                // Set cumulative production plan
                if (isset($prodPlanSummary[$u])) {
                    $prod['cumulative_prod_plan'] = $prodPlanSummary[$u]->total ?? 0;
                    $prod['cumulative_sah_plan'] = $prodPlanSummary[$u]->sah_total ?? 0;
                    $prod['cumulative_eff_plan'] = $prodPlanSummary[$u]->eff_total ?? 0;
                    $prod['cumulative_cm_plan'] = $prodPlanSummary[$u]->cm_total ?? 0;

                    // Calculate cumulative production deviation and percentage
                    if ($prod['cumulative_prod_achieve'] > 0 && $prod['cumulative_prod_plan'] > 0) {
                        $prod['cumulative_prod_divi'] = $prod['cumulative_prod_plan'] - $prod['cumulative_prod_achieve'];
                        $prod['cumulative_prod_divi_per'] = number_format(($prod['cumulative_prod_divi'] / $prod['cumulative_prod_plan']) * 100, 2, '.', '');
                    }
                    // Calculate cumulative sah deviation and percentage
                    if ($prod['cumulative_sah_achieve'] > 0 && $prod['cumulative_sah_plan'] > 0) {
                        $prod['cumulative_sah_divi'] = $prod['cumulative_sah_plan'] - $prod['cumulative_sah_achieve'];
                        $prod['cumulative_sah_divi_per'] = number_format(($prod['cumulative_sah_divi'] / $prod['cumulative_sah_plan']) * 100, 2, '.', '');
                    }
                    // Calculate cumulative eff deviation and percentage
                    if ($prod['cumulative_eff_achieve'] > 0 && $prod['cumulative_eff_plan'] > 0) {
                        $prod['cumulative_eff_divi'] = $prod['cumulative_eff_plan'] - $prod['cumulative_eff_achieve'];
                        $prod['cumulative_eff_divi_per'] = number_format(($prod['cumulative_eff_divi'] / $prod['cumulative_eff_plan']) * 100, 2, '.', '');
                    }
                    // Calculate cumulative cm deviation and percentage
                    if ($prod['cumulative_cm_achieve'] > 0 && $prod['cumulative_cm_plan'] > 0) {
                        $prod['cumulative_cm_divi'] = $prod['cumulative_cm_plan'] - $prod['cumulative_cm_achieve'];
                        $prod['cumulative_cm_divi_per'] = number_format(($prod['cumulative_cm_divi'] / $prod['cumulative_cm_plan']) * 100, 2, '.', '');
                    }
                }
                if(isset($shipmentPlanData[$u])){
                    $prod['cumulative_ship_plan'] = $shipmentPlanData[$u]->total ?? 0;
                    $prod['cumulative_ship_plan_value'] = $shipmentPlanData[$u]->total_fob ?? 0;

                    // Calculate cumulative ship deviation and percentage
                    if ($prod['cumulative_ship_achieve'] > 0 && $prod['cumulative_ship_plan'] > 0) {
                        $prod['cumulative_ship_divi'] = $prod['cumulative_ship_plan'] - $prod['cumulative_ship_achieve'];
                        $prod['cumulative_ship_divi_per'] = number_format(($prod['cumulative_ship_divi'] / $prod['cumulative_ship_plan']) * 100, 2, '.', '');
                    }
                }
                // dd($prod);
                // Calculate weekly production plan, achieve, and deviation
                foreach ($getWeeks as $wkey => $wvalue) {
                    // production
                    $prodWeekPlan = isset($prodPlanSummary[$u])
                        ? $prodPlanSummary[$u]->per_day->filter(function($day) use ($wvalue) {
                            return $day->plan_date >= $wvalue['start_date'] && $day->plan_date <= $wvalue['end_date'];
                        })->sum('plan_qty')
                        : 0;

                    $prodWeekAchieve = isset($prodSummary[$u])
                        ? $prodSummary[$u]->per_day->filter(function($day) use ($wvalue) {
                            return $day->prod_date >= $wvalue['start_date'] && $day->prod_date <= $wvalue['end_date'];
                        })->sum('prod_qty')
                        : 0;

                    $prodWeekDivi = $prodWeekAchieve - $prodWeekPlan;
                    $prodWeekDiviPer = $prodWeekPlan > 0 ? number_format(($prodWeekDivi / $prodWeekPlan) * 100, 2, '.', '') : 100.00;

                    $prod['prod_week'][$wkey] = [
                        'plan' => $prodWeekPlan,
                        'achieve' => $prodWeekAchieve,
                        'divi' => $prodWeekDivi,
                        'divi_per' => $prodWeekDiviPer,
                    ];

                    // sah
                    $sahWeekPlan = isset($prodPlanSummary[$u])
                        ? $prodPlanSummary[$u]->per_day->filter(function($day) use ($wvalue) {
                            return $day->plan_date >= $wvalue['start_date'] && $day->plan_date <= $wvalue['end_date'];
                        })->sum('sah')
                        : 0;

                    $sahWeekAchieve = isset($prodSummary[$u])
                        ? $prodSummary[$u]->per_day->filter(function($day) use ($wvalue) {
                            return $day->prod_date >= $wvalue['start_date'] && $day->prod_date <= $wvalue['end_date'];
                        })->sum('sah')
                        : 0;

                    $sahWeekDivi = $sahWeekAchieve - $sahWeekPlan;
                    $sahWeekDiviPer = $sahWeekPlan > 0 ? number_format(($sahWeekDivi / $sahWeekPlan) * 100, 2, '.', '') : 100.00;

                    $prod['sah_week'][$wkey] = [
                        'plan' => $sahWeekPlan,
                        'achieve' => $sahWeekAchieve,
                        'divi' => $sahWeekDivi,
                        'divi_per' => $sahWeekDiviPer,
                    ];
                    // eff
                    $effWeekPlan = isset($prodPlanSummary[$u])
                        ? $prodPlanSummary[$u]->per_day->filter(function($day) use ($wvalue) {
                            return $day->plan_date >= $wvalue['start_date'] && $day->plan_date <= $wvalue['end_date'];
                        })->sum('eff')
                        : 0;

                    $effWeekAchieve = isset($prodSummary[$u])
                        ? $prodSummary[$u]->per_day->filter(function($day) use ($wvalue) {
                            return $day->prod_date >= $wvalue['start_date'] && $day->prod_date <= $wvalue['end_date'];
                        })->sum('eff')
                        : 0;

                    $effWeekDivi = $effWeekAchieve - $effWeekPlan;
                    $effWeekDiviPer = $effWeekPlan > 0 ? number_format(($effWeekDivi / $effWeekPlan) * 100, 2, '.', '') : 100.00;

                    $prod['eff_week'][$wkey] = [
                        'plan' => $effWeekPlan,
                        'achieve' => $effWeekAchieve,
                        'divi' => $effWeekDivi,
                        'divi_per' => $effWeekDiviPer,
                    ];

                    // ship
                    $shipWeekPlan = isset($shipmentPlanData[$u])
                        ? $shipmentPlanData[$u]->per_day->filter(function($day) use ($wvalue) {
                            return $day->plan_date >= $wvalue['start_date'] && $day->plan_date <= $wvalue['end_date'];
                        })->sum('plan_qty')
                        : 0;

                    $shipWeekAchieve = isset($shipmentAchieveData[$u])
                        ? $shipmentAchieveData[$u]->per_day->filter(function($day) use ($wvalue) {
                            return $day->achieve_date >= $wvalue['start_date'] && $day->achieve_date <= $wvalue['end_date'];
                        })->sum('achieve_qty')
                        : 0;

                    $shipWeekDivi = $shipWeekAchieve - $shipWeekPlan;
                    $shipWeekDiviPer = $shipWeekPlan > 0 ? number_format(($shipWeekDivi / $shipWeekPlan) * 100, 2, '.', '') : 100.00;

                    $prod['ship_week'][$wkey] = [
                        'plan' => $shipWeekPlan,
                        'achieve' => $shipWeekAchieve,
                        'divi' => $shipWeekDivi,
                        'divi_per' => $shipWeekDiviPer,
                    ];

                }

                $prod['hour_achive'] = $value[$k]['ot_hour'] ?? 0;
                $prod['hour_divi'] = 0;
                $prod['hour_plan'] = 0;
                $prod['hour_divi_per'] = 0;
                if ($prod['hour_divi'] != 0 && $prod['hour_plan'] != 0) {
                    $prod['hour_divi_per'] = number_format((float)($prod['hour_divi'] / $prod['hour_plan']) * 100 ?? 0, 2, '.', '');
                } elseif ($prod['hour_plan'] != 0) {
                    $prod['hour_divi_per'] = -100.00;
                }
                // dd($prod);
                // $p->daily = $prod;
                $p = (object)$prod;
                // requirement

                if (isset($requirement[$u])) {
                    $p->requirement = collect($requirement[$u])->where('as_doj', $date)->count() ?? 0;
                    $p->cumulative_requirement = collect($requirement[$u])->count() ?? 0;
                } else {
                    $p->requirement = 0;
                    $p->cumulative_requirement = 0;
                }

                // lefty
                if (isset($lefty[$u])) {
                    $p->lefty = collect($lefty[$u])->where('as_status_date', $date)->count() ?? 0;
                    $p->cumulative_lefty = collect($lefty[$u])->count() ?? 0;
                } else {
                    $p->lefty = 0;
                    $p->cumulative_lefty = 0;
                }

                // hourly section
                $hourPlan = 0;
                $p->cumulative_hour_plan = (float)$hourPlan ?? 0;
                $p->cumulative_hour_achive = $value[$k]['cumulaOtHour'] ?? 0;
                $p->cumulative_hour_divi = number_format((float)$p->cumulative_hour_plan - (float)$p->cumulative_hour_achive, 2, '.', '');
                $p->cumulative_hour_divi_per = 0;
                if ($p->cumulative_hour_divi != 0 && $p->cumulative_hour_plan != 0) {
                    $p->cumulative_hour_divi_per = number_format((float)($p->cumulative_hour_divi / $p->cumulative_hour_plan) * 100 ?? 0, 2, '.', '');
                } elseif ($p->cumulative_hour_plan == 0) {
                    $p->cumulative_hour_divi_per = -100.00;
                }
                return $p;
            });
            $value['production'] = $productionInfo;
            $value['ship'] = $productionInfo;
            $value['weeks'] = $getWeeks;
            $data['value'] = $value;
            return response()->json($data);
        } catch (\Exception $e) {
            $data['type'] = 'error';
            $data['message'] = $e->getMessage();

            return response()->json($data);
        }
    }

    public function prodReport(Request $request)
    {
        $input = $request->all();
        // dd($input);
        // get 3 unit data mbm, ceil, aql
        $value = array();
        $data['type'] = 'success';
        try {
            $date = date('Y-m-d', strtotime($request->date));
            $startDate = date('Y-m-01', strtotime($request->date));
            $endDate = $date;
            $getWeeks = $this->getWeekByDateRange([], $startDate, $endDate);

            $params = [];
            $params['unit'] = collect(unit_by_id())->whereIn('hr_unit_id', [1, 2, 3])->pluck('hr_unit_id')->toArray();

            $params['excludes']['as_department_id'] = [67];
            $params['excludes']['as_location'] = [12, 13];
            $getEmp = $this->employeeRepository->getEmployeeBy($params, $date, ['as_id', 'as_ot', 'associate_id', 'as_doj', 'as_status_date', 'as_status', 'as_emp_type_id', 'as_section_id', 'as_subsection_id', 'as_department_id', 'as_designation_id', DB::raw("CASE WHEN as_unit_id IN (1,4,5) then 1 ELSE as_unit_id END AS as_unit_id")]);
            $getEmp = collect($getEmp)->keyBy('as_id');
            $getUnitGroupEmp = collect($getEmp)->groupby('as_unit_id', true);

            $associates = collect($getEmp)->pluck('associate_id', 'as_id')->toArray();
            $holidayOT = $this->getDashHolidays($date, $getEmp, $associates);
            // get leave by associate_id
            $leave = $this->attendanceRepository->getLeave($date)->toArray();
            $mbmData = [];
            $ceilData = [];
            $aqlData = [];
            if(in_array(1, $params['unit'])){
                $mbmData = $this->getAttendanceData('hr_attendance_mbm', $startDate, $date, $holidayOT, $leave, $getUnitGroupEmp[1]);
            }
            if(in_array(2, $params['unit'])){
                $ceilData = $this->getAttendanceData('hr_attendance_ceil', $startDate, $date, $holidayOT, $leave, $getUnitGroupEmp[2]);
            }

            if(in_array(3, $params['unit'])){
                $aqlData = $this->getAttendanceData('hr_attendance_aql', $startDate, $date, $holidayOT, $leave, $getUnitGroupEmp[3]);
            }

            // absent

            $absentUnit = [];
            $employeeOnroll = collect($getEmp)->groupBy('as_unit_id', true)->map(function ($q) {
                return $q->count();
            });

            if(in_array(1, $params['unit'])){
                $value['MBM'] = $this->getProData($mbmData, $absentUnit[1] ?? 0, $employeeOnroll[1] ?? 0);
            }
            if(in_array(2, $params['unit'])){
                $value['CEIL'] = $this->getProData($ceilData, $absentUnit[2] ?? 0, $employeeOnroll[2] ?? 0);
            }
            if(in_array(3, $params['unit'])){
                $value['AQL'] = $this->getProData($aqlData, $absentUnit[3] ?? 0, $employeeOnroll[3] ?? 0);
            }

            $productData = DB::table('daily_productions as d')
                ->select('d.pt_daily_line_target_id','d.e_order_code', 'd.order_id', 'd.status', 'd.prod_qty', 'd.po_id', 'd.e_po_no', 'd.clr_id', 'd.mr_operation_type_id', 'd.prod_date', 'd.prod_unit_id as d_prod_unit', 'd.stl_id','d.e_stl_no as stl_no', 'd.e_order_code as order_code', 'd.e_po_no as po_no','d.po_id','d.prod_unit_id as hr_unit_id',
                    'a.hr_line_id','a.total_man_hrs', 'a.plan_target',
                    'pob.cm as po_cm',DB::raw('(d.prod_qty * pob.cm) as actual_cm'),
                    's.stl_smv', 's.production_smv',
                    's.unit_wise_stl_smv', 's.unit_wise_production_smv',
                    // DB::raw('(d.prod_qty * s.production_smv)/60 as actual_sah'),
                    // DB::raw('(((d.prod_qty * s.production_smv)/60) / a.total_man_hrs)*100 as actural_eff'),

                )
                ->join('pt_sewing_daily_line_targets as a', 'd.pt_daily_line_target_id', 'a.id')
                ->leftJoin('mr_po_bom_other_costing as pob', 'pob.po_id', 'd.po_id')
                ->leftJoin('mr_style as s', 's.stl_id', 'd.stl_id')
                ->where('d.mr_operation_type_id', Line::OPR_SEWING)
                ->where('d.status', 'Out')
                ->where('d.prod_qty', '>', '0')
                ->whereNotIn('a.hr_line_id', [406, 644, 645, 646])
                ->whereIn('d.prod_unit_id', $params['unit'])
                // ->where('d.prod_unit_id', 1)
                // ->where('d.prod_date', '2024-09-04')
                ->whereBetween('d.prod_date', [$startDate, $request->date])
                ->get();

            $prodGrpByUnit = $productData->groupBy('d_prod_unit', true);
            $lineIds = array_values(array_unique(array_column($productData->toArray(), 'hr_line_id')));

            $unit = collect(unit_by_id())->whereIn('hr_unit_id', [1,2,3])->pluck('hr_unit_id', 'hr_unit_short_name');

            $prodSummary = collect($prodGrpByUnit)->map(function ($uProd, $uk) use (&$arr, $unit) {
                $unitKey = strtolower(array_search($uk, $unit->toArray()));
                $p = (object)[];
                $p->total = collect($uProd)->sum('prod_qty')??0;
                $p->per_day = collect($uProd)->groupBy('prod_date', true)
                ->map(function ($r, $kDate) use (&$arr, $unitKey) {
                    $per = (object)[];
                    $per->prod_date = $kDate;
                    $per->prod_qty = collect($r)->sum('prod_qty') ?? 0;
                    $per->actual_cm = collect($r)->sum('actual_cm') ?? 0;
                    $lineData = collect($r)->groupBy('hr_line_id', true)
                        ->map(function($rl, $k) use (&$arr, $unitKey) {
                            $rl = $rl->map(function ($r) use ($unitKey){
                                $prodSMV = json_decode($r->unit_wise_production_smv, true);
                                $smv = ($prodSMV[$unitKey]) ?? 0;
                                $r->actual_sah = ((float)$smv * (float)$r->prod_qty) / 60;
                                $r->actural_eff = $r->actual_sah > 0 && $r->total_man_hrs > 0 ? ($r->actual_sah / $r->total_man_hrs) * 100 : 0;

                                return $r;
                            });

                            $lx = (object)[];
                            $lx->line_sah = collect($rl)->sum('actual_sah') ?? 0;
                            $lx->line_efficiency = collect($rl)->where('actural_eff', '>', 0)->sum('actural_eff')??0;
                            return $lx;
                        });
                    $per->efficiency = $lineData->where('line_efficiency', '>', 0)->avg('line_efficiency');
                    $per->sah = $lineData->sum('line_sah');
                    return $per;
                });
                $p->cm_total = collect($p->per_day)->sum('actual_cm')??0;
                $p->sah_total = collect($p->per_day)->sum('sah')??0;
                $p->eff_total = collect($p->per_day)->avg('efficiency')??0;
                $p->line_wise = collect($uProd)->groupBy('hr_line_id', true)
                ->map(function ($r) {
                    $l = (object)[];
                    $l->line_efficiency = collect($r)->avg('actural_eff')??0;
                    $l->line_target = collect($r)->sum('prod_qty') ?? 0;
                    $l->line_sah = collect($r)->sum('actual_sah') ?? 0;
                    return $l;
                })->all();
                return $p;
            })->all();
            $monthYear = Carbon::parse($request->date)->format('Y-m');
            // dd($prodSummary);
            $lineLoadingPlan = DB::table('line_loading_plan as llp')
                ->select('llt.plan_date', 'llt.plan_target', 'llp.unit_id', 'llp.line_id', 'llp.po_no', 'llp.plan_eff', 'llp.cm',DB::raw('(llt.plan_target * llp.cm) as total_cm'),DB::raw('(llt.plan_target * s.stl_smv)/60 as plan_sah'))
                ->leftJoin('line_loading_target as llt', 'llt.line_loading_id', 'llp.id')
                ->leftJoin('mr_order_entry as o', 'llp.order_no', 'o.order_code')
                ->leftJoin('mr_style as s', 'o.mr_style_stl_id', 's.stl_id')
                // ->leftJoin('mr_style as s', 'llp.style_no', 's.stl_no')
                ->whereBetween('llt.plan_date', [$startDate, $request->date])
                ->whereIn('llp.unit_id', [1, 2, 3])
                ->where('plan_month_year', $monthYear)
                ->whereIn('line_id', $lineIds)
                ->get();

            $lineLoadingHour = DB::table('line_loading_hour_plan as llhp')
                ->select('unit_id', 'plan_date', 'ot_hour')
                ->leftJoin('line_loading_hour_target as llht', 'llhp.id', 'llht.line_loading_hour_plan_id')
                ->whereIn('unit_id', [1, 2, 3])
                ->whereBetween('llht.plan_date', [$startDate, $request->date])
                // ->where('plan_month_year', $monthYear)
                // ->whereIn('line_id', $lineIds)
                ->get();
            // dd($lineLoadingHour);
            $todayLineHourUnit = collect($lineLoadingHour)->where('plan_date', $request->date)->groupBy('unit_id', true)->map(function($q){
                return collect($q)->sum('ot_hour')??0;
            })->all();
            $lineHourUnit = collect($lineLoadingHour)->groupBy('unit_id', true)->map(function($q){
                return collect($q)->sum('ot_hour')??0;
            })->all();

            // dd($ordWiseCm);
            $prodPlanSummary = collect($lineLoadingPlan)->groupBy('unit_id', true)
                ->map(function ($uPlan) {
                $p = (object)[];
                $p->total = collect($uPlan)->sum('plan_target')??0;
                $p->per_day = collect($uPlan)->groupBy('plan_date', true)
                ->map(function ($r, $kDate) {
                    $per = (object)[];
                    $per->plan_date = $kDate;
                    $per->plan_qty = collect($r)->sum('plan_target') ?? 0;
                    $per->plan_cm = collect($r)->sum('total_cm') ?? 0;
                    $lineData = collect($r)->groupBy('line_id', true);
                    // $lineEff = 0;
                    $lineSah = 0;
                    foreach ($lineData as $key => $re) {
                        // $lineEff += collect($re)->avg('plan_eff')??0;
                        $lineSah += collect($re)->sum('plan_sah') ?? 0;
                    }
                    $per->efficiency = collect($r)->avg('plan_eff') ?? 0;
                    $per->sah = $lineSah;
                    return $per;
                });
                $p->cm_total = collect($uPlan)->sum('total_cm')??0;
                $p->sah_total = collect($p->per_day)->sum('sah')??0;
                $p->eff_total = collect($p->per_day)->where('efficiency', '>', 0)->avg('efficiency')??0;
                $p->line_wise = collect($uPlan)->groupBy('line_id', true)
                ->map(function ($r) {
                    $l = (object)[];
                    $l->line_efficiency = collect($r)->avg('plan_eff')??0;
                    $l->line_target = collect($r)->sum('plan_target') ?? 0;
                    $l->line_sah = collect($r)->sum('plan_sah') ?? 0;
                    return $l;
                })->all();
                return $p;
            })->all();

            $info = collect($unit)->map(function ($u, $k) use ($date, $value, $getWeeks, $prodGrpByUnit, $prodSummary, $prodPlanSummary, $todayLineHourUnit, $lineHourUnit) {
                $p = (object)[];
                $prod = [
                    'prod_plan' => 0,
                    'prod_achieve' => 0,
                    'cumulative_prod_plan' => 0,
                    'cumulative_prod_achieve' => 0,
                    'prod_divi' => 0,
                    'prod_divi_per' => 0,
                    'cumulative_prod_divi' => 0,
                    'cumulative_prod_divi_per' => 0,
                    'prod_week' => [],
                    'sah_plan' => 0,
                    'sah_achieve' => 0,
                    'cumulative_sah_plan' => 0,
                    'cumulative_sah_achieve' => 0,
                    'sah_divi' => 0,
                    'sah_divi_per' => 0,
                    'cumulative_sah_divi' => 0,
                    'cumulative_sah_divi_per' => 0,
                    'sah_week' => [],
                    'eff_plan' => 0,
                    'eff_achieve' => 0,
                    'cumulative_eff_plan' => 0,
                    'cumulative_eff_achieve' => 0,
                    'eff_divi' => 0,
                    'eff_divi_per' => 0,
                    'cumulative_eff_divi' => 0,
                    'cumulative_eff_divi_per' => 0,
                    'eff_week' => [],
                    'cm_plan' => 0,
                    'cm_achieve' => 0,
                    'cumulative_cm_plan' => 0,
                    'cumulative_cm_achieve' => 0,
                    'cm_divi' => 0,
                    'cm_divi_per' => 0,
                    'cumulative_cm_divi' => 0,
                    'cumulative_cm_divi_per' => 0,
                ];

                // Check and set today's production achieve and plan
                if (isset($prodSummary[$u])) {
                    $prod['prod_achieve'] = $prodSummary[$u]->per_day[$date]->prod_qty ?? 0;
                    $prod['sah_achieve'] = $prodSummary[$u]->per_day[$date]->sah ?? 0;
                    $prod['eff_achieve'] = $prodSummary[$u]->per_day[$date]->efficiency ?? 0;
                    $prod['cm_achieve'] = $prodSummary[$u]->per_day[$date]->actual_cm ?? 0;

                    if (isset($prodPlanSummary[$u])) {
                        $prod['prod_plan'] = $prodPlanSummary[$u]->per_day[$date]->plan_qty ?? 0;
                        $prod['sah_plan'] = $prodPlanSummary[$u]->per_day[$date]->sah ?? 0;
                        $prod['eff_plan'] = $prodPlanSummary[$u]->per_day[$date]->efficiency ?? 0;
                        $prod['cm_plan'] = $prodPlanSummary[$u]->per_day[$date]->plan_cm ?? 0;
                    }


                    // Calculate today's production deviation and percentage
                    if ($prod['prod_achieve'] > 0 && $prod['prod_plan'] > 0) {
                        $prod['prod_divi'] = $prod['prod_achieve'] - $prod['prod_plan'];
                        $prod['prod_divi_per'] = number_format(($prod['prod_divi'] / $prod['prod_plan']) * 100, 2, '.', '');
                    }

                    // Calculate today's sah deviation and percentage
                    if ($prod['sah_achieve'] > 0 && $prod['sah_plan'] > 0) {
                        $prod['sah_divi'] = $prod['sah_achieve'] - $prod['sah_plan'];
                        $prod['sah_divi_per'] = number_format(($prod['sah_divi'] / $prod['sah_plan']) * 100, 2, '.', '');
                    }

                    // Calculate today's eff deviation and percentage
                    if ($prod['eff_achieve'] > 0 && $prod['eff_plan'] > 0) {
                        $prod['eff_divi'] = $prod['eff_achieve'] - $prod['eff_plan'];
                        $prod['eff_divi_per'] = number_format(($prod['eff_divi'] / $prod['eff_plan']) * 100, 2, '.', '');
                    }

                    // Calculate today's cm deviation and percentage
                    if ($prod['cm_achieve'] > 0 && $prod['cm_plan'] > 0) {
                        $prod['cm_divi'] = $prod['cm_achieve'] - $prod['cm_plan'];
                        $prod['cm_divi_per'] = number_format(($prod['cm_divi'] / $prod['cm_plan']) * 100, 2, '.', '');
                    }



                    // Set cumulative production achieve
                    $prod['cumulative_prod_achieve'] = $prodSummary[$u]->total ?? 0;
                    $prod['cumulative_sah_achieve'] = $prodSummary[$u]->sah_total ?? 0;
                    $prod['cumulative_eff_achieve'] = $prodSummary[$u]->eff_total ?? 0;
                    $prod['cumulative_cm_achieve'] = $prodSummary[$u]->cm_total ?? 0;

                }

                // Set cumulative production plan
                if (isset($prodPlanSummary[$u])) {
                    $prod['cumulative_prod_plan'] = $prodPlanSummary[$u]->total ?? 0;
                    $prod['cumulative_sah_plan'] = $prodPlanSummary[$u]->sah_total ?? 0;
                    $prod['cumulative_eff_plan'] = $prodPlanSummary[$u]->eff_total ?? 0;
                    $prod['cumulative_cm_plan'] = $prodPlanSummary[$u]->cm_total ?? 0;

                    // Calculate cumulative production deviation and percentage
                    if ($prod['cumulative_prod_achieve'] > 0 && $prod['cumulative_prod_plan'] > 0) {
                        $prod['cumulative_prod_divi'] = $prod['cumulative_prod_achieve'] - $prod['cumulative_prod_plan'];
                        $prod['cumulative_prod_divi_per'] = number_format(($prod['cumulative_prod_divi'] / $prod['cumulative_prod_plan']) * 100, 2, '.', '');
                    }
                    // Calculate cumulative sah deviation and percentage
                    if ($prod['cumulative_sah_achieve'] > 0 && $prod['cumulative_sah_plan'] > 0) {
                        $prod['cumulative_sah_divi'] = $prod['cumulative_sah_achieve'] - $prod['cumulative_sah_plan'];
                        $prod['cumulative_sah_divi_per'] = number_format(($prod['cumulative_sah_divi'] / $prod['cumulative_sah_plan']) * 100, 2, '.', '');
                    }
                    // Calculate cumulative eff deviation and percentage
                    if ($prod['cumulative_eff_achieve'] > 0 && $prod['cumulative_eff_plan'] > 0) {
                        $prod['cumulative_eff_divi'] = $prod['cumulative_eff_achieve'] - $prod['cumulative_eff_plan'];
                        $prod['cumulative_eff_divi_per'] = number_format(($prod['cumulative_eff_divi'] / $prod['cumulative_eff_plan']) * 100, 2, '.', '');
                    }
                    // Calculate cumulative cm deviation and percentage
                    if ($prod['cumulative_cm_achieve'] > 0 && $prod['cumulative_cm_plan'] > 0) {
                        $prod['cumulative_cm_divi'] = $prod['cumulative_cm_achieve'] - $prod['cumulative_cm_plan'];
                        $prod['cumulative_cm_divi_per'] = number_format(($prod['cumulative_cm_divi'] / $prod['cumulative_cm_plan']) * 100, 2, '.', '');
                    }
                }

                // Calculate weekly production plan, achieve, and deviation
                foreach ($getWeeks as $wkey => $wvalue) {
                    // production
                    $prodWeekPlan = isset($prodPlanSummary[$u])
                        ? $prodPlanSummary[$u]->per_day->filter(function($day) use ($wvalue) {
                            return $day->plan_date >= $wvalue['start_date'] && $day->plan_date <= $wvalue['end_date'];
                        })->sum('plan_qty')
                        : 0;

                    $prodWeekAchieve = isset($prodSummary[$u])
                        ? $prodSummary[$u]->per_day->filter(function($day) use ($wvalue) {
                            return $day->prod_date >= $wvalue['start_date'] && $day->prod_date <= $wvalue['end_date'];
                        })->sum('prod_qty')
                        : 0;

                    $prodWeekDivi = $prodWeekAchieve - $prodWeekPlan;
                    $prodWeekDiviPer = $prodWeekPlan > 0 ? number_format(($prodWeekDivi / $prodWeekPlan) * 100, 2, '.', '') : 100.00;

                    $prod['prod_week'][$wkey] = [
                        'plan' => $prodWeekPlan,
                        'achieve' => $prodWeekAchieve,
                        'divi' => $prodWeekDivi,
                        'divi_per' => $prodWeekDiviPer,
                    ];

                    // sah
                    $sahWeekPlan = isset($prodPlanSummary[$u])
                        ? $prodPlanSummary[$u]->per_day->filter(function($day) use ($wvalue) {
                            return $day->plan_date >= $wvalue['start_date'] && $day->plan_date <= $wvalue['end_date'];
                        })->sum('sah')
                        : 0;

                    $sahWeekAchieve = isset($prodSummary[$u])
                        ? $prodSummary[$u]->per_day->filter(function($day) use ($wvalue) {
                            return $day->prod_date >= $wvalue['start_date'] && $day->prod_date <= $wvalue['end_date'];
                        })->sum('sah')
                        : 0;

                    $sahWeekDivi = $sahWeekAchieve - $sahWeekPlan;
                    $sahWeekDiviPer = $sahWeekPlan > 0 ? number_format(($sahWeekDivi / $sahWeekPlan) * 100, 2, '.', '') : 100.00;

                    $prod['sah_week'][$wkey] = [
                        'plan' => $sahWeekPlan,
                        'achieve' => $sahWeekAchieve,
                        'divi' => $sahWeekDivi,
                        'divi_per' => $sahWeekDiviPer,
                    ];
                    // eff
                    $effWeekPlan = isset($prodPlanSummary[$u])
                        ? $prodPlanSummary[$u]->per_day->filter(function($day) use ($wvalue) {
                            return $day->plan_date >= $wvalue['start_date'] && $day->plan_date <= $wvalue['end_date'];
                        })->avg('efficiency')
                        : 0;

                    $effWeekAchieve = isset($prodSummary[$u])
                        ? $prodSummary[$u]->per_day->filter(function($day) use ($wvalue) {
                            return $day->prod_date >= $wvalue['start_date'] && $day->prod_date <= $wvalue['end_date'];
                        })->avg('efficiency')
                        : 0;

                    $effWeekDivi = $effWeekAchieve - $effWeekPlan;
                    $effWeekDiviPer = $effWeekPlan > 0 ? number_format(($effWeekDivi / $effWeekPlan) * 100, 2, '.', '') : 100.00;

                    $prod['eff_week'][$wkey] = [
                        'plan' => $effWeekPlan,
                        'achieve' => $effWeekAchieve,
                        'divi' => $effWeekDivi,
                        'divi_per' => $effWeekDiviPer,
                    ];

                }

                $prod['hour_plan'] = $todayLineHourUnit[$u]??0;

                $prod['hour_achieve'] = $value[$k]['ot_hour'] ?? 0;
                $prod['hour_divi'] = $prod['hour_plan'] - $prod['hour_achieve'];
                if($prod['hour_divi'] > 0 && $prod['hour_plan'] > 0){
                    $prod['hour_divi_per'] = number_format((float)($prod['hour_divi'] / $prod['hour_plan']) * 100 ?? 0, 2, '.', '');
                }else{
                    $prod['hour_divi_per'] = 0;
                }

                $p = (object)$prod;

                // hourly section
                $hourPlan = $lineHourUnit[$u]??0;
                $p->cumulative_hour_plan = (float)$hourPlan ?? 0;
                $p->cumulative_hour_achieve = $value[$k]['cumulaOtHour'] ?? 0;
                $p->cumulative_hour_divi = number_format((float)$p->cumulative_hour_plan - (float)$p->cumulative_hour_achieve, 2, '.', '');
                $p->cumulative_hour_divi_per = 0;
                if ($p->cumulative_hour_divi != 0 && $p->cumulative_hour_plan != 0) {
                    $p->cumulative_hour_divi_per = number_format((float)($p->cumulative_hour_divi / $p->cumulative_hour_plan) * 100 ?? 0, 2, '.', '');
                } elseif ($p->cumulative_hour_plan == 0) {
                    $p->cumulative_hour_divi_per = 0;
                }
                return $p;
            });

            $shipInfo = collect($unit)->map(function ($u, $k){
                $p = (object)[];
                $p = [
                    'ship_plan' => 0,
                    'ship_plan_value' => 0,
                    'ship_achieve_value' => 0,
                    'ship_achieve' => 0,
                    'cumulative_ship_plan' => 0,
                    'cumulative_ship_achieve' => 0,
                    'cumulative_ship_plan_value' => 0,
                    'cumulative_ship_achieve_value' => 0,
                    'ship_divi' => 0,
                    'ship_divi_per' => 0,
                    'cumulative_ship_divi' => 0,
                    'cumulative_ship_divi_per' => 0,
                    'ship_week' => [],
                ];
                return $p;
            });

            $value['shipment'] = $shipInfo;
            $value['production'] = $info;
            $value['weeks'] = $getWeeks;
            $data['value'] = $value;
            // dd($data);
            return response()->json($data);
        } catch (\Exception $e) {
            $data['type'] = 'error';
            $data['message'] = $e->getMessage();

            return response()->json($data);
        }
    }

    public function shipReport(Request $request)
    {
        $input = $request->all();
        // get 3 unit data mbm, ceil, aql
        $value = array();
        $data['type'] = 'success';
        try {
            $date = date('Y-m-d', strtotime($request->date));
            $startDate = date('Y-m-01', strtotime($request->date));
            $endDate = $date;
            $getWeeks = $this->getWeekByDateRange([], $startDate, $endDate);
            $shipmentPlan = DB::table('mr_purchase_order as po')
                ->select('po.po_qty', 'po.po_ex_fty', 'o.unit_id', DB::raw('(po_qty*selling_fob) as selling_fob'))
                ->join('mr_order_entry as o', 'o.order_id', 'po.mr_order_entry_order_id')
                ->whereIn('o.unit_id', [1, 2, 3])
                ->whereBetween("po_ex_fty", [$startDate, $request->date])
                ->get();
            $shipmentPlanData = collect($shipmentPlan)->groupBy('unit_id', true)
                ->map(function($uPlan){
                    $p = (object)[];
                    $p->total = collect($uPlan)->sum('po_qty')??0;
                    $p->total_fob = collect($uPlan)->sum('selling_fob')??0;
                    $p->per_day = collect($uPlan)->groupBy('po_ex_fty', true)
                    ->map(function ($r, $kDate) {
                        $per = (object)[];
                        $per->plan_date = $kDate;
                        $per->plan_qty = collect($r)->sum('po_qty') ?? 0;
                        $per->plan_fob = collect($r)->sum('selling_fob') ?? 0;
                        return $per;
                    });
                    return $p;
                });

            $shipmentAchieve = DB::table("mbm_production.pr_challan_master as c")
                ->select('d.shift_qty', 'c.challan_date', 'c.unit_id', DB::raw('(shift_qty*selling_fob) as selling_fob'))
                ->join('mbm_production.pr_challan_child as d', 'c.id', 'd.pr_challan_master_id')
                ->leftJoin('mr_purchase_order as p', 'd.po_id', 'p.po_id')
                // ->leftJoin('mr_po_bom_other_costing as pob', 'pob.po_id', 'd.po_id')
                ->whereIn('c.unit_id', [1, 2, 3])
                ->whereBetween("c.challan_date", [$startDate, $request->date])->get();
            $shipmentAchieveData = collect($shipmentAchieve)->groupBy('unit_id', true)
                ->map(function($uPlan){
                    $p = (object)[];
                    $p->total = collect($uPlan)->sum('shift_qty')??0;
                    $p->total_fob = collect($uPlan)->sum('selling_fob')??0;
                    $p->per_day = collect($uPlan)->groupBy('challan_date', true)
                    ->map(function ($r, $kDate) {
                        $per = (object)[];
                        $per->achieve_date = $kDate;
                        $per->achieve_qty = collect($r)->sum('shift_qty') ?? 0;
                        $per->achieve_fob = collect($r)->sum('selling_fob') ?? 0;
                        return $per;
                    });
                    return $p;
                });
            $unit = collect(unit_by_id())->whereIn('hr_unit_id', [1,2,3])->pluck('hr_unit_id', 'hr_unit_short_name');
            $productionInfo = collect($unit)->map(function ($u, $k) use ($getWeeks, $date, $shipmentPlanData, $shipmentAchieveData) {
                $p = (object)[];
                $prod = [
                    'ship_plan' => 0,
                    'ship_plan_value' => 0,
                    'ship_plan_value' => 0,
                    'ship_achieve_value' => 0,
                    'ship_achieve' => 0,
                    'cumulative_ship_plan' => 0,
                    'cumulative_ship_achieve' => 0,
                    'cumulative_ship_plan_value' => 0,
                    'cumulative_ship_achieve_value' => 0,
                    'ship_divi' => 0,
                    'ship_divi_per' => 0,
                    'cumulative_ship_divi' => 0,
                    'cumulative_ship_divi_per' => 0,
                    'ship_week' => [],
                ];

                // Check and set today's production achieve and plan
                if (isset($shipmentAchieveData[$u])) {
                    $prod['ship_achieve'] = $shipmentAchieveData[$u]->per_day[$date]->achieve_qty ?? 0;
                    $prod['ship_achieve_value'] = $shipmentAchieveData[$u]->per_day[$date]->achieve_fob ?? 0;

                    if (isset($shipmentPlanData[$u])) {
                        $prod['ship_plan'] = $shipmentPlanData[$u]->per_day[$date]->plan_qty ?? 0;
                        $prod['ship_plan_value'] = $shipmentPlanData[$u]->per_day[$date]->plan_fob ?? 0;
                    }

                    // Calculate today's ship deviation and percentage
                    if ($prod['ship_achieve'] > 0 && $prod['ship_plan'] > 0) {
                        $prod['ship_divi'] = $prod['ship_achieve'] - $prod['ship_plan'];
                        $prod['ship_divi_per'] = number_format(($prod['ship_divi'] / $prod['ship_plan']) * 100, 2, '.', '');
                    }

                    $prod['cumulative_ship_achieve'] = $shipmentAchieveData[$u]->total ?? 0;
                    $prod['cumulative_ship_achieve_value'] = $shipmentAchieveData[$u]->total_fob ?? 0;
                }

                if(isset($shipmentPlanData[$u])){
                    $prod['cumulative_ship_plan'] = $shipmentPlanData[$u]->total ?? 0;
                    $prod['cumulative_ship_plan_value'] = $shipmentPlanData[$u]->total_fob ?? 0;

                    // Calculate cumulative ship deviation and percentage
                    if ($prod['cumulative_ship_achieve'] > 0 && $prod['cumulative_ship_plan'] > 0) {
                        $prod['cumulative_ship_divi'] = $prod['cumulative_ship_achieve'] - $prod['cumulative_ship_plan'];
                        $prod['cumulative_ship_divi_per'] = number_format(($prod['cumulative_ship_divi'] / $prod['cumulative_ship_plan']) * 100, 2, '.', '');
                    }
                }

                // Calculate weekly production plan, achieve, and deviation
                foreach ($getWeeks as $wkey => $wvalue) {
                    // ship
                    $shipWeekPlan = isset($shipmentPlanData[$u])
                        ? $shipmentPlanData[$u]->per_day->filter(function($day) use ($wvalue) {
                            return $day->plan_date >= $wvalue['start_date'] && $day->plan_date <= $wvalue['end_date'];
                        })->sum('plan_qty')
                        : 0;

                    $shipWeekAchieve = isset($shipmentAchieveData[$u])
                        ? $shipmentAchieveData[$u]->per_day->filter(function($day) use ($wvalue) {
                            return $day->achieve_date >= $wvalue['start_date'] && $day->achieve_date <= $wvalue['end_date'];
                        })->sum('achieve_qty')
                        : 0;

                    $shipWeekDivi = $shipWeekAchieve - $shipWeekPlan;
                    $shipWeekDiviPer = $shipWeekPlan > 0 ? number_format(($shipWeekDivi / $shipWeekPlan) * 100, 2, '.', '') : 100.00;

                    $prod['ship_week'][$wkey] = [
                        'plan' => $shipWeekPlan,
                        'achieve' => $shipWeekAchieve,
                        'divi' => $shipWeekDivi,
                        'divi_per' => $shipWeekDiviPer,
                    ];

                }

                $p = (object)$prod;

                return $p;
            });

            $data['value'] = $productionInfo;
        } catch (\Exception $e) {
            $data['type'] = 'error';
            $data['message'] = $e->getMessage();
        }
        return response()->json($data);
    }

    public function getProductionSummary($prodSummary, $prodPlanSummary, $u, $date, $getWeeks)
    {
        $prod = [
            'prod_plan' => 0,
            'prod_achieve' => 0,
            'cumulative_prod_plan' => 0,
            'cumulative_prod_achieve' => 0,
            'prod_divi' => 0,
            'prod_divi_per' => 0,
            'cumulative_prod_divi' => 0,
            'cumulative_prod_divi_per' => 0,
            'prod_week' => [],
            'sah_plan' => 0,
            'sah_achieve' => 0,
            'cumulative_sah_plan' => 0,
            'cumulative_sah_achieve' => 0,
            'sah_divi' => 0,
            'sah_divi_per' => 0,
            'cumulative_sah_divi' => 0,
            'cumulative_sah_divi_per' => 0,
            'sah_week' => [],
            'eff_plan' => 0,
            'eff_achieve' => 0,
            'cumulative_eff_plan' => 0,
            'cumulative_eff_achieve' => 0,
            'eff_divi' => 0,
            'eff_divi_per' => 0,
            'cumulative_eff_divi' => 0,
            'cumulative_eff_divi_per' => 0,
            'eff_week' => []
        ];

        // Check and set today's production achieve and plan
        if (isset($prodSummary[$u])) {
            $prod['prod_achieve'] = $prodSummary[$u]->per_day[$date]->prod_qty ?? 0;
            $prod['sah_achieve'] = $prodSummary[$u]->per_day[$date]->sah ?? 0;
            $prod['eff_achieve'] = $prodSummary[$u]->per_day[$date]->eff ?? 0;
            if (isset($prodPlanSummary[$u])) {
                $prod['prod_plan'] = $prodPlanSummary[$u]->per_day[$date]->plan_qty ?? 0;
                $prod['sah_plan'] = $prodPlanSummary[$u]->per_day[$date]->sah ?? 0;
                $prod['eff_plan'] = $prodPlanSummary[$u]->per_day[$date]->eff ?? 0;
            }

            // Calculate today's production deviation and percentage
            if ($prod['prod_achieve'] > 0 && $prod['prod_plan'] > 0) {
                $prod['prod_divi'] = $prod['prod_plan'] - $prod['prod_achieve'];
                $prod['prod_divi_per'] = number_format(($prod['prod_divi'] / $prod['prod_plan']) * 100, 2, '.', '');
            }

            // Calculate today's sah deviation and percentage
            if ($prod['sah_achieve'] > 0 && $prod['sah_plan'] > 0) {
                $prod['sah_divi'] = $prod['sah_plan'] - $prod['sah_achieve'];
                $prod['sah_divi_per'] = number_format(($prod['sah_divi'] / $prod['sah_plan']) * 100, 2, '.', '');
            }

            // Calculate today's eff deviation and percentage
            if ($prod['eff_achieve'] > 0 && $prod['eff_plan'] > 0) {
                $prod['eff_divi'] = $prod['eff_plan'] - $prod['eff_achieve'];
                $prod['eff_divi_per'] = number_format(($prod['eff_divi'] / $prod['eff_plan']) * 100, 2, '.', '');
            }

            // Set cumulative production achieve
            $prod['cumulative_prod_achieve'] = $prodSummary[$u]->total ?? 0;
            $prod['cumulative_sah_achieve'] = $prodSummary[$u]->sah_total ?? 0;
            $prod['cumulative_eff_achieve'] = $prodSummary[$u]->eff_total ?? 0;
        }

        // Set cumulative production plan
        if (isset($prodPlanSummary[$u])) {
            $prod['cumulative_prod_plan'] = $prodPlanSummary[$u]->total ?? 0;
            $prod['cumulative_sah_plan'] = $prodPlanSummary[$u]->sah_total ?? 0;
            $prod['cumulative_eff_plan'] = $prodPlanSummary[$u]->eff_total ?? 0;

            // Calculate cumulative production deviation and percentage
            if ($prod['cumulative_prod_achieve'] > 0 && $prod['cumulative_prod_plan'] > 0) {
                $prod['cumulative_prod_divi'] = $prod['cumulative_prod_plan'] - $prod['cumulative_prod_achieve'];
                $prod['cumulative_prod_divi_per'] = number_format(($prod['cumulative_prod_divi'] / $prod['cumulative_prod_plan']) * 100, 2, '.', '');
            }
            // Calculate cumulative sah deviation and percentage
            if ($prod['cumulative_sah_achieve'] > 0 && $prod['cumulative_sah_plan'] > 0) {
                $prod['cumulative_sah_divi'] = $prod['cumulative_sah_plan'] - $prod['cumulative_sah_achieve'];
                $prod['cumulative_sah_divi_per'] = number_format(($prod['cumulative_sah_divi'] / $prod['cumulative_sah_plan']) * 100, 2, '.', '');
            }
            // Calculate cumulative eff deviation and percentage
            if ($prod['cumulative_eff_achieve'] > 0 && $prod['cumulative_eff_plan'] > 0) {
                $prod['cumulative_eff_divi'] = $prod['cumulative_eff_plan'] - $prod['cumulative_eff_achieve'];
                $prod['cumulative_eff_divi_per'] = number_format(($prod['cumulative_eff_divi'] / $prod['cumulative_eff_plan']) * 100, 2, '.', '');
            }
        }

        // Calculate weekly production plan, achieve, and deviation
        foreach ($getWeeks as $wkey => $wvalue) {
            // production
            $prodWeekPlan = isset($prodPlanSummary[$u])
                ? $prodPlanSummary[$u]->per_day->filter(function($day) use ($wvalue) {
                    return $day->plan_date >= $wvalue['start_date'] && $day->plan_date <= $wvalue['end_date'];
                })->sum('plan_qty')
                : 0;

            $prodWeekAchieve = isset($prodSummary[$u])
                ? $prodSummary[$u]->per_day->filter(function($day) use ($wvalue) {
                    return $day->prod_date >= $wvalue['start_date'] && $day->prod_date <= $wvalue['end_date'];
                })->sum('prod_qty')
                : 0;

            $prodWeekDivi = $prodWeekAchieve - $prodWeekPlan;
            $prodWeekDiviPer = $prodWeekPlan > 0 ? number_format(($prodWeekDivi / $prodWeekPlan) * 100, 2, '.', '') : 100.00;

            $prod['prod_week'][$wkey] = [
                'plan' => $prodWeekPlan,
                'achieve' => $prodWeekAchieve,
                'divi' => $prodWeekDivi,
                'divi_per' => $prodWeekDiviPer,
            ];

            // sah
            $sahWeekPlan = isset($prodPlanSummary[$u])
                ? $prodPlanSummary[$u]->per_day->filter(function($day) use ($wvalue) {
                    return $day->plan_date >= $wvalue['start_date'] && $day->plan_date <= $wvalue['end_date'];
                })->sum('sah')
                : 0;

            $sahWeekAchieve = isset($prodSummary[$u])
                ? $prodSummary[$u]->per_day->filter(function($day) use ($wvalue) {
                    return $day->prod_date >= $wvalue['start_date'] && $day->prod_date <= $wvalue['end_date'];
                })->sum('sah')
                : 0;

            $sahWeekDivi = $sahWeekAchieve - $sahWeekPlan;
            $sahWeekDiviPer = $sahWeekPlan > 0 ? number_format(($sahWeekDivi / $sahWeekPlan) * 100, 2, '.', '') : 100.00;

            $prod['sah_week'][$wkey] = [
                'plan' => $sahWeekPlan,
                'achieve' => $sahWeekAchieve,
                'divi' => $sahWeekDivi,
                'divi_per' => $sahWeekDiviPer,
            ];
            // eff
            $effWeekPlan = isset($prodPlanSummary[$u])
                ? $prodPlanSummary[$u]->per_day->filter(function($day) use ($wvalue) {
                    return $day->plan_date >= $wvalue['start_date'] && $day->plan_date <= $wvalue['end_date'];
                })->sum('eff')
                : 0;

            $effWeekAchieve = isset($prodSummary[$u])
                ? $prodSummary[$u]->per_day->filter(function($day) use ($wvalue) {
                    return $day->prod_date >= $wvalue['start_date'] && $day->prod_date <= $wvalue['end_date'];
                })->sum('eff')
                : 0;

            $effWeekDivi = $effWeekAchieve - $effWeekPlan;
            $effWeekDiviPer = $effWeekPlan > 0 ? number_format(($effWeekDivi / $effWeekPlan) * 100, 2, '.', '') : 100.00;

            $prod['eff_week'][$wkey] = [
                'plan' => $effWeekPlan,
                'achieve' => $effWeekAchieve,
                'divi' => $effWeekDivi,
                'divi_per' => $effWeekDiviPer,
            ];

        }

        return $prod;

    }

    public function getSahSummary($prodSummary, $prodPlanSummary, $u, $date, $getWeeks)
    {
        $prod = [
            'prod_plan' => 0,
            'prod_achieve' => 0,
            'cumulative_prod_plan' => 0,
            'cumulative_prod_achieve' => 0,
        ];
        // dd($prodPlanSummary);
        if(isset($prodSummary[$u]) && isset($prodSummary[$u]->per_day[$date])){
            $prod['prod_achieve'] = $prodSummary[$u]->per_day[$date]->prod_qty??0;
        }

        // today production plan
        if(isset($prodPlanSummary[$u]) && isset($prodPlanSummary[$u]->per_day[$date])){
            $prod['prod_plan'] = $prodPlanSummary[$u]->per_day[$date]->plan_qty??0;
        }
        // today production div
        if($prod['prod_achieve'] > 0 && $prod['prod_plan'] > 0){
            $prod['prod_divi'] = $prod['prod_plan'] - $prod['prod_achieve'];
            $prod['prod_divi_per'] = number_format((float)($prod['prod_divi'] / $prod['prod_plan']) * 100 ?? 0, 2, '.', '');
        }else{
            $prod['prod_divi'] = 0;
            $prod['prod_divi_per'] = 0;
        }
        // cumulative production archive
        if(isset($prodSummary[$u])){
            $prod['cumulative_prod_achieve'] = $prodSummary[$u]->total??0;
        }
        // cumulative production plan
        if(isset($prodPlanSummary[$u])){
            $prod['cumulative_prod_plan'] = $prodPlanSummary[$u]->total??0;
        }
        // cumulative production div
        if($prod['cumulative_prod_achieve'] > 0 && $prod['cumulative_prod_plan'] > 0){
            $prod['cumulative_prod_divi'] = $prod['cumulative_prod_plan'] - $prod['cumulative_prod_achieve'];
            $prod['cumulative_prod_divi_per'] = number_format((float)($prod['cumulative_prod_divi'] / $prod['cumulative_prod_plan']) * 100 ?? 0, 2, '.', '');
        }else{
            $prod['cumulative_prod_divi'] = 0;
            $prod['cumulative_prod_divi_per'] = 0;
        }
        // weekly production
        $prod['week'] = [];
        foreach ($getWeeks as $wkey => $wvalue) {
            $proPlan = isset($prodPlanSummary[$u]) ? collect($prodPlanSummary[$u]->per_day)->whereBetween('plan_date', [$wvalue['start_date'], $wvalue['end_date']])->sum('plan_qty') : 0;
            $prod['week'][$wkey]['plan'] = $proPlan;
            $proAchieve = isset($prodSummary[$u]) ? collect($prodSummary[$u]->per_day)->whereBetween('prod_date', [$wvalue['start_date'], $wvalue['end_date']])->sum('prod_qty') : 0;
            $prod['week'][$wkey]['achieve'] = $proAchieve;

            $proDivi = ((float)$proAchieve - (float)$proPlan) ?? 0;
            $prod['week'][$wkey]['divi'] = $proDivi;
            if ($proDivi != 0 && $proPlan != 0) {
                $prod['week'][$wkey]['divi_per'] = number_format((float)($proDivi / $proPlan) * 100 ?? 0, 2, '.', '');
            } elseif ($proDivi == 0) {
                $prod->week[$wkey]['divi_per'] = 100.00;
            }
        }
        return $prod;
    }

    public function getProData($unitData, $absent, $totalEmp)
    {
        $cumulaOt = $unitData['cumulativeOt'] ?? 0;
        $cumulaWorkingHour = $unitData['cumulativeWorking'] ?? 0;
        $proData = $unitData['att'] ?? [];
        $absCount = $unitData['absent'] ?? 0;
        $moreThan = $unitData['more_than_ot'] ?? 0;
        $groupSub = collect($proData)->groupBy('as_subsection_id', true)->map(function ($q) {
            return $q->count();
        });
        //$opr = [138,214,216,219,229,231,306,343,349,351,353,356,378,373, 472];
        $operator = [138,214,216,219,306,353,356,378,373,472,484];
        $opr = ($groupSub[138] ?? 0) + ($groupSub[214] ?? 0) + ($groupSub[216] ?? 0) + ($groupSub[219] ?? 0) + ($groupSub[306] ?? 0) + ($groupSub[353] ?? 0) + ($groupSub[356] ?? 0) + ($groupSub[378] ?? 0) + ($groupSub[373] ?? 0) + ($groupSub[472] ?? 0) + ($groupSub[484] ?? 0);
        /*$groupDeg = collect($proData)->groupBy('as_designation_id', true)->map(function($q){
            return $q->count();
        });
        // dd($proData);
        // 398, 298, 414, 374
        $opr = ($groupDeg[398]??0)+($groupDeg[298]??0)+($groupDeg[414]??0)+($groupDeg[374]??0);*/
        $present = $proData->count();
        $ot = collect($proData)->sum('ot_hour');
        $workingHour = collect($proData)->sum('working_hour');
        $workingHour = numberToTimeClockFormat($workingHour);
        $cumulaWorkingHourMin = numberToTimeClockFormat($cumulaWorkingHour);
        $otHour = numberToTimeClockFormat($ot);
        $cumulaOt = numberToTimeClockFormat($cumulaOt);
        $otEmp = collect($proData)->where('as_emp_type_id', 3)->count();
        $avgOt = numberToTimeClockFormat(round($ot / ($otEmp == 0 ? 1 : $otEmp), 2));
        $avgWorkingHour = numberToTimeClockFormat(round($cumulaWorkingHour / ($present == 0 ? 1 : $present), 2));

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

        return [
            'worker' => $otEmp,
            'staff_mana' => collect($proData)->whereIn('as_emp_type_id', [1, 2])->count(),
            'total' => $present,
            'ot' => $otHour,
            'ot_hour' => str_replace(':', '.', $otHour),
            'working_hour' => round($workingHour),
            'cumulaWorkingHour' => round($cumulaWorkingHourMin),
            'avgWorkingHour' => $avgWorkingHour,
            'avgOt' => $avgOt,
            'avgOtHour' => str_replace(':', '.', $avgOt),
            'cumulaOt' => $cumulaOt,
            'cumulaOtHour' => str_replace(':', '.', $cumulaOt),
            'absentPer' => $absCount > 0 && $totalEmp > 0 ? round(($absCount / $totalEmp) * 100, 2) : 0,
            'mmr' => round(($present / ($opr < 1 ? 1 : $opr)), 2),
            'mmr_details' => $oprWiseCount,
            'total_opr' => $opr??0,
            'total_emp' => $totalEmp,
            'total_vari' => round($totalEmp - $present),
            'more_than_ot' => $moreThan
        ];
    }

    public function getAttendanceData($tableName, $startDate, $date, $holidayOT, $leave, $employee)
    {
        $data = DB::table($tableName)
            ->selectRaw('ROUND(SUM((TIMESTAMPDIFF(MINUTE, in_time, out_time) - break_minute) / 60), 2) as hours, SUM(ot_hour) as ot_hour')
            ->whereBetween('in_date', [$startDate, $date])
            // ->where('ot_hour', '>', 0)
            ->first();
        $cumulativeOt = $data->ot_hour??0;
        $cumulativeWorking = $data->hours??0;
        // dd($da, $cumulativeOt, $cumulativeWorking);

        /*$cumulativeOt = DB::table($tableName)
            ->select('ot_hour')
            ->whereBetween('in_date', [$startDate, $date])
            ->where('ot_hour', '>', 0)
            ->sum('ot_hour');

        $cumulativeWorking = DB::table($tableName)
            ->selectRaw('round(sum((TIMESTAMPDIFF(MINUTE,in_time, out_time ) - 30)/60),2) as hours')
            ->whereBetween('in_date', [$startDate, $date])
            ->pluck('hours')
            ->first();*/

        $data = DB::table($tableName)
            ->select('as_id', 'ot_hour', 'in_time', 'out_time', DB::raw('ROUND(((TIMESTAMPDIFF(MINUTE, in_time, out_time) - break_minute) / 60), 2) as working_hour'))
            ->where('in_date', $date)
            ->get();
        $moreThan = collect($data)->where('ot_hour', '>', 4)->count()??0;
        $present = collect($data)->pluck('as_id')->unique();
        $present = collect($present)->map(function ($q, $i) use ($employee) {
            return $employee[$q]->associate_id ?? null;
        })->filter()->toArray();
        $otButHoliday = collect($holidayOT['ot'])->diff($present);
        $holiday = collect($holidayOT['holiday'])->merge($otButHoliday)->toArray();
        $empIds = collect($employee)->pluck('associate_id');
        $removePresent = collect($empIds)->diff($present);
        $removeHoliday = collect($removePresent)->diff($holiday);
        $removeLeave = collect($removeHoliday)->diff($leave);
        $absentCount = count($removeLeave) ?? 0;
        $att = collect($data)->map(function ($q) use ($employee) {
            if (isset($employee[$q->as_id])) {
                $q->as_emp_type_id = $employee[$q->as_id]->as_emp_type_id ?? '';
                $q->as_ot = $employee[$q->as_id]->as_ot ?? '';
                $q->as_section_id = $employee[$q->as_id]->as_section_id ?? '';
                $q->as_subsection_id = $employee[$q->as_id]->as_subsection_id ?? '';
                $q->as_department_id = $employee[$q->as_id]->as_department_id ?? '';
                $q->as_designation_id = $employee[$q->as_id]->as_designation_id ?? '';
                /*if ($q->in_time != null && $q->out_time != null) {
                    $starttimestamp = strtotime($q->in_time);
                    $endtimestamp = strtotime($q->out_time);
                    // $q->working_hour = abs($endtimestamp - $starttimestamp) / 3600;
                } else {
                    // $q->working_hour = 0;
                }*/
                unset($q->in_time, $q->out_time);
                return $q;
            }
        })->filter();
        return [
            'cumulativeOt' => $cumulativeOt,
            'cumulativeWorking' => $cumulativeWorking,
            'att' => $att,
            'more_than_ot' => $moreThan,
            'absent' => $absentCount
        ];
    }

    public function getShipmentInfo($from_date, $to_date)
    {
        try {
            return oracle_db()
                ->select(DB::raw("select UNIT, SUM(QTY_PCS) pcs,SUM(VALUE) value   from
                (SELECT A.FNO,
                            A.INVNO,
                            A.INVDT,
                            A.EXPNO,
                            A.EXPDT,
                            A.BYR,
                            A.BNK,
                            A.ELCNO,
                            A.QY,
                            A.QCAT,
                            A.ITEM,
                            A.GDES,
                            A.FBDES,
                            A.PKG,
                            A.WEIGHT,
                            A.CBM,
                            A.SMODE,
                            A.VALUE,
                            A.DEST,
                            DECODE (D.UNIT_QTY,
                                    'PCS', ROUND (SUM (D.EXQTY / 12), 2),
                                    SUM (D.EXQTY))
                               QTY,
                            DECODE (D.UNIT_QTY,
                                    'DOZ', ROUND (SUM (D.EXQTY * 12)),
                                    SUM (D.EXQTY))
                               QTY_PCS,
                            B.EX_FTY,
                            B.STFG,
                            B.VSL1,
                            B.ETA_BD,
                            B.ETD_BD,
                            B.SCO1,
                            B.TDN1,
                            B.TD1DT,
                            B.SCO2,
                            B.TDN2,
                            B.TD2DT,
                            B.HUB,
                            B.VSL2 || ' V-' || VSL2_VYG VSL2,
                            B.ETD_HUB,
                            B.ETA_DEST,
                            B.DOC2CONSOL,
                            B.TDRDT,
                            B.ICRD,
                            B.DS_LA,
                            B.LA_RD,
                            B.VRD,
                            B.VISANO,
                            C.BSD,
                            B.INPUTDT,
                            B.USERID,
                            B.CUS_NOTING,
                            B.VSL_BERTH,
                            B.VSL_SAIL,
                            B.SHP_DT,
                            B.SHPLINE,
                            B.SHIP_BILL_NO,
                            B.SHIP_BILL_DT,
                            B.PB_PG_NO,
                            B.PB_VL_NO,
                            B.DOC_SUB_2_BYR,
                            B.EX_DT,
                            B.CNF_BILL_RCV_DT,
                            C.BILLNO,
                            C.NEGCOLDT,
                            C.DHLNO_BNK,
                            C.DHLDT_BNK,
                            C.DISCRPDT,
                            C.RDT,
                            C.RAM,
                            DECODE (C.EXRATE, NULL, E.E_RATE, C.EXRATE) EXRATE,
                            C.FCAMT,
                            C.CDamt,
                            C.ST_DT,
                            B.EPZ,
                            A.FREIGHT_TYP,
                            A.REMRKS,
                            A.ACC_STATUS,
                            B.F_TD1DT,
                            B.FCR_DATE,
                            A.VALUE_TAKEN,
                            b.ACTUAL_FREAD_AMO,
                            b.ACTUAL_FREAD_DATE,
                            b.INSURANCE_CHARGE,
                            a.HS_CODE,
                            B.FCR_NO,
                            (A.VALUE * .001) commission_usd,
                            1000 courier_charge_bdt,
                            150 exp_certify_charge_bdt,
                            (A.VALUE * .0003) rmg_fund_usd,
                            NVL ( (SELECT NVL (EXPORT_RATE, 0)
                                     FROM month_wise_rate
                                    WHERE rate_dt = C.RDT),
                                 0)
                               bangladesh_bank_rate_rdt,
                            (a.VALUE - NVL (c.ram, a.VALUE)) fcc_charge_usd,
                            NVL (
                               (SELECT NVL (EXPORT_RATE, 0)
                                  FROM month_wise_rate
                                 WHERE TO_DATE (rate_dt, 'DD-MM-RR') =
                                          TO_DATE (B.TD1DT, 'DD-MM-RR')),
                               0)
                               bangladesh_bank_rate_td1dt,
                            DECODE (SUBSTR (A.FNO, 1, 1),
                                    'G', 'MBM',
                                    'C', 'CEG',
                                    'A', 'AQL',
                                    'F', 'MFW',
                                    'NO')
                               UNIT
                       FROM EXPORT01A A,
                            EXPORT01B D,
                            EXPORT02 B,
                            EXPORT03 C,
                            LAST_EXRATE E
                      WHERE     A.FNO = B.FNO
                            AND B.FNO = C.FNO
                            AND C.FNO = D.FNO
                            AND A.INVNO = B.INVNO
                            AND B.INVNO = C.INVNO
                            AND C.INVNO = D.INVNO
                            AND A.INVDT = B.INVDT
                            AND B.INVDT = C.INVDT
                            AND C.INVDT = D.INVDT
                            AND A.VALUE > 0
                            AND A.BNK = E.BNK
                   GROUP BY A.FNO,
                            A.INVNO,
                            A.INVDT,
                            A.EXPNO,
                            A.EXPDT,
                            A.BYR,
                            A.BNK,
                            A.ELCNO,
                            A.QY,
                            A.QCAT,
                            A.ITEM,
                            A.GDES,
                            A.FBDES,
                            A.PKG,
                            A.WEIGHT,
                            A.CBM,
                            A.SMODE,
                            A.VALUE,
                            A.DEST,
                            B.EX_FTY,
                            B.STFG,
                            B.VSL1,
                            B.ETA_BD,
                            B.ETD_BD,
                            B.SCO1,
                            B.TDN1,
                            B.TD1DT,
                            B.SCO2,
                            B.TDN2,
                            B.TD2DT,
                            B.HUB,
                            B.VSL2 || ' V-' || VSL2_VYG,
                            B.ETD_HUB,
                            B.ETA_DEST,
                            B.DOC2CONSOL,
                            B.TDRDT,
                            B.ICRD,
                            B.DS_LA,
                            B.LA_RD,
                            B.VRD,
                            B.VISANO,
                            C.BSD,
                            B.INPUTDT,
                            B.USERID,
                            B.CUS_NOTING,
                            B.VSL_BERTH,
                            B.VSL_SAIL,
                            B.SHP_DT,
                            B.SHPLINE,
                            B.SHIP_BILL_NO,
                            B.SHIP_BILL_DT,
                            B.PB_PG_NO,
                            B.PB_VL_NO,
                            B.DOC_SUB_2_BYR,
                            B.EX_DT,
                            B.CNF_BILL_RCV_DT,
                            C.BILLNO,
                            C.NEGCOLDT,
                            C.DHLNO_BNK,
                            C.DHLDT_BNK,
                            C.DISCRPDT,
                            C.RDT,
                            C.RAM,
                            DECODE (C.EXRATE, NULL, E.E_RATE, C.EXRATE),
                            C.FCAMT,
                            C.CDAMT,
                            C.ST_DT,
                            D.UNIT_QTY,
                            B.EPZ,
                            A.FREIGHT_TYP,
                            A.REMRKS,
                            A.ACC_STATUS,
                            B.F_TD1DT,
                            B.FCR_DATE,
                            A.VALUE_TAKEN,
                            b.ACTUAL_FREAD_AMO,
                            b.ACTUAL_FREAD_DATE,
                            b.INSURANCE_CHARGE,
                            a.HS_CODE,
                            B.FCR_NO)
                           where EX_FTY BETWEEN '$from_date' AND '$to_date'
                GROUP BY UNIT"));
        } catch (\Exception $e) {
            return [];
        }
    }

    public function getShipmentDateWiseInfo($from_date, $to_date)
    {
        try {
            return oracle_db()
                ->select(DB::raw("select UNIT, EX_FTY, SUM(QTY_PCS) pcs,SUM(VALUE) value   from
                (SELECT A.FNO,
                            A.INVNO,
                            A.INVDT,
                            A.EXPNO,
                            A.EXPDT,
                            A.BYR,
                            A.BNK,
                            A.ELCNO,
                            A.QY,
                            A.QCAT,
                            A.ITEM,
                            A.GDES,
                            A.FBDES,
                            A.PKG,
                            A.WEIGHT,
                            A.CBM,
                            A.SMODE,
                            A.VALUE,
                            A.DEST,
                            DECODE (D.UNIT_QTY,
                                    'PCS', ROUND (SUM (D.EXQTY / 12), 2),
                                    SUM (D.EXQTY))
                               QTY,
                            DECODE (D.UNIT_QTY,
                                    'DOZ', ROUND (SUM (D.EXQTY * 12)),
                                    SUM (D.EXQTY))
                               QTY_PCS,
                            B.EX_FTY,
                            B.STFG,
                            B.VSL1,
                            B.ETA_BD,
                            B.ETD_BD,
                            B.SCO1,
                            B.TDN1,
                            B.TD1DT,
                            B.SCO2,
                            B.TDN2,
                            B.TD2DT,
                            B.HUB,
                            B.VSL2 || ' V-' || VSL2_VYG VSL2,
                            B.ETD_HUB,
                            B.ETA_DEST,
                            B.DOC2CONSOL,
                            B.TDRDT,
                            B.ICRD,
                            B.DS_LA,
                            B.LA_RD,
                            B.VRD,
                            B.VISANO,
                            C.BSD,
                            B.INPUTDT,
                            B.USERID,
                            B.CUS_NOTING,
                            B.VSL_BERTH,
                            B.VSL_SAIL,
                            B.SHP_DT,
                            B.SHPLINE,
                            B.SHIP_BILL_NO,
                            B.SHIP_BILL_DT,
                            B.PB_PG_NO,
                            B.PB_VL_NO,
                            B.DOC_SUB_2_BYR,
                            B.EX_DT,
                            B.CNF_BILL_RCV_DT,
                            C.BILLNO,
                            C.NEGCOLDT,
                            C.DHLNO_BNK,
                            C.DHLDT_BNK,
                            C.DISCRPDT,
                            C.RDT,
                            C.RAM,
                            DECODE (C.EXRATE, NULL, E.E_RATE, C.EXRATE) EXRATE,
                            C.FCAMT,
                            C.CDamt,
                            C.ST_DT,
                            B.EPZ,
                            A.FREIGHT_TYP,
                            A.REMRKS,
                            A.ACC_STATUS,
                            B.F_TD1DT,
                            B.FCR_DATE,
                            A.VALUE_TAKEN,
                            b.ACTUAL_FREAD_AMO,
                            b.ACTUAL_FREAD_DATE,
                            b.INSURANCE_CHARGE,
                            a.HS_CODE,
                            B.FCR_NO,
                            (A.VALUE * .001) commission_usd,
                            1000 courier_charge_bdt,
                            150 exp_certify_charge_bdt,
                            (A.VALUE * .0003) rmg_fund_usd,
                            NVL ( (SELECT NVL (EXPORT_RATE, 0)
                                     FROM month_wise_rate
                                    WHERE rate_dt = C.RDT),
                                 0)
                               bangladesh_bank_rate_rdt,
                            (a.VALUE - NVL (c.ram, a.VALUE)) fcc_charge_usd,
                            NVL (
                               (SELECT NVL (EXPORT_RATE, 0)
                                  FROM month_wise_rate
                                 WHERE TO_DATE (rate_dt, 'DD-MM-RR') =
                                          TO_DATE (B.TD1DT, 'DD-MM-RR')),
                               0)
                               bangladesh_bank_rate_td1dt,
                            DECODE (SUBSTR (A.FNO, 1, 1),
                                    'G', 'MBM',
                                    'C', 'CEG',
                                    'A', 'AQL',
                                    'F', 'MFW',
                                    'NO')
                               UNIT
                       FROM EXPORT01A A,
                            EXPORT01B D,
                            EXPORT02 B,
                            EXPORT03 C,
                            LAST_EXRATE E
                      WHERE     A.FNO = B.FNO
                            AND B.FNO = C.FNO
                            AND C.FNO = D.FNO
                            AND A.INVNO = B.INVNO
                            AND B.INVNO = C.INVNO
                            AND C.INVNO = D.INVNO
                            AND A.INVDT = B.INVDT
                            AND B.INVDT = C.INVDT
                            AND C.INVDT = D.INVDT
                            AND A.VALUE > 0
                            AND A.BNK = E.BNK
                   GROUP BY A.FNO,
                            A.INVNO,
                            A.INVDT,
                            A.EXPNO,
                            A.EXPDT,
                            A.BYR,
                            A.BNK,
                            A.ELCNO,
                            A.QY,
                            A.QCAT,
                            A.ITEM,
                            A.GDES,
                            A.FBDES,
                            A.PKG,
                            A.WEIGHT,
                            A.CBM,
                            A.SMODE,
                            A.VALUE,
                            A.DEST,
                            B.EX_FTY,
                            B.STFG,
                            B.VSL1,
                            B.ETA_BD,
                            B.ETD_BD,
                            B.SCO1,
                            B.TDN1,
                            B.TD1DT,
                            B.SCO2,
                            B.TDN2,
                            B.TD2DT,
                            B.HUB,
                            B.VSL2 || ' V-' || VSL2_VYG,
                            B.ETD_HUB,
                            B.ETA_DEST,
                            B.DOC2CONSOL,
                            B.TDRDT,
                            B.ICRD,
                            B.DS_LA,
                            B.LA_RD,
                            B.VRD,
                            B.VISANO,
                            C.BSD,
                            B.INPUTDT,
                            B.USERID,
                            B.CUS_NOTING,
                            B.VSL_BERTH,
                            B.VSL_SAIL,
                            B.SHP_DT,
                            B.SHPLINE,
                            B.SHIP_BILL_NO,
                            B.SHIP_BILL_DT,
                            B.PB_PG_NO,
                            B.PB_VL_NO,
                            B.DOC_SUB_2_BYR,
                            B.EX_DT,
                            B.CNF_BILL_RCV_DT,
                            C.BILLNO,
                            C.NEGCOLDT,
                            C.DHLNO_BNK,
                            C.DHLDT_BNK,
                            C.DISCRPDT,
                            C.RDT,
                            C.RAM,
                            DECODE (C.EXRATE, NULL, E.E_RATE, C.EXRATE),
                            C.FCAMT,
                            C.CDAMT,
                            C.ST_DT,
                            D.UNIT_QTY,
                            B.EPZ,
                            A.FREIGHT_TYP,
                            A.REMRKS,
                            A.ACC_STATUS,
                            B.F_TD1DT,
                            B.FCR_DATE,
                            A.VALUE_TAKEN,
                            b.ACTUAL_FREAD_AMO,
                            b.ACTUAL_FREAD_DATE,
                            b.INSURANCE_CHARGE,
                            a.HS_CODE,
                            B.FCR_NO)
                           where EX_FTY BETWEEN '$from_date' AND '$to_date'
                GROUP BY UNIT, EX_FTY"));
        } catch (\Exception $e) {
            return [];
        }
    }

    public function getWeekByDateRange($dates, $startDate, $endDate)
    {
        if (strtotime($startDate) > strtotime($endDate)) {
            return $dates;
        } else {
            $endModifyDate = date('Y-m-d', strtotime('+6 days', strtotime($startDate)));
            if (strtotime($endModifyDate) > strtotime($endDate)) {
                $endModifyDate = $endDate;
            }
            $getDates = [
                'start_date' => $startDate,
                'end_date' => $endModifyDate
            ];
            array_push($dates, $getDates);
            $strDate = date('Y-m-d', strtotime('+1 day', strtotime($endModifyDate)));
            return $this->getWeekByDateRange($dates, $strDate, $endDate);
        }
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

    private function line_target_data($unit, array $dates)
    {
        // $unitPermission = auth()->user()->unit_permissions();
        // $unit = $unitPermission[0];
        $query = DB::table('pt_sewing_daily_line_targets as a')
            ->join('daily_productions as d', 'a.id', 'd.pt_daily_line_target_id')
            ->leftJoin('hr_floor as b', 'a.hr_floor_id', 'b.hr_floor_id')
            ->leftJoin('hr_line as c', 'a.hr_line_id', 'c.hr_line_id')
            ->leftJoin('mr_style as e', 'd.stl_id', 'e.stl_id')
            ->leftJoin('mr_product_type as f', 'e.prd_type_id', 'f.prd_type_id')
            ->leftJoin('mr_stl_bom_other_costing as g', 'e.stl_id', 'g.mr_style_stl_id')
            ->leftJoin('mr_order_entry as h', 'd.order_id', 'h.order_id')
            ->leftJoin('mr_purchase_order as i', 'd.po_id', 'i.po_id')
            ->select(
                'a.*',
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
            )

            ->where('d.mr_operation_type_id', Line::OPR_SEWING)
            ->where('d.prod_qty', '>', '0')
            ->where('a.prod_unit_id', $unit)
            // ->where('c.hr_line_id', 441)
            ->whereBetween('a.production_date', [$dates[0], $dates[1]])
            ->orderBy('c.serial')
            ->get();
        // dd($query);
        $line_target_data = $query->groupBy(['hr_floor_name', 'hr_line_name']);

        $line_target_data_2 = $query->groupBy('d_prod_date');

        $monthYear = Carbon::parse($dates[0])->format('Y-m');
        $line_loading_plan = DB::table('line_loading_plan')->where('unit_id', $unit)->where('plan_month_year', $monthYear)->whereIn('line_id', $query->pluck('hr_line_id')->unique())->get();
        $line_loading_plan_l_p = $line_loading_plan->groupBy(['line_id', 'po_no']);
        $line_loading_plan_l_o = $line_loading_plan->groupBy(['line_id', 'order_no']);

        $line_target_data_2 = collect($line_target_data_2)->map(function ($q) use ($line_loading_plan_l_p, $line_loading_plan_l_o) {
            $d = collect($q[0])->except(['d_p_status', 'd_p_prod_qty']);

            $style_wise_item = $q->groupBy('stl_id');
            $production_smv = 0;
            foreach ($style_wise_item as $s_item) {
                $production_smv += $s_item[0]->production_smv;
            }
            $d['production_smv'] = $production_smv / $style_wise_item->count() ?? 0;
            $status_wise_out_qty = $q->groupBy('d_p_status');
            $d['output_qty'] = isset($status_wise_out_qty['Out']) ? $status_wise_out_qty['Out']->sum('d_p_prod_qty') : null;

            $po_data = $q->groupBy('po_id');
            $plan_target_efficiency = 0;
            foreach ($po_data as $po) {
                if (isset($po[0]->po_id) && $po[0]->po_id != '') {
                    $line_loading_plan_data = $line_loading_plan_l_p[$po[0]->hr_line_id][$po[0]->po_no] ?? null;
                    if ($line_loading_plan_data == null) {
                        $line_loading_plan_data = $line_loading_plan_l_o[$po[0]->hr_line_id][$po[0]->order_code] ?? null;
                    }
                } else {
                    $line_loading_plan_data = $line_loading_plan_l_o[$po[0]->hr_line_id][$po[0]->order_code] ?? null;
                }
                $plan_target_efficiency += isset($line_loading_plan_data) ? $line_loading_plan_data->first()->plan_eff : 0;
            }

            $d['plan_target_efficiency'] = number_format((float) ($plan_target_efficiency / $po_data->count()), 2, '.', '');

            $line_data = $q->groupBy('id');
            $calcResMin = 0;
            foreach ($line_data as $l_data) {
                $calcResMin += isset($l_data[0]->man_hrs) ? collect(unserialize($l_data[0]->man_hrs))->sum('calcResMin') : 0;
            }

            if ($calcResMin == 0 && $d['total_man_hrs'] > 0) {

                $d['efficiency_percentage'] = (((float)$d['output_qty'] * (float)$d['production_smv'] / 60) / (float)$d['total_man_hrs']) * 100 ?? 0;
            } else {
                $d['efficiency_percentage'] = (collect($d['man_hrs'])->sum('calcResMin') / 60) != 0 ? ((($d['output_qty'] * $d['production_smv']) / 60) / (collect($d['man_hrs'])->sum('calcResMin') / 60)) * 100 : 0;
            }

            $d['efficiency_percentage'] = ($calcResMin / 60) != 0 ? ((($d['output_qty'] * $d['production_smv']) / 60) / ($calcResMin / 60)) * 100 : 0;
            // $d['efficiency_percentage'] = number_format((float) ($d['efficiency_percentage']), 2, '.', '');

            return $d;
        })->values();

        $data['value'] = $line_target_data_2;
        $data['unit_name'] = unit_by_id()[$unit]['hr_unit_short_name'];
        $data['start_date'] = $dates[0];
        $data['end_date'] = $dates[1];

        return $data;
    }

    public function receivable_vs_shipped_report($input)
    {
        $units = collect(unit_by_id())->whereIn('hr_unit_id', [1, 2, 3])->map(function ($q) {
            return (object)[
                'unit_id' => $q['hr_unit_id'],
                'unit_name' => $q['hr_unit_short_name']
            ];
        })->keyBy('unit_id');
        $unit = $input['units'];

        $from_date = isset($input['from_date']) ? $input['from_date'] : date('Y-m-01');
        $to_date = isset($input['to_date']) ? $input['to_date'] : date('Y-m-t');
        $target_data = DB::table('mr_purchase_order as x')
            ->join('mr_order_entry as o', 'x.mr_order_entry_order_id', 'o.order_id')
            ->join('hr_unit as hu', 'o.unit_id', '=', 'hu.hr_unit_id')
            ->selectRaw("hu.hr_unit_id,hu.hr_unit_short_name,SUM(x.po_qty) as target")
            ->whereBetween('x.po_ex_fty', [$from_date, $to_date])
            ->whereIn('hu.hr_unit_id', collect($units)->pluck('unit_id'))
            ->groupBy('hu.hr_unit_id')
            ->get()->keyBy('hr_unit_id');
        $achieved_data = DB::table('mbmcomm.export_child_po_info as po')
            ->join('mbmcomm.export_master as em', 'po.export_master_id', 'em.id')
            ->join('cm_file as cf', 'em.file_id', 'cf.id')
            ->join('hr_unit as hu', 'cf.hr_unit', 'hu.hr_unit_id')
            ->selectRaw("SUM(po.inv_qty) as achieved,hu.hr_unit_id,hu.hr_unit_short_name")
            ->whereBetween('em.ex_factory_date', [$from_date, $to_date])
            ->whereIn('hu.hr_unit_id', collect($units)->pluck('unit_id'))
            ->groupBy('hu.hr_unit_id')
            ->get()->keyBy('hr_unit_id');
        $today = isset($input['today']) ? $input['today'] : date('Y-m-d', strtotime('-1 day'));
        $achievedSingleData = DB::table('mbmcomm.export_child_po_info as po')
            ->join('mbmcomm.export_master as em', 'po.export_master_id', 'em.id')
            ->join('cm_file as cf', 'em.file_id', 'cf.id')
            ->join('hr_unit as hu', 'cf.hr_unit', 'hu.hr_unit_id')
            ->selectRaw("SUM(po.inv_qty) as achieved,hu.hr_unit_id,hu.hr_unit_short_name, em.ex_factory_date, em.buyer_id")
            // ->whereBetween('em.ex_factory_date', [$from_date, $to_date])
            ->where('em.ex_factory_date', $today)
            ->whereIn('hu.hr_unit_id', collect($unit)->pluck('unit_id'))
            ->groupBy('hu.hr_unit_id', 'em.ex_factory_date', 'em.buyer_id')
            ->get();


        $todayShipment = collect($achievedSingleData)
            // ->where('ex_factory_date', $today)
            ->groupBy('hr_unit_id', true)
            ->map(function($q){
                return collect($q)->groupBy('buyer_id', true)->map(function($b){
                    return $b->sum('achieved')??0;
                });
            });
        $shipmentData = [];
        foreach ($todayShipment as $ukey => $unitShip) {
            foreach ($unitShip as $bkey => $value) {
                $shipmentData[] = (object)[
                    'prod_unit_id' => $ukey,
                    'prod_qty' => $value,
                    'mr_operation_type_id' => 5,
                    'prod_date' => $today,
                    'buyer_id' => $bkey
                ];
            }
        }
        // dd($shipmentData);
        /*$achieved_data = collect($achievedSingleData)->groupBy('hr_unit_id', true)
            ->map(function($q){
                $p = (object)[];
                $p->achieved = $q->sum('achieved')??0;
                $p->hr_unit_id = $q->first()->hr_unit_id;
                $p->hr_unit_short_name = $q->first()->hr_unit_short_name;
                return $p;
            });*/
        return [
            "target_data" => $target_data,
            "achieved_data" => $achieved_data,
            "today_shipment" => $shipmentData,
        ];
    }

    public function buyer_wise_weekly_production_data(Request $request)
    {
        $unitPermission = auth()->user()->unit_permissions();
        $defultUnit = $request->unit_id ?? $unitPermission[0];

        if($request->type == 1)
        {
            $weekStartDate = Carbon::now()->startOfWeek(Carbon::SATURDAY)->format('Y-m-d');
            $weekEndDate = Carbon::now()->endOfWeek(Carbon::FRIDAY)->format('Y-m-d');
        }else{
            $weekStartDate = Carbon::now()->addWeek()->startOfWeek(Carbon::SATURDAY)->format('Y-m-d');
            $weekEndDate = Carbon::now()->addWeek()->endOfWeek(Carbon::FRIDAY)->format('Y-m-d');
        }

        // $purchase_orders = DB::table('mr_purchase_order as po')
        // ->join('mr_order_entry as o','po.mr_order_entry_order_id','o.order_id')
        // ->join('mr_style as s','o.mr_style_stl_id','s.stl_id')
        // ->whereBetween('po.po_ex_fty', [$weekStartDate, $weekEndDate])
        // ->where('o.unit_id', $defultUnit)
        // ->select('po.po_id','po.po_no','o.order_id','o.order_code','s.stl_id','s.stl_no','po.po_ex_fty','o.mr_buyer_b_id','po.po_qty')
        // ->get();

        // $poIds = $purchase_orders->pluck('po_id')->all();

        $getPacking = DB::table('mbm_production.pr_challan_child as pc')
        ->join('mbm_production.pr_challan_master as pm','pc.pr_challan_master_id','pm.id')
        // ->join('mr_purchase_order as po','pc.po_id','po.po_id')
        // ->join('mr_order_entry as o','po.mr_order_entry_order_id','o.order_id')
        // ->join('mr_style as s','o.mr_style_stl_id','s.stl_id')
        ->whereBetween('pm.challan_date', [$weekStartDate, $weekEndDate])
        ->where([['pm.unit_id', $defultUnit],['pm.challan_type',0]])
        // ->whereIn('pc.po_id',$poIds)
        ->selectRaw("pc.po_id,SUM(pc.shift_qty) as shift_qty")
        ->groupBy('pc.po_id')
        ->get()->keyBy('po_id');

        $getProduction = DB::table('daily_productions as dp')
            ->select('dp.po_id', 'dp.mr_operation_type_id as opr_id')
            ->selectRaw("SUM(dp.prod_qty) as total_prod_qty,CONCAT_WS('_',dp.po_id,dp.mr_operation_type_id) as po_opr")
            ->whereBetween('dp.prod_date', [$weekStartDate, $weekEndDate])
            ->where('dp.status', 'Out')
            ->where('dp.prod_unit_id', $defultUnit)
            // ->whereIn('dp.po_id',$poIds)
            ->groupBy('dp.po_id', 'dp.mr_operation_type_id')
            ->get()->keyBy('po_opr');
        $purchase_orders = DB::table('mr_purchase_order as po')
            ->join('mr_order_entry as o','po.mr_order_entry_order_id','o.order_id')
            ->join('mr_style as s','o.mr_style_stl_id','s.stl_id')
            ->whereBetween('po.po_ex_fty', [$weekStartDate, $weekEndDate])
            ->where('o.unit_id', $defultUnit)
            ->whereIn('dp.po_id',collect($getPacking)->pluck('po_id')->unique()->all())
            ->select('po.po_id','po.po_no','o.order_id','o.order_code','s.stl_id','s.stl_no','po.po_ex_fty','o.mr_buyer_b_id','po.po_qty')
            ->get();

        $buyer = buyer_by_id();
        $buyerPo = $purchase_orders->groupBy('mr_buyer_b_id');
        $data = $buyer->whereIn('b_id',collect($purchase_orders)->pluck('mr_buyer_b_id')->unique()->values()->all())->map(function ($b) use ($getProduction, $getPacking,$buyerPo) {
            $buyer          = (object)[];
            $buyer->b_id    = $b->b_id;
            $buyer->b_name  = $b->b_shortname;
            $buyer_po       = $buyerPo[$b->b_id] ?? collect();
            $buyer->pos     = collect($buyer_po)->map(function($p) use ($getProduction, $getPacking){
                $po               = (object)[];
                $po->po_no        = $p->po_no;
                $po->stl_id       = $p->stl_id;
                $po->stl_no       = $p->stl_no;
                $po->order_id     = $p->order_id;
                $po->order_code   = $p->order_code;
                $po->po_ex_fty    = date('d-M-y',strtotime($p->po_ex_fty));
                $po->po_qty       = $p->po_qty;
                $po->cutting_qty  = $getProduction[$p->po_id.'_1']->total_prod_qty ?? 0;
                $po->sewing_qty   = $getProduction[$p->po_id.'_2']->total_prod_qty ?? 0;
                $po->wash_qty     = $getProduction[$p->po_id.'_9']->total_prod_qty ?? 0;
                $po->finish_qty   = $getProduction[$p->po_id.'_3']->total_prod_qty ?? 0;
                $po->ship_qty     = $getPacking[$p->po_id]->shift_qty ?? 0;
                return $po;
            })->values();
            $buyer->total_style =$buyer->pos->pluck('stl_id')->unique()->count();
            $buyer->total_order =$buyer->pos->pluck('order_id')->unique()->count();
            $buyer->total_po =$buyer->pos->count();
            $buyer->po_qty = collect($buyer->pos)->reduce(function ($total, $item) {
                return $total + $item->po_qty;
            }, 0);
            $buyer->cutting_qty = collect($buyer->pos)->reduce(function ($total, $item) {
                return $total + $item->cutting_qty;
            }, 0);
            $buyer->sewing_qty = collect($buyer->pos)->reduce(function ($total, $item) {
                return $total + $item->sewing_qty;
            }, 0);
            $buyer->wash_qty = collect($buyer->pos)->reduce(function ($total, $item) {
                return $total + $item->wash_qty;
            }, 0);
            $buyer->finish_qty = collect($buyer->pos)->reduce(function ($total, $item) {
                return $total + $item->finish_qty;
            }, 0);
            $buyer->ship_qty = collect($buyer->pos)->reduce(function ($total, $item) {
                return $total + $item->ship_qty;
            }, 0);
            return $buyer;
        })->values();

        $weeklyData = [
            'data' => $data,
            'start'=> date('d-M-y',strtotime($weekStartDate)),
            'end'=> date('d-M-y',strtotime($weekEndDate)),
        ];
        return response()->json($weeklyData);
    }

    public function productionMonthWiseWeeklyData(Request $request)
    {
        if($request->type == 1)
        {
            $weekStartDate = Carbon::now()->startOfWeek(Carbon::SATURDAY)->format('Y-m-d');
            $weekEndDate = Carbon::now()->endOfWeek(Carbon::FRIDAY)->format('Y-m-d');
        }elseif($request->type == 2){
            $weekStartDate = Carbon::now()->addWeek()->startOfWeek(Carbon::SATURDAY)->format('Y-m-d');
            $weekEndDate = Carbon::now()->addWeek()->endOfWeek(Carbon::FRIDAY)->format('Y-m-d');
        }else{
            $weekStartDate = Carbon::now()->subWeek()->startOfWeek(Carbon::SATURDAY)->format('Y-m-d');
            $weekEndDate = Carbon::now()->subWeek()->endOfWeek(Carbon::FRIDAY)->format('Y-m-d');
        }
        $plan_data = DB::table('line_loading_plan as llp')
        ->join('mr_order_entry as o','llp.order_no','o.order_code')
        ->join('line_loading_target as llt','llp.id','llt.line_loading_id')
        ->selectRaw("llp.style_no,llp.order_no,o.order_id,o.mr_buyer_b_id as b_id,SUM(plan_target) as target_qty,o.order_delivery_date")
        ->whereBetween('llt.plan_date', [$weekStartDate, $weekEndDate])
        ->where('llp.unit_id', $request->unit_id)
        ->groupBy('o.order_id')
        ->get();
        $orderIds = collect($plan_data)->pluck('order_id')->unique()->all();
        $purchaseOrders = DB::table('mr_purchase_order as po')
        ->join('mr_material_color as mmc', 'po.clr_id', 'mmc.clr_id')
        ->whereIn('po.mr_order_entry_order_id',$orderIds)
        ->select('po.po_id','po.po_no','po.mr_order_entry_order_id as order_id','po.po_qty','mmc.clr_name','po.po_ex_fty')
        ->get();
        $poIds = $purchaseOrders->pluck('po_id')->unique()->toArray();
        $purchaseOrders = $purchaseOrders->groupBy('order_id');
        $buyers = DB::table('mr_buyer')->pluck('b_shortname','b_id')->toArray();
        $productionData = DB::table('daily_productions as dp')
        ->select('dp.po_id', 'dp.mr_operation_type_id as opr_id')
        ->selectRaw("SUM(dp.prod_qty) as total_prod_qty,CONCAT_WS('_',dp.po_id,dp.mr_operation_type_id) as po_opr")
        ->whereBetween('dp.prod_date', [$weekStartDate, $weekEndDate])
        ->where('dp.status', 'Out')
        ->where('dp.prod_unit_id', $request->unit_id)
        ->groupBy('dp.po_id', 'dp.mr_operation_type_id')
        ->get()->keyBy('po_opr');
        $shippedData = DB::table('mbm_production.pr_challan_child as pc')
        ->join('mbm_production.pr_challan_master as pm','pc.pr_challan_master_id','pm.id')
        ->whereBetween('pm.challan_date', [$weekStartDate, $weekEndDate])
        ->where([['pm.unit_id', $request->unit_id],['pm.challan_type',0]])
        ->selectRaw("pc.po_id,SUM(pc.shift_qty) as shift_qty")
        ->groupBy('pc.po_id')
        ->get()->keyBy('po_id');

        $packingData = DB::table('mbm_production.pr_po_packing as pc')
        // ->whereBetween(DB::raw("DATE_FORMAT(pc.packing_date,'%Y-%m-%d')"), [$weekStartDate, $weekEndDate])
        ->whereIn('pc.po_id',$poIds)
        ->selectRaw("pc.po_id,SUM(pc.packing_qty) as packing_qty")
        ->groupBy('pc.po_id')
        ->get()->keyBy('po_id');

        $items = [];
        foreach ($plan_data as $key => $order) {
            $items[$key] = [
                'order_id' => $order->order_id,
                'order_no' => $order->order_no,
                'order_delivery_date' => $order->order_delivery_date,
                'style_no' => $order->style_no,
                'b_name' => $buyers[$order->b_id],
                'target_qty' => $order->target_qty,
            ];
            $items[$key]['po_list'] = $purchaseOrders[$order->order_id] ?? [];
            $items[$key]['po_qty'] = 0;
            $items[$key]['cutting'] = 0;
            $items[$key]['sewing'] = 0;
            $items[$key]['wash'] = 0;
            $items[$key]['finishing'] = 0;
            $items[$key]['packing'] = 0;
            $items[$key]['shipped'] = 0;
            if(count($items[$key]['po_list']) > 0)
            {
                foreach ($items[$key]['po_list'] as $po) {
                    $po->cutting = $productionData[$po->po_id.'_1']->total_prod_qty ?? 0;
                    $po->sewing = $productionData[$po->po_id.'_2']->total_prod_qty ?? 0;
                    $po->wash = $productionData[$po->po_id.'_9']->total_prod_qty ?? 0;
                    $po->finishing = $productionData[$po->po_id.'_3']->total_prod_qty ?? 0;
                    $po->packing = $packingData[$po->po_id]->packing_qty ?? 0;
                    $po->shipped = $shippedData[$po->po_id]->shift_qty ?? 0;
                    $po->short_excess = $po->shipped > 0 ? $po->shipped-$po->po_qty : 0;
                    $po->shipped_pct = $po->shipped > 0 && $po->po_qty > 0 ? round(($po->shipped/$po->po_qty)*100) : 0;
                    $items[$key]['po_qty'] += $po->po_qty;
                    $items[$key]['cutting'] += $po->cutting;
                    $items[$key]['sewing'] += $po->sewing;
                    $items[$key]['wash'] += $po->wash;
                    $items[$key]['finishing'] += $po->finishing;
                    $items[$key]['packing'] += $po->packing;
                    $items[$key]['shipped'] += $po->shipped;
                }
            }

        }
        $data = [
            'items' => $items,
            'from_date' => $weekStartDate,
            'to_date' => $weekEndDate,
        ];
        return response()->json($data);
    }
    // public function productionMonthWiseWeeklyData(Request $request)
    // {
    //     if($request->type == 1)
    //     {
    //         $weekStartDate = Carbon::now()->startOfWeek(Carbon::SATURDAY)->format('Y-m-d');
    //         $weekEndDate = Carbon::now()->endOfWeek(Carbon::FRIDAY)->format('Y-m-d');
    //     }else{
    //         $weekStartDate = Carbon::now()->addWeek()->startOfWeek(Carbon::SATURDAY)->format('Y-m-d');
    //         $weekEndDate = Carbon::now()->addWeek()->endOfWeek(Carbon::FRIDAY)->format('Y-m-d');
    //     }
    //     $buyers = DB::table('mr_buyer')->pluck('b_shortname','b_id')->toArray();
    //     $productionData = DB::table('daily_productions as dp')
    //     ->select('dp.po_id', 'dp.mr_operation_type_id as opr_id')
    //     ->selectRaw("SUM(dp.prod_qty) as total_prod_qty,CONCAT_WS('_',dp.po_id,dp.mr_operation_type_id) as po_opr")
    //     ->whereBetween('dp.prod_date', [$weekStartDate, $weekEndDate])
    //     ->where('dp.status', 'Out')
    //     ->where('dp.prod_unit_id', $request->unit_id)
    //     ->groupBy('dp.po_id', 'dp.mr_operation_type_id')
    //     ->get()->keyBy('po_opr');

    //     $poIds = collect($productionData)->pluck('po_id')->unique()->all();

    //     $purchaseOrders = DB::table('mr_purchase_order as po')
    //     ->join('mr_order_entry as o','po.mr_order_entry_order_id','o.order_id')
    //     ->join('mr_style as s','o.mr_style_stl_id','s.stl_id')
    //     ->selectRaw("po.po_id,po.po_no,po.po_qty,po.po_ex_fty,o.order_code,s.stl_no,o.mr_buyer_b_id as b_id,po.clr_id")
    //     ->whereIn('po.po_id',$poIds)
    //     ->get();

    //     $colors = $colors = DB::table('mr_material_color')->whereIn('clr_id',collect($purchaseOrders)->pluck('clr_id')->unique()->all())
    //     ->select('clr_name','clr_id','clr_code','clr_addt_name')->get()
    //     ->keyBy('clr_id');

    //     $shippedData = DB::table('mbm_production.pr_challan_child as pc')
    //     ->join('mbm_production.pr_challan_master as pm','pc.pr_challan_master_id','pm.id')
    //     ->whereBetween('pm.challan_date', [$weekStartDate, $weekEndDate])
    //     ->where([['pm.unit_id', $request->unit_id],['pm.challan_type',0]])
    //     ->whereIn('pc.po_id',$poIds)
    //     ->selectRaw("pc.po_id,SUM(pc.shift_qty) as shift_qty")
    //     ->groupBy('pc.po_id')
    //     ->get()
    //     ->keyBy('po_id');

    //     $items = [];
    //     foreach ($purchaseOrders as $key => $po) {
    //         $clr = isset($colors[$po->clr_id]) ? $colors[$po->clr_id]->clr_name.($colors[$po->clr_id]->clr_code ? ' | '.$colors[$po->clr_id]->clr_code : '').($colors[$po->clr_id]->clr_addt_name ? ' | '.$colors[$po->clr_id]->clr_addt_name : '') : '';
    //         $items[] = [
    //             'po_no' => $po->po_no,
    //             'order_no' => $po->order_code,
    //             'style_no' => $po->stl_no,
    //             'b_name' => $buyers[$po->b_id],
    //             'clr_name' => $clr,
    //             'po_qty' => $po->po_qty,
    //             'po_ex_fty' => $po->po_ex_fty,
    //             'cutting' => $productionData[$po->po_id.'_1']->total_prod_qty ?? 0,
    //             'sewing' => $productionData[$po->po_id.'_2']->total_prod_qty ?? 0,
    //             'wash' => $productionData[$po->po_id.'_9']->total_prod_qty ?? 0,
    //             'finishing' => $productionData[$po->po_id.'_3']->total_prod_qty ?? 0,
    //             'shipped' => $shippedData[$po->po_id]->shift_qty ?? 0,
    //         ];
    //     }
    //     $data = [
    //         'items' => $items,
    //         'from_date' => $weekStartDate,
    //         'to_date' => $weekEndDate,
    //     ];
    //     return response()->json($data);
    // }
    public function productionMonthWiseBuyerProductionData(Request $request)
    {
        return response()->json($this->productionData(1,$request));
    }

    public function shipmentDateWiseBuyerProductionData(Request $request)
    {
        return response()->json($this->productionData(2,$request));
    }

    private function purchaseOrders($type,$unit_id,$request)
    {
        $buyer_id = $request->b_id;
        $orders = [];
        if(in_array($type,[1,3]))
        {
            $from_date = date('Y-m-01',strtotime($request->production_month));
            $to_date = date('Y-m-t',strtotime($from_date));

            $purchase_orders = DB::table('mr_order_entry as o')
            ->leftJoin('mr_purchase_order as po','o.order_id','po.mr_order_entry_order_id')
            ->where([['o.order_month', (int) date('m',strtotime($request->production_month))],
            ['o.order_year', (int) date('Y',strtotime($request->production_month))]])
            // ->where('o.prod_unit', $unit_id)
            ->when($buyer_id != 0,function($q) use ($buyer_id){
                $q->where('o.mr_buyer_b_id',$buyer_id);
            })
            ->where('o.order_qty','>',0)
            ->select('po.po_id','po.po_no','o.mr_buyer_b_id','po.po_qty','o.order_id','o.order_code','o.order_qty','o.unit_id',
            'o.prod_unit','o.mr_style_stl_id as stl_id','po.clr_id','po.po_delivery_country as cnt_id','po.po_ex_fty','o.order_delivery_date')
            ->get();


        }else{
            $from_date = $request->from_date;
            $to_date = $request->to_date;
            $purchase_orders = DB::table('mr_purchase_order as po')
            ->leftJoin('mr_order_entry as o','po.mr_order_entry_order_id','o.order_id')
            ->whereBetween('po.po_ex_fty', [$from_date, $to_date])
            ->where('o.unit_id', $unit_id)
            ->when($buyer_id != 0,function($q) use ($buyer_id){
                $q->where('o.mr_buyer_b_id',$buyer_id);
            })
            ->select('po.po_id','po.po_no','o.mr_buyer_b_id','po.po_qty','o.order_id',
            'o.order_code','o.order_qty','o.mr_style_stl_id as stl_id','po.clr_id',
            'po.po_delivery_country as cnt_id','po.po_ex_fty','o.order_delivery_date')
            ->get();
        }
        return ['from_date'=>$from_date,'to_date'=>$to_date,'purchase_orders'=>$purchase_orders];
    }

    public function productionData($type,$request)
    {
        $unit_id = $request->unit_id;
        $purchaseData = $this->purchaseOrders($type,$unit_id,$request);
        $from_date = $purchaseData['from_date'];
        $to_date = $purchaseData['to_date'];
        $purchase_orders = $purchaseData['purchase_orders'];
        $poIds = $purchase_orders->pluck('po_id')->filter()->all();

        $getPacking = DB::table('mbm_production.pr_challan_child as pc')
            ->join('mbm_production.pr_challan_master as pm','pc.pr_challan_master_id','pm.id')
            ->join('mr_purchase_order as po','pc.po_id','po.po_id')
            ->join('mr_order_entry as o','po.mr_order_entry_order_id','o.order_id')
            ->whereBetween('pm.challan_date', [$from_date, $to_date])
            ->where([['pm.unit_id', $unit_id],['pm.challan_type',0]])
            // ->whereIn('pc.po_id',$poIds)
            ->selectRaw("o.mr_buyer_b_id,SUM(pc.shift_qty) as ship_qty")
            ->groupBy('o.mr_buyer_b_id')
            ->get()
            ->pluck('ship_qty', 'mr_buyer_b_id');
        // dd($getPacking);

        $planData = [];
        $orderPullPoData  = [];
        if($type == 1)
        {
            $getProduction = DB::table('daily_productions as dp')
            ->selectRaw("SUM(dp.prod_qty) as total_prod_qty, (CASE WHEN dp.os_order_id IS NOT NULL THEN 186 ELSE o.mr_buyer_b_id END) as mr_buyer_b_id,dp.po_id,
             CONCAT_WS('_', (CASE WHEN dp.os_order_id IS NOT NULL THEN 186 ELSE o.mr_buyer_b_id END), dp.mr_operation_type_id) as buyer_opr")
            ->leftJoin('mr_order_entry as o', 'dp.order_id', 'o.order_id')
            ->leftJoin('mbm_os.os_orders as os', 'dp.os_order_id', 'os.id')
            ->whereBetween('dp.prod_date', [$from_date, $to_date])
            ->where('dp.status', 'Out')
            ->where('dp.prod_unit_id', $unit_id)
            ->groupBy(DB::raw("CASE WHEN dp.os_order_id IS NOT NULL THEN 186 ELSE o.mr_buyer_b_id END"), 'dp.mr_operation_type_id')
            ->get()
            ->keyBy('buyer_opr');

            $planData = DB::table('line_loading_plan as llp')
            ->join('mr_order_entry as o','llp.order_no','o.order_code')
            ->join('line_loading_target as llt','llp.id','llt.line_loading_id')
            ->selectRaw("o.order_id,o.mr_buyer_b_id as b_id,plan_target")
            ->whereBetween('llt.plan_date', [$from_date, $to_date])
            ->where('llp.unit_id', $unit_id)
            ->get();

            $planOrderIds = $planData->pluck('order_id')->unique()->values()->toArray();

            $outsidePlanPacking = DB::table('mbm_production.pr_challan_child as pc')
            ->join('mbm_production.pr_challan_master as pm','pc.pr_challan_master_id','pm.id')
            ->join('mr_purchase_order as po','pc.po_id','po.po_id')
            ->join('mr_order_entry as o','po.mr_order_entry_order_id','o.order_id')
            ->whereBetween('pm.challan_date', [$from_date, $to_date])
            ->where([['pm.unit_id', $unit_id],['pm.challan_type',0]])
            ->whereNotIn('po.mr_order_entry_order_id',$planOrderIds)
            ->selectRaw("o.mr_buyer_b_id,SUM(pc.shift_qty) as ship_qty")
            ->groupBy('o.mr_buyer_b_id')
            ->get()
            ->pluck('ship_qty', 'mr_buyer_b_id');

            $outsidePlanProduction = DB::table('daily_productions as dp')
            ->selectRaw("SUM(dp.prod_qty) as total_prod_qty, (CASE WHEN dp.os_order_id IS NOT NULL THEN 186 ELSE o.mr_buyer_b_id END) as mr_buyer_b_id,dp.po_id,
             CONCAT_WS('_', (CASE WHEN dp.os_order_id IS NOT NULL THEN 186 ELSE o.mr_buyer_b_id END), dp.mr_operation_type_id) as buyer_opr")
            ->leftJoin('mr_order_entry as o', 'dp.order_id', 'o.order_id')
            ->leftJoin('mbm_os.os_orders as os', 'dp.os_order_id', 'os.id')
            ->whereBetween('dp.prod_date', [$from_date, $to_date])
            ->whereNotIn('dp.order_id',$planOrderIds)
            ->where('dp.status', 'Out')
            ->where('dp.prod_unit_id', $unit_id)
            ->groupBy(DB::raw("CASE WHEN dp.os_order_id IS NOT NULL THEN 186 ELSE o.mr_buyer_b_id END"), 'dp.mr_operation_type_id')
            ->get()
            ->keyBy('buyer_opr');


            $planOrderPoData = DB::table('mr_purchase_order as po')
            ->join('mr_order_entry as o','po.mr_order_entry_order_id','o.order_id')
            ->whereIn('po.mr_order_entry_order_id',collect($planData)->pluck('order_id')->unique()->all())
            ->where([['o.order_month','<>',  (int) date('m',strtotime($request->production_month))]])
            ->selectRaw("po.po_id,po.po_no,po.po_ex_fty,po.po_qty,o.order_id,o.mr_buyer_b_id as b_id,o.order_month,o.order_year")
            ->get();

            $planOrderPoIds = collect($planOrderPoData)->pluck('po_id')->all();
            $getMonthProduction = DB::table('daily_productions as dp')
            ->whereBetween('dp.prod_date', [$from_date, $to_date])
            ->where('dp.status', 'Out')
            ->where('dp.prod_unit_id', $unit_id)
            ->distinct()
            ->pluck('po_id')
            ->toArray();

            $planPoIdsNotExistInOrderMonthPoIds = array_diff($planOrderPoIds,$getMonthProduction);
            $orderPullPoData = collect($planOrderPoData)
            ->whereIn('po_id',array_values($planPoIdsNotExistInOrderMonthPoIds))
            ->groupBy('b_id')
            ->map(function($q){
                return $q->sum('po_qty');
            });

            $planData = collect($planData)->groupBy('b_id')->map(function($q){
                return $q->sum('plan_target');
            });
        }else{
            $getProduction = DB::table('daily_productions as dp')
            ->selectRaw("SUM(dp.prod_qty) as total_prod_qty, (CASE WHEN dp.os_order_id IS NOT NULL THEN 186 ELSE o.mr_buyer_b_id END) as mr_buyer_b_id,dp.po_id,
             CONCAT_WS('_',(CASE WHEN dp.os_order_id IS NOT NULL THEN 186 ELSE o.mr_buyer_b_id END), dp.mr_operation_type_id) as buyer_opr")
            ->leftJoin('mr_order_entry as o', 'dp.order_id', 'o.order_id')
            // ->whereBetween('dp.prod_date', [$from_date, $to_date])
            ->where('dp.status', 'Out')
            ->where('dp.prod_unit_id', $unit_id)
            ->whereIn('dp.po_id',$poIds)
            ->groupBy(DB::raw("CASE WHEN dp.os_order_id IS NOT NULL THEN 186 ELSE o.mr_buyer_b_id END"), 'dp.mr_operation_type_id')
            ->get()
            ->keyBy('buyer_opr');
        }

        $buyer = buyer_by_id();

        if($type == 1)
        {
            $buyerPo = $purchase_orders->where('prod_unit',$unit_id)->groupBy('mr_buyer_b_id')->map(function($q){
                return $q->groupBy('order_id')->map(function($o){
                    $orderQty = $o->first()->order_qty;
                    $poQty = $o->sum('po_qty');
                    return $orderQty != $poQty ? $orderQty : $poQty;
                })->sum();
                // return $q->whereNotNull('po_id')->sum('po_qty') + $q->whereNull('po_id')->sum('order_qty');
            });
            $buyerPoContractQty = $purchase_orders->where('unit_id',$unit_id)->groupBy('mr_buyer_b_id')->map(function($q){
                return $q->groupBy('order_id')->map(function($o){
                    $orderQty = $o->first()->order_qty;
                    $poQty = $o->sum('po_qty');
                    return $orderQty != $poQty ? $orderQty : $poQty;
                })->sum();
                // return $q->whereNotNull('po_id')->sum('po_qty') + $q->whereNull('po_id')->sum('order_qty');
            });
            // dd($buyerPoContractQty);
            return $buyer->map(function ($b) use ($type,$getProduction, $getPacking,$buyerPo, $planData,$orderPullPoData,$buyerPoContractQty,$outsidePlanProduction,$outsidePlanPacking) {
                $buyer = (object)[];
                $buyer->b_id                  = $b->b_id;
                $buyer->b_name                = $b->b_shortname;
                $buyer->contract_qty          = $buyerPoContractQty[$b->b_id] ?? 0;
                $buyer->po_qty                = $buyerPo[$b->b_id] ?? 0;
                $buyer->cutting               = $getProduction[$b->b_id.'_1']->total_prod_qty ?? 0; //1=Cutting
                $buyer->sewing                = $getProduction[$b->b_id.'_2']->total_prod_qty ?? 0; //2=Sewing
                $buyer->washing               = $getProduction[$b->b_id.'_9']->total_prod_qty ?? 0; //3=Washing
                $buyer->finishing             = $getProduction[$b->b_id.'_3']->total_prod_qty ?? 0; //3=Finishing
                $buyer->other_month_cutting   = $outsidePlanProduction[$b->b_id.'_1']->total_prod_qty ?? 0; //1=Cutting
                $buyer->other_month_sewing    = $outsidePlanProduction[$b->b_id.'_2']->total_prod_qty ?? 0; //2=Sewing
                $buyer->other_month_washing   = $outsidePlanProduction[$b->b_id.'_9']->total_prod_qty ?? 0; //3=Washing
                $buyer->other_month_finishing = $outsidePlanProduction[$b->b_id.'_3']->total_prod_qty ?? 0; //3=Finishing
                $buyer->shipment              = $getPacking[$b->b_id] ?? 0;
                $buyer->other_month_shipment  = $outsidePlanPacking[$b->b_id] ?? 0;
                $buyer->plan_qty              = $planData[$b->b_id] ?? 0;
                $buyer->order_pull_qty        = $orderPullPoData[$b->b_id] ?? 0;
                $buyer->check_production      = $buyer->cutting + $buyer->sewing + $buyer->washing + $buyer->finishing;

                // $buyer->order_pull_qty = isset($notDesiredMonthProduction[$b->b_id]) ? collect($notDesiredMonthProduction[$b->b_id])->sum('total_order_pull_qty') : 0;
                $buyer->gsl_plan = 0;
                if($b->b_id==186)
               {
                    if($buyer->cutting > $buyer->sewing && $buyer->cutting > $buyer->finishing)
                    {
                        $buyer->gsl_plan = $buyer->cutting;
                    }elseif ($buyer->sewing > $buyer->cutting && $buyer->sewing > $buyer->finishing) {
                         $buyer->gsl_plan = $buyer->sewing;
                    }else{
                        $buyer->gsl_plan = $buyer->finishing;
                    }
               }
                if($type == 1)
                {
                    return ($buyer->cutting + $buyer->sewing + $buyer->washing + $buyer->finishing + $buyer->shipment + $buyer->order_pull_qty + $buyer->plan_qty + $buyer->po_qty) > 0 ? $buyer : null;
                }else{
                    return ($buyer->cutting + $buyer->sewing + $buyer->washing + $buyer->finishing + $buyer->shipment + $buyer->po_qty) > 0 ? $buyer : null;
                }

            })->filter()->values();
        }else{
            $buyerPo = $purchase_orders->groupBy('mr_buyer_b_id')->map(function($q){
                return $q->whereNotNull('po_id')->sum('po_qty') + $q->whereNull('po_id')->sum('order_qty');
            });
            return $buyer->map(function ($b) use ($type,$getProduction, $getPacking,$buyerPo, $planData,$orderPullPoData) {
                $buyer = (object)[];
                $buyer->b_id = $b->b_id;
                $buyer->b_name = $b->b_shortname;
                $buyer->po_qty = $buyerPo[$b->b_id] ?? 0;
                $buyer->cutting = $getProduction[$b->b_id.'_1']->total_prod_qty ?? 0; //1=Cutting
                $buyer->sewing = $getProduction[$b->b_id.'_2']->total_prod_qty ?? 0; //2=Sewing
                $buyer->washing = $getProduction[$b->b_id.'_9']->total_prod_qty ?? 0; //3=Washing
                $buyer->finishing = $getProduction[$b->b_id.'_3']->total_prod_qty ?? 0; //3=Finishing
                $buyer->shipment = $getPacking[$b->b_id] ?? 0;
                $buyer->plan_qty =  $planData[$b->b_id] ?? 0;
                $buyer->order_pull_qty =  $orderPullPoData[$b->b_id] ?? 0;
                $buyer->check_production = $buyer->cutting + $buyer->sewing + $buyer->washing + $buyer->finishing;
                // $buyer->order_pull_qty = isset($notDesiredMonthProduction[$b->b_id]) ? collect($notDesiredMonthProduction[$b->b_id])->sum('total_order_pull_qty') : 0;
                if($type == 1)
                {
                    return ($buyer->cutting + $buyer->sewing + $buyer->washing + $buyer->finishing + $buyer->shipment + $buyer->order_pull_qty + $buyer->plan_qty + $buyer->po_qty) > 0 ? $buyer : null;
                }else{
                    return ($buyer->cutting + $buyer->sewing + $buyer->washing + $buyer->finishing + $buyer->shipment + $buyer->po_qty) > 0 ? $buyer : null;
                }

            })->filter()->values();
        }



    }

    public function productionDetailsData(Request $request)
    {
        $unit_id = $request->unit_id;
        $type = $request->type;
        $buyer_id = $request->b_id;
        $purchaseData = $this->purchaseOrders($type,$unit_id,$request);

        $from_date = $purchaseData['from_date'];
        $to_date = $purchaseData['to_date'];

        $purchase_orders = $purchaseData['purchase_orders'];
        $poIds = $purchase_orders->pluck('po_id')->all();
        $orderIds = [];

        if($type == 3)
        {
            $planData = DB::table('line_loading_plan as llp')
            ->join('mr_order_entry as o','llp.order_no','o.order_code')
            ->join('line_loading_target as llt','llp.id','llt.line_loading_id')
            ->selectRaw("llp.style_no,llp.order_no,o.order_id,o.mr_buyer_b_id as b_id,SUM(plan_target) as target_qty,
            o.order_delivery_date,o.order_month,o.order_year,o.order_qty")
            ->whereBetween('llt.plan_date', [$from_date, $to_date])
            ->where('llp.unit_id', $unit_id)
            ->when($buyer_id != 0,function($q) use ($buyer_id){
                $q->where('o.mr_buyer_b_id',$buyer_id);
            })
            ->groupBy('o.order_id')
            ->get();
            $orderIds = collect($planData)->pluck('order_id')->unique()->values()->toArray();
        }

        if ($request->opr_id == 5) {
            $query = DB::table('mbm_production.pr_challan_child as pc')
            ->join('mbm_production.pr_challan_master as pm','pc.pr_challan_master_id','pm.id')
            ->join('mr_purchase_order as po','pc.po_id','po.po_id')
            ->join('mr_order_entry as o','po.mr_order_entry_order_id','o.order_id')
            ->join('mr_style as s','o.mr_style_stl_id','s.stl_id')
            ->leftJoin('mr_buyer as byr', 'o.mr_buyer_b_id', 'byr.b_id')
            ->leftJoin('mr_material_color as mmc', 'po.clr_id', 'mmc.clr_id')
            ->whereBetween('pm.challan_date', [$from_date, $to_date])
            ->where([['pm.unit_id', $unit_id],['pm.challan_type',0]])
            ->when(count($orderIds) > 0,function($q) use ($orderIds){
                    $q->whereNotIn('o.order_id',$orderIds);
                })
            ->when($buyer_id != 0,function($q) use ($buyer_id){
                $q->where('o.mr_buyer_b_id',$buyer_id);
            })
            ->select('po.po_no', 'po.po_qty', 'po.po_ex_fty', 'pc.shift_qty as qty',
            'mmc.clr_name', 'byr.b_shortname', 'o.order_code', 's.stl_no');


            if ($request->b_id != 0) {
                $query->where('o.mr_buyer_b_id', $request->b_id);
            }
            $data = [
                "total_qty" => $query->sum('shift_qty'),
                "items" =>  $query->get(),
                'operation' => 'Shipment'
            ];
        }elseif ($request->opr_id == 0 || $request->opr_id == 22) {
            if($type == 1)
            {
                $productionPoData = $request->opr_id == 22 ? collect($purchase_orders)->where('unit_id',$unit_id) : collect($purchase_orders)->where('prod_unit',$unit_id);
                $styles = DB::table('mr_style')->whereIn('stl_id',collect($productionPoData)->pluck('stl_id')->unique()->all())->pluck('stl_no','stl_id')->toArray();
                $colors = DB::table('mr_material_color')->whereIn('clr_id',collect($productionPoData)->pluck('clr_id')->filter()->unique()->all())->pluck('clr_name','clr_id')->toArray();
                $buyers = DB::table('mr_buyer')->whereIn('b_id',collect($productionPoData)->pluck('mr_buyer_b_id')->filter()->unique()->all())->pluck('b_shortname','b_id')->toArray();

                $query = $productionPoData->groupBy('order_id')->map(function($o) use ($styles,$colors,$buyers){
                    $order = $o->first();
                    $orderQty = $order->order_qty;
                    $poQty = $o->sum('po_qty');
                    if($orderQty == $poQty)
                    {
                        return $o->map(function($q) use ($styles,$colors,$buyers){
                            $q->stl_no = $styles[$q->stl_id] ?? null;
                            $q->clr_name = $colors[$q->clr_id] ?? null;
                            // $q->po_ex_fty = $q->po_ex_fty ?? $q->order_delivery_date;
                            $q->b_shortname = $buyers[$q->mr_buyer_b_id] ?? null;

                            return $q;
                        })->values();
                    }else{
                        $order->po_id =  null;
                        $order->po_no =  null;
                        $order->mr_buyer_b_id =  68;
                        $order->po_qty = $order->order_qty;
                        $order->order_id =  8452;
                        $order->order_code =  "24H2LEV239";
                        $order->order_qty =  1700;
                        $order->unit_id =  2;
                        $order->prod_unit =  2;
                        $order->stl_id =  4137;
                        $order->clr_id =  null;
                        $order->cnt_id =  null;
                        $order->po_ex_fty =  null;
                        $order->stl_no = $styles[$order->stl_id] ?? null;
                        $order->clr_name = null;
                        $order->b_shortname = $buyers[$order->mr_buyer_b_id] ?? null;
                        $order->order_delivery_date =  "2024-08-15";
                        return $order;
                    }
                })->flatten(1);

                // $query = $productionPoData->map(function($q) use ($styles,$colors,$buyers){
                //     $q->stl_no = $styles[$q->stl_id] ?? null;
                //     $q->clr_name = $colors[$q->clr_id] ?? null;
                //     // $q->po_ex_fty = $q->po_ex_fty ?? $q->order_delivery_date;
                //     $q->b_shortname = $buyers[$q->mr_buyer_b_id] ?? null;
                //     $q->po_qty = $q->po_qty ?? $q->order_qty;
                //     return $q;
                // })->values();
                $data = [
                    "total_qty" => $query->sum('po_qty'),
                    "items" => $query,
                    'operation' => 'PO'
                ];
            }else{
                $query = DB::table('mr_purchase_order as po')
                    ->select('o.order_code', 'po.po_no', 'po.po_qty', 'po.po_qty as qty', 'po.po_ex_fty', 's.stl_no', 'mmc.clr_name','b.b_shortname')
                    ->join('mr_order_entry as o', 'po.mr_order_entry_order_id', 'o.order_id')
                    ->join('mr_style as s', 'o.mr_style_stl_id', 's.stl_id')
                    ->join('mr_buyer as b', 'o.mr_buyer_b_id', 'b.b_id')
                    ->leftJoin('mr_material_color as mmc', 'po.clr_id', '=', 'mmc.clr_id')
                    ->whereIn('po.po_id',$poIds);
                $data = [
                        "total_qty" => $query->sum('po_qty'),
                        "items" => $query->get(),
                        'operation' => 'PO'
                    ];
            }



        }elseif ($request->opr_id == 20) {
            $planData = DB::table('line_loading_plan as llp')
            ->join('mr_order_entry as o','llp.order_no','o.order_code')
            ->join('line_loading_target as llt','llp.id','llt.line_loading_id')
            ->selectRaw("o.order_id,o.mr_buyer_b_id as b_id,plan_target")
            ->whereBetween('llt.plan_date', [$from_date, $to_date])
            ->where('llp.unit_id', $unit_id)
            ->when($request->b_id != 0,function($q) use ($request){
                    $q->where('o.mr_buyer_b_id', $request->b_id);
            })
            ->get();

            $planOrderPoData = DB::table('mr_purchase_order as po')
            ->join('mr_order_entry as o','po.mr_order_entry_order_id','o.order_id')
            ->join('mr_style as stl', 'o.mr_style_stl_id', '=', 'stl.stl_id')
            ->join('mr_buyer as byr', 'o.mr_buyer_b_id', '=', 'byr.b_id')
            ->join('mr_material_color as mmc', 'po.clr_id', '=', 'mmc.clr_id')
            ->whereIn('po.mr_order_entry_order_id',collect($planData)->pluck('order_id')->unique()->all())
            ->when($request->b_id != 0,function($q) use ($request){
                $q->where('o.mr_buyer_b_id', $request->b_id);
            })
            ->where('o.order_month','<>', (int) date('m',strtotime($request->production_month)))
            ->selectRaw("po.po_qty,po.po_id, o.mr_buyer_b_id,o.order_month,
            o.order_year,po.po_ex_fty,po.po_no,o.order_code,stl.stl_no,mmc.clr_name,byr.b_shortname")
            ->get();

            $planOrderPoIds = collect($planOrderPoData)->pluck('po_id')->all();
            $getMonthProduction = DB::table('daily_productions as dp')
            ->whereBetween('dp.prod_date', [$from_date, $to_date])
            ->where('dp.status', 'Out')
            ->where('dp.prod_unit_id', $unit_id)
            ->distinct()
            ->pluck('po_id')->toArray();

            $planPoIdsNotExistInOrderMonthPoIds = array_diff($planOrderPoIds,$getMonthProduction);
            // $planPoIdsNotExistInOrderMonthPoIds = collect($planOrderPoData)->pluck('po_id')->all();

            $orderPullPoData = collect($planOrderPoData)
            ->whereIn('po_id',array_values($planPoIdsNotExistInOrderMonthPoIds));

            $notDesiredMonthProduction = collect(DB::table('daily_productions as dp')
                    ->select('dp.po_id','dp.mr_operation_type_id','po.po_no', 'po.po_qty',
                     'po.po_ex_fty', 'o.order_code', 'dp.prod_qty','stl.stl_no',
                      'mmc.clr_name', 'byr.b_shortname','o.order_month','o.order_year',DB::raw("CONCAT_WS('_', dp.po_id, dp.mr_operation_type_id) as po_opr"))
                    ->leftJoin('mr_purchase_order as po', 'dp.po_id', 'po.po_id')
                    ->leftJoin('mr_order_entry as o', 'dp.order_id', 'o.order_id')
                    ->leftJoin('mr_style as stl', 'dp.stl_id', '=', 'stl.stl_id')
                    ->leftJoin('mr_buyer as byr', 'o.mr_buyer_b_id', '=', 'byr.b_id')
                    ->leftJoin('mr_material_color as mmc', 'dp.clr_id', '=', 'mmc.clr_id')
                    ->whereBetween('dp.prod_date', [$from_date, $to_date])
                    ->where([['dp.status', 'Out'],['dp.prod_unit_id', $unit_id]])
                    ->whereIn('dp.po_id',$planPoIdsNotExistInOrderMonthPoIds)
                    ->get())->groupBy('po_opr');

            $shipped_qty = DB::table('mbm_production.pr_challan_child as pc')
            ->join('mbm_production.pr_challan_master as pm','pc.pr_challan_master_id','pm.id')
            ->whereBetween('pm.challan_date', [$from_date, $to_date])
            ->where([['pm.unit_id', $unit_id],['pm.challan_type',0]])
            ->whereIn('pc.po_id',$planPoIdsNotExistInOrderMonthPoIds)
            ->selectRaw("pc.po_id,SUM(pc.shift_qty) as shift_qty")
            ->groupBy('pc.po_id')
            ->get()->keyBy('po_id');

            $query = collect($orderPullPoData)->groupBy('po_id')->map(function($q) use ($notDesiredMonthProduction,$shipped_qty){
                $po = $q->first();
                $po->cutting = isset($notDesiredMonthProduction[$po->po_id.'_1']) ? $notDesiredMonthProduction[$po->po_id.'_1']->sum('prod_qty') : 0;
                $po->sewing = isset($notDesiredMonthProduction[$po->po_id.'_2']) ? $notDesiredMonthProduction[$po->po_id.'_2']->sum('prod_qty') : 0;
                $po->wash = isset($notDesiredMonthProduction[$po->po_id.'_9']) ? $notDesiredMonthProduction[$po->po_id.'_9']->sum('prod_qty') : 0;
                $po->finishing = isset($notDesiredMonthProduction[$po->po_id.'_3']) ? $notDesiredMonthProduction[$po->po_id.'_3']->sum('prod_qty') : 0;
                $po->shipped = $shipped_qty[$po->po_id]->shift_qty ?? 0;
                unset($po->mr_operation_type_id);
                return $po;
            });
            // dd($query);
            $data = [
                "items" => $query->values(),
                'operation' => 'Order Pull'
            ];


        }elseif ($request->opr_id == 21) {
            $planData = DB::table('line_loading_plan as llp')
            ->join('mr_order_entry as o','llp.order_no','o.order_code')
            ->join('line_loading_target as llt','llp.id','llt.line_loading_id')
            ->selectRaw("llp.style_no,llp.order_no,o.order_id,o.mr_buyer_b_id as b_id,SUM(plan_target) as target_qty,
            o.order_delivery_date,o.order_month,o.order_year,o.order_qty")
            ->whereBetween('llt.plan_date', [$from_date, $to_date])
            ->where('llp.unit_id', $unit_id)
            ->when($buyer_id != 0,function($q) use ($buyer_id){
                $q->where('o.mr_buyer_b_id',$buyer_id);
            })
            ->groupBy('o.order_id')
            ->get();

            $orderIds = collect($planData)->pluck('order_id')->unique()->all();
            $purchaseOrders = DB::table('mr_purchase_order as po')
            ->join('mr_material_color as mmc', 'po.clr_id', 'mmc.clr_id')
            ->whereIn('po.mr_order_entry_order_id',$orderIds)
            ->select('po.po_id','po.po_no','po.mr_order_entry_order_id as order_id','po.po_qty','mmc.clr_name','po.po_ex_fty')
            ->get();
            $poIds = $purchaseOrders->pluck('po_id')->all();
            $purchaseOrders = $purchaseOrders->groupBy('order_id');

            $buyers = DB::table('mr_buyer')->pluck('b_shortname','b_id')->toArray();
            $productionData = DB::table('daily_productions as dp')
            ->select('dp.po_id', 'dp.mr_operation_type_id as opr_id')
            ->selectRaw("SUM(dp.prod_qty) as total_prod_qty,CONCAT_WS('_',dp.po_id,dp.mr_operation_type_id) as po_opr")
            ->whereBetween('dp.prod_date', [$from_date, $to_date])
            ->where('dp.status', 'Out')
            ->whereIn('dp.po_id', $poIds)
            ->where('dp.prod_unit_id', $request->unit_id)
            ->groupBy('dp.po_id', 'dp.mr_operation_type_id')
            ->get()->keyBy('po_opr');
            $shippedData = DB::table('mbm_production.pr_challan_child as pc')
            ->join('mbm_production.pr_challan_master as pm','pc.pr_challan_master_id','pm.id')
            ->whereBetween('pm.challan_date', [$from_date, $to_date])
            ->where([['pm.unit_id', $request->unit_id],['pm.challan_type',0]])
            ->whereIn('pc.po_id', $poIds)
            ->selectRaw("pc.po_id,SUM(pc.shift_qty) as shift_qty")
            ->groupBy('pc.po_id')
            ->get()->keyBy('po_id');

            $packingData = DB::table('mbm_production.pr_po_packing as pc')
            ->whereIn('pc.po_id',$poIds)
            ->selectRaw("pc.po_id,SUM(pc.packing_qty) as packing_qty")
            ->groupBy('pc.po_id')
            ->get()->keyBy('po_id');

            $items = [];
            foreach ($planData as $key => $order) {
                $items[$key] = [
                    'order_id' => $order->order_id,
                    'order_no' => $order->order_no,
                    'order_delivery_date' => $order->order_delivery_date,
                    'style_no' => $order->style_no,
                    'order_month' => $order->order_month,
                    'order_year' => $order->order_year,
                    'order_qty' => $order->order_qty,
                    'b_name' => $buyers[$order->b_id],
                    'target_qty' => $order->target_qty,
                ];
                $items[$key]['po_list'] = $purchaseOrders[$order->order_id] ?? [];
                $items[$key]['po_qty'] = 0;
                $items[$key]['cutting'] = 0;
                $items[$key]['sewing'] = 0;
                $items[$key]['wash'] = 0;
                $items[$key]['finishing'] = 0;
                $items[$key]['packing'] = 0;
                $items[$key]['shipped'] = 0;
                if(count($items[$key]['po_list']) > 0)
                {
                    foreach ($items[$key]['po_list'] as $po) {
                        $po->cutting = $productionData[$po->po_id.'_1']->total_prod_qty ?? 0;
                        $po->sewing = $productionData[$po->po_id.'_2']->total_prod_qty ?? 0;
                        $po->wash = $productionData[$po->po_id.'_9']->total_prod_qty ?? 0;
                        $po->finishing = $productionData[$po->po_id.'_3']->total_prod_qty ?? 0;
                        $po->packing = $packingData[$po->po_id]->packing_qty ?? 0;
                        $po->shipped = $shippedData[$po->po_id]->shift_qty ?? 0;
                        $po->short_excess = $po->shipped-$po->po_qty;
                        $po->shipped_pct = $po->shipped > 0 && $po->po_qty > 0 ? round(($po->shipped/$po->po_qty)*100) : 0;
                        $items[$key]['po_qty'] += $po->po_qty;
                        $items[$key]['cutting'] += $po->cutting;
                        $items[$key]['sewing'] += $po->sewing;
                        $items[$key]['wash'] += $po->wash;
                        $items[$key]['finishing'] += $po->finishing;
                        $items[$key]['packing'] += $po->packing;
                        $items[$key]['shipped'] += $po->shipped;
                    }
                }
            }
            $data = [
                'items' => $items,
                'operation' => 'Plan',
            ];
        }else {


            $query = DB::table('daily_productions as dp')
                ->select('po.po_no', 'po.po_qty', 'po.po_ex_fty',DB::raw("COALESCE(os.os_order_code,o.order_code) as order_code"),
                 'dp.prod_qty as qty', 'hl.hr_line_name',DB::raw("COALESCE(os.style,stl.stl_no) as stl_no"),
                 'mmc.clr_name', DB::raw("(CASE WHEN dp.os_order_id IS NOT NULL THEN 'GSL' ELSE byr.b_shortname END) as b_shortname"))
                ->leftJoin('mr_order_entry as o', 'dp.order_id', 'o.order_id')
                ->leftJoin('mbm_os.os_orders as os', 'dp.os_order_id', 'os.id')
                ->leftJoin('pt_sewing_daily_line_targets as pt', 'pt.id', '=', 'dp.pt_daily_line_target_id')
                ->leftJoin('mr_purchase_order as po', 'dp.po_id', '=', 'po.po_id')
                ->leftJoin('hr_line as hl', 'pt.hr_line_id', '=', 'hl.hr_line_id')
                ->leftJoin('mr_style as stl', 'dp.stl_id', '=', 'stl.stl_id')
                ->leftJoin('mr_buyer as byr', 'o.mr_buyer_b_id', '=', 'byr.b_id')
                ->leftJoin('mr_material_color as mmc', 'dp.clr_id', '=', 'mmc.clr_id')
                ->where('dp.status', 'Out')
                ->where('dp.prod_qty','>', 0)
                ->where('dp.prod_unit_id', $unit_id)
                ->where('dp.mr_operation_type_id', $request->opr_id)
                ->when(count($orderIds) > 0,function($q) use ($orderIds){
                    $q->whereNotIn('dp.order_id',$orderIds);
                })
                ->when($buyer_id != 0,function($q) use ($buyer_id){
                    if($buyer_id == 186)
                    {
                        $q->where('os.buyer_id', 186)->whereNotNull('dp.os_order_id');
                    }else{
                        $q->where('o.mr_buyer_b_id', $buyer_id)->whereNull('dp.os_order_id');
                    }
                    // $q->where('o.mr_buyer_b_id',$buyer_id);
                })
                ->when($type == 1 || $type == 3,function($q) use ($from_date, $to_date){
                    $q->whereBetween('dp.prod_date', [$from_date, $to_date]);
                })
                ->when($type == 2,function($q) use ($poIds){
                    $q->whereIn('dp.po_id',$poIds);
                });


            $operation = [
                1 => 'Cutting',
                2 => 'Sewing',
                9 => 'Wash',
                3 => 'Finishing',
            ];
            $data = [
                "total_qty" => $query->sum('prod_qty'),
                "items" => $query->get(),
                'operation' => $operation[ $request->opr_id]
            ];
        }
        return response()->json($data);
    }

    public function otDetails(Request $request)
    {
        $data['type'] = 'error';
        try {
            $tableName = [];
            $unitName = strtolower($request->unit_name);
            $getUnit = unit_by_id();
            $unitData = collect($getUnit)->pluck('hr_unit_id', 'hr_unit_short_name')->toArray();
            //
            if($unitName != 'all'){
                $unitId = $unitData[$request->unit_name]??1;
                $tableName[$unitId] = 'hr_attendance_'.$unitName;
            }else{
                if(in_array(1, $unitData)){
                    $tableName[1] = 'hr_attendance_mbm';
                }
                if(in_array(2, $unitData)){
                    $tableName[2] = 'hr_attendance_ceil';
                }
                if(in_array(3, $unitData)){
                    $tableName[3] = 'hr_attendance_aql';
                }
                // $tableName = [
                //     1 => 'hr_attendance_mbm',
                //     2 => 'hr_attendance_ceil',
                //     3 => 'hr_attendance_aql',
                // ];

                $request->unit_name = 'MBM, CEIL, AQL';
            }
            $unitIds = array_keys($tableName);
            // dd($unitIds, $tableName);
            $endDate = $request->date;
            if($request->category == 'date'){
                $startDate = $request->date;
            }else{
                $startDate = date('Y-m-01', strtotime($request->date));
            }

            $getEmp = DB::table('hr_as_basic_info')
                ->select('as_id', 'as_name', 'associate_id', 'as_unit_id', 'as_department_id', 'as_section_id', 'as_subsection_id')
                ->whereIn('as_unit_id', $unitIds)
                ->where('as_ot', 1)
                ->where(function ($q) use ($startDate) {
                    $q->where(function ($qa) {
                        $qa->where('as_status', 1);
                    });
                    $q->orWhere(function ($qa) use ($startDate) {
                        $qa->whereIn('as_status', [2, 3, 4, 5, 6, 7, 8]);
                        $qa->where('as_status_date', '>', $startDate);
                    });
                })
                ->get()
                ->keyBy('as_id');
            // dd($getEmp);
            $attEmp = [];
            foreach ($tableName as $key => $table) {
                $attData = DB::table($table)
                    ->select('as_id', DB::raw('SUM(ot_hour) as ot_hours'), DB::raw('SUM(ot_hour-4) as more_than_ot'), DB::raw('COUNT(*) as total_days'), 'line_id')
                    ->whereBetween('in_date', [$startDate, $endDate])
                    ->where('ot_hour', '>', 4)
                    ->groupBy('as_id')
                    ->get()
                    ->toArray();
                if(count($attData) > 0){
                    $attEmp = array_merge($attEmp, $attData);
                }
            }
            $summary = [];
            $unit_summary = [];
            $sub_section_summary = [];
            $department_summary = [];
            if(count($attEmp) > 0){
                $departments = department_by_id();
                $sections = section_by_id();
                $subSections = subSection_by_id();
                $getLine = line_by_id();
                $getFloor = floor_by_id();
                $attEmp = collect($attEmp)->map(function($q)use($getEmp, $getUnit, $departments, $sections, $subSections, $getLine, $getFloor){
                    $emp = $getEmp[$q->as_id]??'';
                    if($emp != ''){
                        $q->unit_name = $getUnit[$emp->as_unit_id]['hr_unit_short_name']??'';
                        $q->department_name = $departments[$emp->as_department_id]['hr_department_name']??'';
                        $q->section_name = $sections[$emp->as_section_id]['hr_section_name']??'';
                        $q->sub_section_name = $subSections[$emp->as_subsection_id]['hr_subsec_name']??'';
                        $q->sub_section_id = $emp->as_subsection_id;
                        $q->department_id = $emp->as_department_id;
                        $q->section_id = $emp->as_section_id;
                        $q->ot_hours_clock = numberToTimeClockFormat($q->ot_hours);
                        $q->more_than_ot_clock = numberToTimeClockFormat($q->more_than_ot);
                        $q->line_name = $getLine[$q->line_id]['hr_line_name']??'';
                        $floorId = $getLine[$q->line_id]['hr_line_floor_id']??'';
                        $q->floor_name = '';
                        if($floorId != ''){
                            $q->floor_name = $getFloor[$floorId]['hr_floor_name']??'';
                        }
                        $q->as_name = $emp->as_name;
                        $q->associate_id = $emp->associate_id;
                        unset($q->line_id);
                        return $q;
                    }
                })->filter()->values();
                $summary = [
                    'units' => $request->unit_name,
                    'start_date' => $startDate,
                    'end_date' => $endDate,
                    'total_emp' => $attEmp->count(),
                    'total_ot' => numberToTimeClockFormat($attEmp->sum('ot_hours'))??0,
                    'more_than_ot' => numberToTimeClockFormat($attEmp->sum('more_than_ot'))??0,
                ];
                $unit_summary = collect($attEmp)->groupBy('unit_name', true)
                    ->map(function($q){
                        return [
                            'total_emp' => $q->count(),
                            'total_ot' => numberToTimeClockFormat($q->sum('ot_hours'))??0,
                            'more_than_ot' => numberToTimeClockFormat($q->sum('more_than_ot'))??0,
                        ];
                    });
                // $hoursRanges = [
                //     'less_than_four' => [4, 5],
                //     'five_to_six' => [5, 6],
                //     'six_to_seven' => [6, 7],
                //     'eight_plus' => [8, PHP_INT_MAX],
                // ];
                /*$sub_section_summary = collect($attEmp)->sortBy('department_name')->groupBy('sub_section_id', true)
                    ->map(function($q){
                        $subSectionData = $q->first();
                        $p = (object)[];
                        $p->sub_section_id = $subSectionData->sub_section_id;
                        $p->sub_section_name = $subSectionData->section_name.' - '.$subSectionData->sub_section_name;
                        $p->department_name = $subSectionData->department_name;
                        // $p->section_name = $subSectionData->section_name;
                        $p->total_emp = $q->count();
                        $p->total_ot = numberToTimeClockFormat($q->sum('ot_hours'))??0;
                        $p->greater_than_four = $q->where('ot_hours', '>', 4)->where('ot_hours', '<', 5)->count()??0;
                        $p->five_to_six = $q->where('ot_hours', '>=', 5)->where('ot_hours', '<', 6)->count()??0;
                        $p->six_to_seven = $q->where('ot_hours', '>=', 6)->where('ot_hours', '<', 7)->count()??0;
                        $p->eight_plus = $q->where('ot_hours', '>=', 8)->count()??0;

                        return $p;
                    });*/
                $department_summary = collect($attEmp)->sortBy('department_name')->groupBy('department_id', true)
                    ->map(function($d, $dk)use($subSections){
                        $departmentData = $d->first();
                        $dp = (object)[
                            'department_name' => $departmentData->department_name,
                            'section_status' => in_array($dk, [52, 65]) ? 1 : 0, // department:  52 = HRD & M, 65 = Production
                            'data' => $this->calculateOtSummary($d) + ['department_id' => $departmentData->department_id],
                        ];

                        if (in_array($dk, [52, 65])) {
                            $dp->section_info = $this->getSectionOtInfo($d, $subSections);
                        }

                        return $dp;
                    });
            }

            $data['type'] = 'success';
            $data['values'] = [
                'year_month' =>  date('Y-m', strtotime($startDate)),
                'summary' => $summary,
                'unit_summary' => $unit_summary,
                'department_summary' => $department_summary,
                'sub_section_summary' => $sub_section_summary,
                'values' => $attEmp,
            ];
            // dd($data['values']);
        } catch (\Exception $e) {
            $data['message'] = $e->getMessage();
        }
        return response()->json($data);
    }

    private function getSectionOtInfo($d, $subSections)
    {
        return collect($d)
            ->groupBy('section_id', true)
            ->map(function($s, $sk) use ($subSections) {
                $sectionData = $s->first();
                $sp = (object)[
                    'section_name' => $sectionData->section_name,
                    'sub_section_status' => in_array($sk, [126, 127, 99]) ? 1 : 0, // section: 126 = SEWING, 127 = FINISHING, 99 = Admin
                    'data' => $this->calculateOtSummary($s) + ['section_id' => $sectionData->section_id],
                ];

                if (in_array($sk, [126, 127, 99])) {
                    $sp->sub_suction_info = $this->getSubSectionInfo($s, $sk, $subSections);

                    if(is_array($sp->sub_suction_info)){
                        $sp->sub_suction_info = array_filter($sp->sub_suction_info);
                    }
                    $sp->sub_suction_info = collect($sp->sub_suction_info)->sortByDesc('sub_section_id');
                }
                return $sp;
            })
            ->filter()
            ->all();
    }

    private function getSubSectionInfo($s, $sk, $subSections)
    {
        if ($sk == 126) {
            return [
                138 => $this->getSubSectionWiseGroupedOt($s, [138, 306], 'y', $subSections),
                139 => $this->getSubSectionWiseGroupedOt($s, [139, 304], 'y', $subSections),
                137 => $this->getSubSectionWiseGroupedOt($s, [137], 'y', $subSections),
                0 => $this->getSubSectionWiseGroupedOt($s, [138, 306, 139, 304, 137], 'n', $subSections),
            ];
        } elseif ($sk == 127) {
            return [
                219 => $this->getSubSectionWiseGroupedOt($s, [219, 214, 216, 353, 375, 376, 377, 378], 'y', $subSections),
                142 => $this->getSubSectionWiseGroupedOt($s, [142, 354], 'y', $subSections),
                190 => $this->getSubSectionWiseGroupedOt($s, [190], 'y', $subSections),
                213 => $this->getSubSectionWiseGroupedOt($s, [213], 'y', $subSections),
                0 => $this->getSubSectionWiseGroupedOt($s, [142, 354, 190, 213, 219, 214, 216, 353, 375, 376, 377, 378], 'n', $subSections),
            ];
        } else {
            return collect($s)
                ->groupBy('sub_section_id', true)
                ->map(function($subsec, $subsecKey) {
                    return $this->calculateOtSummary($subsec) + [
                        'sub_section_name' => $subsec->first()->sub_section_name,
                        'sub_section_id' => $subsecKey,
                    ];
                })
                ->all();
        }
    }

    private function calculateOtSummary($collection)
    {
        return [
            'total_emp' => $collection->count(),
            'total_ot' => numberToTimeClockFormat($collection->sum('ot_hours')) ?? 0,
            'greater_than_four' => $collection->whereBetween('ot_hours', [4, 4.99])->count() ?? 0,
            'five_to_six' => $collection->whereBetween('ot_hours', [5, 5.99])->count() ?? 0,
            'six_to_seven' => $collection->whereBetween('ot_hours', [6, 6.99])->count() ?? 0,
            'eight_plus' => $collection->where('ot_hours', '>=', 8)->count() ?? 0,
        ];
    }

    public function getSubSectionWiseGroupedOt($att, $subsec, $type, $getSubSection)
    {
        // dd($att, $subsec, $type, $getSubSection);
        if ($type == 'y') {
            $id = array_values($subsec)[0];
            $name = $getSubSection[$id]['hr_subsec_name'] ?? '';
            $data = collect($att)->whereIn('sub_section_id', $subsec);
        } else {
            $id = 0;
            $name = 'Others';
            $data = collect($att)->whereNotIn('sub_section_id', $subsec);
        }

        if (count($data) > 0) {
            $data = $this->calculateOtSummary($data) + [
                'sub_section_name' => $name,
                'sub_section_id' => $id,
            ];
            return $data;
        }
    }

    public function otEmp(Request $request)
    {
        $data['type'] = 'error';
        try {
            // dd(collect($request->values)->pluck('sub_section_id')->unique());
            if($request->category == 'sub_section_id' && $request->ref_category != 99){
                $catId = array_values($request->category_id)[0];
                if($catId == 0){
                    $values = collect($request->values)
                        ->where('section_id', $request->ref_category);
                    if($request->ref_category == 126){
                        $values = collect($values)->whereNotIn('sub_section_id', [138, 306, 139, 304, 137]);
                    }elseif($request->ref_category == 127){
                        $values = collect($values)->whereNotIn('sub_section_id', [142, 354, 190, 213, 219, 214, 216, 353, 375, 376, 377, 378]);
                    }

                }elseif($catId == 138){
                    $values = collect($request->values)
                        ->whereIn('sub_section_id', [138, 306]);
                }elseif($catId == 139){
                    $values = collect($request->values)
                        ->whereIn('sub_section_id', [139, 304]);
                }elseif($catId == 219){
                    $values = collect($request->values)
                        ->whereIn('sub_section_id', [219, 214, 216, 353, 375, 376, 377, 378]);
                }elseif($catId == 142){
                    $values = collect($request->values)
                        ->whereIn('sub_section_id', [142, 354]);
                }else{
                    $values = collect($request->values)
                        ->whereIn($request->category, $request->category_id);
                }
            } else{
                $values = collect($request->values)
                    ->whereIn($request->category, $request->category_id);
            }
            if($request->hours == '4'){
                $values = collect($values)->whereBetween('ot_hours', [4, 4.99]);
            }elseif ($request->hours == '5') {
                $values = collect($values)->whereBetween('ot_hours', [5, 5.99]);
            }elseif ($request->hours == '6') {
                $values = collect($values)->whereBetween('ot_hours', [6, 6.99]);
            }elseif ($request->hours == '8') {
                $values = collect($values)->where('ot_hours', '>=', 8);
            }
            $data['values']['data'] = $values->values()->all();
            $data['values']['total_emp'] = $values->count();
            $data['type'] = 'success';
        } catch (\Exception $e) {
            $data['message'] = $e->getMessage();
        }
        return response()->json($data);
    }

    public function shipmentMonitoringReport(Request $request)
    {
        $unit_id = $request->unit_id;
        $productionMonth = $request->production_month;
        [$year, $month] = explode('-', $productionMonth);
        $year = (int) $year;
        $month = (int) $month;
        $firstDayOfMonth = Carbon::create($year, $month, 1);
        // $lastDayOfMonth = $firstDayOfMonth->copy()->endOfMonth();
        $lastDayOfMonth = $firstDayOfMonth->copy()->addMonth()->endOfMonth();
        $firstWeekStart = $firstDayOfMonth->copy();
        while ($firstWeekStart->dayOfWeek !== Carbon::THURSDAY) {
            $firstWeekStart->subDay();
        }
        $lastWeekEnd = $lastDayOfMonth->copy();
        while ($lastWeekEnd->dayOfWeek !== Carbon::WEDNESDAY) {
            $lastWeekEnd->addDay();
        }
        // dd($firstWeekStart->toDateString(),$lastWeekEnd->toDateString());
        [$from_date,$to_date] = [$firstWeekStart->toDateString(),$lastWeekEnd->toDateString()];
        $purchase_orders = DB::table('mr_purchase_order as po')
            ->leftJoin('mr_order_entry as o','po.mr_order_entry_order_id','o.order_id')
            ->leftJoin('mr_material_color as c','po.clr_id','c.clr_id')
            ->whereBetween('po.po_ex_fty', [$from_date, $to_date])
            ->where('o.prod_unit', $unit_id)
            ->where('po.po_qty','>',0)
            ->whereIn('o.order_type',[1,3,5,7,9])
            ->select('po.po_id','po.po_no','o.mr_buyer_b_id as b_id','po.po_qty','o.order_id',
            'o.order_code','o.order_qty','o.mr_style_stl_id as stl_id','po.clr_id',
            DB::raw("(CASE WHEN c.clr_addt_name IS NOT NULL THEN CONCAT(c.clr_name,' (',c.clr_addt_name,')') ELSE c.clr_name END) as clr_name"),
            'po.po_delivery_country as cnt_id','po.po_ex_fty','o.order_delivery_date','po.ref_po_no','po.ref_po_qty',
            'po.inspection_date','po.actual_shipped_date','po.scan_qty','o.order_month','o.order_year','po.audit_status',
            DB::raw("(CASE WHEN po.audit_status = 2 THEN 'audited' ELSE 'non_audited' END) as audit_type"),
            DB::raw("(CASE 
            WHEN o.order_type = 1 THEN 'Bulk' 
            WHEN o.order_type = 2 THEN 'Combine' 
            WHEN o.order_type = 5 THEN 'SMS' 
            WHEN o.order_type = 7 THEN 'Second Quality' 
            WHEN o.order_type = 9 THEN 'Excess Qty' END) as order_type
            ")
            )
            ->orderBy('po.po_ex_fty','asc')
            ->orderBy('po.clr_id','asc')
            ->get();
        $poIds = $purchase_orders->pluck('po_id')->toArray();
        $styleIds = $purchase_orders->pluck('stl_id')->toArray();
        $buyerIds = $purchase_orders->pluck('b_id')->toArray();
        $countryIds = $purchase_orders->pluck('cnt_id')->toArray();

        $styles = DB::table('mr_style')->whereIn('stl_id',$styleIds)->pluck('stl_no','stl_id')->toArray();
        $buyers = DB::table('mr_buyer')->whereIn('b_id',$buyerIds)->pluck('b_name','b_id')->toArray();
        $countries = DB::table('mr_country')->whereIn('cnt_id',$countryIds)->pluck('cnt_name','cnt_id')->toArray();

        $productionData = DB::table('daily_productions as dp')
            ->select('dp.po_id', 'dp.mr_operation_type_id as opr_id')
            ->selectRaw("SUM(dp.prod_qty-IFNULL(dp.rewash_qty,0)) as total_prod_qty,CONCAT_WS('_',dp.po_id,dp.mr_operation_type_id) as po_opr")
            // ->whereBetween('dp.prod_date', [$from_date, $to_date])
            ->where('dp.status', 'Out')
            ->whereIn('dp.po_id', $poIds)
            ->where('dp.prod_unit_id', $unit_id)
            ->groupBy('dp.po_id', 'dp.mr_operation_type_id')
            ->get()
            ->keyBy('po_opr');

        $shippedData = DB::table('mbm_production.pr_challan_child as pc')
        ->join('mbm_production.pr_challan_master as pm','pc.pr_challan_master_id','pm.id')
        // ->whereBetween('pm.challan_date', [$from_date, $to_date])
        ->where([['pm.challan_type',0]])
        ->whereIn('pc.po_id', $poIds)
        ->where('pm.unit_id', $unit_id)
        ->selectRaw("pc.po_id,SUM(pc.shift_qty) as shipped_qty")
        ->groupBy('pc.po_id')
        ->get()->keyBy('po_id');

        $packingData = DB::table('mbm_production.pr_po_packing as pc')
        ->whereIn('pc.po_id',$poIds)
        ->selectRaw("pc.po_id,SUM(pc.packing_qty) as packing_qty")
        ->groupBy('pc.po_id')
        ->get()->keyBy('po_id');

        $currentStart = $firstWeekStart->copy();
        $today = Carbon::today();
        $currentWeekData = [];
        $previousWeekData = [];
        $nextWeekData = [];
        while ($currentStart->lte($lastWeekEnd)) {
            $weekEnd = $currentStart->copy()->addDays(6);
            $weeklyData = [
                'start' => $currentStart->toDateString(),
                'end' => $weekEnd->toDateString(),
                'week_no'   => $currentStart->copy()->isoWeek(),       // ISO week number
                'week_year' => $currentStart->copy()->isoWeekYear(),   // ISO week year (important near year boundaries)
                'po_list' => [],
                'expand' => false
            ];

            $weeklyPo = $purchase_orders->whereBetween('po_ex_fty',[$currentStart->toDateString(),$weekEnd->toDateString()])->values();
            foreach ($weeklyPo as $po) {
                $po->b_name       = $buyers[$po->b_id] ?? null;
                $po->stl_no       = $styles[$po->stl_id] ?? null;
                $po->cnt_name     = $countries[$po->cnt_id] ?? null;
                $po->cutting      = $productionData[$po->po_id.'_1']->total_prod_qty ?? 0;
                $po->sewing       = $productionData[$po->po_id.'_2']->total_prod_qty ?? 0;
                $po->wash         = $productionData[$po->po_id.'_9']->total_prod_qty ?? 0;
                $po->finishing    = $productionData[$po->po_id.'_3']->total_prod_qty ?? 0;
                $po->packing      = $packingData[$po->po_id]->packing_qty ?? 0;
                $po->shipped      = $shippedData[$po->po_id]->shipped_qty ?? 0;
                $po->short_excess = $po->shipped-$po->po_qty;
                $po->shipped_pct  = $po->shipped > 0 && $po->po_qty > 0 ? round(($po->shipped/$po->po_qty)*100) : 0;
                $po->target_qty   = 0;
                $po->audit_status = (int) $po->audit_status;
            }
            $weeklyData['po_list'] = $weeklyPo;
            $weeklyData['non_ship_qty'] = $weeklyPo->sum(function ($po) {
                return ($po->po_qty > (int)$po->scan_qty) ? ($po->po_qty - (int)$po->scan_qty) : 0;
            });

            if ($today->between($currentStart, $weekEnd)) {
                $currentWeekData    = $weeklyData;
            }elseif($today > $currentStart){
                $previousWeekData[] = $weeklyData;
            }else{
                $nextWeekData[]     = $weeklyData;
            }
            $currentStart->addWeek();
        }
        $currentWeekData['expand'] =  true;
        $currentWeekData['po_list'] =  collect($currentWeekData['po_list'])->groupBy('audit_type')->toArray();
        $data['current_week_data']  = $currentWeekData;
        $data['next_week_data']     = $nextWeekData;
        $data['previous_week_data'] = $previousWeekData;
        $data['unit']               = DB::table('hr_unit')->where('hr_unit_id',$unit_id)->value('hr_unit_name');
        $data['preview_scan_data']  = collect($purchase_orders)->where('scan_qty', '>', 0)->values();
        $data['preview_summary']    = [
            'total_po_qty' => collect($purchase_orders)->where('scan_qty', '>', 0)->sum('po_qty')??0,
            'total_scan_qty' => collect($purchase_orders)->where('scan_qty', '>', 0)->sum('scan_qty')??0,
        ];
        return response()->json($data);
    }

    public function shipmentMonitoringDataUpdate(Request $request)
    {
        $data['status'] = 'error';
        DB::beginTransaction();
        try {
            $po_data = $request->po_data;
            $count = 0;
            foreach ($po_data as $key => $value) {
                $Po = MrPurchaseOrder::findOrFail($value['po_id']);
                if($Po)
                {
                    $Po->inspection_date = $value['inspection_date'];
                    $Po->actual_shipped_date = $value['actual_shipped_date'];
                    $Po->scan_qty = $value['scan_qty'];
                    $Po->audit_status = $value['audit_status'];
                    if($Po->save()){
                        $count++;
                    }
                }
            }
            if($count > 0)
            {
                $data['status'] = 'success';
                $data['message'] = 'Data has been saved';
            }
            DB::commit();
        } catch (\Throwable $th) {
            DB::rollBack();
            $data['message'] = $th->getMessage();
        }
        return response()->json($data);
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
            return response()->json([
                'type' => 'success',
                'message' => '',
                'data' => $data
            ]);
        }catch (\Exception $e) {
            return response()->json([
                'type' => 'error',
                'message' => $e->getMessage(),
                'data' => []
            ]);
        }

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

        $planData = DB::table('line_loading_plan as llp')
            ->join('mr_order_entry as o','llp.order_no','o.order_code')
            ->join('line_loading_target as llt','llp.id','llt.line_loading_id')
            ->selectRaw("llp.style_no,llp.order_no,o.order_id,o.mr_buyer_b_id as b_id,SUM(plan_target) as target_qty,
            o.order_delivery_date,o.order_month,o.order_year,o.order_qty")
            ->where('llt.plan_date',  $params['endDate'])
            ->whereIn('llp.unit_id', $params['unit'])
            ->groupBy('o.order_id')
            ->get();

        $orderIds = collect($planData)->pluck('order_id')->unique()->all();
        $purchaseOrders = DB::table('mr_purchase_order as po')
        ->join('mr_material_color as mmc', 'po.clr_id', 'mmc.clr_id')
        ->whereIn('po.mr_order_entry_order_id',$orderIds)
        ->select('po.po_id','po.po_no','po.mr_order_entry_order_id as order_id','po.po_qty','mmc.clr_name','po.po_ex_fty')
        ->get();
        $poIds = $purchaseOrders->pluck('po_id')->all();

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
            $q->daily_wash_plan = 0;
            $q->mtd_wash_plan = 0;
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
            ->whereIn('mr_operation_type_id', [1, 2, 9,3])
            ->where('status', 'Out')
            ->groupBy('prod_unit_id', 'mr_operation_type_id')
            ->selectRaw("
                prod_unit_id,
                mr_operation_type_id,
                CASE
                    WHEN mr_operation_type_id = 1 THEN 'cutting'
                    WHEN mr_operation_type_id = 2 THEN 'sewing'
                    WHEN mr_operation_type_id = 9 THEN 'wash'
                    WHEN mr_operation_type_id = 3 THEN 'finishing'
                END as opr_name,
                SUM(CASE WHEN prod_date = ? THEN prod_qty-IFNULL(rewash_qty,0) ELSE 0 END) AS daily_prod_qty,
                SUM(CASE WHEN prod_date BETWEEN ? AND ? THEN prod_qty-IFNULL(rewash_qty,0) ELSE 0 END) AS mtd_prod_qty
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
                    case 'wash':
                        $dailyPlan = $plan->daily_wash_plan;
                        $mtdPlan = $plan->mtd_wash_plan;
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
        $shipped_qty = DB::table('mbm_production.pr_challan_child as pc')
            ->join('mbm_production.pr_challan_master as pm','pc.pr_challan_master_id','pm.id')
            ->where('pm.challan_date',  $params['endDate'])
            ->where([['pm.unit_id', $params['unit'][0]],['pm.challan_type',0]])
            ->whereIn('pc.po_id',$poIds)
            // ->selectRaw("pc.po_id,SUM(pc.shift_qty) as shift_qty")
            ->sum('shift_qty');
        $result[$params['unit'][0]]['shipment'] = [
            'daily_prod_qty' => $shipped_qty,
            'mtd_prod_qty' => 0,
            'daily_plan_target' => $planData->sum('target_qty'),
            'mtd_plan_target' => 0,
            'daily_short' => 0,
            'mtd_short' => 0,
            'daily_achieve_per' => $planData->sum('target_qty') > 0 ? round(($shipped_qty / $planData->sum('target_qty')) * 100, 2) : 0,
            'mtd_achieve_per' =>  0,
        ];
        // dd($result);
        return $result;

    }

    public function shipmentTargetAchieve(Request $request)
    {
        if(isset($request->from_date) && isset($request->to_date))
        {
            $from_date = $request->from_date;
            $to_date = $request->to_date;
        }else{
            $from_date = date('Y-m-01',strtotime($request->production_month));
            $to_date = date('Y-m-t',strtotime($from_date));
        }
        $unit_id = $request->unit_id;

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
                ->whereBetween('po.po_ex_fty', [$from_date, $to_date])
                ->where('o.prod_unit',$unit_id)
                ->get();
        $poIds = $poList->pluck('po_id')->unique()->filter()->toArray();
        $buyerShippedQty = DB::table('mbm_production.pr_challan_child as pc')
            ->join('mbm_production.pr_challan_master as pm','pc.pr_challan_master_id','pm.id')
            ->whereBetween('pm.challan_date',  [$from_date,$to_date])
            ->where([['pm.unit_id', $unit_id],['pm.challan_type',0]])
            ->whereIn('pc.po_id',$poIds)
            ->selectRaw("pm.mr_buyer_b_id as buyer_id,SUM(pc.shift_qty) as shipped_qty")
            ->groupBy('pm.mr_buyer_b_id')
            ->get()
            ->keyBy('buyer_id');
        $buyerEarlyShippedQty = DB::table('mbm_production.pr_challan_child as pc')
            ->join('mbm_production.pr_challan_master as pm','pc.pr_challan_master_id','pm.id')
            ->where('pm.challan_date','<',  $from_date)
            ->where([['pm.unit_id', $unit_id],['pm.challan_type',0]])
            ->whereIn('pc.po_id',$poIds)
            ->selectRaw("pm.mr_buyer_b_id as buyer_id,SUM(pc.shift_qty) as shipped_qty")
            ->groupBy('pm.mr_buyer_b_id')
            ->get()
            ->keyBy('buyer_id');
        $buyerLateShippedQty = DB::table('mbm_production.pr_challan_child as pc')
            ->join('mbm_production.pr_challan_master as pm','pc.pr_challan_master_id','pm.id')
            ->where('pm.challan_date','>',  $to_date)
            ->where([['pm.unit_id', $unit_id],['pm.challan_type',0]])
            ->whereIn('pc.po_id',$poIds)
            ->selectRaw("pm.mr_buyer_b_id as buyer_id,SUM(pc.shift_qty) as shipped_qty")
            ->groupBy('pm.mr_buyer_b_id')
            ->get()
            ->keyBy('buyer_id');

        $buyers = DB::table('mr_buyer')->whereIn('b_id',$poList->pluck('buyer_id')->unique()->filter()->toArray())->pluck('b_shortname','b_id')->toArray();
        $buyerTargetQty = $poList->groupBy('buyer_id')->map(function($q){
            return $q->sum('po_qty');
        });
        $buyers_data = [];
        $total_target = $total_shipped = $total_early_shipped = $total_late_shipped =  $total_balance = $percentage = 0;
        foreach ($buyers as $b_id => $b_name) {
            $target = $buyerTargetQty[$b_id] ?? 0;
            $shipped = $buyerShippedQty[$b_id]->shipped_qty ?? 0;
            $early_shipped = $buyerEarlyShippedQty[$b_id]->shipped_qty ?? 0;
            $late_shipped = $buyerLateShippedQty[$b_id]->shipped_qty ?? 0;
            $balanced = $target-($shipped+$early_shipped+$late_shipped);
            $total_target+=$target;
            $total_shipped+=$shipped;
            $total_early_shipped+=$early_shipped;
            $total_late_shipped+=$late_shipped;
            $buyer = [
                'b_id' => $b_id,
                'b_name' => $b_name,
                'target' => $target,
                'shipped' => $shipped,
                'early_shipped' => $early_shipped,
                'late_shipped' => $late_shipped,
                'total_shipped' => $shipped+$early_shipped+$late_shipped,
                'balance' => $balanced > 0 ? $balanced : 0,
                'percentage' => $target > 0 ? round((($shipped+$early_shipped+$late_shipped)/$target)*100,2) : 0,
            ];
            if($buyer['target'] > 0)
            {
                $buyers_data[] = $buyer;
            }
        }
        $total_balance = $total_target-($total_shipped+$total_early_shipped+$total_late_shipped);
        $data = [
            'buyers' => $buyers_data,
            'total_target' => $total_target,
            'total_shipped' => $total_shipped,
            'total_early_shipped' => $total_early_shipped,
            'total_late_shipped' => $total_late_shipped,
            'grand_total_shipped' => $total_shipped+$total_early_shipped+$total_late_shipped,
            'total_balance' =>$total_balance > 0 ? $total_balance : 0,
            'percentage' => $total_target > 0 ? round((($total_shipped+$total_early_shipped+$total_late_shipped)/$total_target)*100,2) : 0
        ];
        return response()->json($data);
    }

    public function shipmentTargetAcievePo(Request $request)
    {
        $unit_id = $request->unit_id;
        if(isset($request->from_date) && isset($request->to_date))
        {
            $from_date = $request->from_date;
            $to_date = $request->to_date;
        }else{
            $from_date = date('Y-m-01',strtotime($request->production_month));
            $to_date = date('Y-m-t',strtotime($from_date));
        }

        $b_id = $request->b_id ?? null;

        $target_po = DB::table('mr_purchase_order as po')
                ->leftJoin('mr_order_entry as o', 'po.mr_order_entry_order_id', 'o.order_id')
                ->leftJoin('mr_style as s', 'o.mr_style_stl_id', 's.stl_id')
                ->leftJoin('mr_country as c','po.po_delivery_country','c.cnt_id')
                ->leftJoin('mr_material_color as cl','po.clr_id','cl.clr_id')
                ->select([
                    'po.po_id','po.po_no',
                    'o.mr_buyer_b_id as buyer_id',
                    'o.prod_unit as unit_id',
                    'po.po_qty',
                    DB::raw('(po.po_qty * po.selling_fob) as target_value'),
                    'po.po_ex_fty',
                    'po.selling_fob','o.order_code','s.stl_no','c.cnt_name',
                    DB::raw("(CASE WHEN cl.clr_addt_name IS NOT NULL THEN CONCAT(cl.clr_name,' (',cl.clr_addt_name,')') ELSE cl.clr_name END) as clr_name")
                ])
                ->when($b_id,function($q) use ($b_id){
                    $q->where('o.mr_buyer_b_id',$b_id);
                })
                ->whereBetween('po.po_ex_fty', [$from_date, $to_date])
                ->where('o.prod_unit',$unit_id)
                ->get();
        $poIds = $target_po->pluck('po_id')->unique()->filter()->toArray();

        $shipped_po = DB::table('mbm_production.pr_challan_child as pc')
            ->join('mbm_production.pr_challan_master as pm','pc.pr_challan_master_id','pm.id')
            ->join('mr_purchase_order as po','pc.po_id','po.po_id')
            ->leftJoin('mr_order_entry as o', 'po.mr_order_entry_order_id', 'o.order_id')
            ->leftJoin('mr_style as s', 'o.mr_style_stl_id', 's.stl_id')
            ->leftJoin('mr_country as c','po.po_delivery_country','c.cnt_id')
            ->leftJoin('mr_material_color as cl','po.clr_id','cl.clr_id')
            ->whereBetween('pm.challan_date',  [$from_date,$to_date])
            ->where([['pm.unit_id', $unit_id],['pm.challan_type',0]])
            ->whereIn('pc.po_id',$poIds)
            ->when($b_id,function($q) use ($b_id){
                $q->where('pm.mr_buyer_b_id',$b_id);
            })
            ->selectRaw("po.po_no,pm.mr_buyer_b_id as buyer_id,po.po_qty,po.po_ex_fty,o.order_code,s.stl_no,c.cnt_name,
            (CASE WHEN cl.clr_addt_name IS NOT NULL THEN CONCAT(cl.clr_name,' (',cl.clr_addt_name,')') ELSE cl.clr_name END) as clr_name,SUM(pc.shift_qty) as shipped_qty,
            GROUP_CONCAT(pm.challan_no SEPARATOR ', ') AS challan_no")
            ->groupBy('pc.po_id')
            ->get();
        $early_shipped_po = DB::table('mbm_production.pr_challan_child as pc')
            ->join('mbm_production.pr_challan_master as pm','pc.pr_challan_master_id','pm.id')
            ->join('mr_purchase_order as po','pc.po_id','po.po_id')
            ->leftJoin('mr_order_entry as o', 'po.mr_order_entry_order_id', 'o.order_id')
            ->leftJoin('mr_style as s', 'o.mr_style_stl_id', 's.stl_id')
            ->leftJoin('mr_country as c','po.po_delivery_country','c.cnt_id')
            ->leftJoin('mr_material_color as cl','po.clr_id','cl.clr_id')
            ->where('pm.challan_date', '<',$from_date)
            ->where([['pm.unit_id', $unit_id],['pm.challan_type',0]])
            ->whereIn('pc.po_id',$poIds)
            ->when($b_id,function($q) use ($b_id){
                $q->where('pm.mr_buyer_b_id',$b_id);
            })
            ->selectRaw("po.po_no,pm.mr_buyer_b_id as buyer_id,po.po_qty,po.po_ex_fty,o.order_code,s.stl_no,c.cnt_name,
            (CASE WHEN cl.clr_addt_name IS NOT NULL THEN CONCAT(cl.clr_name,' (',cl.clr_addt_name,')') ELSE cl.clr_name END) as clr_name,SUM(pc.shift_qty) as shipped_qty,
            GROUP_CONCAT(pm.challan_no SEPARATOR ', ') AS challan_no")
            ->groupBy('pc.po_id')
            ->get();
        $late_shipped_po = DB::table('mbm_production.pr_challan_child as pc')
            ->join('mbm_production.pr_challan_master as pm','pc.pr_challan_master_id','pm.id')
            ->join('mr_purchase_order as po','pc.po_id','po.po_id')
            ->leftJoin('mr_order_entry as o', 'po.mr_order_entry_order_id', 'o.order_id')
            ->leftJoin('mr_style as s', 'o.mr_style_stl_id', 's.stl_id')
            ->leftJoin('mr_country as c','po.po_delivery_country','c.cnt_id')
            ->leftJoin('mr_material_color as cl','po.clr_id','cl.clr_id')
            ->where('pm.challan_date', '>',$to_date)
            ->where([['pm.unit_id', $unit_id],['pm.challan_type',0]])
            ->whereIn('pc.po_id',$poIds)
            ->when($b_id,function($q) use ($b_id){
                $q->where('pm.mr_buyer_b_id',$b_id);
            })
            ->selectRaw("po.po_no,pm.mr_buyer_b_id as buyer_id,po.po_qty,po.po_ex_fty,o.order_code,s.stl_no,c.cnt_name,
            (CASE WHEN cl.clr_addt_name IS NOT NULL THEN CONCAT(cl.clr_name,' (',cl.clr_addt_name,')') ELSE cl.clr_name END) as clr_name,SUM(pc.shift_qty) as shipped_qty,
            GROUP_CONCAT(pm.challan_no SEPARATOR ', ') AS challan_no")
            ->groupBy('pc.po_id')
            ->get();

        return response()->json(compact('target_po','shipped_po','early_shipped_po','late_shipped_po'));

    }
}
