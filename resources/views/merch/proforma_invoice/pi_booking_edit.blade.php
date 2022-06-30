@extends('merch.layout')
@section('title', 'PI Edit')
@section('main-content')
@push('css')
<style type="text/css">
td.vertical-align-center,th.vertical-align-center{
    padding: 1px 1px!important;
    font-size: 10px!important;
    text-align: center;
}
td input[type=text], input[type=number], .text-custom-style {
    color: #000;
    font-weight: bold;
    text-align: center;
        cursor: default;
}
select.input-sm {
    border-radius: 0;
    font-weight: 400;
    margin:0 !important;
    height: 25px!important;
}
input.ship-date {
    border-radius: 0;
    font-weight: 400 !important;
    margin:0 !important;
    height: 25px!important;
    border: 1px solid #d1d1d1 !important;
}
.ship-date{width: 120px!important;}
input[type=number]{border:1px solid #d1d1d1;}
.sum-tfoot{
	text-align: center;
}
.sum-tfoot td{
	font-size: 12px!important;
	font-weight: bold;
}
</style>
@endpush

<div class="main-content">
    <div class="main-content-inner">
        <div class="breadcrumbs ace-save-state" id="breadcrumbs">
            <ul class="breadcrumb">
                <li>
                    <i class="ace-icon fa fa-home home-icon"></i>
                    <a href="#"> Proforma Invoice Edit</a>
                </li>
            </ul><!-- /.breadcrumb -->
        </div>

        <div class="page-content">
            <!-- Display Erro/Success Message -->
            @include('inc/message')

            <form class="form-horizontal" role="form" method="post" action="{{ url('merch/proforma_invoice/update') }}" enctype="multipart/form-data">
                {{ csrf_field() }}
                <input type="hidden" name="pi_id" value={{$pi_id}}>
                <!-- 1st ROW -->
                <div class="row">

					<div class="col-sm-4">
						<div class="panel panel-info">
							<div class="panel-heading page-headline-bar"><h5> Proforma Invoice</h5></div>
							  <div class="panel-body" style="padding-bottom: 20px; padding-top: 20px;">

								<div class="form-group has-float-label select-search-group  has-required">
								   {{ Form::select("unit_id", $unitList, $piMaster->unit_id, ['class'=>'col-xs-12 form-control disabled-input', 'id'=>'unit_id', 'placeholder'=>'Select Unit','disabled' => 'disabled']) }}
									<label for="unit_name">Unit</label>
							   </div>

							{{-- <div class="form-group has-float-label select-search-group  has-required">
								  {{ Form::select("mr_buyer_b_id", $buyerOrderList, null, ['class'=>'col-xs-12 form-control disabled-input', 'id'=>'buyer_id', 'placeholder'=>'Select Buyer']) }}
									<label for="buyer_name">Buyer</label>
							</div> --}}

							<div class="form-group has-float-label select-search-group  has-required">
								{{ Form::select("mr_buyer_b_id", $buyerList, $piMaster->mr_buyer_b_id, ['class'=>'col-xs-12 form-control disabled-input', 'id'=>'buyer_id', 'placeholder'=>'Select Buyer','disabled' => 'disabled']) }}
								<label for="buyer_id">Buyer</label>
							</div>

							   {{--  <div class="form-group has-float-label select-search-group  has-required">
								   {{ Form::select("mr_supplier_sup_id", $supplierList, null, ['class'=>'col-xs-12 form-control disabled-input', 'id'=>'mr_supplier_sup_id', 'placeholder'=>'Select Supplier']) }}
									<label for="supplier_list">Supplier</label>
								</div> --}}
							<div class="form-group has-float-label has-required select-search-group">
								{{ Form::select("mr_supplier_sup_id", $supplierList, $piMaster->mr_supplier_sup_id, ['class'=>'col-xs-12 form-control disabled-input', 'id'=>'mr_supplier_sup_id', 'placeholder'=>'Select Supplier','disabled' => 'disabled']) }}
							<label for="mr_supplier_sup_id">Supplier</label>
							</div>

								<div class="form-group has-float-label has-required">
									<input type="text" id="pi_no" name="pi_no" placeholder="PI No" value="{{$piMaster->pi_no}}" class="form-control col-xs-12" data-validation="required length custom" data-validation-length="1-20" readonly="readonly" />
									<label for="pi_no">PI No</label>
								</div>

								<div class="form-group has-float-label has-required">
									<input type="date" class="pi_date datepicker form-control" id="pi_date"
										   name="pi_date" placeholder="Y-m-d" required="required"
										   value="{{$piMaster->pi_date}}" autocomplete="off"/>

									<label for="pi_date">PI Date</label>
								</div>

								<div class="form-group has-float-label select-search-group  has-required">
									<select name="pi_category" id="pi_category" class="form-control col-xs-12"  data-validation="required">
										<option value="Foreign" @if($piMaster->pi_category=='Foreign') selected="selected"  @endif >Foreign</option>
										<option
										value="Local" @if($piMaster->pi_category=='Local') selected="selected"  @endif>Local</option>
									</select>
									<label for="pi_category">PI Category</label>
								</div>


								{{-- <div class="form-group has-float-label has-required">
									<input type="date" class="report_date datepicker form-control" id="pi_last_date"
										   name="pi_last_date" placeholder="Y-m-d" required="required"
										   value="{{ date('Y-m-d') }}" autocomplete="off"/>
									<label for="pi_last_date">PI Last Date</label>
								</div> --}}


								<div class="form-group has-float-label has-required">
									<div>
										<select name="ship_mode" id="ship_mode" class="form-control col-xs-12" data-validation="required">
	                                        <option value="Sea" @if($piMaster->ship_mode=='Sea') selected="selected"  @endif>Sea</option>
	                                        <option value="Air" @if($piMaster->ship_mode=='Air') selected="selected"  @endif>Air</option>
	                                        <option value="Road" @if($piMaster->ship_mode=='Road') selected="selected"  @endif>Road</option>
	                                    </select>
									</div>
									<label for="ship_mode">Ship mode</label>
								</div>

								<div class="form-group has-float-label has-required">
                                        <div>
                                            <select name="pi_status" id="pi_status" class="form-control col-xs-12" data-validation="required">
												<option value="Active" @if($piMaster->pi_status=='Active') selected="selected"  @endif>Active</option>
												<option value="Inactive" @if($piMaster->pi_status=='Inactive') selected="selected"  @endif>Inactive</option>
											</select>
                                            <label for="pi_status">PI Status</label>
                                        </div>
                                    </div>
									{{-- <div class="form-group file-zone ">

										<label> Pi Upload </label>
										<input type="file" name="upload_pi[]" multiple="multiple" id="upload_pi" data-validation="mime size"
											data-validation-allowing="docx, doc, pdf, jpg, png, jpeg"
											data-validation-max-size="1M"
											data-validation-error-msg-size="You can not upload file larger than 1MB"
											data-validation-error-msg-mime="You can only upload docx, doc, pdf, jpeg, jpg or png type file">
										<span id="upload_error" class="red"
											style="display: none; font-size: 14px;">You
											can only upload <strong>docx, doc, pdf, jpeg, jpg or png</strong> type file(
											<1 MB).</span>
	
									</div> --}}


							</div>
						</div>
						<div class="panel panel-info">
							<div class="panel-body"
								 style="min-height: 60px;overflow-y: auto;">
								 <div class="form-group file-zone ">

									<label> Pi Upload </label>
									<input type="file" name="upload_pi[]" multiple="multiple" id="upload_pi" data-validation="mime size"
										data-validation-allowing="docx, doc, pdf, jpg, png, jpeg"
										data-validation-max-size="1M"
										data-validation-error-msg-size="You can not upload file larger than 1MB"
										data-validation-error-msg-mime="You can only upload docx, doc, pdf, jpeg, jpg or png type file">
									<span id="upload_error" class="red"
										style="display: none; font-size: 14px;">You
										can only upload <strong>docx, doc, pdf, jpeg, jpg or png</strong> type file(
										<1 MB).</span>

								</div>
								<table class="table table-borderless " style="margin-bottom:0 !important;">
									
									<tbody>
										<tr>
											@foreach ($fileName as $key => $fName)
											@php
												$ext = $fName['extension'];
												switch ($ext) {
													case 'pdf':
													$fileClass = 'fa fa-file-pdf-o text-danger fa-2x';
														break;
														case 'xlsx':
													$fileClass =  'fa fa-file-excel-o text-success fa-2x';
														break;
														case 'csv':
													$fileClass =  'fa fa-file-excel-o text-success fa-2x';
														break;
														
													default:
													$fileClass =  'fa fa-file-image-o fa-2x';
													}
											@endphp
											
											<td class="">
												<a href="{{ asset($fName['url']) }}" target="blank" data-toggle="tooltip" data-placement="bottom" title="" data-original-title="{{$fName['name']}}">
													<i class="{{$fileClass}}"></i>
												</a>
												<a style="vertical-align:17px !important; border:1px solid red; border-radius:25px !important; background: red !important; color:#fff !important" type="button" onclick="deleteFile({{$fName['id']}})"  class="fa fa-times">
												</a>
											</td>
											  
											@endforeach
										</tr>
										
									</tbody>
									
									
								  </table>
							</div>
						</div>
					</div>

                    <div class="col-sm-8">
						<div class="panel panel-info">
							<div class="panel-heading page-headline-bar"><h5> Booking List</h5></div>
							{{-- <div class="panel-body"
								 style="padding-bottom: 10px; padding-top: 20px;height: 370px;overflow-y: auto;"> --}}
							<div class="panel-body"
								 style="padding-bottom: 10px; padding-top: 20px;height: 560px;overflow-y: auto;">
								{{-- Orders --}}
								<table class="table table-bordered table-striped" id="">
									<thead>
									<tr>
										<th>Booking Reference</th>
										<th>Supplier/Items</th>
										<th>Total Booking Qty</th>
										<th>Remaining Booking Qty</th>
										<th>Delivery Date</th>

									</tr>
									</thead>
									<tbody id="order">
										@foreach($piDetails as $booking)
											<tr>
												<td>{{ $booking->booking_id }}</td>
												<td>{{ $booking->sup_name }} ( {{ $booking->item_name }})</td>
												<td class="bg-primary" style="text-align: center; color: black;"> <b>{{ $booking->total_booked??0 }}</b></td>
												<td class="bg-success" style="text-align: center; color: black;"><b>{{ $booking->req_qty - $booking->pi_qty }}</b></td>
												<td>{{ $booking->delivery_date }}</td>
											</tr>
										@endforeach
									</tbody>
								</table>
							</div>
						</div>
						{{-- <div class="panel panel-info">
							<div class="panel-body"
								 style="min-height: 60px;overflow-y: auto;">
								<table class="table table-borderless " style="margin-top:10px !important;">
									
									<tbody>
										<tr>
											@foreach ($fileName as $key => $fName)
											@php
												$ext = explode(".",$fName);
												$ext = end($ext);
												switch ($ext) {
													case 'pdf':
													$fileClass = 'fa fa-file-pdf-o text-danger fa-2x';
														break;
														case 'xlsx':
													$fileClass =  'fa fa-file-excel-o text-success fa-2x';
														break;
														case 'csv':
													$fileClass =  'fa fa-file-excel-o text-success fa-2x';
														break;
														
													default:
													$fileClass =  'fa fa-file-image-o fa-2x';
													}
											@endphp
											
											<td class="" data-toggle="tooltip" data-placement="top" title="" data-original-title="{{$fName}}"><i class="{{$fileClass}}"></i><a style="vertical-align:17px !important; border:1px solid red; border-radius:25px !important; background: red !important; color:#fff !important" type="button" onclick="deleteFile({{$key}})"  class="fa fa-times"></a></td>
											  
											@endforeach
										</tr>
										
									</tbody>
									
									
								  </table>
							</div>
						</div> --}}
					</div>
					
                </div>

                <div class="panel panel-info" id="aaa">
	                <div class="panel-heading page-headline-bar"><h5> BOM'S</h5> </div>
	                <div class="panel-body" style="padding-bottom: 20px; padding-top: 20px;">
		                <!-- 2nd ROW -->
		                <div class="row">
		                    <!-- ORDERS -->
		                    <div class="col-sm-12 table-responsive">
		                        <table class="table table-bordered table-striped" id="boms_table" >

		                            <thead>
		                                <tr>
											<th class="vertical-align-center">Booking Reference</th>
											<th class="vertical-align-center">Main Category</th>
											<th class="vertical-align-center">Item</th>
											<th class="vertical-align-center">Article</th>
											<th class="vertical-align-center">Supplier</th>
											<th class="vertical-align-center">Consumption <br>
											& Extra (%)</th>
											<th class="vertical-align-center">Uom</th>
											<th class="vertical-align-center">Unit Price</th>

											<th class="vertical-align-center">Color</th>
											<th class="vertical-align-center">Size</th>
		                                    <th class="vertical-align-center">Currency</th>
		                                    <th class="vertical-align-center">Booking Qty</th>
		                                    <th class="vertical-align-center">PI Qty</th>
		                                    <th class="vertical-align-center">PI Unit Price</th>
		                                    <th class="vertical-align-center">PI Value</th>
										</tr>
		                            </thead>
		                            {{-- fabric category --}}
		                            <tbody id="">
		                            	@foreach ($piDetails as $pi)
                                            <tr class="tr_pi_id_{{$pi->id}}">
                                                <td class="vertical-align-center">{{ $pi->booking_id??'' }}</td>
                                                <td class="vertical-align-center">{{ $pi->mcat_name??'' }}</td>
                                                <td class="vertical-align-center">{{ $pi->item_name??'' }}</td>
                                                <td class="vertical-align-center">{{ $pi->art_name??'' }}</td>
                                                <td class="vertical-align-center">{{ $pi->sup_name??'' }}</td>
                                                <td class="vertical-align-center">{{ $pi->consumption??'' }}</td>
                                                <td class="vertical-align-center">{{ $pi->uom??'' }}</td>
                                                <td class="vertical-align-center">{{ $pi->booking_unit_price??'' }}</td>

                                                <td class="vertical-align-center">{{ $pi->clr_name??'' }}</td>
                                                <td class="vertical-align-center">{{ $pi->size??'' }}</td>
                                                <td class="vertical-align-center">{{ $pi->currency??'' }}</td>
                                                <td class=" changesNoBook vertical-align-center
                                                    @if($pi->mcat_name == 'Fabric')
                                                        fab_booking_qty
                                                    @elseif ($pi->mcat_name == 'Sewing Accessories')
                                                    sw_booking_qty
                                                    @elseif ($pi->mcat_name == 'Finishing Accessories')
                                                    fin_booking_qty
                                                    @endif
                                                    " id="bookingQty_{{$pi->id}}">{{ $pi->booking_qty??'' }}</td>
                                                {{-- <td class="changesNoBook
                                                    @if($pi->mcat_name == 'Fabric')
                                                        fab_pi_qty
                                                    @elseif ($pi->mcat_name == 'Sewing Accessories')
                                                        sw_pi_qty
                                                    @elseif ($pi->mcat_name == 'Finishing Accessories')
                                                        fin_pi_qty
                                                    @endif
                                                    ">{{ $pi->pi_qty??'' }}</td> --}}
													<td class="vertical-align-center">
														<input type="text" name="piQty[]" class="form-control changesNoBook
														@if($pi->mcat_name == 'Fabric')
                                                        fab_pi_qty
                                                    @elseif ($pi->mcat_name == 'Sewing Accessories')
                                                        sw_pi_qty
                                                    @elseif ($pi->mcat_name == 'Finishing Accessories')
                                                        fin_pi_qty
                                                    @endif"  style="background:#FFFFFF;" onkeypress="return IsNumeric(event);" class="form-control" data-id = "{{ $pi->id }}"  id="piQty_{{$pi->id}}" value="{{ $pi->pi_qty??'' }}">
													</td>
                                                {{-- <td class="changesNoBook
                                                    @if($pi->mcat_name == 'Fabric')
                                                        fab_pi_value
                                                    @elseif ($pi->mcat_name == 'Sewing Accessories')
                                                        sw_pi_value
                                                    @elseif ($pi->mcat_name == 'Finishing Accessories')
                                                        fin_pi_value
                                                    @endif
                                                    ">{{ $pi->pi_unit_price??'' }}</td> --}}
													<td class="vertical-align-center">
														<input type="text" name="piUnitPrice[]" class="form-control changesNoBook bookunitprice
														@if($pi->mcat_name == 'Fabric')
                                                        fab_pi_value
                                                    @elseif ($pi->mcat_name == 'Sewing Accessories')
                                                        sw_pi_value
                                                    @elseif ($pi->mcat_name == 'Finishing Accessories')
                                                        fin_pi_value
                                                    @endif"  style="background:#FFFFFF;" onkeypress="return IsNumeric(event);" class="form-control" data-id = "{{ $pi->id }}"  id="piUnitPrice_{{$pi->id}}" value="{{ $pi->pi_unit_price??'' }}" onclick="this.select()">
													</td>
													<td  class="vertical-align-center changesNoBook
													@if($pi->mcat_name == 'Fabric')
                                                        fab_pi_value
                                                    @elseif ($pi->mcat_name == 'Sewing Accessories')
                                                        sw_pi_value
                                                    @elseif ($pi->mcat_name == 'Finishing Accessories')
                                                        fin_pi_value
                                                    @endif" id="piValue_{{$pi->id}}">{{ $pi->pi_value??'' }}</td>
													<input type="hidden" id="pi-value-input_{{$pi->id}}" name="pi_value[]" value="{{ $pi->pi_value }}">
													<input type="hidden" name="id[]" value="{{$pi->id}}">

                                            </tr>
                                        @endforeach
		                            </tbody>
		                            <tfoot class="sum-tfoot" style="text-align: right;">
		                            	<tr class="tr_visible">
			                               <td colspan="11" style="text-align: right;">Total Fabric</td>
			                               <td id="fab_total_booking_qty">0</td>
			                               <td id="fab_total_pi_qty">0</td>
										   <td></td>
			                               <td id="fab_total_pi_value">0</td>

			                            </tr>
		                            	<tr class="tr_visible" style="text-align: right;">
			                               <td colspan="11" style="text-align: right;">Total Sewing Accessories</td>
			                               <td id="sw_total_booking_qty">0</td>
			                               <td id="sw_total_pi_qty">0</td>
										   <td></td>
			                               <td id="sw_total_pi_value">0</td>

			                            </tr>
		                            	<tr class="tr_visible" style="text-align: right;">
			                               <td colspan="11" style="text-align: right;">Total Finishing Accessories</td>
			                               <td id="fin_total_booking_qty">0</td>
			                               <td id="fin_total_pi_qty">0</td>
										   <td></td>
			                               <td id="fin_total_pi_value">0</td>

			                            </tr>

			                            <tr class="tr_visible" style="text-align: right;">
			                               <td colspan="11" style="text-align: right;">Grand Total</td>
			                               <td id="grand_total_booking_qty">0</td>
			                               <td id="grand_total_pi_qty">0</td>
										   <td>
												<input type="hidden" id="total-pi-qty" name="total_pi_qty" value="0">
												<input type="hidden" id="total-pi-value" name="total-pi-value" value="0">
											</td>
			                               <td id="grand_total_pi_value">0 </td>

			                            </tr>
		                            </tfoot>
		                        </table>
		                    </div>
							<div class="col-sm-offset-3 col-sm-9" id="">
		                    <br>
			                    <!-- SUBMIT -->
			                    <button class="btn btn-success" type="submit">Update</button>
		                    </div>
		                </div>
		            </div>
		        </div>
            </form>

        </div><!-- /.page-content -->
    </div>
</div>

@push('js')
<script type="text/javascript">
	$( document ).ready(function() {
		calculateSubTotal();
		calculateBom();
});



	function deleteFile(id) {
		if (confirm("Are you sure you want to delete?")) {
			var id = id;
			$.ajax({
					url: '{{url("merch/proforma_invoice/deleteFile/")}}/'+id,
					type: 'get',
					success: function(response)
					{
						
						if(response.type === 'success'){
							$.notify(response.message, response.type);
							window.location.reload();
						}else{
							$.notify(response.message, response.type);
							console.log(response);
						}
					},
					error: function(reject)
					{
					console.log(reject);
					}
				});

		}
		return false;
	}

	function calculateSubTotal() {

	var fab_total_booking_qty = 0;
	var sw_total_booking_qty = 0;
	var fin_total_booking_qty = 0;


	var fab_pi_qty = 0;
	var sw_pi_qty  = 0;
	var fin_pi_qty = 0;

	var fab_pi_unit_price = 0;
	var sw_pi_unit_price = 0;
	var fin_pi_unit_price = 0;

	var fab_pi_value = 0;
	var sw_pi_value = 0;
	var fin_pi_value = 0;

	// grand total
	var grand_total_booking_qty = 0;
	var grand_total_pi_qty = 0;
	var grand_total_pi_value = 0;

	//fabric booking total quantity
	$(".fab_booking_qty").each(function (i, v) {
		let thisValue = (isNaN($(this).text()) || $(this).text() == '')?'0':$(this).text();
		// console.log(thisValue);
		fab_total_booking_qty = isNaN(fab_total_booking_qty)?'0':parseFloat(parseFloat(fab_total_booking_qty) + parseFloat(thisValue)).toFixed(2);
	});

	//sewing booking total quantity
	$(".sw_booking_qty").each(function (i, v) {
		let thisValue = (isNaN($(this).text()) || $(this).text() == '')?'0':$(this).text();
		sw_total_booking_qty = isNaN(sw_total_booking_qty)? '0':parseFloat(parseFloat(sw_total_booking_qty) + parseFloat(thisValue)).toFixed(2);
	});

	//finishing booking total quantity
	$(".fin_booking_qty").each(function (i, v) {
		let thisValue = (isNaN($(this).text()) || $(this).text() == '')?'0':$(this).text();
		fin_total_booking_qty = isNaN(fin_total_booking_qty)? '0': parseFloat(parseFloat(fin_total_booking_qty) + parseFloat(thisValue)).toFixed(4);
	});

	//fabric PI total quantity

	$(".fab_pi_qty").each(function (i, v) {
		let thisValue = (isNaN($(this).val()) || $(this).val() == '')?'0':$(this).val();
		fab_pi_qty = isNaN(fab_pi_qty)? '0' :parseFloat(parseFloat(fab_pi_qty) + parseFloat(thisValue)).toFixed(2);
		// var checkIfNan = isNaN(fab_pi_unit_price);
		// console.log(fab_pi_unit_price);
	});

	// $(".fab_pi_unit_price").each(function (i, v) {
	//     let thisValue = (isNaN($(this).val()) || $(this).val() == '')?'0':$(this).val();
	//     fab_pi_unit_price = isNaN(fab_pi_unit_price)? '0' :parseFloat(parseFloat(fab_pi_unit_price) + parseFloat(thisValue)).toFixed(2);
	//     // var checkIfNan = isNaN(fab_pi_unit_price);
	//     // console.log(fab_pi_unit_price);
	// });




	//sewing PI total quantity
	$(".sw_pi_qty").each(function (i, v) {
		let thisValue = (isNaN($(this).val()) || $(this).val() == '')?'0':$(this).val();
		sw_pi_qty = isNaN(sw_pi_qty)? '0': parseFloat(parseFloat(sw_pi_qty) + parseFloat(thisValue)).toFixed(2);
	});

	// $(".sw_pi_unit_price").each(function (i, v) {
	//     let thisValue = (isNaN($(this).val()) || $(this).val() == '')?'0':$(this).val();
	//     sw_pi_unit_price = isNaN(sw_pi_unit_price)? '0': parseFloat(parseFloat(sw_pi_unit_price) + parseFloat(thisValue)).toFixed(2);
	// });

	//finishing PI total quantity
	$(".fin_pi_qty").each(function (i, v) {
		let thisValue = (isNaN($(this).val()) || $(this).val() == '')?'0':$(this).val();
		fin_pi_unit_price = isNaN(fin_pi_qty)? '0': parseFloat(parseFloat(fin_pi_qty) + parseFloat(thisValue)).toFixed(4);
	});

	// $(".fin_pi_unit_price").each(function (i, v) {
	//     let thisValue = (isNaN($(this).val()) || $(this).val() == '')?'0':$(this).val();
	//     fin_pi_unit_price = isNaN(fin_pi_unit_price)? '0': parseFloat(parseFloat(fin_pi_unit_price) + parseFloat(thisValue)).toFixed(4);
	// });

	//fabric PI total value
	$(".fab_pi_value").each(function (i, v) {
		let thisValue = (isNaN($(this).text()) || $(this).text() == '')?'0':$(this).text();
		fab_pi_value = isNaN(fab_pi_value)? '0' :parseFloat(parseFloat(fab_pi_value) + parseFloat(thisValue)).toFixed(2);

	});

	//sewing PI total value
	$(".sw_pi_value").each(function (i, v) {
		let thisValue = (isNaN($(this).text()) || $(this).text() == '')?'0':$(this).text();
		sw_pi_value = isNaN(sw_pi_value)? '0': parseFloat(parseFloat(sw_pi_value) + parseFloat(thisValue)).toFixed(2);
	});

	//finishing PI total value
	$(".fin_pi_value").each(function (i, v) {
		let thisValue = (isNaN($(this).text()) || $(this).text() == '')?'0':$(this).text();
		fin_pi_value = isNaN(fin_pi_value)? '0': parseFloat(parseFloat(fin_pi_value) + parseFloat(thisValue)).toFixed(4);
	});

	//grand
	grand_total_booking_qty = parseFloat(parseFloat(fab_total_booking_qty) + parseFloat(sw_total_booking_qty) + parseFloat(fin_total_booking_qty)).toFixed(2);
	grand_total_pi_qty = parseFloat(parseFloat(fab_pi_qty) + parseFloat(sw_pi_qty) + parseFloat(fin_pi_qty)).toFixed(2);
	// grand_total_pi_qty = parseFloat(parseFloat(fab_pi_unit_price) + parseFloat(sw_pi_unit_price) + parseFloat(fin_pi_unit_price)).toFixed(2);
	grand_total_pi_value = parseFloat(parseFloat(fab_pi_value) + parseFloat(sw_pi_value) + parseFloat(fin_pi_value)).toFixed(4);

	$("#grand_total_booking_qty").text(grand_total_booking_qty);
	$("#grand_total_pi_qty").text(grand_total_pi_qty);
	$("#grand_total_pi_value").text(grand_total_pi_value);

	//sub
	$("#fab_total_booking_qty").text(fab_total_booking_qty);
	$("#sw_total_booking_qty").text(sw_total_booking_qty);
	$("#fin_total_booking_qty").text(fin_total_booking_qty);

	$("#fab_total_pi_qty").text(fab_pi_qty);
	$("#sw_total_pi_qty").text(sw_pi_qty);
	$("#fin_total_pi_qty").text(fin_pi_qty);

	// $("#fab_total_pi_qty").text(fab_pi_unit_price);
	// $("#sw_total_pi_qty").text(sw_pi_unit_price);
	// $("#fin_total_pi_qty").text(fin_pi_unit_price);

	$("#fab_total_pi_value").text(fab_pi_value);
	$("#sw_total_pi_value").text(sw_pi_value);
	$("#fin_total_pi_value").text(fin_pi_value);

	$("#total-pi-qty").val(grand_total_pi_qty);
	$("#total-pi-value").val(grand_total_pi_value);
	}



//for on key up  event
// $("body").on("keyup", ".sw_pi_qty,.fin_pi_qty,.fab_pi_qty", function(){
//     var x=parseFloat($(this).data('cost'));
//     var y= parseFloat($(this).val());
//     var z= parseFloat((parseFloat(x)*parseFloat(y)).toFixed(6));
//     $(this).parent().next().children().val(z);
//     calculateSubTotal();
// });

// $("body").on("keyup", ".new-price", function(){
// 	    var target = $(this).data('target');
// 	    var value = parseFloat($(this).val());
// 	    if(isNaN(value)){
// 	    	value = 0;
// 	    }
// 	    $('.'+target).each(function(i) {
// 	    	$(this).data('cost',value);
// 	    	var qty = parseFloat($(this).val());
// 	    	var cost = parseFloat($(this).data('cost'));
// 	    	var pivalue = parseFloat((cost*qty).toFixed(6));
// 	    	$(this).parent().next().children().val(pivalue);
// 		});
// 	    calculateSubTotal();
// });

//for on mouse wheel event
/*$(".sw_pi_qty,.fin_pi_qty,.fab_pi_qty").on('mousewheel', function() {
	var x=parseFloat($(this).data('cost'));
    var y= parseFloat($(this).val());
    var z= parseFloat(parseFloat(x)*parseFloat(y));
    $(this).parent().next().children().val(z);
    calculateSubTotal();
});
*/


// $('#booking_id').on('change', function() {
// 	if($(this).val()){
// 		var poBookingId = $(this).val();
// 		$.ajax({
// 			url: '<?= url('merch/order_po_booking/getPoOrderInfo'); ?>',
// 			type: 'get',
// 			data: {
// 				po_booking_id: poBookingId
// 			},
// 			success: function(res){
// 				console.log(res);
// 			},
// 			error: function() {
// 				console.log('error occured.');
// 			}
// 		});
// 	}
// });

function calculateBom(){
	$(document).on('change keyup blur', '.changesNoBook', function(event) {
            var id = $(this).data('id');
            var bookingQtyId = "#bookingQty_"+id;
            var piUnitpriceId = "#piUnitPrice_"+id;
            var piQtyID = "#piQty_"+id;
            var piValueId = "#piValue_"+id;
            var piValueInputId = "#pi-value-input_"+id;
            var bookingQty = parseFloat($(bookingQtyId).text());
            var piQty = parseFloat($(piQtyID).val());
            // console.log(piQty);
            var piUnitprice = $(piUnitpriceId).val();
            if (isNaN(piQty) || isNaN(piUnitprice)) {

                bookingQty = 0;
                piUnitprice = 0;
                }
            var piValue = parseFloat(parseFloat(piQty)*parseFloat(piUnitprice)).toFixed(2);
            $(piValueId).html(piValue);
            $(piValueInputId).val(piValue);


            calculateSubTotal();



        });
}


</script>
@endpush
@endsection
