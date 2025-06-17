@extends('accounting.backend.layouts.master-layout')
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
.pagination{
    justify-content: center
}
.modal-90{
    max-width: 90%;
}
.animationLoading{
    height: 210px;
    margin: auto;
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
                <li class="active">GRN Expense Process</li>
                <li class="top-nav-btn">
                    {{--<a href="{{ route('pms.grn.grn-process.index') }}" class="btn btn-danger btn-sm"><i class="las la-arrow-left"></i> Back</a>--}}
                </li>
            </ul><!-- /.breadcrumb -->
        </div>

        <div class="page-content">
            <div class="card mb-3">
                <div class="card-header py-2">
                    <h3 class="card-title mb-0 font-weight-bold">GRN Expense Process List</h3>
                </div>
                <div class="card-body">
                    <div class="bg-aliceblue p-5 mt-1 mb-4">
                        <form method="get">
                            <div class="form-group row align-items-center mb-0">
                                <div class="col-lg-2">                                    
                                    <input class="form-control" type="date" name="fdt" value="{{ $fdt ?? '' }}" max="{{ date('Y-m-d') }}">
                                    <label class="custom-input-label">From Date</label>
                                </div>
                                <div class="col-lg-2">
                                    <input class="form-control" type="date" name="tdt" value="{{ $tdt ?? '' }}" max="{{ date('Y-m-d') }}">
                                    <label class="custom-input-label">To Date</label>
                                </div>
                                <div class="col-lg-2">
                                    <label class="custom-input-label">GRN Number</label>
                                    <input class="form-control" type="text" name="grn" value="{{ request()->has('grn') ? request()->grn : '' }}">
                                </div>
                                <div class="col-lg-2">
                                    <label class="custom-input-label">PO Number</label>
                                    <input class="form-control" type="text" name="po" value="{{ request()->has('po') ? request()->po : '' }}">
                                </div>
                                <div class="col-lg-2">
                                    <select name="unit_id" id="unit_id" class="form-control">
                                        <option value="">Select</option>
                                        @foreach($units as $unit)
                                        <option value="{{ $unit->hr_unit_id }}" @if($unit_id == $unit->hr_unit_id) selected @endif>{{ $unit->hr_unit_short_name }}</option>
                                        @endforeach
                                    </select>
                                    <label class="custom-input-label">Unit</label>
                                </div>
                                <div class="col-lg-2">
                                    <button type="button" class="btn btn-primary search">Search</button>
                                </div>
                            </div>    
                        </form>                        
                    </div>
                    
                    <div class="form-group row">
                        <div class="col-lg-12">
                            <table class="table table-bordered mb-0">
                                <thead>
                                    <tr class="text-center bg-primary">
                                        <th>Sl</th>
                                        <th>Unit</th>
                                        <th>Item</th>
                                        <th>Department</th>
                                        <th>Supplier</th>
                                        <th></th>
                                    </tr>
                                </thead>
                                <tbody>
                                @php 
                                $sl = 1; 
                                $page_number = request()->has('page') ? request()->page : 1;
                                @endphp
                                @foreach($qry as $kk => $ftc)
                                <tr>
                                    <td class="text-center sln">{{ ($page_number - 1) * 25 + ($sl++) }}</td>
                                    <td class="text-center">{{ $ftc->unit_name }}</td>
                                    <td>
                                        <table class='table table-bordered mb-0'>
                                        @foreach($ftc->items as $item)
                                        {{-- @if($item->inventory_account_id) --}}
                                        <tr>
                                            <td width="500">{{ $item->item_name }}</td>
                                            <td width="300">
                                                <a href="javascript:" onclick="getGrnItem('{{ $ftc->grn_id }}')">{{ $item->coa }}</a>
                                            </td>
                                            <!-- <td width="70" class="text-right">{{ $item->price }}</td> -->
                                        </tr>
                                        {{-- @endif --}}
                                        @endforeach    
                                        </table>                                    
                                    </td>
                                    <td width="200">{{ $ftc->dept }}</td>
                                    <td width="300">
                                        <strong>{{ $ftc->supplier }}</strong><br><small>{{ $ftc->grn_ref }}</small>
                                    </td>
                                    <td class="text-center">
                                        <label class="btn btn-sm bg-success" data-toggle="modal" data-target="#grn_issue_modal_{{$kk}}"><i class="fa fa-send"></i></label>

                                        <!-- <div class="modal fade2" id="grn_issue_modal_{{$kk}}" role="dialog" aria-labelledby="grn_issue_modalLabel" aria-hidden="true"> -->
                                        <div class="modal fade2" id="grn_issue_modal_{{$kk}}"data-focus="false" role="dialog" aria-hidden="true"> <!-- tabindex="-1"  -->
                                            <div class="modal-dialog modal-90" role="document">
                                                <div class="modal-content">
                                                    <div class="modal-header py-2 bg-lightblue align-items-center">
                                                        <h3 class="modal-title font-weight-bold" id="grn_issue_modalLabel">
                                                            <i class="fa fa-send"></i> GRN Expense Process
                                                        </h3>
                                                        <i class="fa fa-times-circle text-danger close fa-2x cursor-pointer opacity-1" data-dismiss="modal" aria-label="Close"></i>
                                                    </div>
                                                    <div class="modal-body p-5">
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
                                                                    <td class="font-weight-bold">GRN Ref</td>
                                                                    <td class="text-left">{{ $ftc->grn_ref }}</td>
                                                                    <td class="font-weight-bold"></td>
                                                                    <td class="text-left"></td>
                                                                </tr>
                                                                <tr>
                                                                    <td class="font-weight-bold">Supplier</td>
                                                                    <td class="text-left">{{ $ftc->supplier }}</td>
                                                                    <td class="font-weight-bold">Department</td>
                                                                    <td class="text-left">{{ $ftc->dept }}</td>
                                                                </tr>
                                                            </table>
                                                        </div>

                                                        <div class="row">
                                                            <div class="col-lg-12">
                                                                <div class="form-error"></div>
                                                            </div>
                                                        </div>

                                                        <div class="before-loader d-none">
                                                            <div class="panel">
                                                                <div class="panel-body mt-5">
                                                                    <div class="pageload report-section-fixed">
                                                                        <div class="animationLoading">
                                                                            <div id="container-loader">
                                                                                <div id="one"></div>
                                                                                <div id="two"></div>
                                                                                <div id="three"></div>
                                                                            </div>
                                                                            <div id="four"></div>
                                                                            <div id="five"></div>
                                                                            <div id="six"></div>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <form method="post" action="{{ url('accounting/grn-expense-process') }}" id="<?= uniqid();?>">@csrf
                                                            <div style="height: 400px; overflow-y: scroll;">
                                                                <input type="hidden" name="grn_reference_no" value="{{ $ftc->grn_ref }}">
                                                                <input type="hidden" name="grn_id" value="{{ $ftc->grn_id }}">
                                                                <input type="hidden" name="po_id" value="{{ $ftc->po_id }}">
                                                                <input type="hidden" name="unit_id" value="{{ $ftc->unit_id }}">
                                                                <div class="form-group row">
                                                                    <div class="col-lg-12">
                                                                        <table class="table table-bordered mt-3">
                                                                            <tr class="bg-lightblue font-weight-bold">
                                                                                <td>Cost Center</td>
                                                                                <td>Sub Cost Center</td>
                                                                                <td>Item</td>
                                                                                <td>Warehouse</td>
                                                                                <td>Ledger</td>
                                                                                <td>Debit</td>
                                                                                <td>Credit</td>
                                                                            </tr>
                                                                            @php $gross_price = 0; @endphp
                                                                            @foreach($ftc->items as $ldgr)
                                                                            {{-- @if($ldgr->inventory_account_id) --}}
                                                                            @php $gross_price += $ldgr->price; @endphp
                                                                            <tr class="get-sub-cost-center">
                                                                                <td rowspan="2">
                                                                                    <select name="cost_centre[]" class="form-control cost_center_id" required>
                                                                                        <option value="">Select</option>
                                                                                    @foreach($ftc->cost_centers as $cost_center)
                                                                                        <option value="{{ $cost_center->id }}">{{ $cost_center->name }}</option>
                                                                                    @endforeach
                                                                                    </select>
                                                                                </td>
                                                                                <td rowspan="2">
                                                                                    <select name="sub_cost_center_id[]" class="form-control sub_cost_center_id d-none">
                                                                                        <option value="">Select</option>
                                                                                    @foreach($ftc->cost_centers as $sub_cost_center)
                                                                                        @if($sub_cost_center->name != 'COMMON')
                                                                                        <option value="{{ $sub_cost_center->id }}">{{ $sub_cost_center->name }}</option>
                                                                                        @endif
                                                                                    @endforeach
                                                                                    </select>
                                                                                </td>
                                                                                <td rowspan="2" class="text-left">
                                                                                    {{ $ldgr->item_name }}
                                                                                </td>
                                                                                <td rowspan="2" class="text-left">
                                                                                    {{ $ldgr->warehouse }}
                                                                                </td> 
                                                                                <td>
                                                                                    <select name="dr_coa_id[]" class="form-control" required>
                                                                                    <option value="">Select</option>
                                                                                    @foreach($coa as $choa)
                                                                                        @if(count($choa['coacc']) > 0)
                                                                                        <optgroup label="[{{ $choa['code'] }}] {{ $choa['name'] }}">
                                                                                        @foreach($choa['coacc'] as $coac)
                                                                                        <option value="{{ $coac['id'] }}" @if($ldgr->expense_head_id == $coac['id']) selected @endif>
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
                                                                                    <input type="hidden" name="cr_coa_id[]" value="{{ $ldgr->coa_id }}">
                                                                                    <input type="hidden" name="amount[]" value="{{ $ldgr->price }}">
                                                                                    <input type="hidden" name="stock_in_id[]" value="{{ $ldgr->stock_in_id }}">
                                                                                </td>
                                                                                <td class="text-right"></td>
                                                                                <td class="text-right">{{ $ldgr->price }}</td>
                                                                            </tr>
                                                                            {{-- @endif --}}
                                                                            @endforeach
                                                                            <tr class="bg-lightblue">
                                                                                <td></td>
                                                                                <td></td>
                                                                                <td></td>
                                                                                <td class="font-weight-bold">Total</td>
                                                                                <td class="text-right font-weight-bold">
                                                                                    {{ $gross_price }}
                                                                                </td>
                                                                                <td class="text-right font-weight-bold">
                                                                                    {{ $gross_price }}
                                                                                </td>
                                                                            </tr>
                                                                        </table>
                                                                    </div>
                                                                </div>
                                                            </div>

                                                            <div class="form-group row mb-0 mt-2">
                                                                <div class="col-md-12">
                                                                    <textarea class="form-control" name="notes" placeholder="Notes"></textarea>
                                                                </div>
                                                            </div>

                                                            <div class="form-group row mb-0 mt-2">
                                                                <div class="col-md-12 text-right">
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
                    <div class="form-group row mb-0">
                        <div class="col-lg-12 text-center">{!! $links !!}</div>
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
@endsection
@section('page-script')
<script src="{{ asset('assets/js/simple-print.min.js') }}"></script>
<script>
$(function(){
    $(".sub_cost_center_id").next(".select2-container").addClass("d-none");
    $('select').selectpicker();
});

$(document).on('click','#printBtn',function()
{
    var base_url = window.location.origin;
    var print = new SimplePrint({
        styles: [base_url + "/assets/css/bootstrap-5-2-0.css", base_url + "/assets/css/print/finance/journal.css"],
    });

    print.render(document.getElementById("printArea"));
});

$(".modal").on('hide.bs.modal', function(){
    $(this).find('form').trigger('reset');
    $('select').selectpicker();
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
        content: "url:{{ url('accounting/entries') }}/"+id+"?source",
        animation: 'scale',
        columnClass: 'medium',
        closeAnimation: 'scale',
        backgroundDismiss: true,
    });
}

