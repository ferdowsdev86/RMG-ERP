@extends('pms.backend.layouts.master-layout')

@section('title', config('app.name', 'laravel'). ' | '.$title)

@section('page-css')
<link rel="stylesheet" href="https://code.jquery.com/ui/1.12.1/themes/base/jquery-ui.css">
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
    .custom-tbl tr td:nth-child(2),
    .custom-tbl tr td:nth-child(3),
    .custom-tbl tr td:nth-child(7)
    {white-space: nowrap !important;}
    .select2-container{
        width:  100% !important;
    }
    .modal-open .modal {
        overflow-y: hidden;
    }
    .sticky-head{
        position: sticky;
        top:0;
        z-index: 999;
        background: #089bab;
        color: white;
    }
    .sticky-head2{
        position: sticky;
        bottom:0;
        z-index: 999;
        background: white;
    }
    .custom-tbl tr td,
    .custom-tbl tr td a,
    .custom-tbl tr td b,
    .custom-tbl tr td table tr td
    {
        font-size: 10px !important;
    }
    .custom-tbl tr td:nth-child(4),
    .custom-tbl tr td:nth-child(5) {
        vertical-align: top;
    }
    .badge{font-size:12px;}
    .select-has-float label{
        margin-left: 16px;
        margin-top: -5px;
        background: #fff;
    }
    .ui-autocomplete {
        max-height: 200px;
        overflow-y: auto;
        overflow-x: hidden;
        padding-right: 20px;  /* To avoid scrollbar issues */
    }
    .ui-autocomplete {
        z-index: 1050 !important;  /* Adjust z-index to be higher than the modal */
    }
    .close span
    {
        font-size: x-large !important;
    }
    @media (max-width: 767px) {
    .hide-mobile
    {
        display: none;
    }
    .modal.left .modal-dialog, .modal.right .modal-dialog
    {
        width: 90% !important;
    }

    .select2-container{
        max-width: 85%;
        width: 85%;
    }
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
                        title="Create IOU" id="addIOUBtn"><i class="fa fa-plus-square"></i> Add New</button>
                </li>
            </ul><!-- /.breadcrumb -->

        </div>

        <div class="page-content">
            <div class="panel panel-info">
                
                <div class="panel-body table-responsive panel-mobile">
                    <table id="dataTable" class="table table-bordered table-sm dtable custom-tbl results-data-table" style="width:100%;">
                        <thead>
                            <tr>
                                <th class="bg-primary text-white">SL.</th>
                                <th class="bg-primary text-white">IOU No</th>
                                <th class="bg-primary text-white">Date</th>
                                <th class="bg-primary text-white">Request/Received/Receivable</th>
                                <th class="bg-primary text-white">Adjusted/Due</th>
                                <th class="bg-primary text-white">Generated By</th>
                                <th class="bg-primary text-white">Approve Status</th>
                                <th class="bg-primary text-white">Send Status</th>
                                <th class="bg-primary text-white">Finance Status</th>
                                <th class="bg-primary text-white">Payment Date</th>
                                <th class="bg-primary text-white">Action</th>
                            </tr>
                        </thead>
                        <tbody>

                        </tbody>
                    </table>
                    
                </div>
                <div id="result-data-cards-mobile" class="m-3">
                </div>
            </div>
        </div>
    </div>
</div>

<!-- START :: Modal -->
<div class="modal fade bd-example-modal-lg" id="store_or_update_modal" role="dialog" aria-labelledby="myLargeModalLabel" aria-hidden="true">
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
                        <div class="col-md-3 mt-3">
                            <div class="form-group has-float-label select-has-float">
                                <select name="hr_unit_id" id="hr_unit_id" class="form-control select2">
                                    <option value="">Select Name</option>
                                    @foreach($units as $unit)
                                        <option value="{{ $unit->hr_unit_id }}">{{ $unit->hr_unit_name }}</option>
                                    @endforeach
                                </select>
                                <label for="hr_unit_id">Unit</label>
                            </div>
                        </div>
                        <div class="col-md-3 mt-2">
                            <div class="form-group has-float-label">
                                <input type="date" name="iou_date" id="iou_date" class="form-control">
                                <input type="hidden" name="iou_limit" id="iou_limit" value="{{$iou_limit}}" class="form-control">
                                <input type="hidden" name="employee_due" id="employee_due" class="form-control">
                                <label for="iou_date">Date</label>
                            </div>
                        </div>
                        <div class="col-md-3 mt-3">
                            <div class="custom-control custom-checkbox custom-checkbox-color-check">
                                <input type="checkbox" value="0" onclick="onChangeCategory()" name="iou_category" class="custom-control-input bg-primary" id="iou_category" >
                                <label class="custom-control-label" for="iou_category"> <p>Loan</p></label>
                            </div>
                        </div>
                        <div class="col-md-12 table-responsive" id="regular-iou" style="height: 300px;overflow:auto;">
                            <table class="table table-bordered table-sm" id="po_table">
                                <thead>
                                    <th class="bg-primary text-white text-center sticky-head">Reference No</th>
                                    <th class="bg-primary text-white text-center sticky-head">Date</th>
                                    <th class="bg-primary text-white text-center sticky-head">Qty</th>
                                    <th class="bg-primary text-white text-center sticky-head">Amount (BDT)</th>
                                    <th class="bg-primary text-white text-center sticky-head"><i class="fa fa-trash text-white"></i></th>
                                </thead>
                                <tbody>
                                </tbody>
                                <tfoot>
                                    <tr>
                                        <td class="sticky-head2"><button class="btn btn-success btn-sm" type="button" id="addMoreRow"><i class="fa fa-plus-square"></i></button></td>
                                        <td class="text-right  sticky-head2"><b>Total</b></td>
                                        <td class="sticky-head2"><input type="text" name="total_qty" id="total_qty" class="form-control text-center" readonly></td>
                                        <td class="sticky-head2"><input type="text" name="total_amount" id="total_amount" class="form-control text-right" readonly></td>
                                        <td class="sticky-head2"></td>
                                    </tr>
                                </tfoot>
                            </table>
                        </div>
                        <div class="col-md-12 table-responsive hide" id="loan-iou">
                            <table class="table table-bordered table-sm"]]>
                                <thead>
                                    <th class="bg-primary text-white text-center sticky-head">Employee</th>
                                    <th class="bg-primary text-white text-center sticky-head">Name</th>
                                    <th class="bg-primary text-white text-center sticky-head">Department</th>
                                    <th class="bg-primary text-white text-center sticky-head">Designation</th>
                                    <th class="bg-primary text-white text-center sticky-head">Amount (BDT)</th>
                                    <!-- <th class="bg-primary text-white text-center sticky-head"><i class="fa fa-trash text-white"></i></th> -->
                                </thead>
                                <tbody>
                                    <tr id="self_loan">
                                        <td class="text-center">
                                            {{ auth()->user()->associate_id }}
                                            @if(auth()->user()->can('Other User Loan Create'))
                                            <a onClick="showOtherLoan()" class="btn btn-sm btn-outline-primary text-right pull-right"><i class="fa fa-users"></i></a>
                                            @endif
                                        </td>
                                        <td class="text-center">{{ auth()->user()->name }}</td>
                                        <td class="text-center">{{ $self_info['department']??null }}</td>
                                        <td class="text-center">{{ $self_info['designation']??null }}</td>
                                        <td>
                                            <input type="hidden" name="id" id="self_id" value="{{ auth()->user()->id }}">
                                            <input type="text"  id="form_data_amount_0" name="form_data[0][amount]" class="form-control text-right amount" autocomplete="off" />
                                        </td>
                                    </tr>
                                    <tr id="other_loan" class="hide">
                                        <td class="text-center"><input type="text" data-type="associateid" name="associate_id" id="associate_1" class="form-control autocomplete_txt" placeholder="Search Employee..." autofocus="autofocus" autocomplete="off" ></td>
                                        <td><p id="name_1"></p></td>
                                        <td>
                                            <input type="hidden" name="id" id="id_1" value="">
                                            <p id="department_1"></p></td>
                                        <td><p id="designation_1"></p></td>
                                        <td>
                                            <input type="text"  id="form_data_amount_0" name="form_data[0][amount]" class="form-control text-right amount" autocomplete="off" />
                                        </td>
                                    </tr>
                                </tbody>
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
                                    <li><strong>Unit :</strong> <span id="hr_unit"></span></li>
                                    <li><strong>IOU NO :</strong> <span id="viou_code"></span></li>
                                    <li><strong>Generated By:</strong> <span id="receiver"></span></li>
                                </ul>
                            </div>
                            <div class="col-6">
                                <ul class="list-unstyled mb0 pull-right">
                                    <li><strong>Date :</strong> <span id="viou_date"></span></li>
                                    <li><strong>Approved By:</strong> <span id="approver"></span></li>
                                </ul>
                            </div>
                        </div>
                    </div>
                    <div class="table-responsive">
                        <table class="table table-bordered table-hover" id="regular-view-iou">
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
                        <table class="table table-bordered table-hover hide" id="loan-view-iou">
                            <thead>
                                <th class="text-center">ID No</th>
                                <th class="text-center">Name</th>
                                <th class="text-center">Department</th>
                                <th class="text-center">Designation</th>
                                <th class="text-center">Amount (BDT)</th>
                            </thead>
                            <tbody></tbody>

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
<div class="modal right fade" id="right_modal_navbar" data-keyboard="false" data-backdrop="static" role="dialog" aria-labelledby="right_modal_navbar">
    <div class="modal-dialog modal-md navbar-modal" role="document" >
        <div class="modal-content custom-mobile-filter">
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
                                <div class="input-group input-group-md mb-3 d- attribute-active">
                                    <select name="user_id[]" class="form-control rounded select2 custom-mobile-filter-item" multiple data-placeholder="Choose Employee" id="user_id">
                                        <option value="">Select Please</option>
                                        @if (!$users->isEmpty())
                                        @foreach ($users as $user)
                                            <option value="{{$user->id}}">{{$user->name}}</option>
                                        @endforeach
                                    @endif
                                    </select>
                                </div>

                                <label for="user_id">Employee</label>
                             </div>
                        </div>
                        <div class="col-md-12">
                            <div class="form-group has-float-label custom-mobile-filter-item">
                                <input type="text" name="iou_no" id="iou_no" class="form-control">
                                 <label for="buyer">IOU No</label>
                             </div>
                        </div>
                        <div class="col-md-12">
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group has-float-label custom-mobile-filter-item">
                                        <input type="date" name="iou_from_date" id="iou_from_date" class="form-control">
                                        <label for="buyer">From IOU Date</label>
                                     </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group has-float-label custom-mobile-filter-item">
                                        <input type="date" name="iou_to_date" id="iou_to_date" class="form-control">
                                        <label for="buyer">To IOU Date</label>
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
<div class="modal" id="POdetailsModel">
	<div class="modal-dialog modal-xl">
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
<!-- END :: Modal -->
@endsection

