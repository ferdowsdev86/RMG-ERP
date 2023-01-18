<?php

namespace App\Models\Merch;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Spatie\Activitylog\Traits\LogsActivity;

class Port extends Model
{
    use SoftDeletes,LogsActivity;
	protected $table = 'mr_port';
	protected $primaryKey = 'id';
    protected $guarded = [];

    protected $dates = [
        'created_at', 'updated_at','deleted_at'
    ];


    protected static $logAttributes = ['port_name','address','cnt_id'];
    protected static $logName = 'mr_port';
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

    public function country()
    {
        return $this->belongsTo(Country::class,'cnt_id','cnt_id');
    }
}
