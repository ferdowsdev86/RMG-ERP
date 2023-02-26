@extends('commercial.layout')
@section('title', 'C&F List')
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
                <li class="active">C&F Certificate List</li>
            </ul><!-- /.breadcrumb -->
        </div>


        @include('inc/message')
        <cf-certificate  :attributes="{{ json_encode($data) }}" />
    </div>
</div>



@endsection
