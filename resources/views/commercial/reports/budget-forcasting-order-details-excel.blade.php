<div class="panel">
    <div class="panel-body">
        <div id="report_section" class="report_section">
            <div class="top_summery_section">
                <div class="page-header">

                    <table style="width:100%;border:1px solid #ccc;margin-bottom:0;font-size:14px;text-align:left" border="1">
                        <tr>
                            <td colspan="11" style="margin:4px 10px; font-weight: bold; text-align: center; "><h4 style="text-transform: capitalize;"> Budget And Forcasting Order Details Report </h4> </td>
                        </tr>
                        <tr>
                            <td colspan="11" style="margin:4px 10px; font-weight: bold; text-align: center; "><h6 style="text-transform: capitalize;"> Date : {{$start_date.' To '.$end_date}} </h6> </td>
                        </tr>
                        <tr>
                            <td colspan="5" style="margin:4px 10px; font-weight: bold; text-align: left; "><h6 style="text-transform: capitalize;"> Total Qty : {{$total_qty }} </h6> </td>
                            <td colspan="6" style="margin:4px 10px; font-weight: bold; text-align: right; "><h6 style="text-transform: capitalize;"> Total Value : {{$total_value }} </h6> </td>
                        </tr>
                    </table>
                </div>
            </div>
            <div class="content_list_section">
                <table class="table table-bordered table-hover table-head" style="width:100%;border:1px solid #ccc;margin-bottom:0;font-size:14px;text-align:left" border="1" cellpadding="5">
                    <thead style="font-weight: bold; font-size:14px; text-align: center;">
                        <tr>
                            <th style="border:1px solid #ccc !important;text-align:center;">SL.</th>
                            <th style="border:1px solid #ccc !important;text-align:center;">Buyer</th>
                            <th style="border:1px solid #ccc !important;text-align:center;">Order No.</th>
                            <th style="border:1px solid #ccc !important;text-align:center;">Quantity</th>
                            <th style="border:1px solid #ccc !important;text-align:center;">Delivery Date</th>
                            <th style="border:1px solid #ccc !important;text-align:center;">Exp Date</th>
                            <!-- <th style="border:1px solid #ccc !important;text-align:center;">FOB</th> -->
                            <th style="border:1px solid #ccc !important;text-align:center;">Value</th>
                            <th style="border:1px solid #ccc !important;text-align:center;">PO No.</th>
                            <th style="border:1px solid #ccc !important;text-align:center;">PO Quantity</th>
                            <th style="border:1px solid #ccc !important;text-align:center;">Exp Date</th>
                            <th style="border:1px solid #ccc !important;text-align:center;">Value</th>
                        </tr>
                    </thead>
                    <tbody>
                    @if(count($data) > 0)
                        @foreach($data as $i => $order)
                            @if($order->total_po > 0)
                                @foreach ($order->po_list as $k => $po)
                                <tr style="background-color:{{$order->bg_color}};">
                                    @if($k == 0)<td rowspan="{{$order->total_po}}" style="border:1px solid #ccc !important;text-align:center;background-color:{{$order->bg_color}};">{{ $i+1 }}</td>@endif
                                    @if($k == 0)<td rowspan="{{$order->total_po}}" style="border:1px solid #ccc !important;background-color:{{$order->bg_color}};">{{ $order->buyer }}</td>@endif
                                    @if($k == 0)<td rowspan="{{$order->total_po}}" style="border:1px solid #ccc !important;background-color:{{$order->bg_color}};">{{ (string) $order->order_code }}</td>@endif
                                    @if($k == 0)<td rowspan="{{$order->total_po}}" style="border:1px solid #ccc !important;text-align:center;background-color:{{$order->bg_color}};">{{ $order->order_qty }}</td>@endif
                                    @if($k == 0)<td rowspan="{{$order->total_po}}" style="border:1px solid #ccc !important;text-align:center;background-color:{{$order->bg_color}};">{{ $order->order_delivery_date }}</td>@endif
                                    @if($k == 0)<td rowspan="{{$order->total_po}}" style="border:1px solid #ccc !important;text-align:center;background-color:{{$order->bg_color}};"></td>@endif
                                    @if($k == 0)<td rowspan="{{$order->total_po}}" style="border:1px solid #ccc !important;text-align:right;background-color:{{$order->bg_color}};">$ {{ number_format($order->order_value,2,'.','') }}</td>@endif
                                    <td style="border:1px solid #ccc !important;text-align:left;background-color:{{$order->bg_color}};">{{ $po->erp_po ? (string) $po->erp_po : "" }}</td>
                                    <td style="border:1px solid #ccc !important;text-align:center;background-color:{{$order->bg_color}};">{{ $po->po_qty }}</td>
                                    <td style="border:1px solid #ccc !important;text-align:center;background-color:{{$order->bg_color}};">{{ $po->exp_date }}</td>
                                    <td style="border:1px solid #ccc !important;text-align:right;background-color:{{$order->bg_color}};">$ {{ number_format($po->po_value,2,'.','') }}</td>
                                </tr>
                                @endforeach
                            @else
                            <tr style="background-color:{{$order->bg_color}};">
                                <td style="border:1px solid #ccc !important;text-align:center;background-color:{{$order->bg_color}};">{{ $i+1 }}</td>
                                <td style="border:1px solid #ccc !important;background-color:{{$order->bg_color}};">{{ $order->buyer }}</td>
                                <td style="border:1px solid #ccc !important;background-color:{{$order->bg_color}};">{{ (string) $order->order_code }}</td>
                                <td style="border:1px solid #ccc !important;text-align:center;background-color:{{$order->bg_color}};">{{ $order->order_qty }}</td>
                                <td style="border:1px solid #ccc !important;text-align:center;background-color:{{$order->bg_color}};">{{ $order->order_delivery_date }}</td>
                                <td style="border:1px solid #ccc !important;text-align:center;background-color:{{$order->bg_color}};">{{ $order->exp_date }}</td>
                                <td style="border:1px solid #ccc !important;text-align:right;background-color:{{$order->bg_color}};">$ {{ number_format($order->order_value,2,'.','') }}</td>
                                <td style="border:1px solid #ccc !important;background-color:{{$order->bg_color}};"></td>
                                <td style="border:1px solid #ccc !important;background-color:{{$order->bg_color}};"></td>
                                <td style="border:1px solid #ccc !important;background-color:{{$order->bg_color}};"></td>
                                <td style="border:1px solid #ccc !important;background-color:{{$order->bg_color}};"></td>
                            </tr>
                            @endif
                        @endforeach
                    @endif
                    </tbody>

                </table>
            </div>
        </div>
    </div>
</div>
