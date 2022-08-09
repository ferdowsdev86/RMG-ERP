<?php

namespace App\Models\Commercial\Export;

use Illuminate\Database\Eloquent\Model;


class VesselBooking extends Model
{
	protected $table = 'mbmcomm.cm_vessel_bookings';
	protected $primaryKey = 'id';
    protected $guarded = [];

    protected $dates = [
        'created_at', 'updated_at'
    ];

    public function vessel_booking_details(){
        return $this->hasMany(VesselBookingDetails::class,'vessel_id','id');
    }
}
