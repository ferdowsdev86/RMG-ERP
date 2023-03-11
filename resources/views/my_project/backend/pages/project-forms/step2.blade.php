<div class="col-md-8 col-sm-10 mx-auto fromSection d-none" id="projectDetails">
    <u><h4 class="text-center">{{ __('Project Details') }}</h4></u>
    <u><h6 class="text-center stepName">Page 2/3</h6></u>
    <div class="form-row">
        <div class="col-md-12">
            <label for="sponsors">Project Sponsors</label>
            <textarea name="sponsors" id="sponsors" class="form-control project-form summernote" rows="3">{!! $project?$project->sponsors:old('sponsors') !!}</textarea>
        </div>

        <div class="col-md-12">
            <label for="team">Lead Department <i class="las la-star text-danger"></i></label>
            <select name="team" id="team" class="form-control project-form" style="width: 100%" required>
                <option value="{{ null }}">Select One</option>
                @foreach($departments as $department)
                    <option {{ $project?($project->department_id == $department->hr_department_id?"selected":""):"" }} value="{{ $department->hr_department_id  }}">{{ $department->hr_department_name }}</option>
                @endforeach
            </select>
        </div>
        <!--div class="col-md-12">
            <label for="terms">Terms / Projects / Contacts</label>
            <textarea name="terms" id="terms" class="form-control" rows="3">{!! $project?$project->terms:old('terms') !!}</textarea>
        </div-->
{{--        <input type="hidden" name="terms" id="terms" class="form-control" value="{!! $project?$project->terms:old('terms') !!}" readonly>--}}
        
        <div class="col-md-12">
            <label for="department">Responsible Department <i class="las la-star text-danger"></i></label>
            <select name="department[]" id="department" class="form-control project-form" style="width: 100%" multiple required data-browse="{{ $project?route('my_project.departments',$project->id):'' }}">
                <option value="{{ null }}">Select One</option>
                @foreach($departments as $department)
                    <option value="{{ $department->hr_department_id  }}">{{ $department->hr_department_name }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-6">
            <label for="startDate">Start Date <i class="las la-star text-danger"></i></label>
{{--            <input type="date" name="start_date" id="startDate" class="form-control" required {!! $project?'':'min="'.date('Y-m-d', time()).'"' !!} value="{{ $project?date('Y-m-d', strtotime($project->start_date)):(old('start_date')?old('start_date'):date('Y-m-d', time())) }}">--}}
            <input type="date" name="start_date" id="startDate" class="form-control project-form" required value="{{ $project?date('Y-m-d', strtotime($project->start_date)):(old('start_date')?old('start_date'):date('Y-m-d', time())) }}">
        </div>
        <div class="col-md-6">
            <label for="endDate">End Date <i class="las la-star text-danger"></i></label>
            <input type="date" name="end_date" id="endDate" class="form-control project-form" required {!! $project?'':'min="'.date('Y-m-d', time()).'"' !!} value="{{ $project?date('Y-m-d', strtotime($project->end_date)):(old('end_date')?old('end_date'):date('Y-m-d', (time()+(24*60*60)))) }}">
        </div>
        <div class="col-md-12">
            <label for="risk">Project Risk</label>
            <textarea name="risk" id="risk" class="form-control summernote project-form" rows="3">{!! $project?$project->risk:old('risk') !!}</textarea>
        </div>
    </div>
</div>