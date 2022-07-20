@extends('merch.layout')
@section('title', 'PO Costing')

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
                  <a href="#">PO</a>
              </li>
              <li class="active">PO Costing</li> 
              {{-- <li ><span style="display: inline-block; margin-left: 350px"> @include('merch.common.style_info')
              </span>   </li> --}}
              
              <li class="top-nav-btn">
                <a class="btn btn-sm btn-info hidden-print" href="/merch/po-excel-view/{{ $data['id'] }}?export_costing=excel" data-toggle="tooltip" data-placement="top" title="" data-original-title="Excel Download">
                  <i class="fa fa-file-excel-o"></i>
                </a>
               
                <a href="{{ url('/merch/po')}}" class="btn btn-outline-primary btn-sm pull-right"> <i class="fa fa-list"></i> PO List </a> &nbsp;
              </li>
            </ul><!-- /.breadcrumb -->
            
        </div>
             
        <div class="page-content">
            <div class="row">
                <div class="col-md-12">
                    <po-costing :data="{{ json_encode($data) }}"></po-costing>
                </div>
            </div>
        </div><!-- /.page-content -->
    </div>
</div>

@endsection
