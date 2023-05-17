@extends('production_tracking.layout')
@section('title', 'Daily Production List')

@push('css')
    <style type="text/css">
        .single-employee-search {
            margin-top: 82px !important;
        }
        .view:hover, .view:hover{
            color: #ccc !important;

        }
        .grid_view{

        }
        .view i{
            font-size: 25px;
            border: 1px solid #000;
            border-radius: 3px;
            padding: 0px 3px;
        }
        .view.active i{
            background: linear-gradient(to right,#0db5c8 0,#089bab 100%);
            color: #fff;
            border-color: #089bab;
        }
        .iq-card .iq-card-header {
            margin-bottom: 10px;
            padding: 15px 15px;
            padding-bottom: 8px;
        }
        #right_modal_lg .table-responsive{
            display: initial !important;
        }
        #right_modal_lg .table-title{
            display: none;
        }
        .generate-drawer{
            color:#089bab !important;
            font-weight: bold;
        }
        .cursor-pointer{
            cursor: pointer;
        }
        .lib-roster-holiday {
            background-color: #09b0ff !important;
        }
        .report-header-items {
            width: 32%;
            padding: 0 0.5%;

        }
        .report-header{display: flex; flex-wrap: wrap;}
        .report-header-items span {
            display: inline-block;
            width: 60%;
        }
        .report-header-items b {width: 38%;display: inline-block;position: relative;}
        .report-header {
            display: flex;
            flex-wrap: wrap;
            border: 1px solid #a5a5a5;
            padding: 5px;
            margin-top: 20px;
            margin-bottom: 20px;
        }
        .report-header-items b::after {
            content: ':';
            position: absolute;
            top: 0;
            right: 0;
        }

        .font-bold{
            font-weight: 600;
            font-size: 12px;
        }
        .font-style-red{
            font-weight: 600;
            font-size: 12px;
            color: red;
        }

        .font-style-bold{
            font-weight: 600;
            font-size: 12px;

        }

        .font-style-regular{
            font-size: 12px;
        }

        .pl-custom{
            padding-left: 50px;

        }
        .pl-custom1{

            width: 18%;
        }
        .pl-custom2{
            padding-top: 7px !important;
            padding-bottom: 6px !important;
        }
        .terms_conditions h1,
        .terms_conditions h2,
        .terms_conditions h3,
        .terms_conditions h4,
        .terms_conditions h5,
        .terms_conditions h6
        {font-weight: bold !important;}

        .terms_conditions{
            font-size: 14px;
        }

        .cutting-bg {
            background-color: #DEF5E5;
        }

        .input-bg {
            background-color: #FFFFD2;
        }
        .sewing-bg {
            background-color: #eff7f8;

        }

        .wash-bg {
            background-color: #E3FCBF;
        }

        .finishing-bg {
            background-color: #9dda8e;
        }

        .box {
            height: 20px;
            width: 20px;
            border: 1px solid #2d2c2c;
        }
         td
          {
        white-space: nowrap !important;
         }
    </style>
    <style type="text/css" media="print">
        @page {
            size: landscape;
        }
        body {
            writing-mode: tb-rl;
        }
    </style>
@endpush

@section('main-content')
    <div class="main-content">
        <div class="main-content-inner">
            <div class="breadcrumbs ace-save-state" id="breadcrumbs">
                <ul class="breadcrumb">
                    <li>
                        <i class="ace-icon fa fa-home home-icon"></i>
                        <a href="#"> Production Tracking </a>
                    </li>
                    <li>
                        <a href="#"> Daily Production List </a>
                    </li>
                    <li class="active">Daily Production List Report </li>
                    <li class="top-nav-btn">
                        <a type="button" class="btn btn-primary las la-plus"
                           href="{{ url('/production-tracking/daily-line-target-setup') }}" data-toggle="tooltip"
                           data-placement="bottom" title="Add Daily Production" style="font-size:17px; "></a>

{{--                        <a type="button" class="btn las la-exchange-alt"--}}
{{--                           href="{{ url('merch/pi/create?booking_no='.$booking_id) }}" data-toggle="tooltip"--}}
{{--                           data-placement="bottom" title="Convert To PI" style="font-size:17px;background:#607d8b;color:white; "></a>--}}

                        <a type="button" href="{{ url('/production-tracking/daily-production-list') }}"
                                class="inline btn btn-success btn-sm" title="Daily Production List">
                            <i class="fa fa-list"></i>
                        </a>
                        {{-- <button type="button" onclick="printReport()" class="inline btn btn-warning btn-sm"
                                title="Print">
                            <i class="fa fa-print"></i>
                        </button> --}}
                         <button type="button" onclick="excelDownload()"  id="excel"  class="showprint inline btn btn-success btn-sm" title="Excel"><i class="fa fa-file-excel-o" style="font-size:14px"></i>
                       </button>
                    </li>

                </ul><!-- /.breadcrumb -->

            </div>
            <div class="row">
                <div class="col-12">
                    <div class="panel">
                        <div class="panel-body" id="PrintArea">
                            <div class="row">
                                <div class="col-sm-12 text-center page-header">
                                    <h3 class="text-center">Daily Production List Report</h3>
                                    <hr>
                                </div>
                            </div>
                            <div class="row px-3">
                                <div class="col-1 d-flex my-auto">
                                    <div class="cutting-bg box mr-2"></div>
                                    <p><b>Cutting</b></p>
                                </div>
                                <div class="col-1 d-flex my-auto">
                                    <div class="input-bg box mr-2"></div>
                                    <p><b>Input</b></p>
                                </div>
                                <div class="col-1 d-flex my-auto">
                                    <div class="sewing-bg box mr-2"></div>
                                    <p><b>Sewing</b></p>
                                </div>
                                <div class="col-1 d-flex my-auto">
                                    <div class="wash-bg box mr-2"></div>
                                    <p><b>Washing</b></p>
                                </div>
                                <div class="col-1 d-flex my-auto">
                                    <div class="finishing-bg box mr-2"></div>
                                    <p><b>Finishing</b></p>
                                </div>
                            </div>
                            <div class="row" id="printArea">
                                <div class="col-12">{!! $dailyProductionReportContentView !!}</div>
                            </div>

                            <br>
                            <div class="row fs-10" style="margin-top: 80px">
                                <div class="col-sm-12">
                                    <h6> <span class="font-bold">Authorized Signature</span><br> {{ ucfirst(auth()->user()->name) }}</h6>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>


@endsection

@push('js')
    <script src="{{ asset('assets/js/simple-print.min.js') }}"></script>
    <script type="text/javascript">
        $('.terms_conditions table').addClass('table table-borderless');
        // $('#excel').click(function(){
        //     var url='data:application/vnd.ms-excel,' + encodeURIComponent($('#PrintArea').html())
        //     location.href=url;
        //     return false;
        //
        // });
        function printReport() {
            var base_url = window.location.origin;
            var print = new SimplePrint({
                styles: [
                    base_url + "/assets/css/bootstrap-5-2-0.css",
                    base_url + "/assets/css/print/merch/custom-print.css",
                ],
            });

            print.render(document.getElementById("PrintArea"));
        }

        function excelDownload() {
            // var result =
            //     "data:application/vnd.ms-excel," +
            //     encodeURIComponent($("#printArea").html());
            // var link = document.createElement("a");
            // document.body.appendChild(link);
            // link.download = "daily-production-list-report.xlsx"; //You need to change file_name here.
            // link.href = result;
            // link.click();
            window.location = window.location.href+'&export_excel='+true
        }

    </script>
@endpush