$(document).on("change", ".cost_center_id", function(){
    var txt = $("option:selected", this).text();
    var idn = $(this).parents('.get-sub-cost-center');
    if(txt == 'COMMON'){
        idn.find(".sub_cost_center_id").removeClass("d-none");
        idn.find(".sub_cost_center_id").next('.select2-container').removeClass("d-none");
    } else {
        idn.find(".sub_cost_center_id").addClass("d-none");
        idn.find(".sub_cost_center_id").next('.select2-container').addClass("d-none");
        idn.find(".sub_cost_center_id").val('').change();
    }
});

$(document).on("click", ".search", function(){
    var data = $(this).parents('form').serialize();
    window.location = "{{ url('accounting/grn-expense-process') }}?"+data;
});

function purchaseOrderDetails(element) {
    $.ajax({
        url: element.attr('data-src'),
        type: 'get',
        dataType: 'json',
        data: '',
    })
    .done(function(response) {
        if (response.result=='success') {
            $('#POdetailsModel').find('#body').html(response.body);
            $('#POdetailsModel').find('.modal-title').html(`Purchase Order Details`);
            $('#POdetailsModel').modal('show');
        }
    })
    .fail(function(response){
        notify('Something went wrong!','error');
    });
}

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
    var btn_sts = ts.find(".submit-btn");
    var modal = ts.parents('.modal');
    $.ajax({
        url: ts.attr("action"),
        method: "post",
        data: formData,
        cache: false,
        processData: false,
        contentType: false,
        beforeSend: function(){
            ts.addClass('d-none');
            modal.find('.before-loader').removeClass('d-none');
            btn_sts.prop("disabled", true);
        },
        success: function (rsp) {
            console.log(rsp);
            if(rsp.status == 'success'){
                modal.find('.before-loader').addClass('d-none');
                var rsp_msg = rsp.message;
                // if(rsp.entry){
                //     var codes = "'"+rsp.entry.id+"::"+rsp.entry.code+"'";
                //     console.log(codes);
                //     rsp_msg += " Journal Code: <label onclick='getShortDetails("+codes+")' class='text-primary cursor-pointer'>"+ rsp.entry.code + "</label>";
                // }
                modal.find(".form-error").html("<h3><i class='fa fa-check'></i> "+ rsp_msg +"</h3>");
                setTimeout(function(){
                    modal.modal('hide');
                    ts.parents('tr').remove(); 
                    btn_sts.prop("disabled", false);                    
                    $('.sln').each(function(i){
                        $(this).text(++i);
                    });
                }, 2000);
            } else {
                ts.removeClass('d-none');
                modal.find('.before-loader').addClass('d-none');
                modal.find(".form-error").html("<h3 class='text-danger'><i class='fa fa-warning'></i> "+ rsp.message +"</h3>");
                btn_sts.prop("disabled", false);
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
            ts.removeClass('d-none');
            modal.find('.before-loader').addClass('d-none');
            modal.find(".form-error").html("<h3 class='text-danger'><i class='fa fa-warning'></i> "+ msg +"</h3>");
            btn_sts.prop("disabled", false);
        }
    });
});

