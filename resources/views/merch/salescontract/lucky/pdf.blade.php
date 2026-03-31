<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Sales Contract {{ $data['sales_contract'] }} | LUCKY BUYER | MBM GROUP</title>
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
            top: -70px;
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
    <table style="width:100%; border-collapse:collapse; border:none;">
        <tr style="border:none;">
            <td style="width:20%; text-align:center; vertical-align:top; border:none; padding:0;">
                <img src="{{ public_path('assets/images/buyer/200x200.png') }}" alt="Logo" style="height:80px; width:auto;">
            </td>
            <td style="width:60%; text-align:center; vertical-align:top; border:none; padding:0;">
                <h1 style="margin:0; font-size:15px; font-weight:700; letter-spacing:0.7px;">
                    SALES CONTRACT
                </h1>
                <p style="margin:1px 0; font-size:13px;">
                    &nbsp;&nbsp;&nbsp;&nbsp;
                </p>
            </td>
            <td style="width:20%; border:none; padding:0;"></td>
        </tr>
    </table>
</header>

<main>
    <table style="width:100%; border-collapse:collapse; border:none;">
        <tr>
            <td style="border: none; width: 60%; padding: 0;" colspan="2">
                <table style="width:100%; border-collapse:collapse; border:none;">
                    <tr style="border:none;">
                        <td style="width:40%; text-align:left; vertical-align:top; border:none; padding: 0px; font-weight: 700;">
                            Contract No.
                        </td>
                        <td style="width:60%; border:none; padding: 0px; font-weight: 700;">
                            : {{ $data['sales_contract'] }}
                        </td>
                    </tr>
                    <tr style="border:none;">
                        <td style="width:40%; text-align:left; vertical-align:top; border:none; padding: 0px; font-weight: 700;">
                            Date
                        </td>
                        <td style="width:40%; border:none; padding: 0px; font-weight: 700;">
                            : {{ $data['contract_issue_date'] }}
                        </td>
                    </tr>
                </table>
            </td>
            <td style="border: none; width: 40%; padding: 0;">
                <img src="{{ public_path($data['unit']['logo']) }}" alt="logo_of{{ $data['unit']['name'] }}" style="width: 60px; float: right;">
            </td>
        </tr>
        
        <tr style="border:none;">
            <td style="width:30%; text-align:left; vertical-align:top; border:none; padding: 5px 0px;">
                <p class="sm-line-sp"><b>BUYER</b></p>
                <p class="sm-line-sp"><b>Lucky Brand</b></p>
                <p class="sm-line-sp">Catalyst Brands LLC, 6501 Legacy Dr., Suite 8100 Plano, TX</p>
                <p class="sm-line-sp">75024, Suite 8100 Plano, - TX 75024</p>
                <p class="sm-line-sp">United States.</p>
            </td>
            <td style="width:30%; text-align:center; vertical-align:top; border:none; padding: 5px 0px;">
                
            </td>
            <td style="width:40%; border:none; padding: 5px 0px; vertical-align: top; text-align: right;">
                <p class="sm-line-sp"><b>BUYER'S BANK</b></p>
            </td>
        </tr>
        
        <tr style="border:none;">
            <td style="width:30%; text-align:left; vertical-align:top; border:none; padding: 5px 0px;">
                <p class="sm-line-sp"><b>SELLER</b></p>
                <p class="sm-line-sp"><b>{{ $data['unit']['name'] }}</b></p>
                <p class="sm-line-sp">{{ $data['unit']['address'] }}</p>
            </td>
            <td style="width:30%; text-align:center; vertical-align:top; border:none; padding: 5px 0px;">
                
            </td>
            <td style="width:40%; border:none; padding: 5px 0px; vertical-align: top; text-align: right;">
                <p class="sm-line-sp"><b>SELLER'S BANK</b></p>
            </td>
        </tr>
    </table>
    <h2 style="margin: 0 0 20px; font-size:13px; font-weight:700; letter-spacing:0.7px;text-align: center;">DETAILS OF FINISHED GOODS</h2>
    <table>
        <thead>
            <tr>
                <th class="nowrap" style="background: inherit; padding: 5px 3px; text-align: center;">Product<br/>Code No.</th>
                <th class="nowrap" style="background: inherit; padding: 5px 3px; text-align: center;">Full<br/>Garments<br/>Description</th>
                <th class="nowrap" style="background: inherit; padding: 5px 3px; text-align: center;">FAB. Miller</th>
                <th class="nowrap" style="background: inherit; padding: 5px 3px; text-align: center;">FAB. Art.</th>
                <th class="nowrap" style="background: inherit; padding: 5px 3px; text-align: center;">Quantity in<br/>pcs</th>
                <th class="nowrap" style="background: inherit; padding: 5px 3px; text-align: center;">Destination</th>
                <th class="nowrap" style="background: inherit; padding: 5px 3px; text-align: center;">Ex-Factory<br/>Date</th>
                <th class="nowrap" style="background: inherit; padding: 5px 3px; text-align: center;">FOB Price<br/>(US$)</th>
                <th class="nowrap" style="background: inherit; padding: 5px 3px; text-align: center;">Total<br/>Amount<br/>in (US$)</th>
            </tr>
        </thead>
        <tbody>
            @php
            $totalQty = 0;
            $totalValue = 0;
            @endphp
            @foreach($data['details'] as $key => $value)
            @php
            $totalQty += $value->qty;
            $totalValue += $value->fob * $value->qty;
            @endphp
            <tr>
                <td style="padding: 5px 0px; text-align: center;">{{ $value->stl_no }}</td>
                <td style="padding: 5px 0px; text-align: center;">{{ $value->stl_garment_description }}</td>
                <td style="padding: 5px 0px; text-align: center;">{{ $value->fabric_supplier }}</td>
                <td style="padding: 5px 0px; text-align: center;">{{ $value->fabric_art_name }}</td>
                <td style="padding: 5px 0px; text-align: center;">{{ number_format($value->qty, 0, '.', ',') }}</td>
                <td style="padding: 5px 0px; text-align: center;">{{ $value->cnt_code }}</td>
                <td style="padding: 5px 0px; text-align: center;">{{ $value->ex_factory_date }}</td>
                <td style="padding: 5px 5px; text-align: right;">${{ number_format($value->fob, 2, '.', ',') }}</td>
                <td style="padding: 5px 0px; text-align: center;">${{ number_format($value->fob * $value->qty, 2, '.', ',') }}</td>
            </tr>
            @endforeach
            <tr>
                <td colspan="4" style="padding: 5px 3px; text-align: right; font-weight: 700;">Total Quantity in PCS</td>
                <td style="padding: 5px 0px; text-align: center; font-weight: 700;">{{ number_format($totalQty, 0, '.', ',') }}</td>
                <td style="padding: 5px 3px; text-align: right; font-weight: 700;" colspan="3">Total Amount in US$</td>
                <td style="padding: 5px; text-align: center; font-weight: 700;">${{ number_format($totalValue, 2, '.', ',') }}</td>
            </tr>
        </tbody>
    </table>

    <p style="text-transform: uppercase;"><b>IN WORD: {{convert_number_to_words((float)round($totalValue, 2), 'USD')}} ONLY.</b></p>
    
    <h2 style="margin: 20px 0px; font-size:13px; font-weight:700; letter-spacing:0.7px;text-align: center; text-decoration: underline;">TERMS & CONDITIONS OF THIS CONTRACT ARE SPECIFIED HERE UNDER</h2>
    
    <table style="width:100%; border-collapse:collapse; border:none; margin-top: 20px;">
        <tr style="border:none;">
            <td style="width:40%; text-align:left; vertical-align:top; border:none; padding: 5px 0px;">
                <p class="sm-line-sp" style="width: 250px; text-align: left; text-decoration: underline;"><b>Seller:</b></p>
                <p class="sm-line-sp" style="width: 250px; text-align: left; padding: 0;">For and and on behalf of</p>
                <p class="sm-line-sp" style="width: 250px; text-align: left; padding: 0;"><b>{{ $data['unit']['name'] }}</b></p>
            </td>
            <td style="width:20%; text-align:center; vertical-align:top; border:none; padding: 5px 0px;">
                
            </td>
            <td style="width:40%; border:none; padding: 5px 0px;">
                <p class="sm-line-sp" style="width: 250px; text-align: left; margin-top: 100px; text-decoration: underline;"><b>Buyer:</b></p>
                <p class="sm-line-sp" style="width: 250px; text-align: left; padding: 0;">For and and on behalf of</p>
                <p class="sm-line-sp" style="width: 250px; text-align: left; padding: 0;"><b>Lucky Brand</b></p>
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
