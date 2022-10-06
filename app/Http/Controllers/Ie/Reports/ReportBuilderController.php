<?php

namespace App\Http\Controllers\Ie\Reports;

use App\Exports\Hr\SalarySheetExport;
use App\Http\Controllers\Controller;
use App\Models\Hr\Benefits;
use App\Repository\Hr\EmployeeRepository;
use App\Repository\Hr\SalaryRepository;
use Carbon\Carbon;
use Carbon\CarbonPeriod;
use DB, Excel, DateInterval, DatePeriod;
use Illuminate\Http\Request;

class ReportBuilderController extends Controller
{
    protected $salary;
    protected $employee;
    public function __construct(SalaryRepository $salary, EmployeeRepository $employee)
    {
        ini_set('zlib.output_compression', 1);
        $this->salary = $salary;
        $this->employee = $employee;
    }
    public function index(Request $request)
    {
        $data['input'] = $request->all();
        $data['unitList']  = collect(unit_authorization_by_id())->pluck('hr_unit_short_name', 'hr_unit_id');
        $data['locationList']  = collect(location_by_id())->whereIn('hr_location_id', auth()->user()->location_permissions())->pluck('hr_location_short_name', 'hr_location_id');
        $data['areaList']  = collect(area_by_id())->pluck('hr_area_name', 'hr_area_id');
        $data['empType']  = collect(emp_type_by_id())->pluck('hr_emp_type_name', 'emp_type_id');
        $data['department']  = collect(department_by_id())->values();
        $data['designation']  = collect(designation_by_id())->where('hr_designation_status', 1)->whereIn('hr_designation_emp_type', [1,2])->values();
        $data['section']  = collect(section_by_id())->values();
        $data['empStatus']  = ['1'=>'Active', '6'=>'Maternity', '2'=>'Resign', '5'=>'Left'];
        $data['reportType'] = ['employee'=>'Employees'];

        return view('machine_inventory.reports.skill_max.index', compact('data'));
    }

