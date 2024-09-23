@extends('commercial.layout')
@section('title', 'Commercial Dashboard')
@section('main-content')
<div class="main-content">
    <div class="main-content-inner">
        <div class="col-sm-12">
            <div class="breadcrumbs ace-save-state" id="breadcrumbs">
                <ul class="breadcrumb">
                    <li>
                        <i class="ace-icon fa fa-home home-icon"></i>
                        <a href="#">Commercial</a>
                    </li>

                    <li class="active">Dashboard</li>
                </ul><!-- /.breadcrumb -->

            </div>

            <div class="panel panel-success h-min-400">
                <div class="panel-body">
                        <commercial-dashboard />
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
