<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Sales Contract {{ $data['sales_contract'] }} | CENTRIC BUYER | MBM GROUP</title>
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
                <img src="{{ public_path('assets/images/buyer/centric-logo.png') }}" alt="Logo" style="height:60px; width:auto;">
            </td>
            <td style="width:60%; text-align:center; vertical-align:top; border:none; padding:0;">
                <h1 style="margin:0; font-size:21px; font-weight:normal; letter-spacing:0.7px;">
                    Centric Fashion LLC
                </h1>
                <p style="margin:1px 0; font-size:13px;">
                    350 <sup>5th</sup> Avenue, New York, NY, 10118, UNITED STATES
                </p>
                <p style="margin:1px 0; font-size:13px;">
                    Phone: (646) 839-7471 &nbsp;&nbsp; Fax: (646) 839-7471
                </p>
            </td>
            <td style="width:20%; border:none; padding:0;"></td>
        </tr>
    </table>
</header>

{{-- <footer>
    <p>Centric CAN Apparel &amp; Acc ULC</p>
    <p>400 Sauve West MONTREAL, QC, H3L 1Z8 CANADA</p>
    <p>Phone: (514) 388-1972 &nbsp;&nbsp; Fax: (514) 388-1972</p>
</footer> --}}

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

        @if ($data['amendment_no'] > 0)
        <tr style="border:none;">
            <td style="width:30%; text-align:left; vertical-align:top; border:none; padding: 5px 0px;">
                
            </td>
            <td style="width:30%; text-align:center; vertical-align:top; border:none; padding: 5px 0px;">
                
            </td>
            <td style="width:40%; border:none; padding: 5px 0px;">
                Amendment # {{ $data['amendment_no'] }}
            </td>
        </tr>
        @endif
        {{-- <tr style="border:none;">
            <td style="width:30%; text-align:left; vertical-align:top; border:none; padding: 5px 0px;">
                &nbsp;
            </td>
            <td style="width:30%; text-align:center; vertical-align:top; border:none; padding: 5px 0px;">
                &nbsp;
            </td>
            <td style="width:40%; border:none; padding: 5px 0px;">
               &nbsp;
            </td>
        </tr> --}}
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
                <p class="sm-line-sp">APPAREL RESOURCE ASIA PTE LTD</p>
                <p class="sm-line-sp">168 ROBINSON ROAD # 18-02.</p>
                <p class="sm-line-sp">CAPITAL TOWER</p>
                <p class="sm-line-sp">SINGAPORE, Singapore, 068912</p>
                <p class="sm-line-sp">SINGAPORE</p>
            </td>
            <td style="width:30%; text-align:center; vertical-align:top; border:none; padding: 5px 0px;">
                
            </td>
            <td style="width:40%; border:none; padding: 5px 0px;">
                <p class="sm-line-sp">Manufacturer Name:</p>
                <p class="sm-line-sp">{!! $data['unit']['name'] !!}</p>
                <p class="sm-line-sp">{!! $data['unit']['address'] !!}</p>
            </td>
        </tr>
    </table>

    <p><b>Vendor: APPAREL RESOURCE ASIA PTE LTD.</b></p>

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
                <p class="sm-line-sp">Centric Fashion LLC</p>
                <p class="sm-line-sp">350 5th Avenue</p>
                <p class="sm-line-sp">New York, NY, 10118</p>
                <p class="sm-line-sp">UNITED STATES</p>
                <p class="sm-line-sp">Phone: (646) 839-7471. Fax: (646) 839-7471</p>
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
                <th class="nowrap" style="background: #b3cde4; padding: 5px 0px; text-align: center;">STYLE NAME</th>
                <th class="nowrap" style="background: #b3cde4; padding: 5px 0px; text-align: center;">ORDER</th>
                <th class="nowrap" style="background: #b3cde4; padding: 5px 0px; text-align: center;">MATERIAL NO.</th>
                <th class="nowrap" style="background: #b3cde4; padding: 5px 0px; text-align: center;">PO NO.</th>
                <th class="nowrap" style="background: #b3cde4; padding: 5px 0px; text-align: center;">FOB PRICE</th>
                <th class="nowrap" style="background: #b3cde4; padding: 5px 0px; text-align: center;">QUANTITY</th>
                <th class="nowrap" style="background: #b3cde4; padding: 5px 0px; text-align: center;">PO VALUE</th>
                <th class="nowrap" style="background: #b3cde4; padding: 5px 0px; text-align: center;">EX-FACTORY (CRD)</th>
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
                $value->selling_fob = $value->order_fob;
                $value->po_qty = $value->order_qty;
            }
            $totalQty += $value->po_qty;
            $totalValue += $value->selling_fob * $value->po_qty;
            @endphp
            <tr>
                <td style="padding: 5px 0px; text-align: center;">{{ $value->stl_product_name }}</td>
                <td style="padding: 5px 0px; text-align: center;">{{ $value->order_no }}</td>
                <td style="padding: 5px 0px; text-align: center;">{{ $value->clr_name }}</td>
                <td style="padding: 5px 0px; text-align: center;">{{ $value->po_no }}</td>
                <td style="padding: 5px 5px; text-align: right;">${{ number_format($value->selling_fob, 2, '.', ',') }}</td>
                <td style="padding: 5px 0px; text-align: center;">{{ number_format($value->po_qty, 0, '.', ',') }}</td>
                <td style="padding: 5px 5px; text-align: right;">${{ number_format($value->selling_fob * $value->po_qty, 2, '.', ',') }}</td>
                <td style="padding: 5px 0px; text-align: center;">{{ $value->po_ex_fty }}</td>
            </tr>
            @endforeach
            <tr>
                <td style="padding: 5px 0px; text-align: center;">&nbsp;</td>
                <td style="padding: 5px 0px; text-align: center;">TOTAL:</td>
                <td style="padding: 5px 0px; text-align: center;" colspan="3">&nbsp;</td>
                <td style="padding: 5px 0px; text-align: center;">{{ number_format($totalQty, 0, '.', ',') }}</td>
                <td style="padding: 5px 5px 5px 0px; text-align: right;">${{ number_format($totalValue, 2, '.', ',') }}</td>
                <td style="padding: 5px 0px; text-align: center;">&nbsp;</td>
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
                {{-- <p class="sm-line-sp">CANADA , PORT  - MONTREAL, TORONTO, VANCOUVER.</p> --}}
                <p class="sm-line-sp">USA – LOS ANGELES, SEATTLE, NEW JERSEY</p>
            </td>
        </tr>
        <tr style="border:none;">
            <td style="width:5%; text-align:left; vertical-align:top; border:none; padding: 5px 0px;">
                7.
            </td>
            <td colspan="3" style="width: 95%; text-align:left; vertical-align:top; border:none; padding: 5px 0px;">
                <p class="sm-line-sp">Payment terms: BY (TT) 25 DAYS FROM THE BL DATE, CUSTOMER (1ST PARTY) WILL MAKE THE PAYMENT TO SHIPPER /BENEFICIARY AFTER DEDUCTION OF 2% COMMISSION BY WIRE TRANSFER AFTER SHIPMENT OF GOODS IMMEDIATELY AND SHIPPER WILL SEND THE BANK ENDORSED OBL'S TO CUSTOMER UPON RECEIVED OF THE PAYMENT.</p>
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
                <p class="sm-line-sp">1. Centric Fashion LLC</p>
                <p class="sm-line-sp">350 5th Avenue</p>
                <p class="sm-line-sp">New York, NY, 10118</p>
                <p class="sm-line-sp">UNITED STATES</p>
                <p class="sm-line-sp">Phone: (646) 839-7471. Fax: (646) 839-7471 </p>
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
                Documents Require
            </td>
            <td style="width: 1%; border:none;padding: 5px 0px;vertical-align:top;" class="prepend-colon"></td>
            <td style="width:69%; border:none; padding: 5px 0px;">
                <p class="sm-line-sp">Commercial Invoice, Packing list, C/O, MCD, Non-Quota Statement, Beneficiary Certificate, B/L, F.C.R. etc.</p>
            </td>
        </tr>
        <tr style="border:none;">
            <td style="width:5%; text-align:left; vertical-align:top; border:none; padding: 5px 0px;">
                11.
            </td>
            <td style="width:25%; text-align:left; vertical-align:top; border:none; padding: 5px 0px;">
                Applicant (1st Party) Bank
            </td>
            <td style="width: 1%; border:none;padding: 5px 0px;vertical-align:top;" class="prepend-colon"></td>
            <td style="width:69%; border:none; padding: 5px 0px;">
                <p class="sm-line-sp">HSBC BANK USA, N.A.</p>
                <p class="sm-line-sp">Account Name - CENTRIC BRANDS HOLDING LLC</p>
                <p class="sm-line-sp">Account Number: 087000083</p>
                <p class="sm-line-sp">SWIFT Code: MRMDUS33</p>
                <p class="sm-line-sp">452 Fifth Avenue</p>
                <p class="sm-line-sp">New York, New York 10018</p>
            </td>
        </tr>
        <tr style="border:none;">
            <td style="width:5%; text-align:left; vertical-align:top; border:none; padding: 5px 0px;">
                12.
            </td>
            <td style="width:25%; text-align:left; vertical-align:top; border:none; padding: 5px 0px;">
                Beneficiary Bank
            </td>
            <td style="width: 1%; border:none;padding: 5px 0px;vertical-align:top;" class="prepend-colon"></td>
            <td style="width:69%; border:none; padding: 5px 0px;">
                <p class="sm-line-sp">THE HONGKONG AND SHANGHAI BANKING CORPORATION, 
                <p class="sm-line-sp">50 RAFFLES PLACE, SINGAPORE LAND TOWER, #01-03</p>
                <p class="sm-line-sp">SINGAPORE 048623, SINGAPORE, SG</p>
                <p class="sm-line-sp">SWIFT Code: HSBCSGSG</p>
                <p class="sm-line-sp">Account No:  260-648449-178</p>
            </td>
        </tr>
        <tr style="border:none;">
            <td style="width:5%; text-align:left; vertical-align:top; border:none; padding: 5px 0px;">
                13.
            </td>
            <td style="width:25%; text-align:left; vertical-align:top; border:none; padding: 5px 0px;">
                Expiry Date
            </td>
            <td style="width: 1%; border:none;padding: 5px 0px;vertical-align:top;" class="prepend-colon"></td>
            <td style="width:69%; border:none; padding: 5px 0px;">
                <p class="sm-line-sp">{{ $data['last_shipment_date'] }}</p>
            </td>
        </tr>
        <tr style="border:none;">
            <td style="width:5%; text-align:left; vertical-align:top; border:none; padding: 5px 0px;">
                14.
            </td>
            <td style="width:25%; text-align:left; vertical-align:top; border:none; padding: 5px 0px;">
                Notify Party
            </td>
            <td style="width: 1%; border:none;padding: 5px 0px;vertical-align:top;" class="prepend-colon"></td>
            <td style="width:69%; border:none; padding: 5px 0px;">
                <p class="sm-line-sp">Centric CAN Apparel & Acc ULC</p>
                <p class="sm-line-sp">400 Sauve West MONTREAL, QC, H3L 1Z8 CANADA</p>
                <p class="sm-line-sp">Phone: (514) 388-1972 Fax: (514) 388-1972</p>
            </td>
        </tr>
        <tr style="border:none;">
            <td style="width:5%; text-align:left; vertical-align:top; border:none; padding: 5px 0px;">
                15.
            </td>
            <td colspan="3" style="width: 95%; text-align:left; vertical-align:top; border:none; padding: 5px 0px;">
                <p class="sm-line-sp">Tolerance: Quantity & Value 5% more or less is acceptable.</p>
            </td>
        </tr>
        <tr style="border:none;">
            <td style="width:5%; text-align:left; vertical-align:top; border:none; padding: 5px 0px;">
                16.
            </td>
            <td colspan="3" style="width: 95%; text-align:left; vertical-align:top; border:none; padding: 5px 0px;">
                <p class="sm-line-sp">Terms and Conditions: The Purchase Order Terms and Conditions previously acknowledged by your company shall govern this order. In the event of any conflict or inconsistency between the terms and conditions of this letter and any terms or conditions set forth in the Terms and Conditions, the terms and conditions set forth in the Terms and Conditions shall prevail.</p>
            </td>
        </tr>
    </table>
    
    <table style="width:100%; border-collapse:collapse; border:none; margin-top: 20px;">
        <tr style="border:none;">
            <td style="width:40%; text-align:left; vertical-align:top; border:none; padding: 5px 0px;">
                <p class="sm-line-sp" style="width: 250px; text-align: left; text-decoration: underline;">Seller:</p>
                <p class="sm-line-sp" style="width: 250px; text-align: left; padding: 0;">For and and on behalf of</p>
                <p class="sm-line-sp" style="width: 250px; text-align: left; padding: 0;">APPAREL RESOURCE ASIA PTE LTD.</p>
            </td>
            <td style="width:20%; text-align:center; vertical-align:top; border:none; padding: 5px 0px;">
                
            </td>
            <td style="width:40%; border:none; padding: 5px 0px;">
                <p class="sm-line-sp" style="width: 250px; text-align: left; margin-top: 100px; text-decoration: underline;">Buyer:</p>
                <p class="sm-line-sp" style="width: 250px; text-align: left; padding: 0;">For and and on behalf of</p>
                <p class="sm-line-sp" style="width: 250px; text-align: left; padding: 0;">Centric Fashion LLC</p>
            </td>
        </tr>
        <tr style="border:none;">
            <td style="width:40%; text-align:left; vertical-align:top; border:none; padding: 5px 0px;">
                @if (isset($data['lsa_status']) && $data['lsa_status'] == 1)
                <img src="{{ public_path('assets/commercial/images/signature/apparel-sign.jpg')}}" width="auto" height="60" style="margin-left:30px; text-align:center;" alt="No Image">
                <img style src="{{ public_path('assets/commercial/images/signature/apparel-sign-seal.png')}}" width="auto" height="50" alt="No Image">
                @else
                <img src="{{ public_path('assets/commercial/images/signature/mbm_zahead.png')}}" width="100" height="50" alt="No Image">
                @endif
                
                <p style="border-top: 1px dotted black; width: 250px; text-align: left; margin-top: 0px;">Authorized Signature</p>
            </td>
            <td style="width:20%; text-align:center; vertical-align:top; border:none; padding: 5px 0px;">
                
            </td>
            <td style="width:40%; border:none; padding: 5px 0px;">
                <p style="border-top: 1px dotted black; width: 250px; text-align: left; margin-top: 60px;">Authorized Signature</p>
            </td>
        </tr>
    </table>

    {{-- <p style="border-top: 1px dotted black; width: 250px; text-align: center; margin-top: 100px;">Authorized Signature (On Centric Behalf)</p> --}}
</main>

</body>
</html>
