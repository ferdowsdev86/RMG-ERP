<?php

namespace App\Models\MachineInventory;

use Illuminate\Database\Eloquent\Model;

class LineLayoutMachineOperation extends Model
{
	protected $table = 'mbm_ie.line_layout_machine_operations';
	protected $primaryKey = 'id';
    protected $guarded = [];

    protected $dates = [
        'created_at', 'updated_at'
    ];
}
