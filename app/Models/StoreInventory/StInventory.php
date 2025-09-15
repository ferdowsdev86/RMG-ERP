<?php

namespace App\Models\StoreInventory;

use Illuminate\Database\Eloquent\Model;

class StInventory extends Model
{
	protected $table = 'mbm_store_inventory.st_inventory';
	protected $primaryKey = 'id';
    protected $guarded = [];

    protected $dates = [
        'created_at', 'updated_at'
    ];

    protected static $logAttributes = ['ware_house_id','item_inspection_id','ware_house_id','remaining_qty'];
    protected static $logName = 'st_inventory';
    protected static $logOnlyDirty = true;

    const ROLL_STAGE_INPROCESS = 0;
    const ROLL_STAGE_INVENTORY = 1;
    const ROLL_STAGE_STOCK = 2;
    const ROLL_STAGE_LEFTOVER = 3;
    const ROLL_STAGE_REJECT = 4;
    const ROLL_STAGE_EXCESS = 7;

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
}
