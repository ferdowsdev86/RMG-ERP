@extends('merch.layout')
@section('title', 'Sample Courier')
@section('main-content')
@push('css')
<style>
@media print {
    .no-print{
        display: none;
    }

    body{
        margin: 5px !important;
        width: 100% !important;
    }
}
</style>
@endpush
<div class="main-content no-print">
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
                <h3 class="card-title mb-0"><i class="fa fa-edit"></i> {{ $title }} | <code>{{ $info ? $info->invoice_number : '' }}</code></h3>
                <div class="card-tools">
                    <!-- <a href="{{ url('merch/sample-courier/new-order') }}" class="btn btn-success border-0">
                        <i class="fa fa-plus-circle"></i> Create New Order
                    </a> -->
                    <a href="{{ url('merch/sample') }}" class="btn btn-primary border-0">
                        <i class="fa fa-list"></i> View Invoice List
                    </a>
                    @if($info)
                    <a href="{{ url('merch/sample/create') }}" class="btn btn-success border-0">
                        <i class="fa fa-plus-circle"></i> Create New Invoice
                    </a>
                    @endif
                </div>
            </div>
            <div class="card-body py-4">
                <form method="post" id="<?=uniqid();?>" action="{{ url('merch/sample/store') }}" enctype="multipart/form-data">
                    <input type="hidden" name="id" value="{{ $info->id ?? '' }}">
                    <div class="form-group row mb-4">
                        <div class="col-lg-2">
                            <select class="form-control" name="shipper_id" required id="shipper_id">
                                <option value="">Select</option>
                                @foreach($units as $unit)
                                <option value="{{ $unit['hr_unit_id'] }}" @if($info && $info->shipper_id == $unit['hr_unit_id']) selected @endif>{{ $unit['hr_unit_short_name'] }}</option>
                                @endforeach
                            </select>
                            <label class="custom-input-label">Shipper <span class="text-danger">*</span></label>
                        </div>
                        <div class="col-lg-2">
                            <select class="form-control" name="receiver_id" required id="receiver_id">
                                <option value="">Select</option>
                                @foreach($buyers as $buyer)
                                <option value="{{ $buyer->b_id }}" @if($info && $info->receiver_id == $buyer->b_id) selected @endif>{{ $buyer->b_name }}</option>
                                @endforeach
                            </select>
                            <label class="custom-input-label">Buyer <span class="text-danger">*</span></label>
                        </div>
                        <div class="col-lg-2 pr-0">
                            <input type="text" class="form-control" placeholder="Way Bill Number" name="way_bill_number" value="{{ $info->way_bill_number ?? '' }}" required>
                            <label class="custom-input-label">Way Bill Number <span class="text-danger">*</span></label>
                        </div> 
                        <div class="col-lg-2">
                            <select class="form-control" name="courier_company_id" id="courier_id" required>
                                <option value="">Select</option>
                                @foreach($couriers as $courier)
                                <option value="{{ $courier->id }}" @if($info && $info->courier_company_id == $courier->id) selected @endif>
                                    {{ $courier->courier_code }}
                                </option>
                                @endforeach
                            </select>
                            <label class="custom-input-label">Courier Company <span class="text-danger">*</span></label>
                        </div>
                        <div class="col-lg-2">
                            <select class="form-control" name="destination_id" id="destination_id" required>
                                <option value="">Select</option>
                            </select>
                            <label class="custom-input-label">Destination <span class="text-danger">*</span></label>
                        </div>
                        <div class="col-lg-2">
                            <input type="date" class="form-control" placeholder="Courier Date" name="courier_date" value="{{ $info ? $info->courier_date : '' }}" required>
                            <label class="custom-input-label">Courier Date <span class="text-danger">*</span></label>
                        </div>
                        <!-- <div class="col-lg-3">
                            <select class="form-control w-100" name="buyer_address_id" id="buyer_address">
                                <option value="">Select</option>
                            </select>
                            <label class="custom-input-label">Buyer Address</label>
                        </div> -->
                    </div>
                    <div class="form-group row mb-4">
                        <div class="col-lg-2">
                            <input type="text" name="fob_basis_sending_account" id="fob_basis_sending_account" placeholder="Fob Basis Sending Account" class="form-control" value="{{ $info ? $info->fob_basis_sending_account : '' }}">
                            <label class="custom-input-label" for="fob_basis_sending_account">Fob Basis Sending Account</label>
                        </div>
                        <div class="col-lg-2">
                            <input type="text" name="port_of_loading" id="port_of_loading" placeholder="Port of Loading" class="form-control" value="{{ $info ? $info->port_of_loading : '' }}">
                            <label class="custom-input-label" for="port_of_loading">Port of Loading</label>
                        </div>
                        <div class="col-lg-2 pr-0">
                            <input type="text" name="ship_mode" id="ship_mode" placeholder="Ship Mode" class="form-control" value="{{ $info ? $info->ship_mode : '' }}">
                            <label class="custom-input-label" for="ship_mode">Ship Mode</label>
                        </div>
                        <div class="col-lg-2">
                            <input type="text" name="gross_weight" id="gross_weight" placeholder="Gross Weight" class="form-control" value="{{ $info ? $info->gross_weight : '' }}">
                            <label class="custom-input-label" for="gross_weight">Gross Weight</label>
                        </div>
                        <div class="col-lg-2">
                            <input type="text" name="net_weight" id="net_weight" placeholder="Net Weight" class="form-control" value="{{ $info ? $info->net_weight : '' }}">
                            <label class="custom-input-label" for="net_weight">Net Weight</label>
                        </div>
                        <div class="col-lg-2">
                            <input type="text" name="total_carton" id="total_carton" placeholder="Total Carton" class="form-control" value="{{ $info ? $info->total_carton : '' }}">
                            <label class="custom-input-label" for="total_carton">Total Carton</label>
                        </div>
                    </div>
                    <div class="form-group row mb-4">
                        <div class="col-lg-4">
                            <input type="text" name="invoice_title" id="invoice_title" placeholder="Invoice Title" class="form-control" value="{{ $info ? $info->invoice_title : '' }}">
                            <label class="custom-input-label" for="invoice_title">Invoice Title</label>
                        </div>
                        <div class="col-lg-4">
                            <div class="custom-file w-100">
                                <input type="file" name="attachment" id="attachment">
                                <label class="custom-file-label" for="attachment">Choose File</label>
                            </div>
                        </div>
                    </div>
                    <div class="form-group row mb-4">
                        <div class="col-lg-4">
                            <textarea name="notify_parties" id="notify_parties" class="form-control" placeholder="Notify Parties">{{ $info ? $info->notify_parties : '' }}</textarea>
                            <label class="custom-input-label" for="notify_parties">Notify Parties</label>
                        </div>
                        <div class="col-lg-4">
                            <textarea name="consignee_address" id="consignee_address" placeholder="Consignee Address" class="form-control">{{ $info ? $info->consignee_address : '' }}</textarea>
                            <label class="custom-input-label" for="consignee_address">Consignee Address</label>
                        </div>
                        <div class="col-lg-4">
                            <textarea name="remarks" id="remarks" placeholder="Remarks" class="form-control">{{ $info ? $info->remarks : '' }}</textarea>
                            <label class="custom-input-label" for="remarks">Remarks</label>
                        </div>
                    </div>

                    <div class="form-group row mb-4">
                        <div class="col-lg-3 d-flex align-items-center">
                            <input type="checkbox" name="payment_receive_from_buyer" id="payment_receive_from_buyer" class="mr-2" {{ $info && $info->payment_receive_from_buyer ? 'checked' : '' }}>
                            <label class="mb-0" for="payment_receive_from_buyer">Payment Receive from Buyer</label>
                        </div>
                        <div class="col-lg-3 payment_receive_from_buyer_toggle d-none">
                            <select class="form-control w-100 req-tgl" name="payment_receive_channel_from_buyer" id="payment_receive_channel_from_buyer">
                                <option value="">Select</option>
                                <option value="1">Debit Note</option>
                                <option value="2">Infor Nexus </option>
                            </select>
                            <label class="custom-input-label">Payment Receive Channel from Buyer <span class="text-danger req-tgl d-none">*</span></label>
                        </div>
                        <div class="col-lg-3 receive_channel_invoice d-none">
                            <input class="form-control" name="invoice_number" placeholder="Invoice Number">
                            <label class="custom-input-label">Invoice Number</label>
                        </div>
                    </div>

                    <div class="form-group row mb-4 payment_receive_from_buyer_toggle d-none">
                        <div class="col-lg-3">
                            <select class="form-control" name="buyer_bank_id" id="buyer_bank_id">
                                <option value="">Select</option>
                                @foreach($banks as $bank)
                                <option value="{{ $bank['id'] }}" @if($info && $info->buyer_bank_id == $bank['id']) selected @endif>[{{ $bank['short_code'] }}] {{ $bank['bank_name'] }}</option>
                                @endforeach
                            </select>
                            <label class="custom-input-label">Buyer Bank</label>
                        </div>

                        <div class="col-lg-3">
                            <select class="form-control" name="buyer_bank_branch_id" id="buyer_bank_branch_id">
                                <option value="">Select</option>
                                @foreach($branches as $branch)
                                <option value="{{ $branch['id'] }}" @if($info && $info->buyer_bank_branch_id == $branch['id']) selected @endif>[{{ $branch['branch_code'] }}] {{ $branch['branch_name'] }}</option>
                                @endforeach
                            </select>
                            <label class="custom-input-label">Buyer Bank Branch</label>
                        </div>

                        <div class="col-lg-3">
                            <select class="form-control req-tgl" name="payment_receive_bank_id" id="payment_receive_bank_id">
                                <option value="">Select</option>
                                @foreach($banks as $pr_bank)
                                <option value="{{ $pr_bank['id'] }}" @if($info && $info->payment_receive_bank_id == $pr_bank['id'] || $pr_bank['id'] == 21) selected @endif>[{{ $pr_bank['short_code'] }}] {{ $pr_bank['bank_name'] }}</option>
                                @endforeach
                            </select>
                            <label class="custom-input-label">Payment Receive Bank <span class="text-danger req-tgl d-none">*</span></label>
                        </div>

                        <div class="col-lg-3">
                            <select class="form-control req-tgl" name="payment_receive_bank_branch_id" id="payment_receive_bank_branch_id">
                                <option value="">Select</option>
                                @foreach($branches as $pr_branch)
                                <option value="{{ $pr_branch['id'] }}" @if($info && $info->payment_receive_bank_branch_id == $pr_branch['id'] || $pr_branch['id'] == 192) selected @endif>[{{ $pr_branch['branch_code'] }}] {{ $pr_branch['branch_name'] }}</option>
                                @endforeach
                            </select>
                            <label class="custom-input-label">Payment Receive Bank Branch <span class="text-danger req-tgl d-none">*</span></label>
                        </div>
                    </div>           
                    @if (!empty($carts) && count($carts) > 0)
                    <div class="row">
                        <div class="col-lg-12">
                            <h4>Carts Entries</h4>
                            <table class="table table-bordered">
                                <thead>
                                    <tr class="text-center bg-primary">
                                        <td>Serial</td>
                                        <td>Courier Invoice</td>
                                        <td>Carts Invoice</td>
                                        <td>Order Code</td>
                                        <td>PO No</td>
                                        <td>Style</td>
                                        <td>Order Qty</td>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($carts as $key => $cart)
                                    <tr>
                                        <td>{{ $key + 1 }}</td>
                                        <td>{{ $info->invoice_number }}</td>
                                        <td>{{ $cart['invoice_no'] }}</td>
                                        <td>{{ $cart['orders'] }}</td>
                                        <td>{{ $cart['po_nos'] }}</td>
                                        <td>{{ $cart['styles'] }}</td>
                                        <td class="text-center">{{ $cart['order_qty'] }}</td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                    @endif
                    @if (isset($cartsable_count) && $cartsable_count > 0)
                    <div class="form-group row">
                        <div class="col-lg-12 pre-loader"></div>
                        <div class="col-lg-12 order-data {{ $info && $info->order_json_data ? '' : 'd-none' }}" id="main-order-data">
                            @if($info)<h4>PO List of <code>{{ $info->invoice_number }}</code></h4>@endif
                            <table class="table table-bordered">
                                <thead>
                                    <tr class="text-center bg-secondary">                                        
                                        <td style="width: 100px;">
                                            <input 
                                                style="font-size: 22px"
                                                type="checkbox" 
                                                id="check_all" 
                                                value="1"> Check All
                                        </td>
                                        <td>Order Code</td>
                                        <td>PO No</td>
                                        <td>Style</td>
                                        <td>Qty</td>
                                    </tr>
                                </thead>
                                <tbody>
                                @php $total_qty = 0; @endphp
                                @if($info && $info->order_json_data)
                                    @foreach(json_decode($info->order_json_data) as $ojd)
                                    @php $total_qty += $ojd->order_qty; @endphp
                                    <tr>
                                        @if(isset($ojd->checked))
                                        <td class="text-center" style="width: 100px;">
                                                <input 
                                                    style="font-size: 22px"
                                                    class="_carts-entryable"
                                                    type="checkbox" 
                                                    name="checked[]" 
                                                    id="checked_{{ $ojd->order_code }}" 
                                                    value="{{ json_encode($ojd) }}"
                                                    @if($ojd->checked) checked @endif
                                                >
                                        </td>
                                        @else
                                        <td></td>
                                        @endif
                                        <td class="text-center">{{ $ojd->order_code }}</td>
                                        <td>{{ $ojd->po_no }}</td>
                                        <td>{{ $ojd->stl_no }}</td>
                                        <td class="text-center">{{ $ojd->order_qty }}</td>
                                    </tr>
                                    @endforeach
                                @endif
                                </tbody>
                                <tfoot>
                                    <tr>
                                        @if (isset($cartsable_count) && $cartsable_count > 0)
                                        <td></td>
                                        @endif
                                        <td></td>
                                        <td></td>
                                        <td class="text-right">Total</td>
                                        <td class="main-total-qty text-center">{{ $total_qty }}</td>
                                    </tr>
                                </tfoot>
                            </table>
                        </div>
                    </div>
                    @else
                    <div class="form-group row">
                        <div class="col-lg-12 pre-loader"></div>
                        <div class="col-lg-12 order-data d-none" id="main-order-data">
                            <table class="table table-bordered">
                                <thead>
                                    <tr class="text-center bg-secondary">
                                        <td>Order Code</td>
                                        <td>PO No</td>
                                        <td>Style</td>
                                        <td>Qty</td>
                                    </tr>
                                </thead>
                                <tbody></tbody>
                                <tfoot>
                                    <tr>
                                        <td></td>
                                        <td></td>
                                        <td class="text-right">Total</td>
                                        <td class="main-total-qty text-center"></td>
                                    </tr>
                                </tfoot>
                            </table>
                        </div>
                    </div>
                    @endif
                    <div class="form-group row">
                        <div class="col-lg-12">
                            <div class="form-error"></div>                            
                            <a href="javascript:" class="btn btn-success btn-sm add-order py-0">
                                <i class="fa fa-plus-circle"></i> Add Order
                            </a>
                            <!-- <a href="javascript:" class="btn btn-primary btn-sm py-0" onclick="getBuyerOrders(1)">
                                <i class="fa fa-plus-circle"></i> Add Existing Orders
                            </a> -->
                            @if($info)
                            <button class="btn btn-primary submit-btn float-right">Update</button>
                            @else
                            <button class="btn btn-primary submit-btn float-right d-none">Save</button>
                            @endif
                            <button id="carts-entry-btn" class="btn btn-success submit-btn float-right mr-5" style="display: none;">Carts Entry</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<div class="modal right fade" id="data_preview_data" data-keyboard="false" data-backdrop="static" tabindex="-1" role="dialog" aria-labelledby="right_modal_navbar">
  <div class="modal-dialog modal-lg right-modal-width" role="document">
      <div class="modal-content">
        <div class="modal-header fixed-head no-print">
            <a class="view prev_btn" data-toggle="tooltip" data-dismiss="modal" data-placement="top" title="" data-original-title="Back">
                <i class="las la-chevron-left"></i>
            </a>
            <h5 class="modal-title right-modal-title text-center"> Courier Document Preview </h5>
        </div>
        <div class="modal-body p-4" id="DivIdToPrint2">
            
        </div>
        <div class="modal-footer no-print">
            <button type="button" class="btn btn-danger" data-dismiss="modal">Close</button>
            <button type="button" onclick="print();" class="btn btn-primary">Print</button>
        </div>
      </div>
  </div>
