<?php

namespace App\Models\Hr;

use Illuminate\Database\Eloquent\Model;

class AttTemp extends Model
{
	protected $table = 'hr_att_temp';
	protected $primaryKey = 'id';
    protected $guarded = [];

    protected $dates = [
        'created_at', 'updated_at'
    ];
}
