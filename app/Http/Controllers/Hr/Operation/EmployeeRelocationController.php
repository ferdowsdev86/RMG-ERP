<?php

namespace App\Http\Controllers\Hr\Operation;

use App\Http\Controllers\Controller;
use App\Packages\QueryExtra\QueryExtra;
use Carbon\Carbon;
use Carbon\CarbonPeriod;
use DB, Validator;
use Illuminate\Http\Request;

class EmployeeRelocationController extends Controller
{
    public function index()
    {
        $data['unitList']  = collect(unit_by_id())->whereNotIn('hr_unit_id', [4,5,9,16])->whereIn('hr_unit_id', auth()->user()->unit_permissions())->sortBy('hr_unit_id')->values();
        $data['locationList']  = collect(location_by_id())->whereIn('hr_location_id', auth()->user()->location_permissions())->pluck('hr_location_short_name', 'hr_location_id');
        $data['areaList']  = collect(area_by_id())->pluck('hr_area_name', 'hr_area_id');
        $data['empType']  = collect(emp_type_by_id())->pluck('hr_emp_type_name', 'emp_type_id');
        $data['department']  = collect(department_by_id())->values();
        $data['designation']  = collect(designation_by_id())->where('hr_designation_status', 1)->whereIn('hr_designation_emp_type', [1,2])->values();
        $data['section']  = collect(section_by_id())->values();
        $data['empStatus']  = ['1'=>'Active', '6'=>'Maternity', '2'=>'Resign', '5'=>'Left'];
        $data['salary_show_flag'] = auth()->user()->can('Salary Report');
        // new department, section, subsection
        $data['new_department'] = DB::table('hr_department_new')
            ->select('hr_department_id', 'hr_department_name')
            ->whereNoTNull('hr_department_name')
            ->where('hr_department_name', '!=', '')
            ->orderBy('sequence', 'asc')
            ->get()->toArray();
        $data['new_section'] = DB::table('hr_section_new')
            ->select('hr_section_id', 'hr_section_name')
            ->whereNoTNull('hr_section_name')
            ->where('hr_section_name', '!=', '')
            ->get()->toArray();
        $data['new_subsection'] = DB::table('hr_subsection_new')
            ->select('hr_subsection_id', 'hr_subsection_name')
            ->whereNoTNull('hr_subsection_name')
            ->where('hr_subsection_name', '!=', '')
            ->get()->toArray();
        $data['newDepartmentByKey'] = collect($data['new_department'])->pluck('hr_department_name', 'hr_department_id');
        $data['newSectionByKey'] = collect($data['new_section'])->pluck('hr_section_name', 'hr_section_id');
        $data['newSubSectionByKey'] = collect($data['new_subsection'])->pluck('hr_subsection_name', 'hr_subsection_id');
        // dd($data);
        return view('hr.operation.employee_relocation', compact('data'));
    }

    public function sectionLoad(Request $request)
    {
        // dd($request->all());
        try {
            $fields = json_decode($request->fields);
            $value = $fields->{$request->current_section}??null;
            $field = '';
            $status = '';
            $table = $request->next_section;
            $directFlag = 0;
            $getData = [];
            if($request->next_section == 'hr_section') {
                $field = 'hr_section_department_id';
                $status = 'hr_section_status';
                $directFlag = 1;
            } else if($request->next_section == 'hr_subsection') {
                $field = 'hr_subsec_section_id';
                $status = 'hr_subsec_status';
                $directFlag = 1;
            } else if($request->next_section == 'hr_line') {
                $field = 'hr_line_unit_id';
                $status = 'hr_line_status';
                $directFlag = 1;
            }
            if($directFlag == 1) {
                $getData = DB::table($table)
                    ->where($status, 1)
                    ->where($field, $value)
                    ->get();
            }

            if(in_array($request->next_section, ['hr_section_new', 'set_section_new'])) {
                $field = 'department_id';
                $status = 'hr_section_status';
                $getData = DB::table('hr_department_section as ds')
                    ->select('sn.hr_section_id', 'sn.hr_section_name')
                    ->leftJoin('hr_section_new as sn', 'ds.section_id', '=', 'sn.hr_section_id')
                    ->where('ds.department_id', $value)
                    ->where("sn.$status", 1)
                    ->distinct()
                    ->get();

            }else if(in_array($request->next_section, ['hr_subsection_new', 'set_subsection_new'])) {
                $field = 'department_id';
                $status = 'hr_subsection_status';
                if($request->next_section == 'set_subsection_new') {
                    $department_id = $fields->set_department_id??null;
                }else {
                    $department_id = $fields->new_department_id??null;
                }
                // dd($value);
                $getData = DB::table('hr_section_subsection as ss')
                    ->select('sn.hr_subsection_id', 'sn.hr_subsection_name')
                    ->leftJoin('hr_subsection_new as sn', 'ss.sub_section_id', '=', 'sn.hr_subsection_id')
                    
                    ->when(!empty($department_id), function ($query) use ($department_id) {
                        return $query->where('ss.department_id', $department_id);
                    })
                    ->where('ss.section_id', $value)
                    ->where("sn.$status", 1)
                    ->distinct()
                    ->get();

            }
            // dd($getData);
            if($field == null || $value == null) {
                // something wrong
            }
            return response()->json([
                'type' => 'success',
                'values' => $getData
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'type' => 'error',
                'values' => $e->getMessage()
            ]);
        }
    }

