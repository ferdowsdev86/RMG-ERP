<div class="col-md-8 col-sm-10 mx-auto fromSection d-none" id="projectDeclare">
{{--    <u><h4 class="text-center">{{ __('Project Declare') }}</h4></u>--}}
{{--    <u><h6 class="text-center stepName">Page 1/3</h6></u>--}}
    @php
        $prefix='PR-'.date('y', strtotime(date('Y-m-d'))).'-SSG-';
        $poRefNo=uniqueCode(14,$prefix,'projects','id');
    @endphp
    <div class="form-row">
        <!--div class="col-md-6">
            <label for="indentNo">Indent No <i class="las la-star text-danger"></i></label>
            <input type="hidden" name="indent_no" id="indentNo" class="form-control" required value="{{ $project?$project->indent_no:(old('indent_no')?old('indent_no'):$poRefNo) }}" readonly>
        </div-->
        <input type="hidden" name="indent_no" id="indentNo" class="form-control project-form" required value="{{ $project?$project->indent_no:(old('indent_no')?old('indent_no'):$poRefNo) }}" readonly>
        <div class="col-md-12">
            <label for="name">Project Name <i class="las la-star text-danger"></i></label>
            <input type="text" name="name" id="name" class="form-control project-form" required value="{{ $project?$project->name:old('name') }}">
        </div>
        <div class="col-md-12">
            <label for="workReason">Project Objective <i class="las la-star text-danger"></i></label>
            <input type="text" name="work_reason" id="workReason" class="form-control project-form" required value="{{ $project?$project->work_reason:old('work_reason') }}">
        </div>
        <!--div class="col-md-6">
            <label for="workLocation">Work Location <i class="las la-star text-danger"></i></label>
            <input type="text" name="work_location" id="workLocation" class="form-control" required value="{{ $project?$project->work_location:old('work_location') }}">
        </div-->
        <input type="hidden" name="work_location" id="workLocation" class="form-control project-form" value="Head Office">
        
        <div class="col-md-12">
            <label for="details">Deliverable <i class="las la-star text-danger"></i></label>
            <textarea name="details" id="details" class="form-control summernote project-form" rows="10" required>{!! $project?$project->details:old('details') !!}</textarea>
        </div>
        <div class="col-md-6">
            <label for="itemsDimension">Items Dimension</label>
            <input type="text" name="items_dimension" id="itemsDimension" class="form-control project-form" value="{{ $project?$project->items_dimension:old('items_dimension') }}">
        </div>
        <div class="col-md-6">
            <div class="col-md-12">
                <label for="itemsDimension">Project Total Budget (Value) <i class="las la-star text-danger"></i></label>
                <input type="number" name="budget" id="budget" class="form-control project-form" value="{{ $project?$project->budget:'0' }}" required>
            </div>
        </div>
        <div class="col-md-12">
            <label for="type">Type <i class="las la-star text-danger"></i></label>
            <select name="type" id="type" class="form-control project-form" required>
                <option value="{{ null }}">Select One</option>
                @foreach($projectTypes as $ptype)
                <option {{ $project?($project->type === $ptype->type?'selected':''):(old('type') === $ptype->type?'selected':'' ) }} value="{{ $ptype->type }}">{{ $ptype->type }}</option>
                @endforeach
            </select>
        </div>

    </div>
</div>