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
                <h3 class="card-title mb-0"><i class="fa fa-edit"></i> {{ $title }}</h3>
                <div class="card-tools">
                    <a href="{{ url('merch/sample-courier') }}" class="btn btn-primary border-0">
                        <i class="fa fa-list"></i> View List
                    </a>
                    @if($info)
                    <a href="{{ url('merch/sample-courier/create') }}" class="btn btn-success border-0">
                        <i class="fa fa-plus-circle"></i> Add New
                    </a>
                    @endif
                </div>
            </div>
            <div class="card-body py-4">
                <form method="post" id="<?=uniqid();?>" action="{{ url('merch/sample-courier/store') }}">
                    <input type="hidden" name="id" value="{{ $info->id ?? '' }}">
                    <div class="form-group row mb-4">
                        <div class="col-lg-3">
                            <select class="form-control" name="shipper_id" required>
                                <option value="">Select</option>
                                @foreach($units as $unit)
                                <option value="{{ $unit['hr_unit_id'] }}" @if($info && $info->shipper_id == $unit['hr_unit_id']) selected @endif>{{ $unit['hr_unit_short_name'] }}</option>
                                @endforeach
                            </select>
                            <label class="custom-input-label">Shipper <span class="text-danger">*</span></label>
                        </div>
                        <div class="col-lg-3">
                            <select class="form-control" name="receiver_id" required id="receiver_id">
                                <option value="">Select</option>
                                @foreach($buyers as $buyer)
                                <option value="{{ $buyer->b_id }}" @if($info && $info->receiver_id == $buyer->b_id) selected @endif>{{ $buyer->b_name }}</option>
                                @endforeach
                            </select>
                            <label class="custom-input-label">Buyer <span class="text-danger">*</span></label>
                        </div>
                        <div class="col-lg-6">
                            <select class="form-control" name="buyer_address_id" id="buyer_address">
                                <option value="">Select</option>
                            </select>
                            <label class="custom-input-label">Buyer Address</label>
                        </div>
                    </div>
                    <div class="form-group row mb-4">
                        <div class="col-lg-3">
                            <select class="form-control" name="order_details" required id="order_details">
                                <option value="">Select</option>
                            </select>
                            <label class="custom-input-label">Order Code <span class="text-danger">*</span></label>
                        </div>
                        <div class="col-lg-3">
                            <input type="text" class="form-control stl_no" placeholder="Style" readonly>
                            <label class="custom-input-label">Style</label>
                        </div>
                        <div class="col-lg-3">
                            <select class="form-control" name="courier_company_id" id="courier_id" onchange="get_rate();" required>
                                <option value="">Select</option>
                                @foreach($couriers as $courier)
                                <option value="{{ $courier->id }}" @if($info && $info->courier_company_id == $courier->id) selected @endif>{{ $courier->courier_service_name }}</option>
                                @endforeach
                            </select>
                            <label class="custom-input-label">Courier Company <span class="text-danger">*</span></label>
                        </div>
                        <div class="col-lg-3">
                            <select class="form-control" name="destination_id" onchange="get_rate();" id="destination_id" required>
                                <option value="">Select</option>
                                {{-- @foreach($countries as $country)
                                <option value="{{ $country->cnt_id }}">{{ $country->cnt_name }}</option>
                                @endforeach --}}
                            </select>
                            <label class="custom-input-label">Destination <span class="text-danger">*</span></label>
                        </div>
                    </div>

                    <div class="form-group row mb-4">
                        @if($info)
                        <div class="col-lg-3">
                            <input type="text" class="form-control" placeholder="Way Bill Number" name="way_bill_number" value="{{ $info->way_bill_number ?? '' }}">
                            <label class="custom-input-label">Way Bill Number</label>
                        </div>
                        @endif
                        <div class="col-lg-3">
                            <input type="number" class="form-control sc-order-qty" placeholder="Order Qty" name="order_qty" value="{{ $info->order_qty ?? '' }}" readonly>
                            <label class="custom-input-label">Order Qty <span class="text-danger">*</span></label>
                        </div>
                        <div class="col-lg-3">
                            <input type="number" class="form-control sc-weight" placeholder="Weight" name="weight" value="{{ $info->weight ?? '' }}" onchange="get_rate();" onkeyup="get_rate();"> <!-- onchange="sc_calc();" onkeyup="sc_calc();" -->
                            <label class="custom-input-label">Weight <span class="text-danger">*</span></label>
                        </div>
                        <div class="col-lg-3 d-none">
                            <input type="number" class="form-control sc-rate" placeholder="Rate" name="rate" value="5" onkeyup="sc_calc();" onchange="sc_calc();" value="{{ $info->rate ?? '' }}" readonly>
                            <label class="custom-input-label">Rate <span class="text-danger">*</span></label>
                        </div>
                        <div class="col-lg-3">
                            <input type="text" class="form-control bg-transparent sc-total" placeholder="Total Price" name="total_price" value="{{ $info->total_price ?? '' }}" readonly>
                            <label class="custom-input-label">Total Price <span class="text-danger">*</span></label>
                        </div>
                    </div>

                    <div class="form-group row">
                        <div class="col-lg-3">
                            <div class="form-error"></div>
                            <button class="btn btn-primary submit-btn">Save</button>
                            <a href="{{ url('merch/sample-courier') }}" class="btn btn-danger float-right">Cancel</a>
                            <!-- <button type="reset" class="btn btn-danger float-right mr-2">Reset</button> -->
                        </div>
                    </div>
                </form>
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
if(info){    
    setTimeout(function(){        
        $("#receiver_id").change();
    }, 300);    
}

