<?php

namespace App\Models\MconTrading;

use Illuminate\Database\Eloquent\Model;
use App\Models\PmsModels\ProductUnit;
class ChallanItemsChild extends Model
{
	protected $table = 'mcontrading.challan_items_child';
	protected $primaryKey = 'id';
    protected $guarded = [];

    protected $dates = [
        'created_at', 'updated_at'
    ];

    public function challan_info(){
        return $this->belongsTo(ChallanItems::class, 'challan_items_id', 'id');
    }

    public function packing_unit(){
        return $this->belongsTo(ProductUnit::class, 'packing_uom', 'id');
    }
}