@extends('store_inventory.layout')
@section('title', 'Warehouse Inventory')
@section('main-content')
    <div class="main-content">
        <div class="main-content-inner">
            <div class="breadcrumbs ace-save-state" id="breadcrumbs">
                <ul class="breadcrumb">
                    <li>
                        <i class="ace-icon fa fa-home home-icon"></i>
                        <a href="#">Store</a>
                    </li>
                    <li class="active">Warehouse Inventory</li>
                </ul><!-- /.breadcrumb -->
            </div>
            @include('inc/message')
            <store-inventory-warehouse-inventory :attributes="{{ json_encode($data) }}" />
        </div>
    </div><!--main-content-->
@endsection
