@extends('accounting.backend.layouts.master-layout')
@section('title', config('app.name', 'laravel'). ' | '.$title)
@section('page-css')
<style type="text/css">
    .col-form-label{
        font-size: 14px;
        font-weight: 600;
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
            <div class="panel panel-info mt-3">
                <div class="panel-boby p-3">
                    <form action="{{ route('accounting.chart-of-accounts.update', $account->id) }}" method="post" accept-charset="utf-8">
                    @csrf
                    @method('PUT')
                        <div class="row pr-3">
                            <div class="col-md-4">
                                <label for="account_group_id"><strong>{{ __('Account Group') }}:<span class="text-danger">&nbsp;*</span></strong></label>
                                <div class="input-group input-group-md mb-3 d-">
                                    <select name="account_group_id" id="account_group_id" class="form-control rounded">
                                        {!! $groups !!}
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-2">
                                <label for="code"><strong>{{ __('Ledger Code') }}:<span class="text-danger">&nbsp;*</span></strong></label>
                                <div class="input-group input-group-md mb-3 d-">
                                    <input type="text" name="code" id="code" value="{{ old('code', $account->code) }}" class="form-control rounded">
                                </div>
                            </div>
                            <div class="col-md-4">
                                <label for="name"><strong>{{ __('Ledger Name') }}:<span class="text-danger">&nbsp;*</span></strong></label>
                                <div class="input-group input-group-md mb-3 d-">
                                    <input type="text" name="name" id="name" value="{{ old('name', $account->name) }}" class="form-control rounded">
                                </div>
                            </div>
                            <div class="col-md-2">
                                <label><i class="fa fa-info-circle" title="For Unit Wise Specific Ledger"></i> <strong>{{ __('Ledger Unit') }}: </strong></label>
                                <div class="input-group input-group-md d-">
                                    <select name="ledger_unit_id" class="form-control rounded">
                                        <option value="">Select Please</option>
                                        @if(count($units) > 0)
                                        @foreach($units as $unit)
                                        <option value="{{ $unit['hr_unit_id'] }}" {{ $account->unit_id == $unit['hr_unit_id'] ? 'selected' : '' }}>{{ $unit['hr_unit_short_name'] }}</option>
                                        @endforeach
                                        @endif
                                    </select>
                                </div>
                            </div>
                        </div>
                        <div class="row pt-3">
                            {{-- <div class="col-md-4">
                                <div class="row">
                                    <div class="col-12">
                                        <div class="form-group">
                                            <h5 class="pl-2">
                                                <label style="cursor: pointer"><input type="checkbox" name="bank_or_cash" value="1" style="transform: scale(2, 2);cursor: pointer" {{ $account->bank_or_cash == 1 ? 'checked' : ''  }}>&nbsp;&nbsp;&nbsp;Bank or cash account</label>
                                            </h5>
                                            <p>Note: Select if the ledger account is a bank or a cash account.</p>
                                        </div>
                                    </div>
                                    <div class="col-12">
                                        <div class="form-group">
                                            <h5 class="pl-2">
                                                <label style="cursor: pointer"><input type="checkbox" name="reconciliation" value="1" style="transform: scale(2, 2);cursor: pointer" {{ $account->reconciliation == 1 ? 'checked' : ''  }}>&nbsp;&nbsp;&nbsp;Reconciliation</label>
                                            </h5>
                                            <p>Note : If selected the ledger account can be reconciled from Reports > Reconciliation.</p>
                                        </div>
                                    </div>
                                </div>
                            </div> --}}
                            <div class="col-md-7">
                                <div class="row mb-3">
                                    <div class="col-md-3">
                                        <label for="currency_id"><strong>{{ __('Currency') }}:<span class="text-danger">&nbsp;*</span></strong></label>
                                        <div class="input-group input-group-md mb-3 d-">
                                            <select name="currency_id" id="currency_id" class="form-control rounded">
                                                @if(isset($currencyTypes[0]))
                                                @foreach($currencyTypes as $key => $currencyType)
                                                <optgroup label="{{ $currencyType->name }}">
                                                    @if($currencyType->currencies->count() > 0)
                                                    @foreach($currencyType->currencies as $key => $currency)
                                                        <option value="{{ $currency->id }}" {{ $account->exchangeRate->currency_id == $currency->id ? 'selected' : '' }}>&nbsp;&nbsp;{{ $currency->name }} ({{ $currency->code }}&nbsp;|&nbsp;{{ $currency->symbol }})</option>
                                                    @endforeach
                                                    @endif
                                                </optgroup>
                                                @endforeach
                                                @endif
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <label for="date"><strong>{{ __('Depreciation Rate') }}:<span class="text-danger">&nbsp;*</span></strong></label>
                                        <div class="input-group">
                                            <input type="number" step="0.01" value="{{ $account->depreciation_rate ? $account->depreciation_rate * 100 : '' }}" name="depreciation_rate" class="form-control" placeholder="{{ __('Depreciation Rate') }}">    
                                            <div class="input-group-append">
                                                <div class="input-group-text">%</div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <label for="date"><strong>{{ __('Balance Date') }}:<span class="text-danger">&nbsp;*</span></strong></label>
                                        <input type="date" name="opening_balance_date" value="{{ $account->opening_balance_date ? $account->opening_balance_date : '2024-06-30' }}" class="form-control">
                                    </div>
                                    <div class="col-md-3">
                                        <label for="time"><strong>{{ __('Balance Time') }}:<span class="text-danger">&nbsp;*</span></strong></label>
                                        <input type="time" name="opening_balance_time" value="{{ $account->opening_balance_time ? $account->opening_balance_time : date('H:i') }}" class="form-control">
                                    </div>
                                </div>
                                <div id="ob_content">
                                    @if(count($account->openingBalances) > 0)
                                    @foreach($account->openingBalances as $obs)
                                    <div class="row ob_content_row align-items-center mb-4">
                                        <div class="col-md-1 text-right pr-0">
                                            <a href="javascript:" class="btn btn-sm btn-danger remove_ob_content">
                                                <i class="fa fa-times-circle"></i>
                                            </a>
                                        </div>
                                        <div class="col-md-3">
                                            <label class="custom-input-label">
                                                <strong>{{ __('Balance Type') }}:<span class="text-danger">&nbsp;*</span></strong>
                                            </label>
                                            <div class="input-group input-group-md d-">
                                                <select name="type[]" class="form-control rounded">
                                                    <option value="D" {{ $obs->balance_type == "D" ? 'selected' : '' }}>Debit</option>
                                                    <option value="C" {{ $obs->balance_type == "C" ? 'selected' : '' }}>Credit</option>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <label class="custom-input-label"><strong>Opening Balance</strong></label>
                                            <div class="input-group input-group-md d-">
                                                <input type="number" step="0.01" name="opening_balance[]" value="{{ $obs->amount }}" class="form-control text-right rounded">
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <label class="custom-input-label"><strong>{{ __('Unit') }}:</strong></label>
                                            <div class="input-group input-group-md d-">
                                                <select name="unit_id[]" class="form-control rounded">
                                                    <option value="">Select Please</option>
                                                    @if(count($units) > 0)
                                                    @foreach($units as $unit)
                                                    <option value="{{ $unit['hr_unit_id'] }}" {{ $obs->unit_id == $unit['hr_unit_id'] ? 'selected' : '' }}>{{ $unit['hr_unit_short_name'] }}</option>
                                                    @endforeach
                                                    @endif
                                                </select>
                                            </div>
                                        </div>
                                    </div>
                                    @endforeach
                                    @else
                                    <div class="row ob_content_row align-items-center mb-4">
                                        <div class="col-md-1 text-right pr-0">
                                            <a href="javascript:" class="btn btn-sm btn-danger remove_ob_content">
                                                <i class="fa fa-times-circle"></i>
                                            </a>
                                        </div>
                                        <div class="col-md-3">
                                            <label class="custom-input-label">
                                                <strong>{{ __('Balance Type') }}:<span class="text-danger">&nbsp;*</span></strong>
                                            </label>
                                            <div class="input-group input-group-md d-">
                                                <select name="type[]" class="form-control rounded">
                                                    <option value="D" {{ $account->type == "D" ? 'selected' : '' }}>Debit</option>
                                                    <option value="C" {{ $account->type == "C" ? 'selected' : '' }}>Credit</option>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <label class="custom-input-label"><strong>Opening Balance</strong></label>
                                            <div class="input-group input-group-md d-">
                                                <input type="number" step="0.01" name="opening_balance[]" class="form-control text-right rounded">
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <label class="custom-input-label"><strong>{{ __('Unit') }}:</strong></label>
                                            <div class="input-group input-group-md d-">
                                                <select name="unit_id[]" class="form-control rounded">
                                                    <option value="">Select Please</option>
                                                    @if(count($units) > 0)
                                                    @foreach($units as $unit)
                                                    <option value="{{ $unit['hr_unit_id'] }}" {{ $account->unit_id == $unit['hr_unit_id'] ? 'selected' : '' }}>{{ $unit['hr_unit_short_name'] }}</option>
                                                    @endforeach
                                                    @endif
                                                </select>
                                            </div>
                                        </div>
                                    </div>
                                    @endif
                                </div>
                                
                                <div class="row">
                                    <div class="col-md-11 ml-auto">
                                        <a href="javascript:" class="text-primary add_ob_content">
                                            <i class="fa fa-plus-circle"></i> Add More
                                        </a>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-5">
                                <div class="form-group">
                                    <label for="notes"><strong>{{ __('Notes') }}:<span class="text-danger">&nbsp;*</span></strong></label>
                                    <div class="input-group input-group-md mb-3 d-">
                                        <textarea name="notes" id="notes" class="form-control rounded" style="min-height: 120px">{{ old('notes', $account->notes) }}</textarea>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-12 text-right">
                                <a class="btn btn-dark btn-md" href="{{ url('accounting/chart-of-accounts') }}"><i class="la la-times"></i>&nbsp;Cancel</a>
                                <button type="submit" class="btn btn-success btn-md"><i class="la la-save"></i>&nbsp;Update Ledger Account</button>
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
<style>
.custom-input-label{
    position: absolute;
    top: -10px;
    left: 25px;
    z-index: 9;
    background: #FFF;    
}
</style>
<script type="text/javascript">
//getCode();
function getCode() {
    $.ajax({
        url: '{{ url('accounting/chart-of-accounts') }}/'+$('#account_group_id').val()+"?account_id={{ $account->id }}",
        type: 'GET',
        data: {},
    })
    .done(function(code) {
        $('#code').val(code);
    });
}

$(document).on('click', '.remove_ob_content', function(){
    if($(".remove_ob_content").length == 1){
        return;
    }

    $(this).parents('.ob_content_row').remove();
});

$(document).on('click', '.add_ob_content', function(){
    var ob_content = '<div class="row ob_content_row align-items-center mb-4">\
        <div class="col-md-1 text-right pr-0">\
            <a href="javascript:" class="btn btn-sm btn-danger remove_ob_content">\
                <i class="fa fa-times-circle"></i>\
            </a>\
        </div>\
        <div class="col-md-3">\
            <label class="custom-input-label"><strong>Balance Type:<span class="text-danger">&nbsp;*</span></strong></label>\
            <div class="input-group input-group-md d-">\
                <select name="type[]" class="form-control rounded">\
                    <option value="D">Debit</option>\
                    <option value="C">Credit</option>\
                </select>\
            </div>\
        </div>\
        <div class="col-md-4">\
            <label class="custom-input-label"><strong>Opening Balance</strong></label>\
            <div class="input-group input-group-md d-">\
                <input type="number" step="0.01" name="opening_balance[]" class="form-control text-right rounded">\
            </div>\
        </div>\
        <div class="col-md-4">\
            <label class="custom-input-label"><strong>Unit:</strong></label>\
            <div class="input-group input-group-md d-">\
                <select name="unit_id[]" class="form-control rounded">\
                    <option value="">Select Please</option>\
                    @if(count($units) > 0)\
                    @foreach($units as $unit)\
                    <option value="{{ $unit['hr_unit_id'] }}">{{ $unit['hr_unit_short_name'] }}</option>\
                    @endforeach\
                    @endif\
                </select>\
            </div>\
        </div>\
    </div>';
    $("#ob_content").append(ob_content);
});
</script>
@endsection
