@extends('merch.layout')
@section('title', 'Order Booking')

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
                    <a href="#"> Order Booking </a>
                </li>
            </ul><!-- /.breadcrumb -->
        </div>

     <div class="page-content">
                {{-- <input type="hidden" id="base_url" value="{{ url('/') }}"> --}}

        @include('inc/message')
        <form class="form-horizontal" role="form" id="orderPoBookingForm" method="post" action="{{ url('merch/order_po_booking/store') }}">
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
			            <div class="panel-body" style="height: 345px;">

		                	<!-- <div class="form-group has-float-label select-search-group has-required" id="bookingList" style="display: none;">
	                            {{ Form::select("booking_id", $poBookingList, null, ['class'=>'form-control', 'id'=>'booking_id', 'placeholder'=>'Select Booking']) }}
			                        <label for="booking_id"> Booking List </label>
		                    </div> -->
		                    <div class="disabled-input-section">
		                        <div class="form-group has-float-label has-required select-search-group">
		                            {{ Form::select("unit_id", $unitList, null, ['class'=>'form-control disabled-input', 'id'=>'unit_id', 'placeholder'=>'Select Unit']) }}
		                            <label for="unit_id"> Unit </label>
		                        </div>
                                <div class="buyer_with_option">
                                    <div class="form-group has-float-label has-required select-search-group">
                                        <select name="mr_buyer_b_id" class="form-control capitalize select-search @error('mr_buyer_b_id') is-invalid @enderror" id="buyer_id" required=""
                                        >
                                        <option selected="" disabled="" value="">Choose...
                                        </option>
                                        @foreach($buyerOrderList as $key =>$buyerList)
                                        <option value="{{ $key}}">{{ $buyerList}}</option>
                                        @endforeach
                                        </select>
                                        <label for="buyer_id">Buyer</label>
                                    </div>
                                </div>
                                <div class="buyer_without_option">
                                    <div class="form-group has-float-label has-required select-search-group">
                                        <select name="" class="form-control capitalize select-search @error('mr_buyer_b_id') is-invalid @enderror" id="" required=""
                                        >
                                        <option selected="" disabled="" value="">Choose...
                                        </option>

                                        </select>
                                        <label for="buyer_id">Buyer</label>
                                    </div>

                                </div>





			                    <!-- <div class="form-group has-float-label has-required select-search-group">

		                             {{ Form::select("mr_buyer_b_id", $buyerOrderList, null, ['class'=>'form-control disabled-input', 'id'=>'buyer_id', 'placeholder'=>'Select Buyer',
		                             'onchange'=>'buyerwisesupplier(this.value)']) }}
		                            <label for="buyer_id"> Buyer </label>

		                         </div> -->
								 {{-- @if (!$teams->isEmpty())
								<div class="form-group has-float-label has-required select-search-group">
									<select name="mr_team_id" class="form-control capitalize select-search @error('mr_team_id') is-invalid @enderror" id="mr_team_id" required=""  >
									<option selected="" disabled="" value="">Choose...</option>
									@if (!$teams->isEmpty())
										@foreach ($teams as $item)
											<option value="{{ $item->id }}">{{ $item->team_name }}</option>
										@endforeach
									@endif
									</select>
								<label for="mr_team_id">Team</label>
								</div>
								@endif --}}
                                <div class="supplier_with_option">

                                    <div class="form-group has-float-label has-required select-search-group">
                                        <select name="mr_supplier_sup_id" class="form-control capitalize select-search @error('mr_supplier_sup_id') is-invalid @enderror" id="mr_supplier_sup_id" required=""  >
                                        <option selected="" disabled="" value="">Choose...</option>
                                            @foreach ($suppliers as $sup)
                                                <option value="{{ $sup->sup_id }}">{{ $sup->sup_name }}</option>
                                            @endforeach
                                        </select>
                                    <label for="mr_supplier_sup_id">Supplier</label>
                                    </div>
                                </div>
                                <div class="supplier_without_option">
                                    <div class="form-group has-float-label has-required select-search-group">
                                        <select name="" class="form-control capitalize select-search @error('mr_supplier_sup_id') is-invalid @enderror" id="" required=""  >
                                        <option selected="" disabled="" value="">Choose...</option>
                                        </select>
                                    <label for="mr_supplier_sup_id">Supplier</label>
                                    </div>
                                </div>



		                       {{-- <div class="form-group has-float-label has-required select-search-group">
		                            {{ Form::select("mr_supplier_sup_id", $suppliers, null, ['class'=>'form-control disabled-input', 'id'=>'mr_supplier_sup_id', 'placeholder'=>'Select Supplier']) }}
			                        <label for="mr_supplier_sup_id"> Supplier </label>
		                        </div> --}}
		                        <div class="form-group has-float-label has-required">
	                                <input type="date" name="delivery_date" id="delivery_date" class="form-control datepicker disabled-input" placeholder="Shipment Date" data-validation='required' required="required"/>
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
                            <div class="d-flex justify-content-between">
                                <div>
                                    <h6 >Supplier Wise Qty</h6>
                                </div>
                                <div >
                                    <input type="text" name="filter" id="filter_order_no"  style="background:#FFFFFF;"
                                    class="form-control"   autocomplete="off" placeholder="Filter Order No">
                                </div>
                            </div>
			        	</div>
			            <div class="panel-body pl-2 pr-0" >
                            <div class="table-responsive" style="height: 270px;overflow-y: scroll;">
                                <table class="table table-bordered" id="order_table">
                                    <thead>
                                        <tr class="sticky-th">
                                            <th >Order No</th>
                                            <th >Supplier/Item</th>
                                            <th >Style No/Season</th>
                                            <th >Required Quantity</th>
                                            <th >Booking Quantity</th>
                                            <th >Percentage %</th>
                                            <th >Delivery Date</th>
                                            <th ></th>
                                        </tr>
                                    </thead>
                                    <tbody id="order_list2"></tbody>
                                </table>
                            </div>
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
										{{-- <th>PO No</th> --}}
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
	                            <tbody id="supplier_order_item_list"></tbody>
	                        </table>
	                    </div>
                        {{-- <div class="row my-0">
                            <div class="col-sm-12 py-0">
                                <div
                                    class="submit-invoice invoice-save-btn pull-right"
                                >
                                    <button
                                        type="button"
                                        class="btn btn-outline-success"
                                        @click="save"
                                    >
                                        <i class="fa fa-save"></i> Save
                                    </button>
                                </div>
                            </div>
                        </div> --}}
						<div class="col-sm-offset-3 col-12" id="submit_btn" style="display: none;">
	                        <br>
                            <div class="submit-invoice invoice-save-btn pull-right">
		                    <button class="btn btn-success order_booking_save_btn" type="button" onclick="save_order_booking_qty()">Save</button>
                        </div>
	                    </div>
	                </div>
	            </div>
	        </div>
        </form>
        <!-- Modal -->
        <div class="modal fade" id="multipleBookingModal" tabindex="-1" role="dialog" aria-labelledby="multipleBookingModal" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content">
                <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLongTitle">Bom</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
                </div>
                <div class="multiple_booking_content_result">
                </div>
            </div>
            </div>
        </div>
        <!-- Modal -->
     </div>
    </div>
