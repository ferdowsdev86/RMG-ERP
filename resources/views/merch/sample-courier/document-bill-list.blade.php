@extends('accounting.backend.layouts.master-layout')
@section('title', 'Sample Courier')
@section('main-content')
@push('css')
<style>
label.custom-input-label{
    position: absolute;
    top: -10px;
    left: 25px;
    background: #FFF;
    padding: 0 5px;
    color: #004a97;
    font-size: 12px;
    font-family: verdana;
    z-index: 9;
}
input::placeholder {
    -size: 13px;
}
.bg-aliceblue{
    background: aliceblue;
}
.bg-lightblue{
    background: lightblue;
}
.opacity-1{
    opacity: 1;
}
.fs-14{
    font-size: 14px;
}
.fade2 {
    transform: scale(0.9);
    opacity: 0;
    transition: all .2s linear;
}
.fade2.show {
    opacity: 1;
    transform: scale(1);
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
                <li class="active">Courier Document</li>
            </ul><!-- /.breadcrumb -->
        </div>
        {{-- <sample-courier :attributes="{{ json_encode($data) }}" />  --}}

        <div class="card">
            <div class="card-header radius-top-5 d-flex align-items-center justify-content-between">
                <h3 class="card-title mb-0"><i class="fa fa-list"></i> {{ $title }}</h3>
                <div class="card-tools">
                    @if(auth()->user()->canany(['Courier Document Finance Bill Submission']))
                    <a href="javascript:" class="btn btn-primary border-0 add-invoice">
                        <i class="fa fa-plus-circle"></i> Add New Invoice
                    </a>
                    @endif
                </div>
            </div>
            <div class="card-body py-4">
                <div class="form-group row mb-4">
                    <div class="col-lg-2">
                        <select class="form-control" name="spid" id="spid">
                            <option value="">Select</option>
                            @foreach($units as $unit)
                            <option value="{{ $unit['hr_unit_id'] }}" @if($spid == $unit['hr_unit_id']) selected @endif>{{ $unit['hr_unit_name'] }}</option>
                            @endforeach
                        </select>
                        <label class="custom-input-label">Shipper</label>
                    </div>
                    <div class="col-lg-2">
                        <select class="form-control" name="rcid" id="rcid">
                            <option value="">Select</option>
                            @foreach($buyers as $buyer)
                            <option value="{{ $buyer->b_id }}" @if($rcid == $buyer->b_id) selected @endif>{{ $buyer->b_name }}</option>
                            @endforeach
                        </select>
                        <label class="custom-input-label">Buyer</label>
                    </div>
                    <div class="col-lg-2">
                        <select class="form-control" name="ccid" id="ccid">
                            <option value="">Select</option>
                            @foreach($couriers as $courier)
                            <option value="{{ $courier->id }}" @if($ccid == $courier->id) selected @endif)>{{ $courier->courier_code }}</option>
                            @endforeach
                        </select>
                        <label class="custom-input-label">Courier Company</label>
                    </div>
                    <div class="col-lg-2">
                        <input type="text" class="form-control" placeholder="Way Bill Number" name="wbno" value="{{ $wbno }}" id="wbno">
                        <label class="custom-input-label">Way Bill Number</label>
                    </div>
                    <div class="col-lg-2">
                        <input type="text" class="form-control" placeholder="Invoice Number" name="invno" id="invno">
                        <label class="custom-input-label">Invoice Number</label>
                    </div>
                    <div class="col-lg-2">
                        <button class="btn btn-primary border-0 search-terms"><i class="fa fa-search"></i></button>
                        @if($reset)
                        <a href="{{ url('merch/sample-courier') }}" class="btn btn-danger border-0">
                            <i class="fa fa-times"></i>
                        </a>
                        @endif
                    </div>
                </div>

                <div class="form-group row">
                    <div class="col-lg-12">
                        <table class="table table-bordered">
                            <thead>
                                <tr class="text-center">
                                    <th>Sl</th>
                                    <th>Shipper</th>
                                    <th>Buyer</th>
                                    <th>Destination</th>
                                    <th width="180">Order Code</th>
                                    <th width="150">Way Bill Number</th>
                                    <th width="150">Invoice Number</th>
                                    <th>Courier</th>
                                    <th width="100">Status</th>
                                    <th width="150"></th>
                                </tr>
                            </thead>
                            <tbody>
                            @foreach($qry as $k => $ftc)
                                <tr>
                                    <td class="text-center">{{ $k+1 }}</td>
                                    <td>{{ $ftc->shipper }}</td>
                                    <td>{{ $ftc->buyer }}</td>
                                    <td>{{ $ftc->country }}</td>
                                    <td>{{ $ftc->order_details }}</td>
                                    <td>{{ $ftc->way_bill_number }}</td>
                                    <td>{{ $ftc->invoice_number }}</td>
                                    <td>{{ $ftc->courier }}</td>
                                    <td class="text-center">
                                    @if($ftc->status == 1)
                                        <label class="badge badge-warning">Sent to HOD</label>
                                    @elseif($ftc->status == 2)
                                        <label class="badge badge-danger">HOD Rejected</label>
                                    @elseif($ftc->status == 3)
                                        <label class="badge badge-success">HOD Approved</label>
                                    @elseif($ftc->status == 4)
                                        <label class="badge badge-warning">Sent to Audit</label>
                                    @elseif($ftc->status == 5)
                                        <label class="badge badge-danger">Audit Rejected</label>
                                    @elseif($ftc->status == 6)
                                        <label class="badge badge-success">Audit Approved</label>
                                    @elseif($ftc->status == 7)
                                        <label class="badge badge-danger">Finance Rejected</label>
                                    @elseif($ftc->status == 8)
                                        <label class="badge badge-success">Finance Approved</label>
                                    @elseif($ftc->status == 9)
                                        <label class="badge badge-success">Bill Settled</label>
                                    @else 
                                        <label class="badge badge-primary">Document Initiated</label>
                                    @endif
                                    </td>
                                    <td class="text-center">
                                        {{-- @if($ftc->status == 3 && auth()->user()->canany(['Courier Document Finance Bill Submission']))
                                        <a href="javascript:" class="btn btn-info btn-sm clone_item_clone border-0">
                                            <i class="fa fa-send"></i>
                                        </a>
                                        @endif

                                         @if($ftc->status == 1 && $ftc->mca_status == 0)
                                        <a href="javascript:" class="btn btn-info btn-sm sacr-modal-view border-0" rid="{{ $ftc->mca_id }}">
                                            <i class="fa fa-send"></i>
                                        </a>
                                        @elseif($ftc->status == 3 && $ftc->mca_status == 0)
                                        <a href="javascript:" class="btn btn-info btn-sm clone_item_clone border-0">
                                            <i class="fa fa-send"></i>
                                        </a>
                                        <div class="d-none">
                                            <div class="clone_content">
                                                <div class="form-group row mb-0">
                                                    <label class="col-lg-4 font-weight-bold">Unit</label>
                                                    <div class="col-lg-8">{{ $ftc->shipper }}</div>
                                                </div>
                                                <div class="form-group row mb-0">
                                                    <label class="col-lg-4 font-weight-bold">Buyer</label>
                                                    <div class="col-lg-8">{{ $ftc->buyer }}</div>
                                                </div>
                                                <div class="form-group row mb-0">
                                                    <label class="col-lg-4 font-weight-bold">Destination</label>
                                                    <div class="col-lg-8">{{ $ftc->country }}</div>
                                                </div>
                                                <div class="form-group row mb-0">
                                                    <label class="col-lg-4 font-weight-bold">Weight</label>
                                                    <div class="col-lg-8">{{ $ftc->weight }}</div>
                                                </div>
                                                <div class="form-group row mb-0">
                                                    <label class="col-lg-4 font-weight-bold">Total Price</label>
                                                    <div class="col-lg-8">{{ $ftc->total_price }}</div>
                                                </div>
                                                <div class="form-group row mb-2">
                                                    <label class="col-lg-4 font-weight-bold col-form-label">
                                                        Invoice Number<span class="text-danger">*</span>
                                                    </label>
                                                    <div class="col-lg-8">
                                                        <input type="text" class="form-control" placeholder="Invoice Number" name="invoice_number" value="{{ $ftc->invoice_number ?? '' }}">
                                                        <input type="hidden" name="id" value="{{ $ftc->mca_id ?? '' }}">
                                                    </div>
                                                </div>
                                                <div class="form-group row mb-2">
                                                    <label class="col-lg-4 font-weight-bold col-form-label">
                                                        Invoice Date <span class="text-danger">*</span>
                                                    </label>
                                                    <div class="col-lg-8">
                                                        <input type="date" class="form-control" placeholder="Weight" name="invoice_date" value="{{ $ftc->invoice_date ?? '' }}">
                                                    </div>
                                                </div>
                                                <div class="form-group row mb-2">
                                                    <label class="col-lg-4 font-weight-bold col-form-label">Invoice Value</label>
                                                    <div class="col-lg-8">
                                                        <input type="number" step="0.01" class="form-control" placeholder="Invoice Value" name="invoice_value" value="{{ $ftc->invoice_value ?? '' }}">
                                                    </div>
                                                </div>
                                                <div class="form-group row mb-2">
                                                    <label class="col-lg-4 font-weight-bold col-form-label">Supported File</label>
                                                    <div class="col-lg-8">
                                                        <div class="custom-file">
                                                            <input type="file" class="custom-file-input" name="invoice_file" id="invoice_file">
                                                            <label class="custom-file-label" for="invoice_file">Choose File</label>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        @elseif(($ftc->status == 4 || $ftc->status == 6) && $ftc->mca_status == 0)
                                        <a href="javascript:" class="btn btn-info btn-sm sacr-modal-view border-0" rid="{{ $ftc->mca_id }}">
                                            <i class="fa fa-send"></i>
                                        </a>
                                        <div class="d-none">
                                            <div class="clone_content text-left">
                                                <div class="form-group row mb-0">
                                                    <label class="col-lg-4 font-weight-bold">Unit</label>
                                                    <div class="col-lg-8">{{ $ftc->shipper }}</div>
                                                </div>
                                                <div class="form-group row mb-0">
                                                    <label class="col-lg-4 font-weight-bold">Buyer</label>
                                                    <div class="col-lg-8">{{ $ftc->buyer }}</div>
                                                </div>
                                                <div class="form-group row mb-0">
                                                    <label class="col-lg-4 font-weight-bold">Destination</label>
                                                    <div class="col-lg-8">{{ $ftc->country }}</div>
                                                </div>
                                                <div class="form-group row mb-0">
                                                    <label class="col-lg-4 font-weight-bold">Invoice Number</label>
                                                    <div class="col-lg-8">{{ $ftc->invoice_number }}</div>
                                                </div>
                                                <div class="form-group row mb-0">
                                                    <label class="col-lg-4 font-weight-bold">Invoice Date</label>
                                                    <div class="col-lg-8">{{ $ftc->invoice_date }}</div>
                                                </div>
                                                <div class="form-group row mb-0">
                                                    <label class="col-lg-4 font-weight-bold">Weight</label>
                                                    <div class="col-lg-8">{{ $ftc->weight }}</div>
                                                </div>
                                                <div class="form-group row mb-0">
                                                    <label class="col-lg-4 font-weight-bold">Total Price</label>
                                                    <div class="col-lg-8">{{ $ftc->total_price }}</div>
                                                </div>
                                                <!-- <div class="form-group row mb-0">
                                                    <label class="col-lg-4 font-weight-bold">Invoice Value</label>
                                                    <div class="col-lg-8">{{ $ftc->invoice_value }}</div>
                                                </div> -->
                                                <div class="form-group row mb-0">
                                                    <label class="col-lg-4 font-weight-bold">Supported File</label>
                                                    <div class="col-lg-8">
                                                        @if($ftc->invoice_file)
                                                        <a href="{{ url($ftc->invoice_file) }}" target="_blank">View</a>
                                                        @endif
                                                    </div>
                                                </div>
                                                <div class="form-group row mb-2">
                                                    <label class="col-lg-4 font-weight-bold">Remarks</label>
                                                    <div class="col-lg-8">{{  $ftc->comment }}</div>
                                                </div>
                                            </div>
                                        </div>
                                        @endif --}}

                                        <a href="javascript:" rid="{{ $ftc->id }}" class="btn btn-success btn-sm border-0 courier-document-view">
                                            <i class="fa fa-eye"></i>
                                        </a>
                                    </td>
                                </tr>
                            @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="modal fade2" id="courier_document_details_view" tabindex="-1" role="dialog" aria-labelledby="courier_document_details_viewLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg" role="document">
    <div class="modal-content">
        <div class="modal-header py-2 bg-lightblue align-items-center">
            <h3 class="modal-title font-weight-bold" id="courier_document_details_viewLabel">
                <i class="fa fa-eye"></i> Courier Document View
            </h3>
            <i class="fa fa-times-circle text-danger close fa-2x cursor-pointer opacity-1" data-dismiss="modal" aria-label="Close"></i>
            <!-- <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button> -->
      </div>
      <div class="modal-body">
        
      </div>
    </div>
  </div>
