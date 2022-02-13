<?php

namespace App\Models\Hr;

use App\Models\ApprovalProcess;
use App\Models\Employee;
use App\Models\Hr\Assessment;
use App\Models\Hr\AssessmentApproval;
use Illuminate\Database\Eloquent\Model;

class Assessment extends Model
{
	protected $table = 'hr_assessment';
	protected $primaryKey = 'id';
    protected $guarded = [];

    protected $dates = [
        'created_at', 'updated_at'
    ];
    protected static $process = ['module'=>'HR', 'name'=>'Assessment Approval'];
    
    public function process()
    {
        return $this->hasMany(AssessmentApproval::class, 'assessment_id', 'id');
    }

    public function employee()
    {
        return $this->hasOne(Employee::class, 'associate_id', 'associate_id');
    }

    public static function getProcess()
    {
        $module = Assessment::$process;
        return ApprovalProcess::getApprovalProcessByNameModule($module);

    }
}
