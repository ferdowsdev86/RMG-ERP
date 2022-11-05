@extends('store_inventory.layout')
@section('title', 'Store Stock List')
@section('main-content')
<div class="main-content">
    <div class="main-content-inner">
        <div class="breadcrumbs ace-save-state" id="breadcrumbs">
            <ul class="breadcrumb">
                <li>
                    <i class="ace-icon fa fa-home home-icon"></i>
                    <a href="#"> Store Inventory</a>
                </li>
                <li>
                    <a href="#"> Stock </a>
                </li> 
                <li class="active"> List </li>
            </ul><!-- /.breadcrumb --> 
        </div>
        @include('inc/message')
        <store-inventory-stock-list :dbdata="{{ json_encode($stock_data) }}"/>

    </div>
</div>

@push('js')
    <script type="text/javascript">
    
    </script>
@endpush
@endsection