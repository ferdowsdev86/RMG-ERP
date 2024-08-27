@extends('pms.backend.layouts.master-layout')
@section('title', config('app.name', 'laravel'). ' | '.$title)

@section('page-css')
<link rel="stylesheet" href="{{asset('assets/css/jquery-ui.min.css')}}">
<style>
     .dt-buttons .btn-secondary{
        background: #fba144 !important;
        border: 1px solid #fba144 !important;
    }
    .dt-buttons button{margin-right: 5px !important;}

    .dt-buttons .bill-btn{
        background: #0caec0 !important;
        border: 1px solid #0caec0 !important;
    }
    .dt-buttons .approve-btn{
        background: #2fa360 !important;
        border: 1px solid #2fa360 !important;
    }
    .dt-buttons .reject-btn{
        background: #d84a45 !important;
        border: 1px solid #d84a45 !important;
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
    .modal.left .modal-dialog, .modal.right .modal-dialog{width: 350px !important;}
    .filter-btn{background: #089bab !important;color: white;}
    .select2-container{
        width:  100% !important;
    }
    @media (min-width: 992px)
    {
        .modal-po {
            max-width: 1000px !important;
        }
    }
    .billTable .form-control{height: 28px;border: 0;border-radius: 0;}
    .billTable td{padding: 0px;}
</style>
@endsection

@section('main-content')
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
                                @if(auth()->user()->canany(['PO Amend HOD Approve']) || auth()->user()->canany(['PO Amend Management Approve']))
                                <th class="bg-primary text-white text-center" style="padding-left: 20px;">
                                    <div class="custom-control custom-checkbox">
                                        <input type="checkbox" class="custom-control-input" id="select_all" onchange="select_all()">
                                        <label class="custom-control-label" for="select_all"></label>
                                    </div>
                                </th>
                                @endif
                                <th class="bg-primary text-white">SL.</th>
                                <th class="bg-primary text-white">Unit</th>
                                <th class="bg-primary text-white">Reference No</th>
                                <th class="bg-primary text-white">Project</th>
                                <th class="bg-primary text-white">Amend No</th>
                                <th class="bg-primary text-white">Amend Date</th>
                                <th class="bg-primary text-white">Amount</th>
                                <th class="bg-primary text-white">Send By</th>
                                @if(auth()->user()->hasRole('Super Admin'))
                                <th class="bg-primary text-white">Status</th>
                                @elseif(!auth()->user()->can('PO Amend Management Approve') && !auth()->user()->can('PO Amend HOD Approve'))
                                <th class="bg-primary text-white">Status</th>
                                @endif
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
@endsection


@section('page-script')
<script>
var table;
let ids = [];
let iou_list = [];
let btnDisable = false;
$(document).ready(function(){
    $('body').addClass('sidebar-main');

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
            "url": "{{url('pms/purchase/po-amend-list-data')}}",
            "type": "POST",
            "data": function (data) {
                // data.unit_id = $("#form-filter #unit_id").val();
                // data.created_by = $("#form-filter #created_by").val();
                // data.po_no = $("#form-filter #po_no").val();
                // data.grn_no = $("#form-filter #grn_no").val();
                // data.challan_no = $("#form-filter #challan_no").val();
                // data.bill_no = $("#form-filter #bill_no").val();
                // data.bill_from_date = $("#form-filter #bill_from_date").val();
                // data.bill_to_date = $("#form-filter #bill_to_date").val();
                // data.bill_amount = $("#form-filter #bill_amount").val();
                // data.bill_min_amount = $("#form-filter #bill_min_amount").val();
                // data.bill_max_amount = $("#form-filter #bill_max_amount").val();
                // data.finance_status = $("#form-filter #finance_status").val();
                // data.adjustment_status = $("#form-filter #adjustment_status").val();
                data._token       = "{{csrf_token()}}";
            }
        },
        "columnDefs": [{
                @if(auth()->user()->canany(['PO Amend HOD Approve']) || auth()->user()->canany(['PO Amend Management Approve']))
                "targets": [0,1,2,3,4,5,6,7,8,9],
                @else
                "targets": [0,1,2,3,4,5,6,7,8],
                @endif
                "orderable": false,
            },
            {
                @if(auth()->user()->canany(['PO Amend HOD Approve']) || auth()->user()->canany(['PO Amend Management Approve']))
                "targets": [0,1,2,5,6,8,9],
                @else
                "targets": [0,1,4,5,7,8],
                @endif
                "className": "text-center"
            },
            {

                @if(auth()->user()->canany(['PO Amend HOD Approve']) || auth()->user()->canany(['PO Amend Management Approve']))
                "targets": [7],
                @else
                "targets": [6],
                @endif
                "className": "text-right"
            },

        ],
        "dom": "<'row'<'col-sm-12 col-md-6'l><'col-sm-12 col-md-6' <'float-right'B>>>" +
            "<'row'<'col-sm-12'tr>>" +
            "<'row'<'col-sm-12 col-md-5'i><'col-sm-12 col-md-7'<'float-right'p>>>",

        "buttons": [
            @if(auth()->user()->canany(['PO Amend HOD Approve']) || auth()->user()->canany(['PO Amend Management Approve']))
            {
                'className':'btn btn-primary btn-sm approve-btn d-none text-white',
                'text':'<i class="fa fa-check-circle"></i> Approve All <span class="badge badge-light selected_ids">'+(ids.length)+'</span>',
                action:function(e,dt,node,config){
                    let url   = "{{ url('pms/purchase/po-amend-status-change') }}";
                    if(ids.length > 0)
                    {
                        swal({
                            title: 'Are you sure to approve all selected amend?',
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
                                    type: "POST",
                                    data: {ids:ids,approval_status:1,_token:"{{csrf_token()}}"},
                                    dataType: "JSON",
                                }).done(function (response) {
                                    if (response.status == "success") {
                                        $('#select_all').prop('checked',false);
                                        $('.approve-btn').addClass('d-none');
                                        $('.reject-btn').addClass('d-none');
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
                                    swal({icon: 'error',text: 'Somthing went wrong with ajax!'});
                                });
                            }
                        });
                    }
                }
            },
            @endif
            @if(auth()->user()->canany(['PO Amend HOD Approve']) || auth()->user()->canany(['PO Amend Management Approve']))
            {
                'className':'btn btn-primary btn-sm reject-btn d-none text-white',
                'text':'<i class="fa fa-times-circle"></i> Reject All <span class="badge badge-light selected_ids">'+(ids.length)+'</span>',
                action:function(e,dt,node,config){
                    let url   = "{{ url('pms/purchase/po-amend-status-change') }}";
                    if(ids.length > 0)
                    {
                        swal({
                            title: 'Are you sure to reject all selected amend?',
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
                                    type: "POST",
                                    data: {ids:ids,approval_status:2,_token:"{{csrf_token()}}"},
                                    dataType: "JSON",
                                }).done(function (response) {
                                    if (response.status == "success") {
                                        $('#select_all').prop('checked',false);
                                        $('.approve-btn').addClass('d-none');
                                        $('.reject-btn').addClass('d-none');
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
                                    swal({icon: 'error',text: 'Somthing went wrong with ajax!'});
                                });
                            }
                        });
                    }
                }
            },
            @endif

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
                    columns: ':visible:not(:eq(0))'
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
                    columns: ':visible:not(:eq(0))'
                    // columns: function (index, data, node) {
                    //         return table.column(index).visible();
                    //     }
                }
            },
            {
                "extend": 'excel',
                'text':'Excel',
                'className':'btn btn-secondary btn-sm text-white',
                "title": "{{ $title }}",
                "filename": "{{ strtolower(str_replace(' ','-',$title)) }}",
                "exportOptions": {
                    columns: ':visible:not(:eq(0))'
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
                    columns: ':visible:not(:eq(0))'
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
        $('#right_modal_navbar').modal('hide');
    });

    $('#btn-reset').click(function () {
        $('#form-filter')[0].reset();
        $("#form-filter #unit_id").val('').trigger('change');
        $("#form-filter #supplier_id").val('').trigger('change');
        $("#form-filter #created_by").val('').trigger('change');
        $("#form-filter #audited_by").val('').trigger('change');
        $("#form-filter #status").val('').trigger('change');
        $("#form-filter #payment_status").val('').trigger('change');
        table.ajax.reload();
        $('#right_modal_navbar').modal('hide');
    });
});

