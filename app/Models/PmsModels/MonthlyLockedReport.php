<?php

namespace App\Models\PmsModels;

use Illuminate\Database\Eloquent\Model;

class MonthlyLockedReport extends Model
{
	protected $table = 'pms.monthly_locked_report';
	protected $primaryKey = 'id';

    protected $dates = [
        'created_at', 'updated_at'
    ];

    protected $fillable = ['report_key', 'currency', 'month_year', 'report_data', 'created_by', 'updated_by']; // Make sure it's fillable

    protected $casts = [
        'report_data' => 'array'
    ];
}
