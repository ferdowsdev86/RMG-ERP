@extends('commercial.layout')
@section('title', 'Tracking List')

@section('main-content')
<div class="main-content">
    <div class="main-content-inner">
        <div class="breadcrumbs ace-save-state" id="breadcrumbs">
            <ul class="breadcrumb">
                <li>
                    <i class="ace-icon fa fa-home home-icon"></i>
                    <a href="#"> Commercial </a>
                </li>
                <li>
                    <a href="#"> Import </a>
                </li>
                <li class="active">Tracking List</li>
            </ul><!-- /.breadcrumb -->
        </div>
        @include('inc/message')
        <commercial-tracking-list :data="{{ json_encode($data) }}"  />
    </div>
</div>
<!--main-content-->

@endsection