<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>G-Star Sales Contract Report</title>

    <style>
        @page {
            margin: 60px 40px;
            border: 1px solid black;
        }

        #header {
            position: fixed;
            left: 0px;
            top: -60px;
            right: 0px;
            height: 59px;
            text-align: center;
            padding-top: 2px;
            border: 1px solid black;
        }

        #footer {
            position: fixed;
            left: 0px;
            bottom: -60px;
            right: 0px;
            height: 60px;
        }

        #footer .page:after {
            content: counter(page, upper-roman);
        }

        body {
            font-family: Poppins, sans-serif;

        }

        td,
        tr {
            height: 15px !important;
            font-size: 9px;
        }

        td p {
            padding: 0px;
            margin: 0px;
            font-size: 10px;
        }

        .table-heading th,
        .table-heading td {
            font-size: 9px;
            padding: 0 !important;
        }

        .table-heading p {
            font-size: 9px;
            padding: 0 !important;
            margin: 0 !important;
        }

        .table-authorize {
            font-size: 9px;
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
            font-size: 8px;
        }

        .terms_conditions table {
            font-size: 8px;
        }

        .terms_conditions_three table {
            font-size: 8px;
        }

        .finish-goods th,
        .finish-goods td {
            font-size: 8px;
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
    </style>

<body>
    <div id="header">
        <div>
            <div style="float: left; width: 15%; height: 90%; ">
                <div style="width: 50px;  height: 50px;  margin: 2px;">
                    <img src="{{ 'assets/gstar.png' }}" width="50" height="50" alt="No Image">
                </div>
            </div>
            <div style="margin-left: 15%; margin-top: 3%; width: 65%; height: 30%; ">
                <span style="margin-top: 15%; font-weight: bold; ">G-Star Raw CV</span>
            </div>

        </div>

    </div>
    <div id="footer">

    </div>
    <div id="content">
        <h6 style="text-align: center; margin-top:3px; margin-bottom:0px;  font-size:9px;">Joan Muyskenweg 39, 1114 AN
            Amsterdam, Netherlands</h6>
        <table class="table table-bordered " style="line-height: 1.0px; width:100%;">
            <tbody>
                <tr>
                    <td style="font-size:9px; width:8%;  border:1px solid black; ">
                        <b>CONTRACT NO :</b>
                    </td>
                    <td style="font-size:9px;  width:30%;  border:1px solid black; ">
                        <b>{{ $sales->lc_contract_no }}</b>
                    </td>
                    <td style="font-size:9px; width:5%; text-align: right; border:1px solid black; ">
                        <b>DATE :</b>
                    </td>
                    <td style="font-size:9px; text-align: center; width:20%; border:1px solid black; ">
                        <b>{{ $sales->contract_issue_date != null ? date('F j, Y', strtotime($sales->contract_issue_date)) : '' }}</b>
                    </td>
                </tr>
                @if (!empty($sales->amend_info))
                    @foreach ($sales->amend_info as $amend)
                        <tr>
                            @if ($loop->first)
                                <td colspan="2" rowspan="{{ $sales->amend_row_span }}"
                                    style="font-size:9px;  width:30%;  border:1px solid black; ">
                            @endif
                            </td>
                            <td style="font-size:9px; width:5%; text-align: right; border:1px solid black; ">
                                <b> Amend {{ $amend['amend_no'] }}:</b>
                            </td>
                            <td style="font-size:9px; text-align: center; width:20%; border:1px solid black; ">
                                <b>{{ $amend['elc_amend_date'] != null ? date('F j, Y', strtotime($amend['elc_amend_date'])) : '' }}</b>
                            </td>
                        </tr>
                    @endforeach
                @endif
            </tbody>
        </table>
        <div style="border-right:1px solid black; border-left:1px solid black; padding:0px;">
            <h5 style="text-align: center;  margin-bottom: 1px; padding:0px; margin:0px;">SALES CONTRACT</h5>
            @if(!empty($sales->last_amend) && $sales->last_amend->lock_status == 0)
                <h3 class="text-center" style="padding:0px; margin:0px;"> <u>TEST Print</u></h3>
            @endif
            <p
                style="text-align: center; margin-top:0px;  margin-bottom:2px; padding:0px; font-size:9px; padding:0px; ">
                THIS IRREVOCABLE CONTRACT HAS BEEN MADE UNDER THE FOLLOWING TERMS & CONDITIONS</p>
        </div>

        <div style="border:1px solid black; padding:3px; margin-bottom:5px;">
            <table class="table " style="width:100%; margin-bottom:5px;">
                <tbody>
                    <tr>
                        <td width="50%" style="padding-top:3px !important; font-size:9px; vertical-align: baseline;">
                            <p><b><u>BENEFICIARY</u></b></p>
                            <p><b>{{ $sales->mr_unit->hr_unit_name }}</b></p>
                            <p>{{ $sales->mr_unit->hr_unit_address }}</p>
                            <p>{{ $sales->mr_unit->hr_unit_telephone }}</p>
                        </td>
                        <td
                            style="padding-top:0 !important; font-size:9px; text-align: right; vertical-align: baseline;">
                            <div class="terms_conditions" style="width:100%; vertical-align: super !important;">
                                {!! $sales->buyer_terms_conditions_one !!}
                            </div>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>

        <table class="table table-bordered finish-goods  text-align: center;" style="width:100%;;">
            <thead>
                <tr>
                    <th style="font-size:7px; text-align: center;  width:10%; border:1px solid black;">PO-ORDER NUMBER.
                    </th>
                    <th style="font-size:7px; text-align: center;  width:10%; border:1px solid black;">SFC</th>
                    <th style="font-size:7px; text-align: center;  width:10%; border:1px solid black;">ITEM DESCRIPTION
                    </th>
                    <th style="font-size:7px; text-align: center;  width:10%; border:1px solid black;">QTY IN PC</th>
                    <th style="font-size:7px; text-align: center;  width:10%; border:1px solid black;">UNIT
                        PRICE<br>(FOB)</th>
                    <th style="font-size:7px; text-align: center;  width:10%; border:1px solid black;">TOTAL AMOUNT IN
                        US$</th>
                    <!-- <th style="font-size:7px; text-align: center;  width:10%; border:1px solid black;">DESTINATION</th> -->
                    <!-- <th style="font-size:7px; text-align: center;  width:10%; border:1px solid black;">STORAGE LOCATION -->
                    </th>
                    <th style="font-size:7px; text-align: center;  width:10%; border:1px solid black;">SHIPMENT(ExF)DATE
                    </th>
                </tr>
            </thead>
            <tbody>
                @php
                    $total_qty = $total_amount = 0;
                    $last_date = '';
                    $total_amount = number_format((float) $sales->total_value, 2, '.', '');
                @endphp
                @if (!$sales_order->isEmpty())
                    @foreach ($sales_order as $item)
                        <tr>
                            <td style="border:1px solid black; text-align:center;">{{ $item['po_no'] }}</td>
                            <td style="border:1px solid black; text-align:center;">{{ $item['stl_no'] }}</td>
                            <td style="border:1px solid black; text-align:center;">{{ $item['stl_garment_description'] }}</td>
                            <td style="border:1px solid black; text-align:right; text-align:center;">{{ $item['total_po_qty'] }}</td>
                            <td style="border:1px solid black; text-align:center;">${{ $item['contract_fob'] }}</td>
                            <td style="border:1px solid black; text-align:center">
                                ${{ number_format($item['contract_value'], 2, '.', ',') }}</td>
                            <!-- <td style="border:1px solid black; text-align:center">
                                {{ isset($item['country_address']) ? explode(', ', $item['country_address'])[0] : 'NL01' }}
                            </td> -->
                            <!-- <td style="border:1px solid black; text-align:center">
                                @php
                                    $countryAdd = '0010';
                                    if(isset($item['country_address'])){
                                        $exConAdd = explode(', ', $item['country_address']);
                                        if(isset($exConAdd[1])){
                                            $countryAdd = $exConAdd[1];
                                        }
                                    }
                                @endphp
                                {{ $countryAdd }}
                            </td> -->
                            <td style="border:1px solid black; text-align:center;">
                                {{ $item['order_exfactory_date'] != null ? date('F j, Y', strtotime($item['order_exfactory_date'])) : date('F j, Y', strtotime($item['order_delivery_date'])) }}
                            </td>
                        </tr>
                    @endforeach
                @else
                    <tr>
                        <td colspan="8" style="border:1px solid black; text-align:center;">No Data Found</td>
                    </tr>
                @endif

                <tr>
                    <td colspan="3" style="border:1px solid black;"></td>
                    <td style="border:1px solid black; text-align:center;"><b>{{ $sales->total_qty }} PCS</b></td>
                    <td style="border:1px solid black;"></td>
                    <td style="border:1px solid black; text-align:center">
                        <b>${{ number_format($sales->total_value, 2, '.', ',') }}</b></td>
                    <td style="border:1px solid black;"> </td>
                </tr>
            </tbody>
        </table>

        <div class="terms_conditions"
            style="text-align:justify;margin-top:5px;margin-bottom:20px; padding:5px; border:1px solid black;">

            <table class="table table-borderless table-authorize" style="width:100%;">
                <tbody>
                    <tr>
                        <th style=" text-align:left;width:30%;font-size:10px;">
                            TOTAL AMOUNT
                        </th>
                        <th style=" text-align:left;width:70%;font-size:10px; text-transform: Uppercase;">
                            {{ convert_number_to_words((float) $total_amount, 'USD') }} Only
                        </th>
                    </tr>

                </tbody>
            </table>

            {!! $sales->buyer_terms_conditions_two !!}
        </div>

        <div class="terms_conditions"
            style="width:100%; text-align:justify; margin-top:5px; margin-bottom:20px; page-break-before: always;">


            <table class="table table-borderless table-authorize" style="width:100%;">
                <tbody>
                    <tr>
                        <th style=" text-align:left;width:100%;font-size:10px;">
                            <br>
                            CONTRACT #{{ $sales->lc_contract_no }}, &nbsp;&nbsp;&nbsp;Dated :
                            {{ $sales->contract_issue_date != null ? date('F j, Y', strtotime($sales->contract_issue_date)) : '' }}
                            <br>
                            <br>
                        </th>

                    </tr>
                    <tr>
                        <th style=" text-align:left;width:100%;font-size:10px;">
                            <br>
                            Notify Party Address & Country Name should be as follows&nbsp;:
                        </th>

                    </tr>

                </tbody>
            </table>
            <br>
            {!! $sales->buyer_terms_conditions_three !!}
        </div>

        <table class="table table-borderless table-authorize" style="margin-top:30px;width:100%;">
            <tbody>
                <tr>
                    <td style="width:80%; font-weight: bold;">
                        <u>Seller :</u> <br>
                        For and on behalf of :<br>
                        <b>Cutting Edge Industries Ltd.</b>
                    </td>

                    <td style="width:20%; font-weight: bold;">
                        <u>Buyer :</u> <br>
                        For and on behalf of :<br>
                        <b>G-Star Raw C.V</b>
                    </td>
                </tr>

            </tbody>
        </table>
        <table class="table table-borderless table-authorize" style="margin-top:5px;width:100%;">
            <tbody>
                <tr>
                    <td style="width:80%">
                        <div style="width: 100px;  height: 50px; ">
                            <img src="{{ public_path('assets/commercial/images/signature/ceil_zahead.png') }}"
                                width="100" height="50" alt="No Image">
                        </div>

                        <div><b style="border-top: 1px solid black; ">Authorized Signature</b> </div>
                    </td>

                    <td style="width:20%   text-align: center; ">
                        <div style="width: 100px;  height: 50px; ">

                            {{-- <img src="{{ public_path('assets/commercial/images/signature/gsl_signature.png')}}" width="100" height="50" alt="No Image"> --}}

                        </div>
                        <div><b style="border-top: 1px solid black; ">Authorized Signature</b> </div>
                    </td>
                </tr>

            </tbody>
        </table>
    </div>
</body>

</html>