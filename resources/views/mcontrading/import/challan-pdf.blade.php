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
        font-size:  12px !important;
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
      .font-weight-bold{
        font-weight: bold;
      }
    </style>
  </head>

  <body>
    <table>
        <tr>
            <td class="text-center">
                <h1><strong>{!! $title !!}</strong></h1>
            </td>
        </tr>
        <tr>
            <td class="text-center"><strong>Challan No#{{ $qry->challan_no }}</strong></td>
        </tr>
    </table>

    <htmlpagefooter name="page-footer">
      <table class="table">
        <tbody>
          <tr>
            <td>Printed by <strong>{{ auth()->user()->name  }} at {{ date('Y-m-d H:i') }}</strong></td>
            <td class="text-right"><small>Page {PAGENO} of {nb}</small></td>
          </tr>
        </tbody>
      </table>
    </htmlpagefooter>

    <table class="table">
        <tr>
            <td>
                <strong>Transport Name:</strong> {{ $qry->transport_name }}<br>
                <strong>Lock Number:</strong> {{ $qry->lock_number }}<br>
                <strong>Destination:</strong> {{ $qry->warehouse->name }}<br>{{ $qry->warehouse->address }}
            </td>
            <td>
                <strong>Driver Name:</strong> {{ $qry->driver_name }} <br>
                <strong>Driver Mobile:</strong> {{ $qry->driver_mobile }} <br>
                <strong>Driver Licence No:</strong> {{ $qry->driver_licence_no }}
            </td>
            <td>
                <strong>Challan Date:</strong> {{ $qry->challan_date }} <br>
                <strong>Transport Date:</strong> {{ $qry->transport_date }} <br>
                <strong>Vehicle Number:</strong> {{ $qry->vechile_number }}
            </td>
        </tr>
    </table>
    <h4 class="font-weight-bold py-2">Challan Items</h4>
    <table class="table table-bordered">
        <tr>
            <td class="text-center font-weight-bold" width="15">Sl</td>
            <td class="text-center font-weight-bold">Item Name</td>
            <td class="text-center font-weight-bold" width="100">Challan Qty/UOM</td>
            <td class="text-center font-weight-bold" width="100">Weight Qty/UOM</td>
        </tr>
        @foreach($qry->challan_items as $k => $challan_item)
        <tr>
            <td class="text-center">{{ $k+1 }}</td>
            <td>{{ $challan_item->mcon_items->name }}</td>
            <td class="text-center">{{ $challan_item->challan_qty }} {{ $challan_item->product_unit->unit_name }}</td>
            <td class="text-center">{{ $challan_item->challan_qty }} {{ $challan_item->weight_unit->unit_name }}</td>
        </tr>
        @endforeach
    </table>
    <table>
        <tr>
            <td><strong>Remarks:</strong> {{ $qry->remarks }}</td>
        </tr>
    </table>
    <table>
        <tr>
            <td style="text-align: center"><hr>Receive By</td>
            <td style="text-align: center"><hr>Check By</td>
            <td style="text-align: center"><hr>Authorised By</td>
        </tr>
    </table>
  </body>
</html>
