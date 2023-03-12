@extends('my_project.backend.layouts.master-layout')
@section('title', config('app.name', 'laravel'). ' | '.$title)
@section('main-content')
@section('page-css')
<style>
    .swal-button--confirm {
    background-color: #0db5c8;
}

ul.riskContainer {
    overflow: hidden;
    list-style: none;
}

ul.riskContainer li {
    margin: 15px !important;
    margin-left: 0px !important;
    margin-right: 0px !important;
}

ul.riskContainer li div {
    overflow: hidden;
}

ul.phaseContainer {
    overflow: hidden;
    list-style: none;
}

ul.phaseContainer li {
    margin: 15px !important;
    margin-left: 0px !important;
    margin-right: 0px !important;
}

ul.phaseContainer li div {
    overflow: hidden;
}

.scopeName {
    position: absolute;
    width: 91%;
    height: 31px !important;
}

.phaseName {
    position: absolute;
    width: 91%;
    height: 31px !important;
}

.riskRemoveBtn {
    position: relative;
    float: right;
    right: 0;
    top: 0px;
    opacity: .3;
    border-radius: 10px !important;
}

.riskRemoveBtn:hover {
    opacity: 1;
}

.phaseRemoveBtn {
    position: relative;
    float: right;
    right: 0;
    top: 0px;
    opacity: .3;
    border-radius: 10px !important;
}

.phaseRemoveBtn:hover {
    opacity: 1;
}

input[type=number]::-webkit-inner-spin-button,
input[type=number]::-webkit-outer-spin-button {
    -webkit-appearance: none;
    -moz-appearance: none;
    appearance: none;
}

.responsive-department .select2-container .select2-selection--single {
    display: none !important;
}

.btn-circle {
    width: 30px;
    height: 30px;
    text-align: center;
    padding: 6px 0;
    font-size: 12px;
    line-height: 1.428571429;
    border-radius: 18px;
}

.btn-default {
    color: #333;
    background-color: #fff;
    border-color: #ccc;
}

