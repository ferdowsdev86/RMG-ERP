<a href="{{ url('pms/my-project-view/'.$project->id) }}"
    data-toggle="tooltip" title="Project View"
    class="btn btn-xs btn-success text-white mb-1">
    <i class="las la-eye"></i>
</a>

@can('project-manage-create')
    @if($project->status === "waiting_for_submit")
        <a href="{{ route('my_project.project-submit', $project->id) }}"
            data-toggle="tooltip" title="Submit project for approval"
            class="btn btn-xs btn-info text-white mb-1"
            data-original-title="Submit project for approval">
            <i class="las la-paper-plane projectSubmitBtn"></i>
        </a>
    @endif
@endcan

<a href="{{ url('pms/my-project/'.$project->id) }}" data-toggle="tooltip" title="Project Show" class="btn btn-xs mb-1 btn-success text-white">
<i class="las la-tasks"></i>
</a>

@can('project-manage-gantt-chart')
<a href="{{ route('my_project.gantt-chart', $project->id) }}?monthly"
    data-toggle="tooltip" title="Project Gantt Chart"
    class="btn btn-xs mb-1 btn-primary text-white">
    <i class="las la-project-diagram"></i>
</a>
@endif

@can('project-manage-action')
    @if($project->boards->where('is_approved', '!=', 1)->count() == 0 && $project->is_closed == 0)
        <a class="mb-1 btn btn-success btn-xs btn-pause btn-pause-{{ $project->id }}" title="Project Pause" data-project-id="{{ $project->id }}" @if($project->is_paused == 1) style="display: none" @endif onclick="pauseProject('{{ $project->id  }}')">
            <i class="las la-pause-circle"></i>
        </a>
        <a title="Project Resumed" class="mb-1 btn btn-danger btn-xs btn-play btn-play-{{ $project->id }}" data-project-id="{{ $project->id }}" @if($project->is_paused == 0) style="display: none" @endif onclick="playProject('{{ $project->id  }}')">
            <i class="las la-play-circle"></i>
        </a>
    @endif
@endcan

@can('project-manage-phase-list')
    <a class="mb-1 btn btn-info btn-xs" title="Project Phase List" href="{{ url('pms/my-project/'.$project->id.'/phases') }}">
        <i class="lab la-stack-exchange"></i>
    </a>
@endcan

@can('project-manage-show')
    <a class="mb-1 btn btn-primary btn-xs" title="Project Status" href="{{ route('my_project.status', $project->id) }}">
        <i class="las la-chart-bar"></i>
    </a>
@endcan

@can('project-manage-edit')
    @if($project->is_closed == 0)
        <a class="mb-1 btn btn-success btn-xs" title="Project Edit" href="{{ route('my_project.my-project.edit',$project->id) }}?source={{ (str_replace(url('/').'/', '', url()->current())) }}"><i class="las la-edit"></i>
        </a>
    @endif
@endcan

@if(auth()->user()->hasPermissionTo('project-manage-close'))
    @if($project->boards->where('is_approved', '!=', 1)->count() == 0)
        @if($project->is_closed == 0)
        <a class="mb-1 btn btn-dark btn-xs" title="Project Close" href="{{ url('pms/my-project/'.$project->id.'/close') }}">
            <i class="las la-lock"></i>
        </a>
        @else
        <a class="mb-1 btn btn-success btn-xs" title="Project Close">
            <i class="las la-lock"></i>
        </a>
        @endif
    @endif
@endif

@if(auth()->user()->hasRole('Project-Board') && in_array(auth()->user()->id, $project->boards->pluck('member_id')->toArray()))
    @php
        $board = $project->boards->where('member_id', auth()->user()->id)->first();
    @endphp
    @if($board->is_approved == 0)
        <a class="btn btn-xs mb-1 btn-success btn-approve btn-approve-{{ $board->id }}" onclick="approveProject('{{ $board->id }}')" data-board-id="{{ $board->id }}" title="Approve"><i class="la la-check"></i></a>
        <a class="btn btn-xs mb-1 btn-danger btn-deny btn-deny-{{ $board->id }}" data-board-id="{{ $board->id }}" onclick="denyProject('{{ $board->id }}')" title="Deny"><i class="la la-ban"></i></a>
        <a class="btn btn-xs mb-1 btn-success btn-approved-{{ $board->id }}" style="display: none" title="Approved"><i class="las la-check-circle"></i></a>
        <a class="btn btn-xs mb-1 btn-danger btn-denied-{{ $board->id }}" style="display: none" title="Denied"><i class="las la-times-circle"></i></a>
    @elseif($board->is_approved == 1)
        <a class="btn btn-xs mb-1 btn-success" title="Approved"><i class="las la-check-circle"></i></a>
    @elseif($board->is_approved == 2)
        <a class="btn btn-xs mb-1 btn-danger btn-denied-{{ $board->id }}" title="Denied"><i class="las la-times-circle"></i></a>
        <a class="btn btn-xs mb-1 btn-success btn-approve btn-approve-{{ $board->id }}" onclick="approveProject('{{ $board->id }}')" data-board-id="{{ $board->id }}" title="Approve"><i class="la la-check"></i></a>
        <a class="btn btn-xs mb-1 btn-success btn-approved-{{ $board->id }}" style="display: none" title="Approved"><i class="las la-check-circle"></i></a>
    @endif
@endif