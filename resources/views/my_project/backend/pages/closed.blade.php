@extends('my_project.backend.layouts.master-layout')
@section('title', config('app.name', 'laravel'). ' | '.$title)
@section('page-css')

<style type="text/css">
    .select2-container{
        width:  100% !important;
    }
    
    .la-big{
        font-size: 30px !important;
        padding: 0px !important;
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
                <li class="active">{{__($title)}} List</li>
                <li class="top-nav-btn">
                    <a href="{{ route('my_project.grid') }}" class="btn btn-sm btn-primary text-white" data-toggle="tooltip" title="Project Dashboard"> <i class="las la-border-all"></i>{{ __('Dashboard') }}</a>
                    @can('project-manage-create')
                    <a href="{{ url('/pms/my-project/create') }}" class="btn btn-sm btn-success text-white" data-toggle="tooltip" title="Add New Project"> <i class="las la-plus"></i>Add</a>
                    @endcan
                </li>
            </ul>
        </div>

        <div class="page-content">
            <div class="">
                <div class="panel panel-info mt-2 p-3">
                    @include('yajra.datatable')
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
@section('page-script')
@include('yajra.js')
<script type="text/javascript">
    function projectPreview(element) {
        $.ajax({
            url: element.attr('data-src'),
            type: 'get',
            data: '',
            success: function (response) {
               $('#projectPreviewModal').find('#tableData').html(response);
               $('#projectPreviewModal').find('.modal-title').html(`Project Details`);
               $('#projectPreviewModal').modal('show');
           }
       });
    }
</script>
@endsection
