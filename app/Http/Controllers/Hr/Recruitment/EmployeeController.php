<?php
namespace App\Http\Controllers\Hr\Recruitment;

use App\Helpers\Custom;
use App\Helpers\EmployeeHelper;
use App\Http\Controllers\Controller;
use App\Http\Controllers\Hr\Recruitment\CostMappingController AS CostMappingController;
use App\Jobs\ProcessUnitWiseSalary;
use App\Models\Employee;
use App\Models\Hr\Area;
use App\Models\Hr\Department;
use App\Models\Hr\Designation;
use App\Models\Hr\DesignationUpdateLog;
use App\Models\Hr\EducationLevel;
use App\Models\Hr\EmpType;
use App\Models\Hr\EmployeeBengali;
use App\Models\Hr\Floor;
use App\Models\Hr\HrMonthlySalary;
use App\Models\Hr\Increment;
use App\Models\Hr\Line;
use App\Models\Hr\LoanApplication;
use App\Models\Hr\Location;
use App\Models\Hr\MapCostArea;
use App\Models\Hr\MapCostUnit;
use App\Models\Hr\Nominee;
use App\Models\Hr\Section;
use App\Models\Hr\Shift;
use App\Models\Hr\ShiftRoaster;
use App\Models\Hr\Station;
use App\Models\Hr\Subsection;
use App\Models\Hr\Unit;
use App\Models\Hr\promotion;
use App\Repository\Hr\LeaveRepository;
use Auth, DB, Validator, Image, Session, ACL, PDF, Response, Cache;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Yajra\Datatables\Datatables;

class EmployeeController extends Controller
{
    
    protected $leaveRepository;

    public function __construct(LeaveRepository $leaveRepository)
    {
        ini_set('zlib.output_compression', 1);
        $this->leaveRepository = $leaveRepository;
    }

    public function showEmployeeForm()
    {
        //ACL::check(["permission" => "hr_recruitment_employer_add"]);
        #-----------------------------------------------------------#
        $employeeTypes  = EmpType::where('hr_emp_type_status', '1')->pluck('hr_emp_type_name', 'emp_type_id');
        $unitList  = Unit::where('hr_unit_status', '1')
            ->pluck('hr_unit_short_name', 'hr_unit_id');
        $areaList  = Area::where('hr_area_status', '1')->pluck('hr_area_name', 'hr_area_id');
        return view('hr/recruitment/add_employee', compact('employeeTypes', 'unitList', 'areaList'));
    }

    public function saveEmployee(Request $request)
    {

        $validator = Validator::make($request->all(), [
            'as_emp_type_id'    => 'required',

            'as_area_id'        => 'required',
            'as_department_id'  => 'required',
            'as_section_id'     => 'required',
            'as_subsection_id'  => 'required',

            'as_designation_id' => 'required',

            'as_doj'            => 'required|date',
            'associate_id'      => 'required|unique:hr_as_basic_info|max:10|min:10',
            'temp_id'           => 'required|max:6|min:6',
            'as_name'           => 'required|max:128',
            'as_gender'         => 'required|max:10',
            'as_dob'            => 'required|date',
            'as_contact'        => 'required',
            'as_ot'             => 'required|max:1',
            'as_pic'            => 'image|mimes:jpeg,png,jpg|max:200',
        ]);

        if ($validator->fails())
        {
            return back()
                    ->withErrors($validator)
                    ->withInput()
                    ->with('error', 'Please fillup all required fields!');
        }
        else
        {
            //-----------IMAGE UPLOAD---------------------
            $as_pic = null;
            if($request->hasFile('as_pic'))
            {
                $file = $request->file('as_pic');
                $filename = uniqid() . '.' . $file->getClientOriginalExtension();
                $directory = 'assets/images/employee/'.date("Y").'/'.date("m").'/'.date("d").'/';
                //If the directory doesn't already exists.
                if(!is_dir($directory)){
                    //Create our directory.
                    mkdir($directory, 755, true);
                }
                $as_pic = '/'.$directory . $filename;
                Image::make($file)->resize(180, 200)->save(public_path( $as_pic ) );
            }

            //-----------Store Data---------------------
            $user = new Employee;
            $user->as_emp_type_id = $request->as_emp_type_id;
            $user->as_unit_id     = $request->as_unit_id;

            // if employee is worker then store the unit, floor, line & shift id
            $user->as_floor_id    = $request->as_floor_id;
            $user->as_line_id     = $request->as_line_id;
            $user->as_shift_id    = $request->as_shift_id;

            $user->as_area_id     = $request->as_area_id;
            $user->as_department_id = $request->as_department_id;
            $user->as_section_id  = $request->as_section_id;
            $user->as_subsection_id  = $request->as_subsection_id;
            $user->as_designation_id = $request->as_designation_id;
            $user->as_doj         = (!empty($request->as_doj)?date('Y-m-d',strtotime($request->as_doj)):null);
            $user->temp_id        = $request->temp_id;
            $user->associate_id   = $request->associate_id;
            $user->as_name        = strtoupper($request->as_name);
            $user->as_gender      = $request->as_gender;
            $user->as_dob         = (!empty($request->as_dob)?date('Y-m-d',strtotime($request->as_dob)):null);
            $user->as_contact     = $request->as_contact;
            $user->as_ot          = $request->as_ot;
            $user->as_pic         = $as_pic;
            $user->created_at     = date("Y-m-d H:i:s");
            $user->created_by     = Auth::user()->id;
            $user->as_status      = 1;

            if ($user->save())
            {
                $this->logFileWrite("Employee Entry Data Saved", $user->as_id);
                Cache::forget('employee_count');
                return back()
                    ->with('associate_id', $request->associate_id)
                    ->with('associate_name', $request->as_name)
                    ->with('success', 'Save Successful.');
            }
            else
            {
                return back()
                    ->withInput()->with('error', 'Please try again.');
            }
        }
    }

    public function showList()
    {

        $reportCount = employee_count();
        $getEmpType = EmpType::where('hr_emp_type_status', '1')->get();
        $employeeTypes = collect($getEmpType)->pluck('hr_emp_type_name');
        $empTypes = collect($getEmpType)->pluck('hr_emp_type_name', 'emp_type_id');
        $getUnit = unit_by_id();
        $unitList  = collect($getUnit)->where('hr_unit_status', '1')->pluck('hr_unit_short_name');
        $allUnit= collect($getUnit)->pluck('hr_unit_name', 'hr_unit_id');

        $floorList = collect(floor_by_id())->where('hr_floor_status', '1')->pluck('hr_floor_name');
        $lineList  = collect(line_by_id())->where('hr_line_status', '1')->pluck('hr_line_name');
        $shiftList  = Shift::where('hr_shift_status', '1')->distinct()->orderBy('hr_shift_name', 'ASC')->pluck('hr_shift_name');
        $areaList  = collect(area_by_id())->where('hr_area_status', '1')->pluck('hr_area_name');
        $departmentList  = collect(department_by_id())->where('hr_department_status', '1')->pluck('hr_department_name');
        $designationList  = collect(designation_by_id())->where('hr_designation_status', '1')->pluck('hr_designation_name');
        $sectionList  = collect(section_by_id())->where('hr_section_status', '1')->pluck('hr_section_name');
        $subSectionList  = collect(subSection_by_id())->where('hr_subsec_status', '1')->pluck('hr_subsec_name');
        $educationList  = EducationLevel::pluck('education_level_title');

        return view('hr.recruitment.employee_list', compact(
            'reportCount',
            'employeeTypes',
            'unitList',
            'floorList',
            'lineList',
            'shiftList',
            'areaList',
            'departmentList',
            'designationList',
            'sectionList',
            'subSectionList',
            'educationList',
            "allUnit",
            "empTypes"
        ));
    }
    
    public function today()
    {
        
        $reportCount = employee_count();

        $employeeTypes = EmpType::where('hr_emp_type_status', '1')->distinct()->orderBy('hr_emp_type_name', 'ASC')->pluck('hr_emp_type_name');
        $empTypes = EmpType::where('hr_emp_type_status', '1')
                            ->pluck('hr_emp_type_name', 'emp_type_id');
        $unitList  = Unit::where('hr_unit_status', '1')
            ->distinct()
            ->whereIn('hr_unit_id', auth()->user()->unit_permissions())
            ->orderBy('hr_unit_short_name', 'ASC')
            ->pluck('hr_unit_short_name');
        $allUnit= Unit::whereIn('hr_unit_id', auth()->user()->unit_permissions())
                        ->pluck('hr_unit_name', 'hr_unit_id');
        $floorList = Floor::where('hr_floor_status', '1')->distinct()->orderBy('hr_floor_name', 'ASC')->pluck('hr_floor_name');
        $lineList  = Line::where('hr_line_status', '1')->distinct()->orderBy('hr_line_name', 'ASC')->pluck('hr_line_name');
        $shiftList  = Shift::where('hr_shift_status', '1')->distinct()->orderBy('hr_shift_name', 'ASC')->pluck('hr_shift_name');
        $areaList  = Area::where('hr_area_status', '1')->distinct()->orderBy('hr_area_name', 'ASC')->pluck('hr_area_name');
        $departmentList  = Department::where('hr_department_status', '1')->distinct()->orderBy('hr_department_name', 'ASC')->pluck('hr_department_name');
        $designationList  = Designation::where('hr_designation_status', '1')->distinct()->orderBy('hr_designation_name', 'ASC')->pluck('hr_designation_name');
        $sectionList  = Section::where('hr_section_status', '1')->distinct()->orderBy('hr_section_name', 'ASC')->pluck('hr_section_name');
        $educationList  = EducationLevel::pluck('education_level_title');

        return view('hr.recruitment.employee_today', compact(
            'reportCount',
            'employeeTypes',
            'unitList',
            'floorList',
            'lineList',
            'shiftList',
            'areaList',
            'departmentList',
            'designationList',
            'sectionList',
            'educationList',
            "allUnit",
            "empTypes"
        ));
    }

