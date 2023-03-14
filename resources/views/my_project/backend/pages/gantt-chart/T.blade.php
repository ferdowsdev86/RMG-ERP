@php
    $taskEditPermission = (auth()->user()->hasRole('PMO') || auth()->user()->hasRole('Super Admin') ? 1 : 0);
@endphp
<hr class="pt-0 mt-0">
<table class="table table-bordered table-striped">
    <tbody>
        <tr>
            <td style="width: 25%"><strong>Project</strong></td>
            <td class="text-center" style="width: 5%">:</td>
            <td>{{ isset($model->subDeliverable->deliverable->project->name)?$model->subDeliverable->deliverable->project->name:'' }}</td>
        </tr>
        <tr>
            <td style="width: 25%"><strong>Phase</strong></td>
            <td class="text-center" style="width: 5%">:</td>
            <td>{{ isset($model->subDeliverable->deliverable->name)?$model->subDeliverable->deliverable->name:'' }}</td>
        </tr>
        <tr>
            <td style="width: 25%"><strong>Milestone</strong></td>
            <td class="text-center" style="width: 5%">:</td>
            <td>{{ isset($model->subDeliverable->name)?$model->subDeliverable->name:'' }}</td>
        </tr>
        <tr>
            <td style="width: 25%"><strong>Task</strong></td>
            <td class="text-center" style="width: 5%">:</td>
            <td>{{ $model->name }} @if($model->status != 'done' && $taskEditPermission) <a class="btn btn-xs btn-success" onclick="showForm('{{route('my_project.task.show', $model->id)}}', 'la la-edit', 'Edit Task')"><i class="las la-edit"></i></a> @endif</td>
        </tr>
        <tr>
            <td style="width: 25%"><strong>Weightage</strong></td>
            <td class="text-center" style="width: 5%">:</td>
            <td>{{ $model->weightage }}%</td>
        </tr>
        <tr>
            <td style="width: 25%"><strong>Budget</strong></td>
            <td class="text-center" style="width: 5%">:</td>
            <td>{{ systemMoneyFormat($model->budget) }}</td>
        </tr>
        <tr>
            <td style="width: 25%"><strong>Start Date</strong></td>
            <td class="text-center" style="width: 5%">:</td>
            <td>{{ date('F jS, Y', strtotime($model->initiate_time_line)) }}</td>
        </tr>
        <tr>
            <td style="width: 25%"><strong>End Date</strong></td>
            <td class="text-center" style="width: 5%">:</td>
            <td>{{ date('F jS, Y', strtotime($model->end_time_line)) }}</td>
        </tr>
        <tr>
            <td style="width: 25%"><strong>Assigned to</strong></td>
            <td class="text-center" style="width: 5%">:</td>
            <td>{{ $model->user->name.' ('.$model->user->email.')' }}</td>
        </tr>
        <tr>
            <td style="width: 25%"><strong>Status</strong></td>
            <td class="text-center" style="width: 5%">:</td>
            <td>
                {{ ucwords($model->status) }}
            </td>
        </tr>
    </tbody>
</table>