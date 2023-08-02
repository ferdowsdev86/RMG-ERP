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
            }
        </style>
    </head>
    <body>
        <h3 style="text-align: center">Consignment Monitoring Report</h3>
        <h5 style="text-align: center"> ({{ ucwords(str_replace('_',' ',$input['monitoring_type'] == 'depz_wise_report' ? 'epz_wise_report' : $input['monitoring_type'])) }}) </h5>
        @if($input['monitoring_type'] == 'buyer_wise_report')
            @foreach($data as $buyer => $reportData)
            <table id="customers" class="table table-bordered" style="margin-bottom: 30px;font-size: 8px;">
                <thead>
                <tr>
                    <td colspan="18" style="text-align: left">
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
            <table id="customers" class="table table-bordered" style="font-size: 7px;">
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
    </body>
</html>

