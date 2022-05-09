@php use Illuminate\Support\Str; @endphp
@extends('merch.layout')
@section('title', 'PO Profile')
@section('main-content')
    @push('css')
        <style type="text/css">
            /*#largePreview{position: absolute;display:none;top: 0;height: auto;z-index: 100;box-shadow: 0 0 10px 5px #428BCA;left: 300px;max-width: 800px;}*/

            .slider-container {
                width: 90%;
                height: 152px !important;

            }

            .light-box .slider-container {
                width: 90% !important;
                height: 100% !important;
            }

            .multi-image {
                width:
            }

            .steps-div {
                padding-bottom: 20px;
                border-left: 2px solid #d1d1d1;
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

            .glyphicon {
                position: relative;
                top: 1px;
                display: inline-block;
                font-family: 'Glyphicons Halflings';
                font-weight: 400;
                line-height: 1;
                -webkit-font-smoothing: antialiased;
                -moz-osx-font-smoothing: grayscale;
            }

            .glyphicon,
            address {
                font-style: normal;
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

            html {
                font-size: 10px;
                -webkit-tap-highlight-color: transparent;
            }

            html {
                font-family: sans-serif;
                -ms-text-size-adjust: 100%;
                -webkit-text-size-adjust: 100%;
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

            select,
            input[type=email],
            span,
            input[type=url],
            input[type=search],
            input[type=tel],
            input[type=color],
            input[type=text],
            input[type=password],
            input[type=datetime],
            input[type=datetime-local],
            input[type=date],
            input[type=month],
            input[type=time],
            input[type=week],
            input[type=number],
            textarea {
                font-size: 11px;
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
                height: 200px;
                width: 200px;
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
                        <a href="#">PO</a>
                    </li>
                    <li class="active">PO Profile</li>
                    <li class="top-nav-btn">
                        <button class="btn btn-xs btn-primary pull-right hidden-print" onclick="printDivStyleProfile()"
                            style="border-radius: 5px;"><span class="glyphicon glyphicon-print" aria-hidden="true"></span>
                            Print
                        </button>
                    </li>
                </ul><!-- /.breadcrumb -->

            </div><!-- /* breadcrumbs */ -->

            <div class="page-content" id="printMe">
                <div class="panel">
                    <div class="panel-body">
                        <div class="row">
                            <div class="col-md-12">
                                <div class="row">
                                    <div class="col-md-12">
                                        <div class="panel panel-info">
                                            <div class="panel-heading">
                                                <h4 class="panel-title infoHeader">
                                                    PO Information
                                                </h4>
                                            </div>
                                        </div>

                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-12" style="padding-right:30px;padding-left:30px;">
                                        <div class="row">
                                            <div class="col-md-12">
                                                <div class="widget-body" style="border-radius:0;">

                                                    <table class="table table-responsive custom-font-table" width="100%"
                                                        cellpadding="0" cellspacing="0" border="0">
                                                        <tr>
                                                            <th width="10%">PO NO</th>
                                                            <td width="10%">{{ !empty($po->po_no) ? $po->po_no : null }}
                                                            </td>

                                                            <th width="10%">Value</th>
                                                            <td width="10%">
                                                                {{ !empty($po->country_fob) ? $po->country_fob : null }}
                                                            </td>
                                                            <th>Remarks</th>
                                                            <td>{{ !empty($po->remarks) ? $po->remarks : null }}
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <th>Exfactory Date</th>
                                                            <td>{{ !empty($po->po_ex_fty) ? $po->po_ex_fty : null }}</td>
                                                            <th>Order NO</th>
                                                            <td>{{ !empty($orderData->order_code) ? $orderData->order_code : null }}
                                                            </td>
                                                            <th>Unit</th>
                                                            <td>{{ !empty($orderData->unit_name) ? $orderData->unit_name : null }}
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <th>Buyer</th>
                                                            <td>{{ !empty($orderData->buyer_name) ? $orderData->buyer_name : null }}
                                                            </td>
                                                            <th>Country</th>
                                                            <td>{{ !empty($country->cnt_name) ? $country->cnt_name : null }}
                                                            </td>
                                                            <th>Port</th>
                                                            <td>{{ !empty($port->port_name) ? $port->port_name : null }}
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <th>Style NO</th>
                                                            <td>{{ !empty($orderData->style_no) ? $orderData->style_no : null }}
                                                            </td>
                                                            <th>Color</th>
                                                            <td>{{ !empty($color->clr_name) ? $color->clr_name : null }}
                                                            </td>


                                                            <th width="10%">PO Quantity</th>
                                                            <td width="10%">
                                                                {{ !empty($po->po_qty) ? $po->po_qty : null }}</td>
                                                        </tr>
                                                    </table>

                                                </div>
                                            </div>
                                        </div>
                                    </div>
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
                                                    href="#sizeBreakdown" aria-expanded="false">
                                                    <i class="bigger-110 las la-plus-circle"
                                                        data-icon-hide="las la-minus-circle"
                                                        data-icon-show="las la-plus-circle"></i>
                                                    Size Breakdown
                                                </a>
                                            </h4>
                                        </div>
                                        <div class="panel-collapse multi-collapse in collapse show" id="sizeBreakdown"
                                            aria-expanded="true" style="">
                                            <div class=" col-md-12">
                                                <table class="table table-striped table-bordered table-head">
                                                    @php $flag = 0; @endphp
                                                    @if (count($sizeQty) > 0)
                                                        @foreach ($sizeQty->chunk(5) as $item)
                                                            <thead>
                                                                @if ($flag == 0)
                                                                    @php $flag = 1; @endphp
                                                                    <tr>
                                                                        @foreach ($item as $s)
                                                                            <th>Size</th>
                                                                            <th>Quantity
                                                                            </th>
                                                                        @endforeach
                                                                    </tr>
                                                                @endif
                                                            </thead>
                                                            <tbody>
                                                                <tr>
                                                                    @foreach ($item as $k => $sizqty)
                                                                        <td>{{ $sizqty['mr_product_pallete_name'] }}
                                                                        </td>
                                                                        <td>
                                                                            {{ $sizqty['qty'] }}
                                                                        </td>
                                                                    @endforeach
                                                                </tr>
                                                            </tbody>
                                                        @endforeach
                                                    @else
                                                        <tr>
                                                            <td colspan="15">
                                                                <h4 class="text-center">No Size
                                                                    found for this PO</h4>
                                                            </td>
                                                        </tr>
                                                    @endif
                                                </table>
                                            </div>

                                        </div>
                                    </div>
                                    <!-- Basic Information -->
                                    {{-- <div class="panel panel-default printArea bomClass">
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
                                                                <th width="10%">Article No / Item Code</th>
                                                                <th width="10%">Color/Shade</th>
                                                                <th width="5%">Size/Width</th>


                                                                <th width="10%">Thread Brand</th>

                                                                <th width="5%">UoM</th>
                                                                <th width="5%">Consumption</th>
                                                                <th width="5%">Extra (%)</th>
                                                                <th width="5%">Extra Qty</th>
                                                                <th width="5%">Per Unit Consumption</th>
                                                            </tr>
                                                        </thead>

                                                        <tbody>
                                                            @if (count($poBoms) == 0)
                                                                <tr>
                                                                    <td colspan="15">
                                                                        <h4 class="text-center">No BOM
                                                                            found for this PO</h4>
                                                                    </td>
                                                                </tr>
                                                            @else
                                                                @foreach ($poBoms as $poBom)
                                                                    @php
                                                                        //dd($poBom->materialColor);
                                                                    @endphp
                                                                    <tr>
                                                                        <td>{{ !empty($poBom->category->mcat_name) ? $poBom->category->mcat_name : null }}
                                                                        </td>
                                                                        <td>{{ !empty($poBom->item->item_name) ? $poBom->item->item_name : null }}
                                                                        </td>

                                                                        <td>{{ !empty($poBom->item_description) ? $poBom->item_description : null }}
                                                                        </td>
                                                                        <td width="80">
                                                                            {{ !empty($poBom->supplier->sup_name) ? $poBom->supplier->sup_name : null }}
                                                                        </td>
                                                                        <td width="80">
                                                                            {{ !empty($poBom->article->art_name) ? $poBom->article->art_name : null }}
                                                                        </td>
                                                                        <td width="80">
                                                                            {{ !empty($poBom->materialColor->clr_name) ? $poBom->materialColor->clr_name : null }}
                                                                        </td>
                                                                        <td>{{ !empty($poBom->size) ? $poBom->size : null }}
                                                                        </td>


                                                                        <td>{{ !empty($poBom->thread_brand) ? $poBom->thread_brand : null }}
                                                                        </td>

                                                                        <td width="80">
                                                                            {{ !empty($poBom->uom) ? $poBom->uom : null }}
                                                                        </td>
                                                                        <td>{{ !empty($poBom->consumption) ? $poBom->consumption : null }}
                                                                        </td>
                                                                        <td>{{ !empty($poBom->extra_percent) ? $poBom->extra_percent : null }}
                                                                        </td>

                                                                        <td><?= ($poBom->consumption * $poBom->extra_percent) / 100 ?>
                                                                        </td>

                                                                        <td><?= $poBom->extra_percent != 0 ? ($poBom->consumption * $poBom->extra_percent) / 100 + $poBom->consumption : 0 ?>
                                                                        </td>
                                                                    </tr>
                                                                @endforeach
                                                            @endif
                                                        </tbody>
                                                    </table>
                                                    <br>
                                                    <br>
                                                </div>
                                            </div>
                                        </div>
                                    </div> --}}

                                    <!-- Advance Information -->
                                    <div class="panel panel-default printArea costClass pnintNone">

                                        <div class="panel-heading pagebreak">

                                            <h4 class="panel-title">

                                                <a class="accordion-toggle collapsed" data-toggle="collapse"
                                                    data-parent="#accordion" href="#advanceInfo">
                                                    <i class="bigger-110 las la-plus-circle"
                                                        data-icon-hide="las la-minus-circle"
                                                        data-icon-show="las la-plus-circle"></i>
                                                    Bom & Costing Information
                                                </a>
                                            </h4>
                                        </div>
                                        <div class="panel-collapse collapse multi-collapse" id="advanceInfo">
                                            <div id="costing" class="panel-body table-responsive">
                                                <div class="">
                                                    <div class="widget-body" id="" width="100%">
                                                        <table id="bomCostingTable"
                                                            class="custom-font-table table table-bordered table-responsive"
                                                            width="100%">
                                                            <thead>
                                                                <tr>
                                                                    <th width="10%">Main Category</th>
                                                                    <th width="10%">Item</th>

                                                                    <th width="10%">Item Description</th>
                                                                    <th width="10%">Supplier</th>
                                                                    <th width="10%">Article No/ Item Code</th>
                                                                    <th width="10%">Color/ Shade</th>
                                                                    <th width="10%">Size / Width</th>
                                                                    <th width="10%">Thread Brand</th>

                                                                    <th width="10%">Composition</th>
                                                                    <th width="10%">Construction</th>

                                                                    <th width="10%">Consumption</th>
                                                                    <th width="10%">Extra (%)</th>
                                                                    <th width="10%">UoM</th>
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
                                                                                    <td width="80">
                                                                                        {{ $poCatMcat['uom'] }}</td>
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
                                                                            <th colspan="18" class="text-center"> Total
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
                                                                        <th colspan="18" class="text-center"> Total
                                                                            Sweing Accessories Price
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
                                                                    <th colspan="18" class="text-center"> Total
                                                                        Finising Price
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
                                                                            <td colspan='4'></td>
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
                                                                    <td colspan="4"></td>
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
                                                                    <td colspan="4"></td>
                                                                    <td>
                                                                        {{ isset($other_cost->cm) ? $other_cost->cm : '' }}
                                                                    </td>
                                                                    <td>
                                                                        {{ isset($other_cost->cm) ? $other_cost->cm : '' }}
                                                                    </td>
                                                                </tr>
                                                                <tr>
                                                                    <td colspan="10" class="text-right">
                                                                        Commertial Cost
                                                                    </td>
                                                                    <td>
                                                                    </td>
                                                                    <td colspan="6" class="text-left"></td>
                                                                    <td>
                                                                        {{ isset($other_cost->commercial_cost) ? $other_cost->commercial_cost : '' }}
                                                                    </td>
                                                                    <td>
                                                                        {{ isset($other_cost->commercial_cost) ? $other_cost->commercial_cost : '' }}
                                                                    </td>
                                                                </tr>
                                                                <tr>
                                                                    <th colspan="18" class="text-center">Net FOB
                                                                    </th>
                                                                    <th>
                                                                        {{ isset($other_cost->net_fob) ? $other_cost->net_fob : '' }}
                                                                    </th>
                                                                </tr>
                                                                <tr>
                                                                    <td colspan="10" class="text-right">
                                                                        Buyer Commision
                                                                    </td>
                                                                    <td>
                                                                        {{ isset($other_cost->buyer_comission_percent) ? $other_cost->buyer_comission_percent : '' }}
                                                                    </td>
                                                                    <td colspan="6" class="text-left">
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
                                                                    <th colspan="18" class="text-center">Buyer FOB
                                                                    </th>
                                                                    <th>
                                                                        {{ isset($other_cost->buyer_fob) ? $other_cost->buyer_fob : '' }}
                                                                    </th>
                                                                </tr>
                                                                <tr>
                                                                    <td colspan="10" class="text-right">
                                                                        Agent Commision
                                                                    </td>
                                                                    <td>
                                                                        {{ isset($other_cost->agent_comission_percent) ? $other_cost->agent_comission_percent : '' }}
                                                                    </td>
                                                                    <td colspan="6" class="text-left">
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
                                                                    <th colspan="18" class="text-center">Agent FOB
                                                                    </th>
                                                                    <th>
                                                                        {{ isset($other_cost->agent_fob) ? $other_cost->agent_fob : '' }}
                                                                    </th>
                                                                </tr>
                                                                <tr>
                                                                    <th colspan="18" class="text-center">Total FOB
                                                                    </th>
                                                                    <th>
                                                                        {{ isset($other_cost->agent_fob) ? $other_cost->agent_fob : '' }}
                                                                    </th>
                                                                </tr>
                                                            @else
                                                                <tr>
                                                                    <td colspan="19">
                                                                        <h4 class="text-center">No
                                                                            Costing found for this
                                                                            style</h4>
                                                                    </td>
                                                                </tr>
                                                                @endif
                                                            @else
                                                                <tr>
                                                                    <td colspan="19">
                                                                        <h4 class="text-center">No
                                                                            Bom & Costing found for this
                                                                            PO</h4>
                                                                    </td>
                                                                </tr>
                                                                @endif
                                                            </tbody>
                                                        </table>
                                                        {{-- <table id="bomCostingTable"
                                                            class="custom-font-table table table-bordered table-responsive"
                                                            width="100%">
                                                            <thead>
                                                                <tr>
                                                                    <th width="10%">Main Category</th>
                                                                    <th width="10%">Item</th>

                                                                    <th width="10%">Item Description</th>
                                                                    <th width="10%">Supplier</th>
                                                                    <th width="10%">Article No/ Item Code</th>
                                                                    <th width="10%">Color/ Shade</th>
                                                                    <th width="10%">Size / Width</th>
                                                                    <th width="10%">Thread Brand</th>

                                                                    <th width="10%">Composition</th>
                                                                    <th width="10%">Construction</th>

                                                                    <th width="10%">Consumption</th>
                                                                    <th width="10%">Extra (%)</th>
                                                                    <th width="10%">UoM</th>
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
                                                                                @foreach ($poCatMcatFabs as $styleCatMcat)
                                                                                    @php
                                                                                        $thisUnit = $styleCatMcat->precost_unit_price;
                                                                                        $thisTotal = ($thisUnit + $thisUnit * ($styleCatMcat->extra_percent / 100)) * $styleCatMcat->consumption;
                                                                                        $netFab = $netFab + $thisTotal;
                                                                                    @endphp
                                                                                    <td> {{ $styleCatMcat->mcat_name }}
                                                                                    </td>
                                                                                    <td>{{ $styleCatMcat->item_name }}
                                                                                    </td>

                                                                                    <td>{{ $styleCatMcat->item_description }}
                                                                                    </td>
                                                                                    <td width="80">
                                                                                        {{ $styleCatMcat->sup_name }}
                                                                                    </td>
                                                                                    <td width="80">
                                                                                        {{ $styleCatMcat->art_name }}
                                                                                    </td>
                                                                                    <td width="80">
                                                                                        {{ $styleCatMcat->clr_name }}
                                                                                    </td>
                                                                                    <td>{{ $styleCatMcat->size }}</td>
                                                                                    <td>{{ $styleCatMcat->thread_brand }}
                                                                                    </td>

                                                                                    <td>{{ $styleCatMcat->composition }}
                                                                                    </td>
                                                                                    <td>{{ $styleCatMcat->construction }}
                                                                                    </td>

                                                                                    <td>{{ $styleCatMcat->consumption }}
                                                                                    </td>
                                                                                    <td>{{ $styleCatMcat->extra_percent }}
                                                                                    </td>
                                                                                    <td width="80">
                                                                                        {{ $styleCatMcat->uom }}</td>
                                                                                    <td>{{ $styleCatMcat->bom_term }}
                                                                                    </td>
                                                                                    <td>{{ $styleCatMcat->precost_fob }}
                                                                                    </td>
                                                                                    <td>{{ $styleCatMcat->precost_lc }}
                                                                                    </td>
                                                                                    <td>{{ $styleCatMcat->precost_freight }}
                                                                                    </td>
                                                                                    <td>{{ $thisUnit }}</td>
                                                                                    <th>{{ $thisTotal }}</th>
                                                                            </tr>
                                                                        @endforeach
                                                                        <tr>
                                                                        </tr>
                                                                        <tr>
                                                                            <th colspan="18" class="text-center"> Total
                                                                                Fabric Price
                                                                            </th>
                                                                            <th>{{ $netFab }}</th>
                                                                        </tr>
                                                                    @endif
                                                                    @if (count($poCatMcatSwings) > 0)
                                                                        <tr>
                                                                            @php
                                                                            $netSwings = 0; @endphp
                                                                            @foreach ($poCatMcatSwings as $styleCatMcat)
                                                                                @php
                                                                                    $thisUnit = $styleCatMcat->precost_unit_price;
                                                                                    $thisTotal = ($thisUnit + $thisUnit * ($styleCatMcat->extra_percent / 100)) * $styleCatMcat->consumption;
                                                                                    $netSwings = $netSwings + $thisTotal;
                                                                                @endphp
                                                                                <td>{{ $styleCatMcat->mcat_name }}</td>
                                                                                <td>
                                                                                    {{ $styleCatMcat->item_name }}</td>

                                                                                <td>
                                                                                    {{ $styleCatMcat->item_description }}
                                                                                </td>
                                                                                <td width="80">
                                                                                    {{ $styleCatMcat->sup_name }}</td>
                                                                                <td width="80">
                                                                                    {{ $styleCatMcat->art_name }}</td>
                                                                                <td width="80">
                                                                                    {{ $styleCatMcat->clr_name }}</td>
                                                                                <td>
                                                                                    {{ $styleCatMcat->size }}</td>
                                                                                <td>
                                                                                    {{ $styleCatMcat->thread_brand }}
                                                                                </td>

                                                                                <td>
                                                                                    {{ $styleCatMcat->composition }}
                                                                                </td>
                                                                                <td>
                                                                                    {{ $styleCatMcat->construction }}
                                                                                </td>

                                                                                <td>
                                                                                    {{ $styleCatMcat->consumption }}
                                                                                </td>
                                                                                <td>
                                                                                    {{ $styleCatMcat->extra_percent }}
                                                                                </td>
                                                                                <td width="80">
                                                                                    {{ $styleCatMcat->uom }}</td>
                                                                                <td>
                                                                                    {{ $styleCatMcat->bom_term }}</td>
                                                                                <td>
                                                                                    {{ $styleCatMcat->precost_fob }}
                                                                                </td>
                                                                                <td>
                                                                                    {{ $styleCatMcat->precost_lc }}</td>
                                                                                <td>
                                                                                    {{ $styleCatMcat->precost_freight }}
                                                                                </td>
                                                                                <td>
                                                                                    {{ $thisUnit }} </td>
                                                                                <th>{{ $thisTotal }}</th>
                                                                        </tr>
                                                                    @endforeach
                                                                    <tr>
                                                                    </tr>
                                                                    <tr>
                                                                        <th colspan="18" class="text-center"> Total
                                                                            Sweing Accessories Price
                                                                        </th>
                                                                        <th>{{ $netSwings }}</th>
                                                                    </tr>
                                                                @endif
                                                                @if (count($poCatMcatFinishing) > 0)
                                                                    <tr>
                                                                        @php
                                                                        $netFinishing = 0; @endphp
                                                                        @foreach ($poCatMcatFinishing as $styleCatMcat)
                                                                            @php
                                                                                $thisUnit = $styleCatMcat->precost_unit_price;
                                                                                $thisTotal = ($thisUnit + $thisUnit * ($styleCatMcat->extra_percent / 100)) * $styleCatMcat->consumption;
                                                                                $netFinishing = $netFinishing + $thisTotal;
                                                                            @endphp
                                                                            <td>{{ $styleCatMcat->mcat_name }}</td>
                                                                            <td>{{ $styleCatMcat->item_name }}</td>

                                                                            <td>{{ $styleCatMcat->item_description }}
                                                                            </td>
                                                                            <td width="80">{{ $styleCatMcat->sup_name }}
                                                                            </td>
                                                                            <td width="80">{{ $styleCatMcat->art_name }}
                                                                            </td>
                                                                            <td width="80">{{ $styleCatMcat->clr_name }}
                                                                            </td>
                                                                            <td>{{ $styleCatMcat->size }}</td>
                                                                            <td>{{ $styleCatMcat->thread_brand }}</td>

                                                                            <td>{{ $styleCatMcat->composition }}</td>
                                                                            <td>{{ $styleCatMcat->construction }}</td>

                                                                            <td>{{ $styleCatMcat->consumption }}</td>
                                                                            <td>{{ $styleCatMcat->extra_percent }}</td>
                                                                            <td width="80">{{ $styleCatMcat->uom }}</td>
                                                                            <td>{{ $styleCatMcat->bom_term }}</td>
                                                                            <td>{{ $styleCatMcat->precost_fob }}</td>
                                                                            <td>{{ $styleCatMcat->precost_lc }}</td>
                                                                            <td>{{ $styleCatMcat->precost_freight }}
                                                                            </td>
                                                                            <td>{{ $thisUnit }} </td>
                                                                            <th>{{ $thisTotal }}</th>
                                                                    </tr>
                                                                @endforeach
                                                                <tr>
                                                                </tr>
                                                                <tr>
                                                                    <th colspan="18" class="text-center"> Total
                                                                        Finising Price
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
                                                                            <td colspan='4'></td>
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
                                                                    <td colspan="4"></td>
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
                                                                    <td colspan="4"></td>
                                                                    <td>
                                                                        {{ isset($other_cost->cm) ? $other_cost->cm : '' }}
                                                                    </td>
                                                                    <td>
                                                                        {{ isset($other_cost->cm) ? $other_cost->cm : '' }}
                                                                    </td>
                                                                </tr>
                                                                <tr>
                                                                    <td colspan="10" class="text-right">
                                                                        Commertial Cost
                                                                    </td>
                                                                    <td>
                                                                    </td>
                                                                    <td colspan="6" class="text-left"></td>
                                                                    <td>
                                                                        {{ isset($other_cost->commercial_cost) ? $other_cost->commercial_cost : '' }}
                                                                    </td>
                                                                    <td>
                                                                        {{ isset($other_cost->commercial_cost) ? $other_cost->commercial_cost : '' }}
                                                                    </td>
                                                                </tr>
                                                                <tr>
                                                                    <th colspan="18" class="text-center">Net FOB
                                                                    </th>
                                                                    <th>
                                                                        {{ isset($other_cost->net_fob) ? $other_cost->net_fob : '' }}
                                                                    </th>
                                                                </tr>
                                                                <tr>
                                                                    <td colspan="10" class="text-right">
                                                                        Buyer Commision
                                                                    </td>
                                                                    <td>
                                                                        {{ isset($other_cost->buyer_comission_percent) ? $other_cost->buyer_comission_percent : '' }}
                                                                    </td>
                                                                    <td colspan="6" class="text-left">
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
                                                                    <th colspan="18" class="text-center">Buyer FOB
                                                                    </th>
                                                                    <th>
                                                                        {{ isset($other_cost->buyer_fob) ? $other_cost->buyer_fob : '' }}
                                                                    </th>
                                                                </tr>
                                                                <tr>
                                                                    <td colspan="10" class="text-right">
                                                                        Agent Commision
                                                                    </td>
                                                                    <td>
                                                                        {{ isset($other_cost->agent_comission_percent) ? $other_cost->agent_comission_percent : '' }}
                                                                    </td>
                                                                    <td colspan="6" class="text-left">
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
                                                                    <th colspan="18" class="text-center">Agent FOB
                                                                    </th>
                                                                    <th>
                                                                        {{ isset($other_cost->agent_fob) ? $other_cost->agent_fob : '' }}
                                                                    </th>
                                                                </tr>
                                                                <tr>
                                                                    <th colspan="18" class="text-center">Total FOB
                                                                    </th>
                                                                    <th>
                                                                        {{ isset($other_cost->agent_fob) ? $other_cost->agent_fob : '' }}
                                                                    </th>
                                                                </tr>
                                                            @else
                                                                <tr>
                                                                    <td colspan="19">
                                                                        <h4 class="text-center">No
                                                                            Costing found for this
                                                                            style</h4>
                                                                    </td>
                                                                </tr>
                                                                @endif
                                                            @else
                                                                <tr>
                                                                    <td colspan="19">
                                                                        <h4 class="text-center">No
                                                                            Costing found for this
                                                                            style</h4>
                                                                    </td>
                                                                </tr>
                                                                @endif
                                                            </tbody>
                                                        </table> --}}
                                                        <br>
                                                        <br>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <!-- Order Informantion  -->
                                </div><!-- end row -->

                            </div> <!-- panel body  -->
                        </div><!-- panel  -->
                    </div>
                    <!--/* page-content */ -->
                </div> <!-- /* main-content-inner */  -->
            </div> <!-- /* main-content */ -->
            @push('js')
                <script src="https://code.jquery.com/jquery-3.3.1.min.js"></script>
                <script src="https://code.jquery.com/mobile/1.4.5/jquery.mobile-1.4.5.min.js"></script>

                <script type="text/javascript">

                </script>
            @endpush
        @endsection
