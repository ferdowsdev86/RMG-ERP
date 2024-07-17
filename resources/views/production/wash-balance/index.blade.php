@extends('production.layout')
@section('title', 'Wash Balance Update')
@section('main-content')
<div class="main-content">
    <div class="main-content-inner">
        <div class="breadcrumbs ace-save-state" id="breadcrumbs">
            <ul class="breadcrumb">
                <li>
                    <i class="ace-icon fa fa-home home-icon"></i>
                    <a href="#"> Production </a>
                </li>
                <li class="active">Wash Balance Update</li>
            </ul>
        </div>

        @include('inc/message')
        <wash-balance-update :attributes="{{ json_encode($data) }}"/>
    </div>
</div>
@endsection
