<?php

namespace App\Http\Controllers\MachineInventory;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use DB;

class DayEfficiencyController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $data['units'] = unit_by_id();
        $data['auth_user_unit'] = auth()->user()->employee->as_unit_id ?? null;
        return view('machine_inventory/day_efficiency/index', compact('data'));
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
                'i.clr_id',
                'd.mr_operation_type_id',
                'd.prod_date as d_prod_date',
                DB::raw("CONCAT_WS('-',a.hr_line_id, d.hr_unit_id) as group_key")
            )
            
            ->where('d.prod_date', '<=', $fields->production_date)
            ->where('d.mr_operation_type_id', 2)
            ->where('d.prod_qty', '>', '0')
            ->where('d.prod_unit_id', $fields->unit_id)
            // ->where('a.production_date', '<=', $fields->production_date)
            ->orderByRaw('CAST(c.hr_line_name AS UNSIGNED) ASC')
            // ->orderBy('c.serial', 'asc')
            ->get();
        $buyers = buyer_by_id();
        $color = material_color_by_id();

        $line_target_data = $query->groupBy(['group_key', 'order_id', 'po_id']);

        $line_target_data = collect($line_target_data)->map(function ($q) use ($buyers, $color) {
            $q = collect($q)->map(function ($a) use ($buyers, $color) {
                $a = collect($a)->map(function ($r) use ($buyers, $color) {
                    $d = collect($r[0])->except(['d_p_status', 'd_p_prod_qty']);
                    $status_wise_out_qty = $r->groupBy('d_p_status');
                    $d['buyer'] = isset($r[0]->mr_buyer_b_id) ? $buyers[$r[0]->mr_buyer_b_id]->b_name : null;
                    $d['color_name'] = isset($r[0]->clr_id) ? $color[$r[0]->clr_id]->clr_name : null;
                    $d['man_hrs'] = isset($r[0]->man_hrs) ? unserialize($r[0]->man_hrs) : null;
                    $d['total_man_power'] = $r[0]->mo + $r[0]->helper + $r[0]->iron_man;
                    $d['day_working_hour'] = isset($d['total_man_power']) && $d['total_man_power'] > 0 ? ((collect($d['man_hrs'])->sum('calcResMin') / $d['total_man_power']) / 60) : 0;
                    $hour_data = explode(".", $d['day_working_hour']) ?? 0;
                    $d['day_working_hour'] = $hour_data[0] . '.' . (int)ceil(($d['day_working_hour'] - $hour_data[0]) * 60);
                    $d['sewing_start_date'] = isset($r->where('mr_operation_type_id', 2)->where('d_p_status', 'Out')->sortBy('d_prod_date')->first()->d_prod_date) ? $r->where('mr_operation_type_id', 2)->where('d_p_status', 'Out')->sortBy('d_prod_date')->first()->d_prod_date : null;
                    $d['sewing_end_date'] = isset($r->where('mr_operation_type_id', 2)->where('d_p_status', 'Out')->sortBy('d_prod_date')->first()->d_prod_date) ? $r->where('mr_operation_type_id', 2)->where('d_p_status', 'Out')->sortByDesc('d_prod_date')->first()->d_prod_date : null;
                    $diff = $d['sewing_end_date'] != null && $d['sewing_start_date'] != null ? strtotime($d['sewing_end_date']) - strtotime($d['sewing_start_date']) : null;
                    $d['running_days'] = $d['sewing_end_date'] != null && $d['sewing_start_date'] != null ? abs(round($diff / 86400)) + 1 : null;
                    $d['out_d_p_prod_qty'] = isset($status_wise_out_qty['Out']) ? $status_wise_out_qty['Out']->sum('d_p_prod_qty') : null;
                    $d['in_d_p_prod_qty'] = isset($status_wise_out_qty['In']) ? $status_wise_out_qty['In']->sum('d_p_prod_qty') : null;
                    $d['efficiency_percentage'] = (collect($d['man_hrs'])->sum('calcResMin') / 60) != 0 ? ((($d['out_d_p_prod_qty'] * $r[0]->stl_smv) / 60) / (collect($d['man_hrs'])->sum('calcResMin') / 60)) * 100 : 0;
                    $d['line_cost_as_per_cpm'] =  ($r[0]->stl_smv != 0 || $r[0]->stl_smv != null || $r[0]->stl_smv != '') ? (($r[0]->cm / $r[0]->stl_smv) * (collect($d['man_hrs'])->sum('calcResMin') / 60) * 60) : 0;
                    return $d;
                })->values();
                return $a;
            })->values();
            return $q;
        })->values();
        $data['value'] = $line_target_data;
        $data['unit_name'] = isset($fields->unit_id) ? unit_by_id()[$fields->unit_id]['hr_unit_short_name'] : null;
        $data['production_date'] = $fields->production_date;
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

        DB::beginTransaction();
        try {
            DB::table('pt_sewing_daily_line_targets')
                ->where('id', $id)
                ->update([
                    'man_hrs' => isset($request->man_hrs) ? serialize($request->man_hrs) : null,
                    'total_man_hrs' => $request->total_man_hrs ?? null,
                    'mo' => $request->mo ?? null,
                    'helper' => $request->helper ?? null,
                    'iron_man' => $request->iron_man ?? null,
                ]);

            DB::commit();
            $data['type'] = 'success';
            $data['message'] = 'Successfully Update';
            return $data;
        } catch (\Exception $e) {
            DB::rollback();
            $data['type'] = 'error';
            $data['message'] = $e->getMessage();
            return $data;
        }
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
    public function get_sewing_daily_line_targets($id)
    {
        $data['value'] = DB::table('pt_sewing_daily_line_targets')->select('man_hrs', 'total_man_hrs', 'mo', 'helper', 'iron_man')->where('id', $id)->first();
        $data['value']->man_hrs = isset($data['value']->man_hrs) ? unserialize($data['value']->man_hrs) : null;
        return $data;
    }
    public function day_efficiency_remarks_update(Request $request, $id)
    {

        DB::beginTransaction();
        try {
            DB::table('pt_sewing_daily_line_targets')
                ->where('id', $id)
                ->update([
                    'remarks' => $request->remarks ?? null,
                ]);

            DB::commit();
            $data['type'] = 'success';
            $data['message'] = 'Successfully Update';
            return $data;
        } catch (\Exception $e) {
            DB::rollback();
            $data['type'] = 'error';
            $data['message'] = $e->getMessage();
            return $data;
        }
    }
}
