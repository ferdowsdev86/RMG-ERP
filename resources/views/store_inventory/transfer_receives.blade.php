@extends('store_inventory.layout')
@section('title', 'Transfer Receive List')
@section('main-content')
    <div class="main-content">
        <div class="main-content-inner">
            <div class="breadcrumbs ace-save-state" id="breadcrumbs">
                <ul class="breadcrumb">
                    <li>
                        <i class="ace-icon fa fa-home home-icon"></i>
                        <a href="/store_inventory">Store</a>
                    </li>
                    <li>
                        <a href="#">Transfer Receive</a>
                    </li>
                    <li class="active">List</li>
                </ul><!-- /.breadcrumb -->
            </div>
            @include('inc/message')
            <transfer-receives />
        </div>
    </div><!--main-content-->
@endsection
