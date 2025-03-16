<?php

namespace App\Http\Controllers\StoreInventory;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use DB, Str;

class OrderAllocationController extends Controller
{
    public function index()
    {
        return view('store_inventory.order_allocation.index');
    }

    public function attributes()
    {
        $result['type'] = 'error';
        try {
            $data["unitList"] = DB::table("hr_unit")
                ->select("hr_unit_id", "hr_unit_short_name")
                ->whereIn('hr_unit_id', auth()->user()->unit_permissions())
                ->whereIn('hr_unit_id', [1, 2, 3])
                ->get();
            $data["buyerList"] = DB::table("mr_buyer")
                ->select("b_id", "b_shortname")
                ->whereIn('b_id', auth()->user()->buyer_permissions())
                ->get();
            $unitIds = array_column($data["unitList"]->toArray(), 'hr_unit_id');

            $data['unit_id'] = '';
            $data['buyer_id'] = '';
            if (in_array(1, $unitIds)) {
                $data['unit_id'] = '1';
                $data['buyer_id'] = '68';
            } elseif (in_array(2, $unitIds)) {
                $data['unit_id'] = '2';
            } elseif (in_array(3, $unitIds)) {
                $data['unit_id'] = '3';
            } elseif (in_array(8, $unitIds)) {
                $data['unit_id'] = '8';
            }
            $data['pcd'] = date('Y-m-d');
            $result['values'] = $data;
            $result['type'] = 'success';
        } catch (\Exception $e) {
            $result['message'] = $e->getMessage();
        }
        return response()->json($result);
    }

    public function getData(Request $request)
    {
        if($request->report_type == 'pcd_failed'){
            return $this->getPcdFailed($request);
        }else if($request->report_type == 'order_allocation'){
            return $this->getOrderAllocation($request);
        }
    }

