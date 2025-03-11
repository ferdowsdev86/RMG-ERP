@extends('accounting.backend.layouts.master-layout')

@section('title', config('app.name', 'laravel'). ' | '.$title)

@section('main-content')
<!-- WRAPPER CONTENT ----------------------------------------------------------------------------->
<div class="main-content">
    <div class="main-content-inner">
        <div class="breadcrumbs ace-save-state" id="breadcrumbs">
            <ul class="breadcrumb">
                <li>
                    <i class="ace-icon fa fa-home home-icon"></i>
                    <a href="{{  url('accounting') }}">{{ __('Home') }}</a>
                </li>
                <li class="active">Accounts</li>
                <li class="active">{{__($title)}}</li>
                <li class="top-nav-btn">
                    <a href="{{url('accounting/iou-list')}}" class="btn btn-danger btn-sm"><i class="las la-arrow-left"></i> Back</a>
                </li>
            </ul>
        </div>

        <div class="page-content">
            <div class="panel panel-info mt-3">
                <div class="panel-boby p-3">
                    <form id="store_or_update_form">
                        <div class="form-group row mb-2">
                            <div class="col-md-8">
                                <div class="form-group row mb-2">
                                    <div class="col-md-3">
                                        <div class="form-group has-float-label has-required">
                                            <label for="iou_date">IOU Reference</label>
                                            <input type="text" value="{{$iou_data->iou_code}}" class="form-control bg-white" readonly>
                                            <input type="hidden" value="{{$iou_data->id}}" name="update_id" id="update_id" class="form-control">
                                            {{-- <input type="hidden" name="total_rcvd_amount" value="{{$iou_data->total_amount}}"> --}}
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="form-group has-float-label has-required">
                                            <label for="iou_date">Unit</label>
                                            <input type="text" value="{{$iou_data->unit->hr_unit_name}}" class="form-control bg-white" readonly>
                                            {{-- <input type="hidden" value="{{accountDefaultSettings()['cash_in_hand_account']}}" name="cr_coa_id" id="cr_coa_id" class="form-control">
                                            <input type="hidden" name="total_rcvd_amount" value="{{$iou_data->total_amount}}"> --}}
                                        </div>
                                    </div>
                                    <div class="col-md-5">
                                        <div class="form-group has-float-label has-required select-search-group">
                                            <input type="hidden" name="employee_id" id="employee_id" value="{{$iou_data->employee_id}}">
                                            @if($iou_data->iou_category == 1)
                                            <input type="text" readonly class="form-control bg-white" value="{{ $iou_data->name.' - '.$iou_data->associate_id}}">
                                            <input type="hidden" name="dr_coa_id" id="dr_coa_id" value="{{$receving_coa->id}}">
                                            
                                            @else
                                            <input type="text" readonly class="form-control bg-white" value="{{ $iou_data->receiver->name.' - '.$iou_data->receiver->associate_id}}">
                                            <input type="hidden" name="dr_coa_id" id="dr_coa_id" value="{{$receving_coa->id}}">
                                            @endif
                                            <label for="cost_centre_id">Employee</label>
                                        </div>
                                    </div>
                                </div>
                                <div class="form-group row mb-2">
                                    <div class="col-md-3">
                                        <div class="form-group has-float-label has-required select-search-group">
                                            <select name="pcr_id" id="pcr_id" class="form-control">
                                                @if(isset($currencyTypes[0]))
                                                @foreach($currencyTypes as $key => $currencyType)
                                                <optgroup label="{{ $currencyType->name }}">
                                                    @if($currencyType->currencies->count() > 0)
                                                    @foreach($currencyType->currencies as $key => $currency)
                                                        <option value="{{ $currency->id }}" {{ $accountDefaultSettings['currency_id'] == $currency->id ? 'selected' : '' }}>&nbsp;&nbsp;{{ $currency->name }} ({{ $currency->code }}&nbsp;|&nbsp;{{ $currency->symbol }})</option>
                                                    @endforeach
                                                    @endif
                                                </optgroup>
                                                @endforeach
                                                @endif
                                            </select>
                                            <label for="pcr_id">{{ __('Currency') }}</label>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="form-group has-float-label has-required">
                                            <input type="datetime-local" name="approved_date" id="approved_date" value="{{ old('datetime', date('Y-m-d H:i:s')) }}" min="{{ $fiscalYear->start }}" max="{{ $fiscalYear->end }}" class="form-control rounded">
                                            <label for="approved_date">{{ __('Date & Time') }}</label>
                                        </div>
                                    </div>
                                    <div class="col-md-5">
                                        <div class="form-group has-float-label has-required select-search-group">
                                            <select name="fy_id" id="fy_id" class="form-control">
                                                <option value="{{ $fiscalYear->id }}">{{ $fiscalYear->title }}&nbsp;|&nbsp;{{ date('d-M-y', strtotime($fiscalYear->start)).' to '.date('d-M-y', strtotime($fiscalYear->end)) }})</option>
                                            </select>
                                            <label for="fy_id">{{ __('Fiscal Year') }}</label>
                                        </div>
                                    </div>
                                </div>
                                <div class="form-group row mb-2">
                                    <div class="col-md-3">
                                        <div class="form-group has-float-label select-search-group">
                                            <select name="payment_type" id="payment_type" class="form-control">
                                                <option value="cash">Cash</option>
                                                <option value="cheque">Cheque</option>
                                            </select>
                                            <label for="payment_type">Payment Type</label>
                                        </div>
                                    </div>
                                    <div class="col-md-4 bank-cheque-selection d-none">
                                        @foreach($cash_ledgers as $cash_ledger)
                                            @php
                                            $coas = json_decode($cash_ledger->coas);
                                            @endphp
                                            @foreach($coas as $coa)
                                                @if($iou_data->unit->hr_unit_id == $coa->unit_id)
                                                    <input type="hidden" value="{{ $coa->id }}" name="cash_ledger" id="cash_ledger">
                                                @endif
                                            @endforeach
                                        @endforeach
                                        <div class="form-group has-float-label select-search-group">
                                            <select name="bank_id" id="bank_id" class="form-control">
                                                <option value="">Select</option>
                                                @foreach($banks as $bank)
                                                <option value="{{ $bank->id }}">{{ $bank->bank }}</option>
                                                @endforeach
                                            </select>
                                            <label for="bank_id">Select Bank</label>
                                        </div>
                                        <strong class="cheque_number"></strong>
                                        <input type="hidden" name="cheque_number" id="cheque_number">
                                    </div>
                                    <div class="col-md-5 bank-cheque-selection d-none">
                                        <div class="form-group has-float-label select-search-group">
                                            <select name="cheque_type" id="cheque_type" class="form-control">
                                                <option value="cash">Cash</option>
                                                <option value="cheque">A/C Payee</option>
                                            </select>
                                            <label for="cheque_type">Cheque Type</label>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="col-md-12">
                                    <div class="form-group has-float-label">
                                        <label for="narration">Narration</label>
                                        <textarea name="narration" id="narration" class="form-control" style="height:100px;">{{$iou_data->narration}}</textarea>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="form-group row">
                            <div class="col-md-12">
                                @if($iou_data->iou_category == 1)
                                <table class="table table-bordered table-sm">
                                    <thead>
                                        <th class="text-center bg-primary text-white">ID No</th>
                                        <th class="text-center bg-primary text-white">Name</th>
                                        <th class="text-center bg-primary text-white">Department</th>
                                        <th class="text-center bg-primary text-white">Designation</th>
                                        <th class="text-center bg-primary text-white">Amount</th>
                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td class="text-center">{{ $iou_data->associate_id??null }}</td>
                                            <td class="text-center">{{ $iou_data->name??null }}</td>
                                            <td class="text-center">{{ $iou_data->department??null }}</td>
                                            <td class="text-center">{{ $iou_data->designation??null }}</td>
                                            <td class="text-center">{{ $iou_data->total_amount??0 }}</td>
                                        </tr>
                                        <tr>
                                            <td class="text-right" colspan="4"><b>Total</b></td>
                                            <td class="text-right">
                                                <input type="text" class="form-control text-right" name="total_amount" id="total_amount" readonly value="{{$iou_data->total_amount}}">
                                            </td>
                                        </tr>
                                        <tr>
                                            <td class="text-right" colspan="4"><b>Paid</b></td>
                                            <td class="text-right">
                                                <input type="text" class="form-control text-right" name="paid_amount" id="paid_amount" readonly value="{{$iou_data->paid_amount ?? 0}}">
                                            </td>
                                        </tr>
                                        <tr>
                                            <td class="text-right" colspan="4"><b>Payable</b></td>
                                            <td class="text-right">
                                                <input type="text" class="form-control text-right" onkeyup="calculateDue()" name="payable_amount" id="payable_amount" value="{{$iou_data->total_amount - ($iou_data->paid_amount ?? 0)}}">
                                            </td>
                                        </tr>
                                        <tr>
                                            <td class="text-right" colspan="4"><b>Due</b></td>
                                            <td class="text-right">
                                                <input type="text" class="form-control text-right" name="due_amount" id="due_amount" readonly value="0">
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                                @else
                                <table class="table table-bordered table-sm">
                                    <thead>
                                        <th class="text-center bg-primary text-white">SL</th>
                                        <th class="text-center bg-primary text-white">IJO Reference</th>
                                        <th class="text-center bg-primary text-white">IJO Date</th>
                                        <th class="text-center bg-primary text-white">Amount</th>
                                    </thead>
                                    <tbody>
                                        @if (!$iou_data->po->isEmpty())
                                            @php
                                                $total_qty = 0;
                                            @endphp
                                            @foreach ($iou_data->po as $key => $value)
                                                <tr>
                                                    <td class="text-center">{{$key+1}}</td>
                                                    <td class="text-center">{{$value->reference_no}}</td>
                                                    <td class="text-center">{{$value->po_date}}</td>
                                                    <td class="text-right">{{$value->pivot->amount}}</td>
                                                </tr>
                                                @php
                                                    $total_qty += $value->pivot->qty;
                                                @endphp
                                            @endforeach
                                            <tr>
                                                <td class="text-right" colspan="3"><b>Total</b></td>
                                                <td class="text-right">
                                                    <input type="text" class="form-control text-right" name="total_amount" id="total_amount" readonly value="{{$iou_data->total_amount}}">
                                                </td>
                                            </tr>
                                            <tr>
                                                <td class="text-right" colspan="3"><b>Paid</b></td>
                                                <td class="text-right">
                                                    <input type="text" class="form-control text-right" name="paid_amount" id="paid_amount" readonly value="{{$iou_data->paid_amount ?? 0}}">
                                                </td>
                                            </tr>
                                            <tr>
                                                <td class="text-right" colspan="3"><b>Payable</b></td>
                                                <td class="text-right">
                                                    <input type="text" class="form-control text-right" onkeyup="calculateDue()" name="payable_amount" id="payable_amount" value="{{$iou_data->total_amount - ($iou_data->paid_amount ?? 0)}}">
                                                </td>
                                            </tr>
                                            <tr>
                                                <td class="text-right" colspan="3"><b>Due</b></td>
                                                <td class="text-right">
                                                    <input type="text" class="form-control text-right" name="due_amount" id="due_amount" readonly value="0">
                                                </td>
                                            </tr>
                                        @endif
                                    </tbody>
                                </table>
                                @endif
                            </div>

                            <div class="col-md-12 mt-5 text-right">
                                <button type="button" class="btn btn-primary rounded" id="save-btn" onclick="store_data()"><i class="fa fa-floppy-o"></i> Save</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('page-script')
