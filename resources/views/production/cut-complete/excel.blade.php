<table>
    <thead>
        <tr>
            <th style="text-align: center;border:1px solid #ccc;white-space:nowrap;">Unit</th>
            <th style="text-align: center;border:1px solid #ccc;white-space:nowrap;">Order</th>
            <th style="text-align: center;border:1px solid #ccc;white-space:nowrap;">Buyer</th>
            <th style="text-align: center;border:1px solid #ccc;white-space:nowrap;">Style</th>
            <th style="text-align: center;border:1px solid #ccc;white-space:nowrap;">Order Qty</th>
            <th style="text-align: center;border:1px solid #ccc;white-space:nowrap;">Color</th>
            <th style="text-align: center;border:1px solid #ccc;white-space:nowrap;">Cut Qty</th>
            <th style="text-align: center;border:1px solid #ccc;white-space:nowrap;">Order Delivery Date</th>
            <th style="text-align: center;border:1px solid #ccc;white-space:nowrap;">Cut Status</th>
        </tr>
    </thead>
    <tbody>
        @foreach($data as $d)
            <tr>
                <td style="text-align: center;border:1px solid #ccc;white-space:nowrap;">{{ $d->unit }}</td>
                <td style="text-align: center;border:1px solid #ccc;white-space:nowrap;">{{ $d->order_code }}</td>
                <td style="text-align: center;border:1px solid #ccc;white-space:nowrap;">{{ $d->b_name }}</td>
                <td style="text-align: center;border:1px solid #ccc;white-space:nowrap;">{{ $d->stl_no }}</td>
                <td style="text-align: center;border:1px solid #ccc;white-space:nowrap;">{{ $d->order_qty }}</td>
                <td style="text-align: center;border:1px solid #ccc;white-space:nowrap;">{{ $d->clr_name }}</td>
                <td style="text-align: center;border:1px solid #ccc;white-space:nowrap;">{{ $d->cut_qty }}</td>
                <td style="text-align: center;border:1px solid #ccc;white-space:nowrap;">{{ $d->order_delivery_date }}</td>
                <td style="text-align: center;border:1px solid #ccc;white-space:nowrap;">{{ $d->cut_status == 1 ? 'Complete'  : 'Pending'  }}</td>
            </tr>
        @endforeach
    </tbody>
</table>
