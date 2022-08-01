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
            ->where('b.mr_booking_id', $id)
            ->get();
    }
}
