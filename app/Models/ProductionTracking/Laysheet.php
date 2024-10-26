<?php

namespace App\Models\ProductionTracking;

use Illuminate\Database\Eloquent\Model;

class Laysheet extends Model
{
	protected $table = 'mbm_production.laysheet';
	protected $primaryKey = 'id';
    protected $guarded = [];

    protected $dates = [
        'created_at', 'updated_at'
    ];

    public function setSgGroupAttribute($value)
    {
        $this->attributes['sg_group'] = json_encode($value);
    }

    public function getSgGroupAttribute($value)
    {
        return json_decode($value);
    }

    public function setHistoryAttribute($value)
    {
        $this->attributes['history'] = json_encode($value);
    }

    public function getHistoryAttribute($value)
    {
        return json_decode($value);
    }

    public function rolls()
    {
        return $this->hasMany(LaysheetRoll::class,'ls_id','id')->orderBy('id','asc');
    }

    public function cut_plan()
    {
        return $this->belongsTo(CutPlanMaster::class,'cpm_id','id');
    }
    public function cut_plan_marker()
    {
        return $this->belongsTo(CutPlanMarker::class,'cp_marker_id','id');
    }

    public function cut_plan_marker_statement()
    {
        return $this->belongsTo(CutPlanMarkerStatement::class,'cpms_id','id');
    }

}
