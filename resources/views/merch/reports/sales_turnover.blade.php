
<table class="table table-bordered" style="width:100%;margin:0 !important;">
    <tbody style="white-space:nowrap;">
        <tr>
            <td colspan="17" style="border:1px solid white;text-align:center;font-weight:bold;font-size:15px;">Sales Turnover Report</td>
        </tr>
        <tr>
            <td colspan="5" style="border-top:1px solid white;border-left:1px solid white;border-right:1px solid white;font-weight:bold;">Run Time: {{$data['run_time']}}</td>
            <td colspan="4" style="border-top:1px solid white;border-left:1px solid white;border-right:1px solid white;font-weight:bold;text-align:center;">Total Qty: {{number_format($data['total_qty'],0,'.',',')}}</td>
            <td colspan="4" style="border-top:1px solid white;border-left:1px solid white;border-right:1px solid white;font-weight:bold;text-align:center;">Total Invoice Value: ${{$data['total_invoice_value']}}</td>
            <td colspan="4" style="border-top:1px solid white;border-left:1px solid white;border-right:1px solid white;font-weight:bold;text-align:right;">Total Ram: ${{$data['total_ram_value']}}</td>
        </tr>
        <tr>
            <td style="text-align:center;"><b>SL</b></td>
            <td style="text-align:center;"><b>UNIT</b></td>
            <td style="text-align:center;"><b>BUYER</b></td>
            <td style="text-align:center;"><b>BANK</b></td>
            <td style="text-align:center;"><b>FILE NO</b></td>
            <td style="text-align:center;"><b>INVOICE NO</b></td>
            <td style="text-align:center;"><b>INVOICE DATE</b></td>
            <td style="text-align:center;"><b>ELC NO</b></td>
            <td style="text-align:center;"><b>EX FACTORY DATE</b></td>
            <td style="text-align:center;"><b>VSL SAIL DATE</b></td>
            <td style="text-align:center;"><b>SHIPPING MODE</b></td>
            <td style="text-align:center;"><b>ITEM</b></td>
            <td style="text-align:center;"><b>QTY</b></td>
            <td style="text-align:center;"><b>CTN</b></td>
            <td style="text-align:center;"><b>INVOICE VALUE</b></td>
            <td style="text-align:center;"><b>RAM</b></td>
            <td style="text-align:center;"><b>RDT</b></td>
        </tr>

        @if(!$data['export']->isEmpty())
            @foreach ($data['export'] as $k => $inv)
            <tr>
                <td style="text-align:center;">{{$k+1}}</td>
                <td style="text-align:center;">{{$inv->unit}}</td>
                <td style="text-align:center;">{{$inv->buyer}}</td>
                <td style="text-align:center;">{{$inv->bank}}</td>
                <td style="text-align:center;">{{$inv->file_no}}</td>
                <td style="text-align:center;">{{$inv->invoice_no}}</td>
                <td style="text-align:center;">{{$inv->invoice_date}}</td>
                <td style="text-align:center;">{{$inv->elc_no}}</td>
                <td style="text-align:center;">{{$inv->ex_factory_date}}</td>
                <td style="text-align:center;">{{$inv->vessel_sail}}</td>
                <td style="text-align:center;">{{$inv->shipping_mode}}</td>
                <td style="text-align:center;">{{$inv->item}}</td>
                <td style="text-align:center;">{{$inv->qty}}</td>
                <td style="text-align:center;">{{$inv->pkg}}</td>
                <td style="text-align:center;">{{$inv->value}}</td>
                <td style="text-align:center;">{{$inv->ram}}</td>
                <td style="text-align:center;">{{$inv->rdt}}</td>
            </tr>
            @endforeach
        @else
        <tr>
            <td colspan="17" style="text-align:center;color:red;">
                <p class="text-center">
                    No Data Found!
                </p>
            </td>
        </tr>
        @endif
    </tbody>
</table>
