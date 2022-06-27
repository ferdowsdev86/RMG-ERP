<?php

namespace App\Models\Merch;

use App\Models\Merch\CostTemplate;
use Illuminate\Database\Eloquent\Model;
use App\Models\Merch\CostTemplateCosting;
use App\Models\Merch\CostTemplateOpr;
use App\Models\Merch\CostTemplateSummary;
use DB;

class CostTemplate extends Model
{
    protected $table = 'mr_cost_template';
    protected $primaryKey = 'id';
    protected $guarded = [];

    protected $dates = [
        'created_at', 'updated_at'
    ];


    public function costTemplateCosting()
    {
        return $this->hasMany(CostTemplateCosting::class, 'cost_tem_id', 'id');
    }

    public function costTemplateOpr()
    {
        return $this->hasMany(CostTemplateOpr::class, 'cost_tem_id', 'id');
    }

    public function costTemplateSummary()
    {
        return $this->hasMany(CostTemplateSummary::class, 'cost_tem_id', 'id');
    }

    public static function createCostTemplate($value)
    {
        return CostTemplate::create([
            'name' => $value['name'],
            'total_fob' => $value['total_fob'],
            'total_confirm_fob' => $value['total_confirm_fob'],
            'confirm_date' => $value['confirm_date'],
            'remarks' => $value['remarks'],
            'stl_id' => $value['stl_id'],
            'created_by' => auth()->user()->id,
        ])->id;
    }

    public static function getTemplateIdWiseTemplateInfo($id)
    {
        $query = DB::table("mr_cost_template")
            ->select('id as stl_id', 'name as stl_no')
            ->where("id", $id);
            
        return $query->first();
    }
}
