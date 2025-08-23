<?php

namespace App\Models\StoreInventory;

use App\Models\Hr\Unit;
use Illuminate\Database\Eloquent\Model;
use Spatie\Activitylog\Traits\LogsActivity;
use App\Models\StoreInventory\InspectionMaster;

class GateIn extends Model
{
    use LogsActivity;
	protected $table = 'mbm_store_inventory.gate_in';
	protected $primaryKey = 'id';
    protected $guarded = [];

    protected $dates = [
        'created_at', 'updated_at'
    ];

    protected static $logAttributes = ['packing_status','bin_status'];
    protected static $logName = 'store_gate_in';
    protected static $logOnlyDirty = true;

    const STATUS_GATE_IN = 0;
    const STATUS_INVENTORY = 1;

    const FABRIC_GATE_IN = 1;
    const ACCESSORIES_GATE_IN = 2;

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