</div>

<div class="modal right fade" id="sacr-modal-view" data-keyboard="false" data-backdrop="static" tabindex="-1" role="dialog" aria-labelledby="right_modal_navbar">
  <div class="modal-dialog modal-lg right-modal-width" role="document">
      <div class="modal-content">
        <form method="post" id="<?=uniqid();?>" action="{{ url('merch/courier-document-to-hod') }}">
            <input type="hidden" name="id" id="id">
            <div class="modal-header fixed-head align-items-center justify-content-start">
                <a class="view prev_btn" data-toggle="tooltip" data-dismiss="modal" data-placement="top" title="" data-original-title="Back">
                    <i class="las la-chevron-left"></i>
                </a>
                <h5 class="modal-title ml-2"> Courier Document View </h5>
            </div>
            <div class="modal-body p-4">
                
            </div>
        </form>
      </div>
  </div>
</div>

<div class="modal right fade" id="courier-document-invoice-modal" data-keyboard="false" data-backdrop="static" tabindex="-1" role="dialog" aria-labelledby="right_modal_navbar">
  <div class="modal-dialog modal-lg right-modal-width" role="document">
      <div class="modal-content">
        <form method="post" id="<?=uniqid();?>" action="{{ url('merch/courier-document-bill-submit') }}">
            <div class="modal-header fixed-head align-items-center justify-content-start">
                <a class="view prev_btn" data-toggle="tooltip" data-dismiss="modal" data-placement="top" title="" data-original-title="Back">
                    <i class="las la-chevron-left"></i>
                </a>
                <h5 class="modal-title ml-2"> Document Courier Bill Submit </h5>
            </div>
            <div class="modal-body p-4">
                <div class="form-group row mb-4">
                    <div class="col-lg-3">
                        <select class="form-control" name="doc_sub_unit_id" id="doc_sub_unit_id"> <!--onchange="get_way_bills()"-->
                            <option value="">Select</option>
                            @foreach($units as $unit)
                            <option value="{{ $unit['hr_unit_id'] }}">{{ $unit['hr_unit_short_name'] }}</option>
                            @endforeach
                        </select>
                        <label class="custom-input-label">Shipper</label>

                        <input type="hidden" value="" name="doc_sub_buyer_id" id="doc_sub_buyer_id">
                        <input type="hidden" value="" name="doc_sub_destination_id" id="doc_sub_destination_id">
                    </div>
                    <div class="col-lg-3">
                        <select class="form-control picker-false" name="doc_sub_courier_id" id="doc_sub_courier_id"> <!--get_rate(); -->
                            <option value="">Select</option>
                            @foreach($couriers as $courier)
                            <option value="{{ $courier->id }}">{{ $courier->courier_code }}</option>
                            @endforeach
                        </select>
                        <label class="custom-input-label">Courier Company</label>
                        <!-- <div class="input-group">
                            <select class="form-control border-right-0 picker-false" name="doc_sub_destination_id" onchange="get_rate(); get_way_bills()" id="doc_sub_destination_id">
                                <option value="">Select</option>
                            </select>    
                            <div class="input-group-append">
                                <div class="input-group-text bg-transparent border-right border-top border-bottom" onclick="get_way_bills();">
                                    <i class="fa fa-refresh fa-2x"></i>
                                </div>
                            </div>
                        </div>
                        <label class="custom-input-label">Destination <span class="text-danger">*</span></label> -->
                        <!-- <select class="form-control" name="doc_sub_buyer_id" id="doc_sub_buyer_id" onchange="get_way_bills()">
                            <option value="">Select</option>
                            @foreach($buyers as $buyer)
                            <option value="{{ $buyer->b_id }}">{{ $buyer->b_name }}</option>
                            @endforeach
                        </select>
                        <label class="custom-input-label">Buyer</label> -->
                    </div>
                    <div class="col-lg-3">
                        <div class="input-group">
                            <input type="text" class="form-control border-right-0" placeholder="Invoice Number" name="invoice_number" id="invoice_number" required>
                            <div class="input-group-append">
                                <div class="input-group-text bg-transparent border-right border-top border-bottom">
                                    <i class="fa fa-refresh generatebtn fa-2x" onclick="generateInvoiceNo()"></i>
                                </div>
                            </div>
                        </div>                        
                        <label class="custom-input-label">Invoice Number <span class="text-danger">*</span></label>
                        <!--  -->
                    </div>
                    <div class="col-lg-3">
                        <input type="number" step="0.01" class="form-control" placeholder="Invoice Amount" name="invoice_amount" id="invoice_amount" required>
                        <input type="hidden" name="currency_id" id="currency_id" value="2">
                        <label class="custom-input-label">Invoice Amount <span class="text-danger">*</span></label>
                    </div>
                </div>
                <div class="form-group row mb-4">
                    <!-- <div class="col-lg-3">
                        <input type="number" class="form-control doc-sub-sc-weight" placeholder="Weight" name="weight" onchange="get_rate();" onkeyup="get_rate();">
                        <label class="custom-input-label">Weight <span class="text-danger">*</span></label>
                    </div>
                    <div class="col-lg-3">
                        <input type="number" class="form-control doc-sub-sc-rate" placeholder="Rate" name="rate" readonly>
                        <label class="custom-input-label">Rate</label>
                    </div>
                    <div class="col-lg-3">
                        <input type="text" class="form-control doc-sub-sc-total" placeholder="Total Price" name="total_price" readonly>
                        <label class="custom-input-label">Total Price <span class="text-danger">*</span></label>
                    </div> -->
                    <div class="col-lg-3">
                        <input type="date" class="form-control" placeholder="Invoice Date" name="doc_sub_invoice_date" id="invoice_date" required>
                        <label class="custom-input-label">Invoice Date <span class="text-danger">*</span></label>
                    </div>
                    <div class="col-lg-3">
                        <div class="custom-file">
                            <input type="file" class="custom-file-input" name="invoice_file" id="invoice_file" required>
                            <label class="custom-file-label" for="invoice_file">Choose File</label>
                        </div>
                        <label class="custom-input-label">File <span class="text-danger">*</span></label>
                    </div>
                    <div class="col-lg-6">
                        <input type="text" class="form-control" placeholder="Comment" name="comment">
                        <label class="custom-input-label">Remarks</label>
                    </div>
                </div>

                <div class="form-group row">
                    <div class="col-lg-12">
                        <a href="javascript:" onclick="get_way_bills();" class="btn btn-sm btn-primary">
                            <i class="fa fa-plus-circle"></i> Add Way Bill
                        </a>
                    </div>
                </div>

                <div class="form-group row">
                    <div class="col-lg-12 order-data d-none">
                        <table class="table table-bordered">
                            <thead>
                                <tr class="text-center bg-secondary">
                                    <td>Buyer</td>
                                    <td>Destination</td>
                                    <td>Way Bill Number</td>
                                    <td>Order Numbers</td>
                                    <td>Weight</td>
                                    <td>Rate</td>
                                    <td>Price</td>
                                </tr>
                            </thead>
                            <tbody></tbody>
                        </table>
                    </div>
                </div>

            </div>
            <div class="modal-footer border-top-0 d-none">
                <button type="button" class="btn btn-danger" data-dismiss="modal">Close</button>
                <button class="btn btn-primary submit-btn">Submit</button>
            </div>
        </form>
      </div>
  </div>