</div>

@push('js')

    <script src="{{ asset('assets/js/jquery-ui.js')}}"></script>

    <script src="{{ asset('assets/js/costing.js')}}"></script>

	<script type="text/javascript">
        $(document).ready(function(){
            $(".supplier_with_option").hide();
            $(".buyer_with_option").hide();
        });
        $("#filter_order_no").on("keyup", function () {
            var value = $(this).val().toLowerCase();
            $("#order_table tbody tr").filter(function () {
                $(this).toggle($(this.children[0]).text().toLowerCase().indexOf(value) > -1)
            });
        });
	// $(document).ready(function(){
	//   var order = "@isset($_GET['order']){{$_GET['order']}}@endisset";
	//   var unit = "@isset($_GET['unit']){{$_GET['unit']}}@endisset";
	//   var buyer = "@isset($_GET['buyer']){{$_GET['buyer']}}@endisset";
	//   if(buyer != '' && unit != '' && order != ''){

	//   	$('#unit_id').val(unit);
	//   	$('#buyer_id').val(buyer);

	//   	$('#editOrderModeBtn').prop( "checked", true );
	//   	$('#orderList').hide().fadeIn('slow').show();
	// 	$('#mr_supplier_sup_id').hide().fadeIn('slow').attr('disabled','disabled');
	//     $('#submit_btn').hide();

	//   	$.ajax({
	// 		url: '<?= url('merch/order_po_booking/getSupOrderList'); ?>',
	// 		type: 'get',
	// 		data: {
	// 			buyer_id: buyer,
	// 			unit_id: unit,
	// 			order_id: order
	// 		},
	// 		success: function(res){
	// 			$('#order_id').html(res.orderList);
	// 			$('#order_id').val(order);
	// 			$('#order_list2').hide().fadeIn('slow').html(res.result);
	// 			// $('#order_id').hide().fadeIn('slow').html(res.orderList);
	// 			$('#orderSection').removeClass('addBackground');
	// 		},
	// 		error: function() {
	// 			console.log('error occured.');
	// 			$('#orderSection').removeClass('addBackground');
	// 		}
	// 	});


	//   }
	// });





		var order_list = [];

		// $('#buyer_id, #unit_id, #mr_supplier_sup_id, #order_id').on('change', function() {
		$('#buyer_id, #unit_id, #mr_team_id, #mr_supplier_sup_id').on('change', function() {
			var buyerId = $('#buyer_id').val();
			var unitId = $('#unit_id').val();
			// var team_id = $('#mr_team_id').val() ?? '';
			var supId = $('#mr_supplier_sup_id').val();
			var currentAttrId = $(this).attr('id');

			// let flag = 0;
			// @if(count($teams) > 0)
			// if(buyerId && unitId && team_id) {
			// 	flag = 1;
			// }
			// @else
			// if(buyerId && unitId) {
			// 	flag=2;
			// }
			// @endif
			// if(flag == 1 || flag == 2) {
				// order div empty
			    $("#order_list2").html('');
			    $("#supplier_order_item_list").html('');
			    // button hide
			    $('#submit_btn').hide();
			    // empty orderList var
			    order_list = [];
			    var supplierSelect2 = $('#mr_supplier_sup_id');
				$.ajax({
					url: '<?= url('merch/order_po_booking/getSupOrderList'); ?>',
					type: 'get',
					data: {
						buyer_id: buyerId,
						unit_id: unitId,
						// team_id:team_id,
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
                        // $(".supplier_option").remove();
                        if(unitId){
                            $(".buyer_without_option").hide();
                            $(".buyer_with_option").show();
                        }else{
                            $(".buyer_without_option").show();
                            $(".buyer_with_option").hide();
                        }

                        if(buyerId){
                            $(".supplier_without_option").hide();
                            $(".supplier_with_option").show();
                        }else{
                            $(".supplier_without_option").show();
                            $(".supplier_with_option").hide();
                        }

                        $(".supplier_order_checkbox").prop("disabled", true);
                        if(supId){
                            $(".supplier_order_checkbox").prop("disabled", false);
                        }
					},
					error: function() {
						console.log('error occured.');
						$('#orderSection').removeClass('addBackground');
					}
				});

			// }
		});



        var mr_order_bom_costing_booking_ids = [];

		$(document).on('click','.supplier_order_checkbox',function() {
            mr_order_bom_costing_booking_ids = [];
            var maincategoryIds = [];
			var itemIds = [];
            var requiredqtyIds = [];
            var articalIds = [];
            var colorIds = [];
            var SizeIds = [];
            $(':checkbox:checked').each(function(i){
                mr_order_bom_costing_booking_ids[i] = $(this).val();
                maincategoryIds[i] = $(this).data('maincat');
                itemIds[i] = $(this).data('item');
			    requiredqtyIds[i] = $(this).data('requiredqtyid');
                articalIds[i] = $(this).data('articalid');
                colorIds[i] = $(this).data('colorid');
                SizeIds[i] = $(this).data('size');
            });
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
				$.ajax({
					url: '<?= url('merch/order_po_booking/getPoOrderItem2'); ?>',
					type: 'get',
					data: {
						buyer_id: buyerId,
						unit_id: unitId,
						sup_id: supId,
						mr_order_bom_costing_booking_ids: mr_order_bom_costing_booking_ids,
						maincategory_ids: maincategoryIds,
						item_ids: itemIds,
						articalIds: articalIds,
						colorIds: colorIds,
						SizeIds: SizeIds,
						requiredqtyIds: requiredqtyIds
					},
					success: function(res){
						$('#supplier_order_item_list').html(res);
                        mr_order_bom_costing_booking_ids.forEach((val) => {
                            if(insertedBookingQtyValue[val]){
			                    $(".bookqty_"+val).val(insertedBookingQtyValue[val]);
                            }
                        });


                        let button_disable = false;

                        $('input[name="mulbookingVal[]"]').map(function () {
                            if(this.value==''){
                                button_disable = true;
                            }
                        }).get();

                        if(button_disable){
                            $(".order_booking_save_btn").prop("disabled",true);
                        }else{
                            $(".order_booking_save_btn").prop("disabled",false);
                        }

						$('#submit_btn').show();
					},
					error: function() {
						console.log('error occured.');
						$('#orderSection').removeClass('addBackground');
					}
				});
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
			    $('#submit_btn').hide();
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
			    $('#submit_btn').hide();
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

        //check booking qty and gmt qty
        var bookingQtycheck=[];
        var insertedBookingQtyValue=[];
        function checkBookQty(booking_qty, gmt_qty, bookqtykey){
            insertedBookingQtyValue[bookqtykey]=booking_qty.value;
            bookingQtycheck[bookqtykey] = false;
            if(booking_qty.value>gmt_qty){
                $.notify("Booking Qty Exced Req. Qty!", "error");
                bookingQtycheck[bookqtykey] = true;
            }

            let button_disable = false;
            bookingQtycheck.forEach((val) => {
                if(val){
                    button_disable = true;
                }
            });

            $('input[name="mulbookingVal[]"]').map(function () {
                if(this.value==''){
                    button_disable = true;
                }
            }).get();

            if(button_disable){
                $(".order_booking_save_btn").prop("disabled",true);
            }else{
                $(".order_booking_save_btn").prop("disabled",false);
            }
        }

        var MulBookingQtycheck=[];

        function checkMulBookQty(booking_qty, gmt_qty, bookqtykey){
            insertedBookingQtyValue[bookqtykey]=booking_qty.value;
            MulBookingQtycheck[bookqtykey] = false;
            if(booking_qty.value>gmt_qty){
                $.notify("Booking Qty Exced Req. Qty!", "error");
                MulBookingQtycheck[bookqtykey] = true;
            }

            let button_disable = false;
            MulBookingQtycheck.forEach((val) => {
                if(val){
                    button_disable = true;
                }
            });

            if(button_disable){
                $(".mul_order_booking_save_btn").prop("disabled",true);
                $(".order_booking_save_btn").prop("disabled",true);
            }else{
                $(".mul_order_booking_save_btn").prop("disabled",false);
                $(".order_booking_save_btn").prop("disabled",false);
            }
        }

        function multipleBookingModal(orderBomCostingIds,unit_id,mr_buyer_b_id,mr_supplier_sup_id){

            $.ajax({
					url: '<?= url('merch/order_po_booking/getPoOrderItem3'); ?>',
					type: 'get',
					data: {
						orderBomCostingIds: orderBomCostingIds,
						unit_id: unit_id,
						buyer_id: mr_buyer_b_id,
						sup_id: mr_supplier_sup_id,


					},
					success: function(res){
						$('.multiple_booking_content_result').html(res.html);
						$('#exampleModalLongTitle').text(res.title);


                        mr_order_bom_costing_booking_ids.forEach((val) => {
                            if(insertedBookingQtyValue[val]){
			                    $(".bookqty_"+val).val(insertedBookingQtyValue[val]);
                            }
                        });

					},
					error: function() {
						console.log('error occured.');
					}
				});

            $("#multipleBookingModal").modal('show');
        }

        function multipleItemadd(first_mr_order_bom_costing_booking_id){

            let mulbookqty =0;
            $('input[name="mulbookqty[]"]').map(function () {
                mulbookqty +=this.value?parseFloat(this.value):0;
            }).get();
            $(".mulBookVal_"+first_mr_order_bom_costing_booking_id).val(mulbookqty);



            let button_disable = false;
            bookingQtycheck.forEach((val) => {
                if(val){
                    button_disable = true;
                }
            });

            $('input[name="mulbookingVal[]"]').map(function () {
                if(this.value==''){
                    button_disable = true;
                }
            }).get();

            if(button_disable){
                $(".order_booking_save_btn").prop("disabled",true);
            }else{
                $(".order_booking_save_btn").prop("disabled",false);
            }
            $("#multipleBookingModal").modal('hide');
        }

        function save_order_booking_qty(){
			var delivery_date = $("#delivery_date").val();
            if(delivery_date==''){
                $("#delivery_date").notify("provide delevery date!", "error");
            }else{
                $(".order_booking_save_btn").prop("disabled",true);
                let currencies={};
                $('select[name^="currency"]').each(function(index,element){
                    let bom_cost_id=element.name.slice(9,-1);
                    bom_cost_id.split("-").forEach((val) => {
                        currencies[val]=element.value;
                    });

                });
                var mr_supplier_sup_id=$("#mr_supplier_sup_id").val();
                var mr_buyer_b_id=$("#buyer_id").val();
                var bom_cost_id = mr_order_bom_costing_booking_ids;
                var unit_id=$("#unit_id").val();
                var booking_qty = {};
                mr_order_bom_costing_booking_ids.forEach((val) => {
                    if(insertedBookingQtyValue[val]){
                        booking_qty[val]=insertedBookingQtyValue[val];
                    }
                });

                $.ajax({
                    url: '{{ url('merch/order_po_booking/store') }}',
                    type: 'POST',
                    datatype: 'json',
                    data: {
                        'mr_supplier_sup_id': mr_supplier_sup_id,
                        'mr_buyer_b_id': mr_buyer_b_id,
                        'delivery_date': delivery_date,
                        'bom_cost_id': bom_cost_id,
                        'bookqty': booking_qty,
                        'unit_id': unit_id,
                        'currencies':currencies,
                    },
                    headers: {'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')},
                    success: function (res) {
                        console.log('hotash');
                        $.notify(res.message, res.status);

                        if(res.status=='success') {
                            window.location.url='/merch/order_po_booking/';
                        } else {
                            console.log('error occured');
                        }
                    }
                });

            }



        }

	</script>
@endpush
@endsection
