@extends('pms.backend.layouts.master-layout')
@section('title', config('app.name', 'laravel'). ' | '.$title)
@section('page-css')
<style type="text/css">
	.list-unstyled .ratings {
		display: none;
	}
	.table {
		display: block !important;
	}
	.select2-container{
		min-width: 100px !important;
		max-width: 100% !important;
		width: 100% !important;
	}
</style>
@endsection
@section('main-content')
<div class="main-content">
	<div class="main-content-inner">
		<div class="breadcrumbs ace-save-state" id="breadcrumbs">
			<ul class="breadcrumb">
				<li>
					<i class="ace-icon fa fa-home home-icon"></i>
					<a href="{{  route('pms.dashboard') }}">{{ __('Home') }}</a>
				</li>
				<li>
					<a href="#">PMS</a>
				</li>
				<li>
					<a href="#">Accounts</a>
				</li>
				<li class="active">{{__($title)}}</li>
				<li class="top-nav-btn">
				</li>
			</ul>
		</div>

		<div class="page-content">
			<div class="">
				<div class="panel panel-info">
					<div class="panel-body">
						<div class="row">
							<div class="col-md-12">
								<form action="{{ url('pms/accounts/supplier-payments') }}" method="get" accept-charset="utf-8">
									<div class="row">

										<div class="col-md-3">
											<p class="mb-1 font-weight-bold"><label for="supplier_id">{{ __('Supplier') }}:</label></p>
											<div class="input-group input-group-md mb-3 d-">
												<select name="supplier_id" id="supplier_id" class="form-control rounded">
													<option value="{{ null }}">{{ __('All Suppliers') }}</option>
													@if(isset($suppliers[0]))
													@foreach($suppliers as $supplier)
													<option value="{{ $supplier->id }}" {{ $supplier_id == $supplier->id ? 'selected' : '' }}>{{ $supplier->name }} ({{ $supplier->code }})</option>
													@endforeach
													@endif
												</select>
											</div>
										</div>

										<div class="col-md-2">
											<p class="mb-1 font-weight-bold"><label for="bill_type">Bill Type:</label></p>
											<div class="input-group input-group-md mb-3 d-">
												<select name="bill_type" id="bill_type" class="form-control rounded">
													<option value="{{ null }}">{{ __('All Bill Types') }}</option>
													<option value="po-advance" {{ $bill_type == 'po-advance' ? 'selected' : '' }}>PO Advance</option>
													<option value="po" {{ $bill_type == 'po' ? 'selected' : '' }}>PO</option>
													<option value="grn" {{ $bill_type == 'grn' ? 'selected' : '' }}>GRN</option>
												</select>
											</div>
										</div>

										<div class="col-md-2">
											<p class="mb-1 font-weight-bold"><label for="currency_id">Currency:</label></p>
											<div class="input-group input-group-md mb-3 d-">
												<select name="currency_id" id="currency_id" class="form-control rounded">
													<option value="{{ null }}">{{ __('Choose Currency') }}</option>
													@if(isset($currencyTypes[0]))
			                                        @foreach($currencyTypes as $currencyType)
			                                        <optgroup label="{{ $currencyType->name }}">
			                                            @if($currencyType->currencies->count() > 0)
			                                            @foreach($currencyType->currencies as $curr)
			                                                <option value="{{ $curr->id }}" {{ request()->get('currency_id') == $curr->id ? 'selected' : '' }}>&nbsp;&nbsp;{{ $curr->name }} ({{ $curr->code }}&nbsp;|&nbsp;{{ $curr->symbol }})</option>
			                                            @endforeach
			                                            @endif
			                                        </optgroup>
			                                        @endforeach
			                                        @endif
												</select>
											</div>
										</div>

										<div class="col-md-3 col-sm-6">
											<p class="mb-1 font-weight-bold"><label for="searchRequisitonBtn"></label></p>
											<div class="input-group input-group-md">
												<button class="btn btn-success rounded mt-8" type="submit"> <i class="las la-search"></i>Search</button>
											</div>
										</div>
									</div>
								</form>
							</div>
							<div class="col-md-12">
								<form action="{{ route('pms.accounts.supplier.payment.store') }}" method="post" accept-charset="utf-8">
									@csrf
									<div style="overflow-x: auto">
										<table class="table table-striped table-bordered" style="width: 100%">
											<thead>
												<tr class="text-center">
													<th width="3%">
														#
													</th>
													<th width="25%">{{__('Purchase Order')}}</th>
													<th width="5%">{{__('Bill Type')}}</th>
													<th width="22%">{{__('Amounts')}}</th>
													<th width="40%">{{__('Payments')}}</th>
													<th width="5%" class="text-center">
														<div class="form-check text-center">
															<input class="form-check-input" type="checkbox" name="chkbx_all_first" id="check-all-checkboxes" onclick="return CheckAllCheckboxes()" checked>
															<label class="form-check-label mt-8" for="check-all-checkboxes">
															</label>
														</div>
													</th>
												</tr>
											</thead>
											<tbody>
											@if(count($poPaymentDetails) > 0)
											@foreach($poPaymentDetails as $key => $popd)
											@php
												$sl = 0;
											@endphp
											@if($popd['payments']->count())
											@foreach($popd['payments'] as $pkey => $payment)
											@php
												$sl++;
											@endphp
												<tr id="removeRow{{$popd['purchase_order']->id}}">
													@if($sl == 1)
													<td class="text-center" rowspan="{{ $popd['payments']->count() }}">
														{{ $key+1 }}
													</td>

													<td rowspan="{{ $popd['payments']->count() }}">
														<table class="table mb-0">
															<tbody>
																<tr>
																	<td style="width: 35%">
																		Unit: 
																	</td>
																	<td class="text-center" style="width: 5%">
																		:
																	</td>
																	<td style="width: 60%" class="text-right">
																		<strong>{{isset($popd['purchase_order']->Unit->hr_unit_short_name)? ucfirst($popd['purchase_order']->Unit->hr_unit_short_name):''}}</strong>
																	</td>
																</tr>
																<tr>
																	<td style="width: 35%">
																		Supplier: 
																	</td>
																	<td class="text-center" style="width: 5%">
																		:
																	</td>
																	<td style="width: 60%" class="text-right">
																		<strong>{{isset($popd['purchase_order']->relQuotation->relSuppliers->name)? ucfirst($popd['purchase_order']->relQuotation->relSuppliers->name):''}}</strong>
																	</td>
																</tr>
																<tr>
																	<td style="width: 35%">
																		PO Ref No: 
																	</td>
																	<td class="text-center" style="width: 5%">
																		:
																	</td>
																	<td style="width: 60%" class="text-right">
																		<strong>{{$popd['purchase_order']->reference_no}}</strong>
																	</td>
																</tr>
																<tr>
																	<td style="width: 35%">
																		Currency: 
																	</td>
																	<td class="text-center" style="width: 5%">
																		:
																	</td>
																	<td style="width: 60%" class="text-right">
																		<strong>{{$popd['purchase_order']->relQuotation->exchangeRate->currency->name}} ({{$popd['purchase_order']->relQuotation->exchangeRate->currency->code}})</strong>
																	</td>
																</tr>
																<tr>
																	<td style="width: 35%">
																		PO Amount: 
																	</td>
																	<td class="text-center" style="width: 5%">
																		:
																	</td>
																	<td style="width: 60%" class="text-right">
																		<strong> {{ $popd['purchase_order']->relQuotation->exchangeRate->currency->symbol }}&nbsp;{{systemDoubleValue($popd['purchase_order']->gross_price, 4)}}</strong>
																	</td>
																</tr>
																<tr>
																	<td style="width: 35%">
																		Paid Amount: 
																	</td>
																	<td class="text-center" style="width: 5%">
																		:
																	</td>
																	<td style="width: 60%" class="text-right">
																		<strong> {{ $popd['purchase_order']->relQuotation->exchangeRate->currency->symbol }}&nbsp;{{systemDoubleValue($popd['total-paid'], 4)}}</strong>
																	</td>
																</tr>
																<tr>
																	<td style="width: 35%">
																		Due Amount: 
																	</td>
																	<td class="text-center" style="width: 5%">
																		:
																	</td>
																	<td style="width: 60%" class="text-right">
																		<strong> {{ $popd['purchase_order']->relQuotation->exchangeRate->currency->symbol }}&nbsp;{{systemDoubleValue($popd['purchase_order']->gross_price-$popd['total-paid'], 4)}}</strong>
																	</td>
																</tr>
															</tbody>
														</table>
													</td>
													@endif
													
													<td class="text-right">
														<strong>{{ ucwords(str_replace('-', ' ', $payment->bill_type)) }}</strong>
														<br>
														{{ date('Y-m-d', strtotime($payment->transection_date)) }}
													</td>

													<td>
														<input type="hidden" class="form-control text-right rounded grn-amounts" onkeypress="return isNumberKey(event)"  value="{{systemDoubleValue(isset($paymentDetails[$payment->id]['grn-amount']) ? $paymentDetails[$payment->id]['grn-amount'] : 0,4)}}" readonly>
														<input type="hidden" class="form-control text-right rounded bill-amounts" onkeypress="return isNumberKey(event)"  
														value="{{($payment->bill_type=='po-advance')?0.00:systemDoubleValue($paymentDetails[$payment->id]['bill-amount'],4)}}" readonly>
														<input type="hidden" class="form-control text-right rounded advanced-amounts" onkeypress="return isNumberKey(event)"  value="{{systemDoubleValue($payment->pay_amount,4)}}" readonly>
														<input type="hidden" class="form-control text-right rounded paid-amounts" onkeypress="return isNumberKey(event)"  value="{{systemDoubleValue($paymentDetails[$payment->id]['paid-amount'], 4)}}" readonly>
														<input type="hidden" class="form-control text-right rounded due-amounts" @if($paymentDetails[$payment->id]['bill-amount']-$paymentDetails[$payment->id]['paid-amount'] < 0) name="due_amount[{{ $payment->id }}]" @endif onkeypress="return isNumberKey(event)"  value="{{systemDoubleValue(($paymentDetails[$payment->id]['bill-amount']-$paymentDetails[$payment->id]['paid-amount'] > 0 ? $paymentDetails[$payment->id]['bill-amount']-$paymentDetails[$payment->id]['paid-amount'] : 0),4)}}" readonly>
														<table class="table mb-0">
															<tbody>
																@if(in_array($payment->bill_type, ['po', 'grn']))
																<tr>
																	<td style="width: 55%">
																		GRN Amount
																	</td>
																	<td class="text-center" style="width: 5%">
																		:
																	</td>
																	<td style="width: 40%" class="text-right">
																		<strong>{{ $popd['purchase_order']->relQuotation->exchangeRate->currency->symbol }}&nbsp;{{systemDoubleValue(isset($paymentDetails[$payment->id]['grn-amount']) ? $paymentDetails[$payment->id]['grn-amount'] : 0,4)}}</strong>
																	</td>
																</tr>
																<tr>
																	<td style="width: 55%">
																		Bill Amount
																	</td>
																	<td class="text-center" style="width: 5%">
																		:
																	</td>
																	<td style="width: 40%" class="text-right">
																		<strong>{{ $popd['purchase_order']->relQuotation->exchangeRate->currency->symbol }}&nbsp;{{($payment->bill_type=='po-advance')?0.00:systemDoubleValue($paymentDetails[$payment->id]['bill-amount'],4)}}</strong>
																	</td>
																</tr>
																@endif

																@if(in_array($payment->bill_type, ['po-advance']))
																<tr>
																	<td style="width: 55%">
																		Advance Amount
																	</td>
																	<td class="text-center" style="width: 5%">
																		:
																	</td>
																	<td style="width: 40%" class="text-right">
																		<strong>{{ $popd['purchase_order']->relQuotation->exchangeRate->currency->symbol }}&nbsp;{{systemDoubleValue($payment->pay_amount,4)}}</strong>
																	</td>
																</tr>
																@endif

																<tr>
																	<td style="width: 55%">
																		Paid Amount
																	</td>
																	<td class="text-center" style="width: 5%">
																		:
																	</td>
																	<td style="width: 40%" class="text-right">
																		<strong>{{ $popd['purchase_order']->relQuotation->exchangeRate->currency->symbol }}&nbsp;{{systemDoubleValue($paymentDetails[$payment->id]['paid-amount'], 4)}}</strong>
																	</td>
																</tr>
															</tbody>
															<tfoot>
																<tr>
																	<td style="width: 55%">
																		Due Amount
																	</td>
																	<td class="text-center" style="width: 5%">
																		:
																	</td>
																	<td style="width: 40%" class="text-right">
																		<strong>{{ $popd['purchase_order']->relQuotation->exchangeRate->currency->symbol }}&nbsp;{{systemDoubleValue(($paymentDetails[$payment->id]['bill-amount']-$paymentDetails[$payment->id]['paid-amount'] > 0 ? $paymentDetails[$payment->id]['bill-amount']-$paymentDetails[$payment->id]['paid-amount'] : 0),4)}}</strong>
																	</td>
																</tr>
															</tfoot>
														</table>
													</td>

													<td>
														@if($paymentDetails[$payment->id]['bill-amount']-$paymentDetails[$payment->id]['paid-amount'] > 0)
														<div class="row">
															<div class="col-md-4">
																@if($payment->bill_type != 'po-advance' && $popd['advance-paid'] > 0 && $popd['advance-paid']-$popd['advance-cleared'] > 0)
																<div class="form-group mb-0">
																	<label for="advance-clearings-{{ $key+1 }}">
																		<strong>Advance Clearing</strong>
																	</label>
																	<select name="advance_clearings[{{ $payment->id }}]" onchange="checkClearing($(this), '{{ systemDoubleValue($popd['advance-paid']-$popd['advance-cleared']) }}')" class="advance_clearings">
																		<option value="0">No</option>
																		<option value="1">Yes</option>
																	</select>
																</div>
																@endif
															</div>
															<div class="col-md-4">
																@if($payment->bill_type != 'po-advance' && $popd['advance-paid'] > 0 && $popd['advance-paid']-$popd['advance-cleared'] > 0)
																<div class="form-group mb-0">
																	<label for="clearing-amount-{{ $key+1 }}">
																		<strong>Clearing Amount ({{ $popd['purchase_order']->relQuotation->exchangeRate->currency->code }})</strong>
																	</label>
																	<input type="number" name="clearing_amounts[{{ $payment->id }}]" value="0" min="0" step="any" class="form-control  clearing_amounts" onchange="calculatePaymentAmount($(this), '{{ systemDoubleValue($popd['po-due'], 4) }}', 'clearing')" readonly>
																</div>
																@endif
															</div>
															<div class="col-md-4">
																<div class="form-group mb-0">
																	<label for="pay-amounts-{{ $key+1 }}">
																		<strong>Pay Amount ({{ $popd['purchase_order']->relQuotation->exchangeRate->currency->code }})</strong>
																	</label>
																	<input type="number" step="any" min="0" max="{{ $payment->bill_type == 'po-advance' ? $paymentDetails[$payment->id]['bill-amount']-$paymentDetails[$payment->id]['paid-amount'] : $popd['po-due'] }}" class="form-control text-right pay-amounts rounded" name="pay_amount[{{ $payment->id }}]"  onkeypress="return isNumberKey(event)" onchange="calculatePaymentAmount($(this), '{{ systemDoubleValue(($payment->bill_type == 'po-advance' ? $paymentDetails[$payment->id]['bill-amount']-$paymentDetails[$payment->id]['paid-amount'] : $popd['po-due']), 4) }}', 'payment')" value="{{ systemDoubleValue(($payment->bill_type == 'po-advance' ? $paymentDetails[$payment->id]['bill-amount']-$paymentDetails[$payment->id]['paid-amount'] : $popd['po-due']), 4) }}" {{ $paymentDetails[$payment->id]['readonly'] ? 'readonly' : '' }}>
																</div>
															</div>
														</div>
														@endif
													</td>

													<td class="text-center">
														@if($paymentDetails[$payment->id]['bill-amount']-$paymentDetails[$payment->id]['paid-amount'] > 0)
														<input type="checkbox" name="payment_id[]"
														class="payment-checkboxes" value="{{$payment->id}}">
														@endif
													</td>
												</tr>
											@endforeach
											@endif
											@endforeach
											@endif
												<tr>
													<td colspan="3" class="text-right">
														<strong>Total:</strong>
													</td>
													
													<td>
														<table class="table mb-0">
															<tbody>
																<tr>
																	<td style="width: 55%">
																		GRN Amount
																	</td>
																	<td class="text-center" style="width: 5%">
																		:
																	</td>
																	<td style="width: 40%" class="text-right">
																		<strong id="grn-amounts"></strong>
																	</td>
																</tr>
																<tr>
																	<td style="width: 55%">
																		Bill Amount
																	</td>
																	<td class="text-center" style="width: 5%">
																		:
																	</td>
																	<td style="width: 40%" class="text-right">
																		<strong id="bill-amounts"></strong>
																	</td>
																</tr>
																<tr>
																	<td style="width: 55%">
																		Advance Amount
																	</td>
																	<td class="text-center" style="width: 5%">
																		:
																	</td>
																	<td style="width: 40%" class="text-right">
																		<strong id="advanced-amounts"></strong>
																	</td>
																</tr>
																<tr>
																	<td style="width: 55%">
																		Paid Amount
																	</td>
																	<td class="text-center" style="width: 5%">
																		:
																	</td>
																	<td style="width: 40%" class="text-right">
																		<strong id="paid-amounts"></strong>
																	</td>
																</tr>
															</tbody>
															<tfoot>
																<tr>
																	<td style="width: 55%">
																		Due Amount
																	</td>
																	<td class="text-center" style="width: 5%">
																		:
																	</td>
																	<td style="width: 40%" class="text-right">
																		<strong id="due-amounts"></strong>
																	</td>
																</tr>
															</tfoot>
														</table>
													</td>
													<td class="text-right" id="pay-amounts"></td>
													<td></td>
												</tr>
												<tr>
													<td colspan="13">
														<div class="row">
															<div class="col-md-10">
																@include('payment', [
																	'currency_id' => request()->get('currency_id')
																])
															</div>
															<div class="col-md-2 pt-4">
																<button class="btn btn-success rounded btn-block mt-1 mb-2" type="submit"> <i class="las la-check"></i>&nbsp;Submit Payments</button>
															</div>
														</div>
													</td>
												</tr>
											</tbody>
										</table>
										</div>
									</form>
								</div>
							</div>
							<div class="col-md-12">
								@if(count($purchaseOrder)>0)
									{{$purchaseOrder->links()}}
								@endif
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>
</div>
@endsection

