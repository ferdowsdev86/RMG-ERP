<input type="hidden" name="purchase_order_id" value="{{ $purchase_order_id }}">
@if(isset($items[0]))
<div class="row">
    <div class="col-md-12 pr-3">
		<table class="table table-bordered table-striped">
			<thead>
				<tr>
					<th style="width: 5%">Choose</th>
					<th style="width: 15%">Product</th>
					<th style="width: 10%">Quantity</th>
					<th style="width: 20%">Date & Time</th>
					<th style="width: 10%">Costs ({{ $purchaseOrder->relQuotation->exchangeRate->currency->code }})</th>
					<th style="width: 20%">Details</th>
					<th style="width: 20%">Attachments</th>
				</tr>
			</thead>
			<tbody>
				@foreach($items as $key => $item)
				<tr>
					<td class="text-center">
						<input type="checkbox" name="products[]" class="choose-products" value="{{ $item->id }}" checked>
					</td>
					<td>
						<a class="text-primary" onclick="showCostDetails('{{ $item->id }}')">{{ $item->product->name }} {{ getProductAttributesFaster($item->product) }}</a>
					</td>
					<td>{{ $item->delivery_qty }} {{ $item->product->productUnit->unit_name }}</td>
					<td>
						<div class="row">
							<div class="col-md-6">
								<input type="date" name="date[{{ $item->id }}]" value="{{ date('Y-m-d') }}" class="form-control">
							</div>
							<div class="col-md-6">
								<input type="time" name="time[{{ $item->id }}]" value="{{ date('H:i:s') }}" class="form-control">
							</div>
						</div>
					</td>
					<td>
						<input type="number" name="costs[{{ $item->id }}]" step="0.01" value="0" class="form-control text-right cost-amounts" onchange="calculateTotal()" onkeyup="calculateTotal()" min="0">
					</td>
					<td>
						<input type="text" name="details[{{ $item->id }}]" class="form-control">
					</td>
					<td>
						<input type="file" name="attachments[{{ $item->id }}]" class="form-control">
					</td>
				</tr>
				@endforeach
			</tbody>
			<tfoot>
				<tr>
					<td colspan="4" class="text-right"><strong>Total Costs Amount ({{ $purchaseOrder->relQuotation->exchangeRate->currency->code }}):</strong></td>
					<td class="text-right"><strong id="total-cost-amount">0.00</strong></td>
					<td class="text-right"><strong></strong></td>
					<td class="text-right"><strong></strong></td>
				</tr>
			</tfoot>
		</table>
	</div>
</div>

<div class="row">
    <div class="col-md-9">
    	@include('payment', [
			'currency_id' => $purchaseOrder->relQuotation->exchangeRate->currency_id
		])
    </div>
    <div class="col-md-3 text-right pr-2 pt-4">
        <button type="submit" class="btn mt-2 btn-block btn-success btn-md mr-2"><i class="la la-save"></i>&nbsp;Submit Asset Costings</button>
    </div>
</div>
@else
<div class="row">
    <div class="col-md-12 pr-3">
    	<h3 class="text-danger text-center"><strong>No Asset found for costings!</strong></h3>
    </div>
</div>
@endif