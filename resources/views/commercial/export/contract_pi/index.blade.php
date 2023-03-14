@extends('commercial.layout')
@section('title', 'Contract PI')

@section('main-content')
<div class="main-content">
    <div class="main-content-inner">
        <div class="breadcrumbs ace-save-state" id="breadcrumbs">
            <ul class="breadcrumb">
                <li>
                    <i class="ace-icon fa fa-home home-icon"></i>
                    <a href="#"> Commercial </a>
                </li>
                <li class="active">Contract PI </li>
            </ul>
        </div>
        <export-contract-pi :attributes="{{ json_encode($data) }}" />
    </div>
</div>
@endsection