.select2-container {
    width: 100% !important;
}
</style>
@endsection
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
                    <a href="{{route('my_project.project-type.index')}}" class="btn btn-sm btn-primary text-white"
                    data-toggle="tooltip" title="Project Type" id="addProjectObjectiveBtn"> <i
                    class="las la-angle-left"></i>Project Type</a>
                </li>
            </ul><!-- /.breadcrumb -->
        </div>

        <div class="page-content">
            <div class="row">
                <div class="col-md-10 offset-md-1">
                    <div class="card">
                        <div class="card-header">
                            <h4 class="text-white">Project Type</h4>
                        </div>
                        <div class="card-body">

                            {!! Form::open(array('route' => ['my_project.project-type.update',$projectType->id],'id'=>'projectTypeFormEdit','class'=>'form-horizontal','method'=>'PUT','role'=>'form')) !!}

                            <div class="modal-body">
                                <div class="form-group row">
                                    <label for="type" class="control-label col-md-12"><strong>Type Name</strong> <strong
                                        class="text-danger">*</strong></label>
                                    <div class="col-md-12">
                                        {!! Form::text('type' ,old('type',$projectType->type),[ 'required'=>true,'class'=>'form-control rounded']) !!}
                                    </div>
                                </div>

                                <div class="form-group row">
                                    <div class="col-md-6">
                                        <div class="row">
                                            <div class="col-md-12 mb-3 pr-4">
                                                <div class="card card-success">
                                                    <div class="card-header bg-success">
                                                        <h5 class="text-white mb-0"><i class="las la-project-diagram"></i>&nbsp;Phases</h5>
                                                    </div>
                                                    <div class="card-body" style="border: 1px solid #35C330">
                                                        <ul class="phaseContainer pl-0">
                                                            @if(isset(json_decode($projectType->phases, true)[0]))
                                                            @foreach(json_decode($projectType->phases, true) as $phase)
                                                            <li>
                                                                <div>
                                                                    <input type="text" name="phases[]"
                                                                        class="form-control phaseName new" placeholder="Phases"
                                                                        data-input="recommended" value="{{ $phase }}" />
                                                                    <button type="button"
                                                                        class="btn btn-danger btn-sm phaseRemoveBtn rounded" onclick="$(this).parent().parent().remove()"><i
                                                                            class="las la-times"></i></button>
                                                                </div>
                                                            </li>
                                                            @endforeach
                                                            @endif
                                                        </ul>
                                                        <button type="button" class="btn btn-info btn-sm mb-3 float-right"
                                                            title="Add New Phase" id="phaseAddBtn"><i class="las la-plus"></i>Add Phase</button>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="row">
                                            <div class="col-md-12 mb-3 pr-4">
                                                <div class="card card-danger">
                                                    <div class="card-header bg-danger">
                                                        <h5 class="text-white mb-0"><i class="las la-exclamation-triangle"></i>&nbsp;Risks</h5>
                                                    </div>
                                                    <div class="card-body" style="border: 1px solid #F16260">
                                                        <ul class="riskContainer pl-0">
                                                            @if(isset(json_decode($projectType->risks, true)[0]))
                                                            @foreach(json_decode($projectType->risks, true) as $risk)
                                                            <li>
                                                                <div>
                                                                    <input type="text" name="risks[]"
                                                                        class="form-control scopeName new" placeholder="Risks"
                                                                        data-input="recommended" value="{{ $risk }}" />
                                                                    <button type="button"
                                                                        class="btn btn-danger btn-sm riskRemoveBtn rounded" onclick="$(this).parent().parent().remove()"><i class="las la-times"></i></button>
                                                                </div>
                                                            </li>
                                                            @endforeach
                                                            @endif
                                                        </ul>
                                                        <button type="button" class="btn btn-info btn-sm mb-3 float-right" title="Add New Risk" id="scopeAddBtn"><i class="las la-plus"></i>Add Risk</button>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                            </div>
                            <div class="modal-footer">
                                <button type="submit" class="btn btn-sm btn-primary text-white rounded"
                                id="proejctTypeFormSubmit">{{ __('Update Project Type') }}</button>
                            </div>
                            {!! Form::close(); !!}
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
"use script";
const scopeAddBtn = document.querySelector('#scopeAddBtn');
const phaseAddBtn = document.querySelector('#phaseAddBtn');

scopeAddBtn.onclick = () => {
    $(".riskContainer").append('<li>\n' +
        '<div>\n' +
        '<input type="text" name="risks[]" class="form-control scopeName new" placeholder="Risk" data-input="recommended"/>\n' +
        '<button type="button" class="btn btn-danger btn-sm riskRemoveBtn rounded"><i class="las la-times"></i></button>\n' +
        '</div>\n' +
        '</li>');
    $('.riskContainer li:last-child').find('input').get(0).focus();
    removeRisk();
}

const removeRisk = () => {
    let riskRemoveBtn = document.querySelectorAll(".riskRemoveBtn");
    Array.from(riskRemoveBtn).map(item => {
        item.addEventListener("click", (e) => {
            e.preventDefault()
            item.parentElement.parentElement.remove()
        })
    })
}

phaseAddBtn.onclick = () => {
    $(".phaseContainer").append('<li>\n' +
        '<div>\n' +
        '<input type="text" name="phases[]" class="form-control phaseName new" placeholder="Phase" data-input="recommended"/>\n' +
        '<button type="button" class="btn btn-danger btn-sm phaseRemoveBtn rounded"><i class="las la-times"></i></button>\n' +
        '</div>\n' +
        '</li>');
    $('.phaseContainer li:last-child').find('input').get(0).focus();
    removePhase();
}

const removePhase = () => {
    let phaseRemoveBtn = document.querySelectorAll(".phaseRemoveBtn");
    Array.from(phaseRemoveBtn).map(item => {
        item.addEventListener("click", (e) => {
            e.preventDefault()
            item.parentElement.parentElement.remove()
        })
    })
}
</script>

@endsection