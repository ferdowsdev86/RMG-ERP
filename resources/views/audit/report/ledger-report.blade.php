@extends('audit.layout')
@section('title', 'MBM Accounts')
@section('main-content')
<div class="main-content">
    <div class="main-content-inner no-print">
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
                <li><a href="#">Ledger Report</a></li>
            </ul>
        </div>
    </div>
    <ledger-report :combined_cost_centers="{{ json_encode($combined_cost_centers) }}"></ledger-report>
</div>
@endsection