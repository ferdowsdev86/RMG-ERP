@extends('store_inventory.layout')
@section('title', 'Four Point Inspection List')
@section('main-content')
    <div class="main-content">
        <div class="main-content-inner">
            <div class="breadcrumbs ace-save-state" id="breadcrumbs">
                <ul class="breadcrumb">
                    <li>
                        <i class="ace-icon fa fa-home home-icon"></i>
                        <a href="#">Store Inventory</a>
                    </li>
                    <li>
                        <a href="#">Four Point Inspection</a>
                    </li>
                    <li class="active">List</li>
                </ul><!-- /.breadcrumb -->
            </div>
            @include('inc/message')
            <four-point-inspection :attributes="{{ json_encode($data) }}"  />
        </div>
    </div><!--main-content-->
@endsection
