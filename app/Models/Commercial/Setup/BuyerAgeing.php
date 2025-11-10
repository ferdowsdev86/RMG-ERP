<?php
namespace App\Models\Commercial\Setup;

use Illuminate\Database\Eloquent\Model;

class BuyerAgeing extends Model
{
	protected $table = 'mbmcomm.buyer_ageing';
	protected $primaryKey = 'id';
    protected $guarded = [];

    protected $dates = [
        'created_at', 'updated_at'
    ];
}
