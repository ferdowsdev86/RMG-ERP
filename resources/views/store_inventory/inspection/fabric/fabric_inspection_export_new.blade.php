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
                    {{ $export['gate']->packages }}&nbsp;{{ $export['gate']->pkg_uom_name }}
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
                    Orders:
                </b>
            </td>
            <td style="font-size: large;">
                <b>
                    {{ $export['orders'] }}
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
            <th rowspan="2" style="border:solid;">
                <b>Sl NO</b>
            </th>
            <th rowspan="2" style="border:solid;">
                <b>Roll No.</b>
            </th>
            <th rowspan="2" style="border:solid;">
                <b>Sup Roll No.</b>
            </th>
            <th rowspan="2" style="border:solid;">
                <b>Supplier Length (Yds.)</b>
            </th>
            {{-- <th rowspan="2" style="border:solid;">
                <b>Style | Order</b>
            </th> --}}
            {{-- <th rowspan="2" style="border:solid;">
                <b>PO No</b>
            </th>
            <th rowspan="2" style="border:solid;">
                <b>PI No</b>
            </th> --}}
            <th rowspan="2" style="border:solid;">
                <b>Actual Width</b>
            </th>
            @foreach (range(1, $no_of_wash) as $i )
            <th colspan="12"
                style="border:solid;text-align: center;{{ ($i % 2) == 0 ?  'background:  #ffc000;':'background: #00b0f0;'  }}">
                <b>Wash {{ $i }}</b>
            </th>
            @endforeach

            <th rowspan="2" style="border:solid;">
                <b>After Color</b>
            </th>
            <th rowspan="2" style="background: #92d050;border:solid;">
                <b>Avg. Shrinkage Length</b>
            </th>
            <th rowspan="2" style="background: #92d050;border:solid;">
                <b>Avg. Shrinkage Width</b>
            </th>
            <th rowspan="2" style="border:solid;">
                <b>Shrinkage Group</b>
            </th>
            <th rowspan="2" style="border:solid;">
                <b>Shade</b>
            </th>
            <th rowspan="2" style="border:solid;">
                <b>Bin No.</b>
            </th>
            <th rowspan="2" style="border:solid;">
                <b>Remarks</b>
            </th>
        </tr>
        <tr>
            @foreach (range(1, $no_of_wash) as $i )
            <th style="background: #00b0f0;border:solid;">
                <b>Before Wash Length</b>
            </th>
            <th style="border:solid;">
                <b>Length 1</b>
            </th>
            <th style="border:solid;">
                <b>Length 2</b>
            </th>
            <th style="border:solid;">
                <b>Length 3</b>
            </th>
            <th style="border:solid;background: #00b0f0">
                <b>Before Wash Width</b>
            </th>
            <th style="border:solid;">
                <b>Width 1</b>
            </th>
            <th style="border:solid;">
                <b>Width 2</b>
            </th>
            <th style="border:solid;">
                <b>Width 3</b>
            </th>
            <th style="border:solid;background: #ffff00">
                <b>Avg Length</b>
            </th>
            <th style="border:solid;background: #ffff00">
                <b>Avg Width</b>
            </th>
            <th style="border:solid;background: #ffc000">
                <b>Shrinkage Length</b>
            </th>
            <th style="border:solid;background: #ffc000">
                <b>Shrinkage Width</b>
            </th>
            @endforeach
        </tr>
    </thead>
    <tbody>
        @foreach ($export['inspection_data'] as $index => $row)
        <tr>
            <td style="border:solid;">
                <b>{{ $index + 1 }}</b>
            </td>
            <td style="border:solid;">

                <b>{{ $row->roll_no ?? '' }}</b>
            </td>
            <td style="border:solid;">
                <b>{{ $row->sup_roll_no ?? '' }}</b>
            </td>
            <td style="border:solid;">
                <b>{{ $row->inv_yds }}</b>
            </td>
            {{-- <td style="border:solid;">
                <b>{{ $row->style_order }}</b>
            </td> --}}

            {{-- <td style="border:solid;">
                <b>{{ $row->po_no }}</b>
            </td>
            <td style="border:solid;">
                <b>{{ $row->pi_no }}</b>
            </td> --}}
            <td style="border:solid;">
                <b>{{ $row->act_width }}</b>
            </td>

            @foreach ($row->wash_data as $w_i=>$wash )
            @php
            $wash=collect($wash);
            @endphp
            <td style="border:solid;">
                <b>{{ $wash['before_wash_length'] }}</b>
            </td>
            <td style="border:solid;">
                <b>{{ $wash['length_1'] }}</b>
            </td>
            <td style="border:solid;">
                <b>{{ $wash['length_2'] }}</b>
            </td>
            <td style="border:solid;">
                <b>{{ $wash['length_3'] }}</b>
            </td>
            <td style="border:solid;">
                <b>{{ $wash['before_wash_width'] }}</b>
            </td>
            <td style="border:solid;">
                <b>{{ $wash['width_1'] }}</b>
            </td>
            <td style="border:solid;">
                <b>{{ $wash['width_2'] }}</b>
            </td>
            <td style="border:solid;">
                <b>{{ $wash['width_3'] }}</b>
            </td>
            <td style="border:solid;">
                <b>{{ $wash['avg_length'] }}</b>
            </td>
            <td style="border:solid;">
                <b>{{ $wash['avg_width'] }}</b>
            </td>
            <td style="border:solid;">
                <b>{{ $wash['shrinkage_length'] }}</b>
            </td>
            <td style="border:solid;">
                <b>{{ $wash['shrinkage_width'] }}</b>
            </td>

            @endforeach
            <td style="border:solid;">
                <b>{{ $row->aw_clr_name }}</b>
            </td>
            <td style="border:solid;">
                <b>{{ $row->avg_shrinkage_length }}</b>
            </td>
            <td style="border:solid;">
                <b>{{ $row->avg_shrinkage_width }}</b>
            </td>
            <td style="border:solid;">
                <b>{{ $row->shrinkage_group }}</b>
            </td>
            <td style="border:solid;">
                <b>{{ $row->shade }}</b>
            </td>
            <td style="border:solid;">
                <b>{{ $row->bin_name }}</b>
            </td>
            <td style="border:solid;">
                <b>{{ $row->remarks }}</b>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>
@php
    // dd('');
@endphp