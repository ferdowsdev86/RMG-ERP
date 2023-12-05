@extends('production.layout')
@section('title', 'Size Category')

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
                <li class="active">Size Category</li>
            </ul><!-- /.breadcrumb -->
        </div>
        @include('inc/message')
        <size-category :attributes="{{ json_encode($data) }}" />
    </div>
</div>
@endsection