    public function getPcdFailed($request)
    {
        $data['type'] = 'error';
        try {
            if($request->shipment_flag != 'true' && isset($request->pcd) && $request->pcd != null){
                $toDate = date('Y-m-d', strtotime('+1 days', strtotime($request->pcd)));
                $fromDate = date('Y-m-d', strtotime('-15 days', strtotime($toDate)));
            }else{
                if(isset($request->from_delivery_date) && $request->from_delivery_date != null && isset($request->to_delivery_date) && $request->to_delivery_date != null && date('Y-m-d', strtotime($request->from_delivery_date)) <= date('Y-m-d', strtotime($request->to_delivery_date))){
                    $toDate = date('Y-m-d', strtotime($request->to_delivery_date));
                    $fromDate = date('Y-m-d', strtotime($request->from_delivery_date));
                }else{
                    $data['message'] = 'PCD data mismatch!';
                    return $data;
                }
            }

            $orderQuery = DB::table('mr_order_entry as ord')
                ->select('ord.order_id', 'ord.order_code', 'ord.pcd', 'ord.order_delivery_date', 'ord.order_qty', 's.stl_no', 'ord.prod_unit', 'ord.mr_buyer_b_id as buyer_id')
                ->leftJoin('mr_style as s', 'ord.mr_style_stl_id', 's.stl_id')
                ->whereIn('ord.prod_unit', $request->unit_ids)
                ->whereBetween('ord.pcd', [$fromDate, $toDate])
                ->where('ord.order_qty', '>', 0)
                ->whereIn('ord.mr_buyer_b_id', auth()->user()->buyer_permissions());
            if(isset($request->buyer_ids) && count($request->buyer_ids) > 0){
                $orderQuery->whereIn('ord.mr_buyer_b_id', $request->buyer_ids);
            }
            $getOrders = $orderQuery->orderBy('pcd', 'asc')->get();
            $orderIds = collect($getOrders)->pluck('order_id')->unique(); 

            if ($orderIds->isNotEmpty()) {
                $fabricColors = DB::table('mbm_store_inventory.fabric_color_rolls')
                    ->selectRaw('COALESCE(order_id, gi_order_id) as order_id, SUM(inv_yds) as qty')
                    ->whereIn('order_id', $orderIds)
                    ->orWhere(function ($query) use ($orderIds) {
                        $query->whereIn('gi_order_id', $orderIds)
                              ->whereNull('order_id');
                    })
                    ->groupBy(DB::raw('COALESCE(order_id, gi_order_id)'))
                    ->get();
                $receiveOrdIds = collect($fabricColors)->pluck('order_id')->unique();
                if(count($receiveOrdIds) > 0){
                    $getOrders = collect($getOrders)->whereNotIn('order_id', $receiveOrdIds);
                }
            } else {
                $fabricColors = collect(); 
            }
            
            if(count($getOrders) > 0){
                $ordIds = collect($getOrders)->pluck('order_id')->unique()->toArray();
                // Fetching ord_bom_cost_bk data
                $ord_bom_cost_bk = DB::table('mr_order_bom_costing_booking as b')
                    ->select('b.mr_cat_item_id', 'b.order_id', 'b.uom', 'b.id as bom_cost_bk_id', 'b.consumption', 'b.extra_percent', 'b.garments_qty', 'b.precost_req_qty', 'b.precost_unit_price', 'b.precost_value', DB::raw('CASE WHEN mr_material_category_mcat_id = "1" THEN "Fab" ELSE "Trims" END as main_item'), DB::raw('FORMAT(((consumption / 100) * extra_percent) + consumption, 4) as unit_consumption'), 'b.mr_material_category_mcat_id as cat_id')
                    ->leftJoin('mr_material_sub_cat as sc', 'b.mr_material_category_mcat_id', 'sc.mcat_id')
                    ->whereIn('b.order_id', $ordIds)
                    ->whereIn('sc.msubcat_name', ['Main Fabric', 'Shell Fabric'])
                    ->groupBy('b.id')
                    ->orderBy('mr_material_category_mcat_id', 'asc')
                    ->get();
                $ordBomData = collect($ord_bom_cost_bk)->groupBy('order_id', true)
                    ->map(function($q){
                        return $q->first();
                    })->all();
                $bomIds = collect($ordBomData)->pluck('bom_cost_bk_id')->unique();
                // Fetching booking_details data
                $booking_details = DB::table('mr_booking')
                    ->select('mr_order_bom_costing_booking_id as bom_cost_bk_id', 'booking_consumption', 'mr_booking_id', 'booking_qty')
                    ->whereIn('order_id', $ordIds)
                    ->whereIn('mr_order_bom_costing_booking_id', $bomIds)
                    ->get()
                    ->groupBy('bom_cost_bk_id');
                // Fetching pi_details and related data
                $pi_dtl = DB::table('cm_pi_details as cd')
                    ->leftJoin('cm_pi_master as cm', 'cd.pi_id', 'cm.id')
                    ->select('cd.pi_id', 'cd.mr_order_bom_costing_booking_id as bom_cost_bk_id', 'cd.consumption as pi_consumption', 'cd.pi_qty', 'cd.pi_value', 'cm.btb_status', 'cd.pi_unit_price', 'cd.id as pi_details_id', 'cm.contract_id', 'cm.mr_supplier_sup_id', 'cm.pi_no', 'cm.pi_date')
                    ->whereIn('cd.order_id', $ordIds)
                    ->whereIn('cd.mr_order_bom_costing_booking_id', $bomIds)
                    ->get();
                // dd($pi_dtl);
                // Extracting relevant IDs for subsequent queries
                $piIds = $pi_dtl->pluck('pi_id')->toArray();
                $contractIds = $pi_dtl->pluck('contract_id')->unique()->toArray();
                $pi_details = $pi_dtl->groupBy('bom_cost_bk_id');
                // Fetching related contract data
                // $sales_contract = DB::table('cm_sales_contract as cs')
                //     ->select('cs.id', 'cs.lc_contract_no', 'cf.file_no')
                //     ->leftJoin('cm_file as cf', 'cs.file_no_id', 'cf.id')
                //     ->whereIn('cs.id', $contractIds)
                //     ->get()
                //     ->keyBy('id');

                // Fetching consignment data
                $consignment = DB::table('mbmcomm.import_child as ic')
                    ->select('ic.cm_pi_master_id', 'bm.lc_number', 'bm.lc_date', 'bm.total_amend_amount', 'im.transp_doc_no1 as bl_no', 'im.transp_doc_date as etd_date', 'im.eta_ctg as eta_date')
                    ->leftJoin('mbmcomm.import_master as im', 'ic.import_id', 'im.id')
                    ->leftJoin('mbmcomm.btb_master as bm', 'im.btb_master_id', 'bm.id')
                    ->whereIn('ic.cm_pi_master_id', $piIds)
                    ->get()
                    ->keyBy('cm_pi_master_id');
                $units = DB::table('hr_unit')->pluck('hr_unit_short_name', 'hr_unit_id');
                $buyers = buyer_by_id();
                $getOrders = collect($getOrders)->map(function($p)use($ordBomData, $ord_bom_cost_bk, $booking_details, $pi_details,$consignment, $units, $buyers){
                    $bomInfo = $ordBomData[$p->order_id]??'';
                    $p->bom_cost_bk_id = $ordBomData[$p->order_id]->bom_cost_bk_id??'';
                    $p->booking_no = isset($booking_details[$p->bom_cost_bk_id]) ? $booking_details[$p->bom_cost_bk_id]->pluck('mr_booking_id')->first() : null;
                    $piNo = isset($pi_details[$p->bom_cost_bk_id])?(collect($pi_details[$p->bom_cost_bk_id])->pluck('pi_no')->all()??''):collect([])->all();
                    if(count($piNo) > 0){
                        $p->pi_no = implode(', ', $piNo);
                    }else{
                        $p->pi_no = '';
                    }
                    $p->pi_id = isset($pi_details[$p->bom_cost_bk_id]) ? $pi_details[$p->bom_cost_bk_id][0]->pi_id : null;
                    
                    $p->eta_date = $consignment[$p->pi_id]->eta_date??null;
                    $p->etd_date = $consignment[$p->pi_id]->etd_date??null;
                    $p->prod_unit_name = $units[$p->prod_unit]??null;
                    $p->buyer_name = $buyers[$p->buyer_id]->b_shortname??null;
                    return $p;
                })->sortBy('buyer_id')->values();
            }
            $data['type'] = 'success';
            $data['values'] = [
                'from_date' => $fromDate,
                'to_date' => $toDate,
                'data' => $getOrders,
            ];
        } catch (\Exception $e) {
            $data['message'] = $e->getMessage();
        }
        return response()->json($data);
    }

