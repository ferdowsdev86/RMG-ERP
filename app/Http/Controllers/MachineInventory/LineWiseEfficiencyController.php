<?php

namespace App\Http\Controllers\MachineInventory;

use Carbon\Carbon;
use App\Models\Hr\Line;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use Maatwebsite\Excel\Facades\Excel;
use App\Models\MachineInventory\DayEfficiencySnap;
use App\Models\ProductionTracking\Sewing\DailyLineTarget;
use App\Exports\MachineInventory\ExportLineWiseEfficiency;
use App\Http\Resources\MachineInventory\LineWiseEfficiencyResource;

class LineWiseEfficiencyController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response|\Illuminate\Contracts\View\Factory
     */
    public function index()
    {
        $data['units'] = unit_by_id();
        $data['auth_user_unit'] = auth()->user()->employee->as_unit_id ?? null;

        return view('machine_inventory.line_wise_efficiency.index', compact('data'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response|\Illuminate\Http\JsonResponse|\App\Http\Resources\MachineInventory\LineWiseEfficiencyResource
     */
    public function edit($id, Request $request)
    {
        $fields = json_decode($request->fields);

        if (!empty($fields->old)) {
            $data = $this->line_target_data($fields);
        }
        if (DayEfficiencySnap::hasSnapShot((int)$fields->unit_id, Carbon::parse($fields->production_date), (int)$fields->shift_id)) {
            $data = $this->_line_target_data_from_snapshot($fields);
            $mode = 'snapshot';
        } else {
            $data = $this->_line_target_data_new($fields);
            $mode = 'generated';
        }

        return new LineWiseEfficiencyResource($data, $mode);

        // $data = $this->_line_target_data_new($fields);

        // return $data;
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
        $month = date('m',strtotime($startOfTheMonth));
        $year = date('Y',strtotime($startOfTheMonth));

        // Get Planned Line
        $plannedLines = DB::table("line_loading_plan_edge as p")
            ->select('p.line_id')
            ->leftJoin("line_loading_target_edge as t", "t.line_loading_id", "p.id")
            ->where("plan_month_year", $year . '-' . $month)
            ->where("t.plan_date", $fields->production_date)
            ->where("p.unit_id", $fields->unit_id)
            ->get()->pluck("line_id")->unique()->values()->toArray();

        // DB::enableQueryLog();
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
                        'b.serial as floor_serial',
                        'c.serial as line_serial'
                    )

                    ->where('d.mr_operation_type_id', Line::OPR_SEWING)
                    ->where('d.prod_qty', '>', '0')
                    ->where('a.hr_unit_id', $fields->unit_id)
                    ->where('a.production_date', $fields->production_date)
                    ->whereNotIn('a.hr_line_id', [406, 644, 645, 646])
                    // ->where('a.hr_line_id', 444)
                    ->orderBy('b.serial', 'ASC')
                    ->orderBy('c.serial', 'ASC')
                    // ->orderByRaw('CAST(c.hr_line_name AS UNSIGNED) ASC')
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
                                                    // ->where('a.hr_line_id', 444)
                                                    // ->where('a.hr_line_id', 441)
                                                    ->whereIn('a.hr_line_id', $lineMissingInProduction) // Only include missing lines
                                                    ->where('a.production_date', $fields->production_date)
                                                    ->orderBy('b.serial')
                                                    ->orderBy('c.serial')
                                                    ->get();

            // Step 1: Merge both collections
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

            // dump($query);
        }

        
              
        $styleIds = null_clean_array($query->pluck('stl_id')->unique()->toArray());

        $lineNDateWiseSMVs = null;
        // Finding line wise style production smv
        $lineNDateWiseSMVs = DB::table("mbm_ie.ie_style_smv as s")
            ->select("s.stl_id", "s.category", "s.smv", "o.date", "o.line_id", DB::raw("CONCAT_WS('-', s.stl_id, o.line_id) as grp_key"))
            ->leftJoin("mbm_ie.ie_style_operations as o", "o.ie_style_smv_id", "s.id")
            ->whereIn("s.stl_id", $styleIds)
            ->where("o.date", $fields->production_date)
            ->where("s.unit_id", $fields->unit_id)->orderBy('o.date', 'desc')
            ->get()->groupBy("grp_key")->map(function ($item) {
                return $item->keyBy('date');
            });
        // dd($lineNDateWiseSMVs);

        $line_target_data = $query->groupBy(['hr_floor_name', 'hr_line_name']);
        $monthYear = Carbon::parse($fields->production_date)->format('Y-m');
        // $line_loading_plan = DB::table('line_loading_plan_edge')->where('unit_id', $fields->unit_id)->where('plan_month_year', $monthYear)->whereIn('line_id', $query->pluck('hr_line_id')->unique())->get();
        $line_loading_plan = DB::table("line_loading_plan_edge as p")
                                ->select("p.line_id", "p.line", "p.order_no", "p.style_no", "p.po_no", "p.color_name", "p.manpower", "p.plan_eff", "p.cm", "t.plan_date", "t.plan_target")
                                ->leftJoin("line_loading_target_edge as t", "t.line_loading_id", "p.id")
                                ->where("p.unit_id", $fields->unit_id)
                                ->where("p.plan_month_year", $monthYear)
                                ->where('t.plan_date', $fields->production_date)
                                ->whereIn("p.line_id", $query->pluck('hr_line_id')->unique())
                                ->get();
        $line_loading_plan_l_p = $line_loading_plan->groupBy(['line_id', 'po_no']);
        $line_loading_plan_l_o = $line_loading_plan->groupBy(['line_id', 'order_no']);
        $line_loading_plan_l_s = $line_loading_plan->groupBy(['line_id', 'style_no']);

        $totalPlanTarget = [];
        $totalPlanTargetFloor = [];
        $totalSah = [];
        $totalSahFloor = [];
        $totalPlanEffi = [];
        $totalPlanEffiFloor = [];

        $line_target_data = collect($line_target_data)->map(function ($q) use (&$totalPlanEffi, &$totalPlanEffiFloor, &$totalPlanTarget, &$totalPlanTargetFloor, &$totalSahFloor, &$totalSah, $line_loading_plan_l_s, $line_loading_plan_l_p, $line_loading_plan_l_o, $lineNDateWiseSMVs) {
            // FLOOR SCOPE
            $q = collect($q)->map(function ($a) use (&$totalPlanEffi, &$totalPlanEffiFloor, &$totalPlanTarget, &$totalPlanTargetFloor, &$totalSahFloor, &$totalSah, $line_loading_plan_l_s, $line_loading_plan_l_p, $line_loading_plan_l_o, $lineNDateWiseSMVs) {
                // LINE SCOPE
                // dd($a);

                // $a->map(function ($dp) use (&$totalPlanEffi, &$totalPlanEffiFloor, &$totalPlanTarget, &$totalPlanTargetFloor, &$totalSahFloor, &$totalSah, $line_loading_plan_l_s) { // DAILY PROD SCOPE
                //     $planTarget = (!empty($line_loading_plan_l_s[$dp->hr_line_id]) && !empty($line_loading_plan_l_s[$dp->hr_line_id][$dp->stl_no])) 
                //                             ? $line_loading_plan_l_s[$dp->hr_line_id][$dp->stl_no]->sum('plan_target')
                //                             : 0;

                //     if (!isset($totalPlanTargetFloor[$dp->hr_floor_id])) {
                //         $totalPlanTargetFloor[$dp->hr_floor_id] = [];
                //     }
                //     if (!isset($totalPlanTargetFloor[$dp->hr_floor_id][$dp->hr_line_id])) {
                //         $totalPlanTargetFloor[$dp->hr_floor_id][$dp->hr_line_id] = [];
                //         // echo $dp->hr_floor_id.'=='.$dp->hr_line_id.'<br>';
                //     }
                //     if (!isset($totalPlanTargetFloor[$dp->hr_floor_id][$dp->hr_line_id][$dp->stl_no])) {
                //         // echo $dp->hr_floor_id.'=='.$dp->hr_line_id.'=='.$dp->stl_no.'='.$planTarget.'<br>';
                //         $totalPlanTargetFloor[$dp->hr_floor_id][$dp->hr_line_id][$dp->stl_no] = $planTarget;
                //     }
                //     if (!isset($totalPlanTarget[$dp->hr_line_id])) {
                //         $totalPlanTarget[$dp->hr_line_id] = [];
                //     }
                //     if (!isset($totalPlanTarget[$dp->hr_line_id][$dp->stl_no])) {
                //         $totalPlanTarget[$dp->hr_line_id][$dp->stl_no] = $planTarget;
                //     }
                    
                //     $sm = ((float)$dp->production_smv * $planTarget);

                //     if (!isset($totalSahFloor[$dp->hr_floor_id])) {
                //         $totalSahFloor[$dp->hr_floor_id] = [];
                //     }
                //     if (!isset($totalSahFloor[$dp->hr_floor_id][$dp->hr_line_id])) {
                //         $totalSahFloor[$dp->hr_floor_id][$dp->hr_line_id] = [];
                //     }
                //     if (!isset($totalSahFloor[$dp->hr_floor_id][$dp->hr_line_id][$dp->stl_no])) {
                //         $totalSahFloor[$dp->hr_floor_id][$dp->hr_line_id][$dp->stl_no] = $sm;
                //     }

                //     if (!isset($totalSah[$dp->hr_line_id])) {
                //         $totalSah[$dp->hr_line_id] = [];
                //     }

                //     if (!isset($totalSah[$dp->hr_line_id][$dp->stl_no])) {
                //         $totalSah[$dp->hr_line_id][$dp->stl_no] = $sm;
                //     }

                //     // if (!isset($totalPlanEffi[$dp->hr_line_id])) {
                //     //     // dd($dp->number_worker * $dp->hour);
                //     //     $totalPlanEffi[$dp->hr_line_id] = ($dp->number_worker * $dp->hour) > 0 ? (($sm/60) / ($dp->number_worker * $dp->hour)) * 100 : 0;
                //     // }

                //     // if (!isset($totalPlanEffiFloor[$dp->hr_floor_id])) {
                //     //     $totalPlanEffiFloor[$dp->hr_floor_id] = 0;
                //     // }

                //     // if (!isset($totalPlanEffiFloor[$dp->hr_floor_id][$dp->hr_line_id])) {
                //     //     $totalPlanEffiFloor[$dp->hr_floor_id][$dp->hr_line_id] = ($sm / ($dp->number_worker * $dp->hour)) * 100;;
                //     // }

                // });
                

                // if (!isset($totalSah[$a['hr_line_id']])) {
                //     $totalSah[$a['hr_line_id']];
                // }
                // dd($a);
                $d = collect($a[0])->except(['d_p_status', 'd_p_prod_qty']);
                $totalManHrs = $a->first()->total_man_hrs;
                // dd($a);

                $lineEfficiency = 0;
                $actualSah = 0;
                if ($d['hr_line_id'] != '406') {
                    $po_wise_item = $a->where('d_p_status', 'Out')->groupBy('po_id');
                    $po_wise_item->map(function($item) use (&$lineEfficiency, &$actualSah, $lineNDateWiseSMVs) {
                        // dump($item);
                        // PO SCOPE
                        $_item = $item->first();
                        // dd($_item);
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
                        // $smv = is_null($_item->production_smv) ? 0 : (float)$_item->production_smv;
                        $sah = ($output * $smv) / 60;
                        $actualSah += $sah;

                        $totalManHrs = $_item->total_man_hrs;

                        $efficiency = 0;
                        if ($totalManHrs > 0) {
                            $efficiency = number_format(($sah / $totalManHrs) * 100, 2, '.', ',');
                        }
                        $lineEfficiency += $efficiency;
                        // dump("LINE: $_item->hr_line_name PO: $_item->po_no MAN HR: $totalManHrs SMV: $smv OUTPUT: $output SAH: $sah EFFI: $efficiency");
                    });
                }
                // dd($d);

                $d['actual_sah'] = $actualSah;
                $d['efficiency_percentage'] = number_format($lineEfficiency, 2, '.', ',');

                $style_wise_item = $a->groupBy('stl_id');
                $production_smv = 0;
                // $d['efficiency_percentage'] = 0;
                foreach ($style_wise_item as $s_item) {
                    // STYLE SCOPE
                    // if ($totalManHrs > 0) {
                    //     $smv = $s_item[0]->production_smv;
                    //     $sah = $smv * $s_item[0]->d_p_prod_qty / 60;
                    //     $d['efficiency_percentage'] += number_format(($sah / $totalManHrs) * 100, 2, '.', ',');
                    // }

                    // dd(number_format(($sah / $totalManHrs) * 100, 2, '.', ','));
                    if (!is_null($lineNDateWiseSMVs)) {
                        if (isset($lineNDateWiseSMVs[$s_item[0]->stl_id.'-'.$s_item[0]->hr_line_id])) {
                            if (isset($lineNDateWiseSMVs[$s_item[0]->stl_id.'-'.$s_item[0]->hr_line_id][$s_item[0]->production_date])) {
                                $production_smv = $lineNDateWiseSMVs[$s_item[0]->stl_id.'-'.$s_item[0]->hr_line_id][$s_item[0]->production_date]->smv;
                            }

                            if (!isset($lineNDateWiseSMVs[$s_item[0]->stl_id.'-'.$s_item[0]->hr_line_id][$s_item[0]->production_date])) {
                                $closestDateSMV = get_closest_previous_value($lineNDateWiseSMVs[$s_item[0]->stl_id.'-'.$s_item[0]->hr_line_id], $s_item[0]->production_date);
                                if (is_null ($closestDateSMV)) {
                                    $production_smv += $s_item[0]->production_smv;
                                } else {
                                    $production_smv += $closestDateSMV->smv;
                                }
                            }
                        }

                        if (!isset($lineNDateWiseSMVs[$s_item[0]->stl_id.'-'.$s_item[0]->hr_line_id])) {
                            $production_smv += $s_item[0]->production_smv;
                        }
                    } else {
                        $production_smv += $s_item[0]->production_smv;
                    }
                }
                // dd($lineWiseEfficiency);
                // dd($style_wise_item->flatten(1)->where('production_smv', '>', 0)->groupBy('stl_id')->count());
                $d['production_smv'] = $style_wise_item->flatten(1)->where('production_smv', '>', 0)->groupBy('stl_id')->count() > 0 ? $production_smv / $style_wise_item->flatten(1)->where('production_smv', '>', 0)->groupBy('stl_id')->count() : 0;
                
                $status_wise_out_qty = $a->groupBy('d_p_status');
                $d['output_qty'] = isset($status_wise_out_qty['Out']) ? $status_wise_out_qty['Out']->sum('d_p_prod_qty') : null;

                $po_data = $a->groupBy('po_id');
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

                $line_data = $a->groupBy('id');
                $calcResMin = 0;
                foreach ($line_data as $l_data) {
                    $calcResMin += isset($l_data[0]->man_hrs) ? collect(unserialize($l_data[0]->man_hrs))->sum('calcResMin') : 0;
                }

                if (!is_null($d['man_hrs'])) {
                    $d['man_hrs'] = unserialize($d['man_hrs']);
                }

                // if ($calcResMin == 0 && $d['total_man_hrs'] > 0) {

                //     $d['efficiency_percentage'] = (((float)$d['output_qty'] * (float)$d['production_smv'] / 60) / (float)$d['total_man_hrs']) * 100?? 0;
                // } else {
                //     $d['efficiency_percentage'] = (collect($d['man_hrs'])->sum('calcResMin') / 60) != 0 ? ((($d['output_qty'] * $d['production_smv']) / 60) / (collect($d['man_hrs'])->sum('calcResMin') / 60)) * 100 : 0;
                // }

                // $d['efficiency_percentage'] = number_format((float) ($d['efficiency_percentage']), 2, '.', '');

                return $d;
            })->values();
            return $q;
        })->values();

        // dd($totalPlanEffi);

        // dump($totalPlanTarget);
        // $totalPlanTarget = collect($totalPlanTarget)->map(function ($q) {
        //     return array_sum($q);
        // });
        // // dump($totalPlanTarget);
        // // dump($totalPlanTargetFloor);

        // $totalPlanTargetFloor = collect($totalPlanTargetFloor)->map(function($q) {
        //     return collect($q)->map(function ($_q) {
        //         return array_sum($_q);
        //     })->sum();
        // });
        // // dd($totalPlanTargetFloor);

        // $totalSahFloor = collect($totalSahFloor)->map(function ($q) {
        //     return round(collect($q)->map(function ($_q) {
        //         return array_sum($_q) / 60;
        //     })->sum(), 2);
        // });
        // // dd($totalSahFloor);

        // $totalSah = collect($totalSah)->map(function ($q) {
        //     return round(array_sum($q) / 60, 2);
        // });

        // dd($totalSah);
        // $data['summary'] = [
        //     'line_plan_target' => $totalPlanTarget,
        //     'floor_plan_target' => $totalPlanTargetFloor,
        //     'total_plan_target' => $totalPlanTarget->sum(),
        //     'line_sah' => $totalSah,
        //     'floor_sah' => $totalSahFloor,
        //     'total_sah' => round($totalSah->sum(), 2),
        // ];
        // dd($line_target_data);
        $data['value'] = $line_target_data;
        $data['unit_name'] = isset($fields->unit_id) ? unit_by_id()[$fields->unit_id]['hr_unit_short_name'] : null;
        $data['production_date'] = $fields->production_date;

        return $data;
    }

    private function _line_target_data_new($fields)
    {
        $reportDate = Carbon::parse($fields->production_date);
        $startDate = $reportDate->copy()->startOfMonth()->toDateString();
        $endDate = $reportDate->toDateString();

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

        $params['unit'] = [$fields->unit_id];
        $planDateUnit = [];
        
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
            // dump($productionData);
        // dd(collect($productionData)->sum('total_prod_qty'),collect($productionData)->where('status', 'Out')->pluck('total_prod_qty', 'dp_id'));
        $grpKeys = $productionData->pluck('grp_key')->toArray();

        $productionByLine = $productionData->groupBy("hr_line_id")->map(function ($item) {
            return $item->sum('total_prod_qty');
        });//->sum('total_prod_qty');

        // introduce smv check from ie smv database
        $styleIds = null_clean_array($productionData->pluck('stl_id')->unique()->toArray());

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
                "),
                DB::raw("
                    (
                        (CASE 
                            WHEN {$fields->shift_id} = 1 THEN t.plan_efficiency
                            ELSE t.night_plan_efficiency
                        END) / 100.0
                    ) * (
                        (CASE 
                            WHEN {$fields->shift_id} = 1 THEN p.man_power
                            ELSE p.night_man_power
                        END) *
                        (CASE 
                            WHEN {$fields->shift_id} = 1 THEN t.target_hour
                            ELSE t.night_target_hour
                        END)
                    ) as plan_sah
                ")
            )
            ->leftJoin("line_loading_hour_target_edge AS t", "t.line_loading_hour_plan_id", "p.id")
            ->where("p.unit_id", $fields->unit_id)
            ->where("p.plan_month_year", Carbon::parse($fields->production_date)->format('Y-m'))
            ->where("p.opr_id", Line::OPR_SEWING)
            ->where("t.plan_date", $fields->production_date)
            ->when($fields->shift_id == 1, function ($q) {
                $q->where('t.plan_efficiency', '!=', 0);
            })
            ->when($fields->shift_id == 2, function ($q) {
                $q->where('t.night_plan_efficiency', '!=', 0);
            })
            ->groupBy("p.line_id", "t.plan_date")
            ->get()
            ->keyBy('line_id');

        // dd($planEfficiencyWithManPower);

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
        $output = [];
        $planEffByFloor = [];
        if(isset($fields->floor_id) && !empty($fields->floor_id))
        {
           $productionData = $productionData->where('hr_floor_id',$fields->floor_id);
        }
        $x = $productionData->map(function ($item) use (&$lineSah, &$output, $lineNDateWiseSMVs, $fields, &$costingSah, &$planEffByFloor, $line_loading_plan, $planEfficiencyWithManPower) {
            if (!isset($planEffByFloor[$item->hr_floor_id])) {
                $planEffByFloor[$item->hr_floor_id] = [];
            }

            if (!isset($planEffByFloor[$item->hr_floor_id][$item->hr_line_id])) {
                $planEffByFloor[$item->hr_floor_id][$item->hr_line_id] = !empty($planEfficiencyWithManPower[$item->hr_line_id]) ? $planEfficiencyWithManPower[$item->hr_line_id]->plan_eff : 0;
            }

            // Working with line OUTPUT
            if (!isset($output[$item->hr_line_id])) {
                $output[$item->hr_line_id] = 0;
            }
            $output[$item->hr_line_id] += $item->total_prod_qty;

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

            // Working with line SAH
            if (!isset($lineSah[$item->hr_line_id])) {
                $lineSah[$item->hr_line_id] = 0;
            }
            $lineSah[$item->hr_line_id] += $item->sah;

            // Working with line SAH
            if (!isset($costingSah[$item->hr_line_id])) {
                $costingSah[$item->hr_line_id] = 0;
            }
            $costingSah[$item->hr_line_id] += $item->stl_smv * $item->total_prod_qty > 0 ? ($item->stl_smv * $item->total_prod_qty) / 60 : 0;

            return $item;
        })->groupBy(['hr_floor_id', 'hr_line_id']);

        $planEffByFloor = collect($planEffByFloor)->map(function ($item) {
            return round(collect($item)->avg(), 2);
        })->toArray();

        $returnableData = [];

        $x->map(function ($item) use (&$returnableData, $line_loading_plan, $lineSah, $output, $costingSah, $planEfficiencyWithManPower) {

            
            $item->map(function ($_item) use (&$returnableData, $line_loading_plan, $lineSah, $output, $costingSah, $planEfficiencyWithManPower) {
                $x = $_item->first();

                if (!isset($returnableData[$x->hr_floor_id])) {
                    $returnableData[$x->hr_floor_id] = [];
                }
                // dump($x);

                $x->plan_eff = isset($planEfficiencyWithManPower[$x->hr_line_id]) ? 
                                                                                    round($planEfficiencyWithManPower[$x->hr_line_id]->plan_eff, 2) : 
                                                                                    0;

                $x->number_worker = isset($planEfficiencyWithManPower[$x->hr_line_id]) ? $planEfficiencyWithManPower[$x->hr_line_id]->man_power : 0;
                $x->plan_hour = isset($planEfficiencyWithManPower[$x->hr_line_id]) ? $planEfficiencyWithManPower[$x->hr_line_id]->target_hour : 0;

                if (!isset($returnableData[$x->hr_floor_id][$x->hr_line_id])) {
                    
                    $returnableData[$x->hr_floor_id][$x->hr_line_id] = [
                        'hr_line_name' => $x->hr_line_name,
                        'hr_floor_name' => $x->hr_floor_name,
                        'plan_man_hrs' => isset($planEfficiencyWithManPower[$x->hr_line_id]) && isset($planEfficiencyWithManPower[$x->hr_line_id]->working_hour) ? $planEfficiencyWithManPower[$x->hr_line_id]->working_hour : 0,
                        'total_man_hrs' => $x->total_man_hrs,
                        'plan_target' => $x->plan_target,
                    ];

                    $returnableData[$x->hr_floor_id][$x->hr_line_id]['plan_eff'] = $x->plan_eff;

                    // $x->number_worker = isset($planEfficiencyWithManPower[$x->hr_line_id]) ? $planEfficiencyWithManPower[$x->hr_line_id]->man_power : 0;
                    // $x->plan_hour = isset($planEfficiencyWithManPower[$x->hr_line_id]) ? $planEfficiencyWithManPower[$x->hr_line_id]->target_hour : 0;

                    $returnableData[$x->hr_floor_id][$x->hr_line_id]['plan_sah'] = $returnableData[$x->hr_floor_id][$x->hr_line_id]['plan_eff'] > 0 
                        ? round(($returnableData[$x->hr_floor_id][$x->hr_line_id]['plan_eff'] / 100) * ($x->number_worker * $x->plan_hour), 2) 
                        : 0;
                }

                if (!isset($returnableData[$x->hr_floor_id][$x->hr_line_id]['sah'])) {
                    $returnableData[$x->hr_floor_id][$x->hr_line_id]['sah'] = $lineSah[$x->hr_line_id];
                }

                if (!isset($returnableData[$x->hr_floor_id][$x->hr_line_id]['costing_sah'])) {
                    $returnableData[$x->hr_floor_id][$x->hr_line_id]['costing_sah'] = $costingSah[$x->hr_line_id];
                }

                // $returnableData[$x->hr_floor_id][$x->hr_line_id]['sah'] += $x->sah;
                
                if (!isset($returnableData[$x->hr_floor_id][$x->hr_line_id]['output_qty'])) {
                    $returnableData[$x->hr_floor_id][$x->hr_line_id]['output_qty'] =$output[$x->hr_line_id];
                }
                
                $returnableData[$x->hr_floor_id][$x->hr_line_id]['hr_floor_id'] = $x->hr_floor_id;

                $returnableData[$x->hr_floor_id][$x->hr_line_id]['hr_line_id'] = $x->hr_line_id;
            });
        });
        $returnableData = collect($returnableData)->map(function ($item) {
            return collect($item)->map(function($_item) {
                $_item['efficiency_percentage'] = $_item['total_man_hrs'] > 0 ? ($_item['sah'] / $_item['total_man_hrs']) * 100 : 0;
                return collect($_item);
            })->values();
        })->values();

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

        // dd($planEffByFloor);
        return [
            'value' => $returnableData,
            'unit_name' => $unitName,
            'summary' => [
                'plan_efficiency' => round($planEfficiencyWithManPower->avg('plan_eff'), 2),
                'plan_efficiency_by_floor' => collect($planEffByFloor),
                'total_plan_target' => $planTargetsTotal,
                'plan_target_by_line' => $planTargetsByLine,
                'plan_target_by_floor' => $planTargetByFloor,

                // 'plan_target_line_wise' => $line_loading_plan
                // 'plan_efficiency_by_floor_in_json' => json_encode($planEffByFloor),
            ],
            'production_date' => $fields->production_date,
        ];
    }

    private function _line_target_data_from_snapshot($fields)
    {
        $data = DayEfficiencySnap::getSnapShotWithDetails((int)$fields->unit_id, Carbon::parse($fields->production_date), $fields->shift_id);
        $detailsData = $data->details->where('type', 1);
        $returningData = [];
        $planEffByFloor = [];
        // dd($detailsData->groupBy(['floor_id', 'line_id']));
        $detailsData->groupBy(['floor_id', 'line_id'])->map(function ($item, $key) use (&$returningData, &$planEffByFloor) { // floor scope
            // dump($key);
            // dd($item->first()->first()->first());
            $returningData[$key] = [];
            $planEffByFloor[$key] = [];
            $item->map(function ($_item, $_key) use (&$returningData, &$planEffByFloor, $key) {
                $planEffByFloor[$key][$_key] = $_item->first()->plan_target_efficiency;
                $returningData[$key][$_key] = [
                    'hr_line_name' => $_item->first()->line_name,
                    'hr_floor_name' => $_item->first()->floor_name,
                    'plan_man_hrs' => $_item->first()->plan_man_hour,
                    'total_man_hrs' => $_item->first()->total_day_man_hrs,
                    'plan_target' => $_item->first()->plan_target,
                    'plan_eff' => $_item->first()->plan_target_efficiency,
                    'plan_sah' => $_item->first()->plan_sah,
                    'sah' => $_item->filter(function ($__item) {
                        return $__item->output_qty > 0;
                    })->sum('day_sah'),
                    'costing_sah' => $_item->first()->costing_sah,
                    'output_qty' => $_item->sum('output_qty'),
                    // 'costing_smv' => $_item->where('output_qty', '>', 0)->avg('costing_smv'),
                    'hr_floor_id' => $_item->first()->floor_id,
                    'hr_line_id' => $_item->first()->line_id,
                    'efficiency_percentage' => $_item->first()->line_efficiency,
                ];
                // dd($_item);
            });
        });
        // dd($planEffByFloor);

        $responseData = [];
        // $responseData['value'] = collect($returningData->map(function ($item) {
        //     return collect($item)->values()->toArray();
        // }))->values()->toArray();
        $responseData['value'] = collect($returningData)
            ->map(function ($item) {
                return array_values((array) $item);
            })
            ->values()
            ->toArray();

        switch ((int)$fields->unit_id) {
            case 1: 
                $responseData['unit_name'] = 'MBM';
                break;
            case 2: 
                $responseData['unit_name'] = 'CEIL';
                break;
            case 3: 
                $responseData['unit_name'] = 'AQL';
                break;
        }

        $responseData['summary'] = [
            'plan_efficiency' => $data->details->where('type', 2)->first()->plan_target_efficiency,
            'plan_efficiency_by_floor' => collect($planEffByFloor)->map(function ($item) {
                $values = array_map('floatval', $item);
                $average = count($values) > 0 ? array_sum($values) / count($values) : 0;

                return number_format($average, 2);
            })
        ];

        $responseData['production_date'] = $fields->production_date;

        // dd($returningData);
        return $responseData;
    }

    public function line_wise_efficiency_excel_data($unit_id, $production_date)
    {

        $fields['production_date'] = $production_date;
        $fields['unit_id'] = $unit_id;
        $fields = (object)$fields;
        $data = $this->line_target_data($fields);
        $filename = 'Line_Wise_Efficiency' . $data['unit_name'] . $production_date;
        $filename .= '.xlsx';

        return Excel::download(new ExportLineWiseEfficiency($data), $filename);
    }
}
