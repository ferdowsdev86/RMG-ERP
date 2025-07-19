<div class="row mb-3">
    <div class="col-md-12 text-center">
        <h2 class="mb-0"><strong class="fs-4">{{ $title }}</strong></h2>
        <strong class="fs-3">For the period {{ date('F d, Y', strtotime($from)) }} to {{ date('F d, Y', strtotime($to)) }}</strong><br>
        <strong class="fs-2">
           {{ '['.$account->accountGroup->code.'] '.$account->accountGroup->name }}
            {{ '['.$account->code.'] '.$account->name }} 
        </strong>
    </div>
</div>

<table class="table table-bordered export-table" id="export_data_excel" border="1">
    <!-- <tr>
        <th colspan="3">Group</th>
        <th colspan="4">Ledger</th>
        <th>From</th>
        <th>To</th>
        <th></th>
    </tr>
    <tr>
        <td colspan="3">{{ '['.$account->accountGroup->code.'] '.$account->accountGroup->name }}</td>
        <td colspan="4">{{ '['.$account->code.'] '.$account->name }}</td>
        <td>{{ $from }}</td>
        <td>{{ $to }}</td>
        <td class="text-right"></td>
    </tr> -->
    <tr class="text-center">
        <th width="50"><strong>Sl</strong></th>
        <td width="100"><strong>Date</strong></td>
        <td width="200"><strong>Cost Center</strong></td>
        <td width="140"><strong>Reference</strong></td>
        <td width="300"><strong>Ledger</strong></td>
        <td style="white-space: normal;"><strong>Narration</strong></td>
        <td class="text-right" width="130"><strong>Debit</strong></td>
        <td class="text-right" width="130"><strong>Credit</strong></td>
        <td class="text-right" width="170"><strong>Balance</strong></td>
    </tr>
    {{-- <tr class="bg-lightgreen">
        <td colspan="6" class="text-right">Opening Balance ({{ '['.$account->code.'] '.$account->name }})</td>
        <!-- <td class="text-right" width="150">{{ $account->type == 'D' ? systemMoneyFormat($account->opening_balance) : 0 }}</td>
        <td class="text-right" width="150">{{ $account->type == 'C' ? systemMoneyFormat($account->opening_balance) : 0 }}</td> -->
        <td class="text-right" width="150">{{ $coa_ob > 0 ? systemMoneyFormat($coa_ob) : 0 }}</td>
        <td class="text-right" width="150">{{ $coa_ob < 0 ? systemMoneyFormat(-$coa_ob) : 0 }}</td>
        <td></td>
    </tr> --}}

    @php
    $grand_ob = 0;
    foreach($entries as $gob){
        $grand_ob += $gob->op_bal;
    }
    @endphp

    <tr class="bg-lightgreen">   
        <td colspan="7">
            <h4 class="py-2 font-weight-bold">
                <label class="float-right font-weight-bold">Grand Opening</label>
            </h4>
        </td>
        <td class="text-right" width="150">{{ $grand_ob > 0 ? systemMoneyFormat($grand_ob) : 0 }}</td>
        <td class="text-right" width="150">{{ $grand_ob < 0 ? systemMoneyFormat(-$grand_ob) : 0 }}</td>
        <td width="150"></td>
    </tr>

    @php 
    $grand_debit = $grand_credit = $unit_ob = 0; 
    @endphp
    @foreach($entries as $entry)
    @php 
    $grand_debit += $entry->op_bal > 0 ? $entry->op_bal : 0;
    $grand_credit += $entry->op_bal < 0 ? -$entry->op_bal : 0; 
    @endphp
    <tr class="bg-aliceblue">   
        <td colspan="5"><strong>{{ $entry->unit_full_name }}</strong></td>
        <td colspan="2" class="text-right">Opening Balance ({{ $entry->unit }})</td>
        <td class="text-right">{{ $entry->op_bal > 0 ? systemMoneyFormat($entry->op_bal) : 0 }}</td>
        <td class="text-right">{{ $entry->op_bal < 0 ? systemMoneyFormat(-$entry->op_bal) : 0 }}</td>
        <td></td>
    </tr>
    @php $sl = 1; @endphp
    @foreach($entry->entries as $item)
    <tr class="{{ $item->supplier_hit === 0 ? 'text-danger' : '' }} cl-{{$item->supplier_hit}}">
        <td class="text-center">{{ $sl++ }}</td>
        <td class="text-center">{{ $item->date }}</td>
        <td>{{ $item->cost_center }}<br>[{{ $item->cost_center_code }}]</td>
        <td class="text-center">{{ $item->code }}</td>
        <td class="text-center">{{ $item->supplier_hit == 1 ? 'Yes' : 'No' }}</td>
        <td>
            <a class="text-primary" onclick="getShortDetails($(this))" data-id="{{ $item->id }}" data-entry-type="{{ $item->entry_type }}" data-code="{{ $item->code }}">
                <p>Debit: {{ $item->debit_items }}</p>
                <p>Credit: {{ $item->credit_items }}</p>
            </a>
        </td>
        <td style="word-wrap: break-word;">
            <div class="w-50-px">
                {{ $item->notes }}
                @if($item->supplier_info)
                Supplier: {{ $item->supplier_info }}
                @endif    
            </div>
        </td>
        <td class="text-right">{{ $item->debit > 0 ? systemMoneyFormat($item->debit) : 0 }}</td>
        <td class="text-right">{{ $item->credit > 0 ? systemMoneyFormat($item->credit) : 0 }}</td>
        <td class="text-right">
            {{ $item->unit_closing_balance > 0 ? systemMoneyFormat($item->unit_closing_balance) : '('.systemMoneyFormat(-$item->unit_closing_balance).')' }}
        </td>
    </tr>
    @endforeach
    @php 
    $grand_debit += $entry->total_debit;
    $grand_credit += $entry->total_credit;
    $closing_balance = $entry->op_bal + $entry->total_debit - $entry->total_credit;
    @endphp
    <tr>
        <td colspan="7" class="text-right"><strong>Closing Balance - [{{ $entry->unit }}]</strong></td>
        <td class="text-right"><strong>{{ systemMoneyFormat($entry->total_debit) }}</strong></td>
        <td class="text-right"><strong>{{ systemMoneyFormat($entry->total_credit) }}</strong></td>
        <td class="text-right">
            <strong>{{ $closing_balance > 0 ? systemMoneyFormat($closing_balance) : '('.systemMoneyFormat(-$closing_balance).')' }}</strong>
        </td>
    </tr>
    @endforeach
    @php
    $grand_debit = $coa_ob > 0 ? $coa_ob + $grand_debit : $grand_debit;
    $grand_credit = $coa_ob < 0 ? -$coa_ob + $grand_credit : $grand_credit;

    $grand_closing_balance1 = $grand_debit - $grand_credit;
    @endphp
    <tr>
        <td colspan="7" class="text-right"><strong>Grand Total</strong></td>
        <td class="text-right"><strong>{{ systemMoneyFormat($grand_debit) }}</strong></td>
        <td class="text-right"><strong>{{ systemMoneyFormat($grand_credit) }}</strong></td>
        <td></td>
    </tr>
    <tr>
        <td colspan="7" class="text-right"><strong>Total Closing Balance</strong></td>
        <td class="text-right"><strong>{{ $grand_closing_balance1 > 0 ? systemMoneyFormat($grand_closing_balance1) : 0 }}</strong></td>
        <td class="text-right"><strong>{{ $grand_closing_balance1 < 0 ? systemMoneyFormat(-$grand_closing_balance1) : 0 }}</strong></td>
        <td></td>
    </tr>
</table>

<style>
.bg-aliceblue{
    background: aliceblue;
}
.bg-lightgreen{
    background: lightgreen;
}
.fs-4{
    font-size: 2rem !important;
}
.fs-3{
    font-size: 1.5rem !important;
}
.fs-2{
    font-size: 1rem !important;
}
</style>

<script type="text/javascript">
console.log("{{ $pdf_link }}");
$("#ledger_report_pdf").attr("href", "<?=$pdf_link;?>");
function getShortDetails(element) {
    $.dialog({
        title: (element.attr('data-entry-type'))+" Voucher #"+(element.attr('data-code')),
        content: "url:{{ url('accounting/entries') }}/"+(element.attr('data-id'))+"?short-details",
        animation: 'scale',
        columnClass: 'col-md-12',
        closeAnimation: 'scale',
        backgroundDismiss: true
    });
}
</script>