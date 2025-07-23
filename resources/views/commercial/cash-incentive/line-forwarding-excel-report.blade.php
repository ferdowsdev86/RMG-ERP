<table class="table table-borderless table-sm" style="width:100%;">
    <tbody>
        <tr>
            <td colspan="10" style="text-align:center;font-size:16px;height:40px;border:1px solid white;">
                <b>LINE FORWARDING</b>
            </td>
        </tr>
        <tr><td colspan="10" style="text-align:center;border-left:1px solid white;border-top:1px solid white;border-right:1px solid white;"><b>File No.: {{$data->file_no}}</b></td></tr>
        <tr>
            <td style="text-align:center;font-weight:bold;border:1px solid black;">SL</td>
            <td style="text-align:center;font-weight:bold;border:1px solid black;">Invoice No.</td>
            <td style="text-align:center;font-weight:bold;border:1px solid black;">Invoice Dt.</td>
            <td style="text-align:center;font-weight:bold;border:1px solid black;">Style No.</td>
            <td style="text-align:center;font-weight:bold;border:1px solid black;">Shipping mode</td>
            <td style="font-weight:bold;border:1px solid black;">Forwarder</td>
            <td style="font-weight:bold;border:1px solid black;">BL No.</td>
            <td style="font-weight:bold;border:1px solid black;">ELC No.</td>
            <td style="text-align:center;font-weight:bold;border:1px solid black;">VSL Sail</td>
            <td style="font-weight:bold;border:1px solid black;">Shipping Company</td>
            <td style="font-weight:bold;border:1px solid black;">Container No.</td>
            <td style="font-weight:bold;border:1px solid black;">SB No.</td>
            <td style="font-weight:bold;border:1px solid black;">SB Date</td>
        </tr>
        @foreach ($data->invoices as $key => $invoice)
        <tr>
            <td style="text-align:center;border:1px solid black;">{{ $key+1 }}</td>
            <td style="text-align:center;border:1px solid black;">{{ $invoice->invoice_no }}</td>
            <td style="text-align:center;border:1px solid black;">{{ $invoice->invdt }}</td>
            <td style="text-align:left;border:1px solid black;">{{ $invoice->style_name }}</td>
            <td style="text-align:center;border:1px solid black;">{{ $invoice->shipping_mode }}</td>
            <td style="border:1px solid black;">{{ $invoice->forwarder_name }}</td>
            <td style="border:1px solid black;">{{ $invoice->bl_no }}</td>
            <td style="border:1px solid black;">{{ $invoice->elc_no }}</td>
            <td style="text-align:center;border:1px solid black;">{{ $invoice->vslsail }}</td>
            <td style="border:1px solid black;">{{ $invoice->ship_company_name }}</td>
            <td style="border:1px solid black;">{{ $invoice->container_no }}</td>
            <td style="border:1px solid black;">{{ $invoice->ship_bill_no }}</td>
            <td style="border:1px solid black;">{{ $invoice->ship_bill_date ? date('d-M-y',strtotime($invoice->ship_bill_date)) : '' }}</td>
        </tr>
        @endforeach
    </tbody>
</table>
