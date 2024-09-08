<?php

namespace App\Models\StoreInventory;

use Illuminate\Database\Eloquent\Model;

class FabricWashShrinkage extends Model
{
	protected $table = 'mbm_store_inventory.fabric_wash_shrinkages';
	protected $primaryKey = 'id';
    protected $guarded = [];

    protected $dates = [
        'created_at', 'updated_at'
    ];
}
