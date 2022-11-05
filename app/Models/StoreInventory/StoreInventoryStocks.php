<?php

namespace App\Models\StoreInventory;

use Illuminate\Database\Eloquent\Model;

class StoreInventoryStocks extends Model
{
	protected $table = 'mbm_store_inventory.st_stocks';
	protected $primaryKey = 'id';
    protected $guarded = [];

    protected $dates = [
        'created_at', 'updated_at'
    ];
}
