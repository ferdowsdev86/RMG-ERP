<?php

namespace App\Models\StoreInventory\Setup;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Spatie\Activitylog\Traits\LogsActivity;
use App\Models\Hr\Location;

class Warehouse extends Model
{
    use SoftDeletes,LogsActivity;
	protected $table = 'mbm_store_inventory.st_warehouse';
	protected $primaryKey = 'id';
    protected $guarded = [];

    protected $dates = [
        'created_at', 'updated_at','deleted_at'
    ];
    
    protected static $logAttributes = ['location_id','name'];
    protected static $logName = 'st_warehouse';
    protected static $logOnlyDirty = true;

    protected static function boot() {
        parent::boot();
        static::creating(function ($model) {
            $model->created_by = auth()->user()->id;
            $model->updated_by = NULL;
        });
        static::updating(function ($model) {
            $model->updated_by = auth()->user()->id;
        });
    }

    public function location()
    {
        return $this->hasOne(Location::class,'hr_location_id','location_id');
    }
}
