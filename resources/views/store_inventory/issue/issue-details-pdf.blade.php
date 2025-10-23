<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Issue Details PDF</title>
    <style>
        body { font-family: 'DejaVu Sans', sans-serif; font-size: 12px; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th, td { border: 1px solid #555; padding: 5px; text-align: center; }
        th { background-color: #eee; }
        h3, h4 { text-align: center; margin: 0; padding: 5px; }
        .info-table { width: 100%; border: none; margin-bottom: 10px; }
        .info-table td { border: none; padding: 3px 5px; text-align: left; }
        .summary-row td { font-weight: bold; }
    </style>
</head>
<body>

    <h3>Issue Roll Details</h3>
    <h4>Issue No: {{ $issue->issue_no }} | Date: {{ $issue->issue_date }}</h4>

    <!-- Order Info Section -->
    <table class="info-table">
        <tr>
            <td><strong>Order:</strong> {{ $issue->order_no ?? '' }}</td>
            <td><strong>Style:</strong> {{ $issue->style_no ?? '' }}</td>
            <td><strong>Item:</strong> {{ $issue->requisition_item ?? '' }}</td>
        </tr>
        <tr>
            <td><strong>Buyer:</strong> {{ $issue->buyer_name ?? '' }}</td>
            <td><strong>Color:</strong> 
                {{ $issue->color_name ?? '' }}
            </td>
            <td><strong>Category:</strong> {{ $issue->requisition_category ?? '' }}</td>
        </tr>
        <tr>
            <td><strong>Article:</strong> {{ $issue->article_name ?? '' }}</td>
            <td><strong>Order Qty:</strong> {{ $issue->order_qty ?? '' }}</td>
            <td><strong>App Cons:</strong> {{ $issue->approved_consumption ?? '' }}</td>
        </tr>
    </table>

    <!-- Roll Details Table -->
    <table>
        <thead>
            <tr>
                <th>Roll</th>
                <th>Sup Roll</th>
                <th>Pkg</th>
                <th>Shrinkage</th>
                <th>Width</th>
                <th>Shade</th>
                <th>Qty (Yds)</th>
            </tr>
        </thead>
        <tbody>
            @foreach($issue->roll_data as $roll)
                <tr>
                    <td>{{ $roll->roll ?? '' }}</td>
                    <td>{{ $issue->roll_wise_sup_roll[$roll->roll] ?? '' }}</td>
                    <td>{{ $roll->package ?? '' }}</td>
                    <td>{{ $roll->shrinkage_group ?? '' }}</td>
                    <td>{{ $roll->fab_width ?? '' }}</td>
                    <td>{{ $roll->shade ?? '' }}</td>
                    <td>{{ number_format($roll->qty ?? 0, 2) }}</td>
                </tr>
            @endforeach
            <tr class="summary-row">
                <td colspan="2">Total Rolls</td>
                <td>{{ number_format($issue->total_rolls, 2) }}</td>
                <td colspan="3">Total Yds</td>
                <td>{{ number_format($issue->total_qty, 2) }}</td>
            </tr>
        </tbody>
    </table>

    {{-- footer --}}
     <div style="margin-top: 20px;">
        <table class="info-table">
            <tr>
                <td style="width: 25%; text-align: center;">
                    {{ $issue->req_created_by ?? '' }}<br><br>

                    <hr style="margin: 3px;">

                    <strong>
                        @if($issue->requisition_item == 'Fabric')
                            Cutting In Charge
                        @else
                            Prepared By
                        @endif
                    </strong>
                </td>
                <td style="width: 25%; text-align: center;">
                    {{ $issue->approve_by ?? '' }}<br><br>
                    <hr style="margin: 3px;">
                    <strong>Approved By</strong>
                </td>
                <td style="width: 25%; text-align: center;">
                    {{ $issue->receive_by ?? '' }}<br><br>
                    <hr style="margin: 3px;">
                    <strong>Received By</strong>
                </td>
                <td style="width: 25%; text-align: center;">
                    {{ $issue->issued_by ?? '' }}<br><br>
                    <hr style="margin: 3px;">
                    <strong>Issued By</strong>
                </td>
            </tr>
        </table>
    </div>
</body>
</html>
