<div class="panel">
    <div class="panel-body">
        <div id="report_section" class="report_section">
            <div class="top_summery_section">
                <div class="page-header">

                    <table style="width:100%;border:1px solid #ccc;margin-bottom:0;font-size:14px;text-align:left" border="1">
                        @php
                            if($input['report_type'] == 'shipment_schedule' || $input['report_type'] == 'order_details' || $input['report_type'] == 'pcd_incorrect' || $input['report_type'] == 'style_details')
                            {
                                $totalCol = (count($input['columns']) + count($wash_columns)) - 1;
                            }else{
                                $totalCol = count($input['columns']) + 1;
                            }

                        @endphp
                        <tr>
                            <td colspan="{{ $totalCol }}" style="margin:4px 10px; font-weight: bold; text-align: center; "><h4 style="text-transform: capitalize;"> {{ ucwords(str_replace('_',' ',$input['report_type'])).' Report' }} </h4> </td>
                        </tr>
                        @if($input['report_type'] == 'order_po_details')
                        <tr>
                            <td colspan="{{ $totalCol }}" style="margin:4px 10px; font-weight: bold; text-align: center; text-transform:capitalize"><h4>Total Order : {{ $total_order }}</h4> </td>
                        </tr>
                        @endif
                        @if($input['report_type'] == 'shipment_schedule')
                            @if(isset($from_date) && isset($to_date))
                            <tr>
                                <td colspan="2"  style="text-align:left;"><b>Unit: </b>{{$unit}}</td>
                                <td colspan="{{ $totalCol > 4 ? ($totalCol - 4) : 1 }}" style="text-align: center;"><b>Date: </b>{{$from_date.' - '.$to_date}}</td>
                                <td colspan="2" style="text-align:right;"></td>
                            </tr>
                            @else
                            <tr>
                                <td colspan="{{ $totalCol }}"  style="text-align:center;"><b>Unit: </b>{{$unit}}</td>
                            </tr>
                            @endif
                        @endif
                        @if($input['report_type'] == 'shipment_schedule' || $input['report_type'] == 'order_details' || $input['report_type'] == 'pcd_incorrect' || $input['report_type'] == 'style_details')
                            <tr>
                                @if($input['report_type'] == 'order_details' || $input['report_type'] == 'pcd_incorrect')
                                <td class="text-left" colspan="2"><b>Total Order: {{ $total_order }}</b></td>
                                <td></td>
                                @endif
                                @if($input['report_type'] == 'shipment_schedule')
                                <td class="text-left" colspan="2"><b>Total PO Qty: {{ $total_po_qty }}</b></td>
                                <td></td>
                                @endif

                                <td class="text-left" colspan="2"><b>Total CM: {{ $total_cm > 0 ? number_format($total_cm,2,'.','') : '0' }}</b></td>
                                <td></td>
                                <td class="text-left" colspan="2"><b>Total Wash: {{ $total_wash > 0 ? number_format($total_wash,2,'.','') : '0' }}</b></td>
                                <td></td>
                                <td class="text-left" colspan="2"><b>Total Fob: {{ $total_fob > 0 ? number_format($total_fob,2,'.','') : '0' }}</b></td>
                            </tr>
                        @endif
                    </table>
                </div>
            </div>
            <div class="content_list_section">
                <table class="table table-bordered table-hover table-head" style="width:100%;border:1px solid #ccc;margin-bottom:0;font-size:14px;text-align:left" border="1" cellpadding="5">
                    <thead style="font-weight: bold; font-size:14px; text-align: center;">
                        <tr>
                            <th style="border:1px solid #ccc !important;font-weight:bold;">SL</th>
                            @foreach($input['columns'] as $col)
                                @if($input['report_type'] == 'shipment_schedule' || $input['report_type'] == 'order_details' || $input['report_type'] == 'pcd_incorrect' || $input['report_type'] == 'style_details' || $input['report_type'] == 'pi_details')
                                @if($col['name'] != 'wash_type')
                                <th style="border:1px solid #ccc !important;font-weight:bold;">{{ ucwords(str_replace('_',' ',$col['name'])) }}</th>
                                @endif
                                @endif
                            @endforeach
                            @if($input['report_type'] == 'shipment_schedule' || $input['report_type'] == 'order_details' || $input['report_type'] == 'style_details')
                                @foreach ($wash_columns as $value)
                                <th style="border:1px solid #ccc !important;font-weight:bold;">{{ ucwords(str_replace('_',' ',$value)) }}</th>
                                @endforeach
                            @endif
                        </tr>
                    </thead>
                    <tbody>
                    @php $i = 0; @endphp
                    @if(count($data) > 0)

                        @if($input['report_type'] == 'order_details')
                        @foreach($data as $buyer)
                            <tr><td colspan="{{count($input['columns'])}}"><b>{{$buyer[0]->buyer}}</b></td></tr>
                            @foreach ($buyer as $d)
                            <tr>
                                <td style="border:1px solid #ccc !important;"> {{ ++$i }} </td>
                                @foreach($input['columns'] as $col)
                                    @if($col['name'] != 'wash_type')
                                    <td style="border:1px solid #ccc !important;">
                                        @php
                                            $cols = $col['name'];
                                        @endphp
                                        {{ $d->$cols }}
                                    </td>
                                    @endif
                                @endforeach

                                @foreach ($wash_columns as $value)
                                    <td style="border:1px solid #ccc !important;">
                                    @if(isset($d->wash_type_data[$value]))
                                        {{ $d->wash_type_data[$value] }}
                                    @endif
                                    </td>
                                @endforeach
                            </tr>
                            @endforeach
                            <tr>
                                <td></td>
                                @foreach($input['columns'] as $col)
                                @if($col['name'] == 'order_no')
                                <td><b>{{$buyer[0]->buyer}} TOTAL</b></td>
                                @elseif ($col['name'] == 'order_qty')
                                <td><b>{{collect($buyer)->reduce(function($total,$order){
                                    return $total + ($order->order_qty ?? 0);
                                },0)}}</b></td>
                                @elseif ($col['name'] == 'cm')
                                <td><b>{{collect($buyer)->reduce(function($total,$order){
                                    return $total + ($order->cm ?? 0);
                                },0)}}</b></td>
                                @elseif ($col['name'] == 'wash_cm')
                                <td><b>{{collect($buyer)->reduce(function($total,$order){
                                    return $total + ($order->wash_cm == 'N/A' ? 0 : $order->wash_cm);
                                },0)}}</b></td>
                                @elseif ($col['name'] == 'total_fob')
                                <td><b>{{collect($buyer)->reduce(function($total,$order){
                                    return $total + ($order->total_fob ?? 0);
                                },0)}}</b></td>
                                @else
                                <td></td>
                                @endif

                                @endforeach
                            </tr>
                        @endforeach
                        @else
                            @foreach($data as $d)
                                <?php //dd($d); ?>
                                <tr>
                                    <td style="border:1px solid #ccc !important;"> {{ ++$i }} </td>
                                    @if($input['report_type'] == 'shipment_schedule' || $input['report_type'] == 'pcd_incorrect' || $input['report_type'] == 'style_details')
                                        @foreach($input['columns'] as $col)
                                            @if($col['name'] != 'wash_type')
                                            <td style="border:1px solid #ccc !important;">
                                                @php
                                                    $cols = $col['name'];
                                                @endphp
                                                {{ $d->$cols }}
                                            </td>
                                            @endif
                                        @endforeach

                                        @foreach ($wash_columns as $value)
                                            <td style="border:1px solid #ccc !important;">
                                            @if(isset($d->wash_type_data[$value]))
                                                {{ $d->wash_type_data[$value] }}
                                            @endif
                                            </td>
                                        @endforeach
                                    @else
                                        @foreach($input['columns'] as $col)
                                        <td style="border:1px solid #ccc !important;">
                                            @php
                                                $cols = $col['name'];
                                            @endphp
                                            {{ $d->$cols }}
                                        </td>
                                        @endforeach
                                    @endif
                                </tr>
                            @endforeach
                        @endif
                    @endif
                    </tbody>

                </table>
            </div>
        </div>
    </div>
</div>
