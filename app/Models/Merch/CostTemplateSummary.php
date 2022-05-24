<?php

namespace App\Models\Merch;

use Illuminate\Database\Eloquent\Model;

class CostTemplateSummary extends Model
{
	protected $table = 'mr_cost_template_summary';
	protected $primaryKey = 'id';
    protected $guarded = [];

    protected $dates = [
        'created_at', 'updated_at'
    ];
}
