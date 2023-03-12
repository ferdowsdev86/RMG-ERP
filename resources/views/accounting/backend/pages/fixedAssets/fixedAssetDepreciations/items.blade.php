<table class="table table-bordered table-striped">
	<thead>
		<tr>
			<th>Product</th>
			<th>Requisition</th>
			<th>Delivery</th>
			<th>Batch ID</th>
			<th>Asset Code</th>
		</tr>
	</thead>
	<tbody>
		@if(isset($items[0]))
		@foreach($items as $key => $item)
		<tr>
			<td>{{ $item->batch->requisitionDeliveryItem->product->name }} ({{ getProductAttributes($item->batch->requisitionDeliveryItem->product_id) }})</td>
			<td>{{ $item->batch->requisitionDeliveryItem->relRequisitionDelivery->relRequisition->reference_no }}</td>
			<td>{{ $item->batch->requisitionDeliveryItem->relRequisitionDelivery->reference_no }}</td>
			<td>{{ $item->batch->batch }}</td>
			<td>{{ $item->asset_code }}</td>
		</tr>
		@endforeach
		@endif
	</tbody>
</table>