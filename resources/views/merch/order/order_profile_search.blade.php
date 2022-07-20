@php use Illuminate\Support\Str; @endphp
@extends('merch.layout')
@section('title', 'Order Profile')
@section('main-content')
    @push('css')
        <style type="text/css">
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
                        <button class="btn btn-sm btn-primary pull-right hidden-print" onclick="printDivStyleProfile()"
                            style="border-radius: 5px;"><span class="glyphicon glyphicon-print" aria-hidden="true"></span>
                           <i class="fa fa-print"></i> Print
                        </button>
                        &nbsp;
                        <a class="btn btn-sm btn-info hidden-print" href="/merch/order/costingSingleview/{{ $order->order_id }}?export=excel" data-toggle="tooltip" data-placement="top" title="" data-original-title="Excel Download" style="border-radius: 5px; font-size: 14px; margin-right: 5px;">
                          <i class="fa fa-file-excel-o"></i> Excel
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
                        <div class="row">
                            <div class="col-md-12">
                                <div class="row">
                                    <div class="col-md-12">
                                        <div class="panel panel-info">
                                            <div class="panel-heading">
                                                <h4 class="panel-title infoHeader">
                                                    Order Information
                                                </h4>
                                            </div>
                                        </div>

                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-md-3" style="padding-left:30px;">
                                        <div class="row">
                                            <div class="col-md-12">
                                                @if (count($styleImages) > 0)
                                                    <div id="carouselExampleControls" class="carousel slide"
                                                        data-ride="carousel" data-interval="2500">

                                                        <div class="carousel-inner" role="listbox">
                                                            @foreach ($styleImages as $styleImage)
                                                                <div
                                                                    class=" carousel-item {{ $loop->first ? 'active' : '' }}">
                                                                    <div
                                                                        class="d-flex justify-content-center w-100 h-100 img-thumbnail">
                                                                        <img class="img-fluid align-middle slide-image"
                                                                            src="{{ asset(!empty($styleImage->image) ? $styleImage->image : 'assets/files/style/placeholder.png') }}"
                                                                            alt="No Image">
                                                                    </div>
                                                                </div>
                                                            @endforeach
                                                        </div>
                                                        <a class="carousel-control-prev" href="#carouselExampleControls"
                                                            role="button" data-slide="prev">
                                                            <span class="carousel-control-prev-icon"
                                                                aria-hidden="true"></span>

                                                        </a>
                                                        <a class="carousel-control-next" href="#carouselExampleControls"
                                                            role="button" data-slide="next">
                                                            <span class="carousel-control-next-icon"
                                                                aria-hidden="true"></span>

                                                        </a>
                                                    </div>
                                                @else
                                                    <div id="carouselExampleControls" class="carousel slide"
                                                        data-ride="carousel">
                                                        <div class="carousel-inner" role="listbox">
                                                            <div class="carousel-item active">
                                                                <div class="d-flex justify-content-center w-100 h-100">
                                                                    <img class="d-block img-fluid align-middle slide-image"
                                                                        src="{{ asset(!empty($style->stl_img_link) ? $style->stl_img_link : 'assets/files/style/placeholder.png') }}"
                                                                        alt="No Image">
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                @endif
                                            </div>
                                        </div>
                                        
                                    </div>
                                    <div class="col-md-9" style="padding-right:30px;">
                                        <div class="row">
                                            <div class="col-md-12">
                                                <div class="widget-body" style="border-radius:0;">
                                                    <table class="table custom-font-table detailTable" width="50%" cellpadding="0"
                                                    cellspacing="0" border="0">
                                                        <tr>
                                                            <td width="80" class="border-0">Internal Order No :</td>
                                                            <th id="order_code" class="border-0">
                                                                {{ !empty($order->order_code) ? $order->order_code : null }}</th>
                                                            <td width="120" class="border-0">Order Quantity :</td>
                                                            <th class="border-0">
                                                                {{ !empty($order->order_qty) ? $order->order_qty : null }}</th>
                                                            <td width="80" class="border-0">Buyer :</td>
                                                            <th class="border-0">{!! $getBuyer[$order->mr_buyer_b_id]->b_name ?? '' !!}</th>
                                                            <td width="120" class="border-0">Reference No :</td>
                                                            <th class="border-0">
                                                                {{ !empty($order->order_ref_no) ? $order->order_ref_no : null }}</th>
                                                        </tr>
                                                        <tr>
                                                            <td width="80">Unit :</td>
                                                            <th>{{ $getUnit[$order->unit_id]['hr_unit_name'] ?? '' }}</th>
                                                            <td width="120">Delivery Date:</td>
                                                            <th>{{ custom_date_format($order->order_delivery_date) }}</th>
                                                            <td width="80">Season :</td>
                                                            <th>{!! $getSeason[$order->style->mr_season_se_id]->se_name !!} - {{ $order->style->stl_year ?? '' }}</th>
                                                            <td width="120">Style No :</td>
                                                            <th>{!! $order->style->stl_no ?? '' !!}</th>
                                                        </tr>
                        
                                                    </table>
                                                </div>
                                            </div>
                                        </div>
                                        

                                    </div> <!-- end col-md-9 -->
                                </div>
                            </div>
                        </div> <!-- end row -->
                        <div class="row">
                            <div class="col-md-12">
                                <div id="accordion" class="accordion-style1 panel-group accordion-style2">
                                    <div class="panel panel-default printArea bomClass">
                                        <div class="panel-heading">
                                            <h4 class="panel-title">
                                                <a class="accordion-toggle" data-toggle="collapse" data-parent="#accordion"
                                                    href="#basicInfo" aria-expanded="false">
                                                    <i class="bigger-110 las la-plus-circle"
                                                        data-icon-hide="las la-minus-circle"
                                                        data-icon-show="las la-plus-circle"></i>
                                                    BOM Information
                                                </a>
                                            </h4>
                                        </div>
                                        <div class="panel-collapse multi-collapse in collapse show" id="basicInfo"
                                            aria-expanded="true" style="">
                                            <div class="panel-body table-responsive">
                                                <div class="">
                                                    
                                                    <div class="widget-body" id="" width="100%">
                                                        <table id="bomItemTable"
                                                            class="custom-font-table table table-bordered table-responsive"
                                                            width="100%">
                                                            <thead>
                                                                <tr>
                                                                    <th width="10%">Main Category</th>
                                                                    <th width="10%">Item</th>

                                                                    <th width="10%">Item Description</th>
                                                                    <th width="10%">Supplier</th>
                                                                    <th width="10%">Article No</th>
                                                                    <th width="10%">Color/Shade</th>
                                                                    <th width="5%">Size/Width</th>
                                                                    <th width="10%">Thread Brand</th>
                                                                    <th width="5%">UOM</th>
                                                                    <th width="5%">Consumption</th>
                                                                    <th width="5%">Extra (%)</th>
                                                                    <th width="5%">Extra Qty</th>
                                                                    <th width="5%">Per Unit Consumption</th>
                                                                </tr>
                                                            </thead>
                                                            <tbody>
                                                                @if (count($orderBomCost) == 0)
                                                                    <tr>
                                                                        <td colspan="15">
                                                                            <h4 class="text-center">No BOM
                                                                                found for this style</h4>
                                                                        </td>
                                                                    </tr>
                                                                @else
                                                                    @foreach ($orderBomCost as $catwise)
                                                                        @foreach ($catwise as $ordCatMcat)
                                                                            <tr>
                                                                                <td>{{ $ordCatMcat['mcat_name'] }}</td>
                                                                                <td>{{ $ordCatMcat['item_name'] }}</td>

                                                                                <td>{{ $ordCatMcat['item_description'] }}
                                                                                </td>
                                                                                <td width="80">
                                                                                    {{ $ordCatMcat['sup_name'] }}</td>
                                                                                <td width="80">
                                                                                    {{ $ordCatMcat['art_name'] }}</td>
                                                                                <td width="80">
                                                                                    {{ $ordCatMcat['clr_name'] }}</td>
                                                                                <td>{{ $ordCatMcat['size'] }}</td>


                                                                                <td>{{ $ordCatMcat['thread_brand'] }}
                                                                                </td>

                                                                                <td width="80">{{ $ordCatMcat['uom'] }}
                                                                                </td>
                                                                                <td>{{ $ordCatMcat['consumption'] }}</td>
                                                                                <td>{{ $ordCatMcat['extra_percent'] }}
                                                                                </td>
                                                                                <td><?= ($ordCatMcat['consumption'] * $ordCatMcat['extra_percent']) / 100 ?>
                                                                                </td>

                                                                                <td><?= $ordCatMcat['extra_percent'] != 0 ? ($ordCatMcat['consumption'] * $ordCatMcat['extra_percent']) / 100 + $ordCatMcat['consumption'] : 0 ?>
                                                                                </td>
                                                                            </tr>
                                                                        @endforeach
                                                                    @endforeach
                                                                @endif
                                                            </tbody>
                                                        </table>
                                                        <br>
                                                        <br>
                                                    </div><!-- /.col -->
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <!-- Basic Information -->
                                    <div class="panel panel-default printArea costClass">
                                        <div class="panel-heading">
                                            <h4 class="panel-title">
                                                <a class="accordion-toggle" data-toggle="collapse" data-parent="#accordion"
                                                    href="#advanceInfo" aria-expanded="false">
                                                    <i class="bigger-110 las la-plus-circle"
                                                        data-icon-hide="las la-minus-circle"
                                                        data-icon-show="las la-plus-circle"></i>
                                                    Costing Information
                                                </a>
                                            </h4>
                                            {{-- <h4 class="panel-title text-center text-uppercase" style="font-weight: 500 !important;">
                                                Order Information
                                            </h4> --}}
                                        </div>
                                        <div class="panel-collapse collapse multi-collapse" id="advanceInfo"
                                            aria-expanded="true" style="">
                                            <div class="panel-body table-responsive">
                                                <div class="">
                                                    
                                                    <div class="widget-body" id="" width="100%">
                                                        <table id="bomCostingTable" class="custom-font-table table table-bordered table-responsive"
                                                    width="100%">
                                                    <thead>
                                                        <tr>
                                                            <th width="10%">Main Category</th>
                                                            <th width="10%">Item</th>
                    
                                                            <th width="10%">Item Description</th>
                                                            <th width="10%">Supplier</th>
                                                            <th width="10%">Article No</th>
                                                            <th width="10%">Color/ Shade</th>
                                                            <th width="10%">Size / Width</th>
                                                            <th width="10%">Thread Brand</th>
                    
                                                            <th width="10%">Composition</th>
                                                            <th width="10%">Construction</th>
                    
                                                            <th width="10%">Consumption</th>
                                                            <th width="10%">Extra (%)</th>
                                                            <th width="10%">UOM</th>
                                                            <th width="10%">Extra Qty</th>
                                                            <th width="10%">Unit Consumption</th>
                                                            <th width="10%">Terms</th>
                                                            <th width="10%">FOB</th>
                                                            <th width="10%">L/C</th>
                                                            <th width="10%">Freight</th>
                                                            <th width="10%">Unit Price</th>
                                                            <th width="10%">Total Price</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                    
                                                        @if (!empty($other_cost))
                    
                                                            @if ($other_cost->agent_fob != 0)
                                                                @if (count($poCatMcatFabs) > 0)
                                                                    <tr>
                    
                                                                        @php
                                                                        $netFab = 0; @endphp
                                                                        @foreach ($poCatMcatFabs as $poCatMcat)
                                                                            @php
                                                                                $thisUnit = $poCatMcat['precost_unit_price'];
                                                                                $thisTotal = ($thisUnit + $thisUnit * ($poCatMcat['extra_percent'] / 100)) * $poCatMcat['consumption'];
                                                                                $netFab = $netFab + $thisTotal;
                                                                            @endphp
                                                                            <td> {{ $poCatMcat['mcat_name'] }}
                                                                            </td>
                                                                            <td>{{ $poCatMcat['item_name'] }}
                                                                            </td>
                    
                                                                            <td>{{ $poCatMcat['item_description'] }}
                                                                            </td>
                                                                            <td width="80">
                                                                                {{ $poCatMcat['sup_name'] }}
                                                                            </td>
                                                                            <td width="80">
                                                                                {{ $poCatMcat['art_name'] }}
                                                                            </td>
                                                                            <td width="80">
                                                                                {{ $poCatMcat['clr_name'] }}
                                                                            </td>
                                                                            <td>{{ $poCatMcat['size'] }}</td>
                                                                            <td>{{ $poCatMcat['thread_brand'] }}
                                                                            </td>
                    
                                                                            <td>{{ $poCatMcat['composition'] }}
                                                                            </td>
                                                                            <td>{{ $poCatMcat['construction'] }}
                                                                            </td>
                    
                                                                            <td>{{ $poCatMcat['consumption'] }}
                                                                            </td>
                                                                            <td>{{ $poCatMcat['extra_percent'] }}
                                                                            </td>
                                                                            <td width="80"> {{ $poCatMcat['uom'] }}</td>
                                                                            <td>{{ ($poCatMcat['consumption'] * $poCatMcat['extra_percent']) / 100 }}
                                                                            </td>
                                                                            <td>{{ $poCatMcat['extra_percent'] != 0 ? ($poCatMcat['consumption'] * $poCatMcat['extra_percent']) / 100 + $poCatMcat['consumption'] : 0 }}
                                                                            </td>
                                                                            <td>{{ $poCatMcat['bom_term'] }}
                                                                            </td>
                                                                            <td>{{ $poCatMcat['precost_fob'] }}
                                                                            </td>
                                                                            <td>{{ $poCatMcat['precost_lc'] }}
                                                                            </td>
                                                                            <td>{{ $poCatMcat['precost_freight'] }}
                                                                            </td>
                                                                            <td>{{ $thisUnit }}</td>
                                                                            <th>{{ $thisTotal }}</th>
                                                                    </tr>
                                                                @endforeach
                                                                <tr>
                                                                </tr>
                                                                <tr>
                                                                    <th colspan="20" class="text-center"> Total
                                                                        Fabric Price
                                                                    </th>
                                                                    <th>{{ $netFab }}</th>
                                                                </tr>
                                                            @endif
                                                            @if (count($poCatMcatSwings) > 0)
                                                                <tr>
                                                                    @php
                                                                    $netSwings = 0; @endphp
                                                                    @foreach ($poCatMcatSwings as $poCatMcat)
                                                                        @php
                                                                            $thisUnit = $poCatMcat['precost_unit_price'];
                                                                            $thisTotal = ($thisUnit + $thisUnit * ($poCatMcat['extra_percent'] / 100)) * $poCatMcat['consumption'];
                                                                            $netSwings = $netSwings + $thisTotal;
                                                                        @endphp
                                                                        <td>{{ $poCatMcat['mcat_name'] }}</td>
                                                                        <td>
                                                                            {{ $poCatMcat['item_name'] }}</td>
                    
                                                                        <td>
                                                                            {{ $poCatMcat['item_description'] }}
                                                                        </td>
                                                                        <td width="80">
                                                                            {{ $poCatMcat['sup_name'] }}</td>
                                                                        <td width="80">
                                                                            {{ $poCatMcat['art_name'] }}</td>
                                                                        <td width="80">
                                                                            {{ $poCatMcat['clr_name'] }}</td>
                                                                        <td>
                                                                            {{ $poCatMcat['size'] }}</td>
                                                                        <td>
                                                                            {{ $poCatMcat['thread_brand'] }}
                                                                        </td>
                    
                                                                        <td>
                                                                            {{ $poCatMcat['composition'] }}
                                                                        </td>
                                                                        <td>
                                                                            {{ $poCatMcat['construction'] }}
                                                                        </td>
                    
                                                                        <td>
                                                                            {{ $poCatMcat['consumption'] }}
                                                                        </td>
                                                                        <td>
                                                                            {{ $poCatMcat['extra_percent'] }}
                                                                        </td>
                                                                        <td width="80">
                                                                            {{ $poCatMcat['uom'] }}</td>
                                                                        <td>{{ ($poCatMcat['consumption'] * $poCatMcat['extra_percent']) / 100 }}
                                                                        </td>
                                                                        <td>{{ $poCatMcat['extra_percent'] != 0 ? ($poCatMcat['consumption'] * $poCatMcat['extra_percent']) / 100 + $poCatMcat['consumption'] : 0 }}
                                                                        </td>
                                                                        <td>
                                                                            {{ $poCatMcat['bom_term'] }}</td>
                                                                        <td>
                                                                            {{ $poCatMcat['precost_fob'] }}
                                                                        </td>
                                                                        <td>
                                                                            {{ $poCatMcat['precost_lc'] }}</td>
                                                                        <td>
                                                                            {{ $poCatMcat['precost_freight'] }}
                                                                        </td>
                                                                        <td>
                                                                            {{ $thisUnit }} </td>
                                                                        <th>{{ $thisTotal }}</th>
                                                                </tr>
                                                            @endforeach
                                                            <tr>
                                                            </tr>
                                                            <tr>
                                                                <th colspan="20" class="text-center"> Total
                                                                    Sewing Accessories Price
                                                                </th>
                                                                <th>{{ $netSwings }}</th>
                                                            </tr>
                                                        @endif
                                                        @if (count($poCatMcatFinishing) > 0)
                                                            <tr>
                                                                @php
                                                                $netFinishing = 0; @endphp
                                                                @foreach ($poCatMcatFinishing as $poCatMcat)
                                                                    @php
                                                                        $thisUnit = $poCatMcat['precost_unit_price'];
                                                                        $thisTotal = ($thisUnit + $thisUnit * ($poCatMcat['extra_percent'] / 100)) * $poCatMcat['consumption'];
                                                                        $netFinishing = $netFinishing + $thisTotal;
                                                                    @endphp
                                                                    <td>{{ $poCatMcat['mcat_name'] }}</td>
                                                                    <td>{{ $poCatMcat['item_name'] }}</td>
                    
                                                                    <td>{{ $poCatMcat['item_description'] }}
                                                                    </td>
                                                                    <td width="80">{{ $poCatMcat['sup_name'] }}
                                                                    </td>
                                                                    <td width="80">{{ $poCatMcat['art_name'] }}
                                                                    </td>
                                                                    <td width="80">{{ $poCatMcat['clr_name'] }}
                                                                    </td>
                                                                    <td>{{ $poCatMcat['size'] }}</td>
                                                                    <td>{{ $poCatMcat['thread_brand'] }}</td>
                    
                                                                    <td>{{ $poCatMcat['composition'] }}</td>
                                                                    <td>{{ $poCatMcat['construction'] }}</td>
                    
                                                                    <td>{{ $poCatMcat['consumption'] }}</td>
                                                                    <td>{{ $poCatMcat['extra_percent'] }}</td>
                                                                    <td width="80">{{ $poCatMcat['uom'] }}</td>
                                                                    <td>{{ ($poCatMcat['consumption'] * $poCatMcat['extra_percent']) / 100 }}
                                                                    </td>
                                                                    <td>{{ $poCatMcat['extra_percent'] != 0 ? ($poCatMcat['consumption'] * $poCatMcat['extra_percent']) / 100 + $poCatMcat['consumption'] : 0 }}
                                                                    </td>
                                                                    <td>{{ $poCatMcat['bom_term'] }}</td>
                                                                    <td>{{ $poCatMcat['precost_fob'] }}</td>
                                                                    <td>{{ $poCatMcat['precost_lc'] }}</td>
                                                                    <td>{{ $poCatMcat['precost_freight'] }}
                                                                    </td>
                                                                    <td>{{ $thisUnit }} </td>
                                                                    <th>{{ $thisTotal }}</th>
                                                            </tr>
                                                        @endforeach
                                                        <tr>
                                                        </tr>
                                                        <tr>
                                                            <th colspan="20" class="text-center"> Total
                                                                Finishing Price
                                                            </th>
                                                            <th>{{ $netFinishing }}</th>
                                                        </tr>
                                                        @endif
                                                        @if (count($special_operations) > 0)
                                                            @foreach ($special_operations as $special_operation)
                                                                <tr>
                                                                    <td colspan='10' class='text-center'>
                                                                        {{ $special_operation->opr_name }}</td>
                                                                    <td>1</td>
                                                                    <td>0</td>
                                                                    <td>
                                                                        {{ $special_operation->uom }}
                                                                    </td>
                                                                    <td colspan='6'></td>
                                                                    <td>
                                                                        {{ $special_operation->unit_price }}
                                                                    </td>
                                                                    <td>
                                                                        {{ $special_operation->unit_price }}
                                                                    </td>
                                                                </tr>
                                                            @endforeach
                                                        @endif
                                                        <tr>
                                                            <td colspan="10" class="text-center">Testing Cost
                                                            </td>
                                                            <td class="consumption">1</td>
                                                            <td>0</td>
                                                            <td>Piece</td>
                                                            <td colspan="6"></td>
                                                            <td>
                                                                {{ isset($other_cost->testing_cost) ? $other_cost->testing_cost : '' }}
                                                            </td>
                                                            <td>
                                                                {{ isset($other_cost->testing_cost) ? $other_cost->testing_cost : '' }}
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <td colspan="10" class="text-center">CM
                                                            </td>
                                                            <td class="consumption">1</td>
                                                            <td>0</td>
                                                            <td>Piece</td>
                                                            <td colspan="6"></td>
                                                            <td>
                                                                {{ isset($other_cost->cm) ? $other_cost->cm : '' }}
                                                            </td>
                                                            <td>
                                                                {{ isset($other_cost->cm) ? $other_cost->cm : '' }}
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <td colspan="10" class="text-right">
                                                                Commercial Cost
                                                            </td>
                                                            <td>
                                                            </td>
                                                            <td colspan="8" class="text-left"></td>
                                                            <td>
                                                                {{ isset($other_cost->commercial_cost) ? $other_cost->commercial_cost : '' }}
                                                            </td>
                                                            <td>
                                                                {{ isset($other_cost->commercial_cost) ? $other_cost->commercial_cost : '' }}
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <th colspan="20" class="text-center">Net FOB
                                                            </th>
                                                            <th>
                                                                {{ isset($other_cost->net_fob) ? $other_cost->net_fob : '' }}
                                                            </th>
                                                        </tr>
                                                        <tr>
                                                            <td colspan="10" class="text-right">
                                                                Buyer Commission
                                                            </td>
                                                            <td>
                                                                {{ isset($other_cost->buyer_comission_percent) ? $other_cost->buyer_comission_percent : '' }}
                                                            </td>
                                                            <td colspan="8" class="text-left">
                                                                %
                                                            </td>
                                                            <td>
                                                                @php
                                                                    $buyer_comm = number_format($other_cost->net_fob * ($other_cost->buyer_comission_percent / 100), 2, '.', '');
                                                                @endphp
                                                                {{ $buyer_comm }}
                                                            </td>
                                                            <td>
                                                                {{ $buyer_comm }}
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <th colspan="20" class="text-center">Buyer FOB
                                                            </th>
                                                            <th>
                                                                {{ isset($other_cost->buyer_fob) ? $other_cost->buyer_fob : '' }}
                                                            </th>
                                                        </tr>
                                                        <tr>
                                                            <td colspan="10" class="text-right">
                                                                Agent Commission
                                                            </td>
                                                            <td>
                                                                {{ isset($other_cost->agent_comission_percent) ? $other_cost->agent_comission_percent : '' }}
                                                            </td>
                                                            <td colspan="8" class="text-left">
                                                                %
                                                            </td>
                                                            <td>
                                                                @php
                                                                    $agent_comm = number_format($other_cost->buyer_fob * ($other_cost->agent_comission_percent / 100), 2, '.', '');
                                                                @endphp
                                                                {{ $agent_comm }}
                                                            </td>
                                                            <td>
                                                                {{ $agent_comm }}
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <th colspan="20" class="text-center">Agent FOB
                                                            </th>
                                                            <th>
                                                                {{ isset($other_cost->agent_fob) ? $other_cost->agent_fob : '' }}
                                                            </th>
                                                        </tr>
                                                        <tr>
                                                            <th colspan="20" class="text-center">Total FOB
                                                            </th>
                                                            <th>
                                                                {{ isset($other_cost->agent_fob) ? $other_cost->agent_fob : '' }}
                                                            </th>
                                                        </tr>
                                                    @else
                                                        <tr>
                                                            <td colspan="20">
                                                                <h4 class="text-center">No
                                                                    Costing found for this
                                                                    style</h4>
                                                            </td>
                                                        </tr>
                                                        @endif
                                                    @else
                                                        <tr>
                                                            <td colspan="20">
                                                                <h4 class="text-center">No
                                                                    BOM & Costing found for this
                                                                    PO</h4>
                                                            </td>
                                                        </tr>
                                                        @endif
                                                    </tbody>
                                                </table>
                                                        <br>
                                                        <br>
                                                    </div><!-- /.col -->
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Advance Information -->
                                    
                                    <!-- Order Information  -->
                                    <!-- end order information -->

                                    
                                </div>
                            </div> <!-- END col md 12 -->


                                </div><!-- end row -->

                            </div> <!-- panel body  -->
                        </div><!-- panel  -->
                    </div>
                    <!--/* page-content */ -->
                </div> <!-- /* main-content-inner */  -->
            </div> <!-- /* main-content */ -->
            @push('js')
                
            @endpush
        @endsection


