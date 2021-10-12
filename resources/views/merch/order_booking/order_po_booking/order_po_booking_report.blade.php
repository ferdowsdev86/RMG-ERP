@extends('merch.layout')
@section('title', 'Booking Report')
@section('main-content')
@push('css')
<style type="text/css">
     .single-employee-search {
      margin-top: 82px !important;
    }
    .view:hover, .view:hover{
      color: #ccc !important;
      
    }
    .grid_view{

    }
    .view i{
      font-size: 25px;
      border: 1px solid #000;
      border-radius: 3px;
      padding: 0px 3px;
    }
    .view.active i{
      background: linear-gradient(to right,#0db5c8 0,#089bab 100%);
      color: #fff;
      border-color: #089bab;
    }
    .iq-card .iq-card-header {
      margin-bottom: 10px;
      padding: 15px 15px;
      padding-bottom: 8px;
    }
    #right_modal_lg .table-responsive{
        display: initial !important;
    }
    #right_modal_lg .table-title{
        display: none;
    }
    .generate-drawer{
        color:#089bab !important;
        font-weight: bold;
    }
    .cursor-pointer{
        cursor: pointer;
    }
    .lib-roster-holiday {
        background-color: #09b0ff !important;
    }
    .report-header-items {
        width: 32%;
        padding: 0 0.5%;

    }
    .report-header{display: flex; flex-wrap: wrap;}
    .report-header-items span {
        display: inline-block;
        width: 60%;
    }
    .report-header-items b {width: 38%;display: inline-block;position: relative;}
    .report-header {
        display: flex;
        flex-wrap: wrap;
        border: 1px solid #a5a5a5;
        padding: 5px;
        margin-top: 20px;
        margin-bottom: 20px;
    }
    .report-header-items b::after {
        content: ':';
        position: absolute;
        top: 0;
        right: 0;
    }
    .font-bold{
        font-weight: 600;
        font-size: 12px;
    }
    .font-bold{
        font-weight: 600;
        font-size: 12px;
    }
    .font-style{
        font-weight: 600;
        font-size: 12px;
        color: red;
    }
    
    .pl-custom{
        padding-left: 50px;

    }
    .pl-custom1{
        width: 18%;
    }
    .pl-custom2{
        padding-top: 7px !important;
        padding-bottom: 6px !important;
    }

   

    @media print {
                
                
                /*div1 */
                
                div,p,td,span,strong,th,b{line-height: 120%;padding: 0;margin: 0;font-size: 13px !important;color: black !important;}
                h1,h2,h3,h4,h5,h6{color: black !important;}
                p{padding: 0;margin: 0;}
                @import url(https://fonts.googleapis.com/css?family=Poppins:200,200i,300,400,500,600,700,800,900&amp;display=swap);
                body {font-family: Poppins,sans-serif;}
                .table{width: 100%;}a{text-decoration: none !important;}
                .table-bordered {border-collapse: collapse;}
                .table-bordered th,.table-bordered td {border: 1px solid #777 !important;padding:5px;}
                .no-border td, .no-border th{border:0 !important;vertical-align: top;}
                .print-padding-fix{
                    padding-left: 10px;
                    width: 18%;
                    
                }
                .breadcrumbs,footer{
                    display: none;
                }
            }
    
   

</style>
@endpush

<div class="main-content">
    <div class="main-content-inner">
        <div class="breadcrumbs ace-save-state" id="breadcrumbs">
            <ul class="breadcrumb">
                <li>
                    <i class="ace-icon fa fa-home home-icon"></i>
                    <a href="#"> Merchandising </a>
                </li>
                <li>
                    <a href="#"> Order Booking </a>
                </li>
                <li class="active"> Booking Report </li>
                <li class="top-nav-btn">
                    <button type="button" onclick="location.href='/merch/order_po_booking'" class="inline btn btn-primary btn-sm" title="Booking List">
                        <i class="fa fa-list"></i> 
                    </button> 
                    <button type="button" onclick="printDivStyleProfile()" class="inline btn btn-warning btn-sm" title="Print">
                        <i class="fa fa-print"></i> 
                    </button> 
                    {{-- <button type="button"  id="excel"  class="showprint inline btn btn-success btn-sm" title="Excel"><i class="fa fa-file-excel-o" style="font-size:14px"></i>
                   </button> --}}
                </li>
                
            </ul><!-- /.breadcrumb -->
 
        </div>
        <div class="row">
            <div class="col-12">
                <div class="panel">
                    <div class="panel-body" id="PrintArea">
                        <div class="row">
                            <div class="col-sm-12 text-center page-header" style="margin-bottom: 15px;">
                                <h1 style="margin:4px 10px;text-align:center;font-weight:600">{{ $bookingDetails[0]->hr_unit_name??'' }}</h1>
                                <h6 style="margin:4px 10px;text-align:center;font-weight:600"> {{ $bookingDetails[0]->hr_unit_address??'' }} </h6>                    
                                <h6 style="margin:4px 10px;text-align:center;font-weight:600">  Email: support@mbmdhaka.com.com ; Tel : {{ $bookingDetails[0]->hr_unit_telephone??'' }} </h6>                    
                            </div>
                        </div>
                        <br>
                        <br>
                        <div class="row">
                            <div class="col-sm-12">
                                <div class="row">
                                    <div class="col-sm-5">
                                        <table class="table table-bordered">
                                            <tr>
                                                <td class="font-bold pl-custom2">To:</td>
                                                <td>{{ $bookingDetails[0]->sup_name??'' }}</td>
                                                
                                            </tr>
                                            <tr>
                                                <td class="font-bold pl-custom2">Attn:</td>
                                                <td>{{ $bookingDetails[0]->scp_details??'' }}</td>
                                                
                                            </tr>
                                            <tr>
                                                <td class="font-bold pl-custom2">From:</td>
                                                <td>{{ Auth::user()->name }}</td>
                                                
                                            </tr>
                                            <tr>
                                                <td class="font-bold pl-custom2">Buyer:</td>
                                                <td>{{ $bookingDetails[0]->b_name??'' }}</td>
                                                
                                            </tr>
                                            
                                        </table>
                                    </div>
                                    <div class="col-sm-2"></div>
                                    
                                    <div class="col-sm-5">
                                        <table class="table table-bordered">
                                            <tr>
                                               
                                                <td class="font-bold">Date:</td>
                                                <td>{{ date('d-M-y') }}</td>
                                            </tr>
                                            <tr> 
                                                <td class="font-bold">Order No:</td>
                                                <td>
                                                    @foreach ($bookingDetails as $booking )
                                                    {{ $booking->order_code}}@if(!$loop->last),@endif
                                                    @endforeach
                                            </td>
                                            </tr>
                                            <tr>
                                                
                                                <td class="font-bold">Ref No:</td>
                                                <td>{{ $bookingDetails[0]->mr_booking_id??'' }}</td>
                                            </tr>
                                            <tr>
                                                
                                                <td class="font-bold">Style Ref:</td>
                                                <td>{{ $bookingDetails[0]->stl_no??'' }}</td>
                                            </tr>
                                            <tr>
                                                <td class="font-bold">Wash:</td>
                                                <td colspan="3">{{ $styleWash }}</td>
                                            </tr>
                                        </table>
                                    </div>
                                </div>
                                
                                
                                
                            </div>
                        </div>
                        
                        <br>
                        <div class="row">
                            <div class="col-sm-12">
                                <table class="table table-bordered" border="1">
                                    <tr class="table-info text-center">
                                        <th width="10" style="font-weight: bold; ">SL</th>
                                        <th width="100" style="font-weight: bold; ">Item</th>
                                        <th width="100" style=" font-weight: bold;">Description</th>
                                        <th  style="width: 75px">Construction</th>
                                        <th  style="width: 75px;">Cuttable Width<br> (Inch)</th>
                                        <th  style="width: 75px; text-align: center;">GMT Color Code</th>
                                        <th  style="width: 75px; text-align: center;">Booking qty<br> (in {{ $bookingDetails[0]->uom??'' }})</th>
                                        <th  style="width: 75px; text-align: center;">Price/Unit<br> (in $)</th>
                                        <th  style="width: 75px; text-align: center;">Total Price<br> (in $)</th>
                                        <th  style="width: 75px; text-align: center;">Trade Term</th>
                                        {{-- <th  style="width: 75px; text-align: center;">Remarks</th> --}}
                                    </tr>
                                    @php
                                        $i =1;
                                        $totalBooking =0;
                                        $totalPrice =0;
                                    @endphp
                                    @foreach ($bookingDetails as $booking )
                                    @php
                                        $totalBooking +=$booking->booking_qty;
                                        $totalPrice +=$booking->booking_value;
                                        
                                    @endphp
                                        <tr class="text-center">
                                            <td>{{ $i++ }}</td>
                                            <td>{{ $booking->item_name??'' }}</td>
                                            <td>{{ $booking->stl_description??'' }}</td>
                                            <td>{{ $booking->construction??'' }}</td>
                                            <td>{{ $booking->size??'' }}</td>
                                            <td>{{ $booking->clr_name??'' }}</td>
                                            <td>{{ $booking->booking_qty??'' }}</td>
                                            <td>{{ $booking->unit_price??'' }}</td>
                                            <td>{{ $booking->booking_value??'' }}</td>
                                            <td>{{ $booking->bom_term??'' }}</td>
                                            {{-- <td>Remarks</td> --}}
                                           
                                        </tr>
                                    @endforeach
                                    <tr class="table-warning font-bold" >
                                        <td colspan="6" style="border: 2px solid #fff6a1;">Total</td>
                                        <td style="border: 2px solid #fff6a1;">{{ $totalBooking }}</td>
                                        <td style="border: 2px solid #fff6a1;"></td>
                                        <td style="border: 2px solid #fff6a1;text-align:right;">{{ round($totalPrice, 2) }}</td>
                                        <td colspan="2" style="border: 2px solid #fff6a1;"></td>
                                    </tr>
                                    
                                </table>
                            </div>
                        </div>
                        <br>
                        <div class="row">
                            <div class="col-sm-12">
                                <table>
                                    <tr>
                                        <td class="font-bold">Amount In Words:</td>
                                        <td >{{ convert_number_to_words(round($totalPrice, 2)) }}</td>
                                    </tr>
                                </table>
                                {{-- <h5 class="font-bold">Amount In Words: </h5> --}}
                            </div>
                        </div>
                        <br>
                        <div class="row">
                            <div class="col-sm-12 pl-custom">
                                <table>
                                    <tr>
                                        <td class="font-bold">1</td>
                                        <td class="font-bold print-padding-fix pl-custom1">Delivery Date:</td>
                                        <td class="font-bold">Start 6-Apr'19 start and complete 17-Apr.</td>
                                    </tr>
                                    <tr>
                                        <td class="font-bold">2</td>
                                        <td class="font-bold print-padding-fix pl-custom1">Mode of shipment:</td>
                                        <td>By Road/Truck.</td>
                                    </tr>
                                    <tr>
                                        <td class="font-bold">3</td>
                                        <td class="font-bold print-padding-fix pl-custom1">Order reference:</td>
                                        <td>Must mention Buyer/Order No./Style # in all correspondence documents like Proforma Invoice/Commercial Invoice etc.</td>
                                    </tr>
                                    <tr>
                                        <td class="font-bold">4</td>
                                        <td class="font-bold print-padding-fix pl-custom1">Payment term:</td>
                                        <td>By 120 days sight L/C.</td>
                                    </tr>
                                    <tr>
                                        <td class="font-bold">5</td>
                                        <td class="font-bold print-padding-fix pl-custom1">Partial Shipment :</td>
                                        <td>Allow.</td>
                                    </tr>
                                    <tr>
                                        <td class="font-bold">6</td>
                                        <td class="font-bold print-padding-fix pl-custom1">Short  / Excess Delivery:</td>
                                        <td>No Short and Excess Shipment Allow.</td>
                                    </tr>
                                    <tr>
                                        <td class="font-bold">7</td>
                                        <td class="font-bold print-padding-fix pl-custom1">P/I  to be issued to:</td>
                                        <td>Factory name and address as mentioned above.</td>
                                    </tr>
                                    <tr>
                                        <td class="font-bold">8</td>
                                        <td class="font-bold print-padding-fix pl-custom1">Quality standard:</td>
                                        <td class="font-style">As per buyer's requirement/ Standard.</td>
                                    </tr>
                                    <tr>
                                        <td class="font-bold">9</td>
                                        <td class="font-bold print-padding-fix pl-custom1">Test report:</td>
                                        <td class="font-style">Before Bulk Shipment as per H & M Test requirement Must have to sent all pass test report  from buyer's nominated lab.</td>
                                    </tr>
                                    <tr>
                                        <td class="font-bold">10</td>
                                        <td class="font-bold print-padding-fix pl-custom1">&nbsp;Sample:</td>
                                        <td class="font-style">Need PP Sample 30 yds on 24-Mar.</td>
                                    </tr>
                                    <tr>
                                        <td class="font-bold">11</td>
                                        <td class="font-bold print-padding-fix pl-custom1">&nbsp;Shipping advise:</td>
                                        <td>Provide shipping advice containing shipped quantity break down/vessel details/B/L#/Container# /carton number							
                                            Very next day of the shipment (In case AIR SHIPMENT should send earlier).</td>
                                    </tr>
                                    <tr>
                                        <td class="font-bold">12</td>
                                        <td class="font-bold print-padding-fix pl-custom1">&nbsp;Shipping doxs:</td>
                                        <td>Besides of L/C terms, please send invoice/packing list/bill of lading by e-mail attachement by next day of the							
                                            shipment effected.</td>
                                    </tr>
                                    <tr>
                                        <td class="font-bold">13</td>
                                        <td class="font-bold print-padding-fix pl-custom1">&nbsp;Inspection Report:</td>
                                        <td class="font-style">Supplier must have to provide 100% Fabrics inspection report and Guarantee letter.</td>
                                    </tr>
                                    <tr>
                                        <td class="font-bold">14</td>
                                        <td class="font-bold print-padding-fix pl-custom1">&nbsp;Responsibility:</td>
                                        <td>Supplier will be fully responsible if we found any quality issues during garment production.</td>
                                    </tr>
                                    
                                </table>
                                
                                
                            </div>
                        </div>
                        <br>
                        <div class="row">
                            <div class="col-sm-12">
                                <h5> <span class="font-bold">Authorized Signature</span><br> {{ Auth::user()->name }}</h5>
                            </div>
                        </div>
                        
                        

                        
            </div>
        </div>
    </div> 
</div>       

@push('js')
    <script>
        $('#excel').click(function(){
          var url='data:application/vnd.ms-excel,' + encodeURIComponent($('#PrintArea').html())
          location.href=url;
          return false;
 
        });
    </script>
@endpush
@endsection