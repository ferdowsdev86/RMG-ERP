@extends('commercial.layout')
@section('title', 'Cash Incentive')
@section('main-content')
<div class="main-content">
    <div class="main-content-inner">

        <div class="breadcrumbs ace-save-state" id="breadcrumbs">
            <ul class="breadcrumb">
                <li>
                    <i class="ace-icon fa fa-home home-icon"></i>
                    <a href="#"> Commercial </a>
                </li>
                <li class="active"> Cash Incentivee</li>
            </ul><!-- /.breadcrumb -->
        </div>


        @include('inc/message')

        <cash-incentive-entry  :attributes="{{ json_encode($data) }}" />
    </div>
</div>



@endsection
