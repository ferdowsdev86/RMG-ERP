@extends('mcontrading.layout')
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
                    <a href="#">Invoice</a>
                </li>
                <li class="active">List</li>
                <li class="top-nav-btn">
                    
                </li>
            </ul><!-- /.breadcrumb -->
        </div>
        
        <mcontrading-invoice-list :attrs="{{ json_encode($data) }}">
    </div>
</div>
@endsection

<style>
.invoice-list{
    background-color: #ffffff;
    border-radius: 25px;
}
.invoice-list a{
    color: #089bab !important;
}
</style>