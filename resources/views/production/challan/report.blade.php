@extends('production.layout')
@section('title', 'Challan Report')
@section('main-content')
    <div class="main-content">
        <div class="main-content-inner">
            <div class="breadcrumbs ace-save-state" id="breadcrumbs">
                <ul class="breadcrumb">
                    <li>
                        <i class="ace-icon fa fa-home home-icon"></i>
                        <a href="#">Production</a>
                    </li>
                    <li>
                        <a href="#">Challan</a>
                    </li>
                    <li class="active">Report</li>
                </ul><!-- /.breadcrumb -->
            </div>
            @include('inc/message')
            <challan-report :data="{{ json_encode($data) }}"/>
        </div>
    </div><!--main-content-->
@endsection
