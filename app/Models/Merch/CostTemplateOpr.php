<?php

namespace App\Models\Merch;

use Illuminate\Database\Eloquent\Model;

class CostTemplateOpr extends Model
{
	protected $table = 'mr_cost_template_opr';
	protected $primaryKey = 'id';
    protected $guarded = [];

    protected $dates = [
        'created_at', 'updated_at'
    ];
}
