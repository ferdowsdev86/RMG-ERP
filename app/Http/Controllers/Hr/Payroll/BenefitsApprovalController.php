<?php

namespace App\Http\Controllers\Hr\Payroll;

use App\Http\Controllers\Controller;
use App\Jobs\ProcessUnitWiseSalary;
use App\Models\ApprovalProcess;
use App\Models\Employee;
use App\Models\Hr\EmployeeApproval;
use App\Models\Hr\HrAllGivenBenefits;
use App\Models\Hr\HrMonthlySalary;
use App\Notifications\Hr\EmployeeNotification;
use App\User;
use Carbon\Carbon;
use DB,Cache;
use Illuminate\Http\Request;

class BenefitsApprovalController extends Controller
{
    public function index()
    {
        $getProcess = HrAllGivenBenefits::getProcess();
        $data['layer'] = $getProcess->active_process??[];
        return view('hr.payroll.end-of-job.process_index', $data);
    }
    public function list(Request $request)
    {
        $input = $request->all();

        $getProcess = HrAllGivenBenefits::getProcess();
        // dd($getProcess);
        $data['layer'] = $getProcess->active_process??[];
        // employee
        $employeeData = DB::table('hr_as_basic_info');
        $employeeDataSql = $employeeData->toSql();
        

        $queryData = HrAllGivenBenefits::
            select('hr_all_given_benefits.*', 'emp.as_name', 'emp.as_unit_id', 'emp.as_location', 'emp.as_designation_id', 'emp.as_department_id', 'emp.as_section_id', 'emp.as_subsection_id', 'emp.as_ot', 'emp.as_gender', 'emp.as_doj', 'emp.as_emp_type_id', 'emp.as_id')
            ->where('hr_all_given_benefits.status', 0)
            ->leftjoin(DB::raw('(' . $employeeDataSql. ') AS emp'), function ($join) use ($employeeData) {
                $join->on('emp.associate_id', 'hr_all_given_benefits.associate_id')->addBinding($employeeData->getBindings());
            })->when(!empty($input['emp_status']), function ($query) use ($input) {
                return $query->whereIn('emp.as_status', $input['emp_status']);
            });
            $unitWiseData = clone $queryData;

            $queryData->when(!empty($input['unit']), function ($query) use ($input) {
                return $query->whereIn('emp.as_unit_id', $input['unit']);
            })
            ->when(!empty($input['location']), function ($query) use ($input) {
                return $query->whereIn('emp.as_location', $input['location']);
            })
            ->when(!empty($input['area']), function ($query) use ($input) {
                return $query->where('emp.as_area_id', $input['area']);
            })
            ->when(!empty($input['department']), function ($query) use ($input) {
                return $query->where('emp.as_department_id', $input['department']);
            })
            ->when(!empty($input['section']), function ($query) use ($input) {
                return $query->where('emp.as_section_id', $input['section']);
            })
            ->when(!empty($input['subSection']), function ($query) use ($input) {
                return $query->where('emp.as_subsection_id', $input['subSection']);
            })
            ->when(!empty($input['designation']), function ($query) use ($input) {
                return $query->where('emp.as_designation_id', $input['designation']);
            })
            ->when(!empty($input['otnonot']), function ($query) use ($input) {
                return $query->where('emp.as_ot', $input['otnonot']);
            })
            ->when(!empty($input['emp_type']), function ($query) use ($input) {
                return $query->whereIn('emp.as_emp_type_id', $input['emp_type']);
            });
        $getBenefit = $queryData->orderBy('hr_all_given_benefits.id','DESC')->get();
        $getGrade = designation_grade_by_id();
        $designation = designation_by_id();

        $benefitApproval = EmployeeApproval::where('approval_name', 'eoj')->get()->groupBy('as_id', true);
       
        $getBenefit = collect($getBenefit)->map(function($q) use ($getGrade, $designation, $benefitApproval) {
            $designationGrade = $designation[$q->as_designation_id]['grade_id']??'';
            if($designationGrade == ''){
                $gradeSequence = 0;
                $gradeName = $designation[$q->as_designation_id]['hr_designation_grade']??'';
            }else{
                $gradeSequence = $getGrade[$designationGrade]->grade_sequence??0;
                $gradeName = $getGrade[$designationGrade]->grade_name??'';
            }
            $doj = date('Y-m-d', strtotime($q->as_doj));
            $q->grade_sequence = $gradeSequence;
            $q->grade_name = $gradeName;
            if(isset($benefitApproval[$q->as_id])){
                $q->process = $benefitApproval[$q->as_id]??[];
                $processData = collect($benefitApproval[$q->as_id])->where('status',0)->first();
                if($processData != null){
                    $q->process_name = collect($processData)->only('permission')->values()->first();
                    $q->approval_id = collect($processData)->only('id')->values()->first();
                    $q->process_id = collect($processData)->only('process_id')->values()->first();
                }
                $q->service_length = Carbon::createFromFormat('Y-m-d', $doj)->diff(Carbon::now())->format('%y.%m Years');
                return $q;
            }
            
        })->all();
        $getBenefit = array_filter($getBenefit);
        // dd($getBenefit);
        $getBenefit = collect($getBenefit)->sortByDesc(function ($d) {
            return $d->grade_sequence;
        });

        $benefitData = collect($getBenefit)->map(function($q){
            if(count($q->process) > 0){
                foreach($q->process as $pp){
                    if(auth()->user()->canany([$pp->permission]) && $pp->status == 0){
                        return json_decode(json_encode((object) $q), FALSE);
                    }
                }
            }
            return null;
        });
        $assessUnitData = collect($unitWiseData->get())->map(function($q){
            if(count($q->process) > 0){
                foreach($q->process as $pp){
                    if(auth()->user()->canany([$pp->permission]) && $pp->status == 0){
                        return json_decode(json_encode((object) $q), FALSE);
                    }
                }
            }
            return null;
        })->all();
        $assessUnitData = array_filter($assessUnitData);
        
        $data['unitGroupCount'] = collect($assessUnitData)
            ->groupBy('as_unit_id', true)
            ->map(function($q){
                return $q->count();
            });
        
        $getBenefit = array_filter($benefitData->toArray());
        $employeeCount = collect($getBenefit)->count();
        $totalPayment = collect($getBenefit)->sum('total_amount');
        // dd($getBenefit);
        $data['getBenefit'] = $getBenefit;
        $data['employeeCount'] = $employeeCount;
        $data['totalPayment'] = $totalPayment;
        $data['unit_data'] = [];
        $data['unit'] = unit_by_id();
        $data['location'] = location_by_id();
        $data['designation'] = designation_by_id();
        $data['department'] = department_by_id();
        $data['section'] = section_by_id();
        $data['empType'] = emp_type_by_id();
        $data['input'] = $request->all();
        // dd($data);
        return view('hr.payroll.end-of-job.process', $data);
    }

