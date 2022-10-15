@extends('store_inventory.layout')
@section('title', 'Defect Point')
@section('main-content')
    <div class="main-content">
        <div class="main-content-inner">
            <div class="breadcrumbs ace-save-state" id="breadcrumbs">
                <ul class="breadcrumb">
                    <li>
                        <i class="ace-icon fa fa-home home-icon"></i>
                        <a href="#">Store</a>
                    </li>
                    <li>
                        <i class="ace-icon fa fa-home home-icon"></i>
                        <a href="#">Setup</a>
                    </li>
                    <li class="active">Defect Point</li>
                </ul><!-- /.breadcrumb -->
            </div>
            @include('inc/message')
            <store-inventory-defect-point :attributes="{{ json_encode($data) }}" />
        </div>
    </div><!--main-content-->
@endsection
