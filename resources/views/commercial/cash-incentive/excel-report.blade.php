
    <table>
        <tbody>
            @if ($type == 1)
                <tr>
                    <td style="font-weight: bold;">DESTINATION</td>
                    <td style="font-weight: bold;">SHIPMENT DATE</td>
                </tr>
                @foreach ($invoices as $item)
                    <tr>
                        <td>{{$item->country}}</td>
                        <td style="text-align: right;">{{$item->vsl_sail}}</td>
                    </tr>
                @endforeach
            @elseif ($type == 2)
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
                    <td>{{$item->invoice_source == 1 ? $item->invoice_no : $item->inv_no}}</td>
                    <td style="text-align: right;">{{$item->inv_dt}}</td>
                    <td>{!! str_replace('&','&amp;' ,$item->goods_description) !!}</td>
                    {{-- <td> 100 COTTON WOVEN JACKET</td> --}}
                    <td style="text-align: right;">{{$item->invoice_value}}</td>
                    <td style="text-align: right;">{{$item->invoice_qty}}</td>
                    <td>PCS</td>
                    <td>{{$item->export_number}}</td>
                    <td style="text-align: right;">{{$item->exp_dt}}</td>
                    <td style="text-align: right;">{{$item->invoice_value}}</td>
                    {{-- <td style="text-align: right;">{{$item->rim_value}}</td> --}}
                    <td style="text-align: right;">{{$item->net_fob_value}}</td>
                </tr>
                @endforeach
            @else
                <tr>
                    <td colspan="8" style="border:1px solid white;font-weight:bold;font-size:14px;">{{ $ci_master->sales_contract_text }}</td>
                </tr>
                <tr>
                    <td colspan="8" style="font-weight:bold;font-size:14px;border-top:1px solid white;border-left:1px solid white;border-right:1px solid white;">({{ $ci_master->sc_code }})</td>
                </tr>
                <tr>
                    <td style="text-align: center;font-weight:bold;border:1px solid black;">SL No.</td>
                    <td style="text-align: center;font-weight:bold;border:1px solid black;">EXP No.</td>
                    <td style="text-align: center;font-weight:bold;border:1px solid black;">Invoice Value ($)</td>
                    <td style="text-align: center;font-weight:bold;border:1px solid black;">Realised Value ($)</td>
                    <td style="text-align: center;font-weight:bold;border:1px solid black;">Realization Date</td>
                    <td style="text-align: center;font-weight:bold;border:1px solid black;">Shipment Date</td>
                    <td style="text-align: center;font-weight:bold;border:1px solid black;">Destination</td>
                    <td style="text-align: center;font-weight:bold;border:1px solid black;">Net FOB Value ($)</td>
                </tr>
                @foreach ($invoices as $key => $item)
                <tr>
                    <td style="text-align: center;border:1px solid black;">{{$key+1}}</td>
                    <td style="text-align: center;border:1px solid black;">{{$item->export_number}}</td>
                    <td style="text-align: right;border:1px solid black;">{{$item->invoice_value}}</td>
                    <td style="text-align: right;border:1px solid black;">{{$item->rim_value}}</td>
                    <td style="text-align: center;border:1px solid black;">{{$item->rdt}}</td>
                    <td style="text-align: center;border:1px solid black;">{{$item->vsl_sail}}</td>
                    <td style="text-align: center;border:1px solid black;">{{Str::upper($item->country)}}</td>
                    <td style="text-align: right;border:1px solid black;">{{$item->net_fob_value}}</td>
                </tr>
                @endforeach
            @endif
        </tbody>
    </table>


