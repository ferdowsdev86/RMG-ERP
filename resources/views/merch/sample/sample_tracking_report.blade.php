@extends('merch.layout')
@section('title', 'Sample Dashboard')
@section('main-content')
<div class="main-content">
    <div class="main-content-inner">
        <div class="">
            <div class="breadcrumbs ace-save-state" id="breadcrumbs">
                <ul class="breadcrumb">
                    <li>
                        <i class="ace-icon fa fa-home home-icon"></i>
                        <a href="#">Sample</a>
                    </li>

                    <li class="active">Sample Tracking Report</li>
                </ul><!-- /.breadcrumb -->
            </div>

            <div class="panel panel-success h-min-400">
                <div class="panel-body pl-0 pr-0">
                {{-- @can('finance-dashboard') --}}
                    <sample-tracking-report :attributes="{{ json_encode($data) }}"></sample-tracking-report>
                {{-- @endcan --}}
                </div>
            </div>
        </div>
    </div>
</div>
@endsection