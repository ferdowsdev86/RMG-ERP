<?php

namespace App\Models\Production;

use Illuminate\Database\Eloquent\Model;

class PrChallanAccessories extends Model
{
	protected $table = 'mbm_production.pr_challan_accessories';
	protected $primaryKey = 'id';
    protected $guarded = [];

    protected $dates = [
        'created_at', 'updated_at'
    ];

    
}
