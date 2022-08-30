<?php

namespace App\Models\Merch;

use Illuminate\Database\Eloquent\Model;
use App\Models\Merch\Supplier;
use Illuminate\Database\Eloquent\SoftDeletes;
use Spatie\Activitylog\Traits\LogsActivity;

class MrSupplierShade extends Model
{
    use SoftDeletes,LogsActivity;
	protected $table = 'mr_supplier_shades';
	protected $primaryKey = 'id';
    protected $guarded = [];

    protected static $logName = 'mr_supplier_shades';
    protected static $logOnlyDirty = true;
    protected static $logAttributes = ['supplier_id','shade_name'];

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
    protected $dates = [
        'created_at', 'updated_at','deleted_at'
    ];

    public function supplier()
    {
        return $this->belongsTo(Supplier::class,'supplier_id','sup_id');
    }
}
