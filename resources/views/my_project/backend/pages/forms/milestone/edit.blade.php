<hr class="pt-0 mt-0">
<form action="{{ route('my_project.sub-deliverable.update', $subDeliverable->id) }}" method="put" class="jconfirm-form">
@csrf
    <input type="hidden" class="real_start_date" value="{{ $subDeliverable->start_at }}">
    <input type="hidden" class="real_end_date" value="{{ $subDeliverable->end_at }}">
    <input type="hidden" class="initial_start_date" value="{{ $subDeliverable->deliverable->project->start_date }}">
    <input type="hidden" class="initial_end_date" value="{{ $subDeliverable->deliverable->project->end_date }}">
    <div  style="overflow-x: hidden !important">
        <div class="row pl-2 pr-2">
            <div class="col-md-12">
                <div class="form-group">
                    <label for="name">Milestone {!! required() !!}</label>
                    <input type="text" name="name" id="name" class="form-control" value="{{ $subDeliverable->name }}" required>
                </div>
                <div class="form-group row">
                    <div class="col-md-3">
                        <label for="serial">Serial {!! required() !!}</label>
                        <input type="number" name="serial" id="serial" value="{{ $subDeliverable->serial }}" class="form-control text-right" required>
                    </div>
                    <div class="col-md-3">
                        <label for="weightage">Weightage {!! required() !!}</label>
                        <input type="number" name="weightage" id="weightage" value="{{ $subDeliverable->weightage }}" class="form-control text-right" required max="{{ $maxWeightage }}" onkeyup="weightageValidation($(this))" onchange="weightageValidation($(this))">
                    </div>
                    <div class="col-md-6">
                        <label for="budget">Budget</label>
                        <input type="text" name="budget" id="budget" value="{{ systemDoubleValue($subDeliverable->budget, 2) }}" class="form-control text-right mask-money">
                    </div>
                </div>
                <div class="form-group">
                    <label for="department">Lead Department {!! required() !!}</label>
                    <select name="department[]" id="department" class="form-control select2" multiple style="width: 100%!important;" required onchange="chooseUsers($(this))">
                        @foreach (collect($subDeliverable->deliverable->project->departments)->sortBy('hr_department_name') as $department) {
                            <option value="{{ $department->hr_department_id }}" {{ $subDeliverable->departments->where('hr_department_id', $department->hr_department_id)->count() > 0 ? 'selected' : '' }}>{{ $department->hr_department_name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="form-group">
                    <label for="users">Lead Users {!! required() !!}</label>
                    <select name="users[]" id="users" class="form-control select2" multiple style="width: 100%!important;" required>
                        @if (isset($users[0]))
                            @foreach ($users as $key => $user)
                                <option value="{{ $user->id }}" data-department-id="{{ (isset($user->employee->as_department_id) ? $user->employee->as_department_id : 0) }}" {{ $subDeliverable->users->where('user_id', $user->id)->count() > 0 ? 'selected' : '' }}>{{ $user->name }}</option>
                            @endforeach
                        @endif
                    </select>
                </div>
                <div class="form-group">
                    <label for="dependencies">Dependencies</label>
                    <select name="dependencies[]" id="dependencies" class="form-control update-dates select2-multiple" multiple style="width: 100%!important;">
                        @if (isset($subDeliverable->deliverable->project->deliverables[0]))
                            @foreach ($subDeliverable->deliverable->project->deliverables as $key => $phase)
                                @if ($phase->subDeliverables->count() > 0)
                                    @foreach ($phase->subDeliverables as $skey => $sd)
                                    @if($sd->id != $subDeliverable->id)
                                        <option value="{{ $sd->id }}" data-start-date="{{ $sd->start_at }}" data-end-date="{{ $sd->end_at }}" {{ $subDeliverable->dependencies->where('parent_id', $sd->id)->count() > 0 ? 'selected' : '' }}>[{{ 'M'.($skey+1) }}] {{ $sd->name }}</option>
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
                        <input type="number" name="days" id="days" class="form-control days" required min="0" max="999" value="{{ (getDuration($subDeliverable->start_at, $subDeliverable->end_at) - count(projectHolidays($subDeliverable->deliverable->project, $subDeliverable->start_at, $subDeliverable->end_at))) }}" onchange="dateAlgorithm($(this))" onkeyup="dateAlgorithm($(this))"/>
                    </div>
                    <div class="col-4 form-group">
                        <label for="startAt">Start Date {!! required() !!}</label>
                        <input type="date" name="start_at" id="startAt" class="form-control start_date" required  value="{{ $subDeliverable->start_at }}" onchange="dateAlgorithm($(this))"/>
                    </div>
                    <div class="col-4 form-group">
                        <label for="endAt">End Date {!! required() !!}</label>
                        <input type="date" name="end_at" id="endAt" class="form-control end_date" required  value="{{ $subDeliverable->end_at }}" onchange="dateAlgorithm($(this))"/>
                    </div>
                </div>
                
                <div class="form-group">
                    <label for="is_parallel">Can <strong>{{  $subDeliverable->name }}</strong> proceed parallelly? </label>
                    <br>
                    <label for="is_parallel_1" style="cursor: pointer">
                        <input type="radio" name="is_parallel" class="update-dates" id="is_parallel_1" style="cursor: pointer;transform: scale(1.25, 1.25)" value="1" {{ $subDeliverable->is_parallel == 1 ? 'checked' : ''  }}>&nbsp;&nbsp;<strong>Yes</strong>
                    </label>
                    &nbsp;&nbsp;&nbsp;
                    <label for="is_parallel_0" style="cursor: pointer">
                        <input type="radio" name="is_parallel" class="update-dates" id="is_parallel_0" style="cursor: pointer;transform: scale(1.25, 1.25)" value="0" {{ $subDeliverable->is_parallel == 0 ? 'checked' : ''  }}>&nbsp;&nbsp;<strong>No</strong>
                    </label>
                </div>
                <div class="form-row mt-3">
                    <div class="col-md-8 offset-md-4">
                        <div class="row">
                            <div class="col-md-8 pr-1">
                                <button type="submit" class="btn btn-block btn-md btn-success jconfirm-save-button"><i class="las la-check-circle"></i>&nbsp;Update Milestone</button>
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