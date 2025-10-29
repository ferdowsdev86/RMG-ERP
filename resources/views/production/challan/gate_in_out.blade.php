@extends('production.layout')
@section('title', 'Challan List')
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
                    <li class="active">Gate IN/OUT</li>
                </ul><!-- /.breadcrumb -->
            </div>
            <challan-gate-in-out :attributes="{{ json_encode($data) }}"/>
        </div>
    </div><!--main-content-->
@endsection
