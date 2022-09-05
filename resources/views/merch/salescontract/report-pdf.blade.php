<!DOCTYPE html>
<html lang="en">
   <head>
      <meta charset="UTF-8">
      <meta name="viewport" content="width=device-width, initial-scale=1.0">
      <meta http-equiv="X-UA-Compatible" content="ie=edge">
      <title>Sales Contract Report</title>
      <style>
         body{
         font-family: Poppins, sans-serif;
         }
         .table-heading th,.table-heading td{
         font-size: 12px;
         padding: 0 !important;
         }
         .table-heading p{
         font-size: 12px;
         padding: 0 !important;
         margin: 0 !important;
         }
         .table-authorize{
         font-size: 12px;
         padding: 0 !important;
         }
         .text-center{text-align: center;}
         .text-left{text-align: left;}
         .text-right{text-align: right;}
         .text-justify{text-align: justify;}
         .terms_conditions{
         font-size: 12px;
         }
         .terms_conditions table {
         font-size: 12px;
         }
         .finish-goods th,.finish-goods td{
         font-size: 10px;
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
         .table-bordered td {
         padding: 3px 10px;
         }
         .terms_conditions table td{
         vertical-align: top;
         padding: 3px 10px;
         }
         /** Define the margins of your page **/
         @page {
         margin: 100px 25px;
         }
         header {
         position: fixed;
         top: -60px;
         left: 0px;
         right: 0px;
         height: 100px;
         font-size: 10px !important;
        
         /** Extra personal styles **/
         line-height: 35px;
         /* margin-bottom:300px; */
         }
         footer {
         position: fixed; 
         bottom: -50px; 
         left: 20px; 
         right: 10px;
         height: 100px; 
         font-size: 20px !important;
         /** Extra personal styles **/
         line-height: 0.8px;
         }
      </style>
   </head>
   <body>
      <!-- Define header and footer blocks before your content -->
      <header>
         <div  style="width: 100px;  height: 100px;  padding-left: 600px; ">
            <img 
               src="{{'assets/hm.png'}}"
               width="100" height="100"
               alt="No Image">
         </div>
      </header>
      <footer>
         <hr style="line-height: 1.0px;">
         <h5 style="line-height: 0.8px; font-size: 16px; padding:0px; margin: 20px 0px 15px 0px;">Puls Trading Far East Ltd (Bangladesh Liaison Office) .</h5>
         <p style="line-height: 0.8px; font-size: 14px;">House # NW(K) 8/A, Road # 50, Gulshan - 2, Dhaka - 1212, Bangladesh.</p>
         <p style="line-height: 0.8px; font-size: 14px;">Tel  : Int: +880-2-8826091, +880-2-8829416, +880-2-8810871, +880-2-8817771</p>
         <p style="line-height: 0.8px; font-size: 14px;">Fax : Int: +880-2-8823623, +880-2-8816251</p>
      </footer>
      <!-- Wrap the content of your PDF inside a main tag -->
      <main>
         <div style="width:100%;">
            <table class="table table-borderless mb-3" style="width:100%;">
               <tbody>
                  <tr>
                     <td class="text-center">
                        <h4 class="font-weight-bolder">SALES CONTRACT</h4>
                     </td>
                  </tr>
               </tbody>
            </table>
            <br>
            <table class="table table-borderless table-heading" style="width:100%;">
               <tbody>
                  <tr>
                     <td style="border-bottom:0 !important;width:100px;border-right:0 !important;padding-top:0 !important;padding-bottom:0 !important;"><b>Contract No.</b></td>
                     <td style="border-bottom:0 !important;border-left:0 !important;padding-top:0 !important;padding-bottom:0 !important;"><b>: </b><b>#  {{ $sales->lc_contract_no }}</b></td>
                  </tr>
                  <tr>
                     <td style="border-top:0 !important;border-right:0 !important;padding-top:0 !important;padding-bottom:0 !important;"><b>Date</b></td>
                     <td style="border-top:0 !important;border-left:0 !important;padding-top:0 !important;padding-bottom:0 !important;"><b>: </b><b> {{ $sales->last_order_delivery_date }} </b></td>
                  </tr>
                  @if($sales->last_amend_no != 0)
                  <tr>
                     <td style="border-top:0 !important;border-right:0 !important;padding-top:0 !important;padding-bottom:0 !important;"><b>Amend No.</b></td>
                     <td style="border-top:0 !important;border-left:0 !important;padding-top:0 !important;padding-bottom:0 !important;"><b>: </b><b> {{ $sales->last_amend_no }} </b></td>
                  </tr>
                  @endif
               </tbody>
            </table>
            <table class="table table-borderless table-heading" style="width:100%;margin-top:20px;">
               <tbody>
                  <tr>
                     <td width="50%" style="border-bottom:0 !important;padding-bottom:0 !important;">
                        <p><b>BUYER</b></p>
                     </td>
                     <td width="50%" style="border-bottom:0 !important;text-align:right;padding-bottom:0 !important;">
                        <p><b>BUYER'S BANK</b></p>
                  </tr>
                  <tr>
                     <td width="50%" style="border-top:0 !important;padding-top:0 !important;">
                        <p><b>{{ $sales->mr_buyer->b_name }}</b></p>
                        <p>
                           @if ($sales->buyer_address)
                        <p>{{ $sales->buyer_address->address.', '.$sales->buyer_address->city.' - '.$sales->buyer_address->zip }}<br>
                           {{ $sales->buyer_address->country_name }}.
                        </p>
                        @else
                        <p>{{ $sales->mr_buyer->b_address }}<br>
                           {{ $sales->mr_buyer->b_country }}.
                        </p>
                        @endif
                        </p>
                     </td>
                     <td width="50%" style="border-top:0 !important;text-align:right;padding-top:0 !important;">
                        <p>
                        </p>
                     </td>
                  </tr>
                  <tr>
                     <td width="50%" style="border-bottom:0 !important;padding-top:30px !important;padding-bottom:0 !important;">
                        <br>
                        <p style="margin-top:10px;"><b>SELLER</b></p>
                     </td>
                     <td width="50%" style="border-bottom:0 !important;text-align:right;padding-top:30px !important;padding-bottom:0 !important;">
                        <br>
                        <p style="margin-top:10px;"><b>SELLER'S BANK</b></p>
                     </td>
                  </tr>
                  <tr>
                     <td width="50%" style="border-top:0 !important;padding-top:0 !important;">
                        <p><b>{{ $sales->mr_unit->hr_unit_name }}</b></p>
                        <p>{{ $sales->mr_unit->hr_unit_address }}<br>
                           TEL: {{ $sales->mr_unit->hr_unit_telephone }} <br>
                        </p>
                     </td>
                     <td width="50%" style="border-top:0 !important;text-align:right;padding-top:0 !important;">
                        <p></p>
                     </td>
                  </tr>
               </tbody>
            </table>
            <div class="terms_conditions" style="width:100%;text-align:justify;margin-top:20px;margin-bottom:10px;padding:5px;">
               {!! $sales->buyer_terms_conditions_one !!}
            </div>
            <table class="table table-borderless" style="width:100%;">
               <tbody>
                  <tr>
                     <td class="text-center">
                        <h5 style="font-weight:bold;">DETAILS OF FINISHED GOODS</h5>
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
                  <tr>
                     <td colspan="13" class="text-center">No Data Found</td>
                  </tr>
                  @endif
                  <tr>
                     <td colspan="4" class="text-right"><b>Total Quantity in PCS</b></td>
                     <td class="text-right"><b>{{ number_format($sales->total_qty,2,'.',',') }}</b></td>
                     <td colspan="5" class="text-right"><b>Total Amount in US$</b></td>
                     <td class="text-right"><b>{{ number_format($sales->total_value,2,'.',',') }}</b></td>
                  </tr>
               </tbody>
            </table>
            <div class="terms_conditions" style="width:100%;text-align:justify;margin-top:20px;margin-bottom:20px;">
               {!! $sales->buyer_terms_conditions_two !!}
            </div>
            <table class="table table-borderless mt-5 mb-3" style="width:100%;">
               <tbody>
                  <tr>
                     <td class="text-center">
                        <h5 style="font-weight:bolder;text-decoration: underline;
                           text-decoration-thickness: 2px;font-weight:bold;">TERMS & CONDITIONS OF THIS CONTRACT ARE SPECIFIED HERE UNDER</h5>
                     </td>
                  </tr>
               </tbody>
            </table>
            <div class="terms_conditions" style="width:100%;text-align:justify;margin-top:0;margin-bottom:20px;">
               {!! $sales->buyer_terms_conditions_three !!}
            </div>
            <table class="table table-borderless table-authorize" style="margin-top:30px;width:100%;">
               <tbody>
                  <tr>
                     <td class="text-left">
                        <b style="text-decoration-line: underline;
                           text-decoration-thickness: 2px;">Seller:</b><br>
                        For and on behalf of<br>
                        <b>{{ $sales->mr_unit->hr_unit_name }}</b>
                     </td>
                     <td class="text-right" style="text-align:right;">
                        <b style="text-decoration-line: underline;
                           text-decoration-thickness: 2px;">Buyer:</b><br>
                        For and on behalf of<br>
                        <b>{{ $sales->mr_buyer->b_name }}</b>
                     </td>
                  </tr>
                  <tr>
                     <td class="text-left">
                        <div>
                           <table class="table table-borderless" style="width:200px;">
                              <tbody>
                                 <tr>
                                    <td style="text-align: center;height: 100px;vertical-align: bottom;">
                                       <p style="width:100%;margin:0;"><b>{{ optional($sales->approver)->name }}</b>
                                          @if($sales->contract_issue_date)
                                          <br>
                                          {{ date('d-m-Y',strtotime($sales->contract_issue_date)) }}
                                          @endif
                                       </p>
                                    </td>
                                 </tr>
                                 <tr>
                                    <td style="text-align: center;border-top: 1px solid black;">
                                       Authorized Signature
                                    </td>
                                 </tr>
                              </tbody>
                           </table>
                        </div>
                     </td>
                     <td class="text-right">
                        <div style="float:right;">
                           <table class="table table-borderless" style="width:120px;">
                              <tbody>
                                 <tr>
                                    <td style="text-align: center;height: 100px;vertical-align: bottom;">
                                       <p style="width:100%;margin:0;"><b>{{ optional($sales->buyer_contact)->bcontact_person }}</b>
                                          @if($sales->contract_issue_date)
                                          <br>
                                          {{ date('d-m-Y',strtotime($sales->contract_issue_date)) }}
                                          @endif
                                       </p>
                                    </td>
                                 </tr>
                                 <tr>
                                    <td style="text-align: center;border-top: 1px solid black;">
                                       Authorized Signature
                                    </td>
                                 </tr>
                              </tbody>
                           </table>
                        </div>
                     </td>
                  </tr>
               </tbody>
            </table>
         </div>
      </main>
   </body>
</html>
