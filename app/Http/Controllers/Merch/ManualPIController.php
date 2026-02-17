<?php

namespace App\Http\Controllers\Merch;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use App\Models\Merch\MrBookingMaster;
use App\Models\Merch\MrSupplierShade;
use App\Services\Merch\BookingPiService;
use App\Repository\Merch\BookingPiRepository;
use App\Models\Commercial\CmPiMaster;
use Validator;

class ManualPIController extends Controller
{
    protected $bookingPiService;
    protected $bookingPiRepository;
    public function __construct(BookingPiService $bookingPiService, BookingPiRepository $bookingPiRepository)
    {
        $this->bookingPiService = $bookingPiService;
        $this->bookingPiRepository = $bookingPiRepository;
    }

    public function create()
    {
        $unit = unit_by_id();
        unset($unit[4], $unit[5]);
        $data['unit'] = $unit->values();
        $data['uom'] = DB::table('uom')->select('id','measurement_short_name')->get();
        $data['buyer'] = collect(buyer_by_id())->values();
        $data['supplier'] = collect(supplier_by_id())->values();
        $data['booking_supplier'] = collect(supplier_by_id())->where('status', 1)->values();
        $supItems = DB::table('mr_supplier_item_type')->get();
        $data['supplier_items'] = collect($supItems)->groupBy('mr_supplier_sup_id', true)->map(function($q){
            return $q->pluck('mcat_id');
        });
        $data['ship_mode'] = DB::table('mbmcomm.setup_shipping_mode')->get();
        $data['carton_types'] = collect(carton_by_id())->values();
        $data['date'] = date('Y-m-d');
        $data['last_showing_date']= date('Y-m-d', strtotime('-1 month'));

        return view('merch.pi.manual-create', compact('data'));
    }

    public function getItem(Request $request)
    {
        $data['type'] = 'success';
        try {
            $getItems = $this->bookingPiService->filteredOrderItemsList($request);
            // $getItems = $this->bookingPiService->filteredOrderList($request);
            $getItems = collect($getItems)->where('precost_req_qty', '>', 0);

            //$data['getItems'] = collect($getItems)->sortBy('mr_material_category_mcat_id');
            $data['getItems'] = collect($getItems)->SortByDesc('order_delivery_date');
            return response()->json($data);
        } catch (\Exception $e) {
            $data['type'] = 'error';
            $data['message'] = $e->getMessage();
            return response()->json($data);
        }
    }

    public function seletedItem(Request $request)
    {
        $data['type'] = 'success';
        try {
            $selected_data = json_decode(json_encode($request->all()), FALSE);//Arman
            $booking_supplier_id = json_decode(json_encode($request->booking_supplier_id), FALSE);

            $getItems = $this->selectedOrdItemBookPiOperation($request);
            if($getItems['clr_addt_name_missing'] == true)
            {
                $data['type'] = 'error';
                $data['message'] = count($getItems['clr_addt_name_missing_order']) > 0 ? implode(',',collect($getItems['clr_addt_name_missing_order'])->unique()->all()).' additional color name is missing' : 'Additional color name is missing!';
                return response()->json($data);
            }

            if(isset($bookItems['type']) && $bookItems['type'] == 'error'){
                $data['type'] = 'error';
                $data['message'] = $getItems['message'];
                return response()->json($data);
            }
            $bookItems = $getItems['value'];
            $data['value'] = $bookItems;
            $data['shades'] = count($selected_data->items) > 0 ? MrSupplierShade::select('id','shade_name')
            ->where('supplier_id',$booking_supplier_id)->get() : []; //Arman
            $data['thread_brands'] = count($selected_data->items) > 0 ? DB::table('mr_thread_brand')->get() : [];
            $data['tapes'] = count($selected_data->items) > 0 ? DB::table('mr_tape_color')->select('id','tape_color')
            ->where('supplier_id',$booking_supplier_id)->get() : []; //Arman
            $data['colors'] = collect(material_color_by_id());
            $data['summary'] = [
                'item' => collect($bookItems)->first(),
                'item_key'=> array_key_first(collect($bookItems)->all()),
                'item_description' => collect($bookItems)->first()->item_description
            ];
            $data['summary']['item']->pi_category = supplier_by_id()[$request->booking_supplier_id]->sup_type ?? null;
            $data['articles'] = collect(article_by_id())->where('mr_supplier_sup_id',$request->booking_supplier_id)->all();
            if(isset($data['summary']['item']->supplier_name)){
                $data['summary']['item']->supplier_name = collect(supplier_by_id())->where('sup_id', $request->booking_supplier_id)->pluck('sup_name')->first()??'';
            }

            return response()->json($data);
        } catch (\Exception $e) {
            $data['type'] = 'error';
            if($e->getMessage() == 'Call to a member function whereIn() on array'){
                $data['message'] = "PO Not Found!";
            }else{
                $data['message'] = $e->getMessage();
            }
            return response()->json($data);
        }
    }

