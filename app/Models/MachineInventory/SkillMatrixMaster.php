<?php

namespace App\Models\MachineInventory;

use Illuminate\Database\Eloquent\Model;

class SkillMatrixMaster extends Model
{
	protected $table = 'mbm_ie.skill_matrix_master';
	protected $primaryKey = 'id';
    protected $guarded = [];

    protected $dates = [
        'created_at', 'updated_at'
    ];
}