    public function processBulkApproval(Request $request)
    {
        $input = $request->all();
        $userId = auth()->user()->id;
        // dd($input);
        DB::beginTransaction();
        try {
            $data = $request->data;
            $approvalProcess = collect($request->approval_process)->keyBy('permission');
            $approvalProcessKeys = array_keys($approvalProcess->toArray());
            $user = User::findOrFail($userId);
            $update = [];
            $insert = [];
            $final = [];
            foreach ($data as $key => $v) {
                if(isset($v['status'])){
                    $update[$key]['data'] = array(
                        'causer_id' => $userId,
                        'comment' => $input['comment']
                    );

                    $getProcess = EmployeeApproval::findOrFail($v['approval_id']);
                    // dd($getProcess);
                    $getBenefit = HrAllGivenBenefits::findOrFail($key);
                    $pendingProcess = $approvalProcess[$v['process_name']];
                    $appEmpType = explode(',', $pendingProcess['approval_emp_type']);
                    if($input['type'] == 'approval'){
                        if(in_array($v['emp_type'], $appEmpType)){
                            $getBenefit->update(['status' => 1, 'comment'=>$input['comment']]);
                        }else{
                            $nextPermission = $approvalProcessKeys[array_search($v['process_name'],$approvalProcessKeys)+1];
                            $nextProcess = $approvalProcess[$nextPermission];
                            
                            if($nextProcess != null){
                                $approval = array(
                                    'as_id' => $getProcess->as_id,
                                    'process_id' => $nextProcess['id'],
                                    'approval_name' => $getProcess->approval_name,
                                    'description' => $getProcess->description,
                                    'subject_type' => $getProcess->subject_type,
                                    'subject_id' => $getProcess->subject_id,
                                    'causer_type' => 'App\User',
                                    'causer_id' => $userId,
                                    'status' => 0,
                                    'position' => $nextPermission,
                                    'stage_status' => $nextProcess['serial'],
                                    'permission' => $nextProcess['permission']
                                );
                                $insert[] = $approval;
                                $approval['notifiable_type'] = $getProcess->approval_name;
                                
                                $user->notify(new EmployeeNotification($approval));
                            }
                            
                        }
                        $update[$key]['data']['status'] = 1;
                    }else{
                        $getBenefit->update(['status' => 2, 'comment'=>$input['comment']]);
                        $update[$key]['data']['status'] = 2;
                    }
                
                    // update process
                    $update[$key]['id'] = $v['approval_id'];
                    
                }
            }

            // insert approval progress
            if(count($insert) > 0){
                $chunk = collect($insert)->chunk(200);
                foreach ($chunk as $key => $n) {        
                    DB::table('hr_employee_approval')->insertOrIgnore(collect($n)->toArray());
                }
            }
            // update approval progress
            if(count($update) > 0){
                $this->buildUpdateQuery('hr_employee_approval', $update);
            }
            Cache::forget('typewise_approval_count');
            DB::commit();
            return response([
                'msg' => 'Successfully Proceeded for Approval!',
                'status' => 'success'
            ]);

        } catch (\Exception $e) {
            DB::rollback();
            // dd($e->getMessage());
            return response([
                'msg' => $e->getMessage(),
                'status' => 'error'
            ]);
        }
    }

