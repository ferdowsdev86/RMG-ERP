@extends('my_project.backend.layouts.master-layout')
@section('title', config('app.name', 'laravel'). ' | '.$title)
@section('page-css')
<style type="text/css">
    .deliverableView {
        overflow-x: scroll;
    }

    .projectTable,
    .projectTable-tbody,
    .projectTable-tr {
        display: table;
        width: 2000px;
        table-layout: fixed;
    }

    .projectTable-thead {
        width: calc(2000px)
    }

    .project-sub-Table,
    .project-sub-Table-tbody,
    .project-sub-Table-tr {
        display: table;
        width: 1640px;
        table-layout: fixed;
    }

    .project-task-Table,
    .project-task-Table-tbody,
    .project-task-Table-tr {
        display: table;
        width: 1100px;
        table-layout: fixed;
    }

    td,
    th {
        border-left: 1px solid #c1d7e3;
    }

    td:first-child,
    th:first-child {
        border-left: none;
    }

    #contextMenu .item {
        cursor: pointer;
        transition: 1s;
    }

    #contextMenu .item:hover {
        background: #fff5f4;
        transition: 1s;
    }

    .panel-body {
        max-height: 85vh;
        padding: 10px;
    }

    tbody {
        border: none;
    }
    .budget{
        text-align:right !important;
    }

    .task-table{
        vertical-align: top !important;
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

                @can('project-manage-file-manage')
                <a href="{{ url('pms/project-import/'.$project->id.'/export') }}"
                    class="btn btn-sm btn-primary text-white" data-toggle="tooltip" title="Download Excel"> <i
                    class="las la-border-all">{{ __('Download Excel') }}</i></a>
                    @endcan
                    <a href="{{ route('my_project.status', $project->id) }}" class="btn btn-sm btn-primary text-white"
                        data-toggle="tooltip" title="Project Grid View"> <i class="las la-undo">{{ __('Back') }}</i></a>
                    </li>
                </ul>

            </div>

            <div class="page-content">
                <span class="d-none holidays">{{ implode(',', projectHolidays($project)) }}</span>
                <div class="">
                    <div class="panel panel-info deliverableView">
                        <div class="panel-body">
                            <table class="table projectTable" border="0" cellpadding="0" cellspacing="0">
                                <thead class="projectTable-thead">
                                    <tr>
                                        <th width="60px">SL.</th>
                                        <th width="200px">Phase</th>
                                        <th width="100px">Weight(%)</th>
                                        <th width="240px">Milestone</th>
                                        <th width="100px">Weight(%)</th>
                                        <th width="200px">Lead Department</th>
                                        <th width="200px">Task Details</th>
                                        <th width="100px">Weight(%)</th>
                                        <th width="200px">Responsible User</th>
                                        <th width="60px">Hour</th>
                                        <th width="100px">Start Date</th>
                                        <th width="100px">End Date</th>
                                        <th width="200px">Remarks</th>
                                        {{--@can('project-manage')--}}
                                        <th width="140px">Action</th>
                                        {{--@endcan--}}
                                    </tr>
                                </thead>
                                <tbody id="mainViewContent" data-action="{{ route('my_project.detail', $project->id) }}"
                                    class="projectTable-tbody">

                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
@section('page-script')
    @include('my_project.backend.pages.tools.task-list-js', [
        'project' => $project
    ])
@endsection