<table class="table table-bordered table-hover table-sm example-test" border="1" cellpadding="5" id="example">

    <tbody>
        <tr>
            <td colspan="{{$data['category'] == 1 ? 10 : 11}}" style="text-align: center;font-weight:bold;font-size:15px;">Cutting To Ship Report</td>
        </tr>
        <tr>
            <td colspan="{{$data['category'] == 1 ? 10 : 11}}" style="text-align: center;font-weight:bold;font-size:11px;">{{ $data['category'] == 1 ? 'Order Delivery ': 'PO Ex-Fty '}} Date: {{$input['from_date'].' To '.$input['to_date']}}</td>
        </tr>
        <tr>
            <th style="text-align:center;font-weight:bold;border:1px solid #000;">Unit</th>
            <th style="text-align:center;font-weight:bold;border:1px solid #000;">Buyer</th>
            <th style="text-align:center;font-weight:bold;border:1px solid #000;">Style</th>
            <th style="text-align:center;font-weight:bold;border:1px solid #000;">Order No.</th>
            <th style="text-align:center;font-weight:bold;border:1px solid #000;">Order Qty</th>
            @if ($data['category'] == 2)
            <th style="text-align:center;font-weight:bold;border:1px solid #000;">PO No.</th>
            <th style="text-align:center;font-weight:bold;border:1px solid #000;">PO Qty</th>
            @endif
            <th style="text-align:center;font-weight:bold;border:1px solid #000;">Cutting</th>
            <th style="text-align:center;font-weight:bold;border:1px solid #000;">Sweing</th>
            <th style="text-align:center;font-weight:bold;border:1px solid #000;">Wash</th>
            <th style="text-align:center;font-weight:bold;border:1px solid #000;">Finishing</th>
            <th style="text-align:center;font-weight:bold;border:1px solid #000;">Packing</th>
        </tr>

        @if(count($data['master_data']) > 0)
            @if ($data['category'] == 1)
                @foreach ($data['master_data'] as $order)
                <tr>
                    <td style="text-align:center;border:1px solid #000;">{{ $order->unit }}</td>
                    <td style="text-align:center;border:1px solid #000;">{{ $order->buyer }}</td>
                    <td style="text-align:left;border:1px solid #000;">{{ $order->stl_no }}</td>
                    <td style="text-align:center;border:1px solid #000;">{{ $order->order_no }}</td>
                    <td style="text-align:center;border:1px solid #000;">{{ $order->order_qty }}</td>
                    <td style="text-align:center;border:1px solid #000;">{{ $order->order_cutting > 0 ? $order->order_cutting : 0 }}</td>
                    <td style="text-align:center;border:1px solid #000;">{{ $order->order_sewing > 0 ? $order->order_sewing : 0 }}</td>
                    <td style="text-align:center;border:1px solid #000;">{{ $order->order_wash > 0 ? $order->order_wash : 0 }}</td>
                    <td style="text-align:center;border:1px solid #000;">{{ $order->order_finishing > 0 ? $order->order_finishing : 0 }}</td>
                    <td style="text-align:center;border:1px solid #000;">{{ $order->order_packing > 0 ? $order->order_packing : 0 }}</td>
                </tr>
                @endforeach
            @else
                @foreach ($data['master_data'] as $order)
                    @foreach ($order->po_list as $i => $po)
                        <tr>
                            @if ($i == 0)
                            <td rowspan="{{$order->rows}}" style="vertical-align:top;text-align:center;border:1px solid #000;">{{ $order->unit }}</td>
                            <td rowspan="{{$order->rows}}" style="vertical-align:top;text-align:center;border:1px solid #000;">{{ $order->buyer }}</td>
                            <td rowspan="{{$order->rows}}" style="text-align:left;vertical-align:top;border:1px solid #000;">{{ $order->stl_no }}</td>
                            <td rowspan="{{$order->rows}}" style="vertical-align:top;text-align:center;border:1px solid #000;">{{ $order->order_no }}</td>
                            <td style="text-align:center;border:1px solid #000;">{{ $po->po_no }}</td>
                            <td style="text-align:center;border:1px solid #000;">{{ $po->po_qty }}</td>
                            <td style="text-align:center;border:1px solid #000;">{{ $po->po_cutting > 0 ? $po->po_cutting : 0 }}</td>
                            <td style="text-align:center;border:1px solid #000;">{{ $po->po_sewing > 0 ? $po->po_sewing : 0 }}</td>
                            <td style="text-align:center;border:1px solid #000;">{{ $po->po_wash > 0 ? $po->po_wash : 0 }}</td>
                            <td style="text-align:center;border:1px solid #000;">{{ $po->po_finishing > 0 ? $po->po_finishing : 0 }}</td>
                            <td style="text-align:center;border:1px solid #000;">{{ $po->po_packing > 0 ? $po->po_packing : 0 }}</td>
                            @else
                            <td style="text-align:center;border:1px solid #000;">{{ $po->po_no }}</td>
                            <td style="text-align:center;border:1px solid #000;">{{ $po->po_qty }}</td>
                            <td style="text-align:center;border:1px solid #000;">{{ $po->po_cutting > 0 ? $po->po_cutting : 0 }}</td>
                            <td style="text-align:center;border:1px solid #000;">{{ $po->po_sewing > 0 ? $po->po_sewing : 0 }}</td>
                            <td style="text-align:center;border:1px solid #000;">{{ $po->po_wash > 0 ? $po->po_wash : 0 }}</td>
                            <td style="text-align:center;border:1px solid #000;">{{ $po->po_finishing > 0 ? $po->po_finishing : 0 }}</td>
                            <td style="text-align:center;border:1px solid #000;">{{ $po->po_packing > 0 ? $po->po_packing : 0 }}</td>
                            @endif
                        </tr>

                    @endforeach
                @endforeach
            @endif

        @else
        <tr><td style="text-align:center;" colspan="{{$data['category'] == 1 ? 10 : 11}}">No Data Found</td></tr>
        @endif



    </tbody>
</table>
