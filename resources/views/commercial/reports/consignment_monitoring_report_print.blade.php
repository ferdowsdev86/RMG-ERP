<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
    <style>
        body{
            font-family: Poppins, sans-serif;
            font-weight: 500;
            margin: 0;
            padding:0;
        }
        .empty-cell {
            border: 1px solid white !important;
            background: white;
            padding: 5px;
        }
        .text-center{text-align: center;}
        .text-left{text-align: left;}
        .text-right{text-align: right;}
        .text-justify{text-align: justify;}
        .table-bordered {
            border: 1px solid #dee2e6;
        }
        table {
            border-collapse: collapse;
        }
        .table-bordered thead th, .table-bordered thead td {
            border-bottom-width: 2px;

        }
        .table-bordered thead th {
            border-bottom: 2px solid #dee2e6;
        }
        .table-bordered th, .table-bordered td {
            border: 1px solid #dee2e6;
        }
        .table-bordered td {
            padding: 3px 10px;
        }

        #customers {
            font-family: Arial, Helvetica, sans-serif;
            border-collapse: collapse;
            width: 100%;
            font-size: 12px;
        }

        #customers td, #customers th {
            border: 1px solid #ddd;
            padding: 8px;
        }

        /*#customers tr:nth-child(even){background-color: #f2f2f2;}*/

        /*#customers tr:hover {background-color: #ddd;}*/

        #customers th {
            padding-top: 12px;
            padding-bottom: 12px;
            text-align: left;
            background-color: rgb(203, 217, 218);
            color: black;
        }
        .close-button{
            float: right;
            margin-right: 40px;
            background-color: #ea5885;
            height: 30px;
            width: 70px;
            color: white;
            border-radius: 12px;
            border-color: #ea5885;
            cursor: pointer;
        }
        .print{
            float: right;
            margin-right: 10px;
            background-color: #125a80;
            height: 30px;
            width: 70px;
            color: white;
            border-radius: 12px;
            border-color: #125a80;
            cursor: pointer;
        }
        @media print
        {
            #customers{
                font-size: 8px;
            }
            .print, .close-button
            {
                display: none !important;
            }

            #customers th {
                padding-top: 12px;
                padding-bottom: 12px;
                text-align: left;
                background-color: rgb(203, 217, 218);
                color: black;
            }
            #customers table th {
                white-space: nowrap;
            }
        }
    </style>
</head>
<body>
<button class="close-button" type="button" onclick="window.close()">Close</button>
<button class="print" type="button" onclick="window.print()">Print</button>
<h3 style="text-transform: capitalize;text-align: center;font-family: 'Arial Black'">Consignment Monitoring Report</h3>
<h5 style="text-transform: capitalize;text-align: center;font-family: 'Arial Black'"> ({{ ucwords(str_replace('_',' ',$input['monitoring_type'])) }}) </h5>
@if($input['monitoring_type'] == 'buyer_wise_report')
    @foreach($data as $buyer => $reportData)
    <table id="customers" class="table table-bordered" style="margin-bottom: 30px;font-size: 8px;">
        <thead>
        <tr>
            <td colspan="17" style="text-align: left">
                <b>Buyer: {{ $buyer }}</b>
            </td>
        </tr>
        <tr>
            @foreach($input['columns'] as $column)
                <th style="border:1px solid #ccc !important;text-align:center;"><b>{{ ucwords(str_replace('_',' ',$column['name'])) }}</b></th>
            @endforeach
        </tr>
        </thead>
        <tbody>
        @php
            $total_consignment_value = 0;
            $total_cbm = 0;
            $total_weight = 0;
        @endphp
        @foreach($reportData as $report_key => $report)
            @if(count($report['container_and_size']))
                @foreach($report['container_and_size'] as $container_key => $container)
                    @if($container_key == 0)
                        <tr>
                            @foreach($input['columns'] as $column)
                                @if($column['name'] != 'container_and_size')
                                    <td rowspan="{{ count($report['container_and_size']) }}">
                                        <b>{{ array_key_exists($column['name'], $report) ? $report[$column['name']] : '' }}</b>
                                    </td>
                                @else
                                    <td>
                                        <b>{{ $container['name'].'/'.$container['size'] }}</b>
                                    </td>
                                @endif
                            @endforeach
                        </tr>
                    @else
                        <tr>
                            @foreach($input['columns'] as $column)
                                @if($column['name'] == 'container_and_size')
                                    <td>
                                        <b>{{ $container['name'].'/'.$container['size'] }}</b>
                                    </td>
                                @endif
                            @endforeach
                        </tr>
                    @endif
                @endforeach
            @else
                <tr>
                    @foreach($input['columns'] as $column)
                        <td>
                            @if($column['name'] != 'container_and_size')
                                <b>{{ array_key_exists($column['name'], $report) ? $report[$column['name']] : '' }}</b>
                            @endif
                        </td>
                    @endforeach
                </tr>
            @endif
            @php
                $total_consignment_value += (float)$report['consignment_value'];
                $total_cbm += (float)$report['cbm'];
                $total_weight += (float)$report['weight'];
            @endphp
        @endforeach
        </tbody>
        <tfoot>
        <tr>
            @foreach($input['columns'] as $column)
            <td>
                <b>
                    @if($column['name'] == 'file_no')
                        Total: {{ count($reportData) }}
                    @elseif($column['name'] == 'consignment_value')
                        ${{ $total_consignment_value }}
                    @elseif($column['name'] == 'cbm')
                        {{ $total_cbm }}M3
                    @elseif($column['name'] == 'weight')
                        {{ $total_weight }}kg
                    @endif
                </b>
            </td>
            @endforeach
        </tr>
        </tfoot>
    </table>
    @endforeach
@else
    <table id="customers" class="table table-bordered" style="font-size: 8px">
    <thead>
    <tr>
        @foreach($input['columns'] as $column)
            <th><b>{{ ucwords(str_replace('_',' ',$column['name'])) }}</b></th>
        @endforeach
    </tr>
    </thead>
    <tbody>
        @foreach($data as $key => $reportData)
            @foreach($reportData as $report_key => $report)
                @if(count($report['container']))
                    @foreach($report['container'] as $container_key => $container)
                        @if($container_key == 0)
                            <tr>
                                @foreach($input['columns'] as $column)
                                    @if($column['name'] != 'container')
                                        <td rowspan="{{ count($report['container']) }}">
                                            {{ array_key_exists($column['name'], $report) ? $report[$column['name']] : '' }}
                                        </td>
                                    @else
                                        <td>
                                            {{ $container['name'].'/'.$container['size'] }}
                                        </td>
                                    @endif
                                @endforeach
                            </tr>
                        @else
                            <tr>
                                @foreach($input['columns'] as $column)
                                    @if($column['name'] == 'container')
                                        <td>
                                            {{ $container['name'].'/'.$container['size'] }}
                                        </td>
                                    @endif
                                @endforeach
                            </tr>
                        @endif
                    @endforeach
                @else
                    <tr>
                        @foreach($input['columns'] as $column)
                            <td>
                                @if($column['name'] != 'container')
                                    {{ array_key_exists($column['name'], $report) ? $report[$column['name']] : '' }}
                                @endif
                            </td>
                        @endforeach
                    </tr>
                @endif
            @endforeach
        @endforeach
    </tbody>
</table>
@endif
<script>
    window.print()
</script>
</body>
</html>

