@extends('commercial.layout')
@section('title', 'Sample Courier | Payment Collection')
@section('main-content')
<div class="main-content">
    <div class="main-content-inner">
        <div class="breadcrumbs ace-save-state" id="breadcrumbs">
            <ul class="breadcrumb">
                <li>
                    <i class="ace-icon fa fa-home home-icon"></i>
                    <a href="#"> Commercial </a>
                </li>
                <li><a href="#"> Sample Courier </a></li>
                <li class="active">Payment Collection</li>
            </ul>
        </div>
        <sample-courier-payment-collection :attributes='@json($data)'>
    </div>
</div>
@endsection