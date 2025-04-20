@extends('my_project.backend.layouts.master-layout')
@section('title', config('app.name', 'laravel'). ' | '.$title)
@section('page-css')
<style>
    body {
        background-color: #f9f9fa
    }

    .flex {
        -webkit-box-flex: 1;
        -ms-flex: 1 1 auto;
        flex: 1 1 auto
    }

    .dataTables_wrapper .dt-buttons {
        display: none;
    }

    @media (max-width:991.98px) {
        .padding {
            padding: 1.5rem
        }
    }

    @media (max-width:767.98px) {
        .padding {
            padding: 1rem
        }
    }

    .padding {
        padding: 5rem
    }

    .project-card {
        background: #fff;
        border-width: 0;
        border-radius: 20px;
        box-shadow: 0 1px 3px rgba(0, 0, 0, .05);
        margin-bottom: 1.5rem
    }

    .project-card {
        position: relative;
        display: flex;
        flex-direction: column;
        min-width: 0;
        width: 100%;
        height: 500px;
        word-wrap: break-word;
        background-color: #fff;
        background-clip: border-box;
        border: 1px solid rgba(19, 24, 44, .125);
        border-radius: .25rem
    }

    .project-card-header {
        padding: .75rem 1.25rem;
        margin-bottom: 0;
        background-color: rgba(19, 24, 44, .03);
        border-bottom: 1px solid rgba(19, 24, 44, .125)
    }

    .project-card-header:first-child {
        border-radius: calc(.25rem - 1px) calc(.25rem - 1px) 0 0
    }

    .project-card-footer,
    .project-card-header {
        background-color: transparent;
        border-color: rgba(160, 175, 185, .15);
        background-clip: padding-box
    }

    #contextMenu .item {
        cursor: pointer;
        transition: 1s;
    }

    #contextMenu .item:hover {
        background: #fff5f4;
        transition: 1s;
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
                    <a href="{{route('my_project.grid')}}">PMD</a>
                </li>
                <li class="active">{{__($title)}} List</li>
            </ul>
        </div>

        <div class="page-content">
            <div class="">
                <div class="row">
                    <div class="col-md-12 text-right">

                        @include('my_project.backend.layouts.options', [
                            'project' => $project,
                            'btn' => 'md',
                            'style' => 'margin-top: -7px !important'
                        ])

                            <a href="{{ route('my_project.project.logs', $project->id) }}">
                                <button type="button" class="btn btn-dark mb-2">Logs&nbsp;<i
                                    class="las la-clipboard-list"></i></button>
                                </a>
                                <a href="{{ route('my_project.my-project.show', $project->id) }}">
                                    <button type="button" class="btn btn-primary mb-2">Next&nbsp;<i
                                        class="las la-fast-forward"></i></button>
                                    </a>
                                </div>
                                <div class="col-md-6 justify-content-center">
                                    <div class="panel panel-dark">
                                        <div class="panel-body">
                                            <div class="project-card">
                                                <div class="card-header bg-dark">
                                                    <p class="text-center text-white  h5 mt-2" style="font-family:'Poppins';">
                                                    Project Status</p>
                                                </div>
                                                <div class="project-card-body">
                                                    <div class="chartjs-size-monitor"
                                                    style="position: absolute; left: 0px; top: 0px; right: 0px; bottom: 0px; overflow: hidden; pointer-events: none; visibility: hidden; z-index: -1;">
                                                    <div class="chartjs-size-monitor-expand"
                                                    style="position:absolute;left:0;top:0;right:0;bottom:0;overflow:hidden;pointer-events:none;visibility:hidden;z-index:-1;">
                                                    <div
                                                    style="position:absolute;width:1000000px;height:1000000px;left:0;top:0">
                                                </div>
                                            </div>
                                            <div class="chartjs-size-monitor-shrink"
                                            style="position:absolute;left:0;top:0;right:0;bottom:0;overflow:hidden;pointer-events:none;visibility:hidden;z-index:-1;">
                                            <div style="position:absolute;width:200%;height:200%;left:0; top:0">
                                            </div>
                                        </div>
                                    </div>
                                    <canvas id="project-status-chart-line" class="chartjs-render-monitor"
                                    style="display: block; width: 299px; height: 200px;"></canvas>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <input type="hidden" class="psDataPercentage" data-action="{{$percentageData}}">
                <div class="col-md-6">
                    <div class="panel panel-primary">
                        <div class="panel-body">
                            <div class="project-card">
                                <div class="card-header bg-primary">
                                    <span class="text-center  h5 mt-2 float-left"
                                    style="font-family:'Poppins';">Project Report</span>
                                    <span class="float-right">
                                        @can('project-manage')
                                        <a class="projectActionBtn" @can('project-manage-edit')
                                        data-browse="{{ route('my_project.my-project.edit', $project->id) }}?source={{ (str_replace(url('/').'/', '', url()->current())) }}"
                                        @endcan 
                                        @can('project-manage-delete')
                                        data-action="{{ route('my_project.my-project.destroy', $project->id) }}"
                                        @endcan 
                                        @can('project-manage-report')
                                        data-role="{{ route('my_project.project-report', $project->id) }}" 
                                        @endif
                                        @can('project-manage-gantt-chart')
                                        data-chart="{{ route('my_project.gantt-chart', $project->id) }}?monthly"
                                        @endif 
                                        @can('project-manage-file-upload')
                                        data-excel-import="{{ route('my_project.project.import', $project->id) }}"
                                        @endcan 
                                        href="javascript:void(0)">
                                            <i class="las la-ellipsis-v text-white" style="font-size: 32px;"></i>
                                        </a>
                                        @endcan
                                </span>
                            </div>
                            <div class="project-card-body pl-2 pr-3">
                                <ul class="d-none">
                                    @foreach($deliverables as $deliverable)
                                        <li>{!! '<span class="projectDeliverable"
                                        data-src="'. $deliverable->weightage .'"
                                        data-action="'.($deliverable->status_at>0?(($deliverable->status_at * 100)/$deliverable->weightage):0).'">'.
                                        $deliverable->name .'</span>'.' (<span>'. $deliverable->status_at
                                    .'%</span>)' !!}</li>
                                    @endforeach
                            </ul>
                            <div class="chartjs-size-monitor"
                            style="position: absolute; left: 0px; top: 0px; right: 0px; bottom: 0px; overflow: hidden; pointer-events: none; visibility: hidden; z-index: -1;">
                            <div class="chartjs-size-monitor-expand"
                            style="position:absolute;left:0;top:0;right:0;bottom:0;overflow:hidden;pointer-events:none;visibility:hidden;z-index:-1;">
                            <div
                            style="position:absolute;width:1000000px;height:1000000px;left:0;top:0">
                        </div>
                    </div>
                    <div class="chartjs-size-monitor-shrink"
                    style="position:absolute;left:0;top:0;right:0;bottom:0;overflow:hidden;pointer-events:none;visibility:hidden;z-index:-1;">
                    <div style="position:absolute;width:200%;height:200%;left:0; top:0">
                    </div>
                </div>
            </div>
            <canvas id="chart-bar" class="chartjs-render-monitor"
            style="display: block; width: 299px; height: 200px;"></canvas>
        </div>
    </div>
