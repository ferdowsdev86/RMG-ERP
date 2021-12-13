<?php

namespace App\Http\Controllers\Hr;

use App\Http\Controllers\Controller;
use App\Models\Hr\HrAllGivenBenefits;
use App\Models\Hr\LeaveApproval;
use App\Models\Hr\MaternityLeave;
use DB;
use Illuminate\Http\Request;

class ApprovalController extends Controller
{
    public function index()
    {
        // benefit count
        $benefits = HrAllGivenBenefits::with('process')->select('id', 'status', 'benefit_on')->where('status', 0)->get();
        $assessUnitData = collect($benefits)->map(function($q){
            if(count($q->process) > 0){
                foreach($q->process as $pp){
                    if(auth()->user()->canany([$pp->permission]) && $pp->status == 0){
                        return json_decode(json_encode((object) $q), FALSE);
                    }
                }
            }
            return null;
        });
        $data['typeWiseCount'] = collect($assessUnitData)
            ->groupBy('benefit_on', true)
            ->map(function($q){
                return $q->count();
            });
        
        // maternity count
        $queryData = MaternityLeave::with('process')->select('id', 'complete_status')
            ->where('complete_status', 0)->get();  
        $maternityData = collect($queryData)->map(function($q){
            if(count($q->process) > 0){
                foreach($q->process as $pp){
                    if(auth()->user()->canany([$pp->permission]) && $pp->status == 0){
                        return json_decode(json_encode((object) $q), FALSE);
                    }
                }
            }
            return null;
        });
        $data['maternityCount'] = count($maternityData);

        // leave count
        $asId = auth()->user()->employee->as_id;
        $data['leaveCount'] = LeaveApproval::where('user_from', $asId)->where('status', 0)->count();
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
        return view('hr.approval.index');
    }
}
