
@if($input['monitoring_type'] == 'buyer_wise_report')

    <div class="panel">
        <div class="panel-body">
            <div id="report_section" class="report_section">
                <div class="top_summery_section">
                    <div class="page-header">

                        <table style="width:100%;border:1px solid #ccc;margin-bottom:0;font-size:14px;text-align:left" border="1">
                            <tr>
                                <td colspan="17" style="margin:4px 10px; font-weight: bold; text-align: center; "><h4 style="text-transform: capitalize;"> Consignment Monitoring FOC Report ({{ ucwords(str_replace('_',' ',$input['monitoring_type'])) }}) </h4> </td>
                            </tr>
                        </table>
                    </div>
                </div>

                <div class="top_summery_section">
                    <div class="page-header">

                        <table style="width:100%;border:1px solid #ccc;margin-bottom:0;font-size:14px;text-align:left" border="1">
                            <tr>
                                <td colspan="4"></td>
                                <td colspan="1" style="margin:4px 10px; font-weight: bold; text-align: center;background-color:#C5E1C2;color:#FFFFFF;">Delivered</td>
                                <td colspan="1" style="margin:4px 10px; font-weight: bold; text-align: center;background-color:#73AFFF;color:#FFFFFF;">Doc. Dispatch</td>
                                <td colspan="1" style="margin:4px 10px; font-weight: bold; text-align: center;background-color:#F5FF7B;color:#000000;">Vsl Berth</td>
                            </tr>
                        </table>
                    </div>
                </div>

                @foreach($data as $buyer => $reportData)
                    <div class="content_list_section">
                        <table class="table table-bordered table-hover table-head" style="width:100%;border:1px solid #ccc;margin-bottom:0;font-size:14px;text-align:left" border="1" cellpadding="5">
                            <thead style="font-weight: bold; font-size:14px; text-align: center;">
                                <tr>
                                    <th colspan="17" style="text-align: left"><b>Buyer: {{ $buyer }}</b></th>
                                </tr>
                                <tr>
                                    @foreach($input['focColumns'] as $column)
                                        <th style="border: 2px solid #000000; background: #089bab; color: #FFFFFF; text-align: center"><b>{{ ucwords(str_replace('_',' ',$column['name'])) }}</b></th>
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
                    </div>
                @endforeach


            </div>
        </div>
    </div>

@else
    <div class="panel">
        <div class="panel-body">
            <div id="report_section" class="report_section">
                <div class="top_summery_section">
                    <div class="page-header">

                        <table style="width:100%;border:1px solid #ccc;margin-bottom:0;font-size:14px;text-align:left" border="1">
                            <tr>
                                <td colspan="{{ count($input['columns']) }}" style="margin:4px 10px; font-weight: bold; text-align: center; "><h4 style="text-transform: capitalize;">Consignment Monitoring FOC Report ({{ ucwords(str_replace('_',' ',$input['monitoring_type'])) }}) </h4> </td>
                            </tr>
                        </table>
                    </div>
                </div>

                <div class="top_summery_section">
                    <div class="page-header">

                        <table style="width:100%;border:1px solid #ccc;margin-bottom:0;font-size:14px;text-align:left" border="1">
                            <tr>
                                <td colspan="4"></td>
                                <td colspan="1" style="margin:4px 10px; font-weight: bold; text-align: center;background-color:#C5E1C2;color:#FFFFFF;">Delivered</td>
                                <td colspan="1" style="margin:4px 10px; font-weight: bold; text-align: center;background-color:#73AFFF;color:#FFFFFF;">Doc. Dispatch</td>
                                <td colspan="1" style="margin:4px 10px; font-weight: bold; text-align: center;background-color:#F5FF7B;color:#000000;">Vsl Berth</td>
                            </tr>
                        </table>
                    </div>
                </div>

                <div class="content_list_section">
                    <table class="table table-bordered table-hover table-head" style="width:100%;border:1px solid #ccc;margin-bottom:0;font-size:14px;text-align:left" border="1" cellpadding="5">
                        <thead style="font-weight: bold; font-size:14px; text-align: center;">
                            <tr>
                                @foreach($input['focColumns'] as $column)
                                    <th style="border: 2px solid #000000; background: #089bab; color: #FFFFFF; text-align: center"><b>{{ ucwords(str_replace('_',' ',$column['name'])) }}</b></th>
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
                                        {{ isset($item->{$column['name']}) ? $item->{$column['name']} : '' }}
                                    </td>
                                @endforeach
                            </tr>
                            @endforeach
                        </tbody>

                    </table>
                </div>
            </div>
        </div>
    </div>
@endif
