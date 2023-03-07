@php
    $progress = round(getProgress($model->deliverable_id, $model->id)*100);
@endphp
<table class="table table-bordered table-striped">
    <tbody>
        <tr>
            <td style="width: 25%"><strong>Project</strong></td>
            <td class="text-center" style="width: 5%">:</td>
            <td>{{ $model->deliverable->project->name }}</td>
        </tr>
        <tr>
            <td style="width: 25%"><strong>Deliverable</strong></td>
            <td class="text-center" style="width: 5%">:</td>
            <td>{{ $model->deliverable->name }}</td>
        </tr>
        <tr>
            <td style="width: 25%"><strong>Sub Deliverable</strong></td>
            <td class="text-center" style="width: 5%">:</td>
            <td>{{ $model->name }}</td>
        </tr>
        <tr>
            <td style="width: 25%"><strong>Weightage</strong></td>
            <td class="text-center" style="width: 5%">:</td>
            <td>{{ $model->weightage }}%</td>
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
                  <div class="progress-bar" role="progressbar" style="width: {{ $progress }}%;" aria-valuenow="{{ $progress }}" aria-valuemin="0" aria-valuemax="100">{{ $progress }}%</div>
                </div>
            </td>
        </tr>
    </tbody>
</table>