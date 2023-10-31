@extends('production.layout')
@section('title', 'Parts')
@section('main-content')
    <div class="main-content">
        <div class="main-content-inner">
            <div class="breadcrumbs ace-save-state" id="breadcrumbs">
                <ul class="breadcrumb">
                    <li>
                        <i class="ace-icon fa fa-home home-icon"></i>
                        <a href="#">Production</a>
                    </li>
                    <li class="active">Parts</li>
                </ul><!-- /.breadcrumb -->
            </div>
            @include('inc/message')
            <bundle-cut-parts />
        </div>
    </div><!--main-content-->
@endsection
