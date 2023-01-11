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
                <li > Export Shipment Schedule </li>

                <li class="active">Sent Commercial</li>
               
            </ul>
        </div>
        <transfer-shipment-schedule-sent-commercial :attributes="{{ json_encode($data) }}" />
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