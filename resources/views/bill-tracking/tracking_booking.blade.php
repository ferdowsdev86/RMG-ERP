@extends('bill-tracking.layout')
@section('title', 'Tracking Booking')
@push('css')
<style type="text/css">
    .form-card-details {
            max-height: calc(100vh - 30px); overflow-y: auto;
        }
</style>
<link href="{{ asset('css/vuetify.min.css') }}" rel="stylesheet">
@endpush
@section('main-content')
<div class="main-content">
    <div class="main-content-inner"> 
        <div class="breadcrumbs ace-save-state" id="breadcrumbs">
            <ul class="breadcrumb">
                <li>
                    <i class="ace-icon fa fa-home home-icon"></i>
                    <a href="#">Bill Booking</a>
                </li> 
                <li>
                    <a href="#">Tracking Booking</a>
                </li>
               
            </ul>
        </div>
        <tracking-booking  :attributes="{{ json_encode($data) }}" />
       
    </div>
</div>
@push('js')
   


@endpush
@endsection
