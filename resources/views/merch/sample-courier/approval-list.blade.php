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
                <h3 class="card-title mb-0"><i class="fa fa-list"></i> Courier Document Approval List</h3>
                <div class="card-tools">
                    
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
                            <option value="{{ $courier->id }}" @if($ccid == $courier->id) selected @endif)>{{ $courier->courier_service_name }}</option>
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
                        <a href="{{ url('accounting/courier-document-approval') }}" class="btn btn-danger border-0">
                            <i class="fa fa-times"></i>
                        </a>
                        @endif
                    </div>
                </div>
                
                <div class="row">
                    <div class="col-lg-12">
                        <div class="table-responsive">
                            <table class="table table-bordered mb-0">
                                <thead>
                                    <tr class="text-center">
                                        <th>Sl</th>
                                        <th>Shipper</th>
                                        <th>Buyer</th>
                                        <th>Destination</th>
                                        <th>Order Code</th>
                                        <th>Way Bill Number</th>
                                        <th>Courier</th>
                                        <th>Created At</th>
                                        <th></th>
                                    </tr>
                                </thead>
                                <tbody>
                                @if(count($qry) > 0)
                                @php
                                $userId = auth()->user()->id;
                                $sl = 1; 
                                @endphp
                                @foreach($qry as $k => $ftc)
                                    @php    
                                        $notifiEx = explode(',', $ftc->notified_id);
                                    @endphp
                                    @if(in_array($userId, $notifiEx))
                                    <tr>
                                        <td class="text-center">{{ $sl++ }}</td>
                                        <td>{{ $ftc->shipper }}</td>
                                        <td>{{ $ftc->buyer }}</td>
                                        <td>{{ $ftc->country }}</td>
                                        <td>{{ $ftc->order_details }}</td>
                                        <td>{{ $ftc->way_bill_number }}</td>
                                        <td>{{ $ftc->courier }}</td>
                                        <td class="text-center">{{ date('d-m-Y h:i A', strtotime($ftc->created_at)) }}</td>
                                        <td class="text-center">
                                            @if($ftc->status == 1 && $ftc->mca_status == 0)
                                            <a href="javascript:" class="btn btn-info btn-sm sacr-modal-view border-0" rid="{{ $ftc->mca_id }}">
                                                <i class="fa fa-send"></i>
                                            </a>
                                            {{-- @elseif($ftc->status == 3 && $ftc->mca_status == 0)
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
                                    @endif
                                @endforeach
                                @else 
                                    <tr class="text-center text-danger">
                                        <th colspan="9">No data found</th>
                                    </tr>
                                @endif
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="modal right fade" id="courier_document_details_view" data-keyboard="false" data-backdrop="static" tabindex="-1" role="dialog" aria-labelledby="right_modal_navbar">
    <div class="modal-dialog modal-lg right-modal-width" role="document">
        <div class="modal-content">
            <div class="modal-header fixed-head align-items-center justify-content-start">
                <a class="view prev_btn" data-toggle="tooltip" data-dismiss="modal" data-placement="top" title="" data-original-title="Back">
                    <i class="las la-chevron-left"></i>
                </a>
                <h5 class="modal-title ml-2"> Courier Document View </h5>
            </div>
            <div class="modal-body p-4">
                
            </div>
        </div>
    </div>
</div>

<div class="modal right fade" id="exampleModalCenter2024" data-keyboard="false" data-backdrop="static" tabindex="-1" role="dialog" aria-labelledby="right_modal_navbar">
  <div class="modal-dialog modal-lg" role="document">
      <div class="modal-content">
        <form method="post" id="<?=uniqid();?>" action="{{ url('merch/courier-document-bill-submit') }}">
            <div class="modal-header fixed-head">
                <a class="view prev_btn" data-toggle="tooltip" data-dismiss="modal" data-placement="top" title="" data-original-title="Back">
                    <i class="las la-chevron-left"></i>
                </a>
                <h5 class="modal-title right-modal-title text-center" id="navbar-title-right"> Document Courier Bill Submit </h5>
            </div>
            <div class="modal-body p-4">
                
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-danger" data-dismiss="modal">Close</button>
                <button class="btn btn-primary submit-btn">Submit</button>
            </div>
        </form>
      </div>
  </div>
</div>

<div class="modal right fade" id="sacr-modal-view" data-keyboard="false" data-backdrop="static" tabindex="-1" role="dialog" aria-labelledby="right_modal_navbar">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <form method="post" id="<?=uniqid();?>" action="{{ url('merch/sample-courier-approval') }}">
                <input type="hidden" name="id" id="id">
                <div class="modal-header">
                    <a class="view prev_btn" data-toggle="tooltip" data-dismiss="modal" data-placement="top" title="" data-original-title="Back">
                        <i class="las la-chevron-left"></i>
                    </a>
                    <h5 class="modal-title ml-3">Courier Document Status</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body pb-0">
                    <div class="cloned_items"></div>
                    <div class="form-group row mb-4">
                        <div class="col-lg-12">
                            <div class="p-3 border-1">
                                <label class="mr-3 mb-0">
                                    <input type="radio" name="status" value="3"> Approve
                                </label>
                                <label class="mb-0">
                                    <input type="radio" name="status" value="2"> Reject
                                </label>
                                <label class="custom-input-label">Status</label>    
                            </div>
                        </div>
                    </div>
                    <div class="form-group row">
                        <div class="col-lg-12">
                            <textarea class="form-control" placeholder="Comment" name="comment"></textarea>
                            <label class="custom-input-label">Comment</label>
                        </div>
                    </div>
                </div>
                <div class="modal-footer border-0">
                    <button type="button" class="btn btn-danger" data-dismiss="modal">Close</button>
                    <button class="btn btn-success submit-btn">Confirm</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
@push('js')
<script>
$(document).on("click", ".clone_item_clone", function(){
    var cln = $(this).parents('td').find('.clone_content').clone();
    console.log(cln);
    $("#exampleModalCenter2024").modal('show');
    $("#exampleModalCenter2024 .modal-body").html(cln);
});

$(document).on("change", "#invoice_file", function(e){
    var filename = e.target.files[0].name;
    $(this).next('label').html(filename);
});

$(document).on("click", ".sacr-modal-view", function(){
    var id = $(this).attr('rid');
    var cln = $(this).parents('td').find('.clone_content').clone();
    $("#sacr-modal-view").modal('show');
    $("#sacr-modal-view").find("#id").val(id);
    $("#sacr-modal-view .cloned_items").html(cln);
    // $.ajax({
    //     url: "{{ url('merch/sample-courier-view') }}/"+id,
    //     method: "get",
    //     beforeSend: function(){

    //     },
    //     success: function(rsp){
    //         console.log(rsp);

    //     },
    //     error: function(err){
    //         console.log(err);
    //     }
    // });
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


$(document).on("click", ".courier-document-view", function(){
    var id = $(this).attr('rid');
    $.ajax({
        url: "{{ url('merch/courier-document-view') }}/"+id,
        method: "GET",
        beforeSend: function(){
            $("#courier_document_details_view").modal('show');
            $("#courier_document_details_view .modal-body").html(loaderContent);
        },
        success: function(rsp){
            console.log(rsp);
            var order_details = $.parseJSON(rsp.order_json_data);
            var total_qty = 0;
            var order_codes = 
                "<tr class='text-center bg-secondary'>\
                    <td>Order Code</td>\
                    <td>Style</td>\
                    <td>Order Qty</td>\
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
            '<div class="form-group row mb-0">\
                <label class="col-lg-2 col-2 font-weight-bold">Unit</label>\
                <div class="col-lg-4 col-4">'+ rsp.shipper +'</div>\
                <label class="col-lg-2 col-2 font-weight-bold">Buyer</label>\
                <div class="col-lg-4 col-4">'+ rsp.buyer +'</div>\
            </div>\
            <div class="form-group row mb-0">\
                <label class="col-lg-2 col-2 font-weight-bold">Courier</label>\
                <div class="col-lg-4 col-4">'+ rsp.courier +'</div>\
                <label class="col-lg-2 col-2 font-weight-bold">Destination</label>\
                <div class="col-lg-4 col-4">'+ rsp.country +'</div>\
            </div>\
            <div class="form-group row mb-0">\
                <label class="col-lg-2 col-2 font-weight-bold">Way Bill Number</label>\
                <div class="col-lg-4 col-4">'+ (rsp.way_bill_number ?? '-') +'</div>\
                <label class="col-lg-2 col-2 font-weight-bold">Buyer Address</label>\
                <div class="col-lg-4 col-4">'+ rsp.address +'</div>\
            </div>\
            <div class="form-group row mb-0">\
                <div class="col-lg-12"><table class="table table-bordered">'+order_codes+'</table></div>\
            </div>';

            $("#courier_document_details_view").modal('show');
            $("#courier_document_details_view .modal-body").html(cont).addClass('text-left').removeClass('text-center');
        },
        error: function(err){
            console.log(err);
        }
    });
});

$(document).on("click", ".search-terms", function(){
    var spid = $("#spid").val();
    var rcid = $("#rcid").val();
    var ccid = $("#ccid").val();
    var wbno = $("#wbno").val();
    window.location = "{{ url('accounting/courier-document-approval') }}?spid="+spid+"&rcid="+rcid+"&ccid="+ccid+"&wbno="+wbno;
});
</script>
@endpush
