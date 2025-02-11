<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title }}</title>
    <style>
      @page {
        margin-top: 1in;
        margin-bottom: 1in;
        header: page-header;
        footer: page-footer;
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
      table#export_data_excel{
        font-size: 20px !important;
      }
      table#page_footer{
        font-size: 10px !important;
      }
    </style>
  </head>

  <body>
    <htmlpageheader name="page-header">
      <div class="row mb-3 print-header">
        <div class="col-md-12 text-center">
          <h2 class="mb-0"><strong>{{ $title }}</strong></h2>
           <strong>For the period {{ date('F d, Y', strtotime($from)) }} to {{ date('F d, Y', strtotime($to)) }}</strong>
        </div>
      </div>
    </htmlpageheader>

    <htmlpagefooter name="page-footer">
      <table class="w-100" id="page_footer">
        <tr>
          <td>Printed by <strong>{{ auth()->user()->name  }} at {{ date('Y-m-d H:i') }}</strong></td>
          <td class="text-right"><small>Page {PAGENO} of {nb}</small></td>
        </tr>
      </table>
    </htmlpagefooter>

    <div class="container">
      <table class="w-100">
        <tr>
          <td class="text-center">
            {{ '['.$account->accountGroup->code.'] '.$account->accountGroup->name }}
            {{ '['.$account->code.'] '.$account->name }}
          </td>
        </tr>
      </table>
      <table class="table table-bordered export-table" id="export_data_excel" border="1">
        <!-- <tr>
            <th colspan="3">Group</th>
            <th colspan="3">Ledger</th>
            <th>From</th>
            <th>To</th>
            <th></th>
        </tr>
        <tr>
            <td colspan="3">{{ '['.$account->accountGroup->code.'] '.$account->accountGroup->name }}</td>
            <td colspan="3">{{ '['.$account->code.'] '.$account->name }}</td>
            <td>{{ $from }}</td>
            <td>{{ $to }}</td>
            <td class="text-right"></td>
        </tr> -->
        <tr class="text-center">
          <th width="50"><strong>Sl</strong></th>
          <th width="100"><strong>Date</strong></th>
          <th width="200"><strong>Cost Center</strong></th>
          <th width="140"><strong>Reference</strong></th>
          <th width="300"><strong>Ledger</strong></th>
          <th style="white-space: normal;"><strong>Remarks</strong></th>
          <th class="text-right" width="130"><strong>Debit</strong></th>
          <th class="text-right" width="130"><strong>Credit</strong></th>
          <th class="text-right" width="170"><strong>Closing Balance</strong></th>
        </tr>
        {{--<tr class="bg-lightgreen">
          <td colspan="6" class="text-right">Opening Balance ({{ '['.$account->code.'] '.$account->name }})</td>
          <!-- <td class="text-right" width="150">{{ $account->type == 'D' ? systemMoneyFormat($account->opening_balance) : 0 }}</td>
          <td class="text-right" width="150">{{ $account->type == 'C' ? systemMoneyFormat($account->opening_balance) : 0 }}</td> -->
          <td class="text-right" width="150">{{ $coa_ob > 0 ? systemMoneyFormat($coa_ob) : 0 }}</td>
          <td class="text-right" width="150">{{ $coa_ob < 0 ? systemMoneyFormat(-$coa_ob) : 0 }}</td>
          <td></td>
        </tr>--}}
        @php 
        $grand_debit = $grand_credit = $unit_ob = 0; 
        @endphp
        @foreach($entries as $entry)
        @php 
        $grand_debit += $entry->op_bal > 0 ? $entry->op_bal : 0;
        $grand_credit += $entry->op_bal < 0 ? -$entry->op_bal : 0; 
        @endphp
        <tr class="bg-aliceblue">   
          <td colspan="4">{{ $entry->unit_full_name }}</td>
          <td colspan="2" class="text-right">Opening Balance ({{ $entry->unit }})</td>
          <td class="text-right">{{ $entry->op_bal > 0 ? systemMoneyFormat($entry->op_bal) : 0 }}</td>
          <td class="text-right">{{ $entry->op_bal < 0 ? systemMoneyFormat(-$entry->op_bal) : 0 }}</td>
          <td></td>
        </tr>
          @php $sl = 1; @endphp
          @foreach($entry->entries as $item)
          <tr>
            <td class="text-center">{{ $sl++ }}</td>
            <td class="text-center">{{ $item->date }}</td>
            <td>[{{ $item->cost_center_code }}] {{ $item->cost_center }}</td>
            <td class="text-center">{{ $item->code }}</td>
            <td>
                <a class="text-primary" onclick="getShortDetails($(this))" data-id="{{ $item->id }}" data-entry-type="{{ $item->entry_type }}" data-code="{{ $item->code }}">
                    <p>Debit: {{ $item->debit_items }}</p>
                    <p>Credit: {{ $item->credit_items }}</p>
                </a>
            </td>
            <td style="word-wrap: break-word;">
              <div style="width: 500px;">
                {{ $item->notes }}
                @if($item->supplier_info)
                Supplier: {{ $item->supplier_info }}
                @endif
              </div>
            </td>
            <td class="text-right">{{ $item->debit > 0 ? systemMoneyFormat($item->debit) : 0 }}</td>
            <td class="text-right">{{ $item->credit > 0 ? systemMoneyFormat($item->credit) : 0 }}</td>
            <td class="text-right">{{ $item->unit_closing_balance > 0 ? systemMoneyFormat($item->unit_closing_balance) : '('.systemMoneyFormat(-$item->unit_closing_balance).')' }}</td>
          </tr>
          @endforeach
        @php 
        $grand_debit += $entry->total_debit;
        $grand_credit += $entry->total_credit;
        $closing_balance = $entry->op_bal + $entry->total_debit - $entry->total_credit;
        @endphp
        <tr>
            <td colspan="6" class="text-right"><strong>Closing Balance - [{{ $entry->unit }}]</strong></td>
            <td class="text-right" width="150"><strong>{{ systemMoneyFormat($entry->total_debit) }}</strong></td>
            <td class="text-right" width="150"><strong>{{ systemMoneyFormat($entry->total_credit) }}</strong></td>
            <td class="text-right" width="150"><strong>{{ $closing_balance > 0 ? systemMoneyFormat($closing_balance) : '('.systemMoneyFormat(-$closing_balance).')' }}</strong></td>
        </tr>
        @endforeach
        @php
        $grand_debit = $coa_ob > 0 ? $coa_ob + $grand_debit : $grand_debit;
        $grand_credit = $coa_ob < 0 ? -$coa_ob + $grand_credit : $grand_credit;
        
        $grand_closing_balance1 = $grand_debit - $grand_credit;
        @endphp
        <tr>
            <td colspan="6" class="text-right"><strong>Grand Total</strong></td>
            <td class="text-right"><strong>{{ systemMoneyFormat($grand_debit) }}</strong></td>
            <td class="text-right"><strong>{{ systemMoneyFormat($grand_credit) }}</strong></td>
            <td></td>
        </tr>
        <tr>
            <td colspan="6" class="text-right"><strong>Total Closing Balance</strong></td>
            <td class="text-right"><strong>{{ $grand_closing_balance1 > 0 ? systemMoneyFormat($grand_closing_balance1) : 0 }}</strong></td>
            <td class="text-right"><strong>{{ $grand_closing_balance1 < 0 ? systemMoneyFormat(-$grand_closing_balance1) : 0 }}</strong></td>
            <td></td>
        </tr>
      </table>
    </div>
    @php //exit(); @endphp
  </body>
</html>
