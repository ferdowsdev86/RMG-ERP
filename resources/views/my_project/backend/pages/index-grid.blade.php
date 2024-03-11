@extends('my_project.backend.layouts.master-layout')
@section('title', config('app.name', 'laravel'). ' | '.$title)
@section('page-css')
<link rel="stylesheet" href="{{ asset('plugins/plugin/percircle/percircle.css') }}">
<style>
.container {
    max-height: 455px !important;
}

.projectGrid {
    overflow-y: scroll !important;
}

.dataTables_wrapper .dt-buttons {
    display: none;
}

.card-header {
    padding: 5px 3px !important;
}

@keyframes growProgressBar {
  0%, 33% { --pgPercentage: 0; }
  100% { --pgPercentage: var(--value); }
}

@property --pgPercentage {
  syntax: '<number>';
  inherits: false;
  initial-value: 0;
}

div[role="progressbar"] {
  --size: 4rem;
  --fg: #369;
  --bg: #def;
  --pgPercentage: var(--value);
  animation: growProgressBar 3s 1 forwards;
  width: var(--size);
  height: var(--size);
  border-radius: 50%;
  display: grid;
  place-items: center;
  background:
    radial-gradient(closest-side, white 80%, transparent 0 99.9%, white 0),
    conic-gradient(var(--fg) calc(var(--pgPercentage) * 1%), var(--bg) 0)
    ;
  font-family: Helvetica, Arial, sans-serif;
  font-size: calc(var(--size) / 5);
  color: var(--fg);
}

div[role="progressbar"]::before {
  counter-reset: percentage var(--value);
  content: counter(percentage) '%';
}

.card-header > .h4{
    font-size:  16px !important;
    margin-bottom: 0px !important;
}

.dropdown-toggle::after {
    margin-left: -0.5em !important;
}

.dash-header{
    font-size: 16px !important;
    padding-top: 0.25rem !important;
}

.la-plus-circle{
    font-size:  22px !important;
    padding-top:  3px !important;
}

