<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
    <style>
        body{
            font-family: "Roboto", sans-serif;
            margin: 0;
            padding:0;
        }
        table{
            /*border-collapse: collapse;*/
            border-collapse: collapse;
            width: 100%;
        }
        table th {
            white-space: nowrap;
        }
        table th, table td{
            border: 0.5px solid #b7b6b6;
            padding: 2px;
            text-align: center;
            font-size: 12pt;
        }
    </style>
</head>
<body onload="window.print()">

<table id="customers" class="table table-bordered" style="font-size: 7px;">
    <thead>
        <tr colspan="6" style="text-align: left;">{{ $data['stl_remark'] }} | {{ $data['po_remarks'] }}</tr>
        <tr colspan="6" style="text-align: left;">Cut No. {{ $data['cut_no'] }}/CL#{{$data['st_ls']}}</tr>
        <tr>
            <th colspan="5" style="text-align: left;">
                Number of Layers: {{ $data['num_of_item'] }}
            </th>
            <th style="text-align: left;">{{ $data['sg'] }}</th>
        </tr>
    </thead>
    <tbody>
        <tr>
            <th>Bundle No.</th>
            <th>Size</th>
            <th>Start Ply</th>
            <th>End Ply</th>
            <th>No of Pieces</th>
            <th>Shade</th>
        </tr>
        @php $g = 0; @endphp
        @foreach($data['records'] as $record)
            @foreach($record as $grp)
                @foreach($grp as $row)
                    <tr>
                        @php
                            $poNo = ($row->ref_po_no != null && $row->ref_po_no != '')?$row->ref_po_no:$row->po_no;
                        @endphp
                        <td>{{ $row->bundle_no }} &nbsp; &nbsp;  &nbsp; &nbsp; 
                            @if($row->bundle_category == 1)
                            ({{ $poNo }}) - {{ $row->country_name }}
                            @endif
                        </td>
                        <td>
                            {{ $row->size??'' }} 
                            ({{ $row->size_group??'' }}) - 
                            Group: {{ $data['group_list'][$g]??'' }}</td>
                        <td>{{ $row->start_ply }}</td>
                        <td>{{ $row->end_ply }}</td>
                        <td>{{ $row->qty }}</td>
                        <td>{{ $row->shade }} {{ $row->shade_remarks }}</td>
                    </tr>
                @endforeach
                <tr>
                    <td colspan="4"><b style="text-align:right">&nbsp;</b></td>
                    <td><b class="text-center">{{ collect($grp)->sum('qty')??0 }}</b></td>
                    <td></td>
                </tr>
                @php $g++; @endphp
            @endforeach
            
        @endforeach
        <tr>
            <td colspan="5"></td>
            <td style="font-weight: 700; font-size: 16px;">{{ $data['total_qty'] }}</td>
        </tr>
    </tbody>
</table>

</body>
</html>

