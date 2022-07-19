<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document Expire Report</title>
   
    <style>
        body{
            font-family: Poppins,sans-serif !important;
        }
        .table-heading th,.table-heading td{
            font-size: 12px;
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
        .finish-goods th,.finish-goods td{
            font-size: 10px;
            vertical-align: middle;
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
                <tr><td class="text-center"><h4 class="font-weight-bolder">DOCUMENT EXPIRE REPORT</h4></td></tr>
                <tr><td class="text-center"><h6 class="font-weight-bolder">Date: {{ date('d-m-Y') }}</h6></td></tr>
            </tbody>
        </table>
        <table class="table table-borderless mb-3" style="width:100%;">
            <tbody>
                <tr>
                    <td width="25%"></td>
                    <td width="25%"></td>
                    <td width="25%"></td>
                    <td  width="25%" class="text-center" style="background:red;color:white;">Expire within 15 days</td>
                </tr>
            </tbody>
        </table>

        <table class="table table-bordered table-hover table-head" style="width:100%;border:1px solid #ccc;margin-top:20px;margin-bottom:0;font-size:14px;text-align:left" border="1" cellpadding="5">
            <tbody>
                @if (!empty($report_data))
                    @foreach ($report_data as $unit)
                        <tr>
                            <td colspan="4" style="border:1px solid #ccc;background: #6c757d;color:white;"><b>{{ $unit->unit_name }}</b></td>
                        </tr>
                        @foreach ($unit->sub_categories as $category)
                        <tr>
                            <td colspan="4" style="border:1px solid #ccc;"><b>Category : {{ $category->name }}</b></td>
                        </tr>
                        <tr>
                            <td style="border:1px solid #ccc;text-align:center;"><b>SL</b></td>
                            <td style="border:1px solid #ccc;text-align:left;"><b>Document Type</b></td>
                            <td style="border:1px solid #ccc;text-align:center;"><b>Renewal Date</b></td>
                            <td style="border:1px solid #ccc;text-align:center;"><b>Expiry Date</b></td>
                        </tr>
                        @foreach ($category->items as $key => $item)
                        <tr>
                            <td style="border:1px solid #ccc;text-align:center;">{{ $key+1 }}</td>
                            <td style="border:1px solid #ccc;">{{ $item->name }}</td>
                            <td style="border:1px solid #ccc;text-align:center;">{{ $item->renewal_date }}</td>
                            <td style="border:1px solid #ccc;text-align:center;{{ $item->bg_color == true ? 'background:red;color:white;' : '' }}">{{ $item->expiry_date }}</td>
                        </tr>
                        @endforeach
                        @endforeach
                    @endforeach
                @endif
            </tbody>
        </table>
    </div>
</body>
</html>