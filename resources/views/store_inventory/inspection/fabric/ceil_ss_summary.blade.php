<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Fabric Inspection Summary</title>
</head>
<body>

<table border="1" width="100%">
    <thead>
        <tr>
            <td rowspan="2" colspan="1"></td>
            <td colspan="2" style="font-size: larger; font-size: 11px;"><b>{{ $export['gate']->unit_name }}</b></td>
            <td></td>
            <td style="font-size: 11px;"><b>Measurement Complete Date: {{ $export['measurement_date'] }}</b></td>
            <td style="font-size: 11px;"><b>Sheet: </b> {{ $export['inspection_data'][0]->wash_type == 0 ? 'All Cotton & Spandex' : 'Bi-Stretch' }}</td>
        </tr>
        <tr>
            <td style="font-size: 11px;" colspan="2"><b>Fabric Shade &amp; Shrinkage Report</b></td>
            <td>&nbsp;</td>
            <td colspan="3"></td>
        </tr>
        <tr>
            <td colspan="3" style="font-size: 11px;"><b>Rcvd Date: {{ $export['gate'][0]['receive_date'] }}</b></td>
            <td></td>
            <td colspan="8" style="font-size: 11px;"><b>Item: Fabric</b></td>
            <td colspan="6"></td>
        </tr>
        <tr>
            <td colspan="3" style="font-size: 11px;"><b>Buyer Name: {{ $export['gate']->buyer_name }}</b></td>
            <td></td>
            <td colspan="8" style="font-size: 11px;"><b>Package: {{ $export['gate']->packages }} {{ $export['gate']->pkg_uom_name }}</b></td>
            <td colspan="6"></td>
        </tr>
        <tr>
            <td colspan="3" style="font-size: 11px;"><b>Invoice No: {{ $export['gate']->challan_no }}</b></td>
            <td></td>
            <td colspan="8" style="font-size: 11px;"><b>Fabric Content: {{ $export['gate']->composition }}</b></td>
            <td colspan="6"></td>
        </tr>
        <tr>
            <td colspan="3" style="font-size: 11px;"><b>File No:</b></td>
            <td></td>
            <td colspan="8" style="font-size: 11px;"><b>Fabric Construction: <?=$export['gate']->construction?></b></td>
            <td colspan="6"></td>
        </tr>
        <tr>
            <th style="border: 1px solid black; font-weight: 700; font-size: 16px; vertical-align: middle; text-align: center; background-color: #DD9999"><b>Shrinkage</b></th>
            <th style="border: 1px solid black; font-weight: 700; font-size: 16px; vertical-align: middle; text-align: center; background-color: #DD9999"><b>Package</b></th>
            <th style="border: 1px solid black; font-weight: 700; font-size: 16px; vertical-align: middle; text-align: center; background-color: #DD9999"><b>Style</b></th>
            <th style="border: 1px solid black; font-weight: 700; font-size: 16px; vertical-align: middle; text-align: center; background-color: #DD9999"><b>Order</b></th>
            <th style="border: 1px solid black; font-weight: 700; font-size: 16px; vertical-align: middle; text-align: center; background-color: #DD9999"><b>Color</b></th>
            <th style="border: 1px solid black; font-weight: 700; font-size: 16px; vertical-align: middle; text-align: center; background-color: #DD9999"><b>Shade</b></th>
            <th style="border: 1px solid black; font-weight: 700; font-size: 16px; vertical-align: middle; text-align: center; background-color: #DD9999"><b>Inv Width</b></th>
            <th style="border: 1px solid black; font-weight: 700; font-size: 16px; vertical-align: middle; text-align: center; background-color: #DD9999"><b>Roll No</b></th>
            <th style="border: 1px solid black; font-weight: 700; font-size: 16px; vertical-align: middle; text-align: center; background-color: #DD9999"><b>Sup Roll No</b></th>
            <th style="border: 1px solid black; font-weight: 700; font-size: 16px; vertical-align: middle; text-align: center; background-color: #DD9999"><b>Bin</b></th>
            <th style="border: 1px solid black; font-weight: 700; font-size: 16px; vertical-align: middle; text-align: center; background-color: #DD9999"><b>Inv Yds</b></th>
            <th style="border: 1px solid black; font-weight: 700; font-size: 16px; vertical-align: middle; text-align: center; background-color: #DD9999"><b>Inv Mtr</b></th>
        </tr>
    </thead>
    <tbody>
        @php $grandTotalYds = 0; $grandTotalMtr = 0; $grandCount = 0; @endphp
        @foreach($inspection_data_grouped as $shidx => $shrink)
            @php $totalYds = 0; $totalMtr = 0; $count = 0; @endphp
            @foreach($shrink['details'] as $pidx => $package)
                @foreach($package['details'] as $stidx => $style)
                    @foreach($style['details'] as $oidx => $order)
                        @foreach($order['details'] as $cidx => $color)
                            @foreach($color['details'] as $sidx => $shade)
                                @foreach($shade['details'] as $widx => $widths)
                                    @foreach($widths['details'] as $index => $row)
                                        @php $totalYds += $row->inv_yds; $grandTotalYds += $row->inv_yds; $totalMtr += (float) $row->inv_yds * 0.9144; $grandTotalMtr += (float) $row->inv_yds * 0.9144; $count++; $grandCount++; @endphp
                                        <tr>
                                            {{-- Shrinkage --}}
                                            @if($index === 0 && $pidx === 0 && $stidx === 0 && $oidx === 0 && $cidx === 0 && $sidx === 0 && $widx === 0)
                                                <td style="border: 1px solid black; font-weight: 700; font-size: 16px; vertical-align: middle; text-align: center;" rowspan="{{ $shrink['rowspan'] }}">{{ $row->shrinkage_group }}</td>
                                            @endif

                                            {{-- Package --}}
                                            @if($index === 0 && $stidx === 0 && $oidx === 0 && $cidx === 0 && $sidx === 0 && $widx === 0)
                                                <td style="border: 1px solid black; font-weight: 700; font-size: 16px; vertical-align: middle; text-align: center;" rowspan="{{ $package['rowspan'] }}">{{ $row->package }}</td>
                                            @endif

                                            {{-- Style --}}
                                            @if($index === 0 && $oidx === 0 && $cidx === 0 && $sidx === 0 && $widx === 0)
                                                <td style="border: 1px solid black; font-weight: 700; font-size: 16px; vertical-align: middle; text-align: center;" rowspan="{{ $style['rowspan'] }}">{{ $row->stl_no }}</td>
                                            @endif

                                            {{-- Order --}}
                                            @if($index === 0 && $cidx === 0 && $sidx === 0 && $widx === 0)
                                                <td style="border: 1px solid black; font-weight: 700; font-size: 16px; vertical-align: middle; text-align: center;" rowspan="{{ $order['rowspan'] }}">{{ $row->order_code }}</td>
                                            @endif

                                            {{-- Color --}}
                                            @if($index === 0 && $sidx === 0 && $widx === 0)
                                                <td style="border: 1px solid black; font-weight: 700; font-size: 16px; vertical-align: middle; text-align: center;" rowspan="{{ $color['rowspan'] }}">{{ $row->aw_clr_name }} {{ $row->aw_clr_addt_name }}</td>
                                            @endif

                                            {{-- Shade --}}
                                            @if($index === 0 && $widx === 0)
                                                <td style="border: 1px solid black; font-weight: 700; font-size: 16px; vertical-align: middle; text-align: center;" rowspan="{{ $shade['rowspan'] }}">{{ $row->shade }}</td>
                                            @endif

                                            {{-- Inv Width --}}
                                            @if($index === 0)
                                                <td style="border: 1px solid black; font-weight: 700; font-size: 16px; vertical-align: middle; text-align: center;" rowspan="{{ $widths['rowspan'] }}">{{ $row->act_width }}</td>
                                            @endif

                                            {{-- Leaf Data --}}
                                            <td style="border: 1px solid black; font-weight: 700; font-size: 26px; text-align: center;">{{ $row->roll_no ?? '-' }}</td>
                                            <td style="border: 1px solid black; font-weight: 700; font-size: 16px; text-align: center;">{{ $row->sup_roll_no ?? '-' }}</td>
                                            <td style="border: 1px solid black; font-weight: 700; font-size: 16px; text-align: center;">{{ $row->bin_name ?? '-' }}</td>
                                            <td style="border: 1px solid black; font-weight: 700; font-size: 26px; text-align: center;">{{ number_format((float)$row->inv_yds, 2) ?? 0 }}</td>
                                            <td style="border: 1px solid black; font-weight: 700; font-size: 26px; text-align: center;">{{ number_format((float)$row->inv_mtr, 2) ?? 0 }}</td>
                                        </tr>
                                    @endforeach
                                @endforeach
                            @endforeach
                        @endforeach
                    @endforeach
                @endforeach
            @endforeach
            <tr>
                <th colspan="10" style="border: 1px solid black; font-weight: 700; font-size: 16px; vertical-align: middle; text-align: center; background-color: #DD9999"><b>{{ $count }} Total</b></th>
                <th style="border: 1px solid black; font-weight: 700; font-size: 26px; vertical-align: middle; text-align: center; background-color: #DD9999"><b>{{ number_format((float)$totalYds, 2) }} </b></th>
                <th style="border: 1px solid black; font-weight: 700; font-size: 26px; vertical-align: middle; text-align: center; background-color: #DD9999"><b>{{ number_format((float)$totalMtr, 2) }}</b></th>
            </tr>
        @endforeach
        <tr>
            <th colspan="10" style="border: 1px solid black; font-weight: 700; font-size: 16px; vertical-align: middle; text-align: center; background-color: #DD9999"><b>Grand Total</b></th>
            <th style="border: 1px solid black; font-weight: 700; font-size: 26px; vertical-align: middle; text-align: center; background-color: #DD9999"><b>{{ number_format((float)$grandTotalYds, 2) }} </b></th>
            <th style="border: 1px solid black; font-weight: 700; font-size: 26px; vertical-align: middle; text-align: center; background-color: #DD9999"><b>{{ number_format((float)$grandTotalMtr, 2) }}</b></th>
        </tr>
    </tbody>
</table>

</body>
</html>
