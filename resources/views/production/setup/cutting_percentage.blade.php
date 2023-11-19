@extends('production.layout')
@section('title', 'Cutting Percentage')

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
                    <a href="#">Production </a>
                </li>
                <li>
                    <a href="#"> Setup </a>
                </li>
                <li class="active">Cutting Percentage</li>
            </ul><!-- /.breadcrumb -->
        </div>
        @include('inc/message')
        <cutting-plan-percentage :attributes="{{ json_encode($data) }}" />
    </div>
</div>
@endsection
