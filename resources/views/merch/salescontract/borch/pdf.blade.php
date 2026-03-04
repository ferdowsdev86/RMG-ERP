<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Sales Contract {{ $data['sales_contract'] }} | BORCH BUYER | MBM GROUP</title>
    <style>
        @page {
            size: A4;
            margin: 70px 40px 30px 40px; /* top right bottom left */
        }

        body {
            font-family: 'Times New Roman', Times, serif, DejaVu Sans, sans-serif;
            font-size: 11px;
            letter-spacing: 1px;
        }

        /* --- HEADER --- */
        header {
            position: fixed;
            top: -50px;
            left: 0; right: 0;
        }
        header::after {
            content: "";
            display: block;
            width: 100%;
            /* border-top: 0.5px solid #000; */
            margin-top: 8px;
        }

        header h1 {font-size:21px; margin:0; font-weight:normal; letter-spacing:0.7px;}
        header p  {font-size:13px; margin:1px 0;}

        /* --- MAIN CONTENT --- */
        main {
            /* padding-top: 90px;   CRITICAL: Prevents overlap on page 2+ */
        }

        /* --- FOOTER --- */
        footer {
            position: fixed;
            bottom: -55px;
            left: 0; right: 0;
            text-align: center;
            font-size: 8px;
            line-height: 1px;
        }

        /* --- TABLES --- */
        table {width:100%; border-collapse:collapse; margin-bottom:20px;}
        th, td {border:1px solid #999; padding:6px 15px; text-align:left;}
        th {background:#f2f2f2;}
        p.sm-line-sp {
            /* line-height: 3px; */
            padding: 0;
            margin: 0 !important;
        }

        .prepend-colon::before {
            content: ':';
        }
        .append-colon::after {
            content: ':';
        }
        .nowrap {
            white-space: nowrap;
        }
    </style>
</head>
<body>

<header>
    <!-- <span>{{ $data['sales_contract'] }} @if ($data['amend_no'] > 0) | {{ $data['amend_no'] }} @endif</span> -->
</header>

<main>
    <table style="width:100%; border-collapse:collapse; border:none;">
        <tr style="border:none;">
            <td style="width:20%; text-align:center; vertical-align:top; border:none; padding:0;">
            </td>
            <td style="width:60%; text-align:center; vertical-align:top; border:none; padding:0;">
                <h1 style="margin:0; font-size:30px; font-weight:600; letter-spacing:0.7px; text-decoration: underline; text-transform: uppercase;">
                    Sales Contract
                </h1>
            </td>
            <td style="width:20%; border:none; padding:0;"></td>
        </tr>
    </table>

    <table style="width:100%; border-collapse:collapse; border:none;">
        <tr style="border:none;">
            <td style="width:40%; text-align:left; vertical-align:top; border:none; padding: 5px 0px;">
                <b>DATE: {{ \Carbon\Carbon::createFromFormat('d/m/Y', $data['contract_issue_date'])->format('jS F Y') }}</b>
            </td>
            <td style="width:20%; text-align:center; vertical-align:top; border:none; padding: 5px 0px;">
                
            </td>
            <td style="width:40%; border:none; padding: 5px 0px;">
            </td>
        </tr>
        <tr style="border:none;">
            <td style="width:40%; text-align:left; vertical-align:top; border:none; padding: 5px 0px;">
                <b>CONTRACT NO # {{ $data['sales_contract'] }}</b>
            </td>
            <td style="width:20%; text-align:center; vertical-align:top; border:none; padding: 5px 0px;">
                
            </td>
            <td style="width:40%; border:none; padding: 5px 0px;">
            </td>
        </tr>
        @if ($data['amend_no'] > 0)
        <tr style="border:none;">
            <td style="width:40%; text-align:left; vertical-align:top; border:none; padding: 5px 0px;">
                <b>AMEND NO # {{ $data['amend_no'] }}</b>
            </td>
            <td style="width:20%; text-align:center; vertical-align:top; border:none; padding: 5px 0px;">
                
            </td>
            <td style="width:40%; border:none; padding: 5px 0px;">
            </td>
        </tr>
        @endif
    </table>

    <p>This contract made between BORCH TEXTILE GROUP A/S. and MBM Garments Limited  under the following terms and Condition:</p>

    <table style="width:100%; border-collapse:collapse; border:none; margin-left: 30px;">
        <tr style="border:none;">
            <td style="width: 25%; text-align:left; vertical-align:top; border:none; padding: 5px 0px;">
                1. BUYER
            </td>
            <td style="width: 35%; text-align:left; vertical-align:top; border:none; padding: 5px 0px;">
                
            </td>
            <td style="width: 1%; border:none;padding: 5px 0px;vertical-align:top;" class="prepend-colon"></td>
            <td style="width: 29%; border:none; padding: 5px 0px;">
                <p class="sm-line-sp">
                    BORCH TEXTILE GROUP A/S <br>
                    STRUDSBERGSVEJ 4 <br>
                    DK
            </p>
            </td>
        </tr>
        <tr style="border:none;">
            <td style="width: 25%; text-align:left; vertical-align:top; border:none; padding: 5px 0px;">
                2. CONSIGNEE
            </td>
            <td style="width: 35%; text-align:left; vertical-align:top; border:none; padding: 5px 0px;">
                
            </td>
            <td style="width: 1%; border:none;padding: 5px 0px;vertical-align:top;" class="prepend-colon"></td>
            <td style="width: 29%; border:none; padding: 5px 0px;">
                <p class="sm-line-sp">1.SøLVBERG TEKSTIL AS- HOLTERKOLLVEIEN 7-N-1448</p>
                <p class="sm-line-sp">DRøBAK, NORWAY</p>
                <p class="sm-line-sp">DK</p>
                <p class="sm-line-sp">2.ALMEDAHLS ALINGSAS AB</p>
                <p class="sm-line-sp">BROBACKAVAGEN 19</p>
                <p class="sm-line-sp">4419 ALINGSAS</p>
                <p class="sm-line-sp">SWEDEN</p>
            </td>
        </tr>
        <tr style="border:none;">
            <td style="width: 25%; text-align:left; vertical-align:top; border:none; padding: 5px 0px;">
                3. BUYER BANK ADDRESS
            </td>
            <td style="width: 35%; text-align:left; vertical-align:top; border:none; padding: 5px 0px;">
                
            </td>
            <td style="width: 1%; border:none;padding: 5px 0px;vertical-align:top;" class="prepend-colon"></td>
            <td style="width: 29%; border:none; padding: 5px 0px;">
                <p class="sm-line-sp">NORDEA TRADE FINANCE</p>
                <p class="sm-line-sp">POSTBOKS 850, DENMARK</p>
                <p class="sm-line-sp">SWIFT: NDEA DK KK</p>
            </td>
        </tr>
        <tr style="border:none;">
            <td style="width: 25%; text-align:left; vertical-align:top; border:none; padding: 5px 0px;">
                4. SELLER
            </td>
            <td style="width: 35%; text-align:left; vertical-align:top; border:none; padding: 5px 0px;">
                
            </td>
            <td style="width: 1%; border:none;padding: 5px 0px;vertical-align:top;" class="prepend-colon"></td>
            <td style="width: 29%; border:none; padding: 5px 0px;">
                <p class="sm-line-sp">MBM Garments Ltd.,</p>
                <p class="sm-line-sp">M-19 & M-14, SECTION-14,</p>
                <p class="sm-line-sp">MIRPUR, DHAKA-1206, BANGLADESH</p>
            </td>
        </tr>
        <tr style="border:none;">
            <td style="width: 25%; text-align:left; vertical-align:top; border:none; padding: 5px 0px;">
                5. SELLER BANK ADDRESS
            </td>
            <td style="width: 35%; text-align:left; vertical-align:top; border:none; padding: 5px 0px;">
                
            </td>
            <td style="width: 1%; border:none;padding: 5px 0px;vertical-align:top;" class="prepend-colon"></td>
            <td style="width: 29%; border:none; padding: 5px 0px;">
                <p class="sm-line-sp">THE HSBC LTD</p>
                <p class="sm-line-sp">186 BIR UTTAM MIR SHAWKAT ALI ROAD, TEJGAON I/A,
</p>
                <p class="sm-line-sp">DHAKA-1208, BANGLADESH</p>
                <p class="sm-line-sp">SWIFT: HSBCBDDH</p>
                <p class="sm-line-sp">A/C: 001-271204-091</p>
            </td>
        </tr>
        
        <tr style="border:none;">
            <td style="width: 25%; text-align:left; vertical-align:top; border:none; padding: 5px 0px;">
                6. ITEM
            </td>
            <td style="width: 35%; text-align:left; vertical-align:top; border:none; padding: 5px 0px;">
                
            </td>
            <td style="width: 1%; border:none;padding: 5px 0px;vertical-align:top;" class="prepend-colon"></td>
            <td style="width: 29%; border:none; padding: 5px 0px;">
                <p class="sm-line-sp">{{ $data['garments'] }}</p>
            </td>
        </tr>
        <tr style="border:none;">
            <td style="width: 25%; text-align:left; vertical-align:top; border:none; padding: 5px 0px;">
                7. SHIPMENT TERM
            </td>
            <td style="width: 35%; text-align:left; vertical-align:top; border:none; padding: 5px 0px;">
                
            </td>
            <td style="width: 1%; border:none;padding: 5px 0px;vertical-align:top;" class="prepend-colon"></td>
            <td style="width: 29%; border:none; padding: 5px 0px;">
                <p class="sm-line-sp">FOB / CM</p>
            </td>
        </tr>
        <tr style="border:none;">
            <td style="width: 25%; text-align:left; vertical-align:top; border:none; padding: 5px 0px;">
                8. LAST SHIPMENT DATE
            </td>
            <td style="width: 35%; text-align:left; vertical-align:top; border:none; padding: 5px 0px;">
                
            </td>
            <td style="width: 1%; border:none;padding: 5px 0px;vertical-align:top;" class="prepend-colon"></td>
            <td style="width: 29%; border:none; padding: 5px 0px;">
                <p class="sm-line-sp">{{ \Carbon\Carbon::parse($data['last_shipment_date'])->format('d-F-Y') }}</p>
            </td>
        </tr>
        <tr style="border:none;">
            <td style="width: 25%; text-align:left; vertical-align:top; border:none; padding: 5px 0px;">
                9. EXPIRY DATE
            </td>
            <td style="width: 35%; text-align:left; vertical-align:top; border:none; padding: 5px 0px;">
                
            </td>
            <td style="width: 1%; border:none;padding: 5px 0px;vertical-align:top;" class="prepend-colon"></td>
            <td style="width: 29%; border:none; padding: 5px 0px;">
                <p class="sm-line-sp">{{ \Carbon\Carbon::parse($data['expire_date'])->format('d-F-Y') }}</p>
            </td>
        </tr>
        <tr style="border:none;">
            <td style="width: 25%; text-align:left; vertical-align:top; border:none; padding: 5px 0px;">
                10. PAYMENT TERM
            </td>
            <td style="width: 35%; text-align:left; vertical-align:top; border:none; padding: 5px 0px;">
                
            </td>
            <td style="width: 1%; border:none;padding: 5px 0px;vertical-align:top;" class="prepend-colon"></td>
            <td style="width: 29%; border:none; padding: 5px 0px;">
                <p class="sm-line-sp">TT</p>
            </td>
        </tr>
        <tr style="border:none;">
            <td style="width: 25%; text-align:left; vertical-align:top; border:none; padding: 5px 0px;">
                11. TOLERANCE
            </td>
            <td style="width: 35%; text-align:left; vertical-align:top; border:none; padding: 5px 0px;">
                
            </td>
            <td style="width: 1%; border:none;padding: 5px 0px;vertical-align:top;" class="prepend-colon"></td>
            <td style="width: 29%; border:none; padding: 5px 0px;">
                <p class="sm-line-sp">( +  / -   5%)</p>
            </td>
        </tr>
        </tr>
        <tr style="border:none;">
            <td style="width: 25%; text-align:left; vertical-align:top; border:none; padding: 5px 0px;">
                12. COUNTRY OF DESTINATION
            </td>
            <td style="width: 35%; text-align:left; vertical-align:top; border:none; padding: 5px 0px;">
                
            </td>
            <td style="width: 1%; border:none;padding: 5px 0px;vertical-align:top;" class="prepend-colon"></td>
            <td style="width: 29%; border:none; padding: 5px 0px;">
                <p class="sm-line-sp">DENMARK/NORWAY/SWEDEN</p>
            </td>
        </tr>
        </tr>
        <tr style="border:none;">
            <td style="width: 25%; text-align:left; vertical-align:top; border:none; padding: 5px 0px;">
                13. SHIPMENT MODE
            </td>
            <td style="width: 35%; text-align:left; vertical-align:top; border:none; padding: 5px 0px;">
                
            </td>
            <td style="width: 1%; border:none;padding: 5px 0px;vertical-align:top;" class="prepend-colon"></td>
            <td style="width: 29%; border:none; padding: 5px 0px;">
                <p class="sm-line-sp">{{ $data['ship_modes'] }}</p>
            </td>
        </tr>
        </tr>
        <tr style="border:none;">
            <td style="width: 25%; text-align:left; vertical-align:top; border:none; padding: 5px 0px;">
                14. DOCUMENT REQUIRED
            </td>
            <td style="width: 35%; text-align:left; vertical-align:top; border:none; padding: 5px 0px;">
                
            </td>
            <td style="width: 1%; border:none;padding: 5px 0px;vertical-align:top;" class="prepend-colon"></td>
            <td style="width: 29%; border:none; padding: 5px 0px;">
                <p class="sm-line-sp"></p>
            </td>
        </tr>
        </tr>
        <tr style="border:none;">
            <td style="width: 25%; text-align:left; vertical-align:top; border:none; padding: 5px 0px;">
                &nbsp;&nbsp;&nbsp;&nbsp; (A) Commercial Invoice
            </td>
            <td style="width: 35%; text-align:left; vertical-align:top; border:none; padding: 5px 0px;">
                
            </td>
            <td style="width: 1%; border:none;padding: 5px 0px;vertical-align:top;" class="prepend-colon"></td>
            <td style="width: 29%; border:none; padding: 5px 0px;">
                <p class="sm-line-sp">1 Original + 1 Copy</p>
            </td>
        </tr>
        </tr>
        <tr style="border:none;">
            <td style="width: 25%; text-align:left; vertical-align:top; border:none; padding: 5px 0px;">
                &nbsp;&nbsp;&nbsp;&nbsp; (B) Packing List 
            </td>
            <td style="width: 35%; text-align:left; vertical-align:top; border:none; padding: 5px 0px;">
                
            </td>
            <td style="width: 1%; border:none;padding: 5px 0px;vertical-align:top;" class="prepend-colon"></td>
            <td style="width: 29%; border:none; padding: 5px 0px;">
                <p class="sm-line-sp">1 Original + 1 Copy</p>
            </td>
        </tr>
        </tr>
        <tr style="border:none;">
            <td style="width: 25%; text-align:left; vertical-align:top; border:none; padding: 5px 0px;">
                &nbsp;&nbsp;&nbsp;&nbsp; (C) GSP
            </td>
            <td style="width: 35%; text-align:left; vertical-align:top; border:none; padding: 5px 0px;">
                
            </td>
            <td style="width: 1%; border:none;padding: 5px 0px;vertical-align:top;" class="prepend-colon"></td>
            <td style="width: 29%; border:none; padding: 5px 0px;">
                <p class="sm-line-sp">1 Original + 1 Copy</p>
            </td>
        </tr>
        </tr>
        <tr style="border:none;">
            <td style="width: 25%; text-align:left; vertical-align:top; border:none; padding: 5px 0px;">
                &nbsp;&nbsp;&nbsp;&nbsp; (B) Bill of Lading 
            </td>
            <td style="width: 35%; text-align:left; vertical-align:top; border:none; padding: 5px 0px;">
                
            </td>
            <td style="width: 1%; border:none;padding: 5px 0px;vertical-align:top;" class="prepend-colon"></td>
            <td style="width: 29%; border:none; padding: 5px 0px;">
                <p class="sm-line-sp">3 Original + 3 Copy</p>
            </td>
        </tr>
    </table>

    <table>
        <thead>
            <tr>
                <th class="nowrap" style="background: #b3cde4; padding: 5px 0px; text-align: center;">PO</th>
                <th class="nowrap" style="background: #b3cde4; padding: 5px 0px; text-align: center;">STYLE #.</th>
                <th class="nowrap" style="background: #b3cde4; padding: 5px 0px; text-align: center;">DESCRIPTION</th>
                <th class="nowrap" style="background: #b3cde4; padding: 5px 0px; text-align: center;">QTY</th>
                <th class="nowrap" style="background: #b3cde4; padding: 5px 0px; text-align: center;">CMT/PC IN<br />USD</th>
                <th class="nowrap" style="background: #b3cde4; padding: 5px 0px; text-align: center;">AMOUNT IN<br />USD</th>
                <th class="nowrap" style="background: #b3cde4; padding: 5px 0px; text-align: center;">FOB PRICE</th>
                <th class="nowrap" style="background: #b3cde4; padding: 5px 0px; text-align: center;">TOTAL<br />FOB PRICE $</th>
                <!-- <th class="nowrap" style="background: #b3cde4; padding: 5px 0px; text-align: center;">MODE</th> -->
            </tr>
        </thead>
        <tbody>
            @php
            $totalQty = 0;
            $totalOtherValue = 0;
            $totalValue = 0;
            @endphp
            @foreach($data['details'] as $key => $value)
            @php
            $totalQty += $value->po_qty;
            $totalOtherValue += $value->other_price * $value->po_qty;
            $totalValue += $value->selling_fob * $value->po_qty;
            @endphp
            <tr>
                <td style="padding: 5px 0px; text-align: center;">{{ $value->po_no }}</td>
                <td style="padding: 5px 0px; text-align: center;">{{ $value->stl_no }}</td>
                <td style="padding: 5px 0px; text-align: center;">{{ $value->gmt_name }}</td>
                <td style="padding: 5px 0px; text-align: center;">{{ $value->po_qty }}</td>
                <td style="padding: 5px 0px; text-align: center;">${{ number_format($value->selling_fob, 2, '.', ',') }}</td>
                <td style="padding: 5px 5px; text-align: right;">${{ number_format($value->selling_fob * $value->po_qty, 2, '.', ',') }}</td>
                <td style="padding: 5px 0px; text-align: center;">{{ number_format($value->other_price, 2, '.', ',') }}</td>
                <td style="padding: 5px 0px; text-align: center;">{{ number_format($value->other_price * $value->po_qty, 2, '.', ',') }}</td>
                <!-- <td style="padding: 5px 0px; text-align: center;">{{ $value->ship_mode }}</td> -->
            </tr>
            @endforeach
            <tr>
                <td style="padding: 5px 0px; text-align: center;" colspan="2">&nbsp;</td>
                <th style="padding: 5px 0px; text-align: center;">TOTAL:</th>
                <th style="padding: 5px 0px; text-align: center;">{{ number_format($data['details']->first()->amendment_contract_qty, 0, '.', ',') }}</th>
                <!-- <th style="padding: 5px 0px; text-align: center;">{{ number_format($totalQty, 0, '.', ',') }}</th> -->
                <td style="padding: 5px 0px; text-align: center;">&nbsp;</td>
                <th style="padding: 5px 0px; text-align: center;">${{ number_format($data['details']->first()->amendment_contract_value, 2, '.', ',') }}</th>
                <!-- <th style="padding: 5px 0px; text-align: center;">${{ number_format($totalValue, 2, '.', ',') }}</th> -->
                <td style="padding: 5px 0px; text-align: center;">&nbsp;</td>
                <th style="padding: 5px 0px; text-align: center;">${{ number_format($totalOtherValue, 2, '.', ',') }}</th>
                <!-- <td style="padding: 5px 5px 5px 0px; text-align: right;">&nbsp;</td> -->
            </tr>
        </tbody>
    </table>

    <P style="text-transform: uppercase;"><b>IN WORDS (CMT): {{ $data['num_to_word']($data['details']->first()->amendment_contract_value) }}</b></P>
    <P style="text-transform: uppercase;"><b>IN WORDS (FOB): {{ $data['num_to_word']($totalOtherValue) }}</b></P>
    
    <table style="width:100%; border-collapse:collapse; border:none; margin-top: 20px;">
        <tr style="border:none;">
            <td style="width:30%; text-align:left; vertical-align:top; border:none; padding: 5px 0px;">
                <p class="sm-line-sp" style="width: 250px; text-align: left;">For & on behalf of</p>
                <p class="sm-line-sp" style="width: 250px; text-align: left;">BORCH TEXTILE GROUP A/S</p>
                <p class="sm-line-sp" style="width: 250px; text-align: left;">&nbsp;</p>
                <p class="sm-line-sp" style="width: 250px; text-align: left; padding: 0; border-bottom: 1px dotted black">&nbsp;</p>
                <p class="sm-line-sp" style="width: 250px; text-align: left; padding: 0;">Authorized Signature.</p>
            </td>
            <td style="width:40%; text-align:center; vertical-align:top; border:none; padding: 5px 0px;">
                &nbsp;
            </td>
            <td style="width:30%; text-align:left; vertical-align:top; border:none; padding: 5px 0px;">
                <p class="sm-line-sp" style="width: 250px; text-align: left;">For & on behalf of</p>
                <p class="sm-line-sp" style="width: 250px; text-align: left;">MBM Garments Ltd.,</p>
                <p class="sm-line-sp" style="width: 250px; text-align: left;">&nbsp;</p>
                <p class="sm-line-sp" style="width: 250px; text-align: left; padding: 0; border-bottom: 1px dotted black">&nbsp;</p>
                <p class="sm-line-sp" style="width: 250px; text-align: left; padding: 0;">Authorized Signature.</p>
            </td>
        </tr>
    </table>
</main>

</body>
</html>
