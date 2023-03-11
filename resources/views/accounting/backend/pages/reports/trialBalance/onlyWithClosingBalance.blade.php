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
            </ul>
        </div>

        <div class="page-content">
            <div class="panel panel-info mt-2 p-2">
                <form action="{{ url('accounting/trial-balance-with-balance') }}" method="get" accept-charset="utf-8" id="report-form">
                <input type="hidden" name="report_type" id="report_type" value="report">
                    <div class="row">
                        <div class="col-md-4 pt-3">
                            <h5>
                                Trial Balance from <strong>{{ date('M jS, y', strtotime($fiscalYear->start)) }}</strong> to <strong>{{ date('M jS, y', strtotime($fiscalYear->end)) }}</strong>
                            </h5>
                        </div>
                        <div class="col-md-3">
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
                        <div class="col-md-5 text-right">
                            @can('trial-balance-excel')
                            @include('accounting.backend.pages.reports.buttons', [
                                'title' => "Trial Balance from ".date('d-M-Y', strtotime($fiscalYear->start))." to ".date('d-M-Y', strtotime($fiscalYear->end)),
                                'url' => url('accounting/trial-balance-with-balance'),
                            ])
                            @endcan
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
@endsection