@extends('commercial.layout')
@section('title', 'Import Bill Entry List')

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
                        <a href="#"> Import </a>
                    </li>
                    <li class="active">Import Bill Entry List</li>
                </ul><!-- /.breadcrumb -->
            </div>
            @include('inc/message')
            <import-bill-entry :attributes="{{ json_encode($data) }}"/>
        </div>
    </div><!--main-content-->
@endsection
