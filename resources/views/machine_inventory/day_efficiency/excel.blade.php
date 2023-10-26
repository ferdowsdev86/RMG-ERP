@php
    $data = $export['value'];
@endphp
@foreach ($data as $line_index => $line_data)
@php
    $total_qty = collect($line_data)->flatten(1)->sum('out_d_p_prod_qty');
    // $total_child = collect($line_data)->flatten(1)->count();
    $avg_effeciency = 0;
@endphp
@foreach ($line_data as $order_index =>$order_data)
@foreach ($order_data as $po_index => $item)
@php
    $sah = number_format((($item['out_d_p_prod_qty'] ?? 0) * ($item['stl_smv'] ?? 0)) / 60,2,'.','');                          
    $avg_hour_per_pc = $total_qty > 0 ? ($item['total_man_hrs'] ?? 0) / $total_qty : 0;
    $each_item_total_hours = $avg_hour_per_pc * ($item['out_d_p_prod_qty'] ?? 0);
    $item['efficiency_percentage'] = $each_item_total_hours > 0 ? (($sah / $each_item_total_hours) * 100) : 0;
    // dd($item['out_d_p_prod_qty'],$item['stl_smv'],$sah,$avg_hour_per_pc,$each_item_total_hours,$item['efficiency_percentage']);
@endphp
@endforeach
@endforeach
@endforeach

