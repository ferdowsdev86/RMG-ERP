@extends('merch.layout')
@section('title', 'Order PO')
@section('main-content')
@push('css')
    <style>
        .select2 {
            width: 100% !important;
        }
        .size-qty{
            position: relative;
        }
        .preview-po{
            width: 14%;
            margin: 0 auto;
        }
        .preview-small {
            width: 20% !important;
        }

        .dropdown-menu{
            min-width: 60px !important;
        }

        .dropdown-toggle::after {
            display: none;
            content: "none";
        }

        .dropdown-menu.show {
            margin-left: -25px;
        }
        .file-zone {
            padding: 6px 10px;
        }
        .order-info{
            position: absolute; top: 10px;
        }
        /*.upload-sec-section{
            position: absolute;
            top: 10px;
            width: 100%;
        }*/
        #po-list-section{
            height: 500px;
            overflow: auto;
        }
        .iq-card .iq-card-header {
            padding: 10px 20px;
            min-height: auto;
        }
        .form-group.rfid label {
            top: -5px;
            left: 10px;
            background: white;
        }
        .rfid span.select2-container {
            top: 0;
            left: 0;
        }
    </style>
@endpush
<div class="main-content">
    <div class="main-content-inner">
        <div class="breadcrumbs ace-save-state" id="breadcrumbs">
            <ul class="breadcrumb">
                <li>
                    <i class="ace-icon fa fa-home home-icon"></i>
                    <a href="#">Merchandising</a>
                </li>
                <li>
                    <a href="#">Order</a>
                </li>
                <li class="active">PO</li>
                <li class="top-nav-btn">
                    <a class="btn btn-sm btn-primary text-white" href="{{ url('merch/po') }}"><i class="las la-list"></i> PO List</a> &nbsp;
                    <a class="btn btn-sm btn-success text-white" href="{{ url('merch/orders') }}"><i class="las la-list"></i> Order List</a>
                </li>
            </ul><!-- /.breadcrumb -->

        </div>

        <div class="page-content">
            <div class="panel panel-success">
                <div class="panel-body pb-2 rule-section">
                    <div class="row">
                        <div class="offset-sm-3 col-sm-6 p-0">
                            <form role="form" method="get" action="{{ url('merch/po-order')}}" class="attendanceReport" id="attendanceReportEmp">
                                <div class="panel" style="margin-bottom: 0;">

                                    <div class="panel-body" style="padding-bottom: 5px;">
                                        <div class="row">
                                            <div class="col-8 pl-0">
                                                <div class="form-group has-float-label has-required select-search-group">
                                                    @if(isset($order) && $order != null)
                                                        {{ Form::select('order_id', [$order->order_id => $order->order_code.' - '.$order->style->stl_no], $order->order_id, ['placeholder'=>'Select Internal Order No/Style No', 'id'=>'order_id', 'class'=> 'mbm-order-no no-select ','style', 'required'=>'required']) }}
                                                    @else
                                                        {{ Form::select('order_id', [Request::get('order_id') => Request::get('order_id')], Request::get('order_id'), ['placeholder'=>'Select Internal Order No/Style No', 'id'=>'order_id', 'class'=> 'mbm-order-no no-select ','style', 'required'=>'required']) }}
                                                    @endif
                                                    <label  for="order_id"> Internal Order No/Style No </label>
                                                </div>
                                            </div>

                                            <div class="col-4 pl-0">
                                                <button type="submit" class="btn btn-primary btn-sm activityReportBtn"><i class="fa fa-search"></i> Search</button>

                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                    @if(isset($order) && $order != null)
                        @include('merch.common.order_info')
                    @endif
                </div>
            </div>
            @php
                $existBuyer = [68, 47, 44, 49, 51, 159, 157, 134, 197, 203];
            @endphp
            @if(isset($order) && $order != null)
                <div class="iq-card">
                    <div class="iq-card-body">
                        <h4 class="text-left"> Sales Contract No: {{ $order->sales_contract_no }}</h4>
                    </div>
                </div>
                @if(auth()->user()->canany(['Manage Po']))
                <div class="iq-accordion career-style mat-style  ">
                    @if($order->costing_status == 1 || in_array($order->order_type, [2,10]))
                    @if(in_array($order->mr_buyer_b_id, $existBuyer) || $is_sample)
                    <div class="iq-card iq-accordion-block accordion-active">
                       <div class="active-mat clearfix">
                          <div class="container-fluid">
                             <div class="row">
                                <div class="col-sm-12"><a class="accordion-title"><span class="header-title"> PO File Upload </span> </a></div>
                             </div>
                          </div>
                       </div>
                       <div class="accordion-details">
                            <hr>
                            @if($is_sample)
                            <div class="row">
                                <div class="offset-sm-3 col-sm-6">
                                    @if (auth()->user()->canany(['Sample PO Import']))
                                    <form class="" id="excelProcess" method="post" enctype="multipart/form-data"> 
                                        {{ csrf_field() }} 
                                        <input type="hidden" name="order_id" id="order_id" value="{{ $order->order_id }}">
                                        <input type="hidden" name="order_qty" id="ord_qty" value="{{ $order->order_qty }}">
                                        <input type="hidden" name="order_delivery_date" id="ord_delivery_date" value="{{ $order->order_delivery_date }}">
                                        <input type="hidden" name="b_id" id="b_id" value="{{ $order->mr_buyer_b_id }}">
                                        <input type="hidden" name="style" id="style_name" value="{{ trim($order->style->stl_no) }}">
                                        <input type="hidden" name="season_code" id="style_name" value="{{ $getSeason[$order->style->mr_season_se_id]->se_name??'' }}">
                                        <input type="hidden" name="month_year" id="month_year" value="{{ $order->order_year.'-'.$order->order_month }}">
                                        <div class="process w-100 mt-3" id="process-file">
                                            <div class="alert alert-danger alert-dismissible" role="alert" id="alert-section" style="display:none;"><button type="button" class="close text-black" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">&times;</span></button> <p id="alert-message"></p></div>
                                            <div id="differences-area" style="display:none;">
                                                <div id="differences-table"></div>
                                                <div class="form-group has-required has-float-label">
                                                    <input type="text" name="diff_message" class="form-control" id="diff_size" placeholder="type comment ...">
                                                    <label for="diff_size"> Comment </label> 
                                                </div>
                                                <br>
                                            </div>
                                            
                                            <div class="row">
                                                <div class="col">
                                                    <div class="form-group has-required file-zone">
                                                        <label for="po_file"> Sample Order PO File Upload </label> 
                                                        <input type="file" name="po_file" id="po_file" class="">
                                                    </div>
                                                    <button type="submit" class=" btn btn-outline-primary btn-sm "><i class="las la-recycle"></i> Process </button>
                                                </div>
                                            </div>
                                        </div>
                                    </form>
                                    @else 
                                        <div class="alert alert-solid alert-danger d-flex align-items-center" role="alert">
                                            <svg class="bi flex-shrink-0 me-2" width="24" height="24">
                                                <use xlink:href="#exclamation-triangle-fill"></use>
                                            </svg>
                                            <div>
                                                You don't have permission to import PO on Sample Order
                                            </div>
                                        </div>
                                    @endif
                                </div>
                            </div>
                            @else
                            <div class="row">
                                <div class="offset-sm-3 col-sm-6">
                                    
                                    <form class="" id="pdfProcess" method="post" enctype="multipart/form-data"> 
                                    {{ csrf_field() }} 
                                    <input type="hidden" name="order_id" id="order_id" value="{{ $order->order_id }}">
                                    <input type="hidden" name="order_qty" id="ord_qty" value="{{ $order->order_qty }}">
                                    <input type="hidden" name="order_delivery_date" id="ord_delivery_date" value="{{ $order->order_delivery_date }}">
                                    <input type="hidden" name="b_id" id="b_id" value="{{ $order->mr_buyer_b_id }}">
                                    <input type="hidden" name="style" id="style_name" value="{{ trim($order->style->stl_no) }}">
                                    <input type="hidden" name="season_code" id="style_name" value="{{ $getSeason[$order->style->mr_season_se_id]->se_name??'' }}">
                                    <input type="hidden" name="month_year" id="month_year" value="{{ $order->order_year.'-'.$order->order_month }}">
                                    <div class="process w-100 mt-3" id="process-file">
                                        <div class="alert alert-danger alert-dismissible" role="alert" id="alert-section" style="display:none;"><button type="button" class="close text-black" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">&times;</span></button> <p id="alert-message"></p></div>
                                        <div id="differences-area" style="display:none;">
                                            <div id="differences-table"></div>
                                            <div class="form-group has-required has-float-label">
                                                <input type="text" name="diff_message" class="form-control" id="diff_size" placeholder="type comment ...">
                                                <label for="diff_size"> Comment </label> 
                                            </div>
                                            <br>
                                        </div>
                                        @if(in_array($order->mr_buyer_b_id, [47]))
                                        <div class="multi-process-section inline-block">
                                            <div class="upload-first-section " id="first-section">
                                                <div class="form-group has-required file-zone">
                                                    <label for="file"> PO Size Color Breakdown File Upload </label> 
                                                    <input type="file" name="size_color_file" id="file" class="">
                                                </div>
                                                <button type="button" class=" btn btn-outline-success btn-sm next-process" data-type="next"> &nbsp; Next <i class="las la-angle-double-right"></i> </button>
                                            </div>
                                            <div class="upload-sec-section " style="display: none;" id="sec-section">
                                                <div class="form-group has-required file-zone">
                                                    <label for="file"> Purchase Order File Upload </label> 
                                                    <input type="file" name="purchase_order_file" id="country_file" class="">
                                                    <input type="hidden" name="multi_file" value="1">
                                                </div>
                                                <button type="button" class=" btn btn-outline-success btn-sm prev-process" data-type="prev"><i class="las la-angle-double-left"></i> Previous &nbsp; </button>
                                                &nbsp;
                                                <button type="submit" class=" btn btn-outline-primary btn-sm "><i class="las la-recycle"></i> Process </button>
                                            </div>
                                        </div> 
                                        @elseif(in_array($order->mr_buyer_b_id, [68]))   
                                        <div class="row">
                                            <div class="col">
                                                <div class="form-group has-required file-zone">
                                                    <label for="file"> PO Size Color Breakdown File Upload(Multiple) </label> 
                                                    <input type="file" name="size_color_file[]" id="file" class="" multiple>
                                                </div>
                                                <button type="submit" class=" btn btn-outline-primary btn-sm "><i class="las la-recycle"></i> Process </button>
                                            </div>
                                        </div>
                                        @else
                                        <div class="row">
                                            <div class="col">
                                                <div class="form-group has-required file-zone">
                                                    <label for="file"> PO Size Color Breakdown File Upload </label> 
                                                    <input type="file" name="size_color_file" id="file" class="">
                                                </div>
                                                <button type="submit" class=" btn btn-outline-primary btn-sm "><i class="las la-recycle"></i> Process </button>
                                            </div>
                                        </div>
                                        @endif
                                    </div>
                                </form>
                                </div>
                            </div>
                            @endif
                       </div>
                    </div>
                    @endif
                    <div class="iq-card iq-accordion-block @if(!in_array($order->mr_buyer_b_id, $existBuyer)) accordion-active @endif">
                       <div class="active-mat clearfix">
                            <div class="container-fluid">
                             
                                <div class="row">
                                    <div class="col pr-0">
                                        <a class=""><span class="header-title text-black"> PO Manual Entry </span> </a>
                                    </div>
                                </div>
                            </div>
                       </div>
                       <div class="accordion-details">
                            <hr>
                            <form class="form-horizontal" role="form" id="poForm"  method="post" enctype="multipart/form-data">
                                
                                <input type="hidden" name="order_id" value="{{ $order->order_id }}">
                                <input type="hidden" id="total-po-order" value="{{ $totalPoQty }}">
                                <input type="hidden" id="total-order-qty" value="{{ $order->order_qty }}">
                                {{ csrf_field() }}
                                <div class="panel-body">
                                    <div class="row">
                                        <div class="col pr-0">
                                            <div class="form-group has-float-label has-required mb-0">
                                                <input type="text" name="po_no" id="po_no" class="form-control " autocomplete="off" onClick="this.select()" value="" placeholder="Enter PO Number" autofocus required>
                                                <label  for="po_no"> PO Number </label>
                                            </div>
                                        </div>
                                        <div class="col pr-0">
                                            <div class="form-group has-float-label has-required select-search-group">
                                                <select name="clr_id" id="color" class="form-control" required>
                                                    <option value=""> - Select - </option>
                                                    @foreach($getColor as $k => $color)
                                                        <option value="{{ $k }}">{{ $color }}</option>
                                                    @endforeach
                                                </select>
                                                <label  for="color"> Color </label>
                                            </div>
                                        </div>
                                        <div class="col pr-0">
                                            <div class="form-group has-float-label has-required select-search-group">
                                                <select name="po_delivery_country" id="country" class="form-control" required>
                                                    <option value=""> - Select - </option>
                                                    @foreach($getCountry as $k => $country)
                                                        <option value="{{ $k }}">{{ $country }}</option>
                                                    @endforeach
                                                </select>
                                                <label  for="country"> Country </label>
                                            </div>
                                        </div>
                                        <div class="col pr-0">
                                            <div class="form-group has-float-label select-search-group">
                                                <select name="port_id" id="port" class="form-control" disabled>
                                                    <option value=""> - Select - </option>
                                                </select>
                                                <label  for="port"> Port </label>
                                            </div>
                                        </div>
                                        <div class="col pr-0">
                                            <div class="form-group has-float-label mb-0">
                                                <input type="text" data-type="remarks" name="remarks" id="remarks" class="form-control" autocomplete="off" value="" placeholder="Enter remarks">
                                                <label  for="remarks"> Remarks </label>
                                            </div>
                                        </div>

                                        {{-- <div class="col pr-0">
                                            <div class="form-group has-float-label has-required mb-0">
                                                <input type="text" name="fob" id="fob" class="form-control " autocomplete="off" onClick="this.select()" value="0" placeholder="Enter FOB" required >
                                                <label  for="fob"> FOB </label>
                                            </div>
                                        </div> --}}
                                        <div class="col pr-0">
                                            <div class="form-group has-float-label has-required mb-0">
                                                <input type="date" name="po_ex_fty" id="exfty" class="form-control action-input" value="{{ $order->order_delivery_date??date('Y-m-d')}}" required>
                                                <label  for="exfty"> Ex-fty </label>
                                            </div>
                                        </div>
                                        <div class="col">
                                            <div class="form-group has-float-label has-required mb-0">
                                                <input type="text" step="any" min="0" name="po_qty" id="quantity" class="form-control changesNo action-input" autocomplete="off" onkeypress="return IsNumeric(event);" onClick="this.select()" value="0" readonly>
                                                <label  for="quantity">Po Quantity </label>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row mb-3">
                                        <div class="col pr-0">
                                            <div class="form-group has-float-label has-required mb-0">
                                                <input type="text" name="season_code" id="season_code" class="form-control " autocomplete="off" onClick="this.select()" value="" placeholder="Enter Season Code" required>
                                                <label for="season_code"> Season Code </label>
                                            </div>
                                        </div>
                                        
                                        <div class="col pr-0">
                                            <div class="form-group has-float-label has-required mb-0">
                                                <input type="text" name="ship_mode" id="ship_mode" class="form-control " autocomplete="off" onClick="this.select()" value="" placeholder="Enter Ship Mode" required>
                                                <label for="ship_mode"> Ship Mode </label>
                                            </div>
                                        </div>
                                        <div class="col pr-0">
                                            <div class="form-group has-float-label has-required mb-0">
                                                <input type="text" name="inco_term" id="inco_term" class="form-control " autocomplete="off" onClick="this.select()" value="" placeholder="Enter Inco Term" required>
                                                <label for="inco_term"> Inco Term </label>
                                            </div>
                                        </div>
                                        <div class="col pr-0">
                                            <div class="form-group has-float-label has-required mb-0">
                                                <input type="text" name="vendor_code" id="vendor_code" class="form-control " autocomplete="off" onClick="this.select()" value="" placeholder="Enter Vendor Code" required>
                                                <label for="vendor_code"> Vendor Code </label>
                                            </div>
                                        </div>
                                        <div class="col pr-0">
                                            <div class="form-group has-float-label has-required mb-0">
                                                <input type="text" name="selling_fob" id="selling_fob" class="form-control " autocomplete="off" onClick="this.select()" value="{{ $orderOtherCosting->agent_fob??0}}" placeholder="Enter Vendor Code" required>
                                                <label for="selling_fob"> Selling FOB </label>
                                            </div>
                                        </div>
                                        <div class="col pr-0">
                                            <div class="form-group has-float-label mb-0 rfid">
                                                <select type="text" name="rfid_requirement" id="rfid_requirement" placeholder="Select RFID Requirement">
                                                    <option disabled>Select</option>
                                                    <option value="0">No</option>
                                                    <option value="1">Yes</option>
                                                </select>
                                                <label for="rfid_requirement"> RFID Requirement </label>
                                            </div>
                                        </div>
                                        <div class="col pr-0">
                                            <div class="form-group has-float-label mb-0 rfid">
                                                <select type="text" name="hanger_status" id="hanger_status" placeholder="Select Hanger Status">
                                                    <option disabled>Select</option>
                                                    <option value="0">No</option>
                                                    <option value="1">Yes</option>
                                                </select>
                                                <label for="hanger_status"> Hanger Status </label>
                                            </div>
                                        </div>
                                    </div>
                                    <!-- Modal -->
                                    <div class="modal fade" id="exampleModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true" data-backdrop="static" data-keyboard="false">
                                        <div class="modal-dialog" role="document">
                                            <div class="modal-content">
                                                <div class="modal-header">
                                                    <h5 class="modal-title" id="exampleModalLabel"> Size</h5>
                                                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                        <span aria-hidden="true">&times;</span>
                                                    </button>
                                                </div>
                                                <div class="modal-body">
                                                    <div class='row'>
                                                        <div class='col-sm-12 table-wrapper-scroll-y table-custom-scrollbar' id="po-list-section">
                                                            <table class="table table-bordered table-hover table-fixed table-responsive" id="itemList">
                                                                
                                                                <tbody>
                                                                @foreach($getSizeGroup as $size)
                                                                    <tr>
                                                                        <th width="10" style="padding: 10px 20px;">{{ $size->mr_product_pallete_name }}</th>
                                                                        <td style="padding: 3px;">
                                                                            <input type="text" step="any" min="0" name="size_group[{{ $size->id }}]" id="size-{{ $size->mr_product_pallete_name }}" class="form-control size-qty action-input" autocomplete="off" onkeypress="return IsNumeric(event);" onClick="this.select()" value="0">
                                                                        </td>
                                                                    </tr>

                                                                @endforeach
                                                                </tbody>
                                                            </table>
                                                            <div class="form-group has-float-label mb-0">
                                                                <input type="text" step="any" min="0" name="totalqty" id="totalQty" class="form-control action-input" autocomplete="off" onkeypress="return IsNumeric(event);" onClick="this.select()" value="0" readonly>
                                                                <label  for="totalQty"> Total Quantity </label>
                                                            </div>
                                                        </div>

                                                    </div>
                                                </div>
                                                <div class="modal-footer">
                                                    <button type="button" data-dismiss="modal" class="btn btn-primary">Save changes</button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="row">
                                        <div class="col-sm-3">
                                            <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#exampleModal" data-toggle="tooltip" data-placement="top" title="Click To Show Respective Size" data-original-title="Click To Show Respective Size" >
                                               <i class="fa fa-edit"></i> Click To Show Respective Size
                                            </button>
                                        </div>
                                        {{-- country address --}}
                                        <div class="col-sm-3">
                                            <div class="form-group has-float-label mb-0">
                                                <input type="text" name="country_address" id="country_address" class="form-control" placeholder="Enter Country Address">
                                                <label for="country_address"> Country Address </label>
                                            </div>
                                        </div>
                                        <div class="col-sm-1">
                                            <div class="form-group has-float-label mb-0">
                                                <input type="text" name="others" id="others" class="form-control" placeholder="Enter Others">
                                                <label for="others"> Others </label>
                                            </div>
                                        </div>
                                        <div class="col-sm-2">
                                            <div class="form-group file-zone">
                                                <label for="attached-file">Po Attached File</label> 
                                                <input type="file" name="attached_file" id="attached-file" class="">
                                                
                                            </div>
                                        </div>
                                        <div class="col-sm-3">
                                            <button type="button" class="btn btn-outline-success btn-lg text-center pull-right poBtn" onClick="savePO('manual')"><i class="fa fa-save"></i> Save</button>
                                            <button type="button" class="btn btn-outline-primary btn-lg text-center pull-right poBtn mr-3" onClick="previewPO()"><i class="fa fa-eye"></i> Preview</button>
                                        </div>
                                    </div>

                                </div>
                            </form>
                       </div>
                    </div>
                    @else
                    <div class="panel">
                        <div class="panel-body">
                            <h3 class="text-center mt-10" style="color:red"> Cannot enter/upload PO, because order costing is not confirmed!</h3>
                        </div>
                    </div>
                    @endif
                </div>
                @endif
                <div class="iq-card">
                    <div class="iq-card-header mb-0">
                        <div class="row">
                            <div class="col-2 pl-0">
                                <h4 class="iq-header-title">List of PO </h4>
                            </div>
                            <div class="col-7 p-0 text-center">
                                <table class="table m-0">
                                    <tbody>
                                        <tr>
                                            <th align="right" class="no-padding" style="border: 0; font-size:12px;">
                                                Order Qty:
                                                <span style="color: maroon; font-size:12px;" id="odr_qty_view">{{ $order->order_qty }}</span>
                                            </th>
                                            <th align="center" class="no-padding" style="border: 0; font-size:12px;">
                                                Total PO Qty:
                                                <span style="color: maroon; font-size:12px;" id="po_qty_total">{{ $totalPoQty }}</span>
                                            </th>
                                            <th align="center" class="no-padding" style="border: 0; font-size:12px;">
                                            Status:
                                            @if($order->order_qty != $totalPoQty)
                                                <span style="color: #f64111; font-size:12px;" id="po_qty_total"> Order & PO Qty Mismatched, PO won't be transferred to planning!</span>
                                            @else
                                                <span style="color: #36c271; font-size:12px;" id="po_qty_total"> PO Completed</span>
                                            @endif
                                            @if($order->mr_buyer_b_id == '68')
                                                @php
                                                    $sellerNameMissing = '';
                                                    $missingSeller = collect($polist)->whereNull('seller')->pluck('po_no')->all();
                                                    if(count($missingSeller) > 0){
                                                        $sellerNameMissing = implode(',', $missingSeller);
                                                    }
                                                @endphp
                                                @if($sellerNameMissing != '')
                                                <br>
                                                <span style="color: #f64111; font-size:12px;"> The seller name for that PO( {{ $sellerNameMissing }} )is missing, please update it. </span>
                                                @endif
                                            @endif
                                            </th>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                            <div class="col-3 pr-0">
                                <a class="btn btn-sm btn-success add-new text-white pull-right" data-type="size breakdown"><i class="las la-list"></i> Size Color Breakdown</a>
                            </div>
                        </div>
                    </div>
                    <div class="iq-card-body p-0">
                        @include('merch.common.order_po_list')
                    </div>
                </div>
                @include('merch.common.right-modal')
            @endif
        </div><!-- /.page-content -->
    </div>
