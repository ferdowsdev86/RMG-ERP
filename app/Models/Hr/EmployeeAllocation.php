<?php

namespace App\Models\Hr;

use Illuminate\Database\Eloquent\Model;

class EmployeeAllocation extends Model
{
	protected $table = 'hr_line_incentive';
	protected $primaryKey = 'id';
    protected $guarded = [];

    protected $dates = [
        'created_at', 'updated_at'
    ];

    protected $casts = [
        'employees' => 'array',
    ];

}
