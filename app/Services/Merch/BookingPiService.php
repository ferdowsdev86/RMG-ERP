<?php

namespace App\Services\Merch;

use App\Repository\Merch\BookingPiRepository;
use DB, Validator;
use Illuminate\Support\Facades\Cache;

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
            if($item_name == 'Zipper' || $item_name == 'Hidden Zipper')
            {
                $data['booking_details'] = $this->zipperBookingDetails($details[0]->id);
            }elseif ($item_name == 'Thread') {

            }
            $data['item_name'] = $item_name;
            $data['item_currency'] = $item_currency;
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

            $itemDetail = $input->pi_details;
            $input->unit_id = $input->fields->unit_id;
            $input->mr_buyer_b_id = $input->fields->buyer_id;
            $input->mr_supplier_sup_id = $input->fields->supplier_id;
            $input->pi_status = 'Active';
            $input->created_by = auth()->user()->id;
            unset($input->pi_details, $input->fields);

            // process pi master
            $id = $this->bookingPiRepository->storePiMaster((array)$input);
            // file upload
            if ($request->hasFile("files")) {
                $filePath = $this->fileProcess($request->file('files'));
                $this->bookingPiRepository->piFileSore($id, $filePath, 'PI');
            }
            // details
            // dd($itemDetail);
            foreach ($itemDetail as $cat => $itemBoms) {

                foreach ($itemBoms as $catename => $items) {
                    DB::table('mr_booking_masters')->where('mr_booking_id',$items->mr_booking_id)->update(['status' => 1]);
                    if($items->pi_price > 0){

                        foreach ($items->details as $key => $item) {
                            DB::table('cm_pi_details')->insert([
                                'pi_id'=>$id,
                                'booking_id'=>$item->id,
                                'order_id'=>$item->order_id,
                                'mr_supplier_sup_id'=>$item->mr_supplier_sup_id,
                                'mr_order_bom_costing_booking_id'=>$item->mr_order_bom_costing_booking_id,
                                'mr_cat_item_mcat_id'=>$item->mr_cat_item_mcat_id,
                                'mr_cat_item_id'=>$item->mr_cat_item_id,
                                'clr_id'=>$item->mr_material_color_id,
                                'art_id'=>$item->art_id,
                                'size'=>$item->size,
                                'consumption'=>$item->consumption,
                                'uom'=>$item->uom,
                                'req_qty'=>$item->req_qty,
                                'booking_qty'=>$item->booking_qty,
                                'currency'=>$item->currency,
                                'delivery_date'=>$item->delivery_date,
                                'pi_qty'=>$item->booking_qty,
                                'pi_unit_price'=>$items->pi_price,
                                'pi_value'=>($item->booking_qty * $items->pi_price)
                            ]);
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

    public function fileProcess($file)
    {
        $extension = $file->getClientOriginalExtension();
        $filename = uniqid() .'-'. $file->getClientOriginalName();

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
        return collect($items)->map(function($q)use($supplier, $item, $color, $article, $season){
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
            unset($q->created_at, $q->updated_at, $q->created_by, $q->updated_by, $q->mr_composition_id, $q->mr_construction_id, $q->bom_term, $q->tex_count);
            return $q;
        })->filter();
    }
}
