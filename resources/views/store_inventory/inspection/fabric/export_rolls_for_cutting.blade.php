<table>
    <thead>
        <tr>
            <th style="font-size: 22px;" colspan="13"><b>{{ $export['title'] }}</b></th>
        </tr>
        <tr>
            <th rowspan="2" style="background-color: #5ea832; text-align: center; border: 1px solid #000000; vertical-align: middle;"><b>ERP Roll</b></th>
            <th rowspan="2" style="background-color: #5ea832; text-align: center; border: 1px solid #000000; vertical-align: middle;"><b>Sup Roll</b></th>
            <th rowspan="2" style="background-color: #5ea832; text-align: center; border: 1px solid #000000; vertical-align: middle;"><b>Order</b></th>
            <th rowspan="2" style="background-color: #5ea832; text-align: center; border: 1px solid #000000; vertical-align: middle;"><b>Mtr</b></th>
            <th rowspan="2" style="background-color: #5ea832; text-align: center; border: 1px solid #000000; vertical-align: middle;"><b>Yds</b></th>
            <th rowspan="2" style="background-color: #5ea832; text-align: center; border: 1px solid #000000; vertical-align: middle;"><b>Shade</b></th>
            <th rowspan="2" style="background-color: #5ea832; text-align: center; border: 1px solid #000000; vertical-align: middle;"><b>Shrinkage Group</b></th>
            <th rowspan="2" style="background-color: #5ea832; text-align: center; border: 1px solid #000000; vertical-align: middle;"><b>C/Width</b></th>
            <th rowspan="2" style="background-color: #5ea832; text-align: center; border: 1px solid #000000; vertical-align: middle;"><b>Use</b></th>
            <th rowspan="2" style="background-color: #5ea832; text-align: center; border: 1px solid #000000; vertical-align: middle;"><b>Use Balance</b></th>
            <th rowspan="2" style="background-color: #5ea832; text-align: center; border: 1px solid #000000; vertical-align: middle;"><b>Marker No.</b></th>
            <th rowspan="2" style="background-color: #5ea832; text-align: center; border: 1px solid #000000; vertical-align: middle;"><b>Cut No.</b></th>
            <th rowspan="2" style="background-color: #5ea832; text-align: center; border: 1px solid #000000; vertical-align: middle;"><b>Remarks</b></th>
        </tr>
        <tr>
            <th colspan="13">&nbsp;</th>
        </tr>
    </thead>
    <tbody>
        @foreach($export['inspection_data'] as $key => $value)
        <tr>
            <td style="font-size: 18px; border: 1px solid #000000; text-align: center;"><b>{{ $value->roll_no }}</b></td>
            <td style="font-size: 18px; border: 1px solid #000000; text-align: center;"><b>{{ $value->sup_roll_no }}</b></td>
            <td style="font-size: 18px; border: 1px solid #000000; text-align: center;"><b>{{ $value->order_code }}</b></td>
            <td style="font-size: 18px; border: 1px solid #000000; text-align: center;"><b>{{ $value->inv_mtr }}</b></td>
            <td style="font-size: 18px; border: 1px solid #000000; text-align: center;"><b>{{ $value->inv_yds }}</b></td>
            <td style="font-size: 18px; border: 1px solid #000000; text-align: center;"><b>{{ $value->shade }}</b></td>
            <td style="font-size: 18px; border: 1px solid #000000; text-align: center;"><b>{{ $value->shrinkage_group }}</b></td>
            <td style="font-size: 18px; border: 1px solid #000000; text-align: center;"><b>{{ $value->cutable_width }}</b></td>
            <td style="font-size: 18px; border: 1px solid #000000; text-align: center;"><b>{{ $value->used_qty }}</b></td>
            <td style="font-size: 18px; border: 1px solid #000000; text-align: center;"><b>{{ $value->remaining_qty }}</b></td>
            <td style="font-size: 18px; border: 1px solid #000000; text-align: right;"><b>{{ $value->marker_no }}</b></td>
            <td style="font-size: 18px; border: 1px solid #000000; text-align: right;"><b>{{ $value->cut_no }}</b></td>
            <td>&nbsp;</td>
        </tr>
        @endforeach
    </tbody>
</table>    