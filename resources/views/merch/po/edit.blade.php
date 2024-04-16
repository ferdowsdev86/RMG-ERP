@extends('merch.layout')
@section('title', 'Order PO Edit')
@section('main-content')
@push('css')
<style>
   .panel-heading {
	    border-top: 1px solid rgb(195 225 228);
	}
	.select2 {
	    width: 100% !important;
	}
	.size-qty{
		position: relative;
	}
	.preview-po{
		width: 14%;
    	margin: 0 auto;
	}
	.preview-small {
	    width: 20% !important;
	}


   .dropdown-menu{
       min-width: 60px !important;
   }

   .dropdown-toggle::after {
       display: none;
       content: "none";
   }

   .dropdown-menu.show {
       margin-left: -25px;
   }

   .la-clipboard-list {
       color: #fda363;
   }
   .la-file-invoice-dollar {
       color: #0ed3fe;
   }

   .la-cog{
       font-weight:900 ;
       font-size: 20px !important;
   }

   .la-trash{
       color: red !important;
       font-size: 18px !important;
   }
   .form-group.rfid label {
		top: -5px;
		left: 10px;
		background: white;
	}
	.rfid span.select2-container {
		top: 0;
		left: 0;
	}
	.font-12 {
		font-size: 12px;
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
              <li class="active">PO Edit</li>
              <li class="top-nav-btn">
                <a class="btn btn-sm btn-success text-white" href="{{ url('merch/po/create') }}"><i class="las la-plus"></i> Create PO</a>
                <a class="btn btn-sm btn-primary text-white" href="{{ url('merch/po') }}"><i class="las la-list"></i> PO List</a>
              </li>
          </ul><!-- /.breadcrumb -->

      </div>

    <div class="page-content">
        <div class="panel panel-success">
            <div class="panel-body pb-2">
            	<div class="row">
		            <div class="offset-sm-2 col-sm-8">
		              <form role="form" method="get" action="{{ url('merch/po-order')}}" class="attendanceReport" id="attendanceReportEmp">
		                <div class="panel" style="margin-bottom: 0;">

		                    <div class="panel-body" style="padding-bottom: 5px;">
		                        <div class="row">
		                            <div class="col-8">
		                                <div class="form-group has-float-label has-required select-search-group">
		                                	@if(isset($order) && $order != null)
		                                	{{ Form::select('order_id', [$order->order_id => $order->order_code.' - '.$order->style->stl_no], $order->order_id, ['placeholder'=>'Select Internal Order No/Style No', 'id'=>'order_id', 'class'=> 'mbm-order-no no-select ','style', 'required'=>'required']) }}
		                                	@else
		                                    {{ Form::select('order_id', [Request::get('order_id') => Request::get('order_id')], Request::get('order_id'), ['placeholder'=>'Select Internal Order No/Style No', 'id'=>'order_id', 'class'=> 'mbm-order-no no-select ','style', 'required'=>'required']) }}
		                                    @endif
		                                    <label  for="order_id"> Internal Order No/Style No </label>
		                                </div>
		                            </div>

		                            <div class="col-4">
		                                <button type="submit" class="btn btn-primary btn-sm activityReportBtn"><i class="fa fa-search"></i> Search</button>

		                            </div>
		                        </div>
		                    </div>
		                </div>
		            </form>
		          </div>
		      	</div>
		      	@if(isset($order) && $order != null)
		      	@php
			    	$getColor = material_color_by_id();
			    	$getColor = collect($getColor)->pluck('clr_name', 'clr_id');
			    	$getCountry = country_by_id();
			    	$getCountry = collect($getCountry)->pluck('cnt_name', 'cnt_id');
			    	$getBuyer = buyer_by_id();
			    	$getPort = port_by_id();
			    @endphp
                @include('merch.common.order_info')
                @endif
            </div>
        </div>
        @if(isset($order) && $order != null)
        <div class="">
        	<div class="panel panel-success">
        		<form class="form-horizontal" role="form" id="poForm">
	        		<div class="panel-heading active" role="tab" id="headingOne">
				        <div class="row">
				        	<div class="col pr-0">
				        		<h5 class="panel-title"> Update PO </h5>
				        	</div>
				        	<div class="col pl-0">
				        		<table class="table m-0">
                                    <tbody>
                                        <tr>
                                            <th align="right" class="no-padding" style="border: 0; font-size:12px;">
                                                Order Qty:
                                                <span style="color: maroon; font-size:12px;" id="odr_qty_view">{{ $order->order_qty }}</span>
                                            </th>
                                            <th align="center" class="no-padding" style="border: 0; font-size:12px;">
                                                Total PO Qty:
                                                <span style="color: maroon; font-size:12px;" id="po_qty_total">{{ $totalPoQty }}</span>
                                            </th>
                                            <th align="center" class="no-padding" style="border: 0; font-size:12px;">
                                            Status:
                                            @if($order->order_qty != $totalPoQty)
	                                            <span style="color: #f64111; font-size:12px;" id="po_qty_total"> PO Incomplete</span>
                                            @else
                                            	<span style="color: #36c271; font-size:12px;" id="po_qty_total"> PO Completed</span>
                                            @endif
	                                            
	                                        </th>
                                        </tr>
                                    </tbody>
                                </table>
				        	</div>
				        	<div class="col">
				        		<a class="btn btn-xs btn-success add-new text-white pull-right" data-type="size breakdown"><i class="las la-list"></i> Size Color Breakdown</a>
				        	</div>

				        </div>
				    </div>
        			<input type="hidden" name="order_id" value="{{ $order->order_id }}">
        			<input type="hidden" id="po_id" value="{{ $po->po_id }}">
        			<input type="hidden" id="total-po-order" value="{{ $totalPoQty }}">
        			<input type="hidden" id="total-order-qty" value="{{ $order->order_qty }}">
    				<input type="hidden" name="_token" value="{{ csrf_token() }}">
		            <div class="panel-body">
		            	<div class="row mb-3">
		            		<div class="col pr-0">
		                		<div class="form-group has-float-label has-required mb-0">
		                			<!-- @if(isset($po->po_plan) && $po->po_plan > 1)
                                	<input type="text" name="po_no" id="po_no" class="form-control " autocomplete="off" onClick="this.select()" value="{{ $po->po_no }}" placeholder="Enter PO Number" readonly>
                                	@else
                                	<input type="text" name="po_no" id="po_no" class="form-control " autocomplete="off" onClick="this.select()" value="{{ $po->po_no }}" placeholder="Enter PO Number" required>
                                	@endif -->
                                	@if(isset($po->po_plan) && $po->po_plan > 1 && !auth()->user()->can('PO Special Edit'))
                                	<input type="text" name="po_no" id="po_no" class="form-control " autocomplete="off" onClick="this.select()" value="{{ $po->po_no }}" placeholder="Enter PO Number" readonly>
                                	@else
                                	<input type="text" name="po_no" id="po_no" class="form-control " autocomplete="off" onClick="this.select()" value="{{ $po->po_no }}" placeholder="Enter PO Number" required>
                                	@endif
                                    <label  for="po_no"> PO Number </label>
                                </div>
		                	</div>
		                	<div class="col pr-0">
		                		<div class="form-group has-float-label has-required select-search-group">
                                	<select name="clr_id" id="color" class="form-control" required>
                                        <option value=""> - Select - </option>
                                        @foreach($getColor as $k => $color)
                                        <option value="{{ $k }}" @if($po->clr_id == $k) selected @endif>{{ $color }}</option>
                                        @endforeach
                                    </select>
                                    <label  for="color"> Color </label>
                                </div>
		                	</div>
		                	<div class="col pr-0">
		                		<div class="form-group has-float-label has-required select-search-group">
                                	<select name="po_delivery_country" id="country" class="form-control" required>
                                        <option value=""> - Select - </option>
                                        @foreach($getCountry as $k => $country)
                                        <option value="{{ $k }}" @if($po->po_delivery_country == $k) selected @endif>{{ $country }}</option>
                                        @endforeach
                                    </select>
                                    <label  for="country"> Country </label>
                                </div>
		                	</div>
		                	<div class="col pr-0">
		                		<div class="form-group has-float-label  select-search-group">
                                	{{-- <select name="port_id" id="port" class="form-control" required>
                                        <option value=""> - Select - </option>
                                    </select> --}}
                                    {{ Form::select('port_id', $getPorts, $po->port_id, ['placeholder'=>'Select Port', 'id'=>'port', 'class'=> 'form-control']) }}
                                    <label  for="port"> Port </label>
                                </div>
		                	</div>
		                	<div class="col pr-0">
		                		<div class="form-group has-float-label mb-0">
                                	<input type="text" data-type="remarks" name="remarks" id="remarks" class="form-control" autocomplete="off" value="{{ $po->remarks }}" placeholder="Enter remarks" >
                                    <label  for="remarks"> Remarks </label>
                                </div>
		                	</div>

		                	{{-- <div class="col pr-0">
		                		<div class="form-group has-float-label has-required mb-0">
                                	<input type="text" name="fob" id="fob" class="form-control " autocomplete="off" onClick="this.select()" value="0" placeholder="Enter FOB" required >
                                    <label  for="fob"> FOB </label>
                                </div>
		                	</div> --}}
		                	<div class="col pr-0">
		                		<div class="form-group has-float-label has-required mb-0">
                                	<input type="date" name="po_ex_fty" id="exfty" class="form-control action-input" value="{{ $po->po_ex_fty??date('Y-m-d')}}" required>
                                    <label  for="exfty"> Ex-fty </label>
                                </div>
		                	</div>
		                	<div class="col">
		                		<div class="form-group has-float-label has-required mb-0">
                                	<input type="text" step="any" min="0" name="po_qty" id="quantity" class="form-control changesNo action-input" autocomplete="off" onkeypress="return IsNumeric(event);" ondrop="return false;" onpaste="return false;" onClick="this.select()" value="{{ $po->po_qty }}" required readonly>
                                    <input type="hidden" id="previous_quantity" value="{{ $po->po_qty }}">
                                    <label  for="quantity">Po Quantity </label>
                                </div>
		                	</div>
		            	</div>
		            	<div class="row mb-3">
                            <div class="col pr-0">
                                <div class="form-group has-float-label has-required mb-0">
                                    <input type="text" name="season_code" id="season_code" class="form-control " autocomplete="off" onClick="this.select()" value="{{ $po->season_code }}" placeholder="Enter Season Code" required>
                                    <label for="season_code"> Season Code </label>
                                </div>
                            </div>
                            
                            <div class="col pr-0">
                                <div class="form-group has-float-label has-required mb-0">
                                    <input type="text" name="ship_mode" id="ship_mode" class="form-control " autocomplete="off" onClick="this.select()" value="{{ $po->ship_mode }}" placeholder="Enter Ship Mode" required>
                                    <label for="ship_mode"> Ship Mode </label>
                                </div>
                            </div>
                            <div class="col pr-0">
                                <div class="form-group has-float-label has-required mb-0">
                                    <input type="text" name="inco_term" id="inco_term" class="form-control " autocomplete="off" onClick="this.select()" value="{{ $po->inco_term }}" placeholder="Enter Inco Term" required>
                                    <label for="inco_term"> Inco Term </label>
                                </div>
                            </div>
                            <div class="col pr-0">
                                <div class="form-group has-float-label has-required mb-0">
                                    <input type="text" name="vendor_code" id="vendor_code" class="form-control " autocomplete="off" onClick="this.select()" value="{{ $po->vendor_code }}" placeholder="Enter Vendor Code" required>
                                    <label for="vendor_code"> Vendor Code </label>
                                </div>
                            </div>
                            <div class="col pr-0">
                                <div class="form-group has-float-label has-required mb-0">
                                    <input type="text" name="selling_fob" id="selling_fob" class="form-control " autocomplete="off" onClick="this.select()" value="{{ $po->selling_fob }}" placeholder="Enter Vendor Code" required>
                                    <label for="selling_fob"> Selling FOB </label>
                                </div>
                            </div>
                            <div class="col pr-0">
                                <div class="form-group has-float-label mb-0 rfid">
                                    <select type="text" name="rfid_requirement" id="rfid_requirement" class="form-control" placeholder="Select RFID Requirement">
										<option disabled>Select</option>
										<option value="Yes" @if($po->rfid_requirement == 'Yes') selected @endif>Yes</option>
										<option value="No" @if($po->rfid_requirement == 'No') selected @endif>No</option>
									</select>									
									<label for="rfid_requirement"> RFID Requirement </label>
                                </div>
                            </div>
                            <div class="col pr-0">
                                <div class="form-group has-float-label mb-0 rfid">
                                    <select type="text" name="hanger_status" id="hanger_status" class="form-control" placeholder="Select Hanger Status">
										<option disabled>Select</option>
										<option value="1" @if($po->hanger_status == '1') selected @endif>Yes</option>
										<option value="0" @if($po->hanger_status == '0') selected @endif>No</option>
									</select>									
									<label for="hanger_status"> Hanger Status </label>
                                </div>
                            </div>
						</div>

                        <div class="modal fade" id="exampleModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true" data-backdrop="static" data-keyboard="false">
                            <div class="modal-dialog" role="document">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h5 class="modal-title" id="exampleModalLabel"> Size</h5>
                                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                            <span aria-hidden="true">&times;</span>
                                        </button>
                                    </div>
                                    <div class="modal-body">

		                <div class='row'>
                            <div class='col-sm-12 table-wrapper-scroll-y table-custom-scrollbar' id="po-list-section">
                                <table class="table table-bordered table-hover table-fixed" id="itemList">

                                	<tbody>
                                		@foreach($poSizeQty as $size)
											<tr>
												<th width="50" style="padding: 10px 20px;">{{ $size->size_name }}</th>
												<td style="padding: 3px;" class="@if($size->qty > 0) highlight @endif">
													<input type="text" step="any" min="0" name="size_group[{{ $size->mr_product_size_id }}]" id="size-{{ $size->mr_product_size_id }}" class="form-control size-qty action-input" autocomplete="off" onkeypress="return IsNumeric(event);" ondrop="return false;" onpaste="return false;" onClick="this.select()" value="{{ $size->qty }}">
												</td>
											</tr>
                                		@endforeach
                                	</tbody>
                                	<tbody id="new-add-size">
                                		
                                	</tbody>
                                </table>
                                <a class="add-new-item btn btn-sm btn-outline-success"><i class="las la-folder-plus"></i>
                                    Add New Size</a>
                                
                            </div>
                        </div>

                                    </div>
                                    <div class="modal-footer">
                                    	<div class="form-group has-float-label mb-0">
											<input type="text" step="any" min="0" name="totalqty" id="totalQty" class="form-control action-input" autocomplete="off" onkeypress="return IsNumeric(event);" ondrop="return false;" onpaste="return false;" onClick="this.select()" value="{{ $totalPoValue??0}}" readonly>
											<label  for="totalQty"> Total Quantity </label>

										</div>
                                        <button type="button" data-dismiss="modal" class="btn btn-primary">Save changes</button>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                        	<div class="col-sm-12">
                        		<div class="row">
                        			<div class="col-sm-2">
                        				<input type="hidden" name="po_plan" value="{{ $po->po_plan }}">
                        				@if(auth()->user()->hasRole("Super Admin") || auth()->user()->can('PO Special Edit'))
                        					<button type="button" class="btn btn-primary btn-sm font-12" data-toggle="modal" data-target="#exampleModal">
												Click To Show Respective Size
											</button>
                        				@elseif($po->sent_commercial != 1)
	                        				@if(isset($po->po_plan) && $po->po_plan > 1)
	                        				<q class="text-red">Size quantity cannot be changed, as {{ $po->error_message }}</q>
	                        				@else
	                        				<button type="button" class="btn btn-primary btn-sm font-12" data-toggle="modal" data-target="#exampleModal">
												Click To Show Respective Size
											</button>
											@endif
										@endif
									</div>
									<div class="col-md-2 pr-0">
										<div class="form-group has-float-label mb-0">

											<input type="text" name="buyer_contract" id="buyer_contract" class="form-control " autocomplete="off" onClick="this.select()" value="{{ $po->buyer_contract }}" placeholder="Enter Buyer Contract">
                                    		<label for="buyer_contract"> Buyer Contract </label>
										</div>
									</div>
									<div class="col-md-3 pr-0">
										<div class="form-group has-float-label mb-0">
											<input type="text" name="country_address" id="country_address" class="form-control " autocomplete="off" onClick="this.select()" value="{{ $po->country_address }}" placeholder="Enter Buyer Contract">
											<label for="country_address"> Country Address </label>
										</div>
									</div>
									<div class="col-md-1 pr-0">
										<div class="form-group has-float-label mb-0">
											<input type="text" name="others" id="others" class="form-control " autocomplete="off" onClick="this.select()" value="{{ $po->others }}" placeholder="Enter Others">
											<label for="others"> Others </label>
										</div>
									</div>
                        			<div class="col-sm-2">
                        				<div class="form-group has-float-label mb-0">
		                                	<input type="file" name="attached_file" id="attached-file" class="">
		                                    <label for="attached-file">File Upload </label>
		                                </div>
                        			</div>
                                    <div class="col-sm-1">
                                        @if(isset($po->files))
                                        @foreach($po->files as $file)
                                            @php
                                                $fileExteEx = explode('.', $file->file);
                                                $fileEx = end($fileExteEx);
                                                if(in_array($fileEx, ['xlsx', 'xls', 'XLSX', 'XLS'])){
                                                    $fileIcon = 'fa-file-excel-o';
                                                }else{
                                                    $fileIcon = 'fa-file-pdf-o';
                                                }
                                            @endphp
                                            <a href='{{ url($file->file) }}' target="_blank"data-toggle="tooltip" data-placement="top" title="" data-original-title="{{ $file->name }} File"  class="btn btn-outline-primary btn-sm capitalize"><i class="fa {{ $fileIcon }}"></i></a> &nbsp; 
                                        @endforeach
                                        @endif
                                    </div>
                        			<div class="col-sm-1">
                        				@if($po->sent_commercial != 1)
                        				<button type="button" class="btn btn-outline-success btn-sm text-center pull-right poBtn" onClick="savePO('manual')"><i class="fa fa-save"></i> Update</button>
                        				&nbsp;
                        				{{-- <button type="button" class="btn btn-outline-primary btn-lg text-center pull-right poBtn mr-3" onClick="previewPO()"><i class="fa fa-eye"></i> Preview</button> --}}
                        				@endif
                        			</div>
                        		</div>

                            </div>
                        </div>

		            </div>
		        </form>

        	</div>
			
            @include('merch.common.order_po_list')
        </div>
    	@include('merch.common.right-modal')
    </div><!-- /.page-content -->
    @endif
  </div>
</div>
@push('js')
<script type="text/javascript">
	@if(isset($order) && $order != null)
	var sizeQty = @json($sizeValue);

	@endif
	$(document).on('click', '.add-new', function() {
	    type = $(this).data('type');
	    $(".preview-small").addClass('right-modal-width');
	    $('#right_modal_item').modal('show');
	    $('#modal-title-right').html(' '+type);
	    $("#content-result").html(loaderContent);
	    var url = '';
	    if(type === 'size breakdown'){
	      url = '/merch/po-size-breakdown';
	    }
	    $.ajax({
	        type: "GET",
	        url: "{{ url('/')}}"+url,
	        data:{
	        	order_id: $("#order_id").val()
	        },
	        success: function(response)
	        {
	        	// console.log(response);
	          if(response !== 'error'){
	            $('#content-result').html(response);

	          }else{
	            $('#content-result').html('<h4 class="text-center">Something wrong, please close and try again!</h4>');
	          }
	        },
	        error: function (reject) {
	          console.log(reject);
	        }
	    });

	});

	function savePO(savetype) {
	  if(savetype =='manual' ) $(".app-loader").show();
	  var curStep = $("#poForm"),
	    curInputs = curStep.find("input[type='text'],input[type='hidden'],input[type='number'],input[type='date'],input[type='checkbox'],input[type='radio'],textarea,select"),
	    isValid = true;
	  $(".form-group").removeClass("has-error");
	  for (var i = 0; i < curInputs.length; i++) {
	     if (!curInputs[i].validity.valid) {
	        isValid = false;
	        $(curInputs[i]).closest(".form-group").addClass("has-error");
	     }
	  }
	  // PO qty > 0
	  if(parseInt($("#quantity").val()) < 0){
	  	isValid = false;
	  	$("#quantity").notify("Qty at least 0 or more ", 'error');
	  	$(".app-loader").hide();
	  	return false;
	  }
	  // total quantity check PO quantity
	  var poQuantity = $("#quantity").val(), totalQuantity = $("#totalQty").val();
	  if(totalQuantity > 0 && (parseInt(poQuantity) !== parseInt(totalQuantity))){
  		isValid = false;
	    $("#totalQty").notify("The total Quantity of PO Quantity does not match!", 'error');
        $("#quantity").notify("The total Quantity of\nPO Quantity\n does not match!", 'error');
	  	$(".app-loader").hide();
	  	return false;
	  }

	  // order quantity check total PO quantity
	  var orderPoQty = $("#total-po-order").val(), totalOrderQty = $("#total-order-qty").val();

      var previous_qty = $("#previous_quantity").val();
      var differencePoQTY = previous_qty - totalQuantity;

	 // if(parseInt(totalOrderQty) < (parseInt(totalQuantity) + parseInt(orderPoQty))){
	  // if(parseInt(totalOrderQty) < parseInt(orderPoQty) - (parseInt(differencePoQTY))){
  	// 	isValid = false;
  	// 	var leftQty = parseInt(totalOrderQty) - parseInt(orderPoQty);
	  //   $.notify("There are "+leftQty+" order qty", 'error');
	  // 	$(".app-loader").hide();
	  // 	return false;
	  // }

	  // var form = $("#poForm");
      var form = $("#poForm")[0];
	  if (isValid){
	     $.ajax({
	        type: "POST",
	        url: '/merch/po-manual-update/'+$("#po_id").val(),
	        headers: {
	            'X-CSRF-TOKEN': '{{ csrf_token() }}',
	        },
	        // data: form.serialize(), // serializes the form's elements.
            processData: false,
            contentType: false,
            data: new FormData(form),
	        success: function(response)
	        {
	         	// console.log(response);
        		$.notify(response.message, response.type);
	          	if(response.type === 'success'){
	            	setTimeout(function() {
                       window.location.href=response.url;
                    }, 500);
	          	}
	          	$(".app-loader").hide();
	        },
	        error: function (reject) {
	          $(".app-loader").hide();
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
	      $(".app-loader").hide();
	      $.notify("Some field are required", 'error');
	  }
	};
	$("body").on("keyup blur", ".size-qty", function(){
		var total = 0;
		$(".size-qty").each(function(i, v) {
	        if($(this).val() != '' )total += parseFloat( $(this).val() );
	    });

	    // var sizesid = $(this).attr('id');
	    // if(sizesid !== undefined){
	    // 	sizesid = sizesid.split("-");
	    // 	sizeQty[sizesid[1]] = $(this).val();
	    // }
	    
	    var quantity = $("#quantity").val();
	    var totalQty = 0;

	    $("#totalQty").val(total);

        if(total >= 0){
            $("#quantity").val(total);
        }

	});
	
	@if(isset($order) && $order != null)
	$.ajaxSetup({
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        }
    });
	$('#pdfProcess').submit(function(e) {
		e.preventDefault();
       	let formData = new FormData(this);
       	$(".app-loader").show();
		$.ajax({
          	type:'POST',
         	url: "{{ url('/merch/po-process-text')}}",
           	data: formData,
           	contentType: false,
           	processData: false,
           	success: (response) => {
           		console.log(response)
             	$(".app-loader").hide();
	          	if(response.type !== 'error'){
	          		var totalQty = 0;
		            $.each(response.value, function( index, value ) {
		            	$("#size-"+index).val(value);
		            	$("#size-"+index).parent().addClass('highlight');
		            	sizeQty[index] = value;
					});
					$(".size-qty").each(function(i, v) {
				        if($(this).val() != '' )totalQty += parseFloat( $(this).val() );
				    });
					$("#process-text").val('').focus();
					$("#file").val('');
				    $("#totalQty").val(totalQty);
				    $("#quantity").val(totalQty);
		        }else{
		          	$.notify('Something wrong, please close and try again!', 'error');
	          	}
           },
           error: function(response){
              console.log(response);

           }
       });
	});

	@endif
	function previewPO(){
		$(".right-modal-width").addClass('preview-small');
		$(".preview-small").removeClass('right-modal-width');
		var totalQty = $("#totalQty").val();
		$('#right_modal_item').modal('show');
	    $('#modal-title-right').html('Size Group details');
	    $("#content-result").html(loaderContent);

	    var data = '<table class="table table-bordered table-hover table-fixed preview-po"><thead><tr><th>Size</th><th>Quantity</th></tr></thead><tbody>';

	    $.each(sizeQty, function( index, value ) {
	    	if(value !== '0'){
		    	data += '<tr><td>'+index+'</td><td>'+value+'</td></tr>';
	    	}
		});
	    data += '<tr><td></td><td>'+totalQty+'</td></tr></tbody></table>';
	    setTimeout(function(){
	    	$("#content-result").html(data);
	    }, 500);
	}
	// country
	$(document).on('change', '#country', function(){
	    $('#port').empty().select2({data: [{id: '', text: ' Select Port'}]}).attr('disabled', true);
	    if($(this).val() !== ''){
	    	var countryid = $(this).val();
	        $.ajax({
	            type: "GET",
	            url: "{{ url('/merch/search/ajax-country-port-search') }}",
	            data: {
	                cnt_id: $(this).val()
	            },
	            success: function(response)
	            {
	            	// console.log(response);
	                if(response !== ''){
	                    $('#port').select2({
	                        data: response
	                    }).removeAttr('disabled');
	                }
	            },
	            error: function (reject) {
	              console.log(reject);
	            }
	        });
	    }
	});

	$(document).on('click', '.add-new-item', function(event) {
		event.preventDefault();
		html = '<tr>';
        html += '<th width="150" style="padding: 10px 20px;"><select class="form-control new-select" name="new_size_group[]">@foreach($getSize as $siz) <option value="{{ $siz->id }}">{{ $siz->mr_product_pallete_name}}</option> @endforeach</select></th>';
        html += '<td style="padding: 3px;" class=""><input type="text" step="any" min="0" name="new_size_qty[]" class="form-control size-qty action-input" autocomplete="off" onkeypress="return IsNumeric(event);" ondrop="return false;" onpaste="return false;" onClick="this.select()" value="0"></td>';
        html += '</tr>';
        $("#new-add-size").append(html);
        $('.new-select').select2({
	        dropdownParent: $('#exampleModal')
	    });
	});
	
</script>
@endpush
@endsection