$(document).on("change", "#order_details", function(){
    var idn = $("option:selected", this);
    var stl_no = idn.attr('stl_no');
    var order_qty = idn.attr('order_qty');
    $(".stl_no").val(stl_no);
    $(".sc-order-qty").val(order_qty);
});

$(document).on("change", "#courier_id", function(){
    var id = $("option:selected", this).val();
    $.ajax({
        url: "{{ url('get-courier-countries') }}/"+id,
        method: "get",
        beforeSend: function(){

        },
        success: function(rsp){
            console.log(rsp);
            var cont = "<option value=''>Select</option>";
            $(rsp).each(function(){
                cont += "<option value='"+ this.cnt_id +"'>"+ this.cnt_name +"</option>";
            });

            $("#destination_id").html(cont);
        },
        error: function(err){
            console.log(err);
        }
    });
});

$(document).on("change", "#receiver_id", function(){
    var id = $("option:selected", this).val();
    $.ajax({
        url: "{{ url('merch/get-buyer-orders') }}/"+id,
        method: "get",
        beforeSend: function(){

        },
        success: function(rsp){
            console.log(rsp);
            var cont = "<option value=''>Select</option>";
            $(rsp.orders).each(function(){
                var selected = '';
                if(order_id == this.order_id){
                    selected = 'selected';
                }
                cont += "<option value='"+ this.order_id +"' order_qty='"+ this.order_qty +"' stl_no='"+this.stl_no+"' "+selected+">"+ this.order_code +"</option>";
            });

            $("#order_details").html(cont);

            var cont = "<option value=''>Select</option>";
            $(rsp.address).each(function(){
                var selected = '';
                // if(designation_id == this.id){
                //     selected = 'selected';
                // }
                cont += "<option value='"+ this.id +"' "+selected+">"+ this.address + " ["+ this.country +"]</option>";
            });

            $("#buyer_address").html(cont);
        },
        error: function(err){
            console.log(err);
        }
    });
});

function get_rate(){
    var crr = $("#courier_id option:selected").val();
    var cnt = $("#destination_id option:selected").val();
    var wt = $(".sc-weight").val();
    $.ajax({
        url: "{{ url('get-courier-rate') }}",
        method: "get",
        data: {
            courier_id: crr, 
            country_id: cnt, 
            weight: wt
        },
        beforeSend: function(){

        },
        success: function(rsp){
            console.log(rsp);
            console.log(crr);
            console.log(cnt);
            console.log(wt);
            $(".sc-total").val(rsp);
        },
        error: function(err){
            console.log(err);
        }
    });
}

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
