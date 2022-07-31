@extends('merch.layout')
@section('title', 'Transfer Shipment Schedule')

@section('main-content')
<div class="main-content">
    <div class="main-content-inner"> 
        <div class="breadcrumbs ace-save-state" id="breadcrumbs">
            <ul class="breadcrumb">
                <li>
                    <i class="ace-icon fa fa-home home-icon"></i>
                    <a href="#"> Merchandising </a>
                </li> 
                <li class="active"> Transfer Shipment Schedule </li>
            </ul>
        </div>
        <transfer-shipment-schedule :attributes="{{ json_encode($data) }}" />
    </div>
</div>
@endsection