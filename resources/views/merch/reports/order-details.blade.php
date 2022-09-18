<div class="panel">
    <div class="panel-body">
        <div id="report_section" class="report_section">
            <div class="top_summery_section">
                <div class="page-header">

                    <table style="width:100%;border:1px solid #ccc;margin-bottom:0;font-size:14px;text-align:left" border="1">

                        <tr>
                            <td colspan="17" style="margin:4px 10px; font-weight: bold; text-align: center; "><h4 style="text-transform: capitalize;">Order Details Report - {{$data->month_year}}</h4> </td>
                            
                            <h5 >Unit: <span class="font-weight-bold">{{$data->unit}}</span> </h5>
                        </tr>
                        <tr>
                            <td colspan="17" style="margin:4px 10px; font-weight: bold; text-align: center; "><h4 style="text-transform: capitalize;"> Unit: {{$data->unit}} </h4> </td>
                        </tr>
                        <tr>
                            <td colspan="3" style="text-align: center;"><b>Total Quantity: </b> {{ $data->total_qty }}</td>
                            <td colspan="3" style="text-align: center;"><b>Total SAH: </b> {{ $data->total_sah }}</td>
                            <td colspan="3" style="text-align: center;"><b>Total Fob: </b> {{ $data->total_fob }}</td>
                            <td colspan="3" style="text-align: center;"><b>Total CM: </b> {{ $data->total_cm }}</td>
                            <td colspan="3" style="text-align: center;"><b>Total Wash: </b> {{ $data->total_wash }}</td>
                            
                            
                        </tr>
                    </table>
                </div>
            </div>
            <div class="content_list_section">
                <table class="table table-bordered table-hover table-head" style="width:100%;border:1px solid #ccc;margin-bottom:0;font-size:14px;text-align:left" border="1" cellpadding="5">
                    <thead style="font-weight: bold; font-size:14px; text-align: center;">
                        <tr>

                            <th style="border:1px solid #ccc !important;">SL</th>
                            
                            @foreach($data->input['columns'] as $col)
                                @if($col['name'] != 'wash_type')
                                <th style="border:1px solid #ccc !important;">{{ ucwords(str_replace('_',' ',$col['name'])) }}</th>
                                @endif
                            @endforeach
                            @foreach ($data->wash_columns as $value)
                            <th style="border:1px solid #ccc !important;">{{ ucwords(str_replace('_',' ',$value)) }}</th>
                            @endforeach
                        </tr>
                    </thead>
                    <tbody>
                        @php $i = 0; @endphp
                        @if(count($data->report) > 0)
                            @foreach($data->group_report as $key => $resData)
                                <tr>
                                    <td style="border:1px solid #ccc !important;" colspan="{{ count($data->input['columns']) }}"><h4>{{ $key }}</h4></td>
                                </tr>
                                @foreach($resData->data as $d)
                                <tr>
                                    <td style="border:1px solid #ccc !important;"> {{ ++$i }} </td>
                                    @foreach($data->input['columns'] as $col)
                                        @if($col['name'] != 'wash_type')
                                        <td style="border:1px solid #ccc !important;">
                                            @php
                                                $cols = $col['name'];
                                            @endphp
                                            {{ $d->$cols }}
                                        </td>
                                        @endif
                                    @endforeach    
                                
                                    @foreach ($data->wash_columns as $value)
                                        <td style="border:1px solid #ccc !important;">
                                        @if(isset($d->wash_type_data[$value]))
                                            {{ $d->wash_type_data[$value] }}
                                        @endif
                                        </td>
                                    @endforeach
                                </tr>
                                @endforeach
                                <tr>
                                    <td>
                                        <b style="font-weight:bold" class="fwb">Total:</b>
                                    </td>
                                    @foreach($data->input['columns'] as $col)
                                    @if($col['name'] != 'wash_type')
                                    <td style="border:1px solid #ccc !important;">
                                        
                                        <b style="font-weight:bold" class="fwb">
                                            {{ $resData->summary[$col['name']]??'' }}
                                        </b>
                                    </td>
                                    @endif
                                    @endforeach
                                </tr>
                            @endforeach
                        @endif
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
