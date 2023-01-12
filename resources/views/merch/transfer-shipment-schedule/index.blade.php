@extends('merch.layout')
@section('title', 'Export Shipment Schedule')

@section('main-content')
<div class="main-content">
    <div class="main-content-inner"> 
        <div class="breadcrumbs ace-save-state" id="breadcrumbs">
            <ul class="breadcrumb">
                <li>
                    <i class="ace-icon fa fa-home home-icon"></i>
                    <a href="#"> Merchandising </a>
                </li> 
                <li class="active"> Export Shipment Schedule </li>
                <!-- <li class="top-nav-btn">
                    <a data-toggle="tooltip" data-placement="top" title="" data-original-title="Sent Commercial List"  class="btn btn-sm btn-primary text-white" href="{{ url('merch/transfer-shipment-schedule/sent-commercial') }}"><i class="las la-list"></i>Sent Commercial List</a>
                </li> -->
            </ul>
        </div>
        <transfer-shipment-schedule :attributes="{{ json_encode($data) }}" />
    </div>
</div>
@endsection

@push('js')
<script type="text/javascript">
$(document).ready(function(){
    $('body').addClass('sidebar-main');
});
</script>
@endpush