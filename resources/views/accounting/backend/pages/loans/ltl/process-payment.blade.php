@extends('accounting.backend.layouts.vue-layout')
@section('title', config('app.name', 'laravel'). ' | '.$title)
@section('page-css')
<style type="text/css">
    .col-form-label{
        font-size: 14px;
        font-weight: 600;
    }
    .height-80vh {
        height: 80vh;
    }
    .scroll-within-height {
        height: inherit; 
        width: inherit; 
        overflow-y: scroll;
    }
</style>

@endsection
@section('main-content')
<div class="main-content">
    <div class="main-content-inner">
        <div class="breadcrumbs ace-save-state" id="breadcrumbs" style="position: relative;">
            <ul class="breadcrumb">
                <li>
                    <i class="ace-icon fa fa-home home-icon"></i>
                    <a href="{{ route('pms.dashboard') }}">{{ __('Home') }}</a>
                </li>
                <li><a href="#">PMS</a></li>
                <li>Accounts</li>
                <li><a href="{{ route('accounting.ltl.index') }}">LTL</a></li>
                <li class="active">{{__($title)}}</li>
            </ul>
        </div>

        <div class="page-content">
            <div class="panel panel-info mt-2" style="padding: 25px;">
                <ltl-process-payment :attributes="{{ json_encode($attributes) }}"></ltl-process-payment>
            </div>
        </div>
    </div>
</div>

@endsection