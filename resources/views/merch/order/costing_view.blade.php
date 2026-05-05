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
        .pi-bg {
            background: #1909b38f;
            color: white;
        }
        .correction-bg {
            background: #1865d3e8;
            color: white;
        }
        .table-bordered thead th, .table-bordered thead td {
            border-bottom-width: 1px;
        }
        .cost_making{
            height: calc(100vh - 300px);
            overflow: auto;
        }
        .sticky-bottom {
            position: sticky;
            bottom: 0;
            background: #fff;
            border-top: 1px solid #ccc;
            z-index: 20
        }
        .sticky-bottom-sec {
            position: sticky;
            bottom: 26px;
            background: #fff;
            border-top: 1px solid #ccc;
            z-index: 20
        }
        .sticky-left-col {
          position: sticky;
          background-color: #fff;
          left: 0;
          z-index: 2;
        }
        .sticky-right-col {
          position: sticky;
          background-color: #f0f8ff;
          right: 0;
          z-index: 10;
        }
        table#bomCostingTable tr th.sticky-left-col {
          z-index: 12;
        }
        .table-bordered thead th, .table-bordered thead td {
            border-bottom-width: 0px !important;
        }
        .table thead th {
            border-bottom: 1px solid #dee2e6;
        }
        .selected-highlight {
            background-color: #089bab !important;
            color: white !important;
            transition: background-color 0.3s ease;
        }
        .selected-highlight b{
            color: white !important;
        }
        .table-warning th, .table-warning td, .table-warning thead th, .table-warning tbody + tbody {
            border-color: #dfd46a;
        }

        .checkbox-wrapper-22 .switch {
    display: inline-block;
    height: 34px;
    position: relative;
    width: 60px;
  }

  .checkbox-wrapper-22 .switch input {
    display:none;
  }

  .checkbox-wrapper-22 .slider {
    background-color: #ccc;
    bottom: 0;
    cursor: pointer;
    left: 0;
    position: absolute;
    right: 0;
    top: 0;
    transition: .4s;
  }

  .checkbox-wrapper-22 .slider:before {
    background-color: #fff;
    bottom: 4px;
    content: "";
    height: 26px;
    left: 4px;
    position: absolute;
    transition: .4s;
    width: 26px;
  }

  .checkbox-wrapper-22 input:checked + .slider {
    background-color: #66bb6a;
  }

  .checkbox-wrapper-22 input:checked + .slider:before {
    transform: translateX(26px);
  }

  .checkbox-wrapper-22 .slider.round {
    border-radius: 34px;
  }

  .checkbox-wrapper-22 .slider.round:before {
    border-radius: 50%;
  }
      .highlight-diff {
        background-color: #fff3cd !important;
        outline: 2px solid #089bab;
        transition: background-color 0.3s ease;
    }
    </style>
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">

    <script>
        function toggleContent(isChecked) {
            document.querySelectorAll('.toggle-visibility').forEach(content => {
                if (isChecked) {
                    content.classList.remove('d-none');
                    content.style.opacity = '0';
                    setTimeout(() => {
                        content.style.transition = 'opacity 0.4s ease';
                        content.style.opacity = '1';
                    }, 10);
                } else {
                    content.classList.add('d-none');
                }
            });
        }    
    </script>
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
                    <div class="panel-body" style="position: relative;">
                        <!-- <h4 class="font-weight-bold text-center" style="position: absolute; top: 79px; left: 45%;">
                            PRE-Costing
                            
                        </h4> -->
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
                                                            <td class="py-1 table-active font-weight-bold" >Order Status</td>
                                                            <th class="border-right py-1">
                                                                @php
                                                                    $badge = "warning";
                                                                    if($order->order_status == 'Completed') {
                                                                        $badge = "primary";
                                                                    }
                                                                @endphp
                                                                <span class="badge badge-{{$badge}}">{{ $order->order_status }}</span>
                                                            </th>
                                                            <td class="border-0 py-1 table-active  fwb text-red">Order Qty&nbsp;</td>
                                                            <th class="border-right py-1 fwb text-red">
                                                                {{ !empty($order->order_qty) ? $order->order_qty : null }}</th>
                                                            
                                                        </tr>
                                                        <tr class="border">
                                                            <td  class="border-0 py-1 table-active font-weight-bold">Buyer&nbsp;</td>
                                                            <th class="border-right py-1">{!! $getBuyer[$order->mr_buyer_b_id]->b_name ?? '' !!}</th>
                                                            <td  class="border-0 py-1 table-active font-weight-bold">SMV&nbsp;</td>
                                                            <th class="border-right py-1">
                                                                {{$order->style->stl_smv}}
                                                            </th>
                                                            <td class="border-0 py-1 table-active  fwb text-red" style="width:12%">Shipped Qty</td>
                                                            <th class="border-right py-1 fwb text-red">
                                                                {{ !empty($prodOrd->ship_qty) ? $prodOrd->ship_qty : 0 }}</th>
                                                        </tr>
                                                        <tr class="border">
                                                            <td class="py-1 table-active font-weight-bold">Style&nbsp;</td>
                                                            <th class="border-right py-1">{!! $order->style->stl_no ?? '' !!}</th>
                                                            <td class="py-1 table-active font-weight-bold">Season&nbsp;</td>
                                                            <th class="border-right py-1">{!! $getSeason[$order->style->mr_season_se_id]->se_name !!} - {{ $order->style->stl_year ?? '' }}</th>

                                                            <td class="border-0 py-1 table-active font-weight-bold">Cutting Qty</td>
                                                            <th class="border-right py-1">
                                                                {{ !empty($prodOrd->cutting) ? $prodOrd->cutting : 0 }}</th>
                                                        </tr>
                                                        <tr class="border">
                                                            <td  class="border-0 py-1 table-active font-weight-bold">Order&nbsp;No&nbsp;</td>
                                                            <th id="order_code" class="border-right py-1">
                                                                {{ !empty($order->order_code) ? $order->order_code : null }}
                                                                @if(!empty($order->master_order))
                                                                    <p class="text-red">
                                                                    Master - 
                                                                    @foreach($order->master_order as $ord)
                                                                    @if($ord->lib_qty > 0)
                                                                        {{ $ord->order_code }} ({{ $ord->lib_qty }}), 
                                                                    @endif
                                                                    @endforeach
                                                                    </p>
                                                                @endif
                                                            </th>
                                                            <td class="py-1 table-active font-weight-bold">Delivery Date&nbsp;</td>
                                                            <th class="border-right py-1">{{ custom_date_format($order->order_delivery_date) }}</th>

                                                            <td class="border-0 py-1 table-active font-weight-bold">Sewing Qty</td>
                                                            <th class="border-right py-1">
                                                                {{ !empty($prodOrd->sewing) ? $prodOrd->sewing : 0 }}</th>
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
                                                            <td class="border-0 py-1 table-active font-weight-bold">Wash Qty</td>
                                                            <th class="border-right py-1">
                                                                {{ !empty($prodOrd->wash) ? $prodOrd->wash : 0 }}</th>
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
                                                            <td class="border-0 py-1 table-active font-weight-bold">Finishing Qty</td>
                                                            <th class="border-right py-1">
                                                                {{ !empty($prodOrd->finishing) ? $prodOrd->finishing : 0 }}</th>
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
                                                            <td class="border-0 py-1 table-active font-weight-bold">Packing</td>
                                                            <th class="border-right py-1">
                                                                {{ !empty($prodOrd->packing) ? $prodOrd->packing : 0 }}</th>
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
                                                            <td class="border-0 py-1 table-active font-weight-bold">Cut To Ship Ratio</td>
                                                            <th class="border-right py-1">
                                                                {{ !empty($prodOrd->cut_to_ship_ratio) ? $prodOrd->cut_to_ship_ratio : 0 }}</th>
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
                        <div style="position: absolute; top: 20px; right: 20px;">
                            <div class="checkbox-wrapper-22">
                                <label class="switch" for="checkbox">
                                    <input type="checkbox" id="checkbox" onchange="toggleContent(this.checked)" />
                                    <div class="slider round"></div>
                                </label>
                            </div>
                        </div>
                        <div class="row mt-1">
                            <div class="col-md-12">
                                <div class="row">
                                    <div class="col-md-12">
                                        <div class="widget-body table-responsive cost_making" style="border-radius: 2px;">
                                            <table id="bomCostingTable" class="custom-font-table table table-bordered m-0" >
                                                <thead class="sticky-top" style="background: aliceblue;">
                                                    <tr>
                                                        <th width="5%" class="text-center" rowspan="2">SL</th>
                                                        <th width="6%" class="text-center sticky-left-col" rowspan="2" style="background: #f0f8ff">Item</th>
                                                        <th width="9%" class="text-center" rowspan="2">Supplier</th>
                                                        <th width="4%" class="text-center" rowspan="2">UOM</th>
                                                        <th class="text-center bg-warning border-0" colspan="5">Pre Costing</th>
                                                        <th class="text-center bg-primary border-0" colspan="9">Booking/PI</th>
                                                        <th class="text-center bg-info border-0" colspan="4">POST</th>
                                                        <th class="text-center bg-success border-0 d-none toggle-visibility" colspan="4">POST</th>
                                                        <th class="text-left" rowspan="2">Booking/PI</th>
                                                    </tr>
                                                    <tr class="nowrap">
                                                        <!-- pre costing -->
                                                        <th width="6%" class="text-center bg-warning">Unit&nbsp;Cons.</th>
                                                        <th width="4%" class="text-center bg-warning">Unit&nbsp;Price</th>
                                                        <th width="7%" class="text-center bg-warning">GMT Price</th>
                                                        <th width="7%" class="text-center bg-warning">Req.&nbsp;Qty</th>
                                                        <th width="7%" class="text-center bg-warning">Total&nbsp;Value</th>
                                                        <!-- booking/pi -->
                                                        <th width="6%" class="text-center pi-bg">Unit&nbsp;Cons.</th>
                                                        <th width="4%" class="text-center pi-bg">Unit&nbsp;Price</th>
                                                        <th width="6%" class="text-center pi-bg">GMT Price</th>
                                                        <th width="6%" class="text-center pi-bg">PI Qty</th>
                                                        <th width="6%" class="text-center pi-bg">Total Value</th>
                                                        <!-- correction -->
                                                        <th width="10%" class="text-center correction-bg">Unit Cons.</th>
                                                        <!-- <th width="10%" class="text-center correction-bg nowrap">Unit Price</th> -->
                                                        <th width="10%" class="text-center correction-bg">GMT Price</th>
                                                        <th width="10%" class="text-center correction-bg">PI Qty</th>
                                                        <th width="10%" class="text-center correction-bg">Total Value</th>

                                                        <th width="10%" class="text-center bg-info">Unit Cons.</th>
                                                        <th width="10%" class="text-center bg-info">GMT Price</th>
                                                        <th width="10%" class="text-center bg-info">PI Qty</th>
                                                        <th width="10%" class="text-center bg-info">Total Value</th>

                                                        <!-- post -->
                                                        <th width="10%" class="text-center bg-success d-none toggle-visibility">GMT Price Divi</th>
                                                        <th width="10%" class="text-center bg-success d-none toggle-visibility">Total Issue Qty</th>
                                                        <th width="10%" class="text-center bg-success d-none toggle-visibility">Total Issue Value</th>
                                                        <th width="10%" class="text-center bg-success d-none toggle-visibility">Total Ship Value</th>
                                                        
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    @php $postCM = 0; $i=0; @endphp
                                                    @if (!empty($other_cost) && $other_cost->agent_fob != 0)
                                                        @foreach($orderBomCost as $key => $poCatMact)
                                                            @php
                                                                $bomCollection = collect($poCatMact);
                                                            @endphp
                                                            @foreach ($poCatMact as $poCatMcat)
                                                                @php
                                                                    $totalPrice = round($poCatMcat['total_price'],4);
                                                                @endphp
                                                                <tr class="table-{{ $poCatMcat['pi_bg_color'] }}">
                                                                    <td class="text-center">{{ ++$i }}</td>
                                                                    <td class="sticky-left-col">
                                                                        {{ $poCatMcat['item_name'] }}
                                                                    </td>
                                                                    <!-- <td style="font-size: 8px!important; word-wrap: break-word;">
                                                                        {{ $poCatMcat['item_description'] }} <br>
                                                                        {{ $poCatMcat['composition'] }}
                                                                        {{ $poCatMcat['construction']?', '.$poCatMcat['construction']:'' }}
                                                                    </td> -->
                                                                    <td width="80" style="word-wrap: break-word;">
                                                                        <p class="nowrap">{{ $poCatMcat['sup_name'] }}</p>
                                                                        <p class="nowrap">{{ $poCatMcat['art_name'] }}</p>
                                                                    </td>
                                                                    <td width="80"> {{ $poCatMcat['uom'] }}</td>
                                                                    @php 
                                                                        $extra_qty = number_format((($poCatMcat['consumption']/100)*$poCatMcat['extra_percent']), 2);
                                                                        $totalConsumption = number_format(($poCatMcat['consumption']+$extra_qty), 4);
                                                                        
                                                                    @endphp
                                                                    <td class="con_{{$poCatMcat['id']}}">
                                                                        {{ round($totalConsumption,4) }}
                                                                    </td>
                                                                    
                                                                    <!-- <td>{{ $poCatMcat['garments_qty'] }}</td> -->
                                                                    <td class="unit_price_{{$poCatMcat['id']}}">{{ round($poCatMcat['precost_unit_price'],4) }}</td>
                                                                    <th class="gmt_price_{{$poCatMcat['id']}}">{{ round($poCatMcat['total_price'],4) }}</th>
                                                                    <!-- <th class="gmt_price_{{$poCatMcat['id']}}"
                                                                        data-pi="{{ $poCatMcat['pi_total_price'] }}"
                                                                        data-post="{{ $poCatMcat['post_price'] }}">
                                                                        {{ round($poCatMcat['total_price'],4) }}
                                                                    </th> -->

                                                                    <td class="gmt_qty_{{$poCatMcat['id']}}" width="80"> {{ $poCatMcat['precost_req_qty'] }}
                                                                        </td>
                                                                    <td class="t_value_{{$poCatMcat['id']}}" width="80"> {{ $poCatMcat['precost_value'] }}</td>
                                                                    
                                                                    <td class="con_{{$poCatMcat['id']}}">
                                                                        {{ round($poCatMcat['pi_consumption'],4) }}
                                                                    </td>
                                                                    <td class="unit_price_{{$poCatMcat['id']}}">
                                                                        {{ $poCatMcat['pi_unit_price'] }}
                                                                    </td>
                                                                    <!-- <td class="gmt_price_{{$poCatMcat['id']}}">
                                                                        {{ $poCatMcat['pi_total_price'] }}
                                                                    </td> -->
                                                                    <td class="gmt_price_{{$poCatMcat['id']}}"
                                                                        data-pi="{{ $poCatMcat['pi_total_price'] }}"
                                                                        data-post="{{ $poCatMcat['post_price'] }}"
                                                                        data-mcat="{{ $poCatMcat['mcat_id'] }}">
                                                                        {{ round($poCatMcat['pi_total_price'], 7) }}
                                                                    </td>
                                                                    <td class="gmt_qty_{{$poCatMcat['id']}}">
                                                                        {{ $poCatMcat['pi_qty'] }}
                                                                    </td>
                                                                    <td class="t_value_{{$poCatMcat['id']}}">
                                                                        {{ $poCatMcat['pi_value'] }}
                                                                    </td>
                                                                    <td class="con_{{$poCatMcat['id']}}">
                                                                        {{ $poCatMcat['post_pi_consumption'] }}
                                                                    </td>
                                                                    <!-- <td class="unit_price_{{$poCatMcat['id']}}">
                                                                        
                                                                    </td> -->
                                                                    <!-- <td class="gmt_price_{{$poCatMcat['id']}}">
                                                                        {{ $poCatMcat['post_price'] }}
                                                                    </td> -->
                                                                    <td class="gmt_price_{{$poCatMcat['id']}}"
                                                                        data-pi="{{ $poCatMcat['pi_total_price'] }}"
                                                                        data-post="{{ $poCatMcat['post_price'] }}"
                                                                        data-mcat="{{ $poCatMcat['mcat_id'] }}">
                                                                        {{ $poCatMcat['post_price'] }}
                                                                    </td>
                                                                    <td class="gmt_qty_{{$poCatMcat['id']}}">
                                                                        {{ $poCatMcat['post_pi_qty'] }}
                                                                    </td>
                                                                    <td class="t_value_{{$poCatMcat['id']}} text-right" title="PI value: {{ $poCatMcat['pi_value'] }}" style="{{ (float)$poCatMcat['pi_value'] != (float)$poCatMcat['post_value'] ? 'background-color: #fffd91;' : '' }}">
                                                                        {{ $poCatMcat['post_value'] }}
                                                                    </td>

                                                                    <!-- Start of: For calculation with shippting qty -->
                                                                    <td class="con_{{$poCatMcat['id']}}">
                                                                        {{ $poCatMcat['post_pi_consumption'] }}
                                                                    </td>
                                                                    <td class="gmt_price_{{$poCatMcat['id']}}">
                                                                        {{ $poCatMcat['post_price'] }}
                                                                    </td>
                                                                    <td class="gmt_qty_{{$poCatMcat['id']}}">
                                                                        {{ $poCatMcat['post_pi_qty'] }}
                                                                    </td>
                                                                    {{-- $poCatMcat['post_value'] --}}
                                                                    <td class="t_value_{{$poCatMcat['id']}} text-right" title="PI value: {{ $poCatMcat['pi_value'] }}" style="{{ (float)$poCatMcat['pi_value'] != (float)$poCatMcat['post_value'] ? 'background-color: #fffd91;' : '' }}">
                                                                        
                                                                        {{ round($poCatMcat['post_price'] * $prodOrd->ship_qty, 4) }}
                                                                    </td>
                                                                    <!-- End of: For calculation with shippting qty -->

                                                                    <td class="d-none toggle-visibility">
                                                                        @php
                                                                            $postCM += round($totalPrice - (float)$poCatMcat['post_price'], 4);
                                                                        @endphp
                                                                        @if($poCatMcat['price_diff'] == 0)
                                                                        0.0000
                                                                        @else
                                                                        <a class="{{ $poCatMcat['price_diff'] >= 0?'text-success':'text-red' }}">
                                                                            {{ round($poCatMcat['price_diff'], 4) }}
                                                                        </a>
                                                                        @endif
                                                                    </td>
                                                                    <td class="gmt_qty_{{$poCatMcat['id']}} d-none toggle-visibility">
                                                                        @if($poCatMcat['issue_qty'] > 0)
                                                                        <a class="preview-issue"
                                                                           data-qty="{{ $poCatMcat['issue_qty'] }}"
                                                                           data-item="{{ $poCatMcat['item_name'] }}"
                                                                           data-history='@json($poCatMcat["issue_history"])'>
                                                                            {{ $poCatMcat['issue_qty'] }}
                                                                        </a>
                                                                        @else
                                                                        0
                                                                        @endif
                                                                    </td>
                                                                    <td class="t_value_{{$poCatMcat['id']}} d-none toggle-visibility">
                                                                        {{ $poCatMcat['issue_value'] }}
                                                                    </td>
                                                                    <td class="t_value_{{$poCatMcat['id']}} d-none toggle-visibility">
                                                                        {{ $poCatMcat['ship_value'] }}
                                                                    </td>
                                                                    <td nowrap>
                                                                        @foreach($poCatMcat['pi_info'] as $pi)
                                                                        <a class="text-primary" target="_blank" href='{{ url("/merch/proforma_invoice/pi_report/$pi->id") }}'>{{ \Str::limit($pi->pi_no, 15, '...') }}&nbsp;({{ $pi->pi_value }})</a>, 
                                                                        @endforeach
                                                                    </td>
                                                                </tr>
                                                            @endforeach
                                                            <tr>
                                                                <th></th>
                                                                <th class="text-left capitalize nowrap sticky-left-col">{{ $key == 1 ? 'Fabric' : ($key == 2 ? 'Sewing Accessories' : 'Finishing Accessories') }} Cost
                                                                </th>
                                                                <th colspan="4"></th>
                                                                <th>{{ round($bomCollection->sum('total_price')??0,4) }}</th>
                                                                <th>{{ round($bomCollection->sum('precost_req_qty')??0,4) }}</th>
                                                                <th>{{ round($bomCollection->sum('precost_value')??0,4) }}</th>
                                                                <!-- pi part -->
                                                                <th>{{ round($bomCollection->sum('pi_consumption')??0,4) }}</th>
                                                                <td></td>
                                                                <th>{{ round($bomCollection->sum('pi_total_price')??0,4) }}</th>
                                                                <th>{{ round($bomCollection->sum('pi_qty')??0,2) }}</th>
                                                                <th>{{ round($bomCollection->sum('pi_value')??0,2) }}</th>
                                                                <!-- pi collection part -->
                                                                <th>{{ round($bomCollection->sum('post_pi_consumption')??0,4) }}</th>
                                                                <th>{{ round($bomCollection->sum('post_price')??0,4) }}</th>
                                                                <th>{{ round($bomCollection->sum('post_pi_qty')??0,2) }}</th>
                                                                <th class="text-right">
                                                                    {{ round($bomCollection->sum('post_value')??0,2) }}
                                                                </th>

                                                                <th>{{ round($bomCollection->sum('post_pi_consumption')??0,4) }}</th>
                                                                <th>{{ round($bomCollection->sum('post_price')??0,4) }}</th>
                                                                <th>{{ round($bomCollection->sum('post_pi_qty')??0,2) }}</th>
                                                                <th class="text-right">
                                                                    {{ round(($bomCollection->sum('post_price')??0)*$prodOrd->ship_qty,2) }}
                                                                </th>

                                                                <!-- post part -->
                                                                <th class="d-none toggle-visibility"></th>
                                                                <th class="d-none toggle-visibility"></th>
                                                                <th class="d-none toggle-visibility"></th>
                                                                <th class="d-none toggle-visibility">{{ round($bomCollection->sum('ship_value')??0,2) }}</th>
                                                                <th></th>
                                                            </tr>
                                                        @endforeach
                                                        <tr>
                                                            <td colspan="20">&nbsp;</td>
                                                        </tr>
                                                        <!-- total trims -->
                                                        @php

                                                            $fabricData = collect($poBomNCosting)->where('mcat_id', 1);
                                                            $trimsData = collect($poBomNCosting)->where('mcat_id', '!=', 1);
                                                            $materialData = collect($poBomNCosting);
                                                            $gmtPerPrice = ($materialData->sum('total_price')??0) + $summary['sp_costing'] + $summary['extra_costing'];
                                                            $gmtPiPrice = ($materialData->sum('pi_total_price')??0) + $summary['sp_costing'] + $summary['extra_costing'];
                                                            $gmtPostPrice = ($materialData->sum('post_price')??0) + $special_operations_material->sum('post_price');
                                                            $totalPreValue = $materialData->sum('precost_value')??0;
                                                            $totalPiValue = $materialData->sum('pi_value')??0;
                                                            $totalPostValue = $materialData->sum('post_value')??0;
                                                            $totalShipValue = $materialData->sum('ship_value')??0;
                                                            $totalIssueValue = $materialData->sum('issue_value')??0;
                                                            
                                                            $spTotalValue = round($summary['sp_costing'] * $order->order_qty,2);
                                                            $spShipValue = round($summary['sp_costing'] * $prodOrd->ship_qty,2);

                                                            $extraTotalValue = round($summary['extra_costing'] * $order->order_qty,2);
                                                            $extraShipValue = round($summary['extra_costing'] * $prodOrd->ship_qty,2);

                                                            $matTotalValue = round(($materialData->sum('precost_value')??0) + $spTotalValue + $extraTotalValue,2);
                                                            $matPiTotalValue = round(($materialData->sum('pi_value')??0) + $spTotalValue + $extraTotalValue,2);
                                                            $matPostTotalValue = round(($materialData->sum('post_value')??0) + ($special_operations->sum('post_price') * $order->order_qty) + $extraTotalValue,2);

                                                            $matShipTotalValue = round(($materialData->sum('ship_value')??0) + $spShipValue + $extraShipValue,2);

                                                            $totalFobValue = round($other_cost->agent_fob*$order->order_qty,2);
                                                            $totalFobShipValue = round($other_cost->agent_fob * $prodOrd->ship_qty,2);

                                                            $totalShipQty = $prodOrd->ship_qty == 0?1:$prodOrd->ship_qty;
                                                            $totalOrdQty = $order->order_qty == 0?1:$order->order_qty;
                                                            
                                                            $orderQty = $order->order_qty > 0 ? $order->order_qty : 1;
                                                            $preCostCM = round(($totalFobValue - $matTotalValue)/$orderQty, 4);
                                                            $piCostCM = round(($totalFobValue - $matPiTotalValue)/$orderQty, 4);
                                                            $postCostCM = round(($totalFobValue - $matPostTotalValue)/$orderQty, 4);
                                                            
                                                            $shipCostCM = $totalShipQty ? round(($totalFobShipValue - $matShipTotalValue)/$totalShipQty, 4) : 0;
                                            
                                                            $postCm = $other_cost->agent_fob - ($fabricData->sum('post_price') + $trimsData->sum('post_price') + $special_operations->sum('post_price') + array_sum($summary['extra']['post_cost']));

                                                            $postNetFob = $fabricData->sum('post_price') + $trimsData->sum('post_price') + $other_cost->cm + $poBomNCosting->sum('price_diff') + $special_operations->sum('post_price') + array_sum($summary['extra']['post_cost']);

                                                            /* dd(
                                                                "net fob: ".$postNetFob.
                                                                "fab: ". $fabricData->sum('post_price'). 
                                                                "trims: " . $trimsData->sum('post_price').
                                                                "cm: ".$other_cost->cm.
                                                                "post cm: ".$poBomNCosting->sum('price_diff').
                                                                "sp: ".$special_operations->sum('post_price').
                                                                "extra: ".array_sum($summary['extra']['post_cost'])
                                                            ); */
                                                            $totalMaterialCostByShip = 0;
                                                        @endphp
                                                        <tr>
                                                            <th colspan="2" class="text-left capitalize nowrap sticky-left-col">Fabric Cost
                                                            </th>
                                                            <th colspan="4"></th>
                                                            <th class="fab_gmt_price">{{ round($fabricData->sum('total_price')??0,4) }}</th>
                                                            <th class="fab_req_qty">{{ round($fabricData->sum('precost_req_qty')??0,4) }}</th>
                                                            <th class="fab_total_value">{{ round($fabricData->sum('precost_value')??0,4) }}</th>
                                                            <!-- pi part -->
                                                            <th></th>
                                                            <td></td>
                                                            <th class="fab_gmt_price">{{ round($fabricData->sum('pi_total_price')??0,4) }}</th>
                                                            <th class="fab_req_qty">{{ round($fabricData->sum('pi_qty')??0,2) }}</th>
                                                            <th class="fab_total_value">{{ round($fabricData->sum('pi_value')??0,2) }}</th>
                                                            <!-- pi collection part -->
                                                            <th class="nowrap">Diff: <a id="fabric-diff-trigger" style="cursor:pointer;">{{ round($fabricData->sum('pi_total_price')??0,4) - round($fabricData->sum('post_price')??0,4) }}</a></th>
                                                            <th class="fab_gmt_price">{{ round($fabricData->sum('post_price')??0,4) }}</th>
                                                            <th class="fab_req_qty">{{ round($fabricData->sum('post_pi_qty')??0,2) }}</th>
                                                            @php
                                                                $totalFabricValue = (($fabricData->sum('post_price')??0) * $prodOrd->ship_qty);
                                                                $totalFabricOrdValue = (($fabricData->sum('post_price')??0) * $totalOrdQty);
                                                            @endphp
                                                            <th class="fab_total_value">{{ round($totalFabricOrdValue??0,4) }}</th>
                                                            
                                                            <th></th>
                                                            <th class="fab_gmt_price">{{ round($fabricData->sum('post_price')??0,4) }}</th>
                                                            <th class="fab_req_qty">{{ round($fabricData->sum('post_pi_qty')??0,2) }}</th>

                                                                {{-- $totalFabricValue = $fabricData->sum('post_value'); --}}
                                                            
                                                            <th class="fab_total_value">{{ round($totalFabricValue??0,4) }}</th>
                                                            @php
                                                                $totalMaterialCostByShip += $totalFabricValue;
                                                            @endphp
                                                            
                                                            <!-- post part -->
                                                            <th class="{{ $fabricData->sum('price_diff') < 0?'text-red':'text-success' }} d-none toggle-visibility">{{ round($fabricData->sum('price_diff')??0,4) }}</th>
                                                            <th class="d-none toggle-visibility">
                                                                {{ round($fabricData->sum('issue_qty')??0,2) }}
                                                            </th>
                                                            <th class="fab_total_value d-none toggle-visibility">
                                                                {{ round($fabricData->sum('issue_value')??0,2) }}
                                                            </th>
                                                            <th class="fab_total_value d-none toggle-visibility">{{ round($fabricData->sum('ship_value')??0,2) }}</th>
                                                            <th></th>
                                                        </tr>
                                                        <tr>
                                                            <th colspan="2" class="text-left capitalize nowrap sticky-left-col">Trims Cost
                                                            </th>
                                                            <th colspan="4"></th>
                                                            <th class="trims_gmt_price">{{ round($trimsData->sum('total_price')??0,4) }}</th>
                                                            <th class="trims_req_qty">{{ round($trimsData->sum('precost_req_qty')??0,4) }}</th>
                                                            <th class="trims_total_value">{{ round($trimsData->sum('precost_value')??0,4) }}</th>
                                                            <!-- pi part -->
                                                            <th></th>
                                                            <td></td>
                                                            <th class="trims_gmt_price">{{ round($trimsData->sum('pi_total_price')??0,4) }}</th>
                                                            <th class="trims_req_qty">{{ round($trimsData->sum('pi_qty')??0,2) }}</th>
                                                            <th class="trims_total_value">{{ round($trimsData->sum('pi_value')??0,2) }}</th>
                                                            <!-- pi collection part -->
                                                            <th class="nowrap">Diff: <a id="trim-diff-trigger" style="cursor:pointer;">{{ round($trimsData->sum('pi_total_price')??0,4) - round($trimsData->sum('post_price')??0,4) }}</a></th>
                                                            <th class="trims_gmt_price">{{ round($trimsData->sum('post_price')??0,4) }}</th>
                                                            <th class="trims_req_qty">{{ round($trimsData->sum('post_pi_qty')??0,2) }}</th>
                                                            @php
                                                                $trimsTotalValue = (($trimsData->sum('post_price')??0) * $prodOrd->ship_qty);
                                                                $trimsTotalOrdValue = (($trimsData->sum('post_price')??0) * $totalOrdQty);
                                                            @endphp
                                                            <th class="trims_total_value">{{ round($trimsTotalOrdValue??0,4) }}</th>
                                                            
                                                            <th></th>
                                                            <th class="trims_gmt_price">{{ round($trimsData->sum('post_price')??0,4) }}</th>
                                                            <th class="trims_req_qty">{{ round($trimsData->sum('post_pi_qty')??0,2) }}</th>
                                                            {{-- $trimsTotalValue = $trimsData->sum('post_value'); --}}
                                                            
                                                            <th class="trims_total_value">
                                                                {{ round($trimsTotalValue??0,4) }}
                                                            </th>
                                                            @php
                                                                $totalMaterialCostByShip += $trimsTotalValue;
                                                            @endphp

                                                            <!-- post part -->
                                                            <th class="{{ $trimsData->sum('price_diff') < 0?'text-red':'text-success' }} d-none toggle-visibility">{{ round($trimsData->sum('price_diff')??0,4) }}</th>
                                                            <th class="d-none toggle-visibility">
                                                                {{ round($trimsData->sum('issue_qty')??0,2) }}        
                                                            </th>
                                                            <th class="trims_total_value d-none toggle-visibility">
                                                                {{ round($trimsData->sum('issue_value')??0,2) }}
                                                            </th>
                                                            <th class="trims_total_value d-none toggle-visibility">{{ round($trimsData->sum('ship_value')??0,2) }}</th>
                                                            <th></th>
                                                        </tr>
                                                        @if (count($special_operations) > 0)
                                                        @foreach ($special_operations as $special_operation)
                                                            <tr>
                                                                <th colspan="2" class="text-left capitalize nowrap sticky-left-col">{{ $special_operation->opr_name }} Cost
                                                                </th>
                                                                <td class='text-center'></td>
                                                                <td>
                                                                    {{ $special_operation->uom }}
                                                                </td>
                                                                <td></td>
                                                                <td>
                                                                    {{ $special_operation->unit_price }}
                                                                </td>

                                                                <th class="sp_cost_{{$special_operation->opr_name}}">
                                                                    {{ round($special_operation->unit_price,4) }}
                                                                </th>
                                                                <th>{{ $order->order_qty }}</th>
                                                                <th class="sp_value_{{$special_operation->opr_name}}">{{ round(((float)($special_operation->unit_price ?? 0) * (float)($order->order_qty ?? 0)), 2) }}</th>
                                                                @if(in_array($special_operation->opr_id, [9,11,16,17]))
                                                                <td colspan="2"></td>
                                                                <th class="sp_cost_{{$special_operation->opr_name}}">{{ round($special_operation->unit_price,4) }}</th>
                                                                <td colspan="2"></td>
                                                                <th class="sp_value_{{ Str::slug($special_operation->opr_name) }} d-none toggle-visibility">
                                                                    {{ round((float)$special_operation->unit_price * (float)($prodOrd->ship_qty ?? 0), 2) }}
                                                                </th>
                                                                <td></td>
                                                                <th class="sp_cost_{{$special_operation->opr_name}}">{{ round($special_operation->post_price,4) }}</th>
                                                                <td></td>
                                                                <th class="sp_value_{{$special_operation->opr_name}}">{{ round(($special_operation->post_price * $order->order_qty),4) }}</th>
                                                                
                                                                <td></td>
                                                                <th class="sp_cost_{{$special_operation->opr_name}}">{{ round($special_operation->post_price,4) }}</th>
                                                                <td></td>
                                                                @php
                                                                $specialOperationByShipQty = $special_operation->post_price * $prodOrd->ship_qty;
                                                                @endphp
                                                                <th class="sp_value_{{$special_operation->opr_name}}">{{ round(($specialOperationByShipQty),2) }}</th>
                                                                @php
                                                                $totalMaterialCostByShip += $specialOperationByShipQty;
                                                                @endphp

                                                                <td colspan="3" class="d-none toggle-visibility"></td>
                                                                <th class="sp_value_{{$special_operation->opr_name}} d-none toggle-visibility">{{ round((float)$special_operation->unit_price * (float)($prodOrd->ship_qty ?? 0), 2) }}</th>
                                                                <td></td>
                                                                @else
                                                                <td colspan="17"></td>
                                                                @endif
                                                            </tr>
                                                        @endforeach
                                                        @endif
                                                        
                                                        @foreach($summary['extra']['pre_cost'] as $key => $extra)
                                                        @if($extra > 0)
                                                        <tr>
                                                            <th colspan="2" class="text-left capitalize nowrap sticky-left-col">{{ ucwords(str_replace('_', ' ', $key)) }}
                                                            </th>
                                                            <td></td>
                                                            <td>Piece</td>
                                                            <td></td>
                                                            <td>
                                                                {{ $extra??0 }}
                                                            </td>

                                                            <th class="extra_{{ $key }}">
                                                                {{ $extra??0 }}
                                                            </th>
                                                            <th>{{ $order->order_qty }}</th>
                                                            <th class="extra_value_">{{ round(($extra * $order->order_qty),2) }}</th>
                                                            <!-- <td></td>
                                                            <td></td>
                                                            <td></td> -->
                                                            <!-- <th class="extra_{{ $key }}">{{ $extra??0 }}</th> -->
                                                            <!-- <td></td>
                                                            <td></td> -->
                                                            <!-- <th class="extra_value_">{{ round(($extra * $order->order_qty),4) }}</th> -->
                                                            <!-- <td></td> -->
                                                            @php 
                                                            $additionalCostGmt = $summary['extra']['post_cost']['post_'.$key]??0;
                                                            @endphp
                                                            <!-- <th class="extra_{{ $key }}">{{ $additionalCostGmt }}</th> -->
                                                            <!-- <td></td>
                                                            <td></td>
                                                            <td></td> -->
                                                            <!-- <th>{{ $additionalCostGmt * $order->order_qty }}</th> -->
                                                            <!-- <td></td>
                                                            <td></td> -->
                                                            <!-- <th class="extra_{{ $key }}">{{ round($additionalCostGmt, 4) }}</th> -->
                                                            @php
                                                                $additionalCostValue = (float)$additionalCostGmt * (float)$prodOrd->ship_qty;
                                                            @endphp
                                                            <!-- <th>{{ $additionalCostValue }}</th> -->
                                                            @php
                                                                $totalMaterialCostByShip += $additionalCostValue;
                                                            @endphp
                                                            <td colspan="18"></td>
                                                        </tr>
                                                        @endif
                                                        @endforeach
                                                        <tr>
                                                            <th colspan="2" class="text-left capitalize nowrap sticky-left-col">Material Cost
                                                            </th>
                                                            <th colspan="4"></th>
                                                            <th class="fab_gmt_price">{{ round($gmtPerPrice,4) }}</th>
                                                            <th></th>
                                                            <th class="fab_total_value">
                                                                {{ $matTotalValue }}
                                                            </th>
                                                            <!-- pi part -->
                                                            <th></th>
                                                            <td></td>
                                                            <th class="fab_gmt_price">
                                                                {{ round($gmtPiPrice,4) }}
                                                            </th>
                                                            <th></th>
                                                            <th class="fab_total_value">
                                                                {{ $matPiTotalValue }}
                                                            </th>
                                                            <!-- pi collection part -->
                                                            <th class="nowrap">Diff: <a id="all-diff-trigger" style="cursor:pointer;">{{ round($gmtPiPrice,4) - round($gmtPostPrice,4) }}</a></th>
                                                            <th class="fab_gmt_price">{{ round($gmtPostPrice,4) }}</th>
                                                            <th></th>
                                                            <th class="fab_total_value">{{ round($gmtPostPrice*$totalOrdQty,4) }}</th>
                                                            
                                                            <th></th>
                                                            <th class="fab_gmt_price">{{ round($gmtPostPrice,4) }}</th>
                                                            <th></th>
                                                            <th class="fab_total_value">{{ $totalMaterialCostByShip }}</th>

                                                            <!-- post part -->
                                                            <th class="{{ $materialData->sum('price_diff') < 0?'text-red':'text-success' }} d-none toggle-visibility">{{ round($materialData->sum('price_diff')??0,4) }}</th>
                                                            <th class="d-none toggle-visibility">
                                                                {{ round($materialData->sum('issue_qty')??0,2) }}
                                                            </th>
                                                            <th class="fab_total_value d-none toggle-visibility">
                                                                {{ round($materialData->sum('issue_value')??0,2) }}
                                                            </th>
                                                            <th class="fab_total_value d-none toggle-visibility">{{ $matShipTotalValue }}</th>
                                                            <th></th>
                                                        </tr>
                                                        <tr>
                                                            <th colspan="2" class="text-left capitalize nowrap sticky-left-col">CM Cost
                                                            </th>
                                                            <td></td>
                                                            <td>Piece</td>
                                                            <td></td>
                                                            <td>
                                                                
                                                            </td>

                                                            <th class="cm_column" nowrap>
                                                                {{ isset($other_cost->cm) ? round($other_cost->cm,4) : '' }} / {{ $preCostCM }}
                                                            </th>
                                                            <td></td>
                                                            <th class="cm_value">{{ round($preCostCM * $order->order_qty, 4) }}</th>
                                                            <td colspan="2"></td>
                                                            <td class="cm_column">
                                                                <b class="{{ $postCostCM < 0?'text-red':'text-success' }}">{{ $piCostCM }}</b>
                                                            </td>
                                                            <td></td>
                                                            <th class="cm_value">{{ round($piCostCM * $order->order_qty, 4) }}</th>
                                                            <td></td>
                                                            <td class="cm_column">
                                                                <b class="{{ $postCostCM < 0?'text-red':'text-success' }}">{{ $order->order_status == 'Completed'?$other_cost->post_cm:0 }}</b>
                                                            </td>
                                                            <td></td>
                                                            <th class="cm_value">{{ round(($other_cost->post_cm??0) * $order->order_qty, 4) }}</th>
                                                            @php
                                                                $calPostCM = collect($poBomNCosting)->sum('price_diff')??0;
                                                            @endphp

                                                            <td>&nbsp;</td>
                                                                                                                                                    
                                                            <td class="cm_column text-success" style="font-weight: 700; font-size: 12px !important;">
                                                                <!-- {{ $prodOrd->ship_qty > 0 ? number_format((($selling_fob * $prodOrd->ship_qty) - $totalMaterialCostByShip) / $prodOrd->ship_qty, 2, '.', '') : 0 }} -->
                                                                {{ $order->order_status == 'Completed'?$other_cost->post_cm:0 }}
                                                            </td>
                                                            <td>&nbsp;</td>
                                                            <td style="font-weight: 700" title="fob:{{$totalFobShipValue}} - cost: {{$totalMaterialCostByShip}}">
                                                                <!-- {{ number_format(($selling_fob * $prodOrd->ship_qty) - $totalMaterialCostByShip, 2, '.', '') }} -->
                                                                {{ round(($other_cost->post_cm??0) * $prodOrd->ship_qty, 4) }}
                                                            </td>

                                                            <td class="d-none toggle-visibility">
                                                                <b class="{{ $calPostCM < 0?'text-red':'text-success' }}">{{ round($calPostCM,4) }}</b>
                                                            </td>
                                                            <th class="d-none toggle-visibility">POST CM</th>
                                                            <td class="cm_column d-none toggle-visibility">
                                                                <b class="{{ $shipCostCM < 0?'text-red':'text-success' }}">{{ $shipCostCM }}</b>
                                                            </td>
                                                            <th class="cm_value d-none toggle-visibility">{{ round($shipCostCM * $prodOrd->ship_qty, 4) }}</th>
                                                        </tr>
                                                        <tr>
                                                            <th colspan="2" class="text-left capitalize nowrap sticky-left-col">Net FOB
                                                            </th>
                                                            <td></td>
                                                            <th colspan="3" class="text-center">
                                                            </th>
                                                            <th class="net_fob">
                                                                {{ isset($other_cost->net_fob) ? round($other_cost->net_fob,4) : '' }}
                                                            </th>
                                                            <td></td>
                                                            <th class="net_value">{{ round($totalPreValue, 4) }}</th>
                                                            <td></td>
                                                            <td></td>
                                                            <th class="net_fob">
                                                                {{ isset($other_cost->pi_net_fob) ? round($other_cost->pi_net_fob,4) : '' }}
                                                            </th>
                                                            <td></td>
                                                            <th class="net_value">{{ round($totalPiValue, 4) }}</th>
                                                            <td></td>
                                                            <th class="net_fob">
                                                                {{ $selling_fob }}
                                                            </th>
                                                            <td></td>
                                                            <th class="net_value">{{ round($selling_fob*$order->order_qty, 4) }}</th>
                                                            
                                                            @php
                                                            $netFobGMT = round($gmtPostPrice,4) + ($prodOrd->ship_qty > 0 ? (($totalFobShipValue - $totalMaterialCostByShip) / $prodOrd->ship_qty) : 0);
                                                            $netFobValue = $totalMaterialCostByShip + $totalFobShipValue - $totalMaterialCostByShip;
                                                            @endphp

                                                            <td>&nbsp;</td>
                                                            <td style="font-weight: 700;"></td>
                                                            <td>&nbsp;</td>
                                                            <td style="font-weight: 700;"></td>

                                                            <td colspan="2" class="d-none toggle-visibility"></td>
                                                            <th class="net_value d-none toggle-visibility">{{ round($totalIssueValue, 4) }}</th>
                                                            <th class="net_value d-none toggle-visibility">{{ round($totalShipValue, 4) }}</th>
                                                        </tr>
                                                        <tr>
                                                            <th colspan="2" class="text-left capitalize nowrap sticky-left-col">Buyer Commission
                                                            </th>
                                                            <td></td>
                                                            <td></td>
                                                            <td></td>
                                                            <td>
                                                                @php
                                                                    $buyer_comm = number_format($other_cost->net_fob * ($other_cost->buyer_comission_percent / 100), 2, '.', '');
                                                                @endphp
                                                                {{ $buyer_comm }}
                                                            </td>

                                                            <th class="buyer_commission">
                                                                {{ round($buyer_comm,4) }}
                                                            </th>
                                                            <td colspan="4"></td>
                                                            <th class="buyer_commission">
                                                                {{ round($buyer_comm,4) }}
                                                            </th>
                                                            <td colspan="3"></td>
                                                            <th class="buyer_commission">
                                                                <!-- {{ round($buyer_comm,4) }} -->
                                                            </th>
                                                            <td colspan="3"></td>
                                                            <th class="buyer_commission">
                                                                <!-- {{ round($buyer_comm,4) }} -->
                                                            </th>
                                                            <td colspan="7"></td>
                                                        </tr>
                                                        <tr>
                                                            <th colspan="6" class="text-center">Buyer FOB
                                                            </th>
                                                            <th class="buyer_fob">
                                                                {{ isset($other_cost->buyer_fob) ? round($other_cost->buyer_fob,4) : '' }}
                                                            </th>
                                                            <td colspan="4"></td>
                                                            <th class="buyer_fob">
                                                                {{ isset($other_cost->buyer_fob) ? round($other_cost->buyer_fob,4) : '' }}
                                                            </th>
                                                            <td colspan="3"></td>
                                                            <th class="buyer_fob">
                                                                <!-- {{ isset($other_cost->buyer_fob) ? round($other_cost->buyer_fob,4) : '' }} -->
                                                                {{ $selling_fob }}
                                                            </th>
                                                            <td colspan="3"></td>
                                                            @php
                                                                $buyerFob = $buyer_comm + $netFobGMT;
                                                            @endphp
                                                            <th class="buyer_fob">
                                                                
                                                            </th>
                                                            <td colspan="7"></td>
                                                        </tr>
                                                        <tr>
                                                            <th colspan="2" class="text-left capitalize nowrap sticky-left-col">Agent Commission
                                                            </th>
                                                            <td></td>
                                                            <td></td>
                                                            <td></td>
                                                            <td>
                                                                @php
                                                                    $agent_comm = number_format($other_cost->buyer_fob * ($other_cost->agent_comission_percent / 100), 2, '.', '');
                                                                @endphp
                                                                {{ $agent_comm }}
                                                            </td>
                                                            <th class="agent_commission">
                                                                {{ round($agent_comm,4) }}
                                                            </th>
                                                            <td colspan="4"></td>
                                                            <th class="agent_commission">
                                                                {{ round($agent_comm,4) }}
                                                            </th>
                                                            <td colspan="3"></td>
                                                            <th class="agent_commission">
                                                                <!-- {{ round($agent_comm,4) }} -->
                                                            </th>
                                                            <td colspan="3"></td>
                                                            <th class="agent_commission">
                                                                <!-- {{ round($agent_comm,4) }} -->
                                                            </th>
                                                            <td colspan="7"></td>
                                                        </tr>
                                                        <tr>
                                                            <th colspan="6" class="text-center">Agent FOB
                                                            </th>
                                                            <th class="agent_fob">
                                                                {{ isset($other_cost->agent_fob) ? $other_cost->agent_fob : '' }}
                                                            </th>
                                                            <td colspan="4"></td>
                                                            <th class="agent_fob">
                                                                {{ isset($other_cost->agent_fob) ? $other_cost->agent_fob : '' }}
                                                            </th>
                                                            <td colspan="3"></td>
                                                            <th class="agent_fob">
                                                                <!-- {{ isset($other_cost->agent_fob) ? $other_cost->agent_fob : '' }} -->
                                                                {{ $selling_fob }}
                                                            </th>
                                                            <td colspan="3"></td>
                                                            @php
                                                                $agentFob = $agent_comm + $buyerFob
                                                            @endphp
                                                            <th class="agent_fob">
                                                            </th>
                                                            <td colspan="7"></td>
                                                        </tr>
                                                        <tr>
                                                            <th colspan="2" class="text-left capitalize nowrap sticky-left-col">Total FOB
                                                            </th>
                                                            <td colspan="4"></td>
                                                            <th class="total_fob">
                                                                {{ isset($other_cost->agent_fob) ? round($other_cost->agent_fob,4) : '' }}
                                                            </th>
                                                            <td></td>
                                                            <th class="total_fob_value">
                                                                {{ $totalFobValue }}
                                                            </th>
                                                            <td colspan="2"></td>
                                                            <th class="total_fob">
                                                                {{ isset($other_cost->agent_fob) ? round($other_cost->agent_fob,4) : '' }}
                                                            </th>
                                                            <td></td>
                                                            <th class="total_fob_value">
                                                                {{ $totalFobValue }}
                                                            </th>
                                                            <td></td>
                                                            <th class="total_fob">
                                                                {{ $selling_fob }}
                                                            </th>
                                                            <td></td>
                                                            <th class="total_fob_value">
                                                                {{ round($selling_fob*$order->order_qty, 4) }}
                                                            </th>

                                                            <th>Selling FOB</th>
                                                            <th class="total_fob">
                                                                {{ $selling_fob }}
                                                            </th>
                                                            <td></td>
                                                            @php
                                                                $totalFobValue = $selling_fob * $prodOrd->ship_qty;
                                                            @endphp
                                                            <th class="total_fob_value">
                                                                {{ $totalFobValue }}
                                                            </th>

                                                            <td colspan="3" class="d-none toggle-visibility"></td>
                                                            <th class="total_fob_value d-none toggle-visibility">
                                                                {{ $totalFobShipValue }}
                                                            </th>
                                                            <td></td>
                                                        </tr>
                                                    @else
                                                        <tr>
                                                            <td colspan="13">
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
        {{-- modal Rf Id --}}
        <div class="modal fade apps-modal" id="issue-modal" tabindex="-1" role="dialog" aria-labelledby="appsModalLabel" aria-hidden="true" data-backdrop="false" >
            <div class="modal-dialog modal-dialog-centered" role="document">
                <div class="modal-content" style="height:350px;width: 400px;left: 25%;top: 50px;background: #fff;box-shadow: rgb(71 70 70) 0px 0px 5px 2px;border-radius: 10px;min-height: 100px;margin-bottom: 50px;">
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close"><i class="fa fa-times"></i></button>
                    <div class="content-area pt-4 pl-4 pb-0">
                        <h4 class="font-weight-bold text-center">Issue Details</h4>
                        <h5 class="text-center">Item: <b id="item-no-issue"></b></h5>
                        <h5 class="text-center">Total Qty: <b id="item-issue-qty"></b></h5>
                    </div>
                    <div id="issue-priority" class="pb-1" style="overflow:auto">
                        <div class="panel">
                            <div class="panel-body">
                                <div id="issue-content"></div>
                            </div>
                        </div>  
                    </div>
                </div>
            </div>
        </div>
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
        
        <script>
            document.addEventListener('DOMContentLoaded', function () {
                // Attach double-click to ALL th and td
                document.querySelectorAll('th, td').forEach(cell => {
                    cell.addEventListener('dblclick', function (event) {
                        const clickedCell = this;
                        const row = clickedCell.closest('tr');

                        // Get the first meaningful class
                        const classList = Array.from(clickedCell.classList).filter(cls =>
                            !['text-left', 'text-center', 'capitalize', 'nowrap', 'sticky-left-col'].includes(cls)
                        );

                        if (classList.length === 0) return;

                        const targetClass = classList[0];

                        // Remove all highlights in the row
                        row.querySelectorAll('th, td').forEach(cell => cell.classList.remove('selected-highlight'));

                        // Add selected-highlight to matching class in that row
                        row.querySelectorAll(`th.${targetClass}, td.${targetClass}`).forEach(cell => {
                            cell.classList.add('selected-highlight');
                        });

                        // Stop this click from triggering the outside click handler
                        event.stopPropagation();
                    });
                });

                // Remove selected-highlights when clicking anywhere outside
                document.addEventListener('click', function () {
                    document.querySelectorAll('th.selected-highlight, td.selected-highlight').forEach(cell => {
                        cell.classList.remove('selected-highlight');
                    });
                });
            });
        </script>

        <script>
            $(document).on('click', '.preview-issue', function (e) {
                e.preventDefault();

                const qty = $(this).data('qty');
                const item = $(this).data('item');
                const history = $(this).data('history');

                $('#issue-modal').modal('show');
                $("#item-issue-qty").html(qty);
                $("#item-no-issue").html(item);
                // $("#issue-content").html(loaderContent);

                let data = '<table class="table table-bordered table-hover table-fixed preview-po"><thead><tr class="bg-success"><th>Order</th><th>Quantity</th></tr></thead><tbody>';
                let totalQty = 0;

                history.forEach(entry => {
                    if (parseFloat(entry.total_issue_qty) !== 0) {
                        data += `<tr><td>${entry.order_no}</td><td>${entry.total_issue_qty}</td></tr>`;
                        totalQty += parseFloat(entry.total_issue_qty);
                    }
                });

                data += `<tr><td><strong>Total</strong></td><td><strong>${totalQty}</strong></td></tr></tbody></table>`;
                setTimeout(function () {
                    $("#issue-content").html(data);
                }, 500);
            });
            document.addEventListener('DOMContentLoaded', function () {

                function bindDiffTrigger(triggerId, filterFn) {
                    var trigger = document.getElementById(triggerId);
                    if (!trigger) return;

                    var highlighted = false;

                    trigger.addEventListener('dblclick', function (e) {
                        e.preventDefault();
                        highlighted = !highlighted;

                        document.querySelectorAll('[data-pi][data-post][data-mcat]').forEach(function (cell) {
                            if (!filterFn(cell)) return; // skip cells not in this group

                            var pi   = parseFloat(cell.dataset.pi   || 0);
                            var post = parseFloat(cell.dataset.post || 0);

                            if (pi !== post) {
                                cell.classList.toggle('highlight-diff', highlighted);
                            }
                        });
                    });
                }

                // Fabric only — mcat_id == 1
                bindDiffTrigger('fabric-diff-trigger', function (cell) {
                    return cell.dataset.mcat === '1';
                });

                // Trims only — mcat_id != 1
                bindDiffTrigger('trim-diff-trigger', function (cell) {
                    return cell.dataset.mcat !== '1';
                });

                // All items — no filter
                bindDiffTrigger('all-diff-trigger', function () {
                    return true;
                });

            });
        </script>
    @endpush
@endsection



