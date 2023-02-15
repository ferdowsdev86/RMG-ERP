@extends('merch.layout')
@section('title', 'Style Costing')

@section('main-content')
@push('css')
    <link href="{{ asset('assets/css/jquery-ui.min.css') }}" rel="stylesheet">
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
                  <a href="#">Style</a>
              </li>
              <li class="active">Style Costing</li> 
              {{-- <li ><span style="display: inline-block; margin-left: 350px"> @include('merch.common.style_info')
              </span>   </li> --}}

              <li class="top-nav-btn">
                <a class="btn btn-sm btn-info hidden-print" href="/merch/style/bom-single-view/{{ $data['id'] }}?export=export" data-toggle="tooltip" data-placement="top" title="" data-original-title="Excel Download">
                  <i class="fa fa-file-excel-o"></i>
                </a>
               
                <a href="{{ url('merch/style/style_list')}}" class="btn btn-outline-primary btn-sm pull-right"> <i class="fa fa-list"></i> Style List </a> &nbsp;
                @php
                    $stlId = $data['id'];
                @endphp
                @if($data['style']->costing_status == 1)
                <a href='{{ url("merch/orders/create?stl_id=$stlId") }}' class="btn btn-outline-success btn-sm"> <i class="fa fa-cart-plus"></i> Create Order </a> &nbsp;
                @endif
              </li>
            </ul><!-- /.breadcrumb -->
            
        </div>
             
        <div class="page-content">
            <input type="hidden" id="blade_type" value="style">
            <div class="row">
                <div class="col-md-12">
               
                    <style-costing :data="{{ json_encode($data) }}" :attributes="{{ json_encode($input) }}"></style-costing>
                </div>
            </div>
        </div><!-- /.page-content -->
    </div>
</div>

@endsection
