@extends('pms.backend.layouts.master-layout')

@section('title', config('app.name', 'laravel'). ' | '.$title)

@section('page-css')
<style>
     .dt-buttons .btn-secondary{
        background: #fba144 !important;
        border: 1px solid #fba144 !important;
    }
    .dt-buttons button{margin-right: 5px !important;}


    .dtable tr th {
        position: sticky;
        top: 0;
        z-index: 10;
        background: #089bab;
    }
    .dtable thead th {
        vertical-align: middle !important;
        border-top: 2px solid #0cb0c2 !important;
        border-bottom: 2px solid #0cb0c2 !important;
    }
    .dropdown-button-menu,.dropdown-item{
        background: white !important;
        font-size: 12px !important;
        z-index: 99;
    }
    .dt-button-collection .dropdown-menu ,
    .dt-button-collection .dropdown-menu .buttons-columnVisibility{
        background: orange !important;
    }
    .dt-button-collection .dropdown-menu .buttons-columnVisibility:hover{
        background: white !important;
        color: orange !important;
    }
    .modal.left .modal-dialog, .modal.right .modal-dialog{width: 350px !important;}
    .filter-btn{background: #089bab !important;color: white;}
</style>
@endsection

@section('main-content')
<!-- WRAPPER CONTENT ----------------------------------------------------------------------------->
<div class="main-content">
    <div class="main-content-inner">
        <div class="breadcrumbs ace-save-state" id="breadcrumbs">
            <ul class="breadcrumb">
                <li>
                    <i class="ace-icon fa fa-home home-icon"></i>
                    <a href="{{  route('pms.dashboard') }}">{{ __('Home') }}</a>
                </li>
                <li>
                    <a href="#">PMS</a>
                </li>
                <li>
                    <a href="#">Bill Manage</a>
                </li>
                <li class="active">{{__($title)}}</li>
            </ul><!-- /.breadcrumb -->

        </div>

        <div class="page-content">
            <div class="panel panel-info">
                <div class="panel-body table-responsive">
                    <table id="dataTable" class="table table-bordered table-sm dtable" style="width:100%;">
                        <thead>
                            <tr>
                                <th class="bg-primary text-white">SL.</th>
                                <th class="bg-primary text-white">Bill No</th>
                                <th class="bg-primary text-white">Bill Date</th>
                                <th class="bg-primary text-white">Reference No</th>
                                <th class="bg-primary text-white">GRN Reference</th>
                                <th class="bg-primary text-white">GATE In Reference</th>
                                <th class="bg-primary text-white">Supplier</th>
                                <th class="bg-primary text-white">PO Qty</th>
                                <th class="bg-primary text-white">GRN Qty</th>
                                <th class="bg-primary text-white">PO Amount</th>
                                <th class="bg-primary text-white">Advance Amount</th>
                                <th class="bg-primary text-white">Bill Amount</th>
                                <th class="bg-primary text-white">Status</th>
                                <th class="bg-primary text-white">Invoice</th>
                                <th class="bg-primary text-white">Vat</th>
                                <th class="bg-primary text-white">Action</th>
                            </tr>
                        </thead>
                        <tbody>

                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="modal" id="POdetailsModel">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <!-- Modal Header -->
            <div class="modal-header">
                <h4 class="modal-title">Purchase Order</h4>
                <button type="button" class="close" data-dismiss="modal">&times;</button>
            </div>
            <!-- Modal body -->
            <div class="modal-body" id="body">

            </div>
            <!-- Modal footer -->
            <div class="modal-footer">
                <button type="button" class="btn btn-danger" data-dismiss="modal">Close</button>
            </div>

        </div>
    </div>
</div>

<div class="modal" id="PurchaseOrderAttachmentModal">
    <div class="modal-dialog modal-xl">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title">Purchase Order Attachment</h4>
                <button type="button" class="close" data-dismiss="modal">&times;</button>
            </div>

            <form id="billAttachmentForm" enctype="multipart/form-data">
                @csrf
                <div class="modal-body">

                </div>
                <!-- Modal footer -->
                <div class="modal-footer">
                    <button type="button" class="btn btn-danger" data-dismiss="modal"><i class="fa fa-times-circle"></i> Close</button>
                    <button type="button" id="save-btn" class="btn btn-primary" onclick="store_data()"><i class="fa fa-floppy-o"></i> Submit</button>
                 </div>
            </form>
        </div>
    </div>
</div>

<div class="modal right fade" id="right_modal_navbar" data-keyboard="false" data-backdrop="static" role="dialog" aria-labelledby="right_modal_navbar">
    <div class="modal-dialog modal-md navbar-modal" role="document" >
        <div class="modal-content">
            <div class="modal-header fixed-head">
                <a class="view prev_btn" data-toggle="tooltip" data-dismiss="modal" data-placement="top" title="" data-original-title="Back">
                    <i class="las la-chevron-right"></i>
                </a>
                <h5 class="modal-title right-modal-title text-center" id="navbar-title-right"> Filter Form</h5>
            </div>
            <form id="form-filter">
                <div class="modal-body">
                    @csrf
                    <div class="row">

                        <div class="col-md-12">
                            <div class="form-group has-float-label">
                                <input type="text" name="reference_no" id="reference_no" class="form-control">
                                 <label for="buyer">Reference No</label>
                             </div>
                        </div>
                        <div class="col-md-12">
                            <div class="form-group has-float-label">
                                <input type="text" name="grn_no" id="grn_no" class="form-control">
                                 <label for="buyer">GRN No</label>
                             </div>
                        </div>
                        <div class="col-md-12">
                            <div class="form-group has-float-label">
                                <input type="text" name="gate_in_no" id="gate_in_no" class="form-control">
                                 <label for="buyer">Gate In No</label>
                             </div>
                        </div>
                        <div class="col-md-12">
                            <div class="form-group has-float-label">
                                <input type="text" name="bill_no" id="bill_no" class="form-control">
                                 <label for="buyer">Bill No</label>
                             </div>
                        </div>
                        <div class="col-md-12">
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group has-float-label">
                                        <input type="date" name="bill_from_date" id="bill_from_date" class="form-control">
                                        <label for="buyer">From Bill Date</label>
                                     </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group has-float-label">
                                        <input type="date" name="bill_to_date" id="bill_to_date" class="form-control">
                                        <label for="buyer">To Bill Date</label>
                                     </div>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>

                <div class="modal-footer">
                    <div class="form-group">
                        <button id="btn-reset" class="btn btn-danger btn-sm" type="button">
                        <i class="fa fa-undo"></i> Reset</button>
                      <button class="btn btn-primary btn-sm" id="btn-filter" type="button" ><i class="fa fa-filter"></i> Filter</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@section('page-script')
<script src="{{ asset('assets/js/simple-print.min.js') }}"></script>
<script>
var table;

$(document).ready(function(){
    $(document).ready(function(){
        $('body').addClass('sidebar-main');
    });
    table = $('#dataTable').DataTable({
        "processing": true, //Feature control the processing indicator
        "serverSide": true, //Feature control DataTable server side processing mode
        "order": [], //Initial no order
        "responsive": true, //Make table responsive in mobile device
        "bInfo": true, //TO show the total number of data
        "bFilter": false, //For datatable default search box show/hide
        "lengthMenu": [
            [5, 10, 15, 25, 50, 100, 1000, 10000, -1],
            [5, 10, 15, 25, 50, 100, 1000, 10000, "All"]
        ],
        "pageLength": 15, //number of data show per page
        "language": {
            processing: `<i class="fa fa-spinner fa-spin fa-3x fa-fw text-primary"></i> `,
            emptyTable: '<strong class="text-danger">No Data Found</strong>',
            infoEmpty: '',
            zeroRecords: '<strong class="text-danger">No Data Found</strong>'
        },
        "ajax": {
            "url": "{{url('pms/billing-audit/po-list-datatable')}}",
            "type": "POST",
            "data": function (data) {
                data.reference_no = $("#form-filter #reference_no").val();
                data.grn_no = $("#form-filter #grn_no").val();
                data.gate_in_no = $("#form-filter #gate_in_no").val();
                data.bill_no = $("#form-filter #bill_no").val();
                data.bill_from_date = $("#form-filter #bill_from_date").val();
                data.bill_to_date = $("#form-filter #bill_to_date").val();
                data._token       = "{{csrf_token()}}";
            }
        },
        "columnDefs": [{
                "targets": [0,1,2,3,4,5,6,7,8,9,10,11,12,13,14,15],
                "orderable": false,
            },
            {
                "targets": [0,1,2,3,4,5,6,7,11,12,13,14],
                "className": "text-center"
            },
            {
                "targets": [8,9,10],
                "className": "text-right"
            },

        ],
        "dom": "<'row'<'col-sm-12 col-md-6'l><'col-sm-12 col-md-6' <'float-right'B>>>" +
            "<'row'<'col-sm-12'tr>>" +
            "<'row'<'col-sm-12 col-md-5'i><'col-sm-12 col-md-7'<'float-right'p>>>",

        "buttons": [
            {
                'className':'btn btn-success btn-sm filter-btn text-white',
                'text':'<i class="fa fa-filter"></i> Filter',
                action:function(e,dt,node,config){
                    $('#right_modal_navbar').modal('show');
                }
            },
            {
                'extend':'colvis','className':'btn btn-secondary btn-sm text-white','text':'Column'
            },
            {
                "extend": 'print',
                'text':'Print',
                'className':'btn btn-secondary btn-sm text-white',
                "title": "{{ $title }}",
                "orientation": "landscape", //portrait
                "pageSize": "A4", //A3,A5,A6,legal,letter
                "exportOptions": {
                    columns: ':visible:not(:eq(14))'
                },
                customize: function (win) {
                    $(win.document.body).addClass('bg-white');
                    $(win.document.body).find('table thead').css({'background':'#034d97'});
                    $(win.document.body).find('table tfoot tr').css({'background-color':'#034d97'});
                    $(win.document.body).find('h1').css('text-align', 'center');
                    $(win.document.body).find('h1').css('font-size', '15px');
                    $(win.document.body).find('table').css( 'font-size', 'inherit' );
                },
            },
            {
                "extend": 'csv',
                'text':'CSV',
                'className':'btn btn-secondary btn-sm text-white',
                "title": "{{ $title }}",
                "filename": "{{ strtolower(str_replace(' ','-',$title)) }}",
                "exportOptions": {
                    columns: ':visible:not(:eq(14))'
                }
            },
            {
                "extend": 'excel',
                'text':'Excel',
                'className':'btn btn-secondary btn-sm text-white',
                "title": "{{ $title }}",
                "filename": "{{ strtolower(str_replace(' ','-',$title)) }}",
                "exportOptions": {
                    columns: ':visible:not(:eq(14))'
                },
            },
            {
                "extend": 'pdf',
                'text':'PDF',
                'className':'btn btn-secondary btn-sm text-white',
                "title": "{{ $title }}",
                "filename": "{{ strtolower(str_replace(' ','-',$title)) }}",
                "orientation": "landscape", //portrait
                "pageSize": "A4", //A3,A5,A6,legal,letter
                "exportOptions": {
                    columns: ':visible:not(:eq(14))'
                },
                customize: function(doc) {
                    doc.defaultStyle.fontSize = 7; //<-- set fontsize to 16 instead of 10
                    doc.styles.tableHeader.fontSize = 7;
                    doc.pageMargins = [5,5,5,5];
                }
            },
        ],
    });
    $('#btn-filter').click(function () {
        table.ajax.reload();
    });

    $('#btn-reset').click(function () {
        $('#form-filter')[0].reset();
        table.ajax.reload();
    });
});
function showPODetails(element){
    $.ajax({
        url: element.attr('data-src'),
        type: 'get',
        dataType: 'json',
        data: '',
    })
    .done(function(response) {
        if (response.result=='success') {
            $('#POdetailsModel').find('#body').html(response.body);
            $('#POdetailsModel').find('.modal-title').html(`Purchase Order Details`);
            $('#POdetailsModel').modal('show');
        }

    })
    .fail(function(response){
        notify('Something went wrong!','error');
    });
}

function showGRNPODetails(element) {
    var modalTitle = element.attr('data-title');
    $.ajax({
        url: element.attr('data-src'),
        type: 'get',
        dataType: 'json',
        data: '',
    })
    .done(function(response) {
        if (response.result=='success') {
            $('#POdetailsModel').find('#body').html(response.body);
            $('#POdetailsModel').find('.modal-title').html(modalTitle);
            $('#POdetailsModel').modal('show');
        }
    })
    .fail(function(response){
        notify('Something went wrong!','error');
    });
}

function isNumberKey(evt){
    var charCode = (evt.which) ? evt.which : evt.keyCode;
    if (charCode != 46 && charCode > 31 && (charCode < 48 || charCode > 57))
    {
        return false;
    }
    return true;
}

function viewRemarks(element){
    let model = element.attr('po-attachment');
    $('#POdetailsModel').find('#body').html(model);
    $('#POdetailsModel').find('.modal-title').html(`Notes From Audit`);
    $('#POdetailsModel').modal('show');
}

function UploadPOAttachment(element){
    let id = element.attr('data-id');

    $.ajax({
        url: "{{ route('pms.billing-audit.bill.attachment.upload') }}",
        type: 'POST',
        data: {_token: "{{ csrf_token() }}", id:id},
    })
    .done(function(response) {
        $('#PurchaseOrderAttachmentModal').find('.modal-body').html(response);
        $('#PurchaseOrderAttachmentModal').modal('show');

    })
    .fail(function(response){
        notify('Something went wrong!','error');
    });
}
function sendToAudit(element)
{
    let id = element.attr('data-id');
    let bill = element.attr('data-bill');
    let row   = element.closest('tr');
    console.log(row);
    let url   = "{{ url('pms/billing-audit/bill-send-to-audit') }}/"+id;
    swal({
        title: `Are you sure to send this bill ${bill} to audit?`,
        text: "You won't be able to revert this!",
        icon: 'warning',
        buttons: {
            cancel: true,
            confirm: {
                text: "Yes",
                value: true,
                visible: true,
                closeModal: true
            },
        }
    }).then((value) => {
        if (value) {
            $.ajax({
                url: url,
                type: "GET",
            }).done(function (response) {
                if (response.status == "success") {
                    table.ajax.reload(null, false);
                    swal({
                            icon: 'success',
                            text: response.message,
                        });
                }
                if (response.status == "error") {
                    swal({ icon: 'error',text: response.message});
                }
            }).fail(function () {
                swal({icon: 'error',text: 'Something went wrong with ajax!'});
            });
        }
    });
}
function printFunction() {
    var base_url = window.location.origin;
    var print = new SimplePrint({
        styles: [base_url + "/assets/css/bootstrap-5-2-0.css", base_url + "/assets/css/print/finance/iou-report.css"],
    });

    print.render(document.getElementById("body"));
}

function store_data(){

    if(!$('#bill_number').val())
    {
        $.notify("Please enter bill number!","error");
    }else{
        let form = document.getElementById('billAttachmentForm');
        let formData = new FormData(form);
        let url = "{{url('pms/billing-audit/bill-attachment-update')}}";
        $.ajax({
            url: url,
            type: "POST",
            data: formData,
            dataType: "JSON",
            contentType: false,
            processData: false,
            cache: false,
            beforeSend: function(){
                $('#save-btn i').removeClass('fa-floppy-o');
                $('#save-btn i').addClass('fa-spinner fa-spin');
            },
            complete: function(){
                $('#save-btn i').removeClass('fa-spinner fa-spin');
                $('#save-btn i').addClass('fa-floppy-o');
            },
            success: function (data) {
                $.notify(data.message,data.status);
                if (data.status == 'success') {
                    table.ajax.reload(null, false);
                }
                $('#PurchaseOrderAttachmentModal').modal('hide');
            },
            error: function (xhr, ajaxOption, thrownError) {
                console.log(thrownError + '\r\n' + xhr.statusText + '\r\n' + xhr.responseText);
            }
        });
    }

}
</script>
@endsection

