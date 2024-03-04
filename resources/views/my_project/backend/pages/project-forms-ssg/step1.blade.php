<div class="col-md-12 col-sm-10 mx-auto fromSections section-1 d-none" id="projectDeclare">
@include('my_project.backend.pages.project-forms-ssg.steps', [
    'step' => 1
])

<div class="form-row">
    <div class="col-md-4 mb-3">
        <label for="portfolio_id"><strong>Portfolio</strong></label>
        <select name="portfolio_id" id="portfolio_id" class="form-control project-form" onchange="getProgram()">
            <option value="0">Select One</option>
            @if(isset($portfolios[0]))
            @foreach($portfolios as $portfolio)
            <option {{ $project?($project->portfolio_id == $portfolio->id?'selected':''):(old('portfolio_id') === $portfolio->id?'selected':'' ) }} value="{{ $portfolio->id }}">{{ $portfolio->name }}</option>
            @endforeach
            @endif
        </select>
    </div>
    <div class="col-md-4 mb-3">
        <label for="program_id"><strong>Program</strong></label>
        <select name="program_id" id="program_id" class="form-control project-form" onchange="getTypes()">
            <option value="0" data-portfolio="0">Select One</option>
            @foreach($programs as $program)
            <option {{ $project?($project->program_id == $program->id?'selected':''):(old('program_id') === $program->id?'selected':'' ) }} value="{{ $program->id }}" data-portfolio="{{ $program->portfolio_id}}">{{ $program->name }}</option>
            @endforeach
        </select>
    </div>
    <div class="col-md-4 mb-3">
        <label for="project_weightage"><small><strong>Project Weightage (Respect to the program)</strong></small> <strong class="text-danger">*</strong></label>
        <input type="number" name="project_weightage" id="project_weightage" min="0" max="100" onkeyup="minMaxCheck($(this))" class="form-control text-right sectionInput" data-input="recommended" valid-title="Project Weightage" value="{{ $project?$project->project_weightage:100 }}" autofocus>
    </div>


    <div class="col-md-3 mb-3">
        <label for="sponsor_id"><strong>Sponsor</strong> <strong class="text-danger">*</strong></label>
        <select name="sponsor_id" id="sponsor_id" class="form-control project-form" required data-input="recommended" valid-title="Select Sponsor">
            <option value="{{ null }}">Select One</option>
            @if(isset($sponsors[0]))
            @foreach($sponsors as $sponsor)
            <option {{ $project?($project->sponsor_id == $sponsor->id?'selected':''):(old('sponsor_id') === $sponsor->id?'selected':'' ) }} value="{{ $sponsor->id }}">{{ $sponsor->name }}</option>
            @endforeach
            @endif
        </select>
    </div>
    <div class="col-md-2 mb-3">
        <label for="unit_id"><strong>Select Unit</strong> <strong class="text-danger">*</strong></label>
        <select name="unit_id" id="unit_id" class="form-control project-form" required data-input="recommended" valid-title="Unit">
            <option value="{{ null }}">Select One</option>
            @if(isset($teams[0]))
            @foreach($teams as $unit)
            <option {{ $project?($project->unit_id == $unit->hr_unit_id?'selected':''):(old('unit_id') === $unit->hr_unit_id?'selected':'' ) }} value="{{ $unit->hr_unit_id }}">{{ $unit->hr_unit_short_name }}</option>
            @endforeach
            @endif

            @if ($errors->has('unit_id'))
            <span class="help-block">
                <strong class="text-danger">{{ $errors->first('unit_id') }}</strong>
            </span>
            @endif
        </select>
    </div>
    <div class="col-md-2 mb-3">
        <label for="type"><strong>Type</strong> <strong class="text-danger">*</strong></label>
        <select name="type" id="type" class="form-control sectionInput" data-input="recommended" valid-title="Project Type" onchange="getPhasesAndRisks()">
            <option value="{{ null }}" data-risks="" data-phases="">Select One</option>
            @foreach($projectTypes as $ptype)
            <option {{ $project?($project->type === $ptype->type?'selected':''):(old('type') === $ptype->type?'selected':'' ) }} value="{{ $ptype->type }}" data-risks="{{ implode('|', !empty($ptype->risks) ? json_decode($ptype->risks, true) : []) }}" data-phases="{{ implode('|', !empty($ptype->phases) ? json_decode($ptype->phases, true) : []) }}">{{ $ptype->type }}</option>
            @endforeach
        </select>
    </div>
    <div class="col-md-5 mb-3">
        <div class="form-group row">
            <div class="col-md-6 mb-3">
                <label for="requisition_tolerance"><small><strong>Budget Tolerance (%)</strong></small><strong class="text-danger">*</strong></label>
                <input type="number" name="requisition_tolerance" id="requisition_tolerance" min="0" max="100" onkeyup="minMaxCheck($(this))" class="form-control text-right sectionInput" data-input="recommended" valid-title="Budget Tolerance" value="{{ $project?$project->requisition_tolerance:5 }}" autofocus>
            </div>
            <div class="col-md-6 mb-3">
                <label for="days_tolerance"><small><strong>Timeline Tolerance (Days)</strong></small><strong class="text-danger">*</strong></label>
                <input type="number" name="days_tolerance" id="days_tolerance" min="0" max="100" onkeyup="minMaxCheck($(this))" class="form-control text-right sectionInput" data-input="recommended" valid-title="Timeline Tolerance" value="{{ $project?$project->days_tolerance:5 }}" autofocus>
            </div>
        </div>
    </div>

    <div class="col-md-6 mb-3">
        <label for="name"><strong>Project Name</strong> <strong class="text-danger">*</strong></label>
        <input type="text" name="name" id="name" class="form-control sectionInput" data-input="recommended" valid-title="Project Name" value="{{ $project?$project->name:old('name') }}" autofocus>
    </div>
    <div class="col-md-2 mb-3">
        <label for="name"><strong>Short Name</strong> <strong class="text-danger">*</strong></label>
        <input type="text" name="short_name" id="short_name" class="form-control sectionInput" data-input="recommended" valid-title="Project Short Name" value="{{ $project?$project->short_name:old('short_name') }}" autofocus>
    </div>
    <div class="col-md-4 mb-3">
        <label for="budget"><strong>Project Total Budget (Value)</strong> <strong class="text-danger">*</strong></label>
        <input type="text" name="budget" id="budget" class="form-control project-budget" value="{{ $project?systemMoneyFormat($project->budget):0 }}" data-input="recommended" valid-title="Project Budget">
    </div>

    <div class="col-md-12 mb-3">
        <label for="final_asset_id"><strong>Final Asset</strong> <strong class="text-danger">*</strong></label>
        <div class="input-group input-group-md mb-3 d-">
            <select name="final_asset_id" id="final_asset_id" class="form-control category">
                <option value="{{ null }}">Choose Final Asset</option>
                @if(isset($categories[0]))
                @foreach($categories as $category)
                <optgroup label="{{ $category->name.' ('.$category->code.') ('.($category->is_fixed_asset == 1 ? 'Fixed Assets' : 'CWIP').')' }}">
                    @foreach($finalAssets->where('category_id', $category->id) as $key => $finalAsset)
                        <option value="{{ $finalAsset->id }}" {{ $project ? ($project->final_asset_id == $finalAsset->id ? 'selected' : '') : '' }}>{{ $finalAsset->name }} {{ getProductAttributesFaster($finalAsset) }}</option>
                    @endforeach
                 </optgroup>
                @endforeach
                @endif
            </select>
        </div>
    </div>

    <div class="col-md-12 mb-3">
        <label for="project_objective"><strong>Project Objective</strong> <strong class="text-danger">*</strong></label>
        <textarea name="project_objective" id="project_objective" data-input="recommended" valid-title="Project Objective" class="form-control" style="resize: none" rows="3">{{ $project ? $project->project_objective : '' }}</textarea>
    </div>

    <div class="col-md-12 mb-3">
        <div class="d-flex flex-row justify-content-between">
            <label for="Scope"><strong>Deliverables</strong> <strong class="text-danger">*</strong></label>
        </div>
        <ul class="inScopeContainer pl-0">
            @if(!$project)
                <li>
                    <div>
                        <input type="text" name="scope[]" class="form-control scopeName new" placeholder="Deliverable Name" data-input="recommended" valid-title="Deliverable"/>
                        <button type="button" class="btn btn-danger btn-sm scopeRemoveBtn rounded" onclick="removeScope($(this))"><i class="las la-times"></i></button>
                    </div>
                </li>
            @else
                @if($project->scopes->count() > 0)
                    @foreach($project->scopes as $scope)
                        <li style="margin-bottom: 45px !important">
                            <div>
                                <input type="hidden" name="scope_id[]" value="{{ $scope->id }}" />
                                <input type="text" name="scope[]" class="form-control scopeName" placeholder="Phase Name" data-input="recommended" valid-title="Deliverable" value="{{ $scope->scope }}"/>
                            </div>
                        </li>
                    @endforeach
                @endif
            @endif
        </ul>
        <button type="button" class="btn btn-info btn-xs mb-3 float-right" title="Add New Deliverable" onclick="newScope()"><i class="las la-plus"></i>Add Deliverable</button>
    </div>
</div>
</div>
