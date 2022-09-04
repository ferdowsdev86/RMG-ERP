<?php

namespace App\Models\Commercial\Setup;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Spatie\Activitylog\Traits\LogsActivity;

class Epz extends Model
{
    use SoftDeletes,LogsActivity;
	protected $table = 'mbmcomm.cm_epz';
	protected $primaryKey = 'id';
    protected $guarded = [];

    protected static $logName = 'cm_epz';
    protected static $logOnlyDirty = true;
    protected static $logAttributes = ['name','address'];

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

    protected $dates = [
        'created_at', 'updated_at','deleted_at'
    ];
}