</div>
@push('js')

    @if(session()->has('message'))
        <script type="text/javascript">
            toastr.info({{session()->get('message')}});
        </script>
    @endif
    <script type="text/javascript">
        @if(isset($order) && $order != null)
            var sizeQty = @json($sizeValue);
        @endif
        function savePO(savetype) {
            if(savetype =='manual' ) $(".app-loader").show();
            var curStep = $("#poForm"),
                curInputs = curStep.find("input[type='text'],input[type='hidden'],input[type='number'],input[type='date'],input[type='checkbox'],input[type='radio'],input[type='file'],textarea,select"),
                isValid = true;
            $(".form-group").removeClass("has-error");
            for (var i = 0; i < curInputs.length; i++) {
                if (!curInputs[i].validity.valid) {
                    isValid = false;
                    $(curInputs[i]).closest(".form-group").addClass("has-error");
                }
            }

            // PO qty > 0
            if(parseInt($("#quantity").val()) < 1){
                isValid = false;
                $("#quantity").notify("Qty at least 1 or more ", 'error');
                $(".app-loader").hide();
                return false;
            }
            // total quantity check PO quantity
            var poQuantity = $("#quantity").val(), totalQuantity = $("#totalQty").val();

            // order quantity check total PO quantity
            var orderPoQty = $("#total-po-order").val(), totalOrderQty = $("#total-order-qty").val();
            // console.log(totalOrderQty, totalQuantity, orderPoQty)
            // if(parseInt(totalOrderQty) < (parseInt(totalQuantity) + parseInt(orderPoQty))){
            // if(parseInt(totalOrderQty) !== (parseInt(totalQuantity) + parseInt(orderPoQty))){
            //     isValid = false;
            //     var leftQty = parseInt(totalOrderQty) - parseInt(orderPoQty);
            //     // $("#quantity").notify("There are "+leftQty+" order qty", 'error');
            //     $("#quantity").notify("The total Quantity of\nPO Quantity\n does not match!", 'error');
            //     $(".app-loader").hide();
            //     return false;
            // }

            var form = $("#poForm")[0];
            
            if (isValid){
                $.ajax({
                    type: "POST",
                    url: '{{ route("po.store") }}',

                    headers: {
                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    },
                   // data: form.serialize(), // serializes the form's elements.
                   processData: false,
                   contentType: false,
                   data: new FormData(form),
                  
                    success: function(response)
                    {
                        // console.log(response)
                        $.notify(response.message, response.type);
                        if(response.type === 'success'){
                            location.reload();
                        }
                        $(".app-loader").hide();
                    },
                    error: function (reject) {
                        $(".app-loader").hide();
                        // console.log(reject);
                        if( reject.status === 400) {
                            var data = $.parseJSON(reject.responseText);
                            $.notify(data.message, data.type);
                        }else if(reject.status === 422){
                            var data = $.parseJSON(reject.responseText);
                            var errors = data.errors;
                             // console.log(errors);
                            for (var key in errors) {
                                var value = errors[key];
                                $.notify(value[0], 'error');
                            }

                        }
                    }
                });
            }else{
                $(".app-loader").hide();
                $.notify("Some field are required", 'error');
            }
        };
        @if(isset($order) && $order != null)
        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });
        @endif

        
    </script>
    <script src="{{ asset('assets/js/po.js')}}"></script>

    <script type="text/javascript">
        $('#excelProcess').submit(function(e) {
            e.preventDefault();
            $("#alert-section").hide();
            let formData = new FormData(this);
            $(".app-loader").show();
            $.ajax({
                type:'POST',
                url: url+"/merch/import-sample-order-po-excel",
                data: formData,
                contentType: false,
                processData: false,
                success: (response) => {
                    // console.log(response)
                    $(".app-loader").hide();
                    if(response.type === 'success' || (response.stage !== undefined && response.stage === 1)){
                        $.notify('Successfully PO Upload', 'success');
                        location.reload();
                    }else{
                        $("#alert-message").html(response.message);
                        $("#alert-section").show();
                        if(response.diff_table !== undefined && response.diff_table !== ''){
                            $("#differences-table").html(response.diff_table);
                            $("#differences-area").show();
                        }
                    }
                    
                },
                error: function (jqXHR, exception) {
                    var msg = '';
                    if (jqXHR.status === 0) {
                        msg = 'Not connect.\n Verify Network.';
                    } else if (jqXHR.status == 404) {
                        msg = 'Requested page not found. [404]';
                    } else if (jqXHR.status == 500) {
                        msg = 'Internal Server Error [500].';
                    } else if (exception === 'parsererror') {
                        msg = 'Requested JSON parse failed.';
                    } else if (exception === 'timeout') {
                        msg = 'Time out error.';
                    } else if (exception === 'abort') {
                        msg = 'Ajax request aborted.';
                    } else {
                        msg = 'Uncaught Error.\n' + jqXHR.responseText;
                    }
                    $(".app-loader").hide();
                    $("#alert-message").html(msg);
                    $("#alert-section").show();
                }
            });
        });
    </script>
@endpush
@endsection
