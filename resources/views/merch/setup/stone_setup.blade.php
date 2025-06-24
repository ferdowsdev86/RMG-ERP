@extends('merch.layout')
@section('title', 'Stone Setup')
@push('css')
<style type="text/css">

</style>
@endpush
@section('main-content')
<div class="main-content">
    <div class="main-content-inner">
        <div class="breadcrumbs ace-save-state" id="breadcrumbs">
            <ul class="breadcrumb">
                <li>
                    <i class="ace-icon fa fa-home home-icon"></i>
                    <a href="#"> Merchandising </a>
                </li> 
                <li>
                    <a href="#"> Setup </a>
                </li>
                <li class="active"> Stone Setup</li>
            </ul><!-- /.breadcrumb --> 
        </div>
    </div>
    <stone-setup>
</div>
@endsection