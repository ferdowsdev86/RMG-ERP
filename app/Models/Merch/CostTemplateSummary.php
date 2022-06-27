<?php

namespace App\Models\Merch;

use App\Models\Merch\CostTemplateSummary;
use Illuminate\Database\Eloquent\Model;
use DB;

class CostTemplateSummary extends Model
{
	protected $table = 'mr_cost_template_summary';
	protected $primaryKey = 'id';
    protected $guarded = [];

    protected $dates = [
        'created_at', 'updated_at'
    ];

    public static function deleteCostTemplateSummaryByTemId($temId)
    {
        return CostTemplateSummary::where('cost_tem_id', $temId)->delete();
    }

    public static function getTempIdWiseTempOtherCosting($temId, $status=null)
    {
        $query = DB::table('mr_cost_template_summary')
            ->where('cost_tem_id', $temId);
        if($status != null){
            $query->where('status', $status);
        }
        return $query->first();
    }
}
