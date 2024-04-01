@extends('store_inventory.layout')
@section('title', 'Store Return List')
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
                    <a href="#"> Return {{ $type??'' }}</a>
                </li> 
                <li class="active"> List </li>
            </ul><!-- /.breadcrumb --> 
        </div>
        @include('inc/message')
        <store-inv-return-list :dbdata="{{ json_encode($getRequisition) }}" />
    </div>
</div>

@push('js')
    <script type="text/javascript">
    
    </script>
@endpush
@endsection