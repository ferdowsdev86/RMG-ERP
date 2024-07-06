<?php

namespace App\Models\StoreInventory;

use App\Models\Hr\Unit;
use Illuminate\Database\Eloquent\Model;
use App\Models\StoreInventory\InspectionMaster;

class GateIn extends Model
{
	protected $table = 'mbm_store_inventory.gate_in';
	protected $primaryKey = 'id';
    protected $guarded = [];

    protected $dates = [
        'created_at', 'updated_at'
    ];

    const STATUS_GATE_IN = 0;
    const STATUS_INVENTORY = 1;

    protected $appends = ['is_received'];

    public function getIsReceivedAttribute()
    {
        return $this->status == 0 ? false : true;
    }

    public function inspection_master()
    {
        return $this->hasMany(InspectionMaster::class,'gi_id','id');
    }

    public function unit()
    {
        return $this->belongsTo(Unit::class,'receiver_unit_id','hr_unit_id');
    }
}
