<?php

namespace App\Http\Controllers\Myproject;

use App\Http\Controllers\Controller;
use App\Models\Hr\Department;
use App\Models\Hr\Unit;
use App\Models\Employee;
use App\Models\MyProject\UserUnfinishedProject;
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
use App\Models\MyProject\ProjectWorkingDay;
use App\Models\MyProject\ProjectHoliday;
use App\Models\PmsModels\Accounts\CostCentre;
use App\Models\PmsModels\ProductAttribute;
use App\Models\PmsModels\Category;
use App\Models\PmsModels\Product;

use App\User;
use Carbon\CarbonImmutable;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use phpDocumentor\Reflection\Types\This;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use View, DataTables;

class ProjectController extends Controller
{
    public function pmoHeaderColumns($value='')
    {
        return array(
            ['SL', 'SL', 'text-center'],
            ['name', 'name', 'text-center'],
            ['ID', 'ID', 'text-center'],
            ['phone', 'phone', 'text-center'],
            ['associate_ID', 'associate_ID', 'text-center'],
            ['designation', 'designation', 'text-center'],
            ['unit', 'unit', 'text-center'],
            ['department', 'department', 'text-center'],
            ['section', 'section', 'text-center'],
        );
    }

    public function pmo()
    {
        try {
            if (request()->ajax()) {
                $pmos = User::role('PMO')->with([
                    'employee.unit',
                    'employee.department',
                    'employee.designation',
                    'employee.section',
                ]);

                return DataTables::of($pmos)
                    ->addIndexColumn()
                    ->addColumn('ID', function ($pmo) {
                        return $pmo->email;
                    })
                    ->filterColumn('ID', function ($query, $keyword) {
                        $query->where('email', 'LIKE', '%' . $keyword . '%');
                    })
                    ->orderColumn('ID', function ($query, $order) {
                        return $query->orderBy('email', $order);
                    })
                    ->addColumn('phone', function ($pmo) {
                        return optional($pmo->employee)->as_contact;
                    })
                    ->addColumn('associate_ID', function ($pmo) {
                        return $pmo->associate_id;
                    })
                    ->filterColumn('associate_ID', function ($query, $keyword) {
                        $query->where('associate_id', 'LIKE', '%' . $keyword . '%');
                    })
                    ->orderColumn('associate_ID', function ($query, $order) {
                        return $query->orderBy('associate_id', $order);
                    })
                    ->addColumn('designation', function ($pmo) {
                        return isset($pmo->employee->designation->hr_designation_name) ? $pmo->employee->designation->hr_designation_name : '';
                    })
                    ->filterColumn('designation', function ($query, $keyword) {
                        return $query->whereHas('employee.designation', function ($query) use ($keyword) {
                            $query->where('hr_designation_name', 'LIKE', '%' . $keyword . '%');
                        });
                    })
                    ->orderColumn('designation', function ($query, $order) {
                        return pleaseSortMe($query, $order, Employee::select('hr_designation.hr_designation_name')
                            ->join('hr_designation', 'hr_designation.hr_designation_id', '=', 'hr_as_basic_info.as_designation_id')
                            ->whereColumn('hr_as_basic_info.associate_id', 'users.associate_id')
                            ->take(1)
                        );
                    })
                    ->addColumn('unit', function ($pmo) {
                        return isset($pmo->employee->unit->hr_unit_short_name) ? $pmo->employee->unit->hr_unit_short_name : '';
                    })
                    ->filterColumn('unit', function ($query, $keyword) {
                        return $query->whereHas('employee.unit', function ($query) use ($keyword) {
                            $query->where('hr_unit_short_name', 'LIKE', '%' . $keyword . '%');
                        });
                    })
                    ->orderColumn('unit', function ($query, $order) {
                        return pleaseSortMe($query, $order, Employee::select('hr_unit.hr_unit_short_name')
                            ->join('hr_unit', 'hr_unit.hr_unit_id', '=', 'hr_as_basic_info.as_unit_id')
                            ->whereColumn('hr_as_basic_info.associate_id', 'users.associate_id')
                            ->take(1)
                        );
                    })
                    ->addColumn('department', function ($pmo) {
                        return isset($pmo->employee->department->hr_department_name) ? $pmo->employee->department->hr_department_name : '';
                    })
                    ->filterColumn('department', function ($query, $keyword) {
                        return $query->whereHas('employee.department', function ($query) use ($keyword) {
                            $query->where('hr_department_name', 'LIKE', '%' . $keyword . '%');
                        });
                    })
                    ->orderColumn('department', function ($query, $order) {
                        return pleaseSortMe($query, $order, Employee::select('hr_department.hr_department_name')
                            ->join('hr_department', 'hr_department.hr_department_id', '=', 'hr_as_basic_info.as_department_id')
                            ->whereColumn('hr_as_basic_info.associate_id', 'users.associate_id')
                            ->take(1)
                        );
                    })
                    ->addColumn('section', function ($pmo) {
                        return isset($pmo->employee->section->hr_section_name) ? $pmo->employee->section->hr_section_name : '';
                    })
                    ->filterColumn('section', function ($query, $keyword) {
                        return $query->whereHas('employee.section', function ($query) use ($keyword) {
                            $query->where('hr_section_name', 'LIKE', '%' . $keyword . '%');
                        });
                    })
                    ->orderColumn('section', function ($query, $order) {
                        return pleaseSortMe($query, $order, Employee::select('hr_section.hr_section_name')
                            ->join('hr_section', 'hr_section.hr_section_id', '=', 'hr_as_basic_info.as_section_id')
                            ->whereColumn('hr_as_basic_info.associate_id', 'users.associate_id')
                            ->take(1)
                        );
                    })
                    ->rawColumns(['portfolio', 'project_types', 'progress', 'actions'])
                    ->toJson();
            }

            return view('my_project.backend.pages.pmo', [
                'title' => 'Projects Management office',
                'headerColumns' => $this->pmoHeaderColumns(),
            ]);
        } catch (\Throwable $th) {
            return $this->backWithError($th->getMessage());
        }
    }

    public function getUserAsDepartment($id)
    {
        try {
            $departmentId = $id;
            $users = SubDeliverableUser::where('sub_deliverable_id', request()->get('sub_deliverable_id'))->pluck('user_id')->toArray();
            $user = User::permission('project-manage')->first();

            $employees = User::with([
                'employee'
            ])
            ->whereHas('employee', function ($query) use ($departmentId) {
                return $query->where('as_department_id', $departmentId);
            })->whereIn('id', $users)->orderBy("name", "ASC")->get();
            return response()->json((object)['status' => 200, 'data' => (object)[
                'employees' => $employees,
                'user' => $user,
            ]]);
        } catch (\Throwable $th) {
            return response()->json((object)['status' => 500, 'message' => $th->getMessage()]);
        }
    }

    public function assignUserWithPermission(Request $request)
    {
        try {
            User::permission('project-manage')->each(function ($person) {
                $person->syncPermissions(['']);
            });
            $user = User::find($request->user);
            $user->syncPermissions(['project-manage']);
            return response()->json((object)['status' => 200, 'message' => 'User has been assigned successfully.']);
        } catch (\Throwable $th) {
            return response()->json((object)['status' => 500, 'message' => $th->getMessage()]);
        }
    }

    public function getProjects($statuses = '', $response = false)
    {
        $projects = Project::with([
            'departments', 'boards', 'assignUser', 'unit'
        ]);

        if (auth()->user()->hasRole('Sponsor')) {
            $projects->where('sponsor_id', auth()->user()->id);
        } elseif (auth()->user()->hasRole('PM')) {
            $projects->where('assign_to', auth()->user()->id);
        } elseif (auth()->user()->hasRole('Project-Board')) {
            $projects->whereHas('boards', function ($query) {
                return $query->where('member_id', auth()->user()->id);
            });
        } elseif (auth()->user()->hasRole('Department-Head')) {
            $projects->where(function ($query) {
                return $query->whereHas('departments', function ($query) {
                    return $query->where('hr_department_id', auth()->user()->dept_id);
                })
                ->orWhereHas('deliverables.subDeliverables.departments', function ($query) {
                    return $query->where('hr_department_id', auth()->user()->dept_id);
                });
            });
        } elseif (auth()->user()->hasRole('Primary-User')) {
            $projects->whereHas('deliverables.subDeliverables.projectTasks', function ($query) {
                return $query->where('user_id', auth()->user()->id);
            });
        }

        $projects->when(!empty($statuses), function ($query) use ($statuses) {
            return $query->whereIn('status', explode(',', $statuses));
        })
        ->when(!datatableOrdering(), function($query){
            return $query->orderby('id', 'desc');
        });

        if($response){
            return $projects->paginate(30);
        }

        return $projects;
    }

    public function getDatatable($statuses)
    {
        $pms = User::role('PM')->with('employee')->get();
        return DataTables::of($this->getProjects($statuses))
        ->addIndexColumn()
        ->editColumn('indent_no', function($project){
            return '<a title="Project Preview" class="text-primary" onclick="projectPreview($(this))" data-src="'.route('my_project.project-preview', $project->id).'">'.$project->indent_no.'</a>';
        })
        ->editColumn('name', function($project){
            return '<a href="'.url('pms/my-project/'.$project->id).'">'.$project->name.'</a>';
        })
        ->addColumn('responsible_stakeholders', function($project){
            return view('my_project.backend.pages.tools.stakeholders', compact('project'))->render();
        })
        ->filterColumn('responsible_stakeholders', function ($query, $keyword) {
            return $query->whereHas('departments', function ($query) use($keyword) {
                $query->where('hr_department_name', 'LIKE', '%'.$keyword.'%');
            });
        })
        ->editColumn('status', function($project){
            return view('my_project.backend.pages.tools.status', compact('project'))->render();
        })
        ->editColumn('assign_to', function($project) use($pms){
            return view('my_project.backend.pages.tools.assign', compact('project', 'pms'))->render();
        })
        ->filterColumn('assign_to', function ($query, $keyword) {
            return $query->whereHas('assignUser', function ($query) use($keyword) {
                $query->where('name', 'LIKE', '%'.$keyword.'%');
            });
        })
        ->orderColumn('assign_to', function ($query, $order) {
            return pleaseSortMe($query, $order, User::select('users.name')
                ->whereColumn('users.id', 'projects.assign_to')
            );
        })
        ->addColumn('options', function($project){
            return view('my_project.backend.pages.tools.options', compact('project'))->render();
        })
        ->rawColumns(['indent_no', 'name', 'responsible_stakeholders', 'status', 'assign_to', 'options'])
        ->toJson();
    }

    public function headerColumns($value='')
    {
        $array = array(
            ['SL', 'SL', 'text-center'],
            ['indent_no', 'indent_no', 'text-center', 'width: 10% !important'],
            ['name', 'name', '', 'width: 15% !important'],
            ['responsible_stakeholders', 'responsible_stakeholders', '', 'width: 15% !important'],
        );

        if(auth()->user()->hasPermissionTo('project-manage-approval')){
            array_push($array, [
                'status', 'status', 'text-center', 'width: 20% !important'
            ]);
        }

        if(auth()->user()->hasPermissionTo('project-manage-assign-to')){
            array_push($array, [
                'assign_to', 'assign_to', 'text-center', 'width: 20% !important'
            ]);
        }

        array_push($array, [
            'options', 'options', 'text-center', 'width: 25% !important'
        ]);

        return $array;
    }

    public function index()
    {
        if (!Auth::user()->hasAnyRole(['Super Admin', 'Management', 'PMO', 'Sponsor', 'Project-Board'])) {
            return redirect()->route('my_project.grid');
        }

        try {
            if (request()->ajax()) {
                return $this->getDatatable('pending');
            }

            return view('my_project.backend.pages.index', [
                'title' => "Waiting For Approval",
                'headerColumns' => $this->headerColumns()
            ]);
        } catch (\Throwable $th) {
            return $this->backWithError($th->getMessage());
        }
    }

    public function projectOngoingList()
    {
        if (!Auth::user()->hasAnyRole(['Super Admin', 'Management', 'PMO', 'Sponsor', 'PM', 'Primary-User', 'Project-Board'])) {
            return redirect()->route('my_project.grid');
        }

        try {
            if (request()->ajax()) {
                return $this->getDatatable('approved');
            }

            return view('my_project.backend.pages.index', [
                'title' => "Ongoing Projects",
                'headerColumns' => $this->headerColumns()
            ]);
        } catch (\Throwable $th) {
            return $this->backWithError($th->getMessage());
        }
    }

    public function projectDraftList()
    {
        if (!Auth::user()->hasAnyRole(['Super Admin', 'Management', 'PMO', 'Project-Board'])) {
            return redirect()->route('my_project.grid');
        }

        try {
            if (request()->ajax()) {
                return $this->getDatatable('waiting_for_submit');
            }

            return view('my_project.backend.pages.index', [
                'title' => "Draft Projects",
                'headerColumns' => $this->headerColumns()
            ]);
        } catch (\Throwable $th) {
            return $this->backWithError($th->getMessage());
        }
    }

    public function projectHoldList()
    {
        if (!Auth::user()->hasAnyRole(['Super Admin', 'Management', "PMO", 'Sponsor', 'Project-Board'])) {
            return redirect()->route('my_project.grid');
        }
        try {
            if (request()->ajax()) {
                return $this->getDatatable('halt');
            }

            return view('my_project.backend.pages.index', [
                'title' => "Halt Projects",
                'headerColumns' => $this->headerColumns()
            ]);
        } catch (\Throwable $th) {
            return $this->backWithError($th->getMessage());
        }
    }

    public function projectPlannedList()
    {
        if (!Auth::user()->hasAnyRole(['Super Admin', 'Management', "PMO", 'Sponsor', 'Project-Board'])) {
            return redirect()->route('my_project.grid');
        }
        try {
            if (request()->ajax()) {
                return $this->getDatatable('planned');
            }

            return view('my_project.backend.pages.index', [
                'title' => "Planned Projects",
                'headerColumns' => $this->headerColumns()
            ]);
        } catch (\Throwable $th) {
            return $this->backWithError($th->getMessage());
        }
    }

    public function projectReapprovalList()
    {
        if (!Auth::user()->hasAnyRole(['Super Admin', 'Management', "PMO", 'Sponsor', 'Project-Board'])) {
            return redirect()->route('my_project.grid');
        }
        try {
            if (request()->ajax()) {
                return $this->getDatatable('reapproval');
            }

            return view('my_project.backend.pages.index', [
                'title' => "Re-Approval Projects",
                'headerColumns' => $this->headerColumns()
            ]);
        } catch (\Throwable $th) {
            return $this->backWithError($th->getMessage());
        }
    }

    public function projectAssignTo(Request $request, Project $project)
    {
        try {

            DB::beginTransaction();

            $project->update(['assign_to' => $request->assign_to]);
            //notification
            $message = '<span class="notification-links" data-src="' . route('my_project.my-project.view', $project->id) . '" data-title="Project Details">Project: ' . $project->name . '. You have assigned a new project. Please have a look.</span>';

            CreateOrUpdateNotification('', $request->assign_to, $message, 'unread', '', '');
            //end

            DB::commit();
            return response()->json((object)[
                'status' => 200,
                'message' => 'Project updated successfully'
            ]);
        } catch (\Throwable $th) {
            DB::rollback();
            return response()->json($th->getMessage());
        }
    }

    public function projectDetails($id)
    {
        try{
            return response()->json([
                'success' => true,
                'project' => Project::with([

                ])->findOrFail($id)
            ]);
        } catch (\Throwable $th) {
            return response()->json([
                'success' => false,
                'message' => $th->getMessage()
            ]);
        }
    }

    public function grid()
    {
        if(request()->has('update-project-status')){
            DB::beginTransaction();
            try {
                $projects = Project::with([
                    'deliverables.subDeliverables.projectTasks'
                ])->get();
                if($projects->count() > 0){
                    foreach($projects as $key => $project){
                        $project->status_at = getProjectProgress($project, 'project');
                        $project->save();

                        if($project->deliverables->count() > 0){
                            foreach($project->deliverables as $key => $deliverable){
                                $deliverable->status_at = getProjectProgress($deliverable, 'phase');
                                $deliverable->save();

                                if($deliverable->subDeliverables->count() > 0){
                                    foreach($deliverable->subDeliverables as $key => $subDeliverable){
                                        $subDeliverable->status_at = getProjectProgress($subDeliverable, 'milestone');
                                        $subDeliverable->save();
                                    }
                                }
                            }
                        }
                    }
                }

                DB::commit();
            } catch (\Throwable $th) {
                DB::rollback();
                return $th->getMessage();
            }
        }

        try {
            $data = [
                'title' => 'My Projects',
                'projects' => $this->getProjects('', true)
            ];

            return view('my_project.backend.pages.index-grid', $data);
        } catch (\Throwable $th) {
            return $this->backWithError($th->getMessage());
        }
    }

    public function projectStatus($id)
    {
        $project = Project::with([
            'deliverables.subDeliverables.projectTasks', 'boards.member', 'holidays'
        ])->findOrFail($id);

        if (!Auth::user()->hasRole('Super Admin') && !Auth::user()->hasAnyPermission(['project-manage', 'pmo', 'quotations-approval-list'])) {
            return redirect()->route('my_project.my-project.show', $project->id);
        }

        $products = DB::table('pms.goods_received_items_stock_in as gris')
        ->join('pms.goods_received_items as gri', 'gris.goods_received_item_id', '=', 'gri.id')
        ->join('pms.goods_received_notes as grn', 'gri.goods_received_note_id', '=', 'grn.id')
        ->join('pms.purchase_orders as po', 'grn.purchase_order_id', '=', 'po.id') // Corrected 'p.id' to 'po.id'
        ->join('pms.purchase_order_items as poi', function($join) {
            $join->on('po.id', '=', 'poi.po_id')->on('gri.product_id', '=', 'poi.product_id');
        })
        ->join('pms.products as p', 'gri.product_id', '=', 'p.id')
        ->where('gris.depreciation_status', '<>', 1)
        ->where('gris.is_grn_complete', 'yes')
        ->where('poi.cwip_asset_account_id','>',0)
        ->where('po.project_id', $id)
        ->selectRaw(
            "gris.id, gris.received_qty as qty, gris.total_amount as value,gri.product_id, p.name, p.sku, p.category_id, p.product_unit_id,
         poi.cwip_asset_account_id,grn.grn_date,grn.grn_reference_no as grn_no,po.reference_no as po_no,po.hr_unit_id as unit_id,grn.purchase_order_id,p.depreciation_rate,po.cost_centre_id"
         )
        ->get();

        $cwip_accounts = DB::table('pms.chart_of_accounts')
        ->whereNotNull('cwip_coa_id')
        ->selectRaw("id,cwip_coa_id,account_group_id,depreciation_rate,CONCAT_WS('_',account_group_id,cwip_coa_id) as group_key")
        ->get()->keyBy('group_key');
        
        $product_data = [];
        foreach ($products as $product) {
            $dept_id = CostCentre::find($product->cost_centre_id);
            $product_data[] = (object) [
                'gris_id' => $product->id,
                'po_id' => $product->purchase_order_id,
                'unit_id' => $product->unit_id,
                'product_id' => $product->product_id,
                'sku' => $product->sku,
                'product_unit_id' => $product->product_unit_id,
                'cwip_account_id'   => $product->cwip_asset_account_id,
                'asset_account_id'  => $cwip_accounts['137_'.$product->cwip_asset_account_id]->id ?? null,
                'expense_account_id'  => $cwip_accounts['185_'.$product->cwip_asset_account_id]->id ?? null,
                'accumulated_account_id'  => $cwip_accounts['138_'.$product->cwip_asset_account_id]->id ?? null,
                'cost_center_id'    => $product->cost_centre_id,
                'hr_location_id'    => null,
                'subject_type'    => 'Department',
                'subject_id'    => $dept_id ? $dept_id->hr_department_id : null,
                'depreciation_rate'    => $cwip_accounts['138_'.$product->cwip_asset_account_id]->depreciation_rate ?? 0,
                'qty'    => $product->qty,
                'value'    => $product->value,
                'assign_date'    => date('Y-m-d')
            ];
        }

        // return $product_data;

        try {
            $title = $project->name . ' ' . 'Status';
            $deliverables = $project->deliverables;
            $percentageData = json_encode(array_values(getChartColors($project, $project->start_date, $project->end_date, 'project')));

            return view('my_project.backend.pages.project-status', compact('title', 'project', 'deliverables', 'percentageData', 'id', 'product_data'));
        } catch (\Throwable $th) {
            return $this->backWithError($th->getMessage());
        }
    }

