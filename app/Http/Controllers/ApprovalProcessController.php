<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\ApprovalProcess;
use App\Models\ApprovalProcessDetails;
use Spatie\Permission\Models\Permission;
use DB, Validator, DataTables;
use Illuminate\Http\Request;

class ApprovalProcessController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $data['emp_type'] = collect(emp_type_by_id())->pluck('hr_emp_type_name', 'emp_type_id');
        $data['designation'] = collect(designation_by_id())->whereIn('hr_designation_emp_type', [1,2])->pluck('hr_designation_name', 'hr_designation_id');
        // $getApproval = ApprovalProcess::with('process_label')->get();
        // return $getApproval;
        return view('approval_process.index', $data);
    }


    public function list()
    {
        $data = ApprovalProcess::with('process_label')->get();

        return DataTables::of($data)
            ->addIndexColumn()
            ->editColumn('labelname', function($data){
                $d = '';
                foreach ($data->process_label as $da){
                    $d .= '<span class="label label-info label-many">'.$da->label_name.'</span>';
                }
                return $d;
            })
            ->addColumn('action', function($data){
                return "<div class=\"btn-group\">
                    <a class=\"btn btn-xs btn-primary action-btn\" data-toggle=\"tooltip\" title=\"Edit\" data-id=\"$data->id\" data-type=\"Approval Process Edit\">
                        <i class=\"ace-icon fa fa-pencil bigger-120\"></i>
                    </a>
                </div>";
            })
            ->rawColumns(['labelname','action'])
            ->make(true);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $data['emp_type'] = collect(emp_type_by_id())->pluck('hr_emp_type_name', 'emp_type_id');
        $data['designation'] = collect(designation_by_id())->whereIn('hr_designation_emp_type', [1,2])->pluck('hr_designation_name', 'hr_designation_id');
        return view('approval_process.create', $data);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $data['type'] = 'error';
        $validator= Validator::make($request->all(), [
            'module' => 'required',
            'name' => 'required'
        ]);

        if($validator->fails()){
            foreach ($validator->errors()->all() as $message){
                $data['message'][] = $message;
            }
            return $data;
        }

        $input = $request->all();
        // return $input;
        DB::beginTransaction();
        try {

            // check process exists
            $getProcess = ApprovalProcess::getApprovalProcessByNameModule($input);
            if($getProcess != null){
                $data['message'][] = 'This Process already exists!';
                return $data;
            }
            // create process
            $process = new ApprovalProcess();
            $process->name = $input['name'];
            $process->module = $input['module'];
            $process->created_by = auth()->user()->id;
            $process->save();
            // create, label
            $totalRow = count($input['label_name']);
            $serial = 1;
            for ($i=0; $i < $totalRow; $i++) {
                if($input['label_name'][$i] != ''){

                    // create permission
                    $permissionName = $input['name'].' '.$input['label_name'][$i];
                    $permissionName = preg_replace( '/\s+/', ' ', $permissionName );

                    $permission = Permission::updateOrCreate(
                    [
                        'name' => $permissionName,
                        'module' => $input['module']
                    ],
                    [
                        'guard_name' => 'web',
                        'groups' => 'Approval Process'

                    ]);
                    $permissionId = $permission->id;

                    // approval process

                    ApprovalProcessDetails::create([
                        'approval_id' => $process->id,
                        'label_name'  => $input['label_name'][$i],
                        'serial' => $serial,
                        'access_emp_type' => isset($input['access_emp_type'.$i])?implode(",", $input['access_emp_type'.$i]):null,
                        'approval_emp_type' => isset($input['approval_emp_type'.$i])?implode(",", $input['approval_emp_type'.$i]):null,
                        'min_designation' => isset($input['min_designation'][$i])?$input['min_designation'][$i]:null,
                        'max_designation' => isset($input['max_designation'][$i])?$input['max_designation'][$i]:null,
                        'status' => $input['status'.$i],
                        'permission' => $permissionName,
                        'stage' => isset($input['stage'.$i])?$input['stage'.$i]:0,
                        'created_by' => auth()->user()->id
                    ]);


                    $serial++;
                }
            }

            DB::commit();
            $data['type'] = 'success';
            $data['message'][] = 'Successfully Created';
            return response($data);
        } catch (\Exception $e) {
            DB::rollback();
            $data['message'][] = $e->getMessage();
            return response($data);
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
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        // try {
            // $data['process'] = ApprovalProcess::with('process_label')->findOrFail($id);
            // $permissions = $data['process']->process_label->pluck('permission')->unique();

            // $permissionsIds = DB::table('permissions')->whereIn('name',$permissions)->get()->pluck('id')->unique();
            // $userAccess = DB::table('model_has_permissions as mhp')
            //             ->select(
            //                 "u.name",
            //                 "mhp.permission_id",
            //                 "mhp.model_id",
            //                 DB::raw("CONCAT_WS('-', u.associate_id, u.name) as id_name")
            //             )
            //             ->leftJoin('users as u', 'u.id', '=', 'mhp.model_id')
            //             ->whereIn('mhp.permission_id', $permissionsIds)
            //             ->get();

            // $userAccess1 = DB::table('role_has_permissions as rhp')
            // ->select(
            //     "u.name",
            //     "rhp.permission_id",
            //     "mhr.model_id",
            //     DB::raw("CONCAT_WS('-', u.associate_id, u.name) as id_name")
            // )
            // ->leftJoin('model_has_roles as mhr', 'mhr.role_id', '=', 'rhp.role_id')
            // ->leftJoin('users as u', 'u.id', '=', 'mhr.model_id')
            // ->whereIn('rhp.permission_id', $permissionsIds)
            // ->get();

            // $alluserAccess =  array_marge($userAccess,$userAccess1);

            $data['process'] = ApprovalProcess::with('process_label')->findOrFail($id);
            $permissionNames = $data['process']->process_label->pluck('permission')->filter()->unique();
            $permissionInfo = DB::table('permissions')->whereIn('name', $permissionNames)->get()->keyBy('id');
            $permissionIds = $permissionInfo->keys();
            $userAccess = DB::table('model_has_permissions as mhp')
                ->select(
                    "u.name",
                    "mhp.permission_id",
                    "mhp.model_id",
                    DB::raw("CONCAT_WS('-', u.associate_id, u.name) as id_name")
                )
                ->leftJoin('users as u', 'u.id', '=', 'mhp.model_id')
                ->whereIn('mhp.permission_id', $permissionIds)
                ->get();
            $userAccess1 = DB::table('role_has_permissions as rhp')
                ->select(
                    "u.name",
                    "rhp.permission_id",
                    "mhr.model_id",
                    DB::raw("CONCAT_WS('-', u.associate_id, u.name) as id_name")
                )
                ->leftJoin('model_has_roles as mhr', 'mhr.role_id', '=', 'rhp.role_id')
                ->leftJoin('users as u', 'u.id', '=', 'mhr.model_id')
                ->whereIn('rhp.permission_id', $permissionIds)
                ->get();
            $allUserAccess = $userAccess->merge($userAccess1)->unique('id_name')->values();
            $allUserAccess->map(function ($d) use ($permissionInfo) {
                $d->label_name = isset($permissionInfo[$d->permission_id]) ? $permissionInfo[$d->permission_id]->name : '';
                return $d;
            })->toArray();

            $data['UserAccess'] = $allUserAccess;
            $data['emp_type'] = collect(emp_type_by_id())->pluck('hr_emp_type_name', 'emp_type_id');
            $data['designation'] = collect(designation_by_id())->whereIn('hr_designation_emp_type', [1,2])->pluck('hr_designation_name', 'hr_designation_id');
            $data['flag'] = 1;
            return view('approval_process.create', $data);
        // } catch (\Exception $e) {
        //     return 'error';
        // }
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

        $data['type'] = 'error';
        $validator= Validator::make($request->all(), [
            'module' => 'required',
            'name' => 'required'
        ]);

        if($validator->fails()){
            foreach ($validator->errors()->all() as $message){
                $data['message'][] = $message;
            }
            return $data;
        }

        $input = $request->all();
        DB::beginTransaction();
        try{
            $totalRow = count($input['label_name']);
            $serial = 1;
            for ($i=0; $i < $totalRow; $i++) {
                if($input['label_name'][$i] != ''){
                    $permissionName = $input['name'].' '.$input['label_name'][$i];
                    $permissionName = preg_replace( '/\s+/', ' ', $permissionName );
                    $permission = Permission::updateOrCreate(
                        ['name' => $permissionName, 'module' => $input['module']],
                        ['guard_name' => 'web','groups' => 'Approval Process']
                    );

                    ApprovalProcessDetails::updateOrCreate([
                        'approval_id' => $input['process_id'],
                        'label_name'  => $input['label_name'][$i]
                    ],[
                        'approval_id' => $input['process_id'],
                        'label_name'  => $input['label_name'][$i],
                        'serial' => $serial,
                        'access_emp_type' => isset($input['access_emp_type'.$i])?implode(",", $input['access_emp_type'.$i]):null,
                        'approval_emp_type' => isset($input['approval_emp_type'.$i])?implode(",", $input['approval_emp_type'.$i]):null,
                        'min_designation' => isset($input['min_designation'][$i])?$input['min_designation'][$i]:null,
                        'max_designation' => isset($input['max_designation'][$i])?$input['max_designation'][$i]:null,
                        'status' => $input['status'.$i],
                        'permission' => $permissionName,
                        'stage' => isset($input['stage'.$i])?$input['stage'.$i]:0,
                        'updated_by' => auth()->user()->id
                    ]);
                    $serial++;
                }
            }
            DB::commit();
            $data['type'] = 'success';
            $data['message'][] = 'Successfully Updated';
            return response($data);
        } catch (\Exception $e) {
            DB::rollback();
            $data['message'][] = $e->getMessage();
            return response($data);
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
        //
    }
}
