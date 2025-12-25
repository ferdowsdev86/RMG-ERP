@php
$shrinkage_group_data = $export['inspection_data']->groupBy('shrinkage_group');
$no_of_wash = $export['inspection_data'][0]->wash_data->count();
@endphp

<table>
    <thead>
    <tr>
            <td rowspan="2" colspan="2"></td>
            <td colspan="4" style="font-size: larger;"><b>{{ $export['gate']->unit_name }}</b></td>
            <td></td>
            <td colspan="5"><b>Measurement Complete Date: {{ $export['measurement_date'] }}</b></td>
            <td colspan="4"></td>
            <td colspan="2"><b>Sheet: </b> {{ $export['gate']->shrinkage_sheet }}</td>
            <td colspan="3" style="border: solid;"><b>Max Shrinkage Length(X):</b></td>
            <td style="border: solid;"><b>{{ $export['inspection_data']->min('avg_shrinkage_length') }}</b></td>
        </tr>
        <tr>
            <td colspan="10"><b>Fabric Shade &amp; Shrinkage Report</b></td>
            <td colspan="6"></td>
            <td colspan="3" style="border: solid;"><b>Min Shrinkage Length(X):</b></td>
            <td style="border: solid;"><b>{{ $export['inspection_data']->max('avg_shrinkage_length') }}</b></td>
        </tr>
        <tr>
            <td colspan="3"><b>Rcvd Date: {{ $export['gate'][0]['receive_date'] }}</b></td>
            <td></td>
            <td colspan="8"><b>Item: Fabric</b></td>
            <td colspan="6"></td>
            <td colspan="3" style="border: solid;"><b>Max Shrinkage Width(Y):</b></td>
            <td style="border: solid;"><b>{{ $export['inspection_data']->min('avg_shrinkage_width') }}</b></td>
        </tr>
        <tr>
            <td colspan="3"><b>Buyer Name: {{ $export['gate']->buyer_name }}</b></td>
            <td></td>
            <td colspan="8"><b>Package: {{ $export['gate']->packages }} {{ $export['gate']->pkg_uom_name }}</b></td>
            <td colspan="6"></td>
            <td colspan="3" style="border: solid;"><b>Min Shrinkage Width (Y):</b></td>
            <td style="border: solid;"><b>{{ $export['inspection_data']->max('avg_shrinkage_width') }}</b></td>
        </tr>
        <tr>
            <td colspan="3"><b>Invoice No: {{ $export['gate']->challan_no }}</b></td>
            <td></td>
            <td colspan="8"><b>Fabric Content: {{ $export['gate']->composition }}</b></td>
            <td colspan="6"></td>
            <td colspan="3" style="border: solid;"><b>Average Shrinkage Length:</b></td>
            <td style="border: solid;">
                <b>
                    @php
                    $avg_of_avg_shrinkage_length = 0;
                    foreach ($export['inspection_data'] as $ins_data) {
                    $avg_of_avg_shrinkage_length += (float)$ins_data->avg_shrinkage_length;
                    }
                    @endphp

                    {{$avg_of_avg_shrinkage_length/$export['inspection_data']->count() }} %
                </b>
            </td>
        </tr>
        <tr>
            <td colspan="3"><b>File No:</b></td>
            <td></td>
            <td colspan="8"><b>Fabric Construction: <?=$export['gate']->construction?></b></td>
            <td colspan="6"></td>
            <td colspan="3" style="border: solid;"><b>Average Shrinkage Width:</b></td>
            <td style="border: solid;">
                <b>
                    @php
                    $avg_of_avg_shrinkage_width = 0;
                    foreach ($export['inspection_data'] as $ins_data) {
                    $avg_of_avg_shrinkage_width += (float)$ins_data->avg_shrinkage_width;
                    }
                    @endphp
                    {{$avg_of_avg_shrinkage_width/$export['inspection_data']->count() }} %
                </b>
            </td>
        </tr>
        <tr>
            <td colspan="12"><b>Fabric Supplier: {{ $export['gate']->supplier_name}}</b></td>
            <td></td>
        </tr>

        <tr>
            <th>&nbsp;</th>
        </tr>
        <tr>
            <td rowspan="2" style="border: solid; text-align:center;"><b>Group No</b></td>
            <td colspan="2" style="border: solid; text-align:center;"><b>Lengthwise</b></td>
            <td colspan="2" style="border: solid; text-align:center;"><b>Widthwise</b></td>
            <td></td>
            <td></td>
            <td colspan="3" style="border: solid; text-align:center;"><b>Summary</b></td>
        </tr>
        <tr>
            <td style="border: solid; text-align:center;"><b>Max</b></td>
            <td style="border: solid; text-align:center;"><b>Min</b></td>
            <td style="border: solid; text-align:center;"><b>Max</b></td>
            <td style="border: solid; text-align:center;"><b>Min</b></td>
            <td></td>
            <td></td>
            <td style="border: solid; text-align:center;"><b>Shrinkage Group</b></td>
            <td style="border: solid; text-align:center;"><b>No. of Rolls</b></td>
            <td style="border: solid; text-align:center;"><b>Total Qty (Yds)</b></td>
        </tr>

        @foreach ($shrinkage_group_data as $s_key => $s_data)
            @php
                // Helper to calculate correct Max/Min for shrinkage (most negative = Max)
                $calcShrinkage = function ($field) use ($s_data) {
                    $values = $s_data->pluck($field)
                        ->filter()
                        ->unique()
                        ->map(fn($v) => (float) str_replace([' %', '%'], '', trim($v)))
                        ->sort()
                        ->values();

                    if ($values->isEmpty()) {
                        return ['max' => 'N/A', 'min' => 'N/A'];
                    }

                    $allNegative = $values->every(fn($v) => $v < 0);

                    if ($allNegative) {
                        $max = $values->first();  // most negative = Maximum Shrinkage (worst)
                        $min = $values->last();   // least negative = Minimum Shrinkage (best)
                    } else {
                        $max = $values->max();
                        $min = $values->min();
                    }

                    return [
                        'max' => number_format($max, 1) . ' %',
                        'min' => number_format($min, 1) . ' %'
                    ];
                };

                $length = $calcShrinkage('avg_shrinkage_length');
                $width  = $calcShrinkage('avg_shrinkage_width');

                $rollCount = $s_data->count();
                $totalYds  = number_format($s_data->sum('inv_yds'), 2);
            @endphp

            <tr>
                <td style="border: solid; text-align:center;"><b>{{ $s_key }}</b></td>
                <td style="border: solid; text-align:center;"><b>{{ $length['max'] }}</b></td>
                <td style="border: solid; text-align:center;"><b>{{ $length['min'] }}</b></td>
                <td style="border: solid; text-align:center;"><b>{{ $width['max'] }}</b></td>
                <td style="border: solid; text-align:center;"><b>{{ $width['min'] }}</b></td>
                <td></td>
                <td></td>
                <td style="border: solid; text-align:center;"><b>{{ $s_key }}</b></td>
                <td style="border: solid; text-align:center;"><b>{{ $rollCount }}</b></td>
                <td style="border: solid; text-align:center;"><b>{{ $totalYds }}</b></td>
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