@php $global_balance = 0; @endphp
@for($i = 0; $i < count($unit_ids); $i++)
    @foreach($units as $unit_name22)
        @if($unit_ids[$i] == $unit_name22->hr_unit_id)
            @php
            $global_balance += unit_opening_balance($unit_name22->hr_unit_id, $cost_center_id, date('Y-m-d', strtotime($from.' -1 days')), $chart_of_account_id)['opening_balance'];
            @endphp
        @endif
    @endforeach
@endfor

<table class="table table-bordered" id="export_data_excel">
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
        <td class="text-right">
            {{-- @$currency->symbol --}} {{-- $global_balance --}} {{-- @$opening_balance['balance'] --}}
        </td>
    </tr>
    <tr class="text-center">
        <td style="width: 5%"><strong>Date</strong></td>
        <td style="width: 8%"><strong>Cost Center</strong></td>
        <!-- <td style="width: 8%"><strong>Unit</strong></td> -->
        <td style="width: 8%"><strong>Reference</strong></td>
        <td style="width: 10%"><strong>Ledger</strong></td>
        <td style="width: 10%"><strong>Narration</strong></td>
        <td style="width: 10%"><strong>Supplier</strong></td>
        <td style="width: 8%"><strong>Type</strong></td>
        <!-- <td style="width: 7%" class="text-right"><strong>Currency</strong></td>
        <td style="width: 9%" class="text-right"><strong>Debit</strong></td>
        <td style="width: 9%" class="text-right"><strong>Credit</strong></td> -->
        <td style="width: 9%" class="text-right"><strong>Debit ({{ @$currency->code }})</strong></td>
        <td style="width: 9%" class="text-right"><strong>Credit ({{ @$currency->code }})</strong></td>
        <td style="width: 14%" class="text-right"><strong>Closing Balance ({{ @$currency->code }})</strong></td>
    </tr>
    <tr>
        <td style="width: 8%" colspan="7" class="text-right"><strong>Opening Balance</strong></td>
        <td style="width: 9%" class="text-right"><strong> {{ $global_balance > 0 ? $global_balance : '' }}</strong></td>
        <td style="width: 9%" class="text-right"><strong> {{ $global_balance < 0 ? -$global_balance : '' }}</strong></td>
        <td style="width: 14%" class="text-right"><strong></strong></td>
    </tr>    
    @php $grand_debit = $grand_credit = 0; @endphp
    @if(isset($entries[0]))    
    @for($i = 0; $i < count($unit_ids); $i++)
        @php
            $total_debit = 0;
            $total_credit = 0;
            $closing_balance = 0; //@$opening_balance['balance']; 
            $unit_taken = 0; 
            $row_cl_balance = 0;
        @endphp
    @foreach($entries as $keys => $entry)
    
    @if($entry->items[0]->costCentre->hr_unit_id == $unit_ids[$i])
    @php $unit_wise_op_balance = 0; @endphp
    @foreach($units as $unit_name)
        @if($entry->items[0]->costCentre->hr_unit_id == $unit_name->hr_unit_id && !$unit_taken)
        @php 
        $unit_wise_op_balance = unit_opening_balance($unit_name->hr_unit_id, $cost_center_id, date('Y-m-d', strtotime($from.' -1 days')), $chart_of_account_id)['opening_balance'];
        @endphp
    <tr class="bg-aliceblue">
        <td colspan="7">
            <h4 class="py-2 font-weight-bold">
                {{ $unit_name->hr_unit_name }}
            </h4>
        </td>
        <td class="text-right">{{ $unit_wise_op_balance > 0 ? $unit_wise_op_balance : 0 }}</td>
        <td class="text-right">{{ $unit_wise_op_balance < 0 ? number_format(-$unit_wise_op_balance, 2) : 0 }}</td>
        <td></td>
    </tr>
        @php $unit_taken = 1; @endphp
        @endif
    @endforeach

    @php
        $debit = 0;
        $credit = 0;
        $hr_unit = '';
        if($entry->items->where('chart_of_account_id', $chart_of_account_id)->count() > 0){
            foreach($entry->items->where('chart_of_account_id', $chart_of_account_id) as $key => $item){
                $debit += ($item->debit_credit == "D" ? $item->amount : 0);
                $credit += ($item->debit_credit == "C" ? $item->amount : 0);
                $hr_unit = optional($item->costCentre->unit)->hr_unit_short_name;                    
            }
        }
        
        $exchangeRate = 1;
        /*if($entry->exchangeRate->currency_id != $currency->id){
            $exchangeRate = json_decode($entry->exchangeRate->rates, true)[@$currency->id]['rate'];
        }*/

        $total_debit += ($debit > 0 ? $debit*$exchangeRate : 0);
        $total_credit += ($credit > 0 ? $credit*$exchangeRate : 0);

        $closing_balance = $unit_wise_op_balance + ($closing_balance+(($debit > 0 ? $debit*$exchangeRate : 0)-($credit > 0 ? $credit*$exchangeRate : 0)));
        if($keys == 0){
            $row_cl_balance = $unit_wise_op_balance + $debit - $credit;
        } else {
            $row_cl_balance += $debit - $credit;
        }
    @endphp
    <tr>
        <td>{{ $entry->date }}</td>
        <td>{{ $item->costCentre->name }}<br>[{{ $item->costCentre->code }}]</td>
        <!-- <td>{{ $hr_unit }}</td> -->
        <td>{{ $entry->number }} {{ $keys }}</td>

        <td>
            <a class="text-primary" onclick="getShortDetails($(this))" data-id="{{ $entry->id }}" data-entry-type="{{ $entry->entryType->name }}" data-code="{{ $entry->code }}">
                <p>Debit: {{ $entry->items->where('debit_credit', 'D')->pluck('chartOfAccount.name')->implode(', ').'['.$entry->items->where('debit_credit', 'D')->pluck('chartOfAccount.code')->implode(', ').']' }}</p>
                <p>Credit: {{ $entry->items->where('debit_credit', 'C')->pluck('chartOfAccount.name')->implode(', ').'['.$entry->items->where('debit_credit', 'C')->pluck('chartOfAccount.code')->implode(', ').']' }}</p>
            </a>
        </td>
        <td>{{ $entry->notes }}</td>
        <td>
            {{ getEntryVendor($entry) }}
        </td>
        <td>{{ $entry->entryType ? $entry->entryType->name : '' }}</td>
        <!-- <td class="text-center">{{ @$entry->exchangeRate->currency->code }}</td>
        <td class="text-right">{{ $debit > 0 ? systemMoneyFormat($debit) : '' }}</td>
        <td class="text-right">{{ $credit > 0 ? systemMoneyFormat($credit) : '' }}</td> -->
        <td class="text-right">{{ $debit > 0 ? systemMoneyFormat($debit*$exchangeRate) : '' }}</td>
        <td class="text-right">{{ $credit > 0 ? systemMoneyFormat($credit*$exchangeRate) : '' }}</td>
        <td class="text-right">{{ systemMoneyFormat($row_cl_balance > 0 ? $row_cl_balance : -$row_cl_balance) }}</td>
    </tr>
    @endif        
    @endforeach
    @if($unit_taken)
    @php 
    $global_balance += $closing_balance; 
    $grand_debit += $total_debit > 0 ? $total_debit : 0;
    $grand_credit += $total_credit > 0 ? $total_credit : 0;    
    @endphp
    <tr>
        <td colspan="7" class="text-right"><strong>Balance: ({{ @$currency->code }})</strong></td>
        <td class="text-right"><strong>{{ systemMoneyFormat($total_debit) }}</strong></td>
        <td class="text-right"><strong>{{ systemMoneyFormat($total_credit) }}</strong></td>
        <td class="text-right"><strong>{{ $closing_balance < 0 ? systemMoneyFormat(-$closing_balance) : systemMoneyFormat($closing_balance) }}</strong></td>
    </tr>
    @endif
    @endfor    
    @endif
    
    <tr>
        <td colspan="7" class="text-right"><strong>Grand Total</strong></td>
        <td class="text-right"><strong>{{ $grand_debit > 0 ? systemMoneyFormat($grand_debit) : '' }}</strong></td>
        <td class="text-right"><strong>{{ $grand_credit > 0 ? systemMoneyFormat($grand_credit) : '' }}</strong></td>
        <td></td>
    </tr>
    <tr>
        <td colspan="7" class="text-right"><strong>Closing Balance</strong></td>
        <td class="text-right"><strong>{{ $global_balance > 0 ? $global_balance : '' }}</strong></td>
        <td class="text-right"><strong>{{ $global_balance < 0 ? -$global_balance : '' }}</strong></td>
        <td></td>
    </tr>
</table>
<style>
.bg-aliceblue{
    background: aliceblue;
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
