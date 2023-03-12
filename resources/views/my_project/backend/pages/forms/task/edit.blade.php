<hr class="pt-0 mt-0">
<form action="{{ route('my_project.task.update', $task->id) }}" method="put" class="jconfirm-form">
@csrf
<input type="hidden" class="real_start_date" value="{{ date('Y-m-d', strtotime($task->initiate_time_line)) }}">
<input type="hidden" class="real_end_date" value="{{ date('Y-m-d', strtotime($task->end_time_line)) }}">
<input type="hidden" class="initial_start_date" value="{{ $task->subDeliverable->deliverable->project->start_date }}">
<input type="hidden" class="initial_end_date" value="{{ $task->subDeliverable->deliverable->project->end_date }}">
<div  style="overflow-x: hidden !important">
    <div class="row pl-2 pr-2">
        <div class="col-md-12">
            <div class="form-row">
                <div class="form-group col-12">
                    <label for="name">Description of Works {!! required() !!}</label>
                    <input type="text" name="name" id="name" class="form-control" value="{{ $task->name }}" required>
                </div>
            </div>
            <div class="form-row">
                <div class="form-group col-3">
                    <label for="serial">Serial {!! required() !!}</label>
                    <input type="number" name="serial" id="serial" value="{{ $task->serial }}" class="form-control text-right" required>
                </div>
                <div class="form-group col-4">
                    <label for="weightage">Weightage {!! required() !!}</label>
                    <input type="number" name="weightage" id="weightage" class="form-control text-right" required max="{{ $maxWeightage }}" onkeyup="weightageValidation($(this))" onchange="weightageValidation($(this))" value="{{ $task->weightage }}">
                </div>
                <div class="form-group col-8">
                    <label for="budget">Budget</label>
                    <input type="text" name="budget" id="budget" class="form-control text-right mask-money" value="{{ systemDoubleValue($task->budget, 2) }}">
                </div>
            </div>
            <div class="form-row">
                <div class="form-group col-6">
                    <label for="task_department">Responsible Department {!! required() !!}</label>
                    <select name="department[]" id="task_department" class="form-control select2" style="width: 100%!important;" required data-action="{{ route('my_project.pmo')}}" data-sub-deliverable-id="{{ $task->subDeliverable->id }}" onchange="responsibleUsers('{{ $task->user_id }}')">
                        <option value="{{ null }}">Select Department</option>
                        @if(count(collect($task->subDeliverable->departments)->sortBy('hr_department_name')) > 0)
                        @foreach (collect($task->subDeliverable->departments)->sortBy('hr_department_name') as $department)
                            <option value="{{ $department->hr_department_id }}" {{ $task->departments->where('hr_department_id', $department->hr_department_id)->count() > 0 ? 'selected' : '' }}>{{ $department->hr_department_name }}</option>
                        @endforeach
                        @endif
                    </select>
            </div>
                <div class="form-group col-6">
                    <label for="task_user">Responsible User {!! required() !!}</label>
                    <select name="user" id="task_user" class="form-control select2" style="width: 100%" required data-role="0">
                        
                    </select>
                </div>
            </div>
            <div class="form-group">
                <label for="dependencies">Dependencies</label>
                <select name="dependencies[]" id="dependencies" class="form-control update-dates select2-multiple" style="width: 100%!important;" multiple  data-placeholder="Choose Dependencies">
                    @if ($task->subDeliverable->deliverable->project->deliverables->count() > 0) 
                    @foreach ($task->subDeliverable->deliverable->project->deliverables as $key => $d)
                        @if ($d->subDeliverables->count() > 0) 
                        @foreach ($d->subDeliverables as $key => $sd)
                            @if ($sd->projectTasks->count() > 0) 
                            @foreach ($sd->projectTasks as $tkey => $t)
                            @if($t->id != $task->id)
                                <option value="{{ $t->id }}" data-start-date="{{ date('Y-m-d', strtotime($t->initiate_time_line)) }}" data-end-date="{{ date('Y-m-d', strtotime($t->end_time_line)) }}" {{ $task->dependencies->where('parent_id', $t->id)->count() > 0 ? 'selected' : '' }}>[{{ 'T'.($tkey+1) }}] {{ $t->name }}</option>
                            @endif
                            @endforeach
                            @endif
                        @endforeach
                        @endif
                    @endforeach
                    @endif
                </select>
            </div>
            <div class="form-row">
                <div class="col-4 form-group">
                    <label for="days">Working Days {!! required() !!}</label>
                    <input type="number" name="days" id="days" class="form-control days" required min="0" max="999" value="{{ (getDuration(date('Y-m-d', strtotime($task->initiate_time_line)), date('Y-m-d', strtotime($task->end_time_line))) - count(projectHolidays($task->subDeliverable->deliverable->project, date('Y-m-d', strtotime($task->initiate_time_line)), date('Y-m-d', strtotime($task->end_time_line))))) }}" onchange="dateAlgorithm($(this))" onkeyup="dateAlgorithm($(this))"/>
                </div>
                <div class="col-4 form-group">
                    <label for="startAt">Start Date {!! required() !!}</label>
                    <input type="date" name="initiate_time_line" id="startAt" class="form-control start_date" required  value="{{ date('Y-m-d', strtotime($task->initiate_time_line)) }}" onchange="dateAlgorithm($(this))"/>
                </div>
                <div class="col-4 form-group">
                    <label for="endAt">End Date {!! required() !!}</label>
                    <input type="date" name="end_time_line" id="endAt" class="form-control end_date" required  value="{{ date('Y-m-d', strtotime($task->end_time_line)) }}" onchange="dateAlgorithm($(this))"/>
                </div>
            </div>
            <div class="form-group">
                <label for="is_parallel">Can <strong>{{  $task->name }}</strong> proceed parallelly? </label>
                <br>
                <label for="is_parallel_1" style="cursor: pointer">
                    <input type="radio" name="is_parallel" class="update-dates" id="is_parallel_1" style="cursor: pointer;transform: scale(1.25, 1.25)" value="1" {{ $task->is_parallel == 1 ? 'checked' : ''  }}>&nbsp;&nbsp;<strong>Yes</strong>
                </label>
                &nbsp;&nbsp;&nbsp;
                <label for="is_parallel_0" style="cursor: pointer">
                    <input type="radio" name="is_parallel" class="update-dates" id="is_parallel_0" style="cursor: pointer;transform: scale(1.25, 1.25)" value="0" {{ $task->is_parallel == 0 ? 'checked' : ''  }}>&nbsp;&nbsp;<strong>No</strong>
                </label>
            </div>
            <div class="form-group">
                <label for="remarks">Remarks</label>
                <textarea name="remarks" id="remarks" class="form-control" rows="2">{{ $task->remarks }}</textarea>
            </div>
            <div class="form-row mt-3">
                <div class="col-md-8 offset-md-4">
                    <div class="row">
                        <div class="col-md-8 pr-1">
                            <button type="submit" class="btn btn-block btn-md btn-success jconfirm-save-button"><i class="las la-check-circle"></i>&nbsp;Update Task</button>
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
    responsibleUsers('{{ $task->user_id }}');
    function responsibleUsers(task_id) {
        var task_department = $('#task_department');
        if (task_department.attr('data-action')) {
            $.ajax({
                type: 'get',
                url: task_department.attr('data-action') + "/" + task_department.find(':selected').val() + "?sub_deliverable_id=" + task_department.attr('data-sub-deliverable-id'),
            })
            .done(function(response){
                var users = '<option value="{{ null }}">Choose Employee</option>';
                if (response.status === 200) {
                    $.each(response.data.employees, function(index, item) {
                        var selected = (item.id == task_id ? 'selected' : '');
                        users += '<option value="'+(item.id)+'" '+(selected)+'>'+(item.name)+'</option>';
                    });
                }
                $('#task_user').html(users);
            });
        }
    }
</script>