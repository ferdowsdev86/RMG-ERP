<?php

namespace App\Models\Merch;

use Illuminate\Database\Eloquent\Model;

class BuyerAddress extends Model
{
	protected $table = 'buyer_addresses';
	protected $primaryKey = 'id';
    protected $fillable = [
        'mr_buyer_id','type','road','village','city','zip','country_id','address','created_by','updated_by'
    ];

    protected $dates = [
        'created_at', 'updated_at'
    ];
}
