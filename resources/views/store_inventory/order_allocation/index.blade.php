@extends('store_inventory.layout')
@section('title', 'Order Allocation Dashboard')
@section('main-content')
    <div class="main-content">
        <div class="main-content-inner">
            <div class="breadcrumbs ace-save-state" id="breadcrumbs">
                <ul class="breadcrumb">
                    <li>
                        <i class="ace-icon fa fa-home home-icon"></i>
                        <a href="#">Store Inventory</a>
                    </li>
                    <li class="active">Order Allocation Dashboard</li>
                </ul><!-- /.breadcrumb -->
            </div>
            
            <order-allocation-dashboard />
        </div>
    </div><!--main-content-->
@endsection