@extends('merch.layout')
@section('title', 'Order PO LIST')
@section('main-content')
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
            <po-list />
        </div><!-- /.page-content -->
    </div>
</div>
@include('common.drop-down-menu')

@endsection