<?php

namespace App\Models\ProductionTracking;

use App\Models\Merch\MaterialColor;
use App\Models\Merch\OrderEntry;
use Illuminate\Database\Eloquent\Model;

class CutPlanOrderColorAchieveConumption extends Model
{
	protected $table = 'mbm_production.cut_plan_order_color_achieve_consumption';
	protected $primaryKey = 'id';
    protected $guarded = [];

    protected $dates = [
        'created_at', 'updated_at'
    ];

    public function cut_plan()
    {
        return $this->belongsTo(CutPlanMaster::class,'cpm_id','id');
    }
    public function order()
    {
        return $this->belongsTo(OrderEntry::class,'order_id','order_id');
    }
    public function color()
    {
        return $this->belongsTo(MaterialColor::class,'clr_id','clr_id');
    }

}
