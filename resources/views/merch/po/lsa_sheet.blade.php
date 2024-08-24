<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>LSA PO Sheet</title>

    <style>
        body {
            font-family: Poppins, sans-serif;
        }

        .table-heading th,
        .table-heading td {
            font-size: 12px;
            padding: 0 !important;
        }

        .table-heading p {
            font-size: 12px;
            padding: 0 !important;
            margin: 0 !important;
        }

        .table-authorize {
            font-size: 12px;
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
            font-size: 12px;
        }

        .terms_conditions table {
            font-size: 12px;
        }

        .finish-goods th,
        .finish-goods td {
            font-size: 10px;
            vertical-align: middle;
        }

        .table-bordered {
            border: 1px solid #dee2e6;
        }

        table {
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
            font-size: 12px;
        }

        .table-bordered td {
            padding: 3px 10px;
        }

        .terms_conditions table td {
            vertical-align: top;
            padding: 3px 10px;
        }

        .header {
            top: 0;
        }

        .footer {
            bottom: 0;
        }

        .content {
            margin-top: 50px;
            margin-bottom: 20px;
        }

        .header,
        .footer {
            width: 100%;
            text-align: center;
            position: fixed;
        }

        .data-center td {
            text-align: center;
        }
    </style>
</head>

<body>
    <!-- Header -->
    <div class="header">
        <h2>APPAREL RESOURCE ASIA PTE. LTD.</h2>
    </div>

    <!-- Footer -->
    <div class="footer">
        <p style="font-size:12px">168 ROBINSON ROAD # 18=02, CAPITAL TOWER SINGAPORE (068912)</p>
    </div>

    <!-- Main Content -->
    <div class="content">
        <div style="width:100%;">

            <table class="table table-borderless mb-3" style="width:100%;">
                <tbody>
                    <tr>
                        <td class="text-center">
                            <h4 class="font-weight-bolder">PURCHASE ORDER</h4>
                        </td>
                    </tr>
                </tbody>
            </table>
            <br>
            <table class="table table-bordered details data-center" border="1" style="width:100%;">
                <tr>
                    <th>PURCHASE ORDER NO</th>
                    <td colspan="3">{{ !empty($po->po_no) ? $po->po_no : null }}</td>
                </tr>
                <tr>
                    <th>PO ISSUED DATE</th>
                    <td colspan="3">{{ !empty($po->po_ex_fty) ? $po->po_ex_fty : null }}</td>
                </tr>
                <tr>
                    <th>PLANED HOD</th>
                    <td colspan="3">{{ !empty($orderData->order_delivery_date) ? $orderData->order_delivery_date : null }}</td>lsa_sheet
                </tr>
            </table>
            <br>
            <table class="table-bordered details data-center" border="1" style="width:100%;">
                <tr>
                    <th>BUYER</th>
                    <td style="text-align: center;">
                        APPAREL RESOURCE ASIA PTE. LTD.<br>
                        168 ROBINSON ROAD # 18-02, CAPITAL TOWER SINGAPORE (068912)
                    </td>
                </tr>
                <tr>
                    <th>SELLER</th>
                    <td style="text-align: center;">
                        {{ !empty($orderData->unit_name) ? $orderData->unit_name : null }}<br>
                        {{ !empty($orderData->hr_unit_address) ? $orderData->hr_unit_address : null }}
                    </td>
                </tr>
            </table>
            <br>
            <table class="table-bordered details data-center" border="1" style="width:100%;">
                <tr>
                    <th>FINAL DESTINATION</th>
                    <td style="text-align: center;">{{ !empty($country->cnt_name) ? $country->cnt_name : null }}</td>
                </tr>
                <tr>
                    <th>NOTIFY PARTY</th>
                    <td style="text-align: center;">
                        LEVI STRAUSS & CO.<br>
                        1155 BATTERY STREET,<br>
                        SAN FRANCISCO, CA 94111, USA
                    </td>
                </tr>
                <tr>
                    <th>ULTIMATE BUYER</th>
                    <td colspan="3" style="text-align: center;">
                        LEVI STRAUSS & CO.<br>
                        1155 BATTERY STREET,<br>
                        SAN FRANCISCO, CA 94111, USA
                    </td>
                </tr>
                <tr>
                    <th>TERMS OF SALE</th>
                    <td style="text-align: center;">EXW</td>
                </tr>
            </table>
            <br>
            <table class="table-bordered data-center" border="1" style="width:100%;">
                <thead>
                    <tr>
                        <th>MATERIAL</th>
                        <th>PO NO</th>
                        <th>DESCRIPTION</th>
                        <th>QTY/PCS</th>
                        <th>UNIT PRICE</th>
                        <th>TOTAL PRICE</th>
                    </tr>
                </thead>
                <tbody>
                    @php
                        $selling_fob = !empty($po->selling_fob) ? $po->selling_fob * 0.97 : 0;
                        $total_price = $po->po_qty * $selling_fob;
                    @endphp
                    <tr>
                        <td>{{ !empty($color->clr_name) ? $color->clr_name : null }}</td>
                        <td>{{ !empty($po->po_no) ? $po->po_no : null }}</td>
                        <td>{{ !empty($style->prd_type_name) ? $style->prd_type_name : null }}</td>
                        <td class="text-right">{{ !empty($po->po_qty) ? $po->po_qty : null }}</td>
                        <td class="text-right">
                            USD {{ number_format($selling_fob, 2) }}
                        </td>
                        <td class="text-right">USD {{ number_format($total_price, 2) }}</td>
                    </tr>
                    <tr>
                        <td colspan="3" class="text-right"><b>TOTAL QUANTITY & AMOUNT</b></td>
                        <td class="text-right"><b>{{ !empty($po->po_qty) ? $po->po_qty : null }}</b></td>
                        <td></td>
                        <td class="text-right"><b>USD {{ number_format($total_price, 2) }}</b></td>
                    </tr>
                </tbody>
            </table>
            <br>
            <div class="terms" style="width:100%;">
                <table border="1" class="table table-bordered" style="width:100%;">
                    <tr>
                        <td style="align-content: center;">
                            <center><b>ADDITIONAL CONDITION</b></center>
                        </td>
                        <td>
                            <p>* Buyer will accept within 5% of ordered quantity</p>
                            <p>* Buyer will take title & risk of loss at the factory door</p>
                            <p>* These goods must be sent directly to the United States</p>
                            <p>* Production terms will be full garment</p>
                        </td>
                    </tr>
                </table>
            </div>

            <br>
            <table class="table table-borderless table-authorize" style="margin-top:30px;width:100%;">
                <tbody>
                    <tr>
                        <td class="text-left">
                            <b
                                style="text-decoration-line: underline;
                            text-decoration-thickness: 2px;">CONFIRMED
                                BY:</b><br><br>
                            For APPAREL RESOURCE ASIA PTE. LTD.
                        </td>
                        <td class="text-right" style="text-align:right;">
                            <b
                                style="text-decoration-line: underline;
                            text-decoration-thickness: 2px;">RECEIVED
                                BY:</b><br><br>
                            For {{ !empty($orderData->unit_name) ? $orderData->unit_name : null }}
                        </td>
                    </tr>
                    <tr>
                        <td><br><br><br><b>_______________________________</b><br>(Authorized Signatory)</td>
                        <td class="text-right"><br><br><br><b>_______________________________</b><br>(Authorized
                            Signatory)</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</body>

</html>