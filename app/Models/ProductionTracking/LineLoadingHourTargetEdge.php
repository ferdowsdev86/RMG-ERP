<?php

namespace App\Models\ProductionTracking;

use Illuminate\Database\Eloquent\Model;

class LineLoadingHourTargetEdge extends Model
{
	protected $table = 'line_loading_hour_target_edge';
	protected $primaryKey = 'id';
    protected $guarded = [];

    protected $dates = [
        'created_at', 'updated_at'
    ];
}
