@php
$directPurchase = ($purchaseOrder->relQuotation->type == "direct-purchase" ? true : false);
$corporateAddress = \App\Models\PmsModels\SupplierAddress::where(['supplier_id' =>
isset($purchaseOrder->relQuotation->relSuppliers->sup_id) ?
$purchaseOrder->relQuotation->relSuppliers->sup_id : 0, 'type' => 'corporate'])->first();
$contactPersonSales = \App\Models\PmsModels\SupplierContactPerson::where(['supplier_id' =>
isset($purchaseOrder->relQuotation->relSuppliers->sup_id) ?
$purchaseOrder->relQuotation->relSuppliers->sup_id : 0, 'type' => 'sales'])->first();
$getUnitName = getUnitCode($purchaseOrder->id);
// dd($deliveryContact);
if ((int)$purchaseOrder->project_id > 0) { // pmd
    $firstPageMarginTop = '4.55in';
} else {
    $firstPageMarginTop = '4.55in';
}
$employeeInfo = !is_null($deliveryContact) ? \App\Models\Employee::where('associate_id',$deliveryContact->associate_id)->first() : null;
@endphp

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>{{ $directPurchase ? 'Direct Purchase' : 'Purchase Order' }} {{ $purchaseOrder->id }}</title>
    <style>
        @page {
            margin-top: 2.55in;
            margin-bottom: 1.25in;
            header: page-header-every;
            footer: page-footer;
            background: url("assets/idcard/letterhead/{{$getUnitName}}.png") no-repeat 0 0;
            background-image-resize: 6;
        }
        
        @page :first {
            margin-top: {{ $firstPageMarginTop }};
            header: page-header-first;
            /* margin-bottom: 1.25in; */
        }

        html, body, p {
            font-size: 12px !important;
            color: #000000;
        }

        table {
            width: 100% !important;
            border-spacing: 0px !important;
            margin-top: 10px !important;
            margin-bottom: 15px !important;
        }

        table td {
            padding-top: 1px !important;
            padding-bottom: 1px !important;
            padding-left: 7px !important;
            padding-right: 7px !important;
        }

        .table-bordered {
            border-collapse: collapse;
        }

        .table-bordered td {
            border: 1px solid #000000;
            padding: 5px;
        }

        .table-bordered tr:first-child td {
            border-top: 0;
        }

        .table-bordered tr td:first-child {
            border-left: 0;
        }

        .table-bordered tr:last-child td {
            border-bottom: 0;
        }

        .table-bordered tr td:last-child {
            border-right: 0;
        }

        .text-right {
            text-align: right !important;
        }

        .text-center {
            text-align: center !important;
        }

        /* Critical fix: Push body content down to avoid overlap with repeating header */
        .body-content {
            margin-top: 60px !important;  /* Adjust 50px–80px if needed */
        }
    </style>
</head>
<body>

{{-- <htmlpageheader name="page-header">
    @if(!$directPurchase)
    <div style="padding-top: 80px;">
        <h2><strong>Purchase Order</strong></h2>
    </div>
    @endif

    <!-- Repeating Header Table -->
    <table class="table table-bordered">
        <tbody>
            <tr>
                <td style="width: 50% !important;">
                    @if($directPurchase)
                    <h2 class="mb-0"><strong>Internal Job Order</strong></h2>
                    @else
                    <h5 class="mb-0">
                        <strong>Vendor Name:&nbsp;{{isset($purchaseOrder->relQuotation->relSuppliers->sup_name) ? $purchaseOrder->relQuotation->relSuppliers->sup_name.' ('.$purchaseOrder->relQuotation->relSuppliers->sup_code.')' : ''}}</strong>
                    </h5>
                    @endif
                </td>
                <td style="width: 50% !important; text-align: right !important;">
                    @if($purchaseOrder->project_id > 0)
                    {!! printProjectBarcode($purchaseOrder->reference_no, 'float: right !important') !!}
                    @else
                    {!! printBarcode($purchaseOrder->reference_no, 'float: right !important') !!}
                    @endif
                </td>
            </tr>
        </tbody>
    </table>
    
</htmlpageheader>

<htmlpagefooter name="page-footer">
    <table class="table-bordered">
        <tbody>
            <tr>
                <td colspan="2" style="text-align: right; border: none !important;">
                    {{ $directPurchase ? 'IJO Approved' : 'PO Issued' }} by
                    <strong>{{ $purchaseOrder->creator->name ?? 'System' }}, Time & Date:
                        {{ date('g.i a, d.m.Y', strtotime($purchaseOrder->created_at)) }}</strong>
                </td>
            </tr>
            <tr style="border: none !important;">
                <td style="height: 50px; border: none !important;"></td>
                <td style="height: 50px; border: none !important;"></td>
            </tr>
            <tr>
                <td colspan="2" style="text-align: right; border: none !important;"></td>
            </tr>
        </tbody>
    </table>
</htmlpagefooter> --}}


