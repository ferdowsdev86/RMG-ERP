<?php

namespace App\Models\Merch;

use App\Models\Merch\MrBookingDetail;
use App\Models\Merch\MrBookingMaster;
use Illuminate\Database\Eloquent\Model;

class MrBooking extends Model
{
	protected $table = 'mr_booking';
	protected $primaryKey = 'id';
    protected $guarded = [];

    protected $dates = [
        'created_at', 'updated_at'
    ];

    public function booking_master()
    {
        return $this->belongsTo(MrBookingMaster::class,'mr_booking_id','mr_booking_id');
    }

    public function booking_details()
    {
        return $this->hasMany(MrBookingDetail::class,'booking_id','id');
    }
}
