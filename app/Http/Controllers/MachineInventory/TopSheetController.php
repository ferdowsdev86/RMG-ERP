<?php

namespace App\Http\Controllers\MachineInventory;

use PDF;
use DateTime;
use Exception;
use Carbon\Carbon;
use App\Models\Hr\Line;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use Maatwebsite\Excel\Facades\Excel;
use App\Exceptions\UserDisplayableException;
use App\Exports\MachineInventory\ExportTopSheet;
use App\Models\MachineInventory\DayEfficiencySnap;
use App\Models\ProductionTracking\Sewing\DailyLineTarget;

class TopSheetController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response | \Illuminate\Contracts\View\Factory|\Illuminate\View\View
     */
    public function index()
    {
        $data['units'] = unit_by_id();
        $data['auth_user_unit'] = auth()->user()->employee->as_unit_id ?? null;

        return view('machine_inventory/top_sheet/index', compact('data'));
    }


    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id, Request $request)
    {
        $fields = json_decode($request->fields);

        if (!empty($fields->old)) {
            $data = $this->line_target_data($fields);
        } else {
            $data = $this->_line_target_data_new($fields);
        }

        return $data;
    }

    private function line_target_data($fields)
    {
        $unitMap = [
            1 => 'mbm',
            2 => 'ceil',
            3 => 'aql'
        ];
        $unit = $unitMap[$fields->unit_id] ?? 'mbm';
        $startOfTheMonth = Carbon::parse($fields->production_date)->startOfMonth()->format('Y-m-d');
        $lastOfTheMonth = Carbon::parse($fields->production_date)->format('Y-m-d');
        $month = date('m',strtotime($startOfTheMonth));
        $year = date('Y',strtotime($startOfTheMonth));

        $plannedLines = DB::table("line_loading_plan_edge as p")
            ->select('p.line_id')
            ->leftJoin("line_loading_target_edge as t", "t.line_loading_id", "p.id")
            ->where("plan_month_year", $year . '-' . $month)
            ->where("t.plan_date", $fields->production_date)
            ->where("p.unit_id", $fields->unit_id)
            ->get()->pluck("line_id")->unique()->values()->toArray();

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
                'b.hr_floor_name',DB::raw("(CASE WHEN b.hr_floor_unit_id = 1 AND  b.hr_floor_id IN (56,100) THEN 'SRT'
                WHEN b.hr_floor_unit_id = 1 AND  b.hr_floor_id NOT IN (56,100) THEN 'MBM'
                 ELSE NULL END) as floor_buidling"),
                'c.hr_line_name',
                'e.stl_no',
                'e.mr_buyer_b_id',
                'f.prd_type_name',
                DB::raw("JSON_UNQUOTE(JSON_EXTRACT(e.unit_wise_stl_smv, '$.$unit')) as stl_smv"),
                DB::raw("JSON_UNQUOTE(JSON_EXTRACT(e.unit_wise_production_smv, '$.$unit')) as production_smv"),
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
                'b.serial as floor_serial',
                'c.serial as line_serial'
            )
            ->where('d.mr_operation_type_id', Line::OPR_SEWING)
            // ->where('d.prod_qty', '>', '0')
            ->where('a.hr_unit_id', $fields->unit_id)
            ->where('a.production_date', $fields->production_date)
            ->whereNotIn('a.hr_line_id', [406, 644, 645, 646])
            // ->where('a.hr_line_id', '468')
            // ->orderByRaw('CAST(c.hr_line_name AS UNSIGNED) ASC')
            ->orderBy('b.serial', 'ASC')
            ->orderBy('c.serial', 'ASC')
            ->get();

        $dayProductionLines = $query->pluck('hr_line_id')->unique()->values()->toArray();

        $lineMissingInProduction = collect(array_diff($plannedLines, $dayProductionLines))->values()->toArray();

        if (count($lineMissingInProduction) > 0) {
            // Step 1: Get latest production date per line
            $lastDates = DB::table('pt_sewing_daily_line_targets as pt')
                            // ->leftJoin('pt_sewing_daily_line_targets as pt', 'pt.id', '=', 'd2.pt_daily_line_target_id')
                            ->select('pt.hr_line_id', DB::raw('MAX(pt.production_date) as last_prod_date'))
                            // ->where('d2.mr_operation_type_id', Line::OPR_SEWING)
                            // ->where('d2.prod_qty', '>', 0)
                            ->whereIn('pt.hr_line_id', $lineMissingInProduction)
                            ->where('pt.production_date', $fields->production_date)
                            ->groupBy('pt.hr_line_id');

            // Step 2: Main query joining on latest production date per line
            $missingLineLastDateProductions = DB::table('pt_sewing_daily_line_targets as a')
                                                    ->leftJoin('daily_productions as d', 'a.id', '=', 'd.pt_daily_line_target_id')
                                                    // ->joinSub($lastDates, 'ld', function ($join) {
                                                    //     $join->on('a.hr_line_id', '=', 'ld.hr_line_id')
                                                    //         ->on('d.prod_date', '=', 'ld.last_prod_date');
                                                    // })
                                                    ->leftJoin('hr_floor as b', 'a.hr_floor_id', 'b.hr_floor_id')
                                                    ->leftJoin('hr_line as c', 'a.hr_line_id', 'c.hr_line_id')
                                                    ->leftJoin('mr_style as e', 'd.stl_id', 'e.stl_id')
                                                    ->leftJoin('mr_product_type as f', 'e.prd_type_id', 'f.prd_type_id')
                                                    ->leftJoin('mr_order_entry as h', 'd.order_id', 'h.order_id')
                                                    ->leftJoin('mr_order_bom_other_costing as bc', 'bc.mr_order_entry_order_id', 'h.order_id')
                                                    ->leftJoin('mr_purchase_order as i', 'd.po_id', 'i.po_id')
                                                    ->leftJoin('mr_stl_bom_other_costing as boc', 'e.stl_id', 'boc.mr_style_stl_id')
                                                    ->select(
                                                        'a.*',
                                                        'b.hr_floor_name',
                                                        'c.hr_line_name',
                                                        'e.stl_no',
                                                        'e.mr_buyer_b_id',
                                                        'f.prd_type_name',
                                                        DB::raw("JSON_UNQUOTE(JSON_EXTRACT(e.unit_wise_stl_smv, '$.$unit')) as stl_smv"),
                                                        DB::raw("JSON_UNQUOTE(JSON_EXTRACT(e.unit_wise_production_smv, '$.$unit')) as production_smv"),
                                                        'bc.cm',
                                                        'h.order_code',
                                                        'd.order_id',
                                                        'd.status as d_p_status',
                                                        DB::raw("'0' as d_p_prod_qty"),
                                                        'd.po_id',
                                                        'i.po_no',
                                                        'd.clr_id',
                                                        'd.mr_operation_type_id',
                                                        'd.prod_date as d_prod_date',
                                                        'd.stl_id',
                                                        'a.hr_line_id',
                                                        'boc.agent_fob',
                                                        DB::raw("CONCAT_WS('-', a.hr_line_id, a.hr_unit_id) as group_key"),
                                                        'b.serial as floor_serial',
                                                        'c.serial as line_serial'
                                                    )
                                                    ->where('a.hr_unit_id', $fields->unit_id)
                                                    // ->where('a.production_date', $fields->production_date)
                                                    ->whereNotIn('a.hr_line_id', [406, 644, 645, 646])
                                                    // ->where('a.hr_line_id', 441)
                                                    ->whereIn('a.hr_line_id', $lineMissingInProduction) // Only include missing lines
                                                    ->where('a.production_date', $fields->production_date)
                                                    ->orderBy('b.serial')
                                                    ->orderBy('c.serial')
                                                    ->get();

                                                    // dd($missingLineLastDateProductions);

            $query = $query->merge($missingLineLastDateProductions)
                            ->values() // Reindex to [0, 1, 2, ...]
                            ->sort(function ($a, $b) {
                                // First compare floor_serial
                                if ($a->floor_serial === $b->floor_serial) {
                                    return $a->line_serial <=> $b->line_serial;
                                }
                                return $a->floor_serial <=> $b->floor_serial;
                            })
                            ->values(); // Reset index after sort
        }



        $styleIds = null_clean_array($query->pluck('stl_id')->unique()->toArray());

        $date = new DateTime($startOfTheMonth);
        $date->modify('last day of this month');
        $lastDateThisMonth = $date->format('Y-m-d');


        $monthly_query = DB::table('pt_sewing_daily_line_targets as a')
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
                'b.hr_floor_name',DB::raw("(CASE WHEN b.hr_floor_unit_id = 1 AND  b.hr_floor_id IN (56,100) THEN 'SRT'
                WHEN b.hr_floor_unit_id = 1 AND  b.hr_floor_id NOT IN (56,100) THEN 'MBM'
                 ELSE NULL END) as floor_buidling"),
                'c.hr_line_name',
                'e.stl_no',
                'e.mr_buyer_b_id',
                'f.prd_type_name',
                DB::raw("JSON_UNQUOTE(JSON_EXTRACT(e.unit_wise_stl_smv, '$.$unit')) as stl_smv"),
                DB::raw("JSON_UNQUOTE(JSON_EXTRACT(e.unit_wise_production_smv, '$.$unit')) as production_smv"),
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
            // ->where('d.prod_qty', '>', '0')
            ->where('a.hr_unit_id', $fields->unit_id)
            ->whereBetween('a.production_date', [$startOfTheMonth, $lastOfTheMonth])
            ->whereNotIn('a.hr_line_id', [406, 644, 645, 646])
            ->whereIn('b.hr_floor_name', $query->pluck('hr_floor_name'))
            // ->whereNotIn('a.hr_line_id', [406, 644, 645, 646])
            ->orderByRaw('CAST(c.hr_line_name AS UNSIGNED) ASC')
            ->get();

        $earnByFloors = DB::table("daily_productions as dp")
                        ->select(
                            "pt.hr_floor_id as floor_id",
                            DB::raw("SUM(dp.prod_qty) as total_productions"),
                            DB::raw("ROUND(SUM(dp.prod_qty * COALESCE(bc.cm, 0)), 2) as earn")
                        )
                        ->leftJoin("pt_sewing_daily_line_targets as pt", "pt.id", "dp.pt_daily_line_target_id")
                        ->leftJoin("mr_order_bom_other_costing as bc", "bc.mr_order_entry_order_id", "dp.order_id")
                        ->where("dp.prod_unit_id", $fields->unit_id)
                        ->where("dp.status", "Out")
                        ->where("dp.mr_operation_type_id", LINE::OPR_SEWING)
                        ->whereBetween("dp.prod_date", [$startOfTheMonth, $lastOfTheMonth])
                        ->whereNotIn("pt.hr_line_id", [406, 644, 645, 646])->groupBy('pt.hr_floor_id')->get()->keyBy('floor_id');
        // dd($earnQuery);

        $styleIds = array_merge($styleIds, null_clean_array($monthly_query->pluck('stl_id')->unique()->toArray()));

        $lineNDateWiseSMVs = null;
        // Finding line wise style production smv
        $lineNDateWiseSMVs = DB::table("mbm_ie.ie_style_smv as s")
            ->select("s.stl_id", "s.category", "s.smv", "o.date", "o.line_id", DB::raw("CONCAT_WS('-', s.stl_id, o.line_id) as grp_key"))
            ->leftJoin("mbm_ie.ie_style_operations as o", "o.ie_style_smv_id", "s.id")
            ->whereIn("s.stl_id", $styleIds)
            ->whereBetween("o.date", [$startOfTheMonth, $lastOfTheMonth])
            ->where("s.unit_id", $fields->unit_id)->orderBy('o.date', 'desc')
            ->get()->groupBy("grp_key")->map(function ($item) {
                return $item->keyBy('date');
            });
        // dd($lineNDateWiseSMVs);

        $cpm = DB::table("mbm_ie.ie_unit_cpm")
            ->select("cpm")
            ->where('year_month', Carbon::parse($fields->production_date)->format('Y-m'))
            ->where("unit_id", $fields->unit_id)->first();

        $cpm = !is_null($cpm) ? (float) $cpm->cpm : 0;

        $monthYear = Carbon::parse($fields->production_date)->format('Y-m');
        $planEdge = DB::table('line_loading_plan_edge as p')
            ->select('p.line_id', 'p.line', 'p.allocated_qty', 'p.manpower', 'p.plan_eff', 'p.cm', 't.plan_target', 't.plan_date', 'l.hr_line_floor_id as floor_id', 'p.style_no', "p.order_no", "p.po_no", "p.color_name")
            ->leftJoin('hr_line as l', 'p.line_id', 'l.hr_line_id')
            ->leftJoin('line_loading_target_edge as t', 'p.id', 't.line_loading_id')
            ->where('p.unit_id', $fields->unit_id)
            ->where("p.plan_month_year", $monthYear)
            ->whereBetween('t.plan_date', [$startOfTheMonth, $lastOfTheMonth])
            ->get();

        $dateWisePlan = $planEdge->groupBy('plan_date');

        // if (!isset($dateWisePlan[$fields->production_date])) {
        //     throw new UserDisplayableException("Plan missing on date: " . $fields->production_date);
        // }

        $currentDaysPlan = isset($dateWisePlan[$fields->production_date]) ? $dateWisePlan[$fields->production_date]->groupBy(['line_id', 'style_no']) : [];

        $stlWisePlanCm = $planEdge->groupBy('style_no')->map(function ($q) {
            return $q->first()->cm;
        });

        $planEdgeLine = collect($planEdge)->groupBy('line_id', true)
            ->map(function($q){
                $plan = (object)[];
                $plan->total_plan = $q->sum('plan_target')??0;
                $plan->data = $q;
                return $plan;
            });
        $planEdgeFloor = collect($planEdge)->groupBy('floor_id', true)
            ->map(function($q){
                $plan = (object)[];
                $plan->total_plan = $q->sum('plan_target')??0;
                $plan->total_man_hrs = $q->sum('manpower')??0;
                $plan->total_eff = $q->avg('plan_eff')??0;
                // $plan->data = $q;
                return $plan;
            });
        $planEndDateFloor = collect($planEdge)->where('plan_date', $fields->production_date)->groupBy('floor_id', true)
            ->map(function($q){
                $plan = (object)[];
                $plan->total_plan = $q->sum('plan_target')??0;
                $plan->total_man_hrs = $q->sum('manpower')??0;
                $plan->total_eff = $q->avg('plan_eff')??0;
                return $plan;
            });
        $monthly_line_target_data = $monthly_query->groupBy('hr_floor_name');

        $line_target_data = $query->groupBy('hr_floor_name');

        // dd($planEndDateFloor, $planEdgeFloor);

        $totalPlanTargetFloor = [];
        $totalSahFloor = [];

        $totalSahForEfficiency = 0;
        $dayWorkingHours = [];
        $lineWiseSha = [];
        $line_target_data = collect($line_target_data)->map(function ($q, $fkey) use (&$totalSahFloor, &$totalPlanTargetFloor, $currentDaysPlan, &$lineWiseSha, $monthly_line_target_data, &$totalSahForEfficiency, &$dayWorkingHours, $planEndDateFloor, $planEdge, $planEdgeFloor, $lineNDateWiseSMVs, $cpm, $earnByFloors) {
            // FLOOR SCOPE
            $totalManHrsInFloor = 0;
            $totalSahInFloor = 0;
            $totalSahInFloorForEff = 0;
            // dd($q);
            // $lineGrp = $q->groupBy('hr_line_name');
            // dd($lineGrp);
            $q->groupBy('hr_line_name')->map(function($lineItem, $_k) use (&$totalSahFloor, &$totalPlanTargetFloor, $currentDaysPlan, &$lineWiseSha, &$totalManHrsInFloor, &$totalSahInFloor, &$totalSahForEfficiency, &$totalSahInFloorForEff, &$dayWorkingHours, $lineNDateWiseSMVs) {
                // if ($_k == 32) {
                //     dd($lineItem, $_k);
                // }
                // LINE SCOPE
                if ($lineItem->first()->hr_line_id != '406') {

                    $lineItem->map(function($dp) use (&$totalSahFloor, &$totalPlanTargetFloor, $currentDaysPlan) {
                        $planTarget = (!empty($currentDaysPlan[$dp->hr_line_id]) && !empty($currentDaysPlan[$dp->hr_line_id][$dp->stl_no]))
                                            ? $currentDaysPlan[$dp->hr_line_id][$dp->stl_no]->sum('plan_target')
                                            : 0;

                        if (!isset($totalPlanTargetFloor[$dp->hr_floor_id])) {
                            $totalPlanTargetFloor[$dp->hr_floor_id] = [];
                        }
                        if (!isset($totalPlanTargetFloor[$dp->hr_floor_id][$dp->hr_line_id])) {
                            $totalPlanTargetFloor[$dp->hr_floor_id][$dp->hr_line_id] = [];
                            // echo $dp->hr_floor_id.'=='.$dp->hr_line_id.'<br>';
                        }
                        if (!isset($totalPlanTargetFloor[$dp->hr_floor_id][$dp->hr_line_id][$dp->stl_no])) {
                            // echo $dp->hr_floor_id.'=='.$dp->hr_line_id.'=='.$dp->stl_no.'='.$planTarget.'<br>';
                            $totalPlanTargetFloor[$dp->hr_floor_id][$dp->hr_line_id][$dp->stl_no] = $planTarget;
                        }

                        $sm = ((float)$dp->production_smv * $planTarget);

                        if (!isset($totalSahFloor[$dp->hr_floor_id])) {
                            $totalSahFloor[$dp->hr_floor_id] = [];
                        }
                        if (!isset($totalSahFloor[$dp->hr_floor_id][$dp->hr_line_id])) {
                            $totalSahFloor[$dp->hr_floor_id][$dp->hr_line_id] = [];
                        }
                        if (!isset($totalSahFloor[$dp->hr_floor_id][$dp->hr_line_id][$dp->stl_no])) {
                            $totalSahFloor[$dp->hr_floor_id][$dp->hr_line_id][$dp->stl_no] = $sm;
                        }
                    });

                    $man_hrs = isset($lineItem[0]->man_hrs) ? unserialize($lineItem[0]->man_hrs) : null;
                    $total_man_power = $lineItem[0]->mo + $lineItem[0]->helper + $lineItem[0]->iron_man;
                    $calcResMin = collect($lineItem[0]->man_hrs)->sum('calcResMin') ?? 0;

                    if($calcResMin == 0 && $lineItem[0]->total_man_hrs > 0){
                        $day_working_hour = isset($total_man_power) && $total_man_power > 0 ? ($lineItem[0]->total_man_hrs / $total_man_power) : 0;
                    } else {
                        $day_working_hour = isset($total_man_power) && $total_man_power > 0 ? ((collect($man_hrs)->sum('calcResMin') / $total_man_power) / 60) : 0;
                    }


                    // DECIMAL to SEXAGESIMAL
                    // $hour_data = explode(".", $day_working_hour) ?? 0;
                    // $day_working_hour = $hour_data[0] . '.' . (int)ceil(($day_working_hour - (int)$hour_data[0]) * 60);

                    $dayWorkingHours[$lineItem[0]->hr_floor_id][$lineItem[0]->hr_line_name] = $day_working_hour; // centicimal value
                    // dd($lineItem[0]->hr_line_name, $day_working_hour);

                    $totalManHrs = $lineItem->first()->total_man_hrs;
                    // $totalManHrs = $day_working_hour;
                    $totalManHrsInFloor += $totalManHrs;

                    $sahInLine = 0;
                    $lineItem->where('d_p_status', 'Out')->groupBy('po_id')->map(function($poItem) use ($_k, &$sahInLine, &$totalSahForEfficiency, &$totalSahInFloorForEff, $lineNDateWiseSMVs) {
                        // PO SCOPE
                        $_item = $poItem->first();
                        $output = is_null($_item->d_p_prod_qty) ? 0 : (float)$_item->d_p_prod_qty;
                        if (!is_null($lineNDateWiseSMVs)) {
                            if (isset($lineNDateWiseSMVs[$_item->stl_id.'-'.$_item->hr_line_id])) {
                                if (isset($lineNDateWiseSMVs[$_item->stl_id.'-'.$_item->hr_line_id][$_item->production_date])) {
                                    $smv = $lineNDateWiseSMVs[$_item->stl_id.'-'.$_item->hr_line_id][$_item->production_date]->smv;
                                }

                                if (!isset($lineNDateWiseSMVs[$_item->stl_id.'-'.$_item->hr_line_id][$_item->production_date])) {
                                    $closestDateSMV = get_closest_previous_value($lineNDateWiseSMVs[$_item->stl_id.'-'.$_item->hr_line_id], $_item->production_date);
                                    if (is_null ($closestDateSMV)) {
                                        $smv = is_null($_item->production_smv) ? 0 : (float)$_item->production_smv;
                                    } else {
                                        $smv = $closestDateSMV->smv;
                                    }
                                }
                            }

                            if (!isset($lineNDateWiseSMVs[$_item->stl_id.'-'.$_item->hr_line_id])) {
                                $smv = is_null($_item->production_smv) ? 0 : (float)$_item->production_smv;
                            }
                        } else {
                            $smv = is_null($_item->production_smv) ? 0 : (float)$_item->production_smv;
                        }
                        // dd($smv);
                        // $smv = is_null($_item->production_smv) ? 0 : (float)$_item->production_smv;
                        $sah = ($output * $smv) / 60;
                        // if ($_k == 33) {
                        //     dump($sah, $output, $smv, $_item);
                        // }

                        $sahInLine += $sah;

                        if ((float)$_item->total_man_hrs > 0) {
                            $totalSahForEfficiency += $sah;
                            $totalSahInFloorForEff += $sah;
                        }
                    });

                    // if ($_k == 32) {
                    //     dd($sahInLine, $lineItem, $_k);
                    // }
                    $lineWiseSha[$_k] = $sahInLine;

                    $totalSahInFloor += $sahInLine;
                }
            });


            // $totalHrs = collect($dayWorkingHours['hr_floor_id'])->avg();

            // DECIMAL to SEXAGESIMAL
            // $hour_data = explode(".", $totalHrs) ?? 0;
            // $totalHrs = $hour_data[0] . '.' . (int)ceil(($totalHrs - (int)$hour_data[0]) * 60);
            // dump($totalHrs);
            $d = collect($q[0]);
            // dd($d->toArray()['hr_floor_id']);
            $totalHrs = collect($dayWorkingHours[$d->toArray()['hr_floor_id']])->avg(); // centicimal average

            // // DECIMAL to SEXAGESIMAL
            // $hour_data = explode(".", $totalHrs) ?? 0;
            // $totalHrs = $hour_data[0] . '.' . (int)ceil(($totalHrs - (int)$hour_data[0]) * 60); // sexagesimal value
            // dump($totalHrs);
            // dd($d);
            $d['day_man_hrs_in_floor'] = $totalHrs;
            $d['day_man_hrs'] = $totalManHrsInFloor;
            $d['day_achieve_sah'] = $totalSahInFloor;
            $d['day_achieve_efficiency'] = $d['day_man_hrs'] > 0 ? ($d['day_achieve_sah'] / $d['day_man_hrs']) * 100 : 0;
            $monthly_data = $monthly_line_target_data[$q[0]->hr_floor_name];
            // daily Calculation
            $line_item = $q->groupBy('id');
            // dd($line_item);
            $present_mp = 0;
            $man_hrs = 0;
            $plan_target = 0;
            $old_plan_target = 0;
            $floorId = $monthly_data->first()->hr_floor_id;
            $_man_hrs = 0;
            foreach ($line_item as $_l_item) {
                // dd($l_item[0]->total_man_hrs);
                if ((float)$_l_item[0]->total_man_hrs == 0) {
                    if (!is_null($_l_item[0]->man_hrs)) {
                        $_man_hrs += collect(unserialize($_l_item[0]->man_hrs))->sum('calcResMin');
                    }
                } else {
                    $_man_hrs += (float)$_l_item[0]->total_man_hrs;
                }
            }

            foreach ($line_item as $l_item) {
                $present_mp += $l_item[0]->mo + $l_item[0]->helper + $l_item[0]->iron_man;
                // $man_hrs += isset($l_item[0]->man_hrs) ? collect(unserialize($l_item[0]->man_hrs))->sum('calcResMin') : null;
                $old_plan_target += $l_item[0]->plan_target;
            }
            $plan_target = isset($planEndDateFloor[$floorId])?($planEndDateFloor[$floorId]->total_plan??0):0;
            // dd($fkey, $edge_plan_target, $plan_target);
            $man_hrs = $_man_hrs;
            // dump($_man_hrs);
            unset($_man_hrs);
            $d['present_mp'] = $present_mp;
            $d['day_working_hour'] = isset($d['present_mp']) && $d['present_mp'] > 0 ? (($man_hrs / $d['present_mp']) / 60) : 0;
            // dd($d['day_working_hour']);
            $hour_data = explode(".", $d['day_working_hour']) ?? 0;
            $d['day_working_hour'] = $hour_data[0] . '.' . (int)ceil(($d['day_working_hour'] - $hour_data[0]) * 60);
            $d['plan_target'] = $plan_target;
            $d['output_qty'] = isset($q->groupBy('d_p_status')['Out']) ? $q->groupBy('d_p_status')['Out']->sum('d_p_prod_qty') : 0;
            $d['day_dev'] = ($d['output_qty'] ?? 0) - ($d['plan_target'] ?? 0);
            // dd($d);
            // $d['day_man_hrs'] =  ($man_hrs  * 60);
            // dump($d['day_man_hrs']);
            $d['without_minute_day_man_hrs'] = $d['day_man_hrs'];
            $day_man_hour_data = explode(".", $d['day_man_hrs']) ?? 0;
            // $d['day_man_hrs'] = $day_man_hour_data[0] . '.' . (int)ceil(($d['day_man_hrs'] - $day_man_hour_data[0]) * 60);


            $style_wise_item = $q->groupBy('stl_id');
            $stl_smv = 0;
            foreach ($style_wise_item as $s_item) {
                $stl_smv += $s_item[0]->stl_smv;
            }

            $d['plan_day_sah'] = ($stl_smv / $style_wise_item->count()) * $plan_target / 60;
            $d['plan_day_sah_count'] = $style_wise_item->count();
            $d['plan_day_sah'] = number_format((float) ($d['plan_day_sah']), 2, '.', '');
            // $d['day_achieve_sah'] = ($production_smv / $style_wise_item->count()) * $d['output_qty'] / 60;
            // $d['day_achieve_sah'] = number_format((float) ($d['day_achieve_sah']), 2, '.', '');

            $d['eff_day'] = $d['without_minute_day_man_hrs'] > 0 ? number_format($totalSahInFloorForEff / $d['without_minute_day_man_hrs'] * 100,2,'.','') : 0;

            //monthly calculation

            $mtdTotalManHrsInFloor = 0;
            $mtdTotalSahInFloor = 0;
            $monthly_data->groupBy('hr_line_name')->map(function($lineItem) use (&$mtdTotalManHrsInFloor, &$mtdTotalSahInFloor, $lineNDateWiseSMVs) {
                // LINE SCOPE
                $lineItem->where('hr_line_id', '<>', Line::TC_LINE_ID)
                            ->groupBy('d_prod_date')
                            ->map(function($dateItem) use (&$mtdTotalManHrsInFloor, &$mtdTotalSahInFloor, $lineNDateWiseSMVs) {
                    // PRODUCTION DATE SCOPE
                    $mtdTotalHrs = $dateItem->first()->total_man_hrs;
                    $mtdTotalManHrsInFloor += $mtdTotalHrs;

                    $mtdSahInLine = 0;
                    $dateItem->where('d_p_status', 'Out')->groupBy('po_id')->map(function($poItem) use (&$mtdSahInLine, $lineNDateWiseSMVs) {
                        // PO SCOPE
                        $_item = $poItem->first();
                        $output = $_item->d_p_prod_qty ? $_item->d_p_prod_qty : 0;
                        if (!is_null($lineNDateWiseSMVs)) {
                            if (isset($lineNDateWiseSMVs[$_item->stl_id.'-'.$_item->hr_line_id])) {
                                if (isset($lineNDateWiseSMVs[$_item->stl_id.'-'.$_item->hr_line_id][$_item->production_date])) {
                                    $smv = $lineNDateWiseSMVs[$_item->stl_id.'-'.$_item->hr_line_id][$_item->production_date]->smv;
                                }

                                if (!isset($lineNDateWiseSMVs[$_item->stl_id.'-'.$_item->hr_line_id][$_item->production_date])) {
                                    $closestDateSMV = get_closest_previous_value($lineNDateWiseSMVs[$_item->stl_id.'-'.$_item->hr_line_id], $_item->production_date);
                                    if (is_null ($closestDateSMV)) {
                                        $smv = is_null($_item->production_smv) ? 0 : (float)$_item->production_smv;
                                    } else {
                                        $smv = $closestDateSMV->smv;
                                    }
                                }
                            }

                            if (!isset($lineNDateWiseSMVs[$_item->stl_id.'-'.$_item->hr_line_id])) {
                                $smv = is_null($_item->production_smv) ? 0 : (float)$_item->production_smv;
                            }
                        } else {
                            $smv = is_null($_item->production_smv) ? 0 : (float)$_item->production_smv;
                        }
                        // $smv = is_null($_item->production_smv) ? 0 : (float)$_item->production_smv;
                        $mtdSah = ($output * $smv) / 60;
                        // dd($mtdSah);
                        // dd($output, $smv);

                        $mtdSahInLine += $mtdSah;
                    });

                    $mtdTotalSahInFloor += $mtdSahInLine;
                });
            });
            $d['monthly_day_man_hrs'] = $mtdTotalManHrsInFloor;
            $d['monthly_day_achieve_sah'] = $mtdTotalSahInFloor;
            $d['monthly_achieve_efficiency'] = $d['monthly_day_man_hrs'] ? ($d['monthly_day_achieve_sah'] / $d['monthly_day_man_hrs']) * 100 : 0;
            $d['cost_mtd'] = (float) $mtdTotalManHrsInFloor * $cpm * 60;
            // dd($d['hr_floor_id']);
            $d['earn_mtd'] = $earnByFloors[$d['hr_floor_id']]->earn;
            // dd($d['cost']);

            $monthly_line_item = $monthly_data->groupBy('id');

            $monthly_present_mp = 0;
            $monthly_man_hrs = 0;
            $monthly_plan_target = 0;
            $old_monthly_plan_target = 0;
            foreach ($monthly_line_item as $m_l_item) {
                $monthly_present_mp += $m_l_item[0]->mo + $m_l_item[0]->helper + $m_l_item[0]->iron_man;
                $monthly_man_hrs += isset($m_l_item[0]->man_hrs) ? collect(unserialize($m_l_item[0]->man_hrs))->sum('calcResMin') : null;
                $old_monthly_plan_target += $m_l_item[0]->plan_target;
            }
            $monthly_plan_target = isset($planEdgeFloor[$floorId])?($planEdgeFloor[$floorId]->total_plan??0):0;
            $d['monthly_present_mp'] = $monthly_present_mp;
            $d['monthly_day_working_hour'] = isset($d['monthly_present_mp']) && $d['monthly_present_mp'] > 0 ? (($monthly_man_hrs / $d['monthly_present_mp']) / 60) : 0;
            $monthly_hour_data = explode(".", $d['monthly_day_working_hour']) ?? 0;
            $d['monthly_day_working_hour'] = $monthly_hour_data[0] . '.' . (int)ceil(($d['monthly_day_working_hour'] - $monthly_hour_data[0]) * 60);
            $d['monthly_plan_target'] = $monthly_plan_target;
            $d['monthly_output_qty'] = isset($monthly_data->groupBy('d_p_status')['Out']) ? $monthly_data->groupBy('d_p_status')['Out']->sum('d_p_prod_qty') : 0;
            $d['monthly_dev'] =  ($d['monthly_output_qty'] ?? 0) - ($d['monthly_plan_target'] ?? 0);

            // $d['monthly_day_man_hrs'] =  ($monthly_man_hrs  / 60);
            $d['without_minute_monthly_day_man_hrs'] = $d['monthly_day_man_hrs'];
            $monthly_day_man_hour_data = explode(".", $d['monthly_day_man_hrs']) ?? 0;
            // $d['monthly_day_man_hrs'] = $monthly_day_man_hour_data[0] . '.' . (int)ceil(($d['monthly_day_man_hrs'] - $monthly_day_man_hour_data[0]) * 60);


            $monthly_style_wise_item = $monthly_data->groupBy('stl_id');
            $monthly_stl_smv = 0;
            $monthly_cm = 0;
            $monthly_cpm = 0;
            foreach ($monthly_style_wise_item as $m_s_item) {
                $monthly_stl_smv += $m_s_item[0]->stl_smv;
                $monthly_cm += $m_s_item[0]->cm;
                $monthly_cpm += isset($m_s_item[0]->stl_smv) && $m_s_item[0]->stl_smv != 0 ? $m_s_item[0]->cm / $m_s_item[0]->stl_smv : 0;
            }
            $d['monthly_plan_day_sah'] = ($monthly_stl_smv / $monthly_style_wise_item->count()) * $monthly_plan_target / 60;
            $d['monthly_plan_day_sah'] = number_format((float) ($d['monthly_plan_day_sah']), 2, '.', '');
            // $d['monthly_day_achieve_sah'] = ($monthly_production_smv / $monthly_style_wise_item->count()) * $d['monthly_output_qty'] / 60;
            // $d['monthly_day_achieve_sah'] = number_format((float) ($d['monthly_day_achieve_sah']), 2, '.', '');

            $d['eff_mtd'] = $d['without_minute_monthly_day_man_hrs'] > 0 ? number_format($d['monthly_day_achieve_sah'] / $d['without_minute_monthly_day_man_hrs'] * 100,2,'.','') : 0;

            // $d['earn_mtd'] = $d['monthly_output_qty'] * ($monthly_cm / $monthly_style_wise_item->count());
            // $d['earn_mtd'] = number_format((float) ($d['earn_mtd']), 2, '.', '');
            // $d['cost_mtd'] = $d['without_minute_monthly_day_man_hrs'] * ($monthly_cpm / $monthly_style_wise_item->count()) * 60;
            // $d['cost_mtd'] = number_format((float) ($d['cost_mtd']), 2, '.', '');
            $d['pl_mtd'] = $d['earn_mtd'] - $d['cost_mtd'];
            return $d;
        })->values();
        // dd($totalPlanTargetFloor);
        $totalPlanTargetFloor = collect($totalPlanTargetFloor)->map(function($q) {
            return collect($q)->map(function ($_q) {
                return array_sum($_q);
            })->sum();
        });

        $totalSahFloor = collect($totalSahFloor)->map(function ($q) {
            return round(collect($q)->map(function ($_q) {
                return array_sum($_q) / 60;
            })->sum(), 2);
        });

        $data['summary'] = [
            'floor_plan_target' => $totalPlanTargetFloor,
            'total_plan_target' => $totalPlanTargetFloor->sum(),
            'floor_plan_sah' => $totalSahFloor,
            'total_plan_sah' => round($totalSahFloor->sum(), 2),
        ];

        // dd($lineWiseSha);
        // dd($line_target_data);
        $unitHourAverage = collect($dayWorkingHours)->flatMap(function ($x) {
            return $x;
        })->avg(); // centicimal avarage

        // $hour_data = explode(".", $unitHourAverage) ?? 0;
        // $unitHourAverage = $hour_data[0] . '.' . (int)ceil(($unitHourAverage - (int)$hour_data[0]) * 60); // sexagesimal value
        // dump($unitHourAverage); // sexagesimal value

        $data['unit_day_man_hrs'] = $unitHourAverage;
        $data['total_sah_for_efficienct'] = $totalSahForEfficiency;
        $data['value'] = $line_target_data;
        $data['unit_name'] = '';
        switch ($fields->unit_id) {
            case 1:
                $data['unit_name'] = 'MBM';
                break;
            case 2:
                $data['unit_name'] = 'CEIL';
                break;
            case 3:
                $data['unit_name'] = 'AQL';
                break;
        }
        // $data['unit_name'] = isset($fields->unit_id) ? unit_by_id()[$fields->unit_id]['hr_unit_short_name'] : null;
        $data['production_date'] = $fields->production_date;

        $data['total_day_plan_target'] = number_format(collect($line_target_data)->sum('plan_target'),2,'.','');
        $data['total_day_output'] = number_format(collect($line_target_data)->sum('output_qty'),2,'.','');
        $data['total_earn_mtd'] = number_format(collect($line_target_data)->sum('earn_mtd'),2,'.','');
        $data['total_cost_mtd'] = number_format(collect($line_target_data)->sum('cost_mtd'),2,'.','');
        $data['total_day_avg_eff'] = round(collect($line_target_data)->avg('eff_day'));
        if($fields->unit_id == 1)
        {
            $data['bar_chart'] = collect($line_target_data)->groupBy('floor_buidling')->map(function($q,$building){
                return [
                    'floor'=>$building,
                    'target'=>collect($q)->sum('plan_target'),
                    'achieved'=>collect($q)->sum('output_qty')
                ];
            })->values()->all();
        }else{
            $data['bar_chart'] = collect($line_target_data)->map(function($q){
                return [
                    'floor'=>$q['hr_floor_name'],
                    'target'=>$q['plan_target'],
                    'achieved'=>$q['output_qty'],
                ];
            })->values()->all();
        }
        return $data;
    }

    private function _dayTopSheet($fields, $startDate, $endDate, $reportDate)
    {
        $snapshotData = DayEfficiencySnap::getSnapShotWithDetailsByDateRange((int) $fields->unit_id, [$startDate, $endDate], DailyLineTarget::SHIFT_DAY)->keyBy('report_date');
        
        return $this->_getTopSheet($fields, $startDate, $snapshotData, DailyLineTarget::SHIFT_DAY, $reportDate);
    }

    private function _nightTopSheet($fields, $startDate, $endDate, $reportDate)
    {
        $snapshotData = DayEfficiencySnap::getSnapShotWithDetailsByDateRange((int) $fields->unit_id, [$startDate, $endDate], DailyLineTarget::SHIFT_NIGHT)->keyBy('report_date');
        
        return $this->_getTopSheet($fields, $startDate, $snapshotData, DailyLineTarget::SHIFT_NIGHT, $reportDate);
    }

    private function _getTopSheet($fields, $startDate, $snapshotData, $shift, $reportDate)
    {
        $smvJsonKeys = [1 => '$.mbm', 2 => '$.ceil', 3 => '$.aql'];
        $smvProdCase = collect($smvJsonKeys)->map(function ($key, $unit) {
            return "WHEN $unit THEN COALESCE(CAST(JSON_UNQUOTE(JSON_EXTRACT(s.unit_wise_production_smv, '$key')) AS DECIMAL(10,2)), 0)";
        })->implode(' ') . ' ELSE 0 END';
        $smvProdCaseSql = "CASE d.prod_unit_id $smvProdCase";
        $smvStlCase = collect($smvJsonKeys)->map(function ($key, $unit) {
            return "WHEN $unit THEN COALESCE(CAST(JSON_UNQUOTE(JSON_EXTRACT(s.unit_wise_stl_smv, '$key')) AS DECIMAL(10,2)), 0)";
        })->implode(' ') . ' ELSE 0 END';
        $smvStlCaseSql = "CASE d.prod_unit_id $smvStlCase";

        $latestIEsmvSubquery = "
            SELECT stl_id, line_id, smv
            FROM (
                SELECT s.stl_id, o.line_id, o.date, s.smv,
                    ROW_NUMBER() OVER (PARTITION BY s.stl_id, o.line_id ORDER BY o.date DESC) as rn
                FROM mbm_ie.ie_style_smv s
                JOIN mbm_ie.ie_style_operations o ON o.ie_style_smv_id = s.id
                WHERE s.unit_id = {$fields->unit_id}
                AND o.date <= '{$fields->production_date}'
            ) as latest_ie
            WHERE latest_ie.rn = 1
        ";

        // $params['date'] = $reportDate;
        // $params['startDate'] = $startDate;
        // $params['endDate'] = $endDate;
        $lineIds = [];
        if ($shift == DailyLineTarget::SHIFT_NIGHT) {
            $onlyProductionLines = DB::table("pt_sewing_daily_line_targets as t")
                    ->select("t.id as pt_id", "t.hr_line_id", "t.shift", "l.hr_line_name")
                    ->leftJoin("daily_productions as d", "t.id", "d.pt_daily_line_target_id")
                    ->leftJoin("hr_line as l", "l.hr_line_id", "t.hr_line_id")
                    ->where("t.production_date", $fields->production_date)
                    ->where("t.hr_unit_id", $fields->unit_id)
                    ->where("t.shift", $shift)
                    ->where("d.status", "Out")
                    ->whereNotNull("d.id")
                    ->get();

            $lineIds = $onlyProductionLines->pluck("hr_line_id")->unique()->toArray();
        }

        $params['unit'] = [$fields->unit_id];
        $planDateUnit = [];

        $getFloorPlanEff = DB::table('line_loading_plan_edge as llpe')
            ->select(
                // 'llpe.line',
                'llpe.unit_id',
                'llte.plan_date','l.hr_line_floor_id as floor_id',DB::raw("CONCAT_WS('_',llte.plan_date,l.hr_line_floor_id) as date_floor"),
                DB::raw('SUM(plan_target) as plan_target'),
                DB::raw('AVG(plan_eff) as plan_eff'),
                DB::raw('CONCAT_WS("_", llpe.unit_id, llte.plan_date) as unit_date')
            )
            ->leftJoin('line_loading_target_edge as llte', 'llpe.id', '=', 'llte.line_loading_id')
            ->leftJoin('hr_line as l', 'llpe.line_id', '=', 'l.hr_line_id')
            ->where('llpe.unit_id', $fields->unit_id)
            ->whereBetween('llte.plan_date', [$startDate, $fields->production_date])
            ->whereNotIn('llpe.line_id', [406, 644, 645, 646])
            ->when((!empty($shift) && count($lineIds) > 0), function ($q) use ($lineIds) {
                $q->whereIn('llpe.line_id', $lineIds);
            })
            ->groupBy('llpe.unit_id', 'llte.plan_date', 'llpe.line_id','l.hr_line_floor_id')
            ->get();

        $floorPlanEffData = collect($getFloorPlanEff)
            ->groupBy('floor_id', true)
            ->map(function ($group) {
                $floor = [];
                $floor['day_wise_eff'] =  $group->groupBy('plan_date')->map(function($p){
                    return round($p->avg('plan_eff'),2);
                });
                $floor['month_eff'] = round(collect($floor['day_wise_eff'])->avg(),2);
                return $floor;
            });

        $getLinePlanEff = DB::table('line_loading_plan_edge as llpe')
            ->select(
                // 'llpe.line',
                'llpe.unit_id',
                'llte.plan_date','l.hr_line_floor_id as floor_id',DB::raw("CONCAT_WS('_',llte.plan_date,l.hr_line_floor_id) as date_floor"),
                DB::raw('SUM(plan_target) as plan_target'),
                DB::raw('AVG(plan_eff) as plan_eff'),
                DB::raw('CONCAT_WS("_", llpe.unit_id, llte.plan_date) as unit_date')
            )
            ->leftJoin('line_loading_target_edge as llte', 'llpe.id', '=', 'llte.line_loading_id')
            ->leftJoin('hr_line as l', 'llpe.line_id', '=', 'l.hr_line_id')
            ->where('llpe.unit_id', $fields->unit_id)
            ->whereBetween('llte.plan_date', [$startDate, $fields->production_date])
            ->whereNotIn('llpe.line_id', [406, 644, 645, 646])
            ->when((!empty($shift) && count($lineIds) > 0), function ($q) use ($lineIds) {
                $q->whereIn('llpe.line_id', $lineIds);
            })
            ->groupBy('llpe.unit_id', 'llte.plan_date', 'llpe.line_id')
            ->get();

        $lineEffData = collect($getLinePlanEff)
            ->groupBy('plan_date', true)
            ->map(function ($group) {
                return round($group->avg('plan_eff'),2);
            });

        $cpm = DB::table("mbm_ie.ie_unit_cpm")
            ->select("cpm")
            ->where('year_month', Carbon::parse($fields->production_date)->format('Y-m'))
            ->where("unit_id", $fields->unit_id)->first();

        $cpm = !is_null($cpm) ? (float) $cpm->cpm : 0;

        $monthlyProductionData = DB::table('pt_sewing_daily_line_targets as a')
            ->leftJoin('daily_productions as d', 'd.pt_daily_line_target_id', '=', 'a.id')
            ->leftJoin('mr_style as s', 's.stl_id', '=', 'd.stl_id')
            ->leftJoin('mr_buyer as b', 'b.b_id', 's.mr_buyer_b_id')
            ->leftJoin('hr_line as l', 'a.hr_line_id', 'l.hr_line_id')
            ->leftJoin('hr_floor as f', 'a.hr_floor_id', 'f.hr_floor_id')
            // ->leftJoin('mr_stl_bom_other_costing as boc', 'boc.mr_style_stl_id', 's.stl_id')
            ->leftJoin('mr_order_bom_other_costing as bc', 'bc.mr_order_entry_order_id', 'd.order_id')
            ->leftJoin('mr_product_type as t', 's.prd_type_id', 't.prd_type_id')
            ->select(
                'a.id',
                'd.prod_unit_id as hr_unit_id',
                'f.serial as floor_serial',
                'f.hr_floor_id',
                'f.hr_floor_name',
                'a.hr_line_id',
                'l.serial as line_serial',
                'l.hr_line_name',
                'b.b_id as mr_buyer_b_id',
                'b.b_shortname as buyer',
                'bc.agent_fob',
                't.prd_type_name',
                'a.hr_unit_id as prod_unit_id',
                'a.production_date',
                'd.stl_id',
                'd.e_stl_no as stl_no',
                'd.order_id',
                'd.e_order_code as order_code',
                'd.e_po_no as po_no',
                'd.clr_id',
                'd.e_clr_name as color_name',
                'd.po_id',
                'd.mr_operation_type_id',
                'bc.cm',
                'd.status',
                'd.id as dp_id',
                'a.total_man_hrs', 'a.number_worker', 'a.hour as plan_hour',
                DB::raw("SUM(CASE WHEN d.status = 'In' THEN d.prod_qty ELSE 0 END) as in_d_p_prod_qty"),
                DB::raw("SUM(CASE WHEN a.shift = $shift AND d.status = 'Out' THEN d.prod_qty ELSE 0 END) as total_prod_qty"),
                DB::raw("ROUND(AVG($smvProdCaseSql), 2) as production_smv"),
                DB::raw("ROUND(AVG($smvStlCaseSql), 2) as stl_smv"),
                // DB::raw("CASE WHEN d.prod_qty > 0 THEN (SUM(d.prod_qty) * AVG($smvProdCaseSql)) / 60 ELSE 0 END as sah"),
                DB::raw("ROUND(CASE
                        WHEN SUM(CASE WHEN d.status = 'Out' THEN d.prod_qty ELSE 0 END) > 0
                        THEN
                            SUM(CASE WHEN d.status = 'Out' THEN d.prod_qty * ($smvProdCaseSql) ELSE 0 END)
                            / 60
                        ELSE 0
                    END, 2) as sah"),
                    DB::raw("ROUND(CASE
                        WHEN SUM(CASE WHEN d.status = 'Out' THEN d.prod_qty ELSE 0 END) > 0
                        THEN
                            SUM(CASE WHEN d.status = 'Out' THEN d.prod_qty * ($smvStlCaseSql) ELSE 0 END)
                            / 60
                        ELSE 0
                    END, 2) as costing_sah"),
                "a.mo",
                "a.helper",
                "a.iron_man",
                DB::raw('(a.number_worker - (a.mo+a.helper+a.iron_man)) as plan_vs_present_manpower'),
                DB::raw('(a.mo+a.helper+a.iron_man) as total_man_power'),
                DB::raw("ROUND(a.total_man_hrs / NULLIF(a.mo+a.helper+a.iron_man, 0), 2) as avg_w_h"),
                // DB::raw("((SUM(d.prod_qty) * ($smvProdCaseSql)) / 60) / NULLIF(a.total_man_hrs, 0) * 100 as efficiency")
                DB::raw('(plan_target) as plan_target'),
                DB::raw("ROUND(a.number_worker * COALESCE(a.hour, 0), 2) as plan_man_w_h"),
                // DB::raw("((plan_target*($smvProdCaseSql))/60) as plan_sah"),
                DB::raw("ROUND(AVG($smvProdCaseSql), 2) as plan_smv"),
                // DB::raw("((plan_target*AVG($smvProdCaseSql))/60) as plan_sah"),
                // DB::raw("AVG((plan_target*($smvProdCaseSql))/60) as plan_sah"),
                DB::raw("ROUND(AVG(CASE WHEN $smvProdCaseSql > 0 THEN (plan_target * ($smvProdCaseSql)) / 60 ELSE NULL END), 2) as plan_sah"),
                DB::raw("ROUND((AVG(CASE
                        WHEN $smvProdCaseSql > 0
                        THEN (plan_target * ($smvProdCaseSql)) / 60
                        ELSE NULL
                    END) / NULLIF(a.number_worker * COALESCE(a.hour, 0), 0)
                ) * 100, 2) as plan_efficiency"),

                DB::raw("ROUND((CASE
                        WHEN SUM(CASE WHEN d.status = 'Out' THEN d.prod_qty ELSE 0 END) > 0
                        THEN SUM(CASE
                            WHEN d.status = 'Out'
                            THEN d.prod_qty * ($smvProdCaseSql)
                            ELSE 0
                        END) / 60
                        ELSE 0
                    END / NULLIF(a.total_man_hrs, 0)
                ) * 100, 2) as achieved_efficiency"),
                DB::raw("ROUND(SUM(CASE WHEN d.status = 'Out' THEN d.prod_qty ELSE 0 END) * bc.cm, 2) as line_earn_as_per_cm"),
                DB::raw("CONCAT_WS('-', l.hr_line_id, d.po_id) as grp_key")
            )
            ->where('a.shift', $shift)
            ->where('a.opr_id', Line::OPR_SEWING)
            // ->where('d.status', 'Out')
            ->whereBetween('a.production_date', [$startDate, $fields->production_date])
            ->where('a.hr_unit_id', $fields->unit_id)
            // ->where('a.production_date', $endDate)
            // ->where('a.hr_line_id', 359) // 359
            // ->where('l.hr_line_name', '1')
            // ->whereIn('a.hr_unit_id', [2])
            ->where('a.hour', '>', 0)
            ->whereNotIn('a.hr_line_id', [406, 644, 645, 646])
            ->groupBy('a.id', 'a.hr_unit_id', 'a.production_date', 'a.total_man_hrs', 'a.number_worker', 'd.id')
            ->orderBy("f.serial", "ASC")
            ->orderBy("l.serial", "ASC")
            ->get();

        // introducing plan
        $monthlyLineLoadingPlan = DB::table("line_loading_plan_edge as p")
                                ->select("p.line_id",
                                                "p.line",
                                                // "p.order_no",
                                                DB::raw("GROUP_CONCAT(DISTINCT p.order_no SEPARATOR ', ') as orders"),
                                                // "p.style_no",
                                                DB::raw("GROUP_CONCAT(DISTINCT p.style_no SEPARATOR ', ') as styles"),
                                                // "p.po_no",
                                                DB::raw("GROUP_CONCAT(DISTINCT p.po_no SEPARATOR ', ') as pos"),
                                                // "p.color_name",
                                                DB::raw("GROUP_CONCAT(DISTINCT p.color_name SEPARATOR ', ') as colors"),
                                                // DB::raw("AVG(p.manpower) as manpower"),
                                                DB::raw("AVG(p.plan_eff) as plan_eff"),
                                                // DB::raw("AVG(p.cm) as cm"),
                                                "t.plan_date",
                                                // DB::raw("SUM(t.plan_target) as plan_target")
                                                )
                                ->leftJoin("line_loading_target_edge as t", "t.line_loading_id", "p.id")
                                ->where("p.unit_id", $fields->unit_id)
                                ->where("p.plan_month_year", Carbon::parse($fields->production_date)->format('Y-m'))
                                ->whereBetween('t.plan_date', [$startDate, $fields->production_date])
                                ->whereIn("p.line_id", $monthlyProductionData->pluck('hr_line_id')->unique()->toArray())
                                ->groupBy('plan_date', 'line_id')
                                ->get();

        // introduce smv check from ie smv database
        $styleIds = null_clean_array($monthlyProductionData->pluck('stl_id')->unique()->toArray());
        // dd($styleIds);

        $lineNDateWiseSMVs = null;
        // Finding line wise style production smv
        $lineNDateWiseSMVs = DB::table("mbm_ie.ie_style_smv as s")
            ->select("s.stl_id", "s.category", "s.smv", "o.date", "o.line_id", DB::raw("CONCAT_WS('-', s.stl_id, o.line_id) as grp_key"))
            ->leftJoin("mbm_ie.ie_style_operations as o", "o.ie_style_smv_id", "s.id")
            ->whereIn("s.stl_id", $styleIds)
            ->where("o.date", "<=", $fields->production_date)
            ->where("s.unit_id", $fields->unit_id)->orderBy('o.date', 'desc')
            ->get()->groupBy("grp_key")->map(function ($item) {
                return $item->keyBy('date');
            });
        // dd($lineNDateWiseSMVs);


        $monthlyProductionData = $monthlyProductionData->groupBy('production_date');
        $monthlyLineLoadingPlan = $monthlyLineLoadingPlan->groupBy('plan_date')->map(function ($item) {
            return $item->groupBy('line_id')->map(function ($_item) {
                return $_item->first()->plan_eff;
            });
        });

        $mtdDataSets = [];
        $mtdPlanSah = [];
        $mtdPlanTarget = [];
        $mtdOutput = [];
        $mtdTotalManPower = [];
        $mtdLineSah = [];
        $mtdLineManHrs = [];
        $mtdFloorPlanTarget = [];
        $mtdFloorPlanSah = [];
        $mtdDayWorkingHour = [];
        $mtdFloorWiseData = [];
        $mtdCost = [];
        $mtdEarn = [];
        $mtdProfitLoss = [];

        $snapshotOutput = [];
        $snapshotEarn = [];
        $snapshotSah = [];

        $monthlyProductionData->map(function ($dateItem, $dKey) use ($snapshotData, $monthlyLineLoadingPlan, $cpm, &$mtdPlanTarget, &$mtdOutput, &$mtdTotalManPower, &$mtdDataSets, &$mtdPlanSah, &$mtdLineSah, &$mtdLineManHrs, &$mtdFloorPlanTarget, &$mtdFloorPlanSah, &$mtdDayWorkingHour, &$mtdFloorWiseData, &$mtdCost, &$mtdEarn, &$mtdProfitLoss, $lineNDateWiseSMVs, $fields, &$snapshotOutput, &$snapshotEarn, &$snapshotSah) { // EACH DATE SCOPE
            // dd($dKey, $snapshotData[$dKey]);
            // The following variable holds only specific dates data
            // dd($snapshotData[$dKey]->details);
            if ($snapshotData->count() > 0) {
                $snapshotDataOnSpecificDate = !empty($snapshotData[$dKey]) && isset($snapshotData[$dKey]->details) ? $snapshotData[$dKey]->details->where('type', 1) : null;
                $snapshotDataOnSpecificDataByFloor = !is_null($snapshotDataOnSpecificDate) ? $snapshotDataOnSpecificDate->where('type', 1)->groupBy('floor_id') : null;

                $snapshotOutput[$dKey] = !is_null($snapshotDataOnSpecificDataByFloor) ? $snapshotDataOnSpecificDataByFloor->map(function ($item) {
                    return $item->sum('output_qty');
                })->toArray() : null;

                $snapshotEarn[$dKey] = !is_null($snapshotDataOnSpecificDataByFloor) ? $snapshotDataOnSpecificDataByFloor->map(function ($item) {
                    return $item->sum('line_earn_as_per_cm');
                })->toArray() : null;

                // $snapshotSah[$dKey] = $snapshotDataOnSpecificDataByFloor->map(function ($item) {
                //     return $item->sum('day_sah'); // ADD CONDITION IF output_qty > 0
                // })->toArray();
                $snapshotSah[$dKey] = !is_null($snapshotDataOnSpecificDataByFloor) ? $snapshotDataOnSpecificDataByFloor->map(function ($items) {
                    return $items->filter(function ($item) {
                        return $item->output_qty > 0;
                    })->sum('day_sah');
                })->toArray() : null;
                // dump($snapshotOutput);

                $planData = $monthlyLineLoadingPlan[$dKey] ?? null;
                $mtdDataSets[$dKey] = [];
                $mtdPlanTarget[$dKey] = [];
                $mtdOutput[$dKey] = [];
                $mtdTotalManPower[$dKey] = [];
                $mtdPlanSah[$dKey] = [];
                $mtdLineSah[$dKey] = [];
                $mtdLineManHrs[$dKey] = [];
                $mtdFloorPlanTarget[$dKey] = [];
                $mtdFloorPlanSah[$dKey] = [];
                $mtdDayWorkingHour[$dKey] = [];
                $mtdFloorWiseData[$dKey] = [];
                $mtdCost[$dKey] = [];
                $mtdEarn[$dKey] = [];
                $mtdProfitLoss[$dKey] = [];

                $dateItem->map(function ($item) use ($snapshotDataOnSpecificDate, $cpm, $planData, $dKey, &$mtdPlanTarget, &$mtdOutput, &$mtdTotalManPower, &$mtdPlanSah, &$mtdLineSah, &$mtdLineManHrs, &$mtdCost, &$mtdEarn, $lineNDateWiseSMVs, $fields) {
                    // if (!is_null($snapshotDataOnSpecificDate)) {
                    //     // $dayEfficiencyData = $snapshotDataOnSpecificDate->details;
                    // }

                        // dd($snapshotDataOnSpecificDate->groupBy('line_id'));
                        // dd($item);
                    $lineSpecificSnapshotData = null;
                    $lineSpecificSnapshotDataAll = null;
                    $lineNPoSpecificSnapshotData = null;
                    $lineSpecificSnapshotDataFirst = null;
                    if (!is_null($snapshotDataOnSpecificDate)
                        && $snapshotDataOnSpecificDate->groupBy('line_id')
                        && isset($snapshotDataOnSpecificDate->groupBy('line_id')[$item->hr_line_id])) {
                        $lineSpecificSnapshotDataAll = $snapshotDataOnSpecificDate->groupBy('line_id')[$item->hr_line_id];
                        $lineSpecificSnapshotDataFirst = $snapshotDataOnSpecificDate->groupBy('line_id')[$item->hr_line_id]->first();
                        $lineNPoSpecificSnapshotData = isset($lineSpecificSnapshotDataAll->keyBy('po_id')[$item->po_id]) ? $lineSpecificSnapshotDataAll->keyBy('po_id')[$item->po_id] : null;
                    }
                    // dd($item->hr_line_id, $item->po_id, $lineNPoSpecificSnapshotData);
                    $snapshotPlanTarget = !is_null($lineSpecificSnapshotDataFirst) ? $lineSpecificSnapshotDataFirst->plan_target : null;
                    $snapshotPlanManpower = !is_null($lineSpecificSnapshotDataFirst) ? $lineSpecificSnapshotDataFirst->plan_manpower : null;
                    $snapshotPlanWorkingHour = !is_null($lineSpecificSnapshotDataFirst) ? $lineSpecificSnapshotDataFirst->plan_working_hour : null;
                    $snapshotPlanManHour = !is_null($lineSpecificSnapshotDataFirst) ? $lineSpecificSnapshotDataFirst->plan_man_hour : null;
                    $snapshotPlanSah = !is_null($lineSpecificSnapshotDataFirst) ? $lineSpecificSnapshotDataFirst->plan_sah : null;

                    $snapshotManpower = !is_null($lineSpecificSnapshotDataFirst) ? $lineSpecificSnapshotDataFirst->manpower : null;
                    $snapshotHelper = !is_null($lineSpecificSnapshotDataFirst) ? $lineSpecificSnapshotDataFirst->helper : null;
                    $snapshotIronMan = !is_null($lineSpecificSnapshotDataFirst) ? $lineSpecificSnapshotDataFirst->iron_man : null;
                    $snapshotTotalManpower = !is_null($lineSpecificSnapshotDataFirst) ? $lineSpecificSnapshotDataFirst->total_manpower : null;
                    $snapshotDayWorkingHour = !is_null($lineSpecificSnapshotDataFirst) ? $lineSpecificSnapshotDataFirst->day_working_hour : null;
                    $snapshotTotalDayManHrs = !is_null($lineSpecificSnapshotDataFirst) ? $lineSpecificSnapshotDataFirst->total_day_man_hrs : null;
                    $snapshotLineEfficiency = !is_null($lineSpecificSnapshotDataFirst) ? $lineSpecificSnapshotDataFirst->line_efficiency : null;

                    $snapshotOutput = !is_null($lineSpecificSnapshotDataAll) ? $lineSpecificSnapshotDataAll->sum('output_qty') : null;
                    $snapshotDaySah = !is_null($lineSpecificSnapshotDataAll) ? $lineSpecificSnapshotDataAll->where('output_qty', '>', 0)->sum('day_sah') : null;
                    $snapshotLineCostAsPerCm = !is_null($lineSpecificSnapshotDataAll) ? $lineSpecificSnapshotDataAll->sum('line_cost_as_per_cm') : null;
                    $snapshotLineEarnAsPerCm = !is_null($lineSpecificSnapshotDataAll) ? $lineSpecificSnapshotDataAll->sum('line_earn_as_per_cm') : null;

                        // $snapshotDataOnSpecificDate->groupBy('line_id')[$item->line_id];
                    $initialProductionSMV = $item->production_smv;

                    if (!is_null($lineNDateWiseSMVs)) {
                        if (isset($lineNDateWiseSMVs[$item->stl_id.'-'.$item->hr_line_id])) {
                            if (isset($lineNDateWiseSMVs[$item->stl_id.'-'.$item->hr_line_id][$fields->production_date])) {
                                $item->production_smv = $lineNDateWiseSMVs[$item->stl_id.'-'.$item->hr_line_id][$fields->production_date]->smv;
                            }

                            if (!isset($lineNDateWiseSMVs[$item->stl_id.'-'.$item->hr_line_id][$fields->production_date])) {
                                $item->production_smv = $lineNDateWiseSMVs[$item->stl_id.'-'.$item->hr_line_id]->values()->first()->smv;
                            }
                        }
                    }

                    if ($initialProductionSMV !== $item->production_smv) {
                        // calculate sah
                        $item->sah = ($item->total_prod_qty * $item->production_smv) / 60;
                    }

                    if (!isset($mtdPlanTarget[$dKey][$item->hr_floor_id])) {
                        $mtdPlanTarget[$dKey][$item->hr_floor_id] = [];
                    }

                    if (!isset($mtdPlanTarget[$dKey][$item->hr_floor_id][$item->hr_line_id])) { // REPLACE WITH SNAPSHOT
                        $mtdPlanTarget[$dKey][$item->hr_floor_id][$item->hr_line_id] = !is_null($snapshotPlanTarget) ? $snapshotPlanTarget : $item->plan_target;
                    }

                    if (!isset($mtdOutput[$dKey][$item->hr_floor_id])) {
                        $mtdOutput[$dKey][$item->hr_floor_id] = 0;
                    }
                    // dd($item);
                    // REPLACE BY SNAPSHOT
                    // dd($lineNPoSpecificSnapshotData);
                    // $mtdOutput[$dKey][$item->hr_floor_id] += !is_null($lineNPoSpecificSnapshotData) ? $lineNPoSpecificSnapshotData->output_qty : $item->total_prod_qty;
                    $mtdOutput[$dKey][$item->hr_floor_id] += $item->total_prod_qty;

                    // if (!is_null($snapshotOutput)) { // REPLACE WITH SNAPSHOT
                    //     $mtdOutput[$dKey][$item->hr_floor_id] = $snapshotOutput;
                    // }



                    if (!isset($mtdTotalManPower[$dKey][$item->hr_floor_id])) {
                        $mtdTotalManPower[$dKey][$item->hr_floor_id] = [];
                    }

                    if (!isset($mtdTotalManPower[$dKey][$item->hr_floor_id][$item->hr_line_id])) { // REPLACE WITH SNAPTHOT
                        $mtdTotalManPower[$dKey][$item->hr_floor_id][$item->hr_line_id] = !is_null($snapshotTotalManpower) ? $snapshotTotalManpower : $item->total_man_power;
                    }



                    // if (!isset($mtdTotalManPower[$dKey][$item->hr_floor_id])) {
                    //     $mtdTotalManPower[$dKey][$item->hr_floor_id] = 0;
                    // }
                    // $mtdTotalManPower[$dKey][$item->hr_floor_id] += $item->total_man_power;

                    if (!isset($mtdLineSah[$dKey][$item->hr_floor_id])) {
                        $mtdLineSah[$dKey][$item->hr_floor_id] = 0;
                    }
                    $mtdLineSah[$dKey][$item->hr_floor_id] += $item->sah;

                    if (!isset($mtdLineManHrs[$dKey][$item->hr_floor_id])) {
                        $mtdLineManHrs[$dKey][$item->hr_floor_id] = [];
                    }
                    if (!isset($mtdLineManHrs[$dKey][$item->hr_floor_id][$item->hr_line_id])) { // REPLACE WITH SNAPSHOT
                        $mtdLineManHrs[$dKey][$item->hr_floor_id][$item->hr_line_id] = !is_null($snapshotTotalDayManHrs) ? $snapshotTotalDayManHrs : $item->total_man_hrs;
                    }

                    $planEff = isset($planData[$item->hr_line_id]) ? round($planData[$item->hr_line_id], 2) : 0;
                    if (!isset($mtdPlanSah[$dKey][$item->hr_floor_id])) {
                        $mtdPlanSah[$dKey][$item->hr_floor_id] = [];
                    }
                    if (!isset($mtdPlanSah[$dKey][$item->hr_floor_id][$item->hr_line_id])) {
                        $mtdPlanSah[$dKey][$item->hr_floor_id][$item->hr_line_id] = $planEff > 0 ? round(($planEff / 100) * ($item->number_worker * $item->plan_hour), 2) : 0;
                    }
                    if (!is_null($snapshotPlanSah)) { // REPLACE WITH SNAPSHOT
                        $mtdPlanSah[$dKey][$item->hr_floor_id][$item->hr_line_id] = $snapshotPlanSah;
                    }

                    if (!isset($mtdCost[$dKey][$item->hr_floor_id])) {
                        $mtdCost[$dKey][$item->hr_floor_id] = [];
                    }
                    if (!isset($mtdCost[$dKey][$item->hr_floor_id][$item->hr_line_id])) { // REPLACE WITH SNAPSHOT
                        $mtdCost[$dKey][$item->hr_floor_id][$item->hr_line_id] = (!is_null($snapshotTotalDayManHrs) ? $snapshotTotalDayManHrs : $item->total_man_hrs) * $cpm * 60;
                    }
                    // if (!is_null($snapshotLineCostAsPerCm)) {
                    //     $mtdCost[$dKey][$item->hr_floor_id][$item->hr_line_id] = $snapshotLineCostAsPerCm;
                    // }
                    // $mtdCost[$dKey][$item->hr_floor_id] += $item->total_man_hrs * $cpm * 60;

                    if (!isset($mtdEarn[$dKey][$item->hr_floor_id])) {
                        $mtdEarn[$dKey][$item->hr_floor_id] = 0;
                    }
                    $mtdEarn[$dKey][$item->hr_floor_id] += $item->line_earn_as_per_cm;
                });
            } else {
                $planData = $monthlyLineLoadingPlan[$dKey] ?? null;
                $mtdDataSets[$dKey] = [];
                $mtdPlanTarget[$dKey] = [];
                $mtdOutput[$dKey] = [];
                $mtdTotalManPower[$dKey] = [];
                $mtdPlanSah[$dKey] = [];
                $mtdLineSah[$dKey] = [];
                $mtdLineManHrs[$dKey] = [];
                $mtdFloorPlanTarget[$dKey] = [];
                $mtdFloorPlanSah[$dKey] = [];
                $mtdDayWorkingHour[$dKey] = [];
                $mtdFloorWiseData[$dKey] = [];
                $mtdCost[$dKey] = [];
                $mtdEarn[$dKey] = [];
                $mtdProfitLoss[$dKey] = [];

                $dateItem->map(function ($item) use ($cpm, $planData, $dKey, &$mtdPlanTarget, &$mtdOutput, &$mtdTotalManPower, &$mtdPlanSah, &$mtdLineSah, &$mtdLineManHrs, &$mtdCost, &$mtdEarn, $lineNDateWiseSMVs, $fields) {
                    $initialProductionSMV = $item->production_smv;

                    if (!is_null($lineNDateWiseSMVs)) {
                        if (isset($lineNDateWiseSMVs[$item->stl_id.'-'.$item->hr_line_id])) {
                            if (isset($lineNDateWiseSMVs[$item->stl_id.'-'.$item->hr_line_id][$fields->production_date])) {
                                $item->production_smv = $lineNDateWiseSMVs[$item->stl_id.'-'.$item->hr_line_id][$fields->production_date]->smv;
                            }

                            if (!isset($lineNDateWiseSMVs[$item->stl_id.'-'.$item->hr_line_id][$fields->production_date])) {
                                $item->production_smv = $lineNDateWiseSMVs[$item->stl_id.'-'.$item->hr_line_id]->values()->first()->smv;
                            }
                        }
                    }

                    if ($initialProductionSMV !== $item->production_smv) {
                        // calculate sah
                        $item->sah = ($item->total_prod_qty * $item->production_smv) / 60;
                    }

                    if (!isset($mtdPlanTarget[$dKey][$item->hr_floor_id])) {
                        $mtdPlanTarget[$dKey][$item->hr_floor_id] = [];
                    }

                    if (!isset($mtdPlanTarget[$dKey][$item->hr_floor_id][$item->hr_line_id])) {
                        $mtdPlanTarget[$dKey][$item->hr_floor_id][$item->hr_line_id] = $item->plan_target;
                    }

                    if (!isset($mtdOutput[$dKey][$item->hr_floor_id])) {
                        $mtdOutput[$dKey][$item->hr_floor_id] = 0;
                    }
                    $mtdOutput[$dKey][$item->hr_floor_id] += $item->total_prod_qty;



                    if (!isset($mtdTotalManPower[$dKey][$item->hr_floor_id])) {
                        $mtdTotalManPower[$dKey][$item->hr_floor_id] = [];
                    }

                    if (!isset($mtdTotalManPower[$dKey][$item->hr_floor_id][$item->hr_line_id])) {
                        $mtdTotalManPower[$dKey][$item->hr_floor_id][$item->hr_line_id] = $item->total_man_power;
                    }



                    // if (!isset($mtdTotalManPower[$dKey][$item->hr_floor_id])) {
                    //     $mtdTotalManPower[$dKey][$item->hr_floor_id] = 0;
                    // }
                    // $mtdTotalManPower[$dKey][$item->hr_floor_id] += $item->total_man_power;

                    if (!isset($mtdLineSah[$dKey][$item->hr_floor_id])) {
                        $mtdLineSah[$dKey][$item->hr_floor_id] = 0;
                    }
                    $mtdLineSah[$dKey][$item->hr_floor_id] += $item->sah;

                    if (!isset($mtdLineManHrs[$dKey][$item->hr_floor_id])) {
                        $mtdLineManHrs[$dKey][$item->hr_floor_id] = [];
                    }
                    if (!isset($mtdLineManHrs[$dKey][$item->hr_floor_id][$item->hr_line_id])) {
                        $mtdLineManHrs[$dKey][$item->hr_floor_id][$item->hr_line_id] = $item->total_man_hrs;
                    }

                    $planEff = isset($planData[$item->hr_line_id]) ? round($planData[$item->hr_line_id], 2) : 0;
                    if (!isset($mtdPlanSah[$dKey][$item->hr_floor_id])) {
                        $mtdPlanSah[$dKey][$item->hr_floor_id] = [];
                    }
                    if (!isset($mtdPlanSah[$dKey][$item->hr_floor_id][$item->hr_line_id])) {
                        $mtdPlanSah[$dKey][$item->hr_floor_id][$item->hr_line_id] = $planEff > 0 ? round(($planEff / 100) * ($item->number_worker * $item->plan_hour), 2) : 0;
                    }

                    if (!isset($mtdCost[$dKey][$item->hr_floor_id])) {
                        $mtdCost[$dKey][$item->hr_floor_id] = [];
                    }
                    if (!isset($mtdCost[$dKey][$item->hr_floor_id][$item->hr_line_id])) {
                        $mtdCost[$dKey][$item->hr_floor_id][$item->hr_line_id] = $item->total_man_hrs * $cpm * 60;
                    }
                    // $mtdCost[$dKey][$item->hr_floor_id] += $item->total_man_hrs * $cpm * 60;

                    if (!isset($mtdEarn[$dKey][$item->hr_floor_id])) {
                        $mtdEarn[$dKey][$item->hr_floor_id] = 0;
                    }
                    $mtdEarn[$dKey][$item->hr_floor_id] += $item->line_earn_as_per_cm;
                });
            }
        });

        // TOTAL MANPOWER
        // dd($mtdTotalManPower);
        $mtdTotalManPower = collect($mtdTotalManPower)->map(function ($item) {
            return collect($item)->map(function ($_item) {
                return array_sum($_item);
            })->toArray();
        })->toArray();

        $result = [];
        foreach ($mtdTotalManPower as $date => $items) {
            foreach ($items as $id => $value) {
                if (!isset($result[$id])) {
                    $result[$id] = 0;
                }
                $result[$id] += $value;
            }
        }
        $mtdTotalManPower = $result;
        unset($result);

        // PLAN TARGET
        $mtdPlanTarget = collect($mtdPlanTarget)->map(function ($item) {
            return collect($item)->map(function ($_item) {
                return array_sum($_item);
            })->toArray();
        })->toArray();

        $result = [];
        foreach ($mtdPlanTarget as $date => $items) {
            foreach ($items as $id => $value) {
                if (!isset($result[$id])) {
                    $result[$id] = 0;
                }
                $result[$id] += $value;
            }
        }
        $mtdPlanTarget = $result;
        unset($result);


        // dd($mtdTotalManPower, $mtdPlanTarget);

        // OUTPUT
        // dump($mtdOutput);
        $result = [];
        foreach ($mtdOutput as $date => $items) {
            if (isset($snapshotOutput[$date])) { // REPLACE WITH SNAPSHOT [IF ANY]
                $items = $snapshotOutput[$date];
            }

            foreach ($items as $id => $value) {
                if (!isset($result[$id])) {
                    $result[$id] = 0;
                }
                $result[$id] += $value;
            }
        }
        $mtdOutput = $result;
        // dd($mtdOutput);
        unset($result);

        // DEVIATION
        $deviation = [];
        // Calculate deviation for IDs in $mtdOutput
        foreach ($mtdOutput as $id => $outputValue) {
            $planValue = isset($mtdPlanTarget[$id]) ? $mtdPlanTarget[$id] : 0;
            $deviation[$id] = $outputValue - $planValue;
        }
        // Include IDs in $mtdPlanTarget that are not in $mtdOutput
        foreach ($mtdPlanTarget as $id => $planValue) {
            if (!isset($mtdOutput[$id])) {
                $deviation[$id] = 0 - $planValue; // Output is 0, so deviation is negative plan
            }
        }

        $mtdLineManHrs = collect($mtdLineManHrs)->map(function ($item) {
            return collect($item)->map(function ($_item) {
                return array_sum($_item);
            })->toArray();
        })->toArray();

        $result = [];
        foreach ($mtdLineManHrs as $date => $items) {
            foreach ($items as $id => $value) {
                if (!isset($result[$id])) {
                    $result[$id] = 0;
                }
                $result[$id] += $value;
            }
        }
        $mtdLineManHrs = $result;
        unset($result);

        // // MANPOWER
        // foreach ($mtdTotalManPower as $date => $items) {
        //     foreach ($items as $id => $value) {
        //         if (!isset($result[$id])) {
        //             $result[$id] = 0;
        //         }
        //         $result[$id] += $value;
        //     }
        // }
        // $mtdTotalManPower = $result;
        // unset($result);

        // // DAY MAN HRS
        $mtdDayWorkingHours = [];
        // Calculate working hours for IDs in $mtdLineManHrs
        foreach ($mtdLineManHrs as $id => $manHrs) {
            $manPower = isset($mtdTotalManPower[$id]) ? $mtdTotalManPower[$id] : 0;
            $mtdDayWorkingHours[$id] = $manPower > 0 ? $manHrs / $manPower : 0;
        }
        // Include IDs in $mtdTotalManPower that are not in $mtdLineManHrs
        foreach ($mtdTotalManPower as $id => $manPower) {
            if (!isset($mtdLineManHrs[$id])) {
                $mtdDayWorkingHours[$id] = 0; // No man-hours, so working hours are 0
            }
        }

        // dd($mtdDayWorkingHours);

        // dd($mtdTotalManPower, $mtdPlanTarget);

        // PLAN SAH
        $mtdPlanSah = collect($mtdPlanSah)->map(function ($item) {
            return collect($item)->map(function ($_item) {
                return array_sum($_item);
            })->toArray();
        })->toArray();

        $result = [];
        foreach ($mtdPlanSah as $date => $items) {
            foreach ($items as $id => $value) {
                if (!isset($result[$id])) {
                    $result[$id] = 0;
                }
                $result[$id] += $value;
            }
        }
        $mtdPlanSah = $result;
        unset($result);

        // ACHIEVE SAH
        $result = [];
        foreach ($mtdLineSah as $date => $items) {
            if (isset($snapshotSah[$date])) { // REPLACE WITH SNAPSHOT [IF ANY]
                $items = $snapshotSah[$date];
            }
            foreach ($items as $id => $value) {
                if (!isset($result[$id])) {
                    $result[$id] = 0;
                }
                $result[$id] += $value;
            }
        }
        $mtdLineSah = $result;
        unset($result);

        // COST
        $mtdCost = collect($mtdCost)->map(function ($item) {
            return collect($item)->map(function ($_item) {
                return array_sum($_item);
            })->toArray();
        })->toArray();

        $result = [];
        foreach ($mtdCost as $date => $items) { // ALREADY REPLACED FROM THE PREVIOUS LOOP [IF ANY]
            foreach ($items as $id => $value) {
                if (!isset($result[$id])) {
                    $result[$id] = 0;
                }
                $result[$id] += $value;
            }
        }
        $mtdCost = $result;
        unset($result);

        // dd($mtdEarn);
        // EARN
        $result = [];
        foreach ($mtdEarn as $date => $items) {
            if (isset($snapshotEarn[$date])) { // REPLACE WITH SNAPSHOT [IF ANY]
                $items = $snapshotEarn[$date];
            }
            foreach ($items as $id => $value) {
                if (!isset($result[$id])) {
                    $result[$id] = 0;
                }
                $result[$id] += $value;
            }
        }
        $mtdEarn = $result;
        unset($result);

        // PROFIT
        $profit = [];
        // Calculate profit for IDs in $mtdEarn
        foreach ($mtdEarn as $id => $earnValue) {
            $costValue = isset($mtdCost[$id]) ? $mtdCost[$id] : 0;
            $profit[$id] = $earnValue - $costValue;
        }
        // Include IDs in $mtdCost that are not in $mtdEarn
        foreach ($mtdCost as $id => $costValue) {
            if (!isset($mtdEarn[$id])) {
                $profit[$id] = 0 - $costValue; // Earnings are 0, so profit is negative cost
            }
        }

        $productionData = DB::table('pt_sewing_daily_line_targets as a')
            ->leftJoin('daily_productions as d', 'd.pt_daily_line_target_id', '=', 'a.id')
            ->leftJoin('mr_style as s', 's.stl_id', '=', 'd.stl_id')
            ->leftJoin('mr_buyer as b', 'b.b_id', 's.mr_buyer_b_id')
            ->leftJoin('hr_line as l', 'a.hr_line_id', 'l.hr_line_id')
            ->leftJoin('hr_floor as f', 'a.hr_floor_id', 'f.hr_floor_id')
            // ->leftJoin('mr_stl_bom_other_costing as boc', 'boc.mr_style_stl_id', 's.stl_id')
            ->leftJoin('mr_order_bom_other_costing as bc', 'bc.mr_order_entry_order_id', 'd.order_id')
            ->leftJoin('mr_product_type as t', 's.prd_type_id', 't.prd_type_id')
            ->select(
                'a.id',
                'd.prod_unit_id as hr_unit_id',
                'f.serial as floor_serial',
                'f.hr_floor_id',
                'f.hr_floor_name',
                'a.hr_line_id',
                'l.serial as line_serial',
                'l.hr_line_name',
                'b.b_id as mr_buyer_b_id',
                'b.b_shortname as buyer',
                'bc.agent_fob',
                't.prd_type_name',
                'a.hr_unit_id as prod_unit_id',
                'a.production_date',
                'd.stl_id',
                'd.e_stl_no as stl_no',
                'd.order_id',
                'd.e_order_code as order_code',
                'd.e_po_no as po_no',
                'd.clr_id',
                'd.e_clr_name as color_name',
                'd.po_id',
                'd.mr_operation_type_id',
                'bc.cm',
                'd.status',
                'd.id as dp_id',
                'a.total_man_hrs', 'a.number_worker', 'a.hour as plan_hour',
                DB::raw("SUM(CASE WHEN d.status = 'In' THEN d.prod_qty ELSE 0 END) as in_d_p_prod_qty"),
                DB::raw("SUM(CASE WHEN a.shift = $shift AND d.status = 'Out' THEN d.prod_qty ELSE 0 END) as total_prod_qty"),
                DB::raw("ROUND(AVG($smvProdCaseSql), 2) as production_smv"),
                DB::raw("ROUND(AVG($smvStlCaseSql), 2) as stl_smv"),
                // DB::raw("CASE WHEN d.prod_qty > 0 THEN (SUM(d.prod_qty) * AVG($smvProdCaseSql)) / 60 ELSE 0 END as sah"),
                DB::raw("ROUND(CASE
                        WHEN SUM(CASE WHEN d.status = 'Out' THEN d.prod_qty ELSE 0 END) > 0
                        THEN
                            SUM(CASE WHEN d.status = 'Out' THEN d.prod_qty * ($smvProdCaseSql) ELSE 0 END)
                            / 60
                        ELSE 0
                    END, 2) as sah"),
                    DB::raw("ROUND(CASE
                        WHEN SUM(CASE WHEN d.status = 'Out' THEN d.prod_qty ELSE 0 END) > 0
                        THEN
                            SUM(CASE WHEN d.status = 'Out' THEN d.prod_qty * ($smvStlCaseSql) ELSE 0 END)
                            / 60
                        ELSE 0
                    END, 2) as costing_sah"),
                "a.mo",
                "a.helper",
                "a.iron_man",
                DB::raw('(a.number_worker - (a.mo+a.helper+a.iron_man)) as plan_vs_present_manpower'),
                DB::raw('(a.mo+a.helper+a.iron_man) as total_man_power'),
                DB::raw("ROUND(a.total_man_hrs / NULLIF(a.mo+a.helper+a.iron_man, 0), 2) as avg_w_h"),
                // DB::raw("((SUM(d.prod_qty) * ($smvProdCaseSql)) / 60) / NULLIF(a.total_man_hrs, 0) * 100 as efficiency")
                DB::raw('(plan_target) as plan_target'),
                DB::raw("ROUND(a.number_worker * COALESCE(a.hour, 0), 2) as plan_man_w_h"),
                // DB::raw("((plan_target*($smvProdCaseSql))/60) as plan_sah"),
                DB::raw("ROUND(AVG($smvProdCaseSql), 2) as plan_smv"),
                // DB::raw("((plan_target*AVG($smvProdCaseSql))/60) as plan_sah"),
                // DB::raw("AVG((plan_target*($smvProdCaseSql))/60) as plan_sah"),
                DB::raw("ROUND(AVG(CASE WHEN $smvProdCaseSql > 0 THEN (plan_target * ($smvProdCaseSql)) / 60 ELSE NULL END), 2) as plan_sah"),
                DB::raw("ROUND((AVG(CASE
                        WHEN $smvProdCaseSql > 0
                        THEN (plan_target * ($smvProdCaseSql)) / 60
                        ELSE NULL
                    END) / NULLIF(a.number_worker * COALESCE(a.hour, 0), 0)
                ) * 100, 2) as plan_efficiency"),

                DB::raw("ROUND((CASE
                        WHEN SUM(CASE WHEN d.status = 'Out' THEN d.prod_qty ELSE 0 END) > 0
                        THEN SUM(CASE
                            WHEN d.status = 'Out'
                            THEN d.prod_qty * ($smvProdCaseSql)
                            ELSE 0
                        END) / 60
                        ELSE 0
                    END / NULLIF(a.total_man_hrs, 0)
                ) * 100, 2) as achieved_efficiency"),
                DB::raw("ROUND(SUM(CASE WHEN d.status = 'Out' THEN d.prod_qty ELSE 0 END) * bc.cm, 2) as line_earn_as_per_cm"),
                DB::raw("CONCAT_WS('-', l.hr_line_id, d.po_id) as grp_key")
            )
            ->where('a.shift', $shift)
            ->where('a.opr_id', Line::OPR_SEWING)
            // ->where('d.status', 'Out')
            ->where('a.production_date', $fields->production_date)
            ->where('a.hr_unit_id', $fields->unit_id)
            // ->where('a.production_date', $endDate)
            // ->where('a.hr_line_id', 359) // 359
            // ->where('l.hr_line_name', '1')
            // ->whereIn('a.hr_unit_id', [2])
            ->where('a.hour', '>', 0)
            ->whereNotIn('a.hr_line_id', [406, 644, 645, 646])
            ->groupBy('a.id', 'a.hr_unit_id', 'a.production_date', 'a.total_man_hrs', 'a.number_worker', 'd.id')
            ->orderBy("f.serial", "ASC")
            ->orderBy("l.serial", "ASC")
            ->get();
        // dd(collect($productionData)->sum('total_man_hrs'),collect($productionData)->where('status', 'Out')->pluck('total_prod_qty', 'dp_id'));
        $grpKeys = $productionData->pluck('grp_key')->toArray();

        $productionByLine = $productionData->groupBy("hr_line_id")->map(function ($item) {
            return $item->sum('total_prod_qty');
        });//->sum('total_prod_qty');

        $lineWisePOQty = DB::table('daily_productions as d')
            ->join('pt_sewing_daily_line_targets as a', 'a.id', '=', 'd.pt_daily_line_target_id')
            ->select(
                'a.hr_line_id',
                'd.po_id',
                'd.status',
                DB::raw("GROUP_CONCAT(DISTINCT d.id SEPARATOR ', ') as dp_ids"),
                DB::raw("MIN(d.prod_date) as sewing_start_date"),
                DB::raw("COUNT(*) as running_days"),
                DB::raw('SUM(d.prod_qty) as total_qty'),
                DB::raw("CONCAT_WS('-', a.hr_line_id, d.po_id, d.status) as grp_k")
            )
            ->where('d.prod_unit_id', $fields->unit_id)
            ->whereIn(DB::raw("CONCAT_WS('-', a.hr_line_id, d.po_id)"), $grpKeys)
            ->where('d.prod_date', '<=',$fields->production_date)
            ->groupBy('a.hr_line_id', 'd.po_id', 'd.status')
            ->orderBy('a.hr_line_id')
            ->orderBy('d.po_id')
            ->get()
            ->keyBy('grp_k');

        $lineIds = DB::table("hr_line")
            ->select('hr_line_id')
            ->where('hr_line_unit_id', $fields->unit_id)
            ->where('opr_id', LINE::OPR_SEWING)
            ->get()->pluck('hr_line_id')->toArray();

        // introducing plan
        $line_loading_plan = DB::table("line_loading_plan_edge as p")
                                ->select("p.line_id",
                                                "p.line",
                                                // "p.order_no",
                                                DB::raw("GROUP_CONCAT(DISTINCT p.order_no SEPARATOR ', ') as orders"),
                                                // "p.style_no",
                                                DB::raw("GROUP_CONCAT(DISTINCT p.style_no SEPARATOR ', ') as styles"),
                                                // "p.po_no",
                                                DB::raw("GROUP_CONCAT(DISTINCT p.po_no SEPARATOR ', ') as pos"),
                                                // "p.color_name",
                                                DB::raw("GROUP_CONCAT(DISTINCT p.color_name SEPARATOR ', ') as colors"),
                                                // DB::raw("AVG(p.manpower) as manpower"),
                                                DB::raw("AVG(p.plan_eff) as plan_eff"),
                                                // DB::raw("AVG(p.cm) as cm"),
                                                "t.plan_date",
                                                DB::raw("SUM(t.plan_target) as plan_target")
                                                )
                                ->leftJoin("line_loading_target_edge as t", "t.line_loading_id", "p.id")
                                ->where("p.unit_id", $fields->unit_id)
                                ->where("p.plan_month_year", Carbon::parse($fields->production_date)->format('Y-m'))
                                ->where('t.plan_date', $fields->production_date)
                                ->whereIn("p.line_id", $lineIds)
                                ->groupBy('line_id')
                                ->get()->keyBy('line_id');

        $unitFloors = DB::table('cuttingedgedb.hr_line as l')
            ->leftJoin('cuttingedgedb.hr_floor as f', 'f.hr_floor_id', '=', 'l.hr_line_floor_id')
            ->select('l.hr_line_id', 'f.hr_floor_id')
            ->where('l.hr_line_unit_id', $fields->unit_id)
            ->whereIn('l.hr_line_id', $lineIds)
            ->where('l.opr_id', LINE::OPR_SEWING)
            ->get()->keyBy('hr_line_id');

        // Plan Targets
        $planTargetsByLine = $line_loading_plan->map(function ($item) {
            return $item->plan_target;
        });
        $line_loading_plan = $line_loading_plan->map(function ($item) use ($unitFloors) {
            $item->floor_id = $unitFloors[$item->line_id]->hr_floor_id;

            return $item;
        });
        $lineLoadingPlanGroupByFloor = $line_loading_plan->groupBy('floor_id');
        $planTargetByFloor = $lineLoadingPlanGroupByFloor->map(function ($item) {
            return $item->sum('plan_target');
        });
        
        $planTargetsTotal = $line_loading_plan->sum('plan_target');

        // dd($planTargetsByLine, $planTargetByFloor, $planTargetsTotal);

        $costingSah = [];
        $lineSah = [];
        $lineManHrs = [];
        $floorPlanTarget = [];
        $floorPlanSah = [];
        $dayWorkingHour = [];
        $floorWiseData = [];
        $currentDateSanpshot = isset($snapshotData[$fields->production_date]) ? $snapshotData[$fields->production_date]->details : null;
        $desId = isset($snapshotData[$fields->production_date]) ? $snapshotData[$fields->production_date]->id : null;
        // dd($currentDateSanpshot, $desId);

        $totalManHrsFromSnapshot = null;
        $totalDaySahFromSnapshot = null;
        $totalDayManHrs = null;
        $totalDaySah = null;
        if (!is_null($desId)) {
            $totalManHrsFromSnapshot = DB::table(DB::raw('(SELECT floor_id, line_id, MAX(total_day_man_hrs) AS total_day_man_hrs
                FROM mbm_ie.day_efficiency_details
                WHERE des_id = '.$desId.' AND type = 1
                GROUP BY floor_id, line_id) AS sub'))
                ->select('floor_id', DB::raw('SUM(total_day_man_hrs) as total_man_hrs'))
                ->groupBy('floor_id')
                ->get()->keyBy('floor_id');

            $totalDaySahFromSnapshot = DB::table('mbm_ie.day_efficiency_details as d')
                ->select('d.floor_id', DB::raw('SUM(d.day_sah) as total_day_sah'))
                ->where('d.des_id', $desId)
                ->where('d.type', 1)
                ->where('d.output_qty', '>', 0)
                ->groupBy('d.floor_id')
                ->get()->keyBy('floor_id');

            $totalDayManHrs = $totalManHrsFromSnapshot->sum('total_man_hrs');
            $totalDaySah = $totalDaySahFromSnapshot->sum('total_day_sah');
        }

        // dd($totalManHrsFromSnapshot, $totalDaySahFromSnapshot, $totalDayManHrs, $totalDaySah);


        // dd($totalManHrsFromSnapshot, $totalDaySahFromSnapshot);
        // dd($currentDateSanpshot);
        // $currentDateSanpshotTotal = $currentDateSanpshot->where('type',2)->first() ?? collect([]);

        $productionData = $productionData->map(function ($item) use ($currentDateSanpshot, $productionByLine, $cpm, $lineWisePOQty, $line_loading_plan, &$lineSah, &$lineManHrs, &$costingSah, $lineNDateWiseSMVs, $fields) {
            // dd($currentDateSanpshot);

            // dd($snapshotOfSepcificLine);

            if(!is_null($currentDateSanpshot)){
                $snapshotOfSepcificLine = !is_null($currentDateSanpshot) && isset($currentDateSanpshot->groupBy('line_id')[$item->hr_line_id]) ? $currentDateSanpshot->groupBy('line_id')[$item->hr_line_id] : null;
                $snapshotOfSepcificLineFirst = !is_null($snapshotOfSepcificLine) ? $snapshotOfSepcificLine->first() : null;

                $initialProductionSMV = $item->production_smv;

                if (!is_null($lineNDateWiseSMVs)) {
                    if (isset($lineNDateWiseSMVs[$item->stl_id.'-'.$item->hr_line_id])) {
                        if (isset($lineNDateWiseSMVs[$item->stl_id.'-'.$item->hr_line_id][$fields->production_date])) {
                            $item->production_smv = $lineNDateWiseSMVs[$item->stl_id.'-'.$item->hr_line_id][$fields->production_date]->smv;
                        }

                        if (!isset($lineNDateWiseSMVs[$item->stl_id.'-'.$item->hr_line_id][$fields->production_date])) {
                            $item->production_smv = $lineNDateWiseSMVs[$item->stl_id.'-'.$item->hr_line_id]->values()->first()->smv;
                        }
                    }
                }

                if ($initialProductionSMV !== $item->production_smv) {
                    // calculate sah
                    $item->sah = ($item->total_prod_qty * $item->production_smv) / 60;
                }

                if (!isset($lineSah[$item->hr_line_id])) {
                    $lineSah[$item->hr_line_id] = 0;
                }
                $lineSah[$item->hr_line_id] += $item->sah;

                if (!isset($lineManHrs[$item->hr_floor_id])) {
                    $lineManHrs[$item->hr_floor_id] = [];
                }

                if (!isset($lineManHrs[$item->hr_floor_id][$item->hr_line_id])) { // REPLACE WITH SNAPSHOT DATA [IF ANY]
                    $lineManHrs[$item->hr_floor_id][$item->hr_line_id] = !is_null($snapshotOfSepcificLineFirst) ? $snapshotOfSepcificLineFirst->total_day_man_hrs : $item->total_man_hrs;
                }

                $item->cpm = $cpm;
                $item->single_item_man_hrs = $item->total_prod_qty > 0 ? ($item->total_man_hrs / $productionByLine[$item->hr_line_id]) * $item->total_prod_qty : 0;
                $item->line_cost_as_per_cm = round($item->single_item_man_hrs * $cpm * 60, 2);
                $item->line_earn_as_per_cm = round($item->line_earn_as_per_cm, 2);

                $item->profit_loss = round($item->line_earn_as_per_cm - $item->line_cost_as_per_cm, 2);

                $inKey = $item->hr_line_id . '-' . $item->po_id . '-In';
                $outKey = $item->hr_line_id . '-' . $item->po_id . '-Out';

                $item->sewing_start_date = isset($lineWisePOQty[$outKey]) ? $lineWisePOQty[$outKey]->sewing_start_date : '-';
                $item->running_days = isset($lineWisePOQty[$outKey]) ? $lineWisePOQty[$outKey]->running_days : '-';

                $item->input = isset($lineWisePOQty[$inKey]) ? $lineWisePOQty[$inKey]->total_qty : 0;
                $item->output = isset($lineWisePOQty[$outKey]) ? $lineWisePOQty[$outKey]->total_qty : 0;
                $item->wip = $item->input - $item->output;

                $item->out_d_p_prod_qty = $item->total_prod_qty;
                $item->efficiency_percentage = $item->achieved_efficiency;

                $item->hour = $item->plan_hour;
                $item->day_working_hour = $item->plan_hour;
                $item->day_working_hour_centicimal = $item->plan_hour;

                $item->d_prod_date = $item->production_date;

                // Plan
                $item->plan_target_efficiency = isset($line_loading_plan[$item->hr_line_id]) ? round($line_loading_plan[$item->hr_line_id]->plan_eff, 2) : 0;
                $item->plan_sah = $item->plan_target_efficiency > 0 ? round(($item->plan_target_efficiency / 100) * ($item->number_worker * $item->hour), 2) : 0;

                if (!isset($costingSah[$item->hr_line_id] )) {
                    $costingSah[$item->hr_line_id]  = 0;
                }

                $costingSah[$item->hr_line_id] += ($item->stl_smv * $item->total_prod_qty) > 0 ? ($item->stl_smv * $item->total_prod_qty) / 60 : 0;
            } else {
                $initialProductionSMV = $item->production_smv;

                if (!is_null($lineNDateWiseSMVs)) {
                    if (isset($lineNDateWiseSMVs[$item->stl_id.'-'.$item->hr_line_id])) {
                        if (isset($lineNDateWiseSMVs[$item->stl_id.'-'.$item->hr_line_id][$fields->production_date])) {
                            $item->production_smv = $lineNDateWiseSMVs[$item->stl_id.'-'.$item->hr_line_id][$fields->production_date]->smv;
                        }

                        if (!isset($lineNDateWiseSMVs[$item->stl_id.'-'.$item->hr_line_id][$fields->production_date])) {
                            $item->production_smv = $lineNDateWiseSMVs[$item->stl_id.'-'.$item->hr_line_id]->values()->first()->smv;
                        }
                    }
                }

                if ($initialProductionSMV !== $item->production_smv) {
                    // calculate sah
                    $item->sah = ($item->total_prod_qty * $item->production_smv) / 60;
                }

                if (!isset($lineSah[$item->hr_line_id])) {
                    $lineSah[$item->hr_line_id] = 0;
                }
                $lineSah[$item->hr_line_id] += $item->sah;

                if (!isset($lineManHrs[$item->hr_floor_id])) {
                    $lineManHrs[$item->hr_floor_id] = [];
                }

                if (!isset($lineManHrs[$item->hr_floor_id][$item->hr_line_id])) {
                    $lineManHrs[$item->hr_floor_id][$item->hr_line_id] = $item->total_man_hrs;
                }

                $item->cpm = $cpm;
                $item->single_item_man_hrs = $item->total_prod_qty > 0 ? ($item->total_man_hrs / $productionByLine[$item->hr_line_id]) * $item->total_prod_qty : 0;
                $item->line_cost_as_per_cm = round($item->single_item_man_hrs * $cpm * 60, 2);
                $item->line_earn_as_per_cm = round($item->line_earn_as_per_cm, 2);

                $item->profit_loss = round($item->line_earn_as_per_cm - $item->line_cost_as_per_cm, 2);

                $inKey = $item->hr_line_id . '-' . $item->po_id . '-In';
                $outKey = $item->hr_line_id . '-' . $item->po_id . '-Out';

                $item->sewing_start_date = isset($lineWisePOQty[$outKey]) ? $lineWisePOQty[$outKey]->sewing_start_date : '-';
                $item->running_days = isset($lineWisePOQty[$outKey]) ? $lineWisePOQty[$outKey]->running_days : '-';

                $item->input = isset($lineWisePOQty[$inKey]) ? $lineWisePOQty[$inKey]->total_qty : 0;
                $item->output = isset($lineWisePOQty[$outKey]) ? $lineWisePOQty[$outKey]->total_qty : 0;
                $item->wip = $item->input - $item->output;

                $item->out_d_p_prod_qty = $item->total_prod_qty;
                $item->efficiency_percentage = $item->achieved_efficiency;

                $item->hour = $item->plan_hour;
                $item->day_working_hour = $item->plan_hour;
                $item->day_working_hour_centicimal = $item->plan_hour;

                $item->d_prod_date = $item->production_date;

                // Plan
                $item->plan_target_efficiency = isset($line_loading_plan[$item->hr_line_id]) ? round($line_loading_plan[$item->hr_line_id]->plan_eff, 2) : 0;
                $item->plan_sah = $item->plan_target_efficiency > 0 ? round(($item->plan_target_efficiency / 100) * ($item->number_worker * $item->hour), 2) : 0;

                if (!isset($costingSah[$item->hr_line_id] )) {
                    $costingSah[$item->hr_line_id]  = 0;
                }

                $costingSah[$item->hr_line_id] += ($item->stl_smv * $item->total_prod_qty) > 0 ? ($item->stl_smv * $item->total_prod_qty) / 60 : 0;
            }
            return collect($item)->toArray();
        });

        $lineManHrs = collect($lineManHrs)->map(function ($item) {
            return array_sum($item);
        });
        // dd($lineManHrs);
        $productionData = $productionData->groupBy(['hr_floor_id', 'hr_line_id'])->map(function ($item) use ($planTargetByFloor, $totalManHrsFromSnapshot, $totalDaySahFromSnapshot, $currentDateSanpshot, &$floorPlanTarget, &$floorPlanSah, &$dayWorkingHour, &$floorWiseData,
        $mtdPlanTarget, $mtdOutput, $deviation, $mtdLineManHrs, $mtdTotalManPower, $mtdDayWorkingHours, $mtdPlanSah, $mtdLineSah, $mtdCost, $mtdEarn, $profit, &$lineManHrs,$floorPlanEffData,$reportDate) {

            $floor_id = $item->first()->first()['hr_floor_id'];
            $line_id = $item->first()->first()['hr_line_id'];
            $snapshotPlanTarget = null;
            $snapshotPlanSah = null;
            $snapshotDayWorkingHrs = null;
            $snapshotTotalManpower = null;
            $snapshotOutputQty = null;
            $snapshotSah = null;
            if (!is_null($currentDateSanpshot)) {
                $currentSnapshotByFloor = $currentDateSanpshot->groupBy('floor_id');

                $snapshotPlanTarget = $currentSnapshotByFloor[$floor_id]->groupBy('line_id')->map(function ($item) {
                    // line wise average
                    return $item->avg('plan_target');
                })->sum(); // sum from floor
                $snapshotPlanSah = $currentSnapshotByFloor[$floor_id]->groupBy('line_id')->map(function ($item) {
                    // line wise average
                    return $item->avg('plan_sah');
                })->sum(); // sum from floor
                $snapshotTotalManpower = $currentSnapshotByFloor[$floor_id]->groupBy('line_id')->map(function ($item) {
                    // dd($item);
                    // line wise average
                    return $item->avg('total_manpower');
                })->sum(); // sum from floor
                // dd($snapshotTotalManpower);
                $snapshotOutputQty = $currentSnapshotByFloor[$floor_id]->sum('output_qty');
                // $snapshotSah = $currentSnapshotByFloor[$floor_id]
                //     ->filter(function ($item) {
                //         return $item->output_qty > 0 && $item->type == 1;
                //     })->sum('day_sah');
                // dump($item->first()->first()['hr_floor_name'] . ' = '.$snapshotSah);

                $currentSnapshotByLine = $currentDateSanpshot->groupBy('line_id');
                $snapshotDayWorkingHrs = $currentSnapshotByLine[$line_id]->avg('day_working_hour');
            }

            // $totalManHrsFromSnapshot[$floor_id];
            // dd($totalDaySahFromSnapshot);
            $snapshotSah = !is_null($totalDaySahFromSnapshot) && !empty($totalDaySahFromSnapshot[$floor_id]) && isset($totalDaySahFromSnapshot[$floor_id]->total_day_sah) ? $totalDaySahFromSnapshot[$floor_id]->total_day_sah : null;
            // dd($item->map(function ($_item) { // REPLACE WITH SNAPSHOT [IF ANY]
            //     return $_item->avg('plan_target');
            // })->sum());

            $floorPlanTarget[$floor_id] = !is_null($snapshotPlanTarget) ? $snapshotPlanTarget : $item->map(function ($_item) { // REPLACE WITH SNAPSHOT [IF ANY]
                return $_item->avg('plan_target');
            })->sum();
            // dd($snapshotPlanSah, $item->map(function ($_item) { // REPLACE WITH SNAPSHOT [IF ANY]
            //     return $_item->avg('plan_sah');
            // })->sum());
            $floorPlanSah[$floor_id] = !is_null($snapshotPlanSah) ? $snapshotPlanSah : $item->map(function ($_item) { // REPLACE WITH SNAPSHOT [IF ANY]
                return $_item->avg('plan_sah');
            })->sum();
            $item->map(function ($_item) use (&$dayWorkingHour, $snapshotDayWorkingHrs) { // REPLACE WITH SNAPSHOT [IF ANY]
                $dayWorkingHour[$_item->first()['hr_line_id']] = !is_null($snapshotDayWorkingHrs) ? $snapshotDayWorkingHrs : $_item->avg('day_working_hour');
            });

            if (!isset($floorWiseData[$floor_id])) {
                $floorWiseData[$floor_id] = [];
            }

            $floorWiseData[$floor_id]['floor_id'] = $floor_id;
            $floorWiseData[$floor_id]['serial'] = $item->first()->first()['floor_serial'];

            $floorWiseData[$floor_id]['hr_floor_name'] = $item->first()->first()['hr_floor_name'];

            // REPLACE WITH SNAPSHOT IF ANY
            $floorWiseData[$floor_id]['present_mp'] = !is_null($snapshotTotalManpower) ? $snapshotTotalManpower : $item->map(function ($_item) {
                return $_item->avg('total_man_power');
            })->sum();


            $floorWiseData[$floor_id]['mtd_present_mp'] = $mtdTotalManPower[$floor_id];
            // dd($mtdTotalManPower);

            if (is_null($currentDateSanpshot)) { // generated
                $floorWiseData[$floor_id]['plan_target'] = $planTargetByFloor[$floor_id];// if present date data is generated
                
                // remove current date snapshot data from it and add current date generated data;
                $mtdPlanTarget[$floor_id] = $mtdPlanTarget[$floor_id] - $floorPlanTarget[$floor_id] + $planTargetByFloor[$floor_id];
            } else { // snapshot
                $floorWiseData[$floor_id]['plan_target'] = $floorPlanTarget[$floor_id]; // if present date data is snapshot
            }

            // REPLACE WITH SNAPSHOT IF ANY
            $floorWiseData[$floor_id]['output_qty'] = !is_null($snapshotOutputQty) ? $snapshotOutputQty : $item->map(function ($_item) {
                return $_item->sum('total_prod_qty');
            })->sum();
            $floorWiseData[$floor_id]['day_dev'] = $floorWiseData[$floor_id]['output_qty'] - $floorWiseData[$floor_id]['plan_target'];
            $floorWiseData[$floor_id]['plan_day_sah'] = $floorPlanSah[$floor_id]; // ALREADY REPLACED EARLIER BY SNAPSHOT [IF ANY]

            // REPLACE WITH SNAPSHOT IF ANY
            $floorWiseData[$floor_id]['day_achieve_sah'] = !is_null($snapshotSah) ? $snapshotSah : $item->map(function ($_item) {
                return $_item->sum('sah');
            })->sum();

            // dd($totalManHrsFromSnapshot);
            $floorWiseData[$floor_id]['total_man_hrs'] = $lineManHrs[$item->first()->first()['hr_floor_id']];
            // dd($floorWiseData[$item->first()->first()['hr_floor_id']]);
            $floorWiseData[$floor_id]['total_man_hrs'] = (!is_null($totalManHrsFromSnapshot) && !empty($totalManHrsFromSnapshot[$floor_id]) && isset($totalManHrsFromSnapshot[$floor_id]->total_man_hrs))
                ? $totalManHrsFromSnapshot[$floor_id]->total_man_hrs
                : $floorWiseData[$floor_id]['total_man_hrs'];//$lineManHrs[$floor_id]; // ALREADY REPLACED EARLIER ON PREVIOUS LOOP BY SNAPSHOT [IF ANY]

            $floorWiseData[$floor_id]['day_man_hrs_in_floor'] = $floorWiseData[$floor_id]['present_mp'] > 0 ? round($floorWiseData[$floor_id]['total_man_hrs'] / $floorWiseData[$floor_id]['present_mp'], 2) : 0;

            $floorWiseData[$floor_id]['eff_day'] = $floorWiseData[$floor_id]['total_man_hrs'] > 0 ? round(($floorWiseData[$floor_id]['day_achieve_sah'] / $floorWiseData[$floor_id]['total_man_hrs']) * 100, 2) : 0;

            // $floorWiseData[$floor_id]['monthly_day_working_hour'] = !empty($mtdDayWorkingHours[$floor_id]) ? round($mtdDayWorkingHours[$floor_id], 2) : 0;

            // dd($floorWiseData[$floor_id]['day_man_hrs_in_floor'].'='.$floorWiseData[$floor_id]['monthly_day_working_hour']);

            $floorWiseData[$floor_id]['monthly_plan_target'] = !empty($mtdPlanTarget[$floor_id]) ? round($mtdPlanTarget[$floor_id], 2) : 0;

            $floorWiseData[$floor_id]['monthly_output_qty'] = !empty($mtdOutput[$floor_id]) ? round($mtdOutput[$floor_id], 2) : 0;

            $floorWiseData[$floor_id]['monthly_plan_day_sah'] = !empty($mtdPlanSah[$floor_id]) ? round($mtdPlanSah[$floor_id], 2) : 0;

            $floorWiseData[$floor_id]['monthly_day_achieve_sah'] = !empty($mtdLineSah[$floor_id]) ? round($mtdLineSah[$floor_id], 2) : 0;

            $floorWiseData[$floor_id]['monthly_day_man_hrs'] = !empty($mtdLineManHrs[$floor_id]) ? round($mtdLineManHrs[$floor_id], 2) : 0;



            $floorWiseData[$floor_id]['monthly_day_working_hour'] = $floorWiseData[$floor_id]['mtd_present_mp'] > 0 ? round($floorWiseData[$floor_id]['monthly_day_man_hrs'] / $floorWiseData[$floor_id]['mtd_present_mp'], 2) : 0;

            // dd($mtdEarn[$floor_id]);

            $floorWiseData[$floor_id]['earn_mtd'] = !empty($mtdEarn[$floor_id]) ? round($mtdEarn[$floor_id], 2) : 0;

            $floorWiseData[$floor_id]['cost_mtd'] = !empty($mtdCost[$floor_id]) ? round($mtdCost[$floor_id], 2) : 0;

            $floorWiseData[$floor_id]['pl_mtd'] = $floorWiseData[$floor_id]['earn_mtd'] - $floorWiseData[$floor_id]['cost_mtd'];

            $floorWiseData[$floor_id]['eff_mtd'] = $floorWiseData[$floor_id]['monthly_day_man_hrs'] > 0 ? round($floorWiseData[$floor_id]['monthly_day_achieve_sah'] / $floorWiseData[$floor_id]['monthly_day_man_hrs'] * 100, 2) : 0;


            $floorWiseData[$floor_id]['plan_eff_mtd'] = $floorPlanEffData[$floor_id]['month_eff'] ?? 0;
            $floorWiseData[$floor_id]['plan_eff_day'] = $floorPlanEffData[$floor_id]['day_wise_eff'][$reportDate->toDateString()] ?? 0;
            // dump('day-sah: '.$floorWiseData[$floor_id]['day_achieve_sah'] .'/ total-man-hrs'. $floorWiseData[$floor_id]['total_man_hrs']);
            // dump("mtd-sah: " . $floorWiseData[$floor_id]['monthly_day_achieve_sah'] . '/ mtd-day-man-hrs: ' . $floorWiseData[$floor_id]['monthly_day_man_hrs']);

            // dd('day-eff', $floorWiseData[$floor_id]['eff_day'], 'mtd-eff', $floorWiseData[$floor_id]['eff_mtd']);

            return $item;
        });

        // dd(collect($floorWiseData)->sortBy('serial')->values());
// dd($mtdLineManHrs);
        $data = [];
        $data['summary'] = [
            'floor_plan_target' => $floorPlanTarget,
            'total_plan_target' => is_null($currentDateSanpshot) ? array_sum($planTargetByFloor->toArray()) : array_sum($floorPlanTarget),
            'floor_plan_sah' => $floorPlanSah,
            'total_plan_sah' => round(array_sum($floorPlanSah), 2),
            // 'line_man_hrs' => collect($lineManHrs)->values()->toArray(),
            'total_day_man_hrs' => collect($lineManHrs)->values()->sum(),
            'mtd_total_day_man_hrs' => collect($mtdLineManHrs)->values()->sum(),

            'plan_target_by_floor' => $planTargetByFloor,
            'plan_target_total' => $planTargetsTotal,
            'current_date_data_mode' => $currentDateSanpshot == null ? 'generated' : 'snapshot',
        ];
        $data['unit_day_man_hrs'] = round(count($dayWorkingHour) > 0 ? array_sum($dayWorkingHour) / count($dayWorkingHour) : 0, 2);
        $data['total_sah_for_efficiency'] = array_sum($lineSah);
        $data['value'] = collect($floorWiseData)->sortBy('serial')->values()->toArray();

        $unitName = '-';
        switch ($fields->unit_id) {
            case '1':
                $unitName = 'MBM';
                break;
            case '2':
                $unitName = 'CEIL';
                break;
            case '3':
                $unitName = 'AQL';
                break;
        }
        // dd($currentDateSanpshotTotal);
        // $data['snapshot_total'] = $currentDateSanpshotTotal;
        $data['snapshot_total'] = ['total_day_man_hrs' => $totalDayManHrs, 'day_sah' => round($totalDaySah, 2), 'line_efficiency' => $totalDayManHrs > 0 ? round(($totalDaySah / $totalDayManHrs) * 100, 2) : 0];
        $data['unit_name'] = $unitName;
        $data['unit_id'] = $fields->unit_id;
        $data['production_date'] = $fields->production_date;
        $data['total_day_plan_target'] = collect($floorWiseData)->sum('plan_target');
        $data['total_day_output'] = collect($floorWiseData)->sum('output_qty');
        $data['total_earn_mtd'] = round(collect($floorWiseData)->sum('earn_mtd'), 2);
        $data['total_cost_mtd'] = round(collect($floorWiseData)->sum('cost_mtd'), 2);
        $data['total_plan_day_eff'] = $lineEffData[$fields->production_date]??0;
        $data['total_plan_month_eff'] = round(collect($lineEffData)->values()->avg(),2);
        $data['total_day_avg_eff'] = collect($floorWiseData)->sum('total_man_hrs') > 0 ? round(collect($floorWiseData)->sum('day_achieve_sah') / collect($floorWiseData)->sum('total_man_hrs') * 100, 2) : 0;
        $data['bar_chart'] = collect($floorWiseData)->map(function ($item) {
            return [
                'floor' => $item['hr_floor_name'],
                'target' => $item['plan_target'],
                'achieved' => $item['output_qty'],
            ];
        })->values()->toArray();

        return $data;
    }

    private function _line_target_data_new($fields)
    {
        if (empty($fields->shift_id)) {
            $fields->shift_id = NULL;
        }
        $reportDate = Carbon::parse($fields->production_date);
        $startDate = $reportDate->copy()->startOfMonth()->toDateString();
        $endDate = $reportDate->toDateString();
        
        if (is_null($fields->shift_id)) {
            $returningData = [
                'day' => $this->_dayTopSheet($fields, $startDate, $endDate, $reportDate),
            ];
            
            $nightExists = DB::table("pt_sewing_daily_line_targets as pt")
                ->join("daily_productions as dp", "dp.pt_daily_line_target_id", "pt.id")
                ->where("pt.production_date", $fields->production_date)
                ->where("dp.prod_date", $fields->production_date)
                ->where("pt.hr_unit_id", $fields->unit_id)
                ->where("dp.prod_unit_id", $fields->unit_id)
                ->where("pt.shift", DailyLineTarget::SHIFT_NIGHT)
                ->exists();

            if ($nightExists) {
                $returningData['night'] = $this->_nightTopSheet($fields, $startDate, $endDate, $reportDate);
            }

            return $returningData;
            // dd($fields);
            // return [
            //     'day' => $this->_dayTopSheet($fields, $startDate, $endDate, $reportDate),
            //     'night' => $this->_nightTopSheet($fields, $startDate, $endDate, $reportDate)
            // ];
        } else {
            $snapshotData = DayEfficiencySnap::getSnapShotWithDetailsByDateRange((int) $fields->unit_id, [$startDate, $endDate], $fields->shift_id)->keyBy('report_date');
        }

        $costingEfficiencyDisplayable = isset($snapshotData[$fields->production_date]) ? true : false;

        $smvJsonKeys = [1 => '$.mbm', 2 => '$.ceil', 3 => '$.aql'];
        $smvProdCase = collect($smvJsonKeys)->map(function ($key, $unit) {
            return "WHEN $unit THEN COALESCE(CAST(JSON_UNQUOTE(JSON_EXTRACT(s.unit_wise_production_smv, '$key')) AS DECIMAL(10,2)), 0)";
        })->implode(' ') . ' ELSE 0 END';
        $smvProdCaseSql = "CASE d.prod_unit_id $smvProdCase";
        $smvStlCase = collect($smvJsonKeys)->map(function ($key, $unit) {
            return "WHEN $unit THEN COALESCE(CAST(JSON_UNQUOTE(JSON_EXTRACT(s.unit_wise_stl_smv, '$key')) AS DECIMAL(10,2)), 0)";
        })->implode(' ') . ' ELSE 0 END';
        $smvStlCaseSql = "CASE d.prod_unit_id $smvStlCase";

        $latestIEsmvSubquery = "
            SELECT stl_id, line_id, smv
            FROM (
                SELECT s.stl_id, o.line_id, o.date, s.smv,
                    ROW_NUMBER() OVER (PARTITION BY s.stl_id, o.line_id ORDER BY o.date DESC) as rn
                FROM mbm_ie.ie_style_smv s
                JOIN mbm_ie.ie_style_operations o ON o.ie_style_smv_id = s.id
                WHERE s.unit_id = {$fields->unit_id}
                AND o.date <= '{$fields->production_date}'
            ) as latest_ie
            WHERE latest_ie.rn = 1
        ";

        // $params['date'] = $reportDate;
        // $params['startDate'] = $startDate;
        // $params['endDate'] = $endDate;
        $lineIds = [];
        if ($fields->shift_id == DailyLineTarget::SHIFT_NIGHT) {
            $onlyProductionLines = DB::table("pt_sewing_daily_line_targets as t")
                    ->select("t.id as pt_id", "t.hr_line_id", "t.shift", "l.hr_line_name")
                    ->leftJoin("daily_productions as d", "t.id", "d.pt_daily_line_target_id")
                    ->leftJoin("hr_line as l", "l.hr_line_id", "t.hr_line_id")
                    ->where("t.production_date", $fields->production_date)
                    ->where("t.hr_unit_id", $fields->unit_id)
                    ->where("t.shift", $fields->shift_id)
                    ->where("d.status", "Out")
                    ->whereNotNull("d.id")
                    ->get();

            $lineIds = $onlyProductionLines->pluck("hr_line_id")->unique()->toArray();
        }

        $params['unit'] = [$fields->unit_id];
        $planDateUnit = [];

        // $getFloorPlanEff = DB::table('line_loading_plan_edge as llpe')
        //     ->select(
        //         'llpe.line',
        //         'llpe.unit_id',
        //         'llte.plan_date','l.hr_line_floor_id as floor_id',DB::raw("CONCAT_WS('_',llte.plan_date,l.hr_line_floor_id) as date_floor"),
        //         DB::raw('SUM(plan_target) as plan_target'),
        //         DB::raw('AVG(plan_eff) as plan_eff'),
        //         DB::raw('CONCAT_WS("_", llpe.unit_id, llte.plan_date) as unit_date')
        //     )
        //     ->leftJoin('line_loading_target_edge as llte', 'llpe.id', '=', 'llte.line_loading_id')
        //     ->leftJoin('hr_line as l', 'llpe.line_id', '=', 'l.hr_line_id')
        //     ->where('llpe.unit_id', $fields->unit_id)
        //     ->whereBetween('llte.plan_date', [$startDate, $fields->production_date])
        //     ->whereNotIn('llpe.line_id', [406, 644, 645, 646])
        //     ->when((!empty($fields->shift_id) && count($lineIds) > 0), function ($q) use ($lineIds) {
        //         $q->whereIn('llpe.line_id', $lineIds);
        //     })
        //     ->groupBy('llpe.unit_id', 'llte.plan_date', 'llpe.line_id','l.hr_line_floor_id')
        //     ->get();

        // plan manpower, plan hour, plan man hours and plan efficiencies are used from the folowing query
        $monthlyPlanEfficiencyWithManPower = DB::table("line_loading_hour_plan_edge AS p")
            ->select(
                "l.hr_line_name as line",
                "p.line_id",
                "l.hr_line_floor_id as floor_id",
                "t.plan_date",
                DB::raw("CONCAT_WS('_',t.plan_date,l.hr_line_floor_id) as date_floor"),
                DB::raw('CONCAT_WS("_", p.unit_id, t.plan_date) as unit_date'),
                DB::raw("
                    CASE 
                        WHEN {$fields->shift_id} = 1 THEN t.plan_efficiency
                        ELSE t.night_plan_efficiency
                    END as plan_eff
                "),
                DB::raw("
                    CASE 
                        WHEN {$fields->shift_id} = 1 THEN 'day'
                        WHEN {$fields->shift_id} = 2 THEN 'night'
                        ELSE 'day'
                    END as shift_type
                "),
                DB::raw("
                    CASE 
                        WHEN {$fields->shift_id} = 1 THEN t.target_hour
                        ELSE t.night_target_hour
                    END as target_hour
                "),
                DB::raw("
                    CASE 
                        WHEN {$fields->shift_id} = 1 THEN p.man_power
                        ELSE p.night_man_power
                    END as man_power
                "),
                DB::raw("
                    CASE 
                        WHEN {$fields->shift_id} = 1 THEN t.working_hour
                        ELSE t.night_working_hour
                    END as working_hour
                ")
            )
            ->leftJoin("line_loading_hour_target_edge AS t", "t.line_loading_hour_plan_id", "p.id")
            ->leftJoin('hr_line as l', 'p.line_id', '=', 'l.hr_line_id')
            ->where("p.unit_id", $fields->unit_id)
            ->where("p.plan_month_year", Carbon::parse($fields->production_date)->format('Y-m'))
            ->where("p.opr_id", Line::OPR_SEWING)
            ->whereBetween("t.plan_date", [$startDate, $fields->production_date])
            ->whereNotIn("p.line_id", [406, 644, 645, 646])
            ->when($fields->shift_id == 1, function ($q) {
                $q->where('t.plan_efficiency', '!=', 0);
            })
            ->when($fields->shift_id == 2, function ($q) {
                $q->where('t.night_plan_efficiency', '!=', 0);
            })
            ->groupBy("p.line_id", "t.plan_date")
            ->get();

        $floorPlanEffData = collect($monthlyPlanEfficiencyWithManPower)
            ->groupBy('floor_id', true)
            ->map(function ($group) {
                $floor = [];
                $floor['day_wise_eff'] =  $group->groupBy('plan_date')->map(function($p){
                    return round($p->avg('plan_eff'),2);
                });
                $floor['month_eff'] = round(collect($floor['day_wise_eff'])->avg(),2);
                return $floor;
            });

        $lineEffData = collect($monthlyPlanEfficiencyWithManPower)
            ->groupBy('plan_date', true)
            ->map(function ($group) {
                return round($group->avg('plan_eff'),2);
            });

        // dd($lineEffData);

        $cpm = DB::table("mbm_ie.ie_unit_cpm")
            ->select("cpm")
            ->where('year_month', Carbon::parse($fields->production_date)->format('Y-m'))
            ->where("unit_id", $fields->unit_id)->first();

        $cpm = !is_null($cpm) ? (float) $cpm->cpm : 0;

        $monthlyProductionData = DB::table('pt_sewing_daily_line_targets as a')
            ->leftJoin('daily_productions as d', 'd.pt_daily_line_target_id', '=', 'a.id')
            ->leftJoin('mr_style as s', 's.stl_id', '=', 'd.stl_id')
            ->leftJoin('mr_buyer as b', 'b.b_id', 's.mr_buyer_b_id')
            ->leftJoin('hr_line as l', 'a.hr_line_id', 'l.hr_line_id')
            ->leftJoin('hr_floor as f', 'a.hr_floor_id', 'f.hr_floor_id')
            // ->leftJoin('mr_stl_bom_other_costing as boc', 'boc.mr_style_stl_id', 's.stl_id')
            ->leftJoin('mr_order_bom_other_costing as bc', 'bc.mr_order_entry_order_id', 'd.order_id')
            ->leftJoin('mr_product_type as t', 's.prd_type_id', 't.prd_type_id')
            ->select(
                'a.id',
                'd.prod_unit_id as hr_unit_id',
                'f.serial as floor_serial',
                'f.hr_floor_id',
                'f.hr_floor_name',
                'a.hr_line_id',
                'l.serial as line_serial',
                'l.hr_line_name',
                'b.b_id as mr_buyer_b_id',
                'b.b_shortname as buyer',
                'bc.agent_fob',
                't.prd_type_name',
                'a.hr_unit_id as prod_unit_id',
                'a.production_date',
                'd.stl_id',
                'd.e_stl_no as stl_no',
                'd.order_id',
                'd.e_order_code as order_code',
                'd.e_po_no as po_no',
                'd.clr_id',
                'd.e_clr_name as color_name',
                'd.po_id',
                'd.mr_operation_type_id',
                'bc.cm',
                'd.status',
                'd.id as dp_id',
                'a.total_man_hrs', 'a.number_worker', 'a.hour as plan_hour',
                DB::raw("SUM(CASE WHEN d.status = 'In' THEN d.prod_qty ELSE 0 END) as in_d_p_prod_qty"),
                DB::raw("SUM(CASE WHEN a.shift = $fields->shift_id AND d.status = 'Out' THEN d.prod_qty ELSE 0 END) as total_prod_qty"),
                DB::raw("ROUND(AVG($smvProdCaseSql), 2) as production_smv"),
                DB::raw("ROUND(AVG($smvStlCaseSql), 2) as stl_smv"),
                // DB::raw("CASE WHEN d.prod_qty > 0 THEN (SUM(d.prod_qty) * AVG($smvProdCaseSql)) / 60 ELSE 0 END as sah"),
                DB::raw("ROUND(CASE
                        WHEN SUM(CASE WHEN d.status = 'Out' THEN d.prod_qty ELSE 0 END) > 0
                        THEN
                            SUM(CASE WHEN d.status = 'Out' THEN d.prod_qty * ($smvProdCaseSql) ELSE 0 END)
                            / 60
                        ELSE 0
                    END, 2) as sah"),
                    DB::raw("ROUND(CASE
                        WHEN SUM(CASE WHEN d.status = 'Out' THEN d.prod_qty ELSE 0 END) > 0
                        THEN
                            SUM(CASE WHEN d.status = 'Out' THEN d.prod_qty * ($smvStlCaseSql) ELSE 0 END)
                            / 60
                        ELSE 0
                    END, 2) as costing_sah"),
                "a.mo",
                "a.helper",
                "a.iron_man",
                DB::raw('(a.number_worker - (a.mo+a.helper+a.iron_man)) as plan_vs_present_manpower'),
                DB::raw('(a.mo+a.helper+a.iron_man) as total_man_power'),
                DB::raw("ROUND(a.total_man_hrs / NULLIF(a.mo+a.helper+a.iron_man, 0), 2) as avg_w_h"),
                // DB::raw("((SUM(d.prod_qty) * ($smvProdCaseSql)) / 60) / NULLIF(a.total_man_hrs, 0) * 100 as efficiency")
                DB::raw('(plan_target) as plan_target'),
                DB::raw("ROUND(a.number_worker * COALESCE(a.hour, 0), 2) as plan_man_w_h"),
                // DB::raw("((plan_target*($smvProdCaseSql))/60) as plan_sah"),
                DB::raw("ROUND(AVG($smvProdCaseSql), 2) as plan_smv"),
                // DB::raw("((plan_target*AVG($smvProdCaseSql))/60) as plan_sah"),
                // DB::raw("AVG((plan_target*($smvProdCaseSql))/60) as plan_sah"),
                DB::raw("ROUND(AVG(CASE WHEN $smvProdCaseSql > 0 THEN (plan_target * ($smvProdCaseSql)) / 60 ELSE NULL END), 2) as plan_sah"),
                DB::raw("ROUND((AVG(CASE
                        WHEN $smvProdCaseSql > 0
                        THEN (plan_target * ($smvProdCaseSql)) / 60
                        ELSE NULL
                    END) / NULLIF(a.number_worker * COALESCE(a.hour, 0), 0)
                ) * 100, 2) as plan_efficiency"),

                DB::raw("ROUND((CASE
                        WHEN SUM(CASE WHEN d.status = 'Out' THEN d.prod_qty ELSE 0 END) > 0
                        THEN SUM(CASE
                            WHEN d.status = 'Out'
                            THEN d.prod_qty * ($smvProdCaseSql)
                            ELSE 0
                        END) / 60
                        ELSE 0
                    END / NULLIF(a.total_man_hrs, 0)
                ) * 100, 2) as achieved_efficiency"),
                DB::raw("ROUND(SUM(CASE WHEN d.status = 'Out' THEN d.prod_qty ELSE 0 END) * bc.cm, 2) as line_earn_as_per_cm"),
                DB::raw("CONCAT_WS('-', l.hr_line_id, d.po_id) as grp_key")
            )
            ->where('a.shift', $fields->shift_id)
            ->where('a.opr_id', Line::OPR_SEWING)
            // ->where('d.status', 'Out')
            ->whereBetween('a.production_date', [$startDate, $fields->production_date])
            ->where('a.hr_unit_id', $fields->unit_id)
            // ->where('a.production_date', $endDate)
            // ->where('a.hr_line_id', 359) // 359
            // ->where('l.hr_line_name', '1')
            // ->whereIn('a.hr_unit_id', [2])
            ->where('a.hour', '>', 0)
            ->whereNotIn('a.hr_line_id', [406, 644, 645, 646])
            ->groupBy('a.id', 'a.hr_unit_id', 'a.production_date', 'a.total_man_hrs', 'a.number_worker', 'd.id')
            ->orderBy("f.serial", "ASC")
            ->orderBy("l.serial", "ASC")
            ->get();

        // introducing plan
        // $monthlyLineLoadingPlan = DB::table("line_loading_plan_edge as p")
        //                         ->select("p.line_id",
        //                                         "p.line",
        //                                         // "p.order_no",
        //                                         DB::raw("GROUP_CONCAT(DISTINCT p.order_no SEPARATOR ', ') as orders"),
        //                                         // "p.style_no",
        //                                         DB::raw("GROUP_CONCAT(DISTINCT p.style_no SEPARATOR ', ') as styles"),
        //                                         // "p.po_no",
        //                                         DB::raw("GROUP_CONCAT(DISTINCT p.po_no SEPARATOR ', ') as pos"),
        //                                         // "p.color_name",
        //                                         DB::raw("GROUP_CONCAT(DISTINCT p.color_name SEPARATOR ', ') as colors"),
        //                                         // DB::raw("AVG(p.manpower) as manpower"),
        //                                         DB::raw("AVG(p.plan_eff) as plan_eff"),
        //                                         // DB::raw("AVG(p.cm) as cm"),
        //                                         "t.plan_date",
        //                                         // DB::raw("SUM(t.plan_target) as plan_target")
        //                                         )
        //                         ->leftJoin("line_loading_target_edge as t", "t.line_loading_id", "p.id")
        //                         ->where("p.unit_id", $fields->unit_id)
        //                         ->where("p.plan_month_year", Carbon::parse($fields->production_date)->format('Y-m'))
        //                         ->whereBetween('t.plan_date', [$startDate, $fields->production_date])
        //                         ->whereIn("p.line_id", $monthlyProductionData->pluck('hr_line_id')->unique()->toArray())
        //                         ->groupBy('plan_date', 'line_id')
        //                         ->get();

        // dd($monthlyLineLoadingPlan->first(), $monthlyPlanEfficiencyWithManPower->first());

        // introduce smv check from ie smv database
        $styleIds = null_clean_array($monthlyProductionData->pluck('stl_id')->unique()->toArray());
        // dd($styleIds);

        $lineNDateWiseSMVs = null;
        // Finding line wise style production smv
        $lineNDateWiseSMVs = DB::table("mbm_ie.ie_style_smv as s")
            ->select("s.stl_id", "s.category", "s.smv", "o.date", "o.line_id", DB::raw("CONCAT_WS('-', s.stl_id, o.line_id) as grp_key"))
            ->leftJoin("mbm_ie.ie_style_operations as o", "o.ie_style_smv_id", "s.id")
            ->whereIn("s.stl_id", $styleIds)
            ->where("o.date", "<=", $fields->production_date)
            ->where("s.unit_id", $fields->unit_id)->orderBy('o.date', 'desc')
            ->get()->groupBy("grp_key")->map(function ($item) {
                return $item->keyBy('date');
            });
        // dd($lineNDateWiseSMVs);


        $monthlyProductionData = $monthlyProductionData->groupBy('production_date');
        $monthlyLineLoadingPlan = $monthlyPlanEfficiencyWithManPower->groupBy('plan_date')->map(function ($item) {
            return $item->groupBy('line_id')->map(function ($_item) {
                return $_item->first()->plan_eff;
            });
        });

        $monthlyPlanEfficiencyWithManPower = $monthlyPlanEfficiencyWithManPower->groupBy(['plan_date', 'line_id']);
        // dd($monthlyPlanEfficiencyWithManPower);

        $mtdDataSets = [];
        $mtdPlanSah = [];
        $mtdPlanTarget = [];
        $mtdOutput = [];
        $mtdTotalManPower = [];
        $mtdLineSah = [];
        $mtdLineManHrs = [];
        $mtdFloorPlanTarget = [];
        $mtdFloorPlanSah = [];
        $mtdDayWorkingHour = [];
        $mtdFloorWiseData = [];
        $mtdCost = [];
        $mtdEarn = [];
        $mtdProfitLoss = [];

        $snapshotOutput = [];
        $snapshotEarn = [];
        $snapshotSah = [];

        $mtdCostingSah = [];

        $monthlyProductionData->map(function ($dateItem, $dKey) use ($snapshotData, $monthlyLineLoadingPlan, $cpm, &$mtdPlanTarget, &$mtdOutput, &$mtdTotalManPower, &$mtdDataSets, &$mtdPlanSah, &$mtdLineSah, &$mtdLineManHrs, &$mtdFloorPlanTarget, &$mtdFloorPlanSah, &$mtdDayWorkingHour, &$mtdFloorWiseData, &$mtdCost, &$mtdEarn, &$mtdProfitLoss, $lineNDateWiseSMVs, $fields, &$snapshotOutput, &$snapshotEarn, &$snapshotSah, &$mtdCostingSah, $monthlyPlanEfficiencyWithManPower) { // EACH DATE SCOPE
            $dateSpecificMonthlyPlanEfficiencyWithManPower = !empty($monthlyPlanEfficiencyWithManPower[$dKey]) ?$monthlyPlanEfficiencyWithManPower[$dKey] : null;
            // dd($dKey, $snapshotData[$dKey]);
            // The following variable holds only specific dates data
            // dd($snapshotData[$dKey]->details);
            if ($snapshotData->count() > 0) {
                $snapshotDataOnSpecificDate = !empty($snapshotData[$dKey]) && isset($snapshotData[$dKey]->details) ? $snapshotData[$dKey]->details->where('type', 1) : null;
                $snapshotDataOnSpecificDataByFloor = !is_null($snapshotDataOnSpecificDate) ? $snapshotDataOnSpecificDate->where('type', 1)->groupBy('floor_id') : null;

                $snapshotOutput[$dKey] = !is_null($snapshotDataOnSpecificDataByFloor) ? $snapshotDataOnSpecificDataByFloor->map(function ($item) {
                    return $item->sum('output_qty');
                })->toArray() : null;

                $snapshotEarn[$dKey] = !is_null($snapshotDataOnSpecificDataByFloor) ? $snapshotDataOnSpecificDataByFloor->map(function ($item) {
                    return $item->sum('line_earn_as_per_cm');
                })->toArray() : null;

                // $snapshotSah[$dKey] = $snapshotDataOnSpecificDataByFloor->map(function ($item) {
                //     return $item->sum('day_sah'); // ADD CONDITION IF output_qty > 0
                // })->toArray();
                $snapshotSah[$dKey] = !is_null($snapshotDataOnSpecificDataByFloor) ? $snapshotDataOnSpecificDataByFloor->map(function ($items) {
                    return $items->filter(function ($item) {
                        return $item->output_qty > 0;
                    })->sum('day_sah');
                })->toArray() : null;
                // dump($snapshotOutput);

                $planData = $monthlyLineLoadingPlan[$dKey] ?? null;
                $mtdDataSets[$dKey] = [];
                $mtdPlanTarget[$dKey] = [];
                $mtdOutput[$dKey] = [];
                $mtdTotalManPower[$dKey] = [];
                $mtdPlanSah[$dKey] = [];
                $mtdLineSah[$dKey] = [];
                $mtdLineManHrs[$dKey] = [];
                $mtdFloorPlanTarget[$dKey] = [];
                $mtdFloorPlanSah[$dKey] = [];
                $mtdDayWorkingHour[$dKey] = [];
                $mtdFloorWiseData[$dKey] = [];
                $mtdCost[$dKey] = [];
                $mtdEarn[$dKey] = [];
                $mtdProfitLoss[$dKey] = [];

                $mtdCostingSah[$dKey] = [];

                $dateItem->map(function ($item) use ($snapshotDataOnSpecificDate, $cpm, $planData, $dKey, &$mtdPlanTarget, &$mtdOutput, &$mtdTotalManPower, &$mtdPlanSah, &$mtdLineSah, &$mtdLineManHrs, &$mtdCost, &$mtdEarn, $lineNDateWiseSMVs, $fields, &$mtdCostingSah, $dateSpecificMonthlyPlanEfficiencyWithManPower) {
                    // if (!is_null($snapshotDataOnSpecificDate)) {
                    //     // $dayEfficiencyData = $snapshotDataOnSpecificDate->details;
                    // }

                        // dd($snapshotDataOnSpecificDate->groupBy('line_id'));
                        // dd($item);
                    $lineSpecificSnapshotData = null;
                    $lineSpecificSnapshotDataAll = null;
                    $lineNPoSpecificSnapshotData = null;
                    $lineSpecificSnapshotDataFirst = null;
                    if (!is_null($snapshotDataOnSpecificDate)
                        && $snapshotDataOnSpecificDate->groupBy('line_id')
                        && isset($snapshotDataOnSpecificDate->groupBy('line_id')[$item->hr_line_id])) {
                        $lineSpecificSnapshotDataAll = $snapshotDataOnSpecificDate->groupBy('line_id')[$item->hr_line_id];
                        $lineSpecificSnapshotDataFirst = $snapshotDataOnSpecificDate->groupBy('line_id')[$item->hr_line_id]->first();
                        $lineNPoSpecificSnapshotData = isset($lineSpecificSnapshotDataAll->keyBy('po_id')[$item->po_id]) ? $lineSpecificSnapshotDataAll->keyBy('po_id')[$item->po_id] : null;
                    }
                    // dd($lineSpecificSnapshotDataFirst);
                    // dd($item->hr_line_id, $item->po_id, $lineNPoSpecificSnapshotData);
                    $snapshotPlanTarget = !is_null($lineSpecificSnapshotDataFirst) ? $lineSpecificSnapshotDataFirst->plan_target : null;
                    $snapshotPlanManpower = !is_null($lineSpecificSnapshotDataFirst) ? $lineSpecificSnapshotDataFirst->plan_manpower : null;
                    $snapshotPlanWorkingHour = !is_null($lineSpecificSnapshotDataFirst) ? $lineSpecificSnapshotDataFirst->plan_working_hour : null;
                    $snapshotPlanManHour = !is_null($lineSpecificSnapshotDataFirst) ? $lineSpecificSnapshotDataFirst->plan_man_hour : null;
                    $snapshotPlanSah = !is_null($lineSpecificSnapshotDataFirst) ? $lineSpecificSnapshotDataFirst->plan_sah : null;

                    $snapshotManpower = !is_null($lineSpecificSnapshotDataFirst) ? $lineSpecificSnapshotDataFirst->manpower : null;
                    $snapshotHelper = !is_null($lineSpecificSnapshotDataFirst) ? $lineSpecificSnapshotDataFirst->helper : null;
                    $snapshotIronMan = !is_null($lineSpecificSnapshotDataFirst) ? $lineSpecificSnapshotDataFirst->iron_man : null;
                    $snapshotTotalManpower = !is_null($lineSpecificSnapshotDataFirst) ? $lineSpecificSnapshotDataFirst->total_manpower : null;
                    $snapshotDayWorkingHour = !is_null($lineSpecificSnapshotDataFirst) ? $lineSpecificSnapshotDataFirst->day_working_hour : null;
                    $snapshotTotalDayManHrs = !is_null($lineSpecificSnapshotDataFirst) ? $lineSpecificSnapshotDataFirst->total_day_man_hrs : null;
                    $snapshotLineEfficiency = !is_null($lineSpecificSnapshotDataFirst) ? $lineSpecificSnapshotDataFirst->line_efficiency : null;

                    $snapshotOutput = !is_null($lineSpecificSnapshotDataAll) ? $lineSpecificSnapshotDataAll->sum('output_qty') : null;
                    $snapshotDaySah = !is_null($lineSpecificSnapshotDataAll) ? $lineSpecificSnapshotDataAll->where('output_qty', '>', 0)->sum('day_sah') : null;
                    $snapshotLineCostAsPerCm = !is_null($lineSpecificSnapshotDataAll) ? $lineSpecificSnapshotDataAll->sum('line_cost_as_per_cm') : null;
                    $snapshotLineEarnAsPerCm = !is_null($lineSpecificSnapshotDataAll) ? $lineSpecificSnapshotDataAll->sum('line_earn_as_per_cm') : null;

                    $snapshotLineCostingSah = !is_null($lineSpecificSnapshotDataAll) ? $lineSpecificSnapshotDataAll->first()->costing_sah : null;

                        // $snapshotDataOnSpecificDate->groupBy('line_id')[$item->line_id];
                    $initialProductionSMV = $item->production_smv;

                    if (!is_null($lineNDateWiseSMVs)) {
                        if (isset($lineNDateWiseSMVs[$item->stl_id.'-'.$item->hr_line_id])) {
                            if (isset($lineNDateWiseSMVs[$item->stl_id.'-'.$item->hr_line_id][$fields->production_date])) {
                                $item->production_smv = $lineNDateWiseSMVs[$item->stl_id.'-'.$item->hr_line_id][$fields->production_date]->smv;
                            }

                            if (!isset($lineNDateWiseSMVs[$item->stl_id.'-'.$item->hr_line_id][$fields->production_date])) {
                                $item->production_smv = $lineNDateWiseSMVs[$item->stl_id.'-'.$item->hr_line_id]->values()->first()->smv;
                            }
                        }
                    }

                    if ($initialProductionSMV !== $item->production_smv) {
                        // calculate sah
                        $item->sah = ($item->total_prod_qty * $item->production_smv) / 60;
                    }

                    if (!isset($mtdPlanTarget[$dKey][$item->hr_floor_id])) {
                        $mtdPlanTarget[$dKey][$item->hr_floor_id] = [];
                    }

                    if (!isset($mtdPlanTarget[$dKey][$item->hr_floor_id][$item->hr_line_id])) { // REPLACE WITH SNAPSHOT
                        $mtdPlanTarget[$dKey][$item->hr_floor_id][$item->hr_line_id] = !is_null($snapshotPlanTarget) ? $snapshotPlanTarget : 0;
                        
                        // if ($dKey == '2026-03-29' && $item->hr_floor_id == 89) {
                        //     dump($item->hr_line_id.' = '. $snapshotPlanTarget . ' | ' .$item->plan_target);
                        // }
                    }

                    

                    if (!isset($mtdOutput[$dKey][$item->hr_floor_id])) {
                        $mtdOutput[$dKey][$item->hr_floor_id] = 0;
                    }
                    // dd($item);
                    // REPLACE BY SNAPSHOT
                    // dd($lineNPoSpecificSnapshotData);
                    // $mtdOutput[$dKey][$item->hr_floor_id] += !is_null($lineNPoSpecificSnapshotData) ? $lineNPoSpecificSnapshotData->output_qty : $item->total_prod_qty;
                    $mtdOutput[$dKey][$item->hr_floor_id] += $item->total_prod_qty;

                    // if (!is_null($snapshotOutput)) { // REPLACE WITH SNAPSHOT
                    //     $mtdOutput[$dKey][$item->hr_floor_id] = $snapshotOutput;
                    // }



                    if (!isset($mtdTotalManPower[$dKey][$item->hr_floor_id])) {
                        $mtdTotalManPower[$dKey][$item->hr_floor_id] = [];
                    }

                    if (!isset($mtdTotalManPower[$dKey][$item->hr_floor_id][$item->hr_line_id])) { // REPLACE WITH SNAPTHOT
                        $mtdTotalManPower[$dKey][$item->hr_floor_id][$item->hr_line_id] = !is_null($snapshotTotalManpower) ? $snapshotTotalManpower : $item->total_man_power;
                    }



                    // if (!isset($mtdTotalManPower[$dKey][$item->hr_floor_id])) {
                    //     $mtdTotalManPower[$dKey][$item->hr_floor_id] = 0;
                    // }
                    // $mtdTotalManPower[$dKey][$item->hr_floor_id] += $item->total_man_power;

                    if (!isset($mtdLineSah[$dKey][$item->hr_floor_id])) {
                        $mtdLineSah[$dKey][$item->hr_floor_id] = 0;
                    }
                    $mtdLineSah[$dKey][$item->hr_floor_id] += $item->sah;

                    if (!isset($mtdLineManHrs[$dKey][$item->hr_floor_id])) {
                        $mtdLineManHrs[$dKey][$item->hr_floor_id] = [];
                    }
                    if (!isset($mtdLineManHrs[$dKey][$item->hr_floor_id][$item->hr_line_id])) { // REPLACE WITH SNAPSHOT
                        $mtdLineManHrs[$dKey][$item->hr_floor_id][$item->hr_line_id] = !is_null($snapshotTotalDayManHrs) ? $snapshotTotalDayManHrs : $item->total_man_hrs;
                    }

                    $planEff = isset($planData[$item->hr_line_id]) ? round($planData[$item->hr_line_id], 2) : 0;
                    if (!isset($mtdPlanSah[$dKey][$item->hr_floor_id])) {
                        $mtdPlanSah[$dKey][$item->hr_floor_id] = [];
                    }
                    if (!isset($mtdPlanSah[$dKey][$item->hr_floor_id][$item->hr_line_id])) {
                        $mtdPlanSah[$dKey][$item->hr_floor_id][$item->hr_line_id] = $planEff > 0 ? round(($planEff / 100) * ($item->number_worker * $item->plan_hour), 2) : 0;
                    }
                    if (!is_null($snapshotPlanSah)) { // REPLACE WITH SNAPSHOT
                        $mtdPlanSah[$dKey][$item->hr_floor_id][$item->hr_line_id] = $snapshotPlanSah;
                    }

                    if (!isset($mtdCost[$dKey][$item->hr_floor_id])) {
                        $mtdCost[$dKey][$item->hr_floor_id] = [];
                    }
                    if (!isset($mtdCost[$dKey][$item->hr_floor_id][$item->hr_line_id])) { // REPLACE WITH SNAPSHOT
                        $mtdCost[$dKey][$item->hr_floor_id][$item->hr_line_id] = (!is_null($snapshotTotalDayManHrs) ? $snapshotTotalDayManHrs : $item->total_man_hrs) * $cpm * 60;
                    }
                    // if (!is_null($snapshotLineCostAsPerCm)) {
                    //     $mtdCost[$dKey][$item->hr_floor_id][$item->hr_line_id] = $snapshotLineCostAsPerCm;
                    // }
                    // $mtdCost[$dKey][$item->hr_floor_id] += $item->total_man_hrs * $cpm * 60;

                    if (!isset($mtdEarn[$dKey][$item->hr_floor_id])) {
                        $mtdEarn[$dKey][$item->hr_floor_id] = 0;
                    }
                    $mtdEarn[$dKey][$item->hr_floor_id] += $item->line_earn_as_per_cm;

                    // $mtdCostingSah[$dKey][]
                    // dd($item);
                    // $costingSah[$item->hr_line_id] += ($item->stl_smv * $item->total_prod_qty) > 0 ? ($item->stl_smv * $item->total_prod_qty) / 60 : 0;
                    if (!isset($mtdCostingSah[$dKey][$item->hr_floor_id])) {
                        $mtdCostingSah[$dKey][$item->hr_floor_id] = [];
                    }
                    if (!isset($mtdCostingSah[$dKey][$item->hr_floor_id][$item->hr_line_id])) { // REPLACE WITH SNAPSHOT
                        // dd($snapshotLineCostingSah);
                        $mtdCostingSah[$dKey][$item->hr_floor_id][$item->hr_line_id] = !is_null($snapshotLineCostingSah) 
                            ? $snapshotLineCostingSah 
                            : (($item->stl_smv * $item->total_prod_qty) > 0 ? ($item->stl_smv * $item->total_prod_qty) / 60 : 0);
                    }
                });
            } else {
                $planData = $monthlyLineLoadingPlan[$dKey] ?? null;
                $mtdDataSets[$dKey] = [];
                $mtdPlanTarget[$dKey] = [];
                $mtdOutput[$dKey] = [];
                $mtdTotalManPower[$dKey] = [];
                $mtdPlanSah[$dKey] = [];
                $mtdLineSah[$dKey] = [];
                $mtdLineManHrs[$dKey] = [];
                $mtdFloorPlanTarget[$dKey] = [];
                $mtdFloorPlanSah[$dKey] = [];
                $mtdDayWorkingHour[$dKey] = [];
                $mtdFloorWiseData[$dKey] = [];
                $mtdCost[$dKey] = [];
                $mtdEarn[$dKey] = [];
                $mtdProfitLoss[$dKey] = [];

                $mtdCostingSah[$dKey] = [];

                $dateItem->map(function ($item) use ($cpm, $planData, $dKey, &$mtdPlanTarget, &$mtdOutput, &$mtdTotalManPower, &$mtdPlanSah, &$mtdLineSah, &$mtdLineManHrs, &$mtdCost, &$mtdEarn, $lineNDateWiseSMVs, $fields, &$mtdCostingSah, $dateSpecificMonthlyPlanEfficiencyWithManPower) {
                    $initialProductionSMV = $item->production_smv;

                    if (!is_null($lineNDateWiseSMVs)) {
                        if (isset($lineNDateWiseSMVs[$item->stl_id.'-'.$item->hr_line_id])) {
                            if (isset($lineNDateWiseSMVs[$item->stl_id.'-'.$item->hr_line_id][$fields->production_date])) {
                                $item->production_smv = $lineNDateWiseSMVs[$item->stl_id.'-'.$item->hr_line_id][$fields->production_date]->smv;
                            }

                            if (!isset($lineNDateWiseSMVs[$item->stl_id.'-'.$item->hr_line_id][$fields->production_date])) {
                                $item->production_smv = $lineNDateWiseSMVs[$item->stl_id.'-'.$item->hr_line_id]->values()->first()->smv;
                            }
                        }
                    }

                    if ($initialProductionSMV !== $item->production_smv) {
                        // calculate sah
                        $item->sah = ($item->total_prod_qty * $item->production_smv) / 60;
                    }

                    if (!isset($mtdPlanTarget[$dKey][$item->hr_floor_id])) {
                        $mtdPlanTarget[$dKey][$item->hr_floor_id] = [];
                    }

                    if (!isset($mtdPlanTarget[$dKey][$item->hr_floor_id][$item->hr_line_id])) {
                        $mtdPlanTarget[$dKey][$item->hr_floor_id][$item->hr_line_id] = $item->plan_target;
                    }

                    // if ($dKey == '2026-03-29' && $item->hr_floor_id == 89) {
                    //     dump($item->hr_line_id.' = '.$item->plan_target);
                    // }

                    if (!isset($mtdOutput[$dKey][$item->hr_floor_id])) {
                        $mtdOutput[$dKey][$item->hr_floor_id] = 0;
                    }
                    $mtdOutput[$dKey][$item->hr_floor_id] += $item->total_prod_qty;



                    if (!isset($mtdTotalManPower[$dKey][$item->hr_floor_id])) {
                        $mtdTotalManPower[$dKey][$item->hr_floor_id] = [];
                    }

                    if (!isset($mtdTotalManPower[$dKey][$item->hr_floor_id][$item->hr_line_id])) {
                        $mtdTotalManPower[$dKey][$item->hr_floor_id][$item->hr_line_id] = $item->total_man_power;
                    }



                    // if (!isset($mtdTotalManPower[$dKey][$item->hr_floor_id])) {
                    //     $mtdTotalManPower[$dKey][$item->hr_floor_id] = 0;
                    // }
                    // $mtdTotalManPower[$dKey][$item->hr_floor_id] += $item->total_man_power;

                    if (!isset($mtdLineSah[$dKey][$item->hr_floor_id])) {
                        $mtdLineSah[$dKey][$item->hr_floor_id] = 0;
                    }
                    $mtdLineSah[$dKey][$item->hr_floor_id] += $item->sah;

                    if (!isset($mtdLineManHrs[$dKey][$item->hr_floor_id])) {
                        $mtdLineManHrs[$dKey][$item->hr_floor_id] = [];
                    }
                    if (!isset($mtdLineManHrs[$dKey][$item->hr_floor_id][$item->hr_line_id])) {
                        $mtdLineManHrs[$dKey][$item->hr_floor_id][$item->hr_line_id] = $item->total_man_hrs;
                    }

                    $planEff = isset($planData[$item->hr_line_id]) ? round($planData[$item->hr_line_id], 2) : 0;
                    if (!isset($mtdPlanSah[$dKey][$item->hr_floor_id])) {
                        $mtdPlanSah[$dKey][$item->hr_floor_id] = [];
                    }
                    if (!isset($mtdPlanSah[$dKey][$item->hr_floor_id][$item->hr_line_id])) {
                        $mtdPlanSah[$dKey][$item->hr_floor_id][$item->hr_line_id] = $planEff > 0 ? round(($planEff / 100) * ($item->number_worker * $item->plan_hour), 2) : 0;
                    }

                    if (!isset($mtdCost[$dKey][$item->hr_floor_id])) {
                        $mtdCost[$dKey][$item->hr_floor_id] = [];
                    }
                    if (!isset($mtdCost[$dKey][$item->hr_floor_id][$item->hr_line_id])) {
                        $mtdCost[$dKey][$item->hr_floor_id][$item->hr_line_id] = $item->total_man_hrs * $cpm * 60;
                    }
                    // $mtdCost[$dKey][$item->hr_floor_id] += $item->total_man_hrs * $cpm * 60;

                    if (!isset($mtdEarn[$dKey][$item->hr_floor_id])) {
                        $mtdEarn[$dKey][$item->hr_floor_id] = 0;
                    }
                    $mtdEarn[$dKey][$item->hr_floor_id] += $item->line_earn_as_per_cm;

                    if (!isset($mtdCostingSah[$dKey][$item->hr_floor_id])) {
                        $mtdCostingSah[$dKey][$item->hr_floor_id] = [];
                    }
                    if (!isset($mtdCostingSah[$dKey][$item->hr_floor_id][$item->hr_line_id])) { // REPLACE WITH SNAPSHOT
                        $mtdCostingSah[$dKey][$item->hr_floor_id][$item->hr_line_id] = (($item->stl_smv * $item->total_prod_qty) > 0 ? ($item->stl_smv * $item->total_prod_qty) / 60 : 0);
                    }
                });
            }
        });

        // dd($mtdCostingSah);

        // TOTAL MANPOWER
        // dd($mtdTotalManPower);
        $mtdTotalManPower = collect($mtdTotalManPower)->map(function ($item) {
            return collect($item)->map(function ($_item) {
                return array_sum($_item);
            })->toArray();
        })->toArray();

        $result = [];
        foreach ($mtdTotalManPower as $date => $items) {
            foreach ($items as $id => $value) {
                if (!isset($result[$id])) {
                    $result[$id] = 0;
                }
                $result[$id] += $value;
            }
        }
        $mtdTotalManPower = $result;
        unset($result);

        // PLAN TARGET
        $mtdPlanTarget = collect($mtdPlanTarget)->map(function ($item) {
            return collect($item)->map(function ($_item) {
                return array_sum($_item);
            })->toArray();
        })->toArray();

        $result = [];
        // echo "<pre>";
        // die;
        // $mtdPlanTarget = collect($mtdPlanTarget)->values()->toArray();
        // dump($mtdPlanTarget);
        foreach ($mtdPlanTarget as $date => $items) {
            foreach ($items as $id => $value) {
                if (!isset($result[$id])) {
                    $result[$id] = 0;
                }
                $result[$id] = $result[$id] + $value;
            }
        }
        $mtdPlanTarget = $result;
        // dd($mtdPlanTarget, true);
        unset($result);


        // dd($mtdTotalManPower, $mtdPlanTarget);

        // OUTPUT
        // dump($mtdOutput);
        $result = [];
        foreach ($mtdOutput as $date => $items) {
            if (isset($snapshotOutput[$date])) { // REPLACE WITH SNAPSHOT [IF ANY]
                $items = $snapshotOutput[$date];
            }

            foreach ($items as $id => $value) {
                if (!isset($result[$id])) {
                    $result[$id] = 0;
                }
                $result[$id] += $value;
            }
        }
        $mtdOutput = $result;
        // dd($mtdOutput);
        unset($result);

        // DEVIATION
        $deviation = [];
        // Calculate deviation for IDs in $mtdOutput
        foreach ($mtdOutput as $id => $outputValue) {
            $planValue = isset($mtdPlanTarget[$id]) ? $mtdPlanTarget[$id] : 0;
            $deviation[$id] = $outputValue - $planValue;
        }
        // Include IDs in $mtdPlanTarget that are not in $mtdOutput
        foreach ($mtdPlanTarget as $id => $planValue) {
            if (!isset($mtdOutput[$id])) {
                $deviation[$id] = 0 - $planValue; // Output is 0, so deviation is negative plan
            }
        }

        $mtdLineManHrs = collect($mtdLineManHrs)->map(function ($item) {
            return collect($item)->map(function ($_item) {
                return array_sum($_item);
            })->toArray();
        })->toArray();

        $result = [];
        foreach ($mtdLineManHrs as $date => $items) {
            foreach ($items as $id => $value) {
                if (!isset($result[$id])) {
                    $result[$id] = 0;
                }
                $result[$id] += $value;
            }
        }
        $mtdLineManHrs = $result;
        unset($result);

        // // MANPOWER
        // foreach ($mtdTotalManPower as $date => $items) {
        //     foreach ($items as $id => $value) {
        //         if (!isset($result[$id])) {
        //             $result[$id] = 0;
        //         }
        //         $result[$id] += $value;
        //     }
        // }
        // $mtdTotalManPower = $result;
        // unset($result);

        // // DAY MAN HRS
        $mtdDayWorkingHours = [];
        // Calculate working hours for IDs in $mtdLineManHrs
        foreach ($mtdLineManHrs as $id => $manHrs) {
            $manPower = isset($mtdTotalManPower[$id]) ? $mtdTotalManPower[$id] : 0;
            $mtdDayWorkingHours[$id] = $manPower > 0 ? $manHrs / $manPower : 0;
        }
        // Include IDs in $mtdTotalManPower that are not in $mtdLineManHrs
        foreach ($mtdTotalManPower as $id => $manPower) {
            if (!isset($mtdLineManHrs[$id])) {
                $mtdDayWorkingHours[$id] = 0; // No man-hours, so working hours are 0
            }
        }

        // dd($mtdDayWorkingHours);

        // dd($mtdTotalManPower, $mtdPlanTarget);

        // PLAN SAH
        $mtdPlanSah = collect($mtdPlanSah)->map(function ($item) {
            return collect($item)->map(function ($_item) {
                return array_sum($_item);
            })->toArray();
        })->toArray();

        $result = [];
        foreach ($mtdPlanSah as $date => $items) {
            foreach ($items as $id => $value) {
                if (!isset($result[$id])) {
                    $result[$id] = 0;
                }
                $result[$id] += $value;
            }
        }
        $mtdPlanSah = $result;
        unset($result);

        // ACHIEVE SAH
        $result = [];
        foreach ($mtdLineSah as $date => $items) {
            if (isset($snapshotSah[$date])) { // REPLACE WITH SNAPSHOT [IF ANY]
                $items = $snapshotSah[$date];
            }
            foreach ($items as $id => $value) {
                if (!isset($result[$id])) {
                    $result[$id] = 0;
                }
                $result[$id] += $value;
            }
        }
        $mtdLineSah = $result;
        unset($result);

        // COST
        $mtdCost = collect($mtdCost)->map(function ($item) {
            return collect($item)->map(function ($_item) {
                return array_sum($_item);
            })->toArray();
        })->toArray();

        $result = [];
        foreach ($mtdCost as $date => $items) { // ALREADY REPLACED FROM THE PREVIOUS LOOP [IF ANY]
            foreach ($items as $id => $value) {
                if (!isset($result[$id])) {
                    $result[$id] = 0;
                }
                $result[$id] += $value;
            }
        }
        $mtdCost = $result;
        unset($result);

        // dd($mtdEarn);
        // EARN
        $result = [];
        foreach ($mtdEarn as $date => $items) {
            if (isset($snapshotEarn[$date])) { // REPLACE WITH SNAPSHOT [IF ANY]
                $items = $snapshotEarn[$date];
            }
            foreach ($items as $id => $value) {
                if (!isset($result[$id])) {
                    $result[$id] = 0;
                }
                $result[$id] += $value;
            }
        }
        $mtdEarn = $result;
        unset($result);

        // PROFIT
        $profit = [];
        // Calculate profit for IDs in $mtdEarn
        foreach ($mtdEarn as $id => $earnValue) {
            $costValue = isset($mtdCost[$id]) ? $mtdCost[$id] : 0;
            $profit[$id] = $earnValue - $costValue;
        }
        // Include IDs in $mtdCost that are not in $mtdEarn
        foreach ($mtdCost as $id => $costValue) {
            if (!isset($mtdEarn[$id])) {
                $profit[$id] = 0 - $costValue; // Earnings are 0, so profit is negative cost
            }
        }

        // COSTING SAH
        $mtdCostingSah = collect($mtdCostingSah)->map(function ($item) {
            return collect($item)->map(function ($_item) {
                return array_sum($_item);
            })->toArray();
        })->toArray();

        $result = [];
        foreach ($mtdCostingSah as $date => $items) {
            foreach ($items as $id => $value) {
                if (!isset($result[$id])) {
                    $result[$id] = 0;
                }
                $result[$id] += $value;
            }
        }
        $mtdCostingSah = $result;
        unset($result);
        // dd($mtdCostingSah, $mtdLineManHrs);

        $productionData = DB::table('pt_sewing_daily_line_targets as a')
            ->leftJoin('daily_productions as d', 'd.pt_daily_line_target_id', '=', 'a.id')
            ->leftJoin('mr_style as s', 's.stl_id', '=', 'd.stl_id')
            ->leftJoin('mr_buyer as b', 'b.b_id', 's.mr_buyer_b_id')
            ->leftJoin('hr_line as l', 'a.hr_line_id', 'l.hr_line_id')
            ->leftJoin('hr_floor as f', 'a.hr_floor_id', 'f.hr_floor_id')
            // ->leftJoin('mr_stl_bom_other_costing as boc', 'boc.mr_style_stl_id', 's.stl_id')
            ->leftJoin('mr_order_bom_other_costing as bc', 'bc.mr_order_entry_order_id', 'd.order_id')
            ->leftJoin('mr_product_type as t', 's.prd_type_id', 't.prd_type_id')
            ->select(
                'a.id',
                'd.prod_unit_id as hr_unit_id',
                'f.serial as floor_serial',
                'f.hr_floor_id',
                'f.hr_floor_name',
                'a.hr_line_id',
                'l.serial as line_serial',
                'l.hr_line_name',
                'b.b_id as mr_buyer_b_id',
                'b.b_shortname as buyer',
                'bc.agent_fob',
                't.prd_type_name',
                'a.hr_unit_id as prod_unit_id',
                'a.production_date',
                'd.stl_id',
                'd.e_stl_no as stl_no',
                'd.order_id',
                'd.e_order_code as order_code',
                'd.e_po_no as po_no',
                'd.clr_id',
                'd.e_clr_name as color_name',
                'd.po_id',
                'd.mr_operation_type_id',
                'bc.cm',
                'd.status',
                'd.id as dp_id',
                'a.total_man_hrs', 'a.number_worker', 'a.hour as plan_hour',
                DB::raw("SUM(CASE WHEN d.status = 'In' THEN d.prod_qty ELSE 0 END) as in_d_p_prod_qty"),
                DB::raw("SUM(CASE WHEN a.shift = $fields->shift_id AND d.status = 'Out' THEN d.prod_qty ELSE 0 END) as total_prod_qty"),
                DB::raw("ROUND(AVG($smvProdCaseSql), 2) as production_smv"),
                DB::raw("ROUND(AVG($smvStlCaseSql), 2) as stl_smv"),
                // DB::raw("CASE WHEN d.prod_qty > 0 THEN (SUM(d.prod_qty) * AVG($smvProdCaseSql)) / 60 ELSE 0 END as sah"),
                DB::raw("ROUND(CASE
                        WHEN SUM(CASE WHEN d.status = 'Out' THEN d.prod_qty ELSE 0 END) > 0
                        THEN
                            SUM(CASE WHEN d.status = 'Out' THEN d.prod_qty * ($smvProdCaseSql) ELSE 0 END)
                            / 60
                        ELSE 0
                    END, 2) as sah"),
                    DB::raw("ROUND(CASE
                        WHEN SUM(CASE WHEN d.status = 'Out' THEN d.prod_qty ELSE 0 END) > 0
                        THEN
                            SUM(CASE WHEN d.status = 'Out' THEN d.prod_qty * ($smvStlCaseSql) ELSE 0 END)
                            / 60
                        ELSE 0
                    END, 2) as costing_sah"),
                "a.mo",
                "a.helper",
                "a.iron_man",
                DB::raw('(a.number_worker - (a.mo+a.helper+a.iron_man)) as plan_vs_present_manpower'),
                DB::raw('(a.mo+a.helper+a.iron_man) as total_man_power'),
                DB::raw("ROUND(a.total_man_hrs / NULLIF(a.mo+a.helper+a.iron_man, 0), 2) as avg_w_h"),
                // DB::raw("((SUM(d.prod_qty) * ($smvProdCaseSql)) / 60) / NULLIF(a.total_man_hrs, 0) * 100 as efficiency")
                DB::raw('(plan_target) as plan_target'),
                DB::raw("ROUND(a.number_worker * COALESCE(a.hour, 0), 2) as plan_man_w_h"),
                // DB::raw("((plan_target*($smvProdCaseSql))/60) as plan_sah"),
                DB::raw("ROUND(AVG($smvProdCaseSql), 2) as plan_smv"),
                // DB::raw("((plan_target*AVG($smvProdCaseSql))/60) as plan_sah"),
                // DB::raw("AVG((plan_target*($smvProdCaseSql))/60) as plan_sah"),
                DB::raw("ROUND(AVG(CASE WHEN $smvProdCaseSql > 0 THEN (plan_target * ($smvProdCaseSql)) / 60 ELSE NULL END), 2) as plan_sah"),
                DB::raw("ROUND((AVG(CASE
                        WHEN $smvProdCaseSql > 0
                        THEN (plan_target * ($smvProdCaseSql)) / 60
                        ELSE NULL
                    END) / NULLIF(a.number_worker * COALESCE(a.hour, 0), 0)
                ) * 100, 2) as plan_efficiency"),

                DB::raw("ROUND((CASE
                        WHEN SUM(CASE WHEN d.status = 'Out' THEN d.prod_qty ELSE 0 END) > 0
                        THEN SUM(CASE
                            WHEN d.status = 'Out'
                            THEN d.prod_qty * ($smvProdCaseSql)
                            ELSE 0
                        END) / 60
                        ELSE 0
                    END / NULLIF(a.total_man_hrs, 0)
                ) * 100, 2) as achieved_efficiency"),
                DB::raw("ROUND(SUM(CASE WHEN d.status = 'Out' THEN d.prod_qty ELSE 0 END) * bc.cm, 2) as line_earn_as_per_cm"),
                DB::raw("CONCAT_WS('-', l.hr_line_id, d.po_id) as grp_key")
            )
            ->where('a.shift', $fields->shift_id)
            ->where('a.opr_id', Line::OPR_SEWING)
            // ->where('d.status', 'Out')
            ->where('a.production_date', $fields->production_date)
            ->where('a.hr_unit_id', $fields->unit_id)
            // ->where('a.production_date', $endDate)
            // ->where('a.hr_line_id', 359) // 359
            // ->where('l.hr_line_name', '1')
            // ->whereIn('a.hr_unit_id', [2])
            ->where('a.hour', '>', 0)
            ->whereNotIn('a.hr_line_id', [406, 644, 645, 646])
            ->groupBy('a.id', 'a.hr_unit_id', 'a.production_date', 'a.total_man_hrs', 'a.number_worker', 'd.id')
            ->orderBy("f.serial", "ASC")
            ->orderBy("l.serial", "ASC")
            ->get();
        // dd(collect($productionData)->sum('total_man_hrs'),collect($productionData)->where('status', 'Out')->pluck('total_prod_qty', 'dp_id'));
        $grpKeys = $productionData->pluck('grp_key')->toArray();

        $productionByLine = $productionData->groupBy("hr_line_id")->map(function ($item) {
            return $item->sum('total_prod_qty');
        });//->sum('total_prod_qty');

        $lineWisePOQty = DB::table('daily_productions as d')
            ->join('pt_sewing_daily_line_targets as a', 'a.id', '=', 'd.pt_daily_line_target_id')
            ->select(
                'a.hr_line_id',
                'd.po_id',
                'd.status',
                DB::raw("GROUP_CONCAT(DISTINCT d.id SEPARATOR ', ') as dp_ids"),
                DB::raw("MIN(d.prod_date) as sewing_start_date"),
                DB::raw("COUNT(*) as running_days"),
                DB::raw('SUM(d.prod_qty) as total_qty'),
                DB::raw("CONCAT_WS('-', a.hr_line_id, d.po_id, d.status) as grp_k")
            )
            ->where('d.prod_unit_id', $fields->unit_id)
            ->whereIn(DB::raw("CONCAT_WS('-', a.hr_line_id, d.po_id)"), $grpKeys)
            ->where('d.prod_date', '<=',$fields->production_date)
            ->where('a.shift', $fields->shift_id)
            ->groupBy('a.hr_line_id', 'd.po_id', 'd.status')
            ->orderBy('a.hr_line_id')
            ->orderBy('d.po_id')
            ->get()
            ->keyBy('grp_k');
        
        if ($fields->shift_id == DailyLineTarget::SHIFT_NIGHT) {
            $onlyProductionLines = DB::table("pt_sewing_daily_line_targets as t")
                    ->select("t.id as pt_id", "t.hr_line_id", "t.shift", "l.hr_line_name")
                    ->leftJoin("daily_productions as d", "t.id", "d.pt_daily_line_target_id")
                    ->leftJoin("hr_line as l", "l.hr_line_id", "t.hr_line_id")
                    ->where("t.production_date", $fields->production_date)
                    ->where("t.hr_unit_id", $fields->unit_id)
                    ->where("t.shift", $fields->shift_id)
                    ->where("d.status", "Out")
                    ->whereNotNull("d.id")
                    ->get();

            $lineIds = $onlyProductionLines->pluck("hr_line_id")->unique()->toArray();
        }

        if ($fields->shift_id == DailyLineTarget::SHIFT_DAY) {
            $lineIds = DB::table("hr_line")
                ->select('hr_line_id')
                ->where('hr_line_unit_id', $fields->unit_id)
                ->where('opr_id', LINE::OPR_SEWING)
                ->get()->pluck('hr_line_id')->toArray();
        }

        // only plan target is used from the following query
        $line_loading_plan = DB::table("line_loading_plan_edge as p")
                                ->select("p.line_id",
                                                "p.line",
                                                // "p.order_no",
                                                DB::raw("GROUP_CONCAT(DISTINCT p.order_no SEPARATOR ', ') as orders"),
                                                // "p.style_no",
                                                DB::raw("GROUP_CONCAT(DISTINCT p.style_no SEPARATOR ', ') as styles"),
                                                // "p.po_no",
                                                DB::raw("GROUP_CONCAT(DISTINCT p.po_no SEPARATOR ', ') as pos"),
                                                // "p.color_name",
                                                DB::raw("GROUP_CONCAT(DISTINCT p.color_name SEPARATOR ', ') as colors"),
                                                // DB::raw("AVG(p.manpower) as manpower"),
                                                DB::raw("AVG(p.plan_eff) as plan_eff"),
                                                // DB::raw("AVG(p.cm) as cm"),
                                                "t.plan_date",
                                                DB::raw("SUM(t.plan_target) as plan_target")
                                                )
                                ->leftJoin("line_loading_target_edge as t", "t.line_loading_id", "p.id")
                                ->where("p.unit_id", $fields->unit_id)
                                ->where("p.plan_month_year", Carbon::parse($fields->production_date)->format('Y-m'))
                                ->where('t.plan_date', $fields->production_date)
                                ->whereIn("p.line_id", $lineIds)
                                ->where("p.shift_id", $fields->shift_id)
                                ->groupBy('line_id')
                                ->get()->keyBy('line_id');

        // plan manpower, plan hour, plan man hours and plan efficiencies are used from the folowing query
        $planEfficiencyWithManPower = DB::table("line_loading_hour_plan_edge AS p")
            ->select(
                "p.line_id",
                "t.plan_date",
                DB::raw("
                    CASE 
                        WHEN {$fields->shift_id} = 1 THEN t.plan_efficiency
                        ELSE t.night_plan_efficiency
                    END as plan_eff
                "),
                DB::raw("
                    CASE 
                        WHEN {$fields->shift_id} = 1 THEN 'day'
                        WHEN {$fields->shift_id} = 2 THEN 'night'
                        ELSE 'day'
                    END as shift_type
                "),
                DB::raw("
                    CASE 
                        WHEN {$fields->shift_id} = 1 THEN t.target_hour
                        ELSE t.night_target_hour
                    END as target_hour
                "),
                DB::raw("
                    CASE 
                        WHEN {$fields->shift_id} = 1 THEN p.man_power
                        ELSE p.night_man_power
                    END as man_power
                "),
                DB::raw("
                    CASE 
                        WHEN {$fields->shift_id} = 1 THEN t.working_hour
                        ELSE t.night_working_hour
                    END as working_hour
                ")
            )
            ->leftJoin("line_loading_hour_target_edge AS t", "t.line_loading_hour_plan_id", "p.id")
            ->where("p.unit_id", $fields->unit_id)
            ->where("p.plan_month_year", Carbon::parse($fields->production_date)->format('Y-m'))
            ->where("p.opr_id", Line::OPR_SEWING)
            ->where("t.plan_date", $fields->production_date)
            ->whereIn("p.line_id", $lineIds)
            ->when($fields->shift_id == 1, function ($q) {
                $q->where('t.plan_efficiency', '!=', 0);
            })
            ->when($fields->shift_id == 2, function ($q) {
                $q->where('t.night_plan_efficiency', '!=', 0);
            })
            ->groupBy("p.line_id", "t.plan_date")
            ->get()
            ->keyBy('line_id');

        $unitFloors = DB::table('cuttingedgedb.hr_line as l')
            ->leftJoin('cuttingedgedb.hr_floor as f', 'f.hr_floor_id', '=', 'l.hr_line_floor_id')
            ->select('l.hr_line_id', 'f.hr_floor_id')
            ->where('l.hr_line_unit_id', $fields->unit_id)
            ->whereIn('l.hr_line_id', $lineIds)
            ->where('l.opr_id', LINE::OPR_SEWING)
            ->get()->keyBy('hr_line_id');

        // Plan Targets
        $planTargetsByLine = $line_loading_plan->map(function ($item) {
            return $item->plan_target;
        });
        $line_loading_plan = $line_loading_plan->map(function ($item) use ($unitFloors) {
            $item->floor_id = $unitFloors[$item->line_id]->hr_floor_id;

            return $item;
        });
        $lineLoadingPlanGroupByFloor = $line_loading_plan->groupBy('floor_id');
        $planTargetByFloor = $lineLoadingPlanGroupByFloor->map(function ($item) {
            return $item->sum('plan_target');
        });
        
        $planTargetsTotal = $line_loading_plan->sum('plan_target');

        $costingSah = [];
        $lineSah = [];
        $lineManHrs = [];
        $floorPlanTarget = [];
        $floorPlanSah = [];
        $dayWorkingHour = [];
        $floorWiseData = [];
        $currentDateSanpshot = isset($snapshotData[$fields->production_date]) ? $snapshotData[$fields->production_date]->details : null;
        $desId = isset($snapshotData[$fields->production_date]) ? $snapshotData[$fields->production_date]->id : null;
        // dd($currentDateSanpshot, $desId);

        $totalManHrsFromSnapshot = null;
        $totalDaySahFromSnapshot = null;
        $totalDayManHrs = null;
        $totalDaySah = null;

        if (!is_null($desId)) {
            $totalManHrsFromSnapshot = DB::table(DB::raw('(SELECT floor_id, line_id, MAX(total_day_man_hrs) AS total_day_man_hrs
                FROM mbm_ie.day_efficiency_details
                WHERE des_id = '.$desId.' AND type = 1
                GROUP BY floor_id, line_id) AS sub'))
                ->select('floor_id', DB::raw('SUM(total_day_man_hrs) as total_man_hrs'))
                ->groupBy('floor_id')
                ->get()->keyBy('floor_id');

            $totalDaySahFromSnapshot = DB::table('mbm_ie.day_efficiency_details as d')
                ->select('d.floor_id', DB::raw('SUM(d.day_sah) as total_day_sah'))
                ->where('d.des_id', $desId)
                ->where('d.type', 1)
                ->where('d.output_qty', '>', 0)
                ->groupBy('d.floor_id')
                ->get()->keyBy('floor_id');

            $totalDayManHrs = $totalManHrsFromSnapshot->sum('total_man_hrs');
            $totalDaySah = $totalDaySahFromSnapshot->sum('total_day_sah');
        }

        $productionData = $productionData->map(function ($item) use ($currentDateSanpshot, $productionByLine, $cpm, $lineWisePOQty, $line_loading_plan, &$lineSah, &$lineManHrs, &$costingSah, $lineNDateWiseSMVs, $fields, $planEfficiencyWithManPower) {
            // dd($currentDateSanpshot);
            if(!is_null($currentDateSanpshot)){
                $snapshotOfSepcificLine = !is_null($currentDateSanpshot) && isset($currentDateSanpshot->groupBy('line_id')[$item->hr_line_id]) ? $currentDateSanpshot->groupBy('line_id')[$item->hr_line_id] : null;
                $snapshotOfSepcificLineFirst = !is_null($snapshotOfSepcificLine) ? $snapshotOfSepcificLine->first() : null;

                $initialProductionSMV = $item->production_smv;

                if (!is_null($lineNDateWiseSMVs)) {
                    if (isset($lineNDateWiseSMVs[$item->stl_id.'-'.$item->hr_line_id])) {
                        if (isset($lineNDateWiseSMVs[$item->stl_id.'-'.$item->hr_line_id][$fields->production_date])) {
                            $item->production_smv = $lineNDateWiseSMVs[$item->stl_id.'-'.$item->hr_line_id][$fields->production_date]->smv;
                        }

                        if (!isset($lineNDateWiseSMVs[$item->stl_id.'-'.$item->hr_line_id][$fields->production_date])) {
                            $item->production_smv = $lineNDateWiseSMVs[$item->stl_id.'-'.$item->hr_line_id]->values()->first()->smv;
                        }
                    }
                }

                if ($initialProductionSMV !== $item->production_smv) {
                    // calculate sah
                    $item->sah = ($item->total_prod_qty * $item->production_smv) / 60;
                }

                if (!isset($lineSah[$item->hr_line_id])) {
                    $lineSah[$item->hr_line_id] = 0;
                }
                $lineSah[$item->hr_line_id] += $item->sah;

                if (!isset($lineManHrs[$item->hr_floor_id])) {
                    $lineManHrs[$item->hr_floor_id] = [];
                }

                if (!isset($lineManHrs[$item->hr_floor_id][$item->hr_line_id])) { // REPLACE WITH SNAPSHOT DATA [IF ANY]
                    $lineManHrs[$item->hr_floor_id][$item->hr_line_id] = !is_null($snapshotOfSepcificLineFirst) ? $snapshotOfSepcificLineFirst->total_day_man_hrs : $item->total_man_hrs;
                }

                $item->cpm = $cpm;
                $item->single_item_man_hrs = $item->total_prod_qty > 0 ? ($item->total_man_hrs / $productionByLine[$item->hr_line_id]) * $item->total_prod_qty : 0;
                $item->line_cost_as_per_cm = round($item->single_item_man_hrs * $cpm * 60, 2);
                $item->line_earn_as_per_cm = round($item->line_earn_as_per_cm, 2);

                $item->profit_loss = round($item->line_earn_as_per_cm - $item->line_cost_as_per_cm, 2);

                $inKey = $item->hr_line_id . '-' . $item->po_id . '-In';
                $outKey = $item->hr_line_id . '-' . $item->po_id . '-Out';

                $item->sewing_start_date = isset($lineWisePOQty[$outKey]) ? $lineWisePOQty[$outKey]->sewing_start_date : '-';
                $item->running_days = isset($lineWisePOQty[$outKey]) ? $lineWisePOQty[$outKey]->running_days : '-';

                $item->input = isset($lineWisePOQty[$inKey]) ? $lineWisePOQty[$inKey]->total_qty : 0;
                $item->output = isset($lineWisePOQty[$outKey]) ? $lineWisePOQty[$outKey]->total_qty : 0;
                $item->wip = $item->input - $item->output;

                $item->out_d_p_prod_qty = $item->total_prod_qty;
                $item->efficiency_percentage = $item->achieved_efficiency;

                $item->hour = $item->plan_hour;
                $item->day_working_hour = $item->plan_hour;
                $item->day_working_hour_centicimal = $item->plan_hour;

                $item->d_prod_date = $item->production_date;

                // Plan
                $item->number_worker = isset($planEfficiencyWithManPower[$item->hr_line_id]) ? $planEfficiencyWithManPower[$item->hr_line_id]->man_power : 0;
                $item->hour = isset($planEfficiencyWithManPower[$item->hr_line_id]) ? $planEfficiencyWithManPower[$item->hr_line_id]->target_hour : 0;
                $item->plan_target_efficiency = isset($planEfficiencyWithManPower[$item->hr_line_id]) ? round($planEfficiencyWithManPower[$item->hr_line_id]->plan_eff, 2) : 0;
                $item->plan_sah = $item->plan_target_efficiency > 0 ? round(($item->plan_target_efficiency / 100) * ($item->number_worker * $item->hour), 2) : 0;

                if (!isset($costingSah[$item->hr_floor_id])) {
                    $costingSah[$item->hr_floor_id] = [];
                }
                if (!isset($costingSah[$item->hr_floor_id][$item->hr_line_id] )) {
                    $costingSah[$item->hr_floor_id][$item->hr_line_id]  = 0;
                }

                // if ($snapshotOfSepcificLineFirst->costing_sah)
                $costingSah[$item->hr_floor_id][$item->hr_line_id] = isset($snapshotOfSepcificLineFirst->costing_sah) ? $snapshotOfSepcificLineFirst->costing_sah : 0;
                // $costingSah[$item->hr_line_id] += ($item->stl_smv * $item->total_prod_qty) > 0 ? ($item->stl_smv * $item->total_prod_qty) / 60 : 0;
            } else {
                $initialProductionSMV = $item->production_smv;

                if (!is_null($lineNDateWiseSMVs)) {
                    if (isset($lineNDateWiseSMVs[$item->stl_id.'-'.$item->hr_line_id])) {
                        if (isset($lineNDateWiseSMVs[$item->stl_id.'-'.$item->hr_line_id][$fields->production_date])) {
                            $item->production_smv = $lineNDateWiseSMVs[$item->stl_id.'-'.$item->hr_line_id][$fields->production_date]->smv;
                        }

                        if (!isset($lineNDateWiseSMVs[$item->stl_id.'-'.$item->hr_line_id][$fields->production_date])) {
                            $item->production_smv = $lineNDateWiseSMVs[$item->stl_id.'-'.$item->hr_line_id]->values()->first()->smv;
                        }
                    }
                }

                if ($initialProductionSMV !== $item->production_smv) {
                    // calculate sah
                    $item->sah = ($item->total_prod_qty * $item->production_smv) / 60;
                }

                if (!isset($lineSah[$item->hr_line_id])) {
                    $lineSah[$item->hr_line_id] = 0;
                }
                $lineSah[$item->hr_line_id] += $item->sah;

                if (!isset($lineManHrs[$item->hr_floor_id])) {
                    $lineManHrs[$item->hr_floor_id] = [];
                }

                if (!isset($lineManHrs[$item->hr_floor_id][$item->hr_line_id])) {
                    $lineManHrs[$item->hr_floor_id][$item->hr_line_id] = $item->total_man_hrs;
                }

                $item->cpm = $cpm;
                $item->single_item_man_hrs = $item->total_prod_qty > 0 ? ($item->total_man_hrs / $productionByLine[$item->hr_line_id]) * $item->total_prod_qty : 0;
                $item->line_cost_as_per_cm = round($item->single_item_man_hrs * $cpm * 60, 2);
                $item->line_earn_as_per_cm = round($item->line_earn_as_per_cm, 2);

                $item->profit_loss = round($item->line_earn_as_per_cm - $item->line_cost_as_per_cm, 2);

                $inKey = $item->hr_line_id . '-' . $item->po_id . '-In';
                $outKey = $item->hr_line_id . '-' . $item->po_id . '-Out';

                $item->sewing_start_date = isset($lineWisePOQty[$outKey]) ? $lineWisePOQty[$outKey]->sewing_start_date : '-';
                $item->running_days = isset($lineWisePOQty[$outKey]) ? $lineWisePOQty[$outKey]->running_days : '-';

                $item->input = isset($lineWisePOQty[$inKey]) ? $lineWisePOQty[$inKey]->total_qty : 0;
                $item->output = isset($lineWisePOQty[$outKey]) ? $lineWisePOQty[$outKey]->total_qty : 0;
                $item->wip = $item->input - $item->output;

                $item->out_d_p_prod_qty = $item->total_prod_qty;
                $item->efficiency_percentage = $item->achieved_efficiency;

                $item->hour = $item->plan_hour;
                $item->day_working_hour = $item->plan_hour;
                $item->day_working_hour_centicimal = $item->plan_hour;

                $item->d_prod_date = $item->production_date;

                // Plan
                $item->number_worker = isset($planEfficiencyWithManPower[$item->hr_line_id]) && isset($planEfficiencyWithManPower[$item->hr_line_id]->man_power) ?  $planEfficiencyWithManPower[$item->hr_line_id]->man_power : 0;
                $item->hour = isset($planEfficiencyWithManPower[$item->hr_line_id]) && isset($planEfficiencyWithManPower[$item->hr_line_id]->target_hour) ? $planEfficiencyWithManPower[$item->hr_line_id]->target_hour : 0;
                $item->plan_target_efficiency = isset($planEfficiencyWithManPower[$item->hr_line_id]) ? round($planEfficiencyWithManPower[$item->hr_line_id]->plan_eff, 2) : 0;
                $item->plan_sah = $item->plan_target_efficiency > 0 ? round(($item->plan_target_efficiency / 100) * ($item->number_worker * $item->hour), 2) : 0;

                if (!isset($costingSah[$item->hr_floor_id])) {
                    $costingSah[$item->hr_floor_id] = [];
                }
                if (!isset($costingSah[$item->hr_floor_id][$item->hr_line_id] )) {
                    $costingSah[$item->hr_floor_id][$item->hr_line_id]  = 0;
                }

                $costingSah[$item->hr_floor_id][$item->hr_line_id] = ($item->stl_smv * $item->total_prod_qty) > 0 ? ($item->stl_smv * $item->total_prod_qty) / 60 : 0;
            }
            return collect($item)->toArray();
        });

        $lineManHrs = collect($lineManHrs)->map(function ($item) {
            return array_sum($item);
        });
        
        $productionData = $productionData->groupBy(['hr_floor_id', 'hr_line_id'])->map(function ($item) use ($planTargetByFloor, $totalManHrsFromSnapshot, $totalDaySahFromSnapshot, $currentDateSanpshot, &$floorPlanTarget, &$floorPlanSah, &$dayWorkingHour, &$floorWiseData,
        $mtdPlanTarget, $mtdOutput, $deviation, $mtdLineManHrs, $mtdTotalManPower, $mtdDayWorkingHours, $mtdPlanSah, $mtdLineSah, $mtdCost, $mtdEarn, $profit, &$lineManHrs,$floorPlanEffData,$reportDate, $costingSah, $mtdCostingSah) {

            $floor_id = $item->first()->first()['hr_floor_id'];
            $line_id = $item->first()->first()['hr_line_id'];
            $snapshotPlanTarget = null;
            $snapshotPlanSah = null;
            $snapshotDayWorkingHrs = null;
            $snapshotTotalManpower = null;
            $snapshotOutputQty = null;
            $snapshotSah = null;
            if (!is_null($currentDateSanpshot)) {
                $currentSnapshotByFloor = $currentDateSanpshot->groupBy('floor_id');

                $snapshotPlanTarget = $currentSnapshotByFloor[$floor_id]->groupBy('line_id')->map(function ($item) {
                    // line wise average
                    return $item->avg('plan_target');
                })->sum(); // sum from floor
                $snapshotPlanSah = $currentSnapshotByFloor[$floor_id]->groupBy('line_id')->map(function ($item) {
                    // line wise average
                    return $item->avg('plan_sah');
                })->sum(); // sum from floor
                $snapshotTotalManpower = $currentSnapshotByFloor[$floor_id]->groupBy('line_id')->map(function ($item) {
                    // dd($item);
                    // line wise average
                    return $item->avg('total_manpower');
                })->sum(); // sum from floor
                // dd($snapshotTotalManpower);
                $snapshotOutputQty = $currentSnapshotByFloor[$floor_id]->sum('output_qty');
                // $snapshotSah = $currentSnapshotByFloor[$floor_id]
                //     ->filter(function ($item) {
                //         return $item->output_qty > 0 && $item->type == 1;
                //     })->sum('day_sah');
                // dump($item->first()->first()['hr_floor_name'] . ' = '.$snapshotSah);

                $currentSnapshotByLine = $currentDateSanpshot->groupBy('line_id');
                $snapshotDayWorkingHrs = isset($currentSnapshotByLine[$line_id]) ? $currentSnapshotByLine[$line_id]->avg('day_working_hour') : 0;
            }

            // $totalManHrsFromSnapshot[$floor_id];
            // dd($totalDaySahFromSnapshot);
            $snapshotSah = !is_null($totalDaySahFromSnapshot) && !empty($totalDaySahFromSnapshot[$floor_id]) && isset($totalDaySahFromSnapshot[$floor_id]->total_day_sah) ? $totalDaySahFromSnapshot[$floor_id]->total_day_sah : null;
            // dd($item->map(function ($_item) { // REPLACE WITH SNAPSHOT [IF ANY]
            //     return $_item->avg('plan_target');
            // })->sum());

            $floorPlanTarget[$floor_id] = !is_null($snapshotPlanTarget) ? $snapshotPlanTarget : $item->map(function ($_item) { // REPLACE WITH SNAPSHOT [IF ANY]
                return $_item->avg('plan_target');
            })->sum();
            // dd($snapshotPlanSah, $item->map(function ($_item) { // REPLACE WITH SNAPSHOT [IF ANY]
            //     return $_item->avg('plan_sah');
            // })->sum());
            $floorPlanSah[$floor_id] = !is_null($snapshotPlanSah) ? $snapshotPlanSah : $item->map(function ($_item) { // REPLACE WITH SNAPSHOT [IF ANY]
                return $_item->avg('plan_sah');
            })->sum();
            $item->map(function ($_item) use (&$dayWorkingHour, $snapshotDayWorkingHrs) { // REPLACE WITH SNAPSHOT [IF ANY]
                $dayWorkingHour[$_item->first()['hr_line_id']] = !is_null($snapshotDayWorkingHrs) ? $snapshotDayWorkingHrs : $_item->avg('day_working_hour');
            });

            if (!isset($floorWiseData[$floor_id])) {
                $floorWiseData[$floor_id] = [];
            }

            $floorWiseData[$floor_id]['floor_id'] = $floor_id;
            $floorWiseData[$floor_id]['serial'] = $item->first()->first()['floor_serial'];

            $floorWiseData[$floor_id]['hr_floor_name'] = $item->first()->first()['hr_floor_name'];

            // REPLACE WITH SNAPSHOT IF ANY
            $floorWiseData[$floor_id]['present_mp'] = !is_null($snapshotTotalManpower) ? $snapshotTotalManpower : $item->map(function ($_item) {
                return $_item->avg('total_man_power');
            })->sum();


            $floorWiseData[$floor_id]['mtd_present_mp'] = $mtdTotalManPower[$floor_id];
            // dd($mtdTotalManPower);

            // dd($currentDateSanpshot);
            if (is_null($currentDateSanpshot)) { // generated
                $floorWiseData[$floor_id]['plan_target'] = $planTargetByFloor[$floor_id];// if present date data is generated
                
                // remove current date snapshot data from it and add current date generated data;
                $mtdPlanTarget[$floor_id] = $mtdPlanTarget[$floor_id] - $floorPlanTarget[$floor_id] + $planTargetByFloor[$floor_id];
            } else { // snapshot
                $floorWiseData[$floor_id]['plan_target'] = $floorPlanTarget[$floor_id]; // if present date data is snapshot
                // dump($floor_id, $planTargetByFloor[$floor_id], $mtdPlanTarget[$floor_id]);
            }

            // REPLACE WITH SNAPSHOT IF ANY
            $floorWiseData[$floor_id]['output_qty'] = !is_null($snapshotOutputQty) ? $snapshotOutputQty : $item->map(function ($_item) {
                return $_item->sum('total_prod_qty');
            })->sum();
            $floorWiseData[$floor_id]['day_dev'] = $floorWiseData[$floor_id]['output_qty'] - $floorWiseData[$floor_id]['plan_target'];
            $floorWiseData[$floor_id]['plan_day_sah'] = $floorPlanSah[$floor_id]; // ALREADY REPLACED EARLIER BY SNAPSHOT [IF ANY]

            // REPLACE WITH SNAPSHOT IF ANY
            $floorWiseData[$floor_id]['day_achieve_sah'] = !is_null($snapshotSah) ? $snapshotSah : $item->map(function ($_item) {
                return $_item->sum('sah');
            })->sum();

            // dd($totalManHrsFromSnapshot);
            $floorWiseData[$floor_id]['total_man_hrs'] = $lineManHrs[$item->first()->first()['hr_floor_id']];
            
            // dd($floorWiseData[$item->first()->first()['hr_floor_id']]);
            $floorWiseData[$floor_id]['total_man_hrs'] = (!is_null($totalManHrsFromSnapshot) && !empty($totalManHrsFromSnapshot[$floor_id]) && isset($totalManHrsFromSnapshot[$floor_id]->total_man_hrs))
                ? $totalManHrsFromSnapshot[$floor_id]->total_man_hrs
                : $floorWiseData[$floor_id]['total_man_hrs'];//$lineManHrs[$floor_id]; // ALREADY REPLACED EARLIER ON PREVIOUS LOOP BY SNAPSHOT [IF ANY]

            $floorWiseData[$floor_id]['day_man_hrs_in_floor'] = $floorWiseData[$floor_id]['present_mp'] > 0 ? round($floorWiseData[$floor_id]['total_man_hrs'] / $floorWiseData[$floor_id]['present_mp'], 2) : 0;

            $floorWiseData[$floor_id]['eff_day'] = $floorWiseData[$floor_id]['total_man_hrs'] > 0 ? round(($floorWiseData[$floor_id]['day_achieve_sah'] / $floorWiseData[$floor_id]['total_man_hrs']) * 100, 2) : 0;

            // $floorWiseData[$floor_id]['monthly_day_working_hour'] = !empty($mtdDayWorkingHours[$floor_id]) ? round($mtdDayWorkingHours[$floor_id], 2) : 0;

            // dd($floorWiseData[$floor_id]['day_man_hrs_in_floor'].'='.$floorWiseData[$floor_id]['monthly_day_working_hour']);

            $floorWiseData[$floor_id]['monthly_plan_target'] = !empty($mtdPlanTarget[$floor_id]) ? round($mtdPlanTarget[$floor_id], 2) : 0;

            $floorWiseData[$floor_id]['monthly_output_qty'] = !empty($mtdOutput[$floor_id]) ? round($mtdOutput[$floor_id], 2) : 0;

            $floorWiseData[$floor_id]['monthly_plan_day_sah'] = !empty($mtdPlanSah[$floor_id]) ? round($mtdPlanSah[$floor_id], 2) : 0;

            $floorWiseData[$floor_id]['monthly_day_achieve_sah'] = !empty($mtdLineSah[$floor_id]) ? round($mtdLineSah[$floor_id], 2) : 0;

            $floorWiseData[$floor_id]['monthly_day_man_hrs'] = !empty($mtdLineManHrs[$floor_id]) ? round($mtdLineManHrs[$floor_id], 2) : 0;



            $floorWiseData[$floor_id]['monthly_day_working_hour'] = $floorWiseData[$floor_id]['mtd_present_mp'] > 0 ? round($floorWiseData[$floor_id]['monthly_day_man_hrs'] / $floorWiseData[$floor_id]['mtd_present_mp'], 2) : 0;

            // dd($mtdEarn[$floor_id]);

            $floorWiseData[$floor_id]['earn_mtd'] = !empty($mtdEarn[$floor_id]) ? round($mtdEarn[$floor_id], 2) : 0;

            $floorWiseData[$floor_id]['cost_mtd'] = !empty($mtdCost[$floor_id]) ? round($mtdCost[$floor_id], 2) : 0;

            $floorWiseData[$floor_id]['pl_mtd'] = $floorWiseData[$floor_id]['earn_mtd'] - $floorWiseData[$floor_id]['cost_mtd'];

            $floorWiseData[$floor_id]['eff_mtd'] = $floorWiseData[$floor_id]['monthly_day_man_hrs'] > 0 ? round($floorWiseData[$floor_id]['monthly_day_achieve_sah'] / $floorWiseData[$floor_id]['monthly_day_man_hrs'] * 100, 2) : 0;


            $floorWiseData[$floor_id]['plan_eff_mtd'] = $floorPlanEffData[$floor_id]['month_eff'] ?? 0;
            $floorWiseData[$floor_id]['plan_eff_day'] = $floorPlanEffData[$floor_id]['day_wise_eff'][$reportDate->toDateString()] ?? 0;

            // dd($costingSah, $floor_id, $costingSah[$floor_id], array_sum($costingSah[$floor_id]), $floorWiseData[$floor_id]['total_man_hrs']);
            $floorWiseData[$floor_id]['mtd_costing_sah'] = $mtdCostingSah[$floor_id];
            $floorWiseData[$floor_id]['costing_eff_mtd'] = $mtdLineManHrs[$floor_id] > 0 ? round(($floorWiseData[$floor_id]['mtd_costing_sah'] / $mtdLineManHrs[$floor_id]) * 100, 2) : 0;
            $floorWiseData[$floor_id]['costing_sah'] = array_sum($costingSah[$floor_id]);
            $floorWiseData[$floor_id]['costing_eff_day'] = (float) $floorWiseData[$floor_id]['total_man_hrs'] > 0 ? round((array_sum($costingSah[$floor_id]) / (float) $floorWiseData[$floor_id]['total_man_hrs']) * 100, 2) : 0;
            // dd($floorWiseData[$floor_id]['costing_eff_day']);
            // dump('day-sah: '.$floorWiseData[$floor_id]['day_achieve_sah'] .'/ total-man-hrs'. $floorWiseData[$floor_id]['total_man_hrs']);
            // dump("mtd-sah: " . $floorWiseData[$floor_id]['monthly_day_achieve_sah'] . '/ mtd-day-man-hrs: ' . $floorWiseData[$floor_id]['monthly_day_man_hrs']);

            // dd('day-eff', $floorWiseData[$floor_id]['eff_day'], 'mtd-eff', $floorWiseData[$floor_id]['eff_mtd']);

            return $item;
        });
        
        $data = [];
        $data['summary'] = [
            'floor_plan_target' => $floorPlanTarget,
            'total_plan_target' => is_null($currentDateSanpshot) ? array_sum($planTargetByFloor->toArray()) : array_sum($floorPlanTarget),
            'floor_plan_sah' => $floorPlanSah,
            'total_plan_sah' => round(array_sum($floorPlanSah), 2),
            // 'line_man_hrs' => collect($lineManHrs)->values()->toArray(),
            'total_day_man_hrs' => collect($lineManHrs)->values()->sum(),
            'mtd_total_day_man_hrs' => collect($mtdLineManHrs)->values()->sum(),

            'plan_target_by_floor' => $planTargetByFloor,
            'plan_target_total' => $planTargetsTotal,
            'current_date_data_mode' => $currentDateSanpshot == null ? 'generated' : 'snapshot',
        ];
        $data['unit_day_man_hrs'] = round(count($dayWorkingHour) > 0 ? array_sum($dayWorkingHour) / count($dayWorkingHour) : 0, 2);
        $data['total_sah_for_efficiency'] = array_sum($lineSah);
        $data['value'] = collect($floorWiseData)->sortBy('serial')->values()->toArray();

        $unitName = '-';
        switch ($fields->unit_id) {
            case '1':
                $unitName = 'MBM';
                break;
            case '2':
                $unitName = 'CEIL';
                break;
            case '3':
                $unitName = 'AQL';
                break;
        }
        // dd(collect($costingSah)->map(function ($item) { return array_sum($item); })->sum(), collect($floorWiseData)->pluck('total_man_hrs')->sum());
        // dd($currentDateSanpshotTotal);
        // $data['snapshot_total'] = $currentDateSanpshotTotal;
        $data['costing_effi_displayable'] = $costingEfficiencyDisplayable;
        $data['snapshot_total'] = ['total_day_man_hrs' => $totalDayManHrs, 'day_sah' => round($totalDaySah, 2), 'line_efficiency' => $totalDayManHrs > 0 ? round(($totalDaySah / $totalDayManHrs) * 100, 2) : 0];
        $data['unit_name'] = $unitName;
        $data['unit_id'] = $fields->unit_id;
        $data['production_date'] = $fields->production_date;
        $data['total_day_plan_target'] = collect($floorWiseData)->sum('plan_target');
        $data['total_day_output'] = collect($floorWiseData)->sum('output_qty');
        $data['total_earn_mtd'] = round(collect($floorWiseData)->sum('earn_mtd'), 2);
        $data['total_cost_mtd'] = round(collect($floorWiseData)->sum('cost_mtd'), 2);
        $data['total_plan_day_eff'] = $lineEffData[$fields->production_date]??0;
        $data['total_plan_month_eff'] = round(collect($lineEffData)->values()->avg(),2);
        $data['total_day_avg_eff'] = collect($floorWiseData)->sum('total_man_hrs') > 0 ? round(collect($floorWiseData)->sum('day_achieve_sah') / collect($floorWiseData)->sum('total_man_hrs') * 100, 2) : 0;
        $data['total_costing_sah'] = collect($costingSah)->map(function ($item) { return array_sum($item); })->sum();
        $data['total_costing_day_eff'] = collect($floorWiseData)->sum('total_man_hrs') > 0 ? round(($data['total_costing_sah'] / collect($floorWiseData)->sum('total_man_hrs')) * 100, 2) : 0;
        $data['total_costing_sah_mtd'] = array_sum($mtdCostingSah);
        // $data['total_costing_month_eff'] = $data['summary']['mtd_total_day_man_hrs'] > 0 ? round(($data['total_costing_sah_mtd'] / $data['summary']['mtd_total_day_man_hrs']) * 100, 2) : 0;
        $data['total_costing_month_eff'] = round(
            safely_division($data['total_costing_sah_mtd'], $data['summary']['mtd_total_day_man_hrs']
            ) * 100, 2);
        $data['bar_chart'] = collect($floorWiseData)->map(function ($item) {
            return [
                'floor' => $item['hr_floor_name'],
                'target' => $item['plan_target'],
                'achieved' => $item['output_qty'],
            ];
        })->values()->toArray();

        return $data;
    }

    public function getTopSheetData(Request $request)
    {
        try {
            if (!$request->has('unit_id') ||
                !is_array($request->unit_id) ||
                count($request->unit_id) === 0) {
                throw new UserDisplayableException("Please specify unit.");
            }

            if (!$request->has('production_date')) {
                throw new UserDisplayableException("Please specify a date.");
            }

            $units = array_diff($request->unit_id, ['8']);

            $data = [];

            foreach ($units as $unitId) {
                $data[$unitId] = $this->_line_target_data_new((object)[
                    'unit_id' => $unitId,
                    'production_date' => $request->production_date,
                ]);
            }

            return response()->json($data, 200);
        } catch (Exception $exception) {
            return response()->json(["message" => $exception->getMessage(), "status" => "error"], 400);
        }

    }
    public function pdfDownload(Request $request)
    {

        // Increase pcre.backtrack_limit dynamically
        ini_set('pcre.backtrack_limit', '2000000'); // Set to 2,000,000 (adjust as needed)
        // dd($request->all());
        if (
            !$request->has('unit_id') ||
            !is_array($request->unit_id) ||
            count($request->unit_id) === 0
        ) {
            throw new UserDisplayableException("Please specify unit.");
        }

        if (!$request->has('production_date')) {
            throw new UserDisplayableException("Please specify a date.");
        }

        $units = array_diff($request->unit_id, ['8']);

        $data = [];
        $productionDate = $request->production_date;

        // $snapshotBase64 = $request->has('snapshot') ? $request->input('snapshot') : null;
        foreach ($units as $key => $unitId) {
            $data[$unitId] = $this->_line_target_data_new((object)[
                'unit_id' => $unitId,
                'production_date' => $productionDate
            ]);
            // dd($this->line_target_data((object)[
            //     'unit_id' => $unitId,
            //     'production_date' => $productionDate
            // ]), $this->_line_target_data_new((object)[
            //     'unit_id' => $unitId,
            //     'production_date' => $productionDate
            // ]));

            // dd($data);

            $data[$unitId]['snapshot'] = $request->snapshot[$key];
        }

        $pdf = PDF::loadView('machine_inventory.top_sheet.pdf', compact('data', 'productionDate'), [], [
                'format' => 'A4-L',
                'defaultFont' => 'sans-serif',
                'margin_left' => 5,   // 5mm left margin
                'margin_right' => 5,  // 5mm right margin
                'margin_top' => 5,    // 5mm top margin
                'margin_bottom' => 5, // 5mm bottom margin
                'author' => 'MBM GROUP', // Update Author
                'subject' => 'Production Efficiency Report', // Update Subject
                'keywords' => 'TOP SHEET, Sewing, Production, Efficiency, Report',
                'creator' => 'MBM GROUP ERP SYSTEM'
            ]);

        return $pdf->download("top-sheet-$request->production_date-".time().".pdf");
    }


    private function production_efficiency($fields)
    {
        $unitMap = [
            1 => 'mbm',
            2 => 'ceil',
            3 => 'aql'
        ];
        $unit = $unitMap[$fields->unit_id] ?? 'mbm';
        $startOfTheMonth = Carbon::parse($fields->production_date)->startOfMonth()->format('Y-m-d');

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
                        DB::raw("JSON_UNQUOTE(JSON_EXTRACT(e.unit_wise_stl_smv, '$.$unit')) as stl_smv"),
                        DB::raw("JSON_UNQUOTE(JSON_EXTRACT(e.unit_wise_production_smv, '$.$unit')) as production_smv"),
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
                    ->whereIn('a.hr_unit_id', $fields->unit_id)
                    ->where('a.production_date', $fields->production_date)
                    ->whereNotIn('a.hr_line_id', [406, 644, 645, 646])
                    // ->orderByRaw('CAST(c.hr_line_name AS UNSIGNED) ASC')
                    ->orderBy('b.serial', 'ASC')
                    ->orderBy('c.serial', 'ASC')
                    ->get();

        $monthly_query = DB::table('pt_sewing_daily_line_targets as a')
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
                                DB::raw("JSON_UNQUOTE(JSON_EXTRACT(e.unit_wise_stl_smv, '$.$unit')) as stl_smv"),
                                DB::raw("JSON_UNQUOTE(JSON_EXTRACT(e.unit_wise_production_smv, '$.$unit')) as production_smv"),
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
                            ->where('a.hr_unit_id', $fields->unit_id)
                            ->whereBetween('a.production_date', [$startOfTheMonth, $fields->production_date])
                            ->whereIn('b.hr_floor_name', $query->pluck('hr_floor_name'))
                            ->whereNotIn('a.hr_line_id', [406, 644, 645, 646])
                            ->orderByRaw('CAST(c.hr_line_name AS UNSIGNED) ASC')
                            ->get();
        $monthly_line_target_data = $monthly_query->groupBy('hr_floor_name');

        $line_target_data = $query->groupBy('hr_floor_name');

        $cpm = DB::table("mbm_ie.ie_unit_cpm")
            ->select("cpm")
            ->where('year_month', Carbon::parse($startOfTheMonth)->format('Y-m'))
            ->where("unit_id", $fields->unit_id)->first();

        $cpm = (float) $cpm->cpm??0;

        // dd($line_target_data);

        $totalSahForEfficiency = 0;
        $dayWorkingHours = [];
        $line_target_data = collect($line_target_data)->map(function ($q) use ($monthly_line_target_data, &$totalSahForEfficiency, &$dayWorkingHours) {
            // FLOOR SCOPE
            $totalManHrsInFloor = 0;
            $totalSahInFloor = 0;
            $totalSahInFloorForEff = 0;



            $lineGrp = $q->groupBy('hr_line_name');
            // dd($lineGrp);
            $q->groupBy('hr_line_name')->map(function($lineItem) use (&$totalManHrsInFloor, &$totalSahInFloor, &$totalSahForEfficiency, &$totalSahInFloorForEff, &$dayWorkingHours) {
                // LINE SCOPE
                if ($lineItem->first()->hr_line_id != '406') {

                    $man_hrs = isset($lineItem[0]->man_hrs) ? unserialize($lineItem[0]->man_hrs) : null;
                    $total_man_power = $lineItem[0]->mo + $lineItem[0]->helper + $lineItem[0]->iron_man;
                    $calcResMin = collect($lineItem[0]->man_hrs)->sum('calcResMin') ?? 0;

                    if($calcResMin == 0 && $lineItem[0]->total_man_hrs > 0){
                        $day_working_hour = isset($total_man_power) && $total_man_power > 0 ? ($lineItem[0]->total_man_hrs / $total_man_power) : 0;
                    } else {
                        $day_working_hour = isset($total_man_power) && $total_man_power > 0 ? ((collect($man_hrs)->sum('calcResMin') / $total_man_power) / 60) : 0;
                    }


                    // DECIMAL to SEXAGESIMAL
                    // $hour_data = explode(".", $day_working_hour) ?? 0;
                    // $day_working_hour = $hour_data[0] . '.' . (int)ceil(($day_working_hour - (int)$hour_data[0]) * 60);

                    $dayWorkingHours[$lineItem[0]->hr_floor_id][$lineItem[0]->hr_line_name] = $day_working_hour; // centicimal value
                    // dd($lineItem[0]->hr_line_name, $day_working_hour);

                    $totalManHrs = $lineItem->first()->total_man_hrs;
                    // $totalManHrs = $day_working_hour;
                    $totalManHrsInFloor += $totalManHrs;

                    $sahInLine = 0;
                    $lineItem->where('d_p_status', 'Out')->groupBy('po_id')->map(function($poItem) use (&$sahInLine, &$totalSahForEfficiency, &$totalSahInFloorForEff) {
                        // PO SCOPE
                        $_item = $poItem->first();
                        $output = is_null($_item->d_p_prod_qty) ? 0 : (float)$_item->d_p_prod_qty;
                        $smv = is_null($_item->production_smv) ? 0 : (float)$_item->production_smv;
                        $sah = ($output * $smv) / 60;

                        $sahInLine += $sah;

                        if ((float)$_item->total_man_hrs > 0) {
                            $totalSahForEfficiency += $sah;
                            $totalSahInFloorForEff += $sah;
                        }
                    });

                    $totalSahInFloor += $sahInLine;
                }
            });
            // $totalHrs = collect($dayWorkingHours['hr_floor_id'])->avg();

            // DECIMAL to SEXAGESIMAL
            // $hour_data = explode(".", $totalHrs) ?? 0;
            // $totalHrs = $hour_data[0] . '.' . (int)ceil(($totalHrs - (int)$hour_data[0]) * 60);
            // dump($totalHrs);
            $d = collect($q[0]);
            // dd($d->toArray()['hr_floor_id']);
            $totalHrs = collect($dayWorkingHours[$d->toArray()['hr_floor_id']])->avg(); // centicimal average

            // // DECIMAL to SEXAGESIMAL
            // $hour_data = explode(".", $totalHrs) ?? 0;
            // $totalHrs = $hour_data[0] . '.' . (int)ceil(($totalHrs - (int)$hour_data[0]) * 60); // sexagesimal value
            // dump($totalHrs);
            // dd($d);
            $d['day_man_hrs_in_floor'] = $totalHrs;
            $d['day_man_hrs'] = $totalManHrsInFloor;
            $d['day_achieve_sah'] = $totalSahInFloor;
            $d['day_achieve_efficiency'] = $d['day_man_hrs'] > 0 ? ($d['day_achieve_sah'] / $d['day_man_hrs']) * 100 : 0;
            // daily Calculation
            $line_item = $q->groupBy('id');
            // dd($line_item);
            $present_mp = 0;
            $man_hrs = 0;
            $plan_target = 0;

            $_man_hrs = 0;
            foreach ($line_item as $_l_item) {
                // dd($l_item[0]->total_man_hrs);
                if ((float)$_l_item[0]->total_man_hrs == 0) {
                    if (!is_null($_l_item[0]->man_hrs)) {
                        $_man_hrs += collect(unserialize($_l_item[0]->man_hrs))->sum('calcResMin');
                    }
                } else {
                    $_man_hrs += (float)$_l_item[0]->total_man_hrs;
                }
            }

            foreach ($line_item as $l_item) {
                $present_mp += $l_item[0]->mo + $l_item[0]->helper + $l_item[0]->iron_man;
                // $man_hrs += isset($l_item[0]->man_hrs) ? collect(unserialize($l_item[0]->man_hrs))->sum('calcResMin') : null;
                $plan_target += $l_item[0]->plan_target;
            }
            $man_hrs = $_man_hrs;
            // dump($_man_hrs);
            unset($_man_hrs);
            $d['present_mp'] = $present_mp;
            $d['day_working_hour'] = isset($d['present_mp']) && $d['present_mp'] > 0 ? (($man_hrs / $d['present_mp']) / 60) : 0;
            // dd($d['day_working_hour']);
            $hour_data = explode(".", $d['day_working_hour']) ?? 0;
            $d['day_working_hour'] = $hour_data[0] . '.' . (int)ceil(($d['day_working_hour'] - $hour_data[0]) * 60);
            $d['plan_target'] = $plan_target;
            $d['output_qty'] = isset($q->groupBy('d_p_status')['Out']) ? $q->groupBy('d_p_status')['Out']->sum('d_p_prod_qty') : 0;
            $d['day_dev'] = ($d['output_qty'] ?? 0) - ($d['plan_target'] ?? 0);

            // $d['day_man_hrs'] =  ($man_hrs  * 60);
            // dump($d['day_man_hrs']);
            $d['without_minute_day_man_hrs'] = $d['day_man_hrs'];
            $day_man_hour_data = explode(".", $d['day_man_hrs']) ?? 0;
            // $d['day_man_hrs'] = $day_man_hour_data[0] . '.' . (int)ceil(($d['day_man_hrs'] - $day_man_hour_data[0]) * 60);


            $style_wise_item = $q->groupBy('stl_id');
            $stl_smv = 0;
            foreach ($style_wise_item as $s_item) {
                $stl_smv += $s_item[0]->stl_smv;
            }
            $d['plan_day_sah'] = ($stl_smv / $style_wise_item->count()) * $plan_target / 60;
            $d['plan_day_sah_count'] = $style_wise_item->count();
            $d['plan_day_sah'] = number_format((float) ($d['plan_day_sah']), 2, '.', '');
            // $d['day_achieve_sah'] = ($production_smv / $style_wise_item->count()) * $d['output_qty'] / 60;
            // $d['day_achieve_sah'] = number_format((float) ($d['day_achieve_sah']), 2, '.', '');



            $d['eff_day'] = $d['without_minute_day_man_hrs'] > 0 ? number_format($totalSahInFloorForEff / $d['without_minute_day_man_hrs'] * 100,2,'.','') : 0;

            //monthly calculation
            $monthly_data = $monthly_line_target_data[$q[0]->hr_floor_name];

            $mtdTotalManHrsInFloor = 0;
            $mtdTotalSahInFloor = 0;
            $monthly_data->groupBy('hr_line_name')->map(function($lineItem) use (&$mtdTotalManHrsInFloor, &$mtdTotalSahInFloor) {
                // LINE SCOPE
                $lineItem->where('hr_line_id', '<>', Line::TC_LINE_ID)
                            ->groupBy('d_prod_date')
                            ->map(function($dateItem) use (&$mtdTotalManHrsInFloor, &$mtdTotalSahInFloor) {
                    // PRODUCTION DATE SCOPE
                    $mtdTotalHrs = $dateItem->first()->total_man_hrs;
                    $mtdTotalManHrsInFloor += $mtdTotalHrs;

                    $mtdSahInLine = 0;
                    $dateItem->where('d_p_status', 'Out')->groupBy('po_id')->map(function($poItem) use (&$mtdSahInLine) {
                        // PO SCOPE
                        $_item = $poItem->first();
                        $output = is_null($_item->d_p_prod_qty) ? 0 : (float) $_item->d_p_prod_qty;
                        $smv = is_null($_item->production_smv) ? 0 : (float)$_item->production_smv;
                        $mtdSah = ($output * $smv) / 60;

                        $mtdSahInLine += $mtdSah;
                    });

                    $mtdTotalSahInFloor += $mtdSahInLine;
                });
            });
            $d['monthly_day_man_hrs'] = $mtdTotalManHrsInFloor;
            $d['monthly_day_achieve_sah'] = $mtdTotalSahInFloor;
            $d['monthly_achieve_efficiency'] = $d['monthly_day_man_hrs'] ? ($d['monthly_day_achieve_sah'] / $d['monthly_day_man_hrs']) * 100 : 0;

            $monthly_line_item = $monthly_data->groupBy('id');
            $monthly_present_mp = 0;
            $monthly_man_hrs = 0;
            $monthly_plan_target = 0;
            foreach ($monthly_line_item as $m_l_item) {
                $monthly_present_mp += $m_l_item[0]->mo + $m_l_item[0]->helper + $m_l_item[0]->iron_man;
                $monthly_man_hrs += isset($m_l_item[0]->man_hrs) ? collect(unserialize($m_l_item[0]->man_hrs))->sum('calcResMin') : null;
                $monthly_plan_target += $m_l_item[0]->plan_target;
            }
            $d['monthly_present_mp'] = $monthly_present_mp;
            $d['monthly_day_working_hour'] = isset($d['monthly_present_mp']) && $d['monthly_present_mp'] > 0 ? (($monthly_man_hrs / $d['monthly_present_mp']) / 60) : 0;
            $monthly_hour_data = explode(".", $d['monthly_day_working_hour']) ?? 0;
            $d['monthly_day_working_hour'] = $monthly_hour_data[0] . '.' . (int)ceil(($d['monthly_day_working_hour'] - $monthly_hour_data[0]) * 60);
            $d['monthly_plan_target'] = $monthly_plan_target;
            $d['monthly_output_qty'] = isset($monthly_data->groupBy('d_p_status')['Out']) ? $monthly_data->groupBy('d_p_status')['Out']->sum('d_p_prod_qty') : 0;
            $d['monthly_dev'] =  ($d['monthly_output_qty'] ?? 0) - ($d['monthly_plan_target'] ?? 0);

            // $d['monthly_day_man_hrs'] =  ($monthly_man_hrs  / 60);
            $d['without_minute_monthly_day_man_hrs'] = $d['monthly_day_man_hrs'];
            $monthly_day_man_hour_data = explode(".", $d['monthly_day_man_hrs']) ?? 0;
            // $d['monthly_day_man_hrs'] = $monthly_day_man_hour_data[0] . '.' . (int)ceil(($d['monthly_day_man_hrs'] - $monthly_day_man_hour_data[0]) * 60);


            $monthly_style_wise_item = $monthly_data->groupBy('stl_id');
            $monthly_stl_smv = 0;
            $monthly_cm = 0;
            $monthly_cpm = 0;
            foreach ($monthly_style_wise_item as $m_s_item) {
                $monthly_stl_smv += $m_s_item[0]->stl_smv;
                $monthly_cm += $m_s_item[0]->cm;
                $monthly_cpm += isset($m_s_item[0]->stl_smv) && $m_s_item[0]->stl_smv != 0 ? $m_s_item[0]->cm / $m_s_item[0]->stl_smv : 0;
            }
            $d['monthly_plan_day_sah'] = ($monthly_stl_smv / $monthly_style_wise_item->count()) * $monthly_plan_target / 60;
            $d['monthly_plan_day_sah'] = number_format((float) ($d['monthly_plan_day_sah']), 2, '.', '');
            // $d['monthly_day_achieve_sah'] = ($monthly_production_smv / $monthly_style_wise_item->count()) * $d['monthly_output_qty'] / 60;
            // $d['monthly_day_achieve_sah'] = number_format((float) ($d['monthly_day_achieve_sah']), 2, '.', '');

            $d['eff_mtd'] = $d['without_minute_monthly_day_man_hrs'] > 0 ? number_format($d['monthly_day_achieve_sah'] / $d['without_minute_monthly_day_man_hrs'] * 100,2,'.','') : 0;

            $d['earn_mtd'] = $d['monthly_output_qty'] * ($monthly_cm / $monthly_style_wise_item->count());
            $d['earn_mtd'] = number_format((float) ($d['earn_mtd']), 2, '.', '');
            $d['cost_mtd'] = $d['without_minute_monthly_day_man_hrs'] * ($monthly_cpm / $monthly_style_wise_item->count()) * 60;
            $d['cost_mtd'] = number_format((float) ($d['cost_mtd']), 2, '.', '');
            $d['pl_mtd'] = $d['earn_mtd'] - $d['cost_mtd'];
            return $d;
        })->values();

        $unitHourAverage = collect($dayWorkingHours)->flatMap(function ($x) {
            return $x;
        })->avg(); // centicimal avarage

        // $hour_data = explode(".", $unitHourAverage) ?? 0;
        // $unitHourAverage = $hour_data[0] . '.' . (int)ceil(($unitHourAverage - (int)$hour_data[0]) * 60); // sexagesimal value
        // dump($unitHourAverage); // sexagesimal value

        $data['unit_day_man_hrs'] = $unitHourAverage;
        $data['total_sah_for_efficienct'] = $totalSahForEfficiency;
        $data['value'] = $line_target_data;
        $data['unit_name'] = isset($fields->unit_id) ? unit_by_id()[$fields->unit_id]['hr_unit_short_name'] : null;
        $data['production_date'] = $fields->production_date;

        $data['total_day_plan_target'] = number_format(collect($line_target_data)->sum('plan_target'),2,'.','');
        $data['total_day_output'] = number_format(collect($line_target_data)->sum('output_qty'),2,'.','');
        $data['total_earn_mtd'] = number_format(collect($line_target_data)->sum('earn_mtd'),2,'.','');
        $data['total_cost_mtd'] = number_format(collect($line_target_data)->sum('cost_mtd'),2,'.','');
        $data['total_day_avg_eff'] = round(collect($line_target_data)->avg('eff_day'));
        $data['bar_chart'] = collect($line_target_data)->map(function($q){
            return [
                'floor'=>$q['hr_floor_name'],
                'target'=>$q['plan_target'],
                'achieved'=>$q['output_qty'],
            ];
        })->values()->all();
        return $data;
    }



    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        //
    }

    public function top_sheet_excel_data($unit_id, $production_date)
    {

        $fields['production_date'] = $production_date;
        $fields['unit_id'] = $unit_id;
        $fields = (object)$fields;
        $data = $this->line_target_data($fields);
        $filename = 'Top_Sheet' . $data['unit_name'] . $production_date;
        $filename .= '.xlsx';

        return Excel::download(new ExportTopSheet($data), $filename);
    }
}
