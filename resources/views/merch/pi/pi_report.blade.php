@php
    if ($view_type == 'commercial_view'){
        $layout = 'commercial.layout';
    }elseif ($view_type == 'store_view'){
        $layout = 'store_inventory.layout';
    }else{
        $layout = 'merch.layout';
    }
@endphp

@extends($layout)

@section('title', 'Pi Report')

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
                    <a href="#"> PI </a>
                </li>
                <li class="active"> PI Report </li>
                <li class="top-nav-btn">
                    {{-- <a type="button" class="btn btn-primary las la-plus"
                        href="{{ url('merch/order-booking/create') }}" data-toggle="tooltip"
                        data-placement="bottom" title="Create Booking" style="font-size:17px; "></a>

                    <a type="button" class="btn las la-exchange-alt"
                        href="{{ url('merch/pi/create?booking_no='.$booking_id) }}" data-toggle="tooltip"
                        data-placement="bottom" title="Convert To PI" style="font-size:17px;background:#607d8b;color:white; "></a>

                        <button type="button" onclick="location.href='/merch/order_po_booking'"
                        class="inline btn btn-success btn-sm" title="Booking List">
                        <i class="fa fa-list"></i>
                    </button> --}}
                    <button type="button" onclick="printReport()" class="inline btn btn-warning btn-sm"
                        title="Print">
                        <i class="fa fa-print"></i>
                    </button>
                    {{-- <a class="inline btn btn-danger btn-sm" href="{{ route('order-po-booking-report', ['bookingId' => $pIMaster->first()->mr_booking_id,  'type' => 'pdf'] ) }}" data-toggle="tooltip" data-placement="top" title="Click To Download PDF" target="_blank" href="#"><i class="fa fa-file-pdf-o"></i></a> --}}
                    {{-- <a class="inline btn btn-danger btn-sm"
                        href="/merch/order_po_booking/booking_report/{{$booking_id}}?export=pdf" data-toggle="tooltip"
                        data-placement="top" title="" data-original-title="Pdf Download" target="_blank">
                        <i class="fa fa-file-pdf-o"></i>
                    </a> --}}
                    <a class="inline btn btn-danger btn-sm"
                        href="/merch/proforma_invoice/pi_report/{{$pi_id}}?export=pdf" data-toggle="tooltip"
                        data-placement="top" title="" data-original-title="Pdf Download" target="_blank">
                        <i class="fa fa-file-pdf-o"></i>
                        </a>
                    {{-- @if ($reportType == 'Zipper')



                        <a class="inline btn btn-info btn-sm"
                        href="/merch/order_po_booking/booking_report/{{$booking_id}}?export=mesaurementExcel" data-toggle="tooltip"
                        data-placement="top" title="" data-original-title="Mesurement Wise Excel" target="_blank">
                        <i class="fa fa-file-excel-o"></i>
                        </a>
                    @elseif ($reportType == 'Thread')
                    <a class="inline btn btn-info btn-sm"
                        href="/merch/order_po_booking/booking_report/{{$booking_id}}?export=excel" data-toggle="tooltip"
                        data-placement="top" title="" data-original-title="Mesurement Wise Excel" target="_blank">
                        <i class="fa fa-file-excel-o"></i>
                        </a>
                    @else
                    <button type="button" onclick="excelDownload()" class="inline btn btn-success btn-sm"
                    data-toggle="tooltip"
                    data-placement="top" title="" data-original-title="Order Po Booking" target="_blank">
                        <i class="fa fa-file-excel-o"></i>
                    </button>
                    @endif --}}


                    {{--<a class="inline btn btn-success btn-sm" href="{{ route('order-po-booking-report', ['bookingId' => $pIMaster->first()->mr_booking_id,  'type' => 'excel'] )  }}" data-toggle="tooltip" data-placement="top" title="Click To Download Excel" target="_blank" href="#"><i class="fa fa-file-excel-o"></i></a> --}}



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
                                    <img src="{{ asset($pIMaster->first()->hr_unit_logo) }}" alt="{{ $pIMaster->first()->hr_unit_name }}" style="max-height:70px;" />
                                </div>
                                <table class="table table-borderless" >
                                    <tr>
                                        <td style="text-align:center;"><h3 style="margin:0;text-align:center;font-weight:600">{{ $pIMaster->first()->hr_unit_name??'' }}</h3></td></tr>
                                    <tr><td style="text-align:center;"><h6 style="margin:0;text-align:center;font-weight:600">
                                        {{ $pIMaster->first()->hr_unit_address??'' }} </h6></tr>
                                    <tr><td style="text-align:center;"><h6 style="margin:0;text-align:center;font-weight:600"> Email:
                                        support@mbmdhaka.com.com ; Tel : {{ $pIMaster->first()->hr_unit_telephone??'' }}
                                    </h6></td></tr>
                                </table>

                            </div>
                        </div>

						 <div class="row" >
                        <div class="col-12">{!! $pIMasterInformation !!}</div>
                        @if($pIMaster->first()->block_status==0)
                            <div class="col-12">{!! $reportDetails !!}</div>
                        @else
                        <div class="col-12">
                            <b>CHILD PI INFORMATION :</b>
                            <table class="table table-bordered table-sm" style="text-align: center">
                                <thead>
                                    <tr>
                                        <th scope="col">SL</th>
                                        <th scope="col">PI NO</th>
                                        <th scope="col">PI QTY</th>
                                        <th scope="col">PI Value</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @if ($block_child_pi->count()==0)
                                    <tr>
                                        <th colspan="4" scope="row">No Data Found</th>
                                        
                                    </tr>
                                    @else
                                    @php
                                        $sl_no = 0;
                                    @endphp
                                    @foreach ($block_child_pi as $block_pi)
                                        <tr>
                                            <th scope="row">{{ ++$sl_no }}</th>
                                            <td>{{ $block_pi->pi_no }}</td>
                                            <td>{{ $block_pi->total_pi_qty }}</td>
                                            <td>{{ $block_pi->total_pi_value }}</td>
                                        </tr>
                                    @endforeach
                                    @endif
                                    
                                </tbody>
                            </table>
                        </div>
                        @endif
                        </div>

                        @if ($pIMaster->first()->remarks != '')
                        <div class="row">
                            <h6 class="p-3" style="font-size: 14px !important; font-weight:700 !important;">Remarks: {{$pIMaster->first()->remarks}}</h6>
                        </div>
                        @endif
                        <div class="row">
                            <div class="col-12">{!! $supplierTerms !!}</div>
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

