@extends('merch.layout')
@section('title', 'Booking Report')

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
    .font-style-red{
        font-weight: 600;
        font-size: 12px;
        color: red;
    }

    .font-style-bold{
        font-weight: 600;
        font-size: 12px;

    }

    .font-style-regular{
        font-size: 12px;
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
    .terms_conditions h1,
    .terms_conditions h2,
    .terms_conditions h3,
    .terms_conditions h4,
    .terms_conditions h5,
    .terms_conditions h6
    {font-weight: bold !important;}

    .terms_conditions{
        font-size: 14px;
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

@section('main-content')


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
                    <button type="button" onclick="location.href='/merch/order_po_booking'"
                        class="inline btn btn-primary btn-sm" title="Booking List">
                        <i class="fa fa-list"></i>
                    </button>
                    <button type="button" onclick="printReport()" class="inline btn btn-warning btn-sm"
                        title="Print">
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
                            <div class="col-sm-12 text-center page-header" style="margin-bottom: 15px;position: relative;">
                                <div style="position: absolute;top:25px;left:15px;">
                                    <img src="{{ asset($bookingDetails[0]->hr_unit_logo) }}" alt="{{ $bookingDetails[0]->hr_unit_name }}" style="max-height:70px;" />
                                </div>
                                <table class="table table-borderless">
                                    <tr>
                                        <td style="text-align:center;"><h3 style="margin:0;text-align:center;font-weight:600">{{ $bookingDetails[0]->hr_unit_name??'' }}</h3></td></tr>
                                    <tr><td style="text-align:center;"><h6 style="margin:0;text-align:center;font-weight:600">
                                        {{ $bookingDetails[0]->hr_unit_address??'' }} </h6></tr>
                                    <tr><td style="text-align:center;"><h6 style="margin:0;text-align:center;font-weight:600"> Email:
                                        support@mbmdhaka.com.com ; Tel : {{ $bookingDetails[0]->hr_unit_telephone??'' }}
                                    </h6></td></tr>
                                </table>

                            </div>
                        </div>
                        <br>
                        <br>
                        <div class="row fs-10">
                            <div class="col-md-12">
                                <table class="table table-bordered" style="width:100%;">
                                    <tr>
                                        <td><b>To:</b></td>
                                        <td>{{ $bookingDetails[0]->sup_name??'' }}</td>
                                        <td><b>Date:</b></td>
                                        <td>{{ date('d-M-y') }}</td>
                                    </tr>
                                    <tr>
                                        <td><b>Attn:</b></td>
                                        <td>{{ $bookingDetails[0]->scp_details??'' }}</td>
                                        <td><b>Ref No:</b></td>
                                        <td>{{ $bookingDetails[0]->mr_booking_id??'' }}</td>
                                    </tr>
                                    <tr>
                                        <td><b>From:</b></td>
                                        <td>{{ ucfirst($userName) }}</td>
                                        <td><b>Buyer:</b></td>
                                        <td>{{ $bookingDetails[0]->b_name??'' }}</td>
                                    </tr>
                                    <tr>
                                        <td><b>Wash:</b></td>
                                        <td>{{ $styleWash }}</td>
                                        <td></td>
                                        <td></td>
                                    </tr>
                                </table>
                            </div>
                        </div>

                        <br>
                        <div class="row fs-10">
                            <div class="col-sm-12">
                                <table class="table table-bordered" border="1">
                                    <tr class="text-center">
                                        <th width="10" style="font-weight: bold; ">SL</th>
                                        <th width="100" style="font-weight: bold; ">Order No</th>
                                        <th width="100" style="font-weight: bold; ">Item</th>
                                        <th width="150" style="font-weight: bold; ">Style Ref</th>
                                        <th width="100" style=" font-weight: bold;">Description</th>
                                        <th>Construction</th>
                                        <th>UOM</th>
                                        <th>Cuttable Width</th>
                                        <th style="text-align: center;">GMT Color Code</th>
                                        <th style=" text-align: center;">Booking qty<br> (in
                                            {{ $bookingDetails[0]->uom??'' }})</th>
                                        {{-- <th style="text-align: center;">Order Qty</th> --}}
                                        {{-- <th  style="width: 75px; text-align: center;">Price/Unit<br> (in {{ $currency??'' }})
                                        </th>
                                        <th style="width: 75px; text-align: center;">Total Price<br> (in
                                            {{ $currency??'' }})</th> --}}
                                        <th style="text-align: center;">Trade Term</th>
                                        {{-- <th  style="width: 75px; text-align: center;">Remarks</th> --}}
                                    </tr>
                                    @php
                                    $i =1;
                                    @endphp
                                    @foreach ($bookingDetails as $booking )
                                        @if(count($getDetails) > 0)
                                        @php $j =1; @endphp
                                        @foreach($getDetails as $details)
                                        <tr class="text-center">
                                            <td>{{ $j++ }}</td>
                                            @php
                                                // dd($booking);
                                            @endphp
                                            <td>{{ $booking->order_code??'' }}</td>
                                            <td>{{ $booking->item_name??'' }}</td>
                                            <td>{{ $booking->stl_no??'' }}</td>
                                            <td>{{ $booking->stl_description??'' }}</td>
                                            <td>{{ $booking->construction??'' }}</td>
                                            <td>{{ $booking->uom??'' }}</td>
                                            <td>
                                                @if($details->tex_id != '')
                                                {{ $getTex[$details->tex_id]->tex_name??'' }} - 
                                                {{ $getTex[$details->tex_id]->length??'' }}
                                                @else
                                                {{ $size[$details->size_id]->mr_product_pallete_name??'' }}
                                                @endif
                                            </td>
                                            <td>{{ $color[$details->crl_id]->clr_name??'' }}</td>
                                            <td>{{ $details->qty??0 }}</td>
                                            {{-- <td>{{ $booking->order_qty??'' }}</td> --}}
                                            {{-- <td>{{ $booking->booking_unit_price??'' }}</td>
                                            <td>{{ $booking->booking_value??'' }}</td> --}}
                                            <td>{{ $booking->bom_term??'' }}</td>
                                            {{-- <td>Remarks</td> --}}
                                        </tr>
                                        @endforeach
                                        @else
                                        <tr class="text-center">
                                            <td>{{ $i++ }}</td>
                                            @php
                                                // dd($booking);
                                            @endphp
                                            <td>{{ $booking->order_code??'' }}</td>
                                            <td>{{ $booking->item_name??'' }}</td>
                                            <td>{{ $booking->stl_no??'' }}</td>
                                            <td>{{ $booking->stl_description??'' }}</td>
                                            <td>{{ $booking->construction??'' }}</td>
                                            <td>{{ $booking->uom??'' }}</td>
                                            <td>{{ $booking->tex_count??'' }}-<br>{{ $booking->size??'' }}</td>
                                            <td>{{ $booking->clr_name??'' }}</td>
                                            <td>{{ $booking->booking_qty??'' }}</td>
                                            {{-- <td>{{ $booking->order_qty??'' }}</td> --}}
                                            {{-- <td>{{ $booking->booking_unit_price??'' }}</td>
                                            <td>{{ $booking->booking_value??'' }}</td> --}}
                                            <td>{{ $booking->bom_term??'' }}</td>
                                            {{-- <td>Remarks</td> --}}
                                        </tr>
                                        @endif
                                    @endforeach

                                    <tr class="font-bold text-center">
                                        <td colspan="9" class="text-right">Total</td>
                                        <td>{{ $totalBooking }}</td>
                                        <td></td>
                                        {{-- <td style="border: 2px solid #fff6a1;">{{ $cuSymbol.' '.round($totalPrice, 2) }}
                                        </td> --}}
                                        {{-- <td colspan="2" style="border: 2px solid #fff6a1;"></td> --}}
                                    </tr>

                                </table>
                            </div>
                        </div>
                        <br>
                        <div class="row fs-10 terms_conditions">
                            @if (!empty($bookingTerms))
                                <div class="col-sm-12 pl-custom px-3">
                                    {!! $bookingTerms !!}
                                </div>
                            @else
                            <div class="col-sm-12">
                                <table>
                                    <tr>
                                        <td class="font-style-red" style="font-size: 14px !important;">
                                            No booking terms added for supplier
                                            {{ strtoupper($bookingDetails[0]->sup_name)??'' }}. To add booking terms; browse
                                            setup->Booking Terms.
                                        </td>
                                    </tr>
                                </table>
                            </div>
                            @endif
                            {{-- @if(count($bookingTerms) >0)
                            <div class="col-sm-12 pl-custom">
                                @php
                                $i=2;
                                @endphp
                                <table class="table table-borderless">
                                    <tbody>
                                        <tr>
                                            <td class="font-bold" style="font-weight:bold;" width="5%">1.</td>
                                            <td class="font-bold" style="font-weight:bold;">Delivery Date</td>
                                            <td class="font-bold" style="font-weight:bold;">&nbsp;:&nbsp;&nbsp;{{ $bookingDetails[0]->delivery_date }}</td>
                                        </tr>
                                        @foreach ($bookingTerms as $term )
                                        <tr>
                                            <td class="font-bold" style="font-weight:bold;">{{ $i++ }}.</td>
                                            <td class="font-bold print-padding-fix pl-custom1" style="font-weight:bold;">{{ $term->term_title }}</td>
                                            <td @if ($term->status == 2)
                                                class="font-style-red"
                                                @elseif($term->status == 1)
                                                class="font-style-bold"
                                                @else
                                                class="font-style-regular"
                                                @endif style="@if($term->status == 2) {{ 'text-color:red;' }} @elseif($term->status == 1) {{ 'font-weight:bold;' }} @else {{ 'font-weight:normal;' }} @endif text-align:justify;">&nbsp;:&nbsp;&nbsp;{{$term->term_details }}.</td>
                                        </tr>
                                        @endforeach
                                    </tbody>

                                </table>


                            </div>
                            @else
                            <div class="col-sm-12">
                                <table>
                                    <tr>
                                        <td class="font-style-red" style="font-size: 14px !important;">
                                            No boking terms added for supplier
                                            {{ strtoupper($bookingDetails[0]->sup_name)??'' }}. To add booking terms; browse
                                            setup->Booking Terms.
                                        </td>
                                    </tr>
                                </table>
                            </div>
                            @endif --}}
                        </div>
                        <br>
                        <div class="row fs-10">
                            <div class="col-sm-12">
                                <h5> <span class="font-bold">Authorized Signature</span><br> {{ ucfirst($userName) }}</h5>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>


@endsection

@push('js')
<script src="{{ asset('assets/js/simple-print.min.js') }}"></script>
<script type="text/javascript">
$('.terms_conditions table').addClass('table table-borderless');
$('#excel').click(function(){
    var url='data:application/vnd.ms-excel,' + encodeURIComponent($('#PrintArea').html())
    location.href=url;
    return false;

});
function printReport() {
    var base_url = window.location.origin;
    var print = new SimplePrint({
        styles: [
            base_url + "/assets/css/bootstrap-5-2-0.css",
            base_url + "/assets/css/print/merch/custom-print.css",
        ],
    });

    print.render(document.getElementById("PrintArea"));
}
</script>
@endpush
