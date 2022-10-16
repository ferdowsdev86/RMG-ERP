<?php

namespace App\Models\StoreInventory;

use Illuminate\Database\Eloquent\Model;

class WarehouseInventory extends Model
{
	protected $table = 'mbm_store_inventory.st_warehouse_inventory';
	protected $primaryKey = 'id';
    protected $guarded = [];

    protected $dates = [
        'created_at', 'updated_at'
    ];
}
