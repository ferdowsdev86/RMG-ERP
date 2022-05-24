@extends('merch.layout')
@section('title', 'Quick Costing view')
@push('css')
    <style type="text/css">
        @media print {}

    </style>
@endpush
@section('main-content')
    <div class="main-content">
        <div class="main-content-inner">
            <div class="breadcrumbs ace-save-state" id="breadcrumbs">
                <ul class="breadcrumb">
                    <li>
                        <a href="/"><i class="ace-icon fa fa-home home-icon"></i> Merchandising</a>
                    </li>
                    <li>
                        <a href="#">Quick Costing</a>
                    </li>
                    <li class="active">Quick Costing View</li>
                </ul><!-- /.breadcrumb -->

            </div><!-- /* breadcrumbs */ -->
            @php
                dd($data);
            @endphp

            <div class="page-content" id="printMe">
                <div class="panel">
                    <div class="panel-body">
                        <div class="container">
                            <b>Quick Costing Information</b>
                            <hr>
                            <div id="cost_template">
                                <div class="row">
                                    <div class="col">
                                        Name : {{ $data->name }}
                                    </div>
                                    <div class="col">
                                        Total Fob : {{ $data->total_fob }}
                                    </div>
                                    <div class="col">
                                        Total Confirm Fob : {{ $data->total_confirm_fob }}
                                    </div>
                                    <div class="col">
                                        Confirm Date : {{ $data->confirm_date }}
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col">
                                        Remarks : {{ $data->remarks }}
                                    </div>
                                </div>
                            </div>


                        </div>
                    </div>
                    <!--panel-body-->
                </div>
                <!--main-content-inner-->
            </div>
            <!--end main-content -->










        </div>
    </div>


    @push('js')
        <script type="text/javascript"></script>
    @endpush
@endsection
