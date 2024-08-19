@extends('bill-tracking.layout')
@section('title', 'PO Payment Monitoring')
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
                    <a href="#">PO Payment Monitoring</a>
                </li>
            </ul>
        </div>

        <po-payment-monitoring>
            
        <div class="row">
            <div class="col-lg-12">
                <div class="panel">
                    <div class="card-header mb-2">
                        <h3 class="card-title mb-0">Journal Monitoring Report</h3>
                    </div>
                    <div class="panel-body py-1">
                        <ul class="nav nav-pills mb-2 mt-2" id="pills-tab" role="tablist">
                            <li class="nav-item mr-2">
                                <a class="active nav-link" href="/amendment-monitoring">Amendment Monitoring</a>
                            </li>
                            <li class="nav-item mr-2">
                                <a class="active nav-link" href="/consignment-monitoring">Consignment Monitoring</a>
                            </li>
                            <li class="nav-item mr-2">
                                <a class="active nav-link" href="/import-payment-monitoring">Import Payment Monitoring</a>
                            </li>
                            <li class="nav-item mr-2">
                                <a class="active nav-link" href="/export-receivable">Export Receivable Monitoring</a>
                            </li>
                            <li class="nav-item mr-2">
                                <a class="active nav-link" href="/export-payment-receive">Export Payment Receive Monitoring</a>
                            </li>
                            <li class="nav-item mr-2">
                                <a class="active nav-link" href="/export-discount-monitoring">Export Discount Monitoring</a>
                            </li>
                            <li class="nav-item">
                                <a class="active nav-link" href="/local-purchase-monitoring">Local Purchase Monitoring</a>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('js')
<link rel="stylesheet" href="{{asset('assets/js/jquery-confirm/jquery-confirm.min.css')}}" />
<script src="{{asset('assets/js/jquery-confirm/jquery-confirm.min.js')}}"></script>
<script type="text/javascript">
$(document).ready(function(){
    $('body').addClass('sidebar-main');
});

function ShowTransactionSource(id) {
    $.dialog({
        title: 'Transaction Source',
        content: 'url:{{ url('accounting/entries') }}/'+id+'?source',
        animation: 'scale',
        columnClass: 'medium',
        closeAnimation: 'scale',
        backgroundDismiss: true,
    });
}
</script>
@endpush