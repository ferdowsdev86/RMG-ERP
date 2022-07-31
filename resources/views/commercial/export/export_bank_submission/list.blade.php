@extends('commercial.layout')
@section('title', 'UD')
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
                    <a href="#"> Bank Submission </a>
                </li>
                <li class="active"> List </li>
                
            </ul><!-- /.breadcrumb --> 
        </div>
        @include('inc/message')
        <ud-list :data="{{ json_encode($data) }}" />

    </div>
</div>
@endsection
