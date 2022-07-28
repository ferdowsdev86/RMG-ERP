<?php

namespace App\Models\Commercial\Setup;

use Illuminate\Database\Eloquent\Model;

class unit extends Model
{
	protected $table = 'hr_unit';
	protected $primaryKey = 'id';
    protected $guarded = [];

    protected $dates = [
        'created_at', 'updated_at'
    ];
}
