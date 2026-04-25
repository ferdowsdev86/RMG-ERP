@extends('merch.layout')
@section('title', 'Sample Dashboard')
@section('main-content')
<div class="main-content">
    <div class="main-content-inner">
        <div class="col-sm-12">
            <div class="breadcrumbs ace-save-state" id="breadcrumbs">
                <ul class="breadcrumb">
                    <li>
                        <i class="ace-icon fa fa-home home-icon"></i>
                        <a href="{{ url('merch/sample/dashboard') }}">Sample</a>
                    </li>
                    <li class="active">Dashboard</li>
                </ul>
            </div>

            <div class="panel panel-success h-min-400">
                <div class="panel-body">
                    <sample-production-dashboard></sample-production-dashboard>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