    public function employeeLoad(Request $request)
    {
        // dd($request->all());
        try {
            $getGrade = designation_grade_by_id();
            $getDesignation = designation_by_id();
            $getDepartment = department_by_id();
            $getSection = section_by_id();
            $getUnit = unit_by_id();
            $getLocation = location_by_id();
            $getLine = line_by_id();
            $getFloor = floor_by_id();
            $getSubSection = subSection_by_id();
            $getArea = area_by_id();
            $getEmpType = emp_type_by_id();
            $departmentHeadStatus = 0;
            $dGradeSeqNo = 0;
            $accessIds = [183, 84, 18];
            $secondAccessIds = [85,183, 84, 18];
            $topManagement = config('base.top_management_salary');
            $overallSalaryAccess = auth()->user()->can('Salary Report');
            $managementSalaryAccess = auth()->user()->can('Management Salary Access');
            // dd($overallSalaryAccess, $topManagement, $managementSalaryAccess);
            // department, section, subsection new
            $newDepartment = DB::table('hr_department_new')
                ->where('hr_department_name', '!=', '')
                ->whereNoTNull('hr_department_name')
                ->pluck('hr_department_name', 'hr_department_id');
            $newSection = DB::table('hr_section_new')
                ->where('hr_section_name', '!=', '')
                ->whereNoTNull('hr_section_name')
                ->pluck('hr_section_name', 'hr_section_id');
            $newSubSection = DB::table('hr_subsection_new')
                ->where('hr_subsection_name', '!=', '')
                ->whereNoTNull('hr_subsection_name')
                ->pluck('hr_subsection_name', 'hr_subsection_id');
            // dd($newDepartment, $newSection, $newSubSection);
            $user = auth()->user();
            if (!$user->can('Attendance Report') && $user->can('Department Head')) {
                $departmentHeadStatus = 1;
                $departId = $user->employee->as_department_id;
                $desigId = $user->employee->as_designation_id;
                $dGradeSeqNo = $getDesignation[$desigId]['grade_sequence']??0;
                $filter_data = [];

                if (!$request->filled('as_department_id')) {
                    $filter_data['as_department_id'] = collect($getDepartment)
                        ->where('hr_department_id', $departId)
                        ->pluck('hr_department_id')
                        ->values();
                }

                if (!$request->filled('as_section_id')) {
                    $filter_data['as_section_id'] = collect($getSection)
                        ->where('hr_section_department_id', $departId)
                        ->pluck('hr_section_id')
                        ->values();
                }

                $request->merge($filter_data);
            }

            if(isset($input['designation']) && count($input['designation']) == 1 && isset($input['designation_condition'])){

                $dGradeSequence = $getDesignation[$input['designation'][0]]['grade_sequence']??0;
                $input['designation_sequence'] = $dGradeSequence;

                //
                if($input['designation_condition'] == '-' && isset($input['to_designation'])){

                    $toDGradeSequence = $getDesignation[$input['to_designation']]['grade_sequence']??0;
                    $input['to_designation_sequence'] = $toDGradeSequence;
                }
            }

            $query = DB::table('hr_as_basic_info as b')
                ->select('b.as_id', 'b.associate_id as id', 'b.as_name as name', 'b.as_status AS emp_status', 'b.as_status_date', 'b.as_ot AS ot_status', 'b.as_gender as gender', 'b.as_pic', 'b.as_emp_type_id', 'b.as_designation_id', 'b.as_department_id', 'b.as_section_id', 'b.as_subsection_id', 'b.new_department_id', 'b.new_section_id', 'b.new_subsection_id', 'b.as_oracle_code', 'b.as_doj', 'b.as_line_id', 'b.as_floor_id', 'b.temp_id', 'b.as_oracle_sl', 'b.as_area_id', 'b.as_unit_id', 'b.as_location', 'b.as_rfid_code as rfid', 'b.as_shift_id as shift', 'b.as_contact as phone', 'b.shift_roaster_status as roster_status', 'b.as_dob as dob',
                    'ben.ben_as_id', 'ben.ben_current_salary as salary', 'ben.bank_no', 'ben.bank_name', 'ben.ben_cash_amount as cash_payable', 'ben.ben_bank_amount as bank_payable', 'ben.ben_tds_amount'
                )
                ->whereIn('b.as_unit_id', auth()->user()->unit_permissions())
                ->whereIn('b.as_location', auth()->user()->location_permissions())
                ->leftJoin('hr_benefits as ben', 'b.associate_id', 'ben.ben_as_id');
            if(!empty($request->unit_id)){
                $query->where('b.as_unit_id', $request->unit_id);
            }
            if(!empty($request->as_line_id)){
                $query->where('b.as_line_id', $request->as_line_id);
            }
            if(!empty($request->as_department_id)){
                $query->where('b.as_department_id', $request->as_department_id);
            }

            if(!empty($request->as_section_id)){
                $query->where('b.as_section_id', $request->as_section_id);
            }

            if(!empty($request->as_subsection_id)){
                $query->where('b.as_subsection_id', $request->as_subsection_id);
            }

            if(!empty($request->new_department_id)){
                $query->where('b.new_department_id', $request->new_department_id);
            }

            if(!empty($request->new_section_id)){
                $query->where('b.new_section_id', $request->new_section_id);
            }

            if(!empty($request->new_subsection_id)){
                $query->where('b.new_subsection_id', $request->new_subsection_id);
            }

            if(!empty($request->otnonot)){
                $query->where('b.as_ot', $request->otnonot);
            }

            if(!empty($request->emp_status)){
                $query->where('b.as_status', $request->emp_status);
            } else{
                $query->whereIn('b.as_status', [1,6]);
            }
            
            $employees = $query->get()->map(function($q)use($getGrade, $getDesignation, $getDepartment, $getSection, $getSubSection, $getUnit, $getLocation, $getLine, $getFloor, $getArea, $getEmpType, $newDepartment, $newSection, $newSubSection, $accessIds, $secondAccessIds, $topManagement, $overallSalaryAccess, $managementSalaryAccess){
                $designationGrade = $getDesignation[$q->as_designation_id]['grade_id']??'';
                $gradeSequence = $getDesignation[$q->as_designation_id]['grade_sequence']??0;
                if($designationGrade == ''){
                    $gradeName = '';
                }else{
                    $gradeName = $getGrade[$designationGrade]->grade_name??'';
                }

                $unitSequence = 1;
                if($q->as_unit_id == 1){
                    $unitSequence = 7;
                }elseif($q->as_unit_id == 4){
                    $unitSequence = 6;
                }elseif($q->as_unit_id == 5){
                    $unitSequence = 5;
                }elseif($q->as_unit_id == 2){
                    $unitSequence = 4;
                }elseif($q->as_unit_id == 3){
                    $unitSequence = 3;
                }elseif($q->as_unit_id == 8){
                    $unitSequence = 2;
                }

                $q->unit_sequence = $unitSequence;
                $q->ot_nonot = ($q->ot_status == 1?'OT':'Non-OT');
                $q->doj = date('Y-m-d', strtotime($q->as_doj));

                $q->unit  = $getUnit[$q->as_unit_id]['hr_unit_short_name']??'';
                $q->location  = $getLocation[$q->as_location]['hr_location_short_name']??'';
                $q->designation = $getDesignation[$q->as_designation_id]['hr_designation_name']??'';
                $q->department = $getDepartment[$q->as_department_id]['hr_department_name']??'';
                $q->section = $getSection[$q->as_section_id]['hr_section_name']??'';
                $q->sub_section = $getSubSection[$q->as_subsection_id]['hr_subsec_name']??'';
                $q->line = $getLine[$q->as_line_id]['hr_line_name']??'';
                $q->floor = $getFloor[$q->as_floor_id]['hr_floor_name']??'';
                $q->employee_type = $getEmpType[$q->as_emp_type_id]['hr_emp_type_name']??'';

                $q->serial = $q->as_oracle_sl.$q->temp_id;
                $doj = date('Y-m-d', strtotime($q->as_doj));
                $dob = date('Y-m-d', strtotime($q->dob));
                if(!in_array($q->emp_status, [1,6])){
                    $q->service_length = Carbon::createFromFormat('Y-m-d', $doj)->diff($q->as_status_date)->format('%y years, %m months, %d days');
                    $q->service_count = Carbon::createFromFormat('Y-m-d', $doj)->diff($q->as_status_date)->format('%y.%M%D');
                }else{
                    $q->service_length = Carbon::createFromFormat('Y-m-d', $doj)->diff(Carbon::now())->format('%y years, %m months, %d days');
                    $q->service_count = Carbon::createFromFormat('Y-m-d', $doj)->diff(Carbon::now())->format('%y.%M%D');
                }
                $q->actual_salary = $q->salary;

                $q->grade_sequence = $gradeSequence;
                $q->grade_name = $gradeName;
                if(in_array($q->id, ['96F010023B', '15G999901Q'])){
                    if(in_array(auth()->user()->id, $accessIds) && $q->id == '96F010023B'){
                        $q->salary = 850000;
                    }elseif(in_array(auth()->user()->id, $secondAccessIds) && $q->id == '15G999901Q'){
                        $q->salary = 900000;
                    }else{
                        $q->salary = 0;
                    }
                }

                // salary restriction
                $isTopManagement = in_array($q->id, $topManagement);

                if (
                    ($isTopManagement && !$managementSalaryAccess) ||
                    !$overallSalaryAccess
                ) {
                    $q->salary = 0;
                }
                $q->new_department = $newDepartment[$q->new_department_id]??null;
                $q->new_section = $newSection[$q->new_section_id]??null;
                $q->new_subsection = $newSubSection[$q->new_subsection_id]??null;
                $q->checked = false;
                $q->_hl_new_department = false;
                $q->_hl_new_section = false;
                $q->_hl_new_subsection = false;
                $q->set_department_id = null;
                $q->set_section_id = null;
                $q->set_subsection_id = null;
                return $q;
            });
            $employees = $employees
                ->sortByDesc(fn ($e) => $e->grade_sequence . $e->actual_salary)
                ->values();
            // dd($employees);
            return response()->json([
                'type' => 'success',
                'employees' => $employees
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'type' => 'error',
                'message' => $e->getMessage()
            ]);
        }
    }

