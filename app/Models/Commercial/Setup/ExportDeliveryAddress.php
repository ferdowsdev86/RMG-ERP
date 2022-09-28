<?php

namespace App\Models\Commercial\Setup;

use Illuminate\Database\Eloquent\Model;
use App\Models\Merch\Port;
use App\Models\Commercial\Country;
use Illuminate\Database\Eloquent\SoftDeletes;
use Spatie\Activitylog\Traits\LogsActivity;

class ExportDeliveryAddress extends Model
{
    use SoftDeletes,LogsActivity;
	protected $table = 'mbmcomm.cm_export_delivery_address';
	protected $primaryKey = 'id';
    protected $guarded = [];

    protected $dates = [
        'created_at', 'updated_at','deleted_at'
    ];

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
    public function country(){
        return $this->hasOne(Country::class,'cnt_id','country_id');
    }
    public function port(){
        return $this->hasOne(Port::class,'id','port_id');
    }
}
