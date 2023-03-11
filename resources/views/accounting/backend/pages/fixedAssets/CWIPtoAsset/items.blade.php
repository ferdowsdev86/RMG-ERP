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
					<th style="width: 5%">Currency</th>
					<th style="width: 10%">Item Total</th>
					<th style="width: 10%">Total Costs</th>
					<th style="width: 10%">Total Asset Value</th>
					<th style="width: 25%">Assigned User</th>
					<th style="width: 10%">Assigning From</th>
				</tr>
			</thead>
			<tbody>
				@foreach($items as $key => $item)
				@php
				    $unit_price = 0;
				    $vat_percentage = 0;

					$purchaseOrders = $item->relRequisitionDelivery->relRequisition->purchaseOrders;
				    if($purchaseOrders->count() > 0){
				        foreach ($purchaseOrders as $po) {
				            $purchaseOrderItem = $po->purchaseOrder->relPurchaseOrderItems->where('product_id', $item->product_id)->first();
				            if(isset($purchaseOrderItem->id)){
				                $unit_price = $purchaseOrderItem->unit_price;
				            }

				            $quotationsItem = $po->purchaseOrder->relQuotation->relQuotationItems->where('product_id', $item->product_id)->first();
				            if(isset($quotationsItem->id)){
				                $vat_percentage = $quotationsItem->vat_percentage;
				            }
				        }
				    }

					$total = ($unit_price*$item->delivery_qty);
					$total_price = ($total+($vat_percentage > 0 ? $total*($vat_percentage/100) : 0));
				@endphp
				<tr>
					<td class="text-center">
						<input type="checkbox" name="products[]" class="choose-products" value="{{ $item->id }}" checked onchange="calculateTotal()">
					</td>
					<td>
						{{ $item->product->name }} {{ getProductAttributesFaster($item->product) }}
					</td>
					<td>{{ $item->delivery_qty }} {{ $item->product->productUnit->unit_name }}</td>
					<td class="text-center">{{ $purchaseOrder->relQuotation->exchangeRate->currency->code }}</td>
					<td class="text-right item-amount">{{ systemMoneyFormat($total_price) }}</td>
					<td class="text-right cost-amount">{{ systemMoneyFormat($item->assetCostingEntries->sum('cost')) }}</td>
					<td class="text-right asset-value">{{ systemMoneyFormat($total_price+$item->assetCostingEntries->sum('cost')) }}</td>
					<td>
						<select name="user_id[{{ $item->id }}]" class="form-control users">
							@foreach($users as $key => $user)
							<option value="{{ $user->id }}">{{ $user->name }} ({{ $user->phone }})</option>
							@endforeach
						</select>
					</td>
					<td>
						<input type="date" name="date[{{ $item->id }}]" value="{{ date('Y-m-d') }}" class="form-control">
					</td>
				</tr>
				@endforeach
			</tbody>
			<tfoot>
				<tr>
					<td colspan="4" class="text-right"><strong>Total:</strong></td>
					<td class="text-right"><strong id="total-item-amount" class="mask-money">0.00</strong></td>
					<td class="text-right"><strong id="total-cost-amount" class="mask-money">0.00</strong></td>
					<td class="text-right"><strong id="total-asset-value" class="mask-money">0.00</strong></td>
					<td class="text-right"></td>
					<td class="text-right"></td>
				</tr>
			</tfoot>
		</table>
	</div>
</div>

<div class="row">
    <div class="col-md-12 text-right pr-2 pt-4">
        <button type="submit" class="btn btn-success btn-md mr-2"><i class="la la-save"></i>&nbsp;Convert CWIP to Asset</button>
    </div>
</div>
@else
<div class="row">
    <div class="col-md-12 pr-3">
    	<h3 class="text-danger text-center"><strong>No Asset found to shift to asset!</strong></h3>
    </div>
</div>
@endif


<script type="text/javascript">
	$('.users').select2();
	$('.mask-money').maskMoney();
</script>