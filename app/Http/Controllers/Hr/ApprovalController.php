<?php

namespace App\Http\Controllers\Hr;

use App\Http\Controllers\Controller;
use App\Models\Hr\Assessment;
use App\Models\Hr\AssessmentApproval;
use App\Models\Hr\HrAllGivenBenefits;
use App\Models\Hr\LeaveApproval;
use App\Models\Hr\MaternityLeave;
use App\Models\Hr\RecruitmentApproval;
use App\Models\Hr\WorkerRecruitment;
use DB;
use Illuminate\Http\Request;

class ApprovalController extends Controller
{
    public function index()
    {
        // benefit count
        $data['typeWiseCount'] = typewise_approval_count();
        
        // maternity count
        $data['maternityCount'] = maternity_approval_count();

        // leave count
        $data['leaveCount'] = leave_approval_count();

        // Recruitment count
        $data['recruitCount'] = recruit_approval_count();

        // Assessment count
        $data['assessmentCount'] = assessment_approval_count();

        // dd($data);
        return view('hr.approval.index', $data);
    }

    public function process(Request $request, $type)
    {
        if($type == 2 || $type == 5){
            $getProcess = HrAllGivenBenefits::getProcess();
            $data['layer'] = $getProcess->active_process??[];
            $data['emp_status'] = $type;
            return view('hr.payroll.end-of-job.process_index', $data);
        }
        if($type == 6){
            $getProcess = MaternityLeave::getProcess();
            $data['layer'] = $getProcess->active_process??[];
            $data['emp_status'] = $type;

            return view('hr.approval.maternity.index', $data);
        }

        if($type == 'leave'){
            $data['type'] = $type;
            return view('hr.approval.leave.index', $data);
        }

        if($type == 'recruitment'){
            $getProcess = WorkerRecruitment::getProcess();
            $data['layer'] = $getProcess->active_process??[];
            return view('hr.recruitment.recruit.process_index', $data);
        }

        if($type == 'assessment'){
            $getProcess = Assessment::getProcess();

            $data['layer'] = $getProcess->active_process??[];
            return view('hr.employee.assessment.process_index', $data);
        }
        return view('hr.approval.index');
    }
}
