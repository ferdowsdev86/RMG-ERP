<?php

namespace App\Http\Controllers\Hr\Reports;

use Carbon\Carbon;
use Carbon\CarbonPeriod;
use App\Models\Hr\Benefits;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use App\Http\Controllers\Controller;
use App\Exports\Hr\SalarySheetExport;
use App\Repository\Hr\SalaryRepository;
use DB, Excel, DateInterval, DatePeriod;
use App\Repository\Hr\EmployeeRepository;

class ReportBuilderController extends Controller
{
    protected $salary;
    protected $employee;
    private const STATUS_PRESENT = 'P';
    private const STATUS_LEAVE = 'L';
    private const STATUS_ABSENT = 'A';
    private const TYPE_CONFIG = [
        'QI' => ['department_ids' => [66]],
        'HP' => ['designation_ids' => [201, 426, 473]],
        'OP' => ['designation_ids' => [283, 298, 329, 374, 398, 400, 405, 414, 425, 454, 472]],
        'LIM' => ['designation_ids' => [255, 271, 285, 315, 355]],
        'CUT' => ['section_ids' => [124], 'exclude_designation_ids' => [201, 426, 473, 255, 271, 285, 315, 355, 283, 298, 329, 374, 398, 400, 405, 414, 425, 454, 472]],
        'OTHERS' => []
    ];

    private const ALLOWED_DEPARTMENT_IDS = [65, 66];//65=Production,66=QA
    private const ALLOWED_DESIGNATION_IDS = [
        201, 426, 473, // HP
        283, 298, 329, 374, 398, 400, 405, 414, 425, 454, 472, // OP
        255, 271, 285, 315, 355 // LIM
    ];


    public function __construct(SalaryRepository $salary, EmployeeRepository $employee)
    {
        ini_set('zlib.output_compression', 1);
        $this->salary = $salary;
        $this->employee = $employee;
    }

    public function index(Request $request)
    {
        $data['lastSegment'] = request()->segment(count(request()->segments()));
        $yearMonth = $request->year_month??date('Y-m');
        // if(date('d') < 10){
        //     $yearMonth = date('Y-m', strtotime('-1 month'));
        // }
        $data['input'] = $request->all();
        $data['yearMonth'] = $yearMonth;
        $data['date'] = date('Y-m-d');
        $data['salaryMin'] = 0;
        $data['salaryMax'] = null;// Benefits::getSalaryRangeMax();
        $data['unitList']  = collect(unit_by_id())->whereIn('hr_unit_id', auth()->user()->unit_permissions())->pluck('hr_unit_short_name', 'hr_unit_id');
        $data['locationList']  = collect(location_by_id())->whereIn('hr_location_id', auth()->user()->location_permissions())->pluck('hr_location_short_name', 'hr_location_id');
        $data['areaList']  = collect(area_by_id())->pluck('hr_area_name', 'hr_area_id');
        $data['empType']  = collect(emp_type_by_id())->pluck('hr_emp_type_name', 'emp_type_id');
        $data['department']  = collect(department_by_id())->values();
        $data['designation']  = collect(designation_by_id())->where('hr_designation_status', 1)->whereIn('hr_designation_emp_type', [1,2])->values();
        $data['section']  = collect(section_by_id())->values();
        $data['empStatus']  = ['1'=>'Active', '6'=>'Maternity', '2'=>'Resign', '5'=>'Left'];
        $data['reportType'] = ['employee'=>'Employees'];

        $data['hrFloors'] = DB::table('hr_floor')
                ->where('hr_floor_status',1)
                ->select('hr_floor_id', 'hr_floor_name as name','hr_floor_unit_id')
                ->orderBy('hr_floor_id','ASC')->get();

         $data['hrLines'] = DB::table('hr_line as l')
                ->join('hr_floor as f', 'l.hr_line_floor_id', 'f.hr_floor_id')
                ->join('hr_unit as u', 'l.hr_line_unit_id', 'u.hr_unit_id')
                ->selectRaw("l.hr_line_id,CONCAT(CONCAT(l.hr_line_name,' (',f.hr_floor_name),')') as line_name, l.hr_line_floor_id,l.hr_line_unit_id")
                ->where('l.hr_line_unit_id', '<>', 5)
                ->orderBy('l.hr_line_floor_id')
                ->orderBy('l.hr_line_id')
                ->get();
        /*$data['getType'] = ['employee', 'increment', 'attendance', 'absenteeism'];
        if(!auth()->user()->can('Salary Report')){
            unset($data['getType']['increment']);
        }*/
        // $data['getType'] = [];
        // $data['getType'] = ['employee', 'attendance', 'absenteeism'];
        // $data['getType'] = ['employee'=>'Employee', 'attendance'=>'Attendance', 'absenteeism'=>'Absenteeism'];
        $data['getType'] = [
            ['key'=>'employee','value'=>'Employee'],
            ['key'=>'attendance','value'=>'Attendance'],
            ['key'=>'absenteeism','value'=>'Absenteeism'],
            ['key'=>'head_count','value'=>'Head Count'],
        ];

        if(auth()->user()->can('Management Late Report')){
            // array_push($data['getType'], 'management_late'=>'Management Late');
            // $data['getType']['management_late'] = 'Management Late';
            $data['getType'][] = ['key'=>'management_late','value'=>'Management Late'];
        }
        // dd($data['getType']);
        $data['salary_show_flag'] = auth()->user()->can('Salary Report');
        if(!auth()->user()->can('Attendance Report') && auth()->user()->can('Department Head')) {
            $data['salary_show_flag'] = true;
            $departId = auth()->user()->employee->as_department_id;
            $data['department'] = collect($data['department'])->where('hr_department_id', $departId)->values();
            $data['section'] = collect($data['section'])->where('hr_section_department_id', $departId)->values();
        }
        return view('hr.reports.employee.index', compact('data'));
    }

    public function getSection(Request $request)
    {
        $input = $request->all();
        $result['type'] = 'error';
        try {
            $section = section_by_id();
            if(count($input['department_id']) > 0){
                $section = collect(section_by_id())->whereIn('hr_section_department_id', $input['department_id'])->all();
            }
            $getSection = collect($section)->values();
            $result['type'] = 'success';
            $result['value'] = $getSection;
            return $result;
        } catch (\Exception $e) {
            $result['message'] = $e->getMessage();
            return $result;
        }
    }

    public function getDesignation(Request $request)
    {
        $input = $request->all();
        $result['type'] = 'error';
        try {
            $designation = collect(designation_by_id())->where('hr_designation_status', 1);
            if(count($input['emp_type_id']) > 0){
                $designation = collect($designation)->whereIn('hr_designation_emp_type', $input['emp_type_id'])->all();
            }
            $getDesignation = collect($designation)->values();
            $result['type'] = 'success';
            $result['value'] = $getDesignation;
            return $result;
        } catch (\Exception $e) {
            $result['message'] = $e->getMessage();
            return $result;
        }
    }

