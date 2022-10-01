@extends('commercial.layout')
@section('title', 'Bill of Entry Submission')
@section('main-content')
    <div class="main-content">
        <div class="main-content-inner">
            <div class="breadcrumbs ace-save-state" id="breadcrumbs">
                <ul class="breadcrumb">
                    <li>
                        <i class="ace-icon fa fa-home home-icon"></i>
                        <a href="#">Commercial</a>
                    </li>
                    <li>
                        <a href="#">Import</a>
                    </li>
                    <li>
                        <a href="#">Bill of Entry Submission</a>
                    </li>
                    <li class="active">List</li>
                </ul>
            </div>
            @include('inc/message')
            <bill-of-entry-submission-list :data="{{ json_encode($data) }}" />
        </div>
    </div>
    <!--main-content-->
@endsection
