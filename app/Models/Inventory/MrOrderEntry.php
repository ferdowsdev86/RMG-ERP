<?php

namespace App\Models\Inventory;

use App\Models\Merch\Style;
use Illuminate\Database\Eloquent\Model;
use App\Models\Inventory\MrOrderBomCostingBooking;
use App\Models\Merch\PurchaseOrder;

class MrOrderEntry extends Model
{
    public $timestamps = false;
    protected $table = "mr_order_entry";
    public function MrOrderBomCostingBooking()
    {
        return $this->hasMany(MrOrderBomCostingBooking::class);
    }

    public function purchaseOrder()
    {
        return $this->hasMany(PurchaseOrder::class,'mr_order_entry_order_id','order_id');
    }

    public function style()
    {
        return $this->belongsTo(Style::class,'mr_style_stl_id','stl_id');
    }


}