</div>

<div class="modal right fade" id="order-code-preview" data-keyboard="false" data-backdrop="static" tabindex="-1" role="dialog" aria-labelledby="right_modal_navbar">
  <div class="modal-dialog modal-lg right-modal-width" role="document">
      <div class="modal-content">
        <div class="modal-header fixed-head no-print">
            <a class="view prev_btn" data-toggle="tooltip" data-dismiss="modal" data-placement="top" title="" data-original-title="Back">
                <i class="las la-chevron-left"></i>
            </a>
            <h5 class="modal-title right-modal-title text-center"> Order Numbers</h5>
        </div>
        <div class="modal-body p-4" style="height: 400px; overflow-y: scroll;">
            <table class="table table-bordered">
                <thead>
                    <tr class="text-center bg-secondary">
                        <td><input type="checkbox" class="check-all"></td>
                        <td>Order Code</td>
                        <td>PO No</td>
                        <td>Style</td>
                        <td>Qty</td>
                    </tr>
                </thead>
                <tbody id="order-data"></tbody>
                <tfoot>
                    <tr>
                        <td></td>
                        <td></td>
                        <td></td>
                        <td class="text-right">Total</td>
                        <td class="total-qty text-center">0</td>
                    </tr>
                </tfoot>
            </table>
        </div>
        <div class="modal-footer no-print">
            <button type="button" class="btn btn-danger" data-dismiss="modal">Close</button>
            <button type="button" class="btn btn-primary order-code-selection">Select</button>
        </div>
      </div>
  </div>
