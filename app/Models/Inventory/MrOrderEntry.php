<?php

namespace App\Models\Inventory;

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

    public function po_list()
    {
        return $this->hasMany(PurchaseOrder::class,'')
    }
}
