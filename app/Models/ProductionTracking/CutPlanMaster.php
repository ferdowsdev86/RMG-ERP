<?php

namespace App\Models\ProductionTracking;

use Illuminate\Database\Eloquent\Model;

class CutPlanMaster extends Model
{
	protected $table = 'mbm_production.cut_plan_master';
	protected $primaryKey = 'id';
    protected $guarded = [];

    protected $dates = [
        'created_at', 'updated_at'
    ];

    public function setOrderDataAttribute($value)
    {
        $this->attributes['order_data'] = json_encode($value);
    }
    
    public function setClrDataAttribute($value)
    {
        $this->attributes['clr_data'] = json_encode($value);
    }

    public function getOrderDataAttribute($value)
    {
        return json_decode($value);
    }

    public function getClrDataAttribute($value)
    {
        return json_decode($value);
    }
}
