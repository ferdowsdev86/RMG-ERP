<?php

namespace App\Models\StoreInventory;

use Illuminate\Database\Eloquent\Model;

class GSLChallanRoll extends Model
{
	protected $table = 'mbm_store_inventory.gsl_challan_rolls';
	protected $primaryKey = 'id';
    protected $guarded = [];

    protected $dates = [
        'created_at', 'updated_at'
    ];
}
