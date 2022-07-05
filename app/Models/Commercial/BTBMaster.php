<?php

namespace App\Models\Commercial;

use Illuminate\Database\Eloquent\Model;

class BTBMaster extends Model
{
	protected $table = 'mbmcomm.btb_master';
	protected $primaryKey = 'id';
    protected $guarded = [];

    protected $dates = [
        'created_at', 'updated_at'
    ];
}
