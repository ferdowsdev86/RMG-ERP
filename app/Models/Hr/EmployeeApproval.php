<?php

namespace App\Models\Hr;

use Illuminate\Database\Eloquent\Model;

class EmployeeApproval extends Model
{
	protected $table = 'hr_employee_approval';
	protected $primaryKey = 'id';
    protected $guarded = [];

    protected $dates = [
        'created_at', 'updated_at'
    ];
}
