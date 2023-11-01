<?php

namespace App\Models\ProductionTracking;

use Illuminate\Database\Eloquent\Model;

class BundleCutSlip extends Model
{
	protected $table = 'mbm_production.bundle_cut_slips';
	protected $primaryKey = 'id';
    protected $guarded = [];
    protected $dates = [
        'created_at', 'updated_at'
    ];
}
