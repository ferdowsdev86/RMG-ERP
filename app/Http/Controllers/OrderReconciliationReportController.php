<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;


class OrderReconciliationReportController extends Controller
{
    public function __construct()
    {
        ini_set('zlib.output_compression', 1);
        ini_set('max_execution_time', 1500);
    }

    public function index()
    {
        if(auth()->user()->hasRole('Super Admin') || auth()->user()->hasRole('Top Management'))
        {
            $units = DB::table('hr_unit')->whereIn('hr_unit_id',[1,2,3])->select('hr_unit_id','hr_unit_name','hr_unit_short_name')->orderBy('hr_unit_id','asc')->get()->toArray();
            array_unshift($units, (object) ["hr_unit_id" => -1, "hr_unit_name" => "All", "hr_unit_short_name" => "All"]);
            $default_unit_id = -1;
        }else{
            $units = collect(DB::table('hr_unit')->whereIn('hr_unit_id',auth()->user()->unit_permissions())->select('hr_unit_id','hr_unit_name','hr_unit_short_name')->orderBy('hr_unit_id','asc')->get())->whereIn('hr_unit_id',[1,2,3])->toArray();
            $default_unit_id = count($units) > 0 ? collect($units)->first()->hr_unit_id : null;
        }
        $buyers = buyer_by_id();
        return view('general_setting.order-reconciliation-report', compact('units','default_unit_id','buyers'));
    }

    public function dashboardData(Request $request)
    {
        // dd($request->all());
        $filter = (Object)[];
        $filter->unit_id = $request->unit_id ?? null;
        $filter->buyer_id = $request->buyer_id ?? null;
        $filter->stl_id = $request->stl_id ?? null;
        $filter->order_id = $request->order_id ?? null;
        $filter->po_id = $request->po_id ?? [];
        $filter->from_date = $request->from_date ?? null;
        $filter->to_date = $request->to_date ?? null;
        $filter->from_shipment_date = $request->from_shipment_date ?? null;
        $filter->to_shipment_date = $request->to_shipment_date ?? null;
        $filter->type = $request->type;


        return response()->json();
    }

    private function order_wise_data($filter)
    {
        // $orders = DB::table('mr_order_entry as o')
        // ->leftJoin('mr_style as s', 's.stl_id', '=', 'o.mr_style_stl_id')
        // ->leftJoin('mr_season as se','se.se_id','s.mr_season_se_id')
        // ->when($filter->unit_id != -1,function($q) use ($filter){
        //     $q->where("o.prod_unit",$filter->unit_id);
        // })
        // ->when($filter->buyer_id,function($q) use ($filter){
        //     $q->where("o.mr_buyer_b_id",$filter->buyer_id);
        // })
        // ->when($filter->stl_id,function($q) use ($filter){
        //     $q->where("o.stl_id",$filter->stl_id);
        // })
        // ->when($filter->order_id,function($q) use ($filter){
        //     $q->where("o.order_id",$filter->order_id);
        // })
        // ->when($filter->from_date && $filter->to_date,function($q) use ($filter){
        //     $q->whereBetween("o.order_delivery_date",[$filter->from_date,$filter->to_date]);
        // })

        // ->get();
    }


}