// function getShortDetails(element) {
//     console.log(element);
//     var el = element.split('::');
//     $.dialog({
//         title: "Journal Voucher #"+(el[1]),
//         content: "url:{{ url('accounting/entries') }}/"+(el[0])+"?short-details",
//         animation: 'scale',
//         columnClass: 'col-md-12',
//         closeAnimation: 'scale',
//         backgroundDismiss: true
//     });
// }

var fullUrl = "<?= url()->full(); ?>";
var fullUrl2 = fullUrl.split("?");
var baseUrl = "<?= url('/'); ?>";
var getPage = "<?=isset($_GET['page']) ? $_GET['page'] : ''?>";
var str3 = "page";
$(".pagination .page-link").each(function(){
	var href = fullUrl2[0];
  var str2 = "?";
  var setUrl = "";
  var page_no = isNaN($(this).text()) ? 2 : parseFloat($(this).text());
  if(fullUrl.indexOf(str2) != -1){
    var fullUrl4 = fullUrl2[1];
    if(fullUrl4.indexOf(str3) != -1){
      if(getPage){
        if($(this).attr("rel") == 'next'){
          page_no = parseFloat(getPage) + 1;
        } else if($(this).attr("rel") == 'prev'){
          page_no = parseFloat(getPage) - 1;
        }
        //console.log('1: '+"&page="+getPage);
          var fullUrl3 = fullUrl4.replace("page="+getPage, "page="+page_no);
        setUrl = href + "?" + fullUrl3;
        //console.log('2: '+"&page="+page_no);
      }
    } else {
      setUrl = fullUrl + "&page="+page_no;
    }
    $(this).attr("href", setUrl);
  }
});
</script>
@endsection