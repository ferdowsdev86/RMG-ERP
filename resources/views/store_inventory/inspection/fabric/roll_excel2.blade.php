@php
$no_of_wash = $export['inspection_data'][0]->wash_data->count();
@endphp

<!doctype html>
<html>
<head>
    <meta charset="utf-8">
    <title> Shrinkage Report </title>
</head>
<body>
    <caption title="Container Table"> Container Table </caption>

    
    <table>
        <tr>
            <td colspan="3" style="font-size: 18px;"><b>{{ $export['gate']->unit_name }}</b></td>
            <td colspan="15"></td>
        </tr>
        <tr>
            <td colspan="3" style="border-bottom: 1px double black;"><b>SHRINKAGE TEST &amp; SHADE BAND REPORT.</b></td>
            <td colspan="4"></td>
            {{-- <td style="{{ isset($export['po_data'][0]) ? 'background-color: #ffc000' : '' }}">{{ isset($export['po_data'][0]) ? $export['po_data'][0]['clr_name'] : '' }}</td>
            <td style="{{ isset($export['po_data'][1]) ? 'background-color: #ffc000' : '' }}">{{ isset($export['po_data'][1]) ? $export['po_data'][1]['clr_name'] : '' }}</td>
            <td style="{{ isset($export['po_data'][2]) ? 'background-color: #ffc000' : '' }}">{{ isset($export['po_data'][2]) ? $export['po_data'][2]['clr_name'] : '' }}</td>
            <td style="{{ isset($export['po_data'][3]) ? 'background-color: #ffc000' : '' }}">{{ isset($export['po_data'][3]) ? $export['po_data'][3]['clr_name'] : '' }}</td>
            <td style="{{ isset($export['po_data'][4]) ? 'background-color: #ffc000' : '' }}">{{ isset($export['po_data'][4]) ? $export['po_data'][4]['clr_name'] : '' }}</td> --}}
            <td><b>Package:</b></td>
            <td style="font-weight: 500; word-wrap: break-word;" colspan="2">{{ $export['packages'] }} Rolls</td>
            <td></td>
            <td colspan="3" style="font-weight: 500;{{ isset($export['shrinkageGroupData'][0]) ? 'border: 1px solid black;' : '' }}">{{ isset($export['shrinkageGroupData'][0]) ? $export['shrinkageGroupData'][0] : '' }}</td>
            <td></td>
        </tr>
        <tr>
            <td><b>Date:</b></td>
            <td style="font-weight: 500;">{{ $export['gate']->current_date }}</td>
            <td></td>
            <td style="background-color: #ffff00"><b>Gmt Qty:</b></td>
            <td style="font-weight: 500;">{{ isset($export['po_data'][0]) ? $export['po_data'][0]['clr_qty'] . ' pcs' : '' }}</td>
            <td style="font-weight: 500;">{{ isset($export['po_data'][1]) ? $export['po_data'][1]['clr_qty'] . ' pcs' : '' }}</td>
            <td style="font-weight: 500;">{{ isset($export['po_data'][2]) ? $export['po_data'][2]['clr_qty'] . ' pcs' : '' }}</td>
            {{-- <td>{{ isset($export['po_data'][3]) ? $export['po_data'][3]['clr_qty'] . ' pcs' : '' }}</td>
            <td>{{ isset($export['po_data'][4]) ? $export['po_data'][4]['clr_qty'] . ' pcs' : '' }}</td> --}}
            <td><b>Fabric Qty.:</b></td>
            <td style="font-weight: 500;">{{ $export['inspection_data']->sum('inv_yds') }}&nbsp;Yds</td>
            <td style="font-weight: 500;" colspan="2"></td>
            <td colspan="3" style="font-weight: 500;{{ isset($export['shrinkageGroupData'][1]) ? 'border: 1px solid black;' : '' }}">{{ isset($export['shrinkageGroupData'][1]) ? $export['shrinkageGroupData'][1] : '' }}</td>
            <td></td>
            <td></td>
        </tr>
        <tr>
            <td colspan="11"></td>
            {{-- <td style="{{ isset($export['po_data'][0]) ? 'background-color: #ffc000' : '' }}">{{ isset($export['po_data'][0]) ? $export['po_data'][0]['order_code'] : '' }}</td>
            <td style="{{ isset($export['po_data'][1]) ? 'background-color: #ffc000' : '' }}">{{ isset($export['po_data'][1]) ? $export['po_data'][1]['order_code'] : '' }}</td>
            <td style="{{ isset($export['po_data'][2]) ? 'background-color: #ffc000' : '' }}">{{ isset($export['po_data'][2]) ? $export['po_data'][2]['order_code'] : '' }}</td>
            <td style="{{ isset($export['po_data'][3]) ? 'background-color: #ffc000' : '' }}">{{ isset($export['po_data'][3]) ? $export['po_data'][3]['order_code'] : '' }}</td>
            <td style="{{ isset($export['po_data'][4]) ? 'background-color: #ffc000' : '' }}">{{ isset($export['po_data'][4]) ? $export['po_data'][4]['order_code'] : '' }}</td> --}}
            {{-- <td colspan="2"></td> --}}
            <td colspan="3" style="font-weight: 500;{{ isset($export['shrinkageGroupData'][2]) ? 'border: 1px solid black;' : '' }}">{{ isset($export['shrinkageGroupData'][2]) ? $export['shrinkageGroupData'][2] : '' }}</td>
            <td colspan="3"></td>
        </tr>
        <tr>
            <td colspan="3"></td>
            <td><b>Group Qty:</b></td>
            <td style="font-weight: 500;">{{ isset($export['po_data'][0]) ? $export['po_data'][0]['order_qty'] . ' pcs' : '' }}</td>
            <td style="font-weight: 500;">{{ isset($export['po_data'][1]) ? $export['po_data'][1]['order_qty'] . ' pcs' : '' }}</td>
            <td style="font-weight: 500;">{{ isset($export['po_data'][2]) ? $export['po_data'][2]['order_qty'] . ' pcs' : '' }}</td>
            {{-- <td>{{ isset($export['po_data'][3]) ? $export['po_data'][3]['order_qty'] . ' pcs' : '' }}</td>
            <td>{{ isset($export['po_data'][4]) ? $export['po_data'][4]['order_qty'] . ' pcs' : '' }}</td> --}}
            <td colspan="4"></td>
            <td colspan="3" style="font-weight: 500; {{ isset($export['shrinkageGroupData'][3]) ? 'border: 1px solid black;' : '' }}">{{ isset($export['shrinkageGroupData'][3]) ? $export['shrinkageGroupData'][3] : '' }}</td>
            <td colspan="3"></td>
        </tr>
        <tr>
            <td colspan="3"></td>
            <td style="background-color: #ffff00"><b>Ex Fty Dt:</b></td>
            <td style="font-weight: 500;">{{ isset($export['po_data'][0]) ? $export['po_data'][0]['ex_fty_date'] : '' }}</td>
            <td style="font-weight: 500;">{{ isset($export['po_data'][1]) ? $export['po_data'][1]['ex_fty_date'] : '' }}</td>
            <td style="font-weight: 500;">{{ isset($export['po_data'][2]) ? $export['po_data'][2]['ex_fty_date'] : '' }}</td>
            <td colspan="4"></td>
            <td colspan="3" style="font-weight: 500; {{ isset($export['shrinkageGroupData'][4]) ? 'border: 1px solid black;' : '' }}">{{ isset($export['shrinkageGroupData'][4]) ? $export['shrinkageGroupData'][4] : '' }}</td>
            <td colspan="3"></td>
        </tr>
        <tr>
            <td><b>Buyer:</b></td>
            <td style="font-weight: 500;">{{ $export['gate']->buyer_name }}</td>
            <td style="font-weight: 500;">{{ $export['gate']->buyer_name }}</td>
            <td colspan="4"></td>
            <td colspan="2"><b>Supplier/Mill:</b></td>
            <td style="font-weight: 500; width: 80px; word-wrap: break-word;">{{ $export['gate']->supplier_name}}</td>
            <td style="font-weight: 500;">{{ $export['inspection_data']->count() }}</td>
            <td colspan="3" style="font-weight: 500; {{ isset($export['shrinkageGroupData'][5]) ? 'border: 1px solid black;' : '' }}">{{ isset($export['shrinkageGroupData'][5]) ? $export['shrinkageGroupData'][5] : '' }}</td>
            <td colspan="3"></td>
        </tr>
        <tr>
            <td><b>PC9/Style:</b></td>
            <td colspan="6" style="font-weight: 600;">
                {{-- {{ $export['imploded_stls'] }} --}}
                {{ $export['pc9_color'] }}
            </td>
            <td colspan="2"><b>Wash Detail:</b></td>
            <td><b>{{ $export['additional_info']->wash_detail ?? null }}</b></td>
            <td></td>
            <td colspan="3" style="font-weight: 500; {{ isset($export['shrinkageGroupData'][6]) ? 'border: 1px solid black;' : '' }}">{{ isset($export['shrinkageGroupData'][6]) ? $export['shrinkageGroupData'][6] : '' }}</td>
            <td colspan="3"></td>
        </tr>
        <tr>
            {{-- <td><b>Buyer:</b></td>
            <td>{{ $export['gate']->buyer_name }}</td>
            <td>{{ $export['gate']->buyer_name }}</td> --}}
            <td><b>Order</b></td>
            <td colspan="3" style="font-weight: 500;">{{ $export['orders'] }}</td>
            <td colspan="3"></td>

            <td colspan="2"><b>Fabric content:</b></td>
            <td><b>{{ $export['additional_info']->fabric_content ?? null }}</b></td>
            <td></td>
            <td colspan="3" style="font-weight: 500;{{ isset($export['shrinkageGroupData'][7]) ? 'border: 1px solid black;' : '' }}">{{ isset($export['shrinkageGroupData'][7]) ? $export['shrinkageGroupData'][7] : '' }}</td>
            <td colspan="3"></td>
        </tr>
        <tr>
            <td><b>Invoice#</b></td>
            <td colspan="4" class="text-align: left;"><b>{{ (string)$export['challan_nos'] }}</b></td>
            <td colspan="6"></td>
            <td colspan="3" style="font-weight: 500;{{ isset($export['shrinkageGroupData'][8]) ? 'border: 1px solid black;' : '' }}">{{ isset($export['shrinkageGroupData'][8]) ? $export['shrinkageGroupData'][8] : '' }}</td>
            <td colspan="3"></td>
        </tr>
        @if(count($export['shrinkageGroupData']) > 9)
        @php
            $lastSS = count($export['shrinkageGroupData']);
        @endphp
        @for ($i = 9; $i <= $lastSS; $i++)
        <tr>
            <td colspan="11"></td>
            <td colspan="3" style="font-weight: 500; {{ isset($export['shrinkageGroupData'][$i]) ? 'border: 1px solid black;' : '' }}">{{ isset($export['shrinkageGroupData'][$i]) ? $export['shrinkageGroupData'][$i] : '' }}</td>
            <td colspan="3"></td>
        </tr>
        @endfor
        @endif
        <tr>
            {{-- <td><b>Invoice#</b></td>
            <td colspan="4" class="text-align: left;">{{ (string)$export['challan_nos'] }}</td> --}}
            <td><b>Color:</b></td>
            <td colspan="3" style="font-weight: 500;">
                {{-- {{ $export['imploded_crls'] }} --}}
                {{ $export['clr_name'] }}
            </td>
            <td style="background-color: #ffd966;"><b>Season:</b></td>
            <td style="background-color: #ffd966;font-weight: 500;">{{ $export['additional_info']->season ?? null }}</td>
            <td colspan="2"></td>
            <td colspan="2"><b>Fabric Stretchability:</b></td>
            <td><b>{{ $export['additional_info']->fabric_stretchability ?? null }}</b></td>
            <td></td>
            <td style="background-color: #ffd966"><b>Fabric weight:</b></td>
            <td style="background-color: #ffd966; font-weight: 500;">{{ $export['additional_info']->fabric_weight ?? null }}</td>
            <td style="background-color: #ffd966; font-weight: 500;"><b>Fab Art:</b></td>
            <td style="background-color: #ffd966; font-weight: 500;">{{ $export['gate']->art_name }}</td>
            <td></td>
        </tr>
        
        <tr>
            <th style="text-align: center; background-color: #92cfff; border: 1px solid black; vertical-align: middle;"><b>ERP Roll No</b></th>
            <th style="text-align: center; background-color: #92cfff; border: 1px solid black; vertical-align: middle;"><b>Challan No.</b></th>
            <th style="text-align: center; background-color: #92cfff; border: 1px solid black; vertical-align: middle;"><b>Inv roll no</b></th>
            <th style="text-align: center; background-color: #92cfff; border: 1px solid black; vertical-align: middle;"><b>Order</b></th>
            <th style="text-align: center; background-color: #92cfff; border: 1px solid black; vertical-align: middle;"><b>Mtr</b></th>
            <th style="text-align: center; background-color: #92cfff; border: 1px solid black; vertical-align: middle;"><b>Yds</b></th>
            <th style="text-align: center; background-color: #92cfff; border: 1px solid black; vertical-align: middle;"><b>Lot No.</b></th>
            <th style="text-align: center; background-color: #92cfff; border: 1px solid black; vertical-align: middle;"><b>Shade</b></th>
            <th style="text-align: center; background-color: #92cfff; border: 1px solid black; vertical-align: middle;"><b>Shrinkage<br />Group</b></th>
            <th style="text-align: center; background-color: #92cfff; border: 1px solid black; vertical-align: middle;"><b>B/width</b></th>
            <th style="text-align: center; background-color: #92cfff; border: 1px solid black; vertical-align: middle;"><b>C/width</b></th>
            <th style="text-align: center; background-color: #00b0f0; border: 1px solid black; vertical-align: middle;"><b>B/Wash<br />Length</b></th>
            <th style="text-align: center; background-color: #00b0f0; border: 1px solid black; vertical-align: middle;"><b>B/Wash<br />Width</b></th>
            <th style="text-align: center; background-color: #ffff00; border: 1px solid black; vertical-align: middle;"><b>A/Wash<br />Length</b></th>
            <th style="text-align: center; background-color: #ffff00; border: 1px solid black; vertical-align: middle;"><b>A/Wash<br />Width</b></th>
            <th style="text-align: center; background-color: #92d050; border: 1px solid black; vertical-align: middle;"><b>A/W shrinkage<br />% Length</b></th>
            <th style="text-align: center; background-color: #92d050; border: 1px solid black; vertical-align: middle;"><b>A/W shrinkage<br />% Width</b></th>
            <th style="text-align: center; background-color: #92cfff; border: 1px solid black; vertical-align: middle;"><b>Remarks</b></th>
        </tr>
        @foreach ($export['inspection_data'] as $index => $row)
        <tr>
            <td style="text-align: center; border: 1px solid black; font-size: 18px; font-weight: 500;">{{ $row->roll_no ?? '' }}</td>
            <td style="text-align: center; border: 1px solid black; font-size: 18px; font-weight: 500; width: 150px;">{{ $row->challan_no ?? '' }}</td>
            <td style="text-align: center; border: 1px solid black; font-size: 18px; font-weight: 500;">{{ $row->sup_roll_no ?? '' }}</td>
            <td style="text-align: center; border: 1px solid black; font-size: 18px; font-weight: 500;">{{ $row->order_code ?? '' }}</td>
            <td style="text-align: center; border: 1px solid black; font-size: 18px; font-weight: 500;">{{ $row->inv_mtr }}</td>
            <td style="text-align: center; border: 1px solid black; font-size: 18px; font-weight: 500;">{{ $row->inv_yds }}</td>
            <td style="text-align: center; border: 1px solid black; font-size: 18px; font-weight: 500;">{{ $row->lot_no }}</td>
            <td style="text-align: center; border: 1px solid black; font-size: 18px; font-weight: 500;">{{ $row->shade }}</td>
            <td style="text-align: center; border: 1px solid black; font-size: 18px; font-weight: 500;">{{ $row->shrinkage_group }}</td>
            <td style="text-align: center; border: 1px solid black; font-size: 18px; font-weight: 500;">{{ $row->inv_width }}</td>
            <td style="text-align: center; border: 1px solid black; font-size: 18px; font-weight: 500;">{{ $row->act_width }}</td>
            @foreach ($row->wash_data as $w_i=>$wash )
            @php
            $wash=collect($wash);
            @endphp
            <td style="text-align: center; border: 1px solid black; font-size: 18px; font-weight: 500;">{{ $wash['before_wash_length'] }}</td>
            <td style="text-align: center; border: 1px solid black; font-size: 18px; font-weight: 500;">{{ $wash['before_wash_width'] }}</td>
            <td style="text-align: center; border: 1px solid black; font-size: 18px; font-weight: 500;">{{ $wash['avg_length'] }}</td>
            <td style="text-align: center; border: 1px solid black; font-size: 18px; font-weight: 500;">{{ $wash['avg_width'] }}</td>
            @endforeach
            <td style="text-align: center; border: 1px solid black; font-size: 18px; font-weight: 500;">{{ $row->avg_shrinkage_length }}</td>
            <td style="text-align: center; border: 1px solid black; font-size: 18px; font-weight: 500;">{{ $row->avg_shrinkage_width }}</td>
            <td style="text-align: center; border: 1px solid black; font-size: 18px; font-weight: 500;">{{ $row->remarks }}</td>
        </tr>
        @endforeach
    </table>
    
</body>
</html>