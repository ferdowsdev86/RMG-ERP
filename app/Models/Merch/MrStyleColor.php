<?php

namespace App\Models\Merch;

use Illuminate\Database\Eloquent\Model;
use Spatie\Activitylog\Traits\LogsActivity;

class MrStyleColor extends Model
{
    use LogsActivity;
	protected $table = 'mr_style_color';
    public $timestamps= true;
	protected $primaryKey = 'id';
    protected $guarded = [];

    protected $dates = [
        'created_at', 'updated_at'
    ];

    protected static $logName = 'mr_style_color';
    protected static $logOnlyDirty = true;
    protected static $logAttributes = ['stl_id','clr_id'];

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
