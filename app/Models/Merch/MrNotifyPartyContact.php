<?php

namespace App\Models\Merch;

use Illuminate\Database\Eloquent\Model;
use App\Models\Merch\MrBuyerNotifyParty;
use Illuminate\Database\Eloquent\SoftDeletes;

class MrNotifyPartyContact extends Model
{
    use SoftDeletes;
	protected $table = 'mr_notify_party_contacts';
	protected $primaryKey = 'id';
    protected $guarded = [];

    protected $dates = [
        'created_at', 'updated_at', 'deleted_at'
    ];

    public function notify_party()
    {
        return $this->belongsTo(MrBuyerNotifyParty::class,'notify_party_id','id');
    }
}


