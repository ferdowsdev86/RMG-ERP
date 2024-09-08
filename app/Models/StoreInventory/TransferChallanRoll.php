<?php

namespace App\Models\StoreInventory;

use Illuminate\Database\Eloquent\Model;

class TransferChallanRoll extends Model
{
	protected $table = 'mbm_store_inventory.transfer_challan_rolls';
	protected $primaryKey = 'id';
    protected $guarded = [];

    protected $dates = [
        'created_at', 'updated_at'
    ];

}
