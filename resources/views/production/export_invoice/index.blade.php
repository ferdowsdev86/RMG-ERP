@extends('production.layout')
@section('title', 'Export Invoice List')
@section('main-content')
<div class="main-content">
    <div class="main-content-inner">

        <div class="breadcrumbs ace-save-state" id="breadcrumbs">
            <ul class="breadcrumb">
                <li>
                    <i class="ace-icon fa fa-home home-icon"></i>
                    <a href="#"> Production </a>
                </li>
                <li class="active"> Export Invoice</li>
            </ul><!-- /.breadcrumb -->
        </div>


        @include('inc/message')

        <export-invoice  :attributes="{{ json_encode($data) }}" />
    </div>
</div>



@endsection
