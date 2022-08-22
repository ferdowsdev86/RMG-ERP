<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Export Invoice</title>
   
    <style>
       body{
            font-family: Poppins, sans-serif;
            color:black;
            font-size:6pt;
        }

        .text-center{text-align: center;}
        .text-left{text-align: left;}
        .text-right{text-align: right;}
        .text-justify{text-align: justify;}
        /* .table-bordered {
            border: 1px solid #000;
        }
        table {
            border-collapse: collapse;
        }
        .table-bordered thead th, .table-bordered thead td {
            border-bottom-width: 2px;
            
        }
        .table-bordered thead th {
        border-bottom: 2px solid #000;
        }
        .table-bordered th, .table-bordered td {
        border: 1px solid #000;
        } */
        /* .table-bordered td {
            padding: 3px 10px;
        } */
        .address{ font-size: 6pt !important;}
    .print-hide,.hidden-print{display: none;}
    .show-print{visibility:visible;}
    table {
        border-collapse: collapse;
    }
    table {
        margin:0 !important;
        color: black !important;
    }
    .table-bordered{
        border: 0px !important;
    }
    .table-bordered th, .table-bordered td{
        border: 1px solid black;
    }
    .custom-table td{
        font-size: 6pt !important;
    }
    .pt-6{
        font-size: 5pt !important;
    }

    </style>
</head>
<body>
    <div style="width:100%;"  id="printArea">
        <table class="table table-borderless">
            <tbody>
                <tr><td style="text-transform:uppercase;text-align:center;" colspan="9">
                    <h1 style="text-transform:uppercase;font-weight:bold;margin:0;color:black;font-size:18px;"><b>{{ $export->hr_unit_name }}</b></h1></td></tr>
                <tr>
                    <td style="text-transform:uppercase;text-align:center;" colspan="9">
                        <span class="address" style="text-transform:uppercase;margin:0;color:black;">{{ $export->hr_unit_address }}</span>
                    </td>
                </tr>
                <tr>
                    <td style="text-transform:uppercase;text-align:center;" colspan="9">
                        <span style="text-transform:uppercase;font-weight:bold;margin:0;color:black;"><b>COMMERCIAL INVOICE</b></span>
                    </td>
                </tr>
                <tr>
                    <td colspan="4" rowspan="3" style="text-transform:uppercase;text-align:left;vertical-align:top !important;padding: 5px;">
                        <p style="margin:0;margin-bottom:2px;"><b style="text-decoration:underline;text-decoration-thickness: 1.2px;">Shipper/Exporter:</b></p>
                        <p style="margin:0;">
                                {{ $export->hr_unit_name }} <br>
                                {{ $export->hr_unit_address }}
                        </p>
                    </td>
                    <td style="text-align:left;border-top:0px;border-left:0px;border-right:0px;padding: 0 5px;"><b>Invoice No.</b></td>
                    <td colspan="2" style="text-align:left;border-top:0px;border-left:0px;border-right:0px;padding: 0 5px;"><b>: </b> {{ $export->invoice_no }}</td>
                    <td style="text-align:right;border-top:0px;border-left:0px;border-right:0px;padding: 0 5px;"><b>Date</b></td>
                    <td style="text-align:right;border-top:0px;border-right:0px;border-left:0px;padding: 0 5px;"><b>: </b>{{ $export->invoice_date }}</td>
                </tr>

                <tr>
                    <td style="text-align:left;border-left:0px;border-left:0px;border-right:0px;padding: 5px;"><b>Exp No.</b></td>
                    <td colspan="2" style="text-align:left;border-left:0px;border-right:0px;padding: 5px;"><b>: </b>{{ $export->exp_no }}</td>
                    <td style="text-align:right;border-left:0px;border-right:0px;padding: 5px;"><b>Date</b></td>
                    <td style="text-align:right;border-right:0px;border-right:0px;border-left:0px;padding: 5px;"><b>: </b>{{ $export->exp_date }}</td>
                </tr>
                <tr>
                    <td style="text-align:left;border-bottom:0px;border-left:0px;border-right:0px;padding: 0 5px;"><b>L/C No.</b></td>
                    <td colspan="2" style="text-align:left;border-bottom:0px;border-left:0px;border-right:0px;padding: 0 5px;"><b>: </b>{{ $export->lc_contract_no }}</td>
                    <td style="text-align:right;border-bottom:0px;border-left:0px;border-right:0px;padding: 0 5px;"><b>Date</b></td>
                    <td style="text-align:right;border-bottom:0px;border-right:0px;border-left:0px;padding: 0 5px;"><b>: </b>{{ $export->contract_issue_date }}</td>
                </tr>
                <tr>
                    <td colspan="5" rowspan="4" style="text-transform:uppercase;vertical-align:top !important;text-decoration-thickness: 2px;padding: 5px;">
                        <p style="margin:0;margin-bottom:2px;"><b style="text-decoration:underline;text-decoration-thickness: 1.2px;margin:0;">Negotiating Bank:</b></p>
                        <p style="margin:0;">
                            {{ $export->negotiating_bank }}<br>
                            {{ $export->lc_bank_branch_name }}<br>
                            {{ $export->lc_bank_branch_address }}
                        </p>
                    </td>
                    <td colspan="4" rowspan="4" style="text-transform:uppercase;vertical-align:top !important;text-decoration-thickness: 2px;padding: 5px;">
                        <p style="margin:0;margin-bottom:2px;"><b style="text-decoration:underline;text-decoration-thickness: 1.2px;margin:0;">L/C Issuing Bank:</b></p>
                        <p style="margin:0;">
                            {{ $export->lc_issue_bank }}<br>
                            {{ $export->buyer_bank_branch_name }}<br>
                            {{ $export->buyer_bank_branch_address }}
                        </p>
                    </td>
                </tr>

            </tbody>
        </table>

    </div>
</body>
</html>