@extends('store_inventory.layout')
@section('title', 'Bin Setup')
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
                    <li class="active">Bin</li>
                </ul><!-- /.breadcrumb -->
            </div>
            @include('inc/message')  

            {{-- <store-inventory-bin-setup :attributes="{{ json_encode($data, $delete_permission) }}"  /> --}}
            <store-inventory-bin-setup
            :attributes="{{ json_encode($data) }}"
            :candelete="{{ json_encode(auth()->user()->can('Bin Delete')) }}"
            />
        </div>
    </div><!--main-content-->
@endsection
