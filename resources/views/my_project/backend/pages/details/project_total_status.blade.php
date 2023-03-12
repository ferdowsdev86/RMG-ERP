<table class="table table-bordered table-striped table-hover">
    <thead>
        <tr class="bg-dark text-white text-center">
            <th>Phase</th>
            <th>Milestone</th>
            <th>Task</th>
            <th>From</th>
            <th>To</th>
            <th>Weightage (%)</th>
            <th>Assigned to</th>
            <th>Department</th>
            <th>Status</th>
        </tr>
    </thead>
    <tbody>
        @if(isset($tasks[0]))
        @foreach($tasks as $key=> $task)
        <tr>
            <td>{{ isset($task->subDeliverable->deliverable->name)?$task->subDeliverable->deliverable->name:'' }}</td>
            <td>{{ isset($task->subDeliverable->name)?$task->subDeliverable->name:'' }}</td>
            <td>{{ $task->name }}</td>
            <td>{{ date('M jS, y', strtotime($task->initiate_time_line)) }}</td>
            <td>{{ date('M jS, y', strtotime($task->end_time_line)) }}</td>
            <td class="text-center">{{ $task->weightage }}</td>
            <td>{{ isset($task->user->name) ? $task->user->name : '' }}</td>
            <td>{{ $task->departments->pluck('hr_department_name')->implode(',') }}</td>
            <td>{{ ucwords($task->status) }}</td>
        </tr>
        @endforeach
        @endif
    </tbody>
</table>
