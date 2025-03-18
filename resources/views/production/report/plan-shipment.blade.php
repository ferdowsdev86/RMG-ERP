@extends('production.layout')
@section('title', 'Plan Vs Shipment Report')


@section('main-content')
    <div class="main-content">
        <div class="main-content-inner">
            <div class="breadcrumbs ace-save-state" id="breadcrumbs">
                <ul class="breadcrumb">
                    <li>
                        <i class="ace-icon fa fa-home home-icon"></i>
                        <a href="#"> Production Tracking </a>
                    </li>
                    <li>
                        <a href="#"> Reports </a>
                    </li>
                    <li class="active">Plan Vs Shipment </li>
                </ul><!-- /.breadcrumb -->

            </div>
            <div class="page-content">
                <plan-vs-shipment></plan-vs-shipment>
            </div>
        </div>
    </div>
@endsection


