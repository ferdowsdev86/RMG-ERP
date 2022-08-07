@extends('compliance.layout')
@section('title', 'Transaction')

@section('main-content')
<div class="main-content">
    <div class="main-content-inner">
        <div class="breadcrumbs ace-save-state" id="breadcrumbs">
            <ul class="breadcrumb">
                <li>
                    <i class="ace-icon fa fa-home home-icon"></i>
                    <a href="#">Document Management</a>
                </li> 
                <li>
                    <a href="#">Transaction</a>
                </li> 
               
            </ul><!-- /.breadcrumb --> 
        </div>
        @include('inc/message')
        <compliance-item-transaction :attributes="{{ json_encode($data) }}" />

    </div>
</div>
@endsection