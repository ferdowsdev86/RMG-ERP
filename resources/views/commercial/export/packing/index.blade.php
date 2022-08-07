@extends('commercial.layout')
@section('title', 'Packing List')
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
                        <a href="#"> Export </a>
                    </li>
                    <li>
                        <a href="#">Packing</a>
                    </li>
                    <li class="active">List</li>
                </ul><!-- /.breadcrumb -->
            </div>
            @include('inc/message')
            <packing-list :data="{{ json_encode($data) }}"/>
        </div>
    </div><!--main-content-->
@endsection
