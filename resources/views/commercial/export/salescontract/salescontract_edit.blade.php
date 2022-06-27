@extends('commercial.layout')
@section('title', 'Sales Contract Edit')
@push('css')
    <style>
    </style>
@endpush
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
                <li class="active">Sales Contract Edit</li>
                <li class="top-nav-btn">
                    <button type="button" onclick="location.href='/commercial/export/sales_contract/sales_contract_list'"
                        class="inline btn btn-primary btn-xs" data-toggle="tooltip" data-placement="top" title="Sales Contract List">
                        <i class="fa fa-list"></i>
                    </button>
                </li>
            </ul><!-- /.breadcrumb -->
        </div>
        @include('inc/message')
        <sales-contact-edit :data="{{ json_encode($data) }}"/>
        <!-- PAGE CONTENT ENDS -->
    </div>
</div><!-- /.page-content -->


@endsection
@push('js')
    <script type="text/javascript">
    </script>
@endpush
