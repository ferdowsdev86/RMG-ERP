@extends('store_inventory.layout')
@section('title', 'Requisition List')
@section('main-content')
    <div class="main-content">
        <div class="main-content-inner">
            <div class="breadcrumbs ace-save-state" id="breadcrumbs">
                <ul class="breadcrumb">
                    <li>
                        <i class="ace-icon fa fa-home home-icon"></i>
                        <a href="#">Store Inventory</a>
                    </li>
                    <li><a href="requisition-operation">Requisition</a></li>
                    <li class="active">Pending</li>
                </ul><!-- /.breadcrumb -->
            </div>
            @include('inc/message')
            <store-inventory-requisition-pending :attributes="{{ json_encode($data) }}" />
        </div>
    </div><!--main-content-->
@endsection