</div>
</div>
</div>
<div class="col-md-6 justify-content-center">
    <div class="panel panel-dark">
        <div class="panel-body">
            <div class="project-card">
                <div class="card-header bg-dark">
                    <p class="text-center text-white  h5 mt-2" style="font-family:'Poppins';">
                    Project Drill Down</p>
                </div>
                <div class="project-card-body">
                    <div class="chartjs-size-monitor"
                    style="position: absolute; left: 0px; top: 0px; right: 0px; bottom: 0px; overflow: hidden; pointer-events: none; visibility: hidden; z-index: -1;">
                    <div class="chartjs-size-monitor-expand"
                    style="position:absolute;left:0;top:0;right:0;bottom:0;overflow:hidden;pointer-events:none;visibility:hidden;z-index:-1;">
                    <div
                    style="position:absolute;width:1000000px;height:1000000px;left:0;top:0">
                </div>
            </div>
            <div class="chartjs-size-monitor-shrink"
            style="position:absolute;left:0;top:0;right:0;bottom:0;overflow:hidden;pointer-events:none;visibility:hidden;z-index:-1;">
            <div style="position:absolute;width:200%;height:200%;left:0; top:0">
            </div>
        </div>
    </div>
    <canvas id="chart-line" class="chartjs-render-monitor"
    style="display: block; width: 299px; height: 200px;"></canvas>
