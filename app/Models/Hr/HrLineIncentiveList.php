<?php

namespace App\Models\Hr;

use Illuminate\Database\Eloquent\Model;

class HrLineIncentiveList extends Model
{
    
    protected $table = 'hr_line_incentive_list';
    
    protected $fillable = [
        'unit_id',
        'line_id',
        'total_employee',
        'total_days',
        'rate',
        'buyers',
        'style_nos',
        'bill_date',
        'half',
        'half_date',
        'created_by',
        'efficiency_info',
        'avg_efficiency',
        'shift',
        'dates',
        'total_amount',
        'is_hr_confirm',
        'hr_confirm_comment',
        'hr_confirm_date',
        'is_audit_confirm',
        'audit_confirm_comment',
        'audit_confirm_date'
    ];
    
    public function unit()
    {
        return $this->belongsTo('App\Models\Hr\Unit', 'unit_id', 'hr_unit_id');
    }
    
    public function line()
    {
        return $this->belongsTo('App\Models\Hr\Line', 'line_id', 'hr_line_id');
    }
    
    public function allocations()
    {
        return $this->hasMany('App\Models\Hr\EmployeeAllocation', 'hr_line_incentive_list_id', 'id');
    }
}