    public function projectStatusPercentage($project)
    {
        $tasks = ProjectTask::whereHas('subDeliverable.deliverable', function ($query) use ($project) {
            return $query->where('project_id', $project->id);
        })->get();
        $task_count = $tasks->count();

        $done = $tasks->where('status', 'done')->count();
        $delay = $tasks->where('status', '!=', 'done')
                       ->where('end_time_line', '<', date('Y-m-d'))
                       ->count();
        $ongoing = $tasks->where('initiate_time_line', '<=', date('Y-m-d'))
                         ->where('end_time_line', '>=', date('Y-m-d'))
                         ->where('status', '!=', 'done')
                         ->count();
        $upcoming = $tasks->where('status', '!=', 'done')
                          ->where('initiate_time_line', '>', date('Y-m-d'))
                          ->count();

        return [
            ($task_count > 0 && $done > 0 ? systemDoubleValue(($done * 100) / $task_count, 2) : 0),
            ($task_count > 0 && $delay > 0 ? systemDoubleValue(($delay * 100) / $task_count, 2) : 0),
            ($task_count > 0 && $ongoing > 0 ? systemDoubleValue(($ongoing * 100) / $task_count, 2) : 0),
            ($task_count > 0 && $upcoming > 0 ? systemDoubleValue(($upcoming * 100) / $tasks->count(), 2) : 0)
        ];
    }

    public function projectSubmit(Project $project)
    {
        try {
            DB::beginTransaction();

            $project->status = "pending";
            $project->save();
            $notification = [
                'message' => 'Project has been submit successfully.',
                'alert-type' => 'success'
            ];

            //send notification to sponsor
            $message = '<span class="notification-links" data-src="' . route('my_project.my-project.view', $project->id) . '" data-title="Project Details">Project: ' . $project->name . '.Watting for Approval.</span>';

            CreateOrUpdateNotification('', $project->sponsor_id, $message, 'unread', 'send-to-sponsor', '');

            DB::commit();

            return redirect()->route("my_project.grid")->with($notification);
        } catch (\Throwable $th) {
            DB::rollback();
            return $this->backWithError($th->getMessage());
        }
    }

    public function projectView(Project $project)
    {
        try {
            $title = 'Project Details View';
            $body = View::make(
                'my_project.backend.pages.project-view',
                ['project' => $project, 'title' => $title]
            );

            return $body->render();
        } catch (\Throwable $th) {
            return $this->backWithError($th->getMessage());
        }
    }

    public function myProjectView($id)
    {
        try {
            $data = [
                'title' => 'Project Details View',
                'project' => Project::with([
                    'portfolio',
                    'program',
                    'sponsor',
                    'unit',
                    'scopes',
                    'leadDepartments',
                    'departments',
                    'boards.member',
                    'deliverables',
                    'goals'
                ])->findOrFail($id)
            ];

            return view('my_project.backend.pages.project-preview', $data);
        } catch (\Throwable $th) {
            return $this->backWithError($th->getMessage());
        }
    }

    public function generateProjectData($project, $section = false)
    {
        $data = [
            'status' => 'new',
            'section' => $section ? $section : 1,
            'action' => 'save'
        ];
        if(isset($project->id)){
            $data['status'] = 'old';
            $data['portfolio_id'] = $project->portfolio_id;
            $data['program_id'] = $project->program_id;
            $data['project_weightage'] = $project->project_weightage;
            $data['sponsor_id'] = $project->sponsor_id;
            $data['unit_id'] = $project->unit_id;
            $data['type'] = $project->type;
            $data['requisition_tolerance'] = $project->requisition_tolerance;
            $data['days_tolerance'] = $project->days_tolerance;
            $data['name'] = $project->name;
            $data['budget'] = systemMoneyFormat($project->budget);
            $data['project_objective'] = $project->project_objective;
            $data['team'] = $project->department_id;
            $data['start_date'] = $project->start_date;
            $data['end_date'] = $project->end_date;

            $data['scope'] = $project->scopes->pluck('scope')->toArray();
            $data['risk'] = json_decode($project->risk, true);
            $data['department'] = $project->departments->pluck('hr_department_id')->toArray();
            $data['project_boards'] = $project->boards->pluck('member_id')->toArray();

            $data['deliverables'] = $project->deliverables->count() > 0 ? $project->deliverables : false;

            if($project->holidays->count() > 0){
                foreach($project->holidays as $key => $holiday){
                    $data['holiday_titles'][] = $holiday->title;
                    $data['holiday_from'][] = $holiday->from;
                    $data['holiday_to'][] = $holiday->to;
                }
            }

            $data['working_days'] = $project->workingDays->pluck('day');
            $data['holidays'] = projectHolidays($project);
        }else{
            $unfinished = UserUnfinishedProject::where('user_id', auth()->user()->id)->first();
            if(isset($unfinished->id)){
                $unfinished = json_decode($unfinished->project, true);
                foreach($unfinished as $key => $value){
                    $data[$key] = ($key == 'budget' ? systemMoneyFormat($value) : $value);
                }

                $section = ($section ? $section : $data['section']);

                if($section == 2){
                    $type = ProjectType::where('type', $data['type'])->first();
                    $data['risk'] = (isset($data['risk']) && count($data['risk']) > 0 ? $data['risk'] : (isset($type->id) ? json_decode($type->risks, true) : []));
                }

                if($section == 3){
                    if(!isset($data['holiday_titles'][0])){
                        $holidays = getHolidays(true, $data['start_date'], $data['end_date']);
                        if(isset($holidays[0])){
                            foreach($holidays as $key => $holiday){
                                $data['holiday_titles'][] = $holiday->name;
                                $data['holiday_from'][] = $holiday->from;
                                $data['holiday_to'][] = $holiday->to;
                            }
                        }
                    }
                }

                if($section == 4){
                    $type = ProjectType::where('type', $data['type'])->first();
                    $phases = (isset($type->phases) ? json_decode($type->phases, true) : []);
                    if(!isset($data['deliverables_name'][0]) && isset($phases[0])){
                        foreach($phases as $key => $phase){
                            $data['deliverables_name'][$key] = $phase;
                            $data['weightage'][$key] = 0;
                            $data['days'][$key] = 1;
                            $data['d_start_date'][$key] = (isset($data['start_date']) ? $data['start_date']  : '');
                            $data['d_end_date'][$key] = (isset($data['end_date']) ? $data['end_date']  : '');
                            $data['d_budget'][$key] = 0;
                        }
                    }
                }
            }

            $data['holidays'] = getHolidays(true, (isset($data['start_date']) ? $data['start_date'] : false), (isset($data['end_date']) ? $data['end_date'] : false))->pluck('date')->toArray();
        }

        return $data;
    }

    public function create()
    {
        // return $this->generateProjectData(null);
        if(request()->has('reset-unfinished-project')){
            UserUnfinishedProject::where('user_id', auth()->user()->id)->delete();
            return redirect('pms/my-project/create');
        }

        try {
            $title = 'Project Create';
            $project = null;
            $departments = Department::orderBy("hr_department_name", "ASC")->get();
            $teams = Unit::where('hr_unit_status', true)->get();
            $projectTypes = ProjectType::where('status', true)->get();
            $objectives = ProjectObjective::where('status', 1)->get();
            $sponsors = \App\User::role('Sponsor')->get();
            $boardMembers = \App\User::role('Project-Board')->get();
            $portfolios = Portfolio::all();
            $programs = Program::all();

            $holidays = getHolidays(true);
            $projectData = $this->generateProjectData(null);

            $categories = Category::has('category')
            ->whereHas('products', function($query){
                return $query->where('is_final_asset', 1);
            })->get();

            $finalAssets = Product::with('attributes.attributeOption.attribute')
            ->where('is_final_asset', 1)
            ->get();

            return view('my_project.backend.pages.ssg-form', compact('title', 'project', 'departments', 'teams', 'projectTypes', 'objectives', 'sponsors', 'boardMembers', 'portfolios', 'programs', 'holidays', 'projectData', 'categories', 'finalAssets'));
        } catch (\Throwable $th) {
            return $this->backWithError($th->getMessage());
        }
    }

    public function getProgram($id)
    {
        try{
            $programData = $this->generateProjectData(Project::find(request()->get('project_id')));
            $program_id = (isset($programData['program_id']) ? $programData['program_id'] : 0);
            $portfolio = Portfolio::find($id);
            $programs = Program::when(isset($portfolio->id), function($query) use($portfolio){
                return $query->where('portfolio_id', $portfolio->id);
            })->get();

            if (isset($programs[0])) {
                $data = '<option value="0" '.($program_id == 0 ? 'selected' : '').'>Select One</option>';
                foreach ($programs as $values) {
                    $data .= '<option  value="' . $values->id . '" data-portfolio="' . $values->portfolio_id . '" '.($program_id == $values->id ? 'selected' : '').'>' . $values->name . '</option>';
                }

                return response()->json([
                    'success' => true,
                    'start_date' => isset($portfolio->start_date) ? $portfolio->start_date : false,
                    'end_date' => isset($portfolio->end_date) ? $portfolio->end_date : false,
                    'programs' => $data
                ]);
            }
        }catch (\Throwable $th) {
            return response()->json([
                'success' => false,
                'start_date' => false,
                'end_date' => false,
                'programs' => []
            ]);
        }
    }

    public function getTypes($id)
    {
        $programData = $this->generateProjectData(Project::find(request()->get('project_id')));
        $type = (isset($programData['type']) ? $programData['type'] : '');
        $program = Program::find($id);
        $sumOfBudget = Project::whereIn('program_id', [$id])->sum('budget');
        $sumOfWeighage = Project::whereIn('program_id', [$id])->sum('project_weightage');
        $maxBudget = (((isset($program->budget) ? $program->budget : 0) - $sumOfBudget) > 0 ? ((isset($program->budget) ? $program->budget : 0) - $sumOfBudget) : 0);
        $maxWeighage = ((100 - $sumOfWeighage) > 0 ? (100 - $sumOfWeighage) : 0);

        $programTypes = ProjectType::when(isset($program->id), function($query) use($program){
            return $query->whereHas('programs', function($query) use($program){
                return $query->where('program_id', $program->id);
            });
        })->get();

        if (isset($programTypes[0])) {
            $types = '<option value="0" data-risks="" data-phases="">Select One</option>';
            foreach ($programTypes as $values) {
                $types .= '<option value="' . $values->type . '"  data-risks="' . implode('|', !empty($values->risks) ? json_decode($values->risks, true) : []) . '" data-phases="' . implode('|', !empty($values->phases) ? json_decode($values->phases, true) : []) . '" '.($values->type == $type ? 'selected' : '').'>' . $values->type . '</option>';
            }

            return response()->json([
                'success' => true,
                'types' => $types,
                'start_date' => isset($program->start_date) ? $program->start_date : false,
                'end_date' => isset($program->end_date) ? $program->end_date : false,
                'max_budget' => $maxBudget,
                'max_weighage' => $maxWeighage
            ]);
        }
    }

    public function validations(Request $request)
    {
        if (request()->get('section') == 1) {
            $request->validate([
                'name' => ['required'],
                'type' => ['required'],
                'project_weightage' => ['required'],
                'project_objective' => ['required'],
                'sponsor_id' => ['required'],
                'unit_id' => ['required'],
                'budget' => ['required'],
                'requisition_tolerance' => ['required'],
                'days_tolerance' => ['required'],
                'scope' => ['required'],
                'scope.*' => ['required'],
            ]);
        } elseif (request()->get('section') == 2) {
            $request->validate([
                'team' => ['required'],
                'start_date' => ['required'],
                'end_date' => ['required'],
                'project_boards' => ['required'],
                'project_boards.*' => ['required'],
                'department' => ['required'],
                'department.*' => ['required'],
            ]);
        } elseif (request()->get('section') == 3){
            $request->validate([
                'working_days' => ['required'],
                'working_days.*' => ['required'],
                'holiday_titles.*' => ['required'],
                'holiday_from.*' => ['required'],
                'holiday_to.*' => ['required'],
            ]);
        } elseif (request()->get('section') == 4) {
            $projectData = $this->generateProjectData(Project::find(request()->get('project_id')));
            if($projectData['status'] == 'new'){
                $request->validate([
                    'deliverables_name' => ['required'],
                    'deliverables_name.*' => ['required'],
                    'weightage' => ['required'],
                    'weightage.*' => ['required'],
                    'd_start_date' => ['required'],
                    'd_start_date.*' => ['required'],
                    'd_end_date' => ['required'],
                    'd_end_date.*' => ['required'],
                ]);
            } else{
                $request->validate([
                    'd_id' => ['required'],
                    'd_id.*' => ['required'],
                    'old_deliverables_name' => ['required'],
                    'old_deliverables_name.*' => ['required'],
                    'old_weightage' => ['required'],
                    'old_weightage.*' => ['required'],
                    'old_d_start_date' => ['required'],
                    'old_d_start_date.*' => ['required'],
                    'old_d_end_date' => ['required'],
                    'old_d_end_date.*' => ['required'],
                ]);
            }
        } elseif (request()->get('section') == 5){
            $request->validate([
                'goal_names' => ['required'],
                'goal_names.*' => ['required'],
                'goal_descriptions' => ['required'],
                'goal_descriptions.*' => ['required'],
                'goal_expectations' => ['required'],
                'goal_expectations.*' => ['required'],
            ]);
        }else{
            return response()->json([
                'success' => false,
                'message' => "Something went wrong!"
            ]);
        }

        return response()->json([
            'success' => true,
        ]);
    }

