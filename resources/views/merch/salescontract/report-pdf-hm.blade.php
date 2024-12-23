<!DOCTYPE html>
<html lang="en">
   <head>
      <meta charset="UTF-8">
      <meta name="viewport" content="width=device-width, initial-scale=1.0">
      <meta http-equiv="X-UA-Compatible" content="ie=edge">
      <title>Sales Contract Report</title>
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

         .border-1p-black{
            border: 1px solid #000 !important;
         }
        
       
  </style>
<body>
  <div id="header">
  <div  style="width: 100px;  height: 100px; padding-left:590px; padding-top:50px;" >
            <img 
               src="{{'assets/hm.png'}}" width="100" height="100" alt="No Image">
         </div>
  </div>
  <div id="footer">
         <hr style="line-height: 1.0px;">
         <h5 style="line-height: 0.8px; font-size: 14px; padding:0px; margin: 20px 0px 15px 0px;">Puls Trading Far East Ltd (Bangladesh Liaison Office) .</h5>
         <p style="line-height: 0.8px; font-size: 12px;">House # NW(K) 8/A, Road # 50, Gulshan - 2, Dhaka - 1212, Bangladesh.</p>
         <p style="line-height: 0.8px; font-size: 12px;">Tel  : Int: +880-2-8826091, +880-2-8829416, +880-2-8810871, +880-2-8817771</p>
         <p style="line-height: 0.8px; font-size: 12px;">Fax : Int: +880-2-8823623, +880-2-8816251</p>
  </div>
  <div id="content">
  <h3 class="text-center" style="padding:0px; margin:0px;"> <u>CONTRACT</u></h3>
  @if(!empty($sales->last_amend) && $sales->last_amend->lock_status == 0)
  <h3 class="text-center" style="padding:0px; margin:0px;"> <u>TEST Print</u></h3>
  @endif
  <table class="table table-borderless" style="line-height: 1.0px;width:100%;">
               <tbody>
                  <tr>
                     <td class="text-left" font-size: 10px;> 
                        <p style="font-size: 12px;">Contract Ref: <b>{{ $sales->lc_contract_no }}</b></p>
                     </td>
                     <td class="text-right">
                        <p style="font-size: 12px;">Date: <b>{{$sales->contract_issue_date !=null ? date('d-M-Y',strtotime($sales->contract_issue_date)):'' }}</b></p>
                     </td>
                  </tr>
               </tbody>
            </table>
           
      
         
            <div class="terms_conditions" id="termone" style="width:100%;text-align:justify; line-height: 1.0 !important;">
               {!! $sales->buyer_terms_conditions_one !!}
            </div>
   
            <table class="table table-bordered finish-goods " style="width:100%;">
               <thead >
                  <tr>
                  <th style="width:5%" class="border-1p-black">SL</th>
                     <th class="border-1p-black" style="width:15%">Order No.</th>
                     <th class="border-1p-black" style="width:25%">Garments Description</th>
                     <th class="border-1p-black" style="width:15%">Qty</th>
                    
                    
                     <th class="border-1p-black" style="width:8%">Unit Price</th>
                    
                     <th class="border-1p-black" style="width:20%">Total value</th>
                     <th class="border-1p-black" style="width:12%">Delivery Date</th>
                  </tr>
               </thead>

              
               
               <tbody>
                  @php
                  $i=1;
                  $total_qty = $total_amount =  0;
                  $last_date = '';
                  @endphp
                  @if (!$sales_order->isEmpty())
                  @foreach ($sales_order as $item)
                  <tr>
                  <td class="border-1p-black">{{ $i++}}</td>
                     <td class="border-1p-black">{{ $item['po_no'] }}</td>
                     <td class="border-1p-black">{{ $item['stl_garment_description'] }}</td>
                   
                     <td class="text-center border-1p-black">{{ number_format($item['total_po_qty'],2,'.',',').' Pcs' }} </td>
                     <td class="text-right border-1p-black">${{ $item['contract_fob'] }}</td>
                     
                     <td class="text-right border-1p-black">${{ number_format($item['contract_value'],2,'.',',') }}</td>
                     <td class="text-center border-1p-black">{{ date('d-M-Y',strtotime($item['order_exfactory_date'])) }}</td>
                  </tr>
                  @endforeach
                  @else
                  <tr>
                     <td colspan="13" class="text-center">No Data Found</td>
                  </tr>
                  @endif
                  <tr>
                     <td colspan="3" class="text-right border-1p-black"><b>Total Garments Qty =</b></td>
                     <td class="text-center border-1p-black"><b>{{ number_format($sales->total_qty,2,'.',',') }} <span>PCS</span></b></td>
                     <td colspan="2" class="text-right border-1p-black"><b>Total Amount = US$ {{ number_format($sales->total_value,2,'.',',') }}</b></td>
                     
                     <td class="text-right border-1p-black"></td>
                  </tr>
               </tbody>
            </table>
            <div class="terms_conditions" style="width:100%;text-align:justify;margin-top:20px;margin-bottom:20px; page-break-before: always;">
               {!! $sales->buyer_terms_conditions_two !!}
            </div>
          
            <div class="terms_conditions" style="width:100%;text-align:justify;margin-top:0;margin-bottom:5px;">
               {!! $sales->buyer_terms_conditions_three !!}
            </div>
            <table class="table table-borderless table-authorize" style="margin-top:5px;width:100%;">
               <tbody>
                  <tr>
                     <td  style=" width:75%; ">
                     <div  style="width: 130px;  height: 65px; border: 1px; solid black !important;" >
           
                     </div>
                       <hr style="border: 1px solid black; width:23%; padding:0px; margin:0px;">
                        For and on behalf of :<br>
                        <b>Puls Trading Far East Ltd,Bangladesh Liaison Office</b>
                     </td>

                     <td  style=" width:25%;">
                     <div  style="width: 130px;  height: 65px; border: 1px; solid black !important;" >
                     <img 
               src="{{ public_path('assets/commercial/images/signature/ceil_zahead.png')}}" width="130" height="65" alt="No Image">
                  </div>
              
                     <hr style="border: 1px solid black; width:70%; padding:0px; margin:0px;">
                        For and on behalf of :<br>
                        <b>{{$sales->mr_unit->hr_unit_name }}</b>
                     </td>
                  </tr>
                 
               </tbody>
            </table>
  </div>
</body>
</html>


