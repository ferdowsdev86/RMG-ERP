<?php

namespace App\Models\Commercial\Export;
use App\Models\Merch\PurchaseOrder;
use Illuminate\Database\Eloquent\Model;

class VesselBookingDetails extends Model
{
    public $with = 'po';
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
}
