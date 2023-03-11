<table class="table table-bordered table-striped">
	<thead>
		<tr>
			<th style="width: 17.5%">Product</th>
			<th style="width: 8%">Batch ID</th>
			<th style="width: 10%">Asset Code</th>
			<th style="width: 12.5%">Current User</th>
			<th style="width: 10%">Currency</th>
			<th style="width: 10%">Purchase Price</th>
			<th style="width: 12.5%">Depreciation Starts</th>
			<th style="width: 12.5%">Total Depreciation</th>
			<th style="width: 12%">Book Value</th>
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
			$currentUser = \App\Models\FixedAssets\FixedAssetBatchItemUser::where([
				'fixed_asset_batch_item_id' => $item->id,
				'is_taken' => 0
			])->orderBy('from', 'desc')->first();

			$assetValue = assetValue($item);

		    $depreciated = \App\Models\FixedAssets\FixedAssetBatchItemDepreciation::where('fixed_asset_batch_item_id', $item->id)
		    ->when($from, function($query) use($from){
		    	return $query->where('from', '>=', $from);
		    })
		    ->when($to, function($query) use($to){
		    	return $query->where('to', '<=', $to);
		    })
		    ->sum('amount');
		    $depreciatedForValue = \App\Models\FixedAssets\FixedAssetBatchItemDepreciation::where('fixed_asset_batch_item_id', $item->id)
		    ->when($to, function($query) use($to){
		    	return $query->where('to', '<=', $to);
		    })
		    ->sum('amount');
		    $current_value = $assetValue-$depreciatedForValue;

		    $total_price += $assetValue;
			$total_depreciated += $depreciated;
			$total_current_value += $current_value;
		@endphp
		<tr>
			<td>{{ $item->batch->requisitionDeliveryItem->product->name }} {{ getProductAttributes($item->batch->requisitionDeliveryItem->product_id) }}</td>
			<td>{{ $item->batch->batch }}</td>
			<td>{{ $item->asset_code }}</td>
			<td>
				{{ isset($currentUser->id) ? $currentUser->user->name.' ('.$currentUser->user->phone.')' : '' }}
			</td>
			<td class="text-center">{{ $item->batch->requisitionDeliveryItem->relRequisitionDelivery->relRequisition->purchaseOrders[0]->purchaseOrder->relQuotation->exchangeRate->currency->code }}</td>
			<td class="text-right">
				{{ $assetValue }}
			</td>
			<td class="text-center">
				{{ $item->batch->depreciation_start_date }}
			</td>
			<td class="text-right">
				{{ $depreciated }}
			</td>
			<td class="text-right">
				{{ $current_value }}
			</td>
		</tr>
		@endforeach
		@endif

		{{-- <tr>
			<td colspan="5" class="text-right"><strong>Total:</strong></td>
			<td class="text-right"><strong>{{ $total_price }}</strong></td>
			<td></td>
			<td class="text-right"><strong>{{ $total_depreciated }}</strong></td>
			<td class="text-right"><strong>{{ $total_current_value }}</strong></td>
		</tr> --}}
	</tbody>
</table>