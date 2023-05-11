
    <table>
        <tbody>
            @if ($type == 1)
                <tr>
                    <td>DESTINATION</td>
                    <td>SHIPMENT DATE</td>
                </tr>
                @foreach ($invoices as $item)
                    <tr>
                        <td>{{$item->dest}}</td>
                        <td style="text-align: right;">{{$item->vsl_sail_dt}}</td>
                    </tr>
                @endforeach
            @else
                <tr>
                    <td>Invoice No</td>
                    <td>Invoice Date (mm/dd/yyyy)</td>
                    <td>Product &amp; Description</td>
                    <td>Invoice Value</td>
                    <td>Quantity</td>
                    <td>Unit</td>
                    <td>Exp No</td>
                    <td>Exp Date</td>
                    <td>Exp Value</td>
                    <td>Net FOB Value</td>
                </tr>
                @foreach ($invoices as $item)
                <tr>
                    <td style="text-align: right;">{{$item->invno}}</td>
                    <td style="text-align: right;">{{$item->inv_dt}}</td>
                    <td>{!! str_replace('&','&amp;' ,$item->gdes) !!}</td>
                    {{-- <td> 100 COTTON WOVEN JACKET</td> --}}
                    <td style="text-align: right;">{{$item->value}}</td>
                    <td style="text-align: right;">{{$item->qty_pcs}}</td>
                    <td>PCS</td>
                    <td>{{$item->expno}}</td>
                    <td style="text-align: right;">{{$item->exp_dt}}</td>
                    <td style="text-align: right;">{{$item->ram}}</td>
                    <td style="text-align: right;">{{$item->net_fob}}</td>
                </tr>
                @endforeach
            @endif
        </tbody>
    </table>


