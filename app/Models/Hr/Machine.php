<?php

namespace App\Models\Hr;

use Illuminate\Database\Eloquent\Model;

class Machine extends Model
{
	protected $table = '';
	protected $primaryKey = 'id';
    protected $guarded = [];

    protected $dates = [
        'created_at', 'updated_at'
    ];
}
