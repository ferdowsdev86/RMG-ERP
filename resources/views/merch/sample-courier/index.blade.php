@extends('merch.layout')
@section('title', 'Sample Courier')
@section('main-content')
@push('css')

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
                    <a href="{{ url('merch/sample-courier/create') }}" class="btn btn-primary border-0">
                        <i class="fa fa-plus-circle"></i> Add New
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
                                    <th>Order Code</th>
                                    <th>Style</th>
                                    <th>Way Bill Number</th>
                                    <th>Order Qty</th>
                                    <th>Weight</th>
                                    <th>Rate</th>
                                    <th>Total</th>
                                    <th>Courier</th>
                                    <th>Status</th>
                                    <th></th>
                                </tr>
                            </thead>
                            <tbody>
                            @foreach($qry as $k => $ftc)
                                <tr>
                                    <td class="text-center">{{ $k+1 }}</td>
                                    <td>{{ $ftc->shipper }}</td>
                                    <td>{{ $ftc->buyer }}</td>
                                    <td>{{ $ftc->country }}</td>
                                    <td>{{ $ftc->order_code }}</td>
                                    <td>{{ $ftc->stl_no }}</td>
                                    <td>{{ $ftc->way_bill_number }}</td>
                                    <td class="text-center">{{ $ftc->order_qty }}</td>
                                    <td class="text-center">{{ $ftc->weight }}</td>
                                    <td class="text-right">{{ $ftc->rate }}</td>
                                    <td class="text-right">{{ $ftc->total_price }}</td>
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
                                        @if($ftc->status == 0)
                                        <a href="javascript:" class="btn btn-info btn-sm border-0 courier-document-to-hod" rid="{{ $ftc->id }}">
                                            <i class="fa fa-send"></i>
                                        </a>
                                        <a href="{{ url('merch/sample-courier', $ftc->id) }}" class="btn btn-primary btn-sm border-0">
                                            <i class="fa fa-edit"></i>
                                        </a>
                                        @endif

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

<div class="modal right fade" id="sacr-modal-view" data-keyboard="false" data-backdrop="static" tabindex="-1" role="dialog" aria-labelledby="right_modal_navbar">
  <div class="modal-dialog modal-lg" role="document"> <!-- right-modal-width -->
      <div class="modal-content">
        <form method="post" id="<?=uniqid();?>" action="{{ url('merch/courier-document-to-hod') }}">
            <input type="hidden" name="id" id="id">
            <div class="modal-header fixed-head">
                <a class="view prev_btn" data-toggle="tooltip" data-dismiss="modal" data-placement="top" title="" data-original-title="Back">
                    <i class="las la-chevron-left"></i>
                </a>
                <h5 class="modal-title right-modal-title text-center" id="navbar-title-right"> Courier Document </h5>
            </div>
            <div class="modal-body p-4">
                
            </div>
        </form>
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
    window.location = "{{ url('merch/sample-courier') }}?spid="+spid+"&rcid="+rcid+"&ccid="+ccid+"&wbno="+wbno;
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
            $("#sacr-modal-view").modal('show');
            $("#sacr-modal-view .modal-body").html(loaderContent);
        },
        success: function(rsp){
            console.log(rsp);
            var sts = '';
            if(rsp.status == 1){
                sts = '<label class="badge badge-warning">Sent to HOD</label>';
            } else if(rsp.status == 2){
                sts = '<label class="badge badge-danger">HOD Rejected</label>';
            } else if(rsp.status == 3){
                sts = '<label class="badge badge-success">HOD Approved</label>';
            } else if(rsp.status == 4){
                sts = '<label class="badge badge-warning">Sent to Audit</label>';
            } else if(rsp.status == 5){
                sts = '<label class="badge badge-danger">Audit Rejected</label>';
            } else if(rsp.status == 6){
                sts = '<label class="badge badge-success">Audit Approved</label>';
            } else if(rsp.status == 7){
                sts = '<label class="badge badge-danger">Finance Rejected</label>';
            } else if(rsp.status == 8){
                sts = '<label class="badge badge-success">Finance Approved</label>';
            } else if(rsp.status == 9){
                sts = '<label class="badge badge-success">Bill Settled</label>';
            }

            var cont = 
            '<div class="form-group row mb-0">\
                <label class="col-lg-4 font-weight-bold">Unit</label>\
                <div class="col-lg-8">'+ rsp.shipper +'</div>\
            </div>\
            <div class="form-group row mb-0">\
                <label class="col-lg-4 font-weight-bold">Buyer</label>\
                <div class="col-lg-8">'+ rsp.buyer +'</div>\
            </div>\
            <div class="form-group row mb-0">\
                <label class="col-lg-4 font-weight-bold">Destination</label>\
                <div class="col-lg-8">'+ rsp.country +'</div>\
            </div>\
            <div class="form-group row mb-0">\
                <label class="col-lg-4 font-weight-bold">Order Code</label>\
                <div class="col-lg-8">'+ rsp.order_code +'</div>\
            </div>\
            <div class="form-group row mb-0">\
                <label class="col-lg-4 font-weight-bold">Style</label>\
                <div class="col-lg-8">'+ rsp.stl_no +'</div>\
            </div>\
            <div class="form-group row mb-0">\
                <label class="col-lg-4 font-weight-bold">Way Bill Number</label>\
                <div class="col-lg-8">'+ (rsp.way_bill_number ?? '-') +'</div>\
            </div>\
            <div class="form-group row mb-0">\
                <label class="col-lg-4 font-weight-bold">Order Qty</label>\
                <div class="col-lg-8">'+ rsp.order_qty +'</div>\
            </div>\
            <div class="form-group row mb-0">\
                <label class="col-lg-4 font-weight-bold">Weight</label>\
                <div class="col-lg-8">'+ rsp.weight +'</div>\
            </div>\
            <div class="form-group row mb-0">\
                <label class="col-lg-4 font-weight-bold">Total</label>\
                <div class="col-lg-8">'+ rsp.total_price +'</div>\
            </div>\
            <div class="form-group row mb-0">\
                <label class="col-lg-4 font-weight-bold">Status</label>\
                <div class="col-lg-8">'+ sts +'</div>\
            </div>';

            $("#sacr-modal-view").modal('show');
            $("#sacr-modal-view .modal-body").html(cont).addClass('text-left').removeClass('text-center');
        },
        error: function(err){
            console.log(err);
        }
    });

    //$("#sacr-modal-view").modal('show');
    //$("#sacr-modal-view").find("#id").val(id);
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
