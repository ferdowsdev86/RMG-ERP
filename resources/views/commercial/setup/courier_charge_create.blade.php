@extends('commercial.layout')
@section('title', 'Sample Courier')
@section('main-content')
@push('css')
<style>
.dnone{
    display: none;
}
</style>
@endpush
<div class="main-content">
    <div class="main-content-inner">
        <div class="breadcrumbs ace-save-state" id="breadcrumbs">
            <ul class="breadcrumb">
                <li>
                    <i class="ace-icon fa fa-home home-icon"></i>
                    <a href="#">Commercial</a>
                </li>
                <li class="active">Shipping Charges</li>
            </ul><!-- /.breadcrumb -->
        </div>
        {{-- <sample-courier :attributes="{{ json_encode($data) }}" />  --}}

        <div class="card">
            <div class="card-header radius-top-5 d-flex align-items-center justify-content-between">
                <h3 class="card-title mb-0"><i class="fa fa-edit"></i> {{ $inner_title }}</h3>
                <div class="card-tools">
                    <a href="{{ url('commercial/setup/courier_charges') }}" class="btn btn-primary border-0">
                        <i class="fa fa-list"></i> View List
                    </a>
                    @if($info)
                    <a href="{{ url('commercial/setup/courier_charges/create') }}" class="btn btn-primary border-0">
                        <i class="fa fa-plus-circle"></i> Add New
                    </a>
                    @endif
                </div>
            </div>
            <div class="card-body py-4">
            <form method="post" id="<?=uniqid();?>" action="{{ url('commercial/setup/courier_charges/store') }}">
                    <input type="hidden" name="id" value="{{ $info->id ?? '' }}">
                    <div class="form-group row mb-0">
                        <div class="col-lg-4">
                            <select class="form-control" name="courier_id" required>
                                <option value="">Select</option>
                                @foreach($couriers as $courier)
                                <option value="{{ $courier->id }}" @if($info && $info->courier_id == $courier->id) selected @endif>{{ $courier->courier_service_name }}</option>
                                @endforeach
                            </select>
                            <label class="custom-input-label">Courier <span class="text-danger">*</span></label>
                        </div>
                        <div class="col-lg-4">
                            <select class="form-control" name="country_id" required id="country_id">
                                <option value="">Select</option>
                                @foreach($countries as $country)
                                <option value="{{ $country->cnt_id }}" @if($info && $info->country_id == $country->cnt_id) selected @endif>{{ $country->cnt_name }}</option>
                                @endforeach
                            </select>
                            <label class="custom-input-label">Country <span class="text-danger">*</span></label>
                        </div>
                        <div class="col-lg-4">
                            <div class="input-group">
                                <select class="form-control city_id" name="city_id" id="city_id">
                                    <option value="">Select</option>
                                    @foreach($cities as $city)
                                    <option value="{{ $city->id }}" @if($info && $info->city_id == $city->id) selected @endif>{{ $city->city_name }}</option>
                                    @endforeach
                                </select>
                                <input class="form-control city_name dnone" name="city_name" id="city_name" placeholder="City Name">
                                <div class="input-group-append">
                                    <a href="javascript:" class="input-group-text px-3 ml-2 city_name_input"><i class="fa fa-plus"></i></a>
                                    <a href="javascript:" class="input-group-text px-3 ml-2 city_name_input dnone"><i class="fa fa-list"></i></a>
                                </div>
                            </div>
                            <label class="custom-input-label">City</label>
                        </div>
                    </div>
                    <div class="form-group row my-0">
                        <div class="col-lg-4">
                            <select class="form-control" name="currency_id" id="currency_id" required>
                                <option value="">Select</option>
                                @foreach($currencies as $currency)
                                <option value="{{ $currency->id }}" @if($info && $info->currency_id == $currency->id) selected @endif>{{ $currency->currency_name }}</option>
                                @endforeach
                            </select>
                            <label class="custom-input-label">Currency <span class="text-danger">*</span></label>
                        </div>
                        <div class="col-lg-4">
                            <input type="text" class="form-control" name="weight" placeholder="Weight" value="{{ @$info->weight }}">
                            <label class="custom-input-label">Weight</label>
                        </div>
                        <div class="col-lg-4">
                            <input type="text" class="form-control" placeholder="Charge" name="charges" value="{{ @$info->charges }}">
                            <label class="custom-input-label">Charge</label>
                        </div>
                    </div>

                    <div class="form-group row my-0">
                        <div class="col-lg-4">
                            <div class="form-error"></div>
                            <button class="btn btn-primary submit-btn">Save</button>
                            @if($info)
                            <a href="{{ url('commercial/setup/courier_charges') }}" class="btn btn-danger float-right">Cancel</a>
                            @endif
                            <!-- <button type="reset" class="btn btn-danger float-right mr-2">Reset</button> -->
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="sacr-modal-view" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <form method="post" id="<?=uniqid();?>" action="{{ url('merch/courier-document-to-hod') }}">
                <input type="hidden" name="id" id="id">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel">Courier Document</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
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
$(document).on("click", ".city_name_input", function(){
    var idn = $(this).parents('.input-group');
    idn.find('.form-control, .select2, .input-group-text').toggleClass('dnone');
});