</div>
@endsection
@push('js')
<script>
$("button[type=reset]").click(function(){
    //$(this).parents('form').trigger('reset');
});
$("#check_all").click(function () {
    const isChecked = $(this).is(":checked");

    $("._carts-entryable").prop("checked", isChecked);

    toggleCartButton();
});
$("._carts-entryable").click(function () {
    // const checkedCount = $("._carts-entryable:checked").length;
    // console.log("Total checked checkboxes:", checkedCount);
    // if (checkedCount > 0) {
    //     $("#carts-entry-btn").removeAttr("style")
    // } else {
    //     $("#carts-entry-btn").css("display", "none")
    // }
    if (!$(this).is(":checked")) {
        $("#check_all").prop("checked", false);
    } else {
        // If all checkboxes are checked, check "Check All"
        const total = $("._carts-entryable").length;
        const checkedCount = $("._carts-entryable:checked").length;
        if (checkedCount === total) {
            $("#check_all").prop("checked", true);
        }
    }

    toggleCartButton();
});

function toggleCartButton() {
    const checkedCount = $("._carts-entryable:checked").length;
    if (checkedCount > 0) {
        $("#carts-entry-btn").removeAttr("style"); // Show
    } else {
        $("#carts-entry-btn").css("display", "none"); // Hide
    }
}

