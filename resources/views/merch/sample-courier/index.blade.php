@extends('merch.layout')
@section('title', 'Sample Courier Document')
@section('main-content')
@push('css')
<style>
.iq-top-navbar{
    z-index: 0 !important;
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
        {{-- <sample-courier-document :couriers="{{ json_encode($couriers) }}" :buyers="{{ json_encode($buyers) }}" :units="{{ json_encode($units) }}" :document_list="{{ json_encode($qry) }}"> --}}

        <div class="card">
            <div class="card-header radius-top-5 d-flex align-items-center justify-content-between">
                <h3 class="card-title mb-0"><i class="fa fa-list"></i> {{ $title }}</h3>
                <div class="card-tools">
                    <!-- <a href="{{ url('merch/sample-courier/new-order') }}" class="btn btn-success border-0">
                        <i class="fa fa-plus-circle"></i> Create New Order
                    </a> -->
                    <a href="{{ url('merch/sample/create') }}" class="btn btn-primary border-0">
                        <i class="fa fa-plus-circle"></i> Create New Invoice
                    </a>
                </div>
            </div>
            <div class="card-body py-4">
                <div class="form-group row mb-4">
                    <div class="col-lg-2">
                        <select class="form-control" name="spid" id="spid">
                            <option value="">Select</option>
                            @foreach($units as $unit)
                            <option value="{{ $unit['hr_unit_id'] }}" @if($spid == $unit['hr_unit_id']) selected @endif>{{ $unit['hr_unit_short_name'] }}</option>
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
                            <option value="{{ $courier->id }}" @if($ccid == $courier->id) selected @endif)>
                                {{ $courier->courier_code }}
                            </option>
                            @endforeach
                        </select>
                        <label class="custom-input-label">Courier Company</label>
                    </div>
                    <div class="col-lg-2">
                        <input type="text" class="form-control" placeholder="Way Bill Number" name="wbno" value="{{ $wbno }}" id="wbno">
                        <label class="custom-input-label">Way Bill Number</label>
                    </div>
                    <div class="col-lg-2">
                        <button class="btn btn-primary border-0 search-terms"><i class="fa fa-search"></i></button>
                        @if($reset)
                        <a href="{{ url('merch/sample') }}" class="btn btn-danger border-0">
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
                                    <th>Courier</th>
                                    <th width="150">Way Bill Number</th>
                                    <th width="150">Invoice No</th>
                                    <th>Created By</th>
                                    <th width="100">Status</th>
                                    <th width="150"></th>
                                </tr>
                            </thead>
                            <tbody>
                            @foreach($qry as $k => $ftc)
                                <tr>
                                    <td rowspan="{{!empty($carts[$ftc->id]) && count($carts[$ftc->id]) > 0 ? count($carts[$ftc->id]) + 1 : 1}}" class="text-center">{{ $k+1 }}</td>
                                    <td rowspan="{{!empty($carts[$ftc->id]) && count($carts[$ftc->id]) > 0 ? count($carts[$ftc->id]) + 1 : 1}}">{{ $ftc->shipper }}</td>
                                    <td rowspan="{{!empty($carts[$ftc->id]) && count($carts[$ftc->id]) > 0 ? count($carts[$ftc->id]) + 1 : 1}}">{{ $ftc->buyer }}</td>
                                    <td rowspan="{{!empty($carts[$ftc->id]) && count($carts[$ftc->id]) > 0 ? count($carts[$ftc->id]) + 1 : 1}}">{{ $ftc->country }}</td>
                                    <td rowspan="{{!empty($carts[$ftc->id]) && count($carts[$ftc->id]) > 0 ? count($carts[$ftc->id]) + 1 : 1}}">{{ $ftc->order_details }}</td>
                                    <td rowspan="{{!empty($carts[$ftc->id]) && count($carts[$ftc->id]) > 0 ? count($carts[$ftc->id]) + 1 : 1}}">{{ $ftc->courier }}</td>
                                    <td rowspan="{{!empty($carts[$ftc->id]) && count($carts[$ftc->id]) > 0 ? count($carts[$ftc->id]) + 1 : 1}}">{{ $ftc->way_bill_number }}</td>
                                    <td class="text-center">
                                        <a href="javascript:" rid="{{ $ftc->id }}" class="text-primary courier-document-view">{{ $ftc->invoice_number }}</a>
                                    </td>
                                    <td>{{ $ftc->created_by }} <br> ({{ $ftc->associate_id }})</td>
                                    <td rowspan="{{!empty($carts[$ftc->id]) && count($carts[$ftc->id]) > 0 ? count($carts[$ftc->id]) + 1 : 1}}" class="text-center">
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
                                        @if($ftc->status == 0)
                                        <a href="javascript:" class="btn btn-info btn-sm border-0 courier-document-to-hod" rid="{{ $ftc->id }}">
                                            <i class="fa fa-send"></i>
                                        </a>
                                        <a href="{{ url('merch/sample', $ftc->id) }}" class="btn btn-primary btn-sm border-0">
                                            <i class="fa fa-edit"></i>
                                        </a>
                                        @endif

                                        @if($ftc->attachment)
                                        <a href="{{ url($ftc->attachment) }}" target="_blank" class="btn btn-success btn-sm border-0">
                                            <i class="fa fa-file"></i>
                                        </a>
                                        @endif

                                        <!-- <a href="javascript:" rid="{{ $ftc->id }}" class="btn btn-success btn-sm border-0 courier-document-view">
                                            <i class="fa fa-eye"></i>
                                        </a> -->
                                        <a onclick="billReceiveHistory('{{ $ftc->id }}')" class="btn btn-sm btn-warning hidden-print" title="History"><i class="ace-icon fa fa-history bigger-120"></i></a>
                                    </td>
                                </tr>
                                @if (!empty($carts[$ftc->id]))
                                @foreach($carts[$ftc->id] as $c => $value)
                                <tr class="carts-{{ $ftc->invoice_number }}">
                                    <!-- <td colspan="6">&nbsp;</td> -->
                                    <td class="text-center">
                                        <a href="javascript:" rid="{{ $ftc->id }}" data-carts-inv-id="{{$value->id}}" class="text-success courier-document-view carts-inv-view">
                                            {{$value->invoice_no}}
                                        </a>
                                    </td>
                                    <td>{{$value->name}} ({{$value->associate_id}})</td>
                                    <td>
                                        <!-- <a href="javascript:" rid="{{ $ftc->id }}" data-carts-inv-id="{{$value->id}}" class="btn btn-success btn-sm border-0 courier-document-view carts-inv-view">
                                            <i class="fa fa-eye"></i>
                                        </a> -->
                                    </td>
                                    <!-- <td colspan="4">&nbsp;</td> -->
                                </tr>
                                @endforeach
                                @endif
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
  <div class="modal-dialog modal-xl" role="document">
    <div class="modal-content">
        <div class="modal-header py-2 bg-lightblue align-items-center">
            <h3 class="modal-title font-weight-bold" id="courier_document_details_viewLabel">
                <i class="fa fa-eye"></i> Courier Document - View
            </h3>
            <i class="fa fa-times-circle text-danger close fa-2x cursor-pointer opacity-1" data-dismiss="modal" aria-label="Close"></i>
            <!-- <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
            </button> -->
            <button id="printBtn">Print</button>
        </div>
      <div class="modal-body p-4" id="printableContent">
        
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

