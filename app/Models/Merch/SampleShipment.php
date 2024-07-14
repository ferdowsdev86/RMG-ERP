<?php

namespace App\Models\Merch;

use App\User;
use App\Models\Hr\Unit;
use App\Models\Commercial\MrBuyer;
use App\Models\Merch\MrPurchaseOrder;
use App\Models\Inventory\MrOrderEntry;
use Illuminate\Database\Eloquent\Model;

class SampleShipment extends Model
{
	protected $table = 'sample_shipments';
	protected $primaryKey = 'id';
    protected $guarded = [];

    protected $dates = [
        'created_at', 'updated_at'
    ];

    public function unit()
    {
        return $this->belongsTo(Unit::class,'unit_id','hr_unit_id');
    }

    public function buyer()
    {
        return $this->belongsTo(MrBuyer::class,'buyer_id','b_id');
    }

    public function creator()
    {
        return $this->belongsTo(User::class,'created_by','id');
    }

    public function orders()
    {
        return $this->belongsToMany(MrOrderEntry::class,'sample_shipment_orders','sample_shipment_id','order_id','id','order_id')
        ->withPivot('id','qty','fob','value')
        ->withTimestamps();
    }

    public function order_list()
    {
        return $this->hasMany(SampleShipmentOrder::class,'sample_shipment_id','id');
    }

    public function pos()
    {
        return $this->belongsToMany(MrPurchaseOrder::class,'sample_shipment_orders','sample_shipment_id','po_id','id','po_id')
        ->withPivot('id','qty','fob','value')
        ->withTimestamps();
    }

    public function po_list()
    {
        return $this->hasMany(SampleShipmentOrder::class,'sample_shipment_id','id');
    }

}