    public function empReport(Request $request)
    {
        $result['type'] = 'success';
        $input = $request->all();

        if($input['report_type'] === 'head_count')
        {
            return response()->json($this->headCountReport($input));
        }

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
            $departmentHeadStatus = 0;
            $dGradeSeqNo = 0;
            $user = auth()->user();
            if (!$user->can('Attendance Report') && $user->can('Department Head')) {
                $departmentHeadStatus = 1;
                $departId = $user->employee->as_department_id;
                $desigId = $user->employee->as_designation_id;
                $dGradeSeqNo = $getDesignation[$desigId]['grade_sequence']??0;
                $filter_data = [];

                if (!$request->filled('department')) {
                    $filter_data['department'] = collect($getDepartment)
                        ->where('hr_department_id', $departId)
                        ->pluck('hr_department_id')
                        ->values();
                }

                if (!$request->filled('section')) {
                    $filter_data['section'] = collect($getSection)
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
                ->select('b.as_id', 'b.associate_id as id', 'b.as_name as name', 'b.as_status AS emp_status', 'b.as_status_date', 'b.as_ot AS ot_status', 'b.as_gender as gender', 'b.as_pic', 'b.as_emp_type_id', 'b.as_designation_id', 'b.as_department_id', 'b.as_section_id', 'b.as_subsection_id', 'b.as_oracle_code', 'b.as_doj', 'b.as_line_id', 'b.as_floor_id', 'b.temp_id', 'b.as_oracle_sl', 'b.as_area_id', 'b.as_unit_id', 'b.as_location', 'b.as_rfid_code as rfid', 'b.as_shift_id as shift', 'b.as_contact as phone', 'b.shift_roaster_status as roster_status', 'b.as_dob as dob',
                    'ben.ben_as_id', 'ben.ben_current_salary as salary', 'ben.bank_no', 'ben.bank_name', 'ben.ben_cash_amount as cash_payable', 'ben.ben_bank_amount as bank_payable', 'ben.ben_tds_amount'
                )
                ->whereIn('b.as_unit_id', $input['unit'])
                ->whereIn('b.as_location', $input['location'])
                ->whereIn('b.as_status', $input['emp_status'])
                ->leftJoin('hr_benefits as ben', 'b.associate_id', 'ben.ben_as_id');
            if(isset($request->department) && count($request->department) > 0){
                $query->whereIn('b.as_department_id', $request->department);
            }

            if(isset($request->section) && count($request->section) > 0){
                $query->whereIn('b.as_section_id', $request->section);
            }

            if(isset($request->emp_type) && count($request->emp_type) > 0){
                $query->whereIn('b.as_emp_type_id', $request->emp_type);
            }

            if(isset($request->otnonot) && count($request->otnonot) > 0){
                $query->whereIn('b.as_ot', $request->otnonot);
            }

            if(isset($request->emp_status) && count($request->emp_status) > 0){
                $query->whereIn('b.as_status', $request->emp_status);
            }
            
            $getEmployees = $query->get();
            // dd($getEmployees);

            /*$getBenefit = DB::table('hr_benefits')
                ->select('ben_as_id', 'ben_current_salary', 'bank_no', 'bank_name', 'ben_cash_amount', 'ben_bank_amount', 'ben_tds_amount')
                ->get()
                ->keyBy('ben_as_id');*/
            $associateIds = collect($getEmployees)->pluck('associate_id')->unique();
            $getBenefit = [];
            if($input['report_type'] == 'employee'){
                $advData = DB::table('hr_as_adv_info')
                    ->select('emp_adv_info_as_id', 'emp_adv_info_per_vill', 'emp_adv_info_per_po', 'emp_adv_info_pres_house_no', 'emp_adv_info_pres_road', 'emp_adv_info_pres_po', 'emp_adv_info_per_dist', 'emp_adv_info_per_upz', 'emp_adv_info_spouse', 'emp_adv_info_nid', 'emp_adv_info_fathers_name', 'emp_adv_info_mothers_name', 'emp_adv_info_religion')
                    ->when(!empty($associateIds), function ($query) use ($associateIds) {
                        return $query->whereIn('emp_adv_info_as_id', $associateIds);
                    })
                    ->get()
                    ->keyBy('emp_adv_info_as_id');

                $medicalData = DB::table('hr_med_info')
                    ->select('med_blood_group', 'med_as_id')
                    ->when(!empty($associateIds), function ($query) use ($associateIds) {
                        return $query->whereIn('med_as_id', $associateIds);
                    })
                    ->pluck('med_blood_group', 'med_as_id');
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
                // dis
                $getDist = DB::table('hr_dist')
                    ->select('dis_name', 'dis_id')
                    ->pluck('dis_name', 'dis_id');
                // upa
                $getUpa = DB::table('hr_upazilla')
                    ->select('upa_name', 'upa_id')
                    ->pluck('upa_name', 'upa_id');
            }else{
                $advData = [];
                $getUpa = [];
                $getDist = [];
                $educations = [];
                $educationDegree = [];
                $medicalData = [];
            }
            $accessIds = [183, 84, 18];
            $secondAccessIds = [85,183, 84, 18];

            $employees = collect($getEmployees)->map(function($q) use ($getGrade, $getDesignation, $getDepartment, $getSection, $getUnit, $getBenefit, $getLocation, $getSubSection, $getLine, $getFloor, $getEmpType, $advData, $medicalData, $educationDegree, $educations, $getDist, $getUpa, $accessIds, $secondAccessIds) {

                // $benefit = $getBenefit[$q->id]??'';
                if(!empty($q->salary)){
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

                    $q->grade_sequence = $gradeSequence;
                    $q->grade_name = $gradeName;

                    /*$q->bank_no = $benefit->bank_no??'';
                    $q->bank_name = $benefit->bank_name??'';
                    $q->cash_payable = $benefit->ben_cash_amount??0;
                    $q->bank_payable = $benefit->ben_bank_amount??0;
                    $q->salary = $benefit->ben_current_salary??0;*/
                    if(in_array($q->id, ['96F010023B', '15G999901Q'])){
                        if(in_array(auth()->user()->id, $accessIds) && $q->id == '96F010023B'){
                            $q->salary = 850000;
                        }elseif(in_array(auth()->user()->id, $secondAccessIds) && $q->id == '15G999901Q'){
                            $q->salary = 900000;
                        }else{
                            $q->salary = 0;
                        }
                    }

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
                }

            })->all();

            $getData = collect(array_filter($employees))->sortByDesc(function ($d) {
                return ($d->grade_sequence.$d->salary);
            })->values();
            if($departmentHeadStatus == 1) {
                $getData = $getData->where('grade_sequence', '<=', $dGradeSeqNo);
            }
            $getData = $this->getEmployeeByFilterAll($input, $getData);

            $urldata = http_build_query($input) . "\n";
            $input['columns'] = collect($input['columns'])->sortBy('sl');
            $result['data'] = $getData;
            $result['totalEmployees'] = collect($getData)->count();
            $result['totalSalary'] = collect($getData)->sum('salary');
            $result['input'] = $input;
            $result['url_data'] = url("/hr/reports/employees-report?$urldata&export=excel");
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

            // $result['columns'] = json_decode($input['columns']);
            if(in_array($input['report_type'], ['attendance', 'absenteeism','management_late'])){
                return $this->getAttendanceReport($result);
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

    public function getAttendanceReport($params)
    {
        try {
            $input = $params['input'];
            if($input['date_type'] == 'month'){
                $startDate = date('Y-m-d', strtotime($input['year_month'].'-01'));
                if($input['year_month'] == date('Y-m')){
                    $endDate = date('Y-m-d');
                }else{
                    $endDate = date('Y-m-t', strtotime($startDate));
                }
            }else{
                $startDate = $input['from_date'];
                $endDate = $input['to_date'];
            }
            $params['start_date'] = $startDate;
            $params['end_date'] = $endDate;

            // attendance
            $getAtt = $this->getAttendanceData($input['unit'], $startDate, $endDate, $params['input']);
            // leave
            $getLeave = $this->getLeaveData($startDate, $endDate);

            // holiday
            $getHoliday = $this->getHolidayData($startDate, $endDate);

            // holiday roster
            $rosterHoliday = $this->getRosterHolidayData($startDate, $endDate);
            $additionColumn = [];
            $startDate = new \DateTime($startDate);
            $endDate = new \DateTime($endDate);
            $endDate->modify("+1 day");
            $interval = DateInterval::createFromDateString('1 day');
            $dates = new DatePeriod($startDate, $interval, $endDate);
            // dd($params['data'], $getAtt);
            $input = $params['input'];
            // dd($input);
            // data
            $params['data'] = collect($params['data'])->map(function($q) use ($getAtt, $getLeave, $getHoliday, $rosterHoliday, $dates, $input){
                if($input['report_type'] == 'management_late'){
                    if(!isset($getAtt[$q->as_id])){
                        return ;
                    }
                    if($q->location == 'CEW-2'){
                        $q->location = 'CEW';
                    }
                    if($q->location == 'MFW'){
                        $q->location = 'MBM';
                    }
                    if($q->location == 'HO'){
                        $q->loc_sl = 100;
                    }elseif($q->location == 'MBM'){
                        $q->loc_sl = 99;
                    }elseif($q->location == 'CEIL'){
                        $q->loc_sl = 98;
                    }elseif($q->location == 'CEW'){
                        $q->loc_sl = 97;
                    }elseif($q->location == 'AQL'){
                        $q->loc_sl = 96;
                    }else{
                        $q->loc_sl = 0;
                    }
                }
                $asId = $q->as_id;
                $associate = $q->id;
                $q->attendance = [];
                $totalAbsent = 0;
                $totalLate = 0;
                $totalPresent = 0;
                foreach($dates as $key => $dt){
                    $date = $dt->format('Y-m-d');
                    // check att/holiday/leave/absent
                    $attData = [];
                    if(isset($getLeave[$associate]) && in_array($date, $getLeave[$associate])){
                        $attData['status'] = 'leave';
                    }else if(isset($getAtt[$asId]) && in_array($date, array_keys($getAtt[$asId]))){
                        // if($input['report_type'] == 'management_late'){
                        //     $getAtt[$asId][$date]->late_status = '1';
                        // }
                        $attData['status'] = 'present';
                        $attData['info'] = $getAtt[$asId][$date];
                    }else if(isset($rosterHoliday[$associate]) && in_array($date, $rosterHoliday[$associate])){
                        $attData['status'] = 'weekend';
                    }else if($q->roster_status == 0 && isset($getHoliday[$q->as_unit_id]) && in_array($date, $getHoliday[$q->as_unit_id])){
                        $attData['status'] = 'weekend';
                    }else{
                        $attData['status'] = 'absent';
                        $totalAbsent += 1;
                    }
                    $q->attendance[date('d', strtotime($date))] = $attData;
                }
                if(isset($getAtt[$asId])){
                    $totalPresent = count($getAtt[$asId])??0;
                }

                if($totalPresent > 0){
                    $totalLate = collect($getAtt[$asId])->where('late_status', 1)->count();
                }
                $q->attendance['total present']['status'] = $totalPresent;
                $q->attendance['total absent']['status'] = $totalAbsent;
                $q->attendance['total late']['status'] = $totalLate;
                if($input['report_type'] == 'management_late'){
                    if($totalLate > 0) {
                        return $q;
                    }
                }else{
                    return $q;
                }
            })->filter()->sortByDesc('loc_sl');
            if(isset($input['global_search']) && $input['global_search'] != ''){
                $params['data'] = collect($params['data'])->where('location', $input['global_search']);
            }
            // dd($params['data']);
            // dd($params['data'][0]);
            foreach($dates as $key => $dt){
                $additionColumn[] = $dt->format('d');
            }
            // $additionColumn['summary'] = ['total present', 'total absent', 'total late'];

            $params['addColumnInfo'] = $additionColumn;
            if(in_array($input['report_type'], ['attendance', 'management_late'])){
                $params['addColumnSummary'] = ['total present', 'total absent', 'total late'];
            }else{
                $params['addColumnSummary'] = ['total absent'];
            }
            $params['addColumnSummary'] = ['total present', 'total absent', 'total late'];
            $params['totalEmployees'] = collect($params['data'])->count();
            if(isset($input['export']) && $input['export'] == 'excel'){

                $filename = $input['report_type'].' Report - ';
                $filename .= '.xlsx';
                return Excel::download(new SalarySheetExport($params, 'report_builder'), $filename);
            }

            $params['location_wise_data'] = collect($params['data'])->groupby('location', true)->map(function($q){
                return $q->count()??0;
            });
            return response()->json($params);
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

        if(isset($input['min_sal']) && isset($input['max_sal']) && $input['min_sal'] != null && $input['max_sal'] != null){
            $collection = collect($collection)->whereBetween('salary', [$input['min_sal'], $input['max_sal']]);
        } elseif(isset($input['min_sal']) && $input['min_sal'] != null) {
            $collection = collect($collection)->where('salary', '>=', $input['min_sal']);
        }elseif(isset($input['max_sal']) && $input['max_sal'] != null) {
            $collection = collect($collection)->where('salary', '<=', $input['max_sal']);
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
            $collection = collect($collection)->where('service_count', '>=', $input['min_len']);
        }

        if(isset($input['max_len']) && $input['max_len'] != null){
            $collection = collect($collection)->where('service_count', '<=', $input['max_len']);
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

        /*$collection = collect($dataRow);

        $inputFilters = [
            'employee' => 'as_id',
            'min_sal' => 'salary',
            'max_sal' => 'salary',
            'area' => 'as_area_id',
            'subSection' => 'as_subsection_id',
            'designation' => function ($query) use ($input) {
                if (count($input['designation']) == 1 && isset($input['designation_condition'])) {
                    if (isset($input['to_designation_sequence'])) {
                        return ['grade_sequence', '>=', $input['designation_sequence'], 'and', 'grade_sequence', '<=', $input['to_designation_sequence']];
                    } else {
                        return ['grade_sequence', $input['designation_condition'], $input['designation_sequence']];
                    }
                } else {
                    return ['as_designation_id', $input['designation']];
                }
            },
            'emp_type' => 'as_emp_type_id',
            'otnonot' => 'ot_status',
            'min_len' => 'service_length',
            'max_len' => 'service_length',
            'from_doj' => function ($query) use ($input) {
                return ['doj', '>=', date('Y-m-d', strtotime($input['from_doj'].'-01'))];
            },
            'to_doj' => function ($query) use ($input) {
                return ['doj', '<=', $input['to_doj'].'-31'];
            },
            'from_eoj' => function ($query) use ($input) {
                return ['as_status_date', '>=', date('Y-m-d', strtotime($input['from_eoj'].'-01'))];
            },
            'to_eoj' => function ($query) use ($input) {
                return ['as_status_date', '<=', $input['to_eoj'].'-31'];
            },
            'selected' => function ($query) use ($input) {
                return $input['selected'] == 'null' ? ['report_group', null] : [$input['report_group'], $input['selected']];
            },
        ];

        foreach ($input as $key => $value) {
            if (isset($inputFilters[$key]) && $value !== null) {
                $filter = $inputFilters[$key];
                if (is_callable($filter)) {
                    $filter = $filter($collection);
                }
                if ($filter !== null) {
                    $collection = $collection->where(...$filter);
                }
            }
        }

        return $collection;
        */
    }

    public function getConditionSymbol($value='')
    {
        if($value == 'less than'){
            $sym = '<';
        }elseif($value == 'greater than'){
            $sym = '>';
        }elseif($value == 'equal less than'){
            $sym = '<=';
        }elseif($value == 'equal greater than'){
            $sym = '>=';
        }else{
            $sym = '=';
        }
        return $sym;
        /*$symbols = [
            'less than' => '<',
            'greater than' => '>',
            'equal less than' => '<=',
            'equal greater than' => '>=',
            'default' => '=',
        ];

        $sym = $symbols[$value] ?? $symbols['default'];
        return $sym;
        */
    }

    public function getAttendanceData($unit, $startDate, $endDate, $input)
    {
        // dd($input);
        /*$getUnitTable = [];
        foreach ($unit as $value) {
            $getUnitTable[$value] = get_att_table($value);
        }
        $getUnitTable = array_unique($getUnitTable);*/
        $getUnitTable = collect($unit)
            ->mapWithKeys(fn($value) => [$value => get_att_table($value)])
            ->unique();
        $getAtt = [];
        $month = date('m', strtotime($startDate));
        $year = date('Y', strtotime($startDate));
        
        /*$modifyLogs = DB::table('hr_salary_modify_log')
            ->whereIn('unit_id', $getUnitTable->keys())
            ->where('s_month', $month)
            ->where('s_year', $year)
            ->where('status', 2)
            ->pluck('unit_id')
            ->toArray();*/
        $modifyLogs = DB::table('hr_salary_modify_log as sml')
            ->join('salary_audit as sa', function ($join) {
                $join->on('sml.unit_id', '=', 'sa.unit_id')
                     ->on('sml.s_month', '=', 'sa.month')
                     ->on('sml.s_year', '=', 'sa.year');
            })
            ->whereIn('sml.unit_id', $getUnitTable->keys())
            ->where('sml.s_month', $month)
            ->where('sml.s_year', $year)
            ->where('sml.status', 2)
            ->pluck('sml.unit_id')
            ->toArray();

        foreach ($getUnitTable as $unitId => $table) {
            if (in_array($unitId, $modifyLogs)) {
                $table = 'hr_att_modification';
            }
            $attQuery = DB::table($table)
                ->select('as_id', 'in_date', 'remarks', DB::raw('DATE_FORMAT(in_time, "%H:%i") as intime'), DB::raw('DATE_FORMAT(out_time, "%H:%i") as outtime'))
                ->whereBetween('in_date', [$startDate, $endDate]);
            if($input['report_type'] == 'management_late'){
                if (!empty($input['default_late'])) {
                    $defaultLate = date('H:i:s', strtotime($input['default_late']));
                    $attQuery->addSelect(DB::raw("
                        CASE
                            WHEN in_time IS NULL THEN 1
                            WHEN remarks = 'DSI' THEN 1
                            WHEN TIME(in_time) < '$defaultLate' THEN 0
                            WHEN TIME(in_time) > '$defaultLate' THEN 1
                            ELSE late_status
                        END AS late_status
                    "));
                } else {
                    $attQuery->addSelect(DB::raw("
                        CASE
                            WHEN in_time IS NULL THEN 1
                            WHEN remarks = 'DSI' THEN 1
                            ELSE late_status
                        END AS late_status
                    "));
                }
            }else{
                $attQuery->addSelect('late_status');
            }
            $att = $attQuery->orderBy('in_date')
                ->get()
                ->groupBy('as_id', true);
            $attKey = collect($att)->map(function($q){
                return collect($q)->keyBy('in_date');
            })->toArray();

            if(count($getAtt) > 0){
                $getAtt = $getAtt + $attKey;
            }else{
                $getAtt = $attKey;
            }
        }

        return $getAtt;
    }

    public function getLeaveData($startDate, $endDate)
    {
        $getLeave = DB::table('hr_leave')
            ->select('leave_ass_id', 'leave_from', 'leave_to')
            ->where('leave_to','>=', $startDate)
            ->where('leave_from','<=', $endDate)
            ->get()
            ->groupBy('leave_ass_id', true);
        $leaveData = [];
        foreach ($getLeave as $key => $leave) {
            foreach ($leave as $l) {
                $period = CarbonPeriod::create($l->leave_from, $l->leave_to);
                foreach ($period as $date) {
                    if($date->format('Y-m-d') >= $startDate && $date->format('Y-m-d') <= $endDate){
                        $leaveData[$key][] = $date->format('Y-m-d');
                    }
                }
            }
        }
        return $leaveData;
    }

    public function getHolidayData($startDate, $endDate)
    {
        $getHoliday = DB::table('hr_yearly_holiday_planner')
            ->select('hr_yhp_unit', 'hr_yhp_dates_of_holidays')
            ->whereBetween('hr_yhp_dates_of_holidays', [$startDate, $endDate])
            ->whereIn('hr_yhp_open_status', [0,2])
            ->get()
            ->groupBy('hr_yhp_unit', true);
        return collect($getHoliday)->map(function($q){
            return $q->sortBy('hr_yhp_dates_of_holidays')->pluck('hr_yhp_dates_of_holidays');
        })->toArray();
    }

    public function getRosterHolidayData($startDate, $endDate)
    {
        $getRosterHoliday = DB::table('holiday_roaster')
            ->select('as_id', 'date')
            ->whereBetween('date', [$startDate, $endDate])
            ->whereIn('remarks', ['Holiday', 'OT'])
            ->get()
            ->groupBy('as_id', true);
        return collect($getRosterHoliday)->map(function($q){
            return $q->sortBy('date')->pluck('date');
        })->toArray();
    }

    private function headCountReport($input)
    {

        $unit_id = collect($input['unit'])->first();
        $from_date = $to_date = null;
        if($input['date_type'] == 'month')
        {
            $from_date = date('Y-m-01',strtotime($input['year_month']));
            $to_date = (date('Y-m',strtotime($input['year_month'])) == date('Y-m')) ? date('Y-m-d') : date('Y-m-t',strtotime($input['year_month']));
        }else{
            $from_date = $input['from_date'];
            $to_date = $input['to_date'];
        }

        $hr_lines = DB::table('hr_line as l')
                ->join('hr_floor as f', 'l.hr_line_floor_id', 'f.hr_floor_id')
                ->selectRaw("l.hr_line_id,l.hr_line_name, l.hr_line_floor_id,f.hr_floor_name,l.operation_type")
                ->where('l.hr_line_unit_id', '<>', 5)
                ->where('l.hr_line_unit_id', $unit_id)
                ->whereIn('l.operation_type', [1,2,3])
                ->orderBy('l.hr_line_name')
                ->orderBy('f.hr_floor_name')
                ->get();

        $line_ids = $hr_lines->pluck('hr_line_id')->unique()->all();
        $operationWiseGrouped =  $this->groupByOperationType($hr_lines);
        $head_count_data = $this->getLatestEmployeeLines($unit_id,$from_date,$to_date);

        foreach ($head_count_data as $key => &$value) {
            $value = collect($value)->merge($operationWiseGrouped)->all();

            $newEmployees = collect($value['employees'])->where('as_doj',$value['date']);
            $oldEmployees = collect($value['employees'])->where('as_doj','<>',$value['date']);

            $value['Cutting']['floors'][0]['total_onroll_mp'] = collect($oldEmployees)->where('type','CUT')->count();
            $value['Cutting']['floors'][0]['total_present_mp'] = collect($oldEmployees)->where('type','CUT')->where('status','P')->count();
            $value['Cutting']['floors'][0]['total_absent_mp'] = collect($oldEmployees)->where('type','CUT')->where('status','A')->count();
            $value['Cutting']['floors'][0]['total_leave'] = collect($oldEmployees)->where('type','CUT')->where('status','L')->count();
            $value['Cutting']['floors'][0]['total_absent_pctg'] = $value['Cutting']['floors'][0]['total_onroll_mp'] > 0 && $value['Cutting']['floors'][0]['total_absent_mp'] > 0 ? number_format(($value['Cutting']['floors'][0]['total_absent_mp']/$value['Cutting']['floors'][0]['total_onroll_mp'])*100,2,'.','') : 0;

            $total_expand_length = 5;
            $total_not_expand_length = 5 + count($value['Finishing']['floors']) + count($value['Sewing']['floors']);
            foreach ($value['Finishing']['floors'] as $key => &$floor) {
                foreach ($floor['lines'] as $key => &$line) {
                    $line_emp = collect($oldEmployees)->where('line_id',$line['line_id']);

                    $line_emp_leave = $line_emp->where('status','L')->count();
                    $line['total_leave'] = $line_emp_leave;
                    $floor['total_leave'] += $line_emp_leave;
                    //Line Onroll Data
                    $line_qi = $line_emp->where('type','QI')->count();
                    $line_hp = $line_emp->where('type','HP')->count();
                    $line_other = $line_emp->whereNotIn('type',['QI','HP'])->count();
                    $line_total = $line_qi+$line_hp+$line_other;
                    $line['onroll_mp']['qi'] = $line_qi;
                    $line['onroll_mp']['hp'] = $line_hp;
                    $line['onroll_mp']['other'] = $line_other;
                    $line['onroll_mp']['total'] = $line_total;

                    //Floor Onroll Data
                    $floor['total_onroll_mp']['qi'] += $line_qi;
                    $floor['total_onroll_mp']['hp'] += $line_hp;
                    $floor['total_onroll_mp']['other'] += $line_other;
                    $floor['total_onroll_mp']['total'] += $line_total;
                    //Line Present Data
                    $line_qi_present = $line_emp->where('type','QI')->where('status','P')->count();
                    $line_hp_present = $line_emp->where('type','HP')->where('status','P')->count();
                    $line_other_present = $line_emp->whereNotIn('type',['QI','HP'])->where('status','P')->count();
                    $line_total_present = $line_qi_present+$line_hp_present+$line_other_present;
                    $line['present_mp']['qi'] = $line_qi_present;
                    $line['present_mp']['hp'] = $line_hp_present;
                    $line['present_mp']['other'] = $line_other_present;
                    $line['present_mp']['total'] = $line_total_present;

                    //Floor Present Data
                    $floor['total_present_mp']['qi'] += $line_qi_present;
                    $floor['total_present_mp']['hp'] += $line_hp_present;
                    $floor['total_present_mp']['other'] += $line_other_present;
                    $floor['total_present_mp']['total'] += $line_total_present;
                    //Line Absent Data
                    $line_qi_absent = $line_emp->where('type','QI')->where('status','A')->count();
                    $line_hp_absent = $line_emp->where('type','HP')->where('status','A')->count();
                    $line_other_absent = $line_emp->whereNotIn('type',['QI','HP'])->where('status','A')->count();
                    $line_total_absent = $line_qi_absent+$line_hp_absent+$line_other_absent;
                    $line['absent_mp']['qi'] = $line_qi_absent;
                    $line['absent_mp']['hp'] = $line_hp_absent;
                    $line['absent_mp']['other'] = $line_other_absent;
                    $line['absent_mp']['total'] = $line_total_absent;

                    //Floor Absent Data
                    $floor['total_absent_mp']['qi'] += $line_qi_absent;
                    $floor['total_absent_mp']['hp'] += $line_hp_absent;
                    $floor['total_absent_mp']['other'] += $line_other_absent;
                    $floor['total_absent_mp']['total'] += $line_total_absent;

                    $line['total_qi_pctg'] = $line_qi > 0 ? number_format(($line_qi_absent/$line_qi)*100,2,'.','') : 0;
                    $line['total_hp_pctg'] = $line_hp > 0 ? number_format(($line_hp_absent/$line_hp)*100,2,'.','') : 0;
                    $line['total_other_pctg'] = $line_other > 0 ? number_format(($line_other_absent/$line_other)*100,2,'.','') : 0;
                    $line['total_absent_pctg'] = $line_total > 0 ? number_format(($line_total_absent/$line_total)*100,2,'.','') : 0;

                }
                $total_expand_length += count($floor['lines']);
                //New Recruitment Onroll Data
                $new_finishing_qi = $newEmployees->where('type','QI')->count();
                $new_finishing_hp = $newEmployees->where('type','HP')->count();
                $new_finishing_other = $newEmployees->whereNotIn('type',['QI','HP'])->count();
                $new_finishing_total = $new_finishing_qi+$new_finishing_hp+$new_finishing_other;
                $floor['new_recruitment']['onroll_mp']['qi'] = $new_finishing_qi;
                $floor['new_recruitment']['onroll_mp']['hp'] = $new_finishing_hp;
                $floor['new_recruitment']['onroll_mp']['other'] = $new_finishing_other;
                $floor['new_recruitment']['onroll_mp']['total'] = $new_finishing_total;

                $floor['new_recruitment']['present_mp']['qi'] = $new_finishing_qi;
                $floor['new_recruitment']['present_mp']['hp'] = $new_finishing_hp;
                $floor['new_recruitment']['present_mp']['other'] = $new_finishing_other;
                $floor['new_recruitment']['present_mp']['total'] = $new_finishing_total;

                $floor['total_onroll_mp']['qi'] += $new_finishing_qi;
                $floor['total_onroll_mp']['hp'] += $new_finishing_hp;
                $floor['total_onroll_mp']['other'] += $new_finishing_other;
                $floor['total_onroll_mp']['total'] += $new_finishing_total;

                $floor['total_present_mp']['qi'] += $new_finishing_qi;
                $floor['total_present_mp']['hp'] += $new_finishing_hp;
                $floor['total_present_mp']['other'] += $new_finishing_other;
                $floor['total_present_mp']['total'] += $new_finishing_total;

                $floor['total_qi_pctg'] = $floor['total_onroll_mp']['qi'] > 0 ? number_format(($floor['total_absent_mp']['qi']/$floor['total_onroll_mp']['qi'])*100,2,'.','') : 0;
                $floor['total_hp_pctg'] = $floor['total_onroll_mp']['hp'] > 0 ? number_format(($floor['total_absent_mp']['hp']/$floor['total_onroll_mp']['hp'])*100,2,'.','') : 0;
                $floor['total_other_pctg'] =$floor['total_onroll_mp']['other'] > 0 ? number_format(($floor['total_absent_mp']['other']/$floor['total_onroll_mp']['other'])*100,2,'.','') : 0;
                $floor['total_absent_pctg'] =$floor['total_onroll_mp']['total'] > 0 ? number_format(($floor['total_absent_mp']['total']/$floor['total_onroll_mp']['total'])*100,2,'.','') : 0;
            }

            foreach ($value['Sewing']['floors'] as $key => &$floor) {
                foreach ($floor['lines'] as $key => &$line) {
                    $line_emp = collect($oldEmployees)->where('line_id',$line['line_id']);

                    $line_emp_leave = $line_emp->where('status','L')->count();
                    $line['total_leave'] = $line_emp_leave;
                    $floor['total_leave'] += $line_emp_leave;
                    //Line Onroll Data
                    $line_op = $line_emp->where('type','OP')->count();
                    $line_hp = $line_emp->where('type','HP')->count();
                    $line_lim = $line_emp->where('type','LIM')->count();
                    $line_total = $line_op+$line_hp+$line_lim;
                    $line['onroll_mp']['op'] = $line_op;
                    $line['onroll_mp']['hp'] = $line_hp;
                    $line['onroll_mp']['lim'] = $line_lim;
                    $line['onroll_mp']['total'] = $line_total;

                    //Floor Onroll Data
                    $floor['total_onroll_mp']['op'] += $line_op;
                    $floor['total_onroll_mp']['hp'] += $line_hp;
                    $floor['total_onroll_mp']['lim'] += $line_lim;
                    $floor['total_onroll_mp']['total'] += $line_total;
                    //Line Present Data
                    $line_op_present = $line_emp->where('type','OP')->where('status','P')->count();
                    $line_hp_present = $line_emp->where('type','HP')->where('status','P')->count();
                    $line_lim_present = $line_emp->where('type','LIM')->where('status','P')->count();
                    $line_total_present = $line_op_present+$line_hp_present+$line_lim_present;
                    $line['present_mp']['op'] = $line_op_present;
                    $line['present_mp']['hp'] = $line_hp_present;
                    $line['present_mp']['lim'] = $line_lim_present;
                    $line['present_mp']['total'] = $line_total_present;

                    //Floor Present Data
                    $floor['total_present_mp']['op'] += $line_op_present;
                    $floor['total_present_mp']['hp'] += $line_hp_present;
                    $floor['total_present_mp']['lim'] += $line_lim_present;
                    $floor['total_present_mp']['total'] += $line_total_present;
                    //Line Absent Data
                    $line_op_absent = $line_emp->where('type','OP')->where('status','A')->count();
                    $line_hp_absent = $line_emp->where('type','HP')->where('status','A')->count();
                    $line_lim_absent = $line_emp->where('type','LIM')->where('status','A')->count();
                    $line_total_absent = $line_op_absent+$line_hp_absent+$line_lim_absent;
                    $line['absent_mp']['op'] = $line_op_absent;
                    $line['absent_mp']['hp'] = $line_hp_absent;
                    $line['absent_mp']['lim'] = $line_lim_absent;
                    $line['absent_mp']['total'] = $line_total_absent;

                    //Floor Absent Data
                    $floor['total_absent_mp']['op'] += $line_op_absent;
                    $floor['total_absent_mp']['hp'] += $line_hp_absent;
                    $floor['total_absent_mp']['lim'] += $line_lim_absent;
                    $floor['total_absent_mp']['total'] += $line_total_absent;

                    $line['total_op_pctg'] = $line_op > 0 ? number_format(($line_op_absent/$line_op)*100,2,'.','') : 0;
                    $line['total_hp_pctg'] = $line_hp > 0 ? number_format(($line_hp_absent/$line_hp)*100,2,'.','') : 0;
                    $line['total_lim_pctg'] = $line_lim > 0 ? number_format(($line_lim_absent/$line_lim)*100,2,'.','') : 0;
                    $line['total_absent_pctg'] = $line_total > 0 ? number_format(($line_total_absent/$line_total)*100,2,'.','') : 0;

                }
                $total_expand_length += count($floor['lines']);
                $new_sewing_op = $newEmployees->where('type','OP')->count();
                $new_sewing_hp = $newEmployees->where('type','HP')->count();
                $new_sewing_lim = $newEmployees->where('type','LIM')->count();
                $new_sewing_total = $new_sewing_op+$new_sewing_hp+$new_sewing_lim;
                $floor['new_recruitment']['onroll_mp']['op'] = $new_sewing_op;
                $floor['new_recruitment']['onroll_mp']['hp'] = $new_sewing_hp;
                $floor['new_recruitment']['onroll_mp']['lim'] = $new_sewing_lim;
                $floor['new_recruitment']['onroll_mp']['total'] = $new_sewing_total;

                $floor['new_recruitment']['present_mp']['op'] = $new_sewing_op;
                $floor['new_recruitment']['present_mp']['hp'] = $new_sewing_hp;
                $floor['new_recruitment']['present_mp']['lim'] = $new_sewing_lim;
                $floor['new_recruitment']['present_mp']['total'] = $new_sewing_total;

                $floor['total_onroll_mp']['op'] += $new_sewing_op;
                $floor['total_onroll_mp']['hp'] += $new_sewing_hp;
                $floor['total_onroll_mp']['lim'] += $new_sewing_lim;
                $floor['total_onroll_mp']['total'] += $new_sewing_total;

                $floor['total_present_mp']['op'] += $new_sewing_op;
                $floor['total_present_mp']['hp'] += $new_sewing_hp;
                $floor['total_present_mp']['lim'] += $new_sewing_lim;
                $floor['total_present_mp']['total'] += $new_sewing_total;

                $floor['total_op_pctg'] = $floor['total_onroll_mp']['op'] > 0 ? number_format(($floor['total_absent_mp']['op']/$floor['total_onroll_mp']['op'])*100,2,'.','') : 0;
                $floor['total_hp_pctg'] = $floor['total_onroll_mp']['hp'] > 0 ? number_format(($floor['total_absent_mp']['hp']/$floor['total_onroll_mp']['hp'])*100,2,'.','') : 0;
                $floor['total_lim_pctg'] =$floor['total_onroll_mp']['lim'] > 0 ? number_format(($floor['total_absent_mp']['lim']/$floor['total_onroll_mp']['lim'])*100,2,'.','') : 0;
                $floor['total_absent_pctg'] =$floor['total_onroll_mp']['total'] > 0 ? number_format(($floor['total_absent_mp']['total']/$floor['total_onroll_mp']['total'])*100,2,'.','') : 0;
            }
            $value['total_expand_length'] = $total_expand_length;
            $value['total_not_expand_length'] = $total_not_expand_length;
            unset($value['employees']);
        }
        $data['report_data'] =  array_values($head_count_data);
        $data['date_type'] =  $input['date_type'];
        $data['month'] =  date('M-Y',strtotime($input['year_month']));
        $data['date_range'] =  date('d-M-Y',strtotime($from_date)).' To '.date('d-M-Y',strtotime($to_date));
        $data['unit'] = DB::table('hr_unit')->where('hr_unit_id',$unit_id)->value('hr_unit_name');
        $data['type'] = 'success';
        return $data;

    }

    public function groupByOperationType($hrLines)
    {
        return $hrLines->groupBy('operation_type')->map(function ($q, $op_type) {
            $group = [];

            $group['name'] = $op_type == 1 ? 'Cutting' : ($op_type == 2 ? 'Sewing' : 'Finishing');
            $group['serial'] = $op_type == 1 ? 3 : ($op_type == 2 ? 1 : 1);

            if ($op_type == 1) {
                $floor = [];
                $floor['name'] = 'Cutting';
                $floor['line_ids'] = $q->pluck('hr_line_id')->unique()->all();
                $floor['total_leave'] = 0;
                $floor['total_onroll_mp'] = 0;
                $floor['total_budget_mp'] = 0;
                $floor['total_present_mp'] = 0;
                $floor['total_absent_mp'] = 0;
                $floor['total_absent_pctg'] = 0;
                $floor['expand'] = false;

                $group['floors'][] = $floor;

            } elseif ($op_type == 3) {
                $group['floors'] = [];

                $floor = [];
                $floor['name'] = 'Finishing';
                $floor['line_ids'] = $q->pluck('hr_line_id')->unique()->all();
                $floor['lines'] = $q->map(function ($l) {
                    return [
                        'line_id' => $l->hr_line_id,
                        'line_name' => $l->hr_line_name,
                        'total_leave' => 0,
                        'onroll_mp' => ['qi' => 0, 'hp' => 0, 'other' => 0, 'total' => 0],
                        'budget_mp' => ['qi' => 0, 'hp' => 0, 'other' => 0, 'total' => 0],
                        'present_mp' => ['qi' => 0, 'hp' => 0, 'other' => 0, 'total' => 0],
                        'short_access_mp' => ['qi' => 0, 'hp' => 0, 'other' => 0, 'total' => 0],
                        'absent_mp' => ['qi' => 0, 'hp' => 0, 'other' => 0, 'total' => 0],
                        'total_qi_pctg' => 0,
                        'total_hp_pctg' => 0,
                        'total_other_pctg' => 0,
                        'total_absent_pctg' => 0,
                    ];
                })->sortBy('line_name')->values()->all();
                $floor['new_recruitment'] = [
                    'total_leave' => 0,
                    'onroll_mp' => ['qi' => 0, 'hp' => 0, 'other' => 0, 'total' => 0],
                    'budget_mp' => ['qi' => 0, 'hp' => 0, 'other' => 0, 'total' => 0],
                    'present_mp' => ['qi' => 0, 'hp' => 0, 'other' => 0, 'total' => 0],
                    'short_access_mp' => ['qi' => 0, 'hp' => 0, 'other' => 0, 'total' => 0],
                    'absent_mp' => ['qi' => 0, 'hp' => 0, 'other' => 0, 'total' => 0],
                    'total_qi_pctg' => 0,
                    'total_hp_pctg' => 0,
                    'total_other_pctg' => 0,
                    'total_absent_pctg' => 0,
                ];

                $floor['total_leave'] = 0;
                $floor['total_onroll_mp'] = ['qi' => 0, 'hp' => 0, 'other' => 0, 'total' => 0];
                $floor['total_budget_mp'] = ['qi' => 0, 'hp' => 0, 'other' => 0, 'total' => 0];
                $floor['total_present_mp'] = ['qi' => 0, 'hp' => 0, 'other' => 0, 'total' => 0];
                $floor['short_access_mp'] = ['qi' => 0, 'hp' => 0, 'other' => 0, 'total' => 0];
                $floor['total_absent_mp'] = ['qi' => 0, 'hp' => 0, 'other' => 0, 'total' => 0];
                $floor['total_qi_pctg'] = 0;
                $floor['total_hp_pctg'] = 0;
                $floor['total_other_pctg'] = 0;
                $floor['total_absent_pctg'] = 0;
                $floor['expand'] = false;
                $group['floors'][] = $floor;

            } else {
                $group['floors'] = $q->groupBy('hr_line_floor_id')->map(function ($f) {
                    $flr_data = $f->first();

                    $floor = [];
                    $floor['name'] = $flr_data->hr_floor_name;
                    $floor['line_ids'] = $f->pluck('hr_line_id')->unique()->all();
                    $floor['lines'] = $f->map(function ($l) {
                        return [
                            'line_id' => $l->hr_line_id,
                            'line_name' => $l->hr_line_name,
                            'total_leave' => 0,
                            'onroll_mp' => ['op' => 0, 'hp' => 0, 'lim' => 0, 'total' => 0],
                            'budget_mp' => ['op' => 0, 'hp' => 0, 'lim' => 0, 'total' => 0],
                            'present_mp' => ['op' => 0, 'hp' => 0, 'lim' => 0, 'total' => 0],
                            'short_access_mp' => ['op' => 0, 'hp' => 0, 'lim' => 0, 'total' => 0],
                            'absent_mp' => ['op' => 0, 'hp' => 0, 'lim' => 0, 'total' => 0],
                            'total_op_pctg' => 0,
                            'total_hp_pctg' => 0,
                            'total_lim_pctg' => 0,
                            'total_absent_pctg' => 0,
                        ];
                    })->sortBy('line_name')->values()->all();
                    $floor['new_recruitment'] = [
                        'total_leave' => 0,
                        'onroll_mp' => ['op' => 0, 'hp' => 0, 'lim' => 0, 'total' => 0],
                        'budget_mp' => ['op' => 0, 'hp' => 0, 'lim' => 0, 'total' => 0],
                        'present_mp' => ['op' => 0, 'hp' => 0, 'lim' => 0, 'total' => 0],
                        'short_access_mp' => ['op' => 0, 'hp' => 0, 'lim' => 0, 'total' => 0],
                        'absent_mp' => ['op' => 0, 'hp' => 0, 'lim' => 0, 'total' => 0],
                        'total_op_pctg' => 0,
                        'total_hp_pctg' => 0,
                        'total_lim_pctg' => 0,
                        'total_absent_pctg' => 0,
                    ];

                    $floor['total_leave'] = 0;
                    $floor['total_onroll_mp'] = ['op' => 0, 'hp' => 0, 'lim' => 0, 'total' => 0];
                    $floor['total_budget_mp'] = ['op' => 0, 'hp' => 0, 'lim' => 0, 'total' => 0];
                    $floor['total_present_mp'] = ['op' => 0, 'hp' => 0, 'lim' => 0, 'total' => 0];
                    $floor['short_access_mp'] = ['op' => 0, 'hp' => 0, 'lim' => 0, 'total' => 0];
                    $floor['total_absent_mp'] = ['op' => 0, 'hp' => 0, 'lim' => 0, 'total' => 0];
                    $floor['total_op_pctg'] = 0;
                    $floor['total_hp_pctg'] = 0;
                    $floor['total_lim_pctg'] = 0;
                    $floor['total_absent_pctg'] = 0;
                    $floor['expand'] = false;
                    return $floor;
                })->values()->all();
            }

            return $group;
        })->values()->sortBy('serial')->keyBy('name')->all();
    }



    private function getLatestEmployeeLines($unit_id,$from_date,$to_date)
    {
        $employees = DB::table('hr_as_basic_info as h')
            ->select(
                'h.as_id',
                'h.associate_id',
                'h.as_name',
                'h.as_line_id as default_line_id',
                'h.as_section_id',
                DB::raw($this->buildTypeCaseStatement())
            )
            ->where([['h.as_ot', 1],['h.as_unit_id',$unit_id]])
            ->where(function($q) use ($from_date){
                $q->where(function($qa){
                    $qa->where('h.as_status',1);
                });
                $q->orWhere(function($qa) use ($from_date){
                    $qa->whereIn('h.as_status',[2,3,4,5,6,7,8]);
                    $qa->where('h.as_status_date' , '>=', $from_date);
                });
            })
            ->where(function ($query) {
                $query->whereIn('h.as_department_id', self::ALLOWED_DEPARTMENT_IDS)
                      ->orWhereIn('h.as_designation_id', self::ALLOWED_DESIGNATION_IDS);
            })
            ->get()
            ->keyBy('as_id');

        $associateIds = $employees->pluck('associate_id')->toArray();

        $table_name = get_att_table($unit_id);

        // Fetch attendance data
        $attendance = DB::table($table_name)
        ->whereIn('as_id',array_keys($employees->toArray()))
        ->whereBetween('in_date',[$from_date,$to_date])
        ->whereNotNull('line_id')
        ->select('as_id', 'in_date', 'line_id')
        ->get()
        ->groupBy('in_date')
        ->map(function ($rows) {
            return $rows->pluck('line_id', 'as_id')->toArray();
        })
        ->toArray();

        // Fetch holidays
        $holidays = DB::table('hr_yearly_holiday_planner')
        ->whereBetween('hr_yhp_dates_of_holidays',[$from_date,$to_date])
        ->where([['hr_yhp_open_status',0],['hr_yhp_unit',$unit_id]])
        ->pluck('hr_yhp_dates_of_holidays')
        ->toArray();

         // Fetch station changes
        $stations = DB::table('hr_station')
        ->whereIn('associate_id', $associateIds)
        ->where(function ($query) use ($from_date, $to_date) {
            $query->whereBetween('start_date', [$from_date, $to_date])
                    ->orWhereBetween('end_date', [$from_date, $to_date])
                    ->orWhere(function ($q) use ($from_date, $to_date) {
                        $q->where('start_date', '<=', $to_date)
                        ->where('end_date', '>=', $from_date);
                    });
        })
        ->select('associate_id', 'changed_line as line_id', 'start_date', 'end_date')
        ->get()
        ->groupBy('associate_id')
        ->map(function ($rows) {
            return $rows->map(fn($row) => [
                'line_id' => $row->line_id,
                'start_date' => Carbon::parse($row->start_date)->format('Y-m-d'),
                'end_date' => $row->end_date ? Carbon::parse($row->end_date)->format('Y-m-d') : null,
            ])->toArray();
        })
        ->toArray();

        // Fetch leaves
        $leaves = DB::table('hr_leave')
            ->whereIn('leave_ass_id', $associateIds)
            ->where(function ($query) use ($from_date, $to_date) {
                $query->whereBetween('leave_from', [$from_date, $to_date])
                      ->orWhereBetween('leave_to', [$from_date, $to_date])
                      ->orWhere(function ($q) use ($from_date, $to_date) {
                          $q->where('leave_from', '<=', $to_date)
                            ->where('leave_to', '>=', $from_date);
                      });
            })
            ->select('leave_ass_id', 'leave_from', 'leave_to')
            ->get()
            ->groupBy('leave_ass_id')
            ->map(function ($rows) {
                return $rows->map(fn($row) => [
                    'leave_from' => Carbon::parse($row->leave_from)->format('Y-m-d'),
                    'leave_to' => Carbon::parse($row->leave_to)->format('Y-m-d'),
                ])->toArray();
            })
            ->toArray();

        $dateWiseData = [];
        $startDate = Carbon::parse($from_date);
        $endDate = Carbon::parse($to_date);

        while ($startDate <= $endDate) {
            $dateStr = $startDate->format('Y-m-d');
            if (!in_array($dateStr, $holidays)) {
                $dateWiseData[$dateStr] = [
                    'date' => $dateStr,
                    'employees' => $employees->map(function ($employee) use ($dateStr, $attendance, $stations, $leaves) {
                        $employee = (array) $employee;

                        // Check attendance
                        if (isset($attendance[$dateStr][$employee['as_id']])) {
                            $employee['line_id'] = $attendance[$dateStr][$employee['as_id']];
                            $employee['status'] = self::STATUS_PRESENT;
                            return $employee;
                        }

                        // Check leave
                        $onLeave = isset($leaves[$employee['associate_id']]) &&
                            collect($leaves[$employee['associate_id']])->contains(function ($leave) use ($dateStr) {
                                return $dateStr >= $leave['leave_from'] && $dateStr <= $leave['leave_to'];
                            });

                        if ($onLeave) {
                            $employee['line_id'] = $employee['default_line_id'];
                            $employee['status'] = self::STATUS_LEAVE;
                            return $employee;
                        }

                        // Check station change
                        $stationLineId = null;
                        if (isset($stations[$employee['associate_id']])) {
                            $stationLineId = collect($stations[$employee['associate_id']])->first(function ($station) use ($dateStr) {
                                return $dateStr >= $station['start_date'] && (!$station['end_date'] || $dateStr <= $station['end_date']);
                            })['line_id'] ?? null;
                        }

                        $employee['line_id'] = $stationLineId ?? $employee['default_line_id'];
                        $employee['status'] = self::STATUS_ABSENT;

                        return $employee;
                    })->values()->all()
                ];
            }
            $startDate->addDay();
        }
        return $dateWiseData;
    }

    private function buildTypeCaseStatement(): string
    {
        $case = "CASE ";
        foreach (self::TYPE_CONFIG as $type => $conditions) {
            if ($type === 'QI') {
                $case .= "WHEN h.as_department_id IN (" . implode(',', $conditions['department_ids']) . ") THEN 'QI' ";
            } elseif ($type === 'HP' || $type === 'OP' || $type === 'LIM') {
                $case .= "WHEN h.as_department_id != 66 AND h.as_designation_id IN (" . implode(',', $conditions['designation_ids']) . ") THEN '$type' ";
            } elseif ($type === 'CUT') {
                $case .= "WHEN h.as_department_id != 66 AND h.as_section_id IN (" . implode(',', $conditions['section_ids']) . ") ";
                $case .= "AND h.as_designation_id NOT IN (" . implode(',', $conditions['exclude_designation_ids']) . ") THEN 'CUT' ";
            }
        }
        $case .= "ELSE 'OTHERS' END as type";
        return $case;
    }
}