    public function selectedOrdItemBookPiOperation($request)
    {
        try {
            $clr_addt_name_missing = false;
            $clr_addt_name_missing_order = [];
            $buyer = buyer_by_id();
            $supplier = supplier_by_id();
            $item = item_by_id();
            $getColor = material_color_by_id();
            $article = article_by_id();
            $getSize = size_by_id();
            $countries = country_by_id();
            $purchaseOrder = DB::table('mr_purchase_order')
                ->select('mr_order_entry_order_id', 'po_id', 'po_qty', 'clr_id', 'remarks', 'po_no', 'po_delivery_country')
                ->get()
                ->groupBy('mr_order_entry_order_id', true);
            collect($purchaseOrder)->map(function ($q) use ($countries) {
                collect($q)->map(function ($r) use ($countries) {
                    $r->po_delivery_country_name = $countries[$r->po_delivery_country]->cnt_name ?? null;
                    return $r;
                });
                return $q;
            });
            $poSizes = DB::table('mr_po_size_qty')
                ->select('id', 'po_id', 'mr_product_size_id', 'qty')
                ->get();
                // ->groupBy('po_id', true);

            $getTexCount = DB::table('mr_tex_count')
                ->select('id', 'supplier_id', 'tex_name', 'length', 'price',  DB::raw("'' as brand"),
                DB::raw("'' as unit_consumption"), DB::raw("'0' as req_qty"), DB::raw("'0' as booking_qty"),
                DB::raw("'0' as booking_price"),DB::raw("'' as price_difference"),DB::raw("'0' as total_value"))
                ->get()
                ->groupBy('supplier_id', true);
            $size_measurements = DB::table('mr_size_measurements')->orderByDesc('id')->get();

            $booking_supplier_id = json_decode(json_encode($request->booking_supplier_id), FALSE);
            $booking_buyer_id = json_decode(json_encode($request->buyer_id), FALSE);

            $itemDetails = json_decode(json_encode($request->items), FALSE);

            $bookingData = DB::table('mr_booking as mb')
            ->join('mr_booking_masters as bm','mb.mr_booking_id','bm.mr_booking_id')
            ->whereIn('mb.mr_order_bom_costing_booking_id',collect($itemDetails)->pluck('id')->all())
            ->selectRaw("bm.id,mb.mr_order_bom_costing_booking_id as bom_id,mb.booking_type as bom_type,mb.order_id,mb.mr_cat_item_id as item_id,mb.booking_value as value,
            CONCAT_WS('_',mb.mr_order_bom_costing_booking_id,mb.order_id,mb.booking_type,mb.mr_cat_item_id) as group_key")
            ->get();
            $piData = DB::table('cm_pi_details as cpd')
            ->join('cm_pi_master as cpm','cpd.pi_id','cpm.id')
            ->whereIn('cpm.booking_master_id',collect($bookingData)->pluck('id')->all())
            ->whereIn('cpd.mr_order_bom_costing_booking_id',collect($bookingData)->pluck('bom_id')->all())
            ->selectRaw("cpm.booking_master_id,cpm.id,cpd.mr_order_bom_costing_booking_id as bom_id,cpd.order_id,cpd.bom_type,cpd.mr_cat_item_id as item_id,cpd.pi_value as value,cpm.ref_pi_id,
            CONCAT_WS('_',cpd.mr_order_bom_costing_booking_id,cpd.order_id,cpd.bom_type,cpd.mr_cat_item_id) as group_key")
            ->get();

            $regularPi = collect($piData)->whereNull('ref_pi_id');
            $revisionPi = collect($piData)->whereNotNull('ref_pi_id');
            $regularPi = collect($regularPi)->whereNotIn('id',collect($revisionPi)->pluck('ref_pi_id')->unique()->all());
            $booking_items = collect($bookingData)->whereNotIn('id',collect($piData)->pluck('booking_master_id')->unique()->all());
            $previous_value      =  collect($regularPi)->merge($revisionPi)->merge($booking_items)->groupBy('group_key')->map(function($q){
                return collect($q)->sum('value');
            });


            $itemDetails = collect($itemDetails)->sortBy('category_name');
            $bookCategory = json_decode(json_encode($request->booking_category), FALSE);
            $getPoCosting = [];
            foreach ($itemDetails as $key => $value) {
                $getPoCosting[$value->order_id.'-'.$value->mr_cat_item_id] = DB::table('mr_po_bom_costing_booking')
                    ->select('id', 'item_description', 'clr_id', 'size', 'precost_req_qty', 'precost_unit_price', 'precost_value')
                    ->where('order_id', $value->order_id)
                    ->where('mr_cat_item_id', $value->mr_cat_item_id)
                    ->get();
            }

            $styleColor = DB::table('mr_style_color')
                ->select('stl_id', 'clr_id')
                ->get()
                ->groupBy('stl_id', true);
            $byrItems = DB::table('mr_buyer_items')->select('item_id', 'qty_seg')->whereNotNull('qty_seg')->where('buyer_id', $request->buyer_id)->get()->keyBy('item_id');

            $data = collect($itemDetails)->groupBy('item_group', true)
                ->map(function($s)use($previous_value,$purchaseOrder, $poSizes, $getSize, $getColor, $getTexCount,$size_measurements,$booking_supplier_id,$booking_buyer_id,
                 $bookCategory, $styleColor, $byrItems,$request,&$clr_addt_name_missing,&$clr_addt_name_missing_order){
                    $b = (object)[];
                    $x = array_values($s->toArray());
                    $b = clone $x[0];
                    $b->total_value = number_format((float)$s->sum('precost_value'), 4, '.', '');;
                    $b->precost_req_qty = number_format((float)$s->sum('precost_req_qty'), 4, '.', '');
                    if($b->uom == 'Gross'){
                        $b->precost_unit_price = number_format((float)$b->precost_unit_price * 144, 4, '.', '');
                        $b->precost_req_qty = number_format((float)$b->precost_req_qty / 144, 4, '.', '');
                    }
                    else if($b->uom == 'Yard' && $booking_buyer_id == '68'){
                        $b->precost_req_qty = floor($b->precost_req_qty);
                    }
                    $b->garments_qty = $s->sum('garments_qty');
                    $b->booking_qty = $b->precost_req_qty;
                    $b->total_booking_value = 0;//Arman
                    $b->total_booking_qty = 0;//Arman

                    unset($b->item_group);
                    $b->orderDetails = collect($s)->map(function($bd)use($previous_value,$poSizes, $purchaseOrder, $getSize, $getColor, $getTexCount,$size_measurements,
                    $b,$booking_supplier_id,$booking_buyer_id, $bookCategory, $styleColor, $byrItems,$request,&$clr_addt_name_missing,&$clr_addt_name_missing_order){
                        if($bd->booking_ref_id != null && $bd->greige_booking_status == '1'){
                            $greigeData = DB::table('mr_booking')
                                ->select('booking_consumption', 'booking_unit_price')
                                ->where('booking_type', $bd->booking_type)
                                ->where('mr_booking_id', $bd->booking_ref_id)
                                ->where('mr_cat_item_id', $bd->mr_cat_item_id)
                                ->where('order_id', $bd->order_id)
                                ->first();

                            if($greigeData != null){
                                $bd->unit_consumption = number_format((float)$greigeData->booking_consumption, 4, '.', '');
                                $bd->precost_unit_price = $greigeData->booking_unit_price;
                                $bd->precost_req_qty = round($bd->unit_consumption * $bd->garments_qty)??0;
                                $bd->precost_value = number_format((float)$bd->precost_unit_price * $bd->precost_req_qty, 4, '.', '');
                            }
                        }
                        $bd_data = (object)[];
                        $rowspan = 1;
                        if($bd->uom == 'Gross'){
                            $bd->precost_unit_price = number_format((float)$bd->precost_unit_price * 144, 4, '.', '');
                            $bd->precost_req_qty = number_format((float)$bd->precost_req_qty / 144, 4, '.', '');
                            $bd->booking_qty = number_format((float)$bd->precost_req_qty, 2, '.', '');
                        }else if($bd->uom == 'Yard' && $booking_buyer_id == '68'){
                            $bd->booking_qty = floor($bd->precost_req_qty);
                        }else{
                            $bd->booking_qty = round($bd->precost_req_qty);
                        }
                        $bd->increase_status = isset($byrItems[$bd->mr_cat_item_id]) ? 1 : 0;
                        $bd->buyer_items = [];
                        if ($bd->increase_status == 1) {
                            $bd->buyer_items = json_decode($byrItems[$bd->mr_cat_item_id]->qty_seg);
                        }
                        $bd->total_price = number_format((float)$bd->precost_unit_price * $bd->unit_consumption, 4, '.', '');
                        $bd->total_booking_price = $bd->item_name == 'Thread' ? 0 : $bd->total_price;
                        $bd->booking_unit_price = $bd->item_name == 'Thread' ? 0 : $bd->precost_unit_price;
                        $bd->total_price_variation = $bd->item_name == 'Thread' ? 0 : number_format((float)($bd->total_price - $bd->total_booking_price), 4, '.', '');
                        $bd->total_booking_require_qty = $bd->item_name == 'Thread' ? 0 : $bd->booking_qty;//Arman
                        $bd->total_booking_qty = $bd->item_name == 'Thread' ? 0 : $bd->booking_qty;//Arman
                        $bd->total_req_value = number_format((float)$bd->booking_qty * $bd->precost_unit_price, 4, '.', '');
                        $bd->total_booking_req_value = number_format((float)$bd->booking_qty * $bd->precost_unit_price, 2, '.', '');
                        $bd->total_booking_value = $bd->item_name == 'Thread' ? 0 : $bd->total_req_value;
                        $bd->total_booking_consumption = $bd->item_name == 'Thread' ? 0 : number_format((float)$b->consumption + $b->extra_qty, 4, '.', '');
                        $bd->gmt_qty = $bd->garments_qty;
                        if((int)$bd->depends_on > 0){
                            $bd->global_unit_consumption = $bd->unit_consumption;
                            $bd->global_unit_price = $bd->precost_unit_price;
                            $bd->global_qty = '';
                        }
                        $bd->previous_booking_value = $previous_value[$bd->id.'_'.$bd->order_id.'_'.$bd->booking_type.'_'.$bd->mr_cat_item_id] ?? 0;
                        $bd->order_qty = $bd->order_qty??$bd->garments_qty;
                        $bd->precost_value = round(($bd->unit_consumption * $bd->order_qty)*$bd->precost_unit_price, 2);
                        $bd->remaining_value = ($bd->precost_value - $bd->previous_booking_value) > 0 ? number_format($bd->precost_value - $bd->previous_booking_value,2,'.','') : 0;
                        if(($bd->depends_on == '0' || $bd->depends_on == '1' || $bd->depends_on == '') && $bd->mr_material_category_mcat_id == 1 && $request->booking_supplier_id != $bd->mr_supplier_sup_id)
                        {
                            $bd->mr_article_id = null;
                        }
                        $bd_data->orderBom = $bd;

                        // dd($bd);
                        if($bookCategory == 'Assort' && $bd->depends_on != '0' && $bd->depends_on != ''){
                            $getPo = $purchaseOrder[$bd->order_id]??[];
                            $bd_data->po_status = 'yes';
                            $orderPo = $getPo;
                            if(count($getPo) == 0){
                                $bd_data->po_status = 'no';
                                $orderPo = $styleColor[$bd->mr_style_stl_id]??[];
                                $orderPo = collect($orderPo)->map(function($op)use($getColor, $bd){
                                    $op->mr_order_entry_order_id = $bd->order_id;
                                    $op->po_id = null;
                                    $op->po_qty = 0;
                                    $op->remarks = null;
                                    $op->color_name = $getColor[$op->clr_id]->clr_name;
                                    $op->additional_color = $getColor[$op->clr_id]->clr_addt_name??'';
                                    $op->shade_id = '';
                                    $op->brand = '';
                                    return $op;
                                });
                            }else{
                                $orderPo = collect($orderPo)->map(function($op)use($getColor){
                                    $op->color_name = $getColor[$op->clr_id]->clr_name;
                                    $op->additional_color = $getColor[$op->clr_id]->clr_addt_name??'';
                                    $op->shade_id = '';
                                    $op->brand = '';
                                    return $op;
                                });
                            }

                            if(in_array($bd->depends_on, [2, 3, 5, 6]) && count($getPo) > 0){

                                $poId = array_column($orderPo->toArray(), 'po_id');
                                if($bd->zipper_type == '2'){
                                    $poSizes = collect($poSizes);
                                }else{
                                    $poSizes = collect($poSizes)->whereIn('po_id', $poId);
                                }
                                $poSizeData = collect($poSizes)->map(function ($pza) use ($bd, $getSize) {
                                    $pza->size_name = $bd->depends_on == 6 ? explode('x', $getSize[$pza->mr_product_size_id]->mr_product_pallete_name)[0] : $getSize[$pza->mr_product_size_id]->mr_product_pallete_name;
                                    return $pza;
                                });

                                /*$poSizeData = collect($poSizes)->whereIn('po_id', $poId)->map(function($pza)use($getSize){
                                    $pza->size_name = $getSize[$pza->mr_product_size_id]->mr_product_pallete_name;
                                    return $pza;
                                });*/
                                if($bd->depends_on == 2 || $bd->depends_on == 6){
                                    $bd_data->poSize = $this->poSizeGroupWise($poSizeData, $bd,$size_measurements,$b,$booking_supplier_id);
                                }
                            }else{
                                $poSizeData = [];
                                $bd_data->poSize = (object)[];
                            }
                            // dd($poSizeData);
                            //$poSizeGroup = $bd_data->poSize;
                            if ($bd->depends_on == '4') {
                                $orderPo = collect($orderPo)->groupBy('po_delivery_country_name', true);
                            } elseif ($bd->depends_on == '5') {
                                $orderPo = collect($orderPo)->groupBy('po_id', true);
                            } else {
                                $orderPo = collect($orderPo)->groupBy('color_name', true);
                            }
                            $bd_data->orderPo = collect($orderPo)->map(function ($cn, $ck)use($bd, $getTexCount,$booking_supplier_id,$bd_data, $poSizeData, $size_measurements,
                             $b, $booking_buyer_id, $byrItems,$request,&$clr_addt_name_missing,&$clr_addt_name_missing_order){
                                    $cs = (object)[];
                                    $cns = array_values($cn->toArray());
                                    $cs->color_name = $ck;
                                    $cs->clr_id = $cns[0]->clr_id;
                                    $cs->gmt_clr_id = $cns[0]->clr_id;
                                    $cs->remarks = $cns[0]->remarks;
                                    $cs->additional_color = $cns[0]->additional_color;
                                    if($bd->mr_material_category_mcat_id == 2) {
                                        $cs->remarks = $cs->color_name.'-'.$cs->additional_color;
                                    }
                                    if($booking_buyer_id == 68 && empty($cs->additional_color) && $bd->mr_material_category_mcat_id == 1)
                                    {
                                        $clr_addt_name_missing = true;
                                        $clr_addt_name_missing_order[] = $bd->order_code;
                                    }
                                    $cs->po_delivery_country_name = $cns[0]->po_delivery_country_name??'';
                                    $cs->po_delivery_country_id = $cns[0]->po_delivery_country??null;
                                    $cs->size_length = '';
                                    $cs->tex_count = '';
                                    $cs->thread_brand = '';
                                    $cs->po_id = $cns[0]->po_id;
                                    $cs->po_no = $cns[0]->po_no??'';
                                    $cs->qty = collect($cn)->sum('po_qty');
                                    $cs->mr_article_id = (($bd->depends_on == '0' || $bd->depends_on == '1' || $bd->depends_on == '') && $bd->mr_material_category_mcat_id == 1 && $request->booking_supplier_id != $bd->mr_supplier_sup_id) ? null : $bd->mr_article_id;
                                    if($bd->uom == 'Gross'){
                                        $cs->req_qty = number_format((float)($cs->qty * $bd->unit_consumption)/144,2, '.', '');
                                    }else if($bd->uom == 'Yard' && $booking_buyer_id == '68'){
                                        $cs->req_qty = floor($cs->qty * $bd->unit_consumption);
                                    }else{
                                        $cs->req_qty = round($cs->qty * $bd->unit_consumption);
                                    }
                                    if($bd->depends_on == 2 || $bd->depends_on == 6){
                                        $cs->req_qty = collect($bd_data->poSize)->sum('req_qty');
                                    }
                                    $cs->req_value = number_format((float)$cs->req_qty * $bd->precost_unit_price, 4, '.', '');
                                    $cs->booking_qty = $cs->req_qty;
                                    $cs->booking_max_qty = $cs->req_qty;
                                    if($bd->item_name == 'Thread'){
                                        $supplier_id = $booking_supplier_id == $bd->mr_supplier_sup_id ? $bd->mr_supplier_sup_id : $booking_supplier_id;
                                        $color_booking_id = DB::table('mr_booking_details')->where('crl_id',$cs->clr_id)->whereNotNull('shade_id')->orderBy('id','asc')->value('booking_id');
                                        $shades = [];
                                        if($color_booking_id)
                                        {
                                            $shades = DB::table('mr_booking_details as bd')->leftJoin('mr_supplier_shades as ss','bd.shade_id','ss.id')
                                            ->where([['bd.crl_id',$cs->clr_id],['bd.booking_id',$color_booking_id],['ss.supplier_id',$supplier_id]])
                                            ->orderBy('bd.id','asc')->pluck('bd.shade_id')->unique();
                                        }
                                        if(count($shades) > 0)
                                        {
                                            $cs->shades = [];
                                            $clr_id = $cs->clr_id;
                                            $qty = $cs->qty;
                                            $shade_tex = isset($getTexCount[$supplier_id]) ? $getTexCount[$supplier_id] : [];
                                            if(count($shade_tex) > 0)
                                            {
                                                foreach ($shades as $shade) {
                                                    $texs = collect($shade_tex)->map(function($q) use ($clr_id,$shade,$qty){
                                                        $tex  = DB::table('mr_booking_details')
                                                                    ->where(['crl_id'=>$clr_id,'shade_id'=>$shade,'tex_id'=>$q->id])
                                                                    ->orderBy('id','asc')->first();
                                                        $q->brand = $tex ? $tex->brand : '';
                                                        $q->unit_consumption = $tex ? $tex->unit_consumption : 0;
                                                        $bk_qty = round(($qty * $q->unit_consumption) / $q->length);
                                                        if($bk_qty == 0)
                                                        {
                                                            $q->req_qty = 0;
                                                        }else{
                                                            $q->req_qty = $bk_qty < 1 && $bk_qty > 0 ? 1 : (int) $bk_qty;
                                                        }

                                                        $q->total_value = number_format(($q->req_qty > 0 ? $q->req_qty : 0) * ($q->price > 0 ? $q->price : 0),4,'.','');
                                                        return $q;
                                                    });
                                                    $cs->shades[] = [
                                                        'shade_id' => (int) $shade,
                                                        'remarks' => '',
                                                        'tex' => $texs,
                                                        'total_price' => 0,
                                                        'total_booking_qty' => collect($texs)->sum('req_qty'),
                                                        'total_value' => collect($texs)->sum('total_value'),
                                                    ];

                                                }
                                            }

                                        }else{
                                            $cs->shades[] = [
                                                'shade_id' => '',
                                                'remarks' => '',
                                                'tex' => $getTexCount[$supplier_id]??'',
                                                'total_price' => 0,
                                                'total_booking_qty' => 0,
                                                'total_value' => 0,
                                            ];
                                        }

                                        $cs->texCount = $getTexCount[$supplier_id]??'';
                                        $cs->totalTexCount = isset($getTexCount[$supplier_id])?count($getTexCount[$supplier_id]):0;
                                        $cs->checked = true;
                                    }
                                    $colorPo = collect($cns)->pluck('po_id')->filter();
                                    $poSizeGroup = [];
                                    if($bd->depends_on == 3 || $bd->item_name == 'Zipper' || $bd->item_name == 'Hidden Zipper'){
                                        $getPoSized = $poSizeData->whereIn('po_id', $colorPo);
                                        $poSizeGroup = $this->poSizeGroupWise($getPoSized, $bd,$size_measurements,$b,$booking_supplier_id);

                                    } elseif ($bd->depends_on == 5) {
                                        $getPoSized = $poSizeData->whereIn('po_id', $colorPo);
                                        $poSizeGroup = $this->poSizeIndviWise($getPoSized, $bd, $size_measurements, $b, $booking_supplier_id, $byrItems);
                                    }
                                    $cs->tape_id = '';

                                    // additional info
                                    $cs->booking_consumption = $bd->unit_consumption;
                                    $cs->booking_unit_price = $bd->precost_unit_price;
                                    $cs->variation_unit_price = $bd->precost_unit_price - $cs->booking_unit_price;
                                    $cs->booking_value = $cs->req_value;
                                    $cs->total_booking_price = number_format((float)$cs->booking_consumption * $cs->booking_unit_price, 4, '.', '');
                                    if($bd->depends_on == 3 || $bd->depends_on == 5){
                                        $cs->poSize = $poSizeGroup;
                                        $cs->po_gmt_qty = collect($cs->poSize)->sum('qty')??0;
                                        $cs->po_avg_consumption = number_format(collect($cs->poSize)->avg('booking_consumption')??0, 4, '.', '');
                                        $cs->po_avg_price = number_format(collect($cs->poSize)->avg('booking_unit_price')??0, 4, '.', '');
                                        $cs->po_booking_qty = collect($cs->poSize)->sum('booking_qty')??0;
                                        $cs->po_booking_value = number_format(collect($cs->poSize)->sum('booking_value')??0, 2, '.', '');
                                    }
                                    return $cs;
                                })->sortBy('size_name')->values();

                                // dd($bd_data->orderPo[3]);
                            if(in_array($bd->depends_on, [2,6]) && is_array($bd_data->poSize) && count($bd_data->poSize) > 0){
                                $bd_data->total_garments = collect($bd_data->poSize)->sum('qty');
                                $totalBookingConsumption = collect($bd_data->poSize)->sum('booking_consumption') ?? 0;
                                $bd_data->total_book_consum = $totalBookingConsumption > 0 ? number_format((float)($totalBookingConsumption / collect($bd_data->poSize)->count()), 4, '.', '') : 0.0000;
                                $totalBookingUnitP = collect($bd_data->poSize)->sum('booking_unit_price') ?? 0;
                                $bd_data->total_book_unit_price = $totalBookingUnitP > 0 ? number_format((float)($totalBookingUnitP / collect($bd_data->poSize)->count()), 4, '.', '') : 0.0000;
                                $totalBookingTotalP = collect($bd_data->poSize)->sum('total_booking_price') ?? 0;
                                $bd_data->total_book_price = $totalBookingTotalP > 0 ? number_format((float)($totalBookingTotalP / collect($bd_data->poSize)->count()), 4, '.', '') : 0.0000;
                                $totalVariPrice = collect($bd_data->poSize)->sum('variation_unit_price') ?? 0;
                                $bd_data->total_price_varia = $totalVariPrice > 0 ? number_format((float)($totalVariPrice / collect($bd_data->poSize)->count()), 4, '.', '') : 0.0000;
                                $bd_data->total_req_qty = collect($bd_data->poSize)->sum('req_qty');
                                $bd_data->total_book_req_qty = collect($bd_data->poSize)->sum('booking_qty');
                                $bd_data->total_req_value = number_format((float)collect($bd_data->poSize)->sum('req_value'), 2, '.', '');
                                $bd_data->total_book_value = number_format((float)collect($bd_data->poSize)->sum('booking_value'), 2, '.', '');
                            }else{
                                $bd_data->total_garments = collect($bd_data->orderPo)->sum('qty');
                                $totalBookingConsumption = collect($bd_data->orderPo)->sum('booking_consumption') ?? 0;
                                $bd_data->total_book_consum = $totalBookingConsumption > 0 ? number_format((float)($totalBookingConsumption / collect($bd_data->orderPo)->count()), 4, '.', '') : 0.0000;
                                $totalBookingUnitP = collect($bd_data->orderPo)->sum('booking_unit_price') ?? 0;
                                $bd_data->total_book_unit_price = $totalBookingUnitP > 0 ? number_format((float)($totalBookingUnitP / collect($bd_data->orderPo)->count()), 4, '.', '') : 0.0000;
                                $totalBookingTotalP = collect($bd_data->orderPo)->sum('total_booking_price') ?? 0;
                                $bd_data->total_book_price = $totalBookingTotalP > 0 ? number_format((float)($totalBookingTotalP / collect($bd_data->orderPo)->count()), 4, '.', '') : 0.0000;
                                $totalVariPrice = collect($bd_data->orderPo)->sum('variation_unit_price') ?? 0;
                                $bd_data->total_price_varia = $totalVariPrice > 0 ? number_format((float)($totalVariPrice / collect($bd_data->orderPo)->count()), 4, '.', '') : 0.0000;
                                $bd_data->total_req_qty = collect($bd_data->orderPo)->sum('req_qty');
                                $bd_data->total_book_req_qty = collect($bd_data->orderPo)->sum('booking_qty');
                                $bd_data->total_req_value = number_format((float)collect($bd_data->orderPo)->sum('req_value'), 2, '.', '');

                                $bd_data->total_book_value = number_format((float)collect($bd_data->orderPo)->sum('booking_value'), 2, '.', '');
                            }

                            if($bd->uom == 'Gross' && in_array($bd->depends_on, [0])){
                                $bd_data->total_req_qty = number_format((float)$bd_data->total_req_qty/144, 2, '.', '');
                                $bd_data->total_book_req_qty = number_format((float)$bd_data->total_book_req_qty/144, 2, '.', '');
                                $bd_data->total_book_value = number_format((float)$bd_data->total_book_req_qty *$bd->precost_unit_price, 2, '.', '');
                                $bd_data->total_req_value = number_format((float)$bd_data->total_req_qty *$bd->precost_unit_price, 2, '.', '');
                            }else if($bd->uom == 'Gross'){
                                $bd_data->total_book_req_qty = number_format((float)$bd_data->total_book_req_qty, 2, '.', '');
                                $bd_data->total_req_qty = number_format((float)$bd_data->total_req_qty, 2, '.', '');
                                $bd_data->total_book_max_req_qty = number_format((float)$bd_data->total_book_req_qty, 2, '.', '');
                            }
                            $bd_data->total_book_max_req_qty = $bd_data->total_book_req_qty;
                        }else{
                            $bd_data->total_req_qty = $bd->booking_qty;
                            $bd_data->total_req_value = number_format((float)$bd->booking_qty * $bd->total_price, 4, '.', '');
                        }

                        $bd_data->rowspan = $rowspan;

                        return $bd_data;
                    });

                    return $b;
                });

            $res['value'] = $data;
            $res['clr_addt_name_missing'] = $clr_addt_name_missing;
            $res['clr_addt_name_missing_order'] = $clr_addt_name_missing_order;
            return $res;
        } catch (\Exception $e) {
            $data['type'] = 'error';
            $data['message'] = $e->getMessage();
            return $data;
        }
    }

    public function poSizeGroupWise($poSizeData, $bd, $size_measurements, $b, $booking_supplier_id)
    {

        if($bd->item_name == 'Zipper' || $bd->item_name == 'Hidden Zipper')
        {
            $size_list = collect($poSizeData)->groupBy('size_name', true)->map(function ($q, $k) use($bd,$size_measurements,$b,$booking_supplier_id){
                $ps = (object)[];
                $pzs = array_values($q->toArray());
                $ps->size_name = $k;

                if(!$size_measurements->isEmpty())
                {
                    $style_reference = DB::table('mr_style')->where('stl_id',$bd->mr_style_stl_id)->value('stl_product_name');
                    $size = preg_split("/(\/| \?|=|X|x|-)/", $k)[0];
                    $check_size = preg_split("/(\/| \?|=|X|x|-)/", $k);
                    $check_size_integer = end($check_size);

                    if(!is_numeric($check_size_integer))
                    {
                        $size = $k;
                    }

                    // dd($size,$check_size,$check_size_integer);
                    // dd($style_reference,$size,$size_measurements);
                    if($style_reference)
                    {
                        $measurement = $k ? collect($size_measurements)->where('style_reference',$style_reference)->where('size',$size)->first() : '';
                        // if($size == '3XL')
                        // {
                            // dd($style_reference,$size,$measurement,collect($size_measurements)->where('style_reference',$style_reference),$size_measurements);
                        // // dd(collect($size_measurements)->where('style_reference',$style_reference)->where('size',$size)->first());
                        // }
                        if(!$measurement)
                        {
                            $measurement = $k ? collect($size_measurements)->where('style_id',$bd->mr_style_stl_id)->where('size',$size)->first() : '';
                        }
                        if(!$measurement)
                        {
                            $measurement = $k ? collect($size_measurements)->where('supplier_id',$booking_supplier_id)->where('size',$size)->first() : '';
                        }

                        if($bd->item_name == 'Hidden Zipper')
                        {
                            $ps->size_length = $measurement ? $measurement->additional_measurement : '';
                        }else{
                            $ps->size_length = $measurement ? $measurement->measurement : '';
                        }
                    }else{
                        $measurement = $k ? collect($size_measurements)->where('style_id',$bd->mr_style_stl_id)->where('size',$size)->first() : '';

                        if(!$measurement)
                        {
                            $measurement = $k ? collect($size_measurements)->where('supplier_id',$booking_supplier_id)->where('size',$size)->first() : '';
                        }
                        if($bd->item_name == 'Hidden Zipper')
                        {
                            $ps->size_length = $measurement ? $measurement->additional_measurement : '';
                        }else{
                            $ps->size_length = $measurement ? $measurement->measurement : '';
                        }
                    }
                }else{
                    $ps->size_length = '';
                }

                $ps->po_id = $pzs[0]->po_id;
                $ps->mr_product_size_id = $pzs[0]->mr_product_size_id;
                $ps->qty = collect($q)->sum('qty');
                $ps->unit_consumption =  number_format((float)$b->consumption, 4, '.', '');
                $ps->extra_qty = $b->extra_qty;
                $ps->booking_price = $b->precost_unit_price;
                $ps->booking_unit_price = $b->precost_unit_price;
                $ps->variation_unit_price = $b->precost_unit_price - $ps->booking_unit_price;
                return $ps;
            })->sortBy('size_name');
            $size_group = collect($size_list)->groupBy('size_length')->map(function($s){

                $sg = (object)[];
                $size_name = preg_split("/(\/| \?|=|X|x|-)/", $s[0]->size_name)[0];
                $check_size = preg_split("/(\/| \?|=|X|x|-)/", $s[0]->size_name);
                $check_size_integer = end($check_size);
                if(!is_numeric($check_size_integer))
                {
                    $size_name = $s[0]->size_name;
                }
                $sg->size_name = $size_name;
                $sg->size_length = $s[0]->size_length;
                $sg->po_id = $s[0]->po_id;
                $sg->mr_product_size_name = rtrim(implode(',',collect($s)->pluck('size_name')->all()),',');
                $sg->mr_product_size_id = rtrim(implode(',',collect($s)->pluck('mr_product_size_id')->all()),',');
                $sg->mr_product_size_qty = rtrim(implode(',',collect($s)->pluck('qty')->all()),',');
                $sg->qty = collect($s)->sum('qty');
                $sg->unit_consumption = $sg->qty > 100 ? ($s[0]->unit_consumption+$s[0]->extra_qty) : $s[0]->unit_consumption;
                $sg->extra_qty = $s[0]->extra_qty;
                // policy price
                // $sg->booking_price = $s[0]->booking_price;
                $sg->booking_price = 0;
                $sg->booking_unit_price = $s[0]->booking_unit_price;
                $sg->variation_unit_price = $sg->booking_price - $sg->booking_unit_price;
                if($sg->qty > 100)
                {
                    $sg->req_qty =  (int) ceil($sg->qty * $sg->unit_consumption);
                }elseif ($sg->qty >= 1 && $sg->qty <= 30) {
                    $sg->req_qty =  (int) ceil($sg->qty + 3);
                }elseif($sg->qty > 30 && $sg->qty <= 100){
                    $sg->req_qty =  (int) ceil($sg->qty + 5);
                }
                $sg->req_qty = $sg->req_qty??0;
                $sg->booking_qty = $sg->req_qty;
                $sg->booking_max_qty = $sg->req_qty;
                $sg->price_variation = 0;
                $sg->total_value = number_format((float)$sg->booking_qty * $sg->booking_price, 2, '.', '');
                $sg->total_require_value = $sg->total_value;
                $sg->booking_qty_status = false;
                $sg->unit_consumption_status = false;
                $sg->booking_price_status = false;
                $sg->booking_consumption = $sg->unit_consumption;
                $sg->req_value = $sg->total_value;
                $sg->booking_value = $sg->total_value;
                $sg->total_booking_price = number_format((float)$sg->booking_consumption * $sg->booking_unit_price, 4, '.', '');
                $sg->teeth_color = '';
                $sg->teeth_color_reference = '';
                $sg->puller_color = '';
                $sg->puller_color_reference = '';
                return $sg;
            })->filter()->sortBy('size_length')->values();
            // dd($size_group);
            return $size_group;
        }else{
            return collect($poSizeData)->groupBy('size_name', true)
            ->map(function ($q, $k) use($bd,$size_measurements,$b,$booking_supplier_id){
                $ps = (object)[];
                $pzs = array_values($q->toArray());
                $ps->size_name = $k;

                if(!$size_measurements->isEmpty())
                {
                    $style_reference = DB::table('mr_style')->where('stl_id',$bd->mr_style_stl_id)->value('stl_product_name');

                    if($style_reference)
                    {
                        $measurement = $k ? collect($size_measurements)->where('style_reference',$style_reference)->where('size',preg_split("/(\/| \?|=|X|x|-)/", $k)[0])->first() : '';
                        if(!$measurement)
                        {
                            $measurement = $k ? collect($size_measurements)->where('style_id',$bd->mr_style_stl_id)->where('size',preg_split("/(\/| \?|=|X|x|-)/", $k)[0])->first() : '';
                        }
                        if(!$measurement)
                        {
                            $measurement = $k ? collect($size_measurements)->where('supplier_id',$booking_supplier_id)->where('size',preg_split("/(\/| \?|=|X|x|-)/", $k)[0])->first() : '';
                        }
                        if($bd->item_name == 'Hidden Zipper')
                        {
                            $ps->size_length = $measurement ? $measurement->additional_measurement : '';
                        }else{
                            $ps->size_length = $measurement ? $measurement->measurement : '';
                        }
                    }else{
                        $measurement = $k ? collect($size_measurements)->where('style_id',$bd->mr_style_stl_id)->where('size',preg_split("/(\/| \?|=|X|x|-)/", $k)[0])->first() : '';
                        if(!$measurement)
                        {
                            $measurement = $k ? collect($size_measurements)->where('supplier_id',$booking_supplier_id)->where('size',preg_split("/(\/| \?|=|X|x|-)/", $k)[0])->first() : '';
                        }
                        if($bd->item_name == 'Hidden Zipper')
                        {
                            $ps->size_length = $measurement ? $measurement->additional_measurement : '';
                        }else{
                            $ps->size_length = $measurement ? $measurement->measurement : '';
                        }
                    }

                }else{
                    $ps->size_length = '';
                }

                $ps->tex_count = '';
                $ps->thread_brand = '';
                $ps->po_id = $pzs[0]->po_id;
                $ps->mr_product_size_id = $pzs[0]->mr_product_size_id;
                $ps->qty = collect($q)->sum('qty');
                if($bd->item_name == 'Zipper' || $bd->item_name == 'Hidden Zipper')
                {
                    $ps->unit_consumption = $ps->qty > 100 ? number_format((float)$b->consumption+$b->extra_qty, 4, '.', '') : number_format((float)$b->consumption, 4, '.', ''); //if garments qty is greater than 100 than unit consumtion is with extra 5% other wise actual consumtion
                }else{
                    $ps->unit_consumption = number_format((float)$b->consumption+$b->extra_qty, 4, '.', '');
                }
                if($bd->item_name == 'Zipper' || $bd->item_name == 'Hidden Zipper')
                {
                    $ps->req_qty =  (int) round($ps->qty * $ps->unit_consumption);
                }else{
                    $ps->req_qty = round($ps->qty * $bd->unit_consumption);
                }

                $ps->booking_qty = $ps->req_qty;
                $ps->booking_max_qty = $ps->req_qty;


                // policy price
                $b->precost_unit_price = 0;
                $ps->booking_price = $b->precost_unit_price;
                $ps->price_variation = 0;
                $ps->total_value = number_format((float)$ps->booking_qty * $ps->booking_price, 2, '.', '');
                $ps->total_require_value = $ps->total_value;
                $ps->booking_qty_status = false;
                $ps->unit_consumption_status = false;
                $ps->booking_price_status = false;
                $ps->booking_consumption = $ps->unit_consumption;
                $ps->booking_unit_price = $b->precost_unit_price;
                $ps->variation_unit_price = $b->precost_unit_price - $ps->booking_unit_price;
                $ps->req_value = $ps->total_value;
                $ps->booking_value = $ps->total_value;
                $ps->total_booking_price = number_format((float)$ps->booking_consumption * $ps->booking_unit_price, 4, '.', '');
                $ps->teeth_color = '';
                $ps->teeth_color_reference = '';
                $ps->puller_color = '';
                $ps->puller_color_reference = '';
                return $ps;
            })->sortBy('size_name')->values();
        }

    }

    public function poSizeIndviWise($poSizeData, $bd, $size_measurements, $b, $booking_supplier_id, $byrItems)
    {
        return collect($poSizeData)
            ->map(function ($ps, $k) use ($bd, $size_measurements, $b, $booking_supplier_id, $byrItems) {
            $ps->unit_consumption = number_format((float)$b->consumption + $b->extra_qty, 4, '.', '');
            $ps->req_qty = round($ps->qty * $bd->unit_consumption);
            if ($b->uom == 'Gross') {
                $ps->req_qty = number_format((float)($ps->unit_consumption * $ps->qty) / 144, 2, '.', '');
            }

            if (isset($byrItems[$bd->mr_cat_item_id])) {

                $qtySeq = json_decode($byrItems[$bd->mr_cat_item_id]->qty_seg);

                foreach ($qtySeq as $key => $value) {
                    $toQty = $value->to_qty != null ? $value->to_qty : 100000;
                    if (in_array((float)$ps->req_qty, range((float)$value->form_qty, (float)$toQty))) {
                        $ps->unit_consumption = number_format((float)$b->consumption, 4, '.', '');
                        $ps->req_qty = round($ps->qty * $ps->unit_consumption);
                        $ps->req_qty = (float)$ps->req_qty + (float)$value->extra_qty;
                        break;
                    }
                }
            }

            $ps->booking_qty = $ps->req_qty;
            $ps->booking_max_qty = $ps->req_qty;

            $ps->booking_price = $b->precost_unit_price;
            $ps->price_variation = 0;
            $ps->total_value = number_format((float)$ps->booking_qty * $ps->booking_price, 2, '.', '');
            $ps->total_require_value = $ps->total_value;
            $ps->booking_qty_status = false;
            $ps->unit_consumption_status = false;
            $ps->booking_price_status = false;
            $ps->booking_consumption = $ps->unit_consumption;
            $ps->booking_unit_price = $b->precost_unit_price;
            $ps->variation_unit_price = $b->precost_unit_price - $ps->booking_unit_price;
            $ps->req_value = $ps->total_value;
            $ps->booking_value = $ps->total_value;
            $ps->total_booking_price = number_format((float)$ps->booking_consumption * $ps->booking_unit_price, 4, '.', '');
            $ps->teeth_color = '';
            $ps->teeth_color_reference = '';
            $ps->puller_color = '';
            $ps->puller_color_reference = '';
            return $ps;
        })->sortBy('size_name')->values();
    }

    public function store(Request $request)
    {
        $input = $request->all();
        $result['type'] = 'error';
        DB::beginTransaction();
        try {
            $scCheck = $request->contract_id??'';
            if($scCheck == ''){
                $result['message'] = "This Sales Contract is required!";
                return response()->json($result);
            }
            $scAmendId = $this->bookingPiRepository->scIdByLockAmendId($request->contract_id);
            if($scAmendId == null){
                $result['message'] = "This Sales Contract Amend not found!";
                return response()->json($result);
            }
            if(CmPiMaster::where('pi_no',$request->pi_no)->exists())
            {
                $result['message'] = "This PI Number is already exist!";
            }else{
                $randOrder = rand(0, 10000);
                $total_booking_qty = 0;
                $total_booking_value = 0;
                foreach ($request->data as $bookData) {

                    foreach ($bookData['orderDetails'] as $details) {
                        if($details['orderBom']['item_name'] == 'Thread' || $details['orderBom']['item_name'] == 'Zipper' || $details['orderBom']['item_name'] == 'Hidden Zipper'){
                            $total_booking_qty += $details['orderBom']['total_booking_qty']??0;
                        }else{
                            $total_booking_qty += $details['orderBom']['booking_qty']??0;
                        }

                        $total_booking_value += $details['orderBom']['total_booking_value']??0;
                    }
                }

                $bookingID = $randOrder.date('ymd').$request->booking_supplier_id;
                $costingSupplier = is_array($request->supplier_id)?implode(",",$request->supplier_id):$request->supplier_id;

                $booking_master = MrBookingMaster::create([
                    'mr_booking_id' => $bookingID,
                    'mr_buyer_b_id' => $request->buyer_id,
                    'unit_id' => $request->unit_id,
                    'mr_supplier_sup_id' => $costingSupplier,
                    'booking_supplier_id' => $request->booking_supplier_id,
                    'delivery_date' => $request->shipment_date,
                    'mr_team_id' => null,
                    'remarks' => $request->remarks,
                    'total_booking_qty' => $total_booking_qty,
                    'total_booking_value' => $total_booking_value,
                    'zipper_uom' => $request->zipper_uom ? $request->zipper_uom : '',
                    'status'=>1,
                    'created_by' => auth()->user()->id,
                    'created_at' => date('Y-m-d H:i:s')
                ]);

                $pi_master = collect($request->all())->only([
                    "pi_no","ship_mode","pi_date","pi_category","hs_code","remarks",
                ])->merge(["total_pi_qty" => $total_booking_qty,
                    "total_pi_value" => $total_booking_value,
                    "unit_id" => $request->unit_id,
                    "mr_buyer_b_id" =>$request->buyer_id,
                    "mr_supplier_sup_id" => $request->booking_supplier_id,
                    "booking_master_id" => $booking_master->id,
                    "pi_status" => "Active",
                    "block_pi_id" => $request->block_pi_id ?? null,
                    "contract_id" => $request->contract_id ?? null,
                    "sc_amend_id" => $scAmendId,
                    'create_status' => 1, // 1 for manual pi
                    'created_by'=>auth()->user()->id])->all();
                // process pi master
                $pi_master_id = $this->bookingPiRepository->storePiMaster($pi_master);
                if(isset($request->block_pi_id)){
                    DB::table('cm_pi_master')->where('id', $request->block_pi_id)->update([
                        'block_remaining_value' => $request->block_remaining_value
                    ]);
                }
                // file upload
                if ($request->hasFile("files")) {
                    $filePath = $this->fileProcess($request->file('files'));
                    $this->bookingPiRepository->piFileSore($pi_master_id, $filePath, 'PI');
                }

                $poids = [];
                foreach ($request->data as $bookingdetails) {
                    $item_description = $bookingdetails['item_description'];

                    foreach($bookingdetails['orderDetails'] as $bookItemdetails){
                        // dd($bookItemdetails['size_details']);
                        $bookingdetail = $bookItemdetails['orderBom'];
                        if($bookingdetail['booking_qty'] > 0){
                            // $bookingID = $randOrder . $request->supplier_id;
                            $order_booking_qty = 0;
                            if($bookingdetail['item_name'] == 'Thread' || $bookingdetail['item_name'] == 'Zipper'  || $bookingdetail['item_name'] == 'Hidden Zipper'){
                                $order_booking_qty += $bookingdetail['total_booking_qty']??0;
                                if($bookingdetail['item_name'] == 'Zipper'  || $bookingdetail['item_name'] == 'Hidden Zipper')
                                {
                                    $booking_unit_price = $bookingdetail['booking_unit_price'];
                                }else{
                                    $booking_unit_price = $bookingdetail['total_booking_price'];
                                }
                            }else{
                                $order_booking_qty += $bookingdetail['booking_qty']??0;
                                $booking_unit_price = $bookingdetail['precost_unit_price'];
                            }

                            $id = DB::table('mr_booking')
                            ->insertGetId([
                                "booking_master_id" => $booking_master->id,
                                'mr_booking_id' => $bookingID,
                                'mr_order_bom_costing_booking_id' => $bookingdetail['id'],
                                'mr_cat_item_id' => $bookingdetail['mr_cat_item_id'],
                                'mr_cat_item_mcat_id' => $bookingdetail['mr_material_category_mcat_id'],
                                'mr_material_color_id' => $bookingdetail['clr_id'],
                                'size' => $bookingdetail['size'],
                                'qty' => $bookingdetail['garments_qty'],
                                'req_qty' => $bookingdetail['total_booking_require_qty'],
                                'booking_qty' => $order_booking_qty,
                                'booking_value' => $bookingdetail['total_booking_value'],
                                'booking_consumption' => ($bookingdetail['item_name'] != 'Thread' && $bookingdetail['item_name'] != 'Zipper' && $bookingdetail['item_name'] != 'Hidden Zipper') ? $bookingdetail['unit_consumption'] : $bookingdetail['total_booking_consumption'],
                                'booking_unit_price' => $booking_unit_price,
                                'mr_supplier_sup_id' => $request->booking_supplier_id,
                                'delivery_date' => $request->shipment_date,
                                'order_id' => $bookingdetail['order_id'],
                                'currency' => $bookingdetail['currency'],
                                'art_id' => $bookingdetail['mr_article_id'],
                                'created_by' => auth()->user()->id,
                                'booking_type' => $bookingdetail['booking_type'],
                                'description' => $request->description,
                                'created_at' => date('Y-m-d H:i:s')
                            ]);


                            if($bookingdetail['item_name'] == 'Zipper' || $bookingdetail['item_name'] == 'Hidden Zipper')
                            {
                                $uom = $request->zipper_uom;
                            }else if($bookingdetail['item_name'] == 'Thread')
                            {
                                $uom = 8;
                            }else{
                                $uom = DB::table()->where('measurement_name',$bookingdetail['uom'])->value('id');
                            }

                            $pi_details_id = DB::table('cm_pi_details')->insertGetId([
                                'pi_id'=>$pi_master_id,
                                'hs_code'=>$request->hs_code??'',
                                'booking_id'=>$id,
                                'order_id'=>$bookingdetail['order_id'],
                                'mr_supplier_sup_id'=>$request->booking_supplier_id,
                                'mr_order_bom_costing_booking_id'=>$bookingdetail['id'],
                                'mr_cat_item_mcat_id'=> $bookingdetail['mr_material_category_mcat_id'],
                                'mr_cat_item_id'=> $bookingdetail['mr_cat_item_id'],
                                'depends_on'=>$bookingdetail['depends_on'],
                                'clr_id'=> $bookingdetail['clr_id'],
                                'art_id'=>$bookingdetail['mr_article_id'],
                                'size'=>$bookingdetail['size'],
                                'consumption'=>($bookingdetail['item_name'] != 'Thread' && $bookingdetail['item_name'] != 'Zipper' && $bookingdetail['item_name'] != 'Hidden Zipper') ? $bookingdetail['unit_consumption'] : $bookingdetail['total_booking_consumption'],
                                'bk_consumption'=>($bookingdetail['item_name'] != 'Thread' && $bookingdetail['item_name'] != 'Zipper' && $bookingdetail['item_name'] != 'Hidden Zipper') ? $bookingdetail['unit_consumption'] : $bookingdetail['total_booking_consumption'],
                                'uom'=>$uom,
                                'req_qty'=>$bookingdetail['total_booking_require_qty'],
                                'booking_qty'=>$order_booking_qty,
                                'currency'=>$bookingdetail['currency'],
                                'delivery_date'=>$request->shipment_date,
                                'pi_qty'=> $order_booking_qty,
                                'pi_unit_price'=> $booking_unit_price,
                                'bk_unit_price'=> $booking_unit_price,
                                'bk_value'=> $bookingdetail['total_booking_value'],
                                'pi_value'=> $bookingdetail['total_booking_value'],
                                'garments_qty'=>$bookingdetail['garments_qty'],
                                'description' => $request->description,
                                'contract_id' => $bookingdetail['sales_contract_id']??null,
                                'sc_amend_id' => $bookingdetail['sc_amend_id']??null
                            ]);

                            if($bookingdetail['item_name'] == 'Zipper'  || $bookingdetail['item_name'] == 'Hidden Zipper'){
                                $booking_status = 2;
                                if($bookingdetail['total_booking_require_qty'] == $order_booking_qty)
                                {
                                    $booking_status = 1;
                                }
                                if($bookingdetail['booking_type'] == 'po_costing')
                                {
                                    DB::table('mr_po_bom_costing_booking')->where('id',$bookingdetail['id'])->update(['booking_status' => $booking_status]);
                                }else{
                                    DB::table('mr_order_bom_costing_booking')->where('id',$bookingdetail['id'])->update(['booking_status' => $booking_status]);
                                }

                            }

                            if($bookingdetail['item_name'] == 'Thread'){
                                if($bookingdetail['booking_type'] == 'po_costing')
                                {
                                    DB::table('mr_po_bom_costing_booking')->where('id',$bookingdetail['id'])->update(['booking_status' => 1]);
                                }else{
                                    DB::table('mr_order_bom_costing_booking')->where('id',$bookingdetail['id'])->update(['booking_status' => 1]);
                                }
                                foreach ($bookItemdetails['orderPo'] as $key => $po) {
                                    if($po['checked'] == true)
                                    {
                                        foreach ($po['shades'] as $key => $shade) {

                                            if(!empty($shade['shade_id']))
                                            {
                                                foreach ($shade['tex'] as $key => $value) {
                                                    if(!empty($value['unit_consumption']) && !empty($value['price']) && !empty($value['req_qty']))
                                                    {
                                                        $poids[] = $po['po_id'];
                                                        DB::table('mr_booking_details')
                                                        ->insert([
                                                            "booking_master_id" => $booking_master->id,
                                                            'booking_id' => $id,
                                                            'po_id' => $po['po_id'],
                                                            'crl_id' => $po['clr_id'],
                                                            'shade_id' => $shade['shade_id'],
                                                            'unit_consumption' => $value['unit_consumption'],
                                                            'tex_id' => $value['id'],
                                                            'brand' => $value['brand'],
                                                            'size_length' => $value['length'],
                                                            'qty' => $value['req_qty'],
                                                            'garment_qty' => $po['qty'],
                                                            'price' => $value['price'],
                                                            'remarks' => $shade['remarks'],
                                                            'description' => $request->description
                                                        ]);

                                                        DB::table('cm_pi_size_details')
                                                        ->insert([
                                                            'cm_pi_master_id'=>$pi_master_id,
                                                            'cm_pi_details_id'=>$pi_details_id,
                                                            'garment_qty' => $po['qty'],
                                                            'po_id' => $po['po_id'],
                                                            'clr_id' => $po['clr_id'],
                                                            'shade_id' => $shade['shade_id'],
                                                            'brand' => $value['brand'],
                                                            'tex_id' => $value['id'],
                                                            'bk_unit_consumption' => $value['unit_consumption'],
                                                            'pi_unit_consumption' => $value['unit_consumption'],
                                                            'bk_unit_price' => $value['price'],
                                                            'pi_price' => $value['price'],
                                                            'bk_qty' => $value['req_qty'],
                                                            'pi_qty' => $value['req_qty'],
                                                            'bk_value' => number_format($value['price'] * $value['req_qty'],2,'.',''),
                                                            'pi_value' => number_format($value['price'] * $value['req_qty'],2,'.',''),
                                                            'remarks' => $shade['remarks'],
                                                            'created_at' => date('Y-m-d H:i:s'),
                                                        ]);
                                                    }

                                                }
                                            }

                                        }
                                    }


                                }
                            }else if($bookingdetail['item_name'] == 'Zipper' || $bookingdetail['item_name'] == 'Hidden Zipper'){
                                foreach ($bookItemdetails['orderPo'] as $key => $po) {
                                    foreach ($po['poSize'] as $key => $value) {

                                        if(!empty($value['size_length']) && !empty($value['unit_consumption']) && !empty($value['booking_price']) && !empty($value['booking_qty']))
                                        {
                                            $poids[] = $po['po_id'];
                                            DB::table('mr_booking_size_details')
                                            ->insert([
                                                "booking_master_id" => $booking_master->id,
                                                'booking_id' => $id,
                                                'po_id' => $po['po_id'],
                                                'clr_id' => $po['clr_id'],
                                                'tape_id' => $po['tape_id'],
                                                'size_name' => $value['size_name'],
                                                'qty' => $value['qty'],
                                                'mr_product_size_name' => $value['mr_product_size_name'],
                                                'mr_product_size_id' => $value['mr_product_size_id'],
                                                'mr_product_size_qty' => $value['mr_product_size_qty'],
                                                'unit_consumption' => $value['unit_consumption'],
                                                'extra_qty' => $value['extra_qty'],
                                                'booking_price' => $value['booking_price'],
                                                'price_variation' => $value['price_variation'],
                                                'booking_qty' => $value['booking_qty'],
                                                'booking_max_qty' => $value['booking_max_qty'],
                                                'total_booking_price' => $value['total_booking_price'],
                                                'req_value' => $value['req_value'],
                                                'booking_value' => $value['booking_value'],
                                                'teeth_color' => $value['teeth_color'],
                                                'puller_color' => $value['puller_color'],
                                                'teeth_color_reference' => $value['teeth_color_reference'],
                                                'puller_color_reference' => $value['puller_color_reference'],
                                                'description' => $request->description,
                                                'size_length' => $value['size_length'],
                                            ]);

                                            DB::table('cm_pi_zipper_details')
                                            ->insert([
                                                'cm_pi_master_id'=>$pi_master_id,
                                                'cm_pi_details_id'=>$pi_details_id,
                                                'po_id' => $po['po_id'],
                                                'clr_id' => $po['clr_id'],
                                                'tape_id' => $po['tape_id'],
                                                'size_name' => $value['size_name'],
                                                'size_length' => $value['size_length'],
                                                'qty' => $value['qty'],
                                                'mr_product_size_name' => $value['mr_product_size_name'],
                                                'mr_product_size_id' => $value['mr_product_size_id'],
                                                'bk_unit_consumption' => $value['unit_consumption'],
                                                'bk_price' => $value['booking_price'],
                                                'bk_qty' => $value['booking_qty'],
                                                'total_bk_price' => $value['total_booking_price'],
                                                'bk_value' => $value['booking_value'],
                                                'teeth_color' => $value['teeth_color'],
                                                'teeth_color_reference' => $value['teeth_color_reference'],
                                                'puller_color' => $value['puller_color'],
                                                'puller_color_reference' => $value['puller_color_reference'],
                                                'pi_unit_consumption' => $value['unit_consumption'],
                                                'pi_qty' => $value['booking_qty'],
                                                'pi_price' => $value['booking_price'],
                                                'total_pi_price' => $value['total_booking_price'],
                                                'pi_value' => $value['booking_value'],
                                                'price_variation' => $value['price_variation'],
                                            ]);
                                        }
                                    }
                                }
                            }
                            if(isset($bookItemdetails['orderPo'])){
                                if(count($bookItemdetails['orderPo']) > 0)
                                {
                                    $po_ids = collect($bookItemdetails['orderPo'])->pluck('po_id')->all();
                                    DB::table('mr_purchase_order')->whereIn('po_id',$po_ids)->update(['po_status'=>1]);
                                }
                            }
                        }
                    }
                }
                // purchase order lock
                if(count(array_filter($poids)) > 0){
                    $poids = array_filter(array_unique($poids));
                    DB::table('mr_purchase_order')->whereIn('po_id',$poids)->update(['lock_status'=>1]);
                }
                $result['type'] = 'success';
                $result['url'] = url('merch/proforma_invoice');
                $result['message'] = "Data has been saved successfully!";
            }

            DB::commit();
        } catch (\Exception $e) {
            DB::rollback();
            $result['message'] = $e->getMessage();
        }
        return response()->json($result);
    }

    public function commonStore(Request $request)
    {
        $input = json_decode($request->fields);
        $result['type'] = 'error';
        $validator = Validator::make(collect($input)->all(), [
            'pi_no' => 'required | unique:cm_pi_master,pi_no',
            'ship_mode' => 'required',
            'pi_date' => 'required',
            'pi_category' => 'required'
        ]);
        $result['type'] = 'error';
        DB::beginTransaction();
        try {
            if($input->pi_no == ''){
                $result['message'] = "This PI Number is required!";
                return response()->json($result);
            }
            if($input->pi_date == ''){
                $result['message'] = "This PI Date is required!";
                return response()->json($result);
            }
            if(isset($input->pi_no)){
                $input->pi_no = trim($input->pi_no);
            }
            $scCheck = $input->contract_id??'';
            if($scCheck == ''){
                $result['message'] = "This Sales Contract is required!";
                return response()->json($result);
            }
            $scAmendId = $this->bookingPiRepository->scIdByLockAmendId($input->contract_id);
            $colorList = collect(material_color_by_id())->pluck('clr_name', 'clr_id');
            if($scAmendId == null){
                $result['message'] = "This Sales Contract Amend not found!";
                return response()->json($result);
            }
            if(CmPiMaster::where('pi_no',$input->pi_no)->exists())
            {
                $result['message'] = "This PI Number is already exist!";
                return response()->json($result);
            }else{
                $randOrder = rand(0, 10000);
                $total_booking_qty = 0.00;
                $total_booking_value = 0.00;
                foreach ($input->data as $bookData) {
                    foreach ($bookData->orderDetails as $details) {
                        $total_booking_qty += $details->orderBom->booking_qty??0;
                        $total_booking_value += $details->orderBom->total_booking_value??0;
                    }
                }
                if (isset($input->cal_summary->value)) {
                    $total_booking_qty = $input->cal_summary->qty;
                    $total_booking_value = $input->cal_summary->value;
                }
                $bookingID = $randOrder.date('ymd').$input->booking_supplier_id;
                $costingSupplier = is_array($input->supplier_id)?implode(",",$input->supplier_id):$input->supplier_id;
                // dd($input->data);
                $bookingRefId = null;
                $refDate = null;
                $poids = [];

                // dd($scAmendId, $input->data);
                $booking_master = MrBookingMaster::create([
                    'mr_booking_id' => $bookingID,
                    'mr_buyer_b_id' => $input->buyer_id,
                    'unit_id' => $input->unit_id,
                    'mr_supplier_sup_id' => $costingSupplier,
                    'booking_supplier_id' => $input->booking_supplier_id,
                    'delivery_date' => $input->shipment_date,
                    'mr_team_id' => null,
                    'remarks' => $input->remarks,
                    'total_booking_qty' => $total_booking_qty,
                    'total_booking_value' => $total_booking_value,
                    'created_by' => auth()->user()->id,
                    'ref_date' => $refDate,
                    'booking_ref_id' => $bookingRefId,
                ]);
                // check tt option
                if(!isset($input->tt_foc_type) || $input->tt_foc_type == null){
                    $input->tt_foc_type = 0;
                    $input->tt_payment_type = 0;
                }elseif($input->tt_foc_type != null){
                    if($input->tt_payment_type == null){
                        $input->tt_payment_type = 0;
                    }
                }

                $pi_master = collect($input)->only([
                    "pi_no","ship_mode","pi_date","pi_category","remarks","tt_foc_type", "tt_payment_type"
                ])->merge(["total_pi_qty" => $total_booking_qty,
                    "total_pi_value" => $total_booking_value,
                    "unit_id" => $input->unit_id,
                    "booking_master_id" => $booking_master->id,
                    "mr_buyer_b_id" => $input->buyer_id,
                    "mr_supplier_sup_id" => $input->booking_supplier_id,
                    "booking_sup_id" => $input->booking_supplier_id,
                    "block_pi_id" => $input->block_pi_id ?? null,
                    "contract_id" => $input->contract_id ?? null,
                    "sc_amend_id" => $scAmendId,
                    'create_status' => 1, // 1 for manual pi
                    "pi_status" => "Active",
                    'created_by'=>auth()->user()->id])->all();
                $getUom = uom_by_id();

                // process pi master
                $pi_master_id = $this->bookingPiRepository->storePiMaster($pi_master);
                if($input->tt_foc_type > 0){
                    $this->bookingPiService->ttApprovalProcess($pi_master_id, $input);
                }
                if(isset($input->block_pi_id)){
                    DB::table('cm_pi_master')->where('id', $input->block_pi_id)->update([
                        'block_remaining_value' => $input->block_remaining_value
                    ]);
                }
                // $pi_master_id = 1;
                // file upload
                if ($request->hasFile("files")) {
                    $filePath = $this->fileProcess($request->file('files'));
                    $this->bookingPiRepository->piFileSore($pi_master_id, $filePath, 'PI');
                }

                if($pi_master_id)
                {
                    DB::table('mr_booking_masters as bm')->where('id',$booking_master->id)->update(['status'=>1]);
                }
                $flag = 0;
                $hsCode = '';
                foreach ($input->data as $bookingdetails) {
                    $item_description = $bookingdetails->item_description;
                    foreach($bookingdetails->orderDetails as $bookItemdetails){

                        if($flag == 0 && isset($bookingdetails->hs_code)){
                            $flag = 1;
                            $hsCode = $bookingdetails->hs_code;
                        }else if(isset($bookingdetails->hs_code) && $bookingdetails->hs_code != ''){
                            $hsCode = $bookingdetails->hs_code;
                        }
                        $bookingdetail = $bookItemdetails->orderBom;
                        if($bookingdetail->booking_qty > 0){
                            // $bookingID = $randOrder . $input->booking_supplier_id;
                            /*$booking_status = $bookingdetail->total_booking_require_qty <= $bookingdetail->booking_qty ? 1 : 2;
                            if(isset($bookItemdetails->orderPo) && count($bookItemdetails->orderPo) > 0){
                                $totalGmtQty = collect($bookItemdetails->orderPo)->where('booking_qty', '>', 0)->sum('qty')??0;
                                $booking_status = $totalGmtQty < $bookingdetail->garments_qty?2:1;
                            }
                            // check depends status
                            $orderPoFlag = 0;
                            $poSizeFlag = 0;
                            if(isset($bookItemdetails->orderPo) && is_array($bookItemdetails->orderPo) && count($bookItemdetails->orderPo) > 0){
                                $orderPoFlag = 1;
                            }
                            if(isset($bookItemdetails->poSize) && is_array($bookItemdetails->poSize) && count($bookItemdetails->poSize) > 0){
                                $poSizeFlag = 1;
                            }
                            if(($orderPoFlag == 0 && $poSizeFlag == 0) && (int)$bookingdetail->depends_on > 0){
                                $bookingdetail->depends_on = 0;
                            }
                            if($bookingdetail->depends_on > 0){
                                $bookingdetail->gmt_qty = $bookingdetail->garments_qty;
                            }*/

                            $booking_status = $bookingdetail->total_booking_require_qty <= $bookingdetail->booking_qty ? 1 : 2;
                            $orderPoFlag = 0;
                            $poSizeFlag = 0;
                            if(isset($bookItemdetails->orderPo) && is_array($bookItemdetails->orderPo) && count($bookItemdetails->orderPo) > 0){
                                $orderPoFlag = 1;
                            }
                            if(isset($bookItemdetails->poSize) && is_array($bookItemdetails->poSize) && count($bookItemdetails->poSize) > 0){
                                $poSizeFlag = 1;
                            }
                            if(($orderPoFlag == 0 && $poSizeFlag == 0) && (int)$bookingdetail->depends_on > 0){
                                $bookingdetail->depends_on = 0;
                            }

                            if((int)$bookingdetail->depends_on == 0){
                                $booking_status = $bookingdetail->garments_qty < $bookingdetail->gmt_qty?2:1;
                            }elseif(in_array((int)$bookingdetail->depends_on, [1,4])){
                                if(is_array($bookItemdetails->orderPo) && isset($bookItemdetails->orderPo) && count($bookItemdetails->orderPo) > 0){
                                    $totalGmtQty = collect($bookItemdetails->orderPo)->where('booking_qty', '>', 0)->sum('qty')??0;
                                    $booking_status = $totalGmtQty < $bookingdetail->garments_qty?2:1;
                                    $bookingdetail->garments_qty = $totalGmtQty;
                                    $bookingdetail->total_booking_require_qty = collect($bookItemdetails->orderPo)->where('booking_qty', '>', 0)->sum('booking_max_qty')??0;
                                    $bookingdetail->booking_unit_price = collect($bookItemdetails->orderPo)->where('booking_qty', '>', 0)->avg('booking_unit_price')??0;
                                    $bookingdetail->total_booking_consumption = collect($bookItemdetails->orderPo)->where('booking_qty', '>', 0)->avg('booking_consumption')??0;
                                }
                            }elseif(in_array((int)$bookingdetail->depends_on, [2,6])){
                                if(is_array($bookItemdetails->poSize) && isset($bookItemdetails->poSize) && count($bookItemdetails->poSize) > 0){
                                    $totalGmtQty = collect($bookItemdetails->poSize)->where('booking_qty', '>', 0)->sum('qty')??0;
                                    $booking_status = $totalGmtQty < $bookingdetail->garments_qty?2:1;
                                    $bookingdetail->garments_qty = $totalGmtQty;
                                    $bookingdetail->total_booking_require_qty = collect($bookItemdetails->poSize)->where('booking_qty', '>', 0)->sum('booking_max_qty')??0;
                                    $bookingdetail->booking_unit_price = collect($bookItemdetails->poSize)->where('booking_qty', '>', 0)->avg('booking_unit_price')??0;
                                    $bookingdetail->total_booking_consumption = collect($bookItemdetails->poSize)->where('booking_qty', '>', 0)->avg('booking_consumption')??0;
                                }
                            }elseif(in_array((int)$bookingdetail->depends_on, [3,5])){
                                if(is_array($bookItemdetails->orderPo) && isset($bookItemdetails->orderPo) && count($bookItemdetails->orderPo) > 0){
                                    $bookingSelect = collect($bookItemdetails->orderPo)->where('po_booking_qty', '>', 0);
                                    $bookingPoSize = array_column($bookingSelect->toArray(), 'poSize');
                                    $bookingMerge = array();
                                    foreach ($bookingPoSize as $key => $value) {
                                        if (is_array($value)) {
                                            $bookingMerge = array_merge($bookingMerge, $value);
                                        } else {
                                            $bookingMerge[$key] = $value;
                                        }
                                    }
                                    $totalGmtQty = collect($bookingMerge)->where('booking_qty', '>', 0)->sum('qty')??0;
                                    $booking_status = $totalGmtQty < $bookingdetail->garments_qty?2:1;
                                    $bookingdetail->garments_qty = $totalGmtQty;
                                    $bookingdetail->total_booking_require_qty = collect($bookingMerge)->where('booking_qty', '>', 0)->sum('booking_max_qty')??0;
                                    $bookingdetail->booking_unit_price = collect($bookingMerge)->where('booking_qty', '>', 0)->avg('booking_unit_price')??0;
                                    $bookingdetail->total_booking_consumption = collect($bookingMerge)->where('booking_qty', '>', 0)->avg('booking_consumption')??0;
                                }
                            }
                            if((int)$bookingdetail->depends_on > 0){
                                $bookingdetail->gmt_qty = $bookingdetail->garments_qty;
                                $bookingdetail->booking_unit_price = number_format($bookingdetail->booking_unit_price, 4,'.', '');
                                $bookingdetail->total_booking_consumption = number_format($bookingdetail->total_booking_consumption, 4,'.', '');
                            }
                            // dd($input->data, $bookingdetail, $booking_status);
                            $id = DB::table('mr_booking')
                            ->insertGetId([
                                "booking_master_id" => $booking_master->id,
                                'mr_booking_id' => $bookingID,
                                'mr_order_bom_costing_booking_id' => $bookingdetail->id,
                                'mr_cat_item_id' => $bookingdetail->mr_cat_item_id,
                                'mr_cat_item_mcat_id' => $bookingdetail->mr_material_category_mcat_id,
                                'mr_material_color_id' => $bookingdetail->clr_id,
                                'size' => $bookingdetail->size,
                                'gmt_qty' => $bookingdetail->gmt_qty,
                                'qty' => $bookingdetail->garments_qty,
                                // 'req_qty' => $bookingdetail->precost_req_qty,
                                'req_qty' => $bookingdetail->total_booking_require_qty,
                                'booking_qty' => $bookingdetail->booking_qty,
                                'booking_value' => $bookingdetail->total_booking_value,
                                'booking_consumption' => $bookingdetail->total_booking_consumption,
                                'booking_unit_price' => $bookingdetail->booking_unit_price,
                                'mr_supplier_sup_id' => $input->booking_supplier_id,
                                'delivery_date' => $input->shipment_date,
                                'order_id' => $bookingdetail->order_id,
                                'currency' => $bookingdetail->currency,
                                'art_id' => $bookingdetail->mr_article_id,
                                'created_by' => auth()->user()->id,
                                'booking_type' => $bookingdetail->booking_type,
                                'description' => $item_description,
                                'depends_on'=>$bookingdetail->depends_on,
                                'uom'=>collect($getUom)->where('measurement_name', $bookingdetail->uom)->pluck('id')->first()??'',
                                'booking_status' => $booking_status
                            ]);
                            $pi_details_id = DB::table('cm_pi_details')->insertGetId([
                                'pi_id'=>$pi_master_id,
                                'booking_id'=>$id,
                                'hs_code'=>$hsCode,
                                'order_id'=>$bookingdetail->order_id,
                                'mr_supplier_sup_id'=>$input->booking_supplier_id,
                                'mr_order_bom_costing_booking_id'=>$bookingdetail->id,
                                'mr_cat_item_mcat_id'=>$bookingdetail->mr_material_category_mcat_id,
                                'mr_cat_item_id'=>$bookingdetail->mr_cat_item_id,
                                'depends_on'=>$bookingdetail->depends_on,
                                'clr_id'=> $bookingdetail->clr_id,
                                'art_id'=>$bookingdetail->mr_article_id,
                                'size'=>$bookingdetail->size,
                                'consumption'=>$bookingdetail->total_booking_consumption,
                                'bk_consumption'=>$bookingdetail->total_booking_consumption,
                                'uom'=>collect($getUom)->where('measurement_name', $bookingdetail->uom)->pluck('id')->first()??'',
                                'req_qty'=>$bookingdetail->total_booking_require_qty,
                                'booking_qty'=>$bookingdetail->booking_qty,
                                'currency'=> $bookingdetail->currency,
                                'delivery_date'=>$input->shipment_date,
                                'pi_qty'=> $bookingdetail->booking_qty,
                                'pi_unit_price'=> $bookingdetail->booking_unit_price,
                                'bk_unit_price'=> $bookingdetail->booking_unit_price,
                                'bk_value'=> $bookingdetail->total_booking_value,
                                'pi_value'=> $bookingdetail->total_booking_value,
                                'garments_qty' => $bookingdetail->garments_qty,
                                'description' => $item_description,
                                'contract_id' => $bookingdetail->sales_contract_id??null,
                                'sc_amend_id' => $bookingdetail->sc_amend_id??null
                            ]);

                            if($bookingdetail->booking_type == 'po_costing')
                                {
                                DB::table('mr_po_bom_costing_booking')->where('id',$bookingdetail->id)->update(['booking_status' => $booking_status, 'booking_ref_id'=>$bookingID]);
                            }else{
                                DB::table('mr_order_bom_costing_booking')->where('id',$bookingdetail->id)->update(['booking_status' => $booking_status, 'booking_ref_id'=>$bookingID]);
                            }

                            if($bookingdetail->depends_on == '1'){
                                foreach ($bookItemdetails->orderPo as $key => $po) {
                                    if($po->qty > 0 && $po->booking_qty > 0){
                                        $poids[] = $po->po_id;
                                        $reqQty = $po->booking_max_qty??$po->req_qty;
                                        $remarks = $po->remarks;
                                        if((int)$po->clr_id > 0) {
                                            $clrName = $colorList[$po->clr_id]??null;
                                            if($clrName == $po->color_name) {
                                                $remarks = null;
                                            }
                                        }
                                        DB::table('mr_booking_details')
                                        ->insert([
                                            "booking_master_id" => $booking_master->id,
                                            'booking_id' => $id,
                                            'po_id' => $po->po_id,
                                            'crl_id' => $po->clr_id,
                                            'gmt_clr_id' => $po->gmt_clr_id??null,
                                            'remarks' => $remarks,
                                            'art_id' => isset($po->mr_article_id) ? $po->mr_article_id : null,
                                            'unit_consumption' => $po->booking_consumption,
                                            'qty' => $po->booking_qty,
                                            'req_qty' => $reqQty,
                                            'garment_qty' => $po->qty,
                                            'price' => $po->booking_unit_price,
                                            'description' => $item_description
                                        ]);

                                        DB::table('cm_pi_size_details')
                                        ->insert([
                                            "booking_master_id" => $booking_master->id,
                                            'cm_pi_master_id'=>$pi_master_id,
                                            'cm_pi_details_id'=>$pi_details_id,
                                            'garment_qty' => $po->qty,
                                            'po_id' => $po->po_id,
                                            'clr_id' => $po->clr_id,
                                            'gmt_clr_id' => $po->gmt_clr_id??null,
                                            'remarks' => $remarks,
                                            'art_id' => isset($po->mr_article_id) ? $po->mr_article_id : null,
                                            'bk_unit_consumption' => $po->booking_consumption,
                                            'pi_unit_consumption' => $po->booking_consumption,
                                            'bk_unit_price' =>  $po->booking_unit_price,
                                            'pi_price' =>  $po->booking_unit_price,
                                            'bk_qty' => $po->booking_qty,
                                            'pi_qty' => $po->booking_qty,
                                            'bk_value' => number_format($po->booking_unit_price * $po->booking_qty,2,'.',''),
                                            'pi_value' => number_format($po->booking_unit_price * $po->booking_qty,2,'.',''),
                                            'created_at' => date('Y-m-d H:i:s'),
                                        ]);
                                    }

                                }
                            }else if($bookingdetail->depends_on == '2' || $bookingdetail->depends_on == '6'){
                                foreach ($bookItemdetails->poSize as $key => $po) {
                                    $poids[] = $po->po_id;
                                    $reqQty = $po->booking_max_qty??$po->req_qty;
                                    DB::table('mr_booking_details')
                                        ->insert([
                                            "booking_master_id" => $booking_master->id,
                                            'booking_id' => $id,
                                            'po_id' => $po->po_id,
                                            'size_id' => $po->mr_product_size_id,
                                            'unit_consumption' => $po->booking_consumption,
                                            'qty' => $po->booking_qty,
                                            'garment_qty' => $po->qty,
                                            'req_qty' => $reqQty,
                                            'price' => $po->booking_unit_price,
                                            'description' => $item_description
                                        ]);
                                        DB::table('cm_pi_size_details')
                                        ->insert([
                                            'cm_pi_master_id'=>$pi_master_id,
                                            'cm_pi_details_id'=>$pi_details_id,
                                            'garment_qty' => $po->qty,
                                            'po_id' => $po->po_id,
                                            'size_id' => $po->mr_product_size_id,
                                            'bk_unit_consumption' => $po->booking_consumption,
                                            'pi_unit_consumption' => $po->booking_consumption,
                                            'bk_unit_price' =>  $po->booking_unit_price,
                                            'pi_price' =>  $po->booking_unit_price,
                                            'bk_qty' => $po->booking_qty,
                                            'pi_qty' => $po->booking_qty,
                                            'bk_value' => number_format($po->booking_unit_price * $po->booking_qty,2,'.',''),
                                            'pi_value' => number_format($po->booking_unit_price * $po->booking_qty,2,'.',''),
                                            'created_at' => date('Y-m-d H:i:s'),
                                        ]);
                                }
                            }else if($bookingdetail->depends_on == '3' || $bookingdetail->depends_on == '5'){
                                foreach ($bookItemdetails->orderPo as $key => $po) {
                                    foreach ($po->poSize as $key => $value) {
                                        if(!empty($value->booking_consumption) && !empty($value->booking_unit_price) && !empty($value->booking_qty) && $value->booking_qty > 0)
                                        {
                                            $poids[] = $value->po_id;
                                            $reqQty = $value->booking_max_qty??$value->req_qty;
                                            DB::table('mr_booking_details')
                                            ->insert([
                                                "booking_master_id" => $booking_master->id,
                                                'booking_id' => $id,
                                                'po_id' => $value->po_id,
                                                'crl_id' => $po->clr_id,
                                                'size_id' => $value->mr_product_size_id,
                                                'size_length' => $value->size_length??'',
                                                'unit_consumption' => $value->booking_consumption,
                                                'qty' => $value->booking_qty,
                                                'req_qty' => $reqQty,
                                                'garment_qty' => $value->qty,
                                                'price' => $value->booking_price,
                                                'description' => $item_description
                                            ]);
                                            DB::table('cm_pi_size_details')
                                            ->insert([
                                                'cm_pi_master_id'=>$pi_master_id,
                                                'cm_pi_details_id'=>$pi_details_id,
                                                'garment_qty' => $value->qty,
                                                'po_id' => $value->po_id,
                                                'clr_id' => $po->clr_id,
                                                'size_id' => $value->mr_product_size_id,
                                                'bk_unit_consumption' => $value->booking_consumption,
                                                'pi_unit_consumption' => $value->booking_consumption,
                                                'bk_unit_price' =>  $value->booking_unit_price,
                                                'pi_price' =>  $value->booking_unit_price,
                                                'bk_qty' => $value->booking_qty,
                                                'pi_qty' => $value->booking_qty,
                                                'bk_value' => number_format($value->booking_unit_price * $value->booking_qty,2,'.',''),
                                                'pi_value' => number_format($value->booking_unit_price * $value->booking_qty,2,'.',''),
                                                'created_at' => date('Y-m-d H:i:s'),
                                            ]);
                                        }
                                    }

                                }
                            }else if($bookingdetail->depends_on == '4'){
                                foreach ($bookItemdetails->orderPo as $key => $po) {
                                    if($po->qty > 0 && $po->booking_qty > 0){
                                        $poids[] = $po->po_id;
                                        $reqQty = $po->booking_max_qty??$po->req_qty;
                                        DB::table('mr_booking_details')
                                        ->insert([
                                            "booking_master_id" => $booking_master->id,
                                            'booking_id' => $id,
                                            'po_id' => $po->po_id,
                                            'crl_id' => $po->clr_id,
                                            'unit_consumption' => $po->booking_consumption,
                                            'qty' => $po->booking_qty,
                                            'garment_qty' => $po->qty,
                                            'req_qty' => $reqQty,
                                            'carton_type_id' => $po->carton_type_id??'',
                                            'country_id' => $po->po_delivery_country_id,
                                            'price' => $po->booking_unit_price,
                                            'description' => $item_description
                                        ]);

                                        DB::table('cm_pi_size_details')
                                        ->insert([
                                            'cm_pi_master_id'=>$pi_master_id,
                                            'cm_pi_details_id'=>$pi_details_id,
                                            'garment_qty' => $po->qty,
                                            'po_id' => $po->po_id,
                                            'clr_id' => $po->clr_id,
                                            'country_id' => $po->po_delivery_country_id,
                                            'bk_unit_consumption' => $po->booking_consumption,
                                            'pi_unit_consumption' => $po->booking_consumption,
                                            'bk_unit_price' =>  $po->booking_unit_price,
                                            'pi_price' =>  $po->booking_unit_price,
                                            'bk_qty' => $po->booking_qty,
                                            'pi_qty' => $po->booking_qty,
                                            'carton_type_id' => $po->carton_type_id??'',
                                            'bk_value' => number_format($po->booking_unit_price * $po->booking_qty,2,'.',''),
                                            'pi_value' => number_format($po->booking_unit_price * $po->booking_qty,2,'.',''),
                                            'created_at' => date('Y-m-d H:i:s'),
                                        ]);
                                    }

                                }
                            }
                        }
                    }

                    if(isset($bookItemdetails->orderPo)){
                        $po_ids = collect($bookItemdetails->orderPo)->pluck('po_id')->all();
                        DB::table('mr_purchase_order')->whereIn('po_id',$po_ids)->update(['po_status'=>1]);
                    }
                }
                // purchase order lock
                if(count(array_filter($poids)) > 0){
                    $poids = array_filter(array_unique($poids));
                    DB::table('mr_purchase_order')->whereIn('po_id',$poids)->update(['lock_status'=>1]);
                }

                $result['type'] = 'success';
                $result['url'] = url('merch/proforma_invoice');
                $result['message'] = "Booking create successfully!";
            }
            // purchase order lock
            /*if(count(array_filter($poids)) > 0){
                $poids = array_filter(array_unique($poids));
                DB::table('mr_purchase_order')->whereIn('po_id',$poids)->update(['lock_status'=>1]);
            }*/
            $result['type'] = 'success';
            $result['url'] = url('merch/proforma_invoice');
            $result['message'] = "Booking create successfully!";
            DB::commit();
            return response()->json($result);
        } catch (\Exception $e) {
            DB::rollback();
            $result['message'] = $e->getMessage();
            return response()->json($result);
        }
    }
    public function fileProcess($file)
    {
        $extension = $file->getClientOriginalExtension();
        $filename = uniqid() .'-'. date('ymdHis');

        $directory = 'assets/files/pi/' . date("Y").'/'.date("m").'/'.date("d") . '/';
        //If the directory doesn't already exists.
        if (!is_dir($directory)) {
            //Create our directory.
            mkdir($directory, 0755, true);
        }
        $directory = '/' . $directory;
        $file->move(public_path($directory), $filename);

        $dir = $directory . $filename;

        return $dir;

    }
}
