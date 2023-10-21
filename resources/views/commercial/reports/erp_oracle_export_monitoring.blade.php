<table style="width:100%;border:1px solid #ccc;margin-bottom:0;font-size:14px;text-align:left" border="1">
    <tbody>
    <tr>
        <td colspan="18" style="text-align: center;font-size:16px;"><b>ERP &amp; ORACLE EXPORT MONITORING</b></td>
    </tr>
    <tr>
        <td colspan="6" style="text-align: left;"><b>Run Time: </b>{{$data['run_time']}}</td>
        <td colspan="6" style="text-align: center;"><b>Total Qty: </b>{{ $data['total_qty'] }} Pcs</td>
        <td colspan="6" style="text-align: right;"><b>Total Value: </b>${{ $data['total_value'] }}</td>
    </tr>
    <tr>
        <td class="bg-primary sticky-head" style="text-align:center;white-space: nowrap;border:1px solid black;"><b>SL</b></td>
        <td class="bg-primary sticky-head" style="text-align:center;white-space: nowrap;border:1px solid black;"><b>BUYER</b></td>
        <td class="bg-primary sticky-head" style="text-align:center;white-space: nowrap;border:1px solid black;"><b>BANK</b></td>
        <td class="bg-primary sticky-head" style="text-align:center;white-space: nowrap;border:1px solid black;"><b>FILE</b></td>
        <td class="bg-primary sticky-head" style="text-align:center;white-space: nowrap;border:1px solid black;"><b>INVOICE NO</b></td>
        <td class="bg-primary sticky-head" style="text-align:center;white-space: nowrap;border:1px solid black;"><b>INVOICE DATE</b></td>
        <td class="bg-primary sticky-head" style="text-align:center;white-space: nowrap;border:1px solid black;"><b>EXP NO.</b></td>
        <td class="bg-primary sticky-head" style="text-align:center;white-space: nowrap;border:1px solid black;"><b>EXP DATE</b></td>
        <td class="bg-primary sticky-head" style="text-align:center;white-space: nowrap;border:1px solid black;"><b>ELC NO.</b></td>
        <td class="bg-primary sticky-head" style="text-align:center;white-space: nowrap;border:1px solid black;"><b>COUNTRY</b></td>
        <td class="bg-primary sticky-head" style="text-align:center;white-space: nowrap;border:1px solid black;"><b>EX-FTY DATE</b></td>
        <td class="bg-primary sticky-head" style="text-align:center;white-space: nowrap;border:1px solid black;"><b>VSL SAIL DATE</b></td>
        <td class="bg-primary sticky-head" style="text-align:center;white-space: nowrap;border:1px solid black;"><b>INVOICE QTY</b></td>
        <td class="bg-primary sticky-head" style="text-align:center;white-space: nowrap;border:1px solid black;"><b>INVOICE VALUE</b></td>
        <td class="bg-primary sticky-head" style="text-align:center;white-space: nowrap;border:1px solid black;"><b>RDT</b></td>
        <td class="bg-primary sticky-head" style="text-align:center;white-space: nowrap;border:1px solid black;"><b>RAM</b></td>
        <td class="bg-primary sticky-head" style="text-align:center;white-space: nowrap;border:1px solid black;"><b>PO NO</b></td>
        <td class="bg-primary sticky-head" style="text-align:center;white-space: nowrap;border:1px solid black;"><b>PO SHIPPED QTY</b></td>
    </tr>
    @php
        $i = 0;
        // dd($data['master']);
    @endphp
    @foreach ($data['master'] as $chunk_invoice)
        @foreach ($chunk_invoice as $invoice)
        @php
        $i++;
        // dd($invoice);
        @endphp
        @if($invoice->rowspan == 1 || $invoice->rowspan == 0)
        <tr>
            <td style="vertical-align: top !important;text-align:center;white-space: nowrap;border:1px solid black;">{{ $i }}</td>
            <td style="vertical-align: top !important;text-align:center;white-space: nowrap;border:1px solid black;">{!! $invoice->buyer !!}</td>
            <td style="vertical-align: top !important;text-align:center;white-space: nowrap;border:1px solid black;">{{ $invoice->bank }}</td>
            <td style="vertical-align: top !important;text-align:center;white-space: nowrap;border:1px solid black;">{{ $invoice->file_no }}</td>
            <td style="vertical-align: top !important;white-space: nowrap;text-align:center;border:1px solid black;">{{ $invoice->invoice_no }}</td>
            <td style="vertical-align: top !important;white-space: nowrap;text-align:center;border:1px solid black;">{{ \Str::upper($invoice->invoice_date) }}</td>
            <td style="vertical-align: top !important;white-space: nowrap;text-align:center;border:1px solid black;">{{ $invoice->exp_no }}</td>
            <td style="vertical-align: top !important;white-space: nowrap;text-align:center;border:1px solid black;">{{ \Str::upper($invoice->exp_date) }}</td>
            <td style="vertical-align: top !important;white-space: nowrap;text-align:center;border:1px solid black;">{!! $invoice->elc_no !!}</td>
            <td style="vertical-align: top !important;white-space: nowrap;text-align:center;border:1px solid black;">{{ $invoice->destination }}</td>
            <td style="vertical-align: top !important;white-space: nowrap;text-align:center;border:1px solid black;">{{ \Str::upper($invoice->ex_factory_date) }}</td>
            <td style="vertical-align: top !important;white-space: nowrap;text-align:center;border:1px solid black;">{{ \Str::upper($invoice->vessel_sail) }}</td>
            <td style="vertical-align: top !important;white-space: nowrap;text-align:center;border:1px solid black;">{{ $invoice->qty }}</td>
            <td style="vertical-align: top !important;white-space: nowrap;text-align:right;border:1px solid black;">{{ $invoice->value }}</td>
            <td style="vertical-align: top !important;white-space: nowrap;text-align:center;border:1px solid black;">{{ \Str::upper($invoice->rdt) }}</td>
            <td style="vertical-align: top !important;white-space: nowrap;text-align:right;border:1px solid black;">{{ $invoice->ram ?? 0 }}</td>
            <td style="text-align:center;white-space: nowrap;text-align:center;border:1px solid black;">{{ isset($invoice->po_list[0]) ? $invoice->po_list[0]->po_no : '' }}</td>
            <td style="text-align:center;white-space: nowrap;text-align:center;border:1px solid black;">{{ isset($invoice->po_list[0]) ? $invoice->po_list[0]->inv_qty : '' }}</td>
        </tr>
        @else
        @foreach ($invoice->po_list as $key => $po)
            @if ($key == 0)
            <tr>
                <td @if($invoice->rowspan > 1) rowspan="{{$invoice->rowspan}}" @endif style="vertical-align: top !important;text-align:center;white-space: nowrap;border:1px solid black;">{{ $i }}</td>
                <td @if($invoice->rowspan > 1) rowspan="{{$invoice->rowspan}}" @endif style="vertical-align: top !important;text-align:center;white-space: nowrap;border:1px solid black;">{!! $invoice->buyer !!}</td>
                <td @if($invoice->rowspan > 1) rowspan="{{$invoice->rowspan}}" @endif style="vertical-align: top !important;text-align:center;white-space: nowrap;border:1px solid black;">{{ $invoice->bank }}</td>
                <td @if($invoice->rowspan > 1) rowspan="{{$invoice->rowspan}}" @endif style="vertical-align: top !important;text-align:center;white-space: nowrap;border:1px solid black;">{{ $invoice->file_no }}</td>
                <td @if($invoice->rowspan > 1) rowspan="{{$invoice->rowspan}}" @endif style="vertical-align: top !important;white-space: nowrap;text-align:center;border:1px solid black;">{{ $invoice->invoice_no }}</td>
                <td @if($invoice->rowspan > 1) rowspan="{{$invoice->rowspan}}" @endif style="vertical-align: top !important;white-space: nowrap;text-align:center;border:1px solid black;">{{ \Str::upper($invoice->invoice_date) }}</td>
                <td @if($invoice->rowspan > 1) rowspan="{{$invoice->rowspan}}" @endif style="vertical-align: top !important;white-space: nowrap;text-align:center;border:1px solid black;">{{ $invoice->exp_no }}</td>
                <td @if($invoice->rowspan > 1) rowspan="{{$invoice->rowspan}}" @endif style="vertical-align: top !important;white-space: nowrap;text-align:center;border:1px solid black;">{{ \Str::upper($invoice->exp_date) }}</td>
                <td @if($invoice->rowspan > 1) rowspan="{{$invoice->rowspan}}" @endif style="vertical-align: top !important;white-space: nowrap;text-align:center;border:1px solid black;">{!! $invoice->elc_no !!}</td>
                <td @if($invoice->rowspan > 1) rowspan="{{$invoice->rowspan}}" @endif style="vertical-align: top !important;white-space: nowrap;text-align:center;border:1px solid black;">{{ $invoice->destination }}</td>
                <td @if($invoice->rowspan > 1) rowspan="{{$invoice->rowspan}}" @endif style="vertical-align: top !important;white-space: nowrap;text-align:center;border:1px solid black;">{{ \Str::upper($invoice->ex_factory_date) }}</td>
                <td @if($invoice->rowspan > 1) rowspan="{{$invoice->rowspan}}" @endif style="vertical-align: top !important;white-space: nowrap;text-align:center;border:1px solid black;">{{ \Str::upper($invoice->vessel_sail) }}</td>
                <td @if($invoice->rowspan > 1) rowspan="{{$invoice->rowspan}}" @endif style="vertical-align: top !important;white-space: nowrap;text-align:center;border:1px solid black;">{{ $invoice->qty }}</td>
                <td @if($invoice->rowspan > 1) rowspan="{{$invoice->rowspan}}" @endif style="vertical-align: top !important;white-space: nowrap;text-align:right;border:1px solid black;">{{ $invoice->value }}</td>
                <td @if($invoice->rowspan > 1) rowspan="{{$invoice->rowspan}}" @endif style="vertical-align: top !important;white-space: nowrap;text-align:center;border:1px solid black;">{{ \Str::upper($invoice->rdt) }}</td>
                <td @if($invoice->rowspan > 1) rowspan="{{$invoice->rowspan}}" @endif style="vertical-align: top !important;white-space: nowrap;text-align:right;border:1px solid black;">{{ $invoice->ram ?? 0 }}</td>
                <td style="text-align:center;white-space: nowrap;text-align:center;border:1px solid black;">{{ $po->po_no }}</td>
                <td style="text-align:center;white-space: nowrap;text-align:center;border:1px solid black;">{{ $po->inv_qty }}</td>
            </tr>
            @else
            <tr>
                <td style="text-align:center;white-space: nowrap;text-align:center;border:1px solid black;">{{ $po->po_no }}</td>
                <td style="text-align:center;white-space: nowrap;text-align:center;border:1px solid black;">{{ $po->inv_qty }}</td>
            </tr>
            @endif
        @endforeach

        @endif
        @endforeach
    @endforeach

    </tbody>
</table>
