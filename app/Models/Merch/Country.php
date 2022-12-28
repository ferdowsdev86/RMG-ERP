<?php

namespace App\Models\Merch;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Spatie\Activitylog\Traits\LogsActivity;

class Country extends Model
{
    use SoftDeletes,LogsActivity;
    protected $table= 'mr_country';
    protected $primaryKey = 'cnt_id';
    protected $guarded = [];
   
    protected $dates = [
        'created_at', 'updated_at','delete_at'
    ];
    protected static $logName = 'mr_country';
    protected static $logOnlyDirty = true;
    protected static $logAttributes = ['cnt_name', 'cnt_cash_incentive', 'cnt_code'];
   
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
