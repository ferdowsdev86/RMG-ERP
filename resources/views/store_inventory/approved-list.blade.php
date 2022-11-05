@extends('store_inventory.layout')
@section('title', 'Approval Requisition List')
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
                    <a href="#"> Requisition </a>
                </li>
                <li class="active"> Approved List </li>
                <li class="top-nav-btn">
                    <a href="{{ url('store_inventory/requisition-approval-list')}}" type="button" class='btn btn-xs btn-primary text-white article-update' data-toggle="tooltip" data-placement="top" title="" data-original-title="Approval List"><i class="ace-icon fa fa-list bigger-120"></i></a>
                </li>

            </ul><!-- /.breadcrumb -->
        </div>
        @include('inc/message')
        <store-inventory-requisition-approval :dbdata="{{ json_encode($data['items']) }}" :status="1" :approvedlist="{{json_encode($data['approvedList'])}}" />

    </div>
</div>

@push('js')
    <script type="text/javascript">

    </script>
@endpush
@endsection
