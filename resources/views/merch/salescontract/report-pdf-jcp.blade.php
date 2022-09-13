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
        td,tr{
         height: 20px !important;
         font-size: 11px;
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
    <h2 style="margin-bottom:3px;">JC PENNEY PURCHASING CORPORATION&nbsp;&nbsp;<span style="font-size: 15px;" ><u>6501 LEGACY DRIVE,</u></span></h2>
    <h4 style="text-align: center;margin-top:1px;"><u>PLANO, TX, U.S.A. 75024-3698</u></h4>
  </div>
  <div id="footer">
   
  </div>
  <div id="content">
    <h4 style="text-align: center; margin-top:3px; margin-bottom:3px;"><u>Sales & Purchase Contract</u></h4>
      <table class="table table-borderless " style="line-height: 1.0px;width:100%;  margin-top:1px;">
               <tbody>
                  <tr>
                     <td class="text-left"> 
                        <p style="font-size: 10px;"><b>Contract No #</b></p>
                     </td>
                     <td class="text-left">
                     <p style="font-size: 10px;"><b >{{ $sales->lc_contract_no }}</b></p>
                     </td>
                     <td class="text-left"> 
                        <p style="font-size: 10px;">Date:</p>
                     </td>
                     <td class="text-right">
                        <p style="font-size: 10px;"><b>{{$sales->contract_issue_date !=null ? date('d-M-Y',strtotime($sales->contract_issue_date)):'' }}</b>
                     </td>
                  </tr>

                  <tr>
                     <td class="text-left"> 
                        <p style="font-size: 10px;"><b>Amendment #</b></p>
                     </td>
                     <td class="text-left">
                     <p style="font-size: 10px;"><b>10</b></p>
                     </td>
                     <td class="text-left"> 
                        <p style="font-size: 10px;">Date:</p>
                     </td>
                     <td class="text-right">
                        <p style="font-size: 10px;"><b>{{$sales->contract_issue_date !=null ? date('d-M-Y',strtotime($sales->contract_issue_date)):'' }}</b>
                     </td>
                  </tr>


                  <tr>
                     <td class="text-left"> 
                        <p style="font-size: 10px;"><b>BUYER:</b></p>
                     </td>
                     <td class="text-left">
                     <p style="font-size: 10px;"><b>JC PENNEY PURCHASING CORPORATION</b></p>
                     </td>
                     <td class="text-left"> 
                        <p style="font-size: 10px;">Date:</p>
                     </td>
                     <td class="text-right">
                        <p style="font-size: 10px;"><b>{{$sales->contract_issue_date !=null ? date('d-M-Y',strtotime($sales->contract_issue_date)):'' }}</b>
                     </td>
                  </tr>

                  <tr>
                     <td class="text-left"> 
                        <p style="font-size: 10px;"></p>
                     </td>
                     <td class="text-left">
                     <p style="font-size: 10px;"><b>6501 LEGACY DRIVE, PLANO, TX,  U.S.A. 75024-3698.</b></p>
                     </td>
                     <td class="text-left"> 
                        <p style="font-size: 10px;">Date:</p>
                     </td>
                     <td class="text-right">
                        <p style="font-size: 10px;"><b>{{$sales->contract_issue_date !=null ? date('d-M-Y',strtotime($sales->contract_issue_date)):'' }}</b>
                     </td>
                  </tr>

                  <tr>
                     <td class="text-left"> 
                        <p style="font-size: 10px;"><b>SELLER:</b></p>
                     </td>
                     <td class="text-left">
                     <p style="font-size: 10px;"><b>Great Synergy Limited</b></p>
                     </td>
                     <td class="text-left"> 
                        <p style="font-size: 10px;">Date:</p>
                     </td>
                     <td class="text-right">
                        <p style="font-size: 10px;"><b>{{$sales->contract_issue_date !=null ? date('d-M-Y',strtotime($sales->contract_issue_date)):'' }}</b>
                     </td>
                  </tr>

                  <tr>
                     <td class="text-left"> 
                        <p style="font-size: 10px;"><b></b></p>
                     </td>
                     <td class="text-left">
                     <p style="font-size: 10px;"><b>Unit D, 8/F, Morrison Plaza, 9 Morrison Hill Road,Wanchai, Hong Kong</b></p>
                     </td>
                     <td class="text-left"> 
                        <p style="font-size: 10px;">Date:</p>
                     </td>
                     <td class="text-right">
                        <p style="font-size: 10px;"><b>{{$sales->contract_issue_date !=null ? date('d-M-Y',strtotime($sales->contract_issue_date)):'' }}</b>
                     </td>
                  </tr>

               </tbody>
            </table>

        <div class="terms_conditions" style="width:100%;text-align:justify;margin-top:5px;margin-bottom:5px;padding:5px;">
            {!! $sales->buyer_terms_conditions_one !!}
        </div>
        <h6 style="text-align: center; margin-bottom:3px;">DETAILS OF FINISHED GOODS</h6>
        <table class="table table-bordered finish-goods" style="width:100%;">
            <thead>
                <tr>
                    <th style="font-size:8px; text-align: center;  width:10%; border:1px solid black;">Sub#</th>
                    <th style="font-size:8px; text-align: center;  width:10%; border:1px solid black;">PPK#</th>
                    <th style="font-size:8px; text-align: center;  width:10%; border:1px solid black;">STYLE & DESCRIPTION</th>
                    <th style="font-size:8px; text-align: center;  width:10%; border:1px solid black;">QTY IN PCS</th>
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
                @endphp
                @if (!$sales_order->isEmpty())
                    @foreach ($sales_order as $item)
                    <tr>
                        <td style="font-size:8px; text-align: center; border:1px solid black;"></td>
                        <td style="font-size:8px; text-align: center; border:1px solid black;"></td>
                        <td style="font-size:8px; text-align: center; border:1px solid black;"></td>
                        <td style="font-size:8px; text-align: center; border:1px solid black;"></td>
                        <td style="font-size:8px; text-align: center; border:1px solid black;"></td>
                        <td style="font-size:8px; text-align: center; border:1px solid black;"></td>
                        <td style="font-size:8px; text-align: center; border:1px solid black;"></td>
                        <td style="font-size:8px; text-align: center; border:1px solid black;"></td>
                      
                    </tr>
                    @endforeach
                @else
                <tr><td colspan="8" style="font-size:8px; text-align: center; border:1px solid black;">No Data Found</td></tr>
                @endif
                
                <tr>
                    <td colspan="3" style="font-size:8px; text-align: center; border:1px solid black;"><b>Total Quantity in PCS</b></td>
                    <td style="font-size:8px; text-align: center; border:1px solid black;"><b>{{ number_format($sales->total_qty,2,'.',',') }}</b></td>
                    <td colspan="2" style="font-size:8px; text-align: center; border:1px solid black;"><b>Total Amount in US$</b></td>
                    <td style="font-size:8px; text-align: center; border:1px solid black;"><b>{{ number_format($sales->total_value,2,'.',',') }}</b></td>
                    <td style="center; border:1px solid black;"></td>
                </tr>
            </tbody>
        </table>

        <div class="terms_conditions" style="text-align:justify;margin-top:5px;margin-bottom:20px; padding:5px; border:1px solid black;">
            
            <table class="table table-borderless table-authorize" style="width:100%;">
                   <tbody>
                      <tr>
                         <th style=" text-align:left;width:30%;font-size:10px;">
                       TOTAL 
                         </th>
                         <th style=" text-align:left;width:70%;font-size:10px;">
                      {{convert_number_to_words((float)$total_amount,'USD') }} Only 
                         </th>
                      </tr>
                     
                   </tbody>
                </table>
            
            {!! $sales->buyer_terms_conditions_two!!}
            </div>



  </div>
</body>
</html>