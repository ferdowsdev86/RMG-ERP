<?php

namespace App\Models\MachineInventory;

use Illuminate\Database\Eloquent\Model;

class OperationBreakdownChild extends Model
{
	protected $table = 'mbm_ie.operation_breakdown_child';
	protected $primaryKey = 'id';
    protected $guarded = [];

    protected $dates = [
        'created_at', 'updated_at'
    ];
}
