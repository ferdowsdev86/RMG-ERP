@extends('accounting.backend.layouts.master-layout')
@section('title', config('app.name', 'laravel'). ' | '.$title)
@section('page-css')
<style type="text/css">
    .col-form-label{
        font-size: 14px;
        font-weight: 600;
    }
    label{
        cursor: pointer !important;
    }

    input[type="checkbox"]{
        cursor: pointer !important;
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
            </ul>
        </div>

        <div class="page-content">
            <div class="panel panel-info mt-2 p-2">
                <form action="{{ url('accounting/trial-balance') }}" method="get" accept-charset="utf-8" id="report-form">
                <input type="hidden" name="report_type" id="report_type" value="report">
                    <div class="row">
                        <div class="col-md-4">
                            <div class="row">
                                <div class="col-md-12">
                                    <h5>
                                        Trial Balance from <strong>{{ date('M jS, y', strtotime($fiscalYear->start)) }}</strong> to <strong>{{ date('M jS, y', strtotime($fiscalYear->end)) }}</strong>
                                    </h5>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-12">
                                    <div class="form-group pt-2">
                                        <label>
                                            <input type="checkbox" onchange="checkColumns($(this))" class="opening_balance" value="1" checked>&nbsp;Opening Balance
                                        </label>
                                        &nbsp;&nbsp;
                                        <label>
                                            <input type="checkbox" onchange="checkColumns($(this))" class="debit" value="1" checked>&nbsp;Debit
                                        </label>
                                        &nbsp;&nbsp;
                                        <label>
                                            <input type="checkbox" onchange="checkColumns($(this))" class="credit" value="1" checked>&nbsp;Credit
                                        </label>
                                        &nbsp;&nbsp;
                                        <label>
                                            <input type="checkbox" onchange="checkColumns($(this))" class="closing_balance" value="1" checked>&nbsp;Closing Balance
                                        </label>
                                        &nbsp;&nbsp;
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-8">
                            <div class="row">
                                <div class="col-md-4">
                                    <div class="form-group pt-2 mt-1">
                                        <select name="currency_id" id="currency_id" class="form-control">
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
                                    </div>
                                </div>
                                <div class="col-md-8">
                                    @can('trial-balance-excel')
                                        @include('accounting.backend.pages.reports.buttons', [
                                            'title' => "Trial Balance from ".date('M jS, y', strtotime($fiscalYear->start))." to ".date('M jS, y', strtotime($fiscalYear->end)),
                                            'url' => url('accounting/trial-balance'),
                                        ])
                                    @endcan
                                </div>
                            </div>
                        </div>
                    </div>
                </form>
                <div class="row">
                    <div class="col-md-12 report-view export-table" style="display: none">
                        
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<script type="text/javascript">
    function checkColumns(element) {
        $.each(element.parent().parent().find('input'), function(index, val) {
            if($(this).is(':checked')){
                $('.'+$(this).attr('class')+'_column').show();
            }else{
                $('.'+$(this).attr('class')+'_column').hide();
            }
        });
    }
</script>
@endsection