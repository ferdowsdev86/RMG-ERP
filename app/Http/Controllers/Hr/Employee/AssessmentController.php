<?php

namespace App\Http\Controllers\Hr\Employee;

use App\Exports\Hr\DailyReportExport;
use App\Http\Controllers\Controller;
use App\Models\ApprovalProcess;
use App\Models\Hr\Assessment;
use App\Models\Hr\AssessmentApproval;
use App\Models\Hr\Benefits;
use Maatwebsite\Excel\Facades\Excel;
use Carbon\Carbon;
use DB, Cache;
use Illuminate\Http\Request;

class AssessmentController extends Controller
{
    public function index(Request $request)
    {
        return view('hr.employee.assessment.index');
    }

    public function list(Request $request)
    {
        return view('hr.employee.assessment.list');
    }

    public function listReport(Request $request)
    {
        $input = $request->all();

        if($input['type'] == 'yearly'){
            $input['start_month'] = date('Y-01');
            $input['end_month'] = date('Y-12');
            if($input['year'] == null){
                $input['year'] = date('Y');
            }
            $input['type_category'] = $input['year'];
        }else{
            $year = $input['year'];
            if($input['type'] == 'half-year'){
                if($input['half_year'] == 'first_half'){
                    $input['start_month'] = date('Y-m', strtotime($year.'-01'));
                    $input['end_month'] = date('Y-m', strtotime($year.'-06'));
                }else{
                    $input['start_month'] = date('Y-m', strtotime($year.'-06'));
                    $input['end_month'] = date('Y-m', strtotime($year.'-12'));
                }
                $input['type_category'] = $input['half_year'];
            }

            if($input['type'] == 'quarter-year'){
                if($input['quarter_year'] == 'first_quarter'){
                    $input['start_month'] = date('Y-m', strtotime($year.'-01'));
                    $input['end_month'] = date('Y-m', strtotime($year.'-04'));
                }else if($input['quarter_year'] == 'second_quarter'){
                    $input['start_month'] = date('Y-m', strtotime($year.'-04'));
                    $input['end_month'] = date('Y-m', strtotime($year.'-08'));
                }else{
                    $input['start_month'] = date('Y-m', strtotime($year.'-08'));
                    $input['end_month'] = date('Y-m', strtotime($year.'-12'));
                }
            }
        }
        $result = $this->getAssessmentEmployeesData($input);
        if(isset($input['export'])){
            $filename = 'assessment report - '.$request['date'];
            $filename .= '.xlsx';
            return Excel::download(new DailyReportExport($result, 'assessment_list'), $filename);
        }
        return view('hr.employee.assessment.list_report', $result);
    }

    public function onReview(Request $request)
    {
        $input = $request->all();
        // return $input;
        
        $result = $this->getAssessmentEmployeesData($input);
        return view('hr.employee.assessment.on_review', $result);
    }

