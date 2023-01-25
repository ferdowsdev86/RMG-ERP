<?php

namespace App\Models\StoreInventory;

use Illuminate\Database\Eloquent\Model;
use App\Models\StoreInventory\Setup\DefectPoint;

class InspectionFabricSubsidiary extends Model
{
	protected $table = 'mbm_store_inventory.fabric_inspection_report_subsidiary';
	protected $primaryKey = 'id';
    protected $guarded = [];

    protected $dates = [
        'created_at', 'updated_at'
    ];

    
}
