<?php

namespace App\Models\Merch;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Spatie\Activitylog\Traits\LogsActivity;

class MrThreadBrand extends Model
{
    use SoftDeletes,LogsActivity;
	protected $table = 'mr_thread_brand';
	protected $primaryKey = 'id';
    protected $guarded = [];

    protected $dates = [
        'created_at', 'updated_at','delete_at'
    ];

    protected static $logName = 'mr_thread_brand';
    protected static $logOnlyDirty = true;
    protected static $logAttributes = ['name'];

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
