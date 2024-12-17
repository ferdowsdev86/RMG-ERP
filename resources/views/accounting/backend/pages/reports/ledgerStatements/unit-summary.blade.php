
@extends('accounting.backend.layouts.master-layout')
@section('title', config('app.name', 'laravel'). ' | Unit Summary')
@section('page-css')
<style type="text/css">
    .col-form-label{
        font-size: 14px;
        font-weight: 600;
    }
    .select2-container{
        width: 100% !important;
    }

    .select2-container--default .select2-results__option[aria-disabled=true]{
        color: black !important;
        font-weight:  bold !important;
    }
</style>
@endsection
@section('main-content')
<div class="main-content">
    <div class="main-content-inner">
        <div class="breadcrumbs ace-save-state no-print" id="breadcrumbs">
            <ul class="breadcrumb">
                <li>
                    <i class="ace-icon fa fa-home home-icon"></i>
                    <a href="{{  route('pms.dashboard') }}">{{ __('Home') }}</a>
                </li>
                <li><a href="#">PMS</a></li>
                <li class="active">Accounts</li>
                <li class="active">Unit Summary</li>
            </ul>
        </div>

        <div class="card card-primary">
            <div class="card-header">
                <h3 class="card-title float-left mb-0">Unit Summary</h3>
                <div class="card-tools float-right">
                    <a href="javascript:" class="btn btn-primary btn-sm no-print" onclick="print();">Print</a>
                    <a href="{{ url('accounting/cash-point-employee-ledger?report_type=emp_summary&pdf=1&fdt='.$from.'&tdt='.$to) }}" class="btn btn-success btn-sm no-print">PDF</a>
                </div>
            </div>
            <div class="card-body">
                <h3>{{ $date }}</h3>
                <table class="table table-bordered export-table mb-0">
                    <thead>
                        <tr class="bg-aliceblue text-center">
                            <th>Unit</th>
                            <th>Debit</th>
                            <th>Credit</th>
                        </tr>    
                    </thead>
                    <tbody>
                    @foreach($qry as $ftc)
                    <tr>   
                        <td>{{ $ftc->coa }}</td>
                        <td class="text-right" width="150">{{ $ftc->dr }}</td>
                        <td class="text-right" width="150">{{ $ftc->cr }}</td>
                    </tr>
                    @endforeach    
                    </tbody>                    
                    <tfoot>
                        <tr>   
                            <th class="text-right">Total</th>
                            <th class="text-right" width="150">{{ $qry->sum('dr') }}</th>
                            <th class="text-right" width="150">{{ $qry->sum('cr') }}</th>
                        </tr>    
                    </tfoot>                    
                </table>
            </div>
        </div>
    </div>
</div>
@endsection

<style>
.bg-aliceblue{
    background: aliceblue;
}
.bg-lightgreen{
    background: lightgreen;
}
@media print{
    footer, .no-print{
        display: none !important;
    }
}
</style>