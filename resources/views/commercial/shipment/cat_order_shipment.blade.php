@extends('commercial.index')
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
        .widget-header-small>.widget-toolbar {
		    line-height: 60px;
		}
		.qty-bar{
			padding-left: 8px;
			padding-bottom: 5px;
		}
		.timeline-container:before{
			top:25px;
		}
		.widget-main{
			background: #fff;
			padding: 0;
		}
		.percent{
			z-index: 100;
    		position: relative;
		}
		canvas{
			background: #fff;
		}
    </style>
@endpush
@section('content')
    <div class="main-content">
        <div class="main-content-inner">
            <div class="breadcrumbs ace-save-state" id="breadcrumbs">
                <ul class="breadcrumb">
                    <li>
                        <i class="ace-icon fa fa-home home-icon"></i>
                        <a href="#"> Commercial </a>
                    </li>
                    <li class="active"> Shipment (Order) </li>
                </ul><!-- /.breadcrumb -->
            </div>

            <!-- PAGE CONTENT BEGINS -->
            <div class="page-content">
				<div class="panel panel-info">
                    <div class="panel-heading">
                        <h6>Order Shipment : {{$orderInfo->order_code}} type</h6>
                    </div>
                    <div class="panel-body">
		                <div class="row">
		                	<div class="col-sm-4">
		                		<div class="profile-info-row">
                                    <div class="profile-info-name">Order Code</div>

                                    <div class="profile-info-value">
                                        <span>{{$orderInfo->order_code}}</span>
                                    </div>
                                </div>
                                <div class="profile-info-row">
                                    <div class="profile-info-name">Buyer </div>

                                    <div class="profile-info-value">
                                        <span>{{$orderInfo->buyer}}</span>
                                    </div>
                                </div>
                                <div class="profile-info-row">
                                    <div class="profile-info-name">Status </div>

                                    <div class="profile-info-value">
                                        <span>{{$orderInfo->order_status}}</span>
                                    </div>
                                </div>
								
							</div>
							<div class="col-sm-3">
		                		<div class="profile-info-row">
                                    <div class="profile-info-name"> <span class="text-info">Booking Qty</span></div>

                                    <div class="profile-info-value">
                                        <span class="text-info">  {{round($orderInfo->booking_qty,2)}}</span>
                                    </div>
                                </div>
                                <div class="profile-info-row">
                                    <div class="profile-info-name"><span class="text-success">Shipped Qty</span></div>

                                    <div class="profile-info-value">
                                        <span class="text-success">{{$orderInfo->shipped_qty}}  </span> 
                                    </div>
                                </div>
                                <div class="profile-info-row">
                                    <div class="profile-info-name"> <span class="text-danger">  Rem. Qty  </span></div>

                                    <div class="profile-info-value">
                                    	@php
                                    		$rem = round($orderInfo->booking_qty-$orderInfo->shipped_qty,2);
                                    	@endphp
                                        <span class="text-danger"> {{ $rem }} </span>
                                    </div>
                                </div>
								
							</div>
		                	<div class="col-sm-3">
		                		<div class="profile-info-row">
                                    <div class="profile-info-name">  Pi Qty  </div>

                                    <div class="profile-info-value">
                                        <span > {{ $orderInfo->pi_qty }} </span>
                                    </div>
                                </div>
		                		<div>
		                			@php
                                    		$remt = round($orderInfo->booking_qty-$orderInfo->pi_qty,2);
                                    @endphp
		                			@if($remt!=0 )
		                				<span class="text-danger" style="padding:5px;"><i class="fa fa-exclamation-circle"> </i> Create Pi for remaining {{$remt}} Qty.<span>
		                			@endif
                                </div>
								
							</div>
							

							
							<div class="col-sm-2">
								<div class="infobox-progress">
									@php 
										$booking_qty = ($orderInfo->booking_qty == 0 ? 1 : $orderInfo->booking_qty);
										$percent = round(($orderInfo->shipped_qty/$booking_qty)*100,1);
									@endphp
					                <div class="easy-pie-chart percentage" data-percent="{{$percent}}" data-size="70">
					                    <span class="percent">{{$percent}}%</span>
					                </div>
					                
					            </div>
								
							</div>
						</div>

						{!!$shipment!!}

						<div class="row">
							<div class="space-10"> </div>
							<div class="col-sm-12" >
								<div class="widget-box transparent">
									<div class="widget-header widget-header-small header-color-blue2">
										<h4 class="widget-title smaller">
											<i class="ace-icon fa fa-table bigger-120"></i>
											Item Wise Shipment 
										</h4>
									</div>
								</div>
								<div class="timeline-container">
									
									@if(!empty($itemWise))
		                                @foreach($itemWise as $key => $pi)

										<div class="timeline-items">
											<div class="timeline-item clearfix">
												<div class="timeline-info">
													<div class="infobox-progress">
														@php 
															$pi_qty = 0;
															//($pi->pi_qty == 0 ? 1 : $pi->pi_qty);
															$percentOrder = 0;
															//round(($pi->shipped_qty/$pi_qty)*100,1);
														@endphp
										                <div class="easy-pie-chart percentage" data-percent="{{$percentOrder}}" data-size="50">
										                    <span class="percent">{{$percentOrder}}%</span>
										                </div>
										            </div>
												</div>

												<div class="widget-box transparent collapsed">
													<div class="widget-header widget-header-small">
														<h4 class="widget-title smaller">
															<a href="#" class="black bold">Pi No: {{$pi->pi_no??''}} </a>
														</h4>
														<div class="widget-toolbar" >
															<a href="#" data-action="collapse">
																<i class="ace-icon fa fa-chevron-down"></i>
															</a>
														</div>
														<div class="qty-bar" >
															<i class="fa fa-square-o"> </i> 
															<span class="text-info"> Pi Qty : {{$pi->pi_qty??0}}<span> 
															&nbsp;&nbsp;
															<i class="fa fa-square-o"> </i> 
															<span class="text-success"> Shipped Qty : {{$pi->pi_qty??0}}<span> 
															&nbsp;&nbsp;
															<i class="fa fa-square-o"> </i> 
															<span class="text-danger"> Rem. Qty : <span> &nbsp;&nbsp;
														</div>
															
													</div>

													<div class="widget-body">
														<div class="widget-main">
															{!!$bomItem[$pi]!!}
														</div>
													</div>
												</div>
											</div>
										</div><!-- /.timeline-items -->
										@endforeach
									@endif
								</div>
		                    </div>

							
						</div>
					</div>
				</div>
            </div><!---page content---->
        </div><!-- main-content-inner -->
    </div><!--main-content-->

	
@push('js')
<script type="text/javascript">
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




