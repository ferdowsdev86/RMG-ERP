
@if($input['monitoring_type'] == 'buyer_wise_report')

    <div class="panel">
        <div class="panel-body">
            <div id="report_section" class="report_section">
                <div class="top_summery_section">
                    <div class="page-header">

                        <table style="width:100%;border:1px solid #ccc;margin-bottom:0;font-size:14px;text-align:left" border="1">
                            <tr>
                                <td colspan="17" style="margin:4px 10px; font-weight: bold; text-align: center; "><h4 style="text-transform: capitalize;"> Consignment Monitoring Report ({{ ucwords(str_replace('_',' ',$input['monitoring_type'])) }}) </h4> </td>
                            </tr>
                        </table>
                    </div>
                </div>


                @foreach($data as $buyer => $reportData)
                    <div class="content_list_section">
                        <table class="table table-bordered table-hover table-head" style="width:100%;border:1px solid #ccc;margin-bottom:0;font-size:14px;text-align:left" border="1" cellpadding="5">
                            <thead style="font-weight: bold; font-size:14px; text-align: center;">
                            <tr>
                                <th colspan="17" style="text-align: left">Buyer: {{ $buyer }}</th>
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
                                                            <td style="border:1px solid #ccc !important;text-align:right;" rowspan="{{ count($report['container_and_size']) }}">
                                                                <b>{{ array_key_exists($column['name'], $report) ? $report[$column['name']] : '' }}</b>
                                                            </td>
                                                        @else
                                                            <td style="border:1px solid #ccc !important;text-align:right;">
                                                                <b>{{ $container['name'].'/'.$container['size'] }}</b>
                                                            </td>
                                                        @endif
                                                    @endforeach
                                                </tr>
                                            @else
                                                <tr>
                                                    @foreach($input['columns'] as $column)
                                                        @if($column['name'] == 'container_and_size')
                                                            <td style="border:1px solid #ccc !important;text-align:right;">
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
                                                <td style="border:1px solid #ccc !important;text-align:right;">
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
                                                $ {{ $total_consignment_value }}
                                            @elseif($column['name'] == 'cbm')
                                                {{ $total_cbm }} M3
                                            @elseif($column['name'] == 'weight')
                                                {{ $total_weight }} kg
                                            @endif
                                        </b>
                                    </td>
                                @endforeach
                            </tr>
                            </tfoot>
                        </table>
                    </div>
                @endforeach


            </div>
        </div>
    </div>

{{--    @dd($data, $input)--}}

@else
    <div class="panel">
        <div class="panel-body">
            <div id="report_section" class="report_section">
                <div class="top_summery_section">
                    <div class="page-header">

                        <table style="width:100%;border:1px solid #ccc;margin-bottom:0;font-size:14px;text-align:left" border="1">
                            <tr>
                                <td colspan="{{ count($input['columns']) }}" style="margin:4px 10px; font-weight: bold; text-align: center; "><h4 style="text-transform: capitalize;">Consignment Monitoring Report ({{ ucwords(str_replace('_',' ',$input['monitoring_type'])) }}) </h4> </td>
                            </tr>
                        </table>
                    </div>
                </div>


                <div class="content_list_section">
                    <table class="table table-bordered table-hover table-head" style="width:100%;border:1px solid #ccc;margin-bottom:0;font-size:14px;text-align:left" border="1" cellpadding="5">
                        <thead style="font-weight: bold; font-size:14px; text-align: center;">
                        <tr>
                            @foreach($input['columns'] as $column)
                                <th style="border:1px solid #ccc !important;text-align:center;"><b>{{ ucwords(str_replace('_',' ',$column['name'])) }}</b></th>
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
                                                        <td style="border:1px solid #ccc !important;text-align:right;" rowspan="{{ count($report['container']) }}">
                                                            <b>{{ array_key_exists($column['name'], $report) ? $report[$column['name']] : '' }}</b>
                                                        </td>
                                                    @else
                                                        <td style="border:1px solid #ccc !important;text-align:right;">
                                                            <b>{{ $container['name'].'/'.$container['size'] }}</b>
                                                        </td>
                                                    @endif
                                                @endforeach
                                            </tr>
                                        @else
                                            <tr>
                                                @foreach($input['columns'] as $column)
                                                    @if($column['name'] == 'container')
                                                        <td style="border:1px solid #ccc !important;text-align:right;">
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
                                            <td style="border:1px solid #ccc !important;text-align:right;">
                                                @if($column['name'] != 'container')
                                                    <b>{{ array_key_exists($column['name'], $report) ? $report[$column['name']] : '' }}</b>
                                                @endif
                                            </td>
                                        @endforeach
                                    </tr>
                                @endif
                            @endforeach
                        @endforeach
                        </tbody>

                    </table>
                </div>
            </div>
        </div>
    </div>
@endif
