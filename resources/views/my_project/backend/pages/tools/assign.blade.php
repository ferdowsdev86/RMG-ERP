<div class="form-group mt-2">
    <select class="form-control" onchange="updatePM($(this))" style="width: 100%" data-action="{{ route('my_project.assign-to', $project->id) }}" data-project-id="{{ $project->id }}">
        <option value="{{null}}">--Select One--</option>
        @foreach($pms as $pm)
        <option {{ $project->assign_to == $pm->id ? "selected":""  }} value="{{ $pm->id }}">{!! $pm->name . ' ('. $pm->employee_id . ')'  !!}</option>
        @endforeach
    </select>
</div>