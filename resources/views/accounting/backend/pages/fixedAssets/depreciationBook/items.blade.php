@if(isset($items[0]))
<div class="row">
    <div class="col-md-12 pr-3">
		<table class="table table-bordered table-striped">
			<thead>
				<tr>
					<th colspan="3" class="text-center">Asset Information</th>
					<th colspan="2" class="text-center">Depreciation</th>
				</tr>
				<tr>
					<th style="width: 35%">Product</th>
					<th style="width: 20%">Batch ID</th>
					<th style="width: 20%">Asset Code</th>
					<th style="width: 7.5%">Rate</th>
					<th style="width: 5%">Currency</th>
					<th style="width: 12.5%">Amount</th>
				</tr>
			</thead>
			<tbody>
				@php $total_depreciated = 0; @endphp 
				@foreach($items as $key => $item)
				@php
					$depreciated = \App\Models\FixedAssets\FixedAssetBatchItemDepreciation::where('fixed_asset_batch_item_id', $item->id)
					->when(strtotime($from) > 0 && strtotime($to) > 0, function($query) use($from, $to){
	                    return $query->where('from', $from)->where('to', $to);
	                })
	                ->sum('amount');
					$total_depreciated += $depreciated;
				@endphp
				<tr class="{{ $item->is_disposed == 1 ? 'text-danger' : '' }}">
					<td>
						{{ $item->batch->requisitionDeliveryItem->product->name }} {{ getProductAttributes($item->batch->requisitionDeliveryItem->product_id) }}
					</td>
					<td>
						{{ $item->batch->batch }}
					</td>
					<td>
						{{ $item->asset_code }}
					</td>
					<td class="text-right">
						{{ $item->batch->depreciation_rate }}%
					</td>
					<td class="text-center">{{ $item->batch->requisitionDeliveryItem->relRequisitionDelivery->relRequisition->purchaseOrders[0]->purchaseOrder->relQuotation->exchangeRate->currency->code }}</td>
					<td class="text-right">
						{{ systemDoubleValue($depreciated) }}
					</td>
				</tr>
				@endforeach
			</tbody>
			<tfoot>
				<tr>
					<td colspan="5" class="text-right"><strong>Total Depriciated Amount:</strong></td>
					<td class="text-right"><strong>{{ systemDoubleValue($total_depreciated) }}</strong></td>
				</tr>
			</tfoot>
		</table>
	</div>
</div>
@else
<div class="row">
    <div class="col-md-12 pr-3">
    	<h3 class="text-danger text-center"><strong>No depreciated Asset found!</strong></h3>
    </div>
</div>
@endif