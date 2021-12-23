@extends('commercial.layout')
@section('title', 'Export L/C Entry')
@push('css')
<style type="text/css">
    .widget-box,.widget-body{border-radius: 5px;}
    .infobox-data-number {
        font-size: 14px;
        font-weight: 600;
        color: #058c05;
    }
    .timeline-item .widget-box,.widget-body{border-radius: 0;}
    .panel-title{padding: 5px;text-align: center;}
    
    .latest_shipment_table{width: 100%;}
    .latest_shipment_table tr{
        border-bottom: 1px dashed #d1d1d1;
        text-align: right;
    }
    .latest_shipment_table tr td{
            padding: 5px 0;
    }
    .latest_shipment_table tr td:first-child{
        text-align: left;
    }
    .infobox-progress{
        text-align: center;
        
    }
    div.open-details:hover{
        cursor:pointer;
        box-shadow: 0 2px 3px 3px #d1d1d1;
    }
    tr.open-details:hover{
        cursor:pointer;
        color:green;
    }
    
    .timeline-item .widget-box {
        margin: 0;
    }
    .timeline-item .transparent.widget-box {
        border: 1px solid #DAE1E5;
        min-height: 210px;
        background: #fff;
    }
    .dataTables_wrapper .dt-buttons {
        float:right;
        text-align:center;
    }
    .dataTables_length{
        float:left;
    }
    .dataTables_filter{
        display: none;
    }
    #dataTables{width: 100%!important;}
    @media only screen and (max-width: 919px) {
        #dataTables{display: block; white-space: nowrap; width: 100%; overflow-x: auto;}
    }
    @media only screen and (max-width: 500px) {
        .dataTables_wrapper .dt-buttons {float: left; text-align: center;}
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
                        <a href="#"> Commercial </a>
                    </li>
                    <li class="active"> Shipment Tracking</li>
                </ul><!-- /.breadcrumb -->
            </div>

            <!-- PAGE CONTENT BEGINS -->
            <div class="page-content">
                <div class="row">
                    <div class="col-sm-3">
                        <div class="panel panel-success open-details" data-type="order" >
                        
                            <div class="panel-heading">
                                <h1 class="panel-title">
                                        Order Wise
                                </h1>
                            </div>
                            <div class="panel-body">
                                <div class="infobox-progress">
                                    <div class="easy-pie-chart percentage" data-percent="{{$ratio->order}}" data-size="80">
                                        <span class="infobox-data-number percent">{{$ratio->order}}%</span>
                                    </div>
                                </div>
                                <div class="space-10"></div>
                                
                                <table class="latest_shipment_table">
                                    <tr>
                                        <th>Date</th>
                                        <th>Shipped Qty</th>
                                        <th>Order Code</th>
                                    </tr>
                                @if(!empty($latest->order))
                                    @foreach($latest->order as $order)
                                        <tr>
                                            <td>{{$order->invoice_date}}</td>
                                            <td>{{$order->shipped}}</td>
                                            <td>{{$order->order_code}}</td>
                                        </tr>
                                    @endforeach
                                @else
                                    <tr><td colspan="3"> No data found!</td></tr>
                                @endif
                                </table>
                                
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-3">
                        <div class="panel panel-success open-details" data-type="lc" >
                        
                            <div class="panel-heading">
                                <h1 class="panel-title">
                                        L/C Wise
                                </h1>
                            </div>
                            <div class="panel-body">
                                <div class="infobox-progress">
                                    <div class="easy-pie-chart percentage" data-percent="{{$ratio->ilc}}" data-size="80">
                                        <span class="infobox-data-number percent">{{$ratio->ilc}}%</span>
                                    </div>
                                </div>
                                <div class="space-10"></div>
                                
                                <table class="latest_shipment_table">
                                    <tr>
                                        <th>Date</th>
                                        <th>Shipped Qty</th>
                                        <th>L/C No</th>
                                    </tr>
                                @if(!empty($latest->lc))
                                    @foreach($latest->lc as $lc)
                                        <tr>
                                            <td>{{$lc->invoice_date}}</td>
                                            <td>{{$lc->shipped}}</td>
                                            <td>{{$lc->lc_no}}</td>
                                        </tr>
                                    @endforeach
                                @else
                                    <tr><td colspan="3"> No data found!</td></tr>
                                @endif
                                </table>
                                
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-3">
                        <div class="panel panel-success open-details" data-type="pi" >
                        
                            <div class="panel-heading">
                                <h1 class="panel-title">
                                        PI Wise
                                </h1>
                            </div>
                            <div class="panel-body">
                                <div class="infobox-progress">
                                    <div class="easy-pie-chart percentage" data-percent="{{$ratio->pi}}" data-size="80">
                                        <span class="infobox-data-number percent">{{$ratio->pi}}%</span>
                                    </div>
                                </div>
                                <div class="space-10"></div>
                                
                                <table class="latest_shipment_table">
                                    <tr>
                                        <th>Date</th>
                                        <th>Shipped Qty</th>
                                        <th>PI No</th>
                                    </tr>
                                @if(!empty($latest->pi))
                                    @foreach($latest->pi as $pi)
                                        <tr>
                                            <td>{{$pi->invoice_date}}</td>
                                            <td>{{$pi->shipped}}</td>
                                            <td>{{$pi->pi_no}}</td>
                                        </tr>
                                    @endforeach
                                @else
                                    <tr><td colspan="3"> No data found!</td></tr>
                                @endif
                                </table>
                                
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-3">
                        <div class="panel panel-success">
                        
                            <div class="panel-heading">
                                <h1 class="panel-title">
                                        Category Wise
                                </h1>
                            </div>
                            <div class="panel-body">
                                <div class="infobox-progress">
                                    <div class="easy-pie-chart percentage" data-percent="{{$ratio->order}}" data-size="80">
                                        <span class="infobox-data-number percent">{{$ratio->order}}%</span>
                                    </div>
                                </div>
                                <div class="space-10"></div>
                                
                                <table class="latest_shipment_table">
                                    <tr>
                                        <th>Category</th>
                                        <th>Shipped</th>
                                    </tr>
                                    <tr class="open-details" data-type="fabric">
                                        <td>Fabric</td>
                                        <td>0</td>
                                    </tr>
                                    <tr class="open-details" data-type="sewing">
                                        <td>Sewing Accessories</td>
                                        <td>0</td>
                                    </tr>
                                    <tr class="open-details" data-type="finishing">
                                        <td>Finishing Accessories</td>
                                        <td>0</td>
                                    </tr>
                                </table>
                                
                            </div>
                        </div>
                    </div>
                    
                </div>
                <div class="row">
                    <div  class="col-xs-12">
                        <div class="panel panel-info">
                            <div class="panel-heading">
                                <h5 class="center panel-title" id="res-title">Result </h5>
                                
                            </div>
                            <div class="panel-body" id="details-div">
                            </div>
                        </div>
                        
                    </div>   
                </div>
            </div><!---page content---->
        </div><!-- main-content-inner -->
    </div><!--main-content-->
@push('js')
<script type="text/javascript">
    $(document).ready(function() {
        var type = '{{Request::get("type")}}';
        $.ajax({
            url: "{{url('commercial/shipment/details/')}}",
            type: 'get',
            data: {
                type: type,
                _token: '{{csrf_token()}}',
            },                            
            success: function (res) {
                if(type == 'order' || type == 'lc' || type == 'pi'){
                    $("#res-title").html(type.substr(0,1).toUpperCase() + type.substr(1)+' Wise Result');
                }else if(type == 'fabric'){
                    $("#res-title").html('Order ('+type.substr(0,1).toUpperCase() + type.substr(1)+') Result');
                }else{
                    $("#res-title").html('Order ('+type.substr(0,1).toUpperCase() + type.substr(1)+' Accessories) Result');
                    }
                $("#filter_res").attr('type',type);
                $("#details-div" ).html(res.page);
                window.history.pushState('','',res.url);

            }
        });

    });

    $('body').on('click', '.open-details', function(){
            var type = $(this).data('type');
            $.ajax({
                url: "{{url('commercial/shipment/details/')}}",
                type: 'get',
                data: {
                    type: type,
                    _token: '{{csrf_token()}}',
                },                            
                success: function (res) {
                    if(type == 'order' || type == 'lc' || type == 'pi'){
                        $("#res-title").html(type.substr(0,1).toUpperCase() + type.substr(1)+' Wise Result');
                    }else if(type == 'fabric'){
                        $("#res-title").html('Order ('+type.substr(0,1).toUpperCase() + type.substr(1)+') Result');
                    }else{
                        $("#res-title").html('Order ('+type.substr(0,1).toUpperCase() + type.substr(1)+' Accessories) Result');
                    }
                    $("#filter_res").attr('type',type);
                    $("#details-div" ).html(res.page);
                    window.history.pushState('','',res.url);

                }
            });
        });

    jQuery(function($) {
        $('.easy-pie-chart.percentage').each(function(){
            var $box = $(this).closest('.infobox');
            var barColor = $(this).data('color') || (!$box.hasClass('infobox-dark') ? $box.css('color') : '#058c05');
            var trackColor = barColor == '#058c05' ? '#058c05' : '#E2E2E2';
            var size = parseInt($(this).data('size')) || 50;
            $(this).easyPieChart({
                barColor: '#058c05',
                trackColor: trackColor,
                scaleColor: false,
                lineCap: 'butt',
                lineWidth: parseInt(size/10),
                animate: ace.vars['old_ie'] ? false : 1000,
                size: size
            });
        });
    });
</script>
<script src="{{ asset('assets/js/jquery.easypiechart.min.js') }}"></script>
@endpush


@endsection
