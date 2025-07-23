<!DOCTYPE html>
<html>
<head>
    <title>Cutting Statement</title>
    <style>
        body { font-family: sans-serif; font-size: 12px; }
        table { width: 100%; border-collapse: collapse; margin-top: 15px; }
        th, td { border: 1px solid #000; padding: 5px; text-align: center; }
        h4 { text-align: center; text-decoration: underline; margin-bottom: 10px; }
    </style>
</head>
<body>
    <h4>Cutting Statement</h4>
    <table>
        <tr>
            <td><b>Buyer</b></td>
            <td>{{ $stData->buyer_name??null }}</td>
            <td><b>Order</b></td>
            <td>{{ $stData->order_no }}</td>
            <td><b>Description</b></td>
            <td>{{ $stData->stl_description }}</td>
        </tr>
        <tr>
            <td><b>Gmt. Qty</b></td>
            <td>{{ $stData->garment_qty }}</td>
            <td><b>Color</b></td>
            <td>{{ $stData->clr_name }}</td>
            <td><b>Color Qty</b></td>
            <td>{{ $stData->clr_qty }}, <b>Excess Cut - {{ $stData->excess_cut_prctg }}%</b></td>
        </tr>
        <tr>
            <td><b>Line</b></td>
            <td>{{ $stData->line_name }}</td>
            <td><b>Input Date</b></td>
            <td>{{ $stData->statement_date }}</td>
            <td><b>Style</b></td>
            <td>{{ $stData->stl_no }}</td>
        </tr>
    </table>

    <table>
        <thead>
            <tr>
                <th>CUT#</th>
                <th>PO</th>
                @foreach($sizes as $size)
                    <th>{{ $size['size_no'] }}</th>
                @endforeach
                <th>Total</th>
                <th>Delivery Date</th>
                <th>Country</th>
            </tr>
        </thead>
        <tbody>
            @foreach($po_data as $index => $po)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ $po->po_no??null }}</td>
                    @foreach($sizes as $size)
                        <td>{{ $po->size[$size['size_no']] ?? 0 }}</td>
                    @endforeach
                    <td>{{ $po->total_qty }}</td>
                    <td>{{ $po->delivery_dt }}</td>
                    <td>{{ $po->country }}</td>
                </tr>
            @endforeach
            <tr>
                <td colspan="2"><strong>Total</strong></td>
                @foreach($sizes as $size)
                    <td><strong>{{ $size['size_qty'] }}</strong></td>
                @endforeach
                <td><strong>{{ $total_qty }}</strong></td>
                <td colspan="2"></td>
            </tr>
        </tbody>
    </table>
</body>
</html>
