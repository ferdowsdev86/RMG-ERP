<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>CHEQUE REGISTER</title>
    <style>
        /* Define styles for @page margins */
        @page {
            margin: 25px; /* Adjust top and bottom margins for header and footer */
        }

        body {
            margin: 0;
            font-family: Arial, sans-serif;
        }

        /* Style for the header and footer */
        .header, .footer {
            text-align: center;
            position: relative;
        }


        /* Adjust content to avoid overlapping with header and footer */
        .content {
            page-break-inside: auto;
        }

        .table-heading th, .table-heading td {
            font-size: 10px;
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
        .text-center { text-align: center; }
        .text-left { text-align: left; }
        .text-right { text-align: right; }
        .text-justify { text-align: justify; }
        .terms_conditions { font-size: 12px; }
        .terms_conditions table { font-size: 12px; }
        .table-head th, .table-head td {
            font-size: 9px;
            vertical-align: middle;
        }
        .table-head th {
            background-color: #fff;
            color: #000;
        }
        .table-bordered {
            border: 1px solid #000;
        }
        table {
            border-collapse: collapse;
        }
        /* .table-bordered thead th, .table-bordered thead td {
            border-bottom-width: 2px;
        } */
        .table-bordered thead th {
            border-bottom: 1px solid #000;
        }
        .table-bordered th, .table-bordered td {
            border: 1px solid #000;
        }
        .table-bordered td {
            padding: 3px 10px;
        }
        .terms_conditions table td {
            vertical-align: top;
            padding: 3px 10px;
        }
    </style>
</head>
<body>

<!-- Main content area -->
@foreach($data as $key =>  $value)
<div class="content" style="{{$key != 0 ? 'page-break-before:always;' : ''}}">
    <table class="table table-bordered table-hover table-head" style="width:100%;border:1px solid #ccc;margin-top:20px;margin-bottom:0;font-size:14px;text-align:left" border="1" cellpadding="5">
        <thead>
            <tr>
                <td colspan="12" style="text-align: center;border-top:1px solid white;border-left:1px solid white;border-right:1px solid white;border-bottom:1px solid white;">
                    <h3 style="font-weight: bold;font-size:16px;">CHEQUE REGISTER</h3>
                    @if($from_date && $to_date)<h6 style="font-weight: bold;font-size:12px;text-transform:uppercase;">Report Run Date Between: {{date('d-M-y',strtotime($from_date))}} To {{date('d-M-y',strtotime($to_date))}}</h6>@endif
                </td>
            </tr>

            <tr>
                <td colspan="12" style="text-align: center;border-top:1px solid white;border-left:1px solid white;border-right:1px solid white;border-bottom:1px solid white;">
                    <h4 style="font-weight: bold;font-size:14px;">{{$value->unit.' / '.$value->bank}} &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; {{'AC No : '.$value->account_no}}</h4>
                </td>
            </tr>
            <tr>
                <td colspan="6" style="text-align: left;border-top:1px solid white;border-left:1px solid white;border-right:1px solid white;"><h5 style="font-weight: bold;">Report Print Date & Time: {{ date('l F j Y g:i A') }}</h5></td>
                <td colspan="6" style="text-align: right;border-top:1px solid white;border-left:1px solid white;border-right:1px solid white;"><h5 style="font-weight: bold;">Printed By: {{ auth()->user()->name }}</h5></td>
            </tr>
            <tr>
                <th style=" padding: 8px;text-align:center;"><b>SL</b></th>
                <th style=" padding: 8px;text-align:center;"><b>Cheque No</b></th>
                <th style=" padding: 8px;text-align:center;"><b>Issue Date</b></th>
                <th style=" padding: 8px;text-align:center;"><b>Beneficiary</b></th>
                <th style=" padding: 8px;text-align:center;"><b>Purpose Of Payment</b></th>
                <th style=" padding: 8px;text-align:center;"><b>Cheque Type</b></th>
                <th style=" padding: 8px;text-align:center;"><b>TDS Amount</b></th>
                <th style=" padding: 8px;text-align:center;"><b>VAT</b></th>
                <th style=" padding: 8px;text-align:center;"><b>Cheque Amount</b></th>
                <th style=" padding: 8px;text-align:center;"><b>Prepared By</b></th>
                <th style=" padding: 8px;text-align:center;"><b>Cheque Sign By1</b></th>
                <th style=" padding: 8px;text-align:center;"><b>Cheque Sign By2</b></th>
            </tr>
        </thead>
        <tbody>
            @php $sl = 1; @endphp
            @foreach($value->cheques as $i => $cheque)
            <tr>
                <td style="text-align:center;">{{ $sl++ }}</td>
                <td style="text-align:center;">{{$cheque->cheque_no}}</td>
                <td style="text-align:center;text-transform:uppercase;"> {{$cheque->issue_date}} </td>
                <td style="">{{$cheque->benificiary}}</td>
                <td  style="width: 200px; white-space: pre-wrap;">{{wordwrap($cheque->narration, 40, "\n", true)}}</td>
                <td style="text-align:center;">{{$cheque->cheque_type}}</td>
                <td style="text-align:right;">{{number_format($cheque->tax,2,'.',',')}}</td>
                <td style="text-align:right;">{{number_format($cheque->vat,2,'.',',')}}</td>
                <td style="text-align:right;">{{number_format($cheque->amount,2,'.',',')}}</td>
                <td style="text-align:center;">{{$cheque->prepared_by}}</td>
                <td style="text-align:center;">{{$cheque->sign_by1}}</td>
                <td style="text-align:center;">{{$cheque->sign_by2}}</td>
            </tr>
            @endforeach
            <tr>
                <td style="text-align:right;" colspan="6"><b>TOTAL</b></td>
                <td style="text-align:right;"><b>{{number_format($value->total_tax,2,'.',',')}}</b></td>
                <td style="text-align:right;"><b>{{number_format($value->total_vat,2,'.',',')}}</b></td>
                <td style="text-align:right;"><b>{{number_format($value->total_amount,2,'.',',')}}</b></td>
                <td style="text-align:center;" colspan="3"></td>
            </tr>
        </tbody>
    </table>
</div>
@endforeach
</body>
</html>
