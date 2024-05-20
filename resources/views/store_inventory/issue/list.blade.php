@extends('store_inventory.layout')
@section('title', 'Store Issue List')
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
                    <a href="#"> Issue {{ $type??'' }}</a>
                </li> 
                <li class="active"> List </li>
                <li class="top-nav-btn">   
                    <a href="{{ url('/store_inventory/store-issue/create')}}" class="btn view no-padding" data-toggle="tooltip" data-placement="top" title="" data-original-title="Store Issue Create">
                        <i class="las la-plus"></i>
                    </a>
                </li>
            </ul><!-- /.breadcrumb --> 
        </div>
        @include('inc/message')
        <store-inv-issue-list :dbdata="{{ json_encode($getRequisition) }}" />
    </div>
</div>

@push('js')
    <script type="text/javascript">
    
    </script>
@endpush
@endsection