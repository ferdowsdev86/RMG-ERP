<?php

namespace App\Http\Controllers\Hr\Recruitment;

use App\Http\Controllers\Controller;
use App\Jobs\ProcessRecruitmentApproval;
use App\Models\ApprovalProcess;
use App\Models\ApprovalProcessDetails;
use App\Models\Hr\EducationLevel;
use App\Models\Hr\RecruitmentApproval;
use App\Models\Hr\WorkerRecruitment;
use App\Repository\Hr\RecruitmentRepository;
use Carbon\Carbon;
use DB, Cache;
use Illuminate\Http\Request;

class RecruitApprovalProcessController extends Controller
{
    public $recruit;
    public function __construct(RecruitmentRepository $recruit)
    {
        $this->recruit = $recruit;
    }

    public function migrateProcess(Request $request, $id)
    {
        DB::beginTransaction();
        try {
            $recruit = WorkerRecruitment::findOrFail($id);
            $msg = '';
            // check approval process
            $module = [];
            $module['name'] = 'Recruitment Migration';
            $module['module'] = 'HR';
            $getProcess = ApprovalProcess::getApprovalProcessByNameModule($module);
            if($getProcess != null && count($getProcess->active_process) > 0){
                // process wise recruit
                $getRecProcess = RecruitmentApproval::getWorkerById($id);
                if(count($getRecProcess) > 0){

                }else{
                    $firstStage = $getProcess->active_process[0];
                    $recruitStore = [
                        'recruit_id' => $id,
                        'process_id' => $firstStage->id,
                        'user_id' => auth()->user()->id,
                        'salary' => $recruit->worker_salary,
                        'position' => 1,
                        'stage_status' => $firstStage->serial,
                        'permission' => $firstStage->permission,
                    ];
                    RecruitmentApproval::create($recruitStore);

                    $recruit->update(['process_status'=>1]); // on process
                    $msg = 'Confirm to process, Now ready to next leave approval';
                }
                
            }else{
                $recruit->update(['process_status'=> 2, 'final_salary' => $recruit->worker_salary]);
                $this->recruit->recruitmentApprovalProcess($id);
                /*$queue = (new ProcessRecruitmentApproval($id))
                ->delay(Carbon::now()->addSeconds(2));
                dispatch($queue);*/

            }

            Cache::forget('recruit_approval_count');
            DB::commit();
            toastr()->success($msg);
            return back();
        } catch (\Exception $e) {
            DB::rollback();
            $bug = $e->getMessage();
            toastr()->error($bug);
            return back();
        }
    }

    public function index()
    {
        $module = [];
        $module['name'] = 'Recruitment Migration';
        $module['module'] = 'HR';
        $getProcess = ApprovalProcess::getApprovalProcessByNameModule($module);

        $data['layer'] = $getProcess->active_process??[];
        return view('hr.recruitment.recruit.process_index', $data);
    }

