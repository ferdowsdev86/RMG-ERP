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
                <li><a href="#">Chart of Accounts</a></li>
            </ul>
        </div>
    </div>
    <audit-coa></audit-coa>
</div>
@endsection