<script>
function store_data(){
    let flag = true;

    if(!$('#pcr_id').val())
    {
        $.notify("Currency is required!","error");
        flag = false;
    }
    if(!$('#approved_date').val())
    {
        $.notify("Date & Time is required!","error");
        flag = false;
    }
    if(!$('#cash_ledger').val())
    {
        $.notify("Cash Ledger is required!","error");
        $("#cash_ledger").focus();
        flag = false;
    }
    if(!$('#fy_id').val())
    {
        $.notify("Fiscal year is required!","error");
        flag = false;
    }
    if(!$('#payable_amount').val() || parseFloat($('#payable_amount').val()) <= 0)
    {
        $.notify("Payable amount is required!","error");
        flag = false;
    }
    // if(!$('#cost_center_id').val())
    // {
    //     $.notify("Cost center is required!","error");
    //     flag = false;
    // }
    if(!$('#dr_coa_id').val())
    {
        $.notify("Debit Ledger is required!","error");
        flag = false;
    }
    // if(!$('#cr_coa_id').val())
    // {
    //     $.notify("Credit Ledger is required!","error");
    //     flag = false;
    // }
    if(flag){
        let form = document.getElementById('store_or_update_form');
        let formData = new FormData(form);
        let url = "{{url('accounting/iou-update')}}";
        $.ajax({
            url: url,
            type: "POST",
            data: formData,
            dataType: "JSON",
            contentType: false,
            processData: false,
            cache: false,
            beforeSend: function(){
                $('#save-btn i').removeClass('fa-floppy-o');
                $('#save-btn i').addClass('fa-spinner fa-spin');
                $('#save-btn').prop('disabled', true);
            },
            complete: function(){
                $('#save-btn i').removeClass('fa-spinner fa-spin');
                $('#save-btn i').addClass('fa-floppy-o');

            },
            success: function (data) {
                $('#save-btn').prop('disabled', false);
                $.notify(data.message,data.status);
                if (data.status == 'success') {
                    window.location.replace("{{ url('accounting/iou-list') }}");
                }

            },
            error: function (xhr, ajaxOption, thrownError) {
                console.log(thrownError + '\r\n' + xhr.statusText + '\r\n' + xhr.responseText);
            }
        });
    }

}

