@extends('commercial.layout')
@section('title', 'Shipment Schedule List')
@section('main-content')
<div class="main-content">
    <div class="main-content-inner">

        <div class="breadcrumbs ace-save-state" id="breadcrumbs">
            <ul class="breadcrumb">
                <li>
                    <i class="ace-icon fa fa-home home-icon"></i>
                    <a href="#">Commercial</a>
                </li>
                <li>
                    <a href="#">Export </a>
                </li>
                <li class="active">Shipment Schedule List</li>
            </ul><!-- /.breadcrumb -->
        </div>
        @include('inc/message')
        <shipment-schedule-list :attributes="{{ json_encode($data) }}"/>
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

