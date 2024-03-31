@extends('store_inventory.layout')
@section('title', 'Return View')
@section('main-content')
    <div class="main-content">
        <div class="main-content-inner">
            <div class="breadcrumbs ace-save-state" id="breadcrumbs">
                <ul class="breadcrumb">
                    <li>
                        <i class="ace-icon fa fa-home home-icon"></i>
                        <a href="#">Store Inventory</a>
                    </li>
                    <li class="active">Return View</li>
                </ul><!-- /.breadcrumb -->
            </div>
            @include('inc/message')
            <store-inventory-return-view :dbdata="{{ json_encode($issue) }}" />
        </div>
    </div><!--main-content-->
@endsection
