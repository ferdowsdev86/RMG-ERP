@extends('store_inventory.layout')
@section('title', 'Direct Gate In')
@section('main-content')
<div class="main-content">
    <div class="main-content-inner">
        <div class="breadcrumbs ace-save-state" id="breadcrumbs">
            <ul class="breadcrumb">
                <li>
                    <i class="ace-icon fa fa-home home-icon"></i>
                    <a href="#"> Store Inventory</a>
                </li>
                <li class="active"> Direct Gate In </li>
            </ul><!-- /.breadcrumb -->
        </div>
        @include('inc/message')
        <direct-gate-in :dbdata="{{ json_encode($data) }}" />
    </div>
</div>
@endsection