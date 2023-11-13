<?php

namespace App\Models\ProductionTracking\Setup;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Spatie\Activitylog\Traits\LogsActivity;

class ShadeShrinkage extends Model
{
    use SoftDeletes,LogsActivity;
	protected $table = 'mbm_production.pr_shade_shrinkage';
	protected $primaryKey = 'id';
    protected $guarded = [];

    protected $dates = [
        'created_at', 'updated_at','deleted_at'
    ];

    protected static $logAttributes = ['po_id','clr_id','shade','shrinkage','cutable_width','total_roll','total_yds'];
    protected static $logName = 'pr_shade_shrinkage';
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
}
