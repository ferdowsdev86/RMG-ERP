<?php

namespace App\Models\ProductionTracking;

use Illuminate\Database\Eloquent\Model;

class LineLoadingPlanEdge extends Model
{
	protected $table = 'line_loading_plan_edge';
	protected $primaryKey = 'id';
    protected $guarded = [];

    protected $dates = [
        'created_at', 'updated_at'
    ];
}
