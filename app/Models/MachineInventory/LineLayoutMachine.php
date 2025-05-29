<?php

namespace App\Models\MachineInventory;

use Illuminate\Database\Eloquent\Model;

class LineLayoutMachine extends Model
{
	protected $table = 'mbm_ie.line_layout_machines';
	protected $primaryKey = 'id';
    protected $guarded = [];

    protected $dates = [
        'created_at', 'updated_at'
    ];
}
