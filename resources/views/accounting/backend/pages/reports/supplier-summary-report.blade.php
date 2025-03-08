@extends('pms.backend.layouts.master-layout')
@section('title', 'Supplier Summary Report')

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
                    <a href="#"> Supplier Summary Report</a>
                </li>

            </ul>
        </div>
        <div class="card radius-10">
            <div class="card-header">
                <h3 class="card-title mb-0">Supplier Summary Report</h3>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-lg-10">
                        <form action="{{ url('accounting/supplier-ledger-summary') }}">
                            <div class="row">
                                <div class="col-lg-2">
                                    <label class="custom-input-label">From Date</label>
                                    <input type="date" name="fdt" class="form-control">                                    
                                </div>
                                <div class="col-lg-2">
                                    <label class="custom-input-label">To Date</label>
                                    <input type="date" name="tdt" class="form-control">                                    
                                </div>
                                <div class="col-md-2">
                                    <label class="custom-input-label">Unit</label>
                                    <select class="form-control" name="unit">
                                        <option value="">Select Unit</option>
                                        @foreach($units as $unit)
                                        <option value="{{ $unit->hr_unit_id }}">{{ $unit->hr_unit_short_name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-md-3">
                                    <label class="custom-input-label">Ledger</label>
                                    <select class="form-control" name="coa">
                                        <option value="">Select Ledger</option>
                                        @foreach($coas as $coa)
                                        <option value="{{ $coa->coa_id }}">{{ $coa->coa->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-lg-2"><br>
                                    <button class="btn btn-primary">Search</button>
                                </div>
                            </div>
                        </form>
                    </div>
                    <div class="col-lg-2 text-right">
                        <a href="javascript:" onclick="html_table_to_excel('supplier-ledger-summary')">Download</a>
                    </div>
                </div>
                <div class="row">
                    <div class="col-lg-12">
                        <div class="table-responsive">
                            <table class="table table-bordered" id="dataTable">
                                <thead>
                                    <tr class="text-center">
                                        <th class="py-0">Sl</th>
                                        <th class="py-0">Supplier</th>
                                        <th class="py-0">Opening Balanace</th>
                                        <th class="py-0">Debit</th>
                                        <th class="py-0">Credit</th>
                                        <th class="py-0">Closing Balance</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($qry as $ftc)
                                    <tr>
                                        <td class="text-center">{{ $ftc->sl }}</td>
                                        <td>{{ $ftc->name }}</td>
                                        <td class="text-right">{{ $ftc->ob < 0 ? '('.$ftc->ob.')' : $ftc->ob }}</td>
                                        <td class="text-right">{{ $ftc->dr }}</td>
                                        <td class="text-right">{{ $ftc->cr }}</td>
                                        <td class="text-right">{{ $ftc->cb < 0 ? '('.-$ftc->cb.')' : $ftc->cb }}</td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection