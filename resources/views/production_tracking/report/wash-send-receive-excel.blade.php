<table class="table table-sm table-bordered custom-table" style="width:100%;">
    <thead>
        <tr><td colspan="17" style="text-align: center;"><b>{{$data['unit']}}</b></td></tr>
        <tr><td colspan="17" style="text-align: center;"><b>{{$data['type'] == 1 ? 'Daily In House Received & Delivery Report' : 'Daily Sub Con Received & Delivery Report'}} Month Of {{date('F Y',strtotime($data['date']))}}</b></td></tr>
        <tr><td colspan="17" style="text-align: center;"><b>Date: {{date('d-M-Y',strtotime($data['date']))}}</b></td></tr>
        <tr>
            <th style="text-align:center;border:1px solid black;"><b>Factory</b></th>
            <th style="text-align:center;border:1px solid black;"><b>Buyer</b></th>
            <th style="text-align:center;border:1px solid black;"><b>Items</b></th>
            <th style="text-align:center;border:1px solid black;"><b>Style</b></th>
            <th style="text-align:center;border:1px solid black;"><b>PO No.</b></th>
            <th style="text-align:center;border:1px solid black;"><b>Country</b></th>
            <th style="text-align:center;border:1px solid black;"><b>Color</b></th>
            <th style="text-align:center;border:1px solid black;"><b>Order Qty</b></th>
            <th style="text-align:center;border:1px solid black;"><b>Wash Type</b></th>
            <th style="text-align:center;border:1px solid black;"><b>Prev. Rcv.</b></th>
            <th style="text-align:center;border:1px solid black;"><b>Day Rcv.</b></th>
            <th style="text-align:center;border:1px solid black;"><b>Total Rcv.</b></th>
            <th style="text-align:center;border:1px solid black;"><b>Prev. Delv.</b></th>
            <th style="text-align:center;border:1px solid black;"><b>Day Delv.</b></th>
            <th style="text-align:center;border:1px solid black;"><b>Total Delv.</b></th>
            <th style="text-align:center;border:1px solid black;"><b>Balance</b></th>
            <th style="text-align:center;border:1px solid black;"><b>Shipment Date</b></th>
        </tr>
    </thead>
    <tbody>
        @foreach ($data['value'] as $b => $buyer)
            @foreach ($buyer as $key => $po)
                @if($key == 0)
                <tr>
                    <td rowspan="{{count($buyer)}}" style="vertical-align: top;text-align:center;border:1px solid black;">{{ $buyer[0]->factory }}</td>
                    <td rowspan="{{count($buyer)}}" style="vertical-align: top;text-align:center;border:1px solid black;">{{ $b }}</td>
                    <td rowspan="{{count($buyer)}}" style="vertical-align: top;text-align:center;border:1px solid black;">{{ $buyer[0]->item }}</td>
                    <td style="text-align:center;border:1px solid black;">{{ $po->stl_no }}</td>
                    <td style="text-align:center;border:1px solid black;">{{ $po->po_no }}</td>
                    <td style="text-align:center;border:1px solid black;">{{ $po->cnt_name }}</td>
                    <td style="text-align:center;border:1px solid black;">{{ $po->clr_name }}</td>
                    <td style="text-align:center;border:1px solid black;">{{ $po->po_qty }}</td>
                    <td style="text-align:center;border:1px solid black;">{{ $po->wash_type }}</td>
                    <td style="text-align:center;border:1px solid black;">{{ $po->prev_rcvd_qty }}</td>
                    <td style="text-align:center;border:1px solid black;">{{ $po->prod_date_rcvd_qty }}</td>
                    <td style="text-align:center;border:1px solid black;">{{ $po->total_rcvd_qty }}</td>
                    <td style="text-align:center;border:1px solid black;">{{ $po->prev_dlvrd_qty }}</td>
                    <td style="text-align:center;border:1px solid black;">{{ $po->prod_date_dlvrd_qty }}</td>
                    <td style="text-align:center;border:1px solid black;">{{ $po->total_dlvrd_qty }}</td>
                    <td style="text-align:center;border:1px solid black;">{{ $po->balance_qty }}</td>
                    <td style="text-align:center;border:1px solid black;">{{ $po->shipment_date }}</td>
                </tr>
                @else
                <tr>
                    <td style="text-align:center;border:1px solid black;">{{ $po->stl_no }}</td>
                    <td style="text-align:center;border:1px solid black;">{{ $po->po_no }}</td>
                    <td style="text-align:center;border:1px solid black;">{{ $po->cnt_name }}</td>
                    <td style="text-align:center;border:1px solid black;">{{ $po->clr_name }}</td>
                    <td style="text-align:center;border:1px solid black;">{{ $po->po_qty }}</td>
                    <td style="text-align:center;border:1px solid black;">{{ $po->wash_type }}</td>
                    <td style="text-align:center;border:1px solid black;">{{ $po->prev_rcvd_qty }}</td>
                    <td style="text-align:center;border:1px solid black;">{{ $po->prod_date_rcvd_qty }}</td>
                    <td style="text-align:center;border:1px solid black;">{{ $po->total_rcvd_qty }}</td>
                    <td style="text-align:center;border:1px solid black;">{{ $po->prev_dlvrd_qty }}</td>
                    <td style="text-align:center;border:1px solid black;">{{ $po->prod_date_dlvrd_qty }}</td>
                    <td style="text-align:center;border:1px solid black;">{{ $po->total_dlvrd_qty }}</td>
                    <td style="text-align:center;border:1px solid black;">{{ $po->balance_qty }}</td>
                    <td style="text-align:center;border:1px solid black;">{{ $po->shipment_date }}</td>
                </tr>
                @endif
            @endforeach
            <tr>
                <td style="text-align:left;border:1px solid black;background:#e7ffdd;" colspan="7"><b>{{ $b }} TOTAL</b></td>
                <td style="text-align:center;border:1px solid black;background:#e7ffdd;"><b>{{ collect($buyer)->reduce(function($total,$po){ return $total + ($po->po_qty ?? 0); },0) }}</b></td>
                <td style="text-align:center;border:1px solid black;background:#e7ffdd;"></td>
                <td style="text-align:center;border:1px solid black;background:#e7ffdd;"><b>{{ collect($buyer)->reduce(function($total,$po){ return $total + ($po->prev_rcvd_qty ?? 0); },0) }}</b></td>
                <td style="text-align:center;border:1px solid black;background:#e7ffdd;"><b>{{ collect($buyer)->reduce(function($total,$po){ return $total + ($po->prod_date_rcvd_qty ?? 0); },0) }}</b></td>
                <td style="text-align:center;border:1px solid black;background:#e7ffdd;"><b>{{ collect($buyer)->reduce(function($total,$po){ return $total + ($po->total_rcvd_qty ?? 0); },0) }}</b></td>
                <td style="text-align:center;border:1px solid black;background:#e7ffdd;"><b>{{ collect($buyer)->reduce(function($total,$po){ return $total + ($po->prev_dlvrd_qty ?? 0); },0) }}</b></td>
                <td style="text-align:center;border:1px solid black;background:#e7ffdd;"><b>{{ collect($buyer)->reduce(function($total,$po){ return $total + ($po->prod_date_dlvrd_qty ?? 0); },0) }}</b></td>
                <td style="text-align:center;border:1px solid black;background:#e7ffdd;"><b>{{ collect($buyer)->reduce(function($total,$po){ return $total + ($po->total_dlvrd_qty ?? 0); },0) }}</b></td>
                <td style="text-align:center;border:1px solid black;background:#e7ffdd;"><b>{{ collect($buyer)->reduce(function($total,$po){ return $total + ($po->balance_qty ?? 0); },0) }}</b></td>
                <td style="text-align:center;border:1px solid black;background:#e7ffdd;"></td>
            </tr>
        @endforeach
        <tr>
            <td style="white-space: nowrap;text-align: left;border:1px solid black;background:#e7ffdd;text-align: left !important;" colspan="7"><b style="font-size: 10px;">GRAND TOTAL</b></td>
            <td style="white-space: nowrap;text-align: center;border:1px solid black;background:#e7ffdd;"><b style="font-size: 10px;">{{ $data['po_qty'] }}</b></td>
            <td style="white-space: nowrap;text-align: center;border:1px solid black;background:#e7ffdd;"></td>
            <td style="white-space: nowrap;text-align: center;border:1px solid black;background:#e7ffdd;"><b style="font-size: 10px;">{{ $data['prev_rcvd_qty'] }}</b></td>
            <td style="white-space: nowrap;text-align: center;border:1px solid black;background:#e7ffdd;"><b style="font-size: 10px;">{{ $data['prod_date_rcvd_qty'] }}</b></td>
            <td style="white-space: nowrap;text-align: center;border:1px solid black;background:#e7ffdd;"><b style="font-size: 10px;">{{ $data['total_rcvd_qty'] }}</b></td>
            <td style="white-space: nowrap;text-align: center;border:1px solid black;background:#e7ffdd;"><b style="font-size: 10px;">{{ $data['prev_dlvrd_qty'] }}</b></td>
            <td style="white-space: nowrap;text-align: center;border:1px solid black;background:#e7ffdd;"><b style="font-size: 10px;">{{ $data['prod_date_dlvrd_qty'] }}</b></td>
            <td style="white-space: nowrap;text-align: center;border:1px solid black;background:#e7ffdd;"><b style="font-size: 10px;">{{ $data['total_dlvrd_qty'] }}</b></td>
            <td style="white-space: nowrap;text-align: center;border:1px solid black;background:#e7ffdd;"><b style="font-size: 10px;">{{ $data['balance_qty'] }}</b></td>
            <td style="text-align:center;border:1px solid black;background:#e7ffdd;"></td>
        </tr>
    </tbody>
</table>
