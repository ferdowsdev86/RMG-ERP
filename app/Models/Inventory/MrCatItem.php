<?php

namespace App\Models\Inventory;

use Illuminate\Database\Eloquent\Model;
use App\Models\Inventory\MrOrderBomCostingBooking;

class MrCatItem extends Model
{
    protected $table = "mr_cat_item";

    const CAT_FABRIC = [1];
    const CAT_ACCESSORIES = [2, 3];

    public function MrOrderBomCostingBooking()
    {
        return $this->hasMany(MrOrderBomCostingBooking::class);
    }
    protected $with = ['category','item_uom'];

    public function category()
    {
        return $this->belongsTo(MrMatarialCatagory::class,'mcat_id','mcat_id');
    }
    public function item_uom()
    {
        return $this->hasOne(MrCatItemUom::class,'mr_cat_item_id','id');
    }
}
