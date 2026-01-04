@php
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
            <td colspan="2"><b>Sheet: </b> {{ $export['inspection_data'][0]->wash_type == 0 ? 'All Cotton & Spandex' : 'Bi-Stretch' }}</td>
            <td colspan="3" style="border: solid;"><b>Min Shrinkage Length(X):</b></td>
            @php
                // ========== Length Shrinkage ==========
                $lengthValues = $export['inspection_data']
                    ->pluck('avg_shrinkage_length')
                    ->filter() // remove null/empty
                    ->unique()
                    ->map(fn($item) => (float) str_replace([' %', '%'], '', trim($item)))
                    ->sort() // ascending: -16.0, -12.5, -8.0, etc.
                    ->values();

                if ($lengthValues->isNotEmpty()) {
                    $allLengthNegative = $lengthValues->every(fn($v) => $v < 0);

                    if ($allLengthNegative) {
                        $maxLength = $lengthValues->first();  // most negative = Maximum Shrinkage
                        $minLength = $lengthValues->last();   // least negative = Minimum Shrinkage
                    } else {
                        $maxLength = $lengthValues->max();
                        $minLength = $lengthValues->min();
                    }

                    $maxLengthFormatted = number_format($maxLength, 1) . ' %';
                    $minLengthFormatted = number_format($minLength, 1) . ' %';
                } else {
                    $maxLengthFormatted = 'N/A';
                    $minLengthFormatted = 'N/A';
                }

                // ========== Width Shrinkage ==========
                $widthValues = $export['inspection_data']
                    ->pluck('avg_shrinkage_width')
                    ->filter()
                    ->unique()
                    ->map(fn($item) => (float) str_replace([' %', '%'], '', trim($item)))
                    ->sort()
                    ->values();

                if ($widthValues->isNotEmpty()) {
                    $allWidthNegative = $widthValues->every(fn($v) => $v < 0);

                    if ($allWidthNegative) {
                        $maxWidth = $widthValues->first();   // most negative = Maximum Shrinkage
                        $minWidth = $widthValues->last();    // least negative = Minimum Shrinkage
                    } else {
                        $maxWidth = $widthValues->max();
                        $minWidth = $widthValues->min();
                    }

                    $maxWidthFormatted = number_format($maxWidth, 1) . ' %';
                    $minWidthFormatted = number_format($minWidth, 1) . ' %';
                } else {
                    $maxWidthFormatted = 'N/A';
                    $minWidthFormatted = 'N/A';
                }
            @endphp
            <td style="border: solid;"><b>{{ $minLengthFormatted }}</b></td>
            @if($export['inspection_data'][0]->unit_id == 3)
            <td>
                <p>Doc ID:AQL-FAB/06-01/20</p>
                <p>Version# 1</p>
                <p>Date of Issue: 1st JAN,2020</p>
            </td>
            @endif
        </tr>
        <tr>
            <td colspan="10"><b>Fabric Shade &amp; Shrinkage Report</b></td>
            <td colspan="6"></td>
            <td colspan="3" style="border: solid;"><b>Max Shrinkage Length(X):</b></td>
            <td style="border: solid;"><b>{{ $maxLengthFormatted }}</b></td>
        </tr>
        <tr>
            <td colspan="3"><b>Rcvd Date: {{ $export['gate'][0]['receive_date'] }}</b></td>
            <td></td>
            <td colspan="8"><b>Item: Fabric</b></td>
            <td colspan="6"></td>
            <td colspan="3" style="border: solid;"><b>Min Shrinkage Width(Y):</b></td>
            <td style="border: solid;"><b>{{ $minWidthFormatted }}</b></td>
        </tr>
        <tr>
            <td colspan="3"><b>Buyer Name: {{ $export['gate']->buyer_name }}</b></td>
            <td></td>
            <td colspan="8"><b>Package: {{ $export['gate']->packages }} {{ $export['gate']->pkg_uom_name }}</b></td>
            <td colspan="6"></td>
            <td colspan="3" style="border: solid;"><b>Max Shrinkage Width (Y):</b></td>
            <td style="border: solid;"><b>{{ $maxWidthFormatted }}</b></td>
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
                    $sum = 0.0;
                    $count = $export['inspection_data']->count();

                    foreach ($export['inspection_data'] as $ins_data) {
                        $value = (float) str_replace('%', '', $ins_data->avg_shrinkage_length);
                        $sum += $value;
                    }

                    $sum = round($sum, 10);

                    if (abs($sum) < 1e-12) {
                        $sum = 0.0;
                    }
                    // Calculate average
                    $avg = $count > 0 ? $sum / $count : 0.0;
                @endphp
                {{ $avg }} %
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
            <td style="border: solid; text-align: center;"><b>1</b></td>
            <td style="border: solid; text-align: center;"><b>2</b></td>
            <td style="border: solid; text-align: center;"><b>3</b></td>
            <td style="border: solid; text-align: center;"><b>4</b></td>
            <td style="border: solid; text-align: center;"><b>5</b></td>
            <td style="border: solid; text-align: center;"><b>6</b></td>
            <td style="border: solid; text-align: center;"><b>7</b></td>
            <td style="border: solid; text-align: center;"><b>8</b></td>
            <td style="border: solid; text-align: center;"><b>9</b></td>
            <td style="border: solid; text-align: center;"><b>10</b></td>
            <td style="border: solid; text-align: center;"><b>11</b></td>
            @php
            $serial =11;
            @endphp
            @foreach (range(1, $no_of_wash) as $i )
            <td style="border: solid; text-align: center;"><b>{{ ++$serial }}</b></td>
            <td style="border: solid; text-align: center;"><b>{{ ++$serial }}</b></td>
            <td style="border: solid; text-align: center;"><b>{{ ++$serial }}</b></td>
            <td style="border: solid; text-align: center;"><b>{{ ++$serial }}</b></td>
            <td style="border: solid; text-align: center;"><b>{{ ++$serial }}</b></td>
            <td style="border: solid; text-align: center;"><b>{{ ++$serial }}</b></td>
            <td style="border: solid; text-align: center;"><b>{{ ++$serial }}</b></td>
            <td style="border: solid; text-align: center;"><b>{{ ++$serial }}</b></td>
            <td style="border: solid; text-align: center;"><b>{{ ++$serial }}</b></td>
            <td style="border: solid; text-align: center;"><b>{{ ++$serial }}</b></td>
            <td style="border: solid; text-align: center;"><b>{{ ++$serial }}</b></td>
            <td style="border: solid; text-align: center;"><b>{{ ++$serial }}</b></td>
            @endforeach
            @if($export['inspection_data'][0]->unit_id == 3)
            <!-- <td style="border: solid; text-align: center;"><b>{{ ++$serial }}</b></td> -->
            @else
            <td style="border: solid; text-align: center;"><b>{{ ++$serial }}</b></td>
            @endif
            <!-- <td style="border: solid; text-align: center;"><b>{{ ++$serial }}</b></td> -->
            {{-- 
            <td style="border: solid; text-align: center;"><b>{{ ++$serial }}</b></td>
            <td style="border: solid; text-align: center;"><b>{{ ++$serial }}</b></td>
            <td style="border: solid; text-align: center;"><b>{{ ++$serial }}</b></td>
            --}}
            {{-- 
            <td style="border: solid; text-align: center;"><b>{{ ++$serial }}</b></td>
            --}}
        </tr>
        <tr>
            <td rowspan="2" colspan="8" style="border: solid; text-align: center;"><b>STORE</b></td>
            @if($export['inspection_data'][0]->unit_id == 3)
            <td rowspan="2" style="border: solid;"><b>SUPPLIER</b></td>
            @else
            <td rowspan="2" style="border: solid;"><b>CUTTING</b></td>
            @endif
            <td rowspan="2" colspan="2" style="border: solid; text-align: center;"><b>STORE</b></td>
            @foreach (range(1, $no_of_wash) as $i )
            <td colspan="8" style="border: solid; text-align: center;"><b>QUALITY</b></td>
            @endforeach
            <td style="border: solid; text-align: center;"><b>CAD</b></td>
            <td style="border: solid; text-align: center;"><b>QUALITY</b></td>
            <td style="border: solid;"></td>
            <td style="border: solid;"></td>
            <td style="border: solid;"></td>
        </tr>
        <tr>
            @foreach (range(1, $no_of_wash) as $i )
            <td style="border: solid; text-align: center;"><b>Before Wash</b></td>
            <td colspan="6" style="border: solid; text-align: center;"><b>After Wash</b></td>
            @endforeach
            <td style="border: solid;"></td>
            <td style="border: solid;"></td>
            <td style="border: solid;"></td>
        </tr>
        <tr>
            <td style="border: solid;"><b>Challan No</b></td>
            <td style="border: solid;"><b>Style</b></td>
            <td style="border: solid;"><b>Order</b></td>
            <td style="border: solid;"><b>Invoice Roll</b></td>
            <td style="border: solid;"><b>Factory Roll No.</b></td>
            <td style="border: solid;"><b>Color</b></td>
            <td style="border: solid;"><b>Invoice Yds</b></td>
            <td style="border: solid;"><b>Invoice Mtr</b></td>
            <td style="border: solid;"><b>LOT</b></td>
            <td style="border: solid;"><b>Invoice width</b></td>
            <td style="border: solid;"><b>Actual Width</b></td>
            @foreach (range(1, $no_of_wash) as $i )
            <td style="border: solid;"><b>Length</b></td>
            <td style="border: solid;"><b>Width</b></td>
            <td style="border: solid;"><b>Length-1</b></td>
            {{-- 
            <td style="border: solid;"><b>Length-2</b></td>
            <td style="border: solid;"><b>Length-3</b></td>
            --}}
            <td style="border: solid;"><b>Width-1</b></td>
            {{-- 
            <td style="border: solid;"><b>Width-2</b></td>
            <td style="border: solid;"><b>Width-3</b></td>
            --}}
            <td style="border: solid;"><b>Average Length</b></td>
            <td style="border: solid;"><b>Average width</b></td>
            <td style="border: solid;"><b>Shrinkage Length %</b></td>
            <td style="border: solid;"><b>Shrinkage Width %</b></td>
            @endforeach
            <td style="border: solid;"><b>Shrinkage Group</b></td>
            <td style="border: solid;"><b>Shade</b></td>
            <td style="border: solid;"><b>Pattern</b></td>
            @if($export['inspection_data'][0]->unit_id != 3)
            <td style="border: solid;"><b>Consignment</b></td>
            @if (isset($export['inspection_data'][0]->bin_name))
            <td style="border: solid;"><b>Bin No</b></td>
            @endif
            @endif
            <td style="border: solid;"><b>Remarks</b></td>
        </tr>
    </thead>
    <tbody>
        @foreach ($export['inspection_data'] as $index => $row)
        <tr>
            <td style="border: solid;"><b>{{ $row->challan_no }}</b></td>
            <td style="border: solid;"><b>{{ $row->stl_no }}</b></td>
            <td style="border: solid;"><b>{{ $row->order_code }}</b></td>
            <td style="border: solid;"><b>{{ $row->sup_roll_no }}</b></td>
            <td style="border: solid;"><b>{{ $row->roll_no }}</b></td>
            <td style="border: solid;"><b>{{ $row->art_name }}</b><br /><b>{{ $row->aw_clr_name }} {{ $row->aw_clr_addt_name }}</b></td>
            <td style="border: solid;"><b>{{ $row->inv_yds }}</b></td>
            <td style="border: solid;"><b>{{ $row->inv_mtr }}</b></td>
            <td style="border: solid;"><b>{{ $row->lot_no }}</b></td>
            <td style="border: solid;"><b>{{ $row->cutable_width }}</b></td>
            <td style="border: solid;"><b>{{ $row->act_width }}</b></td>
            @foreach ($row->wash_data as $w_i=>$wash )
            @php
            $wash=collect($wash);
            @endphp
            <td style="border: solid;"><b>{{ $wash['before_wash_length'] }}</b></td>
            <td style="border: solid;"><b>{{ $wash['before_wash_width'] }}</b></td>
            <td style="border: solid;"><b>{{ $wash['length_1'] }}</b></td>
            {{-- 
            <td style="border: solid;"><b>{{ $wash['length_2'] }}</b></td>
            <td style="border: solid;"><b>{{ $wash['length_3'] }}</b></td>
            --}}
            <td style="border: solid;"><b>{{ $wash['width_1'] }}</b></td>
            {{-- 
            <td style="border: solid;"><b>{{ $wash['width_2'] }}</b></td>
            <td style="border: solid;"><b>{{ $wash['width_3'] }}</b></td>
            --}}
            <td style="border: solid;"><b>{{ $wash['avg_length'] }}</b></td>
            <td style="border: solid;"><b>{{ $wash['avg_width'] }}</b></td>
            <td style="border: solid;"><b>{{ $wash['shrinkage_length'] }}</b></td>
            <td style="border: solid;"><b>{{ $wash['shrinkage_width'] }}</b></td>
            @endforeach
            <td style="border: solid;"><b>{{ $row->shrinkage_group }}</b></td>
            <td style="border: solid;"><b>{{ $row->shade }}</b></td>
            <td style="border: solid;"><b></b></td>
            @if($export['inspection_data'][0]->unit_id != 3)
            <td style="border: solid;"><b>{{ $row->package }}</b></td>
            @if (isset($row->bin_name))
            <td style="border: solid;"><b>{{ $row->bin_name }}</b></td>
            @endif
            @endif
            <td style="border: solid;"><b>{{ $row->remarks }}</b></td>
        </tr>
        @endforeach
        <tr>
            <td colspan="4"></td>
            <td style="border: solid; text-align:center;"><b>Shade</b></td>
            <td style="border: solid; text-align:center;"><b>No. of Rolls</b></td>
            <td style="border: solid; text-align:center;"><b>Total Qty (Yds)</b></td>
        </tr>
        @php
        collect($export['inspection_data'])->map(function($q){
        $q->shade=trim($q->shade);
        if(strlen($q->shade)>1){
        $q->shade=substr($q->shade, 0, 1);
        }
        });
        $shade_data = $export['inspection_data']->groupBy('shade');
        @endphp
        @foreach ($shade_data as $skey=>$s_data)
        <tr>
            <td colspan="4"></td>
            <td style="border: solid; text-align:center;"><b>{{ $skey }}</b></td>
            <td style="border: solid; text-align:center;"><b>{{ $s_data->count() }}</b></td>
            <td style="border: solid; text-align:center;"><b>{{ $s_data->sum("inv_yds") }}</b></td>
        </tr>
        @endforeach
        <tr>
            <td colspan="4"></td>
            <td style="border: solid; text-align:center;"><b>Total</b></td>
            <td style="border: solid; text-align:center;"><b>{{ $export['inspection_data']->count() }}</b></td>
            <td style="border: solid; text-align:center;"><b>{{ $export['inspection_data']->sum("inv_yds") }}</b></td>
        </tr>
    </tbody>
</table>