    public function list(Request $request)
    {
        $input = $request->all();
        // dd($request->all());
        $module = [];
        $module['name'] = 'Recruitment Migration';
        $module['module'] = 'HR';
        $getProcess = ApprovalProcess::getApprovalProcessByNameModule($module);

        $data['layer'] = $getProcess->active_process??[];

        $queryData = WorkerRecruitment::
            with(['employee_type:emp_type_id,hr_emp_type_name', 'designation:hr_designation_id,hr_designation_name','unit:hr_unit_id,hr_unit_short_name', 'area:hr_area_id,hr_area_name', 'process'])
            ->where('worker_is_migrated','!=' ,1)
            ->where('process_status', 1)
            ->whereIn('worker_unit_id', auth()->user()->unit_permissions())
            ->whereIn('location_id', auth()->user()->location_permissions());

        $unitWiseData = clone $queryData;

        $queryData->when(!empty($input['unit']), function ($query) use ($input) {
                return $query->whereIn('worker_unit_id', $input['unit']);
            })
            ->when(!empty($input['location']), function ($query) use ($input) {
                return $query->whereIn('location_id', $input['location']);
            })
            ->when(!empty($input['area']), function ($query) use ($input) {
                return $query->where('worker_area_id', $input['area']);
            })
            ->when(!empty($input['department']), function ($query) use ($input) {
                return $query->where('worker_department_id', $input['department']);
            })
            ->when(!empty($input['section']), function ($query) use ($input) {
                return $query->where('worker_section_id', $input['section']);
            })
            ->when(!empty($input['subSection']), function ($query) use ($input) {
                return $query->where('worker_subsection_id', $input['subSection']);
            })
            ->when(!empty($input['designation']), function ($query) use ($input) {
                return $query->where('worker_designation_id', $input['designation']);
            })
            ->when(!empty($input['otnonot']), function ($query) use ($input) {
                return $query->where('worker_ot', $input['otnonot']);
            })
            ->when(!empty($input['emp_type']), function ($query) use ($input) {
                return $query->whereIn('worker_emp_type_id', $input['emp_type']);
            });
        $recruit = $queryData->orderBy('worker_id','DESC')->get();

        $recruitData = collect($recruit)->map(function($q){
            if(count($q->process) > 0){
                foreach($q->process as $pp){
                    if(auth()->user()->canany([$pp->permission]) && $pp->status == 0){
                        return json_decode(json_encode((object) $q), FALSE);
                    }
                }
            }
            return null;
        });

        $recruitUnitData = collect($unitWiseData->get())->map(function($q){
            if(count($q->process) > 0){
                foreach($q->process as $pp){
                    if(auth()->user()->canany([$pp->permission]) && $pp->status == 0){
                        return json_decode(json_encode((object) $q), FALSE);
                    }
                }
            }
            return null;
        });

        $data['unitGroupCount'] = collect($recruitUnitData)
            ->groupBy('worker_unit_id', true)
            ->map(function($q){
                return $q->count();
            });
        $data['getRecruit'] = array_filter($recruitData->toArray());
        // return $data['getRecruit'];
        $data['unit_data'] = [];
        $data['unit'] = unit_by_id();
        $data['location'] = location_by_id();
        $data['designation'] = designation_by_id();
        $data['department'] = department_by_id();
        $data['section'] = section_by_id();
        $data['empType'] = emp_type_by_id();
        $data['levelList'] = EducationLevel::pluck('education_level_title', 'id');
        $data['input'] = $request->all();
        return view('hr.recruitment.recruit.process', $data);
    }

    public function migrateBulkProcess(Request $request)
    {
        if(empty($request->recruitment) || !is_array($request->recruitment)){
            return response([
                'msg' => 'Please select at least one associate.',
                'status' => 'error'
            ]);
        }

        DB::beginTransaction();
        try {
            $recruitment = $request->recruitment;

            $approvalProcess = collect($request->approval_process)->keyBy('permission');
            $approvalProcessKeys = array_keys($approvalProcess->toArray());
            
            // return ($request->all());
            $update = [];
            $insert = [];
            $final = [];
            foreach ($recruitment as $key => $v) {
                if(isset($v['status'])){
                    $reApprovalProcess = RecruitmentApproval::findOrFail($v['rec_process_id']);
                    
                    $appEmpType = $v['app_emp_type'] != null?(explode(',', $v['app_emp_type'])):[];
                    $finalLevel = 0;
                    if(in_array($v['emp_type'], $appEmpType)){
                        $finalLevel = 1;
                        // migrate employee

                        DB::table('hr_worker_recruitment')
                        ->where('worker_id', $v['id'])
                        ->update(['process_status'=> 2, 'final_salary' => $v['amount']]);

                        $queue = (new ProcessRecruitmentApproval($v['id']))
                        ->delay(Carbon::now()->addSeconds(2));
                        dispatch($queue);
                    }else{
                        $nextPermission = $approvalProcessKeys[array_search($v['approval'],$approvalProcessKeys)+1];
                        $nextProcess = $approvalProcess[$nextPermission];
                        if($nextProcess != null){
                            $insert[] = array(
                                'recruit_id' => $reApprovalProcess->recruit_id,
                                'process_id' => $nextProcess['id'],
                                'user_id' => auth()->user()->id,
                                'salary' => $v['amount'],
                                'position' => ($reApprovalProcess->position + 1),
                                'stage_status' => $nextProcess['serial'],
                                'permission' => $nextProcess['permission']
                            );
                        }
                        
                    }

                    // update process
                    // $reApprovalProcess->update([
                    //     'user_id' => auth()->user()->id,
                    //     'salary' => $v['amount'],
                    //     'status' => 1,
                    // ]);
                    $update[$key]['data'] = array(
                        'user_id' => auth()->id(),
                        'salary' => $v['amount'],
                        'status' => 1,

                    );
                    $update[$key]['id'] = $v['rec_process_id'];
                    
                }
            }

            // insert approval progress
            if(count($insert) > 0){
                $chunk = collect($insert)->chunk(200);
                foreach ($chunk as $key => $n) {        
                    DB::table('recruitment_approval')->insertOrIgnore(collect($n)->toArray());
                }
            }
            // update approval progress
            if(count($update) > 0){
                $this->buildUpdateQuery('recruitment_approval', $update);
            }
            
            Cache::forget('recruit_approval_count');
            DB::commit();
            return response([
                'msg' => 'Successfully Proceeded for Approval!',
                'status' => 'success'
            ]);

        } catch (\Exception $e) {
            DB::rollback();
            // dd($e->getMessage());
            return response([
                'msg' => $e->getMessage(),
                'status' => 'error'
            ]);
        }
    }