@section('page-script')

<!-- <script src="https://code.jquery.com/ui/1.12.1/jquery-ui.min.js"></script> -->
<script src="{{asset('assets/js/jquery-ui.js')}}"></script>
<script>
$('#user_id').select2({
        tags: true,
        templateResult: function(option) {
            if(option.element && (option.element).hasAttribute('hidden')){
                return null;
            }
            return option.text;
        }
    });
var table;
var po_list = [];
var options = '';
var data_arr = [];
$(document).ready(function(){
    $('body').addClass('sidebar-main-menu');
    table = $('#dataTable').DataTable({
        "drawCallback": function( settings ) {
            // functions for mobile view
            if (window.innerWidth <= 768){
                console.log('ready-mobile');

                const cardContainer = customMobileTable(document.body.innerHTML);
                document.querySelector('.results-data-table').style.display = 'none';
                $("#result-data-cards-mobile").empty().html(cardContainer.innerHTML);
                
                const panelMob = document.querySelectorAll('.panel-mobile');
                panelMob.forEach(item => {
                    item.classList.remove('table-responsive');
                    // item.classList.add('p-0 m-0');
                })

                const filterRows = document.querySelectorAll('.custom-mobile');
                filterRows.forEach(item => {
                    item.classList.remove('col-sm-12','col-md-6');
                    item.classList.add('col');
                    item.classList.add('mb-2');
                });
                
                const btn_filterItems = document.querySelectorAll('.custom-mobile-filter button');

                btn_filterItems.forEach(item => {
                    item.classList.remove('btn-sm');
                    item.classList.add('btn-lg');
                });

                const item_filterItems = document.querySelectorAll('.custom-mobile-filter-item');

                item_filterItems.forEach(item =>{
                    // item.classList.remove('col-sm-12','col-md-6');
                    // item.classList.add('col');
                    item.classList.add('text-left');
                    item.style.maxWidth = '85% !important';
                    item.style.width = '85% !important';
                })

                const filterButtons = document.querySelectorAll('.dt-buttons button');
                filterButtons.forEach(item => {
                    if (!item.textContent.includes('Filter'))
                    {
                        item.style.display = 'none';
                    }
                    else
                    {
                        // const parentElement = item.closest('.float-right');
                        // if (parentElement) {
                        //     parentElement.classList.remove('float-right');
                        //     parentElement.classList.add('float-left');
                        // }
                        // const cardDiv = item.closest('.row')
                        // cardDiv.appendChild(cardContainer);

                        item.classList.remove('btn-sm');
                        item.classList.add('btn-lg');
                        
                    }
                });
            }
        },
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
        "pageLength": 15, //number of data show per page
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
                data.iou_no = $("#form-filter #iou_no").val();
                data.iou_from_date = $("#form-filter #iou_from_date").val();
                data.iou_to_date = $("#form-filter #iou_to_date").val();
                data.user_id = $("#form-filter #user_id").val();
                data._token       = "{{csrf_token()}}";
            }
        },
        "columnDefs": [{
                "targets": [10],
                "orderable": false,
                "className": "text-center"
            },
            {
                "targets": [0,1,2,5,6,7,8,9],
                "className": "text-center"
            },
            {
                "targets": [3,4],
                "className": "text-right"
            },

        ],
        "dom": "<'row'<'col-sm-12 col-md-6 custom-mobile'l><'col-sm-12 col-md-6 custom-mobile' <'float-right'B>>>" +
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
                "title": "{{ $title }} List",
                "filename": "{{ strtolower(str_replace(' ','-',$title)) }}-list",
                "exportOptions": {
                    columns: ':visible:not(:eq(10))'
                }
            },
            {
                "extend": 'excel',
                'text':'Excel',
                'className':'btn btn-secondary btn-sm text-white',
                "title": "{{ $title }} List",
                "filename": "{{ strtolower(str_replace(' ','-',$title)) }}-list",
                "exportOptions": {
                    columns: ':visible:not(:eq(10))'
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

    $('#btn-filter').click(function () {
        table.ajax.reload();
    });

    $('#btn-reset').click(function () {
        $('#form-filter')[0].reset();
        $('#user_id').val('').trigger("change");
        table.ajax.reload();
    });

    $(document).on('click','#addIOUBtn',function(){
        po_list = [];
        employeeDue();
        $.ajax({
            url: `{{url('pms/iou-po-list')}}`,
            type: "GET",
            success: function (data) {
                po_list = data;
                if(po_list.length > 0)
                {
                    options = '';
                    po_list.forEach(value => {
                        options += `<option value="${value.id}" data-qty="${value.qty}" data-amount="${value.amount}" data-po_date="${value.po_date}">${value.reference_no}</option>`;
                    });
                    $('#store_or_update_form')[0].reset();
                    $('#store_or_update_form #update_id').val('');
                    $('#store_or_update_form #hr_unit_id').val('').trigger('change');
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
                            <td style="width:200px;">
                                <div class="form-group">
                                <div class="input-group input-group-md mb-3 d- attribute-active">
                                    <select id="form_data_po_id_1" name="form_data[1][po_id]" onchange="setPoData(1, this)" class="form-control po_id select2 rounded" required>
                                        <option value="">Select Please</option>
                                        ${options}
                                    </select>
                                </div>
                            </div>
                            </td>
                            <td><input type="text" readonly  id="form_data_po_date_1" name="form_data[1][po_date]" class="form-control text-right po_date"/></td>
                            <td><input type="text" readonly  id="form_data_qty_1" name="form_data[1][qty]" class="form-control text-center qty"/></td>
                            <td><input type="text" onkeyup="calculateTotal()"  id="form_data_amount_1" name="form_data[1][amount]" class="form-control text-right amount"/></td>
                            <td></td>
                        </tr>`;
                        $('#store_or_update_form #po_table tbody').empty().html(thtml);
                        $('.select2').select2({
                            placeholder: 'Search for an option',
                            allowClear: true,
                            dropdownParent: $('#store_or_update_modal'),
                            escapeMarkup: function (m) {
                                return m;
                            },
                        });
                }
            },
            error: function (xhr, ajaxOption, thrownError) {
                console.log(thrownError + '\r\n' + xhr.statusText + '\r\n' + xhr.responseText);
            }
        });


    });
    
    //let count = 1;
    function addMoreRow()
    {
        var x = [];
        $("#regular-iou tbody tr").each(function(){
            var ts = $(this).attr('id');
            ts = ts.split('_');
            x.push(ts[1]);
        });

        let tr_lng = Math.max.apply(Math,x);
        let count = parseInt(tr_lng) + 1;
        console.log(tr_lng+', '+count);
        let trhtml = `<tr id="row_${count}">
                <td style="width:200px;">
                    <select id="form_data_po_id_${count}" name="form_data[${count}][po_id]" onchange="setPoData(${count}, this)" class="form-control po_id select2 rounded" required>
                        <option value="">Select Please</option>
                        ${options}
                    </select>
                </td>
                <td><input type="text" readonly  id="form_data_po_date_${count}" name="form_data[${count}][po_date]" class="form-control text-right po_date"/></td>
                <td><input type="text" readonly  id="form_data_qty_${count}" name="form_data[${count}][qty]" class="form-control text-center qty"/></td>
                <td><input type="text"  id="form_data_amount_${count}"  onkeyup="calculateTotal()" name="form_data[${count}][amount]" class="form-control text-right amount"/></td>
                <td class="text-center"><button type="button" class="btn btn-danger btn-sm removeRow"><i class="fa fa-minus-square"></i></button></td>
            </tr>`;
        $('#store_or_update_form #po_table tbody').append(trhtml);
        $('.select2').select2({
            placeholder: 'Search for an option',
            allowClear: true // Optional: Adds a clear button
        });
    }
    $(document).on('click','#addMoreRow',function(){
        addMoreRow();
    });
    $(document).on('click','.removeRow',function(){
        var idn = $(this).closest('tr');
        var selected_ijo = idn.find('select.po_id').val();
        data_arr = $.grep(data_arr, function(value) {
            return value != selected_ijo;
        });
        
        idn.remove();
        count--;
        calculateTotal();
    });
    $(document).on('click','.edit_item',function(){
        const id = $(this).data('id');
        employeeDue();
        $('#store_or_update_form #po_table tbody').empty();
        if (id) {
            po_list = [];
            $.ajax({
                url: `{{url('pms/iou-po-list')}}?iou_id=${id}`,
                type: "GET",
                success: function (response) {
                    po_list = response;
                    if(po_list.length > 0)
                    {
                        options = '';
                        po_list.forEach(value => {
                            options += `<option value="${value.id}" data-qty="${value.qty}" data-amount="${value.amount}" data-po_date="${value.po_date}">${value.reference_no}</option>`;
                        });
                        $.ajax({
                            url: "{{url('pms/iou')}}/"+id,
                            type: "GET",
                            success: function (data) {
                                if(data.status == 'error'){
                                    $.notify(data.message,data.status);
                                }else{
                                    $('#store_or_update_form #update_id').val(id);
                                    $('#store_or_update_form #hr_unit_id').val(data.iou.hr_unit_id).trigger('change');
                                    $('#store_or_update_form #iou_date').val(data.iou.iou_date);
                                    $('#store_or_update_form #remarks').val(data.iou.remarks);
                                    if(data.iou.po.length > 0)
                                    {
                                        let month_text = ["Jan", "Feb", "Mar", "Apr", "May", "Jun", "Jul", "Aug", "Sep", "Oct", "Nov", "Dec"];
                                        data.iou.po.forEach((po,row) => {
                                            row++;
                                            let date = new Date(po.po_date);
                                            let po_date = date.getDate()+'-'+month_text[date.getMonth()]+'-'+date.getFullYear();
                                            let trhtml = '';
                                            trhtml += `<tr id="row_${row}">
                                                    <td style="width:200px;">
                                                        <select id="form_data_po_id_${row}" name="form_data[${row}][po_id]" onchange="setPoData(${row}, this)" class="form-control po_id select2" required>
                                                            <option value="">Select Please</option>
                                                            ${options}
                                                        </select>
                                                    </td>
                                                    <td><input type="text" readonly  id="form_data_po_date_${row}" name="form_data[${row}][po_date]" value="${po_date}" class="form-control text-right po_date"/></td>
                                                    <td><input type="text" readonly  id="form_data_qty_${row}" name="form_data[${row}][qty]" value="${po.pivot.qty}" class="form-control text-center qty"/></td>
                                                    <td><input type="text" onkeyup="calculateTotal()"  id="form_data_amount_${row}" name="form_data[${row}][amount]" value="${po.pivot.amount}" class="form-control text-right amount"/></td>`;
                                            if(row !== 1)
                                            {
                                                trhtml += `<td class="text-center"><button type="button" class="btn btn-danger btn-sm removeRow"><i class="fa fa-minus-square"></i></button></td>`;
                                            }else{
                                                trhtml += `<td class="text-center"></td>`;
                                            }
                                            trhtml += `</tr>`;
                                            $('#store_or_update_form #po_table tbody').append(trhtml);
                                            $('.select2').select2({
                                              placeholder: 'Search for an option',
                                              allowClear: true // Optional: Adds a clear button
                                            });
                                            $(`#form_data_po_id_${row}`).val(po.id).trigger("change");

                                        });
                                    }
                                    calculateTotal();
                                    $('#store_or_update_modal').modal({
                                        keyboard: false,
                                        backdrop: 'static',
                                    });
                                    $('#store_or_update_modal .modal-title').html(
                                        '<i class="fas fa-edit text-white"></i> <span>Edit ' + data.iou.iou_code + '</span>');
                                    $('#store_or_update_modal #save-btn').html('<i class="fa fa-floppy-o"></i> Update');

                                }
                            },
                            error: function (xhr, ajaxOption, thrownError) {
                                console.log(thrownError + '\r\n' + xhr.statusText + '\r\n' + xhr.responseText);
                            }
                        });
                    }
                },
                error: function (xhr, ajaxOption, thrownError) {
                    console.log(thrownError + '\r\n' + xhr.statusText + '\r\n' + xhr.responseText);
                }
            });
        }
    });

    $(document).on('click','.view_item',function(){
        const id = $(this).data('id');
        $('#view_modal table tbody').empty();
        $.ajax({
            url: "{{url('pms/iou')}}/"+id,
            type: "GET",
            success: function (data) {
                if(data.status == 'error'){
                    $.notify(data.message,data.status);
                }else{
                    $('#view_modal #viou_code').text(data.iou.iou_code);
                    $('#view_modal #hr_unit').text(data.iou.unit.hr_unit_name);
                    $('#view_modal #viou_date').text(data.iou.iou_date);
                    
                    $('#view_modal #approver').text(data.iou.iou_approver ? data.iou.iou_approver.name : '');
                    $('#view_modal #vremarks').text(data.iou.remarks);
                    let total_qty = 0;
                    let total_amount = 0;
                    if(data.iou.iou_category == 0 && data.iou.po.length > 0)
                    {
                        $('#view_modal #receiver').text(data.iou.employee.name);
                        let trhtml = '';
                        let month_text = ["Jan", "Feb", "Mar", "Apr", "May", "Jun", "Jul", "Aug", "Sep", "Oct", "Nov", "Dec"];
                        data.iou.po.forEach((po,row) => {
                            row++;
                            let date = new Date(po.po_date);
                            let po_date = date.getDate()+'-'+month_text[date.getMonth()]+'-'+date.getFullYear();

                            trhtml += `<tr>
                                    <td class="text-center"><a href="javascript:void(0)" onclick="purchaseOrderDetails($(this))" class="btn btn-link" data-src="{{url('pms/purchase/order-list/${po.id}/show')}}">${po.reference_no}</a></td>
                                    <td class="text-center">${po_date}</td>
                                    <td class="text-right">${po.pivot.qty}</td>
                                    <td class="text-right">${po.pivot.amount}</td>
                            </tr>`;
                            total_qty += po.pivot.qty > 0 ? parseFloat(po.pivot.qty) : 0 ;
                            total_amount += po.pivot.amount > 0 ? parseFloat(po.pivot.amount) : 0 ;

                        });

                        $("#regular-view-iou").removeClass('hide');
                        $('#loan-view-iou').addClass('hide');
                        $('#view_modal table tbody').append(trhtml);
                        $('#vtotal_qty b').text(total_qty);
                        $('#vtotal_amount b').text(parseFloat(total_amount).toLocaleString('en-US'));
                    }
                    if(data.iou.iou_category == 1)
                    {
                        $('#view_modal #receiver').text(data.iou.receiver.name);
                        let trhtml = '';
                        trhtml += `<tr>
                                    <td class="text-center">${data.iou.associate_id}</td>
                                    <td class="text-center">${data.iou.name}</td>
                                    <td class="text-right">${data.iou.department}</td>
                                    <td class="text-right">${data.iou.designation}</td>
                                    <td class="text-right">${data.iou.total_amount}</td>
                            </tr>`;
                        $("#regular-view-iou").addClass('hide');
                        $('#loan-view-iou').removeClass('hide');
                        $('#view_modal table tbody').append(trhtml);
                        $('#vtotal_qty b').text(data.iou.total_amount);
                        $('#vtotal_amount b').text(parseFloat(data.iou.total_amount).toLocaleString('en-US'));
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

// Function to make card like elements from the table
function customMobileTable(response) {
    const parser = new DOMParser();
    const doc = parser.parseFromString(response, 'text/html');
    const tables = doc.querySelectorAll('.results-data-table');
    const tableContainer = doc.createElement('div');
    tableContainer.className = 'table-container';

    const emptyTable = doc.querySelector('.dataTables_empty');
    if (emptyTable) {
        const layoutContainer = doc.createElement('div');
        layoutContainer.className = 'row-container iq-card iq-card-body text-center m-2';
        layoutContainer.style.boxShadow = '0px 0px 5px rgba(0, 0, 0, 0.2)';
        layoutContainer.appendChild(emptyTable);
        tableContainer.appendChild(layoutContainer);
        return tableContainer;
    }
    
    tables.forEach(table => {
        // table.classList.add('table-responsive');
        // const rows = table.querySelectorAll(':scope > tr');
        const rows = table.querySelectorAll(':scope > tbody > tr, :scope > tr');
        const headers = table.querySelectorAll(':scope > thead > tr');

        rows.forEach(row => {
            if (row.style.display !== 'none' && !row.classList.contains('hide-mobile')) {
                const cells = row.querySelectorAll(':scope > td');
                
                const layoutContainer = doc.createElement('div');
                layoutContainer.className = 'row-container iq-card iq-card-body';
                layoutContainer.style.boxShadow = '0px 0px 5px rgba(0, 0, 0, 0.2)';

                // Row 0: Date
                const rowDate = doc.createElement('div');
                rowDate.className = 'row';
                const iouNo = createCellDiv('IOU No', cells[1]?.innerHTML.trim(), 'left');
                const dateDiv = createCellDiv('Date', cells[2]?.innerHTML.trim(), 'right');
                rowDate.appendChild(iouNo);
                rowDate.appendChild(dateDiv);

                // Row 1
                const row1 = doc.createElement('div');
                row1.className = 'row';
                const genBy = createCellDiv('Generated By', cells[5]?.innerHTML.trim().replace(/<br\s*\/?>/gi, ' '), 'left');
                row1.appendChild(genBy);

                // Row 2
                const row2 = doc.createElement('div');
                row2.className = 'row';
                const col1row2 = createCellDiv(null, cells[3]?.innerHTML.trim(), 'left');
                const col2row2 = createCellDiv(null, cells[4]?.innerHTML.trim(), 'right');
                row2.appendChild(col1row2);
                row2.appendChild(col2row2);

                // Row 3
                const row3 = doc.createElement('div');
                row3.className = 'row';
                const col1row3 = createCellDiv('Send Stat', cells[7]?.innerHTML.trim(), 'left');
                const financeStatusContent = cells[8]?.innerHTML.trim();
                const col2row3 = createCellDiv(
                    'Finance Stat',
                    financeStatusContent.length > 0 ? financeStatusContent : 'N/A', 
                    'right'
                );
                row3.appendChild(col1row3);
                row3.appendChild(col2row3);

                // Row 3
                const row4 = doc.createElement('div');
                row4.className = 'row';
                const col1row4 = createCellDiv('Payment Date', cells[9]?.innerHTML.trim().replace(/<br\s*\/?>/gi, ' '), 'left');
                row4.appendChild(col1row4);

                const rowButtons = doc.createElement('div');
                rowButtons.className = 'row';
                const actionChoice = createCellDiv('Approval Status', cells[6]?.innerHTML.trim(), 'left');
                rowButtons.appendChild(actionChoice);

                layoutContainer.appendChild(rowDate);
                layoutContainer.appendChild(row1);
                layoutContainer.appendChild(row2);
                layoutContainer.appendChild(row3);
                layoutContainer.appendChild(row4);
                layoutContainer.appendChild(rowButtons);

                tableContainer.appendChild(layoutContainer);
            }
        });
    });

    return tableContainer;

    function createCellDiv(label, value, align) {
        const div = doc.createElement('div');
        div.className = `col text-${align}`;
        if(label != null){
            div.innerHTML = `<strong>${label}:</strong> ${value || ''}`;
        }
        else{
            div.innerHTML = value || '';
        }
        return div;
    }

    function createFullWidthDiv(content) {
        const div = doc.createElement('div');
        div.className = 'col-12';
        div.innerHTML = content || '';
        return div;
    }
}

function unique(array){
    return array.filter(function(el, index, arr) {
        return index === arr.indexOf(el);
    });
}

function setPoData(row, idn = null){    
    var io_number = $(idn, ':selected').val();    
    if(io_number){
        if($.inArray(io_number, data_arr) != -1) {
            alert('This IOU already listed');
            $(idn).closest('tr').find('.removeRow').click();
        } else {
            var idn_amount = $(':selected', idn).data('amount');
            var idn_date = $(':selected', idn).data('po_date');
            var idn_qty = $(':selected', idn).data('qty');
            console.log(idn_amount+', '+idn_date+', '+idn_qty);
            // $(`#form_data_po_date_${row}`).val($(`#form_data_po_id_${row} option:selected`).data('po_date'));
            // $(`#form_data_qty_${row}`).val($(`#form_data_po_id_${row} option:selected`).data('qty'));
            // $(`#form_data_amount_${row}`).val($(`#form_data_po_id_${row} option:selected`).data('amount'));

            $(idn).closest('tr').find('.po_date').val(idn_date);
            $(idn).closest('tr').find('.qty').val(idn_qty);
            $(idn).closest('tr').find('.amount').val(idn_amount);
            calculateTotal();
        }

        $("#po_table tbody tr").each(function(){
            var idn_val = $(this).find('select.po_id :selected').val();
            data_arr.push(idn_val);
        });

        data_arr = unique(data_arr);
        console.log(data_arr);
    }
}

function ChangeApprovalStatus(value,id,code) {
    let row   = table.row($(`#iou_approval_status_${id}`).parent('tr'));
    let url   = "{{ url('pms/iou-approval-status') }}/"+id+"?status="+value;
    swal({
        title: 'Are you sure to change ' + code + ' status?',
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
                swal({icon: 'error',text: 'Somthing went wrong with ajax!'});
            });
        }
    });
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

function employeeDue()
{
    $.ajax({
        url: "{{url('pms/iou-employee-due')}}",
        type: "GET",
        success: function (data) {

            document.getElementById('employee_due').value = parseFloat(data);
        },
        error: function (xhr, ajaxOption, thrownError) {
            console.log(thrownError + '\r\n' + xhr.statusText + '\r\n' + xhr.responseText);
        }
    });
}

function store_data(){
    var active = $('#iou_category').is(':checked');
    var rownumber = $('#po_table tbody tr:last').index();
    if(!$('#hr_unit_id').val())
    {
        $.notify("Please select unit!","error");
    }else if (rownumber < 0) {
        $.notify("Please insert data to table!","error");
    }else{
        const iou_limit = document.getElementById('iou_limit').value;
        const total_amount = document.getElementById('total_amount').value;
        const employee_due = document.getElementById('employee_due').value;

        const iou_amount= parseFloat(total_amount ? total_amount : 0) + parseFloat(employee_due ? employee_due : 0);
        if(active == false && parseFloat(iou_amount) > (iou_limit))
        {   let notify_text = `Total IOU Limit is ${iou_limit}.`;
            if(parseFloat(employee_due) > 0)
            {
                notify_text += ` Your Previous due ${(employee_due ? Math.round(employee_due) : 0)}`;
            }
            let limit = parseFloat(iou_limit - (employee_due ? employee_due : 0));
            notify_text += `Your can create ${limit > 0 ? Math.round(limit) : 0} amount IOU Now`;
            $.notify(notify_text,'error');
        }else{
            let counter = 0;
            if(active == false){
                $('#po_table .po_id').each(function() {
                    if ($(this).val() == '') {
                        counter++;
                    }
                });
            }

            if(counter > 0) {
                $.notify("Please select IJO Reference No!","error");
            }else if(!$('#iou_date').val()) {
                $.notify("Date is required!","error");
            }else{
                let form = document.getElementById('store_or_update_form');
                let formData = new FormData(form);
                formData.append('iou_category', active);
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

}

function onChangeCategory(){
    var active = $('#iou_category').is(':checked');
    if(active){
        $('#regular-iou').addClass('hide');
        $('#loan-iou').removeClass('hide');
    }else{
        $('#loan-iou').addClass('hide');
        $('#regular-iou').removeClass('hide');
    }
}

function showOtherLoan(){
    $('#self_loan').addClass('hide');
    $('#other_loan').removeClass('hide');
}
//auto-complete script

$('.autocomplete_txt').autocomplete({
    source: function(request, response) {
        $.ajax({
            url: `{{url('pms/iou-employee-search')}}`,
            method: 'get',
            data: { keyvalue: request.term },
            success: function(data) {
                response($.map(data, function(item) {
                    return {
                        label: item.label,
                        value: item.associate_id,
                        data: item
                    };
                }));
            }
        });
    },
    autoFocus: false,
    minLength: 1,
    open: function() {
        var autocompleteDropdown = $(this).autocomplete("widget");
        autocompleteDropdown.css('z-index', '1051');  // Ensure it's above the modal
    },
    select: function(event, ui) {
        var item = ui.item.data;
        var id_arr = $(this).attr('id');
        var id = id_arr.split("_");
        $('#associate_' + id[1]).val(item.label);
        $('#id_' + id[1]).val(item.id);
        $('#name_' + id[1]).html(item.name);
        $('#designation_' + id[1]).html(item.designation);
        $('#department_' + id[1]).html(item.department);
    }
});

</script>
@endsection

