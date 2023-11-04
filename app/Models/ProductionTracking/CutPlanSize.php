<?php

namespace App\Models\ProductionTracking;

use Illuminate\Database\Eloquent\Model;

class CutPlanSize extends Model
{
	protected $table = 'mbm_production.cut_plan_size';
	protected $primaryKey = 'id';
    protected $guarded = [];

    protected $dates = [
        'created_at', 'updated_at'
    ];
}
