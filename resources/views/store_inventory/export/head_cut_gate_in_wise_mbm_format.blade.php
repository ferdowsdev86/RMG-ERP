<table>
    <thead>
        <tr>
            <th colspan="10" style="text-align: center; font-size:larger"><b>{{ $export[0][0]->unit_full_name }}</b></th>
        </tr>
        <tr>
            <th colspan="10" style="text-align: center; font-size:large"><b>Fabric Inventory &amp; Inspection Status</b></th>
        </tr>
        <tr>
            <th style="border:solid;background: #92CFFF;">
                <b>Serial</b>
            </th>
            <th style="border:solid;background: #92CFFF; width: 150px;">
                <b>Mill</b>
            </th>
            <th style="border:solid;background: #92CFFF; text-align: center;">
                <b>Pkg</b>
            </th>
            <th style="border:solid;background: #92CFFF; text-align: center;">
                <b>Roll No</b>
            </th>
            <th style="border:solid;background: #92CFFF; text-align: right;">
                <b>Inv Yds.</b>
            </th>
            <th style="border:solid;background: #92CFFF; text-align: right;">
                <b>Inv Mtrs.</b>
            </th>

            <th style="border:solid;background: #92CFFF; text-align: center;">
                <b>F-Roll</b>
            </th>
            
            <th style="border:solid;background: #92CFFF; text-align: center;">
                <b>Lot</b>
            </th>
            <th style="border:solid;background: #92CFFF; text-align: center;">
                <b>Color</b>
            </th>
            <th style="border:solid;background: #92CFFF; text-align: center;">
                <b>Article</b>
            </th>
        </tr>

    </thead>
    <tbody>
        @php
        $serial = 1
        @endphp
        @foreach ($export as $data)
            @foreach ($data as $item)
            <tr>
                <td style="border:solid; text-align: right; width: 40px;">
                    <b>{{ $serial }}</b>
                </td>
                <td style="border:solid; width: 150px;">
                    <b>{{ $item->sup_name }}</b>
                </td>
                <td style="border:solid; text-align: center; width: 50px;">
                    <b>{{ $item->package }}</b>
                </td>
                <td style="border:solid; text-align: center; width: 50px;">
                    <b>{{ $item->sup_roll_no }}</b>
                </td>
                <td style="border:solid; text-align: right; width: 60px;">
                    <b>{{ $item->inv_yds }}</b>
                </td>
                <td style="border:solid; text-align: right; width: 70px;">
                    <b>{{ $item->inv_mtr }}</b>
                </td>
                <td style="border:solid; text-align: right; width: 80px;">
                    <b>{{ $item->roll_no }}</b>
                </td>
                <td style="border:solid; text-align: center;">
                    <b>{{ $item->lot_no }}</b>
                </td>

                <td style="border:solid; text-align: center;">
                    <b>{{ $item->clr_group_name }}</b>
                </td>
                <td style="border:solid; text-align: center;">
                    <b>{{ $item->art_name }}</b>
                </td>
            </tr>
            @php
                $serial++;
            @endphp
            @endforeach
        @endforeach
    </tbody>
</table>