<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Sales Contract {{ $data['sales_contract'] }} | ARAL | ORBICO BUYER | MBM GROUP</title>
    <style>
        @page {
            size: A4;
            margin: 100px 40px 70px 40px; /* top right bottom left */
        }

        body {
            font-family: Calibri, DejaVu Sans, sans-serif;
            font-size: 11px;
        }

        /* --- HEADER --- */
        header {
            position: fixed;
            /* top: -110px; */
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

<main>
    <h1 style="text-decoration: underline; text-align: center; font-size: 13px;">Sales & Purchase Contract</h1>
    <table style="width:100%; border-collapse:collapse; ">
        <tr>
            <td style="width:15%; text-align:left; vertical-align:top; border: none; padding: 0px; font-weight: 700;">
                Contract No #
            </td>
            <td style="width:15%; border: none; padding: 0px; font-weight: 700;">
                {{ $data['sales_contract'] }}
            </td>

            <td style="width:35%; border: none; padding: 0px; font-weight: 700;">
                &nbsp;
            </td>
            
            <td style="width:10%; text-align:left; vertical-align:top; border: none; padding: 0px;">
                Date:
            </td>
            <td style="width:20%; border: none; padding: 0px; font-weight: 700;">
                {{ Carbon\Carbon::parse($data['contract_issue_date'])->format('d-M-y') }}
            </td>
        </tr>
        <tr>
            <td style="width:15%; text-align:left; vertical-align:top; border: none; padding: 0px; font-weight: 700;">
                Amendment #
            </td>
            <td style="width:15%; border: none; padding: 0px; font-weight: 700;">
                {{ $data['amend_no'] }}
            </td>

            <td style="width:35%; border: none; padding: 0px; font-weight: 700;">
                &nbsp;
            </td>
        
            <td style="width:10%; text-align:left; vertical-align:top; border: none; padding: 0px;">
                Date:
            </td>
            <td style="width:20%; border: none; padding: 0px; font-weight: 700;">
                {{ Carbon\Carbon::parse($data['last_amend_date'])->format('d-M-y') }}
            </td>
        </tr>
   
        <tr style="border: none;">
            <td style="width:10%; text-align:left; vertical-align:top; border: none; padding: 5px 0px;">
                BUYER:
            </td>
            <td style="width:90%; border: none; padding: 5px 0px;" colspan="4">
                <p class="sm-line-sp">GREAT SYNERGY LIMITED</p>
                <p class="sm-line-sp">FLAT/RM-D, 8/F, MORRISON PLAZA, 9 MORRISON HILL ROAD, WANCHAI, HONG KONG</p>
            </td>
        </tr>
        <tr style="border: none;">
            <td style="width:10%; text-align:left; vertical-align:top; border: none; padding: 5px 0px;">
                SELLER:
            </td>
            <td style="width:90%; border: none; padding: 5px 0px;" colspan="4">
                <p class="sm-line-sp">{{ $data['unit']['name'] }}</p>
                <p class="sm-line-sp">{{ $data['unit']['address'] }}</p>
            </td>
        </tr>
    </table>

    <table style="width:100%; border-collapse:collapse; border: none;">
        <tr style="border: none;">
            <td style="width:5%; text-align:left; vertical-align:top; border: none; padding: 0px;">
                1.
            </td>
            <td style="width:79%; border: none; padding: 0px;">
                <p class="sm-line-sp">The contract is made between the Buyer and the Seller named herein above on the {{ Carbon\Carbon::parse($data['last_amend_date'])->format('M d, Y') }}. This contract invoices sales/Export of readymade garments manufactured in Bangladesh for
Export to thebuyer on FOB basis. It is an confirmation to the below purchase orders placed by Lucky Brands to Great Synergy Limited.</p>
            </td>
        </tr>
    </table>

    <table>
        <thead>
            <tr>
                <th class="nowrap" style="background: #b3cde4; padding: 5px 0px; text-align: center;">Sub#</th>
                <th class="nowrap" style="background: #b3cde4; padding: 5px 0px; text-align: center;">PPK#</th>
                <th class="nowrap" style="background: #b3cde4; padding: 5px 0px; text-align: center;">STYLE & DESCRIPTION</th>
                <th class="nowrap" style="background: #b3cde4; padding: 5px 0px; text-align: center;" colspan="2">QTY IN PCS</th>
                <th class="nowrap" style="background: #b3cde4; padding: 5px 0px; text-align: center;">PRICE USD<br>/PCS </th>
                <th class="nowrap" style="background: #b3cde4; padding: 5px 0px; text-align: center;">TOTAL AMOUNT IN<br>US$</th>
                <th class="nowrap" style="background: #b3cde4; padding: 5px 0px; text-align: center;">MODE OF<br>SHIPMENT</th>
                <th class="nowrap" style="background: #b3cde4; padding: 5px 0px; text-align: center;">DELIVERY<br>DATE</th>
            </tr>
        </thead>
        <tbody>
            @php
            $totalQty = 0;
            $totalValue = 0;
            @endphp
            @foreach($data['details'] as $key => $value)
            @php
                $value->fob = $value->fob - ($value->fob * 7.5 / 100);
                $totalQty += $value->qty;
                $totalValue += $value->fob * $value->qty;
            @endphp
             <tr>
                <td style="padding: 5px 0px; text-align: center;">{{ $value->order_no }}</td>
                <td style="padding: 5px 0px; text-align: center;">{{ $value->stl_no }}</td>
                <td style="padding: 5px 0px; text-align: center;">{{ $value->stl_description }}</td>
                <td style="padding: 5px 0px; text-align: center;">{{ number_format($value->qty, 0, '.', ',') }}</td>
                <td style="padding: 5px 0px; text-align: center;">PCS</td>
                <td style="padding: 5px 5px; text-align: center;">${{ number_format($value->fob, 2, '.', ',') }}</td>
                <td style="padding: 5px 5px; text-align: right;">${{ number_format($value->fob * $value->qty, 2, '.', ',') }}</td>
                <td style="padding: 5px 0px; text-align: center;">{{ $value->ship_mode }}</td>
                <td style="padding: 5px 0px; text-align: center;">{{ Carbon\Carbon::parse($value->ex_factory_date)->format('d-M-Y') }}</td>
            </tr>
            @endforeach
            <tr>
                <td style="padding: 5px 0px; text-align: center;" colspan="3"><b>Total</b></td>
                <td style="padding: 5px 0px; text-align: center;"><b>{{ number_format($totalQty, 0, '.', ',') }}</b></td>
                <td style="padding: 5px 0px; text-align: center;"><b>PCS</b></td>
                <td style="padding: 5px 0px; text-align: center;">&nbsp;</td>
                <td style="padding: 5px 5px 5px 0px; text-align: right;"><b>${{ number_format($totalValue, 2, '.', ',') }}</b></td>
                <td style="padding: 5px 0px; text-align: center;" colspan="2">&nbsp;</td>
            </tr>
        </tbody>
    </table>
    <p style="text-transform: uppercase;"><b>IN WORD: {{convert_number_to_words((float)round($totalValue, 2), 'USD')}} ONLY.</b></p>

    <table style="width:100%; border-collapse:collapse;">
        <tr style="border: none;">
            <td style="width:5%; text-align:left; vertical-align:top; border: none; padding: 0px;">
                2.
            </td>
            <td style="width:15%; text-align:left; vertical-align:top; border: none; padding: 0px;">
                ITEM
            </td>
            <td style="width: 1%; border: none;padding: 0px;vertical-align:top;" class="prepend-colon"></td>
            <td style="width:79%; border: none; padding: 0px;">
                <p class="sm-line-sp">{{ $data['garments'] }}</p>
            </td>
        </tr>
        <tr style="border: none;">
            <td style="width:5%; text-align:left; vertical-align:top; border: none; padding: 0px;">
                3.
            </td>
            <td style="width:15%; text-align:left; vertical-align:top; border: none; padding: 0px;">
                SHIPMENT TERMS
            </td>
            <td style="width: 1%; padding: 0px;vertical-align:top;border: none;" class="prepend-colon"></td>
            <td style="width:79%; border: none; padding: 0px;">
                <p class="sm-line-sp">FOB BANGLADESH</p>
            </td>
        </tr>
        <tr style="border: none;">
            <td style="width:5%; text-align:left; vertical-align:top; border: none; padding: 0px;">
                4.
            </td>
            <td style="width:15%; text-align:left; vertical-align:top; border: none; padding: 0px;">
                SHIPMENT TO
            </td>
            <td style="width: 1%;border: none; padding: 0px;vertical-align:top;" class="prepend-colon"></td>
            <td style="width:79%; border: none; padding: 0px;">
                <p class="sm-line-sp">BUENA PARK, FOREST PARK, HASLET TX USA & MEXICO</p>
            </td>
        </tr>
        <tr style="border: none;">
            <td style="width:5%; text-align:left; vertical-align:top; border: none; padding: 0px;">
               5.
            </td>
            <td style="width:15%; text-align:left; vertical-align:top; border: none; padding: 0px;">
                PARTIAL SHIPMENT
            </td>
            <td style="width: 1%;border: none; padding: 0px;vertical-align:top;" class="prepend-colon"></td>
            <td style="width:79%; border: none; padding: 0px;">
                <p class="sm-line-sp">ALLOWED</p>
            </td>
        </tr>
        <tr style="border: none;">
            <td style="width:5%; text-align:left; vertical-align:top; border: none; padding: 0px;">
                6.
            </td>
            <td style="width:15%; text-align:left; vertical-align:top; border: none; padding: 0px;">
                TRANSHIPMENT
            </td>
            <td style="width: 1%;border: none; padding: 0px;vertical-align:top;" class="prepend-colon"></td>
            <td style="width:79%; border: none; padding: 0px;">
                <p class="sm-line-sp">ALLOWED</p>
            </td>
        </tr>
        <tr style="border: none;">
            <td style="width:5%; text-align:left; vertical-align:top; border: none; padding: 0px;">
                7.
            </td>
            <td style="width:15%; text-align:left; vertical-align:top; border: none; padding: 0px;">
                TOLERANCE
            </td>
            <td style="width: 1%;border: none; padding: 0px;vertical-align:top;" class="prepend-colon"></td>
            <td style="width:79%; border: none; padding: 0px;">
                <p class="sm-line-sp">+/-3% IN QUANTITY/AMOUNT ACCEPTABLE</p>
            </td>
        </tr>
        <tr style="border: none;">
            <td style="width:5%; text-align:left; vertical-align:top; border: none; padding: 0px;">
                8.
            </td>
            <td style="width:15%; text-align:left; vertical-align:top; border: none; padding: 0px;">
                SHIPMENT DATE 
            </td>
            <td style="width: 1%;border: none; padding: 0px;vertical-align:top;" class="prepend-colon"></td>
            <td style="width:79%; border: none; padding: 0px;">
                <p class="sm-line-sp">{{ Carbon\Carbon::parse($data['last_shipment_date'])->format('d-m-Y') }}</p>
            </td>
        </tr>
        <tr style="border: none;">
            <td style="width:5%; text-align:left; vertical-align:top; border: none; padding: 0px;">
                9.
            </td>
            <td style="width:15%; text-align:left; vertical-align:top; border: none; padding: 0px;">
                EXPIRY DATE
            </td>
            <td style="width: 1%;border: none; padding: 0px;vertical-align:top;" class="prepend-colon"></td>
            <td style="width:79%; border: none; padding: 0px;">
                {{ Carbon\Carbon::parse($data['expire_date'])->format('d-m-Y') }}
            </td>
        </tr>
        <tr style="border: none;">
            <td style="width:5%; text-align:left; vertical-align:top; border: none; padding: 0px;">
                10.
            </td>
            <td style="width:15%; text-align:left; vertical-align:top; border: none; padding: 0px;">
                HS CODE
            </td>
            <td style="width: 1%; padding: 0px;vertical-align:top; border: none;" class="prepend-colon"></td>
            <td style="width:79%; border: none; padding: 0px;">
                {{ $data['hs_code'] }}
            </td>
        </tr>
    </table>

    <p style="text-decoration: underline; font-weight: 700; margin-top: 30px;">Terms & Conditions of this Contract are specified here under</p>
    <table style="width:100%; border-collapse:collapse; border: none;">
        <tr style="border: none;">
            <td colspan="3" style="width:100%; text-align:left; vertical-align:top; border: none; padding: 0px;">
                1. The Seller shall manufacture the Garments on Buyer’s instructions/design/specification.
            </td>
        </tr>
        <tr style="border: none;">
            <td colspan="3" style="width:100%; text-align:left; vertical-align:top; border: none; padding: 0px;">
                2. Ship Mode : By Sea / Air
            </td>
        </tr>
        <tr style="border: none;">
            <td colspan="3" style="width:100%; text-align:left; vertical-align:top; border: none; padding: 0px;">
                3. Documents required :
                    <table style="border: none; margin-left: 30px; margin-bottom: 0px;">
                        <tr style="border: none;">
                            <td style="border: none; padding: 0px;">(A) Commercial Invoice</td>
                        </tr>
                        <tr style="border: none;">
                            <td style="border: none; padding: 0px;">(B) Packing List</td>
                        </tr>
                        <tr style="border: none;">
                            <td style="border: none; padding: 0px;">(C) B/L, FCR & Other documents</td>
                        </tr>
                    </table>
            </td>
        </tr>
        <tr style="border: none;">
            <td colspan="3" style="width:100%; text-align:left; vertical-align:top; border: none; padding: 0px;">
                4. Payment terms : Payment to be made 120 days after the Bill of Lading Date.
            </td>
        </tr>
        <tr style="border: none;">
            <td colspan="3" style="width:100%; text-align:left; vertical-align:top; border: none; padding: 0px;">
                5. On any point both seller & Buyer shall make alterations or additions at their mutual arrangements/ understandings.
            </td>
        </tr>
        <tr style="border: none;">
            <td colspan="3" style="width:100%; text-align:left; vertical-align:top; border: none; padding: 0px;">
                6. On condition that exporter complied all terms and conditions stipulated in purcase contract.
            </td>
        </tr>
    </table>

    <table style="width:100%; border-collapse:collapse; border: none; margin-top: 20px;">
        <tr style="border: none;">
            <td style="width:40%; text-align:left; vertical-align:top; border: none; padding: 5px 0px;">
                {{-- <p class="sm-line-sp" style="width: 250px; text-align: left; text-decoration: underline;">Manufacturer/Exporter:</p> --}}
                <p class="sm-line-sp" style="width: 250px; text-align: left; padding: 0;">For and and on behalf of</p>
                <p class="sm-line-sp" style="width: 250px; text-align: left; padding: 0;"><b>{{ $data['unit']['name'] }}</b></p>
            </td>
            <td style="width:20%; text-align:center; vertical-align:top; border: none; padding: 5px 0px;">
                
            </td>
            <td style="width:40%; border: none; padding: 5px 0px;">
                {{-- <p class="sm-line-sp" style="width: 250px; text-align: left; margin-top: 100px; text-decoration: underline;">Buyer:</p> --}}
                <p class="sm-line-sp" style="width: 250px; text-align: left; padding: 0;">For and and on behalf of</p>
                <p class="sm-line-sp" style="width: 250px; text-align: left; padding: 0;"><b>Great Synergy Limited</b></p>
            </td>
        </tr>
        <tr style="border: none;">
            <td style="width:40%; text-align:left; vertical-align:top; border: none; padding: 5px 0px;">
                <img style="margin-top: 40px;" src="{{ public_path('assets/commercial/images/signature/zahead_original.png')}}" width="100" height="50" alt="No Image">
                <p style="border-top: 1px dotted black; width: 250px; text-align: left; margin-top: 30px;">Authorized Signature</p>
            </td>
            <td style="width:20%; text-align:center; vertical-align:top; border: none; padding: 5px 0px;">
                
            </td>
            <td style="width:40%; border: none; padding: 5px 0px;">
                <img src="{{ public_path('assets/commercial/images/signature/jcp_comm_sc.png')}}" width="270" height="102" alt="No Image">
                <p style="border-top: 1px dotted black; width: 250px; text-align: left;">Authorized Signature</p>
            </td>
        </tr>
    </table>
</main>
</body>
</html>
