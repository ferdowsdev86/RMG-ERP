<?php

namespace App\Models\Merch;

use Illuminate\Database\Eloquent\Model;

class MrOrderBomOtherCosting extends Model
{
	protected $table = 'mr_order_bom_other_costing';
	protected $primaryKey = 'id';
    protected $guarded = [];

    protected $dates = [
        'created_at', 'updated_at'
    ];
}
