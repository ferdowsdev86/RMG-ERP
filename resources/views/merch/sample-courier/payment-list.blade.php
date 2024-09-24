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

        <div class="card">
            <div class="card-header radius-top-5 d-flex align-items-center justify-content-between">
                <h3 class="card-title mb-0"><i class="fa fa-list"></i> Courier Bill Payment List</h3>
                <div class="card-tools">
                    
                </div>
            </div>
            <div class="card-body py-4">
                <form method="post" id="<?=uniqid();?>" action="{{ url('accounting/courier-bill-payment') }}">
                    <div class="form-group row">
                        <div class="col-lg-3">
                            <select class="form-control" name="courier_id" id="courier_id">
                                <option value="">Select</option>
                                @foreach($couriers as $courier)
                                <option value="{{ $courier->id }}" @if($id == $courier->id) selected @endif)>
                                    {{ $courier->courier_code }}
                                </option>
                                @endforeach
                            </select>
                            <label class="custom-input-label">Courier Company</label>
                        </div>
                        <div class="col-lg-3">
                            <input type="date" class="form-control" placeholder="Date" name="date" id="date" max="{{ date('Y-m-d') }}" required>
                            <label class="custom-input-label">Date <span class="text-danger">*</span></label>
                        </div>
                    </div>

                    @if($id)
                    <div class="form-group row">
                        <div class="col-lg-12">
                            <table class="table table-bordered">
                                <thead>
                                    <tr class="text-center">
                                        <th class="text-center">
                                            <input class="check-alls" type="checkbox">
                                        </th>
                                        <th>Sl</th>
                                        <th>Unit</th>
                                        <th>Buyer</th>
                                        <th>Destination</th>
                                        <th>Way Bill Number</th>
                                        <th>Inv. Number</th>
                                        <th width="200">Payment Status</th>
                                        <th width="150">Amount</th>
                                    </tr>
                                </thead>
                                <tbody>
                                @foreach($qry as $k => $ftc)
                                    <tr>
                                        <td class="text-center">
                                            @if($ftc->payment_status == 0)
                                            <input type="checkbox" class="check-single" price="{{ $ftc->total_price ?? 0 }}" name="payment_id[]" value="{{ $ftc->id }}">
                                            @endif
                                        </td>
                                        <td class="text-center">{{ $k+1 }}</td>
                                        <td class="text-center">{{ $ftc->unit }}</td>
                                        <td>{{ $ftc->buyer }}</td>
                                        <td>{{ $ftc->country }}</td>
                                        <td>{{ $ftc->way_bill_number }}</td>
                                        <td>{{ $ftc->invoice_number }}</td>
                                        <td class="text-center">
                                            @if($ftc->payment_status == 1)
                                            <label class="badge badge-success">Paid</label>
                                            @else 
                                            <label class="badge badge-danger">Not Paid</label>
                                            @endif
                                        </td>
                                        <td class="text-right total-price">{{ $ftc->total_price }}</td>
                                    </tr>
                                @endforeach
                                </tbody>
                                <tfoot class="payment-terms-toggle d-none">
                                    <tr class="text-center">
                                        <th></th>
                                        <th></th>
                                        <th></th>
                                        <th></th>
                                        <th></th>
                                        <th></th>
                                        <th></th>
                                        <th class="text-right">Total</th>
                                        <th class="total-payment-amount text-right"></th>
                                    </tr>
                                    <tr class="cash-check d-none">
                                        <th></th>
                                        <th></th>
                                        <th></th>
                                        <th></th>
                                        <th></th>
                                        <th></th>
                                        <th></th>
                                        <th class="text-right">Cash Amount</th>
                                        <td class="text-right">
                                            <input type="text" name="cash_amount" onchange="amount_dist('cheque')" onkeyup="amount_dist('cheque')" class="form-control text-right cash-amount" />
                                            <input type="hidden" name="total_amount" class="total-payment-amount" />
                                        </td>
                                    </tr>
                                    <tr class="cash-check d-none">
                                        <th></th>
                                        <th></th>
                                        <th></th>
                                        <th></th>
                                        <th></th>
                                        <th></th>
                                        <th></th>
                                        <th class="text-right">Cheque Amount</th>
                                        <td class="text-right">
                                            <input type="text" name="cheque_amount" onchange="amount_dist('cash')" onkeyup="amount_dist('cash')" class="form-control text-right cheque-amount" />
                                        </td>
                                    </tr>
                                </tfoot>
                            </table>
                        </div>
                    </div>

                    <div class="form-group row payment-terms-toggle d-none">
                        <div class="col-md-2">
                            <select class="form-control payment-type" name="payment_type">
                                <option value="">Select</option>
                                @for($i = 0; $i < count($payments_types); $i++)
                                <option value="{{ $payments_types[$i] }}">{{ $payments_types[$i] }}</option>
                                @endfor
                            </select>
                            <label class="custom-input-label">Payment Type</label>
                        </div>
                        <div class="col-md-4 bank-toggle d-none">
                            <select class="form-control" name="bank_account_id">
                                <option value="">Select</option>
                                @foreach($bank_accounts as $bacc)
                                <option value="{{ $bacc->id }}">{{ $bacc->name }}</option>
                                @endforeach
                            </select>
                            <label class="custom-input-label">Bank Account</label>
                        </div>
                        <div class="col-md-2 bank-toggle d-none">
                            <select class="form-control" name="cheque_type">
                                <option value="">Select</option>
                                @for($i = 0; $i < count($cheque_types); $i++)
                                <option value="{{ $cheque_types[$i] }}">{{ $cheque_types[$i] }}</option>
                                @endfor
                            </select>
                            <label class="custom-input-label">Cheque Type</label>
                        </div>
                        <div class="col-md-2">
                            <input type="text" class="form-control" name="notes">
                            <label class="custom-input-label">Notes</label>
                        </div>
                        <div class="col-md-2">
                            <button class="btn btn-md btn-outline-primary submit-btn">Submit</button>
                        </div>
                    </div>
                    @endif
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
@push('js')
<script>
$.ajaxSetup({
    headers: {
        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
    }
});

