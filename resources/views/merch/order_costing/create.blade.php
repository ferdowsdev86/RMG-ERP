@extends('merch.layout')
@section('title', 'Order Costing')

@section('main-content')
@push('css')
    {{-- <link href="{{ asset('assets/css/jquery-ui.min.css') }}" rel="stylesheet"> --}}
@endpush
<div class="main-content">
    <div class="main-content-inner">
        <div class="breadcrumbs ace-save-state" id="breadcrumbs">
            <ul class="breadcrumb">
              <li>
                  <i class="ace-icon fa fa-home home-icon"></i>
                  <a href="#">Merchandising</a>
              </li>
              <li>
                  <a href="#">Order</a>
              </li>
              <li class="active">Order Costing</li> 
              {{-- <li ><span style="display: inline-block; margin-left: 350px"> @include('merch.common.style_info')
              </span>   </li> --}}
              
              <li class="top-nav-btn">
                @php
                    $ordId = $data['id'];
                @endphp
                <a class="btn btn-sm btn-info hidden-print" href="/merch/order/costingSingleview/{{ $data['id'] }}?export=excel" data-toggle="tooltip" data-placement="top" title="" data-original-title="Excel Download">
                  <i class="fa fa-file-excel-o"></i>
                </a> &nbsp;
                <a href="{{ url('/merch/orders')}}" class="btn btn-outline-primary btn-sm "> <i class="fa fa-list"></i> Order List </a> &nbsp;
                <a href='{{ url("merch/po-order?order_id=$ordId")}}' class="btn btn-outline-success btn-sm pull-right"> <i class="fa fa-plus"></i> Create PO </a> 

              </li>
            </ul><!-- /.breadcrumb -->
            
        </div>
             
        <div class="page-content">
            <div class="row">
                <div class="col-md-12">
               
                    <order-costing :data="{{ json_encode($data) }}"></order-costing>
                </div>
            </div>
        </div><!-- /.page-content -->
    </div>
</div>

@endsection
