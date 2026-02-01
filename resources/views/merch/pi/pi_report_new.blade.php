@php
    $layout = 'merch.layout';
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

    @media print {
        #PrintArea {
            zoom: 85% !important;
            max-width: 200mm !important;
            margin: 0 auto !important;
            padding: 0 5mm !important;
        }
        .table th, .table td {
            font-size: 10.5px !important;
            padding: 5px 3px !important;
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
                    <a href="#"> PI </a>
                </li>
                <li class="active"> PI Report </li>
                <li class="top-nav-btn">
                    <button type="button" onclick="printReport()" class="inline btn btn-warning btn-sm"
                        title="Print">
                        <i class="fa fa-print"></i>
                    </button>
                    {{-- <button type="button" class="btn btn-success" onclick="generatePDF()">
                        <i class="fas fa-file-pdf"></i> Download PDF
                    </button> --}}
                    <a class="inline btn btn-danger btn-sm"
                        href="/merch/proforma_invoice/pi_report_new/{{$piMaster->id}}?export=pdf" data-toggle="tooltip"
                        data-placement="top" title="" data-original-title="Pdf Download" target="_blank">
                        <i class="fa fa-file-pdf-o"></i>
                    </a>
                </li>

            </ul><!-- /.breadcrumb -->

        </div>

        <pi-view 
            :master_data="{{ json_encode($piMaster) }}"
            :details_data_meta_first="{{ json_encode($piDetailsMetaFirst) }}"
            :data="{{ json_encode($_data) }}"
            :terms="{{ json_encode($supplierTerms) }}"
            :request="{{ json_encode(request()->all()) }}"></pi-view>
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

function generatePDF() {
    const { jsPDF } = window.jspdf;
    const doc = new jsPDF('p', 'mm', 'a4');

    const element = document.getElementById('PrintArea');

    // Save original styles
    const originalZoom = document.body.style.zoom || '';
    const originalMargin = element.style.margin || '';
    const originalPadding = element.style.padding || '';
    const originalMaxWidth = element.style.maxWidth || '';

    // Apply zoom out + narrow margins for perfect fit
    document.body.style.zoom = "85%";           // Slight zoom out to reduce width
    element.style.margin = "0 auto";            // Center content
    element.style.padding = "0 5mm";            // Very narrow side padding
    element.style.maxWidth = "200mm";           // Slightly less than A4 width

    doc.html(element, {
        callback: function (doc) {
            // Restore original styles
            document.body.style.zoom = originalZoom;
            element.style.margin = originalMargin;
            element.style.padding = originalPadding;
            element.style.maxWidth = originalMaxWidth;

            // Add page numbers (optional)
            const pageCount = doc.internal.getNumberOfPages();
            for (let i = 1; i <= pageCount; i++) {
                doc.setPage(i);
                doc.setFontSize(9);
                doc.text('Page ' + i + ' of ' + pageCount, 105, 290, { align: 'center' });
            }

            const fileName = 'PI-' + '{{ $master_data->pi_no ?? "Report" }}' + '.pdf';
            doc.save(fileName);
        },
        margin: [8, 6, 10, 6],              // top, left, bottom, right — narrower sides
        autoPaging: 'text',
        width: 198,                         // 210mm - 12mm total side margins
        windowWidth: 900,                   // Safe width to avoid overflow
        html2canvas: {
            scale: 0.28                     // High quality, sharp text
        }
    });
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
