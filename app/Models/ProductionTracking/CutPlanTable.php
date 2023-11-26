<?php

namespace App\Models\ProductionTracking;

use Illuminate\Database\Eloquent\Model;

class CutPlanTable extends Model
{
	protected $table = 'mbm_production.cut_plan_tables';
	protected $primaryKey = 'id';
    protected $guarded = [];

    protected $dates = [
        'created_at', 'updated_at'
    ];
}