<div class="modal fade" id="modal-alert-view" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body text-center">
        <form method="post" id="<?=uniqid();?>" action="{{ url('merch/courier-document-to-hod') }}">
            <input type="hidden" name="id" id="id">
            <h4 class="mb-4">Are you sure to send to HOD for approval?</h4>
            <div class="form-group mb-0">
                <button type="button" class="btn btn-danger" data-dismiss="modal">No</button>
                <button class="btn btn-success submit-btn">Yes</button>
            </div>
        </form>
      </div>
    </div>
  </div>
</div>

<div class="modal fade" id="common-approval-history-modal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg right-modal-width" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title right-modal-title capitalize">
                    <i class="fa fa-history"></i> Courier Document History
                </h5>
                <a class="text-danger" data-toggle="tooltip" data-dismiss="modal" data-placement="top" title="" data-original-title="Back"><i class="fa fa-times-circle fa-3x"></i></a>
            </div>
            <div class="modal-body" style="padding-top: 0;">
                <div class="row common-approval-history-modal-content">
                    <div class="col-md-12 py-5">
                        <ul class="speciality-list m-0 p-0">
                            <li><i class="fa fa-spinner fa-spin text-primary fa-3x"></i></li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
@push('js')
<script>
$(document).on("click", ".search-terms", function(){
    var spid = $("#spid").val();
    var rcid = $("#rcid").val();
    var ccid = $("#ccid").val();
    var wbno = $("#wbno").val();
    window.location = "{{ url('merch/sample') }}?spid="+spid+"&rcid="+rcid+"&ccid="+ccid+"&wbno="+wbno;
});

