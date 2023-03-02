@extends('commercial.layout')
@section('title', 'Shipping Document Forward')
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
                <li class="active">Shipping Document Forward</li>
            </ul><!-- /.breadcrumb -->
        </div>


        @include('inc/message')
        <export-shipping-document  :attributes="{{ json_encode($data) }}" />
    </div>
</div>



@endsection
