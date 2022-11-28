<?php

namespace App\Models\BillTracking;

use Illuminate\Database\Eloquent\Model;

class BillTrackingTruck extends Model
{
	protected $table = 'mbm_bt.bill_tracking_truck';
	protected $primaryKey = 'id';
    protected $guarded = [];

    protected $dates = [
        'created_at', 'updated_at'
    ];

    // public function unit()
    // {
    //     return $this->belongsTo(Unit::class,'unit_id','hr_unit_id');
    // }
}