</div>
</div>
</div>
</div>
</div>


<div class="col-md-6">
    <div class="panel panel-info">
        <div class="panel-body">
            <div class="card col-12 p-1">
                <div class="card-header bg-primary">
                    <p class="text-center  h5 mt-2" style="font-family:'Poppins';">Project Board</p>
                </div>
                <div class="card-body pl-0 pr-0">
                    <table class="table table-striped table-bordered"
                    data-table-name="Project Board" border="1">
                    <thead>
                        <tr class="text-center">
                            <th>#</th>
                            <th>Board Member</th>
                            <th>ID</th>
                            <th>Phone</th>
                            <th>Approval</th>
                        </tr>
                    </thead>
                    <tbody>
                        @if(isset($project->boards[0]))
                        @foreach($project->boards as $key => $board)
                        <tr>
                            <td>{{$key+1}}</td>
                            <td>{{ $board->member ? $board->member->name : '' }}</td>
                            <td class="text-center">{{ $board->member ? $board->member->associate_id : '' }}</td>
                            <td class="text-center">{{ $board->member ? $board->member->phone : '' }}</td>
                            <td class="text-center">
                                @if($board->is_approved == 0)
                                <a class="btn btn-xs btn-warning">Pending</a>
                                @elseif($board->is_approved == 1)
                                <a class="btn btn-xs btn-success">Approved</a>
                                @elseif($board->is_approved == 2)
                                <a class="btn btn-xs btn-danger">Denied</a>
                                @endif
                            </td>
                        </tr>
                        @endforeach
                        @endif
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
</div>

<div class="col-md-6">
    <div class="panel panel-dark">
        <div class="panel-body">
            <div class="card col-12 p-1">
                <div class="card-header bg-dark">
                    <p class="text-center text-white  h5 mt-2" style="font-family:'Poppins';">
                    Project Phases</p>
                </div>
                <div class="card-body pl-0 pr-0">
                    <table class="table table-striped table-bordered table-head" border="1">
                        <thead>
                            <tr class="text-center">
                                <th style="width: 15%">{{__('#')}}</th>
                                <th style="width: 20%">{{__('Phase Name')}}</th>
                                <th style="width: 10%">{{__('Weightage %')}}</th>
                                <th style="width: 20%">{{__('Duration')}}</th>
                                <th style="width: 15%">{{__('Budget')}}</th>
                                <th style="width: 10%">{{__('Progress')}}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @if(collect($project->deliverables)->sortBy('serial')->count() > 0)
                            @foreach(collect($project->deliverables)->sortBy('serial') as $key => $phase)
                            <tr>
                                <td>{{ 'Phase - '.inWord($key+1) }}</td>
                                <td>{{ $phase->name }}</td>
                                <td class="text-center">{{ $phase->weightage }}</td>
                                <td>
                                    {{ date('M jS, y', strtotime($phase->start_at)) }} to
                                    {{ date('M jS, y', strtotime($phase->end_at)) }}
                                </td>
                                <td class="text-right">{{ systemMoneyFormat($phase->budget) }}</td>
                                <td class="text-center">{{ $phase->status_at }}%</td>
                            </tr>
                            @endforeach
                            @endif
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="col-md-6">
    <div class="panel panel-info">
        <div class="panel-body">
            <div class="card col-12 p-1">
                <div class="card-header bg-primary">
                    <p class="text-center  h5 mt-2" style="font-family:'Poppins';">Project Holidays</p>
                </div>
                <div class="card-body pl-0 pr-0" style="max-height: 400px;overflow: auto">
                    <table class="table table-striped table-bordered" border="1">
                    <thead>
                        <tr class="text-center">
                            <th>Holiday</th>
                            <th>From</th>
                            <th>To</th>
                        </tr>
                    </thead>
                    <tbody>
                        @if(isset($project->holidays[0]))
                        @foreach($project->holidays as $key => $holiday)
                        <tr>
                            <td class="text-left">{{ $holiday->title }}</td>
                            <td class="text-center">{{ $holiday->from }}</td>
                            <td class="text-center">{{ $holiday->to }}</td>
                        </tr>
                        @endforeach
                        @endif
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

