<table class="table table-bordered table-striped">
	<thead>
		<tr>
			<th style="width: 15%">Asset</th>
			<th style="width: 5%">Currency</th>
			<th style="width: 10%">Purchase Price</th>
			<th style="width: 7.5%">Depreciated</th>
			<th style="width: 10%">Book Value</th>
			<th style="width: 10%">Disposal Type</th>
			<th style="width: 10%">Disposal Date</th>
			<th style="width: 12.5%">Disposal Amount</th>
			<th style="width: 10%">Gain / Loss</th>
			<th style="width: 10%">Remarks</th>
		</tr>
	</thead>
	<tbody>
		@php
			$total_price = 0;
			$total_depreciated = 0;
			$total_current_value = 0;
			$total_gain_loss = 0;
		@endphp
		@if(isset($items[0]))
		@foreach($items as $key => $item)
		@php
			$currentUser = \App\Models\FixedAssets\FixedAssetBatchItemUser::where([
				'fixed_asset_batch_item_id' => $item->id,
				'is_taken' => 0
			])->orderBy('from', 'desc')->first();

			$assetValue = assetValue($item);

		    $depreciated = $item->depreciations->sum('amount');
		    $current_value = $assetValue-$depreciated;
		    $gain_loss = $assetValue-($depreciated+$item->disposal_amount);

		    $total_price += $assetValue;
			$total_depreciated += $depreciated;
			$total_current_value += $current_value;
			$total_gain_loss += $gain_loss;
		@endphp
		<tr>
			<td>
				<ul class="mb-0 pl-3">
				    <li><strong>Product:</strong> {{ $item->batch->requisitionDeliveryItem->product->name }} {{ getProductAttributes($item->batch->requisitionDeliveryItem->product_id) }}</li>
				    <li><strong>Batch:</strong> {{ $item->batch->batch }}</li>
				    <li><strong>Asset Code:</strong> {{ $item->asset_code }}</li>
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
			<td class="text-center">
				{{ ucwords($item->disposal_type) }}
			</td>
			<td class="text-center">
				{{ $item->disposed_at }}
			</td>
			<td class="text-right">
				{{ $item->disposal_amount }}
			</td>
			<td class="text-right {{ $item->gain_loss == 'gain' ? 'text-success' : 'text-danger' }}">
				{{ ($gain_loss) < 0 ? ($gain_loss)*(-1) : ($gain_loss) }}
			</td>
			<td class="text-right">
				{{ $item->disposal_remarks }}
			</td>
		</tr>
		@endforeach
		@endif

		<tr>
			<td class="text-right" colspan="2"><strong>Total:</strong></td>
			<td class="text-right"><strong>{{ $total_price }}</strong></td>
			<td class="text-right"><strong>{{ $total_depreciated }}</strong></td>
			<td class="text-right"><strong>{{ $total_current_value }}</strong></td>
			<td class="text-right"></td>
			<td class="text-right"></td>
			<td class="text-right"><strong>{{ $items->sum('disposal_amount') }}</strong></td>
			<td class="text-right {{ $total_gain_loss < 0 ? 'text-success' : 'text-danger' }}">
				{{ ($total_gain_loss) < 0 ? ($total_gain_loss)*(-1) : ($total_gain_loss) }}
			</td>
			<td></td>
		</tr>
	</tbody>
</table>
