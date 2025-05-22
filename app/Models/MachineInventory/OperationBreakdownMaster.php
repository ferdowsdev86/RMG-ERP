<?php

namespace App\Models\MachineInventory;

use Illuminate\Database\Eloquent\Model;

class OperationBreakdownMaster extends Model
{
	protected $table = 'mbm_ie.operation_breakdown_master';
	protected $primaryKey = 'id';
    protected $guarded = [];

    protected $dates = [
        'created_at', 'updated_at'
    ];
}
