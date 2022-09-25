<?php

namespace App\Models\Commercial\Setup;

use Illuminate\Database\Eloquent\Model;
use App\Models\Merch\Country;
use App\Models\Merch\Buyer;

use Illuminate\Database\Eloquent\SoftDeletes;
use Spatie\Activitylog\Traits\LogsActivity;

class Declaration extends Model
{
	protected $table = 'mbmcomm.cm_declaration';
	protected $primaryKey = 'id';
    protected $guarded = [];

    protected $dates = [
        'created_at', 'updated_at','deleted_at'
    ];

    protected static $logAttributes = ['buyer_id','country_id','status'];
    protected static $logName = 'cm_declaration';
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

    public function country(){
        return $this->hasOne(Country::class,'cnt_id','country_id');
    }
    public function buyer()
    {
        return $this->belongsTo(Buyer::class,'buyer_id','b_id');
    }
}
