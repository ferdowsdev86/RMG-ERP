@extends('store_inventory.layout')
@section('title', 'Transfer Inventory')
@section('main-content')
    <div class="main-content">
        <div class="main-content-inner">
            <div class="breadcrumbs ace-save-state" id="breadcrumbs">
                <ul class="breadcrumb">
                    <li>
                        <i class="ace-icon fa fa-home home-icon"></i>
                        <a href="#">Store Inventory</a>
                    </li>
                    <li class="active">Transfer Inventory</li>
                </ul><!-- /.breadcrumb -->
            </div>
            @include('inc/message')
            <transfer-inventory :attributes="{{ json_encode($data) }}"/>
        </div>
    </div><!--main-content-->
@endsection

@push('head-script')
    @if (isset($roles))
    <meta name="roles" content="{{ json_encode($roles) }}">
    @endif
    @if (isset($permissions))
    <meta name="permissions" content="{{ json_encode($permissions) }}">
    @endif
@endpush