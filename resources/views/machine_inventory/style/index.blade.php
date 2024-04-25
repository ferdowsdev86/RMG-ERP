@extends('machine_inventory.layout')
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
        <sk-style-list :data="{{ json_encode($data) }}" :attributes="{{ json_encode($unitList) }}" :permission="{{ json_encode($permittedUnit) }}" />
    </div>
</div>
<!--main-content-->
@endsection