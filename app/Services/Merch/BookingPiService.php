<?php

namespace App\Services\Merch;

use App\User;
use DB, Validator;
use App\Models\Merch\TexCount;
use App\Models\Merch\MrBooking;
use App\Models\Merch\MrStyleColor;
use App\Models\Merch\CmPiSizeDetail;
use App\Models\Commercial\CmPiMaster;
use App\Models\Merch\MrSupplierShade;
use Illuminate\Support\Facades\Cache;
use App\Models\Merch\CmPiZipperDetail;
use App\Models\Merch\MrCommonApproval;
use App\Repository\Merch\BookingPiRepository;
use App\Notifications\Merch\PITTPaymentApprovalNotification;

class BookingPiService
{
    protected $bookingPiRepository;
    public function __construct(BookingPiRepository $bookingPiRepository)
    {
        $this->bookingPiRepository = $bookingPiRepository;
    }

    public function bookingInfo($request)
    {
        try {
            if(isset($request->type) && $request->type == 'no'){
                $id = trim($request->booking_no);
                $data = $this->bookingIdWise($id);
            }else{
                $data = $this->bookingFilterWise($request);
            }
            $data['type'] = 'success';
            // dd($data);
            return $data;
        } catch (\Exception $e) {
            $data['type'] = 'error';
            $data['message'] = $e->getMessage();
            return $data;
        }
    }
    public function bookingIdWise($id)
    {
        $data['booking'] = '';
        $buyer = buyer_by_id();
        $supplier = supplier_by_id();
        $unit = unit_by_id();
        $item = item_by_id();
        $color = material_color_by_id();
        $article = article_by_id();

        $booking = $this->bookingPiRepository->bookingIdWiseMasterInfo($id);
        $details = $this->bookingPiRepository->bookingIdWiseDetailsInfo($id);
        // pi details
        $piDetails = $this->bookingPiRepository->bookingIdWisePiDetailsInfo($id);

        $piDetails = collect($piDetails)->groupBy(function($item){
            return $item->booking_id."-".$item->mr_order_bom_costing_booking_id;
        })->map(function($q){
            return $q->first();
        });


        if($booking != null && count($details) > 0){
            $booking->buyer_name = $buyer[$booking->mr_buyer_b_id]->b_name??'';
            $booking->supplier_name = $supplier[$booking->mr_supplier_sup_id]->sup_name??'';
            $booking->unit_name = isset($unit[$booking->unit_id]) ? $unit[$booking->unit_id]['hr_unit_short_name'] : '';
            $details = collect($details)->map(function($q)use($piDetails){
                if(!isset($piDetails[$q->mr_booking_id.'-'.$q->mr_order_bom_costing_booking_id])){
                    return $q;
                }
            });
            // dd($details);
            $details = array_filter($details->toArray());
            $details = $this->getItemInfos($details);
            $detailsCatGroup = $this->itemCategoryGroupDetails($details);
            $item_name = $details[0]->item_name;
            $item_currency = $details[0]->currency;
            $order_code = $details[0]->order_code;
            $article_name = $details[0]->article_name;
            if($item_name == 'Zipper' || $item_name == 'Hidden Zipper')
            {
                $data['booking_details'] = $this->zipperBookingDetails($details[0]->id);
            }elseif ($item_name == 'Thread') {

            }

            $data['item_name'] = $item_name;
            $data['item_currency'] = $item_currency;
            $data['order_code'] = $order_code;
            $data['article_name'] = $article_name;
            $data['details'] = $detailsCatGroup;
            $data['booking'] = $booking;
        }

        return $data;
    }
    public function bookingFilterWise($request)
    {
        $items = [];
        $getBooking = $this->bookingPiRepository->getBookingInfoFilter($request);
        if(count($getBooking) == 0){
            return $items;
        }
        $getBookingId = array_column($getBooking, 'mr_booking_id');
        $getItems = $this->bookingPiRepository->bookingMultiIdsWiseDetailsInfo($getBookingId);
        if(count($getItems) == 0){
            return $items;
        }
        // pi details
        $piDetails = $this->bookingPiRepository->bookingMultiIdsWisePiDetailsInfo($getBookingId);
        $piDetails = collect($piDetails)->groupBy(function($item){
            return $item->booking_id."-".$item->mr_order_bom_costing_booking_id;
        })->map(function($q){
            return $q->first();
        });

        $supplier = supplier_by_id();
        $item = item_by_id();
        $color = material_color_by_id();
        $article = article_by_id();
        $season = season_by_id();
        $getItems = collect($getItems)->map(function($q)use($supplier, $item, $color, $article, $season, $piDetails){

            if(!isset($piDetails[$q->mr_booking_id.'-'.$q->mr_order_bom_costing_booking_id])){
                $q->item_name = $item[$q->mr_cat_item_id]->item_name;
                $q->article_name = $article[$q->art_id]->art_name??'';
                $q->composition = $article[$q->art_id]->composition??'';
                $q->construction = $article[$q->art_id]->construction??'';
                $q->color_name = $color[$q->mr_material_color_id]->clr_name??'';
                $q->supplier_name = $supplier[$q->mr_supplier_sup_id]->sup_name??'';
                $q->category_name = $q->mr_cat_item_mcat_id == 1?'fabric':'trims';
                $article = $q->art_id == null?'N/A':$q->art_id;
                $color = $q->mr_material_color_id == null?'N/A':$q->mr_material_color_id;
                $size = $q->size == null?'N/A':$q->size;
                $tex_count = $q->texcount == null?'N/A':$q->texcount;
                $q->item_group = $q->order_id.'-'.$q->mr_cat_item_id.'-'.$article.'-'.$color.'-'.$size.'-'.$tex_count;
                $extraQty = ($q->consumption * $q->extra_percent)/100;
                $q->extra_qty = number_format((float)$extraQty, 4, '.', '');
                $q->unit_consumption = number_format((float)$q->extra_qty + $q->consumption, 4, '.', '');
                $q->season_name = $season[$q->mr_season_se_id]->se_name;
                unset($q->created_at, $q->updated_at, $q->created_by, $q->updated_by);
                return $q;
            }
        });
        $getItems = array_filter($getItems->toArray());
        $getItems = collect($getItems)->keyBy('id');
        $getItems = collect($getItems)->groupBy('mr_booking_id', true);
        // dd($getItems);
        $data['getItems'] = $getItems;
        return $data;
    }

    public function getItemInfos($details)
    {
        $buyer = buyer_by_id();
        $supplier = supplier_by_id();
        $item = item_by_id();
        $color = material_color_by_id();
        $article = article_by_id();
        $details = collect($details)->map(function($q)use($supplier, $item, $color, $article){
            $q->item_name = $item[$q->mr_cat_item_id]->item_name;
            $q->article_name = $article[$q->art_id]->art_name??'';
            $q->composition = $article[$q->art_id]->composition??'';
            $q->construction = $article[$q->art_id]->construction??'';
            $q->color_name = $color[$q->mr_material_color_id]->clr_name??'';
            $q->supplier_name = $supplier[$q->mr_supplier_sup_id]->sup_name??'';
            $q->category_name = $q->mr_cat_item_mcat_id == 1?'fabric':'trims';
            $article = $q->art_id == null?'N/A':$q->art_id;
            $color = $q->mr_material_color_id == null?'N/A':$q->mr_material_color_id;
            $size = $q->size == null?'N/A':$q->size;
            $tex_count = $q->texcount == null?'N/A':$q->texcount;
            $q->item_group = $q->order_id.'-'.$q->mr_cat_item_id.'-'.$article.'-'.$color.'-'.$size.'-'.$tex_count;
            $extraQty = ($q->consumption * $q->extra_percent)/100;
            $q->extra_qty = number_format((float)$extraQty, 4, '.', '');
            $q->unit_consumption = number_format((float)$q->extra_qty + $q->consumption, 4, '.', '');
            unset($q->created_at, $q->updated_at, $q->created_by, $q->updated_by);
            return $q;
        });


        return $details;
    }

    public function itemCategoryGroupDetails($details)
    {
        return collect($details)->groupBy('category_name', true)
            ->map(function($q){
                return collect($q)->groupBy('item_group', true)->map(function($s){
                    $b = (object)[];
                    $x = array_values($s->toArray());
                    $b = clone $x[0];

                    $b->pi_price = $b->booking_unit_price ? $b->booking_unit_price : 0;

                    $b->pi_qty = (int) $s->sum('booking_qty');
                    $b->pi_value = number_format((float)($b->pi_price * $b->pi_qty)??0, 4, '.', '');
                    unset($b->item_group);
                    $b->details = $s;
                    return $b;
                });
            });
    }

    public function zipperBookingDetails($booking_id)
    {
        $booking_details = $this->bookingPiRepository->zipperBookingDetails($booking_id);

        if(!$booking_details->isEmpty())
        {
            $booking_details = collect($booking_details)->groupBy('clr_id')->map(function($q){
                $color = (object)[];
                $color->name = collect($q)->first()->clr_name;
                $color->pc_nine = collect($q)->first()->pc_nine;
                $color->tape = collect($q)->groupBy('tape_id')->map(function($t){
                    $tape = (object)[];
                    $tape->name = collect($t)->first()->tape_color;
                    $tape->sizes = clone $t;
                    $tape->total_size = count($t);
                    return $tape;
                })->values();
                $color->total_tape = count($color->tape);
                return $color;
            })->values();
        }
        return $booking_details;
    }

    public function itemBreakdownDetails()
    {

    }

    public function selectedItemBookingInfo($request)
    {
        $getItems = collect($request->all());

        try {
            $getItems = json_decode(json_encode($getItems), FALSE);
            $data['details'] = $this->getItemInfos($getItems);
            $data['type'] = 'success';
            return $data;
        } catch (\Exception $e) {
            $data['type'] = 'error';
            $data['message'] = $e->getMessage();
            return $data;
        }

    }

    public function piStoreProcess($request)
    {
        $data['type'] = 'error';
        DB::beginTransaction();
        try {
            $input = json_decode($request->inputs);

            $scCheck = $input->contract_id??'';
            if($scCheck == ''){
                $result['message'] = "This Sales Contract is required!";
                return response()->json($result);
            }
            $scAmendId = $this->bookingPiRepository->scIdByLockAmendId($scCheck);
            if($scAmendId == null){
                $result['message'] = "This Sales Contract Amend not found!";
                return response()->json($result);
            }
            $item_names = ['Zipper', 'Hidden Zipper', 'Thread', 'D-CORE', 'Drawcord','Draw Cord'];
            $itemDetails = $input->pi_details;
            $total_bk_qty = 0;
            $total_pi_qty = 0;
            $total_pi_value = 0;
           // $item_name = $itemDetail->item_name;

            foreach ($itemDetails as $itemDetail) {
                foreach ($itemDetail->orderDetails as $pi_data) {
                    if (in_array($itemDetail->item_name, $item_names)) {
                        $total_pi_qty += $pi_data->orderBom->total_pi_qty ?? 0;
                        $total_bk_qty += $pi_data->orderBom->total_booking_qty ?? 0;
                    } else {
                        $total_pi_qty += $pi_data->orderBom->pi_qty ?? 0;
                    }
                    $total_pi_value += $pi_data->orderBom->total_pi_value ?? 0;
                }
            }

            $total_pi_qty = $input->total_pi_qty ?? $total_pi_qty;
            $total_pi_value = $input->total_pi_value ?? $total_pi_value;
            $total_bk_qty = $input->total_booking_qty ?? $total_bk_qty;
            // dd($total_pi_qty,$total_pi_value,$total_bk_qty,$input);
            if(isset($input->pi_no)){
                $input->pi_no = trim($input->pi_no);
            }
            $library_type = $input->booking_master->library_type;
            $pi_master = collect($input)->only([
                "pi_no", "ship_mode", "pi_date", "pi_category", "hs_code", "remarks","last_shipment_date","tt_foc_type","tt_payment_type"
            ])->merge(["total_pi_qty" => $total_pi_qty,
                "total_pi_value" => $total_pi_value,
                "unit_id" => $input->booking_master->unit_id,
                "mr_buyer_b_id" => $input->booking_master->mr_buyer_b_id,
                "mr_supplier_sup_id" => $input->booking_master->booking_supplier_id,
                "booking_master_id" => $input->booking_master->id,
                "block_pi_id" => $input->block_pi_id ?? null,
                "contract_id" => $input->contract_id ?? null,
                "sc_amend_id" => $scAmendId,
                "pi_status" => "Active",
                'created_by' => auth()->id(),
                'library_type' => $library_type,
                'notify_unit_id' => $input->booking_master->notify_unit_id
                ])->all();

            // process pi master
            $pi_master_id = $this->bookingPiRepository->storePiMaster($pi_master);
            if($input->tt_foc_type > 0)
            {
                $this->ttApprovalProcess($pi_master_id, $input);
            }

            if(isset($input->block_pi_id)){
                DB::table('cm_pi_master')->where('id', $input->block_pi_id)->update([
                    'block_remaining_value' => $input->block_remaining_value
                ]);
            }
            // file upload
            if ($request->hasFile("files")) {
                $filePath = $this->fileProcess($request->file('files'));
                $this->bookingPiRepository->piFileSore($pi_master_id, $filePath, 'PI');
            }

            if ($pi_master_id) {
                $pi_status = $total_bk_qty <= $total_pi_qty ? 1 : 2;
                DB::table('mr_booking_masters as bm')->where('id', $input->booking_master->id)->update(['status' => 1, 'pi_status' => $pi_status]);
            }

            foreach ($itemDetails as $itemDetail) {
                foreach ($itemDetail->orderDetails as $pi_data) {

                    $bookingdetail = $pi_data->orderBom;

                    $order_booking_qty = 0;
                    if (in_array($bookingdetail->item_name, $item_names)) {
                        $order_booking_qty += $bookingdetail->total_booking_qty ?? 0;
                        if (in_array($bookingdetail->item_name, ['Zipper', 'Hidden Zipper', 'Drawcord'])) {
                            $booking_unit_price = $bookingdetail->booking_unit_price;
                        } else {
                            $booking_unit_price = $bookingdetail->total_booking_price;
                        }
                    } else {
                        $order_booking_qty += $bookingdetail->booking_qty ?? 0;
                        $booking_unit_price = $bookingdetail->precost_unit_price;
                    }

                    if (in_array($bookingdetail->item_name, ['Thread', 'D-CORE'])) {
                        $booking_unit_price = number_format($bookingdetail->total_booking_value / $order_booking_qty, 4, '.', '');
                        $pi_unit_price = number_format($bookingdetail->total_pi_value / $bookingdetail->total_pi_qty, 4, '.', '');
                    } else {
                        $pi_unit_price = $bookingdetail->pi_unit_price;
                    }

                    $uom = $bookingdetail->uom;
                    if (in_array($bookingdetail->item_name, ['Zipper', 'Hidden Zipper', 'Drawcord','Draw Cord'])) {
                        $uom = 7;
                    } else if (in_array($bookingdetail->item_name, ['Thread', 'D-CORE'])) {
                        $uom = 8;
                    }
                    $order_po_color = [];
                    if(in_array($bookingdetail->item_name,['Zipper','Hidden Zipper','Drawcord','Draw Cord']))
                    {
                        $order_po_color = collect($pi_data->orderPo)
                            ->groupBy('clr_id')
                            ->map(fn($group) => $group->flatMap->po_details->unique()->values()->toArray())
                            ->toArray(); 
                        
                    }
                    
                    $pi_details_id = DB::table('cm_pi_details')->insertGetId([
                        'pi_id' => $pi_master_id,
                        'hs_code' => $input->hs_code ?? '',
                        'booking_id' => $bookingdetail->booking_id,
                        'order_id' => $bookingdetail->order_id,
                        'mr_supplier_sup_id' => $bookingdetail->mr_supplier_sup_id,
                        'mr_order_bom_costing_booking_id' => $bookingdetail->mr_order_bom_costing_booking_id,
                        'mr_cat_item_mcat_id' => $bookingdetail->mr_cat_item_mcat_id,
                        'mr_cat_item_id' => $bookingdetail->mr_cat_item_id,
                        'depends_on' => $bookingdetail->depends_on,
                        'clr_id' => $bookingdetail->mr_material_color_id,
                        'art_id' => $bookingdetail->art_id,
                        'size' => $bookingdetail->size,
                        'consumption' => $bookingdetail->total_pi_consumption,
                        'bk_consumption' => $bookingdetail->total_booking_consumption,
                        'uom' => $uom,
                        'req_qty' => $order_booking_qty,
                        'booking_qty' => $order_booking_qty,
                        'currency' => $bookingdetail->currency,
                        'delivery_date' => $bookingdetail->delivery_date,
                        'pi_qty' => $bookingdetail->total_pi_qty,
                        'pi_unit_price' => $pi_unit_price,
                        'bk_unit_price' => $booking_unit_price,
                        'bk_value' => $bookingdetail->total_booking_value,
                        'pi_value' => $bookingdetail->total_pi_value,
                        'garments_qty' => $bookingdetail->garments_qty ?? '',
                        'contract_id' => $bookingdetail->sales_contract_id??null,
                        'sc_amend_id' => $bookingdetail->sc_amend_id??null,
                        'po_details' => json_encode($order_po_color)
                    ]);

                    if (in_array($bookingdetail->item_name, ['Thread', 'D-CORE'])) {

                        foreach ($pi_data->orderPo as $key => $po) {
                            if ($po->checked) {
                                if($library_type == 1)
                                {
                                    foreach ($po->shades as $key => $shade) {

                                        if (!empty($shade->shade_id)) {
                                            $texes = collect($shade->tex)->where('pi_qty','>',0);
                                            foreach ($texes as $key => $value) {

                                                if (!empty($value->pi_unit_consumption) && !empty($value->pi_price) && !empty($value->pi_qty)) {
                                                    DB::table('cm_pi_size_details')
                                                        ->insert([
                                                            'cm_pi_master_id' => $pi_master_id,
                                                            'cm_pi_details_id' => $pi_details_id,
                                                            'garment_qty' => $po->qty,
                                                            'po_id' => $po->po_id,
                                                            'clr_id' => $po->clr_id,
                                                            'shade_id' => $shade->shade_id,
                                                            'brand' => $value->brand,
                                                            'tex_id' => $value->id,
                                                            'bk_unit_consumption' => $value->unit_consumption,
                                                            'pi_unit_consumption' => $value->pi_unit_consumption,
                                                            'bk_unit_price' => $value->price,
                                                            'pi_price' => $value->pi_price,
                                                            'bk_qty' => $value->req_qty,
                                                            'pi_qty' => $value->pi_qty,
                                                            'bk_value' => $value->total_value,
                                                            'pi_value' => $value->pi_value,
                                                            'remarks' => $shade->remarks,
                                                            'created_at' => date('Y-m-d H:i:s'),
                                                        ]);
                                                }

                                            }
                                        }
                                    }
                                }elseif($library_type == 2){
                                    foreach ($po->texes as $key => $value) {
                                        if (!empty($value->pi_unit_consumption) && !empty($value->pi_price) && !empty($value->pi_qty)) {

                                            DB::table('cm_pi_size_details')
                                                ->insert([
                                                    'cm_pi_master_id' => $pi_master_id,
                                                    'cm_pi_details_id' => $pi_details_id,
                                                    'garment_qty' => $po->qty,
                                                    'po_id' => $po->po_id,
                                                    'clr_id' => $po->clr_id,
                                                    'shade_id' => $value->shade_id,
                                                    'brand' => $value->brand,
                                                    'tex_id' => $value->tex_id,
                                                    'bk_unit_consumption' => $value->bk_unit_consumption,
                                                    'pi_unit_consumption' => $value->pi_unit_consumption,
                                                    'bk_unit_price' => $value->bk_price,
                                                    'pi_price' => $value->pi_price,
                                                    'bk_qty' => $value->bk_qty,
                                                    'pi_qty' => $value->pi_qty,
                                                    'bk_value' => $value->bk_value,
                                                    'pi_value' => $value->pi_value,
                                                    'remarks' => $value->remarks,
                                                    'created_at' => date('Y-m-d H:i:s'),
                                                ]);
                                        }

                                    }
                                }else{
                                    foreach ($po->shades as $key => $shade) {
                                        if (!empty($shade->shade_id)) {
                                            $texes = collect($shade->texes)->where('pi_qty','>',0);
                                            foreach ($texes as $key => $value) {

                                                if (!empty($value->pi_unit_consumption) && !empty($value->pi_price) && !empty($value->pi_qty)) {
                                                    DB::table('cm_pi_size_details')
                                                        ->insert([
                                                            'cm_pi_master_id' => $pi_master_id,
                                                            'cm_pi_details_id' => $pi_details_id,
                                                            'garment_qty' => $po->qty,
                                                            'po_id' => $po->po_id,
                                                            'clr_id' => $po->clr_id,
                                                            'shade_id' => $shade->shade_id,
                                                            'brand' => $value->brand,
                                                            'tex_id' => $value->tex_id,
                                                            'bk_unit_consumption' => $value->bk_unit_consumption,
                                                            'pi_unit_consumption' => $value->pi_unit_consumption,
                                                            'bk_unit_price' => $value->bk_price,
                                                            'pi_price' => $value->pi_price,
                                                            'bk_qty' => $value->bk_qty,
                                                            'pi_qty' => $value->pi_qty,
                                                            'bk_value' => $value->bk_value,
                                                            'pi_value' => $value->pi_value,
                                                            'remarks' => $value->remarks,
                                                            'created_at' => date('Y-m-d H:i:s'),
                                                            'extra_qty' => $value->extra_qty,
                                                            'percentage' => $value->percentage,
                                                            'stitch_position' => $value->stitch_position,
                                                            'stock_booking_qty' => $value->stock_booking_qty,
                                                            'booking_req_qty' => $value->booking_req_qty,
                                                        ]);
                                                }

                                            }
                                        }
                                    }
                                }
                            }
                        }

                    } else if ($bookingdetail->depends_on == '3') {
                        $updated_details_id = [];
                        // dd($pi_data->orderPo);
                        foreach ($pi_data->orderPo as $po) {

                            if (in_array($bookingdetail->item_name, ['Zipper', 'Hidden Zipper', 'Drawcord','Draw Cord'])) {

                                foreach ($po->poSize as $value) {

                                    if (!empty($value->size_length) && !empty($value->pi_unit_consumption) && !empty($value->pi_price) && !empty($value->pi_qty)) {
                                        DB::table('cm_pi_zipper_details')
                                            ->insert([
                                                'cm_pi_master_id' => $pi_master_id,
                                                'cm_pi_details_id' => $pi_details_id,
                                                'po_id' => $po->po_id,
                                                'clr_id' => $po->clr_id,
                                                'tape_id' => $po->tape_id,
                                                'size_name' => $value->size_name,
                                                'size_length' => $value->size_length,
                                                'qty' => $value->qty,
                                                'mr_product_size_name' => $value->mr_product_size_name,
                                                'mr_product_size_id' => $value->mr_product_size_id,
                                                'bk_unit_consumption' => $value->unit_consumption,
                                                'bk_price' => $value->booking_unit_price,
                                                'bk_qty' => $value->booking_qty,
                                                'total_bk_price' => $value->total_booking_price,
                                                'bk_value' => $value->booking_value,
                                                'teeth_color' => $value->teeth_color,
                                                'teeth_color_reference' => $value->teeth_color_reference,
                                                'puller_color' => $value->puller_color,
                                                'puller_color_reference' => $value->puller_color_reference,
                                                'pi_unit_consumption' => $value->pi_unit_consumption,
                                                'pi_qty' => $value->pi_qty,
                                                'pi_price' => $value->pi_price,
                                                'total_pi_price' => $value->total_pi_price,
                                                'pi_value' => $value->pi_value,
                                                'price_variation' => $value->pi_price_variation,
                                                'po_details' => json_encode($value->po_details ?? []),
                                            ]);


                                    }
                                }
                            }


                        }


                    }
                }
            }
            
            DB::commit();
            $data['type'] = 'success';
            $data['message'][] = 'Successfully Created';
            return response($data);
        } catch (\Exception $e) {
            DB::rollback();
            $data['message'][] = $e->getMessage();
            return response($data);
        }
    }

