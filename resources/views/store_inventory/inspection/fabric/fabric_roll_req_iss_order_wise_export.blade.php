<table>
    <thead>
        <tr>
            <th rowspan="2" style="background-color: #405e93; color: #ffffff; text-align: center; border: 1px solid #111; vertical-align: center;"><b>Serial</b></th>
            <th rowspan="2" style="background-color: #405e93; color: #ffffff; text-align: center; border: 1px solid #111; vertical-align: center;"><b>REQ. NO.</b></th>
            <th rowspan="2" style="background-color: #405e93; color: #ffffff; text-align: center; border: 1px solid #111; vertical-align: center;"><b>REQ. Date</b></th>
            <th rowspan="2" style="background-color: #405e93; color: #ffffff; text-align: center; border: 1px solid #111; vertical-align: center;"><b>STYLE</b></th>
            <th rowspan="2" style="background-color: #405e93; color: #ffffff; text-align: center; border: 1px solid #111; vertical-align: center;"><b>ORDER</b></th>
            <th rowspan="2" style="background-color: #405e93; color: #ffffff; text-align: center; border: 1px solid #111; vertical-align: center;"><b>REQ. QTY</b></th>
            <th rowspan="2" style="background-color: #405e93; color: #ffffff; text-align: center; border: 1px solid #111; vertical-align: center;"><b>ISS. NO.</b></th>
            <th rowspan="2" style="background-color: #405e93; color: #ffffff; text-align: center; border: 1px solid #111; vertical-align: center;"><b>ISS. DATE</b></th>
            <th colspan="4" style="background-color: #405e93; color: #ffffff; text-align: center; border: 1px solid #111; vertical-align: center;"><b>REQUISITION</b></th>
            <th colspan="4" style="background-color: #405e93; color: #ffffff; text-align: center; border: 1px solid #111; vertical-align: center;"><b>ISSUE</b></th>
        </tr>
        <tr>
            <td style="background-color: #405e93; color: #ffffff; text-align: center; border: 1px solid #111;"><b>ROLL</b></td>
            <td style="background-color: #405e93; color: #ffffff; text-align: center; border: 1px solid #111;"><b>SHADE</b></td>
            <td style="background-color: #405e93; color: #ffffff; text-align: center; border: 1px solid #111;"><b>SHRINKAGE</b></td>
            <td style="background-color: #405e93; color: #ffffff; text-align: center; border: 1px solid #111;"><b>QTY</b></td>

            <td style="background-color: #405e93; color: #ffffff; text-align: center; border: 1px solid #111;"><b>ROLL</b></td>
            <td style="background-color: #405e93; color: #ffffff; text-align: center; border: 1px solid #111;"><b>SHADE</b></td>
            <td style="background-color: #405e93; color: #ffffff; text-align: center; border: 1px solid #111;"><b>SHRINKAGE</b></td>
            <td style="background-color: #405e93; color: #ffffff; text-align: center; border: 1px solid #111;"><b>QTY</b></td>
        </tr>
    </thead>
    <tbody>
        @foreach($export as $key => $data)
        @php
        $rowSpan = count($data['requisition_rolls']);
        
        if (count($data['issue_rolls']) > $rowSpan) {
            $rowSpan = count($data['issue_rolls']);
        }
        @endphp
        <tr>
            <td rowspan="{{ $rowSpan }}" style="text-align: center; border: 2px thick #111;  vertical-align: center;">{{ $key + 1 }}</td>
            <td rowspan="{{ $rowSpan }}" style="text-align: center; border: 2px thick #111;  vertical-align: center;">{{ $data['requisition_no'] }}</td>
            <td rowspan="{{ $rowSpan }}" style="text-align: center; border: 2px thick #111;  vertical-align: center;">{{ $data['requisition_date'] }}</td>
            <td rowspan="{{ $rowSpan }}" style="text-align: center; border: 2px thick #111;  vertical-align: center;">{{ $data['style'] }}</td>
            <td rowspan="{{ $rowSpan }}" style="text-align: center; border: 2px thick #111;  vertical-align: center;">{{ $data['order'] }}</td>
            <td rowspan="{{ $rowSpan }}" style="text-align: center; border: 2px thick #111;  vertical-align: center;">{{ $data['total_require_qty'] }}</td>
            <td rowspan="{{ $rowSpan }}" style="text-align: center; border: 2px thick #111;  vertical-align: center;">{{ $data['issue_date'] }}</td>
            <td rowspan="{{ $rowSpan }}" style="text-align: center; border: 2px thick #111;  vertical-align: center;">{{ $data['issue_no'] }}</td>

            <td style="text-align: center; border: 1px solid #111; background-color: #fff3d1;">{{ isset($data['requisition_rolls'][0]) ? $data['requisition_rolls'][0]['roll'] : '' }}</td>
            <td style="text-align: center; border: 1px solid #111; background-color: #fff3d1;">{{ isset($data['requisition_rolls'][0]) ? $data['requisition_rolls'][0]['shade'] : '' }}</td>
            <td style="text-align: center; border: 1px solid #111; background-color: #fff3d1;">{{ isset($data['requisition_rolls'][0]) ? $data['requisition_rolls'][0]['shrinkage_group'] : '' }}</td>
            <td style="text-align: center; border: 1px solid #111; background-color: #fff3d1;">{{ isset($data['requisition_rolls'][0]) ? $data['requisition_rolls'][0]['remaining_qty'] : '' }}</td>

            <td style="text-align: center; border: 1px solid #111; background-color: #daecfe">{{ isset($data['issue_rolls'][0]) ? $data['issue_rolls'][0]['roll'] : '' }}</td>
            <td style="text-align: center; border: 1px solid #111; background-color: #daecfe">{{ isset($data['issue_rolls'][0]) ? $data['issue_rolls'][0]['shade'] : '' }}</td>
            <td style="text-align: center; border: 1px solid #111; background-color: #daecfe">{{ isset($data['issue_rolls'][0]) ? $data['issue_rolls'][0]['shrinkage_group'] : '' }}</td>
            <td style="text-align: center; border: 1px solid #111; background-color: #daecfe">{{ isset($data['issue_rolls'][0]) ? $data['issue_rolls'][0]['remaining_qty'] : '' }}</td>
        </tr>
        @for($i = 1; $i <= $rowSpan - 1; $i++)
        <tr>
            <td style="text-align: center; border: 1px solid #111; background-color: #fff3d1;">{{ isset($data['requisition_rolls'][$i]) ? $data['requisition_rolls'][$i]['roll'] : '' }}</td>
            <td style="text-align: center; border: 1px solid #111; background-color: #fff3d1;">{{ isset($data['requisition_rolls'][$i]) ? $data['requisition_rolls'][$i]['shade'] : '' }}</td>
            <td style="text-align: center; border: 1px solid #111; background-color: #fff3d1;">{{ isset($data['requisition_rolls'][$i]) ? $data['requisition_rolls'][$i]['shrinkage_group'] : '' }}</td>
            <td style="text-align: center; border: 1px solid #111; background-color: #fff3d1;">{{ isset($data['requisition_rolls'][$i]) ? $data['requisition_rolls'][$i]['remaining_qty'] : '' }}</td>

            <td style="text-align: center; border: 1px solid #111; background-color: #daecfe">{{ isset($data['issue_rolls'][$i]) ? $data['issue_rolls'][$i]['roll'] : '' }}</td>
            <td style="text-align: center; border: 1px solid #111; background-color: #daecfe">{{ isset($data['issue_rolls'][$i]) ? $data['issue_rolls'][$i]['shade'] : '' }}</td>
            <td style="text-align: center; border: 1px solid #111; background-color: #daecfe">{{ isset($data['issue_rolls'][$i]) ? $data['issue_rolls'][$i]['shrinkage_group'] : '' }}</td>
            <td style="text-align: center; border: 1px solid #111; background-color: #daecfe">{{ isset($data['issue_rolls'][$i]) ? $data['issue_rolls'][$i]['remaining_qty'] : '' }}</td>
        </tr>
        @endfor
        @endforeach
    </tbody>
</table>