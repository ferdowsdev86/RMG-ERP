<?php

namespace App\Models\Merch;

use Illuminate\Database\Eloquent\Model;

class MrBookingTerms extends Model
{
	protected $table = '';
	protected $primaryKey = 'id';
    protected $guarded = [];

    protected $dates = [
        'created_at', 'updated_at'
    ];
}
