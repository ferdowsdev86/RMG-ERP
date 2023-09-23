@extends('accounting.backend.layouts.master-layout')

@section('title', config('app.name', 'laravel'). ' | '.$title)

@section('page-css')
<style>
    .dt-buttons .btn-secondary{
        background: #fba144 !important;
        border: 1px solid #fba144 !important;
    }
    .dt-buttons .buttons-csv {
        background: green !important;
        border: 1px solid green !important;
    }
    .dt-buttons .buttons-excel {
        background: #089bab !important;
        border: 1px solid #089bab !important;
    }
    .dt-buttons .buttons-pdf {
        background: darkred !important;
        border: 1px solid darkred !important;
    }
    .dt-buttons .buttons-print {
        background: #555 !important;
        border: 1px solid #555 !important;
    }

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
                    <a href="{{  url('accounting') }}">{{ __('Home') }}</a>
                </li>
                <li>
                    <a href="#">Accounting</a>
                </li>
                <li class="active">{{__($title)}}</li>

            </ul><!-- /.breadcrumb -->

        </div>

        <div class="page-content">
            <div class="panel panel-info">
                <div class="panel-body">
                    <table id="dataTable" class="table table-bordered table-sm dtable">
                        <thead>
                            <tr>
                                <th class="bg-primary text-white text-center">SL.</th>
                                <th class="bg-primary text-white text-center">IOU No</th>
                                <th class="bg-primary text-white text-center">IOU Date</th>
                                <th class="bg-primary text-white text-center">Total IJO</th>
                                <th class="bg-primary text-white text-center">Amount (BDT)</th>
                                <th class="bg-primary text-white text-center">Employee</th>
                                <th class="bg-primary text-white text-center">Approved By</th>
                                <th class="bg-primary text-white text-center">Approved Date</th>
                                <th class="bg-primary text-white text-center">Payment Type</th>
                                <th class="bg-primary text-white text-center">Status</th>
                                <th class="bg-primary text-white text-center">Action</th>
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

<!-- START :: Modal -->
<div class="modal fade bd-example-modal-lg" id="store_or_update_modal" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-xl">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="brandAddModalLabel">{{ __('Add New IOU') }}</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form id="store_or_update_form">
                <input type="hidden" name="update_id" id="update_id"/>
                <div class="modal-body">
                    <div class="row">

                        <div class="col-md-9"></div>
                        <div class="col-md-3">
                            <div class="form-group has-float-label has-required">
                                <label for="iou_date">Date</label>
                                <input type="date" name="iou_date" id="iou_date" class="form-control">
                            </div>
                        </div>
                        <div class="col-md-12">
                            <table class="table table-bordered table-sm" id="po_table">
                                <thead>
                                    <th class="bg-primary text-white text-center">Reference No</th>
                                    <th class="bg-primary text-white text-center">Date</th>
                                    <th class="bg-primary text-white text-center">Qty</th>
                                    <th class="bg-primary text-white text-center">Amount (BDT)</th>
                                    <th class="bg-primary text-white text-center"><i class="fa fa-trash text-white"></i></th>
                                </thead>
                                <tbody>
                                </tbody>
                                <tfoot>
                                    <tr>
                                        <td><button class="btn btn-success btn-sm" type="button" id="addMoreRow"><i class="fa fa-plus-square"></i></button></td>
                                        <td class="text-right"><b>Total</b></td>
                                        <td><input type="text" name="total_qty" id="total_qty" class="form-control text-center" readonly></td>
                                        <td><input type="text" name="total_amount" id="total_amount" class="form-control text-right" readonly></td>
                                    </tr>
                                </tfoot>
                            </table>
                        </div>
                        <div class="col-md-12 mt-4">
                            <div class="form-group has-float-label">
                                <label for="remarks">Remarks</label>
                                <textarea name="remarks" id="remarks" class="form-control"></textarea>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-danger rounded" data-dismiss="modal"><i class="fa fa-times-circle"></i>{{ __('Close') }}</button>
                    <button type="button" class="btn btn-primary rounded" id="save-btn" onclick="store_data()"></button>
                </div>
            </form>
        </div>
    </div>
