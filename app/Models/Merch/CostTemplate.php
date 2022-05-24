<?php

namespace App\Models\Merch;

use Illuminate\Database\Eloquent\Model;

class CostTemplate extends Model
{
	protected $table = 'mr_cost_template';
	protected $primaryKey = 'id';
    protected $guarded = [];

    protected $dates = [
        'created_at', 'updated_at'
    ];
}
