<?php

namespace App\Models\StoreInventory;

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

    public function inspection_master()
    {
        return $this->hasMany(InspectionMaster::class,'gi_id','id');
    }
}