.la-minus-circle{
    font-size:  22px !important;
    padding-top:  3px !important;
}
.la-filter{
    font-size:  22px !important;
    padding-top:  3px !important;
}
</style>
@endsection
@section('main-content')
<div class="main-content">
    <div class="main-content-inner">
        <div class="breadcrumbs ace-save-state" id="breadcrumbs">
            <ul class="breadcrumb">
                <li>
                    <i class="ace-icon fa fa-home home-icon"></i>
                    <a href="{{  route('pms.dashboard') }}">{{ __('Home') }}</a>
                </li>
                <li>
                    <a href="#">PM</a>
                </li>
                <li class="active">{{__($title)}} List</li>

                <li class="top-nav-btn">
                    @if(auth()->user()->hasPermissionTo("project-manage-ongoing-list"))
                    <a href="{{ route('my_project.ongoing-list') }}" class="btn btn-sm btn-success text-white"
                        data-toggle="tooltip" title="List of Projects">&nbsp;&nbsp;<i
                            class="las la-list-ul">List of Projects</i></a>
                    @endif

                    @can('project-manage-create')
                    <a href="{{ url('/pms/my-project/create') }}" class="btn btn-sm btn-primary text-white"
                        data-toggle="tooltip" title="Add New Project"> <i class="las la-plus"></i>Add</a>
                    @endcan
                </li>
            </ul>

        </div>

        <div class="page-content">
            <div class="container-fluid">
                <div class="row" id="reportVariance" data-action="{{ route('my_project.status-wise-project-chart') }}">

                    @foreach(projectStatusList() as $keyStatus => $statusName)
                    @if($statusName['show'])

                    <div class="col-md-6 mt-3">
                        <div class="card col-12 p-1">
                            <div class="card-header" style="background: {{ $statusName['background'] }} !important">
                                <div class="row pr-5">
                                    <div class="col-md-10">
                                        <div class="text-dark h4 mt-2 pl-3 dash-header" style="font-family:'Poppins';">{{$statusName['name']}} Project</div>
                                    </div>
                                    <div class="col-md-1">
                                        <div class="dropdown">
                                          <button type="button" class="btn dropdown-toggle" data-toggle="dropdown"><i class="las la-filter" style="font-size: 26px;font-weight: bold;"></i></button>
                                          <div class="dropdown-menu bg-white" style="margin-left: -250px">
                                            <li class="dropdown-item bg-white">
                                                <div class="row bg-white">
                                                    <div class="col-md-12">
                                                        <div class="form-group">
                                                            <label style="margin-bottom: 0px" for="from-{{ $keyStatus }}"><strong>From</strong></label>
                                                            <input type="date" id="from-{{ $keyStatus }}" class="form-control from" onchange="searchProject($(this))">
                                                        </div>
                                                    </div>
                                                    <div class="col-md-12">
                                                        <div class="form-group">
                                                            <label style="margin-bottom: 0px" for="to-{{ $keyStatus }}"><strong>To</strong></label>
                                                            <input type="date" id="to-{{ $keyStatus }}" class="form-control to" onchange="searchProject($(this))">
                                                        </div>
                                                    </div>
                                                    <div class="col-md-12">
                                                        <div class="form-group">
                                                            <label style="margin-bottom: 0px" for="search-{{ $keyStatus }}"><strong>Search</strong></label>
                                                            <input type="text" id="search-{{ $keyStatus }}" placeholder="Search here..." class="form-control search" onchange="searchProject($(this))" onkeyup="searchProject($(this))">
                                                        </div>
                                                    </div>
                                                </div>
                                            </li>
                                          </div>
                                      </div>
                                    </div>
                                    <div class="col-md-1">
                                        <a class="btn dash-icon-plus"><i class="las la-plus-circle" style="font-size: 26px;font-weight: bold;"></i></a>
                                        <a class="btn dash-icon-minus" style="display: none"><i class="las la-minus-circle" style="font-size: 26px;font-weight: bold;"></i></a>

                                        {{-- <a class="btn dash-icon-close"><i class="las la-times-circle" style="font-size: 26px;font-weight: bold;"></i></a> --}}
                                    </div>
                                </div>
                            </div>
                            <div class="card-body row" style="display: none">
                                <div class="col-md-12">
                                    <table class="table table-striped table-bordered table-head" border="1">
                                        <thead>
                                            <tr>
                                                <th style="width: 5%">SL</th>
                                                <th style="width: 55%">Project</th>
                                                <th style="width: 20%">Progress</th>
                                                <th style="width: 20%" class="text-center">Action</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach($projects->where('status', $keyStatus) as $key => $project)
                                            @php
                                                $tasks = \App\Models\MyProject\ProjectTask::with([
                                                    'subDeliverable.deliverable.project'
                                                ])
                                                ->whereHas('subDeliverable.deliverable', function($query) use($project){
                                                    return $query->where('project_id', $project->id);
                                                })
                                                ->get();
                                            @endphp
                                            <tr class="tr" data-start-date="{{ date('Y-m-d', strtotime($project->start_date)) }}" data-end-date="{{ date('Y-m-d', strtotime($project->end_date)) }}" data-project-name="{{ $project->name }}" data-pm="{{ $project->assignUser ? $project->assignUser->name : '' }}" data-unit="{{ $project->unit ? $project->unit->hr_unit_name  : ''}}" data-budget="{{ $project->budget }}">
                                                <td class="text-center">{{$key+1}}</td>
                                                <td class="pt-3">
                                                    <a href="{{ route('my_project.status', $project->id) }}">
                                                        <p class="h6 text-dark mb-2"
                                                            data-percent="{{ $project->status_at }}">{{ $project->name }}
                                                        </p>
                                                        <p class="text-dark">
                                                            <small>
                                                                PM: {{ $project->assignUser ? $project->assignUser->name : '' }}
                                                                &nbsp;&nbsp;|&nbsp;&nbsp;
                                                                Unit: {{ $project->unit ? $project->unit->hr_unit_name  : ''}}
                                                                <br>
                                                                {!! date('M jS, y', strtotime($project->start_date)) . ' - '.date('M jS, y',strtotime($project->end_date)) !!}
                                                                &nbsp;&nbsp;|&nbsp;&nbsp;
                                                                Budget: {{ systemMoneyFormat($project->budget) }}
                                                            </small>
                                                        </p>
                                                    </a>
                                                </td>
                                                <td class="text-center">
                                                    {{--  <div id="{{ $project->indent_no }}"
                                                        data-percent="{{ $project->status_at }}"
                                                        class="projectProgress mx-auto small">
                                                    </div> --}}

                                                    <div role="progressbar" aria-valuenow="{{ (int)(round($project->status_at)) }}" aria-valuemin="0" aria-valuemax="100" style="--value:{{ (int)(round($project->status_at)) }};margin: auto"></div>
                                                </td>
                                                <td class="text-center">
                                                    @include('my_project.backend.pages.tools.options', [
                                                        'project' => $project
                                                    ])
                                                </td>
                                            </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                    @endif
                    @endforeach

                    <div class="col-md-6" style="margin-top: 0.75rem !important;">
                        <div class="card my-2">
                            <div class="card-header" style="background: rgb(7,150,165,0.4) !important">
                                <div class="row pr-5">
                                    <div class="col-md-11">
                                        <div class="text-dark h4 mt-2 pl-3 dash-header" style="font-family:'Poppins';">Continuous Projects</div>
                                    </div>
                                    <div class="col-md-1">
                                        <a class="btn dash-icon-plus"><i class="las la-plus-circle" style="font-size: 26px;font-weight: bold;"></i></a>
                                        <a class="btn dash-icon-minus" style="display: none"><i class="las la-minus-circle" style="font-size: 26px;font-weight: bold;"></i></a>

                                        {{-- <a class="btn dash-icon-close"><i class="las la-times-circle" style="font-size: 26px;font-weight: bold;"></i></a> --}}
                                    </div>
                                </div>
                            </div>
                            <div class="card-body container late-hide">
                                <div class="chartjs-size-monitor"
                                    style="position: absolute; left: 0px; top: 0px; right: 0px; bottom: 0px; overflow: hidden; pointer-events: none; visibility: hidden; z-index: -1;">
                                    <div class="chartjs-size-monitor-expand"
                                        style="position:absolute;left:0;top:0;right:0;bottom:0;overflow:hidden;pointer-events:none;visibility:hidden;z-index:-1;">
                                        <div style="position:absolute;width:1000000px;height:1000000px;left:0;top:0">
                                        </div>
                                    </div>
                                    <div class="chartjs-size-monitor-shrink"
                                        style="position:absolute;left:0;top:0;right:0;bottom:0;overflow:hidden;pointer-events:none;visibility:hidden;z-index:-1;">
                                        <div style="position:absolute;width:200%;height:200%;left:0; top:0"></div>
                                    </div>
                                </div>
                                <canvas id="chart-bar1" class="chartjs-render-monitor"
                                    style="display: block; width: 299px; height: 300px;"></canvas>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-6" style="margin-top: 0.75rem !important;">
                        <div class="card my-2">
                            <div class="card-header" style="background: rgb(79,216,75,0.4) !important">
                                <div class="row pr-5">
                                    <div class="col-md-11">
                                        <div class="text-dark h4 mt-2 pl-3 dash-header" style="font-family:'Poppins';">Completed Projects</div>
                                    </div>
                                    <div class="col-md-1">
                                        <a class="btn dash-icon-plus"><i class="las la-plus-circle" style="font-size: 26px;font-weight: bold;"></i></a>
                                        <a class="btn dash-icon-minus" style="display: none"><i class="las la-minus-circle" style="font-size: 26px;font-weight: bold;"></i></a>

                                        {{-- <a class="btn dash-icon-close"><i class="las la-times-circle" style="font-size: 26px;font-weight: bold;"></i></a> --}}
                                    </div>
                                </div>
                            </div>
                            <div class="card-body container late-hide">
                                <div class="chartjs-size-monitor"
                                    style="position: absolute; left: 0px; top: 0px; right: 0px; bottom: 0px; overflow: hidden; pointer-events: none; visibility: hidden; z-index: -1;">
                                    <div class="chartjs-size-monitor-expand"
                                        style="position:absolute;left:0;top:0;right:0;bottom:0;overflow:hidden;pointer-events:none;visibility:hidden;z-index:-1;">
                                        <div style="position:absolute;width:1000000px;height:1000000px;left:0;top:0">
                                        </div>
                                    </div>
                                    <div class="chartjs-size-monitor-shrink"
                                        style="position:absolute;left:0;top:0;right:0;bottom:0;overflow:hidden;pointer-events:none;visibility:hidden;z-index:-1;">
                                        <div style="position:absolute;width:200%;height:200%;left:0; top:0"></div>
                                    </div>
                                </div>
                                <canvas id="chart-bar2" class="chartjs-render-monitor"
                                    style="display: block; width: 299px; height: 200px;"></canvas>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-6" style="margin-top: 0.75rem !important;">
                        <div class="card my-2">
                            <div class="card-header" style="background: rgb(219,77,73,0.4) !important">
                                <div class="row pr-5">
                                    <div class="col-md-11">
                                        <div class="text-dark h4 mt-2 pl-3 dash-header" style="font-family:'Poppins';">Exceed deadline</div>
                                    </div>
                                    <div class="col-md-1">
                                        <a class="btn dash-icon-plus"><i class="las la-plus-circle" style="font-size: 26px;font-weight: bold;"></i></a>
                                        <a class="btn dash-icon-minus" style="display: none"><i class="las la-minus-circle" style="font-size: 26px;font-weight: bold;"></i></a>

                                        {{-- <a class="btn dash-icon-close"><i class="las la-times-circle" style="font-size: 26px;font-weight: bold;"></i></a> --}}
                                    </div>
                                </div>
                            </div>
                            <div class="card-body container late-hide">
                                <div class="chartjs-size-monitor"
                                    style="position: absolute; left: 0px; top: 0px; right: 0px; bottom: 0px; overflow: hidden; pointer-events: none; visibility: hidden; z-index: -1;">
                                    <div class="chartjs-size-monitor-expand"
                                        style="position:absolute;left:0;top:0;right:0;bottom:0;overflow:hidden;pointer-events:none;visibility:hidden;z-index:-1;">
                                        <div style="position:absolute;width:1000000px;height:1000000px;left:0;top:0">
                                        </div>
                                    </div>
                                    <div class="chartjs-size-monitor-shrink"
                                        style="position:absolute;left:0;top:0;right:0;bottom:0;overflow:hidden;pointer-events:none;visibility:hidden;z-index:-1;">
                                        <div style="position:absolute;width:200%;height:200%;left:0; top:0"></div>
                                    </div>
                                </div>
                                <canvas id="chart-bar3" class="chartjs-render-monitor"
                                    style="display: block; width: 299px; height: 200px;"></canvas>
                            </div>
                        </div>
                    </div>
                </div>
                {{-- @if(count($projects))
                {{ $projects->links() }}
                @endif --}}
            </div>
        </div>
    </div>
