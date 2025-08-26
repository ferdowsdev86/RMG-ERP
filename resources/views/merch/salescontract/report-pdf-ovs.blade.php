<html>
<head>
  <style>
    @page { margin: 100px 50px; }
    #header { position: fixed; left: 0px; top: -60px; right: 0px; height: 60px; text-align: left; }
    #footer { position: fixed; left: 0px; bottom: -60px; right: 0px; height: 60px;  }
    #footer .page:after { content: counter(page, upper-roman); }
    
    body{
            font-family: Poppins, sans-serif;
          
        }
        td ,tr{
         height: 15px !important;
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
  <div id="header" style="margin-bottom:0px; text-align: center; font-weight: normal;">
    <h1 style="margin-bottom:0px; text-align: center; font-weight: normal;">OVS</h1>
  </div>
  <div id="footer">
   
  </div>
  <div id="content">
    <h4 style="margin-bottom:3px;"><u style="font-size:12px;">SALES CONTRACT NO. {{$sales->lc_contract_no }}</u></h4>
    @if(!empty($sales->last_amend) && $sales->last_amend->lock_status == 0)
        <h3 class="text-center" style="padding:0px; margin:0px;"> <u>TEST Print</u></h3>
    @endif
      <table class="table table-bordered finish-goods " style="width:100%;">
               <tbody>
                  <tr>
                     <th rowspan="3" style="font-size:8px; text-align: center; width:18%; border:1px solid black;"> 
                       Supplier / Beneficiary
                     </th>
                     <th rowspan="3" colspan="2" style="font-size:8px; text-align: center; width:22%; border:1px solid black;">
                   <span style="font-size: 9px;"> {{ $sales->mr_unit->hr_unit_name }}</span> <br>
                   <span style="font-size:7px;">{{$sales->mr_unit->hr_unit_address}}</span>
                   
                     </th>
                     
                     <th style="font-size:8px; text-align: center; border:1px solid black; width:20%;">Order Date:</th>
                     <th style="font-size:8px; text-align: center; border:1px solid black; width:20%;">
                     {{$sales->contract_issue_date !=null ? date('d-M-Y',strtotime($sales->contract_issue_date)):'' }}
                     </th>
                  </tr>
                   <tr>
                     <th style="font-size:8px; text-align: center; border:1px solid black;">Amndment No</th>
                     <th style="font-size:8px; text-align: center; border:1px solid black;">
                     {{$sales->amndment_no}}
                     </th>
                  </tr>
                   <tr>
                     <th style="font-size:8px; text-align: center; border:1px solid black;">Amndment Date</th>
                     <th style="font-size:8px; text-align: center; border:1px solid black;">
                      {{$sales->amndment_date !=null ? date('d-M-Y',strtotime($sales->amndment_date)):'' }}
                     </th>
                  </tr>

                  <tr>
                     <th style="font-size:8px; text-align: center; border:1px solid black;"> 
                        Name & Address of Consignee
                     </th>
                     <th style="font-size:8px; text-align: center; border:1px solid black;">
                   
                     </th>
                     <th style="font-size:8px; text-align: center; border:1px solid black;"> 
                       SC Expire Date
                     </th>
                     <th colspan="2" style="font-size:8px; text-align: left; border:1px solid black;">
                     Buyer Bank Details
                     </th>
                     
                  </tr>


                  <tr>
                     <th style="font-size:8px; text-align: center; border:1px solid black;"> 
                      OVS
                     </th>
                     <th style="font-size:8px; text-align: center; border:1px solid black;">
                     
                     </th>
                     <th style="font-size:8px; text-align: center; border:1px solid black;"> 
                    {{$sales->last_order_delivery_date !=null ? date('d-M-Y',strtotime($sales->last_order_delivery_date)):'' }}
                     </th>
                     <th colspan="2" style="font-size:8px; text-align:left; border:1px solid black;">
                       BANCA MONTE DEL PASCHI DI SINA SPA ITALY, OVS S.P.A
                     </th>
                    
                  </tr>

                  <tr>
                     <th style="font-size:8px; text-align: center; border:1px solid black;"> 
                       Total Quantity
                     </th>
                     <th style="font-size:8px; text-align: center; border:1px solid black;">
                   {{ number_format($sales->total_qty,0,'.',',') }}
                     </th>
                     <th style="font-size:8px; text-align: center; border:1px solid black;"> 
                        PCS
                     </th>
                     <th style="font-size:8px; text-align: center; border:1px solid black;">
                      Total Value
                     </th>
                     <th style="font-size:8px; text-align: center; border:1px solid black;">
                     ${{number_format($sales->total_value,0,'.',',')}}
                     </th>
                  </tr>

                  <tr>
                     <th style="font-size:8px; text-align: center; border:1px solid black;"> 
                      Shipment From:
                     </th>
                     <th colspan="4" style="font-size:8px; border:1px solid black; text-align: left;">
                    Chittagong to Genova or Civitavecchina by Sea
                     </th>
                  </tr>
               </tbody>
            </table>
  
     
        <table class="table table-bordered finish-goods" style="width:100%; margin-top:5px;">
            <thead>
                <tr>
                    <th style="font-size:8px; text-align: center;  width:10%; border:1px solid black;">Style No.</th>
                    <th style="font-size:8px; text-align: center;  width:10%; border:1px solid black;">Dept No</th>
                    <th style="font-size:8px; text-align: center;  width:10%; border:1px solid black;">Style Discription</th>
                    <th style="font-size:8px; text-align: center;  width:10%; border:1px solid black;">Garments Color</th>
                    <th style="font-size:8px; text-align: center;  width:10%; border:1px solid black;">Quantity<br>(Pieces) </th>
                    <th style="font-size:8px; text-align: center;  width:10%; border:1px solid black;">Unit Price Per<br>PCS (USD $)</th>
                    <th style="font-size:8px; text-align: center;  width:10%; border:1px solid black;">Total Price Per<br>Ordered Quantity</th>
                    <th style="font-size:8px; text-align: center;  width:10%; border:1px solid black;">Delivery Date (Ex-Factory)</th>
                </tr>
            </thead>
            <tbody>
                @php
                  // $colorList= (object)$sales->color_data;
                    $total_qty = $total_amount =  0;
                    $last_date = '';
                @endphp
               
                @if (!$sales_order->isEmpty())
                    @foreach ($sales_order as $item)
                    <tr>
                        <td style="font-size:8px; text-align: center; border:1px solid black;">{{$item['stl_no']}}</td>
                        
                        @if(is_array($item))
                        <td style="font-size:8px; text-align: center; border:1px solid black;">{{explode('-',collect($item)->last()['stl_no'])[1] ?? ''}}</td>
                        <td style="font-size:8px; text-align: center; border:1px solid black;">{{collect($item)->last()['stl_garment_description'] != null ? collect($item)->last()['stl_garment_description']:''}}</td>
                        <td style="font-size:8px; text-align: center; border:1px solid black;">{{collect($item)->last()['color_name']}}</td>
                        <td style="font-size:8px; text-align: center; border:1px solid black;">{{ number_format(collect($item)->last()['total_po_qty'],2,'.',',') }}</td>
                        <td style="font-size:8px; text-align: center; border:1px solid black;">${{ collect($item)->last()['contract_fob'] }}</td>
                        <td style="font-size:8px; text-align: center; border:1px solid black;">${{ number_format(collect($item)->last()['contract_value'],2,'.',',') }}</td>
                        <td style="font-size:8px; text-align: center; border:1px solid black;">{{ date('d-M-Y',strtotime(collect($item)->last()['order_exfactory_date'])) }}</td>
                        @else
                        <td style="font-size:8px; text-align: center; border:1px solid black;">{{ explode("-", $item['stl_no'])[1] ?? ''}}</td>
                        <td style="font-size:8px; text-align: center; border:1px solid black;">{{$item['stl_garment_description'] != null ? $item['stl_garment_description']:''}}</td>
                        <td style="font-size:8px; text-align: center; border:1px solid black;">{{$item['color_name']}}</td>
                        <td style="font-size:8px; text-align: center; border:1px solid black;">{{ number_format($item['total_po_qty'],2,'.',',') }}</td>
                        <td style="font-size:8px; text-align: center; border:1px solid black;">${{ $item['contract_fob'] }}</td>
                        <td style="font-size:8px; text-align: center; border:1px solid black;">${{ number_format($item['contract_value'],2,'.',',') }}</td>
                        <td style="font-size:8px; text-align: center; border:1px solid black;">{{ date('d-M-Y',strtotime($item['order_exfactory_date'])) }}</td>
                        @endif
                        
                      
                    </tr>
                    @endforeach
                @else
                <tr><td colspan="8" style="font-size:8px; text-align: center; border:1px solid black;">No Data Found</td></tr>
                @endif
                
                <tr>
                    <td colspan="4" style="font-size:8px; text-align: right; border:1px solid black; "><b>Total Qty=</b></td>
                    <td style="font-size:8px; text-align: center; border:1px solid black;"><b>{{ number_format($sales->total_qty,2,'.',',') }} <span>PCS</span></b></td>
                    <td style="font-size:8px; text-align: right; border:1px solid black;"><b>Total Value=</b></td>
                    <td style="font-size:8px; text-align: center; border:1px solid black;"><b>${{ number_format($sales->total_value,2,'.',',') }}</b></td>
                    <td style="center; border:1px solid black;"></td>
                </tr>
            </tbody>
        </table>
        <h6 style="margin-top: 10px !important; margin-bottom: 0px !important;">TERMS & CONDITIONS</h6>
        <div class="terms_conditions" style="text-align:justify;margin-top:0px;margin-bottom:20px; padding:5px;">
            {!! $sales->buyer_terms_conditions_three!!}
          </div>

              <table class="table table-borderless table-authorize" style="margin-top:5px;width:100%;">
               <tbody>
                  <tr>
                     <td  style=" width:75%; ">
                      <img 
                     src="{{ public_path('assets/commercial/images/signature/ceil_zahead.png')}}" width="130" height="65" alt="No Image">
                     </div>
                       <hr style="border: 1px solid black; width:23%; padding:0px; margin:0px;">
                        SUPPLIER :<br>
                        For {{$sales->mr_unit->hr_unit_name }}
                     </td>

                     <td  style=" width:25%;">
                     <div  style="width: 130px;  height: 65px; border: 1px; solid black !important;" >
           
                     </div>
                     <hr style="border: 1px solid black; width:70%; padding:0px; margin:0px;">
                        BUYER :<br>
                        For OVS HONG KONG SOURCING LTD.
                        
                     </td>
                  </tr>
                 
               </tbody>
            </table>



  </div>
</body>
</html>