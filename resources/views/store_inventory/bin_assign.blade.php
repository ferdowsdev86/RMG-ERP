@extends('store_inventory.layout')
@section('title', 'Bin Assign')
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
                    <a href="#">Bin</a>
                </li>
                <li class="active"> Assign</li>
                <li class="top-nav-btn">
                    <a href="{{ url('/store_inventory/erp-stock')}}" class="btn view no-padding" data-toggle="tooltip" data-placement="top" title="" data-original-title="Store Stock">
                        <i class="las la-list"></i>
                    </a>
                </li>
            </ul>
        </div>
        <div class="page-content"> 
            <store-inv-bin :attributes="{{ json_encode($data)}}"></store-inv-bin>
        </div><!-- /.page-content -->
    </div>
</div>

@endsection