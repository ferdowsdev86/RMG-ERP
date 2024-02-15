<?php

namespace App\Models\ProductionTracking;

use Illuminate\Database\Eloquent\Model;

class LineLoadingHourPlan extends Model
{
	protected $table = 'line_loading_hour_plan';
	protected $primaryKey = 'id';
    protected $guarded = [];

    protected $dates = [
        'created_at', 'updated_at'
    ];
}
