<?php

namespace App\Models\MachineInventory;

use Illuminate\Database\Eloquent\Model;

class NptProcessLibrary extends Model
{
	protected $table = 'mbm_ie.npt_process_library';
	protected $primaryKey = 'id';
    protected $guarded = [];

    protected $dates = [
        'created_at', 'updated_at'
    ];
}
