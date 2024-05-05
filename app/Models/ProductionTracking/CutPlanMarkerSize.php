<?php

namespace App\Models\ProductionTracking;

use Illuminate\Database\Eloquent\Model;

class CutPlanMarkerSize extends Model
{
	protected $table = 'mbm_production.cut_plan_marker_size';
	protected $primaryKey = 'id';
    protected $fillable = ['cpm_id', 'cp_marker_id', 'size_index', 'size_no', 'cut_qty'];

    protected $dates = [
        'created_at', 'updated_at'
    ];
}
