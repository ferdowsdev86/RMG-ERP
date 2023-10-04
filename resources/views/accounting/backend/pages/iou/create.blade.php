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
                        <div class="row">
                            <div class="col-md-3">
                                <div class="form-group has-float-label has-required">
                                    <label for="iou_date">IOU Reference</label>
                                    <input type="text" value="{{$iou_data->iou_code}}" class="form-control bg-white" readonly>
                                    <input type="hidden" value="{{$iou_data->id}}" name="update_id" id="update_id" class="form-control">
                                    {{-- <input type="hidden" name="total_rcvd_amount" value="{{$iou_data->total_amount}}"> --}}
                                </div>
                            </div>
                            <div class="col-md-2">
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
                            <div class="col-md-3">

                                <div class="form-group has-float-label has-required">
                                    <input type="datetime-local" name="approved_date" id="approved_date" value="{{ old('datetime', date('Y-m-d H:i:s')) }}" min="{{ $fiscalYear->start }}" max="{{ $fiscalYear->end }}" class="form-control rounded">
                                    <label for="approved_date">{{ __('Date & Time') }}</label>
                                </div>
                            </div>
                            <div class="col-md-4">

                                <div class="form-group has-float-label has-required select-search-group">
                                    <select name="fy_id" id="fy_id" class="form-control">
                                        <option value="{{ $fiscalYear->id }}">{{ $fiscalYear->title }}&nbsp;|&nbsp;{{ date('d-M-y', strtotime($fiscalYear->start)).' to '.date('d-M-y', strtotime($fiscalYear->end)) }})</option>
                                    </select>
                                    <label for="fy_id">{{ __('Fiscal Year') }}</label>
                                </div>
                            </div>

                            <div class="col-md-12">
                                <table class="table table-bordered table-sm">
                                    <thead>
                                        <th class="text-center bg-primary text-white">SL</th>
                                        <th class="text-center bg-primary text-white">IJO Reference</th>
                                        <th class="text-center bg-primary text-white">IJO Date</th>
                                        <th class="text-center bg-primary text-white">Quantity</th>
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
                                                    <td class="text-center">{{$value->pivot->qty}}</td>
                                                    <td class="text-right">{{$value->pivot->amount}}</td>
                                                </tr>
                                                @php
                                                    $total_qty += $value->pivot->qty;
                                                @endphp
                                            @endforeach
                                            <tr>
                                                <td class="text-right" colspan="3"><b>Total</b></td>
                                                <td class="text-center"><b>{{$total_qty}}</b></td>
                                                <td class="text-right"><b>{{$iou_data->total_amount}}</b></td>
                                            </tr>
                                        @endif
                                    </tbody>
                                </table>
                            </div>
                            <div class="col-md-12 pt-4">
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="col-md-12">
                                            <div class="form-group has-float-label">
                                                <label for="narration">Narration</label>
                                                <textarea name="narration" id="narration" class="form-control" style="height:133px;">{{$iou_data->narration}}</textarea>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="row">
                                            <div class="col-md-6">
                                                <div class="form-group has-float-label has-required select-search-group">
                                                    <select name="cost_center_id" id="cost_center_id" class="form-control select2">{!! $costCentres !!}</select>
                                                    <label for="cost_centre_id">Cost Center</label>
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-group has-float-label has-required select-search-group">
                                                    <select name="payment_type" id="payment_type" class="form-control select2">
                                                        @foreach ($payment_type as $pt)
                                                            <option value="{{$pt}}">{{ ucfirst(str_replace('-',' ',$pt))}}</option>
                                                        @endforeach
                                                    </select>
                                                    <label for="payment_type">Payment Type</label>
                                                </div>
                                            </div>
                                            <div class="col-md-12">
                                                <div class="form-group has-float-label has-required select-search-group">
                                                    <input type="text" readonly class="form-control bg-white" value="{{ $receving_coa->name.' ['.$receving_coa->code.'] ('.$iou_data->receiver->name.' - '.$iou_data->receiver->associate_id.')'}}">
                                                    <input type="hidden" name="employee_id" id="employee_id" value="{{$iou_data->receiver->id}}">
                                                    <input type="hidden" name="dr_coa_id" id="dr_coa_id" value="{{$receving_coa->id}}">
                                                    <label for="cost_centre_id">Debit Ledger</label>
                                                </div>
                                            </div>
                                            <div class="col-md-12">
                                                <div class="form-group has-float-label has-required select-search-group">
                                                    <select name="cr_coa_id" id="cr_coa_id" class="form-control select2">{!! $chartOfAccountsOptions !!}</select>
                                                    <label for="cr_coa_id">Credit Ledger</label>
                                                </div>
                                            </div>
                                        </div>
                                    </div>


                                </div>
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
    if(!$('#fy_id').val())
    {
        $.notify("Fiscal year is required!","error");
        flag = false;
    }
    if(!$('#cost_center_id').val())
    {
        $.notify("Cost center is required!","error");
        flag = false;
    }
    if(!$('#dr_coa_id').val())
    {
        $.notify("Debit Ledger is required!","error");
        flag = false;
    }
    if(!$('#cr_coa_id').val())
    {
        $.notify("Credit Ledger is required!","error");
        flag = false;
    }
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
            },
            complete: function(){
                $('#save-btn i').removeClass('fa-spinner fa-spin');
                $('#save-btn i').addClass('fa-floppy-o');
            },
            success: function (data) {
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
</script>
@endsection

