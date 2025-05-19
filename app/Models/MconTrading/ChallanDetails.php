<?php

namespace App\Models\MconTrading;

use Illuminate\Database\Eloquent\Model;

class ChallanDetails extends Model
{
	protected $table = 'mcontrading.challan_items';
	protected $primaryKey = 'id';
    protected $guarded = [];

    protected $dates = [
        'created_at', 'updated_at'
    ];

    public function mcon_items(){
        return $this->hasOne(Product::class, 'id', 'item_id');
    }
}