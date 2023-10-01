<?php

namespace App\Models\StoreInventory;

use Illuminate\Database\Eloquent\Model;
use App\Models\StoreInventory\InspectionMaster;

class GateInGrn extends Model
{
	protected $table = 'mbm_store_inventory.gate_in_grn';
	protected $primaryKey = 'id';
    protected $guarded = [];

    protected $dates = [
        'created_at', 'updated_at'
    ];

}
