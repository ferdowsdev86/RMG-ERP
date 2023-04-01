@extends('industrial_engineering.layout')
@section('title', 'Style List')
@section('main-content')
<div class="main-content">
    <div class="main-content-inner">
        <div class="breadcrumbs ace-save-state" id="breadcrumbs">
            <ul class="breadcrumb">
                <li>
                    <i class="ace-icon fa fa-home home-icon"></i>
                    <a href="#"> IE </a>
                </li>
                <li class="active">Style List</li>
            </ul><!-- /.breadcrumb -->
        </div>
        @include('inc/message')
        <ie-style-list :data="{{ json_encode($data) }}" />
    </div>
</div>
<!--main-content-->
@endsection