@php
$projectTasks = getProjectTasks($project->id);
$deliverables = collect($project->deliverables)->sortBy('serial');
if((auth()->user()->hasRole('Primary-User') || auth()->user()->hasRole('Employee'))){
    $deliverables = $deliverables->filter(function ($deliverable, $key) use($projectTasks) {
        return $deliverable->subDeliverables->filter(function ($subDeliverable, $key) use($projectTasks) {
            return $subDeliverable->projectTasks->filter(function ($projectTask, $key) use($projectTasks) {
                return in_array($projectTask->id, $projectTasks);
            });
        });
    });
    $deliverables->all();
}
@endphp

@php
    $psl = 0;
    $msl = 0;
    $tsl = 0;
@endphp
@if($deliverables->count() > 0)
@foreach($deliverables as $key => $deliverable)
@php
    $closed = ($project->is_paused == 1 || $project->is_closed != 0 ? true : (
    $deliverable->is_closed == 1 ? true : false));
    $psl++;
@endphp
    <tr class="projectTable-tr" data-type="phase" data-closed="{{ $closed }}" {!! auth()->
        user()->hasAllPermissions(['project-manage', 'phase-actions']) || auth()->user()->hasRole('Super Admin') ?
        'data-role="'.route('my_project.deliverable.show', $deliverable->id).'"' : '' !!} data-edit-title="Edit Phase #{{ $deliverable->name }}">
        <td width="3%" class="phase-td text-center">
            <strong>[P{{ $psl }}]</strong>
        </td>
        <td width="10%" class="phase-td">
            <div style="width: 100%">
                <div style="width: 90%;float: left;clear: right">
                    <span class="float-left">
                        <h4 class="text-dark mb-0"><strong>{{ $deliverable->name }}</strong></h4>
                        <ul class="pl-3">
                            <li>From: <strong>{{ date('M jS, y', strtotime($deliverable->start_at)) }}</strong></li>
                            <li>To <strong>{{ date('M jS, y', strtotime($deliverable->end_at)) }}</strong></li>
                            <li>Budget: <strong>{{ systemMoneyFormat($deliverable->budget) }}</strong></li>
                            <li>Progress: <strong>{{ $deliverable->status_at }}%</strong></li>
                        </ul>
                    </span>
                </div>
                <div style="width: 10%;float: left;clear: right">
                    @if(!$closed && (auth()->user()->hasAllPermissions(['project-manage', 'milestone-manage-store']) || auth()->user()->hasRole('Super Admin')))
                        <span class="float-right"><a href="javascript:void(0)" onclick="showForm($(this).attr('data-action'), 'las la-plus-circle', 'Add New Milestone')"
                        data-action="{{ route('my_project.modal-show',$deliverable->id)}}"><i class="las la-plus-circle"
                        style="font-size: 24px"></i></a></span>
                    @endif
                </div>
            </div>
        </td>
        <td width="5%" class="phase-td text-center">
            <strong>{{ $deliverable->weightage }}</strong>
        </td>
        <td width="82%" class="p-0">
            @php
                $subDeliverables = collect($deliverable->subDeliverables)->sortBy('serial');
                if((auth()->user()->hasRole('Primary-User') || auth()->user()->hasRole('Employee'))){
                    $subDeliverables = $subDeliverables->filter(function ($subDeliverable, $key) use($projectTasks) {
                        return $subDeliverable->projectTasks->filter(function ($projectTask, $key) use($projectTasks) {
                            return in_array($projectTask->id, $projectTasks);
                        });
                    });
                    $subDeliverables->all();
                }
            @endphp
            @if($subDeliverables->count() > 0)
            <table class="project-sub-Table" border="0" cellpadding="0" cellspacing="0">
                @foreach($subDeliverables as $subDeliverable)
                @php 
                    $msl++;
                    $dataAction = auth()->user()->hasAllPermissions(['project-manage','milestone-manage-delete','milestone-manage-store']) || auth()->user()->hasRole('Super
                            Admin') ? true : false;
                @endphp
                <tr class="project-sub-Table-tr" data-type="milestone" 
                    @if($dataAction) 
                        data-role="{{ route('my_project.sub-deliverable.show', $subDeliverable->id) }}"

                        data-action="{{ route('my_project.sub-deliverable.destroy', $subDeliverable->id) }}"
                    @endif

                    data-closed="{{ $closed }}"

                    data-edit-title="Edit Milestone #{{ $subDeliverable->name }}"
                >
                    <td width="12%" class="milestone-td">
                        <div style="width: 100%">
                            <div style="width: 90%;float: left;clear: right">
                                <span class="float-left">
                                    <h5 class="text-dark mb-0"><strong>{{ '[M'.$msl.'] '.$subDeliverable->name }}</strong></h5>
                                    <ul class="pl-3">
                                        <li>From: <strong>{{ date('M jS, y', strtotime($subDeliverable->start_at)) }}</strong></li>
                                        <li>To <strong>{{ date('M jS, y', strtotime($subDeliverable->end_at)) }}</strong></li>
                                        <li>Budget: <strong>{{ systemMoneyFormat($subDeliverable->budget) }}</strong></li>
                                        <li>Progress: <strong>{{ $subDeliverable->status_at }}%</strong></li>
                                    </ul>
                                </span>
                            </div>
                            <div style="width: 10%;float: left;clear: right">
                                @if(!$closed && (auth()->user()->hasAllPermissions(['project-manage','task-manage-store']) || auth()->user()->hasRole('Super Admin')))
                                    <span class="float-right">
                                        <a data-action="{{ route('my_project.modal-show-task', $subDeliverable->id) }}" onclick="showForm($(this).attr('data-action'), 'las la-plus-circle', 'Add New Task')">
                                            <i class="las la-plus-circle" style="font-size: 24px"></i>
                                        </a>
                                    </span>
                                @endif
                            </div>
                        </div>
                    </td>
                    <td width="5%" class="milestone-td text-center">
                        <strong>{{ $subDeliverable->weightage }}</strong>
                    </td>
                    <td width="10%" class="milestone-td">
                        @foreach($subDeliverable->departments as $department)
                        <p class="badge badge-primary">{{ $department->hr_department_name }}</p>
                        @endforeach
                    </td>
                    <td width="55%" class="p-0 task-table">
                    @php
                        $tasks = collect($subDeliverable->projectTasks->where('parent_id', 0))->sortBy('serial')
                        ->when((auth()->user()->hasRole('Primary-User') || auth()->user()->hasRole('Employee')),
                        function($query) use($projectTasks){
                            return $query->whereIn('id', $projectTasks);
                        });
                    @endphp
                    @if($tasks->count() > 0)
                    <table class="project-task-Table" border="0" cellpadding="0" cellspacing="0">
                        <tbody style="border-bottom: 1px solid #dee2e6 !important">
                        @foreach($tasks as $projectTask)
                        @php
                            $editDelete = (auth()->user()->hasAllPermissions(['project-manage','task-manage-store','task-manage-delete']) ||
                            auth()->user()->hasRole('Super Admin') ? ($projectTask->status != 'done') : false);
                            $tsl++;
                        @endphp
                            <tr class="project-task-Table-tr dataRow" data-type="task" 
                            data-closed="{{ $closed }}" data-status="{{ $projectTask->status }}"

                            @if($editDelete) 
                                data-role="{{route('my_project.task.show', $projectTask->id)}}"
                                data-action="{{route('my_project.task.destroy', $projectTask->id)}}" 
                            @endif

                                data-task-id="{{$projectTask->id}}" 

                            @if($projectTask->status != 'done' && auth()->user()->hasAllPermissions(['project-task-change-request-action']))
                                data-task-action="{{route('my_project.task.change.request', $projectTask->id)}}"
                            @endif
                            
                            @if(auth()->user()->hasAllPermissions(['project-task-change-request-list']))
                                data-change-logs="{{url('pms/task-change-requests/'.$projectTask->id)}}"
                            @endif

                            @if($projectTask->status == 'done')
                                @if(auth()->user()->hasPermissionTo('project-task-redo-action'))
                                    data-redo-action="{{route('my_project.task.redo.action', $projectTask->id)}}"
                                @endif

                                @if(auth()->user()->hasPermissionTo('sub-tasks'))
                                    data-redo-show="{{route('my_project.subtask.index', $projectTask->id)}}" 
                                @endif
                            @endif 

                            data-edit-title="Edit Task #{{ $projectTask->name }}"
                            >

                            <td width="10%" class="task-td">
                                <a @can('task-attachment-show') href="{{ url('pms/tasks/'.$projectTask->id) }}"
                                    target="_blank" @endcan><strong>{{ '[T'.$tsl.']' }}</strong> {{ $projectTask->name }}</a>
                                </td>
                                <td width="5%" class="task-td text-center">
                                    <strong>{{ $projectTask->weightage }}</strong>
                                </td>
                                <td width="10%" class="task-td">
                                    <p class="badge badge-primary">{{ $projectTask->user ? $projectTask->user->name : '' }}
                                    </p>
                                </td>
                                <td width="3%" class="task-td text-center">{{ $projectTask->hour }}</td>
                                <td width="5%" class="task-td">{{ date('d-M-y', strtotime($projectTask->initiate_time_line)) }}</td>
                                <td width="5%" class="task-td">{{ date('d-M-y', strtotime($projectTask->end_time_line)) }}</td>
                                <td width="10%" class="task-td">{{ $projectTask->remarks }}</td>
                                <td width="7%" class="task-td">
                                    <div class="form-group mb-0">
                                        @if($projectTask->status ==='done')
                                            <p class="font-weight-bold text-success text-center mb-0">Done</p>
                                        @else
                                            @if((!$closed && !auth()->user()->hasRole('Super Admin')) && (auth()->user()->hasAllPermissions(['project-manage','project-manage-task-action']) || $projectTask->user_id == auth()->user()->id))
                                                <select data-action="{{ route('my_project.insert-action',$projectTask->id) }}"
                                                    class="form-control" onchange="taskStatusUpdate($(this))">
                                                    <option {{ $projectTask->status === 'processing'?'selected':'' }}
                                                        value="processing">Processing</option>
                                                        <option {{ $projectTask->status === 'pending'?'selected':'' }} value="pending">
                                                        Pending</option>
                                                        <option {{ $projectTask->status === 'done'?'selected':'' }} value="done">Done
                                                        </option>
                                                </select>
                                            @endif
                                        @endif
                                        </div>
                                    </td>
                                </tr>
                                @endforeach
                            </table>
                            @endif
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
            @endif
        </td>
    </tr>
@endforeach
@endif


<script type="text/javascript">
    $(document).ready(function() {
        $.each($('.phase-td'), function(index, val) {
            var element = $(this);
            element.bind("contextmenu", function(e) {
                e.preventDefault();
                loadContextMenu(element.parent(), e);
            });

            element.click(function(event) {
                $('#contextMenu').remove();
            });
        });

        $.each($('.milestone-td'), function(index, val) {
            var element = $(this);
            element.bind("contextmenu", function(e) {
                e.preventDefault();
                loadContextMenu(element.parent(), e);
            });

            element.click(function(event) {
                $('#contextMenu').remove();
            });
        });

        $.each($('.task-td'), function(index, val) {
            var element = $(this);
            element.bind("contextmenu", function(e) {
                e.preventDefault();
                loadContextMenu(element.parent(), e);
            });

            element.click(function(event) {
                $('#contextMenu').remove();
            });
        });
    });
</script>