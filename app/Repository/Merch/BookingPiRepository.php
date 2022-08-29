<?php

namespace App\Repository\Merch;

use App\Models\Commercial\CmPiMaster;
use DB;
use Illuminate\Support\Collection;

class BookingPiRepository
{
    
    public function bookingIdWiseMasterInfo($id)
    {
        return DB::table('mr_booking_masters AS b')
            ->where('b.mr_booking_id', $id)
            ->first();
    }

    public function bookingIdWiseDetailsInfo($id)
    {
        $mr_bookings =  DB::table('mr_booking AS b')
            ->where('b.mr_booking_id', $id)
            ->orderBy('b.mr_cat_item_mcat_id', 'asc')
            ->get();
        $booking_data = collect([]);
        if(!$mr_bookings->isEmpty())
        {
            $mr_bookings = collect($mr_bookings)->groupBy('booking_type')->map(function($q){
                return $q->pluck('mr_order_bom_costing_booking_id')->all();
            });
            $po_costing = collect([]);
            $order_costing = collect([]);
            if(isset($mr_bookings['order_costing']))
            {
                $order_costing = DB::table('mr_booking AS b')
                ->select('b.*', 'c.uom', 'c.tex_count AS texcount', 'c.precost_unit_price', 'c.item_description', 'c.consumption', 'c.extra_percent')
                ->leftJoin('mr_order_bom_costing_booking as c', 'b.mr_order_bom_costing_booking_id', 'c.id')
                ->where('b.mr_booking_id', $id)
                ->whereIn('mr_order_bom_costing_booking_id',$mr_bookings['order_costing'])
                ->orderBy('b.mr_cat_item_mcat_id', 'asc')
                ->get();
            }
            if(isset($mr_bookings['po_costing']))
            {
                $order_costing = DB::table('mr_booking AS b')
                ->select('b.*', 'c.uom', 'c.tex_count AS texcount', 'c.precost_unit_price', 'c.item_description', 'c.consumption', 'c.extra_percent')
                ->leftJoin('mr_po_bom_costing_booking as c', 'b.mr_order_bom_costing_booking_id', 'c.id')
                ->where('b.mr_booking_id', $id)
                ->whereIn('mr_order_bom_costing_booking_id',$mr_bookings['po_costing'])
                ->orderBy('b.mr_cat_item_mcat_id', 'asc')
                ->get();
            }
            
            $booking_data = $po_costing->merge($order_costing);
        }
        // dd($booking_data);
        return $booking_data;
            // ->leftJoin('users as U', function() {})
            // ->whereRaw(
            //     '(
            //         CASE 
            //             WHEN cf.friend_to = ' . auth()->user()->id . ' THEN cf.friend_from = U.id
            //             WHEN cf.friend_from = ' . auth()->user()->id . ' THEN cf.friend_to = U.id  
            //         END
            //     )'
            // )
            // ->select('b.*', 'c.uom', 'c.tex_count AS texcount', 'c.precost_unit_price', 'c.item_description', 'c.consumption', 'c.extra_percent')
            // ->leftJoin('mr_order_bom_costing_booking as c', 'b.mr_order_bom_costing_booking_id', 'c.id')
            // ->where('b.mr_booking_id', $id)
            // ->orderBy('b.mr_cat_item_mcat_id', 'asc')
            // ->get();
    }

    public function getBookingInfoFilter($value)
    {
        return DB::table('mr_booking_masters AS b')
            ->where('unit_id', $value['unit_id'])
            ->where('mr_buyer_b_id', $value['buyer_id'])
            ->where('mr_supplier_sup_id', $value['supplier_id'])
            ->get()
            ->toArray();
    }

    public function bookingMultiIdsWiseDetailsInfo($ids)
    {
        return DB::table('mr_booking AS b')
            ->select('b.*', 'c.uom', 'c.tex_count AS texcount', 'c.precost_unit_price', 'c.item_description', 'c.consumption', 'c.extra_percent', 'o.order_code', 'o.mr_season_se_id')
            ->leftJoin('mr_order_bom_costing_booking as c', 'b.mr_order_bom_costing_booking_id', 'c.id')
            ->leftJoin('mr_order_entry as o', 'b.order_id', 'o.order_id')
            ->whereIn('b.mr_booking_id', $ids)
            ->orderBy('b.mr_cat_item_mcat_id', 'asc')
            ->get();
    }

