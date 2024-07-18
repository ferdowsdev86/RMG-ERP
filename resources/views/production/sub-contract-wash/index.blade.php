@extends('production.layout')
@section('title', 'Sub Contract Wash Challan')
@section('main-content')
<div class="main-content">
    <div class="main-content-inner">
        <div class="breadcrumbs ace-save-state" id="breadcrumbs">
            <ul class="breadcrumb">
                <li>
                    <i class="ace-icon fa fa-home home-icon"></i>
                    <a href="#"> Production </a>
                </li>
                <li class="active">Sub Contract Wash Challan</li>
            </ul>
        </div>

        @include('inc/message')
        <sub-contract-wash-challan :attributes="{{ json_encode($data) }}"/>
    </div>
</div>
@endsection
