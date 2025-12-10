<div class="row">
    <div class="col-md-7">
        <table class="table table-borderless table-sm" style="width: 100%;">
            <tbody>
                <tr><td style="text-align: center;"><b style="font-size: 18px;">{{$bill->purchase_order->unit->hr_unit_name}}</b></td></tr>
                <tr>
                    <td style="text-align: center;">
                        <span style="border: 2px solid black;border-radius:5px;padding:5px 10px;font-weight:bold;">{{$bill->purchase_order->type == 1 ? 'Purchase Bill' : 'Service Bill' }}</span>
                    </td>
                </tr>
                <tr><td style="border-bottom: 1px dashed black;"></td></tr>
            </tbody>
        </table>
        <table class="table table-borderless table-sm" style="width: 100%;">
            <tbody>
                <tr>
                    <td style="padding: 0px 5px;"><b style="font-size:10px !important;">Supplier</b</td>
                    <td style="padding: 0px 5px;font-size:10px !important;" colspan="3"><b style="font-size:10px !important;">: </b>{{ $bill->local_supplier_id > 0 && isset($bill->IjoSupplier) ? $bill->IjoSupplier->name.' (Internal Job Order)' : $bill->supplier->name}}</td>
                </tr>
                <tr>
                    <td style="padding: 0px 5px;font-size:10px !important;"><b  style="font-size:10px !important;">Bill No.</b></td>
                    <td style="padding: 0px 5px;font-size:10px !important;"><b style="font-size:10px !important;">: </b>{{$bill->bill_no}}</td>
                    <td style="padding: 0px 5px;font-size:10px !important;text-align: right;"><b style="font-size:10px !important;">Bill Date:</b</td>
                    <td style="padding: 0px 5px;font-size:10px !important;text-align: right;">{{date('d-M-Y',strtotime($bill->bill_date))}}</td>
                </tr>
                <tr>
                    <td style="padding: 0px 5px;font-size:10px !important;"><b style="font-size:10px !important;">PO No.</b></td>
                    <td style="padding: 0px 5px;font-size:10px !important;"><b style="font-size:10px !important;">: </b><a href="javascript:void(0)" onclick="purchaseOrderDetails($(this))" class="font-weight-bold text-primary" style="font-size:10px !important;"
                        data-src="{{url('/pms/purchase/order-list/'.$bill->po_id.'/show').($bill->po_amend_id ? '?amend_id='.$bill->po_amend_id : '')}}">{{$bill->purchase_order->reference_no}}</a></td>
                    <td style="padding: 0px 5px;font-size:10px !important;text-align: right;"><b style="font-size:10px !important;">Requisition No.:</b></td>
                    <td style="padding: 0px 5px;font-size:10px !important;text-align: right;">{!! rtrim(implode(', ',collect($bill->purchase_order->purchaseOrderRequisitions)->map(function($q){
                        return '<a href="javascript:void(0)" data-src="'.route('pms.requisition.list.view.show',$q->requisition->id).'" style="text-decoration:none;font-size:10px !important;" class="font-weight-bold text-primary requisition m-1 rounded showRequistion">'. $q->requisition->reference_no .'</a>';
                    })->all()),', ') !!}</td>
                </tr>
                @if($bill->po_amend_id)
                <tr>
                    <td style="padding: 0px 5px;font-size:10px !important;"><b  style="font-size:10px !important;">Po Amend No.</b></td>
                    <td style="padding: 0px 5px;font-size:10px !important;"><b style="font-size:10px !important;">: </b>{{optional($bill->po_amend)->amend_no}}</td>
                    <td colspan="2"></td>
                </tr>
                @endif
            </tbody>
        </table>
        <table class="table table-bordered table-sm" style="width: 100%;">
            <thead>
                <tr>
                    <th style="text-align: center;font-size:10px !important;">SL</th>
                    @if($bill->purchase_order->type == 1)
                    <th style="text-align: center;font-size:10px !important;">GATE Ref. No</th>
                    <th style="text-align: center;font-size:10px !important;">GRN Ref. No</th>
                    <th style="text-align: center;font-size:10px !important;">GRN Date</th>
                    <th style="text-align: center;font-size:10px !important;">Challan No</th>
                    <th style="text-align: center;font-size:10px !important;">Challan File</th>
                    <th style="text-align: center;font-size:10px !important;">Challan Qty</th>
                    <th style="text-align: center;font-size:10px !important;">GRN Qty</th>
                    @else
                    <th style="text-align: center;font-size:10px !important;">Porduct</th>
                    <th style="text-align: center;font-size:10px !important;">Category</th>
                    @endif
                    <th style="text-align: center;font-size:10px !important;">Amount (BDT)</th>
                    <th style="text-align: center;font-size:10px !important;">Vat (BDT)</th>
                    @if($bill->purchase_order->type == 1)<th style="text-align: center;font-size:10px !important;">Transport Cost (BDT)</th>@endif
                    <th style="text-align: center;font-size:10px !important;">Subtotal (BDT)</th>
                </tr>
            </thead>
            <tbody>
                @if($bill->purchase_order->type == 1)
                    @if(!$bill->bill_grn->isEmpty())
                        @foreach ($bill->bill_grn as $key => $grn)
                            <tr>
                                <td style="text-align: center;font-size:10px !important;">{{$key+1}}</td>
                                <td style="text-align: center;font-size:10px !important;">{{$grn->reference_no}}</td>
                                <td style="text-align: center;font-size:10px !important;">{{$grn->grn_status == 1 ? $grn->grn_reference_no : ''}}</td>
                                <td style="text-align: center;font-size:10px !important;">{{$grn->grn_status == 1 ? date('d-M-Y h:i:s A',strtotime($grn->grn_date)) : ''}}</td>
                                <td style="text-align: center;font-size:10px !important;">{{$grn->challan}}</td>
                                <td style="text-align: centefont-size:10px !important;r;"><a href="{{asset($grn->challan_file)}}" target="_blank" class="btn {{$grn->challan_file ? 'btn-success' : 'btn-secondary' }} btn-sm"><i class="las la-file-invoice"></i></a></td>
                                <td style="text-align: center;font-size:10px !important;">{{$grn->relGoodsReceivedItems->sum('challan_qty') ?? 0}}</td>
                                <td style="text-align: center;font-size:10px !important;">{{$grn->grn_status == 1 ? $grn->relGoodsReceivedItems->sum('received_qty') : ''}}</td>
                                <td style="text-align: right;font-size:10px !important;">{{number_format($grn->total_price,2,'.',',')}}</td>
                                <td style="text-align: right;font-size:10px !important;">{{number_format($grn->vat,2,'.',',')}}</td>
                                <td style="text-align: right;font-size:10px !important;">{{number_format($grn->transport_cost,2,'.',',')}}</td>
                                <td style="text-align: right;font-size:10px !important;">{{number_format($grn->gross_price,2,'.',',')}}</td>
                            </tr>
                        @endforeach
                    @endif
                @else
                    @if(!$bill->purchase_order->relPurchaseOrderItems->isEmpty())
                        @foreach (($bill->po_amend_id ? collect($bill->purchase_order->relPurchaseOrderItems)->where('po_amend_id',$bill->po_amend_id) : $bill->purchase_order->relPurchaseOrderItems) as $key => $product)
                            <tr>
                                <td style="text-align: center;font-size:10px !important;">{{$key+1}}</td>
                                <td style="text-align: center;font-size:10px !important;">{{$product->relProduct->name}}</td>
                                <td style="text-align: center;font-size:10px !important;">{{$product->relProduct->category->name}}</td>
                                <td style="text-align: right;font-size:10px !important;">{{number_format($product->sub_total_price,2,'.',',')}}</td>
                                <td style="text-align: right;font-size:10px !important;">{{number_format($product->vat,2,'.',',')}}</td>
                                <td style="text-align: right;font-size:10px !important;">{{number_format($product->total_price,2,'.',',')}}</td>
                            </tr>
                        @endforeach
                    @endif
                @endif
            </tbody>
            <tfoot>
                <tr>
                    <td style="text-align: right;font-size:10px !important;" colspan="{{$bill->purchase_order->type == 1 ? 8 : 3}}"><b style="font-size:10px !important;">Total </b></td>
                    <td style="text-align: right;font-size:10px !important;"><b style="font-size:10px !important;">{{number_format($bill->sub_total_amount,2,'.',',')}}</b></td>
                    <td style="text-align: right;font-size:10px !important;"><b style="font-size:10px !important;">{{number_format($bill->vat_amount,2,'.',',')}}</b></td>
                    @if($bill->purchase_order->type == 1)
                    <td style="text-align: right;font-size:10px !important;"><b style="font-size:10px !important;">{{number_format($bill->transport_cost,2,'.',',')}}</b></td>
                    @endif
                    <td style="text-align: right;font-size:10px !important;"><b style="font-size:10px !important;">{{number_format($bill->bill_amount,2,'.',',')}}</b></td>
                </tr>
            </tfoot>
        </table>
        <table class="table table-borderless table-sm" style="width: 100%;margin-top:120px;">
            <tbody>
                <tr>
                    <td style="text-align: center;font-size:10px !important;">
                        <p style="font-size:10px !important;">{{$bill->creator->name}}</p>
                        <p style="width: 200px;border-top:1px dashed black;margin:0 auto;font-weight:bold;font-size:10px !important;">Submitted By</p>
                    </td>

                    <td style="text-align: center;font-size:10px !important;">
                        <p style="font-size:10px !important;">{{optional($bill->auditor)->name}}</p>
                        <p style="width: 200px;border-top:1px dashed black;margin:0 auto;font-weight:bold;font-size:10px !important;">Audited By</p>
                    </td>
                    @if($bill->audit_hod_id)
                    <td style="text-align: center;font-size:10px !important;">
                        <p style="font-size:10px !important;">{{$bill->auditor_head->name}}</p>
                        <p style="width: 200px;border-top:1px dashed black;margin:0 auto;font-weight:bold;font-size:10px !important;">Audit HOD</p>
                    </td>
                    @endif
                </tr>
            </tbody>
        </table>
    </div>
    <div class="col-md-5">
        <div class="container-fluid">
            <ul class="nav nav-tabs" id="myTab" role="tablist">
              <li class="nav-item">
                <a class="nav-link active" id="invoice-tab" data-toggle="tab" href="#invoice" role="tab" aria-controls="invoice" aria-selected="true">Invoice File</a>
              </li>
              <li class="nav-item">
                <a class="nav-link" id="vat-tab" data-toggle="tab" href="#vat" role="tab" aria-controls="vat" aria-selected="false">Vat File</a>
              </li>
            </ul>
            <div class="tab-content" id="myTabContent">
                <div class="tab-pane fade show active" id="invoice" role="tabpanel" aria-labelledby="invoice-tab">
                    @if($bill->invoice_file)
                        @php
                            $extension = pathinfo($bill->invoice_file, PATHINFO_EXTENSION)
                        @endphp
                        @if($extension == 'pdf')
                            <embed src="{{asset($bill->invoice_file)}}" style="width:100%;height:600px;" />
                        @else
                            <img src="{{asset($bill->invoice_file)}}" alt="Invoice File" style="width:100%;" />
                        @endif
                    @endif
                </div>
                <div class="tab-pane fade" id="vat" role="tabpanel" aria-labelledby="vat-tab">
                    @if($bill->vat_file)
                        @php
                            $extension = pathinfo($bill->vat_file, PATHINFO_EXTENSION)
                        @endphp
                        @if($extension == 'pdf')
                            <embed src="{{asset($bill->vat_file)}}" style="width:100%;height:600px;" />
                        @else
                            <img src="{{asset($bill->vat_file)}}" alt="Vat File" style="width:100%;" />
                        @endif
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
