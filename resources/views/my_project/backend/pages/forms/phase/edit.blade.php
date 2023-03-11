<hr class="pt-0 mt-0">
<form action="{{  route('my_project.deliverable.update', $deliverable->id) }}" method="put" class="jconfirm-form">
@csrf
<input type="hidden" class="real_start_date" value="{{ $deliverable->start_at }}">
<input type="hidden" class="real_end_date" value="{{ $deliverable->end_at }}">
<input type="hidden" class="initial_start_date" value="{{ $deliverable->project->start_date }}">
<input type="hidden" class="initial_end_date" value="{{ $deliverable->project->end_date }}">
<div  style="overflow-x: hidden !important">
    <div class="row pl-2 pr-2">
        <div class="col-md-12">
            <div class="form-group">
                <label for="name">Phase {!! required() !!}</label>
                <input type="text" name="name" id="name" class="form-control" value="{{ $deliverable->name }}" required>
            </div>
            <div class="form-group row">
                <div class="col-md-3">
                    <label for="serial">Serial {!! required() !!}</label>
                    <input type="number" name="serial" id="serial" value="{{ $deliverable->serial }}" class="form-control text-right" required>
                </div>
                <div class="col-md-3">
                    <label for="weightage">Weightage {!! required() !!}</label>
                    <input type="number" name="weightage" id="weightage" value="{{ $deliverable->weightage }}" class="form-control text-right" required max="{{ $maxWeightage }}" onkeyup="weightageValidation($(this))" onchange="weightageValidation($(this))">
                </div>
                <div class="col-md-6">
                    <label for="budget">Budget</label>
                    <input type="text" name="budget" id="budget" value="{{ systemDoubleValue($deliverable->budget, 2) }}" class="form-control text-right mask-money">
                </div>
            </div>
            <div class="form-group">
                <label for="dependencies">{{  $deliverable->name }} Dependencies</label>
                <select name="dependencies[]" id="dependencies" class="form-control update-dates select2-multiple" multiple style="width: 100%!important;" >
                    @if ($deliverable->project->deliverables->count() > 0)
                        @foreach ($deliverable->project->deliverables as $key => $d)
                        @if($d->id != $deliverable->id)
                            <option value="{{ $d->id }}" data-start-date="{{ $d->start_at }}" data-end-date="{{ $d->end_at }}" {{ $deliverable->dependencies->where('parent_id', $d->id)->count() > 0 ? 'selected' : '' }}>[{{ 'P'.($key+1) }}] {{ $d->name }}</option>
                        @endif
                        @endforeach
                    @endif
                </select>
            </div>
            <div class="form-row">
                <div class="col-4 form-group">
                    <label for="days">Working Days {!! required() !!}</label>
                    <input type="number" name="days" id="days" class="form-control days" required min="0" max="999" value="{{ (getDuration($deliverable->start_at, $deliverable->end_at) - count(projectHolidays($deliverable->project, $deliverable->start_at, $deliverable->end_at))) }}" onchange="dateAlgorithm($(this))" onkeyup="dateAlgorithm($(this))"/>
                </div>
                <div class="col-4 form-group">
                    <label for="startAt">Start Date {!! required() !!}</label>
                    <input type="date" name="start_at" id="startAt" class="form-control start_date" required  value="{{ $deliverable->start_at }}" onchange="dateAlgorithm($(this))"/>
                </div>
                <div class="col-4 form-group">
                    <label for="endAt">End Date {!! required() !!}</label>
                    <input type="date" name="end_at" id="endAt" class="form-control end_date" required  value="{{ $deliverable->end_at }}" onchange="dateAlgorithm($(this))"/>
                </div>
            </div>
            <div class="form-group">
                <label for="is_parallel">Can <strong>{{  $deliverable->name }}</strong> proceed parallelly? </label>
                <br>
                <label for="is_parallel_1" style="cursor: pointer">
                    <input type="radio" class="update-dates" name="is_parallel" id="is_parallel_1" style="cursor: pointer;transform: scale(1.25, 1.25)" value="1" {{ $deliverable->is_parallel == 1 ? 'checked' : ''  }}>&nbsp;&nbsp;<strong>Yes</strong>
                </label>
                &nbsp;&nbsp;&nbsp;
                <label for="is_parallel_0" style="cursor: pointer">
                    <input type="radio" class="update-dates" name="is_parallel" id="is_parallel_0" style="cursor: pointer;transform: scale(1.25, 1.25)" value="0" {{ $deliverable->is_parallel == 0 ? 'checked' : ''  }}>&nbsp;&nbsp;<strong>No</strong>
                </label>
            </div>
            <div class="form-row mt-3">
                <div class="col-md-8 offset-md-4">
                    <div class="row">
                        <div class="col-md-8 pr-1">
                            <button type="submit" class="btn btn-block btn-md btn-success jconfirm-save-button"><i class="las la-check-circle"></i>&nbsp;Update Phase</button>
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