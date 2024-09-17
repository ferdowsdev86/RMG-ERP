<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>PO Shipment Missing</title>

    <style>
        @page {
            margin: 5mm;
        }
        body{
            font-family: Poppins,sans-serif !important;
        }
        .table-heading th,.table-heading td{
            font-size: 10px;
            padding: 0 !important;
        }
        .table-heading p{
            font-size: 12px;
            padding: 0 !important;
            margin: 0 !important;
        }
        .table-authorize{
            font-size: 12px;
            padding: 0 !important;
        }
        .text-center{text-align: center;}
        .text-left{text-align: left;}
        .text-right{text-align: right;}
        .text-justify{text-align: justify;}
        .terms_conditions{
            font-size: 12px;
        }
        .terms_conditions table {
            font-size: 12px;
        }
        .table-head th,.table-head td{
            font-size: 9px;
            vertical-align: middle;
        }
        .table-head th{
            background-color: #089bab;
            color: #ffffff;
        }
        .table-bordered {
        border: 1px solid #dee2e6;
        }
        table {
        border-collapse: collapse;
        }
        .table-bordered thead th, .table-bordered thead td {
        border-bottom-width: 2px;
        }
        .table-bordered thead th {
        border-bottom: 2px solid #dee2e6;
        }
        .table-bordered th, .table-bordered td {
        border: 1px solid #dee2e6;
        }
        .table-bordered td {
            padding: 3px 10px;
        }
        .terms_conditions table td{
            vertical-align: top;
            padding: 3px 10px;
        }
    </style>
</head>
<body>
    <div style="width:100%;">

        <table class="table table-borderless mb-3" style="width:100%;">
            <tbody>
                <tr><td class="text-center"><h4 class="font-weight-bolder">Shipment Date Missed PO List</h4></td></tr>
                <tr><td class="text-center"><h6 class="font-weight-bolder">Date: {{ date('d-M-Y h:i:s A') }}</h6></td></tr>
            </tbody>
        </table>

        <table class="table table-bordered table-hover table-head" style="width:100%;border:1px solid #ccc;margin-top:20px;margin-bottom:0;font-size:14px;text-align:left" border="1" cellpadding="5">
            <thead>
                <tr>
                    <th style="border: 1px solid #dddddd; padding: 8px;text-align:center;">Sl</th>
                    <th style="border: 1px solid #dddddd; padding: 8px;text-align:center;">Unit</th>
                    <th style="border: 1px solid #dddddd; padding: 8px;text-align:center;">Buyer</th>
                    <th style="border: 1px solid #dddddd; padding: 8px;text-align:center;">Style</th>
                    <th style="border: 1px solid #dddddd; padding: 8px;text-align:center;">Order Code</th>
                    <th style="border: 1px solid #dddddd; padding: 8px;text-align:center;">PO NO</th>
                    <th style="border: 1px solid #dddddd; padding: 8px;text-align:center;">Country</th>
                    <th style="border: 1px solid #dddddd; padding: 8px;text-align:center;">Color</th>
                    <th style="border: 1px solid #dddddd; padding: 8px;text-align:center;">Ex Fty Date</th>
                    <th style="border: 1px solid #dddddd; padding: 8px;text-align:center;">PO Qty</th>
                    <th style="border: 1px solid #dddddd; padding: 8px;text-align:center;">Unit Price</th>
                    <th style="border: 1px solid #dddddd; padding: 8px;text-align:center;">Value</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($pos as $i => $d)
                <tr>
                    <td style="border: 1px solid #dddddd; padding: 8px;text-align:center;white-space:nowrap;">{{ $i+1 }}</td>
                    <td style="border: 1px solid #dddddd; padding: 8px;text-align:center;white-space:nowrap;">{{ $d->unit }}</td>
                    <td style="border: 1px solid #dddddd; padding: 8px;text-align:center;white-space:nowrap;">{{ $d->b_shortname }}</td>
                    <td style="border: 1px solid #dddddd; padding: 8px;white-space:nowrap;">{{ read_more($d->stl_no,30) }}</td>
                    <td style="border: 1px solid #dddddd; padding: 8px;text-align:center;white-space:nowrap;">{{ $d->order_code }}</td>
                    <td style="border: 1px solid #dddddd; padding: 8px;text-align:center;white-space:nowrap;">{{ $d->po_no }}</td>
                    <td style="border: 1px solid #dddddd; padding: 8px;text-align:center;white-space:nowrap;">{{ $d->cnt_name }}</td>
                    <td style="border: 1px solid #dddddd; padding: 8px;text-align:center;white-space:nowrap;">{{ read_more($d->clr_name,40) }}</td>
                    <td style="border: 1px solid #dddddd; padding: 8px;text-align:center;white-space:nowrap;">{{ $d->po_ex_fty }}</td>
                    <td style="border: 1px solid #dddddd; padding: 8px;text-align:center;white-space:nowrap;">{{ $d->po_qty }}</td>
                    <td style="border: 1px solid #dddddd; padding: 8px;text-align:right;white-space:nowrap;">{{ $d->selling_fob }}</td>
                    <td style="border: 1px solid #dddddd; padding: 8px;text-align:right;white-space:nowrap;">
                        <span style="float: left !important;">$</span>
                        <span style="float: right;">{{ number_format($d->po_qty * $d->selling_fob,2,'.','') }}</span>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</body>
</html>
