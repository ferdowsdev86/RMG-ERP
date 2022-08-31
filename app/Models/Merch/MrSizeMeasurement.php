<?php

namespace App\Models\Merch;

use Illuminate\Database\Eloquent\Model;
use App\Models\Merch\Supplier;
use Illuminate\Database\Eloquent\SoftDeletes;
use Spatie\Activitylog\Traits\LogsActivity;

class MrSizeMeasurement extends Model
{
    use SoftDeletes,LogsActivity;
	protected $table = 'mr_size_measurements';
	protected $primaryKey = 'id';
    protected $guarded = [];

    protected $dates = [
        'created_at', 'updated_at','deleted_at'
    ];

    protected static $logName = 'mr_size_measurements';
    protected static $logOnlyDirty = true;
    protected static $logAttributes = ['supplier_id','size','measurement'];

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

    public function supplier()
    {
        return $this->belongsTo(Supplier::class,'supplier_id','sup_id');
    }
}
