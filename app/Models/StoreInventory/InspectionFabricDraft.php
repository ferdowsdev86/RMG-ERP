<?php

namespace App\Models\StoreInventory;

use Illuminate\Database\Eloquent\Model;

class InspectionFabricDraft extends Model
{
	protected $table = 'mbm_store_inventory.st_inspection_fabric_draft';
	protected $primaryKey = 'id';
    protected $guarded = [];

    protected $dates = [
        'created_at', 'updated_at'
    ];

}