{{-- <table class="table table-bordered">
    <tbody>
        @if($directPurchase)
        <tr>
            <td style="width: 50% !important; font-size: 14px !important;">
                {{ $directPurchase ? 'IJO' : 'PO' }} Ref. No:&nbsp;{{ $purchaseOrder->reference_no }}
                <br />
                {{ $directPurchase ? 'IJO' : 'PO' }} Date:&nbsp;{{ date('jS F Y', strtotime($purchaseOrder->po_date)) }}
                <br />
                {{ $directPurchase ? 'Estimate' : 'Quotation' }} Ref. No:&nbsp;{{ isset($purchaseOrder->relQuotation->id) ? $purchaseOrder->relQuotation->reference_no : '' }}
            </td>
            <td style="width: 50% !important; font-size: 14px !important;" class="text-right">
                Delivery Location:&nbsp;{{isset($purchaseOrder->Unit->hr_unit_name)?$purchaseOrder->Unit->hr_unit_name:''}}
                <div>{!! isset($purchaseOrder->Unit->hr_unit_address)?$purchaseOrder->Unit->hr_unit_address:'' !!}</div>
            </td>
        </tr>
        @else
        <tr>
            <td style="width: 50% !important; font-size: 14px !important;">
                Address:&nbsp; 
                @if(isset($corporateAddress->id))
                {{ $corporateAddress->village.' '.$corporateAddress->road.', '.$corporateAddress->city.'-'.$corporateAddress->zip.', '.$corporateAddress->country }}
                <br />
                {{ $corporateAddress->adddress ?? '' }}
                @endif
            </td>
            <td style="width: 50% !important; font-size: 14px !important;" class="text-right">
                PO Ref. No:&nbsp;{{ $purchaseOrder->reference_no }}
                <br />
                @if($amend_data)
                Amend No.:&nbsp; {{$amend_data->amend_no}}
                <br/>
                @endif
                PO Date:&nbsp;{{ date('jS F Y', strtotime($purchaseOrder->po_date)) }}
                <br />
                Quotation Ref. No:&nbsp;{{ isset($purchaseOrder->relQuotation->reference_no) ? $purchaseOrder->relQuotation->reference_no : '' }}
                <br />
                Requisition Ref. No:&nbsp;{{ $requisition_no ?? '' }}
            </td>
        </tr>
        <tr>
            <td style="width: 50% !important; font-size: 14px !important;">
                Attention:&nbsp; 
                @if(isset($contactPersonSales->id))
                {{ $contactPersonSales->name.', '.$contactPersonSales->designation }},
                <br />
                Mobile:&nbsp;{{ $contactPersonSales->mobile ?? '' }},
                <br />
                Mail:&nbsp;{{ $contactPersonSales->email ?? '' }}
                @endif
            </td>
            <td style="width: 50% !important; font-size: 14px !important;" class="text-right">
                Delivery Location:&nbsp;{{isset($purchaseOrder->Unit->hr_unit_name)?$purchaseOrder->Unit->hr_unit_name:''}}
                <div>{!! isset($purchaseOrder->Unit->hr_unit_address)?$purchaseOrder->Unit->hr_unit_address:'' !!}</div>
            </td>
        </tr>
        @endif

    <div class="container">

        <table class="table table-bordered">
            <tbody>
                <tr>

                    <td style="width: 50% !important;">
                        @if($directPurchase)
                        <h2 class="mb-0"><strong>Internal Job Order</strong></h2>
                        @else

                        <h5 class="mb-0">
                            <strong>Vendor Name:&nbsp;{{isset($purchaseOrder->relQuotation->relSuppliers->sup_name) ? $purchaseOrder->relQuotation->relSuppliers->sup_name.' ('.$purchaseOrder->relQuotation->relSuppliers->sup_code.')' : ''}}</strong>
                        </h5>
                        @endif
                    </td>
                    <td style="width: 50% !important; text-align: right !important;">
                        @if($purchaseOrder->project_id > 0)
                        {!! printProjectBarcode($purchaseOrder->reference_no, 'float: right !important') !!}
                        @else
                        {!! printBarcode($purchaseOrder->reference_no, 'float: right !important') !!}
                        @endif

                    </td>
                </tr>

                @if($directPurchase)
                <tr>
                    <td style="width: 50% !important; font-size: 14px !important;">
                        {{ $directPurchase ? 'IJO' : 'PO' }} Ref. No:&nbsp;{{ $purchaseOrder->reference_no }}

                        <br />
                        {{ $directPurchase ? 'IJO' : 'PO' }}
                        Date:&nbsp;{{ date('jS F Y', strtotime($purchaseOrder->po_date)) }}
                        <br />
                        {{ $directPurchase ? 'Estimate' : 'Quotation' }} Ref.
                        No:&nbsp;{{ isset($purchaseOrder->relQuotation->id) ? $purchaseOrder->relQuotation->reference_no : '' }}
                    </td>
                    <td style="width: 50% !important; font-size: 14px !important;" class="text-right">
                        Delivery Location:&nbsp;
                        {{isset($purchaseOrder->Unit->hr_unit_name)?$purchaseOrder->Unit->hr_unit_name:''}}
                        <div>
                            {!! isset($purchaseOrder->Unit->hr_unit_address)?$purchaseOrder->Unit->hr_unit_address:''
                            !!}
                        </div>
                    </td>
                </tr>
                @else
                    {{ makePaymentTermsString($purchaseOrder->relQuotation->supplier_payment_terms_id ?? null) }}
                @endif
            </td>
            <td style="width: 50% !important; font-size: 14px !important;" class="text-right">
                @if($purchaseOrder->receiver_id)
                Delivery Contact:&nbsp;{{optional($purchaseOrder->receiver)->name}} <br> 
                Mobile: {{optional($purchaseOrder->receiver->employee)->as_contact}} <br>
                Mail: {{optional($purchaseOrder->receiver)->email}}
                @else
                Delivery Contact: <br> Mobile: <br> Mail:
                @endif
            </td>
        </tr>

        <tr>
            <td style="width: 50% !important; font-size: 14px !important; font-weight: bold !important;">
                Delivery Date:&nbsp;
                <strong>{{ isset($purchaseOrder->relQuotation->delivery_date) ? date('jS F Y', strtotime($purchaseOrder->relQuotation->delivery_date)) : '' }}</strong>
            </td>
            <td style="width: 50% !important; font-size: 14px !important; font-weight: bold !important;">
                Currency:&nbsp;
                <strong>
                    {{ isset($purchaseOrder->relQuotation->exchangeRate->currency->name)?$purchaseOrder->relQuotation->exchangeRate->currency->name:'' }}
                    ({{ isset($purchaseOrder->relQuotation->exchangeRate->currency->code)?$purchaseOrder->relQuotation->exchangeRate->currency->code:'' }})
                </strong>
            </td>
        </tr>

        @if(!empty($purchaseOrder->project_id))
        <tr><td colspan="2"><b>Project Name: </b>{{optional($purchaseOrder->project)->name}}</td></tr>
        @endif
    </tbody>
</table> --}}

