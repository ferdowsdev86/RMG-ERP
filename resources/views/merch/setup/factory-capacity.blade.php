@extends('merch.layout')
@section('title', 'Factory Capacity')

@push('css')
<link href="{{ asset('css/vuetify.min.css') }}" rel="stylesheet">
@endpush
@section('main-content')
<div class="main-content">
    <div class="main-content-inner">
        <div class="breadcrumbs ace-save-state" id="breadcrumbs">
            <ul class="breadcrumb">
                <li>
                    <i class="ace-icon fa fa-home home-icon"></i>
                    <a href="#"> Merch </a>
                </li>
                <li>
                    <a href="#"> Setup </a>
                </li>
                <li class="active"> Factory Capacity </li>
            </ul><!-- /.breadcrumb -->
        </div>
        @include('inc/message')
        <merch-factory-capacity  :capacity="{{ json_encode($data) }}" />
    </div>
</div>
@endsection