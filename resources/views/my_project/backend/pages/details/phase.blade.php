<table class="table table-bordered">
    <thead>
        <tr class="bg-dark text-white text-center">
            <th>Project</th>
            <th>Phase</th>
            <th>Weightage (%)</th>
            <th>From</th>
            <th>To</th>
            <th>Budget</th>
            <th>Progress</th>
            <th width="25%">Milestones</th>
        </tr>
    </thead>
    <tbody>
        <tr>
            <td>{{ isset($phase->project->name)?$phase->project->name:'' }}</td>
            <td>{{ isset($phase->name)?$phase->name:'' }}</td>
            <td class="text-center">{{ $phase->weightage }}</td>
            <td>{{ date('M jS, y', strtotime($phase->start_at)) }}</td>
            <td>{{ date('M jS, y', strtotime($phase->end_at)) }}</td>
            <td class="text-right">{{ systemMoneyFormat($phase->budget) }}</td>
            <td>{{ $phase->status_at }}%</td>
            <td>{{ isset($phase->subDeliverables)? $phase->subDeliverables->pluck('name')->implode(', ') :''}}</td>
        </tr>
    </tbody>
</table>

<table class="table table-bordered table-striped table-hover">
    <thead>
        <tr class="bg-dark text-white text-center">
            <th>Milestones</th>
            <th>Tasks</th>
            <th>From</th>
            <th>To</th>
            <th>Weightage (%)</th>
            <th>Assigned to</th>
            <th>Department</th>
            <th>Status</th>
        </tr>
    </thead>
    <tbody>
        @php
        $sd_rowspan = 0;
        @endphp
        @if(collect($phase->subDeliverables)->sortBy('serial')->count() > 0)
        @foreach(collect($phase->subDeliverables)->sortBy('serial') as $sd_key => $subDeliverable)
        @if(collect($subDeliverable->projectTasks)->sortBy('serial')->count() > 0)
        @php
        $sd_rowspan++;
        @endphp
        @foreach(collect($subDeliverable->projectTasks)->sortBy('serial') as $t_key => $task)
        @php
        $sd_task_count = collect($subDeliverable->projectTasks)->sortBy('serial')->count();
        @endphp
        <tr>
            @if($t_key == 0)
            <td rowspan="{{ $sd_task_count }}" style="vertical-align: middle !important">
                <span class="float-left">
                    <h5 class="text-primary mb-2 mt-2" onclick="showStatus('{{ $subDeliverable->id }}', 'milestone')" style="cursor: pointer"><strong>{{ $subDeliverable->name }}</strong></h5>
                    <ul class="pl-3">
                        <li>From: <strong>{{ date('M jS, y', strtotime($subDeliverable->start_at)) }}</strong></li>
                        <li>To <strong>{{ date('M jS, y', strtotime($subDeliverable->end_at)) }}</strong></li>
                        <li>Budget: <strong>{{ systemMoneyFormat($subDeliverable->budget) }}</strong></li>
                        <li>Progress: <strong>{{ $subDeliverable->status_at }}%</strong></li>
                    </ul>
                </span>
            </td>
            @endif

            <td>{{ $task->name }}</td>
            <td>{{ date('M jS, y', strtotime($task->initiate_time_line)) }}</td>
            <td>{{ date('M jS, y', strtotime($task->end_time_line)) }}</td>
            <td class="text-center">{{ $task->weightage }}</td>
            <td>{{ isset($task->user->name) ? $task->user->name : '' }}</td>
            <td>{{ $task->departments->pluck('hr_department_name')->implode(',') }}</td>
            <td>{{ ucwords($task->status) }}</td>
        </tr>
        @endforeach
        @else
        @php
        $sd_rowspan++;
        @endphp
        <tr>
            <td>
                <span class="float-left">
                    <h5 class="text-primary mb-2 mt-2" onclick="showStatus('{{ $subDeliverable->id }}', 'milestone')" style="cursor: pointer"><strong>{{ $subDeliverable->name }}</strong></h5>
                    <ul class="pl-3">
                        <li>From: <strong>{{ date('M jS, y', strtotime($subDeliverable->start_at)) }}</strong></li>
                        <li>To <strong>{{ date('M jS, y', strtotime($subDeliverable->end_at)) }}</strong></li>
                        <li>Budget: <strong>{{systemMoneyFormat( $subDeliverable->budget) }}</strong></li>
                        <li>Progress: <strong>{{ $subDeliverable->status_at }}%</strong></li>
                    </ul>
                </span>
            </td>
            <td></td>
            <td></td>
            <td></td>
            <td></td>
            <td></td>
            <td></td>
            <td></td>
        </tr>
        @endif
        @endforeach
        @endif
    </tbody>
</table>