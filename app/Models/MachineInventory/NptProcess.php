<?php

namespace App\Models\MachineInventory;

use Illuminate\Database\Eloquent\Model;

class NptProcess extends Model
{
	protected $table = 'mbm_ie.npt_process';
	protected $primaryKey = 'id';
    protected $guarded = [];

    protected $dates = [
        'created_at', 'updated_at'
    ];
}
