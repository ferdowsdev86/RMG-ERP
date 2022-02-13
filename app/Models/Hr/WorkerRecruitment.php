<?php

namespace App\Models\Hr;

use App\Models\ApprovalProcess;
use App\Models\Hr\Area;
use App\Models\Hr\Designation;
use App\Models\Hr\EmpType;
use App\Models\Hr\RecruitmentApproval;
use App\Models\Hr\Unit;
use App\Models\Hr\WorkerRecruitment;
use Illuminate\Database\Eloquent\Model;

class WorkerRecruitment extends Model
{
	protected $table = 'hr_worker_recruitment';
	protected $primaryKey = 'worker_id';
    protected $guarded = [];

    protected $dates = [
        'created_at', 'updated_at', 'worker_dob', 'worker_doj'
    ];
    
    protected static $process = ['module'=>'HR', 'name'=>'Recruitment Migration'];

    public static function checkRecruitmentWorker($data)
    {
    	return WorkerRecruitment::where('worker_nid', $data['worker_nid'])->exists();
    }

    public static function checkRecruitmentWorkerUpdate($data)
    {
        return WorkerRecruitment::where('worker_id', '!=', $data['worker_id'])->where('worker_nid', $data['worker_nid'])->exists();
    }

    public function employee_type()
    {
        return $this->belongsTo(EmpType::class, 'worker_emp_type_id', 'emp_type_id');
    }

    public function designation()
    {
        return $this->belongsTo(Designation::class, 'worker_designation_id', 'hr_designation_id');
    }

    public function unit()
    {
        return $this->belongsTo(Unit::class, 'worker_unit_id', 'hr_unit_id');
    }

    public function area()
    {
        return $this->belongsTo(Area::class, 'worker_area_id', 'hr_area_id');
    }

    public function process()
    {
        return $this->hasMany(RecruitmentApproval::class, 'recruit_id', 'worker_id');
    }

    // public function pending_process()
    // {
    //     return $this->process()->where('status', 0);
    // }

    public static function getProcess()
    {
        $module = WorkerRecruitment::$process;
        return ApprovalProcess::getApprovalProcessByNameModule($module);

    }
}
