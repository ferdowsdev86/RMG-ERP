@extends('my_project.backend.layouts.master-layout')
@section('title', config('app.name', 'laravel'). ' | '.$title)
@section('page-css')
<link rel="stylesheet" href="{{ asset('plugins/plugin/percircle/percircle.css') }}">
<style type="text/css">
.col-form-label {
    font-size: 14px;
    font-weight: 600;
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
                <li class="active"><a href="{{  route('pms.dashboard') }}">PMD</a></li>
                <li class="active">{{__($title)}}</li>

                <li class="top-nav-btn">
                    @include('my_project.backend.layouts.options', [
                        'project' => $project,
                        'btn' => 'sm'
                    ])
                </li>
            </ul>
        </div>

        <div class="page-content">
            <div class="panel panel-info mt-2 p-3">
                @include('yajra.datatable')
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="modal" aria-labelledby="modalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content modal-lg">
            <div class="modal-header">
                <h5 class="modal-title"></h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"
                    onclick="closeModal($(this))">X</button>
            </div>
            <div class="modal-body">
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal"
                    onclick="closeModal($(this))">Close</button>
            </div>
        </div>
    </div>
</div>
@endsection

@section('page-script')
@include('yajra.js')
<script>
function openModal(link) {
    var modal = $('#modal');
    modal.modal('show');
    modal.find('.modal-title').html('Update Task Information');
    modal.find('.modal-body').html('<h3 class="text-center">Please wait...</h3>');
    $.ajax({
            url: link,
            type: 'GET',
            data: {},
        })
        .done(function(response) {
            modal.find('.modal-body').html(response);
        });
}

function closeModal(element) {
    element.parent().parent().parent().parent().modal('hide');
}
</script>
@endsection