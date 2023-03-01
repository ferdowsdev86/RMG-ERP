<hr class="mt-0 pt-0">
<table class="table table-bordered mb-3">
	<thead>
		<tr>
			<th>PO Date</th>
			<th>Supplier</th>
			<th>Reference</th>
			<th>Currency</th>
			<th>PO Amount</th>
			<th>GRN Amount</th>
			<th>Bill Amount</th>
			<th>Paid Amount</th>
		</tr>
	</thead>
	<tbody>
		<tr>
			<td>{{ isset($purchaseOrder->po_date) ? date('Y-m-d', strtotime($purchaseOrder->po_date)) : '' }}</td>
			<td>{{ isset($purchaseOrder->relQuotation->relSuppliers->name)?$purchaseOrder->relQuotation->relSuppliers->name.' ('.$purchaseOrder->relQuotation->relSuppliers->code.')':'' }}</td>
			<td>{{ $purchaseOrder->reference_no }}</td>
			<td>{{ $purchaseOrder->relQuotation->exchangeRate->currency->name }}</td>
			<td>{{ systemMoneyFormat($purchaseOrder->gross_price) }}</td>
			<td>
                {{ isset($purchaseOrder->relGoodsReceivedItemStockIn[0]) ? systemMoneyFormat($purchaseOrder->relGoodsReceivedItemStockIn->where('is_grn_complete', 'yes')->sum('total_amount')) : '' }}
			</td>
			<td>{{ $purchaseOrder->relPoAttachment->sum('bill_amount') > 0 ? systemMoneyFormat($purchaseOrder->relPoAttachment->sum('bill_amount')) : 'Not Updated Yet' }}</td>
			<td>{{ systemMoneyFormat($purchaseOrder->relSupplierPayments->sum('pay_amount')) }}</td>
		</tr>
	</tbody>
</table>

<h5><strong>#Bills</strong></h5>
<table class="table table-bordered mb-3">
	<thead>
		<tr>
			<th>#</th>
			<th>Bill Type</th>
			<th>Bill Number</th>
			<th>Remarks</th>
			<th>Invoice</th>
			<th>VAT Challan</th>
			<th>Bill Amount</th>
			<th>Status</th>
		</tr>
	</thead>
	<tbody>
		@if($purchaseOrder->relPoAttachment->count() > 0)
		@foreach($purchaseOrder->relPoAttachment as $key => $bill)
		<tr>
			<td class="text-center">{{ $key+1 }}</td>
			<td class="text-center">{{ ucwords($bill->bill_type) }}</td>
			<td class="text-center">{{ $bill->bill_number }}</td>
			<td class="text-center">{{ $bill->remarks }}</td>
			<td class="text-center">
                @if(!empty($bill->invoice_file))
                    <a href="{{ asset($bill->invoice_file) }}" target="__blank" class="btn btn-success btn-xs">
                        <i class="las la-eye">Invoice</i>
                    </a>
                @endif
			</td>
			<td class="text-center">
                @if(isset($bill->vat_challan_file))
                    <a href="{{ asset($bill->vat_challan_file) }}" target="_blank" class="btn btn-success btn-xs">
                        <i class="las la-eye">VAT</i>
                    </a>
                @endif
			</td>
			<td class="text-right">{{ systemMoneyFormat($bill->bill_amount) }}</td>
			<td class="text-center">
				<a class="btn btn-xs btn-{{ $bill->status == 'approved' ? 'success' : ($bill->status == 'halt' ? 'danger' : 'warning') }} text-white">{{ ucwords($bill->status) }}</a>
			</td>
		</tr>
		@endforeach
		@endif
	</tbody>
</table>