<?php

namespace App\Models\Merch;

use Illuminate\Database\Eloquent\Model;
use App\Models\Merch\CostTemplateCosting;
use App\Models\Merch\CostTemplateOpr;
use App\Models\Merch\CostTemplateSummary;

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
}
