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
        top: -18px;
        left: 15px;
        padding: 5px 20px 5px 5px;
        color: #fff;
        background-color: #17a2b8;
        border-color: #17a2b8;
    }
    .card{
        margin-top: 35px !important;
    }
    .card-body{
        padding-top: 25px !important;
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
                    <form action="{{ route('accounting.accounts-default-settings.store') }}" method="post" accept-charset="utf-8" class="custom-ledger-search">
                    @csrf
                        <div class="row pr-3 pt-3">
                            <div class="col-md-12 mb-4">
                                <div class="card mt-4">
                                    <div class="card-body bordered">
                                        <h5 class="floating-title">Default Account Setup</h5>
                                        <div class="row pr-3">

                                            @foreach ($accountDefaultSettings as $key => $value)
                                            <div class="col-md-4">
                                                <label for="{{$key}}">{{$table_heads[$key]}}</label>
                                                <div class="input-group input-group-md mb-3 d-">
                                                    <select name="{{$key}}" id="{{$key}}" class="form-control select-me picker-false selectpicker" data-live-search="true" data-selected="{{ $value }}">
                                                        {!! $chartOfAccountsOptions !!}
                                                    </select>
                                                </div>
                                            </div>
                                            @endforeach
                                        </div>
                                    </div>
                                </div>

                            </div>
                            <div class="col-md-12 mb-4">
                                <button type="submit" class="btn btn-success btn-lg pull-right"><i class="la la-save"></i>&nbsp;Save Default Settings</button>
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
<script type="text/javascript">
    $(document).ready(function() {
        $.each($('.select-me'), function(index, val) {
            //$(this).select2().val($(this).attr('data-selected')).trigger("change");
            $(this).val($(this).attr('data-selected')).trigger("change");
        });
    });
</script>
@endsection