    public function store(Request $request)
    {
        if (!empty($request->program_id)) {
            $projectsWeightage = Project::where('program_id', $request->program_id)->sum('project_weightage');
            $total_weightage = $projectsWeightage + $request->project_weightage;
            if ($total_weightage > 100) {
                return response()->json([
                    'success' => false,
                    'message' => 'Weightage may not be greater then '.(100-$projectsWeightage)
                ]);
            }
        }

        DB::beginTransaction();
        try {
            $temp = true;
            if($request->section >= 4 && $request->action == 'next'){
                $temp = false;
            }

            if($temp){
                if($request->action == 'next'){
                    $request->merge(['section' => $request->section+1]);
                }elseif($request->action == 'previous' && $request->section > 1){
                    $request->merge(['section' => $request->section-1]);
                }

                $request->merge(['budget' => (!empty($request->budget) ? str_replace(',', '', $request->budget) : 0)]);

                UserUnfinishedProject::updateOrCreate([
                    'user_id' => auth()->user()->id
                ], [
                    'project' => json_encode($request->all())
                ]);

                DB::commit();
                return response()->json([
                    'success' => true,
                    'message' => "Information saved as Draft successfully.",
                    'project_data' => $this->generateProjectData(0, $request->section),
                    'url' => false
                ]);
            }else{
                $unit = \App\Models\Hr\Unit::find($request->unit_id);

                $project = new Project();
                $project->portfolio_id = $request->portfolio_id;
                $project->program_id = $request->program_id;
                $project->sponsor_id = $request->sponsor_id;
                $project->indent_no = uniqueCode(15, 'PR-'.date('y', strtotime(date('Y-m-d'))).'-'.$unit->hr_unit_short_name.'-', 'pms.projects', 'id');
                $project->name = $request->name;
                $project->short_name = $request->short_name;
                $project->work_location = $unit->hr_unit_name;
                $project->project_objective = $request->project_objective;
                $project->items_dimension = $unit->hr_unit_name;
                $project->type = $request->type;
                $project->initial_budget = (!empty($request->budget) ? str_replace(',', '', $request->budget) : 0);
                $project->budget = (!empty($request->budget) ? str_replace(',', '', $request->budget) : 0);
                $project->assign_to = auth()->user()->id;

                $project->requisition_tolerance = $request->requisition_tolerance;
                $project->days_tolerance = $request->days_tolerance;
                $project->department_id = $request->team;
                $project->risk = json_encode($request->risk);
                $project->initial_start_date = $request->start_date;
                $project->initial_end_date = $request->end_date;
                $project->start_date = $request->start_date;
                $project->end_date = $request->end_date;
                $project->approved_by = $request->status ? auth()->user()->id : null;
                $project->unit_id = $request->unit_id;
                $project->project_weightage = $request->project_weightage;
                $project->final_asset_id = $request->final_asset_id;
                $project->save();

                if (isset($request->scope[0])) {
                    foreach ($request->scope as $scope) {
                        ProjectScope::create([
                            'project_id' => $project->id,
                            'scope' => $scope,
                        ]);
                    }
                }

                if (isset($request->deliverables_name) && is_array($request->deliverables_name)) {
                    foreach ($request->deliverables_name as $key => $item) {
                        $deliverable = new Deliverables();
                        $deliverable->project_id = $project->id;
                        $deliverable->name = $request->deliverables_name[$key];
                        $deliverable->weightage = (isset($request->weightage[$key]) && !empty($request->weightage[$key]) ? $request->weightage[$key] : 0);
                        $deliverable->start_at = (isset($request->d_start_date[$key]) && !empty($request->d_start_date[$key]) ? $request->d_start_date[$key] : $project->start_date);
                        $deliverable->end_at = (isset($request->d_end_date[$key]) && !empty($request->d_end_date[$key]) ? $request->d_end_date[$key] : $project->start_date);
                        $deliverable->budget = (isset($request->d_budget[$key]) && !empty($request->d_budget[$key]) ? str_replace(',', '', $request->d_budget[$key])  : 0);
                        $deliverable->save();
                    }
                }

                if (isset($request->working_days) && is_array($request->working_days) && count($request->working_days)) {
                    foreach ($request->working_days as $key => $working_day) {
                        ProjectWorkingDay::create([
                            'project_id' => $project->id,
                            'day' => $working_day,
                        ]);
                    }
                }

                if (isset($request->holiday_titles[0])) {
                    foreach ($request->holiday_titles as $key => $value) {
                        if (!empty($value)) {
                            ProjectHoliday::create([
                                'project_id' => $project->id,
                                'title' => $request->holiday_titles[$key],
                                'from' => $request->holiday_from[$key],
                                'to' => $request->holiday_to[$key],
                            ]);
                        }
                    }
                }

                // if (isset($request->goal_names[0])) {
                //     foreach ($request->goal_names as $key => $value) {
                //         if (!empty($value)) {
                //             ProjectGoal::create([
                //                 'project_id' => $project->id,
                //                 'goal' => $request->goal_names[$key],
                //                 'description' => $request->goal_descriptions[$key],
                //                 'expectation' => $request->goal_expectations[$key],
                //             ]);
                //         }
                //     }
                // }

                if (isset($request->project_boards[0])) {
                    foreach ($request->project_boards as $key => $member_id) {
                        ProjectBoard::create([
                            'project_id' => $project->id,
                            'member_id' => $member_id
                        ]);

                        $message = '<span class="notification-links" data-src="' . route('my_project.my-project.view', $project->id) . '" data-title="Project Details">You have been selected as a Board member of the Project ' . $project->name . '</span>';

                        CreateOrUpdateNotification('', $member_id, $message, 'unread', '', '');
                    }
                }

                if (isset($request->sponsor_id)) {
                    $message = '<span class="notification-links" data-src="' . route('my_project.my-project.view', $project->id) . '" data-title="Project Details">You have been selected as a sponsor of the Project ' . $project->name . '</span>';
                    CreateOrUpdateNotification('', $request->sponsor_id, $message, 'unread', '', '');
                }

                $project->departments()->sync($request->department);

                UserUnfinishedProject::where('user_id', auth()->user()->id)->delete();

                DB::commit();
                session()->flash('message', 'Project Saved Successfully.');
                session()->flash('alert-type', 'success');
                return response()->json([
                    'success' => true,
                    'url' => route('my_project.my-project.show', $project->id)
                ]);
            }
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
        $project = Project::findOrFail($id);
        try {
            $title = 'View Project ' . $project->name;
            return view('my_project.backend.pages.project-show', compact('title', 'project'));
        } catch (\Throwable $th) {
            return $this->backWithError($th->getMessage());
        }
    }

    public function edit($id)
    {
        $project = Project::findOrFail($id);
        // return $projectData = $this->generateProjectData($project, request()->has('section') ? request()->get('section') : 1);
        try {
            $title = 'Project Edit';
            $departments = Department::all();
            $teams = Unit::where('hr_unit_status', true)->get();
            $projectTypes = ProjectType::where('status', true)->get();
            $objectives = ProjectObjective::where('status', 1)->get();
            $sponsors = \App\User::role('Sponsor')->get();
            $boardMembers = \App\User::role('Project-Board')->get();
            $portfolios = Portfolio::all();
            $programs = Program::all();
            $holidays = $project->holidays;

            $projectData = $this->generateProjectData($project, request()->has('section') ? request()->get('section') : 1);

            $categories = Category::has('category')
            ->whereHas('products', function($query){
                return $query->where('is_final_asset', 1);
            })->get();

            $finalAssets = Product::with('attributes.attributeOption.attribute')
            ->where('is_final_asset', 1)
            ->get();

            return view('my_project.backend.pages.ssg-form', compact('title', 'project', 'departments', 'teams', 'projectTypes', 'objectives', 'sponsors', 'boardMembers', 'portfolios', 'programs', 'holidays', 'projectData', 'categories', 'finalAssets'));
        } catch (\Throwable $th) {
            return $this->backWithError($th->getMessage());
        }
    }

    public function projectDepartment(Project $project)
    {
        try {
            $departmentIds = [];
            foreach ($project->departments as $item) {
                $departmentIds[] = $item->hr_department_id;
            }
            return response()->json((object)['status' => 200, 'value' => $departmentIds]);
        } catch (\Throwable $th) {
            return response()->json($th->getMessage());
        }
    }

    public function projectBoards(Project $project)
    {
        try {
            return response()->json((object)['status' => 200, 'value' => $project->boards->pluck('member_id')->toArray()]);
        } catch (\Throwable $th) {
            return response()->json($th->getMessage());
        }
    }

    public function update(Request $request, $id)
    {
        DB::beginTransaction();
        try {
            $project = Project::findOrFail($id);

            if (!empty($request->program_id)) {
                $projectsWeightage = Project::whereNotIn('id', [$id])->where('program_id', $request->program_id)->sum('project_weightage');
                $total_weightage = $projectsWeightage + $request->project_weightage;
                if ($total_weightage > 100) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Weightage may not be greater then 100'
                    ]);
                }
            }

            $project->portfolio_id = $request->portfolio_id;
            $project->program_id = $request->program_id;
            $project->sponsor_id = $request->sponsor_id;
            $project->name = $request->name;
            $project->short_name = $request->short_name;
            $project->project_objective = $request->project_objective;
            $project->project_weightage = $request->project_weightage;
            $project->department_id = $request->team;
            $project->risk = json_encode($request->risk);
            $project->type = $request->type;
            $project->budget = (!empty($request->budget) ? str_replace(',', '', $request->budget) : 0);
            $project->initial_budget = (!empty($request->budget) ? str_replace(',', '', $request->budget) : 0);
            $project->initial_start_date = $request->start_date;
            $project->initial_end_date = $request->end_date;
            $project->start_date = $request->start_date;
            $project->end_date = $request->end_date;
            $project->unit_id = $request->unit_id;
            $project->requisition_tolerance = $request->requisition_tolerance;
            $project->days_tolerance = $request->days_tolerance;
            $project->save();

            //Risks & Phase Update based
            $projectType = ProjectType::where('type', $project->type)->first();
            if(isset($projectType->id)){
                $existRisksArray = json_decode($projectType->risks);
                $existPhaseArray = json_decode($projectType->phases);

                if (is_array($request->risk) || is_array($request->deliverables_name)) {
                    $riskDiff = array_diff($request->risk, json_decode($projectType->risks));
                    foreach ($riskDiff as $arr) {
                        array_push($existRisksArray, $arr);
                    }

                    $phaseDiff = array_diff($request->deliverables_name != '' ? $request->deliverables_name : $request->old_deliverables_name, json_decode($projectType->phases));

                    foreach ($phaseDiff as $arr) {
                        array_push($existPhaseArray, $arr);
                    }
                }

                $projectType->update([
                    'risks' => json_encode($existRisksArray),
                    'phases' => json_encode($existPhaseArray)
                ]);
            }
            //Ends

            ProjectScope::where('project_id', $project->id)->delete();
            if (isset($request->scope[0])) {
                foreach ($request->scope as $scope) {
                    ProjectScope::create([
                        'project_id' => $project->id,
                        'scope' => $scope,
                    ]);
                }
            }

            if (isset($request->d_id) && is_array($request->d_id) && count($request->d_id)) {
                foreach ($request->d_id as $key => $d_id) {
                    $deliverable = Deliverables::findOrFail($d_id);
                    $deliverable->project_id = $project->id;
                    $deliverable->name = $request->old_deliverables_name[$d_id];
                    $deliverable->weightage = $request->old_weightage[$d_id];
                    $deliverable->start_at = $request->old_d_start_date[$d_id];
                    $deliverable->end_at = $request->old_d_end_date[$d_id];
                    $deliverable->budget = (isset($request->old_d_budget[$d_id]) && !empty($request->old_d_budget[$d_id]) ? str_replace(',','',$request->old_d_budget[$d_id])  : 0);
                    $deliverable->save();
                }
            }

            if (isset($request->deliverables_name[0])) {
                foreach ($request->deliverables_name as $key => $item) {
                    $deliverable = new Deliverables();
                    $deliverable->project_id = $project->id;
                    $deliverable->name = $request->deliverables_name[$key];
                    $deliverable->weightage = $request->weightage[$key];
                    $deliverable->start_at = $request->d_start_date[$key];
                    $deliverable->end_at = $request->d_end_date[$key];
                    $deliverable->budget = (isset($request->d_budget[$key]) && !empty($request->d_budget[$key]) ? str_replace(',','',$request->d_budget[$key])  : 0);
                    $deliverable->save();
                }
            }

            ProjectWorkingDay::where('project_id', $project->id)->forceDelete();
            if (isset($request->working_days) && is_array($request->working_days) && count($request->working_days)) {
                foreach ($request->working_days as $key => $working_day) {
                    ProjectWorkingDay::create([
                        'project_id' => $project->id,
                        'day' => $working_day,
                    ]);
                }
            }

            ProjectHoliday::where('project_id', $project->id)->forceDelete();
            if (isset($request->holiday_titles[0])) {
                foreach ($request->holiday_titles as $key => $value) {
                    if (!empty($value)) {
                        ProjectHoliday::create([
                            'project_id' => $project->id,
                            'title' => $request->holiday_titles[$key],
                            'from' => $request->holiday_from[$key],
                            'to' => $request->holiday_to[$key],
                        ]);
                    }
                }
            }

            // ProjectGoal::where('project_id', $project->id)
            //     ->whereNotIn('id', (isset($request->old_goal_id) && is_array($request->old_goal_id) && count($request->old_goal_id) > 0 ? $request->old_goal_id : []))->delete();

            // if (isset($request->old_goal_id) && is_array($request->old_goal_id) && count($request->old_goal_id) > 0) {
            //     foreach ($request->old_goal_id as $goal_id) {
            //         if (!empty($request->old_goal_names[$goal_id])) {
            //             ProjectGoal::where('id', $goal_id)
            //                 ->update([
            //                     'goal' => $request->old_goal_names[$goal_id],
            //                     'description' => $request->old_goal_descriptions[$goal_id],
            //                     'expectation' => $request->old_goal_expectations[$goal_id],
            //                 ]);
            //         }
            //     }
            // }

            // if (isset($request->goal_names[0])) {
            //     foreach ($request->goal_names as $key => $value) {
            //         if (!empty($value)) {
            //             ProjectGoal::create([
            //                 'project_id' => $project->id,
            //                 'goal' => $request->goal_names[$key],
            //                 'description' => $request->goal_descriptions[$key],
            //                 'expectation' => $request->goal_expectations[$key],
            //             ]);
            //         }
            //     }
            // }

            ProjectBoard::where('project_id', $project->id)
                ->when(isset($request->project_boards[0]), function ($query) use ($request) {
                    return $query->whereNotIn('member_id', $request->project_boards);
                })
                ->delete();

            if (isset($request->project_boards[0])) {
                foreach ($request->project_boards as $key => $member_id) {
                    ProjectBoard::updateOrCreate([
                        'project_id' => $project->id,
                        'member_id' => $member_id
                    ]);
                }
            }

            $project->departments()->sync($request->department);

            DB::commit();

            if($request->section == 4 && $request->action == 'next'){
                session()->flash('message', 'Project Updated Successfully.');
                session()->flash('alert-type', 'success');
            }

            $section = $request->section;
            if($request->action == 'next'){
                $section = $request->section+1;
            }elseif($request->action == 'previous' && $request->section > 1){
                $section = $request->section-1;
            }

            $url = false;
            if($request->section == 4 && $request->action == 'next'){
                $url = route('my_project.my-project.show', $project->id);
            }

            if($request->action == 'save' && request()->has('source') && !empty(request()->get('source'))){
                $url = url(request()->get('source'));
            }

