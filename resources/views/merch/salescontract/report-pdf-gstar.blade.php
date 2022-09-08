<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Sales Contract Report</title>

    <style>
    @page { margin: 60px 40px; border:1px solid black;}
    #header { position: fixed; left: 0px; top: -60px; right: 0px; height: 60px;  text-align: center;  padding-top:2px; }
    #footer { position: fixed; left: 0px; bottom: -60px; right: 0px; height: 60px;}
    #footer .page:after { content: counter(page, upper-roman); }

    body{
            font-family: Poppins, sans-serif;
        }
        td ,tr{
         height: 20px !important;
         font-size: 11px;
         }
         td p{
            padding: 0px;
            margin: 0px;
            font-size: 10px;
         }
        .table-heading th,.table-heading td{
            font-size: 11px;
            padding: 0 !important;
        }
        .table-heading p{
            font-size: 11px;
            padding: 0 !important;
            margin: 0 !important;
        }
        .table-authorize{
            font-size: 11px;
            padding: 0 !important;
        }
        .text-center{text-align: center;}
        .text-left{text-align: left;}
        .text-right{text-align: right;}
        .text-justify{text-align: justify;}
        .terms_conditions{
            font-size: 11px;
        }
        .terms_conditions table {
            font-size: 11px;
        }
        .finish-goods th,.finish-goods td{
            font-size: 11px;
            vertical-align: middle;
        }
        .table-bordered {
        border: 1px solid #dee2e6;
        }
        table {
         height: auto !important;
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
  </style>
<body>
  <div id="header">
  <div >
  <div style="float: left; width: 15%; height: 90%; ">
  <div  style="width: 60px;  height: 60px;" >
            <img 
               src="{{'assets/gstar.png'}}" width="60" height="60" alt="No Image">
         </div>
</div>
  <div style="margin-left: 15%; margin-top: 3%; width: 65%; height: 30%; ">
<span style="margin-top: 15%; font-weight: bold; ">G-Star Raw CV</span>   
</div>
  
</div>
 
  </div>
  <div id="footer">
   
  </div>
  <div id="content">
  <h6 style="text-align: center; margin-top:5px; ">Joan Muyskenweg 39, 1114 AN Amsterdam, Netherlands</h6>
  <table class="table " style="line-height: 1.0px; width:100%;">
               <tbody >
                  <tr>
                     <td class="text-left" style="font-size:12px; " >
                        Contract No: {{ $sales->lc_contract_no }}
                     </td>
                     <td style="font-size:12px; text-align: right;">
                        Date: {{ date('d-m-Y',strtotime($sales->contract_issue_date)) }}
                     </td>
                  </tr>
               </tbody>
  </table>
  <h5 style="text-align: center;  margin-bottom: 1px; ">SALES CONTRACT</h5>
  <h6 style="text-align: center; margin-top:0px; padding:0px;  ">THIS IRREVOCABLE CONTRACT HAS BEEN MADE UNDER THE FOLLOWING TERMS & CONDITIONS</h6>
  
  <table class="table " style="width:100%;">
               <tbody >
                  <tr>
                  <td width="50%" style="padding-top:0 !important; font-size:9px; vertical-align: baseline;">
                       <p><b><u>BENEFICIARY</u></b></p>
                       <p><b>{{ $sales->mr_unit->hr_unit_name }}</b></p>
                       <p>{{ $sales->mr_unit->hr_unit_address }}</p>
                        <p>{{ $sales->mr_unit->hr_unit_telephone }}</p>
                    </td>
                     <td style="font-size:9px; text-align: right; vertical-align: baseline;">
                     <div class="terms_conditions" style="width:100%;text-align:justify;">
                        {!! $sales->buyer_terms_conditions_one !!}
                     </div>
                     </td>
                  </tr>
               </tbody>
  </table>

  <table class="table table-bordered finish-goods" style="width:100%;">
            <thead>
                <tr>
                    <th>Product Code No.</th>
                    <th>Full Garments Description</th>
                    <th>FAB. Miller</th>
                    <th>FAB. Art.</th>
                    <th>Quantity in pcs</th>
                    <th>Destination</th>
                    <th>Ex-Factory Date</th>
                    <th>FOB Price (US$)</th>
                    <th>FOR RFID TAG</th>
                    <th>FOB With RFID Price (US$)</th>
                    <th>Total Amount in (US$)</th>
                </tr>
            </thead>
            <tbody>
                @php
                    $total_qty = $total_amount =  0;
                    $last_date = '';
                @endphp
                @if (!$sales_order->isEmpty())
                    @foreach ($sales_order as $item)
                    <tr>
                        <td>{{ $item->stl_no }}</td>
                        <td>{{ $item->stl_description }}</td>
                        <td></td>
                        <td></td>
                        <td class="text-right">{{ number_format($item->order_qty,2,'.',',') }}</td>
                        <td></td>
                        <td class="text-center">{{ date('d-m-Y',strtotime($item->order_delivery_date)) }}</td>
                        <td class="text-right">${{ $item->contract_fob }}</td>
                        <td class="text-right"></td>
                        <td class="text-right"></td>
                        <td class="text-right">${{ number_format($item->contract_value,2,'.',',') }}</td>
                    </tr>
                    @endforeach
                @else
                <tr><td colspan="13" class="text-center">No Data Found</td></tr>
                @endif
                
                <tr>
                    <td colspan="4" class="text-right"><b>Total Quantity in PCS</b></td>
                    <td class="text-right"><b>{{ number_format($sales->total_qty,2,'.',',') }}</b></td>
                    <td colspan="5" class="text-right"><b>Total Amount in US$</b></td>
                    <td class="text-right"><b>{{ number_format($sales->total_value,2,'.',',') }}</b></td>
                </tr>
            </tbody>
        </table>

        <div class="terms_conditions" style="width:100%;text-align:justify;margin-top:0;margin-bottom:5px;">
            {!! $sales->buyer_terms_conditions_two!!}
        </div>

        <table class="table table-borderless table-authorize" style="margin-top:60px;width:100%;">
               <tbody>
                  <tr>
                     <td  style="width:80%">
                     <b >For and on behalf of</b>
                     </td>
                
                     <td  style="width:20%";>
                     <b >For and on behalf of</b>
                     </td>
                  </tr>
                 
               </tbody>
            </table>
            <table class="table table-borderless table-authorize" style="margin-top:20px;width:100%;">
               <tbody>
                  <tr>
                     <td style="width:70%">
       
               <div  >
                  <b>G-Star Raw CV</b> </div>
                  </td>

               <td style="width:30%   text-align: right; ">
               <div  style="text-align: right;" ><b >{{ $sales->mr_unit->hr_unit_name }}</b> </div>
               </td>
                  </tr>
                 
               </tbody>
            </table>
  </div>


</body>
</html>
