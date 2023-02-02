<?php

namespace App\Models\Merch;

use App\Models\Inventory\MrOrderBomCostingBooking;
use App\Models\Merch\MrBookingDetail;
use App\Models\Merch\MrBookingMaster;
use Illuminate\Database\Eloquent\Model;

class MrBooking extends Model
{
	protected $table = 'mr_booking';
	protected $primaryKey = 'id';
    protected $guarded = [];

    protected $dates = [
        'created_at', 'updated_at'
    ];


    public function booking_master()
    {
        return $this->belongsTo(MrBookingMaster::class,'mr_booking_id','mr_booking_id');
    }

    public function mr_order_bom_costing_booking()
    {
        return $this->belongsTo(MrOrderBomCostingBooking::class,'mr_order_bom_costing_booking_id','id');
    }

    public function mr_po_bom_costing_booking()
    {
        return $this->belongsTo(MrPoBomCostingBooking::class,'mr_order_bom_costing_booking_id','id');
    }

    public function booking_details()
    {
        return $this->hasMany(MrBookingDetail::class,'booking_id','id');
    }

    public function booking_size_details()
    {
        return $this->hasMany(MrBookingSizeDetail::class,'booking_id','id');
    }
}
