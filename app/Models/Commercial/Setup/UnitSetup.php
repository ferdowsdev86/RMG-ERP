<?php

namespace App\Models\Commercial\Setup;

use Illuminate\Database\Eloquent\Model;
use App\Models\Hr\Unit;
use Illuminate\Database\Eloquent\SoftDeletes;
use Spatie\Activitylog\Traits\LogsActivity;

class UnitSetup extends Model
{
    use SoftDeletes,LogsActivity;
	protected $table = 'mbmcomm.cm_unit_setup';
	protected $primaryKey = 'id';
    protected $guarded = [];

    protected $dates = [
        'created_at', 'updated_at','deleted_at'
    ];

    protected static $logAttributes = ['unit_id','epb_regn','bgmea_reg_no','bin_no'];
    protected static $logName = 'cm_unit_setup';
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

    public function unit()
    {
        return $this->belongsTo(Unit::class,'unit_id','hr_unit_id');
    }
}
