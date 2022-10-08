<?php

namespace App\Models\MachineInventory;

use Illuminate\Database\Eloquent\Model;
use Spatie\Activitylog\Traits\LogsActivity;

class MachineLibrary extends Model
{
    use LogsActivity;
	protected $table = 'mbm_ie.machine_library';
	protected $primaryKey = 'id';
    protected $guarded = [];

    protected $dates = [
        'created_at', 'updated_at'
    ];

    protected static $logName = 'machine_library';
    protected static $logOnlyDirty = true;
    protected static $logAttributes = ['machine_full_name','machine_short_name','brand_name'];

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

    public function machine_model()
    {
        return $this->hasMany(MachineModel::class,'machine_id','id');
    }


}
