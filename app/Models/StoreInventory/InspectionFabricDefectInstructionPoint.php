<?php

namespace App\Models\StoreInventory;

use Illuminate\Database\Eloquent\Model;
use App\Models\StoreInventory\Setup\DefectPoint;

class InspectionFabricDefectInstructionPoint extends Model
{
	protected $table = 'mbm_store_inventory.fabric_defect_instruction_point';
	protected $primaryKey = 'id';
    protected $guarded = [];

    const RELAX_NA = 0;
    const RELAX_6 = 4;
    const RELAX_12 = 3;
    const RELAX_24 = 4;
    const RELAX_48 = 1;

    public static $relaxations = [
        0 => 'n/a',
        1 => '48 hrs',
        2 => '24 hrs',
        3 => '12 hrs',
        4 => '6 hrs',
    ];

    protected $dates = [
        'created_at', 'updated_at'
    ];

    
}
