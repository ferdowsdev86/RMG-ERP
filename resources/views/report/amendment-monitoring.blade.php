@extends('bill-tracking.layout')
@section('title', 'Amendment Monitoring')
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
                    <a href="#">Amendment Monitoring</a>
                </li>
            </ul>
        </div>
        <amendment-monitoring :fdt="{{ json_encode($fdt) }}" :lc_number="{{ json_encode($lc_number) }}" :tdt="{{ json_encode($tdt) }}" :attributes="{{ json_encode($data) }}" />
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