</div>
<div class="modal fade bd-example-modal-lg" id="view_modal" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-xl">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" style="font-weight: bold;"></h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>

            <div class="modal-body">
                <div class="panel panel-info">
                    <div class="col-lg-12 invoiceBody">
                        <div class="invoice-details mt25 row">
                            <div class="well col-6">
                                <ul class="list-unstyled mb0">
                                    <li><strong>IOU NO :</strong> <span id="viou_code"></span></li>
                                    <li><strong>Generated By:</strong> <span id="receiver"></span></li>
                                    <li><strong>Payment Type:</strong> <span id="payment_type" style="text-transform: capitalize;"></span></li>
                                </ul>
                            </div>
                            <div class="col-6">
                                <ul class="list-unstyled mb0 pull-right">
                                    <li><strong>Date :</strong> <span id="viou_date"></span></li>
                                    <li><strong>Approved By:</strong> <span id="approver"></span></li>
                                    <li><strong>Paid Account:</strong> <span id="paid_account"></span></li>
                                </ul>
                            </div>
                        </div>
                    </div>
                    <div class="table-responsive">
                        <table class="table table-bordered table-hover">
                            <thead>
                                <th class="text-center">IJO NO</th>
                                <th class="text-center">Date</th>
                                <th class="text-center">Qty</th>
                                <th class="text-center">Amount (BDT)</th>
                            </thead>
                            <tbody></tbody>
                            <tfoot>
                                <tr>
                                    <td class="text-right" colspan="2"><b>Total</b></td>
                                    <td class="text-right" id="vtotal_qty"><b></b></td>
                                    <td class="text-right" id="vtotal_amount"><b></b></td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                    <div class="col-md-12">
                        <p><b>Remarks:</b><span id="vremarks"></span></p>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-danger rounded" data-dismiss="modal"><i class="fa fa-times-circle"></i>{{ __('Close') }}</button>
            </div>
        </div>
    </div>
</div>
<!-- END :: Modal -->
@endsection

