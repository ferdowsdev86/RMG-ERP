@extends('merch.layout')
@section('title', 'Order Booking Edit')

@section('main-content')
@push('css')
    <style type="text/css">
		td input[type=text], input[type=number], .text-custom-style {
		    color: #000;
		    font-weight: bold;
		    text-align: center;
		    border: navajowhite;
		    cursor: default;
		}
		.addBackground::after{
            content: "";
            position: absolute;
            width: 100%;
            height: 100%;
            top: 0;
            left: 0;
            background-color: #31708f;
            opacity: .4;
        }
        span.label {
        	width: 100%;
        	height: 100%;
        }
        span.select2 {
		    width: 100% !important;
		}
		.sticky-th{
			background: #dedede !important;
			padding: 5px !important;
		}

		input[type="date" i] {
    padding: 10px !important;
}
    </style>
@endpush

<div class="main-content">
    <div class="main-content-inner">

        <div class="breadcrumbs ace-save-state" id="breadcrumbs">
            <ul class="breadcrumb">
                <li>
                    <i class="ace-icon fa fa-home home-icon"></i>
                    <a href="#"> Order Booking Edit</a>
                </li>
            </ul><!-- /.breadcrumb -->
        </div>

     <div class="page-content">
                {{-- <input type="hidden" id="base_url" value="{{ url('/') }}"> --}}

        @include('inc/message')
        <form class="form-horizontal" role="form" id="orderPoBookingForm" method="post" action="{{ url('merch/order_po_booking/update') }}">
        	@csrf
        <div class="row">
        		<div class="col-sm-3 pr-0">
        			<div class="panel" id="orderSection">
			        	<!-- <div class="panel-heading d-flex justify-content-between">
			        		<h6 >Filter</h6>
			        		<div style="position: relative;">
								<input id="editOrderModeBtn" type="checkbox" style="top: 4px;position: absolute;left: -15px;">
								<span class="lbl middle"></span>
		                        <label for="editOrderModeBtn"> Order Mode </label>
		                    </div>
			        	</div> -->
			            <div class="panel-body" style="height: 270px;">


		                    <div class="disabled-input-section">
		                        <div class="form-group has-float-label has-required select-search-group">
                                    <input type="text" name="unit_id" id="unit_id" class="form-control disabled-input" value="{{ reset($bookingIdWise)->hr_unit_name }}" readonly/>
		                            {{-- {{ Form::select("unit_id", $unitList, null, ['class'=>'form-control disabled-input', 'id'=>'unit_id', 'placeholder'=>'Select Unit']) }} --}}
		                            <label for="unit_id"> Unit </label>
		                        </div>

		                        <div class="form-group has-float-label has-required select-search-group">
		                        	{{-- <select name="mr_buyer_b_id" class="form-control capitalize select-search @error('mr_buyer_b_id') is-invalid @enderror" id="buyer_id" required=""
		                        	onchange="buyerwisesupplier(this.value)">
		                        	<option selected="" disabled="" value="">Choose...
		                        	</option>
		                        	@foreach($buyerOrderList as $key =>$buyerList)
		                        	<option value="{{ $key}}">{{ $buyerList}}</option>
			                        @endforeach
			                        </select> --}}
									<input type="text" name="mr_buyer_b_id" id="buyer_id" class="form-control disabled-input" value="{{ reset($bookingIdWise)->b_name }}" readonly/>
			                        <label for="buyer_id">Buyer</label>

			                    </div>
								@if($booking_master->team_id)
		                        <div class="form-group has-float-label has-required select-search-group">
                                    <input type="text" name="mr_team_id" id="mr_team_id" class="form-control disabled-input" value="{{ $booking_master->team_name }}" readonly/>
			                        <label for="buyer_id">Team</label>
			                    </div>
								@endif




								<div class="form-group has-float-label has-required select-search-group">
									{{-- <select name="mr_supplier_sup_id" class="form-control capitalize select-search @error('mr_supplier_sup_id') is-invalid @enderror" id="mr_supplier_sup_id" required=""  >
									<option selected="" disabled="" value="">Choose...</option>

									</select> --}}
                                    <input type="text" name="mr_supplier_sup_id" id="mr_supplier_sup_id" class="form-control disabled-input" value="{{reset($bookingIdWise)->sup_name }}" readonly/>
								<label for="mr_supplier_sup_id">Supplier</label>
								</div>
		                       <!--  <div class="form-group has-float-label has-required select-search-group">
		                            {{ Form::select("mr_supplier_sup_id", $supplierList, null, ['class'=>'form-control disabled-input', 'id'=>'mr_supplier_sup_id', 'placeholder'=>'Select Supplier']) }}
			                        <label for="mr_supplier_sup_id"> Supplier </label>
		                        </div> -->
		                        <div class="form-group has-float-label has-required">
	                                <input type="date" name="delivery_date" id="delivery_date" class="form-control datepicker disabled-input" placeholder="Shipment Date" value="{{ reset($bookingIdWise)->delivery_date }}" readonly/>
		                            <label for="delivery_date"> Shipment Date </label>
		                        </div>
		                       <!--  <div class="form-group has-float-label has-required select-search-group" id="orderList" style="display: none;">
									{{ Form::select("order_id", $orderList, null, ['class'=>'form-control disabled-input', 'id'=>'order_id', 'placeholder'=>'Select Order']) }}
		                            <label for="order_id"> Order List </label>

		                        </div> -->
		                    </div>

		                </div>
		            </div>

        		</div>
        		<div class="col-sm-9">
        			<div class="panel" id="orderSection">
			        	<div class="panel-heading">
			        		<h6 >Supplier Wise Qty</h6>
			        	</div>
			            <div class="panel-body pl-2 pr-0" style="height: 270px;overflow-y: scroll;">
	                        <table class="table table-bordered" id="">
	                            <thead>
	                                <tr>
	                                    <th class="sticky-th">Order No</th>
	                                    <th class="sticky-th">Supplier/Item</th>
	                                    <th class="sticky-th">Required Quantity</th>
	                                    <th class="sticky-th">Booking Quantity</th>
	                                    <th class="sticky-th">Percentage %</th>
	                                    <th class="sticky-th">Delivery Date</th>

	                                </tr>
	                            </thead>
	                            <tbody id="order_list2">
									@foreach($bookingIdWise as $booking)
										<tr>
										<td>{{ $booking->order_code }}</td>
										<td>{{ $booking->sup_name }} ( {{ $booking->item_name }})</td>
										<td class="bg-primary" style="text-align: center; color: black;"> <b>{{ round($booking->precost_req_qty,4) }}</b></td>
										<td class="bg-success" style="text-align: center; color: black;"><b>{{ round($totalBookingQty[$booking->order_id.'-'.$booking->sup_id],4)??0 }}</b></td>
										<td class="bg-info" style="text-align: center; color: red;"><b> {{ round(($totalBookingQty[$booking->order_id.'-'.$booking->sup_id]*100)/(($booking->precost_req_qty!=0 && $booking->precost_req_qty!=null)?$booking->precost_req_qty:1),2)??0 }}</b></td>
										<td>{{ $booking->order_delivery_date }}</td>
										</tr>
									@endforeach
								</tbody>
	                        </table>


			            </div>
			        </div>

        		</div>
        	</div>




	        <div class="panel panel-info" id="aaa">
	            <div class="panel-heading page-headline-bar"><h6> BOM</h6> </div>
	            <div class="panel-body p-4">
	                <!-- 2nd ROW -->
	                <div class="row">
	                    <!-- ORDERS -->
	                    <div class="col-sm-12 table-responsive">
	                        <table class="table table-bordered table-striped " id="boms_table">
	                            <thead>
	                                <tr>
										<th>Order No</th>
										<th>PO No</th>
										<th>Main Category</th>
										<th>Item</th>
										<th>Description</th>
										<th>Article</th>
										<th>Supplier</th>
										<th>Uom</th>
										<th>Unit Price</th>
										<th>Color</th>
										<th>Size</th>
										<th>Gmt Qty</th>
										<th>Req Qty</th>
										<th>Currency</th>
										<th>Booking <br>Qty</th>
										{{-- <th>Booking <br>Unit Price</th>
										<th>Total Value</th> --}}

									</tr>
	                            </thead>
	                            <tbody id="supplier_order_item_list">
									@foreach($bookingIdWise as $bookingdetais)
										<tr id="" class="table-info">
										<td>{{ $bookingdetais->order_code }}</td>
										<td></td>
										<td>{{ $bookingdetais->mcat_name }}</td>
										<td>{{ $bookingdetais->item_name }}</td>
										<td>{{ $bookingdetais->stl_description }}</td>
										<td>{{ $bookingdetais->art_name }}</td>
										<td>{{ $bookingdetais->sup_name }}</td>
										<td>{{ $bookingdetais->uom }}</td>
										<td>{{ $bookingdetais->unit_price }}</td>
										<td>{{ $bookingdetais->clr_name }}</td>
										<td>{{ $bookingdetais->size}}
                                            {{ (isset($bookingdetais->tex_count) && $bookingdetais->tex_count!="")? '/'.$bookingdetais->tex_count:''}}
                                        </td>
										<td>{{ $bookingdetais->req_qty}}</td>
										<td>{{ $bookingdetais->precost_req_qty }}</td>

										<td>
											<div class="form-group has-float-label select-search-group  has-required">
																		{{ Form::select("currency[]",['USD'=>'USD','EUR'=>'EUR','GBP'=>'GBP','TK'=>'TK'], $bookingdetais->currency, ['class'=>'col-xs-12 form-control disabled-input', 'id'=>'currency']) }}

											</div>
										</td>
										<td>
											<input type="text" name="bookqty[]"   style="background:#FFFFFF;"
											class="form-control changesNoBook bookqty" id='bookqty' value="{{ $bookingdetais->booking_qty }}" onkeyup="checkBookQty(this, {{$bookingdetais->precost_req_qty}}, {{$bookingdetais->mr_order_bom_costing_booking_id}})">
										</td>

										{{-- <td>
											<input type="text" name="bookunitprice[]" class="form-control changesNoBook bookunitprice"  style="background:#FFFFFF;" class="form-control" id='bookunitprice' value="{{ $bookingdetais->booking_unit_price }}">
										</td>

										<td>
											<input type="text" name="booking_total_Price[]" style="background:#FFFFFF;"
											class="form-control booking_total_Price" redonly id='booking_total_Price' value="{{ $bookingdetais->booking_value }}">
										</td> --}}


										<input type="hidden" name="id[]" id='req_qty' value="{{ $bookingdetais->id }}">

										</tr>
									@endforeach
								</tbody>
	                        </table>
	                    </div>
						<div class="col-sm-offset-3 col-sm-12" id="submit_btn">
	                    <br>
                            <div class="submit-invoice invoice-save-btn pull-right">
		                        <button class="btn btn-success order_booking_update_btn" type="submit">Update</button>
                            </div>

	                    </div>
	                </div>
	            </div>
	        </div>

        </form>
     </div>
    </div>
