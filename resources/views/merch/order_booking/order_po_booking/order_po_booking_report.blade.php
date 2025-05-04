@php
    if ($view_type == 'commercial_view'){
        $layout = 'commercial.layout';
    }elseif ($view_type == 'store_view'){
        $layout = 'store_inventory.layout';
    }else{
        $layout = 'merch.layout';
    }
@endphp
 <!-- Add in <head> -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Add before </body> -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    {{-- <link href="{{ asset('assets/css/bootstrap-5-2-0.css') }}" rel="stylesheet">
    <script src="{{ asset('assets/js/bootstrap.min.js') }}"></script> --}}
@extends($layout)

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
    #reportDetailsSupllyer{
        display: none;
    }
    .switch {
    position: relative;
    display: inline-block;
    width: 50px;
    height: 24px;
    }

    .switch input {
    opacity: 0;
    width: 0;
    height: 0;
    }

    .slider {
    position: absolute;
    cursor: pointer;
    top: 0; left: 0;
    right: 0; bottom: 0;
    background-color: #ccc;
    transition: .4s;
    border-radius: 24px;
    }

    .slider:before {
    position: absolute;
    content: "";
    height: 18px;
    width: 18px;
    left: 3px;
    bottom: 3px;
    background-color: white;
    transition: .4s;
    border-radius: 50%;
    }

    input:checked + .slider {
    background-color: #0db5c8;
    }

    input:checked + .slider:before {
    transform: translateX(26px);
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
                    <a href="#"> Order Booking </a>
                </li>
                <li class="active"> Booking Report </li>
                <li class="top-nav-btn">
                    @if (auth()->user()->canany(['Create Booking', 'Manage Booking']))
                    <a type="button" class="btn btn-primary las la-plus"
                        href="{{ url('merch/order-booking/create') }}" data-toggle="tooltip"
                        data-placement="bottom" title="Create Booking" style="font-size:17px; "></a>
                    @endif
                    @if (auth()->user()->canany(['Create PI', 'Manage PI']))
                    <a type="button" class="btn las la-exchange-alt"
                        href="{{ url('merch/pi/create?booking_no='.$booking_id) }}" data-toggle="tooltip"
                        data-placement="bottom" title="Convert To PI" style="font-size:17px;background:#607d8b;color:white; "></a>

                        <button type="button" onclick="location.href='/merch/order_po_booking'"
                        class="inline btn btn-success btn-sm" title="Booking List">
                        <i class="fa fa-list"></i>
                    </button>
                    @endif

                    <?php $supplierArray = [20, 56, 787];?>
                    @if (in_array($bookingMaster[0]->mr_supplier_sup_id, $supplierArray) && $reportType == 'Thread')
                        <button type="button" onclick="printReports(1)" class="btn btn-warning btn-sm" title="Print">
                            <i class="fa fa-print"></i>
                        </button>

                        <button type="button" onclick="printReports(2)" class="inline btn btn-danger btn-sm" title="PDF">
                            <i class="fa fa-file-pdf-o"></i>
                        </button>
                    @else
                        <button type="button" onclick="printReport1()" class="btn btn-warning btn-sm" title="Print">
                            <i class="fa fa-print"></i>
                        </button>
                        <a class="inline btn btn-danger btn-sm"
                            href="/merch/order_po_booking/booking_report/{{$booking_id}}?export=pdf" data-toggle="tooltip"
                            data-placement="top" title="" data-original-title="Pdf Download" target="_blank">
                            <i class="fa fa-file-pdf-o"></i>
                        </a>

                    @endif

                    {{-- <button type="button" onclick="printReports(1)" class="btn btn-warning btn-sm" title="Print">
                        <i class="fa fa-print"></i>
                    </button>

                    <button type="button" onclick="printReports(2)" class="inline btn btn-danger btn-sm" title="PDF">
                        <i class="fa fa-file-pdf-o"></i>
                    </button>

                    <button type="button" onclick="printReports(3)" class="inline btn btn-info btn-sm" title="Excel">
                        <i class="fa fa-file-excel-o"></i>
                    </button> --}}


                    {{-- <a class="inline btn btn-danger btn-sm" href="{{ route('order-po-booking-report', ['bookingId' => $bookingMaster[0]->mr_booking_id,  'type' => 'pdf'] ) }}" data-toggle="tooltip" data-placement="top" title="Click To Download PDF" target="_blank" href="#"><i class="fa fa-file-pdf-o"></i></a> --}}
                    {{-- <a class="inline btn btn-danger btn-sm"
                        href="/merch/order_po_booking/booking_report/{{$booking_id}}?export=pdf" data-toggle="tooltip"
                        data-placement="top" title="" data-original-title="Pdf Download" target="_blank">
                        <i class="fa fa-file-pdf-o"></i>
                    </a> --}}
                    {{-- <a class="inline btn btn-danger btn-sm"
                        href="/merch/order_po_booking/booking_report/{{$booking_id}}?export=pdf" data-toggle="tooltip"
                        data-placement="top" title="" data-original-title="Pdf Download" target="_blank">
                        <i class="fa fa-file-pdf-o"></i>
                        </a> --}}
                    @if ($reportType == 'Zipper')
                        <a class="inline btn btn-info btn-sm"
                        href="/merch/order_po_booking/booking_report/{{$booking_id}}?export=mesaurementExcel" data-toggle="tooltip"
                        data-placement="top" title="" data-original-title="Mesurement Wise Excel" target="_blank">
                        <i class="fa fa-file-excel-o"></i>
                        </a>
                    @elseif ($reportType == 'Thread')
                        @if (in_array($bookingMaster[0]->mr_supplier_sup_id, $supplierArray))
                            <button type="button" onclick="printReports(3)" class="inline btn btn-info btn-sm" title="Excel">
                                <i class="fa fa-file-excel-o"></i>
                            </button>
                        @else
                            <a class="inline btn btn-info btn-sm"
                                href="/merch/order_po_booking/booking_report/{{$booking_id}}?export=thread" data-toggle="tooltip"
                                data-placement="top" title="" data-original-title="Mesurement Wise Excel" target="_blank">
                                <i class="fa fa-file-excel-o"></i>
                                </a>
                        @endif
                    @else
                    <!-- <button type="button" onclick="excelDownload()" class="inline btn btn-success btn-sm"
                    data-toggle="tooltip"
                    data-placement="top" title="" data-original-title="Order Po Booking" target="_blank">
                        <i class="fa fa-file-excel-o"></i>
                    </button> -->
                    <a class="inline btn btn-info btn-sm"
                        href="/merch/order_po_booking/booking_report/{{$booking_id}}?export=other" data-toggle="tooltip"
                        data-placement="top" title="" data-original-title="Mesurement Wise Excel" target="_blank">
                        <i class="fa fa-file-excel-o"></i>
                        </a>
                    @endif


                    {{--<a class="inline btn btn-success btn-sm" href="{{ route('order-po-booking-report', ['bookingId' => $bookingMaster[0]->mr_booking_id,  'type' => 'excel'] )  }}" data-toggle="tooltip" data-placement="top" title="Click To Download Excel" target="_blank" href="#"><i class="fa fa-file-excel-o"></i></a> --}}



                    {{-- <button type="button"  id="excel"  class="showprint inline btn btn-success btn-sm" title="Excel"><i class="fa fa-file-excel-o" style="font-size:14px"></i>
                   </button> --}}
                </li>

            </ul><!-- /.breadcrumb -->

        </div>

        <!-- Modal HTML -->
        <div class="modal fade" id="printModals" tabindex="-1" aria-labelledby="printModalLabel" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header btn btn-primary">
                    <h5 class="modal-title" id="printModalLabel">Print Preview</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body justify-content-center align-items-center" style="text-align: center;">
                        <div class="d-flex justify-content-center align-items-center" style="gap: 20px; margin: 20px 0;">
                            <div class="d-flex align-items-center" style="gap: 10px;">
                                <span style="font-size: 1.1rem;">Download Supplier Format</span>
                                <label class="switch mb-0">
                                    <input type="checkbox" id="toggleSupplier" onchange="toggleSupplierSection()">
                                    <span class="slider round"></span>
                                </label>
                                <input id="byttonType" type="hidden" >

                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-danger" onclick="closeModal()">Close</button>
                    <button type="button" class="btn btn-primary" onclick="printReport()">OK</button>
                    </div>
                </div>
            </div>
        </div>




            <div class="row">
                <div class="col-12">
                    <div class="panel">
                        <div class="panel-body" id="PrintArea">
                            <div class="row">
                                <div class="col-sm-12 text-center page-header" style="margin-bottom: 15px;position: relative;">
                                    <div style="position: absolute;top:25px;left:15px;">
                                        <img src="{{ asset($bookingMaster[0]->hr_unit_logo) }}" alt="{{ $bookingMaster[0]->hr_unit_name }}" style="max-height:70px;" />
                                    </div>
                                    <table class="table table-borderless" >
                                        <tr>
                                            <td style="text-align:center;"><h3 style="margin:0;text-align:center;font-weight:600">{{ $bookingMaster[0]->hr_unit_name??'' }}</h3></td></tr>
                                        <tr><td style="text-align:center;"><h6 style="margin:0;text-align:center;font-weight:600">
                                            {{ $bookingMaster[0]->hr_unit_address??'' }} </h6></tr>
                                        <tr><td style="text-align:center;"><h6 style="margin:0;text-align:center;font-weight:600"> Email:
                                            support@mbmdhaka.com.com ; Tel : {{ $bookingMaster[0]->hr_unit_telephone??'' }}
                                        </h6></td></tr>
                                    </table>

                                </div>
                            </div>

                            <div class="row" id="printArea">
                            <div class="col-12">{!! $bookingMasterInformation !!}</div>
                            <div class="col-12" id='reportDetails'>{!! $reportDetails !!}</div>
                            <div class="col-12" id='reportDetailsSupllyer'>{!! $reportDetailsSupllyer !!}</div>
                            </div>

                            @if ($bookingMaster[0]->remarks != '')
                            <div class="row">
                                <h6 class="p-3" style="font-size: 14px !important; font-weight:700 !important;">Remarks: {{$bookingMaster[0]->remarks}}</h6>
                            </div>
                            @endif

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
                                                No terms & conditions added for supplier
                                                {{ strtoupper($bookingMaster[0]->sup_name)??'' }}. To add booking terms; browse
                                                setup->Supplier.
                                            </td>
                                        </tr>
                                    </table>
                                </div>
                                @endif

                            </div>
                            <br>
                            <div class="row fs-10">
                                <div class="col-sm-12">
                                    <h6> <span class="font-bold">Authorized Signature</span><br> {{ ucfirst($userName) }}</h6>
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

function printReports(e) {
    document.getElementById('byttonType').value = e;
    const myModal = new bootstrap.Modal(document.getElementById('printModals'));
    myModal.show();
}

function toggleSupplierSection() {
    const isChecked = document.getElementById('toggleSupplier').checked;
    document.getElementById('reportDetails').style.display = isChecked ? 'none' : 'block';
    document.getElementById('reportDetailsSupllyer').style.display = isChecked ? 'block' : 'none';
}
function showHidden() {
    const type = document.getElementById('printType').value;

    if (type === 'summary') {
        document.getElementById('reportDetailsSupllyer').style.display = 'block';
        document.getElementById('reportDetails').style.display = 'none';
    } else {
        document.getElementById('reportDetails').style.display = 'block';
        document.getElementById('reportDetailsSupllyer').style.display = 'none';
    }
}
function closeModal() {
    const modalElement = document.getElementById('printModals');
    const modalInstance = bootstrap.Modal.getInstance(modalElement) || new bootstrap.Modal(modalElement);
    document.getElementById('reportDetails').style.display = 'block';
    document.getElementById('reportDetailsSupllyer').style.display = 'none';
    document.getElementById('toggleSupplier').checked = false;
    modalInstance.hide();
}
function submitPrint() {
    // Close modal
    const modalElement = document.getElementById('printModals');
    const modalInstance = bootstrap.Modal.getInstance(modalElement) || new bootstrap.Modal(modalElement);
    modalInstance.hide();
    const byttonType = document.getElementById('byttonType').value;
    // alert();
    if(byttonType === 1){
         // Redirect to preview/print route with parameter
        window.open(`/print-preview?type=${type}`, '_blank');
    }else if (byttonType === 2){
        const supplySend = document.getElementById('supplyToggle').checked;
        const supplyStatus = supplySend ? 1 : 0;
        const bookingId = "{{ $booking_id }}"; // Blade variable
        const url = `/merch/order_po_booking/booking_report/${bookingId}?export=thread&supply_send=${supplyStatus}`;
        window.open(url, '_blank');
    }else if (byttonType === 3){
        const supplySend = document.getElementById('pdfSupplyToggle').checked ? 1 : 0;
        const bookingId = "{{ $booking_id }}";
        const url = `/merch/order_po_booking/booking_report/${bookingId}?export=pdf&supply_send=${supplySend}`;
        window.open(url, '_blank');
    }

}

function printReport() {
    const byttonType = document.getElementById('byttonType').value;
    // alert(byttonType);
    if (byttonType == 1) {
        printReport1();
    }
    else if (byttonType == 3) {
        const supplySend = document.getElementById('toggleSupplier')?.checked;
        const supplyStatus = supplySend ? 1 : 0;
        const bookingId = "{{ $booking_id }}";
        const url = `/merch/order_po_booking/booking_report/${bookingId}?export=thread&supply_send=${supplyStatus}`;
        window.open(url, '_blank');
    }
    else if (byttonType == 2) {
        const supplySend = document.getElementById('toggleSupplier')?.checked;
        const supplyStatus = supplySend ? 1 : 0;
        const bookingId = "{{ $booking_id }}";
        const url = `/merch/order_po_booking/booking_report/${bookingId}?export=pdf&supply_send=${supplyStatus}`;
        window.open(url, '_blank');
    }
}


function printReport1() {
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

</script>
@endpush
