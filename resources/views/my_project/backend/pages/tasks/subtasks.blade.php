@extends('my_project.backend.layouts.master-layout')
@section('title', config('app.name', 'laravel'). ' | '.$title)
@section('page-css')
    <style type="text/css">
        .deliverableView{
            overflow-x: scroll;
        }
        .projectTable, .projectTable-tbody, .projectTable-tr {
            display:table;
            width: 2000px;
            table-layout:fixed;
        }
        .projectTable-thead {
            width: calc( 2000px)
        }
        .project-sub-Table, .project-sub-Table-tbody, .project-sub-Table-tr {
            display:table;
            width: 1640px;
            table-layout:fixed;
        }
        .project-task-Table, .project-task-Table-tbody, .project-task-Table-tr {
            display:table;
            width: 1100px;
            table-layout:fixed;
        }
        td, th {
            border-left: 1px solid #c1d7e3;
        }
        td:first-child, th:first-child{
            border-left: none;
        }
        #contextMenu .item {
            cursor: pointer;
            transition: 1s;
        }
        #contextMenu .item:hover{
            background: #fff5f4;
            transition: 1s;
        }
        .panel-body{
            max-height: 85vh;
            padding: 10px;
        }
        tbody {
            border: none;
        }
    </style>
    @include('yajra.css')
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
                        <a href="{{ url('pms/my-project/'.$task->subDeliverable->deliverable->project_id) }}" class="btn btn-sm btn-primary text-white" data-toggle="tooltip" title="Project Grid View"> <i class="las la-undo">{{ __('Back') }}</i></a>
                    </li>
                </ul>
            </div>

            <div class="page-content">
                <div class="col-md-12">
                    <div class="panel panel-info">
                        <div class="panel-body">
                            <table class="table table-bordered">
                                <thead>
                                    <tr class="text-center">
                                        <th>Project</th>
                                        <th>Phase</th>
                                        <th>Milstone</th>
                                        <th>Task</th>
                                        <th>Duration</th>
                                        <th>Assigned to</th>
                                        <th>Budget</th>
                                        <th>Status</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td>{{ isset($task->subDeliverable->deliverable->project->name)?$task->subDeliverable->deliverable->project->name:'' }}</td>
                                        <td>{{isset( $task->subDeliverable->deliverable->name)? $task->subDeliverable->deliverable->name:'' }}</td>
                                        <td>{{ isset($task->subDeliverable->name)?$task->subDeliverable->name:'' }}</td>
                                        <td>{{ $task->name }}</td>
                                        <td>
                                            <strong>{{ date('M jS, Y', strtotime($task->initiate_time_line)) }}</strong> to <strong>{{ date('M jS, Y', strtotime($task->end_time_line)) }}</strong>
                                        </td>
                                        <td>{{ isset($task->user->name)?$task->user->name:'' }}</td>
                                        <td class="text-right">{{ systemMoneyFormat($task->budget) }}</td>
                                        <td class="text-center">{{ ucwords($task->status) }}</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <div class="col-md-12">
                    <div class="panel panel-info">
                        <div class="panel-body">
                            <ul class="nav nav-tabs">
                              <li class="nav-item">
                                <a class="nav-link active" data-toggle="tab" href="#attachments">
                                    <h5 class="text-dark mb-0"><i class="las la-list"></i>&nbsp;&nbsp;SubTasks</h5>
                                </a>
                              </li>
                            </ul>

                            <div class="tab-content">
                              <div class="tab-pane active" id="attachments">
                                  <div class="row">
                                    <div class="col-md-12">
                                        <div class="panel panel-info p-3">
                                            @include('yajra.datatable')
                                        </div>
                                    </div>
                                </div>
                              </div>
                              
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
@section('page-script')
@include('yajra.js')
@include('my_project.backend.pages.tools.task-list-js')
@endsection
