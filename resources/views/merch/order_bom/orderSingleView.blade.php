@extends('merch.layout')
@section('title', 'Order Bom')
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
        height: 172px;
        width: 200px;
        object-fit: cover;
        border-radius: 0 !important;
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
                    <a href="#">Order</a>
                </li>
                <li>
                    <a href="#">Order Bom</a>
                </li>
                <li class="active">Single View</li>
                <li class="top-nav-btn">
                   <a class="btn btn-sm btn-info hidden-print"
                        href="/merch/order/orderSingleview/{{$order_id}}?export=excel" data-toggle="tooltip"
                        data-placement="top" title="" data-original-title="Excel Download">
                        <i class="fa fa-file-excel-o"></i>
                    </a>  
                    
                </li>
            </ul>

        </div><!-- /* breadcrumbs */ -->




        <div class="page-content" id="printMe">

            <div class="panel">
                <div class="panel-body">

                    <div id="printExcell" class="row">
                        <div class="col-md-12">
                            <div class="row">
                                <div class="col-md-12">
                                    <div class="panel panel-info">
                                        <div class="panel-heading">
                                            <h4 class="text-center">

                                                Order Bom Information

                                            </h4>
                                        </div>
                                    </div>

                                </div>
                            </div>
                            <br>

                            <div class="row">
                                <div class="col-md-2 col-sm-12">
                                    
                                    
                                    
                                    <div id="carouselExampleControls" class="carousel slide" data-ride="carousel">
                                        <div class="carousel-inner" role="listbox">
                                            <div class="carousel-item active">
                                                <div class="d-flex justify-content-center w-100 h-100">
                                                    <img class="d-block img-fluid slide-image  widget-body"
                                                        src="{{ asset(!empty($style->stl_img_link)?$style->stl_img_link:'assets/files/style/placeholder.png') }}"
                                                        alt="No Image">
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    
                                   


                                </div>

                                <div class="col-md-10">
                                   
                                    <div class="widget-body" style="border-radius:0;">

                                        <table class="table custom-font-table" width="50%" cellpadding="0"
                                            cellspacing="0" border="0">
                                            <tr>
                                                <th>Unit</th>
                                                <td>{{ (!empty($excelVieworder->hr_unit_name)?$excelVieworder->hr_unit_name:null) }}</td>
                                                <th>Buyer</th>
                                                <td>{{ (!empty($excelVieworder->b_name)?$excelVieworder->b_name:null) }}</td>
                                                <th>Sample Type</th>
                                                <td>{{ (!empty($samples->name)?$samples->name:null) }}</td>
                                                
                                            </tr>
                                            <tr>
                                                <th>Order</th>
                                                <td>{{ (!empty($excelVieworder->b_name)?$excelVieworder->b_name:null) }}</td>
                                                <th>Style</th>
                                                <td>{{ (!empty($style->stl_no)?$style->stl_no:null) }}</td>
                                                
                                                <th>Operation</th>
                                                <td>{{ (!empty($operations->name)?$operations->name:null) }}</td>
                                            </tr>
                                            <tr>
                                                <th>Qty</th>
                                                <td>{{ (!empty($excelVieworder->order_qty)?$excelVieworder->order_qty:null) }}</td>
                                                <th>SMV/PC</th>
                                                <td>{{ (!empty($style->stl_smv)?$style->stl_smv:null) }}</td>                                                
                                                <th>Special Machine</th>
                                                <td>{{ (!empty($mchines->name)?$mchines->name:null) }}
                                                </td>
                                            </tr>
                                        </table>

                                    </div>
                                    


                                </div>
                                




                            </div>






                        </div> <!-- end row -->
                    </div>
                    <div class="row">
                        <div class="col-md-12">

                            <!-- Basic Information -->
                            <div class="panel panel-default printArea bomClass">

                                <div class="panel-collapse " id="basicInfo" style="">
                                    <div class=" ">


                                        <br>

                                        <div class="widget-body" id="" style="border-radius:0; width: 100%;">
                                            <table class="custom-font-table table table-bordered table-responsive">
                                                <thead>
                                                    <tr>
                                                        <th>Main Category</th>
                                                        <th>Item</th>

                                                        <th>Item Description</th>
                                                        <th>Supplier</th>
                                                        <th width="100">Article No / Item Code</th>
                                                        <th>Color/Shade</th>
                                                        <th>Size/Width</th>


                                                        <th>Thread Brand</th>

                                                        <th>UoM</th>
                                                        <th>Consumption</th>
                                                        <th>Extra (%)</th>
                                                        <th>Total Consumption</th>
                                                        <th>Garments Qty</th>
                                                        <th>Required Qty</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <?php if(count($getBom) == 0){ ?>
                                                    <tr>
                                                        <td colspan="15">
                                                            <h4 class="text-center">No BOM
                                                                found for this Order</h4>
                                                        </td>
                                                    </tr>                                                    
                                                    <?php }else{ ?>
                                                        @foreach ($excelView as $catwise)

                                                            @foreach ($catwise->categories as $item)

                                                                @foreach ($item->items as $orderBomItem)
                                                        

                                                                <tr>
                                                                    
                                                                    @if ($loop->parent->index == 0 && $loop->index == 0)
                                                                    <td rowspan="{{$catwise->catRowSpan}}">{{ $itemCategory[$orderBomItem->mcat_id]->mcat_name}}</td>
                                                                    @endif
                                                                    @if ($loop->index == 0)
                                                                    <td rowspan="{{$item->itemRowSpan}}">{{ $orderBomItem->item_name}}</td>
                                                                    @endif
                                                                    
                                                                    <td>{{ $orderBomItem->item_description}}</td>
                                                                    <td width="80">{{ $orderBomItem->sup_name}}</td>
                                                                    <td width="80">{{ $orderBomItem->art_name}}</td>
                                                                    <td width="80">{{ isset($getColor[$orderBomItem->clr_id])?$getColor[$orderBomItem->clr_id]->text:''}}</td>
                                                                    <td>{{ $orderBomItem->size}}</td>


                                                                    <td>{{ $orderBomItem->thread_brand}}</td>

                                                                    <td width="80">{{ $orderBomItem->uom}}</td>
                                                                    <td>{{ $orderBomItem->consumption}}</td>
                                                                    <td>{{ $orderBomItem->extra_percent}}</td>
                                                                    <td>
                                                                        {{number_format(((($orderBomItem->consumption * $orderBomItem->extra_percent) / 100)+$orderBomItem->consumption),4)}}
                                                                    </td>

                                                                    <td>
                                                                        {{$orderBomItem->garments_qty}}
                                                                    </td>
                                                                    <td>
                                                                        {{number_format($orderBomItem->required_qty,4)}}
                                                                    </td>
                                                                </tr>
                                                                @endforeach
                                                                
                                                            @endforeach
                                                            
                                                        @endforeach

                                                    
                                                    
                                                    <?php } ?>
                                                </tbody>
                                            </table>


                                        </div><!-- /.col -->

                                    </div>
                                </div>
                            </div>

                            <!-- Advance Information -->



                        </div> <!-- END col md 12 -->


                    </div><!-- end row -->

                </div> <!-- panel body  -->
            </div><!-- panel  -->
        </div>
        
    </div> 
</div>
@push('js')
{{-- <script src="https://code.jquery.com/jquery-3.3.1.min.js"></script>
<script src="https://code.jquery.com/mobile/1.4.5/jquery.mobile-1.4.5.min.js"></script> --}}

<script type="text/javascript">
    $(document).ready(function(){  
    
    
    
    $('#excel').click(function(){
      var url='data:application/vnd.ms-excel,' + encodeURIComponent($('#printExcell').html())
      location.href=url;
      return false;
    });

});



    
</script>



@endpush
@endsection