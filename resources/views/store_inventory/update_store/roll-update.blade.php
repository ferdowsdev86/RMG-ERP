@extends('store_inventory.layout')
@section('title', 'Roll Distribution')
@section('main-content')
    <div class="main-content">
        <div class="main-content-inner">
            <div class="breadcrumbs ace-save-state" id="breadcrumbs">
                <ul class="breadcrumb">
                    <li>
                        <i class="ace-icon fa fa-home home-icon"></i>
                        <a href="#">Store Inventory</a>
                    </li>
                    <li class="active">Roll Distribution</li>
                </ul><!-- /.breadcrumb -->
            </div>
            @include('inc/message')
            <roll-update :attributes="{{ json_encode($data) }}" />
        </div>
    </div><!--main-content-->
@endsection