    public function directMigrate($perms)
    {
        return $perms;
        if (empty($request->worker_id)){
            return back()->with("error", "Unable to start the migration: Invalid user!");
        }

        DB::beginTransaction();
        try {
           
            $data = WorkerRecruitment::where("worker_id", $request->worker_id)
            ->where("worker_doctor_acceptance", "1")
            ->where("worker_is_migrated", "0");
            
            $worker = $data->first();
            if ($data->exists() && ($worker->worker_unit_id != null || $worker->worker_unit_id != ''))
            {
                $location= Location::where('hr_location_unit_id', $worker->worker_unit_id)->orderBy('hr_location_id', 'asc')->first(['hr_location_id']); 
                $shift_exist= DB::table('hr_shift')
                        ->where('hr_shift_unit_id', $worker->worker_unit_id)
                        ->where('hr_shift_default', 1)
                        ->pluck('hr_shift_name')
                        ->first();
                
                $IDGenerator = (new IDGenerator)->generator2(array(
                    'department' => $worker->worker_department_id,
                    'date' => $worker->worker_doj
                ));

                if (!empty($IDGenerator['error']))
                {
                    toastr()->error($IDGenerator['error']);
                    return back()->with("error", $IDGenerator['error']);
                }
                else if(strlen($IDGenerator['id']) != 10)
                {
                    toastr()->error("Unable to start the migration: Alphanumeric Associate's ID required with exactly 10 characters ");
                    return back()->with("error", "Unable to start the migration: Alphanumeric Associate's ID required with exactly 10 characters ");
                }
                else if($shift_exist == null)
                {
                    toastr()->error("Unable to start the migration: Default Shift Doesn't Exist ");
                    return back()->with("error", "Unable to start the migration: Default Shift Doesn't Exist ");
                }
                else
                {
                    //Default Shift Code
                    $default_shift= DB::table('hr_shift')
                    ->where('hr_shift_unit_id', $worker->worker_unit_id)
                    ->where('hr_shift_default', 1)
                    ->pluck('hr_shift_name')
                    ->first();
                    /*---INSERT INTO BASIC INFO TABLE---*/
                    $check = Employee::insert(array(
                        'as_emp_type_id'  => $worker->worker_emp_type_id,
                        'as_unit_id'      => $worker->worker_unit_id,
                        'as_shift_id'     => $default_shift,
                        'as_area_id'      => $worker->worker_area_id,
                        'as_department_id' => $worker->worker_department_id,
                        'as_section_id'  => $worker->worker_section_id,
                        'as_subsection_id'  => $worker->worker_subsection_id,
                        'as_designation_id' => $worker->worker_designation_id,
                        'as_doj'         => (!empty($worker->worker_doj)?date('Y-m-d',strtotime($worker->worker_doj)):null),
                        'temp_id'        => $IDGenerator['temp'],
                        'associate_id'   => $IDGenerator['id'],
                        'as_name'        => $worker->worker_name,
                        'as_gender'      => $worker->worker_gender,
                        'as_dob'         => (!empty($worker->worker_dob)?date('Y-m-d',strtotime($worker->worker_dob)):null),
                        'as_contact'     => $worker->worker_contact,
                        'as_ot'          => $worker->worker_ot,
                        'as_oracle_code' => $worker->as_oracle_code,
                        'as_oracle_sl'   => ($worker->as_oracle_code != ''?substr($worker->as_oracle_code,3, -1):''),
                        'as_rfid_code'   => $worker->as_rfid,
                        'as_pic'         => null,
                        'created_at'     => date("Y-m-d H:i:s"),
                        'created_by'     => Auth::user()->id,
                        'as_status'      => 1 ,
                        'as_location'    => $location->hr_location_id??''
                    ));

                    MedicalInfo::insert(array(
                        'med_as_id'       => $IDGenerator['id'],
                        'med_height'      => $worker->worker_height,
                        'med_weight'      => $worker->worker_weight,
                        'med_tooth_str'   => $worker->worker_tooth_structure,
                        'med_blood_group' => $worker->worker_blood_group,
                        'med_ident_mark'  => (!empty($worker->worker_identification_mark)?$worker->worker_identification_mark:"N/A"),
                        'med_doct_comment'   => $worker->worker_doctor_comments,
                        'med_doct_conf_age'  => $worker->worker_doctor_age_confirm,
                        'med_doct_signature' => $worker->worker_doctor_signature
                    ));

                    AdvanceInfo::insert(array(
                        'emp_adv_info_as_id' => $IDGenerator['id'],
                        'emp_adv_info_nid'   => $worker->worker_nid
                    ));


                    WorkerRecruitment::where('worker_id', $request->worker_id)
                        ->delete();

                    // make default absent

                    DB::table('hr_absent')->insert([
                        'associate_id' => $IDGenerator['id'],
                        'date' => (!empty($worker->worker_doj)?date('Y-m-d',strtotime($worker->worker_doj)):date('Y-m-d')),
                        'hr_unit' => $worker->worker_unit_id
                    ]);

                    

                    Cache::forget('employee_count');
                    DB::commit();
                    toastr()->success('Migration successful!');
                    $this->logFileWrite("Employee migration updated", $request->worker_id);
                    return back()->with("success", "Migration successful!");
                }
            }
            else
            {
                toastr()->error("Unable to start the migration: Please check the user's medical status or user already migrated!");
                return back()->with("error", "Unable to start the migration: Please check the user's medical status or user already migrated!");
            }
            
        } catch (\Exception $e) {
            DB::rollback();
            $bug = $e->getMessage();
            if(isset($e->errorInfo)){
                $duplicate = $e->errorInfo[1];
                if($duplicate == 1062){
                    $message = $e->errorInfo[2];
                    toastr()->error($message);
                    return back()->with('error', $message);
                }
            }
            toastr()->error($bug);
            // return $bug;
            return back()->with('error', $bug);
        }
    }

