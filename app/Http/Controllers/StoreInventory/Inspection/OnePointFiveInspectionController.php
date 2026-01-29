<?php

namespace App\Http\Controllers\StoreInventory\Inspection;

use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use App\Models\StoreInventory\AccessoriesInspection;
use App\Models\StoreInventory\AccessoriesInspectionSummary;
use App\Http\Resources\StoreInventory\AccessoriesListResource;

class OnePointFiveInspectionController extends Controller
{
    public function index()
    {
        return view('store_inventory.inspection.one-point-five-inspection');
    }

    private function _improvedLsit(Request $request)
    {
        $start = microtime(true);

        $limit = $request->limit == "All" ? -1 : ($request->limit ?? 15);

        $query = DB::table('mbm_store_inventory.st_accessories_inspection_summary as a')
            ->leftJoin('mbm_store_inventory.gate_in_details as gd','a.gi_child_id','gd.id')
            ->leftJoin('mbmcomm.import_child_item_details as pid', 'gd.import_child_details_id', 'pid.id')
            ->leftJoin('mr_cat_item as i','a.mr_cat_item_id','i.id')
            ->leftJoin('mr_order_entry as o','a.order_id','o.order_id')
            ->leftJoin('mbm_store_inventory.st_inspection_master as m', function($join) {
                $join->on('a.inspection_id', 'm.id')->where('m.type', '<>', 1);
            })
            ->leftJoin('mbm_store_inventory.gate_in as g','gd.gate_in_id','g.id')
            ->leftJoin('cm_pi_details as cpd', 'cpd.id', 'gd.cm_pi_details_id')
            ->leftJoin('mr_order_bom_costing_booking as bomb', 'bomb.id', 'cpd.mr_order_bom_costing_booking_id')
            ->leftJoin('mr_material_color as mmc', 'gd.clr_id', 'mmc.clr_id')
            ->leftJoin('mr_article as art', 'bomb.mr_article_id', 'art.id')
            ->leftJoin('mr_style AS s', 'a.stl_id', 's.stl_id')
            ->leftJoin('mr_tape_color AS t', 'a.tape_id', 't.id')
            ->leftJoin('mr_supplier_shades AS sh', 'a.shade_id', 'sh.id')
            ->leftJoin('mr_buyer AS b', 'g.mr_buyer_b_id', 'b.b_id')
            ->leftJoin('mr_supplier AS sp', 'g.mr_supplier_id', 'sp.sup_id')
            ->leftJoin('uom AS um', 'gd.pi_uom_id', 'um.id')
            ->leftJoin('hr_unit AS h', 'g.unit_id', 'h.hr_unit_id')
            ->leftJoin('users as u','a.inspected_by','u.id')
            ->when($request->challan_no, function($q) use ($request) { 
                $q->where('g.id',$request->challan_no);
            })
            ->when($request->acc_code, function($q) use ($request) { 
                $q->where('a.acc_code','LIKE',"%{$request->acc_code}%");
            })
            ->when($request->from_date && $request->to_date, function($q) use ($request) {
                $q->whereBetween('a.inspection_date',[$request->from_date,$request->to_date]);
            })
            ->when($request->unit, function($q) use ($request) { 
                $q->where('h.hr_unit_short_name','LIKE','%'.$request->unit.'%');
            })
            ->when($request->buyer, function($q) use ($request) { 
                $q->where('b.b_shortname','LIKE','%'.$request->buyer.'%');
            })
            ->when($request->supplier, function($q) use ($request) { 
                $q->where('sp.sup_name','LIKE','%'.$request->supplier.'%');
            })
            ->when($request->item, function($q) use ($request) { 
                $q->where('i.item_name','LIKE','%'.$request->item.'%');
            })
            ->when($request->order, function($q) use ($request) { 
                $q->where('o.order_code','LIKE','%'.$request->order.'%');
            })
            ->when($request->style, function($q) use ($request) { 
                $q->where('s.stl_no','LIKE','%'.$request->style.'%');
            })
            ->when($request->color, function($q) use ($request) {
                $q->where(function($q2) use ($request) {
                    $q2->where('mmc.clr_name','LIKE','%'.$request->color.'%')
                    ->orWhere('mmc.clr_code','LIKE','%'.$request->color.'%')
                    ->orWhere('mmc.clr_addt_name','LIKE','%'.$request->color.'%');
                });
            })
            ->when($request->art_name, function($q) use ($request) { 
                $q->where('art.art_name','LIKE','%'.$request->art_name.'%');
            })
            ->when($request->tap_color, function($q) use ($request) { 
                $q->where('t.tape_color','LIKE','%'.$request->tap_color.'%');
            })
            ->when($request->shade, function($q) use ($request) { 
                $q->where('sh.shade_name','LIKE','%'.$request->shade.'%');
            })
            ->when($request->status == 1, function($q) use ($request) { 
                $q->where('a.one_pt_five_status', 1);
            })
            // Po Filter (Omee)
            ->when($request->po, function ($q) use ($request) {
                $q->whereExists(function ($sub) use ($request) {
                    $sub->select(DB::raw(1))
                        ->from('mbm_store_inventory.st_accessories_details as sad2')
                        ->join('mr_purchase_order as po2', 'po2.po_id', '=', 'sad2.po_id')
                        ->whereColumn('sad2.gate_in_details_id', 'gd.id')
                        ->where('po2.po_no', 'LIKE', '%' . $request->po . '%');
                });
            })
            ->when($request->status == 2, function($q) use ($request) { 
                $q->whereNull('a.one_pt_five_status');
            });

        // ✅ Subquery to collapse PO duplicates
        $poSub = DB::table('mbm_store_inventory.st_accessories_details as sad')
            ->join('mr_purchase_order as po','po.po_id','=','sad.po_id')
            ->select(
                'sad.gate_in_details_id',
                DB::raw('MIN(po.po_no) as po_no'),
                DB::raw('MIN(po.po_id) as po_id')
            )
            ->groupBy('sad.gate_in_details_id');

        $query->leftJoinSub($poSub, 'p', function($join) {
            $join->on('gd.id', '=', 'p.gate_in_details_id');
        });

        $query->select(
            'gd.id as gate_in_details_id',
            'art.art_name','a.id','a.acc_code','a.checked_qty','a.total_one_pt_five','a.barcode_status',
            'o.order_id','o.order_code','b.b_shortname','sp.sup_name','s.stl_no','t.tape_color','sh.shade_name',
            'gd.clr_id','mmc.clr_name','mmc.clr_code','mmc.clr_addt_name',
            DB::raw("CONCAT_WS('-', gd.clr_id, o.order_id) as clr_odr_grp"),
            DB::raw("CASE WHEN a.inspection_result = '1' THEN 'Pass'  
                        WHEN a.inspection_result = '2' THEN 'Fail' ELSE '' END AS inspection_result"),
            DB::raw("CASE WHEN a.inspection_result = '1' THEN 'bg-success'  
                        WHEN a.inspection_result = '2' THEN 'bg-danger' ELSE '' END AS inspection_result_bg"),
            'g.challan_no',
            DB::raw('DATE_FORMAT(a.inspection_date,"%d-%b-%Y") AS inspection_date'),
            'h.hr_unit_short_name',
            'a.one_pt_five_status',
            'i.item_name','i.item_code',
            'a.received_qty as receive_qty',
            'u.name',
            'a.po_id',
            'p.po_no',
            'p.po_id as linked_po_id'
        )
        ->orderByDesc('a.id');

        // ✅ Run once (paginate or get)
        $results = $limit == -1 ? $query->get() : $query->paginate($limit);

        $end = microtime(true);
        $executionTime = $end - $start;

        return array_merge(
            AccessoriesListResource::collection($results)->response()->getData(true),
            ['execution_time' => $executionTime]
        );

    }

    function list(Request $request)
    {
        $data['type'] = 'error';
        try {
            return $this->_improvedLsit($request);
            // $start = microtime(true);
            // $limit = 15;
            // if($request->has('limit') && !empty($request->limit)) {
            //     $limit = $request->limit == "All" ? -1 : $request->limit;
            // }
            // $from_date = $to_date = "";
            // $challan_no = $request->has('challan_no') && !empty($request->challan_no) ? $request->challan_no : '';

            // $acc_code = $request->has('acc_code') && !empty($request->acc_code) ? $request->acc_code : '';
            // if($request->has('from_date') && $request->has('to_date')) {
            //     if(!empty($request->from_date) && !empty($request->to_date))
            //     {
            //         $from_date = $request->from_date;
            //         $to_date = $request->to_date;
            //     }
            // }
            // $query = DB::table('mbm_store_inventory.st_accessories_inspection_summary as a')
            //             ->leftJoin('mbm_store_inventory.gate_in_details as gd','a.gi_child_id','gd.id')
            //             ->leftJoin('mbmcomm.import_child_item_details as pid', 'gd.import_child_details_id', 'pid.id')
            //             ->leftJoin('mr_cat_item as i','a.mr_cat_item_id','i.id')
            //             ->leftJoin('mr_order_entry as o','a.order_id','o.order_id')
            //             ->leftJoin('mbm_store_inventory.st_inspection_master as m', function($join) {
            //                 $join->on('a.inspection_id', 'm.id')->where('m.type', '<>', 1);
            //             })
            //             ->leftJoin('mbm_store_inventory.gate_in as g','gd.gate_in_id','g.id')
            //             ->leftJoin('cm_pi_details as cpd', 'cpd.id', 'gd.cm_pi_details_id')
            //             ->leftJoin('mr_order_bom_costing_booking as bomb', 'bomb.id', 'cpd.mr_order_bom_costing_booking_id')
            //             ->leftJoin('mr_material_color as mmc', 'gd.clr_id', 'mmc.clr_id')
            //             ->leftJoin('mr_article as art', 'bomb.mr_article_id', 'art.id')
            //             ->leftJoin('mr_style AS s', 'a.stl_id', 's.stl_id')
            //             ->leftJoin('mr_tape_color AS t', 'a.tape_id', 't.id')
            //             ->leftJoin('mr_supplier_shades AS sh', 'a.shade_id', 'sh.id')
            //             ->leftJoin('mr_buyer AS b', 'g.mr_buyer_b_id', 'b.b_id')
            //             ->leftJoin('mr_supplier AS sp', 'g.mr_supplier_id', 'sp.sup_id')
            //             ->leftJoin('uom AS um', 'gd.pi_uom_id', 'um.id')
            //             ->leftJoin('hr_unit AS h', 'g.unit_id', 'h.hr_unit_id')
            //             ->leftJoin('users as u','a.inspected_by','u.id')
            //             ->when($challan_no,function($q) use ($challan_no){
            //                 $q->where('g.id',$challan_no);
            //             })
            //             ->when($acc_code,function($q) use ($acc_code){
            //                 $q->where('a.acc_code','LIKE',"%{$acc_code}%");
            //             })
            //             ->when($from_date && $to_date, function($q) use ($from_date,$to_date){
            //                 $q->whereBetween('a.inspection_date',[$from_date,$to_date]);
            //             });

            // if ($request->has('unit') && strlen($request->unit) > 0) {
            //     $query = $query->where('h.hr_unit_short_name','LIKE','%'.$request->unit.'%');
            // }

            // if ($request->has('buyer') && strlen($request->buyer) > 0) {
            //     $query = $query->where('b.b_shortname','LIKE','%'.$request->buyer.'%');
            // }

            // if ($request->has('supplier') && strlen($request->supplier) > 0) {
            //     $query = $query->where('sp.sup_name','LIKE','%'.$request->supplier.'%');
            // }

            // if ($request->has('item') && strlen($request->item) > 0) {
            //     $query = $query->where('i.item_name','LIKE','%'.$request->item.'%');
            // }

            // if ($request->has('order') && strlen($request->order) > 0) {
            //     $query = $query->where('o.order_code','LIKE','%'.$request->order.'%');
            // }

            // if ($request->has('style') && strlen($request->style) > 0) {
            //     $query = $query->where('s.stl_no','LIKE','%'.$request->style.'%');
            // }
            
            // if ($request->has('color') && strlen($request->color) > 0) {
            //     $query = $query->where('mmc.clr_name','LIKE','%'.$request->color.'%')
            //                     ->orWhere('mmc.clr_code','LIKE','%'.$request->color.'%')
            //                     ->orWhere('mmc.clr_addt_name','LIKE','%'.$request->color.'%');
            // }

            // if ($request->has('po') && strlen($request->po) > 0) {
            //     $poIds = DB::table("mr_purchase_order as po")->select('po_id')->where('po_no', 'LIKE', '%'.$request->po.'%')->get()->pluck('po_id')->toArray();
            //     if (count($poIds) > 0) {
            //         $gateInDetailsIds = DB::table("mbm_store_inventory.st_accessories_details as sad")
            //                                 ->distinct()
            //                                 ->select( "sad.gate_in_details_id")
            //                                 ->whereIn('sad.po_id', $poIds)->get()->pluck('gate_in_details_id')->toArray();
            //     // dd($gateInDetailsIds);
                    
            //         if (count($gateInDetailsIds) > 0) {
            //             $query->whereIn("gd.id", $gateInDetailsIds);
            //         }
            //     } else {
            //         $query->where("gd.id", NULL);
            //     }
            // }

            // if ($request->has('art_name') && strlen($request->art_name) > 0) {
            //     $query = $query->where('art.art_name','LIKE','%'.$request->art_name.'%');
            // }

            // if ($request->has('tap_color') && strlen($request->tap_color) > 0) {
            //     $query = $query->where('t.tape_color','LIKE','%'.$request->tap_color.'%');
            // }

            // if ($request->has('shade') && strlen($request->shade) > 0) {
            //     $query = $query->where('sh.shade_name','LIKE','%'.$request->shade.'%');
            // }

            // if ($request->has('status') && $request->status == 1) {
            //     $query = $query->where('a.one_pt_five_status', 1);
            // }

            // if ($request->has('status') && $request->status == 2) {
            //     $query = $query->where('a.one_pt_five_status', NULL);
            // }

            // $query = $query->distinct();
            
            // $query = $query->select('gd.id as gate_in_details_id',
            //                     'art.art_name','a.id','a.acc_code','a.checked_qty','a.total_one_pt_five', 'a.barcode_status', 'o.order_id', 'o.order_code','b.b_shortname','sp.sup_name','s.stl_no','t.tape_color','sh.shade_name',
            //                     'gd.clr_id', 'o.order_id','mmc.clr_name','mmc.clr_code','mmc.clr_addt_name',
            //                 DB::raw("CONCAT_WS('-', gd.clr_id, o.order_id) as clr_odr_grp"),
            //                 DB::raw("CASE WHEN a.inspection_result = '1' THEN 'Pass'  WHEN a.inspection_result = '2' THEN 'Fail' ELSE '' END AS inspection_result"),
            //                 DB::raw("CASE WHEN a.inspection_result = '1' THEN 'bg-success'  WHEN a.inspection_result = '2' THEN 'bg-danger' ELSE '' END AS inspection_result_bg"),
            //                 'g.challan_no',DB::raw('DATE_FORMAT(a.inspection_date,"%d-%b-%Y") AS inspection_date'),'h.hr_unit_short_name',
            //                 'a.one_pt_five_status','i.item_name', 'i.item_code','a.received_qty as receive_qty','u.name', 'a.po_id')
            //                 ->orderByDesc('a.id');

            // $odrs = [];
            // $gate_in_ids = [];
            // $query->get()->map(function ($row) use (&$odrs, &$gate_in_ids) {
            //     if ($row->order_id != 0) {
            //         $odrs[] = $row->order_id;
            //     }

            //     $gate_in_ids[$row->gate_in_details_id] = $row->gate_in_details_id;
            // });
            // $getPos = DB::table("mbm_store_inventory.st_accessories_details as sad")
            //     ->select("po.po_no", 'sad.order_id', 'po.po_id')
            //     ->join("mr_purchase_order as po", "po.po_id", "sad.po_id")
            //     ->whereIn('sad.gate_in_details_id', $gate_in_ids)->get();
            // $ordPos = $getPos->keyBy('order_id')->toArray();
            // $pos = $getPos->keyBy('po_id')->toArray();
            // // dd($query->get(), $pos);
            // $results = collect($query->get())->map(function ($x, $key) use ($ordPos, $pos) {
            //     if($x->po_id != null && $x->po_id != 0){
            //         $x->po_no = $pos[$x->po_id]->po_no ?? null;
            //     }else{
            //         $x->po_no = $ordPos[$x->order_id]->po_no ?? null;
            //         $x->po_id = $ordPos[$x->order_id]->po_id ?? null;
            //     }
            //     return $x;
            // })->filter()->values();
            // // dd($results);
            // if($limit == -1)
            // {
            //     $limit = $results->count();
            // }
            
            // $results = $results->paginate($limit);
            // $end = microtime(true); // End time
            // $executionTime = $end - $start; // Time in seconds
            
            // // return AccessoriesListResource::collection($results);
            // return array_merge(
            //     AccessoriesListResource::collection($results)->response()->getData(true),
            //     [
            //         'execution_time'    => $executionTime // Time in seconds
            //     ]
            // );
        } catch (\Throwable $th) {
            $data['message'] = $th->getMessage();
            return response()->json($data);
        }
    }

    protected function sample_plan_qty($qty,$buyer_id=null){
        switch ($qty) {
            case $qty >= 0 && $qty <= 280:
                return ['checked_qty'=>$buyer_id == 68 ? round($qty * 0.05) : 13,'accept_point'=>0];
                break;
            case $qty >= 281 && $qty <= 1200:
                return ['checked_qty'=>$buyer_id == 68 ? round($qty * 0.05) : 32,'accept_point'=>1];
                break;
            case $qty >= 1201 && $qty <= 3200:
                return ['checked_qty'=>$buyer_id == 68 ? round($qty * 0.05) : 50,'accept_point'=>2];
                break;
            case $qty >= 3201 && $qty <= 10000:
                return ['checked_qty'=>$buyer_id == 68 ? round($qty * 0.05) : 80,'accept_point'=>3];
                break;
            case $qty >= 10001 && $qty <= 35000:
                return ['checked_qty'=>$buyer_id == 68 ? round($qty * 0.05) : 125,'accept_point'=>5];
                break;
            case $qty >= 35001 && $qty <= 150000:
                return ['checked_qty'=>$buyer_id == 68 ? round($qty * 0.05) : 200,'accept_point'=>7];
                break;
            case $qty >= 150001 && $qty <= 500000:
                return ['checked_qty'=>$buyer_id == 68 ? round($qty * 0.05) : 315,'accept_point'=>10];
                break;
            default:
            return ['checked_qty'=>$buyer_id == 68 ? round($qty * 0.05) : 500,'accept_point'=>14];
                break;
        }
    }

    protected function sample_plan_list($receive_qty,$buyer_id = null)
    {
        return [
           ['lot_qty' => '0 - 280','checked_qty'=> $buyer_id == 68 && ($receive_qty >= 0 && $receive_qty <= 280) ? round($receive_qty * 0.05) : 13,'accept_point'=>0,'reject'=>1],
           ['lot_qty' => '281 - 1200','checked_qty'=>$buyer_id == 68 && ($receive_qty >= 281 && $receive_qty <= 1200) ? round($receive_qty * 0.05) : 32,'accept_point'=>1,'reject'=>2],
           ['lot_qty' => '1201 - 3200','checked_qty'=>$buyer_id == 68 && ($receive_qty >= 1201 && $receive_qty <= 3200) ? round($receive_qty * 0.05) : 50,'accept_point'=>2,'reject'=>3],
           ['lot_qty' => '3201 - 10000','checked_qty'=>$buyer_id == 68 && ($receive_qty >= 3201 && $receive_qty <= 10000) ? round($receive_qty * 0.05) : 80,'accept_point'=>3,'reject'=>4],
           ['lot_qty' => '10001 - 35000','checked_qty'=>$buyer_id == 68 && ($receive_qty >= 10001 && $receive_qty <= 35000) ? round($receive_qty * 0.05) : 125,'accept_point'=>5,'reject'=>6],
           ['lot_qty' => '35001 - 150000','checked_qty'=>$buyer_id == 68 && ($receive_qty >= 35001 && $receive_qty <= 150000) ? round($receive_qty * 0.05) : 200,'accept_point'=>7,'reject'=>8],
           ['lot_qty' => '150001 - 500000','checked_qty'=>$buyer_id == 68 && ($receive_qty >= 150001 && $receive_qty <= 500000) ? round($receive_qty * 0.05) : 315,'accept_point'=>10,'reject'=>11],
           ['lot_qty' => '500001 - Over','checked_qty'=>$buyer_id == 68 && $receive_qty >= 500001 ? round($receive_qty * 0.05) : 500,'accept_point'=>14,'reject'=>15],
        ];
    }

    public function updateInspectionDate(Request $request, AccessoriesInspectionSummary $summary) 
    {
        try {
            $summary->inspection_date = $request->inspection_date;
            $summary->save();

            return response()->json(['status' => 'success', 'message' => 'Inspection date has been updated!'], 200);
        } catch (Exception $e) {
            return response()->json(['status' => 'error', 'message' => $e->getMessage()], 400);
        }
    }

    public function inspection_data($barcode)
    {
        $status = 400;
        $data['type'] = 'error';
        try {
            // DB::enableQueryLog();
            $inspection_data =  DB::table('mbm_store_inventory.st_accessories_inspection_summary as a')
                ->leftJoin('mbm_store_inventory.gate_in_details as gd','a.gi_child_id','gd.id')
                ->leftJoin('mbmcomm.import_child_item_details as pid', 'gd.import_child_details_id', 'pid.id')
                ->leftJoin('mr_cat_item as i','a.mr_cat_item_id','i.id')
                // ->leftJoin('mr_order_entry as o','gd.order_id','o.order_id')
                // ->leftJoin('mr_purchase_order as po', 'gd.order_id', 'po.mr_order_entry_order_id')
                ->leftJoin('mbm_store_inventory.st_inspection_master as m','a.inspection_id','m.id')
                ->leftJoin('mbm_store_inventory.gate_in as g','m.gi_id','g.id')
                ->leftJoin('mbm_store_inventory.gate_in_details as gid', 'gid.gate_in_id', 'g.id')
                ->leftJoin('cm_pi_details as cpd', 'cpd.id', 'gid.cm_pi_details_id')
                ->leftJoin('mr_order_bom_costing_booking as bomb', 'bomb.id', 'cpd.mr_order_bom_costing_booking_id')
                ->leftJoin('mr_style AS s', 'a.stl_id', 's.stl_id')
                ->leftJoin('mr_buyer AS b', 'g.mr_buyer_b_id', 'b.b_id')
                ->leftJoin('mr_supplier AS sp', 'g.mr_supplier_id', 'sp.sup_id')
                ->leftJoin('uom AS um', 'gd.pi_uom_id', 'um.id')
                ->leftJoin('hr_unit AS h', 'g.unit_id', 'h.hr_unit_id')
                ->leftJoin('users as u','a.inspected_by','u.id')
                ->leftJoin('mbmcomm.import_master as im','g.import_master_id','im.id')
                ->leftJoin('mbmcomm.btb_master as btb','im.btb_master_id','btb.id')
                ->leftJoin('cm_file as file','btb.file_id','file.id')
                ->leftJoin('mr_material_color as mmc', 'gd.clr_id', 'mmc.clr_id')
                ->where(function($q){
                    $q->where('m.type','LIKE',"%2%")
                    ->orWhere('m.type','LIKE',"%3%");
                })
                ->where('a.acc_code',$barcode)
                ->select(DB::raw("false as inspection_date_editing"), 'a.id','a.acc_code','a.inspection_id','a.checked_qty','a.total_one_pt_five', 'gd.id as gate_in_details_id', 'mmc.clr_name','mmc.clr_code','mmc.clr_addt_name', 'b.b_shortname as buyer','sp.sup_name as supplier', 'a.inspection_result',
                DB::raw("CASE WHEN a.inspection_result = '1' THEN 'bg-success'  WHEN a.inspection_result = '2' THEN 'bg-danger' ELSE '' END AS inspection_result_bg"),
                DB::raw("CASE WHEN a.metal_detect_result = '1' THEN 'bg-success'  WHEN a.metal_detect_result = '2' THEN 'bg-danger' ELSE '' END AS metal_detect_result_bg"),
                'g.challan_no','a.inspection_date','h.hr_unit_short_name','g.stl_description','g.construction','s.stl_no', 'a.one_pt_five_status','i.item_name','a.received_qty as receive_qty','file.file_no','a.note','a.metal_detect_result','a.total_critical_pt', 'a.total_major_pt','a.total_minor_pt','g.inv_no','gd.import_child_pi_qty','u.name','h.hr_unit_logo','b.b_id', 'a.order_id')->first();
            // dd($inspection_data);
            $pos = DB::table("mbm_store_inventory.st_accessories_details as sad")
                ->select("po.po_no", "sad.gate_in_details_id", "o.order_code", 'o.order_id')
                ->join("mr_purchase_order as po", "po.po_id", "sad.po_id")
                ->join("mr_order_entry as o", "o.order_id", "po.mr_order_entry_order_id")
                ->where('sad.gate_in_details_id', $inspection_data->gate_in_details_id)->get()->keyBy('order_id')->toArray();
                        
            if (count($pos) > 0) {
                $inspection_data->po_no = $pos[$inspection_data->order_id]->po_no??'';
                $inspection_data->order_code = $pos[$inspection_data->order_id]->order_code??'';
            }

            if($inspection_data)
            {
                $inspection_data->inspection_date = $inspection_data->inspection_date ?? date('Y-m-d');

                $sample_plan_data = $this->sample_plan_qty($inspection_data->receive_qty,$inspection_data->b_id);


                if($inspection_data->inspection_result == 0)
                {
                    $inspection_data->checked_qty = $sample_plan_data['checked_qty'];
                }
                $inspection_data->accept_point = $sample_plan_data['accept_point'];


                $checked_points = DB::table('mbm_store_inventory.st_acc_one_pt_five_points')
                ->selectRaw('id, inspection_id, ins_acc_id, check_point_id, critical, major, minor,description')
                ->where('ins_acc_id',$inspection_data->id)
                ->get();

                $checked_points = !$checked_points->isEmpty() ? collect($checked_points)->groupBy('check_point_id')->all() : [];

                $inspection_data->check_points = collect(DB::table('mbm_store_inventory.st_accessories_check_point')
                ->select('id','name')->where('status',1)->orderBy('id','asc')->get())
                ->map(function($q) use ($checked_points,$inspection_data){
                    $fd = (object)[];

                    $fd->id = isset($checked_points[$q->id]) ? $checked_points[$q->id][0]->id : '';
                    $fd->name = $q->name;
                    $fd->inspection_id = $inspection_data->inspection_id;
                    $fd->ins_acc_id = $inspection_data->id;
                    $fd->check_point_id = $q->id;
                    $fd->critical = isset($checked_points[$q->id]) ? $checked_points[$q->id][0]->critical : '';
                    $fd->major = isset($checked_points[$q->id]) ? $checked_points[$q->id][0]->major : '';
                    $fd->minor = isset($checked_points[$q->id]) ? $checked_points[$q->id][0]->minor : '';
                    $fd->description = isset($checked_points[$q->id]) ? $checked_points[$q->id][0]->description : '';
                    $fd->checked = $fd->id ? true : false;
                    return $fd;
                });

                $data['inspection_data'] = $inspection_data;
                $data['sample_plan_list'] = $this->sample_plan_list($inspection_data->receive_qty,$inspection_data->b_id);
                $data['ware_houses'] = DB::table('mbm_store_inventory.st_warehouse')->select('id', 'name')->get()->keyBy('id');
                $data['bins'] = DB::table('mbm_store_inventory.st_bin')->select('name', 'id','warehouse_id')->get()->keyBy('id');
                $data['units'] = unit_by_id();
                $data['type'] = 'success';
            } else {
                $data['message'] = "No Data Found";
            }
            $status = 200;
        } catch (\Throwable $th) {
            $status = 400;
            $data['message'] = $th->getMessage();
        }

        return response()->json($data, $status);
    }

    public function store(Request $request)
    {
        $data['type'] = 'error';
        DB::beginTransaction();
        try {
            $inspected_data = AccessoriesInspectionSummary::with('check_points')->findOrFail($request->id);

            if($inspected_data)
            {
                // dd($request->all());
                $inspected_data->update(
                    collect($request->all())->only([
                        'checked_qty','total_one_pt_five','inspection_result','inspection_date','note','metal_detect_result',
                        'total_critical_pt','total_major_pt','total_minor_pt'
                    ])->merge(['one_pt_five_status'=>1,'inspected_by'=>auth()->user()->id])->all());
                // dd($inspected_data);
                $check_points = [];
                foreach ($request->check_points as $key => $value) {
                    if($value['checked'] == true){
                        $check_points[$value['check_point_id']] = collect($value)->except(['id','name','ins_acc_id','check_point_id','checked'])->all();
                    }
                }

                if(count($check_points) > 0)
                {
                    $inspected_data->check_points()->sync($check_points);
                }
                $data['type'] = 'success';
                $data['message'] = 'Data has been saved successfully';
            }else{
                $data['message'] = 'Failed to save data!';
            }
            DB::commit();
        } catch (\Throwable $th) {
            DB::rollBack();
            $data['message'] = $th->getMessage();
        }
        return response()->json($data);
    }
    public function barcode_update(Request $request)
    {
        $data['type'] = 'error';
        DB::beginTransaction();
        try {
            $inspected_data = AccessoriesInspectionSummary::findOrFail($request->id);
            $inspected_data->barcode_status = 1;
            $inspected_data->update();

            $data['type'] = 'success';
            $data['message'] = 'Barcode status has been updated successfully';

            DB::commit();
        } catch (\Throwable $th) {
            DB::rollBack();
            $data['message'] = $th->getMessage();
        }
        return response()->json($data);
    }
}