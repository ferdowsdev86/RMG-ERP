<?php

namespace App\Http\Controllers\Merch\Approval;

use App\Http\Controllers\Controller;
use App\Models\Merch\Style;
use Illuminate\Http\Request;

class CommonApprovalController extends Controller
{
    public function index()
    {
        $getProcess = Style::getProcess();
        dd(getProcess);
        $data['layer'] = $getProcess->active_process??[];
        // return view('hr.payroll.end-of-job.process_index', $data);
    }
    public function list(Request $request)
    {
        $input = $request->all();

        $getProcess = HrAllGivenBenefits::getProcess();
        dd($getProcess);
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
        dd($data);
        return view('hr.payroll.end-of-job.process', $data);
    }
}
