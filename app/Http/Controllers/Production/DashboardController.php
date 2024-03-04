<?php

namespace App\Http\Controllers\Production;

use DatePeriod;
use DateInterval;
use Carbon\Carbon;
use App\Models\Hr\Line;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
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
        $dailyDate = $request->dailyDate ?? Carbon::yesterday()->toDateString();
        $todaysDate = Carbon::today()->toDateString();

        $plan = $this->getDailyPlan($dailyDate);
        $target = $this->getDailyTarget($dailyDate);
        $achieved = $this->getDailyAchieved($dailyDate);
        
        $unit = auth()->user()->employee->as_unit_id??1;

        $weeklyData = $this->getWeeklyData();
        
        $monthlyEffiData = $this->line_target_data();

        // return response()->json($monthlyEffiData);
        // shipment data
        $units = collect(unit_by_id())->whereIn('hr_unit_id',[1,2,3])->map(function($q){
            return (Object)[
                'unit_id' => $q['hr_unit_id'],
                'unit_name' => $q['hr_unit_short_name']
            ];
        })->keyBy('unit_id');

        $unitWiseDailyProductionTarget = collect(DB::table('pt_sewing_daily_line_targets')
        ->select('hr_unit_id','target_qty','opr_id','production_date')
        ->where('opr_id',2)
        ->whereIn('hr_unit_id',collect($units)->pluck('unit_id'))
        ->where('production_date',$todaysDate)
        ->orderBy('hr_unit_id', 'asc')
        ->get())->groupBy('hr_unit_id')->map(function($q){
            return collect($q)->sum('target_qty');
        })->all();

        $unitWiseDailyProductionAchieved = collect(DB::table('daily_productions')
        ->select('prod_unit_id','prod_qty','mr_operation_type_id','prod_date')
        ->where([['mr_operation_type_id',2],['status','Out']])
        ->whereIn('prod_unit_id',collect($units)->pluck('unit_id'))
        ->where('prod_date',$todaysDate)
        ->orderBy('prod_unit_id', 'asc')
        ->get())->groupBy('prod_unit_id')->map(function($q){
            return collect($q)->sum('prod_qty');
        })->all();

        //monthly
        $startDate = Carbon::now()->startOfMonth();
        $endDate = Carbon::now()->endOfMonth(); 
        $input = [
            'from_date' => $startDate,
            'to_date' => $endDate,
            'date_type'=>1
        ];
        $received_shipped = $this->receivable_vs_shipped_report($input);

        $unitsShipment = collect($units)->map(function($q) use ($unitWiseDailyProductionTarget,$unitWiseDailyProductionAchieved,$received_shipped){
        
            $q->daily_target = isset($unitWiseDailyProductionTarget[$q->unit_id]) ? $unitWiseDailyProductionTarget[$q->unit_id] : 0;
            $q->daily_achieved = isset($unitWiseDailyProductionAchieved[$q->unit_id]) ? $unitWiseDailyProductionAchieved[$q->unit_id] : 0;
            $q->shipped_target_qty = isset($received_shipped['unit_wise'][$q->unit_name]) ? $received_shipped['unit_wise'][$q->unit_name]->target_qty : 0;
            $q->shipped_achieved_qty = isset($received_shipped['unit_wise'][$q->unit_name]) ? $received_shipped['unit_wise'][$q->unit_name]->shipped_qty : 0;
            return $q;
        });

        // dd($unitsShipment);

        if ($request->dailyDate) {
            $dailyBlock = [
                "plan" => $plan,
                "target" => $target,
                "achieved" => $achieved,
            ];
            return response()->json($dailyBlock);
        } else {
            $dailyBlock = [
                "plan" => $plan,
                "target" => $target,
                "achieved" => $achieved,
            ];
            return view('production.dashboard', compact('dailyBlock', 'weeklyData', 'monthlyEffiData', 'unit','unitWiseDailyProductionTarget', 'unitWiseDailyProductionAchieved', 'unitsShipment'));
        }
    }

    private function getDailyPlan($dailyDate)
    {
        // $defultUnit = auth()->user()->employee->as_unit_id ?? 1;
        $defultUnit = 2;
        return DB::table('pt_sewing_daily_line_targets as pt')
            ->selectRaw('SUM(pt.plan_target) as plan')
            ->where('pt.hr_unit_id', $defultUnit)
            ->where('pt.production_date', $dailyDate)
            ->where('pt.opr_id', Line::OPR_SEWING)
            ->value('plan') ?? 0;
    }

    private function getDailyTarget($dailyDate)
    {
        // $defultUnit = auth()->user()->employee->as_unit_id ?? 1;
        $defultUnit = 2;
        // dd($dailyDate, $defultUnit);
        return DB::table('pt_sewing_daily_line_targets as pt')
            ->selectRaw('SUM(pt.target_qty) as target')
            ->where('pt.hr_unit_id', $defultUnit)
            ->where('pt.production_date', $dailyDate)
            ->where('pt.opr_id', Line::OPR_SEWING)
            ->value('target') ?? 0;
    }

    private function getDailyAchieved($dailyDate)
    {
        // $defultUnit = auth()->user()->employee->as_unit_id ?? 1;
        $defultUnit = 2;
        return DB::table('daily_productions as x')
            ->selectRaw('SUM(x.prod_qty) as achieve')
            ->where('x.prod_date', $dailyDate)
            ->where('x.mr_operation_type_id', Line::OPR_SEWING)
            ->where('x.status', 'Out')
            ->where('x.hr_unit_id', $defultUnit)
            ->orderByDesc('x.created_at')
            ->orderByDesc('x.prod_date')
            ->value('achieve') ?? 0;
    }

    private function getWeeklyData()
    {
        Carbon::setWeekStartsAt(Carbon::SATURDAY);
        Carbon::setWeekEndsAt(Carbon::FRIDAY);
        $startOfWeek = Carbon::now()->startOfWeek()->toDateString();
        $endOfWeek = Carbon::now()->endOfWeek()->toDateString();
        $weeklyData = [];
        $currentDate = Carbon::parse($startOfWeek);
        // $weeklyPlan = $this->getWeeklyPlan($currentDate->toDateString(), Carbon::parse($endOfWeek)->toDateString());
        $startDate = $currentDate->toDateString();
        $endDate = Carbon::parse($endOfWeek)->toDateString();
        $weeklyPlanTarget = $this->getDateRangePlanTarget($startDate, $endDate);
        $weeklyAchieved = $this->getDateRangeAchieve($startDate, $endDate);

        $period = new \DatePeriod(
                 new \DateTime($startDate),
                 new \DateInterval('P1D'),
                 new \DateTime($endDate)
            );
        // dd($period, $startDate, $endDate, $weeklyPlanTarget, $weeklyAchieved);
        foreach ($period as $key => $dt) {
            $dayData = [
                'date' => $dt->format('Y-m-d'),
                'floor' => $dt->format('l'),
                'plan' => isset($weeklyPlanTarget[$dt->format('Y-m-d')])?$weeklyPlanTarget[$dt->format('Y-m-d')]->plan??0:0,
                'target' => isset($weeklyPlanTarget[$dt->format('Y-m-d')])?$weeklyPlanTarget[$dt->format('Y-m-d')]->target??0:0,
                'achieved' => $weeklyAchieved[$dt->format('Y-m-d')]??0,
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

    public function getDateRangePlanTarget($startDate, $endDate)
    {
        $defultUnit = 2;
        return DB::table('pt_sewing_daily_line_targets as pt')
            ->select('production_date', DB::raw('SUM(plan_target) as plan'), DB::raw('SUM(target_qty) as target'))
            ->where('pt.hr_unit_id', $defultUnit)
            ->whereBetween('pt.production_date', [$startDate, $endDate])
            ->where('pt.opr_id', Line::OPR_SEWING)
            ->groupBy('production_date')
            ->get()
            ->keyBy('production_date');
    }

    public function getDateRangeAchieve($startDate, $endDate)
    {
        // dd($startDate, $endDate);
        $defultUnit = 2;
        return DB::table('daily_productions as x')
            ->select('prod_date', DB::raw('SUM(x.prod_qty) as achieve'))
            ->whereBetween('x.prod_date', [$startDate, $endDate])
            ->where('x.mr_operation_type_id', Line::OPR_SEWING)
            ->where('x.status', 'Out')
            ->where('x.hr_unit_id', $defultUnit)
            ->groupBy('prod_date')
            ->get()
            ->pluck('achieve', 'prod_date');
    }
    
    public function modalSummary(Request $request)
    {
        if ($request->has('dailyDate') && $request->has('paramName')) {
            $summaryDetails = [];
            $totalQty = 0; 
            switch ($request->paramName) {
                case 'Achiv.':
                case 'Achieved':
                    $summaryDetails = $this->getAchievedSummaryDetails($request->dailyDate);
                    break;
                case 'Targ':
                case 'Target':
                    $summaryDetails = $this->getTargetSummaryDetails($request->dailyDate);
                    break;
                case 'Pln.':
                case 'Plan':
                    $summaryDetails = $this->getPlanSummaryDetails($request->dailyDate);
                    break;
            } 
            $totalQty = $summaryDetails->sum('qty'); 
            return response()->json([
                'summaryDetails' => $summaryDetails,
                'totalQty' => $totalQty
            ]);
        }
    }

    private function getAchievedSummaryDetails($dailyDate)
    {
        // $defultUnit = auth()->user()->employee->as_unit_id ?? 1;
        $defultUnit = 2;
        return DB::table('daily_productions as dp')
            ->select('po.po_no', 'po.po_qty', 'po.po_ex_fty', 'o.order_code', 'dp.prod_qty as qty', 'hl.hr_line_name', 'stl.stl_no', 'mmc.clr_name')
            ->leftJoin('pt_sewing_daily_line_targets as pt', 'pt.id', '=', 'dp.pt_daily_line_target_id')
            ->leftJoin('mr_purchase_order as po', 'dp.po_id', '=', 'po.po_id')
            ->leftJoin('hr_line as hl', 'pt.hr_line_id', '=', 'hl.hr_line_id')
            ->leftJoin('mr_style as stl', 'dp.stl_id', '=', 'stl.stl_id')
            ->leftJoin('mr_material_color as mmc', 'dp.clr_id', '=', 'mmc.clr_id')
            ->leftJoin('mr_order_entry as o', 'dp.order_id', '=', 'o.order_id')
            ->where('dp.prod_date', $dailyDate)
            ->where('dp.hr_unit_id', $defultUnit)
            ->where('dp.mr_operation_type_id', Line::OPR_SEWING)
            ->where('dp.status', 'Out')
            ->where('dp.prod_qty', '>', 0)
            ->orderByDesc('dp.created_at')
            ->orderByDesc('dp.prod_date')
            ->get();
    }

    private function getTargetSummaryDetails($dailyDate)
    {
        // Fetch target details
        // $defultUnit = auth()->user()->employee->as_unit_id ?? 1;
        $defultUnit = 2;
        $targets = DB::table('pt_sewing_daily_line_targets as pt')
            ->select('pt.target_qty as qty', 'pt.id as pt_id', 'hl.hr_line_name')
            ->leftJoin('hr_line as hl', 'pt.hr_line_id', '=', 'hl.hr_line_id')
            ->where('pt.production_date', $dailyDate)
            ->where('pt.hr_unit_id', $defultUnit)
            ->where('pt.target_qty', '>', 0)
            ->where('pt.opr_id', Line::OPR_SEWING)
            ->get();

        // Extract target ids
        $ptIds = $targets->pluck('pt_id')->toArray();

        // Fetch daily productions details for the extracted target ids
        $dailyProductions = DB::table('daily_productions as dp')
            ->select('dp.pt_daily_line_target_id as pt_id', 'dp.stl_id', 'o.order_code', 'po.po_no', 'po.po_qty', 'po.po_ex_fty','stl.stl_no', 'mmc.clr_name')
            ->leftJoin('mr_order_entry as o', 'dp.order_id', '=', 'o.order_id')
            ->leftJoin('mr_purchase_order as po', 'dp.po_id', '=', 'po.po_id')
            ->leftJoin('mr_style as stl', 'dp.stl_id', '=', 'stl.stl_id')
            ->leftJoin('mr_material_color as mmc', 'dp.clr_id', '=', 'mmc.clr_id')
            ->whereIn('dp.pt_daily_line_target_id', $ptIds)
            ->get()
            ->keyBy('pt_id');

        // Merge target details with daily production details
        return $targets->map(function ($target) use ($dailyProductions) {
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

    private function getPlanSummaryDetails($dailyDate)
    {
        // $defultUnit = auth()->user()->employee->as_unit_id ?? 1;
        $defultUnit = 2;
        $query = DB::table('pt_sewing_daily_line_targets as pt')
            ->select('pt.plan_target as qty', 'pt.id as pt_id', 'hl.hr_line_name')
            ->leftJoin('hr_line as hl', 'pt.hr_line_id', '=', 'hl.hr_line_id')
            ->where('pt.hr_unit_id', $defultUnit)
            ->where('pt.production_date', $dailyDate)
            ->where('pt.plan_target', '>', 0)
            ->where('pt.opr_id', Line::OPR_SEWING)
            ->get();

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

        return collect($query)->map(function ($row) use ($dailyProductions) {
            $dpData = $dailyProductions[$row->pt_id] ?? null;
            return (object)[
                "qty" => $row->qty,
                "hr_line_name" => $row->hr_line_name,
                "stl_id" => $dpData->stl_id ?? null,
                "order_code" => $dpData->order_code ?? null,
                "po_no" => $dpData->po_no ?? null,
                "po_qty" => $dpData->po_qty ?? null,
                "po_ex_fty" => $dpData->po_ex_fty ?? null,
                "stl_no" => $dpData->stl_no ?? null,
                "clr_name" => $dpData->clr_name ?? null,
            ];
        });
    }

    public function monthlyTargetData(Request $request)
    {
        $defultUnit = 2;
        // return [];
        $selectedMonth = $request->input('selectedMonth');
        $startOfMonth = Carbon::parse($selectedMonth)->startOfMonth();
        $endOfMonth = Carbon::parse($selectedMonth)->endOfMonth();
        $currentDate = Carbon::parse($startOfMonth);
        $startDate = $currentDate->toDateString();
        $endDate = Carbon::parse($endOfMonth)->toDateString();
        $planTarget = $this->getDateRangePlanTarget($startDate, $endDate);
        $getAchieved = $this->getDateRangeAchieve($startDate, $endDate);
        $monthlyData = [];
        $weeklyData = [];
        $weekCounter = 1;
        $period = new \DatePeriod(
                 new \DateTime($startDate),
                 new \DateInterval('P1D'),
                 new \DateTime($endDate)
            );
        foreach ($period as $key => $dt) {
            $today = $dt->format('Y-m-d');
            $dayData = [
                'floor' => 'Week ' . $weekCounter,
                'plan' => 0,
                'target' => 0,
                'achieved' => 0,
            ];

            $dayData['plan'] = isset($planTarget[$today])?$planTarget[$today]->plan??0:0;
            $dayData['target'] = isset($planTarget[$today])?$planTarget[$today]->target??0:0;
            $dayData['achieved'] = $getAchieved[$today]??0;
            $weeklyData[$weekCounter][] = $dayData;
            if ($dt->format('w') == Carbon::FRIDAY) {
                $weekCounter++;
            }
        }
        
        foreach ($weeklyData as $week => $days) {
            $weekPlan = 0;
            $weekTarget = 0;
            $weekAchieved = 0;

            foreach ($days as $day) {
                $weekPlan += $day['plan'];
                $weekTarget += $day['target'];
                $weekAchieved += $day['achieved'];
            }

            $monthlyData[] = [
                'floor' => 'Week ' . $week,
                'plan' => $weekPlan,
                'target' => $weekTarget,
                'achieved' => $weekAchieved,
            ];
        }
        // dd($monthlyData);
        /////////////////////////////// Buyer wise production report /////////////////////////////////////////// 
        $from_date = date('Y-m-01', strtotime($selectedMonth));
        $to_date = date('Y-m-t', strtotime($selectedMonth)); 

        /*$query = DB::table('mr_purchase_order as a')
            ->select(
                'e.hr_unit_short_name as unit',
                'd.b_shortname as buyer',
                'c.stl_no',
                'b.order_code as order_no',
                'a.po_no',
                'b.unit_id',
                'b.mr_buyer_b_id as b_id',
                'c.stl_id',
                'b.order_id',
                'a.po_id',
                'a.po_ex_fty',
                'b.order_delivery_date',
                'a.po_qty',
                'b.order_qty',
                DB::raw("(SELECT SUM(dp.prod_qty) FROM daily_productions as dp WHERE dp.po_id = a.po_id AND dp.status = 'Out' AND dp.mr_operation_type_id = '1') as po_cutting"),
                DB::raw("(SELECT SUM(dp.prod_qty) FROM daily_productions as dp WHERE dp.po_id = a.po_id AND dp.status = 'Out' AND dp.mr_operation_type_id = '2') as po_sewing"),
                DB::raw("(SELECT SUM(dp.prod_qty) FROM daily_productions as dp WHERE dp.po_id = a.po_id AND dp.status = 'Out' AND dp.mr_operation_type_id = '9') as po_wash"),
                DB::raw("(SELECT SUM(dp.prod_qty) FROM daily_productions as dp WHERE dp.po_id = a.po_id AND dp.status = 'Out' AND dp.mr_operation_type_id = '3') as po_finishing"),
                DB::raw("(SELECT SUM(dp.packing_qty) FROM mbm_production.pr_po_packing as dp WHERE dp.po_id = a.po_id AND dp.lock_status = '1') as po_packing"),
                DB::raw("(SELECT DATE_FORMAT(dp.packing_date,'%Y-%m-%d') FROM mbm_production.pr_po_packing as dp WHERE dp.po_id = a.po_id AND dp.lock_status = '1' ORDER BY dp.id ASC LIMIT 1) as po_packing_date"),
                DB::raw("(SELECT SUM(dp.shift_qty) FROM mbm_production.pr_challan_child as dp WHERE dp.po_id = a.po_id) as po_ship_qty")
            )
            ->join('mr_order_entry as b', 'a.mr_order_entry_order_id', 'b.order_id')
            ->join('mr_style as c', 'b.mr_style_stl_id', 'c.stl_id')
            ->join('mr_buyer as d', 'b.mr_buyer_b_id', 'd.b_id')
            ->join('hr_unit as e', 'b.unit_id', 'e.hr_unit_id')
            ->whereNotNull('a.po_no')
            ->whereNotNull('a.po_qty')
            ->whereBetween('a.po_ex_fty', [$from_date, $to_date])
            ->orderBy('b.unit_id', 'asc')
            ->get();*/
        
        $query = [];
        $getPacking = DB::table('mbm_production.pr_challan_master as pcm')
            ->select('pcm.mr_buyer_b_id', DB::raw('SUM(pcc.shift_qty) as ship_qty'))
            ->leftJoin('mbm_production.pr_challan_child as pcc', 'pcm.id', 'pcc.pr_challan_master_id')
            ->whereBetween('pcm.challan_date', [$from_date, $to_date])
            ->where('pcm.unit_id', $defultUnit)
            ->groupBy('pcm.mr_buyer_b_id')
            ->get()
            ->pluck('ship_qty', 'mr_buyer_b_id');

        $getProduction = DB::table('daily_productions as dp')
            ->select('dp.order_id', 'dp.mr_operation_type_id as opr_id', 'dp.prod_qty', 'o.mr_buyer_b_id as b_id', DB::raw('CONCAT_WS("-", mr_buyer_b_id, mr_operation_type_id) as buyer_opr'))
            ->leftJoin('mr_order_entry as o', 'dp.order_id', 'o.order_id')
            ->whereBetween('dp.prod_date', [$from_date, $to_date])
            ->where('dp.status', 'Out')
            ->where('dp.prod_unit_id', $defultUnit)
            ->get();
        $buyer = buyer_by_id();
        $getProduction = collect($getProduction)->groupBy('b_id', true)
            ->map(function($b, $bk)use($getPacking, $buyer){
                $p = (object)[];
                $p->buyer_name = $buyer[$bk]->b_shortname;
                $opr = $b->groupBy('opr_id', true)->map(function($q){
                    return $q->sum('prod_qty')??0;
                });
                $opr[4] = (isset($getPacking[$bk]) && $getPacking[$bk] > 0)?$getPacking[$bk]:0;
                $p->sum = $opr->sum();
                $p->opr = $opr;
                return $p;
            })->sortByDesc('sum')->values();
        
        
        return response()->json(["monthlyData" => $monthlyData,"monthlyProd" => $getProduction, "from_date" => $from_date, "to_date" => $to_date]); 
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
    
    public function weeklyTargetData(Request $request)
    {
        $weeklyDate = Carbon::parse($request->input('weeklyDate'))->startOfWeek(Carbon::SATURDAY);
        $startOfWeek = $weeklyDate->toDateString();
        $endOfWeek = $weeklyDate->endOfWeek(Carbon::THURSDAY)->toDateString();
        $weeklyData = [];
        $currentDate = Carbon::parse($startOfWeek);
        while ($currentDate <= Carbon::parse($endOfWeek)) {
            $dayData = [
                'date' => $currentDate->toDateString(),
                'floor' => $currentDate->format('l'),
                'plan' => 0,
                'target' => 0,
                'achieved' => 0,
            ];

            $dayData['date'] = $currentDate->toDateString();
            $dayData['plan'] = $this->getDailyPlan($currentDate->toDateString());
            $dayData['target'] = $this->getDailyTarget($currentDate->toDateString());
            $dayData['achieved'] = $this->getDailyAchieved($currentDate->toDateString());
            $weeklyData[] = $dayData;
            $currentDate->addDay();
        }
        return response()->json(["weeklyData" => $weeklyData]); 
    }

    public function search()
    {
        $data['report_date'] = date('Y-m-d', strtotime('-1 day'));
        $data['current_date'] = date('Y-m-d');
        $data['unitList'] = collect(unit_by_id())->whereNotIn('hr_unit_id', [4,5,8,9,16])->pluck('hr_unit_short_name', 'hr_unit_id');
        return view('production.reports.index', compact('data'));
    }

    public function report(Request $request)
    {
        $input = $request->all();
        // get 3 unit data mbm, ceil, aql
        $value = array();
        $data['type'] = 'success';
        try {
            $date = date('Y-m-d', strtotime($request->date));
            $startDate = date('Y-m-01', strtotime($request->date));
            $endDate = $date;
            $getWeeks = $this->getWeekByDateRange([],$startDate, $endDate);
            
            // $getEmployee = DB::table("hr_as_basic_info")
            //     ->select('as_id', 'as_doj', 'as_status_date', 'as_status', 'as_emp_type_id', 'as_subsection_id', 'as_department_id', DB::raw("CASE WHEN as_unit_id IN (1,4,5) then 1 ELSE as_unit_id END AS as_unit_id"))
            //     //->whereIn('as_unit_id', [1,2,3,4,5])
            //     ->whereNotIn('as_status', [0])
            //     ->get()
            //     ->keyBy('as_id');

            $getEmployee = DB::table('hr_as_basic_info')
                ->select('as_id', 'as_doj', 'as_status_date', 'as_status', 'as_emp_type_id', 'as_subsection_id', 'as_department_id', DB::raw("CASE WHEN as_unit_id IN (1,4,5) then 1 ELSE as_unit_id END AS as_unit_id"))
                ->where('as_doj' , '<=', $date)
                ->where(function($q) use ($date){
                    $q->where(function($qa){
                        $qa->where('as_status',1);
                    });
                    $q->orWhere(function($qa) use ($date){
                        $qa->whereIn('as_status',[2,3,4,5,6,7,8]);
                        $qa->where('as_status_date' , '>', $date);
                    });
                })
                ->get()
                ->keyBy('as_id');
            
            $requirement = collect($getEmployee)->whereBetween('as_doj', [$startDate, $endDate])->groupBy('as_unit_id', true);

            $lefty = collect($getEmployee)->whereBetween('as_status_date', [$startDate, $endDate])->whereIn('as_status', [2,5])->groupBy('as_unit_id', true);

            $params = [];
            $params['unit'] = [1,2,3];
            $params['excludes']['as_department_id'] = [67];
            $params['excludes']['as_location'] = [12,13];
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
            /*$absent = DB::table("hr_absent")
                ->select('associate_id', DB::raw("CASE WHEN hr_unit IN (1,4,5) then 1 ELSE hr_unit END AS hr_unit"))
                ->where('date', $date)
                ->get();
            $absentUnit = collect($absent)->groupBy('hr_unit', true)->map(function($q){
                return $q->count();
            });*/
            $absentUnit = [];
            $employeeOnroll = collect($getEmp)->groupBy('as_unit_id', true)->map(function($q){
                return $q->count();
            });
            
            $value['MBM'] = $this->getProData($mbmData, $absentUnit[1]??0, $employeeOnroll[1]??0);
            $value['CEIL'] = $this->getProData($ceilData, $absentUnit[2]??0, $employeeOnroll[2]??0);
            $value['AQL'] = $this->getProData($aqlData, $absentUnit[3]??0, $employeeOnroll[3]??0);

            // shipping status
            $shipmentPo = DB::table('mr_purchase_order AS po')
                ->select('po.po_id', 'o.unit_id', 'o.order_qty', 'po.po_ex_fty')
                ->leftJoin('mr_order_entry AS o', 'po.mr_order_entry_order_id', 'o.order_id')
                ->whereBetween('po.po_ex_fty', [$startDate, $endDate])
                ->get()
                ->groupBy('unit_id', true);
            
            // production status
            $production = DB::table('group_production_status')
                ->select('unit_id', 'production_date', 'prod_plan', 'prod_achive', 'sah_plan', 'sah_achive', 'eff_plan', 'eff_achive', 'hour_plan', 'cm_plan', 'cm_achive')
                ->whereBetween('production_date', [$startDate, $endDate])
                ->get()
                ->groupBy('unit_id', true);
            $dailyProd = DB::table('daily_productions')
                ->select('prod_unit_id', 'prod_qty', 'status', 'prod_date')
                ->whereBetween('prod_date', [$startDate, $endDate])
                ->where('mr_operation_type_id', 2)
                ->get()
                ->groupBy('prod_unit_id', true);

            $dailyProdSt = collect($dailyProd)->map(function($q){
                return collect($q)->groupBy('status', true);
            });

            $dailyProdUnit = collect($dailyProdSt)->map(function($q){
                return collect($q)->map(function($p){
                    return collect($p)->sum('prod_qty')??0;
                });
            });
            // dd($dailyProdUnit);
            $dailyProdDate = collect($dailyProdSt)->map(function($q){
                return collect($q)->map(function($p){
                        return collect($p)->groupBy('prod_date', true)
                            ->map(function($r){
                                return collect($r)->sum('prod_qty')??0;
                            });
                    });
            });
            // dd($dailyProdSt, $dailyProdDate);
            $unit = collect(unit_by_id())->whereNotIn('hr_unit_id', [4,5,8,9,16])->pluck('hr_unit_id', 'hr_unit_short_name');
            
            // get shipment archive
            $getShipData = $this->getShipmentDateWiseInfo($startDate, $endDate);
            $shipData = collect($getShipData)->map(function($q){
                $q->ex_fty = $q->ex_fty != null?date('Y-m-d', strtotime($q->ex_fty)):'';
                if($q->unit == 'MBM'){
                    $q->unit_id = 1;
                }elseif($q->unit == 'CEG'){
                    $q->unit_id = 2;
                }elseif($q->unit == 'AQL'){
                    $q->unit_id = 3;
                }else{
                    $q->unit_id = 8;
                }
                return $q;
            })->groupBy('unit_id', true);

            // shipment section
            $dailyShip = collect($getShipData)->where('ex_fty', $date);
            $dailyShip = collect($dailyShip)->groupBy('unit', true)->map(function($q){
                return $q->first();
            });
            $cumulativeShip = collect($getShipData)->groupBy('unit', true)->map(function($q){
                $b = (object)[];
                $b->pcs = $q->sum('pcs')??0;
                $b->value = $q->sum('value')??0;
                return $b;
            });

            // $dailyShip = $this->getShipmentInfo($date, $date);
            // $dailyShip = collect($dailyShip)->groupBy('unit', true)->map(function($q){
            //     return $q->first();
            // });
            // $cumulativeShip = $this->getShipmentInfo($startDate, $endDate);
            // $cumulativeShip = collect($cumulativeShip)->groupBy('unit', true)->map(function($q){
            //     return $q->first();
            // });

            $productionInfo = collect($unit)->map(function($q, $k)use($date, $production, $requirement, $lefty, $value, $shipmentPo, $getWeeks, $shipData, $dailyProdDate, $dailyProdSt, $dailyProdUnit){
                $p = (object)[];
                $prod = null;
                if(isset($production[$q])){
                    $prod = collect($production[$q])->where('production_date', $date)->first()??null;
                    if($prod != null){
                        $prod = (array)$prod;
                        /*$prod['prod_divi'] = $prod['prod_achive'] - $prod['prod_plan'];
                        $prod['prod_divi_per'] = 0;
                        if($prod['prod_divi'] != 0 && $prod['prod_plan'] != 0){
                            $prod['prod_divi_per'] = number_format((float)($prod['prod_divi']/$prod['prod_plan'])*100??0, 2, '.', '');
                        }elseif($prod['prod_plan'] == 0){
                            $prod['prod_divi_per'] = 100.00;
                        }*/
                        $prod['cm_divi'] = round($prod['cm_achive'] - $prod['cm_plan']);
                        $prod['cm_divi_per'] = 0;
                        if($prod['cm_divi'] != 0 && $prod['cm_plan'] != 0){
                            $prod['cm_divi_per'] = number_format((float)($prod['cm_divi']/$prod['cm_plan'])*100??0, 2, '.', '');
                        }elseif($prod['cm_plan'] == 0){
                            $prod['cm_divi_per'] = 0.00;
                        }
                        $prod['sah_divi'] = $prod['sah_achive'] - $prod['sah_plan'];
                        $prod['sah_divi_per'] = 0;
                        if($prod['sah_divi'] != 0 && $prod['sah_plan'] != 0){
                            $prod['sah_divi_per'] = number_format((float)($prod['sah_divi']/$prod['sah_plan'])*100??0, 2, '.', '');
                        }elseif($prod['sah_plan'] == 0){
                            $prod['sah_divi_per'] = 100.00;
                        }
                        $prod['eff_divi'] = $prod['eff_achive'] - $prod['eff_plan'];
                        $prod['eff_divi_per'] = 0;
                        if($prod['eff_divi'] != 0 && $prod['eff_plan'] != 0){
                            $prod['eff_divi_per'] = number_format((float)($prod['eff_divi']/$prod['eff_plan'])*100??0, 2, '.', '');
                        }elseif($prod['eff_plan'] == 0){
                            $prod['eff_divi_per'] = 100.00;
                        }
                        
                    }
                }
                if($prod == null){
                    $prod = [
                        'prod_plan' => 0,
                        'prod_achive' => 0,
                        'prod_divi' => 0,
                        'prod_divi_per' => 0,
                        'cm_plan' => 0,
                        'cm_achive' => 0,
                        'cm_divi' => 0,
                        'cm_divi_per' => 0,
                        'sah_plan' => 0,
                        'sah_achive' => 0,
                        'sah_divi' => 0,
                        'sah_divi_per' => 0,
                        'eff_plan' => 0,
                        'eff_achive' => 0,
                        'eff_divi' => 0,
                        'eff_divi_per' => 0,
                        'hour_plan' => 0,
                    ];
                }
                if(isset($dailyProdDate[$q])){
                    $prod['prod_plan'] = isset($dailyProdDate[$q]['In'])?$dailyProdDate[$q]['In'][$date]??0:0;
                    $prod['prod_achive'] = isset($dailyProdDate[$q]['Out'])?$dailyProdDate[$q]['Out'][$date]??0:0;
                    $prod['prod_divi'] = $prod['prod_achive'] - $prod['prod_plan'];
                    $prod['prod_divi_per'] = 0;
                    if($prod['prod_divi'] != 0 && $prod['prod_plan'] != 0){
                        $prod['prod_divi_per'] = number_format((float)($prod['prod_divi']/$prod['prod_plan'])*100??0, 2, '.', '');
                    }elseif($prod['prod_plan'] == 0){
                        $prod['prod_divi_per'] = 100.00;
                    }
                }
                

                $prod['hour_achive'] = $value[$k]['ot_hour']??0;
                $prod['hour_divi'] = number_format((float)$prod['hour_plan'] - $prod['hour_achive'], 2, '.', '');
                $prod['hour_divi_per'] = 0;
                if($prod['hour_divi'] != 0 && $prod['hour_plan'] !=0){
                    $prod['hour_divi_per'] = number_format((float)($prod['hour_divi']/$prod['hour_plan'])*100??0, 2, '.', '');
                }elseif($prod['hour_plan'] !=0){
                    $prod['hour_divi_per'] = -100.00;
                }
                // dd($prod);
                // $p->daily = $prod;
                $p = (object)$prod;
                // requirement
                
                if(isset($requirement[$q])){
                    $p->requirement = collect($requirement[$q])->where('as_doj', $date)->count()??0;
                    $p->cumulative_requirement = collect($requirement[$q])->count()??0;
                }else{
                    $p->requirement = 0;
                    $p->cumulative_requirement = 0;
                }

                // lefty
                if(isset($lefty[$q])){
                    $p->lefty = collect($lefty[$q])->where('as_status_date', $date)->count()??0;
                    $p->cumulative_lefty = collect($lefty[$q])->count()??0;
                }else{
                    $p->lefty = 0;
                    $p->cumulative_lefty = 0;
                }
                // shipping po
                if(isset($shipmentPo[$q])){
                    $p->ship_plan = collect($shipmentPo[$q])->where('po_ex_fty', $date)->sum('order_qty')??0;
                    $p->cumulative_ship_plan = collect($shipmentPo[$q])->sum('order_qty')??0;
                }else{
                    $p->ship_plan = 0;
                    $p->cumulative_ship_plan = 0;
                }

                $totalDay = isset($production[$q])?collect($production[$q])->count():0;
                // production section 
                // $p->cumulative_prod_plan = isset($production[$q])?collect($production[$q])->sum('prod_plan'):0;
                // $p->cumulative_prod_achive = isset($production[$q])?collect($production[$q])->sum('prod_achive'):0;
                $p->cumulative_prod_plan = isset($dailyProdUnit[$q])?$dailyProdUnit[$q]['In']??0:0;
                $p->cumulative_prod_achive = isset($dailyProdUnit[$q])?$dailyProdUnit[$q]['Out']??0:0;
                $p->cumulative_prod_divi = ($p->cumulative_prod_achive - $p->cumulative_prod_plan)??0;
                $p->cumulative_prod_divi_per = 0;
                if($p->cumulative_prod_divi != 0 && $p->cumulative_prod_plan != 0){
                    $p->cumulative_prod_divi_per = number_format((float)($p->cumulative_prod_divi/$p->cumulative_prod_plan)*100??0, 2, '.', '');
                }elseif($p->cumulative_prod_plan == 0){
                    $p->cumulative_prod_divi_per = 100.00;
                }
                // cm section
                $p->cumulative_cm_plan = isset($production[$q])?round(collect($production[$q])->sum('cm_plan')):0;
                $p->cumulative_cm_achive = isset($production[$q])?round(collect($production[$q])->sum('cm_achive')):0;
                $p->cumulative_cm_divi = round($p->cumulative_cm_achive - $p->cumulative_cm_plan)??0;
                $p->cumulative_cm_divi_per = 0;
                if($p->cumulative_cm_divi != 0 && $p->cumulative_cm_plan != 0){
                    $p->cumulative_cm_divi_per = number_format((float)($p->cumulative_cm_divi/$p->cumulative_cm_plan)*100??0, 2, '.', '');
                }elseif($p->cumulative_cm_plan == 0){
                    $p->cumulative_cm_divi_per = 0.00;
                }

                // SAH section
                $p->cumulative_sah_plan = isset($production[$q])?collect($production[$q])->sum('sah_plan'):0;
                $p->cumulative_sah_achive = isset($production[$q])?collect($production[$q])->sum('sah_achive'):0;
                $p->cumulative_sah_divi = ($p->cumulative_sah_achive - $p->cumulative_sah_plan)??0;
                $p->cumulative_sah_divi_per = 0;
                if($p->cumulative_sah_divi != 0 && $p->cumulative_sah_plan != 0){
                    $p->cumulative_sah_divi_per = number_format((float)($p->cumulative_sah_divi/$p->cumulative_sah_plan)*100??0, 2, '.', '');
                }elseif($p->cumulative_sah_plan == 0){
                    $p->cumulative_sah_divi_per = 100.00;
                }

                // efficiency section
                $cEffPlan = isset($production[$q])?collect($production[$q])->sum('eff_plan'):0;
                $cEffAchive = isset($production[$q])?collect($production[$q])->sum('eff_achive'):0;
                $p->cumulative_eff_plan = $cEffPlan > 0?number_format((float)$cEffPlan/$totalDay, 2, '.', ''):0;
                $p->cumulative_eff_achive = $cEffAchive > 0?number_format((float)$cEffAchive/$totalDay, 2, '.', ''):0;
                $p->cumulative_eff_divi = number_format((float)($p->cumulative_eff_achive - $p->cumulative_eff_plan)??0, 2, '.', '');
                $p->cumulative_eff_divi_per = 0;
                if($p->cumulative_eff_divi != 0 && $p->cumulative_eff_plan != 0){
                    $p->cumulative_eff_divi_per = number_format((float)($p->cumulative_eff_divi/$p->cumulative_eff_plan)*100??0, 2, '.', '');
                }elseif($p->cumulative_eff_plan == 0){
                    $p->cumulative_eff_divi_per = 100.00;
                }

                $p->productionWeek = [];
                $p->sahWeek = [];
                $p->effWeek = [];
                $p->shipWeek = [];
                $p->cmWeek = [];
                // dd($getWeeks);
                foreach ($getWeeks as $wkey => $wvalue) {
                    // weekly production
                    // $proPlan = isset($production[$q])?collect($production[$q])->whereBetween('production_date', [$wvalue['start_date'], $wvalue['end_date']])->sum('prod_plan'):0;
                    // $p->productionWeek[$wkey]['plan'] = $proPlan;
                    // $p->productionWeek[$wkey]['achive'] = isset($production[$q])?collect($production[$q])->whereBetween('production_date', [$wvalue['start_date'], $wvalue['end_date']])->sum('prod_achive'):0;

                    $proPlan = isset($dailyProdSt[$q]['In'])?collect($dailyProdSt[$q]['In'])->whereBetween('prod_date', [$wvalue['start_date'], $wvalue['end_date']])->sum('prod_qty'):0;
                    $p->productionWeek[$wkey]['plan'] = $proPlan;
                    $p->productionWeek[$wkey]['achive'] = isset($dailyProdSt[$q]['Out'])?collect($dailyProdSt[$q]['Out'])->whereBetween('prod_date', [$wvalue['start_date'], $wvalue['end_date']])->sum('prod_qty'):0;

                    $proDivi = ((float)$p->productionWeek[$wkey]['achive'] - (float)$proPlan)??0;
                    $p->productionWeek[$wkey]['divi'] = $proDivi;
                    if($proDivi != 0 && $proPlan != 0){
                        $p->productionWeek[$wkey]['divi_per'] = number_format((float)($proDivi/$proPlan)*100??0, 2, '.', '');
                    }elseif($proDivi == 0){
                        $p->productionWeek[$wkey]['divi_per'] = 100.00;
                    }
                    // summery of weekly production
                    // $p->

                    // weekly cm
                    $cmPlan = isset($production[$q])?collect($production[$q])->whereBetween('production_date', [$wvalue['start_date'], $wvalue['end_date']])->sum('cm_plan'):0;
                    $p->cmWeek[$wkey]['plan'] = $cmPlan;
                    $p->cmWeek[$wkey]['achive'] = isset($production[$q])?collect($production[$q])->whereBetween('production_date', [$wvalue['start_date'], $wvalue['end_date']])->sum('cm_achive'):0;
                    $cmDivi = ((float)$p->cmWeek[$wkey]['achive'] - (float)$cmPlan)??0;
                    $p->cmWeek[$wkey]['divi'] = $cmDivi;
                    if($cmDivi != 0 && $cmPlan !=0){
                        $p->cmWeek[$wkey]['divi_per'] = number_format((float)($cmDivi/$cmPlan)*100??0, 2, '.', '');
                    }elseif($cmDivi == 0){
                        $p->cmWeek[$wkey]['divi_per'] = 100.00;
                    }

                    // weekly sah
                    $sahPlan = isset($production[$q])?collect($production[$q])->whereBetween('production_date', [$wvalue['start_date'], $wvalue['end_date']])->sum('sah_plan'):0;
                    $p->sahWeek[$wkey]['plan'] = $sahPlan;
                    $p->sahWeek[$wkey]['achive'] = isset($production[$q])?collect($production[$q])->whereBetween('production_date', [$wvalue['start_date'], $wvalue['end_date']])->sum('sah_achive'):0;
                    $sahDivi = ((float)$p->sahWeek[$wkey]['achive'] - (float)$sahPlan)??0;
                    $p->sahWeek[$wkey]['divi'] = $sahDivi;
                    if($sahDivi != 0 && $sahPlan != 0){
                        $p->sahWeek[$wkey]['divi_per'] = number_format((float)($sahDivi/$sahPlan)*100??0, 2, '.', '');
                    }elseif($sahDivi == 0){
                        $p->sahWeek[$wkey]['divi_per'] = 100.00;
                    }

                    // weekly eff
                    $effPlan = isset($production[$q])?collect($production[$q])->whereBetween('production_date', [$wvalue['start_date'], $wvalue['end_date']])->sum('eff_plan'):0;
                    $p->effWeek[$wkey]['plan'] = $effPlan;
                    $p->effWeek[$wkey]['achive'] = isset($production[$q])?collect($production[$q])->whereBetween('production_date', [$wvalue['start_date'], $wvalue['end_date']])->sum('eff_achive'):0;
                    $effDivi = ((float)$p->effWeek[$wkey]['achive'] - (float)$effPlan)??0;
                    $p->effWeek[$wkey]['divi'] = $effDivi;
                    if($effDivi != 0 && $effPlan != 0){
                        $p->effWeek[$wkey]['divi_per'] = number_format((float)($effDivi/$effPlan)*100??0, 2, '.', '');
                    }elseif($effDivi == 0){
                        $p->effWeek[$wkey]['divi_per'] = 100.00;
                    }

                    // weekly ship
                    $shipArchive = isset($shipData[$q])?collect($shipData[$q])->whereBetween('ex_fty', [$wvalue['start_date'], $wvalue['end_date']])->sum('pcs'):0;
                    
                    $shipPlan = isset($shipmentPo[$q])?collect($shipmentPo[$q])->whereBetween('po_ex_fty', [$wvalue['start_date'], $wvalue['end_date']])->sum('order_qty'):0;
                    $p->shipWeek[$wkey]['plan'] = $shipPlan;
                    $p->shipWeek[$wkey]['achive'] = $shipArchive;
                    $shipDivi = ((float)$p->shipWeek[$wkey]['achive'] - (float)$shipPlan)??0;
                    $p->shipWeek[$wkey]['divi'] = $shipDivi;
                    if($shipDivi != 0 && $shipPlan != 0){
                        $p->shipWeek[$wkey]['divi_per'] = number_format((float)($shipDivi/$shipPlan)*100??0, 2, '.', '');
                    }elseif($shipDivi == 0){
                        $p->shipWeek[$wkey]['divi_per'] = 100.00;
                    }
                }

                // hourly section
                $hourPlan = $totalDay * ($prod['hour_plan']??0);
                $p->cumulative_hour_plan = (float)$hourPlan??0;
                $p->cumulative_hour_achive = $value[$k]['cumulaOtHour']??0;
                $p->cumulative_hour_divi = number_format((float)$p->cumulative_hour_plan - (float)$p->cumulative_hour_achive, 2, '.', '');
                $p->cumulative_hour_divi_per = 0;
                if($p->cumulative_hour_divi != 0 && $p->cumulative_hour_plan !=0){
                    $p->cumulative_hour_divi_per = number_format((float)($p->cumulative_hour_divi/$p->cumulative_hour_plan)*100??0, 2, '.', '');
                }elseif($p->cumulative_hour_plan ==0){
                    $p->cumulative_hour_divi_per = -100.00;
                }
                return $p;
            });
            
            $mbmDaPla = $productionInfo['MBM']->ship_plan??0;
            $mbmDaAct = $dailyShip['MBM']->pcs??0;
            $mbmCumPla = $productionInfo['MBM']->cumulative_ship_plan??0;
            $mbmCumAct = $cumulativeShip['MBM']->pcs??0;
            $ship['MBM'] = [
                'daily_pcs' => $dailyShip['MBM']->pcs??0,
                'daily_vari' => $mbmDaAct - $mbmDaPla,
                'daily_value' => $dailyShip['MBM']->value??0,
                'cumulative_pcs' => $cumulativeShip['MBM']->pcs??0,
                'cumulative_vari' => $mbmCumAct - $mbmCumPla,
                'cumulative_value' => $cumulativeShip['MBM']->value??0
            ];

            $cegDaPla = $productionInfo['CEIL']->ship_plan??0;
            $cegDaAct = $dailyShip['CEG']->pcs??0;
            $cegCumPla = $productionInfo['CEIL']->cumulative_ship_plan??0;
            $cegCumAct = $cumulativeShip['CEG']->pcs??0;
            $ship['CEIL'] = [
                'daily_pcs' => $dailyShip['CEG']->pcs??0,
                'daily_value' => $dailyShip['CEG']->value??0,
                'daily_vari' => $cegDaAct - $cegDaPla,
                'cumulative_pcs' => $cumulativeShip['CEG']->pcs??0,
                'cumulative_vari' => $cegCumAct - $cegCumPla,
                'cumulative_value' => $cumulativeShip['CEG']->value??0
            ];

            $aqlDaPla = $productionInfo['AQL']->ship_plan??0;
            $aqlDaAct = $dailyShip['AQL']->pcs??0;
            $aqlCumPla = $productionInfo['AQL']->cumulative_ship_plan??0;
            $aqlCumAct = $cumulativeShip['AQL']->pcs??0;
            $ship['AQL'] = [
                'daily_pcs' => $dailyShip['AQL']->pcs??0,
                'daily_value' => $dailyShip['AQL']->value??0,
                'daily_vari' => $aqlDaAct - $aqlDaPla,
                'cumulative_pcs' => $cumulativeShip['AQL']->pcs??0,
                'cumulative_vari' => $aqlCumAct - $aqlCumPla,
                'cumulative_value' => $cumulativeShip['AQL']->value??0
            ];

            $ship['tDailyVaria'] = collect($ship)->sum('daily_vari')??0;
            $ship['tCumulativeVaria'] = collect($ship)->sum('cumulative_vari')??0;

            $value['prodSta'] = $productionInfo;
            $value['ship'] = $ship;
            $value['getWeeks'] = $getWeeks;
            // dd($productionInfo);
            
            $data['value'] = $value;
            return response()->json($data);
        } catch (\Exception $e) {
            $data['type'] = 'error';
            $data['message'] = $e->getMessage();
            return response()->json($data);
        }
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
        //$opr = [138,214,216,219,229,231,306,343,349,351,353,356,378,373];
        $opr = ($groupSub[138]??0)+($groupSub[214]??0)+($groupSub[216]??0)+($groupSub[219]??0)+($groupSub[229]??0)+($groupSub[231]??0)+($groupSub[306]??0)+($groupSub[343]??0)+($groupSub[349]??0)+($groupSub[351]??0)+($groupSub[353]??0)+($groupSub[356]??0)+($groupSub[378]??0)+($groupSub[373]??0);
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
        $avgOt = numberToTimeClockFormat(round($ot/($otEmp == 0?1:$otEmp),2));
        $avgWorkingHour = numberToTimeClockFormat(round($cumulaWorkingHour/($present == 0?1:$present),2));
        
        return [
            'worker' => $otEmp,
            'staff_mana' => collect($proData)->whereIn('as_emp_type_id', [1,2])->count(),
            'total' => $present,
            'ot' => $otHour,
            'ot_hour' => str_replace(':', '.', $otHour),
            'working_hour' => $workingHour,
            'cumulaWorkingHour' => $cumulaWorkingHourMin,
            'avgWorkingHour' => $avgWorkingHour,
            'avgOt' => $avgOt,
            'avgOtHour' => str_replace(':', '.', $avgOt),
            'cumulaOt' => $cumulaOt,
            'cumulaOtHour' => str_replace(':', '.', $cumulaOt),
            'absentPer' => $absCount > 0 && $totalEmp > 0? round(($absCount/$totalEmp)*100,2):0,
            'mmr' => round(($present/($opr < 1?1:$opr)),2),
            'total_emp' => $totalEmp,
            'total_vari' => round($totalEmp - $present)
        ];
    }

    public function getAttendanceData($tableName, $startDate, $date, $holidayOT, $leave, $employee)
    {
        $cumulativeOt = DB::table($tableName)
            ->select('ot_hour')
            ->whereBetween('in_date', [$startDate,$date])
            ->where('ot_hour', '>', 0)
            ->sum('ot_hour');

        $cumulativeWorking = DB::table($tableName)
            ->selectRaw('round(sum((TIMESTAMPDIFF(MINUTE,in_time, out_time ) - 30)/60),2) as hours')
            ->whereBetween('in_date', [$startDate,$date])
            ->pluck('hours')
            ->first();

        $data = DB::table($tableName)
            ->select('as_id', 'ot_hour', 'in_time', 'out_time')
            ->where('in_date', $date)
            ->get();
        $present = collect($data)->pluck('as_id')->unique();
        $present = collect($present)->map(function($q, $i)use($employee) {
            return $employee[$q]->associate_id??null;
        })->filter()->toArray();
        $otButHoliday = collect($holidayOT['ot'])->diff($present);
        $holiday = collect($holidayOT['holiday'])->merge($otButHoliday)->toArray();
        $empIds = collect($employee)->pluck('associate_id');
        $removePresent = collect($empIds)->diff($present);
        $removeHoliday = collect($removePresent)->diff($holiday);
        $removeLeave = collect($removeHoliday)->diff($leave);
        $absentCount = count($removeLeave)??0;
        $att = collect($data)->map(function($q)use($employee){
            if(isset($employee[$q->as_id])){
                $q->as_emp_type_id = $employee[$q->as_id]->as_emp_type_id??'';
                $q->as_ot = $employee[$q->as_id]->as_ot??'';
                $q->as_section_id = $employee[$q->as_id]->as_section_id??'';
                $q->as_subsection_id = $employee[$q->as_id]->as_subsection_id??'';
                $q->as_department_id = $employee[$q->as_id]->as_department_id??'';
                $q->as_designation_id = $employee[$q->as_id]->as_designation_id??'';
                if($q->in_time != null && $q->out_time != null){
                    $starttimestamp = strtotime($q->in_time);
                    $endtimestamp = strtotime($q->out_time);
                    $q->working_hour = abs($endtimestamp - $starttimestamp)/3600;
                }else{
                    $q->working_hour = 0;
                }
                unset($q->in_time, $q->out_time);
                return $q;
            }
            
        })->filter();
        return [
            'cumulativeOt' => $cumulativeOt,
            'cumulativeWorking' => $cumulativeWorking,
            'att' =>$att,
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
        if(strtotime($startDate) > strtotime($endDate)){
            return $dates;
        }else{
            $endModifyDate = date('Y-m-d', strtotime('+6 days', strtotime($startDate)));
            if(strtotime($endModifyDate) > strtotime($endDate)){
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
            ->where('remarks','Holiday')
            ->pluck('as_id');

        $ot = collect($roaster)
            ->where('remarks','OT')
            ->pluck('as_id');

        // check is there any global holiday
        $holidayUnits = $this->attendanceRepository->getHolidayPlanner($date);
        if(count($holidayUnits) > 0){
            $shiftEmployee = collect($employees)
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

    public function getDashHolidayRoaster($date, $associate)
    {
        return DB::table('holiday_roaster')
            ->select('remarks','as_id')
            ->where('date', $date)
            ->whereIn('as_id', $associate)
            ->get()
            ->keyBy('as_id');
    }

    private function line_target_data()
    {   
        $unit = auth()->user()->employee->as_unit_id??1;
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

                    ->where('d.mr_operation_type_id', 2)
                    ->where('d.prod_qty', '>', '0')
                    ->where('a.hr_unit_id', 2)
                    ->where('c.hr_line_id', 441)
                    ->whereBetween('a.production_date', ["2023-11-01", "2023-11-30"])
                    ->orderByRaw('CAST(c.hr_line_name AS UNSIGNED) ASC')
                    ->get();
        // dd($query);
        $line_target_data = $query->groupBy(['hr_floor_name', 'hr_line_name']);

        $line_target_data_2 = $query->groupBy('d_prod_date');

        $monthYear = Carbon::parse("2023-11-02")->format('Y-m');
        $line_loading_plan = DB::table('line_loading_plan')->where('unit_id', 2)->where('plan_month_year', $monthYear)->whereIn('line_id', $query->pluck('hr_line_id')->unique())->get();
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
                    
                $d['efficiency_percentage'] = (((float)$d['output_qty'] * (float)$d['production_smv'] / 60) / (float)$d['total_man_hrs']) * 100?? 0;
            } else {
                $d['efficiency_percentage'] = (collect($d['man_hrs'])->sum('calcResMin') / 60) != 0 ? ((($d['output_qty'] * $d['production_smv']) / 60) / (collect($d['man_hrs'])->sum('calcResMin') / 60)) * 100 : 0;
            }

            $d['efficiency_percentage'] = ($calcResMin / 60) != 0 ? ((($d['output_qty'] * $d['production_smv']) / 60) / ($calcResMin / 60)) * 100 : 0;
            // $d['efficiency_percentage'] = number_format((float) ($d['efficiency_percentage']), 2, '.', ''); 

            return $d;

        })->values();

        $data['value'] = $line_target_data_2;
        $data['unit_name'] = unit_by_id()[$unit]['hr_unit_short_name'];
        $data['start_date'] = "2023-11-01";
        $data['end_date'] = "2023-11-31";

        return $data;
    }

    public function receivable_vs_shipped_report($input)
    {
        $unit_id = isset($input['unit_id']) ? $input['unit_id'] : null;
        $unit_name = isset($input['unit_name']) ? $input['unit_name'] : null;
        $buyer_ids = isset($input['buyers']) ? $input['buyers'] : [];
        $from_date = isset($input['from_date']) ? $input['from_date'] : date('Y-m-01');
        $to_date = isset($input['to_date']) ? $input['to_date'] : date('Y-m-t');
        $date_type = isset($input['date_type']) ? $input['date_type'] : 1;
        // dd($unit_id,$unit_name,$from_date,$to_date,$date_type,$buyer_ids);
        $master_data = DB::table('mr_purchase_order as x')
        ->leftJoin('mr_order_entry as o','x.mr_order_entry_order_id','o.order_id')
        // ->leftJoin('hr_unit as hu','o.unit_id','hu.hr_unit_id')
        ->leftJoin('mr_buyer as mb', 'o.mr_buyer_b_id','mb.b_id')
        ->leftJoin('mr_country as des', 'x.po_delivery_country','des.cnt_id')
        ->leftJoin('mbmcomm.export_child_po_info as epo', 'x.po_id','epo.mr_purchase_order_id')
        ->leftJoin('mbmcomm.export_master as e', 'epo.export_master_id','e.id')
        ->leftJoin('cm_file as file', 'e.file_id', '=', 'file.id')
        ->leftJoin('hr_unit as hu', 'file.hr_unit', '=', 'hu.hr_unit_id')
        ->leftJoin('cm_sales_contract as sc', 'e.cm_sales_contract_id', 'sc.id')
        ->leftJoin('bank as lean_bnk', 'sc.lc_open_bank_id', '=', 'lean_bnk.id')
        ->leftJoin('mbmcomm.elc as elc', 'e.elc_id', 'elc.id')
        ->leftJoin('bank as leanb', 'elc.lean_bank_id', '=', 'leanb.id')
        ->selectRaw("x.po_id,hu.hr_unit_short_name as unit,(CASE WHEN mb.b_shortname = 'LEVIS' THEN 'LVI'
            WHEN mb.b_shortname = 'H&M' THEN 'HNM'
            WHEN mb.b_shortname = 'G-STAR' THEN 'GST'
            WHEN mb.b_shortname = 'TOPTEN' THEN 'TEN'
            WHEN mb.b_shortname = 'SANMAR' THEN 'SMR'
            WHEN mb.b_shortname = 'JAAGO' THEN 'JGO'
            WHEN mb.b_shortname = 'Next' THEN 'NXT'
            WHEN mb.b_shortname = 'L&F' THEN 'LNF'
            WHEN mb.b_shortname = 'K&F' THEN 'KNF'
            ELSE mb.b_shortname END) as buyer,o.order_code,x.po_no,x.po_qty,x.selling_fob,
            REPLACE(FORMAT(x.po_qty * x.selling_fob,2),',','') as value,des.cnt_name,x.po_ex_fty,
            mb.ageing as buyer_ageing,(CASE WHEN mb.b_shortname = 'LEVIS' AND (
            des.cnt_name = 'Turkey'
            OR des.cnt_name = 'India'
            OR des.cnt_name = 'Pakistan'
            OR des.cnt_name = 'Brazil'
            OR des.cnt_name = 'Egypt'
            OR des.cnt_name = 'Lebanon'
            OR des.cnt_name = 'Monaco'
            OR des.cnt_name = 'China'
            OR des.cnt_name = 'Algeria'
            OR des.cnt_name = 'United Arab Emirates'
            OR des.cnt_name = 'Saudi Arabia'
            OR des.cnt_name = 'Guam'
            OR des.cnt_name = 'Libya'
            OR des.cnt_name = 'Singapore'
            OR des.cnt_name = 'Vietnam'
            OR des.cnt_name = 'Qatar'
            OR des.cnt_name = 'Iraq') THEN DATE_ADD(x.po_ex_fty,INTERVAL 90 DAY)
            WHEN mb.b_shortname = 'H&M' AND (des.cnt_name = 'Chile'
            OR des.cnt_name = 'Taiwan'
            OR des.cnt_name = 'India'
            OR des.cnt_name = 'Philippines'
            OR des.cnt_name = 'Serbia'
            OR des.cnt_name = 'Peru'
            OR des.cnt_name = 'Korea'
            OR des.cnt_name = 'Canada'
            ) THEN LAST_DAY(DATE_ADD(x.po_ex_fty,INTERVAL 63 DAY))
            ELSE DATE_ADD(x.po_ex_fty, INTERVAL (10 + mb.ageing) DAY) END) as expected_dt,
            (CASE WHEN mb.b_shortname = 'LEVIS' AND (
                des.cnt_name = 'Turkey'
                OR des.cnt_name = 'India'
                OR des.cnt_name = 'Pakistan'
                OR des.cnt_name = 'Brazil'
                OR des.cnt_name = 'Egypt'
                OR des.cnt_name = 'Lebanon'
                OR des.cnt_name = 'Monaco'
                OR des.cnt_name = 'China'
                OR des.cnt_name = 'Algeria'
                OR des.cnt_name = 'United Arab Emirates'
                OR des.cnt_name = 'Saudi Arabia'
                OR des.cnt_name = 'Guam'
                OR des.cnt_name = 'Libya'
                OR des.cnt_name = 'Singapore'
                OR des.cnt_name = 'Vietnam'
                OR des.cnt_name = 'Qatar'
                OR des.cnt_name = 'Iraq') THEN DATE_ADD(e.ex_factory_date,INTERVAL 90 DAY)
                WHEN mb.b_shortname = 'H&M' AND (des.cnt_name = 'Chile'
                OR des.cnt_name = 'Taiwan'
                OR des.cnt_name = 'India'
                OR des.cnt_name = 'Philippines'
                OR des.cnt_name = 'Serbia'
                OR des.cnt_name = 'Peru'
                OR des.cnt_name = 'Korea'
                OR des.cnt_name = 'Canada'
                ) THEN LAST_DAY(DATE_ADD(e.ex_factory_date,INTERVAL 63 DAY))
                ELSE DATE_ADD(e.ex_factory_date, INTERVAL (10 + mb.ageing) DAY) END) as export_expected_dt,epo.export_master_id,epo.value as export_value,
                e.invoice_no as invno,epo.inv_qty,
                CASE WHEN COALESCE(lean_bnk.short_code,leanb.short_code)='DBL' THEN 'DBM'
                WHEN COALESCE(lean_bnk.short_code,leanb.short_code)='HSBC' THEN 'HBC'
                ELSE COALESCE(lean_bnk.short_code,leanb.short_code) END
                 as bank,(CASE
                 WHEN e.invoice_date IS NOT NULL AND e.ex_factory_date IS NULL THEN 'DM'
                 WHEN e.ex_factory_date IS NOT NULL AND e.vessel_sail IS NULL THEN 'XF'
                 WHEN e.vessel_sail IS NOT NULL AND e.payment_inv_sd_date IS NULL THEN 'XBD'
                 WHEN e.payment_inv_sd_date IS NOT NULL AND e.dad_status = 2 THEN 'SFP'
                 WHEN e.payment_inv_sd_date IS NOT NULL AND e.dad_status = 1 THEN 'RIM'
                 END) as stage
            ")
        ->whereRaw("(CASE WHEN mb.b_shortname = 'LEVIS' AND (
        des.cnt_name = 'Turkey'
        OR des.cnt_name = 'India'
        OR des.cnt_name = 'Pakistan'
        OR des.cnt_name = 'Brazil'
        OR des.cnt_name = 'Egypt'
        OR des.cnt_name = 'Lebanon'
        OR des.cnt_name = 'Monaco'
        OR des.cnt_name = 'China'
        OR des.cnt_name = 'Algeria'
        OR des.cnt_name = 'United Arab Emirates'
        OR des.cnt_name = 'Saudi Arabia'
        OR des.cnt_name = 'Guam'
        OR des.cnt_name = 'Libya'
        OR des.cnt_name = 'Singapore'
        OR des.cnt_name = 'Vietnam'
        OR des.cnt_name = 'Qatar'
        OR des.cnt_name = 'Iraq') THEN DATE_ADD(x.po_ex_fty,INTERVAL 90 DAY)
        WHEN mb.b_shortname = 'H&M' AND (des.cnt_name = 'Chile'
        OR des.cnt_name = 'Taiwan'
        OR des.cnt_name = 'India'
        OR des.cnt_name = 'Philippines'
        OR des.cnt_name = 'Serbia'
        OR des.cnt_name = 'Peru'
        OR des.cnt_name = 'Korea'
        OR des.cnt_name = 'Canada'
        ) THEN LAST_DAY(DATE_ADD(x.po_ex_fty,INTERVAL 63 DAY))
        ELSE DATE_ADD(x.po_ex_fty, INTERVAL (10 + mb.ageing) DAY) END) BETWEEN ? AND ?",[$from_date,$to_date])
        // ->when($unit_id != '',function($q) use ($unit_id){
        //     $q->where('file.hr_unit',$unit_id);
        // })
        // ->when(count($buyer_ids) > 0,function($q) use ($buyer_ids){
        //     $q->whereIn('o.mr_buyer_b_id',$buyer_ids);
        // })
        ->get();
        if($date_type == 1)
        {
            $master_data = collect($master_data)->groupBy('po_id')->map(function($q){
                $po = (object)[];
                $po = collect($q)->first();
                $po->unit   = collect($q)->where('export_master_id','<>',0)->count() > 0 ? collect($q)->where('export_master_id','<>',0)->pluck('unit')->all()[0] : '';
                $po->bank   = collect($q)->where('export_master_id','<>',0)->count() > 0 ? collect($q)->where('export_master_id','<>',0)->pluck('bank')->all()[0] : '';
                // $po->invno   = implode(',',collect($q)->pluck('invno')->all());
                $po->invoice_list = collect($q)->map(function($inv){
                    return (object)[
                        'inv_no' => $inv->invno,
                        'inv_value' => number_format($inv->export_value,2,'.',''),
                        'inv_qty' => $inv->inv_qty,
                        'inv_exfty' => $inv->export_expected_dt,
                        'stage' => $inv->stage,
                    ];
                })->values();
                $po->export_value = collect($po->invoice_list)->sum('inv_value');
                $po->inv_qty   = collect($po->invoice_list)->sum('inv_qty');
                $po->export_expected_dt   = collect($po->invoice_list)->count() > 0 ? collect($po->invoice_list)->sortByDesc('inv_exfty')->first()->inv_exfty : null;
                $po->rows = count($po->invoice_list);
                return $po;
            });

        }else{
            $master_data = collect($master_data)->whereBetween('export_expected_dt',[$from_date,$to_date])->groupBy('po_id')->map(function($q){
                $po = (object)[];
                $po = collect($q)->first();
                // $po->export_value = collect($q)->sum('export_value') == 0 ? 0 : number_format(collect($q)->sum('export_value'),2,'.','');
                // $po->inv_qty   = collect($q)->sum('inv_qty');
                // $po->export_expected_dt   = collect($q)->count() > 0 ? collect($q)->sortByDesc('export_expected_dt')->first()->export_expected_dt : null;
                $po->unit   = collect($q)->where('export_master_id','<>',0)->count() > 0 ? collect($q)->where('export_master_id','<>',0)->pluck('unit')->all()[0] : '';
                $po->bank   = collect($q)->where('export_master_id','<>',0)->count() > 0 ? collect($q)->where('export_master_id','<>',0)->pluck('bank')->all()[0] : '';
                // $po->invno   = implode(',',collect($q)->pluck('invno')->all());
                $po->invoice_list = collect($q)->where('export_master_id','<>',0)->map(function($inv){
                    return (object)[
                        'inv_no' => $inv->invno,
                        'inv_value' => number_format($inv->export_value,2,'.',''),
                        'inv_qty' => $inv->inv_qty,
                        'inv_exfty' => $inv->export_expected_dt,
                        'stage' => $inv->stage,
                    ];
                })->values();
                $po->export_value = collect($po->invoice_list)->sum('inv_value');
                $po->inv_qty   = collect($po->invoice_list)->sum('inv_qty');
                $po->export_expected_dt   = collect($po->invoice_list)->count() > 0 ? collect($po->invoice_list)->sortByDesc('inv_exfty')->first()->inv_exfty : null;
                $po->rows = count($po->invoice_list);
                return $po;
            });
        }


        $not_export = collect($master_data)->whereNull('export_expected_dt')->pluck('po_no')->unique()->filter()->values()->all();
        $expected_po = $this->oraExpectedPo();

        $erp_master_data = collect($master_data)->whereNotNull('export_expected_dt')->values();

        $oracle_master_data =  collect($master_data)->whereNull('export_expected_dt')->map(function($po) use ($expected_po){
            $export = collect($expected_po)->where('br4',$po->po_no);
            // $po->export_value = $export->count() > 0 ? number_format($export->sum('po_value'),2,'.','') : 0;
            // $po->inv_qty   = $export->count() > 0 ? $export->sum('qty') : 0;
            // $po->export_expected_dt   = $export->count() > 0 ? $export->sortByDesc('expected_dt')->first()->expected_dt : null;
            $po->unit   = $export->count() > 0 ? ($export->pluck('unit')->all()[0] == 'CEG' ? 'CEIL' : $export->pluck('unit')->all()[0]) : '';
            $po->bank   = $export->count() > 0 ? $export->pluck('bnk')->all()[0] : '';
            // $po->invno   = $export->count() > 0 ? rtrim(implode(',',$export->pluck('invno')->all()),',') : '';
            $po->invoice_list = $export->count() > 0 ? collect($export)->map(function($inv){

                return (object)[
                    'inv_no' => $inv->invno,
                    'inv_value' => number_format($inv->po_value,2,'.',''),
                    'inv_qty' => $inv->qty,
                    'inv_exfty' => $inv->expected_dt,
                    'stage' => $inv->stage,
                ];
            })->values() : [];
            $po->export_value = collect($po->invoice_list)->sum('inv_value');
            $po->inv_qty   = collect($po->invoice_list)->sum('inv_qty');
            $po->export_expected_dt   = collect($po->invoice_list)->count() > 0 ? collect($po->invoice_list)->sortByDesc('inv_exfty')->first()->inv_exfty : null;
            $po->rows = count($po->invoice_list);
            return $po;
        })->whereNotNull('export_expected_dt')->values();

        if(!empty($unit_name))
        {
            $erp_master_data = collect($erp_master_data)->where('unit',$unit_name);
            $oracle_master_data = collect($oracle_master_data)->where('unit',$unit_name);
        }
        // dd(collect($erp_master_data)->where('unit','MBM')->count(),$oracle_master_data);
        $ms_data = collect($erp_master_data)->merge($oracle_master_data)->values();

        // $ms_data = collect($erp_master_data)->values();
        $data['master_data'] = $ms_data;
        $data['total_qty']   = collect($ms_data)->sum('po_qty');
        $data['total_value'] = number_format(collect($ms_data)->sum('value'),2,'.','');
        $data['shipped_qty']   = collect($ms_data)->sum('inv_qty');
        $data['shipped_value'] = number_format(collect($ms_data)->sum('export_value'),2,'.','');
        $data['run_time']   = date('l, F d Y').' '.date('h:i A');
        $data['unit_wise'] = collect($ms_data)->groupBy('unit')->map(function($q,$unit){
            return (Object)[
                'target_qty' => collect($q)->sum('po_qty'),
                'shipped_qty' => collect($q)->sum('inv_qty')
            ];
        })->all();
        // dd($data['unit_wise']);
        return $data;
    }
    public function oraExpectedPo()
    {
        try {
            $oracleDB = oracle_db();
            return $oracleDB->table('EXPORT123_ERP_INT')
                ->leftJoin('EXPORT01B', function($q) {
                    $q->on('EXPORT01B.fno', 'EXPORT123_ERP_INT.fno')
                    ->on('EXPORT01B.invno','EXPORT123_ERP_INT.invno' )
                    ->on('EXPORT01B.invdt', 'EXPORT123_ERP_INT.invdt');
                })
                ->leftjoin('BYER_PAYMENT_PLAN','EXPORT123_ERP_INT.byr','=','BYER_PAYMENT_PLAN.buyer_name')
                ->select('EXPORT123_ERP_INT.fno','EXPORT123_ERP_INT.unit','EXPORT123_ERP_INT.bnk','EXPORT123_ERP_INT.value','EXPORT123_ERP_INT.ram','EXPORT123_ERP_INT.bsd','EXPORT123_ERP_INT.rdt',
                'EXPORT123_ERP_INT.ex_fty','EXPORT123_ERP_INT.REMRKS','EXPORT123_ERP_INT.byr','EXPORT123_ERP_INT.invno',
                DB::raw("null as stage"),'bsd','rdt',
                DB::raw("CASE
                WHEN EXPORT123_ERP_INT.invdt IS NOT NULL AND EXPORT123_ERP_INT.ex_fty IS NULL THEN 'DM'
                WHEN EXPORT123_ERP_INT.ex_fty IS NOT NULL AND EXPORT123_ERP_INT.vsl_sail IS NULL THEN 'XF'
                WHEN EXPORT123_ERP_INT.vsl_sail IS NOT NULL AND EXPORT123_ERP_INT.bsd IS NULL THEN 'XBD'
                WHEN EXPORT123_ERP_INT.bsd IS NOT NULL AND EXPORT123_ERP_INT.rdt IS NULL THEN 'SFP'
                WHEN EXPORT123_ERP_INT.bsd IS NOT NULL AND EXPORT123_ERP_INT.rdt IS NOT NULL THEN 'RIM'
                END as stage"),
                DB::raw("to_char(EXPORT123_ERP_INT.invdt,'yyyy-mm-dd') AS invdt"),
                DB::raw("to_char(EXPORT123_ERP_INT.vsl_sail,'yyyy-mm-dd') AS vsl_sail"),
                DB::raw("to_char(EXPORT123_ERP_INT.vsl_sail + NUMTODSINTERVAL(BYER_PAYMENT_PLAN.ageing,'DAY'),'yyyy-mm-dd') as exp_vsl_sail_date"),
                DB::raw("(CASE WHEN EXPORT123_ERP_INT.byr = 'LVI' AND (EXPORT123_ERP_INT.dest = 'TURKEY'
                OR EXPORT123_ERP_INT.dest = 'INDIA'
                OR EXPORT123_ERP_INT.dest = 'PAKISTAN'
                OR EXPORT123_ERP_INT.dest = 'BRAZIL'
                OR EXPORT123_ERP_INT.dest = 'EGYPT'
                OR EXPORT123_ERP_INT.dest = 'LEBANON'
                OR EXPORT123_ERP_INT.dest = 'MONACO'
                OR EXPORT123_ERP_INT.dest = 'CHINA'
                OR EXPORT123_ERP_INT.dest = 'ALGERIA'
                OR EXPORT123_ERP_INT.dest = 'UAE'
                OR EXPORT123_ERP_INT.dest = 'SAUDI ARABIA'
                OR EXPORT123_ERP_INT.dest = 'GUAM'
                OR EXPORT123_ERP_INT.dest = 'LYBIA'
                OR EXPORT123_ERP_INT.dest = 'SINGAPORE'
                OR EXPORT123_ERP_INT.dest = 'VIETNAM'
                OR EXPORT123_ERP_INT.dest = 'QATAR'
                OR EXPORT123_ERP_INT.dest = 'IRAQ'
                ) THEN to_char(EXPORT123_ERP_INT.ex_fty + 90,'yyyy-mm-dd')
                WHEN EXPORT123_ERP_INT.byr = 'HNM' AND (EXPORT123_ERP_INT.dest = 'CHILE'
                OR EXPORT123_ERP_INT.dest = 'TAIWAN'
                OR EXPORT123_ERP_INT.dest = 'INDIA'
                OR EXPORT123_ERP_INT.dest = 'PHILIPPINE'
                OR EXPORT123_ERP_INT.dest = 'SERBIA'
                OR EXPORT123_ERP_INT.dest = 'PERU'
                OR EXPORT123_ERP_INT.dest = 'KOREA'
                OR EXPORT123_ERP_INT.dest = 'CANADA'
                ) THEN to_char(LAST_DAY(EXPORT123_ERP_INT.ex_fty + 63),'yyyy-mm-dd')
                ELSE to_char(EXPORT123_ERP_INT.ex_fty + 10 + NUMTODSINTERVAL(BYER_PAYMENT_PLAN.ageing,'DAY'),'yyyy-mm-dd') END) as expected_dt"),
                DB::raw("CONCAT(CONCAT(CONCAT(CONCAT(EXPORT123_ERP_INT.fno, '_'), EXPORT123_ERP_INT.invno), '_'),to_char(EXPORT123_ERP_INT.invdt,'yyyy_mm_dd')) AS fno_invno_invdt"),
                'EXPORT01B.exqty AS qty','EXPORT01B.upx',DB::raw("EXPORT01B.exqty * EXPORT01B.upx AS po_value"),'EXPORT01B.br4','EXPORT01B.febric_code','EXPORT01B.mbm_order'
                )
                ->whereNotNull('EXPORT123_ERP_INT.ex_fty')
                ->whereNotNull('EXPORT123_ERP_INT.invdt')
                ->where(function($q) use ($not_export){
                    $q->whereIn('EXPORT01B.br4',$not_export)
                    ->orWhereIn('EXPORT01B.febric_code',$not_export);
                })
                ->when($date_type == 2,function($q) use ($from_date,$to_date){
                    $q->whereRaw("(CASE WHEN EXPORT123_ERP_INT.byr = 'LVI' AND (EXPORT123_ERP_INT.dest = 'TURKEY'
                    OR EXPORT123_ERP_INT.dest = 'INDIA'
                    OR EXPORT123_ERP_INT.dest = 'PAKISTAN'
                    OR EXPORT123_ERP_INT.dest = 'BRAZIL'
                    OR EXPORT123_ERP_INT.dest = 'EGYPT'
                    OR EXPORT123_ERP_INT.dest = 'LEBANON'
                    OR EXPORT123_ERP_INT.dest = 'MONACO'
                    OR EXPORT123_ERP_INT.dest = 'CHINA'
                    OR EXPORT123_ERP_INT.dest = 'ALGERIA'
                    OR EXPORT123_ERP_INT.dest = 'UAE'
                    OR EXPORT123_ERP_INT.dest = 'SAUDI ARABIA'
                    OR EXPORT123_ERP_INT.dest = 'GUAM'
                    OR EXPORT123_ERP_INT.dest = 'LYBIA'
                    OR EXPORT123_ERP_INT.dest = 'SINGAPORE'
                    OR EXPORT123_ERP_INT.dest = 'VIETNAM'
                    OR EXPORT123_ERP_INT.dest = 'QATAR'
                    OR EXPORT123_ERP_INT.dest = 'IRAQ'
                    ) THEN to_char(EXPORT123_ERP_INT.ex_fty + 90,'yyyy-mm-dd')
                    WHEN EXPORT123_ERP_INT.byr = 'HNM' AND (EXPORT123_ERP_INT.dest = 'CHILE'
                    OR EXPORT123_ERP_INT.dest = 'TAIWAN'
                    OR EXPORT123_ERP_INT.dest = 'INDIA'
                    OR EXPORT123_ERP_INT.dest = 'PHILIPPINE'
                    OR EXPORT123_ERP_INT.dest = 'SERBIA'
                    OR EXPORT123_ERP_INT.dest = 'PERU'
                    OR EXPORT123_ERP_INT.dest = 'KOREA'
                    OR EXPORT123_ERP_INT.dest = 'CANADA'
                    ) THEN to_char(LAST_DAY(EXPORT123_ERP_INT.ex_fty + 63),'yyyy-mm-dd')
                    ELSE to_char(EXPORT123_ERP_INT.ex_fty + 10 + NUMTODSINTERVAL(BYER_PAYMENT_PLAN.ageing,'DAY'),'yyyy-mm-dd') END)  BETWEEN ? AND ?",[$from_date,$to_date]);
                })
                ->get();
        } catch (\Exception $e) {
            return [];
        }
    }
}
