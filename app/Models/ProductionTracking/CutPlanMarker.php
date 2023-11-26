<?php

namespace App\Models\ProductionTracking;

use Illuminate\Database\Eloquent\Model;
use App\Models\ProductionTracking\CutPlanMarkerSize;
use App\Models\ProductionTracking\CutPlanMarkerStatement;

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
    public function statements()
    {
        return $this->hasMany(CutPlanMarkerStatement::class,'cp_marker_id','id')->orderBy('id','asc');
    }
}
