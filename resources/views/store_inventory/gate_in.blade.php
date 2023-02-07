@extends('store_inventory.layout')
@section('title', 'Gate In List')
@section('main-content')
    <div class="main-content">
        <div class="main-content-inner">
            <div class="breadcrumbs ace-save-state" id="breadcrumbs">
                <ul class="breadcrumb">
                    <li>
                        <i class="ace-icon fa fa-home home-icon"></i>
                        <a href="#">Store</a>
                    </li>
                    <li>
                        <a href="#">Gate In</a>
                    </li>
                    <li class="active">List</li>
                </ul><!-- /.breadcrumb -->
            </div>
            @include('inc/message')
{{--            <gate-in :data="{{ json_encode($data) }}"/>--}}
            <gate-in/>
        </div>
    </div><!--main-content-->
@endsection
