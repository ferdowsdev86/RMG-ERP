<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Sales Contract Report</title>
   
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
                <tr><td class="text-center"><h4 class="font-weight-bolder">FUND POSITION DETAILS REPORT</h4></td></tr>
            </tbody>
        </table>

        <table class="table table-bordered finish-goods" style="width:100%;margin-top:20px;">
            <tbody>
                @foreach ($report_data as $bank)
                    <tr>
                        <td colspan="6" style="background-color: #6c757d !important;color:white;"><b>{{$bank->name}}</b></td>
                    </tr>
                    <tr>
                        <td style="text-align:center;"><b>Unit</b></td>
                        <td style="text-align:center;"><b>File No.</b></td>
                        <td style="text-align:center;"><b>BTB Opened</b></td>
                        <td style="text-align:center;"><b>Export Done</b></td>
                        <td style="text-align:center;"><b>DAD Balance</b></td>
                        <td style="text-align:center;"><b>Total Fund</b></td>
                    </tr>
                    @foreach ($bank->units as $unit)
                        <tr>
                            <td rowspan="{{ count($unit->files) }}" style="text-align:center;">{{ $unit->unit_name }}</td>
                            <td style="text-align:center;">{{ $unit->files[0]->fno }}</td>
                            <td style="text-align:right;">{{ number_format($unit->files[0]->due_amount,2,'.',',') }}</td>
                            <td style="text-align:right;">{{ number_format($unit->files[0]->export_receive,2,'.',',') }}</td>
                            <td style="text-align:right;">{{ number_format($unit->files[0]->bank_balance,2,'.',',') }}</td>
                            <td style="text-align:right;">{{ number_format((($unit->files[0]->bank_balance ?? 0) + ($unit->files[0]->export_receive ?? 0)) - ($unit->files[0]->due_amount ?? 0),2,'.',',') }}</td>
                        </tr>
                        @foreach ($unit->files as $key => $file)
                        @if($key != 0)
                        <tr>
                            <td style="text-align:center;">{{ $file->fno }}</td>
                            <td style="text-align:right;">{{ number_format($file->due_amount,2,'.',',') }}</td>
                            <td style="text-align:right;">{{ number_format($file->export_receive,2,'.',',') }}</td>
                            <td style="text-align:right;">{{ number_format($file->bank_balance,2,'.',',') }}</td>
                            <td style="text-align:right;">{{ number_format((($file->bank_balance ?? 0) + ($file->export_receive ?? 0)) - ($file->due_amount ?? 0),2,'.',',') }}</td>
                        </tr>
                        @endif
                        @endforeach
                    
                        <tr>
                            <td colspan="2"><b>{{ $unit->unit_name }} UNIT TOTAL</b></td>
                            <td style="text-align:right;"><b>{{ number_format($unit->unit_total_due,2,'.',',') }}</b></td>
                            <td style="text-align:right;"><b>{{ number_format($unit->unit_total_receive,2,'.',',') }}</b></td>
                            <td style="text-align:right;"><b>{{ number_format($unit->unit_total_balance,2,'.',',') }}</b></td>
                            <td style="text-align:right;"><b>{{ number_format((($unit->unit_total_balance) + ($unit->unit_total_receive)) - ($unit->unit_total_due),2,'.',',') }}</b></td>
                        </tr>
                    @endforeach
                    <tr>
                        <td colspan="2" style="background:skyblue;"><b>{{$bank->name}} BANK TOTAL</b></td>
                        <td style="background:skyblue;text-align:right;"><b>{{ number_format($bank->bank_total_due,2,'.',',') }}</b></td>
                        <td style="background:skyblue;text-align:right;"><b>{{ number_format($bank->bank_total_receive,2,'.',',') }}</b></td>
                        <td style="background:skyblue;text-align:right;"><b>{{ number_format($bank->bank_total_balance,2,'.',',') }}</b></td>
                        <td style="background:skyblue;text-align:right;"><b>{{ number_format((($bank->bank_total_balance ?? 0) + ($bank->bank_total_receive ?? 0)) - ($bank->bank_total_due ?? 0),2,'.',',') }}</b></td>
                    </tr>
                    <tr><td colspan="6"></td></tr>
                @endforeach
                
            </tbody>
        </table>

    </div>
</body>
</html>