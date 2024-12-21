<?php

namespace App\Models\StoreInventory;

use App\Models\Hr\Unit;
use Illuminate\Database\Eloquent\Model;
use App\Models\StoreInventory\InspectionMaster;

class DirectGateIn extends Model
{
	protected $table = 'mbm_store_inventory.direct_gate_in_master';
	protected $primaryKey = 'id';
    protected $guarded = [];

    protected $dates = [
        'created_at', 'updated_at'
    ];

    public function gateIn ()
    {
        return $this->hasOne(GateIn::class,'id','d_gate_in_master_id');
    }
}
