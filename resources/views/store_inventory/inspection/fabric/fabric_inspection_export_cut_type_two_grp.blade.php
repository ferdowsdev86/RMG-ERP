@php
$shrinkage_group_data = $export['inspection_data']->groupBy('shrinkage_group');
@endphp

<table>
    <thead>
        <tr>
            <td rowspan="2" style="border: solid; text-align:center;"><b>Group No</b></td>
            <td colspan="2" style="border: solid; text-align:center;"><b>Lengthwise</b></td>
            <td colspan="2" style="border: solid; text-align:center;"><b>Widthwise</b></td>
            <td></td>
            <td></td>
        </tr>
        <tr>
            <td style="border: solid; text-align:center;"><b>Max</b></td>
            <td style="border: solid; text-align:center;"><b>Min</b></td>
            <td style="border: solid; text-align:center;"><b>Max</b></td>
            <td style="border: solid; text-align:center;"><b>Min</b></td>
            <td></td>
            <td></td>
            <td style="border: solid; text-align:center;"><b>Shrinkage</b></td>
            <td style="border: solid; text-align:center;"><b>No. of Rolls</b></td>
            <td style="border: solid; text-align:center;"><b>Total Qty (Yds)</b></td>
        </tr>
        @foreach ($shrinkage_group_data as $s_key => $s_data)
        <tr>
            <td style="border: solid; text-align:center;"><b>{{ $s_key }}</b></td>
            <td style="border: solid; text-align:center;"><b>{{ $s_data->min('avg_shrinkage_length') }}</b></td>
            <td style="border: solid; text-align:center;"><b>{{ $s_data->max('avg_shrinkage_length') }}</b></td>
            <td style="border: solid; text-align:center;"><b>{{ $s_data->min('avg_shrinkage_width') }}</b></td>
            <td style="border: solid; text-align:center;"><b>{{ $s_data->max('avg_shrinkage_width') }}</b></td>
            <td></td>
            <td></td>
            <td style="border: solid; text-align:center;"><b>{{ $s_key }}</b></td>
            <td style="border: solid; text-align:center;"><b>{{ $s_data->count() }}</b></td>
            <td style="border: solid; text-align:center;"><b>{{ $s_data->sum('inv_yds') }}</b></td>
        </tr>
        @endforeach
        <tr>
            <td></td>
            <td></td>
            <td></td>
            <td></td>
            <td></td>
            <td></td>
            <td></td>
            <td style="border: solid; text-align:center;"><b>Grand Total</b></td>
            <td style="border: solid; text-align:center;"><b>{{ $export['inspection_data']->count() }}</b></td>
            <td style="border: solid; text-align:center;"><b>{{ $export['inspection_data']->sum('inv_yds') }}</b></td>
        </tr>

    </thead>
    <tbody>

    </tbody>
</table>
@php
// dd('🤪', $shrinkage_group_data);
@endphp