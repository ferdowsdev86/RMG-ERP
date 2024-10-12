@extends('pms.backend.layouts.master-layout')
@section('title', config('app.name', 'laravel'). ' | '.$title)
@section('page-css')
<style type="text/css">
.list-unstyled .ratings {
    display: none;
}    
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
    background: rgb(0, 0, 0, 0.5);
}
.modal-backdrop {
  z-index: -1;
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
                <li>
                    <a href="#">PMS</a>
                </li>
                <li class="active">{{__($title)}}</li>
                <li class="top-nav-btn">
                    {{--<a href="{{ route('pms.grn.grn-process.index') }}" class="btn btn-danger btn-sm"><i class="las la-arrow-left"></i> Back</a>--}}
                </li>
            </ul><!-- /.breadcrumb -->
        </div>

        <div class="page-content">
            <div class="card mb-3">
                <div class="card-header py-2">
                    <h3 class="card-title mb-0 font-weight-bold">GRN List</h3>
                </div>
                <div class="card-body">
                    <div class="form-group row">
                        <div class="col-lg-12">
                            <table class="table table-bordered mb-0 dataTable">
                                <thead>
                                    <tr class="text-center bg-primary">
                                        <th>Sl</th>
                                        <!-- <th>Requisition Ref No</th> -->
                                        <th>Item</th>
                                        <th>Department</th>
                                        <th>Supplier</th>
                                        <th></th>
                                    </tr>
                                </thead>
                                <tbody>
                                @php $sl = 1; @endphp
                                @foreach($qry as $kk => $ftc)
                                <tr>
                                    <td class="text-center sln">{{ $sl++ }}</td>
                                    <!-- <td width="200">{{ $ftc->req_ref }}</td> -->
                                    <td>
                                        <table class='table table-bordered mb-0'>
                                        @foreach($ftc->items as $item)
                                        <tr>
                                            <td width="500">{{ $item->item_name }}</td>
                                            <td width="300">
                                                <a href="javascript:" onclick="getGrnItem('{{ $ftc->grn_id }}')">{{ $item->coa }}</a>
                                            </td>
                                            <!-- <td width="70" class="text-right">{{ $item->price }}</td> -->
                                        </tr>
                                        @endforeach    
                                        </table>                                    
                                    </td>
                                    <td width="200">{{ $ftc->dept }}</td>
                                    <td width="300">{{ $ftc->supplier }}</td>
                                    <td class="text-center">
                                        <label data-price="{{ number_format($ftc->gross_price) }}" data-unit-id="{{ $ftc->unit_id }}" class="btn btn-sm bg-success grn_issue_modal"><i class="fa fa-send"></i></label>

                                        <div class="modal fade2" id="grn_issue_modal_{{$kk}}" role="dialog" aria-labelledby="grn_issue_modalLabel" aria-hidden="true" style="margin-top: 5rem !important;">
                                            <div class="modal-dialog modal-xl" role="document">
                                                <div class="modal-content">
                                                    <div class="modal-header py-2 bg-lightblue align-items-center">
                                                        <h3 class="modal-title font-weight-bold" id="grn_issue_modalLabel">
                                                            <i class="fa fa-send"></i> GRN Issue
                                                        </h3>
                                                        <i class="fa fa-times-circle text-danger close fa-2x cursor-pointer opacity-1" data-dismiss="modal" aria-label="Close"></i>
                                                    </div>
                                                    <div class="modal-body mloader"></div>
                                                    <div class="modal-body cont p-5 d-none">
                                                        <form method="post" action="{{ url('accounting/grn-issue') }}" id="<?= uniqid();?>">@csrf 
                                                            <input type="hidden" name="grn_reference_no" value="{{ $ftc->grn_reference_no }}">
                                                            <input type="hidden" name="grn_id" value="{{ $ftc->grn_id }}">
                                                            <input type="hidden" name="po_id" value="{{ $ftc->po_id }}">
                                                            <input type="hidden" name="unit_id" value="{{ $ftc->unit_id }}">
                                                            <div class="bg-aliceblue">
                                                                <table class="table table-bordered">
                                                                    <tr>
                                                                        <td class="font-weight-bold">GRN Date</td>
                                                                        <td class="text-left">{{ $ftc->grn_date }}</td>
                                                                        <td class="font-weight-bold">PO Reference</td>
                                                                        <td class="text-left">
                                                                            <a href="javascript:void(0)" onclick="purchaseOrderDetails($(this))" data-src="{{ route('pms.purchase.order-list.show', (isset($ftc->po_id) ? $ftc->po_id : 0 )) }}" data-title="Purchase Order Details">
                                                                                {{ $ftc->po_ref_no }}
                                                                            </a>
                                                                        </td>
                                                                    </tr>
                                                                    <tr>
                                                                        <td class="font-weight-bold">Supplier</td>
                                                                        <td class="text-left">{{ $ftc->supplier }}</td>
                                                                        <td class="font-weight-bold">Department</td>
                                                                        <td class="text-left">{{ $ftc->dept }}</td>
                                                                    </tr>
                                                                </table>
                                                            </div>
                                                            <div class="form-group row">
                                                                <div class="col-lg-12">
                                                                    <table class="table table-bordered mt-3">
                                                                        <tr class="bg-lightblue font-weight-bold">
                                                                            <td>Cost Center</td>
                                                                            <td>Sub Cost Center</td>
                                                                            <td>Item</td>
                                                                            <td>Ledger</td>
                                                                            <td>Debit</td>
                                                                            <td>Credit</td>
                                                                        </tr>
                                                                        @foreach($ftc->items as $ldgr)
                                                                        <tr>
                                                                            <td rowspan="2">
                                                                                <select name="cost_centre[]" class="form-control cost_center_id"></select>
                                                                            </td>
                                                                            <td rowspan="2">
                                                                                <select name="sub_cost_center_id[]" class="form-control sub_cost_center_id d-none"></select>
                                                                            </td>
                                                                            <td rowspan="2" class="text-left">{{ $ldgr->item_name }}</td> 
                                                                            <td>
                                                                                <select name="dr_coa_id[]" class="form-control select2">
                                                                                @foreach($coa as $choa)
                                                                                    @if(count($choa['coacc']) > 0)
                                                                                    <optgroup label="[{{ $choa['code'] }}] {{ $choa['name'] }}">
                                                                                    @foreach($choa['coacc'] as $coac)
                                                                                    <option value="{{ $coac['id'] }}">
                                                                                        &nbsp;&nbsp;&nbsp;[{{ $coac['code'] }}] {{ $coac['name'] }}
                                                                                    </option>
                                                                                    @endforeach
                                                                                    </optgroup>
                                                                                    @endif
                                                                                @endforeach
                                                                                </select>
                                                                            </td>
                                                                            <td class="text-right">{{ $ldgr->price }}</td>
                                                                            <td class="text-right"></td>
                                                                        </tr>
                                                                        <tr>
                                                                            <td class="text-right font-weight-bold">
                                                                                {{ $ldgr->coa ? '['.$ldgr->coa_code.'] '. $ldgr->coa : '-' }}
                                                                                <input type="hidden" name="cr_coa_name[]" value="{{ $ldgr->coa }}">
                                                                                <input type="hidden" name="cr_coa_id[]" value="{{ $ldgr->coa_id }}">
                                                                                <input type="hidden" name="amount[]" value="{{ $ldgr->price }}">
                                                                                <input type="hidden" name="item_name[]" value="{{ $ldgr->item_name }}">
                                                                                <input type="hidden" name="item_id[]" value="{{ $ldgr->item_id }}">
                                                                                <input type="hidden" name="good_rcv_item_id[]" value="{{ $ldgr->good_rcv_item_id }}">
                                                                            </td>
                                                                            <td class="text-right"></td>
                                                                            <td class="text-right">{{ $ldgr->price }}</td>
                                                                        </tr>
                                                                        @endforeach
                                                                        <tr class="bg-lightblue">
                                                                            <td></td>
                                                                            <td></td>
                                                                            <td></td>
                                                                            <td class="font-weight-bold">Total</td>
                                                                            <td class="text-right font-weight-bold">
                                                                                {{ $ftc->gross_price }}
                                                                            </td>
                                                                            <td class="text-right font-weight-bold">
                                                                                {{ $ftc->gross_price }}
                                                                            </td>
                                                                        </tr>
                                                                    </table>
                                                                </div>
                                                            </div>

                                                            <div class="form-group row mb-0 mt-4 text-right">
                                                                <div class="col-md-10 form-error"></div>
                                                                <div class="col-md-2">
                                                                    <button class="btn btn-primary submit-btn">Submit</button>
                                                                </div>
                                                            </div>
                                                        </form>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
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
</div>

<div class="modal" id="POdetailsModel">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title">Purchase Order</h4>
                <button type="button" class="close" data-dismiss="modal">&times;</button>
            </div>
            <div class="modal-body" id="body">

            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-danger" data-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>

{{--
<div class="modal fade2" id="grn_issue_modal" role="dialog" aria-labelledby="grn_issue_modalLabel" aria-hidden="true">
  <div class="modal-dialog modal-xl" role="document">
    <div class="modal-content">
        <div class="modal-header py-2 bg-lightblue align-items-center">
            <h3 class="modal-title font-weight-bold" id="grn_issue_modalLabel">
                <i class="fa fa-send"></i> GRN Issue
            </h3>
            <i class="fa fa-times-circle text-danger close fa-2x cursor-pointer opacity-1" data-dismiss="modal" aria-label="Close"></i>
        </div>
      <div class="modal-body mloader"></div>
      <div class="modal-body cont p-5 d-none">
        <form method="post" action="{{ url('accounting/grn-issue') }}" id="<?= uniqid();?>">
            <div class="form-group row mb-4">
                <div class="col-md-6">
                    <div id="cost_centers">
                        <select name="cost_centre" id="cost_center_id" class="form-control cost_center_id"></select>
                        <label class="custom-input-label"><strong>Cost Center</strong></label>
                    </div>
                </div>
                <div class="col-md-6 sub-cost-center-toggle d-none">
                    <div id="sub_cost_centers">
                        <select name="sub_cost_center_id" id="sub_cost_center_id" class="form-control sub_cost_center_id"></select>
                        <label for="sub_cost_center_id" class="custom-input-label"><strong>Sub Cost Center</strong></label>
                    </div>
                </div>
            </div>
            <div class="bg-aliceblue p-4">
                <div class="form-group row mb-4">
                    <div class="col-lg-9">
                        <select name="dr_coa_id" class="form-control select2">{!! $coa !!}</select>
                        <label class="custom-input-label"><strong>Debit Ledger</strong></label>
                    </div>
                    <div class="col-lg-3">
                        <input type="text" class="ledger_amount form-control bg-white text-right" readonly disabled>
                    </div>
                </div>
                <div class="form-group row mb-0">
                    <div class="col-lg-1"></div>
                    <div class="col-lg-8 ml-auto">
                        <input type="hidden" name="cr_coa_id" class="credit_ledger">
                        <input type="text" id="credit_ledger" class="form-control pl-5 bg-white" readonly disabled>
                        <label class="custom-input-label"><strong>Credit Ledger</strong></label>
                    </div>
                    <div class="col-lg-3">
                        <input type="text" class="ledger_amount form-control bg-white text-right" readonly disabled>
                    </div>
                </div>
            </div>
            <div class="form-group row mb-0 mt-4 text-right">
                <div class="col-md-12">
                    <button class="btn btn-primary btn-submit">Submit</button>
                </div>
            </div>
        </form>
      </div>
    </div>
  </div>
</div> --}}
@endsection
@section('page-script')
<script>
$(function(){
    $(".dataTable").dataTable({
        lengthMenu: [50, 250, 1000, 'all']
    });

    $(".sub_cost_center_id").next(".select2-container").addClass("d-none");
});

$(".modal").on('hide.bs.modal', function(){
    $(this).find('form').trigger('reset');
});

function showGRNPODetails(element) {
    var modalTitle = element.attr('data-title');
    $.ajax({
        url: element.attr('data-src'),
        type: 'get',
        dataType: 'json',
        data: '',
    })
    .done(function(response) {
        if (response.result=='success') {
            $('#POdetailsModel').find('#body').html(response.body);
            $('#POdetailsModel').find('.modal-title').html(modalTitle);
            $('#POdetailsModel').modal('show');
        }
    })
    .fail(function(response){
        notify('Something went wrong!','error');
    });
}

function getGrnItem(grn_id){
    $.ajax({
        url: "{{url('pms/grn-item')}}/"+grn_id,
        type: 'GET'
    })
    .done(function(response) {
        if(response.status === 'success')
        {
            $.dialog({
                title: "Journal Voucher #"+response.value.code,
                content: "url:{{ url('accounting/entries') }}/"+response.value.id+"?short-details",
                animation: 'scale',
                columnClass: 'col-md-12',
                closeAnimation: 'scale',
                backgroundDismiss: true
            });
        }else{
            $.notify(response.message,response.status);
        }

    })
    .fail(function(response){
        notify('Something went wrong!','error');
    });
}

function ShowTransactionSource(id) {
    $.dialog({
        title: 'Transaction Source',
        content: 'url:{{ url('accounting/entries') }}/'+id+'?source',
        animation: 'scale',
        columnClass: 'medium',
        closeAnimation: 'scale',
        backgroundDismiss: true,
    });
}

$(document).on("change", ".cost_center_id", function(){
    var txt = $("option:selected", this).text();
    var idn = $(this).parents('tr');
    if(txt == 'COMMON'){
        idn.find(".sub_cost_center_id").removeClass("d-none");
        idn.find(".sub_cost_center_id").next('.select2-container').removeClass("d-none");
    } else {
        idn.find(".sub_cost_center_id").addClass("d-none");
        idn.find(".sub_cost_center_id").next('.select2-container').addClass("d-none");
        idn.find(".sub_cost_center_id").val('').change();
    }
});

$(document).on("click", ".grn_issue_modal", function(){
    //$("#grn_issue_modal .modal-body.cont").addClass('d-none');
    var val = $(this).data('unit-id');
    var idn = $(this);
    console.log(val);
    $.ajax({
        url: "{{ url('accounting/get-cost-centers') }}",
        type: "post",
        data: {
            unit_ids: [val]
        },
        beforeSend: function(){
            idn.parent('td').find('.modal').modal('show');
            idn.parent('td').find('.modal .modal-body.mloader').html(loaderContent).removeClass('d-none');
        },
        success: function(rsp){
            console.log(rsp);
            var cost_centers_html = '<option value="">Select</option>';
            $(rsp).each(function(){
                cost_centers_html += '<option value="'+this+'">'+ this +'</option>';
            });

            $(".cost_center_id, .sub_cost_center_id").html(cost_centers_html);
            $(".cost_center_id").append('<option value="COMMON">COMMON</option>');
            idn.parent('td').find(".modal .modal-body.cont").removeClass('d-none');
            idn.parent('td').find(".modal .modal-body.mloader").addClass('d-none');

            // $("#credit_ledger").val(idn.data('cr-ledger'));
            // $(".credit_ledger").val(idn.data('cr-ledger-id'));
            // $(".ledger_amount").val(idn.data('price'));

            // var cont = idn.next('div').html();
            // cont += 
            // '<div class="form-group row mb-0 mt-4 text-right">\
            //     <div class="col-md-12">\
            //         <button class="btn btn-primary btn-submit">Submit</button>\
            //     </div>\
            // </div>';
            //idn.parent('td').find('.modal .modal-body.cont').html(cont);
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
            ts.find(".submit-btn").prop("disabled", true).html("<i class='fa fa-spin fa-spinner'></i>");
        },
        success: function (rsp) {
            console.log(rsp);
            if(rsp.status == 'success'){
                $(".form-error").html("<div class='text-success'><i class='fa fa-check'></i> "+ rsp.message +"</div>");
                ts.find(".submit-btn").prop("disabled", true).html("<i class='fa fa-check'></i>");
                setTimeout(function(){
                    ts.parents('.modal').modal('hide');
                    ts.parents('tr').remove();

                    $('.sln').each(function(i){
                        $(this).text(++i);
                    });

                }, 2500);
            } else {
                $(".form-error").html("<div class='text-danger'><i class='fa fa-warning'></i> "+ rsp.message +"</div>");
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
            $(".form-error").html("<div class='text-danger'><i class='fa fa-warning'></i> "+ msg +"</div>");
            ts.find(".submit-btn").prop("disabled", false).html(btn_txt);
        }
    });
});
</script>
@endsection