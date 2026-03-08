@extends('store_inventory.layout')
@section('title', 'Approval Requisition List')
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
                    <a href="#"> Requisition </a>
                </li>
                <li class="active"> Approval List </li>
                <li class="top-nav-btn">
                    <a href="{{ url('store_inventory/requisition/requisition-operation')}}" type="button" class='btn btn-xs btn-primary text-white article-update' data-toggle="tooltip" data-placement="top" title="" data-original-title="Approved List"><i class="ace-icon fa fa-list bigger-120"></i></a>
                </li>
            </ul><!-- /.breadcrumb -->
        </div>

        @include('inc/message')
        <store-inventory-requisition-approval :dbdata="{{ json_encode($getRequisition) }}" :status="0"/>

    </div>
</div>

@push('js')
    <script type="text/javascript">

    </script>
@endpush
@endsection
