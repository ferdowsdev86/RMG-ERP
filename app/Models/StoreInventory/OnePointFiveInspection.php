<?php

namespace App\Models\StoreInventory;

use Illuminate\Database\Eloquent\Model;

class OnePointFiveInspection extends Model
{
	protected $table = 'mbm_store_inventory.st_acc_one_pt_five_points';
	protected $primaryKey = 'id';
    protected $guarded = [];

    protected $dates = [
        'created_at', 'updated_at'
    ];

    
}
