<?php

namespace App\Models\GlobalSetting;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Spatie\Activitylog\Traits\LogsActivity;
use App\Models\UOM;

class UOMConversion extends Model
{
    use SoftDeletes,LogsActivity;
	protected $table = 'uom_conversion';
	protected $primaryKey = 'id';
    protected $guarded = [];

    protected $dates = [
        'created_at', 'updated_at','deleted_at'
    ];

    protected static $logAttributes = ['from_uom_id','to_uom_id','value'];
    protected static $logName = 'uom_conversion';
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

    public function from_uom(){
        return $this->belongsTo(UOM::class,'from_uom_id','id');
    }

    public function to_uom(){
        return $this->belongsTo(UOM::class,'to_uom_id','id');
    }
}
