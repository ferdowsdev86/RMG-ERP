@extends('my_project.backend.layouts.master-layout')
@section('title', config('app.name', 'laravel'). ' | '.$title)
@section('main-content')
@section('page-css')
<style>
.swal-button--confirm {
    background-color: #0db5c8;
}

ul.inScopeContainer {
    overflow: hidden;
    list-style: none;
}

ul.inScopeContainer li {
    margin: 15px !important;
    margin-left: 0px !important;
    margin-right: 0px !important;
}

ul.inScopeContainer li div {
    overflow: hidden;
}

.scopeName {
    position: absolute;
    width: 96.5%;
    height: 33px !important;
}

.scopeRemoveBtn {
    position: relative;
    float: right;
    right: 0;
    top: 0px;
    /*opacity: .3;
    border-radius: 10px !important;*/
}

.scopeRemoveBtn:hover {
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
                    <a href="{{route('my_project.project-objective.index')}}" class="btn btn-sm btn-primary text-white"
                        data-toggle="tooltip" title="Project Objective" id="addProjectObjectiveBtn"> <i
                            class="las la-angle-left"></i>Project Objective</a>
                </li>
            </ul><!-- /.breadcrumb -->
        </div>

        <div class="page-content">
            <div class="row">
                <div class="col-md-8 offset-md-2">
                    <div class="card">
                        <div class="card-header">
                            <h4>Project Objective</h4>
                        </div>
                        <div class="card-body">

                            {!! Form::open(array('route' =>
                            ['my_project.project-objective.update',$projectObjective->id],'id'=>'projectTypeFormEdit','class'=>'form-horizontal','method'=>'PUT','role'=>'form'))
                            !!}

                            <div class="modal-body">
                                <div class="form-group row">
                                    <label for="name" class="control-label col-md-12">Objective Name <strong
                                            class="text-danger">*</strong></label>
                                    <div class="col-md-12">
                                        {!! Form::text('name' ,$projectObjective->name,['id'=>'name',
                                        'required'=>true,'class'=>'form-control rounded','placeholder'=>'Objective name..']) !!}
                                    </div>
                                </div>

                                {{-- <div class="form-group row">

                                    <div class="col-md-12 mb-3">
                                        <div class="d-flex flex-row justify-content-between">
                                            <label for="Scope">Phase<strong class="text-danger">*</strong></label>
                                        </div>
                                        <ul class="inScopeContainer pl-0">
                                            @if($projectObjective)
                                            @foreach(json_decode($projectObjective->scopes, true) as $value)
                                            <li>
                                                <div>

                                                    <input type="text" name="scopes[]"
                                                        class="form-control scopeName new" placeholder="Phase name.."
                                                        data-input="recommended" value="{{ $value }}" />
                                                    <button type="button"
                                                        class="btn btn-danger btn-sm scopeRemoveBtn rounded"><i
                                                            class="las la-times"></i></button>
                                                </div>
                                            </li>
                                            @endforeach
                                            @else
                                            <li>
                                                <div>
                                                    <input type="text" name="scopes[]"
                                                        class="form-control scopeName new" placeholder="Phase name.."
                                                        data-input="recommended" />
                                                    <button type="button"
                                                        class="btn btn-danger btn-sm scopeRemoveBtn rounded"><i
                                                            class="las la-times"></i></button>
                                                </div>
                                            </li>
                                            @endif
                                        </ul>
                                        <button type="button" class="btn btn-success btn-sm mb-3 float-right"
                                            title="Add New Phase" id="scopeAddBtn"><i class="las la-plus"></i>Add
                                            Phase</button>
                                    </div>
                                </div> --}}

                            </div>
                            <div class="modal-footer">
                                <button type="submit" class="btn btn-sm btn-primary text-white rounded"
                                    id="proejctTypeFormSubmit">{{ __('Update') }}</button>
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

scopeAddBtn.onclick = () => {
    $(".inScopeContainer").append('<li>\n' +
        '<div>\n' +
        '<input type="text" name="scopes[]" class="form-control scopeName new" placeholder="Phase name.." data-input="recommended"/>\n' +
        '<button type="button" class="btn btn-danger btn-sm scopeRemoveBtn rounded"><i class="las la-times"></i></button>\n' +
        '</div>\n' +
        '</li>');
    $('.inScopeContainer li:last-child').find('input').get(0).focus();
    removeScope();
}

const removeScope = () => {
    let scopeRemoveBtn = document.querySelectorAll(".scopeRemoveBtn");
    Array.from(scopeRemoveBtn).map(item => {
        item.addEventListener("click", (e) => {
            e.preventDefault()
            item.parentElement.parentElement.remove()
        })
    })
}
removeScope();
</script>

@endsection