    public function buildUpdateQuery($table, $update)
    {
        if(count($update) > 0){
            $chunked = array_chunk($update, 300);

            foreach ($chunked as $key => $part) {
                # code...
                $qr = "update ".$table." set ";
                $cases = []; 
                $ids = [];
                foreach ($part as $key => $val) {
                    $ids[] = $val['id'];
                    foreach ($val['data'] as $k => $v) {
                        $cases[$k][] =  "when ".$val['id']." then '".$v."'";
                    }
                }

                foreach ($cases as $k => $vl) {
                    if(collect($cases)->keys()->last() == $k){
                        $qr .= $k.' = case id '.implode(" ",$vl).' end ';
                    }else{
                        $qr .= $k.' = case id '.implode(" ",$vl).' end ,';
                    }
                }
                $qr .= " where id in (".implode(', ',$ids).")";

                DB::statement($qr);
            }
        }

        return 'success';

    }

    public function reProcess(Request $request)
    {
        $input = $request->all();
        // dd($input);
        $response['status'] = 'success';
        DB::beginTransaction();
        try {
            $getBenefit = HrAllGivenBenefits::findOrFail($input['id']);
            $flag = 0;
            // check re process active 
            if($input['benefit_on'] == 1){
                $getEmployee = Employee::select('as_id', 'as_unit_id')->where('associate_id', $getBenefit->associate_id)->first();
                // check previous status 5 or left
                if($getBenefit->benefit_on == 5 || $getBenefit->benefit_on == 2){
                    // check salary lock
                    $row['unit_id'] = $getEmployee->as_unit_id;
                    $row['month'] = date('m');
                    $row['year'] = date('Y');
                    // check lock month
                    $checkLock = monthly_activity_close($row);
                    if($checkLock == 1){
                        $flag = 1;
                        $response['message'] = 'This employee cannot be activated at this time, please contact the IT department';
                    }else{
                        $flag = 2;
                        $response['message'] = 'Successfully this employee On boarding, please reload/save job card';
                    }

                }else{
                    $flag = 1;
                    $response['message'] = 'This employee cannot be activated at this time, please contact the IT department';
                }
            }
            if($flag == 1){
                $response['status'] = 'error';
                return $response;
            }elseif($flag == 2){
                $getEmployee = Employee::findOrFail($getEmployee->as_id);
                $getEmployee->update(['as_status'=>1, 'as_status_date'=>null]);
                $getBenefit->delete();
                // HrMonthlySalary::where('as_id', $getEmployee->associate_id)
                //     ->where('month', date('m'))
                //     ->where('year', date('Y'))
                //     ->update(['emp_status'=>1]);
                $tableName = get_att_table($getEmployee->as_unit_id);
                $queue = (new ProcessUnitWiseSalary($tableName, date('m'), date('Y'), $getEmployee->as_id, date('d')))
                    ->delay(Carbon::now()->addSeconds(2));
                    dispatch($queue);
            }else{
                // employee update
                Employee::where('associate_id', $getBenefit->associate_id)
                    ->update(['as_status'=>$input['benefit_on'], 'as_status_date' => $input['status_date']]);

                // salary update
                $month = date('m', strtotime($getBenefit->status_date));
                $year = date('Y', strtotime($getBenefit->status_date));
                HrMonthlySalary::where('as_id', $getBenefit->associate_id)
                    ->where('month', $month)
                    ->where('year', $year)
                    ->update(['emp_status'=>$input['benefit_on']]);
                // benefit update
                $getBenefit->update(['benefit_on'=>$input['benefit_on'], 'status_date'=>$input['status_date'], 'status'=>0, 'initial_comment'=>$input['comment']]);

                // process for approval
                $getProcess = HrAllGivenBenefits::getProcess();
                if($getProcess != null && count($getProcess->active_process) > 0){
                    $firstStage = $getProcess->active_process[0];
                    $approval = [
                        'as_id' => $input['as_id'],
                        'process_id' => $firstStage->id,
                        'approval_name' => 'eoj',
                        'description' => emp_status_name($input['benefit_on']),
                        'subject_type' => 'App\Models\Hr\HrAllGivenBenefits',
                        'subject_id' => $getBenefit->id,
                        'causer_type' => 'App\User',
                        'causer_id' => auth()->user()->id,
                        'position' => 1,
                        'stage_status' => $firstStage->serial,
                        'permission' => $firstStage->permission,
                    ];

                    EmployeeApproval::insertOrIgnore($approval);
                    $approval['notifiable_type'] = 'eoj';
                    $user = User::findOrFail(auth()->user()->id);
                    $user->notify(new EmployeeNotification($approval));
                    
                    $response['message'] = 'Confirm to process, Now ready to next leave approval';
                }else{
                    $getBenefit->update(['status' => 1]);
                    $response['message'] = 'Re process done!';
                }
            }

            Cache::forget('typewise_approval_count');
            DB::commit();
            return $response;
        } catch (\Exception $e) {
            DB::rollback();
            $response['status'] = 'error';
            $response['message'] = $e->getMessage();
            return $response;
        }
    }
}
