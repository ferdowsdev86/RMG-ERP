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
                     @include('my_project.backend.layouts.options', [
                        'project' => $project,
                        'btn' => 'sm'
                    ])
                    <a href="{{ route('my_project.grid') }}" class="btn btn-sm btn-primary text-white" data-toggle="tooltip" title="Project Dashboard"> <i class="las la-border-all"></i>{{ __('Dashboard') }}</a>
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
<script>
    function closePhase(element) {
        swal({
            title: "{{__('Are you sure?')}}",
            text: 'Once you close a phase, all the actions of the phase will be closed!',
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
                    url: "{{ url('pms/my-project') }}/"+element.attr('data-phase-id')+"/phase-close",
                    type: "POST",
                    data: {_token: "{{ csrf_token() }}"},
                    dataType: "json",
                    success:function (response){
                        $('.btn-close-'+element.attr('data-phase-id')).hide();
                        $('.btn-open-'+element.attr('data-phase-id')).show();
                        notify(response.message, (response.success ? 'success' : 'error'));
                    }
                });
            }
        }); 
    }

    function openPhase(element) {
        swal({
            title: "{{__('Are you sure?')}}",
            text: 'Once you open a phase, all the actions of the project will be opened!',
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
                    url: "{{ url('pms/my-project') }}/"+element.attr('data-phase-id')+"/phase-open",
                    type: "POST",
                    data: {_token: "{{ csrf_token() }}"},
                    dataType: "json",
                    success:function (response){
                        $('.btn-open-'+element.attr('data-phase-id')).hide();
                        $('.btn-close-'+element.attr('data-phase-id')).show();
                        notify(response.message, (response.success ? 'success' : 'error'));
                    }
                });
            }
        }); 
    }
</script>
@endsection
