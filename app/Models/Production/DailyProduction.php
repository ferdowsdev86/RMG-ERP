<?php

namespace App\Models\Production;

use Illuminate\Database\Eloquent\Model;

class DailyProduction extends Model
{
	protected $table = 'daily_productions';
	protected $primaryKey = 'id';
    protected $guarded = [];

    protected $dates = [
        'created_at', 'updated_at'
    ];
}
