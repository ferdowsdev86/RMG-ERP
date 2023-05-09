@extends('commercial.layout')
@section('title', 'Edit Oracle Cash Incentive')
@section('main-content')
<div class="main-content">
    <div class="main-content-inner">
        <div class="breadcrumbs ace-save-state" id="breadcrumbs">
            <ul class="breadcrumb">
                <li>
                    <i class="ace-icon fa fa-home home-icon"></i>
                    <a href="#"> Commercial </a>
                </li>
                <li class="active">Edit Oracle Cash Incentive</li>
            </ul><!-- /.breadcrumb -->
        </div>

        @include('inc/message')

        <oracle-cash-incentive-edit  :attributes="{{ json_encode($data) }}" />
    </div>
</div>

@endsection
