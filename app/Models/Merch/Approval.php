<?php

namespace App\Models\Merch;

use Illuminate\Database\Eloquent\Model;
use Spatie\Activitylog\Traits\LogsActivity;

class Approval extends Model
{
    use LogsActivity;
    protected $table= 'mr_approval_hirarchy';
    public $timestamps= true;

    protected static $logName = 'mr_approval_hirarchy';
    protected static $logOnlyDirty = true;
    protected static $logAttributes = ['mr_approval_type','level_1','level_2','level_3','unit'];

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