<!-- Header that appears on EVERY page (only top row) -->
<htmlpageheader name="page-header-every">
    @if(!$directPurchase)
    <div style="padding-top: 80px;">
        <h2><strong>Purchase Order</strong></h2>
    </div>
    @endif

    <table class="table table-bordered">
        <tbody>
            <tr>
                <td style="width: 50% !important;">
                    @if($directPurchase)
                    <h2 class="mb-0"><strong>Internal Job Order</strong></h2>
                    @else
                    <h5 class="mb-0">
                        <strong>Vendor Name:&nbsp;{{isset($purchaseOrder->relQuotation->relSuppliers->sup_name) ? $purchaseOrder->relQuotation->relSuppliers->sup_name.' ('.$purchaseOrder->relQuotation->relSuppliers->sup_code.')' : ''}}</strong>
                    </h5>
                    @endif
                </td>
                <td style="width: 50% !important; text-align: right !important;">
                    @if($purchaseOrder->project_id > 0)
                    {!! printProjectBarcode($purchaseOrder->reference_no, 'float: right !important') !!}
                    @else
                    {!! printBarcode($purchaseOrder->reference_no, 'float: right !important') !!}
                    @endif
                </td>
            </tr>
        </tbody>
    </table>
</htmlpageheader>

<!-- Header that appears ONLY on FIRST page (all other details) -->
<htmlpageheader name="page-header-first">
    @if(!$directPurchase)
    <div style="padding-top: 80px;">
        <h2><strong>Purchase Order</strong></h2>
    </div>
    @endif

    <table class="table table-bordered">
        <tbody>
            <!-- Top row (same as every page) -->
            <tr>
                <td style="width: 50% !important;">
                    @if($directPurchase)
                    <h2 class="mb-0"><strong>Internal Job Order</strong></h2>
                    @else
                    <h5 class="mb-0">
                        <strong>Vendor Name:&nbsp;{{isset($purchaseOrder->relQuotation->relSuppliers->sup_name) ? $purchaseOrder->relQuotation->relSuppliers->sup_name.' ('.$purchaseOrder->relQuotation->relSuppliers->sup_code.')' : ''}}</strong>
                    </h5>
                    @endif
                </td>
                <td style="width: 50% !important; text-align: right !important;">
                    @if($purchaseOrder->project_id > 0)
                    {!! printProjectBarcode($purchaseOrder->reference_no, 'float: right !important') !!}
                    @else
                    {!! printBarcode($purchaseOrder->reference_no, 'float: right !important') !!}
                    @endif
                </td>
            </tr>

            <!-- All other rows - only on first page -->
            @if($directPurchase)
            <tr>
                <td style="width: 50% !important; font-size: 14px !important;">
                    {{ $directPurchase ? 'IJO' : 'PO' }} Ref. No:&nbsp;{{ $purchaseOrder->reference_no }}
                    <br />
                    {{ $directPurchase ? 'IJO' : 'PO' }} Date:&nbsp;{{ date('jS F Y', strtotime($purchaseOrder->po_date)) }}
                    <br />
                    {{ $directPurchase ? 'Estimate' : 'Quotation' }} Ref. No:&nbsp;{{ isset($purchaseOrder->relQuotation->id) ? $purchaseOrder->relQuotation->reference_no : '' }}
                </td>
                <td style="width: 50% !important; font-size: 14px !important;" class="text-right">
                    Delivery Location:&nbsp;{{isset($purchaseOrder->Unit->hr_unit_name)?$purchaseOrder->Unit->hr_unit_name:''}}
                    <div>{!! isset($purchaseOrder->Unit->hr_unit_address)?$purchaseOrder->Unit->hr_unit_address:'' !!}</div>
                </td>
            </tr>
            @else
            <tr>
                <td style="width: 50% !important; font-size: 14px !important;">
                    Address:&nbsp; 
                    @if(isset($corporateAddress->id))
                    {{ $corporateAddress->village.' '.$corporateAddress->road.', '.$corporateAddress->city.'-'.$corporateAddress->zip.', '.$corporateAddress->country }}
                    <br />
                    {{ $corporateAddress->adddress ?? '' }}
                    @endif
                </td>
                <td style="width: 50% !important; font-size: 14px !important;" class="text-right">
                    PO Ref. No:&nbsp;{{ $purchaseOrder->reference_no }}
                    <br />
                    @if($amend_data)
                    Amend No.:&nbsp; {{$amend_data->amend_no}}
                    <br/>
                    @endif
                    PO Date:&nbsp;{{ date('jS F Y', strtotime($purchaseOrder->po_date)) }}
                    <br />
                    Quotation Ref. No:&nbsp;{{ isset($purchaseOrder->relQuotation->reference_no) ? $purchaseOrder->relQuotation->reference_no : '' }}
                    <br />
                    Requisition Ref. No:&nbsp;{{ $requisition_no ?? '' }}
                </td>
            </tr>
            <tr>
                <td style="width: 50% !important; font-size: 14px !important;">
                    Attention:&nbsp; 
                    @if(isset($contactPersonSales->id))
                    {{ $contactPersonSales->name.', '.$contactPersonSales->designation }},
                    <br />
                    Mobile:&nbsp;{{ $contactPersonSales->mobile ?? '' }},
                    <br />
                    Mail:&nbsp;{{ $contactPersonSales->email ?? '' }}
                    @endif
                </td>
                <td style="width: 50% !important; font-size: 14px !important;" class="text-right">
                    Delivery Location:&nbsp;{{isset($purchaseOrder->Unit->hr_unit_name)?$purchaseOrder->Unit->hr_unit_name:''}}
                    <div>{!! isset($purchaseOrder->Unit->hr_unit_address)?$purchaseOrder->Unit->hr_unit_address:'' !!}</div>
                </td>
            </tr>
            @endif

            <tr>
                <td style="width: 50% !important; font-size: 14px !important; font-weight: bold !important;">
                    <strong>Payment Mode:&nbsp;</strong><br>
                    @if(count($payment_terms) > 0)
                        @foreach($payment_terms as $payment_term)
                            - {{ $payment_term->notes ?? '' }}<br>
                        @endforeach
                    @else
                        {{ makePaymentTermsString($purchaseOrder->relQuotation->supplier_payment_terms_id ?? null) }}
                    @endif
                </td>
                <td style="width: 50% !important; font-size: 14px !important;" class="text-right">
                    @if($purchaseOrder->receiver_id)
                    Delivery Contact:&nbsp;{{optional($purchaseOrder->receiver)->name}} <br> 
                    Mobile: {{optional($purchaseOrder->receiver->employee)->as_contact}} <br>
                    Mail: {{optional($purchaseOrder->receiver)->email}}
                    @else
                    Delivery Contact: <br> Mobile: <br> Mail:
                    @endif
                </td>
            </tr>

            <tr>
                <td style="width: 50% !important; font-size: 14px !important; font-weight: bold !important;">
                    Delivery Date:&nbsp;
                    <strong>{{ isset($purchaseOrder->relQuotation->delivery_date) ? date('jS F Y', strtotime($purchaseOrder->relQuotation->delivery_date)) : '' }}</strong>
                </td>
                <td style="width: 50% !important; font-size: 14px !important; font-weight: bold !important;">
                    Currency:&nbsp;
                    <strong>
                        {{ isset($purchaseOrder->relQuotation->exchangeRate->currency->name)?$purchaseOrder->relQuotation->exchangeRate->currency->name:'' }}
                        ({{ isset($purchaseOrder->relQuotation->exchangeRate->currency->code)?$purchaseOrder->relQuotation->exchangeRate->currency->code:'' }})
                    </strong>
                </td>
            </tr>

            @if(!empty($purchaseOrder->project_id))
            <tr><td colspan="2"><b>Project Name: </b>{{optional($purchaseOrder->project)->name}}</td></tr>
            @endif
        </tbody>
    </table>