function select_all() {
    if($('#select_all:checked').length == 1){
        $('.select_data').prop('checked',true);
        if($('.select_data:checked').length >= 1)
        {
            $('.approve-btn').removeClass('d-none');
            $('.reject-btn').removeClass('d-none');
            // $('.bill-btn').removeClass('d-none');
        }
    }else{
        $('.select_data').prop('checked',false);
        $('.approve-btn').addClass('d-none');
        $('.reject-btn').addClass('d-none');
        // $('.bill-btn').addClass('d-none');
    }
    selected_bills();
}

function select_single_item(){
    var total = $('.select_data').length; //count total checkbox
    var total_checked =  $('.select_data:checked').length;//count total checked checkbox
    (total == total_checked) ? $('#select_all').prop('checked',true) : $('#select_all').prop('checked',false);
    if(total_checked > 0){
        $('.approve-btn').removeClass('d-none');
        $('.reject-btn').removeClass('d-none');
        $('.bill-btn').removeClass('d-none');
    }else{
        $('.approve-btn').addClass('d-none');
        $('.reject-btn').addClass('d-none');
        $('.bill-btn').addClass('d-none');
    }
    selected_bills();
}

function selected_bills()
{
    ids = [];
    $('.select_data').each(function(){
        if($(this).is(':checked'))
        {
            ids.push($(this).val());
        }
    });
    $('.selected_ids').text(ids.length);
}
</script>
@endsection
