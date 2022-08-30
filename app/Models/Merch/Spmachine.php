<?php

namespace App\Models\Merch;

use Illuminate\Database\Eloquent\Model;
use Spatie\Activitylog\Traits\LogsActivity;

class Spmachine extends Model
{
    use LogsActivity;
    protected $table= 'mr_special_machine';
    public $timestamps= true;

    protected static $logName = 'mr_special_machine';
    protected static $logOnlyDirty = true;
    protected static $logAttributes = ['spmachine_id','spmachine_name','image'];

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
