@extends('production.layout')
@section('title', 'Challan Received List')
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
                    <li class="active">Received List</li>
                </ul><!-- /.breadcrumb -->
            </div>
            @include('inc/message')
            <challan-receive-list :attributes="{{ json_encode($data) }}"/>
        </div>
    </div><!--main-content-->
@endsection
