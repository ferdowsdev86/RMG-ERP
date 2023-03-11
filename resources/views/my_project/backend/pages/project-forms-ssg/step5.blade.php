<div class="col-md-12 col-sm-10 mx-auto fromSections d-none">
    
    @include('my_project.backend.pages.project-forms-ssg.steps', [
        'step' => 4
    ])

    <table class="table table-bordered">
        <thead>
            <tr>
                <th width="20%">Goal Name <strong class="text-danger">*</strong></th>
                <th width="40%">Description <strong class="text-danger">*</strong></th>
                <th width="35%">Expectation <strong class="text-danger">*</strong></th>
                <th width="5%"></th>
            </tr>
        </thead>
        <tbody class="goals">
            @if($project)
                @if($project->goals->count() > 0)
                @foreach($project->goals as $key => $goal)
                    <tr>
                        <td>
                            <input type="hidden" name="old_goal_id[]" value="{{ $goal->id }}">
                            <input type="text" name="old_goal_names[{{ $goal->id }}]" class="form-control" placeholder="Goal Name" value="{{ $goal->goal }}" data-input="recommended" valid-title="Goal Name"/>
                        </td>
                        <td><input type="text" name="old_goal_descriptions[{{ $goal->id }}]" class="form-control" placeholder="Description" value="{{ $goal->description }}" data-input="recommended" valid-title="Description"/></td>
                        <td><input type="text" name="old_goal_expectations[{{ $goal->id }}]" class="form-control" placeholder="Expectation" value="{{ $goal->expectation }}" data-input="recommended" valid-title="Expectation"/></td>
                        <td class="text-right"><a class="btn btn-sm btn-danger" onclick="$(this).parent().parent().remove()"><i class="fa fa-times"></i></a></td>
                    </tr>
                @endforeach
                @endif
            @endif
        </tbody>
    </table>
    <div class="col-12 text-right pr-0">
        <button type="button" class="btn btn-info btn-xs" onclick="newGoal()"><i class="las la-plus">Add</i></button>
    </div>
</div>