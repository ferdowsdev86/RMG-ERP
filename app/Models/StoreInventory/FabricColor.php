<?php

namespace App\Models\StoreInventory;

use Illuminate\Database\Eloquent\Model;

class FabricColor extends Model
{
	protected $table = 'mbm_store_inventory.fabric_colors';
	protected $primaryKey = 'id';
    protected $guarded = [];

    protected $dates = [
        'created_at', 'updated_at'
    ];
}
