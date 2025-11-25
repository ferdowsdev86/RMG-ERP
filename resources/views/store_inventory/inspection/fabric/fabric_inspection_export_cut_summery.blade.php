<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Summery</title>
    <style>
        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 12px;
        }
        th, td {
            border: 1px solid #000;
            padding: 4px 6px;
            text-align: left;
        }
        th {
            background: #eee;
        }
        .group-cell {
            font-weight: bold;
            background: #f6f6f6;
        }
    </style>
</head>
<body>

<table>
    <thead>
    <tr>
        <th>Shrinkage Group</th>
        <th>Consignment</th>
        <th>Style</th>
        <th>Order</th>
        <th>Color</th>
        <th>Shade</th>
        <th>Actual Width</th>
        <th>Factory Roll No</th>
        <th>Invoice Roll No</th>
        <th>Bin No</th>
        <th>Invoice Yds</th>
        <th>Invoice Mtr</th>
        <th>Invoice Roll</th>
    </tr>
    </thead>

    <tbody>

    @foreach($inspection_data_grouped as $shrinkage_group => $shades)
        @foreach($shades as $shade => $colors)
            @foreach($colors as $color => $styles)
                @foreach($styles as $style => $orders)
                    @foreach($orders as $order => $widths)
                        @foreach($widths as $width => $rolls)

                            @php
                                $rowspan = count($rolls);
                            @endphp

                            @foreach($rolls as $index => $row)
                                <tr>

                                    {{-- Shrinkage Group --}}
                                    @if($loop->first)
                                        <td class="group-cell" rowspan="{{ $rowspan }}">
                                            {{ $shrinkage_group }}
                                        </td>
                                    @endif

                                    {{-- Consignment (empty as requested) --}}
                                    @if($loop->first)
                                        <td class="group-cell" rowspan="{{ $rowspan }}">
                                                {{$row->package ?? '-'}}
                                        </td>
                                    @endif

                                    {{-- Style --}}
                                    @if($loop->first)
                                        <td class="group-cell" rowspan="{{ $rowspan }}">
                                            {{ $style }}
                                        </td>
                                    @endif

                                    {{-- Order --}}
                                    @if($loop->first)
                                        <td class="group-cell" rowspan="{{ $rowspan }}">
                                            {{ $order }}
                                        </td>
                                    @endif

                                    {{-- Color --}}
                                    @if($loop->first)
                                        <td class="group-cell" rowspan="{{ $rowspan }}">
                                            {{ $color }}
                                        </td>
                                    @endif

                                    {{-- Shade --}}
                                    @if($loop->first)
                                        <td class="group-cell" rowspan="{{ $rowspan }}">
                                            {{ $shade }}
                                        </td>
                                    @endif

                                    {{-- Actual Width --}}
                                    @if($loop->first)
                                        <td class="group-cell" rowspan="{{ $rowspan }}">
                                            {{ $width }}
                                        </td>
                                    @endif


                                    {{-- Factory Roll No --}}
                                    <td>{{ $row->gi_clr_id }}</td>


                                    {{-- Invoice Roll --}}
                                    <td>{{ $row->roll_no }}</td>

                                    {{-- Bin No --}}
                                    <td>{{ $row->bin_name }}</td>

                                    {{-- Invoice Yds --}}
                                    <td>{{ $row->inv_yds }}</td>

                                    {{-- Invoice Mtr --}}
                                    <td>{{ $row->inv_mtr }}</td>

                                    {{-- Invoice Roll --}}
                                    <td>{{ $row->inv_width }}</td>

                                </tr>
                            @endforeach

                        @endforeach
                    @endforeach
                @endforeach
            @endforeach
        @endforeach
    @endforeach

    </tbody>
</table>

</body>
</html>
