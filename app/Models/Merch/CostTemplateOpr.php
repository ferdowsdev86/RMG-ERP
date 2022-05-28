<?php

namespace App\Models\Merch;

use App\Models\Merch\CostTemplateOpr;
use Illuminate\Database\Eloquent\Model;

class CostTemplateOpr extends Model
{
	protected $table = 'mr_cost_template_opr';
	protected $primaryKey = 'id';
    protected $guarded = [];

    protected $dates = [
        'created_at', 'updated_at'
    ];

    public static function deleteCostTemplateOprByTemId($temId)
    {
        return CostTemplateOpr::where('cost_tem_id', $temId)->delete();
    }
}
