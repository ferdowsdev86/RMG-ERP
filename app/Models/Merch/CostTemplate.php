<?php

namespace App\Models\Merch;

use App\Models\Merch\CostTemplate;
use Illuminate\Database\Eloquent\Model;

class CostTemplate extends Model
{
	protected $table = 'mr_cost_template';
	protected $primaryKey = 'id';
    protected $guarded = [];

    protected $dates = [
        'created_at', 'updated_at'
    ];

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
}
