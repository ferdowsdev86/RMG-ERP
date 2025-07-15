<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1.0" />
        <meta http-equiv="X-UA-Compatible" content="ie=edge" />
        <title>Sales Contract Id Kids Report</title>

        <style>
            body {
                font-family: Poppins, sans-serif;
            }

            @page {
                margin: 120px 40px;
            }
            #header {
                position: fixed;
                left: 0px;
                top: -100px;
                right: 0px;
                height: 120px;
                text-align: center;
            }
            #footer {
                position: fixed;
                left: 0px;
                bottom: -100px;
                right: 0px;
                height: 120px;
            }
            #footer .page:after {
                content: counter(page, upper-roman);
            }
            td,
            tr {
                height: 15px !important;
                font-size: 9px;
            }
            td p {
                padding: 0px;
                margin: 0px;
                font-size: 10px;
            }
            .table-heading th,
            .table-heading td {
                font-size: 11px;
                padding: 0 !important;
            }
            .table-heading p {
                font-size: 11px;
                padding: 0 !important;
                margin: 0 !important;
            }
            .table-authorize {
                font-size: 11px;
                padding: 0 !important;
            }
            .text-center {
                text-align: center;
            }
            .text-left {
                text-align: left;
            }
            .text-right {
                text-align: right;
            }
            .text-justify {
                text-align: justify;
            }
            .terms_conditions {
                font-size: 10px;
            }
            .terms_conditions table {
                font-size: 10px;
            }
            .finish-goods th,
            .finish-goods td {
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
            .table-bordered thead th,
            .table-bordered thead td {
                border-bottom-width: 2px;
            }
            .table-bordered thead th {
                border-bottom: 2px solid #dee2e6;
            }
            .table-bordered th,
            .table-bordered td {
                border: 1px solid #dee2e6;
            }

            .img-right {
                text-align: right !important;
            }

            .bb-2 {
                border-bottom: 2px solid #000;
                margin-bottom: 3px !important;
            }

            .bb-2 p {
                margin-left: 5px !important;
                font-family: "Z003" !important;
                font-size: 13px !important;
            }

            .br-2 {
                border-right: 2px solid #000;
                margin-top: 15px !important;
            }
            .terms_conditions table {
                font-size: 8px;
            }
            .finish-goods th,
            .finish-goods td {
                font-size: 8px;
                vertical-align: middle;
            }
        </style>
    </head>
    <body>
        <div id="header">
            <h6 style="text-align: center;">
                This Irrevocable contract made between - OKAIDI SAS, 162 BOULEVARD DE FOURMIES 59100 ROUBAIX, FRANCE <br />
                {{ $sales->mr_unit->hr_unit_name }} <br />
                {{ $sales->mr_unit->hr_unit_address }}
            </h6>
        </div>

        <div id="content" style="width: 100%; margin-top: -50px !important;">
              @if(!empty($sales->last_amend) && $sales->last_amend->lock_status == 0)
              <h3 class="text-center" style="padding:0px; margin:0px;"> <u>TEST Print</u></h3>
              @endif
            <br />
            <br />
            <table class="table table-borderless table-heading" style="width: 100%;">
                <tbody>
                    <tr>
                        <td style="border-bottom: 0 !important; border-right: 0 !important; padding-top: 0 !important; padding-bottom: 0 !important; width: 30% !important;">
                            <p><b>Contract Ref &nbsp;</b> <b>: {{ $sales->lc_contract_no }}</b></p>
                            <p>
                                <b>Date &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</b>
                                <b>: {{ $sales->contract_issue_date !=null ? date('F j, Y',strtotime($sales->contract_issue_date)):'' }}</b>
                            </p>
                            <p><b>Amend No &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</b> <b>: {{$sales->amndment_no}}</b></p>
                            <p><b>Amend Date &nbsp;&nbsp;</b> <b>: {{$sales->amndment_date !=null ? date('F j, Y',strtotime($sales->amndment_date)):'' }}</b></p>
                            <p><b>Ship Via &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</b> <b>: FCA SEA</b></p>
                        </td>
                        <td style="border-bottom: 0 !important; border-left: 0 !important; padding-top: 0 !important; padding-bottom: 0 !important; width: 35% !important;"></td>
                        <td style="border-bottom: 0 !important; border-right: 0 !important; padding-top: 0 !important; padding-bottom: 0 !important; width: 35% !important;">
                            <p><b>Consignee:</b></p>
                            <p>OKAIDI SAS</p>
                            <p>162&nbsp;BOULEVARD&nbsp;DE&nbsp;FOURMIES&nbsp;59100&nbsp;ROUBAIX</p>
                            <p>FRANCE</p>
                        </td>
                    </tr>
                </tbody>
            </table>

            <table class="table table-borderless table-heading" style="width: 100%; margin-top: 10px;">
                <tbody>
                    <tr>
                        <td width="50%" style="border-bottom: 0 !important; padding-bottom: 0 !important;">
                            <p><b>SUPPLIER'S NAME</b></p>
                            <p>{{ $sales->mr_unit->hr_unit_name }}</p>
                            <p>{{ $sales->mr_unit->hr_unit_address }}</p>
                        </td>
                        <td width="15%" style="border-bottom: 0 !important; text-align: right; padding-bottom: 0 !important;"></td>
                        <td width="35%" style="border-bottom: 0 !important; text-align: left; padding-bottom: 0 !important;"></td>
                    </tr>

                    <tr>
                        <td width="50%" style="border-bottom: 0 !important;  padding-bottom: 0 !important;">
                            <br />
                            <p ><b>SUPPLIER'S BANK</b></p>
                            @if($sales->season_id < 233)
                            <p>BANK DETAILS</p>
                            <p>Dhaka Bank Ltd</p> 
                            <p>CPC Trade Operations,Holding No:71, Road No :13</p>
                            <p>Thana : Paltan, Dhaka, Bangladesh</p>
                            <p>Acc no. 2231000005891</p>
                            <p>Swift Code DHBLBDDH</p>
                            <p>Bank Code BIN No. 000449599-0103</p>
                            @else
                            <p>BANK DETAILS</p>
                            <p>THE HSBC LTD.</p>
                            <p>186 BIR UTTAM MIR SHAWKAT ALI ROAD, TEJGAON I/A, DHAKA-1208, BANGLADESH </p>
                            @endif
                        </td>
                        <td width="15%" style="border-bottom: 0 !important; text-align: right; padding-bottom: 0 !important;"></td>
                        <td width="35%" style="border-bottom: 0 !important; text-align: left; padding-top: 30px !important; padding-bottom: 0 !important;">
                            <br />
                            <p style="margin-top: 11px;"><b>BUYER'S BANK</b></p>
                            <p>Code SWIFT : BNPAHKHHXXX</p>
                            <p>Nom de la banque : BNP Paribas Hong Kong</p>
                            <p>Code BIC (SWIFT) : BNPAHKHHXXX</p>
                        </td>
                    </tr>
                </tbody>
            </table>
            <br />
            <table class="table table-bordered finish-goods" style="width: 100%;">
                <thead>
                    <tr>
                        <th style="font-size: 8px; text-align: center; width: 2%; border: 1px solid black;">SL#</th>
                        <th style="font-size: 8px; text-align: center; width: 12%; border: 1px solid black;">Style No#</th>
                        <th style="font-size: 8px; text-align: center; width: 12%; border: 1px solid black;">Style Name</th>
                        <th style="font-size: 8px; text-align: center; width: 12%; border: 1px solid black;">PO No.</th>
                        <th style="font-size: 8px; text-align: center; width: 12%; border: 1px solid black;">Fabrication</th>
                        <th style="font-size: 8px; text-align: center; width: 12%; border: 1px solid black;">Unit Value</th>
                        <th style="font-size: 8px; text-align: center; width: 12%; border: 1px solid black;">Qty/Pkcs</th>
                          <th style="font-size: 8px; text-align: center; width: 12%; border: 1px solid black;">MAD</th>
                        <th style="font-size: 8px; text-align: center; width: 12%; border: 1px solid black;">Contract Value</th>
                    </tr>
                </thead>
                <tbody>
                    @php
                    $total_qty = $total_amount =  0;
                     $last_date = '';
                     $total_amount = number_format((float)$sales->total_value, 2, '.', '');
                  
                    @endphp
                     @if (!$sales_order->isEmpty())
                      @foreach ($sales_order as $item)
                    <tr>
                        <td style="font-size: 8px; text-align: center; border: 1px solid black;">{{$loop->iteration}}</td>
                        <td style="font-size: 8px; text-align: center; border: 1px solid black;">{{ $item['order_no']??'' }}</td>
                        <td style="font-size: 8px; text-align: center; border: 1px solid black;">{{ $item['stl_no']??'' }}</td>
                        <td style="font-size: 8px; text-align: center; border: 1px solid black;">{{$item['po_no']}}</td>
                        <td style="font-size: 8px; text-align: center; border: 1px solid black;">{{$item['stl_description']??'' }}</td>
                        <td style="font-size: 8px; text-align: center; border: 1px solid black;">${{number_format($item['contract_fob'],2,'.',',')??''}}</td>
                        <td style="font-size: 8px; text-align: center; border: 1px solid black;">{{ $item['total_po_qty']??'' }}</td>
                        <td style="font-size: 8px; text-align: center; border: 1px solid black;">{{ $item['po_ex_fty']?date('d-m-y',strtotime($item['po_ex_fty'])):'' }}</td>
                        <td style="font-size: 8px; text-align: center; border: 1px solid black;">${{number_format($item['contract_value'],2,'.',',')??''}}</td>
                    </tr>

                      @endforeach
                      @else
                    <tr>
                        <td colspan="9" style="font-size: 8px; text-align: center; border: 1px solid black;">No Data Found</td>
                    </tr>
                    @endif

                    <tr>
                        <td colspan="6" style="font-size: 8px; text-align: center; border: 1px solid black;"><b>GRAND TOTAL</b></td>

                        <td style="font-size: 8px; text-align: center; border: 1px solid black;"><b>{{ number_format($sales->total_qty,2,'.',',') }}</b></td>
                           <td style="font-size: 8px; text-align: center; border: 1px solid black;"></td>
                        <td style="font-size: 8px; text-align: center; border: 1px solid black;"><b>${{ number_format($sales->total_value,2,'.',',') }}</b></td>
                    </tr>
                </tbody>
            </table>
            <div class="terms_conditions" style="width: 100%; text-align: justify; margin-top: 20px; margin-bottom: 20px;">
                {!! $sales->buyer_terms_conditions_two !!}
            </div>
            <div class="terms_conditions" style="width: 100%; text-align: justify; margin-top: 0; margin-bottom: 5px;">
                {!! $sales->buyer_terms_conditions_three !!}
            </div>

            <table class="table table-borderless table-authorize" style="margin-top: 20px; width: 100%;">
                <tbody>
                    <tr>
                        <td style="width: 70%;">
                            <div style="width: 100px; height: 50px;"></div>

                            <div>
                                <b style="border-top: 1px solid black; font-size: 12px;"> For and on behalf of the consignee:</b> <br />
                                <p>OKAIDI SAS</p>
                                <p>162 BOULEVARD DE FOURMIES 59100 ROUBAIX</p>
                                <p>France</p>
                            </div>
                        </td>

                        <td style="width:30%   text-align: center; ">
                            <div style="width: 100px; height: 50px;"></div>

                            <div>
                                <b style="border-top: 1px solid black; font-size: 12px;">For and on behalf of the Supplier:</b>
                                <p>{{ $sales->mr_unit->hr_unit_name }}</p>
                                <p>{{ $sales->mr_unit->hr_unit_address }}</p>
                            </div>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </body>
</html>
