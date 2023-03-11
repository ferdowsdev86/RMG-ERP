@php
    $boards = ($project ? $project->boards->pluck('member_id')->toArray() : []);
@endphp
<div class="col-md-12 col-sm-10 mx-auto fromSections section-2 d-none" id="projectDetails">
   
    @include('my_project.backend.pages.project-forms-ssg.steps', [
        'step' => 2
    ])

    <div class="form-row">
        
        <div class="col-md-4 mb-3">
            <label for="team"><strong>Lead Department</strong> <strong class="text-danger">*</strong></label>
            <select name="team" id="team" class="form-control sectionInput" style="width: 100%"
                data-input="recommended" valid-title="Lead Department">
                <option value="{{ null }}">Select One</option>
                @foreach($departments as $department)
                <option {{ $project?($project->department_id == $department->hr_department_id?"selected":""):"" }}
                    value="{{ $department->hr_department_id  }}">{{ $department->hr_department_name }}</option>
                @endforeach
            </select>
        </div>

        <div class="col-md-8 mb-3 responsive-department">
            <label for="department"><strong>Responsible Department</strong> <strong class="text-danger">*</strong></label>
            <select name="department[]" id="department" class="form-control sectionInput" style="width: 100%" multiple
                data-input="recommended" valid-title="Responsible Department" data-browse="{{ $project?route('my_project.departments',$project->id):'' }}">
                <option value="{{ null }}">Select One</option>
                @foreach($departments as $department)
                <option value="{{ $department->hr_department_id  }}">{{ $department->hr_department_name }}</option>
                @endforeach
            </select>
        </div>

        <div class="col-md-12 mb-3">
            <label for="project_boards"><strong>Project Board</strong> <strong class="text-danger">*</strong></label>
            <select name="project_boards[]" id="project_boards" class="form-control" style="width: 100%" multiple data-input="recommended" valid-title="Project Board" data-browse="{{ $project?route('my_project.boards',$project->id):'' }}">
                @if(isset($boardMembers[0]))
                @foreach($boardMembers as $boardMember)
                <option value="{{ $boardMember->id  }}" {{ in_array($boardMember->id, $boards) ? 'selected' : '' }}>{{ $boardMember->name }}</option>
                @endforeach
                @endif
            </select>
        </div>

        <div class="col-md-6 mb-3">
            <label for="start_date"><strong>Start Date</strong> <strong class="text-danger">*</strong></label>
            <input type="date" name="start_date" id="start_date" class="form-control sectionInput"
               data-input="recommended" valid-title="Start Date"
                value="{{ $project?date('Y-m-d', strtotime($project->start_date)):(old('start_date')?old('start_date'):date('Y-m-d', time())) }}" max="{{isset($project->program)?$project->program->end_date:''}}" min="{{isset($project->program)?$project->program->start_date:''}}">
        </div>
        <div class="col-md-6 mb-3">
            <label for="end_date"><strong>End Date</strong> <strong class="text-danger">*</strong></label>
            <input type="date" name="end_date" id="end_date" class="form-control sectionInput" data-input="recommended" valid-title="End Date"
                {!! $project?'':'min="'.date('Y-m-d', time()).'"' !!} value="{{ $project?date('Y-m-d', strtotime($project->end_date)):(old('end_date')?old('end_date'):date('Y-m-d', (time()+(24*60*60)))) }}" max="{{isset($project->program)?$project->program->end_date:''}}" min="{{isset($project->program)?$project->program->start_date:''}}">
        </div>
        <div class="col-md-12 mb-3">
            <label for="risk" class="mb-0"><strong>Project Risks</strong></label>
           
            <ul class="riskContainer pl-0 pt-0 mt-0">
                @if($project && $project->risk)
                    @foreach(json_decode($project->risk, true) as $value)
                    <li>
                        <div>
                            <input type="text" name="risk[]" class="form-control riskName" placeholder="Risk Name"  value="{{ $value }}"/>
                            <button type="button" class="btn btn-danger btn-sm riskRemoveBtn rounded" onclick="removeRisk($(this))"><i class="las la-times"></i></button>
                        </div>
                    </li>
                    @endforeach
                @else
                    <li>
                        <div>
                            <input type="text" name="risk[]" class="form-control riskName new" placeholder="Risk Name" />
                            <button type="button" class="btn btn-danger btn-sm riskRemoveBtn rounded" onclick="removeRisk($(this))"><i class="las la-times"></i></button>
                        </div>
                    </li>
                @endif
            </ul>

            <button type="button" class="btn btn-info btn-sm  mb-3 float-right riskAddBtn" onclick="newRisk()" title="Add New Phase"><i class="las la-plus" id="riskAddBtn"></i>Add Probable Risk</button>
        </div>
    </div>
</div>