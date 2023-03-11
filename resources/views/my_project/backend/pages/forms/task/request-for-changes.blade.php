<hr class="pt-0 mt-0">
<form action="{{ route('my_project.task.change.request.store') }}" method="post" class="jconfirm-form">
@csrf
<div  style="overflow-x: hidden !important">
    <div class="row pl-2 pr-2">
        <div class="col-md-12">
            <div class="form-row">
                <table class="table table-bordered table-striped">
                    <tbody>
                        <tr>
                            <td style="width: 20%">Milestone</td>
                            <td style="width: 5%;text-align: center">:</td>
                            <td style="width: 75%">{{ $task->subDeliverable->name }}</td>
                        </tr>
                        <tr>
                            <td style="width: 20%">Task</td>
                            <td style="width: 5%;text-align: center">:</td>
                            <td style="width: 75%">{{ $task->name }}</td>
                        </tr>
                        <tr>
                            <td style="width: 20%">Weightage</td>
                            <td style="width: 5%;text-align: center">:</td>
                            <td style="width: 75%">{{ $task->weightage }}</td>
                        </tr>
                        <tr>
                            <td style="width: 20%">Budget</td>
                            <td style="width: 5%;text-align: center">:</td>
                            <td style="width: 75%">{{ systemMoneyFormat($task->budget) }}</td>
                        </tr>
                        <tr>
                            <td style="width: 20%">Timeline</td>
                            <td style="width: 5%;text-align: center">:</td>
                            <td style="width: 75%">
                                {{ date('Y-m-d', strtotime($task->initiate_time_line)) }} to {{ date('Y-m-d', strtotime($task->end_time_line)) }}({{ $task->hour }} Hours)
                            </td>
                        </tr>
                        <tr>
                            <td style="width: 20%">Status</td>
                            <td style="width: 5%;text-align: center">:</td>
                            <td style="width: 75%">{{ ucwords($task->status) }}</td>
                        </tr>
                    </tbody>
                </table>
            </div>
            <div class="form-row">
                <div class="form-group col-12">
                    <label for="name">Name</label>
                    <input type="text" name="name" id="name" class="form-control">
                </div>
            </div>
            <div class="form-row">
                <div class="form-group col-4">
                    <label for="weightage">Weightage</label>
                    <input type="number" name="weightage" id="weightage" class="form-control text-right" max="{{ $maxWeightage }}"  onkeyup="weightageValidation($(this))" onchange="weightageValidation($(this))">
                </div>
                <div class="form-group col-8">
                    <label for="budget">Budget</label>
                    <input type="text" name="budget" id="budget" class="form-control text-right mask-money">
                </div>
            </div>
            <div class="form-row">
                <div class="form-group col-4">
                    <label for="status">Change Status</label>
                    <select name="status" id="status" class="form-control" style="width: 100%!important;" required>
                        <option value="{{ null }}">Select Status</option>
                        @foreach ($statuses as $status)
                            <option value="{{ $status }}" {{ ($task->status==$status?'selected':'') }}>{{ ucwords($status) }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-4 form-group">
                    <label for="startAt">Start Date</label>
                    <input type="date" name="initiate_time_line" id="startAt" class="form-control start_date" min="{{ $task->initiate_time_line }}" max="{{ $task->end_time_line }}"/>
                </div>
                <div class="col-4 form-group">
                    <label for="endAt">End Date</label>
                    <input type="date" name="end_time_line" id="endAt" class="form-control end_date" min="{{ $task->start_at }}" max="{{ $task->end_time_line }}"/>
                </div>
            </div>

            <div class="form-group">
                <label for="remarks">Remark</label>
                <textarea name="remarks" id="remarks "class="form-control" rows="3"></textarea>
                <input type="hidden" value="{{ $task->id }}" name="project_task_id" />
            </div>
            <div class="form-row mt-3">
                <div class="col-md-8 offset-md-4">
                    <div class="row">
                        <div class="col-md-8 pr-1">
                            <button type="submit" class="btn btn-block btn-md btn-success jconfirm-save-button"><i class="las la-check-circle"></i>&nbsp;Submit Change Request</button>
                        </div>
                        <div class="col-md-4 pl-1">
                           <button type="button" class="btn btn-block btn-md btn-danger" onclick="$('.jconfirm-closeIcon').trigger('click')"><i class="las la-times-circle"></i>&nbsp;Close</button> 
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
</form>
@include('my_project.backend.pages.forms.js')
<script type="text/javascript">
    
</script>