</div>
@endsection
@section('page-script')
<script src="{{ asset('plugins/plugin/percircle/percircle.js') }}"></script>
<script src='{{ asset('assets/js/Chart.bundle.min.js') }}'></script>
@include('my_project.backend.pages.tools.js')
<script>
(function($) {
    "use script";
    let projectLabel = [];
    let projectStatus = [];
    let projectBackgroundColor = [];
    let projectBorderColor = [];
    sessionStorage.clear();

    const random_bg_color = () => {
        var x = Math.floor(Math.random() * 256);
        var y = 100 + Math.floor(Math.random() * 256);
        var z = 50 + Math.floor(Math.random() * 256);
        var bgColor = "rgb(" + x + "," + y + "," + z + ")";
        var opColor = "rgb(" + x + "," + y + "," + z + "," + 0.8 + ")";
        return {
            color: bgColor,
            opacity: opColor
        };
    }

    // let projects = document.querySelectorAll('.projectProgress');
    // Array.from(projects).map(item => {
    //     let itemColor = random_bg_color()
    //     item.parentElement.setAttribute('style', `background: ${itemColor.color}`)
    //     item.parentElement.setAttribute('style', `border: 1px solid ${itemColor.color}`)
    //     $(`#${item.id}`).percircle({
    //         progressBarColor: itemColor.color,
    //     });

    //     projectLabel.push(item.parentElement.parentElement.parentElement.querySelector('.allProjectNames')
    //         .innerText);
    //     projectStatus.push(item.parentElement.parentElement.parentElement.querySelector('.allProjectNames')
    //         .getAttribute('data-percent'));
    //     projectBackgroundColor.push(itemColor.opColor);
    //     projectBorderColor.push(itemColor.color);
    // });

    let reportVariance = document.querySelector('#reportVariance');
    $.ajax({
        type: 'get',
        url: reportVariance.getAttribute('data-action'),
        success: (data) => chartVariance(data.continuousProjects, data.completedProjects, data
            .exceedProjects)
    })

    const chartVariance = (continuedProjects, completedProjects, exceedProjects) => {
        continuedProjectsChart(continuedProjects)
        completedProjectsChart(completedProjects)
        exceedProjectsChart(exceedProjects)
    }

    const continuedProjectsChart = (continuedProjects) => {
        let continueProjectLabel = [];
        let continueProjectStatus = [];
        let continueProjectBackgroundColor = [];
        let continueProjectBorderColor = [];

        Array.from(continuedProjects).map((item, index) => {
            let itemColor = random_bg_color()
            continueProjectLabel.push(item.name);
            continueProjectStatus.push(item.status_at);
            continueProjectBackgroundColor.push(itemColor.color);
            continueProjectBorderColor.push(itemColor.color);
        });
        // bar chart
        let barCtx = document.getElementById('chart-bar1').getContext('2d');
        new Chart(barCtx, {
            type: 'bar',
            data: {
                labels: continueProjectLabel,
                datasets: [{
                    label: 'Continuing Projects Percentage (%)',
                    data: continueProjectStatus,
                    backgroundColor: continueProjectBackgroundColor,
                    borderColor: continueProjectBorderColor,
                    borderWidth: 1
                }]
            },
            options: {
                responsive: true,
                scales: {
                    y: {
                        beginAtZero: true
                    }
                },
                plugins: {
                    legend: {
                        position: 'top',
                    }
                },
                title: {
                    display: true,
                    text: 'Report'
                }
            }
        });
    }

    const completedProjectsChart = (completedProjects) => {
        let completedProjectLabel = [];
        let completedProjectStatus = [];
        let completedProjectBackgroundColor = [];
        let completedProjectBorderColor = [];

        Array.from(completedProjects).map(item => {
            let itemColor = random_bg_color()
            completedProjectLabel.push(item.name);
            completedProjectStatus.push(item.status_at);
            completedProjectBackgroundColor.push(itemColor.color);
            completedProjectBorderColor.push(itemColor.color);
        });
        // bar chart
        let barCtx = document.getElementById('chart-bar2').getContext('2d');
        new Chart(barCtx, {
            type: 'bar',
            data: {
                labels: completedProjectLabel,
                datasets: [{
                    label: 'Completed Projects Percentage (%)',
                    data: completedProjectStatus,
                    backgroundColor: completedProjectBackgroundColor,
                    borderColor: completedProjectBorderColor,
                    borderWidth: 1
                }]
            },
            options: {
                responsive: true,
                scales: {
                    y: {
                        beginAtZero: true
                    }
                },
                plugins: {
                    legend: {
                        position: 'top',
                    }
                },
                title: {
                    display: true,
                    text: 'Report'
                }
            }
        });
    }

    const exceedProjectsChart = (exceedProjects) => {
        let exceedProjectLabel = [];
        let exceedProjectStatus = [];
        let exceedProjectBackgroundColor = [];
        let exceedProjectBorderColor = [];

        Array.from(exceedProjects).map(item => {
            let itemColor = random_bg_color()
            exceedProjectLabel.push(item.name);
            exceedProjectStatus.push(item.status_at);
            exceedProjectBackgroundColor.push(itemColor.color);
            exceedProjectBorderColor.push(itemColor.color);
        });
        // bar chart
        let barCtx = document.getElementById('chart-bar3').getContext('2d');
        new Chart(barCtx, {
            type: 'bar',
            data: {
                labels: exceedProjectLabel,
                datasets: [{
                    label: 'Exceed Projects Percentage (%)',
                    data: exceedProjectStatus,
                    backgroundColor: exceedProjectBackgroundColor,
                    borderColor: exceedProjectBorderColor,
                    borderWidth: 1
                }]
            },
            options: {
                responsive: true,
                scales: {
                    y: {
                        beginAtZero: true
                    }
                },
                plugins: {
                    legend: {
                        position: 'top',
                    }
                },
                title: {
                    display: true,
                    text: 'Report'
                }
            }
        });
    }
})(jQuery);


