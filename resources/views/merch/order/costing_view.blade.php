@php use Illuminate\Support\Str; @endphp
@extends('merch.layout')
@section('title', 'Order Profile')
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
        .table thead th {
            vertical-align: middle;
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
        .table-warning th, .table-warning td, .table-warning thead th, .table-warning tbody + tbody {
            border-color: #dad7bc;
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
        .table-danger, .table-danger>td, .table-danger>th {
            background-color: #fce4e3;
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
                        <a class="btn btn-sm btn-info hidden-print" href="/merch/order/costingSingleview/{{ $order->order_id }}?export=excel" data-toggle="tooltip" data-placement="top" title="" data-original-title="Excel Download" style="border-radius: 5px; font-size: 14px; margin-right: 5px;" target="_blank">
                          <i class="fa fa-file-excel-o"></i>
                        </a>
                        <a class="btn btn-sm btn-danger hidden-print" href="/merch/orders/costingView/{{ $order->order_id }}/pdf" data-toggle="tooltip" data-placement="top" title="" data-original-title="PDF Download" style="border-radius: 5px; font-size: 14px; margin-right: 5px;">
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
                        <h4 class="font-weight-bold text-center" >
                            PRE-Costing
                            <span class="pull-right">
                                <div class="custom-control custom-checkbox custom-control-inline move-checkbox">
                                  <input type="checkbox" class="custom-control-input" id="qty-show" >
                                  <label class="custom-control-label" for="qty-show">Show Receive/Issue Qty</label>
                               </div>
                            </span>
                        </h4>
                        <hr class="mt-0">
                        <div class="row">
                            <div class="col-md-12 pl-0">
                                <div class="row">
                                    <div class="col-9" style="padding-left:30px;align-self: center; text-align: justify;">
                                        <div class="row">
                                            <div class="col-md-12">
                                                <div class="widget-body" style="border-radius:2px;">
                                                    <table class="m-0 table custom-font-table detailTable"  cellpadding="0"
                                                    cellspacing="0" border="0">

                                                        <tr class="border">
                                                            <td class="py-1 table-active font-weight-bold" >Unit&nbsp;</td>
                                                            <th class="border-right py-1">{{ $getUnit[$order->unit_id]['hr_unit_name'] ?? '' }}</th>

                                                            <td class="border-0 py-1 table-active font-weight-bold">Order Quantity&nbsp;</td>
                                                            <th class="border-right py-1">
                                                                {{ !empty($order->order_qty) ? $order->order_qty : null }}</th>
                                                        </tr>
                                                        <tr class="border">
                                                            <td  class="border-0 py-1 table-active font-weight-bold">Buyer&nbsp;</td>
                                                            <th class="border-right py-1">{!! $getBuyer[$order->mr_buyer_b_id]->b_name ?? '' !!}</th>
                                                            <td  class="border-0 py-1 table-active font-weight-bold">SMV&nbsp;</td>
                                                            <th class="border-right py-1">
                                                                {{$order->style->stl_smv}}
                                                            </th>
                                                        </tr>
                                                        <tr class="border">
                                                            <td class="py-1 table-active font-weight-bold">Style&nbsp;</td>
                                                            <th class="border-right py-1">{!! $order->style->stl_no ?? '' !!}</th>
                                                            <td class="py-1 table-active font-weight-bold">Season&nbsp;</td>
                                                            <th class="border-right py-1">{!! $getSeason[$order->style->mr_season_se_id]->se_name !!} - {{ $order->style->stl_year ?? '' }}</th>
                                                        </tr>
                                                        <tr class="border">
                                                            <td  class="border-0 py-1 table-active font-weight-bold">Order&nbsp;No&nbsp;</td>
                                                            <th id="order_code" class="border-right py-1">
                                                                {{ !empty($order->order_code) ? $order->order_code : null }}</th>
                                                            <td class="py-1 table-active font-weight-bold">Delivery Date&nbsp;</td>
                                                            <th class="border-right py-1">{{ custom_date_format($order->order_delivery_date) }}</th>
                                                        </tr>
                                                        @php
                                                            $numOfWashItems = count($order->wash_name)??null;
                                                            $washIndex = 0;
                                                        @endphp
                                                        <tr class="border">
                                                            <td class="py-1 table-active font-weight-bold">Item&nbsp;</td>
                                                            <th class="border-right py-1">{!! $order->style->gender ?? '' !!} {!! $order->style->prd_type_name ?? '' !!}</th>
                                                            <td class="border-0 py-1 table-active font-weight-bold">Wash&nbsp;Type&nbsp;</td>
                                                            <th class="border-right py-1" style="width: 300px">
                                                                
                                                                @foreach ($order->wash_name as $wash)
                                                                    {{$wash->wash_name}}
                                                                    @if (++$washIndex != $numOfWashItems)
                                                                        ,
                                                                    @endif
                                                                @endforeach
                                                            </th>
                                                        </tr>
                                                        <tr class="border">
                                                            <td class="py-1 table-active font-weight-bold">File&nbsp;</td>
                                                            <th class="border-right py-1">
                                                                {{ $order->file_no }}
                                                            </th>
                                                            <td class="py-1 table-active font-weight-bold">Total&nbsp;Fob</td>
                                                            <th class="border-right py-1">
                                                                {{ isset($other_cost->agent_fob) ? round($other_cost->agent_fob,4) : '' }}
                                                            </th>
                                                        </tr>
                                                        <tr class="border">
                                                            <td class="py-1 table-active font-weight-bold">Sales Contract&nbsp;</td>
                                                            <th class="border-right py-1">
                                                                {{ $order->sales_contract_no }}
                                                            </th>
                                                            <td class="py-1 table-active font-weight-bold">CM</td>
                                                            <th class="border-right py-1">
                                                                {{ $other_cost->cm??0 }}
                                                            </th>
                                                        </tr>

                                                        <tr class="border">
                                                            <td class="py-1 table-active font-weight-bold">Concern Merchandiser&nbsp;</td>
                                                            <th class="border-right py-1">
                                                               {{ $order->prepared_by->name??'' }} 
                                                            </th>
                                                            <td class="py-1 table-active font-weight-bold">WASH</td>
                                                            <th class="border-right py-1">
                                                                {{ collect($special_operations)->where('opr_name', 'Wash')->pluck('unit_price')->first()??0 }}
                                                            </th>
                                                        </tr>

                                                    </table>
                                                </div>
                                            </div>
                                        </div>


                                    </div> <!-- end col-md-9 -->
                                    <div class="col-3" style="padding-right:30px;align-self: center;">
                                        <div class="row">
                                            <div class="col-md-12">
                                                @if (count($styleImages) > 0)
                                                    <div id="carouselExampleControls" class="carousel slide"
                                                        data-ride="carousel" data-interval="2500">

                                                        <div class="carousel-inner" role="listbox">
                                                            @foreach ($styleImages as $styleImage)
                                                                <div class=" carousel-item {{ $loop->first ? 'active' : '' }}">
                                                                    <div class="d-flex justify-content-center w-100 h-100 img-thumbnail">
                                                                        <img class="img-fluid align-middle slide-image"
                                                                            src="{{ asset(!empty($styleImage->image) ? $styleImage->image : 'assets/files/style/placeholder.png') }}" alt="No Image" onerror="this.onerror=null;this.src='{{ asset("assets/files/style/placeholder.png") }}';">
                                                                    </div>
                                                                </div>
                                                            @endforeach
                                                        </div>
                                                        <a class="carousel-control-prev" href="#carouselExampleControls" role="button" data-slide="prev">
                                                            <span class="carousel-control-prev-icon"
                                                                aria-hidden="true"></span>

                                                        </a>
                                                        <a class="carousel-control-next" href="#carouselExampleControls" role="button" data-slide="next">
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
                                                                    <img class="d-block img-fluid align-middle slide-image" src="{{ asset(!empty($order->style->stl_img_link) ? $order->style->stl_img_link : 'assets/files/style/placeholder.png') }}" alt="No Image" onerror="this.onerror=null;this.src='{{ asset("assets/files/style/placeholder.png") }}';">
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                @endif
                                            </div>
                                        </div>

                                    </div>

                                </div>
                            </div>
                        </div> <!-- end row -->
                        <div class="row mt-1">
                            <div class="col-md-12">
                                <div class="row">
                                    <div class="col-md-12">
                                        <div class="widget-body" style="border-radius: 2px;">
                                            <table id="bomCostingTable" class="custom-font-table table table-bordered m-0" >
                                            <thead class="sticky-top" style="background: aliceblue;">
                                                <tr>
                                                    <th width="5%" class="text-center">SL</th>
                                                    <th width="6%" class="text-center">Item</th>
                                                    <th width="20%" class="text-center">Item&nbsp;Description</th>
                                                    <th width="9%" class="text-center">Supplier</th>
                                                    <th width="8%" class="text-center">Article&nbsp;No</th>
                                                    <th width="6%" class="text-center">Unit&nbsp;Cons.</th>
                                                    <th width="4%" class="text-center">UOM</th>
                                                    <th nowrap width="7%" class="text-center">GMT Qty</th>
                                                    <th width="4%" class="text-center">Unit&nbsp;Price</th>
                                                    <th width="7%" class="text-center">Total&nbsp;Price</th>
                                                    <th width="7%" class="text-center">Req.&nbsp;Qty</th>
                                                    <th width="7%" class="text-center">Total&nbsp;Value</th>
                                                    <th width="6%" class="text-center">POST&nbsp;Cons.</th>
                                                    <th width="6%" class="text-center">PI&nbsp;Unit<br>Price</th>
                                                    <th width="6%" class="text-center">PI&nbsp;Total<br>Price</th>
                                                    <th width="6%" class="text-center">Savings</th>
                                                    <th width="10%" class="text-center">PI&nbsp;</th>
                                                    <th width="6%" class="text-center">PI&nbsp;Value</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @php $postCM = 0; $i=0; @endphp
                                                @if (!empty($other_cost))
                                                    @if ($other_cost->agent_fob != 0)
                                                        @if (count($poCatMcatFabs) > 0)
                                                            @php
                                                                $netFab = 0;
                                                            @endphp
                                                            @foreach ($poCatMcatFabs as $poCatMcat)
                                                                @php
                                                                    $thisUnit = $poCatMcat['precost_unit_price'];
                                                                    
                                                                    $thisTotal = round($poCatMcat['total_price'],4);
                                                                    $netFab = $netFab + $thisTotal;
                                                                    $totalPrice = round($thisTotal,4);
                                                                @endphp
                                                                <tr class="table-{{ $poCatMcat['pi_bg_color'] }}">
                                                                    <td class="text-center">{{ ++$i }}</td>
                                                                    <td>
                                                                        {{ $poCatMcat['item_name'] }}
                                                                    </td>

                                                                    <td style="font-size: 8px!important; word-wrap: break-word;">
                                                                        {{ $poCatMcat['item_description'] }} <br>
                                                                        {{ $poCatMcat['composition'] }}
                                                                        {{ $poCatMcat['construction']?', '.$poCatMcat['construction']:'' }}
                                                                    </td>
                                                                    <td width="80" style="word-wrap: break-word;">
                                                                        {{ $poCatMcat['sup_name'] }}
                                                                    </td>
                                                                    <td width="80" style="word-wrap: break-word;">
                                                                        {{ $poCatMcat['art_name'] }}
                                                                    </td>

                                                                    @php 
                                                                        $extra_qty = number_format((($poCatMcat['consumption']/100)*$poCatMcat['extra_percent']), 2);
                                                                        $totalConsumption = number_format(($poCatMcat['consumption']+$extra_qty), 2);
                                                                    @endphp
                                                                    <td>
                                                                        {{ $totalConsumption }}
                                                                    </td>
                                                                    <td width="80"> {{ $poCatMcat['uom'] }}</td>
                                                                    <td>{{ $poCatMcat['garments_qty'] }}</td>
                                                                    <td>{{ round($thisUnit,4) }}</td>
                                                                    <th>{{ $totalPrice }}</th>

                                                                    <td width="80"> {{ $poCatMcat['precost_req_qty'] }}
                                                                        </td>
                                                                    <td width="80"> {{ $poCatMcat['precost_value'] }}</td>
                                                                    
                                                                    <td>
                                                                        {{ $poCatMcat['pi_consumption'] }}
                                                                    </td>
                                                                    <td>
                                                                        {{ $poCatMcat['pi_unit_price'] }}
                                                                    </td>
                                                                    <td>
                                                                        {{ $poCatMcat['pi_total_price'] }}
                                                                    </td>
                                                                    <td>
                                                                        @php
                                                                            $postCM += round($totalPrice - (float)$poCatMcat['pi_total_price'], 4);
                                                                        @endphp
                                                                        @if($totalPrice - $poCatMcat['pi_total_price'] == 0)
                                                                        0.0000
                                                                        @else
                                                                        <a class="{{ $totalPrice - $poCatMcat['pi_total_price'] >= 0?'text-success':'text-red' }}">
                                                                            {{ round($totalPrice - $poCatMcat['pi_total_price'], 4) }}
                                                                        </a>
                                                                        @endif
                                                                    </td>
                                                                    <td>
                                                                        @foreach($poCatMcat['pi_info'] as $pi)
                                                                        <a class="text-primary" target="_blank" href='{{ url("/merch/proforma_invoice/pi_report/$pi->id") }}'>{{ \Str::limit($pi->pi_no, 15, '...') }}&nbsp;({{ $pi->pi_value }})</a><br>
                                                                        @endforeach
                                                                    </td>
                                                                    <td>
                                                                        {{ $poCatMcat['pi_value'] }}
                                                                    </td>
                                                                </tr>
                                                            @endforeach
                                                            <tr>
                                                                <th colspan="9" class="text-center"> Total Fabric Price
                                                                </th>
                                                                <th>{{ round($netFab,4) }}</th>
                                                                <th>{{ round(collect($poCatMcatFabs)->sum('precost_req_qty')??0,4) }}</th>
                                                                <th>{{ round(collect($poCatMcatFabs)->sum('precost_value')??0,4) }}</th>
                                                                <th></th>
                                                                <th>{{ round(collect($poCatMcatFabs)->sum('pi_unit_price')??0,4) }}</th>
                                                                <th>{{ round(collect($poCatMcatFabs)->sum('pi_total_price')??0,4) }}</th>
                                                                <th colspan="2"></th>
                                                                <th>{{ round(collect($poCatMcatFabs)->sum('pi_value')??0,4) }}</th>
                                                            </tr>
                                                        @endif
                                                        @if (count($poCatMcatSwings) > 0)
                                                            @php
                                                                $netSwings = 0;
                                                            @endphp
                                                            @foreach ($poCatMcatSwings as $poCatMcat)
                                                                @php
                                                                    $thisUnit = $poCatMcat['precost_unit_price'];
                                                                    
                                                                    $thisTotal = round($poCatMcat['total_price'],4);
                                                                    $netSwings = $netSwings + $thisTotal;
                                                                    $totalPrice = round($thisTotal,4);
                                                                @endphp
                                                                <tr class="table-{{ $poCatMcat['pi_bg_color'] }}">
                                                                    <td class="text-center">{{ ++$i }}</td>
                                                                    <td>
                                                                        {{ $poCatMcat['item_name'] }}</td>

                                                                    <td style="font-size: 8px!important;">
                                                                            {{ $poCatMcat['item_description'] }} <br>
                                                                            {{ $poCatMcat['composition'] }}
                                                                            {{ $poCatMcat['construction']?', '.$poCatMcat['construction']:'' }}
                                                                    </td>
                                                                    <td width="80">
                                                                        {{ $poCatMcat['sup_name'] }}</td>
                                                                    <td width="80">
                                                                        {{ $poCatMcat['art_name'] }}</td>

                                                                    @php 
                                                                        $extra_qty = number_format((($poCatMcat['consumption']/100)*$poCatMcat['extra_percent']), 2);
                                                                        $totalConsumption = number_format(($poCatMcat['consumption']+$extra_qty), 2);
                                                                    @endphp
                                                                    <td>
                                                                        {{ $totalConsumption }}
                                                                    </td>

                                                                    <td width="80">
                                                                        {{ $poCatMcat['uom'] }}</td>
                                                                    <td>{{ $poCatMcat['garments_qty'] }}</td>
                                                                    <td>{{ round($thisUnit,4) }}</td>
                                                                    <th>{{ $totalPrice }}</th>
                                                                    <td width="80"> {{ $poCatMcat['precost_req_qty'] }}</td>
                                                                    <td width="80"> {{ $poCatMcat['precost_value'] }}</td>
                                                                    <td>
                                                                        {{ $poCatMcat['pi_consumption'] }}
                                                                    </td>
                                                                    <td>
                                                                        {{ $poCatMcat['pi_unit_price'] }}
                                                                    </td>
                                                                    <td>
                                                                        {{ $poCatMcat['pi_total_price'] }}
                                                                    </td>
                                                                    <td>
                                                                        @php
                                                                            $postCM += round($totalPrice - (float)$poCatMcat['pi_total_price'], 4);
                                                                        @endphp
                                                                        @if($totalPrice - $poCatMcat['pi_total_price'] == 0)
                                                                        0.0000
                                                                        @else
                                                                        <a class="{{ $totalPrice - $poCatMcat['pi_total_price'] >= 0?'text-success':'text-red' }}">
                                                                            {{ round($totalPrice - $poCatMcat['pi_total_price'], 4) }}
                                                                        </a>
                                                                        @endif
                                                                    </td>
                                                                    <td>
                                                                        @foreach($poCatMcat['pi_info'] as $pi)
                                                                        <a class="text-primary" target="_blank" href='{{ url("/merch/proforma_invoice/pi_report/$pi->id") }}'>{{ \Str::limit($pi->pi_no, 15, '...') }}&nbsp;({{ $pi->pi_value }})</a><br>
                                                                        @endforeach
                                                                    </td>
                                                                    <td>
                                                                        {{ $poCatMcat['pi_value'] }}
                                                                    </td>
                                                                </tr>
                                                            @endforeach
                                                            
                                                            <tr>
                                                                <th colspan="9" class="text-center"> Total Sewing Accessories Price
                                                                </th>
                                                                <th>{{ round($netSwings,4) }}</th>
                                                                <th>{{ round(collect($poCatMcatSwings)->sum('precost_req_qty')??0,4) }}</th>
                                                                <th>{{ round(collect($poCatMcatSwings)->sum('precost_value')??0,4) }}</th>
                                                                <th></th>
                                                                <th>{{ round(collect($poCatMcatSwings)->sum('pi_unit_price')??0,4) }}</th>
                                                                <th>{{ round(collect($poCatMcatSwings)->sum('pi_total_price')??0,4) }}</th>
                                                                <th colspan="2"></th>
                                                                <th>{{ round(collect($poCatMcatSwings)->sum('pi_value')??0,4) }}</th>
                                                            </tr>
                                                        @endif
                                                        @if (count($poCatMcatFinishing) > 0)
                                                            @php
                                                                $netFinishing = 0;
                                                            @endphp
                                                            @foreach ($poCatMcatFinishing as $poCatMcat)
                                                                @php
                                                                    $thisUnit = $poCatMcat['precost_unit_price'];
                                                                    
                                                                    $thisTotal = round($poCatMcat['total_price'],4);
                                                                    $netFinishing = $netFinishing + $thisTotal;
                                                                    $totalPrice = round($thisTotal,4);
                                                                @endphp
                                                                <tr class="table-{{ $poCatMcat['pi_bg_color'] }}">
                                                                    <td class="text-center">{{ ++$i }}</td>
                                                                    <td>{{ $poCatMcat['item_name'] }}</td>

                                                                    <td style="font-size: 8px!important;">
                                                                        {{ $poCatMcat['item_description'] }} <br>
                                                                        {{ $poCatMcat['composition'] }}
                                                                        {{ $poCatMcat['construction']?', '.$poCatMcat['construction']:'' }}
                                                                    </td>
                                                                    <td width="80">{{ $poCatMcat['sup_name'] }}
                                                                    </td>
                                                                    <td width="80">{{ $poCatMcat['art_name'] }}
                                                                    </td>
                                                                    @php 
                                                                        $extra_qty = number_format((($poCatMcat['consumption']/100)*$poCatMcat['extra_percent']), 2);
                                                                        $totalConsumption = number_format(($poCatMcat['consumption']+$extra_qty), 2);
                                                                    @endphp
                                                                    <td>
                                                                        {{ $totalConsumption }}
                                                                    </td>
                                                                    <td width="80">{{ $poCatMcat['uom'] }}</td>
                                                                    <td>{{ $poCatMcat['garments_qty'] }}</td>
                                                                    <td>{{ round($thisUnit,4) }}</td>
                                                                    <th>{{ $totalPrice }}</th>
                                                                    <td width="80"> {{ $poCatMcat['precost_req_qty'] }}</td>
                                                                    <td width="80"> {{ $poCatMcat['precost_value'] }}</td>
                                                                    <td>
                                                                        {{ $poCatMcat['pi_consumption'] }}
                                                                    </td>
                                                                    <td>
                                                                        {{ $poCatMcat['pi_unit_price'] }}
                                                                    </td>
                                                                    <td>
                                                                        {{ $poCatMcat['pi_total_price'] }}
                                                                    </td>
                                                                    <td>
                                                                        @php
                                                                            $postCM += round($totalPrice - (float)$poCatMcat['pi_total_price'], 4);
                                                                        @endphp
                                                                        @if($totalPrice - $poCatMcat['pi_total_price'] == 0)
                                                                        0.0000
                                                                        @else
                                                                        <a class="{{ $totalPrice - $poCatMcat['pi_total_price'] >= 0?'text-success':'text-red' }}">
                                                                            {{ round($totalPrice - $poCatMcat['pi_total_price'], 4) }}
                                                                        </a>
                                                                        @endif
                                                                    </td>
                                                                    <td>
                                                                        @foreach($poCatMcat['pi_info'] as $pi)
                                                                        <a class="text-primary" target="_blank" href='{{ url("/merch/proforma_invoice/pi_report/$pi->id") }}'>{{ \Str::limit($pi->pi_no, 15, '...') }}&nbsp;({{ $pi->pi_value }})</a><br>
                                                                        @endforeach
                                                                    </td>
                                                                    <td>
                                                                        {{ $poCatMcat['pi_value'] }}
                                                                    </td>
                                                                </tr>
                                                            @endforeach
                                                            <tr>
                                                                <th colspan="9" class="text-center">
                                                                    Total Finishing Price
                                                                </th>
                                                                <th>{{ round($netFinishing,4) }}</th>
                                                                <th>{{ round(collect($poCatMcatFinishing)->sum('precost_req_qty')??0,4) }}</th>
                                                                <th>{{ round(collect($poCatMcatFinishing)->sum('precost_value')??0,4) }}</th>
                                                                <th></th>
                                                                <th>{{ round(collect($poCatMcatFinishing)->sum('pi_unit_price')??0,4) }}</th>
                                                                <th>{{ round(collect($poCatMcatFinishing)->sum('pi_total_price')??0,4) }}</th>
                                                                <th colspan="2"></th>
                                                                <th>{{ round(collect($poCatMcatFinishing)->sum('pi_value')??0,4) }}</th>
                                                            </tr>
                                                        @endif
                                                        @if (count($special_operations) > 0)
                                                            @foreach ($special_operations as $special_operation)
                                                                <tr>
                                                                    <td colspan="6" class='text-center'>
                                                                        {{ $special_operation->opr_name }}</td>


                                                                    <td>
                                                                        {{ $special_operation->uom }}
                                                                    </td>
                                                                    <td></td>
                                                                    <td>
                                                                        {{ $special_operation->unit_price }}
                                                                    </td>

                                                                    <th>
                                                                        {{ round($special_operation->unit_price,4) }}
                                                                    </th>
                                                                    <td></td>
                                                                    <td></td>
                                                                    <td></td>
                                                                    <td></td>
                                                                    <td></td>
                                                                </tr>
                                                            @endforeach
                                                        @endif
                                                        <tr>
                                                            <td colspan="6" class="text-center">Testing Cost
                                                            </td>

                                                            <td>Piece</td>
                                                            <td></td>
                                                            <td>
                                                                {{ isset($other_cost->testing_cost) ? $other_cost->testing_cost : '' }}
                                                            </td>

                                                            <th>
                                                                {{ isset($other_cost->testing_cost) ? round($other_cost->testing_cost,4) : '' }}
                                                            </th>
                                                            <td></td>
                                                            <td></td>
                                                            <td></td>
                                                            <td></td>
                                                            <td></td>
                                                        </tr>
                                                        <tr>
                                                            <td colspan="6" class="text-center">CM
                                                            </td>

                                                            <td>Piece</td>
                                                            <td></td>
                                                            <td>
                                                                {{ isset($other_cost->cm) ? $other_cost->cm : '' }}
                                                            </td>

                                                            <th>
                                                                {{ isset($other_cost->cm) ? round($other_cost->cm,4) : '' }}
                                                            </th>
                                                            <td></td>
                                                            <td></td>
                                                            <td></td>
                                                            <td></td>
                                                            <td></td>
                                                            <td>{{ round($postCM,4) }}</td>
                                                            <td class="text-center">POST CM</td>
                                                            <td class="text-center fwb">{{ round($other_cost->cm,4) + round($postCM,4) }}</td>
                                                        </tr>
                                                        <tr>
                                                            <td colspan="6" class="text-center">
                                                                Commercial Cost
                                                            </td>
                                                            <td></td>
                                                            <td></td>
                                                            <td>{{ isset($other_cost->commercial_cost) ? $other_cost->commercial_cost : '' }}</td>
                                                            <th>
                                                                {{ isset($other_cost->commercial_cost) ? round($other_cost->commercial_cost,4) : '' }}
                                                            </th>
                                                            <td></td>
                                                            <td></td>
                                                            <td></td>
                                                            <td></td>
                                                            <td></td>
                                                        </tr>
                                                        <tr>
                                                            <th colspan="9" class="text-center">Net FOB
                                                            </th>
                                                            <th>
                                                                {{ isset($other_cost->net_fob) ? round($other_cost->net_fob,4) : '' }}
                                                            </th>
                                                            <td></td>
                                                            <td></td>
                                                            <td></td>
                                                            <td></td>
                                                            <td></td>
                                                        </tr>
                                                        <tr>
                                                            <td colspan="6" class="text-center">
                                                                Buyer Commission
                                                            </td>
                                                            <td></td>
                                                            <td></td>
                                                            <td>
                                                                @php
                                                                    $buyer_comm = number_format($other_cost->net_fob * ($other_cost->buyer_comission_percent / 100), 2, '.', '');
                                                                @endphp
                                                                {{ $buyer_comm }}
                                                            </td>

                                                            <th>
                                                                {{ round($buyer_comm,4) }}
                                                            </th>
                                                                <td></td>
                                                            <td></td>
                                                            <td></td>
                                                            <td></td>
                                                            <td></td>
                                                        </tr>
                                                        <tr>
                                                            <th colspan="9" class="text-center">Buyer FOB
                                                            </th>
                                                            <th>
                                                                {{ isset($other_cost->buyer_fob) ? round($other_cost->buyer_fob,4) : '' }}
                                                            </th>
                                                            <td></td>
                                                            <td></td>
                                                            <td></td>
                                                            <td></td>
                                                            <td></td>
                                                        </tr>
                                                        <tr>
                                                            <td colspan="6" class="text-center">
                                                                Agent Commission
                                                            </td>
                                                            <td></td>
                                                            <td></td>
                                                            <td>
                                                                @php
                                                                    $agent_comm = number_format($other_cost->buyer_fob * ($other_cost->agent_comission_percent / 100), 2, '.', '');
                                                                @endphp
                                                                {{ $agent_comm }}
                                                            </td>
                                                            <th>
                                                                {{ round($agent_comm,4) }}
                                                            </th>
                                                            <td></td>
                                                            <td></td>
                                                            <td></td>
                                                            <td></td>
                                                            <td></td>
                                                        </tr>
                                                        <tr>
                                                            <th colspan="9" class="text-center">Agent FOB
                                                            </th>
                                                            <th>
                                                                {{ isset($other_cost->agent_fob) ? $other_cost->agent_fob : '' }}
                                                            </th>
                                                            <td></td>
                                                            <td></td>
                                                            <td></td>
                                                            <td></td>
                                                            <td></td>
                                                        </tr>
                                                        <tr>
                                                            <th colspan="9" class="text-center">Total FOB
                                                            </th>
                                                            <th>
                                                                {{ isset($other_cost->agent_fob) ? round($other_cost->agent_fob,4) : '' }}
                                                            </th>
                                                            <td></td>
                                                            <td></td>
                                                            <td></td>
                                                            <td></td>
                                                            <td></td>
                                                        </tr>
                                                    @else
                                                        <tr>
                                                            <td colspan="15">
                                                                <h4 class="text-center">No
                                                                    Costing found for this
                                                                    style</h4>
                                                            </td>
                                                        </tr>
                                                    @endif
                                                @else
                                                    <tr>
                                                        <td colspan="15">
                                                            <h4 class="text-center">No
                                                                BOM & Costing found for this
                                                                PO</h4>
                                                        </td>
                                                    </tr>
                                                @endif
                                            </tbody>
                                        </table>

                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div> <!-- end row -->
                        <div class="row mt-5 mr-3">
                            <div class="col-4 text-center">
                                <b>Created&nbsp;By</b>
                                <hr class="m-1" />
                                {{$order->prepared_by->name??''}}
                                <br />

                                {{$order->prepared_by->designation_name??''}}
                                <span>
                                    {{isset($order->prepared_by->department_name)?'('.$order->prepared_by->department_name.')':''}}
                                </span>
                            </div>
                            <div class="col-4 text-center">
                                <b>Checked&nbsp;By</b>
                                <hr class="m-1" />
                                @if ($order->costing_status==1)
                                    {{$order->checked_by->name??''}}
                                    <br>
                                    {{$order->checked_by->designation_name??''}}
                                    <span>
                                        {{isset($order->checked_by->department_name)?'('.$order->checked_by->department_name.')':''}}
                                    </span>
                                @endif
                            </div>
                            <div class="col-4 text-center">
                                <b>Approved&nbsp;By</b>
                                <hr class="m-1" />
                                @if ($order->costing_status==1)
                                    {{$order->approved_by->name??''}}
                                    <br>
                                    {{$order->approved_by->designation_name??''}}
                                    <span>
                                        {{isset($order->approved_by->department_name)?'('.$order->approved_by->department_name.')':''}}
                                    </span>
                                @endif
                            </div>

                        </div>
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



