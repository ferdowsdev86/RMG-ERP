<?php

namespace App\Models\MconTrading;

use Illuminate\Database\Eloquent\Model;
use App\Models\UOM;
use App\Models\PmsModels\ProductUnit;
use App\Models\PmsModels\Product;
class ChallanItems extends Model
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

    public function challan_item_childs(){
        return $this->hasMany(ChallanItemsChild::class, 'challan_items_id', 'id');
    }

    public function uom(){
        return $this->belongsTo(UOM::class, 'uom_id', 'id');
    }

    public function product_unit(){
        return $this->belongsTo(ProductUnit::class, 'uom_id', 'id');
    }

    public function weight_unit(){
        return $this->belongsTo(ProductUnit::class, 'weight_uom', 'id');
    }

    public function packing_unit(){
        return $this->belongsTo(ProductUnit::class, 'packing_unit_id', 'id');
    }

    public function challan_info(){
        return $this->belongsTo(ConsignmentDispatch::class, 'challan_id', 'id');
    }
}