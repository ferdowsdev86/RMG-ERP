@extends('wash.layout')
@section('title', 'Wash Booking List')
@section('main-content')
<div class="main-content">
    <div class="main-content-inner">
        <div class="breadcrumbs ace-save-state" id="breadcrumbs">
            <ul class="breadcrumb">
                <li>
                    <i class="ace-icon fa fa-bars"></i>
                    <a href="#">Wash</a>
                </li>
                <li><a href="#">Booking</a></li>
                <li class="active">List</li>
            </ul>
        </div>
    </div>
    <booking-parking-list>
</div>
@endsection