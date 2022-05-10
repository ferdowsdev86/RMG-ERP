<?php

namespace App\Models\Merch;

use Illuminate\Database\Eloquent\Model;

class MrCommonApproval extends Model
{
	protected $table = 'mr_common_approval';
	protected $primaryKey = 'id';
    protected $guarded = [];

    protected $dates = [
        'created_at', 'updated_at'
    ];


}
