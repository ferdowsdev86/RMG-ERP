{{-- <div class="col-md-8 col-sm-10 mx-auto fromSection d-none" id="projectDeclare">
   
    <div class="stepwizard col-md-offset-3 mb-3">
        <div class="stepwizard-row setup-panel">
          <div class="stepwizard-step">
            <a href="#step-1" type="button" class="btn btn-primary btn-circle">1</a>
            <p class="text-primary">Project Declare</p>
        </div>
        <div class="stepwizard-step">
            <a href="#step-2" type="button" class="btn btn-default btn-circle" disabled="disabled">2</a>
            <p>Project Details</p>
        </div>
        <div class="stepwizard-step">
            <a href="#step-3" type="button" class="btn btn-default btn-circle" disabled="disabled">3</a>
            <p>Planned Deliverables</p>
        </div>
    </div>
</div>
@php
$prefix='PR-'.date('y', strtotime(date('Y-m-d'))).'-SSG-';
$poRefNo=uniqueCode(14,$prefix,'projects','id');
@endphp
<div class="form-row">
    <input type="hidden" name="indent_no" id="indentNo" class="form-control sectionInput" data-input="recommended" value="{{ $project?$project->indent_no:(old('indent_no')?old('indent_no'):$poRefNo) }}" readonly>
    <div class="col-md-12 mb-3">
        <label for="name">Project Name <strong class="text-danger">*</strong></label>
        <input type="text" name="name" id="name" class="form-control sectionInput" data-input="recommended" value="{{ $project?$project->name:old('name') }}" autofocus>
    </div>
    <div class="col-md-12 mb-3">
        <label for="workReason">Project Objective <strong class="text-danger">*</strong></label>
        <input type="text" name="work_reason" id="workReason" class="form-control sectionInput" data-input="recommended" value="{{ $project?$project->work_reason:old('work_reason') }}"/>
    </div>
    <input type="hidden" name="work_location" id="workLocation" class="form-control sectionInput" value="Head Office">
    <div class="col-md-12 mb-3 mt-2">
        <div class="d-flex flex-row justify-content-between">
            <label for="Scope">Deliverable <strong class="text-danger">*</strong></label>
        </div>

        <ul class="inScopeContainer pl-0">
            @if($project)
            @foreach($project->deliverables as $deliverable)
            <li>
                <div>
                    <input type="hidden" name="scope_id[]" value="{{ $deliverable->id }}" />
                    <input type="text" name="scope[]" class="form-control scopeName" placeholder="Phase Name" data-input="recommended" value="{{ $deliverable->name }}"/>
                    <button type="button" class="btn btn-danger btn-sm scopeRemoveBtn rounded" data-role="{{ route('my_project.deliverable-destroy', $deliverable->id) }}"><i class="las la-times"></i></button>
                </div>
            </li>
            @endforeach
            @else
            <li>
                <div>
                    <input type="text" name="scope[]" class="form-control scopeName new" placeholder="Phase Name" data-input="recommended"/>
                    <button type="button" class="btn btn-danger btn-sm scopeRemoveBtn rounded"><i class="las la-times"></i></button>
                </div>
            </li>
            @endif
        </ul>

        <button type="button" class="btn btn-info btn-sm  mb-3 float-right" title="Add New Phase" id="scopeAddBtn"><i class="las la-plus"></i>Add Phase</button>
    </div>
    <div class="col-md-6  mb-3">
        <label for="itemsDimension">Items Dimension</label>
        <input type="text" name="items_dimension" id="itemsDimension" class="form-control sectionInput" value="{{ $project?$project->items_dimension:old('items_dimension') }}">
    </div>
    <div class="col-md-6 mb-3">
        <label for="itemsDimension">Project Total Budget (Value) <strong class="text-danger">*</strong></label>
        <input type="number" name="budget" id="budget" class="form-control sectionInput" value="{{ $project?$project->budget:'' }}" data-input="recommended" onchange="distributeBudget()" onkeyup="distributeBudget()">
    </div>
    <div class="col-md-12 mb-3">
        <label for="type">Type <strong class="text-danger">*</strong></label>
        <select name="type" id="type" class="form-control sectionInput" data-input="recommended">
            <option value="{{ null }}">Select One</option>
            @foreach($projectTypes as $ptype)
            <option {{ $project?($project->type === $ptype->type?'selected':''):(old('type') === $ptype->type?'selected':'' ) }} value="{{ $ptype->type }}">{{ $ptype->type }}</option>
            @endforeach
        </select>
    </div>
</div>
</div> --}}


<div class="col-md-12 col-sm-10 mx-auto fromSection d-none" id="projectDeclare">
    {{-- <u><h4 class="text-center">{{ __('Project Declare') }}</h4></u>
    <u><h6 class="text-center stepName">Page 1/3</h6></u> --}}
    <div class="stepwizard col-md-offset-3 mb-4">
        <div class="stepwizard-row setup-panel">
          <div class="stepwizard-step">
            <a href="#step-1" type="button" class="btn btn-primary btn-circle">1</a>
            <p class="text-primary">Project Declare</p>
        </div>
        <div class="stepwizard-step">
            <a href="#step-2" type="button" class="btn btn-default btn-circle">2</a>
            <p class="text-primary">Project Details</p>
        </div>
        <div class="stepwizard-step">
            <a href="#step-3" type="button" class="btn btn-default btn-circle" disabled="disabled">3</a>
            <p class="text-primary">Phases</p>
        </div>
        <div class="stepwizard-step">
            <a href="#step-4" type="button" class="btn btn-default btn-circle" disabled="disabled">4</a>
            <p class="text-primary">Goals</p>
        </div>
    </div>
