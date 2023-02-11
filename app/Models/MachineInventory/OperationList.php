<?php

namespace App\Models\MachineInventory;

use Illuminate\Database\Eloquent\Model;

use Illuminate\Database\Eloquent\SoftDeletes;
use Spatie\Activitylog\Traits\LogsActivity;


class OperationList extends Model
{
    use SoftDeletes,LogsActivity;
	protected $table = 'mbm_ie.operation_list';
	protected $primaryKey = 'id';
    protected $guarded = [];

    protected $dates = [
        'created_at', 'updated_at','delete_at'
    ];

    protected static $logName = 'operation_list';
    protected static $logOnlyDirty = true;
    protected static $logAttributes = ['operation_name'];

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

    public function process_efficiency_point()
    {
        return $this->hasMany(ProcessEfficiencyPoint::class,'operation_type','operation_type');
    }
}