    public function getTodayData(Request $request)
    {
        $first_date = date('Y-m-01');
        $last_date = Carbon::parse($first_date)->endOfMonth()->toDateString();
        $perm = false;
        if(auth()->user()->can('Manage Employee') || auth()->user()->hasRole('Super Admin')){
            $perm = true; 
        }
        $data = DB::table('hr_as_basic_info AS b')
            ->select([
                DB::raw('b.as_id AS serial_no'),
                'b.associate_id',
                'b.as_name',
                'e.hr_emp_type_name AS hr_emp_type_name',
                'u.hr_unit_short_name',
                'f.hr_floor_name',
                'l.hr_line_name',
                'dp.hr_department_name',
                'dg.hr_designation_name',
                'dg.hr_designation_position',
                'b.as_gender',
                'b.as_ot',
                'b.as_doj',
                'b.as_status',
                'b.as_oracle_code',
                'b.as_rfid_code'
            ])
            ->leftJoin('hr_area AS a', 'a.hr_area_id', '=', 'b.as_area_id')
            ->leftJoin('hr_emp_type AS e', 'e.emp_type_id', '=', 'b.as_emp_type_id')
            ->leftJoin('hr_unit AS u', 'u.hr_unit_id', '=', 'b.as_unit_id')
            ->leftJoin('hr_floor AS f', 'f.hr_floor_id', '=', 'b.as_floor_id')
            ->leftJoin('hr_line AS l', 'l.hr_line_id', '=', 'b.as_line_id')
            ->leftJoin('hr_department AS dp', 'dp.hr_department_id', '=', 'b.as_department_id')
            ->leftJoin('hr_designation AS dg', 'dg.hr_designation_id', '=', 'b.as_designation_id')
            ->whereIn('b.as_status',[1])
            ->where(function ($query) use ($request) {
                if($request->otnonot != null){
                    $query->where('b.as_ot', '=', $request->otnonot);
                }
                if($request->emp_type != ""){
                    $query->where('b.as_emp_type_id', '=', $request->emp_type);
                }
                if($request->unit != ""){
                    $query->where('b.as_unit_id', '=', $request->unit);
                }
            })
            ->whereNotIn('as_id', auth()->user()->management_permissions())
            ->whereIn('b.as_unit_id', auth()->user()->unit_permissions())
            ->whereIn('b.as_location', auth()->user()->location_permissions())
            ->where('b.as_doj', '>=', $first_date)
            ->where('b.as_doj', '<=', $last_date)
            ->orderBy('dg.hr_designation_position','ASC')
            ->get();

        
        return Datatables::of($data)
            ->addIndexColumn()
            ->editColumn('as_ot', function($user){
                if($user->as_ot==1){
                    $ot_id2="OT";
                }
                else{
                    $ot_id2="Non OT";
                }
                return ($ot_id2);
            })
            ->editColumn('action', function ($user) use ($perm) {

                $return = "<a href=".url('hr/recruitment/employee/show/'.$user->associate_id)." class=\"btn btn-sm btn-success\" data-toggle='tooltip' data-placement='top' title='' data-original-title='View Employee Profile'>
                        <i class=\"ace-icon fa fa-eye bigger-120\"></i>
                    </a> ";
                    if($perm){

                        $return .= "<a href=".url('hr/recruitment/employee/edit/'.$user->associate_id)." class=\"btn btn-sm btn-primary\" data-toggle=\"tooltip\" title=\"Edit\" style=\"margin-top:1px;\">
                            <i class=\"ace-icon fa fa-pencil bigger-120\"></i>
                        </a>";
                    }
                return $return;
            })
            ->rawColumns([
                
                'as_status',
                'action',
                'as_ot'
            ])
            ->make(true);
    }
    
    public function incompleteEmployee()
    {
        // $reportCount = employee_count();
        $getEmpType =  EmpType::where('hr_emp_type_status', '1')->distinct()->orderBy('hr_emp_type_name', 'ASC')->get();
        $employeeTypes = collect($getEmpType)->pluck('hr_emp_type_name');
        $empTypes = collect($getEmpType)->pluck('hr_emp_type_name', 'emp_type_id');
        $unit = unit_authorization_by_id();
        $unitList  = collect($unit)->pluck('hr_unit_short_name');
        $allUnit= collect($unit)->pluck('hr_unit_name', 'hr_unit_id');
        
        $floorList = collect(floor_by_id())->where('hr_floor_status', '1')->pluck('hr_floor_name');
        $lineList  = collect(line_by_id())->where('hr_line_status', '1')->pluck('hr_line_name');
        $shiftList  = Shift::where('hr_shift_status', '1')->distinct()->orderBy('hr_shift_name', 'ASC')->pluck('hr_shift_name');
        $areaList  = collect(area_by_id())->pluck('hr_area_name');
        $departmentList  = collect(department_by_id())->pluck('hr_department_name');
        
        $designationList = collect(designation_by_id())->where('hr_designation_status', '1')->pluck('hr_designation_name');
        $sectionList  = collect(section_by_id())->pluck('hr_section_name');
        $educationList  = EducationLevel::pluck('education_level_title');

        return view('hr.recruitment.employee_incomplete', compact(
            'employeeTypes',
            'unitList',
            'floorList',
            'lineList',
            'shiftList',
            'areaList',
            'departmentList',
            'designationList',
            'sectionList',
            'educationList',
            "allUnit",
            "empTypes"
        ));
    }

    public function getIncompleteData(Request $request)
    {
        
        $data = DB::table('hr_as_basic_info AS b')
            ->select([
                DB::raw('b.as_id AS serial_no'),
                'b.associate_id',
                'b.as_name',
                'e.hr_emp_type_name AS hr_emp_type_name',
                'u.hr_unit_short_name',
                'f.hr_floor_name',
                'l.hr_line_name',
                'dp.hr_department_name',
                'dg.hr_designation_name',
                'dg.hr_designation_position',
                'b.as_gender',
                'b.as_ot',
                'b.as_status',
                'b.as_oracle_code',
                'b.as_rfid_code',
                'bn.hr_bn_associate_name',
                'bn.hr_bn_father_name',
                'ben.ben_current_salary'
            ])
            ->leftJoin('hr_area AS a', 'a.hr_area_id', '=', 'b.as_area_id')
            ->leftJoin('hr_emp_type AS e', 'e.emp_type_id', '=', 'b.as_emp_type_id')
            ->leftJoin('hr_unit AS u', 'u.hr_unit_id', '=', 'b.as_unit_id')
            ->leftJoin('hr_floor AS f', 'f.hr_floor_id', '=', 'b.as_floor_id')
            ->leftJoin('hr_line AS l', 'l.hr_line_id', '=', 'b.as_line_id')
            ->leftJoin('hr_department AS dp', 'dp.hr_department_id', '=', 'b.as_department_id')
            ->leftJoin('hr_designation AS dg', 'dg.hr_designation_id', '=', 'b.as_designation_id')
            ->leftJoin('hr_benefits AS ben', 'ben.ben_as_id', '=', 'b.associate_id')
            ->leftJoin('hr_employee_bengali AS bn', 'bn.hr_bn_associate_id', '=', 'b.associate_id')
            ->whereIn('b.as_status',[1])
            ->whereIn('b.as_unit_id', auth()->user()->unit_permissions())
            ->whereIn('b.as_location', auth()->user()->location_permissions())
            ->where(function ($query) use ($request) {
                if($request->otnonot != null){
                    $query->where('b.as_ot', '=', $request->otnonot);
                }
                if($request->emp_type != ""){
                    $query->where('b.as_emp_type_id', '=', $request->emp_type);
                }
                if($request->unit != ""){
                    $query->where('b.as_unit_id', '=', $request->unit);
                }
            })
            ->where(function ($query) {
                $query->whereNull('b.as_shift_id');
                $query->orWhereNull('b.as_oracle_code');
                $query->orWhereNull('b.as_rfid_code');
               $query->orWhereNull('ben.ben_joining_salary');
                $query->orWhereNull('ben.ben_current_salary');
                $query->orWhereNull('b.as_designation_id');
                $query->orWhereNull('bn.hr_bn_associate_name');
                $query->orWhereNull('bn.hr_bn_father_name');
            })
            ->whereNotIn('b.as_id', auth()->user()->management_permissions())
            ->orderBy('dg.hr_designation_position','ASC')
            ->get();

        
        return Datatables::of($data)
            ->addIndexColumn()
            ->editColumn('as_ot', function($user){
                if($user->as_ot==1){
                    $ot_id2="OT";
                }
                else{
                    $ot_id2="Non OT";
                }
                return ($ot_id2);
            })
            ->editColumn('action', function ($user) {

                $return = "
                    <a href=".url('hr/recruitment/employee/edit/'.$user->associate_id)." class=\"btn btn-sm btn-primary\" data-toggle=\"tooltip\" title=\"Edit\" style=\"margin-top:1px;\">
                        <i class=\"ace-icon fa fa-pencil bigger-120\"></i>
                    </a>";
                    $return .= " <a href=".url('hr/recruitment/operation/advance_info_edit/'.$user->associate_id)." class=\"btn btn-sm btn-success\" data-toggle=\"tooltip\" title=\"Advance info edit\" style=\"margin-top:1px;\">
                        A
                    </a>
                    ";
                if($user->hr_bn_associate_name == null || $user->hr_bn_father_name == null){
                    $return .= "<a href=".url('hr/recruitment/operation/advance_info_edit/'.$user->associate_id.'#bangla')." class=\"btn btn-sm btn-danger\" data-toggle=\"tooltip\" title=\"Edit Bangla Info\" style=\"margin-top:1px;\">
                        অ
                    </a>
                    ";
                }

                if($user->ben_current_salary == null){
                    $return .= "<a href=".url('hr/payroll/employee-benefit?associate_id='.$user->associate_id)." class=\"btn btn-sm btn-primary\" data-toggle=\"tooltip\" title=\"Add Benefit\" style=\"margin-top:1px;\">
                        <i class=\"las la-file-invoice-dollar bigger-120\"></i>
                    </a>
                    ";
                }

                $return .= "</div>";
                return $return;
            })
            ->editColumn('bangla_info', function ($user) {
                if($user->hr_bn_associate_name == null){
                    return 'No';
                }
                return "Yes";
            })
            
            ->editColumn('benefit_info', function ($user) {
                if($user->ben_current_salary == null){
                    return 'No';
                }
                return "Yes";
            })
            ->rawColumns([
                
                'as_status',
                'action',
                'as_ot'
            ])
            ->make(true);
    }
    public function showListDetails()
    {
        //ACL::check(["permission" => "hr_recruitment_employer_list"]);
        #-----------------------------------------------------------#

        $reportCount = (new DashboardController)->reportCount();

        $empTypes = EmpType::where('hr_emp_type_status', '1')
                            ->pluck('hr_emp_type_name', 'emp_type_id');
        $allUnit= Unit::whereIn('hr_unit_id', auth()->user()->unit_permissions())
                        ->pluck('hr_unit_name', 'hr_unit_id');
        $employeeTypes = EmpType::where('hr_emp_type_status', '1')->distinct()->orderBy('hr_emp_type_name', 'ASC')->pluck('hr_emp_type_name');
        $unitList  = Unit::where('hr_unit_status', '1')
            ->distinct()
            ->whereIn('hr_unit_id', auth()->user()->unit_permissions())
            ->orderBy('hr_unit_short_name', 'ASC')
            ->pluck('hr_unit_short_name');
        $floorList = Floor::where('hr_floor_status', '1')->distinct()->whereIn('hr_floor_unit_id', auth()->user()->unit_permissions())->orderBy('hr_floor_name', 'ASC')->pluck('hr_floor_name');
        $lineList  = Line::where('hr_line_status', '1')->distinct()->whereIn('hr_line_unit_id', auth()->user()->unit_permissions())->orderBy('hr_line_name', 'ASC')->pluck('hr_line_name');
        $shiftList  = Shift::where('hr_shift_status', '1')->distinct()->orderBy('hr_shift_name', 'ASC')->pluck('hr_shift_name');
        $areaList  = Area::where('hr_area_status', '1')->distinct()->orderBy('hr_area_name', 'ASC')->pluck('hr_area_name');
        $departmentList  = Department::where('hr_department_status', '1')->distinct()->orderBy('hr_department_name', 'ASC')->pluck('hr_department_name');
        $designationList  = Designation::where('hr_designation_status', '1')->distinct()->orderBy('hr_designation_name', 'ASC')->pluck('hr_designation_name');
        $sectionList  = Section::where('hr_section_status', '1')->distinct()->orderBy('hr_section_name', 'ASC')->pluck('hr_section_name');
        $educationList  = EducationLevel::pluck('education_level_title');

        return view('hr.recruitment.employee_details_list', compact(
            'reportCount',
            'employeeTypes',
            'unitList',
            'floorList',
            'lineList',
            'shiftList',
            'areaList',
            'departmentList',
            'designationList',
            'sectionList',
            'educationList',
            "allUnit",
            "empTypes"
        ));
    }


