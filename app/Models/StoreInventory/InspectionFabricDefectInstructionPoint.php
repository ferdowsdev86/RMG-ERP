<?php

namespace App\Models\StoreInventory;

use Illuminate\Database\Eloquent\Model;
use App\Models\StoreInventory\Setup\DefectPoint;

class InspectionFabricDefectInstructionPoint extends Model
{
	protected $table = 'mbm_store_inventory.fabric_defect_instruction_point';
	protected $primaryKey = 'id';
    protected $guarded = [];

    protected $dates = [
        'created_at', 'updated_at'
    ];

    
}
