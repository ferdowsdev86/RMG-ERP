@extends('store_inventory.layout')
@section('title', 'Roll Unbin')
@section('main-content')
    <div class="main-content">
        <div class="main-content-inner">
            <div class="breadcrumbs ace-save-state" id="breadcrumbs">
                <ul class="breadcrumb">
                    <li>
                        <i class="ace-icon fa fa-home home-icon"></i>
                        <a href="/store_inventory">Store Inventory</a>
                    </li>
                    <li><a href="#">Store Update</a></li>
                    <li class="active">Roll Unbin</li>
                </ul><!-- /.breadcrumb -->
            </div>
            @include('inc/message')
            <roll-unbin :attributes="{{ json_encode($data) }}" />
        </div>
    </div><!--main-content-->
@endsection