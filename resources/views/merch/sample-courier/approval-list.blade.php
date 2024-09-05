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
                <h3 class="card-title mb-0"><i class="fa fa-list"></i> Courier Bill List</h3>
                <div class="card-tools">
                    
                </div>
            </div>
            <div class="card-body py-4">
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
                                        <th>Style</th>
                                        <th>Way Bill Number</th>
                                        <th>Order Qty</th>
                                        <th>Weight</th>
                                        <th>Total</th>
                                        <th>Inv. Number</th>
                                        <th>Inv. Value</th>
                                        <th>Inv. Date</th>
                                        <th>File</th>
                                        <th>Courier</th>
                                        <th>Status</th>
                                        <th></th>
                                    </tr>
                                </thead>
                                <tbody>
                                @php
                                $userId = auth()->user()->id;
                                $sl = 1; 
                                @endphp
                                @foreach($qry as $k => $ftc)
                                    @php    
                                        $notifiEx = explode(',', $ftc->notified_id);                                        
                                    @endphp
                                    @if(in_array($userId, $notifiEx) || auth()->user()->hasRole('Super Admin')  || auth()->user()->hasRole('Developer'))
                                    <tr>
                                        <td>{{ $sl++ }}</td>
                                        <td>{{ $ftc->shipper }}</td>
                                        <td>{{ $ftc->buyer }}</td>
                                        <td>{{ $ftc->country }}</td>
                                        <td>{{ $ftc->order_code }}</td>
                                        <td>{{ $ftc->stl_no }}</td>
                                        <td>{{ $ftc->way_bill_number }}</td>
                                        <td class="text-center">{{ $ftc->order_qty }}</td>
                                        <td class="text-center">{{ $ftc->weight }}</td>
                                        <td class="text-right">{{ $ftc->total_price }}</td>
                                        <td class="text-center">{{ $ftc->invoice_number }}</td>
                                        <td class="text-right">{{ $ftc->invoice_value }}</td>
                                        <td class="text-center">{{ $ftc->invoice_date }}</td>
                                        <td class="text-center">
                                            @if($ftc->invoice_file)
                                            <a href="{{ url($ftc->invoice_file) }}" target="_blank" class="btn btn-success btn-sm"><i class="las la-file-invoice"></i></a>
                                            @endif
                                        </td>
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
                                        @endif
                                        </td>
                                        <td class="text-center">
                                            @if($ftc->status == 1 && $ftc->mca_status == 0)
                                            <a href="javascript:" class="btn btn-info btn-sm sacr-modal-view" rid="{{ $ftc->mca_id }}">
                                                <i class="fa fa-send"></i>
                                            </a>
                                            @elseif($ftc->status == 3 && $ftc->mca_status == 0)
                                            <a href="javascript:" class="btn btn-info btn-sm clone_item_clone">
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
                                            <a href="javascript:" class="btn btn-info btn-sm sacr-modal-view" rid="{{ $ftc->mca_id }}">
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
                                            @endif
                                        </td>
                                    </tr>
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
</script>
@endpush
