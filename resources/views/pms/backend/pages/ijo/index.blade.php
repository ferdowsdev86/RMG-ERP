@extends('pms.backend.layouts.master-layout')

@section('title', config('app.name', 'laravel'). ' | '.$title)

@section('page-css')
<style>
     .dt-buttons .btn-secondary{
        background: #fba144 !important;
        border: 1px solid #fba144 !important;
    }
    .dt-buttons button{margin-right: 5px !important;}
    /* .dt-buttons .buttons-csv {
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
    } */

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
                <li class="active">{{__($title)}} List</li>
            </ul><!-- /.breadcrumb -->

        </div>

        <div class="page-content">
            <div class="panel panel-info">
                <div class="panel-body table-responsive">
                    <table id="dataTable" class="table table-bordered table-sm dtable">
                        <thead>
                            <tr>
                                <th class="bg-primary text-white">SL.</th>
                                <th class="bg-primary text-white">IJO Ref. No</th>
                                <th class="bg-primary text-white">IJO Date</th>
                                <th class="bg-primary text-white">Supplier</th>
                                <th class="bg-primary text-white">Quotation Ref. No</th>
                                <th class="bg-primary text-white">Total Price</th>
                                <th class="bg-primary text-white">Vat</th>
                                <th class="bg-primary text-white">Gross Price</th>
                                <th class="bg-primary text-white">IOU Ref. No</th>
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
				<h4 class="modal-title">Internal Job Order</h4>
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
                                <input type="text" name="ijo_no" id="ijo_no" class="form-control">
                                 <label for="buyer">IJO Ref. No</label>
                             </div>
                        </div>
                        <div class="col-md-12">
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group has-float-label">
                                        <input type="date" name="ijo_from_date" id="ijo_from_date" class="form-control">
                                        <label for="buyer">From IJO Date</label>
                                     </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group has-float-label">
                                        <input type="date" name="ijo_to_date" id="ijo_to_date" class="form-control">
                                        <label for="buyer">To IJO Date</label>
                                     </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-12">
                            <div class="form-group has-float-label">
                                <input type="text" name="quotation_no" id="quotation_no" class="form-control">
                                 <label for="buyer">Quotation Ref. No</label>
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
<script>
var table;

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
            "url": "{{url('pms/internal-job-order-data')}}",
            "type": "POST",
            "data": function (data) {
                data.ijo_no = $("#form-filter #ijo_no").val();
                data.quotation_no = $("#form-filter #quotation_no").val();
                data.ijo_from_date = $("#form-filter #ijo_from_date").val();
                data.ijo_to_date = $("#form-filter #ijo_to_date").val();
                data._token       = "{{csrf_token()}}";
            }
        },
        "columnDefs": [{
                "targets": [9],
                "orderable": false,
                "className": "text-center"
            },
            {
                "targets": [0,1,2,3,4,8],
                "className": "text-center"
            },
            {
                "targets": [5,6,7],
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
                "title": "{{ $title }} List",
                "orientation": "landscape", //portrait
                "pageSize": "A4", //A3,A5,A6,legal,letter
                "exportOptions": {
                    columns: ':visible:not(:eq(9))'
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
                    columns: ':visible:not(:eq(9))'
                }
            },
            {
                "extend": 'excel',
                'text':'Excel',
                'className':'btn btn-secondary btn-sm text-white',
                "title": "{{ $title }} List",
                "filename": "{{ strtolower(str_replace(' ','-',$title)) }}-list",
                "exportOptions": {
                    columns: ':visible:not(:eq(9))'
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
                    columns: ':visible:not(:eq(9))'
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

</script>
@endsection

