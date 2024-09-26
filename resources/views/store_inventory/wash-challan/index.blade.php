@extends('store_inventory.layout')
@section('title', 'Fabric Wash Challan')
@section('main-content')
    <div class="main-content">
        <div class="main-content-inner">
            <div class="breadcrumbs ace-save-state" id="breadcrumbs">
                <ul class="breadcrumb">
                    <li>
                        <i class="ace-icon fa fa-home home-icon"></i>
                        <a href="#">Store Inventory</a>
                    </li>
                    <li class="active">Fabric Wash Challan</li>
                </ul><!-- /.breadcrumb -->
            </div>
            @include('inc/message')
            <store-wash-challan :attributes="{{ json_encode($data) }}"/>
        </div>
    </div><!--main-content-->
@endsection