    public function bookingMultiIdsWisePiDetailsInfo($bookIds)
    {
        return DB::table('cm_pi_details')
            ->whereIn('booking_id', $bookIds)
            ->get();
    }

    public function bookingIdWisePiDetailsInfo($bookId)
    {
        return DB::table('cm_pi_details')
            ->where('booking_id', $bookId)
            ->get();
    }

    public function storePiMaster($value)
    {
        $id = CmPiMaster::insertGetId($value);
        return $id;
    }

    public function piFileSore($id, $file, $type)
    {
        DB::table('mr_file')
        ->insert([
            'subject_id'=>$id,
            'subject_type' => $type,
            'file'=>$file,
        ]);
    }

    public function getOrderCostingList($input)
    {
        return DB::table('mr_order_bom_costing_booking AS c')
            ->select('c.*', 'o.order_code', 'o.mr_season_se_id',DB::raw("'order_costing' as booking_type"))
            ->join('mr_order_entry as o', 'c.order_id', 'o.order_id')
            ->where('o.unit_id', $input['unit_id'])
            ->where('o.mr_buyer_b_id', $input['buyer_id'])
            ->where('c.mr_supplier_sup_id', $input['supplier_id'])
            ->where('c.booking_status','<>', 1)
            ->where('c.mr_material_category_mcat_id',1)
            ->orderBy('c.mr_material_category_mcat_id', 'asc')
            ->get();
    }

    public function getOrderList($input)
    {
        $po_wise_orders = DB::table('mr_po_bom_costing_booking AS c')
        ->select('c.*', 'o.order_code', 'o.mr_season_se_id',DB::raw("'po_costing' as booking_type"))
        ->join('mr_order_entry as o', 'c.order_id', 'o.order_id')
        ->where('o.unit_id', $input['unit_id'])
        ->where('o.mr_buyer_b_id', $input['buyer_id'])
        ->where('c.mr_supplier_sup_id', $input['supplier_id'])
        ->where('c.booking_status','<>', 1)
        ->groupBy('c.order_id', 'c.mr_material_category_mcat_id', 'c.mr_article_id')
        ->orderBy('c.mr_material_category_mcat_id', 'asc')
        ->get();
        

        $order_ids = collect($po_wise_orders)->pluck('order_id')->all();

        $orders = DB::table('mr_order_bom_costing_booking AS c')
        ->select('c.*', 'o.order_code', 'o.mr_season_se_id',DB::raw("'order_costing' as booking_type"))
        ->join('mr_order_entry as o', 'c.order_id', 'o.order_id')
        ->where('o.unit_id', $input['unit_id'])
        ->where('o.mr_buyer_b_id', $input['buyer_id'])
        ->where('c.mr_supplier_sup_id', $input['supplier_id'])
        ->where('c.booking_status','<>', 1)
        ->where('c.mr_material_category_mcat_id',1)
        ->whereNotIn('c.order_id',$order_ids)
        ->orderBy('c.mr_material_category_mcat_id', 'asc')
        ->get();

        

        $items = collect($po_wise_orders)->merge($orders)->sortBy('mr_material_category_mcat_id');
       
        return $po_wise_orders;
    }

    public function getPoWiseOrderList($input) //Arman
    {
        
        $po_wise_orders = DB::table('mr_po_bom_costing_booking AS c')
        ->select('c.*', 'o.order_code', 'o.mr_season_se_id',DB::raw("'po_costing' as booking_type"))
        ->join('mr_order_entry as o', 'c.order_id', 'o.order_id')
        ->where('o.unit_id', $input['unit_id'])
        ->where('o.mr_buyer_b_id', $input['buyer_id'])
        ->where('c.mr_supplier_sup_id', $input['supplier_id'])
        ->where('c.booking_status','<>', 1)
        ->where('c.precost_req_qty','>', 0)
        ->groupBy('c.order_id', 'c.mr_material_category_mcat_id', 'c.mr_article_id')
        ->orderBy('c.mr_material_category_mcat_id', 'asc')
        ->get();
        // dd($po_wise_orders);
        return $po_wise_orders;
    }
}
