<?php

namespace App\Models\Merch;
use Spatie\Activitylog\Traits\LogsActivity;
use Illuminate\Database\Eloquent\Model;

class Operation extends Model
{
    use LogsActivity;
    protected $table= 'mr_operation';
    public $timestamps= true;

    protected static $logName = 'mr_operation';
    protected static $logOnlyDirty = true;
    protected static $logAttributes = ['opr_id','opr_name','opr_type','image'];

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
