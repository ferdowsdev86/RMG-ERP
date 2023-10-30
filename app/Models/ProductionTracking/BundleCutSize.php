<?php

namespace App\Models\ProductionTracking;

use Illuminate\Database\Eloquent\Model;

class BundleCutSize extends Model
{
	protected $table = 'mbm_production.bundle_cut_size';
	protected $primaryKey = 'id';
    protected $guarded = [];

    protected $dates = [
        'created_at', 'updated_at'
    ];
}
