<?php

namespace App\Models\Merch;

use Illuminate\Database\Eloquent\Model;
use Spatie\Activitylog\Traits\LogsActivity;

class SampleType extends Model
{
    use LogsActivity;
    protected $table= 'mr_sample_type';
    protected $primaryKey = 'sample_id';
    protected $fillable = ['sample_name','b_id', 'status'];
    public $timestamps= true;

    protected static $logName = 'mr_sample_type';
    protected static $logOnlyDirty = true;
    protected static $logAttributes = ['sample_id','sample_name','b_id'];

    protected static function boot() {
        parent::boot();
        static::creating(function ($model) {
            $model->created_by = auth()->user()->id;
            $model->created_at = date('Y-m-d H:i:s');
            $model->updated_by = NULL;
        });
        static::updating(function ($model) {
            $model->updated_by = auth()->user()->id;
        });
    }
}
