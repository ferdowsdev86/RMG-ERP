@extends('pms.backend.layouts.master-layout')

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
    .dtable tr th:last-child {
        position: sticky;
        width: 10px !important;
        right: 0;
        z-index: 11;
        /* background: #089bab; */
    }

    .dtable td:last-child {
        position: sticky;
        width: 10px !important;
        right: 0;
        z-index: 10;
        background: #fff;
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
                <li class="active">{{__($title)}} List</li>
                <li class="top-nav-btn">
                    <button type="button" class="btn btn-sm btn-primary text-white" data-toggle="tooltip"
                        title="Create IOU" id="addIOUBtn"><i class="fa fa-plus-square"> Add New</i></button>
                </li>
            </ul><!-- /.breadcrumb -->

        </div>

        <div class="page-content">
            <div class="panel panel-info">
                <div class="panel-body">
                    <table id="dataTable" class="table table-bordered table-sm dtable">
                        <thead>
                            <tr>
                                <th class="bg-primary text-white">SL.</th>
                                <th class="bg-primary text-white">IOU No</th>
                                <th class="bg-primary text-white">IOU Date</th>
                                <th class="bg-primary text-white">Total IJO</th>
                                <th class="bg-primary text-white">Total Amount (BDT)</th>
                                <th class="bg-primary text-white">Send Status</th>
                                <th class="bg-primary text-white">Approval Status</th>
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
<!-- END :: Modal -->
@endsection

@section('page-script')
<script>
var table;
var po_list = [];
var options = '';
getPoList();
function getPoList(iou_id = '')
{
    $.ajax({
        url: `{{url('pms/iou-po-list')}}?iou_id=${iou_id}`,
        type: "GET",
        success: function (data) {
            po_list = data;
            if(po_list.length > 0)
            {
                po_list.forEach(value => {
                    options += `<option value="${value.id}" data-qty="${value.qty}" data-amount="${value.amount}" data-po_date="${value.po_date}">${value.reference_no}</option>`;
                });
            }
        },
        error: function (xhr, ajaxOption, thrownError) {
            console.log(thrownError + '\r\n' + xhr.statusText + '\r\n' + xhr.responseText);
        }
    });
}
$(document).ready(function(){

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
            "url": "{{url('pms/iou-data')}}",
            "type": "POST",
            "data": function (data) {
                data.name = $("#form-filter #name").val();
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
                "targets": [3,7],
                "orderable": false,
                "className": "text-center"
            },
            {
                "targets": [0,1,2,5,6],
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
                "title": "{{ $title }} List",
                "orientation": "landscape", //portrait
                "pageSize": "A4", //A3,A5,A6,legal,letter
                "exportOptions": {
                    columns: ':visible:not(:eq(7))'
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
                "title": "{{ $title }} List",
                "filename": "{{ strtolower(str_replace(' ','-',$title)) }}-list",
                "exportOptions": {
                    columns: ':visible:not(:eq(7))'
                }
            },
            {
                "extend": 'excel',
                'text':'Excel',
                'className':'btn btn-secondary btn-sm text-white',
                "title": "{{ $title }} List",
                "filename": "{{ strtolower(str_replace(' ','-',$title)) }}-list",
                "exportOptions": {
                    columns: ':visible:not(:eq(7))'
                },
            },
            {
                "extend": 'pdf',
                'text':'PDF',
                'className':'btn btn-secondary btn-sm text-white',
                "title": "{{ $title }} List",
                "filename": "{{ strtolower(str_replace(' ','-',$title)) }}-list",
                "orientation": "landscape", //portrait
                "pageSize": "A4", //A3,A5,A6,legal,letter
                "exportOptions": {
                    columns: ':visible:not(:eq(7))'
                },
                customize: function(doc) {
                    doc.defaultStyle.fontSize = 7; //<-- set fontsize to 16 instead of 10
                    doc.styles.tableHeader.fontSize = 7;
                    doc.pageMargins = [5,5,5,5];
                }
            },
        ],
    });

    $(document).on('click', '.send_finance', function () {
        let id    = $(this).data('id');
        let name  = $(this).data('code');
        let row   = table.row($(this).parent('tr'));
        let url   = "{{ url('pms/iou-send-finance') }}/"+id;
        swal({
            title: 'Are you sure to send ' + name + ' to finance?',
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
                                text: 'Sent successfully',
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

    $(document).on('click','#addIOUBtn',function(){
        $('#store_or_update_form')[0].reset();
        $('#store_or_update_form #update_id').val('');
        $('#store_or_update_form #iou_date').val("{{date('Y-m-d')}}");
        $('#store_or_update_form').find('.is-invalid').removeClass('is-invalid');
        $('#store_or_update_form').find('.error').remove();
        // $('#store_or_update_form .selectpicker').selectpicker('refresh');
        // $('#store_or_update_form table tbody').find("tr:gt(0)").remove();
        $('#store_or_update_modal').modal({
            keyboard: false,
            backdrop: 'static',
        });
        $('#store_or_update_modal .modal-title').html('<i class="fas fa-plus-square text-white"></i><b>IOU FORM</b>');
        $('#store_or_update_modal #save-btn').html('<i class="fa fa-floppy-o"></i> Save');

        let thtml = `<tr id="row_1">
                <td>
                    <div class="form-group has-float-label has-required select-search-group">
                        <select id="form_data_po_id_1" name="form_data[1][po_id]" onclick="setPoData(1)" class="form-control po_id" required>
                            <option value="">Select Please</option>
                            ${options}
                        </select>
                    </div>
                </td>
                <td><input type="text" readonly  id="form_data_po_date_1" name="form_data[1][po_date]" class="form-control text-right"/></td>
                <td><input type="text" readonly  id="form_data_qty_1" name="form_data[1][qty]" class="form-control text-center qty"/></td>
                <td><input type="text" readonly  id="form_data_amount_1" name="form_data[1][amount]" class="form-control text-right amount"/></td>
                <td></td>
            </tr>`;
        $('#store_or_update_form #po_table tbody').empty().html(thtml);
    });
    let count = 1;
    function addMoreRow(count)
    {
        let trhtml = `<tr id="row_${count}">
                <td>
                    <div class="form-group has-float-label has-required select-search-group">
                        <select id="form_data_po_id_${count}" name="form_data[${count}][po_id]" onclick="setPoData(${count})" class="form-control po_id" required>
                            <option value="">Select Please</option>
                            ${options}
                        </select>
                    </div>
                </td>
                <td><input type="text" readonly  id="form_data_po_date_${count}" name="form_data[${count}][po_date]" class="form-control text-right"/></td>
                <td><input type="text" readonly  id="form_data_qty_${count}" name="form_data[${count}][qty]" class="form-control text-center qty"/></td>
                <td><input type="text" readonly  id="form_data_amount_${count}" name="form_data[${count}][amount]" class="form-control text-right amount"/></td>
                <td class="text-center"><button type="button" class="btn btn-danger btn-sm removeRow"><i class="fa fa-minus-square"></i></button></td>
            </tr>`;
        $('#store_or_update_form #po_table tbody').append(trhtml);
    }
    $(document).on('click','#addMoreRow',function(){
        count++;
        addMoreRow(count);
    });
    $(document).on('click','.removeRow',function(){
        $(this).closest('tr').remove();
        count--;
        calculateTotal();
    });



});
function setPoData(row)
{
    $(`#form_data_po_date_${row}`).val($(`#form_data_po_id_${row} option:selected`).data('po_date'));
    $(`#form_data_qty_${row}`).val($(`#form_data_po_id_${row} option:selected`).data('qty'));
    $(`#form_data_amount_${row}`).val($(`#form_data_po_id_${row} option:selected`).data('amount'));
    calculateTotal();
}


function calculateTotal()
{
    let total_qty = 0;
    let total_amount = 0;
    $('#po_table .qty').each(function() {
        if ($(this).val() == '') {
            total_qty += 0;
        } else {
            total_qty += parseFloat($(this).val());
        }
    });
    $('#total_qty').val(total_qty);

    $('#po_table .amount').each(function() {
        if ($(this).val() == '') {
            total_amount += 0;
        } else {
            total_amount += parseFloat($(this).val());
        }
    });
    $('#total_amount').val(total_amount);
}

function store_data(){
    var rownumber = $('#po_table tbody tr:last').index();
    if (rownumber < 0) {
        $.notify("Please insert data to table!","error");
    }else{
        let counter = 0;
        $('#po_table .po_id').each(function() {
            if ($(this).val() == '') {
                counter++;
            }
        });
        if(counter > 0)
        {
            $.notify("Please select IJO Reference No!","error");
        }else if(!$('#iou_date').val())
        {
            $.notify("Date is required!","error");
        }else{
            let form = document.getElementById('store_or_update_form');
            let formData = new FormData(form);
            let url = "{{url('pms/iou')}}";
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
                        if ($('#update_id').val()) {
                            table.ajax.reload(null, false);
                        } else {
                            table.ajax.reload();
                        }
                        $('#store_or_update_modal').modal('hide');
                    }

                },
                error: function (xhr, ajaxOption, thrownError) {
                    console.log(thrownError + '\r\n' + xhr.statusText + '\r\n' + xhr.responseText);
                }
            });
        }
    }

}
</script>
@endsection

