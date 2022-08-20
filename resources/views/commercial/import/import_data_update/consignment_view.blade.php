@extends('commercial.layout')
@section('title', 'High Seas/Port View')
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
                    <li>
                        <a href="#">Import Data Update</a>
                    </li>
                    <li class="active">High Seas/Port view</li>
                </ul><!-- /.breadcrumb -->
            </div>
            @include('inc/message')
            <high-seas-port-view :data="{{ json_encode($data) }}"/>
        </div>
    </div><!--main-content-->
@endsection
