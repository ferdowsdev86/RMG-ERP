<?php

namespace App\Models\StoreInventory;

use Illuminate\Database\Eloquent\Model;

class GSLChallan extends Model
{
	protected $table = 'mbm_store_inventory.gsl_challans';
	protected $primaryKey = 'id';
    protected $guarded = [];

    protected $dates = [
        'created_at', 'updated_at'
    ];
}
