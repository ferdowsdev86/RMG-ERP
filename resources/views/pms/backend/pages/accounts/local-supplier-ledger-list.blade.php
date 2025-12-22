@extends('pms.backend.layouts.master-layout')
@section('title', 'Local Supplier Ledger')
@section('main-content')
<div class="main-content">
    <div class="main-content-inner">
        <div class="">
            <div class="breadcrumbs ace-save-state" id="breadcrumbs">
                <ul class="breadcrumb">
                    <li>
                        <i class="ace-icon fa fa-home home-icon"></i>
                        <a href="#">PMS</a>
                    </li>

                    <li class="active">Local Supplier Ledger</li>
                </ul><!-- /.breadcrumb -->
            </div>

            <div class="panel panel-success h-min-400">
                <div class="panel-body pl-0 pr-0">
                {{-- @can('finance-dashboard') --}}
                    <local-supplier-ledger :attributes="{{ json_encode($data) }}"></local-supplier-ledger>
                {{-- @endcan --}}
                </div>
            </div>
        </div>
    </div>
</div>
@endsection