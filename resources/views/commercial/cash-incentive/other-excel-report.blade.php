
@if($data->report_type == 'MATERIAL')
<table>
    <tbody>
        <tr>
            <td>BTB LC NO</td>
            <td>LC Date (MM/DD/YYYY)</td>
            <td>Supplier</td>
            <td>Raw Material</td>
            <td>Raw Materialn Type</td>
            <td>Qty</td>
            <td>Unit</td>
            <td>Amount</td>
        </tr>
        @foreach ($data->btb_list as $item)
            <tr>
                <td>{{$item->lc_number}}</td>
                <td style="text-align: right;">{{$item->lcdate}}</td>
                <td style="text-transform: uppercase;">{{ Str::upper($item->sup_name) }}</td>
                <td>
                    @if ($item->item == 'FAB')
                        FABRICS
                    @elseif ($item->item == 'ACC')
                        ACCESSORIES
                    @elseif ($item->item == 'FAB & ACC')
                    FABRICS,ACCESSORIES
                    @elseif ($item->item == 'CHE')
                        CHEMICALS
                    @endif
                </td>
                <td>{{$item->lc_status}}</td>
                <td>AS_PER_PI</td>
                <td>AS_PER_PI</td>
                <td style="text-align: right;">{{$item->total_amend_amount}}</td>
            </tr>
        @endforeach
    </tbody>
</table>
@endif


@if($data->report_type == 'BTB')
<table class="table table-borderless table-sm" style="width:100%;">
    <tbody>
        <tr><td colspan="7" style="text-align:center;font-size:16px;"><b>BANK CERTIFICATE REGARDING B/B DC OPENED UNDER EXPORT CONTRACT/LC NO:</b></td></tr>
        <tr>
            <td></td>
            <td colspan="5" style="height:20px;border-bottom:1px solid black;"></td>
            <td></td>
        </tr>
        <tr>
            <td></td>
            <td colspan="2" style="text-align:center;border-left:1px solid black;border-bottom:1px solid black;border-right:1px solid black;"><b>LC/Contract No.</b></td>
            <td style="text-align:center;border-left:1px solid black;border-bottom:1px solid black;border-right:1px solid black;"><b>Date</b></td>
            <td colspan="2" style="text-align:center;border-left:1px solid black;border-bottom:1px solid black;border-right:1px solid black;"><b>Value</b></td>
            <td></td>
        </tr>
        @foreach ($data->sales_contracts as $sc)
        <tr>
            <td></td>
            <td colspan="2" style="text-align:center;border-left:1px solid black;border-bottom:1px solid black;border-right:1px solid black;">{{ $sc->sc_lc_no }}</td>
            <td style="text-align:center;border-left:1px solid black;border-bottom:1px solid black;border-right:1px solid black;">{{ $sc->contract_date }}</td>
            <td colspan="2" style="text-align:center;border-left:1px solid black;border-bottom:1px solid black;border-right:1px solid black;">$ {{ $sc->contract_value }}</td>
            <td></td>
        </tr>
        @endforeach
        <tr><td colspan="7" style="text-align:right;height:40px;">{{ $data->sc_code }}</td></tr>
        <tr><td colspan="7" style="text-align:justify;height:50px;verticle-align:top !important;">This is to certify that we have opened the following Back-to-Back LC combinedly against the above Export LC(s) <br> on account of our customer {{ $data->unit_name }}, {{ $data->unit_address }}.</td></tr>
        <tr>
            <td colspan="7" style="height:20px;"></td>
        </tr>
        <tr>
            <td style="border: 1px solid black;text-align:center;font-size:12px;"><b>SL NO</b></td>
            <td style="border: 1px solid black;text-align:center;font-size:12px;"><b>BACK TO BACK NO.</b></td>
            <td style="border: 1px solid black;text-align:center;font-size:12px;"><b>BACK TO BACK DATE</b></td>
            <td style="border: 1px solid black;text-align:center;font-size:12px;"><b>SUPPLIER</b></td>
            <td style="border: 1px solid black;text-align:center;font-size:12px;"><b>F/L</b></td>
            <td style="border: 1px solid black;text-align:center;font-size:12px;"><b>VALUE</b></td>
            <td style="border: 1px solid black;text-align:center;font-size:12px;"><b>ITEM NAME</b></td>
        </tr>
        @foreach ($data->btb_list as $key => $btb)
        <tr v-for="(btb,i) in $data->btb_list" :key="i">
            <td style="text-align:center;border: 1px solid black;">{{ $key+1 }}</td>
            <td style="border: 1px solid black;">{{ $btb->lc_number }}</td>
            <td style="border: 1px solid black;text-align:center;">{{ $btb->lc_date }}</td>
            <td style="border: 1px solid black;">{{ Str::upper($btb->sup_name) }}</td>
            <td style="text-align:center;border: 1px solid black;">{{ $btb->lc_status }}</td>
            <td style="text-align:right;border: 1px solid black;">$ {{ number_format($btb->total_amend_amount,2,'.','') }}</td>
            <td style="text-align:center;border: 1px solid black;">{{ $btb->item == 'FAB' ? 'Fabric' : 'Accessories' }}</td>
        </tr>
        @endforeach
        <tr>
            <td colspan="5" style="text-align:center;border: 1px solid black;"><b>Total Value</b></td>
            <td style="text-align:right;border: 1px solid black;"><b>$ {{ $data->import_value }}</b></td>
            <td style="border: 1px solid black;"></td>
        </tr>
        <tr>
            <td colspan="7" style="height:150px;vertical-align:bottom;">
                <b>AUTHORISED SIGNATURE</b>
            </td>
        </tr>
    </tbody>
