@extends('accounting.backend.layouts.master-layout')
@section('title', 'Bank Fund Flow Summary')
@section('main-content')
<div class="main-content">
    <div class="main-content-inner">
        <div class="breadcrumbs ace-save-state" id="breadcrumbs">
            <ul class="breadcrumb">
                <li>
                    <i class="ace-icon fa fa-dollar"></i>
                    <a href="#">Finance</a>
                </li>
                <li>
                    <a href="#">Bank Fund Flow Summary</a>
                </li>
            </ul>
        </div>
    </div>
    <bank-fund-flow-summary :attrs='@json($data)'>
</div>
@endsection

@push('css')
<style type="text/css">
td, th {
    vertical-align: middle !important;
}
.bg-aliceblue{
    background: aliceblue;
}
.bg-lightblue{
    background: lightblue;
}
.double-underline{
    text-decoration-line: underline;
    text-decoration-style: double;
}
</style>
<link href="{{ asset('css/vuetify.min.css') }}" rel="stylesheet">
@endpush