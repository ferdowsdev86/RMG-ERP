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

    .dt-buttons .add-btn{
        background: #0caec0 !important;
        border: 1px solid #0caec0 !important;
    }
    .dt-buttons .excel-btn{
        background: #2fa360 !important;
        border: 1px solid #2fa360 !important;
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
    .generatebtn {
        position: absolute;
        top: 5px;
        right: 10px;
        padding: 7px 5px;
        width: 25px;
        height: 25px;
        font-size: 15px;
        color: #089bab;
    }
    .custom-input{
        border-radius: 0;
        border: none;
        margin: 0;
        width: 100%;
        background: #fff !important;
        font-weight: bold;
    }
    @media only screen and (max-width: 767px) {
      .modal.left .modal-dialog, .modal.right .modal-dialog {
            width: 100% !important;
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
                            <tr class="text-center">
                                <th class="bg-primary text-white">SL.</th>
                                <th class="bg-primary text-white">Unit</th>
                                <th class="bg-primary text-white">Bill No</th>
                                <th class="bg-primary text-white">Bill Date</th>
                                <th class="bg-primary text-white">Input Date</th>
                                <!-- <th class="bg-primary text-white">Audit Date</th> -->
                                <th class="bg-primary text-white">Reference No</th>
                                <!-- <th class="bg-primary text-white">Requisition No</th> -->
                                <th class="bg-primary text-white">Supplier</th>
                                <th class="bg-primary text-white">PO Amount</th>
                                <th class="bg-primary text-white">Advance <br>Amount</th>
                                <th class="bg-primary text-white">Bill Amount</th>
                                <th class="bg-primary text-white">Submitted By</th>
                                <th class="bg-primary text-white">AIT Verified</th>
                                <th class="bg-primary text-white">Status</th>
                                <th class="bg-primary text-white">Audited By</th>
                                <th class="bg-primary text-white">Payment Status</th>
                                @if(auth()->user()->canany(['Bill Edit','Bill Approval Audit Head','Bill Approval Audit']))
                                <th class="bg-primary text-white">Action</th>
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
                <h4 class="modal-title">Bill Attachment Form</h4>
                <button type="button" class="close" data-dismiss="modal">&times;</button>
            </div>

            <form id="billAttachmentForm" enctype="multipart/form-data">
                @csrf
                <input type="hidden" value="" name="append_id" class="append_id">
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-3">
                            <input type="hidden" name="id" id="bill_id" />
                            <div class="form-group has-float-label">
                                <div class="input-group input-group-md mb-3 d- attribute-active po-list">
                                    <select name="po_id" class="form-control rounded select2 w-100"
                                    onchange="getPoGrnList(this.value)" data-placeholder="Choose Purchase Order" id="po_id">
                                        <option value="">Select Please</option>

                                    </select>
                                </div>
                                <input type="text" class="form-control po-number d-none" readonly  />
                                <label for="po_id">PO</label>
                            </div>
                        </div>
                        <div class="col-md-2 d-none" id="po_advance">
                            <div class="form-group has-float-label" style="position: relative;">
                                <label for="advance_amount"><strong>Adv Amount</strong></label>
                                <input type="text" id="advance_amount" class="form-control text-right" readonly disabled>
                            </div>
                        </div>
                        <div class="col-md-2">
                            <div class="form-group has-float-label" style="position: relative;">
                                <label for="bill_no"><strong>Bill No <span class="text-danger">*</span></strong></label>
                                <input type="text" name="bill_no" id="bill_no" class="form-control">
                                <i class="fa fa-refresh generatebtn" onclick="generateBillNo()"></i>
                            </div>
                        </div>
                        <div class="col-md-2">
                            <div class="form-group has-float-label">
                                <label for="bill_date"><strong>Bill Date <span class="text-danger">*</span></strong></label>
                                <input type="date" name="bill_date" id="bill_date" value="{{date('Y-m-d')}}" class="form-control">
                            </div>
                        </div>
                        <div class="col-md-3" id="regular_suppliers">
                            <div class="form-group has-float-label">
                                <label for="supplier_name"><strong>Supplier</strong></label>
                                <input type="text" name="supplier_name" id="supplier_name" class="form-control" readonly>
                                <input type="hidden" name="supplier_id" id="supplier_id" class="form-control" readonly>
                                <input type="hidden" name="type" id="po_type" class="form-control" readonly>
                            </div>
                        </div>
                        <div class="col-md-3 d-none" id="local_suppliers">
                            <div class="form-group has-float-label">
                                <label><strong>Supplier</strong></label>
                                <select name="local_supplier_id" id="local_supplier_id" class="form-control rounded select2">
                                    <option value="">Select Please</option>
                                    @if (!$local_suppliers->isEmpty())
                                    @foreach ($local_suppliers as $local_supplier)
                                        <option value="{{$local_supplier->id}}">{{$local_supplier->name}}</option>
                                    @endforeach
                                    @endif
                                </select>
                            </div>
                        </div>
                        <div class="col-md-12 formLoader d-none text-center">
                            <i class="fa fa-spinner fa-spin fa-2x text-primary"></i>
                        </div>
                        <div class="col-md-12 fornTable">
                            <table class="table table-bordered table-head table-sm bill-modal" cellspacing="0" width="100%" id="dataTable">
                                <thead>
                                    <tr class="text-center">
                                        <th class="text-center type_regular">GATE Reference No.</th>
                                        <th class="text-center type_regular">GRN Reference No.</th>
                                        <th class="text-center type_regular">GRN Date</th>
                                        <th class="text-center type_regular">Challan No</th>
                                        <th class="text-center type_regular">Challan File</th>
                                        <th class="text-center type_service d-none">Product</th>
                                        <th class="text-center type_service d-none">Category</th>
                                        <th class="text-center">Amount (BDT)</th>
                                        <th class="text-center">Vat (BDT)</th>
                                        <th class="text-center">Transport Cost (BDT)</th>
                                        <th class="text-center">Subtotal (BDT)</th>
                                        <th class="text-center type_regular">
                                            <div class="custom-control custom-checkbox">
                                                <input type="checkbox" class="custom-control-input" id="select_all" onchange="selectAllGrn()">
                                                <label class="custom-control-label" for="select_all"></label>
                                            </div>
                                        </th>
                                    </tr>
                                </thead>
                                <tbody>

                                </tbody>
                                <tfoot>
                                    <tr>
                                        <td colspan="5" class="text-right total_text"><b>Total</b></td>
                                        <td class="p-0 bg-white"><input type="text" name="sub_total_amount" id="sub_total_amount" readonly placeholder="0.00" class="form-control text-right custom-input"></td>
                                        <td class="p-0 bg-white"><input type="text" name="vat_amount" id="vat_amount" readonly placeholder="0.00" class="form-control text-right custom-input"></td>
                                        <td class="p-0 bg-white"><input type="text" name="transport_cost" id="transport_cost" readonly placeholder="0.00" class="form-control text-right custom-input"></td>
                                        <td class="p-0 bg-white"><input type="text" name="bill_amount" id="bill_amount" readonly placeholder="0.00" class="form-control text-right custom-input"></td>
                                        <td class="type_regular"></td>
                                    </tr>
                                </tfoot>
                            </table>
                        </div>

                        <div class="col-md-6">
                            <div class="form-group has-required">
                                <div class="form-line">
                                    <label>Invoice File <i class="fa fa-info-circle" title="Supported format ::jpeg,jpg,png,gif,pdf & file size max :: 5MB"></i>
                                        <a href="" target="_blank" class="btn btn-primary btn-xs invoice-file d-none"><i class="las la-file-invoice"></i></a>
                                    </label>
                                    <div style="position:relative;">
                                        <a class='btn btn-primary btn-xs font-10' href='javascript:;'>
                                            Choose File...
                                            <input name="invoice_file" type="file" style='position:absolute;z-index:2;top:0;left:0;filter: alpha(opacity=0);-ms-filter:"progid:DXImageTransform.Microsoft.Alpha(Opacity=0)";opacity:0;background-color:transparent;color:transparent;' size="40" onchange='$("#upload-file-info").html($(this).val());'>
                                        </a>
                                        <span class='label label-info' id="upload-file-info"></span>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="form-group">
                                <div class="form-line">
                                    <label>Vat Challan <i class="fa fa-info-circle" title="Supported format ::jpeg,jpg,png,gif,pdf & file size max :: 5MB"></i>
                                        <a href="" target="_blank" class="btn btn-success btn-xs vat-file d-none"><i class="las la-file-invoice"></i></a>
                                    </label>
                                    <div style="position:relative;">
                                        <a class='btn btn-success btn-xs font-10' href='javascript:;'>
                                            Choose File...
                                            <input name="vat_challan_file" type="file" style='position:absolute;z-index:2;top:0;left:0;filter: alpha(opacity=0);-ms-filter:"progid:DXImageTransform.Microsoft.Alpha(Opacity=0)";opacity:0;background-color:transparent;color:transparent;' size="40" onchange='$("#upload-vat-file-info").html($(this).val());'>
                                        </a>
                                        <span class='label label-success' id="upload-vat-file-info"></span>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-12">
                            <div class="form-group">
                                <table class="table table-bordered d-none" id="service_po_appends">
                                    <thead>
                                        <tr class="text-center">
                                            <th>Append No</th>
                                            <th>Amount</th>
                                            <th>#</th>
                                        </tr>
                                    </thead>
                                    <tbody></tbody>
                                </table>
                            </div>
                        </div>
                        <div class="col-md-12">
                            <div class="form-group">
                                <div class="form-line">
                                    <label>Remarks</label>
                                    <div style="position:relative;">
                                        <textarea class="form-control" placeholder="Enter Remarks" rows="1" name="remarks"></textarea>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-danger" data-dismiss="modal"><i class="fa fa-times-circle"></i> Close</button>
                    <button type="button" id="save-btn" class="btn btn-primary" onclick="store_data()"><i class="fa fa-floppy-o"></i> Submit</button>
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

<!-- Requisition Details Modal Start -->
<div class="modal" id="requisitionModal">
    <div class="modal-dialog modal-xl">
        <div class="modal-content">

            <!-- Modal Header -->
            <div class="modal-header requisition-header" style="cursor: move;">
                <h4 class="modal-title">Requisition Details</h4>
                <button type="button" class="close" data-dismiss="modal">&times;</button>
            </div>

            <!-- Modal body -->
            <div class="modal-body" id="tableData">

            </div>

            <!-- Modal footer -->
            <div class="modal-footer">
                <button type="button" class="btn btn-danger" data-dismiss="modal">Close</button>
            </div>

        </div>
    </div>
</div>
<!-- Requisition Details Modal End -->

<!-- Start :: Audit Approval Remarks modal -->
<div id="approvalModal" class="modal" aria-modal="true" role="dialog">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title"></h4>
                <button type="button" data-dismiss="modal" class="close" style="opacity: 1 !important;"><i class="fa fa-window-close text-danger"></i></button>
            </div>
            <form id="billApprovalForm">
                @csrf
                <div class="modal-body">
                    <div class="form-group has-float-label">
                        <label for="remarks">Remarks</label>
                        <textarea name="remarks" rows="3" id="remarks" class="form-control"></textarea>
                        <input type="hidden" readonly="readonly" required="required" name="id" id="bill_id">
                        <input  type="hidden" readonly="readonly" required="required" name="status" id="bill_status">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" id="approval-btn" onclick="changeBillStatus()" class="btn btn-primary">
                        <i class="fa fa-check-circle"></i>Submit
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
<!-- End :: Audit Approval Remarks modal -->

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
                        <div class="col-6 col-md-12">
                            <div class="form-group has-float-label">
                                <input type="date" name="bill_from_date" id="bill_from_date" class="form-control">
                                <label for="bill_from_date">From Bill Date</label>
                                </div>
                        </div>
                        <div class="col-6 col-md-12">
                            <div class="form-group has-float-label">
                                <input type="date" name="bill_to_date" id="bill_to_date" class="form-control">
                                <label for="bill_to_date">To Bill Date</label>
                                </div>
                        </div>
  
                        <div class="col-6 col-md-12">
                            <div class="form-group has-float-label">
                                <input type="date" name="audit_from_date" id="audit_from_date" class="form-control">
                                <label for="audit_from_date">From Audit Date</label>
                                </div>
                        </div>
                        <div class="col-6 col-md-12">
                            <div class="form-group has-float-label">
                                <input type="date" name="audit_to_date" id="audit_to_date" class="form-control">
                                <label for="audit_to_date">To Audit Date</label>
                                </div>
                        </div>
         
                        <div class="col-6 col-md-12">
                            <div class="form-group has-float-label">
                                <input type="text" name="bill_amount" id="bill_amount" class="form-control">
                                 <label for="bill_amount">Bill Amount</label>
                             </div>
                        </div>


                        <div class="col-6 col-md-12">
                            <div class="form-group has-float-label">
                                <input type="text" name="bill_min_amount" id="bill_min_amount" class="form-control">
                                <label for="bill_min_amount">Bill Min Amount</label>
                                </div>
                        </div>
                        <div class="col-6 col-md-12">
                            <div class="form-group has-float-label">
                                <div class="input-group input-group-md mb-3 d- attribute-active">
                                    <select name="verify_status" class="form-control rounded select2" id="verify_status">
                                        <option value="">Select Please</option>
                                        <option value="0">Not Verified</option>
                                        <option value="1">Verified</option>
                                    </select>
                                </div>
                                <label for="verify_status">AIT Status</label>
                            </div>
                        </div>
                        <div class="col-6 col-md-12">
                            <div class="form-group has-float-label">
                                <div class="input-group input-group-md mb-3 d- attribute-active">
                                    <select name="payment_status" class="form-control rounded select2" id="payment_status">
                                        <option value="">Select Please</option>
                                        <option value="0">Not Paid</option>
                                        <option value="1">Partially paid</option>
                                        <option value="2">Full paid</option>
                                    </select>
                                </div>
                                <label for="payment_status">Payment Status</label>
                            </div>
                        </div>
                        <div class="col-6 col-md-12">
                            <div class="form-group has-float-label">
                                <input type="text" name="bill_max_amount" id="bill_max_amount" class="form-control">
                                <label for="bill_max_amount">Bill Max Amount</label>
                                </div>
                        </div>
                        
    

                        <div class="col-md-12">
                            <div class="form-group has-float-label">
                                <div class="input-group input-group-md mb-3 d- attribute-active">
                                    <select name="supplier_id" class="form-control rounded select2" id="supplier_id">
                                        <option value="">Select Please</option>
                                        @if (!$suppliers->isEmpty())
                                        @foreach ($suppliers as $supplier)
                                            <option value="{{$supplier->id}}">{{$supplier->name}}</option>
                                        @endforeach
                                    @endif
                                    </select>
                                </div>
                                <label for="supplier_id">Supplier</label>
                             </div>
                        </div>
                        <div class="col-md-12">
                            <div class="form-group has-float-label">
                                <div class="input-group input-group-md mb-3 d- attribute-active">
                                    <select name="local_supplier_id" id="local_supplier_id" class="form-control rounded select2">
                                        <option value="">Select Please</option>
                                        @if (!$local_suppliers->isEmpty())
                                        @foreach ($local_suppliers as $local_supplier)
                                            <option value="{{$local_supplier->id}}">{{$local_supplier->name}}</option>
                                        @endforeach
                                        @endif
                                    </select>
                                </div>
                                <label for="ijo_supplier_id">IJO Supplier</label>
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
                        @if(auth()->user()->canany(['Bill Approval Audit Head','Bill Approval Audit']))
                        <div class="col-md-12">
                            <div class="form-group has-float-label">
                                <div class="input-group input-group-md mb-3 d- attribute-active">
                                    <select name="audited_by" class="form-control rounded select2" id="audited_by">
                                        <option value="">Select Please</option>
                                        @if (!$users->isEmpty())
                                            @foreach (collect($users)->whereIn('as_department_id',[54,59]) as $user)
                                                <option value="{{$user->id}}">{{$user->name}}</option>
                                            @endforeach
                                        @endif
                                    </select>
                                </div>
                                <label for="audited_by">Auditor</label>
                             </div>
                        </div>
                        @endif

                        <div class="col-md-12">
                            <div class="form-group has-float-label">
                                <div class="input-group input-group-md mb-3 d- attribute-active">
                                    <select name="status" class="form-control rounded select2" id="status">
                                        <option value="">Select Please</option>
                                        @if(auth()->user()->canany(['Bill Edit']))
                                        <option value="0">Draft</option>
                                        @endif
                                        <option value="1">{{auth()->user()->canany(['Bill Edit']) ? 'Send to audit' : 'Waiting for approval'}}</option>
                                        <option value="2">Audit approved</option>
                                        <option value="3">Audit Rejected</option>
                                        <option value="4">Audit sent to head</option>
                                    </select>
                                </div>
                                <label for="status">Status</label>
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

<!-- Start :: History Modal -->
<div class="modal right fade" id="bill_history_modal" data-keyboard="false" data-backdrop="static" role="dialog" aria-labelledby="right_modal_navbar">
    <div class="modal-dialog modal-md navbar-modal" role="document" >
        <div class="modal-content">
            <div class="modal-header fixed-head">
                <a class="view prev_btn" data-toggle="tooltip" data-dismiss="modal" data-placement="top" title="" data-original-title="Back">
                    <i class="las la-chevron-right"></i>
                </a>
                <h5 class="modal-title right-modal-title text-center" id="navbar-title-right"></h5>
            </div>
                <div class="modal-body">


                </div>

                <div class="modal-footer" style="position: fixed;
                bottom: 0;
                width: 100%;
                background: white;
                z-index: 99999;">
                    <div class="form-group">
                        <button id="btn-reset" class="btn btn-danger btn-sm" data-dismiss="modal" type="button">
                        <i class="fa fa-times-circle"></i> Close</button>
                    </div>
                </div>
        </div>
    </div>
</div>
<!-- End :: History Modal -->
@endsection

@section('page-script')
<script src="{{ asset('assets/js/simple-print.min.js') }}"></script>
<script src="{{ asset('assets/js/moment.min.js')}}"></script>
<script src="{{asset('assets/js/jquery-ui.js')}}"></script>
<script>
var table;

$(document).ready(function(){
    $('body').addClass('sidebar-main');
    $("#POdetailsModel").draggable({
      handle: ".po-header" // Set the header as the handle for dragging
    });
    $("#requisitionModal").draggable({
      handle: ".requisition-header" // Set the header as the handle for dragging
    });
    $(document).on('click','.showRequistion', function (e) {
        $.ajax({
            url: e.target.getAttribute('data-src'),
            type: 'get',
            dataType: 'json',
            data: '',
            success: function (response) {
                    $('#requisitionModal').find('#tableData').html(response);
                    $('#requisitionModal').find('.modal-title').html(`Requisition Details`);
                    $('#requisitionModal').modal('show');
            }
        });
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
            "url": "{{url('pms/billing-audit/bill-list-datatable')}}",
            "type": "POST",
            "data": function (data) {
                console.log(data);

                data.unit_id = $("#form-filter #unit_id").val();
                data.supplier_id = $("#form-filter #supplier_id").val();
                data.local_supplier_id = $("#form-filter #local_supplier_id").val();
                data.created_by = $("#form-filter #created_by").val();
                data.audited_by = $("#form-filter #audited_by").val();                
                data.status = $("#form-filter #status").val();
                data.verify_status = $("#form-filter #verify_status").val();
                data.payment_status = $("#form-filter #payment_status").val();                
                data.po_no = $("#form-filter #po_no").val();
                data.grn_no = $("#form-filter #grn_no").val();
                data.challan_no = $("#form-filter #challan_no").val();
                data.bill_no = $("#form-filter #bill_no").val();
                data.bill_from_date = $("#form-filter #bill_from_date").val();
                data.bill_to_date = $("#form-filter #bill_to_date").val();
                data.bill_amount = $("#form-filter #bill_amount").val();
                data.bill_min_amount = $("#form-filter #bill_min_amount").val();
                data.bill_max_amount = $("#form-filter #bill_max_amount").val();
                data.audit_from_date = $("#form-filter #audit_from_date").val();
                data.audit_to_date = $("#form-filter #audit_to_date").val();
                data._token       = "{{csrf_token()}}";
            }
        },
        "columnDefs": [{
                @if(auth()->user()->canany(['Bill Edit','Bill Approval Audit Head','Bill Approval Audit']))
                "targets": [0,1,2,3,4,5,6,7,8,9,10,11,12,13],
                @else
                "targets": [0,1,2,3,4,5,6,7,8,9,10,11,12,12],
                @endif
                "orderable": true,
            },
            {
                @if(auth()->user()->canany(['Bill Edit','Bill Approval Audit Head','Bill Approval Audit']))
                "targets": [0,1,2,3,4,5,9,10,11,12,13],
                @else
                "targets": [0,1,2,3,4,5,9,10,11,12],
                @endif

                "className": "text-center"
            },
            {
                "targets": [6,7,8],
                "className": "text-right"
            },

        ],
        "dom": "<'row'<'col-sm-12 col-md-6'l><'col-sm-12 col-md-6' <'float-right'B>>>" +
            "<'row'<'col-sm-12'tr>>" +
            "<'row'<'col-sm-12 col-md-5'i><'col-sm-12 col-md-7'<'float-right'p>>>",

        "buttons": [
            @if(auth()->user()->canany(['Bill Approval Audit Head','Bill Approval Audit']))
            {
                'className':'btn btn-success btn-sm text-white excel-btn',
                'text':'<i class="fa fa-file-excel-o"></i> Audit Excel List',
                // action:function(e,dt,node,config){

                // }
            },
            @endif
            @if(auth()->user()->canany(['Bill Edit']))
            {
                'className':'btn btn-primary btn-sm add-btn text-white',
                'text':'<i class="fa fa-plus-circle"></i> Add New Bill',
                action:function(e,dt,node,config){
                    billPOList();
                    $('#billModal').modal({
                        keyboard: false,
                        backdrop: 'static',
                    });
                    $('#billAttachmentForm .po-list').removeClass('d-none');
                    $('#billAttachmentForm .po-number').addClass('d-none');
                    $('#billModal #billAttachmentForm')[0].reset();
                    $('#billModal #billAttachmentForm #bill_id').val('');
                    $('#billModal #billAttachmentForm input[type="file"]').val('');
                    $('#billModal #billAttachmentForm #upload-file-info').text('');
                    $('#billModal #billAttachmentForm #upload-vat-file-info').text('');
                    $('#billModal #billAttachmentForm table tbody').empty();
                    $('#billAttachmentForm .invoice-file').addClass('d-none');
                    $('#billAttachmentForm .vat-file').addClass('d-none');
                    $('#billAttachmentForm .invoice-file').attr('href','');
                    $('#billAttachmentForm .vat-file').attr('href','');
                    $('.save-btn').prop("disabled", true);
                    $('.formLoader').addClass('d-none');
                    $('.fornTable').removeClass('d-none');
                    $('.type_regular').removeClass('d-none');
                    $('.type_service').addClass('d-none');
                    $('.total_text').attr('colspan',5);
                    $('#billModal table #sub_total_amount').val('0');
                    $('#billModal table #vat_amount').val('0');
                    $('#billModal table #bill_amount').val('0');
                    $('#billModal #po_type').val('');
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
                    @if(auth()->user()->canany(['Bill Edit','Bill Approval Audit Head','Bill Approval Audit']))
                    columns: ':visible:not(:eq(13))'
                    @else
                    columns: function (index, data, node) {
                            return table.column(index).visible();
                        }
                    @endif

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
                    @if(auth()->user()->canany(['Bill Edit','Bill Approval Audit Head','Bill Approval Audit']))
                    columns: ':visible:not(:eq(13))'
                    @else
                    columns: function (index, data, node) {
                            return table.column(index).visible();
                        }
                    @endif
                }
            },
            {
                "extend": 'excel',
                'text':'Excel',
                'className':'btn btn-secondary btn-sm text-white',
                "title": "{{ $title }}",
                "filename": "{{ strtolower(str_replace(' ','-',$title)) }}",
                "exportOptions": {
                    @if(auth()->user()->canany(['Bill Edit','Bill Approval Audit Head','Bill Approval Audit']))
                    columns: ':visible:not(:eq(13))'
                    @else
                    columns: function (index, data, node) {
                            return table.column(index).visible();
                        }
                    @endif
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
                    @if(auth()->user()->canany(['Bill Edit','Bill Approval Audit Head','Bill Approval Audit']))
                    columns: ':visible:not(:eq(13))'
                    @else
                    columns: function (index, data, node) {
                            return table.column(index).visible();
                        }
                    @endif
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
        $("#form-filter #local_supplier_id").val('').trigger('change');
        $("#form-filter #created_by").val('').trigger('change');
        $("#form-filter #audited_by").val('').trigger('change');
        $("#form-filter #status").val('').trigger('change');
        $("#form-filter #payment_status").val('').trigger('change');
        $("#form-filter #verify_status").val('').trigger('change');
        table.ajax.reload();
    });

    $(document).on('click','.excel-btn',function(){
        let column = '';
        let dir    = '';
        let start  = table.page.info().start;
        let length = table.page.len();
        if(table.order().length == 1){
            column = table.order()[0][0];
            dir    = table.order()[0][1];
        }
        let query = {
            unit_id: $("#form-filter #unit_id").val(),
            supplier_id: $("#form-filter #supplier_id").val(),
            local_supplier_id: $("#form-filter #local_supplier_id").val(),
            created_by: $("#form-filter #created_by").val(),
            audited_by: $("#form-filter #audited_by").val(),
            status: $("#form-filter #status").val(),
            payment_status: $("#form-filter #payment_status").val(),
            verify_status: $("#form-filter #verify_status").val(),
            po_no: $("#form-filter #po_no").val(),
            grn_no: $("#form-filter #grn_no").val(),
            challan_no: $("#form-filter #challan_no").val(),
            bill_no: $("#form-filter #bill_no").val(),
            bill_from_date: $("#form-filter #bill_from_date").val(),
            bill_to_date: $("#form-filter #bill_to_date").val(),
            bill_amount: $("#form-filter #bill_amount").val(),
            bill_min_amount: $("#form-filter #bill_min_amount").val(),
            bill_max_amount: $("#form-filter #bill_max_amount").val(),
            audit_from_date: $("#form-filter #audit_from_date").val(),
            audit_to_date: $("#form-filter #audit_to_date").val(),
            start: start,
            length: -1,
            column: column,
            dir: dir
        };
        let url = "{{url('pms/billing-audit/bill-list-datatable-audit-export-excel-download')}}?"+$.param(query);
        window.open(url,'_blank');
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
function billPOList()
{
    $.ajax({
        url: "{{ url('pms/billing-audit/bill-po-list') }}",
        type: 'GET'
    })
    .done(function(data) {
        let option = '<option value="">Select Please</option>';
        if(Object.values(data).length > 0)
        {
            Object.values(data).forEach(function(po){
                option += `<option value="${po.id}" data-supplier_name="${po.rel_quotation.rel_suppliers?.sup_name}"
                                                     data-supplier_id="${po.rel_quotation.supplier_id}" data-type="${po.type}" data-amend="${po.last_locked_amend?.id}">${po.reference_no} ${po.last_locked_amend ? ' Amend-'+po.last_locked_amend?.amend_no : ''}</option>`;
            });
            $('#billAttachmentForm #po_id').empty().html(option);
        }

    })
    .fail(function(response){
        notify('Something went wrong!','error');
    });
}
function UploadPOAttachment(element){
    let id = element.attr('data-id');
    $.ajax({
        url: "{{ url('pms/billing-audit/bill-data') }}/"+id,
        type: 'GET'
    })
    .done(function(data) {
        $('#billModal').modal({
            keyboard: false,
            backdrop: 'static',
        });
        $('#billModal #billAttachmentForm')[0].reset();
        $('#billModal #billAttachmentForm #bill_id').val();
        $('#billModal #billAttachmentForm input[type="file"]').val('');
        $('#billModal #billAttachmentForm #upload-file-info').text('');
        $('#billModal #billAttachmentForm #upload-vat-file-info').text('');
        $('#billModal #billAttachmentForm table tbody').empty();
        $('#billAttachmentForm .po-list').addClass('d-none');
        $('#billAttachmentForm .po-number').removeClass('d-none');
        $('#billAttachmentForm #bill_id').val(data.id);
        $('#billAttachmentForm .po-number').val(data.purchase_order.reference_no);
        $('#billAttachmentForm #bill_no').val(data.bill_no);
        $('#billAttachmentForm #bill_date').val(data.bill_date);
        $('#billAttachmentForm #supplier_name').val(data.supplier.name);
        $('#billAttachmentForm #sub_total_amount').val(data.sub_total_amount);
        $('#billAttachmentForm #vat_amount').val(data.vat_amount);
        $('#billAttachmentForm #bill_amount').val(data.bill_amount);
        $('#billAttachmentForm .invoice-file').addClass('d-none');
        $('#billAttachmentForm .vat-file').addClass('d-none');
        $('#billModal #po_type').val(data.purchase_order.type);
        if(data.invoice_file)
        {
            $('#billAttachmentForm .invoice-file').removeClass('d-none');
            $('#billAttachmentForm .invoice-file').attr('href','/'+data.invoice_file);
        }
        if(data.vat_file)
        {
            $('#billAttachmentForm .vat-file').removeClass('d-none');
            $('#billAttachmentForm .vat-file').attr('href','/'+data.vat_file);
        }
        let table_data = '';
        if(parseInt(data.purchase_order.type) === 1)//For Regular Purchase We have GRN Data
        {
            $('.type_regular').removeClass('d-none');
            $('.type_service').addClass('d-none');
            $('.total_text').attr('colspan',5);
            Object.values(data.grn_list).forEach(function(grn){
                table_data += `<tr>
                        <td class="text-center">${grn.reference_no}</td>
                        <td class="text-center">${grn.grn_reference_no}</td>
                        <td class="text-center">${grn.received_date}</td>
                        <td class="text-center">${grn.challan}</td>
                        <td class="text-center">
                            <a href="/${grn.challan_file}" target="_blank" class="btn ${grn.challan_file ? 'btn-success' : 'btn-secondary'} btn-xs"><i class="las la-file-invoice"></i></a>
                        </td>
                        <td class="text-right sub_total_amount">${grn.total_price}</td>
                        <td class="text-right vat_amount">${grn.vat}</td>
                        <td class="text-right transport_cost">${parseFloat(grn.transport_cost||'0.00')}</td>
                        <td class="text-right bill_amount">${grn.gross_price}</td>
                        <td class="text-center">
                            <div class="custom-control custom-checkbox">
                            <input type="checkbox" value="${grn.grn_id}" name="grn_id[]"
                            class="custom-control-input select_data" onchange="select_single_item()" ${parseInt(grn.is_checked) === 1 ? 'checked' : ''} id="checkbox_${grn.grn_id}">
                            <label class="custom-control-label" for="checkbox_${grn.grn_id}"></label>
                        </div>
                        </td>
                    </tr>`;
            });
            let total = $('.select_data').length; //count total checkbox
            let total_checked =  $('.select_data:checked').length;//count total checked checkbox
            (total == total_checked) ? $('#select_all').prop('checked',true) : $('#select_all').prop('checked',false);
        }else{
            $('.type_regular').addClass('d-none');
            $('.type_service').removeClass('d-none');
            $('.total_text').attr('colspan',2);
            Object.values(data.purchase_order.rel_purchase_order_items).forEach(function(item){
                table_data += `<tr>
                        <td class="text-left">${item.rel_product.name}</td>
                        <td class="text-center">${item.rel_product.category.name}</td>
                        <td class="text-right sub_total_amount">${item.sub_total_price}</td>
                        <td class="text-right vat_amount">${item.vat}</td>
                        <td class="text-right bill_amount">${item.total_price}</td>
                    </tr>`;
            });
        }
        $('#billModal table tbody').html(table_data);
        $('.save-btn').prop("disabled", false);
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

    if(!$('#billAttachmentForm #bill_no').val())
    {
        $.notify("Please enter bill number!","error");
    }else if(!$('#billAttachmentForm #bill_amount').val() && $('#billAttachmentForm #bill_amount').val() <= 0){
        $.notify("Total bill amount must be greater than 0!","error");
    }else{
        const amend_id = $('#billAttachmentForm #po_id option:selected').data('amend');
        let form = document.getElementById('billAttachmentForm');
        let formData = new FormData(form);
        formData.append('amend_id', amend_id);
        let url = "";
        if($('#billAttachmentForm #bill_id').val())
        {
            url = "{{url('pms/billing-audit/bill-update')}}";
        }else{
            url = "{{url('pms/billing-audit/bill-store')}}";
        }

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
                    if($('#billAttachmentForm #bill_id').val())
                    {
                        table.ajax.reload(null, false);
                    }else{
                        table.ajax.reload();
                    }

                    $('#billModal').modal('hide');
                }

            },
            error: function (xhr, ajaxOption, thrownError) {
                console.log(thrownError + '\r\n' + xhr.statusText + '\r\n' + xhr.responseText);
            }
        });
    }

}

function getPoGrnList(po_id)
{
    $('#billAttachmentForm #supplier_id').val($('#billAttachmentForm #po_id option:selected').data('supplier_id'));
    $('#billAttachmentForm #supplier_name').val($('#billAttachmentForm #po_id option:selected').data('supplier_name'));
    const type = $('#billAttachmentForm #po_id option:selected').data('type');
    const ijo_char = $('#billAttachmentForm #po_id option:selected').text();
    const amend_id = $('#billAttachmentForm #po_id option:selected').data('amend');
    if(ijo_char.substring(0, 3) === 'IJO'){
        $("#regular_suppliers, #po_advance").addClass('d-none');
        $("#local_suppliers").removeClass('d-none');
        setTimeout(() => {
            $("#local_suppliers .select2").select2();
        }, 1000);
    } else {
        $("#local_suppliers").addClass('d-none');
        $("#regular_suppliers, #po_advance").removeClass('d-none');
    }
    
    $('#billModal #po_type').val(type);
    let table_data = '';
    $('#billModal table tbody').empty();
    $('#billModal table #sub_total_amount').val('0');
    $('#billModal table #vat_amount').val('0');
    $('#billModal table #bill_amount').val('0');
    $('#billModal table #transport_cost').val('0');

    $.ajax({
        url: "{{url('pms/billing-audit/grn_list')}}/"+po_id+(amend_id >= 0 ? '?amend_id='+amend_id : ''),
        type: "GET",
        beforeSend: function(){
            $(".append_id").val("");
            $("#service_po_appends").addClass("d-none");
            $('.formLoader').removeClass('d-none');
            $('.fornTable').addClass('d-none');
        },
        complete: function(){
            $('.formLoader').addClass('d-none');
            $('.fornTable').removeClass('d-none');
        },
        success: function (data) {
            console.log(data);
            if (data.status == 'success') {
                if(parseInt(type) === 1)//For Regular Purchase We have GRN Data
                {
                    $('.type_regular').removeClass('d-none');
                    $('.type_service').addClass('d-none');
                    $('.total_text').attr('colspan',5);

                    Object.values(data.grn_list).forEach(function(grn){
                        table_data += `<tr>
                                <td class="text-center">${grn.reference_no}</td>
                                <td class="text-center">${parseInt(grn.grn_status) === 1 ? grn.grn_reference_no : null}</td>
                                <td class="text-center">${parseInt(grn.grn_status) === 1 ? moment(grn.grn_date).format('DD-MMM-YYYY h:mm:ss A') : null}</td>
                                <td class="text-center">${grn.challan}</td>
                                <td class="text-center">
                                    <a href="/${grn.challan_file}" target="_blank" disabled="${grn.challan_file ? false : true}" class="btn ${grn.challan_file ? 'btn-success' : 'btn-secondary'} btn-xs"><i class="las la-file-invoice"></i></a>
                                </td>
                                <td class="text-right sub_total_amount">${grn.total_price}</td>
                                <td class="text-right vat_amount">${grn.vat}</td>
                                <td class="text-right transport_cost">${parseFloat(grn.transport_cost||'0.00')}</td>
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
                }else{//For Service Purchase We Don't have GRN Data So We have show services
                    $('.type_regular').addClass('d-none');
                    $('.type_service').removeClass('d-none');
                    $('.total_text').attr('colspan',2);
                    Object.values(data.po.rel_purchase_order_items).forEach(function(item){
                        table_data += `<tr>
                                <td class="text-left">${item.rel_product.name}</td>
                                <td class="text-center">${item.rel_product.category.name}</td>
                                <td class="text-right sub_total_amount">${item.sub_total_price}</td>
                                <td class="text-right vat_amount">${item.vat}</td>
                                <td class="text-right vat_amount">0</td>
                                <td class="text-right bill_amount">${item.total_price}</td>
                            </tr>`;
                    });
                    $('#sub_total_amount').val(parseFloat(data.po.total_price||0).toFixed(2));
                    $('#vat_amount').val(parseFloat(data.po.vat||0).toFixed(2));
                    $('#bill_amount').val(parseFloat(data.po.gross_price||0).toFixed(2));

                    //append code
                    var service_po_appends = data.po.appends;
                    var table_append_data = '';
                    if(service_po_appends.length > 0){
                        Object.values(service_po_appends).forEach(function(item){
                            var append_bill_status = "<input type='radio' name='append_bill' class='append_bill' value='"+item.id+"'>";
                            if(item.bill_status == 1){
                                append_bill_status = 'Bill Submitted';
                            }
                            table_append_data += 
                            '<tr>\
                                <td class="text-center">'+item.append_no+'</td>\
                                <td class="text-right">'+item.amount+'</td>\
                                <td class="text-center">'+append_bill_status+'</td>\
                            </tr>';
                        });
                        console.log(table_append_data);
                        $("#service_po_appends tbody").html(table_append_data);
                        $("#service_po_appends").removeClass("d-none");
                    } else {
                        $("#service_po_appends").addClass("d-none");
                    }
                    console.log(service_po_appends);
                }
                
                $('#billModal table.bill-modal tbody').html(table_data);
            }else{
                $.notify('No GRN data found','error');
            }

            $('#advance_amount').val(parseFloat(data.advance_paid));
        },
        error: function (xhr, ajaxOption, thrownError) {
            console.log(thrownError + '\r\n' + xhr.statusText + '\r\n' + xhr.responseText);
        }
    });
}

$(document).on("click", ".append_bill", function(){
    if($(this).is(":checked")){
        var append_bill_id = $(".append_bill:checked").val();
        $(".append_id").val(append_bill_id);
    } else {
        $(".append_id").val("");
    }    
});

function selectAllGrn() {
    if($('#select_all').is(":checked")){
        $('.select_data').prop('checked',true);
        if($('.select_data:checked').length >= 1)
        {
            $('.save-btn').prop("disabled", false);
        }
    }else{
        $('.select_data').prop('checked',false);
        $('.save-btn').prop("disabled", true);
    }
    sum_bill_amount();
}

function select_single_item()
{
    let total = $('.select_data').length; //count total checkbox
    let total_checked =  $('.select_data:checked').length;//count total checked checkbox
    (total == total_checked) ? $('#select_all').prop('checked',true) : $('#select_all').prop('checked',false);
    (total_checked > 0) ?  $('.save-btn').prop("disabled", false) : $('.save-btn').prop("disabled", true);
    sum_bill_amount();
}

function sum_bill_amount(){

    let sub_total_amount = 0;
    let vat_amount = 0;
    let transport_cost = 0;
    let total_bill_amount = 0;
    $('.sub_total_amount').each(function() {
        if($(this).closest('tr').find('.select_data').is(":checked"))
        {
            if ($(this).text() == '') {
                sub_total_amount += 0;
            } else {
                sub_total_amount += parseFloat($(this).text());
            }
        }
    });
    $('#sub_total_amount').val(parseFloat(sub_total_amount).toFixed(2));
    $('.vat_amount').each(function() {
        if($(this).closest('tr').find('.select_data').is(":checked"))
        {
            if ($(this).text() == '') {
                vat_amount += 0;
            } else {
                vat_amount += parseFloat($(this).text());
            }
        }
    });
    $('#vat_amount').val(parseFloat(vat_amount).toFixed(2));
    $('.transport_cost').each(function() {
        if($(this).closest('tr').find('.select_data').is(":checked"))
        {
            if ($(this).text() == '') {
                transport_cost += 0;
            } else {
                transport_cost += parseFloat($(this).text());
            }
        }
    });
    $('#transport_cost').val(parseFloat(transport_cost).toFixed(2));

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
    $('#bill_amount').val(parseFloat(total_bill_amount).toFixed(2));
}


function ChangeApprovalStatus(status,id,bill_no)
{
    $('#approvalModal #remarks').val('');
    $('#approvalModal #bill_id').val(id);
    $('#approvalModal #bill_status').val(status);
    $('#approvalModal').modal({
        keyboard: false,
        backdrop: 'static',
    });
    $('#approvalModal .modal-title').text(`Bill ${bill_no} - Approval Form`);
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
            table.ajax.reload(null, false);
            if (data.status == 'success') {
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

function bill_history(element)
{
    let id = element.attr('data-id');
    let bill = element.attr('data-bill');
    $.ajax({
        url: "{{url('pms/billing-audit/bill-history')}}/"+id,
        type: 'GET',
    })
    .done(function(data) {
        $('#bill_history_modal .modal-body').empty().html(data);
        $('#bill_history_modal').modal({
            keyboard: false,
            backdrop: 'static',
        });
        $('#bill_history_modal .modal-title').text(`${bill} - Bill History`);
    })
    .fail(function(response){
        $.notify('Something went wrong!','error');
    });
}

function generateBillNo()
{
    const prefix = "PMS";
    const date = new Date(); // Get the current date
    const year = date.getFullYear().toString().slice(-2); // Get last two digits of the year
    const month = (date.getMonth() + 1).toString().padStart(2, '0'); // Get the month (0-based index, hence +1)
    const randomNumber = Math.floor(Math.random() * 9000) + 1000; // Generates a random number between 100000 and 999999
    const bill_no = prefix + year + month + randomNumber.toString();
    $('#bill_no').val(bill_no);
}
</script>
@endsection

