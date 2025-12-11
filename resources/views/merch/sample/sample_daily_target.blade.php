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
                        <a href="#">Sample</a>
                    </li>

                    <li class="active">Daily Target</li>
                </ul><!-- /.breadcrumb -->
            </div>

            <div class="panel panel-success h-min-400">
                <div class="panel-body">
                {{-- @can('finance-dashboard') --}}
                    <sample-daily-target :attributes="{{ json_encode($data) }}"></sample-daily-target>
                {{-- @endcan --}}
                </div>
            </div>
        </div>
    </div>
</div>
@endsection