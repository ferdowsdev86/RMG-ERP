<?php

namespace App\Models\Commercial\Export;

use Illuminate\Database\Eloquent\Model;

class VesselBookingDetails extends Model
{
	protected $table = 'mbmcomm.cm_vessel_booking_details';
	protected $primaryKey = 'id';
    protected $guarded = [];

    protected $dates = [
        'created_at', 'updated_at'
    ];
}
