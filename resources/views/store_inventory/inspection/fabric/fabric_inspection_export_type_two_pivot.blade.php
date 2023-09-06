@php
// $no_of_wash = $export['inspection_data'][0]->wash_data->count();
@endphp

<table>
    <thead>

        <tr>
            <th style="border:solid;background: #92CFFF;">
                <b>Shrinkage Group</b>
            </th>
            <th style="border:solid;background: #92CFFF;">
                <b>Shade</b>
            </th>
            <th style="border:solid;background: #92CFFF;">
                <b>C/width</b>
            </th>
            <th style="border:solid;background: #92CFFF;">
                <b>Count of roll</b>
            </th>
            <th style="border:solid;background: #92CFFF;">
                <b>Sum of Yds</b>
            </th>
        </tr>

    </thead>
    <tbody>
        @php
        $grand_count_total = 0;
        $grand_inv_yds_total = 0;
        @endphp
        @foreach ($export['pivot_data'] as $index => $shrinkage_group)
        @php
        $i =0;
        $shinkage_count_total = 0;
        $shinkage_inv_yds_total = 0;
        @endphp
        @foreach ($shrinkage_group as $shade_k => $shade)
        @php
        $j =0;
        $cut_count_total = 0;
        $cut_inv_yds_total = 0;
        @endphp
        @foreach ($shade as $cut_k => $cut)
        @php
        $cut_count_total += $cut->count();
        $cut_inv_yds_total +=$cut->sum('inv_yds');
        @endphp
        <tr>
            <td style="border:solid;">
                <b>{{ $i==0&&$j==0?$index : '' }}</b>
            </td>
            <td style="border:solid;">
                <b>{{ $j==0?$shade_k : '' }}</b>
            </td>
            <td style="border:solid;">
                <b>{{ $cut_k??'' }}</b>
            </td>
            <td style="border:solid;">
                <b> {{$cut->count()}} </b>
            </td>
            <td style="border:solid;">
                <b>{{ $cut->sum('inv_yds') }} </b>
            </td>
        </tr>
        @php
        $j++;
        @endphp
        @endforeach

        @php
        $i++;
        @endphp
        <tr>
            <td style="border:solid;">
                <b></b>
            </td>
            <td style="border:solid;background:#FFECAF;">
                <b>{{ $shade_k. ' Total' }}</b>
            </td>
            <td style="border:solid;background:#FFECAF;">
                <b></b>
            </td>
            <td style="border:solid;background:#FFECAF;">
                <b>{{ $cut_count_total }}</b>
            </td>
            <td style="border:solid;background:#FFECAF;">
                <b>{{ $cut_inv_yds_total }}</b>
            </td>
        </tr>
        @php
        $shinkage_count_total += $cut_count_total;
        $shinkage_inv_yds_total += $cut_inv_yds_total;
        @endphp
        @endforeach
        <tr>
            <td style="border:solid;background:#FFB07F;">
                <b>{{ $index.' Total' ?? '' }}</b>
            </td>
            <td style="border:solid;background:#FFB07F;">
                <b></b>
            </td>
            <td style="border:solid;background:#FFB07F;">
                <b></b>
            </td>
            <td style="border:solid;background:#FFB07F;">
                <b>{{ $shinkage_count_total }}</b>
            </td>
            <td style="border:solid;background:#FFB07F;">
                <b>{{ $shinkage_inv_yds_total }}</b>
            </td>
        </tr>
        @php
        $grand_count_total += $shinkage_count_total;
        $grand_inv_yds_total += $shinkage_inv_yds_total;
        @endphp
        @endforeach
        <tr>
            <td style="border:solid;background:#F79BD3;">
                <b>Grand Total</b>
            </td>
            <td style="border:solid;background:#F79BD3;">
                <b></b>
            </td>
            <td style="border:solid;background:#F79BD3;">
                <b></b>
            </td>
            <td style="border:solid;background:#F79BD3;">
                <b>{{ $grand_count_total }}</b>
            </td>
            <td style="border:solid;background:#F79BD3;">
                <b>{{ $grand_inv_yds_total }}</b>
            </td>
        </tr>
    </tbody>
</table>
@php
// dd('❤️');
@endphp