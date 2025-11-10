@extends('audit.layout')
@section('title', 'MBM Accounts')
@section('main-content')
<div class="main-content">
    <div class="main-content-inner">
        <div class="breadcrumbs ace-save-state" id="breadcrumbs">
            <ul class="breadcrumb">
                <li>
                    <i class="ace-icon fa fa-home home-icon"></i>
                    <a href="#">MBM Accounts</a>
                </li>
                <li>
                    <i class="ace-icon fa fa-book"></i>
                    <a href="#">Report</a>
                </li>
                <li><a href="#">Trial Balance</a></li>
            </ul>
        </div>
    </div>
    <trial-balance :units="{{ json_encode($units) }}" :current_date="{{ json_encode($current_date) }}" />
</div>
@endsection