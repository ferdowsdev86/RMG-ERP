<?php

namespace App\Models\Hr;

use Illuminate\Database\Eloquent\Model;

class ElProcessApproval extends Model
{
	protected $table = 'hr_el_process_approval';
	protected $primaryKey = 'id';
    protected $guarded = [];

    protected $dates = [
        'created_at', 'updated_at'
    ];
}
