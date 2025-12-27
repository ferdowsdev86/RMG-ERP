<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Sales Contract {{ $data['sales_contract'] }} | IAC BUYER | MBM GROUP</title>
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
        header::after {
            content: "";
            display: block;
            width: 100%;
            border-top: 0.5px solid #000;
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
    <table style="width:100%; border-collapse:collapse; border:none;">
        <tr style="border:none;">
            <td style="width:20%; text-align:center; vertical-align:top; border:none; padding:0;">
                <img src="{{ public_path('assets/images/buyer/iac-logo.jpg') }}" alt="Logo" style="height:80px; width:auto;">
            </td>
            <td style="width:60%; text-align:center; vertical-align:top; border:none; padding:0;">
                <h1 style="margin:0; font-size:21px; font-weight:normal; letter-spacing:0.7px;">
                    International Apparel Corp.
                </h1>
                <p style="margin:1px 0; font-size:13px;">
                    Edificios Time Square Plaza <sup>2nd</sup> Floor, Calle 58, Obarrio, <br /> Panama Rep of Panama
                </p>
            </td>
            <td style="width:20%; border:none; padding:0;"></td>
        </tr>
    </table>
</header>

<main>
    <table style="width:100%; border-collapse:collapse; border:none;">
        <tr style="border:none;">
            <td style="width:30%; text-align:left; vertical-align:top; border:none; padding: 5px 0px;">
                
            </td>
            <td style="width:30%; text-align:center; vertical-align:top; border:none; padding: 5px 0px;">
                
            </td>
            <td style="width:40%; border:none; padding: 5px 0px;">
                Purchase Contract # {{ $data['sales_contract'] }}
            </td>
        </tr>
        <tr style="border:none;">
            <td style="width:30%; text-align:left; vertical-align:top; border:none; padding: 5px 0px;">
                To
            </td>
            <td style="width:30%; text-align:center; vertical-align:top; border:none; padding: 5px 0px;">
                
            </td>
            <td style="width:40%; border:none; padding: 5px 0px;">
                Issue Date: {{ $data['contract_issue_date'] }}
            </td>
        </tr>
        <tr style="border:none;">
            <td style="width:30%; text-align:left; vertical-align:top; border:none; padding: 5px 0px;">
                <p class="sm-line-sp">{{ $data['unit']['name'] }}</p>
                <p class="sm-line-sp">{!! $data['details'][0]->hr_unit_address !!}</p>
            </td>
            <td style="width:30%; text-align:center; vertical-align:top; border:none; padding: 5px 0px;">
                
            </td>
            <td style="width:40%; border:none; padding: 5px 0px;">
                <p class="sm-line-sp">Manufacturer Name:</p>
                <p class="sm-line-sp">{!! $data['unit']['name'] !!}</p>
                <p class="sm-line-sp">{!! $data['details'][0]->hr_unit_address !!}</p>
            </td>
        </tr>
    </table>

    <p><b>Vendor: {{$data['details'][0]->hr_unit_name}}</b></p>

    <p><b>Subject: <span style="text-decoration: underline;">Confirmation of Order Placement</span></b></p>

    <p>Dear Sir,</p>
    <p>Please note that we have confirmed to place the following orders with your company.</p>

    <table style="width:100%; border-collapse:collapse; border:none; margin-left: 30px;">
        <tr style="border:none;">
            <td style="width:5%; text-align:left; vertical-align:top; border:none; padding: 5px 0px;">
                1.
            </td>
            <td style="width:25%; text-align:left; vertical-align:top; border:none; padding: 5px 0px;">
                Placement Memorandum No.
            </td>
            <td style="width: 1%; border:none;padding: 5px 0px;vertical-align:top;" class="prepend-colon"></td>
            <td style="width:69%; border:none; padding: 5px 0px;">
                <p class="sm-line-sp">{{ $data['sales_contract'] }}</p>
            </td>
        </tr>
        <tr style="border:none;">
            <td style="width:5%; text-align:left; vertical-align:top; border:none; padding: 5px 0px;">
                2.
            </td>
            <td style="width:25%; text-align:left; vertical-align:top; border:none; padding: 5px 0px;">
                1<sup>st</sup> Party
            </td>
            <td style="width: 1%; border:none;padding: 5px 0px;vertical-align:top;" class="prepend-colon"></td>
            <td style="width:69%; border:none; padding: 5px 0px;">
                <p class="sm-line-sp">International Apparel Corp.</p>
                <p class="sm-line-sp">Edificios Time Square Plaza 2nd Floor</p>
                <p class="sm-line-sp">Calle 58, Obarrio</p>
                <p class="sm-line-sp">Panama Rep of Panama</p>
                <p class="sm-line-sp">DK INTERNATIONAL</p>
                <p class="sm-line-sp">Urbanización Obarrio, Calle 57 y 58 Abel</p>
                <p class="sm-line-sp">Bravo, Edificio Time Square Plaza</p>
                <p class="sm-line-sp">Ciudad de Panamá, Panamá</p>
            </td>
        </tr>
        <tr style="border:none;">
            <td style="width:5%; text-align:left; vertical-align:top; border:none; padding: 5px 0px;">
                3.
            </td>
            <td style="width:25%; text-align:left; vertical-align:top; border:none; padding: 5px 0px;">
                Item
            </td>
            <td style="width: 1%; border:none;padding: 5px 0px;vertical-align:top;" class="prepend-colon"></td>
            <td style="width:69%; border:none; padding: 5px 0px;">
                {{ $data['garments'] }}
            </td>
        </tr>
        <tr style="border:none;">
            <td style="width:5%; text-align:left; vertical-align:top; border:none; padding: 5px 0px;">
                4.
            </td>
            <td style="width:25%; text-align:left; vertical-align:top; border:none; padding: 5px 0px;">
                Order Details
            </td>
            <td style="width: 1%; border:none;padding: 5px 0px;vertical-align:top;" class="prepend-colon"></td>
            <td style="width:69%; border:none; padding: 5px 0px;">
                <p class="sm-line-sp">As stated below -</p>
            </td>
        </tr>
    </table>

    <table>
        <thead>
            <tr>
                <th class="nowrap" style="background: #b3cde4; padding: 5px 0px; text-align: center;">Product Code</th>
                <th class="nowrap" style="background: #b3cde4; padding: 5px 0px; text-align: center;">Plant Code</th>
                <th class="nowrap" style="background: #b3cde4; padding: 5px 0px; text-align: center;">PO Issued Qty</th>
                <th class="nowrap" style="background: #b3cde4; padding: 5px 0px; text-align: center;">Original Ex-fty</th>
                <th class="nowrap" style="background: #b3cde4; padding: 5px 0px; text-align: center;">PO Issued</th>
                <th class="nowrap" style="background: #b3cde4; padding: 5px 0px; text-align: center;">IAC Buyer</th>
                <th class="nowrap" style="background: #b3cde4; padding: 5px 0px; text-align: center;">Ex-Fty as per centric</th>
                <th class="nowrap" style="background: #b3cde4; padding: 5px 0px; text-align: center;">FOB Price</th>
                <th class="nowrap" style="background: #b3cde4; padding: 5px 0px; text-align: center;">PO Value</th>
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
                $value->country_fob = $value->order_fob;
                $value->po_qty = $value->order_qty;
            }
            $totalQty += $value->qty;
            $totalValue += $value->fob * $value->qty;
            @endphp
            <tr>
                <td style="padding: 5px 0px; text-align: center;">{{ $value->stl_product_name }}</td>
                <td style="padding: 5px 0px; text-align: center;">{{ $value->cnt_code }}</td>
                <td style="padding: 5px 0px; text-align: center;">{{ number_format($value->qty, 0, '.', ',') }}</td>
                <td style="padding: 5px 0px; text-align: center;">{{ $value->ex_factory_date }}</td>
                <td style="padding: 5px 0px; text-align: center;">{{ $value->po_no }}</td>
                <td style="padding: 5px 0px; text-align: center;">DK</td>
                <td style="padding: 5px 0px; text-align: center;">{{ $value->ex_factory_date }}</td>
                <td style="padding: 5px 5px; text-align: right;">${{ number_format($value->fob, 2, '.', ',') }}</td>
                <td style="padding: 5px 0px; text-align: center;">${{ number_format($value->fob * $value->qty, 2, '.', ',') }}</td>
            </tr>
            @endforeach
            <tr>
                <td style="padding: 5px 0px; text-align: center;">&nbsp;</td>
                <td style="padding: 5px 0px; text-align: center;">TOTAL:</td>
                <td style="padding: 5px 0px; text-align: center;">{{ number_format($totalQty, 0, '.', ',') }}</td>
                <td style="padding: 5px 0px; text-align: center;" colspan="5">&nbsp;</td>
                <td style="padding: 5px 5px 5px 0px; text-align: right;">${{ number_format($totalValue, 2, '.', ',') }}</td>
            </tr>
        </tbody>
    </table>
    <p>Purchase contract No. {{ $data['sales_contract'] }}</p>
    <p style="text-transform: uppercase;"><b>IN WORD: {{convert_number_to_words((float)round($totalValue, 2), 'USD')}} ONLY.</b></p>

    <table style="width:100%; border-collapse:collapse; border:none; margin-left: 30px;">
        <tr style="border:none;">
            <td style="width:5%; text-align:left; vertical-align:top; border:none; padding: 5px 0px;">
                5.
            </td>
            <td style="width:25%; text-align:left; vertical-align:top; border:none; padding: 5px 0px;">
                Port of Shipment
            </td>
            <td style="width: 1%; border:none;padding: 5px 0px;vertical-align:top;" class="prepend-colon"></td>
            <td style="width:69%; border:none; padding: 5px 0px;">
                <p class="sm-line-sp">Chittagong / Dhaka</p>
            </td>
        </tr>
        <tr style="border:none;">
            <td style="width:5%; text-align:left; vertical-align:top; border:none; padding: 5px 0px;">
                6.
            </td>
            <td style="width:25%; text-align:left; vertical-align:top; border:none; padding: 5px 0px;">
                Shipment To
            </td>
            <td style="width: 1%; border:none;padding: 5px 0px;vertical-align:top;" class="prepend-colon"></td>
            <td style="width:69%; border:none; padding: 5px 0px;">
                <p class="sm-line-sp">International Apparel Corp. </p>
                <p class="sm-line-sp">&nbsp;</p>
                <div class="sm-line-sp">
                    LOCAL 5 Manzana 50 Avenida 
                </div>
                <div class="sm-line-sp">
                    6 Con Calle 5 
                </div>
                <div class="sm-line-sp">
                    Zona Libre De
                </div>
                <div class="sm-line-sp">
                    Colon,PTY-0301,Panama 
                </div>
                <p class="sm-line-sp">&nbsp;</p>
                <div class="sm-line-sp">
                    EIT LOGISTICA 
                </div>
                <div class="sm-line-sp">
                    Los maitenes 11600, Región Metropolitana, Pudahuel, Chile
                </div>
                <div class="sm-line-sp">
                    TSANET PERÚ S.A.C.
                </div>
                <div class="sm-line-sp">
                    Carretera. Panamericana Sur KM 38 Punta 
                </div>
                <div class="sm-line-sp">
                    Hermosa, BSF Almacenes del Perú, Lima 24, Peru
                </div>
            </td>
        </tr>
        <tr style="border:none;">
            <td style="width:5%; text-align:left; vertical-align:top; border:none; padding: 5px 0px;">
                7.
            </td>
            <td colspan="3" style="width: 95%; text-align:left; vertical-align:top; border:none; padding: 5px 0px;">
                <p class="sm-line-sp">Payment terms: LC AT SIGHT</p>
            </td>
        </tr>
        <tr style="border:none;">
            <td style="width:5%; text-align:left; vertical-align:top; border:none; padding: 5px 0px;">
                8.
            </td>
            <td style="width:25%; text-align:left; vertical-align:top; border:none; padding: 5px 0px;">
                Name of & Address of consignee
            </td>
            <td style="width: 1%; border:none;padding: 5px 0px;vertical-align:top;" class="prepend-colon"></td>
            <td style="width:69%; border:none; padding: 5px 0px;">
                <p class="sm-line-sp">International Apparel Corp.</p>
                <p class="sm-line-sp"> Edificios Time Square Plaza 2nd Floor</p>
                <p class="sm-line-sp">Calle 58, Obarrio</p>
                <p class="sm-line-sp">Panama Rep of Panama </p>
                <p class="sm-line-sp">DK INTERNATIONAL</p>
                <p class="sm-line-sp">Urbanización Obarrio, Calle 57 y 58 Abel</p>
                <p class="sm-line-sp">Bravo, Edificio Time Square Plaza</p>
                <p class="sm-line-sp">Ciudad de Panamá, Panamá</p>
            </td>
        </tr>
        <tr style="border:none;">
            <td style="width:5%; text-align:left; vertical-align:top; border:none; padding: 5px 0px;">
                9.
            </td>
            <td style="width:25%; text-align:left; vertical-align:top; border:none; padding: 5px 0px;">
                Forwarder Name
            </td>
            <td style="width: 1%; border:none;padding: 5px 0px;vertical-align:top;" class="prepend-colon"></td>
            <td style="width:69%; border:none; padding: 5px 0px;">
                <p class="sm-line-sp">MAERSK / DAMCO USA INC.</p>
            </td>
        </tr>
        <tr style="border:none;">
            <td style="width:5%; text-align:left; vertical-align:top; border:none; padding: 5px 0px;">
                10.
            </td>
            <td style="width:25%; text-align:left; vertical-align:top; border:none; padding: 5px 0px;">
                Inco Term
            </td>
            <td style="width: 1%; border:none;padding: 5px 0px;vertical-align:top;" class="prepend-colon"></td>
            <td style="width:69%; border:none; padding: 5px 0px;">
                <p class="sm-line-sp">FOB</p>
            </td>
        </tr>
        <tr style="border:none;">
            <td style="width:5%; text-align:left; vertical-align:top; border:none; padding: 5px 0px;">
                11.
            </td>
            <td style="width:25%; text-align:left; vertical-align:top; border:none; padding: 5px 0px;">
                Documents Require
            </td>
            <td style="width: 1%; border:none;padding: 5px 0px;vertical-align:top;" class="prepend-colon"></td>
            <td style="width:69%; border:none; padding: 5px 0px;">
                <p class="sm-line-sp">Commercial Invoice, Packing list, C/O, MCD, Non-Quota Statement, Beneficiary Certificate, B/L, F.C.R. etc.</p>
            </td>
        </tr>
        <tr style="border:none;">
            <td style="width:5%; text-align:left; vertical-align:top; border:none; padding: 5px 0px;">
                12.
            </td>
            <td style="width:25%; text-align:left; vertical-align:top; border:none; padding: 5px 0px;">
                Applicant (1st Party) Bank
            </td>
            <td style="width: 1%; border:none;padding: 5px 0px;vertical-align:top;" class="prepend-colon"></td>
            <td style="width:69%; border:none; padding: 5px 0px;">
                <p class="sm-line-sp">International Apparel Corp</p>
                <p class="sm-line-sp"><b>Account Number:</b> 109877580</p>
                <p class="sm-line-sp">Banistmo, S.A.</p>
                <p class="sm-line-sp"><b>SWIFT Code:</b> MIDLPAPA</p>
                <p class="sm-line-sp"><b>Address:</b> Torre Banistmo, Calle 50</p>
                <p class="sm-line-sp">Panama City, Republic of Panama</p>

                <p class="sm-line-sp">&nbsp;</p>
                
                <p class="sm-line-sp">DK International Corporation, S.A.</p>
                <p class="sm-line-sp"><b>Account Number:</b 3380003932</p>
                <p class="sm-line-sp">Banistmo, S.A.</p>
                <p class="sm-line-sp"><b>SWIFT Code:</b> MIDLPAPA</p>
                <p class="sm-line-sp"><b>Address:</b> Torre Banistmo, Calle 50</p>
                <p class="sm-line-sp">Panama City, Republic of Panama</p>
            </td>
        </tr>
        <tr style="border:none;">
            <td style="width:5%; text-align:left; vertical-align:top; border:none; padding: 5px 0px;">
                13.
            </td>
            <td style="width:25%; text-align:left; vertical-align:top; border:none; padding: 5px 0px;">
                Beneficiary Bank
            </td>
            <td style="width: 1%; border:none;padding: 5px 0px;vertical-align:top;" class="prepend-colon"></td>
            <td style="width:69%; border:none; padding: 5px 0px;">
                &nbsp;
            </td>
        </tr>
        <tr style="border:none;">
            <td style="width:5%; text-align:left; vertical-align:top; border:none; padding: 5px 0px;">
                14.
            </td>
            <td style="width:25%; text-align:left; vertical-align:top; border:none; padding: 5px 0px;">
                Expiry Date
            </td>
            <td style="width: 1%; border:none;padding: 5px 0px;vertical-align:top;" class="prepend-colon"></td>
            <td style="width:69%; border:none; padding: 5px 0px;">
                <p class="sm-line-sp">{{ \Carbon\Carbon::parse($data['last_shipment_date'])->format('d/m/Y') }}</p>
            </td>
        </tr>
        <tr style="border:none;">
            <td style="width:5%; text-align:left; vertical-align:top; border:none; padding: 5px 0px;">
                15.
            </td>
            <td style="width:25%; text-align:left; vertical-align:top; border:none; padding: 5px 0px;">
                Notify Party
            </td>
            <td style="width: 1%; border:none;padding: 5px 0px;vertical-align:top;" class="prepend-colon"></td>
            <td style="width:69%; border:none; padding: 5px 0px;">
                <p class="sm-line-sp">International Apparel Corp.</p>
                <p class="sm-line-sp">Edificios Time Square Plaza 2nd Floor</p>
                <p class="sm-line-sp">Calle 58, Obarrio</p>
                <p class="sm-line-sp"> Panama Rep of Panama</p>
                <p class="sm-line-sp">DK INTERNATIONAL</p>
                <p class="sm-line-sp">Urbanización Obarrio, Calle 57 y 58 Abel</p>
                <p class="sm-line-sp">Bravo, Edificio Time Square Plaza</p>
                <p class="sm-line-sp">Ciudad de Panamá, Panamá</p>
            </td>
        </tr>
        <tr style="border:none;">
            <td style="width:5%; text-align:left; vertical-align:top; border:none; padding: 5px 0px;">
                16.
            </td>
            <td colspan="3" style="width: 95%; text-align:left; vertical-align:top; border:none; padding: 5px 0px;">
                <p class="sm-line-sp">Tolerance: Quantity & Value 5% more or less is acceptable.</p>
            </td>
        </tr>
        <tr style="border:none;">
            <td style="width:5%; text-align:left; vertical-align:top; border:none; padding: 5px 0px;">
                17.
            </td>
            <td colspan="3" style="width: 95%; text-align:left; vertical-align:top; border:none; padding: 5px 0px;">
                <p class="sm-line-sp">Terms and Conditions: The Purchase Order Terms and Conditions previously acknowledged by your company shall govern this order. In the event of any conflict or inconsistency between the terms and conditions of this letter and any terms or conditions set forth in the Terms and Conditions, the terms and conditions set forth in the Terms and Conditions shall prevail.</p>
            </td>
        </tr>
    </table>
    
    <table style="width:100%; border-collapse:collapse; border:none; margin-top: 20px;">
        <tr style="border:none;">
            <td style="width:40%; text-align:left; vertical-align:top; border:none; padding: 5px 0px;">
                <p class="sm-line-sp" style="width: 250px; text-align: left; text-decoration: underline;">&nbsp;</p>
                <p class="sm-line-sp" style="width: 250px; text-align: left; padding: 0; border-bottom: 1px dotted black">&nbsp;</p>
                <p class="sm-line-sp" style="width: 250px; text-align: left; padding: 0;">Authorized Signature (On IAC Behalf)</p>
            </td>
            <td style="width:20%; text-align:center; vertical-align:top; border:none; padding: 5px 0px;">
                &nbsp;
            </td>
            <td style="width:40%; border:none; padding: 5px 0px;">
                &nbsp;
            </td>
        </tr>
    </table>
</main>

</body>
</html>
