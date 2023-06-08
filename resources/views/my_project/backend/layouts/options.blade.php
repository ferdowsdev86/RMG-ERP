<div class="btn-group" @if(isset($style)) style="{{ $style }}" @endif>
  <button type="button" class="btn btn-{{ $btn }} btn-primary dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
    Project Options
  </button>
  <div class="dropdown-menu">
    <a class="dropdown-item" href="{{ url('pms/dashboard-grid') }}">
        <i class="las la-home"></i>&nbsp;Dashboard
    </a>
    
    <a class="dropdown-item" href="{{ url('pms/my-project-view/'.$project->id) }}">
        <i class="las la-eye"></i>&nbsp;Project Overview
    </a>
    
    <a class="dropdown-item" href="{{ url('pms/my-project/'.$project->id) }}">
        <i class="las la-tasks"></i>&nbsp;Project Tasklist
    </a>
    
    @if(auth()->user()->hasPermissionTo('project-manage-edit'))
    <a class="dropdown-item" href="{{ url('pms/my-project/'.$project->id.'/edit?source='.(str_replace(url('/').'/', '', url()->current()))) }}">
        <i class="las la-edit"></i>&nbsp;Project Edit
    </a>
    @endif

    @if(auth()->user()->hasPermissionTo('project-manage-file-upload'))
    <a class="dropdown-item" href="{{ url('pms/project-import/'.$project->id) }}">
        <i class="las la-upload"></i>&nbsp;Project Upload
    </a>
    @endif
    
    <a class="dropdown-item" href="{{ url('pms/status/'.$project->id) }}">
        <i class="las la-chart-pie"></i>&nbsp;Project Status
    </a>
    
    @if(auth()->user()->hasPermissionTo('project-manage-gantt-chart'))
    <a class="dropdown-item" href="{{ url('pms/gantt-chart/'.$project->id.'?monthly') }}">
        <i class="las la-chart-bar"></i>&nbsp;Gantt Chart
    </a>
    @endif
            
    @if(auth()->user()->hasPermissionTo('project-manage-report'))
    <a class="dropdown-item" href="{{ url('pms/project-report/'.$project->id) }}">
        <i class="las la-file-alt"></i>&nbsp;Project Report
    </a>
    @endif
    
    <a class="dropdown-item" href="{{ url('pms/project-logs/'.$project->id) }}">
        <i class="las la-clipboard-list"></i>&nbsp;Project Logs
    </a>
  </div>
</div>