</div>
<div class="col-md-6">
    <div class="card">
        <div class="card-header">
            <h3 class="card-title mb-0 font-weight-bold">Project Status/Completion Info</h3>
        </div>
        <div class="card-body">
            <form method="post" id="project_status_update_btn" action="{{ url('accounting/cwip-to-asset-booking') }}">@csrf
                <input type="hidden" name="project_id" value="{{ $id }}">
                @foreach($product_data as $product_ftc)
                    <input type="hidden" name="gris_id[]" value="{{ $product_ftc->gris_id }}">
                    <input type="hidden" name="po_id[]" value="{{ $product_ftc->po_id }}">
                    <input type="hidden" name="unit_id[]" value="{{ $product_ftc->unit_id }}">
                    <input type="hidden" name="product_id[]" value="{{ $product_ftc->product_id }}">
                    <input type="hidden" name="sku[]" value="{{ $product_ftc->sku }}">
                    <input type="hidden" name="product_unit_id[]" value="{{ $product_ftc->product_unit_id }}">
                    <input type="hidden" name="cwip_account_id[]" value="{{ $product_ftc->cwip_account_id }}">
                    <input type="hidden" name="asset_account_id[]" value="{{ $product_ftc->asset_account_id }}">
                    <input type="hidden" name="expense_account_id[]" value="{{ $product_ftc->expense_account_id }}">
                    <input type="hidden" name="accumulated_account_id[]" value="{{ $product_ftc->accumulated_account_id }}">
                    <input type="hidden" name="cost_center_id[]" value="{{ $product_ftc->cost_center_id }}">
                    <input type="hidden" name="hr_location_id[]" value="{{ $product_ftc->hr_location_id }}">
                    <input type="hidden" name="subject_type[]" value="{{ $product_ftc->subject_type }}">
                    <input type="hidden" name="subject_id[]" value="{{ $product_ftc->subject_id }}">
                    <input type="hidden" name="depreciation_rate[]" value="{{ $product_ftc->depreciation_rate }}">
                    <input type="hidden" name="qty[]" value="{{ $product_ftc->qty }}">
                    <input type="hidden" name="value[]" value="{{ $product_ftc->value }}">
                    <input type="hidden" name="assign_date[]" value="{{ $product_ftc->assign_date }}">
                @endforeach
                <div class="form-group row">
                    <div class="col-lg-12">
                        <label><input type="checkbox" name="project_status_completion"> Mark as Complete</label>
                    </div>
                </div>
                <div class="form-group row">
                    <div class="col-lg-6">
                        <label>Upload Certificate</label>
                        <div class="custom-file">
                            <input type="file" name="general_certificate" class="custom-file-input" id="GeneralCertificate">
                            <label class="custom-file-label" for="GeneralCertificate">Upload Certificate</label>
                        </div>
                    </div>
                    <div class="col-lg-6">
                        <label>Commissioner Certificate</label>
                        <div class="custom-file">
                            <input type="file" name="commissioner_certificate" class="custom-file-input" id="CommissionerCertificate">
                            <label class="custom-file-label" for="CommissionerCertificate">Commissioner Certificate</label>
                        </div>
                    </div>
                </div>
                <div class="form-group row">
                    <div class="col-lg-12">
                        <label>Remarks</label>
                        <input type="text" name="remarks" class="form-control" placeholder="Remarks">
                    </div>
                </div>
                <div class="form-group row">
                    <div class="col-lg-12">
                        <button class="btn btn-sm btn-primary btn-submit">Update Status</button>
                    </div>
                </div>
            </form>  
        </div>
    </div>                          
