<?php

namespace App\Models\Merch;

use Illuminate\Database\Eloquent\Model;

class MrBookingFile extends Model
{
	protected $table = 'mr_booking_files';
	protected $primaryKey = 'id';
    protected $guarded = [];

    protected $dates = [
        'created_at', 'updated_at'
    ];
}
