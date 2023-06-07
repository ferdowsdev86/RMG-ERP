<?php

namespace App\Http\Controllers\Pms;

use App\User;
use Illuminate\Http\Request;

use App\Http\Controllers\Controller;
use Illuminate\Validation\Rule;
use Spatie\Permission\Models\Role;
use App\Models\PmsModels\Warehouses;
use App\Models\Hr\Department;
use App\Models\Hr\Section;
use App\Models\Hr\Designation;
use App\Models\Hr\Unit;
use App\Models\Employee;
use DB,Hash,Validator,Image, DataTables;
use \App\Models\Hr\Location;
use \App\Models\PmsModels\Accounts\CostCentre;

use Spatie\Permission\Models\Permission;
use App\PMSModelHasPermission;
use App\UserPriority;

class UserController extends Controller
{
    public function headerColumns($deleted = false)
    {
        $array = array(
            ['SL', 'SL'],
            ['name', 'name'],
            ['email', 'email'],
            ['designation', 'designation'],
            ['associate_id', 'associate_id', '', 'width: 8% !important'],
            ['unit', 'unit'],
            ['department', 'department'],
            ['section', 'section'],
            ['location', 'location'],
            ['cost_centre', 'cost_centre', '', 'width: 10% !important'],
            ['role', 'role'],
            // ['assigned_units', 'assigned_units'],
            // ['assigned_departments', 'assigned_departments'],
            ['created_at', 'created_at', 'text-center', 'width: 8% !important']
        );

        if($deleted){
            array_push($array, ['deleted_at', 'deleted_at', 'text-center', 'width: 8% !important']);
        }

        array_push($array, ['actions', 'actions', 'text-center', 'width: 10% !important']);

        return $array;
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
    */
    public function index(Request $request)
    {
        if(request()->has('update-user-priorities')){
            $users = User::all();
            foreach($users as $key => $user){
                if(isset($user->employee->as_unit_id) && isset($user->employee->as_department_id) && isset($user->employee->as_section_id) && $user->employee->as_unit_id > 0 && $user->employee->as_department_id > 0 && $user->employee->as_section_id > 0){
                    UserPriority::updateOrCreate([
                        'user_id' => $user->id,
                        'hr_unit_id' => $user->employee->as_unit_id,
                        'hr_department_id' => $user->employee->as_department_id,
                    ],[
                        'hr_section_id' => $user->employee->as_section_id,
                    ]);
                }
            }
        }
        $usersList = User::with(['employee','employee.department','employee.designation','employee.unit','employee.section','costCentre','roles','employee.location'])->when(!datatableOrdering(), function($query){
                return $query->orderby('id', 'desc');
            });

        try {
            if (request()->ajax()) {
                return Datatables::of($usersList)
                    ->addIndexColumn()
                    ->addColumn('designation', function($user){
                        return isset($user->employee->designation->hr_designation_name) ? $user->employee->designation->hr_designation_name  : '';
                    })
                    ->filterColumn('designation', function ($query, $keyword) {
                        return $query->whereHas('employee.designation', function ($query) use($keyword) {
                            $query->where('hr_designation_name', 'LIKE', '%'.$keyword.'%');
                        });
                    })
                    ->addColumn('unit', function($user){
                        return isset($user->employee->unit->hr_unit_name) ? $user->employee->unit->hr_unit_name : '';
                    })
                    ->filterColumn('unit', function ($query, $keyword) {
                        return $query->whereHas('employee.unit', function ($query) use($keyword) {
                            $query->where('hr_unit_name', 'LIKE', '%'.$keyword.'%');
                        });
                    })
                    ->addColumn('department', function($user){
                        return isset($user->employee->department->hr_department_name) ? $user->employee->department->hr_department_name : '';
                    })
                    ->filterColumn('department', function ($query, $keyword) {
                        return $query->whereHas('employee.department', function ($query) use($keyword) {
                            $query->where('hr_department_name', 'LIKE', '%'.$keyword.'%');
                        });
                    })
                    ->addColumn('section', function($user){
                        return isset($user->employee->section->hr_section_name) ? $user->employee->section->hr_section_name : '';
                    })
                    ->filterColumn('section', function ($query, $keyword) {
                        return $query->whereHas('employee.section', function ($query) use($keyword) {
                            $query->where('hr_section_name', 'LIKE', '%'.$keyword.'%');
                        });
                    })
                    ->addColumn('location', function($user){
                        return isset($user->employee->location->hr_location_name) ? $user->employee->location->hr_location_name : '';
                    })
                    ->filterColumn('location', function ($query, $keyword) {
                        return $query->whereHas('employee.location', function ($query) use($keyword) {
                            $query->where('hr_location_name', 'LIKE', '%'.$keyword.'%');
                        });
                    })
                    ->addColumn('cost_centre', function($user){
                        return isset($user->costCentre->name) ? $user->costCentre->name : '';
                    })
                    ->filterColumn('cost_centre', function ($query, $keyword) {
                        return $query->whereHas('costCentre', function ($query) use($keyword) {
                            $query->where('name', 'LIKE', '%'.$keyword.'%');
                        });
                    })
                    ->addColumn('role', function($user){
                        return implode(', ', $user->getRoleNames()->toArray());
                    })
                    ->filterColumn('role', function ($query, $keyword) {
                        return $query->whereHas('roles', function ($query) use($keyword) {
                            $query->where('name', 'LIKE', '%'.$keyword.'%');
                        });
                    })
                    // ->addColumn('assigned_units', function($user){
                    //     return implode(', ', \App\Models\Hr\Unit::whereHas('users', function($query) use($user){
                    //         return $query->where('user_id', $user->id);
                    //     })->pluck('hr_unit_short_name')->toArray());
                    // })
                    // ->addColumn('assigned_departments', function($user){
                    //     return implode(', ', \App\Models\Hr\Department::whereHas('users', function($query) use($user){
                    //         return $query->where('user_id', $user->id);
                    //     })->pluck('hr_department_name')->toArray());
                    // })
                    ->editColumn('created_at', function($user){
                        return date('d-m-Y',strtotime($user->created_at));
                    })
                    ->addColumn('actions', function($user){
                        $actions = '<a href="javascript:void(0)" onclick="return showUserDetails('.$user->id.')" class="btn btn-info btn-xs mb-2"><i class="la la-eye" title="Click to view details"></i></a>
                                    <a href="'.route('pms.admin.users.edit', $user->id).'" class="btn btn-warning btn-xs mb-2"><i class="la la-pencil-square" title="Click to Edit"></i></a>
                                    <a class="btn btn-xs btn-danger mb-2" onclick="deleteFromCRUD($(this))" data-src="'.route('pms.admin.users.destroy', $user->id).'"><i class="la la-trash"></i></a>';

                        return $actions;
                    })
                    ->rawColumns(['actions'])
                    ->make(true);
            }

            return view('pms.backend.pages.users.index', [
                'title' => 'Users',
                'headerColumns' => $this->headerColumns()
            ]);
        }catch (\Throwable $th){
            return $this->backWithError($th->getMessage());
        }
    }

    public function deleted()
    {
        try {

            $usersList = User::with(['employee','employee.department','employee.designation','employee.unit','costCentre','roles','employee.location','employee.section'])->when(!datatableOrdering(), function($query){
                return $query->orderby('id', 'desc');
            })->onlyTrashed();

            if (request()->ajax()) {
                return Datatables::of($usersList)
                    ->addIndexColumn()
                    ->addColumn('designation', function($user){
                        return isset($user->employee->designation->hr_designation_name) ? $user->employee->designation->hr_designation_name  : '';
                    })
                    ->addColumn('unit', function($user){
                        return isset($user->employee->unit->hr_unit_name) ? $user->employee->unit->hr_unit_name : '';
                    })
                    ->addColumn('department', function($user){
                        return isset($user->employee->department->hr_department_name) ? $user->employee->department->hr_department_name : '';
                    })
                    ->addColumn('section', function($user){
                        return isset($user->employee->section->hr_section_name) ? $user->employee->section->hr_section_name : '';
                    })
                    ->filterColumn('section', function ($query, $keyword) {
                        return $query->whereHas('employee.section', function ($query) use($keyword) {
                            $query->where('hr_section_name', 'LIKE', '%'.$keyword.'%');
                        });
                    })
                    ->addColumn('location', function($user){
                        return isset($user->employee->location->hr_location_name) ? $user->employee->location->hr_location_name : '';
                    })
                    ->addColumn('cost_centre', function($user){
                        return isset($user->costCentre->name) ? $user->costCentre->name : '';
                    })
                    ->addColumn('role', function($user){
                        return implode(', ', $user->getRoleNames()->toArray());
                    })
                    ->editColumn('created_at', function($user){
                        return date('d-m-Y',strtotime($user->created_at));
                    })
                    // ->addColumn('assigned_units', function($user){

                    //     return isset($user->units)? $user->units->pluck('employee.unit.hr_unit_short_name')->implode(', '):'';
                    // })
                    ->editColumn('deleted_at', function($user){
                        return date('d-m-Y',strtotime($user->deleted_at));
                    })
                    ->filterColumn('designation', function ($query, $keyword) {
                        return $query->whereHas('employee.designation', function ($query) use($keyword) {
                            $query->where('hr_designation_name', 'LIKE', '%'.$keyword.'%');
                        });
                    })
                    ->filterColumn('unit', function ($query, $keyword) {
                        return $query->whereHas('employee.unit', function ($query) use($keyword) {
                            $query->where('hr_unit_name', 'LIKE', '%'.$keyword.'%');
                        });
                    })
                    ->filterColumn('department', function ($query, $keyword) {
                        return $query->whereHas('employee.department', function ($query) use($keyword) {
                            $query->where('hr_department_name', 'LIKE', '%'.$keyword.'%');
                        });
                    })
                    ->filterColumn('location', function ($query, $keyword) {
                        return $query->whereHas('employee.location', function ($query) use($keyword) {
                            $query->where('hr_location_name', 'LIKE', '%'.$keyword.'%');
                        });
                    })
                    ->filterColumn('cost_centre', function ($query, $keyword) {
                        return $query->whereHas('costCentre', function ($query) use($keyword) {
                            $query->where('name', 'LIKE', '%'.$keyword.'%');
                        });
                    })
                    ->filterColumn('role', function ($query, $keyword) {
                        return $query->whereHas('roles', function ($query) use($keyword) {
                            $query->where('name', 'LIKE', '%'.$keyword.'%');
                        });
                    })
                    ->addColumn('actions', function($user){
                        $actions = '<a class="btn btn-xs btn-success" href="'.url('pms/admin/restore-user/'.$user->id).'"><i class="la la-check"></i>&nbsp;Restore</a>';

                        return $actions;
                    })
                    ->rawColumns(['actions'])
                    ->make(true);
            }

            return view('pms.backend.pages.users.deleted', [
                'title' => 'Deleted Users',
                'headerColumns' => $this->headerColumns(true)
            ]);
        }catch (\Throwable $th){
            return $this->backWithError($th->getMessage());
        }
    }

    public function restore($id)
    {
        try{
            User::onlyTrashed()->where('id', $id)->restore();
            return $this->backWithSuccess('User Restored successfully');
        }catch (\Exception $e){
            DB::rollback();
            return $this->backWithError($e->getMessage());
        }
    }

    public function usersDataLoad(){
        $allData=User::orderBy('users.id','DESC')->select('users.*');

        return DataTables::of($allData)
        ->addIndexColumn()
        ->addColumn('DT_RowIndex','')
        ->addColumn('department',function (User $user){
            return isset($user->employee->department->hr_department_name) ? $user->employee->department->hr_department_name : '';
        })
        ->addColumn('user_role',function (User $user){
            $roles= $user->getRoleNames()->toArray();
            return implode(',',$roles);
        })
        ->addColumn('created_at','<?php $created_at==\'null\'?\'\': "echo date(\'d-m-Y\',strtotime($created_at))"?>')

        ->addColumn('action','
           <!-- delete section -->
           {!! Form::open(array(\'route\'=> [\'pms.admin.users.destroy\',$id],\'method\'=>\'DELETE\',\'class\'=>\'deleteForm\',\'id\'=>"deleteForm$id")) !!}
           {{ Form::hidden(\'id\',$id)}}
           <a href="javascript:void(0)" onclick="return showUserDetails({{$id}})" class="btn btn-info btn-xs mb-2"><i class="la la-eye" title="Click to view details"></i></a>

           <a href="{{route(\'pms.admin.users.edit\',$id)}}" class="btn btn-warning btn-xs mb-2"><i class="la la-pencil-square" title="Click to Edit"></i></a>
           <button type="button" onclick=\'return deleteConfirm("deleteForm{{$id}}");\' class="btn btn-danger btn-xs mb-2">
           <i class="la la-trash"></i></button>
           {!! Form::close() !!}
           ')
        ->rawColumns(['department','user_role','action','created_at'])
        ->toJson();
    }

    /**

     * Show the form for creating a new resource.

     *

     * @return \Illuminate\Http\Response

     */

    public function create(Request $request)
    {

        $title='Create New User';
        $roles = Role::where('name','!=','developer')->orderBy('id','DESC')->pluck('name', 'name')->all();

        $warehouse = Warehouses::pluck('name', 'id')->all();
        $costCentres = CostCentre::all();

        $departments = Department::all();
        $sections = Section::all();
        $designations = [''=>'Select One']+Designation::pluck('hr_designation_name','hr_designation_id')->all();
        $units = Unit::all();
        $locations = [''=>'Select One']+Location::pluck('hr_location_name', 'hr_location_id')->all();

        $modules = Permission::whereNotNull('module')->groupBy('module')->orderBy('module','ASC')->pluck('module')->toArray();
        $permissions = collect(Permission::whereNull('module')->orderBy('id', 'DESC')->get())->chunk(12);

        return view('pms.backend.pages.users.create',compact('title','roles','warehouse', 'costCentres', 'departments','sections','designations','units', 'locations', 'modules', 'permissions'));
    }

    /**

     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */

    public function store(Request $request)
    {
        $this->validate($request, [
            'name' => 'required',
            'email'  => "nullable|unique:users|email|max:100",
            'phone'  => "nullable|unique:users|max:15",
            'user_id' => ['nullable', 'string', 'max:200', "unique:users"],
            'profile_photo_path' => 'image|mimes:jpeg,jpg,png,gif|nullable|max:5048',
            'password' => 'required|same:confirm_password',
            'roles' => 'required',
            // 'as_department_id' => 'required',
            // 'as_department_id' => 'required',
            // 'as_designation_id' => 'required',
            // 'as_unit_id' => 'required',
            // 'as_location' => 'required',
            'associate_id' => 'required|string|max:200',
            'cost_centre_id' => 'required',
        ]);

       //return $input = $request->all();
        $input = $request->except('_token');
        $employee= Employee::where('associate_id',$input['associate_id'])->first();

        if (!$employee) {
             return $this->backWithError('This associate is not registered yet.');
        }

        $input['password'] = Hash::make($input['password']);
        DB::beginTransaction();
        try{

            $avatarPath='';
            if ($request->hasFile('profile_photo_path'))
            {
                $avatarPath=$this->photoUpload($request->file('profile_photo_path'),'images/user-images',170);
                $input['profile_photo_path']=$avatarPath;
            }

            $user = User::create($input);
            $user->assignRole($request->input('roles'));
            if(!empty($request->warehouse_id)){
                $user->relUsersWarehouse()->sync($request->warehouse_id);
            }

            // $basicInfo=Employee::create([
            //     'as_emp_type_id'=>'1',
            //     'as_designation_id'=>$input['as_designation_id'],
            //     'as_unit_id'=>$input['as_unit_id'],
            //     'as_location'=>$input['as_location'],
            //     'as_department_id'=>$input['as_department_id'],
            //     'associate_id'=>$input['associate_id'],
            //     'as_name'=>$input['name'],
            // ]);


            if(isset($request->permission[0])){
                PMSModelHasPermission::where([
                    'model_type' => 'App\User',
                    'model_id' => $user->id
                ])->delete();
                foreach($request->permission as $key => $permission_id){
                    PMSModelHasPermission::create([
                        'model_type' => 'App\User',
                        'model_id' => $user->id,
                        'permission_id' => $permission_id
                    ]);
                }
            }

            //$headIds=[];

            if(isset($request->user_unit_id[0])){
                foreach($request->user_unit_id as $key => $hr_unit_id){
                    if(isset($request->user_section_id[0])){
                        foreach($request->user_section_id as $key => $hr_section_id){

                            $hr_department_id = Section::find($hr_section_id)->hr_section_department_id;
                            //$department_head_id = getDepartmentHeadInfo($hr_unit_id,$hr_department_id);

                            // if($department_head_id>0){
                            //     array_push($headIds,$department_head_id);
                            // }else{
                                UserPriority::create([
                                    'user_id' => $user->id,
                                    'hr_unit_id' => $hr_unit_id,
                                    'hr_department_id' => $hr_department_id,
                                    'hr_section_id' => $hr_section_id,
                                ]);
                            // }
                        }
                    }
                }
            }

            // if (!empty($headIds)) {

            //     $userData = User::whereIn('id', $headIds)->with('employee')->get();
            //     $name ='';
            //     foreach($userData as $data){
            //         $name .= $data->employee->unit->hr_unit_name.'('. $data->employee->department->hr_department_name.'), ';
            //     }

            //     $message = "This departments (".$name.") already have a department-head";
            //     return $this->backWithError($message);
            // }

            DB::commit();

            return $this->redirectBackWithSuccess('User created successfully','pms.admin.users.index');
        }catch (\Exception $e){
            DB::rollback();
            return $this->backWithError($e->getMessage());
        }
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */

    public function show($id)
    {

        $user = User::findOrFail($id);
        $userRole = $user->roles->pluck('name')->toArray();
        return view('pms.backend.pages.users.show', compact('user', 'userRole'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */

    public function edit($id)
    {

        $title='Edit User Data';
        $user = User::findOrFail($id);
        $roles = Role::where('name','!=','developer')->pluck('name', 'name')->all();
        $userRole = $user->roles->pluck('name', 'name')->all();
        $warehouse=Warehouses::pluck('name', 'id')->all();
        $costCentres = CostCentre::all();
        $userWarehouse=$user->relUsersWarehouse->pluck('id')->all();

        $departments = Department::all();
        $sections = Section::all();
        $designations = [''=>'Select One']+Designation::pluck('hr_designation_name','hr_designation_id')->all();
        $units = Unit::all();
        $locations = [''=>'Select One']+Location::pluck('hr_location_name', 'hr_location_id')->all();

        $modules = Permission::whereNotNull('module')->groupBy('module')->orderBy('module','ASC')->pluck('module')->toArray();
        $permissions = collect(Permission::whereNull('module')->orderBy('id', 'DESC')->get())->chunk(12);
        $userPermissions = $user->getAllPermissions()->pluck('id')->toArray();

        return view('pms.backend.pages.users.edit', compact('title','user', 'roles', 'userRole','warehouse','costCentres','userWarehouse','units','locations','designations','departments', 'sections', 'modules', 'permissions', 'userPermissions'));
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

        $this->validate($request, [
            'name' => 'required',
            'phone' => ['required', 'string', 'max:15', Rule::unique('users')->ignore($id)],
            'email' => ['nullable', 'string', 'max:100', Rule::unique('users')->ignore($id)],
            'user_id' => ['nullable', 'string', 'max:50', Rule::unique('users')->ignore($id)],
            'profile_photo_path' => 'image|mimes:jpeg,jpg,png,gif|nullable|max:5048',
            'roles' => 'required',
            // 'as_department_id' => 'required',
            //'as_designation_id' => 'required',
            // 'as_unit_id' => 'required',
            // 'as_location' => 'required',
            'associate_id' => 'required',
            'cost_centre_id' => 'required',
        ]);

        $input = $request->except('password','_token');
        $employee = Employee::where('associate_id',$input['associate_id'])->first();
        if (!$employee) {
             return $this->backWithError('This associate is not registered yet.');
        }

        DB::beginTransaction();
        // try{
            $user = User::findOrFail($id);
            $avatarPath='';
            if ($request->hasFile('profile_photo_path'))
            {
                $avatarPath=$this->photoUpload($request->file('profile_photo_path'),'images/user-images',170);

                if (!empty($userProfile) && file_exists($userProfile->profile_photo_path)){
                    unlink($userProfile->profile_photo_path);
                }
                $input['profile_photo_path']=$avatarPath;
            }

            $user->update($input);
            DB::table('model_has_roles')->where('model_id', $id)->delete();

            $user->assignRole($request->input('roles'));

            if(!empty($request->warehouse_id)){
                $user->relUsersWarehouse()->sync($request->warehouse_id);
            }

            // Employee::updateOrCreate([
            //     'associate_id'=>$input['associate_id'],
            // ],
            // [
            //     'as_emp_type_id'=>'1',
            //     'as_designation_id'=>$input['as_designation_id'],
            //     'as_unit_id'=>$input['as_unit_id'],
            //     'as_location'=>$input['as_location'],
            //     'as_department_id'=>$input['as_department_id'],
            //     'as_name'=>$input['name'],
            // ]);


            if(isset($request->permission[0])){
                PMSModelHasPermission::where([
                    'model_type' => 'App\User',
                    'model_id' => $user->id
                ])->delete();
                foreach($request->permission as $key => $permission_id){
                    PMSModelHasPermission::create([
                        'model_type' => 'App\User',
                        'model_id' => $user->id,
                        'permission_id' => $permission_id
                    ]);
                }
            }

            // UserPriority::where('user_id', $user->id)->delete();
            // if(isset($request->user_unit_id[0])){
            //     foreach($request->user_unit_id as $key => $hr_unit_id){
            //         UserPriority::create([
            //             'user_id' => $user->id,
            //             'hr_unit_id' => $hr_unit_id
            //         ]);
            //     }
            // }

            //$headIds=array();

            UserPriority::where('user_id', $user->id)->delete();
            if(isset($request->user_unit_id[0])){
                foreach($request->user_unit_id as $key => $hr_unit_id){
                    if(isset($request->user_section_id[0])){
                        foreach($request->user_section_id as $key => $hr_section_id){

                            $hr_department_id = Section::find($hr_section_id)->hr_section_department_id;
                            // $department_head_id = getDepartmentHeadInfo($hr_unit_id,$hr_department_id);

                            // if($department_head_id>0){
                            //     array_push($headIds,$department_head_id);
                            // }else{
                                UserPriority::create([
                                    'user_id' => $user->id,
                                    'hr_unit_id' => $hr_unit_id,
                                    'hr_department_id' => $hr_department_id,
                                    'hr_section_id' => $hr_section_id,
                                ]);
                            // }
                        }
                    }
                }
            }


            // if (!empty($headIds)) {

            //     $userData = User::whereIn('id', $headIds)->with('employee')->get();
            //     $name ='';
            //     foreach($userData as $data){
            //         $name .= $data->employee->unit->hr_unit_name.'('. $data->employee->department->hr_department_name.'), ';
            //     }

            //     $message = "This departments (".$name.") already have a department-head";
            //     return $this->backWithError($message);
            // }

            DB::commit();
            return $this->redirectBackWithSuccess('User Data Update successfully','pms.admin.users.index');

        // }catch (\Exception $e){
        //     DB::rollback();
        //     return $this->backWithError($e->getMessage());
        // }
    }



    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */

    public function destroy($id)
    {
        DB::beginTransaction();
        try{
            $user = User::findOrFail($id);
            User::find($id)->delete();

            if (!empty($user) && file_exists($user->profile_photo_path)){
                unlink($user->profile_photo_path);
            }

            DB::table('model_has_roles')->where('model_id', $id)->delete();
            UserPriority::where('user_id', $user->id)->delete();
            DB::commit();

            return response()->json([
                'success' => true
            ]);
        }catch(Exception $e){
            DB::rollback();
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ]);
        }

    }

    protected function changeUserPassword($userId)
    {
        $user=User::findOrFail($userId);
        return view('admin.users.change-user-password',compact('user'));
    }


    protected function resetUserPassword(Request $request)
    {

        //return $request;
        $validator = Validator::make($request->all(), [
            'id' => ['required'],
            'new_password' => ['required'],
            'new_confirm_password' => ['same:new_password'],
        ]);
        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        DB::beginTransaction();
        try{
            $user=User::findOrFail($request->id);
            $user->update([
                'password'=>Hash::make($request->new_password),
            ]);
            $bug=0;
            DB::commit();
        }catch (\Exception $e){
            DB::rollback();;
            $bug=$e->errorInfo[1];
        }

        if($bug==0){
            return redirect()->back()->with('success','Password successfully change');
        }else{
            return redirect()->back()->with('error','Something Error Found ! '.$bug);
        }

    }

    function photoUpload($photoData,$folderName,$width=null,$height=null)
    {

        $photoOrgName = $photoData->getClientOriginalName();
        $photoType = $photoData->getClientOriginalExtension();
        $fileName = substr($photoOrgName, 0, -4) . date('d-m-Y-i-s') . '.' . $photoType;
        $path2 = $folderName . date('/Y/m/d/');
        if (!is_dir(public_path($path2))) {
            mkdir(public_path($path2), 0777, true);
        }

        $photoData->move(public_path($path2), $fileName);
        if ($width != null && $height != null) { // width & height mention-------------------
            $img = \Image::make(public_path($path2 . $fileName));
            $img->encode('webp', 75)->resize($width, $height);
            $img->save(public_path($path2 . $fileName));
            return $photoUploadedPath = $path2 . $fileName;

        } elseif ($width != null) { // only width mention-------------------

            $img = \Image::make(public_path($path2 . $fileName));
            $img->encode('webp', 75)->resize($width, null, function ($constraint) {
                $constraint->aspectRatio();
            });
            $img->save(public_path($path2 . $fileName));

            return $photoUploadedPath = $path2 . $fileName;

        } else {
            $img = \Image::make(public_path($path2 . $fileName));
            $img->save(public_path($path2 . $fileName));
            return $photoUploadedPath = $path2 . $fileName;
        }
    }

    public function checkUser($associate_id)
    {
        $employee=Employee::with('unit','department','location','designation', 'section')->where('associate_id', $associate_id)->first();
        $user=User::where('associate_id', $associate_id)->first();

        try{
            if (isset($employee->associate_id)) {

                return response()->json((object)[
                    'employee' => $employee,
                    'exists_user' => isset($user->id)?$user:'',
                    'userRole' => isset($user->roles)? $user->roles->pluck('name')->all():'',
                    'userWarehouse'=>isset($user->relUsersWarehouse)?$user->relUsersWarehouse->pluck('id')->all():'',
                    'status' => 200,
                ], 200);
            }else{
                return response()->json((object)[
                    'employee' => $employee,
                    'exists_ser' => $user,
                    'status' => 400,
                ], 400);
            }
        }catch (\Throwable $th) {
            return response()->json($th->getMessage(), 406);
        }
    }
}
