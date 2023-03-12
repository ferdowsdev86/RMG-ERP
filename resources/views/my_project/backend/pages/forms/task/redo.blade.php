<hr class="pt-0 mt-0">
@if($subTasks >= 1)
    <h1 class="text-center text-danger"><strong>One re-task can be posted at a time, after completion another one can be posted.</strong></h1>
@else
    <form action="{{ route('my_project.task.redo.store') }}" method="post" class="jconfirm-form">
    @csrf
    <div  style="overflow-x: hidden !important">
        <div class="row pl-2 pr-2">
            <div class="col-md-12">
                <input type="hidden" name="project_task_id" value="{{ $task->id }}" />
                <div class="form-row">
                    <div class="form-group col-12">
                        <label for="name">Description of Works{!! required() !!}</label>
                        <input type="text" name="name" id="name" class="form-control" required value="{{ $task->name }}">
                    </div>
                </div>
                <div class="form-row">
                    <div class="form-group col-4">
                        <label for="weightage">Parcentage{!! required() !!}</label>
                        <input type="number" name="weightage" id="weightage" class="form-control text-right" max="{{ ($maxWeightage) }}" onkeyup="weightageValidation($(this))" onchange="weightageValidation($(this))" required>
                    </div>
                    <div class="form-group col-8">
                        <label for="budget">Budget</label>
                        <input type="text" name="budget" id="budget" class="form-control text-right mask-money" value="{{ systemMoneyFormat($task->budget) }}">
                    </div>
                </div>
                <div class="form-row">
                    <div class="col-4 form-group">
                        <label for="days">Working Days{!! required() !!}</label>
                        <input type="number" name="days" id="days" class="form-control days" required min="0" max="999" value="{{ (getDuration(date('Y-m-d', strtotime($task->initiate_time_line)), date('Y-m-d', strtotime($task->end_time_line))) - numberOfholidays(date('Y-m-d', strtotime($task->initiate_time_line)), date('Y-m-d', strtotime($task->end_time_line)))) }}" onchange="getEndDate($(this))" onkeyup="getEndDate($(this))"/>
                    </div>
                    <div class="col-4 form-group">
                        <label for="initiateTimeLine">Initiate TimeLine{!! required() !!}</label>
                        <input type="date" min="{{ $task->subDeliverable->start_at }}" max="{{ $task->subDeliverable->end_at }}" name="initiate_time_line" id="initiateTimeLine" class="form-control start_date" required value="{{ date('Y-m-d', strtotime($task->initiate_time_line)) }}" onchange="getEndDate($(this))">
                    </div>
                    <div class="col-4 form-group">
                        <label for="endTimeLine">End Timeline{!! required() !!}</label>
                        <input type="date" min="{{ $task->subDeliverable->start_at }}" max="{{ $task->subDeliverable->end_at }}" name="end_time_line" id="endTimeLine" class="form-control end_date" required value="{{ date('Y-m-d', strtotime($task->end_time_line)) }}">
                    </div>
                </div>
                <div class="form-group">
                    <label for="remarks">Remark{!! required() !!}</label>
                    <textarea name="remarks" id="remarks" class="form-control" rows="3" required>{{ $task->remarks }}</textarea>
                </div>
                <div class="form-row mt-3">
                    <div class="col-md-8 offset-md-4">
                        <div class="row">
                            <div class="col-md-8 pr-1">
                                <button type="submit" class="btn btn-block btn-md btn-success jconfirm-save-button"><i class="las la-check-circle"></i>&nbsp;Submit for Task Redo</button>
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
@endif