@extends('store_inventory.layout')
@section('title', 'Issue Pending List')
@section('main-content')
<div class="main-content">
    <div class="main-content-inner">
        <div class="breadcrumbs ace-save-state" id="breadcrumbs">
            <ul class="breadcrumb">
                <li>
                    <i class="ace-icon fa fa-home home-icon"></i>
                    <a href="#"> Store </a>
                </li>
                <li>
                    <a href="#"> Issue </a>
                </li> 
                <li class="active"> Pending List </li>
            </ul><!-- /.breadcrumb --> 
        </div>
        <span id="player" style="z-index: -3; position: absolute; left: 0;"></span>
        @include('inc/message')
        <store-inv-issue-pending :dbdata="{{ json_encode($getRequisition) }}"/>

    </div>
</div>

@push('js')
    <script type="text/javascript">
    
    </script>
@endpush
@endsection