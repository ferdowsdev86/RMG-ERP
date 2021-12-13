<?php

namespace App\Models\Hr;

use App\Models\Employee;
use Illuminate\Database\Eloquent\Model;

class LeaveApproval extends Model
{
    protected $table = 'hr_leave_approval';
    protected $guarded = [];

    public $timestamps = false;

    public function userfrom()
    {
        return $this->belongsTo(Employee::class, 'user_from', 'as_id');
    }
}