@section('page-script')
<script>
	(function ($) {
		"use script";

		$('.page-link').click(function(event) {
			event.preventDefault();

			window.open($(this).attr('href')+"&supplier_id={{ $supplier_id }}", "_parent");
		});

		const isNumberKey =(evt) => {
			var charCode = (evt.which) ? evt.which : evt.keyCode;
			if (charCode != 46 && charCode > 31 && (charCode < 48 || charCode > 57))
			{
				return false;
			}
			return true;
		};
	})(jQuery);
</script>

<script type="text/javascript">
	$('body').addClass('sidebar-main');

	function checkClearing(element, due) {
		if(element.val() == 1){
			element.parent().parent().parent().find('.clearing_amounts').val(due).attr('readonly', 'readonly').change();
		}else{
			element.parent().parent().parent().find('.clearing_amounts').val(0).attr('readonly', 'readonly').change();
		}
	}

	function calculatePaymentAmount(element, due, where) {
		var advance_clearings = element.parent().parent().parent().find('.advance_clearings').val();
		
		var clearing_amounts_input = element.parent().parent().parent().find('.clearing_amounts');
		clearing_amount = (clearing_amounts_input.val() != '' ? parseFloat(clearing_amounts_input.val()).toFixed(4) : 0);

		var paying_amount_input = element.parent().parent().parent().find('.pay-amounts');
		paying_amount = (paying_amount_input.val() != '' ? parseFloat(paying_amount_input.val()).toFixed(4) : 0);

		if(advance_clearings == 1){
			if(where == 'select' || where == 'clearing'){
				paying_amount_input.val(parseFloat(parseFloat(due)+parseFloat(clearing_amount)).toFixed(4));
				paying_amount_input.attr('max', parseFloat(parseFloat(due)+parseFloat(clearing_amount)).toFixed(4));
			}else if(where == 'payment'){
				if(parseFloat(paying_amount) < parseFloat(clearing_amount)){
					paying_amount_input.val(parseFloat(parseFloat(clearing_amount)).toFixed(4));
					paying_amount_input.attr('max', parseFloat(parseFloat(clearing_amount)).toFixed(4));
				}
			}
		}else{
			if(where == 'payment'){
				if(parseFloat(paying_amount) > parseFloat(due)){
					paying_amount_input.val(parseFloat(parseFloat(due)).toFixed(4));
					paying_amount_input.attr('max', parseFloat(parseFloat(due)).toFixed(4));
				}
			}
		}

		calculatePayAmount();
	}

	CheckAllCheckboxes();
	function CheckAllCheckboxes() {
		if ($('#check-all-checkboxes').is(':checked')) {
			$('input.payment-checkboxes').prop('checked', true);
		} else {
			$('input.payment-checkboxes').prop('checked', false);
		}

		calculateTotal();
	}

	function calculateTotal(){
		var grn_amount = 0;
		$.each($('.grn-amounts'), function(index, val) {
			grn_amount += parseFloat($(this).val().replace(',',''));
		});

		var bill_amount = 0;
		$.each($('.bill-amounts'), function(index, val) {
			bill_amount += parseFloat($(this).val().replace(',',''));
		});

		var advanced_amount = 0;
		$.each($('.advanced-amounts'), function(index, val) {
			advanced_amount += parseFloat($(this).val().replace(',',''));
		});

		var paid_amount = 0;
		$.each($('.paid-amounts'), function(index, val) {
			paid_amount += parseFloat($(this).val().replace(',',''));
		});

		var due_amount = 0;
		$.each($('.due-amounts'), function(index, val) {
			due_amount += parseFloat($(this).val().replace(',',''));
		});

		var symbol = "{{ isset($currency->symbol) ? $currency->symbol : '' }}";
		$('#grn-amounts').html('<strong>'+(symbol)+'&nbsp;'+(grn_amount.toFixed(2))+'&nbsp;&nbsp;&nbsp;&nbsp;</strong>');
		$('#bill-amounts').html('<strong>'+(symbol)+'&nbsp;'+(bill_amount.toFixed(2))+'&nbsp;&nbsp;&nbsp;&nbsp;</strong>');
		$('#advanced-amounts').html('<strong>'+(symbol)+'&nbsp;'+(advanced_amount.toFixed(2))+'&nbsp;&nbsp;&nbsp;&nbsp;</strong>');
		$('#paid-amounts').html('<strong>'+(symbol)+'&nbsp;'+(paid_amount.toFixed(2))+'&nbsp;&nbsp;&nbsp;&nbsp;</strong>');
		$('#due-amounts').html('<strong>'+(symbol)+'&nbsp;'+(due_amount.toFixed(2))+'&nbsp;&nbsp;&nbsp;&nbsp;</strong>');

		calculatePayAmount();
	}

	$('.payment-checkboxes').on('change', function() {
		calculatePayAmount();
	});

	function calculatePayAmount() {
		var pay_amount = 0;
		$.each($('.payment-checkboxes'), function(index, val) {
			var amount = ($(this).parent().parent().find('.pay-amounts') ? $(this).parent().parent().find('.pay-amounts').val() : 0);
			// console.log(amount);
			if($(this).is(':checked') && amount != undefined){
				pay_amount += parseFloat(amount != "" ? amount : 0);
			}
		});

		var symbol = "{{ isset($currency->symbol) ? $currency->symbol : '' }}";
		$('#pay-amounts').html('<strong>'+(symbol)+'&nbsp;'+(pay_amount.toFixed(2))+'&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</strong>');
	}
</script>
@endsection