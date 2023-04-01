<?php

namespace App\Models\StoreInventory\Setup;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Spatie\Activitylog\Traits\LogsActivity;
use App\Models\Hr\Unit;

class DefectPoint extends Model
{
    use SoftDeletes,LogsActivity;
	protected $table = 'mbm_store_inventory.st_defect_point';
	protected $primaryKey = 'id';
    protected $guarded = [];

    protected $dates = [
        'created_at', 'updated_at','deleted_at'
    ];

    protected static $logAttributes = ['name','status'];
    protected static $logName = 'st_defect_point';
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
    public function unit()
    {
    	return $this->hasOne(Unit::class, 'hr_unit_id', 'unit_id');
    }
}
