<?php

namespace App\Http\Controllers\Hr\Recruitment;

use App\Http\Controllers\Controller;
use App\Models\ApprovalProcess;
use App\Models\ApprovalProcessDetails;
use App\Models\Hr\WorkerRecruitment;
use Illuminate\Http\Request;

class RecruitApprovalProcessController extends Controller
{
    public function migrateProcess(Request $request, $id)
    {
        try {
            $recruit = WorkerRecruitment::findOrFail($id);

            // check approval process
            $module = [];
            $module['name'] = 'Recruitment Migration';
            $module['module'] = 'HR';
            $getProcess = ApprovalProcess::getApprovalProcessByNameModule($module);
            if($getProcess != null && count($getProcess->active_process) > 0){
                // process wise recruit

            }else{
                // direct migration 

            }

            dd($getProcess->active_process);
        } catch (\Exception $e) {
            $bug = $e->getMessage();
            dd($bug);
            toastr()->error($bug);
            return back();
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
                        'date' => date('Y-m-d'),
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
}
