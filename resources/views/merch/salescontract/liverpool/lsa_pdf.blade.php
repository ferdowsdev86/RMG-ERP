<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Sales Contract {{ $data['sales_contract'] }} | ARAL | ORBICO BUYER | MBM GROUP</title>
    <style>
        @page {
            size: A4;
            margin: 130px 40px 70px 40px; /* top right bottom left */
        }

        body {
            font-family: Calibri, DejaVu Sans, sans-serif;
            font-size: 11px;
        }

        /* --- HEADER --- */
        header {
            position: fixed;
            top: -110px;
            left: 0; right: 0;
        }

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
        table {width:100%; border-collapse:collapse; margin-bottom:10px;}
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
    <div class="row">
        <div class="col">
            <img style="text-align:right !important; max-height: 75px; width:100%" src="{{ public_path('assets/images/aprl/header.png')}}" alt="" >
        </div>
    </div>
</header>

<footer>
    <div class="row">
        <div class="col">
            <img style="text-align:right !important; max-height: 75px; width:100%" src="{{ public_path('assets/images/aprl/footer.png')}}" alt="" >
        </div>
    </div>
</footer>

<main>
    <table style="width:100%; border-collapse:collapse; border:none;">
        <tr style="border:none;">
            <td style="width:40%; text-align:left; vertical-align:top; border:none; padding: 5px 0px;">
                Purchase Contract # {{ $data['ref_contract'] }}
            </td>
            <td style="width:20%; text-align:center; vertical-align:top; border:none; padding: 5px 0px;">
                
            </td>
            <td style="width:40%; border:none; padding: 5px 0px;">
                Issue Date: {{ $data['apparel_issue_date'] }}
            </td>
        </tr>
        <tr style="border:none;">
            <td style="width:40%; text-align:left; vertical-align:top; border:none; padding: 5px 0px;">
                
            </td>
            <td style="width:20%; text-align:center; vertical-align:top; border:none; padding: 5px 0px;">
                
            </td>
            <td style="width:40%; border:none; padding: 5px 0px;">
                
            </td>
        </tr>
        <tr style="border:none;">
            <td style="width:40%; text-align:left; vertical-align:top; border:none; padding: 5px 0px;">
                <p class="sm-line-sp">BUYER:</p>
                <p class="sm-line-sp">APPAREL RESOURCE ASIA PTE LTD</p>
                <p class="sm-line-sp">168 ROBINSON ROAD # 18-02.</p>
                <p class="sm-line-sp">CAPITAL TOWER</p>
                <p class="sm-line-sp">SINGAPORE, 068912</p>
                <p class="sm-line-sp">SINGAPORE</p>
            </td>
            <td style="width:20%; text-align:center; vertical-align:top; border:none; padding: 5px 0px;">
                
            </td>
            <td style="width:40%; border:none; padding: 5px 0px;">
                <p class="sm-line-sp">Manufacturer Name:</p>
                <p class="sm-line-sp">{!! $data['unit']['name'] !!}</p>
                <p class="sm-line-sp">{!! $data['unit']['address'] !!}</p>
            </td>
        </tr>
    </table>

    <p><b>Subject: <span style="text-decoration: underline;">Confirmation of Order Placement</span></b></p>

    <p>Dear Sir,</p>
    <p>Please note that we have confirmed to place the following orders with your company.</p>

    <table style="width:100%; border-collapse:collapse; border:none; margin-left: 30px;">
        <tr style="border:none;">
            <td style="width:5%; text-align:left; vertical-align:top; border:none; padding: 5px 0px;">
                1.
            </td>
            <td style="width:30%; text-align:left; vertical-align:top; border:none; padding: 5px 0px;">
                Ultimate Buyer
            </td>
            <td style="width: 1%; border:none;padding: 5px 0px;vertical-align:top;" class="prepend-colon"></td>
            <td style="width:64%; border:none; padding: 5px 0px;">
                <p class="sm-line-sp">IMPORTADORA GLOBASTIC S.A. DE C.V.</p>
                <p class="sm-line-sp">PROLONGACION VASCO DE QUIROGA 4800</p>
                <p class="sm-line-sp">TORRE 2 PISO 3, COL. SANTA FE CUAJIMALPA</p>
                <p class="sm-line-sp">CUAJIMALPA DE MORELOS, C.P. 05348</p>
                <p class="sm-line-sp">CIUDAD DE MÉXICO, MÉXICO, RFC: IGL090327SE5</p>
            </td>
        </tr>
        <tr style="border:none;">
            <td style="width:5%; text-align:left; vertical-align:top; border:none; padding: 5px 0px;">
                2.
            </td>
            <td style="width:30%; text-align:left; vertical-align:top; border:none; padding: 5px 0px;">
                Item
            </td>
            <td style="width: 1%; border:none;padding: 5px 0px;vertical-align:top;" class="prepend-colon"></td>
            <td style="width:64%; border:none; padding: 5px 0px;">
                {{ $data['garments'] }}
            </td>
        </tr>
        <tr style="border:none;">
            <td style="width:5%; text-align:left; vertical-align:top; border:none; padding: 5px 0px;">
                3.
            </td>
            <td style="width:30%; text-align:left; vertical-align:top; border:none; padding: 5px 0px;">
                Order Details
            </td>
            <td style="width: 1%; border:none;padding: 5px 0px;vertical-align:top;" class="prepend-colon"></td>
            <td style="width:64%; border:none; padding: 5px 0px;">
                <p class="sm-line-sp">As stated below -</p>
            </td>
        </tr>
    </table>

    <table>
        <thead>
            <tr>
                <th class="nowrap" style="background: #b3cde4; padding: 5px 0px; text-align: center;">PO</th>
                <th class="nowrap" style="background: #b3cde4; padding: 5px 0px; text-align: center;">PC9</th>
                <th class="nowrap" style="background: #b3cde4; padding: 5px 0px; text-align: center;">Qty</th>
                <th class="nowrap" style="background: #b3cde4; padding: 5px 0px; text-align: center;">General PO</th>
                <th class="nowrap" style="background: #b3cde4; padding: 5px 0px; text-align: center;">PO Liverpool</th>
                <!-- <th class="nowrap" style="background: #b3cde4; padding: 5px 0px; text-align: center;">IAC Buyer</th> -->
                <th class="nowrap" style="background: #b3cde4; padding: 5px 0px; text-align: center;">Price</th>
                <th class="nowrap" style="background: #b3cde4; padding: 5px 0px; text-align: center;">Total Value</th>
                <th class="nowrap" style="background: #b3cde4; padding: 5px 0px; text-align: center;">Ex-Factory</th>
            </tr>
        </thead>
        <tbody>
            @php
            $totalQty = 0;
            $totalValue = 0;
            @endphp
            @foreach($data['details'] as $key => $value)
            @php
            if($value->po_no == null) {
                $value->fob = $value->fob - ($value->fob * 1 / 100);
                // $value->qty = $value->qty;
            }else{
                $value->fob = $value->fob - ($value->fob * 1 / 100);
            }
            $totalQty += $value->qty;
            $totalValue += $value->fob * $value->qty;
            @endphp
             <tr>
                <td style="padding: 5px 0px; text-align: center;">{{ $value->po_no }}</td>
                <td style="padding: 5px 0px; text-align: center;">{{ $value->clr_name }}</td>
                <td style="padding: 5px 0px; text-align: center;">{{ number_format($value->qty, 0, '.', ',') }}</td>
                <td style="padding: 5px 0px; text-align: center;">--</td>
                <td style="padding: 5px 0px; text-align: center;">--</td>
                <!-- <td style="padding: 5px 0px; text-align: center;">DK</td> -->
                <td style="padding: 5px 5px; text-align: right;">${{ number_format($value->fob, 2, '.', ',') }}</td>
                <td style="padding: 5px 0px; text-align: center;">${{ number_format($value->fob * $value->qty, 2, '.', ',') }}</td>
                <td style="padding: 5px 0px; text-align: center;">{{ Carbon\Carbon::parse($value->ex_factory_date)->format('d-M') }}</td>
            </tr>
            @endforeach
            <tr>
                <td style="padding: 5px 0px; text-align: center;" colspan="2">&nbsp;</td>
                <td style="padding: 5px 0px; text-align: center;">{{ number_format($totalQty, 0, '.', ',') }}</td>
                <td style="padding: 5px 0px; text-align: center;" colspan="3">&nbsp;</td>
                <td style="padding: 5px 5px 5px 0px; text-align: center;">${{ number_format($totalValue, 2, '.', ',') }}</td>
                <td style="padding: 5px 0px; text-align: center;">&nbsp;</td>
            </tr>
        </tbody>
    </table>
    <p style="text-transform: uppercase;"><b>IN WORD: {{convert_number_to_words((float)number_format($totalValue, 2, '.', ''), 'USD')}} ONLY.</b></p>

    <table style="width:100%; border-collapse:collapse; border:none; margin-left: 30px;">
        <tr style="border:none;">
            <td style="width:5%; text-align:left; vertical-align:top; border:none; padding: 5px 0px;">
                4.
            </td>
            <td style="width:30%; text-align:left; vertical-align:top; border:none; padding: 5px 0px;">
                Port of Shipment
            </td>
            <td style="width: 1%; border:none;padding: 5px 0px;vertical-align:top;" class="prepend-colon"></td>
            <td style="width:64%; border:none; padding: 5px 0px;">
                <p class="sm-line-sp">Chittagong / Dhaka</p>
            </td>
        </tr>
        <tr style="border:none;">
            <td style="width:5%; text-align:left; vertical-align:top; border:none; padding: 5px 0px;">
                5.
            </td>
            <td style="width:30%; text-align:left; vertical-align:top; border:none; padding: 5px 0px;">
                Shipment To
            </td>
            <td style="width: 1%; border:none;padding: 5px 0px;vertical-align:top;" class="prepend-colon"></td>
            <td style="width:64%; border:none; padding: 5px 0px;">
                <p class="sm-line-sp">Carretera Libramiento Sur No. 6-Edificio 1, Texcacoa, 54605 Tepotzotlán, Estado de</p>
                <p class="sm-line-sp">México. (LOGISFASHION) LILIA ROXANA GÓMEZ CABRERA</p>
            </td>
        </tr>
        <tr style="border:none;">
            <td style="width:5%; text-align:left; vertical-align:top; border:none; padding: 5px 0px;">
                &nbsp;
            </td>
            <td style="width:95%; border:none; padding: 5px 0px;" colspan="3">
                <p class="sm-line-sp">Payment terms: BY (TT) 25 DAYS FROM THE BL DATE, BUYER WILL MAKE THE PAYMENT TO SHIPPER /BENEFICIARY BY WIRE TRANSFER AFTER SHIPMENT OF GOODS IMMEDIATELY AND SHIPPER WILL SEND THE BANK ENDORSED OBL'S TO CUSTOMER UPON RECEIVED OF THE PAYMENT.</p>
            </td>
        </tr>
        <tr style="border:none;">
            <td style="width:5%; text-align:left; vertical-align:top; border:none; padding: 5px 0px;">
                6.
            </td>
            <td style="width:30%; text-align:left; vertical-align:top; border:none; padding: 5px 0px;">
                Name of & Address of consignee
            </td>
            <td style="width: 1%; border:none;padding: 5px 0px;vertical-align:top;" class="prepend-colon"></td>
            <td style="width:64%; border:none; padding: 5px 0px;">
                <p class="sm-line-sp">IMPORTADORA GLOBASTIC S.A. DE C.V.</p>
                <p class="sm-line-sp">PROLONGACION VASCO DE QUIROGA 4800</p>
                <p class="sm-line-sp">TORRE 2 PISO 3, COL. SANTA FE CUAJIMALPA</p>
                <p class="sm-line-sp">CUAJIMALPA DE MORELOS, C.P. 05348</p>
                <p class="sm-line-sp">CIUDAD DE MÉXICO, MÉXICO</p>
                <p class="sm-line-sp">RFC: IGL090327SE5350 5th Avenue</p>
            </td>
        </tr>
        <tr style="border:none;">
            <td style="width:5%; text-align:left; vertical-align:top; border:none; padding: 5px 0px;">
               7.
            </td>
            <td style="width:30%; text-align:left; vertical-align:top; border:none; padding: 5px 0px;">
                Inco Term
            </td>
            <td style="width: 1%; border:none;padding: 5px 0px;vertical-align:top;" class="prepend-colon"></td>
            <td style="width:64%; border:none; padding: 5px 0px;">
                <p class="sm-line-sp">FOB/CFR/CIF/FCA/CPT/EXW</p>
            </td>
        </tr>
        <tr style="border:none;">
            <td style="width:5%; text-align:left; vertical-align:top; border:none; padding: 5px 0px;">
                8.
            </td>
            <td style="width:30%; text-align:left; vertical-align:top; border:none; padding: 5px 0px;">
                Documents Require
            </td>
            <td style="width: 1%; border:none;padding: 5px 0px;vertical-align:top;" class="prepend-colon"></td>
            <td style="width:64%; border:none; padding: 5px 0px;">
                <p class="sm-line-sp">Commercial Invoice, Packing list, C/O, MCD, Non-Quota Statement, Beneficiary Certificate, B/L, F.C.R. etc.</p>
            </td>
        </tr>
        <tr style="border:none;">
            <td style="width:5%; text-align:left; vertical-align:top; border:none; padding: 5px 0px;">
                9.
            </td>
            <td style="width:30%; text-align:left; vertical-align:top; border:none; padding: 5px 0px;">
                Ultimate Buyer Bank
            </td>
            <td style="width: 1%; border:none;padding: 5px 0px;vertical-align:top;" class="prepend-colon"></td>
            <td style="width:64%; border:none; padding: 5px 0px;">
                <p class="sm-line-sp">IMPORTADORA GLOBASTIC S.A. DE C.V.</p>
                <p class="sm-line-sp">Bank:                     Citibank NA</p>
                <p class="sm-line-sp">Account #:            36935967</p>
                <p class="sm-line-sp">SWIFT:                   CITIUS33</p>
                <p class="sm-line-sp">Aba or Routing:    021000089</p>
                <p class="sm-line-sp">Branch Number:   940</p>
                <p class="sm-line-sp">Address:       388 Greenwich Street, New York, NY, 10013, USA</p>
                <p class="sm-line-sp">City / State:  New York, NY</p>
            </td>
        </tr>
        <tr style="border:none;">
            <td style="width:5%; text-align:left; vertical-align:top; border:none; padding: 5px 0px;">
                10.
            </td>
            <td style="width:30%; text-align:left; vertical-align:top; border:none; padding: 5px 0px;">
                Buyer Bank
            </td>
            <td style="width: 1%; border:none;padding: 5px 0px;vertical-align:top;" class="prepend-colon"></td>
            <td style="width:64%; border:none; padding: 5px 0px;">
                <p class="sm-line-sp">THE HONGKONG AND SHANGHAI</p>
                <p class="sm-line-sp">BANKING CORPORATION,</p>
                <p class="sm-line-sp">50 RAFFLES PLACE, SINGAPORE LAND TOWER, #01-03</p>
                <p class="sm-line-sp">SINGAPORE 048623, SINGAPORE, SG</p>
                <p class="sm-line-sp">SWIFT Code: HSBCSGSG</p>
                <p class="sm-line-sp">Account No: 260-648449-178</p>
            </td>
        </tr>
        <tr style="border:none;">
            <td style="width:5%; text-align:left; vertical-align:top; border:none; padding: 5px 0px;">
                11.
            </td>
            <td style="width:30%; text-align:left; vertical-align:top; border:none; padding: 5px 0px;">
                Expire Date
            </td>
            <td style="width: 1%; border:none;padding: 5px 0px;vertical-align:top;" class="prepend-colon"></td>
            <td style="width:64%; border:none; padding: 5px 0px;">
                {{ Carbon\Carbon::parse($data['expire_date'])->format('d/m/Y') }}
            </td>
        </tr>
        <tr style="border:none;">
            <td style="width:5%; text-align:left; vertical-align:top; border:none; padding: 5px 0px;">
                12.
            </td>
            <td colspan="3" style="width:95%; text-align:left; vertical-align:top; border:none; padding: 5px 0px;">
                Tolerance: Quantity & Value 5% more or less is acceptable.
            </td>
        </tr>
        <tr style="border:none;">
            <td style="width:5%; text-align:left; vertical-align:top; border:none; padding: 5px 0px;">
                13.
            </td>
            <td colspan="3" style="width: 95%; text-align:left; vertical-align:top; border:none; padding: 5px 0px;">
                <p class="sm-line-sp">Terms and Conditions: The Purchase Order Terms and Conditions previously acknowledged by your company shall govern this order. In the event of any conflict or inconsistency between the terms and conditions of this letter and any terms or conditions set forth in the Terms and Conditions, the terms and conditions set forth in the Terms and Conditions shall prevail.</p>
            </td>
        </tr>
    </table>

    <table style="width:100%; border-collapse:collapse; border:none; margin-top: 20px;">
        <tr style="border:none;">
            <td style="width:40%; text-align:left; vertical-align:top; border:none; padding: 5px 0px;">
                <p class="sm-line-sp" style="width: 250px; text-align: left; text-decoration: underline;">Manufacturer/Exporter:</p>
                <p class="sm-line-sp" style="width: 250px; text-align: left; padding: 0;">For and and on behalf of</p>
                <p class="sm-line-sp" style="width: 250px; text-align: left; padding: 0;">{{ $data['unit']['name'] }}</p>
            </td>
            <td style="width:20%; text-align:center; vertical-align:top; border:none; padding: 5px 0px;">
                
            </td>
            <td style="width:40%; border:none; padding: 5px 0px;">
                <p class="sm-line-sp" style="width: 250px; text-align: left; margin-top: 100px; text-decoration: underline;">Buyer:</p>
                <p class="sm-line-sp" style="width: 250px; text-align: left; padding: 0;">For and and on behalf of</p>
                <p class="sm-line-sp" style="width: 250px; text-align: left; padding: 0;">APPAREL RESOURCE ASIA PTE. LTD.</p>
            </td>
        </tr>
        <tr style="border:none;">
            <td style="width:40%; text-align:left; vertical-align:top; border:none; padding: 5px 0px;">
                <p style="border-top: 1px dotted black; width: 250px; text-align: left; margin-top: 70px;">Authorized Signature</p>
            </td>
            <td style="width:20%; text-align:center; vertical-align:top; border:none; padding: 5px 0px;">
                
            </td>
            <td style="width:40%; border:none; padding: 5px 0px;">
                <p style="border-top: 1px dotted black; width: 250px; text-align: left; margin-top: 70px;">Authorized Signature</p>
            </td>
        </tr>
    </table>
</main>
</body>
</html>