</htmlpageheader>

<htmlpagefooter name="page-footer">
    <table width="100%">
        <tr>
            <td style="text-align: right; border: none;">
                {{ $directPurchase ? 'IJO Approved' : 'PO Issued' }} by
                <strong>{{ $purchaseOrder->creator->name ?? 'System' }}, Time & Date:
                    {{ date('g.i a, d.m.Y', strtotime($purchaseOrder->created_at)) }}</strong>
            </td>
        </tr>
        <tr>
            <td style="height: 50px; border: none;"></td>
        </tr>
        <tr>
            <td style="text-align: right; border: none;">
                <small>Page {PAGENO} of {nbpg}</small>
            </td>
        </tr>
    </table>
</htmlpagefooter>

<!-- Body content with top margin to avoid overlap -->
<div class="container body-content">

    @php
    $products = $amend_data ? collect($purchaseOrder->relPurchaseOrderItems)->where('po_amend_id',$amend_data->id) : $purchaseOrder->relPurchaseOrderItems;
    @endphp
    <hr class="mb-0">
    <table class="table table-bordered">
        <thead>
            <tr class="text-center">
                <td style="width: 5% !important;"><strong>SL</strong></td>
                <td style="width: 20% !important;"><strong>Description</strong></td>
                <td style="width: 5% !important;"><strong>Unit</strong></td>
                <td style="width: 10% !important;"><strong>Qty</strong></td>
                <td style="width: 10% !important;"><strong>Unit Price</strong></td>
                @if($products->sum('discount') > 0 || $products->sum('vat') > 0)
                <td style="width: 10% !important;"><strong>Item Total</strong></td>
                @endif
                @if($products->sum('discount') > 0)
                <td style="width: 10% !important;"><strong>Discount(%)</strong></td>
                <td style="width: 10% !important;"><strong>Discount</strong></td>
                @endif
                @if($products->sum('vat') > 0)
                <td style="width: 10% !important;"><strong>Vat(%)</strong></td>
                <td style="width: 10% !important;"><strong>Vat</strong></td>
                @endif
                <td style="width: 15% !important;"><strong>Total Amount</strong></td>
            </tr>
        </thead>
        <tbody>
            @php $i=1; @endphp
            @foreach($products as $key=>$item)
                @php
                    $item_name = isset($item->relProduct->name) ? $item->relProduct->name : '';
                    $item_name .= getProductAttributesFaster($item->relProduct);
                    $item_uom = isset($item->relProduct->productUnit->unit_name)?$item->relProduct->productUnit->unit_name:'';
                    $item_cat = isset($item->relProduct->category->name)?$item->relProduct->category->name:'';
                    if(isset($requisition) && $requisition->type == 5){
                        $item_name = isset($item->mconTradingItems->name) ? $item->mconTradingItems->name : '';
                        $item_uom = isset($item->mconTradingItems->productUnit->unit_name)?$item->mconTradingItems->productUnit->unit_name:'';
                        $item_cat = isset($item->mconTradingItems->category->name)?$item->mconTradingItems->category->name:'';
                    }
                    if(isset($requisition) && $requisition->type == 3){
                        $item_name = isset($item->relMaterial->item_name) ? $item->relMaterial->item_name : '';
                        $item_uom = isset($item->relMaterial->item_uom->uom)?$item->relMaterial->item_uom->uom->measurement_name:'';
                    }
                @endphp
                <tr>
                    <td class="text-center">{{$i++}}</td>
                    <td>{{ $item_name }}</td>
                    <td style="text-align: center;"> {{ $item_uom }} </td>
                    <td style="text-align: center;">{{number_format($item->qty, 2)}}</td>
                    <td class="text-right">{{ $item->unit_price }}</td>
                    @if($products->sum('discount') > 0 || $products->sum('vat') > 0)
                    <td class="text-right">{{number_format($item->sub_total_price, 2)}}</td>
                    @endif
                    @if($products->sum('discount') > 0)
                    <td class="text-right">{{number_format($item->discount_percentage, 2)}}</td>
                    <td class="text-right">{{number_format($item->discount, 2)}}</td>
                    @endif
                    @if($products->sum('vat') > 0)
                    <td class="text-right">{{number_format($item->vat_percentage, 2)}}</td>
                    <td class="text-right">{{number_format($item->vat, 2)}}</td>
                    @endif
                    <td class="text-right">{{number_format($item->total_price, 2)}}</td>
                </tr>
            @endforeach

            @if($amend_data)
            <tr>
                <td colspan="5" class="text-right"><strong>Total Amount</strong></td>
                @if($products->sum('discount') > 0 || $products->sum('vat') > 0)
                <td class="text-right"><strong>{{number_format($amend_data->total_price, 2)}}</strong></td>
                @endif
                @if($products->sum('discount') > 0)
                <td></td>
                <td class="text-right"><strong>{{number_format(($amend_data->discount??0), 2)}}</strong></td>
                @endif
                @if($products->sum('vat') > 0)
                <td></td>
                <td class="text-right"><strong>{{number_format(($amend_data->vat??0), 2)}}</strong></td>
                @endif
                <td class="text-right"><strong>{{number_format($amend_data->gross_price, 2)}}</strong></td>
            </tr>
            @else
            <tr>
                <td colspan="5" class="text-right"><strong>Total Amount</strong></td>
                @if($purchaseOrder->relPurchaseOrderItems->sum('discount') > 0 || $purchaseOrder->relPurchaseOrderItems->sum('vat') > 0)
                <td class="text-right"><strong>{{number_format($purchaseOrder->relPurchaseOrderItems->sum('sub_total_price'), 2)}}</strong></td>
                @endif
                @if($purchaseOrder->relPurchaseOrderItems->sum('discount') > 0)
                <td></td>
                <td class="text-right"><strong>{{number_format($purchaseOrder->relPurchaseOrderItems->sum('discount'), 2)}}</strong></td>
                @endif
                @if($purchaseOrder->relPurchaseOrderItems->sum('vat') > 0)
                <td></td>
                <td class="text-right"><strong>{{number_format($purchaseOrder->relPurchaseOrderItems->sum('vat'), 2)}}</strong></td>
                @endif
                <td class="text-right"><strong>{{number_format($purchaseOrder->relPurchaseOrderItems->sum('total_price'), 2)}}</strong></td>
            </tr>
            @endif
        </tbody>
    </table>

    <strong>In word</strong>:
    <strong>
        {{ inWordBn(($amend_data ? systemDoubleValue($amend_data->gross_price,2) : systemDoubleValue($purchaseOrder->relPurchaseOrderItems->sum('total_price'), 2)), true, $purchaseOrder->relQuotation->exchangeRate->currency->name ?? '', $purchaseOrder->relQuotation->exchangeRate->currency->hundreds ?? '')
            }} only
    </strong>
    <br /><br />

    @if(!empty($purchaseOrder->remarks))
    <strong>Remarks:</strong>
    <div>
        @if($amend_data)
        {!! $amend_data->remarks !!}
        @else
        {!! $purchaseOrder->remarks !!}
        @endif
    </div>
    <br /><br />
    @endif

    @if(!$directPurchase)
    <strong>Terms & Conditions:</strong>
    <div>
        {!! !is_null($purchaseOrder->purchase_order_terms) ? $purchaseOrder->purchase_order_terms : ($purchaseOrder->relQuotation->relSuppliers->term_condition ?? '') !!}
    </div>
    @endif

</div>
</body>
</html>