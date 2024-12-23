<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Sales Contract Report</title>

    <style>
        body {
            font-family: Poppins, sans-serif;
        }

        @page {
            margin: 120px 40px;
        }

        #header {
            position: fixed;
            left: 0px;
            top: -100px;
            right: 0px;
            height: 120px;
            text-align: center;
        }

        #footer {
            position: fixed;
            left: 0px;
            bottom: -100px;
            right: 0px;
            height: 120px;
        }

        #footer .page:after {
            content: counter(page, upper-roman);
        }

        td,
        tr {
            /* height: 20px !important; */
            font-size: 11px;
        }

        .table-heading th,
        .table-heading td {
            font-size: 11px;
            padding: 0 !important;
        }

        .table-heading p {
            font-size: 11px;
            padding: 0 !important;
            margin: 0 !important;
        }

        .table-authorize {
            font-size: 11px;
            padding: 0 !important;
        }

        .text-center {
            text-align: center;
        }

        .text-left {
            text-align: left;
        }

        .text-right {
            text-align: right;
        }

        .text-justify {
            text-align: justify;
        }

        .terms_conditions {
            font-size: 11px;
        }

        .terms_conditions table {
            font-size: 11px;
        }

        .finish-goods th,
        .finish-goods td {
            font-size: 11px;
            vertical-align: middle;
        }

        .table-bordered {
            border: 1px solid #dee2e6;
        }

        table {
            height: auto !important;
            border-collapse: collapse;
        }

        .table-bordered thead th,
        .table-bordered thead td {
            border-bottom-width: 2px;
        }

        .table-bordered thead th {
            border-bottom: 2px solid #dee2e6;
        }

        .table-bordered th,
        .table-bordered td {
            border: 1px solid #dee2e6;
        }

        .img-right {
            text-align: right !important;
        }

        .bb-2 {
            border-bottom: 2px solid #000;
            margin-bottom: 3px !important;
        }

        .bb-2 p {
            margin-left: 5px !important;
            font-family: "Z003" !important;
            font-size: 13px !important;
        }


        .br-2 {
            border-right: 2px solid #000;
            margin-top: 15px !important;

        }

        .terms_conditions_three table td {
            padding: 2px;
        }
    </style>
</head>

