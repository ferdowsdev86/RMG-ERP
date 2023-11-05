<?php

namespace App\Models\ProductionTracking;

use Illuminate\Database\Eloquent\Model;

class CutPlanMarker extends Model
{
	protected $table = 'mbm_production.cut_plan_marker';
	protected $primaryKey = 'id';
    protected $guarded = [];

    protected $dates = [
        'created_at', 'updated_at'
    ];

    public function sizes()
    {
        return $this->hasMany(CutPlanMarkerSize::class,'cp_marker_id','id')->orderBy('id','asc');
    }
}
