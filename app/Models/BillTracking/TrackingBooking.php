<?php

namespace App\Models\BillTracking;
use App\Models\Hr\Unit;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Spatie\Activitylog\Traits\LogsActivity;

class TrackingBooking extends Model
{
    use SoftDeletes,LogsActivity;
	protected $table = 'tracking_booking';
	protected $primaryKey = 'id';
    protected $guarded = [];

    protected $dates = [
        'created_at', 'updated_at','deleted_at'
    ];

    protected static $logName = 'tracking_booking';
    protected static $logOnlyDirty = true;
    protected static $logAttributes = ['unit_id'];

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


    public function unit()
    {
        return $this->belongsTo(Unit::class,'unit_id','hr_unit_id');
    }
}