</div>
<div class="col-md-12 text-right mb-5">
    <a href="{{ route('my_project.my-project.show', $project->id) }}">
        <button type="button" class="btn btn-primary">Next&nbsp;<i
            class="las la-fast-forward"></i></button>
        </a>
    </div>
</div>
</div>
</div>
</div>

<div class="modal fade" id="project-modal">
    <div class="modal-dialog modal-lg" style="max-width: 85% !important">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title"></h4>
                <button type="button" class="close" data-dismiss="modal">&times;</button>
            </div>
            <div class="modal-body">

            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-danger" data-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>

@endsection
@section('page-script')
<script src='{{ asset('assets/js/Chart.bundle.min.js') }}'></script>
<script>
    $(document).ready(function() {
        let projectDeliverables = document.querySelectorAll('.projectDeliverable');

        let projectLabels = [];
        let projectLabelsForBar = [];
        let projectData = [];
        let projectSuccess = [];
        let projectColor = [];
        let projectBorderColor = [];

        Array.from(projectDeliverables).map((item, key) => {
            let colorX = random_bg_color();
            projectLabels.push(item.innerText)
            projectLabelsForBar.push(key + 1)
            projectData.push(item.getAttribute('data-src'))
            projectSuccess.push(item.getAttribute('data-action'));
            projectBorderColor.push(colorX.opacity)
            projectColor.push(colorX.color);
        })

        var pieCtx = $("#chart-line");
        chart = new Chart(pieCtx, {
            type: 'pie',
            data: {
                labels: projectLabels,
                datasets: [{
                    data: projectData,
                    backgroundColor: projectColor
                }]
            },
            options: {
                responsive: true,
                plugins: {
                    legend: {
                        position: 'top',
                    }
                },
                title: {
                    display: true,
                    text: 'Status'
                },
                onClick: function(e, items) {
                    var firstPoint = this.getElementAtEvent(e)[0];
                    //console.log(firstPoint._model.label);
                    if (firstPoint) {
                        showStatus(firstPoint._model.label, 'phase');
                    }
                }
            }
        });

    //pia chart about project status
        let psPercentage = document.querySelector('.psDataPercentage').getAttribute('data-action');
        let dq = psPercentage.replaceAll('"', "");
        let sb1 = dq.replaceAll('[', "");
        let sb2 = sb1.replaceAll(']', "");
        let data = sb2.split(",")

        let psDeliverables = ['done', 'delay', 'ongoing', 'upcoming'];
        let psLabels = [];
        let psLabelsForBar = [];
        let psData = data;
        console.log(psData)
        let psSuccess = data;
        let psColor = ['#38c172', '#e3342f', '#ffed4a', '#3490dc'];

        Array.from(psDeliverables).map((item, key) => {
            psLabels.push(capitalize(item))
            psLabelsForBar.push(key + 1)

        });

        var projectPieCtx = $("#project-status-chart-line");
        chart = new Chart(projectPieCtx, {
            type: 'pie',
            data: {
                labels: psLabels,
                datasets: [{
                    data: psData,
                    backgroundColor: psColor
                }]
            },
            options: {
                responsive: true,
                plugins: {
                    legend: {
                        position: 'top',
                    }
                },
                title: {
                    display: true,
                    text: 'Status'
                },
                onClick: function(e, items) {
                    var firstPoint = this.getElementAtEvent(e)[0];

                    if (firstPoint) {
                        projectStatus(firstPoint._model.label, 'phase');
                    }
                }
            }
        });

    //random color
        function random_bg_color() {
            var x = Math.floor(Math.random() * 256);
            var y = 100 + Math.floor(Math.random() * 256);
            var z = 50 + Math.floor(Math.random() * 256);
            var bgColor = "rgb(" + x + "," + y + "," + z + ")";
            var opColor = "rgb(" + x + "," + y + "," + z + "," + 0.5 + ")";
            return {
                color: bgColor,
                opacity: opColor
            };
        }

        function capitalize(s) {
            return s && s[0].toUpperCase() + s.slice(1);
        }

    // bar chart
        let barCtx = document.getElementById('chart-bar').getContext('2d');
        new Chart(barCtx, {
            type: 'bar',
            data: {
                labels: projectLabelsForBar,
                datasets: [{
                    label: 'Done Tasks Percentage (%)',
                    data: projectSuccess,
                    backgroundColor: projectBorderColor,
                    borderColor: projectColor,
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

    // project action button
        document.querySelector('.projectActionBtn').onclick = function(e) {
            e.preventDefault();
        let mousex = e.clientX; // Gets Mouse X
        let mousey = e.clientY; // Gets Mouse Y

        $('#contextMenu').remove();
        let body = document.querySelector('body');
        body.style = 'position: relative;';

        let menu = document.createElement('div')
        menu.id = 'contextMenu';
        menu.style =
        `position: absolute; left: ${(mousex-160)}px; top: ${mousey}px; z-index: 1000000; width: 150px; background: #E5E5E5; border-radious: 5px;`

        let menuItemEdit = document.createElement('div')
        menuItemEdit.className = 'item cMEdit p-2'
        menuItemEdit.innerHTML = '<i class="las la-edit" style="font-size: 16px;"></i>Edit'

        let menuItemDelete = document.createElement('div')
        menuItemDelete.className = 'item cMDelete p-2'
        menuItemDelete.innerHTML = '<i class="las la-trash" style="font-size: 16px;"></i>Delete'

        let menuItemReport = document.createElement('div')
        menuItemReport.className = 'item cMReport p-2'
        menuItemReport.innerHTML = '<i class="las la-file-alt" style="font-size: 16px;"></i>Report'

        let menuItemGanttChart = document.createElement('div')
        menuItemGanttChart.className = 'item cMGanttChart p-2'
        menuItemGanttChart.innerHTML =
        '<i class="las la-chart-line" style="font-size: 16px;"></i>Gantt Chart'

        let menuItemUpload = document.createElement('div')
        menuItemUpload.className = 'item cMUpload p-2'
        menuItemUpload.innerHTML = '<i class="las la-cloud-upload-alt" style="font-size: 16px;"></i> Upload'

        if (e.target.parentElement.getAttribute('data-chart')) {
            menu.appendChild(menuItemGanttChart)
        }
        if (e.target.parentElement.getAttribute('data-role')) {
            menu.appendChild(menuItemReport)
        }
        if (e.target.parentElement.getAttribute('data-browse')) {
            menu.appendChild(menuItemEdit)
        }
        if (e.target.parentElement.getAttribute('data-action')) {
            menu.appendChild(menuItemDelete)
        }
        if (e.target.parentElement.getAttribute('data-excel-import')) {
            menu.appendChild(menuItemUpload)
        }

        body.appendChild(menu);

        if (e.target.parentElement.getAttribute('data-chart')) {
            let ganttChartBtn = document.querySelector('.cMGanttChart');
            ganttChartBtn.onclick = function() {
                ganttChartForProject(e.target.parentElement.getAttribute('data-chart'));
            };
        }

        if (e.target.parentElement.getAttribute('data-role')) {
            let reportBtn = document.querySelector('.cMReport');
            reportBtn.onclick = function() {
                reportForProject(e.target.parentElement.getAttribute('data-role'));
            };
        }

        if (e.target.parentElement.getAttribute('data-browse')) {
            let editBtn = document.querySelector('.cMEdit');
            editBtn.onclick = function() {
                editAndUpdateForProject(e.target.parentElement.getAttribute('data-browse'))
            };
        }

        if (e.target.parentElement.getAttribute('data-action')) {
            let deleteBtn = document.querySelector('.cMDelete');
            deleteBtn.onclick = function() {
                deleteActionForProject(e.target.parentElement.getAttribute('data-action'))
            };
        }

        if (e.target.parentElement.getAttribute('data-excel-import')) {
            let uploadBtn = document.querySelector('.cMUpload');
            uploadBtn.onclick = function() {
                uploadExcelForProject(e.target.parentElement.getAttribute('data-excel-import'))
            };
        }
    }

    const editAndUpdateForProject = (url) => {
        $('#contextMenu').remove();
        window.location = url
    }

    const ganttChartForProject = (url) => {
        $('#contextMenu').remove();
        window.location = url
    }

    const deleteActionForProject = (url) => {
        swal({
            title: "{{__('Are you sure?')}}",
            text: "{{__('Once you delete, You can not recover this data and related files.')}}",
            icon: "warning",
            dangerMode: true,
            buttons: {
                cancel: true,
                confirm: {
                    text: "Delete",
                    value: true,
                    visible: true,
                    closeModal: true
                },
            },
        }).then((value) => {
            if (value) {
                $.ajax({
                    type: 'delete',
                    url: url,
                    success: function(data) {
                        if (data.status === 200) {
                            notify(data.message, 'success')
                            window.location.href = data.routeUrl
                        } else {
                            notify(data, 'error')
                        }
                    }
                })
            }
        });

    }

    const uploadExcelForProject = (url) => {
        $('#contextMenu').remove();
        window.location = url
    }

    const reportForProject = (url) => {
        $('#contextMenu').remove();
        window.location = url
    }

    window.onmousedown = function(e) {
        if (e.target.classList.contains('cMReport')) {
            e.preventDefault();
        } else if (e.target.classList.contains('cMEdit')) {
            e.preventDefault();
        } else if (e.target.classList.contains('cMDelete')) {
            e.preventDefault();
        } else if (e.target.classList.contains('cMGanttChart')) {
            e.preventDefault();
        } else if (e.target.classList.contains('cMUpload')) {
            e.preventDefault();
        } else {
            let mouseEvent = window.event;
            if (mouseEvent.which === 1) {
                $('#contextMenu').remove();
            }
        }
    }
});

function showStatus(stage, type) {
    var modal = $('#project-modal');
    if (modal.hasClass('in')) {
        modal.modal('hide');
    }

    modal.find('.modal-title').html('Loading...');
    modal.find('.modal-body').html('<h3 class="text-center">Please wait...</h3>');
    modal.modal('show');
    var id = "{{$project->id}}";
    $.ajax({
        url: "{{ url('pms/my-project/'.$project->id.'/details') }}",
        type: 'post',
        dataType: 'json',
        data: {type:type,stage:stage,id:id},
    })
    .done(function(response) {
        modal.find('.modal-title').html(response.title);
        modal.find('.modal-body').html(response.body);
    });
}

function projectStatus(stage, type) {
    var modal = $('#project-modal');
    if (modal.hasClass('in')) {
        modal.modal('hide');
    }

    modal.find('.modal-title').html('Loading...');
    modal.find('.modal-body').html('<h3 class="text-center">Please wait...</h3>');
    modal.modal('show');

    $.ajax({
        url: "{{ url('pms/my-project/'.$project->id.'/project-status') }}?type=" + type + "&stage=" + stage,
        type: 'GET',
        dataType: 'json',
        data: {},
    })
    .done(function(response) {
        modal.find('.modal-title').html(response.title);
        modal.find('.modal-body').html(response.body);
    });
}

$(document).on("submit", "#project_status_update_btn", function(e){
    e.preventDefault();
    var url = $(this).attr('action');
    var fData = new FormData($(this)[0]);
    var ts = $(this);
    $.ajax({
        url: url,
        data: fData,
        processData: false,
        contentType: false,
        type: 'POST',
        beforeSend: function(){
            ts.find(".btn-submit").prop('disabled', true).html("<i class='fa fa-spin fa-spinner'></i>");
        },
        success: function(rsp){
            console.log(rsp);
            ts.find(".btn-submit").prop('disabled', false).html("Update Status");
            if(rsp.status == 'success'){
                location.reload();
            }
        },
        error: function(err){
            console.log(err);
            ts.find(".btn-submit").prop('disabled', false).html("Update Status");
        }
    });
});
//
</script>
@endsection