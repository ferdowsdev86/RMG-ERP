<?php

namespace App\Models\MachineInventory;

use Illuminate\Database\Eloquent\Model;

class LineLayoutMaster extends Model
{
	protected $table = 'mbm_ie.line_layout_master';
	protected $primaryKey = 'id';
    protected $guarded = [];

    protected $dates = [
        'created_at', 'updated_at'
    ];
}
