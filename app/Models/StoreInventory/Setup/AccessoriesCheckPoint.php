<?php

namespace App\Models\StoreInventory\Setup;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Spatie\Activitylog\Traits\LogsActivity;

class AccessoriesCheckPoint extends Model
{
    use SoftDeletes,LogsActivity;
	protected $table = 'mbm_store_inventory.st_accessories_check_point';
	protected $primaryKey = 'id';
    protected $guarded = [];

    protected $dates = [
        'created_at', 'updated_at','deleted_at'
    ];
}
