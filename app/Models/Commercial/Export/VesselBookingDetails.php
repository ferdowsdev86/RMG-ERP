<?php

namespace App\Models\Commercial\Export;
use App\Models\Merch\PurchaseOrder;
use Illuminate\Database\Eloquent\Model;
use App\Models\Merch\OrderEntry;

class VesselBookingDetails extends Model
{
    public $with = ['po','vessel_booking'];
	protected $table = 'mbmcomm.cm_vessel_booking_details';
	protected $primaryKey = 'id';
    protected $guarded = [];

    protected $dates = [
        'created_at', 'updated_at'
    ];

    public function po()
    {
        return $this->hasOne(PurchaseOrder::class, 'po_id', 'po_id');
    }

    public function vessel_booking()
    {
        return $this->belongsTo(VesselBooking::class,'vessel_id','id');
    }

    // public function exportChildPo()
    // {
    //     return $this->hasOne(PurchaseOrder::class, 'po_id', 'po_id');
    // }

    

}