    public function singleView($id)
    {
        $module = [];
        $module['name'] = 'Recruitment Migration';
        $module['module'] = 'HR';
        $getProcess = ApprovalProcess::getApprovalProcessByNameModule($module);

        $data['layer'] = $getProcess->active_process;

        $data['getRecruit'] = WorkerRecruitment::
            with(['employee_type:emp_type_id,hr_emp_type_name', 'designation:hr_designation_id,hr_designation_name','unit:hr_unit_id,hr_unit_short_name', 'area:hr_area_id,hr_area_name', 'process'])
            ->where('worker_is_migrated','!=' ,1)
            ->where('process_status', 1)
            ->whereIn('worker_unit_id', auth()->user()->unit_permissions())
            ->whereIn('location_id', auth()->user()->location_permissions())
            ->where('worker_id', $id)
            ->first();
        $data['unit_data'] = [];
        $data['unit'] = unit_by_id();
        $data['location'] = location_by_id();
        $data['designation'] = designation_by_id();
        $data['department'] = department_by_id();
        $data['section'] = section_by_id();
        $data['subsection'] = subSection_by_id();
        $data['empType'] = emp_type_by_id();
        $data['area'] = area_by_id();
        $data['levelList'] = EducationLevel::pluck('education_level_title', 'id');

        return view('hr.recruitment.recruit.single-view', $data);
    }

    public function buildUpdateQuery($table, $update)
    {
        if(count($update) > 0){
            $chunked = array_chunk($update, 300);

            foreach ($chunked as $key => $part) {
                # code...
                $qr = "update ".$table." set ";
                $cases = []; 
                $ids = [];
                foreach ($part as $key => $val) {
                    $ids[] = $val['id'];
                    foreach ($val['data'] as $k => $v) {
                        $cases[$k][] =  "when ".$val['id']." then '".$v."'";
                    }
                }

                foreach ($cases as $k => $vl) {
                    if(collect($cases)->keys()->last() == $k){
                        $qr .= $k.' = case id '.implode(" ",$vl).' end ';
                    }else{
                        $qr .= $k.' = case id '.implode(" ",$vl).' end ,';
                    }
                }
                $qr .= " where id in (".implode(', ',$ids).")";

                DB::statement($qr);
            }
        }

        return 'success';

    }

    

}
