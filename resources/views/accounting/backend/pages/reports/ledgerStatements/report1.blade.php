<table class="table table-bordered export-table" id="export_data_excel" border="1">
    <tr>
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
    </tr>
    <tr class="text-center">
        <td width="100"><strong>Date</strong></td>
        <td width="300"><strong>Cost Center</strong></td>
        <td width="140"><strong>Reference</strong></td>
        <td width="300"><strong>Ledger</strong></td>
        <td style="white-space: normal;"><strong>Narration</strong></td>
        <td width="300"><strong>Supplier</strong></td>
        <td width="75"><strong>Type</strong></td>
        <td class="text-right" width="130"><strong>Debit</strong></td>
        <td class="text-right" width="130"><strong>Credit</strong></td>
        <td class="text-right" width="170"><strong>Closing Balance</strong></td>
    </tr>
    <tr class="bg-lightgreen">   
        <td colspan="7">            
            <h4 class="py-2 font-weight-bold">
                {{ '['.$account->accountGroup->code.'] '.$account->accountGroup->name }}
                {{ '['.$account->code.'] '.$account->name }}
                <label class="float-right font-weight-bold">Ledger Opening Balance</label>
            </h4>
        </td>
        <td class="text-right" width="150">{{ $account->type == 'D' ? systemMoneyFormat($account->opening_balance) : 0 }}</td>
        <td class="text-right" width="150">{{ $account->type == 'C' ? systemMoneyFormat($account->opening_balance) : 0 }}</td>
        <td width="150"></td>
    </tr>
    @php 
    $grand_debit = $grand_credit = 0; 
    @endphp
    @foreach($entries as $entry)
    <tr class="bg-aliceblue">   
        <td colspan="7">
            <h4 class="py-2 font-weight-bold">
                {{ $entry->unit }}
                <label class="float-right font-weight-bold">Opening Balance</label>
            </h4>
        </td>
        <td class="text-right" width="150">{{ $entry->op_bal > 0 ? systemMoneyFormat($entry->op_bal) : 0 }}</td>
        <td class="text-right" width="150">{{ $entry->op_bal < 0 ? systemMoneyFormat(-$entry->op_bal) : 0 }}</td>
        <td width="150"></td>
    </tr>
        @foreach($entry->entries as $item)
        <tr>
            <td>{{ $item->date }}</td>
            <td>{{ $item->cost_center }}<br>[{{ $item->cost_center_code }}]</td>
            <td>{{ $item->code }}</td>
            <td>
                <a class="text-primary" onclick="getShortDetails($(this))" data-id="{{ $item->id }}" data-entry-type="{{ $item->entry_type }}" data-code="{{ $item->code }}">
                    <p>Debit: {{ $item->debit_items }}</p>
                    <p>Credit: {{ $item->credit_items }}</p>
                </a>
            </td>
            <td>{{ $item->notes }}</td>
            <td>{{ $item->supplier_info }}</td>
            <td>{{ $item->entry_type ? $item->entry_type : '' }}</td>
            <td class="text-right">{{ $item->debit > 0 ? systemMoneyFormat($item->debit) : 0 }}</td>
            <td class="text-right">{{ $item->credit > 0 ? systemMoneyFormat($item->credit) : 0 }}</td>
            <td class="text-right">{{ $item->unit_closing_balance > 0 ? systemMoneyFormat($item->unit_closing_balance) : systemMoneyFormat(-$item->unit_closing_balance) }}</td>
        </tr>
        @endforeach
    @php 
    $grand_debit += $entry->total_debit;
    $grand_credit += $entry->total_credit;
    $closing_balance = $entry->op_bal + $entry->total_debit - $entry->total_credit;
    @endphp
    <tr>
        <td colspan="7" class="text-right"><strong>Closing Balance - [{{ $entry->unit }}]</strong></td>
        <td class="text-right" width="150"><strong>{{ systemMoneyFormat($entry->total_debit) }}</strong></td>
        <td class="text-right" width="150"><strong>{{ systemMoneyFormat($entry->total_credit) }}</strong></td>
        <td class="text-right" width="150"><strong>{{ $closing_balance > 0 ? systemMoneyFormat($closing_balance) : systemMoneyFormat(-$closing_balance) }}</strong></td>
    </tr>
    @endforeach
    @php
    $grand_debit += $account->opening_balance > 0 ? $account->opening_balance + $grand_debit : 0;
    $grand_credit += $account->opening_balance < 0 ? -$account->opening_balance + $grand_credit : 0;
    $grand_closing_balance1 = $grand_debit - $grand_credit;
    @endphp
    <tr>
        <td colspan="7" class="text-right"><strong>Grand Total</strong></td>
        <td class="text-right"><strong>{{ $grand_debit > 0 ? systemMoneyFormat($grand_debit) : 0 }}</strong></td>
        <td class="text-right"><strong>{{ $grand_credit > 0 ? systemMoneyFormat($grand_credit) : 0 }}</strong></td>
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