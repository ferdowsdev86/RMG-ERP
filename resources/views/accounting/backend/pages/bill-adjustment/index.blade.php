@extends('accounting.backend.layouts.master-layout')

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
                                @if(auth()->user()->canany(['Bill Adjustment Edit']) || auth()->user()->canany(['Bill Approval Finance']))
                                <th class="bg-primary text-white text-center" style="padding-left: 20px;">
                                    <div class="custom-control custom-checkbox">
                                        <input type="checkbox" class="custom-control-input" id="select_all" onchange="select_all()">
                                        <label class="custom-control-label" for="select_all"></label>
                                    </div>
                                </th>
                                @endif
                                <th class="bg-primary text-white">SL.</th>
                                <th class="bg-primary text-white">Unit</th>
                                <th class="bg-primary text-white">Bill No</th>
                                <th class="bg-primary text-white">Bill Date</th>
                                <th class="bg-primary text-white">Reference No</th>
                                <th class="bg-primary text-white">IOU No</th>
                                <th class="bg-primary text-white">Bill Amount</th>
                                <th class="bg-primary text-white">Submitted By</th>
                                <th class="bg-primary text-white">Audited By</th>
                                <th class="bg-primary text-white">Approval Status</th>
                                <th class="bg-primary text-white">Type</th>
                                <th class="bg-primary text-white">Adjustment Status</th>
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

<!-- Start :: Bill Details Modal -->
<div id="right_modal_item" role="dialog" aria-labelledby="right_modal_item"
            class="modal right fade d-none" aria-modal="true" style="display: block; background: rgba(0, 0, 0, 0.5)">
    <div class="modal-dialog modal-lg right-modal-width" role="document" style="width: 95% !important;">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title">
                    <i class="fa fa-angle-left"  data-dismiss="modal" style="border:1px solid #bababa;padding:5px 10px;border-radius:5px;cursor:pointer;font-weight:bold;" onclick="$('#right_modal_item').addClass('d-none');$('#right_modal_item').removeClass('show');"></i>
                    Bill Details
                </h4>
                <button type="button" class="btn btn-danger" onclick="$('#right_modal_item').addClass('d-none');$('#right_modal_item').removeClass('show');" data-dismiss="modal"><i class="fa fa-times-circle"></i> Close</button>
            </div>
            <div class="modal-body pt-0">

            </div>
        </div>
    </div>
</div>
<!-- End :: Bill Detail Modal -->

<!-- Start :: Bill Modal -->
<div class="modal" id="billModal">
    <div class="modal-dialog modal-xl">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title">Bill Settlement Form</h4>
                <button type="button" class="close" data-dismiss="modal">&times;</button>
            </div>

            <form id="billAttachmentForm" enctype="multipart/form-data">
                @csrf
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-12">
                            <div class="row">
                                <div class="col-md-8"><b>Employee: </b><span id="employee_info"></span></div>
                                <div class="col-md-4">
                                    <div class="form-group has-float-label" style="border: 1px solid #dee2e6;border-radius: 5px;padding: 5px;text-align: left;">
                                        <label class="bg-white">Adjustment Type</label>
                                        <div style="display: flex;">
                                            <input type="radio" name="type" id="type_1" class="mr-2" value="1" onchange="setAutoIOUAdjustment()"> Auto
                                            <input type="radio" name="type" id="type_2" class="ml-3 mr-2" value="2" onchange="setManualIOUAdjustment()"> Manual
                                            <input type="radio" name="type" id="type_3" class="ml-3 mr-2" value="3" onchange="setCashPayment()"> Cash
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-12 iou_section d-none">
                                    <div class="form-group has-float-label">
                                        <div class="input-group input-group-md mb-3 d- attribute-active">
                                            <select name="iou[]" multiple class="form-control rounded select2" onchange="setBillAmount()" id="iou_id">
                                                <option value="">Select Please</option>
                                            </select>
                                        </div>
                                        <label for="iou_id">IOU</label>
                                    </div>
                                </div>
                                <div class="col-md-12 cash_ledger_toggle d-none">
                                    <div class="form-group has-float-label">
                                        <div class="input-group input-group-md mb-3 d- attribute-active">
                                            <select name="cash_ledger" class="form-control rounded select2" id="cash_ledger">
                                                <option value="">Select Please</option>
                                                @foreach($cash_ledgers as $cash_ledger)
                                                <optgroup label="[{{ $cash_ledger->code }}] {{ $cash_ledger->name }}">
                                                    @php $coas = json_decode($cash_ledger->coas); @endphp
                                                    @foreach($coas as $coa)
                                                    <option value="{{ $coa->id }}" @if($cash_ledger->unit_id == $coa->unit_id) selected @endif>[{{ $coa->code }}] {{ $coa->name }}</option>
                                                    @endforeach
                                                </optgroup>
                                                @endforeach
                                            </select>
                                        </div>
                                        <label for="cash_ledger">Cash Ledger</label>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-12">
                            <table class="table table-bordered table-sm billTable">
                                <thead class="bg-primary">
                                    <tr>
                                        <th class="text-center">SL</th>
                                        <th class="text-center">Bill No.</th>
                                        <th class="text-center">Unit</th>
                                        <th class="text-center">Reference No.</th>
                                        <th class="text-center">IOU No.</th>
                                        <th class="text-center" style="width: 150px !important;">Amount (BDT)</th>
                                        <th class="text-center" style="width: 100px !important;">Vat (BDT)</th>
                                        <th class="text-center" style="width: 100px !important;">Tax (%)</th>
                                        <th class="text-center" style="width: 140px !important;">Tax (BDT)</th>
                                        <th class="text-center" style="width: 150px !important;">Sub Total (BDT)</th>
                                    </tr>
                                </thead>
                                <tbody>

                                </tbody>
                                <tfoot>
                                    <tr>
                                        <td colspan="8"></td>
                                        <td class="text-right font-weight-bold pr-2">Total</td>
                                        <td class="text-right">
                                            <input type="text" style="width: 150px !important;" readonly class="form-control text-right bg-white font-weight-bold" name="sub_total_amount" id="sub_total_amount" />
                                        </td>
                                    </tr>
                                    <tr>
                                        <td colspan="8"></td>
                                        <td class="text-right font-weight-bold pr-2">(+) Vat</td>
                                        <td class="text-right font-weight-bold">
                                            <input type="text" style="width: 150px !important;" readonly class="form-control text-right bg-white font-weight-bold" name="total_vat_amount" id="total_vat_amount" />
                                        </td>
                                    </tr>
                                    <tr>
                                        <td colspan="8"></td>
                                        <td class="text-right font-weight-bold pr-2">(+) Tax</td>
                                        <td class="text-right font-weight-bold">
                                            <input type="text" style="width: 150px !important;" readonly class="form-control text-right bg-white font-weight-bold" name="total_tax_amount" id="total_tax_amount" />
                                        </td>
                                    </tr>
                                    <tr>
                                        <td colspan="8"></td>
                                        <td class="text-right font-weight-bold pr-2">Grand Total</td>
                                        <td class="text-right font-weight-bold">
                                            <input type="text" style="width: 150px !important;" readonly class="form-control text-right bg-white font-weight-bold" name="total_bill_amount" id="total_bill_amount" />
                                        </td>
                                    </tr>
                                    <tr class="total_iou_amount">
                                        <td colspan="8"></td>
                                        <td class="text-right font-weight-bold pr-2">IOU Amount</td>
                                        <td class="text-right font-weight-bold">
                                            <input type="text" readonly class="form-control text-right bg-white font-weight-bold" name="total_iou_amount" id="total_iou_amount" />
                                            <input type="hidden" style="width: 150px !important;" class="form-control text-right  bg-white" name="total_user_iou_amount" id="total_user_iou_amount" />
                                        </td>
                                    </tr>
                                    <tr class="total_receivable_amount d-none">
                                        <td colspan="8"></td>
                                        <td class="text-right font-weight-bold pr-2">Received Amount</td>
                                        <td class="text-right font-weight-bold">
                                            <input type="text" style="width: 150px !important;" class="form-control text-right bg-white font-weight-bold" name="total_receivable_amount" onkeyup="dueAmount()" id="total_receivable_amount" />
                                        </td>
                                    </tr>
                                    <tr class="total_due_amount">
                                        <td colspan="8">
                                            <div class="form-group receive_cash d-none mb-0 pl-2" style="display: flex;align-items: center;">
                                                <input type="checkbox" name="receive_cash" id="receive_cash" onchange="receiveCash()"> <b class="ml-2">Received Cash</b>
                                            </div>
                                        </td>
                                        <td class="text-right font-weight-bold pr-2">Due Amount</td>
                                        <td class="text-right font-weight-bold">
                                            <input type="text" style="width: 150px !important;" class="form-control text-right bg-white font-weight-bold" name="total_due_amount" id="total_due_amount" readonly />
                                        </td>
                                    </tr>

                                    <tr class="total_payable_amount d-none">
                                        <td colspan="8"></td>
                                        <td class="text-right font-weight-bold pr-2">Payable Amount</td>
                                        <td class="text-right font-weight-bold">
                                            <input type="text" style="width: 150px !important;" class="form-control text-right bg-white font-weight-bold" name="total_payable_amount" id="total_payable_amount" />
                                        </td>
                                    </tr>
                                    <tr>
                                        <td colspan="10">
                                            <div class="form-group has-float-label mt-3">
                                                <textarea class="form-control" id="remarks" name="remarks" rows="2"></textarea>
                                                <label>Remarks</label>
                                            </div>
                                        </td>
                                    </tr>
                                </tfoot>
                            </table>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-danger" data-dismiss="modal"><i class="fa fa-times-circle"></i> Close</button>
                    <button type="button" id="save-btn" class="btn btn-primary" onclick="store_data()"><i class="fa fa-floppy-o"></i> Save</button>
                 </div>
            </form>
        </div>
    </div>