// function printDiv2(){
//     var divToPrint = $('#DivIdToPrint2').clone().html();
//     var newWin = window.open('', 'Print-Window');
//     newWin.document.open();
//     newWin.document.write('<html><body onload="window.print()">'+divToPrint+'</body></html>');
//     newWin.document.close();
//     setTimeout(function(){
//         newWin.close();
//     },10);
// }

$(document).on("click", ".preview", function(){
    var unit = $("#shipper_id option:selected").text();
    var buyer = $("#receiver_id option:selected").text();
    var buyer_address = $("#buyer_address option:selected").text();
    var way_bill_number = $("input[name=way_bill_number]").val();
    var courier = $("#courier_id option:selected").text();
    var destination = $("#destination_id option:selected").text();
    var total_qty = 0;
    var clone_data = 
        "<tr class='text-center bg-secondary'>\
            <td>&nbsp;</td>\
            <td>Order Code</td>\
            <td>Style</td>\
            <td>Order Qty</td>\
        </tr>"; //$(".order-data").html();

    $(".check-single:checked").each(function(){
        var idn = $(this).parents("tr");
        clone_data += 
        '<tr>\
            <td class="text-center">'+ idn.find(".order_code").text() +'</td>\
            <td>'+ idn.find(".stl_no").text() +'</td>\
            <td class="text-center">'+ idn.find(".order_qty").text() +'</td>\
        </tr>';

        total_qty += parseFloat(idn.find(".order_qty").text());
    });

    clone_data += 
        '<tr>\
            <td></td>\
            <td class="text-right">Total</td>\
            <td class="text-center">'+ total_qty +'</td>\
        </tr>';

    var cont = 
    "<div class='row'>\
        <label class='col-lg-2 col-2 font-weight-bold'>Shipper</label>\
        <div class='col-lg-4 col-4'>"+unit+"</div>\
        <label class='col-lg-2 col-2 font-weight-bold'>Buyer</label>\
        <div class='col-lg-4 col-4'>"+buyer+"</div>\
    </div>\
    <div class='row'>\
        <label class='col-lg-2 col-2 font-weight-bold'>Buyer Address</label>\
        <div class='col-lg-4 col-4'>"+buyer_address+"</div>\
        <label class='col-lg-2 col-2 font-weight-bold'>Way Bill Number</label>\
        <div class='col-lg-4 col-4'>"+way_bill_number+"</div>\
    </div>\
    <div class='row'>\
        <label class='col-lg-2 col-2 font-weight-bold'>Courier</label>\
        <div class='col-lg-4 col-4'>"+courier+"</div>\
        <label class='col-lg-2 col-2 font-weight-bold'>Destination</label>\
        <div class='col-lg-4 col-4'>"+destination+"</div>\
    </div>\
    <div class='row'>\
        <div class='col-lg-12'><table class='table table-bordered'>"+clone_data+"</table></div>\
    </div>";    

    $("#data_preview_data").modal("show");
    $("#data_preview_data .modal-body").html(cont);

    $(".modal-bdoy table tr td:first-child").remove();
});

