@php
$no_of_wash = $export['inspection_data'][0]->wash_data->count();
@endphp

{{-- @foreach (range(1, $no_of_wash) as $i )
{{ $i }}
@endforeach --}}
<table>
    <thead>
        <tr>
            <th rowspan="2">
                Sl NO
            </th>
            <th rowspan="2">
                Roll No.
            </th>
            <th rowspan="2">
                Sup Roll No.
            </th>
            <th rowspan="2">
                Supplier Length (Yds.)
            </th>
            <th rowspan="2">
                Style | Order
            </th>
            <th rowspan="2">
                PO No
            </th>
            <th rowspan="2">
                PI No
            </th>
            <th rowspan="2">
                Actual Width
            </th>
            @foreach (range(1, $no_of_wash) as $i )
            <th colspan="12" style="text-align: center;">
                Wash {{ $i }}
            </th>
            @endforeach

            <th rowspan="2">
                After Color
            </th>
            <th rowspan="2">
                Shrinkage Group
            </th>
            <th rowspan="2">
                Shade
            </th>
            <th rowspan="2">
                Remarks
            </th>
        </tr>
        <tr>
            @foreach (range(1, $no_of_wash) as $i )
            <th>
                Before Wash Length
            </th>
            <th>
                Length 1
            </th>
            <th>
                Length 2
            </th>
            <th>
                Length 3
            </th>
            <th>
                Before Wash Width
            </th>
            <th>
                Width 1
            </th>
            <th>
                Width 2
            </th>
            <th>
                Width 3
            </th>
            <th>
                Avg Length
            </th>
            <th>
                Avg Width
            </th>
            <th>
                Shrinkage Length
            </th>
            <th>
                Shrinkage Width
            </th>
            @endforeach
        </tr>
    </thead>
    <tbody>
        @foreach ($export['inspection_data'] as $index => $row)
        <tr>
            <td>
                {{ $index + 1 }}
            </td>
            <td>

                {{ $row->roll_no ?? '' }}
            </td>
            <td>
                {{ $row->sup_roll_no ?? '' }}
            </td>
            <td>
                {{ $row->inv_yds }}
            </td>
            <td>
                {{ $row->style_order }}
            </td>

            <td>
                {{ $row->po_no }}
            </td>
            <td>
                {{ $row->pi_no }}
            </td>
            <td>
                {{ $row->act_width }}
            </td>

            @foreach ($row->wash_data as $w_i=>$wash )
            <td>
                {{ $wash['before_wash_length'] }}
            </td>
            <td>
                {{ $wash['length_1'] }}
            </td>
            <td>
                {{ $wash['length_2'] }}
            </td>
            <td>
                {{ $wash['length_3'] }}
            </td>
            <td>
                {{ $wash['before_wash_width'] }}
            </td>
            <td>
                {{ $wash['width_1'] }}
            </td>
            <td>
                {{ $wash['width_2'] }}
            </td>
            <td>
                {{ $wash['width_3'] }}
            </td>
            <td>
                {{ $wash['avg_length'] }}
            </td>
            <td>
                {{ $wash['avg_width'] }}
            </td>
            <td>
                {{ $wash['shrinkage_length'] }}
            </td>
            <td>
                {{ $wash['shrinkage_width'] }}
            </td>

            @endforeach
            <td>
                {{ $row->after_clr_name }}
            </td>
            <td>
                {{ $row->shrinkage_group }}
            </td>
            <td>
                {{ $row->shade }}
            </td>
            <td>
                {{ $row->remarks }}
            </td>
        </tr>
        @endforeach
    </tbody>
</table>