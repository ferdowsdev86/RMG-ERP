<?php

namespace App\Models\Hr;

use App\Models\ApprovalProcess;
use App\Models\Hr\EmployeeApproval;
use Illuminate\Database\Eloquent\Model;

class HrAllGivenBenefits extends Model
{
	protected $table = "hr_all_given_benefits";
    protected $guarded = [];

	public $timestamps = false;

    protected $appends = ['type'];

    protected static $process = ['module'=>'HR', 'name'=>'EOJ Approval'];

    public function getTypeAttribute()
    {
        $types = [
            '2' => 'Resign',
            '3' => 'Termination',
            '4' => 'Dismiss',
            '5' => 'Left',
            '7' => 'Death',
            '8' => 'Retirement'
        ];
        return $types[$this->benefit_on];
    }


    public static function storeBenefits($request)
    {

 		$data = new HrAllGivenBenefits();
 		$data->associate_id 			= $request['associate_id'];  	
 		$data->benefit_on   			= $request['benefit_on'];	
 		$data->suspension_days 			= $request['suspension_days']??0;   	
 		$data->earn_leave_amount    	= $request['earn_amount'];
 		$data->service_benefits 		= $request['service_benefits'];	
 		$data->subsistance_allowance 	= $request['subsistence_allowance']??0;	
 		$data->notice_pay   			= $request['notice_pay'];
 		$data->termination_benefits    	= $request['termination_benefits']??0;	
 		$data->death_reason   			= $request['death_reason']??'';	
 		$data->natural_death_benefits  	= $request['natural_death_benefits'];	
 		$data->on_duty_accidental_death_benefits  =  $request['on_duty_accidental_death_benefits'];
 		$data->save();

 		return 'success';
    }


    public function audit()
    {
        return $this->hasOne('App\Models\Audit\EndOfJobAudit','hr_end_of_job_id','id');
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
        $module = HrAllGivenBenefits::$process;
        return ApprovalProcess::getApprovalProcessByNameModule($module);

    }
}
