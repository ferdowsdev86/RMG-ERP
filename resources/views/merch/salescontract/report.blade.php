@extends('merch.layout')
@section('title', 'Sales Contract Report')
@push('css')
<style>
.condition-table td{
    vertical-align: top !important;
},
#terms_conditions_three table{
    max-height:0px !important;
}
</style>
@endpush



@section('main-content')
    <div class="main-content">
        <div class="main-content-inner">
            <div class="breadcrumbs ace-save-state" id="breadcrumbs">
                <ul class="breadcrumb">
                    <li>
                        <i class="ace-icon fa fa-home home-icon"></i>
                        <a href="#">Merchandising</a>
                    </li>

                    <li class="active">Sales Contract</li>
                    <li class="top-nav-btn">
                        @if ($last_amend_lock_status == 1)
                            <div class="btn-group mr-3">
                                <button class="btn btn-warning btn-sm dropdown-toggle" type="button" data-toggle="dropdown" aria-expanded="false">
                                <i class="fa fa-envelope"></i>
                                </button>
                                <div class="dropdown-menu">
                                <a class="dropdown-item" onClick="send_email({{ $sales->id }},1)">Send To Team Lead & Management</a>
                                <a class="dropdown-item" onClick="send_email({{ $sales->id }},2)">Send To Buyer</a>
                                </div>
                            </div>
                            @if($sales->mr_buyer->b_name == 'H&M' && $sales->last_amend_no != 0)
                            <a class="btn btn-sm btn-success mr-3" data-toggle="tooltip" data-placement="top" title="Click To Download Amendment PDF" target="_blank" href="{{ url('merch/sales_contract/report_amend_pdf_download',$sales->id) }}"><i class="las la-file-medical"></i></a>
                            @endif
                            <a class="btn btn-sm btn-danger mr-3" data-toggle="tooltip" data-placement="top" title="Click To Download Contract Report" target="_blank" href="{{ url('merch/sales_contract/report_pdf_download',$sales->id) }}"><i class="las la-file-pdf"></i></a>

                            {{-- <a class="btn btn-sm btn-info mr-3" data-toggle="tooltip" data-placement="top" id="sales-excel" title="Click To Download Contract Excel Report" target="_blank"><i class="las la-file-excel" onclick="excelDownload()"></i></a> --}}

                            <button type="button" class="btn btn-primary btn-sm mr-3" data-toggle="tooltip" data-placement="top" title="Click To Print Report" onclick="printReport()"> <i class="fa fa-print"></i></button>  
                        @endif
                        
                        <a class="btn btn-sm btn-primary" href="{{ url('merch/sales_contract/sales_contract_list') }}"><i class="las la-list"></i></a>
                        
                    </li>
                </ul><!-- /.breadcrumb -->
            </div>

            <div class="panel">
                <div class="panel-body" id="sales_contract_report">

                    <div class="w-100">

                        <table class="table table-borderless mb-3">
                            <tbody>
                                <tr><td class="text-center"><h4 class="font-weight-bolder">SALES CONTRACT</h4></td></tr>
                            </tbody>
                        </table>
                        <table class="table table-borderless">
                            <tbody>
                                
                                <tr>
                                    <td style="border-bottom:0 !important;width:100px;border-right:0 !important;padding-top:0 !important;padding-bottom:0 !important;"><b>Contract No.</b></td>
                                    <td style="border-bottom:0 !important;border-left:0 !important;padding-top:0 !important;padding-bottom:0 !important;"><b>: </b><b>#  {{ $sales->lc_contract_no }}</b></td>
                                    <td rowspan="{{ $sales->last_amend_no != 0 ? '3' : '2' }}" style="text-align:right;">
                                        @if($sales->mr_unit->hr_unit_logo)<img src="{{ asset($sales->mr_unit->hr_unit_logo) }}" alt="{{ $sales->mr_unit->hr_unit_name }}" style="max-height: 35px;">@endif
                                    </td>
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
                        <table class="table table-borderless">
                            <tbody>
                                <tr>
                                    <td width="50%" style="border-bottom:0 !important;padding-bottom:0 !important;">
                                        <p><b>BUYER</b></p>
                                    </td>
                                    <td width="50%" style="border-bottom:0 !important;text-align:right;padding-bottom:0 !important;">
                                        <p><b>BUYER'S BANK</b></p>
                                        <p><b>BANK OF AMERICA</b></p>
                                        <p><b>9 RAFFLES PLAZA #17-00</b></p>
                                        <p><b>REPUBLIC PLAZA</b></p>
                                        <p><b>SINGAPORE.</b></p>

                                </tr>
                                <tr>
                                    <td width="50%" style="border-top:0 !important;padding-top:0 !important;">
                                        <p><b>{{ $sales->mr_buyer->b_name }}</b></p>
                                        <p>
                                            @if ($sales->buyer_address)
                                            <p>{{ $sales->buyer_address->address.', '.$sales->buyer_address->city.' - '.$sales->buyer_address->zip }}<br>
                                                {{ $sales->buyer_address->country_name }}.</p>
                                            @else
                                            <p>{{ $sales->mr_buyer->b_address }}<br>
                                                {{ $sales->mr_buyer->b_country }}.</p>
                                            @endif
                                        </p>
                                        
                                    </td>
                                    <td width="50%" style="border-top:0 !important;text-align:right;padding-top:0 !important;">
                                        <p>
                                            
                                        </p>
                                    </td>
                                </tr>
                                <tr>
                                    <td width="50%" style="border-bottom:0 !important;padding-top:20px !important;padding-bottom:0 !important;">
                                        <p><b>SELLER</b></p>
                                    </td>
                                    <td width="50%" style="border-bottom:0 !important;text-align:right;padding-top:20px !important;padding-bottom:0 !important;">
                                        <p><b>SELLER'S BANK</b></p>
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
                        <div class="terms_conditions" style="width:100%;text-align:justify;margin-top:20px;margin-bottom:20px;padding:12px;">
                            {!! $sales->buyer_terms_conditions_one !!}
                        </div>

                        <table class="table table-borderless">
                            <tbody>
                                <tr>
                                    <td class="text-center">
                                        <h5 style="font-weight:bolder;">DETAILS OF FINISHED GOODS</h5>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                        <table class="table table-bordered">
                            <thead>
                                <tr>
                                    <th>Product Code No.</th>
                                    <th>Full Garments Description</th>
                                    @if ($sales->mr_buyer_b_id ==68)
                                    <th>FAB. Miller</th>
                                    <th>FAB. Art.</th>
                                    @endif
                                    
                                    <th>Quantity in pcs</th>
                                    @if ($sales->mr_buyer_b_id ==68)
                                    <th>Destination</th>
                                    @endif
                                    
                                    <th>Ex-Factory Date</th>
                                    <th>FOB Price (US$)</th>
                                    @if ($sales->mr_buyer_b_id ==68)
                                    <th>FOR RFID TAG</th>
                                    <th>FOB With RFID Price (US$)</th>
                                    @endif
                                    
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
                                        <td>{{ $item->stl_no??'' }}</td>
                                        <td>{{ $item->stl_garment_description??'' }}</td>
                                        @if ($sales->mr_buyer_b_id ==68)
                                        <td class="text-right">
                                            {{ $item->fabric_supplier??'' }}
                                        </td>
                                        <td class="text-right">
                                            {{ $item->fabric_art_name??'' }}
                                        </td>
                                        @endif
                                        
                                        <td class="text-right">{{ number_format($item->order_qty,2,'.',',') }}</td>
                                        @if ($sales->mr_buyer_b_id ==68)
                                        <td class="text-right">
                                            {{ $item->destination }}
                                        </td>
                                        @endif
                                        <td class="text-center">{{ date('d-M-Y',strtotime($item->order_exfactory_date)) }}</td>
                                        
                                        <td class="text-right">${{ $item->order_fob }}</td>
                                        
                                        @if ($sales->mr_buyer_b_id ==68)
                                        <td class="text-right">{{ $item->additional_cost }}</td>
                                        <td class="text-right"> {{ $item->contract_fob }}</td>
                                        @endif
                                        <td class="text-right">${{ number_format($item->contract_value,2,'.',',') }}</td>
                                    </tr>
                                    @endforeach
                                @else
                                <tr><td colspan="13" class="text-center">No Data Found</td></tr>
                                @endif
                                @if ($sales->mr_buyer_b_id ==68)
                                <tr>
                                    <td colspan="4" class="text-right"><b>Total Quantity in PCS</b></td>
                                    <td class="text-right"><b>{{ number_format($sales->total_qty,2,'.',',') }}</b></td>
                                    <td colspan="5" class="text-right"><b>Total Amount in US$</b></td>
                                    <td class="text-right"><b>{{ number_format($sales->total_value,2,'.',',') }}</b></td>
                                </tr>
                                @else
                                <tr>
                                    <td colspan="2" class="text-right"><b>Total Quantity in PCS</b></td>
                                    <td class="text-right"><b>{{ number_format($sales->total_qty,2,'.',',') }}</b></td>
                                    <td colspan="2" class="text-right"><b>Total Amount in US$</b></td>
                                    <td class="text-right"><b>{{ number_format($sales->total_value,2,'.',',') }}</b></td>
                                </tr>
                                @endif
                            </tbody>
                        </table>
                        <div class="terms_conditions" style="width:100%;text-align:justify;margin-top:20px;margin-bottom:20px;">
                            {!! $sales->buyer_terms_conditions_two !!}
                        </div>

                        <table class="table table-borderless mt-5 mb-3">
                            <tbody>
                                <tr><td class="text-center"><h5 style="font-weight:bolder;text-decoration-line: underline;
                                    text-decoration-thickness: 2px;">TERMS & CONDITIONS OF THIS CONTRACT ARE SPECIFIED HERE UNDER</h5></td></tr>
                            </tbody>
                        </table>
                        <div class="terms_conditions" id="terms_conditions_three" style="width:100%;text-align:justify;margin-top:20px;margin-bottom:20px;">
                            {!! $sales->buyer_terms_conditions_three !!}
                        </div>

                        <table class="table table-borderless table-authorize" style="margin-top:60px;width:100%;">
               <tbody>
                  <tr>
                     <td  style="width:80%">
                     <b><u>Seller</u>:</b><br>
                     For and on behalf of :<br>
                     <b>{{ $sales->mr_unit->hr_unit_name }}</b>
                     </td>
                
                     <td  style="width:20%";>
                     <b><u>Buyer</u>:</b><br>
                     For and on behalf of :<br>
                     <b>{{ $sales->mr_buyer->b_name }}</b>
                     </td>
                  </tr>
                 
               </tbody>
            </table>
            <table class="table table-borderless table-authorize" style="margin-top:20px;width:100%;">
               <tbody>
                  <tr>
                     <td style="width:80%">
                     <div  style="width: 120px;  height: 60px; " >
            <img 
               src="{{ asset('assets/commercial/images/signature/mbm_zahead.png')}}" width="120" height="60" alt="No Image">
         </div>
              </div>
               <div ><b style="border-top: 1px solid black; ">Authorized Signature</b> </div>
                  </td>

               <td style="width:20%   text-align: center; ";>
               <div  style="width: 100px;  height: 50px; " >
           
              </div>
              </div>
               <div ><b style="border-top: 1px solid black; ">Authorized Signature</b> </div>
               </td>
                  </tr>
                 
               </tbody>
            </table>
                               
                    </div>

                </div> <!-- /.end panel body -->
            </div><!-- /.end panel -->
        </div><!-- /.main-content inner -->
    </div> <!-- /.main-content -->


