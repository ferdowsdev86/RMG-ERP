<?php

namespace App\Http\Controllers\MachineInventory;

use App\Exceptions\UserDisplayableException;
use Carbon\Carbon;
use App\Models\Hr\Line;
use App\Models\Hr\Unit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Http\Resources\Json\JsonResource;
use App\Exports\MachineInventory\ExportLineWiseEfficiency;
use App\Exports\MachineInventory\ExportLineEfficiencyAnalysis;
use App\Models\MachineInventory\DayEfficiencySnap;

class LineEfficiencyAnalysis extends Controller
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

        return view('machine_inventory.line_efficiency_analysis.index', compact('data'));
    }

    public function getLines($unit)
    {
        $lines = DB::table("hr_line")->select("hr_line_id as value", "hr_line_name as label")->where("hr_line_unit_id", $unit)->where('opr_id', Line::OPR_SEWING)->get()->toArray();

        return response()->json($lines);
    }

    public function getData(Request $request)
    {
        $fields = collect(json_decode($request->fields))->toArray();

        return $this->_line_target_data_new($fields);
    }

    public function line_wise_efficiency_excel_data($unit, $line, $start_date, $end_date)
    {
        $fields['start_date'] = $start_date;
        $fields['end_date'] = $end_date;
        $fields['unit_id'] = $unit;
        $fields['line_id'] = $line;
        
        $data = $this->line_target_data($fields);
        $filename = 'Line_Wise_Efficiency' . $data['unit_name'] . '-from-' . $start_date . '-to-' . $end_date;
        $filename .= '.xlsx';
        
        return Excel::download(new ExportLineEfficiencyAnalysis($data), $filename);
    }

    private function line_target_data($fields)
    {
        $unitMap = [
            1 => 'mbm',
            2 => 'ceil',
            3 => 'aql'
        ];
        $unit = $unitMap[$fields['unit_id']] ?? 'mbm';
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
                        DB::raw("JSON_UNQUOTE(JSON_EXTRACT(e.unit_wise_production_smv, '$.$unit')) AS production_smv"),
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
                    ->where('a.hr_unit_id', $fields['unit_id'])
                    ->where('c.hr_line_id', $fields['line_id'])
                    ->whereBetween('a.production_date', [$fields['start_date'], $fields['end_date']])
                    ->orderBy('c.serial', 'ASC')
                    // ->orderByRaw('CAST(c.hr_line_name AS UNSIGNED) ASC')
                    ->get();

        $styleIds = null_clean_array($query->pluck('stl_id')->unique()->toArray());

        $lineNDateWiseSMVs = null;
        // Finding line wise style production smv
        $lineNDateWiseSMVs = DB::table("mbm_ie.ie_style_smv as s")
            ->select("s.stl_id", "s.category", "s.smv", "o.date", "o.line_id", DB::raw("CONCAT_WS('-', s.stl_id, o.line_id) as grp_key"))
            ->leftJoin("mbm_ie.ie_style_operations as o", "o.ie_style_smv_id", "s.id")
            ->whereIn("s.stl_id", $styleIds)
            ->whereBetween("o.date", [$fields['start_date'], $fields['end_date']])
            ->where("s.unit_id", $fields['unit_id'])->orderBy('o.date', 'desc')
            ->get()->groupBy("grp_key")->map(function ($item) {
                return $item->keyBy('date');
            });
            
        $line_target_data = $query->groupBy(['hr_floor_name', 'hr_line_name']);

        $line_target_data_2 = $query->groupBy('d_prod_date');

        $monthYear = Carbon::parse($fields['start_date'])->format('Y-m');
        $line_loading_plan = DB::table('line_loading_plan_edge')->where('unit_id', $fields['unit_id'])->where('plan_month_year', $monthYear)->whereIn('line_id', $query->pluck('hr_line_id')->unique())->get();
        $line_loading_plan_l_p = $line_loading_plan->groupBy(['line_id', 'po_no']);
        $line_loading_plan_l_o = $line_loading_plan->groupBy(['line_id', 'order_no']);

        $line_target_data_2 = collect($line_target_data_2)->map(function ($q) use ($line_loading_plan_l_p, $line_loading_plan_l_o, $lineNDateWiseSMVs) {
            $d = collect($q[0])->except(['d_p_status', 'd_p_prod_qty']);
            // dd($d['total_man_hrs']);
            $d['man_hrs'] = $d['total_man_hrs'];

            $sahInLine = 0;
            $q->where('d_p_status', 'Out')->groupBy('po_id')->map(function($poItem) use (&$sahInLine, $lineNDateWiseSMVs) {
                $_item = $poItem->first();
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
                
                $sah = ($output * $smv) / 60;

                $sahInLine += $sah;
            });

            $d['achieve_sah'] = $sahInLine;
            $d['efficiency_percentage'] = $d['man_hrs'] > 0 ? ($d['achieve_sah'] / $d['man_hrs']) * 100 : 0;

            $style_wise_item = $q->groupBy('stl_id');
            $production_smv = 0;
            foreach ($style_wise_item as $s_item) {
                if (!is_null($lineNDateWiseSMVs)) {
                    if (isset($lineNDateWiseSMVs[$s_item[0]->stl_id.'-'.$s_item[0]->hr_line_id])) {
                        if (isset($lineNDateWiseSMVs[$s_item[0]->stl_id.'-'.$s_item[0]->hr_line_id][$s_item[0]->production_date])) {
                            $production_smv += $lineNDateWiseSMVs[$s_item[0]->stl_id.'-'.$s_item[0]->hr_line_id][$s_item[0]->production_date]->smv;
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
                        $production_smv += is_null($s_item[0]->production_smv) ? 0 : (float)$s_item[0]->production_smv;
                    }
                } else {
                    $production_smv += $s_item[0]->production_smv;
                }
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

            // if ($calcResMin == 0 && $d['total_man_hrs'] > 0) {
                    
            //     $d['efficiency_percentage'] = (((float)$d['output_qty'] * (float)$d['production_smv'] / 60) / (float)$d['total_man_hrs']) * 100?? 0;
            // } else {
            //     $d['efficiency_percentage'] = (collect($d['man_hrs'])->sum('calcResMin') / 60) != 0 ? ((($d['output_qty'] * $d['production_smv']) / 60) / (collect($d['man_hrs'])->sum('calcResMin') / 60)) * 100 : 0;
            // }

            // // $d['efficiency_percentage'] = ($calcResMin / 60) != 0 ? ((($d['output_qty'] * $d['production_smv']) / 60) / ($calcResMin / 60)) * 100 : 0;
            // $d['efficiency_percentage'] = number_format((float) ($d['efficiency_percentage']), 2, '.', '');


            return $d;

        })->values();

        // $line_target_data = collect($line_target_data)->map(function ($q) use ($line_loading_plan_l_p, $line_loading_plan_l_o) {
        //     $q = collect($q)->map(function ($a) use ($line_loading_plan_l_p, $line_loading_plan_l_o) {
        //         $d = collect($a[0])->except(['d_p_status', 'd_p_prod_qty']);

        //         $style_wise_item = $a->groupBy('stl_id');
        //         $production_smv = 0;
        //         foreach ($style_wise_item as $s_item) {
        //             $production_smv += $s_item[0]->production_smv;
        //         }
        //         $d['production_smv'] = $production_smv / $style_wise_item->count() ?? 0;
        //         $status_wise_out_qty = $a->groupBy('d_p_status');
        //         $d['output_qty'] = isset($status_wise_out_qty['Out']) ? $status_wise_out_qty['Out']->sum('d_p_prod_qty') : null;

        //         $po_data = $a->groupBy('po_id');
        //         $plan_target_efficiency = 0;
        //         foreach ($po_data as $po) {
        //             if (isset($po[0]->po_id) && $po[0]->po_id != '') {
        //                 $line_loading_plan_data = $line_loading_plan_l_p[$po[0]->hr_line_id][$po[0]->po_no] ?? null;
        //                 if ($line_loading_plan_data == null) {
        //                     $line_loading_plan_data = $line_loading_plan_l_o[$po[0]->hr_line_id][$po[0]->order_code] ?? null;
        //                 }
        //             } else {
        //                 $line_loading_plan_data = $line_loading_plan_l_o[$po[0]->hr_line_id][$po[0]->order_code] ?? null;
        //             }
        //             $plan_target_efficiency += isset($line_loading_plan_data) ? $line_loading_plan_data->first()->plan_eff : 0;
        //         }

        //         $d['plan_target_efficiency'] = number_format((float) ($plan_target_efficiency / $po_data->count()), 2, '.', '');

        //         $line_data = $a->groupBy('id');
        //         $calcResMin = 0;
        //         foreach ($line_data as $l_data) {
        //             $calcResMin += isset($l_data[0]->man_hrs) ? collect(unserialize($l_data[0]->man_hrs))->sum('calcResMin') : 0;
        //         }
        //         // if ($d['hr_line_name'] == '21') {
        //         //     // dd($d);
        //         //     dd((float)$d['output_qty'], (float)$d['production_smv'], (float)$d['total_man_hrs']);
        //         // }

        //         if ($calcResMin == 0 && $d['total_man_hrs'] > 0) {
                    
        //             $d['efficiency_percentage'] = (((float)$d['output_qty'] * (float)$d['production_smv'] / 60) / (float)$d['total_man_hrs']) * 100?? 0;
        //         } else {
        //             $d['efficiency_percentage'] = (collect($d['man_hrs'])->sum('calcResMin') / 60) != 0 ? ((($d['output_qty'] * $d['production_smv']) / 60) / (collect($d['man_hrs'])->sum('calcResMin') / 60)) * 100 : 0;
        //         }

        //         // $d['efficiency_percentage'] = ($calcResMin / 60) != 0 ? ((($d['output_qty'] * $d['production_smv']) / 60) / ($calcResMin / 60)) * 100 : 0;
        //         $d['efficiency_percentage'] = number_format((float) ($d['efficiency_percentage']), 2, '.', '');


        //         return $d;
        //     })->values();
        //     return $q;
        // })->values();
        $data['value'] = $line_target_data_2;
        $data['unit_name'] = isset($fields['unit_id']) ? unit_by_id()[$fields['unit_id']]['hr_unit_short_name'] : null;
        $data['start_date'] = $fields['start_date'];
        $data['end_date'] = $fields['end_date'];

        return $data;
    }

    private function _line_target_data_new($fields)
    {
        $endDate = $fields['end_date'];

        if(!isset($fields['start'])) {
            $startDate = Carbon::parse($fields['end_date'])->startOfMonth()->toDateString();
        } else {
            $startDate = $fields['start_date'];
        }

        $smvJsonKeys = [1 => '$.mbm', 2 => '$.ceil', 3 => '$.aql'];
        $smvProdCase = collect($smvJsonKeys)->map(function ($key, $unit) {
            return "WHEN $unit THEN COALESCE(CAST(JSON_UNQUOTE(JSON_EXTRACT(s.unit_wise_production_smv, '$key')) AS DECIMAL(10,2)), 0)";
        })->implode(' ') . ' ELSE 0 END';
        $smvProdCaseSql = "CASE d.prod_unit_id $smvProdCase";
        $smvStlCase = collect($smvJsonKeys)->map(function ($key, $unit) {
            return "WHEN $unit THEN COALESCE(CAST(JSON_UNQUOTE(JSON_EXTRACT(s.unit_wise_stl_smv, '$key')) AS DECIMAL(10,2)), 0)";
        })->implode(' ') . ' ELSE 0 END';
        $smvStlCaseSql = "CASE d.prod_unit_id $smvStlCase";

        $params['unit'] = [$fields['unit_id']];
        $planDateUnit = [];

        // gather snapshot data
        $snapshotData = DayEfficiencySnap::getSnapShotWithDetailsByDateRange((int) $fields['unit_id'], [$startDate, $endDate], (int) $fields['shift_id'], $fields['line_id'])->keyBy('report_date');
        
        // prepare the snapshot data
        $sData = [];
        $snapshotData->map(function ($item, $key) use (&$sData) {
            // $key is date
            $detailsData = $item->details;
            $sData[$key] = [];

            $detailsData->groupBy('line_id')->map(function ($_item, $_key) use (&$sData, $key, $item) { // floor scope
                // dd($item);
                $sData[$key] = [
                    'hr_line_name' => $_item->first()->line_name,
                    'hr_floor_name' => $_item->first()->floor_name,
                    'plan_man_hrs' => $_item->first()->plan_man_hour,
                    'total_man_hrs' => $_item->first()->total_day_man_hrs,
                    'plan_target' => $_item->first()->plan_target,
                    'plan_eff' => $_item->first()->plan_target_efficiency,
                    'plan_sah' => $_item->first()->plan_sah,
                    'sah' => round($_item->filter(function ($__item) {
                        return $__item->output_qty > 0;
                    })->sum('day_sah'), 2),
                    'costing_sah' => $_item->first()->costing_sah,
                    'output_qty' => $_item->sum('output_qty'),
                    'hr_floor_id' => $_item->first()->floor_id,
                    'hr_line_id' => $_item->first()->line_id,
                    'efficiency_percentage' => $_item->first()->line_efficiency,
                    'production_date' => $key,
                    'mode' => 'snapshot',
                    'meta' => $item->saved_by . ' @ ' . $item->saved_at,
                ];
                
            });
        });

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
                DB::raw("SUM(CASE WHEN a.shift = " . $fields['shift_id'] . " AND d.status = 'Out' THEN d.prod_qty ELSE 0 END) as total_prod_qty"),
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
                DB::raw("CONCAT_WS('-', l.hr_line_id, d.po_id) as grp_key"),
                DB::raw("'generated' as mode"),
            )
            ->where('a.shift', $fields['shift_id'])
            ->where('a.opr_id', Line::OPR_SEWING)
            // ->where('d.status', 'Out')
            ->whereBetween('a.production_date', [$startDate, $endDate])
            ->where('a.hr_unit_id', $fields['unit_id'])
            // ->where('a.production_date', $endDate)
            ->where('a.hr_line_id', $fields['line_id'])
            // ->where('l.hr_line_name', '1')
            // ->whereIn('a.hr_unit_id', [2])
            ->where('a.hour', '>', 0)
            ->whereNotIn('a.hr_line_id', [406, 644, 645, 646])
            ->groupBy('a.id', 'a.hr_unit_id', 'a.production_date', 'a.total_man_hrs', 'a.number_worker', 'd.id')
            ->orderBy("f.serial", "ASC")
            ->orderBy("l.serial", "ASC")
            ->get();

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
            ->where("o.date", "<=", $endDate)
            ->where("s.unit_id", $fields['unit_id'])->orderBy('o.date', 'desc')
            ->get()->groupBy("grp_key")->map(function ($item) {
                return $item->keyBy('date');
            });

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
                                                // DB::raw("SUM(t.plan_target) as plan_target")
                                                )
                                ->leftJoin("line_loading_target_edge as t", "t.line_loading_id", "p.id")
                                ->where("p.unit_id", $fields['unit_id'])
                                ->where("p.plan_month_year", Carbon::parse($startDate)->format('Y-m'))
                                ->whereBetween('t.plan_date', [$startDate, $endDate])
                                ->where("p.line_id", $fields['line_id'])
                                ->where("p.shift_id", $fields['shift_id'])
                                ->groupBy('plan_date', 'line_id')
                                ->get()->keyBy('plan_date');

        // plan manpower, plan hour, plan man hours and plan efficiencies are used from the folowing query
        $planEfficiencyWithManPower = DB::table("line_loading_hour_plan_edge AS p")
            ->select(
                "p.line_id",
                "t.plan_date",
                DB::raw("
                    CASE 
                        WHEN {$fields['shift_id']} = 1 THEN t.plan_efficiency
                        ELSE t.night_plan_efficiency
                    END as plan_eff
                "),
                DB::raw("
                    CASE 
                        WHEN {$fields['shift_id']} = 1 THEN 'day'
                        WHEN {$fields['shift_id']} = 2 THEN 'night'
                        ELSE 'day'
                    END as shift_type
                "),
                DB::raw("
                    CASE 
                        WHEN {$fields['shift_id']} = 1 THEN t.target_hour
                        ELSE t.night_target_hour
                    END as target_hour
                "),
                DB::raw("
                    CASE 
                        WHEN {$fields['shift_id']} = 1 THEN p.man_power
                        ELSE p.night_man_power
                    END as man_power
                "),
                DB::raw("
                    CASE 
                        WHEN {$fields['shift_id']} = 1 THEN t.working_hour
                        ELSE t.night_working_hour
                    END as working_hour
                "),
                DB::raw("
                    (
                        (CASE 
                            WHEN {$fields['shift_id']} = 1 THEN t.plan_efficiency
                            ELSE t.night_plan_efficiency
                        END) / 100.0
                    ) * (
                        (CASE 
                            WHEN {$fields['shift_id']} = 1 THEN p.man_power
                            ELSE p.night_man_power
                        END) *
                        (CASE 
                            WHEN {$fields['shift_id']} = 1 THEN t.target_hour
                            ELSE t.night_target_hour
                        END)
                    ) as plan_sah
                ")
            )
            ->leftJoin("line_loading_hour_target_edge AS t", "t.line_loading_hour_plan_id", "p.id")
            ->where("p.unit_id", $fields['unit_id'])
            ->where("p.plan_month_year", Carbon::parse($startDate)->format('Y-m'))
            ->where("p.opr_id", Line::OPR_SEWING)
            ->whereBetween('t.plan_date', [$startDate, $endDate])
            ->where("p.line_id", $fields['line_id'])
            ->when($fields['shift_id'] == 1, function ($q) {
                $q->where('t.plan_efficiency', '!=', 0);
            })
            ->when($fields['shift_id'] == 2, function ($q) {
                $q->where('t.night_plan_efficiency', '!=', 0);
            })
            ->groupBy("t.plan_date","p.line_id")
            ->get()
            ->keyBy('plan_date');

        $costingSah = [];
        $lineSah = [];
        $lineManHrs = [];
        $output = [];
        $totalManHrs = [];

        $x = $productionData->groupBy('production_date')->map(function ($data) use (&$totalManHrs, &$lineSah, &$output, $lineNDateWiseSMVs, $fields, &$costingSah) {
         
            return $data->map(function ($item) use (&$totalManHrs, &$lineSah, &$output, $lineNDateWiseSMVs, $fields, &$costingSah) {
                if (!isset($output[$item->production_date])) {
                    $output[$item->production_date] = 0;
                }
                
                $output[$item->production_date] += $item->total_prod_qty;

                if (!isset($output[$item->production_date])) {
                    $output[$item->production_date] = [];
                }
                
                if (!isset($totalManHrs[$item->production_date][$item->hr_line_id])) {
                    $totalManHrs[$item->production_date] = $item->total_man_hrs;
                }
                
                $initialProductionSMV = $item->production_smv;

                if (!is_null($lineNDateWiseSMVs)) {
                    if (isset($lineNDateWiseSMVs[$item->stl_id.'-'.$item->hr_line_id])) {
                        if (isset($lineNDateWiseSMVs[$item->stl_id.'-'.$item->hr_line_id][$item->production_date])) {
                            $item->production_smv = $lineNDateWiseSMVs[$item->stl_id.'-'.$item->hr_line_id][$item->production_date]->smv;
                        }

                        if (!isset($lineNDateWiseSMVs[$item->stl_id.'-'.$item->hr_line_id][$item->production_date])) {
                            $item->production_smv = $lineNDateWiseSMVs[$item->stl_id.'-'.$item->hr_line_id]->values()->first()->smv;
                        }
                    }
                }

                if ($initialProductionSMV !== $item->production_smv) {
                    // calculate sah
                    $item->sah = ($item->total_prod_qty * $item->production_smv) / 60;
                }

                // dd($item, $item->production_smv);

                // Working with line SAH
                if (!isset($lineSah[$item->production_date])) {
                    $lineSah[$item->production_date] = 0;
                }
                $lineSah[$item->production_date] += $item->sah;


                // Working with line SAH
                if (!isset($costingSah[$item->production_date])) {
                    $costingSah[$item->production_date] = 0;
                }
                $costingSah[$item->production_date] += $item->stl_smv * $item->total_prod_qty > 0 ? ($item->stl_smv * $item->total_prod_qty) / 60 : 0;

                return $item;
            })->groupBy(['hr_floor_id', 'hr_line_id']);
        });

        // dd($totalManHrs);

        $returnableData = [];
        $x->map(function ($data, $dateAsKey) use ($totalManHrs, &$returnableData, $line_loading_plan, $lineSah, $output, $costingSah, $sData, $planEfficiencyWithManPower) {

            if (!isset($sData[$dateAsKey])) {
                $data->map(function ($item) use ($totalManHrs, &$returnableData, $line_loading_plan, $lineSah, $output, $costingSah, $dateAsKey, $planEfficiencyWithManPower) {
                    $item->map(function ($_item) use ($totalManHrs, &$returnableData, $line_loading_plan, $lineSah, $output, $costingSah, $dateAsKey, $planEfficiencyWithManPower) {
                        $x = $_item->first();

                    
                        $x->number_worker = isset($planEfficiencyWithManPower[$dateAsKey]) ? 
                                                                                        $planEfficiencyWithManPower[$dateAsKey]->man_power : 
                                                                                        0;
                        $x->plan_hour = isset($planEfficiencyWithManPower[$dateAsKey]) ? 
                                                                                        $planEfficiencyWithManPower[$dateAsKey]->target_hour : 
                                                                                        0;

                        $x->plan_eff = isset($planEfficiencyWithManPower[$dateAsKey]) ? 
                                                                                        round($planEfficiencyWithManPower[$dateAsKey]->plan_eff, 2) : 
                                                                                        0;

                        $x->plan_man_hrs = $x->plan_hour * $x->number_worker;

                        if (!isset($returnableData[$dateAsKey])) {
                            
                            $returnableData[$dateAsKey] = [
                                'hr_line_name' => $x->hr_line_name,
                                'hr_floor_name' => $x->hr_floor_name,
                                'plan_man_hrs' => $x->plan_man_hrs,
                                'total_man_hrs' => $totalManHrs[$x->production_date],
                                'plan_target' => $x->plan_target,
                                'production_date' => $x->production_date,
                                'mode' => 'generated'
                            ];

                            $returnableData[$dateAsKey]['plan_eff'] = isset($planEfficiencyWithManPower[$dateAsKey]) ? 
                                                                                            round($planEfficiencyWithManPower[$dateAsKey]->plan_eff, 2) : 
                                                                                            0;

                            $returnableData[$dateAsKey]['plan_sah'] = $returnableData[$dateAsKey]['plan_eff'] > 0 ? round(($returnableData[$dateAsKey]['plan_eff'] / 100) * ($x->number_worker * $x->plan_hour), 2) : 0;
                        }

                        if (!isset($returnableData[$dateAsKey]['sah'])) {
                            $returnableData[$dateAsKey]['sah'] = round(($x->plan_eff / 100) * ($x->number_worker * $x->plan_hour), 2);
                        }

                        if (!isset($returnableData[$dateAsKey]['plan_man_hrs'])) {
                            $returnableData[$dateAsKey]['plan_man_hrs'] = $x->plan_man_hrs;
                        }

                        if (!isset($returnableData[$dateAsKey]['costing_sah'])) {
                            $returnableData[$dateAsKey]['costing_sah'] = round($costingSah[$x->production_date], 2);
                        }

                        // $returnableData['sah'] += $x->sah;
                        
                        if (!isset($returnableData[$dateAsKey]['output_qty'])) {
                            $returnableData[$dateAsKey]['output_qty'] = $output[$x->production_date];
                        }
                    });
                });
            } else {
                $returnableData[$dateAsKey] = $sData[$dateAsKey];
            }
        });
        $returnableData = collect($returnableData)->sortBy('production_date')->map(function ($item) {
            if (count($item) == 0) {
                return false;
            }

            $item['efficiency_percentage'] = (float) $item['total_man_hrs'] > 0 ? round(((float)$item['sah'] / (float) $item['total_man_hrs']) * 100, 2) : 0;
                
            return collect($item);
        })->filter()->values();

        $unitName = '-';
        switch ($fields['unit_id']) {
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

        return [
            'summary' => [
                'plan_man_hrs' => $returnableData->sum('plan_man_hrs'),
                'total_man_hrs' => $returnableData->sum('total_man_hrs'),
                'plan_target' => $returnableData->sum('plan_target'),
                'output_qty' => $returnableData->sum('output_qty'),
                'plan_sah' => round($returnableData->sum('plan_sah'), 2),
                'sah' => round($returnableData->sum('sah'), 2),
                'costing_sah' => round($returnableData->sum('costing_sah'), 2),
                'plan_eff' => round($returnableData->avg('plan_eff'), 2),
                'efficiency_percentage' => $returnableData->sum('total_man_hrs') > 0 ? round(($returnableData->sum('sah') / $returnableData->sum('total_man_hrs')) * 100, 2) : 0
            ],
            'value' => $returnableData,
            'unit_name' => $unitName,
            'start_date' => $startDate,
            'end_date' => $endDate,
        ];
    }

}