</div>

<div class="modal right fade" id="courier-document-way-bill-selection" data-keyboard="false" data-backdrop="static" tabindex="-1" role="dialog" aria-labelledby="right_modal_navbar">
  <div class="modal-dialog modal-lg right-modal-width" role="document">
      <div class="modal-content">
        <div class="modal-header fixed-head align-items-center justify-content-start">
            <a class="view prev_btn" data-toggle="tooltip" data-dismiss="modal" data-placement="top" title="" data-original-title="Back">
                <i class="las la-chevron-left"></i>
            </a>
            <h5 class="modal-title ml-2"> Document Courier Way Bill Selection </h5>
        </div>
        <div class="modal-body p-4">
            <div class="form-group row">
                <div class="col-lg-12 pre-loader"></div>
                <div class="col-lg-12 order-data d-none">
                    <table class="table table-bordered">
                        <thead>
                            <tr class="text-center bg-secondary">
                                <td><input type="checkbox" class="check-all"></td>
                                <td>Buyer</td>
                                <td>Destination</td>
                                <td>Way Bill Number</td>
                                <td>Order Numbers</td>
                            </tr>
                        </thead>
                        <tbody></tbody>
                    </table>
                </div>
            </div>

        </div>
        <div class="modal-footer border-top-0">
            <button type="button" class="btn btn-danger" data-dismiss="modal">Close</button>
            <button class="btn btn-primary way-bill-selection-done">Done</button>
        </div>
      </div>
  </div>
