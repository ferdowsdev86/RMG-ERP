@extends('pms.backend.layouts.master-layout')
@section('title', 'Supplier Aging Report')

@push('css')
<style type="text/css">
.form-card-details {
    max-height: calc(100vh - 30px); overflow-y: auto;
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

@section('main-content')
<div class="main-content">
    <div class="main-content-inner">
        <div class="breadcrumbs ace-save-state" id="breadcrumbs">
            <ul class="breadcrumb">
                <li>
                    <i class="ace-icon fa fa-home home-icon"></i>
                    <a href="#"> Finance</a>
                </li>
                <li>
                    <a href="#"> Supplier Aging Report</a>
                </li>

            </ul>
        </div>
        <supplier-aging-report :get_suppliers="{{ json_encode($get_suppliers) }}" :supplier_data="{{ json_encode($supplier_data) }}" :rslt="{{ json_encode($rslt) }}" :unit_summary_total="{{ json_encode($unit_summary_total) }}" :unit_summary="{{ json_encode($unit_summary) }}" :total="{{ json_encode($total) }}" :units="{{ json_encode($units) }}">
    </div>
</div>
@endsection