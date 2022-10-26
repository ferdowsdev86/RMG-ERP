<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Order PO Booking</title>

    <style>
    @page { margin: 60px 40px; border:1px solid black;}

    #footer { position: fixed; left: 0px; bottom: -60px; right: 0px; height: 60px;}
    #footer .page:after { content: counter(page, upper-roman); }

    body{
            font-family: Poppins, sans-serif;
        }
        td ,tr{

         font-size: 9px;
         }
         td p{
            padding: 0px;
            margin: 0px;
            font-size: 10px;
         }
        .table-heading th,.table-heading td{
            font-size: 9px;
            padding: 0 !important;
        }
        .table-heading p{
            font-size: 9px;
            padding: 0 !important;
            margin: 0 !important;
        }
        .table-authorize{
            font-size: 9px;
            padding: 0 !important;
        }
        .text-center{text-align: center;}
        .text-left{text-align: left;}
        .text-right{text-align: right;}
        .text-justify{text-align: justify;}
        .terms_conditions{
            font-size: 9px;
        }
        .terms_conditions table {
            font-size: 9px;
        }
        .finish-goods th,.finish-goods td{
            font-size: 9px;
            vertical-align: middle;
        }
        .table-bordered {
        border: 1px solid #dee2e6;
        }
        table {
            border-collapse: collapse;
        }
        .table-bordered thead th, .table-bordered thead td {
        border-bottom-width: 2px;
        }
        .table-bordered thead th {
        border-bottom: 2px solid #dee2e6;
        }
        .table-bordered th, .table-bordered td {
        border: 1px solid #dee2e6;
        }
        .print-thread{
            margin-bottom:1%;
        }
        .page-break {
page-break-before: always;
}
  </style>
<body>

  <div id="footer">

  </div>
  <div id="content">
      <div style="float: left; width: 15%;">
          <div style="width: 60px;  height: 60px;">
          <img src="{{ public_path($bookingMaster[0]->hr_unit_logo) }}" alt="{{ $bookingMaster[0]->hr_unit_name }}" width="60" height="60" />
          </div>
      </div>
      <div style="margin-left: 1%; margin-top:1%;  width: 80%; height: 6%;">
          <h3 style="margin:0;text-align:center; font-size: 12px;">{{ $bookingMaster[0]->hr_unit_name??'' }}</h3>
          <h6 style="margin:0;text-align:center; font-size: 10px;">{{ $bookingMaster[0]->hr_unit_address??'' }} </h6>
          <h6 style="margin:0;text-align:center; font-size: 8px;"> Email: support@mbmdhaka.com.com ; Tel :
              {{ $bookingMaster[0]->hr_unit_telephone??'' }}</h6>
      </div>
      <div style=" margin-bottom:1%;">
          {!! $bookingMasterInformation !!}
      </div>

      <div style=" margin-bottom:1%;">
          {!! $reportDetails !!}
      </div>

      <div>
          @if ($bookingMaster[0]->remarks != '')
          <h6>Remarks: {{$bookingMaster[0]->remarks}}</h6>
          @endif
      </div>


      <div class="row fs-10 terms_conditions">
          @if (!empty($bookingTerms))
          <div class="col-sm-12 pl-custom px-3">
              {!! $bookingTerms !!}

          </div>
          @else
          <div class="col-sm-12">
              <table>
                  <tr>
                      <td class="font-style-red" style="font-size: 14px !important;">
                          No terms & conditions added for supplier
                          {{ strtoupper($bookingMaster[0]->sup_name)??'' }}. To add booking terms; browse
                          setup->Supplier.
                      </td>
                  </tr>
              </table>
          </div>
          @endif

      </div>

      <div>
          <h6 style="border-top: 1px solid black; width:18%;  margin-bootton:0px;  font-size: 12px; margin-top:80px;" >Authorized Signature
        <br>
        <span >{{ ucfirst($userName) }}</span>
        </h6>

      </div>

  </div>

</body>
</html>
