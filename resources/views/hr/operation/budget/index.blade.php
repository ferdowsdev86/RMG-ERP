@extends('hr.layout')
@section('title', 'Employee Budget')
@section('main-content')
<div class="main-content">
    <div class="main-content-inner">
        <div class="breadcrumbs ace-save-state" id="breadcrumbs">
            <ul class="breadcrumb">
                <li>
                    <i class="ace-icon fa fa-home home-icon"></i>
                    <a href="#">Human Resource</a>
                </li>
                <li>
                    <a href="#"> Operation </a>
                </li>
                <li class="active"> Employee Budget </li>
            </ul><!-- /.breadcrumb -->
        </div>
        <div class="page-content">
            <employee-budget :attributes="{{ json_encode($data) }}"></employee-budget>
        </div>
    </div>
</div>
@endsection
