@extends('merch.layout')
@section('title', 'Order Create')
@section('main-content')
@push('css')
<style>
	.panel-heading {
		border-top: 1px solid rgb(195 225 228);
	}

	.select2 {
		width: 100% !important;
	}

	.size-qty {
		position: relative;
	}

	.preview-po {
		width: 14%;
		margin: 0 auto;
	}

	.preview-small {
		width: 20% !important;
	}
</style>
@endpush
<div class="main-content">
	<div class="main-content-inner">
		<div class="breadcrumbs ace-save-state" id="breadcrumbs">
			<ul class="breadcrumb">
				<li>
					<i class="ace-icon fa fa-home home-icon"></i>
					<a href="#">Merchandising</a>
				</li>
				<li>
					<a href="#">Order</a>
				</li>
				<li class="active">Create</li>
				<li class="top-nav-btn">
				<a class="btn btn-sm btn-primary text-white" href="{{ url('merch/others-order') }}"><i
							class="las la-list"></i>Others Order</a>
					<a class="btn btn-sm btn-primary text-white" href="{{ url('merch/orders') }}"><i
							class="las la-list"></i> Order List</a>
				</li>
			</ul><!-- /.breadcrumb -->

		</div>

		<div class="page-content">
			<div class="panel panel-success">
				<div class="panel-body pb-2">
					<div class="row">
						<div class="offset-sm-2 col-sm-8">
							<form role="form" method="get" action="{{ url('merch/orders/create')}}" class="style" id="styleForm">
								<div class="panel" style="margin-bottom: 0;">

									<div class="panel-body" style="padding-bottom: 5px;">
										<div class="row">
											<div class="col-8">
												<div class="form-group has-float-label has-required select-search-group">
													{{-- @if($style !='' && $style != null)
													{{ Form::select('stl_id', [$style->stl_id=>$style->stl_no],
													$style->stl_id, ['placeholder'=>'Select Style No', 'id'=>'stl_id',
													'class'=> 'bulk-style-no no-select ','style',
													'required'=>'required']) }}
													@else
													{{ Form::select('stl_id', [Request::get('stl_id') =>
													Request::get('stl_id')], Request::get('stl_id'),
													['placeholder'=>'Select Style No', 'id'=>'stl_id', 'class'=>
													'bulk-style-no no-select ','style', 'required'=>'required']) }}
													@endif --}}

													@if(isset($style) && $style != null)
													@php
													$seName = $season[$style->mr_season_se_id]->se_name??'';
													$stlInfo = $style->stl_no.' - '.$seName.'-'.$style->stl_year;
													@endphp
													{{ Form::select('stl_id', [$style->stl_id=>$stlInfo],
													$style->stl_id, ['placeholder'=>'Select Style No', 'id'=>'stl_id',
													'class'=> 'bulk-style-no no-select ','style',
													'required'=>'required']) }}
													@else
													{{ Form::select('stl_id', [Request::get('stl_id') =>
													Request::get('stl_id')], Request::get('stl_id'),
													['placeholder'=>'Select Style No', 'id'=>'stl_id', 'class'=>
													'bulk-style-no no-select ','style', 'required'=>'required']) }}
													@endif
													<label for="stl_id"> Style No </label>
												</div>
											</div>

											<div class="col-4">
												<button type="submit" class="btn btn-primary btn-sm activityReportBtn"><i class="fa fa-search"></i> Search </button>

											</div>
										</div>
										@if(isset($style) && $style != null)
										<div class="row">
											<div class="col">
												<div class="form-group has-required has-float-label select-search-group">
													<input type="text" class="form-control" id="product-type" placeholder="Product Type Name" value="{!! $productType[$style->prd_type_id]->prd_type_name??'' !!}" readonly autocomplete="off" />
													<label for="product-type"> Product Type Name </label>
												</div>
											</div>
											<div class="col">
												<div class="form-group has-required has-float-label select-search-group">
													<input type="text" class="form-control" id="product-type" placeholder="Product Type Name" value="{!! $garmentsType[$style->gmt_id]->gmt_name??'' !!}" readonly autocomplete="off" />
													<label for="product-type"> Garment Type Name </label>
												</div>
											</div>
											<div class="col">
												<div class="form-group  has-float-label select-search-group">
													<input type="text" class="form-control" id="style-reference-2"
														placeholder="Style Reference 2"
														value="{!! $style->stl_product_name??'' !!}" readonly
														autocomplete="off" />
													<label for="style-reference-2"> Style Reference 2 </label>
												</div>
											</div>
											<!-- <div class="col"></div> -->
										</div>
										@endif
									</div>
								</div>
							</form>
						</div>
					</div>
					{{-- {!! $$reservation->id !!} --}}


					@if(isset($style) && $style != null)

					@php
					// $yearMonth = date('Y-m', strtotime('+1 months'));
					$yearMonth = date('Y-m');
					// $resYearMonth = $yearMonth;
					// $attr = '';
					// if($reservation != null){
					// $attr = 'readonly';
					// $resYearMonth = $reservation->res_year.'-'.$reservation->res_month;
					// $resYearMonth = $reservation->res_year;
					// $resYearMonth = date('Y-m', strtotime($resYearMonth));
					// }
					@endphp

					<div class="row">
						<div class="offset-1 col-10">
							<form class="form-horizontal" id="orderForm" role="form" method="post">
								<input type="hidden" name="_token" value="{{ csrf_token() }}" />

								<input type="hidden" id="page-type" value="reservation-store" />
								<input type="hidden" name="mr_style_stl_id" id="mr_style_stl_id"
									value="{{ $style->stl_id}}">
								<input type="hidden" name="mr_season_se_id" value="{{ $style->mr_season_se_id}}">
								{{-- <input type="hidden" name="unit_id" value="{{ $style->unit_id}}"> --}}
								<input type="hidden" name="mr_buyer_b_id" id="buyer_id"
									value="{{ $style->mr_buyer_b_id}}">
								<input type="hidden" name="prd_type_id" id="product-type-id"
									value="{{ $style->prd_type_id}}">
								<input type="hidden" id="res_id" name="res_id">
								<input type="hidden" name="mr_brand_br_id" value="{{ $style->mr_brand_br_id??0}}">
								<input type="hidden" name="stl_order_type" value="B">
								<input type="hidden" value="{{ $styleSizeGroupFound }}" id="styleSizeGroupFound">
								@if(!in_array($style->prd_type_id, array_keys($upPrdType->toArray())))
								<h5 class="text-red text-center pb-2">[N.B. : Your selected style product type has not been updated, please select a new one for update product and garment type.]</h5>
								<div class="row">
									<div class="col">
										<div class="form-group has-float-label select-search-group has-required">
	                                        {{ Form::select('new_prd_type_id', $upPrdType, null, [
	                                        'placeholder' => 'Select Product Type', 'class' => 'col-xs-12 form-control', 'id' => 'prd_type_id', 'required' => 'required',]) }}
	                                        <label for="prd_type_id"> Product Type </label>
	                                    </div>
									</div>

                                    <div class="col">
                                    	<div class="form-group has-float-label select-search-group has-required">
	                                        {{ Form::select('new_gmt_id', [], null, [
	                                        'placeholder' => 'Please Select Garments Type', 'id' => 'gmt_id', 'class' => 'form-control', 'required' => 'required',]) }}
	                                        <label for="gmt_id"> Garments Type </label>
	                                    </div>
                                    </div>
									<div class="col"></div>
								</div>
								@endif
								<div class="row">
									<div class="col-8">
										<div class="row">
											<div class="col">
												<div class="form-group has-float-label has-required select-search-group">
		                                            <select name="order_type" id="ord-type" class="form-control"
		                                                required onchange="checkOrderType()">
		                                                <option value="1" selected>Bulk</option>
		                                                <option value="2">Sample</option>
		                                                <option value="3">Combined</option>
		                                                <option value="5">SMS</option>
		                                                <option value="7">2nd Quality</option>
		                                                <option value="9">Excess Quantity</option>
		                                                <option value="11">Development</option>
		                                            </select>
		                                            <label for="ord-type"> Order Type </label>
		                                        </div>
		                                        <div class="form-group has-required has-float-label select-search-group">
													{{ Form::select('hr_unit_id', $unitList,'hr_unit_id', ['id'=> 'unit',
													'placeholder' => 'Select unit', 'required' => 'required']) }}
													<label for="unit"> Order Unit Name </label>
												</div>
												<div class="form-group has-required has-float-label select-search-group">
													{{ Form::select('prod_unit', $prodUnitList,'prod_unit', ['id'=> 'prod_unit',
													'placeholder' => 'Select unit', 'required' => 'required']) }}
													<label for="prod_unit"> Prod Unit </label>
												</div>
		                                        <div class="form-group  has-float-label select-search-group">
													<input type="text" name="order_ref_no" class="form-control"
														id="reference-no" placeholder="Order Reference No" value=""
														autocomplete="off" />
													<label for="reference-no"> Order Reference No </label>
												</div>
											</div>
											<div class="col">
												<div class="form-group has-required has-float-label">
													<input type="date" class="form-control loader-fields" id="delivery-date" name="order_delivery_date" placeholder="Enter Order Delivery/Ex-factory Date" required="required" value="" min="{{ date('Y-m-d', strtotime('+21 days')) }}" autocomplete="off"  />
													<label for="delivery-date"> Order Ex-factory </label>
												</div>
												<div class="form-group has-required has-float-label">
													<input type="month" class="form-control" id="month" name="order_year_month" placeholder="Month-Year" required="required" autocomplete="off" readonly />
													<label for="month">Production Month</label>
												</div>
												<div class="form-group has-required has-float-label">
													<input type="date" class="form-control loader-fields" id="pcd-date" name="pcd" placeholder="Enter Planned Cut Date" required="required"
														value="" min="{{ date('Y-m-d') }}" autocomplete="off" />
													<label for="pcd-date"> PCD </label>
												</div>
												@if($style->mr_buyer_b_id == '68' || $style->mr_buyer_b_id == '197' || $style->mr_buyer_b_id == '203')
												<div class="form-group has-float-label has-required select-search-group">
													<select name="lsa_status" id="lsa-status" class="form-control" required>
														<option value="" selected>Select</option>
														<option value="LSA">LSA</option>
														<option value="NON LSA">NON LSA</option>
													</select>
													<label for="lsa-status">LSA Status</label>
												</div>
												@endif
											</div>
											<div class="col">
												<div class="form-group  has-float-label">
													<input type="month" class="form-control" id="res_month"
														name="res_year_month" placeholder=" Month-Year"
														value="" autocomplete="off"
														data-style-id="{{$style->stl_id}}" readonly />
													<label for="res-year-month"> Reservation Month </label>
												</div>
												<div class="form-group has-float-label res-quantity-label">
													<input type="number" id="res-quantity" name="res_quantity"
														placeholder="Enter Quantity" class="form-control sah_cal"
														autocomplete="off" value="0" onClick="this.select()" min="0" />
													<label for="res-quantity"> Reservation Quantity </label>
												</div>
												<div class="form-group has-required has-float-label">
													<input type="number" id="order-qty" name="order_qty"
														placeholder="Enter Order Quantity" class="form-control"
														autocomplete="off" value="0" onClick="this.select()" required min="0" />
													<label for="order-qty"> Order Quantity </label>
												</div>
												
												<div class="form-group has-float-label select-search-group">
													{{ Form::select('mill', $getSupplier,'mill', ['id'=> 'mill-status',
													'placeholder' => 'Select mill']) }}
													<label for="mill-status">Mill</label>
												</div>
											</div>
										</div>
										<div class="row justify-content-center">
											<div class="col-sm-4 sales_contract d-none">
		                                        <div class="form-group has-float-label has-required select-search-group">
													<select name="sales_contract" id="sales_contract" class="form-control">
		                                                <option value="">Select Please</option>
		                                                @if (!$sales_contracts->isEmpty())
		                                                    @foreach ($sales_contracts as $sc)
		                                                    <option value="{{$sc->id}}" @if($contractId == $sc->id) selected @endif>{{$sc->lc_contract_no}}</option>
		                                                    @endforeach
		                                                @endif
													</select>
													<label for="sales_contract">Sales Contract</label>
												</div>
		                                    </div>
		                                    <div class="col-sm-2" id="size_section">
												<div class="form-group">
													<button class="btn btn-outline-primary pull-right" type="button"
														id="size_qty" onclick="sizeQtyClick()">
														Size & Qty
													</button>
												</div>
											</div>
		                                    <div class="col-auto">
												<div class="form-group">
													<button class="btn btn-outline-success" type="button"
														id="saveBtn">
														<i class="fa fa-save"></i> Save
													</button>
												</div>
											</div>
										</div>
									</div>
									<div class="col-4">
										<div class="row">
											<div class="col-6 pr-0">
												<div class="form-group has-required has-float-label select-search-group">
													<input type="text" class="form-control" id="buyer" placeholder="Buyer Name"
														value="{!! $buyerList[$style->mr_buyer_b_id]->b_name??'' !!}" readonly
														autocomplete="off" />
													<label for="buyer"> Buyer Name </label>
												</div>
											</div>
											<div class="col-6 pr-0">
												<div class="form-group has-required has-float-label select-search-group">
													<input type="text" class="form-control" id="season"
														placeholder="Season Name"
														value="{{ $season[$style->mr_season_se_id]->se_name??'' }}-{{$style->stl_year}}"
														readonly autocomplete="off" />
													<label for="season"> Season </label>
												</div>
											</div>
											<div class="col-6 pr-0 reserve">
												<div class="form-group has-float-label">
													<input type="number" id="res-smv" name="res_sewing_smv"
														placeholder="Enter Sewing SMV " class="form-control sah_cal"
														autocomplete="off" step="any" onClick="this.select()"
														min="0" />
													<label for="res-smv"> Reservation SMV </label>
												</div>
											</div>
											<div class="col-6 pr-0">
												<div class="form-group has-float-label">
													<input type="number" id="sah" name="res_sah" placeholder="Enter SAH"
														class="form-control" autocomplete="off" step="any"
														readonly min="0" />
													<label for="sah"> SAH </label>
												</div>
											</div>
											<div class="col-6 pr-0">
												<div class="form-group has-required has-float-label select-search-group">
													<input type="text" class="form-control" id="brand" placeholder="Brand Name"
														value="{!! $brand[$style->mr_brand_br_id]->br_name??'' !!}" readonly
														autocomplete="off" />
													<label for="brand"> Brand </label>
												</div>
											</div>
											<div class="col-6 pr-0">
												<div class="form-group has-required has-float-label">
													<input type="number" id="stl-smv" name="stl_sewing_smv"
														placeholder="Enter Sewing SMV " class="form-control sah_cal"
														autocomplete="off" value="{{ $style->stl_smv??'' }}" readonly />
													<label for="stl-smv"> Style SMV </label>
												</div>
											</div>
											<div class="col-6 pr-0">
												<div class="form-group has-float-label select-search-group">
													<select name="high_priority" id="priority-status" class="form-control"
		                                                required>
		                                                <option value="N" selected>Regular</option>
		                                                <option value="HV">High Value</option>
		                                                <option value="SL">Short Lead-time</option>
		                                                <option value="HV_SL">High Value & Short Lead-time</option>
		                                            </select>
													<label for="priority-status">Category</label>
												</div>
											</div>
										</div>
									</div>
								</div>
								<h4 id="pcd-nb" class="text-primary text-center"></h4>
								<h4 id="notice" class="text-red text-center">[N.B. : Click the Size & Color button if size-related items are included in the sample. ]</h4>
								{{-- Start Size group add modal --}}
								<div class="modal right fade" id="size_qty_modal_item" tabindex="-1" role="dialog"
									aria-labelledby="size_qty_modal_item">
									<div class="modal-dialog modal-lg right-modal-width" role="document">
										<div class="modal-content">
											<div class="modal-header">
												<a class="view prev_btn" data-toggle="tooltip" data-dismiss="modal"
													data-placement="top" title="" data-original-title="Back to Order">
													<i class="las la-chevron-left"></i>
												</a>
												<h5 class="modal-title right-modal-title text-center"
													id="modal-title-right"> &nbsp; </h5>
												<button type="button" class="close" data-dismiss="modal"
													aria-label="Close">
													<span aria-hidden="true">&times;</span>
												</button>
											</div>
											<div class="modal-body">
												<div class="row" id="size-group-content-result">
													@foreach ( $styleSizeGroup as $size)
													<div class="col-4 border">
														<div class="d-flex flex-row">
															<div class="w-50">{{ $size->mr_product_pallete_name??null }}
															</div>
															<div class="w-50">
																<input class="w-100 rounded text-center" type="number"
																	name="size_qty[{{ $size->id }}]">
															</div>
														</div>
													</div>
													@endforeach
												</div>
											</div>
											<div class="modal-footer">
												<a class="prev_btn btn btn-danger btn-sm" data-toggle="tooltip"
													data-dismiss="modal"><i class="las la-times"></i> Cancel
												</a>
												<button type="button" class="btn btn-primary btn-sm" tabindex="0"
													data-dismiss="modal">
													<i class="fa fa-check" aria-hidden="true"></i> Done
												</button>
											</div>
										</div>
									</div>
								</div>
								{{-- End Size group add modal --}}
							</form>
						</div>
					</div>
					@endif
				</div>
			</div>

		</div><!-- /.page-content -->

		{{-- Start Size group add modal --}}
		<div class="modal right fade" id="right_modal_item" tabindex="-1" role="dialog"
			aria-labelledby="right_modal_item">
			<div class="modal-dialog modal-lg right-modal-width" role="document">
				<div class="modal-content">
					<div class="modal-header">
						<a class="view prev_btn" data-toggle="tooltip" data-dismiss="modal" data-placement="top"
							title="" data-original-title="Back to Report">
							<i class="las la-chevron-left"></i>
						</a>
						<h5 class="modal-title right-modal-title text-center" id="modal-title-right"> &nbsp; </h5>
						<button type="button" class="close" data-dismiss="modal" aria-label="Close">
							<span aria-hidden="true">&times;</span>
						</button>
					</div>
					<div class="modal-body">
						@hasanyrole('Super Admin|Merch Admin')
						<div class="col-md-12  text-right">
							<a id="size-group-buyer" href="{{ url('/merch/setup/productsize?buyer=&&p_type=') }}"
								target="_blank" class="addart btn btn-sm btn-info " data-toggle="tooltip"
								data-placement="top" title="" data-original-title="Add Size Group"><i
									class="fa fa-plus"></i></a>
						</div>
						@endhasanyrole
						<div class="modal-content-result" id="content-result"></div>
					</div>

				</div>
			</div>
		</div>
		{{-- End Size group add modal --}}
	</div>
