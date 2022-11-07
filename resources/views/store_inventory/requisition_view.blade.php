@extends('store_inventory.layout')
@section('title', 'Requisition Create')
@section('main-content')
    <div class="main-content">
        <div class="main-content-inner">
            <div class="breadcrumbs ace-save-state" id="breadcrumbs">
                <ul class="breadcrumb">
                    <li>
                        <i class="ace-icon fa fa-home home-icon"></i>
                        <a href="#">Store Inventory</a>
                    </li>
                    <li class="active">Requisition View</li>
                </ul><!-- /.breadcrumb -->
            </div>
            @include('inc/message')
            <store-inventory-requisition-view :dbdata="{{ json_encode($requisition) }}" />
        </div>
    </div><!--main-content-->
@endsection
