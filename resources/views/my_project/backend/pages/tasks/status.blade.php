<div class="form-group mb-0">
    @if($task->status ==='done')
        <p class="font-weight-bold text-success text-center mb-0">Done</p>
    @else
        @if((!auth()->user()->hasRole('Super Admin') && !$closed) && (auth()->user()->hasAllPermissions('project-manage','project-manage-task-action') || $task->user_id == auth()->user()->id))
            <select data-action="{{ route('my_project.insert-action',$task->id) }}"  class="form-control" onchange="taskStatusUpdate($(this))">
                <option {{ $task->status === 'processing'?'selected':'' }} value="processing">Processing</option>
                <option {{ $task->status === 'pending'?'selected':'' }} value="pending">Pending</option>
                <option {{ $task->status === 'done'?'selected':'' }} value="done">Done</option>
            </select>
        @endif
    @endif
</div>