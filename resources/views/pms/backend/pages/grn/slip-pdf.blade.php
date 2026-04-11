<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title }}</title>
    <style>
        @page {
            margin-left: .15in;
            margin-right: .15in;
            margin-top: 1in;
            margin-bottom: 1.25in;
            header: page-header;
            footer: page-footer;

            background: url('assets/idcard/letterhead/{{ getUnitCode($purchaseOrder->id) }}.png') no-repeat 0 0;
            background-image-resize: 6;
        }


        html,
        body,
        p {
            font-size: 10px !important;
            color: #000000;
        }

        table {
            width: 100% !important;
            border-spacing: 0px !important;
            margin-top: 10px !important;
            margin-bottom: 15px !important;
        }

        table caption {
            color: #000000 !important;
        }

        table td {
            padding-top: 1px !important;
            padding-bottom: 1px !important;
            padding-left: 7px !important;
            padding-right: 7px !important;
        }

        .table-non-bordered {
            padding-left: 0px !important;
        }

        .table-bordered {
            border-collapse: collapse;
        }

        .table-bordered td {
            border: 1px solid #000000;
            padding: 5px;
        }

        .table-no-bordered td {
            border: none !important;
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

        .mt-0 {
            margin-top: 0;
        }

        .mb-0 {
            margin-bottom: 0;
        }

        .image-space {
            white-space: wrap !important;
            padding-top: 45px !important;
        }

        .break-before {
            page-break-before: always;
            break-before: always;
        }

        .break-after {
            break-after: always;
        }

        .break-inside {
            page-break-inside: avoid;
            break-inside: avoid;
        }

        .break-inside-auto {
            page-break-inside: auto;
            break-inside: auto;
        }

        .space-top {
            margin-top: 10px;
        }

        .space-bottom {
            margin-bottom: 10px;
        }

        .text-center {
            text-align: center;
        }

        .text-right {
            text-align: right;
        }
    </style>
</head>

<body>
    <htmlpageheader name="page-header">

    </htmlpageheader>

    <htmlpagefooter name="page-footer">

    </htmlpagefooter>

    <div class="container">
        <div class="row">
            {{-- @for ($i = 1; $i <= 6; $i++) --}}
            @if (isset($purchaseOrder) && isset($goodReceiveNotes[0]))
                @foreach ($goodReceiveNotes as $key => $grn)
                    <div style="width: 100%;float: left;clear: right;margin-bottom: 25px;">
                        <table class="table-bordered">
                            <tbody>
                                <tr>
                                    <td style="border: 1px solid #ccc">
                                        <table class="table-no-bordered">
                                            <tbody>
                                                <tr>
                                                    <td colspan="2" style="text-align: center">
                                                        <h1><strong>{{ $title }}</strong></h1>
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td style="width: 25%">Reference</td>
                                                    <td style="width: 75%">
                                                        {{ $grn->reference_no }}
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td style="width: 25%">Date</td>
                                                    <td style="width: 75%">
                                                        {{ date('d-m-Y', strtotime($grn->received_date)) }}
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td style="width: 25%">Challan</td>
                                                    <td style="width: 75%">
                                                        {{ $grn->challan }}
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td style="width: 25%">Supplier</td>
                                                    <td style="width: 75%">
                                                        {{ isset($grn->relPurchaseOrder->relQuotation->relSuppliers->sup_name) ? $grn->relPurchaseOrder->relQuotation->relSuppliers->sup_name : '' }}
                                                        &nbsp;&nbsp;|&nbsp;&nbsp;
                                                        {{ isset($grn->relPurchaseOrder->relQuotation->relSuppliers->email) ? $grn->relPurchaseOrder->relQuotation->relSuppliers->email : '' }}
                                                        &nbsp;&nbsp;|&nbsp;&nbsp;
                                                        {{ isset($grn->relPurchaseOrder->relQuotation->relSuppliers->phone) ? $grn->relPurchaseOrder->relQuotation->relSuppliers->phone : '' }}
                                                        &nbsp;&nbsp;|&nbsp;&nbsp;
                                                        {{ isset($grn->relPurchaseOrder->relQuotation->relSuppliers->address) ? $grn->relPurchaseOrder->relQuotation->relSuppliers->sup_address : '' }}
                                                    </td>
                                                </tr>
                                            </tbody>
                                        </table>
                                        <table class="table-bordered">
                                            <tbody>
                                                <tr class="text-center">
                                                    <td style="width: 70%;text-align:center">
                                                        <strong>Product</strong>
                                                    </td>
                                                    <td style="width: 15%;text-align:center">
                                                        <strong>UOM</strong>
                                                    </td>
                                                    <td style="width: 15%;text-align:center">
                                                        <strong>Qty</strong>
                                                    </td>
                                                </tr>
                                                @if ($grn->relGoodsReceivedItems->count() > 0)
                                                    @foreach ($grn->relGoodsReceivedItems as $key => $item)
                                                        @php
                                                            $isMaterial =
                                                                isset($requisition) && $requisition->type == 3;

                                                            $name = $isMaterial
                                                                ? $item->relMaterial->item_name ?? ''
                                                                : $item->relProduct->name ?? '';

                                                            $unit = $isMaterial
                                                                ? $item->relMaterial->item_uom->uom->measurement_name ??
                                                                    ''
                                                                : $item->relProduct->productUnit->unit_name ?? '';
                                                        @endphp

                                                        <tr>
                                                            <td>
                                                                {{ $name }}
                                                                @if (!$isMaterial)
                                                                    {{ getProductAttributes($item->product_id) }}
                                                                @endif
                                                            </td>

                                                            <td>{{ $unit }}</td>

                                                            <td class="text-center">
                                                                {{ number_format($item->challan_qty, 0) }}
                                                            </td>
                                                        </tr>
                                                    @endforeach
                                                @endif

                                                <tr>
                                                    <td colspan="2" class="text-right"><strong>Total:</strong></td>
                                                    <td class="text-center">
                                                        <strong>{{ number_format($grn->relGoodsReceivedItems->sum('challan_qty'), 0) }}</strong>
                                                    </td>
                                                </tr>
                                            </tbody>
                                        </table>
                                        <h6 class="text-center">Thank you for doing business with us!</h6>
                                        <br>
                                        <center>
                                            {!! printBarcode($purchaseOrder->reference_no) !!}
                                        </center>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                    <div style="width: 1.5%;float: left;clear: right;">&nbsp;</div>
                @endforeach
            @endif
            {{-- @endfor --}}
        </div>
    </div>
</body>

</html>
