<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Summary</title>
</head>
<body>

<table border="1" cellpadding="4" cellspacing="0" style="border-collapse: collapse; width: 100%; font-size: 14px;">
    <thead>
        <tr>
            <th style="background-color:#000000; color:#ffffff; font-weight:bold; text-align:center; vertical-align:middle; border:1px solid #000;">Shrinkage Group</th>
            <th style="background-color:#000000; color:#ffffff; font-weight:bold; text-align:center; vertical-align:middle; border:1px solid #000;">Consignment</th>
            <th style="background-color:#000000; color:#ffffff; font-weight:bold; text-align:center; vertical-align:middle; border:1px solid #000;">Style</th>
            <th style="background-color:#000000; color:#ffffff; font-weight:bold; text-align:center; vertical-align:middle; border:1px solid #000;">Order</th>
            <th style="background-color:#000000; color:#ffffff; font-weight:bold; text-align:center; vertical-align:middle; border:1px solid #000;">Color</th>
            <th style="background-color:#000000; color:#ffffff; font-weight:bold; text-align:center; vertical-align:middle; border:1px solid #000;">Shade</th>
            <th style="background-color:#000000; color:#ffffff; font-weight:bold; text-align:center; vertical-align:middle; border:1px solid #000;">Actual Width</th>
            <th style="background-color:#000000; color:#ffffff; font-weight:bold; text-align:center; vertical-align:middle; border:1px solid #000;">Factory Roll No</th>
            <th style="background-color:#000000; color:#ffffff; font-weight:bold; text-align:center; vertical-align:middle; border:1px solid #000;">Invoice Roll No</th>
            <th style="background-color:#000000; color:#ffffff; font-weight:bold; text-align:center; vertical-align:middle; border:1px solid #000;">Bin No</th>
            <th style="background-color:#000000; color:#ffffff; font-weight:bold; text-align:center; vertical-align:middle; border:1px solid #000;">Invoice Yds</th>
            <th style="background-color:#000000; color:#ffffff; font-weight:bold; text-align:center; vertical-align:middle; border:1px solid #000;">Invoice Mtr</th>
            <th style="background-color:#000000; color:#ffffff; font-weight:bold; text-align:center; vertical-align:middle; border:1px solid #000;">Invoice Roll</th>
        </tr>
    </thead>
    <tbody>
    @foreach($inspection_data_grouped as $shrinkage_group => $shades)
        @foreach($shades as $shade => $colors)
            @foreach($colors as $color => $styles)
                @foreach($styles as $style => $orders)
                    @foreach($orders as $order => $widths)
                        @foreach($widths as $width => $rolls)
                            @php $rowspan = count($rolls); @endphp
                            @foreach($rolls as $index => $row)
                                <tr>
                                    @if($loop->first)
                                        <td style="font-weight:bold; vertical-align:middle; text-align:center; border:1px solid #000;" rowspan="{{ $rowspan }}">{{ $shrinkage_group }}</td>
                                        <td style="font-weight:bold; vertical-align:middle; text-align:center; border:1px solid #000;" rowspan="{{ $rowspan }}">{{ $row->package ?? '-' }}</td>
                                        <td style="font-weight:bold; vertical-align:middle; text-align:center; border:1px solid #000;" rowspan="{{ $rowspan }}">{{ $style }}</td>
                                        <td style="font-weight:bold; vertical-align:middle; text-align:center; border:1px solid #000;" rowspan="{{ $rowspan }}">{{ $order }}</td>
                                        <td style="font-weight:bold; vertical-align:middle; text-align:center; border:1px solid #000;" rowspan="{{ $rowspan }}">{{ $color }}</td>
                                        <td style="font-weight:bold; vertical-align:middle; text-align:center; border:1px solid #000;" rowspan="{{ $rowspan }}">{{ $shade }}</td>
                                        <td style="font-weight:bold; vertical-align:middle; text-align:center; border:1px solid #000;" rowspan="{{ $rowspan }}">{{ $width }}</td>
                                    @endif

                                    <td style="font-weight:bold; vertical-align:middle; text-align:center; border:1px solid #000;">{{ $row->roll_no }}</td>
                                    <td style="font-weight:bold; vertical-align:middle; text-align:center; border:1px solid #000;">{{ $row->sup_roll_no }}</td>
                                    <td style="font-weight:bold; vertical-align:middle; text-align:center; border:1px solid #000;">{{ $row->bin_name }}</td>
                                    <td style="font-weight:bold; vertical-align:middle; text-align:center; border:1px solid #000;">{{ $row->inv_yds }}</td>
                                    <td style="font-weight:bold; vertical-align:middle; text-align:center; border:1px solid #000;">{{ $row->inv_mtr }}</td>
                                    <td style="font-weight:bold; vertical-align:middle; text-align:center; border:1px solid #000;">{{ $row->inv_width }}</td>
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
