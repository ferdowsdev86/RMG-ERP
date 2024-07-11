<?php

namespace App\Models\Merch;

use App\Models\Inventory\MrOrderEntry;
use Illuminate\Database\Eloquent\Model;

class SampleShipmentOrder extends Model
{
	protected $table = 'sample_shipment_orders';
	protected $primaryKey = 'id';
    protected $guarded = [];

    protected $dates = [
        'created_at', 'updated_at'
    ];

    public function sample_shipment()
    {
        return $this->belongsTo(SampleShipment::class,'sample_shipment_id','id');
    }
    public function order()
    {
        return $this->belongsTo(MrOrderEntry::class,'order_id','order_id');
    }
}
