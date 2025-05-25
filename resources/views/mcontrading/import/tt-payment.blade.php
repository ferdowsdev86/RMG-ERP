@extends('commercial.layout')
@section('title', 'MCON Trading')
@section('main-content')
<div class="main-content">
    <div class="main-content-inner">
        <div class="breadcrumbs ace-save-state" id="breadcrumbs">
            <ul class="breadcrumb">
                <li>
                    <i class="ace-icon fa fa-home home-icon"></i>
                    <a href="#">MCON Trading</a>
                </li>
                <li>
                    <a href="#">TT Payment</a>
                </li>
                <li class="active">List</li>
                <li class="top-nav-btn">
                    
                </li>
            </ul><!-- /.breadcrumb -->
        </div>
        
        <mcontrading-tt-payment :attrs="{{ json_encode($data) }}">
    </div>
</div>
@endsection