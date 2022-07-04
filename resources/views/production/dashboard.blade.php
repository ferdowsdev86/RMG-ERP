@extends('production.layout')
@section('title', 'Production Dashboard')
@section('main-content')
@push('css')
  <style>
    .bg-default {
      background: #dfdfdf;
    }
    .bg-warning-t {
      background: #f1e9e6;
    }
    .bg-custom {
      background: #d5edf0;
    }
    .production-sidepa{
      width: 200px;
      margin: 0 auto;
      margin-top: 15px;
    }
    .custom-control-label p{
      margin-top: 2px;
    }
    .table.item-table-head th {
      background: #f1e9e6;
    }
  </style>
@endpush
<div class="main-content">
    <div class="main-content-inner">
        <div class="breadcrumbs ace-save-state" id="breadcrumbs">
            <ul class="breadcrumb">
                <li>
                    <i class="ace-icon fa fa-home home-icon"></i>
                    <a href="#">Production</a>
                </li>
                
                <li class="active"> Dashboard</li>
            </ul>
        </div>
        <div class="page-content"> 
            <production-dashboard :attributes="{{ json_encode($data) }}"></production-dashboard>
        </div><!-- /.page-content -->
    </div>
</div>

@endsection