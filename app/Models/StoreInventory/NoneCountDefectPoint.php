<?php

namespace App\Models\StoreInventory;

use Illuminate\Database\Eloquent\Model;

class NoneCountDefectPoint extends Model
{
	protected $table = 'mbm_store_inventory.st_nc_defect_points';
	protected $primaryKey = 'id';
    protected $guarded = [];

    protected $dates = [
        'created_at', 'updated_at'
    ];
}