            return response()->json([
                'success' => true,
                'message' => "Project Updated Successfully",
                'project_data' => $this->generateProjectData($project, $section),
                'url' => $url
            ]);
        } catch (\Throwable $th) {
            DB::rollback();
            return response()->json([
                'success' => false,
                'message' => $th->getMessage()
            ]);
        }
    }

    public function destroy($id)
    {
        DB::beginTransaction();
        $project = Project::findOrFail($id);
        try {
            $project->deliverables->each(function ($deliverable) {
                $deliverable->subDeliverables->each(function ($subDeliverable) {
                    $subDeliverable->departments()->sync([]);
                    $subDeliverable->projectTasks->each(function ($task) {
                        $task->departments()->sync([]);

                        Dependency::where([
                            'type' => 'task',
                            'child_id' => $task->id
                        ])->delete();

                        Dependency::where([
                            'type' => 'task',
                            'parent_id' => $task->id
                        ])->delete();

                        $task->delete();
                    });

                    Dependency::where([
                        'type' => 'sub-deliverable',
                        'child_id' => $subDeliverable->id
                    ])->delete();

                    Dependency::where([
                        'type' => 'sub-deliverable',
                        'parent_id' => $subDeliverable->id
                    ])->delete();

                    $subDeliverable->delete();
                });

                Dependency::where([
                    'type' => 'deliverable',
                    'child_id' => $deliverable->id
                ])->delete();

                Dependency::where([
                    'type' => 'deliverable',
                    'parent_id' => $deliverable->id
                ])->delete();

                $deliverable->delete();
            });

            if (isset($project->boards[0])) {
                foreach ($project->boards as $key => $board) {

                    $message = '<span class="notification-links" data-src="' . route('my_project.my-project.view', $project->id) . '" data-title="Project Details">This Project (' . $project->name . ') has been deleted.</span>';

                    CreateOrUpdateNotification('', $board->member_id, $message, 'unread', '', '');
                }
            }


            $project->departments()->sync([]);
            $project->weeklyStatus->each->delete();
            $project->delete();

            DB::commit();
            return response()->json((object)['status' => 200, 'message' => 'Project deleted successfully.', 'routeUrl' => route('my_project.grid'), 'p' => $project]);
        } catch (\Throwable $th) {
            DB::rollback();
            return response()->json($th->getMessage());
        }
    }

    public function deliverableDestroy(Deliverables $deliverable)
    {
        DB::beginTransaction();
        try {
            $deliverable->subDeliverables()->each(function ($item) {
                $item->projectTasks()->each(function ($task) {
                    $task->departments()->sync([]);

                    Dependency::where([
                        'type' => 'task',
                        'child_id' => $task->id
                    ])->delete();

                    Dependency::where([
                        'type' => 'task',
                        'parent_id' => $task->id
                    ])->delete();

                    $task->delete();
                });

                Dependency::where([
                    'type' => 'sub-deliverable',
                    'child_id' => $item->id
                ])->delete();

                Dependency::where([
                    'type' => 'sub-deliverable',
                    'parent_id' => $item->id
                ])->delete();

                $item->departments()->sync([]);
                $item->delete();
            });

            Dependency::where([
                'type' => 'deliverable',
                'child_id' => $deliverable->id
            ])->delete();

            Dependency::where([
                'type' => 'deliverable',
                'parent_id' => $deliverable->id
            ])->delete();

            $deliverable->delete();

            DB::commit();
            return response()->json((object)['status' => 200, 'message' => 'Milestone successfully deleted.']);
        } catch (\Throwable $th) {
            DB::rollback();
            return response()->json($th->getMessage());
        }
    }

    public function showProjectTable($id)
    {
        try {
            $project = Project::with([
                'deliverables.subDeliverables.departments',
                'deliverables.subDeliverables.projectTasks.user',
            ])->findOrFail($id);
            return view('my_project.backend.pages.project-show-new-table', compact('project'));
        } catch (\Throwable $th) {
            return $this->backWithError($th->getMessage());
        }
    }

    public function showDeliverable($id)
    {
        try {
            $deliverable = Deliverables::with([
                'project.deliverables', 'dependencies'
            ])->findOrFail($id);
            return view('my_project.backend.pages.forms.phase.edit', [
                'deliverable' => $deliverable,
                'maxWeightage' => (100-$deliverable->project->deliverables->where('id', '!=', $id)->sum('weightage')),
            ]);
        } catch (\Throwable $th) {
            return $th->getMessage();
        }
    }

    public function getDeliverableDependencies($project_id, $deliverable_id)
    {
        $data = '';
        $deliverables = Deliverables::where('project_id', $project_id)
            ->whereNotIn('id', [$deliverable_id])->get();
        if (isset($deliverables[0])) {
            foreach ($deliverables as $key => $deliverable) {
                $data .= '<option value="' . $deliverable->id . '">' . $deliverable->name . '</option>';
            }
        }

        return $data;
    }

    public function updateDeliverable(Request $request, $id)
    {
        $request->validate([
            'name' => 'required',
            'weightage' => 'required',
            'start_at' => 'required',
            'end_at' => 'required',
            'is_parallel' => 'required',
        ]);

        DB::beginTransaction();
        try {
            $deliverable = Deliverables::with([
                'project.deliverables'
            ])->findOrFail($id);

            if($deliverable->project->deliverables->where('name', $request->name)->where('id', '!=', $id)->count() > 0){
                return response()->json([
                    'success' => false,
                    'message' => "Phase name #".$request->name.' Already taken for the Project #'.$deliverable->project->name
                ]);
            }

            $budget = (isset($request->budget) && !empty($request->budget) ? str_replace(',', '', $request->budget) : 0);

            if($deliverable->project->deliverables->where('id', '!=', $id)->sum('budget')+$budget > $deliverable->project->budget){
                return response()->json([
                    'success' => false,
                    'message' => "Phase Budget #".systemMoneyFormat($budget).' cannot exceed #'.systemMoneyFormat($deliverable->project->budget-$deliverable->project->deliverables->where('id', '!=', $id)->sum('budget'))
                ]);
            }

            $deliverable->name = $request->name;
            $deliverable->serial = $request->serial;
            $deliverable->weightage = $request->weightage;
            $deliverable->budget = $budget;
            $deliverable->start_at = $request->start_at;
            $deliverable->end_at = $request->end_at;
            $deliverable->is_parallel = $request->is_parallel;
            $deliverable->save();

            Dependency::where([
                'type' => 'deliverable',
                'child_id' => $deliverable->id
            ])->delete();
            if (isset($request->dependencies[0])) {
                foreach ($request->dependencies as $parent_id) {
                    Dependency::create([
                        'type' => 'deliverable',
                        'parent_id' => $parent_id,
                        'child_id' => $deliverable->id,
                    ]);
                }
            }

            $deliverable = Deliverables::findOrFail($deliverable->id);
            $this->updateBottomToTop($deliverable, 'P');

            $tolerance = projectDurationTolerance($deliverable->project);
            if (!$tolerance['success']) {
                DB::rollback();
                return response()->json([
                    'success' => false,
                    'message' => $tolerance['message']
                ]);
            }

            DB::commit();
            return response()->json([
                'success' => true,
                'message' => "Phase updated successfully"
            ]);
        } catch (\Throwable $th) {
            DB::rollback();
            return response()->json([
                'success' => false,
                'message' => $th->getMessage()
            ]);
        }
    }

    public function subDeliverableModalShow($id)
    {
        $deliverable = Deliverables::with([
            'project.departments', 'subDeliverables', 'project.deliverables.subDeliverables'
        ])->findOrFail($id);

        try {
            return view('my_project.backend.pages.forms.milestone.create', [
                'deliverable' => $deliverable,
                'maxWeightage' => (100-$deliverable->subDeliverables->sum('weightage')),
                'users' => \App\User::with([
                    'employee'
                ])->get(),
            ]);
        } catch (\Throwable $th) {
            return $th->getMessage();
        }
    }

    public function getSubDeliverableDependencies($deliverable_id, $sub_deliverable_id)
    {
        $data = '';
        $subDeliverables = SubDeliverables::where('deliverable_id', $deliverable_id)
            ->whereNotIn('id', [$sub_deliverable_id])->get();
        if (isset($subDeliverables[0])) {
            foreach ($subDeliverables as $key => $subDeliverable) {
                $data .= '<option value="' . $subDeliverable->id . '">' . $subDeliverable->name . '</option>';
            }
        }

        return $data;
    }

    public function storeSubDeliverable(Request $request, Deliverables $deliverable)
    {
        $request->validate([
            'name' => 'required',
            'weightage' => 'required',
            'department' => 'required',
            'department.*' => 'required',
            'users' => 'required',
            'users.*' => 'required',
            'days' => 'required',
            'start_at' => 'required',
            'end_at' => 'required',
            'is_parallel' => 'required',
        ]);

        DB::beginTransaction();
        try {

            if($deliverable->subDeliverables->where('name', $request->name)->count() > 0){
                return response()->json([
                    'success' => false,
                    'message' => "Milestone name #".$request->name.' Already taken for the Phase #'.$deliverable->name
                ]);
            }

            $budget = (isset($request->budget) && !empty($request->budget) ? str_replace(',', '', $request->budget) : 0);

            if($deliverable->subDeliverables->sum('budget')+$budget > $deliverable->budget){
                return response()->json([
                    'success' => false,
                    'message' => "Milestone Budget #".systemMoneyFormat($budget).' cannot exceed #'.systemMoneyFormat($deliverable->budget-$deliverable->subDeliverables->sum('budget'))
                ]);
            }

            $subDeliverables = new SubDeliverables();
            $subDeliverables->deliverable_id = $deliverable->id;
            $subDeliverables->name = $request->name;
            $subDeliverables->serial = $request->serial;
            $subDeliverables->budget = $budget;
            $subDeliverables->weightage = $request->weightage;
            $subDeliverables->start_at = $request->start_at;
            $subDeliverables->end_at = $request->end_at;
            $subDeliverables->is_parallel = $request->is_parallel;
            $subDeliverables->save();

            $sub_deliverable_id = $subDeliverables->id;

            $subDeliverables->departments()->sync($request->department);

            if (isset($request->dependencies[0])) {
                foreach ($request->dependencies as $parent_id) {
                    Dependency::create([
                        'type' => 'sub-deliverable',
                        'parent_id' => $parent_id,
                        'child_id' => $sub_deliverable_id,
                    ]);
                }
            }

            if (isset($request->users[0])) {
                foreach ($request->users as $user_id) {
                    SubDeliverableUser::create([
                        'sub_deliverable_id' => $sub_deliverable_id,
                        'user_id' => $user_id,
                    ]);
                    $message = '<span class="notification-links"  data-title="Milestone Details">Project: ' . $subDeliverables->deliverable->project->name . '::' . $subDeliverables->deliverable->name . '->' . $subDeliverables->name . '. You have assigned a new milestone.</span>';

                    CreateOrUpdateNotification('', $user_id, $message, 'unread', '', '');
                }
            }

            $this->updateBottomToTop(Deliverables::findOrFail($deliverable->id), 'P');

            DB::commit();
            return response()->json([
                'success' => true,
                'message' => "Milestone Saved Successfully"
            ]);
        } catch (\Throwable $th) {
            DB::rollback();
            return response()->json([
                'success' => false,
                'message' => $th->getMessage()
            ]);
        }
    }

    public function showSubDeliverable($id)
    {
        $subDeliverable = SubDeliverables::with([
            'deliverable.subDeliverables',
            'deliverable.project.departments',
            'deliverable.project.deliverables.subDeliverables',
            'users'
        ])->findOrFail($id);

        try {
            return view('my_project.backend.pages.forms.milestone.edit', [
               'subDeliverable' => $subDeliverable,
               'maxWeightage' => (100-$subDeliverable->deliverable->subDeliverables->where('id', '!=', $id)->sum('weightage')),
               'users' => \App\User::with([
                    'employee'
                ])->get(),
            ]);
        } catch (\Throwable $th) {
            return $th->getMessage();
        }
    }

    public function updateSubDeliverable(Request $request, $id)
    {
        $request->validate([
            'name' => 'required',
            'weightage' => 'required',
            'department' => 'required',
            'department.*' => 'required',
            'users' => 'required',
            'users.*' => 'required',
            'days' => 'required',
            'start_at' => 'required',
            'end_at' => 'required',
            'is_parallel' => 'required'
        ]);

        DB::beginTransaction();
        try {

            $subDeliverable = SubDeliverables::with([
                'deliverable.project.deliverables.subDeliverables.projectTasks',
                'deliverable.project.program.projects',
                'deliverable.project.portfolio.programs',
                'deliverable.subDeliverables',
                'dependencies', 'dependents'
            ])->findOrFail($id);

            $budget = (isset($request->budget) && !empty($request->budget) ? str_replace(',', '', $request->budget) : 0);

            if($subDeliverable->deliverable->subDeliverables->where('name', $request->name)->where('id', '!=', $id)->count() > 0){
                return response()->json([
                    'success' => false,
                    'message' => "Milestone name #".$request->name.' Already taken for the Phase #'.$subDeliverable->deliverable->name
                ]);
            }

            if($subDeliverable->deliverable->subDeliverables->where('id', '!=', $id)->sum('budget')+$budget > $subDeliverable->deliverable->budget){
                return response()->json([
                    'success' => false,
                    'message' => "Milestone Budget #".systemMoneyFormat($budget).' cannot exceed #'.systemMoneyFormat($subDeliverable->deliverable->budget-$subDeliverable->deliverable->subDeliverables->where('id', '!=', $id)->sum('budget'))
                ]);
            }

            $subDeliverable->name = $request->name;
            $subDeliverable->serial = $request->serial;
            $subDeliverable->budget = $budget;
            $subDeliverable->weightage = $request->weightage;
            $subDeliverable->start_at = $request->start_at;
            $subDeliverable->end_at = $request->end_at;
            $subDeliverable->is_parallel = $request->is_parallel;
            $subDeliverable->save();

            Dependency::where([
                'type' => 'sub-deliverable',
                'child_id' => $subDeliverable->id
            ])->delete();
            if (isset($request->dependencies[0])) {
                foreach ($request->dependencies as $parent_id) {
                    Dependency::create([
                        'type' => 'sub-deliverable',
                        'parent_id' => $parent_id,
                        'child_id' => $subDeliverable->id,
                    ]);
                }
            }

            SubDeliverableUser::where([
                'sub_deliverable_id' => $subDeliverable->id,
            ])->delete();
            if (isset($request->users[0])) {
                foreach ($request->users as $user_id) {
                    SubDeliverableUser::create([
                        'sub_deliverable_id' => $subDeliverable->id,
                        'user_id' => $user_id,
                    ]);

                    $message = '<span class="notification-links"  data-title="Milestone Details">Project: ' . $subDeliverable->deliverable->project->name . '::' . $subDeliverable->deliverable->name . '->' . $subDeliverable->name . '. You have assigned a new milestone.</span>';

                    CreateOrUpdateNotification('', $user_id, $message, 'unread', '', '');
                }
            }

            $subDeliverable = SubDeliverables::findOrFail($subDeliverable->id);
            $this->updateBottomToTop($subDeliverable, 'M');

            $subDeliverable->departments()->sync($request->department);

            $tolerance = projectDurationTolerance($subDeliverable->deliverable->project);
            if (!$tolerance['success']) {
                DB::rollback();
                return response()->json([
                    'success' => false,
                    'message' => $tolerance['message']
                ]);
            }

            DB::commit();
            return response()->json([
                'success' => true,
                'message' => "Milestone has been updated successfully"
            ]);
        } catch (\Throwable $th) {
            DB::rollback();
            return response()->json([
                'success' => false,
                'error_message' => $th->getMessage()
            ]);
        }
    }

    public function destroySubDeliverable(SubDeliverables $subDeliverable)
    {
        DB::beginTransaction();
        try {
            $subDeliverable->departments()->sync([]);
            $subDeliverable->projectTasks->each(function ($task) {
                $task->departments()->sync([]);

                Dependency::where([
                    'type' => 'task',
                    'child_id' => $task->id
                ])->delete();

                Dependency::where([
                    'type' => 'task',
                    'parent_id' => $task->id
                ])->delete();

                $task->delete();
            });

            Dependency::where([
                'type' => 'sub-deliverable',
                'child_id' => $subDeliverable->id
            ])->delete();

            Dependency::where([
                'type' => 'sub-deliverable',
                'parent_id' => $subDeliverable->id
            ])->delete();

            //Notification.
            if (isset($subDeliverable->users[0])) {
                foreach ($subDeliverable->users as $value) {
                    $message = '<span class="notification-links"  data-title="Milestone Details">This milestone (' . $subDeliverable->name . '). has been deleted.</span>';
                    CreateOrUpdateNotification('', $value->user_id, $message, 'unread', '', '');
                }
            }
            $deliverable_id = $subDeliverable->deliverable->id;
            $subDeliverable->delete();

            $this->updateBottomToTop(Deliverables::findOrFail($deliverable_id), 'P');

            DB::commit();
            return response()->json('Successfully deleted', 200);
        } catch (\Throwable $th) {
            DB::rollback();
            return response()->json($th->getMessage(), 406);
        }
    }

    public function taskModalShow($id)
    {
        $subDeliverable = SubDeliverables::with([
            'departments',
            'projectTasks',
            'deliverable.project.deliverables.subDeliverables.projectTasks'
        ])->findOrFail($id);

        try {
            return view('my_project.backend.pages.forms.task.create', [
                'subDeliverable' => $subDeliverable,
                'maxWeightage' => (100-$subDeliverable->projectTasks->where('parent_id', 0)->sum('weightage'))
            ]);
        } catch (\Throwable $th) {
            return $th->getMessage();
        }
    }

    public function getTaskDependencies($sub_deliverable_id, $task_id)
    {
        $data = '';
        $tasks = ProjectTask::where('sub_deliverable_id', $sub_deliverable_id)
            ->whereNotIn('id', [$task_id])->get();
        if (isset($tasks[0])) {
            foreach ($tasks as $key => $task) {
                $data .= '<option value="' . $task->id . '">' . $task->name . '</option>';
            }
        }

        return $data;
    }

    public function storeTask(Request $request, SubDeliverables $subDeliverable)
    {
        $request->validate([
            'name' => 'required',
            'weightage' => 'required',
            'department' => 'required',
            'department.*' => 'required',
            'user' => 'required',
            'days' => 'required',
            'initiate_time_line' => 'required',
            'end_time_line' => 'required',
            'is_parallel' => 'required'
        ]);

        DB::beginTransaction();
        try {

            $timestamp1 = strtotime($request->initiate_time_line);
            $timestamp2 = strtotime($request->end_time_line);
            $estimatedDays = abs($timestamp2 - $timestamp1) / (60 * 60);
            $user = User::find($request->user);

            if($subDeliverable->projectTasks->where('name', $request->name)->where('parent_id', 0)->count() > 0){
                return response()->json([
                    'success' => false,
                    'message' => "Task name #".$request->name.' Already taken for the Milestone #'.$subDeliverable->name
                ]);
            }

            $budget = (isset($request->budget) && !empty($request->budget) ? str_replace(',', '', $request->budget) : 0);

            if($subDeliverable->projectTasks->sum('budget')+($budget) > $subDeliverable->budget){
                return response()->json([
                    'success' => false,
                    'message' => "Task Budget #".systemMoneyFormat(($budget)).' cannot exceed #'.systemMoneyFormat($subDeliverable->budget-$subDeliverable->projectTasks->sum('budget'))
                ]);
            }

            $task = new ProjectTask();
            $task->sub_deliverable_id = $subDeliverable->id;
            $task->name = $request->name;
            $task->serial = $request->serial;
            $task->hour = $estimatedDays;
            $task->initiate_time_line = Carbon::parse($request->initiate_time_line);
            $task->end_time_line = Carbon::parse($request->end_time_line);
            $task->remarks = $request->remarks;
            $task->weightage = $request->weightage;
            $task->budget = $budget;
            $task->user_id = $request->user;
            $task->is_parallel = $request->is_parallel;
            $task->save();

            if (isset($request->dependencies[0])) {
                foreach ($request->dependencies as $parent_id) {
                    Dependency::create([
                        'type' => 'task',
                        'parent_id' => $parent_id,
                        'child_id' => $task->id,
                    ]);
                }
            }

            $task->departments()->sync($request->department);
            $user->givePermissionTo(['project-manage', 'project-manage-show', 'task-attachment-create', 'task-attachment-edit', 'task-attachment-delete', 'task-attachment-show', 'project-manage-ongoing-list', 'project-manage-task-action', 'notification-list']);

            // $message = '<span class="notification-links"  data-title="Task Details">Project: ' . $task->subDeliverable->deliverable->project->name . '. Task: ' . $task->name . '. You have assigned a new task.</span>';
            // CreateOrUpdateNotification('', $task->user_id, $message, 'unread', '', '');

            $this->updateBottomToTop($subDeliverable, 'M');

            DB::commit();
            return response()->json([
                'success' => true,
                'message' => "Task has been saved successfully."
            ]);
        } catch (\Throwable $th) {
            DB::rollback();
            return response()->json([
                'success' => false,
                'message' => $th->getMessage()
            ]);
        }
    }

    public function showTask($id)
    {
        $task = ProjectTask::with([
            'subDeliverable.projectTasks',
            'subDeliverable.departments',
            'user',
            'departments',
            'dependencies'
        ])->findOrFail($id);

        try {
            return view('my_project.backend.pages.forms.task.edit', [
                'task' => $task,
                'maxWeightage' => (100-$task->subDeliverable->projectTasks->where('parent_id', 0)->where('id', '!=', $id)->sum('weightage'))
            ]);
        } catch (\Throwable $th) {
            return $th->getMessage();
        }
    }

    public function showTaskOnModal(ProjectTask $task)
    {
        try {
            $body = View::make(
                'my_project.backend.pages.task-view',
                ['task' => $task, 'title' => 'Project Task Information']
            );
            $contents = $body->render();

            return $contents;
        } catch (\Throwable $th) {
            return $this->backWithError($th->getMessage());
        }
    }

    public function updateTask(Request $request, $id)
    {
        $request->validate([
            'name' => 'required',
            'weightage' => 'required',
            'department' => 'required',
            'department.*' => 'required',
            'user' => 'required',
            'days' => 'required',
            'initiate_time_line' => 'required',
            'end_time_line' => 'required',
            'is_parallel' => 'required'
        ]);

        DB::beginTransaction();
        try {
            $task = ProjectTask::with([
                'user',
                'subDeliverable.deliverable.project.deliverables.subDeliverables.projectTasks',
                'subDeliverable.deliverable.project.program.projects',
                'subDeliverable.deliverable.project.portfolio.programs',
                'subDeliverable.projectTasks',
                'dependencies', 'dependents'
            ])->findOrFail($id);

            if($task->subDeliverable->projectTasks->where('name', $request->name)->where('parent_id', 0)->where('id', '!=', $id)->count() > 0){
                return response()->json([
                    'success' => false,
                    'message' => "Task name #".$request->name.' Already taken for the Milestone #'.$task->subDeliverable->name
                ]);
            }

            $budget = (isset($request->budget) && !empty($request->budget) ? str_replace(',', '', $request->budget) : 0);

            if($task->subDeliverable->projectTasks->where('parent_id', 0)->where('id', '!=', $id)->sum('budget')+$budget > $task->subDeliverable->budget){
                return response()->json([
                    'success' => false,
                    'message' => "Task Budget #".systemMoneyFormat($budget).' cannot exceed #'.systemMoneyFormat($task->subDeliverable->budget-$task->subDeliverable->projectTasks->where('parent_id', 0)->where('id', '!=', $id)->sum('budget'))
                ]);
            }

            $timestamp1 = strtotime($request->initiate_time_line);
            $timestamp2 = strtotime($request->end_time_line);
            $estimatedDays = abs($timestamp2 - $timestamp1) / (60 * 60);
            if ($task->user) {
                $task->user->revokePermissionTo(['project-manage', 'project-manage-show', 'task-attachment-create', 'task-attachment-edit', 'task-attachment-delete', 'task-attachment-show', 'project-manage-ongoing-list', 'project-manage-task-action', 'notification-list']);
            }
            $user = User::find($request->user);

            $task->name = $request->name;
            $task->serial = $request->serial;
            $task->hour = $estimatedDays;
            $task->initiate_time_line = Carbon::parse($request->initiate_time_line);
            $task->end_time_line = Carbon::parse($request->end_time_line);
            $task->remarks = $request->remarks;
            $task->weightage = $request->weightage;
            $task->budget = $budget;
            $task->user_id = $request->user;
            $task->is_parallel = $request->is_parallel;
            $task->save();

            Dependency::where([
                'type' => 'task',
                'child_id' => $task->id
            ])->delete();
            if (isset($request->dependencies[0])) {
                foreach ($request->dependencies as $parent_id) {
                    Dependency::create([
                        'type' => 'task',
                        'parent_id' => $parent_id,
                        'child_id' => $task->id,
                    ]);
                }
            }

            $task = ProjectTask::findOrFail($task->id);

            $this->setUpdatedEntites('task', $task->id);
            $this->updateBottomToTop($task, 'T');

            $task->departments()->sync($request->department);
            $user->givePermissionTo(['project-manage', 'project-manage-show', 'task-attachment-create', 'task-attachment-edit', 'task-attachment-delete', 'task-attachment-show', 'project-manage-ongoing-list', 'project-manage-task-action', 'notification-list']);

            // $message = '<span class="notification-links"  data-title="Task Details">Project: ' . $task->subDeliverable->deliverable->project->name . '.Task: ' . $task->name . '. You have assigned a new task.</span>';

            // CreateOrUpdateNotification('', $task->user_id, $message, 'unread', '', '');


            $tolerance = projectDurationTolerance($task->subDeliverable->deliverable->project);
            if (!$tolerance['success']) {
                DB::rollback();
                return response()->json([
                    'success' => false,
                    'message' => $tolerance['message']
                ]);
            }

            DB::commit();
            return response()->json([
                'success' => true,
                'message' => "Task has been updated successfully"
            ]);
        } catch (\Throwable $th) {
            DB::rollback();
            return response()->json([
                'success' => false,
                'message' => $th->getMessage()
            ]);
        }
    }

    public function destroyTask(ProjectTask $task)
    {
        DB::beginTransaction();
        try {
            $task->departments()->sync([]);

            Dependency::where([
                'type' => 'task',
                'child_id' => $task->id
            ])->delete();

            Dependency::where([
                'type' => 'task',
                'parent_id' => $task->id
            ])->delete();

            $message = '<span class="notification-links"  data-title="Task Details">Project: ' . $task->subDeliverable->deliverable->project->name . '. Task:' . $task->name . '. This task has been deleted.</span>';

            CreateOrUpdateNotification('', $task->user_id, $message, 'unread', '', '');

            $sub_deliverable_id = $task->sub_deliverable_id;
            $task->delete();

            $this->updateBottomToTop(SubDeliverables::findOrFail($sub_deliverable_id), 'M');

            DB::commit();
            return response()->json('Successfully deleted', 200);
        } catch (\Throwable $th) {
            DB::rollback();
            return response()->json($th->getMessage(), 406);
        }
    }

    public function taskUpdateAction(Request $request, $id)
    {
        DB::beginTransaction();
        try {
            $task = ProjectTask::with([
                'subDeliverable.deliverable.project.deliverables.subDeliverables.projectTasks'
            ])->findOrFail($id);
            if ($task->subDeliverable->deliverable->project->status === 'approved') {
                if ($request->action === 'done') {
                    $task->status = $request->action;
                    if (strtotime(date('Y-m-d')) >= strtotime(date('Y-m-d', strtotime($task->initiate_time_line)))) {
                        $task->end_time_line = date('Y-m-d');
                    }
                    $task->save();

                    $this->setUpdatedEntites('task', $task->id);
                    $this->updateBottomToTop(ProjectTask::findOrFail($task->id), 'T');

                    $tolerance = projectDurationTolerance($task->subDeliverable->deliverable->project);
                    if (!$tolerance['success']) {
                        DB::rollback();
                        return response()->json((object)['status' => 500, 'message' => $tolerance['message'], 'data' => null]);
                    }

                    $this->progressUpdate($task, 'task');

                    $weeks = round((((time() - strtotime($task->subDeliverable->deliverable->project->start_date)) / (24 * 60 * 60)) + 1) / 7);

                    $actionLog = new WeeklyStatus();
                    $actionLog->project_id = $task->subDeliverable->deliverable->project->id;
                    $actionLog->date = date('Y-m-d');
                    $actionLog->day = date('D');
                    $actionLog->status_at = $task->subDeliverable->deliverable->project->status_at;
                    $actionLog->week_no = $weeks;
                    $actionLog->save();
                } else {
                    $task->status = $request->action;
                    $task->save();
                }

                if (isset($task->subDeliverable->deliverable->project->assign_to)) {
                    $message = '<span class="notification-links" data-title="Task Details">This task: (' . $task->name . ') has been ' . ucwords($request->action) . ' by the ' . $task->user->name . '.</span>';
                    CreateOrUpdateNotification('', $task->subDeliverable->deliverable->project->assign_to, $message, 'unread', '', '');
                }

                DB::commit();
                return response()->json([
                    'success' => true,
                    'message' => "Task status updated to #".ucwords($request->action)
                ]);
            } elseif ($task->subDeliverable->deliverable->project->status === 'pending') {
                return response()->json([
                    'success' => false,
                    'message' => "Project is still pending!",
                    'status' => $task->status
                ]);
            } else {
                return response()->json([
                    'success' => false,
                    'message' => "Project is halt up.!",
                    'status' => $task->status
                ]);
            }
        } catch (\Throwable $th) {
            DB::rollback();
            return response()->json([
                'success' => false,
                'message' => $th->getMessage(),
                'status' => $task->status
            ]);
        }
    }

    public function progressUpdate($object, $type)
    {
        if($type == 'task'){
            $subDeliverable = $object->subDeliverable;
            $subDeliverable->status_at = getProjectProgress($subDeliverable, 'milestone');
            $subDeliverable->save();

            $deliverable = $subDeliverable->deliverable;
            $deliverable->status_at =  getProjectProgress($deliverable, 'phase');
            $deliverable->save();

            $project = $deliverable->project;
            $project->status_at =  getProjectProgress($project, 'project');
            $project->save();
        }

        if($type == 'milestone'){
            $deliverable = $object->deliverable;
            $deliverable->status_at =  getProjectProgress($deliverable, 'phase');
            $deliverable->save();

            $project = $deliverable->project;
            $project->status_at =  getProjectProgress($project, 'project');
            $project->save();
        }

        if($type == 'phase'){
            $project = $object->project;
            $project->status_at =  getProjectProgress($project, 'project');
            $project->save();
        }
    }

    public function projectUpdateAction(Request $request, Project $project)
    {
        DB::beginTransaction();
        try {
            $project->update(['status' => $request->action]);

            if (isset($project->boards[0])) {
                foreach ($project->boards as $key => $board) {

                    $message = '<span class="notification-links" data-src="' . route('my_project.my-project.view', $project->id) . '" data-title="Project Details">This Project (' . $project->name . ') has been ' . ucwords($request->action) . ' by the Sponsor ' . $project->sponsor->name . '.</span>';

                    CreateOrUpdateNotification('', $board->member_id, $message, 'unread', '', '');
                }
            }

            DB::commit();
            return response()->json((object)[
                'status' => 200,
                'message' => 'Project updated successfully'
            ]);
        } catch (\Throwable $th) {
            DB::rollback();
            return response()->json($th->getMessage());
        }
    }

    public function projectReport($id)
    {
        try {
            $project = Project::with([
                'portfolio',
                'program',
                'sponsor',
                'unit',
                'scopes',
                'leadDepartments',
                'departments',
                'boards.member',
                'deliverables.subDeliverables.projectTasks',
                'goals',
            ])->findOrFail($id);

            $data = [
                'title' => $project->name . ' Report',
                'project' => $project,
                'lastWeekProgress' => WeeklyStatus::where('day', 'Thu')->orderBy('id', 'DESC')->first(),
                'projectProgress' => getChartColors($project, $project->start_date, $project->end_date, 'project'),
            ];
            return view('my_project.backend.pages.reports.index', $data);
        } catch (\Throwable $th) {
            return $this->backWithError($th->getMessage());
        }
    }

    public function timeline($project_id)
    {
        try {
            $deliverables = Deliverables::with([
                'subDeliverables'
            ])
            ->where('project_id', $project_id)
            ->get();

            $tasks = ProjectTask::with([
                'subDeliverable.deliverable.project'
            ])
            ->whereHas('subDeliverable.deliverable', function($query) use($project_id){
                return $query->where('project_id', $project_id);
            })
            ->get();
            return view('my_project.backend.pages.gantt-chart.timeline', [
                'deliverables' => $deliverables,
                'tasks' => $tasks
            ]);
        } catch (\Throwable $th) {
            return $th->getMessage();
        }
    }

    public function ganttChart($id)
    {
        try {
            $project = Project::with([
                'deliverables.subDeliverables.projectTasks'
            ])
            ->findOrFail($id);

            return view('my_project.backend.pages.gantt-chart.chart', [
                'title' => $project->name . ' Gantt Chart',
                'project' => $project,
            ]);
        } catch (\Throwable $th) {
            return $this->backWithError($th->getMessage());
        }
    }

    public function ganttChartsDatas($id)
    {
        try {
            $project = Project::with([
                'deliverables.subDeliverables.projectTasks.user',
                'deliverables.dependencies',
                'deliverables.subDeliverables.deliverable',
                'deliverables.subDeliverables.dependencies',
                'deliverables.subDeliverables.projectTasks.dependencies',
                'holidays',
                'workingDays'
            ])
            ->findOrFail($id);

            $tasks = [];
            $links = [];
            $link_id = 0;
            $dsl = 0;
            $msl = 0;
            $tsl = 0;
            if (collect($project->deliverables)->sortBy('serial')->count() > 0) {
                foreach (collect($project->deliverables)->sortBy('serial') as $d_key => $deliverable) {
                    $dsl++;
                    array_push($tasks, [
                        "id" => 'P:' . $deliverable->id,
                        "serial" => 'P' . $dsl,
                        "type" => "Phase",
                        "text" => $deliverable->name,
                        "start_date" => date('d-m-Y 00:00:00', strtotime($deliverable->start_at)),
                        "end_date" => date('d-m-Y 23:59:59', strtotime($deliverable->end_at)),
                        "start" => date('M jS y', strtotime($deliverable->start_at)),
                        "end" => date('M jS y', strtotime($deliverable->end_at)),
                        'holidays' => count(projectHolidays($project, $deliverable->start_at, $deliverable->end_at)),
                        "progress" => ($deliverable->status_at > 0 ? ($deliverable->status_at/100) : 0),
                        "conditions" => getChartColors($deliverable, $deliverable->start_at, $deliverable->end_at, 'phase'),
                        "progressColor" => "#45A345",
                        "weightage" => $deliverable->weightage,
                        "user" => "",
                        "status" => "",
                        "open" =>  true
                    ]);

                    $dependencies = $deliverable->dependencies->pluck('parent_id')->toArray();
                    if (isset($dependencies[0])) {
                        foreach ($dependencies as $key => $dependency) {
                            $link_id++;
                            array_push($links, [
                                "id" => $link_id,
                                "source" => 'P:' . $dependency,
                                "target" => 'P:' . $deliverable->id,
                                "type" => 1,
                                "color" => randomColor(),
                            ]);
                        }
                    }

                    if (collect($deliverable->subDeliverables)->sortBy('serial')->count() > 0) {
                        foreach (collect($deliverable->subDeliverables)->sortBy('serial') as $m_key => $subDeliverable) {
                            $msl++;
                            array_push($tasks, [
                                "id" => 'M:' . $subDeliverable->id,
                                "serial" => 'M' . $msl,
                                "type" => "Milestone",
                                "text" => $subDeliverable->name,
                                "start_date" => date('d-m-Y 00:00:00', strtotime($subDeliverable->start_at)),
                                "end_date" => date('d-m-Y 23:59:59', strtotime($subDeliverable->end_at)),
                                "start" => date('M jS y', strtotime($subDeliverable->start_at)),
                                "end" => date('M jS y', strtotime($subDeliverable->end_at)),
                                'holidays' => count(projectHolidays($project, $subDeliverable->start_at, $subDeliverable->end_at)),
                                "progress" => ($subDeliverable->status_at > 0 ? ($subDeliverable->status_at/100) : 0),
                                "conditions" => getChartColors($subDeliverable, $subDeliverable->start_at, $subDeliverable->end_at, 'milestone'),
                                "progressColor" => "#45A345",
                                "weightage" => $subDeliverable->weightage,
                                "user" => "",
                                "status" => "",
                                'parent' => 'P:' . $deliverable->id,
                                "open" =>  true
                            ]);

                            $dependencies = $subDeliverable->dependencies->pluck('parent_id')->toArray();
                            if (isset($dependencies[0])) {
                                foreach ($dependencies as $key => $dependency) {
                                    $link_id++;
                                    array_push($links, [
                                        "id" => $link_id,
                                        "source" => 'M:' . $dependency,
                                        "target" => 'M:' . $subDeliverable->id,
                                        "type" => 1,
                                        "color" => randomColor(),
                                    ]);
                                }
                            }

                            if (collect($subDeliverable->projectTasks)->sortBy('serial')->count() > 0) {
                                foreach (collect($subDeliverable->projectTasks)->sortBy('serial') as $key => $task) {
                                    $tsl++;
                                    $t_colors = getChartColors($task, $task->initiate_time_line, $task->end_time_line, 'task');
                                    $condition = '';
                                    if(count($t_colors) > 0){
                                        foreach($t_colors as $key => $value){
                                            if($value > 0){
                                                $condition = $key;
                                            }
                                        }
                                    }

                                    array_push($tasks, [
                                        "id" => 'T:' . $task->id,
                                        "serial" => 'T' . $tsl,
                                        "type" => "Task",
                                        "text" => $task->name,
                                        "start_date" => date('d-m-Y 00:00:00', strtotime($task->initiate_time_line)),
                                        "end_date" => date('d-m-Y 23:59:59', strtotime($task->end_time_line)),
                                        "start" => date('M jS y', strtotime($task->initiate_time_line)),
                                        "end" => date('M jS y', strtotime($task->end_time_line)),
                                        'holidays' => count(projectHolidays($project, date('Y-m-d', strtotime($task->initiate_time_line)), date('Y-m-d', strtotime($task->end_time_line)))),
                                        "progress" => ($task->status == 'done' ? 1 : 0),
                                        'condition' => $condition,
                                        "progressColor" => "#45A345",
                                        "weightage" => $task->weightage,
                                        "user" => $task->user->name,
                                        "status" => ucwords($task->status),
                                        'parent' => 'M:' . $subDeliverable->id,
                                    ]);

                                    $dependencies = $task->dependencies->pluck('parent_id')->toArray();
                                    if (isset($dependencies[0])) {
                                        foreach ($dependencies as $key => $dependency) {
                                            $link_id++;
                                            array_push($links, [
                                                "id" => $link_id,
                                                "source" => 'T:' . $dependency,
                                                "target" => 'T:' . $task->id,
                                                "type" => 1,
                                                "color" => randomColor(),
                                            ]);
                                        }
                                    }
                                }
                            }
                        }
                    }
                }
            }

            return response()->json([
                "tasks" => $tasks,
                "links" => $links
            ]);
        } catch (\Throwable $th) {
            return response()->json($th->getMessage());
        }
    }

    public function ganttChartDetails($type, $id)
    {
        if ($type == "P") {
            $model = Deliverables::findOrFail($id);
        } elseif ($type == "M") {
            $model = SubDeliverables::findOrFail($id);
        } elseif ($type == "T") {
            $model = ProjectTask::findOrFail($id);
        }

        return view('my_project.backend.pages.gantt-chart.' . $type, [
            'model' => $model
        ]);
    }

    public function projectConditions($id)
    {
        try {
            $project = Project::with([
                'deliverables.subDeliverables.projectTasks'
            ])
            ->findOrFail($id);

            return getChartColors($project, $project->start_date, $project->end_date, 'project');
        } catch (\Throwable $th) {
            return [];
        }
    }

    public function randomColor()
    {
        $random = "0." . rand();
        $x = floor(floatval($random) * 256);
        $y = 100 + floor(floatval($random) * 256);
        $z = 50 + floor(floatval($random) * 256);
        $bgColor = "rgb(" . $x . "," . $y . "," . $z . ")";
        $opColor = "rgb(" . $x . "," . $y . "," . $z . "," . 0.5 . ")";
        return $bgColor;
    }

    public function statusWiseProjectChart()
    {
        try {
            $projects = Project::query();
            if (Auth::user()->hasRole("PM")) {
                $projects = $projects->where('assign_to', auth()->user()->id);
            } elseif (Auth::user()->hasRole("Sponsor")) {
                $projects = $projects->where('sponsor_id', Auth::user()->id)
                                     ->whereNotIn('status', ['waiting_for_submit']);
            } elseif (Auth::user()->hasRole("Primary-User")) {
                $projects = $projects->whereHas('deliverables.subDeliverables.projectTasks', function ($querry) {
                    return $querry->where("user_id", Auth::user()->id);
                });
            } elseif (Auth::user()->hasRole("Project-Board")) {
                $projects = $projects->whereHas('boards', function ($querry) {
                    return $querry->where("member_id", Auth::user()->id);
                });
            }
            $projects = $projects->get();

            $continuousProjects = $projects->where("status", "approved")
                ->where('status_at', '<', 100)
                ->where('end_date', '>', date("Y-m-d", time()));
            $completedProjects = $projects->where("status", "approved")
                ->where('status_at', '=', 100);
            $exceedProjects = $projects->where("status", "approved")
                ->where('status_at', '<', 100)
                ->where('end_date', '<', date("Y-m-d", time()));

            return response()->json(compact('continuousProjects', 'completedProjects', 'exceedProjects'));
        } catch (\Throwable $th) {
            return response()->json($th->getMessage());
        }
    }

    public function pause(Request $request, $project_id)
    {
        DB::beginTransaction();
        try {
            $project = Project::findOrFail($project_id);
            $project->is_paused = 1;
            $project->save();

            if (isset($project->boards[0])) {
                foreach ($project->boards as $key => $board) {
                    $message = '<span class="notification-links" data-src="' . route('my_project.my-project.view', $project->id) . '" data-title="Project Details">This Project (' . $project->name . ') has been paused by the Sponsor: ' . $project->sponsor->name . '.</span>';

                    CreateOrUpdateNotification('', $board->member_id, $message, 'unread', '', '');
                }
            }


            DB::commit();
            return response()->json([
                'success' => true,
                'message' => "Project has been paused!"
            ]);
        } catch (\Throwable $th) {
            DB::rollback();
            return response()->json([
                'success' => true,
                'message' => $th->getMessage()
            ]);
        }
    }

    public function play(Request $request, $project_id)
    {
        DB::beginTransaction();
        try {
            $project = Project::findOrFail($project_id);
            $project->is_paused = 0;
            $project->save();

            if (isset($project->boards[0])) {
                foreach ($project->boards as $key => $board) {

                    $message = '<span class="notification-links" data-src="' . route('my_project.my-project.view', $project->id) . '" data-title="Project Details">This Project (' . $project->name . ') has been resumed by the Sponsor: ' . $project->sponsor->name . '.</span>';

                    CreateOrUpdateNotification('', $board->member_id, $message, 'unread', '', '');
                }
            }

            DB::commit();
            return response()->json([
                'success' => true,
                'message' => "Project has been resumed!"
            ]);
        } catch (\Throwable $th) {
            DB::rollback();
            return response()->json([
                'success' => false,
                'message' => $th->getMessage()
            ]);
        }
    }

    public function phaseHeaderColumns($project)
    {
        $array = array(
            ['SL', 'SL'],
            ['phase_name', 'phase_name'],
            ['weightage_(%)', 'weightage_(%)', 'text-center'],
            ['milestones', 'milestones'],
            ['duration', 'duration', 'text-center'],
            ['budget', 'budget', 'text-right'],
            ['progress', 'progress', 'text-center'],
        );

        if($project->boards->where('is_approved', '!=', 1)->count() == 0 && $project->is_closed == 0){
            array_push($array, ['options', 'options']);
        }
        return $array;
    }

    public function phases($project_id)
    {
        try {
            $project = Project::with([
                'boards'
            ])->findOrFail($project_id);

            if (request()->ajax()) {
                $phases = Deliverables::with([
                    'subDeliverables'
                ])
                ->where('project_id', $project->id);

                return DataTables::of($phases)
                    ->addIndexColumn()
                    ->addColumn('phase_name', function ($phase) {
                        return $phase->name;
                    })
                    ->filterColumn('phase_name', function ($query, $keyword) {
                        return $query->where('name', 'LIKE', '%' . $keyword . '%');
                    })
                    ->orderColumn('phase_name', function ($query, $order) {
                        return $query->orderBy('name', $order);
                    })
                    ->addColumn('weightage_(%)', function ($phase) {
                        return $phase->weightage;
                    })
                    ->filterColumn('weightage_(%)', function ($query, $keyword) {
                        return $query->where('weightage', 'LIKE', '%' . $keyword . '%');
                    })
                    ->orderColumn('weightage_(%)', function ($query, $order) {
                        return $query->orderBy('weightage', $order);
                    })
                    ->addColumn('milestones', function ($phase) {
                        return $phase->subDeliverables->pluck('name')->implode(', ');
                    })
                    ->filterColumn('milestones', function ($query, $keyword) {
                        return $query->whereHas('subDeliverables', function ($query) use($keyword) {
                            $query->where('name', 'LIKE', '%'.$keyword.'%');
                        });
                    })
                    ->orderColumn('milestones', function ($query, $order) {
                        return pleaseSortMe($query, $order, SubDeliverables::select('sub_deliverables.name')
                            ->whereColumn('sub_deliverables.deliverable_id', 'deliverables.id')
                            ->take(1)
                        );
                    })
                    ->addColumn('duration', function ($phase) {
                        return date('Y-m-d', strtotime($phase->start_at)).' to '.date('Y-m-d', strtotime($phase->end_at));
                    })
                    ->filterColumn('duration', function ($query, $keyword) {
                        return $query->where(function ($query) use($keyword){
                            return $query->where('start_at', 'LIKE', '%'.$keyword.'%')
                                         ->orWhere('end_at', 'LIKE', '%'.$keyword.'%');
                        });
                    })
                    ->orderColumn('duration', function ($query, $order) {
                        return $query->orderBy('start_at', $order)->orderBy('end_at', $order);
                    })
                    ->editColumn('budget', function ($phase) {
                        return systemMoneyFormat($phase->budget);
                    })
                    ->addColumn('progress', function ($phase) {
                        return $phase->status_at.'%';
                    })
                    ->filterColumn('progress', function ($query, $keyword) {
                        return $query->where('status_at', 'LIKE', '%'.$keyword.'%');
                    })
                    ->orderColumn('progress', function ($query, $order) {
                        return $query->orderBy('status_at', $order);
                    })
                    ->addColumn('options', function ($phase) use($project) {
                        if($project->boards->where('is_approved', '!=', 1)->count() == 0 && $project->is_closed == 0){
                            if(auth()->user()->hasPermissionTo('project-manage-phase-close')){
                                return '<a class="m-1 btn btn-block btn-success btn-xs btn-close btn-close-'.$phase->id.'" data-phase-id="'.$phase->id.'" onclick="closePhase($(this))" style="display: '.($phase->is_closed == 1 ? 'none' : 'block').'"><i class="las la-pause-circle la-big"></i>
                                </a>
                                <a class="m-1 btn btn-block btn-danger btn-xs btn-open btn-open-'.$phase->id.'" data-phase-id="'.$phase->id.'" onclick="openPhase($(this))" style="display: '.($phase->is_closed == 0 ? 'none' : '').'"><i class="las la-play-circle la-big"></i>
                                </a>';
                            }
                        }
                    })
                    ->rawColumns(['options'])
                    ->toJson();
            }

            return view('my_project.backend.pages.phases', [
                'title' => "Phases of #" . $project->name,
                'project' => $project,
                'headerColumns' => $this->phaseHeaderColumns($project)
            ]);
        } catch (\Throwable $th) {
            return $this->redirectBackWithError($th->getMessage());
        }
    }

    public function phaseClose(Request $request, $phase_id)
    {
        DB::beginTransaction();
        try {
            $phase = Deliverables::findOrFail($phase_id);
            $phase->is_closed = 1;
            $phase->save();


            if (isset($phase->project->boards[0])) {
                foreach ($phase->project->boards as $key => $board) {

                    $message = '<span class="notification-links" data-src="' . route('my_project.my-project.view', $phase->project->id) . '" data-title="Project Details">This Phase (' . $phase->project->name . ') has been closed by the Sponsor: ' . $phase->project->sponsor->name . '.</span>';

                    CreateOrUpdateNotification('', $board->member_id, $message, 'unread', '', '');
                }
            }

            DB::commit();
            return response()->json([
                'success' => true,
                'message' => "Phase has been closed!"
            ]);
        } catch (\Throwable $th) {
            DB::rollback();
            return response()->json([
                'success' => true,
                'message' => $th->getMessage()
            ]);
        }
    }

    public function phaseOpen(Request $request, $phase_id)
    {
        DB::beginTransaction();
        try {
            $phase = Deliverables::findOrFail($phase_id);
            $phase->is_closed = 0;
            $phase->save();

            if (isset($phase->project->boards[0])) {
                foreach ($phase->project->boards as $key => $board) {

                    $message = '<span class="notification-links" data-src="' . route('my_project.my-project.view', $phase->project->id) . '" data-title="Project Details">This Phase (' . $phase->project->name . ') has been opened by the Sponsor: ' . $phase->project->sponsor->name . '.</span>';

                    CreateOrUpdateNotification('', $board->member_id, $message, 'unread', '', '');
                }
            }

            DB::commit();
            return response()->json([
                'success' => true,
                'message' => "Phase has been opened!"
            ]);
        } catch (\Throwable $th) {
            DB::rollback();
            return response()->json([
                'success' => true,
                'message' => $th->getMessage()
            ]);
        }
    }

    public function close($project_id)
    {
        $project = Project::with([
            'portfolio',
            'program',
            'sponsor',
            'unit',
            'scopes',
            'leadDepartments',
            'departments',
            'boards.member',
            'deliverables',
            'goals'
        ])->findOrFail($project_id);
        if ($project->is_closed != 0) {
            return redirect('pms/my-project');
        }

        $data = [
            'title' => "Close Project #" . $project->name,
            'project' => $project
        ];

        return view('my_project.backend.pages.close', $data);
    }

    public function closeProject(Request $request, $project_id)
    {
        DB::beginTransaction();
        try {
            $project = Project::findOrFail($project_id);
            if ($project->goals->count() > 0) {
                foreach ($project->goals as $key => $goal) {
                    ProjectGoalAchievement::updateOrCreate([
                        'project_goal_id' => $goal->id,
                        'reviewer_id' => auth()->user()->id,
                    ], [
                        'achievement' => isset($request->achievements[$goal->id]) ? $request->achievements[$goal->id] : '',
                        'ratings' => isset($request->ratings[$goal->id]) ? $request->ratings[$goal->id] : '',
                        'reviews' => isset($request->reviews[$goal->id]) ? $request->reviews[$goal->id] : '',
                    ]);
                }
            }

            $project->is_closed = 2;
            $project->save();

            if (isset($project->boards[0])) {
                foreach ($project->boards as $key => $board) {

                    $message = '<span class="notification-links" data-src="' . route('my_project.my-project.view', $project->id) . '" data-title="Project Details">This Project (' . $project->name . ') has been closed by the Sponsor: ' . $project->sponsor->name . '.</span>';

                    CreateOrUpdateNotification('', $board->member_id, $message, 'unread', '', '');
                }
            }

            DB::commit();
            return $this->urlRedirectBack("Project has been submitted for closing. Waiting for Project board Acknowledments", 'pms/my-project', 'success');
        } catch (\Throwable $th) {
            DB::rollback();
            return $this->backWithError($th->getMessage());
        }
    }

    public function closedHeaderColumns($value='')
    {
        return array(
            ['SL', 'SL', 'text-center'],
            ['indent_no', 'indent_no', 'text-center'],
            ['name', 'name', 'text-center'],
            ['stakeholders', 'stakeholders', 'text-center'],
            ['project_boards', 'project_boards', 'text-center'],
            ['acknowledges', 'acknowledges', 'text-center'],
            ['status', 'status', 'text-center'],
            ['PM', 'PM', 'text-center'],
            ['phases', 'phases', 'text-center'],
            ['options', 'options', 'text-center'],
        );
    }

    public function closeList()
    {
        if (!Auth::user()->hasAnyRole(['Super Admin', 'Management', "PMO", 'Sponsor', 'PM', 'Project-Board'])) {
            return redirect()->route('my_project.grid');
        }

        try {
            $users = \App\User::all();
            $projects = Project::with([
                'departments', 'boards.member'
            ])
            ->whereIn('is_closed', [1, 2])
            ->when(auth()->user()->hasRole('Project-Board'), function ($query) {
                return $query->whereHas('boards', function ($query) {
                    return $query->where('member_id', auth()->user()->id);
                });
            });

            if (request()->ajax()) {
                return DataTables::of($projects)
                ->addIndexColumn()
                ->editColumn('indent_no', function($project){
                    return '<a title="Project Preview" class="text-primary" onclick="projectPreview($(this))" data-src="'.route('my_project.project-preview', $project->id).'">'.$project->indent_no.'</a>';
                })
                ->editColumn('name', function($project){
                    return '<a href="'.url('pms/my-project/'.$project->id).'">'.$project->name.'</a>';
                })
                ->addColumn('stakeholders', function($project){
                    return view('my_project.backend.pages.tools.stakeholders', compact('project'))->render();
                })
                ->filterColumn('stakeholders', function ($query, $keyword) {
                    return $query->whereHas('departments', function ($query) use($keyword) {
                        $query->where('hr_department_name', 'LIKE', '%'.$keyword.'%');
                    });
                })
                ->addColumn('project_boards', function($project){
                    $boards = '';
                    if($project->boards->count() > 0 ){
                        foreach($project->boards as $board){
                            $boards .= '<p class="badge badge-primary">'.$board->member->name.'</p>&nbsp;';
                        }
                    }
                    return $boards;
                })
                ->filterColumn('project_boards', function ($query, $keyword) {
                    return $query->whereHas('boards.member', function ($query) use($keyword) {
                        $query->where('name', 'LIKE', '%'.$keyword.'%');
                    });
                })
                ->orderColumn('project_boards', function ($query, $order) {
                    return pleaseSortMe($query, $order, ProjectBoard::select('users.name')
                        ->join('users', 'users.id', '=', 'project_boards.member_id')
                        ->whereColumn('project_boards.project_id', 'projects.id')
                        ->take(1)
                    );
                })
                ->addColumn('acknowledges', function($project) use($users){
                    $acknowledgers = $users->whereIn('id', (isset(json_decode($project->close_acknowledges, true)[0]) ? json_decode($project->close_acknowledges, true) : []));
                    $acknowledges = '';
                    if(count($acknowledgers) > 0){
                        foreach($acknowledgers as $acknowledger){
                            $acknowledges .= '<p class="badge badge-primary">'.$acknowledger->name.'</p>&nbsp;';
                        }
                    }
                    return $acknowledges;
                })
                ->editColumn('status', function($project){
                    return ucwords($project->status);
                })
                ->addColumn('PM', function($project){
                    return isset($project->assignUser->name) ? $project->assignUser->name : '';
                })
                ->filterColumn('PM', function ($query, $keyword) {
                    return $query->whereHas('assignUser', function ($query) use($keyword) {
                        $query->where('name', 'LIKE', '%'.$keyword.'%');
                    });
                })
                ->orderColumn('PM', function ($query, $order) {
                    return pleaseSortMe($query, $order, User::select('users.name')
                        ->whereColumn('users.id', 'projects.assign_to')
                        ->take(1)
                    );
                })
                ->addColumn('phases', function($project){
                    return $project->deliverables->pluck('name')->implode(', ');
                })
                ->filterColumn('phases', function ($query, $keyword) {
                    return $query->whereHas('deliverables', function ($query) use($keyword) {
                        $query->where('name', 'LIKE', '%'.$keyword.'%');
                    });
                })
                ->orderColumn('phases', function ($query, $order) {
                    return pleaseSortMe($query, $order, Deliverables::select('deliverables.name')
                        ->whereColumn('deliverables.project_id', 'projects.id')
                        ->take(1)
                    );
                })
                ->addColumn('options', function($project){
                    if(auth()->user()->hasPermissionTo('project-manage-close-ack')){
                        if(in_array(auth()->user()->id, $project->boards->pluck('member_id')->toArray())){
                            $acknowledgers = $users->whereIn('id', (isset(json_decode($project->close_acknowledges, true)[0]) ? json_decode($project->close_acknowledges, true) : []));
                            if(!in_array(auth()->user()->id, $acknowledgers)){
                                return '<a class="btn btn-success btn-xs" href="'.url('pms/close-list/'.$project->id.'/acknowledge').'">
                                    <i class="las la-check-double"></i>&nbsp;Acknowledge
                                </a>';
                            }else{
                                return '<a class="btn btn-success btn-xs">
                                    <i class="las la-check-double"></i>&nbsp;Acknowledgeed
                                </a>';
                            }
                        }
                    }
                })
                ->rawColumns(['indent_no', 'name', 'stakeholders', 'project_boards', 'acknowledges', 'options'])
                ->toJson();
            }

            return view('my_project.backend.pages.closed', [
                'title' => 'Closed Projects',
                'headerColumns' => $this->closedHeaderColumns()
            ]);
        } catch (\Throwable $th) {
            return $this->backWithError($th->getMessage());
        }
    }

    public function closedProjectAcknowledment($project_id)
    {
        try {
            $project = Project::findOrFail($project_id);
            $title = 'Closed Project Acknowledment #' . $project->name;
            return view('my_project.backend.pages.close-acknowledgement', compact('title', 'project'));
        } catch (\Throwable $th) {
            return $this->backWithError($th->getMessage());
        }
    }

    public function acknowledge(Request $request, $project_id)
    {
        DB::beginTransaction();
        try {
            $project = Project::findOrFail($project_id);
            $boards = $project->boards->pluck('member_id')->toArray();
            if (in_array(auth()->user()->id, $boards)) {
                $close_acknowledges = (isset(json_decode($project->close_acknowledges, true)[0]) ? json_decode($project->close_acknowledges, true) : []);
                if (!in_array(auth()->user()->id, $close_acknowledges)) {
                    array_push($close_acknowledges, auth()->user()->id);
                }

                if ($project->goals->count() > 0) {
                    foreach ($project->goals as $key => $goal) {
                        ProjectGoalAchievement::updateOrCreate([
                            'project_goal_id' => $goal->id,
                            'reviewer_id' => auth()->user()->id,
                        ], [
                            'achievement' => $request->achievements[$goal->id],
                            'ratings' => $request->ratings[$goal->id],
                            'reviews' => $request->reviews[$goal->id],
                        ]);
                    }
                }

                if (count($close_acknowledges) == $project->boards->count()) {
                    $project->is_closed = 1;
                }

                $project->close_acknowledges = json_encode($close_acknowledges);
                $project->save();

                DB::commit();
                return $this->urlRedirectBack("Your Acknowledment has been saved!", 'pms/close-list', "success");
            }

            DB::rollback();
            return $this->backWithError("Something went wrong!");
        } catch (\Throwable $th) {
            DB::rollback();
            return $this->backWithError($th->getMessage());
        }
    }

    public function projectPreview($id)
    {
        try {
            $data = [
                'title' => "Project Details View",
                'project' => Project::with([
                    'portfolio',
                    'program',
                    'sponsor',
                    'unit',
                    'scopes',
                    'leadDepartments',
                    'departments',
                    'boards.member',
                    'deliverables',
                    'goals'
                ])->findOrFail($id)
            ];
            return view('my_project.backend.pages.project-view', $data);
        } catch (\Throwable $th) {
            return $this->backWithError($th->getMessage());
        }
    }

    public function approve(Request $request, $project_board_id)
    {
        DB::beginTransaction();
        try {
            $board = ProjectBoard::findOrFail($project_board_id);
            $board->is_approved = 1;
            $board->save();

            DB::commit();
            return response()->json([
                'success' => true,
                'message' => "Your Approval has been saved!"
            ]);
        } catch (\Throwable $th) {
            DB::rollback();
            return response()->json([
                'success' => false,
                'message' => $th->getMessage()
            ]);
        }
    }

    public function deny(Request $request, $project_board_id)
    {
        DB::beginTransaction();
        try {
            $board = ProjectBoard::findOrFail($project_board_id);
            $board->is_approved = 2;
            $board->save();

            DB::commit();
            return response()->json([
                'success' => true,
                'message' => "Your Denial has been saved!"
            ]);
        } catch (\Throwable $th) {
            DB::rollback();
            return response()->json([
                'success' => false,
                'message' => $th->getMessage()
            ]);
        }
    }

    public function details(Request $request)
    {
        try {
            $title = '';
            $body = '';

            $project_id = $request->id;

            if ($request->type == 'phase') {

                $phase = Deliverables::with([
                    'project',
                    'subDeliverables.projectTasks.user',
                    'subDeliverables.projectTasks.departments'
                ])
                ->where([
                    'project_id' => $project_id,
                    'name' => $request->stage
                ])
                ->first();


                $title = "Phase #" . !empty($phase->name)?$phase->name:'';
                $body = view('my_project.backend.pages.details.phase', compact('title', 'phase'))->render();

            } else if ($request->type == 'milestone') {

                $milestone = SubDeliverables::with([
                    'deliverable.project',
                    'projectTasks.user',
                    'projectTasks.departments'
                ])
                ->whereHas('deliverable', function ($query) use ($project_id) {
                    return $query->where('project_id', $project_id);
                })
                ->where('id', $request->stage)->first();
                $title = "Milestone #" . $milestone->name;
                $body = view('my_project.backend.pages.details.milestone', compact('title', 'milestone'))->render();

            } else if ($request->type == 'task') {

                $task = ProjectTask::with([
                    'subDeliverable.deliverable.project',
                    'user', 'departments',
                    'subTasks.subTasks',
                    'attachments.uploader'
                ])
                ->whereHas('subDeliverable.deliverable', function ($query) use ($project_id) {
                    return $query->where('project_id', $project_id);
                })->where('id', $request->stage)->first();

                $title = "Task #" . $task->name;
                $body = view('my_project.backend.pages.details.task', compact('title', 'task'))->render();
            }

            return response()->json([
                'title' => $title,
                'body' => $body
            ]);
        } catch (\Throwable $th) {
            return response()->json([
                'title' => 'Whoops!',
                'body' => $th->getMessage()
            ]);
        }
    }

    public function ganttChartUpdateMessages(Request $request, $project_id)
    {
        DB::beginTransaction();

        $task = ProjectTask::findOrFail(explode(':', $request->id)[1]);
        $task->initiate_time_line = date('Y-m-d 00:00:00', strtotime($request->start_date));
        $task->end_time_line = date('Y-m-d 23:59:59', strtotime($request->end_date));
        $task->save();
        $this->updateBottomToTop(ProjectTask::findOrFail($task->id), 'T', false);
        $data = [
            'entities' => session()->get('updated-entities'),
            'dependencies' => session()->get('updated-dependencies'),
        ];
        session()->forget('updated-entities');
        session()->forget('updated-dependencies');

        $portfolios = Portfolio::whereIn('id', array_merge((isset($data['entities']['portfolio']) ? $data['entities']['portfolio'] : []), (isset($data['dependencies']['portfolio']) ? $data['dependencies']['portfolio'] : [])))->pluck('name')->toArray();
        $programs = Program::whereIn('id', array_merge((isset($data['entities']['program']) ? $data['entities']['program'] : []), (isset($data['dependencies']['program']) ? $data['dependencies']['program'] : [])))->pluck('name')->toArray();
        $projects = Project::whereIn('id', array_merge((isset($data['entities']['project']) ? $data['entities']['project'] : []), (isset($data['dependencies']['project']) ? $data['dependencies']['project'] : [])))->pluck('name')->toArray();
        $phases = Deliverables::whereIn('id', array_merge((isset($data['entities']['phase']) ? $data['entities']['phase'] : []), (isset($data['dependencies']['phase']) ? $data['dependencies']['phase'] : [])))->pluck('name')->toArray();
        $milestones = SubDeliverables::whereIn('id', array_merge((isset($data['entities']['milestone']) ? $data['entities']['milestone'] : []), (isset($data['dependencies']['milestone']) ? $data['dependencies']['milestone'] : [])))->pluck('name')->toArray();
        $tasks = ProjectTask::whereIn('id', array_merge((isset($data['entities']['task']) ? $data['entities']['task'] : []), (isset($data['dependencies']['task']) ? $data['dependencies']['task'] : [])))->pluck('name')->toArray();

        $message = '<h6>
                        By Rescheduling this task,
                        <br>
                        below actions will be implemented-
                    </h6>
                    <ul class="text-left mt-2">';
            if(isset($tasks[0])){
                $message .= '<li class="text-left" style="font-size: 14px">Tasks <strong>#' . implode(', ', $tasks) . '</strong> will be rescheduled.</li>';
            }

            if(isset($milestones[0])){
                $message .= '<li class="text-left" style="font-size: 14px">Milestones <strong>#' . implode(', ', $milestones) . '</strong> will be rescheduled.</li>';
            }

            if(isset($phases[0])){
                $message .= '<li class="text-left" style="font-size: 14px">Phases <strong>#' . implode(', ', $phases) . '</strong> will be rescheduled.</li>';
            }

            if(isset($projects[0])){
                $message .= '<li class="text-left" style="font-size: 14px">Projects <strong>#' . implode(', ', $projects) . '</strong> will be rescheduled.</li>';
            }

            if(isset($programs[0])){
                $message .= '<li class="text-left" style="font-size: 14px">Programs <strong>#' . implode(', ', $programs) . '</strong> will be rescheduled.</li>';
            }

            if(isset($portfolios[0])){
                $message .= '<li class="text-left" style="font-size: 14px">Portfolios <strong>#' . implode(', ', $portfolios) . '</strong> will be rescheduled.</li>';
            }
        $message .= '</ul>';

        return response()->json([
            'success' => true,
            'message' => $message,
        ]);
    }

    public function ganttChartUpdates(Request $request, $project_id)
    {
        DB::beginTransaction();
        try {
            $project = Project::findOrFail($project_id);

            $start_date = date('Y-m-d 00:00:00', strtotime($request->start_date));
            $end_date = date('Y-m-d 23:59:59', strtotime($request->end_date));

            session()->forget('gantt-chart-updates');

            if (explode(':', $request->id)[0] == 'P') {
                $phase = Deliverables::with([
                    'project.deliverables.subDeliverables.projectTasks',
                    'project.program.projects',
                    'project.portfolio.programs',
                    'dependencies', 'dependents'
                ])->findOrFail(explode(':', $request->id)[1]);
                $phase->start_at = date('Y-m-d', strtotime($start_date));
                $phase->end_at = date('Y-m-d', strtotime($end_date));
                $phase->save();
                $this->updateBottomToTop(Deliverables::findOrFail($phase->id), 'P');

                $tolerance = projectDurationTolerance($project);
                if (!$tolerance['success']) {
                    DB::rollback();
                    return response()->json([
                        'success' => false,
                        'message' => $tolerance['message']
                    ]);
                }
            } elseif (explode(':', $request->id)[0] == 'M') {
                $milestone = SubDeliverables::with([
                    'deliverable.project.deliverables.subDeliverables.projectTasks',
                    'deliverable.project.program.projects',
                    'deliverable.project.portfolio.programs',
                    'dependencies', 'dependents'
                ])->findOrFail(explode(':', $request->id)[1]);
                $milestone->start_at = date('Y-m-d', strtotime($start_date));
                $milestone->end_at = date('Y-m-d', strtotime($end_date));
                $milestone->save();
                $this->updateBottomToTop(SubDeliverables::findOrFail($milestone->id), 'M');

                $tolerance = projectDurationTolerance($project);
                if (!$tolerance['success']) {
                    DB::rollback();
                    return response()->json([
                        'success' => false,
                        'message' => $tolerance['message']
                    ]);
                }
            } elseif (explode(':', $request->id)[0] == 'T') {
                $task = ProjectTask::with([
                    'subDeliverable.deliverable.project.deliverables.subDeliverables.projectTasks',
                    'subDeliverable.deliverable.project.program.projects',
                    'subDeliverable.deliverable.project.portfolio.programs',
                    'dependencies', 'dependents'
                ])->findOrFail(explode(':', $request->id)[1]);
                $task->initiate_time_line = $start_date;
                $task->end_time_line = $end_date;
                $task->save();

                $this->setUpdatedEntites('task', $task->id);
                $this->updateBottomToTop(ProjectTask::findOrFail($task->id), 'T');

                $tolerance = projectDurationTolerance($project);
                if (!$tolerance['success']) {
                    DB::rollback();
                    return response()->json([
                        'success' => false,
                        'message' => $tolerance['message']
                    ]);
                }
            }

            $updates = session()->get('gantt-chart-updates');
            session()->forget('gantt-chart-updates');

            DB::commit();
            return response()->json([
                'success' => true,
                'message' => "Task has been rescheduled.",
                'updates' => $updates,
            ]);
        } catch (\Throwable $th) {
            DB::rollback();
            return response()->json([
                'success' => false,
                'message' => $th->getMessage()
            ]);
        }
    }

    public function updateBottomToTop($object, $type, $clear = true)
    {
        if ($type == 'P') {
            $holidays = projectHolidays($object->project);
            $this->updatePhase($object, $holidays);
            $this->updatePhaseDependencies($object, $holidays);
            $this->updateProject($object->project, $holidays);

            if($clear){
                session()->forget('updated-entities');
                session()->forget('updated-dependencies');
            }
        } elseif ($type == 'M') {
            $holidays = projectHolidays($object->deliverable->project);
            $this->updateMilestone($object, $holidays);
            $this->updateMilestoneDependencies($object, $holidays);
            $this->updateBottomToTop($object->deliverable, 'P', $clear);
        } elseif ($type == 'T') {
            $holidays = projectHolidays($object->subDeliverable->deliverable->project);
            $this->updateTaskDependencies($object, $holidays);
            $this->updateBottomToTop($object->subDeliverable, 'M', $clear);
        }
    }

    public function updatePortfolio($portfolio)
    {
        if (isset($portfolio->id) && $portfolio->programs->count() > 0) {
            $portfolio->start_date = date('Y-m-d', strtotime($portfolio->programs->min('start_date')));
            $portfolio->end_date = date('Y-m-d', strtotime($portfolio->programs->max('end_date')));
            $portfolio->save();

            $this->setUpdatedEntites('portfolio', $portfolio->id);
        }
    }

    public function updateProgram($program)
    {
        if (isset($program->id) && $program->projects->count() > 0) {
            $program->start_date = date('Y-m-d', strtotime($program->projects->min('start_date')));
            $program->end_date = date('Y-m-d', strtotime($program->projects->max('end_date')));
            $program->save();

            $this->setUpdatedEntites('program', $program->id);
        }
    }

    public function updateProject($project)
    {
        if($project->deliverables->count() > 0){
            $project->start_date = date('Y-m-d', strtotime($project->deliverables->min('start_at')));
            $project->end_date = date('Y-m-d', strtotime($project->deliverables->max('end_at')));
            $project->save();

            $this->setUpdatedEntites('project', $project->id);
        }

        $this->updateProgram($project->program);
        $this->updatePortfolio($project->portfolio);
    }

    public function updatePhase($phase, $holidays)
    {
        if($phase->subDeliverables->count() > 0){
            $phase->start_at = date('Y-m-d', strtotime($phase->subDeliverables->min('start_at')));
            $phase->end_at = date('Y-m-d', strtotime($phase->subDeliverables->max('end_at')));
            $phase->save();

            $this->setUpdatedEntites('phase', $phase->id);
        }
    }

    public function updatePhaseDependencies($phase, $holidays)
    {
        if ($phase->dependencies->count() > 0) {
            $phases = Deliverables::with([
                'dependencies', 'dependents'
            ])
            ->where('id', '!=', $phase->id)
            ->whereIn('id', $phase->dependencies->pluck('parent_id')->toArray())
            ->whereNotIn('id', $this->getUpdatedDependencies('phase'))
            ->when($phase->is_parallel == 0, function($query) use($phase){
                return $query->where('end_at', '>', $phase->start_at);
            })
            ->get();
            if (isset($phases[0])) {
                foreach ($phases as $key => $this_phase) {
                    if($phase->is_parallel == 1){
                        $end_date = date('Y-m-d', strtotime($this_phase->end_at));
                    }else{
                        $end_date = getAvailableDate(date('Y-m-d', strtotime($phase->start_at.'-1 days')), $holidays, 'backward');
                    }

                    $start_date = getAvailableDate(date('Y-m-d', strtotime($end_date.'-'.count(dateRange($this_phase->start_at, $this_phase->end_at)).' days')), $holidays, 'backward');
                    if(strtotime($end_date) < strtotime($start_date)){
                        $end_date = $start_date;
                    }

                    $this_phase->start_at = $start_date;
                    $this_phase->end_at = $end_date;
                    $this_phase->save();
                    $this->setUpdatedDependencies('phase', $this_phase->id);
                    $this->updatePhaseDependencies($this_phase, $holidays);
                }
            }
        }

        if ($phase->dependents->count() > 0) {
            $phases = Deliverables::with([
                'dependencies', 'dependents'
            ])
            ->where('id', '!=', $phase->id)
            ->whereIn('id', $phase->dependents->pluck('child_id')->toArray())
            ->whereNotIn('id', $this->getUpdatedDependencies('phase'))
            ->where('start_at', '<', $phase->end_at)
            ->get();
            if (isset($phases[0])) {
                foreach ($phases as $key => $this_phase) {
                    if($this_phase->is_parallel == 1){
                        $start_date = getAvailableDate(date('Y-m-d', strtotime($phase->start_at.'+1 days')), $holidays, 'forward');
                    }else{
                        $start_date = getAvailableDate(date('Y-m-d', strtotime($phase->end_at.'+1 days')), $holidays, 'forward');
                    }

                    $end_date = getAvailableDate(date('Y-m-d', strtotime($start_date.'+'.count(dateRange($this_phase->start_at, $this_phase->end_at)).' days')), $holidays, 'forward');
                    if(strtotime($start_date) > strtotime($end_date)){
                        $start_date = $end_date;
                    }

                    $this_phase->start_at = $start_date;
                    $this_phase->end_at = $end_date;
                    $this_phase->save();

                    $this->setUpdatedDependencies('phase', $this_phase->id);
                    $this->updatePhaseDependencies($this_phase, $holidays);
                }
            }
        }
    }

    public function updateMilestone($milestone, $holidays)
    {
        if($milestone->projectTasks->count() > 0){
            $milestone->start_at = date('Y-m-d', strtotime($milestone->projectTasks->min('initiate_time_line')));
            $milestone->end_at = date('Y-m-d', strtotime($milestone->projectTasks->max('end_time_line')));
            $milestone->save();

            $this->setUpdatedEntites('milestone', $milestone->id);
        }
    }

    public function updateMilestoneDependencies($milestone, $holidays)
    {
        if ($milestone->dependencies->count() > 0) {
            $milestones = SubDeliverables::with([
                'dependencies', 'dependents'
            ])
            ->where('id', '!=', $milestone->id)
            ->whereIn('id', $milestone->dependencies->pluck('parent_id')->toArray())
            ->whereNotIn('id', $this->getUpdatedDependencies('milestone'))
            ->when($milestone->is_parallel == 0, function($query) use($milestone){
                return $query->where('end_at', '>', $milestone->start_at);
            })
            ->get();
            if (isset($milestones[0])) {
                foreach ($milestones as $key => $this_milestone) {

                    if($milestone->is_parallel == 1){
                        $end_date = date('Y-m-d', strtotime($this_milestone->end_at));
                    }else{
                        $end_date = getAvailableDate(date('Y-m-d', strtotime($milestone->start_at.'-1 days')), $holidays, 'backward');
                    }

                    $start_date = getAvailableDate(date('Y-m-d', strtotime($end_date.'-'.(count(dateRange($this_milestone->start_at, $this_milestone->end_at))).' days')), $holidays, 'backward');
                    if(strtotime($end_date) < strtotime($start_date)){
                        $end_date = $start_date;
                    }

                    $this_milestone->start_at = $start_date;
                    $this_milestone->end_at = $end_date;
                    $this_milestone->save();
                    $this->setUpdatedDependencies('milestone', $this_milestone->id);
                    $this->updateMilestoneDependencies($this_milestone, $holidays);
                }
            }
        }

        if ($milestone->dependents->count() > 0) {
            $milestones = SubDeliverables::with([
                'dependencies', 'dependents'
            ])
            ->where('id', '!=', $milestone->id)
            ->whereIn('id', $milestone->dependents->pluck('child_id')->toArray())
            ->whereNotIn('id', $this->getUpdatedDependencies('milestone'))
            ->where('start_at', '<', $milestone->end_at)
            ->get();
            if (isset($milestones[0])) {
                foreach ($milestones as $key => $this_milestone) {
                    if($this_milestone->is_parallel == 1){
                        $start_date = getAvailableDate(date('Y-m-d', strtotime($milestone->start_at.'+1 days')), $holidays, 'forward');
                    }else{
                        $start_date = getAvailableDate(date('Y-m-d', strtotime($milestone->end_at.'+1 days')), $holidays, 'forward');
                    }

                    $end_date = getAvailableDate(date('Y-m-d', strtotime($start_date.'+'.(count(dateRange($this_milestone->start_at, $this_milestone->end_at))).' days')), $holidays, 'forward');
                    if(strtotime($start_date) > strtotime($end_date)){
                        $start_date = $end_date;
                    }

                    $this_milestone->start_at = $start_date;
                    $this_milestone->end_at = $end_date;
                    $this_milestone->save();
                    $this->setUpdatedDependencies('milestone', $this_milestone->id);
                    $this->updateMilestoneDependencies($this_milestone, $holidays);
                }
            }
        }
    }

    function updateTaskDependencies($task, $holidays)
    {
        if ($task->dependencies->count() > 0) {
            $tasks = ProjectTask::with([
                'dependencies', 'dependents'
            ])
            ->where('id', '!=', $task->id)
            ->whereIn('id', $task->dependencies->pluck('parent_id')->toArray())
            ->whereNotIn('id', $this->getUpdatedDependencies('task'))
            ->whereNotIn('status', ['done'])
            ->when($task->is_parallel == 0, function($query) use($task){
                return $query->where('end_time_line', '>', $task->initiate_time_line);
            })
            ->get();
            if (isset($tasks[0])) {
                foreach ($tasks as $key => $this_task) {
                    if($task->is_parallel == 1){
                        $end_date = date('Y-m-d', strtotime($this_task->end_time_line));
                    }else{
                        $end_date = getAvailableDate(date('Y-m-d', strtotime($task->initiate_time_line.'-1 days')), $holidays, 'backward');
                    }

                    $start_date = getAvailableDate(date('Y-m-d', strtotime($end_date.'-'.count(dateRange($this_task->initiate_time_line, $this_task->end_time_line)).' days')), $holidays, 'backward');
                    if(strtotime($end_date) < strtotime($start_date)){
                        $end_date = $start_date;
                    }

                    $this_task->initiate_time_line = $start_date;
                    $this_task->end_time_line = $end_date;

                    $this_task->save();
                    $this->setUpdatedDependencies('task', $this_task->id);
                    $this->updateTaskDependencies($this_task, $holidays);
                }
            }
        }

        if ($task->dependents->count() > 0) {
            $tasks = ProjectTask::with([
                'dependencies', 'dependents'
            ])
            ->where('id', '!=', $task->id)
            ->whereIn('id', $task->dependents->pluck('child_id')->toArray())
            ->whereNotIn('id', $this->getUpdatedDependencies('task'))
            ->whereNotIn('status', ['done'])
            ->where('initiate_time_line', '<', $task->end_time_line)
            ->get();
            if (isset($tasks[0])) {
                foreach ($tasks as $key => $this_task) {
                    if($this_task->is_parallel == 1){
                        $start_date = getAvailableDate(date('Y-m-d', strtotime($task->initiate_time_line.'+1 days')), $holidays, 'forward');
                    }else{
                        $start_date = getAvailableDate(date('Y-m-d', strtotime($task->end_time_line.'+1 days')), $holidays, 'forward');
                    }

                    $end_date = getAvailableDate(date('Y-m-d', strtotime($start_date.'+'.count(dateRange($this_task->initiate_time_line, $this_task->end_time_line)).' days')), $holidays, 'forward');
                    if(strtotime($start_date) > strtotime($end_date)){
                        $start_date = $end_date;
                    }

                    $this_task->initiate_time_line = $start_date;
                    $this_task->end_time_line = $end_date;
                    $this_task->save();
                    $this->setUpdatedDependencies('task', $this_task->id);
                    $this->updateTaskDependencies($this_task, $holidays);
                }
            }
        }
    }

    public function setUpdatedEntites($type, $id)
    {
        $array = (session()->has('updated-entities') ? session()->get('updated-entities') : []);
        if(!isset($array[$type])){
            $array[$type] = [];
        }

        if(!in_array($id, $array[$type])){
            array_push($array[$type], $id);
        }

        session()->put('updated-entities', $array);
    }

    public function setUpdatedDependencies($type, $id)
    {
        $array = (session()->has('updated-dependencies') ? session()->get('updated-dependencies') : []);
        if(!isset($array[$type])){
            $array[$type] = [];
        }

        if(!in_array($id, $array[$type])){
            array_push($array[$type], $id);
        }

        session()->put('updated-dependencies', $array);
    }

    public function getUpdatedDependencies($type)
    {
        $array = (session()->has('updated-dependencies') ? session()->get('updated-dependencies') : []);
        if(!isset($array[$type])){
            $array[$type] = [];
        }

        return $array[$type];
    }

    public function move(Request $request)
    {
        DB::beginTransaction();
        try {
            session()->forget('gantt-chart-updates');

            if ($request->type == "T") {
                $task = ProjectTask::with([
                    'subDeliverable.deliverable.project.deliverables.subDeliverables.projectTasks',
                    'subDeliverable.deliverable.project.program.projects',
                    'subDeliverable.deliverable.project.portfolio.programs',
                    'dependencies', 'dependents'
                ])
                ->findOrFail($request->id);
                $task->sub_deliverable_id = $request->parent_id;
                $task->save();

                $task = ProjectTask::findOrFail($task->id);
                $this->progressUpdate($task, 'task');
                $this->setUpdatedEntites('task', $task->id);
                $this->updateBottomToTop($task, 'T');
            } elseif ($request->type == "M") {
                $milestone = SubDeliverables::with([
                    'deliverable.project.deliverables.subDeliverables.projectTasks',
                    'deliverable.project.program.projects',
                    'deliverable.project.portfolio.programs',
                    'dependencies', 'dependents'
                ])
                ->findOrFail($request->id);
                $milestone->deliverable_id = $request->parent_id;
                $milestone->save();

                $milestone = SubDeliverables::findOrFail($milestone->id);
                $this->progressUpdate($milestone, 'milestone');
                $this->updateBottomToTop($milestone, 'M');
            }

            $updates = session()->get('gantt-chart-updates');
            session()->forget('gantt-chart-updates');

            DB::commit();
            return response()->json([
                'success' => true,
                'message' => "Task has been Moved",
                'id' => $request->type . ":" . $request->id,
                'updates' => $updates,
            ]);
        } catch (\Throwable $th) {
            DB::rollback();
            return response()->json([
                'success' => false,
                'message' => $th->getMessage()
            ]);
        }
    }

    public function dependency($project_id)
    {
        try {
            if (explode(':', request()->get('parent'))[0] == 'P') {

                $parent = Deliverables::where('project_id', $project_id)->where('id', explode(':', request()->get('parent'))[1])->first();
                $child = Deliverables::where('project_id', $project_id)->where('id', explode(':', request()->get('child'))[1])->first();
                return view('my_project.backend.pages.dependency.phase', compact('parent', 'child'));

            } else if (explode(':', request()->get('parent'))[0] == 'M') {

                $parent = SubDeliverables::whereHas('deliverable', function ($query) use ($project_id) {
                    return $query->where('project_id', $project_id);
                })->where('id', explode(':', request()->get('parent'))[1])->first();
                $child = SubDeliverables::whereHas('deliverable', function ($query) use ($project_id) {
                    return $query->where('project_id', $project_id);
                })->where('id', explode(':', request()->get('child'))[1])->first();
                return view('my_project.backend.pages.dependency.milestone', compact('parent', 'child'));

            } else if (explode(':', request()->get('parent'))[0] == 'T') {

                $parent = ProjectTask::with(['user'])
                ->whereHas('subDeliverable.deliverable', function ($query) use ($project_id) {
                    return $query->where('project_id', $project_id);
                })->where('id', explode(':', request()->get('parent'))[1])->first();
                $child = ProjectTask::with(['user'])
                ->whereHas('subDeliverable.deliverable', function ($query) use ($project_id) {
                    return $query->where('project_id', $project_id);
                })->where('id', explode(':', request()->get('child'))[1])->first();
                return view('my_project.backend.pages.dependency.task', compact('parent', 'child'));

            }
        } catch (\Throwable $th) {
            return '';
        }
    }

    public function taskChangeRequestModalShow(ProjectTask $projectTask)
    {
        $max = 100;
        $total = $projectTask->weightage ? $projectTask->weightage : 0;

        $statusArr = getEnumOptions('project_task_changes', 'status');

        $options = ['<option value="' . null . '">Select Status</option>'];
        foreach ($statusArr as $status) {
            $options[] = '<option value="' . $status . '" ' . ($projectTask->status == $status ? 'selected' : '') . '>' . ucwords($status) . '</option>';
        }

        try {

            $output = '<form action="' . route('my_project.task.change.request.store') . '" method="post">
            <input type="hidden" name="do_not_check" value="1">
            <div class="modal-header">
            <h5 class="modal-title text-dark" id="projectActionModalLongTitle">Submit New Request</h5>
            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
            </button>
            </div>
            <div class="modal-body">
            <div class="form-row">
            <div class="form-group col-6">
                <ul>
                <li>Milestone Name: ' . $projectTask->subDeliverable->name . '</li>
                <li>Task Name : ' . $projectTask->name . '</li>
                <li>Weightage : ' . $projectTask->weightage . '</li>
                <li>Budget : ' . systemMoneyFormat($projectTask->budget) . '</li>
                </ul>
            </div>
            <div class="form-group col-6">
                <ul>
                <li>Hour: ' . $projectTask->hour . '</li>
                <li>Start At : ' . $projectTask->initiate_time_line . '</li>
                <li>End At : ' . $projectTask->end_time_line . '</li>
                <li>Assigned To : ' . $projectTask->user->name . '</li>
                </ul>
            </div>
            </div>
            <div class="form-row">
            <div class="form-group col-12">
            <label for="name">Name</label>
            <input type="text" name="name" id="name" class="form-control" required>
            </div>
            </div>
            <div class="form-row">
            <div class="form-group col-4">
            <label for="weightage">Weightage</label>
            <input type="number" name="weightage" id="weightage" class="form-control" required max="' . ($max - $total) . '">
            </div>
            <div class="form-group col-8">
            <label for="budget">Budget</label>
            <input type="text" name="budget" id="budget" class="form-control budget" required>
            </div>
            </div>
            <div class="form-row">
            <div class="form-group col-4">
            <label for="status">Change Status</label>
            <select name="status" id="status" class="form-control" style="width: 100%!important;" required>' .
                implode(',', $options)
                . '</select>
            </div>

            <div class="col-4 form-group">
            <label for="startAt">Start Date</label>
            <input type="date" name="initiate_time_line" id="startAt" class="form-control start_date" required min="' . $projectTask->initiate_time_line . '" max="' . $projectTask->end_time_line . '" value="' . date('Y-m-d', strtotime($projectTask->initiate_time_line)) . '"/>
            </div>
            <div class="col-4 form-group">
            <label for="endAt">End Date</label>
            <input type="date" name="end_time_line" id="endAt" class="form-control end_date" required min="' . $projectTask->start_at . '" max="' . $projectTask->end_time_line . '" value="' . date('Y-m-d', strtotime($projectTask->end_time_line)) . '"/>
            </div>
            </div>

            <div class="form-group">
            <label for="remarks">Remark</label>
            <textarea name="remarks" id="remarks"class="form-control" rows="3"></textarea>
            <input type="hidden" value="' . $projectTask->id . '" name="project_task_id" />
            </div>
            </div>
            <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
            <button type="submit" class="btn btn-primary">Save</button>
            </div>
            </form>';
            return response()->json($output, 200);
        } catch (\Throwable $th) {
            return response()->json($th->getMessage(), 406);
        }
    }

    public function storeTaskChangeRequest(Request $request)
    {
        DB::beginTransaction();
        $task = ProjectTask::findOrFail($request->project_task_id);
        try {

            $taskChange = new ProjectTaskChange();
            $taskChange->project_task_id = $task->id;
            $taskChange->name = $request->name;
            $taskChange->initiate_time_line = Carbon::parse($request->initiate_time_line);
            $taskChange->end_time_line = Carbon::parse($request->end_time_line);
            $taskChange->remarks = $request->remarks;
            $taskChange->weightage = $request->weightage;
            $taskChange->budget = (!empty($request->budget) ? str_replace(',', '', $request->budget) : 0);
            $taskChange->status = $request->status;
            $taskChange->save();

            $message = '<span class="notification-links"  data-title="Task Change Request">Project: ' . $task->subDeliverable->deliverable->project->name . '.Task: ' . $taskChange->name . '. You have a change request for a new task.</span>';

            CreateOrUpdateNotification('', $task->subDeliverable->deliverable->project->assign_to, $message, 'unread', '', '');

            DB::commit();
            return response()->json($taskChange, 200);
        } catch (\Throwable $th) {
            DB::rollback();
            return response()->json($th->getMessage(), 406);
        }
    }

    public function updateChangeRequest(Request $request, $id)
    {
        $request->validate([
            'change_status' => 'required'
        ]);

        DB::beginTransaction();
        try {
            $changed = ProjectTaskChange::with([
                'projectTask.subDeliverable.deliverable.project.deliverables.subDeliverables.projectTasks',
                'projectTask.subDeliverable.deliverable.project.program.projects',
                'projectTask.subDeliverable.deliverable.project.portfolio.programs',
                'projectTask.dependencies',
                'projectTask.dependents',
            ])
            ->findOrFail($id);
            $changed->change_status = $request->change_status;
            $changed->save();
            if ($request->change_status == 'approved') {
                if (!empty($changed->name) && $changed->projectTask->name != $changed->name) {
                    $changed->projectTask->name = $changed->name;
                }

                if (!empty(date('Y-m-d', strtotime($changed->initiate_time_line))) && date('Y-m-d', strtotime($changed->projectTask->initiate_time_line)) != date('Y-m-d', strtotime($changed->initiate_time_line)) && strtotime($changed->initiate_time_line) > 0) {
                    $changed->projectTask->initiate_time_line = $changed->initiate_time_line;
                }

                if (!empty(date('Y-m-d', strtotime($changed->end_time_line))) && date('Y-m-d', strtotime($changed->projectTask->end_time_line)) != date('Y-m-d', strtotime($changed->end_time_line)) && strtotime($changed->end_time_line) > 0) {
                    $changed->projectTask->end_time_line = $changed->end_time_line;
                }

                if (!empty($changed->weightage) && $changed->projectTask->weightage != $changed->weightage) {
                    $changed->projectTask->weightage = $changed->weightage;
                }

                if (!empty($changed->budget) && $changed->projectTask->budget != $changed->budget) {
                    $changed->projectTask->budget = $changed->budget;
                }

                $progess = false;
                if (!empty($changed->status) && $changed->projectTask->status != $changed->status) {
                    $changed->projectTask->status = $changed->status;

                    if ($changed->status == 'done') {
                        $progess = true;
                    }
                }

                $changed->projectTask->save();

                if ($progess) {
                    $subDeliverable = $changed->projectTask->subDeliverable;
                    $subDeliverable->status_at = $subDeliverable->status_at + (($subDeliverable->weightage * $changed->projectTask->weightage) / 100);
                    $subDeliverable->save();

                    $deliverable = $subDeliverable->deliverable;
                    $deliverable->status_at = $deliverable->status_at + (($deliverable->weightage * $subDeliverable->status_at) / 100);
                    $deliverable->save();

                    $project = $deliverable->project;
                    $project->status_at = $project->status_at + ((100 * $deliverable->status_at) / 100);
                    $project->save();
                }
                $this->setUpdatedEntites('task', $changed->projectTask->id);
                $this->updateBottomToTop(ProjectTask::findOrFail($changed->projectTask->id), 'T');
            }

            DB::commit();
            return $this->backWithSuccess("Action has beeen executed successfully.");
        } catch (\Throwable $th) {
            DB::rollback();
            return $this->backWithError($th->getMessage());
        }
    }

    public function logHeaderColumns($value='')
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

    public function projectLogs($project_id)
    {
        try {
            $project = Project::findOrFail($project_id);

            if (request()->ajax()) {
                $taskChangeRequests = ProjectTaskChange::with([
                    'projectTask.subDeliverable.deliverable.project'
                ])
                ->whereHas('projectTask.subDeliverable.deliverable', function($query) use($project){
                    return $query->where('project_id', $project->id);
                })
                ->when(!datatableOrdering(), function($query){
                    return $query->orderby('id', 'desc');
                });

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
                    return '<a class="btn btn-dark btn-xs mb-2">'.ucwords($changed->change_status).'</a>';
                })
                ->rawColumns(['task', 'name', 'start_at', 'end_at', 'weightage_%', 'budget', 'status', 'actions'])
                ->toJson();
            }

            return view('my_project.backend.pages.project-logs', [
                'title' => $project->name.' Logs',
                'project' => $project,
                'headerColumns' => $this->logHeaderColumns()
            ]);
        } catch (\Throwable $th) {
            return $this->backWithError($th->getMessage());
        }
    }

    public function taskRedoModalShow($id)
    {
        $task = ProjectTask::with([
            'subDeliverable'
        ])->findOrFail($id);

        try {
            return view('my_project.backend.pages.forms.task.redo', [
                'task' => $task,
                'subTasks' => ProjectTask::where('parent_id', ($task->parent_id == 0 ? $task->id : $task->parent_id))
                ->where('status', '!=', 'done')
                ->count(),
                'maxWeightage' => 100,
            ]);
        } catch (\Throwable $th) {
            return $th->getMessage();
        }
    }

    public function taskRedoStoreAndUpdate(Request $request, ProjectTask $projectTask)
    {
        DB::beginTransaction();

        $request->validate([
            'name' => 'required',
            'weightage' => 'required',
            'days' => 'required',
            'initiate_time_line' => 'required',
            'end_time_line' => 'required',
        ]);

        $projectTask = ProjectTask::findOrFail($request->project_task_id);
        $timestamp1 = strtotime($request->initiate_time_line);
        $timestamp2 = strtotime($request->end_time_line);
        $estimatedDays = abs($timestamp2 - $timestamp1) / (60 * 60);
        try {

            $task = new ProjectTask();
            $task->parent_id = ($projectTask->parent_id == 0 ? $projectTask->id : $projectTask->parent_id);
            $task->sub_deliverable_id = $projectTask->sub_deliverable_id;
            $task->name = $request->name;
            $task->hour = $estimatedDays;
            $task->initiate_time_line = Carbon::parse($request->initiate_time_line);
            $task->end_time_line = Carbon::parse($request->end_time_line);
            $task->remarks = $request->remarks;
            $task->weightage = $request->weightage;
            $task->budget = (!empty($request->budget) ? str_replace(',', '', $request->budget) : 0);
            $task->user_id = $projectTask->user_id;
            $task->save();

            if (isset(explode(',', $projectTask->dependencies)[0])) {
                foreach (explode(',', $projectTask->dependencies) as $parent_id) {
                    Dependency::create([
                        'type' => 'task',
                        'parent_id' => $parent_id,
                        'child_id' => $task->id,
                    ]);
                }
            }

            $task->departments()->sync(explode(',', $projectTask->departments));

            // $message = '<span class="notification-links"  data-title="Task Details">Project: ' . $task->subDeliverable->deliverable->project->name . '.Task: ' . $task->name . '. You have assigned a new task.</span>';
            // CreateOrUpdateNotification('', $task->user_id, $message, 'unread', '', '');

            $this->setUpdatedEntites('task', $projectTask->id);
            $this->updateBottomToTop(ProjectTask::findOrFail($projectTask->id), 'T');

            DB::commit();
            return response()->json([
                'success' => true,
                'message' => "Task Redo Request has been submitted Successfully"
            ]);
        } catch (\Throwable $th) {
            DB::rollback();
            return response()->json([
                'success' => false,
                'message' => $th->getMessage()
            ]);
        }
    }

    public function subTaskHeaderColumns()
    {
        return array(
            ['SL', 'SL', 'text-center'],
            ['task', 'task'],
            ['duration', 'duration', 'text-center'],
            ['details', 'details'],
            ['budget', 'budget', 'text-right'],
            ['status', 'status', 'text-center'],
            ['actions', 'actions', 'text-center'],
        );
    }

    public function subTasks($id)
    {
        try {
            $task = ProjectTask::with([
                'user',
                'subDeliverable.deliverable.project'
            ])->findOrFail($id);
            $closed = ($task->subDeliverable->deliverable->project->is_paused == 1 || $task->subDeliverable->deliverable->project->is_closed != 0 ? true : ( $task->subDeliverable->deliverable->is_closed == 1 ? true : false));

            if (request()->ajax()) {
                $subTasks = ProjectTask::where('parent_id', $task->id);

                return DataTables::of($subTasks)
                    ->addIndexColumn()
                    ->addColumn('task', function ($task) {
                        return $task->name;
                    })
                    ->filterColumn('task', function ($query, $keyword) {
                        return $query->where('name', 'LIKE', '%' . $keyword . '%');
                    })
                    ->orderColumn('task', function ($query, $order) {
                        return $query->orderBy('name', $order);
                    })
                    ->addColumn('duration', function ($task) {
                        return '<strong>'.date('Y-m-d', strtotime($task->initiate_time_line)).'</strong> to <strong>'.date('Y-m-d', strtotime($task->end_time_line)).'</strong>';
                    })
                    ->filterColumn('duration', function ($query, $keyword) {
                        return $query->where('initiate_time_line', 'LIKE', '%' . $keyword . '%');
                    })
                    ->orderColumn('duration', function ($query, $order) {
                        return $query->orderBy('initiate_time_line', $order);
                    })
                    ->addColumn('details', function ($task) {
                        return $task->remarks;
                    })
                    ->filterColumn('details', function ($query, $keyword) {
                        return $query->where('remarks', 'LIKE', '%' . $keyword . '%');
                    })
                    ->orderColumn('details', function ($query, $order) {
                        return $query->orderBy('remarks', $order);
                    })
                    ->editColumn('budget', function ($task) {
                        return systemMoneyFormat($task->budget);
                    })
                    ->filterColumn('budget', function ($query, $keyword) {
                        return $query->where('budget', 'LIKE', '%' . $keyword . '%');
                    })
                    ->orderColumn('budget', function ($query, $order) {
                        return $query->orderBy('budget', $order);
                    })
                    ->editColumn('status', function ($task) use($closed) {
                        return view('my_project.backend.pages.tasks.status', compact('task', 'closed'))->render();
                    })
                    ->addColumn('actions', function ($task) {
                        if(auth()->user()->hasPermissionTo('project-task-redo-action') && $task->status == 'done'){
                            $redo = '<a class="btn btn-sm btn-primary" onclick="showForm(';
                            $redo .= "'".route('my_project.task.redo.action', $task->id)."', 'las la-refresh', 'Task for Redo')";
                            $redo .= '"><i class="las la-redo"></i>Redo</a>';
                            return $redo;
                        }
                    })
                    ->rawColumns(['duration', 'status', 'actions'])
                    ->toJson();
            }

            return view('my_project.backend.pages.tasks.subtasks', [
                'title' => 'Sub Tasks of #'.$task->name,
                'task' => $task,
                'closed' => $closed,
                'headerColumns' => $this->subTaskHeaderColumns()
            ]);
        } catch (\Throwable $th) {
            return $this->backWithError($th->getMessage());
        }
    }

    public function projectStatusChart($project_id)
    {
        try {
            $project = Project::with([

            ])->findOrFail($project_id);

            $tasks = ProjectTask::with([
                'subDeliverable.deliverable',
                'user',
                'departments'
            ])
            ->whereHas('subDeliverable.deliverable', function ($query) use ($project_id) {
                return $query->where('project_id', $project_id);
            });

            if (request()->get('stage') == 'Done') {
                $tasks->where('status', 'done');
            } else if (request()->get('stage') == 'Upcoming') {
                $tasks->where([
                    ['status', '!=', 'done'],
                    ['initiate_time_line', '>', date('Y-m-d')],
                ]);
            } else if (request()->get('stage') == 'Ongoing') {
                $tasks->where([
                    ['initiate_time_line', '<=', date('Y-m-d')],
                    ['end_time_line', '>=', date('Y-m-d')],
                    ['status', '!=', 'done'],
                ]);
            } else if (request()->get('stage') == 'Delay') {
                $tasks->where([
                    ['status', '!=', 'done'],
                    ['end_time_line', '<', date('Y-m-d')],
                ]);
            }

            $tasks = $tasks->get();

            return response()->json([
                'title' => $project->name . ' # '.request()->get('stage').' Status',
                'body' => view('my_project.backend.pages.details.project_total_status', [
                    'title' => $project->name . ' # '.request()->get('stage').' Status',
                    'tasks' => $tasks
                ])->render()
            ]);
        } catch (\Throwable $th) {
            return response()->json([
                'title' => 'Whoops!',
                'body' => $th->getMessage()
            ]);
        }
    }
}