</div>
@push('js')
<script type="text/javascript">
	$( document ).ready(function() {
		$("#size_section").hide();
		$("#notice").hide();
		$(".loader-fields").attr('readonly',true);
	});

	$(document).on('click', '#saveBtn', function(event) {
		if(Date.parse($('#delivery-date').val()) < Date.parse($('#pcd-date').val()))
		{
			$.notify('Delivery date must be greater than to pcd date','error');
		}else{
			var curStep = jQuery(this).closest("#orderForm"),
			curInputs = curStep.find("input[type='text'],input[type='date'], input[type='month'],input[type='checkbox'],input[type='radio'],textarea,select"),
			isValid = true;

			$(".form-group").removeClass("has-error");
			for (var i = 0; i < curInputs.length; i++) {
				if (!curInputs[i].validity.valid) {
				isValid = false;
				$(curInputs[i]).closest(".form-group").addClass("has-error");
				}
			}

			// check order qty
			if($("#order-qty").val() < 1){
				$("#order-qty").notify('Order quantity is at least more than 0', 'error');
				return false;
			}

			// check reservation order qty
            if($('#ord-type').val() !='2' ){
                if(($("#buyer_id").val()!='140') && (parseInt($("#order-qty").val()) > parseInt($("#res-quantity").val()))  ){
                    $("#res-quantity").notify('Order quantity not longer reservation quantity', 'error');
                    return false;
                }
            }

			$("#app-loader").show();
			if (isValid){
				$.ajax({
					type: 'POST',
					url: '{{ url("merch/orders") }}',
					data: $('#orderForm').serialize(), // serializes the form's elements.
					success: function(response)
					{
						$("#app-loader").hide();
						$.notify(response.message, response.type);

						if(response.type === 'success'){
							setTimeout(function(){
							window.location.href=response.url;
							}, 1000);
						}else{
							if(typeof response.error_type !== 'undefined'){
							 	if(response.error_type === 'pcd'){
							 		$("#pcd-date").notify(response.message, response.type);
							 	}
							}
						}

						if(response.type === 'error' && response.stl_size_group === 'not found'){
							var buyer = $("#buyer_id").val();
							if (buyer == "") {
								$(this).notify("Buyer Not found!", 'error');
							} else {
								var prd_type_id = $("#product-type-id").val();
								if (prd_type_id == "") {
									$(this).notify("Please select Product Type first!", 'error');
								} else {
									$(".preview-small").addClass('right-modal-width');
									$('#right_modal_item').modal('show');
									$('#modal-title-right').html('Size Group');
									$("#content-result").html(loaderContent);
									$.ajax({
										url: "{{ url('merch/style/fetchsizegroup') }}" + "/" + buyer + "/" +
											prd_type_id,
										type: 'get',
										dataType: 'json',
										success: function(data) {
											$('#content-result').html(data);
										},
										error: function() {
											console.log('failed...');
										}
									});
								}
							}
						}
					},
					error: function (reject) {
					$("#app-loader").hide();
						if( reject.status === 400) {
							var data = $.parseJSON(reject.responseText);
							$.notify(data.message, data.type);
						}else if(reject.status === 422){
							var data = $.parseJSON(reject.responseText);
							var errors = data.errors;
							// console.log(errors);
							for (var key in errors) {
								var value = errors[key];
								$.notify(value[0], 'error');
							}

						}
					}
				});
			}else{
				$("#app-loader").hide();
				$.notify("Some field are required", 'error');
			}
		}

	});

	$(document).on('keyup', '.sah_cal', function(){
	  var res_sewing_smv = parseInt($("#res-smv").val());
	  var res_quantity= parseInt($("#res-quantity").val());
	  res_sewing_smv = (isNaN(res_sewing_smv) || res_sewing_smv == '')?'0':res_sewing_smv;
	  res_quantity = (isNaN(res_quantity) || res_quantity == '')?'0':res_quantity;
	  var sah = parseFloat((res_sewing_smv*res_quantity)/60).toFixed(2);

	  $("#sah").val(sah);
	  $("#order-qty").val(res_quantity).attr('max', res_quantity);
	});

	$(document).on('change','#res_month',function(){
      var x=$(this).val();
      $("#month").val(x);
	});

	$(document).on('change', '#res_month', function(){
		checkResearvation();
	});

	$(document).on('change', '#unit', function(){
		let unit = $("#unit").val();
		if(unit !== ''){
			$(".loader-fields").attr('readonly',false);
			// 
			$('#prod_unit').val(unit).change();
		}
		/**/
		// checkResearvation();
	});
	$(document).on('change', '#prod_unit', function(){
		$('#delivery-date').change();
	});
	$(document).on('change', '#month', function(){
		checkResearvation();
	});
	$(document).on('change', '#delivery-date', function(){
		let date = $("#delivery-date").val();
		let ordType = $("#ord-type").val();
		let cd = new Date(date);
		let day = cd.getDate();
		let exMaxDate = new Date(date);
		let today = new Date();
		today = moment(today).format("YYYY-MM-DD");
		exMaxDate.setDate(exMaxDate.getDate() - 21);
		let maxPcd = moment(exMaxDate).format("YYYY-MM-DD");
		let exMinDate = new Date(date);
		exMinDate.setDate(exMinDate.getDate() - 60);
		let minPcd = moment(exMinDate).format("YYYY-MM-DD");
		if(ordType != 5 && ordType != 9){
			if(today > minPcd){
				minPcd = today;
			}
		}
		let cMy = moment(new Date(date)).format("YYYY-MM");
		let pd = subtractMonths(new Date(date), 1);
		let pMy = moment(pd).format("YYYY-MM");

		let minDay = exMinDate.getDate();

	    let maxPcdForMonth = moment(exMaxDate).format("YYYY-MM");
		let minPcdForMonth = moment(exMinDate).format("YYYY-MM");
	          		
		
		let mes = '[N.B. : Your PCD date should be the minimum '+minPcd+' and maximum '+maxPcd+', based on the order ex-factory date.]';
		if(date !== ''){
			if(day > 10){
				$('#month').val(cMy);
				$('#res_month').val(cMy);
				 maxPcdForMonth = cMy;
			}else{
				$('#month').val(pMy);
				$('#res_month').val(pMy);
				 maxPcdForMonth = pMy;
			}


			if(exMinDate.getDate() >= 25) 
			{
			   minPcdForMonth = moment(addMonths(new Date(exMinDate), 1)).format("YYYY-MM");
			}

			// $("#pcd-date").val(maxPcd);
			$("#pcd-date").attr('max', maxPcd);
			$("#pcd-date").attr('min', minPcd);

            $("#month").attr('readonly',false);
			$("#month").attr('max', maxPcdForMonth);
			$("#month").attr('min', minPcdForMonth);
			
			$("#pcd-nb").html(mes)
		}else{
			console.log('clear')
		}
		checkResearvation();
	});
	function subtractMonths(date, months) {
	  date.setMonth(date.getMonth() - months);
	  return date;
	}
	function addMonths(date, months) {
	  date.setMonth(date.getMonth() + months);
	  return date;
	}
	function checkResearvation(){
		// var mnthyr = $("#res_month").val();
		var mnthyr = $("#month").val();
		var stl_id = $("#res_month").data('style-id');
		var unit = $("#prod_unit").val();
		var prdType = $("#prd_type_id").val();
		$("#res-quantity").attr('readonly',true);
	    $("#order-qty").attr('readonly',true);
		if(prdType === 'undefined'){
			prdType = '';
		}
		// console.log(prdType);
		$.ajax({
	     	url:'{{url("merch/monthReservatiionCheck")}}',
	     	type: 'GET',
	     	data:{
	     		mnthyr,
	     		stl_id,
				unit,
				prdType
	     	},
	     	dataType:'json',
	    })
	    .done(function(response) {
	     	//   dd(response);
	     	  console.log(response);
	    	$("#res-quantity").attr('readonly',false);
	    	$("#order-qty").attr('readonly',false);
	     	if(response.resbalance==0 || response.resbalance>0 ){
				$("#res-quantity").val(response.resbalance).attr('readonly',false);
	            $("#res-smv").val(response.res_sewing_smv).attr('readonly',true);
	            $("#sah").val(response.res_sah).attr('readonly',true);
	            $("#res_id").val(response.id);
	        }else if(response.resbalance== null){
	     	      $("#res-quantity").val(0).attr('readonly',false);
	            $("#res-smv").val(0).attr('readonly',false);
				$("#res_id").val(0);
	        }else{
	            $("#res-quantity").val(response.resbalance).attr('readonly',true);
	            $("#res-smv").val(response.res_sewing_smv).attr('readonly',true);
	            $("#sah").val(response.res_sah).attr('readonly',true);
				$("#res_id").val(0);
	        }
			let resMonYr = response.res_year+'-'+response.res_month;
			$("#res_month").val(resMonYr);
	    })
	  	.fail(function(response) {
	      	console.log(response);
	   	});
	}

    var sgmodal = $("#right_modal_item");
    $("body").on("click", "#sizeGroupModalDone", function(e) {
        //-------- modal actions ------------------

        var s = sgmodal.find('.modal-body input[type=radio]:checked').val();
        // if (sgmodal.find('.modal-body input[type=radio]').prop("checked") == true) {
        if(typeof s !== "undefined"){
            var mr_style_stl_id=$("#mr_style_stl_id").val();
            var selected_sizes = sgmodal.find('.modal-body input[type=radio]:checked').val();
            var selected_size_names = sgmodal.find('.modal-body input[type=radio]:checked').next().text();

            $.ajax({
                type: 'POST',
                url: '{{ url("merch/orders/sizeGroupAdd") }}',
                data: {'mr_product_size_group_id':selected_sizes,'mr_style_stl_id':mr_style_stl_id},
                headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                success: function(response)
                {
                    $.notify(response.message, response.type);
                    if(response.type === 'success'){
                        sgmodal.modal('hide');
						$('#styleSizeGroupFound').val("found");
						if($('#ord-type').val()=='2'){
							$.ajax({
								url: "{{ url('merch/style/fetchStyleSizeData') }}" + "/" + mr_style_stl_id ,
								type: 'get',
								dataType: 'json',
								success: function(data) {
									$('#size-group-content-result').html(data);
									$("#size_section").show();
									$('#size_qty_modal_item').modal('show');
								},
								error: function() {
									console.log('failed...');
								}
							});
						}
                    }

                },
                error: function (reject) {
                    alert('failed...');
                }
            });
        }else{
	  	$.notify('Please select size group', 'error');
        }
    });

	function checkOrderType(){
		if($('#ord-type').val()=='2'){
            $(".sales_contract").removeClass('d-none');
            $(".reserve").addClass('d-none');
            $(".reserve .form-group").addClass('has-required');
            $(".res-quantity-label").removeClass('has-required');
			$("#size_section").show();
			$("#notice").show();
			
		}else if($('#ord-type').val()=='11'){
            $(".res-quantity-label").removeClass('has-required');
			
		}else{
			$("#size_section").hide();
            $(".sales_contract").val('');
            $(".sales_contract").addClass('d-none');
            $(".reserve").removeClass('d-none');
            $(".res-quantity-label").addClass('has-required');
            $("#notice").hide();
		}

		let today = new Date();
		let minDeliveryDate = new Date(today); // Create a new Date object based on today

		if($('#ord-type').val() == '5' || $('#ord-type').val() == '9' || $('#ord-type').val() == '11'){
		    minDeliveryDate.setDate(today.getDate() + 2); // Adjust the minDeliveryDate to 2 days ahead
		}else{
			// Add 21 days to the minDeliveryDate
			minDeliveryDate.setDate(today.getDate() + 21);
		}
		let formattedMinDeliveryDate = moment(minDeliveryDate).format("YYYY-MM-DD");
		$('#delivery-date').attr('min', formattedMinDeliveryDate);
		$('#delivery-date').val(formattedMinDeliveryDate).change();
	}

	function sizeQtyClick() {
		if($('#styleSizeGroupFound').val()=='not_found'){
			var buyer = $("#buyer_id").val();
			if (buyer == "") {
				$(this).notify("Buyer Not found!", 'error');
			} else {
				var prd_type_id = $("#product-type-id").val();
				if (prd_type_id == "") {
					$(this).notify("Please select Product Type first!", 'error');
				} else {
					$(".preview-small").addClass('right-modal-width');
					$('#right_modal_item').modal('show');
					$('#modal-title-right').html('Size Group');
					$("#content-result").html(loaderContent);
					$.ajax({
						url: "{{ url('merch/style/fetchsizegroup') }}" + "/" + buyer + "/" +
							prd_type_id,
						type: 'get',
						dataType: 'json',
						success: function(data) {
							$('#content-result').html(data);
						},
						error: function() {
							console.log('failed...');
						}
					});
				}
			}
		}else{
			$('#size_qty_modal_item').modal('show');
		}
	}

	$('#prd_type_id').on("change", function() {
		$('#gmt_id').attr('disabled','true');
        $('#gmt_id').after('<div class="loading-select left"><img src="{{ asset("images/loader.gif")}}" /></div>');
        if($(this).val() !== ''){
        	checkResearvation();
        }
        $.ajax({
            url: "{{ url('merch/style/sample_garments') }}",
            type: 'get',
            dateType: 'JSON',
            data: {
                prd_id: $(this).val()
            },
            success: function(data) {
            	$('.loading-select').remove();
                 $('#gmt_id').removeAttr('disabled');
                $('#gmt_id').html(data.gmlist);
            },
            error: function() {
                $.notify('Something Wrong, Please try again!', 'error')
            }
        });
    });
</script>
@endpush
@endsection