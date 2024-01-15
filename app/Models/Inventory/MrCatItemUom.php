<?php

namespace App\Models\Inventory;

use Illuminate\Database\Eloquent\Model;
use App\Models\Inventory\MrOrderBomCostingBooking;
use App\Models\UOM;

class MrCatItemUom extends Model
{
    protected $table = "mr_cat_item_uom";

    protected $with = ['uom'];

    public function uom()
    {
        return $this->belongsTo(UOM::class,'uom_id','id');
    }

}