    public function save(Request $request)
    {
        // dd($request->all());
        $validator = Validator::make($request->all(), [
            // 'as_ids' => 'required|array|min:1',
            // 'as_ids.*' => 'required|string',

            'fields' => 'required|array',

            // ONLY allowed update fields
            'fields.set_department_id' => 'nullable|integer|exists:hr_department_new,hr_department_id',
            // 'fields.set_section_id'    => 'nullable|integer|exists:hr_section_new,hr_section_id',
            // 'fields.set_subsection_id' => 'nullable|integer|exists:hr_subsection_new,hr_subsection_id',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'type'    => 'error',
                'message' => $validator->errors()->first(),
            ], 422);
        }

        $updatedRecords = collect($request->employees)->filter(function ($row) {
            return !empty($row['_hl_new_department'])
                || !empty($row['_hl_new_section'])
                || !empty($row['_hl_new_subsection']);
        });
        $updateData = [];
        $activityLogs = [];
        $now = now();
        $userId = auth()->id();
        foreach ($updatedRecords as $key => $emp) {
            if(!is_array($emp)){
                $emp = (array)$emp;
            }
            $upRecord = [];
            if($emp['_hl_new_department']) {
                $upRecord['new_department_id'] = $emp['set_department_id']??null;
            }
            if($emp['_hl_new_section']) {
                $upRecord['new_section_id'] = $emp['set_section_id']??null;
            }
            if($emp['_hl_new_subsection']) {
                $upRecord['new_subsection_id'] = $emp['set_subsection_id']??null;
            }
            // activity
            $activityLogs[] = [
                'log_name' => 'employee relocation',
                'description' => 'updated',
                'subject_type' => "App\Models\Employee",
                'subject_id' => $emp['as_id'],
                'causer_type' => get_class(auth()->user()),
                'causer_id' => $userId,
                'properties' => json_encode([
                    'as_id' => $emp['as_id'],
                    'changes' => $upRecord
                ]),
                'created_at' => $now,
                'updated_at' => $now,
            ];
            $upRecord['updated_by'] = $userId;
            $upRecord['updated_at'] = $now;
            $updateData[] =
            [
                'data' => $upRecord,
                'keyval' => $emp['as_id']
            ];
        }
        
        if (empty($updateData)) {
            return response()->json([
                'success' => false,
                'type'    => 'warning',
                'message' => 'No relocation fields provided',
            ], 400);
        }
        // dd($updateData);
        DB::beginTransaction();

        try {
            /*DB::table('hr_as_basic_info')
                ->whereIn('as_id', $asIds)
                ->update($updateData);*/
            $chunkUpdate = array_chunk($updateData, 60);
            foreach ($chunkUpdate as $key => $update) {
                if(count($update) > 0){
                    (new QueryExtra)
                    ->table('hr_as_basic_info')
                    ->whereKey('as_id')
                    ->bulkup($update);
                }
            }

            // update activity log
            foreach (array_chunk($activityLogs, 60) as $chunk) {
                DB::table('activity_log')->insert($chunk);
            }

            DB::commit();

            return response()->json([
                'success' => true,
                'type'    => 'success',
                'message' => 'Employee relocation updated successfully',
            ]);

        } catch (\Throwable $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'type'    => 'error',
                'message' => $e->getMessage(),
            ], 500);
        }
    }
}
