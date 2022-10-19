<?php

namespace App\Models\StoreInventory;

use Illuminate\Database\Eloquent\Model;

class GateInDetails extends Model
{
	protected $table = 'mbm_store_inventory.gate_in_details';
	protected $primaryKey = 'id';
    protected $guarded = [];

    protected $dates = [
        'created_at', 'updated_at'
    ];
}
