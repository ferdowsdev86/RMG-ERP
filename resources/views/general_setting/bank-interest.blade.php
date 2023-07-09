@extends('general_setting.layout')
@section('title', 'Bank Interest')
@push('css')
<link rel="stylesheet" href="{{ asset('assets/css/custom.css') }}" media='screen,print'>
@endpush
@section('main-content')
<div class="main-content">
    <div class="main-content-inner">
        <div class="breadcrumbs ace-save-state" id="breadcrumbs">
            <ul class="breadcrumb">
                <li>
                    <i class="ace-icon fa fa-home home-icon"></i>
                    <a href="#">Global Setting</a>
                </li>
                <li>
                    <a href="#">Bank Interest</a>
                </li>

            </ul>
        </div>
        <bank-interest  :attributes="{{ json_encode($data) }}" />

    </div>
</div>

@endsection

