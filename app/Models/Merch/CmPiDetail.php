<?php

namespace App\Models\Merch;

use App\Models\UOM;
use App\Models\Commercial\CmPiMaster;
use Illuminate\Database\Eloquent\Model;

class CmPiDetail extends Model
{
	protected $table = 'cm_pi_details';
	protected $primaryKey = 'id';
    protected $guarded = [];

    protected $dates = [
        'created_at', 'updated_at'
    ];

    protected $with = ['pi_master'];

    public function pi_master()
    {
        return $this->belongsTo(CmPiMaster::class,'pi_id','id');
    }

    public function order()
    {
        return $this->belongsTo(OrderEntry::class, 'order_id', 'order_id');
    }

    public function costings()
    {
        return $this->hasManyThrough(OrderBomCostingBooking::class, OrderEntry::class, 'order_id', 'order_id', 'order_id', 'order_id');
    }

    public function item()
    {
        return $this->belongsTo(McatItem::class, 'mr_cat_item_id', 'id');
    }

    public function _uom()
    {
        return $this->belongsTo(UOM::class, 'uom', 'id');
    }
}
