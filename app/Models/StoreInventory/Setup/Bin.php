<?php

namespace App\Models\StoreInventory\Setup;
use Illuminate\Database\Eloquent\Model;
use App\Models\StoreInventory\Setup\Warehouse;

class Bin extends Model
{
	protected $table = 'mbm_store_inventory.st_bin';
	protected $primaryKey = 'id';
    protected $guarded = [];

    protected $dates = [
        'created_at', 'updated_at','deleted_at'
    ];

    protected static $logAttributes = ['warehouse_id','bin'];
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

    public function warehouse()
    {
        return $this->hasOne(Warehouse::class,'id','warehouse_id');
    }
}
