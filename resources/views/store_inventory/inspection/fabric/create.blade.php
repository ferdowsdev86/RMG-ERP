@extends('store_inventory.layout')
@section('title', 'Inspection Create')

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
                  <a href="#">Inspection</a>
              </li>
              <li class="active">Inspection Costing</li> 
              
              <li class="top-nav-btn">
                
                <a href="{{ url('/store_inventory/inspection/fabric-inspection')}}" class="btn btn-outline-primary btn-sm pull-right"> <i class="fa fa-list"></i> Inspection List </a> &nbsp;
              </li>
            </ul><!-- /.breadcrumb -->
            
        </div>
             
        <div class="page-content">
            <div class="row">
                <div class="col-md-12">
               
                    <fabric-insp-create :data="{{ json_encode($data) }}"></fabric-insp-create>
                </div>
            </div>
        </div><!-- /.page-content -->
    </div>
</div>

@endsection