    public function initalStore(Request $request)
    {
        try {
            $input = $request->all();

            if(empty($request->assessment) || !is_array($request->assessment)){
                return response([
                    'msg' => 'Please select at least one associate.',
                    'status' => 'failed'
                ]);
            }
            if($input['type'] == 'yearly'){
                $input['start_month'] = date('Y-01');
                $input['end_month'] = date('Y-12');
                if($input['year'] == null){
                    $input['year'] = date('Y');
                }
                $input['type_category'] = $input['year'];
            }else{
                $year = $input['year'];
                if($input['type'] == 'half-year'){
                    if($input['half_year'] == 'first_half'){
                        $input['start_month'] = date('Y-m', strtotime($year.'-01'));
                        $input['end_month'] = date('Y-m', strtotime($year.'-06'));
                    }else{
                        $input['start_month'] = date('Y-m', strtotime($year.'-06'));
                        $input['end_month'] = date('Y-m', strtotime($year.'-12'));
                    }
                    $input['type_category'] = $input['half_year'];
                }

                if($input['type'] == 'quarter-year'){
                    if($input['quarter_year'] == 'first_quarter'){
                        $input['start_month'] = date('Y-m', strtotime($year.'-01'));
                        $input['end_month'] = date('Y-m', strtotime($year.'-04'));
                    }else if($input['quarter_year'] == 'second_quarter'){
                        $input['start_month'] = date('Y-m', strtotime($year.'-04'));
                        $input['end_month'] = date('Y-m', strtotime($year.'-08'));
                    }else{
                        $input['start_month'] = date('Y-m', strtotime($year.'-08'));
                        $input['end_month'] = date('Y-m', strtotime($year.'-12'));
                    }
                    $input['type_category'] = $input['quarter_year'];
                }

                if($input['type'] == 'range'){
                    $input['type_category'] = $input['issue'];
                }
            }
            $assessment = $request->assessment;
            $insert = [];
            $module = [];
            $module['name'] = 'Assessment Approval';
            $module['module'] = 'HR';
            $getProcess = ApprovalProcess::getApprovalProcessByNameModule($module);
            
            foreach ($assessment as $key => $v) {
                if(isset($v['status'])){

                    if($input['type'] == 'range'){
                        if($input['issue'] == 'doj'){
                            $input['start_month'] = $v['doj'];
                            if($v['doj'] > $input['end_month']){
                                continue;
                            }
                        }

                        if($input['start_month'] != null && $input['end_month'] != null){
                            if($input['start_month'] > $input['end_month']){
                                $input['start_month'] = $input['end_month'];
                            }
                        }else if($input['end_month'] == null){
                            $input['end_month'] =  $input['start_month'];
                        }
                    }
                    // assessment initial stage store
                    $insert[$key] = array(
                        'associate_id' => $key,
                        'type' => $input['type'],
                        'start_month' => $input['start_month'],
                        'end_month' => $input['end_month'],
                        'type_category' => $input['type_category'],
                        'comment' => $v['comment'],
                        'result' => $v['result'],
                        'final_comment' => $v['comment'],
                        'final_result' => $v['result'],
                        'status' => 0,
                        'created_by' => auth()->user()->id
                    );

                    if($getProcess == null){
                        $insert[$key]['status'] = 1; // approved
                    }
                }
            }
            
            if(count($insert) > 0){
                DB::table('hr_assessment')->insertOrIgnore($insert);
            }
            // assessment next label
            $processInsert = [];
            if($getProcess != null && count($getProcess->active_process) > 0){
                $empIds = array_keys($assessment);
                $getAssess = DB::table('hr_assessment')
                ->where('status', 0)
                ->whereIn('associate_id', $empIds)
                ->pluck('id', 'associate_id');
                foreach ($assessment as $key => $v) {
                    if(isset($v['status'])){
                        // process wise 
                        $firstStage = $getProcess->active_process[0];
                        $processInsert[$key] = [
                            'assessment_id' => $getAssess[$key],
                            'process_id' => $firstStage->id,
                            'user_id' => auth()->user()->id,
                            'status' => 0,
                            'position' => 1,
                            'stage_status' => $firstStage->serial,
                            'permission' => $firstStage->permission,
                        ]; 
                    }
                }
            }
            
            if(count($processInsert) > 0){
                DB::table('hr_assessment_approval')->insertOrIgnore($processInsert);
            }
            Cache::forget('assessment_approval_count');
            return response([
                'msg' => 'Successfully Proceeded for Approval!',
                'status' => 'success'
            ]);
        } catch (\Exception $e) {
            return response([
                'msg' => $e->getMessage(),
                'status' => 'error'
            ]);
        }
    }

    public function approvalPending()
    {
        return view('hr.employee.assessment.pending');
    }

    public function approvalIndex($value='')
    {
        $module = [];
        $module['name'] = 'Assessment Approval';
        $module['module'] = 'HR';
        $getProcess = ApprovalProcess::getApprovalProcessByNameModule($module);

        $data['layer'] = $getProcess->active_process??[];
        return view('hr.employee.assessment.process_index', $data);
    }