</div>
@endsection
@push('js')
<script>
$(document).on("click", ".way-bill-selection-done", function(){
    var cont = '';
    $('.way-bill-data:checked').each(function(){
        var idn = $(this).parents('tr');
        cont += 
        '<tr>\
            <td>'+ idn.find('.buyer').text() +'<input type="hidden" name="buyer[]" value="'+ idn.find('.buyer').text() +'"></td>\
            <td>'+ idn.find('.country').text() +'<input type="hidden" name="country[]" value="'+ idn.find('.country').text() +'"><input type="hidden" class="country_id" name="country_id[]" value="'+ idn.find('.country_id').val() +'"></td>\
            <td>'+ idn.find('.way-bill-no').text() +'<input type="hidden" name="way_bill_id[]" value="'+ $(this).val() +'"></td>\
            <td>'+ idn.find('.order-code').text() +'</td>\
            <td><input type="number" class="form-control doc-sub-sc-weight text-center" placeholder="Weight" name="weight[]"></td>\
            <td><input type="number" class="form-control doc-sub-sc-rate text-right" placeholder="Rate" name="rate[]" readonly></td>\
            <td><input type="text" class="form-control doc-sub-sc-total text-right" placeholder="Total Price" name="total_price[]" readonly></td>\
        </tr>';
    });

    if(cont){
        $("#courier-document-invoice-modal .modal-footer").removeClass("d-none");
    } else {
        $("#courier-document-invoice-modal .modal-footer").addClass("d-none");
    }

    cont += 
        '<tr>\
            <td></td>\
            <td></td>\
            <td></td>\
            <td>Total</td>\
            <td class="total_weight text-center">0</td>\
            <td class="total_rate text-right">0</td>\
            <td class="total_price text-right">0</td>\
        </tr>';
    
    $("#courier-document-way-bill-selection").modal("hide");    
    $("#courier-document-invoice-modal .order-data").removeClass('d-none').find('tbody').html(cont);
});

