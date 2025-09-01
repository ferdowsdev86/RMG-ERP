<?php

namespace App\Http\Controllers\Ie\Reports;

use Carbon\Carbon;
use App\Models\Hr\Line;
use App\Models\Hr\Unit;
use Carbon\CarbonPeriod;
use App\Models\Hr\Benefits;
use Illuminate\Http\Request;
use DateInterval, DatePeriod;
use App\Models\Hr\ProcessGrade;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\Hr\SalarySheetExport;
use App\Models\Merch\FactoryCapacity;
use App\Repository\Hr\SalaryRepository;
use App\Repository\Hr\EmployeeRepository;
use App\Models\MachineInventory\DayEfficiencySnap;
use App\Exports\MachineInventory\DayEfficiencyExport;
use SebastianBergmann\CodeCoverage\Report\Xml\Totals;
use App\Exports\MachineInventory\ExportDayEfficiencyByDateRange;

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
        if ($request->has("report_type") 
            && $request->report_type == 'day-efficiency-new' 
            && $request->has('export') 
            && $request->export == 'excel') 
        {
            ini_set('memory_limit', '1024M'); // 1GB

            $input = $request->all();

            // Fix URL-encoded array keys like unit%5B%5D → unit
            $normalized = [];
            foreach ($input as $key => $value) {
                $decodedKey = urldecode($key);  // decode %5B%5D
                if (str_ends_with($decodedKey, '[]')) {
                    $decodedKey = rtrim($decodedKey, '[]');
                    $normalized[$decodedKey][] = $value;
                } else {
                    $normalized[$decodedKey] = $value;
                }
            }

            $input = $normalized;

            // Fetch the data for the report
            $data = $this->_dayEfficiencyDataNew($input);

            // Trigger the Excel download
            return Excel::download(
                new DayEfficiencyExport($data),
                'day-efficiency-by-date-range-' . Carbon::now()->format('Y-m-d') . '.xlsx'
            );
        }

        $data['input'] = $request->all();
        $data['unitList']  = collect(unit_authorization_by_id())->where('hr_unit_id','<>',5)->pluck('hr_unit_short_name', 'hr_unit_id');
        $data['locationList']  = collect(location_by_id())->whereIn('hr_location_id', auth()->user()->location_permissions())->pluck('hr_location_short_name', 'hr_location_id');
        $data['areaList']  = collect(area_by_id())->pluck('hr_area_name', 'hr_area_id');
        $data['empType']  = collect(emp_type_by_id())->pluck('hr_emp_type_name', 'emp_type_id');
        $data['department']  = collect(department_by_id())->values();
        //$data['designation']  = collect(designation_by_id())->where('hr_designation_status', 1)->whereIn('hr_designation_emp_type', [1,2])->values();
        $data['designation']  = collect(designation_by_id())->whereIn('hr_designation_id', [298,374,398,414])->values();
        $data['operation'] = DB::table('mbm_ie.operation_list')->select('id','operation_name')->get();
        $data['section']  = collect(section_by_id())->values();
        $data['empStatus']  = ['1'=>'Active', '6'=>'Maternity', '2'=>'Resign', '5'=>'Left'];
        $data['reportType'] = ['employee'=>'Employees'];
        $data['unit_wise_floors'] = DB::table('hr_floor')->select('hr_floor_id','hr_floor_unit_id','hr_floor_name')->where([['hr_floor_status',1],['hr_floor_unit_id','<>',5]])->orderBy('hr_floor_id','asc')->get()->groupBy('hr_floor_unit_id');

        return view('machine_inventory.reports.skill_max.index', compact('data'));
    }
    public function managementReports(Request $request){


        $data['input'] = $request->all();
        $data['unitList'] =  $data['units'] = collect(unit_authorization_by_id())->where('hr_unit_id','<>',5)->pluck('hr_unit_short_name', 'hr_unit_id');
        $data['locationList']  = collect(location_by_id())->whereIn('hr_location_id', auth()->user()->location_permissions())->pluck('hr_location_short_name', 'hr_location_id');
        $data['areaList']  = collect(area_by_id())->pluck('hr_area_name', 'hr_area_id');
        $data['empType']  = collect(emp_type_by_id())->pluck('hr_emp_type_name', 'emp_type_id');
        $data['department']  = collect(department_by_id())->values();
        $data['designation']  = collect(designation_by_id())->whereIn('hr_designation_id', [298,374,398,414])->values();
        $data['operation'] = DB::table('mbm_ie.operation_list')->select('id','operation_name')->get();
        $data['section']  = collect(section_by_id())->values();
        $data['empStatus']  = ['1'=>'Active', '6'=>'Maternity', '2'=>'Resign', '5'=>'Left'];
        $data['reportType'] = ['employee'=>'Employees'];
        $data['unit_wise_floors'] = DB::table('hr_floor')->select('hr_floor_id','hr_floor_unit_id','hr_floor_name')->where([['hr_floor_status',1],['hr_floor_unit_id','<>',5]])->orderBy('hr_floor_id','asc')->get()->groupBy('hr_floor_unit_id');
        $data['units'] = unit_by_id();
        $data['auth_user_unit'] = auth()->user()->employee->as_unit_id ?? null;
        if($request->type == 1){

            $data['reportType'] = 'skillMatrix';
            $data['activeTab'] = 'skll-matrix';
            $data['operationList'] = DB::table('mbm_ie.operation_list')->select('id', 'operation_name')->distinct()->orderBy('operation_name','ASC')->get();
            $data['process_grade'] = DB::table('process_grades')->select('id', 'grade_name as name')->orderBy('id','ASC')->get();
            $data['processGradeList'] = $data['process_grade']->pluck('name', 'id')->toArray();

            $data['employees'] = DB::table('hr_worker_recruitment as h')
                ->leftJoin('hr_section as s', 'h.worker_section_id', 's.hr_section_id')
                ->leftJoin('hr_subsection as b', 'h.worker_subsection_id', 'b.hr_subsec_id')
                ->leftJoin('hr_designation as d', 'h.worker_designation_id', 'd.hr_designation_id')
                ->leftJoin('hr_unit as u', 'h.worker_unit_id', 'u.hr_unit_id')
                ->select(
                    'h.revision_status',
                    'h.worker_id as associate_id',
                    'h.worker_name as as_name',
                    'h.worker_contact',
                    DB::raw('CONCAT(h.worker_name," - ",h.worker_contact) as employee_name'),
                    'h.worker_nid',
                    'd.hr_designation_name',
                    's.hr_section_name',
                    'b.hr_subsec_name',
                    'u.hr_unit_short_name',
                    'h.worker_doj AS as_doj',
                    DB::raw('null as emp_adv_info_work_exp'),
                    DB::raw('null as ben_current_salary'),
                    DB::raw('null as hr_line_name'),
                    'h.worker_unit_id as as_unit_id',
                    'h.worker_designation_id as as_designation_id',
                    'h.worker_contact as as_contact'
                )
                // ->where('h.worker_doctor_acceptance',1)
                ->whereIn('u.hr_unit_id', auth()->user()->unit_permissions())
                // ->whereNotIn('h.worker_id', $employeesMinus)
                ->get();

            $data['machines'] = DB::table('mbm_ie.machine_library')->select('id', 'machine_short_name')->get();
            $data['operations'] = DB::table('mbm_ie.operation_list')->select('id', 'operation_name')->get();
            $data['hr_designation'] = DB::table('hr_designation')
            ->whereIn('hr_designation_id', [298, 374, 398])->pluck('hr_designation_name', 'hr_designation_id');
             $data['hr_designation'] = DB::table('hr_designation')
            ->whereIn('hr_designation_id', [298, 374, 398])->pluck('hr_designation_name', 'hr_designation_id');

            $data['designation'] = DB::table('hr_designation')->select('hr_designation_id', 'hr_designation_name')->whereIn('hr_designation_id', [298, 374, 398, 414])->pluck('hr_designation_name', 'hr_designation_id');
            $data['hr_units'] = DB::table('hr_unit')->select('hr_unit_id', 'hr_unit_short_name')->whereIn('hr_unit_id', auth()->user()->unit_permissions())->whereNotIn('hr_unit_id', [4, 5, 8, 9, 16])->get();

            $data['hr_section'] = DB::table('hr_section')->select('hr_section_id', 'hr_section_name')->get();
            $data['hr_subsection'] = DB::table('hr_subsection')->select('hr_subsec_id', 'hr_subsec_name')->get();
            $data['hr_units'] = DB::table('hr_unit')->select('hr_unit_id', 'hr_unit_short_name')
            ->whereIn('hr_unit_id', auth()->user()->unit_permissions())->whereNotIn('hr_unit_id', [4, 5, 8, 9, 16])->get();
            if(count(auth()->user()->unit_permissions()) > 2){
                $data['hr_units'] = collect([
                    (object)[
                        'hr_unit_id' => '0',
                        'hr_unit_short_name' => 'All'
                    ]
                ])->merge(collect($data['hr_units']));
            }
            $data['unitList'] = $data['hr_units']->pluck('hr_unit_short_name', 'hr_unit_id')->toArray();

            $data['current_date'] = date('Y-m-d');
            $data['point'] = DB::table('mbm_ie.operation_list as op')
                ->select('op.*', 'pep.*', 'op.id as op_id', 'pep.id as pep_id')
                ->leftJoin('mbm_ie.process_efficiency_point as pep', 'op.operation_type', 'pep.operation_type')
                ->get();
            $linId =  DB::table('mbm_ie.skill_matrix_master')->pluck('line_id')->unique();
            $data['lines'] = DB::table('hr_line as l')
                ->join('hr_floor as f', 'l.hr_line_floor_id', 'f.hr_floor_id')
                ->join('hr_unit as u', 'l.hr_line_unit_id', 'u.hr_unit_id')
                ->selectRaw("l.hr_line_id as line_id,CONCAT(CONCAT(l.hr_line_name,' (',f.hr_floor_name),')')as line_name,u.hr_unit_short_name as unit, l.hr_line_floor_id")
                ->where('l.hr_line_unit_id', '<>', 5)
                // ->where('l.hr_line_unit_id',auth()->user()->employee->as_unit_id)
                // ->where('l.opr_id', 2)
                ->whereIn('hr_line_id',$linId)
                ->orderBy('l.hr_line_floor_id')
                ->orderBy('l.hr_line_id')
                ->get()
                ->groupBy('unit');

            $data['linesList'] = collect($data['lines'])->flatten(1)->pluck('line_name', 'line_id')->toArray();
            $hrfloorId =  collect($data['lines'])->flatten(1)->pluck('hr_line_floor_id')->toArray();
            $data['hrfloor'] = DB::table('hr_floor')
                ->whereIn('hr_floor_id',$hrfloorId)
                ->where('hr_floor_status',1)
                ->select('hr_floor_id', 'hr_floor_name as name','hr_floor_unit_id')
                ->orderBy('hr_floor_id','ASC')->get()->groupBy('hr_floor_unit_id');
            $data['section'] = collect($data['hr_section'])->pluck('hr_section_name', 'hr_section_id');
            //  section_by_id();
            $data['subSection'] = collect($data['hr_subsection'])->pluck('hr_subsec_name', 'hr_subsec_id');
            // subSection_by_id();
            $data['date'] = date('Y-m-d');
        } else if($request->type == 2){
            $data['reportType'] = 'dayEfficiency';
        }
        $data['current_date'] = date('Y-m-d');

        return view('machine_inventory.reports.management_report', compact('data'));
    }


    public function reports(Request $request)
    {
        // dd($request->all());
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

                if($input['designation_condition'] == '-' && isset($input['to_designation'])){

                    $toDGradeSequence = $getDesignation[$input['to_designation']]['grade_sequence']??0;
                    $input['to_designation_sequence'] = $toDGradeSequence;
                }
            }

            $query = DB::table('hr_as_basic_info as b')
                ->select('b.as_id', 'b.associate_id as id', 'b.as_name as name', 'b.as_status AS emp_status', 'b.as_status_date', 'b.as_ot AS ot_status', 'b.as_gender as gender', 'b.as_pic', 'b.as_emp_type_id', 'b.as_designation_id', 'b.as_department_id', 'b.as_section_id', 'b.as_subsection_id', 'b.as_oracle_code', 'b.as_doj', 'b.as_line_id', 'b.as_floor_id', 'b.temp_id', 'b.as_oracle_sl', 'b.as_area_id', 'b.as_unit_id', 'b.as_location', 'b.as_rfid_code as rfid', 'b.as_shift_id as shift', 'b.as_contact as phone', 'b.shift_roaster_status as roster_status', 'sm.id as sm_id', 'sm.noom as t_machine_operate', 'sm.noop as total_process', 'sm.line_no as line', 'sm.last_update_date as last_update', 'sm.average_efficiency', 'sm.proposed_increment', 'sm.proposed_gross_salary', 'sm.proposed_grade_id')
                ->whereIn('b.as_unit_id', $input['unit'])
                ->whereIn('b.as_location', $input['location'])
                ->whereIn('b.as_status', $input['emp_status'])
                ->join('mbm_ie.skill_matrix_master as sm', 'b.associate_id', 'sm.employee_id');
            if(isset($request->department) && count($request->department) > 0){
                $query->whereIn('b.as_department_id', $request->department);
            }

            if(isset($request->section) && count($request->section) > 0){
                $query->whereIn('b.as_section_id', $request->section);
            }

            $getEmployees = $query->orderBy('sm_id', 'desc')->get()->groupBy('id', true);
            $totalEmp = 0;
            if(in_array($input['report_type'], ['line-wise-summary']))
            {

                $result['designationForReport'] = DB::table('hr_designation')->whereIn('hr_designation_id', [298,374,398,414])->pluck('hr_designation_name','hr_designation_id');

                //For Line Wise
                $lineWiseAllData = DB::table('mbm_ie.skill_matrix_master as m')
                                              ->select('m.*','hu.hr_unit_short_name')
                                              ->leftJoin("hr_unit as hu", "m.unit_id", "=", "hu.hr_unit_id")
                                              ->whereIn('unit_id',$input['unit'])
                                              ->whereIn('designation_id', [298,374,398,414])
                                              ->get();

                $result['lineWiseAllData'] = collect($lineWiseAllData)->map(function($q) use ($lineWiseAllData)
                                    {
                                    $q->total_person = collect($lineWiseAllData)->where('line_no',$q->line_no)->where('designation_id',$q->designation_id)->count();
                                    $q->total_average_sum = collect($lineWiseAllData)->where('line_no',$q->line_no)->where('designation_id',$q->designation_id)->sum('average_efficiency');
                                    $q->average = number_format((float)($q->total_average_sum/$q->total_person), 2, '.', '');
                                    return $q;
                                     })->groupBy('line_no', true)
                                     ->map(function ($designation) {
                                         return $designation->groupBy('designation_id');
                                     });

                //For Designation and operation Wise
                $designationWiseAllData = DB::table('mbm_ie.skill_matrix_master as sm')
                                        ->leftJoin("mbm_ie.skill_matrix_details as smd", "sm.id", "=", "smd.master_id")
                                        ->leftJoin("mbm_ie.operation_list as ol", "smd.operation_id", "=", "ol.id")
                                        ->leftJoin("hr_unit as hu", "sm.unit_id", "=", "hu.hr_unit_id")
                                        ->when(isset($request->unit), function ($query) use($request){
                                            return $query->whereIn('sm.unit_id',$request->unit);
                                         })
                                        ->when(isset($request->designation), function ($query) use($request){
                                            return $query->whereIn('sm.designation_id', $request->designation);
                                         })
                                         ->when(isset($request->operation), function ($query) use($request){
                                            return $query->whereIn('ol.id', $request->operation);
                                         })
                                        ->whereNotNull('ol.operation_name')
                                        ->get();

                $result['filterEmployeeData'] = $designationWiseAllData;

                $result['designationWiseAllData'] = collect($designationWiseAllData)->map(function($q) use ($designationWiseAllData)
                {
                $q->total_person = collect($designationWiseAllData)->where('line_no',$q->line_no)->where('operation_id',$q->operation_id)->count();
                $q->total_average_sum = collect($designationWiseAllData)->where('line_no',$q->line_no)->where('operation_id',$q->operation_id)->sum('average_efficiency');
                $q->average = number_format((float)($q->total_average_sum/$q->total_person), 2, '.', '');
                return $q;
                 })->groupBy('line_no', true)
                 ->map(function ($operation) {
                     return $operation->groupBy('operation_name');
                 });


               $result['lineWiseReportUnit'] = $request->unit;
               $result['lineWiseReportDesignation'] = $request->designation;
               $result['lineWiseReportOperation'] = $request->operation;
               $result['totalEmployees'] = collect($lineWiseAllData)->count();
                $getData =[];
            }elseif ($input['report_type'] == 'operator-skill-summary') {
                $data = $this->operator_skill_summary_report($input);
                $urldata = http_build_query($input) . "\n";
                $input['columns']  = collect($input['columns'])->sortBy('sl');
                $result['data']     = $data;
                $result['input']    = $input;
                // $result['url_data'] = url("/commercial/reports/builder?$urldata&export=excel");
                // if (isset($input['export']) && $input['export'] == 'excel') {
                //     $filename = str_replace(' ', '-', ucwords(str_replace('_', ' ', $input['report_type'])) . ' Report');
                //     $filename .= '.xlsx';
                //     return Excel::download(new ReportBuilderExport($result, 'report_builder'), $filename);
                // }
                return response()->json($result);
            }elseif ($input['report_type'] == 'pg-skill-matrix'){

                $data = $this->pg_skill_matrix_report($input);
                $urldata = http_build_query($input) . "\n";
                $input['columns']  = collect($input['columns'])->sortBy('sl');
                $result['data']     = $data;
                $result['input']    = $input;
                return response()->json($result);
            }else{
                $skillDetails = DB::table('mbm_ie.skill_matrix_details')
                    ->select('master_id', 'machine_id', 'operation_id', 'assemble', 'cycle1', 'cycle2', 'cycle3', 'cycle4', 'cycle5', 'average_cycle', 'efficiency_level', 'earn_point', 'remarks')
                    ->get();
                $skillDetails = collect($skillDetails)->groupBy('master_id', true)
                    ->map(function($s){
                        return collect($s)->keyBy('operation_id');
                    });

                $getBenefit = DB::table('hr_benefits')
                    ->select('ben_as_id', 'ben_current_salary', 'ben_basic', DB::raw('ben_food+ben_medical+ben_transport as ben_other_benefit'))
                    ->get()
                    ->keyBy('ben_as_id');

                // education
                $educationDegree = DB::table('hr_education_degree_title')
                ->select('education_degree_title', 'id')
                ->pluck('education_degree_title', 'id');

                $educations = DB::table('hr_education AS e')
                    ->select('education_degree_id_1', 'education_as_id')
                    ->orderBy('education_passing_year', 'desc')
                    ->get()
                    ->groupBy('education_as_id', true);
                $educations = collect($educations)
                    ->map(function($q){
                        $dataFirst = $q->first();
                        return $dataFirst->education_degree_id_1;
                    });
                $increments = DB::table('hr_increment AS e')
                    ->select('increment_amount', 'associate_id')
                    ->orderBy('id', 'desc')
                    ->get()
                    ->groupBy('associate_id', true);
                $increments = collect($increments)
                    ->map(function($q){
                        $dataFirst = $q->first();
                        return $dataFirst->increment_amount;
                    });
                // dis
                $getDist = DB::table('hr_dist')
                    ->select('dis_name', 'dis_id')
                    ->pluck('dis_name', 'dis_id');
                // upa
                $getUpa = DB::table('hr_upazilla')
                    ->select('upa_name', 'upa_id')
                    ->pluck('upa_name', 'upa_id');

                $employees = collect($getEmployees)->map(function($e) use ($getGrade, $getDesignation, $getDepartment, $getSection, $getUnit, $getBenefit, $getLocation, $getSubSection, $getLine, $getFloor, $getEmpType, $educationDegree, $educations, $getDist, $getUpa, $skillDetails, $increments) {
                    $q = $e->first();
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
                    $q->basic = $benefit->ben_basic??0;
                    $ben_other_benefit = $benefit->ben_other_benefit??0;
                    if($q->proposed_increment > 0 && $q->proposed_gross_salary > 0){
                        $gross = $q->proposed_gross_salary - $q->proposed_increment;
                        $q->proposed_increment_percent = round(($q->proposed_increment / ($gross - $ben_other_benefit))*100,2);
                    }else{
                        $q->proposed_increment_percent = '';
                    }
                    $q->proposed_designation = $q->proposed_grade_id != ''?$getDesignation[$q->proposed_grade_id]['hr_designation_name']:'';
                    $q->average_efficiency = $q->average_efficiency.' %';
                    $edu = $educations[$q->id]??'';
                    if($edu != ''){
                        $educationDeg = $educationDegree[$edu]??'';
                    }else{
                        $educationDeg = '';
                    }
                    $q->last_education = $educationDeg;
                    $q->last_increment = isset($increments[$q->id])?$increments[$q->id]:0;

                    return $q;


                })->all();
                // dd($employees);
                $getData = collect(array_filter($employees))->sortByDesc(function ($d) {
                    return ($d->grade_sequence.$d->salary);
                })->values();

                $getData = $this->getEmployeeByFilterAll($input, $getData);
                $result['totalEmployees'] = collect($getData)->count();
            }


            $urldata = http_build_query($input) . "\n";
            $input['columns'] = collect($input['columns'])->sortBy('sl');

            $result['data'] = $getData;
            
            if ($input['report_type'] == 'day-efficiency') {
                $result['data'] = $this->dayEfficiencyData($input);
            }

            if ($input['report_type'] == 'day-efficiency-new') {
                $result['data'] = $this->_dayEfficiencyDataNew($input);
                // if (!empty($input['export']) && $input['action'] == 'excel') {
                //     return Excel::download(new ExportDayEfficiencyByDateRange($result['data']), 'day-efficiency-by-date-range-' . Carbon::now()->format('Y-m-d') . '.xlsx');
                // }
            }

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
                $result['addColumnSummary'] = ['average_efficiency', 'present_work', 'total_process', 't_machine_operate', 'proposed_designation', 'proposed_increment', 'proposed_increment_percent', 'proposed_gross_salary', 'remark'];
                $result['columnCount'] = count($input['columns']);
                $result['columnOprCount'] = count($result['addColumnInfo']);
                $result['columnSumCount'] = count($result['addColumnSummary']);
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

    public function pgSkillMatrixReport(Request $request){
        // dd($request->all());
        if(isset($request->unit_id) && $request->unit_id == 0){
            $unit_id = auth()->user()->unit_permissions();
        }else{
            $unit_id = [isset($request->unit_id) ? $request->unit_id : auth()->user()->employee->as_unit_id];
        }
        $input = [
            "employee_id" => 'null',
            "name" => 'null',
            "contact_no" => 'null',
            "designation_id" => 'null',
            "unit" => $unit_id,
            "from_date" => 'null',
            "to_date" => 'null',
            "floor_id" => isset($request->floor_id) ? $request->floor_id : null,
            "line_no" => isset($request->line_no) ? $request->line_no : null,
            "grade_id" => null,
            "pg_id" => isset($request->pg_id) ? $request->pg_id : null,
            "line_id" => isset($request->line_id) ? $request->line_id : null,
            "date" => $request->date,
        ];

        $data = $this->pg_skill_matrix_report($input);
        $urldata = http_build_query($input) . "\n";
        $result['data']     = $data;
        $result['input']    = $input;
        return response()->json($result);
    }


    private function pg_skill_matrix_report($fields)
    {
        $linId =  DB::table('mbm_ie.skill_matrix_master')
                    ->when(!empty($fields['unit']), function ($q) use ($fields) {
                        $q->whereIn('unit_id', $fields['unit']);
                    })
                    ->when(!empty($fields['line_id']), function ($q) use ($fields) {
                        $q->where('line_id', $fields['line_id']);
                    })
                    ->when(!empty($fields['pg_id']), function ($q) use ($fields) {
                        $q->where('pg_id', $fields['pg_id']);
                    })
                  ->pluck('line_id')->unique();
        $data['pgData'] = ProcessGrade::select('id','grade_name as name','type',
        DB::raw("
            CASE
                WHEN type = 1 THEN 'Top'
                ELSE 'Bottom'
            END as type_name")
        )
        ->when(!empty($fields['pg_id']), function ($q) use ($fields) {
            $q->where('id', $fields['pg_id']);
        })
        ->get()->toArray();


        // Step 2: Fetch lines
        $data['lines'] = Line::select('hr_line_id', 'hr_line_name as name')
        // ->where('opr_id', 2)
        ->whereIn('hr_line_id',$linId)
        ->when(!empty($fields['floor_id']), function ($q) use ($fields) {
            $q->where('hr_line_floor_id', $fields['floor_id']);
        })
        ->whereIn('hr_line_unit_id', $fields['unit'])
        ->orderBy('hr_line_id', 'asc')
        ->get()
        ->toArray();

        // Step 3: Get basic info with associate_id and temp_id
        $binfo = DB::table('hr_as_basic_info')
        ->where('as_status', 1)
        ->whereIn('as_unit_id', $fields['unit'])
        ->when(!empty($fields['line_id']), function ($q) use ($fields) {
            $q->where('as_line_id', $fields['line_id']);
        })
        ->when(!empty($fields['floor_id']), function ($q) use ($fields) {
            $q->where('as_floor_id', $fields['floor_id']);
        })

        ->get()
        ->toArray();

        $associate_id = collect($binfo)->pluck('associate_id')->toArray();
        $temp_id = collect($binfo)->pluck('temp_id')->toArray();

        // Step 4: Fetch aggregated skill matrix data
        $smmDataQery = DB::table('mbm_ie.skill_matrix_master as sm')
        ->whereIn('sm.unit_id', $fields['unit'])
        ->when(!empty($fields['line_id']), function ($q) use ($fields) {
            $q->where('sm.line_id', $fields['line_id']);
        })
        ->when(!empty($fields['pg_id']), function ($q) use ($fields) {
            $q->where('sm.pg_id', $fields['pg_id']);
        })
        ->where('sm.pg_id', '>', 0)
        ->where('sm.line_id', '>', 0)
        ->whereIn('sm.employee_id', $associate_id)
        ->orWhereIn('sm.temp_id', $temp_id);
        $smmdid = collect($smmDataQery->get())->pluck('id')->toArray();
        $smmData = $smmDataQery->select('sm.pg_id', 'sm.line_id', DB::raw('count(*) as qtys'))
        ->groupBy('sm.pg_id', 'sm.line_id') // Grouping by pg_id and line_id
        ->get()
        ->keyBy(function ($item) {
            return $item->pg_id . '-' . $item->line_id; // Create a unique key for each combination of pg_id and line_id
        });

        $processData = DB::table('mbm_ie.skill_matrix_details as smd')
                        ->whereIn('smd.master_id', $smmdid)
                    //    ->leftJoin('mbm_ie.machine_library as ml','ml.id','smd.machine_id')
                        ->leftJoin('mbm_ie.operation_list as ol','ol.id','smd.operation_id')
                    //    ->select('smd.pg_id','ml.machine_full_name')  
                       ->select('smd.pg_id','ol.operation_name as machine_full_name','smd.operation_id')  //operation_id
                       ->get()->toArray();

        if(!empty($fields['from_date']) && !empty($fields['to_date'])){
            $date = [$fields['from_date'],$fields['to_date']];
            $mpr = DB::table('mbm_ie.man_power_requirements as mpr')
                    ->whereIn('mpr.unit_id', $fields['unit'])
                    ->when($date,function($q) use ($date){
                        $q->whereBetween('date',$date);
                    })
                    ->orderBy('date','DESC')
                    ->get()->keyBy('pg_id');
        }else{
            $mpr = DB::table('mbm_ie.man_power_requirements as mpr')
                    ->whereIn('mpr.unit_id', $fields['unit'])
                    ->orderBy('date','DESC')
                    ->get()->keyBy('pg_id');
        }





        // Step 5: Calculate totals and add line data to pgData
        $TotalPG = 0;
        foreach ($data['pgData'] as $key => $value) {
            $TotalLPG = 0;
            foreach ($data['lines'] as $key1 => $value1) {
                // Use the precomputed qtys from the aggregated data
                $keyForLookup = $value['id'] . '-' . $value1['hr_line_id'];
                $qtys = isset($smmData[$keyForLookup]) ? $smmData[$keyForLookup]->qtys : 0;
                $data['lines'][$key1]['lineQty'] = $qtys;
                $TotalPG += $qtys;
                $TotalLPG += $qtys;
            }
            $process = collect(collect($processData)
            ->where('pg_id', $value['id'])
            ->where('machine_full_name', '!=','')
            ->unique('machine_full_name')->values()->all())
            ->pluck('machine_full_name')->toArray();
            // Add calculated data to pgData
            $availQty = isset($mpr[$value['id']]) ? $mpr[$value['id']]->req_qty : 0;
            $data['pgData'][$key]['lineData'] = $data['lines'];
            $data['pgData'][$key]['totalLineQty'] = $TotalLPG;
            $data['pgData'][$key]['availQty'] = $availQty;  // Assuming TotalAvailQty calculation happens elsewhere
            $data['pgData'][$key]['shoratgeQty'] =  $availQty - $TotalLPG; // Replace with actual value for availQty
            $data['pgData'][$key]['process'] = $process;
        }

        $data['TotalPG'] = $TotalPG;
        $bTotal = array_merge(...collect($data['pgData'])->pluck('lineData')->toArray());
        foreach ($data['lines'] as $key => $value) {
            $data['lines'][$key]['tQty'] = collect($bTotal)->where('name', $value['name'])->sum('lineQty');
        }



        return $data;

    }

    private function _dayEfficiencyDataNew($fields)
    {   
        if (empty($fields['unit'])) {
            $fields['unit'] = [Unit::MBM, Unit::CEIL, Unit::AQL];
        }

        return DayEfficiencySnap::getSnapShotWithDetailsByDateRange(
                                $fields['unit'], 
                                [
                                        $fields['from_date'], 
                                        $fields['to_date']
                                ],
                                $fields['shift_id']
                                )
                ->groupBy('unit');
    }

    private function dayEfficiencyData($fields)
    {
        $data = [];
        collect($fields['unit'])->map(function ($_unit) use ($fields, &$data)  {
            $data[$_unit] = [];
            $startOfTheMonth = null;
            $endOfTheMonth = null;
            $month = null;
            $year = null;
            $monthYear = null;
            if(isset($fields['from_date'])){
                $startOfTheMonth = Carbon::parse($fields['from_date'])->startOfMonth()->format('Y-m-d');
                $endOfTheMonth = Carbon::parse($fields['from_date'])->endOfMonth()->format('Y-m-d');
                $month = date('m',strtotime($startOfTheMonth));
                $year = date('Y',strtotime($startOfTheMonth));
                $monthYear = Carbon::parse($fields['from_date'])->format('Y-m');
            }

            // Find cpm
            $cpm_query = FactoryCapacity::select('cpm')
                                        ->where('hr_unit_id', (int)$_unit)
                                        ->when(isset($fields['from_date']) && !empty($fields['from_date']), function ($q) use ($month, $year) {
                                            $q->where('month', $month)->where('year', $year);
                                        })
                                        ->first();

            $cpm = $cpm_query ? $cpm_query->cpm : null;

            $unitMap = [
                1 => 'mbm',
                2 => 'ceil',
                3 => 'aql'
            ];
            $unit = $unitMap[(int)$_unit] ?? 'mbm';

            $oprId = 2;

            $query = DB::table('pt_sewing_daily_line_targets as a')
                ->join('daily_productions as d', 'a.id', 'd.pt_daily_line_target_id')
                ->leftJoin('hr_floor as b', 'a.hr_floor_id', 'b.hr_floor_id')
                ->leftJoin('hr_line as c', 'a.hr_line_id', 'c.hr_line_id')
                ->leftJoin('mr_style as e', 'd.stl_id', 'e.stl_id')
                ->leftJoin('mr_product_type as f', 'e.prd_type_id', 'f.prd_type_id')
                ->leftJoin('mr_stl_bom_other_costing as g', 'e.stl_id', 'g.mr_style_stl_id')
                ->leftJoin('mr_order_entry as h', 'd.order_id', 'h.order_id')
                ->leftJoin('mr_purchase_order as i', 'd.po_id', 'i.po_id')
                ->leftJoin('mr_stl_bom_other_costing as boc', 'e.stl_id', 'boc.mr_style_stl_id')
                ->select(
                    'a.*',
                    'b.hr_floor_name',
                    'c.hr_line_name',
                    'e.stl_no',
                    'e.mr_buyer_b_id',
                    'f.prd_type_name',
                    DB::raw("JSON_UNQUOTE(JSON_EXTRACT(e.unit_wise_stl_smv, '$.$unit')) as stl_smv"),
                    DB::raw("JSON_UNQUOTE(JSON_EXTRACT(e.unit_wise_production_smv, '$.$unit')) as production_smv"),
                    'g.cm',
                    'h.order_code',
                    'd.order_id',
                    'd.status as d_p_status',
                    'd.prod_qty as d_p_prod_qty',
                    'd.po_id',
                    'i.po_no',
                    'd.clr_id',
                    'd.mr_operation_type_id',
                    'd.prod_date as d_prod_date',
                    'd.stl_id',
                    'a.hr_line_id',
                    'boc.agent_fob',
                    DB::raw("CONCAT_WS('-',a.hr_line_id, a.hr_unit_id) as group_key")
                )
                ->where('d.mr_operation_type_id', Line::OPR_SEWING)
                ->where('d.prod_qty', '>', '0')
                ->where('a.hr_unit_id', (int)$_unit)
                ->when(isset($fields['order_id']) && !empty($fields['order_id']),function($q) use ($fields){
                    $q->where('d.order_id',$fields['order_id']);
                })
                ->when(isset($fields['stl_id']) && !empty($fields['stl_id']),function($q) use ($fields){
                    $q->where('d.stl_id',$fields['stl_id']);
                })
                ->when(isset($fields['from_date']) && !empty($fields['from_date']), function ($q) use ($fields) {
                    $q->whereBetween('d.prod_date', [$fields['from_date'], $fields['to_date']]);
                })
                ->orderBy('c.serial', 'ASC')
                ->get();

            $lineWiseGrp = $query->groupBy('hr_line_name');

            $avg_production_smv = [];
            $production_smv_total = [];
            $count = [];
            $lineWiseGrp->map(function($lineWise, $key) use (&$avg_production_smv, &$production_smv_total, &$count) {
                $style_wise_item = $lineWise->groupBy('stl_id');
                $production_smv_total[$key] = 0;
                $count[$key] = 0;
                foreach ($style_wise_item as $s_item) {
                    $line = $s_item[0]->hr_line_name;
                    $production_smv_total[$line] += $s_item[0]->production_smv;
                    $count[$line]++;
                }
            });
            foreach ($production_smv_total as $line => $production_smv) {
                $avg_production_smv[$line] = $production_smv_total[$line] / $count[$line];
            }

            // WIP Calculation
            $poIds = $query->pluck('po_id')->unique();

            $totalProductionsLineNStatusWise = DB::table('daily_productions as dp')
                    ->selectRaw("dp.prod_qty, dp.po_id, dp.status, dp.prod_date, pt.hr_line_id")
                    ->join('pt_sewing_daily_line_targets as pt', 'pt.id', 'dp.pt_daily_line_target_id')
                    ->whereIn('dp.po_id', $poIds)
                    // ->where('dp.po_id', 21976)
                    ->where('pt.hr_unit_id', (int)$fields['unit'])
                    ->where('dp.mr_operation_type_id', $oprId)
                    // ->where('pt.production_date', '<=', $fields['from_date'])
                    ->when(isset($fields['from_date']) && !empty($fields['from_date']), function ($q) use ($fields) {
                        $q->whereBetween('pt.production_date', [$fields['from_date'], $fields['to_date']]);
                    })
                    ->get()
                    ->groupBy(["hr_line_id", "po_id", "status"]);

            $totalInNOut = [];
            $totalProductionsLineNStatusWise->map(function ($lines, $lk) use (&$totalInNOut) {
                if (!isset($totalInNOut[$lk])) $totalInNOut[$lk] = [];
                $lines->map(function ($pos, $pk) use (&$totalInNOut, $lk) {
                    if (!isset($totalInNOut[$lk][$pk])) $totalInNOut[$lk][$pk] = [];
                    $pos->map(function ($statuses, $statusk) use (&$totalInNOut, $lk, $pk) {
                        $totalInNOut[$lk][$pk][$statusk] = $statuses->sum('prod_qty');
                    });
                });
            });

            $wips = [];
            collect($totalInNOut)->map(function ($lines, $lk) use (&$wips) {
                collect($lines)->map(function ($pos, $pk) use (&$wips, $lk) {
                    $wip = 0;
                    if (isset($pos['In'])) {
                        $wip += $pos['In'];
                    }
                    if (isset($pos['Out'])) {
                        $wip -= $pos['Out'];
                    }
                    if (!isset($wips[$lk])) $wips[$lk] = [];
                    $wips[$lk][$pk] = $wip;
                });
            });

            $count_day = DB::table('daily_productions as dp')
                ->join('pt_sewing_daily_line_targets as pt', 'pt.id', 'dp.pt_daily_line_target_id')
                // ->join('hr_line as l', 'l.hr_line_id', 'pt.hr_line_id')
                ->whereBetween('pt.production_date', [$startOfTheMonth, $endOfTheMonth])
                ->whereBetween('dp.prod_date', [$startOfTheMonth, $endOfTheMonth])
                ->where('dp.mr_operation_type_id', 2)
                ->where('pt.hr_unit_id', (int)$fields['unit'])
                ->where('dp.prod_unit_id', (int)$fields['unit'])
                ->whereIn('pt.hr_line_id', $query->pluck('hr_line_id')->unique())
                ->whereIn('dp.stl_id', $query->pluck('stl_id')->unique())
                ->whereIn('dp.order_id', $query->pluck('order_id')->unique())
                ->whereIn('dp.po_id', $query->pluck('po_id')->unique())
                ->whereIn('dp.clr_id', $query->pluck('clr_id')->unique())
                ->where('dp.status', 'Out')
                // ->orderBy('l.hr_line_id', 'ASC')
                ->get();
            // dd($wips);
            $countDay = $count_day->groupBy(['hr_line_id', 'stl_id', 'order_id', 'po_id', 'clr_id']);

            $line_loading_plan = DB::table('line_loading_plan')->where('unit_id', (int)$fields['unit'])
                                    ->when(isset($fields['from_date']) && !empty($fields['from_date']), function ($q) use ($monthYear) {
                                        $q->where('plan_month_year', $monthYear);
                                    })
                                    ->whereIn('line_id', $query->pluck('hr_line_id')->unique())
                                    ->get();
            $line_loading_plan_l_p = $line_loading_plan->groupBy(['line_id', 'po_no']);
            $line_loading_plan_l_o = $line_loading_plan->groupBy(['line_id', 'order_no']);
            $buyers = buyer_by_id();
            $color = material_color_by_id();

            $line_target_data = $query->groupBy(['d_prod_date','group_key', 'order_id', 'po_id']);
            $expData = [];

            $line_target_data = collect($line_target_data)->map(function ($q) use ($buyers, $color, $countDay, $line_loading_plan_l_p, $line_loading_plan_l_o, $cpm, $wips, $avg_production_smv, &$expData) {
                $style_wise_item = $q->groupBy('stl_id');
                $q = collect($q)->map(function ($q) use ($buyers, $color, $countDay, $line_loading_plan_l_p, $line_loading_plan_l_o, $cpm, $wips, $style_wise_item, $avg_production_smv, &$expData) {
                    $b = collect($q)->map(function ($b) use ($buyers, $color, $countDay, $line_loading_plan_l_p, $line_loading_plan_l_o, $cpm, $wips, $style_wise_item, $avg_production_smv, &$expData) {
                        $a = collect($b)->map(function ($r) use ($buyers, $color, $countDay, $line_loading_plan_l_p, $line_loading_plan_l_o, $cpm, $wips, $style_wise_item, $avg_production_smv, &$expData) {
                            $d = collect($r[0])->except(['d_p_status', 'd_p_prod_qty']);
                            $d['wip'] = $wips[$d['hr_line_id']][$d['po_id']]??0;
                            $status_wise_out_qty = $r->groupBy('d_p_status');
                            $d['buyer'] = isset($r[0]->mr_buyer_b_id) ? $buyers[$r[0]->mr_buyer_b_id]->b_shortname : null;
                            $d['color_name'] = isset($r[0]->clr_id) ? $color[$r[0]->clr_id]->clr_name : null;
                            $d['man_hrs'] = isset($r[0]->man_hrs) ? unserialize($r[0]->man_hrs) : null;
                            $d['total_man_power'] = $r[0]->mo + $r[0]->helper + $r[0]->iron_man;
                            $calcResMin = collect($d['man_hrs'])->sum('calcResMin')??0;

                            if($calcResMin == 0 && $d['total_man_hrs'] > 0){
                                $d['day_working_hour'] = isset($d['total_man_power']) && $d['total_man_power'] > 0 ? ($d['total_man_hrs'] / $d['total_man_power']) : 0;
                            } else {
                                $d['day_working_hour'] = isset($d['total_man_power']) && $d['total_man_power'] > 0 ? ((collect($d['man_hrs'])->sum('calcResMin') / $d['total_man_power']) / 60) : 0;
                            }
                            $d['day_working_hour_centicimal'] = $d['day_working_hour'];
                            $expData[$r[0]->hr_floor_id][$r[0]->hr_line_name] = $d['day_working_hour'];

                            $d['sewing_start_date'] = isset($r->where('mr_operation_type_id', 2)->where('d_p_status', 'Out')->sortBy('d_prod_date')->first()->d_prod_date) ? $r->where('mr_operation_type_id', 2)->where('d_p_status', 'Out')->sortBy('d_prod_date')->first()->d_prod_date : null;
                            $d['running_days'] = isset($countDay[$r[0]->hr_line_id][$r[0]->stl_id][$r[0]->order_id][$r[0]->po_id][$r[0]->clr_id]) ? $countDay[$r[0]->hr_line_id][$r[0]->stl_id][$r[0]->order_id][$r[0]->po_id][$r[0]->clr_id]->count() : null;
                            $d['out_d_p_prod_qty'] = isset($status_wise_out_qty['Out']) ? $status_wise_out_qty['Out']->sum('d_p_prod_qty') : null;
                            $d['in_d_p_prod_qty'] = isset($status_wise_out_qty['In']) ? $status_wise_out_qty['In']->sum('d_p_prod_qty') : null;

                            $production_smv = 0;
                            $count = 0;
                            foreach (collect($style_wise_item)->first() as $s_item) {
                                foreach ($s_item as $item) {
                                    $production_smv = 0;
                                    $count++;
                                }
                            }
                            $d['avg_production_smv'] = $production_smv / $count ?? 0;

                            if($calcResMin == 0 && $d['total_man_hrs'] > 0){
                                $d['efficiency_percentage'] = ((((float)$d['out_d_p_prod_qty'] * (float)$avg_production_smv[$d['hr_line_name']]) / 60) / (float)$d['total_man_hrs']) * 100??0;
                            } else {
                                $d['efficiency_percentage'] = (collect($d['man_hrs'])->sum('calcResMin') / 60) != 0 ? ((((float)$d['out_d_p_prod_qty'] * (float)$avg_production_smv[$d['hr_line_name']]) / 60) / (collect($d['man_hrs'])->sum('calcResMin') / 60)) * 100 : 0;
                            }

                            $d['cpm'] = $cpm;
                            $d['line_cost_as_per_cpm'] = number_format(($d['total_man_hrs'] ?? 0) * 60 * $cpm, 2, '.', '');

                            if (isset($r[0]->po_id) && $r[0]->po_id != '') {
                                $line_loading_plan_data = $line_loading_plan_l_p[$r[0]->hr_line_id][$r[0]->po_no] ?? null;
                                if ($line_loading_plan_data == null) {
                                    $line_loading_plan_data = $line_loading_plan_l_o[$r[0]->hr_line_id][$r[0]->order_code] ?? null;
                                }
                            } else {
                                $line_loading_plan_data = $line_loading_plan_l_o[$r[0]->hr_line_id][$r[0]->order_code] ?? null;
                            }
                            $d['plan_target_efficiency'] = isset($line_loading_plan_data) ? $line_loading_plan_data->first()->plan_eff : null;

                            return $d;
                        })->values();
                        return $a;
                    })->values();
                    return $b;
                })->values();
                return $q;
            })->values();


            $orderdata = collect($line_target_data)->toArray();
            $arraymarageData  =    array_merge(...array_map('array_values',array_merge(...array_map('array_values',array_merge(...array_map('array_values', $orderdata))))));

            $line_target_data = $line_target_data->map(function ($s) use($arraymarageData) {
                return $s->map(function ($a) use($arraymarageData) {
                    return $a->map(function ($b) use($arraymarageData) {
                        return $b->map(function ($c) use($b, $arraymarageData) {
                            $c['profit_loss_bg'] = floatval($c['out_d_p_prod_qty'] == null || $c['out_d_p_prod_qty'] == '' ? 0 : $c['out_d_p_prod_qty']) * ($c['cm'] == null || $c['cm'] == '' ? 0 : floatval($c['cm'])) - floatval($c['line_cost_as_per_cpm']) < 0.0 ? '#ef4f4f' : '#c9f0da';

                            $orderdata = collect($arraymarageData)
                            ->where('hr_line_id',$c['hr_line_id'])
                            ->where('production_date',$c['production_date'])
                            ->where('out_d_p_prod_qty','!=','')->sortBy('out_d_p_prod_qty')->toArray();
                            // dd( $orderdata);
                            $singlItems = 0;
                            if(!empty(count($orderdata) > 0 )){
                                $total_man_hrs  =  collect($orderdata)->first()['total_man_hrs'];
                                $total_out_d_p_prod_qty = collect($orderdata)->sum('out_d_p_prod_qty');
                                if($total_out_d_p_prod_qty > 0){
                                    $singlItems = $total_man_hrs/ $total_out_d_p_prod_qty;
                                }else{
                                    $singlItems = 0;
                                }
                                $timeCal = 0;
                                $totalItels = (count($orderdata));
                                $sl = 1;
                                foreach ($orderdata as $name => $value) {
                                    if($totalItels == $sl){
                                        $orderdata[$name]['manhrs'] = $total_man_hrs-$timeCal;
                                        $sl += 1;
                                    }else{
                                        $man_hrs = intval($singlItems * $value['out_d_p_prod_qty']);
                                        $timeCal += $man_hrs;
                                        $orderdata[$name]['manhrs'] = $man_hrs;
                                        $sl += 1;
                                    }
                                }

                                $c['single_item_man_hrs'] = collect($orderdata)
                                ->where('hr_line_id',$c['hr_line_id'])
                                ->where('order_code',$c['order_code'])
                                ->where('po_id',$c['po_id'])->first()['manhrs'] ?? 0;
                            }else{
                                $c['single_item_man_hrs'] = 0;
                            }

                            return $c;
                        });
                    });
                });
            });

            // $line_target_data = $line_target_data->map(function ($s) {
            //     return $s->map(function ($a) {
            //         return $a->map(function ($b) {
            //             return $b->map(function ($c) use($b) {
            //                 $c['profit_loss_bg'] = floatval($c['out_d_p_prod_qty'] == null || $c['out_d_p_prod_qty'] == '' ? 0 : $c['out_d_p_prod_qty']) * ($c['cm'] == null || $c['cm'] == '' ? 0 : floatval($c['cm'])) - floatval($c['line_cost_as_per_cpm']) < 0.0 ? '#ef4f4f' : '#c9f0da';
            //                 $orderdata = collect($b)->sortBy('out_d_p_prod_qty')->toArray();
            //                 $total_man_hrs  = $orderdata[0]['total_man_hrs'];
            //                 $total_out_d_p_prod_qty = $b->sum('out_d_p_prod_qty');
            //                 if($total_out_d_p_prod_qty > 0){
            //                     $singlItems = $total_man_hrs/ $total_out_d_p_prod_qty;
            //                 }else{
            //                     $singlItems = 0;
            //                 }
            //                 $timeCal = 0;
            //                 $totalItels = (count($orderdata)-1);
            //                 foreach ($orderdata as $name => $value) {
            //                     if($totalItels == $name){
            //                         $orderdata[$name]['man_hrs'] = $total_man_hrs-$timeCal;
            //                     }else{
            //                         $man_hrs = intval($singlItems * $value['out_d_p_prod_qty']);
            //                         $timeCal += $man_hrs;
            //                         $orderdata[$name]['man_hrs'] = $man_hrs;
            //                     }
            //                 }
            //                 $c['single_item_man_hrs'] = collect($orderdata)->where('po_id',$c['po_id'])->first()['man_hrs'] ?? 0;
            //                 // dd($orderdata);
            //                 return $c;
            //             });
            //         });
            //     });
            // });
            $data[$_unit]['value'] = $line_target_data;
            
            $data[$_unit]['unit_name'] = isset($fields['unit']) ? unit_by_id()[(int)$_unit]['hr_unit_short_name'] : null;
            $data[$_unit]['production_date'] = $fields['from_date'] ?? '';
        });

        return $data;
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

    public function operator_skill_summary_report($input)
    {
        $unit_id = $input['unit'][0];
        $floorIds = isset($input['floor_ids']) ? $input['floor_ids'] : [];
        $floors = count($floorIds) > 0 ? collect(floor_by_id())->where('hr_floor_unit_id',$unit_id)->whereIn('hr_floor_id',$floorIds)->sortBy('hr_floor_id')->all() :  collect(floor_by_id())->where('hr_floor_unit_id',$unit_id)->sortBy('hr_floor_id')->all();
        $lines = collect(line_by_id())->where('hr_line_unit_id',$unit_id)->where('opr_id',2)->sortBy('hr_line_floor_id')->groupBy('hr_line_floor_id')->all();
        $processGrade = ProcessGrade::selectRaw("id,grade_name,type")->get()->keyBy('id');

        $processGradeOperations = DB::table('mbm_ie.skill_matrix_details as smd')
        ->join('mbm_ie.skill_matrix_master as sm','smd.master_id','sm.id')
        ->join('mbm_ie.operation_list as ol','smd.operation_id','ol.id')
        ->whereIn('smd.pg_id',collect($processGrade)->pluck('id')->all())
        ->where('sm.unit_id',$unit_id)
        ->select('smd.pg_id','smd.operation_id','ol.operation_name')
        ->groupBy('smd.pg_id','smd.operation_id')
        ->get()->groupBy('pg_id');

        $lineProcessGradeWiseTotalEmployee = DB::table('mbm_ie.skill_matrix_master as m')
        ->join('hr_line as l', 'm.line_id', 'l.hr_line_id')
        ->whereIn('m.pg_id', collect($processGrade)->pluck('id')->all())
        ->selectRaw("m.line_id, m.pg_id, COUNT(m.id) as total,CONCAT_WS('_',m.line_id, m.pg_id) as line_process")
        ->whereNotNull('m.line_id')
        ->whereNotNull('m.pg_id')
        ->where('m.unit_id', $unit_id)
        ->when(count($floorIds) > 0, function ($q) use ($floorIds) {
            $q->whereIn('l.hr_line_floor_id', $floorIds);
        })
        ->groupBy('m.line_id', 'm.pg_id')
        ->get()->keyBy('line_process');

        $floorData = [];
        foreach ($floors as $fkey => $floor) {
            // Get lines for the current floor
            $floorLines = $lines[$floor['hr_floor_id']] ?? [];

            // Skip this floor if no lines are found
            if (count($floorLines) === 0) {
                continue;
            }

            // Initialize report data for this floor
            $floorData[$fkey] = [
                'name' => $floor['hr_floor_name'],
                'lines' => [],
                'process_total' => [],
                'required_total' => []
            ];

            foreach ($floorLines as $lkey => $line) {
                $floorData[$fkey]['lines'][$lkey] = [
                    'name' => $line['hr_line_name'],
                    'process_grades' => [],
                    'total' => 0
                ];

                foreach ($processGrade as $pkey => $process) {
                    $lineProcessKey = $line['hr_line_id'] . '_' . $pkey;
                    $total = $lineProcessGradeWiseTotalEmployee[$lineProcessKey]->total ?? 0;

                    // Store total for the process grade in the current line
                    $floorData[$fkey]['lines'][$lkey]['process_grades'][$pkey] = $total;
                    $floorData[$fkey]['lines'][$lkey]['total'] += $total;

                    // Accumulate the total per process at the floor level
                    $floorData[$fkey]['process_total'][$pkey] = ($floorData[$fkey]['process_total'][$pkey] ?? 0) + $total;

                    // Initialize or update required_total for each process, set to 0 for now
                    if (!isset($floorData[$fkey]['required_total'][$pkey])) {
                        $floorData[$fkey]['required_total'][$pkey] = 0;
                    }
                }
            }
        }

        $data['floor_data'] = $floorData;
        $data['process_grades'] = collect($processGrade)->values()->sortBy('id');
        $data['process_grade_operations'] = $processGradeOperations;
        return $data;
    }


}