    public function getOrderAllocation($request)
    {
        $data['type'] = 'error';
        // dd($request->all());
        try {
            $inputDate = date('Y-m-d');
            $pcdFailed = DB::table('line_loading_plan_edge as llp')
                ->select('llp.unit_id',  'llp.line',  'llp.order_no as order_code',  'llp.style_no as stl_no',  'llp.color_name',  'llp.allocated_qty',  'llp.input_date',  'llp.sew_start',  'llp.sew_end',  'llp.po_no',  'o.order_id',  'o.pcd',  'o.order_delivery_date',  'o.order_qty',  'o.prod_unit', 'o.mr_style_stl_id',  'po.po_id',  'po.clr_id', 'po.po_qty', DB::raw("CONCAT_WS('-', o.order_id, po.clr_id) as ord_clr"))
                ->leftJoin('mr_order_entry as o', 'llp.order_no', '=', 'o.order_code')
                ->leftJoin('mr_purchase_order as po', function($join) {
                    $join->on('llp.po_no', '=', 'po.po_no')
                        ->whereColumn('o.order_id', '=', 'po.mr_order_entry_order_id');
                })
                ->whereIn('llp.unit_id', $request->unit_ids)
                // ->whereDate('llp.input_date', '>=', $inputDate)
                ->whereDate('o.pcd', '>=', $inputDate)
                ->where('o.mr_buyer_b_id', $request->buyer_id)
                ->orderBy('o.pcd', 'asc')
                ->orderBy('o.order_id', 'asc')
                // ->where('o.order_id', '16826')
                ->get();
            // dd(collect($pcdFailed));
            $planData = $pcdFailed;
            $nonClrOrd = collect($pcdFailed)->whereNull('clr_id');
            $withClrOrd = collect($pcdFailed)->whereNotNull('clr_id');
            $orderIds = collect($pcdFailed)->pluck('order_id')->unique();
            $fabricColors = collect([]);
            if ($orderIds->isNotEmpty()) {
                $fabricColors = DB::table('mbm_store_inventory.fabric_color_rolls')
                    ->selectRaw('COALESCE(order_id, gi_order_id) as order_id,COALESCE(aw_clr_id, gi_clr_id) as clr_id, art_id, SUM(inv_yds) as qty, "plan" as available, CONCAT_WS("-", COALESCE(order_id, gi_order_id), COALESCE(aw_clr_id, gi_clr_id)) as ord_clr, gi_id')
                    ->whereIn('order_id', $orderIds)
                    ->orWhere(function ($query) use ($orderIds) {
                        $query->whereIn('gi_order_id', $orderIds)
                            ->whereNull('order_id');
                    })
                    // ->groupBy(DB::raw('COALESCE(order_id, gi_order_id)'))
                    ->groupBy(DB::raw('COALESCE(order_id, gi_order_id)'), DB::raw('COALESCE(aw_clr_id, gi_clr_id)'))
                    ->get();

                $receiveOrdIds = collect($fabricColors)->pluck('order_id')->unique();
                $receiveOrdClrIds = collect($fabricColors)->pluck('ord_clr')->unique();
                if(count($receiveOrdClrIds) > 0){
                    // $giIds = collect($fabricColors)->pluck('gi_id')->unique();
                    // $getGiData = DB::table('mbm_store_inventory.gate_in')
                    //     ->whereIn('id', $giIds)
                    //     ->pluck('receive_date', 'id');
                    // $fabricColors = collect($fabricColors)->map(function($q)use($pcdFailed){
                    //     dd($q, $pcdFailed);
                    // });
                    // dd($getGiData);
                    $pcdFailed = collect($pcdFailed)->whereNotIn('ord_clr', $receiveOrdClrIds);
                }
                $fabricColors = collect($fabricColors)->keyBy('ord_clr');
                // dd($fabricColors);
            }
            // dd(collect($pcdFailed));
            $pcdFailedIds = collect($pcdFailed)->pluck('order_id')->unique();
            $bomData = DB::table('mr_order_bom_costing_booking as bom')
                ->select('bom.order_id', 'bom.mr_article_id as art_id', 'bom.id as bom_cost_bk_id')
                ->leftJoin('mr_material_sub_cat as msc', 'bom.mr_material_category_mcat_id', 'msc.mcat_id')
                ->whereIn('bom.order_id', $pcdFailedIds)
                ->whereNotNull('bom.mr_article_id')
                ->whereIn('msc.msubcat_name', ['Shell Fabric', 'Main Fabric'])
                ->get()
                ->keyBy('order_id');
            // dd($bomData);
            $bomIds = collect($bomData)->pluck('bom_cost_bk_id')->unique();
            // Fetching booking_details data
            // $booking_details = DB::table('mr_booking')
            //     ->select('mr_order_bom_costing_booking_id as bom_cost_bk_id', 'booking_consumption', 'mr_booking_id', 'booking_qty')
            //     ->whereIn('order_id', $pcdFailedIds)
            //     ->whereIn('mr_order_bom_costing_booking_id', $bomIds)
            //     ->get()
            //     ->groupBy('bom_cost_bk_id');

            // Fetching pi_details and related data
            $pi_dtl = collect(DB::table('cm_pi_details as cd')
                ->leftJoin('cm_pi_size_details as psd', 'cd.id', '=', 'psd.cm_pi_details_id')
                ->leftJoin('cm_pi_master as cm', 'cd.pi_id', 'cm.id')
                ->select('cd.pi_id', 'cd.mr_order_bom_costing_booking_id as bom_cost_bk_id','cd.order_id', 'cd.pi_value', 'cm.btb_status', 'cd.pi_unit_price', 'cd.id as pi_details_id', 'cm.contract_id', 'cm.mr_supplier_sup_id', 'cm.pi_no', 'cm.pi_date',
                    // 'cd.consumption as pi_consumption', 
                    // 'cd.pi_qty',
                    DB::raw('COALESCE(psd.pi_unit_consumption, cd.consumption) as pi_consumption'), 
                    DB::raw('COALESCE(psd.clr_id, cd.clr_id) as clr_id'),
                    DB::raw('COALESCE(psd.pi_qty, cd.pi_qty) as pi_qty'),
                    DB::raw('CONCAT_WS("-", cd.order_id, COALESCE(psd.clr_id, cd.clr_id)) as ord_clr')
                    )
                ->whereIn('cd.order_id', $pcdFailedIds)
                ->whereIn('cd.mr_order_bom_costing_booking_id', $bomIds)
                ->get());
            // Extracting relevant IDs for subsequent queries
            $piIds = $pi_dtl->pluck('pi_id')->toArray();
            // $contractIds = $pi_dtl->pluck('contract_id')->unique()->toArray();
            // $pi_details = $pi_dtl->groupBy('bom_cost_bk_id');
            $piOrdClrData = $pi_dtl->groupBy('ord_clr', true);
            $piOrdData = $pi_dtl->groupBy('order_id', true);

            // Fetching consignment data
            $consignment = DB::table('mbmcomm.import_child as ic')
                ->select('ic.cm_pi_master_id', 'bm.lc_number', 'bm.lc_date', 'bm.total_amend_amount', 'im.transp_doc_no1 as bl_no', 'im.transp_doc_date as etd_date', 'im.eta_ctg as eta_date')
                ->leftJoin('mbmcomm.import_master as im', 'ic.import_id', 'im.id')
                ->leftJoin('mbmcomm.btb_master as bm', 'im.btb_master_id', 'bm.id')
                ->whereIn('ic.cm_pi_master_id', $piIds)
                ->get()
                ->keyBy('cm_pi_master_id');

            $clrIds = DB::table('mr_purchase_order')
                ->whereIn('mr_order_entry_order_id', $pcdFailedIds)
                ->pluck('clr_id')
                ->unique();
            $getStockFabric = collect([]);
            $getOrd = collect([]);
            $ordPoClr = collect([]);
            $getArticle = article_by_id();
            $getClr = material_color_by_id();
            $units = DB::table('hr_unit')->pluck('hr_unit_short_name', 'hr_unit_id');
            if(count($clrIds) > 0){
                $getStockFabric = DB::table('mbm_store_inventory.fabric_color_rolls as fcr')
                    ->selectRaw('fcr.unit_id, COALESCE(fcr.order_id, fcr.gi_order_id) as order_id, COALESCE(fcr.aw_clr_id, fcr.gi_clr_id) as clr_id, SUM(fcr.inv_yds) as qty, fcr.art_id, "stock" as available')
                    ->leftJoin('mbm_store_inventory.st_inventory as si', 'fcr.roll_no', 'si.roll')
                    ->whereNull('si.roll')
                    ->whereIn('fcr.aw_clr_id', $clrIds)
                    ->orWhere(function ($query) use ($clrIds) {
                        $query->whereIn('fcr.gi_clr_id', $clrIds)
                            ->whereNull('fcr.aw_clr_id');
                    })
                    // ->whereNotNull('gi_order_id')
                    ->groupBy('fcr.unit_id', DB::raw('COALESCE(fcr.order_id, fcr.gi_order_id)'), DB::raw('COALESCE(fcr.aw_clr_id, fcr.gi_clr_id)'))
                    ->get();
                
                $getStockFabric = collect($getStockFabric)->whereNotNull('order_id'); 
                $stockOrdIds = collect($getStockFabric)->pluck('order_id')->unique()->filter();
                
                if(count($stockOrdIds) > 0){
                    $getOrd = DB::table('mr_order_entry as o')
                        ->select('o.order_id', 'o.prod_unit', 'o.order_code', 'o.order_qty', 's.stl_id as mr_style_stl_id', 's.stl_no', 'o.pcd', 'o.order_delivery_date')
                        ->whereIn('o.order_id', $stockOrdIds)
                        ->leftJoin('mr_style as s', 'o.mr_style_stl_id', 's.stl_id')
                        ->get()
                        ->keyBy('order_id');

                    $ordPoClr = DB::table('mr_purchase_order as p')
                        ->select('mr_order_entry_order_id as order_id', DB::raw("CONCAT_WS('-', mr_order_entry_order_id, clr_id) as ord_clr"), DB::raw('SUM(po_qty) as clr_qty'))
                        ->whereIn('p.mr_order_entry_order_id', $stockOrdIds)
                        ->groupBy('mr_order_entry_order_id', 'clr_id')
                        ->get();
                    
                    // $getStockFabric = collect($getStockFabric)->map(function($q)use($getOrd, $getArticle, $getClr, $ordPoClr, $units){
                    //     $ord = $getOrd[$q->order_id]??'';
                    //     $ordClr = $ordPoClr[$q->order_id.'-'.$q->clr_id]??'';
                    //     $q->clr_qty = $ordClr != ''?$ordClr->clr_qty:'-';
                    //     if($ord != ''){
                    //         if ($q instanceof \Illuminate\Support\Collection) {
                    //             $q = $q->merge($ord);
                    //         } else {
                    //             $q = (object) array_merge((array) $q, (array) $ord);
                    //         }
                    //     }
                    //     $q->color_name = ($getClr[$q->clr_id]->clr_name??'');
                    //     $q->addt_color_name = $getClr[$q->clr_id]->clr_addt_name??'';
                    //     $q->prod_unit_name = $units[$q->unit_id]??'';
                    //     $q->art_name = $getArticle[$q->art_id]->art_name??'';
                    //     $q->fixed = false;
                    //     return $q;
                    // });
                }
            }
            if(count($getStockFabric) > 0){
                $stockAvailFabric = collect($planData)->merge($getStockFabric);
            }else{
                $stockAvailFabric = $planData;
            }
            // dd($stockAvailFabric);
            $maxDays = date('Y-m-d', strtotime('+1 days'));
            $stockAvailFabric = collect($stockAvailFabric)->map(function($q)use($fabricColors, $getOrd, $getArticle, $getClr, $ordPoClr, $units, $bomData, $maxDays, $piOrdClrData, $piOrdData, $consignment){
                $q->fixed = true;
                if(isset($q->available)){
                    $q->fixed = false;
                    $ord = $getOrd[$q->order_id]??'';
                    $ordClr = $ordPoClr[$q->order_id.'-'.$q->clr_id]??'';
                    $q->clr_qty = $ordClr != ''?$ordClr->clr_qty:'-';
                    if($ord != ''){
                        if ($q instanceof \Illuminate\Support\Collection) {
                            $q = $q->merge($ord);
                        } else {
                            $q = (object) array_merge((array) $q, (array) $ord);
                        }
                    }
                    $q->color_name = ($getClr[$q->clr_id]->clr_name??'');
                    $q->addt_color_name = $getClr[$q->clr_id]->clr_addt_name??'';
                    $q->prod_unit_name = $units[$q->unit_id]??'';
                    $q->art_name = $getArticle[$q->art_id]->art_name??'';
                    $q->line = '-';
                    $q->allocated_qty = '-';
                    $q->input_date = '-';
                    $q->input_date = '-';
                    $q->sew_start = '-';
                    $q->sew_end = '-';
                }else{
                    $q->prod_unit_name = $units[$q->prod_unit]??'';
                    if(isset($fabricColors[$q->order_id.'-'.$q->clr_id]) && ($fabricColors[$q->order_id.'-'.$q->clr_id]->qty??0) > 0){
                        $q->art_id = $fabricColors[$q->order_id.'-'.$q->clr_id]->art_id??'';
                        $q->fixed = false;
                    }
                    $q->art_id = !isset($q->art_id)?'':$q->art_id;
                    if($q->art_id == ''){
                        $q->art_id = isset($bomData[$q->order_id])?($bomData[$q->order_id]->art_id??''):'';
                    }
                    $q->qty = isset($fabricColors[$q->order_id.'-'.$q->clr_id])?($fabricColors[$q->order_id.'-'.$q->clr_id]->qty??0):0;
                    $q->addt_color_name = $getClr[$q->clr_id]->clr_addt_name??'';
                    $q->art_name = $getArticle[$q->art_id]->art_name??'';
                }
                $q->clr_art = $q->clr_id.'-'.$q->art_id;
                $q->red_zone = 0;
                if($q->fixed){
                    if($maxDays >= date('Y-m-d', strtotime($q->pcd))){
                        $q->red_zone = 1;
                        $q->clr_art = $q->clr_id.'-'.$q->art_id.'-1';
                    }
                }
                
                $q->label_name = $q->color_name.'(Qty: '.($q->po_qty??($q->clr_qty??0)).')';
                $q->pi_no = '';
                $q->pi_consumption  = '';
                $q->pi_qty = '';
                $q->etd_date = '';
                $q->eta_date = '';
                if($q->qty == 0 && $q->clr_id != null && isset($piOrdData[$q->order_id])){
                    $piInfo = collect($piOrdData[$q->order_id]);
                    $q->pi_no = implode(', ', array_unique(array_column($piInfo->toArray(), 'pi_no')));
                    $pi_id = $piInfo->first()->pi_id;
                    $q->pi_consumption = $piInfo->avg('pi_consumption')??0;
                    $q->pi_qty = $piInfo->sum('pi_qty')??0;
                    $q->eta_date = $consignment[$pi_id]->eta_date??null;
                    $q->etd_date = $consignment[$pi_id]->etd_date??null;
                }
                return $q;
            })->sortBy(function ($item) {
                return [$item->pcd ?? INF, $item->clr_art ?? INF];
            })->values();
            // dd($stockAvailFabric);
            $getData = collect($stockAvailFabric)->groupBy('clr_art', true)
                ->map(function($q){
                    $p = (object)[];
                    $obj = collect($q)->first();
                    $p->color_name = $obj->color_name;
                    $p->addt_color_name = $obj->addt_color_name;
                    $p->addt_color_short = Str::limit($obj->addt_color_name, 15);
                    $p->art_name = Str::limit($obj->art_name, 25);
                    $p->art_full_name = $obj->art_name;
                    $p->total_rows = collect($q)->count()+1??1;
                    $p->values = $q;
                    $p->plan_status = collect($q)->whereNotNull('input_date')->where('input_date', '!=', '-')->count() > 0?1:0;
                    $p->archive_status = collect($q)->whereNotNull('input_date')->where('input_date', '!=', '-')->where('qty', '>', 0)->count() > 0?1:0;
                    $p->failed_status = collect($q)->whereNotNull('input_date')->where('input_date', '!=', '-')->where('qty', 0)->where('red_zone', 1)->count() > 0?1:0;
                    $p->can_failed_status = collect($q)->whereNotNull('input_date')->where('input_date', '!=', '-')->where('qty', 0)->where('red_zone', 0)->count() > 0?1:0;
                    $p->provisional_status = collect($q)->whereNotNull('input_date')->where('input_date', '!=', '-')->whereNull('clr_id')->count() > 0?1:0;
                    $p->provisional_failed_status = collect($q)->whereNotNull('input_date')->where('input_date', '!=', '-')->whereNull('clr_id')->where('red_zone', 1)->count() > 0?1:0;
                    $p->provisional_can_failed_status = collect($q)->whereNotNull('input_date')->where('input_date', '!=', '-')->whereNull('clr_id')->where('red_zone', 0)->count() > 0?1:0;
                    // if($p->plan_status > 0 || $p->archive_status > 0 || $p->failed_status > 0 || $p->can_failed_status > 0 || $p->provisional_status > 0 || $p->provisional_failed_status > 0 || $p->provisional_can_failed_status > 0){
                    //     return $p;
                    // }
                    return $p;
                });
                // ->filter()->values();
            // dd($getData);
            $orderClrData = collect($stockAvailFabric)->groupBy('order_id', true)->map(function ($order)use($getClr) {
                $ord = collect($order)->first();
                $p = (object)[];
                
                $p->order_id = $ord->order_id;
                $p->order_code = $ord->order_code;
                $p->stl_no = $ord->stl_no;
                $p->order_qty = $ord->order_qty;
                $p->mr_style_stl_id = $ord->mr_style_stl_id;
                $p->clr_data = $order;
                $p->clr_info = collect($p->clr_data)->unique('color_name')->map(function ($q)use($getClr) {
                    $p = (object)[];
                    $p->clr_id = $q->clr_id;
                    $p->clr_name = $q->color_name;
                    $p->addt_clr_name = $getClr[$p->clr_id]->clr_addt_name??'';
                    $p->label_name = $q->color_name.'(Qty: '.($q->po_qty??($q->clr_qty??0)).')';
                    $p->clr_qty = ($q->po_qty??($q->clr_qty??0));
                    return $p;
                })->values()->all();
                return $p;
            });

            $chartData = [
                'failed' => collect($stockAvailFabric)->where('fixed', true)->where('red_zone', 1)->count()??0,
                'can_failed' => collect($stockAvailFabric)->where('fixed', true)->where('red_zone', 0)->count()??0,
                'plan' => count($planData),
                'archive' => count($planData) - (collect($stockAvailFabric)->where('fixed', true)->count()??0),
                'plan_not_update' => collect($planData)->whereNull('clr_id')->count()??0,
            ];
            
            $data['type'] = 'success';
            $data['values'] = [
                'stock_plan_data' => $getData,
                // 'stock_data' => $getStockFabric,
                'chart_data' => $chartData,
                'pcd_failed' => $pcdFailed,
                'plan_data' => $planData,
                'order_color' => $orderClrData
            ];

        } catch (\Exception $e) {
            $data['message'] = $e->getMessage();
        }
        return response()->json($data);
    }

    public function filter(Request $request)
    {
        $data['type'] = 'error';
        try {
            // dd($request->all());
            $data = $request->data;
            if($request->search == 'Failed'){
                $result = collect($data)->filter(function ($item) {
                    return $item['failed_status'] == 1 || $item['provisional_failed_status'] == 1;
                })->all();
            } elseif ($request->search == 'Can be Failed') {
                $result = collect($data)->filter(function ($item) {
                    return $item['can_failed_status'] == 1 || $item['provisional_can_failed_status'] == 1;
                })->all();
            }  elseif ($request->search == 'Plan') {
                $result = collect($data)->where('plan_status', 1)->all();
            } elseif ($request->search == 'Archive') {
                $result = collect($data)->where('archive_status', 1)->all();
            } elseif ($request->search == 'Provisional') {
                $result = collect($data)->where('provisional_status', 1)->all();
            } else {
                $result = collect($data)->all();
            }
            $data = [
                'type' => 'success',
                'values' => $result
            ];
        } catch (\Exception $e) {
            $data['message'] = $e->getMessage();
        }
        return response()->json($data);
    }
}
