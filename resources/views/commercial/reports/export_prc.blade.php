<table class="table table-bordered table-sm" style="width:100%;margin:0 !important;">
    <tbody>
        <tr>
            <td colspan="8" style="text-align:center;border:1px solid white;">
                <h5 style=" margin: 0;font-weight: bold;text-align: center;text-transform: capitalize;">Export PRC Report</h5>
            </td>
        </tr>
        <tr>
            <td colspan="8" style="text-align:center;border:1px solid white;">
                <p><b>Day Range: </b>{{ $data['day_range'] }}</p>
            </td>
        </tr>
        <tr>
            <td colspan="3" style="text-align: left;border:1px solid white;"><b>Unit: </b>{{ $data['unit'] }}</td>
            <td colspan="3" style="text-align: center;border:1px solid white;"><b>Buyer: </b>{{ $data['buyers'] }}</td>
            <td colspan="2" style="text-align: right;border:1px solid white;"><b>Bank: </b>{{ $data['banks'] }}</td>
        </tr>
        <tr><td colspan="8" style="border-left:1px solid white;border-top:1px solid white;border-right:1px solid white;">Run Time: {{$data['run_time']}}</td></tr>

        <tr>
            <td style="text-align:center;"><b>SL</b></td>
            <td style="text-align:center;" colspan="2"><b>MONTH &amp; YEAR</b></td>
            <td style="text-align:center;"><b>AMOUNT (USD)</b></td>
            <td style="text-align:center;"><b>QUANTITY/DOZ</b></td>
            <td style="text-align:center;"><b>NO. DOC</b></td>
            <td style="text-align:center;"><b>AMOUNT (BDT)</b></td>
            <td style="text-align:center;"><b>PERCENT</b></td>
        </tr>
        @if (count($data['master_data']) == 0)
        <tr>
            <td colspan="8">
                <p class="text-center">
                    No Data Found!
                </p>
            </td>
        </tr>
        @else
            @foreach ($data['master_data'] as $key => $exp_data)
            <tr>
                <td style="text-align:center;">{{$key+1}}</td>
                <td style="text-align:left;">{{$exp_data['month']}}</td>
                <td style="text-align:right;">{{$exp_data['year']}}</td>
                <td style="text-align:right;">{{$exp_data['amount_usd']}}</td>
                <td style="text-align:right;">{{$exp_data['qty_dzn']}}</td>
                <td style="text-align:center;">{{$exp_data['total_doc']}}</td>
                <td style="text-align:right;">{{$exp_data['amount_bdt']}}</td>
                <td style="text-align:right;">{{$exp_data['percent']}}%</td>
            </tr>
            @endforeach
            <tr>
                <td style="text-align:left;" colspan="3"><b>Total</b></td>
                <td style="text-align:right;"><b>{{$data['total_amount_usd']}}</b></td>
                <td style="text-align:right;"><b>{{$data['total_qty_dzn']}}</b></td>
                <td style="text-align:center;"><b>{{$data['total_doc']}}</b></td>
                <td style="text-align:right;"><b>{{$data['total_amount_bdt']}}</b></td>
                <td style="text-align:right;"><b>{{$data['total_percent']}}%</b></td>
            </tr>
            <tr>
                <td style="text-align:left;" colspan="3"><b>Grand Total</b></td>
                <td style="text-align:right;"><b>US$ {{ $data['total_amount_usd_text'] }}</b></td>
                <td colspan="2"></td>
                <td style="text-align:right;"><b>Tk. {{  $data['total_amount_bdt_text'] }}</b></td>
            </tr>
        @endif

    </tbody>
</table>
