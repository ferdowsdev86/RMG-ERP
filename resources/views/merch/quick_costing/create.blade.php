@extends('merch.layout')
@section('title', 'Quick Costing')
@section('main-content')
@push('css')
    <style>
        
        
    </style>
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
                    <a href="#">Quick Costing</a>
                </li>
                <li class="active">Create</li>
                <li class="top-nav-btn">
                    <a data-toggle="tooltip" data-placement="top" title="" data-original-title="Style List" class="btn btn-sm btn-success text-white" href="{{ url('merch/style/style_list') }}"><i class="las la-list"></i> Style List</a>
                     &nbsp;
                    <a data-toggle="tooltip" data-placement="top" title="" data-original-title="Quick Costing List"  class="btn btn-sm btn-primary text-white" href="{{ url('merch/quick-costing') }}"><i class="las la-list"></i> Quick Costing List</a>
                    
                </li>
            </ul><!-- /.breadcrumb -->

        </div>

        <div class="page-content">
            <div class="row">
                <div class="col">
                  <quick-costing :attributes="{{ json_encode($input) }}" :allstyles="{{ json_encode($styles) }}"></quick-costing>  
                </div>
              </div>
        </div><!-- /.page-content -->
    </div>
</div>
@push('js')

    
@endpush
@endsection
