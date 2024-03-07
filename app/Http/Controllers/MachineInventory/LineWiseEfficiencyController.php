<?php

namespace App\Http\Controllers\MachineInventory;

use Carbon\Carbon;
use App\Models\Hr\Line;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\MachineInventory\ExportLineWiseEfficiency;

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
     * @return \Illuminate\Http\Response
     */
    public function edit($id, Request $request)
    {
        $fields = json_decode($request->fields);
        $data = $this->line_target_data($fields);
        
        return $data;
    }

    private function line_target_data($fields)
    {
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
                    ->where('a.hr_unit_id', $fields->unit_id)
                    ->where('a.production_date', $fields->production_date)
                    ->orderBy('c.serial', 'ASC')
                    // ->orderByRaw('CAST(c.hr_line_name AS UNSIGNED) ASC')
                    ->get();
// dd(DB::getQueryLog());
        // $lineWiseGrp = $query->groupBy('hr_line_name');

        // $avg_production_smv = [];
        // $production_smv_total = [];
        // $count = [];
        // $lineWiseGrp->map(function($lineWise, $key) use (&$avg_production_smv, &$production_smv_total, &$count) {
        //     $style_wise_item = $lineWise->groupBy('stl_id');
        //     // $avg_production_smv[$key] = 0;
        //     $production_smv_total[$key] = 0;
        //     $count[$key] = 0;
        //     foreach ($style_wise_item as $s_item) {
        //         $line = $s_item[0]->hr_line_name;
        //         $production_smv_total[$line] += $s_item[0]->production_smv;
        //         $count[$line]++;
        //     }
        //     // if ($d['hr_line_name'] == '1') {
        //     //     dd($production_smv/$style_wise_item->count());
        //     // }
        //     // $avg_production_smv[$key] = $production_smv_total[$key] / $count[$key] ?? 0;
        // });
        // foreach ($production_smv_total as $line => $production_smv) {
        //     $avg_production_smv[$line] = $production_smv_total[$line] / $count[$line];
        // }
        // dd($production_smv_total, $count, $avg_production_smv);

        $line_target_data = $query->groupBy(['hr_floor_name', 'hr_line_name']);
        $monthYear = Carbon::parse($fields->production_date)->format('Y-m');
        $line_loading_plan = DB::table('line_loading_plan')->where('unit_id', $fields->unit_id)->where('plan_month_year', $monthYear)->whereIn('line_id', $query->pluck('hr_line_id')->unique())->get();
        $line_loading_plan_l_p = $line_loading_plan->groupBy(['line_id', 'po_no']);
        $line_loading_plan_l_o = $line_loading_plan->groupBy(['line_id', 'order_no']);

        $line_target_data = collect($line_target_data)->map(function ($q) use ($line_loading_plan_l_p, $line_loading_plan_l_o) {
            $q = collect($q)->map(function ($a) use ($line_loading_plan_l_p, $line_loading_plan_l_o) {
                // dd($a);
                $d = collect($a[0])->except(['d_p_status', 'd_p_prod_qty']);

                $style_wise_item = $a->groupBy('stl_id');
                $production_smv = 0;
                foreach ($style_wise_item as $s_item) {
                    $production_smv += $s_item[0]->production_smv;
                }
// dd($style_wise_item);
                // dump("line: " . $style_wise_item->first()->first()->hr_line_name);
                // dump("total: " . $production_smv);
                // dump("count: " . $style_wise_item->count());
                // if ($d['hr_line_name'] == '1') {
                //     dd($production_smv/$style_wise_item->count());
                // }
                $d['production_smv'] = $production_smv / $style_wise_item->count() ?? 0;
                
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
                // if ($d['hr_line_name'] == '21') {
                //     // dd($d);
                //     dd((float)$d['output_qty'], (float)$d['production_smv'], (float)$d['total_man_hrs']);
                // }
                    // dd($d);
                    // dd($d['output_qty'], $d['production_smv'], $d['total_man_hrs']);
                    // dump($d['man_hrs'], $d['output_qty'], $d['production_smv']);
                    if (!is_null($d['man_hrs'])) {
                        $d['man_hrs'] = unserialize($d['man_hrs']);
                    }
                    // if ($d['hr_line_name'] == '1') {
                    //     dump("out: " . $d['output_qty']);
                    //     dump("production_smv: " . $d['production_smv']);
                    //     dd("calc mins: " . collect($d['man_hrs'])->sum('calcResMin'));
                    //     $d['efficiency_percentage'] = (collect($d['man_hrs'])->sum('calcResMin') / 60) != 0 ? ((((float)$d['output_qty'] * (float)$d['production_smv']) / 60) / (collect($d['man_hrs'])->sum('calcResMin') / 60)) * 100 : 0;
                    //     // dd($d['efficiency_percentage']);
                    // }
                    // dump(collect($d['man_hrs'])->sum('calcResMin'));
                if ($calcResMin == 0 && $d['total_man_hrs'] > 0) {
                    
                    $d['efficiency_percentage'] = (((float)$d['output_qty'] * (float)$d['production_smv'] / 60) / (float)$d['total_man_hrs']) * 100?? 0;
                } else {
                    $d['efficiency_percentage'] = (collect($d['man_hrs'])->sum('calcResMin') / 60) != 0 ? ((($d['output_qty'] * $d['production_smv']) / 60) / (collect($d['man_hrs'])->sum('calcResMin') / 60)) * 100 : 0;
                }

                // $d['efficiency_percentage'] = ($calcResMin / 60) != 0 ? ((($d['output_qty'] * $d['production_smv']) / 60) / ($calcResMin / 60)) * 100 : 0;
                $d['efficiency_percentage'] = number_format((float) ($d['efficiency_percentage']), 2, '.', '');


                return $d;
            })->values();
            return $q;
        })->values();
        $data['value'] = $line_target_data;
        $data['unit_name'] = isset($fields->unit_id) ? unit_by_id()[$fields->unit_id]['hr_unit_short_name'] : null;
        $data['production_date'] = $fields->production_date;

        return $data;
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
