<?php

namespace App\Models\MachineInventory;

use Illuminate\Database\Eloquent\Model;

class MachineModel extends Model
{
	protected $table = 'mbm_ie.machine_model';
	protected $primaryKey = 'id';
    protected $guarded = [];

    protected $dates = [
        'created_at', 'updated_at'
    ];
}
