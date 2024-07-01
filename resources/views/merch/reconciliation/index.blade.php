@extends('merch.layout')
@section('title', 'Reconciliation')

@section('main-content')
@push('css')
<style>
    .iq-card {
        border: 1px solid #ccc;
    }
    td .label {
      padding: 0px 5px !important;
      background: #daf0f3 !important;
      color: #000 !important;
      border-radius: 4px !important;
      font-weight: 400;
    }
    .bg-default{
      background-color: #fff !important;
      border: 1px solid #000;
    }
    .table-bordered th, .table-bordered td {
      border: 1px solid #aeaeae99;
    }
    .table tbody + tbody {
        border-top: 0px solid #dee2e6;
    }
    td span p{display: inline;}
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
            <a href="active">Reconciliation</a>
        </li>
        <!-- <li class="active">Close / Open</li> -->
      </ul><!-- /.breadcrumb -->
    </div>
    <div class="page-content">
      <div class="row">
        <div class="col">
          <order-reconciliation :attributes="{{ json_encode($input) }}"></order-reconciliation>  
        </div>
      </div>
    </div>
  </div>
</div>
@endsection