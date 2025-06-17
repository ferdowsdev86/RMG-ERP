<?php

namespace App\Repository\Hr;

use App\Http\Controllers\Hr\IDGenerator as IDGenerator;
use App\Models\Employee;
use App\Models\Hr\AdvanceInfo;
use App\Models\Hr\Location;
use App\Models\Hr\MedicalInfo;
use App\Models\Hr\WorkerRecruitment;
use DB, Cache;
use Illuminate\Support\Collection;

class RecruitmentRepository
{
    public function __construct()
    {
        ini_set('zlib.output_compression', 1);
    }

    public function recruitmentApprovalProcess($id)
    {
        DB::beginTransaction();
        try {
            $msg = '';
            $data = WorkerRecruitment::where("worker_id", $id)
                ->where('process_status', 2);
            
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
                    $msg = 'ID Generator Problem';
                }
                else if(strlen($IDGenerator['id']) != 10)
                {
                    $msg = 'ID Generator Less then 10 digit';
                }
                else if($shift_exist == null)
                {
                    $msg = 'Shift Problem';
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
                    $asDoj = (!empty($worker->worker_doj)?date('Y-m-d',strtotime($worker->worker_doj)):null);

                    $check = Employee::insert(array(
                        'as_emp_type_id'  => $worker->worker_emp_type_id,
                        'as_unit_id'      => $worker->worker_unit_id,
                        'as_shift_id'     => $default_shift,
                        'as_area_id'      => $worker->worker_area_id,
                        'as_department_id' => $worker->worker_department_id,
                        'as_section_id'  => $worker->worker_section_id,
                        'as_subsection_id'  => $worker->worker_subsection_id,
                        'as_designation_id' => $worker->worker_designation_id,
                        'as_doj'         => $asDoj,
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
                        'as_status'      => 1,
                        'as_location'    => $location->hr_location_id??'',
                        'worker_id'      => $id
                    ));

                    // bangla info 

                    DB::table('hr_employee_bengali')
                    ->insertOrIgnore([
                        'hr_bn_associate_id' => $IDGenerator['id'],
                        'hr_bn_associate_name' => $worker->bangla_name
                    ]);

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
                        'emp_adv_info_nid'   => $worker->worker_nid,
                        'emp_adv_info_cv'    => $worker->cv,
                        'emp_adv_info_pre_org' => $worker->last_org
                    ));

                    // benefit
                    if($worker->final_salary != '' && $worker->final_salary > 0){
                        $structure= DB::table('hr_salary_structure')
                                ->where('status', 1)
                                ->select([
                                    'hr_salary_structure.*'
                                ])
                                ->first();

                        if(!empty($structure)){
                            $ben_medical= $structure->medical;
                            $ben_food= $structure->food;
                            $ben_transport= $structure->transport;
                            $other = ($ben_medical + $ben_food + $ben_transport);
                            $ben_current_salary = $worker->final_salary;
                            if($worker->final_salary > $other){
                                $basic=($ben_current_salary - ($structure->medical+$structure->transport+$structure->food))/$structure->basic;
                                $basic = ceil($basic);
                                $ben_basic= number_format($basic, 3, '.', '');

                                $current = ($ben_current_salary-($structure->medical+$structure->transport+$structure->food))-$basic;
                                $ben_house_rent =number_format($current, 3, '.', '');

                                DB::table('hr_benefits')
                                    ->insertOrIgnore([
                                        'ben_as_id' => $IDGenerator['id'],
                                        'ben_joining_salary' => $ben_current_salary,
                                        'ben_cash_amount' => $ben_current_salary,
                                        'ben_bank_amount' => 0,
                                        'ben_current_salary' => $ben_current_salary,
                                        'ben_basic' => $ben_basic,
                                        'ben_house_rent' => $ben_house_rent,
                                        'ben_medical' => $ben_medical,
                                        'ben_transport' => $ben_transport,
                                        'ben_food' => $ben_food
                                    ]);
                            }
                            
                        }
                        
                    }

                    WorkerRecruitment::where('worker_id', $worker->worker_id)
                        ->delete();
                    // skill matrix
                    DB::table('mbm_ie.skill_matrix_master')
                        ->where('temp_id', $worker->worker_id)
                        ->update([
                            'employee_id' => $IDGenerator['id']
                        ]);

                    // make default absent
                    DB::table('hr_absent')
                        ->insertOrIgnore([
                            'associate_id' => $IDGenerator['id'],
                            'date' => $asDoj,
                            'hr_unit' => $worker->worker_unit_id
                        ]);
                    
                    Cache::forget('employee_count');
                    DB::commit();
                    return 'Migration successful!';
                }
            }
            else
            {
                $msg = "Unable to start the migration: Please check the user's medical status or user already migrated!";
    
            }

            DB::rollback();
            DB::table('error')->insert(['msg'=> 'Employee Migration '.$id.' '.$msg]);
            return 'error';
        } catch (\Exception $e) {
            DB::rollback();
            DB::table('error')->insert(['msg'=> 'Employee Migration '.$id.' '.$e->getMessage()]);
            return 'error';
        }
    }
	
}