@section('page-script')
<script>
var table;
$(document).ready(function(){
    $('body').addClass('sidebar-main');
    table = $('#dataTable').DataTable({
        "processing": true, //Feature control the processing indicator
        "serverSide": true, //Feature control DataTable server side processing mode
        "order": [], //Initial no order
        "responsive": false, //Make table responsive in mobile device
        "bInfo": true, //TO show the total number of data
        "bFilter": false, //For datatable default search box show/hide
        "lengthMenu": [
            [5, 10, 15, 25, 50, 100, 1000, 10000, -1],
            [5, 10, 15, 25, 50, 100, 1000, 10000, "All"]
        ],
        "pageLength": 25, //number of data show per page
        "language": {
            processing: `<i class="fa fa-spinner fa-spin fa-3x fa-fw text-primary"></i> `,
            emptyTable: '<strong class="text-danger">No Data Found</strong>',
            infoEmpty: '',
            zeroRecords: '<strong class="text-danger">No Data Found</strong>'
        },
        "ajax": {
            "url": "{{url('accounting/iou-data')}}",
            "type": "POST",
            "data": function (data) {
                // data.name = $("#form-filter #name").val();
                // data.model = $("#form-filter #model").val();
                // data.year = $("#form-filter #year").val();
                // data.brand_id  = $("#form-filter #brand_id").val();
                // data.sub_brand_id  = $("#form-filter #sub_brand_id").val();
                // data.category_id  = $("#form-filter #category_id").val();
                // data.status       = $("#form-filter #status").val();
                data._token       = "{{csrf_token()}}";
            }
        },
        "columnDefs": [{
                "targets": [3,10],
                "orderable": false,
                "className": "text-center"
            },
            {
                "targets": [0,1,2,5,6,7,8,9],
                "className": "text-center"
            },
            {
                "targets": [4],
                "className": "text-right"
            },

        ],
        "dom": "<'row'<'col-sm-12 col-md-6'l><'col-sm-12 col-md-6' <'float-right'B>>>" +
            "<'row'<'col-sm-12'tr>>" +
            "<'row'<'col-sm-12 col-md-5'i><'col-sm-12 col-md-7'<'float-right'p>>>",

        "buttons": [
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
                    columns: ':visible:not(:eq(10))'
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
                    columns: ':visible:not(:eq(10))'
                }
            },
            {
                "extend": 'excel',
                'text':'Excel',
                'className':'btn btn-secondary btn-sm text-white',
                "title": "{{ $title }}",
                "filename": "{{ strtolower(str_replace(' ','-',$title)) }}",
                "exportOptions": {
                    columns: ':visible:not(:eq(10))'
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
                    columns: ':visible:not(:eq(10))'
                },
                customize: function(doc) {
                    doc.defaultStyle.fontSize = 7; //<-- set fontsize to 16 instead of 10
                    doc.styles.tableHeader.fontSize = 7;
                    doc.pageMargins = [5,5,5,5];
                }
            },
        ],
    });

    $(document).on('click','.reject_item',function(){
        const id = $(this).data('id');
        let name  = $(this).data('code');
        let row   = table.row($(this).parent('tr'));
        let url   = "{{ url('accounting/iou-reject') }}/"+id;
        swal({
            title: 'Are you sure to reject ' + name + '?',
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
                                text: 'Rejected successfully',
                            });
                    }
                    if (response.status == "error") {
                        swal({ icon: 'error',text: response.message});
                    }
                }).fail(function () {
                    swal({icon: 'error',text: 'Somthing went wrong with ajax!'});
                });
            }
        });
    });

    $(document).on('click','.view_item',function(){
        const id = $(this).data('id');
        $('#view_modal table tbody').empty();
        $.ajax({
            url: "{{url('accounting/iou')}}/"+id,
            type: "GET",
            success: function (data) {
                if(data.status == 'error'){
                    $.notify(data.message,data.status);
                }else{
                    $('#view_modal #viou_code').text(data.iou.iou_code);
                    $('#view_modal #viou_date').text(data.iou.iou_date);
                    $('#view_modal #receiver').text(data.iou.receiver.name);
                    $('#view_modal #approver').text(data.iou.approver.name);
                    $('#view_modal #vremarks').text(data.iou.remarks);
                    $('#view_modal #payment_type').text(data.iou.payment_type.replace('-',''));
                    $('#view_modal #paid_account').text(data.iou.credit_coa.name);
                    let total_qty = 0;
                    let total_amount = 0;
                    if(data.iou.po.length > 0)
                    {
                        let trhtml = '';
                        let month_text = ["Jan", "Feb", "Mar", "Apr", "May", "Jun", "Jul", "Aug", "Sep", "Oct", "Nov", "Dec"];
                        data.iou.po.forEach((po,row) => {
                            row++;
                            let date = new Date(po.po_date);
                            let po_date = date.getDate()+'-'+month_text[date.getMonth()]+'-'+date.getFullYear();

                            trhtml += `<tr>
                                    <td class="text-center">${po.reference_no}</td>
                                    <td class="text-center">${po_date}</td>
                                    <td class="text-right">${po.pivot.qty}</td>
                                    <td class="text-right">${po.pivot.amount}</td>
                            </tr>`;
                            total_qty += po.pivot.qty > 0 ? parseFloat(po.pivot.qty) : 0 ;
                            total_amount += po.pivot.amount > 0 ? parseFloat(po.pivot.amount) : 0 ;

                        });
                        $('#view_modal table tbody').append(trhtml);
                        $('#vtotal_qty b').text(total_qty);
                        $('#vtotal_amount b').text(parseFloat(total_amount).toLocaleString('en-US'));
                    }
                    $('#view_modal').modal({
                        keyboard: false,
                        backdrop: 'static',
                    });
                    $('#view_modal .modal-title').text(data.iou.iou_code + ' Details');
                }
            },
            error: function (xhr, ajaxOption, thrownError) {
                console.log(thrownError + '\r\n' + xhr.statusText + '\r\n' + xhr.responseText);
            }
        });
    });

});

</script>
@endsection

