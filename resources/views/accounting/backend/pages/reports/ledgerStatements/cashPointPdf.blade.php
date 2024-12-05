<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title }}</title>
    <style>
      @page {
        margin-top: 0.35in !important;
        margin-bottom: 0.6in !important;
        header: page-header;
        footer: page-footer;        
        background-image-resize: 6;
      }

      html, body, p  {
        font-size:  11px !important;
        color: #000000;
      }

      table {
        width: 100% !important;
        border-spacing: 0px !important;
        margin-top: 10px !important;
        margin-bottom: 15px !important;
      }
      table caption {
        color: #000000 !important;
      }
      table td {
        padding-top: 1px !important;
        padding-bottom: 1px !important;
        padding-left: 7px !important;
        padding-right: 7px !important;
      }
      .table-non-bordered {
        padding-left: 0px !important;
      }
      .table-bordered {
        border-collapse: collapse;
      }
      .table-bordered td {
        border: 1px solid #000000;
        padding: 5px;
      }
      .table-bordered tr:first-child td {
        border-top: 0;
      }
      .table-bordered tr td:first-child {
        border-left: 0;
      }
      .table-bordered tr:last-child td {
        border-bottom: 0;
      }
      .table-bordered tr td:last-child {
        border-right: 0;
      }
      .mt-0 {
        margin-top: 0;
      }
      .mb-0 {
        margin-bottom: 0;
      }
      .image-space {
        white-space: wrap !important;
        padding-top: 45px !important;
      }
      .break-before {
        page-break-before: always;
        break-before: always;
      }
      .break-after {
        break-after: always;
      }
      .break-inside {
        page-break-inside: avoid;
        break-inside: avoid;
      }
      .break-inside-auto {
        page-break-inside: auto;
        break-inside: auto;
      }
      .space-top {
        margin-top: 10px;
      }
      .space-bottom {
        margin-bottom: 10px;
      }

      .text-right{
        text-align: right !important;
      }
      .text-center{
        text-align: center !important;
      }
      .text-left{
        text-align: left !important;
      }
      .fs-13{
        font-size: 13px !important;
      }
      .col-6{
        width: 50% !important;
      }
    </style>
  </head>

  <body>
    <div class="row">
      <div class="col-lg-12">
        <table class="w-100 mb-0">
          <tr>
            <td colspan="2" class="text-center">
              <h1><strong>{!! $title !!}</strong></h1>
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

    <htmlpagefooter name="page-footer">
      <table class="table">
        <tbody>
          <tr>
            <td>Printed by <strong>{{ auth()->user()->name  }}</strong></td>
            <td class="text-right"><small>Page {PAGENO} of {nb}</small></td>
          </tr>
        </tbody>
      </table>
    </htmlpagefooter>

    <div class="container">
        @php $global_balance = 0; @endphp
        <table class="table table-bordered" id="export_data_excel">
            <tr>
                <td width="75" class="text-center"><strong>Date</strong></td>
                <td class="text-center"><strong>Cost Center</strong></td>
                <td class="text-center"><strong>Reference</strong></td>
                <td class="text-center"><strong>Ledger</strong></td>
                <td width="75" class="text-center"><strong>Debit</strong></td>
                <td width="75" class="text-center"><strong>Credit</strong></td>
                <td width="85" class="text-center"><strong>Closing Balance</strong></td>
            </tr>
            <tr>
                <td colspan="4" class="text-right"><strong>Opening Balance</strong></td>
                <td class="text-right"><strong> {{ $global_balance > 0 ? $global_balance : '' }}</strong></td>
                <td class="text-right"><strong> {{ $global_balance < 0 ? -$global_balance : '' }}</strong></td>
                <td class="text-right"><strong></strong></td>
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
                <td class="text-right"><strong>{{ $total_debit > 0 ? systemMoneyFormat($total_debit) : '' }}</strong></td>
                <td class="text-right"><strong>{{ $total_credit > 0 ? systemMoneyFormat($total_credit) : '' }}</strong></td>
                <td class="text-right"><strong>{{ systemMoneyFormat($row_cl_balance > 0 ? $row_cl_balance : -$row_cl_balance) }}</strong></td>
            </tr>
            @endif
            @endif
            @endforeach

            <tr>
              <td colspan="4" class="text-right"><strong>Grand Total</strong></td>
              <td class="text-right"><strong>{{ $grand_debit > 0 ? systemMoneyFormat($grand_debit) : '' }}</strong></td>
              <td class="text-right"><strong>{{ $grand_credit > 0 ? systemMoneyFormat($grand_credit) : '' }}</strong></td>
              <td></td>
            </tr>
        </table>
    </div>
  </body>
</html>
