
<table class="table table-bordered">
    <tr class="border-bottom-none">
        <td style="border:1px solid black;border-right:1px solid white;"><b>Buyer</b></td>
        <td style="border:1px solid black;border-left:1px solid white;"><b>:{{ $export['buyer'][$export['sales']['mr_buyer_b_id']]}}</b> </td>
        <td style="border:1px solid black;text-align:right;border-right:1px solid white;"><b>Export LC / Contract No:</b></td>
        <td style="border:1px solid black;border-left:1px solid white;text-align:right;" colspan="2"><b>{!! str_replace('&','&amp;',$export['sales']['lc_contract_no']) !!}</b> </td>
    </tr>
    <tr>
        <td style="border:1px solid black;border-right:1px solid white;"><b>Contract Qty</b></td>
        <td style="border:1px solid black;border-left:1px solid white;"><b>:{{ $export['total_qty'] }}</b></td>
        <td style="border:1px solid black;text-align:right;border-right:1px solid white;"><b>Contract Value:</b></td>
        <td style="border:1px solid black;border-left:1px solid white;text-align:right;" colspan="2"><b>${{ number_format($export['total_value'],2,'.',',') }}</b> </td>
    </tr>
    <tr>
        <td style="border:1px solid black;border-right:1px solid white;"><b>Unit</b></td>
        <td style="border:1px solid black;border-left:1px solid white;"><b>:{{$export['unit'][$export['sales']['hr_unit_id']]}}</b></td>
        <td style="border:1px solid black;text-align:right;border-right:1px solid white;"><b>Contract Issue Date:</b></td>
        <td style="border:1px solid black;border-left:1px solid white;text-align:right;" colspan="2"><b>{{ $export['sales']['contract_issue_date'] }} </b></td>
    </tr>
    <tr>
        <td style="border:1px solid black;border-right:1px solid white;"><b>Last Shipment Date</b></td>
        <td style="border:1px solid black;border-left:1px solid white;"><b>:{{ $export['sales']['lsd'] }}</b></td>
        <td style="border:1px solid black;text-align:right;border-right:1px solid white;"><b> Expiry Date:</b></td>
        <td style="border:1px solid black;border-left:1px solid white;text-align:right;" colspan="2"><b>{{ $export['sales']['close_date'] }}</b></td>
    </tr>
    @foreach($export['amendData'] as $item)
        <tr><td colspan="5"></td></tr>
        <tr>
            <td style="border:1px solid black;text-align:left;" colspan="2"><b>Ammend No: {{ $item['amend_no'] }}</b></td>
            <td style="border:1px solid black;text-align:right;" colspan="3"><b>Amend Date: {{ $item['elc_amend_date'] }}</b></td>
        </tr>
        <tr>
            <td style="border:1px solid black;" colspan="3"><b>Total</b></td>
            <td style="border:1px solid black;text-align:center;"><b>{{ $item['contract_qty'] }}</b></td>
            <td style="border:1px solid black;text-align:right"><b>{{ $item['contract_value'] }}</b></td>
        </tr>
        <tr>
            <td style="border:1px solid black;text-align:center;"><b>Order Number</b></td>
            <td style="border:1px solid black;text-align:center;"><b>Style</b></td>
            <td style="border:1px solid black;text-align:center;"><b>FOB</b></td>
            <td style="border:1px solid black;text-align:center;"><b>Qty</b></td>
            <td style="border:1px solid black;text-align:center;"><b>Value</b></td>
        </tr>
        @foreach ($item['details'] as $order)
        <tr class="edit_rows">
            <td style="border:1px solid black;text-align:center;">{{ $order->order_no }}</td>
            <td style="border:1px solid black;text-align:center;">{{ $order->stl_no }}</td>
            <td style="border:1px solid black;text-align:center;">{{ $order->contract_fob }}</td>
            <td style="border:1px solid black;text-align:center;">{{ $order->order_qty }}</td>
            <td style="border:1px solid black;text-align:right;">{{ $order->contract_fob * $order->order_qty }}</td>
        </tr>
        @endforeach

    @endforeach
</table>
