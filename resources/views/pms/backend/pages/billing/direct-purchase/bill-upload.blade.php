
<div class="col-md-12">
    <div class="form-group">
        <div class="table-responsive ">
            <table class="table table-striped table-bordered table-head" cellspacing="0" width="100%" id="dataTable">
                <thead>
                    <tr class="text-center">
                        <th>{{__('GRN Reference')}}</th>
                        <th>{{__('GRN Date')}}</th>
                        <th>{{__('Challan No')}}</th>
                        <th>{{__('Po Qty')}}</th>
                        <th>{{__('GRN Qty')}}</th>
                        <th>{{__('Currency')}}</th>
                        {{-- <th>{{__('GRN Amount')}}</th> --}}
                        <th class="text-center">{{__('Bill Amount')}}</th>
                        <th>{{__('Receive Status')}}</th>
                    </tr>
                </thead>
                <tbody>

                    <tr>
                        <td>
                            <a class="text-primary" href="{{url('pms/grn-slip/'.$grn->id)}}" target="_blank" data-title="GRN Details">{{$grn->grn_reference_no}}
                            </a>
                        </td>
                        <td>
                            {{date('d-M-Y',strtotime($grn->received_date))}}
                        </td>
                        <td>
                            {{$grn->challan}}
                        </td>
                        <td class="text-center">{{isset($grn->relPurchaseOrder->relPurchaseOrderItems)? $grn->relPurchaseOrder->relPurchaseOrderItems->sum('qty'):0}}</td>
                        <td class="text-center">{{isset($grn->relGoodsReceivedItems)? $grn->relGoodsReceivedItems->sum('qty'):0}}</td>
                        <td class="text-center">{{ $grn->relPurchaseOrder->relQuotation->exchangeRate->currency->code }}</td>
                        <td class="text-right">
                            @if(!empty($grn->gross_price))
                            {{systemMoneyFormat($grn->gross_price)}}
                            @endif
                        </td>
                        {{-- <td class="text-center">Not Updated Yet</td> --}}
                        <td class="capitalize text-center">{{$grn->received_status}}</td>
                    </tr>
                    <tr>
                        <td colspan="6" class="text-right"><strong>Total Amount: ({{ $grn->relPurchaseOrder->relQuotation->exchangeRate->currency->code }})</strong></td>
                        <td class="text-right"> {{systemMoneyFormat($grn->gross_price)}}</td>
                        {{-- <td></td> --}}
                        <td></td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>

	<div class="row">
		<div class="col-md-6">
			<div class="form-group">
				<label for="bill_number"><strong>Bill Number</strong></label>
				<input type="text" name="bill_number" value="{{ isset($po_bill->bill_number) ? $po_bill->bill_number : '' }}" class="form-control">
			</div>
		</div>
		<div class="col-md-6">
			<div class="form-group">
				<label for="bill_amount"><strong>Bill Amount ({{ isset($po->relQuotation->exchangeRate->currency->code)?$po->relQuotation->exchangeRate->currency->code:'' }})</strong></label>
				<input type="text" name="bill_amount" value="{{ isset($po_bill->bill_amount) ? $po_bill->bill_amount : $billAmount }}" class="form-control text-right" id="sumOfBillAmount" readonly>
			</div>
		</div>
	</div>

</div>
<div class="col-md-12">
	<div class="form-group">
		<div class="form-line">
			{!! Form::label('invoice_file', 'Invoice File (Supported format ::jpeg,jpg,png,gif,pdf & file size max :: 5MB)', array('class' => 'col-form-label')) !!}

			<div style="position:relative;">
				<a class='btn btn-primary btn-xs font-10' href='javascript:;'>
					Choose File...
					<input name="invoice_file" type="file" style='position:absolute;z-index:2;top:0;left:0;filter: alpha(opacity=0);-ms-filter:"progid:DXImageTransform.Microsoft.Alpha(Opacity=0)";opacity:0;background-color:transparent;color:transparent;' size="40" onchange='$("#upload-file-info").html($(this).val());'>
				</a>
				&nbsp;
				<span class='label label-info' id="upload-file-info"></span>
			</div>

		</div>
	</div>
</div>

<div class="col-md-12">
	<div class="form-group">
		<div class="form-line">

			{!! Form::label('vat_challan_file', 'Vat Challan No (Supported format ::jpeg,jpg,png,gif,pdf & file size max :: 5MB)', array('class' => 'col-form-label')) !!}
			<div style="position:relative;">
				<a class='btn btn-success btn-xs font-10' href='javascript:;'>
					Choose File...
					<input name="vat_challan_file" type="file" style='position:absolute;z-index:2;top:0;left:0;filter: alpha(opacity=0);-ms-filter:"progid:DXImageTransform.Microsoft.Alpha(Opacity=0)";opacity:0;background-color:transparent;color:transparent;' size="40" onchange='$("#upload-vat-file-info").html($(this).val());'>
				</a>
				&nbsp;
				<span class='label label-success' id="upload-vat-file-info"></span>
			</div>
		</div>
	</div>
</div>

<input type="hidden" readonly required name="purchase_order_id" id="purchase_order_id" value="{{ $po->id }}">
