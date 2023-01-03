@extends('merch.layout')
@section('title', 'Style Sample List')
@section('main-content')
    @push('css')
        <style>
            a[href]:after {
                content: none !important;
            }

            thead {
                display: table-header-group;
            }

            th {
                font-size: 12px;
                font-weight: bold;
            }

            #example th:nth-child(3) input {
                width: 90% !important;
            }

            #example th:nth-child(5) input {
                width: 90% !important;
            }

            #example th:nth-child(4) input {
                width: 90% !important;
            }

            #example th:nth-child(6) select {
                width: 90% !important;
            }

            #example th:nth-child(7) input {
                width: 90% !important;
            }

            #example th:nth-child(8) input {
                width: 90% !important;
            }

            #example th:nth-child(9) input {
                width: 80% !important;
            }


            .text-warning {
                color: #c49090 !important;
            }

            table.dataTable thead > tr > td.sorting, table.dataTable thead > tr > td.sorting_asc, table.dataTable thead > tr > td.sorting_desc, table.dataTable thead > tr > th.sorting, table.dataTable thead > tr > th.sorting_asc, table.dataTable thead > tr > th.sorting_desc {
                padding-right: 16px;
            }

            .dropdown-menu {
                min-width: 60px !important;
            }

            .dropdown-toggle::after {
                display: none;
                content: "none";
            }
        </style>
    @endpush
    <div class="main-content">
        <div class="main-content-inner">
            <div class="col">
                <div class="breadcrumbs ace-save-state" id="breadcrumbs">
                    <ul class="breadcrumb">
                        <li>
                            <i class="ace-icon fa fa-home home-icon"></i>
                            <a href="#">Merchandising</a>
                        </li>
                        <li>
                            <a href="#">Style</a>
                        </li>
                        <li class="active">Style Sample List</li>
                        <li class="top-nav-btn">
                            <a class="btn btn-sm btn-primary" href="{{ url('mkt/style-sample/create') }}"
                               data-toggle="tooltip" data-placement="top" title=""
                               data-original-title="New Style"><i class="las la-plus"></i></a>
                        </li>
                    </ul><!-- /.breadcrumb -->

                </div>

                <div class="panel">

                    <div class="panel-body">
                        <div class="style_section">
                            <mkt-style-sample-list :style_info_samples="{{ json_encode($styleInfoSamples) }}"></mkt-style-sample-list>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection



