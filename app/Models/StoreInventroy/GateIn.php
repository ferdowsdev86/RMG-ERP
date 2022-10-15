<?php

namespace App\Models\StoreInventroy;

use Illuminate\Database\Eloquent\Model;

class GateIn extends Model
{
	protected $table = 'mbm_store_inventory.gate_in';
	protected $primaryKey = 'id';
    protected $guarded = [];

    protected $dates = [
        'created_at', 'updated_at'
    ];
}
