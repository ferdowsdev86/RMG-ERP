<table class="table table-bordered table-hover table-sm example-test" border="1" cellpadding="5" id="example">

    <tbody>
        <tr>
            <td colspan="{{$data['category'] == 1 ? 12 : 15}}" style="text-align: center;font-weight:bold;font-size:15px;">Cutting To Ship Report</td>
        </tr>
        <tr>
            <td colspan="{{$data['category'] == 1 ? 12 : 15}}" style="text-align: center;font-weight:bold;font-size:11px;">{{ $data['category'] == 1 ? 'Order Delivery ': 'PO Ex-Fty '}} Date: {{$input['from_date'].' To '.$input['to_date']}}</td>
        </tr>
        <tr>
            <th style="text-align:center;font-weight:bold;border:1px solid #000;">Unit</th>
            <th style="text-align:center;font-weight:bold;border:1px solid #000;">Buyer</th>
            <th style="text-align:center;font-weight:bold;border:1px solid #000;">Style</th>
            <th style="text-align:center;font-weight:bold;border:1px solid #000;">Product</th>
            <th style="text-align:center;font-weight:bold;border:1px solid #000;">Season</th>
            <th style="text-align:center;font-weight:bold;border:1px solid #000;">Order No.</th>
            <th style="text-align:center;font-weight:bold;border:1px solid #000;">Order Delivery Date</th>
            <th style="text-align:center;font-weight:bold;border:1px solid #000;">Order Qty</th>
            <th style="text-align:center;font-weight:bold;border:1px solid #000;">Total PO Qty</th>
            <th style="text-align:center;font-weight:bold;border:1px solid #000;">No of PO</th>
            @if ($data['category'] == 1)
            <th style="text-align:center;font-weight:bold;border:1px solid #000;">Man Hours</th>
            <th style="text-align:center;font-weight:bold;border:1px solid #000;">Pr SMV</th>
            @endif
            @if ($data['category'] == 2)
            <th style="text-align:center;font-weight:bold;border:1px solid #000;">PO No.</th>
            <th style="text-align:center;font-weight:bold;border:1px solid #000;">PO Ex-Fty Date</th>
            <th style="text-align:center;font-weight:bold;border:1px solid #000;">Man Hours</th>
            <th style="text-align:center;font-weight:bold;border:1px solid #000;">Pr SMV</th>
            <th style="text-align:center;font-weight:bold;border:1px solid #000;">PO Qty</th>
            @endif
            <th style="text-align:center;font-weight:bold;border:1px solid #000;">Cutting</th>
            <th style="text-align:center;font-weight:bold;border:1px solid #000;">Sewing</th>
            <th style="text-align:center;font-weight:bold;border:1px solid #000;">Wash</th>
            <th style="text-align:center;font-weight:bold;border:1px solid #000;">Finishing</th>
            <th style="text-align:center;font-weight:bold;border:1px solid #000;">Packing</th>
            <th style="text-align:center;font-weight:bold;border:1px solid #000;">Ship</th>
        </tr>

        @if(count($data['master_data']) > 0)
            @if ($data['category'] == 1)
                @foreach ($data['master_data'] as $order)
                <tr>
                    <td style="text-align:center;border:1px solid #000;{{$order->bg_color}}">{{ $order->unit ??'' }}</td>
                    <td style="text-align:center;border:1px solid #000;{{$order->bg_color}}">{{ $order->buyer ?? '' }}</td>
                    <td style="text-align:left;border:1px solid #000;{{$order->bg_color}}">{{ $order->stl_no ?? '' }}</td>
                    <td style="text-align:left;border:1px solid #000;{{$order->bg_color}}">{{ $order->product_type ?? '' }}</td>
                    <td style="text-align:left;border:1px solid #000;{{$order->bg_color}}">{{ $order->season_name ?? '' }}</td>
                    <td style="text-align:center;border:1px solid #000;{{$order->bg_color}}">{{ $order->order_no ?? '' }}</td>
                    <td style="text-align:center;border:1px solid #000;{{$order->bg_color}}">{{ $order->order_delivery_date ?? '' }}</td>
                    <td style="text-align:center;border:1px solid #000;{{$order->bg_color}}">{{ $order->order_qty ?? 0 }}</td>
                    <td style="text-align:center;border:1px solid #000;{{$order->bg_color}}">{{ $order->po_qty ?? 0 }}</td>
                    <td style="text-align:center;border:1px solid #000;{{$order->bg_color}}">{{ $order->po_count ?? 0 }}</td>
                    <td style="text-align:center;border:1px solid #000;{{$order->bg_color}}" >{{ $order->single_order_man_hrs ?? 0 }}</td>
                    <td style="text-align:center;border:1px solid #000;{{$order->bg_color}}" >{{ $order->order_production_smv ?? 0 }}</td>
                    <td style="text-align:center;border:1px solid #000;{{$order->bg_color}}">{{ $order->order_cutting > 0 ? $order->order_cutting : 0 }}</td>
                    <td style="text-align:center;border:1px solid #000;{{$order->bg_color}}">{{ $order->order_sewing > 0 ? $order->order_sewing : 0 }}</td>
                    <td style="text-align:center;border:1px solid #000;{{$order->bg_color}}">{{ $order->order_wash > 0 ? $order->order_wash : 0 }}</td>
                    <td style="text-align:center;border:1px solid #000;{{$order->bg_color}}">{{ $order->order_finishing > 0 ? $order->order_finishing : 0 }}</td>
                    <td style="text-align:center;border:1px solid #000;{{$order->bg_color}}">{{ $order->order_packing > 0 ? $order->order_packing : 0 }}</td>
                    <td style="text-align:center;border:1px solid #000;{{$order->bg_color}}">{{ $order->order_ship_qty > 0 ? $order->order_ship_qty : 0 }}</td>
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
                            <td rowspan="{{$order->rows}}" style="text-align:left;vertical-align:top;border:1px solid #000;">{{ $order->product_type }}</td>
                            <td rowspan="{{$order->rows}}" style="text-align:left;vertical-align:top;border:1px solid #000;">{{ $order->season_name }}</td>
                            <td rowspan="{{$order->rows}}" style="vertical-align:top;text-align:center;border:1px solid #000;">{{ $order->order_no }}</td>
                            <td rowspan="{{$order->rows}}" style="vertical-align:top;text-align:center;border:1px solid #000;">{{ $order->order_delivery_date }}</td>
                            <td rowspan="{{$order->rows}}" style="vertical-align:top;text-align:center;border:1px solid #000;">{{ $order->order_qty }}</td>
                            <td rowspan="{{$order->rows}}" style="vertical-align:top;text-align:center;border:1px solid #000;">{{ $order->po_qty }}</td>
                            <td rowspan="{{$order->rows}}" style="vertical-align:top;text-align:center;border:1px solid #000;">{{ $order->po_count }}</td>
                            <td style="text-align:center;border:1px solid #000;{{$po->bg_color}}">{{ $po->po_no }}</td>
                            <td style="text-align:center;border:1px solid #000;{{$po->bg_color}}">{{ $po->po_ex_fty }}</td>
                            <td style="text-align:center;border:1px solid #000;{{$po->bg_color}}">{{ $po->single_item_man_hrs ?? 0 }}</td>
                            <td style="text-align:center;border:1px solid #000;{{$po->bg_color}}">{{ $po->production_smv ?? 0 }}</td>
                            <td style="text-align:center;border:1px solid #000;{{$po->bg_color}}">{{ $po->po_qty }}</td>
                            <td style="text-align:center;border:1px solid #000;{{$po->bg_color}}">{{ $po->po_cutting > 0 ? $po->po_cutting : 0 }}</td>
                            <td style="text-align:center;border:1px solid #000;{{$po->bg_color}}">{{ $po->po_sewing > 0 ? $po->po_sewing : 0 }}</td>
                            <td style="text-align:center;border:1px solid #000;{{$po->bg_color}}">{{ $po->po_wash > 0 ? $po->po_wash : 0 }}</td>
                            <td style="text-align:center;border:1px solid #000;{{$po->bg_color}}">{{ $po->po_finishing > 0 ? $po->po_finishing : 0 }}</td>
                            <td style="text-align:center;border:1px solid #000;{{$po->bg_color}}">{{ $po->po_packing > 0 ? $po->po_packing : 0 }}</td>
                            <td style="text-align:center;border:1px solid #000;{{$po->bg_color}}">{{ $po->po_ship_qty > 0 ? $po->po_ship_qty : 0 }}</td>
                            @else
                            <td style="text-align:center;border:1px solid #000;{{$po->bg_color}}">{{ $po->po_no ?? '' }}</td>
                            <td style="text-align:center;border:1px solid #000;{{$po->bg_color}}">{{ $po->po_ex_fty ?? '' }}</td>
                            <td style="text-align:center;border:1px solid #000;{{$po->bg_color}}">{{ $po->single_item_man_hrs ?? 0 }}</td>
                            <td style="text-align:center;border:1px solid #000;{{$po->bg_color}}">{{ $po->production_smv ?? 0 }}</td>
                            <td style="text-align:center;border:1px solid #000;{{$po->bg_color}}">{{ $po->po_qty ?? 0 }}</td>
                            <td style="text-align:center;border:1px solid #000;{{$po->bg_color}}">{{ $po->po_cutting > 0 ? $po->po_cutting : 0 }}</td>
                            <td style="text-align:center;border:1px solid #000;{{$po->bg_color}}">{{ $po->po_sewing > 0 ? $po->po_sewing : 0 }}</td>
                            <td style="text-align:center;border:1px solid #000;{{$po->bg_color}}">{{ $po->po_wash > 0 ? $po->po_wash : 0 }}</td>
                            <td style="text-align:center;border:1px solid #000;{{$po->bg_color}}">{{ $po->po_finishing > 0 ? $po->po_finishing : 0 }}</td>
                            <td style="text-align:center;border:1px solid #000;{{$po->bg_color}}">{{ $po->po_packing > 0 ? $po->po_packing : 0 }}</td>
                            <td style="text-align:center;border:1px solid #000;{{$po->bg_color}}">{{ $po->po_ship_qty > 0 ? $po->po_ship_qty : 0 }}</td>
                            @endif
                        </tr>

                    @endforeach
                @endforeach
            @endif

        @else
        <tr><td style="text-align:center;" colspan="{{$data['category'] == 1 ? 18 : 21}}">No Data Found</td></tr>
        @endif
    </tbody>
</table>
