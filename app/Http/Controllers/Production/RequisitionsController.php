<?php

namespace App\Http\Controllers\Production;

use App\User;
use Validator;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use App\Models\Merch\SampleRequisition;
use App\Models\StoreInventory\StoreInventoryRequisition;
use App\Http\Resources\QueryBuilderBaseDataTableCollection;
use App\Models\StoreInventory\StoreInventoryRequisitionDetails;

class RequisitionsController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $data["requisition"] = StoreInventoryRequisition::orderBy(
            "id",
            "desc"
        )->get();
        $data["units"] = collect(unit_by_id())->pluck('hr_unit_short_name', 'hr_unit_id');
        $data["types"] = 1;
        return view("production.requisition.requisition_list", compact("data"));
    }

    public function indexList(Request $request){
        $data["requisition"] = StoreInventoryRequisition::orderBy(
            "id",
            "desc"
        )->get();
        $data["units"] = collect(unit_by_id())->pluck('hr_unit_short_name', 'hr_unit_id');
        $data["types"] = 2;
        $data['is_foc'] = true;
        return view("production.foc-requisition.requisition_list", compact("data"));
    }



    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create(Request $request)
    {
        $data["buyerList"] = DB::table("mr_buyer")
            ->select("b_id", "b_shortname")
            ->get();
        $data["uomList"] = DB::table("uom")
            ->select("id", "measurement_name", "measurement_short_name")
            ->get();
        $data["unitList"] = DB::table("hr_unit")
            ->select("hr_unit_id", "hr_unit_short_name")
            ->whereIn('hr_unit_id', auth()->user()->unit_permissions())
            ->whereIn('hr_unit_id', [1,2,3,8])
            ->get();
        $unitIds = array_column($data["unitList"]->toArray(), 'hr_unit_id');
        $data['unit_id'] = '';
        $data['buyer_id'] = '';
        $data['req_type'] = 0;
        if(in_array(1, $unitIds)){
            $data['unit_id'] = '1';
            $data['buyer_id'] = '68';
        }elseif(in_array(2, $unitIds)){
            $data['unit_id'] = '2';
        }elseif(in_array(3, $unitIds)){
            $data['unit_id'] = '3';
        }elseif(in_array(8, $unitIds)){
            $data['unit_id'] = '8';
        }
        $data['current_date'] = date('Y-m-d');

        $data['floors'] = DB::table('hr_floor as f')
                            ->select(
                                'f.hr_floor_id as value',
                                'f.hr_floor_name as label',
                                'f.hr_floor_unit_id as unit_id',
                                DB::raw("
                                    CASE 
                                        WHEN l.opr_id = 1 THEN 'Cutting'
                                        WHEN l.opr_id = 2 THEN 'Sewing'
                                        ELSE NULL
                                    END as operation
                                ")
                            )
                            ->leftJoin('hr_line as l', function ($join) {
                                $join->on('l.hr_line_floor_id', '=', 'f.hr_floor_id')
                                    ->whereIn('l.opr_id', [1, 2]);
                            })
                            ->whereExists(function ($query) {
                                $query->select(DB::raw(1))
                                    ->from('hr_line as l2')
                                    ->whereColumn('l2.hr_line_floor_id', 'f.hr_floor_id')
                                    ->whereIn('l2.opr_id', [1, 2]);
                            })
                            ->distinct()
                            ->get()
                            ->groupBy(['unit_id', 'operation']);

        $data['floors'][1]['Sewing'][] = (object)[
            'value' => 113,
            'label' => 'Sample',
            'unit_id' => 1,
            'operation' => 'Sewing'
        ];
        
        $data['floors'][2]['Sewing'][] = (object)[
            'value' => 114,
            'label' => 'Sample',
            'unit_id' => 2,
            'operation' => 'Sewing'
        ];

        $data['cpm_id'] = $request->cpm_id??null;

        return view('production.requisition.create', compact("data"));
    }

    public function focCreate()
    {
        $data["buyerList"] = DB::table("mr_buyer")
            ->select("b_id", "b_shortname")
            ->get();
        $data["uomList"] = DB::table("uom")
            ->select("id", "measurement_name", "measurement_short_name")
            ->get();
        $data["unitList"] = DB::table("hr_unit")
            ->select("hr_unit_id", "hr_unit_short_name")
            ->whereIn('hr_unit_id', auth()->user()->unit_permissions())
            ->whereIn('hr_unit_id', [1,2,3,8])
            ->get();
        $unitIds = array_column($data["unitList"]->toArray(), 'hr_unit_id');
        $data['unit_id'] = '';
        $data['buyer_id'] = '';
        $data['req_type'] = 1;
        if(in_array(1, $unitIds)){
            $data['unit_id'] = '1';
            $data['buyer_id'] = '68';
        }elseif(in_array(2, $unitIds)){
            $data['unit_id'] = '2';
        }elseif(in_array(3, $unitIds)){
            $data['unit_id'] = '3';
        }elseif(in_array(8, $unitIds)){
            $data['unit_id'] = '8';
        }
        $data['current_date'] = date('Y-m-d');
        $data['req_rq'] = $rq = request()->has('rq') ? request()->rq : '';
        $data['rq_order'] = "";
        if($rq){
            $rq_order = DB::table('mr_sample_requisition as msr')
                ->join('mr_order_entry as moe', 'moe.order_id', 'msr.parent_order_id')
                ->join('mr_style as stl', 'stl.stl_id', 'msr.style')
                ->where('req_id', $rq)
                ->select(
                    'moe.*',
                    'stl.stl_no as msr_stl_no', 
                    'msr.quantity as msr_qty', 
                    'msr.style as msr_style', 
                    'msr.hr_unit_id as msr_unit_id'
                )
                ->first();
            $data['rq_order'] = $rq_order ? $rq_order : '';
            // dd($rq_order);
            if(!empty($rq_order->msr_unit_id)) {
                $data['unit_id'] = $rq_order->msr_unit_id;
            }
        }
        $data['floors'] = DB::table('hr_floor as f')
                            ->select(
                                'f.hr_floor_id as value',
                                'f.hr_floor_name as label',
                                'f.hr_floor_unit_id as unit_id',
                                DB::raw("
                                    CASE 
                                        WHEN l.opr_id = 1 THEN 'Cutting'
                                        WHEN l.opr_id = 2 THEN 'Sewing'
                                        ELSE NULL
                                    END as operation
                                ")
                            )
                            ->leftJoin('hr_line as l', function ($join) {
                                $join->on('l.hr_line_floor_id', '=', 'f.hr_floor_id')
                                    ->whereIn('l.opr_id', [1, 2]);
                            })
                            ->whereExists(function ($query) {
                                $query->select(DB::raw(1))
                                    ->from('hr_line as l2')
                                    ->whereColumn('l2.hr_line_floor_id', 'f.hr_floor_id')
                                    ->whereIn('l2.opr_id', [1, 2]);
                            })
                            ->distinct()
                            ->get()
                            ->groupBy(['unit_id', 'operation']);
        $data['floors'][1]['Sewing'][] = (object)[
            'value' => 113,
            'label' => 'Sample',
            'unit_id' => 1,
            'operation' => 'Sewing'
        ];
        
        $data['floors'][2]['Sewing'][] = (object)[
            'value' => 114,
            'label' => 'Sample',
            'unit_id' => 2,
            'operation' => 'Sewing'
        ];
        return view('production.foc-requisition.create', compact("data"));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $data['type'] = 'error';
        // dd($request->all());
        $validator = Validator::make($request->all(), [
            'requisition_date' => 'required',
            'sewing_floor' => 'required',
        ]);
        
        if ($validator->fails()) {
            foreach ($validator->errors()->all() as $message) {
                $result['message'] = $message;
                return $result;
            }
        }
        
        $getItem = item_by_id();
        // dd($request->all());
        DB::beginTransaction();
        try {
            
            $requisition_no = StoreInventoryRequisition::generateRequisitionNo(10);

            // $requisition_no = StoreInventoryRequisition::generateRequisitionNo(10);
            $requisition = StoreInventoryRequisition::create(collect($request->all())->only(['style_id','order_id','unit_id', 'buyer_id','remarks','os_order_id', 'ref_order_id'])->merge([
                'requisition_no' => $requisition_no,
                'requisition_date' => $request->requisition_date,
                'item_type' => $request->type,
                'requisition_type' => $request->requisition_type,
                'created_by' => auth()->user()->id,
                'req_type' => $request->req_type ?? 0,
                'delivery_status' => 0,
                'cutting_floor_id' => $request->cutting_floor,
                'sewing_floor_id' => $request->sewing_floor,
                'cpm_id' => $request->cpm_id??null,
                'requisition_for' => $request->requisition_for??1
            ])->all());

            // dd($request->all());
            // get issue details
            $inv_details = [];
            $details = [];
            $totalReqQty = 0;
            foreach ($request->items as $value) {
                // foreach ($items['values'] as $key => $value) {
                    if($request->requisition_type == 2 || $request->requisition_type == 5){
                        $reqGarment = collect($value['shrinkage_width'])->sum('qty')??0;
                    } else {
                        $reqGarment = collect($value['shrinkage_width'])->sum('pcs')??0;
                    }

                    if($reqGarment > 0){
                        // $avaQty = (float)$value['qty'] + (float)$value['stock'];
                        // $totalReqQty += $reqGarment;
                        $reqItem = collect($value)->only([
                            "item_id", "uom_id","clr_id", 'art_id', 'size_id','shade_id', 'size_length', 'tex_id','tape_id', 'cutting_percentage'
                        ])->merge([
                            'requisition_id' => $requisition->id,
                            'unit_consumption' => $value['consumption'],
                            'garment_qty' => $value['garment_qty']??$request->order['order_qty'],
                            // 'available_qty' => $avaQty,
                            // 'stock_id' => $value['id'],
                            'created_by' => auth()->user()->id
                        ])->all();
                        foreach ($value['shrinkage_width'] as $key => $shrinkWid) {
                            $reqItem['shrinkage'] = $shrinkWid['shrinkage'];
                            $reqItem['width'] = $shrinkWid['width'];
                            $reqItem['shade'] = null;
                            if($request->requisition_type == 4){
                                foreach ($shrinkWid['shade_data'] as $key => $shade) {
                                    if((int)$shade['pcs'] > 0){
                                        $totalReqQty += $shade['pcs'];
                                        $reqItem['shade'] = $shade['shade_name'];
                                        $reqItem['qty'] = $shade['pcs'];
                                        $reqItem['total_require_qty'] = $shade['pcs'];
                                        $reqItem['available_qty'] = $shade['total_roll']??0;
                                        $reqItem['qty_seg'] = json_encode([]);
                                        $details[] = $reqItem;
                                    }
                                }
                            }elseif($request->requisition_type == 3){
                                if((int)$shrinkWid['pcs'] > 0){
                                    $totalReqQty += $shrinkWid['pcs'];
                                    $reqItem['qty'] = $shrinkWid['pcs'];
                                    $reqItem['total_require_qty'] = $shrinkWid['pcs'];
                                    $reqItem['available_qty'] = $shade['no_of_roll']??0;
                                    $reqItem['qty_seg'] = json_encode([]);
                                    $details[] = $reqItem;
                                }
                            }else{
                                if((float)$shrinkWid['qty'] > 0){
                                    $totalReqQty += $shrinkWid['qty'];
                                    $reqItem['qty'] = $shrinkWid['qty'];
                                    $reqItem['total_require_qty'] = $shrinkWid['qty'];
                                    $reqItem['available_qty'] = $shrinkWid['available_qty']??0;
                                    $reqItem['qty_seg'] = json_encode(collect($shrinkWid['data'])->where('checked', true));
                                    $details[] = $reqItem;
                                }
                            }

                        }
                        // dd($reqItem);
                    }
                // }
            }
            // dd($totalReqQty, $details);
            if($totalReqQty > 0){
                StoreInventoryRequisition::where('id', $requisition->id)->update(['requisition_qty'=>$totalReqQty]);
            }
            // requisition details insert
            // dd($details);
            if(count($details) > 0){
                $chunk = collect($details)->chunk(10);
                $requisition_qty = 0;
                $require_garment = 0;
                foreach ($chunk as $key => $n) {  /// this block only for Used FOC Requisitions
                    if($request->req_type == 1){
                        $a = collect($n)->toArray();
                        foreach ($a as $key1 => $n1) {
                            $requireGarment = 0;
                            if($n1['unit_consumption'] == 0 && $n1['garment_qty'] > 0) {
                                $n1['unit_consumption'] = round($n1['qty']/$n1['garment_qty'], 3);
                            }
                            if($n1['unit_consumption'] > 0){
                                $requireGarment =  round($n1['qty'] / $n1['unit_consumption']);
                            }
                            $qtys = round(($requireGarment * $n1['unit_consumption']));
                            $require_garment += $requireGarment;
                            $n1['approved_consumption'] = $n1['unit_consumption'];
                            $n1['require_garment'] = $requireGarment;
                            $n1['total_require_qty'] = $n1['qty'];
                            $n1['qty'] = $n1['qty'];
                            $requisition_qty += $n1['qty'];
                            // dd($n1);
                            DB::table('mbm_store_inventory.st_requisition_details')->insertOrIgnore($n1);
                        }
                    } else {
                        // dd(collect($n)->toArray());
                        DB::table('mbm_store_inventory.st_requisition_details')->insertOrIgnore(collect($n)->toArray());
                    }

                }

                // $requisition->id
                // approve_by
                // dd($require_garment);
                if($request->req_type == 1){  /// this block only for Used FOC Requisitions
                    StoreInventoryRequisition::where('id', $requisition->id)->update([
                        'requisition_qty'=>$requisition_qty,
                        'require_garment'=>$require_garment,
                        'approve_by'=> auth()->user()->id,
                        'status' => 1,
                    ]);
                }
            }
            // dd(isset($request->req_rq));
            // if(isset($request->req_rq)){
            //     $sampleReq = SampleRequisition::findOrFail($request->req_rq);
            //     $history = $sampleReq->log_history ? $sampleReq->log_history : SampleRequisition::LOG_HISTORY;
            //     $history['goods_collection']['date']= date('d-M-Y h:i: A');
            //     $history['goods_collection']['created_by']= auth()->user()->name.' ('.auth()->user()->associate_id.')';
            //     $history['goods_collection']['value']= $requisition_qty;
            //     $sampleReq->update(['log_history' => $history]);    
            // }            
            // dd('ok');
            DB::commit();
            $data['type'] = 'success';
            $data['url'] = url("/store_inventory/requisition/requisition-operation/$requisition->id?send=requisition");
            $data['message'] = 'Successfully requisition created';
            return $data;
        } catch (\Exception $e) {
            DB::rollback();
            $data['message'] = $e->getMessage();
            return $data;
        }
    }



    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        //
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
        //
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

    public function cmpInfo(Request $request)
    {
        // dd($request->all());
        try {
            // requisition
            // get order color
            $getOrdClr = DB::table('mbm_production.cut_plan_po_size as cppz')
                ->join('mbm_production.cut_plan_master as cpm', 'cppz.cpm_id', '=', 'cpm.id')
                ->where('cppz.cpm_id', $request->cpm_id)
                ->where('cpm.unit_id', $request->unit_id)
                ->groupBy('cppz.order_id', 'cppz.clr_id')
                ->selectRaw("
                    MAX(cpm.excess_cut_prctg) as excess_cut_prctg,
                    cppz.order_id,
                    cppz.clr_id,
                    CONCAT_WS('-', cppz.order_id, cppz.clr_id) as ord_clr,
                    SUM(COALESCE(cppz.size_qty, 0)) as gmt_qty,
                    SUM(COALESCE(cppz.size_extra_qty, 0)) as extra_gmt_qty
                ")
                ->get()
                ->keyBy('ord_clr');

            if ($getOrdClr->isEmpty()) {
                return [
                    'type' => 'success',
                    'value' => []
                ];
            }

            $orderIds = $getOrdClr->pluck('order_id')->filter()->unique()->values()->toArray();
            $clrIds   = $getOrdClr->pluck('clr_id')->filter()->unique()->values()->toArray();

            $requisitions = DB::table('mbm_store_inventory.st_requisition as sr')
                ->join('mbm_store_inventory.st_requisition_details as srd', 'sr.id', '=', 'srd.requisition_id')
                ->whereIn('sr.order_id', $orderIds)
                ->where('sr.unit_id', $request->unit_id)
                ->select('sr.requisition_no', 'srd.qty_seg')
                ->get();

            // get order po
            $poClr = DB::table('mr_purchase_order')
                ->whereIn('mr_order_entry_order_id', $orderIds)
                ->distinct()
                ->pluck('clr_id')
                ->filter()
                ->unique()
                ->values()
                ->toArray();

            $reqRolls = [];
            foreach ($requisitions as $req) {
                if (empty($req->qty_seg)) {
                    continue;
                }

                $seg = json_decode('[' . $req->qty_seg . ']', true);

                if (!is_array($seg)) {
                    continue;
                }

                foreach ($seg as $segItem) {
                    if (!is_array($segItem)) {
                        continue;
                    }

                    foreach ($segItem as $value) {
                        if (!empty($value['roll'])) {
                            $reqRolls[$value['roll']] = [
                                'roll' => $value['roll'],
                                'requisition_no' => $req->requisition_no,
                            ];
                        }
                    }
                }
            }

            $colors = material_color_by_id();

            $fabricRolls = DB::table('mbm_store_inventory.fabric_color_rolls as fcr')
                ->leftJoin('mbm_store_inventory.st_inventory as inv', 'inv.roll', '=', 'fcr.roll_no')
                ->leftJoin('mbm_store_inventory.gate_in as gi', 'fcr.gi_id', '=', 'gi.id')
                ->leftJoin('mbm_store_inventory.gate_in_details as gid', 'fcr.gi_details_id', '=', 'gid.id')
                ->leftJoin('mr_cat_item as i', 'fcr.item_id', '=', 'i.id')
                ->leftJoin('mr_cat_item as si', 'inv.item_id', '=', 'si.id')
                ->leftJoin('mr_article as a', 'fcr.art_id', '=', 'a.id')
                ->leftJoin('mr_order_entry as o1', 'fcr.order_id', '=', 'o1.order_id')
                ->leftJoin('mr_order_entry as o2', 'fcr.gi_order_id', '=', 'o2.order_id')
                ->whereIn(DB::raw('COALESCE(fcr.order_id, fcr.gi_order_id)'), $orderIds)
                ->where('fcr.unit_id', $request->unit_id)
                ->selectRaw("
                    fcr.id,
                    gi.package,
                    fcr.shrinkage_group,
                    CASE WHEN fcr.act_width > 0 THEN fcr.act_width ELSE fcr.inv_width END as fab_width,
                    COALESCE(inv.item_id, fcr.item_id) as item_id,
                    CASE WHEN fcr.act_yds > 0 THEN fcr.act_yds ELSE fcr.inv_yds END as fab_yds,
                    inv.remaining_qty,
                    inv.qty,
                    inv.id as inv_id,
                    COALESCE(si.item_name, i.item_name) as item_name,
                    COALESCE(o1.order_code, o2.order_code) as order_code,
                    COALESCE(si.ref_item, i.ref_item) as ref_item,
                    a.art_name,
                    fcr.art_id,
                    CONCAT_WS(
                        '-',
                        COALESCE(fcr.order_id, fcr.gi_order_id),
                        COALESCE(inv.item_id, fcr.item_id),
                        COALESCE(inv.clr_id, fcr.aw_clr_id, fcr.gi_clr_id),
                        IFNULL(fcr.art_id, 0)
                    ) as item_clr,
                    COALESCE(inv.clr_id, fcr.aw_clr_id, fcr.gi_clr_id) as clr_id,
                    CONCAT(
                        IFNULL(fcr.shrinkage_group, 0),
                        '-',
                        (CASE WHEN fcr.act_width > 0 THEN fcr.act_width ELSE fcr.inv_width END)
                    ) as shrinkage_width,
                    inv.is_shade_approve,
                    inv.roll,
                    fcr.shade,
                    FALSE as checked,
                    COALESCE(fcr.order_id, fcr.gi_order_id) as order_id,
                    COALESCE(o1.order_qty, o2.order_qty) as order_qty,
                    o1.order_type,
                    inv.issued_qty,
                    inv.stock_qty,
                    inv.roll_stage,
                    gid.cm_pi_details_id,
                    gid.garment_qty,
                    gid.consumption,
                    fcr.relaxation_status
                ")
                ->get()
                ->groupBy('item_clr')->map(function($q,$key) use ($reqRolls, $poClr, $colors, $getOrdClr){
                    $data = $q->first();
                    $fabric_data = (Object)[];
                    $fabric_data->group_key = $key;
                    $fabric_data->item_id = $data->item_id;
                    $fabric_data->item_name = $data->item_name;
                    $fabric_data->ref_item_name = $data->ref_item;
                    $fabric_data->art_id = $data->art_id;
                    $fabric_data->art_name = $data->art_name;
                    $fabric_data->order_qty = $data->order_qty;
                    $fabric_data->garment_qty = $q->where('garment_qty','>',0)->count() > 0 ? $q->where('garment_qty','>',0)->first()->garment_qty : 0;
                    $fabric_data->cutting_percentage = 0;
                    if(isset($getOrdClr[$data->order_id.'-'.$data->clr_id])) {
                        $fabric_data->garment_qty = $getOrdClr[$data->order_id.'-'.$data->clr_id]->gmt_qty;
                        $fabric_data->cutting_percentage = $getOrdClr[$data->order_id.'-'.$data->clr_id]->excess_cut_prctg;
                    }
                    $fabric_data->consumption = $q->where('consumption','>',0)->count() > 0 ? $q->where('consumption','>',0)->first()->consumption : 0;
                    $fabric_data->uom_id = 6;
                    $fabric_data->uom_name = 'Yds';
                    $fabric_data->clr_id = $data->clr_id;
                    $color = $colors[$fabric_data->clr_id]??null;
                    $colorName = ($color->clr_name??null).($color->clr_addt_name ? ' | '.$color->clr_addt_name : '');
                    $fabric_data->clr_name = $colorName;
                    $fabric_data->description = 'Color-'.$colorName;
                    $fabric_data->required_qty = number_format(($data->garment_qty * $data->consumption) - $q->sum('issued_qty'),2,'.','');;
                    $fabric_data->total_require_qty = number_format($data->garment_qty * $data->consumption,2,'.','');
                    $fabric_data->receive_qty = number_format($q->sum('fab_yds'),2,'.','');
                    $fabric_data->issue_qty = number_format($q->sum('issued_qty'),2,'.','');
                    $fabric_data->stock_qty = number_format($q->where('roll_stage',2)->sum('remaining_qty'),2,'.','');
                    $fabric_data->relaxation_qty = number_format($q->where('relaxation_status',2)->where('remaining_qty', '>', 0)->sum('remaining_qty'),2,'.','');
                    $fabric_data->non_qc_qty = number_format($q->whereNull('inv_id')->sum('fab_yds'),2,'.','');
                    $totalBinQty = $q->whereIn('roll_stage',[1,99])->where('is_shade_approve',1)->where('remaining_qty','>',0)->sum('remaining_qty') ?? 0;
                    $fabric_data->qc_bin_qty = number_format($totalBinQty, 2, '.', '');
                    $shrinkage_data = $q->whereIn('roll_stage',[1,99])->where('is_shade_approve',1)->where('remaining_qty','>',0)->values() ?? [];
                    $fabric_data->qc_non_bin_qty = 0;
                    if($fabric_data->ref_item_name == 'fabric')
                    {
                        $fabric_data->qc_non_bin_qty = number_format($q->where('roll_stage',1)->where('is_shade_approve','<>',1)->sum('remaining_qty'),2,'.','');   
                    }

                    $fabric_data->clr_checking = true;
                    // dd($fabric_data->clr_id, $data->order_type, $poClr);
                    if($fabric_data->ref_item_name == 'fabric' && in_array($data->order_type, [1,7]) && count($poClr) > 0) {
                        if(!in_array($fabric_data->clr_id, $poClr)) {
                            $fabric_data->clr_checking = false;
                        }
                    }

                    if(count($shrinkage_data) > 0){
                        $shrinkage_width = collect($shrinkage_data)->sortBy('shrinkage_group')->groupBy('shrinkage_width', true)->map(function($s)use($reqRolls){
                            $shadeData = collect($s)->sortBy('shade')->groupBy('shade', true)
                                ->map(function($q, $sk)use($reqRolls){
                                    $shadeCount = $q->count()??0;
                                    $s = (object)[];
                                    $s->total_roll = $shadeCount;
                                    $s->shade_name = $sk;
                                    $s->shade_count = $sk.'('.$shadeCount.') ';
                                    $s->data = collect($q)->map(function($ro)use($reqRolls){
                                        $ro->requisition_no = $reqRolls[$ro->roll]['requisition_no']??null;
                                        return $ro;
                                    })->all()??[];

                                    $s->pcs = 0;
                                    return $s;
                                })->values()->toArray();
                            $shads = null;
                            if(count($shadeData) > 0){
                                $shadeName = array_column($shadeData, 'shade_count');
                                $shads = implode(',', $shadeName);
                            }
                            $package = null;
                            $packageList = array_unique(array_column($s->toArray(), 'package'));
                            if(count($packageList) > 0){
                                $package = implode(',', $packageList);
                            }

                            return [
                                'shrinkage' => $s->first()->shrinkage_group??null,
                                'width' => $s->first()->fab_width??null,
                                'available_qty' => round($s->sum('remaining_qty'), 2)??0,
                                'no_of_roll' => $s->count()??0,
                                'require_garment' => null,
                                'qty' => 0,
                                'pcs' => 0,
                                'shade_info' => $shads,
                                'package' => $package,
                                'data' => collect($s)->sortBy('shade')->map(function ($item)use($reqRolls){
                                    $item->checked = $item->checked ? true : false;
                                    $item->requisition_no = $reqRolls[$item->roll]['requisition_no']??null;
                                    return $item;
                                })->all()??[],
                                'shade_data' => $shadeData,
                                'check' => false
                            ];
                        });
                    }else{
                        $shrinkage_width[] = [
                            'shrinkage' => null,
                            'package' => null,
                            'width' => null,
                            'available_qty' => 0,
                            'qty' => 0,
                            'pcs' => 0,
                            'no_of_roll' => 0,
                            'shade_info' => null,
                            'data' => [],
                            'shade_data' => [],
                            'require_garment' => null
                        ];
                    }
                    $fabric_data->shrinkage_row = count($shrinkage_width) == 0 ? 1 : count($shrinkage_width)+1;
                    $fabric_data->shrinkage_width = $shrinkage_width;
                    // 
                    return $fabric_data;
                })->values();
            // dd($fabricRolls);
            $data['value'] = $fabricRolls;
            $data['type'] = 'success';
            $statusCode = 200;
        } catch (\Exception $e) {
            $statusCode = 400;
            $data['message'] = $e->getMessage();
        }
        return response()->json($data);
    }
}
