
<div class="panel">
    <div class="panel-body">
        <div id="report_section" class="report_section">
            <div class="top_summery_section">
                <div class="page-header">

                    <table style="width:100%;border:1px solid #ccc;margin-bottom:0;font-size:14px;text-align:left" border="1">
                        @php
                            if($input['report_type'] == 'shipment_schedule' || $input['report_type'] == 'order_details' || $input['report_type'] == 'order_consumption_monitoring' || $input['report_type'] == 'pcd_incorrect' || $input['report_type'] == 'style_details')
                            {
                                $totalCol = (count($input['columns']) + count($wash_columns)) - 1;
                            }else{
                                $totalCol = count($input['columns']) + 1;
                            }

                        @endphp
                        <tr>
                            <td colspan="{{ $totalCol }}" style="margin:4px 10px; font-weight: bold; text-align: center; "><h4 style="text-transform: capitalize;"> {{ ucwords(str_replace('_',' ',($input['report_type'] == 'order_details' ? ($input['show_details'] == "true" ? $input['report_type'] : 'Order Summary') : $input['report_type']))).' Report' }} </h4> </td>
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
                        @if($input['report_type'] == 'shipment_schedule' || $input['report_type'] == 'order_consumption_monitoring' || $input['report_type'] == 'order_details' || $input['report_type'] == 'pcd_incorrect' || $input['report_type'] == 'style_details')
                            <tr>
                                @if($input['report_type'] == 'order_details' || $input['report_type'] == 'pcd_incorrect' || $input['report_type'] == 'order_consumption_monitoring')
                                <td class="text-left" colspan="3"><b>Total Order: {{ $total_order }}</b></td>
                                <td></td>
                                @endif
                                @if($input['report_type'] == 'shipment_schedule')
                                <td class="text-left" colspan="2"><b>Total PO Qty: {{ $total_po_qty }}</b></td>
                                <td></td>
                                @endif

                                <td class="text-left" colspan="2"><b>Total CM: {{ $total_cm > 0 ? number_format($total_cm,2,'.','') : '0' }}</b></td>
                                <td></td>
                                <td class="text-left" colspan="3"><b>Total Wash: {{ $total_wash > 0 ? number_format($total_wash,2,'.','') : '0' }}</b></td>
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
                        @if ($input['report_type'] == 'order_details' && $input['show_details'] == "false")
                        <tr class="sticky-head text-center">
                            <th style="text-align:center;"><b>Buyer</b></th>
                            <th style="text-align:center;"><b>Total Style</b></th>
                            <th style="text-align:center;"><b>Product Type</b></th>
                            <th style="text-align:center;"><b>Order Qty</b></th>
                            <th style="text-align:center;"><b>SAH</b></th>
                            <th style="text-align:center;"><b>Avg SMV</b></th>
                            <th style="text-align:center;"><b>Avg EPM</b></th>
                            <th style="text-align:center;"><b>CM</b></th>
                            <th style="text-align:center;"><b>Total CM</b></th>
                            <th style="text-align:center;"><b>Wash CM</b></th>
                            <th style="text-align:center;"><b>Total Wash CM</b></th>
                            <th style="text-align:center;"><b>Total FOB</b></th>
                            <th style="text-align:center;"><b>Total FOB Value</b></th>
                        </tr>
                        @else
                        <tr>
                            <th style="border:1px solid #ccc !important;font-weight:bold;">SL</th>
                            @foreach($input['columns'] as $col)
                                @if($input['report_type'] == 'shipment_schedule' || $input['report_type'] == 'production' || $input['report_type'] == 'order_details' ||  $input['report_type'] == 'order_consumption_monitoring' || $input['report_type'] == 'pcd_incorrect' || $input['report_type'] == 'style_details' || $input['report_type'] == 'pi_details')
                                @if($col['name'] == 'pc_nine')
                                <th style="border:1px solid #ccc !important;font-weight:bold;">PC-9</th>
                                @elseif($col['name'] != 'wash_type')
                                <th style="border:1px solid #ccc !important;font-weight:bold;">{{ ucwords(str_replace('_',' ',($col['name'] == 'saved_access'? 'Saved/Access' : $col['name']))) }}</th>
                                @endif
                                @endif
                            @endforeach
                            @if($input['report_type'] == 'shipment_schedule' || $input['report_type'] == 'order_details' ||  $input['report_type'] == 'order_consumption_monitoring' || $input['report_type'] == 'style_details')
                                @foreach ($wash_columns as $value)
                                <th style="border:1px solid #ccc !important;font-weight:bold;">{{ ucwords(str_replace('_',' ',$value)) }}</th>
                                @endforeach
                            @endif
                        </tr>
                        @endif
                    </thead>
                    <tbody>
                    @php $i = 0; @endphp
                    @if(count($input['report_type'] == 'order_details' ? ($input['show_details'] == "true" ? $data['buyer_wise_data'] : $data['unit_wise_data']) : $data) > 0)

                        @if($input['report_type'] == 'order_details')
                            @if($input['show_details'] == "true")

                                @foreach($data['buyer_wise_data'] as $buyer)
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
                                @foreach ($data['unit_wise_data'] as $unit)
                                    <tr>
                                        <td style="background:#e7ffdd;text-align:center;"><b>{{$unit->name}}</b></td>
                                        <td style="text-align:center;background:#e7ffdd;"><b>{{$unit->total_style}}</b></td>
                                        <td style="background:#e7ffdd;"></td>
                                        <td style="text-align:right;background:#e7ffdd;"><b>{{ number_format($unit->order_qty,0,'.','') }}</b></td>
                                        <td style="text-align:right;background:#e7ffdd;"><b>{{ number_format($unit->sah,0,'.','') }}</b></td>
                                        <td style="text-align:right;background:#e7ffdd;"><b>{{ number_format($unit->avg_smv,2,'.','') }}</b></td>
                                        <td style="text-align:right;background:#e7ffdd;"><b>{{ number_format($unit->avg_epm,4,'.','') }}</b></td>
                                        <td style="text-align:right;background:#e7ffdd;"><b></b></td>
                                        <td style="text-align:right;background:#e7ffdd;"><b>{{ number_format($unit->total_cm,4,'.','') }}</b></td>
                                        <td style="text-align:right;background:#e7ffdd;"><b></b></td>
                                        <td style="text-align:right;background:#e7ffdd;"><b>{{ number_format($unit->total_wash_cm,2,'.','') }}</b></td>
                                        <td style="text-align:right;background:#e7ffdd;"><b></b></td>
                                        <td style="text-align:right;background:#e7ffdd;"><b>{{ number_format($unit->total_fob,2,'.','') }}</b></td>
                                    </tr>
                                    @foreach ($unit->buyers as $buyer)
                                        @foreach ($buyer->product_types as $product)
                                        <tr>
                                            <td style="text-align:center;">{{ $buyer->name }}</td>
                                            <td style="text-align:center;">{{ $buyer->total_style }}</td>
                                            <td style="text-align:center;">{{ $product->name }}</td>
                                            <td style="text-align:right;">{{ number_format($product->order_qty,0,'.','') }}</td>
                                            <td style="text-align:right;">{{ number_format($product->sah,0,'.','') }}</td>
                                            <td style="text-align:right;">{{ number_format($product->avg_smv,2,'.','') }}</td>
                                            <td style="text-align:right;">{{ number_format($product->avg_epm,4,'.','') }}</td>
                                            <td style="text-align:right;">{{ number_format($product->cm,4,'.','') }}</td>
                                            <td style="text-align:right;">{{ number_format($product->total_cm,4,'.','') }}</td>
                                            <td style="text-align:right;">{{ number_format($product->wash_cm,2,'.','') }}</td>
                                            <td style="text-align:right;">{{ number_format($product->total_wash_cm,2,'.','') }}</td>
                                            <td style="text-align:right;">{{ number_format($product->fob,2,'.','') }}</td>
                                            <td style="text-align:right;">{{ number_format($product->total_fob,2,'.','') }}</td>
                                        </tr>
                                        @endforeach
                                    @endforeach
                                @endforeach
                            @endif
                        @elseif ($input['report_type'] == 'order_consumption_monitoring')
                            @foreach($data as $buyer)
                                <tr><td colspan="{{count($input['columns'])+1}}"  style="border:1px solid #ccc !important;"><b>{{$buyer[0]->buyer}}</b></td></tr>
                                @foreach ($buyer as $d)
                                <tr>
                                    <td style="border:1px solid #ccc !important;"> {{ ++$i }} </td>
                                    @foreach($input['columns'] as $col)
                                        @if($col['name'] != 'wash_type')
                                        @php
                                            $cols = $col['name'];
                                            $color = 'black';
                                        @endphp
                                        @if($col['name'] == 'saved_access')
                                        @php $color = $d->$cols >= 0 ? '#27b345' : 'red'; @endphp
                                        @endif
                                        <td style="border:1px solid #ccc !important;color:{{$color}};">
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
                                    <td style="border:1px solid #ccc !important;"></td>
                                    @foreach($input['columns'] as $col)
                                    @if($col['name'] == 'order_no')
                                    <td style="border:1px solid #ccc !important;"><b>{{$buyer[0]->buyer}} TOTAL</b></td>
                                    @elseif ($col['name'] == 'order_qty')
                                    <td style="border:1px solid #ccc !important;"><b>{{collect($buyer)->reduce(function($total,$order){
                                        return $total + ($order->order_qty ?? 0);
                                    },0)}}</b></td>
                                    @elseif ($col['name'] == 'cm')
                                    <td style="border:1px solid #ccc !important;"><b>{{collect($buyer)->reduce(function($total,$order){
                                        return $total + ($order->cm ?? 0);
                                    },0)}}</b></td>
                                    @elseif ($col['name'] == 'wash_cm')
                                    <td style="border:1px solid #ccc !important;"><b>{{collect($buyer)->reduce(function($total,$order){
                                        return $total + ($order->wash_cm == 'N/A' ? 0 : $order->wash_cm);
                                    },0)}}</b></td>
                                    @elseif ($col['name'] == 'total_fob')
                                    <td style="border:1px solid #ccc !important;"><b>{{collect($buyer)->reduce(function($total,$order){
                                        return $total + ($order->total_fob ?? 0);
                                    },0)}}</b></td>
                                    @elseif ($col['name'] == 'total_receive')
                                    <td style="border:1px solid #ccc !important;"><b>{{collect($buyer)->reduce(function($total,$order){
                                        return $total + ($order->total_receive ?? 0);
                                    },0)}}</b></td>
                                    @elseif ($col['name'] == 'total_issue')
                                    <td style="border:1px solid #ccc !important;"><b>{{collect($buyer)->reduce(function($total,$order){
                                        return $total + ($order->total_issue ?? 0);
                                    },0)}}</b></td>
                                    @elseif ($col['name'] == 'required_qty')
                                    <td style="border:1px solid #ccc !important;"><b>{{collect($buyer)->reduce(function($total,$order){
                                        return $total + ($order->required_qty ?? 0);
                                    },0)}}</b></td>
                                    @elseif ($col['name'] == 'total_return')
                                    <td style="border:1px solid #ccc !important;"><b>{{collect($buyer)->reduce(function($total,$order){
                                        return $total + ($order->total_return ?? 0);
                                    },0)}}</b></td>
                                    @elseif ($col['name'] == 'balance')
                                    <td style="border:1px solid #ccc !important;"><b>{{collect($buyer)->reduce(function($total,$order){
                                        return $total + ($order->balance ?? 0);
                                    },0)}}</b></td>
                                    @else
                                    <td style="border:1px solid #ccc !important;"></td>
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
