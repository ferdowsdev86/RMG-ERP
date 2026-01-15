<html>
<head>
  <style>
    @page { margin: 100px 50px; }
    #header { position: fixed; left: 0px; top: -100px; right: 0px; height: 100px; text-align: left; }
    #footer { position: fixed; left: 0px; bottom: -60px; right: 0px; height: 60px;  }
    #footer .page:after { content: counter(page, upper-roman); }
    body{
            font-family: Poppins, sans-serif;
          
        }
        td ,tr{
         height: 10px !important;
         font-size: 9px;
         }
         td p{
            padding: 0px;
            margin: 0px;
            font-size:8px;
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
            font-size: 8px;
        }
        .terms_conditions table {
            font-size: 8px;
        }
        .finish-goods th,.finish-goods td{
            font-size: 8px;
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
    @if(!empty($sales->last_amend) && $sales->last_amend->lock_status == 0)
        <h3 class="text-center" style="padding:0px; margin:0px;"> <u>TEST Print</u></h3>
    @endif
   <h1 style="margin-bottom:3px;text-align: center; ">Great Synergy Limited</h1>
    {{-- <h4 style="text-align: center;margin-top:1px;"><u>6501 LEGACY DRIVE,PLANO, TX, U.S.A. 75024-3698</u></h4> --}}
  </div>
  <div id="footer">
    <p style="font-size:12px; text-align: center; border-top: 1px solid black;"><b>FLAT/RM – D, 8/F, MORRISON PLAZA, <br> 9 MORRISON HILL ROAD, WANCHAI, HONG KONG</b>
  </div>
  <div id="content">
    <h6 style="text-align: center; margin-top:3px; margin-bottom:3px;"><u>Sales & Purchase Contract</u></h6>
      <table class="table table-borderless " style="line-height: 1.0px;width:100%;  margin-top:0px; margin-bottom:0px; padding-bottom:0px; padding-top:0px; ">
               <tbody>
                  <tr>
                     <td class="text-left" style="height: 9px !important;"> 
                        <p style="font-size: 8px;"><b>Contract No #</b></p>
                     </td>
                     <td class="text-left" style="height: 9px !important;">
                     <p style="font-size: 8px;"><b >{{ $sales->lc_contract_no }}</b></p>
                     </td>
                     <td class="text-left" style="height: 9px !important;"> 
                        <p style="font-size: 8px;">Date:</p>
                     </td>
                     <td class="text-right" style="height: 9px !important;">
                        <p style="font-size: 8px;"><b>{{$sales->contract_issue_date !=null ? date('d-M-Y',strtotime($sales->contract_issue_date)):'' }}</b>
                     </td>
                  </tr>


                  @if ($sales->amndment_no!=0)

                   <tr>
                     <td class="text-left" style="height: 9px !important;"> 
                        <p style="font-size: 8px;"><b>Amendment #</b></p>
                     </td>
                     <td class="text-left" style="height: 9px !important;">
                     <p style="font-size: 8px;"><b>{{$sales->amndment_no}}</b></p>
                     </td>
                     <td class="text-left" style="height: 9px !important;"> 
                        <p style="font-size: 8px;">Date:</p>
                     </td>
                     <td class="text-right" style="height: 9px !important;">
                        <p style="font-size:8px;"><b>{{$sales->amndment_date !=null ? date('d-M-Y',strtotime($sales->amndment_date)):'' }}</b>
                     </td>
                  </tr>
                     
                  @endif

               
                  <tr>
                     <td class="text-left" style="height: 9px !important;"> 
                        <p style="font-size: 8px;"><b>BUYER:</b></p>
                     </td>
                     <td class="text-left" style="height: 9px !important;">
                     <p style="font-size: 8px;"><b>GREAT SYNERGY LIMITED.</b></p>
                     </td>
                     <td class="text-left" style="height: 9px !important;"> 
                       
                     </td>
                     <td class="text-right" style="height: 9px !important;">
                       
                     </td>
                  </tr>

                  <tr>
                     <td class="text-left" style="height: 9px !important;"> 
                        <p style="font-size: 8px;"></p>
                     </td>
                     <td class="text-left" style="height: 9px !important;">
                     <p style="font-size:8px;"><b>FLAT/RM-D, 8/F, MORRISON PLAZA, 9 MORRISON HILL ROAD, WANCHAI, HONG KONG.</b> <br>
                     </p>
                     </td>
                     <td class="text-left" style="height: 9px !important;"> 
                       
                     </td>
                     <td class="text-right" style="height: 9px !important;">
                       
                     </td>
                  </tr>


                  <tr>
                     <td class="text-left" style="height: 9px !important;"> 
                        <p style="font-size:8px;"><b>SELLER:</b></p>
                     </td>
                     <td class="text-left" style="height: 9px !important;">
                     <p style="font-size:8px;"><b>CUTTING EDGE INDUSTRIES LTD.</b></p>
                     </td>
                     <td class="text-left" style="height: 9px !important;"> 
                       
                     </td>
                     <td class="text-right" style="height: 9px !important;">
                      
                     </td>
                  </tr>

                  <tr>
                     <td class="text-left" style="height: 9px !important;"> 
                        <p style="font-size:8px;"><b></b></p>
                     </td>
                     <td class="text-left" style="height: 9px !important;">
                     <p style="font-size:8px;"><b>1612, DAKHIN SALNA, SALNA BAZZAR, GAZIPUR SADAR, GAZIPUR, BANGLADESH</b>
                      </p>
                     </td>
                     <td class="text-left" style="height: 9px !important;"> 
                        
                     </td>
                     <td class="text-right" style="height: 9px !important;">
                       
                     </td>
                  </tr>

               </tbody>
            </table>

         <div class="terms_conditions" style="width:100%;text-align:justify;margin-top:0px;margin-bottom:0px;padding-top:0px;padding-bottom:0px;">
            {!! $sales->buyer_terms_conditions_one !!}
        </div>

        <u style="font-weight: bold; font-size:9px;margin-top:2px !important; margin-bottom:2px !important;">Details of Finished Goods</u>
        <table class="table table-bordered finish-goods" style="width:100%; margin-top:2px !important;">
            <thead>
                <tr>
                    <th style="font-size:8px; text-align: center;  width:10%; border:1px solid black;">Sub#</th>
                    <th style="font-size:8px; text-align: center;  width:10%; border:1px solid black;">PPK#</th>
                    <th style="font-size:8px; text-align: center;  width:15%; border:1px solid black;">STYLE & DESCRIPTION</th>
                    <th colspan="2" style="font-size:8px; text-align: center;  width:5%; border:1px solid black;">QTY IN PCS</th>
                    <th style="font-size:8px; text-align: center;  width:10%; border:1px solid black;">PRICE USD /PCS</th>
                    <th style="font-size:8px; text-align: center;  width:10%; border:1px solid black;">TOTAL AMOUNT IN US$</th>
                    <th style="font-size:8px; text-align: center;  width:10%; border:1px solid black;">MODE OF SHIPMENT</th>
                    <th style="font-size:8px; text-align: center;  width:10%; border:1px solid black;">DELIVERY DATE</th>
                </tr>
            </thead>
            <tbody>
                @php
                    $total_qty = $total_amount =  0;
                    $last_date = '';
                     $total_amount = number_format((float)$sales->total_value, 2, '.', '');
                     $total_amount_convert = convert_number_to_words((float)$total_amount,'USD');
                     $total_amount_upper = strtoupper($total_amount_convert);
                     
                @endphp
                @if (!$sales_order->isEmpty())
                
                    @foreach ($sales_order as $item)
                    <tr>
                        <td style="font-size:8px; text-align: center; border:1px solid black;">{{ $item['order_no']}}</td>
                        <td style="font-size:8px; text-align: center; border:1px solid black;">{{$item['stl_no']}}</td>
                        <td style="font-size:8px; text-align: center; border:1px solid black;">{{ $item['stl_garment_description'] }}</td>
                        <td style="font-size:8px; text-align: center; border:1px solid black; width:10%;">{{ $item['total_po_qty'] }}</td>
                        <td style="font-size:8px; text-align: center; border:1px solid black; width:3%;">PCS</td>
                        <td style="font-size:8px; text-align: center; border:1px solid black;">${{number_format($item['contract_fob'],2,'.',',')}}</td>
                        <td style="font-size:8px; text-align: center; border:1px solid black;">${{number_format($item['contract_value'],2,'.',',') }}</td>
                        <td style="font-size:8px; text-align: center; border:1px solid black;">Sea/Air</td>
                        <td style="font-size:8px; text-align: center; border:1px solid black;">{{isset($item['po_ex_fty'])?date('d-M-y',strtotime($item['po_ex_fty'])):'-'}}</td>
                      
                    </tr>
                    @endforeach
                @else
                <tr><td colspan="9" style="font-size:8px; text-align: center; border:1px solid black;">No Data Found</td></tr>
                @endif
                
                <tr>
                    <td colspan="3" style="font-size:8px; text-align: center; border:1px solid black;"><b>Total :</b></td>
                    <td style="font-size:8px; text-align: center; border:1px solid black;"><b>{{ number_format($sales->total_qty,2,'.',',') }}</b></td>
                    <td style="font-size:8px; text-align: center; border:1px solid black;"> <b>PCS</b></td>
                    <td style="font-size:8px; text-align: center; border:1px solid black;"></td>
                    <td style="font-size:8px; text-align: center; border:1px solid black;"><b>${{ number_format($sales->total_value,2,'.',',') }}</b></td>
                    <td style="font-size:8px; text-align: center; border:1px solid black;"><b></b></td>
                    <td style="center; border:1px solid black;"></td>
                </tr>
            </tbody>
        </table>
          <table class="table table-borderless table-authorize" style="width:100%;">
                   <tbody>
                      <tr>
                         <th style=" text-align:left;width:5%; font-size:8px;">
                       TOTAL : 
                         </th>
                         <th style=" text-align:left;width:94%;font-size:8px;">(U.S. {{$total_amount_upper}} ONLY) 
                         </th>
                      </tr>
                     
                   </tbody>
         </table>


            <div class="terms_conditions" style="width:100%;text-align:justify;margin-top:5px;margin-bottom:5px;">
            {!! $sales->buyer_terms_conditions_two !!}
             <span style="font-size:8px; margin-top:0px !important; margin-bottom:0px !important;">(Quantity, Price & Delivery date may be changed at both Buyer & Seller's concurrence)</span>
        </div>

     <u style="font-weight: bold; font-size:9px; margin-top:0px !important; margin-bottom:0px !important;">Terms & Conditions of this Contract are specified here under</u>
        <div class="terms_conditions" style="width:100%;text-align:justify;margin-top:0;margin-bottom:5px;">
            {!! $sales->buyer_terms_conditions_three !!}
        </div>
        
        <table class="table table-borderless table-authorize" style="margin-top:30px;width:100%;">
               <tbody>
                  <tr>
                     <td  style="width:80%">
                     For and on behalf of :<br>
                     <b>CUTTING EDGE INDUSTRIES LTD.</b>
                     </td>
                
                     <td  style="width:20%";>
                     For and on behalf of :<br>
                     <b>Great Synergy Limited</b>
                     </td>
                  </tr>
                 
               </tbody>
            </table>
            <table class="table table-borderless table-authorize" style="margin-top:20px;width:100%;">
               <tbody>
                  <tr>
                     <td style="width:80%">
                        <div  style="width: 100px;  height: 50px; " >
                            <img src="{{ public_path('assets/commercial/images/signature/zahead_original.png')}}" width="100" height="50" alt="No Image">
                        </div>
              
                        <div ><b style="border-top: 1px solid black; ">Authorized Signature</b> </div>
                    </td>

                    <td style="width:20%   text-align: center; ">
                        <div  style="width: 120px;  height: 80px; " >
                     <img src="{{ public_path('assets/commercial/images/signature/jcp_comm_sc.png')}}" width="120" height="80" alt="No Image">
                        </div>

                        <div ><b style="border-top: 1px solid black; ">Authorized Signature</b> </div>
                    </td>
                  </tr>
                 
               </tbody>
            </table>
  </div>
</body>
</html>