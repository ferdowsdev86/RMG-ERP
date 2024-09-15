@extends('store_inventory.layout')
@section('title', 'Wash Color assign')
@section('main-content')
    <div class="main-content">
        <div class="main-content-inner">
            <div class="breadcrumbs ace-save-state" id="breadcrumbs">
                <ul class="breadcrumb">
                    <li>
                        <i class="ace-icon fa fa-home home-icon"></i>
                        <a href="#">Store Inventory</a>
                    </li>
                    <li class="active">Wash Color assign</li>
                </ul><!-- /.breadcrumb -->
            </div>
            <wash-color :attributes="{{ json_encode($data) }}" />
        </div>
    </div><!--main-content-->
@endsection