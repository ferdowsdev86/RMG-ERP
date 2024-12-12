<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Unit Summary</title>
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
    <div class="main-content">
        <div class="main-content-inner">
            <div class="card card-primary">
                <div class="card-header">
                    <h3 class="card-title float-left mb-0 class-center">
                        Unit Summary<br>
                        <small>{{ $date }}</small>
                    </h3>
                </div>
                <div class="card-body">
                    <table class="table table-bordered export-table mb-0">
                        <tr class="bg-aliceblue text-center">
                            <th>Unit</th>
                            <th>Debit</th>
                            <th>Credit</th>
                        </tr>
                        @foreach($qry as $ftc)
                        <tr>   
                            <td>{{ $ftc->coa }}</td>
                            <td class="text-right" width="150">{{ $ftc->dr }}</td>
                            <td class="text-right" width="150">{{ $ftc->cr }}</td>
                        </tr>
                        @endforeach
                        <tr>   
                            <th class="text-right">Total</th>
                            <th class="text-right" width="150">{{ $qry->sum('dr') }}</th>
                            <th class="text-right" width="150">{{ $qry->sum('cr') }}</th>
                        </tr>
                    </table>
                </div>
            </div>
        </div>
    </div>
  </body>
</html>