function sc_calc(){
    var sc_wt = $(".sc-weight").val();
    var sc_rt = $(".sc-rate").val();
    if(sc_wt && sc_rt){
        $(".sc-total").val(sc_wt * sc_rt);    
    }
}

$.ajaxSetup({
    headers: {
        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
    }
});
var info = "{{ $info->receiver_id ?? '' }}";
var order_id = "{{ $info->order_details ?? '' }}";
var courier_id = "{{ $info ? $info->courier_company_id : '' }}";
var destination_id = "{{ $info->destination_id ?? '' }}";

$(function(){
    if("{{ $info }}"){    
        setTimeout(function(){        
            $("#receiver_id").change();
            $("#courier_id").change();
        }, 1000);    
    }
});

$(document).on("change", "#order_code", function(){
    var buyer_id = $("#receiver_id option:selected").val();
    var idn = $("option:selected", this);
    var code = idn.attr('code');
    var stl_no = idn.attr('stl_no');
    var order_qty = idn.attr('order_qty');
    //$(".stl_no").val(stl_no);
    //$(".sc-order-qty").val(order_qty);

    var order_code_not_found = true;
    $(".order_code_check").each(function(){
        var ts_txt = $(this).text();
        var ts_buyer_id = $(this).parents("tr").find(".buyer_id").text();
        if(idn.text() == ts_txt || ts_buyer_id != buyer_id){
            order_code_not_found = false;
        }
    });

    if(idn.val() && order_code_not_found){
        var cont = '<tr>\
            <td class="order_code_check">'+ idn.text() +'</td>\
            <td>'+ stl_no +'</td>\
            <td class="single-qty text-center"><input type="number" class="text-center" value="'+ order_qty +'" name="order_qty[]"></td>\
            <td class="text-center"><a href="javascript:" class="btn btn-sm btn-danger remove-parent-tr"><i class="fa fa-times-circle"></i></a><input type="hidden" value="'+ idn.val() +'" name="order_id[]"><span class="buyer_id d-none">'+buyer_id+'</span></td>\
        </tr>';
        $(".order-data").removeClass("d-none").find("tbody").append(cont);
        total_qty_calc();
    }
});

