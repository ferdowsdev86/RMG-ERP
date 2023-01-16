<!DOCTYPE html>
<html lang="en">
   <head>
      <meta charset="UTF-8">
      <meta name="viewport" content="width=device-width, initial-scale=1.0">
      <meta http-equiv="X-UA-Compatible" content="ie=edge">
      <title>Sales Contract Amend Report</title>
  <style>
    @page { margin: 120px 40px; }
    #header { position: fixed; left: 0px; top: -150px; right: 0px; height: 120px;  text-align: center; }
    #footer { position: fixed; left: 0px; bottom: -150px; right: 0px; height: 120px;  }
    #footer .page:after { content: counter(page, upper-roman); }
    body{
         font-family: Poppins, sans-serif;
         }
         td p{
            padding: 0px ;
            margin: 0px ;
            font-size: 10px ;
         }
         .table-heading th,.table-heading td{
         font-size: 10px;
         padding: 0 !important;
         }
         .table-heading p{
         font-size: 10px;
         padding: 0 !important;
         margin: 0 !important;
         }
         .table-authorize{
         font-size: 10px;
         padding: 0 !important;
         }
         .text-center{text-align: center;}
         .text-left{text-align: left;}
         .text-right{text-align: right;}
         .text-justify{text-align: justify;}
         .terms_conditions{
         font-size: 10px;
         }
         .terms_conditions table {
         font-size: 10px;
         }
         .finish-goods th,.finish-goods td{
         font-size: 10px;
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
         .table-bordered td {
         padding: 3px 10px;
         }
         .terms_conditions table td{
         vertical-align: top;
         padding: 3px 10px;
         }
        
       
  </style>
<body>
   <div id="header">
      <div  style="width: 100px;  height: 100px; padding-left:590px; padding-top:50px;" >
         <img  src="{{'assets/hm.png'}}" width="100" height="100" alt="No Image">
      </div>
   </div>
   <div id="content">
      <h3 class="text-center" style="padding:0px; margin:0px;"> <u>CONTRACT AMENDMENT</u>  </h3>
      <h4 class="text-center" style="padding:0px; margin:0px;"> <u>Please read amendment of irrevocable contract as follows :</u>  </h4>
      <table class="table table-borderless " style="width:100%;">
         <tbody>
            <tr>
               <td class="text-left" font-size: 10px;> 
                  <p style="font-size: 12px;">Contract No &nbsp; &nbsp; &nbsp; : <b>{{ $sales->lc_contract_no }}</b></p>
               </td>
               <td class="text-right">
                  <p style="font-size: 12px;">Date : <b>{{$sales->contract_issue_date !=null ? date('d-M-Y',strtotime($sales->contract_issue_date)):'' }}</b></p>
               </td>
            </tr>
            <tr>
               <td class="text-left" font-size: 10px;> 
                  <p style="font-size: 12px;">Amendment No : <b>{{ $sales->last_amend_no }}</b></p>
               </td>
               <td class="text-right">
                  <p style="font-size: 12px;">Date : <b>{{$sales->last_amend_date !=null ? date('d-M-Y',strtotime($sales->last_amend_date)):'---------------' }}</b></p>
               </td>
            </tr>
         </tbody>
      </table>

      <table class="table table-bordered finish-goods" style="width:100%;">
         <thead>
            <tr>
               <th style="width:15% !important; text-align: center;">DETAILS</th>
               <th style="width:50% !important; text-align: center;">AMEND TO</th>
               <th style="width:15% !important; text-align: center;">INSTEAD OF</th>
            </tr>
         </thead>
         <tbody>
            <tr>
               <td class="vertical-align-center">Order No.</td>
               <td>{{ $details['order_no'] }}</td>
               <td></td>
            </tr>
            <tr>
               <td class="vertical-align-center">Dept No.</td>
               <td>{{ $details['depts_no'] }}</td>
               <td></td>
            </tr>
            <tr>
               <td class="vertical-align-center">Description</td>
               <td>
                  @foreach($details['description'] as $key => $des)
                     {{$key.'('.$des.')' }} <br>
                  @endforeach
               </td>
               <td></td>
            </tr>
            <tr>
               <td class="vertical-align-center">Quantity</td>
               <td>
                  @foreach($sales_order as $saleOrd)
                     <p style="margin:0;padding:0; width:100%">
                        @php
                           $ordNo = explode('-', $saleOrd['po_no']);
                        @endphp
                        <span style="text-align: left; width: 20%; white-space: wrap;">{{ $ordNo[0] }}
                        </span>
                        <span style ="text-align: right;width: 15%; white-space: wrap;">=
                        </span>
                        <span style="text-align: right;width: 30%;  white-space: wrap;">
                           <font style="" > {{ bn_money($saleOrd['total_po_qty']) }} Pieces</font>
                        </span>
                        <span style ="text-align: right;width: 15%; white-space: wrap;">=
                        </span>
                        <span style="text-align: right;width: 20%; white-space: wrap;">
                           US$ {{   number_format($saleOrd['contract_fob'], 2, '.', '') }}
                        </span>
                     </p>
                     
                  @endforeach
                  <p style="border-top:1px solid #999; width:50%; margin:5px 0"></p>
                  <p style=""> 
                     <span style="text-align: left; width: 20%; white-space: wrap;">   Total &nbsp; &nbsp;
                     </span>
                     <span style ="text-align: right;width: 15%; white-space: wrap;">=
                     </span>
                     <span style="text-align: right;width: 30%;  white-space: wrap;">
                        <span class="text-right">{{ bn_money($sales->total_qty) }}</span> Pieces
                     </span>
                  </p>
               </td>  
               <td>
                  @foreach($removed_po as $remvPo)
                  <p style="margin:0;padding:0; width:100%">
                     <span style="text-align: left; width: 20%; white-space: wrap;">{{ $remvPo }}
                  </p>
                  @endforeach
               </td>
            </tr>
            <tr>
               <td class="vertical-align-center">Total Quantity</td>
               <td>{{ bn_money($sales->total_qty) }} Pieces</td>
               <td>{{ bn_money($secondLastAmend_contract_qty??0) }} Pieces</td>
            </tr>
            <tr>
               <td class="vertical-align-center">Unit Price</td>
               <td>
                  @php
                     $total = count($details['unit_price']) - 1;
                  @endphp
                  @foreach($details['unit_price'] as $ukey => $price)
                     US$ {{ $price }}@if($total != $ukey), @endif
                  @endforeach
               </td>
               <td></td>
            </tr>
            <tr>
               <td class="vertical-align-center">Value</td>
               <td>
                  @php
                     $totalCvalue = count($details['value']) - 1;
                  @endphp
                  @foreach($details['value'] as $key => $value)
                     US$ {{ bn_money($value) }} @if($totalCvalue != $key) + @endif
                  @endforeach
               </td>
               <td></td>
            </tr>
            <tr>
               <td class="vertical-align-center">Total Value</td>
               <td>
                  US$ {{ bn_money(number_format((float)$sales->total_value,2,'.',',')) }}
               </td>
               <td>
                  US$ {{ bn_money(number_format((float)$secondLastAmend_contract_value,2,'.',',')) }}
               </td>
            </tr>
            <tr>
               <td class="vertical-align-center">Time of Delivery</td>
               <td>
                  {{ $sales->shipment_date != null?date('d-M-Y', strtotime($sales->shipment_date)):'' }}
               </td>
               <td></td>
            </tr>
            <tr>
               <td class="vertical-align-center">Expiry of Delivery</td>
               <td>
                  {{ $sales->last_order_delivery_date != null?date('d-M-Y', strtotime($sales->last_order_delivery_date)):'' }}
               </td>
               <td></td>
            </tr>
            <tr>
               <td class="vertical-align-center">Mode of Shipment</td>
               <td>FCA Chittagong by Sea or FCA/CFR (CPT) Dhaka by Air.</td>
               <td></td>
            </tr>
         </tbody>
      </table>
      <p style="font-size:15px; margin:10px 20px;">
         All other terms and conditions of the contract # {{ $sales->lc_contract_no }} dated {{ date('d-M-Y', strtotime($sales->contract_issue_date)) }} shall remain unchanged.
      </p>
      <br>
      <table class="table table-borderless table-authorize" style="margin-top:5px;width:100%;">
         <tbody>
            <tr>
               <td  style=" width:75%; ">
               <div  style="width: 130px;  height: 65px; border: 1px; solid black !important;" >
                  <img src="{{ public_path('assets/commercial/images/signature/HnMSigntature.png')}}" width="130" height="65" alt="No Image">
               </div>
                 <hr style="border: 1px dotted; black; width:23%; padding:0px; margin:0px;">
                  For and on behalf of :<br>
                  <b>Puls Trading Far East Ltd,Bangladesh Liaison Office</b>
               </td>

               <td  style=" width:25%;">
               <div  style="width: 130px;  height: 65px; border: 1px; solid black !important;" >
                  <img src="{{ public_path('assets/commercial/images/signature/ceil_zahead.png')}}" width="130" height="65" alt="No Image">
               </div>
        
               <hr style="border: 1px dotted; black; width:70%; padding:0px; margin:0px;">
                  For and on behalf of :<br>
                  <b>{{$sales->mr_unit->hr_unit_name }}</b>
               </td>
            </tr>
           
         </tbody>
      </table>

   </div>
   <div id="footer">
      <hr style="line-height: 1.0px;">
      <h5 style="line-height: 0.8px; font-size: 14px; padding:0px; margin: 20px 0px 15px 0px;">Puls Trading Far East Ltd (Bangladesh Liaison Office) .</h5>
      <p style="line-height: 0.8px; font-size: 12px;">House # NW(K) 8/A, Road # 50, Gulshan - 2, Dhaka - 1212, Bangladesh.</p>
      <p style="line-height: 0.8px; font-size: 12px;">Tel  : Int: +880-2-8826091, +880-2-8829416, +880-2-8810871, +880-2-8817771</p>
      <p style="line-height: 0.8px; font-size: 12px;">Fax : Int: +880-2-8823623, +880-2-8816251</p>
   </div>
   
</body>
</html>