$(document).on("keyup change", ".doc-sub-sc-weight", function(){
    //get_rate();
    var val = $(this).val();
    var courier_id = $("#doc_sub_courier_id option:selected").val();
    //var country_id = $("#doc_sub_destination_id option:selected").val();
    var ts = $(this);
    var idn = $(this).parents("tr");
    var country_id = idn.find('.country_id').val();
    $.ajax({
        url: "{{ url('get-courier-rate') }}",
        method: "get",
        data: {
            courier_id: courier_id, 
            country_id: country_id, 
            weight: val
        },
        beforeSend: function(){
            
        },
        success: function(rsp){
            console.log(rsp);
            var rsp = rsp.charges;
            idn.find(".doc-sub-sc-total").val(rsp);
            var rate = rsp / val;
            idn.find(".doc-sub-sc-rate").val(rate.toFixed(2));
            
            var currency_id = $("#currency_id").val();
            $("#currency_id").val(rsp.currency ? rsp.currency.currency_id : 2);
            test_function();
        },
        error: function(err){
            console.log(err);
        }
    });
});

function test_function(){
    var total_weight = total_price = 0;
    $(".doc-sub-sc-weight").each(function(){
        var idn = $(this).parents("tr");
        total_weight    += idn.find(".doc-sub-sc-weight").val() ? parseFloat(idn.find(".doc-sub-sc-weight").val()) : 0;
        total_price     += idn.find(".doc-sub-sc-total").val() ? parseFloat(idn.find(".doc-sub-sc-total").val()) : 0;
    });

    var per_total_rate = total_price / total_weight;
    $(".total_weight").text(total_weight);
    $(".total_rate").text(per_total_rate.toFixed(2));
    $(".total_price").text(total_price.toFixed(2));
}

