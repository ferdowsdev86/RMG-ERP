@extends('commercial.layout')
@section('title', 'DRFB')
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
                    <a href="#"> Document Receive From Bank </a>
                </li>
                <li class="active"> List </li>
            </ul><!-- /.breadcrumb --> 
        </div>
        @include('inc/message')
        <document-receive-from-bank-list :data="{{ json_encode($data) }}" />

    </div>
</div>
@endsection
