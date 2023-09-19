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
                                <th class="bg-primary text-white text-center">Received By</th>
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



});

</script>
@endsection

