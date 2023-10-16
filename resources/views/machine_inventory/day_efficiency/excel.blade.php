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
            <th colspan="8" style="text-align: center; border: solid;"><b>Productivity &amp; Efficiency</b></th>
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
            <th style="text-align: center;  border: solid;"><b>CPM ($)</b></th>
            <th style="text-align: center;  border: solid;"><b>Line Cost as per CPM</b></th>
            <th style="text-align: center;  border: solid;"><b>Line Earn as per CM</b></th>
            <th style="text-align: center;  border: solid;"><b>Profit/Loss</b></th>
            <th style="text-align: center;  border: solid;"><b>Remarks</b></th>
        </tr>
    </thead>
    <tbody>
        @if ($export['value']->count()==0)
        <tr>
            <td colspan="6"></td>
            <td colspan="30"><b>No Data Found!</b></td>
        </tr>
        @endif
        @foreach ($export['value'] as $line_index => $line_data)
        @foreach ($line_data as $order_index =>$order_data)
        @foreach ($order_data as $po_index => $item)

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
            <td style="text-align: center;  border: solid;">{{ $item['total_man_power'] }}</td>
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
            <td style="text-align: center;  border: solid;">{{number_format((float)( $item['cm']/$item['production_smv']), 2, '.', '') }}</td>
            <td style="text-align: center;  border: solid;">{{number_format((float) $item['line_cost_as_per_cpm'], 2, '.', '') }}</td>
            <td style="text-align: center;  border: solid;">{{ number_format((float) ($item['out_d_p_prod_qty']*$item['cm']), 2, '.', '')}}</td>
            <td style="text-align: center;  border: solid;">{{ number_format((float) (($item['out_d_p_prod_qty'] * $item['cm']) - $item['line_cost_as_per_cpm']), 2, '.', '')  }}</td>
            <td style="text-align: center;  border: solid;">{{ $item['remarks'] }}</td>
        </tr>


        @endforeach
        @endforeach
        @endforeach

    </tbody>
</table>


@php
// dd('♡ ♥💕❤😘', $export);
@endphp