<?php

namespace App\Models\Commercial\Setup;

use Illuminate\Database\Eloquent\Model;

class BuyerAddress extends Model
{
	protected $table = 'mbmcomm.setup_buyer_address';
	protected $primaryKey = 'id';
    protected $fillable = ['mr_buyer_id','mr_country_id','address'];

    protected $dates = [
        'created_at', 'updated_at'
    ];
}
