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
        background: url('assets/idcard/letterhead/{{ getUnitCode(0) }}.png') no-repeat 0 0;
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
                {{ $title }} Printed by <strong>{{ auth()->user()->name  }} at {{ date('Y-m-d H:i') }}</strong>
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
      <h5>Ledger statement for <strong>[{{ $account->code }}] {{ $account->name }}</strong> from <strong>{{ date('d-M-Y', strtotime($from)) }}</strong> to <strong>{{ date('d-M-Y', strtotime($to)) }}</strong></h5>
      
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
    </div>
  </body>
</html>
