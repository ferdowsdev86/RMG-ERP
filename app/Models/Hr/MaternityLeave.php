<?php

namespace App\Models\Hr;

use App\Models\ApprovalProcess;
use App\Models\Hr\EmployeeApproval;
use App\Models\Hr\MaternityLeave;
use Illuminate\Database\Eloquent\Model;
use Spatie\Activitylog\Traits\LogsActivity;

class MaternityLeave extends Model
{
    use LogsActivity;

    protected $table = "hr_maternity_leave";

    protected $guarded = [];

    protected static $process = ['module'=>'HR', 'name'=>'Maternity Approval'];

    protected static $logAttributes = ['associate_id', 'unit_id', 'applied_date', 'edd', 'status', 'leave_from', 'leave_to', 'complete_status'];

    protected static $logName = 'maternity';
    protected static $logOnlyDirty = true;
    
    protected $dates = [
        'created_at', 'updated_at','leave_from','leave_to'
    ];


    public function medical()
    {
    	return $this->hasOne('App\Models\Hr\MaternityMedical','hr_maternity_leave_id','id');
    }
    

    public function payment()
    {
        return $this->hasOne('App\Models\Hr\MaternityPayment','hr_maternity_leave_id','id');
    }


    public function audit()
    {
        return $this->hasOne('App\Models\Audit\MaternityAudit','hr_maternity_leave_id','id');
    }


    public function employee()
    {
        return $this->belongsTo('App\Models\Employee','associate_id','associate_id');
    }

    public function process()
    {
        return $this->hasMany(EmployeeApproval::class, 'subject_id', 'id');
    }

    public static function getProcess()
    {
        $module = MaternityLeave::$process;
        return ApprovalProcess::getApprovalProcessByNameModule($module);

    }

    
}
