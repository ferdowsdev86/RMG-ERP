<?php

namespace App\Http\Controllers\Myproject;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\User;
use App\Models\Hr\Department;
use App\Models\Hr\Unit;
use App\Models\MyProject\Deliverables;
use App\Models\MyProject\Holiday;
use App\Models\MyProject\Project;
use App\Models\MyProject\ProjectPage;
use App\Models\MyProject\ProjectTask;
use App\Models\MyProject\ProjectType;
use App\Models\MyProject\SubDeliverables;
use App\Models\MyProject\WeeklyStatus;
use Carbon\CarbonImmutable;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use phpDocumentor\Reflection\Types\This;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use App\Imports\Myproject\ProjectImport;
use Maatwebsite\Excel\Facades\Excel;

class ProjectImportController extends Controller
{
    public function projectExport($id)
    {
        $project = Project::findOrFail($id);
        try {
            $data = [
                'project' => $project
            ];
            return Excel::download(new \App\Exports\PMD\Project($data), $project->name.'_'.date('Y-m-d g:i a').'.xlsx');
        }catch (\Throwable $th){
            return $this->backWithError($th->getMessage());
        }
    }

    public function projectImport($id)
    {
        try {
            $data = [
                'title' => "Project Excel Imports",
                'project' => Project::findOrFail($id)
            ];

            return view('my_project.backend.pages.imports.index', $data);
        }catch (\Throwable $th){
            return $this->backWithError($th->getMessage());
        }
    }

    public function projectImportStore(Request $request)
    {
        $this->validate($request, [
            'project_file'  => 'mimes:xls,xlsx',
            'project_id' => 'required'
        ]);

        DB::beginTransaction();
        // try {
            $sheets = Excel::toArray(new ProjectImport, $request->project_file);
            $data = [];
            $row_count = 0;
            $success_count = 0;
            if(isset($sheets[0])){
                foreach($sheets as $sheet){
                    foreach($sheet as $key => $row){
                        $row_count++;
                        $success = false;
                        $deliverable = $this->getDeliverables($request->project_id, (empty($row['phases']) ? $deliverable->name : $row['phases']));

                        if($deliverable){
                            if(isset($deliverable->id)){
                                if($deliverable->subDeliverables->count() == 0){
                                    $subDeliverable = false;
                                }

                                $subDeliverable = $this->getSubDeliverables($deliverable, (empty($row['milestones']) ? ($subDeliverable ? $subDeliverable->name : '') : $row['milestones']), (empty($row['milestones_weight']) ? ($subDeliverable ? $subDeliverable->weightage : '') : $row['milestones_weight']), (empty($row['milestones_start_date']) ? ($subDeliverable ? $subDeliverable->start_at : '') : $row['milestones_start_date']), (empty($row['milestones_end_date']) ? ($subDeliverable ? $subDeliverable->end_at : '') : $row['milestones_end_date']), (empty($row['lead_department']) ? ($subDeliverable ? $subDeliverable->departments->pluck('hr_department_id')->implode(',') : '') : $row['lead_department']));
                                if($subDeliverable){
                                    if(isset($subDeliverable->id)){
                                        $task = $this->getTask($subDeliverable, $row['task_details'], $row['start_date'], $row['end_date'], $row['task_weight'], $row['assign_to'], $row['task_department']);
                                        if($task){
                                            $success = true;
                                        }else{
                                            return $this->backWithError('Task Total weightage exceeded 100');
                                        }
                                    }else{
                                        $success = true;
                                    }
                                }else{
                                    return $this->backWithError('Sub deliverable Total weightage exceeded 100');
                                }
                            }else{
                                $success = true;
                            }
                        }else{
                            return $this->backWithError('Some Deliverables not available.');
                        }

                        if($success){
                            $success_count++;
                        }
                    }
                }
            }

            DB::commit();
            return $this->backWithSuccess('Excel Data Imported successfully.');

        // }catch (\Throwable $th){
        //     DB::rollback();
        //     return $this->backWithError($th->getMessage());
        // }
    }

    public function getDeliverables($project_id, $name)
    {
        $deliverable = Deliverables::where([
            'project_id' => $project_id,
            'name' => trim(isset(explode('] ', $name)[1]) ? explode('] ', $name)[1] : '')
        ])->first();
        if(isset($deliverable->id)){
            return $deliverable;
        }

        return false;   
    }

