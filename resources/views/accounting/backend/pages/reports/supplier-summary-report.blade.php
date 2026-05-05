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
.table td, .table th{
    vertical-align: middle !important;
}
.custom-input-label{
    position: absolute;
    top: 1px;
    left: 25px;
    z-index: 999;
    background: #FFF;
    color: cadetblue;
    font-weight: 500;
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
            <div class="card-header py-2">
                <h4 class="card-title mb-0 font-weight-bold"><i class="fa fa-book"></i> Supplier Summary Report</h4>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-lg-10">
                        <form action="{{ url('accounting/supplier-ledger-summary') }}">
                            <div class="row">
                                <div class="col-lg-2">
                                    <label class="custom-input-label">From Date</label>
                                    <input type="date" name="fdt" class="form-control" value="{{ $fdt }}">                                    
                                </div>
                                <div class="col-lg-2">
                                    <label class="custom-input-label">To Date</label>
                                    <input type="date" name="tdt" class="form-control" value="{{ $tdt }}">                                    
                                </div>
                                <div class="col-md-3">
                                    <label class="custom-input-label">Unit</label>
                                    <select class="form-control" multiple name="unit[]">
                                        <option value="">Select Unit</option>
                                        @foreach($units as $unit_ftc)
                                        <option value="{{ $unit_ftc->hr_unit_id }}" @if($unit == $unit_ftc->hr_unit_id) selected @endif>
                                            {{ $unit_ftc->hr_unit_short_name }}
                                        </option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-md-3">
                                    <label class="custom-input-label">Ledger</label>
                                    <select class="form-control" name="coa">
                                        <option value="">Select Ledger</option>
                                        @foreach($coas as $coa_ftc)
                                        <option value="{{ $coa_ftc->id }}" @if($coa == $coa_ftc->id) selected @endif>
                                            [{{ $coa_ftc->code }}] {{ $coa_ftc->name }}
                                        </option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-lg-2">
                                    <button class="btn btn-primary"><i class="fa fa-search"></i></button>
                                    <a href="{{ url('accounting/supplier-ledger-summary') }}" class="btn btn-danger">
                                        <i class="fa fa-times-circle"></i>
                                    </a>
                                </div>
                            </div>
                            <div class="row mt-0">
                                <div class="col-lg-2">
                                    <label class="mb-0">
                                        <input type="checkbox" name="fcl" @if($fcl == 'on') checked @endif> FCL Customer
                                    </label>
                                </div>
                            </div>
                        </form>
                    </div>
                    <div class="col-lg-2 text-right">
                        <a href="javascript:" onclick="html_table_to_excel('supplier-ledger-summary')" class="btn btn-primary">
                            <i class="fa fa-download"></i>
                        </a>
                    </div>
                </div>
                <div class="row">
                    <div class="col-lg-12">
                        <div class="table-responsive">
                            <table class="table table-bordered" id="dataTable">
                                <thead>
                                    @if($unit_names)
                                    <tr class="text-center">
                                        <th class="py-0" colspan="8"><h3>{{ $unit_names }}</h3></th>
                                    </tr>
                                    @endif
                                    <tr class="text-center">
                                        <th class="py-0" rowspan="2">Sl</th>
                                        <th class="py-0" rowspan="2">Supplier</th>
                                        <th class="py-0" colspan="2">Opening Balanace</th>
                                        <th class="py-0" colspan="2">Transaction During the Period</th>
                                        <th class="py-0" colspan="2">Closing Balance</th>
                                    </tr>
                                    <tr class="text-center">
                                        <th class="py-0">Dr</th>
                                        <th class="py-0">Cr</th>
                                        <th class="py-0">Dr</th>
                                        <th class="py-0">Cr</th>
                                        <th class="py-0">Dr</th>
                                        <th class="py-0">Cr</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @php 
                                    $total_ob_dr = $total_ob_cr = $total_dr = $total_cr = $total_cb_dr = $total_cb_cr = $sl = 0;
                                    @endphp
                                    @foreach($qry as $ftc)
                                    @php 
                                    $total_ob_dr += $ftc['ob'] > 0 ? $ftc['ob'] : 0;
                                    $total_ob_cr += $ftc['ob'] < 0 ? -$ftc['ob'] : 0;
                                    $total_dr += $ftc['dr'];
                                    $total_cr += $ftc['cr'];
                                    $total_cb_dr += $ftc['cb'] > 0 ? $ftc['cb'] : 0;
                                    $total_cb_cr += $ftc['cb'] < 0 ? -$ftc['cb'] : 0;
                                    @endphp
                                    <tr>
                                        <td class="text-center">{{ ++$sl }}</td>
                                        <td>
                                            <a target="_blank" href="/pms/accounts/supplier-ledgers?unit_ids={{$unit_ids}}&from_date={{$fdt}}&to_date={{$tdt}}&supplier_id_and_type={{$ftc['id']}}&coa={{$coa}}">
                                                {{$ftc['name']}}
                                            </a>
                                        </td>
                                        <td class="text-right">
                                            {{ $ftc['ob'] > 0 ? number_format((int) $ftc['ob']) : 0 }}
                                        </td>
                                        <td class="text-right">
                                            {{ $ftc['ob'] < 0 ? number_format((int) -$ftc['ob']) : 0}}
                                        </td>
                                        <td class="text-right">{{ number_format((int) $ftc['dr']) }}</td>
                                        <td class="text-right">{{ number_format((int) $ftc['cr']) }}</td>
                                        <td class="text-right">
                                            {{ $ftc['cb'] > 0 ? number_format((int) $ftc['cb']) : 0 }}
                                        </td>
                                        <td class="text-right">
                                            {{ $ftc['cb'] < 0 ? number_format((int) -$ftc['cb']) : 0 }}
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                                <tfoot>
                                    <tr class="text-right">
                                        <th class="py-0"></th>
                                        <th class="py-0">Total</th>
                                        <th class="py-0">{{ number_format((int) $total_ob_dr) }}</th>
                                        <th class="py-0">{{ number_format((int) $total_ob_cr) }}</th>
                                        <th class="py-0">{{ number_format((int) $total_dr) }}</th>
                                        <th class="py-0">{{ number_format((int) $total_cr) }}</th>
                                        <th class="py-0">{{ number_format((int) $total_cb_dr) }}</th>
                                        <th class="py-0">{{ number_format((int) $total_cb_cr) }}</th>
                                        <th></th>
                                    </tr>
                                    <tr class="text-right">
                                        <th class="py-0"></th>
                                        <th class="py-0">Closing Balance</th>
                                        <th class="py-0">
                                            {{ number_format((int) ($total_ob_dr - $total_ob_cr) > 0 ? $total_ob_dr - $total_ob_cr : 0) }}
                                        </th>
                                        <th class="py-0">
                                            {{ number_format((int) ($total_ob_cr - $total_ob_dr) > 0 ? $total_ob_cr - $total_ob_dr : 0) }}
                                        </th>
                                        <th class="py-0">{{ number_format((int) $total_dr) }}</th>
                                        <th class="py-0">{{ number_format((int) $total_cr) }}</th>
                                        <th class="py-0">
                                            {{ number_format((int) ($total_cb_dr - $total_cb_cr) > 0 ? $total_cb_dr - $total_cb_cr : 0) }}
                                        </th>
                                        <th class="py-0">
                                            {{ number_format((int) ($total_cb_cr - $total_cb_dr) > 0 ? $total_cb_cr - $total_cb_dr : 0) }}
                                        </th>
                                        <th></th>
                                    </tr>
                                </tfoot>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection