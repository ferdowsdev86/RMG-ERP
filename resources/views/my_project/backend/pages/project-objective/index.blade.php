@extends('my_project.backend.layouts.master-layout')
@section('title', config('app.name', 'laravel'). ' | '.$title)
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
                <li class="active">{{ $title }} </li>
                <li class="top-nav-btn">
                    <a href="{{route('my_project.project-objective.create')}}" class="btn btn-sm btn-primary text-white" data-toggle="tooltip" title="Add New Project Objective"> <i class="las la-plus"></i>Add</a>
                </li>
            </ul><!-- /.breadcrumb -->
        </div>

        <div class="page-content">
            <div class="row">
                <div class="col-md-12">
                    <div class="card">
                        <div class="card-header">
                            <h4>Project Objective</h4>
                        </div>
                        <div class="card-body">
                            <table id="dataTable" class="table table-striped table-bordered table-head datatable-exportable" data-table-name="{{ $title }}" border="1">
                                <thead>
                                    <tr>
                                        <th>SL</th>
                                        <th>Name</th>
                                        {{-- <th>Phases</th> --}}
                                        <th>Status</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @if(isset($projectObjective[0]))
                                    @foreach($projectObjective as $key => $objective)
                                    <tr>
                                        <td>{{$key+1}}</td>
                                        <td>{{ ucfirst($objective->name) }}</td>
                                        {{-- <td>{{implode(', ', json_decode($objective->scopes, true))}}</td> --}}
                                        <td><a href="javascript:void(0);" class="btn btn-sm {{($objective->status==1)?'btn-success':'btn-danger'}}">{{($objective->status==1)?'Active':'Inactive'}}</a></td>
                                        <td>
                                            {!! Form::open(array('route' => ['my_project.project-objective.destroy',$objective->id],'method'=>'DELETE','id'=>"deleteForm$objective->id")) !!}
                                            <a href="{{route('my_project.project-objective.edit',$objective->id)}}" class="btn btn-success btn-sm "><i class="la la-pencil-square"></i> </a>

                                            <button type="button" class="btn btn-danger btn-sm" onclick='return deleteConfirm("deleteForm{{$objective->id}}")'><i class="la la-trash"></i></button>
                                            {!! Form::close() !!}
                                        </td>
                                    </tr>
                                    @endforeach
                                    @endif

                                </tbody>
                            </table>
                            <div class="row">
                                <div class="col-md-12">
                                    <div class="la-1x pull-right">
                                        @if(count($projectObjective)>0)
                                        <ul>
                                            {{$projectObjective->links()}}
                                        </ul>
                                        @endif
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

<script>

    function deleteConfirm(id){
        swal({
            title: "{{__('Are you sure?')}}",
            text: "You won't be able to revert this!",
            icon: "warning",
            dangerMode: true,
            buttons: {
                cancel: true,
                confirm: {
                    text: "Yes, delete it!",
                    value: true,
                    visible: true,
                    closeModal: true
                },
            },
        }).then((result) => {
            if (result) {
                $("#"+id).submit();
            }
        })
    }
</script>

<script>
    (function ($) {
        "use script";
        $('[data-toggle="tooltip"]').tooltip();
        const form = document.getElementById('permissionForm');
        const tableContainer = document.getElementById('dataTable').querySelector('tbody');

        const showAlert = (status, error) => {
            swal({
                icon: status,
                text: error,
                dangerMode: true,
                buttons: {
                    cancel: false,
                    confirm: {
                        text: "OK",
                        value: true,
                        visible: true,
                        closeModal: true
                    },
                },
            }).then((value) => {
                if(value)form.reset();
            });
        };

    })(jQuery)
</script>
@endsection