@php use Illuminate\Support\Str; @endphp
@php
    if ($view_type == 'ie_view'){
       // $layout = 'industrial_engineering.layout';
        $layout = 'machine_inventory.layout';
      
    }else{
        $layout = 'merch.layout';
    }
@endphp

@extends($layout)
@section('title', 'Style Profile')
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
            <div class="breadcrumbs ace-save-state hidden-print" id="breadcrumbs">
                <ul class="breadcrumb">
                    @if ($view_type == 'ie_view')
                    <li>
                        <a href="/"><i class="ace-icon fa fa-home home-icon"></i>IE</a>
                    </li>
                    @else
                    <li>
                        <a href="/"><i class="ace-icon fa fa-home home-icon"></i>Merchandising</a>
                    </li>
                    @endif
                    <li>
                        <a href="#">Style</a>
                    </li>
                    <li>
                        <a href="#">Style List</a>
                    </li>
                    <li class="active">Style Profile</li>
                    <li class="top-nav-btn">
                        <button class="btn btn-sm btn-primary pull-right hidden-print" onclick="printDivStyleProfile()"
                            style="border-radius: 5px;"><span class="glyphicon glyphicon-print" aria-hidden="true"></span>
                           <i class="fa fa-print"></i> Print
                        </button>
                        &nbsp;
                        <a class="btn btn-sm btn-info hidden-print" href="/merch/style/bom-single-view/{{ $style->stl_id }}?export=excel" data-toggle="tooltip" data-placement="top" title="" data-original-title="Excel Download" style="border-radius: 5px; font-size: 14px; margin-right: 5px;">
                          <i class="fa fa-file-excel-o"></i> Excel
                        </a>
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
                                                    Style Information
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
                                        <div class="row">
                                            <div class="col-md-12">
                                                <table style="margin-top:10px;">

                                                    <tr>

                                                        @if ($style->techpack)
                                                            <th width="35%">Techpack</th>
                                                            <td width="55%" title="{{ $uploaded_techpack }}">
                                                                {{ !empty($uploaded_techpack) ? Str::limit($uploaded_techpack, 17) : 'No Name' }}
                                                            </td>

                                                            <td width="10%"><a href="{{ asset($style->techpack) }}"
                                                                    target="blank" class="btn btn-lg btn-primary"><i
                                                                        class="las la-eye"></i></a></td>
                                                        @else
                                                            <th width="10%">Techpack</th>
                                                            <td width="50%" style="color:red;">No Techpack Uploaded</td>
                                                        @endif


                                                    </tr>

                                                </table>
                                            </div>
                                        </div>

                                    </div>
                                    <div class="col-md-9" style="padding-right:30px;">
                                        <div class="row">
                                            <div class="col-md-12">
                                                <div class="widget-body" style="border-radius:0;">

                                                    <table class="table table-responsive custom-font-table" width="100%"
                                                        cellpadding="0" cellspacing="0" border="0">
                                                        <tr>
                                                            <th width="10%">Production Type</th>
                                                            <td width="10%">{{-- (!empty($style->stl_type)?($style->stl_type=='Development'?'Development':'Bulk'):null) --}}</td>
                                                            <th width="10%">Style Reference 1</th>
                                                            <td width="10%">
                                                                {{ !empty($style->stl_no) ? $style->stl_no : null }}</td>
                                                            <th width="10%">Operation</th>
                                                            <td width="10%">
                                                                {{ !empty($operations->name) ? $operations->name : null }}
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <th>Buyer</th>
                                                            <td>{{ !empty($style->b_name) ? $style->b_name : null }}</td>
                                                            <th>SMV/PC</th>
                                                            <td>{{ !empty($style->stl_smv) ? $style->stl_smv : null }}
                                                            </td>
                                                            <th>Special Machine</th>
                                                            <td>{{ !empty($machines->name) ? $machines->name : null }}
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <th>Style Reference 2</th>
                                                            <td>{{ !empty($style->stl_product_name) ? $style->stl_product_name : null }}
                                                            </td>
                                                            <th>Sample Type</th>
                                                            <td>{{ !empty($samples->name) ? $samples->name : null }}</td>
                                                            <th>Remarks</th>
                                                            <td>{{ !empty($style->stl_description) ? $style->stl_description : null }}
                                                            </td>
                                                        </tr>
                                                    </table>

                                                </div>
                                            </div>
                                        </div>
                                        <div class="row">

                                            <div class="col-md-12 progressBar">
                                                {!! $style_steps !!}
                                            </div>

                                        </div>

                                    </div> <!-- end col-md-9 -->
                                </div>
                            </div>
                        </div> <!-- end row -->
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

                                                                    <th width="5%">UoM</th>
                                                                    <th width="5%">Consumption</th>
                                                                    <th width="5%">Extra (%)</th>
                                                                    <th width="5%">Extra Qty</th>
                                                                    <th width="5%">Per Unit Consumption</th>
                                                                </tr>
                                                            </thead>
                                                            <tbody>
                                                                @if (count($styleCatMcats) == 0)
                                                                    <tr>
                                                                        <td colspan="15">
                                                                            <h4 class="text-center">No BOM
                                                                                found for this style</h4>
                                                                        </td>
                                                                    </tr>
                                                                @else
                                                                    @foreach ($styleCatMcats as $catwise)
                                                                        @foreach ($catwise as $styleCatMcat)
                                                                        @php
                                                                            $extraQty = (($styleCatMcat->consumption * $styleCatMcat->extra_percent) / 100)??0;
                                                                        @endphp
                                                                            <tr>
                                                                                <td>{{ $styleCatMcat->mcat_name }}</td>
                                                                                <td>{{ $styleCatMcat->item_name }}</td>

                                                                                <td>{{ $styleCatMcat->item_description }}
                                                                                </td>
                                                                                <td width="80">
                                                                                    {{ $styleCatMcat->sup_name }}</td>
                                                                                <td width="80">
                                                                                    {{ $styleCatMcat->art_name }}</td>
                                                                                <td width="80">
                                                                                    {{ $styleCatMcat->clr_name }}</td>
                                                                                <td>{{ $styleCatMcat->size }}</td>


                                                                                <td>{{ $styleCatMcat->thread_brand }}
                                                                                </td>

                                                                                <td width="80">{{ $styleCatMcat->uom }}
                                                                                </td>
                                                                                <td>{{ $styleCatMcat->consumption }}</td>
                                                                                <td>{{ $styleCatMcat->extra_percent }}
                                                                                </td>
                                                                                <td><?= ($styleCatMcat->consumption * $styleCatMcat->extra_percent) / 100 ?>
                                                                                </td>

                                                                                <td>
                                                                                    <?= ($extraQty + $styleCatMcat->consumption) ?>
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

                                    <!-- Advance Information -->
                                    <div class="panel panel-default printArea costClass pnintNone">

                                        <div class="panel-heading pagebreak">

                                            <h4 class="panel-title">

                                                <a class="accordion-toggle collapsed" data-toggle="collapse"
                                                    data-parent="#accordion" href="#advanceInfo">
                                                    <i class="bigger-110 las la-plus-circle"
                                                        data-icon-hide="las la-minus-circle"
                                                        data-icon-show="las la-plus-circle"></i>
                                                    Costing Information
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

                                                                        @if (count($styleCatMcatFabs) > 0)
                                                                            <tr>

                                                                                @php
                                                                                $netFab = 0; @endphp
                                                                                @foreach ($styleCatMcatFabs as $styleCatMcat)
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
                                                                                    <td width="80"> {{ $styleCatMcat->uom }}</td>
                                                                                    <td>{{ ($styleCatMcat->consumption * $styleCatMcat->extra_percent) / 100 }}
                                                                                    </td>
                                                                                    <td>{{ $styleCatMcat->extra_percent != 0 ? ($styleCatMcat->consumption * $styleCatMcat->extra_percent) / 100 + $styleCatMcat->consumption : 0 }}
                                                                                    </td>
                                                                                    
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
                                                                            <th colspan="20" class="text-center"> Total
                                                                                Fabric Price
                                                                            </th>
                                                                            <th>{{ $netFab }}</th>
                                                                        </tr>
                                                                    @endif
                                                                    @if (count($styleCatMcatSwings) > 0)
                                                                        <tr>
                                                                            @php
                                                                            $netSwings = 0; @endphp
                                                                            @foreach ($styleCatMcatSwings as $styleCatMcat)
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
                                                                                    {{ $styleCatMcat->composition }}</td>
                                                                                <td>
                                                                                    {{ $styleCatMcat->construction }}
                                                                                </td>

                                                                                <td>
                                                                                    {{ $styleCatMcat->consumption }}</td>
                                                                                <td>
                                                                                    {{ $styleCatMcat->extra_percent }}
                                                                                </td>
                                                                                <td width="80"> {{ $styleCatMcat->uom }}</td>
                                                                                <td>{{ ($styleCatMcat->consumption * $styleCatMcat->extra_percent) / 100 }}
                                                                                </td>
                                                                                <td>{{ $styleCatMcat->extra_percent != 0 ? ($styleCatMcat->consumption * $styleCatMcat->extra_percent) / 100 + $styleCatMcat->consumption : 0 }}
                                                                                </td>
                                                                                
                                                                                <td>
                                                                                    {{ $styleCatMcat->bom_term }}</td>
                                                                                <td>
                                                                                    {{ $styleCatMcat->precost_fob }}</td>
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
                                                                        <th colspan="20" class="text-center"> Total
                                                                            Sewing Accessories Price
                                                                        </th>
                                                                        <th>{{ $netSwings }}</th>
                                                                    </tr>
                                                                @endif
                                                                @if (count($styleCatMcatFinishing) > 0)
                                                                    <tr>
                                                                        @php
                                                                        $netFinishing = 0; @endphp
                                                                        @foreach ($styleCatMcatFinishing as $styleCatMcat)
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
                                                                            <td>{{ ($styleCatMcat->consumption * $styleCatMcat->extra_percent) / 100 }}
                                                                            </td>
                                                                            <td>{{ $styleCatMcat->extra_percent != 0 ? ($styleCatMcat->consumption * $styleCatMcat->extra_percent) / 100 + $styleCatMcat->consumption : 0 }}
                                                                            </td>
                                                                            
                                                                            <td>{{ $styleCatMcat->bom_term }}</td>
                                                                            <td>{{ $styleCatMcat->precost_fob }}</td>
                                                                            <td>{{ $styleCatMcat->precost_lc }}</td>
                                                                            <td>{{ $styleCatMcat->precost_freight }}</td>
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
                                                                            Costing found for this
                                                                            style</h4>
                                                                    </td>
                                                                </tr>
                                                                @endif
                                                            </tbody>
                                                        </table>
                                                        <br>
                                                        <br>
                                                    </div>
                                                </div>

                                            </div>
                                        </div>
                                    </div>
                                    <!-- Order Information  -->
                                    <!-- end order information -->

                                    <!-- Start:: Style Costing Approval History -->
                                    {{-- @if($style->costing_status != 0)
                                    <div class="panel panel-default printArea costClass pnintNone">
                                        <div class="panel-heading pagebreak">
                                            <h4 class="panel-title">
                                                <a class="accordion-toggle collapsed" data-toggle="collapse"
                                                    data-parent="#accordion" href="#approvalHistory">
                                                    <i class="bigger-110 las la-plus-circle"
                                                        data-icon-hide="las la-minus-circle"
                                                        data-icon-show="las la-plus-circle"></i>
                                                    Costing Approval History
                                                </a>
                                            </h4>
                                        </div>
                                        <div class="panel-collapse collapse multi-collapse" id="approvalHistory">
                                            <div id="costing" class="panel-body table-responsive">
                                                <div class="">
                                                    <div class="widget-body" id="" width="100%" style="border: 0px !important;">
                                                        <ul class="speciality-list m-0 p-0">
                                                        @if(!$costing_history->isEmpty())
                                                            @foreach($costing_history as $history)
                                                                @php
                                                                $user = $history->user_name;
                                                                if($history->status == 1){
                                                                    $color = 'iq-bg-success';
                                                                    $icon = 'la-check-circle';
                                                                }elseif($history->status == 2){
                                                                    $color = 'iq-bg-danger';
                                                                    $icon = 'la-times-circle';
                                                                }else{
                                                                    $color = 'iq-bg-warning';
                                                                    $icon = 'la-clock';
                                                                    $user = $history->notified_users;
                                                                }
                                                                @endphp
                                                                <li class="d-flex mb-4 align-items-center">
                                                                <div class="user-img img-fluid">
                                                                    <a href="#" class="{{ $color }}">
                                                                        <i class="las f-18 {{$icon}}"></i>
                                                                    </a>
                                                                </div>
                                                                <div class="media-support-info ml-3">

                                                                    <h6>
                                                                    {{$history->label_name}}
                                                                    <small class="float-right mt-1">{{ ($history->status == 0) ? date('d-m-Y h:i A',strtotime($history->created_at)) : date('d-m-Y h:i A',strtotime($history->updated_at)) }}</small>
                                                                    </h6>
                                                                    <h6 class="capitalize">- {{ $user }}</h6>
                                                                    @if($history->comment != null)
                                                                    <span class="mb-0">
                                                                    <blockquote style="padding: 0 5px;">{{ $history->comment }}</blockquote>
                                                                    </span>
                                                                    @endif
                                                                </div>
                                                                </li>
                                                            @endforeach
                                                        @endif
                                                        </ul>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    @endif --}}
                                    <!-- End:: Style Costing Approval History -->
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
                
                <script type="text/javascript">
                    function printMultipleDiv() {
                        var divsToPrint = document.getElementsByClassName('printArea');
                        var printContents = "";
                        for (n = 0; n < divsToPrint.length; n++) {
                            printContents += divsToPrint[n].innerHTML + "<br>";
                        }
                        var originalContents = document.body.innerHTML;
                        document.body.innerHTML = printContents;
                        window.print();
                        document.body.innerHTML = originalContents;


                    }
                </script>
            @endpush
        @endsection
