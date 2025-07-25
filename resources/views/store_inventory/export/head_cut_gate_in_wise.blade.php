<table>
    <thead>
        <tr>
            <th colspan="15" style="text-align: center; font-size:larger"><b>{{ $export[0][0]->unit_full_name }}</b></th>
        </tr>
        <tr>
            <th colspan="15" style="text-align: center; font-size:large"><b>Fabric Inventory &amp; Inspection Status</b></th>
        </tr>
        <tr>
            <th style="border:solid;background: #92CFFF;">
                <b>Unit</b>
            </th>
            <th style="border:solid;background: #92CFFF;">
                <b>Date</b>
            </th>
            <th style="border:solid;background: #92CFFF;">
                <b>FILE NO</b>
            </th>
            <th style="border:solid;background: #92CFFF;">
                <b>Buyer Name</b>
            </th>
            <th style="border:solid;background: #92CFFF;">
                <b>Style</b>
            </th>
            <th style="border:solid;background: #92CFFF;">
                <b>Item</b>
            </th>
            <th style="border:solid;background: #92CFFF;">
                <b>Invoice no</b>
            </th>
            <th style="border:solid;background: #92CFFF;">
                <b>Supplier</b>
            </th>
            <th style="border:solid;background: #92CFFF;">
                <b>Package</b>
            </th>
            <th style="border:solid;background: #92CFFF;">
                <b>Roll No</b>
            </th>
            <th style="border:solid;background: #92CFFF;">
                <b>Color</b>
            </th>
            <th style="border:solid;background: #92CFFF;">
                <b>Invoice yds</b>
            </th>
            <th style="border:solid;background: #92CFFF;">
                <b>Invoice Mtrs</b>
            </th>

            <th style="border:solid;background: #92CFFF;">
                <b>F-Roll</b>
            </th>
            <th style="border:solid;background: #92CFFF;">
                <b>Group</b>
            </th>
            <th style="border:solid;background: #92CFFF;">
                <b>Width</b>
            </th>
            <th style="border:solid;background: #92CFFF;">
                <b>Warehouse</b>
            </th>
            <th style="border:solid;background: #92CFFF;">
                <b>Bin</b>
            </th>
            <th style="border:solid;background: #92CFFF;">
                <b>Article</b>
            </th>
        </tr>

    </thead>
    <tbody>
        @foreach ($export as $data)
            @foreach ($data as $item)
            <tr>
                <td style="border:solid;">
                    <b>{{ $item->unit }}</b>
                </td>
                <td style="border:solid;">
                    <b>{{ $item->receive_date }}</b>
                </td>
                <td style="border:solid;">
                    <b>{{ $item->file_no }}</b>
                </td>
                <td style="border:solid;">
                    <b>{{ $item->b_name }}</b>
                </td>
                <td style="border:solid;">
                    <b>{{ $item->stl_no }}</b>
                </td>
                <td style="border:solid;">
                    <b>Fabric</b>
                </td>
                <td style="border:solid;">
                    <b>{{ $item->inv_no }}</b>
                </td>
                <td style="border:solid;">
                    <b>{{ $item->sup_name }}</b>
                </td>
                <td style="border:solid;">
                    <b>{{ $item->package }}</b>
                </td>
                <td style="border:solid;">
                    <b>{{ $item->sup_roll_no }}</b>
                </td>
                <td style="border:solid;">
                    <b>{{ $item->clr_group_name }}</b>
                </td>
                <td style="border:solid;">
                    <b>{{ $item->inv_yds }}</b>
                </td>
                <td style="border:solid;">
                    <b>{{ $item->inv_mtr }}</b>
                </td>

                <td style="border:solid;">
                    <b>{{ $item->roll_no }}</b>
                </td>
                <td style="border:solid;">
                    <b>{{ $item->lot_no }}</b>
                </td>
                <td style="border:solid;">
                    <b>{{ $item->act_width }}</b>
                </td>
                <td style="border:solid;">
                    <b>{{ $item->warehouse??'' }}</b>
                </td>
                <td style="border:solid;">
                    <b>{{ $item->bin??'' }}</b>
                </td>
                <td style="border:solid;">
                    <b>{{ $item->art_name??'' }}</b>
                </td>
            </tr>
            @endforeach
        @endforeach
    </tbody>
</table>