    public function getData(Request $request)
    {
        $unit = unit_by_id();
        $department = department_by_id();
        $area = area_by_id();
        $designation = designation_by_id();
        $section = section_by_id();
        $subSection = subSection_by_id();
        $line = line_by_id();
        $floor = floor_by_id();
        $location = location_by_id();
        $getEmpType = collect(emp_type_by_id())->pluck('hr_emp_type_name', 'emp_type_id');
        // $getEmpType = EmpType::select('hr_emp_type_name', 'emp_type_id')->get()->keyBy('emp_type_id');
        $benefitData = DB::table('hr_benefits')->pluck('ben_current_salary', 'ben_as_id');
        $medicalData = DB::table('hr_med_info')->pluck('med_blood_group', 'med_as_id');
        $advData = DB::table('hr_as_adv_info')->select('emp_adv_info_as_id', 'emp_adv_info_per_vill', 'emp_adv_info_per_po', 'emp_adv_info_pres_house_no', 'emp_adv_info_pres_road', 'emp_adv_info_pres_po', 'emp_adv_info_per_dist', 'emp_adv_info_per_upz', 'emp_adv_info_spouse', 'emp_adv_info_nid', 'emp_adv_info_fathers_name', 'emp_adv_info_mothers_name', 'emp_adv_info_religion')->get()->keyBy('emp_adv_info_as_id');

        $data = DB::table('hr_as_basic_info AS b')
            ->select([ 'b.associate_id', 'b.as_name', 'b.as_emp_type_id', 'b.as_unit_id', 'b.as_floor_id', 'b.as_line_id', 'b.as_location', 'b.as_department_id', 'b.as_designation_id', 'b.as_gender', 'b.as_ot', 'b.as_doj', 'b.as_dob', 'b.as_status', 'b.as_oracle_code', 'b.as_rfid_code', 'b.as_contact', 'b.as_section_id', 'b.as_subsection_id', 'b.as_shift_id'
            ])
            // ->leftJoin('hr_benefits AS ben', 'b.associate_id', '=', 'ben.ben_as_id')
            // ->leftJoin('hr_as_adv_info AS adv', 'b.associate_id', '=', 'adv.emp_adv_info_as_id')
            // ->leftJoin('hr_med_info AS med', 'b.associate_id', '=', 'med.med_as_id')
            ->whereIn('b.as_location', auth()->user()->location_permissions())
            ->where(function ($query) use ($request) {
                if($request->otnonot != null){
                    $query->where('b.as_ot', '=', $request->otnonot);
                }
                if($request->emp_type != ""){
                    $query->where('b.as_emp_type_id', '=', $request->emp_type);
                }
                if($request->as_status == 6){
                    $query->where('b.as_status', '=', $request->as_status);
                }elseif($request->as_status == 1){
                    $query->where('b.as_status', '=', 1); 
                }elseif($request->as_status == 7){
                    $query->where('b.as_status', '=', 7); 
                }elseif($request->as_status == 25){
                    $query->whereIn('b.as_status', [2,5]);
                }else{
                    $query->whereIn('b.as_status', [1,6]); 
                }
                if($request->doj_from != ""){
                    $query->where('b.as_doj', '>=', $request->doj_from);
                }
                if($request->doj_to != ""){
                    $query->where('b.as_doj', '<=', $request->doj_to);
                }
                if($request->unit != ""){
                    $query->where('b.as_unit_id', '=', $request->unit);
                }
            })
            ->whereNotIn('as_id', auth()->user()->management_permissions())
            ->whereIn('b.as_unit_id', auth()->user()->unit_permissions())
            ->get();
        $top_management_salary = config('base.top_management_salary');
        $managementSalaryAccess = auth()->user()->can('Management Salary Access');
        
        $data = collect($data)->map(function($q) use ($benefitData, $medicalData, $advData){
            $q->ben_current_salary = $benefitData[$q->associate_id]??0;
            
            $q->blood_group = $medicalData[$q->associate_id]??'';
            $q->emp_adv_info_per_vill = $advData[$q->associate_id]->emp_adv_info_per_vill??'';
            $q->emp_adv_info_per_po = $advData[$q->associate_id]->emp_adv_info_per_po??'';
            $q->emp_adv_info_pres_house_no = $advData[$q->associate_id]->emp_adv_info_pres_house_no??'';
            $q->emp_adv_info_pres_road = $advData[$q->associate_id]->emp_adv_info_pres_road??'';
            $q->emp_adv_info_pres_po = $advData[$q->associate_id]->emp_adv_info_pres_po??'';
            $q->emp_adv_info_per_dist = $advData[$q->associate_id]->emp_adv_info_per_dist??'';
            $q->emp_adv_info_per_upz = $advData[$q->associate_id]->emp_adv_info_per_upz??'';
            $q->emp_adv_info_spouse = $advData[$q->associate_id]->emp_adv_info_spouse??'';
            $q->emp_adv_info_nid = $advData[$q->associate_id]->emp_adv_info_nid??'';
            $q->emp_adv_info_fathers_name = $advData[$q->associate_id]->emp_adv_info_fathers_name??'';
            $q->emp_adv_info_mothers_name = $advData[$q->associate_id]->emp_adv_info_mothers_name??'';
            $q->emp_adv_info_religion = $advData[$q->associate_id]->emp_adv_info_religion??'';
            
            return $q;
        })->sortByDesc('ben_current_salary');
        // $data = collect($data);
        
        // $avail = $data->pluck('associate_id');
        $today = date('Y-m-d');
        // modify data with current line & floor
        $lineInfo = DB::table('hr_station')
                    ->select('associate_id', 'changed_floor', 'changed_line')
                    // ->whereIn('associate_id', $avail)
                    ->whereDate('start_date', '<=', $today)
                    ->where(function ($q) use ($today) {
                        $q->whereDate('end_date', '>=', $today);
                        $q->orWhereNull('end_date');
                    })
                    ->get()->keyBy('associate_id');


        if (count($lineInfo) > 0) {
            $data = $data->map(function ($arr) use ($lineInfo, $line) {
                $as_id = $arr->associate_id;
                if (isset($lineInfo[$as_id])) {
                    $arr->as_line_id = $lineInfo[$as_id]->changed_line;
                    $arr->as_floor_id = $lineInfo[$as_id]->changed_floor;
                }
                return $arr;
            });
        }
        
        $perm = false;
        if(auth()->user()->can('Manage Employee') || auth()->user()->hasRole('Super Admin')){
            $perm = true; 
        }

        $sal = check_permission('Salary Sheet') || check_permission('Salary Report');
        // education
        $educationDegree = DB::table('hr_education_degree_title')->pluck('education_degree_title', 'id');
        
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
        ->pluck('dis_name', 'dis_id');
        // dis
        $getUpa = DB::table('hr_upazilla')
        ->pluck('upa_name', 'upa_id');

        return Datatables::of($data)
            ->addIndexColumn()
            ->editColumn('as_ot', function($user){
                if($user->as_ot==1){
                    $ot_id2="OT";
                }
                else{
                    $ot_id2="Non OT";
                }
                return ($ot_id2);
            })
            ->addColumn('hr_emp_type_name', function($user) use ($getEmpType){
                return $getEmpType[$user->as_emp_type_id]??'';
            })
            ->addColumn('hr_unit_short_name', function($user) use ($unit){
                return $unit[$user->as_unit_id]['hr_unit_short_name']??'';
            })
            ->addColumn('hr_location_name', function($user) use ($location){
                return $location[$user->as_location]['hr_location_name']??'';
            })
            ->addColumn('hr_department_name', function($user) use ($department){
                return $department[$user->as_department_id]['hr_department_name']??'';
            })
            ->addColumn('hr_designation_position', function($user) use ($designation){
                return $designation[$user->as_designation_id]['hr_designation_position']??'';
            })
            ->addColumn('hr_designation_grade', function($user) use ($designation){
                return $designation[$user->as_designation_id]['hr_designation_grade']??'';
            })
            ->addColumn('hr_designation_name', function($user) use ($designation){
                return $designation[$user->as_designation_id]['hr_designation_name']??'';
            })
            ->addColumn('hr_section_name', function($user) use ($section){
                return $section[$user->as_section_id]['hr_section_name']??'';
            })
            ->addColumn('hr_subsec_name', function($user) use ($subSection){
                return $subSection[$user->as_subsection_id]['hr_subsec_name']??'';
            })
            ->addColumn('hr_floor_name', function($user) use ($floor){
                return $floor[$user->as_floor_id]['hr_floor_name']??'';
            })
            ->addColumn('hr_line_name', function($user) use ($line){
                return $line[$user->as_line_id]['hr_line_name']??'';
            })
            ->addColumn('age', function($user){
                return date('Y-m-d', strtotime($user->as_dob));
            })
            ->addColumn('education', function($user) use ($educations, $educationDegree){
                $edu = $educations[$user->associate_id]??'';
                if($edu != ''){
                    $educationDeg = $educationDegree[$edu]??'';
                }else{
                    $educationDeg = '';
                }
                return $educationDeg;
                
            })
            ->addColumn('salary', function($user) use ($sal, $top_management_salary, $managementSalaryAccess){
                if($sal){
                    $salary = $user->ben_current_salary;
                }else{
                    $salary = '';
                }
                if(in_array($user->associate_id, $top_management_salary)){
                    if(!$managementSalaryAccess){
                        $salary = '';
                    }
                }
                return $salary;
                
            })
            ->addColumn('permanent_address', function($user){
                return $user->emp_adv_info_per_vill.', '.$user->emp_adv_info_per_po;
                
            })
            ->addColumn('permanent_dist', function($user) use ($getDist){
                return $getDist[$user->emp_adv_info_per_dist]??'';
                
            })
            ->addColumn('permanent_upazila', function($user) use ($getUpa){
                return $getUpa[$user->emp_adv_info_per_upz]??'';
                
            })
            ->addColumn('present_address', function($user){
                return $user->emp_adv_info_pres_house_no.', '.$user->emp_adv_info_pres_road.', '.$user->emp_adv_info_pres_po;
                
            })
            ->editColumn('action', function ($user) use($perm) {

                $return = "<a href=".url('hr/recruitment/employee/show/'.$user->associate_id)." class=\"btn btn-sm btn-success\" data-toggle='tooltip' data-placement='top' title='' data-original-title='View Employee Profile'>
                        <i class=\"ace-icon fa fa-eye bigger-120\"></i>
                    </a> ";
                    if($perm){

                        $return .= "<a href=".url('hr/recruitment/employee/edit/'.$user->associate_id)." class=\"btn btn-sm btn-primary\" data-toggle=\"tooltip\" title=\"Edit\" style=\"margin-top:1px;\">
                            <i class=\"ace-icon fa fa-pencil bigger-120\"></i>
                        </a>";
                    }
                return $return;
            })
            ->editColumn('service_length', function ($user) use($perm) {
                return Carbon::createFromFormat('Y-m-d', $user->as_doj)->diff(Carbon::now())->format('%y.%m years');
            })
            ->rawColumns([
                'as_status',
                'age',
                'action',
                'as_ot',
                'education',
                'salary',
                'present_address',
                'permanent_address',
                'permanent_dist',
                'permanent_upazila',
                'service_length'
            ])
            ->make(true);
    }

