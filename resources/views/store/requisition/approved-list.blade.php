@extends('store.layout')
@section('title', 'Approval Requisition List')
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
                    <a href="#"> Requisition </a>
                </li>
                <li class="active"> Approved List </li>

            </ul><!-- /.breadcrumb -->
        </div>
        @include('inc/message')
        <store-requisition-approval :dbdata="{{ json_encode($data['items']) }}" :approvedlist="{{json_encode($data['approvedList'])}}" />

    </div>
</div>

@push('js')
    <script type="text/javascript">

    </script>
@endpush
@endsection
