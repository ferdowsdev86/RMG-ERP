<?php

namespace App\Http\Controllers\Hr;

use App\Http\Controllers\Controller;
use App\Models\Hr\Assessment;
use App\Models\Hr\AssessmentApproval;
use App\Models\Hr\EarnLeaveProcess;
use App\Models\Hr\HrAllGivenBenefits;
use App\Models\Hr\LeaveApproval;
use App\Models\Hr\MaternityLeave;
use App\Models\Hr\RecruitmentApproval;
use App\Models\Hr\WorkerRecruitment;
use App\User;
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

        // earn leave count
        $data['earnleaveCount'] = 0;
        if(auth()->user()->canany(['Earn Leave Process'])){
            $data['earnleaveCount'] = EarnLeaveProcess::select('id', 'status')
                ->whereIn('unit_id', auth()->user()->unit_permissions())
                ->where('status', 0)
                ->count();
        }
        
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

        if($type == 'earn-leave'){
            
            $elData = [];
            if(auth()->user()->canany(['Earn Leave Process'])){
                $getProcess = EarnLeaveProcess::getProcess();

                $data['layer'] = $getProcess->active_process??[];

                $unitId = unit_authorization_by_id()->pluck('hr_unit_id');
                $elData = EarnLeaveProcess::getStatusWiseElProcess();
                $data['getYear'] = collect($elData)->groupBy('year', true)->sortBy('year')->keys('year')->all();
                if(isset($request->year)){
                    $year = $request->year;
                }else{
                    $year = end($data['getYear']);
                }
                $elData = collect($elData)->where('year', $year);

                $data['year'] = $year;
                // $elData = collect($elData)->map(function($q){
                //     if(count($q->process) > 0){
                //         foreach($q->process as $pp){
                //             if(auth()->user()->canany([$pp->permission]) && $pp->status == 0){
                //                 return json_decode(json_encode((object) $q), FALSE);
                //             }
                //         }
                //     }
                //     return null;
                // });
                $data['elData'] = array_filter($elData->toArray());
                $data['unitGroup'] = collect($elData)->groupBy(['combine_year']);
                $approvUser = collect($elData)->pluck('updated_by')->toArray();
                $data['getUser'] = [];
                if(count(array_filter($approvUser)) > 0){
                    $data['getUser'] = User::select('id', 'name')->whereIn('id', $approvUser)->get()->keyBy('id');
                }
                
                $data['unit'] = unit_by_id();
            }
            
            return view('hr.payroll.earn-leave.process_index', $data);
        }
        return redirect('hr/approval');
    }
}
