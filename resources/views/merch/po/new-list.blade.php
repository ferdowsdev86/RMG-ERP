@extends('merch.layout')
@section('title', 'Order PO LIST')
@section('main-content')
<style type="text/css">
    a.tooltip-container {
        position: relative;
    }
    span.tooltip-text {
        display: none;
        position: absolute;
        left: 50%;
        transform: translateX(-50%);
        z-index: 99999999999999999999;
        font-family: sans-serif;
        padding: 5px 8px;
        background-color: black;
        color: #fff;
        border-radius: 6px;
        text-wrap: nowrap;
    }
    .tooltip-container:hover .tooltip-text {
        display: block;
    }
</style>
<div class="main-content">
    <div class="main-content-inner">
        <div class="breadcrumbs ace-save-state" id="breadcrumbs">
          <ul class="breadcrumb">
              <li>
                  <i class="ace-icon fa fa-home home-icon"></i>
                  <a href="#">Merchandising</a>
              </li>
              <li>
                  <a href="#">PO</a>
              </li>
              <li class="active">PO List</li>
              <li class="top-nav-btn">
                <!-- @if(auth()->user()->can('PO Data Syn'))
                <a class="btn btn-sm btn-info text-white" href="{{ url('merch/po-price-log') }}"><i class="las la-sync-alt"></i> PO Price Log</a>
                @endif -->
                @if(auth()->user()->hasRole('Developer') || auth()->user()->hasRole('Super Admin'))
                <a class="btn btn-sm btn-success text-white" href="{{ url('merch/po-activity') }}"><i class="las la-eye"></i> PO Activity</a>
                @endif
                @if(auth()->user()->can('Create Po'))
                <a class="btn btn-sm btn-primary text-white" href="{{ url('merch/po/create') }}"><i class="las la-plus"></i> Create PO</a>
                @endif
              </li>
          </ul><!-- /.breadcrumb -->

      </div>

        <div class="page-content">
            <div class="">
                <div class="panel panel-info">
                    <div class="panel-body-table">
                        <po-list
                        :attributes="{{ json_encode($unitList) }}" 
                        :order-po-qty="{{ json_encode($orderPoQty) }}" 
                        :po-files="{{ json_encode($poFiles) }}"
                        :super_admin="{{ json_encode($super_admin) }}"
                        :view_po_action="{{ json_encode($view_po_action) }}"
                        :order_wise_po_list="{{ json_encode($order_wise_po_list) }}"
                        :edit_po="{{ json_encode($edit_po) }}"
                        :view_po="{{ json_encode($view_po) }}"
                        :po_costing="{{ json_encode($po_costing) }}"
                        :po_details_costing="{{ json_encode($po_details_costing) }}"
                        :po_syn="{{ json_encode($po_syn) }}"
                        :buyer_list="{{ json_encode($buyerList) }}"
                        :countries="{{ json_encode($countries) }}"
                        :colors="{{ json_encode($colors) }}"
                    />
                    </div>
                </div>
            </div>
        </div><!-- /.page-content -->
    </div>
</div>
@include('common.drop-down-menu')
@push('js')

<script type="text/javascript">
$(document).ready(function(){
    $('body').addClass('sidebar-main');
});
</script>
@endpush
@endsection