<?php

namespace App\Models\ProductionTracking;

use Illuminate\Database\Eloquent\Model;

class TempLaysheetRolls extends Model
{
	protected $table = 'mbm_production.temp_laysheet_rolls';
	protected $primaryKey = 'id';
    protected $guarded = [];

    protected $dates = [
        'created_at', 'updated_at'
    ];
}