    public function approvalList(Request $request)
    {
        $input = $request->all();
        // dd($request->all());
        $module = [];
        $module['name'] = 'Assessment Approval';
        $module['module'] = 'HR';
        $getProcess = ApprovalProcess::getApprovalProcessByNameModule($module);
        // dd($input);
        $data['layer'] = $getProcess->active_process??[];
        // employee
        $employeeData = DB::table('hr_as_basic_info');
        $employeeDataSql = $employeeData->toSql();
        $getLastAssessment = DB::table('hr_assessment')
                ->distinct('associate_id')
                ->where('status', 1)
                ->orderBy('id', 'desc')
                ->get()
                ->keyBy('associate_id');
        $assessmentApproval = AssessmentApproval::get()->groupBy('assessment_id', true);

        $queryData = Assessment::
            select('hr_assessment.*', 'emp.as_name', 'emp.as_unit_id', 'emp.as_location', 'emp.as_designation_id', 'emp.as_department_id', 'emp.as_section_id', 'emp.as_subsection_id', 'emp.as_ot', 'emp.as_gender', 'emp.as_doj', 'emp.as_emp_type_id')
            ->where('hr_assessment.status', 0)
            ->leftjoin(DB::raw('(' . $employeeDataSql. ') AS emp'), function ($join) use ($employeeData) {
                $join->on('emp.associate_id', 'hr_assessment.associate_id')->addBinding($employeeData->getBindings());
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
        $getAssessment = $queryData->orderBy('hr_assessment.id','DESC')->get();
        $getGrade = designation_grade_by_id();
        $designation = designation_by_id();
        
        $getAssessment = collect($getAssessment)->map(function($q) use ($getGrade, $designation, $getLastAssessment, $assessmentApproval) {
            $designationGrade = $designation[$q->as_designation_id]['grade_id']??'';
            if($designationGrade == ''){
                $gradeSequence = 0;
                $gradeName = $designation[$q->as_designation_id]['hr_designation_grade']??'';
            }else{
                $gradeSequence = $getGrade[$designationGrade]->grade_sequence??0;
                $gradeName = $getGrade[$designationGrade]->grade_name??'';
            }
            $q->previous_status = $getLastAssessment[$q->associate_id]->status??1;
            $q->previous_assessment = $getLastAssessment[$q->associate_id]??[];
            $q->grade_sequence = $gradeSequence;
            $q->grade_name = $gradeName;
            $q->process = $assessmentApproval[$q->id]??[];
            return $q;
        });
        $getAssessment = collect($getAssessment)->sortByDesc(function ($d) {
            return $d->grade_sequence;
        });

        $assessmentData = collect($getAssessment)->map(function($q){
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
        });

        $data['unitGroupCount'] = collect($assessUnitData)
            ->groupBy('as_unit_id', true)
            ->map(function($q){
                return $q->count();
            });
        $data['getAssessment'] = array_filter($assessmentData->toArray());
        $data['unit_data'] = [];
        $data['unit'] = unit_by_id();
        $data['location'] = location_by_id();
        $data['designation'] = designation_by_id();
        $data['department'] = department_by_id();
        $data['section'] = section_by_id();
        $data['empType'] = emp_type_by_id();
        $data['input'] = $request->all();
        return view('hr.employee.assessment.process', $data);
    }

    public function processBulkApproval(Request $request)
    {
        if(empty($request->assessment) || !is_array($request->assessment)){
            return response([
                'msg' => 'Please select at least one associate.',
                'status' => 'error'
            ]);
        }
        DB::beginTransaction();
        try {
            $assessment = $request->assessment;
            $approvalProcess = collect($request->approval_process)->keyBy('permission');
            $approvalProcessKeys = array_keys($approvalProcess->toArray());
            
            // return ($request->all());
            $update = [];
            $insert = [];
            $final = [];
            foreach ($assessment as $key => $v) {
                if(isset($v['status'])){
                    $reApprovalProcess = AssessmentApproval::findOrFail($v['assess_process_id']);
                    
                    $appEmpType = $v['app_emp_type'] != null?(explode(',', $v['app_emp_type'])):[];
                    $finalLevel = 0;
                    if(in_array($v['emp_type'], $appEmpType)){
                        $finalLevel = 1;
                        // migrate employee

                        DB::table('hr_assessment')
                        ->where('id', $v['id'])
                        ->update([
                            'status'=> 1, 
                            'final_comment' => $v['comment'],
                            'final_result' => $v['result'],
                            'feedback_result' => $v['feedback'],
                        ]);

                    }else{
                        $nextPermission = $approvalProcessKeys[array_search($v['approval'],$approvalProcessKeys)+1];
                        $nextProcess = $approvalProcess[$nextPermission];
                        if($nextProcess != null){
                            $insert[] = array(
                                'assessment_id' => $reApprovalProcess->assessment_id,
                                'process_id' => $nextProcess['id'],
                                'user_id' => auth()->user()->id,
                                'status' => 0,
                                'position' => ($reApprovalProcess->position + 1),
                                'stage_status' => $nextProcess['serial'],
                                'permission' => $nextProcess['permission']
                            );
                        }
                        
                    }

                    // update process
                    $update[$key]['data'] = array(
                        'user_id' => auth()->id(),
                        'comment' => $v['comment'],
                        'result' => $v['result'],
                        'feedback_result' => $v['feedback'],
                        'status' => 1,

                    );
                    $update[$key]['id'] = $v['assess_process_id'];
                    
                }
            }

            // insert approval progress
            if(count($insert) > 0){
                $chunk = collect($insert)->chunk(200);
                foreach ($chunk as $key => $n) {        
                    DB::table('hr_assessment_approval')->insertOrIgnore(collect($n)->toArray());
                }
            }
            // update approval progress
            if(count($update) > 0){
                $this->buildUpdateQuery('hr_assessment_approval', $update);
            }
            Cache::forget('assessment_approval_count');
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

    public function getAssessmentEmployeesData($input)
    {
        // dd($input);
        $getEmployees = DB::table('hr_as_basic_info as b')
            ->select('b.as_id', 'b.as_name', 'b.associate_id', 'b.as_oracle_code', 'b.as_emp_type_id', 'b.as_unit_id', 'b.as_location', 'b.as_department_id', 'b.as_area_id', 'b.as_pic', 'b.as_gender', 'b.as_floor_id', 'b.as_line_id', 'b.as_section_id', 'b.as_subsection_id', 'b.as_designation_id',  'b.as_gender', 'b.as_pic', 'b.as_doj')
            ->whereIn('b.as_status',[1,6])
            ->whereIn('b.as_unit_id', auth()->user()->unit_permissions())
            ->whereIn('b.as_location', auth()->user()->location_permissions())
            ->when(!empty($input['unit']), function ($query) use($input){
                return $query->whereIn('b.as_unit_id',$input['unit']);
            })
            ->when(!empty($input['location']), function ($query) use($input){
                return $query->whereIn('b.as_location',$input['location']);
            })
            ->when(!empty($input['area']), function ($query) use($input){
               return $query->where('b.as_area_id',$input['area']);
            })
            ->when(!empty($input['department']), function ($query) use($input){
               return $query->where('b.as_department_id',$input['department']);
            })
            ->when(!empty($input['line_id']), function ($query) use($input){
               return $query->where('b.as_line_id', $input['line_id']);
            })
            ->when(!empty($input['floor_id']), function ($query) use($input){
               return $query->where('b.as_floor_id',$input['floor_id']);
            })
            ->when(isset($input['otnonot']) && $input['otnonot']!=null, function ($query) use($input){
               return $query->where('b.as_ot',$input['otnonot']);
            })
            ->when($input['emp_type']!=null, function ($query) use($input){
               return $query->whereIn('b.as_emp_type_id',$input['emp_type']);
            })
            ->when(!empty($input['section']), function ($query) use($input){
               return $query->where('b.as_section_id', $input['section']);
            })
            ->when(!empty($input['subSection']), function ($query) use($input){
               return $query->where('b.as_subsection_id', $input['subSection']);
            })
            ->get()
            ->keyBy('associate_id');

        $getGrade = designation_grade_by_id();
        $designation = designation_by_id();
        $query = DB::table('hr_assessment')
                ->distinct('associate_id');
            if(isset($input['report_by']) && $input['report_by'] == 'list'){
                $query->where('start_month', '>=', $input['start_month'])
                    ->where('end_month', '<=', $input['end_month'])
                    ->where('status', 1);
            }
            if(isset($input['report_by']) && $input['report_by'] == 'pending-list'){
                $query->where('start_month', '>=', $input['start_month'])
                    ->where('end_month', '<=', $input['end_month'])
                    ->where('status', 0);
            }
        $getAssessment = $query->orderBy('id', 'desc')->get()->keyBy('associate_id');

        $employees = collect($getEmployees)->map(function($q) use ($getGrade, $designation, $getAssessment, $input) {
            $designationGrade = $designation[$q->as_designation_id]['grade_id']??'';
            if($designationGrade == ''){
                $gradeSequence = 0;
                $gradeName = $designation[$q->as_designation_id]['hr_designation_grade']??'';
            }else{
                $gradeSequence = $getGrade[$designationGrade]->grade_sequence??0;
                $gradeName = $getGrade[$designationGrade]->grade_name??'';
            }
            $q->previous_status = $getAssessment[$q->associate_id]->status??1;
            $q->previous_assessment = $getAssessment[$q->associate_id]??[];
            $q->previous_review = $getAssessment[$q->associate_id]->status??0;
            $doj = date('Y-m-d', strtotime($q->as_doj));

            $q->service_length = Carbon::createFromFormat('Y-m-d', $doj)->diff(Carbon::now())->format('%y.%m years');
            $q->grade_sequence = $gradeSequence;
            $q->grade_name = $gradeName;
            if(isset($input['report_by']) && $input['report_by'] == 'pending-list'){
                if(isset($getAssessment[$q->associate_id]) && $getAssessment[$q->associate_id]->status == 0){
                    return $q;
                }
            }else{
                return $q;
            }
        });
        $employees = array_filter($employees->toArray());

        $data = collect($employees)->sortByDesc(function ($d) {
            return $d->grade_sequence;
        })->toArray();

        // report group section
        if(isset($input['report_format']) && isset($input['report_group'])){
            // dd($input);
            if(isset($input['report_cat']) && $input['report_cat'] != ''){
                $data = collect($data)->where('previous_review', $input['report_cat']);
            }
            $list = collect($data)
                ->groupBy($input['report_group'],true);
            if($input['report_format'] == 1){
                $list = $list->map(function($q){
                    $q = collect($q);
                    $sum  = (object)[];
                    $sum->total = $q->count();
                    $sum->assessmentCount = $q->where('previous_review', 1)->count();
                    $sum->pendingCount = $q->where('previous_review', 0)->count();
                    return $sum;
                })->all();
            }

            $result['data'] = $list;
        }else{
            $result['data'] = $data;
        }

        $unit = unit_by_id();
        $un = 'MBM Group';
        if(in_array($input['unit'], [1,4,5])){
            $un = 'MBM Garments Ltd.';
        }else if(count($input['unit']) == 1){
            $un = $unit[$input['unit']]['hr_unit_name']??'';
        }

        $result['input'] = $input;
        $result['format'] = $input['report_group']??'';
        $result['un'] = $un;
        $result['unit'] = $unit;
        $result['designation'] = designation_by_id();
        $result['department'] = department_by_id();
        $result['section'] = section_by_id();
        $result['subSection'] = subSection_by_id();
        $result['location'] = location_by_id();
        return $result;
    }
}
