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

        @page { margin: 100px 40px; }
        #header { position: fixed; left: 0px; top: -100px; right: 0px; height: 80px;  text-align: center; }
        #footer { position: fixed; left: 0px; bottom: -100px; right: 0px; height: 100px;  text-align: center;}
        
        #footer .page:after { content: counter(page, upper-roman); }
        td,tr{
         height: 20px !important;
         font-size: 11px;
         }
        table tr{
            page-break-inside: avoid;
            page-break-after: auto;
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

        .img-right{
            text-align: right !important;
        }

        .bb-2 {
                border-bottom: 2px solid #000;
                margin-bottom: 3px !important;
            }

    .bb-2 p{
        margin-left: 5px !important;
        font-family: "Z003" !important;
        font-size: 13px !important;
        }

   
      .br-2 {
        border-right: 2px solid #000;
        margin-top: 15px !important;
        
      }
      .pagebreak-1 {
            page-break-after: always !important;
        }
        .pagebreak-2 {
            page-break-after: always !important;
        }
        .pagebreak-3 {
            page-break-after: always !important;
        }
        .pagebreak-4 {
            page-break-after: always !important;
        }
        .pagebreak-5 {
            page-break-after: always !important;
        }
        .no-break {
            page-break-inside: avoid !important;
            break-inside: avoid !important;
        }

        .no-break table {
            page-break-inside: avoid !important;
        }
        .terms_conditions {
            page-break-inside: avoid;
        }
        
    </style>
</head>
<body>
    <div id="header">

        <div class="row">
            <div class="col">
              <div class="img-right">
              
              {{-- @if($sales->mr_unit->hr_unit_logo)<img style="text-align:right !important; max-height: 75px;" src="{{ public_path($sales->mr_unit->hr_unit_logo) }}" alt="" >@endif --}}
              <img style="text-align:right !important; max-height: 75px; width:100%" src="{{ public_path('assets/images/aprl/header.png')}}" alt="" >
              
              </div>
            </div>
          </div>

    </div>
    <div id="footer">
        <div class="img-right">
              <img style="text-align:right !important; max-height: 80px; width:100%" src="{{ public_path('assets/images/aprl/footer.png')}}" alt="" >
              
              </div>

    </div>
    <div id="content" style="width:100%; margin-top: -50px !important;">

        <h4 style="text-align: center;">SALES CONTRACT</h4>
        @if(!empty($sales->last_amend) && $sales->last_amend->lock_status == 0)
            <h3 class="text-center" style="padding:0px; margin:0px;"> <u>TEST Print</u></h3>
        @endif
        <br>
        <table class="table table-borderless table-heading" style="width:100%;">
            <tbody>
                
                <tr>
                    <td style="border-bottom:0 !important;width:100px;border-right:0 !important;padding-top:0 !important;padding-bottom:0 !important;"><b>Contract No.</b></td>
                    <td style="border-bottom:0 !important;border-left:0 !important;padding-top:0 !important;padding-bottom:0 !important;"><b>: </b><b> {{ $sales->ref_contract_no != null?$sales->ref_contract_no:$sales->contract_no }}</b></td>
                    <td rowspan="{{ $sales->last_amend_no != 0 ? '3' : '2' }}" style="text-align:right;">
                        
                    </td>
                </tr>
                <tr>
                    <td style="border-top:0 !important;border-right:0 !important;padding-top:0 !important;padding-bottom:0 !important;"><b>Date</b></td>
                    <!-- <td style="border-top:0 !important;border-left:0 !important;padding-top:0 !important;padding-bottom:0 !important;"><b>: </b><b>{{ $sales->contract_issue_date !=null ? date('F j, Y',strtotime($sales->contract_issue_date)):''  }} </b></td> -->
                    <td style="border-top:0 !important;border-left:0 !important;padding-top:0 !important;padding-bottom:0 !important;">
                        <b>: </b>
                        <b>
                            {{ $sales->apparel_issue_date != null ? date('F j, Y', strtotime($sales->apparel_issue_date)) : ($sales->contract_issue_date != null ? date('F j, Y', strtotime($sales->contract_issue_date)) : '') }}
                        </b>
                    </td>
                </tr>
                @if($sales->last_amend_no != 0)
                <tr>
                    <td style="border-top:0 !important;border-right:0 !important;padding-top:0 !important;padding-bottom:0 !important;"><b>Amend No.</b></td>
                    <td style="border-top:0 !important;border-left:0 !important;padding-top:0 !important;padding-bottom:0 !important;"><b>: </b><b> {{ $sales->last_amend_no }} </b></td>
                </tr>
                @endif
            </tbody>
        </table>
        
        <table class="table table-borderless table-heading" style="width:100%;margin-top:10px;">
            <tbody>
                <tr>
                    <td width="50%" style="border-bottom:0 !important;padding-bottom:0 !important;">
                        <p><b>BUYER</b></p>
                    </td>
                    <td width="20%" style="border-bottom:0 !important;text-align:right;padding-bottom:0 !important;">
                        
                    </td>
                    <td width="30%" style="border-bottom:0 !important;text-align:left;padding-bottom:0 !important;">
                        <p><b>BUYER BANK</b></p>
                        
                    </td>
                </tr>
                <tr>
                    <td width="50%" style="border-top:0 !important;padding-top:0 !important;">
                        <p>
                            
                            <p>{!! $sales->buyer_lsa_address !!}</p>
                        </p>
                    </td>
                    <td width="20%" style="border-bottom:0 !important;text-align:right;padding-bottom:0 !important;">
                        
                    </td>
                    <td width="30%" style="border-top:0 !important;text-align:left;padding-top:0 !important;">
                        <p>THE HONGKONG AND SHANGHAI BANKING</p>
                        <p>CORPORATION LIMITED</p>
                        <p>50 RAFFLES PLACE, SINGAPORE LAND TOWER</p>
                        <p>#01-03 SINGAPORE 048623, SINGAPORE, SG</p>
                    </td>
                </tr>
                @if($sales->ref_contract_no == null)
                <tr>
                    <td width="50%" style="border-bottom:0 !important;padding-bottom:0 !important;">
                        <p><b class="text-upercase">ULTIMATE BUYER</b></p>
                    </td>
                    <td width="20%" style="border-bottom:0 !important;text-align:right;padding-bottom:0 !important;">
                        
                    </td>
                    <td width="30%" style="border-bottom:0 !important;text-align:left;padding-bottom:0 !important;">
                        
                        
                    </td>
                </tr>
                <tr>
                    <td width="50%" style="border-top:0 !important;padding-top:0 !important;">
                        <p>
                            @if ($sales->buyer_address)
                            <p>{!! $sales->buyer_address->address.', '.$sales->buyer_address->city.' - '.$sales->buyer_address->zip !!}<br>
                                {{ $sales->buyer_address->country_name }}.</p>
                            @else
                            <p>{!! $sales->mr_buyer->b_address !!}<br>
                                {{ $sales->mr_buyer->b_country }}.</p>
                            @endif
                        </p>
                    </td>
                    <td width="20%" style="border-bottom:0 !important;text-align:right;padding-bottom:0 !important;">
                        
                    </td>
                    <td width="30%" style="border-top:0 !important;text-align:left;padding-top:0 !important;">
                        
                    </td>
                </tr>
                @endif
                <tr>
                    <td width="50%" style="border-bottom:0 !important;padding-top:0px !important;padding-bottom:0 !important;">
                        <br>
                        <p style="margin-top:11px;"><b>MANUFACTURER/SELLER</b></p>
                    </td>
                    <td width="20%" style="border-bottom:0 !important;text-align:right;padding-bottom:0 !important;">
                        
                    </td>
                    <td width="30%" style="border-bottom:0 !important;text-align:left;padding-top:30px !important;padding-bottom:0 !important;">
                        <br><p style="margin-top:11px;"><b></b></p>
                    </td>
                </tr>
                <tr>
                    <td width="50%" style="border-top:0 !important;padding-top:0 !important;">
                        <p><b>{{ $sales->mr_unit->hr_unit_name }}</b></p>
                        <p>{!! $sales->mr_unit->hr_unit_address !!}<br>
                            TEL: {{ $sales->mr_unit->hr_unit_telephone }} <br>
                            </p>
                    </td>
                    <td width="50%" style="border-top:0 !important;text-align:right;padding-top:0 !important;">
                        <p></p>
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
                    <th style="font-size:8px; text-align: center;  width:10%; border:1px solid black;">Product Code No.</th>
                    <th style="font-size:8px; text-align: center;  width:10%; border:1px solid black;">Garments Description</th>
                    <th style="font-size:8px; text-align: center;  width:10%; border:1px solid black;">FAB. Miller</th>
                    <th style="font-size:8px; text-align: center;  width:10%; border:1px solid black;">FAB. Art.</th>
                    <th style="font-size:8px; text-align: center;  width:10%; border:1px solid black;">Quantity in pcs</th>
                    <!-- <th style="font-size:8px; text-align: center;  width:10%; border:1px solid black;">Destination</th> -->
                    <!-- <th style="font-size:8px; text-align: center;  width:10%; border:1px solid black;">Affiliate</th> -->
                    <th style="font-size:8px; text-align: center;  width:10%; border:1px solid black;">Ex-Factory Date</th>
                    <!-- <th style="font-size:8px; text-align: center;  width:10%; border:1px solid black;">FOB Price (US$)</th>
                    <th style="font-size:8px; text-align: center;  width:10%; border:1px solid black;">FOR RFID TAG</th> -->
                    <th style="font-size:8px; text-align: center;  width:10%; border:1px solid black;">FOB Price (US$)</th>
                    <th style="font-size:8px; text-align: center;  width:10%; border:1px solid black;">Total Amount in (US$)</th>
                </tr>
            </thead>
            <tbody>
                @php
                    $total_qty =  0;
                    $total_value =  0;
                    $last_date = '';
                @endphp
                @if (!$sales_order->isEmpty())
                    @foreach ($sales_order as $item)
                    <tr>
                        <td style="font-size:8px; text-align: center; border:1px solid black;">{{ $item->stl_no??'' }}</td>
                        <td style="font-size:8px; text-align: center; border:1px solid black;">
                            @php 
                                $ptName = $product_type[$item->prd_type_id]??''; 
                            @endphp
                            {{ $ptName }}
                        </td>
                        <td style="font-size:8px; text-align: center; border:1px solid black;">{{$item->fabric_supplier??''}}</td>
                        <td style="font-size:8px; text-align: center; border:1px solid black;">{{$item->fabric_art_name??''}}</td>
                        <td style="font-size:8px; text-align: center; border:1px solid black;">{{ $item->order_qty??'' }}</td>
                        <!-- <td style="font-size:8px; text-align: center; border:1px solid black;">{{$item->destination??''}}</td> -->
                        <!-- <td style="font-size:8px; text-align: center; border:1px solid black;">{{$item->lsa_status??''}}</td> -->
                        <td style="font-size:8px; text-align: center; border:1px solid black;">{{ date('d-M-Y',strtotime($item->order_exfactory_date??'')) }}</td>
                        <!-- <td style="font-size:8px; text-align: center; border:1px solid black;">${{ number_format($item->order_fob,2,'.',',') }}</td>
                        <td style="font-size:8px; text-align: center; border:1px solid black;">{{$item->additional_cost??''}}</td> -->
                        @php
                            if(isset($item->lsa_status) && $item->lsa_status == 'LSA'){
                                $percentage = 3;
                                $calLess = ($percentage / 100) * $item->contract_fob;
                                $contractFob = number_format(($item->contract_fob - $calLess),2,'.',',');
                            }else{
                                $contractFob = number_format(($item->contract_fob),2,'.',',');
                            }
                            $contractValue = (float)($contractFob * $item->order_qty);
                        @endphp
                        <td style="font-size:8px; text-align: center; border:1px solid black;">${{ number_format($contractFob,2,'.',',') }}</td>
                        <td style="font-size:8px; text-align: center; border:1px solid black;">${{ number_format($contractValue,2,'.',',') }}</td>
                    </tr>
                    @php
                        $total_qty += $item->order_qty;
                        $total_value += (float)($contractFob * $item->order_qty);
                    @endphp
                    @endforeach
                @else
                <tr><td colspan="8" style="font-size:8px; text-align: center; border:1px solid black;">No Data Found</td></tr>
                @endif
                
                <tr>
                    <td colspan="4" style="font-size:8px; text-align: center; border:1px solid black;"><b>Total Quantity in PCS</b></td>
                    <td style="font-size:8px; text-align: center; border:1px solid black;"><b>{{ $total_qty }}</b></td>
                    <td colspan="2" style="font-size:8px; text-align: center; border:1px solid black;"><b>Total Amount in US$</b></td>
                    <td style="font-size:8px; text-align: center; border:1px solid black;"><b>{{ number_format($total_value,2,'.',',') }}</b></td>
                </tr>
            </tbody>
        </table>
        <div class="terms_conditions" style="width:100%;text-align:justify;margin-top:20px;margin-bottom:20px; page-break-before: always;">
            {!! $sales->buyer_terms_conditions_two !!}
        </div>

   
        <h6 style="text-align: center;">TERMS & CONDITIONS OF THIS CONTRACT ARE SPECIFIED HEREUNDER</h6>
        <div class="terms_conditions" style="width:100%; text-align:justify;margin-top:0;margin-bottom:5px;">
            {!! $sales->buyer_terms_conditions_three !!}
        </div>

        <!-- <table class="table table-borderless table-authorize" style="margin-top:20px;width:100%;">
           <tbody>
              <tr>
                 <td  style="width:80%">
                 <b><u>Manufacturer/Exporter</u>:</b><br>
                 For and on behalf of :<br>
                 <b>{{ $sales->mr_unit->hr_unit_name }}</b>
                 </td>
            
                 <td  style="width:20%";>
                 <b><u>Buyer</u>:</b><br>
                 For and on behalf of :<br>
                 <b>{{ $sales->buyer_lsa_name }}</b>
                 </td>
              </tr>
             
           </tbody>
        </table>
        <table class="table table-borderless table-authorize" style="margin-top:10px;width:100%;">
           <tbody>
              <tr>
                 <td style="width:80%; align-content: end;">
                    <div  style="width: 100px;  height: 50px; " >
                
                    </div>
                    <div ><b style="border-top: 1px solid black; ">Authorized Signature</b> </div>
                </td>

                <td style="width:20%   text-align: center; ">
                    <div  style="width: 100px;  height: 50px; " >
                
                    </div>

                    <div ><b style="border-top: 1px solid black; ">Authorized Signature</b> </div>
                </td>
              </tr>
             
           </tbody>
        </table> -->
        <div class="no-break">
            <table class="table table-borderless table-authorize" style="margin-top:20px;width:100%;">
                <tbody>
                    <tr>
                        <td style="width:80%">
                            <b><u>Manufacturer/Exporter</u>:</b><br>
                            For and on behalf of :<br>
                            <b>{{ $sales->mr_unit->hr_unit_name }}</b>
                        </td>

                        <td style="width:20%">
                            <b><u>Buyer</u>:</b><br>
                            For and on behalf of :<br>
                            <b>{{ $sales->buyer_lsa_name }}</b>
                        </td>
                    </tr>
                </tbody>
            </table>

            <table class="table table-borderless table-authorize" style="margin-top:10px;width:100%;">
                <tbody>
                    <tr>
                        <td style="width:80%;">
                            <div style="width:100px; height:50px;"></div>
                            <div><b style="border-top:1px solid black;">Authorized Signature</b></div>
                        </td>

                        <td style="width:20%;">
                            <div style="width:100px; height:50px;"></div>
                            <div><b style="border-top:1px solid black;">Authorized Signature</b></div>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
    

</body>
</html>

