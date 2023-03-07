@extends('my_project.backend.layouts.master-layout')
@section('title', config('app.name', 'laravel'). ' | '.$title)
@section('page-css')
<link href="https://cdn.dhtmlx.com/gantt/edge/dhtmlxgantt.css" rel="stylesheet">
<style type="text/css">
        [aria-label="yes"] {
            background-color: #38c172 !important;
            color: white !important;
        }

        .gantt_task_link:hover .gantt_line_wrapper div{
            box-shadow: 0px 0px 12px 5px rgba(83,179,209,0.54) !important;
            -webkit-box-shadow: 0px 0px 12px 5px rgba(83,179,209,0.54) !important;
            -moz-box-shadow: 0px 0px 12px 5px rgba(83,179,209,0.54) !important;
        }

        .gantt_grid_scale{
            background-color: #0798A8 !important;
        }

        .gantt_grid_scale .gantt_grid_head_cell{
            color:  white !important;
            font-size: 14px !important;
            font-weight: bold !important;
        }

        .gantt_task .gantt_task_scale .gantt_scale_cell{
            background-color: #0798A8;
            color:  white !important;
            font-size: 14px !important;
            font-weight: bold !important;
        }

        .gantt_task_progress_drag{
            display:  none !important;
        }

        .gantt_link_control{
            display:  none !important;
        }

        .bg-green {
            background-color: #38c172 !important;
            color: white !important;
        }

        [aria-label="Week - {{ date('W') }}"] {
            background-color: #38c172 !important;
            color: white !important;
        }

        #contextMenu .item {
            cursor: pointer;
            transition: 1s;
        }
        #contextMenu .item:hover{
            background: #fff5f4;
            transition: 1s;
        }

        .gantt_task_progress{
            background-color: #38c172 !important;
        }
        .budget{
            text-align:right !important;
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
                    <li class="active">{{__($title)}}</li>

                    <li class="top-nav-btn">
                        @include('my_project.backend.layouts.options', [
                            'project' => $project,
                            'btn' => 'sm'
                        ])

                        <a href="{{ route('my_project.grid') }}" class="btn btn-sm btn-primary text-white" data-toggle="tooltip" title="Project Grid View"> <i class="las la-border-all">{{ __('Grid View') }}</i></a>

                        <a href="{{ route('my_project.my-project.index') }}" class="btn btn-sm btn-primary text-white" data-toggle="tooltip" title="Project List View"> <i class="las la-list-ul">{{ __('List View') }}</i></a>
                    </li>
                </ul>
            </div>

            <div class="page-content">
                <div class="col-md-12 collapse" id="timeline">
                    
                </div>
          <div class="col-md-12">
            <div class="panel panel-info">
                <div class="panel-body pb-0" style="overflow: auto">
                    <div class="row">
                        <div class="col-md-3">
                            <button type="button" class="btn btn-success btn-xs" onclick="ganttExport('pdf')">Export to PDF</button>
                            <button type="button" class="btn btn-primary btn-xs" onclick="ganttExport('png')">Export to PNG</button>
                        </div>
                        <div class="col-md-5">
                            <div class="row project-conditions">
                                
                            </div>
                        </div>
                        <div class="col-md-4">
                            @if(request()->has('monthly'))
                                <a class="btn btn-dark btn-xs mr-2" href="{{ url('pms/gantt-chart/'.$project->id.'?weekly') }}" style="float: right">Weekly Gantt Chart</a>
                                <a class="btn btn-primary btn-xs mr-2" href="{{ url('pms/gantt-chart/'.$project->id) }}" style="float: right">Daily Gantt Chart</a>
                            @endif

                            @if(request()->has('weekly'))
                                <a class="btn btn-primary btn-xs mr-2" href="{{ url('pms/gantt-chart/'.$project->id.'?monthly') }}" style="float: right">Monthly Gantt Chart</a>
                                <a class="btn btn-dark btn-xs mr-2" href="{{ url('pms/gantt-chart/'.$project->id) }}" style="float: right">Daily Gantt Chart</a>
                            @endif

                            @if(!request()->has('monthly') && !request()->has('weekly'))
                                <a class="btn btn-primary btn-xs mr-2" href="{{ url('pms/gantt-chart/'.$project->id.'?monthly') }}" style="float: right">Monthly Gantt Chart</a>
                                <a class="btn btn-dark btn-xs mr-2" href="{{ url('pms/gantt-chart/'.$project->id.'?weekly') }}" style="float: right">Weekly Gantt Chart</a>
                            @endif

                            <button data-toggle="collapse" data-target="#timeline" class="btn btn-success btn-xs view-timeline mr-2" onclick="$(this).hide();$('.hide-timeline').show();loadTimeline();" style="float: right">View Timeline</button>
                            <button data-toggle="collapse" data-target="#timeline" class="btn btn-danger btn-xs hide-timeline mr-2" onclick="$(this).hide();$('.view-timeline').show()" style="display: none;float: right">Hide Timeline</button>
                        </div>
                    </div>
                </div>
                <div class="panel-body pt-2">
                    <div id="gantt_chart" style='width:100%; height: 700px;'></div>
                </div>
            </div>
        </div>
    </div>
</div>
</div>

@endsection
@section('page-script')
<script src="https://cdn.dhtmlx.com/gantt/edge/dhtmlxgantt.js"></script>
<script src="https://export.dhtmlx.com/gantt/api.js"></script>
<script type="text/javascript">
    var holidays = <?php echo json_encode(projectHolidays($project)); ?>;

    function getDays(start_date, end_date) {
        if(Date.parse(start_date) > Date.parse(end_date)){
           end_date = start_date;
        }

        var days = 0;
        while(start_date != end_date){
            start_date = new Date(start_date);
            start_date.setDate(start_date.getDate() + 1);
            start_date = formattedDate(start_date);
            if($.inArray(start_date, holidays) == -1) {
                days++;
            }
        }

        if(start_date == end_date && ($.inArray(start_date, holidays) == -1) && days == 0){
            return 1;
        }

        return days+1;
    }

    loadTimeline();
    function loadTimeline(argument) {
        $('#timeline').html('');
        $.ajax({
            url: "{{ url('pms/timeline/'.$project->id) }}",
            type: 'GET',
            data: {},
        })
        .done(function(response) {
            $('#timeline').html(response);
        });
    }

    $('#gantt_chart').bind("contextmenu", function(e) {
        e.preventDefault();
    });

    $('#gantt_chart').click(function(event) {
        $('#contextMenu').remove();
    });

    var gantt_url = "{{ url('pms/gantt-chart-data/'.$project->id)}}";
    gantt.config.columns = [ {
        name: "text",
        label: "Tasks",
        width: "*",
        tree: true,
        template: function(task){
            return task.serial+': '+task.text;
        }
    },{
        name: "weightage",
        label: "%",
        width: "30",
        align: "right"
    }, {
        name: "start",
        label: "Start",
        width: "80",
        align: "center"
    }, {
        name: "duration",
        label: "Days",
        width: "45",
        align: "right",
        template: function(task){
            return parseInt(parseInt(task.duration)-parseInt(task.holidays));
        }
    }];


    gantt.plugins({ 
        tooltip: true 
    }); 

    gantt.templates.leftside_text = function(start, end, task){
        if(task.id.split(':')[0] != "T"){
            return "<h5 class='mt-1'><strong>"+(task.serial)+"</strong></h5>";
        }
    };
    gantt.templates.task_text = function(start, end, task){
        if(task.id.split(':')[0] == "T"){
            return '<table style="height: 100% !important;width: 100% !important;margin-left: 0px !important;margin-right: 0px !important;">'+
                        '<tr>'+
                            '<td style="float:left !important;clear:right !important;width: 100% !important;background: '+(getColor(task.condition)['background'])+' !important;color: '+(getColor(task.condition)['color'])+' !important;height: 100% !important" class="text-center">'+(task.serial)+'</td>'+
                        '</tr>'+
                    '</table>';
        }

        var array = ['done', 'delay', 'ongoing', 'upcoming'];
        var this_task = gantt.getTask(task.id);
        var div = '<table style="height: 100% !important;width: 100% !important;margin-left: 0px !important;margin-right: 0px !important;"><tr>';
        $.each(array, function(index, val) {
            if(this_task.conditions[val] > 0){
                div += ('<td style="float:left !important;clear:right !important;width: '+(this_task.conditions[val])+'% !important;background: '+(getColor(val)['background'])+' !important;color: '+(getColor(val)['color'])+' !important;height: 100% !important" class="text-center">'+(parseFloat(this_task.conditions[val]).toFixed(2))+'%</td>');
            }
        });
        div += '</tr></table>';

        return div;
    };

    function ucwords (str) {
        return (str + '').replace(/^([a-z])|\s+([a-z])/g, function ($1) {
            return $1.toUpperCase();
        });
    }

    function getColor(value){
        var colors = [];
        colors['background'] = '#38c172';
        colors['color'] = 'white';
        
        if(value == "upcoming"){
            colors['background'] = '#3490dc';
        }

        if(value == "ongoing"){
            colors['background'] = '#ffed4a';
            colors['color'] = 'black';
        }

        if(value == "delay"){
            colors['background'] = '#e3342f';
        }
            
        return colors;
    }

    gantt.templates.tooltip_text = function(start,end,task){
        var tooltip = "<h5 class='text-dark'>"+task.type+": <strong>"+task.text+"</strong></h5>Timeline: <strong>" + task.start + "</strong> to <strong>" + task.end + "</strong><br>Duration: <strong>" + (parseInt(parseInt(task.duration)-parseInt(task.holidays))) + " days</strong><br>Weightage: <strong>"+task.weightage+"%</strong><br>Progress: <strong>"+Math.round((task.progress*100))+"%</strong><br>";

        $.each(task.conditions, function(index, val) {
            if(val > 0){
                tooltip += index.toLowerCase().replace(/\b[a-z]/g, function(letter) {
                    return letter.toUpperCase();
                })+": <strong>"+val+"%</strong><br>";
            }
        });

        tooltip += (task.user != "" ? "Assigned to: <strong>"+task.user+"</strong>" : "");
        tooltip += (task.status != "" ? "<br>Status: <strong>"+task.status+"</strong>" : "");

        return tooltip;
    };

    gantt.attachEvent("onContextMenu", function (id, line, event) {
        $('#contextMenu').remove();  

        if(id != undefined && id.split(':')[0] == "T"){
            var task = gantt.getTask(id);
            console.log(task);
            var task_id = task.id.split(':')[1];
            let body = document.querySelector('body');
            body.style = 'position: relative;';

            let mousex = event.clientX;
            let mousey = event.clientY;
            
            let mouseEvent = window.event;
            if(mouseEvent.which === 3){
                var position = { x:mousex, y:mousey  };
                let menu = document.createElement('div')
                menu.id = 'contextMenu';
                menu.style = `position: absolute; left: ${position.x}px; top: ${position.y}px; z-index: 1000000; width: 155px; background: #E5E5E5; border-radious: 5px;`

                let menuItemEdit = document.createElement('div')
                menuItemEdit.className = 'item cMEdit p-2'
                menuItemEdit.innerHTML = '<i class="las la-edit" style="font-size: 16px;"></i>Edit'
                menuItemEdit.onclick = function () {
                    showForm('{{ url('pms/task')}}/'+(task_id), 'la la-edit', 'Edit Task');
                };
                
                let menuItemRequisition = document.createElement('div')
                menuItemRequisition.className = 'item cMRequisition p-2'
                menuItemRequisition.innerHTML = '<i class="las la-shopping-cart" style="font-size: 16px;"></i>Requisition'
                menuItemRequisition.onclick = function () {
                    window.open("{{ url('pms/requisition/requisition/create') }}?task-id="+(task_id), "_blank");
                };


                let menuItemTaskChangeRequest = document.createElement('div')
                menuItemTaskChangeRequest.className = 'item cMTaskChangeRequest p-2'
                menuItemTaskChangeRequest.innerHTML = '<i class="las la-tasks" style="font-size: 16px;"></i> Change Request'
                menuItemTaskChangeRequest.onclick = function () {
                    showForm("{{ url('pms/modal-show-task-change-request') }}/"+(task_id), 'las la-exchange-alt', 'Request for Changes');
                };

                let menuItemTaskChangeLogs = document.createElement('div')
                menuItemTaskChangeLogs.className = 'item cMTaskChangeLogs p-2'
                menuItemTaskChangeLogs.innerHTML = '<i class="las la-clipboard-list" style="font-size: 16px;"></i> Change Logs'
                menuItemTaskChangeLogs.onclick = function () {
                    showForm('{{ url('pms/task-change-requests') }}/'+(task_id), 'las la-file-alt', 'Change Logs', 'col-md-12');
                };

                let menuItemDelete = document.createElement('div')
                    menuItemDelete.className = 'item cMDelete p-2'
                    menuItemDelete.innerHTML = '<i class="las la-trash" style="font-size: 16px;"></i>Delete'
                    menuItemDelete.onclick = function (){
                        deleteRow('{{ url('pms/task') }}/'+(task_id));
                    };

                let menuItemTaskRedo = document.createElement('div')
                menuItemTaskRedo.className = 'item cMTaskRedo p-2'
                menuItemTaskRedo.innerHTML = '<i class="las la-redo" style="font-size: 16px;"></i> Redo'
                menuItemTaskRedo.onclick = function (){
                    showForm('{{url('pms/modal-show-task-redo')}}/'+(task_id), 'las la-refresh', 'Task for Redo');
                };

                let menuItemSubTask = document.createElement('div')
                menuItemSubTask.className = 'item cMSubtask p-2'
                menuItemSubTask.innerHTML = '<i class="las la-list" style="font-size: 16px;"></i> SubTask'
                menuItemSubTask.onclick = function (){
                    window.open('{{ url('pms/sub-tasks/') }}/'+(task_id), "_blank");
                };

                let taskPermission = {{(auth()->user()->hasAllPermissions('project-task-change-request-logs','project-task-change-request-action') || auth()->user()->hasRole('Super Admin') ? 1 : 0)}};

                let requisitionPermission = {{(auth()->user()->hasAllPermissions('requisition-list','requisition-create') || auth()->user()->hasRole('Super Admin') ? 1 : 0)}};

                let requisitionLogsView = {{(auth()->user()->hasAllPermissions('project-task-change-request-list') || auth()->user()->hasRole('Super Admin') ? 1 : 0)}};

                let taskEditPermission = {{(auth()->user()->hasAllPermissions('task-manage-store','task-manage-delete') || auth()->user()->hasRole('Super Admin') ? 1 : 0)}};

                let subTaskPermission = {{(auth()->user()->hasPermissionTo('sub-tasks') || auth()->user()->hasRole('Super Admin') ? 1 : 0)}};

                let taskRedoPermission = {{(auth()->user()->hasPermissionTo('project-task-redo-action') || auth()->user()->hasRole('Super Admin') ? 1 : 0)}};

                if(taskEditPermission && task.status != "Done"){
                    menu.appendChild(menuItemEdit)
                    menu.appendChild(menuItemDelete)
                }

                if(task.status != "Done"){
                    if(requisitionPermission){
                       menu.appendChild(menuItemRequisition)
                    }
                    
                    if(taskPermission){
                       menu.appendChild(menuItemTaskChangeRequest)
                    }
                }

                if(task.status == "Done"){
                    if(taskRedoPermission){
                        menu.appendChild(menuItemTaskRedo)
                    }
                    if(subTaskPermission){
                        menu.appendChild(menuItemSubTask)
                    }
                }

                if(requisitionLogsView){
                   menu.appendChild(menuItemTaskChangeLogs)
                }

                body.appendChild(menu);
            }else{
                $('#contextMenu').remove();
            }
        }else{
            $('#contextMenu').remove();
            return false;
        }   
    });

    gantt.attachEvent("onTaskDblClick", function(id,e){
        $('#contextMenu').remove();
        showForm(("{{ url('pms/gantt-chart-details')}}/"+id.split(':')[0]+"/"+id.split(':')[1]), 'la la-tasks', ((id.split(':')[0] == "P" ? "Phase" : (id.split(':')[0] == "M" ? "Milestone" : (id.split(':')[0] == "T" ? "Task" : '')))));
    });

    let moveDragPermission = {{(auth()->user()->hasRole('PMO') || auth()->user()->hasRole('PM') || auth()->user()->hasRole('Super Admin') ? 1 : 0)}};

    gantt.attachEvent("onBeforeTaskDrag", function(id, mode, e){
        $('#contextMenu').remove();

        if(id.split(':')[0] == "T" && moveDragPermission){
            var task = gantt.getTask(id);
            if(task.status != "Done"){
                return true;
            }

            toastr.error('Completed Task can not be rescheduled.');
        }
        return false;
    });

    gantt.attachEvent("onAfterTaskDrag", function(id, mode, e){
        $('#contextMenu').remove();

        if(id.split(':')[0] == "T" && moveDragPermission){
            var task = gantt.getTask(id);
            if(task.status != "Done"){
                var start_date = new Date(task.start_date);
                var end_date = new Date(task.end_date);
                start_date = start_date.toLocaleDateString("en-BD");
                end_date = end_date.toLocaleDateString("en-BD");

                $.ajax({
                    url: "{{ url('pms/my-project/'.$project->id.'/gantt-chart-update-messages') }}",
                    type: 'POST',
                    dataType: 'json',
                    data: {
                        _token: "{{ csrf_token() }}",
                        id: id,
                        start_date: start_date,
                        end_date: end_date,
                    },
                })
                .done(function(response) {
                    console.log(response);
                    if(response.success){
                        var message = document.createElement("div");
                        message.innerHTML = response.message;
                        swal({
                            title: "{{__('Are you sure ?')}}",
                            content: message,
                            icon: "warning",
                            dangerMode: true,
                            buttons: {
                                confirm: {
                                    text: "Proceed",
                                    value: true,
                                    visible: true,
                                    closeModal: true,
                                    className: 'bg-success'
                                },
                                ignore: {
                                    text: "Ignore",
                                    value: false,
                                    visible: true,
                                    closeModal: true,
                                    className: 'bg-danger'
                                },
                            },
                        }).then((value) => {
                            if(value){
                                $.ajax({
                                    url: "{{ url('pms/my-project/'.$project->id.'/gantt-chart-updates') }}",
                                    type: 'POST',
                                    dataType: 'json',
                                    data: {
                                        _token: "{{ csrf_token() }}",
                                        id: id,
                                        start_date: start_date,
                                        end_date: end_date,
                                    },
                                })
                                .done(function(response) {
                                    if(response.success){
                                        toastr.success(response.message);
                                    }else{
                                        toastr.error(response.message);
                                    }

                                    reloadGanttChart();
                                });
                            }else{
                                toastr.warning('Task rescheduling request has been ignored.');
                                reloadGanttChart();
                            }
                        });
                    }else{
                        toastr.error(response.message);
                        reloadGanttChart();
                    }
                });
            }
        }

        return false;
    });

    gantt.config.order_branch = true;

    gantt.attachEvent("onBeforeRowDragEnd", function(id, parent){
        $('#contextMenu').remove();

        var task = gantt.getTask(id);
        if(task.parent != parent){
            $.ajax({
                url: "{{ url('pms/my-project/'.$project->id.'/move') }}",
                type: 'POST',
                dataType: 'json',
                data: {
                    _token: "{{ csrf_token() }}",
                    type: id.split(':')[0],
                    id: id.split(':')[1],
                    parent_type: task.parent.split(':')[0],
                    parent_id: task.parent.split(':')[1]
                },
            })
            .done(function(response) {
                reloadGanttChart();
            });
        }
    });

    gantt.attachEvent("onLinkDblClick", function(id,e){
        $('#contextMenu').remove();

        var link = gantt.getLink(id);
        var parent = gantt.getTask(link.source);
        var child = gantt.getTask(link.target);

        $.dialog({
            title: 'Dependency '+parent.serial+":"+child.serial,
            content: 'url:{{ url('pms/my-project/'.$project->id.'/dependency') }}?parent='+parent.id+"&child="+child.id,
            animation: 'scale',
            columnClass: 'medium',
            closeAnimation: 'scale',
            backgroundDismiss: true,
        });
    });

    gantt.config.grid_width = 400;

    var gantt_type = "{{ request()->has('monthly') }}";
    if(gantt_type == 1){
        gantt.config.scale_unit = "month";
        gantt.config.date_scale = "%M %y";
    }

    var gantt_type = "{{ request()->has('weekly') }}";
    if(gantt_type == 1){
        gantt.config.scale_unit = "week";
        gantt.config.date_scale = "Week - %w";
    }

    gantt.templates.scale_cell_class = function(date){
        var monthly = "{{ request()->has('monthly') }}";
        var weekly = "{{ request()->has('weekly') }}";
        var daily = (monthly == 0 && weekly == 0 ? 1 : 0);
        if(daily == 1){
            if(date.getDate() == new Date().getDate()){
                return "bg-green";
            }
        }else if(monthly == 1){
            if(date.getMonth() == new Date().getMonth() && date.getFullYear() == new Date().getFullYear()){
                return "bg-green";
            }
        }
    };

    gantt.attachEvent("onDataRender", function(){
        saveScrollState();
    });

    gantt.config.round_dnd_dates = false;
    gantt.i18n.setLocale("bd");
    gantt.init("gantt_chart");
    gantt.load(gantt_url);

    $('body').addClass('sidebar-main');

    function ganttExport(type) {
        $('#contextMenu').remove();

        gantt.exportToPDF({
            name: "{{ $project->name }}."+type,
            header: "<h1>{{ $project->name }}</h1>",
            locale: "en",
            start: "{{ date('d-m-Y', strtotime($project->start_date)) }}",
            end: "{{ date('d-m-Y', strtotime($project->end_date)) }}",
            raw: true
        });
    }

    function deleteRow(item){
        swal({
            title: "{{__('Are you sure?')}}",
            text: "Once you delete a task, all the actions of the task will be deleted!",
            icon: "warning",
            dangerMode: true,
            buttons: {
                cancel: true,
                confirm: {
                    text: "Confirm",
                    value: true,
                    visible: true,
                    closeModal: true
                },
            },
        }).then((value) => {
            if(value){
                $.ajax({
                    type: 'delete',
                    url: item,
                    success:function (data){
                        notify(data, 'success')
                        
                        reloadGanttChart();
                    },
                    complete:function (xml){
                        if(!xml.status === 200){
                            notify('Error', 'error')
                        }

                        reloadGanttChart();
                    }
                });
                $('#contextMenu').remove();

                reloadGanttChart();
            }
        })
    }

    function reloadGanttChart() {
        gantt.load(gantt_url);
        saveScrollState();

        getConditions();
    }

    function saveScrollState(){
        var sPos = gantt.getScrollState();
        setTimeout(function(argument) {
            gantt.scrollTo(sPos.x,sPos.y);
        }, 1000);
    }

    getConditions();
    function getConditions() {
        $.ajax({
            url: "{{ url('pms/project-conditions/'.$project->id) }}",
            type: 'GET',
            dataType: 'json',
            data: {},
        })
        .done(function(response) {
            var conditions = '';
            $.each(response, function(key, value) {
                conditions +=   '<div class="col-md-3 pr-0">'+
                                    '<a class="btn btn-default btn-block btn-xs" style="background: '+getColor(key)['background']+' !important;border: 1px solid '+getColor(key)['background']+' !important;color: '+getColor(key)['color']+' !important">'+ucwords(key)+' ('+value+'%)'+
                                    '</a>'+
                                '</div>';
            });

            $('.project-conditions').html(conditions);
        });
    }
</script>
@include('my_project.backend.pages.tools.task-list-js') 
@endsection