    public function reports(Request $request)
    {
        $result['type'] = 'success';
        $input = $request->all();
        
        if(!isset($request->unit)){
            $input['unit'] = array_keys(unit_authorization_by_id()->toArray());
        }

        if(!isset($request->location)){
            $input['location'] = array_keys(collect(location_by_id())->whereIn('hr_location_id', auth()->user()->location_permissions())->toArray());
        }
        if(!isset($request->emp_status)){
            $input['emp_status'] = [1,6,2,5];
        }
        // dd($input);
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
                ->select('b.as_id', 'b.associate_id as id', 'b.as_name as name', 'b.as_status AS emp_status', 'b.as_status_date', 'b.as_ot AS ot_status', 'b.as_gender as gender', 'b.as_pic', 'b.as_emp_type_id', 'b.as_designation_id', 'b.as_department_id', 'b.as_section_id', 'b.as_subsection_id', 'b.as_oracle_code', 'b.as_doj', 'b.as_line_id', 'b.as_floor_id', 'b.temp_id', 'b.as_oracle_sl', 'b.as_area_id', 'b.as_unit_id', 'b.as_location', 'b.as_rfid_code as rfid', 'b.as_shift_id as shift', 'b.as_contact as phone', 'b.shift_roaster_status as roster_status', 'sm.id as sm_id', 'sm.noom', 'sm.noop', 'sm.line_no as line', 'sm.last_update_date')
                ->whereIn('b.as_unit_id', $input['unit'])
                ->whereIn('b.as_location', $input['location'])
                ->whereIn('b.as_status', $input['emp_status'])
                ->leftjoin('mbm_ie.skill_matrix_master as sm', 'b.associate_id', 'sm.employee_id');
            if(isset($request->department) && count($request->department) > 0){
                $query->whereIn('b.as_department_id', $request->department);
            }

            if(isset($request->section) && count($request->section) > 0){
                $query->whereIn('b.as_section_id', $request->section);
            }

            $getEmployees = $query->get();
            // dd($getEmployees);
            $skillDetails = DB::table('mbm_ie.skill_matrix_details')
                ->select('master_id', 'machine_id', 'operation_id', 'assemble', 'cycle1', 'cycle2', 'cycle3', 'cycle4', 'cycle5', 'average_cycle', 'efficiency_level', 'earn_point', 'remarks')
                ->get()
                ->keyBy('master_id');

            $getBenefit = DB::table('hr_benefits')
                ->select('ben_as_id', 'ben_current_salary', 'bank_no', 'bank_name', 'ben_cash_amount', 'ben_bank_amount', 'ben_tds_amount')
                ->get()
                ->keyBy('ben_as_id');

            $advData = DB::table('hr_as_adv_info')
                ->select('emp_adv_info_as_id', 'emp_adv_info_per_vill', 'emp_adv_info_per_po', 'emp_adv_info_pres_house_no', 'emp_adv_info_pres_road', 'emp_adv_info_pres_po', 'emp_adv_info_per_dist', 'emp_adv_info_per_upz', 'emp_adv_info_spouse', 'emp_adv_info_nid', 'emp_adv_info_fathers_name', 'emp_adv_info_mothers_name', 'emp_adv_info_religion')
                ->get()
                ->keyBy('emp_adv_info_as_id');

            $medicalData = DB::table('hr_med_info')
            ->select('med_blood_group', 'med_as_id')
            ->pluck('med_blood_group', 'med_as_id');
            // education
            $educationDegree = DB::table('hr_education_degree_title')
            ->select('education_degree_title', 'id')
            ->pluck('education_degree_title', 'id');
            $educations = DB::table('hr_education AS e')
                ->select(DB::raw('t.*'))
                ->from(DB::raw('(SELECT * FROM hr_education ORDER BY education_passing_year DESC) t'))
                // ->groupBy('t.education_as_id')
                ->pluck('education_degree_id_1', 'education_as_id');
            // dis
            $getDist = DB::table('hr_dist')
                ->select('dis_name', 'dis_id')
                ->pluck('dis_name', 'dis_id');
            // upa
            $getUpa = DB::table('hr_upazilla')
                ->select('upa_name', 'upa_id')
                ->pluck('upa_name', 'upa_id');

            $employees = collect($getEmployees)->map(function($q) use ($getGrade, $getDesignation, $getDepartment, $getSection, $getUnit, $getBenefit, $getLocation, $getSubSection, $getLine, $getFloor, $getEmpType, $advData, $medicalData, $educationDegree, $educations, $getDist, $getUpa, $skillDetails) {
                $benefit = $getBenefit[$q->id]??'';
                $q->skill_details = $skillDetails[$q->sm_id]??[];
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
                // $q->line = $getLine[$q->as_line_id]['hr_line_name']??'';
                $q->floor = $getFloor[$q->as_floor_id]['hr_floor_name']??'';
                $q->employee_type = $getEmpType[$q->as_emp_type_id]['hr_emp_type_name']??'';
                
                $q->serial = $q->as_oracle_sl.$q->temp_id;
                $doj = date('Y-m-d', strtotime($q->as_doj));
                $q->service_length = Carbon::createFromFormat('Y-m-d', $doj)->diff(Carbon::now())->format('%y years, %m months, %d days');
                $q->service_count = Carbon::createFromFormat('Y-m-d', $doj)->diff(Carbon::now())->format('%y.%M%D');
                $q->grade_sequence = $gradeSequence;
                $q->grade_name = $gradeName;
                
                $q->bank_no = $benefit->bank_no??'';
                $q->bank_name = $benefit->bank_name??'';
                $q->cash_payable = $benefit->ben_cash_amount??0;
                $q->bank_payable = $benefit->ben_bank_amount??0;
                $q->salary = $benefit->ben_current_salary??0;

                $q->nid = $advData[$q->id]->emp_adv_info_nid??'';
                $edu = $educations[$q->id]??'';
                if($edu != ''){
                    $educationDeg = $educationDegree[$edu]??'';
                }else{
                    $educationDeg = '';
                }
                $q->last_education = $educationDeg;
                $q->blood_group = $medicalData[$q->id]??'';

                $per_vill = $advData[$q->id]->emp_adv_info_per_vill??'';
                $per_po = $advData[$q->id]->emp_adv_info_per_po??'';
                $q->permanent_address = $per_vill.', '.$per_po;
                $per_dist = $advData[$q->id]->emp_adv_info_per_dist??'';
                $q->permanent_district = $getDist[$per_dist]??'';
                $permanent_upazila = $advData[$q->id]->emp_adv_info_per_upz??'';
                $q->permanent_upazila = $getUpa[$permanent_upazila]??'';

                $pres_house_no = $advData[$q->id]->emp_adv_info_pres_house_no??'';
                $pres_road = $advData[$q->id]->emp_adv_info_pres_road??'';
                $pres_po = $advData[$q->id]->emp_adv_info_pres_po??'';

                $q->present_address = $pres_house_no.', '.$pres_road.', '.$pres_po;

                $q->spouse_name = $advData[$q->id]->emp_adv_info_spouse??'';

                $q->father_name = $advData[$q->id]->emp_adv_info_fathers_name??'';
                $q->mother_name = $advData[$q->id]->emp_adv_info_mothers_name??'';
                $q->religion = $advData[$q->id]->emp_adv_info_religion??'';
                return $q;
                
                
            })->all();
            
            $getData = collect(array_filter($employees))->sortByDesc(function ($d) {
                return ($d->grade_sequence.$d->salary);
            })->values();
            
            $getData = $this->getEmployeeByFilterAll($input, $getData);

            $urldata = http_build_query($input) . "\n";
            $input['columns'] = collect($input['columns'])->sortBy('sl');
            $result['data'] = $getData;
            $result['totalEmployees'] = collect($getData)->count();
            $result['totalSalary'] = collect($getData)->sum('salary');
            $result['input'] = $input;
            $result['url_data'] = url("/ie/reports/builder-data?$urldata&export=excel");
            // $result['format']      = $request->report_group;
            $result['unit']        = $getUnit;
            $result['location']    = $getLocation;
            $result['line']        = $getLine;
            $result['floor']       = $getFloor;
            $result['department']  = $getDepartment;
            $result['designation'] = $getDesignation;
            $result['section']     = $getSection;
            $result['subSection']  = $getSubSection;
            $result['area']        = $getArea;
            
            if(in_array($input['report_type'], ['skill-matrix'])){
                $result['addColumnInfo'] = DB::table('mbm_ie.operation_list')->pluck('operation_name', 'id');
                $result['addColumnSummary'] = ['avg efficiency', 'present work', 'total process', 'T. No. of m/c can operate', 'proposed designation', 'present salary', 'present basic salary', 'proposed increment amount', ' proposed increment percent', 'proposed gross salary', 'remark'];
            }
            if(isset($input['export']) && $input['export'] == 'excel'){

                $filename = $input['report_type'].' Report - ';
                $filename .= '.xlsx';
                return Excel::download(new SalarySheetExport($result, 'report_builder'), $filename);
            }
            return response()->json($result);

        } catch (\Exception $e) {
            $result['type'] = 'error';
            $result['message'] = $e->getMessage();
            return response()->json($result);
        }
        
    }
    public function getEmployeeByFilterAll($input, $dataRow)
    {
        $input['unit'] = collect($input['unit'])->filter()->toArray();
        
        $collection = collect($dataRow);
        if(isset($input['employee']) && $input['employee'] != null && $input['report_format'] == 0){
            $collection = collect($collection)->where('as_id', 'LIKE', '%'.$input['employee'] .'%');
        }

        if(isset($input['min_sal']) && $input['min_sal'] != null){
            $collection = collect($collection)->whereBetween('salary', [$input['min_sal'], $input['max_sal']]);
        }

        if(isset($input['area']) && $input['area'] != null){
            $collection = collect($collection)->where('as_area_id', $input['area']);
        }

        if(isset($input['subSection']) && $input['subSection'] != null){
            $collection = collect($collection)->where('as_subsection_id', $input['subSection']);
        }
        if(isset($input['designation']) && count($input['designation']) > 0){
            // condition
            if(count($input['designation']) == 1 && isset($input['designation_condition'])){
                if(isset($input['to_designation_sequence'])){
                    $collection = collect($collection)->whereBetween('grade_sequence', [$input['designation_sequence'], $input['to_designation_sequence']]);
                }else{
                    $collection = collect($collection)->where('grade_sequence', $input['designation_condition'], $input['designation_sequence']);
                }
            }else{
                $collection = collect($collection)->whereIn('as_designation_id', $input['designation']);
            }
        }
        if(isset($input['emp_type']) && count($input['emp_type']) > 0){
            $collection = collect($collection)->whereIn('as_emp_type_id', $input['emp_type']);
        }

        if(isset($input['otnonot']) && count($input['otnonot']) > 0){
            $collection = collect($collection)->whereIn('ot_status', $input['otnonot']);
        }

        if(isset($input['min_len']) && $input['min_len'] != null){
            $collection = collect($collection)->where('service_length', '>=', $input['min_len']);
        }

        if(isset($input['max_len']) && $input['max_len'] != null){
            $collection = collect($collection)->where('service_length', '<=', $input['max_len']);
        }
        
        if(isset($input['from_doj']) && $input['from_doj'] != null){
            $collection = collect($collection)->where('doj', '>=', date('Y-m-d', strtotime($input['from_doj'].'-01')));
        }
        if(isset($input['to_doj']) && $input['to_doj'] != null){
            $collection = collect($collection)->where('doj', '<=', $input['to_doj'].'-31');
        }

        if(!empty(array_intersect([2,5], $input['emp_status'])) && isset($input['from_eoj']) && $input['from_eoj'] != null){
            $collection = collect($collection)->whereNotIn('as_status', [1,6])->where('as_status_date', '>=', date('Y-m-d', strtotime($input['from_eoj'].'-01')));
        }
        if(!empty(array_intersect([2,5], $input['emp_status'])) && isset($input['to_eoj']) && $input['to_eoj'] != null){
            $collection = collect($collection)->whereNotIn('as_status', [1,6])->where('as_status_date', '<=', $input['to_eoj'].'-31');
        }
        
        if(isset($input['selected'])){
            if($input['selected'] == 'null'){
                $collection = collect($collection)->whereNull($input['report_group']);
            }else{
                $collection = collect($collection)->where($input['report_group'], $input['selected']);
            }
        }

        return $collection;
    }

}
