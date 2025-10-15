@extends('accounting.backend.layouts.master-layout')
@section('title', config('app.name', 'laravel'). ' | Service Bill Audited ')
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
                <li class="active">Audited TAX/ VAT</li>
            </ul>
        </div>
        <service-bill-audited :attrs='@json($data)'></service-bill-audited>
    </div>
</div>
@endsection