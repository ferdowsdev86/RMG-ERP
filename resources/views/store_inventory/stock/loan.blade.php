@extends('store_inventory.layout')
@section('title', 'Store Stock Loan List')
@section('main-content')
<div class="main-content">
    <div class="main-content-inner">
        <div class="breadcrumbs ace-save-state" id="breadcrumbs">
            <ul class="breadcrumb">
                <li>
                    <i class="ace-icon fa fa-home home-icon"></i>
                    <a href="#"> Store </a>
                </li>
                <li>
                    <a href="#"> Stock Loan</a>
                </li> 
                <li class="active"> List </li>
            </ul><!-- /.breadcrumb --> 
        </div>
        @include('inc/message')
        <store-loan-stock-list :dbdata="{{ json_encode($stock_data) }}"/>

    </div>
</div>

@push('js')
    <script type="text/javascript">
    
    </script>
@endpush
@endsection