    public function getSubDeliverables($deliverable, $name, $weightage, $start_at, $end_at, $department_ids)
    {
        $subDeliverable = SubDeliverables::where([
            'deliverable_id' => $deliverable->id,
            'name' => trim(isset(explode('] ', $name)[1]) ? explode('] ', $name)[1] : '')
        ])->first();

        if(isset($subDeliverable->id) || (!empty($name) &&!empty($weightage) &&!empty($start_at) && !empty($end_at) && !empty($department_ids))){
            
            if(!isset($subDeliverable->id)){
                $subDeliverable = new SubDeliverables();
                $total_weightage = SubDeliverables::where('deliverable_id', $deliverable->id)->sum('weightage');
            }else{
                $total_weightage = SubDeliverables::where('deliverable_id', $deliverable->id)->whereNotIn('id', [$subDeliverable->id])->sum('weightage');
            }

            $total_weightage += $weightage;

            if($total_weightage <= 100){
                $subDeliverable->deliverable_id = $deliverable->id;
                $subDeliverable->name = trim(isset(explode('] ', $name)[1]) ? explode('] ', $name)[1] : '');
                $subDeliverable->weightage = $weightage;
                $subDeliverable->start_at = $this->getProperDate($start_at);
                $subDeliverable->end_at = $this->getProperDate($end_at);
                $subDeliverable->save();

                $sub_deliverable_id = $subDeliverable->id;

                $department_ids = array_map(function($dep){
                    return trim($dep);
                }, explode(',', $department_ids));

                $subDeliverable->departments()->sync(Department::whereIn('hr_department_id', $department_ids)->pluck('hr_department_id')->toArray()); 

                return SubDeliverables::find($sub_deliverable_id);
            }

            return false;
        }
        
        return true;
    }

    public function getTask($subDeliverable, $task_details, $start_date, $end_date, $task_weight, $assign_to, $department_ids){
        $task = ProjectTask::where([
            'sub_deliverable_id' => $subDeliverable->id,
            'name' => trim(isset(explode('] ', $task_details)[1]) ? explode('] ', $task_details)[1] : '')
        ])->first();

        if(isset($task->id) || (!empty($task_details) && !empty($start_date) && !empty($end_date) && !empty($task_weight))){
            
            if(!isset($task->id)){
                $task = new ProjectTask();
                $total_weightage = ProjectTask::where('sub_deliverable_id', $subDeliverable->id)->sum('weightage');
            }else{
                $total_weightage = ProjectTask::where('sub_deliverable_id', $subDeliverable->id)->whereNotIn('id', [$task->id])->sum('weightage');
            }

            $total_weightage += ($task_weight > 0 ? $task_weight : 0);
            
            if($total_weightage <= 100){
                $timestamp1 = strtotime($this->getProperDate($start_date));
                $timestamp2 = strtotime($this->getProperDate($end_date));
                $estimatedDays = abs($timestamp2 - $timestamp1)/(60*60);
                $user = User::where('email', $assign_to)->first();
                
                $task->sub_deliverable_id = $subDeliverable->id;
                $task->name = trim(isset(explode('] ', $task_details)[1]) ? explode('] ', $task_details)[1] : '');
                $task->hour = $estimatedDays;
                $task->initiate_time_line = Carbon::parse($this->getProperDate($start_date));
                $task->end_time_line = Carbon::parse($this->getProperDate($end_date));
                $task->weightage = ($task_weight > 0 ? $task_weight : 0);
                $task->user_id = isset($user->id) ? $user->id : 0;
                $task->save();

                $task_id = $task->id;

                $department_ids = array_map(function($dep){
                    return trim($dep);
                }, explode(',', $department_ids));

                $task->departments()->sync(Department::whereIn('hr_department_id', $department_ids)->pluck('hr_department_id')->toArray());
                if(isset($user->id)){
                    $user->givePermissionTo(['project-manage','project-manage-show','task-attachment-create','task-attachment-edit','task-attachment-delete','task-attachment-show','project-manage-ongoing-list','project-manage-task-action','notification-list']);
                }

                return ProjectTask::find($task_id);
            }

            return false;
        }
        
        return true;
    }

    public function getProperDate($value){
        return date('Y-m-d', strtotime($value));
        $date = intval($value);
        return \PhpOffice\PhpSpreadsheet\Shared\Date::excelToDateTimeObject($date)->format('Y-m-d');
    }
}