@endsection


@push('js')
<script src="https://unpkg.com/simple-print/lib/bundle/simple-print.min.js"></script>
<script > 
function printReport() {
    var base_url = window.location.origin;
    var print = new SimplePrint({
        styles: [
            base_url + "/assets/css/bootstrap-5-2-0.css"
        ],
    });

    print.render(document.getElementById("sales_contract_report"));
}

function send_email(id,type)
{
    $.ajax({
        url : "{{ url('merch/sales_contract/send_report_via_mail') }}/"+id+'/'+type,
        type: 'get',
        success: function(data)
        {   
            $.notify(data.message,data.type);
        }
    });
}

function excelDownload() {
    // step-1
    var result =
        "data:application/vnd.ms-excel," +
        encodeURIComponent($("#sales_contract_report").html());
    var link = document.createElement("a");
    document.body.appendChild(link);
    link.download = "download.xls"; //You need to change file_name here.
    link.href = result;
    link.click();
    // step-2
    // var myWindow = window.open(
    //     "data:application/vnd.ms-excel," + $("#sales_contract_report").html()
    // );
    // myWindow.document.title = "mywindow";
    // e.preventDefault();
    // step-3
    // var url =
    //     "data:application/vnd.ms-excel," +
    //     encodeURIComponent($("#sales_contract_report").html());
    // location.href = url;
    // return false;

    // step-4
    
}
</script>
@endpush