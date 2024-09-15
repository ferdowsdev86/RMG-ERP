<?php

namespace App\Models\StoreInventory;

use Illuminate\Database\Eloquent\Model;

class FabricFourPointDefect extends Model
{
	protected $table = 'mbm_store_inventory.fabric_four_point_defects';
	protected $primaryKey = 'id';
    protected $guarded = [];

    protected $dates = [
        'created_at', 'updated_at'
    ];
}
