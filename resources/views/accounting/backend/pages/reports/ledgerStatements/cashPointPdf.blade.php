<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title }}</title>
    <style>
      @page {
        margin-top: 1.85in;
        margin-bottom: 1.25in;
        header: page-header;
        footer: page-footer;
        background: url('assets/idcard/letterhead/{{ $g_entry[0]->cash_ledger }}.png') no-repeat 0 0;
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
        text-align:  right !important;
      }
      .text-center{
        text-align: center !important;
      }
      .text-left{
        text-align: left !important;
      }
    </style>
  </head>

  <body>
    <htmlpageheader name="page-header">
      <div class="row mb-3 print-header">
        <div class="col-md-6" style="width: 50%;float:left;padding-top: 140px">
          <h2><strong>{{ $title }}</strong></h2>
        </div>
      </div>
    </htmlpageheader>

    <htmlpagefooter name="page-footer">
      <table class="table-bordered">
        <tbody>
          <tr>
            <td colspan="2" style="text-align: center;border: none !important"><br><br>
                {{ $title }} Printed by <strong>{{ auth()->user()->name  }}</strong>
            </td>
          </tr>
          <tr style="border: none !important">
            <td style="height: 50px; !important;border: none !important;border-right: none !important">

            </td>
            <td style="height: 50px; !important;border: none !important;border-left: none !important">

            </td>
          </tr>
          <tr>
            <td colspan="2" style="text-align: right;border: none !important;">
              <small>Page {PAGENO} of {nb}</small>
            </td>
          </tr>
        </tbody>
      </table>
    </htmlpagefooter>

    <div class="container">
        <h5>Ledger statement for </strong> from <strong>{{ date('d-M-Y', strtotime($from)) }}</strong> to <strong>{{ date('d-M-Y', strtotime($to)) }}</strong></h5>

        @php $global_balance = 0; @endphp
        <table class="table table-bordered" id="export_data_excel">
            <tr>
                <td colspan="8">
                    <h3 class="font-weight-bold">Date: {{ date("M d, Y", strtotime($from)) }} to {{ date("M d, Y", strtotime($to)) }}</h3>
                </td>
            </tr>
            <tr class="text-center">
                <td style="width: 5%"><strong>Date</strong></td>
                <td style="width: 8%"><strong>Cost Center</strong></td>
                <td style="width: 8%"><strong>Reference</strong></td>
                <td style="width: 10%"><strong>Ledger</strong></td>
                <td style="width: 8%"><strong>Type</strong></td>
                <td style="width: 9%" class="text-right"><strong>Debit</strong></td>
                <td style="width: 9%" class="text-right"><strong>Credit</strong></td>
                <td style="width: 14%" class="text-right"><strong>Closing Balance</strong></td>
            </tr>
            <tr>
                <td style="width: 8%" colspan="5" class="text-right"><strong>Opening Balance</strong></td>
                <td style="width: 9%" class="text-right"><strong> {{ $global_balance > 0 ? $global_balance : '' }}</strong></td>
                <td style="width: 9%" class="text-right"><strong> {{ $global_balance < 0 ? -$global_balance : '' }}</strong></td>
                <td style="width: 14%" class="text-right"><strong></strong></td>
            </tr>
            @php $grand_debit = $grand_credit = 0; @endphp
            @foreach($g_entries as $g_entry)
            @if($g_entry->entry_count > 0)
            <tr class="bg-aliceblue">
                <td colspan="5">
                    <h4 class="py-2 font-weight-bold">
                        {{ $g_entry->cash_ledger }}
                    </h4>
                </td>
                <td class="text-right">{{ $g_entry->op_balance > 0 ? systemMoneyFormat($g_entry->op_balance) : '' }}</td>
                <td class="text-right">{{ $g_entry->op_balance < 0 ? systemMoneyFormat(-$g_entry->op_balance) : '' }}</td>
                <td></td>
            </tr>
            @php $total_debit = 0; $total_credit = 0; $closing_balance = 0; $row_cl_balance = 0; @endphp
            @foreach($g_entry->entries as $key2 => $entry)
            @php
                $debit = 0;
                $credit = 0;

                foreach($entry->items->where('chart_of_account_id', $g_entry->ci_coaid) as $key => $item){
                    $debit += ($item->debit_credit == "D" ? $item->amount : 0);
                    $credit += ($item->debit_credit == "C" ? $item->amount : 0);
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
            <tr>
                <td>{{ $entry->date }}</td>
                <td>{{ $item->costCentre->name }}<br>[{{ $item->costCentre->code }}]</td>
                <td><a href="{{ url('accounting/entries', $entry->id) }}" target="_blank">{{ $entry->code }}</a></td>
                <td>
                    <a class="text-primary" onclick="getShortDetails($(this))" data-id="{{ $entry->id }}" data-entry-type="{{ $entry->entryType->name }}" data-code="{{ $entry->code }}">
                        <p>Debit: {{ $entry->items->where('debit_credit', 'D')->pluck('chartOfAccount.name')->implode(', ').'['.$entry->items->where('debit_credit', 'D')->pluck('chartOfAccount.code')->implode(', ').']' }}</p>
                        <p>Credit: {{ $entry->items->where('debit_credit', 'C')->pluck('chartOfAccount.name')->implode(', ').'['.$entry->items->where('debit_credit', 'C')->pluck('chartOfAccount.code')->implode(', ').']' }}</p>
                    </a>
                </td>
                <td>{{ $entry->entryType ? $entry->entryType->name : '' }}</td>
                <td class="text-right">{{ $debit > 0 ? $debit : '' }}</td>
                <td class="text-right">{{ $credit > 0 ? $credit : '' }}</td>
                <td class="text-right">{{ systemMoneyFormat($row_cl_balance > 0 ? $row_cl_balance : -$row_cl_balance) }}</td>
            </tr>
            @endforeach
            @php 
            $global_balance += $closing_balance; 
            $grand_debit += $total_debit > 0 ? $total_debit : 0;
            $grand_credit += $total_credit > 0 ? $total_credit : 0;
            @endphp
            <tr>
                <td colspan="5" class="text-right"><strong>Balance: </strong></td>
                <td class="text-right"><strong>{{ $total_debit > 0 ? systemMoneyFormat($total_debit) : '' }}</strong></td>
                <td class="text-right"><strong>{{ $total_credit > 0 ? systemMoneyFormat($total_credit) : '' }}</strong></td>
                <td class="text-right"><strong>{{ systemMoneyFormat($row_cl_balance > 0 ? $row_cl_balance : -$row_cl_balance) }}</strong></td>
            </tr>
            @endif
            @endforeach
            <!-- <tr>
                <td colspan="5" class="text-right"><strong>Grand Total</strong></td>
                <td class="text-right"><strong>{{ $grand_debit > 0 ? systemMoneyFormat($grand_debit) : '' }}</strong></td>
                <td class="text-right"><strong>{{ $grand_credit > 0 ? systemMoneyFormat($grand_credit) : '' }}</strong></td>
                <td></td>
            </tr>
            <tr>
                <td colspan="5" class="text-right"><strong>Closing Balance</strong></td>
                <td class="text-right"><strong>{{ $global_balance > 0 ? $global_balance : '' }}</strong></td>
                <td class="text-right"><strong>{{ $global_balance < 0 ? -$global_balance : '' }}</strong></td>
                <td></td>
            </tr> -->
        </table>
    </div>
  </body>
</html>
