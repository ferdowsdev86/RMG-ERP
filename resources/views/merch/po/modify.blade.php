@extends('merch.layout')
@section('title', 'Modify')
@section('main-content')
@push('css')

@endpush
@php
    $ordId = $data['order']->order_id;
@endphp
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
                <li class="active">Modify - {{ $data['po']->po_no }}</li>
                <li class="top-nav-btn">
                    <a data-toggle="tooltip" data-placement="top" title="" data-original-title="Order PO List"  class="btn btn-sm btn-primary text-white" href='{{ url("merch/po-order?order_id=$ordId") }}'><i class="las la-list"></i> Order PO List</a>
                    &nbsp;
                    <a data-toggle="tooltip" data-placement="top" title="" data-original-title="PO List" class="btn btn-sm btn-success text-white" href="{{ url('merch/po') }}"><i class="las la-list"></i> PO List</a>
                    
                </li>
            </ul><!-- /.breadcrumb -->

        </div>

        <div class="page-content">
            <div class="row">
                <div class="col">
                  <po-modify :attributes="{{ json_encode($data) }}"></po-modify>
                </div>
                </div>
        </div><!-- /.page-content -->
    </div>
</div>
@push('js')


@endpush
@endsection
