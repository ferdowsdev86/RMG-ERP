<?php

namespace App\Models\MachineInventory;

use Illuminate\Database\Eloquent\Model;

class GradePointSalary extends Model
{
	protected $table = 'mbm_ie.grade_point_salary';
	protected $primaryKey = 'id';
    protected $guarded = [];

    protected $dates = [
        'created_at', 'updated_at'
    ];
}
