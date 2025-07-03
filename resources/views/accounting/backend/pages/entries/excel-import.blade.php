@extends('accounting.backend.layouts.master-layout')
@section('title', config('app.name', 'laravel'))
@section('page-css')
<style type="text/css">
    .col-form-label{
        font-size: 14px;
        font-weight: 600;
    }
    .show-print{display: none;}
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
                <li><a href="#">PMS</a></li>
                <li class="active">Accounts</li>
                <li class="top-nav-btn"></li>
            </ul>
        </div>

        <div class="page-content">
            <div class="panel panel-info mt-2 p-3">
                <form action="{{ url('accounting/custom-excel-upload') }}" method="POST" enctype="multipart/form-data">@csrf
                    <input type="file" name="file" required>
                    <button type="submit">Upload</button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
