<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Requisition Form</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 12px;
            margin: 0;
            padding: 0;
        }
        .sub-header {
            font-size: 12px;
            margin: 4px 0;
        }
        .info-table, .main-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 10px;
        }
        .info-table td {
            padding: 4px;
            vertical-align: top;
        }
        .main-table th, .main-table td {
            border: 1px solid #000;
            padding: 5px;
            text-align: center;
            font-size: 11px;
        }
    </style>
</head>
<body>

    <div style="display: flex; justify-content: space-between; align-items: flex-end; margin-bottom: 100px;">
        <div style="width:100%;">
            <div style="width:25%; float: left">
                @if($requisition->unit_logo)
                    <img src="{{ str_replace('/assets','assets', $requisition->unit_logo) }}" alt="{{ $requisition->unit_name }}" style="width:140px;">
                @endif
            </div>
            <div style="width:50%; float: left; text-align: center;">
                    <h2 style="margin: 0;">{{ $requisition->unit_name }}</h2>
                    <div class="sub-header">
                        {{ $requisition->unit_address }}
                    </div>
                    <h3 style="margin: 5px 0; font-size: 18px;">Requisition Form</h3>
            </div>
            <div style="width:25%; float: left; text-align: right;">
                <div class="sub-header">Date of Issue: {{ $requisition->issue_date }}</div>
            </div>
        </div>
    </div>

    <!-- Info Table -->
    <table class="info-table">
        <tr>
            <td><strong>Requisition No:</strong> {{ $requisition->requisition_no }}</td>
            <td><strong>Date:</strong> {{ $requisition->requisition_date }}</td>
        </tr>
        <tr>
            <td><strong>Buyer:</strong> {{ $requisition->buyer_name }}</td>
            <td><strong>Package:</strong></td>
        </tr>
        <tr>
            <td><strong>Style:</strong> {{ $requisition->style_no }}</td>
            <td><strong>ERP No:</strong> {{ $requisition->order_code }}</td>
        </tr>
        <tr>
            <td><strong>Order / PO No:</strong></td>
            <td><strong>Floor:</strong></td>
        </tr>
    </table>

    <!-- Main Table -->
    <table class="main-table">
        <thead>
            <tr>
                <th nowrap>Sl No</th>
                <th nowrap>Item Description</th>
                <th nowrap>Color</th>
                <th nowrap>Order Qty</th>
                <th>Actual Consum.</th>
                <th>Required Qty</th>
                <th>Total Issue Qty</th>
                <th>Balance Qty</th>
                <th>Today Req. Qty</th>
                <th>Today Issue Qty</th>
                <th>Roll Qty</th>
                <th nowrap>Shade</th>
                <th nowrap>Remarks</th>
            </tr>
        </thead>
        <tbody>
            @php 
                $i = 1;
            @endphp
            @foreach($requisition->details as $item)
                <tr>
                    <td nowrap>{{ $i++ }}</td>
                    <td nowrap>{{ $item['item_name'] }}</td>
                    <td nowrap>{{ $item['color_name'] }}</td>
                    <td nowrap>{{ $item['garment_qty'] }}</td>
                    <td></td>
                    <td></td>
                    <td></td>
                    <td>{{ $item['available_qty'] }}</td>
                    <td>{{ $item['total_issue_qty'] }}</td>
                    <td>{{ $item['total_issue_qty'] }}</td>
                    <td>{{ $item['total_require_qty'] }}</td>
                    <td nowrap>{{ $item['shade_name'] }}</td>
                    <td nowrap></td>
                </tr>
            @endforeach
            <tr>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td>{{ $requisition->requisition_qty }}</td>
                <td></td>
                <td></td>
            </tr>

        </tbody>
    </table>

    <br>
    <div class="footer-content">
        <div style="display: flex; justify-content: space-between; align-items: flex-end; margin-top: 40px;">
            <div style="width:100%;">
                <div style="width:20%; float: left">
                    <div style="text-align: center;">&nbsp;</div>
                    <!-- <hr style="margin: 1px;"> -->
                    <div style="text-align: center;">Prepared By</div>
                </div>
                <div style="width:20%; float: left">
                    <div style="text-align: center;">&nbsp;</div>
                    <div style="text-align: center;">Cutting In-charge</div>
                </div>
                <div style="width:20%; float: left">
                    <div style="text-align: center;">&nbsp;</div>
                    <div style="text-align: center;">Cutting Manager</div>
                </div>
                <div style="width:20%; float: left">
                    <div style="text-align: center;">&nbsp;</div>
                    <div style="text-align: center;">Fabric Inspection Responsible</div>
                </div>                
                <div style="width:20%; float: left;">
                    <div style="text-align: center;">&nbsp;</div>
                    <div style="text-align: center;">Store Manager</div>
                </div>
            </div>
        </div>
    </div>

</body>
</html>
