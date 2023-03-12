<table class="table table-bordered table-striped">
	<thead>
		<tr>
			<th style="width: 15%">Product</th>
			<th style="width: 10%">Requisition</th>
			<th style="width: 10%">Delivery</th>
			<th style="width: 7.5%">Batch ID</th>
			<th style="width: 7.5%">Asset Code</th>
			<th style="width: 15%">Current User</th>
			<th style="width: 10%">Options</th>
		</tr>
	</thead>
	<tbody>
		@if(isset($items[0]))
		@foreach($items as $key => $item)
		@php
			$currentUser = \App\Models\FixedAssets\FixedAssetBatchItemUser::where([
				'fixed_asset_batch_item_id' => $item->id,
				'is_taken' => 0
			])->orderBy('from', 'desc')->first();
		@endphp
		<tr>
			<td>{{ $item->batch->requisitionDeliveryItem->product->name }} {{ getProductAttributes($item->batch->requisitionDeliveryItem->product_id) }}</td>
			<td>{{ $item->batch->requisitionDeliveryItem->relRequisitionDelivery->relRequisition->reference_no }}</td>
			<td>{{ $item->batch->requisitionDeliveryItem->relRequisitionDelivery->reference_no }}</td>
			<td>{{ $item->batch->batch }}</td>
			<td>{{ $item->asset_code }}</td>
			<td>
				@if(isset($currentUser->id))
					<a class="text-primary" onclick="loadHistory('{{ $item->id }}', '{{ $item->asset_code }}')">
						{{ $currentUser->user->name.' ('.$currentUser->user->phone.')' }}
					</a>
				@else
					Not Distributed
				@endif
			</td>
			<td class="text-center">
				<a class="btn btn-xs btn-success" onclick="inspectItem('{{ $item->id }}', '{{ $item->asset_code }}')"><i class="las la-check-double"></i>&nbsp;Inspect</a>
				<a class="btn btn-xs btn-primary" onclick="inspectionHistory('{{ $item->id }}', '{{ $item->asset_code }}')"><i class="las la-file-medical-alt"></i>&nbsp;History</a>
			</td>
		</tr>
		@endforeach
		@endif
	</tbody>
</table>