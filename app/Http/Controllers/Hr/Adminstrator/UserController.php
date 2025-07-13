<?php

namespace App\Http\Controllers\Hr\Adminstrator;

use App\Events\FlushUsersRoleCache;
use App\Models\Hr\Department;
use App\Models\Hr\Section;
use App\Models\PmsModels\Accounts\CostCentre;
use App\Models\PmsModels\Warehouses;
use App\User;
use App\Models\Hr\Unit;
use App\Models\Employee;
use App\Models\Hr\Location;
use App\Models\Merch\Buyer;
use App\UserPriority;
use Illuminate\Http\Request;
use Spatie\Permission\Models\Role;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Cache;
use DB,DataTables,Hash,Validator,Auth,Excel;
use Spatie\Permission\Models\Permission;
use App\Imports\HR\addPermissionImport;
use App\Services\Common\CommonService;
use App\Http\Resources\QueryBuilderBaseDataTableCollection;

class UserController extends Controller
{
    protected $commService;

    public function __construct(CommonService $commService)
    {
        $this->commService = $commService;
    }
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        return view('hr.adminstrator.users');
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $roles = Role::get()->pluck('name', 'name');
        $units = Unit::get();
        $locations = Location::where('hr_location_status', 1)->get();
        $buyers = DB::table('mr_buyer')->get();
        $departments = Department::query()->pluck('hr_department_name', 'hr_department_id');
        $warehouses = Warehouses::query()->pluck('name', 'id');
        $cost_center = CostCentre::query()->pluck('name', 'id');
        return view('hr.adminstrator.add-user', compact('roles', 'units', 'locations','buyers', 'departments', 'warehouses', 'cost_center'));
    }

    public function departmentSections()
    {
        return Section::query()
            ->with('department')
            ->whereIn('hr_section_department_id', \request()->get('departments'))
            ->get(['hr_section_name', 'hr_section_department_id', 'hr_section_id']);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(),[
            'name'     => 'required|string|max:255',
            'associate_id' => 'sometimes|unique:users,associate_id',
            'email'    => 'required|string|email|max:255|unique:users,email',
            'role'    => 'required',
            'team'    => 'required|array',
            'team_lead' => 'required'
        ]);

        $input = $request->all();
        // dd($request->all());
        DB::beginTransaction();
        try {
            $input['unit_permissions'] = $request->input("unit_permissions") ? implode(",", $request->input("unit_permissions")) : '';
            $input['location_permission'] = $request->input("location_permission") ? implode(",", $request->input("location_permission")) : '';
            $input['buyer_permissions'] = null;
            if($request->input("buyer_permissions")){
                $input['buyer_permissions'] = implode(",", $request->input("buyer_permissions"));

            }
            $input['created_by'] = auth()->user()->id;
            $input['cost_centre_id'] = $request->cost_center;
            $input['iou_limit'] = $request->iou_limit;

            $user = User::create($input);
            if($request->has('team_data') && count($request->team_data) > 0)
            {
                $teams = [];
                foreach ($request->team_data as $key => $value) {
                    if(!empty($value['team_id']) && !empty($value['team_lead']))
                    {
                        $teams[$value['team_id']] = ['team_lead' => $value['team_lead']];
                    }

                }
                $user->user_team()->sync($teams);
            }
            // roles assign
            /*$roles = $request->input('role') ? [$request->input('role')] : [];*/
            $roles = $request->has('role') ? $request->input('role') : [];
            $user->assignRole($roles);
            if(!empty($request->warehouses)){
                $user->relUsersWarehouse()->sync($request->warehouses);
            }

            if(isset($request->unit_permissions[0])){
                foreach($request->unit_permissions as $key => $hr_unit_id){
                    if(isset($request->sections[0])){
                        foreach($request->sections as $key => $hr_section_id){
                            UserPriority::create([
                                'user_id' => $user->id,
                                'hr_unit_id' => $hr_unit_id,
                                'hr_department_id' => Section::find($hr_section_id)->hr_section_department_id,
                                'hr_section_id' => $hr_section_id,
                            ]);
                        }
                    }
                }
            }

            Cache::forget('team_permission');
            DB::commit();
            toastr()->success('User created successfully');
            return redirect('hr/adminstrator/user/edit/'.$user->id);
        } catch (\Exception $e) {
            DB::rollback();
            toastr()->error($e->getMessage());
            return back();
        }
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function profile()
    {
        $associate_id = $request->associate_id;
        if ($associate_id)
        {
            $info = get_employee_by_id($associate_id);
            // $info = Employee::where('associate_id', $associate_id)->first();
            $per_complete = get_complete_user_info($associate_id);

            if(empty($info)) abort(404, "$associate_id not found!");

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
            ->where("hr_la_as_id", $associate_id)
            ->get();

            $month  = date('m');
            $year   = date('Y');
            $day    = date('d');
            $day    = (int)$day;

            $shiftRoaster = ShiftRoaster::where([
                'shift_roaster_associate_id' => $associate_id,
                'shift_roaster_year' => (int)$year,
                'shift_roaster_month' => (int)$month
            ])->first();

            $roasterShift = null;
            if($shiftRoaster) {
                $roasterShift = 'day_'.$day;
                $roasterShift = $shiftRoaster->$roasterShift;
            }

            //get todays status

            $tableName = get_att_table($info->hr_unit_id).' AS a';
            $daystart= date('Y-m-d')." 00:00:00";
            $dayend= date('Y-m-d')." 23:59:59";
            $status=[];
            $attend = DB::table($tableName)->where('as_id',$info->as_id)
                          ->whereBetween('in_time',[$daystart,$dayend])
                          ->leftJoin("hr_shift AS s", "a.hr_shift_code", "=", "s.hr_shift_code")
                          ->first();


            if($attend != null){
                $status=[
                    'status'=> 1,
                    'in_time' => $attend->in_time,
                ];
            }else{
                $leave = DB::table('hr_leave')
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

            //return $status;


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
                ->where("leave_ass_id", $associate_id)
                ->groupBy('year')
                ->orderBy('year', 'DESC')
                ->get();



            //Earned Leave Calculation

            $earnedLeaves = get_earned_leave($leaves,$info->as_id,$info->associate_id,$info->as_unit_id);

            //dd($leavesForEarned);


            //dd($earnedLeaves);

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
            ->where("b.associate_id", "=", $associate_id)
            ->first();
            //earned leave


            $records = DB::table('hr_dis_rec AS r')
                ->select(
                    'r.*',
                    DB::raw("CONCAT_WS(' to ', r.dis_re_doe_from, r.dis_re_doe_to) AS date_of_execution"),
                    'i.hr_griv_issue_name',
                    's.hr_griv_steps_name'
                )
                ->leftJoin('hr_grievance_issue AS i', 'i.hr_griv_issue_id', '=', 'r.dis_re_issue_id')
                ->leftJoin('hr_grievance_steps AS s', 's.hr_griv_steps_id', '=', 'r.dis_re_issue_id')
                ->where('r.dis_re_offender_id', $associate_id)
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
                ->where('p.associate_id', $associate_id)
                ->orderBy('p.effective_date', "DESC")
                ->get();

            $increments = Increment::where('associate_id', $associate_id)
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
                ->where("e.education_as_id", $associate_id)
                ->get();


            //check current station
            $station= DB::table('hr_station AS s')
                        ->where('s.associate_id', $associate_id)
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

            $getSalaryList      = HrMonthlySalary::where('as_id', $associate_id)
                                ->where('year',2019)
                                ->get();
            $getEmployee        = Employee::getEmployeeAssociateIdWise($associate_id);
            $title              = 'Unit : '.($getEmployee->unit != null?$getEmployee->unit['hr_unit_name_bn']:'').' - Location : '.($getEmployee->location != null?$getEmployee->location['hr_unit_name_bn']:'');
            $pageHead['current_date']   = date('d-m-Y');
            $pageHead['current_time']   = date('H:i');
            $pageHead['pay_date']       = '';
            $pageHead['unit_name']      = $getEmployee->unit['hr_unit_name_bn'];
            $pageHead['for_date']       = 'Jan, '.date('Y').' - '.date('M, Y');
            $pageHead['floor_name']     = ($getEmployee->floor != null?$getEmployee->floor['hr_floor_name_bn']:'');

            $pageHead = (object) $pageHead;
            return view('hr.recruitment.employee', compact(
                'info',
                'loans',
                'leaves',
                'earnedLeaves',
                'records',
                'promotions',
                'increments',
                'educations',
                "station",
                'getSalaryList',
                'title',
                'pageHead',
                'status',
                'per_complete',
                'getEmployee',
                'roasterShift'
            ));
        }
        else
        {
            abort(404);
        }
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $user = User::with('employee','user_team', 'priorities')->findOrFail($id);
        $roles = Role::get()->pluck('name', 'name');
        $units = Unit::get();
        $gsl_units = DB::table('mbm_os.os_units')->select('id','shortcode as unit_name','address')->get()->keyBy('id');

        // dd($gsl_units);

        $buyers = DB::table('mr_buyer')->get();

        // dd($buyers);
        if(auth()->user()->hasRole('Super Admin'))
        {
            $teams = DB::table('mr_teams')->pluck('team_name','id');
        }else{
            $teams = DB::table('mr_teams')->whereIn('id',explode(',',$user->buyer_permissions))->pluck('team_name','id');
        }
        $locations = Location::where('hr_location_status', 1)->get();
        /*$role = $user->roles()->first()->name??'';*/
        $role = $user->roles()->pluck('name')??'';
        $departments = Department::query()->pluck('hr_department_name', 'hr_department_id');
        $warehouses = Warehouses::query()->pluck('name', 'id');
        $cost_center = CostCentre::query()->pluck('name', 'id');

        $user_assign_departments = $user->priorities->pluck('hr_department_id') ?? [];

        $user_sections = Section::query()->whereIn('hr_section_department_id', $user->priorities->pluck('hr_department_id'))->pluck('hr_section_name', 'hr_section_id') ?? [];
        $user_assign_sections = $user->priorities->pluck('hr_section_id') ?? [];

        $user_assign_warehouse = $user->relUsersWarehouse->pluck('id');

        return view('hr.adminstrator.edit-user', compact('user','roles', 'units','gsl_units','role','locations','buyers','teams',
            'departments', 'warehouses', 'cost_center', 'user_assign_departments', 'user_sections', 'user_assign_sections', 'user_assign_warehouse'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        try{
            // dd($request->all());

            $input = $request->all();
            $user = User::with('user_team')->findOrFail($id);
            if(isset($request->name)){
                $input['name'] = $request->name;
            }
            if(isset($request->unit_permissions)){
                $input['unit_permissions'] = $request->unit_permissions?(implode(",", $request->unit_permissions)):null;
            }
            if(isset($request->location_permission)){
                $input['location_permission'] = $request->location_permission?(implode(",", $request->location_permission)):null;
            }
            if(isset($request->gsl_unit_permissions)){
                $input['gsl_unit_permissions'] = $request->gsl_unit_permissions?(implode(",", $request->gsl_unit_permissions)):null;
            }
            if(isset($request->buyer_permissions)){
                $input['buyer_permissions'] = $request->buyer_permissions?(implode(",", $request->buyer_permissions)):null;
            }
            // dd($input['buyer_permissions']);
            // change password
            if(isset($request->password)){
                $input['password'] = Hash::make($request->password);
            }
            if (isset($request->cost_center)){
                $input['cost_centre_id'] = $request->cost_center;
            }
            if (isset($request->iou_limit)){
                $input['iou_limit'] = $request->iou_limit;
            }

            $user->update($input);

            if(isset($request->role)){
                /*$roles = $request->input('role') ? [$request->input('role')] : [];*/
                $roles = $request->has('role') ? $request->input('role') : [];
                $user->syncRoles($roles);
                
                flush_user_roles($user);
                flush_user_permissions($user);
            }

            if($request->has('team_data') && count($request->team_data) > 0)
            {
                $teams = [];
                foreach ($request->team_data as $key => $value) {
                    if(!empty($value['team_id']) && !empty($value['team_lead']))
                    {
                        $teams[$value['team_id']] = ['team_lead' => $value['team_lead']];
                    }

                }
                $user->user_team()->sync($teams);
            }
            if(isset($request->reporting_to) && $request->reporting_to != ''){
                Employee::where('associate_id', $request->associate_id)->update(['reporting_to' => $request->reporting_to]);
            }

            if(!empty($request->warehouses)){
                $user->relUsersWarehouse()->sync($request->warehouses);
            }

            if (isset($request->sections[0]) || isset($request->departments[0])){
                $this->updateUserPriority($user, $request);
            }

            toastr()->success('User information updated successfully.');
            return redirect()->back();
        }catch( \Exception $e){
            toastr()->error($e->getMessage());
            return redirect()->back();
        }
    }

    public function updateUserPriority($user, $request)
    {
        $getUser = User::findOrFail($user->id);
        $units = explode(",",$getUser->unit_permissions);
        UserPriority::where('user_id', $user->id)->delete();
        foreach($units as $key => $hr_unit_id){
            if(isset($request->sections[0])){
                foreach($request->sections as $key => $hr_section_id){
                    UserPriority::create([
                        'user_id' => $user->id,
                        'hr_unit_id' => $hr_unit_id,
                        'hr_department_id' => Section::find($hr_section_id)->hr_section_department_id,
                        'hr_section_id' => $hr_section_id,
                    ]);
                }
            }
        }
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $user = User::findOrFail($id);

        if ($user->delete()){
            return redirect()->back()
                ->with("success", "Delete Successful!");
        }else{
            return redirect()->back()
                    ->with("error", "Please try again.");

        }
    }


    public function getUserList()
    {
        $data = User::with(['roles'])->where(function($q) {
                    if (auth()->user()->associate_id != 9999999999)
                    {
                        $q->whereNotIn("users.associate_id", [9999999999]);
                    }
                })
                ->get();
        return DataTables::of($data)
            ->addColumn('roles', function ($data) {
                $roles = "";
                foreach ($data->roles as $role):
                    $roles .= "<span class=\"label label-info\">".collect($role)['name']."</span> ";
                endforeach;
                return $roles;
            })
            ->addColumn('action', function ($data) {
                return "<a href=".url('hr/adminstrator/user/edit/'.$data->id)." class=\"btn btn-xs btn-primary\" data-toggle=\"tooltip\" title=\"Edit\">
                    <i class=\"fa fa-pencil\"></i>
                </a>
                <a href=".url('hr/adminstrator/user/delete/'.$data->id)." onclick=\"return confirm('Are you sure?');\" class=\"btn btn-xs btn-danger\" data-toggle=\"tooltip\" title=\"Trash\" style=\"padding-right: 6px;\">
                    <i class=\"fa fa-trash\"></i>
                </a>";

            })
            ->rawColumns(['serial_no', 'roles','action'])
            ->make(true);
    }

    public function permissionAssign(Request $request)
    {
        $permissions = Permission::orderBy('groups','ASC')->get();
        $permissions = $permissions->groupBy(['module','groups']);

        return view('hr.adminstrator.assign-permission', compact('permissions'));
    }


    public function password(Request $request)
    {
        return view('user.change-password');
    }


    public function changePassword(Request $request)
    {
        $validator = Validator::make($request->all(),[
            'password' => 'required|string|min:6|confirmed'
        ]);

        if ($validator->fails())
        {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }
        else
        {
            $user = User::findOrFail(auth()->id());
            $user->update(['password'=>Hash::make($request->password)]);
            Auth::guard()->login($user);

            return redirect()->back()
                ->with('success', 'Your password have been changed')
                ->withInput();
        }
    }

    public function userPassword($id, Request $request)
    {
        $validator = Validator::make($request->all(),[
            'password' => 'required|string|min:6|confirmed'
        ]);

        if ($validator->fails())
        {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }
        else
        {
            $user = User::findOrFail($id);
            $user->update(['password'=>Hash::make($request->password)]);

            return redirect()->back()
                ->with('success', 'users password have been changed')
                ->withInput();
        }
    }


    public function getPermission(Request $request)
    {
        $permissions = Permission::orderBy('groups','ASC')->get();
        $permissions = $permissions->groupBy(['module','groups']);

        $user = User::where('associate_id', $request->id)->firstOrFail();
        // Load permissions only once for this user to prevent repeated DB hits
        $allPermissions = Permission::orderBy('groups', 'ASC')->get()->groupBy(['module','groups']);

        // Eager-load user's permissions to avoid repeated checks
        $userPermissions = $user->getAllPermissions()->pluck('name')->toArray();
        $directPermissions = $user->permissions->pluck('name')->toArray();

        return view('hr.adminstrator.get-permission', compact('user','permissions', 'allPermissions', 'userPermissions', 'directPermissions'))->render();
    }

    public function syncPermission(Request $request)
    {
        $user = User::where('associate_id', $request->id)->first();

        $suffix = '';

        if($request->type == 'revoke') {
            $user->revokePermissionTo($request->permission);
            log_file_write("Permission ".$request->permission." revoked from ".$request->id, '');

            $suffix = ' revoked from';

        } else if($request->type == 'assign') {
            $user->givePermissionTo($request->permission);
            log_file_write("Permission ".$request->permission." assigned to ".$request->id, '');

            $suffix = ' assigned to';
        }

        // call flush user permission
        flush_user_permissions($user);

        return '"'.$request->permission . '"' . $suffix;
    }


    public function employeeSearch(Request $request)
    {
        $data = [];
        if($request->has('keyword')){
            $search = $request->keyword;
            $data = Employee::select("associate_id", DB::raw('CONCAT_WS(" - ", associate_id, as_name) AS user_name'), 'as_designation_id')
                ->whereIn('as_unit_id', auth()->user()->unit_permissions())
                ->whereIn('as_location', auth()->user()->location_permissions())
                // ->whereIn('as_status', [1,6])
                ->where(function($q) use($search) {
                    $q->where("associate_id", "LIKE" , "%{$search}%");
                    $q->orWhere("as_name", "LIKE" , "%{$search}%");
                    $q->orWhere("as_oracle_code", "LIKE" , "%{$search}%");
                })
                ->take(10)
                ->get();
            // if(count($data) > 0){
            //     $data = $this->employeeHierarchy($data);
            // }
        }

        return response()->json($data);
    }

    public function allEmployeeSearch(Request $request)
    {
        $data = [];
        if($request->has('keyword')){
            $search = $request->keyword;
            $data = Employee::select("associate_id", DB::raw('CONCAT_WS(" - ", associate_id, as_name) AS user_name'))
                ->whereIn('as_unit_id', auth()->user()->unit_permissions())
                ->whereIn('as_location', auth()->user()->location_permissions())
                // ->whereIn('as_status', [1,6])
                ->where(function($q) use($search) {
                    $q->where("associate_id", "LIKE" , "%{$search}%");
                    $q->orWhere("as_name", "LIKE" , "%{$search}%");
                    $q->orWhere("as_oracle_code", "LIKE" , "%{$search}%");
                })
                ->take(10)
                ->get();
        }

        return response()->json($data);
    }

    public function femaleSearch(Request $request)
    {
        $data = [];
        if($request->has('keyword')){
            $search = $request->keyword;
            $data = Employee::select("associate_id", DB::raw('CONCAT_WS(" - ", associate_id, as_name) AS user_name'))
                ->where('as_gender', 'Female')
                ->whereIn('as_status', [1,6])
                ->whereIn('as_unit_id', auth()->user()->unit_permissions())
                ->whereIn('as_location', auth()->user()->location_permissions())
                ->where(function($q) use($search) {
                    $q->where("associate_id", "LIKE" , "%{$search}%");
                    $q->orWhere("as_name", "LIKE" , "%{$search}%");
                    $q->orWhere("as_oracle_code", "LIKE" , "%{$search}%");
                })
                ->take(10)
                ->get();
        }

        return response()->json($data);
    }


    public function userSearch(Request $request)
    {
        $data = [];
        if($request->has('keyword')){
            $search = $request->keyword;
            $data = User::select("associate_id", DB::raw('CONCAT_WS(" - ", associate_id, name) AS user_name'))
                ->where(function($q) use($search) {
                    $q->where("associate_id", "LIKE" , "%{$search}%");
                    $q->orWhere("name", "LIKE" , "%{$search}%");
                })
                ->take(10)
                ->get();
        }

        return response()->json($data);
    }

    public function employeeHierarchy($data)
    {
        $getGrade = designation_grade_by_id();
        $designation = designation_by_id();

        $employees = collect($data)->map(function($q) use ($getGrade, $designation) {
            $designationGrade = $designation[$q->as_designation_id]['grade_id']??'';
            if($designationGrade == ''){
                $gradeSequence = 0;
                $gradeName = $designation[$q->as_designation_id]['hr_designation_grade']??'';
            }else{
                $gradeSequence = $getGrade[$designationGrade]->grade_sequence??0;
                $gradeName = $getGrade[$designationGrade]->grade_name??'';
            }

            $q->grade_sequence = $gradeSequence;
            $q->grade_name = $gradeName;
            return $q;
        })->all();

        return collect($employees)->sortByDesc(function ($d) {
            return $d->grade_sequence;
        })->toArray();
    }

        public function addPermissionList(Request $request)
        {
            //$data['permissions'] = Permission::orderBy('module','asc')->get();
            $data['permissions'] = [];
            $data['module'] = Permission::groupBy('module')->get();

            return view('hr.adminstrator.add-permission', compact('data'));
        }
        public function excelDataUpload(Request $request)
        {

            $data['status'] = false;
            DB::beginTransaction();
            try {
                $getId = array();
                if ($request->hasFile('excelDataFile')) {
                    $extension =pathinfo($request->file("excelDataFile")->getClientOriginalName(), PATHINFO_EXTENSION);
                    if($extension!='xlsx' && $extension!='xls')
                    {
                        $data["message"] = "Only .xls or .xlsx file supported!";
                        return $data;
                    }

                }


                if ($extension=='xlsx' || $extension=='xls')
                {

                    $TC = Excel::toArray(new addPermissionImport, request()->file('excelDataFile'));

                        foreach ($TC[0] as $x =>$getData) {
                            if(DB::table('permissions')->where('name',$getData[0])->where('module',$getData[1])->where('groups',$getData[2])->exists())
                            {
                                $data["message"] = "This record already used!";
                                continue;
                            }
                            elseif($x==0)
                            {
                            continue;
                            }
                            else{
                                $permission= new Permission();
                                $permission->name = trim($getData[0]);
                                $permission->module = trim($getData[1]);
                                $permission->groups = trim($getData[2]);
                                $permission->created_at = date('Y-m-d H:i:s');
                                $permission->save();
                                $getId[] = $permission->id;

                            }
                            }
                            }
                    else
                    {
                        $data["message"] = "File not Found!";
                        return $data;
                    }
                    $data["id"]= $getId;
                    $data["value"] = Permission::whereIn('id',$getId)
                    ->get();
                    $data['status'] = true;
                    $data["message"] = "Excel upload successfully.";
                    DB::commit();
                } catch (\Exception $e) {
                    DB::rollback();
                    $data["message"] = $e->getMessage();
                    return response($data);
                }
                return response()->json($data);

        }

        public function addPermission(Request $request)
        {
            //

                $data['status'] = false;

                $validator = Validator::make($request->all(), [
                    "name" => "required",
                    "module" => "required",
                ]);

                if ($validator->fails()) {
                    foreach ($validator->errors()->all() as $message) {
                        $data["message"][] = $message;
                    }
                    return $data;
                }



                DB::beginTransaction();
                try {

                    foreach($request->groupList as $x => $val)
                    {
                        if(DB::table('permissions')->where([['name',$request->name],['module',$request->module],['groups',$val['groups']]])->exists())
                        {
                            $data["message"] = "This record already used!";
                            return $data;
                        }
                        else{
                            $validator = Validator::make($val,[
                                "groups" => 'required'
                            ]);

                            if ($validator->fails()) {
                                foreach ($validator->errors()->all() as $message) {
                                    $data["message"][] = $message;
                                }
                                return $data;
                            }
                        }
                        $permission = new Permission();
                        $permission->name = $request->name;
                        $permission->module = $request->module;
                        $permission->groups = $val['groups'];
                        $permission->created_at = date('Y-m-d H:i:s');
                        $permission->save();

                      }


                    $data['status'] = true;
                    $data['message'] = 'Data Saved Successfully';

                    DB::commit();
                } catch (\Throwable $th) {
                    DB::rollback();
                    $data['message'] = $th->getMessage();
                }
                return response()->json($data);
        }

        public function updatePermission(Request $request, $id)
        {
              //
              $input = $request->all();
              $data['status'] = false;

              $validator = Validator::make($request->all(), [
                "name" => "required",
                "module" => "required",
                "groups" => "required"

              ]);

              if ($validator->fails()) {
                  foreach ($validator->errors()->all() as $message) {
                      $data["message"][] = $message;
                  }
                  return $data;
              }
              else{
                  if(DB::table('permissions')->where([['name',$request->name],['module',$request->module],['groups',$request->groups],['id','<>',$request->id]])->exists())
                  {
                      $data["message"] = "This record already used!";
                      return $data;
                  }
              }


              DB::beginTransaction();
              try {

                  $permission = Permission::find($id);
                  $permission->update(collect($request->all())->except(['id','index'])->merge([
                      'updated_by'=>auth()->user()->id
                  ])->all());

                  $data['status'] = true;
                  $data['message'] = 'Data Update Successfully';

                  $data["value"] = Permission::select('id','name','guard_name','module','groups')->where('id',$id)->first();
                  DB::commit();
              } catch (\Throwable $th) {
                  DB::rollback();
                  $data['message'] = $th->getMessage();
              }


              return response()->json($data);
        }

        public function list(Request $request)
        {

            $query = Permission::select('id','name','guard_name','module','groups')
            ->when($request->filled('search'), function ($q) use ($request) {
                $q->where(function ($o) use ($request) {
                    $o->where('name', 'like', "%{$request->search}%")
                    ->orWhere('guard_name', 'like', "%{$request->search}%")
                    ->orWhere('module', 'like', "%{$request->search}%")
                    ->orWhere('groups', 'like', "%{$request->search}%");
                });
            })
            ->when($request->filled('orderBy') && $request->filled('orderDir'), function ($q) use ($request) {
                $q->orderBy($request->get('orderBy'), $request->get('orderDir'));
            })
            ->when(!$request->filled('orderBy') && !$request->filled('orderDir'), function ($q) use ($request) {
                $q->orderByDesc('id');
            });

            if ($request->per_page == 'All' && $query->count() > 0) {
                $per_page = $query->count();
            } else if ($request->per_page == 'All' && $query->count() == 0) {
                $per_page = 1;
            } else {
                $per_page = $request->per_page;
            }

            $query = $query->paginate($per_page);

            return new QueryBuilderBaseDataTableCollection($query);
        }
}
