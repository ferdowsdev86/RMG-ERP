@extends('merch.layout')
@section('title', 'Quick Costing view')
@push('css')
    <style type="text/css">
        .table-head-th {
            background: #ceebee !important;
        }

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
                /* dd($data->costTemplateCosting->where('mcat_id',1)); */
            @endphp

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
                                                    Price Information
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
                                                    <div class="iq-card-body">
                                                        <div class="row">
                                                            <div class="col">
                                                                <div class="cost_making">
                                                                    <table
                                                                        class="table table-bordered table-hover table-head">
                                                                        <thead>
                                                                            <tr>
                                                                                <th width="30%" class="table-head-th">Types
                                                                                </th>
                                                                                <th width="10%" class="table-head-th">Mkt.
                                                                                    Cost</th>
                                                                                <th width="10%" class="table-head-th">
                                                                                    Confirm Cost</th>
                                                                                <th width="5%" class="table-head-th">
                                                                                    Deviation</th>
                                                                            </tr>
                                                                        </thead>
                                                                        <tbody>
                                                                            <tr onclick="window.location='#fabric_costing_section';"
                                                                                class="link_cost"
                                                                                data-name="fabric_costing">

                                                                                @php
                                                                                    $fabric_mkt_cost = isset($data->costTemplateSummary->where('status', 0)->first()['fabric_cost']) ? $data->costTemplateSummary->where('status', 0)->first()['fabric_cost'] : 0;

                                                                                    $fabric_conf_cost = isset($data->costTemplateSummary->where('status', 1)->first()['fabric_cost']) ? $data->costTemplateSummary->where('status', 1)->first()['fabric_cost'] : 0;
                                                                                    $fabric_deviation = $fabric_mkt_cost - $fabric_conf_cost;
                                                                                @endphp
                                                                                <td>
                                                                                    Fabric Cost
                                                                                </td>
                                                                                <td>

                                                                                    {{ $fabric_mkt_cost }}
                                                                                </td>
                                                                                <td>
                                                                                    {{ $fabric_conf_cost }}
                                                                                </td>
                                                                                <td class="fabric_cost">
                                                                                    {{ $fabric_deviation }}
                                                                                </td>

                                                                            </tr>
                                                                            <tr onclick="window.location='#trims_costing_section';"
                                                                                class="link_cost"
                                                                                data-name="trims_costing">
                                                                                @php
                                                                                    $trims_mkt_cost = isset($data->costTemplateSummary->where('status', 0)->first()['trims_cost']) ? $data->costTemplateSummary->where('status', 0)->first()['trims_cost'] : 0;

                                                                                    $trims_conf_cost = isset($data->costTemplateSummary->where('status', 1)->first()['trims_cost']) ? $data->costTemplateSummary->where('status', 1)->first()['trims_cost'] : 0;
                                                                                    $trims_deviation = $trims_mkt_cost - $trims_conf_cost;
                                                                                @endphp
                                                                                <td> Trims Cost </td>
                                                                                <td>{{ $trims_mkt_cost }}
                                                                                </td>
                                                                                <td>{{ $trims_conf_cost }}</td>
                                                                                <td class="trims_cost">
                                                                                    {{ $trims_deviation }}</td>
                                                                            </tr>
                                                                            <tr class="link_cost"
                                                                                data-name="emb_costing"
                                                                                onclick="window.location='#embellishment_costing_section';">
                                                                                @php
                                                                                    $embel_mkt_cost = isset($data->costTemplateSummary->where('status', 0)->first()['embel_cost']) ? $data->costTemplateSummary->where('status', 0)->first()['embel_cost'] : 0;

                                                                                    $embel_conf_cost = isset($data->costTemplateSummary->where('status', 1)->first()['embel_cost']) ? $data->costTemplateSummary->where('status', 1)->first()['embel_cost'] : 0;
                                                                                    $embel_deviation = $embel_mkt_cost - $embel_conf_cost;
                                                                                @endphp
                                                                                <td> Embel. Cost </td>
                                                                                <td>{{ $embel_mkt_cost }}
                                                                                </td>
                                                                                <td>{{ $embel_conf_cost }}</td>
                                                                                <td class="embel_cost">
                                                                                    {{ $embel_deviation }}</td>
                                                                            </tr>
                                                                            <tr>
                                                                                @php
                                                                                    $wash_mkt_cost = isset($data->costTemplateSummary->where('status', 0)->first()['wash_cost']) ? $data->costTemplateSummary->where('status', 0)->first()['wash_cost'] : 0;

                                                                                    $wash_conf_cost = isset($data->costTemplateSummary->where('status', 1)->first()['wash_cost']) ? $data->costTemplateSummary->where('status', 1)->first()['wash_cost'] : 0;
                                                                                    $wash_deviation = $wash_mkt_cost - $wash_conf_cost;
                                                                                @endphp
                                                                                <td> Gmts. Wash Cost </td>
                                                                                <td>{{ $wash_mkt_cost }}</td>
                                                                                <td>{{ $wash_conf_cost }}</td>
                                                                                <td class="wash_cost">
                                                                                    {{ $wash_deviation }}</td>
                                                                            </tr>
                                                                            <tr>
                                                                                @php
                                                                                    $commercial_mkt_cost = isset($data->costTemplateSummary->where('status', 0)->first()['commercial_cost']) ? $data->costTemplateSummary->where('status', 0)->first()['commercial_cost'] : 0;

                                                                                    $commercial_conf_cost = isset($data->costTemplateSummary->where('status', 1)->first()['commercial_cost']) ? $data->costTemplateSummary->where('status', 1)->first()['commercial_cost'] : 0;
                                                                                    $commercial_deviation = $commercial_mkt_cost - $commercial_conf_cost;
                                                                                @endphp
                                                                                <td> Commercial Cost </td>
                                                                                <td>{{ $commercial_mkt_cost }}</td>
                                                                                <td>{{ $commercial_conf_cost }}</td>
                                                                                <td class="commercial_cost">
                                                                                    {{ $commercial_deviation }}</td>
                                                                            </tr>
                                                                            <tr>
                                                                                @php
                                                                                    $testing_mkt_cost = isset($data->costTemplateSummary->where('status', 0)->first()['testing_cost']) ? $data->costTemplateSummary->where('status', 0)->first()['testing_cost'] : 0;

                                                                                    $testing_conf_cost = isset($data->costTemplateSummary->where('status', 1)->first()['testing_cost']) ? $data->costTemplateSummary->where('status', 1)->first()['testing_cost'] : 0;
                                                                                    $testing_deviation = $testing_mkt_cost - $testing_conf_cost;
                                                                                @endphp
                                                                                <td> Lab Test Cost </td>
                                                                                <td>{{ $testing_mkt_cost }}</td>
                                                                                <td>{{ $testing_conf_cost }}</td>
                                                                                <td class="testing_cost">
                                                                                    {{ $testing_deviation }}</td>
                                                                            </tr>
                                                                            <tr>
                                                                                @php
                                                                                    $inspection_mkt_cost = isset($data->costTemplateSummary->where('status', 0)->first()['inspection_cost']) ? $data->costTemplateSummary->where('status', 0)->first()['inspection_cost'] : 0;

                                                                                    $inspection_conf_cost = isset($data->costTemplateSummary->where('status', 1)->first()['inspection_cost']) ? $data->costTemplateSummary->where('status', 1)->first()['inspection_cost'] : 0;
                                                                                    $inspection_deviation = $inspection_mkt_cost - $inspection_conf_cost;
                                                                                @endphp
                                                                                <td> Inspection Cost </td>
                                                                                <td>{{ $inspection_mkt_cost }}</td>
                                                                                <td>{{ $inspection_conf_cost }}</td>
                                                                                <td class="inspection_cost">
                                                                                    {{ $inspection_deviation }}</td>
                                                                            </tr>
                                                                            <tr>
                                                                                @php
                                                                                    $cm_mkt_cost = isset($data->costTemplateSummary->where('status', 0)->first()['cm']) ? $data->costTemplateSummary->where('status', 0)->first()['cm'] : 0;

                                                                                    $cm_conf_cost = isset($data->costTemplateSummary->where('status', 1)->first()['cm']) ? $data->costTemplateSummary->where('status', 1)->first()['cm'] : 0;
                                                                                    $cm_deviation = $cm_mkt_cost - $cm_conf_cost;
                                                                                @endphp
                                                                                <td> CM Cost </td>
                                                                                <td>{{ $cm_mkt_cost }}
                                                                                </td>
                                                                                <td>{{ $cm_conf_cost }}
                                                                                </td>
                                                                                <td class="cm">
                                                                                    {{ $cm_deviation }}
                                                                                </td>
                                                                            </tr>
                                                                            <tr>
                                                                                @php
                                                                                    $freight_mkt_cost = isset($data->costTemplateSummary->where('status', 0)->first()['freight_cost']) ? $data->costTemplateSummary->where('status', 0)->first()['freight_cost'] : 0;

                                                                                    $freight_conf_cost = isset($data->costTemplateSummary->where('status', 1)->first()['freight_cost']) ? $data->costTemplateSummary->where('status', 1)->first()['freight_cost'] : 0;
                                                                                    $freight_deviation = $freight_mkt_cost - $freight_conf_cost;
                                                                                @endphp
                                                                                <td> Freight Cost </td>
                                                                                <td>
                                                                                    {{ $freight_mkt_cost }}
                                                                                </td>
                                                                                <td>
                                                                                    {{ $freight_conf_cost }}
                                                                                </td>
                                                                                <td class="freight_cost">
                                                                                    {{ $freight_deviation }}
                                                                                </td>
                                                                            </tr>
                                                                            <tr>
                                                                                @php
                                                                                    $courier_mkt_cost = isset($data->costTemplateSummary->where('status', 0)->first()['courier_cost']) ? $data->costTemplateSummary->where('status', 0)->first()['courier_cost'] : 0;

                                                                                    $courier_conf_cost = isset($data->costTemplateSummary->where('status', 1)->first()['courier_cost']) ? $data->costTemplateSummary->where('status', 1)->first()['courier_cost'] : 0;
                                                                                    $courier_deviation = $courier_mkt_cost - $courier_conf_cost;
                                                                                @endphp
                                                                                <td> Courier Cost </td>
                                                                                <td>
                                                                                    {{ $courier_mkt_cost }}
                                                                                </td>
                                                                                <td>
                                                                                    {{ $courier_conf_cost }}
                                                                                </td>
                                                                                <td class="courier_cost">
                                                                                    {{ $courier_deviation }}
                                                                                </td>
                                                                            </tr>
                                                                            <tr>
                                                                                @php
                                                                                    $certificate_mkt_cost = isset($data->costTemplateSummary->where('status', 0)->first()['certificate_cost']) ? $data->costTemplateSummary->where('status', 0)->first()['certificate_cost'] : 0;

                                                                                    $certificate_conf_cost = isset($data->costTemplateSummary->where('status', 1)->first()['certificate_cost']) ? $data->costTemplateSummary->where('status', 1)->first()['certificate_cost'] : 0;
                                                                                    $certificate_deviation = $certificate_mkt_cost - $certificate_conf_cost;
                                                                                @endphp
                                                                                <td> Certificate Cost </td>
                                                                                <td>
                                                                                    {{ $certificate_mkt_cost }}
                                                                                </td>
                                                                                <td>
                                                                                    {{ $certificate_conf_cost }}
                                                                                </td>
                                                                                <td class="certificate_cost">
                                                                                    {{ $certificate_deviation }}
                                                                                </td>
                                                                            </tr>
                                                                            <tr>
                                                                                @php
                                                                                    $common_ho_mkt_cost = isset($data->costTemplateSummary->where('status', 0)->first()['common_ho_cost']) ? $data->costTemplateSummary->where('status', 0)->first()['common_ho_cost'] : 0;

                                                                                    $common_ho_conf_cost = isset($data->costTemplateSummary->where('status', 1)->first()['common_ho_cost']) ? $data->costTemplateSummary->where('status', 1)->first()['common_ho_cost'] : 0;
                                                                                    $common_ho_deviation = $common_ho_mkt_cost - $common_ho_conf_cost;
                                                                                @endphp
                                                                                <td> Common HO Cost </td>
                                                                                <td>
                                                                                    {{ $common_ho_mkt_cost }}
                                                                                </td>
                                                                                <td>
                                                                                    {{ $common_ho_conf_cost }}
                                                                                </td>
                                                                                <td class="common_ho_cost">
                                                                                    {{ $common_ho_deviation }}
                                                                                </td>
                                                                            </tr>
                                                                            <tr>
                                                                                @php
                                                                                    $tc_mkt_cost = isset($data->costTemplateSummary->where('status', 0)->first()['tc_cost']) ? $data->costTemplateSummary->where('status', 0)->first()['tc_cost'] : 0;

                                                                                    $tc_conf_cost = isset($data->costTemplateSummary->where('status', 1)->first()['tc_cost']) ? $data->costTemplateSummary->where('status', 1)->first()['tc_cost'] : 0;
                                                                                    $tc_deviation = $tc_mkt_cost - $tc_conf_cost;
                                                                                @endphp
                                                                                <td> TC Cost </td>
                                                                                <td>
                                                                                    {{ $tc_mkt_cost }}
                                                                                </td>
                                                                                <td>
                                                                                    {{ $tc_conf_cost }}
                                                                                </td>
                                                                                <td class="tc_cost">
                                                                                    {{ $tc_deviation }}
                                                                                </td>
                                                                            </tr>
                                                                            <tr>
                                                                                @php
                                                                                    $buyer_comission_percent_mkt_cost = isset($data->costTemplateSummary->where('status', 0)->first()['buyer_comission_percent']) ? $data->costTemplateSummary->where('status', 0)->first()['buyer_comission_percent'] : 0;

                                                                                    $buyer_comission_percent_conf_cost = isset($data->costTemplateSummary->where('status', 1)->first()['buyer_comission_percent']) ? $data->costTemplateSummary->where('status', 1)->first()['buyer_comission_percent'] : 0;
                                                                                    $buyer_comission_percent_deviation = $buyer_comission_percent_mkt_cost - $buyer_comission_percent_conf_cost;
                                                                                @endphp
                                                                                <td> Buyer FOB Cost(%) </td>
                                                                                <td>
                                                                                    {{ $buyer_comission_percent_mkt_cost }}
                                                                                </td>
                                                                                <td>
                                                                                    {{ $buyer_comission_percent_conf_cost }}
                                                                                </td>
                                                                                <td class="buyer_comission_percent">
                                                                                    {{ $buyer_comission_percent_deviation }}
                                                                                </td>
                                                                            </tr>
                                                                            <tr>
                                                                                @php
                                                                                    $agent_comission_percent_mkt_cost = isset($data->costTemplateSummary->where('status', 0)->first()['agent_comission_percent']) ? $data->costTemplateSummary->where('status', 0)->first()['agent_comission_percent'] : 0;

                                                                                    $agent_comission_percent_conf_cost = isset($data->costTemplateSummary->where('status', 1)->first()['agent_comission_percent']) ? $data->costTemplateSummary->where('status', 1)->first()['agent_comission_percent'] : 0;
                                                                                    $agent_comission_percent_deviation = $agent_comission_percent_mkt_cost - $agent_comission_percent_conf_cost;
                                                                                @endphp
                                                                                <td> Agent FOB Cost(%) </td>
                                                                                <td>
                                                                                    {{ $agent_comission_percent_mkt_cost }}
                                                                                </td>
                                                                                <td>
                                                                                    {{ $agent_comission_percent_conf_cost }}
                                                                                </td>
                                                                                <td class="agent_comission_percent">
                                                                                    {{ $agent_comission_percent_deviation }}
                                                                                </td>
                                                                            </tr>
                                                                        </tbody>
                                                                    </table>
                                                                </div>
                                                            </div>
                                                            <div class="col">
                                                                <div class="particular_section">
                                                                    <table
                                                                        class="table table-bordered table-hover table-head">
                                                                        <thead>
                                                                            <tr>
                                                                                <th width="20%" class="table-head-th">
                                                                                    Particulars</th>
                                                                                <th width="10%" class="table-head-th">
                                                                                    Asking</th>
                                                                                <th width="10%" class="table-head-th">
                                                                                    Confirmed</th>
                                                                                <th width="10%" class="table-head-th">
                                                                                    Deviation</th>
                                                                            </tr>
                                                                        </thead>
                                                                        <tbody>
                                                                            <tr>
                                                                                <td>
                                                                                    <h4>Price Pcs</h4>
                                                                                </td>
                                                                                <td>
                                                                                    <h4>{{ $data->total_fob }}</h4>
                                                                                </td>
                                                                                <td>
                                                                                    <h4>{{ $data->total_confirm_fob }}
                                                                                    </h4>
                                                                                </td>
                                                                                <td>
                                                                                    <h4>{{ $data->total_fob - $data->total_confirm_fob }}
                                                                                    </h4>
                                                                                </td>
                                                                            </tr>
                                                                        </tbody>
                                                                    </table>
                                                                </div>
                                                                <div class="action_section">
                                                                    <div style="display: flex; justify-content: center;">
                                                                        <div class="info-box">
                                                                            <h4>Total FOB</h4> <span class="number">
                                                                                {{ $data->total_confirm_fob }}
                                                                            </span>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                                <hr>
                                                                <div class="action_but_section">
                                                                    <div class="row">
                                                                        <div class="col-md-12">
                                                                            <div class="widget-body"
                                                                                style="border-radius: 0px;">
                                                                                <table width="100%" cellpadding="0"
                                                                                    cellspacing="0" border="0"
                                                                                    class="table table-responsive custom-font-table"
                                                                                    style="display: table;">
                                                                                    <tbody>
                                                                                        <tr>
                                                                                            <th>
                                                                                                Template&nbsp;Name:
                                                                                            </th>
                                                                                            <td>
                                                                                                {{ $data->name }}
                                                                                            </td>
                                                                                            <th>
                                                                                                Confirm&nbsp;Date:</th>
                                                                                            <td>
                                                                                                {{ $data->confirm_date }}
                                                                                            </td>

                                                                                        </tr>
                                                                                        <tr>
                                                                                            <th>Remarks:</th>
                                                                                            <td colspan="3">
                                                                                                {{ $data->remarks }}</td>

                                                                                        </tr>
                                                                                    </tbody>
                                                                                </table>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </div>

                                                            </div>
                                                        </div>
                                                    </div>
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
                                    <div class="panel panel-default printArea bomClass" id="fabric_costing_section">
                                        <div class="panel-heading">
                                            <h4 class="panel-title">
                                                <a class="accordion-toggle collapsed fabric_costing" data-toggle="collapse"
                                                    data-parent="#accordion" href="#fabric_costing" aria-expanded="false">
                                                    <i class="bigger-110 las la-plus-circle"
                                                        data-icon-hide="las la-minus-circle"
                                                        data-icon-show="las la-plus-circle"></i>
                                                    Fabric Costing
                                                </a>
                                            </h4>
                                        </div>
                                        <div class="panel-collapse multi-collapse in collapse " id="fabric_costing"
                                            aria-expanded="true" style="">
                                            <div class=" col-md-12">
                                                <table id="itemList"
                                                    class="table table-bordered table-hover table-fixed table-head table-quick">
                                                    <thead>
                                                        <tr class="text-center active">
                                                            <th rowspan="2" width="15" class="vertical-align">SL</th>
                                                            <th rowspan="2" width="150" class="vertical-align">Item </th>
                                                            <th rowspan="2" width="100" class="vertical-align">Description
                                                            </th>
                                                            <th rowspan="2" width="120" class="vertical-align">UOM</th>
                                                            <th rowspan="2" width="80" class="vertical-align">Consumption
                                                            </th>
                                                            <th rowspan="2" width="100" class="vertical-align">Extra (%)
                                                            </th>
                                                            <th rowspan="2" width="80" class="vertical-align">Price</th>
                                                            <th rowspan="2" width="80" class="vertical-align">Unit Price
                                                            </th>
                                                        </tr>
                                                    </thead>
                                                    @php
                                                        $fabric_costing_data = $data->costTemplateCosting->where('mcat_id', 1);

                                                    @endphp

                                                    <tbody class="xyz-body">
                                                        @foreach ($fabric_costing_data as $key => $item)
                                                            <tr class="text-center active">
                                                                <td>{{ $key + 1 }}</td>
                                                                <td>
                                                                    {{ isset($items[$item->mr_cat_item_id]->item_name) ? $items[$item->mr_cat_item_id]->item_name : '' }}
                                                                </td>
                                                                <td>
                                                                    {{ isset($item->Description) ? $item->Description : '' }}
                                                                </td>
                                                                <td>
                                                                    {{ isset($item->uom) ? $item->uom : '' }}
                                                                </td>
                                                                <td>
                                                                    {{ isset($item->consumption) ? $item->consumption : '' }}
                                                                </td>
                                                                <td>
                                                                    {{ isset($item->extra_percent) ? $item->extra_percent : '' }}
                                                                </td>
                                                                <td>
                                                                    {{ isset($item->precost_unit_price) ? $item->precost_unit_price : '' }}
                                                                </td>
                                                                <td>
                                                                    {{ isset($item->total) ? $item->total : '' }}
                                                                </td>
                                                            </tr>
                                                        @endforeach
                                                    </tbody>
                                                </table>
                                            </div>

                                        </div>
                                    </div>
                                    <!-- Basic Information -->
                                    <div class="panel panel-default printArea bomClass" id="trims_costing_section">
                                        <div class="panel-heading">
                                            <h4 class="panel-title">
                                                <a class="accordion-toggle collapsed trims_costing" data-toggle="collapse"
                                                    data-parent="#accordion" href="#trims_costing" aria-expanded="false">
                                                    <i class="bigger-110 las la-plus-circle"
                                                        data-icon-hide="las la-minus-circle"
                                                        data-icon-show="las la-plus-circle"></i>
                                                    Trims Costing
                                                </a>
                                            </h4>
                                        </div>
                                        <div class="panel-collapse multi-collapse in collapse " id="trims_costing"
                                            aria-expanded="false" style="">
                                            <div class=" col-md-12">
                                                <table id="itemList"
                                                    class="table table-bordered table-hover table-fixed table-head table-quick">
                                                    <thead>
                                                        <tr class="text-center active">
                                                            <th rowspan="2" width="15" class="vertical-align">SL</th>
                                                            <th rowspan="2" width="150" class="vertical-align">Item </th>
                                                            <th rowspan="2" width="100" class="vertical-align">Description
                                                            </th>
                                                            <th rowspan="2" width="120" class="vertical-align">UOM</th>
                                                            <th rowspan="2" width="80" class="vertical-align">Consumption
                                                            </th>
                                                            <th rowspan="2" width="100" class="vertical-align">Extra (%)
                                                            </th>
                                                            <th rowspan="2" width="80" class="vertical-align">Price</th>
                                                            <th rowspan="2" width="80" class="vertical-align">Unit Price
                                                            </th>
                                                        </tr>
                                                    </thead>
                                                    @php
                                                        $trims_costing_data = $data->costTemplateCosting->whereIn('mcat_id', [2, 3]);

                                                    @endphp

                                                    <tbody class="xyz-body">
                                                        @foreach ($trims_costing_data as $key => $item)
                                                            <tr class="text-center active">
                                                                <td>{{ $key + 1 }}</td>
                                                                <td>
                                                                    {{ isset($items[$item->mr_cat_item_id]->item_name) ? $items[$item->mr_cat_item_id]->item_name : '' }}
                                                                </td>
                                                                <td>
                                                                    {{ isset($item->Description) ? $item->Description : '' }}
                                                                </td>
                                                                <td>
                                                                    {{ isset($item->uom) ? $item->uom : '' }}
                                                                </td>
                                                                <td>
                                                                    {{ isset($item->consumption) ? $item->consumption : '' }}
                                                                </td>
                                                                <td>
                                                                    {{ isset($item->extra_percent) ? $item->extra_percent : '' }}
                                                                </td>
                                                                <td>
                                                                    {{ isset($item->precost_unit_price) ? $item->precost_unit_price : '' }}
                                                                </td>
                                                                <td>
                                                                    {{ isset($item->total) ? $item->total : '' }}
                                                                </td>
                                                            </tr>
                                                        @endforeach
                                                    </tbody>
                                                </table>
                                            </div>

                                        </div>
                                    </div>

                                    <!-- Advance Information -->
                                    <div class="panel panel-default printArea bomClass" id="embellishment_costing_section">
                                        <div class="panel-heading">
                                            <h4 class="panel-title">
                                                <a class="accordion-toggle collapsed emb_costing" data-toggle="collapse"
                                                    data-parent="#accordion" href="#embellishment_costing"
                                                    aria-expanded="false">
                                                    <i class="bigger-110 las la-plus-circle"
                                                        data-icon-hide="las la-minus-circle"
                                                        data-icon-show="las la-plus-circle"></i>
                                                    Embellishment Costing
                                                </a>
                                            </h4>
                                        </div>
                                        <div class="panel-collapse multi-collapse in collapse " id="embellishment_costing"
                                            aria-expanded="false" style="">
                                            <div class=" col-md-12">
                                                <table id="embellItemList"
                                                    class="table table-bordered table-hover table-fixed table-head table-quick">
                                                    <thead>
                                                        <tr class="text-center active">
                                                            <th rowspan="2" width="15" class="vertical-align">SL
                                                            </th>
                                                            <th rowspan="2" width="220" class="vertical-align">
                                                                Operation Name </th>
                                                            <th rowspan="2" width="80" class="vertical-align">Price
                                                            </th>
                                                        </tr>
                                                    </thead>
                                                    <tbody class="xyz-body">
                                                        <tr class="text-center active">
                                                            <td>1</td>
                                                            <td>
                                                                Embroidery
                                                            </td>
                                                            <td>
                                                                {{ $data->costTemplateOpr->where('opr_id', 10)->where('opr_type', 2)->first()->unit_price ?? 0 }}
                                                            </td>
                                                        </tr>
                                                        <tr class="text-center active">
                                                            <td>2</td>
                                                            <td>
                                                                Printing
                                                            </td>
                                                            <td>
                                                                {{ $data->costTemplateOpr->where('opr_id', 11)->where('opr_type', 2)->first()->unit_price ?? 0 }}
                                                            </td>
                                                        </tr>
                                                        <tr class="text-center active">
                                                            <td>3</td>
                                                            <td>
                                                                Heat Transfer
                                                            </td>
                                                            <td>
                                                                {{ $data->costTemplateOpr->where('opr_id', 12)->where('opr_type', 2)->first()->unit_price ?? 0 }}
                                                            </td>
                                                        </tr>
                                                        <tr class="text-center active">
                                                            <td>4</td>
                                                            <td>
                                                                Quilting
                                                            </td>
                                                            <td>
                                                                {{ $data->costTemplateOpr->where('opr_id', 14)->where('opr_type', 2)->first()->unit_price ?? 0 }}
                                                            </td>
                                                        </tr>
                                                    </tbody>
                                                </table>
                                            </div>

                                        </div>
                                    </div>
                                </div>
                            </div>
                            <!-- Order Informantion  -->
                        </div><!-- end row -->
                    </div>
                    <!--panel-body-->
                </div>
                <!--main-content-inner-->
            </div>
            <!--end main-content -->
        </div>
    </div>


    @push('js')
        <script type="text/javascript">
            $(document).on('click', '.link_cost', function() {
                var name = $(this).data('name');
                console.log(name);
                var category = $('.' + name).attr('aria-expanded');
                console.log(name, category);
                if (category == 'false') {
                    $('.' + name).click();
                }

            });
        </script>
    @endpush
@endsection
