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
            ->leftJoin('daily_productions as d', 'a.id', 'd.pt_daily_line_target_id')
            ->leftJoin('hr_floor as b', 'a.hr_floor_id', 'b.hr_floor_id')
            ->leftJoin('hr_line as c', 'a.hr_line_id', 'c.hr_line_id')
            ->leftJoin('mr_style as e', 'd.stl_id', 'e.stl_id')
            ->leftJoin('mr_product_type as f', 'e.prd_type_id', 'f.prd_type_id')
            ->leftJoin('mr_stl_bom_other_costing as g', 'e.stl_id', 'g.mr_style_stl_id')
            ->leftJoin('mr_order_entry as h', 'd.order_id', 'h.order_id')
            ->select('a.*', 'b.hr_floor_name', 'c.hr_line_name', 'e.stl_no', 'e.mr_buyer_b_id', 'f.prd_type_name', 'e.stl_smv', 'e.production_smv', 'g.cm', 'h.order_code', 'd.status as d_p_status', 'd.prod_qty as d_p_prod_qty')
            ->where('a.hr_unit_id', $fields->unit_id)
            ->where('a.production_date', $fields->production_date)
            ->get();
        $buyers = buyer_by_id();
        collect($query)->map(function ($q) use ($buyers) {
            $q->buyer = isset($q->mr_buyer_b_id) ? $buyers[$q->mr_buyer_b_id]->b_name : null;
            $q->man_hrs_data = isset($q->man_hrs) ? collect(unserialize($q->man_hrs))->keyBy('hour') : null;
            $q->man_hrs_data_count = isset($q->man_hrs) ? collect(unserialize($q->man_hrs))->max('hour') : 8;
            return $q;
        });
        // dd($query);
        $data['value'] = $query;
        $data['unit_name'] = isset($fields->unit_id) ? unit_by_id()[$fields->unit_id]['hr_unit_short_name'] : null;
        $data['production_date'] = $fields->production_date;
        $data['count_man_hours'] = $query->max('man_hrs_data_count')-7;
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
}
