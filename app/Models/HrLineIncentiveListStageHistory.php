<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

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
    ];

    protected $casts = [
        'hr_confirm_date' => 'datetime',
        'audit_confirm_date' => 'datetime',
    ];
}
