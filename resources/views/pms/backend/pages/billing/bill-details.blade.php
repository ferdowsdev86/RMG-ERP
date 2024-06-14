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
                    <td style="padding: 0px 5px;"><b>Supplier</b</td>
                    <td style="padding: 0px 5px;" colspan="3"><b>: </b>{{$bill->supplier->name}}</td>
                </tr>
                <tr>
                    <td style="padding: 0px 5px;"><b>Bill No.</b></td>
                    <td style="padding: 0px 5px;"><b>: </b>{{$bill->bill_no}}</td>
                    <td style="padding: 0px 5px;text-align: right;"><b>Bill Date:</b</td>
                    <td style="padding: 0px 5px;text-align: right;">{{date('d-M-Y',strtotime($bill->bill_date))}}</td>
                </tr>
                <tr>
                    <td style="padding: 0px 5px;"><b>PO No.</b></td>
                    <td style="padding: 0px 5px;"><b>: </b><a href="javascript:void(0)" onclick="purchaseOrderDetails($(this))" class="font-weight-bold text-primary"
                        data-src="{{route('pms.purchase.order-list.show',$bill->po_id)}}">{{$bill->purchase_order->reference_no}}</a></td>
                    <td style="padding: 0px 5px;text-align: right;"><b>Requisition No.:</b></td>
                    <td style="padding: 0px 5px;text-align: right;">{!! rtrim(implode(', ',collect($bill->purchase_order->purchaseOrderRequisitions)->map(function($q){
                        return '<a href="javascript:void(0)" data-src="'.route('pms.requisition.list.view.show',$q->requisition->id).'" style="text-decoration:none;" class="font-weight-bold text-primary requisition m-1 rounded showRequistion">'. $q->requisition->reference_no .'</a>';
                    })->all()),', ') !!}</td>
                </tr>
            </tbody>
        </table>
        <table class="table table-bordered table-sm" style="width: 100%;">
            <thead>
                <tr>
                    <th style="text-align: center;">SL</th>
                    @if($bill->purchase_order->type == 1)
                    <th style="text-align: center;">GATE Ref. No</th>
                    <th style="text-align: center;">GRN Ref. No</th>
                    <th style="text-align: center;">GRN Date</th>
                    <th style="text-align: center;">Challan No</th>
                    <th style="text-align: center;">Challan File</th>
                    <th style="text-align: center;">Challan Qty</th>
                    <th style="text-align: center;">GRN Qty</th>
                    @else
                    <th style="text-align: center;">Porduct</th>
                    <th style="text-align: center;">Category</th>
                    @endif
                    <th style="text-align: center;">Amount (BDT)</th>
                    <th style="text-align: center;">Vat (BDT)</th>
                    <th style="text-align: center;">Subtotal (BDT)</th>
                </tr>
            </thead>
            <tbody>
                @if($bill->purchase_order->type == 1)
                    @if(!$bill->bill_grn->isEmpty())
                        @foreach ($bill->bill_grn as $key => $grn)
                            <tr>
                                <td style="text-align: center;">{{$key+1}}</td>
                                <td style="text-align: center;">{{$grn->reference_no}}</td>
                                <td style="text-align: center;">{{$grn->grn_status == 1 ? $grn->grn_reference_no : ''}}</td>
                                <td style="text-align: center;">{{$grn->grn_status == 1 ? date('d-M-Y h:i:s A',strtotime($grn->grn_date)) : ''}}</td>
                                <td style="text-align: center;">{{$grn->challan}}</td>
                                <td style="text-align: center;"><a href="{{asset($grn->challan_file)}}" target="_blank" class="btn {{$grn->challan_file ? 'btn-success' : 'btn-secondary' }} btn-sm"><i class="las la-file-invoice"></i></a></td>
                                <td style="text-align: center;">{{$grn->relGoodsReceivedItems->sum('challan_qty') ?? 0}}</td>
                                <td style="text-align: center;">{{$grn->grn_status == 1 ? $grn->relGoodsReceivedItems->sum('received_qty') : ''}}</td>
                                <td style="text-align: right;">{{number_format($grn->total_price,2,'.',',')}}</td>
                                <td style="text-align: right;">{{number_format($grn->vat,2,'.',',')}}</td>
                                <td style="text-align: right;">{{number_format($grn->gross_price,2,'.',',')}}</td>
                            </tr>
                        @endforeach
                    @endif
                @else
                @if(!$bill->purchase_order->relPurchaseOrderItems->isEmpty())
                    @foreach ($bill->purchase_order->relPurchaseOrderItems as $key => $product)
                        <tr>
                            <td style="text-align: center;">{{$key+1}}</td>
                            <td style="text-align: center;">{{$product->relProduct->name}}</td>
                            <td style="text-align: center;">{{$product->relProduct->category->name}}</td>
                            <td style="text-align: right;">{{number_format($product->sub_total_price,2,'.',',')}}</td>
                            <td style="text-align: right;">{{number_format($product->vat,2,'.',',')}}</td>
                            <td style="text-align: right;">{{number_format($product->total_price,2,'.',',')}}</td>
                        </tr>
                    @endforeach
                @endif
                @endif
            </tbody>
            <tfoot>
                <tr>
                    <td style="text-align: right;" colspan="{{$bill->purchase_order->type == 1 ? 8 : 3}}"><b>Total </b></td>
                    <td style="text-align: right;"><b>{{number_format($bill->sub_total_amount,2,'.',',')}}</b></td>
                    <td style="text-align: right;"><b>{{number_format($bill->vat_amount,2,'.',',')}}</b></td>
                    <td style="text-align: right;"><b>{{number_format($bill->bill_amount,2,'.',',')}}</b></td>
                </tr>
            </tfoot>
        </table>
        <table class="table table-borderless table-sm" style="width: 100%;margin-top:120px;">
            <tbody>
                <tr>
                    <td style="text-align: center;">
                        <p>{{$bill->creator->name}}</p>
                        <p style="width: 200px;border-top:1px dashed black;margin:0 auto;font-weight:bold;">Submitted By</p>
                    </td>

                    <td style="text-align: center;">
                        <p>{{optional($bill->auditor)->name}}</p>
                        <p style="width: 200px;border-top:1px dashed black;margin:0 auto;font-weight:bold;">Audited By</p>
                    </td>
                    @if($bill->audit_hod_id)
                    <td style="text-align: center;">
                        <p>{{$bill->auditor_head->name}}</p>
                        <p style="width: 200px;border-top:1px dashed black;margin:0 auto;font-weight:bold;">Audit HOD</p>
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