$(document).on("click", ".remove-parent-tr", function(){
    $(this).parents("tr").remove(); 
    total_qty_calc();
});

function total_qty_calc(){
    var total_qty = 0;
    $('input.single-qty').each(function(){
        total_qty += $(this).val() ? parseFloat($(this).val()) : 0;
    });

    $('.total-qty').text(total_qty);
}

$(document).on("change", "#courier_id", function(){
    var id = $("option:selected", this).val();
    $.ajax({
        url: "{{ url('merch/get-courier-countries') }}/"+id,
        method: "get",
        beforeSend: function(){
            $("#destination_id").html('<option value="">Select</option>');
        },
        success: function(rsp){
            console.log(rsp);
            var cont = "<option value=''>Select</option>";
            $(rsp).each(function(){
                var selected = "";
                if(this.cnt_id == destination_id){
                    selected = "selected";
                }
                cont += "<option value='"+ this.cnt_id +"' "+selected+">"+ this.cnt_name +"</option>";
            });

            $("#destination_id").html(cont);
        },
        error: function(err){
            console.log(err);
        }
    });
});

$(document).on("click", ".add-order", function(){
    var buyer_id = $("#receiver_id option:selected").val();
    if(buyer_id == ''){
        return alert('Please select Buyer');
    }
    
    $("#order-code-preview").modal("show");
});

