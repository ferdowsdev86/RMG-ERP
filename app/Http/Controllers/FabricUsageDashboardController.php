<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;

class FabricUsageDashboardController extends Controller
{
    public function index()
    {
        $data['units'] = collect(unit_by_id())->whereIn('hr_unit_id',[1,2,3])->pluck('hr_unit_short_name','hr_unit_id')->all();
        $data['default_unit'] = auth()->user()->employee->as_unit_id ?? 1;
        $data['current_month'] = date('Y-m');
        $data['from_date'] = date('Y-m-01');
        $data['to_date'] = date('Y-m-t');
        $data['buyers'] = DB::table("mr_buyer")->pluck('b_name','b_id')->toArray();
        return view('general_setting.fabric-usage-dashboard',compact('data'));
    }

    public function dashboardData(Request $request)
    {
        if($request->type == 'store_summary')
        {
            $data = $this->storeSummaryData($request);
        }elseif ($request->type == 'cut_start') {
            $data = $this->cutStartSummaryData($request);
        }elseif ($request->type == 'cut_complete') {
            $data = $this->cutCompleteSummaryData($request);
        }
        return response()->json($data);
    }

    public function storeSummaryData($request)
    {

        $from_date = date('Y-m-01',strtotime($request->summary_month));
        $to_date = date('Y-m-t',strtotime($request->summary_month));
        $data = [];
        $data['issue_data'] = DB::table('mbm_store_inventory.st_issue as si')
        ->join('mbm_store_inventory.st_issue_details as sid','si.id','sid.issue_id')
        ->join('mr_order_entry as o','si.ref_order_id','o.order_id')
        ->join('mr_style as s','o.mr_style_stl_id','s.stl_id')
        ->leftJoin('mr_material_color as c','sid.clr_id','c.clr_id')
        ->whereBetween('si.issue_date',[$from_date,$to_date])
        ->where('si.unit_id',$request->unit_id)
        ->selectRaw("o.order_id,o.order_code,o.order_qty,s.stl_no,o.mr_buyer_b_id as b_id,c.clr_id,si.issue_date as date,si.unit_id,o.order_delivery_date,
        CASE WHEN c.clr_addt_name IS NOT NULL THEN CONCAT(c.clr_name, ' (', c.clr_addt_name, ')') ELSE c.clr_name END as clr_name,sid.qty,sid.approved_consumption")
        ->get();
        $data['total_issue_qty'] = number_format(collect($data['issue_data'])->sum('qty'),2,'.',',');


        $data['return_data'] = DB::table('mbm_store_inventory.st_return_details as rid')
        ->join('mbm_store_inventory.st_return as ri', 'rid.issue_id', 'ri.id')
        ->join('mr_order_entry as o', 'rid.order_id', 'o.order_id')
        ->join('mr_style as s', 'o.mr_style_stl_id', 's.stl_id')
        ->leftJoin('mr_material_color as c', 'rid.clr_id', 'c.clr_id')
        ->selectRaw("
            o.order_id,
            o.order_code,
            o.order_qty,
            s.stl_no,
            o.mr_buyer_b_id as b_id,
            IFNULL(rid.stock_qty, 0) + IFNULL(rid.inventory_qty, 0) as qty,
            o.order_delivery_date,
            CASE WHEN c.clr_addt_name IS NOT NULL THEN CONCAT(c.clr_name, ' (', c.clr_addt_name, ')') ELSE c.clr_name END as clr_name,
            ri.issue_date as date,
            ri.unit_id
        ")
        ->whereBetween('ri.issue_date', [$from_date, $to_date])
        ->where('ri.unit_id', $request->unit_id)
        // ->groupBy('o.order_id', 'rid.clr_id')
        // ->havingRaw('SUM(IFNULL(rid.stock_qty, 0) + IFNULL(rid.inventory_qty, 0)) > 0') // Ensure no 0 or NULL sum
        ->get();
        $data['total_return_qty'] = number_format(collect($data['return_data'])->sum('qty'),2,'.',',');

        $received_data = DB::table('mbm_store_inventory.fabric_color_rolls as fcr')
        ->join('mbm_store_inventory.gate_in as g','fcr.gi_id','g.id')
        ->leftJoin('mbmcomm.import_master as m','g.import_master_id','m.id')
        ->selectRaw('g.id,g.challan_no,g.mr_buyer_b_id as b_id,g.import_master_id,g.receive_date as date,m.transp_doc_no1 as reference_no,g.direct_status,fcr.unit_id,SUM(fcr.inv_yds) as qty')
        ->whereBetween('g.receive_date',[$from_date,$to_date])
        ->where('fcr.unit_id',$request->unit_id)
        ->groupBy('g.id')
        ->get();

        $local_pis = DB::table('mbm_store_inventory.direct_gate_in_child as dgc')
        ->join('cm_pi_master as pi','dgc.pi_id','pi.id')
        ->join('cm_pi_details as pid','pi.id','pid.pi_id')
        ->join('mr_order_entry as o','pid.order_id','o.order_id')
        ->join('mr_style as s','o.mr_style_stl_id','s.stl_id')
        ->whereIn('dgc.gate_in_id', collect($received_data)->whereNull('import_master_id')->pluck('id')->all())
        ->select('s.stl_no','pi.pi_no','dgc.gate_in_id')
        ->get()->groupBy('gate_in_id');

        $foreign_pis = DB::table('mbmcomm.import_child as ic')
                    ->join('cm_pi_master as pi','ic.cm_pi_master_id','pi.id')
                    ->join('cm_pi_details as pid','pi.id','pid.pi_id')
                    ->join('mr_order_entry as o','pid.order_id','o.order_id')
                    ->join('mr_style as s','o.mr_style_stl_id','s.stl_id')
                    ->whereIn('ic.import_id', collect($received_data)->pluck('import_master_id')->filter()->unique()->values()->all())
                    ->select('s.stl_no','pi.pi_no','ic.import_id')
                    ->get()->groupBy('import_id');
        $data['receive_data'] = collect($received_data)->map(function($q) use ($local_pis,$foreign_pis){
            $q->reference_no = $q->import_master_id ? $q->reference_no : (isset($local_pis[$q->id]) ? implode(', ',collect($local_pis[$q->id])->pluck('pi_no')->all()) : null);
            $q->stl_no = $q->import_master_id ? (isset($foreign_pis[$q->id]) ? implode(', ',collect($foreign_pis[$q->id])->pluck('stl_no')->all()) : null) : (isset($local_pis[$q->id]) ? implode(', ',collect($local_pis[$q->id])->pluck('stl_no')->all()) : null);
            return $q;
        })->sortBy('receive_date')->values();
        $data['total_receive_qty'] = number_format(collect($data['receive_data'])->sum('qty'),2,'.',',');

        return $data;


    }

    public function cutStartSummaryData($request)
    {
        $from_date = date('Y-m-01',strtotime($request->cut_start_month));
        $to_date = date('Y-m-t',strtotime($request->cut_start_month));

        $requisition_data = DB::table('mbm_store_inventory.st_requisition as si')
        ->join('mbm_store_inventory.st_issue as sis', 'si.id', 'sis.requisition_id')
        ->join('mbm_store_inventory.st_issue_details as sid','sis.id','sid.issue_id')
        // ->join('mbm_store_inventory.st_requisition_details as sid', 'si.id', 'sid.requisition_id')

        ->join('mr_order_entry as o', 'si.order_id', 'o.order_id')
        ->join('mr_style as s', 'o.mr_style_stl_id', 's.stl_id')
        ->leftJoin('mr_material_color as c', 'sid.clr_id', 'c.clr_id')
        ->leftJoin('order_color_consumption as occ', function($join) {
            $join->on('occ.order_id', '=', 'o.order_id')
                 ->on('occ.clr_id', '=', 'c.clr_id');
        })
        ->whereBetween('sis.issue_date', [$from_date, $to_date])
        ->whereNotNull('sid.approved_consumption')
        ->where('sis.unit_id', $request->unit_id)
        // ->where('sid.qty', '>', 0)
        ->selectRaw("
            si.id,
            o.order_id,
            o.order_code,
            o.order_qty,
            s.stl_no,
            o.mr_buyer_b_id as b_id,
            c.clr_id,
            sis.issue_date as date,
            si.unit_id,
            o.order_delivery_date,
            CASE WHEN c.clr_addt_name IS NOT NULL THEN CONCAT(c.clr_name, ' (', c.clr_addt_name, ')') ELSE c.clr_name END as clr_name,
            sid.qty,
            sid.approved_consumption as req_consumption,
            IFNULL(occ.bulk_consumption, 0) as bulk_consumption,
            CONCAT_WS('_', o.order_id, c.clr_id) as order_color,
            CONCAT_WS('_', o.order_id, c.clr_id, sis.issue_date) as order_color_date,
            (SELECT SUM(po_qty)
             FROM mr_purchase_order as dp
             WHERE dp.mr_order_entry_order_id = o.order_id
             AND dp.clr_id = c.clr_id) as clr_qty
        ")
        ->orderBy('date', 'asc') // Changed from 'requisition_date' to 'date'
        ->get();

        $requisitionIds = collect($requisition_data)->pluck('id')->unique()->values()->all();

        $issues = DB::table('mbm_store_inventory.st_issue as si')
        ->join('mbm_store_inventory.st_issue_details as sid','si.id','sid.issue_id')
        ->join('mbm_store_inventory.st_requisition as sr','si.requisition_id','sr.id')
        ->join('mr_order_entry as o','si.ref_order_id','o.order_id')
        ->join('mr_style as s','o.mr_style_stl_id','s.stl_id')
        ->leftJoin('mr_material_color as c','sid.clr_id','c.clr_id')
        ->whereNotNull('sid.approved_consumption')
        ->whereIn('si.requisition_id',$requisitionIds)
        ->whereBetween('si.issue_date',[$from_date,$to_date])
        ->where('si.unit_id',$request->unit_id)
        ->selectRaw("si.issue_date,si.ref_order_id as order_id,sid.clr_id,sid.qty,sid.approved_consumption,CONCAT_WS('_',si.ref_order_id,sid.clr_id,si.issue_date) as gkey")
        ->get()->groupBy('gkey')->map(function($q,$key){
            return (Object)[
                'approved_consumption' => $q->max('approved_consumption'),
                'issue_qty' => $q->sum('qty'),
                'order_color_date' => $key,
            ];
        });

        // dd(array_diff(collect($issues)->pluck('order_color_date')->all(),collect($requisition_data)->pluck('order_color_date')->all()));

        $data['requisition_data'] =  collect($requisition_data)->groupBy('order_color_date')->map(function($q) use ($issues){
            $reqData = $q->first();
            return (Object)[
                "id"=> $reqData->id,
                "order_id"=> $reqData->order_id,
                "order_code"=> $reqData->order_code,
                "order_qty"=> $reqData->order_qty,
                "stl_no"=> $reqData->stl_no,
                "b_id"=> $reqData->b_id,
                "clr_id"=> $reqData->clr_id,
                "date"=> $reqData->date,
                "unit_id"=> $reqData->unit_id,
                "order_delivery_date"=> $reqData->order_delivery_date,
                "clr_name"=> $reqData->clr_name,
                "qty"=> $q->sum('qty'),
                "req_consumption"=> $reqData->req_consumption,
                "bulk_consumption"=> $reqData->bulk_consumption,
                "order_color"=> $reqData->order_color,
                "order_color_date"=> $reqData->order_color_date,
                "clr_qty"=> $reqData->clr_qty,
                "issue_consumption"=> isset($issues[$reqData->order_color_date]) ? $issues[$reqData->order_color_date]->approved_consumption : 0,
                "issue_qty"=> isset($issues[$reqData->order_color_date]) ? $issues[$reqData->order_color_date]->issue_qty : 0,
                "required_qty"=> round(($reqData->bulk_consumption ?? 0) * ($reqData->clr_qty ?? 0)),
            ];
        })->values();

        $data['total_order'] = collect($data['requisition_data'])->pluck('order_id')->unique()->count();
        $data['total_order_qty'] = round(collect($data['requisition_data'])->groupBy('order_color')->map(function($q){
            return $q->first()->clr_qty;
        })->sum());
        $data['total_required_qty'] = number_format(collect($data['requisition_data'])
        ->groupBy('order_color')->map(function($q){
            return $q->first()->required_qty;
        })->sum());
        $data['total_requisition_qty'] = number_format(collect($data['requisition_data'])->sum('qty'),2,'.',',');
        $data['total_issue_qty'] = number_format(collect($data['requisition_data'])->sum('issue_qty'),2,'.',',');
// dd($data['total_issue_qty']);
        return $data;

    }

    public function cutCompleteSummaryData($request)
    {
        $from_date = date('Y-m-01',strtotime($request->cut_complete_month)).' 00:00:01';
        $to_date = date('Y-m-t',strtotime($request->cut_complete_month)).' 23:59:59';

        // $data['cut_complete'] = collect(DB::table('mbm_production.cut_complete as cc')
        // ->join('mr_order_entry as o','cc.order_id','o.order_id')
        // ->join('mr_style as s','o.mr_style_stl_id','s.stl_id')
        // ->join('mr_material_color as c','cc.clr_id','c.clr_id')
        // ->whereBetween('cc.created_at',[$from_date,$to_date])
        // ->where('o.unit_id',$request->unit_id)
        // ->selectRaw("o.order_id,o.order_code,o.order_qty,s.stl_no,o.mr_buyer_b_id as b_id,c.clr_id,DATE_FORMAT(cc.created_at,'%Y-%m-%d') as complete_date,o.unit_id,o.order_delivery_date,
        // CASE WHEN c.clr_addt_name IS NOT NULL THEN CONCAT(c.clr_name, ' (', c.clr_addt_name, ')') ELSE c.clr_name END as clr_name,
        // (SELECT SUM(po_qty) FROM mr_purchase_order as dp WHERE dp.mr_order_entry_order_id = cc.order_id AND dp.clr_id = cc.clr_id) as clr_qty,
        // (SELECT MAX(sid.approved_consumption) FROM mbm_store_inventory.st_issue as si INNER JOIN mbm_store_inventory.st_issue_details as sid ON si.id = sid.issue_id
        //  WHERE si.ref_order_id = o.order_id AND sid.clr_id = c.clr_id AND sid.qty > 0) as consumption,
        //  (SELECT SUM(sid.qty) FROM mbm_store_inventory.st_issue as si INNER JOIN mbm_store_inventory.st_issue_details as sid ON si.id = sid.issue_id
        //  WHERE si.ref_order_id = o.order_id AND sid.clr_id = c.clr_id AND sid.qty > 0) as issue_qty
        //  ")
        //  ->get())->map(function($q){
        //     $q->used_qty = number_format(($q->consumption ?? 0) * ($q->clr_qty ?? 0),2,'.','');
        //     $q->short_qty = $q->used_qty > 0 && $q->issue_qty ? number_format($q->issue_qty - $q->used_qty,2,'.','') : 0;
        //     return $q;
        //  })->values();
        //  dd($data['cut_complete']);
        $data['cut_complete'] = DB::table('mbm_production.cut_complete as cc')
    ->join('mr_order_entry as o', 'cc.order_id', 'o.order_id')
    ->join('mr_style as s', 'o.mr_style_stl_id', 's.stl_id')
    ->join('mr_material_color as c', 'cc.clr_id', 'c.clr_id')
    ->leftJoin(DB::raw("
        (SELECT dp.mr_order_entry_order_id, dp.clr_id, SUM(dp.po_qty) as clr_qty
         FROM mr_purchase_order as dp
         GROUP BY dp.mr_order_entry_order_id, dp.clr_id
        ) as po
    "), function ($join) {
        $join->on('po.mr_order_entry_order_id', '=', 'o.order_id')
             ->on('po.clr_id', '=', 'c.clr_id');
    })
    ->leftJoin(DB::raw("
        (SELECT si.ref_order_id, sid.clr_id, MAX(sid.approved_consumption) as consumption, SUM(sid.qty) as issue_qty
         FROM mbm_store_inventory.st_issue as si
         INNER JOIN mbm_store_inventory.st_issue_details as sid ON si.id = sid.issue_id
         WHERE sid.qty > 0
         GROUP BY si.ref_order_id, sid.clr_id
        ) as issue_data
    "), function ($join) {
        $join->on('issue_data.ref_order_id', '=', 'o.order_id')
             ->on('issue_data.clr_id', '=', 'c.clr_id');
    })
    ->leftJoin(DB::raw("
        (SELECT si.order_id, si.clr_id, si.achieve_consumption, si.fabric_req_qty
         FROM mbm_production.cut_plan_order_color_achieve_consumption as si) as achieve_data
    "), function ($join) {
        $join->on('achieve_data.order_id', '=', 'o.order_id')
             ->on('achieve_data.clr_id', '=', 'c.clr_id');
    })
    ->whereBetween('cc.created_at', [$from_date, $to_date])
    ->where('o.unit_id', $request->unit_id)
    ->selectRaw("
        o.order_id, o.order_code, o.order_qty, s.stl_no, o.mr_buyer_b_id as b_id,
        c.clr_id, DATE_FORMAT(cc.created_at, '%Y-%m-%d') as complete_date,CONCAT_WS('_',o.order_id,c.clr_id) as order_color,
        o.unit_id, o.order_delivery_date,
        CASE WHEN c.clr_addt_name IS NOT NULL THEN CONCAT(c.clr_name, ' (', c.clr_addt_name, ')') ELSE c.clr_name END as clr_name,
        IFNULL(po.clr_qty, 0) as clr_qty,
        IFNULL(issue_data.consumption, 0) as consumption,
        IFNULL(issue_data.issue_qty, 0) as issue_qty,
        IFNULL(achieve_data.achieve_consumption, 0) as achieve_consumption,
        IFNULL(achieve_data.fabric_req_qty, 0) as fabric_req_qty
    ")
    ->get()
    ->map(function ($q) {
        // $q->used_qty = number_format(($q->consumption ?? 0) * ($q->clr_qty ?? 0),2,'.','');
        $q->short_qty = round($q->issue_qty - $q->fabric_req_qty) ?? 0;
        return $q;
    })->values();


        $data['total_order'] = collect($data['cut_complete'])->pluck('order_id')->unique()->count();
        $data['total_order_qty'] = round(collect($data['cut_complete'])->groupBy('order_color')->map(function($q){
            return $q->first()->clr_qty;
        })->sum());

        $data['total_issue_qty'] = round(collect($data['cut_complete'])->sum('issue_qty'));
        $data['total_used_qty'] = round(collect($data['cut_complete'])->sum('fabric_req_qty'));
        $data['total_short_qty'] = round(collect($data['cut_complete'])->sum('short_qty'));
        return $data;

    }


}
