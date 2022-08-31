<?php

namespace App\Models\Merch;

use Illuminate\Database\Eloquent\Model;
use Spatie\Activitylog\Traits\LogsActivity;

class Season extends Model
{
    use LogsActivity;
    protected $table= 'mr_season';
    public $timestamps= true;
    protected $primaryKey = 'se_id';

    protected static $logName = 'mr_season';
    protected static $logOnlyDirty = true;
    protected static $logAttributes = ['se_id','se_name','b_id','se_start','se_end','season_status'];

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
