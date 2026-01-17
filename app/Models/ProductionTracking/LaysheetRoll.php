<?php

namespace App\Models\ProductionTracking;

use Illuminate\Database\Eloquent\Model;

class LaysheetRoll extends Model
{
	protected $table = 'mbm_production.laysheet_rolls';
	protected $primaryKey = 'id';
    protected $guarded = [];

    protected $dates = [
        'created_at', 'updated_at'
    ];

    protected $casts = [
        'part_replace_history' => 'array'
    ];
}
