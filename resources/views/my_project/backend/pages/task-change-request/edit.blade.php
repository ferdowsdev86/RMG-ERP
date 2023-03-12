<form action="{{ route('my_project.task-change-request-update', $changed->id) }}" method="post" accept-charset="utf-8" id="change-task-request-form">
@csrf
<table class="table table-bordered table-striped">
    <thead>
        <tr class="text-center">
            <th>Column</th>
            <th>Existing Info</th>
            <th>Requested Changes</th>
        </tr>
    </thead>
    <tbody>
        @if(!empty($changed->name) && $changed->projectTask->name != $changed->name)
        <tr>
            <td><strong>Name</strong></td>
            <td>{{ isset($changed->projectTask->name)?$changed->projectTask->name:'' }}</td>
            <td>{{ $changed->name }}</td>
        </tr>
        @endif

        @if(!empty(date('Y-m-d',strtotime($changed->initiate_time_line))) && date('Y-m-d',strtotime($changed->projectTask->initiate_time_line)) != date('Y-m-d',strtotime($changed->initiate_time_line)) && strtotime($changed->initiate_time_line) > 0)
        <tr>
            <td><strong>Start Date</strong></td>
            <td>{{ date('Y-m-d',strtotime($changed->projectTask->initiate_time_line)) }}</td>
            <td>{{ date('Y-m-d',strtotime($changed->initiate_time_line)) }}</td>
        </tr>
        @endif

        @if(!empty(date('Y-m-d',strtotime($changed->end_time_line))) && date('Y-m-d',strtotime($changed->projectTask->end_time_line)) != date('Y-m-d',strtotime($changed->end_time_line)) && strtotime($changed->end_time_line) > 0)
        <tr>
            <td><strong>End Date</strong></td>
            <td>{{ date('Y-m-d',strtotime($changed->projectTask->end_time_line)) }}</td>
            <td>{{ date('Y-m-d',strtotime($changed->end_time_line)) }}</td>
        </tr>
        @endif

        @if(!empty($changed->weightage) && $changed->projectTask->weightage != $changed->weightage)
        <tr >
            <td><strong>Weightage (%)</strong></td>
            <td>{{ isset($changed->projectTask->weightage)?$changed->projectTask->weightage:'' }}</td>
            <td>{{ $changed->weightage }}</td>
        </tr>
        @endif

        @if(!empty($changed->budget) && $changed->projectTask->budget != $changed->budget)
        <tr >
            <td><strong>Budget</strong></td>
            <td>{{ isset($changed->projectTask->budget)?systemMoneyFormat($changed->projectTask->budget):0 }}</td>
            <td>{{ systemMoneyFormat($changed->budget) }}</td>
        </tr>
        @endif

        @if(!empty($changed->status) && $changed->projectTask->status != $changed->status)
        <tr>
            <td><strong>Status</strong></td>
            <td>{{ isset($changed->projectTask->status)?ucwords($changed->projectTask->status):'' }}</td>
            <td>{{ ucwords($changed->status) }}</td>
        </tr>
        @endif

        <tr>
            <td colspan="3" class="text-center p-4">
                <input type="hidden" name="change_status" id="change_status" value="approved">
                <a class="btn btn-md btn-success ml-2" onclick="$('#change_status').val('approved');$('#change-task-request-form').submit()"><i class="la la-check"></i>&nbsp;Approve</a>
                <a class="btn btn-md btn-danger ml-2" onclick="$('#change_status').val('denied');$('#change-task-request-form').submit()"><i class="la la-ban"></i>&nbsp;Deny</a>
            </td>
        </tr>
    </tbody>
</table>
</form>