<?php

namespace App\Models\Ie;

use Illuminate\Database\Eloquent\Model;

use Illuminate\Database\Eloquent\SoftDeletes;
use Spatie\Activitylog\Traits\LogsActivity;


class OperationBreakdown extends Model
{
    use SoftDeletes,LogsActivity;
	protected $table = 'mbm_ie.operation_configuration';
	protected $primaryKey = 'id';
    protected $guarded = [];

    protected $dates = [
        'created_at', 'updated_at','delete_at'
    ];

    protected static $logName = 'operation_configuration';
    protected static $logOnlyDirty = true;
    protected static $logAttributes = ['main_operation_name'];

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
