<table class="table table-bordered">
    <thead>
        <tr class="bg-dark text-white text-center">
            <th>Project</th>
            <th>Phase</th>
            <th>Milestone</th>
            <th>Weightage (%)</th>
            <th>From</th>
            <th>To</th>
            <th>Budget</th>
            <th>Progress</th>
            <th width="25%">Tasks</th>
        </tr>
    </thead>
    <tbody>
        <tr>
            <td>{{ isset( $milestone->deliverable->project->name)? $milestone->deliverable->project->name:'' }}</td>
            <td>{{ isset($milestone->deliverable->name)?$milestone->deliverable->name:'' }}</td>
            <td>{{ $milestone->name }}</td>
            <td class="text-center">{{ $milestone->weightage }}</td>
            <td>{{ date('M jS, y', strtotime($milestone->start_at)) }}</td>
            <td>{{ date('M jS, y', strtotime($milestone->end_at)) }}</td>
            <td class="text-right">{{ systemMoneyFormat($milestone->budget) }}</td>
            <td>{{ $milestone->status_at }}%</td>
            <td>{{ collect($milestone->projectTasks)->sortBy('serial')->pluck('name')->implode(', ') }}</td>
        </tr>
    </tbody>
</table>

<table class="table table-bordered table-striped table-hover">
    <thead>
        <tr class="bg-dark text-white text-center">
            <th>Tasks</th>
            <th>From</th>
            <th>To</th>
            <th>Weightage (%)</th>
            <th>Budget</th>
            <th>Assigned to</th>
            <th>Department</th>
            <th>Status</th>
        </tr>
    </thead>
    <tbody>
        @if(collect($milestone->projectTasks)->sortBy('serial')->count() > 0)
            @foreach(collect($milestone->projectTasks)->sortBy('serial')->where('parent_id',0) as $t_key => $task)
                <tr>
                    <td>
                        <strong class="text-primary" onclick="showStatus('{{ $task->id }}', 'task')" style="cursor: pointer">{{ $task->name }}</strong>
                        </td>
                    <td>{{ date('M jS, y', strtotime($task->initiate_time_line)) }}</td>
                    <td>{{ date('M jS, y', strtotime($task->end_time_line)) }}</td>
                    <td class="text-center">{{ $task->weightage }}</td>
                    <td class="text-right">{{ systemMoneyFormat($task->budget) }}</td>
                    <td>{{ isset($task->user->name) ? $task->user->name : '' }}</td>
                    <td>{{ $task->departments->pluck('hr_department_name')->implode(',') }}</td>
                    <td>{{ ucwords($task->status) }}</td>
                </tr>
            @endforeach
        @endif
    </tbody>
</table>