</div>

@push('js')

    <script src="{{ asset('assets/js/jquery-ui.js')}}"></script>

    <script src="{{ asset('assets/js/costing.js')}}"></script>

	<script type="text/javascript">

		var order_list = [];

		// $('#buyer_id, #unit_id, #mr_supplier_sup_id, #order_id').on('change', function() {
		$('#buyer_id, #unit_id, #mr_supplier_sup_id').on('change', function() {
			var buyerId = $('#buyer_id').val();
			var unitId = $('#unit_id').val();
			// var orderId = $('#order_id').val();
			var supId = $('#mr_supplier_sup_id').val();
			var currentAttrId = $(this).attr('id');
			// if(currentAttrId == 'buyer_id') {
			// 	orderId = null;
			// }
			if(buyerId != '' && unitId != '') {
				// order div empty
			    $("#order_list2").html('');
			    $("#supplier_order_item_list").html('');
			    // button hide
			    // $('#submit_btn').hide();
			    // empty orderList var
			    order_list = [];
			    var supplierSelect2 = $('#mr_supplier_sup_id');
				$.ajax({
					url: '<?= url('merch/order_po_booking/order_list2'); ?>',
					type: 'get',
					data: {
						buyer_id: buyerId,
						unit_id: unitId,
						sup_id: supId
						// order_id: orderId
					},
					success: function(res){
						// console.log(res)
						$('#order_list2').html(res);
						// if(currentAttrId == 'buyer_id') {
						// 	$('#order_id').html(res.orderList);
						// }
						// $('#order_list2').hide().fadeIn('slow').html(res.result);
						// // $('#order_id').hide().fadeIn('slow').html(res.orderList);
						// $('#orderSection').removeClass('addBackground');
					},
					error: function() {
						console.log('error occured.');
						$('#orderSection').removeClass('addBackground');
					}
				});
			}
		});




		$(document).on('click','.supplier_order_checkbox',function() {
			var orderId = $(this).data('order');
			var supId = $(this).data('supid');
			var buyerId = $(this).data('buyer');
			var unitId = $(this).data('uid');
			var maincategoryId = $(this).data('maincat');
			var itemId = $(this).data('item');
			var articalId = $(this).data('articalid');
			var colorId = $(this).data('colorid');
			var SizeId = $(this).data('size');
			var requiredqtyId = $(this).data('requiredqtyid');

             // console.log(itemId);
             // console.log(requiredqtyId);


			if($(this).is(":checked")) {
				// if(data_order) {
				// 	supplier_id = null;
				// }
				// $('#orderSection').addClass('addBackground');
				// order_list.push(order_id+'_'+supplier_id);
				// if(order_list.length == 1) {
				// 	$('#submit_btn').show();
				// }
				$.ajax({
					url: '<?= url('merch/order_po_booking/getPoOrderItem2'); ?>',
					type: 'get',
					data: {
						buyer_id: buyerId,
						unit_id: unitId,
						sup_id: supId,
						orderId: orderId,
						maincategory_id: maincategoryId,
						item_id: itemId,
						articalId: articalId,
						colorId: colorId,
						SizeId: SizeId,
						requiredqtyId: requiredqtyId
					},
					success: function(res){
						// console.log(res);
						$('#supplier_order_item_list').append(res);
						// $('#supplier_order_item_list').html(res);
						// $('.qty_rm_class').each(function(i,v){
						// 	var qtyValue = $(this).val();
						// 	if(qtyValue == 0) {
						// 		var classN = $(this).data('rm');
						// 		// $('.'+classN).siblings('span').remove();
						// 		// $('.'+classN).siblings('hr').remove();
						// 		// $('.'+classN).remove();
						// 	}
						// });
						// $('#orderSection').removeClass('addBackground');
						// $('#submit_btn').show();
					},
					error: function() {
						console.log('error occured.');
						$('#orderSection').removeClass('addBackground');
					}
				});
			} else {
				$("#tr_order_id_"+unitId+'_'+buyerId+'_'+orderId+'_'+maincategoryId+'_'+itemId).remove();
				// $('.tr_order_id_'+orderId).remove();
				// order_list = jQuery.grep(order_list, function(value) {
				// 	  return value != orderId+'_'+supId;
				// 	});
				// if(order_list.length < 1) {
				// 	$('#submit_btn').hide();
				// }
				var trLength = $('#supplier_order_item_list tr').length;
				if(trLength < 1){
					// $('#submit_btn').hide();
				}
			}
		});



		$(document).on('click','#editOrderModeBtn',function() {

			if($(this).is(":checked")) {
				$('#orderList').hide().fadeIn('slow').show();
				$('#mr_supplier_sup_id').hide().fadeIn('slow').attr('disabled','disabled');
				// reset select/input value
			    $("#mr_supplier_sup_id").val($("#mr_supplier_sup_id option:first").val()).trigger('change');
			    // order div empty
			    $("#order_list2").html('');
			    $("#supplier_order_item_list").html('');
			    // submit btn hide
			    // $('#submit_btn').hide();
			} else {
				$("#order_id").val($("#order_id option:first").val()).trigger('change');

				$('#mr_supplier_sup_id').removeAttr('disabled','disabled');
				// reset select/input value
			    $("#mr_supplier_sup_id").val($("#mr_supplier_sup_id option:first").val()).trigger('change');
			    $('#orderList').hide();
			}

		});

		$(document).on('click','#editModeBtn',function() {
			if($(this).is(":checked")) {
				$('#bookingList').hide().fadeIn('slow').show();
				$('.disabled-input').hide().fadeIn('slow').attr('disabled','disabled');
				// reset select/input value
				$("#booking_id").val($("#booking_id option:first").val()).trigger('change');
			    $("#mr_supplier_sup_id").val($("#mr_supplier_sup_id option:first").val()).trigger('change');
			    $("#unit_id").val($("#unit_id option:first").val()).trigger('change');
			    $("#delivery_date").val('');
			    // order div empty
			    $("#order_list2").html('');
			    $("#supplier_order_item_list").html('');
			    // submit btn hide
			    // $('#submit_btn').hide();
			    // empty order array
			    order_list = [];
				console.log('edit mode');
			} else {

				$('.disabled-input').removeAttr('disabled','disabled');
				// reset select/input value
			    $("#booking_id").val($("#booking_id option:first").val()).trigger('change');
			    $("#mr_supplier_sup_id").val($("#mr_supplier_sup_id option:first").val()).trigger('change');
			    $("#unit_id").val($("#unit_id option:first").val()).trigger('change');
			    $("#delivery_date").val('');
				$('#bookingList').hide();
				console.log('insert mode');
			}
		});

		$('#booking_id').on('change', function() {
			if($(this).val()){
				var poBookingId = $(this).val();
				$.ajax({
					url: '<?= url('merch/order_po_booking/getPoOrderInfo'); ?>',
					type: 'get',
					data: {
						po_booking_id: poBookingId
					},
					success: function(res){
						console.log(res);
					},
					error: function() {
						console.log('error occured.');
					}
				});
			}
		});

