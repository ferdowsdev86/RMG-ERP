<?php

namespace App\Models\Merch;

use Illuminate\Database\Eloquent\Model;
use App\Models\Merch\Supplier;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Models\Merch\Buyer;
use Spatie\Activitylog\Traits\LogsActivity;

class TexCount extends Model
{
    use SoftDeletes,LogsActivity;
	protected $table = 'mr_tex_count';
	protected $primaryKey = 'id';
    protected $guarded = [];

    protected $dates = [
        'created_at', 'updated_at','deleted_at'
    ];

    protected static $logAttributes = ['supplier_id','tex_name','length', 'price','tex_type'];
    protected static $logName = 'mr_tex_count';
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

    public function supplier()
    {
        return $this->belongsTo(Supplier::class,'supplier_id','sup_id');
    }

    public function buyer()
    {
        return $this->belongsTo(Buyer::class,'b_id','b_id');
    }
}
