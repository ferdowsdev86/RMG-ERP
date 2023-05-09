@extends('commercial.layout')
@section('title', 'Oracle Cash Incentive Entry')
@section('main-content')
<div class="main-content">
    <div class="main-content-inner">

        <div class="breadcrumbs ace-save-state" id="breadcrumbs">
            <ul class="breadcrumb">
                <li>
                    <i class="ace-icon fa fa-home home-icon"></i>
                    <a href="#"> Commercial </a>
                </li>
                <li class="active">Oracle Cash Incentive</li>
            </ul><!-- /.breadcrumb -->
        </div>


        @include('inc/message')

        <oracle-cash-incentive-entry  :attributes="{{ json_encode($data) }}" />
    </div>
</div>



@endsection
