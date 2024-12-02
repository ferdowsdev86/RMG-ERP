@php 
$global_balance = 0; 
@endphp

<div class="row">
    <div class="col-lg-12">
        <table class="w-100 mb-0">
            <tr>
                <td colspan="2" class="text-center">
                    <h1 style="font-size: 25px;"><strong>{!! $title !!}</strong></h1>
                </td>
            </tr>
            <tr><td></td><td></td></tr>
            <tr><td></td><td></td></tr>
            <tr><td></td><td></td></tr>
            <tr><td></td><td></td></tr>
            <tr><td></td><td></td></tr>
            <tr><td></td><td></td></tr>
            <tr>
                <td>Statement From <strong>{{ date('M d, Y', strtotime($from)) }}</strong> To <strong>{{ date('M d, Y', strtotime($to)) }}</strong></td>
                <td class="text-right">
                    @if($empl_info)
                    <strong>{{ $empl_info->name }} [{{ $empl_info->associate_id }}]</strong>
                    @else
                    @if(auth()->user()->hasRole('Cashier'))
                    <strong>{{ auth()->user()->name }} [{{ auth()->user()->associate_id }}]</strong>
                    @endif
                    @endif
                </td>
            </tr>
        </table>
    </div>
</div>

<table class="table table-bordered" id="export_data_excel">
    <tr class="text-center">
        <td style="width: 5%"><strong>Date</strong></td>
        <td style="width: 8%"><strong>Cost Center</strong></td>
        <td style="width: 8%"><strong>Reference</strong></td>
        <td style="width: 10%"><strong>Ledger</strong></td>
        <td class="no-print" style="width: 8%"><strong>Type</strong></td>
        <td style="width: 9%" class="text-right"><strong>Debit</strong></td>
        <td style="width: 9%" class="text-right"><strong>Credit</strong></td>
        <td style="width: 14%" class="text-right"><strong>Closing Balance</strong></td>
    </tr>
    <tr>
        <td style="width: 8%" colspan="4" class="text-right"><strong>Opening Balance</strong></td>
        <td class="no-print"></td>
        <td style="width: 9%" class="text-right"><strong> {{ $global_balance > 0 ? $global_balance : '' }}</strong></td>
        <td style="width: 9%" class="text-right"><strong> {{ $global_balance < 0 ? -$global_balance : '' }}</strong></td>
        <td style="width: 14%" class="text-right"><strong></strong></td>
    </tr>
    @php $grand_debit = $grand_credit = 0; @endphp
    @foreach($g_entries as $g_entry)
    @if($g_entry->entry_count > 0)
    @php $debit1 = 0; $credit1 = 0; @endphp
    @foreach($g_entry->entries as $entry2)
    @php
        $debit2 = 0;
        $credit2 = 0;
        foreach($entry2->items->where('unit_id', $g_entry->ci_coaid) as $item2){//chart_of_account_id
            $debit2 += ($item2->debit_credit == "D" ? $item2->amount : 0);
            $credit2 += ($item2->debit_credit == "C" ? $item2->amount : 0);
        }
        $debit1 += $debit2;
        $credit1 += $credit2;
    @endphp
    @endforeach
    @if($debit1 > 0 && $credit1)
    <tr class="bg-aliceblue">
        <td colspan="4">
            <h4 class="py-2 font-weight-bold">
                {{ $g_entry->cash_ledger }}
            </h4>
        </td>
        <td class="no-print"></td>
        <td class="text-right">{{ $g_entry->op_balance > 0 ? systemMoneyFormat($g_entry->op_balance) : '' }}</td>
        <td class="text-right">{{ $g_entry->op_balance < 0 ? systemMoneyFormat(-$g_entry->op_balance) : '' }}</td>
        <td></td>
    </tr>
    @endif

    @php $total_debit = 0; $total_credit = 0; $closing_balance = 0; $row_cl_balance = 0; @endphp
    @foreach($g_entry->entries as $key2 => $entry)
    @php
        $debit = 0;
        $credit = 0;

        foreach($entry->items->where('unit_id', $g_entry->ci_coaid) as $key => $item){//chart_of_account_id
            $debit += ($item->debit_credit == "D" && in_array($item->chart_of_account_id, $getCashPoints) ? $item->amount : 0);
            $credit += ($item->debit_credit == "C" && in_array($item->chart_of_account_id, $getCashPoints) ? $item->amount : 0);
        }

        $total_debit += ($debit > 0 ? $debit : 0);
        $total_credit += ($credit > 0 ? $credit : 0);
        $ind_closing_balance = ($closing_balance+(($debit > 0 ? $debit : 0)-($credit > 0 ? $credit : 0)));
        $closing_balance = $ind_closing_balance;
        
        if($key2 == 0){
            $row_cl_balance = $g_entry->op_balance + $debit - $credit;
        } else {
            $row_cl_balance += $debit - $credit;
        }
    @endphp
    @if($debit > 0 || $credit > 0)
    <tr>
        <td>{{ $entry->date }}</td>
        <td>{{ @$item->costCentre->name }}<br>[{{ @$item->costCentre->code }}]</td>
        <td><a href="{{ url('accounting/entries', $entry->id) }}" target="_blank">{{ $entry->code }}</a></td>
        <td>
            <a class="text-primary" onclick="getShortDetails($(this))" data-id="{{ $entry->id }}" data-entry-type="{{ $entry->entryType->name }}" data-code="{{ $entry->code }}">
                <p>Debit: {{ $entry->items->where('debit_credit', 'D')->pluck('chartOfAccount.name')->implode(', ').'['.$entry->items->where('debit_credit', 'D')->pluck('chartOfAccount.code')->implode(', ').']' }}</p>
                <p>Credit: {{ $entry->items->where('debit_credit', 'C')->pluck('chartOfAccount.name')->implode(', ').'['.$entry->items->where('debit_credit', 'C')->pluck('chartOfAccount.code')->implode(', ').']' }}</p>
            </a>
        </td>
        <td class="no-print">{{ $entry->entryType ? $entry->entryType->name : '' }}</td>
        <td class="text-right">{{ $debit > 0 ? $debit : '' }}</td>
        <td class="text-right">{{ $credit > 0 ? $credit : '' }}</td>
        <td class="text-right">{{ systemMoneyFormat($row_cl_balance > 0 ? $row_cl_balance : -$row_cl_balance) }}</td>
    </tr>
    @endif
    @endforeach
    @php 
    $global_balance += $closing_balance; 
    $grand_debit += $total_debit > 0 ? $total_debit : 0;
    $grand_credit += $total_credit > 0 ? $total_credit : 0;
    @endphp

    @php $debit4 = 0; $debit4 = 0; @endphp
    @foreach($g_entry->entries as $entry3)
    @php
        $debit44 = 0;
        $credit44 = 0;
        foreach($entry3->items->where('unit_id', $g_entry->ci_coaid) as $item22){//chart_of_account_id
            $debit44 += ($item22->debit_credit == "D" ? $item22->amount : 0);
            $credit44 += ($item22->debit_credit == "C" ? $item22->amount : 0);
        }
        $debit4 += $debit44;
        $debit4 += $credit44;
    @endphp
    @endforeach

    @if($debit4 > 0 && $debit4)
    <tr>
        <td colspan="4" class="text-right"><strong>Total: </strong></td>
        <td class="no-print"></td>
        <td class="text-right"><strong>{{ $total_debit > 0 ? systemMoneyFormat($total_debit) : '' }}</strong></td>
        <td class="text-right"><strong>{{ $total_credit > 0 ? systemMoneyFormat($total_credit) : '' }}</strong></td>
        <td class="text-right"><strong>{{ systemMoneyFormat($row_cl_balance > 0 ? $row_cl_balance : -$row_cl_balance) }}</strong></td>
    </tr>
    @endif
    @endif
    @endforeach
    <tr>
        <td colspan="4" class="text-right"><strong>Grand Total</strong></td>
        <td class="no-print"></td>
        <td class="text-right"><strong>{{ $grand_debit > 0 ? systemMoneyFormat($grand_debit) : '' }}</strong></td>
        <td class="text-right"><strong>{{ $grand_credit > 0 ? systemMoneyFormat($grand_credit) : '' }}</strong></td>
        <td></td>
    </tr>
    <!-- <tr>
        <td colspan="5" class="text-right"><strong>Closing Balance</strong></td>
        <td class="text-right"><strong>{{ $global_balance > 0 ? $global_balance : '' }}</strong></td>
        <td class="text-right"><strong>{{ $global_balance < 0 ? -$global_balance : '' }}</strong></td>
        <td></td>
    </tr> -->
</table>

<span id="pdfLink" class="d-none">{{ $pdf_link }}</span>
<style>
@media print{
    .iq-sidebar, .no-print, footer{
        display: none !important;
    }
    a{text-decoration: none !important; color: #000 !important;}
}
</style>