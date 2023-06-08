<div style="width: 525px;">
	@php
		$pay_now = ($payment->bill_type == 'po-advance' ? $paymentDetails['bill-amount']-$paymentDetails['paid-amount'] : $poDetails['po-due']);

		$vat_percentage = ($payment->relPurchaseOrder->vat > 0 ? (($payment->relPurchaseOrder->vat*100)/$payment->relPurchaseOrder->total_price-$payment->relPurchaseOrder->discount) : 0);
		$vat = systemDoubleValue($pay_now > 0 && $vat_percentage > 0 ? $pay_now*($vat_percentage/100) : 0, 4);

		$pay_now = systemDoubleValue($pay_now-$vat, 4);
	@endphp
	@if($paymentDetails['bill-amount']-$paymentDetails['paid-amount'] > 0 && $pay_now > 0)
	<div class="row">
		<div class="col-md-4">
			<div class="form-group mb-0">
				<label for="vat-amounts-{{ $payment->id }}">
					<strong>Vat Amount ({{ $payment->relPurchaseOrder->relQuotation->exchangeRate->currency->code }})</strong>
				</label>
				<input type="text" readonly name="vat_amount[{{ $payment->id }}]" value="{{ $vat }}" class="form-control">
			</div>
		</div>
		<div class="col-md-4">
			<div class="form-group mb-0">
				<label for="tax-amounts-{{ $payment->id }}">
					<strong>Tax Amount ({{ $payment->relPurchaseOrder->relQuotation->exchangeRate->currency->code }})</strong>
				</label>
				<input type="number" name="tax_amount[{{ $payment->id }}]" value="0" step="any" class="form-control" onchange="deductTax($(this), '{{ $pay_now }}')" onkeyup="deductTax($(this), '{{ $pay_now }}')" onkeypress="return isNumberKey(event)">
			</div>
		</div>
		<div class="col-md-4">
			<div class="form-group mb-0">
				<label for="pay-amounts-{{ $payment->id }}">
					<strong>Pay Amount ({{ $payment->relPurchaseOrder->relQuotation->exchangeRate->currency->code }})</strong>
				</label>
				<input type="number" step="any" min="0" max="{{ $pay_now }}" class="form-control text-right pay-amounts rounded" name="pay_amount[{{ $payment->id }}]" onkeypress="return isNumberKey(event)" onchange="calculatePaymentAmount($(this), '{{ systemDoubleValue(($pay_now), ) }}', 'payment')" value="{{ systemDoubleValue(($pay_now), 4) }}" readonly>
			</div>
		</div>
	</div>

	<div class="row mt-2">
		<div class="col-md-4">
			@if($payment->bill_type != 'po-advance' && $poDetails['advance-paid'] > 0 && $poDetails['advance-paid']-$poDetails['advance-cleared'] > 0)
			<div class="form-group mb-0">
				<label for="advance-clearings-{{ $payment->id }}">
					<strong>Advance Clearing</strong>
				</label>
				<select name="advance_clearings[{{ $payment->id }}]" onchange="checkClearing($(this), '{{ systemDoubleValue($poDetails['advance-paid']-$poDetails['advance-cleared']) }}')" class="advance_clearings form-control">
					<option value="0">No</option>
					<option value="1">Yes</option>
				</select>
			</div>
			@endif
		</div>
		<div class="col-md-4">
			@if($payment->bill_type != 'po-advance' && $poDetails['advance-paid'] > 0 && $poDetails['advance-paid']-$poDetails['advance-cleared'] > 0)
			<div class="form-group mb-0">
				<label for="clearing-amount-{{ $payment->id }}">
					<strong>Clearing Amount ({{ $payment->relPurchaseOrder->relQuotation->exchangeRate->currency->code }})</strong>
				</label>
				<input type="number" name="clearing_amounts[{{ $payment->id }}]" value="0" min="0" step="any" class="form-control  clearing_amounts" onchange="calculatePaymentAmount($(this), '{{ systemDoubleValue($poDetails['po-due'], 4) }}', 'clearing')" readonly>
			</div>
			@endif
		</div>
	</div>
	@endif
</div>