<?php

namespace App\Http\Controllers\Myproject;

use App\Http\Controllers\Controller;
use App\Models\Hr\Department;
use App\Models\Hr\Unit;
use App\Models\MyProject\Deliverables;
use App\Models\MyProject\Holiday;
use App\Models\MyProject\ProjectObjective;
use App\Models\MyProject\Project;
use App\Models\MyProject\ProjectScope;
use App\Models\MyProject\ProjectBoard;
use App\Models\MyProject\ProjectPage;
use App\Models\MyProject\ProjectTask;
use App\Models\MyProject\ProjectType;
use App\Models\MyProject\SubDeliverables;
use App\Models\MyProject\SubDeliverableUser;
use App\Models\MyProject\ProjectGoal;
use App\Models\MyProject\ProjectGoalAchievement;
use App\Models\MyProject\WeeklyStatus;
use App\Models\MyProject\Dependency;
use App\Models\MyProject\Program;
use App\Models\MyProject\Portfolio;
use App\Models\MyProject\ProgramProjectType;
use App\Models\MyProject\ProjectTaskChange;
use App\User;
use Carbon\CarbonImmutable;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use phpDocumentor\Reflection\Types\This;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use View;
use DataTables;

class ProjectTaskChangeRequestController extends Controller
{
    public function headerColumns($value = '')
    {
        return array(
            ['SL', 'SL'],
            ['task', 'task'],
            ['name', 'name'],
            ['start_at', 'start_at', 'text-center'],
            ['weightage_%', 'weightage_%', 'text-right'],
            ['budget', 'budget', 'text-right'],
            ['status', 'status', 'text-center'],
            ['actions', 'actions', 'text-center'],
        );
    }

    public function index()
    {
        try {
            $title = 'Project Task Request Lists';
            if (request()->ajax()) {
                $taskChangeRequests = ProjectTaskChange::with([
                    'projectTask.subDeliverable.deliverable.project'
                ])
                ->when(!auth()->user()->role('Super Admin'), function($query){
                    return $query->whereHas('projectTask.subDeliverable.deliverable.project', function($query){
                       return $query->where('assign_to', auth()->user()->id);
                    });
                })
                ->where('change_status', 'pending');

                return DataTables::of($taskChangeRequests)
                    ->addIndexColumn()
                    ->addColumn('task', function ($changed) {
                        return '<ul>
                                    <li>Project: '.(isset($changed->projectTask->subDeliverable->deliverable->project)?$changed->projectTask->subDeliverable->deliverable->project->name:'').'</li>
                                    <li>Phase: '.(isset($changed->projectTask->subDeliverable->deliverable)?$changed->projectTask->subDeliverable->deliverable->name:'').'</li>
                                    <li>Milestone: '.(isset($changed->projectTask->subDeliverable)?$changed->projectTask->subDeliverable->name:'').'</li>
                                    <li>Task: '.(isset($changed->projectTask)?$changed->projectTask->name:'').'</li>
                                </ul>';
                    })
                    ->editColumn('name', function ($changed) {
                        if(!empty($changed->name) && $changed->projectTask->name != $changed->name){
                            return ($changed->projectTask ? $changed->projectTask->name : '').' <i class="las la-angle-double-right" style="font-weight: bold"></i> '.$changed->name;
                        }
                    })
                    ->editColumn('start_at', function ($changed) {
                        if(!empty(date('Y-m-d',strtotime($changed->initiate_time_line))) && date('Y-m-d',strtotime($changed->projectTask->initiate_time_line)) != date('Y-m-d',strtotime($changed->initiate_time_line)) && strtotime($changed->initiate_time_line) > 0){
                            return date('Y-m-d',strtotime($changed->projectTask->initiate_time_line)).' <i class="las la-angle-double-right" style="font-weight: bold"></i> '.date('Y-m-d',strtotime($changed->initiate_time_line));
                        }
                    })
                    ->editColumn('end_at', function ($changed) {
                        if(!empty(date('Y-m-d',strtotime($changed->end_time_line))) && date('Y-m-d',strtotime($changed->projectTask->end_time_line)) != date('Y-m-d',strtotime($changed->end_time_line)) && strtotime($changed->end_time_line) > 0){
                            return date('Y-m-d',strtotime($changed->projectTask->end_time_line)).' <i class="las la-angle-double-right" style="font-weight: bold"></i> '.date('Y-m-d',strtotime($changed->end_time_line));
                        }
                    })
                    ->editColumn('weightage_%', function ($changed) {
                        if(!empty($changed->weightage) && $changed->projectTask->weightage != $changed->weightage){
                            return $changed->projectTask->weightage.' <i class="las la-angle-double-right" style="font-weight: bold"></i> '.$changed->weightage;
                        }
                    })
                    ->editColumn('budget', function ($changed) {
                        if(!empty($changed->budget) && $changed->projectTask->budget != $changed->budget){
                            return (isset($changed->projectTask->budget)?systemMoneyFormat($changed->projectTask->budget):'').' <i class="las la-angle-double-right" style="font-weight: bold"></i> '.systemMoneyFormat($changed->budget);
                        }
                    })
                    ->editColumn('status', function ($changed) {
                        if(!empty($changed->status) && $changed->projectTask->status != $changed->status){
                            return (isset($changed->projectTask->status)?ucwords($changed->projectTask->status):'').' <i class="las la-angle-double-right" style="font-weight: bold"></i> '.ucwords($changed->status);
                        }
                    })
                    ->addColumn('actions', function ($changed) {
                        $actions = '<a class="btn btn-dark btn-xs mb-2">'.ucwords($changed->change_status).'</a>';
                        if(auth()->user()->hasPermissionTo('project-task-change-request-approved-deny')){
                            $actions .= '&nbsp;<a class="btn btn-xs btn-primary mb-2" onclick="openModal($(this))" data-link="'.url('pms/task-change-requests/'.$changed->id.'/edit').'"><i class="la la-edit"></i></a>';
                        }

                        return $actions;
                    })
                    ->rawColumns(['task', 'name', 'start_at', 'end_at', 'weightage_%', 'budget', 'status', 'actions'])
                    ->toJson();
            }

            return view('my_project.backend.pages.task-change-request.index', [
                'title' => 'Project Task Request Lists',
                'headerColumns' => $this->headerColumns()
            ]);
        } catch (\Throwable $th) {
            return $this->backWithError($th->getMessage());
        }
    }

