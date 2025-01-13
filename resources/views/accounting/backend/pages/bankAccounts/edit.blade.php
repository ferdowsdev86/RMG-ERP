@extends('accounting.backend.layouts.master-layout')
@section('title', config('app.name', 'laravel'). ' | '.$title)
@section('page-css')
<style type="text/css">
    .col-form-label{
        font-size: 14px;
        font-weight: 600;
    }
    .select2-container--default .select2-results__option[aria-disabled=true] {
        color: #000 !important;
        font-weight:  bold !important;
    }
    .bordered{
        border: 1px #ccc solid
    }
    .floating-title{
        position: absolute;
        top: -13px;
        left: 15px;
        background: white;
        padding: 0px 5px 5px 5px;
        font-weight: 500;
    }
    .card-body{
        padding-top: 20px !important;
        padding-bottom: 0px !important;
    }

    .label{
        font-weight:  bold !important;
    }

    .tab-pane{
        padding-top: 15px;
    }

    .select2-container{
        width:  100% !important;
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
                    <form action="{{ route('accounting.bank-accounts.update', $bankAccount->id) }}" method="post" accept-charset="utf-8">
                    @csrf
                    @method('PUT')
                        <div class="row">
                            <div class="col-md-7">
                                <div class="card">
                                    <div class="card-body bordered">
                                        <h5 class="floating-title">Bank Account Information</h5>
                                        <div class="row">
                                            <div class="col-md-3">
                                                <label for="code"><strong>{{ __('Code') }}:<span class="text-danger">&nbsp;*</span></strong></label>
                                                <div class="input-group input-group-md mb-3 d-">
                                                    <input type="text" name="code" id="code" value="{{ $bankAccount->code }}" readonly class="form-control rounded">
                                                </div>
                                            </div>
                                            <div class="col-md-4">
                                                <label for="type"><strong>{{ __('Account Type') }}:<span class="text-danger">&nbsp;*</span></strong></label>
                                                <div class="input-group input-group-md mb-3 d-">
                                                    <select name="type" id="type" class="form-control rounded">
                                                        @foreach(bankAccountTypes() as $key => $type)
                                                        <option value="{{ $key }}" {{ $bankAccount->type == $key ? 'selected' : '' }}>{{ $type['name'] }}</option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-md-5">
                                                <label for="currency_id"><strong>{{ __('Currency') }}:<span class="text-danger">&nbsp;*</span></strong></label>
                                                <div class="input-group input-group-md mb-3 d-">
                                                    <select name="currency_id" id="currency_id" class="form-control rounded">
                                                        @if(isset($currencyTypes[0]))
                                                        @foreach($currencyTypes as $key => $currencyType)
                                                        <optgroup label="{{ $currencyType->name }}">
                                                            @if($currencyType->currencies->count() > 0)
                                                            @foreach($currencyType->currencies as $key => $currency)
                                                                <option value="{{ $currency->id }}" {{ $bankAccount->currency_id == $currency->id ? 'selected' : '' }}>&nbsp;&nbsp;{{ $currency->name }} ({{ $currency->code }}&nbsp;|&nbsp;{{ $currency->symbol }})</option>
                                                            @endforeach
                                                            @endif
                                                        </optgroup>
                                                        @endforeach
                                                        @endif
                                                    </select>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col-md-3">
                                                <label for="number"><strong>{{ __('Account Number') }}:<span class="text-danger">&nbsp;*</span></strong></label>
                                                <div class="input-group input-group-md mb-3 d-">
                                                    <input type="text" name="number" id="number" value="{{ old('number', $bankAccount->number) }}" class="form-control rounded">
                                                </div>
                                            </div>
                                            <div class="col-md-4">
                                                <label for="name"><strong>{{ __('Account Name') }}:<span class="text-danger">&nbsp;*</span></strong></label>
                                                <div class="input-group input-group-md mb-3 d-">
                                                    <input type="text" name="name" id="name" value="{{ old('name', $bankAccount->name) }}" class="form-control rounded">
                                                </div>
                                            </div>
                                            <div class="col-md-5">
                                                <label for="bank_name"><strong>{{ __('Bank Name') }}:<span class="text-danger">&nbsp;*</span></strong></label>
                                                <div class="input-group input-group-md mb-3 d-">
                                                    <input list="banks" name="bank_name" id="bank_name" class="form-control" value="{{ old('bank_name', $bankAccount->bank_name)}}">
                                                    <datalist id="banks">
                                                        @if(isset($banks[0]))
                                                        @foreach($banks as $bank)
                                                        <option value="{{ $bank }}">{{ $bank }}
                                                        @endforeach
                                                        @endif
                                                    </datalist>
                                                </div>
                                            </div>
                                            <div class="col-md-4">
                                                <label for="bank_id"><strong>{{ __('Bank') }}:<span class="text-danger">&nbsp;*</span></strong></label>
                                                <div class="input-group input-group-md mb-3 d-">
                                                    <select name="bank_id" id="bank_id" class="form-control rounded" required>
                                                        <option value="">Select Please</option>
                                                        @if(!$bank_list->isEmpty())
                                                        @foreach($bank_list as $bank)
                                                        <option value="{{ $bank->id }}" {{ $bankAccount->bank_id == $bank->id ? 'selected' : '' }}>{{ $bank->bank_name }}</option>
                                                        @endforeach
                                                        @endif
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-md-4">
                                                <label for="unit_id"><strong>{{ __('Unit') }}:<span class="text-danger">&nbsp;*</span></strong></label>
                                                <div class="input-group input-group-md mb-3 d-">
                                                    <select name="unit_id" id="unit_id" class="form-control rounded" required>
                                                        <option value="">Select Please</option>
                                                        @if(count($units) > 0)
                                                        @foreach($units as $unit)
                                                        <option value="{{ $unit['hr_unit_id'] }}" {{ $bankAccount->unit_id == $unit['hr_unit_id'] ? 'selected' : '' }}>{{ $unit['hr_unit_name'] }}</option>
                                                        @endforeach
                                                        @endif
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-md-4">
                                                <label for="bat_id"><strong>{{ __('Type') }}:<span class="text-danger">&nbsp;*</span></strong></label>
                                                <div class="input-group input-group-md mb-3 d-">
                                                    <select name="bat_id" id="bat_id" class="form-control rounded" required>
                                                        <option value="">Select Please</option>
                                                        @if(!$bank_types->isEmpty())
                                                        @foreach($bank_types as $bank_type)
                                                        <option value="{{ $bank_type->id }}" {{ $bankAccount->bat_id == $bank_type->id ? 'selected' : '' }}>{{ $bank_type->type }}</option>
                                                        @endforeach
                                                        @endif
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-md-12">
                                                <label for="bank_address"><strong>{{ __('Bank Address') }}:<span class="text-danger">&nbsp;*</span></strong></label>
                                                <div class="input-group input-group-md mb-3 d-">
                                                    <textarea name="bank_address" id="bank_address" class="form-control rounded">{{ old('bank_address', $bankAccount->bank_address) }}</textarea>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-5">
                                <div class="row">
                                    <div class="col-md-12 mb-4">
                                        @include('ledger', [
                                            'text' => "Bank Ledger",
                                            'field' => 'chart_of_account_id',
                                            'account' => $bankAccount->chartOfAccount
                                        ])
                                    </div>
                                    <div class="col-md-12 text-right pt-5">
                                        <a class="btn btn-dark btn-md mt-2" href="{{ url('accounting/bank-accounts') }}"><i class="la la-times"></i>&nbsp;Cancel</a>
                                        <button type="submit" class="btn btn-success btn-md mt-2"><i class="la la-save"></i>&nbsp;Update Bank Accounts</button>
                                    </div>
                                    {{-- <div class="col-md-12">
                                        @include('ledger', [
                                            'text' => "Bank Charges Ledger",
                                            'field' => 'bank_charges_account',
                                            'account' => $bankAccount->bankChargesAccount
                                        ])
                                    </div> --}}
                                </div>
                            </div>
                        </div>
                        {{-- <div class="row mt-2">
                            <div class="col-md-12 text-right">
                                <a class="btn btn-dark btn-md" href="{{ url('accounting/bank-accounts') }}"><i class="la la-times"></i>&nbsp;Cancel</a>
                                <button type="submit" class="btn btn-success btn-md"><i class="la la-save"></i>&nbsp;Update Bank Accounts</button>
                            </div>
                        </div> --}}
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection


@section('page-script')
<script type="text/javascript">
$(document).ready(function(){
    $("#chart_of_account_id").val("{{$bankAccount->chart_of_account_id}}");
    $("#chart_of_account_id").trigger('change');
});
</script>
@endsection
