<table class="table table-bordered table-responsive" border="1">

    <tr>
        <th style="font-weight: bold; font-size:13px;border:1px solid black; background:#d9d9d9;text-align:center;" colspan="23"> Order Po Details</th>

    </tr>
    <tr>

        <th style="font-weight: bold; font-size:11px;border:1px solid black; background:#d9d9d9;text-align:center;" colspan="2">Total Order: {{ $total_order ?? '' }}</th>
        <th style="font-weight: bold; font-size:11px;border:1px solid black; background:#d9d9d9;text-align:center;" colspan="2">Total PO:{{ $total_po ?? '' }}</th>
        <th style="font-weight: bold; font-size:11px;border:1px solid black; background:#d9d9d9;text-align:center;" colspan="2">Total PO Value:{{ round($total_po_value) ?? '' }}</th>
        <th style="font-weight: bold; font-size:11px;border:1px solid black; background:#d9d9d9;text-align:center;" colspan="2">Total Export Qty:{{ $total_export_po ?? '' }}</th>
        <th style="font-weight: bold; font-size:11px;border:1px solid black; background:#d9d9d9;text-align:center;" colspan="3">Total Export Value:{{ round($total_export_po_value) ?? '' }}</th>
        <th style="font-weight: bold; font-size:11px;border:1px solid black; background:#d9d9d9;text-align:center;" colspan="2">Total Hub Qty:{{ $total_hub_export_po ?? '' }}</th>
        <th style="font-weight: bold; font-size:11px;border:1px solid black; background:#d9d9d9;text-align:center;" colspan="2">Total Hub Value:{{ round($total_hub_export_po_value) ?? '' }}</th>
        <th style="font-weight: bold; font-size:11px;border:1px solid black; background:#d9d9d9;text-align:center;" colspan="3">Total Current Export Qty:{{ $total_this_export_po ?? '' }}</th>
        <th style="font-weight: bold; font-size:11px;border:1px solid black; background:#d9d9d9;text-align:center;" colspan="3">Total Current Export Value:{{ round($total_this_export_po_value) ?? '' }}</th>
        <th style="font-weight: bold; font-size:11px;border:1px solid black; background:#d9d9d9;text-align:center;" colspan="2">Total CM:{{ $total_cm ?? '' }}</th>
        <th style="font-weight: bold; font-size:11px;border:1px solid black; background:#d9d9d9;text-align:center;" colspan="2">Total Wash:{{ $total_wash ?? '' }}</th>
        <th style="font-weight: bold; font-size:11px;border:1px solid black; background:#d9d9d9;text-align:center;" colspan="2">Total FOB:{{ $total_fob ?? '' }}</th>

    </tr>
    <tr>
        <th style="font-weight: bold; font-size:11px; border:1px solid black;">Unit</th>
        <th style="font-weight: bold; font-size:11px; border:1px solid black;">Order No</th>
        <th style="font-weight: bold; font-size:11px; border:1px solid black;">Priority Label</th>
        <th style="font-weight: bold; font-size:11px; border:1px solid black;">Order type</th>
        <th style="font-weight: bold; font-size:11px; border:1px solid black;">File No</th>
        <th style="font-weight: bold; font-size:11px; border:1px solid black;">Sales Contract No</th>
        <th style="font-weight: bold; font-size:11px; border:1px solid black;">Month</th>
        <th style="font-weight: bold; font-size:11px; border:1px solid black;">Year</th>
        <th style="font-weight: bold; font-size:11px; border:1px solid black;">Buyer</th>
        <th style="font-weight: bold; font-size:11px; border:1px solid black;">Brand</th>
        <th style="font-weight: bold; font-size:11px; border:1px solid black;">Style</th>
        <th style="font-weight: bold; font-size:11px; border:1px solid black;">Mill</th>
        <th style="font-weight: bold; font-size:11px; border:1px solid black;">Season</th>
        <th style="font-weight: bold; font-size:11px; border:1px solid black;">Order Quantity</th>
        <th style="font-weight: bold; font-size:11px; border:1px solid black;">Order Value</th>
        <th style="font-weight: bold; font-size:11px; border:1px solid black;">Ex-Factory Date</th>
        <th style="font-weight: bold; font-size:11px; border:1px solid black;">Pcd Date</th>
        <th style="font-weight: bold; font-size:11px; border:1px solid black;">CM</th>
        <th style="font-weight: bold; font-size:11px; border:1px solid black;">SMV</th>
        <th style="font-weight: bold; font-size:11px; border:1px solid black;">SAH</th>
        <th style="font-weight: bold; font-size:11px; border:1px solid black;">Wash CM</th>
        <th style="font-weight: bold; font-size:11px; border:1px solid black;">Total FOB</th>
        <th style="font-weight: bold; font-size:11px; border:1px solid black;">Po Number</th>
        <th style="font-weight: bold; font-size:11px; border:1px solid black;">Sent Commercial</th>
        <th style="font-weight: bold; font-size:11px; border:1px solid black;">Country</th>
        <th style="font-weight: bold; font-size:11px; border:1px solid black;">Po Color</th>
        <th style="font-weight: bold; font-size:11px; border:1px solid black;">Po Description</th>
        <th style="font-weight: bold; font-size:11px; border:1px solid black;">Po Ex-Factory Date</th>
        <th style="font-weight: bold; font-size:11px; border:1px solid black;">Po Quantity</th>
        <th style="font-weight: bold; font-size:11px; border:1px solid black;">Po Value</th>
        <th style="font-weight: bold; font-size:11px; border:1px solid black;">Export Quantity</th>
        <th style="font-weight: bold; font-size:11px; border:1px solid black;">Export Value</th>

        @foreach ($wash_columns as $value)
            <th style="font-weight: bold; font-size:11px; border:1px solid black;">
                {{ ucwords(str_replace('_',' ',$value)) }}
            </th>
        @endforeach

        @if(isset($input['headline_type']) && $input['headline_type'] == 2)
            @foreach($data['sizes'] as $size)
                <th style="font-weight: bold; font-size:11px; border:1px solid black;">
                    {{ ucwords($size) }}
                </th>
            @endforeach
        @endif
    </tr>

    <tbody>

        @foreach ($data['buyer_wise_data'] as $buyer)
        @foreach ($buyer as $item)

            @if (count($item->poList) > 0)
                @foreach ($item->poList as $po)
                <tr>
                    <td style="font-size:11px;border:1px solid black;"> {{ $item->unit ?? ''}}</td>
                    <td style="font-size:11px;border:1px solid black; {{ $item->priority_label !== 'Regular' ? 'background-color:#808080; color: #fff; font-weight: bold;' : '' }}"> {{ $item->order_no ?? ''}}</td>
                    <td style="font-size:11px;border:1px solid black;"> {{ $item->priority_label ?? ''}}</td>
                    <td style="font-size:11px;border:1px solid black;"> {{ $item->order_type ?? ''}}</td>
                    <td style="font-size:11px;border:1px solid black;"> {{ $item->file_no ?? '' }}</td>
                    <td style="font-size:11px;border:1px solid black;"> {{ $item->sales_contract_no ?? '' }}</td>
                    <td style="font-size:11px;border:1px solid black;"> {{ $item->month ?? '' }}</td>
                    <td style="font-size:11px;border:1px solid black;"> {{ $item->year ?? '' }}</td>
                    <td style="font-size:11px;border:1px solid black;"> {{ $item->buyer ?? '' }}</td>
                    <td style="font-size:11px;border:1px solid black;"> {{ $item->brand ?? '' }}</td>
                    <td style="font-size:11px;border:1px solid black; {{ $item->priority_label !== 'Regular' ? 'text-decoration: underline; font-weight: bold;' : '' }}"> {{ $item->style ?? '' }}</td>
                    <td style="font-size:11px;border:1px solid black;"> {{ $item->mill ?? '' }}</td>
                    <td style="font-size:11px;border:1px solid black;"> {{ $item->season ?? '' }}</td>
                    <td style="font-size:11px;border:1px solid black;"> {{ $item->order_qty ?? '0' }}</td>
                    <td style="font-size:11px;border:1px solid black;"> {{ number_format($item->order_qty*$item->orderFob,2) ?? '0' }}</td>
                    <td style="font-size:11px;border:1px solid black;"> {{ $item->ex_factory_date ??''}}</td>
                    <td style="font-size:11px;border:1px solid black;"> {{ $item->pcd_date??''}}</td>
                    <td style="font-size:11px;border:1px solid black;"> {{ $item->cm ?? '' }}</td>
                    <td style="font-size:11px;border:1px solid black;"> {{ $item->smv ?? '' }}</td>
                    <td style="font-size:11px;border:1px solid black;"> {{ $item->sah ?? '' }}</td>
                    <td style="font-size:11px;border:1px solid black;"> {{ $item->wash_cm ?? '' }}</td>
                    <td style="font-size:11px;border:1px solid black;"> {{ $item->total_fob ?? '' }}</td>
                    <td style="font-size:11px;border:1px solid black;">{{ $po->po_no ?? '-' }}</td>
                    <td style="font-size:11px;border:1px solid black;">{{ (isset($po->sent_commercial) && $po->sent_commercial == 1)?'Yes':'No' }}</td>
                    <td style="font-size:11px;border:1px solid black;">{{ $po->country ?? '-' }}</td>
                    <td style="font-size:11px;border:1px solid black;">{{ $po->clr_name ?? '-' }}</td>
                    <td style="font-size:11px;border:1px solid black;">{{ $po->item_description ?? '-' }}</td>
                    <td style="font-size:11px;border:1px solid black;">{{ $po->po_ex_fty ?? '-' }}</td>
                    <td style="font-size:11px;border:1px solid black;">{{ $po->po_qty ?? '0' }}</td>
                    <td style="font-size:11px;border:1px solid black;"> {{ number_format($po->po_qty*$po->selling_fob,2) ?? '0' }}</td>
                    <td style="font-size:11px;border:1px solid black;"> {{ $po->export_qty ?? '0' }}</td>
                    <td style="font-size:11px;border:1px solid black;"> {{ number_format($po->export_qty*$po->export_price,2) ?? '0' }}</td>
                    @foreach ($wash_columns as $value)
                    <td style="font-size:11px;border:1px solid black;">
                        @if(isset($item->wash_type_data[$value]))
                        {{ $item->wash_type_data[$value] }}
                        @endif
                    </td>
                    @endforeach
                    @php
                        $poId = $po->id;
                    @endphp
                    @if(isset($input['headline_type']) && $input['headline_type'] == 2)
                        @foreach($data['sizes'] as $size)
                            <td style="font-size:11px;border:1px solid black;">
                                @if (isset($data['po_sizes'][$poId]) && isset($data['po_sizes'][$poId][$size]))
                                    {{ $data['po_sizes'][$poId][$size]?? '' }}
                                @endif
                            </td>
                        @endforeach
                    @endif
                </tr>

                @endforeach
            @else
            <tr>
                <td style="font-size:11px;border:1px solid black;"> {{ $item->unit ?? ''}}</td>
                <td style="font-size:11px;border:1px solid black;"> {{ $item->order_no ?? ''}}</td>
                <td style="font-size:11px;border:1px solid black;"> {{ $item->priority_label ?? ''}}</td>
                <td style="font-size:11px;border:1px solid black;"> {{ $item->order_type ?? ''}}</td>
                <td style="font-size:11px;border:1px solid black;"> {{ $item->file_no ?? '' }}</td>
                <td style="font-size:11px;border:1px solid black;"> {{ $item->sales_contract_no ?? '' }}</td>
                <td style="font-size:11px;border:1px solid black;"> {{ $item->month ?? '' }}</td>
                <td style="font-size:11px;border:1px solid black;"> {{ $item->year ?? '' }}</td>
                <td style="font-size:11px;border:1px solid black;"> {{ $item->buyer ?? '' }}</td>
                <td style="font-size:11px;border:1px solid black;"> {{ $item->brand ?? '' }}</td>
                <td style="font-size:11px;border:1px solid black;"> {{ $item->style ?? '' }}</td>
                <td style="font-size:11px;border:1px solid black;"> {{ $item->mill ?? '' }}</td>
                <td style="font-size:11px;border:1px solid black;"> {{ $item->season ?? '' }}</td>
                <td style="font-size:11px;border:1px solid black;"> {{ $item->order_qty ?? '' }}</td>
                <td style="font-size:11px;border:1px solid black;"> {{ number_format($item->order_qty*$item->orderFob,2) ?? '0' }}</td>
                <td style="font-size:11px;border:1px solid black;"> {{ $item->ex_factory_date ?? ''}}</td>
                <td style="font-size:11px;border:1px solid black;"> {{ $item->pcd_date??''}}</td>
                <td style="font-size:11px;border:1px solid black;"> {{ $item->cm ?? '' }}</td>
                <td style="font-size:11px;border:1px solid black;"> {{ $item->smv ?? '' }}</td>
                <td style="font-size:11px;border:1px solid black;"> {{ $item->sah ?? '' }}</td>
                <td style="font-size:11px;border:1px solid black;"> {{ $item->wash_cm ?? '' }}</td>
                <td style="font-size:11px;border:1px solid black;"> {{ $item->total_fob ?? '' }}</td>
                <td style="font-size:11px;border:1px solid black;">{{'-'}}</td>
                <td style="font-size:11px;border:1px solid black;">{{'-'}}</td>
                <td style="font-size:11px;border:1px solid black;">{{'-'}}</td>
                <td style="font-size:11px;border:1px solid black;">{{'-'}}</td>
                <td style="font-size:11px;border:1px solid black;">{{'-'}}</td>
                <td style="font-size:11px;border:1px solid black;">{{'-'}}</td>
                <td style="font-size:11px;border:1px solid black;">{{'-'}}</td>
                <td style="font-size:11px;border:1px solid black;">{{'-'}}</td>
                <td style="font-size:11px;border:1px solid black;">{{'-'}}</td>
                <td style="font-size:11px;border:1px solid black;">{{'-'}}</td>
                <td style="font-size:11px;border:1px solid black;">{{'-'}}</td>
                @foreach ($wash_columns as $value)
                <td style="font-size:11px;border:1px solid black;">
                    @if(isset($item->wash_type_data[$value]))
                    {{ $item->wash_type_data[$value] }}
                    @endif
                </td>
                @endforeach
            </tr>
            @endif
        @endforeach
        @endforeach


    </tbody>

</table>
