<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>{{$data['title']}}</title>
    <style>
        @page { margin: 25px; }
        body { margin: 0; font-family: Poppins, sans-serif; }
        .header, .footer { text-align: center; position: relative; }
        .content { page-break-inside: auto; }
        .table-heading th, .table-heading td { font-size: 10px; padding: 0 !important; }
        .table-heading p { font-size: 12px; padding: 0 !important; margin: 0 !important; }
        .table-authorize { font-size: 12px; padding: 0 !important; }
        .text-center { text-align: center; }
        .text-left { text-align: left; }
        .text-right { text-align: right; }
        .text-justify { text-align: justify; }
        .terms_conditions { font-size: 12px; }
        .terms_conditions table { font-size: 12px; }
        .table-head th, .table-head td { font-size: 9px; vertical-align: middle; }
        .table-head th { white-space: nowrap; }
        .table-bordered { border: 1px solid #000; }
        table { border-collapse: collapse; }
        table tr { page-break-inside: avoid; }
        .table-bordered th, .table-bordered td { border: 1px solid #000; }
        .table-bordered td { padding: 3px 10px; }
        .terms_conditions table td { vertical-align: top; padding: 3px 10px; }
        .bg-primary { background-color: #089bab; }
        .text-white { color: white; }
        .line-bg { background: #d5ffc2; }
        .floor-bg { background: #d7f9ff; }
        .total-bg { background: #fffbd7; }
        .teal-bg{background: #E0F2F1;}
        .orange-bg{background: #FFF3E0;}
    </style>
</head>
<body>
@foreach($data['report'] as $key =>  $value)
<div class="content" style="{{$key != 0 ? 'page-break-before:always;' : ''}}">
    <table style="width: 100%;" border="0">
        <tr>
            <td style="width: 100%;text-align:center;">
                <h3 style="text-transform: uppercase;font-size:14px;">{{$value['unit_name']}}</h3>
                <h4 style="text-transform: uppercase;font-size:13px;">{{$data['title']}}</h4>
                <h5 style="text-transform: uppercase;font-size:12px;">{{$data['date']}}</h5>
            </td>
        </tr>
    </table>
    <table class="table table-bordered table-hover table-head" style="width:100%;margin-top:20px;margin-bottom:0;font-size:14px;text-align:left" cellpadding="5">
        <thead class="table-head">
            <tr>
                <th class="bg-primary text-white text-center">LINE</th>
                <th class="bg-primary text-white text-center">BUYER</th>
                <th class="bg-primary text-white text-center">STYLE</th>
                <th class="bg-primary text-white text-center">ORDER</th>
                <th class="bg-primary text-white text-center">PO NO</th>
                <th class="bg-primary text-white text-center">DELIVERY DATE</th>
                <th class="bg-primary text-white text-center">COLOR</th>
                <th class="bg-primary text-white text-center">OR/Qty</th>
                <th class="bg-primary text-white text-center">D/INPUT</th>
                <th class="bg-primary text-white text-center">T/INPUT</th>
                <th class="bg-primary text-white text-center">D/OUTPUT</th>
                <th class="bg-primary text-white text-center">T/OUTPUT</th>
                <th class="bg-primary text-white text-center">T/REJECT</th>
                <th class="bg-primary text-white text-center">WIP</th>
           </tr>
        </thead>
        <tbody>
            @foreach ($value['floors'] as $floor)
                @foreach ($floor['lines'] as $line)
                    @foreach ($line['po_list'] as $po)
                        <tr>
                            <td>{{ $line['name'] }}</td>
                            <td style="white-space: nowrap;overflow: hidden;text-overflow: ellipsis;max-width: 150px;">{{ $po['os_order_no'] ? 'GSL' : $po['b_name'] }}</td>
                            <td style="white-space: nowrap;overflow: hidden;text-overflow: ellipsis;max-width: 150px;">{{ $po['os_style'] ? $po['os_style'] : $po['stl_no'] }}</td>
                            <td style="text-align: center;">{{ $po['os_order_no'] ? $po['os_order_no'] : $po['order_no']  }}</td>
                            <td style="text-align: center;white-space: nowrap;">{{ $po['po_no'] }}</td>
                            <td style="text-align: center;white-space: nowrap;">{{ $po['po_ex_fty'] }}</td>
                            <td style="white-space: nowrap;overflow: hidden;text-overflow: ellipsis;max-width: 150px;">{{ $po['clr_name'] }}</td>
                            <td style="text-align: center;">{{ $po['po_qty'] }}</td>
                            <td style="text-align: center;"><b>{{ $po['day_in'] }}</b></td>
                            <td style="text-align: center;">{{ $po['total_in'] }}</td>
                            <td style="text-align: center;"><b>{{ $po['day_out'] }}</b></td>
                            <td style="text-align: center;">{{ $po['total_out'] }}</td>
                            <td style="text-align: center;">{{ $po['total_reject'] }}</td>
                            <td style="text-align: center;"><b>{{ $po['wip'] }}</b></td>
                        </tr>
                    @endforeach
                    <tr>
                        <td style="background:#d5ffc2;white-space: nowrap;"><b> Line: {{ $line['name'] }}</b></td>
                        <td style="background:#d5ffc2;text-align: center;"><b>{{ $line['total_buyer'] }}</b></td>
                        <td style="background:#d5ffc2;text-align: center;"><b>{{ $line['total_style'] }}</b></td>
                        <td style="background:#d5ffc2;text-align: center;"><b>{{ $line['total_order'] }}</b></td>
                        <td style="background:#d5ffc2;text-align: center;"><b>{{ $line['total_po'] }}</b></td>
                        <td style="background:#d5ffc2;text-align: center;"></td>
                        <td style="background:#d5ffc2;text-align: center;"><b>{{ $line['total_clr'] }}</b></td>
                        <td style="background:#d5ffc2;text-align: center;"><b>{{ $line['total_po_qty'] }}</b></td>
                        <td style="background:#d5ffc2;text-align: center;"><b>{{ $line['total_day_in'] }}</b></td>
                        <td style="background:#d5ffc2;text-align: center;"><b>{{ $line['total_in'] }}</b></td>
                        <td style="background:#d5ffc2;text-align: center;"><b>{{ $line['total_day_out'] }}</b></td>
                        <td style="background:#d5ffc2;text-align: center;"><b>{{ $line['total_out'] }}</b></td>
                        <td style="background:#d5ffc2;text-align: center;"><b>{{ $line['total_reject'] }}</b></td>
                        <td style="background:#d5ffc2;text-align: center;"><b>{{ $line['total_wip'] }}</b></td>
                    </tr>
                @endforeach
                <tr>
                    <td style="white-space: nowrap;background:#d7f9ff;"><b>Floor: {{ $floor['name'] }}</b></td>
                    <td style="text-align: center;background:#d7f9ff;"></td>
                    <td style="text-align: center;background:#d7f9ff;"></td>
                    <td style="text-align: center;background:#d7f9ff;"></td>
                    <td style="text-align: center;background:#d7f9ff;"></td>
                    <td style="text-align: center;background:#d7f9ff;"></td>
                    <td style="text-align: center;background:#d7f9ff;"></td>
                    <td style="text-align: center;background:#d7f9ff;"><b>{{ $floor['total_po_qty'] }}</b></td>
                    <td style="text-align: center;background:#d7f9ff;"><b>{{ $floor['total_day_in'] }}</b></td>
                    <td style="text-align: center;background:#d7f9ff;"><b>{{ $floor['total_in'] }}</b></td>
                    <td style="text-align: center;background:#d7f9ff;"><b>{{ $floor['total_day_out'] }}</b></td>
                    <td style="text-align: center;background:#d7f9ff;"><b>{{ $floor['total_out'] }}</b></td>
                    <td style="text-align: center;background:#d7f9ff;"><b>{{ $floor['total_reject'] }}</b></td>
                    <td style="text-align: center;background:#d7f9ff;"><b>{{ $floor['total_wip'] }}</b></td>
                </tr>
            @endforeach
            <tr class="sticky-footer">
                <td style="background:#fffbd7;white-space: nowrap;"><b>Grand Total</b></td>
                <td style="text-align: center;background:#fffbd7;"></td>
                <td style="text-align: center;background:#fffbd7;"></td>
                <td style="text-align: center;background:#fffbd7;"></td>
                <td style="text-align: center;background:#fffbd7;"></td>
                <td style="text-align: center;background:#fffbd7;"></td>
                <td style="text-align: center;background:#fffbd7;"></td>
                <td style="text-align: center;background:#fffbd7;"><b>{{ $value['total_po_qty'] }}</b></td>
                <td style="text-align: center;background:#fffbd7;"><b>{{ $value['total_day_in'] }}</b></td>
                <td style="text-align: center;background:#fffbd7;"><b>{{ $value['total_in'] }}</b></td>
                <td style="text-align: center;background:#fffbd7;"><b>{{ $value['total_day_out'] }}</b></td>
                <td style="text-align: center;background:#fffbd7;"><b>{{ $value['total_out'] }}</b></td>
                <td style="text-align: center;background:#fffbd7;"><b>{{ $value['total_reject'] }}</b></td>
                <td style="text-align: center;background:#fffbd7;"><b>{{ $value['total_wip'] }}</b></td>
            </tr>
        </tbody>
    </table>
</div>
@endforeach
</body>
</html>