    public function modalShow($id)
    {
        $task = ProjectTask::with([
            'subDeliverable'
        ])->findOrFail($id);
        try {
            return view('my_project.backend.pages.forms.task.request-for-changes', [
                'task' => $task,
                'maxWeightage' => (100-$task->weightage),
                'statuses' => ['pending', 'processing', 'done'],
            ]);
        } catch (\Throwable $th) {
            return $th->getMessage();
        }
    }

    public function store(Request $request)
    {
        $request->validate([
            'project_task_id'
        ]);

        DB::beginTransaction();
        $task = ProjectTask::findOrFail($request->project_task_id);
        try {

            $taskChange = new ProjectTaskChange();
            $taskChange->project_task_id = $task->id;
            $taskChange->name = $request->name;
            $taskChange->initiate_time_line = (!empty($request->initiate_time_line) ? Carbon::parse($request->initiate_time_line) : '');
            $taskChange->end_time_line = (!empty($request->end_time_line) ? Carbon::parse($request->end_time_line) : '');
            $taskChange->remarks = $request->remarks;
            $taskChange->weightage = $request->weightage;
            $taskChange->budget = str_replace(',','',$request->budget);
            $taskChange->status = $request->status;
            $taskChange->save();

            // $message = '<span class="notification-links"  data-title="Task Change Request">Project: ' . $task->subDeliverable->deliverable->project->name.'.Task: ' . $taskChange->name . '. You have a change request for a new task.</span>';
            // CreateOrUpdateNotification('',$task->subDeliverable->deliverable->project->assign_to, $message, 'unread', '', '');

            DB::commit();
            return response()->json([
                'success' => true,
                'message' => "Request for Task changes have been posted successfully"
            ]);
        } catch (\Throwable $th) {
            DB::rollback();
            return response()->json([
                'success' => false,
                'message' => $th->getMessage()
            ]);
        }
    }

    public function show($id)
    {
        $data = [
            'task' => ProjectTask::findOrFail($id)
        ];
        return view('my_project.backend.pages.task-change-request.logs', $data);
    }

    public function edit($id)
    {
        $data = [
            'changed' => ProjectTaskChange::findOrFail($id)
        ];

        return view('my_project.backend.pages.task-change-request.edit', $data);
    }
}