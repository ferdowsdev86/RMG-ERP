@extends('store_inventory.layout')
@section('title', 'Issue View')
@section('main-content')
    <div class="main-content">
        <div class="main-content-inner">
            <div class="breadcrumbs ace-save-state" id="breadcrumbs">
                <ul class="breadcrumb">
                    <li>
                        <i class="ace-icon fa fa-home home-icon"></i>
                        <a href="#">Store Inventory</a>
                    </li>
                    <li class="active">Issue View</li>
                    <li class="top-nav-btn">
                        <a href="{{ url('/store_inventory/store-issue')}}" class="btn view no-padding" data-toggle="tooltip" data-placement="top" title="" data-original-title="Store Issue List">
                            <i class="las la-list"></i>
                        </a>
                        <a href="{{ url('/store_inventory/store-issue/create')}}" class="btn view no-padding" data-toggle="tooltip" data-placement="top" title="" data-original-title="Store Issue Create">
                            <i class="las la-plus"></i>
                        </a>
                    </li>
                </ul><!-- /.breadcrumb -->
            </div>
            @include('inc/message')
            <store-inventory-issue-view :dbdata="{{ json_encode($issue) }}" />
        </div>
    </div><!--main-content-->
@endsection