$(document).on("click", ".order-code-selection", function(){
    var cont = '';
    var total_qty = 0;
    var pono = "";
    let carts_count = "<?= $info && $cartsable_count ? $cartsable_count : '';?>";
    $('.single-order-code:checked').each(function(){
        var idn = $(this).parents('tr');
        console.log(idn);
        var order_code = idn.find('.order_code').text();
        var stl_no = idn.find('.stl_no').text();
        var order_qty = idn.find('.new-order-qty').val();
        console.log(order_qty);
        var po_no = idn.find('.po-nos').text();
        var po_id = idn.find('.po_id').val();
        pono += po_no;
        cont += 
            '<tr>\
                <td class="'+ (parseFloat(carts_count) > 0 ? '' : 'd-none') +'"></td>\
                <td class="text-center">'+ order_code +'</td>\
                <td>'+ po_no +'</td>\
                <td>'+ stl_no +'</td>\
                <td class="text-center">\
                    <input type="number" class="text-center" name="order_qty[]" value="'+ parseFloat(order_qty) +'">\
                    <input type="hidden" name="stl_no[]" value="'+ stl_no +'">\
                    <input type="hidden" name="order_id[]" value="'+ $(this).val() +'">\
                    <input type="hidden" name="order_code[]" value="'+ order_code +'">\
                    <input type="hidden" name="po_id[]" value="'+ po_id +'">\
                    <input type="hidden" name="po_no[]" value="'+ po_no +'">\
                </td>\
            </tr>';

        total_qty += parseFloat(order_qty);
    });

    if(cont){
        $(".order-data").removeClass('d-none').find('tbody').append(cont);
        $("button.submit-btn").removeClass("d-none");
        if(pono){
            $(".po-no-2").removeClass('d-none');
        } else {
            $(".po-no-2").addClass('d-none');
        }        
    } else {
        $("button.submit-btn").addClass("d-none");
    }
    
    $("#order-code-preview").modal("hide");
    $(".main-total-qty").html(total_qty);
    $(".check-all, .single-order-code").prop("checked", false);
});

function getBuyerOrders(val){
    var buyer_id = $("#receiver_id :selected").val();
    if(buyer_id == ''){
        return alert('Please select Buyer');
    }

    var id = $("#receiver_id :selected").val();
    $.ajax({
        url: "{{ url('merch/get-buyer-orders') }}/"+id+"/"+val,
        method: "get",
        beforeSend: function(){
            $("#order-data").html("");
            $("#main-order-data").addClass("d-none").find("tbody").html("");
            $(".po-no-0, .po-no-2").removeClass("d-none");
        },
        success: function(rsp){
            console.log(rsp);
            var cont = "";
            $(rsp.orders).each(function(){
                var ts = this;
                var orderQty = 0;
                console.log('PO Qt: '+parseFloat(this.po_qty)+', Order Qty: '+parseFloat(this.order_qty));
                if(parseFloat(this.po_qty) > 0){
                    orderQty = parseFloat(this.po_qty) - parseFloat(this.po_sample_courier_qty);
                } else if(parseFloat(this.order_qty) > 0){
                    orderQty = parseFloat(this.order_qty) - parseFloat(this.moe_sample_courier_qty);
                }

                $(this.pos).each(function(){
                    cont += 
                    '<tr>\
                        <td class="single-qty text-center">\
                            <input type="checkbox" class="check-single single-order-code" value="'+ts.order_id+'">\
                            <input type="hidden" class="order_id" name="order_id[]">\
                            <input type="hidden" name="order_code[]" value="'+ ts.order_code +'">\
                            <input type="hidden" name="stl_no[]" value="'+ ts.stl_no +'">\
                            <input type="hidden" name="po_id[]" class="po_id" value="'+ this.po_id +'">\
                        </td>\
                        <td class="text-center order_code">'+ ts.order_code +'</td>\
                        <td class="text-center po-nos">'+ this.po_no +'</td>\
                        <td class="stl_no">'+ ts.stl_no +'</td>\
                        <td class="text-center order_qty">\
                            <input type="number" value="'+ orderQty +'" class="single-qty new-order-qty form-control text-center" name="order_qty[]">\
                        </td>\
                    </tr>';
                });
            });

            $("#order-data").html(cont);
            total_qty_calc();

            var cont = "<option value=''>Select</option>";
            $(rsp.address).each(function(){
                var selected = '';
                cont += "<option value='"+ this.id +"' "+selected+">"+ this.address + " ["+ this.country +"]</option>";
            });

            $("#buyer_address").html(cont);
            $("#order-code-preview").modal("show");
        },
        error: function(err){
            console.log(err);
        }
    });
}