</div>
<!-- End :: Bill Modal -->

<!-- Start :: PO Modal -->
<div class="modal" id="POdetailsModel" style="overflow-y: hidden;">
    <div class="modal-dialog modal-lg modal-po">
        <div class="modal-content">
            <!-- Modal Header -->
            <div class="modal-header po-header" style="cursor: move;">
                <h4 class="modal-title">Purchase Order</h4>
                <button type="button" class="close" data-dismiss="modal">&times;</button>
            </div>
            <!-- Modal body -->
            <div class="modal-body" id="body" style="cursor: move;overflow-x:hidden;overflow-y: auto;height:600px;">

            </div>
            <!-- Modal footer -->
            <div class="modal-footer">
                <button type="button" class="btn btn-danger" data-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>
<!-- End :: PO Modal -->

<!-- Start :: Search Modal -->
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
                                <div class="input-group input-group-md mb-3 d- attribute-active">
                                    <select name="unit_id" class="form-control rounded select2" id="unit_id">
                                        <option value="">Select Please</option>
                                        @if (!collect($units)->isEmpty())
                                        @foreach ($units as $unit)
                                        <option value="{{$unit->hr_unit_id}}">{{$unit->hr_unit_name}}</option>
                                        @endforeach
                                        @endif
                                    </select>
                                </div>
                                <label for="unit_id">Unit</label>
                            </div>
                        </div>

                        <div class="col-md-12">
                            <div class="form-group has-float-label">
                                <input type="text" name="bill_no" id="bill_no" class="form-control">
                                 <label for="bill_no">Bill No</label>
                             </div>
                        </div>
                        <div class="col-md-12">
                            <div class="form-group has-float-label">
                                <input type="text" name="po_no" id="po_no" class="form-control">
                                 <label for="po_no">PO Reference No</label>
                             </div>
                        </div>
                        <div class="col-md-12">
                            <div class="form-group has-float-label">
                                <input type="text" name="grn_no" id="grn_no" class="form-control">
                                 <label for="grn_no">GRN Reference No</label>
                             </div>
                        </div>
                        <div class="col-md-12">
                            <div class="form-group has-float-label">
                                <input type="text" name="challan_no" id="challan_no" class="form-control">
                                 <label for="challan_no">Challan No</label>
                             </div>
                        </div>
                        <div class="col-md-12">
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group has-float-label">
                                        <input type="date" name="bill_from_date" id="bill_from_date" class="form-control">
                                        <label for="bill_from_date">From Bill Date</label>
                                     </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group has-float-label">
                                        <input type="date" name="bill_to_date" id="bill_to_date" class="form-control">
                                        <label for="bill_to_date">To Bill Date</label>
                                     </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-12">
                            <div class="form-group has-float-label">
                                <input type="text" name="bill_amount" id="bill_amount" class="form-control">
                                 <label for="bill_amount">Bill Amount</label>
                             </div>
                        </div>

                        <div class="col-md-12">
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group has-float-label">
                                        <input type="text" name="bill_min_amount" id="bill_min_amount" class="form-control">
                                        <label for="bill_min_amount">Bill Min Amount</label>
                                     </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group has-float-label">
                                        <input type="text" name="bill_max_amount" id="bill_max_amount" class="form-control">
                                        <label for="bill_max_amount">Bill Max Amount</label>
                                     </div>
                                </div>
                            </div>
                        </div>


                        <div class="col-md-12">
                            <div class="form-group has-float-label">
                                <div class="input-group input-group-md mb-3 d- attribute-active">
                                    <select name="created_by" class="form-control rounded select2" id="created_by">
                                        <option value="">Select Please</option>
                                        @if (!$users->isEmpty())
                                        @foreach ($users as $user)
                                            <option value="{{$user->id}}">{{$user->name}}</option>
                                        @endforeach
                                    @endif
                                    </select>
                                </div>
                                <label for="created_by">Employee</label>
                             </div>
                        </div>

                        <div class="col-md-12">
                            <div class="form-group has-float-label">
                                <div class="input-group input-group-md mb-3 d- attribute-active">
                                    <select name="finance_status" class="form-control rounded select2" id="finance_status">
                                        <option value="">Select Please</option>
                                        <option value="1">Pending</option>
                                        <option value="2">Approved</option>
                                    </select>
                                </div>
                                <label for="finance_status">Approve Status</label>
                            </div>
                        </div>
                        <div class="col-md-12">
                            <div class="form-group has-float-label">
                                <div class="input-group input-group-md mb-3 d- attribute-active">
                                    <select name="adjustment_status" class="form-control rounded select2" id="adjustment_status">
                                        <option value="">Select Please</option>
                                        <option value="1">Not Adjusted</option>
                                        <option value="2">Adjusted</option>
                                    </select>
                                </div>
                                <label for="adjustment_status">Adjustment Status</label>
                            </div>
                        </div>

                    </div>

                </div>

                <div class="modal-footer" style="position: fixed;
                bottom: 0;
                width: 100%;
                background: white;
                z-index: 99999;">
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
<!-- End :: Search Modal -->