function get_rate(){
    var courier_id = $("#doc_sub_courier_id option:selected").val();
    var country_id = $("#doc_sub_destination_id option:selected").val();
    var weight = $(".doc-sub-sc-weight").val();
    console.log(courier_id);
    console.log(country_id);
    console.log(weight);
    $.ajax({
        url: "{{ url('get-courier-rate') }}",
        method: "get",
        data: {
            courier_id: courier_id, 
            country_id: country_id, 
            weight: weight
        },
        beforeSend: function(){
            
        },
        success: function(rsp){
            console.log(rsp);
            $(".doc-sub-sc-total").val(rsp);
            var rate = rsp / weight;
            $(".doc-sub-sc-rate").val(rate.toFixed(2));
        },
        error: function(err){
            console.log(err);
        }
    });
}

$(document).on("click", ".search-terms", function(){
    var spid = $("#spid").val();
    var rcid = $("#rcid").val();
    var ccid = $("#ccid").val();
    var wbno = $("#wbno").val();
    window.location = "{{ url('accounting/courier-bill') }}?spid="+spid+"&rcid="+rcid+"&ccid="+ccid+"&wbno="+wbno;
});

$(document).on("click", ".courier-document-to-hod", function(){
    var id = $(this).attr('rid');    
    var cont = 
    '<h3 class="mb-4">Are you sure to send for approval?</h3>\
    <div class="form-group mb-0">\
        <button type="button" class="btn btn-danger" data-dismiss="modal">No</button>\
        <button class="btn btn-success submit-btn">Yes</button>\
    </div>';
    $("#sacr-modal-view").modal('show');
    $("#sacr-modal-view").find("#id").val(id);
    $("#sacr-modal-view .modal-body").html(cont).addClass('text-center').removeClass('text-left');
});

