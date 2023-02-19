<?php

namespace App\Models\Merch;

use Illuminate\Database\Eloquent\Model;
use App\Models\Merch\MrBuyerNotifyParty;
use Illuminate\Database\Eloquent\SoftDeletes;
use Spatie\Activitylog\Traits\LogsActivity;

class MrNotifyPartyContact extends Model
{
    use SoftDeletes,LogsActivity;
	protected $table = 'mr_notify_party_contacts';
	protected $primaryKey = 'id';
    protected $guarded = [];

    protected $dates = [
        'created_at', 'updated_at', 'deleted_at'
    ];

    protected static $logName = 'mr_notify_party_contacts';
    protected static $logOnlyDirty = true;
    protected static $logAttributes = ['notify_party_id','name','contact_no','address'];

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

    public function notify_party()
    {
        return $this->belongsTo(MrBuyerNotifyParty::class,'notify_party_id','id');
    }

   
}


