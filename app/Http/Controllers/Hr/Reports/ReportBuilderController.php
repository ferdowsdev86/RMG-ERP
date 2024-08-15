<?php

namespace App\Http\Controllers\Hr\Reports;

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
        /*$data['getType'] = ['employee', 'increment', 'attendance', 'absenteeism'];
        if(!auth()->user()->can('Salary Report')){
            unset($data['getType']['increment']);
        }*/
        // $data['getType'] = [];
        // $data['getType'] = ['employee', 'attendance', 'absenteeism'];
        // $data['getType'] = ['employee'=>'Employee', 'attendance'=>'Attendance', 'absenteeism'=>'Absenteeism'];
        $data['getType'] = [['key'=>'employee','value'=>'Employee'], ['key'=>'attendance','value'=>'Attendance'], ['key'=>'absenteeism','value'=>'Absenteeism']];

        if(auth()->user()->can('Management Late Report')){
            // array_push($data['getType'], 'management_late'=>'Management Late');
            // $data['getType']['management_late'] = 'Management Late';
            $data['getType'][] = ['key'=>'management_late','value'=>'Management Late'];
        }
        // dd($data['getType']);
        $data['salary_show_flag'] = auth()->user()->can('Salary Report');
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
            
            $query = DB::table('hr_as_basic_info')
                ->select('as_id', 'associate_id as id', 'as_name as name', 'as_status AS emp_status', 'as_status_date', 'as_ot AS ot_status', 'as_gender as gender', 'as_pic', 'as_emp_type_id', 'as_designation_id', 'as_department_id', 'as_section_id', 'as_subsection_id', 'as_oracle_code', 'as_doj', 'as_line_id', 'as_floor_id', 'temp_id', 'as_oracle_sl', 'as_area_id', 'as_unit_id', 'as_location', 'as_rfid_code as rfid', 'as_shift_id as shift', 'as_contact as phone', 'shift_roaster_status as roster_status', 'as_dob as dob')
                ->whereIn('as_unit_id', $input['unit'])
                ->whereIn('as_location', $input['location'])
                ->whereIn('as_status', $input['emp_status']);
            if(isset($request->department) && count($request->department) > 0){
                $query->whereIn('as_department_id', $request->department);
            }

            if(isset($request->section) && count($request->section) > 0){
                $query->whereIn('as_section_id', $request->section);
            }

            if(isset($request->emp_type) && count($request->emp_type) > 0){
                $query->whereIn('as_emp_type_id', $request->emp_type);
            }

            if(isset($request->otnonot) && count($request->otnonot) > 0){
                $query->whereIn('as_ot', $request->otnonot);
            }

            if(isset($request->emp_status) && count($request->emp_status) > 0){
                $query->whereIn('as_status', $request->emp_status);
            }

            $getEmployees = $query->get();
            // dd($getEmployees);

            $getBenefit = DB::table('hr_benefits')
                ->select('ben_as_id', 'ben_current_salary', 'bank_no', 'bank_name', 'ben_cash_amount', 'ben_bank_amount', 'ben_tds_amount')
                ->get()
                ->keyBy('ben_as_id');
            if($input['report_type'] == 'employee'){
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

                $benefit = $getBenefit[$q->id]??'';
                if($benefit != ''){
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
                    
                    $q->bank_no = $benefit->bank_no??'';
                    $q->bank_name = $benefit->bank_name??'';
                    $q->cash_payable = $benefit->ben_cash_amount??0;
                    $q->bank_payable = $benefit->ben_bank_amount??0;
                    $q->salary = $benefit->ben_current_salary??0;
                    if(in_array($q->id, ['96F010023B', '15G999901Q'])){
                        if(in_array(auth()->user()->id, $accessIds) && $q->id == '96F010023B'){
                            $q->salary = 850000;
                        }elseif(in_array(auth()->user()->id, $secondAccessIds) && $q->id == '15G999901Q'){
                            $q->salary = 750000;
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
                        if($input['report_type'] == 'management_late'){
                            $getAtt[$asId][$date]->late_status = '1';
                        }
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
                return $q;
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
        $getUnitTable = [];
        foreach ($unit as $value) {
            $getUnitTable[] = get_att_table($value);
        }
        $getUnitTable = array_unique($getUnitTable);
        $getAtt = [];
        foreach ($getUnitTable as $table) {
            $attQuery = DB::table($table)
                ->select('as_id', 'in_date', 'remarks', DB::raw('DATE_FORMAT(in_time, "%H:%i") as intime'), DB::raw('DATE_FORMAT(out_time, "%H:%i") as outtime'))
                ->whereBetween('in_date', [$startDate, $endDate]);
            if($input['report_type'] == 'management_late'){
                $attQuery->addSelect(DB::raw("
                    CASE
                        WHEN in_time = null THEN 1
                        WHEN remarks = 'DSI' THEN 1
                        ELSE late_status
                    END AS late_status
                "));
                if($input['default_late'] != ''){
                    $attQuery->where(function ($query) use ($input) {
                       $query->whereTime('in_time', '>', $input['default_late'])
                            ->orWhereNull('in_time')
                             ->orWhere('remarks', 'DSI');
                    });
                }else{
                    $attQuery->where(function ($query) use ($input) {
                       $query->where('late_status', 1)
                            ->orWhereNull('in_time')
                             ->orWhere('remarks', 'DSI');
                    });
                }
            }else{
                $attQuery->addSelect('late_status');
            }
            $att = $attQuery->orderBy('in_date')
                ->get()
                ->groupBy('as_id', true);
            // dd($att[18240]);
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
}
