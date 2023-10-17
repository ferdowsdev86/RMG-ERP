<table>
    <thead>
        <tr>
            <td colspan="11" style="text-align: center;"><b>Unit : {{ $export['unit_name'] }}</b></td>
        </tr>
        <tr>
            <td colspan="11" style="text-align: center;"><b>Date : {{ $export['production_date'] }}</b></td>
        </tr>
        <tr>
            <th style="text-align: center; border: solid; background: #aed3f4;"><b>Floor</b></th>
            <th style="text-align: center; border: solid; background: #aed3f4;"><b>Line</b></th>
            <th style="text-align: center; border: solid; background: #aed3f4;"><b>Plan Man Hours</b></th>
            <th style="text-align: center; border: solid; background: #aed3f4;"><b>Actual Man Hours</b></th>
            <th style="text-align: center; border: solid; background: #aed3f4;"><b>Plan SAH</b></th>
            <th style="text-align: center; border: solid; background: #aed3f4;"><b>Actual SAH</b></th>
            <th style="text-align: center; border: solid; background: #aed3f4;"><b>Plan Efficiency</b></th>
            <th style="text-align: center; border: solid; background: #aed3f4;"><b>Efficiency</b></th>
            <th style="text-align: center; border: solid; background: #aed3f4;"><b>Plan Target</b></th>
            <th style="text-align: center; border: solid; background: #aed3f4;"><b>Actual Output</b></th>
            <th style="text-align: center; border: solid; background: #aed3f4;"><b>Remarks</b></th>
        </tr>

    </thead>
    <tbody>
        @if ($export['value']->count()==0)
        <tr>
            <td colspan="11" style="text-align: center; border: solid;">No Data Found!</td>
        </tr>
        @else
        @foreach ($export['value'] as $line_index => $line_data)
        @foreach ($line_data as $item_index => $item)
        @if ($item_index == 0)
        <tr>

            <th rowspan="{{ $line_data->count() }}" style="text-align: center; border: solid;">{{
                $item['hr_floor_name']}}</th>
            <td style="text-align: center; border: solid;">{{ $item['hr_line_name'] }}</td>
            <td style="text-align: center; border: solid;">
                {{
                (isset($item['number_worker']) && $item['number_worker']!=0 ?$item['number_worker']:0) *
                (isset($item['hour']) && $item['hour']!=0 ?$item['hour']:0)

                }}
            </td>
            <td style="text-align: center; border: solid;">{{ $item['total_man_hrs'] }}</td>
            <td style="text-align: center; border: solid;">
                {{
                number_format((float)($item['production_smv']*$item['plan_target'] / 60), 2, '.', '')
                }}
            </td>
            <td style="text-align: center; border: solid;">
                {{
                number_format((float)($item['production_smv']*$item['output_qty'] / 60), 2, '.', '')
                }}
            </td>
            <td style="text-align: center; border: solid;">
                {{ isset($item['plan_target_efficiency']) ? $item['plan_target_efficiency'] . '%' : '' }}
            </td>
            <td style="text-align: center; border: solid;">{{ $item['efficiency_percentage'] }}%</td>
            <td style="text-align: center; border: solid;">{{ $item['plan_target'] }}</td>
            <td style="text-align: center; border: solid;">{{ $item['output_qty'] }}</td>
            <td style="text-align: center; border: solid;">{{ $item['remarks'] }}</td>
        </tr>
        @else
        <tr>
            <td style="text-align: center; border: solid;">{{ $item['hr_line_name'] }}</td>
            <td style="text-align: center; border: solid;">
                {{
                (isset($item['number_worker']) && $item['number_worker']!=0 ?$item['number_worker']:0) *
                (isset($item['hour']) && $item['hour']!=0 ?$item['hour']:0)

                }}
            </td>
            <td style="text-align: center; border: solid;">{{ $item['total_man_hrs'] }}</td>
            <td style="text-align: center; border: solid;">
                {{
                number_format((float)($item['production_smv']*$item['plan_target'] / 60), 2, '.', '')
                }}
            </td>
            <td style="text-align: center; border: solid;">
                {{
                number_format((float)($item['production_smv']*$item['output_qty'] / 60), 2, '.', '')
                }}
            </td>
            <td style="text-align: center; border: solid;">
                {{ isset($item['plan_target_efficiency']) ? $item['plan_target_efficiency'] . '%' : '' }}
            </td>
            <td style="text-align: center; border: solid;">{{ $item['efficiency_percentage'] }}%</td>
            <td style="text-align: center; border: solid;">{{ $item['plan_target'] }}</td>
            <td style="text-align: center; border: solid;">{{ $item['output_qty'] }}</td>
            <td style="text-align: center; border: solid;">{{ $item['remarks'] }}</td>
        </tr>
        @endif


        @endforeach
        @php
        $plan_man_hours = 0;
        $plan_sah = 0;
        $actual_sah = 0;

        foreach ($line_data as $key => $value) {
        $plan_man_hours +=(isset($value['number_worker']) && $value['number_worker']!=0 ?$value['number_worker']:0) *
        (isset($value['hour']) && $value['hour']!=0 ?$value['hour']:0);
        $plan_sah += (float)($value['production_smv']*$value['plan_target'] / 60);
        $actual_sah += (float)($value['production_smv']*$value['output_qty'] / 60);

        }
        @endphp
        <tr>
            <th style="text-align: center; border: solid; background: #aed3f4;" colspan="2">Total/Avg</th>
            <td style="text-align: center; border: solid; background: #aed3f4;">
                {{ $plan_man_hours }}
            </td>
            <td style="text-align: center; border: solid; background: #aed3f4;">{{ $line_data->sum('total_man_hrs') }} </td>
            <td style="text-align: center; border: solid; background: #aed3f4;">
                {{ number_format((float)$plan_sah, 2, '.', '') }}
            </td>
            <td style="text-align: center; border: solid; background: #aed3f4;">
                {{ number_format((float)$actual_sah, 2, '.', '') }}
            </td>
            <td style="text-align: center; border: solid; background: #aed3f4;">
                {{ number_format((float)($plan_sah!=0? $plan_man_hours/$plan_sah:0), 2, '.', '') }}%
            </td>
            <td style="text-align: center; border: solid; background: #aed3f4;">
                {{ number_format((float)($actual_sah!=0? $line_data->sum('total_man_hrs') /$actual_sah:0), 2, '.', '') }}%
            </td>
            <td style="text-align: center; border: solid; background: #aed3f4;">{{ $line_data->sum('plan_target') }} </td>
            <td style="text-align: center; border: solid; background: #aed3f4;">{{ $line_data->sum('output_qty') }} </td>
            <td style="text-align: center; border: solid; background: #aed3f4;"></td>
        </tr>
        @endforeach
        @php
        $plan_man_hours = 0;
        $actual_man_hours = 0;
        $plan_sah = 0;
        $actual_sah = 0;
        $plan_target = 0;
        $actual_output = 0;
        foreach ($export['value'] as $l_index => $l_data){
        $actual_man_hours += $l_data->sum('total_man_hrs');
        $plan_target += $l_data->sum('plan_target');
        $actual_output += $l_data->sum('output_qty');
        foreach ($l_data as $key => $value) {
        $plan_man_hours +=(isset($value['number_worker']) && $value['number_worker']!=0 ?$value['number_worker']:0) *
        (isset($value['hour']) && $value['hour']!=0 ?$value['hour']:0);
        $plan_sah += (float)($value['production_smv']*$value['plan_target'] / 60);
        $actual_sah += (float)($value['production_smv']*$value['output_qty'] / 60);
        }
        }
        @endphp
        <tr>
            <th style="text-align: center; border: solid; background: #aed3f4;" colspan="2">{{ $export['unit_name'] }}
                Total/Avg</th>
            <td style="text-align: center; border: solid; background: #aed3f4;">{{ $plan_man_hours }}</td>
            <td style="text-align: center; border: solid; background: #aed3f4;">{{ $actual_man_hours }}</td>
            <td style="text-align: center; border: solid; background: #aed3f4;">
                {{ number_format((float)$plan_sah, 2, '.', '') }}
            </td>
            <td style="text-align: center; border: solid; background: #aed3f4;">
                {{ number_format((float)$actual_sah, 2, '.', '') }}
            </td>
            <td style="text-align: center; border: solid; background: #aed3f4;">
                {{ number_format((float)($plan_sah!=0? $plan_man_hours/$plan_sah:0), 2, '.', '') }}%
            </td>
            <td style="text-align: center; border: solid; background: #aed3f4;">
                {{ number_format((float)($actual_sah!=0? $actual_man_hours/$actual_sah:0), 2, '.', '') }}%
            </td>
            <td style="text-align: center; border: solid; background: #aed3f4;">{{ $plan_target }}</td>
            <td style="text-align: center; border: solid; background: #aed3f4;">{{ $actual_output }}</td>
            <td style="text-align: center; border: solid; background: #aed3f4;"></td>
        </tr>

        @endif
    </tbody>
</table>


@php
// dd('♡ ♥💕❤😘', $export);
@endphp