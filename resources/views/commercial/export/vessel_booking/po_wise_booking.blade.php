@extends('commercial.layout')
@section('title', 'Vessel Booking')
@section('main-content')
    <div class="main-content">
        <div class="main-content-inner">
            <div class="breadcrumbs ace-save-state" id="breadcrumbs">
                <ul class="breadcrumb">
                    <li>
                        <i class="ace-icon fa fa-home home-icon"></i>
                        <a href="#"> Commercial </a>
                    </li>
                    <li>
                        <a href="#"> Export </a>
                    </li>
                  
                    <li class="active">Vessel Booking (PO Wise)</li>
                </ul>
                <!-- /.breadcrumb -->
            </div>
            @include('inc/message')
            <po-vessel-booking :data="{{ json_encode($data) }}"/>
        </div>
    </div><!--main-content-->
@endsection
