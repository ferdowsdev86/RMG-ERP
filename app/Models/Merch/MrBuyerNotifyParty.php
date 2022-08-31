<?php

namespace App\Models\Merch;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Spatie\Activitylog\Traits\LogsActivity;

class MrBuyerNotifyParty extends Model
{
    use SoftDeletes,LogsActivity;
	protected $table = 'mr_buyer_notify_parties';
	protected $primaryKey = 'id';
    protected $guarded = [];
    public $timestamps= true;

    protected static $logName = 'mr_buyer_notify_parties';
    protected static $logOnlyDirty = true;
    protected static $logAttributes = ['mr_buyer_id' ,'country_id','name','contact_no','address'];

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
}
