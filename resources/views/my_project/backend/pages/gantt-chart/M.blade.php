@php
    $taskEditPermission = (auth()->user()->hasRole('PMO') || auth()->user()->hasRole('Super Admin') ? 1 : 0);
@endphp
<hr class="pt-0 mt-0">
<table class="table table-bordered table-striped">
    <tbody>
        <tr>
            <td style="width: 25%"><strong>Project</strong></td>
            <td class="text-center" style="width: 5%">:</td>
            <td>{{ isset($model->deliverable->project->name)?$model->deliverable->project->name:'' }}</td>
        </tr>
        <tr>
            <td style="width: 25%"><strong>Phase</strong></td>
            <td class="text-center" style="width: 5%">:</td>
            <td>{{ isset($model->deliverable->name)?$model->deliverable->name:'' }}</td>
        </tr>
        <tr>
            <td style="width: 25%"><strong>Milestone</strong></td>
            <td class="text-center" style="width: 5%">:</td>
            <td>{{ $model->name }} @if($taskEditPermission) <a class="btn btn-xs btn-success" onclick="showForm('{{route('my_project.sub-deliverable.show', $model->id)}}', 'la la-edit', 'Edit Milestone')"><i class="las la-edit"></i></a> @endif</td>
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
            <td>{{ date('F jS, Y', strtotime($model->start_at)) }}</td>
        </tr>
        <tr>
            <td style="width: 25%"><strong>End Date</strong></td>
            <td class="text-center" style="width: 5%">:</td>
            <td>{{ date('F jS, Y', strtotime($model->end_at)) }}</td>
        </tr>

        <tr>
            <td style="width: 25%"><strong>Progress</strong></td>
            <td class="text-center" style="width: 5%">:</td>
            <td>
                <div class="progress" style="height: 15px;">
                  <div class="progress-bar" role="progressbar" style="width: {{ $model->status_at }}%;" aria-valuenow="{{ $model->status_at }}" aria-valuemin="0" aria-valuemax="100">{{ $model->status_at }}%</div>
                </div>
            </td>
        </tr>
    </tbody>
</table>