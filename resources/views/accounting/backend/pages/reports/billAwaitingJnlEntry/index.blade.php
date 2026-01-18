@extends('accounting.backend.layouts.master-layout')
@section('title', 'Bills Awaiting Journal Entry')
@section('main-content')
<div class="main-content">
    <div class="main-content-inner">
        <div class="">
            <div class="breadcrumbs ace-save-state" id="breadcrumbs">
                <ul class="breadcrumb">
                    <li>
                        <i class="ace-icon fa fa-home home-icon"></i>
                        <a href="#">Accounting</a>
                    </li>

                    <li class="active">Bills Awaiting Journal Entry</li>
                </ul><!-- /.breadcrumb -->
            </div>

            <div class="panel panel-success h-min-400">
                <div class="panel-body pl-0 pr-0">
                {{-- @can('finance-dashboard') --}}
                    <bill-awaiting-jnl-entry :attributes="{{ json_encode($data) }}"></bill-awaiting-jnl-entry>
                {{-- @endcan --}}
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
