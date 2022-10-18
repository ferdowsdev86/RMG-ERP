<?php

namespace App\Models\StoreInventory;

use Illuminate\Database\Eloquent\Model;

class InspectionMaster extends Model
{
	protected $table = 'mbm_store_inventory.st_inspection_master';
	protected $primaryKey = 'id';
    protected $guarded = [];

    protected $dates = [
        'created_at', 'updated_at'
    ];

    
}
