@extends('store_inventory.layout')
@section('title', 'Bin Card')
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
                        <a href="#">Inventory</a>
                    </li>
                    <li class="active">Bin Card</li>
                </ul><!-- /.breadcrumb -->
            </div>
            @include('inc/message')
            <bin-card :data="{{ json_encode($data) }}"/>
        </div>
    </div><!--main-content-->
@endsection