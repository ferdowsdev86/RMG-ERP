<?php

namespace App\Models\StoreInventory;

use Illuminate\Database\Eloquent\Model;
use App\Models\StoreInventory\Setup\DefectPoint;

class InspectionFabricSummary extends Model
{
	protected $table = 'mbm_store_inventory.gate_in_details_fabric_summary';
	protected $primaryKey = 'id';
    protected $guarded = [];

    protected $dates = [
        'created_at', 'updated_at'
    ];

}