var city_id = "{{ $info ? $info->city_id : '' }}";
$(document).on("change", "#country_id", function(){
    var id = $("option:selected", this).val();
    console.log(id);
    $.ajax({
        url: "{{ url('get-country-wise-cities') }}/"+id,
        method: "get",
        beforeSend: function(){

        },
        success: function(rsp){
            console.log(rsp);
            var cont = "<option value=''>Select</option>";
            $(rsp).each(function(){
                var selected = '';
                if(city_id == this.id){
                    selected = 'selected';
                }
                cont += "<option value='"+ this.id +"' "+selected+">"+ this.city_name +"</option>";
            });

            $("#city_id").html(cont);
        },
        error: function(err){
            console.log(err);
        }
    });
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
            var cont = 
            '<div class="form-group row mb-2">\
                <div class="col-lg-12">\
                    <div class="alert alert-warning"><i class="fa fa-spin fa-spinner fa-2x mr-2"></i> Please wait...</div>\
                </div>\
            </div>';
            $("#sacr-modal-view").modal('show');
            $("#sacr-modal-view .modal-body").html(cont).addClass('text-center');
        },
        success: function(rsp){
            console.log(rsp);
            var sts = '';
            if(rsp.status == 1){
                sts = '<label class="badge badge-warning">Sent to HOD</label>';
            } else if(rsp.status == 2){
                sts = '<label class="badge badge-danger">HOD Rejected</label>';
            } else if(rsp.status == 3){
                sts = '<label class="badge badge-danger">HOD Approved</label>';
            } else if(rsp.status == 4){
                sts = '<label class="badge badge-danger">Sent to Audit</label>';
            } else if(rsp.status == 5){
                sts = '<label class="badge badge-danger">Audit Reviewer</label>';
            } else if(rsp.status == 6){
                sts = '<label class="badge badge-danger">Audit Rejected</label>';
            } else if(rsp.status == 7){
                sts = '<label class="badge badge-danger">Audit Approved</label>';
            } else if(rsp.status == 8){
                sts = '<label class="badge badge-danger">Sent to Finance</label>';
            } else if(rsp.status == 9){
                sts = '<label class="badge badge-danger">Finance Reviewer</label>';
            } else if(rsp.status == 10){
                sts = '<label class="badge badge-danger">Finance Rejected</label>';
            } else if(rsp.status == 11){
                sts = '<label class="badge badge-danger">Finance Approved</label>';
            } else if(rsp.status == 12){
                sts = '<label class="badge badge-danger">Completed</label>';
            }

            var cont = 
            '<div class="form-group row mb-0">\
                <label class="col-lg-3 font-weight-bold">Shipper</label>\
                <div class="col-lg-9">'+ rsp.shipper +'</div>\
            </div>\
            <div class="form-group row mb-0">\
                <label class="col-lg-3 font-weight-bold">Buyer</label>\
                <div class="col-lg-9">'+ rsp.buyer +'</div>\
            </div>\
            <div class="form-group row mb-0">\
                <label class="col-lg-3 font-weight-bold">Destination</label>\
                <div class="col-lg-9">['+ rsp.country +'] '+ rsp.address +'</div>\
            </div>\
            <div class="form-group row mb-0">\
                <label class="col-lg-3 font-weight-bold">Order Code</label>\
                <div class="col-lg-9">'+ rsp.order_code +'</div>\
            </div>\
            <div class="form-group row mb-0">\
                <label class="col-lg-3 font-weight-bold">Style</label>\
                <div class="col-lg-9">'+ rsp.stl_no +'</div>\
            </div>\
            <div class="form-group row mb-0">\
                <label class="col-lg-3 font-weight-bold">Way Bill Number</label>\
                <div class="col-lg-9">'+ rsp.way_bill_number +'</div>\
            </div>\
            <div class="form-group row mb-0">\
                <label class="col-lg-3 font-weight-bold">Order Qty</label>\
                <div class="col-lg-9">'+ rsp.order_qty +'</div>\
            </div>\
            <div class="form-group row mb-0">\
                <label class="col-lg-3 font-weight-bold">Weight</label>\
                <div class="col-lg-2">'+ rsp.weight +'</div>\
                <label class="col-lg-1 font-weight-bold">Rate</label>\
                <div class="col-lg-2">'+ rsp.rate +'</div>\
                <label class="col-lg-2 font-weight-bold">Total</label>\
                <div class="col-lg-2">'+ rsp.total_price +'</div>\
            </div>\
            <div class="form-group row mb-0">\
                <label class="col-lg-3 font-weight-bold">Status</label>\
                <div class="col-lg-9">'+ sts +'</div>\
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
