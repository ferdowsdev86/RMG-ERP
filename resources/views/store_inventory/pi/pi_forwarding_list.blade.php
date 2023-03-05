@extends('store_inventory.layout')
@section('title', 'PI Forwarding Create List')
@section('main-content')
<div class="main-content">
    <div class="main-content-inner">

        <div class="breadcrumbs ace-save-state" id="breadcrumbs">
            <ul class="breadcrumb">
                <li>
                    <i class="ace-icon fa fa-home home-icon"></i>
                    <a href="#"> Store </a>
                </li>
                <li class="active"> PI Forwarding List</li>
            </ul><!-- /.breadcrumb -->
        </div>
        @include('inc/message')
        <store-pi-forwarding-list :dbdata="{{ json_encode($data) }}"/>
    </div>
</div>
@endsection
