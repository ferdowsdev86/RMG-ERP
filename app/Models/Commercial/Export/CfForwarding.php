<?php

namespace App\Models\Commercial\Export;

use Illuminate\Database\Eloquent\Model;

class CfForwarding extends Model
{
	protected $table = 'mbmcomm.cf_forwarding';
	protected $primaryKey = 'id';
    protected $guarded = [];

    protected $dates = [
        'created_at', 'updated_at'
    ];
}