<!-- Start :: Bill Details Modal -->
<div id="journalModal" role="dialog" aria-labelledby="right_modal_item" class="modal right fade d-none" aria-modal="true" style="display: block; background: rgba(0, 0, 0, 0.5)">
    <div class="modal-dialog modal-lg right-modal-width" role="document" style="width: 95% !important;">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title">
                    <i class="fa fa-angle-left"  data-dismiss="modal" style="border:1px solid #bababa;padding:5px 10px;border-radius:5px;cursor:pointer;font-weight:bold;" onclick="$('#journalModal').addClass('d-none');$('#journalModal').removeClass('show');"></i>
                    Journal Details
                </h4>
                <a href="javascript:" class="btn btn-sm btn-primary" onclick="return printFunction();">Print</a>
                <!-- <button type="button" class="btn btn-danger" onclick="$('#journalModal').addClass('d-none');$('#journalModal').removeClass('show');" data-dismiss="modal"><i class="fa fa-times-circle"></i> Close</button> -->
            </div>
            <div class="modal-body" id="printArea">

            </div>
        </div>
    </div>
</div>
<!-- End :: Bill Detail Modal -->
@endsection

@section('page-script')
<script src="{{ asset('assets/js/simple-print.min.js') }}"></script>
<script src="{{asset('assets/js/jquery-ui.js')}}"></script>
<script src="{{ asset('assets/js/moment.min.js')}}"></script>
<script>
var table;
let ids = [];
let iou_list = [];
let btnDisable = false;
$(document).ready(function(){
    $('body').addClass('sidebar-main');
    $("#POdetailsModel").draggable({
      handle: ".po-header" // Set the header as the handle for dragging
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
            "url": "{{url('accounting/bill-adjustment-data')}}",
            "type": "POST",
            "data": function (data) {
                data.unit_id = $("#form-filter #unit_id").val();
                data.created_by = $("#form-filter #created_by").val();
                data.po_no = $("#form-filter #po_no").val();
                data.grn_no = $("#form-filter #grn_no").val();
                data.challan_no = $("#form-filter #challan_no").val();
                data.bill_no = $("#form-filter #bill_no").val();
                data.bill_from_date = $("#form-filter #bill_from_date").val();
                data.bill_to_date = $("#form-filter #bill_to_date").val();
                data.bill_amount = $("#form-filter #bill_amount").val();
                data.bill_min_amount = $("#form-filter #bill_min_amount").val();
                data.bill_max_amount = $("#form-filter #bill_max_amount").val();
                data.finance_status = $("#form-filter #finance_status").val();
                data.adjustment_status = $("#form-filter #adjustment_status").val();
                data._token       = "{{csrf_token()}}";
            }
        },
        "columnDefs": [{
                @if(auth()->user()->canany(['Bill Adjustment Edit']))
                "targets": [0,1,2,3,4,5,6,7,8,9,10,11,12],
                @else
                "targets": [0,1,2,3,4,5,6,7,8,9,10,11],
                @endif
                "orderable": false,
            },
            {
                @if(auth()->user()->canany(['Bill Adjustment Edit']))
                "targets": [0,1,2,3,4,5,6,8,9,10,11,12],
                @else
                "targets": [0,1,2,3,4,5,7,8,9,10,11],
                @endif
                "className": "text-center"
            },
            {

                @if(auth()->user()->canany(['Bill Adjustment Edit']))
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
            @if(auth()->user()->canany(['Bill Approval Finance']))
            {
                'className':'btn btn-primary btn-sm approve-btn d-none text-white',
                'text':'<i class="fa fa-check-circle"></i> Approve All <span class="badge badge-light selected_ids">'+(ids.length)+'</span>',
                action:function(e,dt,node,config){
                    let url   = "{{ url('accounting/bill-finance-status') }}";
                    if(ids.length > 0)
                    {
                        swal({
                            title: 'Are you sure to approve all bill?',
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
                                    data: {ids:ids,finance_status:1,_token:"{{csrf_token()}}"},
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
            @if(auth()->user()->canany(['Bill Approval Finance']))
            {
                'className':'btn btn-primary btn-sm reject-btn d-none text-white',
                'text':'<i class="fa fa-times-circle"></i> Reject All <span class="badge badge-light selected_ids">'+(ids.length)+'</span>',
                action:function(e,dt,node,config){
                    let url   = "{{ url('accounting/bill-finance-status') }}";
                    if(ids.length > 0)
                    {
                        swal({
                            title: 'Are you sure to reject all bill?',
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
                                    data: {ids:ids,finance_status:2,_token:"{{csrf_token()}}"},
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
            @if(auth()->user()->canany(['Bill Adjustment Edit']))
            {
                'className':'btn btn-primary btn-sm bill-btn d-none text-white',
                'text':'<i class="fa fa-plus-circle"></i> Adjust Bill',
                action:function(e,dt,node,config){
                    $.ajax({
                        url: "{{url('accounting/bill-info')}}",
                        type: 'POST',
                        dataType: 'JSON',
                        data: {ids:ids,_token:"{{csrf_token()}}"},
                    })
                    .done(function(response) {
                        btnDisable = false;
                        $('#billModal #employee_info').text('');
                        $('#billModal #remarks').val('');
                        $('.total_iou_amount,.total_due_amount').removeClass('d-none');
                        $('.iou_section,.receive_cash,.total_receivable_amount,.total_payable_amount').addClass('d-none');
                        $('#billModal #type_1').prop('checked',true);
                        $('#billModal #type_2').prop('checked',false);
                        $('#billModal #receive_cash').prop('checked',false);
                        $('#billModal table tbody').empty();
                        $('#sub_total_amount,#total_vat_amount,#total_tax_amount,#total_bill_amount,#total_iou_amount,#total_user_iou_amount,#total_receivable_amount,#total_payable_amount').val('0.00');
                        $('#billModal .iou_section #iou_id').val('').trigger('change');
                        if (response.status=='success') {
                            $('#billModal').modal({
                                keyboard: false,
                                backdrop: 'static',
                            });
                            $('#billModal #employee_info').text(response.employee);
                            iou_list = [];
                            if(response.iou_list.length > 0)
                            {
                                iou_list = response.iou_list;
                                let iou_options = '<option value="">Select Please</option>';
                                Object.values(response.iou_list).forEach((item,key) => {
                                    iou_options += `<option value="${item.id}" data-amount="${item.due_amount}">${item.iou_code}</option>`;
                                });
                                $('#billModal .iou_section #iou_id').empty().html(iou_options).trigger('change');
                            }
                            if(response.bills.length > 0)
                            {
                                let table_data = '';
                                let [sub_total_amount,total_vat_amount,total_tax_amount,total_bill_amount, total_iou_amount, total_receivable_amount, total_payable_amount] = [0,0,0, 0, 0, 0, 0];

                                Object.values(response.bills).forEach((item,key) => {
                                    console.log(item);
                                    sub_total_amount += item.sub_total_amount ? parseFloat(item.sub_total_amount) : 0;
                                    total_vat_amount += item.vat_amount ? parseFloat(item.vat_amount) : 0;
                                    total_tax_amount += item.tax_amount ? parseFloat(item.tax_amount) : 0;
                                    total_bill_amount += item.bill_amount ? parseFloat(item.bill_amount) : 0;
                                    table_data += `<tr>
                                        <td class="text-center">${key+1}</td>
                                        <td class="text-center">
                                            ${item.bill_no}
                                            <input type="hidden" name="bills[${key}][id]" value="${item.id}" />
                                        </td>
                                        <td class="text-center">
                                            ${item.ijo.unit.hr_unit_short_name}
                                            <input type="hidden" name="bills[${key}][unit_id]" value="${item.ijo.hr_unit_id}" />
                                            <input type="hidden" name="bills[${key}][bill_no]" value="${item.bill_no}" />
                                        </td>
                                        <td class="text-center">${item.ijo.reference_no}</td>

                                        <td class="text-center">${item.ijo.iou ? item.ijo.iou.iou_code : null}</td>
                                        <td class="text-right">
                                            <input type="text" readonly value="${item.sub_total_amount ? item.sub_total_amount : 0}" data-key="${key}" class="form-control w-100 bg-white sub_total_amount text-right"
                                             name="bills[${key}][sub_total_amount]" id="bills_${key}_sub_total_amount"  />
                                        </td>
                                        <td class="text-right">
                                            <input type="text" value="${item.vat_amount ? item.vat_amount : 0}" data-key="${key}" class="form-control w-100 bg-primary text-white vat_amount text-right"
                                             name="bills[${key}][vat_amount]" id="bills_${key}_vat_amount"  />
                                        </td>
                                        <td class="text-right">
                                            <input type="text" class="form-control w-100 bg-primary text-white tax_pct text-right" data-key="${key}" value="${item.tax_pct  ?item.tax_pct : 0}"
                                             name="bills[${key}][tax_pct]" id="bills_${key}_tax_pct"  />
                                        </td>
                                        <td class="text-right">
                                            <input type="text" class="form-control w-100 bg-primary text-white tax_amount text-right" data-key="${key}" value="${item.tax_amount ? item.tax_amount : 0}"
                                             name="bills[${key}][tax_amount]" id="bills_${key}_tax_amount"  />
                                        </td>
                                        <td class="text-right">
                                            <input type="text" class="form-control w-100 bg-white bill_amount text-right" data-key="${key}" readonly value="${item.bill_amount}"
                                             name="bills[${key}][bill_amount]" id="bills_${key}_bill_amount"  />
                                        </td>
                                    </tr>`;
                                });
                                $('#billModal table tbody').html(table_data);
                                total_iou_amount = parseFloat(response.ledger.amount);
                                $('#sub_total_amount').val(parseFloat(sub_total_amount - total_tax_amount).toFixed(2));
                                $('#total_vat_amount').val(total_vat_amount);
                                $('#total_tax_amount').val(total_tax_amount);
                                $('#total_bill_amount').val(total_bill_amount);
                                $('#total_iou_amount').val(parseFloat(total_iou_amount).toFixed(2));
                                $('#total_user_iou_amount').val(parseFloat(total_iou_amount).toFixed(2));
                                $('#total_due_amount').val('0.00');
                                if(parseFloat(total_iou_amount) > 0 &&  parseFloat(total_bill_amount) > 0)
                                {
                                    if(parseFloat(total_iou_amount) > parseFloat(total_bill_amount))
                                    {
                                        total_receivable_amount = (parseFloat(total_iou_amount) - parseFloat(total_bill_amount)).toFixed(2);
                                        $('#total_due_amount').val(total_receivable_amount);
                                        $('#total_receivable_amount').val('0');
                                        $('.receive_cash').removeClass('d-none');
                                    }else if(parseFloat(total_iou_amount) < parseFloat(total_bill_amount))
                                    {
                                        total_payable_amount = (parseFloat(total_bill_amount) - parseFloat(total_iou_amount)).toFixed(2);
                                        if(parseFloat(total_payable_amount) > 0){
                                            $(".cash_ledger_toggle").removeClass("d-none").prop("required", true);
                                        } else {
                                            $(".cash_ledger_toggle").addClass("d-none").prop("required", false);
                                        }
                                        $('#total_payable_amount').val(total_payable_amount);
                                        $('.total_payable_amount').removeClass('d-none');
                                    }else{
                                        $('.total_receivable_amount,.total_payable_amount').addClass('d-none');
                                    }
                                }
                            }


                        }else{
                            notify(response.message,response.status);
                        }

                    })
                    .fail(function(response){
                        notify('Something went wrong!','error');
                    });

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
        $.notify('Something went wrong!','error');
    });
}


function printFunction() {
    var base_url = window.location.origin;
    var print = new SimplePrint({
        styles: [base_url + "/assets/css/bootstrap-5-2-0.css", base_url + "/assets/css/print/finance/iou-report.css"],
    });

    print.render(document.getElementById("printArea"));
}

function store_data(){

    if(parseFloat($('#billAttachmentForm #total_bill_amount').val()) <= 0)
    {
        $.notify("Bill amount must be greater than zero","error");
    }else{
        if(btnDisable)
        {
            return;
        }
        let form = document.getElementById('billAttachmentForm');
        let formData = new FormData(form);
        btnDisable = true;
        $.ajax({
            url: "{{url('accounting/bill-adjustment')}}",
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
                console.log(data);
                btnDisable = false;
                $.notify(data.message,data.status);
                if (data.status == 'success') {
                    $('#select_all').prop('checked',false);
                    $('.bill-btn').addClass('d-none');
                    $('.approve-btn').addClass('d-none');
                    $('.reject-btn').addClass('d-none');
                    table.ajax.reload(null, false);
                    $('#billModal').modal('hide');
                    paymentJournal(data);
                    // $.dialog({
                    //     title: "Voucher #"+data.entry.code,
                    //     content: "url:{{ url('/accounting/payment-journal') }}/"+data.entry.id+"?short-details",
                    //     animation: 'scale',
                    //     columnClass: 'col-md-12',
                    //     closeAnimation: 'scale',
                    //     backgroundDismiss: true
                    // });
                }
            },
            error: function (xhr, ajaxOption, thrownError) {
                console.log(thrownError + '\r\n' + xhr.statusText + '\r\n' + xhr.responseText);
            }
        });
    }

}

function paymentJournal(data)
{
    $.ajax({
            url: "{{ url('/accounting/payment-journal') }}",
            type: "POST",
            data: {entry_ids:data.journals,_token:"{{csrf_token()}}"},
            success: function (data) {
                let content ='';
                Object.values(data).forEach((entry,key) => {
                    content += `<div style="width: 100%;margin-bottom:50px;">
                                        <table class="table table-borderless table-sm" style="width: 100%;">
                                            <tbody>
                                                <tr>
                                                    <td style="text-align: center;padding-bottom:15px;">
                                                        <span style="border: 2px solid black;border-radius:5px;padding:5px 10px;font-weight:bold;">${entry.notes} Voucher</span>
                                                    </td>
                                                </tr>
                                                <tr><td style="border-bottom: 1px dashed black;"></td></tr>
                                            </tbody>
                                        </table>
                                        <table class="table table-borderless" style="width:100%;">
                                            <tbody>
                                                <tr>
                                                    <td style="width: 15%;border-top: none !important;font-weight:bold;">Code:</td>
                                                    <td style="width: 10%;border-top: none !important;font-weight:bold;">Date:</td>
                                                    <td style="width: 15%;border-top: none !important;font-weight:bold;">Unit:</td>
                                                    <td style="width: 30%;border-top: none !important;font-weight:bold;">Fiscal Year:</td>
                                                </tr>
                                                <tr>
                                                    <td style="width: 15%;border-top: none !important;">${entry.code}</td>
                                                    <td style="width: 10%;border-top: none !important;">${dateFormat(entry.date)} </td>
                                                    <td style="width: 15%;border-top: none !important;">${entry.items[0].cost_centre.unit.hr_unit_name}</td>
                                                    <td style="width: 30%;border-top: none !important;">
                                                    ${entry.fiscal_year.title ? entry.fiscal_year.title : '' }&nbsp;|&nbsp;${dateFormat(entry.fiscal_year.start)+' To '+dateFormat(entry.fiscal_year.end)}
                                                    </td>
                                                </tr>
                                            </tbody>
                                        </table>
                                        <table class="table table-bordered" style="width:100%;margin-top:20px;">
                                            <thead>
                                                <tr>
                                                    <th style="text-align: center;">Cost Centre</th>
                                                    <th style="text-align: center;">Group</th>
                                                    <th style="text-align: center;">Ledger</th>
                                                    <th style="text-align: center;">Debit (BDT)</th>
                                                    <th style="text-align: center;">Credit (BDT)</th>
                                                </tr>
                                            </thead>
                                            <tbody>`;
                                                Object.values(entry.items).forEach((entry_item,key) => {

                                                    content +=    `<tr>
                                                        <td>${entry_item.cost_centre ? '['+entry_item.cost_centre.code+'] '+entry_item.cost_centre.name : '' }</td>
                                                        <td>${entry_item.chart_of_account ? '['+entry_item.chart_of_account.account_group.code+'] '+entry_item.chart_of_account.account_group.name : ''}</td>
                                                        <td>
                                                            <a class="${entry.show_json_data == 1 ? 'text-primary' : ''}" style="${entry.show_json_data == 1 ?  'cursor: pointer;' : ''}" >
                                                                ${ entry_item.chart_of_account ? '['+entry_item.chart_of_account.code+'] '+entry_item.chart_of_account.name : '' }
                                                            </a>
                                                            <br>${entry_item.narration}
                                                        </td>
                                                        <td class="text-right" style="text-align:right;">${ entry_item.debit_credit == "D" ? new Intl.NumberFormat('en-IN',{ minimumFractionDigits: 2 }).format(entry_item.amount) : '' }</td>
                                                        <td class="text-right" style="text-align:right;">${ entry_item.debit_credit == "C" ? new Intl.NumberFormat('en-IN',{ minimumFractionDigits: 2 }).format(entry_item.amount) : '' }</td>
                                                    </tr>`;
                                                });

                                        content +=    `</tbody>
                                            <tfoot>
                                                <tr>
                                                    <td colspan="3" style="text-align:right;">
                                                        <b>Total</b>
                                                    </td>
                                                    <td style="font-weight: bold;text-align:right;" class="text-right total-debit ${diffCheck(entry) == true ? 'bg-danger' : 'bg-success'}">
                                                        ${new Intl.NumberFormat('en-IN',{ minimumFractionDigits: 2 }).format(entry.items.filter(item =>  item.debit_credit == "D").reduce((total,item)=> parseFloat(total) + parseFloat(item.amount||0),0)) }
                                                    </td>
                                                    <td style="font-weight: bold;text-align:right;" class="text-right total-credit ${diffCheck(entry) == true ? 'bg-danger' : 'bg-success'}">
                                                        ${ new Intl.NumberFormat('en-IN',{ minimumFractionDigits: 2 }).format(entry.items.filter(item =>item.debit_credit == "C").reduce((total,item)=> parseFloat(total) + parseFloat(item.amount||0),0)) }
                                                    </td>
                                                </tr>`;
                                                if(diffCheck(entry) == true)
                                                {
                                                    content += `<tr v-if="diffCheck(entry) == true">
                                                    <td colspan="3" style="text-align:right;">
                                                        <b>Difference</b>
                                                    </td>
                                                    <td style="font-weight: bold;text-align:right;" class="text-right debit-difference">
                                                        ${diffAmount(entry,'D')}
                                                    </td>
                                                    <td style="font-weight: bold;text-align:right;" class="text-right credit-difference">
                                                        ${diffAmount(entry,'C')}
                                                    </td>
                                                </tr>`;
                                                }
                                        content += `</tfoot>
                                                </table>
                                                <h6 class="mb-2" style="text-transform:capitalize;margin:0 0 5px 0;font-weight:bold;">In words (BDT): ${convertNumberToWords(entry.debit,'BDT')} only.</h6>
                                                <h5 style="font-weight:bold;margin:0;">Narration:</h5>
                                                <h6 style="font-weight:normal;">${entry.notes}</h6>
                                            </div>`;
                });
                $('#journalModal .modal-body').empty().html(content);
                $('#journalModal').modal({
                    keyboard: false,
                    backdrop: 'static',
                });
                $('#journalModal').removeClass('d-none');
                $('#journalModal').addClass('show');
            },
            error: function (xhr, ajaxOption, thrownError) {
                console.log(thrownError + '\r\n' + xhr.statusText + '\r\n' + xhr.responseText);
            }
        });
}
function receiveCash()
{
    if($('#receive_cash').prop('checked'))
    {
        $('.total_receivable_amount').removeClass('d-none');
        $('#total_receivable_amount').val($('#total_due_amount').val());
        $(".cash_ledger_toggle").removeClass("d-none").prop("required", true);
    }else{
        $('.total_receivable_amount').addClass('d-none');
        $('#total_receivable_amount').val('0');
        $(".cash_ledger_toggle").addClass("d-none").prop("required", false);
    }
    dueAmount();
}
function dueAmount()
{
    const bill_amount = $('#sub_total_amount').val();
    const iou_amount  = $('#total_iou_amount').val();
    const receivable_amount =  $('#total_receivable_amount').val() ? $('#total_receivable_amount').val() : 0;
    if($('#receive_cash').prop('checked'))
    {
        const due_amount = (parseFloat(iou_amount) - (parseFloat(bill_amount) + parseFloat(receivable_amount))).toFixed(2);
        $('#total_due_amount').val(due_amount);
    }else{
        const due_amount = (parseFloat(iou_amount) - parseFloat(bill_amount)).toFixed(2);
        $('#total_due_amount').val(due_amount);
    }

}
function getPoGrnList(po_id)
{
    console.log($('#billAttachmentForm #po_id option:selected').data('supplier_name'));
    $('#billAttachmentForm #supplier_id').val($('#billAttachmentForm #po_id option:selected').data('supplier_id'));
    $('#billAttachmentForm #supplier_name').val($('#billAttachmentForm #po_id option:selected').data('supplier_name'));
    $.ajax({
        url: "{{url('pms/billing-audit/grn_list')}}/"+po_id,
        type: "GET",
        // beforeSend: function(){
        //     $('#save-btn i').removeClass('fa-floppy-o');
        //     $('#save-btn i').addClass('fa-spinner fa-spin');
        // },
        // complete: function(){
        //     $('#save-btn i').removeClass('fa-spinner fa-spin');
        //     $('#save-btn i').addClass('fa-floppy-o');
        // },
        success: function (data) {
            let table_data = '';
            $('#billModal table tbody').empty();
            $('#billModal table tbody #bill_amount').val('0');
            if (data.status == 'success') {
               Object.values(data.grn_list).forEach(function(grn){
                table_data += `<tr>
                        <td class="text-center">${grn.grn_reference_no}</td>
                        <td class="text-center">${grn.received_date}</td>
                        <td class="text-center">${grn.challan}</td>
                        <td class="text-center">
                            <a href="/${grn.challan_file}" target="_blank" disabled="${grn.challan_file ? false : true}" class="btn ${grn.challan_file ? 'btn-success' : 'btn-secondary'} btn-xs"><i class="las la-file-invoice"></i></a>
                        </td>
                        <td class="text-right bill_amount">${grn.gross_price}</td>
                        <td class="text-center">
                            <div class="custom-control custom-checkbox">
                            <input type="checkbox" value="${grn.id}" name="grn_id[]"
                            class="custom-control-input select_data" onchange="select_single_item()" id="checkbox_${grn.id}">
                            <label class="custom-control-label" for="checkbox_${grn.id}"></label>
                        </div>
                        </td>
                    </tr>`;
               });
               $('#billModal table tbody').html(table_data);
            }else{
                $.notify('No GRN data found','error');
            }
        },
        error: function (xhr, ajaxOption, thrownError) {
            console.log(thrownError + '\r\n' + xhr.statusText + '\r\n' + xhr.responseText);
        }
    });
}
function purchaseOrderDetails(element) {
    $.ajax({
        url: element.attr('data-src'),
        type: 'get',
        dataType: 'json',
        data: '',
    })
    .done(function (response) {
        if (response.result == 'success') {
            $('#POdetailsModel').find('#body').html(response.body);
            $('#POdetailsModel').find('.modal-title').html(`Purchase Order Details`);
            $('#POdetailsModel').modal('show');
        }
    })
    .fail(function (response) {
        notify('Something went wrong!', 'error');
    });
}
function select_all() {
    if($('#select_all:checked').length == 1){
        $('.select_data').prop('checked',true);
        if($('.select_data:checked').length >= 1)
        {
            $('.approve-btn').removeClass('d-none');
            $('.reject-btn').removeClass('d-none');
            $('.bill-btn').removeClass('d-none');
        }
    }else{
        $('.select_data').prop('checked',false);
        $('.approve-btn').addClass('d-none');
        $('.reject-btn').addClass('d-none');
        $('.bill-btn').addClass('d-none');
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

function sum_bill_amount(){
    let total_bill_amount = 0;
    $('.bill_amount').each(function() {
        if($(this).closest('tr').find('.select_data').is(":checked"))
        {
            if ($(this).text() == '') {
                total_bill_amount += 0;
            } else {
                total_bill_amount += parseFloat($(this).text());
            }
        }
    });
    $('#bill_amount').val(total_bill_amount);
}

function ChangeApprovalStatus(status,id,bill_no)
{
    ids = [];
    ids.push(id);
    let url   = "{{ url('accounting/bill-finance-status') }}";
    if(ids.length > 0)
    {
        swal({
            title: 'Are you sure to '+(status == 1 ? 'approve' : 'reject')+' bill '+bill_no+'?',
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
                    data: {ids:ids,finance_status:status,_token:"{{csrf_token()}}"},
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

function changeBillStatus()
{
    let form = document.getElementById('billApprovalForm');
    let formData = new FormData(form);
    $.ajax({
        url: "{{url('pms/billing-audit/bill-status-update')}}",
        type: "POST",
        data: formData,
        dataType: "JSON",
        contentType: false,
        processData: false,
        cache: false,
        beforeSend: function(){
            $('#approval-btn i').removeClass('fa fa-check-circle');
            $('#approval-btn i').addClass('fa fa-spinner fa-spin');
        },
        complete: function(){
            $('#approval-btn i').removeClass('fa fa-spinner fa-spin');
            $('#approval-btn i').addClass('fa fa-check-circle');
        },
        success: function (data) {
            $.notify(data.message,data.status);
            if (data.status == 'success') {
                table.ajax.reload(null, false);
                $('#billApprovalForm')[0].reset();
                $('#approvalModal').modal('hide');
            }

        },
        error: function (xhr, ajaxOption, thrownError) {
            console.log(thrownError + '\r\n' + xhr.statusText + '\r\n' + xhr.responseText);
        }
    });
}

function billDetails(id)
{
    $.ajax({
        url: "{{url('pms/billing-audit/bill-details')}}/"+id,
        type: 'GET',
    })
    .done(function(data) {
        $('#right_modal_item .modal-body').empty().html(data);
        $('#right_modal_item').modal({
            keyboard: false,
            backdrop: 'static',
        });
        $('#right_modal_item').removeClass('d-none');
        $('#right_modal_item').addClass('show');
    })
    .fail(function(response){
        $.notify('Something went wrong!','error');
    });
}
function setBillAmount()
{
    const iou_ids = $('#iou_id').val();
    let total_iou_amount = 0;
    if(iou_ids.length > 0)
    {
        const iou_filtered=Object.values(iou_list).filter(item => iou_ids.includes(item.id.toString()));
        total_iou_amount = iou_filtered.reduce((total,item) => parseFloat(total) + parseFloat(item.due_amount||0),0).toFixed(2);
    }else{
        total_iou_amount = $('#total_user_iou_amount').val();
    }
    $('.total_iou_amount').removeClass('d-none');
    $('#total_iou_amount').val(parseFloat(total_iou_amount).toFixed(2));
    $('#total_due_amount').val('0.00')
    $('.total_receivable_amount,.total_payable_amount').addClass('d-none');
    // const total_bill_amount = $('#total_bill_amount').val();
    const total_bill_amount = parseFloat($('#sub_total_amount').val());
    billCalculation(total_iou_amount,total_bill_amount);
}

function setCashPayment()
{
    $('.iou_section,.total_iou_amount').addClass('d-none');
    $('#total_iou_amount').val('0.00');
    $('.total_receivable_amount,.total_due_amount').addClass('d-none');
    $('#total_payable_amount').val($('#total_bill_amount').val());
    $('.total_payable_amount').removeClass('d-none');
    $(".cash_ledger_toggle").removeClass("d-none").prop("required", true);
}

function setAutoIOUAdjustment()
{
    $('.iou_section').addClass('d-none');
    if($('#receive_cash').is(":checked")){
        $(".cash_ledger_toggle").removeClass("d-none").prop("required", true);
    } else {
        $(".cash_ledger_toggle").addClass("d-none").prop("required", false);
    }
    
    $('.total_iou_amount,.total_due_amount').removeClass('d-none');
    let total_iou_amount = 0;
    total_iou_amount = $('#total_user_iou_amount').val();
    $('#total_iou_amount').val(parseFloat(total_iou_amount).toFixed(2));
    $('#total_due_amount').val('0.00')
    $('.total_receivable_amount,.total_payable_amount').addClass('d-none');
    // const total_bill_amount = $('#total_bill_amount').val();
    const total_bill_amount = parseFloat($('#sub_total_amount').val());
    billCalculation(total_iou_amount,total_bill_amount);
}
function setManualIOUAdjustment()
{
    let total_iou_amount = 0;
    $('.iou_section').removeClass('d-none');
    if($('#receive_cash').is(":checked")){
        $(".cash_ledger_toggle").removeClass("d-none").prop("required", true);
    } else {
        $(".cash_ledger_toggle").addClass("d-none").prop("required", false);
    }
    $('.total_iou_amount,.total_due_amount').removeClass('d-none');
    $('#total_iou_amount').val('0.00');
    $('#total_due_amount').val('0.00')
    $('.total_receivable_amount,.total_payable_amount').addClass('d-none');
    // const total_bill_amount = $('#total_bill_amount').val();
    const total_bill_amount = parseFloat($('#sub_total_amount').val());
    billCalculation(total_iou_amount,total_bill_amount);
}

function billCalculation(total_iou_amount,total_bill_amount)
{
    if(parseFloat(total_iou_amount) > 0 &&  parseFloat(total_bill_amount) > 0)
    {
        if(parseFloat(total_iou_amount) > parseFloat(total_bill_amount))
        {
            let total_receivable_amount = (parseFloat(total_iou_amount) - parseFloat(total_bill_amount)).toFixed(2);
            $('#total_due_amount').val(total_receivable_amount);
            if($('#receive_cash').prop('checked'))
            {
                $('.total_receivable_amount').removeClass('d-none');
                $('#total_receivable_amount').val($('#total_due_amount').val());
            }else{
                $('.total_receivable_amount').addClass('d-none');
                $('#total_receivable_amount').val('0');
            }
        }else if(parseFloat(total_iou_amount) < parseFloat(total_bill_amount))
        {
            let total_payable_amount = (parseFloat(total_bill_amount) - parseFloat(total_iou_amount)).toFixed(2);
            console.log(total_payable_amount);
            if(parseFloat(total_payable_amount) > 0){
                $(".cash_ledger_toggle").removeClass("d-none").prop("required", true);
            } else {
                $(".cash_ledger_toggle").addClass("d-none").prop("required", false);
            }
            $('#total_payable_amount').val(total_payable_amount);
            $('.total_payable_amount').removeClass('d-none');
        }else{
            $('.total_receivable_amount,.total_payable_amount').addClass('d-none');
        }
    }
}

$(document).on('input', '.vat_amount', function(){
    const key = $(this).data('key');
    const tax_pct = $(`#bills_${key}_tax_pct`).val();
    var sub_total = $(`#bills_${key}_sub_total_amount`).val();
    var vat_amount = $(`#bills_${key}_vat_amount`).val();
    vat_amount = vat_amount ? parseFloat(vat_amount) : 0;
    sub_total = sub_total - vat_amount;
    const tax_amount = parseFloat(tax_pct) > 0 ? Math.ceil(parseFloat(sub_total * (tax_pct/100)).toFixed(2)) : 0;
    $(`#bills_${key}_tax_amount`).val(tax_amount);
    setTimeout(function(){

    });
    calculateTotalBill();
});

$(document).on('input','.tax_pct',function(){
    const key = $(this).data('key');
    const tax_pct = $(this).val();
    var sub_total = $(`#bills_${key}_sub_total_amount`).val();
    var vat_amount = $(`#bills_${key}_vat_amount`).val();
    vat_amount = vat_amount ? parseFloat(vat_amount) : 0;
    sub_total = sub_total - vat_amount;
    const tax_amount = parseFloat(tax_pct) > 0 ? Math.ceil(parseFloat(sub_total * (tax_pct/100)).toFixed(2)) : 0;
    $(`#bills_${key}_tax_amount`).val(tax_amount);
    calculateTotalBill();
});

$(document).on('input','.tax_amount',function(){
    calculateTotalBill();
});

function calculateTotalBill()
{
    let [sub_total_amount,total_vat_amount,total_tax_amount,total_bill_amount, total_iou_amount] = [0,0,0, 0, 0];
    $('.vat_amount').each(function() {
        if ($(this).val() == '') {
            total_vat_amount += 0;
        } else {
            total_vat_amount += parseFloat($(this).val());
        }
    });
    $('#total_vat_amount').val(total_vat_amount);

    $('.tax_amount').each(function() {
        if ($(this).val() == '') {
            total_tax_amount += 0;
        } else {
            total_tax_amount += parseFloat($(this).val());
        }
    });
    $('#total_tax_amount').val(total_tax_amount);

    $('.sub_total_amount').each(function() {
        if ($(this).val() == '') {
            sub_total_amount += 0;
        } else {
            sub_total_amount += parseFloat($(this).val());
        }
    });
    $('#sub_total_amount').val(parseFloat(sub_total_amount - total_vat_amount - total_tax_amount).toFixed(2));

    //$('.bill_amount').each(function() {
    //     if ($(this).val() == '') {
    //          total_bill_amount += 0;
    //     } else {
    //          total_bill_amount += parseFloat($(this).val());
    //     }
    //});
    total_bill_amount = (parseFloat($('#sub_total_amount').val()) + parseFloat(total_vat_amount) + parseFloat(total_tax_amount)).toFixed(2);
    $('#total_bill_amount').val(total_bill_amount);
    total_iou_amount = $('#total_iou_amount').val();
    billCalculation(total_iou_amount,parseFloat($('#sub_total_amount').val()));
}

$("#billModal").on('hide.bs.modal', function(){
    $(".cash_ledger_toggle").addClass("d-none").prop("required", false);
});


// function bill_history(element)
// {
//     let id = element.attr('data-id');
//     let bill = element.attr('data-bill');
//     $.ajax({
//         url: "{{url('pms/billing-audit/bill-history')}}/"+id,
//         type: 'GET',
//     })
//     .done(function(data) {
//         $('#bill_history_modal .modal-body').empty().html(data);
//         $('#bill_history_modal').modal({
//             keyboard: false,
//             backdrop: 'static',
//         });
//         $('#bill_history_modal .modal-title').text(`${bill} - Bill History`);
//     })
//     .fail(function(response){
//         $.notify('Something went wrong!','error');
//     });
// }
    function dateFormat(date)
    {
        return moment(date).format('DD-MMM-YY');
    }
    function diffCheck(entry)
    {
        const debit = entry.items.filter(item => item.debit_credit == "D").reduce((total,item)=> parseFloat(total) + parseFloat(item.amount||0),0);
        const credit = entry.items.filter(item => item.debit_credit == "C").reduce((total,item)=> parseFloat(total) + parseFloat(item.amount||0),0);
        if(parseFloat(debit).toFixed(2) !== parseFloat(credit).toFixed(2))
        {
            return true;
        }
        return false;
    }
    function diffAmount(entry,type)
    {
        const debit = entry.items.filter(item => item.debit_credit == "D").reduce((total,item)=> parseFloat(total) + parseFloat(item.amount||0),0);
        const credit = entry.items.filter(item => item.debit_credit == "C").reduce((total,item)=> parseFloat(total) + parseFloat(item.amount||0),0);
        if(type == 'D' && parseFloat(debit).toFixed(2) > parseFloat(credit).toFixed(2))
        {
            return new Intl.NumberFormat('en-IN',{ minimumFractionDigits: 2 }).format(parseFloat(debit) - parseFloat(credit));
        }else if(type == 'C' && parseFloat(debit).toFixed(2) < parseFloat(credit).toFixed(2)){
            return new Intl.NumberFormat('en-IN',{ minimumFractionDigits: 2 }).format(parseFloat(credit) - parseFloat(debit));
        }
        return null;
    }
    function isNumeric(value) {
        return !isNaN(parseFloat(value)) && isFinite(value);
    }
    function convertNumberToWords(number, currency) {
            const hyphen = ' ';
            const conjunction = ' and ';
            const separator = ' ';
            const negative = 'negative ';
            const decimal = ' point ';

            let cents;
            switch (currency) {
                case "USD":
                case "GBP":
                case "EUR":
                cents = ' cent';
                break;
                case "TK":
                case "BDT":
                cents = ' poysha';
                break;
                default:
                cents = ' cent';
            }

            const dictionary = {
                0: 'zero',
                1: 'one',
                2: 'two',
                3: 'three',
                4: 'four',
                5: 'five',
                6: 'six',
                7: 'seven',
                8: 'eight',
                9: 'nine',
                10: 'ten',
                11: 'eleven',
                12: 'twelve',
                13: 'thirteen',
                14: 'fourteen',
                15: 'fifteen',
                16: 'sixteen',
                17: 'seventeen',
                18: 'eighteen',
                19: 'nineteen',
                20: 'twenty',
                30: 'thirty',
                40: 'forty', // Corrected the spelling error from 'fourty' to 'forty'
                50: 'fifty',
                60: 'sixty',
                70: 'seventy',
                80: 'eighty',
                90: 'ninety',
                100: 'hundred',
                1000: 'thousand',
                1000000: 'million',
                1000000000: 'billion',
                1000000000000: 'trillion',
                1000000000000000: 'quadrillion',
                1000000000000000000: 'quintillion'
            };

            if (!isNumeric(number)) {
                return false;
            }

            if ((number >= 0 && parseInt(number) < 0) || parseInt(number) < 0 - Number.MAX_SAFE_INTEGER) {
                // overflow
                console.error('convertNumberToWords only accepts numbers between -' + Number.MAX_SAFE_INTEGER + ' and ' + Number.MAX_SAFE_INTEGER);
                return false;
            }

            if (number < 0) {
                return negative + convertNumberToWords(Math.abs(number), currency);
            }

            // Format number with 2 decimal places
            number = parseFloat(number).toFixed(2);

            let string = '';
            let fraction = null;

            if (number.toString().includes('.')) {
                [number, fraction] = number.toString().split('.');
            }

            switch (true) {
                case number < 21:
                string = dictionary[number];
                break;
                case number < 100:
                const tens = Math.floor(number / 10) * 10;
                const units = number % 10;
                string = dictionary[tens];
                if (units) {
                    string += hyphen + dictionary[units];
                }
                break;
                case number < 1000:
                const hundreds = Math.floor(number / 100);
                const remainder1 = number % 100;
                string = dictionary[hundreds] + ' ' + dictionary[100];
                if (remainder1) {
                    string += ' ' + convertNumberToWords(remainder1, currency);
                }
                break;
                default:
                const baseUnit = Math.pow(1000, Math.floor(Math.log(number) / Math.log(1000)));
                const numBaseUnits = Math.floor(number / baseUnit);
                const remainder2 = number % baseUnit;
                string = convertNumberToWords(numBaseUnits, currency) + ' ' + dictionary[baseUnit];
                if (remainder2) {
                    string += separator + convertNumberToWords(remainder2, currency);
                }
            }

            if (fraction !== null && isNumeric(fraction)) {
                // Check if the decimal part is .00 and exclude it
                if (fraction === '00' || fraction === '0') {
                // Do nothing
                } else {
                string += conjunction;

                const isZero = fraction.toString().charAt(0) === '0';

                if (isZero) {
                    const words = Array.from(fraction.toString()).map(number => dictionary[number]);
                    string += words.join(' ');
                } else {
                    switch (true) {
                    case fraction < 21:
                        string += dictionary[fraction];
                        break;
                    case fraction < 100:
                        const tens = Math.floor(fraction / 10) * 10;
                        const units = fraction % 10;
                        string += dictionary[tens];
                        if (units) {
                        string += hyphen + dictionary[units];
                        }
                        break;
                    }
                }

                if (currency !== 'BDT' && currency !== 'TK') {
                    if (fraction < 10) {
                    string += cents;
                    } else {
                    string += cents + 's';
                    }
                } else {
                    string += cents;
                }
                }
            }

            return string;
        }
</script>
@endsection

