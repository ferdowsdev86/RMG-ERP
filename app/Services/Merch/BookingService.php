<?php

namespace App\Services\Merch;

use App\Repository\Merch\BookingRepository;
use DB, Validator;
use Illuminate\Support\Facades\Cache;

class BookingService
{
    protected $bookingRepository;
    public function __construct(BookingRepository $bookingRepository)
    {
        $this->bookingRepository = $bookingRepository;
    }

    public function bookingInfo($request)
    {
        $data['type'] = 'error';
        $data['booking'] = '';
        $buyer = buyer_by_id();
        $supplier = supplier_by_id();
        $item = item_by_id();
        $color = material_color_by_id();
        $article = article_by_id();
        try {
            if($request->type == 'no'){
                $id = trim($request->booking_no);
                $booking = $this->bookingRepository->bookingIdWiseMasterInfo($id);
                $details = $this->bookingRepository->bookingIdWiseDetailsInfo($id);
                if($booking != null && count($details) > 0){
                    $booking->buyer_name = $buyer[$booking->mr_buyer_b_id]->b_name??'';
                    $booking->supplier_name = $supplier[$booking->mr_supplier_sup_id]->sup_name??'';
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
                        $q->item_group = $q->mr_cat_item_id.'-'.$article.'-'.$color.'-'.$size.'-'.$tex_count;
                        $extraQty = ($q->consumption * $q->extra_percent)/100;
                        $q->extra_qty = number_format((float)$extraQty, 4, '.', '');
                        $q->unit_consumption = number_format((float)$q->extra_qty + $q->consumption, 4, '.', '');
                        unset($q->created_at, $q->updated_at, $q->created_by, $q->updated_by);
                        return $q;
                    });
                    
                    $detailsCatGroup = collect($details)->groupBy('category_name', true)
                        ->map(function($q){
                            return collect($q)->groupBy('item_group', true)->map(function($s){
                                $b = (object)[];
                                $x = array_values($s->toArray());
                                $b = clone $x[0];
                                $b->pi_price = 0;
                                $b->pi_value = 0;
                                $b->pi_qty = $s->sum('booking_qty');
                                unset($b->item_group);
                                $b->details = $s;
                                return $b;
                            });
                        });
                    $data['details'] = $detailsCatGroup;
                    $data['booking'] = $booking;
                }
                
            }
            $data['type'] = 'success';
            // dd($data);
            return $data;
        } catch (\Exception $e) {
            $data['message'] = $e->getMessage();
            return $data;
        }
    }
}