@extends('mcontrading.layout')
@section('title', 'MCON Trading')
@section('main-content')
<div class="main-content">
    <div class="main-content-inner">
        <div class="breadcrumbs ace-save-state" id="breadcrumbs">
            <ul class="breadcrumb">
                <li>
                    <i class="ace-icon fa fa-home home-icon"></i>
                    <a href="#">MCon Trading</a>
                </li>
                <li>
                    <a href="#">PI</a>
                </li>
                <li class="active">List</li>
            </ul><!-- /.breadcrumb -->
        </div>
        
        <mcontrading-pi :attributes="{{ json_encode($data) }}"/>
    </div>
</div>
@endsection