$(document).ready(function() {
    $('.dataTables_filter').find('input').attr("placeholder", "Search Here...");
    $('.dataTables_filter').find('label').addClass('text-white');

    setTimeout(function(){
        $('.late-hide').hide();
    }, 1000);

    $.each($('.dash-icon-plus'), function(index, value) {
        var icon = $(this);
        $(this).click(function(event) {
            icon.parent().parent().parent().parent().parent().find('.card-body').show('slow');
            icon.parent().parent().parent().parent().find('.dash-icon-minus').show();
            icon.hide();
        });
    });

    $.each($('.dash-icon-minus'), function(index, value) {
        var icon = $(this);
        $(this).click(function(event) {
            icon.parent().parent().parent().parent().parent().find('.card-body').hide('slow');
            icon.parent().parent().parent().parent().find('.dash-icon-plus').show();
            icon.hide();
        });
    });

    $.each($('.dash-icon-close'), function(index, value) {
        var icon = $(this);
        $(this).click(function(event) {
            icon.parent().parent().parent().parent().remove();
        });
    });
});

function searchProject(element) {
    var from = element.parent().parent().parent().parent().parent().find('.from').val();
    var to = element.parent().parent().parent().parent().parent().find('.to').val();
    var search = element.parent().parent().parent().parent().parent().find('.search').val().toLowerCase();

    var rows = element.parent().parent().parent().parent().parent().parent().parent().parent().parent().parent().parent().find('.tr');
    $.each(rows, function(index, val) {
         var start_date = $(this).attr('data-start-date');
         var end_date = $(this).attr('data-end-date');
         var name = $(this).attr('data-project-name').toLowerCase();
         var pm = $(this).attr('data-pm').toLowerCase();
         var unit = $(this).attr('data-unit').toLowerCase();
         var budget = $(this).attr('data-budget').toLowerCase();

         var show = true;
         if(from != ""){
            if(!(Date.parse(from) <= Date.parse(start_date))){
                show = false;
            }
         }

         if(to != ""){
            if(!(Date.parse(to) >= Date.parse(end_date))){
                show = false;
            }
         }

         if(search != ""){
            if(!(name.includes(search) || pm.includes(search) || unit.includes(search) || budget.includes(search)) ){
                show = false;
            }
         }

         if(show){
            $(this).show();
         }else{
            $(this).hide();
         }
    });
}
</script>
@endsection
