<?php

namespace App\Models\Production;

use Awobaz\Compoships\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Model;

class PoPacking extends Model
{
	protected $table = 'mbm_production.pr_po_packing';
	protected $primaryKey = 'id';
    protected $guarded = [];

    protected $dates = [
        'created_at', 'updated_at'
    ];

    
}
