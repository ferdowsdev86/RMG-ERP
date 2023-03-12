@if($project->departments->count() > 0)
@foreach($project->departments as $department)
    <p class="badge badge-primary">{{ $department->hr_department_name }}</p>
@endforeach
@endif