<body>
    <div id="header">

        <div class="row">
            <div class="col">
                <div class="img-right">

                    {{-- @if ($sales->mr_unit->hr_unit_logo)<img style="text-align:right !important; max-height: 75px;" src="{{ public_path($sales->mr_unit->hr_unit_logo) }}" alt="{{ $sales->mr_unit->hr_unit_name }}" >@endif --}}
                </div>
            </div>
        </div>

    </div>

    <div id="content" style="width:100%; margin-top: -50px !important;">

        <h6 style="text-align: center; margin-top:3px; margin-bottom:3px;"><u>Sales & Purchase Contract</u></h6>
        @if(!empty($sales->last_amend) && $sales->last_amend->lock_status == 0)
            <h3 class="text-center" style="padding:0px; margin:0px;"> <u>TEST Print</u></h3>
        @endif
        <table class="table table-borderless "
            style="line-height: 1.0px;width:100%;  margin-top:0px; margin-bottom:0px; padding-bottom:0px; padding-top:0px; ">
            <tbody>
                <tr>
                    <td class="text-left" style="height: 9px !important;width:10%;">
                        <p style="font-size: 8px;"><b>Contract No #</b></p>
                    </td>
                    <td class="text-left" style="height: 9px !important;width:75%;">
                        <p style="font-size: 8px;"><b>{{ $sales->lc_contract_no }}</b></p>
                    </td>
                    <td class="text-left" style="height: 9px !important;width:5%;">
                        <p style="font-size: 8px;">Date:</p>
                    </td>
                    <td class="text-right" style="height: 9px !important;width:10%;">
                        <p style="font-size: 8px;">
                            <b>{{ $sales->contract_issue_date != null ? date('d-M-Y', strtotime($sales->contract_issue_date)) : '' }}</b>
                    </td>
                </tr>

                <tr>
                    <td class="text-left" style="height: 9px !important;vertical-align:top;">
                        <p style="font-size: 8px;vertical-align:top;"><b>BUYER:</b></p>
                    </td>
                    <td class="text-left" style="height: 9px !important;vertical-align:top;">
                        <p style="font-size:8px;">Piazza Italia S.p.A.</p>
                        <p style="font-size:8px;">Registered office: Via Santa Maria Valle n.3 - 20123 Milano (MI) -
                            Italy</p>
                        <p style="font-size:8px;">Operational Headquarters: Interporto Campano Lotto D1 - 80035 Nola
                            (NA) Italy</p>
                    </td>
                    <td class="text-left" style="height: 9px !important;">
                    </td>
                    <td class="text-left" style="height: 9px !important;">
                    </td>
                </tr>

                <tr>
                    <td class="text-left" style="height: 9px !important;vertical-align:top;">
                        <p style="font-size:8px;"><b>SELLER:</b></p>
                    </td>
                    <td class="text-left" style="height: 9px !important;vertical-align:top;">
                        <p style="font-size:8px;">GREAT SYNERGY LIMITED</p>
                        <p style="font-size:8px;">UNIT D, 8/F, MORRISON PLAZA</p>
                        <p style="font-size:8px;">9 MORRIZON HILL ROAD, WAN CHAI, Hong Kong</p>
                    </td>
                    <td class="text-left" style="height: 9px !important;">

                    </td>
                    <td class="text-right" style="height: 9px !important;">

                    </td>
                </tr>
            </tbody>
        </table>

        <div class="terms_conditions" style="width:100%;text-align:justify;">
            {!! $sales->buyer_terms_conditions_one !!}
        </div>


        <h6 style="text-align: left; margin-bottom:3px;">Details of Finished Goods</h6>
        <table class="table table-bordered finish-goods" style="width:100%;">
            <thead>
                <tr>
                    <th style="font-size:8px; text-align: center;  width:10%; border:1px solid black;">Style No.</th>
                    <th style="font-size:8px; text-align: center;  width:10%; border:1px solid black;">Fabric code</th>
                    <th style="font-size:8px; text-align: center;  width:10%; border:1px solid black;">Mill</th>
                    <th style="font-size:8px; text-align: center;  width:10%; border:1px solid black;">PO NO.</th>
                    <th style="font-size:8px; text-align: center;  width:10%; border:1px solid black;">COLOR</th>
                    <th style="font-size:8px; text-align: center;  width:10%; border:1px solid black;">Order qty</th>
                    <th style="font-size:8px; text-align: center;  width:10%; border:1px solid black;">FOB $</th>
                    <th style="font-size:8px; text-align: center;  width:10%; border:1px solid black;">Total Value</th>
                    <th style="font-size:8px; text-align: center;  width:10%; border:1px solid black;">Shipment Date
                    </th>
                </tr>
            </thead>
            <tbody>
                @php
                    $total_qty = 0;
                    $total_po_qty = 0;
                    $total_value = 0;
                    $last_date = '';
                @endphp
                {{-- {{dd($sales_order)}} --}}
                @foreach ($sales_order as $order)
                    @php
                        $items = json_decode($order->po_info);
                    @endphp
                    @if (count((array)$items) > 0)
                        @foreach ($items as $item)
                            @php
                                $itemQty = $item->po_qty ?? $order->contract_value;
                                $contract_fob = number_format($order->contract_fob, 2);
                            @endphp
                            <tr>
                                <td style="font-size:8px; text-align: center; border:1px solid black;">
                                    {{ $order->stl_no ?? '' }}</td>
                                <td style="font-size:8px; text-align: center; border:1px solid black;"></td>
                                <td style="font-size:8px; text-align: center; border:1px solid black;">
                                    {{ $item->fabric_supplier ?? '' }}</td>
                                <td style="font-size:8px; text-align: center; border:1px solid black;">{{ $item->po_no }}
                                </td>
                                <td style="font-size:8px; text-align: center; border:1px solid black;">
                                    {{ $colorList[$item->clr_id] }}</td>
                                <td style="font-size:8px; text-align: center; border:1px solid black;">{{ $itemQty }}
                                </td>
                                <td style="font-size:8px; text-align: center; border:1px solid black;">{{ $contract_fob }}
                                </td>
                                <td style="font-size:8px; text-align: center; border:1px solid black;">
                                    {{ $contract_fob * $itemQty }}</td>
                                <td style="font-size:8px; text-align: center; border:1px solid black;">
                                    {{ date('d-M-Y', strtotime($item->po_ex_fty ?? '')) }}</td>
                            </tr>
                            @php
                                $total_qty += $order->order_qty;
                                $total_po_qty += $itemQty;
                                $total_value += $itemQty * $contract_fob;
                            @endphp
                        @endforeach
                    @else
                        <tr>
                            <td colspan="9" style="font-size:8px; text-align: center; border:1px solid black;">No Data
                                Found</td>
                        </tr>
                    @endif
                @endforeach    

                <tr>
                    <td colspan="5" style="font-size:8px; text-align: center; border:1px solid black;"></td>
                    <td style="font-size:8px; text-align: center; border:1px solid black;">
                        <b>{{ $total_po_qty ?? $total_qty }}</b></td>
                    <td colspan="1" style="font-size:8px; text-align: center; border:1px solid black;"></td>
                    <td style="font-size:8px; text-align: center; border:1px solid black;">
                        <b>${{ number_format($total_value, 2, '.', ',') }}</b></td>
                    <td style="font-size:8px; text-align: center; border:1px solid black;"></td>
                </tr>
            </tbody>
        </table>
        <div class="terms_conditions" style="width:100%;text-align:justify;margin-top:20px;margin-bottom:5px; ">
            {!! $sales->buyer_terms_conditions_two !!}
        </div>
        <h6 style="margin:0 0 15px 0;">(Quantity, Price & Delivery date may be changed at both Buyer & Seller’s
            concurrence)</h6>
        <h6 style="margin:0;">TERMS & CONDITIONS OF THIS CONTRACT ARE SPECIFIED HEREUNDER</h6>
        <div class="terms_conditions terms_conditions_three" style="width:100%;text-align:justify;margin-top:0;">
            {!! $sales->buyer_terms_conditions_three !!}
        </div>

        <table class="table table-borderless table-authorize" style="margin-top:30px;width:100%;">
            <tbody>
                <tr>
                    <td style="width:80%">
                        For and on behalf of :<br>
                        <b>{{ $sales->mr_unit->hr_unit_name }}</b>
                    </td>

                    <td style="width:20%";>
                        For and on behalf of :<br>
                        <b>{{ $sales->mr_buyer->b_name }}</b>
                    </td>
                </tr>

            </tbody>
        </table>
        <table class="table table-borderless table-authorize" style="margin-top:20px;width:100%;">
            <tbody>
                <tr>
                    <td style="width:80%">
                        <div style="width: 100px;  height: 50px; ">
                            <img src="{{ public_path('assets/commercial/images/signature/mbm_zahead.png') }}"
                                width="100" height="50" alt="No Image">
                        </div>

                        <div><b style="border-top: 1px solid black; ">Authorized Signature</b> </div>
                    </td>

                    <td style="width:20%   text-align: center; ">
                        <div style="width: 100px;  height: 50px; ">

                        </div>

                        <div><b style="border-top: 1px solid black; ">Authorized Signature</b> </div>
                    </td>
                </tr>

            </tbody>
        </table>
    </div>



</body>

</html>