$(document).on("click", ".courier-document-view", function(){
    var id = $(this).attr('rid');
    $.ajax({
        url: "{{ url('merch/courier-document-view') }}/"+id,
        method: "GET",
        beforeSend: function(){
            $("#courier_document_details_view").modal();
            $("#courier_document_details_view .modal-body").html(loaderContent);
        },
        success: function(rsp){
            console.log(rsp);
            var order_details = $.parseJSON(rsp.order_json_data);
            var total_qty = 0;
            var order_codes = 
                "<tr class='text-center bg-aliceblue'>\
                    <th class='py-1' width='150'>Order Code</th>\
                    <th class='py-1'>Style</th>\
                    <th class='py-1' width='100'>Order Qty</th>\
                </tr>";
            $(order_details).each(function(){
                //"[{"order_id":"11722","order_code":"24WISAN071","stl_no":"CSJ50 (WSCE-2358)","order_qty":"20"}]"
                order_codes += 
                '<tr>\
                    <td class="text-center">'+ this.order_code +'</td>\
                    <td>'+ this.stl_no +'</td>\
                    <td class="text-center">'+ this.order_qty +'</td>\
                </tr>';

                total_qty += parseFloat(this.order_qty);
            });

            order_codes += 
            '<tr>\
                <td></td>\
                <td class="text-right font-weight-bold">Total</td>\
                <td class="text-center font-weight-bold">'+ total_qty +'</td>\
            </tr>';

            var cont = 
            '<div class="form-group row">\
                <div class="col-lg-12">\
                    <table class="table table-bordered mb-0">\
                        <tr>\
                            <td class="font-weight-bold bg-aliceblue" width="150">Shipper</td>\
                            <td>'+ rsp.shipper +'</td>\
                        </tr>\
                        <tr>\
                            <td class="font-weight-bold bg-aliceblue" width="150">Buyer</td>\
                            <td>'+ rsp.buyer +'</td>\
                        </tr>\
                        <tr>\
                            <td class="font-weight-bold bg-aliceblue" width="150">Courier</td>\
                            <td>'+ rsp.courier +'</td>\
                        </tr>\
                        <tr>\
                            <td class="font-weight-bold bg-aliceblue" width="150">Destination</td>\
                            <td>'+ rsp.country +'</td>\
                        </tr>\
                        <tr>\
                            <td class="font-weight-bold bg-aliceblue" width="150">Way Bill Number</td>\
                            <td>'+ (rsp.way_bill_number ?? '-') +'</td>\
                        </tr>\
                        <tr>\
                            <td class="font-weight-bold bg-aliceblue">Buyer Address</td>\
                            <td>'+ rsp.address +'</td>\
                        </tr>\
                    </table>\
                </div>\
            </div>\
            <div class="form-group row mb-0">\
                <div class="col-lg-12"><table class="table table-bordered fs-14">'+order_codes+'</table></div>\
            </div>';
            
            $("#courier_document_details_view .modal-body").html(cont).addClass('text-left').removeClass('text-center');
        },
        error: function(err){
            console.log(err);
        }
    });
});

$.ajaxSetup({
    headers: {
        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
    }
});

$("form").on("submit", function(e){
    e.preventDefault();
    var ts = $(this);
    var myform = document.getElementById(ts.attr("id"));
    var formData = new FormData(myform);
    var btn_txt = ts.find(".submit-btn").text();
    $.ajax({
        url: ts.attr("action"),
        method: "post",
        data: formData,
        cache: false,
        processData: false,
        contentType: false,
        beforeSend: function(){
            //topNotification('warning', 'spin fa-spinner', 'Data Processing...');
            ts.find(".submit-btn").prop("disabled", true).html("<i class='fa fa-spin fa-spinner'></i>");
        },
        success: function (rsp) {
            console.log(rsp);
            if(rsp.error == false){
                $(".form-error").html("<div class='alert alert-success align-items-center'><i class='fa fa-check'></i> "+ rsp.msg +"</div>");
                ts.find(".submit-btn").prop("disabled", true).html("<i class='fa fa-check'></i>");
                setTimeout(function(){
                    if(rsp.back){
                        window.location = rsp.back;
                    }
                }, 2500);
            } else {
                //topNotification('danger', 'warning', rsp.msg);
                $(".form-error").html("<div class='alert alert-danger align-items-center'><i class='fa fa-warning'></i> "+ rsp.msg +"</div>");
                ts.find(".submit-btn").prop("disabled", false).html(btn_txt);
            }
        },
        error: function(err, sts, txt){
            console.log(err);
            var exception = err.responseJSON.exception;
            var page_not_found = err.status;
            var msg = page_not_found == 404 ? 'Not found' : err.responseJSON.message +"<br>File: "+err.responseJSON.file+"<br>Line no: "+err.responseJSON.line;
            var errCont = "";
            var rspTxt = $.parseJSON(err.responseText);
            rspTxt = rspTxt.errors;
            if(rspTxt){
                $.each(rspTxt, function (key, val) {
                    var key = Object.keys(val)[0];
                    errCont += val[key]+"<br>";
                });
            }
            msg = errCont ? errCont : msg;
            //topNotification('danger', 'warning', msg);
            $(".form-error").html("<div class='alert alert-danger align-items-center'><i class='fa fa-warning'></i> "+ msg +"</div>");
            ts.find(".submit-btn").prop("disabled", false).html(btn_txt);
        }
    });
});

