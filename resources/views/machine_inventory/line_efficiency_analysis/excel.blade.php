<table>
    <thead>
        <tr>
            <td colspan="11" style="text-align: center;"><b>Unit : {{ $export['unit_name'] }}</b></td>
        </tr>
        <tr>
            <td colspan="11" style="text-align: center;"><b>Date : {{ $export['start_date'] }} - {{ $export['end_date'] }}</b></td>
        </tr>
        <tr>
            <th style="text-align: center; border: solid; background: #aed3f4;"><b>Floor</b></th>
            <th style="text-align: center; border: solid; background: #aed3f4;"><b>Line</b></th>
            <th style="text-align: center; border: solid; background: #aed3f4;"><b>Date</b></th>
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
        
        
        <tr>

            <th style="text-align: center; border: solid;">{{ $line_data['hr_floor_name'] }}</th>
            <td style="text-align: center; border: solid;">{{ $line_data['hr_line_name'] }}</td>

            <td style="text-align: center; border: solid;">{{ $line_data['production_date'] }}</td>
            <td style="text-align: center; border: solid;">
                {{
                (isset($line_data['number_worker']) && $line_data['number_worker']!=0 ?$line_data['number_worker']:0) *
                (isset($line_data['hour']) && $line_data['hour']!=0 ?$line_data['hour']:0)

                }}
            </td>
            <td style="text-align: center; border: solid;">{{ $line_data['total_man_hrs'] }}</td>
            <td style="text-align: center; border: solid;">
                {{
                number_format((float)($line_data['production_smv']*$line_data['plan_target'] / 60), 2, '.', '')
                }}
            </td>
            <td style="text-align: center; border: solid;">
                {{
                number_format((float)($line_data['production_smv']*$line_data['output_qty'] / 60), 2, '.', '')
                }}
            </td>
            <td style="text-align: center; border: solid;">
                {{ isset($line_data['plan_target_efficiency']) ? $line_data['plan_target_efficiency'] . '%' : '' }}
            </td>
            <td style="text-align: center; border: solid;">{{ $line_data['efficiency_percentage'] }}%</td>
            <td style="text-align: center; border: solid;">{{ $line_data['plan_target'] }}</td>
            <td style="text-align: center; border: solid;">{{ $line_data['output_qty'] }}</td>
            <td style="text-align: center; border: solid;">{{ $line_data['remarks'] }}</td>
        </tr>
        
        @endforeach

        @endif
    </tbody>
</table>