$(document).on("change", "#payment_receive_channel_from_buyer", function(){
    var val = $(":selected", this).val();
    if(val == 2){
        $(".receive_channel_invoice").removeClass('d-none');
    }
});

$(document).on("change", "#receiver_id", function(){
    var id = $("option:selected", this).val();
    $.ajax({
        url: "{{ url('merch/get-buyer-orders') }}/"+id,
        method: "get",
        beforeSend: function(){
            $("#order-data").html("");
            if("{{ $info && $info->order_json_data }}"){

            } else {
                $("#main-order-data").addClass("d-none").find("tbody").html("");
            }
        },
        success: function(rsp){
            console.log(rsp);
            var cont = "";
            $(rsp.orders).each(function(){
                var orderQty = 0;
                console.log('PO Qt: '+parseFloat(this.po_qty)+', Order Qty: '+parseFloat(this.order_qty));
                if(parseFloat(this.po_qty) > 0){
                    orderQty = parseFloat(this.po_qty) - parseFloat(this.po_sample_courier_qty);
                } else if(parseFloat(this.order_qty) > 0){
                    orderQty = parseFloat(this.order_qty) - parseFloat(this.moe_sample_courier_qty);
                }

                cont += 
                '<tr>\
                    <td class="single-qty text-center">\
                        <input type="checkbox" class="check-single single-order-code" value="'+this.order_id+'">\
                        <input type="hidden" class="order_id" name="order_id[]">\
                        <input type="hidden" name="order_code[]" value="'+ this.order_code +'">\
                        <input type="hidden" name="stl_no[]" value="'+ this.stl_no +'">\
                        <input type="hidden" name="po_id[]" class="po_id" value="'+ (this.po_id ?? '') +'">\
                    </td>\
                    <td class="text-center order_code">'+ this.order_code +'</td>\
                    <td class="text-center po-nos">'+ (this.po_no ?? '') +'</td>\
                    <td class="stl_no">'+ this.stl_no +'</td>\
                    <td class="text-center order_qty">\
                        <input type="number" value="'+ orderQty +'" class="single-qty new-order-qty form-control text-center" name="order_qty[]">\
                    </td>\
                </tr>';
            });

            $("#order-data").html(cont);            
            total_qty_calc();

            var cont = "<option value=''>Select</option>";
            $(rsp.address).each(function(){
                var selected = '';
                cont += "<option value='"+ this.id +"' "+selected+">"+ this.address + " ["+ this.country +"]</option>";
            });

            $("#buyer_address").html(cont);
        },
        error: function(err){
            console.log(err);
        }
    });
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
        success: function (rsp, textStatus, jqXHR) {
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
            // Reload only if status code is 201
            if(jqXHR.status === 201){
                setTimeout(() => location.reload(), 100);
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

$(document).on("click", ".check-single", function(){
  var check_lng = $(".check-single:checked").length;
  var total_lng = $(".check-single").length;
  if(check_lng == total_lng){
    $(".check-all").prop("checked", true);
  } else {
    $(".check-all").prop("checked", false);
  }

  checked_value();
});

$(document).on("click", ".check-all", function(){
  if($(this).is(":checked")){
    $(".check-single").prop("checked", true);
  } else {
    $(".check-single").prop("checked", false);
  }

  checked_value();
});

function checked_value(){
    $(".check-single").each(function(){
        if($(this).is(":checked")){
            $(this).next("input").val($(this).val());
        } else {
            $(this).next("input").val("");
        }
    });
}

$(document).on("click", "#payment_receive_from_buyer", function(){
  if($(this).is(":checked")){
    $(".payment_receive_from_buyer_toggle").removeClass('d-none');
    $(".payment_receive_from_buyer_toggle").find('.select2').css('width', '100%');
    $("span.req-tgl").removeClass('d-none');
    $("select.req-tgl").prop("required", true);
  } else {
    $(".payment_receive_from_buyer_toggle").addClass('d-none');
    $("span.req-tgl").addClass('d-none');
    $("select.req-tgl").prop("required", false);
  }
});
</script>
@endpush
