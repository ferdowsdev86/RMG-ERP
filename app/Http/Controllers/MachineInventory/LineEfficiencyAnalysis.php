<?php

namespace App\Http\Controllers\MachineInventory;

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
        return $this->line_target_data($request->fields);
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
            ->where("s.unit_id", $fields['unit_id'])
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
}
