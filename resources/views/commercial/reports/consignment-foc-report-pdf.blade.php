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
            .report {
                margin-bottom: 10px;
            }

            .footer {
                bottom: 0px;
                width: 100%;
                text-align: center;
                position: fixed;
            }
            .pagenum:before {
                content: counter(page);
            }
        </style>
    </head>
    <body>
        <div class="report">

            <h3 style="text-align: center">Consignment Monitoring FOC Report</h3>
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
                        @foreach($input['focColumns'] as $column)
                            <th style="border:1px solid #ccc !important;text-align:center;"><b>{{ ucwords(str_replace('_',' ',$column['name'])) }}</b></th>
                        @endforeach
                    </tr>
                    </thead>
                    <tbody>
                        @foreach($reportData as $key => $item)
                            @php
                                $bgColor = '#FFFFFF';
                                $textColor = '#000000';
                                
                                if ($item->delivery_date) {
                                    $bgColor = '#73AFFF';
                                    $textColor = '#000000';
                                }
                                if ($item->doc_dispatch_date) {
                                    $bgColor = '#C5E1C2';
                                    $textColor = '#000000';
                                }
                                if ($item->vsl_berth) {
                                    $bgColor = '#F5FF7B';
                                    $textColor = '#000000';
                                }
                            @endphp
                            <tr>
                                @foreach($input['focColumns'] as $column)
                                    <td style="background-color: {{ $bgColor }}; color: {{ $textColor }}; border: 1px solid #000000;">
                                        {{ isset($item->{$column['name']}) ? $item->{$column['name']} : '' }}
                                    </td>
                                @endforeach
                            </tr>
                        @endforeach
                    </tbody>
                </table>
                @endforeach
            @else
            <!-- <div class="top_summery_section">
                <div class="page-header">

                    <table style="width:100%;border:1px solid #ccc;margin-bottom:0;font-size:14px;text-align:left" border="1">
                        <tr>
                            <td colspan="1" style="margin:4px 10px; font-weight: bold; text-align: center;background-color:#C5E1C2;color:#FFFFFF;">Delivered</td>
                            <td colspan="1" style="margin:4px 10px; font-weight: bold; text-align: center;background-color:#73AFFF;color:#FFFFFF;">Doc. Dispatch</td>
                            <td colspan="1" style="margin:4px 10px; font-weight: bold; text-align: center;background-color:#F5FF7B;color:#000000;">Vsl Berth</td>
                        </tr>
                    </table>
                </div>
            </div> -->
            <table id="customers" class="table table-bordered" style="font-size: 7px;">
                <thead>
                <tr>
                    @foreach($input['focColumns'] as $column)
                        <th><b>{{ ucwords(str_replace('_',' ',$column['name'])) }}</b></th>
                    @endforeach
                </tr>
                

                </thead>
                <tbody>
                    @foreach($data as $key => $item)
                        @php
                            $bgColor = '#FFFFFF';
                            $textColor = '#000000';
                            
                            if ($item->delivery_date) {
                                $bgColor = '#73AFFF';
                                $textColor = '#000000';
                            }
                            if ($item->doc_dispatch_date) {
                                $bgColor = '#C5E1C2';
                                $textColor = '#000000';
                            }
                            if ($item->vsl_berth) {
                                $bgColor = '#F5FF7B';
                                $textColor = '#000000';
                            }
                        @endphp
                    <tr>
                        @foreach($input['focColumns'] as $column)
                            <td style="background-color: {{ $bgColor }}; color: {{ $textColor }}; border: 1px solid #000000;">
                                <b>
                                    {{ isset($item->{$column['name']}) ? $item->{$column['name']} : '' }}
                                </b>
                            </td>
                        @endforeach
                    </tr>
                    @endforeach
                </tbody>
            </table>
            @endif

        </div>
        <!-- <div class="footer">
            Pg. <span class="pagenum"></span>
        </div> -->
    </body>
</html>

