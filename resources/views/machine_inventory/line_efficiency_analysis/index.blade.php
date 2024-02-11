@extends('machine_inventory.layout')
@section('title', 'Line Efficiency Analysis')
@section('main-content')
<div class="main-content">
    <div class="main-content-inner">
        <div class="breadcrumbs ace-save-state" id="breadcrumbs">
            <ul class="breadcrumb">
                <li>
                    <i class="ace-icon fa fa-home home-icon"></i>
                    <a href="#"> IE </a>
                </li>
                <li class="active">Line Efficiency Analysis</li>
            </ul><!-- /.breadcrumb -->
        </div>
        @include('inc/message')
        <line-efficiency-analysis :data="{{ json_encode($data) }}" />
    </div>
</div>
<!--main-content-->
@endsection