function calculateDue()
{
    let [total_amount,paid_amount,payable_amount] = [0,0,0];
    total_amount = $('#total_amount').val();
    paid_amount = $('#paid_amount').val();
    payable_amount = $('#payable_amount').val() || 0;
    if(parseFloat(payable_amount) > (parseFloat(total_amount) - parseFloat(paid_amount)))
    {
        $('#payable_amount').val(parseFloat(total_amount) - parseFloat(paid_amount));
        payable_amount = $('#payable_amount').val();
        $.notify("Payable amount can't be greater then total amount","error");
    }

    due_amount = parseFloat(total_amount) - (parseFloat(paid_amount) + parseFloat(payable_amount))
    $('#due_amount').val(due_amount);
}

$(document).on("change", "#payment_type", function(){
    var val = $(":selected", this).val();
    if(val == 'cheque'){
        $(".bank-cheque-selection").removeClass("d-none");
    } else {
        $(".bank-cheque-selection").addClass("d-none");
    }
});

$(document).on("change", "#bank_id", function(){
    var val = $(":selected", this).val();
    console.log(val);
    if(val){
        $.ajax({
            url: "{{ url('accounting/get-cheque-number') }}/"+val,
            method: "GET",
            beforeSend: function(){
                $(".cheque_number").html("<i class='fa fa-spin fa-spinner'></i>");
            },
            success: function(rsp){
                $(".cheque_number").html(rsp ? 'CQ No: '+ rsp : 'No Cheque Available');
                $("#cheque_number").val(rsp ? rsp : "");
            },
            error: function(err){
                console.log(err);
            }
        });
    }
});
</script>
@endsection

