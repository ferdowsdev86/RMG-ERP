<?php

namespace App\Models\Hr;

use Illuminate\Database\Eloquent\Model;

class ShiftHistory extends Model
{
	protected $table = 'hr_shift_history';
	protected $primaryKey = 'id';
    protected $guarded = [];

    protected $dates = [
        'created_at', 'updated_at'
    ];
}
