@extends('accounting.backend.layouts.master-layout')
@section('title', config('app.name', 'laravel'). ' | '.$title)
@section('page-css')
<style type="text/css">
.col-form-label{
    font-size: 14px;
    font-weight: 600;
}
.bg-lighblue{
    background: lightblue;
}
.pagination{
    justify-content: center;
}
</style>
@endsection
@section('main-content')
<div class="main-content">
    <div class="main-content-inner">
        <div class="breadcrumbs ace-save-state" id="breadcrumbs">
            <ul class="breadcrumb">
                <li>
                    <i class="ace-icon fa fa-home home-icon"></i>
                    <a href="{{  route('pms.dashboard') }}">{{ __('Home') }}</a>
                </li>
                <li><a href="#">PMS</a></li>
                <li class="active">Accounts</li>
                <li class="active">{{__($title)}}</li>
                <li class="top-nav-btn">
                    <a href="javascript:history.back()" class="btn btn-danger btn-sm"><i class="las la-arrow-left"></i> Back</a>
                </li>
            </ul>
        </div>

        <div class="page-content">
            <div class="card card-info my-3">
                <div class="card-header">
                    <h4 class="card-title mb-0">{{__($title)}}</h4>
                </div>
                <div class="card-boby p-4">
                    <form action="{{ url('accounting/item-disposal') }}" method="post" id="<?=uniqid();?>">@csrf
                        <div class="form-group row">
                            <div class="col-md-12">
                                <table class="table table-bordered mb-0">
                                    <thead>
                                        <tr class="text-center bg-lighblue">
                                            <td>Sl</td>
                                            <td>
                                                <input type="checkbox" class="check-all">
                                            </td>
                                            <td>Category</td>
                                            <td>Sku</td>
                                            <td>Product Name</td>
                                            <td>Current Value</td>
                                            <td>Sales Value</td>
                                        </tr>
                                    </thead>
                                    <tbody>
                                    @php $sl = 1; @endphp
                                    @foreach($items as $item)
                                        <tr>
                                            <td class="text-center">{{ $sl++ }}</td>
                                            <td class="text-center">
                                                <input type="checkbox" class="check-single" value="{{ $item->id }}">
                                                <input type="hidden" name="product_id[]">
                                            </td>
                                            <td>{{ $item->category->name }}</td>
                                            <td class="text-center">{{ $item->sku }}</td>
                                            <td>{{ $item->name }}</td>
                                            <td width="150" class="text-right">{{ number_format($item->unit_price) }}</td>
                                            <td width="150">
                                                <input type="hidden" name="current_price[]" value="{{ $item->unit_price }}">
                                                <input type="number" name="sales_price[]" step="0.01" class="form-control text-right px-0" placeholder="Sales Value">
                                            </td>
                                        </tr>
                                    @endforeach
                                    </tbody>
                                </table>

                                {{-- $items->links() --}}
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-12 text-right">
                                <div class="form-error"></div> 
                                <button class="btn btn-primary submit-btn">Submit</button>
                            </div>
                        </div>
                    </form>                    
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('js')
<script>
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
</script>
@endpush