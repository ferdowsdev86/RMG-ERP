<?php
namespace App\Models\Commercial\Setup;

use Illuminate\Database\Eloquent\Model;

class BuyerCountryWiseAgeing extends Model
{
	protected $table = 'mbmcomm.buyer_country_wise_ageing';
	protected $primaryKey = 'id';
    protected $guarded = [];

    protected $dates = [
        'created_at', 'updated_at'
    ];
}