    public function piUpdateProcess($request)
    {
        $data['type'] = 'error';
        DB::beginTransaction();
        try {

            $input = json_decode($request->inputs);
            $library_type = $input->library_type;
            $scCheck = $input->contract_id??'';
            // dd($input->contract_id);
            if($scCheck == ''){
                $result['message'] = "This Sales Contract is required!";
                return response()->json($result);
            }
            $scAmendId = $this->bookingPiRepository->scIdByLockAmendId($scCheck);
            if($scAmendId == null){
                $result['message'] = "This Sales Contract Amend not found!";
                return response()->json($result);
            }
            $item_names = ['Zipper', 'Hidden Zipper', 'Thread', 'D-CORE', 'Drawcord'];
            $itemDetail = $input->piDetails;
            $total_pi_qty = 0;
            $total_pi_value = 0;

            foreach ($itemDetail as $pi_data) {
                if (in_array($pi_data->item_name, $item_names)) {
                    $total_pi_qty += $pi_data->total_pi_qty ?? 0;
                    $total_pi_value += $pi_data->pi_value ?? 0;
                } else {
                    $total_pi_qty += $pi_data->pi_qty ?? 0;
                    $total_pi_value += $pi_data->pi_value ?? 0;
                }

            }

            $total_pi_qty = $input->total_pi_qty ?? $total_pi_qty;
            $total_pi_value = $input->total_pi_value ?? $total_pi_value;
            $pre_stored_block_pi_id = CmPiMaster::findOrFail($input->id)->block_pi_id ?? null;
            $pi_master = CmPiMaster::findOrFail($input->id);
            $old_tt_foc_type = $pi_master->tt_foc_type;
            $pi_master->update(collect($input)->only([
                "pi_no", "ship_mode", "pi_date", "pi_category", "hs_code", "remarks","mr_supplier_sup_id","unit_id","last_shipment_date","tt_foc_type","tt_payment_type"
            ])->merge(["total_pi_qty" => $total_pi_qty,
                "total_pi_value" => $total_pi_value,
                "block_pi_id" => $input->block_pi_id ?? null,
                "contract_id" => $input->contract_id ?? null,
                "sc_amend_id" => $scAmendId,
                'updated_by' => auth()->id()])->all());

            $tt_approval_process = false;
            if($old_tt_foc_type < 1 && $input->tt_foc_type> 0){
                $tt_approval_process = true;
            }
            if($old_tt_foc_type > 0 && $pi_master->tt_approval_status == 2 && $input->tt_foc_type > 0){
                $tt_approval_process = true;
            }
            MrCommonApproval::where('subject_id', $input->id)->where('approval_name', 'pi_tt_payment')->delete();
            if($tt_approval_process)
            {
                $this->ttApprovalProcess($input->id, $input);
            }
            // process pi master
            $pi_master_id = $input->id;
            // file upload
            if ($request->hasFile("files")) {
                $filePath = $this->fileProcess($request->file('files'));
                DB::table('mr_file')->where(['subject_id' => $pi_master_id, 'subject_type' => 'PI'])->delete();
                $this->bookingPiRepository->piFileSore($pi_master_id, $filePath, 'PI');
            }

            foreach ($itemDetail as $pi_data) {
                if (in_array($pi_data->item_name, ['Thread', 'D-CORE'])) {
                    $pi_unit_price = number_format($pi_data->pi_value / $pi_data->pi_qty, 4, '.', '');
                } else {
                    $pi_unit_price = $pi_data->pi_unit_price;
                }

                $uom = $pi_data->uom;
                if (in_array($pi_data->item_name, ['Zipper', 'Hidden Zipper', 'Drawcord'])) {
                    $uom = 7;
                } else if (in_array($pi_data->item_name, ['Thread', 'D-CORE'])) {
                    $uom = 8;
                }

                $pi_details = DB::table('cm_pi_details')->where('id', $pi_data->id)->update([
                    'hs_code' => $input->hs_code ?? '',
                    'garments_qty' => $pi_data->garments_qty ?? '',
                    'consumption' => in_array($pi_data->item_name, ['Thread', 'D-CORE']) ? $pi_data->consumption : $pi_data->pi_consumption,
                    'uom' => $uom,
                    'pi_qty' => in_array($pi_data->item_name, ['Thread', 'D-CORE']) ? $pi_data->pi_qty : $pi_data->total_pi_qty,
                    'pi_unit_price' => $pi_unit_price,
                    'pi_value' => $pi_data->pi_value
                ]);

                if (in_array($pi_data->item_name, ['Thread', 'D-CORE'])) {

                    foreach ($pi_data->po_size_details as $po) {
                        if ($po->checked) {
                            if($library_type == 1)
                            {
                                foreach ($po->shades as $shade) {
                                    foreach ($shade->texes as $value) {

                                        if (!empty($value->pi_unit_consumption) && !empty($value->pi_price) && !empty($value->pi_qty)) {
                                            DB::table('cm_pi_size_details')->where('id', $value->details_id)
                                                ->update([
                                                    'pi_unit_consumption' => $value->pi_unit_consumption,
                                                    'pi_price' => $value->pi_price,
                                                    'pi_qty' => $value->pi_qty,
                                                    'pi_value' => $value->pi_value,
                                                    'updated_at' => date('Y-m-d H:i:s'),
                                                ]);
                                        }

                                    }

                                }
                            }else{
                                foreach ($po->texes as $key => $value) {
                                    if (!empty($value->pi_unit_consumption) && !empty($value->pi_price) && !empty($value->pi_qty)) {

                                        DB::table('cm_pi_size_details')
                                        ->where('id', $value->id)
                                            ->update([
                                                'garment_qty' => $value->garment_qty,
                                                'po_id' => $value->po_id,
                                                'clr_id' => $value->clr_id,
                                                'shade_id' => $value->shade_id,
                                                'brand' => $value->brand,
                                                'tex_id' => $value->tex_id,
                                                'bk_unit_consumption' => $value->bk_unit_consumption,
                                                'pi_unit_consumption' => $value->pi_unit_consumption,
                                                'bk_unit_price' => $value->bk_unit_price,
                                                'pi_price' => $value->pi_price,
                                                'bk_qty' => $value->bk_qty,
                                                'pi_qty' => $value->pi_qty,
                                                'bk_value' => $value->bk_value,
                                                'pi_value' => $value->pi_value,
                                                'remarks' => $value->remarks,
                                                'updated_at' => date('Y-m-d H:i:s'),
                                            ]);
                                    }

                                }
                            }
                        }
                    }


                } else if ($pi_data->depends_on == '3') {
                    $updated_details_id = [];
                    // dd($pi_data->orderPo);
                    foreach ($pi_data->po_size_details as $po) {
                        if (in_array($pi_data->item_name, ['Zipper', 'Hidden Zipper', 'Drawcord'])) {
                            foreach ($po->tape as $tape) {
                                foreach ($tape->sizes as $value) {

                                    if (!empty($value->pi_unit_consumption) && !empty($value->pi_price) && !empty($value->pi_qty)) {
                                        DB::table('cm_pi_zipper_details')->where('id', $value->id)
                                            ->update([
                                                'pi_unit_consumption' => $value->pi_unit_consumption,
                                                'pi_qty' => $value->pi_qty,
                                                'pi_price' => $value->pi_price,
                                                'total_pi_price' => $value->total_pi_price,
                                                'pi_value' => $value->pi_value,
                                                'price_variation' => $value->pi_price_variation,
                                                'updated_at' => date('Y-m-d H:i:s'),
                                            ]);


                                    }
                                }
                            }
                        }


                    }


                }

            }
            if(isset($input->block_pi_id)){
                $block_use_value = DB::table('cm_pi_master')->where('block_pi_id', $input->block_pi_id)->sum('total_pi_value') ?? 0;
                $total_block_value = DB::table('cm_pi_master')->where('id', $input->block_pi_id)->pluck('total_pi_value')->first() ?? 0;

                // dd($total_block_value - $block_use_value, $input['block_remaining_value']);
                DB::table('cm_pi_master')->where('id', $input->block_pi_id)->update([
                    'block_remaining_value' => $total_block_value - $block_use_value
                ]);
            }
            if(isset($pre_stored_block_pi_id)){
                $pre_block_use_value = DB::table('cm_pi_master')->where('block_pi_id', $pre_stored_block_pi_id)->sum('total_pi_value') ?? 0;
                $pre_total_block_value = DB::table('cm_pi_master')->where('id', $pre_stored_block_pi_id)->pluck('total_pi_value')->first() ?? 0;

                // dd($total_block_value - $block_use_value, $input['block_remaining_value']);
                DB::table('cm_pi_master')->where('id', $pre_stored_block_pi_id)->update([
                    'block_remaining_value' => $pre_total_block_value - $pre_block_use_value
                ]);
            }

            DB::commit();
            $data['type'] = 'success';
            $data['message'][] = 'Successfully Created';
            return response($data);
        } catch (\Exception $e) {
            DB::rollback();
            $data['message'][] = $e->getMessage();
            return response($data);
        }
    }

