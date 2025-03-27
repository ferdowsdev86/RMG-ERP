<?php

namespace App\Models\PmsModels;

use Illuminate\Database\Eloquent\Model;

class MonthlyCommonSalary extends Model
{
	protected $table = 'pms.monthly_common_salaries';
	protected $primaryKey = 'id';

    protected $dates = [
        'created_at', 'updated_at'
    ];

    protected $fillable = ['month','year','salary_data','created_by']; // Make sure it's fillable

    protected $casts = [
        'salary_data' => 'array', // Automatically encodes and decodes JSON
    ];
}
