@php use Illuminate\Support\Str; @endphp
@extends('merch.layout')
@section('title', 'Order Profile')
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
            /* .step{
                transform: rotate(-48deg);
            } */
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
            .widget-body{
                border-radius: 0 !important; 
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
                        {{-- <button class="btn btn-xs btn-primary pull-right hidden-print" onclick="printDivStyleProfile()"
                            style="border-radius: 5px;"><span class="glyphicon glyphicon-print" aria-hidden="true"></span>
                            Print
                        </button> --}}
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
                                <div id="accordion" class="accordion-style1 panel-group accordion-style2">
                                    <!-- Basic Information -->
                                    <div class="panel panel-default printArea bomClass">
                                        <div class="panel-heading">
                                            <h4 class="panel-title">
                                                <a class="accordion-toggle" data-toggle="collapse" data-parent="#accordion"
                                                    href="#basicInfo" aria-expanded="false">
                                                    <i class="bigger-110 las la-plus-circle"
                                                        data-icon-hide="las la-minus-circle"
                                                        data-icon-show="las la-plus-circle"></i>
                                                    Order BOM and Costing Information
                                                </a>
                                            </h4>
                                            {{-- <h4 class="panel-title text-center text-uppercase" style="font-weight: 500 !important;">
                                                Order Information
                                            </h4> --}}
                                        </div>
                                        <div class="panel-collapse multi-collapse in collapse show" id="basicInfo"
                                            aria-expanded="true" style="">
                                            <div class="panel-body table-responsive">
                                                <div class="">
                                                    <div class="widget-body">
                                                        <div class="row" id="">
                                                            <div class="col-md-12">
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
                                                    <br>
                                                    <br>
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


