<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title></title>
    <style>
    @page {
        margin-top: 1in;
        margin-bottom: 1in;
        header: page-header;
        footer: page-footer;
    }

    html, body, p  {
        font-size:  10px !important;
        color: #000000;
    }
    table {
        width: 100% !important;
        border-spacing: 0px !important;
        margin-top: 10px !important;
        margin-bottom: 15px !important;
    }
    table caption {
        color: #000000 !important;
    }
    table td {
        padding-top: 1px !important;
        padding-bottom: 1px !important;
        padding-left: 7px !important;
        padding-right: 7px !important;
    }
    .table-non-bordered {
        padding-left: 0px !important;
    }
    .table-bordered {
        border-collapse: collapse;
    }
    .table-bordered td {
        border: 1px solid #000000;
        padding: 5px;
    }
    .table-bordered tr:first-child td {
        border-top: 0;
    }
    .table-bordered tr td:first-child {
        border-left: 0;
    }
    .table-bordered tr:last-child td {
        border-bottom: 0;
    }
    .table-bordered tr td:last-child {
        border-right: 0;
    }
    .mt-0 {
        margin-top: 0;
    }
    .mb-0 {
        margin-bottom: 0;
    }
    .image-space {
        white-space: wrap !important;
        padding-top: 45px !important;
    }
    .break-before {
        page-break-before: always;
        break-before: always;
    }
    .break-after {
        break-after: always;
    }
    .break-inside {
        page-break-inside: avoid;
        break-inside: avoid;
    }
    .break-inside-auto {
        page-break-inside: auto;
        break-inside: auto;
    }
    .space-top {
        margin-top: 10px;
    }
    .space-bottom {
        margin-bottom: 10px;
    }

    .text-center{
        text-align:  center;
    }
    .text-right{
        text-align:  right;
    }
    </style>
</head>
<body>
    <htmlpageheader name="page-header">
        <div class="row mb-3 print-header">
            <div class="col-md-12" style="width: 100%;float:left; text-align: center">
                <h1>
                    <strong>Budget Report</strong><br>
                    <small>For the month of {{ $arr[0]->month }}</small>
                </h1>
            </div>
        </div>
    </htmlpageheader>
    <htmlpagefooter name="page-footer">
        <table class="table-bordered">
            <tbody>
                <tr>
                    <td colspan="2" style="text-align: center;border: none !important"></td>
                </tr>
                <tr>
                    <td colspan="2" style="text-align: right;border: none !important">
                        <small>Page {PAGENO} of {nb}</small>
                    </td>
                </tr>
            </tbody>
        </table>
    </htmlpagefooter>
    <div class="container">
        <table class="table table-bordered">
            <thead>
                <tr>
                    <th class="text-center py-1 bg-primary" rowspan="2">Sl</th>
                    @if($arr[0]->units != -1)
                    <th class="text-center py-1 bg-primary" rowspan="2">Unit</th>
                    @endif
                    <th class="text-center py-1 bg-primary" rowspan="2">Department</th>
                    <th class="text-center py-1 bg-primary" rowspan="2">Ledger Head</th>
                    <th class="text-center py-1 bg-primary" colspan="3"></th>
                </tr>
                <tr>
                    <th class="text-center py-1 bg-info">Budget</th>
                    <th class="text-center py-1 bg-success">Original</th>
                    <th class="text-center py-1 bg-info">Balance</th>
                </tr>
            </thead>
            <tbody>
                @php $total_approved_amount = $total_actual_amount = $total_balance_amount = 0; @endphp
                @foreach($arr as $k => $dt)
                @php 
                    $total_approved_amount += $dt->approved_amount;
                    $total_actual_amount += $dt->actual_amount;
                    $total_balance_amount += $dt->balance_amount; 
                @endphp
                <tr>
                    <td class="text-center">{{ $k + 1 }}</td>
                    @if($arr[0]->units != -1)
                    <td class="text-center">{{ $dt->unit }}</td>
                    @endif
                    <td>{{ $dt->department }}</td>
                    <td>[{{ $dt->code }}] {{ $dt->name }}</td>
                    <td class="text-right">{{ number_format($dt->approved_amount, 2) }}</td>
                    <td class="text-right">{{ number_format($dt->actual_amount, 2) }}</td>
                    <td class="text-right">{{ number_format($dt->balance_amount, 2) }}</td>
                </tr>
                @endforeach
                <tr>
                    @if($arr[0]->units != -1)
                    <td class="text-center" colspan="4">Total</td>
                    @else
                    <td class="text-center" colspan="3">Total</td>
                    @endif
                    <td class="text-right">{{ number_format($total_approved_amount, 2) }}</td>
                    <td class="text-right">{{ number_format($total_actual_amount, 2) }}</td>
                    <td class="text-right">{{ number_format($total_balance_amount, 2) }}</td>
                </tr>
            </tbody>
        </table>
    </div>
</body>
</html>