    public function piCommonStoreProcess($request)
    {
        $data['type'] = 'error';
        DB::beginTransaction();
        try {
            $input = json_decode($request->inputs);

            $scCheck = $input->contract_id??'';
            if($scCheck == ''){
                $result['message'] = "This Sales Contract is required!";
                return response()->json($result);
            }
            $scAmendId = $this->bookingPiRepository->scIdByLockAmendId($scCheck);
            if($scAmendId == null){
                $result['message'] = "This Sales Contract Amend not found!";
                return response()->json($result);
            }
            // dd($input);
            $total_pi_qty = 0.00;
            $total_pi_value = 0.00;
            $total_bk_qty = 0.00;
            // foreach ($input->data as $bookData) {
            //     foreach ($bookData->orderDetails as $details) {
            //         $total_bk_qty += $details->total_booking_require_qty??0;
            //     }
            // }
            // dd($input->data);
            if(isset($input->pi_no)){
                $input->pi_no = trim($input->pi_no);
            }

            if(!isset($input->tt_foc_type) || $input->tt_foc_type == null){
                $input->tt_foc_type = 0;
                $input->tt_payment_type = 0;
            }elseif($input->tt_foc_type != null){
                if($input->tt_payment_type == null){
                    $input->tt_payment_type = 0;
                }
            }
            $pi_master = collect($input)->only([
                "pi_no","ship_mode","pi_date","pi_category","remarks","last_shipment_date", "tt_foc_type", "tt_payment_type"
            ])->merge(["total_pi_qty" => $total_pi_qty,
                "total_pi_value" => $total_pi_value,
                "unit_id" => $input->booking_master->unit_id,
                "booking_master_id" => $input->booking_master->id,
                "mr_buyer_b_id" => $input->booking_master->mr_buyer_b_id,
                "booking_sup_id" => $input->booking_master->booking_supplier_id,
                "mr_supplier_sup_id" => $input->booking_master->booking_supplier_id,
                "block_pi_id" => $input->block_pi_id ?? null,
                "contract_id" => $input->contract_id ?? null,
                "sc_amend_id" => $scAmendId,
                "pi_status" => "Active",
                'created_by'=>auth()->user()->id])->all();
            // dd($pi_master);
            $getUom = uom_by_id();

            // process pi master
            $pi_master_id = $this->bookingPiRepository->storePiMaster($pi_master);
            if($input->tt_foc_type > 0){
                $this->ttApprovalProcess($pi_master_id, $input);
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
            // dd($input->data);

            if($pi_master_id)
            {
                DB::table('mr_booking_masters as bm')->where('id',$input->booking_master->id)->update(['status'=>1]);
            }
            $flag = 0;
            $hsCode = '';

            foreach ($input->data as $bookingdetails) {
                if($flag == 0 && isset($bookingdetails->hs_code)){
                    $flag = 1;
                    $hsCode = $bookingdetails->hs_code;
                }else if(isset($bookingdetails->hs_code) && $bookingdetails->hs_code != ''){
                    $hsCode = $bookingdetails->hs_code;
                }

                foreach($bookingdetails->orderDetails as $bookItemdetails){
                    $bookingdetail = $bookItemdetails->orderBom;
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
                    // dd($bookingdetail);
                    $total_pi_qty += $bookingdetail->booking_qty;
                    $total_bk_qty += $bookingdetail->total_booking_require_qty;
                    $total_pi_value += $bookingdetail->booking_value;
                    $pi_details_id = DB::table('cm_pi_details')->insertGetId([
                        'pi_id'=>$pi_master_id,
                        'booking_id'=>$bookingdetail->booking_id,
                        'hs_code'=>$hsCode,
                        'order_id'=>$bookingdetail->order_id,
                        'mr_supplier_sup_id'=>$bookingdetail->mr_supplier_sup_id,
                        'mr_order_bom_costing_booking_id'=>$bookingdetail->mr_order_bom_costing_booking_id,
                        'mr_cat_item_mcat_id'=>$bookingdetail->mr_cat_item_mcat_id,
                        'mr_cat_item_id'=>$bookingdetail->mr_cat_item_id,
                        'depends_on'=>$bookingdetail->depends_on,
                        'clr_id'=>$bookingdetail->mr_material_color_id,
                        'art_id'=>$bookingdetail->art_id,
                        'size'=>$bookingdetail->size,
                        'consumption'=>$bookingdetail->total_pi_consumption,
                        'bk_consumption'=>$bookingdetail->total_booking_consumption,
                        'uom'=>collect($getUom)->where('measurement_name', $bookingdetail->uom)->pluck('id')->first()??'',
                        'req_qty'=>$bookingdetail->precost_req_qty,
                        'booking_qty'=>$bookingdetail->total_booking_require_qty,
                        'currency'=>$bookingdetail->currency,
                        'delivery_date'=>$bookingdetail->delivery_date,
                        'pi_qty'=> $bookingdetail->booking_qty,
                        'pi_unit_price'=> $bookingdetail->pi_unit_price,
                        'bk_unit_price'=> $bookingdetail->booking_unit_price,
                        'bk_value'=> $bookingdetail->total_booking_value,
                        'pi_value'=> $bookingdetail->booking_value,
                        'garments_qty' => $bookingdetail->booking_gatments_qty,
                        'contract_id' => $bookingdetail->sales_contract_id??null,
                        'sc_amend_id' => $bookingdetail->sc_amend_id??null
                    ]);
                    if($bookingdetail->depends_on == '1'){
                        foreach ($bookItemdetails->orderPo as $key => $po) {
                            if($po->booking_qty > 0){
                                DB::table('cm_pi_size_details')
                                ->insert([
                                    'cm_pi_master_id' => $pi_master_id,
                                    'cm_pi_details_id'=>$pi_details_id,
                                    'po_id' => $po->po_id,
                                    'clr_id' => $po->clr_id,
                                    'gmt_clr_id' => $po->gmt_clr_id??null,
                                    'remarks' => $po->remarks??null,
                                    'art_id' => isset($po->art_id) ? $po->art_id : null,
                                    'bk_unit_consumption' => $po->bk_unit_consumption,
                                    'pi_unit_consumption' => $po->booking_consumption,
                                    'garment_qty' => $po->qty,
                                    'bk_unit_price' => $po->bk_unit_price,
                                    'pi_price' => $po->booking_unit_price,
                                    'bk_qty' => $po->bk_qty,
                                    'pi_qty' => $po->booking_qty,
                                    'bk_value' => $po->bk_value,
                                    'pi_value' => $po->booking_value,
                                    'created_at' => date('Y-m-d H:i:s')
                                ]);
                            }
                        }
                    }else if($bookingdetail->depends_on == '2' || $bookingdetail->depends_on == '6'){
                        foreach ($bookItemdetails->poSize as $key => $po) {
                            DB::table('cm_pi_size_details')
                                ->insert([
                                    'cm_pi_master_id' => $pi_master_id,
                                    'cm_pi_details_id'=>$pi_details_id,
                                    'po_id' => $po->po_id,
                                    'size_id' => $po->mr_product_size_id,
                                    'bk_unit_consumption' => $po->bk_unit_consumption,
                                    'pi_unit_consumption' => $po->booking_consumption,
                                    'bk_unit_price' => $po->bk_unit_price,
                                    'pi_price' => $po->booking_unit_price,
                                    'bk_qty' => $po->bk_qty,
                                    'garment_qty' => $po->qty,
                                    'pi_qty' => $po->booking_qty,
                                    'bk_value' => $po->bk_value,
                                    'pi_value' => $po->booking_value,
                                    'created_at' => date('Y-m-d H:i:s')
                                ]);
                        }
                    }else if($bookingdetail->depends_on == '3' || $bookingdetail->depends_on == '5'){
                        foreach ($bookItemdetails->orderPo as $key => $po) {
                            foreach ($po->poSize as $key => $value) {
                                if(!empty($value->booking_consumption) && !empty($value->booking_unit_price) && !empty($value->booking_qty))
                                {
                                    DB::table('cm_pi_size_details')
                                    ->insert([
                                        'cm_pi_master_id' => $pi_master_id,
                                        'cm_pi_details_id'=>$pi_details_id,
                                        'po_id' => $value->po_id,
                                        'clr_id' => $po->clr_id,
                                        'size_id' => $value->mr_product_size_id,
                                        'garment_qty' => $value->qty,
                                        'bk_unit_consumption' => $value->bk_unit_consumption,
                                        'pi_unit_consumption' => $value->booking_consumption,
                                        'bk_unit_price' => $value->bk_unit_price,
                                        'pi_price' => $value->booking_unit_price,
                                        'bk_qty' => $value->bk_qty,
                                        'pi_qty' => $value->booking_qty,
                                        'bk_value' => $value->bk_value,
                                        'pi_value' => number_format($value->booking_value, 2, '.', ''),
                                        'created_at' => date('Y-m-d H:i:s')
                                    ]);
                                }
                            }

                        }
                    }else if($bookingdetail->depends_on == '4'){
                        foreach ($bookItemdetails->orderPo as $key => $po) {
                            if($po->booking_qty > 0){
                                DB::table('cm_pi_size_details')
                                ->insert([
                                    'cm_pi_master_id' => $pi_master_id,
                                    'cm_pi_details_id'=>$pi_details_id,
                                    'po_id' => $po->po_id,
                                    'clr_id' => $po->clr_id,
                                    'country_id' => $po->po_delivery_country_id,
                                    'bk_unit_consumption' => $po->bk_unit_consumption,
                                    'pi_unit_consumption' => $po->booking_consumption,
                                    'garment_qty' => $po->qty,
                                    'bk_unit_price' => $po->bk_unit_price,
                                    'pi_price' => $po->booking_unit_price,
                                    'bk_qty' => $po->bk_qty,
                                    'pi_qty' => $po->booking_qty,
                                    'bk_value' => $po->bk_value,
                                    'pi_value' => $po->booking_value,
                                    'carton_type_id' => $po->carton_type_id??'',
                                    'created_at' => date('Y-m-d H:i:s')
                                ]);
                            }

                        }
                    }
                }
            }
            if(isset($input->cal_summary->value)){
                $total_pi_qty = $input->cal_summary->qty;
                $total_pi_value = $input->cal_summary->value;
            }
            DB::table('cm_pi_master')->where('id', $pi_master_id)->update(["total_pi_qty" => $total_pi_qty, "total_pi_value" => $total_pi_value]);
            $pi_status = $total_bk_qty <= $total_pi_qty ? 1 : 2;

            $master = DB::table('mr_booking_masters')->where('mr_booking_id',$input->booking_master->mr_booking_id)->update(['status'=>1,'pi_status'=>$pi_status]);

            DB::commit();
            $data['type'] = 'success';
            $data['message'][] = 'Successfully Created';
            $data['url'] = url("merch/proforma_invoice");
            return response($data);
        } catch (\Exception $e) {
            DB::rollback();
            $data['message'][] = $e->getMessage();
            return response($data);
        }
    }

    public function piCommonUpdateProcess($request)
    {
        $data['type'] = 'error';
        DB::beginTransaction();
        try {
            $input = $request->all();

            $scCheck = $input['contract_id']??'';
            if($scCheck == ''){
                $result['message'] = "This Sales Contract is required!";
                return response()->json($result);
            }
            $scAmendId = $this->bookingPiRepository->scIdByLockAmendId($scCheck);
            if($scAmendId == null){
                $result['message'] = "This Sales Contract Amend not found!";
                return response()->json($result);
            }

            $total_pi_qty = 0.00;
            $total_pi_value = 0.00;

            // process pi master
            $pi = CmPiMaster::findOrFail($input['id']);
            $pre_stored_block_pi_id = $pi->block_pi_id;
            $pi_master_id = $pi->id;
            // pi history
            $getDetails = DB::table('cm_pi_details')
                ->where('pi_id', $pi_master_id)
                ->get();
            $getSize = DB::table('cm_pi_size_details')
                ->where('cm_pi_master_id', $pi_master_id)
                ->get();
            $piHistory['master'] = json_encode($pi);
            $piHistory['details'] = json_encode($getDetails);
            $piHistory['color_size_details'] = json_encode($getSize);
            $piHistory['pi_id'] = $pi_master_id;
            $piHistory['created_at'] = date('Y-m-d H:i:s');
            $piHistory['created_by'] = auth()->user()->id;

            $flag = 0;
            foreach ($input['piDetails'] as $bookingdetail) {
                $total_pi_qty += $bookingdetail['pi_qty'];
                $total_pi_value += $bookingdetail['pi_value'];
                DB::table('cm_pi_details')
                ->where('id', $bookingdetail['id'])
                ->update([
                    'hs_code'=>$bookingdetail['hs_code'],
                    'consumption'=>$bookingdetail['consumption'],
                    'pi_qty'=> $bookingdetail['pi_qty'],
                    'pi_unit_price'=> $bookingdetail['pi_unit_price'],
                    'pi_value'=> $bookingdetail['pi_value'],
                    'art_id'=> $bookingdetail['art_id'],
                ]);

                if($bookingdetail['depends_on'] == '1'){
                    foreach ($bookingdetail['po_size_details'] as $key => $po) {
                        if($po['pi_qty'] > 0){
                            DB::table('cm_pi_size_details')
                            ->where('id', $po['id'])
                            ->update([
                                'pi_unit_consumption' => $po['pi_unit_consumption'],
                                'pi_price' => $po['pi_price'],
                                'pi_qty' => $po['pi_qty'],
                                'pi_value' => $po['pi_value'],
                                'art_id' => isset($po['art_id']) ? $po['art_id'] : null,
                                'updated_at' => date('Y-m-d H:i:s')
                            ]);
                        }

                    }
                }
                else if($bookingdetail['depends_on'] == '2' || $bookingdetail['depends_on'] == '6'){
                    foreach ($bookingdetail['po_size_details'] as $key => $po) {
                        DB::table('cm_pi_size_details')
                            ->where('id', $po['id'])
                            ->update([
                                'pi_unit_consumption' => $po['pi_unit_consumption'],
                                'pi_price' => $po['pi_price'],
                                'pi_qty' => $po['pi_qty'],
                                'pi_value' => $po['pi_value'],
                                'updated_at' => date('Y-m-d H:i:s')
                            ]);
                    }
                }
                else if($bookingdetail['depends_on'] == '3' || $bookingdetail['depends_on'] == '5'){
                    foreach ($bookingdetail['po_size_details'] as $key => $po) {
                        foreach ($po as $key => $value) {
                            DB::table('cm_pi_size_details')
                            ->where('id', $value['id'])
                            ->update([
                                'pi_unit_consumption' => $value['pi_unit_consumption'],
                                'pi_price' => $value['pi_price'],
                                'pi_qty' => $value['pi_qty'],
                                'pi_value' => $value['pi_value'],
                                'updated_at' => date('Y-m-d H:i:s')
                            ]);

                        }

                    }
                }else if($bookingdetail['depends_on'] == '4'){
                    foreach ($bookingdetail['po_size_details'] as $key => $po) {
                        if($po['pi_qty'] > 0){
                            DB::table('cm_pi_size_details')
                            ->where('id', $po['id'])
                            ->update([
                                'pi_unit_consumption' => $po['pi_unit_consumption'],
                                'pi_price' => $po['pi_price'],
                                'pi_qty' => $po['pi_qty'],
                                'pi_value' => $po['pi_value'],
                                'carton_type_id' => $po['carton_type_id']??'',
                                'updated_at' => date('Y-m-d H:i:s')
                            ]);
                        }

                    }
                }
            }

            if(isset($input['cal_summary']['value'])){
                $total_pi_qty = $input['cal_summary']['qty'];
                $total_pi_value = $input['cal_summary']['value'];
            }
            if(!isset($input['tt_foc_type']) || $input['tt_foc_type'] == null){
                $input['tt_foc_type'] = 0;
                $input['tt_payment_type'] = 0;
            }elseif($input['tt_foc_type'] != null){
                if($input['tt_payment_type'] == null){
                    $input['tt_payment_type'] = 0;
                }
            }
            $pi->update([
                "total_pi_qty" => $total_pi_qty,
                "total_pi_value" => $total_pi_value,
                "pi_no" => $input['pi_no'],
                "unit_id" => $input['unit_id'],
                "last_shipment_date" => $input['last_shipment_date'],
                "pi_date" => $input['pi_date'],
                "pi_category" => $input['pi_category'],
                "ship_mode" => $input['ship_mode'],
                "mr_supplier_sup_id" => $input['mr_supplier_sup_id'],
                "booking_sup_id" => $input['mr_supplier_sup_id'],
                "block_pi_id" => $input['block_pi_id'] ?? null,
                "contract_id" => $input['contract_id'] ?? null,
                "tt_foc_type" => $input['tt_foc_type'],
                "tt_payment_type" => $input['tt_payment_type'],
                'remarks' => $input['remarks'],
                "sc_amend_id" => $scAmendId,
                'updated_by' => auth()->user()->id
            ]);
            MrCommonApproval::where('subject_id', $pi_master_id)->where('approval_name', 'pi_tt_payment')->delete();
            if($input['tt_foc_type'] > 0){
                $this->ttApprovalProcess($pi_master_id, $pi);
            }
            if(isset($input['block_pi_id'])){
                $block_use_value = DB::table('cm_pi_master')->where('block_pi_id', $input['block_pi_id'])->sum('total_pi_value') ?? 0;
                $total_block_value = DB::table('cm_pi_master')->where('id', $input['block_pi_id'])->pluck('total_pi_value')->first() ?? 0;

                // dd($total_block_value - $block_use_value, $input['block_remaining_value']);
                DB::table('cm_pi_master')->where('id', $input['block_pi_id'])->update([
                    'block_remaining_value' => $total_block_value - $block_use_value
                ]);
            }

            if(isset($pre_stored_block_pi_id)){
                $pre_block_use_value = DB::table('cm_pi_master')->where('block_pi_id', $pre_stored_block_pi_id)->sum('total_pi_value') ?? 0;
                $pre_total_block_value = DB::table('cm_pi_master')->where('id', $pre_stored_block_pi_id)->pluck('total_pi_value')->first() ?? 0;

                // dd($total_block_value - $block_use_value, $input['block_remaining_value']);
                DB::table('cm_pi_master')->where('id', $pre_stored_block_pi_id)->update([
                    'block_remaining_value' => $pre_total_block_value - $pre_block_use_value
                ]);
            }
            // pi history
            DB::table('cm_pi_history')->insertOrIgnore($piHistory);

            DB::commit();
            $data['type'] = 'success';
            $data['message'][] = 'Successfully Update';
            $data['url'] = url("merch/proforma_invoice");
            return response($data);
        } catch (\Exception $e) {
            DB::rollback();
            $data['message'][] = $e->getMessage();
            return response($data);
        }
    }

    public function ttApprovalProcess($pi_master_id, $input)
    {
        $getProcess = CmPiMaster::getTTProcess();
        $flag = 1;
        if($getProcess != null && count($getProcess->active_process) > 0){
            $firstStage = $getProcess->active_process[0];
            $users = User::permission($firstStage->permission)->get();
            $userIds = array_column($users->toArray(), 'id');
            // dd($userIds);
            if(count($users) == 0 || in_array(auth()->user()->id, $userIds)){
                if(isset($getProcess->active_process[1])){
                    $firstStage = $getProcess->active_process[1];
                }else{
                    $flag = 0;
                }
            }
            // dd($firstStage);
            if($flag == 0){
                return 'no data found!';
            }
            $approval = [
                'process_id' => $firstStage->id,
                'approval_name' => 'pi_tt_payment',
                'description' => 'PI TT Payment Approval',
                'subject_type' => 'App\Models\Commercial\CmPiMaster',
                'subject_id' => $pi_master_id,
                'causer_type' => 'App\User',
                'position' => 1,
                'stage_status' => $firstStage->serial,
                'permission' => $firstStage->permission,
                'created_by' => auth()->user()->id,
                'created_at' => date('Y-m-d H:i:s')
            ];

            $mail_notification_data = $approval;
            $mail_notification_data['notifiable_type'] = 'pi_tt_payment';
            $mail_notification_data['mail_subject'] = $input->pi_no.' TT Payment Approval Notification';
            $mail_notification_data['mail_body'] = 'This is to inform you that PI No.: <b>"'.$input->pi_no.'"</b> is
            pending for TT payment approval process. Please kindly click the below button to complete the approval process.';

            $notified_users = [];

            $users = User::permission($firstStage->permission)->get();
            if(!$users->isEmpty())
            {
                foreach ($users as $user) {
                    array_push($notified_users,$user->id);
                    $mail_notification_data['btn_link'] = url('verify-pi-tt-payment-approval-url?email='.$user->email.'&&_token='.base64_encode('pi_tt_payment'));
                    $user->notify((new PITTPaymentApprovalNotification($mail_notification_data))->delay(now()->addSeconds(2)));
                }
            }
            $approval['notified_id'] = implode(",",$notified_users);
            MrCommonApproval::insertOrIgnore($approval);
            Cache::forget('typewise_approval_count');
        }
    }

    public function fileProcess($file)
    {
        $extension = $file->getClientOriginalExtension();
        $filename = uniqid() .'-'. date('ymdHis').'.'.$extension;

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

    public function filteredOrderList($request)
    {
        $input = $request->all();
        $supplier = supplier_by_id();
        $item = item_by_id();
        $color = material_color_by_id();
        $article = article_by_id();
        $season = season_by_id();
        if($input['booking_category'] == 'Greige' || $input['po_status'] == 'no'){
            $items = $this->bookingPiRepository->getOrderCostingList($input);
        }else{
            $items = $this->bookingPiRepository->getPoWiseOrderList($input);
        }
        $getItems = collect($items)->map(function($q)use($supplier, $item, $color, $article, $season){
            $q->item_name = isset($item[$q->mr_cat_item_id]) ? $item[$q->mr_cat_item_id]->item_name : '';
            $q->article_name = isset($article[$q->mr_article_id]) ? $article[$q->mr_article_id]->art_name : '';
            $q->composition = isset($article[$q->mr_article_id]) ? $article[$q->mr_article_id]->composition : '';
            $q->construction = isset($article[$q->mr_article_id]) ? $article[$q->mr_article_id]->construction : '';
            $q->color_name = isset( $color[$q->clr_id]) ? $color[$q->clr_id]->clr_name : '';
            $q->supplier_name = isset($supplier[$q->mr_supplier_sup_id]) ? $supplier[$q->mr_supplier_sup_id]->sup_name : '';
            $q->category_name = $q->mr_material_category_mcat_id == 1?'fabric':'trims';
            $article_id = $q->mr_article_id == null?'N/A':$q->mr_article_id;
            $color_id = $q->clr_id == null?'N/A':$q->clr_id;
            $size = $q->size == null?'N/A':$q->size;
            $tex_count = $q->tex_count == null?'N/A':$q->tex_count;
            $q->item_group = $q->order_id.'-'.$q->mr_cat_item_id.'-'.$article_id.'-'.$color_id.'-'.$size.'-'.$tex_count;
            $extraQty = ($q->consumption * $q->extra_percent)/100;
            $q->extra_qty = number_format((float)$extraQty, 4, '.', '');
            $q->unit_consumption = number_format((float)$q->extra_qty + $q->consumption, 4, '.', '');
            $q->season_name = isset($season[$q->mr_season_se_id]) ? $season[$q->mr_season_se_id]->se_name : '';
            $q->currency = "USD";
            $q->pi_qty = $q->precost_req_qty;
            $q->total_price = number_format((float)$q->precost_unit_price * $q->unit_consumption, 4, '.', '');;
            unset($q->created_at, $q->updated_at, $q->created_by, $q->updated_by);
            return $q;
        })->filter();
        return $getItems;
    }

    public function filteredOrderItemsList($request)
    {
        $input = $request->all();
        if($input['booking_category'] == 'Greige'){
            $items = $this->bookingPiRepository->getOrderCostingList($input);
        }else{
            $items = $this->bookingPiRepository->getOrderPoCostingList($input);
        }

        $getItems = $this->bomItemData($items);
        return $getItems;
    }

    public function bomItemData($items)
    {
        $supplier = supplier_by_id();
        $item = item_by_id();
        $color = material_color_by_id();
        $article = article_by_id();
        $season = season_by_id();
        $subCategory = item_subcategory_by_id();
        return collect($items)->map(function($q)use($supplier, $item, $color, $article, $season, $subCategory){
            $q->item_name = isset($item[$q->mr_cat_item_id]) ? $item[$q->mr_cat_item_id]->item_name : '';
            $q->subcate_id = isset($item[$q->mr_cat_item_id]) ? $item[$q->mr_cat_item_id]->mr_material_sub_cat_id : '';
            $q->item_sub_category_name = $q->subcate_id != '' ? ($subCategory[$q->subcate_id]->msubcat_name??'') : '';
            $q->article_name = isset($article[$q->mr_article_id]) ? $article[$q->mr_article_id]->art_name : '';
            $q->composition = isset($article[$q->mr_article_id]) ? $article[$q->mr_article_id]->composition : '';
            $q->construction = isset($article[$q->mr_article_id]) ? $article[$q->mr_article_id]->construction : '';
            $q->color_name = isset( $color[$q->clr_id]) ? $color[$q->clr_id]->clr_name : '';
            $q->supplier_name = isset($supplier[$q->mr_supplier_sup_id]) ? $supplier[$q->mr_supplier_sup_id]->sup_name : '';
            $q->supplier_type = isset($supplier[$q->mr_supplier_sup_id]) ? $supplier[$q->mr_supplier_sup_id]->sup_type : '';
            $q->category_name = $q->mr_material_category_mcat_id == 1?'fabric':'trims';
            $article_id = $q->mr_article_id == null?'N/A':$q->mr_article_id;
            $color_id = $q->clr_id == null?'N/A':$q->clr_id;
            $size = $q->size == null?'N/A':$q->size;
            $tex_count = $q->tex_count == null?'N/A':$q->tex_count;
            $q->item_group = $q->order_id.'-'.$q->mr_cat_item_id.'-'.$article_id.'-'.$color_id.'-'.$size.'-'.$tex_count;
            $extraQty = ($q->consumption * $q->extra_percent)/100;
            $q->extra_qty = number_format((float)$extraQty, 4, '.', '');
            $q->unit_consumption = number_format((float)$q->extra_qty + $q->consumption, 4, '.', '');
            $q->season_name = isset($season[$q->mr_season_se_id]) ? $season[$q->mr_season_se_id]->se_name : '';
            $q->currency = "USD";
            $q->pi_qty = $q->precost_req_qty;
            $q->total_price = number_format((float)$q->precost_unit_price * $q->unit_consumption, 4, '.', '');;
            unset($q->created_at, $q->updated_at, $q->created_by, $q->updated_by, $q->mr_composition_id, $q->mr_construction_id, $q->bom_term, $q->tex_count);
            return $q;
        })->filter();
    }

    public function booking_pi_info($booking_id)
    {
        $booking_master = DB::table('mr_booking_masters as bm')
        ->select('bm.*','s.sup_name as supplier','b.b_shortname as buyer','u.hr_unit_short_name as unit_name')
        ->leftJoin('mr_supplier as s','bm.booking_supplier_id','=','s.sup_id')
        ->leftJoin('mr_buyer as b','bm.mr_buyer_b_id','=','b.b_id')
        ->leftJoin('hr_unit as u','bm.unit_id','=','u.hr_unit_id')
        ->where([['bm.mr_booking_id',$booking_id],['bm.category','<>','Greige'],['bm.status','<>',1]])
        ->first();

        if(!$booking_master)
        {
            $data['type'] = 'error';
            $data['booking_master'] = "";
        }else{
            $buyer = buyer_by_id();
            $supplier = supplier_by_id();
            $item = item_by_id();
            $color = material_color_by_id();
            $article = article_by_id();
            $season = season_by_id();
            $getSize = size_by_id();
            $countries = country_by_id();
            $booking_master->sup_type = $supplier[$booking_master->booking_supplier_id]->sup_type??'Foreign';

            $orders = DB::table('mr_booking as b')
            ->select('b.id as booking_id', 'b.mr_cat_item_mcat_id', 'b.mr_material_color_id', 'b.size',
            'b.qty as booking_gatments_qty', 'b.req_qty', 'b.booking_qty as booking_quantity','b.booking_value',
            'b.mr_supplier_sup_id', 'b.currency', 'b.booking_unit_price','b.order_id',
            'b.art_id', 'b.tex_count', 'b.booking_type', 'b.description', 'b.booking_consumption','c.*',
            'o.order_code', 'o.mr_season_se_id', 'o.sales_contract_id', 'o.costing_status', 'o.order_type','s.stl_no','b.mr_order_bom_costing_booking_id','po_details')
            ->leftJoin('mr_order_bom_costing_booking AS c','b.mr_order_bom_costing_booking_id','=','c.id')
            ->leftJoin('mr_order_entry as o', 'c.order_id', 'o.order_id')
            ->leftJoin('mr_style as s', 'o.mr_style_stl_id', 's.stl_id')
            ->where([['b.mr_booking_id',$booking_id],['b.booking_type','order_costing']])
            ->orderBy('b.mr_cat_item_mcat_id', 'asc')
            ->get();

            $bookingPoIds = collect($orders)
            ->pluck('po_details')
            ->map(function ($item) {
                if (empty($item)) {
                    return collect(); // skip blanks
                }

                $decoded = json_decode($item, true);

                if (json_last_error() !== JSON_ERROR_NONE || !is_array($decoded)) {
                    return collect(); // skip invalid JSON
                }

                // Flatten because top level is keyed by clr_id (like "7496")
                return collect($decoded)
                    ->flatMap(fn($poList) => $poList) // merge all inner arrays
                    ->pluck('po_id');
            })
            ->flatten()
            ->filter() // remove null/empty
            ->unique()
            ->values()
            ->toArray();

            $po_wise_orders = DB::table('mr_booking as b')
            ->select('b.id as booking_id', 'b.mr_cat_item_mcat_id', 'b.mr_material_color_id', 'b.size',
            'b.qty as booking_gatments_qty', 'b.req_qty', 'b.booking_qty as booking_quantity', 'b.booking_value',
            'b.mr_supplier_sup_id', 'b.currency', 'b.booking_unit_price','b.order_id',
            'b.art_id', 'b.tex_count', 'b.booking_type', 'b.description', 'b.booking_consumption','c.*',
            'o.order_code', 'o.costing_status', 'o.mr_season_se_id', 'o.sales_contract_id', 'o.order_type','s.stl_no','b.mr_order_bom_costing_booking_id')
            ->leftJoin('mr_po_bom_costing_booking AS c','b.mr_order_bom_costing_booking_id','=','c.id')
            ->leftJoin('mr_order_entry as o', 'c.order_id', 'o.order_id')
            ->leftJoin('mr_style as s', 'o.mr_style_stl_id', 's.stl_id')
            ->where([['b.mr_booking_id',$booking_id],['b.booking_type','po_costing']])
            ->orderBy('b.mr_cat_item_mcat_id', 'asc')
            ->get();

            $items = collect($orders)->merge($po_wise_orders)->sortBy('booking_id');

            $booking_details = count($items) > 0 ?  DB::table('mr_booking_details')->whereIn('booking_id',collect($items)->pluck('booking_id')->all())->get() : [];
            $zipper_details = count($items) > 0 ?  DB::table('mr_booking_size_details')->whereIn('booking_id',collect($items)->pluck('booking_id')->all())->get() : [];

            $scIds = [];
            if(count($items) > 0){
                $scIds = array_unique(array_filter(array_column($items->toArray(), 'sales_contract_id')));
            }
            // dd($scIds);
            $getScAmend = [];
            $scOrdList = [];
            if(count($scIds) > 0){
                $getScAmend = DB::table('cm_sales_contract_amend as a')
                    ->select(DB::raw('max(id) as id'), 'a.cm_sales_contract_id')
                    ->whereIn('a.cm_sales_contract_id', $scIds)
                    ->where('a.lock_status', 1)
                    ->groupBy('cm_sales_contract_id')
                    ->orderBy('a.id', 'desc')
                    ->pluck('id', 'cm_sales_contract_id');
                if(count($getScAmend) > 0){
                    $scOrdList = DB::table('cm_sales_contract_order as a')
                        ->select('a.cm_sales_contract_id', DB::raw("CONCAT_WS('-', mr_order_entry_order_id, cm_sales_contract_amend_id) as ord_contract"))
                        ->whereIn('a.cm_sales_contract_amend_id', $getScAmend)
                        ->pluck('cm_sales_contract_id', 'ord_contract');
                }
            }

            $getItems = collect($items)->map(function($q)use($supplier, $item, $color, $article, $season,$booking_master, $getScAmend, $scOrdList){
                $q->item_name = isset($item[$q->mr_cat_item_id]) ? $item[$q->mr_cat_item_id]->item_name : '';
                $q->article_name = isset($article[$q->mr_article_id]) ? $article[$q->mr_article_id]->art_name : '';
                $q->composition = isset($article[$q->mr_article_id]) ? $article[$q->mr_article_id]->composition : '';
                $q->construction = isset($article[$q->mr_article_id]) ? $article[$q->mr_article_id]->construction : '';
                $q->color_name = isset( $color[$q->clr_id]) ? $color[$q->clr_id]->clr_name : '';
                $q->supplier_name = $booking_master->sup_name ?? '';
                $q->category_name = $q->mr_material_category_mcat_id == 1?'fabric':'trims';
                $article_id = $q->mr_article_id == null?'N/A':$q->mr_article_id;
                $color_id = $q->clr_id == null?'N/A':$q->clr_id;
                $size = $q->size == null?'N/A':$q->size;
                $tex_count = $q->tex_count == null?'N/A':$q->tex_count;
                $q->item_group = $q->booking_id.'-'.$q->order_id.'-'.$q->mr_cat_item_id.'-'.$article_id.'-'.$color_id.'-'.$size.'-'.$tex_count;
                $extraQty = ($q->consumption * $q->extra_percent)/100;
                $q->extra_qty = number_format((float)$extraQty, 4, '.', '');
                $q->unit_consumption = number_format((float)$q->extra_qty + $q->consumption, 4, '.', '');
                $q->season_name = isset($season[$q->mr_season_se_id]) ? $season[$q->mr_season_se_id]->se_name : '';
                $q->currency = "USD";
                $q->pi_qty = $q->precost_req_qty;
                $q->total_price = number_format((float)$q->precost_unit_price * $q->unit_consumption, 4, '.', '');
                $q->sc_amend_id = '';
                if($q->sales_contract_id != null && $q->sales_contract_id != ''){
                    $q->sc_amend_id = $getScAmend[$q->sales_contract_id]??'';
                    if($q->sc_amend_id != ''){
                        $q->sales_contract_id = $scOrdList[$q->order_id.'-'.$q->sc_amend_id]??'';
                    }else{
                        if($q->order_type != 5){
                            $q->sales_contract_id = '';
                        }
                    }
                }
                unset($q->created_at, $q->updated_at, $q->created_by, $q->updated_by);
                return $q;
            })->filter();

            $itemDetails = collect($getItems)->sortBy('category_name');
            $ordids = collect($items)->pluck('order_id')->unique();
            $purchaseOrder = DB::table('mr_purchase_order')
                ->select('mr_order_entry_order_id', 'po_id', 'po_qty', 'clr_id', 'po_delivery_country', 'remarks', 'po_no', DB::raw("CONCAT_WS('_',po_no,clr_id)  as po_clr"))
                ->whereIn('mr_order_entry_order_id', $ordids)
                 ->when(count($bookingPoIds) > 0,function($q) use ($bookingPoIds){
                    $q->whereIn('po_id',$bookingPoIds);
                })
                ->get();
            $poIds = collect($purchaseOrder)->pluck('po_id')->unique();
            $purchaseOrder = collect($purchaseOrder)->groupBy('mr_order_entry_order_id', true)->map(function ($q) use ($countries) {
                collect($q)->map(function($r) use ($countries){
                    $r->po_delivery_country_name = $countries[$r->po_delivery_country]->cnt_name ?? null;
                    return $r;
                });
                return $q;
            });

            $poSizes = DB::table('mr_po_size_qty')
                ->select('id', 'po_id', 'mr_product_size_id', 'qty')
                ->whereIn('po_id', $poIds)
                ->get();

            /*$poSizes = DB::table('mr_po_size_qty')
                ->select('id', 'po_id', 'mr_product_size_id', 'qty')
                ->get();*/

            $size_measurements = DB::table('mr_size_measurements')->get();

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
            $byrItems = DB::table('mr_buyer_items')->select('item_id', 'qty_seg')->whereNotNull('qty_seg')->where('buyer_id', $booking_master->mr_buyer_b_id)->get()->keyBy('item_id');
            $booking_supplier_id = $booking_master->booking_supplier_id;
            $getColor = $color;
            $bookItems = collect($itemDetails)->groupBy('item_group', true)
            ->map(function($s)use($booking_details,$zipper_details,$purchaseOrder, $poSizes, $getSize, $getColor, $size_measurements,$booking_supplier_id, $booking_master, $styleColor, $byrItems){

                $b = (object)[];
                $x = array_values($s->toArray());
                $b = clone $x[0];
                $b->total_value = number_format((float)$s->sum('precost_value'), 2, '.', '');;
                $b->precost_req_qty = number_format((float)$s->sum('precost_req_qty'), 4, '.', '');
                if($b->uom == 'Gross'){
                    $b->precost_unit_price = number_format((float)$b->precost_unit_price * 144, 4, '.', '');
                    $b->precost_req_qty = number_format((float)$b->precost_req_qty / 144, 4, '.', '');
                }
                $b->garments_qty = $s->sum('garments_qty')??0;
                $b->booking_qty = $b->precost_req_qty;
                $b->total_booking_value = 0;
                $b->total_booking_qty = 0;

                $getTexCount = (object)[];
                if (in_array($b->item_name, ['Thread', 'D-CORE'])) {
                    $tex_type = $b->thread_brand == "D-CORE" ? 'D-CORE' : 'Thread';
                    $getTexCount = DB::table('mr_tex_count')
                        ->select('id', 'supplier_id','b_id', 'tex_name', 'length', 'price', DB::raw("'' as brand"),
                            DB::raw("'' as unit_consumption"), DB::raw("'0' as req_qty"), DB::raw("'0' as booking_qty"),
                            DB::raw("'0' as booking_price"), DB::raw("'' as price_difference"), DB::raw("'0' as total_value"))
                        ->where('tex_type', $tex_type)
                        ->where('b_id', in_array($booking_master->mr_buyer_b_id,[68,197,203]) ? 68 : $booking_master->mr_buyer_b_id)
                        ->get()
                        ->groupBy('supplier_id', true);
                }

                unset($b->item_group);

                $b->orderDetails = collect($s)->map(function($bd)use($booking_details,$zipper_details,$poSizes, $purchaseOrder, $getSize, $getColor, $getTexCount,$size_measurements,$b,$booking_supplier_id, $booking_master, $styleColor,$byrItems){

                    $bd_data = (object)[];
                    $rowspan = 1;

                    $bd->total_price = number_format((float)$bd->precost_unit_price * $bd->unit_consumption, 4, '.', '');
                    if($booking_master->category == 'Assort' && ($bd->depends_on == '0' || $bd->depends_on == '')){
                        $bd->booking_qty = $bd->booking_quantity;
                    }
                    /*if($bd->uom == 'Gross'){
                        $bd->precost_unit_price = number_format((float)$bd->precost_unit_price * 144, 4, '.', '');
                        $bd->precost_req_qty = number_format((float)$bd->precost_req_qty / 144, 4, '.', '');
                        $bd->booking_qty = number_format((float)$bd->precost_req_qty, 2, '.', '');
                    }else{
                        $bd->booking_qty = round($bd->booking_quantity);
                    }*/
                    $bd->booking_qty = round($bd->booking_quantity);
                    $bd->increase_status = isset($byrItems[$bd->mr_cat_item_id])?1:0;
                    $bd->buyer_items = [];
                    if($bd->increase_status == 1){
                        $bd->buyer_items = json_decode($byrItems[$bd->mr_cat_item_id]->qty_seg);
                    }
                    $bd->total_booking_price = $bd->total_price;
                    $bd->total_pi_price = $bd->total_price;
                    $bd->booking_unit_price = $bd->booking_unit_price;
                    $bd->pi_unit_price = $bd->booking_unit_price;
                    $bd->total_price_variation = number_format((float)($bd->total_price - $bd->total_booking_price), 4, '.', '');
                    $bd->total_booking_require_qty = $bd->booking_quantity;//Arman
                    $bd->total_booking_qty = $bd->booking_quantity;//Arman
                    $bd->total_booking_value = $bd->booking_value;
                    // $bd->total_booking_value = $bd->item_name == 'Thread' ? $bd->booking_value : number_format((float)$bd->total_booking_qty * $bd->booking_unit_price, 4, '.', '');

                    $bd->total_booking_consumption = number_format((float)$bd->booking_consumption, 4, '.', '');
                    $bd->total_pi_consumption = $bd->total_booking_consumption;
                    if (in_array($bd->item_name, ['Thread', 'D-CORE'])) {
                        $bd->total_req_value = number_format((float)$bd->garments_qty * $bd->total_booking_price, 2, '.', '');
                        $bd->total_pi_qty = 0;//Arman
                        $bd->total_pi_value = 0;
                        $bd->total_pi_consumption = number_format((float)$bd->booking_consumption, 4, '.', '');

                    }else{
                        $bd->total_req_value = number_format((float)$bd->booking_qty * $bd->booking_unit_price, 4, '.', '');
                    }
                    if (in_array($bd->item_name, ['Zipper', 'Hidden Zipper', 'Drawcord'])) {

                        $bd->total_pi_price = $bd->total_price;
                        $bd->pi_unit_price = $bd->booking_unit_price;
                        $bd->total_pi_price_variation = number_format((float)($bd->total_price - $bd->total_booking_price), 4, '.', '');
                        $bd->total_pi_qty = $bd->booking_quantity;//Arman
                        $bd->total_pi_value = number_format((float)$bd->total_booking_qty * $bd->booking_unit_price, 2, '.', '');
                        $bd->total_pi_consumption = number_format((float)$bd->booking_consumption, 4, '.', '');
                    }else{
                        $bd->total_booking_req_value = number_format((float)$bd->booking_quantity * $bd->booking_unit_price, 2, '.', '');
                    }

                    $bd_data->orderBom = $bd;
                    if($booking_master->category == 'Assort' && $bd->depends_on != '0' && $bd->depends_on != ''){
                        $getPo = $purchaseOrder[$bd->order_id]??[];
                        $bd_data->po_status = 'yes';
                        $orderPo = $getPo;
                        if(count($getPo) == 0){
                            $bd_data->po_status = 'no';
                            $orderPo = $styleColor[$bd->mr_style_stl_id]??[];
                            $orderPo = collect($orderPo)->map(function($op)use($booking_details,$getColor, $bd){
                                $op->mr_order_entry_order_id = $bd->order_id;
                                $op->po_id = null;
                                $op->po_qty = 0;
                                $op->remarks = null;
                                $op->color_name = $getColor[$op->clr_id]->clr_name;
                                $op->additional_color = $getColor[$op->clr_id]->clr_addt_name??'';
                                $op->shade_id = '';
                                $op->brand = '';
                                $op->po_delivery_country = '';
                                $op->po_delivery_country_name = '';
                                return $op;
                            });
                        }else{
                            $orderPo = collect($orderPo)->map(function($op)use($booking_details,$getColor){
                                $op->color_name = $getColor[$op->clr_id]->clr_name;
                                $op->additional_color = $getColor[$op->clr_id]->clr_addt_name??'';
                                $op->shade_id = '';
                                $op->brand = '';
                                return $op;
                            });
                        }

                        if(in_array($bd->depends_on, [2,3,5,6]) && count($getPo) > 0){
                            $poId = array_column($orderPo->toArray(), 'po_id');
                            $poSizeData = collect($poSizes)->whereIn('po_id', $poId)->map(function($pza)use($getSize,$bd){
                                $pza->size_name = $bd->depends_on == 6 ? explode('x', $getSize[$pza->mr_product_size_id]->mr_product_pallete_name)[0] : $getSize[$pza->mr_product_size_id]->mr_product_pallete_name;
                                return $pza;
                            });
                            if($bd->depends_on == 2 || $bd->depends_on == 6){
                                $bd_data->poSize = $this->poSizeGroupWiseEdit($poSizeData,$booking_details,$bd,$size_measurements,$b,$booking_supplier_id, $byrItems);
                            }
                        }else{
                            $poSizeData = [];
                            $bd_data->poSize = (object)[];
                        }

                        if($bd->depends_on=='4'){
                            $orderPo =collect($orderPo)->groupBy('po_delivery_country_name', true);
                        }elseif($bd->depends_on=='5'){
                            $orderPo =collect($orderPo)->groupBy('po_id', true);
                        }else{
                            if (in_array($bd->item_name, ['Zipper', 'Hidden Zipper', 'Drawcord','Draw Cord']) && $booking_master->library_type == 1) {
                                $orderPo =collect($orderPo)->groupBy('po_clr', true);
                            }else{
                                $orderPo =collect($orderPo)->groupBy('color_name', true);
                            }
                            
                        }

                        $bd_data->orderPo = collect($orderPo)->map(function ($cn, $ck)use($booking_details,$zipper_details,$bd, $getTexCount, $booking_supplier_id,$bd_data,$b,$poSizeData,$size_measurements, $byrItems,$booking_master,$getColor){

                                $cs = (object)[];
                                $cns = array_values($cn->toArray());

                                if(in_array($bd->depends_on, [2,3,5,6]))
                                {
                                    $colorPo = collect($cns)->pluck('po_id');
                                    if (in_array($bd->item_name, ['Zipper', 'Hidden Zipper', 'Drawcord','Draw Cord'])) {

                                        $bk_details = collect($booking_details)->where('booking_id',$bd->booking_id)->where('po_id', $cns[0]->po_id);
                                    }else{
                                        $bk_details = collect($booking_details)->where('booking_id',$bd->booking_id)->whereIn('po_id', $colorPo);
                                    }
                                    $bdetails = (object)[];
                                    $bdetails->garment_qty = count($bk_details) > 0 ? $bk_details->sum('garment_qty') : 0;
                                    $bdetails->qty = count($bk_details) > 0 ? $bk_details->sum('qty') : 0;
                                    $bdetails->unit_consumption = count($bk_details) > 0 ? number_format($bk_details->sum('unit_consumption')/count($bk_details),4,'.','') : 0;
                                    $bdetails->price = count($bk_details) > 0 ? number_format($bk_details->sum('price')/count($bk_details),4,'.','') : 0;
                                    $cs->details_id = '';
                                } elseif(in_array($bd->depends_on, [4])) {
                                    $bdetails = collect($booking_details)->where('booking_id', $bd->booking_id)->where('country_id', $cns[0]->po_delivery_country)->first();
                                    $cs->details_id = $bdetails ? $bdetails->id : '';
                                    if($bd->item_name == 'Carton'){
                                        $cs->carton_type_id = $bdetails ? $bdetails->carton_type_id : '';
                                    }
                                } else{
                                    $bdetails = collect($booking_details)->where('booking_id',$bd->booking_id)->where('crl_id',$cns[0]->clr_id)->first()??null;
                                    if($bdetails == null) {
                                        $bdetails = collect($booking_details)->where('booking_id',$bd->booking_id)->where('gmt_clr_id',$cns[0]->clr_id)->first()??null;
                                    }
                                    $cs->details_id = $bdetails ? $bdetails->id : '';
                                }
                                $cs->po_delivery_country_name = $cns[0]->po_delivery_country_name;
                                $cs->po_delivery_country_id = $cns[0]->po_delivery_country;
                                $cs->color_name = $cns[0]->color_name;

                                $cs->clr_id =  $bdetails ? ($bdetails->crl_id??$cns[0]->clr_id):$cns[0]->clr_id;
                                $cs->gmt_clr_id =  $bdetails ? ($bdetails->gmt_clr_id??$cns[0]->clr_id):$cns[0]->clr_id;

                                $cs->po_id =  $cns[0]->po_id;
                                $cs->po_no =  $cns[0]->po_no??'';
                                $cs->po_details = [];
                                if(in_array($bd->item_name,['Zipper','Hidden Zipper','Drawcord','Draw Cord']) && $booking_master->library_type == 1)
                                {
                                    $po_details = array_map(function($q){
                                        return ['po_id'=>$q->po_id,'po_no' => $q->po_no];
                                    },$cn->values()->toArray());
                                    $cs->po_details = $po_details;
                                }
                                $cs->art_id =  collect($booking_details)->where('booking_id',$bd->booking_id)->where('crl_id',$cs->clr_id)->where('po_id',$cs->po_id)->count() > 0 ? collect($booking_details)->where('booking_id',$bd->booking_id)->where('crl_id',$cs->clr_id)->where('po_id',$cs->po_id)->first()->art_id : null;
                                $cs->remarks =  $cns[0]->remarks;
                                /*$cs->art_id =  collect($booking_details)->where('booking_id',$bd->booking_id)->where('crl_id',$cs->clr_id)->where('po_id',$cs->po_id)->count() > 0 ? collect($booking_details)->where('booking_id',$bd->booking_id)->where('crl_id',$cs->clr_id)->where('po_id',$cs->po_id)->first()->art_id : null;
                                if($cs->art_id == null) {
                                    $cs->art_id =  collect($booking_details)->where('booking_id',$bd->booking_id)->where('gmt_clr_id',$cs->clr_id)->where('po_id',$cs->po_id)->count() > 0 ? collect($booking_details)->where('booking_id',$bd->booking_id)->where('gmt_clr_id',$cs->clr_id)->where('po_id',$cs->po_id)->first()->art_id : null;
                                }*/
                                $match = collect($booking_details)->first(function ($item) use ($bd, $cs) {
                                    return $item->booking_id === $bd->booking_id &&
                                           $item->po_id === $cs->po_id &&
                                           ($item->crl_id === $cs->clr_id || $item->gmt_clr_id === $cs->clr_id);
                                });

                                $cs->art_id = $match ? $match->art_id : null;
                                $cs->remarks =  $bdetails ? ($bdetails->remarks??$cns[0]->remarks):$cns[0]->remarks;
                                $cs->additional_color = $cns[0]->additional_color;
                                if((int)$cs->clr_id > 0 && $cs->clr_id != $cns[0]->clr_id) {
                                    $cs->color_name = $getColor[$cs->clr_id]->clr_name??null;
                                    $cs->additional_color = $getColor[$cs->clr_id]->clr_addt_name??'';
                                }
                                
                                $cs->size_length = '';
                                $cs->tex_count = '';
                                $cs->thread_brand = '';

                                $cs->qty = $bdetails ? $bdetails->garment_qty : collect($cn)->sum('po_qty');
                                /*if($bd->uom == 'Gross'){
                                    $cs->req_qty = number_format((float)($cs->qty * ($bdetails ? $bdetails->unit_consumption : 0))/144,2, '.', '');
                                }else{
                                    $cs->req_qty = (int) round($cs->qty * ($bdetails ? $bdetails->unit_consumption : 0));
                                }*/
                                $cs->req_qty = (int) round($cs->qty * ($bdetails ? $bdetails->unit_consumption : 0));

                                $cs->booking_qty = $bdetails ? $bdetails->qty : 0;
                                $cs->bk_qty = $cs->booking_qty;
                                $cs->booking_max_qty = $cs->req_qty;
                                $cs->booking_consumption = $bdetails ? number_format($bdetails->unit_consumption, 4, '.', '') : 0;
                                $cs->bk_unit_consumption = $cs->booking_consumption;
                                $cs->booking_unit_price = $bdetails ? number_format($bdetails->price, 4, '.', '') : 0;
                                $cs->bk_unit_price = $cs->booking_unit_price;

                                $cs->req_value = number_format((float)$cs->req_qty * $bd->total_price, 2, '.', '');
                                if (in_array($bd->item_name, ['Thread', 'D-CORE'])) {
                                    $supplier_id = $booking_supplier_id;
                                    // dd($booking_details);
                                    $bdetails = collect($booking_details)->where('booking_id',$bd->booking_id)->where('crl_id',$cs->clr_id);

                                    if($booking_master->library_type == 1)
                                    {
                                        // $shades = count($bdetails) > 0 ? collect($bdetails)->pluck('shade_id')->unique()->all() : [];
                                        $shade_group = collect($bdetails)->map(function($sd){
                                            $sd->shade_text = $sd->shade_id.'_'.$sd->remarks;
                                            return $sd;
                                        })->groupBy('shade_text');
                                        $shades = [];
                                        if(count($shade_group) > 0)
                                        {
                                            $shades = collect($shade_group)->map(function($sd){
                                                $shade = (object)[];
                                                $shade->shade_id = collect($sd)->first()->shade_id;
                                                $shade->remarks = collect($sd)->first()->remarks;
                                                return $shade;
                                            })->values();
                                        }
                                        if (count($shades) > 0) {
                                            $skey = 0;
                                            foreach ($shades as $key => $shade) {
                                                $total_price = $total_booking_qty = $total_value = 0;
                                                $cs->shades[$skey]['shade_id'] = (int)$shade->shade_id;
                                                $texes = collect($bdetails)->where('shade_id', $shade->shade_id)->where('remarks', $shade->remarks)->where('qty','>',0);
                                                $cs->shades[$skey]['remarks'] = $texes->count() > 0 ? $texes->first()->remarks : '';
                                                $supplier_texes = $getTexCount[$supplier_id];
                                                if (count($supplier_texes) > 0) {
                                                    foreach ($supplier_texes as $index => $tex) {
                                                        $booking_tex = collect($texes)->where('tex_id', $tex->id)->first();
                                                        $t = (object)[];
                                                        $t = clone $tex;
                                                        $t->details_id = $booking_tex ? $booking_tex->id : '';
                                                        $t->price = $booking_tex ? $booking_tex->price : ($bd->item_name == 'Thread' ? $t->price : $t->dcore_price);
                                                        $t->brand = $booking_tex ? $booking_tex->brand : '';
                                                        $t->unit_consumption = $booking_tex ? $booking_tex->unit_consumption : '';
                                                        $t->req_qty = $booking_tex ? $booking_tex->qty : 0;
                                                        $t->booking_price = $booking_tex ? $booking_tex->price : $t->price;
                                                        $t->total_value = number_format(($t->req_qty ? $t->req_qty : 0) * $t->price, 2, '.', '');

                                                        $t->pi_price = $booking_tex ? $booking_tex->price : $t->price;
                                                        $t->pi_unit_consumption = $booking_tex ? $booking_tex->unit_consumption : '';
                                                        $t->pi_qty = $booking_tex ? $booking_tex->qty : 0;
                                                        $t->pi_value = number_format(($t->req_qty ? $t->req_qty : 0) * $t->price, 2, '.', '');

                                                        $total_price += $t->booking_price;
                                                        $total_booking_qty += $t->req_qty ? $t->req_qty : 0;
                                                        $total_value += $t->total_value;
                                                        $cs->shades[$skey]['tex'][$index] = $t;
                                                    }
                                                } else {
                                                    $cs->shades[$skey]['tex'] = collect($supplier_texes)->map(function ($tx) use ($bd) {
                                                        $tx->price = $bd->item_name == 'Thread' ? $tx->price : $tx->dcore_price;
                                                        return $tx;
                                                    });
                                                }

                                                $cs->shades[$skey]['total_price'] = $total_price;
                                                $cs->shades[$skey]['total_booking_qty'] = $total_booking_qty;
                                                $cs->shades[$skey]['total_value'] = $total_value;
                                                $cs->shades[$skey]['total_pi_price'] = $total_price;
                                                $cs->shades[$skey]['total_pi_qty'] = $total_booking_qty;
                                                $cs->shades[$skey]['total_pi_value'] = $total_value;
                                                $skey++;
                                            }
                                            $cs->checked = true;
                                        } else{
                                            $cs->shades[] = [
                                                'shade_id' => '',
                                                'remarks' => '',
                                                'tex' => $getTexCount[$supplier_id],
                                                'total_price' => 0,
                                                'total_booking_qty' => 0,
                                                'total_value' => 0,
                                            ];
                                            $cs->checked = false;
                                        }

                                        $cs->texCount = $getTexCount[$supplier_id];
                                        $cs->totalTexCount = count($getTexCount[$supplier_id]);
                                    }elseif($booking_master->library_type == 2){
                                        if($bdetails->count() > 0)
                                        {
                                            $cs->texes = collect($bdetails)->map(function($t){
                                                return [
                                                    'brand' => $t->brand,
                                                    'tex_id' => (int) $t->tex_id,
                                                    'length' => $t->size_length,
                                                    'shade_id' => (int) $t->shade_id,
                                                    'remarks' => $t->remarks,
                                                    'bk_unit_consumption' => $t->unit_consumption,
                                                    'pi_unit_consumption' => $t->unit_consumption,
                                                    'bk_qty' => $t->qty,
                                                    'pi_qty' => $t->qty,
                                                    'bk_price' => $t->price,
                                                    'pi_price' => $t->price,
                                                    'bk_value' => number_format($t->qty * $t->price, 2, '.', ''),
                                                    'pi_value' => number_format($t->qty * $t->price, 2, '.', '')
                                                ];
                                            })->values()->all();
                                            $cs->texCount = $bdetails->count();
                                            $cs->totalTexCount = $bdetails->count();
                                            $cs->checked = true;
                                        }else{
                                            $cs->texes[] = [
                                                'brand' => '',
                                                'tex_id' => '',
                                                'length' => '',
                                                'shade_id' => '',
                                                'remarks' => '',
                                                'bk_unit_consumption' => '',
                                                'pi_unit_consumption' => '',
                                                'bk_qty' => '',
                                                'pi_qty' => '',
                                                'bk_price' => '',
                                                'pi_price' => '',
                                                'bk_value' => 0,
                                                'pi_value' => 0,
                                            ];
                                            $cs->texCount = 1;
                                            $cs->totalTexCount = 1;
                                            $cs->checked = false;
                                        }
                                    }else{
                                        $shade_tex = isset($getTexCount[$supplier_id]) ? collect($getTexCount[$supplier_id])->keyBy('id') : [];
                                        $shades = $bdetails->groupBy('shade_id')->map(function($s,$shade_id) use ($shade_tex){
                                            $shade = (Object)[];
                                            $shade->shade_id = $shade_id;
                                            $shade->texes = $s->map(function($t)  use ($shade_tex){
                                                $tex = (Object)[];
                                                $tex->brand  = $t->brand;
                                                $tex->tex_id  = (int) $t->tex_id;
                                                $tex->length  = $shade_tex[$t->tex_id]->length ?? null;
                                                $tex->remarks  = $t->remarks;
                                                $tex->bk_unit_consumption  = $t->unit_consumption;
                                                $tex->pi_unit_consumption  = $t->unit_consumption;
                                                $tex->stitch_position  = $t->stitch_position;
                                                $tex->percentage  = $t->percentage;
                                                $tex->pi_qty  = $t->qty;
                                                $tex->bk_qty  = $t->qty;
                                                $tex->booking_req_qty  = $t->req_qty;
                                                $tex->extra_qty  = $t->extra_qty;
                                                $tex->bk_price  = $t->price;
                                                $tex->pi_price  = $t->price;
                                                $tex->bk_value = $t->value;
                                                $tex->pi_value = $t->value;
                                                $tex->stock_booking_qty = $t->stock_booking_qty;
                                                return $tex;
                                            });
                                            return $shade;
                                        })->values();
                                        if(count($shades) > 0)
                                        {
                                            $cs->shades =  $shades;
                                        }else{
                                            $shades = (Object)[];
                                            $shades->shade_id = null;
                                            $shades->texes[] = (Object)[
                                                'brand'  => null,
                                                'tex_id'  => null,
                                                'length'  => null,
                                                'remarks'  => null,
                                                'bk_unit_consumption'  => null,
                                                'pi_unit_consumption'  => null,
                                                'stitch_position'  => null,
                                                'percentage'  => null,
                                                'bk_qty'  => null,
                                                'pi_qty'  => null,
                                                'extra_qty'  => null,
                                                'booking_req_qty'  => null,
                                                'pi_price'  => null,
                                                'bk_price'  => null,
                                                'bk_value' => null,
                                                'pi_value' => null,
                                                'stock_data' => [],
                                                'stock_qty' => 0,
                                                'stock_booking_qty' => 0,
                                            ];
                                            $cs->shades[] =  $shades;
                                        }
                                        $cs->checked = true;
                                        
                                    }
                                }
                                $colorPo = collect($cns)->pluck('po_id');
                                $poSizeGroup = [];
                                if ($bd->depends_on == 3 || $bd->item_name == 'Zipper' || $bd->item_name == 'Hidden Zipper' || $bd->item_name == 'Drawcord') {

                                    if(count($colorPo->filter())>0){
                                        $getPoSized = $poSizeData->whereIn('po_id', $colorPo);
                                    }else{
                                        $getPoSized = [];
                                    }

                                    $poSizeGroup =  $this->poSizeGroupWiseEdit($poSizeData,$booking_details,$bd,$size_measurements,$b,$booking_supplier_id, $byrItems, $cs->clr_id);
                                }elseif($bd->depends_on == 5){
                                    $getPoSized = $poSizeData->whereIn('po_id', $colorPo);
                                    $poSizeGroup = $this->poSizeIndviWiseEdit($getPoSized,$booking_details,$bd,$size_measurements,$b,$booking_supplier_id, $byrItems, $cs->clr_id);
                                }
                                if (in_array($bd->item_name, ['Zipper', 'Hidden Zipper', 'Drawcord'])) {
                                    // dd($cs->clr_id,$cs->po_id,collect($zipper_details)->where('booking_id',$bd->booking_id)->where('clr_id',$cs->clr_id)->where('po_id',$cs->po_id));
                                    $bdetails = collect($zipper_details)->where('booking_id',$bd->booking_id)->where('clr_id',$cs->clr_id)->where('po_id',$cs->po_id);

                                    $cs->tape_id = count($bdetails) > 0 ? collect($bdetails)->first()->tape_id : '';
                                    $cs->poSize = collect($bdetails)->map(function($sg){

                                        $sg->booking_unit_price = $sg->booking_price;
                                        $sg->variation_unit_price = $sg->booking_price - $sg->booking_unit_price;
                                        $sg->total_value = number_format($sg->booking_qty * $sg->booking_price, 4, '.', '');
                                        $sg->booking_consumption = $sg->unit_consumption;

                                        $sg->pi_unit_price = number_format($sg->booking_price, 4, '.', '');
                                        // policy wise unit
                                        // $sg->pi_price = number_format($sg->booking_price, 4, '.', '');
                                        $sg->pi_price = 0;
                                        $sg->total_pi_price = number_format($sg->total_booking_price, 4, '.', '');
                                        $sg->pi_price_variation = $sg->pi_price - $sg->pi_unit_price;
                                        $sg->pi_qty = $sg->booking_qty;
                                        $sg->pi_value = number_format($sg->pi_qty * $sg->pi_price, 2, '.', '');
                                        $sg->pi_unit_consumption = $sg->unit_consumption;

                                        $sg->pi_qty_status = false;
                                        $sg->pi_unit_consumption_status = false;
                                        $sg->pi_price_status = false;
                                        return $sg;
                                    })->values()->filter();
                                }

                                $cs->variation_unit_price = number_format($bd->precost_unit_price - $cs->booking_unit_price, 4, '.', '');
                                $cs->total_booking_price = number_format((float)$cs->booking_consumption * $cs->booking_unit_price, 4, '.', '');
                                $cs->booking_value = number_format( $cs->booking_unit_price * $cs->booking_qty, 2, '.', '');
                                $cs->bk_value = $cs->booking_value;
                                if(($bd->depends_on == 3 && $bd->item_name != 'Zipper' && $bd->item_name != 'Hidden Zipper' && $bd->item_name != 'Drawcord') || $bd->depends_on == 5){
                                    $cs->poSize = $poSizeGroup;
                                    $cs->size_wise_qty = collect($cs->poSize)->sum('booking_qty')??0;
                                }

                                return $cs;
                            })->sortBy('size_name')->values();
                        // dd(collect($bd_data->orderPo));
                        if (in_array($bd->item_name, ['Thread', 'D-CORE'])) {
                            $thread_without_color = collect($booking_details)->where('booking_id',$bd->booking_id)->whereNull('crl_id');
                            if($thread_without_color->count() > 0)
                            {
                                $thread_without_color = $thread_without_color->groupBy('garment_qty')->map(function($q) use ($getTexCount, $booking_supplier_id, $bd,$booking_master){
                                    $cs = (object)[];
                                    $cs->details_id = "";
                                    $cs->color_name = "";
                                    $cs->clr_id = "";
                                    $cs->remarks = "";
                                    $cs->additional_color = "";
                                    $cs->size_length = "";
                                    $cs->tex_count = "";
                                    $cs->thread_brand = "";
                                    $cs->po_id = "";
                                    $cs->qty = $q->first()->garment_qty;
                                    $cs->req_qty = 0;
                                    $cs->booking_qty = 0;
                                    $cs->booking_max_qty = 0;
                                    $cs->booking_consumption = 0;
                                    $cs->booking_unit_price = 0;
                                    $cs->req_value = 0;
                                    if($booking_master->library_type == 1)
                                    {
                                        // $shades = collect($q)->groupBy('shade_id');
                                        $shades = [];
                                        $shade_group = collect($q)->map(function($sd){
                                            $sd->shade_text = $sd->shade_id.'_'.$sd->remarks;
                                            return $sd;
                                        })->groupBy('shade_text');

                                        if(count($shade_group) > 0)
                                        {
                                            $shades = collect($shade_group)->map(function($sd){
                                                $shade = (object)[];
                                                $shade->shade_id = collect($sd)->first()->shade_id;
                                                $shade->remarks = collect($sd)->first()->remarks;
                                                return $shade;
                                            })->values();
                                        }
                                        if (count($shades) > 0) {
                                            $skey = 0;
                                            foreach ($shades as $key => $shade) {

                                                $total_price = $total_booking_qty = $total_value = 0;
                                                $cs->shades[$skey]['shade_id'] = (int)$shade->shade_id ?? '';

                                                $cs->shades[$skey]['remarks'] = $shade->remarks ?? '';
                                                $supplier_texes = $getTexCount[$booking_supplier_id];
                                                if (count($supplier_texes) > 0) {
                                                    foreach ($supplier_texes as $index => $tex) {
                                                        $booking_tex = collect($q)->where('shade_id', $shade->shade_id)->where('remarks', $shade->remarks)->where('tex_id', $tex->id)->first();
                                                        $t = (object)[];
                                                        $t = clone $tex;
                                                        $t->details_id = $booking_tex ? $booking_tex->id : '';
                                                        $t->price = $booking_tex ? $booking_tex->price : ($bd->item_name == 'Thread' ? $t->price : $t->dcore_price);
                                                        $t->brand = $booking_tex ? $booking_tex->brand : '';
                                                        $t->unit_consumption = $booking_tex ? $booking_tex->unit_consumption : '';
                                                        $t->req_qty = $booking_tex ? $booking_tex->qty : 0;
                                                        $t->booking_price = $booking_tex ? $booking_tex->price : $t->price;
                                                        $t->total_value = number_format(($t->req_qty ? $t->req_qty : 0) * $t->price, 2, '.', '');

                                                        $t->pi_price = $booking_tex ? $booking_tex->price : $t->price;
                                                        $t->pi_unit_consumption = $booking_tex ? $booking_tex->unit_consumption : '';
                                                        $t->pi_qty = $booking_tex ? $booking_tex->qty : 0;
                                                        $t->pi_value = number_format(($t->req_qty ? $t->req_qty : 0) * $t->price, 2, '.', '');

                                                        $total_price += $t->booking_price;
                                                        $total_booking_qty += $t->req_qty ? $t->req_qty : 0;
                                                        $total_value += $t->total_value;
                                                        $cs->shades[$skey]['tex'][$index] = $t;
                                                    }
                                                } else {
                                                    $cs->shades[$skey]['tex'] = collect($supplier_texes)->map(function ($tx) use ($bd) {
                                                        $tx->price = $bd->item_name == 'Thread' ? $tx->price : $tx->dcore_price;
                                                        return $tx;
                                                    });
                                                }


                                                $cs->shades[$skey]['total_price'] = $total_price;
                                                $cs->shades[$skey]['total_booking_qty'] = $total_booking_qty;
                                                $cs->shades[$skey]['total_value'] = $total_value;
                                                $cs->shades[$skey]['total_pi_price'] = $total_price;
                                                $cs->shades[$skey]['total_pi_qty'] = $total_booking_qty;
                                                $cs->shades[$skey]['total_pi_value'] = $total_value;
                                                $skey++;
                                            }
                                            $cs->checked = true;
                                        } else {
                                            $cs->checked = false;
                                        }


                                        $cs->texCount = $getTexCount[$booking_supplier_id];
                                        $cs->totalTexCount = count($getTexCount[$booking_supplier_id]);
                                        $cs->variation_unit_price = 0;
                                        $cs->total_booking_price = 0;
                                        $cs->booking_value = 0;
                                    }elseif($booking_master->library_type == 2){
                                        if($q->count() > 0)
                                        {
                                            $cs->texes = collect($q)->map(function($t){
                                                return [
                                                    'details_id' => $t->id,
                                                    'brand' => $t->brand,
                                                    'tex_id' => (int) $t->tex_id,
                                                    'length' => $t->size_length,
                                                    'shade_id' => (int) $t->shade_id,
                                                    'remarks' => $t->remarks,
                                                    'bk_unit_consumption' => $t->unit_consumption,
                                                    'pi_unit_consumption' => $t->unit_consumption,
                                                    'bk_qty' => $t->qty,
                                                    'pi_qty' => $t->qty,
                                                    'bk_price' => $t->price,
                                                    'pi_price' => $t->price,
                                                    'bk_value' => number_format($t->qty * $t->price, 2, '.', ''),
                                                    'pi_value' => number_format($t->qty * $t->price, 2, '.', ''),
                                                ];
                                            })->values()->all();
                                            $cs->texCount = $q->count();
                                            $cs->totalTexCount = $q->count();
                                            $cs->checked = true;
                                        }else{
                                            $cs->texes[] = [
                                                'brand' => '',
                                                'tex_id' => '',
                                                'length' => '',
                                                'shade_id' => '',
                                                'remarks' => '',
                                                'bk_unit_consumption' => '',
                                                'pi_unit_consumption' => '',
                                                'bk_qty' => '',
                                                'pi_qty' => '',
                                                'bk_price' => '',
                                                'pi_price' => '',
                                                'bk_value' => 0,
                                                'pi_value' => 0,
                                            ];
                                            $cs->texCount = 1;
                                            $cs->totalTexCount = 1;
                                            $cs->checked = false;
                                        }
                                    }else{
                                        $shade_tex = isset($getTexCount[$booking_supplier_id]) ? collect($getTexCount[$booking_supplier_id])->keyBy('id') : [];
                                        $shades = collect($q)->groupBy('shade_id')->map(function($s,$shade_id) use ($shade_tex){
                                            $shade = (Object)[];
                                            $shade->shade_id = $shade_id;
                                            $shade->texes = $s->map(function($t)  use ($shade_tex){
                                                $tex = (Object)[];
                                                $tex->brand  = $t->brand;
                                                $tex->tex_id  = (int) $t->tex_id;
                                                $tex->length  = $shade_tex[$t->tex_id]->length ?? null;
                                                $tex->remarks  = $t->remarks;
                                                $tex->bk_unit_consumption  = $t->unit_consumption;
                                                $tex->pi_unit_consumption  = $t->unit_consumption;
                                                $tex->stitch_position  = $t->stitch_position;
                                                $tex->percentage  = $t->percentage;
                                                $tex->pi_qty  = $t->qty;
                                                $tex->bk_qty  = $t->qty;
                                                $tex->booking_req_qty  = $t->req_qty;
                                                $tex->extra_qty  = $t->extra_qty;
                                                $tex->bk_price  = $t->price;
                                                $tex->pi_price  = $t->price;
                                                $tex->bk_value = $t->value;
                                                $tex->pi_value = $t->value;
                                                $tex->stock_booking_qty = $t->stock_booking_qty;
                                                return $tex;
                                            });
                                            return $shade;
                                        })->values();
                                        $cs->shades =  $shades;
                                        $cs->checked = true;
                                    }

                                    return $cs;
                                })->values();
                                // dd($thread_without_color);
                                $bd_data->orderPo = collect($bd_data->orderPo)->merge($thread_without_color)->values();
                                // dd($bd_data->orderPo);
                            }
                        }
                        $totalItemD = collect($bd_data->orderPo)->where('qty', '>', 0)->count();
                        if($totalItemD == 0){
                            $totalItemD = 1;
                        }
                        $bd_data->total_garments =  collect($bd_data->orderPo)->where('qty', '>', 0)->sum('qty');
                        $totalBookingConsumption =  collect($bd_data->orderPo)->where('qty', '>', 0)->sum('booking_consumption')??0;
                        $bd_data->total_book_consum =  $totalBookingConsumption > 0?number_format((float)($totalBookingConsumption/$totalItemD), 4, '.', ''):0.0000;
                        $bd_data->total_pi_consum =  $bd_data->total_book_consum;

                        $totalBookingUnitP = collect($bd_data->orderPo)->where('qty', '>', 0)->sum('booking_unit_price')??0;
                        $bd_data->total_book_unit_price =  $totalBookingUnitP > 0?number_format((float)($totalBookingUnitP/$totalItemD), 4, '.', ''):0.0000;
                        $bd_data->total_pi_unit_price = $bd_data->total_book_unit_price;
                        // dd($bd_data->orderPo);
                        $totalBookingTotalP = collect($bd_data->orderPo)->where('qty', '>', 0)->sum('total_booking_price')??0;
                        $bd_data->total_book_price =  $totalBookingTotalP > 0?number_format((float)($totalBookingTotalP/$totalItemD), 4, '.', ''):0.0000;

                        $totalVariPrice = collect($bd_data->orderPo)->where('qty', '>', 0)->sum('variation_unit_price')??0;
                        $bd_data->total_price_varia =  $totalVariPrice > 0?number_format((float)($totalVariPrice/$totalItemD), 4, '.', ''):0.0000;
                        $bd_data->total_book_req_qty =  collect($bd_data->orderPo)->where('qty', '>', 0)->sum('booking_qty');

                        $bd_data->total_book_max_req_qty =  collect($bd_data->orderPo)->where('qty', '>', 0)->sum('booking_max_qty');
                        $bd_data->total_req_qty =  collect($bd_data->orderPo)->where('qty', '>', 0)->sum('req_qty');
                        $bd_data->total_req_value =  number_format($bd_data->total_book_unit_price * $bd_data->total_book_max_req_qty, 2, '.', '');
                        $bd_data->total_book_value =  number_format($bd_data->total_book_unit_price * $bd_data->total_book_req_qty, 2, '.', '');
                        // dd($bd);
                        if(in_array($bd->depends_on, [1,2,4,5,6])){
                            $bd_data->total_book_value = number_format($bd->booking_value, 2, '.', '');
                        }
                        if(isset($bd_data->poSize) && is_array($bd_data->poSize) && count($bd_data->poSize) > 0 && $bd->depends_on > 1){
                            $totalPiUnitP = collect($bd_data->poSize)->sum('booking_unit_price')??0;
                            $totalItemPiD = collect($bd_data->poSize)->where('qty', '>', 0)->count();
                            if($totalItemPiD == 0){
                                $totalItemPiD = 1;
                            }
                            $bd_data->total_pi_price = $totalPiUnitP > 0?number_format((float)($totalPiUnitP/$totalItemPiD), 4, '.', ''):0.0000;
                            $bd_data->total_pi_value = collect($bd_data->poSize)->sum('booking_value')??0;

                        }else{
                            $bd_data->total_pi_price = $bd_data->total_book_price;
                            $bd_data->total_pi_value = $bd_data->total_book_value;
                        }
                        if($bd->uom == 'Gross' && in_array($bd->depends_on, [0])){
                            // $bd_data->total_req_qty = number_format((float)$bd_data->total_req_qty/144, 2, '.', '');
                            $bd_data->total_book_req_qty = number_format((float)$bd_data->total_book_req_qty, 2, '.', '');
                            $bd_data->total_book_value = number_format((float)$bd_data->total_book_req_qty *$bd->precost_unit_price, 2, '.', '');
                            $bd_data->total_req_value = number_format((float)$bd_data->total_req_qty *$bd->precost_unit_price, 2, '.', '');
                            // $bd_data->total_book_max_req_qty = number_format((float)$bd_data->total_book_max_req_qty/144, 2, '.', '');
                        }else if($bd->uom == 'Gross'){
                            $bd_data->total_book_req_qty = number_format((float)$bd_data->total_book_req_qty, 2, '.', '');
                            $bd_data->total_req_qty = number_format((float)$bd_data->total_req_qty, 2, '.', '');
                            $bd_data->total_book_max_req_qty = number_format((float)$bd_data->total_book_req_qty, 2, '.', '');
                        }
                        if(\Request::segment(2) == 'booking-place-info' && in_array($bd_data->orderBom->depends_on, [2,3,6]) && !in_array($bd_data->orderBom->item_name, ['Zipper', 'Hidden Zipper', 'Drawcord'])){
                            $bd_data->total_pi_unit_price = 0.00;
                            $bd_data->total_pi_value = 0.00;
                        }
                        $bd_data->total_pi_req_qty = $bd_data->total_book_req_qty;
                        // dd($bd_data);
                    }else{
                        $bd_data->total_req_qty =  $bd->booking_quantity;
                        $bd_data->total_req_value =  number_format((float)$bd->booking_quantity * $bd->booking_unit_price, 2, '.', '');
                    }

                    $bd_data->rowspan = $rowspan;
                    return $bd_data;
                })->values();

                return $b;
            });

            $summary = [
               // 'item' => collect($bookItems)->first(),
                'item' => collect($bookItems)->values()->all(),
                'item_key' => array_key_first(collect($bookItems)->all()),
               'item_description' => collect($bookItems)->first()->description
            ];

            $data['shades'] = MrSupplierShade::select('id','shade_name')
            ->where('supplier_id',$booking_master->booking_supplier_id)->get();
            $data['texes'] = TexCount::where([['supplier_id',$booking_master->booking_supplier_id],['b_id',$booking_master->mr_buyer_b_id]])
            ->select('id','supplier_id','tex_name','length','price','b_id','dcore_price','tex_type',
            DB::raw("CONCAT(CONCAT(tex_name,' (',length),'','M)') as tex_name_length"))->get();
            $data['thread_brands'] = DB::table('mr_thread_brand')->get();
            $data['tapes'] = DB::table('mr_tape_color')->select('id','tape_color')
            ->where('supplier_id',$booking_master->booking_supplier_id)->get();
            $booking_master->contract_id = collect($bookItems)->first()->sales_contract_id;
            $data['booking_master'] = $booking_master;
            $data['uom'] = DB::table('uom')->select('id','measurement_short_name')->get();
            $data['value'] = $bookItems;
            $data['summary'] = $summary;
            $data['suppliers'] = collect($supplier)->where('status', 1)->values();
            $data['articles'] = collect($article)->where('mr_supplier_sup_id',$booking_master->booking_supplier_id)->all();
            $data['type'] = 'success';
        }

        return $data;
    }

    public function poSizeGroupWiseEdit($poSizeData,$booking_details,$bd,$size_measurements,$b,$booking_supplier_id, $byrItems, $clrId = null)
    {
        return collect($poSizeData)->groupBy('size_name', true)
        ->map(function ($q, $k) use($booking_details,$bd,$size_measurements,$b,$booking_supplier_id, $clrId, $byrItems){
            $ps = (object)[];
            $pzs = array_values($q->toArray());
            $ps->size_name = $k;
            if($bd->depends_on == '3'){
                $bdetails = collect($booking_details)->where('booking_id',$bd->booking_id)->where('size_id',$pzs[0]->mr_product_size_id)->where('crl_id', $clrId)->first();
            }else{
                $bdetails = collect($booking_details)->where('booking_id',$bd->booking_id)->where('size_id',$pzs[0]->mr_product_size_id)->first();
            }

            if($bdetails)
            {
                $ps->size_length = $bdetails ? $bdetails->size_length : '';
            }else{

                $style_reference = DB::table('mr_style')->where('stl_id',$bd->mr_style_stl_id)->value('stl_product_name');
                if($style_reference)
                {
                    $measurement = $k == '0' ? collect($size_measurements)->where('style_reference',$style_reference)->where('size',preg_split("/(\/| \?|=|X|x|-)/", $k)[0])->first() : ($k ? collect($size_measurements)->where('style_reference',$style_reference)->where('size',preg_split("/(\/| \?|=|X|x|-)/", $k)[0])->first() : '');
                    if(!$measurement)
                    {
                        $measurement = $k == '0' ? collect($size_measurements)->where('style_id',$bd->mr_style_stl_id)->where('size',preg_split("/(\/| \?|=|X|x|-)/", $k)[0])->first() :  ($k ? collect($size_measurements)->where('style_id',$bd->mr_style_stl_id)->where('size',preg_split("/(\/| \?|=|X|x|-)/", $k)[0])->first() : '');
                    }
                    if(!$measurement)
                    {
                        $measurement = $k == '0' ? collect($size_measurements)->where('supplier_id',$booking_supplier_id)->where('size',preg_split("/(\/| \?|=|X|x|-)/", $k)[0])->first() :  ($k ? collect($size_measurements)->where('supplier_id',$booking_supplier_id)->where('size',preg_split("/(\/| \?|=|X|x|-)/", $k)[0])->first() : '');
                    }
                    if($bd->item_name == 'Hidden Zipper')
                    {
                        $ps->size_length = $measurement ? $measurement->additional_measurement : '';
                    } elseif ($bd->item_name == 'Drawcord') {
                        $ps->size_length = $measurement ? $measurement->drawcord_measurement : '';
                    } else{
                        $ps->size_length = $measurement ? $measurement->measurement : '';
                    }
                }else{
                    $measurement = $k == '0' ? collect($size_measurements)->where('style_id',$bd->mr_style_stl_id)->where('size',preg_split("/(\/| \?|=|X|x|-)/", $k)[0])->first() :  ($k ? collect($size_measurements)->where('style_id',$bd->mr_style_stl_id)->where('size',preg_split("/(\/| \?|=|X|x|-)/", $k)[0])->first() : '');
                    if(!$measurement)
                    {
                        $measurement = $k == '0' ? collect($size_measurements)->where('supplier_id',$booking_supplier_id)->where('size',preg_split("/(\/| \?|=|X|x|-)/", $k)[0])->first() :  ($k ? collect($size_measurements)->where('supplier_id',$booking_supplier_id)->where('size',preg_split("/(\/| \?|=|X|x|-)/", $k)[0])->first() : '');
                    }
                    if($bd->item_name == 'Hidden Zipper')
                    {
                        $ps->size_length = $measurement ? $measurement->additional_measurement : '';
                    } elseif ($bd->item_name == 'Drawcord') {
                        $ps->size_length = $measurement ? $measurement->drawcord_measurement : '';
                    } else{
                        $ps->size_length = $measurement ? $measurement->measurement : '';
                    }
                }
            }
            $ps->details_id =  $bdetails ?  $bdetails->id : '';
            $ps->tex_count = '';
            $ps->thread_brand = '';
            $ps->po_id = $pzs[0]->po_id;
            $ps->mr_product_size_id = $pzs[0]->mr_product_size_id;
            $ps->qty = $bdetails ? $bdetails->garment_qty : collect($q)->sum('qty');
            $ps->req_qty = (int) round($ps->qty * $bd->unit_consumption);

            $ps->unit_consumption = number_format((float)$b->consumption+$b->extra_qty, 4, '.', '');
            $ps->booking_consumption = $bdetails ? $bdetails->unit_consumption : 0;
            $ps->bk_unit_consumption = $ps->booking_consumption;
            $ps->booking_qty = $bdetails ? $bdetails->qty : 0;
            $ps->bk_qty = $ps->booking_qty;
            $ps->booking_price = $bdetails ? $bdetails->price : 0;
            $ps->price_variation = $b->total_price - ($ps->booking_price *  $ps->booking_consumption);
            $ps->total_value = number_format((float)$ps->booking_qty * $ps->booking_price, 2, '.', '');

            $ps->booking_qty_status = false;
            $ps->unit_consumption_status = false;
            $ps->booking_price_status = false;
            // additional info
            $ps->booking_unit_price = $bdetails ? $bdetails->price : 0;
            $ps->bk_unit_price = $ps->booking_unit_price;
            // policy price
            if(\Request::segment(2) == 'booking-place-info'){
                $ps->booking_unit_price = 0;
            }
            $ps->variation_unit_price = $b->precost_unit_price - $ps->booking_unit_price;
            $ps->req_qty = (int) round($ps->booking_consumption * $ps->qty);
            if($b->uom == 'Gross'){
                $ps->req_qty = number_format((float)($ps->unit_consumption * $ps->qty) / 144, 2, '.', '');
            }
            if(isset($byrItems[$bd->mr_cat_item_id])){

                $qtySeq = json_decode($byrItems[$bd->mr_cat_item_id]->qty_seg);

                foreach ($qtySeq as $key => $value) {
                    $toQty = $value->to_qty != null?$value->to_qty:100000;
                    if ( in_array((float)$ps->req_qty, range((float)$value->form_qty,(float)$toQty)) ) {
                        $ps->req_qty = (float)$ps->req_qty + (float)$value->extra_qty;
                        break;
                    }
                }
            }
            $ps->booking_max_qty = $ps->req_qty;
            $ps->total_require_value = number_format((float)$ps->booking_max_qty * $ps->booking_unit_price, 2, '.', '');
            $ps->req_value = $ps->total_value;
            $ps->booking_value = number_format((float) $ps->booking_qty * $ps->booking_unit_price, 2, '.', '');
            $ps->bk_value = $ps->booking_value;
            $ps->total_booking_price = number_format((float)$ps->booking_consumption * $ps->booking_unit_price, 4, '.', '');
            // $ps->booking_value = $ps->total_booking_price * $ps->booking_qty;
            if ($bd->item_name == 'Zipper' || $bd->item_name == 'Hidden Zipper' || $bd->item_name == 'Drawcord') {
                $ps->teeth_color = $bdetails ? $bdetails->teeth_color : '';
                $ps->teeth_color_reference = $bdetails ? $bdetails->teeth_color_reference : '';
                $ps->puller_color = $bdetails ? $bdetails->puller_color : '';
                $ps->puller_color_reference = $bdetails ? $bdetails->puller_color_reference : '';
            }
            return $ps;
        })->sortBy('size_name')->values();
    }

    public function poSizeIndviWiseEdit($poSizeData,$booking_details,$bd,$size_measurements,$b,$booking_supplier_id, $byrItems, $clrId = null)
    {
        return collect($poSizeData)->map(function ($ps, $k) use($booking_details,$bd,$size_measurements,$b,$booking_supplier_id, $clrId, $byrItems){
                $bdetails = collect($booking_details)->where('booking_id',$bd->booking_id)->where('po_id', $ps->po_id)->where('size_id', $ps->mr_product_size_id)->first();
                $ps->size_length = $bdetails ? $bdetails->size_length : '';

                $ps->details_id =  $bdetails ?  $bdetails->id : '';
                $ps->tex_count = '';
                $ps->thread_brand = '';

                $ps->unit_consumption = $bdetails ? $bdetails->unit_consumption:number_format((float)$b->consumption+$b->extra_qty, 4, '.', '');
                $ps->req_qty = round($ps->qty * $bd->unit_consumption);

                $ps->booking_consumption = $bdetails ? $bdetails->unit_consumption : 0;
                $ps->booking_max_qty = (int) round($ps->booking_consumption * $ps->qty);
                if($b->uom == 'Gross'){
                    $ps->req_qty = number_format((float)($ps->unit_consumption * $ps->qty) / 144, 2, '.', '');
                    $ps->booking_max_qty = number_format((float)($ps->booking_consumption * $ps->qty) / 144, 2, '.', '');
                }
                if(isset($byrItems[$bd->mr_cat_item_id])){
                    $qtySeq = json_decode($byrItems[$bd->mr_cat_item_id]->qty_seg);
                    foreach ($qtySeq as $key => $value) {
                        $toQty = $value->to_qty != null?$value->to_qty:100000;
                        if ( in_array((float)$ps->req_qty, range((float)$value->form_qty,(float)$toQty)) ) {
                            $ps->unit_consumption = number_format((float)$b->consumption, 4, '.', '');
                            $ps->req_qty = round($ps->qty * $ps->unit_consumption);
                            $ps->req_qty = (float)$ps->req_qty + (float)$value->extra_qty;
                            break;
                        }
                    }
                }

                $ps->booking_qty = $bdetails ? $bdetails->qty : 0;
                $ps->booking_max_qty = $ps->req_qty;
                $ps->booking_price = $bdetails ? $bdetails->price : 0;
                $ps->price_variation = $b->total_price - ($ps->booking_price *  $ps->booking_consumption);
                $ps->total_value = number_format((float)$ps->booking_qty * $ps->booking_price, 2, '.', '');
                $ps->bk_unit_consumption = $ps->booking_consumption;
                $ps->bk_qty = $ps->booking_qty;
                $ps->booking_unit_price = $bdetails ? $bdetails->price : 0;
                $ps->bk_unit_price = $ps->booking_unit_price;
                // $ps->booking_unit_price = 0; // policy
                $ps->variation_unit_price = $b->precost_unit_price - $ps->booking_unit_price;
                $ps->total_require_value = number_format((float)$ps->booking_max_qty * $ps->booking_unit_price, 4, '.', '');
                $ps->req_value = $ps->total_value;
                $ps->booking_value = number_format((float) $ps->booking_qty * $ps->booking_unit_price, 4, '.', '');
                $ps->total_booking_price = number_format((float)$ps->booking_consumption * $ps->booking_unit_price, 4, '.', '');

                $ps->bk_value = $ps->booking_value;
                return $ps;
            })->sortBy('size_name')->values();
    }

    /*
        --Booking PI Service New One
    */
    public function piInfoById($id)
    {
        $data['type'] = 'error';
        try {
            $buyer = buyer_by_id();
            $supplier = supplier_by_id();
            $data['color'] = material_color_by_id();
            $article = article_by_id();
            $data['season'] = season_by_id();
            $data['getSize'] = size_by_id();
            $getPi = $this->bookingPiRepository->getPiMasterById($id, ['id', 'pi_no', 'mr_supplier_sup_id', 'pi_date', 'pi_category', 'ship_mode', 'total_pi_value', 'total_pi_qty', 'mr_buyer_b_id', 'unit_id', 'hs_code', 'remarks', 'booking_master_id', 'contract_id', 'last_shipment_date', 'sc_amend_id']);
            $getPi->pi_no = $getPi->pi_no.'-REVISE';
            $getPi->buyer_name = $buyer[$getPi->mr_buyer_b_id]->b_name??'';
            $getPi->supplier_name = $supplier[$getPi->mr_supplier_sup_id]->sup_name??'';
            $getPi->ref_pi_id = $getPi->id;
            $getPi->ref_pi_value = $getPi->total_pi_value;

            $data['pi'] = $getPi;
            $data['pi_details'] = $this->piDetailsByPiId($id);


            // dd($data['pi_details']);
            // $data['sales_contract'] = DB::table('cm_sales_contract')->select('id', 'lc_contract_no')->where('mr_buyer_b_id', $getPi->mr_buyer_b_id)->get();
            $data['sales_contract'] = DB::table('cm_sales_contract_amend as a')
                ->select(DB::raw('max(a.id) as sc_amend_id'), 'a.cm_sales_contract_id as id', 's.lc_contract_no')
                ->leftJoin('cm_sales_contract as s', 'a.cm_sales_contract_id', 's.id')
                ->where('s.mr_buyer_b_id', $getPi->mr_buyer_b_id)
                ->where('a.lock_status', 1)
                ->groupBy('cm_sales_contract_id')
                ->orderBy('a.id', 'desc')
                ->get();

            $request['supplier_id'] = $getPi->mr_supplier_sup_id;
            $request['buyer_id'] = $getPi->mr_buyer_b_id;
            $request['unit_id'] = $getPi->unit_id;
            $items = $this->bookingPiRepository->getOrderPoCostingList($request);
            $getItems = $this->bomItemData($items);
            $getItems = collect($getItems)->where('precost_req_qty', '>', 0);
            // dd($getItems);
            $data['bom_items'] = collect($getItems)->SortByDesc('order_delivery_date');
            $data['articles'] = collect($article)->where('mr_supplier_sup_id',$getPi->mr_supplier_sup_id)->all();
            $data['type'] = 'success';
        } catch (\Exception $e) {
            $data['message'] = $e->getMessage();
        }
        return $data;
    }

    public function piDetailsByPiId($piId)
    {
        // setup
        $item = item_by_id();
        $color = material_color_by_id();
        $size = size_by_id();
        // data load
        $details = $this->bookingPiRepository->getPiDetailsByPiId($piId);
        $ordId = collect($details)->pluck('order_id')->unique();
        $getOrder = DB::table('mr_order_entry')->whereIn('order_id', $ordId)->pluck('order_code', 'order_id');
        // check zipper exists
        $zipperItem = collect($details)->where('mr_cat_item_id', 26);
        // $getItemIds = array_unique(array_column($accItems->toArray(), 'mr_cat_item_id'));
        $zipperDetails = count($zipperItem) > 0?$this->bookingPiRepository->getZipperDetailsByPiId($piId):[];
        $zipperDetailsGroup = collect($zipperDetails)->groupBy('cm_pi_details_id', true);
        $sizeDetails = $this->bookingPiRepository->getSizeDetailsByPiId($piId);
        $sizeDetailsGroup = collect($sizeDetails)->groupBy('cm_pi_details_id', true);
        $bomCostings = DB::table('mr_order_bom_costing_booking')
        ->whereIn('id',collect($details)->pluck('mr_order_bom_costing_booking_id')->unique()->all())
        ->selectRaw("id,REPLACE(FORMAT(consumption + (consumption * (extra_percent / 100)), 4), '', '.') as consumption,precost_req_qty,precost_value")
        ->get()->keyBy('id');

        $piData = DB::table('cm_pi_details as cpd')
        ->join('cm_pi_master as cpm','cpd.pi_id','cpm.id')
        ->whereIn('cpd.mr_order_bom_costing_booking_id',collect($details)->pluck('mr_order_bom_costing_booking_id')->unique()->all())
        ->where('cpm.id','<>',$piId)
        ->selectRaw("cpm.booking_master_id,cpm.id,cpd.mr_order_bom_costing_booking_id as bom_id,cpd.order_id,cpd.bom_type,cpd.mr_cat_item_mcat_id as item_id,cpd.pi_value as value,cpm.ref_pi_id,
        CONCAT_WS('_',cpd.mr_order_bom_costing_booking_id,cpd.order_id,cpd.bom_type,cpd.mr_cat_item_mcat_id) as group_key")
        ->get();

        $regularPi = collect($piData)->whereNull('ref_pi_id');
        $revisionPi = collect($piData)->whereNotNull('ref_pi_id');
        $regularPi = collect($regularPi)->whereNotIn('id',collect($revisionPi)->pluck('ref_pi_id')->unique()->all());
        $previous_value      =  collect($regularPi)->merge($revisionPi)->groupBy('group_key')->map(function($q){
            return collect($q)->sum('value');
        });

        $itemDetail = collect($details)->map(function($q)use($sizeDetailsGroup, $zipperDetailsGroup, $item, $getOrder, $color, $size,$bomCostings,$previous_value){
            $q->item_name = $item[$q->mr_cat_item_id]->item_name;
            $q->order_code = $getOrder[$q->order_id];
            if($q->mr_cat_item_id == 26){
                $q->po_size_details = $zipperDetailsGroup[$q->id]??[];
            }else{
                $size_details = $sizeDetailsGroup[$q->id]??[];
                $q->po_size_details = collect($size_details)->map(function($s)use($color, $size){
                    $s->clr_name = $color[$s->clr_id]->clr_name??'';
                    $s->size = $size[$s->size_id]->mr_product_pallete_name??'';
                    return $s;
                });
            }
            $q->color_name = $color[$q->clr_id]->clr_name??'';
            $q->cost_consumption = isset($bomCostings[$q->mr_order_bom_costing_booking_id]) ? $bomCostings[$q->mr_order_bom_costing_booking_id]->consumption : 0;
            $q->precost_req_qty = isset($bomCostings[$q->mr_order_bom_costing_booking_id]) ? $bomCostings[$q->mr_order_bom_costing_booking_id]->precost_req_qty : 0;
            $q->precost_value = isset($bomCostings[$q->mr_order_bom_costing_booking_id]) ? $bomCostings[$q->mr_order_bom_costing_booking_id]->precost_value : 0;
            $q->previous_value = isset($previous_value[$q->mr_order_bom_costing_booking_id.'_'.$q->order_id.'_'.$q->bom_type.'_'.$q->mr_cat_item_mcat_id]) ? $previous_value[$q->mr_order_bom_costing_booking_id.'_'.$q->order_id.'_'.$q->bom_type.'_'.$q->mr_cat_item_mcat_id] : 0;
            $q->remaining_value = ($q->precost_value - $q->previous_value) > 0 ? ($q->precost_value - $q->previous_value) : 0;
            // $q->clr_name = $q->color_name;
            unset($q->currency, $q->delivery_date, $q->pi_revision_price, $q->pi_revision_value, $q->ud_status);
            return $q;
        })->sortBy('mr_cat_item_id')->keyBy('mr_order_bom_costing_booking_id')->toArray();

        return $this->itemCategoryWiseSummary($itemDetail);
    }

    public function itemCategoryWiseSummary($itemDetail)
    {
        $itemsDe['others'] = collect($itemDetail)->whereNotIn('item_name', ['Zipper', 'Hidden Zipper', 'Drawcord', 'Thread', 'D-CORE']);
        $itemsDe['total_others'] = count($itemsDe['others']);
        $itemsDe['thread'] = collect($itemDetail)->whereIn('item_name', ['Thread', 'D-CORE']);
        $itemsDe['total_thread'] = count($itemsDe['thread']);
        $itemsDe['zipper'] = collect($itemDetail)->whereIn('item_name', ['Zipper', 'Hidden Zipper', 'Drawcord']);
        $itemsDe['total_zipper'] = count($itemsDe['zipper']);
        $itemsDe['items_key'] = collect($itemDetail)->keys();
        return $itemsDe;
    }

    public function itemsBookOperation($request)
    {
        try {
            $itemDetails = json_decode(json_encode($request->items), FALSE);
            if(isset($request->old_exists_key)){
                $itemDetails = collect($itemDetails)->whereNotIn('id', $request->old_exists_key);
            }
            $itemDetails = collect($itemDetails)->sortBy('category_name');
            $getDetails = $this->makeItemPiInfo($itemDetails, $request);
            $res['new_item_keys'] = count($getDetails) > 0?array_keys($getDetails):[];
            $res['value'] = $getDetails;
            $res['type'] = 'success';
            return $res;
        } catch (\Exception $e) {
            $res['type'] = 'error';
            $res['message'] = $e->getMessage();
            return $res;
        }
    }

    public function getPOInfoData($getOrderIds)
    {
        $countries = country_by_id();

        $purchaseOrder = DB::table('mr_purchase_order')
                ->select('mr_order_entry_order_id', 'po_id', 'po_qty', 'clr_id', 'po_delivery_country', 'remarks')
                ->whereIn('mr_order_entry_order_id', $getOrderIds)
                ->get();
        $getPoIds = collect($purchaseOrder)->pluck('po_id')->unique();
        $getColor = material_color_by_id();
        $purchaseOrder = collect($purchaseOrder)->groupBy('mr_order_entry_order_id', true)->map(function ($q) use ($countries, $getColor) {
            collect($q)->map(function ($r) use ($countries, $getColor) {
                $r->po_delivery_country_name = $countries[$r->po_delivery_country]->cnt_name ?? null;
                $r->color_name = $getColor[$r->clr_id]->clr_name??'';
                $r->pc_nine = $r->color_name;
                $r->additional_color = $getColor[$r->clr_id]->clr_addt_name ?? '';
                $r->shade_id = '';
                $r->brand = '';
                return $r;
            });
            return $q;
        });
        $poSizes = DB::table('mr_po_size_qty')
            ->select('id', 'po_id', 'mr_product_size_id', 'qty')
            ->whereIn('po_id', $getPoIds)
            ->get();
        return [
            'purchase_orders' => $purchaseOrder,
            'po_sizes' => $poSizes,
        ];
    }

    public function getShadeInfoData($booking_supplier_id)
    {
        $color_shades = DB::table('thread_tex_consumption_master as bd')
            ->select('bd.clr_id', 'bd.shade_id', 'bd.type', 'bd.remarks', 'ss.shade_name')
            ->leftJoin('mr_supplier_shades as ss', 'bd.shade_id', 'ss.id')
            ->where('ss.supplier_id', $booking_supplier_id)
            ->orderBy('bd.id', 'asc')->get();

        $color_shades_texes = DB::table('thread_tex_consumption_child as bd')
            ->select('m.clr_id', 'm.shade_id', 'bd.tex_id', 'bd.consumption as unit_consumption', 'bd.brand_id as brand', 'm.type', 'm.remarks')
            ->leftJoin('thread_tex_consumption_master as m', 'bd.t_t_c_master_id', 'm.id')
            ->leftJoin('mr_supplier_shades as ss', 'm.shade_id', 'ss.id')
            ->where('ss.supplier_id', $booking_supplier_id)
            ->get();

        $common_shades_library = collect([]);
        $additional_shades_library = collect([]);
        if (!$color_shades->isEmpty()) {
            $common_shades_library = collect($color_shades)->where('type', 1)->groupBy('clr_id')->map(function ($q) {
                return collect($q)->map(function ($sd) {
                    $sd->shade_text = $sd->shade_id . '_' . str_replace(' ', '_', $sd->remarks);
                    return $sd;
                })->groupBy('shade_text')->map(function ($sd) {
                    $shade = (object)[];
                    $shade->shade_id = collect($sd)->first()->shade_id;
                    $shade->shade_name = collect($sd)->first()->shade_name;
                    $shade->remarks = collect($sd)->first()->remarks;
                    return $shade;
                })->values();
                // return collect($q)->pluck('shade_id')->unique();
            });

            $additional_shades_library = collect($color_shades)->where('type', 2)->groupBy('clr_id')->map(function ($q) {
                return collect($q)->map(function ($sd) {
                    $sd->shade_text = $sd->shade_id . '_' . str_replace(' ', '_', $sd->remarks);
                    return $sd;
                })->groupBy('shade_text')->map(function ($sd) {
                    $shade = (object)[];
                    $shade->shade_id = collect($sd)->first()->shade_id;
                    $shade->shade_name = collect($sd)->first()->shade_name;
                    $shade->remarks = collect($sd)->first()->remarks;
                    return $shade;
                })->values();
            });
        }

        return [
            'color_shades' => $color_shades,
            'color_shades_texes' => $color_shades_texes,
            'common_shades_library' => $common_shades_library,
            'additional_shades_library' => $additional_shades_library,
        ];
    }

    public function makeItemPiInfo($itemDetails, $request)
    {
        $getItemNames = collect($itemDetails)->pluck('item_name')->unique()->toArray();
        $ordIds = collect($itemDetails)->pluck('order_id')->unique();
        $stlIds = collect($itemDetails)->pluck('mr_style_stl_id')->unique();
        // PO info
        $getPoData = $this->getPOInfoData($ordIds);
        // shade info
        $getShadeInfo = [];
        if(in_array('Thread', $getItemNames) || in_array('D-CORE', $getItemNames)){
            $getShadeInfo = $this->getShadeInfoData($request->booking_supplier_id);
        }
        $styleColor = MrStyleColor::getStlClrInfo($stlIds);
        $byrItems = DB::table('mr_buyer_items')->select('item_id', 'qty_seg')->whereNotNull('qty_seg')->where('buyer_id', $request->buyer_id)->get()->keyBy('item_id');
        $libraries = merchLibraries(['material_color', 'article', 'size', 'size_measurement', 'uom']);
        $buyer_id = $request->buyer_id;
        // make item wise depends data
        $getDetails = collect($itemDetails)->map(function($q)use($libraries, $byrItems, $getPoData, $styleColor, $buyer_id){
            if ($q->uom == 'Gross') {
                $q->precost_unit_price = number_format((float)$q->precost_unit_price * 144, 4, '.', '');
                $q->precost_req_qty = number_format((float)$q->precost_req_qty / 144, 4, '.', '');
            } else if ($q->uom == 'Yard' && $buyer_id == '68') {
                $q->precost_req_qty = floor($q->precost_req_qty);
            }
            $q->buyer_id = $buyer_id;
            $q->art_id = $q->mr_article_id;
            $q->mr_cat_item_mcat_id = $q->mr_material_category_mcat_id;
            $q->description = $q->item_description;
            $q->hs_code = null;
            $q->uom_name = $q->uom;
            $q->uom = collect($libraries['uom'])->where('measurement_name', $q->uom)->pluck('id')->first();
            $q->mr_order_bom_costing_booking_id = $q->id;
            $q->req_qty = $q->precost_req_qty;
            $q->booking_qty = $q->precost_req_qty;
            $q->additional_item = '';
            $q->unit_consumption = number_format((float)($q->consumption + $q->extra_qty), 4, '.', '');
            $q->bk_consumption = $q->unit_consumption;
            $q->bk_unit_price = $q->precost_unit_price;
            $q->pi_unit_price = $q->precost_unit_price;
            $q->bk_value = $q->precost_value;
            $q->pi_value = $q->precost_value;
            $q->buyer_items = $byrItems[$q->mr_cat_item_id]??[];
            $q->increase_status = isset($byrItems[$q->mr_cat_item_id]) ? 1 : 0;
            $stl_id = $q->mr_style_stl_id;
            unset($q->id, $q->mr_style_stl_id, $q->mr_article_id, $q->extra_percent, $q->precost_fob, $q->precost_lc, $precost_freight, $q->precost_req_qty, $precost_unit_price, $precost_value, $q->po_no, $q->sl, $q->stl_bom_id, $q->pertotal, $q->garment_size, $q->booking_status, $q->greige_booking_status, $q->booking_ref_id, $q->order_delivery_date, $q->order_type, $q->sales_contract_id, $q->order_type_data, $q->stl_no, $q->stl_product_name, $q->lc_contract_no, $q->extra_qty, $q->total_price, $q->mr_material_category_mcat_id);
            $q->po_size_details = [];
            if(in_array($q->item_name, ['Zipper', 'Hidden Zipper', 'Drawcord', 'Thread', 'D-CORE'])){
                // not complete
                return [];
            }else{
                if($q->depends_on > 0){
                    $getPo = $getPoData['purchase_orders'][$q->order_id] ?? [];
                    $q->po_status = 'yes';
                    if(count($getPo) == 0){
                        $q->po_status = 'no';
                        $getPo = isset($styleColor[$stl_id])?$this->makePoColor($styleColor[$stl_id], $libraries['material_color'], $q->order_id):[];
                    }
                    if(count($getPo) > 0){
                        $q->po_size_details = $this->makePoWiseItems($q, $getPo, $getPoData['po_sizes'], $libraries);
                    }
                }
            }
            return $q;
        })->keyBy('mr_order_bom_costing_booking_id')->toArray();

        return $getDetails;
    }

    public function makePoWiseItems($q, $orderPo, $poSizes, $libraries)
    {
        $getSize = $libraries['size'];
        $poSize = [];
        $poSizeData = [];
        $size_measurements = $libraries['size_measurement'];
        if (in_array($q->depends_on, [2, 3, 5, 6])) {
            $poId = array_column($orderPo->toArray(), 'po_id');
            $poSizeData = collect($poSizes)->whereIn('po_id', $poId)->map(function ($pza) use ($q, $getSize) {
                $pza->size_name = $q->depends_on == 6 ? explode('x', $getSize[$pza->mr_product_size_id]->mr_product_pallete_name)[0] : $getSize[$pza->mr_product_size_id]->mr_product_pallete_name;
                return $pza;
            });
            if ($q->depends_on == 2 || $q->depends_on == 6) {
                return $this->makePoSizeWiseItems($poSizeData, $q, $size_measurements);
            }
        }
        if ($q->depends_on == '4') {
            $orderPo = collect($orderPo)->groupBy('po_delivery_country_name', true);
        } elseif ($q->depends_on == '5') {
            $orderPo = collect($orderPo)->groupBy('po_id', true);
        } else {
            $orderPo = collect($orderPo)->groupBy('color_name', true);
        }
        // dd($q, $orderPo);
        $data = collect($orderPo)->map(function($c_info)use($q, $poSizeData, $size_measurements){
            $info = array_values($c_info->toArray())[0];
            $po_ids = collect($c_info)->pluck('po_id');
            // dd($info);
            $cs = (object)[];
            if ($q->depends_on == 3) {
                $getPoSized = $poSizeData->whereIn('po_id', $po_ids);
                return $this->makePoSizeWiseItems($getPoSized, $q, $size_measurements, $info);

            } elseif ($q->depends_on == 5) {
                $getPoSized = $poSizeData->whereIn('po_id', $po_ids);
                return $this->makePoSizeIndviPo($getPoSized, $q, $size_measurements, $info);
            }

            $cs->garment_qty = collect($c_info)->sum('po_qty');
            if ($q->uom_name == 'Gross') {
                $cs->req_qty = number_format((float)($cs->garment_qty * $q->unit_consumption) / 144, 2, '.', '');
            } else if ($q->uom == 'Yard' && $q->buyer_id == '68') {
                $cs->req_qty = floor($cs->garment_qty * $q->unit_consumption);
            } else {
                $cs->req_qty = round($cs->garment_qty * $q->unit_consumption);
            }
            $q->precost_value = number_format((float)$cs->req_qty * $q->precost_unit_price, 2, '.', '');
            $cs->bk_qty = $cs->req_qty;
            $cs->bk_unit_consumption = $q->unit_consumption;
            $cs->bk_unit_price = $q->precost_unit_price;
            $cs->bk_value = $q->precost_value;
            $cs->clr_id = $info->clr_id;
            $cs->clr_name = $info->color_name;
            $cs->country_id = $info->po_delivery_country;
            $cs->country_name = $info->po_delivery_country_name;
            $cs->pc_nine = $info->color_name;
            $cs->pi_price = $q->precost_unit_price;
            $cs->pi_qty = $cs->req_qty;
            $cs->pi_unit_consumption = $q->unit_consumption;
            $cs->pi_value = $q->precost_value;
            $cs->po_id = $info->po_id;
            return $cs;
        });
        return $data;
    }

    public function makePoColor($getPo, $getColor, $ordId)
    {
        return collect($getPo)->map(function ($op) use ($getColor, $ordId) {
            $op->mr_order_entry_order_id = $ordId;
            $op->po_id = null;
            $op->po_qty = 0;
            $op->remarks = null;
            $op->color_name = $getColor[$op->clr_id]->clr_name??'';
            $op->pc_nine = $op->color_name;
            $op->additional_color = $getColor[$op->clr_id]->clr_addt_name ?? '';
            $op->shade_id = '';
            $op->brand = '';
            $op->po_delivery_country = '';
            $op->po_delivery_country_name = '';
            return $op;
        });

    }

    public function makePoSizeWiseItems($poSizeData, $bd, $size_measurements, $c_info=null)
    {
        return collect($poSizeData)->groupBy('size_name', true)
            ->map(function ($s_info, $k) use ($bd, $size_measurements, $c_info) {
                $info = array_values($s_info->toArray())[0];
                $ps = (object)[];
                if($c_info != null){
                    $ps->clr_id = $c_info->clr_id;
                    $ps->clr_name = $c_info->color_name;
                }
                $ps->size = $info->size_name;
                $ps->size_name = $info->size_name;
                $ps->size_id = $info->mr_product_size_id;
                $ps->po_id = $info->po_id;
                $ps->garment_qty = collect($s_info)->sum('qty');
                $ps->req_qty = round($ps->garment_qty * $bd->unit_consumption);
                if ($bd->uom_name == 'Gross') {
                    $ps->req_qty = number_format((float)($bd->unit_consumption * $ps->garment_qty) / 144, 2, '.', '');
                }
                if ($bd->increase_status == 1) {
                    $qtySeq = json_decode($bd->buyer_items->qty_seg);
                    foreach ($qtySeq as $key => $value) {
                        $toQty = $value->to_qty != null ? $value->to_qty : 100000;
                        if (in_array((float)$ps->req_qty, range((float)$value->form_qty, (float)$toQty))) {
                            $ps->unit_consumption = number_format((float)$bd->consumption, 4, '.', '');
                            $ps->req_qty = round($ps->garment_qty * $ps->unit_consumption);
                            $ps->req_qty = (float)$ps->req_qty + (float)$value->extra_qty;
                            break;
                        }
                    }
                }
                $bd->precost_value = number_format((float)$ps->req_qty * $bd->precost_unit_price, 2, '.', '');
                $ps->bk_qty = $ps->req_qty;
                $ps->bk_unit_consumption = $bd->unit_consumption;
                $ps->bk_unit_price = $bd->precost_unit_price;
                $ps->bk_value = $bd->precost_value;
                $ps->pi_price = $bd->precost_unit_price;
                $ps->pi_qty = $ps->req_qty;
                $ps->pi_unit_consumption = $bd->unit_consumption;
                $ps->pi_value = $bd->precost_value;
                return $ps;
            })->sortBy('size_name')->values();

    }

    public function makePoSizeIndviPo($poSizeData, $bd, $size_measurements, $c_info=null)
    {
        return collect($poSizeData)->map(function ($ps, $k) use ($bd, $size_measurements, $c_info) {
            $ps->req_qty = round($ps->qty * $bd->unit_consumption);
            if($c_info != null){
                $ps->clr_id = $c_info->clr_id;
                $ps->clr_name = $c_info->color_name;
            }
            if ($b->uom == 'Gross') {
                $ps->req_qty = number_format((float)($bd->unit_consumption * $ps->qty) / 144, 2, '.', '');
            }
            if ($bd->increase_status == 1) {
                $qtySeq = json_decode($bd->buyer_items->qty_seg);
                foreach ($qtySeq as $key => $value) {
                    $toQty = $value->to_qty != null ? $value->to_qty : 100000;
                    if (in_array((float)$ps->req_qty, range((float)$value->form_qty, (float)$toQty))) {
                        $ps->unit_consumption = number_format((float)$bd->consumption, 4, '.', '');
                        $ps->req_qty = round($ps->garment_qty * $ps->unit_consumption);
                        $ps->req_qty = (float)$ps->req_qty + (float)$value->extra_qty;
                        break;
                    }
                }
            }

            $bd->precost_value = number_format((float)$ps->req_qty * $bd->precost_unit_price, 2, '.', '');
            $ps->bk_qty = $ps->req_qty;
            $ps->bk_unit_consumption = $bd->unit_consumption;
            $ps->bk_unit_price = $bd->precost_unit_price;
            $ps->bk_value = $bd->precost_value;
            $ps->pi_price = $bd->precost_unit_price;
            $ps->pi_qty = $ps->req_qty;
            $ps->pi_unit_consumption = $bd->unit_consumption;
            $ps->pi_value = $bd->precost_value;
            return $ps;
        })->sortBy('size_name')->values();

    }

    // store
    public function piReviseCommonStoreProcess($request)
    {
        $data['type'] = 'error';
        DB::beginTransaction();
        try {
            $res = json_decode($request->res);

            $pi = $res->pi;
            $pi_details = $res->pi_details;
            if(isset($pi->pi_no)){
                $pi->pi_no = trim($pi->pi_no);
            }

            $randOrder = date('dh').rand(0, 1000);
            $bookingInfo = [
                'mr_booking_id' => $randOrder . $pi->mr_supplier_sup_id,
                'mr_buyer_b_id' => $pi->mr_buyer_b_id,
                'unit_id' => $pi->unit_id,
                'mr_supplier_sup_id' => $pi->mr_supplier_sup_id,
                'booking_supplier_id' => $pi->mr_supplier_sup_id,
                'delivery_date' => $pi->pi_date,
                'remarks' => $pi->remarks,
                'total_booking_qty' => $res->qty,
                'total_booking_value' => $res->value,
                'created_by' => auth()->user()->id,
                'status' => 1,
                'ref_id' => $pi->booking_master_id
            ];
            $bookingId = $this->bookingPiRepository->storeBookingMaster($bookingInfo);
            // pi
            $scAmendId = $this->bookingPiRepository->scIdByLockAmendId($pi->contract_id);
            if($scAmendId == null){
                $result['message'][] = "This Sales Contract Amend not found!";
                return response()->json($result);
            }
            $pi_master = collect($pi)->only([
                'pi_no', 'mr_supplier_sup_id', 'pi_date', 'pi_category', 'ship_mode', 'mr_buyer_b_id', 'unit_id', 'hs_code',
                 'remarks', 'contract_id', 'last_shipment_date', 'ref_pi_id', 'ref_pi_value','cancel_status'
            ])->merge([
                'total_pi_qty' => $res->qty,
                'total_pi_value' => $res->value,
                "booking_master_id" => $bookingId,
                'booking_sup_id' => $pi->mr_supplier_sup_id,
                "pi_status" => "Active",
                "sc_amend_id" => $scAmendId,
                'cancel_status' => isset($res->cancel_status) ? $res->cancel_status : 0,
                'created_by'=>auth()->user()->id])->all();

            $bookingCode = $randOrder . $pi->mr_supplier_sup_id;
            // process pi master
            $pi_master_id = $this->bookingPiRepository->storePiMaster($pi_master);
            /*if(isset($input->block_pi_id)){
                DB::table('cm_pi_master')->where('id', $input->block_pi_id)->update([
                    'block_remaining_value' => $input->block_remaining_value
                ]);
            }*/
            // file upload
            if ($request->hasFile("files")) {
                $filePath = $this->fileProcess($request->file('files'));
                $this->bookingPiRepository->piFileSore($pi_master_id, $filePath, 'PI');
            }
            $contractId = '';

            foreach($pi_details as $details){
                if($details->pi_qty > 0){
                    if($contractId != ''){
                        $contractId = $details->sales_contract_id??$details->contract_id;
                    }
                    $booking_status = $details->req_qty <= $details->pi_qty ? 1 : 2;
                    $id = DB::table('mr_booking')
                    ->insertGetId([
                        'mr_booking_id' => $bookingCode,
                        'mr_order_bom_costing_booking_id' => $details->mr_order_bom_costing_booking_id,
                        'mr_cat_item_id' => $details->mr_cat_item_id,
                        'mr_cat_item_mcat_id' => $details->mr_cat_item_mcat_id,
                        'mr_material_color_id' => $details->clr_id,
                        'size' => $details->size,
                        'qty' => $details->garments_qty,
                        'req_qty' => $details->req_qty,
                        'booking_qty' => $details->booking_qty,
                        'booking_value' => $details->bk_value,
                        'booking_consumption' => $details->bk_consumption,
                        'booking_unit_price' => $details->bk_unit_price,
                        'mr_supplier_sup_id' => $details->mr_supplier_sup_id,
                        'delivery_date' => $pi->pi_date,
                        'order_id' => $details->order_id,
                        'art_id' => $details->art_id,
                        'created_by' => auth()->user()->id,
                        'description' => $details->description,
                        'depends_on'=>$details->depends_on,
                        'booking_status' => $booking_status
                    ]);
                    $pi_details_id = DB::table('cm_pi_details')->insertGetId([
                        'pi_id'=>$pi_master_id,
                        'booking_id'=>$id,
                        'hs_code'=>$details->hs_code,
                        'order_id'=>$details->order_id,
                        'mr_supplier_sup_id'=>$details->mr_supplier_sup_id,
                        'mr_order_bom_costing_booking_id'=>$details->mr_order_bom_costing_booking_id,
                        'mr_cat_item_mcat_id'=>$details->mr_cat_item_mcat_id,
                        'mr_cat_item_id'=>$details->mr_cat_item_id,
                        'depends_on'=>$details->depends_on,
                        'clr_id'=> $details->clr_id,
                        'art_id'=>$details->art_id,
                        'size'=>$details->size,
                        'consumption'=>$details->consumption,
                        'bk_consumption'=>$details->bk_consumption,
                        'uom'=>$details->uom,
                        'req_qty'=>$details->req_qty,
                        'booking_qty'=>$details->booking_qty,
                        'delivery_date'=>$pi->pi_date,
                        'pi_qty'=> $details->pi_qty,
                        'pi_unit_price'=> $details->pi_unit_price,
                        'bk_unit_price'=> $details->bk_unit_price,
                        'bk_value'=> $details->bk_value,
                        'pi_value'=> $details->pi_value,
                        'garments_qty' => $details->garments_qty,
                        'contract_id' => $contractId,
                        'sc_amend_id' => $details->sc_amend_id,
                        'description' => $details->description
                    ]);

                    DB::table('mr_order_bom_costing_booking')->where('id',$details->mr_order_bom_costing_booking_id)->update(['booking_status' => $booking_status, 'booking_ref_id'=>$bookingId]);

                    if($details->depends_on == '1'){
                        foreach ($details->po_size_details as $key => $po) {
                            if($po->pi_qty > 0){
                                $poids[] = $po->po_id;
                                DB::table('mr_booking_details')
                                ->insert([
                                    'booking_id' => $id,
                                    'po_id' => $po->po_id,
                                    'crl_id' => $po->clr_id,
                                    'art_id' => isset($po->art_id) ? $po->art_id : null,
                                    'unit_consumption' => $po->bk_unit_consumption,
                                    'qty' => $po->bk_qty,
                                    'garment_qty' => $po->garment_qty,
                                    'price' => $po->bk_unit_price
                                ]);

                                DB::table('cm_pi_size_details')
                                ->insert([
                                    'cm_pi_master_id'=>$pi_master_id,
                                    'cm_pi_details_id'=>$pi_details_id,
                                    'garment_qty' => $po->garment_qty,
                                    'po_id' => $po->po_id,
                                    'clr_id' => $po->clr_id,
                                    'art_id' => isset($po->art_id) ? $po->art_id : null,
                                    'bk_unit_consumption' => $po->bk_unit_consumption,
                                    'pi_unit_consumption' => $po->pi_unit_consumption,
                                    'bk_unit_price' =>  $po->bk_unit_price,
                                    'pi_price' =>  $po->pi_price,
                                    'bk_qty' => $po->bk_qty,
                                    'pi_qty' => $po->pi_qty,
                                    'bk_value' => number_format($po->bk_value,2,'.',''),
                                    'pi_value' => number_format($po->pi_value,2,'.',''),
                                    'created_at' => date('Y-m-d H:i:s'),
                                ]);
                            }

                        }
                    }else if($details->depends_on == '2' || $details->depends_on == '6'){
                        foreach ($details->po_size_details as $key => $po) {
                            if($po->pi_qty > 0){
                                $poids[] = $po->po_id;
                                DB::table('mr_booking_details')
                                ->insert([
                                    'booking_id' => $id,
                                    'po_id' => $po->po_id,
                                    'size_id' => $po->size_id,
                                    'crl_id' => $po->clr_id??null,
                                    'unit_consumption' => $po->bk_unit_consumption,
                                    'qty' => $po->bk_qty,
                                    'garment_qty' => $po->garment_qty,
                                    'price' => $po->bk_unit_price
                                ]);
                                DB::table('cm_pi_size_details')
                                ->insert([
                                    'cm_pi_master_id'=>$pi_master_id,
                                    'cm_pi_details_id'=>$pi_details_id,
                                    'garment_qty' => $po->garment_qty,
                                    'po_id' => $po->po_id,
                                    'size_id' => $po->size_id,
                                    'clr_id' => $po->clr_id??null,
                                    'bk_unit_consumption' => $po->bk_unit_consumption,
                                    'pi_unit_consumption' => $po->pi_unit_consumption,
                                    'bk_unit_price' =>  $po->bk_unit_price,
                                    'pi_price' =>  $po->pi_price,
                                    'bk_qty' => $po->bk_qty,
                                    'pi_qty' => $po->pi_qty,
                                    'bk_value' => number_format($po->bk_value,2,'.',''),
                                    'pi_value' => number_format($po->pi_value,2,'.',''),
                                    'created_at' => date('Y-m-d H:i:s'),
                                ]);
                            }
                        }
                    }else if($details->depends_on == '3'){
                        foreach ($details->po_size_details as $key => $po) {
                            foreach ($po as $key => $value) {
                                if(!empty($value->pi_qty))
                                {
                                    $poids[] = $value->po_id;
                                    DB::table('mr_booking_details')
                                    ->insert([
                                        'booking_id' => $id,
                                        'po_id' => $value->po_id,
                                        'crl_id' => $value->clr_id,
                                        'size_id' => $value->size_id,
                                        'unit_consumption' => $value->bk_unit_consumption,
                                        'qty' => $value->bk_qty,
                                        'garment_qty' => $value->garment_qty,
                                        'price' => $value->bk_unit_price
                                    ]);
                                    DB::table('cm_pi_size_details')
                                    ->insert([
                                        'cm_pi_master_id'=>$pi_master_id,
                                        'cm_pi_details_id'=>$pi_details_id,
                                        'garment_qty' => $value->garment_qty,
                                        'po_id' => $value->po_id,
                                        'clr_id' => $value->clr_id,
                                        'size_id' => $value->size_id,
                                        'bk_unit_consumption' => $value->bk_unit_consumption,
                                        'pi_unit_consumption' => $value->pi_unit_consumption,
                                        'bk_unit_price' =>  $value->bk_unit_price,
                                        'pi_price' =>  $value->pi_price,
                                        'bk_qty' => $value->bk_qty,
                                        'pi_qty' => $value->pi_qty,
                                        'bk_value' => number_format($value->bk_value,2,'.',''),
                                        'pi_value' => number_format($value->pi_value,2,'.',''),
                                        'created_at' => date('Y-m-d H:i:s'),
                                    ]);
                                }
                            }

                        }
                    }
                }else{
                    //
                }
            }

            // purchase order lock
            if(isset($poids) && count(array_filter($poids)) > 0){
                $poids = array_filter(array_unique($poids));
                DB::table('mr_purchase_order')->whereIn('po_id',$poids)->update(['po_status'=>1, 'lock_status'=>1]);
            }

            DB::commit();
            $data['type'] = 'success';
            $data['message'][] = 'Successfully Created';
            $data['url'] = url("merch/proforma_invoice");
            return response($data);
        } catch (\Exception $e) {
            DB::rollback();
            $data['message'][] = $e->getMessage();
            return response($data);
        }
    }

}