</div>
    @php
        $prefix='PR-'.date('y', strtotime(date('Y-m-d'))).'-SSG-';
        $poRefNo=uniqueCode(14,$prefix,'projects','id');
    @endphp
    <div class="form-row">
        <input type="hidden" name="indent_no" id="indentNo" class="form-control sectionInput" data-input="recommended" value="{{ $project?$project->indent_no:(old('indent_no')?old('indent_no'):$poRefNo) }}" readonly>

        <div class="col-md-12 mb-3">
            <label for="sponsor_id"><strong>Sponsor</strong> <strong class="text-danger">*</strong></label>
            <select name="sponsor_id" id="sponsor_id" class="form-control project-form" required>
                <option value="{{ null }}">Select One</option>
                @if(isset($sponsors[0]))
                @foreach($sponsors as $sponsor)
                <option {{ $project?($project->sponsor_id == $sponsor->id?'selected':''):(old('sponsor_id') === $sponsor->id?'selected':'' ) }} value="{{ $sponsor->id }}">{{ $sponsor->name }}</option>
                @endforeach
                @endif
            </select>
        </div>

        <div class="col-md-12 mb-3">
            <label for="name"><strong>Project Name</strong> <strong class="text-danger">*</strong></label>
            <input type="text" name="name" id="name" class="form-control sectionInput" data-input="recommended" value="{{ $project?$project->name:old('name') }}" autofocus>
        </div>
        <div class="col-md-12 mb-3">
            <label for="project_objective_id"><strong>Project Objective</strong> <strong class="text-danger">*</strong></label>
            <select name="project_objective_id" id="project_objective_id" class="form-control sectionInput" data-new-project="{{ $project ? 0 : 1 }}" data-input="recommended">
                <option value="{{ null }}" data-scopes="">Select One</option>
                @if(isset($objectives[0]))
                @foreach($objectives as $objective)
                    <option {{ $project?($project->project_objective_id == $objective->id?'selected':''):(old('project_objective_id') == $objective->id?'selected':'' ) }} value="{{ $objective->id }}" data-scopes="{{ implode('|', !$project ? json_decode($objective->scopes, true) : []) }}">{{ $objective->name }}</option>
                @endforeach
                @endif
            </select>
        </div>
        <input type="hidden" name="work_location" id="workLocation" class="form-control sectionInput" value="Head Office">
        <div class="col-md-12 mb-3">
            <div class="d-flex flex-row justify-content-between">
                <label for="Scope"><strong>Phases</strong> <strong class="text-danger">*</strong></label>
            </div>
            <ul class="inScopeContainer pl-0">
                @if($project)
                    @foreach($project->deliverables as $deliverable)
                        <li style="margin-bottom: 45px !important">
                            <div>
                                <input type="hidden" name="scope_id[]" value="{{ $deliverable->id }}" />
                                <input type="text" name="scope[]" class="form-control scopeName" placeholder="Phase Name" data-input="recommended" value="{{ $deliverable->name }}"/>
                                
                            </div>
                        </li>
                    @endforeach
                @else
                    <li>
                        <div>
                            <input type="text" name="scope[]" class="form-control scopeName new" placeholder="Phase Name" data-input="recommended"/>
                            <button type="button" class="btn btn-danger btn-sm scopeRemoveBtn rounded"><i class="las la-times"></i></button>
                        </div>
                    </li>
                @endif
            </ul>
            <button type="button" class="btn btn-info btn-sm mb-3 float-right" title="Add New Phase" id="scopeAddBtn"><i class="las la-plus"></i>Add Phase</button>
        </div>
        
        <div class="col-md-6 mb-3">
            <label for="itemsDimension"><strong>Project Total Budget (Value)</strong> <strong class="text-danger">*</strong></label>
            <input type="number" name="budget" id="budget" class="form-control sectionInput" value="{{ $project?$project->budget:'' }}" data-input="recommended">
        </div>
        <div class="col-md-6 mb-3">
            <label for="projectTypeId"><strong>Type</strong> <strong class="text-danger">*</strong></label>
            <select name="type" id="projectTypeId" class="form-control sectionInput" data-new-project="{{ $project ? 0 : 1 }}" data-input="recommended">
                <option value="{{ null }}" data-risks="">Select One</option>
                @foreach($projectTypes as $ptype)
                    <option {{ $project?($project->type === $ptype->type?'selected':''):(old('type') === $ptype->type?'selected':'' ) }} value="{{ $ptype->type }}" data-risks="{{ implode('|', $ptype->risks!='' ? json_decode($ptype->risks, true) : []) }}">{{ $ptype->type }}</option>
                @endforeach
            </select>
        </div>
    </div>
</div>