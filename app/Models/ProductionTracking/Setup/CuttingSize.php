<?php

namespace App\Models\ProductionTracking\Setup;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Spatie\Activitylog\Traits\LogsActivity;

class CuttingSize extends Model
{
    use SoftDeletes,LogsActivity;
	protected $table = 'mbm_production.pr_cutting_size';
	protected $primaryKey = 'id';
    protected $guarded = [];

    protected $dates = [
        'created_at', 'updated_at','deleted_at'
    ];

    protected static $logAttributes = ['buyer_id','country_id','ref_size','digit_size','tex_size', 'gender'];
    protected static $logName = 'pr_cutting_size';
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