//$(document).on("click", ".clone_item_clone", function(){
$(document).on("click", ".add-invoice", function(){    
    $("#courier-document-invoice-modal").modal('show');
    $(".selectpicker").selectpicker();
    $("#courier-document-invoice-modal form").trigger("reset");
    $('#courier-document-invoice-modal form select').trigger("change");
    $('#courier-document-invoice-modal form #invoice_file').next('label').text("");
    $("#courier-document-invoice-modal .order-data").addClass("d-none").find("tbody").html("");
});

function generateInvoiceNo(){
    const length = 10;
    const currentDate = new Date();
    const year = currentDate.getFullYear().toString().slice(-2);
    const month = (currentDate.getMonth() + 1).toString().padStart(2, '0');
    const date = currentDate.getDate().toString().padStart(2, '0');

    const characters = '0123456789';
    let result = year + month + date;

    for (let i = result.length; i < length; i++) {
        const randomIndex = Math.floor(Math.random() * characters.length);
        result += characters.charAt(randomIndex);
    }
    
    $("#invoice_number").val(result);
}

$(document).on("change", "#invoice_file", function(e){
    var filename = e.target.files[0].name;
    $(this).next('label').html(filename);
});

function get_way_bills(){
    var unit_id = $("#doc_sub_unit_id option:selected").val();
    //var buyer_id = $("#doc_sub_buyer_id option:selected").val();
    var courier_id = $("#doc_sub_courier_id option:selected").val();
    //var country_id = $("#doc_sub_destination_id option:selected").val();

    //if(unit_id && buyer_id && courier_id && country_id){
    if(unit_id && courier_id){
        $.ajax({
            url: "{{ url('accounting/get-way-bills') }}",
            method: "get",
            data: {
                unit_id: unit_id, 
                //buyer_id: buyer_id, 
                courier_id: courier_id, 
                //country_id: country_id
            },
            beforeSend: function(){
                $("#courier-document-way-bill-selection .check-all").prop("checked", false);
                $("#courier-document-way-bill-selection").modal("show");
                $("#courier-document-way-bill-selection .pre-loader").html(loaderContent);
                $("#courier-document-way-bill-selection .order-data").addClass("d-none");

                $("#courier-document-invoice-modal .order-data").addClass("d-none").find("tbody").html("");
                $("#courier-document-invoice-modal .modal-footer").addClass("d-none");
            },
            success: function(rsp){
                console.log(rsp);
                if(rsp.length > 0){
                    var cont = "";
                    $(rsp).each(function(){
                        cont += 
                        '<tr>\
                            <td class="single-qty text-center">\
                                <input type="checkbox" class="check-single way-bill-data" value="'+this.id+'">\
                                <input type="hidden" class="country_id" value="'+this.cnt_id+'">\
                            </td>\
                            <td class="buyer">'+ this.buyer +'</td>\
                            <td class="country">'+ this.country +'</td>\
                            <td class="way-bill-no">'+ this.wbn +'</td>\
                            <td class="text-center order-code">'+ this.oc +'</td>\
                        </tr>';
                    });
                    $("#courier-document-way-bill-selection .order-data").removeClass("d-none").find("tbody").html(cont);                
                }
                
                $("#courier-document-way-bill-selection .pre-loader").html("");
            },
            error: function(err){
                console.log(err);
            }
        });    
    } else {
        alert('Please select Both Shipper and Courier');
    }
}

// $(document).on("change", "#doc_sub_courier_id", function(){
//     var id = $("option:selected", this).val();
//     $.ajax({
//         url: "{{ url('get-courier-countries') }}/"+id,
//         method: "get",
//         beforeSend: function(){

//         },
//         success: function(rsp){
//             console.log(rsp);
//             var cont = "<option value=''>Select</option>";
//             $(rsp).each(function(){
//                 cont += "<option value='"+ this.cnt_id +"'>"+ this.cnt_name +"</option>";
//             });
            
//             $("#doc_sub_destination_id").html(cont);            
//         },
//         error: function(err){
//             console.log(err);
//         }
//     });
// });

$(document).on("click", ".check-single", function(){
  var check_lng = $(".check-single:checked").length;
  var total_lng = $(".check-single").length;
  if(check_lng == total_lng){
    $(".check-all").prop("checked", true);
  } else {
    $(".check-all").prop("checked", false);
  }
});

$(document).on("click", ".check-all", function(){
  if($(this).is(":checked")){
    $(".check-single").prop("checked", true);
  } else {
    $(".check-single").prop("checked", false);
  }
});

function afterModalTransition(e) {
  e.setAttribute("style", "display: none !important;");
}

$('#courier_document_details_view').on('hide.bs.modal', function (e) {
	setTimeout( () => afterModalTransition(this), 200);
});
</script>
@endpush
