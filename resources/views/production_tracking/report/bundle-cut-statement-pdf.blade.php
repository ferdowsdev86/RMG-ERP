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
            <td>{{ $bundle->buyer_name??null }}</td>
            <td><b>Order</b></td>
            <td>{{ $bundle->order_no }}</td>
            <td><b>Description</b></td>
            <td>{{ $bundle->stl_description }}</td>
        </tr>
        <tr>
            <td><b>Gmt. Qty</b></td>
            <td>{{ $bundle->garment_qty }}</td>
            <td><b>Color</b></td>
            <td>{{ $bundle->clr_name }}</td>
            <td><b>Color Qty</b></td>
            <td>{{ $bundle->clr_qty }}, <b>Excess Cut - {{ $bundle->excess_cut_prctg }}%</b></td>
        </tr>
        <tr>
            <td><b>Line</b></td>
            <td>{{ $bundle->line_name }}</td>
            <td><b>Input Date</b></td>
            <td>{{ $bundle->statement_date }}</td>
            <td><b>Style</b></td>
            <td>{{ $bundle->stl_no }}</td>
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
            @php $i=0; @endphp
            @foreach($po_data as $po)
                <tr>
                    <td>{{ ++$i }}</td>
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
                <td><strong>{{ $bundle->total_qty }}</strong></td>
                <td colspan="2"></td>
            </tr>
        </tbody>
    </table>
</body>
</html>