    //get select data by unit
    public function getDropdownData(Request $request)
    {
        // dd($request->all());
        $employeeTypes = EmpType::where('hr_emp_type_status', '1')->distinct()->orderBy('hr_emp_type_name', 'ASC')->pluck('hr_emp_type_name');
        $unitList  = Unit::where('hr_unit_status', '1')
            ->distinct()
            ->where('hr_unit_id',$request->unit)
            ->whereIn('hr_unit_id', auth()->user()->unit_permissions())
            ->orderBy('hr_unit_short_name', 'ASC')
            ->pluck('hr_unit_short_name');

        $floorList = Floor::where('hr_floor_status', '1')->distinct()->where('hr_floor_unit_id',$request->unit)->orderBy('hr_floor_name', 'ASC')->pluck('hr_floor_name');
        $lineList  = Line::where('hr_line_status', '1')->distinct()->where('hr_line_unit_id',$request->unit)->orderBy('hr_line_name', 'ASC')->pluck('hr_line_name');
        $departmentList  = Department::where('hr_department_status', '1')->distinct()->orderBy('hr_department_name', 'ASC')->pluck('hr_department_name');
        
        return Response::json(array(
            'unitList' => $unitList,
            'floorList' => $floorList,
            'lineList' => $lineList
            
        ));

    }

    //get employee details data
    public function getDetailsData(Request $request)
    {

        //ACL::check(["permission" => "hr_recruitment_employer_list"]);
        #-----------------------------------------------------------#

        $data = DB::table('hr_as_basic_info AS b')
            ->select([
                DB::raw('b.as_id AS serial_no'),
                'b.associate_id',
                'b.as_name',
                'e.hr_emp_type_name AS hr_emp_type_name',
                'u.hr_unit_short_name',
                'f.hr_floor_name',
                'l.hr_line_name',
                'a.hr_area_name',
                'dp.hr_department_name',
                'dg.hr_designation_name',
                's.hr_section_name',
                'b.as_gender',
                'b.as_ot',
                'adv.emp_adv_info_religion',
                'b.as_contact',
                'edu.education_as_id',
                'el.education_level_title',
                'b.as_status',
                'b.as_oracle_code',
                'b.as_rfid_code'
            ])
            ->leftJoin('hr_area AS a', 'a.hr_area_id', '=', 'b.as_area_id')
            ->leftJoin('hr_emp_type AS e', 'e.emp_type_id', '=', 'b.as_emp_type_id')
            ->leftJoin('hr_unit AS u', 'u.hr_unit_id', '=', 'b.as_unit_id')
            ->leftJoin('hr_floor AS f', 'f.hr_floor_id', '=', 'b.as_floor_id')
            ->leftJoin('hr_line AS l', 'l.hr_line_id', '=', 'b.as_line_id')
            ->leftJoin('hr_department AS dp', 'dp.hr_department_id', '=', 'b.as_department_id')
            ->leftJoin('hr_designation AS dg', 'dg.hr_designation_id', '=', 'b.as_designation_id')
            ->leftJoin('hr_section AS s', 's.hr_section_id', '=', 'b.as_section_id')
            ->leftJoin("hr_as_adv_info AS adv", "adv.emp_adv_info_as_id", "=", "b.associate_id")
            ->leftJoin(DB::raw("(SELECT edu1.*
            FROM hr_education edu1 LEFT JOIN hr_education edu2
             ON (edu1.education_as_id = edu2.education_as_id AND edu1.education_passing_year < edu2.education_passing_year)
            WHERE edu2.id IS NULL) AS edu"), function($query){
                $query->on( 'edu.education_as_id', '=', 'b.associate_id');
            })
            ->leftJoin('hr_education_level AS el', 'el.id', '=', 'edu.education_level_id')
            ->whereIn('b.as_unit_id', auth()->user()->unit_permissions())
            ->whereIn('b.as_location', auth()->user()->location_permissions())
            ->where('b.as_unit_id', $request->unit)
            ->where(function ($query) use ($request) {
                if($request->emp_type != ""){
                    $query->where('b.as_emp_type_id', '=', $request->emp_type);
                }
            })
            ->orderBy('b.as_id','desc')
            ->get();


