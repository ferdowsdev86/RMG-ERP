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
        return DB::table('mr_booking AS b')
            ->select('b.*', 'c.uom', 'c.tex_count AS texcount', 'c.precost_unit_price', 'c.item_description', 'c.consumption', 'c.extra_percent')
            ->leftJoin('mr_order_bom_costing_booking as c', 'b.mr_order_bom_costing_booking_id', 'c.id')
            ->where('b.mr_booking_id', $id)
            ->orderBy('b.mr_cat_item_mcat_id', 'asc')
            ->get();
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
}
