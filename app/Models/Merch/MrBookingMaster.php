<?php

namespace App\Models\Merch;

use App\Models\Merch\MrBooking;
use Illuminate\Database\Eloquent\Model;

class MrBookingMaster extends Model
{
	protected $table = 'mr_booking_masters';
	protected $primaryKey = 'id';
    protected $guarded = [];

    protected $dates = [
        'created_at', 'updated_at'
    ];

    public function bookings()
    {
        return $this->hasMany(MrBooking::class,'mr_booking_id','mr_booking_id');
    }


}
