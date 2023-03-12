<div class="row">
	<div class="col-md-12">
		<table class="table table-bordered table-striped">
			<thead>
				<tr>
					<th style="width: 3.5%" class="text-center"><i class="fa fa-check"></i></th>
					<th style="width: 17.5%">Asset</th>
					<th style="width: 5%">Currency</th>
					<th style="width: 10%">
						<small><strong>Purchase Price</strong></small>
					</th>
					<th style="width: 10%">Depreciated</th>
					<th style="width: 10%">Book Value</th>
					<th style="width: 10%">Disposal Type</th>
					<th style="width: 10%">Disposal Date</th>
					<th style="width: 10%">Disposal Amount</th>
					<th style="width: 15%">Remarks</th>
				</tr>
			</thead>
			<tbody>
				@php
					$total_price = 0;
					$total_depreciated = 0;
					$total_current_value = 0;
				@endphp
				@if(isset($items[0]))
				@foreach($items as $key => $item)
				@php
					$assetValue = assetValue($item);

				    $depreciated = $item->depreciations->sum('amount');
				    $current_value = $assetValue-$depreciated;

				    $total_price += $assetValue;
					$total_depreciated += $depreciated;
					$total_current_value += $current_value;
				@endphp
				<tr>
					<td class="text-center">
						<input type="checkbox" class="item-checkboxes" onchange="calculateDisposalAmount()" name="items[]" value="{{ $item->id }}">
					</td>
					<td>
						<ul class="mb-0">
						    <li><strong>Product:</strong> {{ $item->batch->requisitionDeliveryItem->product->name }} {{ getProductAttributesFaster($item->batch->requisitionDeliveryItem->product) }}</li>
						    <li><strong>Batch:</strong> {{ $item->batch->batch }}</li>
						    <li><strong>Asset Code:</strong> {{ $item->asset_code }}</li>
						    <li><strong>Current Location:</strong> {{ isset($item->currentUser->id) ? ($item->currentUser->fixedAssetLocation ? $item->currentUser->fixedAssetLocation->name : '') : '' }}</li>
						    <li><strong>Current User:</strong> {{ isset($item->currentUser->id) ? ($item->currentUser->user ? $item->currentUser->user->name.' ('.$item->currentUser->user->phone.')' : '') : '' }}</li>
						</ul>
					</td>
					<td class="text-center">{{ $item->batch->requisitionDeliveryItem->relRequisitionDelivery->relRequisition->purchaseOrders[0]->purchaseOrder->relQuotation->exchangeRate->currency->code }}</td>
					<td class="text-right">
						{{ $assetValue }}
					</td>
					<td class="text-right">
						{{ $depreciated }}
					</td>
					<td class="text-right">
						{{ $current_value }}
					</td>
					<td class="text-right">
						<select name="disposal_type[{{ $item->id }}]" class="form-control">
							<option value="disposed">Disposal</option>
							<option value="sold">Sale</option>
						</select>
					</td>
					<td class="text-right">
						<input type="date" name="disposed_at[{{ $item->id }}]" value="{{ date('Y-m-d') }}" class="form-control">
					</td>
					<td class="text-right">
						<input type="number" name="disposal_amount[{{ $item->id }}]" min="0" value="0.0000" step="0.0001" class="form-control disposal-amounts text-right" onkeyup="calculateDisposalAmount()" onchange="calculateDisposalAmount()">
					</td>
					<td class="text-right">
						<textarea name="remarks[{{ $item->id }}]" class="form-control" style="resize: none"></textarea>
					</td>
				</tr>
				@endforeach
				@endif

				<tr>
					<td colspan="3" class="text-right"><strong>Total:</strong></td>
					<td class="text-right"><strong>{{ $total_price }}</strong></td>
					<td class="text-right"><strong>{{ $total_depreciated }}</strong></td>
					<td class="text-right"><strong>{{ $total_current_value }}</strong></td>
					<td class="text-right"></td>
					<td class="text-right"></td>
					<td class="text-right"><strong id="total-disposal-amount"></strong></td>
					<td class="text-right"></td>
				</tr>
			</tbody>
		</table>
	</div>
</div>

<div class="row mt-3">
	<div class="col-md-10">
		@include('payment', [
			'currency_id' => $currency_id
		])
	</div>
	<div class="col-md-2 pt-4">
		<button type="submit" class="mt-2 btn btn-md btn-block btn-success pull-right"><i class="las la-dumpster-fire"></i>&nbsp;Process Disposal</button>
	</div>
</div>
