<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\User;

class HrLineIncentiveListStageHistory extends Model
{

    protected $table = 'hr_line_incentive_list_stage_history';

    protected $fillable = [
        'is_hr_confirm',
        'hr_confirm_comment',
        'hr_confirm_date',
        'is_audit_confirm',
        'audit_confirm_comment',
        'audit_confirm_date',
        'parent_id',
        'hr_by',
        'audit_by'
    ];

    protected $casts = [
        'hr_confirm_date' => 'datetime',
        'audit_confirm_date' => 'datetime',
    ];
    
    // Relationship to get parent stage history
    public function parent()
    {
        return $this->belongsTo(HrLineIncentiveListStageHistory::class, 'parent_id');
    }
    
    // Relationship to get child stage histories
    public function children()
    {
        return $this->hasMany(HrLineIncentiveListStageHistory::class, 'parent_id');
    }
    
    // Relationship to get HR user
    public function hrUser()
    {
        return $this->belongsTo(User::class, 'hr_by');
    }
    
    // Relationship to get Audit user
    public function auditUser()
    {
        return $this->belongsTo(User::class, 'audit_by');
    }
}