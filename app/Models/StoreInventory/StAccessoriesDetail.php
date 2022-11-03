<?php

namespace App\Models\StoreInventory;

use Illuminate\Database\Eloquent\Model;

class StAccessoriesDetail extends Model
{
	protected $table = 'mbm_store_inventory.st_accessories_details';
	protected $primaryKey = 'id';
    protected $guarded = [];

    protected $dates = [
        'created_at', 'updated_at'
    ];
}
