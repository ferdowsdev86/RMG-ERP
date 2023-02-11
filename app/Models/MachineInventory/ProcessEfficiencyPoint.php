<?php

namespace App\Models\MachineInventory;

use Illuminate\Database\Eloquent\Model;

class ProcessEfficiencyPoint extends Model
{
	protected $table = 'mbm_ie.process_efficiency_point';
	protected $primaryKey = 'id';
    protected $guarded = [];

    protected $dates = [
        'created_at', 'updated_at'
    ];
}
