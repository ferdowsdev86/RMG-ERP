<?php

namespace App\Repository\Merch;

use Illuminate\Support\Collection;
use DB;

class BookingRepository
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
}
