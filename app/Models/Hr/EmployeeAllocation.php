<?php

namespace App\Models\Hr;

use Illuminate\Database\Eloquent\Model;

class EmployeeAllocation extends Model
{
	protected $table = 'employee_allocations';
	protected $primaryKey = 'id';
    protected $guarded = [];

    protected $dates = [
        'created_at', 'updated_at'
    ];
}
