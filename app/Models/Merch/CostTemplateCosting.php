<?php

namespace App\Models\Merch;

use App\Models\Merch\CostTemplateCosting;
use Illuminate\Database\Eloquent\Model;
use DB;

class CostTemplateCosting extends Model
{
	protected $table = 'mr_cost_template_costing';
	protected $primaryKey = 'id';
    protected $guarded = [];

    protected $dates = [
        'created_at', 'updated_at'
    ];

    public static function deleteCostTemplateCostingByTemId($temId)
    {
        return CostTemplateCosting::where('cost_tem_id', $temId)->delete();
    }

    public static function getTemplateIdWiseTemplateCosting($temId)
    {
        return DB::table('mr_cost_template_costing')
            ->where('cost_tem_id', $temId)
            ->get();
    }
}
