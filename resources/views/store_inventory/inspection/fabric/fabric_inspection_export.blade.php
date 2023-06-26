@php
$no_of_wash = $export['inspection_data'][0]->wash_data->count();
@endphp

<table>
    <thead>
        <tr>
            <td colspan="11" style="text-align: center;font-size: larger;">
                <b>{{ $export['gate']->unit_name }}</b>
            </td>
        </tr>
        <tr>

            <td colspan="3">
            </td>
            <td colspan="5" style="text-align: center;border-bottom:double;">
                <b>SHRINKAGE TEST &amp; SHADE BAND REPORT .</b>
            </td>
            <td colspan="2">
            </td>
            <td style="font-size: large;text-align: right;">
                <b>Package:</b>
            </td>
            <td style="font-size: large;">
                <b>
                    {{ $export['gate']->package }}&nbsp;{{ $export['gate']->pkg_uom_name }}
                </b>
            </td>
        </tr>
        <tr>

            <td colspan="3">
            </td>
            <td style="font-size: large;">
                <b>
                    Date:
                </b>
            </td>
            <td style="font-size: large;">
                <b>
                    {{ $export['gate']->current_date }}
                </b>
            </td>
            <td></td>
            <td style="font-size: large;background: #ffff00;">
                <b>
                    Gmt&nbsp;Qty:
                </b>
            </td>
            <td></td>
            <td colspan="2">
            </td>
            <td style="font-size: large;text-align: right;">
                <b>Fabric&nbsp;Qnty:</b>
            </td>
            <td style="font-size: large;">
                <b>
                    {{ $export['inspection_data']->sum('inv_yds') }}&nbsp;Yds
                </b>
            </td>
        </tr>
        <tr></tr>
        <tr></tr>
        <tr>
            <td colspan="3">
            </td>
            <td style="font-size: large;">
                <b>
                    Buyer:
                </b>
            </td>
            <td style="font-size: large;">
                <b>
                    {{ $export['gate']->buyer_name }}
                </b>
            </td>
            <td style="font-size: large;background:#ffd966;">
                <b>
                    {{ $export['gate']->buyer_name }}
                </b>
            </td>
            <td style="font-size: large;background: #ffff00;">
                <b>
                    Group&nbsp;Qty:
                </b>
            </td>
            <td></td>
            <td>
            </td>
            <td colspan="2" style="font-size: large;text-align: right;">
                <b>Supplier/Mill:</b>
            </td>
            <td style="font-size: large;">
                <b>
                    {{ $export['gate']->supplier_name}}
                </b>
            </td>
            <td style="font-size: large;">
                <b>
                    {{ $export['inspection_data']->count()}}
                </b>
            </td>
        </tr>
        <tr>
            <td colspan="3">
            </td>
            <td style="font-size: large;">
                <b>
                    PC9/Style:
                </b>
            </td>
            <td style="font-size: large;">
                <b>

                </b>
            </td>
            <td style="font-size: large;">
                <b>

                </b>
            </td>
            <td style="font-size: large;background: #ffff00;">
                <b>
                    Ex&nbsp;Fty&nbsp;Dt:
                </b>
            </td>
            <td></td>
            <td>
            </td>
            <td colspan="2" style="font-size: large;text-align: right;">
                <b> Wash&nbsp;Detail:</b>
            </td>
            <td style="font-size: large;">
                <b>
                </b>
            </td>
        </tr>
        <tr>
            <td colspan="3">
            </td>
            <td style="font-size: large;">
                <b>
                    Invoice#
                </b>
            </td>
            <td style="font-size: large;">
                <b>
                    {{ $export['gate']->challan_no }}
                </b>
            </td>
            <td style="font-size: large;">
                <b>

                </b>
            </td>
            <td style="font-size: large;">
                <b>

                </b>
            </td>
            <td></td>
            <td>
            </td>
            <td colspan="2" style="font-size: large;text-align: right;">
                <b>Fabric&nbsp;content:</b>
            </td>
            <td style="font-size: large;">
                <b>
                    {{ $export['gate']->composition }}
                </b>
            </td>
        </tr>
        <tr>
            <td colspan="3">
            </td>
            <td style="font-size: large;">
                <b>
                    Color:
                </b>
            </td>
            <td style="font-size: large;">
                <b>
                    {{ $export['gate']->color }}
                </b>
            </td>
            <td style="font-size: large;">
                <b>

                </b>
            </td>
            <td style="font-size: large;background:#ffd966;">
                <b>
                    Season:
                </b>
            </td>
            <td style="font-size: large;background:#ffd966;">
                <b>
                </b>
            </td>
            <td>
            </td>
            <td colspan="2" style="font-size: large;text-align: right;">
                <b>Fabric&nbsp;Stretchability:</b>
            </td>
            <td style="font-size: large;">
                <b>

                </b>
            </td>
            <td style="font-size: large;background:#ffd966;">
                <b>
                    Fabric&nbsp;weight:
                </b>
            </td>
            <td style="font-size: large;background:#ffd966;">
                <b>
                </b>
            </td>
            <td></td>
            <td style="font-size: large;background:#ffd966;">
                <b>
                    Fab&nbsp;Art:
                </b>
            </td>
            <td style="font-size: large;background:#ffd966;">
                <b>
                    {{ $export['gate']->art_name }}
                </b>
            </td>
        </tr>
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
            <th colspan="12"
                style="text-align: center;{{ ($i % 2) == 0 ?  'background:  #ffc000;':'background: #00b0f0;'  }}">
                Wash {{ $i }}
            </th>
            @endforeach

            <th rowspan="2">
                After Color
            </th>
            <th rowspan="2" style="background: #92d050;">
                Avg. Shrinkage Length
            </th>
            <th rowspan="2" style="background: #92d050;">
                Avg. Shrinkage Width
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
            <th style="background: #00b0f0">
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
            <th style="background: #00b0f0">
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
            <th style="background: #ffff00">
                Avg Length
            </th>
            <th style="background: #ffff00">
                Avg Width
            </th>
            <th style="background: #ffc000">
                Shrinkage Length
            </th>
            <th style="background: #ffc000">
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
            @php
            $wash=collect($wash);
            @endphp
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
                {{ $row->avg_shrinkage_length }}
            </td>
            <td>
                {{ $row->avg_shrinkage_width }}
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
@php
    // dd('');
@endphp