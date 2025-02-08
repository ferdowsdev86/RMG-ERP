@extends('accounting.backend.layouts.master-layout')
@section('title', 'Daily Tranaction Summary')

@section('main-content')
<div class="main-content">
    <div class="main-content-inner">
        <div class="breadcrumbs ace-save-state" id="breadcrumbs">
            <ul class="breadcrumb">
                <li>
                    <i class="ace-icon fa fa-home home-icon"></i>
                    <a href="{{  route('pms.dashboard') }}">{{ __('Home') }}</a>
                </li>
                <li><a href="#">Finance</a></li>
                <li class="active">Accounts</li>
                <li class="active">Daily Transaction Summary</li>
            </ul>
        </div>

        @include('inc/message')
        <daily-transaction-summary :attributes="{{ json_encode($data) }}">
    </div>
</div>
@endsection

@push('js')
<style>
.custom-input-label{
    position: absolute;
    top: -10px;
    left: 25px;
    z-index: 9;
    background: #FFF;
}
.modal-close-btn-fixed{
    position: absolute;
    right: 20px;
    top: 15px;
}
.list-style-none{
    list-style: none;
    padding-left: 0;
}
.modal-95{
    max-width: 95%;
}
.border-right{
    border-right: 1px solid #dee2e6 !important;
}
.border-bottom{
    border-bottom: 1px solid #dee2e6 !important;
}
.vs__search, .vs__search:focus{
    margin: 10px 0 0;
}
</style>
@endpush