<table>
    <thead>
        <tr>
            <td colspan="6"></td>
            <td colspan="30"><b>Unit : {{ $export['unit_name'] }}</b></td>
        </tr>
        <tr>
            <td colspan="6"></td>
            <td colspan="30"><b>Date : {{ $export['production_date'] }}</b></td>
        </tr>
        <tr>
            <th colspan="8" style="text-align: center; border: solid;"><b>Order Details</b></th>
            <th colspan="2" style="text-align: center; border: solid;"><b>SMV</b></th>
            <th colspan="7" style="text-align: center; border: solid;"><b>Plan</b></th>
            <th colspan="6" style="text-align: center; border: solid;"><b>Total Worker Present</b></th>
            <th colspan="9" style="text-align: center; border: solid;"><b>Productivity &amp; Efficiency</b></th>
            <th colspan="5" style="text-align: center; border: solid;"><b>Profit Margin</b></th>
        </tr>
        <tr>
            <th style="text-align: center;  border: solid;"><b>Floor</b></th>
            <th style="text-align: center;  border: solid;"><b>Sewing Line No</b></th>
            <th style="text-align: center;  border: solid;"><b>Buyer</b></th>
            <th style="text-align: center;  border: solid;"><b>Order No/Style</b></th>
            <th style="text-align: center;  border: solid;"><b>Product Category</b></th>
            <th style="text-align: center;  border: solid;"><b>MBM Order No.</b></th>
            <th style="text-align: center;  border: solid;"><b>PO NO</b></th>
            <th style="text-align: center;  border: solid;"><b>Color</b></th>
            <th style="text-align: center;  border: solid;"><b>Sewing SMV</b></th>
            <th style="text-align: center;  border: solid;"><b>Costing SMV</b></th>
            <th style="text-align: center;  border: solid;"><b>Plan MP</b></th>
            <th style="text-align: center;  border: solid;"><b>Plan Target</b></th>
            <th style="text-align: center;  border: solid;"><b>Plan WH</b></th>
            <th style="text-align: center;  border: solid;"><b>Plan Man Hour</b></th>
            <th style="text-align: center;  border: solid;"><b>Plan SAH</b></th>
            <th style="text-align: center;  border: solid;"><b>Plan Target Effi %</b></th>
            <th style="text-align: center;  border: solid;"><b>Product CM ($)</b></th>
            <th style="text-align: center;  border: solid;"><b>MO</b></th>
            <th style="text-align: center;  border: solid;"><b>HP</b></th>
            <th style="text-align: center;  border: solid;"><b>IM</b></th>
            <th style="text-align: center;  border: solid;"><b>Total Manpower</b></th>
            <th style="text-align: center;  border: solid;"><b>Plan Vs Present MP</b></th>
            <th style="text-align: center;  border: solid;"><b>Day Working Hour</b></th>
            <th style="text-align: center;  border: solid;"><b>Input Qty (Pcs)</b></th>
            <th style="text-align: center;  border: solid;"><b>Total Output Qty (Pcs)</b></th>
            <th style="text-align: center;  border: solid;"><b>WIP</b></th>
            <th style="text-align: center;  border: solid;"><b>Sewing Start Date</b></th>
            <th style="text-align: center;  border: solid;"><b>Running Days</b></th>
            <th style="text-align: center;  border: solid;"><b>Day Man Hour</b></th>
            <th style="text-align: center;  border: solid;"><b>Day SAH</b></th>
            <th style="text-align: center;  border: solid;"><b>Efficiency %</b></th>
            <th style="text-align: center;  border: solid;"><b>Avg. Efficiency %</b></th>
            <th style="text-align: center;  border: solid;"><b>CPM ($)</b></th>
            <th style="text-align: center;  border: solid;"><b>Line Cost as per CPM</b></th>
            <th style="text-align: center;  border: solid;"><b>Line Earn as per CM</b></th>
            <th style="text-align: center;  border: solid;"><b>Profit/Loss</b></th>
            <th style="text-align: center;  border: solid;"><b>Remarks</b></th>
        </tr>
    </thead>
    <tbody>
        @if ($data->count()==0)
        <tr>
            <td colspan="6"></td>
            <td colspan="30"><b>No Data Found!</b></td>
        </tr>
        @endif
        @foreach ($data as $line_index => $line_data)
        @php
            $avg_effeciency = collect($line_data)->flatten(1)->avg('efficiency_percentage');
            // dd($avg_effeciency);
            // $total_qty = collect($line_data)->flatten(1)->sum('out_d_p_prod_qty');
            $total_child = collect($line_data)->flatten(1)->count();
            // $avg_effeciency = 0;
        @endphp
        @foreach ($line_data as $order_index =>$order_data)
        @foreach ($order_data as $po_index => $item)
        @php
            // $sah = ($item['out_d_p_prod_qty'] ?? 0) * number_format(($item['stl_smv'] ?? 0) / 60,2,'.','');                          
            // $avg_hour_per_pc = $total_qty > 0 ? ($item['total_man_hrs'] ?? 0) / $total_qty : 0;
            // $each_item_total_hours = $avg_hour_per_pc * ($item['out_d_p_prod_qty'] ?? 0);
            // $item['efficiency_percentage'] = $each_item_total_hours > 0 ? number_format(($sah / $each_item_total_hours) * 100,2,'.','') : 0;
            // $avg_effeciency += $item['efficiency_percentage'];
        @endphp
        @if($order_index == 0 && $po_index == 0)
        <tr>
            <td style="text-align: center;  border: solid;">{{ $item['hr_floor_name'] }}</td>
            <td style="text-align: center;  border: solid;">{{ $item['hr_line_name'] }}</td>
            <td style="text-align: center;  border: solid;">{{ $item['buyer'] }}</td>
            <td style="text-align: center;  border: solid;">{{ $item['stl_no'] }}</td>
            <td style="text-align: center;  border: solid;">{{ $item['prd_type_name'] }}</td>
            <td style="text-align: center;  border: solid;">{{ $item['order_code'] }}</td>
            <td style="text-align: center;  border: solid;">{{ $item['po_no'] }}</td>
            <td style="text-align: center;  border: solid;">{{ $item['color_name'] }}</td>
            <td style="text-align: center;  border: solid;">{{ $item['stl_smv'] }}</td>
            <td style="text-align: center;  border: solid;">{{ $item['production_smv'] }}</td>
            <td style="text-align: center;  border: solid;">{{ $item['number_worker'] }}</td>
            <td style="text-align: center;  border: solid;">{{ $item['plan_target'] }}</td>
            <td style="text-align: center;  border: solid;">{{ $item['hour'] }}</td>
            <td style="text-align: center;  border: solid;">{{ $item['number_worker']*$item['hour'] }}</td>
            <td style="text-align: center;  border: solid;">{{ number_format((float)(($item['stl_smv'] *
                $item['plan_target']) / 60), 2, '.', '') }}</td>
            <td style="text-align: center;  border: solid;">{{
                isset($item['plan_target_efficiency'])&&$item['plan_target_efficiency']!='' ?
                $item['plan_target_efficiency'] . '%' : '' }} </td>
            <td style="text-align: center;  border: solid;">${{number_format((float)$item['cm'], 2, '.', '')  }}</td>
            <td style="text-align: center;  border: solid;">{{ $item['mo'] }}</td>
            <td style="text-align: center;  border: solid;">{{ $item['helper'] }}</td>
            <td style="text-align: center;  border: solid;">{{ $item['iron_man'] }}</td>
            <td style="text-align: center;  border: solid;" rowspan="{{$total_child}}">{{ $item['total_man_power'] }}</td>
            <td style="text-align: center;  border: solid;">{{$item['number_worker'] - $item['total_man_power']}}</td>
            <td style="text-align: center;  border: solid;">{{ $item['day_working_hour'] }}</td>
            <td style="text-align: center;  border: solid;">{{ $item['in_d_p_prod_qty'] }}</td>
            <td style="text-align: center;  border: solid;">{{ $item['out_d_p_prod_qty'] }}</td>
            <td style="text-align: center;  border: solid;">{{ $item['in_d_p_prod_qty'] - $item['out_d_p_prod_qty'] }}
            </td>
            <td style="text-align: center;  border: solid;">{{ $item['sewing_start_date'] }}</td>
            <td style="text-align: center;  border: solid;">{{ $item['running_days'] }}</td>
            <td style="text-align: center;  border: solid;">{{ $item['total_man_hrs'] }}</td>
            <td style="text-align: center;  border: solid;">{{ number_format((float)($item['out_d_p_prod_qty']*$item['stl_smv'] / 60), 2, '.', '')  }}</td>
            <td style="text-align: center;  border: solid;">{{number_format((float)$item['efficiency_percentage'], 2, '.', '')  }}%</td>
            <td style="text-align: center;  border: solid;" rowspan="{{$total_child}}">{{ number_format($avg_effeciency, 2, '.', '') ?? 0  }}%</td>
            <td style="text-align: center;  border: solid;">{{number_format((float)( $item['cm']/$item['production_smv']), 2, '.', '') }}</td>
            <td style="text-align: center;  border: solid;">{{number_format((float) $item['line_cost_as_per_cpm'], 2, '.', '') }}</td>
            <td style="text-align: center;  border: solid;">{{ number_format((float) ($item['out_d_p_prod_qty']*$item['cm']), 2, '.', '')}}</td>
            <td style="text-align: center;  border: solid;">{{ number_format((float) (($item['out_d_p_prod_qty'] * $item['cm']) - $item['line_cost_as_per_cpm']), 2, '.', '')  }}</td>
            <td style="text-align: center;  border: solid;">{{ $item['remarks'] }}</td>
        </tr>
        @else
        <tr>
            <td style="text-align: center;  border: solid;">{{ $item['hr_floor_name'] }}</td>
            <td style="text-align: center;  border: solid;">{{ $item['hr_line_name'] }}</td>
            <td style="text-align: center;  border: solid;">{{ $item['buyer'] }}</td>
            <td style="text-align: center;  border: solid;">{{ $item['stl_no'] }}</td>
            <td style="text-align: center;  border: solid;">{{ $item['prd_type_name'] }}</td>
            <td style="text-align: center;  border: solid;">{{ $item['order_code'] }}</td>
            <td style="text-align: center;  border: solid;">{{ $item['po_no'] }}</td>
            <td style="text-align: center;  border: solid;">{{ $item['color_name'] }}</td>
            <td style="text-align: center;  border: solid;">{{ $item['stl_smv'] }}</td>
            <td style="text-align: center;  border: solid;">{{ $item['production_smv'] }}</td>
            <td style="text-align: center;  border: solid;">{{ $item['number_worker'] }}</td>
            <td style="text-align: center;  border: solid;">{{ $item['plan_target'] }}</td>
            <td style="text-align: center;  border: solid;">{{ $item['hour'] }}</td>
            <td style="text-align: center;  border: solid;">{{ $item['number_worker']*$item['hour'] }}</td>
            <td style="text-align: center;  border: solid;">{{ number_format((float)(($item['stl_smv'] *
                $item['plan_target']) / 60), 2, '.', '') }}</td>
            <td style="text-align: center;  border: solid;">{{
                isset($item['plan_target_efficiency'])&&$item['plan_target_efficiency']!='' ?
                $item['plan_target_efficiency'] . '%' : '' }} </td>
            <td style="text-align: center;  border: solid;">${{number_format((float)$item['cm'], 2, '.', '')  }}</td>
            <td style="text-align: center;  border: solid;">{{ $item['mo'] }}</td>
            <td style="text-align: center;  border: solid;">{{ $item['helper'] }}</td>
            <td style="text-align: center;  border: solid;">{{ $item['iron_man'] }}</td>
            {{-- <td style="text-align: center;  border: solid;" rowspan="{{$total_child}}">{{ $item['total_man_power'] }}</td> --}}
            <td style="text-align: center;  border: solid;">{{$item['number_worker'] - $item['total_man_power']}}</td>
            <td style="text-align: center;  border: solid;">{{ $item['day_working_hour'] }}</td>
            <td style="text-align: center;  border: solid;">{{ $item['in_d_p_prod_qty'] }}</td>
            <td style="text-align: center;  border: solid;">{{ $item['out_d_p_prod_qty'] }}</td>
            <td style="text-align: center;  border: solid;">{{ $item['in_d_p_prod_qty'] - $item['out_d_p_prod_qty'] }}
            </td>
            <td style="text-align: center;  border: solid;">{{ $item['sewing_start_date'] }}</td>
            <td style="text-align: center;  border: solid;">{{ $item['running_days'] }}</td>
            <td style="text-align: center;  border: solid;">{{ $item['total_man_hrs'] }}</td>
            <td style="text-align: center;  border: solid;">{{ number_format((float)($item['out_d_p_prod_qty']*$item['stl_smv'] / 60), 2, '.', '')  }}</td>
            <td style="text-align: center;  border: solid;">{{number_format((float)$item['efficiency_percentage'], 2, '.', '')  }}%</td>
            {{-- <td style="text-align: center;  border: solid;" rowspan="{{$total_child}}">{{ $total_child > 0 ? number_format((float)$avg_effeciency/$total_child, 2, '.', '') : 0  }}%</td> --}}
            <td style="text-align: center;  border: solid;">{{number_format((float)( $item['cm']/$item['production_smv']), 2, '.', '') }}</td>
            <td style="text-align: center;  border: solid;">{{number_format((float) $item['line_cost_as_per_cpm'], 2, '.', '') }}</td>
            <td style="text-align: center;  border: solid;">{{ number_format((float) ($item['out_d_p_prod_qty']*$item['cm']), 2, '.', '')}}</td>
            <td style="text-align: center;  border: solid;">{{ number_format((float) (($item['out_d_p_prod_qty'] * $item['cm']) - $item['line_cost_as_per_cpm']), 2, '.', '')  }}</td>
            <td style="text-align: center;  border: solid;">{{ $item['remarks'] }}</td>
        </tr>
        @endif

        @endforeach
        @endforeach
        @php
            dd($avg_effeciency);
        @endphp
        @endforeach

    </tbody>
</table>
