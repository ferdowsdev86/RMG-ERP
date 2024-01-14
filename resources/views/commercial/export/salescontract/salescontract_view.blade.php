@extends('commercial.layout')
@section('title', 'Sales Contract View')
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
                <li class="active">Sales Contract View</li>
                <li class="top-nav-btn">
                    <a href="/commercial/export/sales_contract/sales_contract_view/{{$data['sales']->id}}?excel=download"
                        class="inline btn btn-success btn-xs" data-toggle="tooltip" data-placement="top" title="Download Excel">
                        <i class="fa fa-file-excel-o"></i>
                    </a>
                    <button type="button" onclick="location.href='/commercial/export/sales_contract/sales_contract_list'"
                        class="inline btn btn-primary btn-xs" data-toggle="tooltip" data-placement="top" title="Sales Contract List">
                        <i class="fa fa-list"></i>
                    </button>
                </li>
            </ul><!-- /.breadcrumb -->
        </div>
        @include('inc/message')
        <sales-contact-view :data="{{ json_encode($data) }}"/>
        <!-- PAGE CONTENT ENDS -->
    </div>
</div><!-- /.page-content -->


@endsection
@push('js')
    <script type="text/javascript">
    </script>
@endpush
