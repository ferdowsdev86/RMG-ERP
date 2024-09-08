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
                    <a href="{{ url('merch/sample-courier/new-order') }}" class="btn btn-success border-0">
                        <i class="fa fa-plus-circle"></i> Create New Order
                    </a>
                    <a href="{{ url('merch/sample-courier/create') }}" class="btn btn-primary border-0">
                        <i class="fa fa-plus-circle"></i> Create New Document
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
                                    <th width="180">Order Code</th>
                                    <th width="150">Way Bill Number</th>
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
    // var cont = 
    // '<h3 class="mb-4">Are you sure to send for approval?</h3>\
    // <div class="form-group mb-0">\
    //     <button type="button" class="btn btn-danger" data-dismiss="modal">No</button>\
    //     <button class="btn btn-success submit-btn">Yes</button>\
    // </div>';
    $("#modal-alert-view").modal('show');
    $("#modal-alert-view").find("#id").val(id);
    //$("#sacr-modal-view .modal-body").html(cont).addClass('text-center').removeClass('text-left');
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
                sts = '<label class="badge badge-success">Documment Bill Settled</label>';
            } else {
                sts = '<label class="badge badge-primary p-2">Documment Initiated</label>';
            }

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
