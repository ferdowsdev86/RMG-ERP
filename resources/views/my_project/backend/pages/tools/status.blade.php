@if($project->boards->where('is_approved', '!=', 1)->count() == 0)
    <div class="form-group mb-0">
        <select class="form-control" onchange="updateProjectStatus($(this))" style="width: 100%" data-action="{{ route('my_project.insert-project-action', $project) }}" data-project-id="{{ $project->id }}">
            @if($project->status === "waiting_for_submit")
            <option {{ $project->status === 'waiting_for_submit'?'selected':'' }} value="waiting_for_submit">Draft</option>
            @endif
            
            <option {{ $project->status === 'pending'?'selected':'' }} value="pending">Pending</option>
            <option {{ $project->status === 'approved'?'selected':'' }} value="approved">Approved</option>
            <option {{ $project->status === 'halt'?'selected':'' }} value="halt">Halt</option>
            <option {{ $project->status === 'planned'?'selected':'' }} value="planned">Planned</option>
            
            @if(!auth()->user()->hasRole('Sponsor'))
            <option {{ $project->status === 'reapproval'?'selected':'' }} value="reapproval">Send For Reapproval</option>
            @endif

        </select>
    </div>
@else
    <a class="btn btn-xs btn-warning">Waiting for Project Board Approval</a>
@endif