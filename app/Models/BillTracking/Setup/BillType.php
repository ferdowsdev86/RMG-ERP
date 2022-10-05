<?php

namespace App\Models\BillTracking\Setup;

use App\Models\Hr\Department;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Spatie\Activitylog\Traits\LogsActivity;

class BillType extends Model
{
    use SoftDeletes,LogsActivity;
	protected $table = 'bill_type';
	protected $primaryKey = 'id';
    protected $guarded = [];

    protected $dates = [
        'created_at', 'updated_at','deleted_at'
    ];

    protected static $logAttributes = ['bill_type'];
    protected static $logName = 'bill_type';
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

    public function department()
    {
        return $this->belongsTo(Department::class, 'department_id', 'hr_department_id');
    }
}
