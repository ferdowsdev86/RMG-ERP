@php use Illuminate\Support\Str; @endphp
@extends('merch.layout')
@section('title', 'Order BOM')
@push('css')
    <style type="text/css">
        tr,td,th {
            font-size: 10px !important;
            padding: 3px!important;
        }


        .slider-container {
            width: 90%;
            height: 152px !important;

        }

        .light-box .slider-container {
            width: 90% !important;
            height: 100% !important;
        }

        .steps-div{
            padding-bottom: 0px;
            padding-top: 15px;
            border-left: 0px solid #fff;
        }
        .steps>li.active .step, .steps>li.active:before, .steps>li.complete .step, .steps>li.complete:before{
            /* border-color: #039e08; */
            border-color: #089bab;

        }
        .steps>li:last-child:before {
            max-width: 50%;
            width: 50%;
        }

        li.a{
            text-decoration: none;
        }
        .title:hover{
            cursor: pointer;
            text-decoration: none;
        }

        @media print{
            tr,td,th {
                font-size: 10px !important;
            }
            .widget-body.table-responsive {
                height: auto!important;
            }
            li{
                display: none;
            }

        }

        .steps-div {
            padding-bottom: 20px;
        }

        .steps {
            list-style: none;
            display: table;
            width: 100%;
            padding: 0;
            margin: 0;
            position: relative;
        }


        .steps>li {
            display: table-cell;
            text-align: center;
            width: 1%;
        }

        .steps>li.active .step,
        .steps>li.active:before,
        .steps>li.complete .step,
        .steps>li.complete:before {
            border-color: #039e08;
        }

        .steps>li.active .step,
        .steps>li.active:before,
        .steps>li.complete .step,
        .steps>li.complete:before {
            border-color: #5293c4;
        }

        .steps>li:first-child:before {
            max-width: 51%;
            left: 50%;
        }

        .steps>li:before {
            display: block;
            content: "";
            width: 100%;
            height: 1px;
            font-size: 0;
            overflow: hidden;
            border-top: 4px solid #ced1d6;
            position: relative;
            top: 21px;
            z-index: 1;
        }

        .steps>li.active .step,
        .steps>li.active:before,
        .steps>li.complete .step,
        .steps>li.complete:before {
            border-color: #039e08;
        }

        .steps>li.active .step,
        .steps>li.active:before,
        .steps>li.complete .step,
        .steps>li.complete:before {
            border-color: #5293c4;
        }

        .steps>li .step {
            border: 5px solid #ced1d6;
            color: #546474;
            font-size: 15px;
            border-radius: 100%;
            position: relative;
            z-index: 2;
            display: inline-block;
            width: 40px;
            height: 40px;
        }


        .steps>li .step,
        .steps>li.complete .step:before {
            line-height: 30px;
            background-color: #fff;
            text-align: center;
        }

        .steps>li.active .title,
        .steps>li.complete .title {
            color: #2b3d53;
        }

        .steps>li .title {
            display: block;
            margin-top: 4px;
            max-width: 100%;
            color: #949ea7;
            font-size: 14px;
            z-index: 104;
            text-align: center;
            table-layout: fixed;
            word-wrap: break-word;
        }


        .accordion-style2.panel-group .panel-heading .accordion-toggle {
            background-color: #edf3f7;
            border: 3px solid #089eaf;
            border-width: 0 0 0 3px;
        }

        .accordion-style1.panel-group .panel-heading .accordion-toggle {
            color: #089eaf;
            background-color: #eef4f9;
            position: relative;
            font-weight: 700;
            font-size: 13px;
            line-height: 1;
            padding: 10px;
            display: block;
        }

        .accordion-style1.panel-group .panel-heading .accordion-toggle>.ace-icon:first-child {
            width: 16px;
        }

        .bigger-110 {
            font-size: 110% !important;
        }

        .ace-icon {
            text-align: center;
        }


        .profile-picture {
            border: 1px solid #ccc;
            background-color: #fff;
            padding: 4px;
            display: inline-block;
            max-width: 100%;
            -webkit-box-sizing: border-box;
            -moz-box-sizing: border-box;
            box-sizing: border-box;
            box-shadow: 1px 1px 1px rgb(0 0 0 / 15%);
        }

        .label-xlg.arrowed-in-right,
        .label-xlg.arrowed-right {
            margin-right: 7px;
        }

        .label.arrowed-in-right,
        .label.arrowed-right {
            position: relative;
            z-index: 1;
        }

        .label.arrowed,
        .label.arrowed-in {
            position: relative;
            z-index: 1;
        }

        .badge-info,
        .badge.badge-info,
        .label-info,
        .label.label-info {
            background-color: #3a87ad;
        }

        .label.arrowed,
        .label.arrowed-in {
            margin-left: 5px;
        }

        .label.arrowed-in-right,
        .label.arrowed-right {
            margin-right: 5px;
        }

        .label {
            margin: 1px;
        }

        .label-xlg {
            padding: .3em .7em .4em;
            font-size: 14px;
            line-height: 1.3;
            height: 28px;
        }

        .label {
            color: #fff;
            display: inline-block;
        }

        .badge.no-radius,
        .btn.btn-app.no-radius>.badge.no-radius,
        .btn.btn-app.radius-4>.badge.no-radius,
        .label {
            border-radius: 0;
        }

        .badge,
        .label {
            font-size: 12px;
        }

        .badge,
        .label {
            font-weight: 400;
            background-color: #abbac3;
            text-shadow: none;
        }

        .width-80 {
            width: 80% !important;
        }

        .label-info {
            background-color: #5bc0de;
        }

        .label {
            display: inline;
            padding: .2em .6em .3em;
            font-size: 75%;
            color: #fff;
            border-radius: .25em;
        }

        .badge,
        .close,
        .label {
            line-height: 1;
        }

        .badge,
        .label {
            font-weight: 700;
            white-space: nowrap;
            text-align: center;
        }

        .label,
        sub,
        sup {
            vertical-align: baseline;
        }

        @media screen and (-webkit-min-device-pixel-ratio: 1.2) and (-webkit-max-device-pixel-ratio: 1.3),
        not all .label-xlg.arrowed-in-right:after,
        .label-xlg.arrowed-in:before {
            border-width: 14.5px 7px;
        }

        .label-xlg.arrowed-in:before {
            left: -7px;
            border-width: 14px 7px;
        }

        .label.arrowed-in:before {
            left: -5px;
            border-width: 10px 5px;
        }

        .label-info.arrowed-in:before {
            border-color: #3a87ad #3a87ad #3a87ad transparent;
        }

        .label.arrowed-in:before {
            border-color: #abbac3 #abbac3 #abbac3 transparent;
        }

        .label.arrowed-in:before,
        .label.arrowed:before {
            display: inline-block;
            content: "";
            position: absolute;
            top: 0;
            z-index: -1;
            border: 1px solid transparent;
            border-right-color: #abbac3;
        }

        .label-xlg {
            padding: .3em .7em .4em;
            font-size: 14px;
            line-height: 1.3;
            height: 28px;
        }

        .label {
            line-height: 1.15;
            height: 20px;
        }

        .white {
            color: #fff !important;
        }



        @media screen and (-webkit-min-device-pixel-ratio: 1.2) and (-webkit-max-device-pixel-ratio: 1.3),
        not all .label-xlg.arrowed-in-right:after,
        .label-xlg.arrowed-in:before {
            border-width: 14.5px 7px;
        }

        .label-xlg.arrowed-in-right:after {
            right: -7px;
            border-width: 14px 7px;
        }

        .label.arrowed-in-right:after {
            right: -5px;
            border-width: 10px 5px;
        }

        .label-info.arrowed-in-right:after {
            border-color: #3a87ad transparent #3a87ad #3a87ad;
        }

        .label.arrowed-in-right:after {
            border-color: #abbac3 transparent #abbac3 #abbac3;
        }

        .label.arrowed-in-right:after,
        .label.arrowed-right:after {
            display: inline-block;
            content: "";
            position: absolute;
            top: 0;
            z-index: -1;
            border: 1px solid transparent;
            border-left-color: #abbac3;
        }


        .slide-image {
            max-width: 100%;
            height: 160px;
            width: auto;
            object-fit: cover;
        }

        .infoHeader {

            padding: 4px;
            font-weight: 700;
            color: #089eaf;
            background: #eef4f9;
            border-left: 3px solid #089eaf;
            padding-left: 10px;
            font-size: 13px;

        }

        .ellipsis {
            text-overflow: ellipsis;
            white-space: nowrap;
            display: block;
            overflow: hidden;
            width=15em;
        }

        @media print {
            .widget-body.table-responsive {
                height: auto!important;
            }
            .page-content{position: absolute; top: 15px;}
            .breadcrumbs, .iq-top-navbar{display: none;}
            /*div1 */
            h4 {
                font-size: 10pt;
            }

            div,
            p,
            td,
            span,
            strong,
            th,
            b {
                line-height: 120%;
                padding: 0;
                margin: 0;
                font-size: 6pt;
            }

            p {
                padding: 0;
                margin: 0;
            }

            @import url(https://fonts.googleapis.com/css?family=Poppins:200,200i,300,400,500,600,700,800,900&amp;display=swap);

            body {
                font-family: Poppins, sans-serif;
            }

            .table {
                width: 100%;
            }

            a {
                text-decoration: none !important;
            }

            .table-bordered {
                border-collapse: collapse;
            }

            .table-bordered th,
            .table-bordered td {
                border: 1px solid #777 !important;
                padding: 5px;
            }

            .no-border td,
            .no-border th {
                border: 0 !important;
                vertical-align: top;
            }

            .f-16 th,
            .f-16 td,
            .f-16 td b {
                font-size: 16px !important;
            }

            footer {
                display: none;
            }
        }

    </style>
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">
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
                        <a href="#">Order</a>
                    </li>
                    <li class="active">Order Information</li>
                    <li class="top-nav-btn">
                       <!-- <button class="btn btn-sm btn-primary pull-right hidden-print" onclick="printDivStyleProfile()"
                            style="border-radius: 5px;"><span class="glyphicon glyphicon-print" aria-hidden="true"></span>

                            <i class="fa fa-print"></i> Print
                        </button>   -->
                        <button class="btn btn-sm btn-primary pull-right hidden-print" onclick="printOrderCosting()"
                            style="border-radius: 5px;"><span class="glyphicon glyphicon-print" aria-hidden="true"></span>
                           <i class="fa fa-print"></i>
                        </button>
                        &nbsp;
                        <a class="btn btn-sm btn-info hidden-print" href="#" data-toggle="tooltip" data-placement="top" title="" data-original-title="Excel Download" style="border-radius: 5px; font-size: 14px; margin-right: 5px;" target="_blank">
                          <i class="fa fa-file-excel-o"></i>
                        </a>
                        <a class="btn btn-sm btn-danger hidden-print" href="#" data-toggle="tooltip" data-placement="top" title="" data-original-title="PDF Download" style="border-radius: 5px; font-size: 14px; margin-right: 5px;">
                          <i class="fa fa-file-pdf-o"></i>
                        </a>
                    </li>
                </ul><!-- /.breadcrumb -->

            </div><!-- /* breadcrumbs */ -->

            <div class="page-content" id="printMe">
                @php
                    $getSeason = season_by_id();
                    $getUnit = unit_by_id();
                    $getBuyer = buyer_by_id();
                @endphp
                <div class="panel">
                    <div class="panel-body">
                        <h4 class="font-weight-bold text-center" >BOM Report</h4>
                        <hr class="mt-0">
                        <div class="row">
                            <div class="col-md-12 pl-0">
                                
                            </div>
                        </div> <!-- end row -->
                        <div class="row mt-1">
                            <div class="col-md-12">
                                <div class="row">
                                    <div class="col-md-12">
                                        <div class="widget-body" style="border-radius: 0 0 0 0;">
                                            <table id="bomCostingTable" class="custom-font-table table table-bordered m-0 text-center" >
                                            <thead class="sticky-top" style="background: aliceblue;">
                                                <tr>
                                                    <th >Item</th>
                                                    <th >Item<br>Description</th>
                                                    <th >Supplier</th>
                                                    <th >Article<br>No</th>
                                                    <th >Total<br>Consumption</th>
                                                    <th >UOM</th>
                                                    <th >Unit<br>Price</th>
                                                    <th>Total<br>Price</th>
                                                    <th >Garments<br>Qty</th>
                                                    <th >Total<br>Value</th>
                                                    <th >Color</th>
                                                    <th >Size</th>
                                                    <th >Measurement</th>
                                                    <th >Country</th>
                                                    <th >Tex<br>Count</th>
                                                    <th >Booking<br>QTY</th>
                                                    <th >PI<br>Price</th>
                                                    <th >PI<br>QTY</th>
                                                    <th >PI<br>Value</th>
                                                    <th >Consignment<br>QTY</th>
                                                    <th >Consignment<br>Value</th>
                                                    <th >Receive<br>QTY</th>
                                                    <th >Warehouse<br>BIN</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @foreach($bom_info as $catInfo)
                                                    @foreach($catInfo as $value)
                                                    <tr>
                                                        <td>{{ $value->item_name }}</td>
                                                        <td>{{ $value->item_description }}</td>
                                                        <td>{{ $value->supplier->text??'' }}</td>
                                                        <td>{{ $value->article->text??'' }}</td>
                                                        <td>{{ $value->unit_consumption }}</td>
                                                        <td>{{ $value->unit_of_measurement->measurement_name??'' }}</td>
                                                        <td>{{ $value->precost_unit_price }}</td>
                                                        <td>{{ $value->total }}</td>
                                                        <td>{{ $value->garments_qty }}</td>
                                                        <td>{{ $value->total_value }}</td>
                                                    </tr>
                                                    @endforeach
                                                @endforeach
                                            </tbody>
                                        </table>

                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div> <!-- end row -->
                        
                    </div> <!-- panel body  -->
                </div><!-- panel  -->
            </div> <!--/* page-content */ -->
        </div> <!-- /* main-content-inner */  -->
    </div> <!-- /* main-content */ -->
    @push('js')

        <script>
            function printOrderCosting(){
                var mywindow = window.open('', 'PRINT', 'height=600,width=1000');
                var base_url = window.location.origin;
                var css = "";
                var bootstrap = base_url+"/assets/css/bootstrap-5-2-0.css";
                var myStylesLocation = base_url+"/assets/css/order_costing_view_print.css";

                $.ajax({
                    url: bootstrap,
                    type: "POST",
                    async: false
                }).done(function(data){
                    css += data;
                })

                $.ajax({
                    url: myStylesLocation,
                    type: "POST",
                    async: false
                }).done(function(data){
                    css += data;
                })
                mywindow.document.write('<html><title>costing view</title>');
                mywindow.document.write('<style type="text/css">'+css+'</style>');
                mywindow.document.write('<body>');
                mywindow.document.write(document.getElementById('printMe').innerHTML);
                mywindow.document.write('</body></html>');
                mywindow.document.close(); // necessary for IE >= 10
                mywindow.focus(); // necessary for IE >= 10*/
                setTimeout(function() {
                    mywindow.print();
                    mywindow.close();
                }, 250);

                return true;

            }
        </script>
    @endpush
@endsection