function amount_dist(type){
    var total = parseFloat($('input.total-payment-amount').val());
    var cash_amount = $('.cash-amount').val() ? parseFloat($('.cash-amount').val()) : 0;
    var cheque_amount = $('.cheque-amount').val() ? parseFloat($('.cheque-amount').val()) : 0;
    if(type == 'cash'){
        $('.cash-amount').val(total - cheque_amount);
    } else if(type == 'cheque'){
        $('.cheque-amount').val(total - cash_amount);
    }
}

$(document).on("change", "#courier_id", function(){
    var val = $("option:selected", this).val();
    window.location = "{{ url('accounting/courier-bill-payment') }}/"+val;
});

$(document).on("change", ".payment-type", function(){
    var val = $("option:selected", this).val();
    if(val != 'Cash'){
        $(".bank-toggle").removeClass('d-none');
    } else {
        $(".bank-toggle").addClass('d-none');
    }

    if(val == 'Cash & Cheque'){
        $(".cash-check").removeClass('d-none');
    } else {
        $(".cash-check").addClass('d-none');
    }
});

$(document).on("click", ".check-single", function(){
  var check_lng = $(".check-single:checked").length;
  var total_lng = $(".check-single").length;
  if(check_lng == total_lng){
    $(".check-alls").prop("checked", true);
  } else {
    $(".check-alls").prop("checked", false);
  }

  amount_calc();
});

function amount_calc(){
    var total = 0;
    $(".check-single:checked").each(function(){
        total += parseFloat($(this).attr('price'));
    });

    if(total > 0){
        $(".payment-terms-toggle").removeClass("d-none");
    } else {
        $(".payment-terms-toggle").addClass("d-none");
    }

    $('.total-payment-amount').html(total);
    $('input.total-payment-amount').val(total);
}

$(document).on("click", ".check-alls", function(){
  if($(this).is(":checked")){
    $(".check-single").prop("checked", true);
  } else {
    $(".check-single").prop("checked", false);
  }

  amount_calc();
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