$(document).on("click", ".courier-document-to-hod", function(){
    var id = $(this).attr('rid');
    $("#modal-alert-view").modal('show');
    $("#modal-alert-view").find("#id").val(id);
});

$(document).on("click", ".courier-document-view", function(){
    let id = $(this).attr('rid');
    let url = "{{ url('merch/courier-document-view') }}/"+id;
    if ($(this).hasClass("carts-inv-view")) {
        let carts_id = $(this).attr("data-carts-inv-id");
        url += "?carts_id=" + carts_id;
    }
    $.ajax({
        url: url,
        method: "GET",
        beforeSend: function(){
            $("#courier_document_details_view").modal();
            $("#courier_document_details_view .modal-body").html(loaderContent);
        },
        success: function(rsp){
            console.log(rsp);
            var order_details = $.parseJSON(rsp.order_json_data);
            var total_qty = total_price = 0;
            let rowspan = 0;
            if(order_details.length > 0){
                rowspan = order_details.length + 4;
            } else if(rsp.mr_prc_orders.length > 0){
                rowspan = rsp.mr_prc_orders.length + 4;
            }
            var order_codes = 
                "<tr class='text-center'>\
                    <th class='py-1' width='150'>Marks & Number</th>\
                    <th class='py-1' colspan='7'>Description of Goods</th>\
                    <th class='py-1' width='100' rowspan='3'>Qty</th>\
                    <th class='py-1' width='100' rowspan='3'>CIF Unit Price</th>\
                    <th class='py-1' width='100' rowspan='3'>Amount</th>\
                </tr>\
                <tr class='text-center'>\
                    <th class='py-1 text-center' width='150' rowspan='"+rowspan+"'>"+ rsp.receiver.b_name +"</th>\
                    <th class='py-1' colspan='6'>"+rsp.invoice_title+"</th>\
                </tr>\
                <tr class='text-center bg-aliceblue'>\
                    <th class='py-1' width='150'>PO No</th>\
                    <th class='py-1' width='150'>PC#</th>\
                    <th class='py-1' width='150'>Color</th>\
                    <th class='py-1' width='150'>Size</th>\
                    <th class='py-1' width='150'>Art</th>\
                    <th class='py-1' width='150'>Fiber Content</th>\
                    <th class='py-1' width='150'>Mill</th>\
                </tr>";
            if(rsp.mr_prc_orders.length > 0){
                $(rsp.mr_prc_orders).each(function(){
                    var qty_price = parseFloat(this.po_qty * this.selling_fob);
                    order_codes += 
                    '<tr>\
                        <td class="text-center">'+ this.po_no +'</td>\
                        <td class="text-center">'+ (rsp.receiver_id == 68 ? this.po_color.clr_name : '') +'</td>\
                        <td class="text-center">'+ (rsp.receiver_id == 68 ? this.po_color.clr_addt_name : this.po_color.clr_name) +'</td>\
                        <td class="text-center">'+ (this.meta ? this.meta.size : '') +'</td>\
                        <td class="text-center">'+ (this.meta ? this.meta.article : '') +'</td>\
                        <td class="text-center">'+ (this.meta ? this.meta.fiber_content : '') +'</td>\
                        <td class="text-center">'+ (this.meta ? this.meta.mill : '') +'</td>\
                        <td class="text-center">'+ this.po_qty +'</td>\
                        <td class="text-right">'+ parseFloat(this.selling_fob) +'</td>\
                        <td class="text-right">'+ qty_price.toFixed(2) +'</td>\
                    </tr>';

                    total_qty += parseFloat(this.po_qty);
                    total_price += qty_price;
                });
            } else {
                $(order_details).each(function(){
                    order_codes += 
                    '<tr>\
                        <td class="text-center">'+ (this.po_no ? this.po_no : '') +'</td>\
                        <td class="text-center"></td>\
                        <td class="text-center"></td>\
                        <td class="text-center"></td>\
                        <td class="text-center"></td>\
                        <td class="text-center"></td>\
                        <td class="text-center">'+ this.order_qty +'</td>\
                        <td class="text-right"></td>\
                        <td class="text-right"></td>\
                    </tr>';

                    total_qty += parseFloat(this.order_qty);
                    //total_price += parseFloat(this.order_qty);
                });    
            }

            order_codes += 
            '<tr>\
                <td class="fs-8" colspan="6">\
                    <div>GRS Weight: '+ rsp.gross_weight +' KG</div>\
                    <div>NET Weight: '+ rsp.net_weight +' KG</div>\
                    <div>Total Carton: '+ rsp.total_carton +'</div>\
                    <div class="mt-3"><br>Manufacturer Name & Address<hr class="w-75 mt-0 mb-1 ml-0"></div>\
                    <div>'+ rsp.shipper.hr_unit_name +'<pre>'+rsp.shipper.hr_unit_address+'</pre></div>\
                </td>\
                <td class="text-center"></td>\
                <td class="text-right"></td>\
                <td class="text-right"></td>\
            </tr>\
            <tr>\
                <td class="text-right font-weight-bold" colspan="7">Total</td>\
                <td class="text-center font-weight-bold">'+ total_qty +'</td>\
                <td class="text-right font-weight-bold"></td>\
                <td class="text-right font-weight-bold">'+ total_price.toFixed(2) +'</td>\
            </tr>';

            var buyer_bank = payment_receive_bank = "";
            if(rsp.buyer_bank){
                buyer_bank = rsp.buyer_bank.bank_name;
                if(rsp.buyer_branch){
                    buyer_bank += ', '+rsp.buyer_branch.branch_name;
                }
            }

            if(rsp.payment_receive_bank){
                payment_receive_bank = rsp.payment_receive_bank.bank_name;
                if(rsp.payment_receive_branch){
                    payment_receive_bank += ', '+rsp.payment_receive_branch.branch_name;
                }
            }

            var cont = 
            '<div class="form-group row">\
                <div class="col-lg-12"><h3 class="text-center font-weight-bold">Invoice</h3></div>\
            </div>\
            <div class="form-group row">\
                <div class="col-lg-12">\
                    <table class="table table-bordered mb-0">\
                        <tr>\
                            <td colspan="2"><strong>Shipper/Exporter</strong><pre class="mb-0">'+ rsp.shipper.hr_unit_name +'</pre><pre class="mb-0">'+rsp.shipper.hr_unit_address+'</pre></td>\
                            <td><strong>Invoice Number#</strong> '+ rsp.invoice_number +'</td>\
                            <td><strong>Date</strong>: '+ (rsp.courier_date ?? '') +'</td>\
                        </tr>\
                        <tr>\
                            <td colspan="2"><strong>For Account & Risk of : (Consignee)</strong><pre class="mb-0">'+ rsp.consignee_address +'</pre></td>\
                            <td colspan="2"><strong>'+ rsp.courier.short_name +' AWB</strong>: '+ rsp.way_bill_number +'</td>\
                        </tr>\
                        <tr>\
                            <td colspan="2"><strong>Notify Parties</strong><pre class="mb-0">'+ rsp.notify_parties+'</pre></td>\
                            <td colspan="2"><strong>Remarks</strong><br>'+ rsp.remarks +'</td>\
                        </tr>\
                        <tr>\
                            <td><strong>Port of Loading</strong><br>'+ rsp.port_of_loading +'</td>\
                            <td><strong>Final Destination</strong><br>'+ rsp.destination.cnt_name +'</td>\
                            <td colspan="2"><strong>Sample Are Sending on FOB Basis Through '+ rsp.receiver.b_name +' '+ rsp.courier.short_name +' Account</strong>: '+ rsp.fob_basis_sending_account +'</td>\
                        </tr>\
                        <tr>\
                            <td colspan="4"><strong>Carrier</strong>: '+ rsp.ship_mode +'</td>\
                        </tr>\
                    </table>\
                </div>\
            </div>\
            <div class="form-group row">\
                <div class="col-lg-12"><table class="table table-bordered fs-14 mb-0">'+order_codes+'</table><br>In Words: '+numberToWords(parseInt(total_price))+'</div>\
            </div>\
            <div class="form-group row mx-0 py-2">\
                <div class="col-lg-10 col-10"></div><div class="col-lg-2 col-2 text-center">For '+ rsp.shipper.hr_unit_name +' <hr class="mb-0 mt-5">Authorized Signature</div>\
            </div>';
            if(buyer_bank){
                cont += '<div class="form-group row mb-0">\
                    <div class="col-lg-12 text-center"><h4><strong>Important Note: Transfer the payment to the bank specified in our invoice.</strong></h4></div>\
                </div>';    
            }            
            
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

function afterModalTransition(e) {
  e.setAttribute("style", "display: none !important;");
}

$('#courier_document_details_view').on('hide.bs.modal', function (e) {
	setTimeout( () => afterModalTransition(this), 200);
});

function billReceiveHistory(source_id) {
    console.log(source_id);
    $.ajax({
        url: "{{ url('bill-history') }}/"+source_id+"/courier_document_approval",
        method: "GET",
        beforeSend: function(){
            $('#common-approval-history-modal').modal('show');
            $('#common-approval-history-modal .common-approval-history-modal-content ul').html('<li><i class="fa fa-spinner fa-spin text-primary fa-3x"></i></li>');
        },
        success: function(rsp){
            var cont = '';
            $(rsp).each(function(){
                cont += '<li class="d-flex align-items-center">\
                    <i class="fa fa-user-circle fa-3x"></i> \
                    <div class="media-support-info ml-3">\
                        <h6 style="text-transform:uppercase;font-size:10px;">\
                        '+ this.stage +'<br>\
                        <small class="float-right mt-1 text-dark" style="font-size:9px;">'+ this.send_date +'</small>\
                        </h6>\
                        <small><b>Notified To:</b> '+ this.notified_user +'</small>\
                        <div class="'+ (this.status == 'Pending' ? 'd-none' : '') +'">\
                            <h6  style="text-transform:capitalize !important;font-size:10px;"><b class="text-dark">'+ this.status +' By </b>- '+ this.approver +'\
                                <small class="float-right mt-1 text-dark" style="font-size:9px;">'+ this.approve_date +'</small>\
                            </h6>\
                            <span class="mb-0">\
                            <blockquote style="font-size:10px;"><b>Remarks:</b> '+ this.comment +'</blockquote>\
                            </span>\
                        </div>\
                        <div class="'+ (this.status != 'Pending' ? 'd-none' : '') +'">\
                            <h6  style="text-transform:capitalize !important;font-size:10px;"><b class="text-dark">Status: '+ this.status +'\
                        </div>\
                    </div>\
                </li>';
            });
            
            $('#common-approval-history-modal .common-approval-history-modal-content ul').html(cont);
        },
        error: function(err){

        }
    });
}

$(document).on('click', '#printBtn', function() {
    var divContents = $('#printableContent').html();
    var printWindow = window.open('', '', 'height=600,width=800');
    var style = `
      <style>
        .table{
            width: 100%;
        }
        table, th, td {
          border: 1px solid black;
          border-collapse: collapse;
        }
        th, td {
          padding: 3px;
          text-align: left;
        }
        .text-center{
            text-align: center;
        }
        .mb-4{
            margin-bottom: 2rem;
        }
        body, table, table td, pre{
            font-size: 9px;
            font-family: arial
        }
        body{
            margin-top: 30px;
            margin-bottom: 30px;
        }
        .fs-8{
            font-size: 8px
        }
        .col-10{width: 80% !important; float: left !important}
        .col-2{width: 20% !important; float: right !important}
        .mb-0{margin-bottom: 0 !important;}
        .mt-5{margin-top: 3rem !important}
      </style>
    `;
    printWindow.document.write(style);
    printWindow.document.write(divContents);
    printWindow.document.close();
    printWindow.focus();
    printWindow.print();
    printWindow.close();
});

function numberToWords(num) {
    const a = [
        '', 'One', 'Two', 'Three', 'Four', 'Five', 'Six',
        'Seven', 'Eight', 'Nine', 'Ten', 'Eleven', 'Twelve',
        'Thirteen', 'Fourteen', 'Fifteen', 'Sixteen',
        'Seventeen', 'Eighteen', 'Nineteen'
    ];
    const b = [
        '', '', 'Twenty', 'Thirty', 'Forty', 'Fifty',
        'Sixty', 'Seventy', 'Eighty', 'Ninety'
    ];

    const g = [
        '', 'Thousand', 'Million', 'Billion', 'Trillion'
    ];

    if ((num = num.toString()).length > 15) return 'Number too large';
    if (Number(num) === 0) return 'Zero';

    let i = 0;
    let words = '';

    while (num.length > 0) {
        let n = parseInt(num.slice(-3), 10);
        num = num.slice(0, -3);

        if (n !== 0) {
            let str = '';
            const hundreds = Math.floor(n / 100);
            const tensUnits = n % 100;

            if (hundreds > 0) {
                str += a[hundreds] + ' Hundred ';
            }

            if (tensUnits > 0) {
                if (tensUnits < 20) {
                    str += a[tensUnits] + ' ';
                } else {
                    str += b[Math.floor(tensUnits / 10)] + ' ';
                    if (tensUnits % 10) str += a[tensUnits % 10] + ' ';
                }
            }

            words = str + g[i] + ' ' + words;
        }

        i++;
    }

    return words.trim();
}
</script>
@endpush