function excelDownload() {
    var result =
                "data:application/vnd.ms-excel," +
                encodeURIComponent($("#printArea").html());
            var link = document.createElement("a");
            document.body.appendChild(link);
            link.download = "order_po_booking.xlsx"; //You need to change file_name here.
            link.href = result;
            link.click();

        }

    $(document).on('click', '.pi_order', function() {
        $("#audit-modal-body").html('<div class="loading-select left"><img src="{{ asset("images/loader.gif")}}" /></div>');
        
        $("#audit-modal").modal('show')

        // $.notify("Requesting to the server ...", "info");
        $.ajax({
            url: "/commercial/import/pi/order-item-costing",
            type: 'GET',
            // Fetch the stored token from localStorage and set in the header
            headers: {'X-CSRF-TOKEN': '{{ csrf_token() }}'},
            data: { pi_details_id: $(this).attr('data-pi-id') },
            success: function( data, textStatus, jqXHR ) {
                if (textStatus == 'success') {
                    // $.notify(data.message, data.status)

                    let _data = data.data

                    //$("#audit-modal-body").html('<table class="table table-bordered"><thead><tr><th>PI</th><th>Item</th><th>PI UOM</th><th>PI Unit Price</th><th>PI Qty.</th><th>Order</th><th>Order Qty.</th><th>Unit Consumption</th><th>Costing Qty.</th><th>Costing Price</th><th>Costing UOM</th></tr></thead><tbody><tr><td>'+_data.pi_no+'</td><td>'+_data.item+'</td><td>'+_data.pi_uom+'</td><td>'+_data.pi_unit_price+'</td><td>'+_data.pi_qty+'</td><td>'+_data.order+'</td><td>'+_data.order_qty+'</td><td>'+_data.unit_consumption+'</td><td>'+_data.costing_qty+'</td><td>'+_data.costing_price+'</td><td>'+_data.costing_uom+'</td></tr></tbody><table>');

                    $("#audit-modal-body").html('<table class="table table-bordered"><thead><tr><th>Item</th><th>Order</th><th>Order Qty.</th><th>Costing Consumption</th><th>Costing Price</th><th>Booking Qty.</th><th>Booking Consumption</th><th>Booking Price</th><th>UOM</th></tr></thead><tbody><tr><td>'+_data.item+'</td><td>'+_data.order+'</td><td>'+_data.order_qty+'</td><td>'+_data.unit_consumption+'</td><td>'+_data.costing_price+'</td><td>'+_data.booking_qty+'</td><td>'+_data.booking_consumption+'</td><td>'+_data.booking_unit_price+'</td><td>'+_data.costing_uom+'</td></tr></tbody><table>');

                    
                }
            },
            error: function( jqXHR, textStatus, errorThrown ) {
                if (textStatus == 'error') {
                    let errorResponse = jQuery.parseJSON(jqXHR.responseText)
                    $.notify(errorResponse.message, errorResponse.status)
                }
            }
        });
    });

    $(document).on('click', '.close-modal', function () {
        let targetId = $(this).attr('data-target');

        $(`#${targetId}`).modal('hide');
    });
</script>
@endpush