</table>
@endif


@if($data->report_type == 'PRC')
<table class="table table-borderless table-sm" style="width:100%;">
    <tbody>
        <tr>
            <td colspan="6" style="text-align:center;font-weight:bold;text-decoration: underline;font-size:14px;">
                PROCEEDS REALIZATION CERTIFICATE
            </td>
        </tr>
        <tr>
            <td colspan="6" style="height:20px;"></td>
        </tr>

        @if(in_array($data->incentive_type, [0.3,0.5,1]))
            <tr>
                <td colspan="6" style="text-align:center;font-size:12px;font-weight:bold;">
                    (FOR USE WITH APPLICATION FOR  {{$data->incentive_type}}% SPECIAL CASH ASSISTANCE PURPOSE ONLY).
                </td>
            </tr>
            <tr>
                <td colspan="6" style="height:150px;">
                    We certify that we have received USD ${{ $data->total_rim_value }} ({{ $data->total_rim_value_in_words }}) on account of {{ $data->unit_name }} , having their factory at {{$data->unit_address}} and Exporters Registration No.
                    @if ($data->unit_id == 1)
                    260326210032219
                    @elseif ($data->unit_id == 2)
                    260326210105919
                    @elseif ($data->unit_id == 3)
                    260326210128919
                    @endif
                     being the proceeds of export against
                    EXP Form numbers  as mentioned below and Export Contract {{$data->sales_contract_text}} ({{$data->sc_code}})

                </td>
            </tr>
            <tr>
                <td colspan="6" style="height:20px;"></td>
            </tr>
            <tr>
                <td colspan="6" style="height:80px;">
                    <p>This is also certify that our records reveal that there is no discount allowed to them against repatriation of export proceds as per
                    @if($data->incentive_type == 1)
                    <b> F.E. Circular No. 01/2020 dated 07.01.2020 or there is no unrepatriated export proceds against export made by them during last 2 (two) years.</b>
                    @else
                    <b> F.E. Circular No. 05/2024 dated 12.02.2024 or there is no unrepatriated export proceds against export made by them during last 2 (two) years.</b>
                    @endif
                    </p>
                </td>
            </tr>
            <tr>
                <td colspan="6" style="height:20px;"></td>
            </tr>
            <tr>
                <td colspan="6" style="height:60px;">
                    The transaction has been/will be reported to the foreign exchange policy department, Bangladesh Bank, Dhaka in schudule A-1/0-1 summary statement S-1 for the month of as under of realization.
                </td>
            </tr>
        @else
            <tr>
                <td colspan="6" style="text-align:center;font-size:12px;font-weight:bold;">
                    (FOR USE WITH APPLICATION FOR NEW MARKET EXPLORATION CASH ASSISTANCE PURPOSE ONLY).
                </td>
            </tr>
            <tr>
                <td colspan="6"  style="height:200px;">
                    We certify that we have received USD ${{ $data->total_rim_value }} ({{ $data->total_rim_value_in_words }}) on account of {{ $data->unit_name }} , having their factory at {{$data->unit_address}} and Exporters Registration No.
                    @if ($data->unit_id == 1)
                    260326210032219
                    @elseif ($data->unit_id == 2)
                    260326210105919
                    @elseif ($data->unit_id == 3)
                    260326210128919
                    @endif
                     being the proceeds of export against
                    EXP Form numbers as mentioned below and Export Contract {{$data->sales_contract_text}} ({{$data->sc_code}})

                </td>
            </tr>
            <tr>
                <td colspan="6" style="height:20px;"></td>
            </tr>
            <tr>
                <td colspan="6" style="height:80px;">
                    <p>This is also certify that our records reveal that there is no discount allowed to them against repatriation of export proceds as per
                    @if($data->incentive_type == 4)
                    <b> F.E. Circular No. 21/2010 dated 09.11.2010 or there is no unrepatriated export proceds against export made by them during last 2 (two) years.</b>
                    @else
                    <b v-else> F.E. Circular No. 05/2024 dated 12.02.2024 or there is no unrepatriated export proceds against export made by them during last 2 (two) years.</b>
                    @endif
                    </p>
                </td>
            </tr>
            <tr>
                <td colspan="6" style="height:20px;"></td>
            </tr>
            <tr>
                <td colspan="6" style="height:60px;">
                    The transaction has been/will be reported to the foreign exchange policy department, Bangladesh Bank, Dhaka in schudule A-1/0-1 summary statement S-1 for the month of as under of realization.
                </td>
            </tr>
        @endif

        <tr>
            <td colspan="6" style="height:20px;"></td>
        </tr>
        <tr>
            <td style="border: 1px solid black;text-align:center;"><b>EXP No.</b></td>
            <td style="border: 1px solid black;text-align:center;"><b>Our  Bill Ref.</b></td>
            <td style="border: 1px solid black;text-align:center;"><b>Bill AmountIn USD</b></td>
            <td style="border: 1px solid black;text-align:center;"><b>Realised Amount In USD</b></td>
            <td style="border: 1px solid black;text-align:center;"><b>Date of Realization</b></td>
            <td style="border: 1px solid black;text-align:center;"><b>Report Month</b></td>
        </tr>
        @foreach ($data->invoices as $key => $exp)
        <tr>
            <td style="border: 1px solid black;text-align:center;">{{ $exp->export_number }}</td>
            <td style="border: 1px solid black;text-align:center;">{{ $exp->bill_no }}</td>
            <td style="border: 1px solid black;text-align:right;">$ {{ $exp->invoice_value }}</td>
            <td style="text-align:right;border: 1px solid black;">$ {{ $exp->rim_value }}</td>
            <td style="text-align:center;border: 1px solid black;">{{ $exp->rcvdt }}</td>
            <td style="text-align:center;border: 1px solid black;">{{ $exp->report_month }}</td>
        </tr>
        @endforeach
        <tr>
            <td colspan="2" style="text-align:center;border: 1px solid black;"></td>
            <td style="text-align:right;border: 1px solid black;"><b>USD ${{ $data->total_invoice_value }}</b></td>
            <td style="text-align:right;border: 1px solid black;"><b>USD ${{ $data->total_rim_value }}</b></td>
            <td colspan="2" style="border: 1px solid black;"></td>
        </tr>
        <tr>
            <td colspan="3" style="height:120px;vertical-align:bottom;">
                <b>AUTHORISED SIGNATURE</b>
            </td>
            <td colspan="3" style="height:120px;vertical-align:bottom;text-align: right;">
                <b>AUTHORISED SIGNATURE</b>
            </td>
        </tr>
    </tbody>
</table>
@endif
