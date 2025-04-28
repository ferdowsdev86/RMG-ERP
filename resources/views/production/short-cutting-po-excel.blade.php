<table>
    <thead>
        <tr class="bg-primary sticky-head">
            {{-- <th rowspan="2" style="text-align: center;"><b>SL</b></th> --}}
            <th rowspan="2" style="text-align: center;border:1px solid black;vertical-align:top;"><b>Unit</b></th>
            <th rowspan="2" style="text-align: center;border:1px solid black;vertical-align:top;"><b>Buyer</b></th>
            <th rowspan="2" style="text-align: center;border:1px solid black;vertical-align:top;"><b>Style</b></th>
            <th rowspan="2" style="text-align: center;border:1px solid black;vertical-align:top;"><b>Order</b></th>
            <th rowspan="2" style="text-align: center;border:1px solid black;vertical-align:top;"><b>PO No</b></th>
            <th rowspan="2" style="text-align: center;border:1px solid black;vertical-align:top;"><b>Country</b></th>
            <th rowspan="2" style="text-align: center;border:1px solid black;vertical-align:top;"><b>Color</b></th>
            <th rowspan="2" style="text-align: center;border:1px solid black;vertical-align:top;"><b>PO Qty (Pcs)</b></th>
            <th rowspan="2" style="text-align: center;border:1px solid black;vertical-align:top;"><b>Cutting Plan Qty (Pcs)</b></th>
            <th rowspan="2" style="text-align: center;border:1px solid black;vertical-align:top;"><b>Cutting Qty (Pcs)</b></th>
            <th rowspan="2" style="text-align: center;border:1px solid black;vertical-align:top;"><b>Cut. Percentage (%)</b></th>
            <th rowspan="2" style="text-align: center;border:1px solid black;vertical-align:top;"><b>Sewing In Qty (Pcs)</b></th>
            <th colspan="3" style="text-align: center;border:1px solid black;vertical-align:top;"><b>Line Details</b></th>
        </tr>
        <tr>
            <th style="text-align: center;border:1px solid black;vertical-align:top;"><b>Floor</b></th>
            <th style="text-align: center;border:1px solid black;vertical-align:top;"><b>Line No.</b></th>
            <th style="text-align: center;border:1px solid black;vertical-align:top;"><b>Sewing In Qty (Pcs)</b></th>
        </tr>
    </thead>
    <tbody>
        @php $sl = 1; @endphp
        @foreach ($unitData as $q)
            @php
                $sewingLines = $q['sewing_in_lines'] ?? [];
                $rowspan = count($sewingLines) > 0 ? count($sewingLines) : 1;
            @endphp

            @if (count($sewingLines) > 0)
                @foreach ($sewingLines as $index => $line)
                    <tr>
                        @if ($index == 0)
                            {{-- <td rowspan="{{ $rowspan }}">{{ $sl++ }}</td> --}}
                            <td rowspan="{{ $rowspan }}" style="text-align: center;border:1px solid black;vertical-align:top;">{{ $unitName[$unitID] }}</td>
                            <td rowspan="{{ $rowspan }}" style="text-align: center;border:1px solid black;vertical-align:top;">{{ $buyers[$poData[$q['po_id']]->buyer_id] ?? '' }}</td>
                            <td rowspan="{{ $rowspan }}" style="text-align: center;border:1px solid black;vertical-align:top;">{{ $poData[$q['po_id']]->stl_no }}</td>
                            <td rowspan="{{ $rowspan }}" style="text-align: center;border:1px solid black;vertical-align:top;">{{ $poData[$q['po_id']]->order_code }}</td>
                            <td rowspan="{{ $rowspan }}" style="text-align: center;border:1px solid black;vertical-align:top;">{{ $poData[$q['po_id']]->po_no }}</td>
                            <td rowspan="{{ $rowspan }}" style="text-align: center;border:1px solid black;vertical-align:top;">{{ $poData[$q['po_id']]->cnt_name }}</td>
                            <td rowspan="{{ $rowspan }}" style="text-align: center;border:1px solid black;vertical-align:top;">{{ $poData[$q['po_id']]->clr_name }}</td>
                            <td rowspan="{{ $rowspan }}" style="text-align: center;border:1px solid black;vertical-align:top;background: #d1f7ff;">{{ (int) $poData[$q['po_id']]->po_qty }}</td>
                            <td rowspan="{{ $rowspan }}" style="text-align: center;border:1px solid black;vertical-align:top;background: #deffb8;">{{ (int) $q['cut_plan_qty'] }}</td>
                            <td rowspan="{{ $rowspan }}" style="text-align: center;border:1px solid black;vertical-align:top;background: #ffe1e1;">{{ (int) $q['prod_qty'] }}</td>
                            <td rowspan="{{ $rowspan }}" style="text-align: center;border:1px solid black;vertical-align:top;color:red;">{{ (float) $q['pct'] }}</td>
                            <td rowspan="{{ $rowspan }}" style="text-align: center;border:1px solid black;vertical-align:top;">{{ (int) $q['sewing_in_qty'] }}</td>
                        @endif
                        <td style="text-align: center;border:1px solid black;">{{ $line['floor_name'] }}</td>
                        <td style="text-align: center;border:1px solid black;">{{ $line['hr_line_name'] }}</td>
                        <td style="text-align: center;border:1px solid black;">{{ (int) $line['total_qty'] }}</td>
                    </tr>
                @endforeach
            @else
                <tr>
                    {{-- <td>{{ $sl++ }}</td> --}}
                    <td style="text-align: center;border:1px solid black;">{{ $unitName[$unitID] }}</td>
                    <td style="text-align: center;border:1px solid black;">{{ $buyers[$poData[$q['po_id']]->buyer_id] ?? '' }}</td>
                    <td style="text-align: center;border:1px solid black;">{{ $poData[$q['po_id']]->stl_no }}</td>
                    <td style="text-align: center;border:1px solid black;">{{ $poData[$q['po_id']]->order_code }}</td>
                    <td style="text-align: center;border:1px solid black;">{{ $poData[$q['po_id']]->po_no }}</td>
                    <td style="text-align: center;border:1px solid black;">{{ $poData[$q['po_id']]->cnt_name }}</td>
                    <td style="text-align: center;border:1px solid black;">{{ $poData[$q['po_id']]->clr_name }}</td>
                    <td style="text-align: center;border:1px solid black;background: #d1f7ff;">{{ (int) $poData[$q['po_id']]->po_qty }}</td>
                    <td style="text-align: center;border:1px solid black;background: #deffb8;">{{ (int) $q['cut_plan_qty'] }}</td>
                    <td style="text-align: center;border:1px solid black;background: #ffe1e1;">{{ (int) $q['prod_qty'] }}</td>
                    <td style="text-align: center;border:1px solid black;color:red;">{{ (float) $q['pct'] }}</td>
                    <td style="text-align: center;border:1px solid black;">{{ (int) $q['sewing_in_qty'] }}</td>
                    <td style="text-align: center;border:1px solid black;color:red;"></td>
                    <td style="text-align: center;border:1px solid black;color:red;"></td>
                    <td style="text-align: center;border:1px solid black;color:red;"></td>
                </tr>
            @endif
        @endforeach
    </tbody>
</table>