        return Datatables::of($data)
            ->editColumn('as_ot', function($user){

               $ot_id= "<span style='display:none;>". $user->as_ot ."-</span>";
              if($user->as_ot==1){
                 $ot_id2="OT";
              }
              else{
                $ot_id2="Non OT";
              }
              $ot_id.= $ot_id.$ot_id2 ;

                //return (($user->as_ot==1)?"OT":"Non OT");
                  return ($ot_id);
            })
            ->editColumn('as_status', function($user){
                if ($user->as_status == 1)
                {
                    return "Active";
                }
                elseif ($user->as_status == 2)
                {
                    return "Resign";
                }
                elseif ($user->as_status == 3)
                {
                    return "Terminate";
                }
                elseif ($user->as_status == 4)
                {
                    return "Suspend";
                }
                elseif ($user->as_status == 5)
                {
                    return "Left";
                }
            })
            ->editColumn('action', function ($user) {

                // $return = "<div class=\"btn-group\" style=\"width:104px\">" . ($user->as_status?"<span class='btn btn-xs disabled btn-info'>Active</span>":"<span class='btn btn-xs disabled btn-warning'>Inactive</span>");
                $return = "<a href=".url('hr/recruitment/employee/show/'.$user->associate_id)." class=\"btn btn-xs btn-success\" data-toggle=\"tooltip\" title=\"View\">
                        <i class=\"ace-icon fa fa-eye bigger-120 fa-fw\"></i>
                    </a>
                    <a href=".url('hr/recruitment/employee/edit/'.$user->associate_id)." class=\"btn btn-xs btn-info\" data-toggle=\"tooltip\" title=\"Edit\" style=\"margin-top:1px;\">
                        <i class=\"ace-icon fa fa-pencil bigger-120 fa-fw\"></i>
                    </a>";
                $return .= "</div>";
                return $return;
            })
            ->rawColumns([
                'serial_no',
                'as_status',
                'action',
                'as_ot'
            ])
            ->make(true);
    }

    protected function getDataByID($associate_id = null)
    {
        return Employee::select(
                'hr_as_basic_info.*',
                'u.hr_unit_id',
                'u.hr_unit_name',
                'u.hr_unit_short_name',
                'u.hr_unit_name_bn',
                'f.hr_floor_name',
                'f.hr_floor_name_bn',
                'l.hr_line_name',
                'l.hr_line_name_bn',
                'dp.hr_department_name',
                'dp.hr_department_name_bn',
                'dg.hr_designation_name',
                'dg.hr_designation_name_bn',
                'a.*',
                'be.*',
                'm.*',
                'e.hr_emp_type_name',
                'ar.hr_area_name',
                'se.hr_section_name',
                'se.hr_section_name_bn',
                'sb.hr_subsec_name',
                'sb.hr_subsec_name_bn',
                'bn.*',
                # unit/floor/line/shif
                DB::raw("
                    CONCAT_WS('. ',
                        CONCAT('Unit: ', u.hr_unit_short_name),
                        CONCAT('Floor: ', f.hr_floor_name),
                        CONCAT('Line: ', l.hr_line_name)
                    ) AS unit_floor_line
                "),
                # permanent district & upazilla
                "per_dist.dis_name AS permanent_district",
                "per_dist.dis_name_bn AS permanent_district_bn",
                "per_upz.upa_name AS permanent_upazilla",
                "per_upz.upa_name_bn AS permanent_upazilla_bn",
                # present district & upazilla
                "pres_dist.dis_name AS present_district",
                "pres_dist.dis_name_bn AS present_district_bn",
                "pres_upz.upa_name AS present_upazilla",
                "pres_upz.upa_name_bn AS present_upazilla_bn"
            )
            ->leftJoin('hr_area AS ar', 'ar.hr_area_id', '=', 'hr_as_basic_info.as_area_id')
            ->leftJoin('hr_section AS se', 'se.hr_section_id', '=', 'hr_as_basic_info.as_section_id')
            ->leftJoin('hr_subsection AS sb', 'sb.hr_subsec_id', '=', 'hr_as_basic_info.as_subsection_id')
            ->leftJoin('hr_emp_type AS e', 'e.emp_type_id', '=', 'hr_as_basic_info.as_emp_type_id')
            ->leftJoin('hr_unit AS u', 'u.hr_unit_id', '=', 'hr_as_basic_info.as_unit_id')
            ->leftJoin('hr_floor AS f', 'f.hr_floor_id', '=', 'hr_as_basic_info.as_floor_id')
            ->leftJoin('hr_line AS l', 'l.hr_line_id', '=', 'hr_as_basic_info.as_line_id')
            ->leftJoin('hr_department AS dp', 'dp.hr_department_id', '=', 'hr_as_basic_info.as_department_id')
            ->leftJoin('hr_designation AS dg', 'dg.hr_designation_id', '=', 'hr_as_basic_info.as_designation_id')
            ->leftJoin("hr_as_adv_info AS a", "a.emp_adv_info_as_id", "=", "hr_as_basic_info.associate_id")
            ->leftJoin('hr_benefits AS be',function ($leftJoin) {
                $leftJoin->on('be.ben_as_id', '=' , 'hr_as_basic_info.associate_id') ;
                $leftJoin->where('be.ben_status', '=', '1') ;
            })
            ->leftJoin('hr_med_info AS m', 'm.med_as_id', '=', 'hr_as_basic_info.associate_id')

            #permanent district & upazilla
            ->leftJoin('hr_dist AS per_dist', 'per_dist.dis_id', '=', 'a.emp_adv_info_per_dist')
            ->leftJoin('hr_upazilla AS per_upz', 'per_upz.upa_id', '=', 'a.emp_adv_info_per_upz')
            #present district & upazilla
            ->leftJoin('hr_dist AS pres_dist', 'pres_dist.dis_id', '=', 'a.emp_adv_info_pres_dist')
            ->leftJoin('hr_upazilla AS pres_upz', 'pres_upz.upa_id', '=', 'a.emp_adv_info_pres_upz')
            ->leftJoin('hr_employee_bengali AS bn', 'bn.hr_bn_associate_id', '=', 'hr_as_basic_info.associate_id')
            ->where("hr_as_basic_info.associate_id", $associate_id)
            ->whereIn('hr_as_basic_info.as_unit_id', auth()->user()->unit_permissions())
            ->whereIn('hr_as_basic_info.as_location', auth()->user()->location_permissions())
            ->first();
    }

    protected function getCompleteInfo($associate_id = null)
    {
        $info = DB::table('hr_as_basic_info AS b')
            ->select(
                'b.*',
                'a.*',
                'be.*',
                'm.*',
                'bn.*'
            )
            ->leftJoin("hr_as_adv_info AS a", "a.emp_adv_info_as_id", "=", "b.associate_id")
            ->leftJoin('hr_benefits AS be',function ($leftJoin) {
                $leftJoin->on('be.ben_as_id', '=' , 'b.associate_id') ;
                $leftJoin->where('be.ben_status', '=', '1') ;
            })
            ->leftJoin('hr_med_info AS m', 'm.med_as_id', '=', 'b.associate_id')
            ->leftJoin('hr_employee_bengali AS bn', 'bn.hr_bn_associate_id', '=', 'b.associate_id')
            ->where("b.associate_id", $associate_id)
            // ->whereIn('b.as_unit_id', auth()->user()->unit_permissions())
            // ->whereIn('b.as_location', auth()->user()->location_permissions())
            ->first();
            
            $infocount=0; $totalinfo=0;
            foreach ($info as $key =>$infovalue)
            {
                if($infovalue!=null){ $infocount++;}
                $totalinfo++;
            }
            $per_complete=round((($infocount/$totalinfo)*100), 2);
        return $per_complete;
    }

    # Show User by Associate ID
    /*get employee attendance table*/
    public function getTableName($unit)
    {
        $tableName = "";
        //CEIL
        if($unit == 2){
            $tableName= "hr_attendance_ceil AS a";
        }
        //AQl
        else if($unit == 3){
            $tableName= "hr_attendance_aql AS a";
        }
        // MBM
        else if($unit == 1 || $unit == 4 || $unit == 5 || $unit == 9){
            $tableName= "hr_attendance_mbm AS a";
        }
        //HO
        else if($unit == 6){
            $tableName= "hr_attendance_ho AS a";
        }
        // CEW
        else if($unit == 8){
            $tableName= "hr_attendance_cew AS a";
        }
        else{
            $tableName= "hr_attendance_mbm AS a";
        }
        return $tableName;
    }

    public function show(Request $request)
    {
        if(request()->is('profile')){
            $request = new Request();
            $request->associate_id = auth()->user()->associate_id;
        }
        $top_management_salary = config('base.top_management_salary');
        if(in_array($request->associate_id, $top_management_salary)){
            if(!auth()->user()->can('Management Salary Access')){
                toastr()->error($request->associate_id.' information view restricted!');
                return back();
            }
        }
        
        if (!empty($request->associate_id))
        {
            $info = get_employee_by_id($request->associate_id);

            if(empty($info)){
                toastr()->error($request->associate_id.' Not Found!');
                return back();
            }
            // $info = Employee::where('associate_id', $request->associate_id)->first();
            $per_complete = $this->getCompleteInfo($request->associate_id);

            $loans = DB::table("hr_loan_application")
                ->select(
                    "*",
                    DB::raw("
                        CASE
                            WHEN hr_la_status = '0' THEN 'Applied'
                            WHEN hr_la_status = '1' THEN 'Approved'
                            WHEN hr_la_status = '2' THEN 'Declined'
                        END AS hr_la_status
                    ")
                )
                ->where("hr_la_as_id", $request->associate_id)
                ->get();

            $month = date('m');
            $year  = date('Y');
            $day   = date('d');
            $day   = (int)$day;

            $roasterShift = ShiftRoaster::select('day_'.$day)
            ->where([
                'shift_roaster_associate_id' => $request->associate_id,
                'shift_roaster_year' => (int)$year,
                'shift_roaster_month' => (int)$month
            ])->pluck('day_'.$day)->first()??null;
            
            //get today status

            $tableName = get_att_table($info->hr_unit_id);
            $tableName = $tableName.' AS a';

            $status=[];
            $attend = DB::table($tableName)
                    ->select('in_time')
                    ->where('as_id',$info->as_id)
                    ->where('in_date', date('Y-m-d'))
                    ->first();

            if($attend != null){
                $status=[
                    'status'=> 1,
                    'in_time' => $attend->in_time,
                ];
            }else{
                $leave = DB::table('hr_leave')
                    ->select('leave_type')
                    ->where('leave_ass_id', $info->associate_id)
                    ->where('leave_from','<=', date('Y-m-d'))
                    ->where('leave_to','>=', date('Y-m-d'))
                    ->where('leave_status','1')
                    ->first();

                //return $leave;
                if($leave !=null){
                    $status=[
                        'status'=> 2,
                        'type' => $leave->leave_type
                    ];
                }
                else{
                    $status=[
                        'status'=> 0
                    ];
                }
            }

            $leaves = DB::table('hr_leave')
                ->select(
                    DB::raw("
                        YEAR(leave_from) AS year,
                        SUM(CASE WHEN leave_type = 'Casual' THEN DATEDIFF(leave_to, leave_from)+1 END) AS casual,
                        SUM(CASE WHEN leave_type = 'Earned' THEN DATEDIFF(leave_to, leave_from)+1 END) AS earned,
                        SUM(CASE WHEN leave_type = 'Sick' THEN DATEDIFF(leave_to, leave_from)+1 END) AS sick,
                        SUM(CASE WHEN leave_type = 'Maternity' THEN DATEDIFF(leave_to, leave_from)+1 END) AS maternity,
                        SUM(CASE WHEN leave_type = 'Special' THEN DATEDIFF(leave_to, leave_from)+1 END) AS special,
                        SUM(DATEDIFF(leave_to, leave_from)+1) AS total
                    ")
                )
                ->where('leave_status', '1')
                ->where("leave_ass_id", $request->associate_id)
                ->groupBy('year')
                ->orderBy('year', 'DESC')
                ->get();
            $leaves = collect($leaves)->groupBy('year', true)->map(function($q){
                return $q->first();
            })->toArray();

            $getYear = array_keys($leaves);
            $leaveBalance = '';
            if(!in_array($year, $getYear)){
                array_unshift($getYear, $year);
                $leaveBalance = $this->leaveRepository->getLeaveBalance($info->associate_id, $info->as_doj);
            }
            if($leaveBalance == '') {
                $previusEarn = DB::table($tableName)
                    ->where('as_id', $info->as_id)
                    ->where('in_date', 'like', date('Y', strtotime('-1')).'%')
                    ->count()??0;
                if($previusEarn > 0) {
                    $previusEarn = round($previusEarn/18)??0;
                }
                $leaveBalance = (object)[
                    'casual' => (object)['total' => 10, 'enjoyed' => 0],
                    'earned' => (object)['total' => $previusEarn, 'enjoyed' => 0],
                    'sick'   => (object)['total' => 14, 'enjoyed' => 0],
                    'special'   => (object)['total' => 0, 'enjoyed' => 0],
                ];
            }
            // dd($leaveBalance);
            //Earned Leave Calculation
            // $earnedLeaves = get_earned_leave($leaves,$info->as_id,$info->associate_id,$info->as_unit_id);
            $earnedLeaves = DB::table('hr_earned_leave')
                ->select('leave_year', 'carried', 'earned', 'enjoyed', 'paid')   
                ->where('associate_id', $request->associate_id)
                ->get();
            $earnedLeaves = collect($earnedLeaves)->groupBy('leave_year', true)->map(function($q){
                return $q->first();
            });
            /*if ($earnedLeaves->isNotEmpty()) {
                $earnYears = array_keys($earnedLeaves->toArray());
                $getYear = array_unique(array_merge($getYear, $earnYears));
                rsort($getYear);
            }*/
            // dd($getYear);
            $records = DB::table('hr_dis_rec AS r')
                ->select(
                    'r.*',
                    DB::raw("CONCAT_WS(' to ', r.dis_re_doe_from, r.dis_re_doe_to) AS date_of_execution"),
                    'i.hr_griv_issue_name',
                    's.hr_griv_steps_name'
                )
                ->leftJoin('hr_grievance_issue AS i', 'i.hr_griv_issue_id', '=', 'r.dis_re_issue_id')
                ->leftJoin('hr_grievance_steps AS s', 's.hr_griv_steps_id', '=', 'r.dis_re_issue_id')
                ->where('r.dis_re_offender_id', $request->associate_id)
                ->get();

            $promotions = DB::table("hr_promotion AS p")
                ->select(
                    "d1.hr_designation_name AS previous_designation",
                    "d2.hr_designation_name AS current_designation",
                    "p.eligible_date",
                    "p.effective_date"
                )
                ->leftJoin("hr_designation AS d1", "d1.hr_designation_id", "=", "p.previous_designation_id")
                ->leftJoin("hr_designation AS d2", "d2.hr_designation_id", "=", "p.current_designation_id")
                ->where('p.associate_id', $request->associate_id)
                ->orderBy('p.effective_date', "DESC")
                ->get();
          
            $increments = Increment::where('associate_id', $request->associate_id)
                ->orderBy('effective_date', 'DESC')->get(); 
                
            $increments =  collect($increments)->map(function($q) use ($request){
                $totalTimeDiff = Carbon::now()->diff($q->created_at);

                if($request->associate_id == auth()->user()->associate_id){
                    $q->incrementShow = $totalTimeDiff->days>30?true:false;
                }
                else
                {
                    $q->incrementShow = true;
                }
               
                return $q;
                });
            $salaryFlag = true;
            if($request->associate_id == auth()->user()->associate_id){
                $inc = collect($increments)->sortByDesc('id')->first();
                
                if($inc != null){
                    $totalTimeDiff = Carbon::now()->diff($inc->created_at);
                    $salaryFlag = $totalTimeDiff->days>30?true:false;
                }
                
            }
            // $salaryFlag = false;
            $incrementStatus = collect($increments)->where('incrementShow', false)->isEmpty();

            $educations = DB::table('hr_education AS e')
                ->select(
                    'l.education_level_title',
                    'dt.education_degree_title',
                    'e.education_level_id',
                    'e.education_degree_id_2',
                    'e.education_major_group_concentation',
                    'e.education_institute_name',
                    'r.education_result_title',
                    'e.education_result_id',
                    'e.education_result_marks',
                    'e.education_result_cgpa',
                    'e.education_result_scale',
                    'e.education_passing_year'
                )
                ->leftJoin('hr_education_level AS l', 'l.id', '=', 'e.education_level_id')
                ->leftJoin('hr_education_degree_title AS dt', 'dt.id', '=', 'e.education_degree_id_1')
                ->leftJoin('hr_education_result AS r', 'r.id', '=', 'e.education_result_id')
                ->where("e.education_as_id", $request->associate_id)
                ->get();


            //check current station
            $today = date('Y-m-d');
            $station= DB::table('hr_station AS s')
                    ->where('s.associate_id', $request->associate_id)
                    ->whereDate('start_date', '<=', $today)
                    ->where(function ($q) use ($today) {
                        $q->whereDate('end_date', '>=', $today);
                        $q->orWhereNull('end_date');
                    })
                    ->select([
                        "s.associate_id",
                        "s.changed_floor",
                        "s.changed_line",
                        "s.start_date",
                        "s.updated_by",
                        "s.end_date",
                        "f.hr_floor_name",
                        "l.hr_line_name",
                        "u.name"
                    ])
                    ->leftJoin('hr_floor AS f', 'f.hr_floor_id', 's.changed_floor')
                    ->leftJoin('hr_line AS l', 'l.hr_line_id', 's.changed_line')
                    ->leftJoin('users AS u', 'u.id', 's.created_by')
                    ->first();
            // assessment section
            $getAssessment = DB::table('hr_assessment')
                            ->where('associate_id', $info->associate_id)
                            ->orderBy('id', 'desc')
                            ->get();

            // Determine position of self and employee
            $getDesignation = designation_by_id();

            $desigId = $info->as_designation_id;
            $infoGradeSeqNo = $getDesignation[$desigId]['grade_sequence'] ?? 0;

            // Default values
            $selfGradeSeqNo = 0;
            $positionStatus = false;

            // Safely get self designation ID (works even if user or employee is null)
            $selfDesignationId = null;
            if(isset(auth()->user()->employee) && isset(auth()->user()->employee->as_designation_id) && auth()->user()->employee->as_designation_id != null) {
                $selfDesignationId = auth()->user()->employee->as_designation_id??null;
            }

            if ($selfDesignationId && isset($getDesignation[$selfDesignationId])) {
                $selfGradeSeqNo = $getDesignation[$selfDesignationId]['grade_sequence'] ?? 0;
            }

            // Compare grades to determine position status
            if ($selfGradeSeqNo >= $infoGradeSeqNo) {
                $positionStatus = true;
            }

            // Attach computed properties to $info
            $info->infoGradeSeqNo = $infoGradeSeqNo;
            $info->selfGradeSeqNo = $selfGradeSeqNo;
            $info->positionStatus = $positionStatus;

            return view('hr.recruitment.employee', compact(
                    'info',
                    'loans',
                    'leaves',
                    'earnedLeaves',
                    'records',
                    'promotions',
                    'increments',
                    'incrementStatus',
                    'educations',
                    "station",
                    'status',
                    'per_complete',
                    'roasterShift',
                    'getAssessment',
                    'getYear',
                    'leaveBalance',
                    'salaryFlag'
                ));
        }
        else
        {
            abort(404);
        }
    }

    #Generate pdf for each employee
    # Show User by Associate ID
    public function pdfEmployee(Request $request)
    {
        //ACL::check(["permission" => "hr_recruitment_employer_list"]);
        #-----------------------------------------------------------#

        if (!empty($request->associate_id))
        {
            $info = get_employee_by_id($request->associate_id);
            if(empty($info)) abort(404, "$request->associate_id not found!");

            $loans = DB::table("hr_loan_application")
                ->select(
                "*",
                DB::raw("
                    CASE
                        WHEN hr_la_status = '0' THEN 'Applied'
                        WHEN hr_la_status = '1' THEN 'Approved'
                        WHEN hr_la_status = '2' THEN 'Declined'
                    END AS hr_la_status
                ")
            )
            ->where("hr_la_as_id", $request->associate_id)
            ->get();

            $leaves = DB::table('hr_leave')
                ->select(
                    DB::raw("
                        YEAR(leave_from) AS year,
                        SUM(CASE WHEN leave_type = 'Casual' THEN DATEDIFF(leave_to, leave_from)+1 END) AS casual,
                        SUM(CASE WHEN leave_type = 'Earned' THEN DATEDIFF(leave_to, leave_from)+1 END) AS earned,
                        SUM(CASE WHEN leave_type = 'Sick' THEN DATEDIFF(leave_to, leave_from)+1 END) AS sick,
                        SUM(CASE WHEN leave_type = 'Maternity' THEN DATEDIFF(leave_to, leave_from)+1 END) AS maternity,
                        SUM(DATEDIFF(leave_to, leave_from)+1) AS total
                    ")
                )
                ->where('leave_status', '1')
                ->where("leave_ass_id", $request->associate_id)
                ->groupBy('year')
                ->orderBy('year', 'DESC')
                ->get();
            $earnedLeaves = get_earned_leave($leaves,$info->as_id,$info->associate_id,$info->as_unit_id);

            $information = DB::table("hr_as_basic_info AS b")
            ->select(
              "b.as_id AS id",
              "b.associate_id AS associate",
              "b.as_name AS name",
              "b.as_doj AS doj",
              "u.hr_unit_id AS unit_id",
              "u.hr_unit_name AS unit",
              "s.hr_section_name AS section",
              "d.hr_designation_name AS designation"
            )
            ->leftJoin("hr_unit AS u", "u.hr_unit_id", "=", "b.as_unit_id")
            ->leftJoin("hr_section AS s", "s.hr_section_id", "=", "b.as_section_id")
            ->leftJoin("hr_designation AS d", "d.hr_designation_id", "=", "b.as_designation_id")
            ->where("b.associate_id", "=", $request->associate_id)
            ->first();

            $records = DB::table('hr_dis_rec AS r')
                ->select(
                    'r.*',
                    DB::raw("CONCAT_WS(' to ', r.dis_re_doe_from, r.dis_re_doe_to) AS date_of_execution"),
                    'i.hr_griv_issue_name',
                    's.hr_griv_steps_name'
                )
                ->leftJoin('hr_grievance_issue AS i', 'i.hr_griv_issue_id', '=', 'r.dis_re_issue_id')
                ->leftJoin('hr_grievance_steps AS s', 's.hr_griv_steps_id', '=', 'r.dis_re_issue_id')
                ->where('r.dis_re_offender_id', $request->associate_id)
                ->get();


            $promotions = DB::table("hr_promotion AS p")
                ->select(
                    "d1.hr_designation_name AS previous_designation",
                    "d2.hr_designation_name AS current_designation",
                    "p.eligible_date",
                    "p.effective_date"
                )
                ->leftJoin("hr_designation AS d1", "d1.hr_designation_id", "=", "p.previous_designation_id")
                ->leftJoin("hr_designation AS d2", "d2.hr_designation_id", "=", "p.current_designation_id")
                ->where('p.associate_id', $request->associate_id)
                ->orderBy('p.effective_date', "DESC")
                ->get();

            $increments = Increment::where('associate_id', $request->associate_id)
                ->orderBy('effective_date', 'DESC')->get();

            $educations = DB::table('hr_education AS e')
                ->select(
                    'l.education_level_title',
                    'dt.education_degree_title',
                    'e.education_level_id',
                    'e.education_degree_id_2',
                    'e.education_major_group_concentation',
                    'e.education_institute_name',
                    'r.education_result_title',
                    'e.education_result_id',
                    'e.education_result_marks',
                    'e.education_result_cgpa',
                    'e.education_result_scale',
                    'e.education_passing_year'
                )
                ->leftJoin('hr_education_level AS l', 'l.id', '=', 'e.education_level_id')
                ->leftJoin('hr_education_degree_title AS dt', 'dt.id', '=', 'e.education_degree_id_1')
                ->leftJoin('hr_education_result AS r', 'r.id', '=', 'e.education_result_id')
                ->where("e.education_as_id", $request->associate_id)
                ->get();


            //check current station
            $station= DB::table('hr_station AS s')
                        ->where('s.associate_id', $request->associate_id)
                        ->whereDate('s.start_date', "<=", date('Y-m-d'))
                        ->whereDate('s.end_date', ">=", date("Y-m-d"))
                        ->select([
                            "s.associate_id",
                            "s.changed_floor",
                            "s.changed_line",
                            "s.start_date",
                            "s.updated_by",
                            "s.end_date",
                            "f.hr_floor_name",
                            "l.hr_line_name",
                            "b.as_name"
                        ])
                        ->leftJoin('hr_floor AS f', 'f.hr_floor_id', 's.changed_floor')
                        ->leftJoin('hr_line AS l', 'l.hr_line_id', 's.changed_line')
                        ->leftJoin('hr_as_basic_info AS b', 'b.associate_id', 's.updated_by')
                        ->first();

        $getSalaryList      = HrMonthlySalary::where('as_id', $request->associate_id)
                            ->where('year',2019)
                            ->get();
        $getEmployee        = Employee::getEmployeeAssociateIdWise($request->associate_id);
        $title              = 'Unit : '.$getEmployee->unit['hr_unit_name_bn']??''.' - Location : '.$getEmployee->location['hr_unit_name_bn'];
        $pageHead['current_date']   = date('d-m-Y');
        $pageHead['current_time']   = date('H:i');
        $pageHead['pay_date']       = '';
        $pageHead['unit_name']      = $getEmployee->unit['hr_unit_name_bn']??'';
        $pageHead['for_date']       = 'Jan, '.date('Y').' - '.date('M, Y');
        $pageHead['floor_name']     = $getEmployee->floor['hr_floor_name_bn']??'';

        $pageHead = (object) $pageHead;

            $pdf = PDF::loadView('hr.recruitment.pdf_employee', [
                'info'           =>$info,
                'loans'          =>$loans,
                'leaves'         =>$leaves,
                'records'        =>$records,
                'promotions'     =>$promotions,
                'increments'     =>$increments,
                'educations'     =>$educations,
                'getSalaryList'  =>$getSalaryList,
                'title'          =>$title,
                'pageHead'       =>$pageHead,
                'earnedLeaves'   =>$earnedLeaves
              ]);
              return $pdf->download('Employee_Report_'.$info->associate_id.'_'.date('d_F_Y').'.pdf');
        }
        else
        {
            abort(404);
        }
    }
   
    # Edit User by Associate ID
    public function edit(Request $request)
    {
        $id=$request->associate_id;

        $get_as_id = Employee::where('associate_id', $id)->first(['as_id']);
        $m_restriction=  auth()->user()->management_permissions(); //dd($m_restriction);
        $as_id=$get_as_id->as_id;

        // check if  id is restricted
        if (in_array($as_id, $m_restriction)) {
            return redirect()->to('hr/recruitment/employee_list')->with('error', 'You do not have permission!');
        }

        else{

            $employee  = get_employee_by_id($id);

            $getTradeList = DB::table('hr_trade')
                ->select('id', 'name')
                ->where('unit_id', $employee->as_unit_id)
                ->where('status', 1)
                ->pluck('name', 'id');

            if($employee->shift_roaster_status == 1){
                $employee->day_off = DB::table('hr_roaster_holiday')->where('as_id' , $employee->as_id)->first()->day??'';
            }
            // $all_employee_list  = Employee::select('as_id', 'associate_id', 'as_name')->get();
            $employeeTypes  = EmpType::where('hr_emp_type_status', '1')->pluck('hr_emp_type_name', 'emp_type_id');
            $unitList  = Unit::where('hr_unit_status', '1')
                ->whereIn('hr_unit_id', auth()->user()->unit_permissions())
                ->pluck('hr_unit_short_name', 'hr_unit_id');
            $locationList  = Location::pluck('hr_location_short_name', 'hr_location_id');

            $floorList  = Floor::where('hr_floor_status', '1')
                                ->where('hr_floor_unit_id', $employee->as_unit_id)
                                ->pluck('hr_floor_name', 'hr_floor_id');

            $lineList  = Line::where('hr_line_status', '1')
                                ->where('hr_line_unit_id', $employee->as_unit_id)
                                ->where('hr_line_floor_id', $employee->as_floor_id)
                                ->pluck('hr_line_name', 'hr_line_id');

            $shiftList  = Shift::where('hr_shift_status', '1')
                                ->where('hr_shift_unit_id', $employee->as_unit_id)
                                ->pluck('hr_shift_name', 'hr_shift_name');
            
            $areaList  = Area::where('hr_area_status', '1')->pluck('hr_area_name', 'hr_area_id');

            $departmentList  = Department::where("hr_department_area_id", $employee->as_area_id)
                    ->where("hr_department_status", 1)
                    ->pluck('hr_department_name', "hr_department_id");
            $sectionList = Section::where("hr_section_department_id", $employee->as_department_id)
                ->where("hr_section_status", 1)
                ->pluck("hr_section_name", "hr_section_id");
            $subsectionList = Subsection::where("hr_subsec_section_id", $employee->as_section_id)
                ->where("hr_subsec_status", 1)
                ->pluck("hr_subsec_name", "hr_subsec_id");

            $designationList  = Designation::where('hr_designation_status', '1')->distinct()->orderBy('hr_designation_name', 'ASC')->select('hr_designation_name','hr_designation_id')->get();

            //Cost mapping status(Unit)
            $cost_mapping_unit_status= MapCostUnit::where('associate_id', $request->associate_id)->exists();
            //Cost Mapping status(Area)
            $cost_mapping_area_status= MapCostArea::where('associate_id', $request->associate_id)->exists();
            
            return view("hr.recruitment.employee_basic_info_edit", compact(
                'employee',
                // 'all_employee_list',
                'employeeTypes',
                'unitList',
                'floorList',
                'lineList',
                'shiftList',
                'areaList',
                'departmentList',
                'sectionList',
                'subsectionList',
                'designationList',
                'cost_mapping_unit_status',
                'cost_mapping_area_status',
                'locationList',
                'getTradeList'
            ));
      }
    }


    public function updateEmployee(Request $request)
    {
       
        $validator = Validator::make($request->all(), [
            'as_pic'            => 'image|mimes:jpeg,png,jpg',
        ]);
        // dd($request->all());
        if ($validator->fails())
        {
            return back()
                    ->withErrors($validator)
                    ->withInput()
                    ->with('error', 'Please fill up all required fields!');
        }
        $input = $request->all();

        $emp = Employee::find($input['as_id']);
       
        DB::beginTransaction();
        
        try {
            $update_array = [];
            $as_pic = $request->old_pic;
            if($request->take_photo != null){
                if (preg_match('/data:image\/(gif|jpeg|png|jpg|JPG|PNG);base64,(.*)/i', $request->take_photo, $matches)) {
                    $imageType = $matches[1];
                    $imageData = base64_decode($matches[2]);

                    $image = imagecreatefromstring($imageData);
                    
                    $img = Image::make($imageData);
                            
                    $filename = rand(1,1000).date('dmyhis').".".$imageType;
                    $directory = 'assets/images/employee/'.date("Y").'/'.date("m").'/'.date("d").'/';
                    //If the directory doesn't already exists.
                    if(!is_dir($directory)){
                        //Create our directory.
                        mkdir($directory, 755, true);
                    }

                    $as_pic = '/'.$directory . $filename;
                    $img->resize(800, null, function ($constraint) {
                                            $constraint->aspectRatio();
                                        })
                                       ->save(public_path( $as_pic ) );
                    if($emp->as_pic != null && file_exists($emp->as_pic)){
                        unlink($emp->as_pic);
                    }
                    $data1 = DB::table('hr_as_basic_info')
                        ->where('as_id', $input['as_id'])
                        ->update(['as_pic' => $as_pic]);
                    
                    DB::commit();

                    return back()->with('success', 'Employee photo updated successfully!.');
                }else{
                    return back()->with('error', 'Something wrong.');
                }
            }
            elseif($request->hasFile('as_pic'))
            {
                $file = $request->file('as_pic');
                $filename = uniqid() . '.' . $file->getClientOriginalExtension();
                $directory = 'assets/images/employee/'.date("Y").'/'.date("m").'/'.date("d").'/';
                //If the directory doesn't already exists.
                if(!is_dir($directory)){
                    //Create our directory.
                    mkdir($directory, 755, true);
                }

                $as_pic = '/'.$directory . $filename;
                Image::make($file)->resize(800, null, function ($constraint) {
                                        $constraint->aspectRatio();
                                    })
                                   ->save(public_path( $as_pic ) );
                if($emp->as_pic != null && file_exists($emp->as_pic)){
                    unlink($emp->as_pic);
                }
                $data1 = DB::table('hr_as_basic_info')
                    ->where('as_id', $input['as_id'])
                    ->update(['as_pic' => $as_pic]);
                
                DB::commit();

                return back()->with('success', 'Employee photo updated successfully!.');
            }else{
                $update_array = $request->except(['_token','as_pic','day_off','as_id','associate_id']);

                $user = auth()->user()->associate_id;
                if($emp->as_designation_id != $request->as_designation_id){            
                    DesignationUpdateLog::insert([
                        'associate_id' => $emp->associate_id,
                        'previous_designation' => $emp->as_designation_id,
                        'updated_designation' => $request->as_designation_id,
                        'updated_by' =>$user
                    ]);
                }
            }

            if(isset($request->as_doj)){
                $update_array['as_doj'] = (!empty($request->as_doj)?date('Y-m-d',strtotime($request->as_doj)):null);
            }
            if(isset($request->as_name)){
                $update_array['as_name'] = strtoupper($request->as_name);
            }
            if(isset($request->as_dob)){
                $update_array['as_dob']  = (!empty($request->as_dob)?date('Y-m-d',strtotime($request->as_dob)):null);
            }
            if(isset($request->as_level)){
                $update_array['as_level']  = (!empty($request->as_level)?($request->as_level):null);
            }

            if(isset($request->day_off)){
                if($request->shift_roaster_status == 1){
                    $p = DB::table('hr_roaster_holiday')->updateOrInsert(
                        ['as_id' => $emp->as_id],
                        [
                            'day' => $request->day_off,
                            'created_by' => auth()->user()->id
                        ]
                    );
                    $this->logFileWrite("Roaster Holiday added", $emp->as_id);
                }
            }
            
            $emp->update($update_array);

            // update basic line id for the employee
            if(isset($request->as_line_id)){
                if($request->as_line_id != $emp->as_line_id){ 
                    $att_table = get_att_table($emp->as_unit_id);

                    DB::table($att_table)
                        ->where('in_date', date('Y-m-d'))
                        ->where('as_id',$emp->as_id)
                        ->update(['line_id' => $request->as_line_id]);
                }
            }

            
            $this->logFileWrite("Employee Data Updated", $emp->as_id);
            Cache::forget('employee_count');
            DB::commit();

            return response(['msg' => 'success']);
            
        } catch (\Exception $e) {
            DB::rollback();
            $bug = $e->getMessage();
            return response(['type' => 'error', 'msg' => $bug]);
        }
    }

    # Search Associate ID returns NAME & ID
    public function associtaeSearch(Request $request)
    {
        $data = [];
        if($request->has('keyword'))
        {
            $search = $request->keyword;
            $data = Employee::select("as_id as id", "associate_id","as_pic","as_oracle_code",DB::raw('CONCAT_WS(" - ", associate_id, as_name) AS associate_name'))
                ->where(function($q) use($search) {
                    $q->where("associate_id", "LIKE" , "%{$search}%");
                    $q->orWhere("as_name", "LIKE" , "%{$search}%");
                    $q->orWhere("as_oracle_code", "LIKE" , "%{$search}%");
                })
                ->whereIn('as_unit_id', auth()->user()->unit_permissions())
                ->whereIn('as_location', auth()->user()->location_permissions())
                ->whereNotIn('as_id', auth()->user()->management_permissions())
                ->take(20)
                ->get();
        }

        return response()->json($data);
    }
    # Search unit Associate ID returns NAME & ID
    public function unitAssocitaeSearch(Request $request)
    {
        $data = [];
        if($request->has('keyword') && $request->has('unit_id'))
        {
            $search = $request->keyword;
            $data = DB::table('hr_as_basic_info')->select("as_id as id","as_pic","as_oracle_code",DB::raw('CONCAT_WS(" - ", associate_id, as_name) AS name'))
                ->where('as_unit_id', $request->unit_id)
                ->where(function($q) use($search) {
                    $q->where("associate_id", "LIKE" , "%{$search}%");
                    $q->orWhere("as_name", "LIKE" , "%{$search}%");
                })
                ->whereNotIn('as_id', auth()->user()->management_permissions())
                ->take(20)
                ->get();
        }
        return response()->json($data);
    }

    public function singleAssociateSearch(Request $request)
    {
        $data = [];
        if($request->has('keyword'))
        {
            $search = $request->keyword;
            $data = Employee::select("associate_id","as_pic","as_oracle_code",DB::raw('CONCAT_WS(" - ", associate_id, as_name) AS associate_name'))
                ->where(function($q) use($search) {
                    $q->where("associate_id", "LIKE" , "%{$search}%");
                    $q->orWhere("as_name", "LIKE" , "%{$search}%");
                    $q->orWhere("as_oracle_code", "LIKE" , "%{$search}%");
                })
                ->whereIn('as_unit_id', auth()->user()->unit_permissions())
                ->whereIn('as_location', auth()->user()->location_permissions())
                ->whereNotIn('as_id', auth()->user()->management_permissions())
                ->first();
        }

        return response()->json($data);
    }

    public function femaleSearch(Request $request)
    {
        $data = [];
        if($request->has('keyword'))
        {
            $search = $request->keyword;
            $data = Employee::select("associate_id","as_pic","as_oracle_code",DB::raw('CONCAT_WS(" - ", associate_id, as_name) AS associate_name'))
                ->where(function($q) use($search) {
                    $q->where("associate_id", "LIKE" , "%{$search}%");
                    $q->orWhere("as_name", "LIKE" , "%{$search}%");
                    $q->orWhere("as_oracle_code", "LIKE" , "%{$search}%");
                })
                ->whereIn('as_unit_id', auth()->user()->unit_permissions())
                ->whereIn('as_location', auth()->user()->location_permissions())
                ->whereNotIn('as_id', auth()->user()->management_permissions())
                ->where('as_gender','Female')
                ->take(20)
                ->get();
        }

        return response()->json($data);
    }

    # Search Associate Info. Returns All Information
    public function associtaeInfo(Request $request)
    {
        $data = [];
        if($request->has('associate_id'))
        {
            $data = get_employee_by_id($request->associate_id);
        }
        return response()->json($data);
    }

    # Associate Tags
    public function associateTags(Request $request)
    {
        if($request->has('keyword'))
        {
            return Employee::select(DB::raw('associate_id AS associate_info'))
                ->whereIn('as_unit_id', auth()->user()->unit_permissions())
                ->whereIn('as_location', auth()->user()->location_permissions())
                ->where("associate_id", "LIKE" , "%{$request->keyword}%" )
                ->orWhere('as_name', "LIKE" , "%{$request->keyword}%" )
                ->pluck('associate_info');
        }
        else
        {
            return 'No Employee Found!';
        }
    }

    /*
    *--------------------------------------------------------
    * ID CARD GENERATE
    *--------------------------------------------------------
    */
    # Associate ID CARD
    public function idCard()
    {
        //ACL::check(["permission" => "hr_time_id_card"]);
        #-----------------------------------------------------------#

        $employeeTypes  = collect(emp_type_by_id())->pluck('hr_emp_type_name', 'emp_type_id');
        $unitList  = collect(unit_authorization_by_id())->pluck('hr_unit_short_name', 'hr_unit_id');
        $areaList = collect(area_by_id())->pluck('hr_area_name', 'hr_area_id');
        return view('hr/recruitment/idcard', compact(
            'employeeTypes',
            'unitList','areaList'
        ));
    }

    # Associate Floor List by Unit
    public function idCardFloorListByUnit(Request $request)
    {
        $data['floorList'] = "<option value=\"\">Select Floor</value>";
        $floors = Floor::where('hr_floor_unit_id', $request->unit)->pluck('hr_floor_name', 'hr_floor_id');
        foreach($floors as $key => $floor)
        {
            $data['floorList'] .= "<option value=\"$key\">$floor</value>";
        }
        return $data;
    }


    # Associate Unit, Floor by Line List
    public function idCardLineListByUnitFloor(Request $request)
    {
        // create line list
        $data['lineList'] = "<option value=\"\">Select Line</value>";
        $lines = line::where('hr_line_unit_id', $request->unit)
            ->where('hr_line_floor_id', $request->floor)
            ->pluck('hr_line_name', 'hr_line_id');
        foreach($lines as $key => $line)
        {
            $data['lineList'] .= "<option value=\"$key\">$line</value>";
        }
        return $data;
    }

    #  filter Associate
    public function filterAssociate(Request $request)
    {
        // employee type wise data
        $employees = [];
        $type   = $request->emp_type;
        $unit   = $request->unit;
        $floor  = $request->floor;
        $line  = $request->line;
        $area   = $request->area;
        $department   = $request->department;
        $section   = $request->section;
        $sub_section   = $request->sub_section;
        $doj_from = $request->doj_from;
        $doj_to = $request->doj_to;
        $associate_id = $request->associate_id;
        #-----------------------------------------------------------
        $employees = Employee::where(function($q) use($type, $unit, $floor, $area, $department, $section, $sub_section, $line, $doj_from, $doj_to,$associate_id) {
                if (!empty($type)){
                    $q->where('as_emp_type_id', $type);
                }
                if (!empty($unit)){
                    $q->where('as_unit_id', $unit);
                }
                if (!empty($floor)){
                    $q->where('as_floor_id', $floor);
                }
                if (!empty($area)){
                    $q->where('as_area_id', $area);
                }
                if (!empty($department)){
                    $q->where('as_department_id', $department);
                }
                if (!empty($section)){
                    $q->where('as_section_id', $section);
                }
                if (!empty($sub_section)){
                    $q->where('as_subsection_id', $sub_section);
                }
                if (!empty($line)){
                    $q->where('as_line_id', $line);
                }
                if (!empty($doj_from) ){
                    $q->where('as_doj', '>=', $doj_from);
                }
                if (!empty($doj_to)){
                    $q->where('as_doj', '<=', $doj_to);
                }
                if (!empty($associate_id)){
                    $q->whereIn('associate_id', $associate_id);
                }else{
                    $q->where('as_status', 1);
                }
            })

            ->whereIn('as_unit_id', auth()->user()->unit_permissions())
            ->whereIn('as_location', auth()->user()->location_permissions())
            ->get();

        // show user id
        $data['result'] = null;
        $data['filter'] = "<input type=\"text\" id=\"AssociateSearch\" placeholder=\"Search an Associate\" autocomplete=\"off\" class=\"form-control\"/>";
        foreach($employees as $employee)
        {
            $data['result'] .= "<tr>
                <td><input name=\"associate_id[]\" type=\"checkbox\" class=\"associate-select\" value=\"$employee->associate_id\"></td>
                <td>$employee->associate_id</td>
                <td>$employee->as_oracle_code</td>
                <td>$employee->as_name</td>
            </tr>";
        }
        return $data;
    }


    # Associate ID CARD Search
    public function idCardSearch(Request $request)
    {
        //ACL::check(["permission" => "hr_time_id_card"]);
        #-----------------------------------------------------------#
        $input = $request->all();
        if (!is_array($request->associate_id) || sizeof($request->associate_id) == 0)
            return response()->json(['idcard'=>'<div class="alert alert-danger">Please Select Associate ID</div>', 'printbutton'=>'']);

        // dd($request->all());
        $employees = [];
        $employees = DB::table('hr_as_basic_info AS b')
            ->select(
                'b.as_id',
                'b.as_location',
                'b.associate_id',
                'b.as_oracle_code',
                'b.as_emp_type_id',
                'b.temp_id',
                'b.as_pic',
                'b.as_gender',
                'b.as_unit_id',
                'u.hr_unit_name',
                'u.hr_unit_name_bn',
                'u.hr_unit_logo',
                'u.hr_unit_authorized_signature',
                'u.hr_unit_address_bn',
                'u.hr_unit_address',
                'u.hr_unit_telephone',
                'u.hr_unit_email',
                'u.hr_unit_emergency_contract',
                'b.as_name',
                'b.as_contact',
                'b.as_level',
                'bn.*',
                'b.as_doj',
                'd.hr_department_name',
                'd.hr_department_name_bn',
                'hl.hr_line_name',
                'hl.hr_line_name_bn',
                'dg.hr_designation_name',
                'dg.hr_designation_name_bn',
                'hg.grade_name',
                's.hr_section_name_bn',
                's.hr_section_name',
                'm.med_blood_group',
                'ad.emp_adv_info_per_upz',
                'ad.emp_adv_info_per_dist',
                'ad.emp_adv_info_nid',
                'ad.emp_adv_info_emg_con_num'
            )
            ->leftJoin('hr_employee_bengali AS bn','bn.hr_bn_associate_id', 'b.associate_id')
            ->leftJoin('hr_as_adv_info AS ad','ad.emp_adv_info_as_id', 'b.associate_id')
            ->leftJoin('hr_unit AS u','u.hr_unit_id', 'b.as_unit_id')
            ->leftJoin('hr_department AS d','d.hr_department_id', 'b.as_department_id')
            ->leftJoin('hr_designation AS dg','dg.hr_designation_id', 'b.as_designation_id')
            ->leftJoin('hr_grade AS hg','dg.grade_id', 'hg.id')
            ->leftJoin('hr_section AS s','s.hr_section_id', 'b.as_section_id')
            ->leftJoin('hr_line AS hl','hl.hr_line_id', 'b.as_line_id')
            ->leftJoin('hr_med_info AS m','m.med_as_id', 'b.associate_id')
            ->whereIn('b.as_unit_id', auth()->user()->unit_permissions())
            ->whereIn('b.as_location', auth()->user()->location_permissions())
            ->whereIn('b.associate_id', $request->associate_id)
            ->get();

        $type = $request->type??'en';
        $districts = DB::table('hr_dist')->pluck('dis_name_bn','dis_id');
        $upzillas = DB::table('hr_upazilla')->pluck('upa_name_bn','upa_id');
        // dd($employees);
        $data['idcard'] = view('hr.common.idcard_view', compact('employees','type','districts','upzillas', 'input'))->render();
       
        
        $data['printbutton'] = "";
        if (strlen($data['idcard'])>1)
        {
            $data['printbutton'] .= "<button onclick=\"printDiv('idCardPrint')\" type=\"button\" class=\"btn btn-success btn-xs\"><i class=\"fa fa-print\"></i> Print</button>";
        }

        return response()->json($data);
    }

    /*
    *--------------------------------------------------------
    * EMPLOYEE HIERARCHY
    *--------------------------------------------------------
    */
    public function hierarchy()
    {
        //ACL::check(["permission" => "hr_recruitment_employer_list"]);
        #-----------------------------------------------------------#
        $employeeTypes = EmpType::where('hr_emp_type_status', '1')
            ->distinct()
            ->orderBy('hr_emp_type_name', 'ASC')
            ->pluck('hr_emp_type_name');

        return view('hr.recruitment.employee_hierarchy', compact(
            'employeeTypes'
        ));
    }

    public function getHierarchy()
    {

        $data = DB::table('hr_as_basic_info AS b')
            ->select(
                'e.hr_emp_type_name',
                'b.as_name',
                'b.associate_id',
                'u.hr_unit_name',
                'd.hr_department_name',
                'dg.hr_designation_name'
            )
            ->leftJoin('hr_emp_type AS e', 'e.emp_type_id', '=', 'b.as_emp_type_id')
            ->leftJoin('hr_unit AS u','u.hr_unit_id', 'b.as_unit_id')
            ->leftJoin('hr_department AS d','d.hr_department_id', 'b.as_department_id')
            ->leftJoin('hr_designation AS dg','dg.hr_designation_id', 'b.as_designation_id')
            ->whereIn('b.as_unit_id', auth()->user()->unit_permissions())
            ->orderBy("dg.hr_designation_position", "DESC")
            ->orderBy("b.as_id", "DESC")
            ->orderBy("e.emp_type_id", "ASC")
            ->get();


        return Datatables::of($data)
            ->editColumn('name', function($data){
                return "$data->as_name <br/> ($data->associate_id)";
            })
            ->rawColumns(["name"])
            ->make(true);
    }

    public function statusUpdate(Request $request)
    {
        $input = $request->all();
        // return $input;
        try {
            $employee = Employee::getEmployeeAssociateIdWise($input['associate_id']);
            if($employee != null){
                Employee::where('as_id', $employee->as_id)
                ->update([
                    'as_status'      => $input['as_status'],
                    'as_status_date' => $input['as_status_date'],
                    'as_remarks'     => $input['as_remarks']
                ]);
            }
            toastr()->success('Successful Status Updated');
            return back();
        } catch (\Exception $e) {
            $bug = $e->getMessage();
            toastr()->error($bug);
            return $bug;
        }
    }

    public function getAssociateBy(Request $request)
    {   
        // dd($request->all());exit;
        $employees = Employee::where(function($query) use ($request){
            if ($request->unit != null)
            {
                $query->where('as_unit_id', $request->unit);
            }
            if ($request->otnonot != null)
            {
                $query->where('as_ot', $request->otnonot);
            }
            if ($request->area != null)
            {
                $query->where('as_area_id', $request->area);
            }
            if ($request->department != null)
            {
                $query->where('as_department_id', $request->department);
            }
            if ($request->area != null)
            {
                $query->where('as_area_id', $request->area);
            }
            if ($request->department != null)
            {
                $query->where('as_department_id', $request->department);
            }
            if ($request->section != null)
            {
                $query->where('as_section_id', $request->section);
            }
            if ($request->subsection != null)
            {
                $query->where('as_subsection_id', $request->subsection);
            }
            if ($request->line_id != null)
            {
                $query->where('as_line_id', $request->line_id);
            }
            if ($request->shift_id != null)
            {
                $query->where('as_shift_id', $request->shift_id);
            }
            $query->where("as_status", 1);
        })
        ->whereIn('as_unit_id', auth()->user()->unit_permissions())
        ->get();

        // show user id
        $data['filter'] = "<input type=\"text\" id=\"AssociateSearch\" placeholder=\"Search an Associate\" autocomplete=\"off\" class=\"form-control\"/>";
        $data['result'] = "";
        $data['total'] = count($employees);
        foreach($employees as $employee)
        {
            $image = ($employee->as_pic == null?'/assets/images/avatars/profile-pic.jpg': $employee->as_pic);
            $data['result'].= "<tr class='add'>
                        <td><input type='checkbox' value='$employee->associate_id' name='assigned[$employee->as_id]'/></td><td><span class=\"lbl\"> <img src='".emp_profile_picture($employee)."' class='small-image min-img-file'> </span></td><td><span class=\"lbl\"> $employee->associate_id</span></td>
                        <td>$employee->as_oracle_code </td>
                        <td>$employee->as_name </td></tr>";
        }

        return $data;
    }
}
