@extends('hr.layout')
@section('title', 'Employee Relocation')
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
                <li class="active"> Employee Relocation </li>
            </ul><!-- /.breadcrumb -->
        </div>
        <div class="page-content">
            <employee-relocation :attributes="{{ json_encode($data) }}"></employee-relocation>
        </div>
    </div>
</div>
@endsection
