<table class="table table-bordered table-striped table-hover">
    <thead>
        <tr class="bg-dark text-white text-center">
            <th>Project</th>
            <th>Phase</th>
            <th>Milestone</th>
            <th>Task</th>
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
        <tr>
            <td>{{ isset($task->subDeliverable->deliverable->project->name)?$task->subDeliverable->deliverable->project->name:'' }}</td>
            <td>{{ isset($task->subDeliverable->deliverable->name)?$task->subDeliverable->deliverable->name:'' }}</td>
            <td>{{ isset($task->subDeliverable->name)?$task->subDeliverable->name:'' }}</td>
            <td>{{ $task->name }}</td>
            <td>{{ date('M jS, y', strtotime($task->initiate_time_line)) }}</td>
            <td>{{ date('M jS, y', strtotime($task->end_time_line)) }}</td>
            <td class="text-center">{{ $task->weightage }}</td>
            <td class="text-right">{{ isset($task->budget)?systemMoneyFormat($task->budget):'' }}</td>
            <td>{{ isset($task->user->name) ? $task->user->name : '' }}</td>
            <td>{{ $task->departments->pluck('hr_department_name')->implode(',') }}</td>
            <td>{{ ucwords($task->status) }}</td>
        </tr>
    </tbody>
</table>
<h4>
   # Sub Task
</h4>
<table class="table table-bordered table-striped table-hover">
  <thead>
        <tr class="bg-dark text-white text-center">
            <th>Task</th>
            <th>From</th>
            <th>To</th>
            <th>Weightage</th>
            <th>Budget</th>
            <th>Status</th>
        </tr>
    </thead>
    <tbody>
        @if(collect($task->subTasks)->sortBy('serial')->count() > 0)
        @foreach(collect($task->subTasks)->sortBy('serial') as $data)
        <tr>
            <td>@if(isset($data->subTasks[0])) <strong class="text-primary" onclick="showStatus('{{ $data->id }}', 'task')" style="cursor: pointer">{{ $data->name }}</strong> @else {{ $data->name }} @endif</td>
            <td>{{ date('M jS, y', strtotime($data->initiate_time_line)) }}</td>
            <td>{{ date('M jS, y', strtotime($data->end_time_line)) }}</td>
            <td class="text-center">{{ $data->weightage }}</td>
            <td class="text-right">{{ isset($data->budget)?systemMoneyFormat($data->budget):'' }}</td>
            <td>{{ ucwords($data->status) }}</td>
        </tr>
        @endforeach
        @endif
    </tbody>
</table>
<h4>
   # Attachments
</h4>
<table class="table table-bordered table-striped table-hover">
  <thead>
      <tr class="text-center">
        <th style="width: 5%">#</th>
        <th style="width: 20%">Title</th>
        <th style="width: 25%">Description</th>
        <th style="width: 25%">Attachments</th>
        <th style="width: 15%">Uploader</th>
      </tr>
  </thead>
  <tbody>
    @if(collect($task->attachments)->sortBy('serial')->count() > 0)
    @foreach(collect($task->attachments)->sortBy('serial') as $key => $attachment)
    <tr>
        <td>{{ $key+1 }}</td>
        <td>{{ $attachment->title }}</td>
        <td>{{ $attachment->description }}</td>
        <td>
            @php
                $fileInfo = json_decode($attachment->attachment_info, true);
            @endphp
            <h5 class="text-primary">
                <a href="{{ url($attachment->attachment) }}" target="_blank">{{ $fileInfo['name'] }}</a>
            </h5>
            <ul class="pl-3">
                <li>Type: <strong>{{ $fileInfo['type'] }}</strong></li>
                <li>Size: <strong>{{ formatBytes($fileInfo['size']) }}</strong></li>
            </ul>
        </td>
        <td>
            {{ $attachment->uploader->name }}
            <br>
            <small>{{ date('l M jS Y g:i a', strtotime($attachment->created_at)) }}</small>
        </td>
    </tr>
    @endforeach
    @endif
  </tbody>
</table>