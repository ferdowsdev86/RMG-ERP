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
            <td colspan="16"></td>
        </tr>
        <tr>
            <td colspan="3"><b>SHRINKAGE TEST &amp; SHADE BAND REPORT.</b></td>
            <td></td>
            <td>{{ isset($export['po_data'][0]) ? $export['po_data'][0]['clr_name'] : '' }}</td>
            <td>{{ isset($export['po_data'][1]) ? $export['po_data'][1]['clr_name'] : '' }}</td>
            <td>{{ isset($export['po_data'][2]) ? $export['po_data'][2]['clr_name'] : '' }}</td>
            <td>{{ isset($export['po_data'][3]) ? $export['po_data'][3]['clr_name'] : '' }}</td>
            <td>{{ isset($export['po_data'][4]) ? $export['po_data'][4]['clr_name'] : '' }}</td>
            <td colspan="2"></td>
            <td colspan="3">{{ isset($export['shrinkageGroupData'][0]) ? $export['shrinkageGroupData'][0] : '' }}</td>
            <td></td>
            <td><b>Package:</b></td>
            <td>{{ $export['gate'][0]['package'] }}&nbsp;{{ $export['gate']->pkg_uom_name }}</td>
            <td colspan="2"></td>
        </tr>
        <tr>
            <td><b>Date:</b></td>
            <td>{{ $export['gate']->current_date }}</td>
            <td></td>
            <td><b>Gmt Qty:</b></td>
            <td>{{ isset($export['po_data'][0]) ? $export['po_data'][0]['clr_qty'] . ' pcs' : '' }}</td>
            <td>{{ isset($export['po_data'][1]) ? $export['po_data'][1]['clr_qty'] . ' pcs' : '' }}</td>
            <td>{{ isset($export['po_data'][2]) ? $export['po_data'][2]['clr_qty'] . ' pcs' : '' }}</td>
            <td>{{ isset($export['po_data'][3]) ? $export['po_data'][3]['clr_qty'] . ' pcs' : '' }}</td>
            <td>{{ isset($export['po_data'][4]) ? $export['po_data'][4]['clr_qty'] . ' pcs' : '' }}</td>
            <td colspan="2"></td>
            <td colspan="3">{{ isset($export['shrinkageGroupData'][1]) ? $export['shrinkageGroupData'][1] : '' }}</td>
            <td></td>
            <td><b>Fabric Qty.:</b></td>
            <td>10181 Yds</td>
            <td colspan="2"></td>
        </tr>
        <tr>
            <td colspan="4"></td>
            <td>{{ isset($export['po_data'][0]) ? $export['po_data'][0]['order_code'] : '' }}</td>
            <td>{{ isset($export['po_data'][1]) ? $export['po_data'][1]['order_code'] : '' }}</td>
            <td>{{ isset($export['po_data'][2]) ? $export['po_data'][2]['order_code'] : '' }}</td>
            <td>{{ isset($export['po_data'][3]) ? $export['po_data'][3]['order_code'] : '' }}</td>
            <td>{{ isset($export['po_data'][4]) ? $export['po_data'][4]['order_code'] : '' }}</td>
            <td colspan="2"></td>
            <td colspan="3">{{ isset($export['shrinkageGroupData'][2]) ? $export['shrinkageGroupData'][2] : '' }}</td>
            <td colspan="5"></td>
        </tr>
        <tr>
            <td colspan="11"></td>
            <td colspan="3">{{ isset($export['shrinkageGroupData'][3]) ? $export['shrinkageGroupData'][3] : '' }}</td>
            <td colspan="2"></td>
            <td colspan="2"></td>
            <td></td>
        </tr>
        <tr>
            <td colspan="11"></td>
            <td colspan="3">{{ isset($export['shrinkageGroupData'][4]) ? $export['shrinkageGroupData'][4] : '' }}</td>
            <td colspan="5"></td>
        </tr>
        <tr>
            <td colspan="3"></td>
            <td><b>Group Qty:</b></td>
            <td>{{ isset($export['po_data'][0]) ? $export['po_data'][0]['order_qty'] . ' pcs' : '' }}</td>
            <td>{{ isset($export['po_data'][1]) ? $export['po_data'][1]['order_qty'] . ' pcs' : '' }}</td>
            <td>{{ isset($export['po_data'][2]) ? $export['po_data'][2]['order_qty'] . ' pcs' : '' }}</td>
            <td>{{ isset($export['po_data'][3]) ? $export['po_data'][3]['order_qty'] . ' pcs' : '' }}</td>
            <td>{{ isset($export['po_data'][4]) ? $export['po_data'][4]['order_qty'] . ' pcs' : '' }}</td>
            <td colspan="2"></td>
            <td colspan="3">{{ isset($export['shrinkageGroupData'][5]) ? $export['shrinkageGroupData'][5] : '' }}</td>
            <td colspan="2"></td>
            <td colspan="2"></td>
            <td></td>
        </tr>
        <tr>
            <td colspan="3"></td>
            <td><b>Ex Fty Dt:</b></td>
            <td>{{ isset($export['po_data'][0]) ? $export['po_data'][0]['ex_fty_date'] : '' }}</td>
            <td>{{ isset($export['po_data'][0]) ? $export['po_data'][0]['ex_fty_date'] : '' }}</td>
            <td>{{ isset($export['po_data'][0]) ? $export['po_data'][0]['ex_fty_date'] : '' }}</td>
            <td>{{ isset($export['po_data'][0]) ? $export['po_data'][0]['ex_fty_date'] : '' }}</td>
            <td>{{ isset($export['po_data'][0]) ? $export['po_data'][0]['ex_fty_date'] : '' }}</td>
            <td colspan="2"></td>
            <td colspan="3">{{ isset($export['shrinkageGroupData'][6]) ? $export['shrinkageGroupData'][6] : '' }}</td>
            <td colspan="5"></td>
        </tr>
        <tr>
            <td><b>Buyer:</b></td>
            <td>{{ $export['gate']->buyer_name }}</td>
            <td>{{ $export['gate']->buyer_name }}</td>
            <td colspan="4"></td>
            <td colspan="2"><b>Supplier/Mill:</b></td>
            <td>{{ $export['gate']->supplier_name}}</td>
            <td>{{ $export['inspection_data']->count() }}</td>
            <td colspan="3">{{ isset($export['shrinkageGroupData'][7]) ? $export['shrinkageGroupData'][7] : '' }}</td>
            <td colspan="5"></td>
        </tr>
        <tr>
            <td><b>PC9/Style:</b></td>
            <td colspan="6">{{ $export['imploded_stls'] }}</td>
            <td colspan="2"><b>Wash Detail:</b></td>
            <td>--</td>
            <td></td>
            <td colspan="3">{{ isset($export['shrinkageGroupData'][8]) ? $export['shrinkageGroupData'][8] : '' }}</td>
            <td colspan="5"></td>
        </tr>
        <tr>
            <td><b>Invoice#</b></td>
            <td colspan="4">{{ $export['gate'][0]['challan_no'] }}</td>
            <td colspan="2"></td>
            <td colspan="2"><b>Fabric content:</b></td>
            <td>--</td>
            <td></td>
            <td colspan="3">{{ isset($export['shrinkageGroupData'][9]) ? $export['shrinkageGroupData'][9] : '' }}</td>
            <td colspan="5"></td>
        </tr>
        @if(count($export['shrinkageGroupData']) > 10)
        @php
            $lastSS = count($export['shrinkageGroupData']);
        @endphp
        @for ($i = 10; $i <= $lastSS; $i++)
        <tr>
            <td colspan="11"></td>
            <td colspan="3">{{ isset($export['shrinkageGroupData'][$i]) ? $export['shrinkageGroupData'][$i] : '' }}</td>
            <td colspan="5"></td>
        </tr>
        @endfor
        @endif
        <tr>
            <td><b>Color:</b></td>
            <td colspan="3">{{ $export['imploded_crls'] }}</td>
            <td></td>
            <td><b>Season:</b></td>
            <td>{{ $export['additional_info']->season??null }}</td>
            <td colspan="2"></td>
            <td colspan="2"><b>Fabric Stretchability:</b></td>
            <td>{{ $export['additional_info']->fabric_stretchability??null }}</td>
            <td></td>
            <td><b>Fabric weight:</b></td>
            <td colspan="2">{{ $export['additional_info']->fabric_weight??null }}</td>
            <td></td>
            <td><b>Fab Art:</b></td>
            <td>{{ $export['gate']->art_name }}</td>
        </tr>
        <tr>
            <th><b>ERP &amp; Factory Roll No</b></th>
            <th><b>Challan No.</b></th>
            <th><b>Invoice roll no</b></th>
            <th><b>Order</b></th>
            <th><b>Mtr</b></th>
            <th><b>Yds</b></th>
            <th><b>Lot No.</b></th>
            <th><b>Shade</b></th>
            <th><b>Shrinkage Group</b></th>
            <th><b>B/width</b></th>
            <th><b>C/width</b></th>
            <th><b>B/Wash Length</b></th>
            <th><b>B/Wash Width</b></th>
            <th><b>A/Wash Length</b></th>
            <th><b>A/Wash Width</b></th>
            <th><b>A/W shrinkage % Length</b></th>
            <th><b>A/W shrinkage % Width</b></th>
            <th><b>Remarks</b></th>
            <th></th>
        </tr>
        @foreach ($export['inspection_data'] as $index => $row)
        <tr>
            <td>{{ $row->roll_no ?? '' }}</td>
            <td>{{ $row->challan_no ?? '' }}</td>
            <td>{{ $row->sup_roll_no ?? '' }}</td>
            <td>{{ $row->order_code ?? '' }}</td>
            <td></td>
            <td>{{ $row->inv_yds }}</td>
            <td>{{ $row->lot_no }}</td>
            <td>{{ $row->shade }}</td>
            <td>{{ $row->shrinkage_group }}</td>
            <td>{{ $row->inv_width }}</td>
            <td>{{ $row->act_width }}</td>
            @foreach ($row->wash_data as $w_i=>$wash )
            @php
            $wash=collect($wash);
            @endphp
            <td>{{ $wash['before_wash_length'] }}</td>
            <td>{{ $wash['before_wash_width'] }}</td>
            <td>{{ $wash['avg_length'] }}</td>
            <td>{{ $wash['avg_width'] }}</td>
            @endforeach
            <td>{{ $row->avg_shrinkage_length }}</td>
            <td>{{ $row->avg_shrinkage_width }}</td>
            <td>{{ $row->remarks }}</td>
            <td></td>
        </tr>
        @endforeach
    </table>
    
</body>
</html>