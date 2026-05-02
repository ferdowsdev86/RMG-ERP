<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">

    <style>
        @page {
             margin: 10px 10px 25px 10px;
        }

        body {
            font-family: Poppins, sans-serif;
            font-size: 7px;
            color: #000;
        }

        .title {
            text-align: center;
            margin-bottom: 5px;
        }

        .title h4 {
            margin: 0;
            font-size: 13px;
            font-weight: bold;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            table-layout: fixed;
        }

        th, td {
            border: 1px solid #000;
            padding: 2px;
            text-align: center;
            word-wrap: break-word;
        }

        th {
            background: #089bab;
            color: #fff;
            font-weight: bold;
        }

        .text-right {
            text-align: right;
        }

        .bold {
            font-weight: bold;
        }

        .grand-total {
            background: #fff3cd;
            font-weight: bold;
        }

        .challan-total {
            background: #f2f2f2;
            font-weight: bold;
        }
    </style>
</head>

<body>

<div class="title">
    <h4>Wash Challan Monitoring Report</h4>
    <strong>Date: {{ $fields->from_date ?? '' }} To {{ $fields->to_date ?? '' }}</strong>
</div>

<table>
    <thead>
        <tr>
            <th width="3%">SL</th>
            <th width="6%">From Unit</th>
            <th width="6%">To Unit</th>
            <th width="8%">Challan No</th>
            <th width="6%">Challan Date</th>
            <th width="3%">#</th>
            <th width="7%">Buyer</th>
            <th width="7%">Style</th>
            <th width="7%">Order No.</th>
            <th width="7%">PO No</th>
            <th width="6%">Country</th>
            <th width="9%">Color</th>
            <th width="6%">Ex-Fty</th>
            <th width="6%">PO Qty</th>
            <th width="6%">Transfer Qty</th>
            <th width="6%">Receive Qty</th>
        </tr>
    </thead>

    <tbody>
        @if($showGrandTotal)
            <tr class="grand-total">
                <td colspan="14" class="text-right">Grand Total</td>
                <td class="text-right">{{ number_format($totalSendQty, 2) }}</td>
                <td class="text-right">{{ number_format($totalReceiveQty, 2) }}</td>
            </tr>
        @endif

        @foreach($rows as $row)
            @if(!empty($row['is_total']))
                <tr class="challan-total">
                    <td colspan="14" class="text-right">
                        {{ $row['challan_no'] }} Total
                    </td>
                    <td class="text-right">{{ number_format($row['shift_qty'], 2) }}</td>
                    <td class="text-right">{{ number_format($row['received_qty'], 2) }}</td>
                </tr>
            @else
                <tr>
                    <td>{{ $row['sl'] }}</td>
                    <td>{{ $row['from_unit'] }}</td>
                    <td>{{ $row['to_unit'] }}</td>
                    <td>{{ $row['challan_no'] }}</td>
                    <td>{{ $row['challan_date'] }}</td>
                    <td>{{ $row['row_no'] }}</td>
                    <td>{{ $row['b_name'] }}</td>
                    <td>{{ $row['stl_no'] }}</td>
                    <td>{{ $row['order_code'] }}</td>
                    <td>{{ $row['po_no'] }}</td>
                    <td>{{ $row['cnt_name'] }}</td>
                    <td>{{ $row['clr_name'] }}</td>
                    <td>{{ $row['po_ex_fty'] }}</td>
                    <td class="text-right">{{ number_format($row['po_qty'], 2) }}</td>
                    <td class="text-right">{{ number_format($row['shift_qty'], 2) }}</td>
                    <td class="text-right">{{ number_format($row['received_qty'], 2) }}</td>
                </tr>
            @endif
        @endforeach
    </tbody>
</table>

</body>
</html>
