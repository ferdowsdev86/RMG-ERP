<?php

namespace App\Models\ProductionTracking;

use Illuminate\Database\Eloquent\Model;
use App\Models\ProductionTracking\CutPlanMarkerStatementSize;

class CutPlanMarkerStatement extends Model
{
	protected $table = 'mbm_production.cut_plan_marker_statement';
	protected $primaryKey = 'id';
    protected $guarded = [];

    protected $dates = [
        'created_at', 'updated_at'
    ];

    public function getShadesAttribute($value)
    {
        return $value ? json_decode($value) : [];
    }

    public function sizes()
    {
        return $this->hasMany(CutPlanMarkerStatementSize::class,'cp_marker_st_id','id')->orderBy('id','asc');
    }
}
