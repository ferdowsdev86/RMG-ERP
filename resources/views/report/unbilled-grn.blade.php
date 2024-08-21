@extends('bill-tracking.layout')
@section('title', 'Supplier GRN List')
@push('css')
<style type="text/css">
.form-card-details {
    max-height: calc(100vh - 30px); overflow-y: auto;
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
                    <a href="#">Report</a>
                </li>
                <li>
                    <a href="#">{{ $title }} GRN</a>
                </li>
            </ul>
        </div>

        <!-- <unbilled-grn :rspData="{{ json_encode($data) }}"> -->
        <div class="card">
            <div class="card-header d-flex align-items-center justify-content-between">
                <h3 class="card-title">Supplier GRN Ledger</h3> 
                <div class="card-tools">
                    <!-- <button type="button" onclick="excel_export('unbilled-grn-list', 'unbilled-grn-table')" class="btn btn-sm btn-info hidden-print" data-toggle="tooltip" data-placement="top" title="" data-original-title="Excel Download" style="font-size: 14px">
                        <i class="fa fa-file-excel-o"></i>
                    </button> -->
                </div>
            </div>
            <div class="card-body">
                <form>
                    <div class="row mb-4">
                        <div class="col-md-3">
                            <label>Supplier</label>
                            <select class="form-control" name="sup">
                                <option value="">Selct Supplier</option>
                                @foreach($suppliers as $supplier)
                                <option value="{{ $supplier->id }}" @if($sup == $supplier->id) selected @endif>{{ $supplier->name.' | '. $supplier->code }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-2">
                            <label>From Date</label>
                            <input name="fdt" value="{{ $fdt }}" type="date" placeholder="From Date" class="form-control">
                        </div>
                        <div class="col-md-2">
                            <label>To Date</label>
                            <input name="tdt" value="{{ $tdt }}" type="date" placeholder="To Date" class="form-control">
                        </div>
                        <!-- <div class="col-md-2">
                            <label>Bill Status</label>
                            <select class="form-control" name="bsts">
                                <option value="">Selct</option>
                                <option value="1" @if($sts == 1) selected @endif>Submitted</option>
                                <option value="0" @if($sts == 0) selected @endif>Not Submitted</option>
                            </select>
                        </div> -->
                        <div class="col-md-2">
                            <label>Audit Status</label>
                            <select class="form-control" name="bsts">
                                <option value="">Select</option>
                                <option value="0" @if($bsts == '0') selected @endif>Pending</option>
                                <option value="1" @if($bsts == 1) selected @endif>Send to Audit</option>
                                <option value="2" @if($bsts == 2) selected @endif>Audited</option>
                                <option value="3" @if($bsts == 3) selected @endif>Rejected by Audit</option>
                            </select>
                        </div>
                        <div class="col-md-2"><br>
                            <button class="btn btn-primary"><i class="fa fa-search"></i></button>
                            @if($sup || $fdt || $tdt)
                            <a href="{{ url('accounting/supplier-grn-ledger') }}" class="btn btn-danger"><i class="fa fa-times-circle"></i></a>
                            @endif
                        </div>
                    </div>    
                </form>
                
                @if($sts == 'unb')
                <div class="row mb-4">
                    <div class="col-md-12">
                        <div class="table-responsive">
                            <table class="table table-bordered DataTable" id="unbilled-grn-table">
                                <thead>
                                    <tr class="text-center">
                                        <th>SL</th>
                                        <th>Supplier</th>
                                        <th>PO No</th>
                                        <th>GRN No</th>
                                        <th>GRN Date</th>
                                        <th>GRN Value</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($data as $k => $ftc)
                                    <tr>
                                        <td class="text-center">{{ $k + 1 }}</td>                                        
                                        <td>{{ $ftc->supplier.' ('.$ftc->sup_id.')' }}</td>
                                        <td>{{ $ftc->po_no }}</td>
                                        <td class="text-center">{{ $ftc->grn_no }}</td>
                                        <td class="text-center">{{ $ftc->grn_date }}</td>
                                        <td class="text-right">{{ number_format($ftc->grn_value, 2) }}</td>
                                    </tr>
                                    @endforeach
                                </tbody>
                                <thead>
                                    <tr class="text-center">
                                        <th></th>
                                        <th></th>
                                        <th></th>
                                        <th></th>
                                        <th class="text-right">Total</th>
                                        <th class="text-right">{{ number_format($data->sum('grn_value'), 2) }}</th>
                                    </tr>
                                </thead>
                            </table>
                        </div>
                    </div>
                </div>
                @else
                <div class="row mb-4">
                    <div class="col-md-12">
                        <div class="table-responsive">
                            <table class="table table-bordered DataTable" id="unbilled-grn-table">
                                <thead>
                                    <tr class="text-center">
                                        <th>SL</th>
                                        <th>Supplier</th>
                                        <th>PO No</th>                                        
                                        <th>Bill No</th>
                                        <th>Bill Date</th>
                                        <th>Bill Status</th>
                                        <th>Audit Status</th>
                                        <th>GRN No</th>
                                        <th>GRN Date</th>
                                        <th>GRN Value</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($data as $k => $ftc)
                                    <tr>
                                        <td class="text-center">{{ $k + 1 }}</td>                                        
                                        <td>{{ $ftc->supplier.' ('.$ftc->sup_id.')' }}</td>
                                        <td>{{ $ftc->po_no }}</td>
                                        <td class="text-center">{{ $ftc->bill_no }}</td>
                                        <td class="text-center">{{ $ftc->bill_date }}</td>
                                        <td class="text-center">
                                        @if($ftc->bill_status == 1)
                                            <label class="badge badge-success">Submitted</label>
                                        @else 
                                        <label class="badge badge-danger">Not Submitted</label>
                                        @endif
                                        </td>
                                        <td class="text-center">
                                        @if($ftc->bm_status == 0) 
                                            <label class="badge badge-danger">Pending</label>
                                        @elseif($ftc->bm_status == 1) 
                                            <label class="badge badge-warning">Sent to Audit</label>
                                        @elseif($ftc->bm_status == 2) 
                                            <label class="badge badge-success">Audited</label>
                                        @elseif($ftc->bm_status == 3) 
                                            <label class="badge badge-warning">Rejected by Audit</label>
                                        @endif
                                        </td>
                                        <td class="text-center">{{ $ftc->grn_no }}</td>
                                        <td class="text-center">{{ $ftc->grn_date }}</td>
                                        <td class="text-right">{{ number_format($ftc->grn_value, 2) }}</td>
                                    </tr>
                                    @endforeach
                                </tbody>
                                <thead>
                                    <tr class="text-center">
                                        <th></th>
                                        <th></th>
                                        <th></th>
                                        <th></th>
                                        <th></th>
                                        <th></th>
                                        <th></th>
                                        <th></th>
                                        <th class="text-right">Total</th>
                                        <th class="text-right">{{ number_format($data->sum('grn_value'), 2) }}</th>
                                    </tr>
                                </thead>
                            </table>
                        </div>
                    </div>
                </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection

@push('js')
<link rel="stylesheet" href="{{asset('assets/js/jquery-confirm/jquery-confirm.min.css')}}" />
<script src="{{asset('assets/js/jquery-confirm/jquery-confirm.min.js')}}"></script>

<link rel="stylesheet" href="https://cdn.datatables.net/2.1.4/css/dataTables.dataTables.min.css">
<script src="https://cdn.datatables.net/2.1.4/js/dataTables.min.js"></script>
<style>
th, td{
    vertical-align: middle !important;
}
th{
    text-align: center !important;
}
</style>
<script type="text/javascript">
$(document).ready(function(){
    $('body').addClass('sidebar-main');

    $('.DataTable').DataTable({
        "lengthMenu": [250, 1000, 5000, 'all'],
        "lengthChange": false
    });
});
</script>
@endpush