<?php

namespace App\Models\Commercial\Setup;

use Illuminate\Database\Eloquent\Model;
use App\Models\Merch\Country;
use Illuminate\Database\Eloquent\SoftDeletes;
use Spatie\Activitylog\Traits\LogsActivity;

class WarehouseAddress extends Model
{
    use SoftDeletes,LogsActivity;
	protected $table = 'mbmcomm.cm_warehouse_address';
	protected $primaryKey = 'id';
    protected $guarded = [];

    protected $dates = [
        'created_at', 'updated_at','deleted_at'
    ];

    protected static $logAttributes = ['country_id','dc_code'];
    protected static $logName = 'cm_warehouse_address';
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
    public function country(){
        return $this->hasOne(Country::class,'cnt_id','country_id');
    }
}
