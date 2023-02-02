<?php

namespace App\Models\Merch;

use Illuminate\Database\Eloquent\Model;

class MrBookingSizeDetail extends Model
{
	protected $table = 'mr_booking_size_details';
	protected $primaryKey = 'id';
    protected $guarded = [];

    protected $dates = [
        'created_at', 'updated_at'
    ];

    public function booking()
    {
        return $this->belongsTo(MrBooking::class,'booking_id','id');
    }



}