//get supplier

		function buyerwisesupplier(id) {
			// console.log(id);
            if(id !== null || id !== ''){
               $('#mr_supplier_sup_id').attr('disabled','true');
               $('#mr_supplier_sup_id').after('<div class="loading-select left"><img src="{{ asset('images/loader.gif')}}" /></div>');
               $.ajax({
                  url: '{{ url("merch/buyer-supplier")}}'+'/'+id,
                  type: 'GET',
               })
               .done(function(response) {
                  $('#mr_supplier_sup_id').empty();
                  $('#mr_supplier_sup_id').append('<option value="">Choose...</option>');
                  $('.loading-select').remove();
                  $('#mr_supplier_sup_id').removeAttr('disabled');
                  if(response.status === 'success'){
                     if(response.value.length > 0){
                        $.each(response.value,function(index,supplier){
                           $('#mr_supplier_sup_id').append('<option value="'+supplier.mr_supplier_sup_id+'">'+supplier.sup_name+'</option>');
                        })
                     }else{
                        $('#mr_supplier_sup_id').append('<option disabled>No Supplier Found!</option>');
                     }

                  }

               })
               .fail(function(response) {
                  console.log(response);
               });

            }
         }

         // Total price
         var bookingQtycheck=[];
         function checkBookQty(booking_qty, req_qty, bookqtykey){
            // insertedBookingQtyValue[bookqtykey]=booking_qty.value;
            bookingQtycheck[bookqtykey] = false;
            if(booking_qty.value>req_qty){
                $.notify("Booking Qty Exced Req. Qty!", "error");
                bookingQtycheck[bookqtykey] = true;
            }

            let button_disable = false;
            bookingQtycheck.forEach((val) => {
                if(val){
                    button_disable = true;
                }
            });

            if(button_disable){
                $(".order_booking_update_btn").prop("disabled",true);
            }else{
                $(".order_booking_update_btn").prop("disabled",false);
            }
        }

	</script>
@endpush
@endsection
