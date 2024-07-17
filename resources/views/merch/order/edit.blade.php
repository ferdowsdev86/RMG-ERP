@php
$yearMonth = $order->order_year.'-'.$order->order_month;
@endphp
<div class="row">
	<div class="offset-3 col-6">
		<form class="form-horizontal" id="itemForm" role="form" method="post" enctype="multipart/form-data">
			<input type="hidden" name="_method" value="PUT">
			<input type="hidden" name="_token" value="{{ csrf_token() }}">
			<input type="hidden" id="page-type" value="order-update" />
			<input type="hidden" id="res-quantity" value="{{ $resQty }}" />
			<input type="hidden" id="po-qty" value="{{ $poQty }}" />
			<input type="hidden" name="order_id" id="order-id" value="{{ $order->order_id }}" />
			<input type="hidden" name="res_id" id="res-id" value="{{ $order->res_id }}" />
			<input type="hidden" name="unit_change_status" id="unit-change-status" value="0" />
			<input type="hidden" id="current-unit" value="{{$order->unit_id}}" />
			<input type="hidden" id="buyer-id" value="{{$order->mr_buyer_b_id}}" />
			<input type="hidden" id="style-id" value="{{$order->mr_style_stl_id}}" />
			<div class="row">
				<div class="col-sm-4">
					<div class="form-group has-required has-float-label select-search-group">
						{{Form::select('hr_unit_id', $unitList, $order->unit_id, [ 'id' => 'unit-name', 'placeholder' => 'Select Unit Name', 'class' => 'form-control filter unitChange', 'required'])}}
						<label for="unit-name" > Order Unit Name </label>
					</div>
				</div>
				<div class="col-sm-4">
					<div class="form-group has-required has-float-label select-search-group">
						{{Form::select('prod_unit', $prodUnitList, $order->prod_unit, [ 'id' => 'prod-unit', 'placeholder' => 'Select Unit Name', 'class' => 'form-control', 'required'])}}
						<label for="prod-unit"> Prod Unit </label>
					</div>
				</div>
				<div class="col-sm-4">

					<div class="form-group has-required has-float-label">
						<input type="text" class="form-control" id="buyer-name" placeholder="Buyer Name" value="{!! $buyerList[$order->mr_buyer_b_id]->b_name??'' !!}" readonly />
						<label for="buyer-name" >Buyer Name </label>
					</div>
				</div>
			</div>

			<div class="row">
				<div class="col-sm-6">
					<div class="form-group has-required has-float-label">
						<input type="text" class="form-control" id="internal-order-no" placeholder="Internal Order No"required="required" value="{{ $order->order_code }}"autocomplete="off" readonly />
						<label for="internal-order-no" > Internal Order No </label>
					</div>
				</div>
				<div class="col-sm-6">
					<div class="form-group has-required has-float-label">
						<input type="text" class="form-control" id="style-no" placeholder="Style No"required="required" value="{!! $order->style->stl_no !!}"autocomplete="off" readonly />
						<label for="style-no" > Style No </label>
					</div>
				</div>


			</div>

			<div class="row">
				<div class="col-sm-4">
					<div class="form-group has-required has-float-label">
						<input type="text" class="form-control" id="season" placeholder="Season Name"required="required" value="{!! $seasonList[$order->style->mr_season_se_id]->se_name??'' !!}-{{ $order->style->stl_year }}" autocomplete="off" readonly />

						<label for="season" > Season </label>
					</div>
				</div>
				<div class="col-sm-4">
					<div class="form-group  has-float-label">
						<input type="text" class="form-control" id="reference-no" name="order_ref_no" placeholder="Style No" value="{!! $order->order_ref_no !!}"autocomplete="off" />
						<label for="reference-no" > Reference No </label>
					</div>
				</div>
				<div class="col-sm-4">
					<div class="form-group has-required has-float-label">
						<input type="number" id="order_qty" name="order_qty" placeholder="Enter Quantity" class="form-control sah_cal" autocomplete="off" value="{{ $order->order_qty }}" onClick="this.select()" required />
						<label for="order_qty" > Quantity </label>
					</div>
				</div>

			</div>
			<div class="row">
				<div class="col-sm-4">
					<div class="form-group has-required has-float-label">
						<input type="month" class="form-control" id="year-month" name="ord_year_month" placeholder=" Month-Year"required="required" value="{{ date('Y-m', strtotime($yearMonth)) }}"autocomplete="off" readonly />
						<label for="year-month" > Production Month </label>
					</div>
				</div>
				<div class="col-sm-4">
					<div class="form-group has-required has-float-label">
						<input type="date" class="form-control" id="delivery-date" name="order_delivery_date" placeholder="Order Delivery/Ex-factory Date"required="required" value="{{ $order->order_delivery_date }}"autocomplete="off" />
						<label for="delivery-date" > Order Ex-factory </label>
					</div>
				</div>
				<div class="col-sm-4">
					<div class="form-group has-required has-float-label">
						<input type="date" id="pcd" name="pcd" placeholder="Enter PCD" class="form-control" autocomplete="off" value="{{ $order->pcd }}" required />
						<label for="pcd" > PCD </label>
					</div>
				</div>
			</div>
			<div class="row">
				<div class="col-sm-4">
					<div class="form-group has-float-label has-required select-search-group">
						<select name="order_type" id="ord-type" class="form-control" required onchange="checkOrderType()">
							<option value="1" @if($order->order_type == 1) selected @endif>Bulk</option>
							<option value="2" @if($order->order_type == 2) selected @endif>Sample</option>
							<option value="3" @if($order->order_type == 3) selected @endif>Combined</option>
							<option value="5" @if($order->order_type == 5) selected @endif>SMS</option>
						</select>
						<label for="ord-type" > Order Type </label>
					</div>
				</div>
				<div class="col-sm-4">
					<div class="form-group  has-float-label">
						<input type="text" class="form-control" id="product-no" name="product_no" value="{{$order->product_no}}" placeholder="Product No" autocomplete="off" />
						<label for="product-no" > Product No </label>
					</div>
				</div>
				<div class="col-sm-4" id="size_section">
					<div class="form-group">
						<button class="btn btn-outline-primary pull-right" type="button" id="size_qty"
						onclick="$('#size_qty_modal_item').modal('show')">
						Size & Qty
						</button>
					</div>
				</div>
				@if($order->mr_buyer_b_id == '68')
				<div class="col-sm-4">
					<div class="form-group has-float-label has-required select-search-group">
						<select name="lsa_status" id="lsa-status" class="form-control" required>
							<option value="" @if($order->lsa_status == '') selected @endif>Select</option>
							<option value="LSA" @if($order->lsa_status == 'LSA') selected @endif>LSA</option>
							<option value="NON LSA" @if($order->lsa_status == 'NON LSA') selected @endif>NON LSA</option>
						</select>
						<label for="lsa-status">LSA Status</label>
					</div>
				</div>
				@endif
				<h5 id="pcd-nb" class="text-primary text-center"></h5>
				<div class="col-sm-8">
					@if($order->unit_change_status != 1)
					<div class="form-group">
						<button class="btn btn-outline-success pull-right" type="button" id="itemBtn">
							<i class="fa fa-save"></i> Update
						</button>
					</div>
					@endif
				</div>

			</div>
			{{-- Start Size group add modal --}}
			<div class="modal right fade" id="size_qty_modal_item" tabindex="-1" role="dialog"
			aria-labelledby="size_qty_modal_item">
				<div class="modal-dialog modal-lg right-modal-width" role="document">
					<div class="modal-content">
						<div class="modal-header">
							<a class="view prev_btn" data-toggle="tooltip" onclick="$('#size_qty_modal_item').modal('hide')" data-placement="top" title=""
							data-original-title="Back to Order">
							<i class="las la-chevron-left"></i>
							</a>
							<h5 class="modal-title right-modal-title text-center" id="modal-title-right"> &nbsp; </h5>
							<button type="button" class="close" onclick="$('#size_qty_modal_item').modal('hide')" aria-label="Close">
								<span aria-hidden="true">&times;</span>
							</button>
						</div>
						<div class="modal-body">
							<div class="row">
								@foreach ( $styleSizeGroup as $size)
								<div class="col-4 border">
									<div class="d-flex flex-row">
										<div class="w-50">{{ $size->mr_product_pallete_name??null }}</div>
										<div class="w-50">
											<input class="w-100 rounded text-center" type="number" name="size_qty[{{ $size->id }}]" value="{{ $size->quantity }}">
										</div>
									</div>
								</div>
								@endforeach
							</div>
						</div>
						<div class="modal-footer">
							<a class="prev_btn btn btn-danger btn-sm" data-toggle="tooltip" onclick="$('#size_qty_modal_item').modal('hide')"><i
								class="las la-times"></i> Cancel
							</a>
							<button type="button" class="btn btn-primary btn-sm" tabindex="0" onclick="$('#size_qty_modal_item').modal('hide')">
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
