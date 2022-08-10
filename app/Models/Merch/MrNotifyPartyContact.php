<?php

namespace App\Models\Merch;

use Illuminate\Database\Eloquent\Model;

class MrNotifyPartyContact extends Model
{
	protected $table = 'mr_notify_party_contacts';
	protected $primaryKey = 'id';
    protected $guarded = [];

    protected $dates = [
        'created_at', 'updated_at'
    ];
}
