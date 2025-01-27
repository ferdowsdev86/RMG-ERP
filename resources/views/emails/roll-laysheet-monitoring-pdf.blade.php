<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document Expire Report</title>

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
                <tr><td class="text-center"><h4 class="font-weight-bolder">Roll Laysheet Not Complete</h4></td></tr>
                <tr><td class="text-center"><h6 class="font-weight-bolder">Date: {{ date('d-M-Y h:i:s A') }}</h6></td></tr>
            </tbody>
        </table>

        <table class="table table-bordered table-hover table-head" style="width:100%;border:1px solid #ccc;margin-top:20px;margin-bottom:0;font-size:14px;text-align:left" border="1" cellpadding="5">
            <thead>
                <tr>
                    <th style="border: 1px solid #dddddd; padding: 8px;text-align:center;">Unit</th>
                    <th style="border: 1px solid #dddddd; padding: 8px;text-align:center;">Buyer</th>
                    <th style="border: 1px solid #dddddd; padding: 8px;text-align:center;">Style</th>
                    <th style="border: 1px solid #dddddd; padding: 8px;text-align:center;">Order Code</th>
                    <th style="border: 1px solid #dddddd; padding: 8px;text-align:center;">Issue No</th>
                    <th style="border: 1px solid #dddddd; padding: 8px;text-align:center;">Roll No</th>
                    <th style="border: 1px solid #dddddd; padding: 8px;text-align:center;">Issue Date & Time</th>
                    <th style="border: 1px solid #dddddd; padding: 8px;text-align:center;">Total Hours</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($rolls as $d)
                <tr>
                    <td style="border: 1px solid #dddddd; padding: 8px;text-align:center;white-space:nowrap;">{{ $d->unit }}</td>
                    <td style="border: 1px solid #dddddd; padding: 8px;text-align:center;white-space:nowrap;">{{ $d->b_shortname }}</td>
                    <td style="border: 1px solid #dddddd; padding: 8px;white-space:nowrap;">{{ $d->style_no }}</td>
                    <td style="border: 1px solid #dddddd; padding: 8px;text-align:center;white-space:nowrap;">{{ $d->order_no }}</td>
                    <td style="border: 1px solid #dddddd; padding: 8px;text-align:center;white-space:nowrap;">{{ $d->issue_no }}</td>
                    <td style="border: 1px solid #dddddd; padding: 8px;text-align:center;white-space:nowrap;">{{ $d->roll_no }}</td>
                    <td style="border: 1px solid #dddddd; padding: 8px;text-align:center;white-space:nowrap;">{{ $d->issue_date }}</td>
                    <td style="border: 1px solid #dddddd; padding: 8px;text-align:center;">{{ $d->hours }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</body>
</html>
