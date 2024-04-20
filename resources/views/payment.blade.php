@php
	$bankAccounts = \App\Models\PmsModels\Accounts\BankAccount::with([
		'currency','unit'
	])
	->when(isset($currency_id), function($query) use($currency_id){
		return $query->where('currency_id', $currency_id);
	})
	->orderBy('id','desc')
	->get();
@endphp
<div class="row">
    <div class="col-md-12" id="pay-amounts"></div>
	<div class="col-md-2">
		<label for="payment_type"><strong>Payment Type</strong></label>
		<select name="payment_type" id="payment_type" class="form-control this-page-select2" onchange="checkPaymentType($(this))">
			@foreach(paymentTypes() as $key => $type)
			<option value="{{ $key }}" data-type-placeholder="{{ $type['placeholder'] }}">{{ $type['name'] }}</option>
			@endforeach
		</select>
	</div>

	<div class="col-md-4 bank-account" style="display:none">
		<label for="bank_account_id"><strong>Bank Account</strong></label>
		<br>
		<select name="bank_account_id" id="bank_account_id" class="form-controll this-page-select2">
            <option value="">Select Please</option>
			@if(!$bankAccounts->isEmpty())
			@foreach($bankAccounts as $key => $bankAccount)
			<option value="{{ $bankAccount['id'] }}">{{
                $bankAccount['bank_name'].' ('.$bankAccount['number'].')['.optional($bankAccount->unit)['hr_unit_short_name'].'] ('.($bankAccount->currency ? $bankAccount->currency['code'] : '').')'
            }}</option>
			@endforeach
			@endif
		</select>
	</div>
    <div class="col-md-2 cheque-type" style="display:none">
		<label for="cheque_type"><strong>Cheque Type</strong></label>
		<select name="cheque_type" id="cheque_type" class="form-controll this-page-select2">
			<option value="cheque" selected>A/C Payee</option>
			<option value="cash">Cash</option>
		</select>
	</div>
    <div class="col-md-2 cash-amount" style="display:none">
		<label for="cash_amount"><strong>Cash Amount</strong></label>
		<input type="text" name="cash_amount" id="cash_amount" class="form-control text-right">
	</div>
    <div class="col-md-2 cheque-amount"  style="display:none">
		<label for="cheque_amount"><strong>Cheque Amount</strong></label>
		<input type="text" name="cheque_amount" id="cheque_amount" class="form-control text-right">
	</div>

	<div class="col-md-5 choose-ledger" style="display:none">
		<label for="chart_of_account_id"><strong>Choose Ledger</strong></label>
		<select name="chart_of_account_id" id="chart_of_account_id" class="form-controll this-page-select2">
			{!! chartOfAccountsOptions([], 0, 0, getAllGroupAndLedgers()) !!}
		</select>
	</div>

	<div class="col-md-4">
		<label for="payment_details"><strong>Notes</strong></label>
		<input type="text" name="payment_details" id="payment_details" class="form-control" placeholder="{{ paymentTypes()['cash']['placeholder'] }}">
	</div>
</div>
